<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Medical Record</title>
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
                padding: 0;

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

            .form-container {
                flex-direction: column;
                gap: 20px;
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

<body>
    <div class="d-flex">
        <div class="sidebar">
            <div class="logo  flex flex-col justify-center items-center text-center">
                <img src="{{ asset('assets/img/lgoo2.png') }}" width="180px" alt="Deskripsi Gambar">
                <h4>Lihat Form Resep</h4>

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


            <h2>Lihat Form Resep</h2>
            <div class="form-container">
                <form>
                    <div class="mb-3">
                        <label for="tanggal_resep" class="form-label">Tanggal Resep</label>
                        <input type="text" class="form-control" id="tanggal_resep" name="tanggal_resep"
                            value="{{ $resep->tanggal_resep }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="obat_data" class="form-label">Obat Data</label>
                        <ul>
                            @foreach($obatData as $obat)
                                <li>{{ $obat['nama_obat'] }} - Jumlah: {{ $obat['jumlah'] }} - Signa: {{ $obat['signa'] }}
                                </li>
                            @endforeach
                        </ul>
                    </div>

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