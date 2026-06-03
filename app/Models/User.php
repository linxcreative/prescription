<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class User extends Authenticatable
{
    use HasFactory, SoftDeletes, Auditable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'user_type',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'user_type' => 'string',
    ];

    public function isAdmin(): bool
    {
        return $this->user_type === 'admin';
    }

    public function isDoctor(): bool
    {
        return $this->user_type === 'doctor';
    }

    public function isReceptionist(): bool
    {
        return $this->user_type === 'receptionist';
    }

    public function isAccountant(): bool
    {
        return $this->user_type === 'accountant';
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'created_by');
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class, 'created_by');
    }

    public function journals()
    {
        return $this->hasMany(Journal::class, 'created_by');
    }
}
