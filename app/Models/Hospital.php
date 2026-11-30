<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hospital extends Model
{
    protected $fillable = ['name', 'address', 'city', 'latitude', 'longitude', 'phone'];

    public function staff(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    public function facilities(): HasMany
    {
        return $this->hasMany(HospitalFacility::class);
    }
}