<?php

use App\Http\Controllers\Admin\InstituteController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\Officer\AnnouncementController as OfficerAnnouncementController;
use App\Http\Controllers\Officer\AttendanceController as OfficerAttendanceController;
use App\Http\Controllers\Officer\EventController as OfficerEventController;
use App\Http\Controllers\Officer\EventSessionController;
use App\Http\Controllers\Officer\PenaltyController as OfficerPenaltyController;
use App\Http\Controllers\Officer\StudentController;
use App\Http\Controllers\PenaltyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Student\AttendanceController as StudentAttendanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('landing-page'))->name('home');

// Guests only. A signed-in user is redirected to their dashboard (bootstrap/app.php).
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'index'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

// Any signed-in user.
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/main', [MainController::class, 'view'])->name('main');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// One group per role: auth first, then the role check (wrong role = 403).
Route::middleware(['auth', 'role:Admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    Route::patch('users/{user}/toggle', [AdminUserController::class, 'toggle'])->name('users.toggle');
    Route::resource('users', AdminUserController::class)->except(['show']);
    Route::resource('institutes', InstituteController::class)->except(['show']);
    Route::resource('programs', ProgramController::class)->except(['show']);
});

Route::middleware(['auth', 'role:Officer'])->prefix('officer')->name('officer.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'officer'])->name('dashboard');

    Route::resource('students', StudentController::class)->except(['show']);

    // Create, edit and delete announcements (list and detail are shared, see below).
    Route::resource('announcements', OfficerAnnouncementController::class)->except(['index', 'show']);

    // Create/edit/delete events (the list and detail pages are shared, see below).
    Route::resource('events', OfficerEventController::class)->except(['index', 'show']);

    // Open or close check-in / check-out of a manual event's session.
    Route::patch('sessions/{session}/toggle', [EventSessionController::class, 'toggle'])->name('sessions.toggle');

    Route::post('attendance', [OfficerAttendanceController::class, 'store'])->name('attendance.store');
    Route::put('attendance/{attendance}', [OfficerAttendanceController::class, 'update'])->name('attendance.update');
    Route::delete('attendance/{attendance}', [OfficerAttendanceController::class, 'destroy'])->name('attendance.destroy');

    Route::post('events/{event}/penalties/generate', [OfficerPenaltyController::class, 'generate'])->name('penalties.generate');
    Route::put('penalties/{penalty}', [OfficerPenaltyController::class, 'update'])->name('penalties.update');
    Route::delete('penalties/{penalty}', [OfficerPenaltyController::class, 'destroy'])->name('penalties.destroy');
});

Route::middleware(['auth', 'role:Adviser'])->prefix('adviser')->name('adviser.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'adviser'])->name('dashboard');
});

Route::middleware(['auth', 'role:Student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'student'])->name('dashboard');

    Route::post('sessions/{session}/check-in', [StudentAttendanceController::class, 'checkIn'])->name('attendance.check-in');
    Route::post('sessions/{session}/check-out', [StudentAttendanceController::class, 'checkOut'])->name('attendance.check-out');
});

// Shared pages: the same event page shows different controls per role.
Route::middleware(['auth', 'role:Officer,Adviser,Student'])->group(function () {
    Route::get('events', [EventController::class, 'index'])->name('events.index');
    Route::get('events/{event}', [EventController::class, 'show'])->name('events.show');

    Route::get('announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('announcements/{announcement}', [AnnouncementController::class, 'show'])->name('announcements.show');
});

Route::middleware(['auth', 'role:Officer,Adviser'])->group(function () {
    Route::get('attendance', [AttendanceController::class, 'events'])->name('attendance.events');
    Route::get('penalties', [PenaltyController::class, 'events'])->name('penalties.events');
    Route::get('events/{event}/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('events/{event}/penalties', [PenaltyController::class, 'index'])->name('penalties.index');
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/{event}', [ReportController::class, 'show'])->name('reports.show');
});
