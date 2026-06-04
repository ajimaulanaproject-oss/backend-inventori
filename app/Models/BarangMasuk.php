<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    protected $table = 'barang_masuk';
    
    // Tambahkan supplier_id, harga_satuan, dan total_harga
    protected $fillable = [
        'barang_id', 'supplier_id', 'jumlah', 'harga_satuan', 'total_harga', 'tanggal_masuk', 'keterangan'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    // Tambahkan relasi ke tabel Supplier
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
}