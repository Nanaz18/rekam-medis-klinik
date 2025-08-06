<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Session;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/', function () {
    return view('auth.login');  // Laravel akan mencari auth/login.blade.php
});

// Route to show login form
Route::get('/login', function () {
    return view('auth.login');  // Ensure you have auth/login.blade.php file for the login form
})->name('login');

// Route for handling the POST login request
Route::post('/loginsubmit', [UserController::class, 'login'])->name('loginsubmit');

// Route untuk logout
Route::get('/logout', [UserController::class, 'logout'])->name('logout');

Route::post('/loggout', [UserController::class, 'loggout'])->name('loggout');

Route::get('/admin/dashboard', [UserController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/resepsionist', [UserController::class, 'kelolaresepsionist'])->name('admin.resepsionist');
Route::get('/admin/dokter', [UserController::class, 'keloladokter'])->name('admin.dokter');
Route::get('/admin/apoteker', [UserController::class, 'kelolaapoteker'])->name('admin.apoteker');
Route::get('/admin/{role}/formTambah', [UserController::class, 'formTambahall'])->name('formTambahall.admin');
Route::post('/tambah/all', [UserController::class, 'tambahAll'])->name('tambah.all');

// admin(resepsionsist)
Route::get('/resepsionist/edit/{id_user}', [UserController::class, 'editresepsionist'])->name('edit.resepsionist');
Route::get('/resepsionist/delete/{id_user}', [UserController::class, 'deleteresepsionist'])->name('delete.resepsionist');

// admin(dokter)
Route::get('/dokter/edit/{id_user}', [UserController::class, 'editdokter'])->name('edit.dokter');
Route::get('/dokter/delete/{id_user}', [UserController::class, 'deletedokter'])->name('delete.dokter');

// admin(apoteker)
Route::get('/apoteker/edit/{id_user}', [UserController::class, 'editapoteker'])->name('edit.apoteker');
Route::get('/apoteker/delete/{id_user}', [UserController::class, 'deleteapoteker'])->name('delete.apoteker');

//admin(update all)
Route::put('/all/update/{id_user}', [UserController::class, 'updateALL'])->name('update.all');

//admin(delete all)
Route::delete('/user/delete/{id_user}', [UserController::class, 'deleteUser'])->name('delete.all');



Route::resource('users', UserController::class);


use App\Http\Controllers\AntrianController;

Route::post('/periksa/{id_antrian}', [AntrianController::class, 'periksa'])->name('antrian.periksa');
Route::post('/periksaulang/{id_antrian}', [AntrianController::class, 'periksaulang'])->name('antrian.periksaulang');



use App\Http\Controllers\PendaftaranPasienController;
// resepsionist
Route::get('/resepsionist/dashboard', [PendaftaranPasienController::class, 'dashboard'])->name('resepsionist.dashboard');
Route::post('/pendaftaranpasien/store', [PendaftaranPasienController::class, 'store'])->name('pendaftaranpasien.store');
Route::get('/datapasien-terdaftar', [PendaftaranPasienController::class, 'datapasienTerdaftar'])->name('datapasien-terdaftar');
Route::get('/pasien/{id_pasien}/edit', [PendaftaranPasienController::class, 'edit'])->name('edit.pasien');
Route::put('/pasien/{id_pasien}', [PendaftaranPasienController::class, 'update'])->name('update.pasien');
Route::delete('/pasien/{id_pasien}', [PendaftaranPasienController::class, 'destroy'])->name('delete.pasien');


use App\Http\Controllers\RekamMedisController;


Route::get('/dokter/dashboard', [RekamMedisController::class, 'dashboard'])
    ->name('dokter.dashboard')
    ->middleware('auth:umum,terapi');

Route::get('/dokter/RekamMedis', [RekamMedisController::class, 'RekamMedis'])->name('dokter.RekamMedis');
Route::get('/dokter/dataRekamMedis', [RekamMedisController::class, 'dataRekamMedis'])->name('dokter.dataRekamMedis');
// Route::get('/dokter/dataRekamMedis', [RekamMedisController::class, 'dataRekamMedis'])->name('dokter.dataRekamMedis');

Route::get('/dokter/dataResep', [RekamMedisController::class, 'dataResep'])->name('dokter.dataResep');
Route::get('resep/{id_resep}', [RekamMedisController::class, 'showresep'])->name('resep.show');
// Menyimpan ID Resep ke dalam session
Route::post('/store-resep-id', function (Illuminate\Http\Request $request) {
    session(['id_resep' => $request->id_resep]);
    return redirect()->route('resep.show');
})->name('resep.storeId');


Route::get('/dokter/{id_rekam_medis}/edit', [RekamMedisController::class, 'edit'])->name('edit.dataRekamMedis');
Route::put('/rekam-medis/{id_rekam_medis}', [RekamMedisController::class, 'update'])->name('update.rekamMedis');
Route::delete('/data-rekam-medis/{id_rekam_medis}/{id_resep}', [RekamMedisController::class, 'destroy'])->name('delete.dataRekamMedis');

Route::prefix('rekam-medis')->group(function () {
    Route::get('/', [RekamMedisController::class, 'index'])->name('rekam-medis.index');
    Route::post('/store', [RekamMedisController::class, 'store'])->name('rekam-medis.store');
    Route::get('/create', [RekamMedisController::class, 'create'])->name('rekam-medis.create');
    Route::get('/edit/{id}', [RekamMedisController::class, 'edit'])->name('rekam-medis.edit');
    Route::put('/update/{id}', [RekamMedisController::class, 'update'])->name('rekam-medis.update');
    Route::delete('/delete/{id}', [RekamMedisController::class, 'destroy'])->name('rekam-medis.destroy');
});


use App\Http\Controllers\ResepController;

Route::prefix('resep')->group(function () {
    Route::get('/', [ResepController::class, 'index'])->name('resep.index');
    Route::post('/store', [ResepController::class, 'store'])->name('resep.store');
    Route::get('/create', [ResepController::class, 'create'])->name('resep.create');
    Route::get('/edit/{id}', [ResepController::class, 'edit'])->name('resep.edit');
    Route::put('/update/{id}', [ResepController::class, 'update'])->name('resep.update');
    Route::delete('/delete/{id}', [ResepController::class, 'destroy'])->name('resep.destroy');
});


use App\Http\Controllers\DataObatController;


Route::prefix('data-obat')->group(function () {
    Route::get('/', [DataObatController::class, 'index'])->name('data-obat.index');
    Route::post('/store', [DataObatController::class, 'store'])->name('data-obat.store');
    Route::get('/create', [DataObatController::class, 'create'])->name('data-obat.create');
    Route::get('/edit/{id}', [DataObatController::class, 'edit'])->name('data-obat.edit');
    Route::put('/update/{id}', [DataObatController::class, 'update'])->name('data-obat.update');
    Route::delete('/delete/{id}', [DataObatController::class, 'destroy'])->name('data-obat.destroy');
});

use App\Http\Controllers\PembayaranController;

Route::get('/pembayaran/{id_rekam_medis}/{id_resep}/{id_antrian}/{nama_dokter}', [PembayaranController::class, 'pembayaran'])->name('apoteker.pembayaran');
Route::post('/store', [PembayaranController::class, 'store'])->name('pembayaran.store');


//apoteker
Route::get('/apoteker/dashboard', [PembayaranController::class, 'dashboard'])->name('apoteker.dashboard');
Route::get('/apoteker/data-obat', [PembayaranController::class, 'dataObat'])->name('apoteker.Dataobat');
Route::get('/apoteker/kategori', [PembayaranController::class, 'kategoriObat'])->name('apoteker.kategori');
Route::post('/simpankategori', [PembayaranController::class, 'simpankategori'])->name('kategori.simpankategori');
Route::get('/kategori', [PembayaranController::class, 'kategoriObat'])->name('kategori.obat');
Route::get('/kategori/edit/{id_kategori}', [PembayaranController::class, 'editkategori'])->name('edit.kategori');
Route::delete('/kategori/delete/{id_kategori}', [PembayaranController::class, 'deletekategori'])->name('delete.kategori');
Route::put('kategori/{id_kategori}', [PembayaranController::class, 'updatekategori'])->name('update.kategori');



// Route untuk halaman edit dan update
Route::get('/apoteker/obat/{id_obat}/edit', [PembayaranController::class, 'editObat'])->name('edit.Obatapoteker');
Route::put('/apoteker/obat/{id_obat}', [PembayaranController::class, 'updateObat'])->name('update.Obatapoteker');
// Route untuk menghapus data
Route::delete('/apoteker/obat/{id_obat}', [PembayaranController::class, 'destroyObat'])->name('delete.Obatapoteker');
// Route untuk menampilkan form tambah obat
Route::get('/apoteker/tambah-obat', [PembayaranController::class, 'FormTambahobat'])->name('apoteker.tambah-obat');
// Route untuk menyimpan data obat baru
Route::post('/apoteker/tambah-obat', [PembayaranController::class, 'simpanDataObat'])->name('apoteker.store-obat');
