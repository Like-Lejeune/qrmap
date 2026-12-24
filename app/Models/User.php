<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'locale',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'activation_code',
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
            'activation_required'   => 'boolean',
            'activation_expires_at' => 'datetime',
            'activation_sent_at'    => 'datetime',
            'password' => 'hashed',
        ];
    }

    /** Nouveau compte dont l'adresse e-mail n'est pas encore confirmée par code. */
    public function needsActivation(): bool
    {
        return $this->activation_required && $this->email_verified_at === null;
    }

    public const ROLE_USER = 'user';
    public const ROLE_SUPER_ADMIN = 'super_admin';
    public const ROLE_SALES = 'commercial';

    /** Super administrateur QRMap (le rôle n'est jamais modifiable par formulaire). */
    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    /** Accès aux demandes reçues : super administrateurs et commerciaux QRMap. */
    public function canSeeLeads(): bool
    {
        return in_array($this->role, [self::ROLE_SUPER_ADMIN, self::ROLE_SALES], true);
    }
}
