<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Support\DashboardCache;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AnnouncementController extends Controller
{
    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'], // 5 MB
        ];
    }

    /** File name = slug of the title + short random value, e.g. midterm-schedule-k3j9ab.pdf */
    private function storeAttachment(UploadedFile $file, string $title): string
    {
        $name = Str::slug($title) . '-' . Str::lower(Str::random(6)) . '.' . strtolower($file->getClientOriginalExtension());

        return $file->storeAs('announcements', $name, 'public');
    }

    public function create()
    {
        return view('officer.announcements.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        Announcement::create([
            'user_id' => $request->user()->id,
            'title' => $data['title'],
            'body' => $data['body'],
            'attachment' => $request->hasFile('attachment')
                ? $this->storeAttachment($request->file('attachment'), $data['title'])
                : null,
        ]);

        DashboardCache::forgetAll();

        return redirect()->route('announcements.index')->with('success', 'Announcement posted.');
    }

    public function edit(Announcement $announcement)
    {
        return view('officer.announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $data = $request->validate($this->rules());

        $attachment = $announcement->attachment;

        if ($request->hasFile('attachment')) {
            // Remove the replaced file from the disk.
            if (filled($attachment)) {
                Storage::disk('public')->delete($attachment);
            }
            $attachment = $this->storeAttachment($request->file('attachment'), $data['title']);
        }

        $announcement->update(['title' => $data['title'], 'body' => $data['body'], 'attachment' => $attachment]);

        DashboardCache::forgetAll();

        return redirect()->route('announcements.index')->with('success', 'Announcement updated.');
    }

    public function destroy(Announcement $announcement)
    {
        if (filled($announcement->attachment)) {
            Storage::disk('public')->delete($announcement->attachment);
        }

        $announcement->delete();

        DashboardCache::forgetAll();

        return redirect()->route('announcements.index')->with('success', 'Announcement deleted.');
    }
}
