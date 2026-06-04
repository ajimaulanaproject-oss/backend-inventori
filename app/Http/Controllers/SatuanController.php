<?php

namespace App\Http\Controllers;

use App\Models\Satuan;
use Illuminate\Http\Request;

class SatuanController extends Controller
{
    public function index()
    {
        $satuan = Satuan::all();
        return response()->json(['status' => 'success', 'data' => $satuan], 200);
    }

    public function store(Request $request)
    {
        $satuan = Satuan::create(['nama_satuan' => $request->nama_satuan]);
        return response()->json(['status' => 'success', 'message' => 'Satuan berhasil ditambahkan', 'data' => $satuan], 201);
    }
}