<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /** An Admin may delete other accounts, but never their own. */
    public function delete(User $user, User $model): bool
    {
        return $user->hasRole('Admin') && $user->id !== $model->id;
    }
}
