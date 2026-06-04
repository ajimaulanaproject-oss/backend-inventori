<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        // Sekarang memuat kategori DAN satuan
        $barang = Barang::with(['kategori', 'satuan'])->get();
        
        return response()->json([
            'status' => 'success',
            'data' => $barang
        ], 200);
    }

    public function show($id)
    {
        // Memuat kategori DAN satuan juga saat edit
        $barang = Barang::with(['kategori', 'satuan'])->find($id);

        if (!$barang) {
            return response()->json(['status' => 'error', 'message' => 'Tidak ditemukan'], 404);
        }

        return response()->json(['status' => 'success', 'data' => $barang], 200);
    }

    // INI FUNGSI UNTUK MENYIMPAN BARANG BARU (DARI FORM CREATE)
    public function store(Request $request)
    {
        $barang = Barang::create([
            'nama_barang' => $request->nama_barang,
            'kategori_id' => $request->kategori_id,
            'satuan_id'   => $request->satuan_id, // <-- Sudah pakai satuan_id
            'stok'        => $request->stok
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Barang berhasil ditambahkan',
            'data'    => $barang
        ], 201);
    }

    // INI FUNGSI UNTUK MEMPERBARUI BARANG (DARI FORM EDIT)
    public function update(Request $request, $id)
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return response()->json(['status' => 'error', 'message' => 'Barang tidak ditemukan'], 404);
        }

        $barang->update([
            'nama_barang' => $request->nama_barang,
            'kategori_id' => $request->kategori_id,
            'satuan_id'   => $request->satuan_id, // <-- Sudah pakai satuan_id
            'stok'        => $request->stok
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Barang berhasil diperbarui',
            'data'    => $barang
        ], 200);
    }

    // INI FUNGSI UNTUK MENGHAPUS BARANG
    public function destroy($id)
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return response()->json(['status' => 'error', 'message' => 'Barang tidak ditemukan'], 404);
        }

        $barang->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Barang berhasil dihapus'
        ], 200);
    }
}