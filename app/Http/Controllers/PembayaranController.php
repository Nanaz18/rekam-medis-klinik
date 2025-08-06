<?php

// app/Http/Controllers/PembayaranController.php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\PendaftaranPasien;
use App\Models\RekamMedis;
use App\Models\DataObat;
use App\Models\Antrian;
use App\Models\Kategori;


use App\Models\Resep;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PembayaranController extends Controller
{


    public function pembayaran($id_rekam_medis, $id_resep, $id_antrian, $nama_dokter)
    {
        session()->put('id_rekam_medis', $id_rekam_medis);
        session()->put('id_resep', $id_resep);
        session()->put('id_antrian', $id_antrian);
        $ambilidresep = $id_resep;
        $rekamMedis = RekamMedis::find($id_rekam_medis);
        $resep = Resep::find($id_resep);
        $namaPasien = $rekamMedis->pasien->nama_pasien ?? 'Nama pasien tidak ditemukan';
        $obats = json_decode($resep->obat_data);

        $totalJumlahObat = 0;
        foreach ($obats as $obat) {
            $totalJumlahObat += (int) $obat->jumlah;
        }

        $ambildatanamaobat = [];
        foreach ($obats as $obat) {
            $ambildatanamaobat[] = $obat->nama_obat;
        }

        $filterdataobat = DataObat::whereIn('nama_obat', $ambildatanamaobat)->get();

        $biayaDokter = $resep->biaya_dokter;
        $biayatindakan = $rekamMedis->biaya_tindakan;

        $totalBiayaObat = 0;

        foreach ($obats as $obat) {
            $dataObat = DataObat::where('nama_obat', $obat->nama_obat)->first();

            if ($dataObat) {
                $jumlah = (int) $obat->jumlah;
                $totalBiayaObat += $dataObat->harga * $jumlah;
            }
        }

        // $totalKeseluruhan = $totalBiayaObat + $biayaDokter + $biayatindakan;
        // $totalKeseluruhan2 = $totalBiayaObat + $biayaDokter + $biayatindakan;


        $totalKeseluruhan = $biayaDokter + $biayatindakan;
        $totalKeseluruhan2 = $biayaDokter + $biayatindakan;
        $jumlahObatPerNama = [];
        foreach ($obats as $obat) {
            $jumlahObatPerNama[$obat->nama_obat] = (int) $obat->jumlah;
        }
        $Namadokter = $nama_dokter;
        return view('apoteker.pembayaran', compact('rekamMedis', 'namaPasien', 'resep', 'totalJumlahObat', 'totalBiayaObat', 'totalKeseluruhan', 'totalKeseluruhan2', 'filterdataobat', 'ambilidresep', 'jumlahObatPerNama', 'Namadokter'));
    }

    public function dashboard()
    {
        try {
            // Query utama yang efisien dan aman
            $resepHariIni = Resep::with([
                'rekamMedis.pendaftaranPasien.antrian',
                'rekamMedis.pendaftaranPasien.profile'
            ])
                // Filter di level database: Hanya ambil resep yang relasinya lengkap
                ->whereHas('rekamMedis.pendaftaranPasien.antrian')
                // Filter resep yang dibuat hari ini
                ->whereDate('tanggal_resep', Carbon::today())
                ->orderBy('id_resep', 'desc')
                ->get();

            // Mengelompokkan resep berdasarkan id_antrian. Ini aman dilakukan sekarang.
            $mix = $resepHariIni->groupBy(function ($item) {
                return $item->rekamMedis->pendaftaranPasien->antrian->id_antrian;
            })
                ->map(function ($group) {
                    // Dari setiap grup, ambil resep yang paling baru (ID terbesar)
                    $latestItem = $group->first(); // Sudah diurutkan, jadi cukup ambil yang pertama
    
                    // Menggunakan null-safe operator (?->) untuk keamanan ekstra
                    $rekamMedis = $latestItem->rekamMedis;
                    $pendaftaranPasien = $rekamMedis?->pendaftaranPasien;
                    $antrian = $pendaftaranPasien?->antrian;
                    $profile = $pendaftaranPasien?->profile;

                    // Membuat format array yang diinginkan
                    return [
                        'id_resep' => $latestItem->id_resep,
                        'tanggal_resep' => $latestItem->tanggal_resep,
                        'status_resep' => $latestItem->status_resep,
                        'tanggal_periksa' => $rekamMedis?->tanggal_periksa,
                        'id_rekam_medis' => $rekamMedis?->id_rekam_medis,
                        'id_pasien' => $pendaftaranPasien?->id_pasien,
                        'nama_pasien' => $pendaftaranPasien?->nama_pasien ?? 'N/A',
                        'biaya_dokter' => $latestItem->biaya_dokter,
                        'alergi_obat' => $latestItem->alergi_obat,
                        'obat_data' => $latestItem->obat_data,
                        'tanggal_antrian' => $antrian?->tanggal_antrian,
                        'id_antrian' => $antrian?->id_antrian,
                        'nomer_antrian' => $antrian?->nomer_antrian ?? 'N/A',
                        'nama' => $profile?->nama ?? 'N/A',
                    ];
                })
                ->values(); // Mereset key array agar menjadi 0, 1, 2, ...

            // Memisahkan koleksi berdasarkan status resep
            $belumTerlayani = $mix->where('status_resep', 'belum_dilayani');
            $terlayani = $mix->where('status_resep', 'dilayani');

            return view('apoteker.dashboard', compact('belumTerlayani', 'terlayani', 'mix'));

        } catch (\Exception $e) {
            // Menangani jika ada error tak terduga
            Log::error('Error in Apoteker Dashboard: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memuat data dashboard.');
        }
    }

    public function store(Request $request)
    {
        $id_resep = session()->get('id_resep');
        $id_antrian = session()->get('id_antrian');

        $ambilidresep = $request->input('ambilidresep');
        $jumlahBayar = $request->input('jumlahBayar');
        $totalPembayaran = $this->removeCurrencyFormat($request->input('totalPembayaran'));
        $uangKembalian = $request->input('uangKembalian');

        $antrian = Antrian::find($id_antrian);
        if ($antrian) {
            $antrian->update(['status_antrian' => 'selesai']);
        } else {
            Log::error('Data antrian tidak ditemukan untuk id_antrian: ' . $id_antrian);
            return redirect()->back()->with('error', 'Data antrian tidak ditemukan.');
        }

        $resep = Resep::find($id_resep);
        if (!$resep) {
            Log::error('Data resep tidak ditemukan untuk id_resep: ' . $id_resep);
            return redirect()->back()->with('error', 'Data resep tidak ditemukan.');
        }

        if ($resep->status_resep == 'dilayani') {
            return redirect()->back()->with('error', 'Resep sudah dilayani, tidak dapat menyimpan pembayaran lagi.');
        }

        $resep->update(['status_resep' => 'dilayani']);

        Pembayaran::create([
            'total_pembayaran' => $totalPembayaran,
            'uang_kembalian' => $uangKembalian,
            'jumlah_bayar' => $jumlahBayar,
            'id_resep' => $ambilidresep
        ]);

        $obats = json_decode($resep->obat_data, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error('Format JSON pada obat_data tidak valid.');
            return redirect()->back()->withErrors(['obat_data' => 'Format JSON pada obat_data tidak valid.']);
        }

        foreach ($obats as $item) {
            Log::info('Processing obat: ' . $item['nama_obat']);
            $obatRecord = DataObat::where('nama_obat', $item['nama_obat'])->first();
            if ($obatRecord) {
                $jumlah = (int) $item['jumlah'];
                if ($obatRecord->stock >= $jumlah) {
                    $obatRecord->stock -= $jumlah;
                    $obatRecord->save();
                    Log::info('Updated stock for obat: ' . $item['nama_obat']);
                } else {
                    Log::warning('Insufficient stock for obat: ' . $item['nama_obat']);
                    return view('dokter.RekamMedis', compact('antrian'));
                }
            } else {
                Log::warning('Obat not found: ' . $item['nama_obat']);
                return view('dokter.RekamMedis', compact('antrian'));
            }
        }

        session()->flash('success', 'Data Rekam Medis and Resep have been successfully created and stock updated.');
        return redirect()->route('apoteker.dashboard')->with('success', 'Pembayaran has been saved successfully.');
    }


    private function removeCurrencyFormat($value)
    {
        $value = str_replace(['Rp.', ',', ' '], '', $value);
        return floatval($value);
    }


    public function show($id)
    {
        $pembayaran = Pembayaran::with('resep')->findOrFail($id);

        return response()->json([
            'data' => $pembayaran,
        ]);
    }




    public function dataObat()
    {
        $dataObat = DataObat::with('kategori')->paginate(10); // 10 data per halaman

        $totalObat = DataObat::count();

        return view('apoteker.dataObat', compact('dataObat', 'totalObat'));
    }

    public function kategoriObat()
    {

        $datakategori = Kategori::paginate(10);
        $Kategoricount = Kategori::count();
        return view('apoteker.categori', compact('datakategori', 'Kategoricount'));
    }

    public function simpankategori(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect()->route('kategori.obat')->with('success', 'Kategori berhasil ditambahkan!');
    }



    public function editkategori($id_kategori)
    {
        $kategori = Kategori::findOrFail($id_kategori);
        return view('apoteker.editkategori', compact('kategori'));
    }

    public function deletekategori($id_kategori)
    {
        $kategori = Kategori::findOrFail($id_kategori);
        $kategori->delete();

        return redirect()->route('kategori.obat')->with('success', 'Kategori berhasil dihapus');
    }

    // Method untuk mengupdate data kategori
    public function updatekategori(Request $request, $id_kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
        ]);

        $kategori = Kategori::findOrFail($id_kategori);

        $kategori->nama_kategori = $request->nama_kategori;

        $kategori->save();

        return redirect()->route('kategori.obat')->with('success', 'Kategori berhasil diperbarui!');
    }


    public function editObat($id_obat)
    {
        $obat = DataObat::findOrFail($id_obat);
        $kategoris = Kategori::all();

        return view('apoteker.editObat', compact('obat', 'kategoris'));
    }


    public function updateObat(Request $request, $id_obat)
    {
        // Jika nilai id_kategori adalah '-', ubah menjadi null
        if ($request->input('id_kategori') === '-') {
            $request->merge(['id_kategori' => null]);
        }

        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kandungan' => 'required|string',
            // Ubah aturan validasi menjadi 'nullable'
            'id_kategori' => 'nullable|exists:kategoris,id_kategori',
            'stock' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
        ]);

        $obat = DataObat::findOrFail($id_obat);
        $obat->update($request->all());

        return redirect()->route('apoteker.Dataobat')->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroyObat($id_obat)
    {
        $obat = DataObat::findOrFail($id_obat);
        $obat->delete();
        return redirect()->route('apoteker.Dataobat')->with('success', 'Data obat berhasil dihapus.');
    }



    public function FormTambahobat()
    {
        $kategori = Kategori::all();
        return view('apoteker.tambahObat', compact('kategori'));
    }

    public function simpanDataObat(Request $request)
    {
        // Jika nilai id_kategori adalah '-', ubah menjadi null
        if ($request->input('id_kategori') === '-') {
            $request->merge(['id_kategori' => null]);
        }

        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kandungan' => 'required|string',
            // Ubah aturan validasi menjadi 'nullable'
            'id_kategori' => 'nullable|exists:kategoris,id_kategori',
            'stock' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
        ]);

        DataObat::create([
            'nama_obat' => $request->nama_obat,
            'kandungan' => $request->kandungan,
            'id_kategori' => $request->id_kategori,
            'stock' => $request->stock,
            'harga' => $request->harga,
        ]);

        return redirect()->route('apoteker.Dataobat')->with('success', 'Obat berhasil ditambahkan.');
    }
}
