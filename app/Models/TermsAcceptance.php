<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TermsAcceptance extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'terms_version',
    'accepted_at',
    'ip_address',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
    'accepted_at' => 'datetime',
    ];

    /**
     * Get the user that accepted the terms.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}