<?php

namespace App\Http\Controllers;

use App\Models\DataObat; // Pastikan Model DataObat sudah benar
use Illuminate\Http\Request;

class ObatController extends Controller
{
    /**
     * Menyediakan semua data obat dalam format JSON.
     */
    public function getObatJson()
    {
        // Ambil semua data obat, diurutkan berdasarkan nama
        $obat = DataObat::orderBy('nama_obat', 'asc')->get();

        // Kembalikan sebagai respons JSON
        return response()->json($obat);
    }

    // ... metode lainnya untuk CRUD (tambah, edit, hapus) tetap di sini
}