<?php

namespace Tests\Feature;

use App\Mail\StudentInvite;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class StudentImportTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    private function csv(string $body, string $sep = ','): UploadedFile
    {
        $header = implode($sep, ['nama', 'emel', 'no_pelajar', 'no_kp', 'kod_program', 'semester', 'telefon']);

        return UploadedFile::fake()->createWithContent('pelajar.csv', "\xEF\xBB\xBF".$header."\r\n".$body);
    }

    public function test_admin_imports_students_and_bad_rows_are_reported(): void
    {
        Mail::fake();
        $this->makeProgramme('CS110');
        $this->makeStudent('2023000009');
        $file = $this->csv(implode("\r\n", [
            'Ahmad,AHMAD@t.test,2023000001,30101101234,cs110,4,123456789',   // Excel membuang sifar di hadapan
            'Ulang,ahmad@t.test,2023000002,030101101234,CS110,4,012',        // emel berulang dalam fail
            'Lama,baru@t.test,2023000009,030101101234,CS110,4,012',          // no. pelajar sudah ada
            'Salah,salah@t.test,2023000003,3.01E+10,XX99,40,012',
            ',,,,,,',
        ]));

        $this->actingAs($this->makeUser('admin'))->post('/students/import', ['file' => $file])->assertRedirect('/students/import');

        $result = session('result');
        $this->assertSame(1, $result['created']);
        $this->assertSame([3, 4, 5], array_column($result['errors'], 'line'));
        $student = Student::where('student_no', '2023000001')->first();
        $this->assertSame('030101101234', $student->ic_no);
        $this->assertSame('0123456789', $student->phone);
        $this->assertSame('ahmad@t.test', $student->user->email);
        $this->assertSame('student', $student->user->role);
        Mail::assertSent(StudentInvite::class, 1);
        $this->get('/students/import')->assertOk()->assertSee('Baris yang dilangkau');
    }

    public function test_student_sets_password_from_the_emailed_link_and_logs_in(): void
    {
        Mail::fake();
        $this->makeProgramme('CS110');
        $this->actingAs($this->makeUser('admin'))
            ->post('/students/import', ['file' => $this->csv('Aina;aina@t.test;2023000005;030202105678;CS110;4;0198765432', ';')]);

        $link = null;
        Mail::assertSent(StudentInvite::class, function ($mail) use (&$link) {
            $link = $mail->link;

            return $mail->hasTo('aina@t.test');
        });

        auth()->logout();
        $this->get($link)->assertOk()->assertSee('aina@t.test');
        $data = ['token' => basename(parse_url($link, PHP_URL_PATH)), 'email' => 'aina@t.test', 'password' => 'rahsia123', 'password_confirmation' => 'rahsia123'];
        $this->post('/kata-laluan', $data)->assertRedirect('/login');
        $this->post('/kata-laluan', $data)->assertSessionHasErrors('password');
        $this->post('/login', ['email' => 'aina@t.test', 'password' => 'rahsia123']);
        $this->assertAuthenticatedAs(User::where('email', 'aina@t.test')->first());
    }

    public function test_coordinator_is_limited_to_own_programme_and_students_cannot_import(): void
    {
        Mail::fake();
        $this->makeProgramme('BA242');
        $coordinator = $this->makeUser('coordinator');   // menyelia CS110

        $this->actingAs($coordinator)->post('/students/import', ['file' => $this->csv('A,a@t.test,2023000001,030101101234,BA242,4,012')]);
        $this->assertSame(0, session('result')['created']);
        $this->actingAs($coordinator)->get('/students/import/template')->assertOk();

        $student = $this->makeStudent('2023000007');
        $this->actingAs($student->user)->get('/students/import')->assertForbidden();
        $this->actingAs($student->user)->post('/students/import', [])->assertForbidden();
        $this->actingAs($student->user)->post("/students/{$student->id}/invite")->assertForbidden();
    }

    public function test_wrong_file_is_rejected(): void
    {
        $this->actingAs($this->makeUser('admin'))
            ->post('/students/import', ['file' => UploadedFile::fake()->createWithContent('x.csv', "name,email\r\na,b")])
            ->assertSessionHasErrors('file');
    }
}
