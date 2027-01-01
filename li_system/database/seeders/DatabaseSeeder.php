<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Placement;
use App\Models\Programme;
use App\Models\Semester;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akaun koordinator LI
        User::create([
            'name' => 'LI Coordinator',
            'email' => 'admin@li.test',
            'role' => 'admin',
            'password' => '123456789',
        ]);

        // Program dan semester LI contoh (diurus admin)
        $programme = Programme::create(['code' => 'CS110', 'name' => 'Diploma in Information Management']);
        $semester = Semester::create([
            'name' => 'Mac - Ogos 2027',
            'start_date' => '2027-03-01',
            'end_date' => '2027-08-13',
            'is_active' => true,
        ]);

        // Akaun koordinator LI contoh (dicipta oleh admin melalui menu Koordinator)
        $coordinator = User::create([
            'name' => 'Koordinator Program',
            'email' => 'coordinator@li.test',
            'role' => 'coordinator',
            'password' => '123456789',
        ]);
        $programme->coordinators()->attach($coordinator->id);

        // Akaun pelajar contoh
        $user = User::create([
            'name' => 'Ahmad Faiz bin Ali',
            'email' => 'student@li.test',
            'role' => 'student',
            'password' => 'password',
        ]);

        $student = Student::create([
            'user_id' => $user->id,
            'student_no' => '2023123456',
            'ic_no' => '030101-10-1234',
            'programme' => $programme->label,
            'programme_id' => $programme->id,
            'semester' => 4,
            'cgpa' => 3.45,
            'phone' => '012-3456789',
            'address' => 'No 1, Jalan Contoh, 43000 Kajang, Selangor',
        ]);

        // Resume contoh
        $resume = \App\Models\Resume::create(['student_id' => $student->id, 'headline' => 'Web Developer Intern', 'about' => 'Pelajar Diploma Pengurusan Maklumat yang gemar membina sistem web dan sedang mencari tempat latihan industri.']);
        $resume->contact()->create(['phone' => '012-3456789', 'email' => 'student@li.test', 'address' => 'No 1, Jalan Contoh, 43000 Kajang, Selangor']);
        $resume->educations()->create(['institution' => 'Universiti Teknologi MARA', 'qualification' => 'Diploma in Information Management', 'start_year' => 2023, 'end_year' => null, 'sort_order' => 0]);
        $resume->educations()->create(['institution' => 'SMK Contoh', 'qualification' => 'Sijil Pelajaran Malaysia', 'start_year' => 2018, 'end_year' => 2022, 'sort_order' => 1]);
        $resume->experiences()->create(['position' => 'Pembantu Kedai', 'company' => 'Kedai Buku Maju', 'start_year' => 2022, 'end_year' => 2023, 'description' => 'Melayan pelanggan, menyusun stok dan merekod jualan harian.', 'sort_order' => 0]);
        $resume->projects()->create(['title' => 'Sistem Inventori Kedai Buku', 'year' => 2025, 'description' => 'Aplikasi web Laravel untuk merekod stok dan jualan harian.', 'sort_order' => 0]);
        foreach (['HTML & CSS', 'PHP / Laravel', 'MySQL', 'Komunikasi'] as $i => $n) {
            $resume->skills()->create(['name' => $n, 'sort_order' => $i]);
        }
        $resume->languages()->create(['name' => 'Bahasa Melayu', 'level' => 'Native', 'sort_order' => 0]);
        $resume->languages()->create(['name' => 'English', 'level' => 'Intermediate', 'sort_order' => 1]);
        $resume->references()->create(['name' => 'Puan Aminah', 'position' => 'HR Manager', 'company' => 'Tech Nusantara Sdn Bhd', 'phone' => '03-21234567', 'email' => 'hr@technusantara.test', 'sort_order' => 0]);

        $companies = [
            ['Tech Nusantara Sdn Bhd', 'Information Technology', 'Level 5, Menara ABC, Jalan Ampang', 'Kuala Lumpur', 'W.P. Kuala Lumpur', 'Puan Aminah', 'hr@technusantara.test', '03-21234567', '50450', 'Kuala Lumpur'],
            ['Digital Wawasan Sdn Bhd', 'Software Development', 'No 8, Persiaran APEC, Cyberjaya', 'Cyberjaya', 'Selangor', 'Encik Rahman', 'hr@digitalwawasan.test', '03-88887777', '63000', 'Sepang'],
            ['Arkib Negara Malaysia', 'Government / Records', 'Jalan Duta', 'Kuala Lumpur', 'W.P. Kuala Lumpur', 'Cik Siti', 'li@arkib.test', '03-62010688', '50568', 'Kuala Lumpur'],
        ];

        foreach ($companies as $c) {
            Company::create([
                'name' => $c[0], 'industry' => $c[1], 'address' => $c[2], 'city' => $c[3],
                'state' => $c[4], 'contact_person' => $c[5], 'contact_email' => $c[6], 'contact_phone' => $c[7],
                'postcode' => $c[8], 'district' => $c[9],
            ]);
        }

        Placement::create([
            'student_id' => $student->id,
            'company_id' => 1,
            'semester_id' => $semester->id,
            'coordinator_id' => $coordinator->id,
            'department' => 'IT Department',
            'job_title' => 'Intern - Web Developer',
            'job_scope' => 'Membangunkan dan menyelenggara sistem web dalaman syarikat.',
            'supervisor_name' => 'Encik Kamal',
            'supervisor_email' => 'kamal@technusantara.test',
            'supervisor_phone' => '013-9876543',
            'start_date' => '2027-03-01',
            'end_date' => '2027-08-13',
            'allowance' => 800,
            'status' => 'pending',
        ]);
    }
}
