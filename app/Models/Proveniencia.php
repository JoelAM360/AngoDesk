<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proveniencia extends Model
{
    use HasFactory;

    protected $table = 'proveniencia';

    protected $fillable = [
        'nome',
        'descricao',
    ];

    public function partners()
    {
        return $this->hasMany(Partner::class, 'proveniencia_id');
    }
}
