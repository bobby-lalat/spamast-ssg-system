<?php

namespace App\Http\Controllers\Officer;

use App\Support\DashboardCache;
use App\Http\Controllers\Controller;
use App\Models\Institute;
use App\Models\Program;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        // Eloquent collection with eager loading (no repeated queries per row).
        $students = Student::with(['user', 'program.institute'])
            ->when(filled($request->search), function ($query) use ($request) {
                $term = $request->search;
                $query->where(function ($q) use ($term) {
                    $q->where('student_no', 'like', "%{$term}%")
                        ->orWhereHas('user', fn ($u) => $u->where('first_name', 'like', "%{$term}%")
                            ->orWhere('last_name', 'like', "%{$term}%"));
                });
            })
            ->when(filled($request->institute_id), fn ($q) => $q->whereHas('program', fn ($p) => $p->where('institute_id', $request->institute_id)))
            ->when(filled($request->program_id), fn ($q) => $q->where('program_id', $request->program_id))
            ->orderBy('student_no')
            ->paginate(15)
            ->withQueryString();

        return view('officer.students.index', [
            'students' => $students,
            'institutes' => Institute::orderBy('code')->get(),
            'programs' => Program::orderBy('code')->get(),
        ]);
    }

    public function create()
    {
        return view('officer.students.create', [
            'institutes' => Institute::orderBy('code')->get(),
            'programs' => Program::orderBy('code')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'student_no' => ['required', 'string', 'max:50', 'unique:students,student_no'],
            'program_id' => ['required', 'exists:programs,id'],
            'sex' => ['required', Rule::in(['Male', 'Female'])],
            'year_level' => ['required', 'integer', 'between:1,6'],
        ]);

        DB::transaction(function () use ($data) {
            // Temporary password = the student number (hashed). The student can change it in Profile.
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'first_name' => $data['first_name'],
                    'middle_name' => $data['middle_name'] ?? null,
                    'last_name' => $data['last_name'],
                    'password' => Hash::make($data['student_no']),
                    'role_id' => Role::where('name', 'Student')->value('id'),
                    'is_active' => true,
                    'is_admin' => false,
                ]
            );

            Student::updateOrCreate(['user_id' => $user->id], [
                'program_id' => $data['program_id'],
                'student_no' => $data['student_no'],
                'sex' => $data['sex'],
                'year_level' => $data['year_level'],
            ]);
        });

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('officer.students.index')->with('success', 'Student added. Temporary password is the student number.');
    }

    public function edit(Student $student)
    {
        return view('officer.students.edit', [
            'student' => $student->load('user', 'program'),
            'institutes' => Institute::orderBy('code')->get(),
            'programs' => Program::orderBy('code')->get(),
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($student->user_id)],
            'student_no' => ['required', 'string', 'max:50', Rule::unique('students', 'student_no')->ignore($student->id)],
            'program_id' => ['required', 'exists:programs,id'],
            'sex' => ['required', Rule::in(['Male', 'Female'])],
            'year_level' => ['required', 'integer', 'between:1,6'],
        ]);

        // Both tables change together or not at all.
        DB::transaction(function () use ($student, $data) {
            $student->user->update([
                'first_name' => $data['first_name'],
                'middle_name' => $data['middle_name'] ?? null,
                'last_name' => $data['last_name'],
                'email' => $data['email'],
            ]);

            $student->update([
                'program_id' => $data['program_id'],
                'student_no' => $data['student_no'],
                'sex' => $data['sex'],
                'year_level' => $data['year_level'],
            ]);
        });

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('officer.students.index')->with('success', 'Student updated.');
    }

    public function destroy(Student $student)
    {
        // Deleting the user removes the student row too (cascade on delete).
        $student->user->delete();

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('officer.students.index')->with('success', 'Student deleted.');
    }
}
