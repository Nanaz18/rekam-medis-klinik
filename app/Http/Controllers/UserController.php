<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Profile;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    // Menampilkan daftar user


    public function login(Request $request)
    {

        try {

            Log::info('Login attempt with username: ' . $request->username);
            Log::info('Login attempt with password: ' . $request->password);
            Log::info('Role received from request: ' . $request->role);
            $dokterSpesialis = strtolower($request->dokterSpesialis);


            Log::info('Dokter spesialisasi: ' . $dokterSpesialis);



            $role = $request->role === 'Resepsionis' ? 'resepsionist' : $request->role;
            Log::info('Dokter spesialisasi: ' . $role);

            $user = User::where('username', $request->username)
                        ->where('role', $role)
                        ->first();

            $user2 = User::where('username', $request->username)
                ->where('password', $request->password) 
                ->first();

            if ($user2) {
                $profile = Profile::where('id_profile', $user->id_profile)->first();
                Log::info('Spesialis: ' . $profile->spesialis);

            } else {
                Log::info('User tidak ditemukan');
            }




            if ($user && $user->password == $request->password) {
                Session::put('user', $user);

                switch ($user->role) {
                    case 'admin':
                        return redirect()->route('admin.dashboard'); 

                    case 'resepsionist':
                        return redirect()->route('resepsionist.dashboard'); 

                    case 'apoteker':
                        return redirect()->route('apoteker.dashboard');

                    case 'dokter':
                  
                        $dokterSpesialis = strtolower($request->dokterSpesialis);
                        Log::info('Dokter spesialisasi dari form: ' . $dokterSpesialis);

                        if ($dokterSpesialis == 'umum' && $profile->spesialis == "umum") {
                            Auth::guard('terapi')->logout();
                            Auth::guard('umum')->login($user);
                            Log::info('User berhasil login dengan guard "umum".');
                        } elseif ($dokterSpesialis == 'terapi' && $profile->spesialis == "terapi") {
                            Auth::guard('umum')->logout();
                            Auth::guard('terapi')->login($user);
                            Log::info('User berhasil login dengan guard "terapi".');
                        } else {
                            session()->flash('error1', 'Role tidak sesuai');
                            return redirect()->route('login');
                        }
                        return redirect()->route('dokter.dashboard'); 

                    default:
                        session()->flash('error1', 'Role tidak sesuai');
                        return redirect()->route('login');
                }
            } else {
                Log::warning('periksa role / username dan password  ');
                return redirect()->route('login')->with('error', 'periksa role / username dan password .');
            }

        } catch (\Exception $e) {
            Log::error('Login error: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'An unexpected error occurred. Please try again.');

        }


    }

    public function logout()
    {
        Session::forget('user'); 
        return redirect()->route('login');
    }

    public function loggout(Request $request)
    {
        if (Auth::guard('umum')->check()) {
            Auth::guard('umum')->logout();
        }

        if (Auth::guard('terapi')->check()) {
            Auth::guard('terapi')->logout();
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }


    public function dashboard()
    {
        $jumlah_resepsionist = User::where('role', 'resepsionist')->count();
        $jumlah_dokter = User::where('role', 'dokter')->count();
        $jumlah_apoteker = User::where('role', 'apoteker')->count();

        return view('admin.dashboard', compact('jumlah_resepsionist', 'jumlah_dokter', 'jumlah_apoteker'));
    }

    public function show($id)
    {
        $user = User::with('profile')->findOrFail($id);
        return response()->json($user);
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'password' => 'required|string|min:8',
            'role' => 'required|in:resepsionist,admin,apoteker,dokter',
            'id_profile' => 'required|exists:profiles,id_profile',
        ]);

        $user = User::create([
            'username' => $request->username,
            'password' => $request->password,
            'role' => $request->role,
            'id_profile' => $request->id_profile,
        ]);

        return response()->json($user, 201);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'username' => 'required|string|max:255',
            'role' => 'required|in:resepsionist,admin,apoteker,dokter',
            'id_profile' => 'required|exists:profiles,id_profile',
        ]);

        $user->update([
            'username' => $request->username,
            'role' => $request->role,
            'id_profile' => $request->id_profile,
        ]);

        return response()->json($user);
    }


    public function deleteUser($id_user)
    {
        $user = User::findOrFail($id_user);

        $id_profile = $user->id_profile;

        Log::info("Menghapus User ID: $id_user, dengan Profile ID: $id_profile");

        $user->delete();
        Log::info("User dengan ID $id_user berhasil dihapus.");

        if ($id_profile) {
            $deleted = Profile::where('id_profile', $id_profile)->delete();

            if ($deleted) {
                Log::info("Profile dengan ID $id_profile berhasil dihapus.");
            } else {
                Log::error("Gagal menghapus profile dengan ID $id_profile.");
            }
        } else {
            Log::warning("User dengan ID $id_user tidak memiliki Profile ID.");
        }

        return redirect()->route('admin.resepsionist')->with('success', 'User dan Profile berhasil dihapus!');
    }




    public function kelolaresepsionist()
    {

        $users = User::join('profiles', 'users.id_profile', '=', 'profiles.id_profile')
            ->where('users.role', 'resepsionist') 
            ->select('users.*', 'profiles.*')      
            ->paginate(2);  


        $resepsionistCount = User::where('role', 'resepsionist')->count();

        return view('admin.resepsionist', compact('users', 'resepsionistCount'));

    }

    public function keloladokter()
    {

        $users = User::join('profiles', 'users.id_profile', '=', 'profiles.id_profile')
            ->where('users.role', 'dokter')  
            ->select('users.*', 'profiles.*')     
            ->paginate(2);

        $dokterCount = User::where('role', 'dokter')->count();

        return view('admin.dokter', compact('users', 'dokterCount'));
    }


    public function kelolaapoteker()
    {
        $users = User::join('profiles', 'users.id_profile', '=', 'profiles.id_profile')
            ->where('users.role', 'apoteker')  
            ->select('users.*', 'profiles.*')   
            ->paginate(2);

        $apotekerCount = User::where('role', 'apoteker')->count();

        return view('admin.apoteker', compact('users', 'apotekerCount'));

    }


    public function editdokter($id_user)
    {
        $users = User::join('profiles', 'users.id_profile', '=', 'profiles.id_profile')
            ->where('users.id_user', $id_user)  
            ->select('users.*', 'profiles.*')   
            ->first(); 

        return view('admin.editformDokter', compact('users'));

    }


    public function editapoteker($id_user)
    {
        $users = User::join('profiles', 'users.id_profile', '=', 'profiles.id_profile')
            ->where('users.id_user', $id_user)  
            ->select('users.*', 'profiles.*')    
            ->first();  


        return view('admin.editformApoteker', compact('users'));

    }


    public function editresepsionist($id_user)
    {

        $users = User::join('profiles', 'users.id_profile', '=', 'profiles.id_profile')
            ->where('users.id_user', $id_user) 
            ->select('users.*', 'profiles.*')    
            ->first(); 


        return view('admin.editformResepsionist', compact('users'));
    }


  
    public function updateALL(Request $request, $id_user)
    {
        $validatedData = $request->validate([
            // 'username' => 'required|string|max:255',
            // 'password' => 'required|string|min:6',
            // 'nama' => 'required|string|max:255',
            // 'alamat' => 'required|string',
            // 'tanggal_lahir' => 'required|date',
            // 'spesialis' => 'nullable|string|max:255',
        ]);
        Log::info("mengambil id: $id_user" );
        
        $user = User::findOrFail($id_user);


        Log::info("mengambil id: " . $user->id_user );

        $user->username = $request['username'];
        $user->password = $request['password'];
        $user->save();

        $profile = $user->profile;

        $profile->nama = $request['nama'];
        $profile->alamat = $request['alamat'];
        $profile->tanggal_lahir = $request['tanggal_lahir'];
        $profile->spesialis = $request['spesialis'];
        $profile->save();

        return redirect()->route('admin.resepsionist')->with('success', 'Data resepsionist berhasil diperbarui!');
    }

    public function formTambahall($role)
    {
        $rolee = $role;

        return view('admin.FormTambahAll', compact('rolee'));
    }

    public function tambahAll(Request $request)
    {


        $profile = Profile::create([
            'nama' => $request['nama'],
            'alamat' => $request['alamat'],
            'tanggal_lahir' => $request['tanggal_lahir'],
            'spesialis' => $request['spesialis'],
        ]);

        User::create([
            'username' => $request['username'],
            'password' => $request['password'],
            'role' => $request['role'],
            'id_profile' => $profile->id_profile, 
        ]);

        return redirect()->back()->with('success', 'Data berhasil ditambahkan!');
    }
}
