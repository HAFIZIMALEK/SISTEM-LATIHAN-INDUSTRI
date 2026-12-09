<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Placement;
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
            'password' => 'password',
        ]);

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
            'programme' => 'CS110 - Diploma in Information Management',
            'semester' => 4,
            'cgpa' => 3.45,
            'phone' => '012-3456789',
            'address' => 'No 1, Jalan Contoh, 43000 Kajang, Selangor',
        ]);

        $companies = [
            ['Tech Nusantara Sdn Bhd', 'Information Technology', 'Level 5, Menara ABC, Jalan Ampang', 'Kuala Lumpur', 'Kuala Lumpur', 'Puan Aminah', 'hr@technusantara.test', '03-21234567'],
            ['Digital Wawasan Sdn Bhd', 'Software Development', 'No 8, Persiaran APEC, Cyberjaya', 'Cyberjaya', 'Selangor', 'Encik Rahman', 'hr@digitalwawasan.test', '03-88887777'],
            ['Arkib Negara Malaysia', 'Government / Records', 'Jalan Duta', 'Kuala Lumpur', 'Kuala Lumpur', 'Cik Siti', 'li@arkib.test', '03-62010688'],
        ];

        foreach ($companies as $c) {
            Company::create([
                'name' => $c[0], 'industry' => $c[1], 'address' => $c[2], 'city' => $c[3],
                'state' => $c[4], 'contact_person' => $c[5], 'contact_email' => $c[6], 'contact_phone' => $c[7],
            ]);
        }

        Placement::create([
            'student_id' => $student->id,
            'company_id' => 1,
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
