<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Apoteker</title>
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
            font-family: 'Poppins',
                sans-serif;
            background-color: #f1f1f1;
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

        .summary-box {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .table-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }

        .btn-action {
            margin-right: 5px;
        }


        .info-box {
            border: 1px solid #ccc;
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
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
            max-height: 400px;
            /* Set max height for scrollable table */
        }

        .form-group {
            margin-bottom: 15px;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: -250px;
                width: 250px;
                height: 100%;
                background: linear-gradient(135deg, #1e3c72, #2a5298);
                transition: 0.3s;
                z-index: 999;
            }

            .sidebar {
                left: -250px;
                /* Sembunyikan sidebar di posisi kiri */
                transition: left 0.3s ease-in-out;
                /* Animasi transisi */
            }

            .sidebar.active {
                left: 0;
                /* Tampilkan sidebar saat aktif */
            }

            .content {
                margin-left: 0;
            }

            .sidebar.show {
                left: 0;
            }

            .sidebar a {
                padding: 15px;
            }

            .sidebar a:hover {
                background-color: #495057;
            }

            .sidebar-toggler {
                display: block;
            }
        }

        /* For larger screens */
        @media (min-width: 768px) {
            .sidebar-toggler {
                display: none;
            }
        }
    </style>
</head>
@if(session('success'))
    <script type="text/javascript">
        alert("Success: {{ session('success') }}");
    </script>
@endif

@if(session('error'))
    <script type="text/javascript">
        alert("Error: {{ session('error') }}");
    </script>
@endif

<body>
    <div class="d-flex">
        <div class="sidebar">
            <div class="logo  flex flex-col justify-center items-center text-center">
                <img src="{{ asset('assets/img/lgoo2.png') }}" width="180px" alt="Deskripsi Gambar">
                <h4>Apoteker</h4>
                <p>Welcome, <strong> Apoteker</strong></p>
            </div>

            <div class="menu flex flex-col gap-2">
                <a href="{{ route('apoteker.dashboard') }}">
                    <i class="bi bi-calendar-check"></i> Resep Hari Ini
                </a>
                <a href="{{ route('apoteker.Dataobat') }}">
                    <i class="bi bi-capsule"></i> Data Obat
                </a>
                {{-- <a href="{{ route('apoteker.kategori') }}">
                    <i class="bi bi-collection"></i> Data Kategori Obat
                </a> --}}
                <a href="{{ route('logout') }}">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
        <div class="content container-fluid ">
            <button class="btn  sidebar-toggler" onclick="toggleSidebar()">☰</button>

            <h1>Dashboard</h1>
            <div class="row g-4 mt-10">
                <div class="col-md-6">
                    <div class="info-box bg-light">
                        <h5>Daftar Resep Belum terlayani</h5>
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Nomor Antrian</th>
                                        <th>Nama Pasien</th>
                                        <th>Nama Dokter</th>
                                        <th>Status Resep</th>
                                        <th>Aksi</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($belumTerlayani as $key => $data)
                                                                        <tr>
                                                                            <td style="text-align: center; vertical-align: middle;">
                                                                                {{ $data['nomer_antrian'] }}</td>
                                                                            <td style="text-align: center; vertical-align: middle;">
                                                                                {{ $data['nama_pasien'] }}</td>
                                                                            <td style="text-align: center; vertical-align: middle;">{{ $data['nama'] }}</td>
                                                                            <td class="bg-danger text-white"
                                                                                style="text-align: center; vertical-align: middle;">Belum terlayani</td>

                                                                            <!-- Hidden fields -->
                                                                            <td style="display:none;">
                                                                                <input type="hidden" name="id_antrian" value="{{ $data['id_antrian'] }}">
                                                                            </td>
                                                                            <td style="display:none;">
                                                                                <input type="hidden" name="id_resep" value="{{ $data['id_resep'] }}">
                                                                            </td>
                                                                            <td style="display:none;">
                                                                                <input type="hidden" name="id_rekam_medis"
                                                                                    value="{{ $data['id_rekam_medis'] }}">
                                                                            </td>

                                                                            <td>
                                                                                <a style="text-decoration: none; color: red;" href="{{ route('apoteker.pembayaran', [
                                            'id_rekam_medis' => $data['id_rekam_medis'],
                                            'id_resep' => $data['id_resep'],
                                            'id_antrian' => $data['id_antrian'],
                                            'nama_dokter' => $data['nama']
                                        ]) }}">
                                                                                    Lihat Data ➤
                                                                                </a>

                                                                            </td>
                                                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box bg-light">
                        <h5>Daftar Pasien Terlayani</h5>
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Nomor Antrian</th>
                                        <th>Nama Pasien</th>
                                        <th>Nama Dokter</th>
                                        <th>Status Resep</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($terlayani as $key => $data)
                                        <tr>
                                            <td>{{ $data['nomer_antrian'] }}</td>
                                            <td>{{ $data['nama_pasien'] }}</td>
                                            <td>{{ $data['nama'] }}</td>
                                            <td
                                                class="{{ $data['status_resep'] === 'dilayani' ? 'bg-success text-white' : '' }}">
                                                <!-- {{ $data['status_resep'] }} -->
                                                  Dilayani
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



    <script>
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('active');
        }
    </script>

</body>

</html>