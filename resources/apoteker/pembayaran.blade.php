<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('assets/img/fcos.png') }}" type="image/x-icon">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <style>
        /* Pastikan tidak ada scrollbar horizontal */
        body {
            font-family: 'Poppins',
                sans-serif;
            font-weight: 400;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            /* Menghindari scrollbar horizontal */
            height: 100vh;
            /* Menghindari scroll vertikal pada body */
        }

        /* Sidebar Styling */
        .sidebar {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            min-height: 100vh;
            color: #fff;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
            z-index: 999;
            /* Pastikan sidebar di depan konten */
        }

        .sidebar h4 {
            padding: 15px;
            margin-bottom: 0;
            background-color: #212529;
            text-align: center;
        }

        .sidebar p {
            padding: 10px 15px;
        }

        .sidebar a {
            color: #fff;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
        }

        .sidebar a:hover {
            background-color: #495057;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .btn-success {
            width: 100%;
        }

        .btn-danger {
            width: 100%;

        }

        /* Content Area */
        .content {
            margin-left: 250px;
            /* Memberikan ruang untuk sidebar */
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            min-height: 100vh;
            /* Pastikan konten memenuhi layar */
            box-sizing: border-box;
            /* Menghindari overflow */
            overflow-y: auto;
            /* Pastikan tidak ada overflow vertikal */
        }

        .card {
            width: 100vh;
            max-width: 1200px;
            margin: 0 auto;
            overflow: hidden;
        }

        .card-header {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        .card-body {
            padding: 20px;
        }

        .table-bordered th,
        .table-bordered td {
            vertical-align: middle;
            text-align: center;
        }

        /* Responsif Sidebar untuk layar kecil */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: -250px;
                width: 250px;
                height: 100%;
                background: linear-gradient(135deg, #1e3c72, #2a5298);
                transition: 0.3s;
            }

            .sidebar.active {
                left: 0;
            }

            .content {
                margin-left: 0;
            }

            .card {
                width: 100%;
                max-width: 1200px;
                margin: 0 auto;
                overflow: hidden;
            }

            .sidebar-toggler {
                display: block;
            }

            .sidebar a {
                padding: 15px;
            }

            .sidebar a:hover {
                background-color: #495057;
            }
        }

        /* Menghilangkan sidebar-toggler pada perangkat besar */
        @media (min-width: 768px) {
            .sidebar-toggler {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo  flex flex-col justify-center items-center text-center">
                <img src="{{ asset('assets/img/lgoo2.png') }}" width="180px" alt="Deskripsi Gambar">
                <h5>Form Pembayaran</h5>
                <p>Welcome, apoteker</p>
            </div>

            <div class="menu flex flex-col gap-2">
                <a href="{{ route('apoteker.dashboard') }}">
                    <i class="bi bi-calendar-check"></i> Resep Hari Ini
                </a>
                <a href="{{ route('apoteker.Dataobat') }}">
                    <i class="bi bi-capsule"></i> Data Obat
                </a>
                <a href="{{ route('apoteker.kategori') }}">
                    <i class="bi bi-collection"></i> Data Kategori Obat
                </a>
                <a href="{{ route('logout') }}">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>

        <style>
            /* Overlay untuk background modal */
            .overlay {
                display: none;
                /* tersembunyi secara default */
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                /* transparansi 50% */
                z-index: 9998;
                /* layer di bawah modal */
            }

            /* Modal Struk */
            .modal {
                display: none;
                /* tersembunyi secara default */
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                /* center modal */
                background: #fff;
                padding: 20px;
                border-radius: 5px;
                box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
                z-index: 9999;
                /* paling atas */
                max-width: 500px;
                width: 90%;
                height: 55%;
            }
        </style>
        <div id="modalOverlay" class="overlay"></div>

        <div id="receiptModal" class="modal">
            <h4 class="text-center" style="font-weight: bold;">Struk Pembayaran</h4>
            <br>
            <p><strong>ID Resep:</strong> {{ $resep->id_resep }}</p>
            <p><strong>nama pasien:</strong> {{ $namaPasien }}</p>
            <p><strong>Nama Dokter:</strong> {{ $Namadokter }}</p>
            <p><strong>Total Biaya Obat:</strong> Rp {{ number_format($totalBiayaObat, 2) }}</p>
            <p><strong>Biaya Dokter:</strong> Rp {{ number_format($resep->biaya_dokter, 2) }}</p>
            <p><strong>Total Keseluruhan:</strong> Rp {{ number_format($totalKeseluruhan, 2) }}</p>
            <p>
                <strong>Jumlah Bayar:</strong>
                <span id="receiptJumlahBayar">-</span>
            </p>
            <p>
                <strong>Uang Kembalian:</strong> Rp
                <span id="receiptUangKembalian">-</span>
            </p>
            <button id="export-pdf" class="btn btn-danger mt-3">Cetak to pdf</button>
            <button id="confirm-submit" class="btn btn-success mt-3">Konfirmasi & Simpan Pembayaran</button>
        </div>



        <!-- Main Content -->
        <div class="content">
            <div class="card">
                <div class="card-header">
                    Isi Resep | Dr. {{$Namadokter}}
                </div>
                <button class="btn sidebar-toggler" onclick="toggleSidebar()">☰</button>

                <div class="card-body">
                    <h6 class="mb-4">Deskripsi Pembayaran</h6>

                    <form id="paymentForm" action="{{ route('pembayaran.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="ambilidresep" value="{{ $ambilidresep }}">

                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Jumlah Bayar</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" id="jumlahBayar" name="jumlahBayar" value=""
                                    oninput="hitungKembalian()" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Jumlah Obat</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" value="{{ $totalJumlahObat }} Obat" readonly
                                    name="jumlahObat">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Biaya Dokter</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control"
                                    value="Rp. {{ number_format($resep->biaya_dokter, 0, ',', '.') }}" readonly
                                    name="biayaDokter">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Biaya Obat</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control"
                                    value="Rp. {{ number_format($totalBiayaObat, 0, ',', '.') }}" readonly
                                    name="biayaObat">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Total pembayaran</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control"
                                    value="Rp. {{ number_format($totalKeseluruhan, 0, ',', '.') }}" readonly
                                    name="totalPembayaran">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Uang Kembalian</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="uangKembalian" name="uangKembalian"
                                    value="0" readonly>
                            </div>
                        </div>

                        <script>
                            let totalKeseluruhan = JSON.parse('@json($totalKeseluruhan)');

                            function hitungKembalian() {
                                let jumlahBayar = parseFloat(document.getElementById('jumlahBayar').value) || 0;

                                let kembalian = jumlahBayar - totalKeseluruhan;

                                let uangKembalianInput = document.getElementById('uangKembalian');

                                uangKembalianInput.value = kembalian >= 0 ? kembalian : 0;

                                uangKembalianInput.setAttribute('data-display-value', formatRupiah(kembalian));
                            }

                            function formatRupiah(angka) {
                                return angka.toLocaleString('id-ID', { style: 'currency', currency: 'IDR' });
                            }

                        </script>

                        <h6 class="mt-5 mb-6">Daftar Obat</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama Obat</th>
                                        <th>Harga</th>
                                        <th>Jumlah</th>
                                        <th>Stok Obat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($filterdataobat as $key => $obat)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $obat->nama_obat }}</td>
                                            <td>{{ number_format($obat->harga, 0, ',', '.') }}</td>
                                            <td>
                                                {{ $jumlahObatPerNama[$obat->nama_obat] ?? '0' }}
                                            </td>
                                            <td>
                                                @if ($obat->stock > 0)
                                                    <button class="btn btn-success btn-sm">Tersedia</button>
                                                @else
                                                    <button class="btn btn-danger btn-sm">Habis</button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">Cetak</button>
                </div>
                </form>
            </div>
        </div>
    </div>
    @php
        $url = url('/assets/img/edit.png');
        try {
            $data = file_get_contents($url);
            $type = pathinfo($url, PATHINFO_EXTENSION);
            $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        } catch (\Exception $e) {
            $base64 = null;
        }
    @endphp

    @if($base64)
        <img src="{{ $base64 }}" alt="Edit Icon">
    @else
        <p>Gagal menampilkan icon</p>
    @endif


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.6/jspdf.plugin.autotable.min.js"></script>


    <script>
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('active');
        }

        document.getElementById('paymentForm').onsubmit = function (event) {
            let jumlahBayar = parseFloat(document.getElementById('jumlahBayar').value) || 0;
            if (jumlahBayar < totalKeseluruhan) {
                alert('Jumlah bayar harus lebih besar atau sama dengan total pembayaran!');
                event.preventDefault();
            }
        };

        let totalKeseluruhan2 = JSON.parse('@json($totalKeseluruhan2)');

        function hitungKembalian() {
            let jumlahBayar = parseFloat(document.getElementById('jumlahBayar').value) || 0;
            let kembalian = jumlahBayar - totalKeseluruhan2;
            let uangKembalianInput = document.getElementById('uangKembalian');
            uangKembalianInput.value = kembalian >= 0 ? kembalian : 0;
        }

        document.getElementById('paymentForm').addEventListener('submit', function (event) {
            let jumlahBayar = parseFloat(document.getElementById('jumlahBayar').value) || 0;
            if (jumlahBayar < totalKeseluruhan) {
                alert('Jumlah bayar harus lebih besar atau sama dengan total pembayaran!');
                event.preventDefault();
                return;
            }
            event.preventDefault();

            let uangBayar = document.getElementById('jumlahBayar').value;
            let uangKembalian = document.getElementById('uangKembalian').value;

            document.getElementById('receiptJumlahBayar').textContent =
                Number(uangBayar).toLocaleString('id-ID', { style: 'currency', currency: 'IDR' });
            document.getElementById('receiptUangKembalian').textContent =
                Number(uangKembalian).toLocaleString('id-ID', { style: 'currency', currency: 'IDR' });

            document.getElementById('modalOverlay').style.display = 'block';
            document.getElementById('receiptModal').style.display = 'block';
        });

        document.getElementById('confirm-submit').addEventListener('click', function () {
            document.getElementById('modalOverlay').style.display = 'none';
            document.getElementById('receiptModal').style.display = 'none';
            document.getElementById('paymentForm').submit();
        });

        function generateReceiptPDF() {
            var doc = new jsPDF('p');
            var pageWidth = doc.internal.pageSize.getWidth();
            var pageHeight = doc.internal.pageSize.getHeight();

            var imgData = "{{ $base64 }}";
            var imgWidth = 240;
            var imgHeight = 150;
            var imgX = (pageWidth - imgWidth) / 2;
            var imgY = 40;

            if (doc.setGState) {
                doc.setGState(new doc.GState({ opacity: 1 }));
            }
            doc.addImage(imgData, 'PNG', imgX, imgY, imgWidth, imgHeight);
            if (doc.setGState) {
                doc.setGState(new doc.GState({ opacity: 1 }));
            }


            var currentY = 20;
            var title = "STRUK PEMBAYARAN";
            doc.setFontSize(24);
            var titleWidth = doc.getTextWidth(title);
            var titleX = (pageWidth - titleWidth) / 2;
            doc.text(title, titleX, currentY);

            var subTitle = "PRAKTEK DOKTER MANDIRI";
            doc.setFontSize(12);
            var subTitleWidth = doc.getTextWidth(subTitle);
            var subTitleX = (pageWidth - subTitleWidth) / 2;
            doc.text(subTitle, subTitleX, currentY + 10);

            currentY += 35;
            doc.setFontSize(12);

            doc.text("ID RESEP : {{ $resep->id_resep }}", 20, currentY);
            doc.text("NAMA PASIEN : {{ $namaPasien }}", 20, currentY + 6);
            doc.text("NAMA DOKTER : {{ $Namadokter }}", 20, currentY + 12);

            var currentDate = new Date();
            var formattedDate = currentDate.toLocaleDateString('id-ID');
            var dateText = "TANGGAL STRUK : " + formattedDate;
            var dateTextWidth = doc.getTextWidth(dateText);
            doc.text(dateText, pageWidth - 20 - dateTextWidth, currentY);

            currentY += 20;

            let jumlahObatPerNama = JSON.parse('@json($jumlahObatPerNama)');
            let obatBreakdownString = "";
            for (var obat in jumlahObatPerNama) {
                if (jumlahObatPerNama.hasOwnProperty(obat)) {
                    obatBreakdownString += obat + " (" + jumlahObatPerNama[obat] + "), ";
                }
            }
            if (obatBreakdownString.length > 0) {
                obatBreakdownString = obatBreakdownString.slice(0, -2);
            }

            var tableRow = [
                obatBreakdownString,
                "{{ $totalJumlahObat }}",
                "Rp {{ number_format($resep->biaya_dokter, 2) }}",
                "Rp {{ number_format($totalBiayaObat, 2) }}"
            ];

            var tableHeader = [[
                'Jumlah Obat',
                'Total Jumlah Obat',
                'Biaya Dokter',
                'Total Biaya Obat'
            ]];

            doc.autoTable({
                startY: currentY,
                head: tableHeader,
                body: [tableRow],
                theme: 'grid',
                styles: { halign: 'center', fontSize: 11 },
                headStyles: { fillColor: [22, 160, 133] },
                margin: { left: 20, right: 20 }
            });

            var jumlahBayar = document.getElementById('jumlahBayar').value;
            var jumlahBayarFormatted = "Rp " + Number(jumlahBayar).toLocaleString('id-ID');
            var uangKembalian = document.getElementById('uangKembalian').value;
            var uangKembalianFormatted = "Rp " + Number(uangKembalian).toLocaleString('id-ID');

            var finalY = doc.lastAutoTable.finalY;
            var textJumlahBayar = "JUMLAH BAYAR: " + jumlahBayarFormatted;
            var textWidthJumlahBayar = doc.getTextWidth(textJumlahBayar);
            doc.text(textJumlahBayar, pageWidth - 20 - textWidthJumlahBayar, finalY + 10);

            var textUangKembalian = "UANG KEMBALIAN: " + uangKembalianFormatted;
            var textWidthUangKembalian = doc.getTextWidth(textUangKembalian);
            doc.text(textUangKembalian, pageWidth - 20 - textWidthUangKembalian, finalY + 16);

            doc.save('struk_pembayaran_{{ $resep->id_resep }}.pdf');
        }


        document.getElementById('export-pdf').addEventListener('click', function (e) {
            e.preventDefault();
            generateReceiptPDF();
        });
    </script>


</body>

</html>