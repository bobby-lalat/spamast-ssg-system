<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventSession extends Model
{
    protected $fillable = [
        'event_id', 'period',
        'check_in_start', 'check_in_end', 'check_out_start', 'check_out_end',
        'check_in_open', 'check_out_open',
    ];

    protected function casts(): array
    {
        return [
            'check_in_open' => 'boolean',
            'check_out_open' => 'boolean',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function isCheckInOpen(): bool
    {
        return $this->isOpen('check_in');
    }

    public function isCheckOutOpen(): bool
    {
        return $this->isOpen('check_out');
    }

    /** $type is "check_in" or "check_out". */
    private function isOpen(string $type): bool
    {
        $event = $this->event;

        // Manual event: the Officer's open/closed switch decides.
        if ($event->availability === 'manual') {
            return (bool) $this->{$type . '_open'};
        }

        // Scheduled event: must be the event date and inside the time window.
        if (! $event->event_date->isToday()) {
            return false;
        }

        $start = $this->{$type . '_start'};
        $end = $this->{$type . '_end'};

        if (blank($start) || blank($end)) {
            return false;
        }

        $now = now()->format('H:i:s');

        return $now >= $start && $now <= $end;
    }

    /** Readable window such as "8:00 AM - 9:00 AM". */
    public function windowLabel(string $type): string
    {
        $start = $this->{$type . '_start'};
        $end = $this->{$type . '_end'};

        if (blank($start) || blank($end)) {
            return 'Not set';
        }

        return Carbon::createFromFormat('H:i:s', $start)->format('g:i A')
            . ' - ' . Carbon::createFromFormat('H:i:s', $end)->format('g:i A');
    }
}
