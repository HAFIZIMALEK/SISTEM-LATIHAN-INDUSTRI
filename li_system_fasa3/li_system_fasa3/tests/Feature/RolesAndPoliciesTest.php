<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class RolesAndPoliciesTest extends TestCase
{
    use CreatesUsers;
    use RefreshDatabase;

    public function test_user_role_helpers(): void
    {
        $this->assertTrue($this->makeUser('admin')->isStaff());
        $this->assertTrue($this->makeUser('coordinator')->isStaff());
        $this->assertTrue($this->makeUser('coordinator')->isCoordinator());
        $this->assertFalse($this->makeUser('student')->isStaff());
        $this->assertSame('Koordinator LI', $this->makeUser('coordinator')->roleLabel());
    }

    public function test_registration_always_creates_student_even_if_role_is_posted(): void
    {
        $this->post('/register', [
            'name' => 'Penyibuk', 'email' => 'x@t.test', 'password' => 'password123', 'password_confirmation' => 'password123',
            'student_no' => '2024111111', 'ic_no' => '1', 'programme_id' => $this->makeProgramme()->id, 'semester' => 2, 'phone' => '012',
            'role' => 'admin',
        ])->assertRedirect('/dashboard');

        $this->assertSame('student', User::where('email', 'x@t.test')->value('role'));
    }

    public function test_staff_routes_allow_admin_and_coordinator_but_not_student(): void
    {
        $student = $this->makeStudent();
        $this->makeStudent('2023000002');

        foreach (['admin', 'coordinator'] as $role) {
            $u = $this->makeUser($role);
            $this->actingAs($u)->get('/students')->assertOk();
            $this->actingAs($u)->get("/students/{$student->id}")->assertOk();
            $this->actingAs($u)->get('/dashboard')->assertOk();
        }

        $this->actingAs($student->user)->get('/students')->assertForbidden();
        $this->actingAs($student->user)->get("/students/{$student->id}/resume")->assertForbidden();
    }

    public function test_staff_cannot_use_student_only_resume_editor(): void
    {
        $this->actingAs($this->makeUser('coordinator'))->get('/resume')->assertForbidden();
    }

    public function test_student_sees_only_own_placement(): void
    {
        $a = $this->makeStudent('2023000001');
        $b = $this->makeStudent('2023000002');
        $placement = $this->makePlacement($a);

        $this->actingAs($a->user)->get("/placements/{$placement->id}")->assertOk();
        $this->actingAs($b->user)->get("/placements/{$placement->id}")->assertForbidden();
        $this->actingAs($b->user)->get("/placements/{$placement->id}/pdf")->assertForbidden();
        $this->actingAs($this->makeUser('coordinator'))->get("/placements/{$placement->id}")->assertOk();
    }

    public function test_student_cannot_edit_reviewed_placement(): void
    {
        $s = $this->makeStudent();
        $p = $this->makePlacement($s, 'approved');

        $this->actingAs($s->user)->get("/placements/{$p->id}/edit")->assertForbidden();
        $this->actingAs($s->user)->delete("/placements/{$p->id}")->assertForbidden();
        $this->assertDatabaseHas('placements', ['id' => $p->id]);
    }

    public function test_student_can_edit_pending_placement_form(): void
    {
        $s = $this->makeStudent();
        $p = $this->makePlacement($s, 'pending');

        $this->actingAs($s->user)->get("/placements/{$p->id}/edit")->assertOk();
    }

    public function test_only_staff_can_review_placement(): void
    {
        $s = $this->makeStudent();
        $p = $this->makePlacement($s);

        $this->actingAs($s->user)->patch("/placements/{$p->id}/review", ['status' => 'approved'])->assertForbidden();
        $this->assertSame('pending', $p->fresh()->status);

        $this->actingAs($this->makeUser('coordinator'))
            ->patch("/placements/{$p->id}/review", ['status' => 'approved', 'remarks' => 'OK'])
            ->assertRedirect();
        $this->assertSame('approved', $p->fresh()->status);
    }

    public function test_staff_cannot_create_placement(): void
    {
        $this->actingAs($this->makeUser('coordinator'))->get('/placements/create')->assertForbidden();
    }

    public function test_logbook_rules(): void
    {
        $a = $this->makeStudent('2023000001');
        $b = $this->makeStudent('2023000002');
        $pending = $this->makePlacement($a, 'pending');
        $approved = $this->makePlacement($a, 'approved');
        $coordinator = $this->makeUser('coordinator');

        // belum diluluskan -> tidak boleh isi logbook
        $this->actingAs($a->user)->get("/placements/{$pending->id}/logbooks/create")->assertForbidden();
        // pelajar lain tidak boleh
        $this->actingAs($b->user)->get("/placements/{$approved->id}/logbooks")->assertForbidden();
        $this->actingAs($b->user)->get("/placements/{$approved->id}/logbooks/create")->assertForbidden();
        // pemilik boleh
        $this->actingAs($a->user)->get("/placements/{$approved->id}/logbooks/create")->assertOk();
        // koordinator boleh lihat tetapi tidak boleh isi
        $this->actingAs($coordinator)->get("/placements/{$approved->id}/logbooks")->assertOk();
        $this->actingAs($coordinator)->get("/placements/{$approved->id}/logbooks/create")->assertForbidden();

        $logbook = $this->makeLogbook($approved);
        $this->actingAs($a->user)->patch("/logbooks/{$logbook->id}/verify", [])->assertForbidden();
        $this->actingAs($coordinator)->patch("/logbooks/{$logbook->id}/verify", ['comment' => 'Baik'])->assertRedirect();
        $this->assertSame('verified', $logbook->fresh()->status);

        // selepas disahkan, pelajar tidak boleh ubah
        $this->actingAs($a->user)->get("/logbooks/{$logbook->id}/edit")->assertForbidden();
        $this->actingAs($a->user)->delete("/logbooks/{$logbook->id}")->assertForbidden();
    }

    public function test_company_permissions(): void
    {
        $student = $this->makeStudent();
        $company = $this->makeCompany();

        $this->actingAs($student->user)->get('/companies')->assertOk();
        $this->actingAs($student->user)->get('/companies/create')->assertOk();
        $this->actingAs($student->user)->get("/companies/{$company->id}/edit")->assertForbidden();
        $this->actingAs($student->user)->delete("/companies/{$company->id}")->assertForbidden();

        $this->actingAs($this->makeUser('coordinator'))->get("/companies/{$company->id}/edit")->assertOk();
    }

    public function test_only_admin_manages_coordinator_accounts(): void
    {
        $this->actingAs($this->makeUser('coordinator'))->get('/admin/coordinators')->assertForbidden();
        $this->actingAs($this->makeStudent()->user)->get('/admin/coordinators/create')->assertForbidden();

        $admin = $this->makeUser('admin');
        $this->actingAs($admin)->get('/admin/coordinators')->assertOk();

        $this->actingAs($admin)->post('/admin/coordinators', [
            'name' => 'Puan Rohana', 'email' => 'rohana@t.test',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect('/admin/coordinators');

        $this->assertSame('coordinator', User::where('email', 'rohana@t.test')->value('role'));
        $this->actingAs($admin)->post('/admin/coordinators', ['name' => '', 'email' => 'rohana@t.test'])
            ->assertSessionHasErrors(['name', 'email', 'password']);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/placements')->assertRedirect('/login');
        $this->get('/students')->assertRedirect('/login');
        $this->get('/admin/coordinators')->assertRedirect('/login');
    }
}
