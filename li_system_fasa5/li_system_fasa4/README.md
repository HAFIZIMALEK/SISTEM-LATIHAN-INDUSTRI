# Sistem Pengurusan Latihan Industri (LI) - IMS566

Aplikasi web Laravel untuk mendigitalkan **Borang Permohonan Penempatan LI** dan **Logbook Mingguan**.
Folder ini mengandungi **kod aplikasi sahaja** (overlay). Ia diletakkan di atas projek Laravel baharu.

## Ciri (ikut rubrik IMS566)

| Keperluan | Pelaksanaan |
|---|---|
| Database + ERD | 5 jadual berhubungan (lihat ERD di bawah) |
| Authentication | Login / logout / daftar pelajar, role `admin` & `student`, throttle login |
| Create | Borang permohonan LI, logbook, syarikat |
| Read all | Senarai permohonan, syarikat, pelajar, logbook (paginate) |
| Read one | Butiran permohonan, syarikat, pelajar |
| Update / Delete | Pelajar ubah/padam permohonan selagi `pending`; koordinator lulus/tolak/padam |
| Search / filter | Nama, no. pelajar, syarikat, jawatan, status, negeri |
| Export PDF | Senarai penempatan (ikut penapis) dan borang permohonan individu |
| UI responsif | Bootstrap 5 (CDN), navbar responsif |

## Role

- **Koordinator LI (admin)**: lihat semua permohonan, lulus/tolak, sahkan logbook, urus syarikat & pelajar.
- **Pelajar (student)**: daftar sendiri, hantar permohonan, isi logbook selepas diluluskan.

## ERD

```mermaid
erDiagram
    USERS ||--o| STUDENTS : "has profile"
    STUDENTS ||--o{ PLACEMENTS : applies
    COMPANIES ||--o{ PLACEMENTS : hosts
    PLACEMENTS ||--o{ LOGBOOKS : has

    USERS { bigint id PK string name string email string role string password }
    STUDENTS { bigint id PK bigint user_id FK string student_no string ic_no string programme tinyint semester decimal cgpa string phone text address }
    COMPANIES { bigint id PK string name string industry text address string city string state string contact_person string contact_email string contact_phone }
    PLACEMENTS { bigint id PK bigint student_id FK bigint company_id FK string job_title text job_scope string supervisor_name date start_date date end_date decimal allowance string status text remarks }
    LOGBOOKS { bigint id PK bigint placement_id FK tinyint week_no date week_start date week_end text activities text learning_outcome string status text comment }
```

## Pemasangan (PHP 8.3+, Composer, MySQL/SQLite)

```bash
# 1. Projek Laravel baharu
composer create-project laravel/laravel li-system
cd li-system

# 2. Pakej PDF
composer require barryvdh/laravel-dompdf

# 3. Salin kandungan folder ini ke dalam projek (timpa fail sedia ada):
#    app/  database/  resources/  routes/  
#    (User.php, AppServiceProvider.php, web.php, DatabaseSeeder.php akan ditimpa)

# 4. Tetapan database dalam .env, kemudian:
php artisan migrate --seed
php artisan serve
```

Padam `resources/views/welcome.blade.php` jika mahu (tidak digunakan).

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
| Logbook mingguan pelajar | `/placements/{id}/logbooks` |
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
php artisan migrate         # profil, verify_token, announcements, company_messages
```

### PWA

Perlu HTTPS di produksi (`localhost` dibenarkan semasa pembangunan). Butang **Pasang aplikasi** muncul di sidebar
apabila pelayar menyokong pemasangan. Halaman tidak disimpan dalam cache (data peribadi); hanya aset statik dan `offline.html`.

## Akaun demo (dari seeder)

| Role | Emel | Kata laluan |
|---|---|---|
| Koordinator | admin@li.test | password |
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
app/Http/Controllers/   Auth, Dashboard, Company, Student, Placement, Logbook
app/Http/Middleware/    AdminOnly
app/Models/             User, Student, Company, Placement, Logbook
database/migrations/    5 migration (role, students, companies, placements, logbooks)
database/seeders/       DatabaseSeeder (akaun demo + data contoh)
resources/views/        layouts, auth, dashboard, companies, students, placements, logbooks
routes/web.php
```
