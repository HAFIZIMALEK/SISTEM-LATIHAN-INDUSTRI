# Sistem Pengurusan Latihan Industri (LI) - IMS566

Aplikasi web Laravel untuk mendigitalkan **Borang Permohonan Penempatan LI** dan **Logbook Mingguan**.
Folder ini ialah projek Laravel yang lengkap.

## Ciri (ikut rubrik IMS566)

| Keperluan | Pelaksanaan |
|---|---|
| Database + ERD | Jadual berhubungan (lihat ERD di bawah) |
| Authentication | Login / logout / daftar pelajar, role `admin`, `coordinator` & `student`, throttle login |
| Create | Borang permohonan LI, logbook, syarikat |
| Read all | Senarai permohonan, syarikat, pelajar, logbook (paginate) |
| Read one | Butiran permohonan, syarikat, pelajar |
| Update / Delete | Pelajar ubah/padam permohonan selagi `pending`; koordinator lulus/tolak/padam |
| Search / filter | Nama, no. pelajar, syarikat, jawatan, status, negeri |
| Export PDF | Senarai penempatan (ikut penapis) dan borang permohonan individu |
| UI responsif | Bootstrap 5 (CDN), navbar responsif |

## Role

- **Admin sistem (admin)**: akses semua data; urus koordinator, program, semester, tetapan surat dan laporan.
- **Koordinator LI (coordinator)**: semak permohonan yang memilihnya, sahkan logbook, lihat pelajar program seliaannya.
- **Pelajar (student)**: daftar sendiri, hantar permohonan, isi logbook selepas diluluskan.

## ERD

```mermaid
erDiagram
    USERS ||--o| STUDENTS : "profil pelajar"
    USERS ||--o{ COORDINATOR_PROGRAMME : menyelia
    PROGRAMMES ||--o{ COORDINATOR_PROGRAMME : diselia
    PROGRAMMES |o--o{ STUDENTS : mengandungi
    STUDENTS ||--o{ PLACEMENTS : memohon
    COMPANIES ||--o{ PLACEMENTS : menerima
    SEMESTERS |o--o{ PLACEMENTS : tempoh
    USERS |o--o{ PLACEMENTS : "koordinator"
    PLACEMENTS ||--o{ LOGBOOKS : mempunyai
    LOGBOOKS ||--o{ LOGBOOK_IMAGES : bukti
    STUDENTS ||--o| RESUMES : mempunyai
    RESUMES ||--o| RESUME_CONTACTS : hubungan
    RESUMES ||--o{ RESUME_EDUCATIONS : pendidikan
    RESUMES ||--o{ RESUME_EXPERIENCES : pengalaman
    RESUMES ||--o{ RESUME_SKILLS : kemahiran
    RESUMES ||--o{ RESUME_LANGUAGES : bahasa
    RESUMES ||--o{ RESUME_PROJECTS : projek
    RESUMES ||--o{ RESUME_REFERENCES : rujukan
    RESUMES ||--o{ RESUME_CERTIFICATES : sijil
    USERS ||--o{ ANNOUNCEMENTS : menulis
    COMPANIES |o--o{ ANNOUNCEMENTS : dipromosi
    USERS ||--o{ COMPANY_MESSAGES : menghantar
    COMPANIES ||--o{ COMPANY_MESSAGES : menerima
    USERS ||--o{ NOTIFICATIONS : menerima

    USERS { bigint id PK string name string email string role string phone text bio string avatar_path string password }
    STUDENTS { bigint id PK bigint user_id FK bigint programme_id FK string student_no string ic_no string programme tinyint semester decimal cgpa string phone text address }
    PROGRAMMES { bigint id PK string code string name }
    COORDINATOR_PROGRAMME { bigint user_id FK bigint programme_id FK }
    SEMESTERS { bigint id PK string name date start_date date end_date boolean is_active }
    COMPANIES { bigint id PK string name string industry text address string city string state string contact_person string contact_email string contact_phone }
    PLACEMENTS { bigint id PK bigint student_id FK bigint company_id FK bigint semester_id FK bigint coordinator_id FK string job_title text job_scope string supervisor_name date start_date date end_date decimal allowance string status string verify_token text remarks timestamp letter_downloaded_at timestamp emailed_at }
    LOGBOOKS { bigint id PK bigint placement_id FK tinyint week_no date week_start date week_end text activities text learning_outcome string status text comment }
    LOGBOOK_IMAGES { bigint id PK bigint logbook_id FK string image_path }
    RESUMES { bigint id PK bigint student_id FK string headline text about string photo_path }
```

`LETTER_SETTINGS` berdiri sendiri (satu baris tetapan surat). `NOTIFICATIONS` ialah jadual notifikasi Laravel (polimorfik).

