<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'bio',
        'skills',
        'location',
        'phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Helpers
    public function isAdmin(): bool    { return $this->role === 'admin'; }
    public function isClient(): bool   { return $this->role === 'client'; }
    public function isFreelancer(): bool { return $this->role === 'freelancer'; }

    // Add inside the User class
    public function jobsPosted()
    {
        return $this->hasMany(Job::class, 'client_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'freelancer_id');
    }

    public function portfolios()
    {
        return $this->hasMany(Portfolio::class);
    }

}