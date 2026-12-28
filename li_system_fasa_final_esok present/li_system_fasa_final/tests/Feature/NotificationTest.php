<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Company;
use App\Models\Placement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    private function placement($student): Placement
    {
        $company = Company::create(['name' => 'Fystem', 'address' => 'a', 'city' => 'c', 'state' => 's', 'contact_person' => 'p', 'contact_email' => 'p@t.test', 'contact_phone' => '1']);

        $student->student()->firstOrCreate([], ['student_no' => 'S'.$student->id, 'ic_no' => '1', 'programme' => 'CS110', 'semester' => 4, 'phone' => '1']);
        $student->load('student');

        return Placement::create([
            'student_id' => $student->student->id, 'company_id' => $company->id, 'job_title' => 'Intern', 'job_scope' => 'x',
            'supervisor_name' => 's', 'supervisor_email' => 's@t.test', 'supervisor_phone' => '1',
            'start_date' => '2027-03-01', 'end_date' => '2027-08-13', 'status' => 'pending',
        ]);
    }

    public function test_review_and_logbook_comment_notify_the_student(): void
    {
        $admin = $this->makeUser('admin');
        $student = $this->makeUser('student');
        $placement = $this->placement($student);

        $review = ['status' => 'approved', 'remarks' => 'Tahniah'];
        $this->actingAs($admin)->patch(route('placements.review', $placement), $review);
        $this->actingAs($admin)->patch(route('placements.review', $placement), $review); // tiada perubahan
        $this->assertSame(1, $student->notifications()->count());

        $logbook = $placement->logbooks()->create(['week_no' => 1, 'week_start' => '2027-03-01', 'week_end' => '2027-03-05', 'activities' => 'x', 'status' => 'submitted']);
        $this->actingAs($admin)->patch(route('logbooks.verify', $logbook), ['comment' => 'Kerja bagus']);
        $this->assertSame(2, $student->unreadNotifications()->count());

        $this->actingAs($student)->get(route('dashboard'))->assertOk()
            ->assertSee('Permohonan diluluskan')->assertSee('Komen baharu pada logbook')->assertSee('Kerja bagus');

        $note = $student->notifications()->get()->first(fn ($n) => $n->data['logbook_id'] === $logbook->id);
        $this->actingAs($student)->post(route('notifications.open', $note->id))
            ->assertRedirect(route('placements.logbooks.index', ['placement' => $placement, 'page' => 1]).'#logbook-'.$logbook->id);
        $this->assertSame(1, $student->unreadNotifications()->count());

        $this->actingAs($student)->post(route('notifications.readAll'));
        $this->assertSame(0, $student->unreadNotifications()->count());
    }

    public function test_student_cannot_open_another_students_notification(): void
    {
        $student = $this->makeUser('student');
        $this->actingAs($this->makeUser('admin'))->patch(route('placements.review', $this->placement($student)), ['status' => 'rejected']);

        $this->actingAs($this->makeUser('student'))
            ->post(route('notifications.open', $student->notifications()->first()->id))->assertNotFound();
        $this->assertSame(1, $student->unreadNotifications()->count());
    }

    public function test_letter_attaches_the_student_resume_on_its_own_page(): void
    {
        $student = $this->makeUser('student');
        $placement = $this->placement($student);
        $pages = fn () => \App\Support\LetterPdf::make($placement->fresh())->getDomPDF()->getCanvas()->get_page_count();
        $this->assertSame(1, $pages());

        $resume = \App\Models\Resume::create(['student_id' => $student->student->id, 'headline' => 'Intern', 'about' => 'x']);
        $this->assertSame(2, $pages());

        for ($i = 0; $i < 5; $i++) {
            $resume->experiences()->create(['position' => 'P', 'company' => 'C', 'start_year' => 2022, 'description' => str_repeat('kerja sistem web ', 17), 'sort_order' => $i]);
        }
        $this->assertSame(2, $pages());
    }

    public function test_new_announcement_count_clears_after_visiting_the_page(): void
    {
        $admin = $this->makeUser('admin');
        $student = $this->makeUser('student');
        $admin->announcements()->create(['title' => 'Satu', 'body' => 'x']);
        $admin->announcements()->create(['title' => 'Tamat', 'body' => 'x', 'closing_date' => today()->subDay()]);
        $this->assertSame(1, $student->newAnnouncementsCount());

        $this->actingAs($student)->get(route('announcements.index'))->assertOk();
        $this->assertSame(0, $student->fresh()->newAnnouncementsCount());

        $this->travel(1)->minutes();
        $admin->announcements()->create(['title' => 'Dua', 'body' => 'x']);
        $this->assertSame(1, $student->fresh()->newAnnouncementsCount());
        $this->actingAs($student->fresh())->get(route('dashboard'))->assertSee('<span class="pill">1</span>', false);
    }
}
