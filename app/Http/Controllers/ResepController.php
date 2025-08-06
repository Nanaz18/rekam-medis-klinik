<?php

namespace App\Http\Controllers;

use App\Models\Resep;
use App\Models\DataObat;
use Illuminate\Http\Request;

class ResepController extends Controller
{
    public function index()
    {
        $resep = Resep::with('buatObat')->get();
        return view('resep.index', compact('resep'));
    }

    public function store(Request $request)
    {

        if ($request->has('submitsimpanresep')) {
            $id_rekam_medis = session('id_rekam_medis');

            $validatedResep = $request->validate([
                'biayaDokter' => 'nullable|numeric',
                'alergiObat' => 'required|string',
                'obatAlergiInput' => 'nullable|string',
            ]);

            $obatData = [];
            $obat = $request->input('obat', []);
            $jumlah = $request->input('jumlah', []);
            $signa = $request->input('signa', []);

            for ($i = 0; $i < count($obat); $i++) {
                $obatData[] = [
                    'nama_obat' => $obat[$i],
                    'jumlah' => $jumlah[$i],
                    'signa' => $signa[$i],
                ];
            }

            $resep = Resep::create([
                'biaya_dokter' => $validatedResep['biayaDokter'],
                'alergi_obat' => $validatedResep['alergiObat'],
                'id_rekam_medis' => $id_rekam_medis,
                'tanggal_resep' => now(),
                'status_resep' => 'belum_dilayani',
                'obat_data' => json_encode($obatData),  // Menyimpan data obat dalam JSON
            ]);

            foreach ($obatData as $item) {
                $obatRecord = DataObat::where('nama_obat', $item['nama_obat'])->first();
                if ($obatRecord) {
                    // Mengurangi stok obat
                    $obatRecord->stok -= $item['jumlah'];
                    $obatRecord->save();
                }
            }

            return redirect()->back()->with('success', 'Resep saved and stock updated.');

        }


    }

}
