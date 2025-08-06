<?php

namespace App\Http\Controllers;

use App\Models\DataObat;
use Illuminate\Http\Request;

class DataObatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataObat = DataObat::all();
        return view('data-obat.index', compact('dataObat'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('data-obat.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kandungan' => 'nullable|string',
            'kategori' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
        ]);

        DataObat::create($request->all());

        return redirect()->route('data-obat.index')->with('success', 'Data obat berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $dataObat = DataObat::findOrFail($id);
        return view('data-obat.edit', compact('dataObat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kandungan' => 'nullable|string',
            'kategori' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
        ]);

        $dataObat = DataObat::findOrFail($id);
        $dataObat->update($request->all());

        return redirect()->route('data-obat.index')->with('success', 'Data obat berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $dataObat = DataObat::findOrFail($id);
        $dataObat->delete();

        return redirect()->route('data-obat.index')->with('success', 'Data obat berhasil dihapus.');
    }
}
