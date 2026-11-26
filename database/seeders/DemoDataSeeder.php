<?php

namespace Database\Seeders;

use App\Models\Institute;
use App\Models\Program;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Sample institutes and programs (edit the names to match your school).
        $institutes = [
            'ICT' => ['Institute of Information and Computing Technology', ['BSIT' => 'BS Information Technology', 'BSCS' => 'BS Computer Science']],
            'IAF' => ['Institute of Agriculture and Fisheries', ['BSA' => 'BS Agriculture', 'BSF' => 'BS Fisheries']],
            'IBM' => ['Institute of Business and Management', ['BSBA' => 'BS Business Administration', 'BSHM' => 'BS Hospitality Management']],
            'IED' => ['Institute of Education', ['BEED' => 'Bachelor of Elementary Education', 'BSED' => 'Bachelor of Secondary Education']],
        ];

        $programIds = [];
        foreach ($institutes as $code => [$name, $programs]) {
            $institute = Institute::updateOrCreate(['code' => $code], ['name' => $name]);
            foreach ($programs as $pCode => $pName) {
                $program = Program::updateOrCreate(['code' => $pCode], ['institute_id' => $institute->id, 'name' => $pName]);
                $programIds[] = $program->id;
            }
        }

        $roles = collect(['Officer', 'Adviser', 'Student'])
            ->mapWithKeys(fn ($name) => [$name => Role::firstOrCreate(['name' => $name])->id]);

        // One Officer and one Adviser (updateOrCreate by email: no duplicates on re-run).
        $staff = [
            ['Officer', 'officer@spamast.edu.ph', 'Olivia', 'Officer'],
            ['Adviser', 'adviser@spamast.edu.ph', 'Adrian', 'Adviser'],
        ];
        foreach ($staff as [$role, $email, $first, $last]) {
            User::updateOrCreate(['email' => $email], [
                'role_id' => $roles[$role],
                'first_name' => $first,
                'last_name' => $last,
                'password' => Hash::make('Student@12345'),
                'is_active' => true,
                'is_admin' => false,
            ]);
        }

        // 20 students, both sexes, spread over all programs.
        $people = [
            ['Juan', 'Dela Cruz', 'Male'], ['Maria', 'Santos', 'Female'], ['Mark', 'Reyes', 'Male'],
            ['Ana', 'Mendoza', 'Female'], ['Paolo', 'Garcia', 'Male'], ['Liza', 'Torres', 'Female'],
            ['Carlo', 'Lim', 'Male'], ['Grace', 'Cruz', 'Female'], ['Jose', 'Ramos', 'Male'],
            ['Rose', 'Bautista', 'Female'], ['Miguel', 'Flores', 'Male'], ['Jenny', 'Villanueva', 'Female'],
            ['Rafael', 'Aquino', 'Male'], ['Carla', 'Domingo', 'Female'], ['Daniel', 'Castro', 'Male'],
            ['Nina', 'Navarro', 'Female'], ['Kevin', 'Pascual', 'Male'], ['Bea', 'Salazar', 'Female'],
            ['Joshua', 'Mercado', 'Male'], ['Hannah', 'Valdez', 'Female'],
        ];

        foreach ($people as $i => [$first, $last, $sex]) {
            $email = Str::slug($first . '.' . $last, '.') . '@student.spamast.edu.ph';

            $user = User::updateOrCreate(['email' => $email], [
                'role_id' => $roles['Student'],
                'first_name' => $first,
                'last_name' => $last,
                'password' => Hash::make('Student@12345'),
                'is_active' => true,
                'is_admin' => false,
            ]);

            Student::updateOrCreate(['user_id' => $user->id], [
                'program_id' => $programIds[$i % count($programIds)],
                'student_no' => sprintf('2024-%04d', $i + 1),
                'sex' => $sex,
                'year_level' => ($i % 4) + 1,
            ]);
        }
    }
}
