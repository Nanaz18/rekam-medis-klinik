<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistem Informasi Praktek Dokter Mandiri</title>
  <!-- Menambahkan Favicon -->
  <link rel="icon" href="{{ asset('assets/img/fcos.png') }}" type="image/x-icon">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">

  <style>
    body,
    html {
      height: 100%;
      margin: 0;
    }

    body {
      font-family: 'Poppins', sans-serif;
      font-weight: 700;
      /* Bold */

      background: linear-gradient(45deg, #1e3b72f0, rgba(42, 82, 152, 0.944)), url('/assets/img/ab-removebg-preview.png');
      background-size: cover;
      background-position: center;
      color: white;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .container {
      text-align: center;
      padding: 20px;
    }

    .icon-container {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      /* Agar icon dapat membungkus jika tidak muat */
      gap: 37px;
      margin-top: 30px;
    }

    .icon {
      width: 120px;
      height: 120px;
      background-color: floralwhite;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
    }

    .icon:hover {
      background-color: #6d85b185;
    }

    h3 {
      font-size: 1.2em;
      margin-top: 10px;
    }

    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.8);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }

    .login-form {
      background-color: #1e3b72f4;
      padding: 20px;
      border-radius: 10px;
      width: 300px;
    }

    input[type="text"],
    input[type="password"] {
      width: 90%;
      padding: 10px;
      margin: 10px 0;
      border-radius: 5px;
      border: none;
    }

    button {
      margin-top: 20px;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      background-color: #009155;
      color: white;
      cursor: pointer;
    }

    button:hover {
      background-color: #03af68;
    }

    .close-btn {
      background-color: rgb(36, 36, 36);
    }

    .close-btn:hover {
      background-color: rgb(77, 77, 77);
    }

    /* Responsiveness for mobile devices */
    @media (max-width: 768px) {
      body {
        flex-direction: column;
        /* Tata letak menjadi vertikal */
        padding: 10px;
      }

      .container,
      h1 {
        margin-top: 20px;
      }

      .icon-container {
        display: flex;
        flex-direction: column;
        /* Tata letak ikon vertikal */
        justify-content: center;
        /* Pusatkan secara vertikal */
        align-items: center;
        /* Pusatkan secara horizontal */
        gap: 15px;
        /* Jarak antar ikon */
        width: 100%;
        /* Pastikan memenuhi lebar layar */
      }

      .icon {
        width: 100px;
        /* Sesuaikan ukuran jika perlu */
        height: 100px;
        background-color: floralwhite;
        border-radius: 50%;
        align-items: center;
        justify-content: center;
        cursor: pointer;
      }

      h3 {
        font-size: 1em;
        /* Ukuran teks lebih kecil */
      }

      .login-form {
        width: 80%;
        /* Formulir memenuhi sebagian besar layar */
      }

      input[type="text"],
      input[type="password"] {
        width: 90%;
        /* Input mengikuti lebar formulir */
      }
    }


    @media (max-width: 408px) {
      body {
        flex-direction: column;
        /* Tata letak menjadi vertikal */
        padding: 10px;
      }



      .icon-container {
        display: flex;
        flex-direction: column;
        /* Tata letak ikon vertikal */
        justify-content: center;
        /* Pusatkan secara vertikal */
        align-items: center;
        /* Pusatkan secara horizontal */
        gap: 15px;
        /* Jarak antar ikon */
        width: 100%;
        /* Pastikan memenuhi lebar layar */
      }

      .icon {
        width: 85px;
        /* Sesuaikan ukuran jika perlu */
        height: 85px;
        background-color: floralwhite;
        border-radius: 50%;
        align-items: center;
        justify-content: center;
        cursor: pointer;
      }

      h3 {
        font-size: 1em;
        /* Ukuran teks lebih kecil */
      }

      .login-form {
        width: 70%;
        /* Formulir memenuhi sebagian besar layar */
      }

      input[type="text"],
      input[type="password"] {
        width: 90%;
        /* Input mengikuti lebar formulir */
      }
    }
  </style>



</head>

