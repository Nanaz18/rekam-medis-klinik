<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Dokter</title>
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

<body>
    <div class="d-flex">
        <div class="sidebar">
            <div class="logo  flex flex-col justify-center items-center text-center">
                <img src="{{ asset('assets/img/lgoo2.png') }}" width="180px" alt="Deskripsi Gambar">
                <h4>edit dokter</h4>
                <p>Welcome, <strong>Admin</strong></p>
            </div>

            <div class="menu flex flex-col gap-2">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-person-gear"></i> Dashboard
                </a>
                <a href="{{ route('admin.resepsionist') }}">
                    <i class="bi bi-person-badge"></i> Resepsionist
                </a>
                <a href="{{ route('admin.dokter') }}">
                    <i class="bi bi-heart-pulse"></i> Dokter
                </a>
                <a href="{{ route('admin.apoteker') }}">
                    <i class="bi bi-capsule"></i> Apoteker
                </a>
                <a href="{{ route('logout') }}">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
        <div class="content container-fluid">
            <button class="btn  sidebar-toggler" style="width: 100%;" onclick="toggleSidebar()">☰</button>

            <h2>Edit Form Dokter</h2>
            <div class="form-container">
                <form action="{{ route('update.all', $users->id_user) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username"
                            value="{{ $users->username }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password"
                            value="{{ $users->password }}" required>
                    </div>



                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="{{ $users->nama }}"
                        pattern="[A-Za-z\s]+"
                        title="Hanya boleh huruf dan spasi"  required>
                    </div>

                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea class="form-control" id="alamat" name="alamat"
                            required>{{ $users->alamat }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir"
                            value="{{ $users->tanggal_lahir }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="spesialis" class="form-label">Spesialis</label>
                        <input type="text" class="form-control" id="spesialis" name="spesialis"
                            value="{{ $users->spesialis }}"  pattern="[A-Za-z\s]+"
                            title="Hanya boleh huruf dan spasi" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.resepsionist') }}" class="btn btn-secondary">Cancel</a>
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