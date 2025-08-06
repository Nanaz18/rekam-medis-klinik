<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Rekam Medis</title>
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

        /* .form-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        } */

        /* Flexbox layout for form grouping */
        .form-container {
            display: flex;
            justify-content: space-between;
            /* Let forms be spaced horizontally */
            gap: 20px;
        }

        /* Ensure forms are stacked vertically if space is not enough */
        .form-column {
            flex: 1;
            /* Make it take up remaining space */
        }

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

        .card-header {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
            padding: 10px;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
        }
    </style>
</head>

<body>

    @if (session('success') || session('error'))
        <div class="custom-overlay">
            <div class="custom-notification">
                @if (session('success'))
                    <div class="alert alert-success">
                        <strong>Berhasil!</strong> {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">
                        <strong>Error!</strong> {{ session('error') }}
                    </div>
                @endif
                <button class="btn-close" onclick="closeNotification()">×</button>
            </div>
        </div>
    @endif

    <script>
        function closeNotification() {
            document.querySelector('.custom-overlay').style.display = 'none';
        }
    </script>

    <style>
        .custom-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1050;
            /* Pastikan ini lebih tinggi dari elemen lain */
        }

        .custom-notification {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            position: relative;
        }

        .btn-close {
            position: absolute;
            top: 10px;
            right: 10px;
            border: none;
            background: transparent;
            font-size: 1.5rem;
            cursor: pointer;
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
    <div class="d-flex">
        <div class="sidebar">
            <div class="logo  flex flex-col justify-center items-center text-center">
                <img src="{{ asset('assets/img/lgoo2.png') }}" width="180px" alt="Deskripsi Gambar">
                <h4>Rekam Medis</h4>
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
        <div class="content flex-grow-1 xx">
            <button class="btn  sidebar-toggler" style="width: 100%;" onclick="toggleSidebar()">☰</button>


            <h3>Form Rekam Medis </h3>
            <p>Input rekam medis pasien </p>

            <div class="container mt-5">
                <div class="form-container">
                    <!-- Form 1: Data Pasien -->
                    <div class="form-column">
                        <div class="card mb-4">
                            <div class="card-header">Data Pasien</div>
                            <div class="card-body">
                                <form id="rekammedisform" action="{{ route('rekam-medis.store') }}" method="POST">

                                    @csrf

                                    <div class="mb-3">
                                        <label for="idPasien" class="form-label">ID Pasien</label>
                                        <input type="text" class="form-control" id="idPasien" name="id_pasien"
                                            value="{{ $pendaftaranPasien->id_pasien }}" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="namaPasien" class="form-label">Nama Pasien</label>
                                        <input type="text" class="form-control" id="namaPasien" name="nama_pasien"
                                            value="{{ $pendaftaranPasien->nama_pasien }}" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="umurPasien" class="form-label">Umur Pasien</label>
                                        <input type="number" class="form-control" id="umurPasien" name="umur_pasien"
                                            value="{{ $umur }}" readonly>
                                    </div>

                            </div>
                        </div>

                        <div class="card mb-4">
                            <div class="card-header">Rekam Medis Pasien</div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col">
                                        <label for="beratBadan" class="form-label">Berat Badan (Kg)</label>
                                        <input type="number" class="form-control" id="beratBadan" name="berat_badan"
                                            required>
                                    </div>
                                    <div class="col">
                                        <label for="tensiDarah" class="form-label">Tensi Darah (mmHg)</label>
                                        <input type="text" class="form-control" id="tensiDarah" name="tensi_darah"
                                            required>
                                        <!-- pattern="^\d{2,3}/\d{2,3}$"
                                          title="Masukkan format tensi darah yang benar (contoh: 120/80)" -->
                                    </div>
                                    {{-- Hidden Tinggi Badan field --}}
                                    <div class="col" id="tinggiBadanGroup" style="display: none;">
                                        <label for="tinggiBadan" class="form-label">Tinggi Badan (Cm)</label>
                                        <input type="number" class="form-control" id="tinggiBadan" name="tinggi_badan"
                                            value="-">
                                    </div>
                                    <div class="col" id="butaWarnaGroup" style="display: none;">
                                        <label class="form-label">Buta Warna</label>
                                        <div>
                                            {{-- No need for radio buttons if it's always default to '-' --}}
                                            {{-- <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="buta_warna"
                                                    id="butaWarnaYa" value="ya">
                                                <label class="form-check-label" for="butaWarnaYa">Ya</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="buta_warna"
                                                    id="butaWarnaTidak" value="tidak">
                                                <label class="form-check-label" for="butaWarnaTidak">Tidak</label>
                                            </div> --}}
                                            {{-- Hidden input to send the default value --}}
                                            <input type="hidden" name="buta_warna" value="tidak">
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="keluhan" name="keluhan" value="none">
                                <input type="hidden" id="Anamnesis" name="anamnesis" value="none">

                                <!-- <div class="mb-3">
                                    <label for="keluhan" class="form-label">Keluhan</label>
                                    <textarea class="form-control" id="keluhan" name="keluhan" rows="2"
                                        required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="Anamnesis" class="form-label">Anamnesis</label>
                                    <textarea class="form-control" id="Anamnesis" name="anamnesis" rows="2"
                                        required></textarea>
                                </div> -->

                                <div class="mb-3">
                                    <label for="subjective" class="form-label">Subjective (Keluhan Pasien)</label>
                                    <textarea class="form-control" id="subjective" name="subjective" rows="3"
                                        required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="objective" class="form-label">Objective (Pemeriksaan Dokter)</label>
                                    <textarea class="form-control" id="objective" name="objective" rows="3"
                                        required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="assessment" class="form-label">Assessment (Diagnosa)</label>
                                    <textarea class="form-control" id="assessment" name="assessment" rows="3"
                                        required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="plan" class="form-label">Plan (Tindakan & Resep)</label>
                                    <textarea class="form-control" id="plan" name="plan" rows="3" required></textarea>
                                </div>

                                <div class="mb-3" style="display: none;">
                                    <label for="diagnosa" class="form-label">Diagnosa</label>
                                    <input type="text" class="form-control" id="diagnosa" name="diagnosa" value="-">
                                </div>
                                <div class="mb-3" style="display: none;">
                                    <label for="tindakan" class="form-label">Tindakan</label>
                                    <input type="text" class="form-control" id="tindakan" name="tindakan" value="-">
                                </div>


                                <!-- </form> -->
                            </div>
                        </div>
                    </div>

                    <!-- Form 3: Isi Resep -->
                    <div class="form-column-right">
                        <div class="card">
                            <div class="card-header">Isi Resep</div>
                            <div class="card-body">



                                <div class="mb-3">
                                    <label for="biayaDokter" class="form-label">Biaya Pemeriksaan </label>
                                    <input type="number" class="form-control" id="biayaDokter" name="biayaDokter"
                                        value="0">
                                </div>
                                <div class="mb-3">
                                    <label for="biayaTindakan" class="form-label">Biaya Tindakan </label>
                                    <input type="number" class="form-control" id="biayaTindakan" name="biaya_tindakan"
                                        value="0">
                                </div>
                                <div class="mb-3" >
                                    <label for="keterangan" class="form-label">Keterangan</label>
                                    <textarea class="form-control" id="keterangan" name="keterangan"
                                        rows="2">-</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Alergi Obat</label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="alergiObat" id="alergiYa"
                                                value="ya">
                                            <label class="form-check-label" for="alergiYa">Ya</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="alergiObat"
                                                id="alergiTidak" value="tidak">
                                            <label class="form-check-label" for="alergiTidak">Tidak</label>
                                        </div>
                                        <input type="text" class="form-control mt-2" id="obatAlergiInput"
                                            name="obatAlergiInput" placeholder="Masukkan obat yang menyebabkan alergi"
                                            style="display: none;">
                                    </div>
                                </div>

                                <div id="resep-container"></div>
                                <input type="hidden" name="obat_data" id="obat_data">
                            </div>
                            <button type="button" id="tambah-resep" class="btn btn-info" style="margin: 20px;">+ Tambah
                                Resep</button>
                            <br><br>
                            <button type="submit" class="btn btn-outline-success" id="submit-rekam-medis">Simpan Rekam
                                Medis</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <script>
        // Ambil elemen radio dan input tambahan
        const alergiYa = document.getElementById('alergiYa');
        const alergiTidak = document.getElementById('alergiTidak');
        const obatAlergiInput = document.getElementById('obatAlergiInput');

        // Event listener untuk tombol radio "Ya"
        alergiYa.addEventListener('change', () => {
            if (alergiYa.checked) {
                obatAlergiInput.style.display = 'block';
            }
        });

        // Event listener untuk tombol radio "Tidak"
        alergiTidak.addEventListener('change', () => {
            if (alergiTidak.checked) {
                obatAlergiInput.style.display = 'none';
            }
        });
    </script>

    <script>
        let dataObat = JSON.parse('@json($dataobat)');

        // Menambahkan resep baru ketika tombol tambah resep diklik
        document.getElementById('tambah-resep').addEventListener('click', function () {
            const container = document.getElementById('resep-container');
            const newIndex = container.children.length + 1;
            const inputGroup = document.createElement('div');
            inputGroup.classList.add('mb-3');
            inputGroup.setAttribute('data-index', newIndex);

            // Membuat opsi untuk dropdown obat
            let obatOptions = `<option value="" disabled selected>Pilih Obat</option>`;
            dataObat.forEach(obat => {
                obatOptions += `<option value="${obat.nama_obat}">${obat.nama_obat}</option>`;
            });

            inputGroup.innerHTML = `
        <label for="obat${newIndex}" class="form-label text-danger">Obat ${newIndex}</label>
        <select name="obat[]" class="form-select "  id="obat${newIndex}">
            ${obatOptions}
        </select>

        <label for="jumlah${newIndex}" class="form-label mt-2">Jumlah</label>
        <input type="number" name="jumlah[]" class="form-control" id="jumlah${newIndex}" placeholder="Jumlah Obat">

        <label for="signa${newIndex}" class="form-label mt-2">Signa</label>
        <input type="text" name="signa[]" class="form-control" id="signa${newIndex}" placeholder="Aturan Pakai">

        <button type="button" class="btn btn-danger btn-sm mt-2" onclick="hapusInput(${newIndex})">Hapus</button>
    `;
            container.appendChild(inputGroup);
        });

        // Fungsi untuk menghapus input
        function hapusInput(index) {
            const group = document.querySelector(`[data-index="${index}"]`);
            if (group) {
                group.remove();
                perbaruiPenomoran(); // Perbarui penomoran setelah menghapus
            }
        }

        // Fungsi untuk memperbarui penomoran
        function perbaruiPenomoran() {
            const inputGroups = document.querySelectorAll('#resep-container .mb-3');
            inputGroups.forEach((group, index) => {
                const newIndex = index + 1; // Mulai ulang dari 1
                group.setAttribute('data-index', newIndex);

                const labelObat = group.querySelector('.form-label');
                const selectObat = group.querySelector('.form-select');
                const inputJumlah = group.querySelector('input[name="jumlah[]"]');
                const inputSigna = group.querySelector('input[name="signa[]"]');
                const hapusButton = group.querySelector('button');

                labelObat.textContent = `Obat ${newIndex}`;
                selectObat.id = `obat${newIndex}`;
                inputJumlah.id = `jumlah${newIndex}`;
                inputSigna.id = `signa${newIndex}`;
                hapusButton.setAttribute('onclick', `hapusInput(${newIndex})`);
            });
        }

        // Jika Anda ingin menonaktifkan tombol kirim setelah form dikirim
        document.getElementById('rekammedisform').addEventListener('submit', function (event) {
            event.preventDefault(); // Prevent the form from submitting immediately

            // Serialize the obat, jumlah, and signa fields into the hidden input field
            let obatData = [];
            const obatInputs = document.querySelectorAll('select[name="obat[]"]');
            const jumlahInputs = document.querySelectorAll('input[name="jumlah[]"]');
            const signaInputs = document.querySelectorAll('input[name="signa[]"]');

            // Check if any values are selected/filled, then serialize them
            if (obatInputs.length > 0 && jumlahInputs.length > 0 && signaInputs.length > 0) {
                for (let i = 0; i < obatInputs.length; i++) {
                    obatData.push({
                        nama_obat: obatInputs[i].value,
                        jumlah: jumlahInputs[i].value,
                        signa: signaInputs[i].value
                    });
                }

                // Set the hidden input field with the serialized obat_data
                document.getElementById('obat_data').value = JSON.stringify(obatData);

                // Now submit the form
                this.submit();  // Submit the form after the data is serialized
            } else {
                alert("Pastikan semua kolom obat diisi.");
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Link ke Bootstrap JS dan dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>


    <script>
        // Function to show notification if a field is empty
        function showNotification(message) {
            alert(message);  // You can replace this with a more stylish notification if you prefer
        }

        // Function to validate the forms
        function validateForm(form) {
            let isValid = true;

            // Loop through all input elements in the form
            form.querySelectorAll('input, textarea, select').forEach(input => {
                if (input.hasAttribute('required') && (input.value === "" || (input.type === "radio" && !form.querySelector('input[name="' + input.name + '"]:checked')))) {
                    isValid = false;
                    showNotification(input.name + " is required!");
                }
            });

            return isValid;
        }


        // Event listener for the Resep form submission
        document.querySelector('form#form-resep').addEventListener('submit', function (e) {
            if (!validateForm(this)) {
                e.preventDefault(); // Prevent form submission if validation fails
            }
        });


        // Dynamic validation for allergy form
        document.getElementById('alergiYa').addEventListener('change', function () {
            document.getElementById('obatAlergiInput').style.display = 'block';
        });

        document.getElementById('alergiTidak').addEventListener('change', function () {
            document.getElementById('obatAlergiInput').style.display = 'none';
        });
    </script>


    <script>
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('active');
        }
    </script>
</body>