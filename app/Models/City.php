<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    use HasFactory;

    /**
     * Os atributos que são atribuíveis em massa.
     *
     * @var array<int, string>
     */
    protected $fillable = [
    'name',
    'state',
    'country',
    'code',
    ];

    /**
     * Get the partners for the city.
     */
    public function partners(): HasMany
    {
        return $this->hasMany(Partner::class);
    }

    /**
     * Get the city full name (City, State)
     */
    public function getFullNameAttribute(): string
    {
        return $this->name . ', ' . $this->state;
    }
}