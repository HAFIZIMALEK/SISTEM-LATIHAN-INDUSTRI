<?php

namespace Tests\Feature;

use App\Models\Announcement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class HeroSliderTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    private function titles($user): array
    {
        return array_column($this->actingAs($user)->get('/dashboard')->assertOk()->viewData('slides'), 'title');
    }

    public function test_last_slide_follows_the_students_progress(): void
    {
        $student = $this->makeStudent();
        $this->assertSame(['Selamat datang ke Sistem LI', 'Cari tempat latihan anda', 'Siapkan resume anda'], $this->titles($student->user));

        $this->completeResume($student);
        $this->assertSame('Sedia untuk memohon', last($this->titles($student->user->fresh())));

        $this->makePlacement($student, 'approved');
        $this->assertSame('Isi logbook setiap minggu', last($this->titles($student->user->fresh())));
    }

    public function test_open_announcements_become_slides_and_are_escaped(): void
    {
        $admin = $this->makeUser('admin');
        $base = ['user_id' => $admin->id, 'body' => 'x'];
        Announcement::create($base + ['title' => '<script>alert(1)</script>', 'slots' => 3]);
        Announcement::create($base + ['title' => 'Buka lagi']);
        Announcement::create($base + ['title' => 'Sudah tutup', 'closing_date' => today()->subDay()]);

        $response = $this->actingAs($this->makeStudent()->user)->get('/dashboard')->assertOk()
            ->assertSee('id="heroSlider"', false)->assertSee('3 kekosongan')->assertDontSee('<script>alert(1)</script>', false);

        $slides = $response->viewData('slides');
        $this->assertCount(4, $slides);
        $this->assertNotContains('Sudah tutup', array_column($slides, 'title'));

        // Slaid bersebelahan (termasuk terakhir -> pertama) tidak berkongsi gambar
        foreach ($slides as $i => $slide) {
            $this->assertNotSame($slide['image'], $slides[($i + 1) % 4]['image']);
        }
    }

    public function test_staff_dashboard_has_no_slider(): void
    {
        $this->actingAs($this->makeUser('admin'))->get('/dashboard')->assertOk()->assertDontSee('id="heroSlider"', false);
    }
}
