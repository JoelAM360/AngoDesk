<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seller extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
    ];

    public function partner() {
        return $this->hasOne(Partner::class, 'seller_id');
    }

    public function partners() {
        return $this->hasMany(Partner::class, 'seller_id');
    }
}
