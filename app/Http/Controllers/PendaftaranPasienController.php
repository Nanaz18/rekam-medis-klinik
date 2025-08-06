<?php
// Run `php artisan make:controller PendaftaranPasienController` to create the controller.

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\PendaftaranPasien;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PendaftaranPasienController extends Controller
{
    public function index()
    {
        // $pendaftaranPasien = PendaftaranPasien::all();
        // return view('resepsionist.dashboard', compact('pendaftaranPasien'));
    }
    public function dashboard()
    {
        $latestId = PendaftaranPasien::latest('id_pasien')->first();
        $nextId = $latestId ? 'PS' . str_pad((int) substr($latestId->id_pasien, 2) + 1, 3, '0', STR_PAD_LEFT) : 'PS001';

        $profiles = Profile::whereHas('user', function ($query) {
            $query->where('role', 'dokter');
        })->get();

        $user = User::all();
        $mix = PendaftaranPasien::with(['antrian', 'profile'])
            ->whereHas('antrian', function ($query) {
                $query->whereDate('tanggal_antrian', now()->toDateString());
            })
            ->get()
            ->map(function ($item) {
                return [
                    'id_antrian' => $item->antrian->id_antrian ?? 'N/A',
                    'nomer_antrian' => $item->antrian->nomer_antrian ?? 'N/A',
                    'nama_pasien' => $item->nama_pasien ?? 'N/A',
                    'nama' => $item->profile->nama ?? 'N/A',
                    'status_antrian' => $item->antrian->status_antrian ?? 'N/A',
                ];
            });


        $pasienBulanIni = PendaftaranPasien::whereHas('antrian', function ($query) {
            $query->whereMonth('tanggal_antrian', now()->month)
                ->whereYear('tanggal_antrian', now()->year);
        })->count();

        $pasienHariIni = PendaftaranPasien::whereHas('antrian', function ($query) {
            $query->whereDate('tanggal_antrian', now()->toDateString());
        })->count();

        $allcount = PendaftaranPasien::count();
        $mix = collect($mix)->sortBy('nomer_antrian')->values();

        return view('resepsionist.dashboard', compact('nextId', 'profiles', 'user', 'mix', 'pasienBulanIni', 'pasienHariIni', 'allcount'));
    }
    public function datapasienTerdaftar()
    {
        $pasienBulanIni = PendaftaranPasien::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $pasienHariIni = PendaftaranPasien::whereDate('created_at', now()->toDateString())
            ->count();

        $datapasienTerdaftar = PendaftaranPasien::paginate(20);

        $allcount = PendaftaranPasien::count();

        $data = PendaftaranPasien::orderBy('id_pasien')->get();
        $data2 = PendaftaranPasien::all();

        return view('resepsionist.datapasienTerdaftar', compact('datapasienTerdaftar', 'pasienBulanIni', 'pasienHariIni', 'allcount', 'data', 'data2'));
    }


    public function store(Request $request)
    {
        $tanggalSekarang = Carbon::now()->toDateString(); 
    
        $lastAntrian = Antrian::whereDate('tanggal_antrian', $tanggalSekarang)
            ->orderBy('nomer_antrian', 'desc')
            ->first();
    
        if ($lastAntrian) {
            $lastNumber = (int) substr($lastAntrian->nomer_antrian, 1);
            $nomerAntrian = 'A' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $nomerAntrian = 'A001';
        }
    
        $antrian = Antrian::create([
            'nomer_antrian' => $nomerAntrian,
            'status_antrian' => 'menunggu',
            'tanggal_antrian' => $tanggalSekarang,
        ]);
    
        PendaftaranPasien::create([
            'id_pasien'       => $request->id_pasien,
            'nama_pasien'     => $request->nama_pasien,
            'tanggal_lahir'   => $request->tanggal_lahir,
            'jenis_kelamin'   => $request->jenis_kelamin,
            'pekerjaan'       => $request->pekerjaan,
            'no_telp'         => $request->no_telp,
            'alamat'          => $request->alamat,
            'id_profile'      => $request->id_profile,
            'id_antrian'      => $antrian->id_antrian,
        ]);
    
        return redirect()->route('resepsionist.dashboard')->with('success', 'Pendaftaran pasien berhasil!');
    }
    



    public function edit($id_pasien)
    {
        $pasien = PendaftaranPasien::where('id_pasien', $id_pasien)->firstOrFail();
        return view('resepsionist.editpasien', compact('pasien'));
    }



    public function update(Request $request, $id_pasien)
    {
        try {
            DB::beginTransaction(); 

            $tanggalSekarang = Carbon::now()->toDateString(); 

            $lastAntrian = Antrian::whereDate('tanggal_antrian', $tanggalSekarang)
                ->orderBy('nomer_antrian', 'desc')
                ->value('nomer_antrian');

            if ($lastAntrian) {
                $lastNumber = (int) substr($lastAntrian, 1);
                $nomerAntrian = 'A' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
            } else {
                $nomerAntrian = 'A001';
            }

            $validatedData = $request->validate([
                'nama' => 'required|string|max:255',
                'alamat' => 'required|string|max:255',
                'tanggal_lahir' => 'required|date',
                'jenis_kelamin' => 'required|string',
                'pekerjaan' => 'required|string',
                'no_telp' => 'required|string|max:15',
                'created_at' => now(),
            ]);

            $pasien = PendaftaranPasien::where('id_pasien', $id_pasien)->firstOrFail();

            $pasien->update($validatedData);

            $antrian = Antrian::where('id_antrian', $pasien->id_antrian)->first();

            if ($antrian) {
                $antrian->update([
                    'nomer_antrian' => $nomerAntrian,
                    'status_antrian' => 'menunggu',
                    'tanggal_antrian' => $tanggalSekarang,
                    'created_at' => now(),
                ]);
            } else {
                Antrian::create([
                    'id_antrian' => $pasien->id_antrian,
                    'nomer_antrian' => $nomerAntrian,
                    'status_antrian' => 'menunggu',
                    'tanggal_antrian' => $tanggalSekarang,
                    'created_at' => now(),
                ]);
            }

            DB::commit(); 

            return redirect()->route('datapasien-terdaftar')->with('success', 'Data pasien dan antrian berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack(); 

            return redirect()->route('datapasien-terdaftar')->with('error', 'Gagal memperbarui data pasien. Error: ' . $e->getMessage());
        }
    }



    public function destroy($id_pasien)
    {
        $pasien = PendaftaranPasien::where('id_pasien', $id_pasien)->firstOrFail();
        $pasien->delete();

        return redirect()->route('datapasien-terdaftar')->with('success', 'Data pasien berhasil dihapus.');



    }





}
