# Sistem Pengurusan Latihan Industri (LI)

Aplikasi web untuk menguruskan latihan industri pelajar, daripada permohonan penempatan hingga pengesahan logbook dan temu bual dengan penyelia syarikat (SV).

Projek kumpulan IMS566, dibina dengan Laravel 13, MySQL dan Bootstrap 5.

## Kandungan

1. [Pengguna sistem](#1-pengguna-sistem)
2. [Aliran kerja](#2-aliran-kerja)
3. [Fungsi utama](#3-fungsi-utama)
4. [Pemasangan](#4-pemasangan)
5. [Akaun demo](#5-akaun-demo)
6. [Emel dengan Mailpit](#6-emel-dengan-mailpit)
7. [Pangkalan data](#7-pangkalan-data)
8. [Keselamatan dan data peribadi](#8-keselamatan-dan-data-peribadi)
9. [Struktur projek](#9-struktur-projek)
10. [Ujian](#10-ujian)
11. [Sebelum digunakan secara sebenar](#11-sebelum-digunakan-secara-sebenar)
12. [Masalah lazim](#12-masalah-lazim)

## 1. Pengguna sistem

| Pengguna | Cara masuk | Tugas utama |
|---|---|---|
| **Pelajar** | Daftar akaun sendiri | Isi resume, mohon penempatan, isi logbook |
| **Koordinator LI** | Akaun dicipta oleh admin | Semak permohonan, beri akses SV, sahkan logbook, temu bual SV |
| **Admin sistem** | Akaun sedia ada | Semua tugas koordinator, serta urus koordinator, program, semester, surat dan laporan |
| **SV syarikat** | Pautan dalam emel, tanpa akaun | Lihat pelajar di syarikatnya, ulas dan sahkan logbook, jawab jemputan temu bual |

Koordinator hanya nampak permohonan yang memilihnya dan pelajar dalam program seliaannya. Admin nampak semua.

## 2. Aliran kerja

```mermaid
flowchart TD
    A[Pelajar lengkapkan resume] --> B[Pelajar mohon penempatan]
    B --> C{Koordinator semak}
    C -- Ditolak --> B
    C -- Diluluskan --> D[Koordinator beri akses SV]
    D --> E[Pelajar isi logbook mingguan]
    E --> F[SV ulas dan sahkan]
    F --> G[Koordinator sahkan]
    D --> H[Koordinator temu bual SV]
```

### Permohonan

1. Pelajar melengkapkan resume 100% sebelum boleh memohon.
2. Pelajar memilih syarikat, semester dan koordinator, serta mengisi maklumat SV.
3. Pelajar memuat turun Surat LI (PDF) dan mengemelkannya kepada syarikat. Koordinator menerima salinan (CC).
4. Koordinator meluluskan atau menolak. Permohonan boleh diubah atau dipadam oleh pelajar selagi berstatus `pending`.

### Logbook

1. Pelajar mengisi catatan mingguan dan gambar bukti.
2. SV memberi ulasan atau mengesahkan. Ulasan sahaja masih membenarkan pelajar membuat pembetulan; pengesahan mengunci logbook minggu itu.
3. Koordinator mengesahkan selepas SV.

Jika syarikat tiada SV aktif, koordinator boleh mengesahkan terus supaya pelajar tidak tersekat.

### Temu bual SV

1. Koordinator menetapkan masa dan cara: dalam talian, telefon atau lawatan.
2. SV mengesahkan atau meminta masa lain.
3. Koordinator merekod penilaian, jawapan dan rumusan.

## 3. Fungsi utama

### Pelajar

| Fungsi | Halaman |
|---|---|
| Resume dan sijil | `/resume` |
| Permohonan penempatan dan surat LI | `/placements` |
| Logbook dan PDF buku log | `/logbooks` |
| Pengumuman kekosongan LI | `/announcements` |
| Notifikasi keputusan permohonan dan ulasan logbook | Loceng di dashboard |

### Koordinator dan admin

| Fungsi | Halaman |
|---|---|
| Semak permohonan dan eksport senarai PDF | `/placements` |
| Sahkan logbook | `/logbooks` |
| Senarai dan resume pelajar | `/students` |
| Akses SV mengikut nama pelajar | `/supervisor-access` |
| Temu bual SV | `/interviews` |
| Syarikat dan emel kepada pegawai syarikat | `/companies` |
| Pengumuman kekosongan LI | `/announcements` |
| Ayat dalam surat LI | `/letter-text` |

### Admin sahaja

| Fungsi | Halaman |
|---|---|
| Laporan statistik dan muat turun CSV | `/admin/reports` |
| Koordinator | `/admin/coordinators` |
| Program pengajian | `/admin/programmes` |
| Semester LI | `/admin/semesters` |
| Kepala surat dan penandatangan | `/admin/letter` |

### SV syarikat

| Fungsi | Halaman |
|---|---|
| Senarai pelajar dan jemputan temu bual | `/sv` |
| Logbook dan maklumat pelajar | `/sv/pelajar/{id}` |

### Umum

- **Kod QR pada surat LI:** sesiapa yang mengimbasnya boleh mengesahkan surat di `/verify/{token}`.
- **Mod gelap** dan paparan yang sesuai untuk telefon.
- **Halaman FAQ dan Pembantu AI** di `/faq`: soalan lazim dengan carian, serta kotak sembang yang menjawab soalan tentang sistem. Tetapkan `GEMINI_API_KEY` dalam `.env` (dapatkan percuma di <https://aistudio.google.com/apikey>) untuk jawapan AI; tanpanya, jawapan dipadankan terus daripada senarai FAQ. Kandungan FAQ ada dalam `app/Support/Faq.php`.
- **PWA:** sistem boleh dipasang seperti aplikasi pada pelayar yang menyokongnya.

## 4. Pemasangan

### Keperluan

- PHP 8.3 atau lebih baharu, dengan sambungan `gd` dan `pdo_mysql`
- Composer
- MySQL atau MariaDB, contohnya melalui XAMPP
- Mailpit, untuk menguji emel (pilihan)

### Langkah

1. Pasang pakej dan sediakan fail tetapan:

   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   ```

   Pada macOS atau Linux, gunakan `cp` dan bukannya `copy`.

2. Cipta pangkalan data kosong bernama `li_system` dalam phpMyAdmin.

3. Tukar tetapan pangkalan data dalam `.env`. Nilai asal ialah SQLite:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=li_system
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Cipta jadual dan akaun demo, kemudian jalankan sistem:

   ```bash
   php artisan migrate --seed
   php artisan serve
   ```

5. Buka <http://127.0.0.1:8000>.

> **Jangan jalankan `key:generate` sekali lagi** pada sistem yang sudah ada data. Sijil pelajar disulitkan dengan `APP_KEY`, dan tidak boleh dibuka jika kunci itu bertukar.

### Mengemas kini sistem sedia ada

```bash
composer install
php artisan migrate
php artisan optimize:clear
```

Jangan guna `--seed` pada pangkalan data yang sudah berisi.

## 5. Akaun demo

### Daripada seeder (`php artisan migrate --seed`)

| Pengguna | Emel | Kata laluan |
|---|---|---|
| Admin | `admin@li.test` | `123456789` |
| Koordinator | `coordinator@li.test` | `123456789` |
| Pelajar | `student@li.test` | `password` |

### Daripada data contoh lengkap

Import `data_contoh_li_system.sql` melalui phpMyAdmin untuk mendapatkan 12 akaun, 7 permohonan dan 57 logbook. Semua akaun menggunakan kata laluan `demo12345`.

| Pengguna | Emel |
|---|---|
| Admin | `admin@demo.test` |
| Koordinator | `rosnah@demo.test`, `faizal@demo.test`, `priya@demo.test` |
| Pelajar | `aina@demo.test`, `haziq@demo.test` dan enam lagi |

Fail ini boleh diimport semula. Ia hanya memadam dan mencipta semula data akaun `@demo.test`.

### Mencuba portal SV

1. Log masuk sebagai `rosnah@demo.test` dan buka **Akses SV**.
2. Cari "Aina", kemudian tekan **Beri akses**.
3. Tekan **Salin pautan** dan buka pautan itu dalam tetingkap incognito.

### Log masuk dengan Google

Hanya pengguna yang sudah mempunyai akaun boleh masuk. Akaun dipadankan mengikut emel Google, kemudian dipautkan secara kekal.

1. Buka <https://console.cloud.google.com/apis/credentials> dan cipta projek.
2. **OAuth consent screen**: pilih *External*, isi nama aplikasi dan emel. Semasa mod *Testing*, tambah emel penguji di bahagian *Test users*.
3. **Create credentials > OAuth client ID > Web application**. Di *Authorized redirect URIs*, tambah:
   - `http://127.0.0.1:8000/auth/google/callback`
   - `http://localhost:8000/auth/google/callback`
4. Salin Client ID dan Client Secret ke `.env`:

   ```env
   GOOGLE_CLIENT_ID=xxxx.apps.googleusercontent.com
   GOOGLE_CLIENT_SECRET=GOCSPX-xxxx
   ```

5. Jalankan `php artisan migrate` dan `php artisan config:clear`.

## 6. Emel dengan Mailpit

Semasa pembangunan, semua emel ditangkap oleh Mailpit dan **tidak** sampai kepada penerima sebenar.

```bash
docker compose up -d mailpit
```

Buka <http://localhost:8025> untuk membaca emel. Tanpa Docker, muat turun Mailpit daripada <https://github.com/axllent/mailpit/releases> dan jalankannya.

Tetapan dalam `.env.example` sudah sedia untuk Mailpit (`127.0.0.1`, port `1025`).

## 7. Pangkalan data

Rajah ini memaparkan lajur utama sahaja. Struktur penuh ada dalam `database/migrations`.

### Penempatan, logbook dan SV

```mermaid
erDiagram
    USERS ||--o| STUDENTS : "profil pelajar"
    USERS ||--o{ COORDINATOR_PROGRAMME : menyelia
    PROGRAMMES ||--o{ COORDINATOR_PROGRAMME : diselia
    PROGRAMMES |o--o{ STUDENTS : mengandungi
    STUDENTS ||--o{ PLACEMENTS : memohon
    COMPANIES ||--o{ PLACEMENTS : menerima
    SEMESTERS |o--o{ PLACEMENTS : tempoh
    USERS |o--o{ PLACEMENTS : koordinator
    PLACEMENTS ||--o{ LOGBOOKS : mempunyai
    LOGBOOKS ||--o{ LOGBOOK_IMAGES : bukti
    COMPANIES ||--o{ COMPANY_SUPERVISORS : "SV portal"
    PLACEMENTS ||--o{ INTERVIEWS : "temu bual"
    COMPANY_SUPERVISORS ||--o{ INTERVIEWS : "ditemu bual"
    USERS |o--o{ INTERVIEWS : "menemu bual"

    USERS {
        bigint id PK
        string name
        string email
        string role
    }
    STUDENTS {
        bigint id PK
        bigint user_id FK
        bigint programme_id FK
        string student_no
        tinyint semester
    }
    PROGRAMMES {
        bigint id PK
        string code
        string name
    }
    COORDINATOR_PROGRAMME {
        bigint user_id FK
        bigint programme_id FK
    }
    SEMESTERS {
        bigint id PK
        string name
        date start_date
        date end_date
        boolean is_active
    }
    COMPANIES {
        bigint id PK
        string name
        string contact_person
        string contact_email
    }
    PLACEMENTS {
        bigint id PK
        bigint student_id FK
        bigint company_id FK
        bigint semester_id FK
        bigint coordinator_id FK
        string job_title
        string supervisor_name
        string supervisor_email
        string status "pending, approved, rejected"
    }
    LOGBOOKS {
        bigint id PK
        bigint placement_id FK
        tinyint week_no
        text activities
        string status "submitted, verified"
        text comment "koordinator"
        text sv_comment
        timestamp sv_verified_at
    }
    LOGBOOK_IMAGES {
        bigint id PK
        bigint logbook_id FK
        string image_path
    }
    COMPANY_SUPERVISORS {
        bigint id PK
        bigint company_id FK
        string name
        string email
        timestamp expires_at
        timestamp deleted_at
    }
    INTERVIEWS {
        bigint id PK
        bigint placement_id FK
        bigint company_supervisor_id FK
        bigint user_id FK
        datetime scheduled_at
        string status
        json ratings
        json answers
    }
```

### Resume dan komunikasi

```mermaid
erDiagram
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
```

`letter_settings` tidak bersambung dengan jadual lain. Ia menyimpan satu baris tetapan surat LI.

## 8. Keselamatan dan data peribadi

- **Kebenaran:** setiap tindakan disemak mengikut role dan policy dalam `app/Policies`.
- **Fail peribadi:** gambar bukti logbook dan sijil hanya dibuka melalui sistem, selepas kebenaran disemak. Sijil turut disulitkan.
- **Log masuk:** percubaan dihadkan kepada 10 kali seminit.

### Portal SV

- Pautan SV ditandatangani secara digital dan tidak boleh diubah. Sesiapa yang memegang pautan boleh membukanya, jadi jangan kongsi dengan pelajar.
- Emel SV diisi oleh pelajar. **Koordinator mesti menyemaknya sebelum memberi akses.** Sistem menolak emel akaun pelajar.
- Akses diberi mengikut syarikat: SV nampak semua pelajar yang diluluskan di syarikatnya, sehingga 30 hari selepas tamat LI.
- **Batalkan** mematikan pautan dan sesi yang sedang dibuka serta-merta.
- SV tidak nampak No. KP, tarikh lahir, alamat rumah, CGPA, elaun, rujukan resume atau fail sijil.
- Rekod temu bual hanya untuk admin dan koordinator yang berkenaan.

## 9. Struktur projek

```text
app/
  Http/Controllers/        Logik setiap halaman (Admin/ untuk admin sahaja)
  Http/Middleware/         Semakan role dan sesi SV
  Mail/                    Emel kepada syarikat, SV dan koordinator
  Models/                  Jadual dan hubungan data
  Notifications/           Notifikasi pelajar
  Policies/                Kebenaran bagi setiap jenis data
  Support/                 Penjana PDF, kod QR dan kemajuan resume
database/
  migrations/              Struktur jadual
  seeders/                 Akaun demo
public/                    Gambar, ikon dan fail PWA
resources/views/           Paparan Blade
routes/web.php             Semua laluan
tests/Feature/             Ujian automatik
data_contoh_li_system.sql  Data contoh lengkap
```

### Tempat untuk membuat perubahan biasa

| Perubahan | Fail |
|---|---|
| Soalan dan penilaian temu bual | `app/Models/Interview.php` |
| Syarat resume lengkap | `app/Support/ResumeProgress.php` |
| Tempoh akses SV selepas tamat LI | `app/Models/CompanySupervisor.php` (`GRACE_DAYS`) |
| Warna dan tema | `resources/views/layouts/_theme.blade.php`, `_dark.blade.php` |
| Gambar latar | `public/images/latar.jpg` |

## 10. Ujian

```bash
php artisan test
```

Ujian menggunakan pangkalan data sementara, jadi data sebenar tidak terjejas. Sambungan PHP `pdo_sqlite` diperlukan.

## 11. Sebelum digunakan secara sebenar

- [ ] Padam akaun demo atau tukar semua kata laluannya.
- [ ] Tetapkan `APP_ENV=production` dan `APP_DEBUG=false`.
- [ ] Tukar `APP_URL` kepada alamat sebenar sistem.
- [ ] Gantikan tetapan Mailpit dengan SMTP sebenar.
- [ ] Gunakan HTTPS. Ia juga diperlukan untuk memasang PWA.
- [ ] Tukar `timezone` dalam `config/app.php` daripada `UTC` kepada `Asia/Kuala_Lumpur`.
- [ ] Sandarkan pangkalan data, folder `storage/app` dan `APP_KEY`.

## 12. Masalah lazim

| Masalah | Penyelesaian |
|---|---|
| Ralat jadual atau lajur tidak wujud | Jalankan `php artisan migrate` |
| Paparan lama masih muncul selepas kemas kini | Jalankan `php artisan optimize:clear`, kemudian muat semula halaman |
| Emel gagal dihantar | Pastikan Mailpit sedang berjalan |
| Pautan SV tidak sah | Buka **Akses SV** dan salin atau hantar pautan baharu. `APP_KEY` yang bertukar turut membatalkan pautan lama |
| Nama SV tiada semasa menetapkan temu bual | Beri SV itu akses portal dahulu |
| Butang **Sahkan** tiada pada logbook | SV syarikat perlu mengesahkan minggu itu dahulu |
| Pelajar tidak boleh memohon | Resume mesti lengkap 100% |
