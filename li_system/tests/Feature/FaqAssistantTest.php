<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FaqAssistantTest extends TestCase
{
    use RefreshDatabase;

    public function test_faq_page_shows_assistant(): void
    {
        $this->get('/faq')->assertOk()->assertSee('Tanya Pembantu AI')->assertSee('Apakah Sistem LI?');
    }

    public function test_without_api_key_answers_from_faq(): void
    {
        config(['services.gemini.key' => null]);

        $this->postJson('/faq/ask', ['question' => 'SV syarikat perlu daftar akaun ke?'])
            ->assertOk()
            ->assertJson(['source' => 'faq'])
            ->assertJsonPath('answer', fn ($a) => str_contains($a, 'pautan khas'));
    }

    public function test_uses_gemini_when_key_is_set(): void
    {
        config(['services.gemini.key' => 'test-key', 'services.gemini.model' => 'gemini-test']);
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [['content' => ['parts' => [['text' => 'Jawapan daripada AI.']]]]],
        ])]);

        $this->postJson('/faq/ask', ['question' => 'Bila boleh mohon?'])
            ->assertOk()
            ->assertJson(['source' => 'ai', 'answer' => 'Jawapan daripada AI.']);

        Http::assertSent(fn ($req) => str_contains($req->url(), 'gemini-test:generateContent')
            && $req->hasHeader('x-goog-api-key', 'test-key'));
    }

    public function test_falls_back_to_faq_when_gemini_fails(): void
    {
        config(['services.gemini.key' => 'test-key']);
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response('error', 500)]);

        $this->postJson('/faq/ask', ['question' => 'Bila logbook perlu diisi?'])
            ->assertOk()->assertJson(['source' => 'faq']);
    }

    public function test_question_is_required(): void
    {
        $this->postJson('/faq/ask', ['question' => ''])->assertStatus(422);
    }
}
