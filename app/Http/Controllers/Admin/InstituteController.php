<?php

namespace App\Http\Controllers\Admin;

use App\Support\DashboardCache;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** Query Builder version of CRUD: DB::table() instead of Eloquent. */
class InstituteController extends Controller
{
    public function index(Request $request)
    {
        $institutes = DB::table('institutes')
            ->when(filled($request->search), function ($query) use ($request) {
                $term = $request->search;
                $query->where(fn ($q) => $q->where('code', 'like', "%{$term}%")->orWhere('name', 'like', "%{$term}%"));
            })
            ->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        return view('admin.institutes.index', compact('institutes'));
    }

    public function create()
    {
        return view('admin.institutes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:institutes,code'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        // Query Builder does not set timestamps, so we do it by hand.
        DB::table('institutes')->insert([...$data, 'created_at' => now(), 'updated_at' => now()]);

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('admin.institutes.index')->with('success', 'Institute added.');
    }

    public function edit($institute)
    {
        $institute = DB::table('institutes')->where('id', $institute)->first();
        abort_if(is_null($institute), 404);

        return view('admin.institutes.edit', compact('institute'));
    }

    public function update(Request $request, $institute)
    {
        abort_unless(DB::table('institutes')->where('id', $institute)->exists(), 404);

        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('institutes', 'code')->ignore($institute)],
            'name' => ['required', 'string', 'max:255'],
        ]);

        DB::table('institutes')->where('id', $institute)->update([...$data, 'updated_at' => now()]);

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('admin.institutes.index')->with('success', 'Institute updated.');
    }

    public function destroy($institute)
    {
        // Block the delete when programs still belong to this institute.
        if (DB::table('programs')->where('institute_id', $institute)->exists()) {
            return redirect()->route('admin.institutes.index')
                ->with('error', 'Cannot delete: this institute still has programs.');
        }

        DB::table('institutes')->where('id', $institute)->delete();

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('admin.institutes.index')->with('success', 'Institute deleted.');
    }
}
