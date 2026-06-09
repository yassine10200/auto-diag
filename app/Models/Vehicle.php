<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Client vehicle record.
 */
class Vehicle extends Model
{
    protected $fillable = ['user_id', 'brand', 'model', 'year', 'license_plate'];

    protected function casts(): array
    {
        return ['year' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function diagnostics(): HasMany
    {
        return $this->hasMany(Diagnostic::class);
    }

    public function displayName(): string
    {
        return "{$this->brand} {$this->model} ({$this->year})";
    }
}
