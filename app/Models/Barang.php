<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    
    // Hapus 'satuan', ganti dengan 'satuan_id'
    protected $fillable = [
        'nama_barang', 'kategori_id', 'satuan_id', 'stok'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    // Tambahkan relasi baru ke tabel Satuan
    public function satuan()
    {
        return $this->belongsTo(Satuan::class, 'satuan_id');
    }
}