<?php

use App\Http\Controllers\Admin\CoordinatorController;
use App\Http\Controllers\Admin\LetterSettingController;
use App\Http\Controllers\Admin\ProgrammeController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SemesterController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CompanyMessageController;
use App\Http\Controllers\CompanySupervisorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EResumeController;
use App\Http\Controllers\FaqAssistantController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\LetterTextController;
use App\Http\Controllers\LogbookController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PasswordInviteController;
use App\Http\Controllers\PlacementController;
use App\Http\Controllers\PlacementEmailController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentImportController;
use App\Http\Controllers\SupervisorPortalController;
use App\Http\Controllers\VerifyController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

// Pengesahan surat melalui kod QR (awam, tanpa log masuk)
Route::get('/verify/{token}', [VerifyController::class, 'show'])->middleware('throttle:60,1')->name('placements.verify');

// ---------------------------------------------------------------- Portal SV syarikat (tanpa akaun; masuk melalui pautan emel)
Route::prefix('sv')->name('sv.')->middleware('throttle:120,1')->group(function () {
    Route::get('masuk/{supervisor}/{version}', [SupervisorPortalController::class, 'enter'])->whereNumber(['supervisor', 'version'])->name('enter');

    Route::middleware('sv')->group(function () {
        Route::get('/', [SupervisorPortalController::class, 'index'])->name('index');
        Route::get('pelajar/{placement}', [SupervisorPortalController::class, 'show'])->whereNumber('placement')->name('show');
        Route::patch('pelajar/{placement}/logbook/{logbook}', [SupervisorPortalController::class, 'review'])->whereNumber(['placement', 'logbook'])->name('review');
        Route::patch('temu-bual/{interview}', [SupervisorPortalController::class, 'interview'])->whereNumber('interview')->name('interview');
        Route::get('gambar/{image}', [SupervisorPortalController::class, 'image'])->whereNumber('image')->name('image');
        Route::post('keluar', [SupervisorPortalController::class, 'leave'])->name('leave');
    });
});

// Pelajar menetapkan kata laluan (pautan dalam emel)
Route::get('/kata-laluan/{token}', [PasswordInviteController::class, 'show'])->middleware('throttle:30,1')->name('password.invite');
Route::post('/kata-laluan', [PasswordInviteController::class, 'store'])->middleware('throttle:10,1')->name('password.invite.store');

// E-resume pelajar (pautan bertandatangan dalam surat LI; awam, tanpa log masuk)
Route::get('/e-resume/{placement}', [EResumeController::class, 'show'])->whereNumber('placement')->middleware(['signed', 'throttle:60,1'])->name('eresume');

