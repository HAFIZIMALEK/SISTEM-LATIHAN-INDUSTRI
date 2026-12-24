<?php

namespace Tests\Feature;

use App\Support\LogbookPdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class LogbookBookTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_owner_and_supervising_staff_can_view_and_download_the_book(): void
    {
        $placement = $this->makePlacement($this->makeStudent('2023000001'), 'approved');
        $logbook = $this->makeLogbook($placement, 'verified');
        $logbook->images()->create(['image_path' => UploadedFile::fake()->image('a.jpg', 1200, 800)->store('logbook-evidence/1', 'local')]);
        $logbook->images()->create(['image_path' => 'logbook-evidence/1/hilang.jpg']);
        $url = route('placements.logbook.pdf', $placement);

        foreach ([$placement->student->user, $this->makeUser('coordinator'), $this->makeUser('admin')] as $user) {
            $this->actingAs($user)->get($url)->assertOk()->assertDownload('buku-log-2023000001.pdf');
            $this->get($url.'?view=1')->assertOk()->assertHeader('Content-Type', 'application/pdf');
            $this->get(route('placements.logbooks.index', $placement))->assertOk()->assertSee($url);
        }

        $this->actingAs($this->makeStudent('2023000002')->user)->get($url)->assertForbidden();
        $this->actingAs($this->makeUser('coordinator', null, $this->makeProgramme('CS999')))->get($url)->assertForbidden();
    }

    public function test_book_is_not_available_before_approval(): void
    {
        $placement = $this->makePlacement($this->makeStudent());
        $this->actingAs($placement->student->user)->get(route('placements.logbook.pdf', $placement))->assertForbidden();
    }

    public function test_long_entries_flow_over_ruled_pages(): void
    {
        $placement = $this->makePlacement($this->makeStudent(), 'approved');
        $count = function () use ($placement) {
            $pdf = LogbookPdf::make($placement->fresh());
            $pdf->render();

            return $pdf->getDomPDF()->getCanvas()->get_page_count();
        };
        $this->assertSame(3 + 2, $count()); // tiada catatan: dua muka surat bergaris kosong

        $this->makeLogbook($placement)->update(['activities' => str_repeat('Membangunkan modul sistem. ', 110).str_repeat('x', 300)]);
        $this->assertSame(3 + 2, $count()); // melimpah ke muka surat bergaris kedua tanpa muka surat tambahan
    }

    public function test_student_saves_details_and_staff_saves_remarks(): void
    {
        $placement = $this->makePlacement($this->makeStudent(), 'approved');
        $details = ['birth_date' => '2004-05-06', 'birth_place' => 'Klang', 'address' => 'Rumah', 'training_address' => 'Asrama'];
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)->put(route('placements.logbook.details', $placement), $details)->assertForbidden();
        $this->actingAs($placement->student->user)->put(route('placements.logbook.details', $placement), $details)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('Asrama', $placement->fresh()->training_address);
        $this->assertSame('2004-05-06', $placement->student->fresh()->birthDate()->format('Y-m-d'));

        $this->patch(route('placements.logbook.remarks', $placement), ['logbook_remarks' => 'x'])->assertForbidden();
        $this->actingAs($admin)->patch(route('placements.logbook.remarks', $placement), ['logbook_remarks' => 'Baik'])->assertRedirect();
        $this->assertSame('Baik', $placement->fresh()->logbook_remarks);
    }

    public function test_birth_date_falls_back_to_ic_number(): void
    {
        $student = $this->makeStudent();
        $this->assertNull($student->birthDate());
        $student->ic_no = '040512-10-1234';
        $this->assertSame('2004-05-12', $student->birthDate()->format('Y-m-d'));
        $student->ic_no = '991340-10-1234';
        $this->assertNull($student->birthDate());
    }

    public function test_book_list_is_scoped(): void
    {
        $placement = $this->makePlacement($this->makeStudent('2023000001'), 'approved');

        $this->actingAs($this->makeUser('admin'))->get('/logbooks?q=2023000001')->assertOk()->assertSee('2023000001');
        $this->actingAs($this->makeUser('coordinator', null, $this->makeProgramme('CS999')))->get('/logbooks')->assertOk()->assertDontSee('2023000001');
        $this->actingAs($placement->student->user)->get('/logbooks')->assertRedirect(route('placements.logbooks.index', $placement));
        $this->actingAs($this->makeStudent('2023000003')->user)->get('/logbooks')->assertOk()->assertSee('Buku log dibuka selepas');
    }
}
