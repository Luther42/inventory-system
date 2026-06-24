<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'id';
    protected $fillable = [
        'name', 'email', 'password', 'role_id',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }

    public function stockTransactions()
    {
        return $this->hasMany(StockTransaction::class, 'user_id', 'id');
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class, 'user_id', 'id');
    }

    public function isAdmin(): bool
    {
        return $this->role->name === 'Admin';
    }

    public function isManager(): bool
    {
        return $this->role->name === 'Manager';
    }

    public function isStaff(): bool
    {
        return $this->role->name === 'Staff';
    }

    public function hasRole(string $role): bool
    {
        return $this->role->name === $role;
    }
}