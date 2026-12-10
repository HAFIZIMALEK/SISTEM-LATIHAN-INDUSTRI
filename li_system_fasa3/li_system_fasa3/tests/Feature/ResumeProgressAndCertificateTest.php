<?php

namespace Tests\Feature;

use App\Models\Resume;
use App\Models\ResumeCertificate;
use App\Models\User;
use App\Support\ResumeProgress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class ResumeProgressAndCertificateTest extends TestCase
{
    use CreatesUsers;
    use RefreshDatabase;

    private function resumePayload(array $over = []): array
    {
        return array_replace([
            'headline' => 'Web Developer', 'about' => 'Hello', 'phone' => '012', 'email' => 'a@b.test', 'address' => 'KL',
            'educations' => [['institution' => 'UiTM', 'qualification' => 'Diploma', 'start_year' => 2023, 'end_year' => '']],
            'skills' => [['name' => 'PHP']],
            'projects' => [['title' => 'Sistem LI', 'year' => 2026, 'description' => 'Laravel']],
        ], $over);
    }

    private function pdf(string $content = "%PDF-1.4 RAHSIA-SIJIL-123"): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('sijil.pdf', $content);
    }

    private function upload(User $user, array $over = [])
    {
        return $this->actingAs($user)->post('/resume/certificates', array_replace([
            'title' => 'Sijil Laravel', 'issuer' => 'Udemy', 'issued_year' => 2026, 'file' => $this->pdf(),
        ], $over));
    }

    // ------------------------------------------------------------ meter

    public function test_progress_calculation(): void
    {
        $this->assertSame(0, ResumeProgress::for(null)['percent']);

        $student = $this->makeStudent();
        $resume = Resume::create(['student_id' => $student->id, 'headline' => 'Dev']);
        $this->assertSame(0, ResumeProgress::for($resume)['percent']); // tiada About Me

        $resume->update(['about' => 'Saya pelajar']);
        $this->assertSame(20, ResumeProgress::for($resume->fresh())['percent']);

        $resume->contact()->create(['phone' => '1', 'email' => 'a@b.test', 'address' => 'KL']);
        $resume->educations()->create(['institution' => 'UiTM', 'start_year' => 2023, 'sort_order' => 0]);
        $resume->skills()->create(['name' => 'PHP', 'sort_order' => 0]);
        $this->assertSame(80, ResumeProgress::for($resume->fresh())['percent']);
        $this->assertFalse(ResumeProgress::for($resume->fresh())['complete']);

        $resume->projects()->create(['title' => 'P', 'sort_order' => 0]);
        $final = ResumeProgress::for($resume->fresh());
        $this->assertSame(100, $final['percent']);
        $this->assertTrue($final['complete']);
    }

    public function test_contact_without_address_is_incomplete(): void
    {
        $resume = $this->completeResume($this->makeStudent());
        $resume->contact()->update(['address' => null]);

        $this->assertSame(80, ResumeProgress::for($resume->fresh())['percent']);
    }

    public function test_meter_is_shown_on_resume_pages(): void
    {
        $student = $this->makeStudent();
        $this->actingAs($student->user)->get('/resume')->assertOk()->assertSee('Kemajuan resume')->assertSee('0%');

        $this->actingAs($student->user)->put('/resume', $this->resumePayload())->assertRedirect('/resume/preview');
        $fresh = User::find($student->user_id);
        $this->actingAs($fresh)->get('/resume/preview')->assertOk()->assertSee('100%')->assertSee('Sistem LI');
    }

    // ------------------------------------------------------------ projek

    public function test_projects_saved_in_separate_table_and_in_pdf(): void
    {
        $student = $this->makeStudent();
        $this->actingAs($student->user)->put('/resume', $this->resumePayload([
            'projects' => [['title' => 'A', 'year' => 2025, 'description' => 'x'], ['title' => 'B', 'year' => '', 'description' => ''], ['title' => '', 'year' => '', 'description' => '']],
        ]))->assertRedirect();

        $resume = Resume::firstOrFail();
        $this->assertCount(2, $resume->projects);
        $this->assertDatabaseCount('resume_projects', 2);

        $fresh = User::find($student->user_id);
        $this->actingAs($fresh)->get('/resume/pdf')->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    public function test_project_validation(): void
    {
        $student = $this->makeStudent();
        $this->actingAs($student->user)->put('/resume', $this->resumePayload([
            'projects' => array_fill(0, 5, ['title' => 'X']),
        ]))->assertSessionHasErrors('projects');

        $this->actingAs($student->user)->put('/resume', $this->resumePayload([
            'projects' => [['title' => 'X', 'year' => 1800]],
        ]))->assertSessionHasErrors('projects.0.year');
    }

    // ------------------------------------------------------------ butang permohonan

    public function test_application_is_blocked_until_resume_complete(): void
    {
        $student = $this->makeStudent();

        $this->actingAs($student->user)->get('/placements/create')->assertRedirect('/resume');
        $this->actingAs($student->user)->post('/placements', [])->assertForbidden();
        $this->actingAs($student->user)->get('/placements')->assertOk()->assertSee('Permohonan baharu')->assertSee('bi-lock-fill', false);
        $this->actingAs($student->user)->get('/dashboard')->assertOk()->assertSee('Lengkapkan resume')->assertSee('Kemajuan resume');
        $this->assertSame(0, \App\Models\Placement::count());

        $this->completeResume($student);
        $complete = User::find($student->user_id);
        $this->actingAs($complete)->get('/placements/create')->assertOk();
        $this->actingAs($complete)->get('/placements')->assertDontSee('bi-lock-fill', false);
        $this->actingAs($complete)->get('/dashboard')->assertDontSee('Kemajuan resume');
    }

    // ------------------------------------------------------------ sijil

    public function test_certificate_is_stored_encrypted_and_served_decrypted_to_owner(): void
    {
        Storage::fake('local');
        $student = $this->makeStudent();
        $this->completeResume($student);

        $this->upload($student->user)->assertRedirect();

        $cert = ResumeCertificate::firstOrFail();
        $this->assertSame('application/pdf', $cert->mime);
        $this->assertStringStartsWith('certificates/', $cert->path);

        // pada disk: bukan teks asal, tidak mengandungi kandungan jelas
        $raw = Storage::disk('local')->get($cert->path);
        $this->assertStringNotContainsString('RAHSIA-SIJIL-123', $raw);
        $this->assertStringNotContainsString('%PDF', $raw);

        // pemilik menerima kandungan asal
        $response = $this->actingAs(User::find($student->user_id))->get("/certificates/{$cert->id}");
        $response->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertSame("%PDF-1.4 RAHSIA-SIJIL-123", $response->getContent());
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->assertSame('nosniff', $response->headers->get('X-Content-Type-Options'));
    }

    public function test_only_authorised_users_can_view_certificate(): void
    {
        Storage::fake('local');
        $cs = $this->makeProgramme('CS110');
        $ba = $this->makeProgramme('BA220');
        $owner = $this->makeStudent('2023000001', $cs);
        $this->completeResume($owner);
        $this->upload($owner->user)->assertRedirect();
        $cert = ResumeCertificate::firstOrFail();
        $url = "/certificates/{$cert->id}";

        $this->actingAs($this->makeStudent('2023000002', $cs)->user)->get($url)->assertForbidden();
        $this->actingAs($this->makeUser('coordinator', null, $ba))->get($url)->assertForbidden();
        $this->actingAs($this->makeUser('coordinator', null, $cs))->get($url)->assertOk();
        $this->actingAs($this->makeUser('admin'))->get($url)->assertOk();

        auth()->logout();
        $this->get($url)->assertRedirect('/login');
    }

    public function test_certificate_upload_validation(): void
    {
        Storage::fake('local');
        $student = $this->makeStudent();

        // belum ada resume
        $this->upload($student->user)->assertRedirect('/resume')->assertSessionHas('error');

        $this->completeResume($student);
        $user = User::find($student->user_id);

        $this->upload($user, ['file' => UploadedFile::fake()->create('skrip.php', 10, 'text/x-php')])->assertSessionHasErrors('file');
        $this->upload($user, ['file' => UploadedFile::fake()->create('besar.pdf', 4000, 'application/pdf')])->assertSessionHasErrors('file');
        $this->upload($user, ['title' => ''])->assertSessionHasErrors('title');
        // nama .pdf tetapi kandungan sebenar teks biasa
        // (fail sebenar di cakera supaya pengesanan mime membaca kandungan, bukan nama)
        $tmp = tempnam(sys_get_temp_dir(), 'palsu');
        file_put_contents($tmp, 'hanya teks biasa, bukan pdf');
        $this->upload($user, ['file' => new UploadedFile($tmp, 'palsu.pdf', null, null, true)])->assertSessionHasErrors('file');
        @unlink($tmp);
        $this->assertSame(0, ResumeCertificate::count());
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_certificate_limit_per_resume(): void
    {
        Storage::fake('local');
        $student = $this->makeStudent();
        $this->completeResume($student);
        $user = User::find($student->user_id);

        for ($i = 0; $i < ResumeCertificate::MAX_PER_RESUME; $i++) {
            $this->upload($user, ['file' => $this->pdf("%PDF-1.4 sijil $i")])->assertRedirect();
        }
        $this->upload($user)->assertSessionHasErrors('file');
        $this->assertSame(ResumeCertificate::MAX_PER_RESUME, ResumeCertificate::count());
    }

    public function test_only_owner_can_delete_certificate_and_file_is_removed(): void
    {
        Storage::fake('local');
        $owner = $this->makeStudent('2023000001');
        $this->completeResume($owner);
        $this->upload($owner->user)->assertRedirect();
        $cert = ResumeCertificate::firstOrFail();

        $this->actingAs($this->makeStudent('2023000002')->user)->delete("/certificates/{$cert->id}")->assertForbidden();
        $this->actingAs($this->makeUser('admin'))->delete("/certificates/{$cert->id}")->assertForbidden();
        Storage::disk('local')->assertExists($cert->path);

        $this->actingAs(User::find($owner->user_id))->delete("/certificates/{$cert->id}")->assertRedirect();
        $this->assertDatabaseCount('resume_certificates', 0);
        Storage::disk('local')->assertMissing($cert->path);
    }

    public function test_deleting_student_removes_encrypted_files(): void
    {
        Storage::fake('local');
        $student = $this->makeStudent();
        $this->completeResume($student);
        $this->upload($student->user)->assertRedirect();
        $path = ResumeCertificate::firstOrFail()->path;

        $this->actingAs($this->makeUser('admin'))->delete("/students/{$student->id}")->assertRedirect();

        $this->assertDatabaseCount('resume_certificates', 0);
        Storage::disk('local')->assertMissing($path);
    }

    public function test_missing_or_undecryptable_file_returns_404(): void
    {
        Storage::fake('local');
        $student = $this->makeStudent();
        $this->completeResume($student);
        $this->upload($student->user)->assertRedirect();
        $cert = ResumeCertificate::firstOrFail();

        Storage::disk('local')->put($cert->path, 'bukan-ciphertext-sah');
        $this->actingAs(User::find($student->user_id))->get("/certificates/{$cert->id}")->assertNotFound();
    }

    public function test_certificates_listed_on_resume_pages_without_exposing_files(): void
    {
        Storage::fake('local');
        $student = $this->makeStudent();
        $this->completeResume($student);
        $this->upload($student->user)->assertRedirect();

        $this->actingAs(User::find($student->user_id))->get('/resume')->assertSee('Sijil Laravel');
        $this->actingAs($this->makeUser('coordinator'))->get("/students/{$student->id}/resume")
            ->assertOk()->assertSee('Sijil Laravel');
    }
}
