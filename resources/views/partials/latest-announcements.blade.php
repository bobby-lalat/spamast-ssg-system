<div class="card">
    <div class="head" style="margin-bottom:10px"><h3 style="color:#ede9fe">Latest announcements</h3>
        <a href="{{ route('announcements.index') }}" class="btn small ghost">View all</a></div>
    @forelse ($latest as $announcement)
        <div style="padding:10px 0;border-bottom:1px solid #23233a">
            <a href="{{ route('announcements.show', $announcement) }}" style="color:#c4b5fd;font-weight:700;text-decoration:none">{{ $announcement->title }}</a>
            <small style="display:block;color:#8a8aa3">{{ $announcement->user->full_name }} &middot; {{ $announcement->created_at->format('M d, Y') }}</small>
            <div style="color:#b4b4c8;font-size:14px">{{ Str::limit($announcement->body, 80) }}</div>
        </div>
    @empty
        <p style="color:#a1a1b5">No announcements yet.</p>
    @endforelse
</div>
