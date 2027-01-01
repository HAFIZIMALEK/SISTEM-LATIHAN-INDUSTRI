<?php

namespace Tests\Feature;

use App\Mail\CompanyContactMail;
use App\Models\Announcement;
use App\Models\CompanyMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class ProfileAnnouncementReportMailPwaTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    // ------------------------------------------------------------ profil
    public function test_user_can_update_profile_and_upload_avatar(): void
    {
        Storage::fake('local');
        $student = $this->makeStudent();
        $user = $student->user;

        $this->actingAs($user)->put('/profile', [
            'name' => 'Nama Baharu', 'phone' => '019-1112222', 'bio' => 'Suka koding', 'address' => 'Alamat baharu',
            'avatar' => UploadedFile::fake()->image('me.png', 600, 400),
        ])->assertRedirect('/profile');

        $user->refresh();
        $this->assertSame('Nama Baharu', $user->name);
        $this->assertSame('Suka koding', $user->bio);
        $this->assertSame('Alamat baharu', $student->fresh()->address);
        $this->assertNotNull($user->avatar_path);
        Storage::disk('local')->assertExists($user->avatar_path);

        // Gambar dihasilkan semula sebagai JPEG 256x256
        [$w, $h] = getimagesizefromstring(Storage::disk('local')->get($user->avatar_path));
        $this->assertSame([256, 256], [$w, $h]);

        $this->actingAs($user)->get('/profile')->assertOk()->assertSee('Nama Baharu');
    }

    public function test_avatar_is_only_visible_to_owner_and_staff(): void
    {
        Storage::fake('local');
        $a = $this->makeStudent('2023000001');
        $b = $this->makeStudent('2023000002');
        $this->actingAs($a->user)->put('/profile', ['name' => 'A', 'phone' => '012', 'avatar' => UploadedFile::fake()->image('a.jpg')])
            ->assertRedirect('/profile');
        $url = '/profile/avatar/'.$a->user->id;

        $this->actingAs($a->user)->get($url)->assertOk();
        $this->actingAs($this->makeUser('coordinator'))->get($url)->assertOk();
        $this->actingAs($b->user)->get($url)->assertForbidden();
        auth()->logout();
        $this->get($url)->assertRedirect('/login');
    }

    public function test_avatar_rejects_non_image_files(): void
    {
        Storage::fake('local');
        $user = $this->makeStudent()->user;

        $this->actingAs($user)->put('/profile', ['name' => 'X', 'avatar' => UploadedFile::fake()->create('evil.php', 10, 'text/x-php')])
            ->assertSessionHasErrors('avatar');
        $this->assertNull($user->fresh()->avatar_path);
    }

    public function test_password_can_be_changed_only_with_correct_current_password(): void
    {
        $user = $this->makeStudent()->user;

        $this->actingAs($user)->put('/profile/password', ['current_password' => 'salah', 'password' => 'katalaluan1', 'password_confirmation' => 'katalaluan1'])
            ->assertSessionHasErrors('current_password');

        $this->actingAs($user)->put('/profile/password', ['current_password' => 'password', 'password' => 'katalaluan1', 'password_confirmation' => 'katalaluan1'])
            ->assertSessionHasNoErrors();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('katalaluan1', $user->fresh()->password));
    }

    // ------------------------------------------------------------ QR pada surat
    public function test_placement_gets_verify_token_and_public_verify_page_works(): void
    {
        $placement = $this->makePlacement($this->makeStudent(), 'approved');
        $this->assertSame(32, strlen($placement->verify_token));

        $this->get('/verify/'.$placement->verify_token)->assertOk()->assertSee('Surat sah')->assertSee('ACME Sdn Bhd')->assertSee('APPROVED');
        $this->get('/verify/tokentakwujud')->assertNotFound()->assertSee('tidak dijumpai');
    }

    public function test_letter_pdf_with_qr_can_be_generated(): void
    {
        $placement = $this->makePlacement($student = $this->makeStudent());

        $response = $this->actingAs($student->user)->get("/placements/{$placement->id}/pdf")->assertOk();
        $this->assertStringStartsWith('%PDF', $response->getContent());
        $this->actingAs($student->user)->get("/placements/{$placement->id}")->assertOk()->assertSee('Kod QR pengesahan surat');
    }

    // ------------------------------------------------------------ pengumuman
    public function test_staff_can_publish_announcements_and_students_cannot(): void
    {
        $coordinator = $this->makeUser('coordinator');
        $student = $this->makeStudent()->user;
        $company = $this->makeCompany();
        $payload = ['title' => 'ACME buka 3 slot', 'body' => 'Mohon sekarang', 'company_id' => $company->id, 'slots' => 3, 'is_pinned' => 1];

        $this->actingAs($student)->get('/announcements/create')->assertForbidden();
        $this->actingAs($student)->post('/announcements', $payload)->assertForbidden();

        $this->actingAs($coordinator)->post('/announcements', $payload)->assertRedirect('/announcements');
        $this->assertDatabaseHas('announcements', ['title' => 'ACME buka 3 slot', 'user_id' => $coordinator->id, 'is_pinned' => true]);

        $this->actingAs($student)->get('/announcements')->assertOk()->assertSee('ACME buka 3 slot')->assertSee('Mohon sekarang');
    }

    public function test_coordinator_cannot_edit_other_staff_announcement_but_admin_can(): void
    {
        $owner = $this->makeUser('coordinator');
        $other = $this->makeUser('coordinator');
        $admin = $this->makeUser('admin');
        $a = $owner->announcements()->create(['title' => 'Asal', 'body' => 'x']);

        $this->actingAs($other)->put("/announcements/{$a->id}", ['title' => 'Cuba', 'body' => 'y'])->assertForbidden();
        $this->actingAs($other)->delete("/announcements/{$a->id}")->assertForbidden();
        $this->actingAs($admin)->put("/announcements/{$a->id}", ['title' => 'Diubah admin', 'body' => 'y'])->assertRedirect('/announcements');
        $this->assertSame('Diubah admin', $a->fresh()->title);
        $this->actingAs($owner)->delete("/announcements/{$a->id}")->assertRedirect();
        $this->assertDatabaseMissing('announcements', ['id' => $a->id]);
    }

    public function test_closed_announcements_are_hidden_from_students_only(): void
    {
        $coordinator = $this->makeUser('coordinator');
        $coordinator->announcements()->create(['title' => 'Sudah tutup', 'body' => 'x', 'closing_date' => now()->subDays(2)]);
        $coordinator->announcements()->create(['title' => 'Masih buka', 'body' => 'x', 'closing_date' => now()->addDays(2)]);

        $this->actingAs($this->makeStudent()->user)->get('/announcements')->assertSee('Masih buka')->assertDontSee('Sudah tutup');
        $this->actingAs($coordinator)->get('/announcements')->assertSee('Masih buka')->assertSee('Sudah tutup');
    }

    // ------------------------------------------------------------ emel kepada PIC
    public function test_student_with_placement_can_email_company_pic_with_resume(): void
    {
        Mail::fake();
        $student = $this->makeStudent();
        $this->completeResume($student);
        $placement = $this->makePlacement($student);

        $this->actingAs($student->user)->post("/companies/{$placement->company_id}/message", [
            'subject' => 'Pertanyaan LI', 'body' => 'Adakah kekosongan masih ada?', 'attach_resume' => 1,
        ])->assertRedirect("/companies/{$placement->company_id}");

        Mail::assertSent(CompanyContactMail::class, function (CompanyContactMail $m) use ($student) {
            return $m->hasTo('hr@acme.test') && $m->hasReplyTo($student->user->email) && $m->resumePdf !== null
                && str_starts_with($m->resumePdf, '%PDF');
        });
        $this->assertDatabaseHas('company_messages', ['company_id' => $placement->company_id, 'attached_resume' => true, 'subject' => 'Pertanyaan LI']);
    }

    public function test_student_without_placement_cannot_email_company_but_staff_can(): void
    {
        Mail::fake();
        $company = $this->makeCompany();
        $payload = ['subject' => 'Salam', 'body' => 'Hai'];

        $this->actingAs($this->makeStudent()->user)->post("/companies/{$company->id}/message", $payload)->assertForbidden();
        Mail::assertNothingSent();

        $this->actingAs($this->makeUser('admin'))->post("/companies/{$company->id}/message", $payload)->assertRedirect();
        Mail::assertSent(CompanyContactMail::class, 1);
        $this->assertSame(1, CompanyMessage::count());
        $this->actingAs($this->makeUser('admin'))->get("/companies/{$company->id}")->assertOk()->assertSee('Hantar emel kepada PIC')->assertSee('Salam');
    }

    public function test_company_message_requires_subject_and_body(): void
    {
        Mail::fake();
        $company = $this->makeCompany();

        $this->actingAs($this->makeUser('admin'))->post("/companies/{$company->id}/message", ['subject' => '', 'body' => ''])
            ->assertSessionHasErrors(['subject', 'body']);
        Mail::assertNothingSent();
    }

    // ------------------------------------------------------------ pelaporan
    public function test_report_dashboard_is_admin_only(): void
    {
        $this->actingAs($this->makeUser('coordinator'))->get('/admin/reports')->assertForbidden();
        $this->actingAs($this->makeStudent()->user)->get('/admin/reports')->assertForbidden();
        $this->actingAs($this->makeUser('admin'))->get('/admin/reports/csv')->assertOk();
    }

    public function test_report_dashboard_shows_statistics(): void
    {
        $s1 = $this->makeStudent('2023000001');
        $s2 = $this->makeStudent('2023000002');
        $this->makePlacement($s1, 'approved');
        $this->makePlacement($s2, 'pending');

        $response = $this->actingAs($this->makeUser('admin'))->get('/admin/reports')->assertOk()->assertSee('Laporan &amp; statistik', false);
        $this->assertSame(2, $response->viewData('summary')['Jumlah pelajar']);
        $this->assertSame(50.0, (float) $response->viewData('summary')['Kadar penempatan (%)']);
        $this->assertSame(1, $response->viewData('status')['approved']);

        $csv = $this->actingAs($this->makeUser('admin'))->get('/admin/reports/csv')->streamedContent();
        $this->assertStringContainsString('Kadar penempatan', $csv);
    }

    // ------------------------------------------------------------ PWA
    public function test_pwa_assets_exist_and_layout_links_manifest(): void
    {
        $manifest = json_decode(file_get_contents(public_path('manifest.webmanifest')), true);
        $this->assertSame('standalone', $manifest['display']);
        foreach ($manifest['icons'] as $icon) {
            $this->assertFileExists(public_path(ltrim($icon['src'], '/')));
        }
        $this->assertFileExists(public_path('sw.js'));
        $this->assertFileExists(public_path('offline.html'));

        $this->get('/login')->assertOk()->assertSee('manifest.webmanifest')->assertSee('serviceWorker', false);
    }

    // ------------------------------------------------------------ kekal
    public function test_student_dashboard_lists_open_announcements(): void
    {
        $this->makeUser('admin')->announcements()->create(['title' => 'Tawaran istimewa', 'body' => 'x']);

        $this->actingAs($this->makeStudent()->user)->get('/dashboard')->assertOk()->assertSee('Tawaran istimewa');
    }

    // ------------------------------------------------------------ surat format UiTM + tetapan
    public function test_letter_follows_uitm_format_and_uses_editable_settings(): void
    {
        $admin = $this->makeUser('admin');
        $this->actingAs($admin)->put('/admin/letter', [
            'institution_name' => 'Universiti Contoh', 'faculty_name' => 'Fakulti Ujian', 'ref_prefix' => '77-UJI', 'course_code' => 'UJI999',
            'signatory_name' => 'PROF UJIAN HEBAT', 'signatory_title' => 'Dekan Ujian', 'closing_note' => '...disertakan cv pelajar',
        ])->assertRedirect('/admin/letter');

        $placement = $this->makePlacement($this->makeStudent());
        $html = view('placements.pdf-one', \App\Support\LetterPdf::viewData($placement->load(['student.user', 'company', 'coordinator'])))->render();

        foreach (['Kepada Sesiapa Yang Berkenaan', 'Salam Sejahtera', 'PERMOHONAN MENJALANI LATIHAN INDUSTRI', 'Dengan hormatnya perkara di atas dirujuk.',
                  'Rujukan kami', 'Yang benar,', '...disertakan cv pelajar', 'Universiti Contoh', 'Fakulti Ujian', '77-UJI/', 'UJI999',
                  'PROF UJIAN HEBAT', 'Dekan Ujian', 'ACME Sdn Bhd', $placement->student->user->name, $placement->student->student_no] as $needle) {
            $this->assertStringContainsString($needle, $html);
        }
        $this->assertStringContainsString('data:image/png;base64', $html); // kod QR
    }

    public function test_letter_settings_are_admin_only_and_images_are_validated_and_reencoded(): void
    {
        Storage::fake('local');
        $payload = ['institution_name' => 'U', 'ref_prefix' => 'X', 'course_code' => 'Y', 'signatory_name' => 'Z'];

        foreach (['coordinator', 'student'] as $role) {
            $user = $role === 'student' ? $this->makeStudent()->user : $this->makeUser($role);
            $this->actingAs($user)->get('/admin/letter')->assertForbidden();
            $this->actingAs($user)->put('/admin/letter', $payload)->assertForbidden();
            $this->actingAs($user)->get('/admin/letter/preview')->assertForbidden();
        }

        $admin = $this->makeUser('admin');
        $this->actingAs($admin)->put('/admin/letter', $payload + ['signature' => UploadedFile::fake()->create('x.php', 5, 'text/x-php')])
            ->assertSessionHasErrors('signature');

        $this->actingAs($admin)->put('/admin/letter', $payload + [
            'signature' => UploadedFile::fake()->image('sig.png', 900, 300), 'logo' => UploadedFile::fake()->image('logo.jpg', 200, 200),
        ])->assertSessionHasNoErrors();
        $s = \App\Models\LetterSetting::current();
        Storage::disk('local')->assertExists($s->signature_path);
        $this->assertSame(600, getimagesizefromstring(Storage::disk('local')->get($s->signature_path))[0]); // dikecilkan

        $this->actingAs($admin)->get('/admin/letter/image/signature')->assertOk();
        $this->actingAs($admin)->get('/admin/letter')->assertOk()->assertSee('Tetapan surat permohonan');

        $old = $s->signature_path;
        $this->actingAs($admin)->put('/admin/letter', $payload + ['remove_signature' => 1]);
        $this->assertNull($s->fresh()->signature_path);
        Storage::disk('local')->assertMissing($old);
    }

    public function test_letter_preview_pdf_renders_for_admin(): void
    {
        $response = $this->actingAs($this->makeUser('admin'))->get('/admin/letter/preview')->assertOk();
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    // ------------------------------------------------------------ ayat surat boleh diubah
    private function renderLetter($placement): string
    {
        return view('placements.pdf-one', \App\Support\LetterPdf::viewData($placement->load(['student.user', 'company', 'coordinator'])))->render();
    }

    public function test_coordinator_and_admin_can_edit_letter_wording_and_placeholders_are_filled(): void
    {
        $payload = [
            'subject_line' => 'PERMOHONAN LI BAGI {nama_pelajar}',
            'opening_line' => 'Salam hormat, rujukan perkara di atas.',
            'body_paragraphs' => "Pelajar **{nama_pelajar}** ({no_pelajar}) akan menjalani LI di **{syarikat}** selama {minggu} minggu.\n\nMohon kerjasama tuan {tidak_wujud}.",
            'closing_line' => 'Sekian, harap maklum.',
        ];
        $placement = $this->makePlacement($student = $this->makeStudent());

        $this->actingAs($this->makeUser('coordinator'))->get('/letter-text')->assertOk()->assertSee('Ayat surat permohonan');
        $this->actingAs($this->makeUser('coordinator'))->put('/letter-text', $payload)->assertRedirect('/letter-text');

        $html = $this->renderLetter($placement);
        $this->assertStringContainsString('PERMOHONAN LI BAGI '.$student->user->name, $html);
        $this->assertStringContainsString('<strong>'.$student->user->name.'</strong> (2023000001)', $html);
        $this->assertStringContainsString('<strong>ACME Sdn Bhd</strong>', $html);
        $this->assertStringContainsString('{tidak_wujud}', $html);          // placeholder tak dikenali dibiarkan
        $this->assertStringContainsString('Sekian, harap maklum.', $html);
        $this->assertStringNotContainsString('Untuk pengetahuan pihak tuan', $html); // ayat lalai diganti
        $this->assertStringContainsString('<td class="n">2.</td>', $html);
        $this->assertStringContainsString('<td class="n">3.</td>', $html);

        // Admin juga boleh
        $this->actingAs($this->makeUser('admin'))->put('/letter-text', array_merge($payload, ['closing_line' => 'Diubah admin.']))->assertRedirect('/letter-text');
        $this->assertStringContainsString('Diubah admin.', $this->renderLetter($placement->fresh()));
    }

    public function test_letter_wording_cannot_inject_html(): void
    {
        $this->actingAs($this->makeUser('admin'))->put('/letter-text', [
            'subject_line' => 'TAJUK', 'opening_line' => '<script>alert(1)</script>', 'closing_line' => 'x',
            'body_paragraphs' => '<img src=x onerror=alert(2)> **tebal**',
        ])->assertRedirect();

        $html = $this->renderLetter($this->makePlacement($this->makeStudent()));
        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
        $this->assertStringNotContainsString('<img src=x', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
        $this->assertStringContainsString('<strong>tebal</strong>', $html);
    }

    public function test_letter_wording_is_staff_only_validated_and_resettable(): void
    {
        $student = $this->makeStudent()->user;
        $this->actingAs($student)->get('/letter-text')->assertForbidden();
        $this->actingAs($student)->put('/letter-text', ['subject_line' => 'a', 'opening_line' => 'b', 'body_paragraphs' => 'c', 'closing_line' => 'd'])->assertForbidden();
        $this->actingAs($student)->post('/letter-text/reset')->assertForbidden();
        $this->actingAs($student)->get('/letter-text/preview')->assertForbidden();

        $coordinator = $this->makeUser('coordinator');
        $this->actingAs($coordinator)->put('/letter-text', ['subject_line' => '', 'opening_line' => '', 'body_paragraphs' => '', 'closing_line' => ''])
            ->assertSessionHasErrors(['subject_line', 'opening_line', 'body_paragraphs', 'closing_line']);
        $tooMany = implode("\n\n", array_fill(0, 13, 'perenggan'));
        $this->actingAs($coordinator)->put('/letter-text', ['subject_line' => 'a', 'opening_line' => 'b', 'body_paragraphs' => $tooMany, 'closing_line' => 'd'])
            ->assertSessionHasErrors('body_paragraphs');

        // Koordinator tidak boleh ubah letterhead/tandatangan (admin sahaja)
        $this->actingAs($coordinator)->get('/admin/letter')->assertForbidden();

        $this->actingAs($coordinator)->put('/letter-text', ['subject_line' => 'TAJUK BARU', 'opening_line' => 'b', 'body_paragraphs' => 'c', 'closing_line' => 'd']);
        $this->assertSame('TAJUK BARU', \App\Models\LetterSetting::current()->subject_line);
        $this->actingAs($coordinator)->post('/letter-text/reset')->assertRedirect('/letter-text');
        $this->assertNull(\App\Models\LetterSetting::current()->subject_line);
        $this->assertStringContainsString('PERMOHONAN MENJALANI LATIHAN INDUSTRI', $this->renderLetter($this->makePlacement($this->makeStudent('2023000009'))));
    }

    public function test_letter_wording_preview_pdf_renders_for_coordinator(): void
    {
        $response = $this->actingAs($this->makeUser('coordinator'))->get('/letter-text/preview')->assertOk();
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_bold_markup_survives_empty_values_and_values_cannot_add_bold(): void
    {
        $this->actingAs($this->makeUser('admin'))->put('/letter-text', [
            'subject_line' => 'T', 'opening_line' => 'O', 'closing_line' => 'C',
            'body_paragraphs' => 'A **{no_kp}** B **{nama_pelajar}** C **{tarikh_mula}**.',
        ])->assertRedirect();

        $student = $this->makeStudent();
        $student->update(['ic_no' => '']);                       // nilai kosong
        $student->user->update(['name' => 'Ali **BOLD** Abu']);   // data pengguna tidak boleh jadi tebal
        $html = $this->renderLetter($this->makePlacement($student->fresh()));

        $this->assertStringContainsString('A <strong></strong> B <strong>Ali **BOLD** Abu</strong> C <strong>1 Mac 2027</strong>.', $html);
    }

    public function test_contact_sentence_is_bold_and_escaped(): void
    {
        $placement = $this->makePlacement($this->makeStudent());
        $html = $this->renderLetter($placement);
        $this->assertMatchesRegularExpression('/sila hubungi <strong>[^<]+<\/strong>/', $html);
    }
}
