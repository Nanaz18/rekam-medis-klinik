<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dokter</title>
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

        /* 
        .summary-box {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
        } */

        /* .table-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        } */

        .btn-action {
            margin-right: 5px;
        }

        /* Box styling */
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

        td {
            font-size: 13px;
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
                <h4>Dokter @if(isset($dokterSpesialis))
                    {{ ucfirst($dokterSpesialis) }}
                @else

                @endif
                </h4>



                <!-- Konten dashboard lainnya -->
                <p>Welcome, <strong> dokter </strong></p>
            </div>
            <div class="menu flex flex-col gap-2">
                <a href="">
                    <i class="bi bi-clipboard-check"></i> Pemeriksaan Pasien
                </a>
                <a href="{{ route('dokter.dataRekamMedis') }}">
                    <i class="bi bi-file-medical"></i> Data Rekam Medis
                </a>
                <a href="{{ route('dokter.dataResep') }}">
                    <i class="bi bi-prescription2"></i> Data Resep
                </a>
                <form id="logout-form" action="{{ route('loggout') }}" method="POST" style="display: none;">
                    @csrf
                </form>

                <a href="{{ route('loggout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>

            </div>

        </div>
        <div class="content container-fluid">
        <div class="col-md-12 d-flex flex-column" >

                <button class="btn  sidebar-toggler" style="width: 100%;" onclick="toggleSidebar()">☰</button>


                <div class="col-md-12">
                    <div class="info-box bg-light" style="width: 100%;">
                        <h5>Daftar Antrian Pasien</h5>
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th hidden>id_antrian</th>
                                        <th>Nomer Pasien</th>
                                        <th>Nama Pasien</th>
                                        <th>Nama Dokter</th>
                                        <th>Status Antrian</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($mix as $key => $data)
                                        <tr>
                                            <td hidden>{{ $data['id_antrian'] }}</td>
                                            <td>{{ $data['nomer_antrian'] }}</td>
                                            <td>{{ $data['nama_pasien'] }}</td>
                                            <td>{{ $data['nama'] }}</td>
                                            <td>
                                                @if($data['status_antrian'] === 'menunggu')
                                                    <!-- Form untuk mengupdate status menjadi 'masuk' -->
                                                    <form action="{{ route('antrian.periksa', $data['id_antrian']) }}"
                                                        method="POST">
                                                        @csrf
                                                        <button type="submit"
                                                            class="btn btn-primary btn-sm mt-2">Periksa</button>
                                                    </form>
                                                @elseif($data['status_antrian'] === 'masuk')
                                                    <!-- Form untuk mengupdate status menjadi 'periksa ulang' -->
                                                    <form action="{{ route('antrian.periksaulang', $data['id_antrian']) }}"
                                                        method="POST">
                                                        @csrf
                                                        <button type="submit" class="btn btn-danger btn-sm mt-2">Periksa
                                                            Ulang</button>
                                                    </form>
                                                @elseif($data['status_antrian'] === 'selesai')
                                                    <!-- Tampilkan badge "selesai" jika status antrian adalah "selesai" -->
                                                    <span class="badge bg-success">{{ ucfirst($data['status_antrian']) }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">Tidak ada data antrian pasien.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                <div class="info-box bg-light" style="width: 100%;">
                        <h5>Pasien Sudah Diperiksa</h5>
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Pasien</th>
                                        <th>Nama Dokter</th>
                                        <th>Tanggal Antrian</th>
                                    </tr>
                                </thead>
                                <tbody >
                                    @forelse ($mix2 as $index => $item)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $item['nama_pasien'] }}</td>
                                            <td>{{ $item['nama'] }}</td>
                                            <td>{{ $item['tanggal_antrian'] }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">Tidak ada data pasien yang sudah diperiksa.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="info-box bg-light" style="width: 100%;">
                        <h5>Daftar Pasien Hari Ini</h5>
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Pasien</th>
                                        <th>Nama dokter</th>
                                        <th>Tanggal Resep</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($mix3 as $index => $item)
                                        <tr>
                                            <td style="text-align: center; vertical-align: middle;">{{ $index + 1 }}</td>
                                            <td style="text-align: center; vertical-align: middle;">
                                                {{ $item['nama_pasien'] }}
                                            </td>
                                            <td style="text-align: center; vertical-align: middle;">{{ $item['nama'] }}</td>
                                            <td style="text-align: center; vertical-align: middle;">
                                                {{ $item['tanggal_resep'] }}
                                            </td>
                                            <td
                                                style="padding:0; background-color: #2a5298; color: white; text-align: center; vertical-align: middle;">
                                                <div
                                                    style="width:100%; height: 100%; display: flex; justify-content: center; align-items: center;">
                                                    Menunggu pembayaran
                                                </div>
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">Tidak ada data pasien yang belum melakukan
                                                pembayaran.
                                            </td>
                                        </tr>
                                    @endforelse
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