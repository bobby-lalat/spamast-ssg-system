<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'role_id', 'first_name', 'middle_name', 'last_name',
        'email', 'password', 'is_active', 'is_admin', 'photo',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',   // plain passwords are hashed automatically
            'is_active' => 'boolean',
            'is_admin' => 'boolean',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }

    /** True when the user's role name is one of the given names. */
    public function hasRole(string ...$names): bool
    {
        return in_array($this->role?->name, $names, true);
    }

    /** Route name of this user's own dashboard (Student is the default). */
    public function dashboardRoute(): string
    {
        return match ($this->role?->name) {
            'Admin' => 'admin.dashboard',
            'Officer' => 'officer.dashboard',
            'Adviser' => 'adviser.dashboard',
            default => 'student.dashboard',
        };
    }

    /** "First Middle Last" with no extra spaces when the middle name is blank. */
    public function getFullNameAttribute(): string
    {
        return Str::squish("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }

    /** Two-letter initials for the avatar circle. */
    public function getInitialsAttribute(): string
    {
        return strtoupper(substr($this->first_name, 0, 1) . substr($this->last_name, 0, 1));
    }
}
