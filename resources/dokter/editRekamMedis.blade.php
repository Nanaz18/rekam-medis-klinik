<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Rekam Medis</title>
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

        .form-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .btn-action {
            margin-right: 5px;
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
@if (session('success'))
    <div class="alert alert-success" style="position: absolute; z-index: 10; bottom: 20px; right: 20px;">
        {{ session('success') }}
    </div>
@endif

@if (session('errorr'))
    <div class="alert alert-danger">
        {{ session('errorr') }}
    </div>
@endif

<body>
    <div class="d-flex">
        <div class="sidebar">
            <div class="logo  flex flex-col justify-center items-center text-center">
                <img src="{{ asset('assets/img/lgoo2.png') }}" width="180px" alt="Deskripsi Gambar">
                <h4>Edit Rekam Medis</h4>
                <p>Welcome, <strong>Dokter</strong></p>
            </div>
            <div class="menu flex flex-col gap-2">
                <a href="{{route('dokter.dashboard')}}">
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
            <button class="btn  sidebar-toggler" style="width: 100%;" onclick="toggleSidebar()">☰</button>


            <h2>Edit Rekam Medis</h2>
            <div class="form-container">
                <form action="{{ route('update.rekamMedis', $rekammedis->id_rekam_medis) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="id_pasien" class="form-label">ID Pasien</label>
                        <input type="text" class="form-control" id="id_pasien" name="id_pasien"
                            value="{{ $rekammedis->id_pasien }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="berat_badan" class="form-label">Berat Badan</label>
                        <input type="text" class="form-control" id="berat_badan" name="berat_badan"
                            value="{{ $rekammedis->berat_badan }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="tensi_darah" class="form-label">Tensi Darah</label>
                        <input type="text" class="form-control" id="tensi_darah" name="tensi_darah"
                            value="{{ $rekammedis->tensi_darah }}" pattern="^\d{2,3}/\d{2,3}$"
                            title="Masukkan format tensi darah yang benar (contoh: 120/80)" required>
                    </div>
                    <div class="mb-3">
                        <label for="tinggi_badan" class="form-label">Tinggi Badan</label>
                        <input type="text" class="form-control" id="tinggi_badan" name="tinggi_badan"
                            value="{{ $rekammedis->tinggi_badan }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="buta_warna" class="form-label">Buta Warna</label>
                        <input type="text" class="form-control" id="buta_warna" name="buta_warna"
                            value="{{ $rekammedis->buta_warna }}" pattern="[A-Za-z\s]+"
                            title="Hanya boleh huruf dan spasi" required>
                    </div>
                    <div class="mb-3 d-none">
                        <label for="keluhan" class="form-label">Keluhan</label>
                        <textarea class="form-control" id="keluhan" name="keluhan" required>
        {{ $rekammedis->keluhan }}
    </textarea>
                    </div>
                    <div class="mb-3 d-none">
                        <label for="anamnesis" class="form-label">Anamnesis</label>
                        <textarea class="form-control" id="anamnesis" name="anamnesis" required>
        {{ $rekammedis->anamnesis }}
    </textarea>
                    </div>

                    <div class="mb-3">
                        <label for="diagnosa" class="form-label">Diagnosa</label>
                        <textarea class="form-control" id="diagnosa" name="diagnosa" pattern="[A-Za-z\s]+"
                            title="Hanya boleh huruf dan spasi" required>{{ $rekammedis->diagnosa }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="tindakan" class="form-label">Tindakan</label>
                        <textarea class="form-control" id="tindakan" name="tindakan" pattern="[A-Za-z\s]+"
                            title="Hanya boleh huruf dan spasi" required>{{ $rekammedis->tindakan }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" pattern="[A-Za-z\s]+"
                            title="Hanya boleh huruf dan spasi" required>{{ $rekammedis->keterangan }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Rekam Medis</button>
                </form>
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