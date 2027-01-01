<?php

namespace Tests\Feature;

use App\Mail\CompanyContactMail;
use App\Models\Company;
use App\Models\Placement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class PlacementEmailTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    public function test_student_emails_company_with_coordinator_cc_only_after_downloading_letter(): void
    {
        Mail::fake();
        $coordinator = $this->makeUser('coordinator');
        $student = $this->makeUser('student');
        $student->student()->firstOrCreate([], ['student_no' => 'S1', 'ic_no' => '1', 'programme' => 'CS110', 'semester' => 4, 'phone' => '1']);
        $company = Company::create(['name' => 'Fystem', 'address' => 'a', 'city' => 'c', 'state' => 's', 'contact_person' => 'p', 'contact_email' => 'pic@t.test', 'contact_phone' => '1']);
        $placement = Placement::create([
            'student_id' => $student->student()->first()->id, 'company_id' => $company->id, 'coordinator_id' => $coordinator->id,
            'job_title' => 'Intern', 'job_scope' => 'x', 'supervisor_name' => 's', 'supervisor_email' => 's@t.test', 'supervisor_phone' => '1',
            'start_date' => '2027-03-01', 'end_date' => '2027-08-13', 'status' => 'pending',
        ]);
        $message = ['subject' => 'Permohonan', 'body' => 'Salam'];

        $this->actingAs($student)->get(route('placements.show', $placement))->assertOk()->assertSee('Emel syarikat');
        $this->actingAs($student)->post(route('placements.email.send', $placement), $message)->assertForbidden();

        // Koordinator memuat turun tidak membuka butang pelajar
        $this->actingAs($coordinator)->get(route('placements.pdf', $placement))->assertOk();
        $this->assertNull($placement->fresh()->letter_downloaded_at);

        $this->actingAs($student->fresh())->get(route('placements.pdf', $placement))->assertOk();
        $this->actingAs($student->fresh())->get(route('placements.email', $placement))->assertOk()->assertSee('pic@t.test')->assertSee($coordinator->email);
        $this->actingAs($this->makeUser('student'))->post(route('placements.email.send', $placement), $message)->assertForbidden();

        $this->actingAs($student->fresh())->post(route('placements.email.send', $placement), $message)
            ->assertRedirect(route('placements.show', $placement));

        Mail::assertSent(CompanyContactMail::class, fn ($mail) => $mail->hasTo('pic@t.test') && $mail->hasCc($coordinator->email) && count($mail->attachments()) === 1);
        $this->assertNotNull($placement->fresh()->emailed_at);
    }
}
