<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use Illuminate\Http\Request;

class BarangKeluarController extends Controller
{
    public function store(Request $request)
    {
        $barang = Barang::find($request->barang_id);

        // Validasi Cerdas: Cek apakah stok cukup sebelum dikurangi
        if ($barang->stok < $request->jumlah) {
            return response()->json([
                'status' => 'error', 
                'message' => 'Gagal! Stok barang tidak mencukupi.'
            ], 400); // 400 artinya Bad Request
        }

        // 1. Simpan catatan barang keluar
        $transaksi = BarangKeluar::create($request->all());

        // 2. Otomatis KURANGI stoknya
        $barang->stok = $barang->stok - $request->jumlah;
        $barang->save();

        return response()->json([
            'status' => 'success', 
            'message' => 'Barang keluar dicatat dan stok berkurang!',
            'data' => $transaksi
        ]);
    }
}