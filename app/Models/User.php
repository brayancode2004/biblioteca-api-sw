<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // 👇 apuntar a tu tabla real
    protected $table = 'usuarios';
    protected $primaryKey = 'usuario_id';
    public $timestamps = true;

    // columnas reales de tu tabla
    protected $fillable = [
        'nombre', 'apellido', 'email', 'password', 'tipo',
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
}
