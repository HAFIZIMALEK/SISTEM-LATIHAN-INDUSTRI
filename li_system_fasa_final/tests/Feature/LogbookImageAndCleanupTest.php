<?php

namespace Tests\Feature;

use App\Models\LogbookImage;
use App\Models\Placement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class LogbookImageAndCleanupTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');
    }

    /** Pelajar menghantar logbook dengan satu gambar melalui borang sebenar */
    private function uploadImage(Placement $placement): LogbookImage
    {
        $this->actingAs($placement->student->user)->post(route('placements.logbooks.store', $placement), [
            'week_no' => 1, 'week_start' => '2027-03-01', 'week_end' => '2027-03-07', 'activities' => 'Belajar',
            'images' => [UploadedFile::fake()->image('bukti.jpg')],
        ])->assertSessionHasNoErrors()->assertRedirect();

        return LogbookImage::firstOrFail();
    }

    public function test_images_are_private_and_only_visible_to_owner_and_supervising_staff(): void
    {
        $placement = $this->makePlacement($this->makeStudent('2023000001'), 'approved');
        $image = $this->uploadImage($placement);
        $url = route('logbooks.image', $image);

        Storage::disk('local')->assertExists($image->image_path);
        Storage::disk('public')->assertMissing($image->image_path);

        $this->get(route('placements.logbooks.index', $placement))->assertOk()->assertSee($url);
        $this->get(route('logbooks.edit', $image->logbook))->assertOk()->assertSee($url);
        $this->get($url)->assertOk()->assertHeader('Content-Type', 'image/jpeg');
        $this->actingAs($this->makeUser('coordinator'))->get($url)->assertOk();
        $this->actingAs($this->makeUser('admin'))->get($url)->assertOk();
        $this->actingAs($this->makeUser('coordinator', null, $this->makeProgramme('CS999')))->get($url)->assertForbidden();
        $this->actingAs($this->makeStudent('2023000002')->user)->get($url)->assertForbidden();
        auth()->logout();
        $this->get($url)->assertRedirect('/login');
    }

    public function test_deleting_a_logbook_removes_its_images(): void
    {
        $image = $this->uploadImage($this->makePlacement($this->makeStudent(), 'approved'));

        $this->delete(route('logbooks.destroy', $image->logbook))->assertRedirect();

        Storage::disk('local')->assertMissing($image->image_path);
        $this->assertDatabaseCount('logbook_images', 0);
    }

    public function test_deleting_a_placement_removes_logbook_images(): void
    {
        $placement = $this->makePlacement($this->makeStudent(), 'approved');
        $image = $this->uploadImage($placement);

        $this->actingAs($this->makeUser('admin'))->delete(route('placements.destroy', $placement))->assertRedirect();

        Storage::disk('local')->assertMissing($image->image_path);
        $this->assertDatabaseCount('logbooks', 0);
    }

    public function test_deleting_a_student_removes_all_their_files(): void
    {
        $student = $this->makeStudent();
        $image = $this->uploadImage($this->makePlacement($student, 'approved'));

        Storage::disk('public')->put('resume-photos/x.jpg', 'x');
        Storage::disk('local')->put('avatars/x.jpg', 'x');
        $this->completeResume($student)->forceFill(['photo_path' => 'resume-photos/x.jpg'])->save();
        $student->user->forceFill(['avatar_path' => 'avatars/x.jpg'])->save();

        $this->actingAs($this->makeUser('admin'))->delete(route('students.destroy', $student))->assertRedirect();

        $this->assertDatabaseCount('students', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->assertDatabaseMissing('logbook_images', ['id' => $image->id]);
    }

    public function test_migration_moves_existing_images_to_private_disk(): void
    {
        $logbook = $this->makeLogbook($this->makePlacement($this->makeStudent(), 'approved'));
        $logbook->images()->create(['image_path' => 'logbook-evidence/1/lama.jpg']);
        $logbook->images()->create(['image_path' => 'logbook-evidence/1/hilang.jpg']); // fail tiada: tidak boleh gagal
        Storage::disk('public')->put('logbook-evidence/1/lama.jpg', 'kandungan');

        $migration = require database_path('migrations/2026_12_25_000001_move_logbook_images_to_private_disk.php');
        $migration->up();

        Storage::disk('public')->assertMissing('logbook-evidence/1/lama.jpg');
        $this->assertSame('kandungan', Storage::disk('local')->get('logbook-evidence/1/lama.jpg'));

        $migration->down();
        Storage::disk('public')->assertExists('logbook-evidence/1/lama.jpg');
    }

    public function test_student_phone_is_required_and_limited_but_optional_for_staff(): void
    {
        $student = $this->makeStudent();

        $this->actingAs($student->user)->put('/profile', ['name' => 'A', 'phone' => ''])->assertSessionHasErrors('phone');
        $this->put('/profile', ['name' => 'A', 'phone' => str_repeat('1', 21)])->assertSessionHasErrors('phone');
        $this->assertSame('012', $student->fresh()->phone);

        $this->actingAs($this->makeUser('admin'))->put('/profile', ['name' => 'Admin', 'phone' => ''])
            ->assertSessionHasNoErrors()->assertRedirect('/profile');
    }
}
