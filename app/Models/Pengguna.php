<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'pengguna';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'peran',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'pengguna_id');
    }

    public function isAdmin(): bool
    {
        return $this->peran === 'admin';
    }

    public function isKasir(): bool
    {
        return $this->peran === 'kasir';
    }

    public function isAktif(): bool
    {
        return $this->status === 'aktif';
    }
}
