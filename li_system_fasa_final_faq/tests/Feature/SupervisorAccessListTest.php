<?php

namespace Tests\Feature;

use App\Models\CompanySupervisor;
use App\Models\Placement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class SupervisorAccessListTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    private function placement(string $no, string $name, string $status = 'approved', ?\App\Models\Programme $programme = null): Placement
    {
        $placement = $this->makePlacement($this->makeStudent($no, $programme), $status);
        $placement->student->user->update(['name' => $name]);

        return $placement;
    }

    public function test_coordinator_finds_student_and_grants_access_from_the_list(): void
    {
        Mail::fake();
        $aina = $this->placement('2023000001', 'Aina Sofea');
        $this->placement('2023000002', 'Badrul Hisham');
        $this->placement('2023000003', 'Citra Pending', 'pending');
        $this->placement('2023000004', 'Dina Lain', 'approved', $this->makeProgramme('CS999'));
        $url = route('supervisor-access.index');

        $this->actingAs($aina->student->user)->get($url)->assertForbidden();
        $this->actingAs($this->makeUser('coordinator'))->get($url)->assertOk()
            ->assertSee('Aina Sofea')->assertSee('Badrul Hisham')->assertDontSee('Citra Pending')->assertDontSee('Dina Lain')
            ->assertSee('Belum ada SV aktif (2)');
        $this->get($url.'?q=aina')->assertSee('Aina Sofea')->assertDontSee('Badrul Hisham');
        $this->get($url.'?q=2023000004')->assertSee('Tiada pelajar dijumpai');

        $this->from($url)->post(route('companies.supervisors.store', $aina->company), ['sv_name' => 'Kamal', 'sv_email' => 'K@acme.test'])->assertRedirect($url)->assertSessionHas('success');
        $this->get($url.'?status=ada')->assertSee('Aina Sofea')->assertDontSee('Badrul Hisham')->assertSee('Salin pautan');
        $this->get($url.'?status=tiada')->assertSee('Badrul Hisham')->assertDontSee('Aina Sofea');

        CompanySupervisor::sole()->revoke();
        $this->get($url.'?q=aina')->assertSee('Tidak aktif')->assertSee('Aktifkan')->assertDontSee('data-copy="http', false);
    }

    public function test_other_active_supervisor_is_shown(): void
    {
        $placement = $this->placement('2023000001', 'Aina Sofea');
        (new CompanySupervisor(['company_id' => $placement->company_id, 'name' => 'Puan Lain', 'email' => 'lain@acme.test']))->grant();

        $this->actingAs($this->makeUser('admin'))->get(route('supervisor-access.index', ['q' => 'puan lain']))->assertOk()
            ->assertSee('Belum diberi akses')->assertSee('SV lain yang aktif: Puan Lain')->assertSee('Belum ada SV aktif (0)');
    }

    public function test_placement_page_shows_access_card_to_staff_after_approval(): void
    {
        $approved = $this->placement('2023000001', 'Aina Sofea');
        $pending = $this->placement('2023000002', 'Badrul Hisham', 'pending');

        $this->actingAs($approved->student->user)->get(route('placements.show', $approved))->assertOk()->assertDontSee('Akses portal SV');
        $this->actingAs($this->makeUser('coordinator'))->get(route('placements.show', $approved))->assertOk()->assertSee('Akses portal SV')->assertSee('Belum diberi akses');
        $this->get(route('placements.show', $pending))->assertOk()->assertDontSee('Akses portal SV');
    }
}
