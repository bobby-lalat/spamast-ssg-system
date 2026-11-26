<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Institute extends Model
{
    protected $fillable = ['code', 'name'];

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }

    /** Students reached through the institute's programs. */
    public function students(): HasManyThrough
    {
        return $this->hasManyThrough(Student::class, Program::class);
    }
}
