<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'branch_id', 'job_title'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public const ROLES = ['admin', 'accountant', 'viewer'];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function canWrite(): bool
    {
        return in_array($this->role, ['admin', 'accountant'], true);
    }

    public function roleLabel(): string
    {
        $labels = [
            'ar' => ['admin' => 'مدير النظام', 'accountant' => 'محاسب', 'viewer' => 'مشاهد'],
            'en' => ['admin' => 'Administrator', 'accountant' => 'Accountant', 'viewer' => 'Viewer'],
        ];

        return $labels[app()->getLocale()][$this->role] ?? $this->role;
    }
}
