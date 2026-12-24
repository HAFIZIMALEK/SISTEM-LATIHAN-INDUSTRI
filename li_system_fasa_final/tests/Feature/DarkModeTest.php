<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class DarkModeTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    public function test_theme_toggle_is_available_to_guests_and_every_role(): void
    {
        foreach (['/login', '/register'] as $url) {
            $this->get($url)->assertOk()->assertSee('data-theme-toggle', false)->assertSee('li-theme', false);
        }

        foreach ([$this->makeUser('admin'), $this->makeUser('coordinator'), $this->makeStudent()->user] as $user) {
            $this->actingAs($user)->get('/dashboard')->assertOk()->assertSee('class="theme-side"', false);
        }
    }
}
