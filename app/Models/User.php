<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nip',
        'jabatan'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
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
        ];
    }

    /**
     * Scope untuk filter berdasarkan role
     */
    public function scopeBendahara($query)
    {
        return $query->where('role', 'bendahara');
    }

    public function scopePegawai($query)
    {
        return $query->where('role', 'pegawai');
    }

    public function scopeSekretariat($query)
    {
        return $query->where('role', 'sekretariat');
    }

    /**
     * Cek jika user adalah bendahara
     */
    public function isBendahara()
    {
        return $this->role === 'bendahara';
    }

    /**
     * Cek jika user adalah sekretariat
     */
    public function isSekretariat()
    {
        return $this->role === 'sekretariat';
    }

    /**
     * Cek jika user adalah pegawai
     */
    public function isPegawai()
    {
        return $this->role === 'pegawai';
    }
}