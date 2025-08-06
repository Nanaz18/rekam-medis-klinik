<?php

namespace App\Http\Controllers;
use App\Models\Antrian;
use App\Models\DataObat;
use Illuminate\Http\Request;
use Carbon\Carbon;
class AntrianController extends Controller
{
    public function index()
    {
        $antrians = Antrian::all();
        return view('antrian.index', compact('antrians'));
    }


    public function periksa($id_antrian)
    {
        $antrian = Antrian::with('pendaftaranPasien')
            ->where('id_antrian', $id_antrian)
            ->firstOrFail();

        if ($antrian->pendaftaranPasien) {
            $pendaftaranPasien = $antrian->pendaftaranPasien;
            $antrian->update(['status_antrian' => 'masuk']);
            $dataobat = DataObat::all();
            $tanggalLahir = Carbon::parse($pendaftaranPasien->tanggal_lahir);
            $umur = $tanggalLahir->age;  
            return view('dokter.RekamMedis', compact('antrian', 'pendaftaranPasien', 'umur' ,'dataobat'));
        }

        return redirect()->route('dokter.RekamMedis')
            ->with('error', 'Data pasien tidak ditemukan untuk antrian ini.');
    }


    public function periksaulang($id_antrian)
    {
        $antrian = Antrian::with('PendaftaranPasien')
            ->where('id_antrian', $id_antrian)
            ->firstOrFail();

        if ($antrian->pendaftaranPasien) {
            $pendaftaranPasien = $antrian->pendaftaranPasien;
            $antrian->update(['status_antrian' => 'masuk']);
            $dataobat = DataObat::all();
            $tanggalLahir = Carbon::parse($pendaftaranPasien->tanggal_lahir);
            $umur = $tanggalLahir->age;  
            return view('dokter.RekamMedis', compact('antrian', 'pendaftaranPasien', 'umur' ,'dataobat'));

        }

        return redirect()->route('dokter.RekamMedis')
            ->with('error', 'Data pasien tidak ditemukan untuk antrian ini.');
    }



    public function create()
    {
        return view('antrian.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomer_antrian' => 'required|string',
            'status_antrian' => 'required|in:menunggu,masuk,selesai',
            'tanggal_antrian' => 'required|date',
        ]);

        Antrian::create([
            'nomer_antrian' => $request->nomer_antrian,
            'status_antrian' => $request->status_antrian,
            'tanggal_antrian' => $request->tanggal_antrian,
        ]);

        return redirect()->route('antrian.index')->with('success', 'Antrian berhasil dibuat!');
    }
}
