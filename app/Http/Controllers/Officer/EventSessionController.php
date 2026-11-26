<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\EventSession;
use Illuminate\Http\Request;

class EventSessionController extends Controller
{
    /** Open or close check-in / check-out of a MANUAL event's session. */
    public function toggle(Request $request, EventSession $session)
    {
        $data = $request->validate(['type' => ['required', 'in:check_in,check_out']]);

        $event = $session->event;
        abort_unless($event->availability === 'manual', 403);

        $column = $data['type'] . '_open';
        $session->update([$column => ! $session->{$column}]);

        return redirect()->route('events.show', $event)
            ->with('success', ($data['type'] === 'check_in' ? 'Check-in' : 'Check-out') . ($session->{$column} ? ' opened.' : ' closed.'));
    }
}
