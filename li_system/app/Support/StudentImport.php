<?php

namespace App\Support;

use App\Mail\StudentInvite;
use App\Models\Programme;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/** Cipta akaun pelajar secara pukal daripada fail CSV. */
class StudentImport
{
    public const COLUMNS = ['nama', 'emel', 'no_pelajar', 'no_kp', 'kod_program', 'semester', 'telefon'];

    public const MAX_ROWS = 200;

    /**
     * Baca CSV kepada senarai baris (kunci = nama lajur). Menerima pemisah koma atau koma bertitik (tetapan Excel).
     *
     * @return array<int,array<string,string>> diindeks ikut nombor baris dalam fail
     *
     * @throws \InvalidArgumentException jika fail tidak mengikut templat
     */
    public static function read(string $path): array
    {
        $text = (string) file_get_contents($path);
        if (! mb_check_encoding($text, 'UTF-8')) {
            $text = mb_convert_encoding($text, 'UTF-8', 'Windows-1252');
        }
        $text = preg_replace('/^\xEF\xBB\xBF/', '', $text);

        $stream = fopen('php://temp', 'r+');
        fwrite($stream, $text);
        rewind($stream);

        $first = (string) strtok($text, "\r\n");
        $delimiter = substr_count($first, ';') > substr_count($first, ',') ? ';' : ',';

        $header = array_map(fn ($h) => Str::lower(trim((string) $h)), fgetcsv($stream, null, $delimiter, '"', '') ?: []);
        $missing = array_diff(self::COLUMNS, $header);
        if ($missing) {
            throw new \InvalidArgumentException('Lajur tiada dalam fail: '.implode(', ', $missing).'. Gunakan templat yang disediakan.');
        }

        $rows = [];
        for ($line = 2; ($cells = fgetcsv($stream, null, $delimiter, '"', '')) !== false; $line++) {
            if (trim(implode('', array_map('strval', $cells))) === '') {
                continue;
            }
            $row = [];
            foreach (self::COLUMNS as $column) {
                $row[$column] = trim((string) ($cells[array_search($column, $header, true)] ?? ''));
            }
            $rows[$line] = $row;
        }
        fclose($stream);

        if (! $rows) {
            throw new \InvalidArgumentException('Fail tidak mengandungi sebarang pelajar.');
        }
        if (count($rows) > self::MAX_ROWS) {
            throw new \InvalidArgumentException('Maksimum '.self::MAX_ROWS.' pelajar bagi setiap fail. Pecahkan fail anda.');
        }

        return $rows;
    }

    /**
     * Baris yang sah dicipta; baris bermasalah dilangkau dan dilaporkan.
     *
     * @return array{created:array<int,User>,errors:array<int,array{line:int,name:string,message:string}>}
     */
    public static function create(array $rows, User $by): array
    {
        // Koordinator hanya boleh mendaftarkan pelajar bagi program yang diselianya
        $programmes = ($by->isAdmin() ? Programme::all() : $by->programmes()->get())->keyBy(fn ($p) => Str::upper($p->code));
        $created = [];
        $errors = [];

        foreach ($rows as $line => $row) {
            $row = self::clean($row);
            $programme = $programmes->get(Str::upper($row['kod_program']));

            $validator = Validator::make($row, [
                'nama' => ['required', 'string', 'max:255'],
                'emel' => ['required', 'email', 'max:255', 'unique:users,email'],
                'no_pelajar' => ['required', 'string', 'max:20', 'unique:students,student_no'],
                'no_kp' => ['required', 'string', 'max:20', 'not_regex:/[eE]\+/'],
                'semester' => ['required', 'integer', 'between:1,12'],
                'telefon' => ['required', 'string', 'max:20', 'not_regex:/[eE]\+/'],
            ], [
                'required' => ':attribute kosong.',
                'unique' => ':attribute sudah berdaftar.',
                'email' => 'Emel tidak sah.',
                'between' => 'Semester mesti antara 1 dan 12.',
                'integer' => ':attribute mesti nombor.',
                'max' => ':attribute terlalu panjang.',
                'not_regex' => ':attribute telah diubah oleh Excel (contoh 3.01E+10). Format lajur sebagai Text.',
            ], ['nama' => 'Nama', 'emel' => 'Emel', 'no_pelajar' => 'No. pelajar', 'no_kp' => 'No. KP', 'semester' => 'Semester', 'telefon' => 'Telefon']);

            $problems = $validator->errors()->all();
            if (! $programme) {
                $problems[] = 'Kod program "'.$row['kod_program'].'" tidak wujud'.($by->isAdmin() ? '.' : ' atau bukan di bawah seliaan anda.');
            }
            if ($problems) {
                $errors[] = ['line' => $line, 'name' => $row['nama'], 'message' => implode(' ', $problems)];

                continue;
            }

            $created[] = DB::transaction(function () use ($row, $programme) {
                $user = User::create(['name' => $row['nama'], 'email' => $row['emel'], 'role' => 'student', 'password' => Str::random(40)]);
                Student::create([
                    'user_id' => $user->id, 'student_no' => $row['no_pelajar'], 'ic_no' => $row['no_kp'],
                    'programme' => $programme->label, 'programme_id' => $programme->id,
                    'semester' => (int) $row['semester'], 'phone' => $row['telefon'],
                ]);

                return $user;
            });
        }

        return compact('created', 'errors');
    }

    /** Excel membuang sifar di hadapan nombor: pulihkan untuk No. KP dan telefon */
    private static function clean(array $row): array
    {
        $row['emel'] = Str::lower($row['emel']);
        $row['no_kp'] = str_replace([' ', '-'], '', $row['no_kp']);
        if (ctype_digit($row['no_kp']) && in_array(strlen($row['no_kp']), [10, 11], true)) {
            $row['no_kp'] = str_pad($row['no_kp'], 12, '0', STR_PAD_LEFT);
        }
        if (preg_match('/^1\d{7,9}$/', str_replace([' ', '-'], '', $row['telefon']))) {
            $row['telefon'] = '0'.$row['telefon'];
        }

        return $row;
    }

    /** Emel pautan "tetapkan kata laluan" (sah 7 hari). Pulangkan false jika emel gagal dihantar. */
    public static function invite(User $user): bool
    {
        $token = Password::broker('invites')->createToken($user);

        try {
            Mail::to($user->email)->send(new StudentInvite($user, route('password.invite', ['token' => $token, 'email' => $user->email])));
        } catch (\Throwable $e) {
            report($e);

            return false;
        }

        return true;
    }
}
