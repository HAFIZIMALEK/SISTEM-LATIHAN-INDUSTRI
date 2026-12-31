<?php

namespace Tests\Feature;

use App\Mail\SupervisorAccessMail;
use App\Models\CompanySupervisor;
use App\Models\Placement;
use App\Support\LogbookPdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class SupervisorPortalTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    private function access(Placement $placement): CompanySupervisor
    {
        $sv = new CompanySupervisor(['company_id' => $placement->company_id, 'name' => 'Encik Kamal', 'email' => 'k@acme.test']);
        $sv->grant();

        return $sv;
    }

    public function test_staff_grants_access_and_link_is_emailed(): void
    {
        Mail::fake();
        $placement = $this->makePlacement($this->makeStudent(), 'approved');
        $company = $placement->company;
        $url = route('companies.supervisors.store', $company);
        $data = ['sv_name' => 'Kamal', 'sv_email' => 'K@acme.test'];

        $this->post($url, $data)->assertRedirect(route('login'));
        $this->actingAs($placement->student->user)->post($url, $data)->assertForbidden();
        $this->get(route('companies.show', $company))->assertOk()->assertDontSee('Akses portal SV');

        $this->actingAs($this->makeUser('coordinator'))->get(route('companies.show', $company))->assertOk()->assertSee('Belum diberi akses');
        $this->post($url, ['sv_name' => 'X', 'sv_email' => $placement->student->user->email])->assertSessionHasErrors('sv_email');
        $this->post($url, $data)->assertSessionHas('success');
        $this->post($url, $data)->assertSessionHas('success');

        $sv = CompanySupervisor::sole();
        $this->assertSame('2027-09-12', $sv->expires_at->format('Y-m-d'));
        Mail::assertSent(SupervisorAccessMail::class, fn ($m) => $m->hasTo('k@acme.test') && str_contains($m->render(), '/sv/masuk/'));
        $this->get(route('companies.show', $company))->assertSee('Salin pautan')->assertDontSee('Belum diberi akses');
    }

    public function test_link_opens_portal_and_hides_private_data(): void
    {
        $placement = $this->makePlacement($this->makeStudent('2023000001'), 'approved');
        $placement->student->update(['ic_no' => '040512-10-1234', 'address' => 'Rumah Rahsia', 'cgpa' => 3.87, 'birth_place' => 'Klang']);
        $sv = $this->access($placement);

        $this->get('/sv')->assertForbidden();
        $this->get($sv->link().'x')->assertForbidden();
        $this->get('/sv/masuk/'.$sv->id.'/1')->assertForbidden();
        $this->get($sv->link())->assertRedirect('/sv');
        $this->assertNotNull($sv->fresh()->last_access_at);

        $this->get('/sv')->assertOk()->assertSee('2023000001');
        $this->get(route('sv.show', $placement->id))->assertOk()
            ->assertDontSee('040512')->assertDontSee('Rumah Rahsia')->assertDontSee('3.87')->assertDontSee('Klang');

        // Tab maklumat: resume dipaparkan tanpa alamat rumah dan rujukan
        $resume = $this->completeResume($placement->student);
        $resume->contact->update(['address' => 'Alamat Resume Rahsia']);
        $resume->references()->create(['name' => 'Rujukan Rahsia', 'phone' => '019', 'sort_order' => 0]);
        foreach (['/sv', route('sv.show', [$placement->id, 'tab' => 'maklumat'])] as $url) {
            $this->get($url)->assertOk()->assertSee('Pengajian')->assertSee('Latihan industri')
                ->assertDontSee('040512')->assertDontSee('Rahsia')->assertDontSee('3.87')->assertDontSee('Klang');
        }
        $this->get($url)->assertSee('Kemahiran')->assertSee('Sistem LI')->assertSee($placement->student->user->email);

        $this->get('/dashboard')->assertRedirect(route('login')); // sesi SV bukan log masuk
    }

    public function test_only_approved_current_students_of_the_same_company_are_reachable(): void
    {
        Storage::fake('local');
        $mine = $this->makePlacement($this->makeStudent('2023000001'), 'approved');
        $other = $this->makePlacement($this->makeStudent('2023000002'), 'approved');
        $pending = $this->makePlacement($this->makeStudent('2023000003'));
        $old = $this->makePlacement($this->makeStudent('2023000004'), 'approved');
        $pending->update(['company_id' => $mine->company_id]);
        $old->update(['company_id' => $mine->company_id, 'start_date' => '2020-01-01', 'end_date' => '2020-06-01']);

        $image = fn ($p) => $this->makeLogbook($p)->images()->create(['image_path' => UploadedFile::fake()->image('a.jpg')->store('logbook-evidence/1', 'local')]);
        [$myImage, $otherImage] = [$image($mine), $image($other)];

        $this->get($this->access($mine)->link());
        $this->get('/sv')->assertSee('2023000001')->assertDontSee('2023000002')->assertDontSee('2023000003')->assertDontSee('2023000004');
        foreach ([$other, $pending, $old] as $p) {
            $this->get(route('sv.show', $p->id))->assertNotFound();
        }
        $this->get(route('sv.image', $myImage))->assertOk();
        $this->get(route('sv.image', $otherImage))->assertNotFound();
        $this->patch(route('sv.review', [$mine->id, $otherImage->logbook_id]), ['action' => 'verify'])->assertNotFound();
        $this->assertNull($otherImage->logbook->fresh()->sv_verified_at);
    }

    public function test_comment_keeps_logbook_editable_and_verify_locks_it(): void
    {
        $placement = $this->makePlacement($this->makeStudent(), 'approved');
        $logbook = $this->makeLogbook($placement);
        $student = $placement->student->user;
        $url = route('sv.review', [$placement->id, $logbook->id]);
        $this->get($this->access($placement)->link());

        $this->patch($url, ['action' => 'comment'])->assertSessionHasErrorsIn('logbook'.$logbook->id, 'sv_comment');
        $this->patch($url, ['action' => 'comment', 'sv_comment' => 'Tambah butiran'])->assertSessionHas('success');
        $this->assertTrue($student->can('update', $logbook->fresh()));

        $this->patch($url, ['action' => 'verify', 'sv_comment' => 'Kerja baik'])->assertSessionHas('success');
        $logbook->refresh();
        $this->assertNotNull($logbook->sv_verified_at);
        $this->assertSame('submitted', $logbook->status); // koordinator masih perlu mengesahkan
        $this->assertFalse($student->can('update', $logbook));
        $this->assertSame(2, $student->notifications()->count());
        $this->patch($url, ['action' => 'comment', 'sv_comment' => 'Ubah'])->assertForbidden();
        $this->get(route('sv.show', $placement->id))->assertOk()->assertSee('Kerja baik');

        $this->actingAs($this->makeUser('coordinator'))->get(route('placements.logbooks.index', $placement))->assertOk()->assertSee('Disahkan SV')->assertSee('Kerja baik');
        $this->patch(route('logbooks.verify', $logbook), ['comment' => 'OK'])->assertRedirect();
        $this->assertSame('Kerja baik', $logbook->fresh()->sv_comment);
        LogbookPdf::make($placement->fresh())->output();
    }

    public function test_revoke_and_expiry_stop_open_sessions_and_old_links(): void
    {
        $placement = $this->makePlacement($this->makeStudent(), 'approved');
        $sv = $this->access($placement);
        $link = $sv->link();
        $this->get($link);
        $this->get('/sv')->assertOk();

        $foreign = $this->makePlacement($this->makeStudent('2023000002'), 'approved')->company;
        $admin = $this->makeUser('admin');
        $this->actingAs($admin)->delete(route('companies.supervisors.revoke', [$foreign, $sv]))->assertNotFound();
        $this->delete(route('companies.supervisors.revoke', [$placement->company, $sv]))->assertSessionHas('success');
        $this->get('/sv')->assertForbidden();
        $this->get($link)->assertForbidden();

        $sv->refresh()->grant();
        $this->get($link)->assertForbidden(); // pautan lama kekal mati
        $new = $sv->link();
        $this->get($new)->assertRedirect('/sv');
        $this->travelTo($sv->expires_at->copy()->addDay());
        $this->get('/sv')->assertForbidden();
        $this->get($new)->assertForbidden();
    }

    public function test_only_inactive_supervisor_can_be_removed_and_interviews_survive(): void
    {
        Mail::fake();
        $placement = $this->makePlacement($this->makeStudent(), 'approved');
        $company = $placement->company;
        $sv = $this->access($placement);
        $url = route('companies.supervisors.destroy', [$company, $sv]);

        $this->actingAs($placement->student->user)->delete($url)->assertForbidden();
        $this->actingAs($this->makeUser('coordinator'))->delete($url)->assertSessionHas('error'); // masih aktif
        $this->assertModelExists($sv);

        // Tiada temu bual: dipadam terus
        $sv->revoke();
        $this->get(route('companies.show', $company))->assertSee($url);
        $this->delete($url)->assertSessionHas('success');
        $this->assertModelMissing($sv);
        $this->get(route('companies.show', $company))->assertOk()->assertSee('Encik Kamal dibuang')->assertDontSee($url);

        // Ada temu bual: disembunyikan, rekod kekal, dan boleh ditambah semula
        $sv = $this->access($placement);
        $oldLink = $sv->link();
        $interview = $sv->interviews()->create(['placement_id' => $placement->id, 'scheduled_at' => '2027-04-01 10:00', 'mode' => 'phone', 'location' => '013', 'status' => 'proposed']);
        $sv->revoke();
        $url = route('companies.supervisors.destroy', [$company, $sv]);
        $this->delete($url)->assertSessionHas('error'); // temu bual belum selesai
        $interview->update(['status' => 'done']);
        $this->delete($url)->assertSessionHas('success');
        $this->assertSoftDeleted($sv);
        $this->get(route('companies.show', $company))->assertDontSee($url);
        $this->get(route('interviews.show', $interview))->assertOk()->assertSee('Encik Kamal');
        $this->get(route('interviews.index'))->assertOk()->assertSee('Encik Kamal');

        $this->post(route('companies.supervisors.store', $company), ['sv_name' => 'Kamal Baharu', 'sv_email' => 'k@acme.test'])->assertSessionHas('success');
        $this->assertSame($sv->id, CompanySupervisor::sole()->id);
        $this->get($oldLink)->assertForbidden();
    }

    public function test_supervisor_can_leave(): void
    {
        $this->get($this->access($this->makePlacement($this->makeStudent(), 'approved'))->link());
        $this->post(route('sv.leave'))->assertOk()->assertSee('Anda telah keluar');
        $this->get('/sv')->assertForbidden();
    }
}
