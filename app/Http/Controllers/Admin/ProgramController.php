<?php

namespace App\Http\Controllers\Admin;

use App\Support\DashboardCache;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProgramController extends Controller
{
    private function institutes()
    {
        return DB::table('institutes')->orderBy('code')->get(['id', 'code', 'name']);
    }

    public function index(Request $request)
    {
        $programs = DB::table('programs')
            ->join('institutes', 'institutes.id', '=', 'programs.institute_id') // show each program's institute
            ->select('programs.*', 'institutes.code as institute_code')
            ->when(filled($request->search), function ($query) use ($request) {
                $term = $request->search;
                $query->where(fn ($q) => $q->where('programs.code', 'like', "%{$term}%")->orWhere('programs.name', 'like', "%{$term}%"));
            })
            ->orderBy('institutes.code')
            ->orderBy('programs.code')
            ->paginate(10)
            ->withQueryString();

        return view('admin.programs.index', compact('programs'));
    }

    public function create()
    {
        return view('admin.programs.create', ['institutes' => $this->institutes()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'institute_id' => ['required', 'integer', 'exists:institutes,id'],
            'code' => ['required', 'string', 'max:20', 'unique:programs,code'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        DB::table('programs')->insert([...$data, 'created_at' => now(), 'updated_at' => now()]);

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('admin.programs.index')->with('success', 'Program added.');
    }

    public function edit($program)
    {
        $program = DB::table('programs')->where('id', $program)->first();
        abort_if(is_null($program), 404);

        return view('admin.programs.edit', ['program' => $program, 'institutes' => $this->institutes()]);
    }

    public function update(Request $request, $program)
    {
        abort_unless(DB::table('programs')->where('id', $program)->exists(), 404);

        $data = $request->validate([
            'institute_id' => ['required', 'integer', 'exists:institutes,id'],
            'code' => ['required', 'string', 'max:20', Rule::unique('programs', 'code')->ignore($program)],
            'name' => ['required', 'string', 'max:255'],
        ]);

        DB::table('programs')->where('id', $program)->update([...$data, 'updated_at' => now()]);

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('admin.programs.index')->with('success', 'Program updated.');
    }

    public function destroy($program)
    {
        // Block the delete when students are enrolled in this program.
        if (DB::table('students')->where('program_id', $program)->exists()) {
            return redirect()->route('admin.programs.index')
                ->with('error', 'Cannot delete: students are enrolled in this program.');
        }

        DB::table('programs')->where('id', $program)->delete();

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('admin.programs.index')->with('success', 'Program deleted.');
    }
}
