<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Upload; // Relasi Uploads

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     * WAJIB ditambahkan untuk Mass Assignment
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // <-- BARIS INI PENTING UNTUK MENGHILANGKAN MassAssignmentException
    ];

    /**
     * The attributes that should be hidden for serialization.
     * Jika Anda menggunakan Breeze, properti ini biasanya ada.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     * * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
    // --- FUNGSI BARU UNTUK MODUL 8 ---
    
    public function uploads() 
    {
        return $this->hasMany(Upload::class);
    }
    
    public function isAdmin() 
    {
        return $this->role === 'admin';
    }
}