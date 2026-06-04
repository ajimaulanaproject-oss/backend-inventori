<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori; // WAJIB ADA: Memanggil Model Kategori

class KategoriController extends Controller
{
    // 1. Menampilkan semua kategori
    public function index()
    {
        $kategori = Kategori::all();
        return response()->json(['data' => $kategori], 200);
    }

    // 2. MENYIMPAN DATA BARU (Ini yang menyelesaikan Error 500)
    public function store(Request $request)
    {
        try {
            // Proses simpan data ke tabel kategori
            $kategori = Kategori::create([
                'nama_kategori' => $request->nama_kategori,
                'deskripsi' => $request->deskripsi
            ]);

            // Beri jawaban sukses ke Frontend
            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil ditambahkan',
                'data' => $kategori
            ], 201);
            
        } catch (\Exception $e) {
            // Kalau database menolak, tangkap pesan errornya!
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    // Fungsi untuk menampilkan satu data spesifik berdasarkan ID
    public function show($id)
    {
        // Mencari data kategori berdasarkan ID yang dikirim
        $kategori = Kategori::find($id);
        // Jika data kategori tidak ditemukan di database
        if (!$kategori) {
            // Kembalikan response JSON error dengan status 404 (Not Found)
            return response()->json(['success' => false, 'message' => 'Kategori tidak ditemukan'], 404);
        }
        // Jika berhasil ditemukan, kembalikan data dalam format JSON
        return response()->json(['success' => true, 'data' => $kategori], 200);
    }

    // Fungsi untuk memproses perubahan data
    public function update(Request $request, $id)
    {
        // Mencari data kategori yang akan diubah berdasarkan ID
        $kategori = Kategori::find($id);
        // Jika data kategori tidak ditemukan
        if (!$kategori) {
            // Berikan response error 404
            return response()->json(['success' => false, 'message' => 'Kategori tidak ditemukan'], 404);
        }

        // Melakukan update data kategori dengan data baru dari request form
        $kategori->update([
            // Mengubah nama kategori sesuai inputan form
            'nama_kategori' => $request->nama_kategori,
            // Mengubah deskripsi sesuai inputan form
            'deskripsi' => $request->deskripsi
        ]);

        // Mengembalikan response sukses dan data yang sudah diupdate
        return response()->json(['success' => true, 'message' => 'Kategori berhasil diubah', 'data' => $kategori], 200);
    }

    // Fungsi untuk menghapus data
    public function destroy($id)
    {
        // Mencari data kategori yang akan dihapus berdasarkan ID
        $kategori = Kategori::find($id);
        // Jika data tidak ditemukan
        if (!$kategori) {
            // Berikan response error 404
            return response()->json(['success' => false, 'message' => 'Kategori tidak ditemukan'], 404);
        }

        // Menghapus data kategori dari database
        $kategori->delete();
        // Mengembalikan response sukses setelah berhasil dihapus
        return response()->json(['success' => true, 'message' => 'Kategori berhasil dihapus'], 200);
    }
    // ... (Fungsi show, update, destroy biarkan saja jika sudah ada) ...
}