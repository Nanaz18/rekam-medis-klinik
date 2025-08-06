<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Resepsionis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('assets/img/fcos.png') }}" type="image/x-icon">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <style>
        body {
            background-color: #f1f1f1;
            font-family: 'Poppins',
                sans-serif;
            font-weight: 400;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: linear-gradient(135deg, #1e3c72, #2a5298);


            color: #fff;
            position: fixed;
            padding-top: 20px;
        }

        .sidebar h4,
        .sidebar p {
            text-align: center;
        }

        .sidebar a {
            color: #fff;
            padding: 15px 20px;
            display: block;
            text-decoration: none;
        }

        .sidebar a:hover {
            background-color: #495057;
        }

        .content {
            margin-left: 250px;
            padding: 20px;
        }


        .btn-action {
            margin-right: 5px;
        }

        .card-header {
            padding-top: 20px;
            background: linear-gradient(135deg, #1e3c72, #2a5298);

        }

        /* Main wrapper to hold content and footer */
        .main-wrapper {
            display: flex;
            flex-grow: 1;
            overflow: hidden;
        }

        /* Box styling */
        .info-box {
            border: 1px solid #ccc;
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.30);
            background-color: #fff;
        }

        .info-box h5 {
            margin-bottom: 10px;
        }

        /* Form Styling */
        .form-container {
            flex: 1;
            margin-right: 20px;
        }

        .table-container {
            width: 600px;
            overflow-y: auto;
            max-height: 600px;
            /* Set max height for scrollable table */
        }

        /* Sidebar toggle button */

        .form-group {
            margin-bottom: 15px;
        }

        /* .toggle-btn {
                display: none;
            } */
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                height: auto;
                overflow: hidden;
            }

            .content {
                margin-left: 0;
            }

            .form-container {
                flex: 1;
                margin-right: 0px !important;

            }

            .sidebar.active {
                width: 100%;
                z-index: 99;
                box-shadow: 4px 4px 10px rgba(0, 0, 10, 0.8);

            }

            .table-container {
                width: 400px !important;
                overflow-y: auto;
                max-height: 600px;
                /* Set max height for scrollable table */
            }


            /* Sidebar toggle button */


            .info-box {
                border: 1px solid #ccc;
                padding: 20px;
                margin-bottom: 20px;
                text-align: center;
                border-radius: 8px;
                box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
                background-color: #fff;
            }

            .info-box h5 {
                margin-bottom: 10px;
            }

            .table-container {
                overflow-y: auto;
                max-height: 600px;
            }
        }

        @media (max-width: 470px) {
            /* .toggle-btn {
                display: block !important;
            }

            .toggle-btn {
                position: absolute;
                top: 50px;
                left: 370px;
                z-index: 1050;
                cursor: pointer;
            } */
        }
    </style>
</head>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if (session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: 'Berhasil Menyimpan',
                confirmButtonText: 'OK',
            });
        });
    </script>
@endif

