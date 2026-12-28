<?php

namespace Tests\Feature;

use App\Models\CompanySupervisor;
use App\Models\Logbook;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

/** Aliran pengesahan logbook: pelajar isi -> SV sahkan -> koordinator sahkan. */
class LogbookFlowTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    public function test_coordinator_waits_for_active_supervisor(): void
    {
        $placement = $this->makePlacement($this->makeStudent(), 'approved');
        $logbook = $this->makeLogbook($placement);
        $sv = new CompanySupervisor(['company_id' => $placement->company_id, 'name' => 'Kamal', 'email' => 'k@acme.test']);
        $sv->grant();
        $verify = route('logbooks.verify', $logbook);
        $page = route('placements.logbooks.index', $placement);

        $this->actingAs($this->makeUser('coordinator'));
        $this->get($page)->assertOk()->assertSee('Menunggu SV sahkan dahulu')->assertDontSee($verify);
        $this->patch($verify)->assertForbidden();
        $this->assertSame('submitted', $logbook->fresh()->status);
        $this->get('/logbooks')->assertOk()->assertSee('1 menunggu SV');
        $this->get('/logbooks?ready=1')->assertOk()->assertSee('Tiada logbook yang menunggu pengesahan anda');
        $this->get('/dashboard')->assertOk()->assertSee('0 logbook sedia untuk disahkan');

        $this->get($sv->link());
        $this->patch(route('sv.review', [$placement->id, $logbook->id]), ['action' => 'verify'])->assertSessionHas('success');
        $this->get(route('sv.show', $placement->id))->assertSee('Menunggu pengesahan koordinator');

        $this->get('/dashboard')->assertSee('1 logbook sedia untuk disahkan');
        $this->get('/logbooks?ready=1')->assertSee('1 sedia untuk anda sahkan')->assertDontSee('menunggu SV');
        $this->get($page)->assertSee($verify);
        $this->patch($verify, ['comment' => 'OK'])->assertRedirect();
        $this->assertSame('verified', $logbook->fresh()->status);
        $this->get(route('sv.show', $placement->id))->assertSee('Koordinator telah mengesahkan');
    }

    public function test_coordinator_verifies_directly_without_active_supervisor(): void
    {
        $placement = $this->makePlacement($this->makeStudent(), 'approved');
        $logbook = $this->makeLogbook($placement);
        $sv = new CompanySupervisor(['company_id' => $placement->company_id, 'name' => 'Kamal', 'email' => 'k@acme.test']);
        $sv->grant();
        $this->assertSame([0, 1], [Logbook::readyForCoordinator()->count(), Logbook::waitingForSupervisor()->count()]);

        $sv->revoke();
        $this->assertSame([1, 0], [Logbook::readyForCoordinator()->count(), Logbook::waitingForSupervisor()->count()]);
        $this->actingAs($this->makeUser('coordinator'))->get(route('placements.logbooks.index', $placement))->assertSee('koordinator boleh mengesahkan terus');
        $this->patch(route('logbooks.verify', $logbook))->assertRedirect();
        $this->assertSame('verified', $logbook->fresh()->status);
    }

    public function test_student_sees_whose_turn_it_is_and_foreign_coordinator_is_denied(): void
    {
        $placement = $this->makePlacement($this->makeStudent(), 'approved');
        $logbook = $this->makeLogbook($placement);
        (new CompanySupervisor(['company_id' => $placement->company_id, 'name' => 'Kamal', 'email' => 'k@acme.test']))->grant();

        $this->actingAs($placement->student->user)->get(route('placements.logbooks.index', $placement))->assertOk()->assertSee('Menunggu SV sahkan dahulu');
        $this->patch(route('logbooks.verify', $logbook))->assertForbidden();
        $this->actingAs($this->makeUser('coordinator', null, $this->makeProgramme('CS999')))->patch(route('logbooks.verify', $logbook))->assertForbidden();
    }
}
