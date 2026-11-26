@include('partials.errors')
<div class="field"><label for="title">Title</label>
    <input type="text" id="title" name="title" value="{{ old('title', $announcement->title ?? '') }}" required></div>
<div class="field"><label for="body">Message</label>
    <textarea id="body" name="body" rows="6" style="width:100%" required>{{ old('body', $announcement->body ?? '') }}</textarea></div>
<div class="field"><label for="attachment">Attachment (optional: PDF, JPG, PNG or WEBP, max 5 MB)</label>
    <input type="file" id="attachment" name="attachment" accept=".pdf,.jpg,.jpeg,.png,.webp">
    @if (isset($announcement) && $announcement->attachment)
        <div class="hint">Current file: <a href="{{ asset('storage/' . $announcement->attachment) }}" target="_blank" style="color:#a78bfa">open</a>. Choosing a new file replaces it.</div>
    @endif</div>
