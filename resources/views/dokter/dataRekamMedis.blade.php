<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Rekam Medis</title>
    
    {{-- Token CSRF untuk keamanan form JavaScript --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('assets/img/fcos.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f1f1f1;
            font-weight: 400;
        }
        .sidebar {
            z-index: 999;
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
            .sidebar.active {
                left: 0;
            }
            .content {
                margin-left: 0;
            }
            .sidebar-toggler {
                display: block;
            }
            .table-container {
                width: 120vh;
            }
        }
        @media (min-width: 768px) {
            .sidebar-toggler {
                display: none;
            }
        }
        .table-responsive {
            overflow-x: auto;
        }
    </style>
</head>

{{-- Notifikasi dari session --}}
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
        {{-- Bagian Sidebar --}}
        <div class="sidebar">
            <div class="logo flex flex-col justify-center items-center text-center">
                <img src="{{ asset('assets/img/lgoo2.png') }}" width="180px" alt="Deskripsi Gambar">
                <h4>Dokter</h4>
                <p>Welcome, <strong>Dokter</strong></p>
            </div>
            <div class="menu flex flex-col gap-2">
                <a href="{{ route('dokter.dashboard') }}">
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

        {{-- Bagian Konten Utama --}}
        <div class="content container-fluid">
            <div class="row g-4">
                <button class="btn sidebar-toggler" onclick="toggleSidebar()">☰</button>
                <div class="col-md-6">
                    <div class="summary-box">
                        <h5>Total Rekam Medis</h5>
                        {{ $totalRekamMedis }}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="summary-box">
                        <h5>Total Rekam Medis Hari Ini</h5>
                        {{ $rekamMedisHariIni }}
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button id="export-pdf" class="btn btn-danger me-2">Export to pdf</button>
                <button id="export-excel" class="btn btn-success me-2"> Export to excel</button>
            </div>
            
            {{-- Struktur Tabel yang Sudah Rapi (Tidak ada duplikasi) --}}
            <div class="table-container mt-3">
                <div class="input-group mb-3">
                    <input type="text" id="searchInput" class="form-control"
                           placeholder="Cari berdasarkan ID atau nama pasien">
                    <button class="btn btn-primary">🔍 Search</button>
                </div>
                
                <div class="table-responsive">
                    <table id="table" class="table table-bordered" style="width: 100%;">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Id pasien</th>
                                <th>Tanggal periksa</th>
                                <th>Nama Pasien</th>
                                <th>Subjective</th>
                                <th>Objective</th>
                                <th>Assessment</th>
                                <th>Plan</th>
                                <th style="min-width: 250px;">Obat dan Signa</th>
                                <th>Biaya Dokter</th>
                                <th>Biaya Tindakan</th>
                                <th>Total Tagihan</th>
                                <th>Status Resep</th>
                                <th style="min-width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tabelSearch">
                            {{-- Data awal dirender oleh Blade --}}
                            @forelse ($data as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->id_pasien }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal_periksa)->format('d-m-Y') }}</td>
                                    <td>{{ $item->nama_pasien }}</td>
                                    <td style="white-space: pre-wrap; word-break: break-word;">{{ $item->subjective ?? '-' }}</td>
                                    <td style="white-space: pre-wrap; word-break: break-word;">{{ $item->objective ?? '-' }}</td>
                                    <td style="white-space: pre-wrap; word-break: break-word;">{{ $item->assessment ?? '-' }}</td>
                                    <td style="white-space: pre-wrap; word-break: break-word;">{{ $item->plan ?? '-' }}</td>
                                    <td style="white-space: pre-wrap; word-break: break-word;">{!! nl2br(e($item->obat_signa)) !!}</td>
                                    <td>Rp{{ number_format($item->biaya_dokter, 0, ',', '.') }}</td>
                                    <td>Rp{{ number_format($item->biaya_tindakan, 0, ',', '.') }}</td>
                                    <td>Rp{{ number_format($item->total_tagihan, 0, ',', '.') }}</td>
                                    <td>{{ $item->status_resep }}</td>
                                    <td>
                                        <a href="{{ route('edit.dataRekamMedis', ['id_rekam_medis' => $item->id_rekam_medis]) }}" class="btn btn-warning btn-sm btn-action">✏️</a>
                                        <form action="{{ route('delete.dataRekamMedis', ['id_rekam_medis' => $item->id_rekam_medis, 'id_resep' => $item->id_resep]) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="14" class="text-center">Data tidak tersedia.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $paginatedRekamMedis->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>

    {{-- Load Library JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.6/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.core.min.js"></script>

    {{-- Satu Blok Script untuk Semua Fungsi Kustom --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // --- Variabel Global ---
            const allDataForSearch = <?php echo json_encode($untukbinary); ?>;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // --- Event Listeners ---
            document.querySelector('#export-pdf').addEventListener('click', generatePdf);
            document.querySelector('#export-excel').addEventListener('click', generateExcel);
            document.getElementById('searchInput').addEventListener('keyup', performSearch);

            // --- Fungsi-Fungsi ---
            function toggleSidebar() {
                document.querySelector('.sidebar').classList.toggle('active');
            }
            
            function performSearch() {
                const searchTerm = document.getElementById("searchInput").value.toLowerCase().trim();
                const pagination = document.querySelector('.pagination');
                
                if (!searchTerm) {
                    // Jika input kosong, muat ulang halaman untuk kembali ke state awal dengan paginasi
                    window.location.href = "{{ route('dokter.dataRekamMedis') }}"; 
                    return;
                }
                
                // Sembunyikan paginasi saat melakukan pencarian
                if(pagination) pagination.style.display = 'none';

                const searchResults = allDataForSearch.filter(item => {
                    const idMatch = item.id_pasien ? String(item.id_pasien).toLowerCase().includes(searchTerm) : false;
                    const namaMatch = item.nama_pasien ? item.nama_pasien.toLowerCase().includes(searchTerm) : false;
                    return idMatch || namaMatch;
                });

                renderTable(searchResults);
            }

            function renderTable(dataToRender) {
                const tabelSearch = document.getElementById("tabelSearch");
                tabelSearch.innerHTML = ''; // Kosongkan tabel

                if (!dataToRender || dataToRender.length === 0) {
                    tabelSearch.innerHTML = '<tr><td colspan="14" class="text-center">Data tidak ditemukan</td></tr>';
                    return;
                }

                const searchResultsHtml = dataToRender.map((item, index) => {
                    // Formatting data
                    const tanggalPeriksa = new Date(item.tanggal_periksa).toLocaleDateString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric' });
                    const biayaDokter = `Rp${Number(item.biaya_dokter || 0).toLocaleString('id-ID')}`;
                    const biayaTindakan = `Rp${Number(item.biaya_tindakan || 0).toLocaleString('id-ID')}`;
                    const totalTagihan = `Rp${Number(item.total_tagihan || 0).toLocaleString('id-ID')}`;
                    const obatSignaHtml = (item.obat_signa || '').replace(/\n/g, '<br>');

                    // Template HTML untuk setiap baris
                    return `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${item.id_pasien || '-'}</td>
                            <td>${tanggalPeriksa}</td>
                            <td>${item.nama_pasien || '-'}</td>
                            <td style="white-space: pre-wrap; word-break: break-word;">${item.subjective || '-'}</td>
                            <td style="white-space: pre-wrap; word-break: break-word;">${item.objective || '-'}</td>
                            <td style="white-space: pre-wrap; word-break: break-word;">${item.assessment || '-'}</td>
                            <td style="white-space: pre-wrap; word-break: break-word;">${item.plan || '-'}</td>
                            <td style="white-space: pre-wrap; word-break: break-word;">${obatSignaHtml}</td>
                            <td>${biayaDokter}</td>
                            <td>${biayaTindakan}</td>
                            <td>${totalTagihan}</td>
                            <td>${item.status_resep || '-'}</td>
                            <td>
                                <a href="/dokter/${item.id_rekam_medis}/edit" class="btn btn-warning btn-sm btn-action">✏️</a>
                                <form action="/data-rekam-medis/${item.id_rekam_medis}/${item.id_resep}" method="POST" style="display:inline;">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <input type="hidden" name="_token" value="${csrfToken}">
                                    <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    `;
                }).join('');

                tabelSearch.innerHTML = searchResultsHtml;
            }
            
            function generatePdf() {
                const doc = new jsPDF('l', 'mm', 'a4');
                doc.setFontSize(16);
                doc.setFont('helvetica', 'bold');
                doc.text("Data Rekam Medis", doc.internal.pageSize.getWidth() / 2, 15, { align: 'center' });

                const head = [['No', 'ID Pasien', 'Tgl Periksa', 'Nama Pasien', 'Subjective', 'Objective', 'Assessment', 'Plan', 'Obat & Signa', 'Biaya Dokter', 'Biaya Tindakan', 'Total Tagihan', 'Status']];
                const body = [];
                const tableRows = document.querySelectorAll('#table tbody tr');

                tableRows.forEach(row => {
                    if (row.querySelectorAll('td').length > 1) {
                        const cells = Array.from(row.querySelectorAll('td')).slice(0, -1); // Ambil semua sel kecuali 'Aksi'
                        body.push(cells.map(cell => cell.innerText));
                    }
                });

                doc.autoTable({
                    head: head,
                    body: body,
                    startY: 22,
                    theme: 'grid',
                    headStyles: { fillColor: [22, 160, 133], textColor: 255, fontSize: 8 },
                    bodyStyles: { fontSize: 7 }
                });

                doc.save('Data_Rekam_Medis.pdf');
            }

            function generateExcel() {
                const table = document.getElementById("table").cloneNode(true);
                // Hapus kolom 'Aksi' dari kloningan tabel sebelum diekspor
                Array.from(table.querySelectorAll('tr')).forEach(row => {
                    row.deleteCell(-1); // Hapus sel terakhir (Aksi)
                });
                
                const wb = XLSX.utils.book_new();
                const ws = XLSX.utils.table_to_sheet(table);
                XLSX.utils.book_append_sheet(wb, ws, "Data Rekam Medis");
                XLSX.writeFile(wb, "Data_Rekam_Medis.xlsx");
            }

            // Ini fungsi toggleSidebar yang mungkin Anda maksud
            // window.toggleSidebar = toggleSidebar; // Uncomment jika dipanggil dari HTML onclick
        });
    </script>
</body>
</html>