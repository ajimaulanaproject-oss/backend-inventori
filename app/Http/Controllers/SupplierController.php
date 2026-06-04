<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $supplier = Supplier::all();
        return response()->json(['status' => 'success', 'data' => $supplier], 200);
    }

    public function store(Request $request)
    {
        $supplier = Supplier::create([
            'nama_supplier' => $request->nama_supplier,
            'kontak' => $request->kontak,
            'alamat' => $request->alamat
        ]);
        return response()->json(['status' => 'success', 'message' => 'Supplier berhasil ditambahkan', 'data' => $supplier], 201);
    }
}