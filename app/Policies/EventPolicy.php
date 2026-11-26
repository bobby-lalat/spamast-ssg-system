<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    public function update(User $user, Event $event): bool
    {
        return $user->hasRole('Officer');
    }

    /** Officers may delete an event only while it has no attendance rows. */
    public function delete(User $user, Event $event): bool
    {
        return $user->hasRole('Officer') && ! $event->attendances()->exists();
    }
}
