<?php

namespace Tests\Feature;

use App\Mail\InterviewMail;
use App\Models\CompanySupervisor;
use App\Models\Interview;
use App\Models\Placement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class InterviewTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    private User $coordinator;

    private Placement $placement;

    private CompanySupervisor $sv;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        $this->coordinator = $this->makeUser('coordinator');
        $this->placement = $this->makePlacement($this->makeStudent(), 'approved', $this->coordinator);
        $this->sv = $this->grant($this->placement);
    }

    private function grant(Placement $placement): CompanySupervisor
    {
        $sv = new CompanySupervisor(['company_id' => $placement->company_id, 'name' => 'Encik Kamal', 'email' => 'k@acme.test']);
        $sv->grant();

        return $sv;
    }

    private function form(array $over = []): array
    {
        return $over + [
            'pair' => $this->placement->id.'-'.$this->sv->id, 'date' => today()->addWeek()->format('Y-m-d'), 'time' => '10:00',
            'mode' => 'online', 'location' => 'https://meet.example.test/abc', 'agenda' => 'Kemajuan pelajar',
        ];
    }

    private function make(): Interview
    {
        $this->actingAs($this->coordinator)->post(route('interviews.store'), $this->form())->assertSessionHasNoErrors();

        return Interview::latest('id')->first();
    }

    public function test_coordinator_schedules_and_supervisor_is_invited(): void
    {
        $this->actingAs($this->coordinator)->get(route('interviews.create', ['placement' => $this->placement->id]))->assertOk()->assertSee('Encik Kamal');
        $interview = $this->make();

        $this->assertSame('proposed', $interview->status);
        Mail::assertSent(InterviewMail::class, fn ($m) => $m->event === 'invited' && $m->hasTo('k@acme.test') && str_contains($m->render(), '/sv/masuk/'));
        $this->get(route('interviews.index'))->assertOk()->assertSee('Encik Kamal');
        $this->get(route('interviews.show', $interview))->assertOk()->assertSee('https://meet.example.test/abc');

        foreach ([['date' => '2020-01-01'], ['location' => 'javascript:alert(1)'], ['mode' => 'x']] as $bad) {
            $this->post(route('interviews.store'), $this->form($bad))->assertSessionHasErrors(array_key_first($bad));
        }
        $this->assertSame(1, Interview::count());
    }

    public function test_access_is_limited_to_supervising_staff(): void
    {
        $interview = $this->make();
        $foreign = $this->makeUser('coordinator', null, $this->makeProgramme('CS999'));

        $this->actingAs($foreign)->get(route('interviews.show', $interview))->assertForbidden();
        $this->patch(route('interviews.record', $interview))->assertForbidden();
        $this->post(route('interviews.store'), $this->form())->assertSessionHasErrors('pair');
        $this->get(route('interviews.index'))->assertOk()->assertDontSee('Encik Kamal');

        $this->actingAs($this->placement->student->user)->get(route('interviews.show', $interview))->assertForbidden();
        $this->get(route('interviews.index'))->assertForbidden();
        $this->actingAs($this->makeUser('admin'))->get(route('interviews.show', $interview))->assertOk();

        // SV syarikat lain tidak boleh dipasangkan dengan pelajar ini
        $other = $this->grant($this->makePlacement($this->makeStudent('2023000002'), 'approved', $this->coordinator));
        $this->actingAs($this->coordinator)->post(route('interviews.store'), $this->form(['pair' => $this->placement->id.'-'.$other->id]))->assertSessionHasErrors('pair');
    }

    public function test_supervisor_confirms_or_asks_for_another_time(): void
    {
        $interview = $this->make();
        $url = route('sv.interview', $interview->id);
        $seen = $interview->scheduled_at->format('Y-m-d H:i');

        $this->patch($url, ['action' => 'confirm', 'seen' => $seen])->assertForbidden(); // belum masuk portal
        $this->get($this->sv->link());
        $this->get('/sv')->assertOk()->assertSee('Perlu jawapan anda')->assertSee('Kemajuan pelajar');

        $this->patch($url, ['action' => 'reschedule', 'seen' => $seen])->assertSessionHasErrorsIn('interview'.$interview->id, 'sv_note');
        $this->patch($url, ['action' => 'reschedule', 'seen' => $seen, 'sv_note' => 'Khamis petang'])->assertSessionHas('success');
        $this->assertSame('reschedule', $interview->fresh()->status);
        Mail::assertSent(InterviewMail::class, fn ($m) => $m->event === 'reschedule' && $m->hasTo($this->coordinator->email) && str_contains($m->render(), 'Khamis petang'));
        $this->get(route('interviews.show', $interview))->assertSee('Khamis petang');

        $this->put(route('interviews.update', $interview), $this->form(['time' => '15:00']))->assertSessionHas('success');
        $this->assertNull($interview->fresh()->sv_note);
        Mail::assertSent(InterviewMail::class, fn ($m) => $m->event === 'changed');

        $this->patch($url, ['action' => 'confirm', 'seen' => $seen])->assertSessionHas('error'); // halaman lama
        $this->patch($url, ['action' => 'confirm', 'seen' => $interview->fresh()->scheduled_at->format('Y-m-d H:i')])->assertSessionHas('success');
        $this->assertSame('confirmed', $interview->fresh()->status);
    }

    public function test_admin_sees_the_responsible_coordinator_in_lists(): void
    {
        $this->coordinator->update(['name' => 'Puan Rosnah']);
        $interview = $this->make();
        $this->actingAs($this->makeUser('admin'));

        foreach ([route('interviews.index'), route('interviews.show', $interview), route('placements.index'), route('students.index')] as $url) {
            $this->get($url)->assertOk()->assertSee('Puan Rosnah');
        }

        $this->placement->update(['coordinator_id' => null]);
        $this->get(route('students.index'))->assertOk()->assertSee('Belum ditetapkan');
    }

    public function test_other_supervisor_cannot_answer(): void
    {
        $interview = $this->make();
        $other = $this->grant($this->makePlacement($this->makeStudent('2023000002'), 'approved'));
        $this->get($other->link());

        $this->get('/sv')->assertDontSee('Kemajuan pelajar');
        $this->patch(route('sv.interview', $interview->id), ['action' => 'confirm', 'seen' => $interview->scheduled_at->format('Y-m-d H:i')])->assertNotFound();
    }

    public function test_record_can_be_drafted_and_completed(): void
    {
        $interview = $this->make();
        $url = route('interviews.record', $interview);

        $this->patch($url, ['action' => 'draft', 'answers' => ['strengths' => 'Cepat belajar']])->assertSessionHasNoErrors();
        $this->assertSame('proposed', $interview->fresh()->status);
        $this->patch($url, ['action' => 'finish'])->assertSessionHasErrors(['summary', 'ratings.quality']);

        $ratings = array_fill_keys(array_keys(Interview::RATINGS), 4);
        $this->patch($url, ['action' => 'finish', 'ratings' => ['quality' => 9] + $ratings, 'summary' => 'x'])->assertSessionHasErrors('ratings.quality');
        $this->patch($url, ['action' => 'finish', 'ratings' => ['quality' => 5] + $ratings, 'answers' => ['strengths' => 'Cepat belajar'], 'summary' => 'Rumusan rahsia'])->assertSessionHasNoErrors();

        $interview->refresh();
        $this->assertSame('done', $interview->status);
        $this->assertSame(4.2, $interview->averageRating());
        $this->get(route('interviews.show', $interview))->assertOk()->assertSee('Cepat belajar');
        $this->put(route('interviews.update', $interview), $this->form())->assertForbidden();

        $this->get($this->sv->link());
        $this->get('/sv')->assertOk()->assertDontSee('Rumusan rahsia')->assertDontSee('Cepat belajar');
    }

    public function test_cancel_notifies_even_when_access_was_revoked(): void
    {
        $interview = $this->make();
        $this->sv->revoke();
        $this->put(route('interviews.update', $interview), $this->form())->assertSessionHas('error');
        $this->patch(route('interviews.cancel', $interview))->assertSessionHas('success');
        Mail::assertSent(InterviewMail::class, fn ($m) => $m->event === 'cancelled' && str_contains($m->render(), 'dibatalkan'));
        $this->patch(route('interviews.record', $interview), ['action' => 'draft'])->assertForbidden();
        $this->get(route('interviews.show', $interview))->assertOk()->assertDontSee('Rekod temu bual');
    }
}
