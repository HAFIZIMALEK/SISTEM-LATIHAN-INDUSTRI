<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class GoogleLoginTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.google.client_id' => 'cid', 'services.google.client_secret' => 'secret', 'services.google.redirect' => null]);
    }

    private function fakeGoogle(array $info): void
    {
        Http::fake([
            'oauth2.googleapis.com/token' => Http::response(['access_token' => 'tok', 'token_type' => 'Bearer']),
            'openidconnect.googleapis.com/*' => Http::response($info),
        ]);
    }

    public function test_login_page_shows_google_button(): void
    {
        $this->get('/login')->assertOk()->assertSee('Log masuk dengan Google');
    }

    public function test_redirect_goes_to_google_with_state(): void
    {
        $res = $this->get('/auth/google');
        $res->assertRedirect();
        $url = $res->headers->get('Location');
        $this->assertStringStartsWith('https://accounts.google.com/o/oauth2/v2/auth?', $url);
        parse_str(parse_url($url, PHP_URL_QUERY), $q);
        $this->assertSame('cid', $q['client_id']);
        $this->assertSame(route('google.callback'), $q['redirect_uri']);
        $this->assertSame(session('google_oauth_state'), $q['state']);
    }

    public function test_not_configured_shows_message(): void
    {
        config(['services.google.client_id' => null]);
        $this->get('/auth/google')->assertRedirect('/login')->assertSessionHasErrors('google');
    }

    public function test_existing_user_can_log_in_and_is_linked(): void
    {
        $user = $this->makeUser('coordinator', 'Rosnah@Demo.test');
        $this->fakeGoogle(['sub' => 'g-123', 'email' => 'rosnah@demo.test', 'email_verified' => true]);

        $this->withSession(['google_oauth_state' => 'abc'])
            ->get('/auth/google/callback?state=abc&code=xyz')
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertSame('g-123', $user->fresh()->google_id);
        Http::assertSent(fn ($r) => $r->url() === 'https://oauth2.googleapis.com/token' && $r['code'] === 'xyz' && $r['client_secret'] === 'secret');
    }

    public function test_wrong_state_is_rejected(): void
    {
        $this->makeUser('admin', 'a@demo.test');
        $this->fakeGoogle(['sub' => 'g-1', 'email' => 'a@demo.test', 'email_verified' => true]);

        $this->withSession(['google_oauth_state' => 'abc'])
            ->get('/auth/google/callback?state=evil&code=xyz')
            ->assertRedirect('/login')->assertSessionHasErrors('google');
        $this->assertGuest();
        Http::assertNothingSent();
    }

    public function test_unknown_email_is_rejected(): void
    {
        $this->fakeGoogle(['sub' => 'g-9', 'email' => 'stranger@gmail.com', 'email_verified' => true]);

        $this->withSession(['google_oauth_state' => 'abc'])
            ->get('/auth/google/callback?state=abc&code=xyz')
            ->assertRedirect('/login')->assertSessionHasErrors('google');
        $this->assertGuest();
    }

    public function test_unverified_google_email_is_rejected(): void
    {
        $this->makeUser('admin', 'a@demo.test');
        $this->fakeGoogle(['sub' => 'g-1', 'email' => 'a@demo.test', 'email_verified' => false]);

        $this->withSession(['google_oauth_state' => 'abc'])
            ->get('/auth/google/callback?state=abc&code=xyz')
            ->assertSessionHasErrors('google');
        $this->assertGuest();
    }

    public function test_account_linked_to_other_google_id_is_rejected(): void
    {
        $user = $this->makeUser('admin', 'a@demo.test');
        $user->forceFill(['google_id' => 'g-original'])->save();
        $this->fakeGoogle(['sub' => 'g-other', 'email' => 'a@demo.test', 'email_verified' => true]);

        $this->withSession(['google_oauth_state' => 'abc'])
            ->get('/auth/google/callback?state=abc&code=xyz')
            ->assertSessionHasErrors('google');
        $this->assertGuest();
    }
}