// ---------------------------------------------------------------- Tetamu
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    // Log masuk dengan Google
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->middleware('throttle:20,1')->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->middleware('throttle:20,1')->name('google.callback');
    // Soalan lazim (FAQ) - menggantikan halaman daftar akaun
    Route::view('/faq', 'auth.faq')->name('faq');
    Route::post('/faq/ask', [FaqAssistantController::class, 'ask'])->middleware('throttle:20,1')->name('faq.ask');
    Route::redirect('/register', '/faq')->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ---------------------------------------------------------------- Pengguna log masuk
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Notifikasi pelajar (loceng)
    Route::post('notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');
    Route::post('notifications/{notification}/open', [NotificationController::class, 'open'])->name('notifications.open');

    // Profil sendiri (maklumat peribadi, gambar profil, kata laluan)
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'password'])->name('profile.password');
    Route::get('profile/avatar/{user}', [ProfileController::class, 'avatar'])->name('profile.avatar');

    // Pengumuman syarikat yang membuka kekosongan LI
    Route::resource('announcements', AnnouncementController::class)->except('show');

    // Hantar emel terus kepada PIC syarikat
    Route::post('companies/{company}/message', [CompanyMessageController::class, 'store'])->middleware('throttle:10,1')->name('companies.message');

    // Resume pelajar (mengikut templat resume)
    Route::get('resume', [ResumeController::class, 'edit'])->name('resume.edit');
    Route::put('resume', [ResumeController::class, 'update'])->name('resume.update');
    Route::get('resume/preview', [ResumeController::class, 'preview'])->name('resume.preview');
    Route::get('resume/pdf', [ResumeController::class, 'pdf'])->name('resume.pdf');

    // Sijil pelajar (disulitkan; lihat/muat turun hanya melalui route berpolisi)
    Route::post('resume/certificates', [CertificateController::class, 'store'])->name('certificates.store');
    Route::get('certificates/{certificate}', [CertificateController::class, 'show'])->name('certificates.show');
    Route::delete('certificates/{certificate}', [CertificateController::class, 'destroy'])->name('certificates.destroy');

    // Syarikat
    Route::resource('companies', CompanyController::class);

    // Penempatan LI (eksport mesti sebelum resource supaya tidak dianggap {placement})
    Route::get('placements/export/pdf', [PlacementController::class, 'exportList'])->name('placements.export');
    Route::get('placements/{placement}/pdf', [PlacementController::class, 'exportOne'])->name('placements.pdf');
    Route::resource('placements', PlacementController::class);

    // Pelajar emel surat LI kepada syarikat (CC koordinator)
    Route::get('placements/{placement}/email', [PlacementEmailController::class, 'create'])->name('placements.email');
    Route::post('placements/{placement}/email', [PlacementEmailController::class, 'store'])->middleware('throttle:10,1')->name('placements.email.send');

    // Logbook (nested untuk index/create/store, shallow untuk edit/update/destroy)
    Route::resource('placements.logbooks', LogbookController::class)->shallow()->except(['show']);
    // Buku log (templat Practical Training Log Book)
    Route::get('logbooks', [LogbookController::class, 'books'])->name('logbooks.books');
    Route::get('placements/{placement}/logbook/pdf', [LogbookController::class, 'pdf'])->name('placements.logbook.pdf');
    Route::put('placements/{placement}/logbook/details', [LogbookController::class, 'details'])->name('placements.logbook.details');
    Route::get('logbook-images/{image}', [LogbookController::class, 'image'])->name('logbooks.image');

    // Khas kakitangan (admin & koordinator LI)
    Route::middleware('role:admin,coordinator')->group(function () {
        // Temu bual koordinator dengan SV syarikat
        Route::resource('interviews', InterviewController::class)->only(['index', 'create', 'store', 'show', 'update']);
        Route::patch('interviews/{interview}/cancel', [InterviewController::class, 'cancel'])->name('interviews.cancel');
        Route::patch('interviews/{interview}/record', [InterviewController::class, 'record'])->name('interviews.record');

        // Akses portal SV syarikat
        Route::get('supervisor-access', [CompanySupervisorController::class, 'index'])->name('supervisor-access.index');
        Route::scopeBindings()->prefix('companies/{company}/supervisors')->name('companies.supervisors.')->middleware('throttle:20,1')->group(function () {
            Route::post('/', [CompanySupervisorController::class, 'store'])->name('store');
            Route::post('{supervisor}/send', [CompanySupervisorController::class, 'send'])->name('send');
            Route::delete('{supervisor}', [CompanySupervisorController::class, 'revoke'])->name('revoke');
            Route::delete('{supervisor}/remove', [CompanySupervisorController::class, 'destroy'])->name('destroy');
        });

        Route::patch('placements/{placement}/review', [PlacementController::class, 'review'])->name('placements.review');
        Route::patch('logbooks/{logbook}/verify', [LogbookController::class, 'verify'])->name('logbooks.verify');
        Route::patch('placements/{placement}/logbook/remarks', [LogbookController::class, 'remarks'])->name('placements.logbook.remarks');

        // Ayat surat permohonan LI (admin & koordinator)
        Route::get('letter-text', [LetterTextController::class, 'edit'])->name('letter-text.edit');
        Route::put('letter-text', [LetterTextController::class, 'update'])->name('letter-text.update');
        Route::post('letter-text/reset', [LetterTextController::class, 'reset'])->name('letter-text.reset');
        Route::get('letter-text/preview', [LetterTextController::class, 'preview'])->name('letter-text.preview');
        Route::get('students/{student}/resume', [ResumeController::class, 'showForStudent'])->name('students.resume');
        Route::get('students/{student}/resume/pdf', [ResumeController::class, 'pdfForStudent'])->name('students.resume.pdf');
        // Akaun pelajar pukal (mesti sebelum resource supaya "import" tidak dianggap {student})
        Route::get('students/import', [StudentImportController::class, 'create'])->name('students.import');
        Route::get('students/import/template', [StudentImportController::class, 'template'])->name('students.import.template');
        Route::post('students/import', [StudentImportController::class, 'store'])->middleware('throttle:10,1')->name('students.import.store');
        Route::post('students/{student}/invite', [StudentImportController::class, 'resend'])->middleware('throttle:10,1')->name('students.invite');
        Route::resource('students', StudentController::class)->only(['index', 'show', 'destroy']);
    });

    // Khas admin sistem: urus koordinator, semester dan program
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('coordinators', [CoordinatorController::class, 'index'])->name('coordinators.index');
        Route::get('coordinators/create', [CoordinatorController::class, 'create'])->name('coordinators.create');
        Route::post('coordinators', [CoordinatorController::class, 'store'])->name('coordinators.store');
        Route::get('coordinators/{coordinator}/edit', [CoordinatorController::class, 'edit'])->name('coordinators.edit');
        Route::put('coordinators/{coordinator}', [CoordinatorController::class, 'update'])->name('coordinators.update');
        Route::delete('coordinators/{coordinator}', [CoordinatorController::class, 'destroy'])->name('coordinators.destroy');

        // Dashboard pelaporan & statistik
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/csv', [ReportController::class, 'csv'])->name('reports.csv');

        // Tetapan surat permohonan LI (letterhead, penandatangan)
        Route::get('letter', [LetterSettingController::class, 'edit'])->name('letter.edit');
        Route::put('letter', [LetterSettingController::class, 'update'])->name('letter.update');
        Route::get('letter/preview', [LetterSettingController::class, 'preview'])->name('letter.preview');
        Route::get('letter/image/{type}', [LetterSettingController::class, 'image'])->name('letter.image');

        // Semester LI dan program pengajian
        Route::resource('semesters', SemesterController::class)->except('show');
        Route::resource('programmes', ProgrammeController::class)->except('show');
    });
});
