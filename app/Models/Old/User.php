<?php
// Atualizar o modelo User (app/Models/User.php)
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // Verificar se o usuário tem uma permissão específica
    public function hasPermission($permission)
    {
        foreach ($this->roles as $role) {
            if ($role->permissions->contains('name', $permission)) {
                return true;
            }
        }
        return false;
    }

    // Verificar se o usuário tem um papel específico
    public function hasRole($roleName)
    {
        return $this->roles->contains('name', $roleName);
    }

    // Atribuir um papel ao usuário
    public function assignRole($role)
    {
        if (is_string($role)) {
            $role = Role::where('name', $role)->first();
        }
        
        if ($role) {
            $this->roles()->syncWithoutDetaching([$role->id]);
        }
    }

    // Remover um papel do usuário
    public function removeRole($role)
    {
        if (is_string($role)) {
            $role = Role::where('name', $role)->first();
        }
        
        if ($role) {
            $this->roles()->detach($role->id);
        }
    }

    // Sincronizar papéis do usuário
    public function syncRoles($roles)
    {
        if (is_array($roles)) {
            $roleIds = Role::whereIn('name', $roles)->orWhereIn('id', $roles)->pluck('id')->toArray();
            $this->roles()->sync($roleIds);
        }
    }
}