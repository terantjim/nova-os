<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users'; // ชื่อตารางใน Database

    protected $fillable = [
        'full_name',        // ตรงกับ SQL
        'email',
        'password_hash',    // ตรงกับ SQL
        'oauth_provider',
        'oauth_uid',
        'picture',
        'role',
        'status',
        'last_login',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    // บอก Laravel ว่ารหัสผ่านเก็บในคอลัมน์ 'password_hash'
    public function getAuthPassword()
    {
        return $this->password_hash;
    }
}