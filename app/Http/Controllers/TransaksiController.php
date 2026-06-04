<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;

class TransaksiController extends Controller
{
    public function index()
    {
        // Memuat riwayat barang masuk lengkap dengan nama barang dan supplier
        $transaksi = BarangMasuk::with(['barang', 'supplier'])->orderBy('created_at', 'desc')->get();
        
        return response()->json([
            'status' => 'success',
            'data' => $transaksi
        ], 200);
    }

    // ... (fungsi barangMasuk / store yang sebelumnya tetap ada di bawahnya)
}