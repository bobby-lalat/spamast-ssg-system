<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - SPAMAST SSG</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #0a0a0f; color: #e4e4ef; min-height: 100vh; }
        .app { display: flex; min-height: 100vh; }
        .sidebar { width: 240px; background: #101017; border-right: 1px solid #23233a; padding: 22px 14px; display: flex; flex-direction: column; flex-shrink: 0; }
        .sidebar .brand { color: #a78bfa; font-weight: 700; font-size: 20px; padding: 0 10px 18px; }
        .sidebar .brand span { display: block; font-size: 10px; letter-spacing: 3px; color: #8a8aa3; font-weight: 600; }
        .sidebar .group { font-size: 11px; letter-spacing: 1.5px; color: #7c7c96; font-weight: 700; padding: 14px 10px 6px; text-transform: uppercase; }
        .sidebar a, .sidebar button.link { display: block; width: 100%; text-align: left; padding: 10px 12px; border-radius: 10px; color: #d4d4e4; text-decoration: none; font-size: 14px; font-weight: 600; background: none; border: none; cursor: pointer; font-family: inherit; }
        .sidebar a:hover, .sidebar button.link:hover { background: #1c1730; color: #c4b5fd; }
        .sidebar a.active { background: #7c3aed; color: #fff; }
        .sidebar .bottom { margin-top: auto; border-top: 1px solid #23233a; padding-top: 10px; }
        .main { flex: 1; min-width: 0; }
        .topbar { background: #101017; display: flex; align-items: center; justify-content: space-between; padding: 14px 28px; border-bottom: 1px solid #23233a; }
        .topbar h2 { font-size: 20px; color: #ede9fe; }
        .who { display: flex; align-items: center; gap: 10px; }
        .who .name { font-weight: 700; font-size: 14px; text-align: right; }
        .who .role { display: block; font-size: 12px; color: #a78bfa; font-weight: 600; }
        .avatar { width: 40px; height: 40px; border-radius: 50%; background: #7c3aed; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; overflow: hidden; }
        .avatar img { width: 100%; height: 100%; object-fit: cover; }
        .content { padding: 28px; max-width: 1100px; }
        .card { background: #14141c; border: 1px solid #23233a; border-radius: 16px; padding: 24px; box-shadow: 0 10px 30px rgba(139,92,246,.08); overflow-x: auto; margin-bottom: 20px; }
        .head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; flex-wrap: wrap; gap: 10px; }
        h1 { font-size: 24px; color: #ede9fe; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 16px; margin-bottom: 20px; }
        .stat { background: #14141c; border: 1px solid #23233a; border-left: 4px solid #7c3aed; border-radius: 16px; padding: 20px; }
        .stat small { display: block; color: #a1a1b5; font-size: 12px; letter-spacing: 1px; text-transform: uppercase; font-weight: 700; }
        .stat strong { display: block; font-size: 30px; color: #c4b5fd; margin-top: 6px; }
        .btn { display: inline-block; background: #7c3aed; color: #fff; border: none; padding: 10px 18px; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; text-decoration: none; font-family: inherit; }
        .btn:hover { background: #6d28d9; }
        .btn.ghost { background: #1f1836; color: #c4b5fd; }
        .btn.danger { background: #b91c1c; }
        .btn.small { padding: 6px 12px; font-size: 13px; }
        .filters { display: flex; gap: 10px; margin-bottom: 18px; flex-wrap: wrap; }
        select, input, textarea { padding: 10px 12px; border: 1px solid #3a3a4d; border-radius: 10px; font-size: 14px; font-family: inherit; background: #0e0e14; color: #ede9fe; }
        select:focus, input:focus, textarea:focus { outline: none; border-color: #8b5cf6; box-shadow: 0 0 0 3px rgba(139,92,246,.3); }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { text-align: left; padding: 10px; color: #a78bfa; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; border-bottom: 2px solid #2a2a3a; }
        td { padding: 12px 10px; border-bottom: 1px solid #1f1f2e; vertical-align: middle; }
        td small { display: block; color: #8a8aa3; font-size: 12px; }
        .actions { display: flex; gap: 6px; align-items: center; }
        .actions form { display: inline; }
        .badge { padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; }
        .badge.on { background: #12301f; color: #86efac; }
        .badge.off { background: #3b1219; color: #fca5a5; }
        .alert { padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-size: 14px; display: flex; justify-content: space-between; gap: 12px; }
        .alert.ok { background: #12301f; color: #86efac; }
        .alert.bad { background: #3b1219; color: #fca5a5; }
        .alert ul { margin-left: 18px; }
        .alert button { background: none; border: none; font-size: 18px; cursor: pointer; color: inherit; }
        .form-card { max-width: 560px; }
        .field { margin-bottom: 18px; }
        .field label { display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px; }
        .field select, .field input { width: 100%; }
        .field .check { display: flex; align-items: center; gap: 8px; font-weight: 500; }
        .field .check input { width: auto; }
        .row { display: flex; gap: 14px; }
        .row .field { flex: 1; }
        .hint { color: #8a8aa3; font-size: 13px; margin-top: 4px; }
        .empty { text-align: center; color: #8a8aa3; padding: 30px 0; }
        .pagination { display: flex; list-style: none; gap: 6px; margin-top: 18px; justify-content: center; flex-wrap: wrap; }
        .pagination .page-link { display: block; padding: 6px 12px; border-radius: 8px; border: 1px solid #3a3a4d; font-size: 13px; text-decoration: none; color: #c4b5fd; background: #14141c; }
        .pagination .active .page-link { background: #7c3aed; color: #fff; border-color: #7c3aed; }
        .pagination .disabled .page-link { color: #5c5c75; }
        @media (max-width: 800px) { .app { flex-direction: column; } .sidebar { width: 100%; } .row { flex-direction: column; gap: 0; } }
    </style>
    @stack('styles')
</head>
<body>
<div class="app">
    <aside class="sidebar">
        @include('partials.sidebar')
    </aside>

    <div class="main">
        <header class="topbar">
            <h2>@yield('title', 'Dashboard')</h2>
            <div class="who">
                <div>
                    <span class="name">{{ auth()->user()->full_name }}</span>
                    <span class="role">{{ auth()->user()->role?->name }}</span>
                </div>
                <div class="avatar">
                    @if (auth()->user()->photo)
                        <img src="{{ asset('storage/' . auth()->user()->photo) }}" alt="Profile photo">
                    @else
                        {{ auth()->user()->initials }}
                    @endif
                </div>
            </div>
        </header>

        <section class="content">
            {{-- Flash messages (session keys: success and error) --}}
            @if (session('success'))
                <div class="alert ok"><span>{{ session('success') }}</span><button type="button" onclick="this.parentElement.remove()">&times;</button></div>
            @endif
            @if (session('error'))
                <div class="alert bad"><span>{{ session('error') }}</span><button type="button" onclick="this.parentElement.remove()">&times;</button></div>
            @endif

            @yield('content')
        </section>
    </div>
</div>
</body>
</html>
