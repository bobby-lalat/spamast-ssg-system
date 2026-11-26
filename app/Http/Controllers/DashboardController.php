<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\Event;
use App\Models\Institute;
use App\Models\Penalty;
use App\Models\Program;
use App\Models\Role;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    /** Cached for 10 minutes. Only plain numbers are cached, never Eloquent models. */
    private const TTL_MINUTES = 10;

    private function upcomingEvents(): int
    {
        return Event::whereDate('event_date', '>=', today())->count();
    }

    public function admin()
    {
        $stats = Cache::remember('admin.stats', now()->addMinutes(self::TTL_MINUTES), fn () => [
            'roles' => Role::withCount('users')->orderBy('name')->get()->pluck('users_count', 'name')->all(),
            'pending' => User::where('is_active', false)->count(),
            'institutes' => Institute::count(),
            'programs' => Program::count(),
        ]);

        return view('dashboards.admin', compact('stats'));
    }

    public function officer()
    {
        $stats = Cache::remember('officer.stats', now()->addMinutes(self::TTL_MINUTES), fn () => [
            'students' => Student::count(),
            'upcoming' => $this->upcomingEvents(),
            'unpaid' => Penalty::where('status', 'unpaid')->count(),
            'announcements' => Announcement::count(),
        ]);

        return view('dashboards.officer', [
            'stats' => $stats,
            'latest' => Announcement::with('user')->latest()->take(3)->get(),
        ]);
    }

    public function adviser()
    {
        $stats = Cache::remember('adviser.stats', now()->addMinutes(self::TTL_MINUTES), fn () => [
            'upcoming' => $this->upcomingEvents(),
            'attendance' => Attendance::count(),
            'unpaid' => Penalty::where('status', 'unpaid')->count(),
        ]);

        return view('dashboards.adviser', [
            'stats' => $stats,
            'latest' => Announcement::with('user')->latest()->take(3)->get(),
        ]);
    }

    public function student(Request $request)
    {
        $user = $request->user();

        $stats = Cache::remember("student.stats.{$user->id}", now()->addMinutes(self::TTL_MINUTES), fn () => [
            'upcoming' => $this->upcomingEvents(),
            'attendance' => $user->student?->attendances()->count() ?? 0,
        ]);

        return view('dashboards.student', [
            'stats' => $stats,
            'latest' => Announcement::with('user')->latest()->take(3)->get(),
        ]);
    }
}
