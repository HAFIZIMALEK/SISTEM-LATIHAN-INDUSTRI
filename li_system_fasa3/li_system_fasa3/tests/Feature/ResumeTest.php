<?php

namespace Tests\Feature;

use App\Models\Resume;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResumeTest extends TestCase
{
    use RefreshDatabase;

    private function student(string $no = '2023000001'): Student
    {
        $u = User::create(['name' => 'Lorna Alvarado', 'email' => "$no@t.test", 'role' => 'student', 'password' => 'password']);

        return Student::create(['user_id' => $u->id, 'student_no' => $no, 'ic_no' => '1', 'programme' => 'CS110', 'semester' => 3, 'phone' => '012']);
    }

    private function payload(array $over = []): array
    {
        return array_replace([
            'headline' => 'Sales Representative',
            'about' => 'Hello',
            'phone' => '012-111', 'email' => 'a@b.test', 'address' => 'KL',
            'educations' => [['institution' => 'UiTM', 'qualification' => 'Diploma', 'start_year' => 2023, 'end_year' => ''], ['institution' => '', 'qualification' => '', 'start_year' => '', 'end_year' => '']],
            'experiences' => [['position' => 'Intern', 'company' => 'ACME', 'start_year' => 2022, 'end_year' => 2023, 'description' => 'x']],
            'skills' => [['name' => 'PHP'], ['name' => 'SQL']],
            'languages' => [['name' => 'English', 'level' => 'Fluent']],
            'references' => [['name' => 'Ali', 'position' => 'HR', 'company' => 'ACME', 'phone' => '1', 'email' => 'ali@x.test']],
        ], $over);
    }

    public function test_student_saves_resume_into_separate_tables(): void
    {
        Storage::fake('public');
        $s = $this->student();

        $this->actingAs($s->user)->get('/resume')->assertOk();
        $this->actingAs($s->user)->put('/resume', $this->payload(['photo' => UploadedFile::fake()->image('p.jpg', 600, 400)]))
            ->assertRedirect('/resume/preview');

        $r = Resume::first();
        $this->assertSame('Sales Representative', $r->headline);
        $this->assertNotNull($r->photo_path);
        Storage::disk('public')->assertExists($r->photo_path);
        $this->assertSame('012-111', $r->contact->phone);
        $this->assertCount(1, $r->educations);      // baris kosong dibuang
        $this->assertNull($r->educations[0]->end_year);
        $this->assertCount(2, $r->skills);
        $this->assertCount(1, $r->languages);
        $this->assertCount(1, $r->references);

        // kemas kini menggantikan rekod, bukan menggandakan
        $this->actingAs($s->user)->put('/resume', $this->payload(['skills' => [['name' => 'Only']]]))->assertRedirect();
        $this->assertSame(1, Resume::count());
        $this->assertCount(1, $r->fresh()->skills);

        $fresh = User::find($s->user_id); // elak relasi ter-cache daripada request terdahulu
        $this->actingAs($fresh)->get('/resume/preview')->assertOk()->assertSee('LORNA')->assertSee('Sales Representative');
        $this->actingAs($fresh)->get('/resume/pdf')->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    public function test_validation_errors(): void
    {
        $s = $this->student();
        $bad = $this->payload(['headline' => '', 'educations' => [['institution' => 'X', 'start_year' => 2024, 'end_year' => 2020]], 'skills' => array_fill(0, 11, ['name' => 'a'])]);
        $this->actingAs($s->user)->put('/resume', $bad)
            ->assertSessionHasErrors(['headline', 'educations.0.end_year', 'skills']);
        $this->assertSame(0, Resume::count());
    }

    public function test_access_control(): void
    {
        $s = $this->student();
        $other = $this->student('2023000002');
        $admin = User::create(['name' => 'A', 'email' => 'a@t.test', 'role' => 'admin', 'password' => 'password']);

        $this->actingAs($s->user)->put('/resume', $this->payload());

        $this->actingAs($admin)->get('/resume')->assertForbidden();
        $this->actingAs($admin)->get("/students/{$s->id}/resume")->assertOk()->assertSee('Sales Representative');
        $this->actingAs($admin)->get("/students/{$s->id}/resume/pdf")->assertOk();
        $this->actingAs($admin)->get("/students/{$other->id}/resume")->assertOk()->assertSee('belum mengisi');
        $this->actingAs($other->user)->get("/students/{$s->id}/resume")->assertForbidden();
        $this->actingAs($other->user)->get('/resume/preview')->assertRedirect('/resume');
    }

    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/resume')->assertRedirect('/login');
    }
}
