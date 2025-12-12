<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\CustomResetPasswordNotification;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // Ajout du rôle
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Notification mot de passe
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new CustomResetPasswordNotification($token));
    }

    // Relation OneToMany avec Commentaire
    public function commentaires(): HasMany
    {
        return $this->hasMany(Commentaire::class);
    }

    // 🔹 Vérifie le rôle de l'utilisateur
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    // 🔹 Vérifie si l'utilisateur a l'un des rôles passés en tableau
    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->role, $roles);
    }
}
