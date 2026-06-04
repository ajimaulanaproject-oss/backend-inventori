<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'users';

    // Kolom yang boleh diisi
    protected $fillable = ['name', 'email', 'password', 'api_token'];

    // Sembunyikan password agar tidak ikut bocor saat data dipanggil
    protected $hidden = ['password'];
}