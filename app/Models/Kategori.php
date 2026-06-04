<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
  // Memberitahu Lumen nama tabel yang digunakan
  protected $table = 'kategori';

  // Mengizinkan semua kolom untuk diisi data
  protected $guarded = [];
}