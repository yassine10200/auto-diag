<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * User role (admin, expert, client).
 */
class Role extends Model
{
    protected $fillable = ['name', 'slug', 'description'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function isAdmin(): bool
    {
        return $this->slug === 'admin';
    }

    public function isExpert(): bool
    {
        return $this->slug === 'expert';
    }

    public function isClient(): bool
    {
        return $this->slug === 'client';
    }
}