<body>
    <div class="d-flex">
        <div class="sidebar">
            <div class="logo  flex flex-col justify-center items-center text-center">
                <img src="{{ asset('assets/img/lgoo2.png') }}" width="180px" alt="Deskripsi Gambar">
                <h4>Dashboard</h4>
                <p>Welcome, <strong>Resepsionis</strong></p>
            </div>
            <div class="menu flex flex-col gap-2">
                <a href="{{ route('resepsionist.dashboard') }}">
                    <i class="bi bi-person-plus"></i> Pendaftaran Pasien
                </a>
                <a href="{{ route('datapasien-terdaftar') }}">
                    <i class="bi bi-people"></i> Data Pasien Terdaftar
                </a>
                <a href="{{ route('logout') }}">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
        <div class="content flex-grow-1 p-4">
            <button class="btn btn-dark toggle-btn mb-2" onclick="toggleSidebar()">☰</button>
            <h3> <strong>Selamat Datang di Dashboard Resepsionis</strong></h3>
            <p>Kelola pendaftaran dan jadwal pasien di sini.</p>

            <div class="row">
                <div class="col-md-4">
                    <div class="info-box bg-light">
                        <h5>Total Pasien</h5>
                        <p>{{ $allcount }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box bg-light">
                        <h5>Pasien Bulan Ini</h5>
                        <p>{{ $pasienBulanIni }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box bg-light">
                        <h5>Pasien Hari Ini</h5>
                        <p>{{ $pasienHariIni }}</p>
                    </div>
                </div>

            </div>

            <!-- Form Pendaftaran Pasien -->
            <div class="row">
                <div class="form-container col-md-5">
                    <div class="card">
                        <div class="card-header bg-dark text-white">
                            <h5>Pendaftaran Pasien</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('pendaftaranpasien.store') }}">
                                @csrf
                                <div class="form-group">
                                    <label for="idPasien">ID Pasien</label>
                                    <input type="text" class="form-control" id="idPasien" value="{{ $nextId }}"
                                        name="id_pasien" readonly>
                                </div>

                                <div class="form-group">
                                    <label for="nama">Nama</label>
                                    <input type="text" class="form-control" id="nama" name="nama_pasien"
                                        pattern="[A-Za-z\s]+" title="Hanya boleh huruf dan spasi" required>
                                </div>

                                <div class="form-group">
                                    <label for="tanggalLahir">Tanggal Lahir</label>
                                    <input type="date" class="form-control" id="tanggalLahir" name="tanggal_lahir"
                                        required>
                                </div>

                                <div class="form-group">
                                    <label>Jenis Kelamin</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="jenis_kelamin"
                                            id="jenisKelamin1" value="laki-laki" required>
                                        <label class="form-check-label" for="jenisKelamin1">Laki-laki</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="jenis_kelamin"
                                            id="jenisKelamin2" value="perempuan" required>
                                        <label class="form-check-label" for="jenisKelamin2">Perempuan</label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="pekerjaan">Pekerjaan</label>
                                    <input type="text" class="form-control" id="pekerjaan" name="pekerjaan"
                                        pattern="[A-Za-z\s]+" title="Hanya boleh huruf dan spasi" required>
                                </div>

                                <div class="form-group">
                                    <label for="nomerTelp">Nomor Telepon</label>
                                    <input type="text" class="form-control" id="nomerTelp" name="no_telp"
                                        pattern="[0-9]+" title="Hanya boleh angka" required>
                                </div>

                                <div class="form-group">
                                    <label for="id_profile">Pilih Dokter</label>
                                    <select class="form-control" id="id_profile" name="id_profile"
                                        onchange="showSpesialis()" required>
                                        <option value="">Pilih Dokter</option>
                                        @foreach($profiles as $profile)
                                            <option value="{{ $profile->id_profile }}"
                                                data-spesialis="{{ $profile->spesialis }}">{{ $profile->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="spesialis">Spesialis</label>
                                    <input type="text" class="form-control" id="spesialis" name="spesialis" readonly>
                                </div>

                                <div class="form-group">
                                    <label for="alamat">Alamat</label>
                                    <textarea class="form-control" id="alamat" name="alamat" required></textarea>
                                </div>

                                <div class="form-group text-right">
                                    <button type="submit" class="btn btn-outline-success">Simpan</button>
                                    <button type="reset" class="btn btn-secondary" id="resetForm">Reset</button>

                                </div>
                            </form>

                        </div>
                    </div>
                </div>

                <script>
                    function showSpesialis() {
                        var dokterSelect = document.getElementById("id_profile");
                        var selectedOption = dokterSelect.options[dokterSelect.selectedIndex];
                        var spesialis = selectedOption.getAttribute("data-spesialis");

                        // Menampilkan spesialis di input text
                        document.getElementById("spesialis").value = spesialis || '';
                    }


                    document.getElementById('resetForm').addEventListener('click', function () {
                        // Reset nilai id_pasien ke nilai awal
                        document.getElementById('idPasien').value = "{{ $nextId }}";

                        // Reset nilai spesialis ke kosong
                        document.getElementById('spesialis').value = '';

                        // Reset dropdown ke nilai default
                        document.getElementById('id_profile').value = '';

                        // Optional: Tambahkan logika lain untuk mengembalikan elemen ke keadaan awal jika perlu
                    });


                </script>

                <!-- Tabel Data Antrian -->
                <div class="table-container col-md-2">
                    <div class="card">
                        <div class="card-header bg-dark text-white">
                            <h5>Data Antrian</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th hidden>ID Antrian</th>
                                        <th>Nomor Antrian</th>
                                        <th>Nama Pasien</th>
                                        <th>Nama Dokter</th>
                                        <th>Status Antrian</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($mix as $key => $data)
                                        <tr>
                                            <!-- <td>{{ $key + 1 }}</td> -->
                                            <td hidden>{{ $data['id_antrian'] }}</td>
                                            <td>{{ $data['nomer_antrian'] }}</td>
                                            <td>{{ $data['nama_pasien'] }}</td>
                                            <td>{{ $data['nama'] }}</td>
                                            <td>
                                                <span
                                                    class="badge 
                                                                                                                                    @if($data['status_antrian'] === 'menunggu') bg-danger 
                                                                                                                                    @elseif($data['status_antrian'] === 'masuk') bg-warning 
                                                                                                                                    @elseif($data['status_antrian'] === 'selesai') bg-success 
                                                                                                                                    @endif">
                                                    {{ ucfirst($data['status_antrian']) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('active');
        }
    </script>
</body>

</html>