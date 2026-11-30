<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommunicationProfile extends Model
{
    protected $fillable = [
        'disability_types', 'preferred_methods',
        'needs_interpreter', 'needs_companion', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'disability_types' => 'array',
            'preferred_methods' => 'array',
            'needs_interpreter' => 'boolean',
            'needs_companion' => 'boolean',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}