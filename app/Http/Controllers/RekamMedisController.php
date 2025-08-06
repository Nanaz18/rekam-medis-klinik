<?php

namespace App\Http\Controllers;
use App\Models\DataObat;
use App\Models\RekamMedis;
use Illuminate\Http\Request;
use App\Models\Antrian;
use App\Models\PendaftaranPasien;
use App\Models\Profile;
use App\Models\Resep;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class RekamMedisController extends Controller
{

    public function tampilkanFormPemeriksaan($id_pendaftaran)
    {
        // 1. Cari data pendaftaran pasien berdasarkan ID yang dikirim
        $pendaftaranPasien = PendaftaranPasien::findOrFail($id_pendaftaran);

        // 2. Hitung umur pasien
        $umur = Carbon::parse($pendaftaranPasien->tanggal_lahir)->age;

        // 3. Ambil semua data obat untuk dropdown resep
        $dataobat = DataObat::all();

        // 4. Tampilkan view form dengan data yang diperlukan
        return view('dokter.RekamMedis', [
            'pendaftaranPasien' => $pendaftaranPasien,
            'umur' => $umur,
            'dataobat' => $dataobat
        ]);
    }
    public function index()
    {
        $rekamMedis = RekamMedis::with('resep')->get();
        return view('dokter.dashboard', compact('rekamMedis'));
    }

    public function dataRekamMedis()
    {
        // 1. Dapatkan user yang sedang login
        $user = Auth::guard('terapi')->user() ?? Auth::guard('umum')->user();

        if (!$user || !isset($user->profile->spesialis)) {
            Log::error('Gagal mengakses data rekam medis: User atau profil tidak valid.');
            return redirect()->route('login')->with('error', 'User atau profil tidak valid.');
        }
        $dokterSpesialis = strtolower($user->profile->spesialis);

        // 2. Query utama untuk mengambil data dengan leftJoin
        $dataRekamMedis = RekamMedis::query()
            ->join('pendaftaranpasiens', 'rekam_medis.id_pasien', '=', 'pendaftaranpasiens.id_pasien')
            ->join('profiles', 'pendaftaranpasiens.id_profile', '=', 'profiles.id_profile')
            ->join('resep', 'rekam_medis.id_rekam_medis', '=', 'resep.id_rekam_medis')

            // Menggunakan leftJoin agar data tetap muncul walau belum ada pembayaran/antrian
            ->leftJoin('pembayaran', 'resep.id_resep', '=', 'pembayaran.id_resep')
            ->leftJoin('antrians', 'pendaftaranpasiens.id_antrian', '=', 'antrians.id_antrian')

            // Filter berdasarkan spesialis dokter yang login
            ->whereRaw('lower(profiles.spesialis) = ?', [$dokterSpesialis])

            // Pilih kolom yang dibutuhkan untuk menghindari ambiguitas
            ->select(
                'rekam_medis.id_rekam_medis',
                'rekam_medis.id_pasien',
                'rekam_medis.tanggal_periksa',
                'rekam_medis.subjective',
                'rekam_medis.objective',
                'rekam_medis.assessment',
                'rekam_medis.plan',
                'rekam_medis.biaya_tindakan',
                'pendaftaranpasiens.nama_pasien',
                'resep.id_resep',
                'resep.obat_data',
                'resep.status_resep',
                'resep.biaya_dokter'
            )
            ->orderBy('rekam_medis.tanggal_periksa', 'desc') // Urutkan berdasarkan data terbaru
            ->get();

        // 3. Proses data untuk menghitung total dan format output
        foreach ($dataRekamMedis as $item) {
            $obats = json_decode($item->obat_data, true) ?? [];
            $totalBiayaObat = 0;
            $obatSignaFormatted = [];

            if (is_array($obats)) {
                foreach ($obats as $obat) {
                    $dataObat = DataObat::where('nama_obat', $obat['nama_obat'])->first();
                    if ($dataObat) {
                        $totalBiayaObat += $dataObat->harga * (int) ($obat['jumlah'] ?? 0);
                    }
                    $obatSignaFormatted[] = $obat['nama_obat'] . ' (' . ($obat['jumlah'] ?? 0) . ') - Signa: ' . ($obat['signa'] ?? '-');
                }
            }

            // Tambahkan properti baru ke setiap item untuk digunakan di view
            $item->obat_signa = implode("\n", $obatSignaFormatted);
            $item->total_tagihan = $totalBiayaObat + ($item->biaya_tindakan ?? 0) + ($item->biaya_dokter ?? 0);
        }

        // 4. Siapkan data untuk dikirim ke view
        $totalRekamMedis = $dataRekamMedis->count();
        $rekamMedisHariIni = $dataRekamMedis->where('tanggal_periksa', '>=', now()->startOfDay())->count();

        // Variabel paginasi dikirim untuk link di view, meskipun tabel menampilkan semua hasil pencarian
        $paginatedData = RekamMedis::paginate(10);

        return view('dokter.dataRekamMedis', [
            'data' => $dataRekamMedis, // Data utama untuk ditampilkan dan di-loop
            'untukbinary' => $dataRekamMedis, // Data untuk fitur pencarian JavaScript
            'paginatedRekamMedis' => $paginatedData, // Untuk render link paginasi
            'totalRekamMedis' => $totalRekamMedis,
            'rekamMedisHariIni' => $rekamMedisHariIni,
        ]);
    }


    public function dashboard()
    {
        try {
            $user = Auth::guard('terapi')->check()
                ? Auth::guard('terapi')->user()
                : (Auth::guard('umum')->check() ? Auth::guard('umum')->user() : null);

            if (!$user) {
                Log::info('User tidak ditemukan.');
                return redirect()->route('login')->with('error', 'User tidak ditemukan.');
            }

            $dokterSpesialis = isset($user->profile->spesialis) ? strtolower($user->profile->spesialis) : null;
            Log::info('MENERIMA DATA: ' . $dokterSpesialis);

            $profile = Profile::whereRaw('lower(spesialis) = ?', [$dokterSpesialis])->first();

            if (!$profile || !in_array($dokterSpesialis, ['umum', 'terapi', 'dokter umum', 'dokter terapi'])) {
                Log::info('erorr DATA: ' . $dokterSpesialis);
                return redirect()->route('login')->with('error', 'Spesialisasi tidak valid.');
            }

            // 1. Ambil HANYA antrian hari ini, yang dokternya sesuai spesialis
            $antrianHariIni = Antrian::whereDate('tanggal_antrian', Carbon::today())
                ->whereHas('pendaftaranPasien.profile', function ($query) use ($profile) {
                    $query->where('spesialis', $profile->spesialis);
                })
                ->with(['pendaftaranPasien.profile']) // Load data pasien & dokternya
                ->orderBy('nomer_antrian', 'asc')
                ->get();

            // 2. Transformasi data (JIKA DIPERLUKAN, misal untuk API)
            $mix = $antrianHariIni->map(function ($antrian) {
                return [
                    'id_antrian' => $antrian->id_antrian,
                    'nomer_antrian' => $antrian->nomer_antrian,
                    'nama' => $antrian->pendaftaranPasien->profile->nama ?? 'N/A',
                    'nama_pasien' => $antrian->pendaftaranPasien->nama_pasien ?? 'N/A',
                    'status_antrian' => $antrian->status_antrian,
                ];
            });

            $mix3 = Resep::join('rekam_medis', 'resep.id_rekam_medis', '=', 'rekam_medis.id_rekam_medis')
                ->join('pendaftaranpasiens', 'rekam_medis.id_pasien', '=', 'pendaftaranpasiens.id_pasien')
                ->join('profiles', 'pendaftaranpasiens.id_profile', '=', 'profiles.id_profile')
                ->join('antrians', 'pendaftaranpasiens.id_antrian', '=', 'antrians.id_antrian')

                // Filter berdasarkan spesialisasi dokter yang login
                ->where('profiles.spesialis', $profile->spesialis)

                ->whereDate('resep.tanggal_resep', now()->toDateString())
                ->whereDate('rekam_medis.tanggal_periksa', now()->toDateString())
                ->where('resep.status_resep', 'belum_dilayani')
                ->orderByDesc('resep.tanggal_resep')
                ->select(
                    'resep.id_resep',
                    'resep.tanggal_resep',
                    'resep.status_resep',
                    'rekam_medis.tanggal_periksa',
                    'pendaftaranpasiens.nama_pasien',
                    'pendaftaranpasiens.id_pasien',
                    'profiles.nama',
                    'antrians.nomer_antrian'
                )
                ->get()
                ->map(function ($item) {
                    return [
                        'id_resep' => $item->id_resep ?? 'N/A',
                        'tanggal_resep' => $item->tanggal_resep ?? 'N/A',
                        'status_resep' => $item->status_resep ?? 'N/A',
                        'tanggal_periksa' => $item->tanggal_periksa ?? 'N/A',
                        'nama_pasien' => $item->nama_pasien ?? 'N/A',
                        'id_pasien' => $item->id_pasien ?? 'N/A',
                        'nama' => $item->nama ?? 'N/A',
                        'nomer_antrian' => $item->nomer_antrian ?? 'N/A',
                    ];
                });

            $mix2 = PendaftaranPasien::whereHas('antrian', function ($query) {
                $query->whereDate('tanggal_antrian', now()->toDateString())
                    ->where('status_antrian', 'selesai');
            })
                ->whereHas('profile', function ($query) use ($profile) {
                    $query->where('spesialis', $profile->spesialis);
                })
                ->with(['antrian', 'profile'])
                ->get()
                ->map(function ($item) {
                    return [
                        'id_antrian' => $item->antrian->id_antrian ?? 'N/A',
                        'nama_pasien' => $item->nama_pasien ?? 'N/A',
                        'nama' => $item->profile->nama ?? 'N/A',
                        'tanggal_antrian' => $item->antrian->tanggal_antrian ?? 'N/A',
                    ];
                });

            $pasienHariIni = PendaftaranPasien::whereDate('created_at', now()->toDateString())
                ->whereHas('profile', function ($query) use ($profile) {
                    $query->where('spesialis', $profile->spesialis);
                })
                ->count();

            $rekamMedis = RekamMedis::with('resep')->get();
            return view('dokter.dashboard', compact('mix', 'rekamMedis', 'pasienHariIni', 'mix2', 'mix3', 'dokterSpesialis'));

        } catch (\Exception $e) {
            Log::error('Dashboard error: ' . $e->getMessage() . ' on line ' . $e->getLine());
            return redirect()->route('login')->with('error', 'Terjadi kesalahan. Silahkan coba lagi.');
        }
    }

    public function edit($id_rekam_medis)
    {
        $rekammedis = RekamMedis::where('id_rekam_medis', $id_rekam_medis)->firstOrFail();
        return view('dokter.editRekamMedis', compact('rekammedis'));
    }


    public function update(Request $request, $id_rekam_medis)
    {
        try {
            // Log all incoming request data before validation
            Log::info('Incoming RekamMedis Update Request:', $request->all());

            $validated = $request->validate([
                'berat_badan' => 'required|numeric',
                'tensi_darah' => 'required|string',
                'subjective' => 'required|string',
                'objective' => 'required|string',
                'assessment' => 'required|string',
                'plan' => 'required|string',
            ]);

            // Log validated data
            Log::info('Validated RekamMedis Data:', $validated);

            $rekamMedis = RekamMedis::where('id_rekam_medis', $id_rekam_medis)->firstOrFail();

            // Log the RekamMedis object before update
            Log::info('RekamMedis object before update:', $rekamMedis->toArray());

            // Update only the fields present in the form
            if (str_contains($validated['tensi_darah'], '/')) {
                $parts = explode('/', $validated['tensi_darah']);
                $systolic = (int) $parts[0]; // Get the first number (e.g., 120 from 120/80)
            } else {
                $systolic = (int) $validated['tensi_darah']; // If it's just a number
            }

            // Then in your update:
            $rekamMedis->update([
                'berat_badan' => $validated['berat_badan'],
                'tensi_darah' => $systolic, // Store only the systolic part
                'subjective' => $validated['subjective'],
                'objective' => $validated['objective'],
                'assessment' => $validated['assessment'],
                'plan' => $validated['plan'],
            ]);
            // Log the RekamMedis object after successful update
            Log::info('RekamMedis object after update:', $rekamMedis->toArray());


            return redirect()->route('dokter.dataRekamMedis')
                ->with('success', 'Rekam Medis berhasil diperbarui.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Log validation errors
            Log::error('Validation failed for RekamMedis update:', [
                'errors' => $e->errors(),
                'request_data' => $request->all()
            ]);
            return back()->withErrors($e->errors())->withInput()->with('error', 'Validasi gagal, mohon periksa kembali data Anda.');
        } catch (\Exception $e) {
            // Log general exceptions
            Log::error('Error updating RekamMedis:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'request_data' => $request->all()
            ]);
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }
    public function destroy($id_rekam_medis, $id_resep)
    {
        $rekamMedis = RekamMedis::find($id_rekam_medis);
        $resep = Resep::find($id_resep);

        if ($rekamMedis && $resep) {
            $rekamMedis->delete();
            $resep->delete();

            return redirect()->route('dokter.dataRekamMedis')->with('success', 'Data berhasil dihapus');
        } else {
            return redirect()->route('dokter.dataRekamMedis')->with('error', 'Data tidak ditemukan');
        }
    }

    public function RekamMedis()
    {

        return view('dokter.RekamMedis');
    }

    public function store(Request $request)
    {
        try {
            Log::info('Request Data: ', $request->all());


            Log::info('Validating request data...');
            $validatedData = $request->validate([
                'id_pasien' => 'required|string|max:255',
                // 'tanggal_periksa' DIHAPUS dari sini karena tidak ada di form
                'berat_badan' => 'required|numeric',
                'tensi_darah' => 'required|string',
                'tinggi_badan' => 'nullable|numeric',  // Diubah dari required menjadi nullable
                'buta_warna' => 'nullable|string', // Diubah dari required menjadi nullable
                'subjective' => 'required|string', // Sebaiknya subjective, objective, assessment, plan diisi
                'objective' => 'required|string',
                'assessment' => 'required|string',
                'plan' => 'required|string',
                'keluhan' => 'required|string',
                'anamnesis' => 'required|string',
                'diagnosa' => 'nullable|string', // Ini sudah benar
                'tindakan' => 'nullable|string', // Ini sudah benar
                'keterangan' => 'nullable|string', // Ini sudah benar
                'biaya_tindakan' => 'required|numeric|min:0',
                'biayaDokter' => 'required|numeric|min:0',
                'alergiObat' => 'required|string',
                'obatAlergiInput' => 'nullable|string',
                'obat_data' => 'nullable|json',
            ]);

            Log::info('Request data validated successfully.');

            $obatData = [];
            if ($request->filled('obat_data')) {
                Log::info('Decoding obat_data...');
                $obatData = json_decode($request->obat_data, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    Log::error('Invalid JSON format in obat_data.', ['error_code' => json_last_error_msg()]);
                    return back()->withErrors(['obat_data' => 'Format JSON data obat tidak valid.'])->withInput();
                }
                Log::info('Decoded obat_data successfully.', $obatData);
            } else {
                Log::info('No obat_data provided, proceeding without resep entries.');
            }

            $rekamMedisData = [
                'id_pasien' => $validatedData['id_pasien'],
                'tanggal_periksa' => now(), // <-- Tambahkan tanggal periksa saat ini secara otomatis
                'berat_badan' => $validatedData['berat_badan'],
                'tensi_darah' => $validatedData['tensi_darah'],
                'tinggi_badan' => $validatedData['tinggi_badan'] ?? 0, // Ini akan berfungsi sekarang
                'buta_warna' => $validatedData['buta_warna'] ?? 'tidak', // Ini akan berfungsi sekarang
                'subjective' => $validatedData['subjective'],
                'objective' => $validatedData['objective'],
                'assessment' => $validatedData['assessment'],
                'plan' => $validatedData['plan'],
                'keluhan' => $validatedData['keluhan'],
                'anamnesis' => $validatedData['anamnesis'],
                'biaya_tindakan' => $validatedData['biaya_tindakan'] ?? 0.00,
                'diagnosa' => $validatedData['diagnosa'] ?? '-', // Ini akan berfungsi sekarang
                'tindakan' => $validatedData['tindakan'] ?? '-', // Ini akan berfungsi sekarang
                'keterangan' => $validatedData['keterangan'] ?? '-', // Ini akan berfungsi sekarang
            ];



            Log::info('Creating Rekam Medis...');
            $rekamMedis = RekamMedis::create($rekamMedisData);
            session(['id_rekam_medis' => $rekamMedis->id_rekam_medis]);
            Log::info('Rekam Medis created with id: ' . $rekamMedis->id_rekam_medis);

            $id_pasien = $validatedData['id_pasien'];
            Log::info('Retrieving pendaftaranPasien data for id_pasien: ' . $id_pasien);
            $pendaftaranPasien = PendaftaranPasien::where('id_pasien', $id_pasien)->firstOrFail();
            Log::info('PendaftaranPasien data retrieved successfully.');

            $id_antrian = $pendaftaranPasien->id_antrian;
            Log::info('Retrieving antrian data for id_antrian: ' . $id_antrian);
            $antrian = Antrian::where('id_antrian', $id_antrian)->firstOrFail(); // Simplified to firstOrFail
            Log::info('Antrian data retrieved successfully.');
            $antrian->update(['status_antrian' => 'selesai']);
            Log::info('Antrian status updated to selesai.');

            // --- Buat Resep ---
            $alergiObatDetail = ($validatedData['alergiObat'] === 'ya')
                ? ($validatedData['obatAlergiInput'] ?? 'Tidak disebutkan')
                : 'Tidak ada alergi';

            Log::info('Creating Resep...');
            $resep = Resep::create([
                'biaya_dokter' => $validatedData['biayaDokter'] ?? 0,
                'alergi_obat' => $alergiObatDetail,
                'id_rekam_medis' => $rekamMedis->id_rekam_medis,
                'tanggal_resep' => now(),
                'status_resep' => 'belum_dilayani',
                'obat_data' => json_encode($obatData),
            ]);
            Log::info('Resep created with id: ' . $resep->id_resep);


            session()->flash('success', 'Data Rekam Medis dan Resep berhasil disimpan.');
            Log::info('Returning to Dokter Dashboard.');
            return redirect()->route('dokter.dashboard');

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error: ' . $e->getMessage(), ['errors' => $e->errors()]);
            return redirect()->back()->withErrors($e->errors())->withInput()->with('error', 'Validasi gagal: Pastikan semua data terisi dengan benar.');
        } catch (\Exception $e) {
            Log::error('Error occurred during store operation: ' . $e->getMessage(), ['file' => $e->getFile(), 'line' => $e->getLine()]);
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage())->withInput();
        }
    }


    public function dataResep()
    {


        $user = Auth::guard('terapi')->check()
            ? Auth::guard('terapi')->user()
            : (Auth::guard('umum')->check() ? Auth::guard('umum')->user() : null);

        if (!$user) {
            Log::info('User tidak ditemukan.');
            return redirect()->route('login')->with('error', 'User tidak ditemukan.');
        }

        $dokterSpesialis = isset($user->profile->spesialis) ? strtolower($user->profile->spesialis) : null;
        Log::info('MENERIMA DATA32: ' . $dokterSpesialis);

        $profile = Profile::whereRaw('lower(spesialis) = ?', [$dokterSpesialis])->first();

        if (!$profile || !in_array($dokterSpesialis, ['umum', 'terapi', 'dokter umum', 'dokter terapi'])) {
            Log::info('erorr DATA: ' . $dokterSpesialis);
            return redirect()->route('login')->with('error', 'Spesialisasi tidak valid.');
        }


        $paginatedRekamMedis = RekamMedis::with(['pasien', 'resep'])
            ->join('pendaftaranpasiens', 'pendaftaranpasiens.id_pasien', '=', 'rekam_medis.id_pasien')
            ->join('resep', 'rekam_medis.id_rekam_medis', '=', 'resep.id_rekam_medis')
            ->join('profiles', 'pendaftaranpasiens.id_profile', '=', 'profiles.id_profile')
            ->whereRaw('lower(profiles.spesialis) = ?', [$dokterSpesialis])
            ->paginate(10);
        Log::info(message: 'data' . $paginatedRekamMedis);




        $totalResep = RekamMedis::with(['pasien', 'resep'])
            ->join('pendaftaranpasiens', 'pendaftaranpasiens.id_pasien', '=', 'rekam_medis.id_pasien')
            ->join('resep', 'rekam_medis.id_rekam_medis', '=', 'resep.id_rekam_medis')
            ->join('profiles', 'pendaftaranpasiens.id_profile', '=', 'profiles.id_profile')
            ->whereRaw('lower(profiles.spesialis) = ?', [$dokterSpesialis])
            ->count();

        $totalResepHariIni = RekamMedis::with(['pasien', 'resep'])
            ->join('pendaftaranpasiens', 'pendaftaranpasiens.id_pasien', '=', 'rekam_medis.id_pasien')
            ->join('resep', 'rekam_medis.id_rekam_medis', '=', 'resep.id_rekam_medis')
            ->join('profiles', 'pendaftaranpasiens.id_profile', '=', 'profiles.id_profile')
            ->whereRaw('lower(profiles.spesialis) = ?', [$dokterSpesialis])
            ->whereDate('rekam_medis.created_at', now()->toDateString())
            ->count();

        return view('dokter.dataResep', compact('paginatedRekamMedis', 'totalResep', 'totalResepHariIni'));
    }






    public function showresep($id_resep)
    {
        $resep = Resep::with(['rekamMedis'])->find($id_resep);

        $obatData = json_decode($resep->obat_data, true);

        return view('dokter.showresep', compact('resep', 'obatData'));
    }



}