## Pemasangan (PHP 8.3+, Composer, MySQL)

```bash
composer install
copy .env.example .env        # Linux/macOS: cp .env.example .env
php artisan key:generate      # sekali sahaja; menukar APP_KEY menyebabkan sijil lama tidak boleh dibuka

# Cipta pangkalan data li_system, tetapkan DB_* dalam .env, kemudian:
php artisan migrate --seed    # --seed hanya untuk pangkalan data kosong
php artisan serve
```

Projek sedia ada yang dikemas kini: jalankan `php artisan migrate` sahaja (tanpa `--seed`).

## Fungsi tambahan (Fasa 4)

| Fungsi | Di mana |
|---|---|
| Profil sendiri (maklumat peribadi, gambar profil, tukar kata laluan) | `/profile` (klik gambar/nama di sidebar) |
| E-resume + lampiran sijil (PDF) | `/resume` |
| Batch intern = **Semester LI** (admin tambah; pelajar pilih dalam borang permohonan) | `/admin/semesters` |
| Dropdown koordinator dalam borang permohonan | `/placements/create` |
| Emel terus kepada PIC syarikat (boleh lampirkan e-resume) | halaman syarikat `/companies/{id}` |
| Dashboard pelaporan & statistik + muat turun CSV (admin) | `/admin/reports` |
| Kod QR pada surat permohonan (PDF) + halaman pengesahan awam | `/verify/{token}` |
| Pengumuman syarikat yang membuka kekosongan LI | `/announcements` |
| Buku log (templat Practical Training Log Book) + muat turun PDF | `/logbooks` |
| PWA (boleh dipasang, halaman luar talian) | `public/manifest.webmanifest`, `public/sw.js` |

### Mailpit (peti mel pembangunan)

Semua emel sistem ditangkap oleh Mailpit dan **tidak** sampai ke penerima sebenar.

```bash
docker compose up -d mailpit      # SMTP 127.0.0.1:1025, antara muka web http://localhost:8025
```

Tanpa Docker: muat turun binari dari https://github.com/axllent/mailpit/releases lalu jalankan `mailpit`.
`.env.example` sudah menetapkan `MAIL_MAILER=smtp`, `MAIL_HOST=127.0.0.1`, `MAIL_PORT=1025`.
Untuk produksi, tukar kepada SMTP sebenar dalam `.env`.

### Migrasi & pakej baharu

```bash
composer install            # termasuk chillerlan/php-qrcode (kod QR)
php artisan migrate         # semua migration yang belum dijalankan
```

### Gambar bukti logbook

Disimpan pada disk peribadi (`storage/app/private/logbook-evidence`) dan dilihat melalui `/logbook-images/{id}`,
hanya oleh pelajar pemilik, koordinator yang menyelia dan admin. `php artisan storage:link` tidak diperlukan.

### PWA

Perlu HTTPS di produksi (`localhost` dibenarkan semasa pembangunan). Butang **Pasang aplikasi** muncul di sidebar
apabila pelayar menyokong pemasangan. Halaman tidak disimpan dalam cache (data peribadi); hanya aset statik dan `offline.html`.

## Akaun demo (dari seeder)

| Role | Emel | Kata laluan |
|---|---|---|
| Admin sistem | admin@li.test | 123456789 |
| Koordinator | coordinator@li.test | 123456789 |
| Pelajar | student@li.test | password |

Tukar kata laluan ini sebelum deploy sebenar.

## Aliran borang (kitaran CRUD)

1. Pelajar daftar dan **Create** permohonan (status `pending`).
2. Pelajar **Read** senarai / butiran, **Update** atau **Delete** selagi `pending`.
3. Koordinator **Read** semua, **Search/filter**, kemudian lulus atau tolak dengan catatan.
4. Jika `approved`, pelajar boleh **Create** logbook mingguan; koordinator mengesahkannya.
5. **Export PDF** senarai atau borang individu.

## Struktur fail utama

```
app/Http/Controllers/   Auth, Dashboard, Profile, Resume, Certificate, Company, Student, Placement, Logbook ...
app/Http/Controllers/Admin/   Coordinator, Programme, Semester, LetterSetting, Report
app/Http/Middleware/    EnsureRole (role:admin,coordinator)
app/Policies/           Kebenaran bagi setiap model
app/Models/             Model Eloquent
app/Support/            LetterPdf, Qr, ResumeProgress
database/migrations/    Struktur jadual
database/seeders/       DatabaseSeeder (akaun demo + data contoh)
resources/views/        Paparan Blade
routes/web.php          Semua route
tests/Feature/          Ujian (php artisan test)
```
