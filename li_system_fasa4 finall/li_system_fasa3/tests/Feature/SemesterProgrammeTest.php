<?php

namespace Tests\Feature;

use App\Models\Placement;
use App\Models\Programme;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class SemesterProgrammeTest extends TestCase
{
    use CreatesUsers;
    use RefreshDatabase;

    private function placementPayload(array $over = []): array
    {
        return array_replace([
            'company_id' => $this->makeCompany()->id,
            'job_title' => 'Intern', 'job_scope' => 'Kod',
            'supervisor_name' => 'Kamal', 'supervisor_email' => 'k@acme.test', 'supervisor_phone' => '013',
        ], $over);
    }

    // ------------------------------------------------------------ admin: semester

    public function test_admin_manages_semesters(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)->get('/admin/semesters')->assertOk();
        $this->actingAs($admin)->post('/admin/semesters', [
            'name' => 'Mac - Ogos 2027', 'start_date' => '2027-03-01', 'end_date' => '2027-08-13', 'is_active' => '1',
        ])->assertRedirect('/admin/semesters');

        $semester = Semester::firstOrFail();
        $this->assertTrue($semester->is_active);

        $this->actingAs($admin)->put("/admin/semesters/{$semester->id}", [
            'name' => 'Mac - Ogos 2027', 'start_date' => '2027-03-08', 'end_date' => '2027-08-20', 'is_active' => '0',
        ])->assertRedirect('/admin/semesters');

        $semester->refresh();
        $this->assertFalse($semester->is_active);
        $this->assertSame('2027-03-08', $semester->start_date->toDateString());
    }

    public function test_semester_validation(): void
    {
        $admin = $this->makeUser('admin');
        $this->makeSemester(['name' => 'Sama']);

        $this->actingAs($admin)->post('/admin/semesters', [
            'name' => 'Sama', 'start_date' => '2027-08-01', 'end_date' => '2027-03-01',
        ])->assertSessionHasErrors(['name', 'end_date']);
    }

    public function test_semester_in_use_cannot_be_deleted(): void
    {
        $admin = $this->makeUser('admin');
        $semester = $this->makeSemester();
        $placement = $this->makePlacement($this->makeStudent());
        $placement->update(['semester_id' => $semester->id]);

        $this->actingAs($admin)->delete("/admin/semesters/{$semester->id}")->assertRedirect()->assertSessionHas('error');
        $this->assertDatabaseHas('semesters', ['id' => $semester->id]);

        $unused = $this->makeSemester();
        $this->actingAs($admin)->delete("/admin/semesters/{$unused->id}")->assertRedirect('/admin/semesters');
        $this->assertDatabaseMissing('semesters', ['id' => $unused->id]);
    }

    public function test_only_admin_can_access_semester_and_programme_admin(): void
    {
        foreach ([$this->makeUser('coordinator'), $this->makeStudent()->user] as $user) {
            $this->actingAs($user)->get('/admin/semesters')->assertForbidden();
            $this->actingAs($user)->get('/admin/programmes')->assertForbidden();
            $this->actingAs($user)->post('/admin/semesters', [])->assertForbidden();
            $this->actingAs($user)->post('/admin/programmes', [])->assertForbidden();
        }
    }

    // ------------------------------------------------------------ admin: programme

    public function test_admin_manages_programmes_and_coordinators(): void
    {
        $admin = $this->makeUser('admin');
        $c1 = $this->makeUser('coordinator', null, $this->makeProgramme('OTHER'));
        $c2 = $this->makeUser('coordinator', null, $this->makeProgramme('OTHER'));

        $this->actingAs($admin)->post('/admin/programmes', [
            'code' => 'CS230', 'name' => 'Diploma Sains Komputer', 'coordinator_ids' => [$c1->id, $c2->id],
        ])->assertRedirect('/admin/programmes');

        $programme = Programme::where('code', 'CS230')->firstOrFail();
        $this->assertCount(2, $programme->coordinators);

        $this->actingAs($admin)->put("/admin/programmes/{$programme->id}", [
            'code' => 'CS230', 'name' => 'Diploma Sains Komputer', 'coordinator_ids' => [$c1->id],
        ])->assertRedirect('/admin/programmes');
        $this->assertCount(1, $programme->fresh()->coordinators);

        // hanya pengguna berperanan koordinator boleh ditetapkan
        $student = $this->makeStudent('2023000009');
        $this->actingAs($admin)->put("/admin/programmes/{$programme->id}", [
            'code' => 'CS230', 'name' => 'X', 'coordinator_ids' => [$student->user_id],
        ])->assertSessionHasErrors('coordinator_ids.0');
    }

    public function test_programme_code_unique_and_delete_blocked_with_students(): void
    {
        $admin = $this->makeUser('admin');
        $programme = $this->makeProgramme('CS110');
        $this->makeStudent('2023000001', $programme);

        $this->actingAs($admin)->post('/admin/programmes', ['code' => 'CS110', 'name' => 'Lain'])
            ->assertSessionHasErrors('code');
        $this->actingAs($admin)->delete("/admin/programmes/{$programme->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('programmes', ['id' => $programme->id]);
    }

    // ------------------------------------------------------------ pelajar: permohonan

    public function test_student_applies_with_semester_and_coordinator_dropdowns(): void
    {
        $coordinator = $this->makeUser('coordinator');
        $student = $this->makeStudent();
        $this->completeResume($student);
        $semester = $this->makeSemester(['name' => 'Sem A', 'start_date' => '2027-03-01', 'end_date' => '2027-08-13']);

        $this->actingAs($student->user)->get('/placements/create')
            ->assertOk()->assertSee('Sem A')->assertSee($coordinator->name);

        $this->actingAs($student->user)->post('/placements', $this->placementPayload([
            'semester_id' => $semester->id, 'coordinator_id' => $coordinator->id,
            'start_date' => '1999-01-01', // diabaikan: tarikh datang daripada semester
        ]))->assertRedirect();

        $placement = Placement::firstOrFail();
        $this->assertSame($semester->id, $placement->semester_id);
        $this->assertSame($coordinator->id, $placement->coordinator_id);
        $this->assertSame('2027-03-01', $placement->start_date->toDateString());
        $this->assertSame('2027-08-13', $placement->end_date->toDateString());
        $this->assertSame('pending', $placement->status);
    }

    public function test_student_cannot_pick_coordinator_of_other_programme_or_closed_semester(): void
    {
        $student = $this->makeStudent();
        $this->completeResume($student);
        $other = $this->makeUser('coordinator', null, $this->makeProgramme('OTHER'));
        $closed = $this->makeSemester(['is_active' => false]);
        $open = $this->makeSemester();

        $this->actingAs($student->user)->post('/placements', $this->placementPayload([
            'semester_id' => $open->id, 'coordinator_id' => $other->id,
        ]))->assertSessionHasErrors('coordinator_id');

        $mine = $this->makeUser('coordinator');
        $this->actingAs($student->user)->post('/placements', $this->placementPayload([
            'semester_id' => $closed->id, 'coordinator_id' => $mine->id,
        ]))->assertSessionHasErrors('semester_id');

        $this->actingAs($student->user)->post('/placements', $this->placementPayload())
            ->assertSessionHasErrors(['semester_id', 'coordinator_id']);

        $this->assertSame(0, Placement::count());
    }

    public function test_existing_placement_keeps_its_closed_semester_when_edited(): void
    {
        $coordinator = $this->makeUser('coordinator');
        $student = $this->makeStudent();
        $semester = $this->makeSemester(['is_active' => false]);
        $placement = $this->makePlacement($student, 'pending', $coordinator);
        $placement->update(['semester_id' => $semester->id]);

        $this->actingAs($student->user)->put("/placements/{$placement->id}", $this->placementPayload([
            'semester_id' => $semester->id, 'coordinator_id' => $coordinator->id, 'job_title' => 'Intern 2',
        ]))->assertRedirect();

        $this->assertSame('Intern 2', $placement->fresh()->job_title);
    }

    public function test_register_requires_valid_programme(): void
    {
        $programme = $this->makeProgramme('CS110');
        $base = [
            'name' => 'Pelajar Baru', 'email' => 'baru@t.test', 'password' => 'password123', 'password_confirmation' => 'password123',
            'student_no' => '2024222222', 'ic_no' => '1', 'semester' => 2, 'phone' => '012',
        ];

        $this->post('/register', $base + ['programme_id' => 9999])->assertSessionHasErrors('programme_id');
        $this->post('/register', $base + ['programme_id' => $programme->id])->assertRedirect('/dashboard');

        $student = User::where('email', 'baru@t.test')->firstOrFail()->student;
        $this->assertSame($programme->id, $student->programme_id);
        $this->assertSame($programme->label, $student->programme);
    }

    // ------------------------------------------------------------ koordinator: skop program

    public function test_coordinator_only_sees_own_programme_students_and_placements(): void
    {
        $cs = $this->makeProgramme('CS110');
        $ba = $this->makeProgramme('BA220');
        $coordCs = $this->makeUser('coordinator', null, $cs);
        $coordBa = $this->makeUser('coordinator', null, $ba);

        $studentCs = $this->makeStudent('2023000001', $cs);
        $studentBa = $this->makeStudent('2023000002', $ba);
        $placementCs = $this->makePlacement($studentCs, 'pending', $coordCs);
        $placementBa = $this->makePlacement($studentBa, 'pending', $coordBa);
        $logbook = $this->makeLogbook($this->makePlacement($studentBa, 'approved', $coordBa));

        $this->actingAs($coordCs)->get('/students')->assertOk()->assertSee('2023000001')->assertDontSee('2023000002');
        $this->actingAs($coordCs)->get("/students/{$studentCs->id}")->assertOk();
        $this->actingAs($coordCs)->get("/students/{$studentBa->id}")->assertForbidden();
        $this->actingAs($coordCs)->get("/students/{$studentBa->id}/resume")->assertForbidden();

        $this->actingAs($coordCs)->get('/placements')->assertOk()->assertSee('2023000001')->assertDontSee('2023000002');
        $this->actingAs($coordCs)->get("/placements/{$placementBa->id}")->assertForbidden();
        $this->actingAs($coordCs)->patch("/placements/{$placementBa->id}/review", ['status' => 'approved'])->assertForbidden();
        $this->actingAs($coordCs)->patch("/logbooks/{$logbook->id}/verify", [])->assertForbidden();
        $this->assertSame('pending', $placementBa->fresh()->status);

        $this->actingAs($coordCs)->patch("/placements/{$placementCs->id}/review", ['status' => 'approved'])->assertRedirect();
        $this->assertSame('approved', $placementCs->fresh()->status);

        // admin nampak semua
        $this->actingAs($this->makeUser('admin'))->get('/students')->assertSee('2023000001')->assertSee('2023000002');
    }

    public function test_placement_chosen_for_a_coordinator_is_visible_to_that_coordinator_only(): void
    {
        $cs = $this->makeProgramme('CS110');
        $chosen = $this->makeUser('coordinator', null, $cs);
        $colleague = $this->makeUser('coordinator', null, $cs); // program sama, tidak dipilih
        $placement = $this->makePlacement($this->makeStudent('2023000001', $cs), 'pending', $chosen);

        $this->actingAs($chosen)->get("/placements/{$placement->id}")->assertOk();
        $this->actingAs($colleague)->get("/placements/{$placement->id}")->assertForbidden();
    }

    public function test_legacy_placement_without_coordinator_falls_back_to_programme_coordinators(): void
    {
        $cs = $this->makeProgramme('CS110');
        $coordinator = $this->makeUser('coordinator', null, $cs);
        $placement = $this->makePlacement($this->makeStudent('2023000001', $cs)); // coordinator_id null

        $this->actingAs($coordinator)->get("/placements/{$placement->id}")->assertOk();
        $this->actingAs($this->makeUser('coordinator', null, $this->makeProgramme('BA220')))
            ->get("/placements/{$placement->id}")->assertForbidden();
    }

    public function test_dashboard_counts_are_scoped_for_coordinator(): void
    {
        $cs = $this->makeProgramme('CS110');
        $ba = $this->makeProgramme('BA220');
        $coordinator = $this->makeUser('coordinator', null, $cs);
        $this->makePlacement($this->makeStudent('2023000001', $cs), 'pending', $coordinator);
        $this->makePlacement($this->makeStudent('2023000002', $ba), 'pending');

        $response = $this->actingAs($coordinator)->get('/dashboard')->assertOk();
        $this->assertSame(1, $response->viewData('stats')['pending']);
        $this->assertSame(1, $response->viewData('stats')['students']);

        $adminStats = $this->actingAs($this->makeUser('admin'))->get('/dashboard')->viewData('stats');
        $this->assertSame(2, $adminStats['pending']);
    }
}