<body>
  @if (session('error1'))
    <script>
    Swal.fire({
      toast: true,
      position: 'top', // Posisi di sudut kanan atas
      icon: 'error',
      title: 'Login Failed',
      text: 'periksa role!!',
      showConfirmButton: false,
      timer: 3000 // Durasi notifikasi
    });

    </script>
  @endif
  @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: "{{ session('error') }}",
            });
        </script>
    @endif

  @if (session('error2'))
    <script>
    Swal.fire({
      toast: true,
      position: 'top', // Posisi di sudut kanan atas
      icon: 'error',
      title: 'Login Failed',
      text: 'Username dan password tidak ditemukan!!',
      showConfirmButton: false,
      timer: 3000 // Durasi notifikasi
    });
    </script>
  @endif
  <div class="container">
    <h1>SISTEM INFORMASI REKAM MEDIS PRAKTEK DOKTER MANDIRI</h1>
    <div class="icon-container">
      <div class="col">
        <div class="icon" onclick="showLogin('Resepsionis')"> <img src="{{ asset('assets/img/done.png') }}"
            alt="Resepsionis" width="64px"></div>
        <h3>Resepsionis</h3>
      </div>
      <div class="col">

        <div class="icon" onclick="showLogin('Dokter')"><img src="{{ asset('assets/img/icons8-stethoscope-64.png') }}"
            alt="Dokter"></div>

        <h3>Dokter</h3>
      </div>
      <div class="col">

        <div class="icon" onclick="showLogin('Apoteker')"><img src="{{ asset('assets/img/pills.png') }}" width="64px">
        </div>

        <h3>Apoteker</h3>
      </div>
      <div class="col">

        <div class="icon" onclick="showLogin('Admin')"><img src="{{ asset('assets/img/eyeglasses.png') }}" alt="Admin"
            width="64px">
        </div>

        <h3>Admin</h3>
      </div>
    </div>
  </div>

  <!-- Overlay Form -->
  <div class="overlay" id="overlay">
    <div class="login-form">
      <h2 id="roleTitle"></h2>

      <!-- Form to send login data -->
      <form method="POST" action="{{ route('loginsubmit') }}">
        @csrf
        <input type="text" name="username" placeholder="Username" id="username" required>
        <input type="password" name="password" placeholder="Password" id="password" required>
        <input type="hidden" name="role" id="roleInput">
        <input type="hidden" name="dokterSpesialis" id="dokterSpesialis">

        <button type="submit">Login</button>
        <button type="button" class="close-btn " onclick="closeLogin()">Exit</button>
      </form>

    </div>
  </div>

  <script>
  

  function closeLogin() {
  document.getElementById('overlay').style.display = 'none';
  }

  function showLogin(role) {
  document.getElementById('roleTitle').innerText = 'Login ' + role;
  document.getElementById('roleInput').value = role;

  document.getElementById('overlay').style.display = 'flex';
  }
  </script>
  <script>
    function closeLogin() {
      document.getElementById('overlay').style.display = 'none';
      document.body.style.overflow = '';
    }

    function openLogin(role) {
      document.getElementById('roleTitle').innerText = 'Login ' + role;
      document.getElementById('roleInput').value = role;
      document.getElementById('dokterSpesialis').value = '';
      document.getElementById('overlay').style.display = 'flex';

      document.body.style.overflow = 'hidden';
    }

    function openLoginForDokter(specialization) {
      document.getElementById('roleTitle').innerText = 'Login Dokter ' + specialization;
      document.getElementById('roleInput').value = 'Dokter';
      document.getElementById('dokterSpesialis').value = specialization;
      document.getElementById('overlay').style.display = 'flex';
      document.body.style.overflow = 'hidden';
    }

    function showLogin(role) {
      if (role === 'Dokter') {
        Swal.fire({
          title: 'Pilih Tipe Dokter',
          text: "Silakan pilih tipe dokter:",
          icon: 'question',
          showDenyButton: true,
          confirmButtonText: 'Umum',
          denyButtonText: 'Terapi',
          allowOutsideClick: false,
          allowEscapeKey: false
        }).then((result) => {
          if (result.isConfirmed) {
            openLoginForDokter('Umum');
          } else if (result.isDenied) {
            openLoginForDokter('Terapi');
          }
        });
      } else {
        openLogin(role);
      }
    }
  </script>



</body>

</html>