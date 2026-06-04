<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    // Fungsi untuk menampilkan riwayat barang masuk (digunakan di menu Keuangan)
    public function index()
    {
        $transaksi = BarangMasuk::with(['barang', 'supplier'])->orderBy('tanggal_masuk', 'desc')->get();
        
        return response()->json([
            'status' => 'success',
            'data' => $transaksi
        ], 200);
    }

    // Fungsi untuk menyimpan transaksi baru dan menambah stok
    public function store(Request $request)
    {
        // 1. Simpan data ke tabel barang_masuk beserta data keuangan & supplier
        $barangMasuk = BarangMasuk::create([
            'barang_id'     => $request->barang_id,
            'supplier_id'   => $request->supplier_id,
            'jumlah'        => $request->jumlah,
            'harga_satuan'  => $request->harga_satuan,
            'total_harga'   => $request->total_harga,
            'tanggal_masuk' => $request->tanggal_masuk,
            'keterangan'    => $request->keterangan
        ]);

        // 2. Cari barang yang dipilih, lalu tambahkan stoknya secara otomatis
        $barang = Barang::find($request->barang_id);
        if ($barang) {
            $barang->stok = $barang->stok + $request->jumlah;
            $barang->save();
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Barang masuk berhasil dicatat dan stok bertambah',
            'data'    => $barangMasuk
        ], 201);
    }
}