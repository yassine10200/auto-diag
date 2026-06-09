<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Repair estimation produced by the AI diagnostic agent.
 */
class RepairEstimation extends Model
{
    protected $fillable = [
        'diagnostic_id',
        'possible_causes',
        'difficulty',
        'price_min',
        'price_max',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'price_min' => 'decimal:2',
            'price_max' => 'decimal:2',
        ];
    }

    public function diagnostic(): BelongsTo
    {
        return $this->belongsTo(Diagnostic::class);
    }

    public function difficultyLabel(): string
    {
        return match ($this->difficulty) {
            'easy' => 'Easy',
            'medium' => 'Medium',
            'hard' => 'Hard',
            default => ucfirst($this->difficulty),
        };
    }
}
