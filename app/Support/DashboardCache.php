<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Cache;

/** Clears the cached dashboard numbers after records change. */
class DashboardCache
{
    public static function forgetAll(): void
    {
        foreach (['admin.stats', 'officer.stats', 'adviser.stats'] as $key) {
            Cache::forget($key);
        }

        // Students have one cached value each: student.stats.{user_id}
        User::query()->pluck('id')->each(fn ($id) => Cache::forget("student.stats.{$id}"));
    }
}
