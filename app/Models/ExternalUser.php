<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class ExternalUser extends Model
{
    // protected $fillable = ['username', 'password', 'external_id', 'token'];
    // protected $hidden = ['token'];

    use HasFactory;

    protected $connection = 'external_pgsql'; // 🔥 Pakai koneksi PostgreSQL
    protected $table = 'users'; // Sesuaikan dengan nama tabel

    protected $fillable = ['id', 'name', 'email']; // Sesuaikan field
}
