<?php
// File: app/Models/User.php
namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable /*implements MustVerifyEmail*/
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
    'name',
    'email',
    'phone',
    'address',
    'birth_date',
    'nationality',
    'city',
    'neighborhood',
    'house_number',
    'province',
    'gender',
    'password',
    'level',
    'active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
    'password',
    'remember_token',
    'created_at',
    'updated_at',
    'email_verified_at'
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birth_date' => 'date',
            'active' => 'boolean',
        ];
    }

    /**
     * Get partner related to the user (if the user is a partner).
     */
    public function partner(): HasOne
    {
        return $this->hasOne(Partner::class);
    }

    public function technician(): HasOne
    {
        return $this->hasOne(Technician::class);
    }

    /**
     * Check if user is a partner (level 1 or 2).
     */
    public function isPartner(): bool
    {
        return in_array($this->level, ['1', '2']);
    }

    /**
     * Check if user is a regular user (level 3 or 4).
     */
    public function isRegularUser(): bool
    {
        return in_array($this->level, ['3', '4']);
    }

    /**
     * Get level text attribute
     */
    public function getLevelTextAttribute(): string
    {
        return match ($this->level)
        {
            '1' => 'Nível 2',
            '2' => 'Nível 1',
            '3' => 'Nível 3',
            '4' => 'Nível 4',
            default => 'Desconhecido'
        };
    }

    /**
     * Get status text attribute
     */
    public function getStatusTextAttribute(): string
    {
        return $this->active ? 'Ativo' : 'Inativo';
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }


    // Verificar se o usuário tem uma permissão específica
    public function hasPermission($per)
    {

        if ($this->permissions->contains('name', $per))
        {
            return true;
        }

        return false;
    }

    // Atribuir um papel ao usuário
    public function assignPermission($per)
    {
        if (is_string($per))
        {
            $permission = Permission::where('name', $per)->first();
        }

        if ($permission)
        {
            $this->permissions()->syncWithoutDetaching([$permission->id]);
        }
    }

    // Remover uma permissão do usuário
    public function removePermission($per)
    {
        if (is_string($per))
        {
            $permissions = Permission::where('name', $per)
            ->pluck('id')
            ->toArray();
        }

        if ($permissions)
        {
            $this->permissions()->detach($permissions);
        }
    }
}