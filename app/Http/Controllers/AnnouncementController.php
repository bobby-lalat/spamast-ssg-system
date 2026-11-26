<?php

namespace App\Http\Controllers;

use App\Models\Announcement;

/** Read-only list and detail for Officer, Adviser and Student. */
class AnnouncementController extends Controller
{
    public function index()
    {
        return view('announcements.index', [
            'announcements' => Announcement::with('user')->latest()->paginate(10),
        ]);
    }

    public function show(Announcement $announcement)
    {
        return view('announcements.show', compact('announcement'));
    }
}
