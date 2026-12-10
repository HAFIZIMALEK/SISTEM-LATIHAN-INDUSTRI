<?php

namespace Tests\Concerns;

use App\Models\Company;
use App\Models\Logbook;
use App\Models\Placement;
use App\Models\Programme;
use App\Models\Resume;
use App\Models\Semester;
use App\Models\Student;
use App\Models\User;

/** Pembantu ujian untuk mencipta pengguna dan data asas (dikongsi antara fasa). */
trait CreatesUsers
{
    protected function makeProgramme(string $code = 'CS110'): Programme
    {
        return Programme::firstOrCreate(['code' => $code], ['name' => 'Diploma '.$code]);
    }

    protected function makeSemester(array $over = []): Semester
    {
        return Semester::create($over + [
            'name' => 'Sem '.uniqid(), 'start_date' => '2027-03-01', 'end_date' => '2027-08-13', 'is_active' => true,
        ]);
    }

    /** Koordinator secara lalai menyelia program CS110 (kecuali program lain diberi). */
    protected function makeUser(string $role, ?string $email = null, ?Programme $programme = null): User
    {
        $user = User::create([
            'name' => ucfirst($role).' Ujian',
            'email' => $email ?? $role.uniqid().'@t.test',
            'role' => $role,
            'password' => 'password',
        ]);

        if ($role === 'coordinator') {
            $user->programmes()->attach(($programme ?? $this->makeProgramme())->id);
        }

        return $user;
    }

    protected function makeStudent(string $no = '2023000001', ?Programme $programme = null): Student
    {
        $user = $this->makeUser('student', "$no@t.test");
        $programme ??= $this->makeProgramme();

        return Student::create([
            'user_id' => $user->id, 'student_no' => $no, 'ic_no' => '1',
            'programme' => $programme->label, 'programme_id' => $programme->id, 'semester' => 3, 'phone' => '012',
        ]);
    }

    /** Resume yang memenuhi semua syarat 100% (profil, hubungan, kelayakan, kemahiran, projek) */
    protected function completeResume(Student $student): Resume
    {
        $resume = Resume::create(['student_id' => $student->id, 'headline' => 'Web Developer', 'about' => 'Pelajar diploma.']);
        $resume->contact()->create(['phone' => '012', 'email' => 'a@b.test', 'address' => 'KL']);
        $resume->educations()->create(['institution' => 'UiTM', 'start_year' => 2023, 'sort_order' => 0]);
        $resume->skills()->create(['name' => 'PHP', 'sort_order' => 0]);
        $resume->projects()->create(['title' => 'Sistem LI', 'sort_order' => 0]);

        return $resume;
    }

    protected function makeCompany(): Company
    {
        return Company::create([
            'name' => 'ACME Sdn Bhd', 'address' => 'Jalan 1', 'city' => 'KL', 'state' => 'WP',
            'contact_person' => 'Aminah', 'contact_email' => 'hr@acme.test', 'contact_phone' => '03-1',
        ]);
    }

    protected function makePlacement(Student $student, string $status = 'pending', ?User $coordinator = null): Placement
    {
        return Placement::create([
            'student_id' => $student->id, 'company_id' => $this->makeCompany()->id,
            'coordinator_id' => $coordinator?->id,
            'job_title' => 'Intern', 'job_scope' => 'Kod', 'supervisor_name' => 'Kamal',
            'supervisor_email' => 'k@acme.test', 'supervisor_phone' => '013',
            'start_date' => '2027-03-01', 'end_date' => '2027-08-13', 'status' => $status,
        ]);
    }

    protected function makeLogbook(Placement $placement, string $status = 'submitted'): Logbook
    {
        return Logbook::create([
            'placement_id' => $placement->id, 'week_no' => 1, 'week_start' => '2027-03-01',
            'week_end' => '2027-03-07', 'activities' => 'Belajar', 'status' => $status,
        ]);
    }
}
