<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Resep</title>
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
                <h4>Dokter</h4>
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
            <div class="row g-4">
                <button class="btn  sidebar-toggler" onclick="toggleSidebar()">☰</button>

                <div class="col-md-6">
                    <div class="summary-box">
                        <h5>Total Resep obat </h5>
                        <h1>{{$totalResep}}</h1>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="summary-box">
                        <h5>Total Resep obat Hari Ini</h5>
                        <h1>{{$totalResepHariIni }}</h1>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button id="export-pdf" class="btn btn-danger me-2">Export to pdf</button>
                <button id="export-excel" class="btn btn-success me-2"> Export to excel</button>
            </div>
            <div class="table-container mt-3">
                <table id="table" class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Pasien</th>
                            <th>Tanggal Resep</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($paginatedRekamMedis as $data)
                            <tr>
                                <td>{{ $paginatedRekamMedis->firstItem() + $loop->index }}</td>
                                <td>{{ optional($data->pasien)->nama_pasien ?? 'Nama Pasien Tidak Tersedia' }}</td>
                                <td>{{ \Carbon\Carbon::parse($data->resep->tanggal_resep)->format('d-m-Y') }}</td>
                                <td>
                                    <a href="{{ route('resep.show', $data->resep->id_resep) }}"
                                        class="btn btn-info">Detail</a>
                                </td>
                            </tr>
                        @endforeach



                    </tbody>
                </table>


                <div class="d-flex justify-content-between mt-4 mr-5 ml-5">
                    <div class="d-flex justify-content-center">
                        {{ $paginatedRekamMedis->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
        <script
            src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.6/jspdf.plugin.autotable.min.js"></script>


        <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.core.min.js"
            integrity="sha512-UhlYw//T419BPq/emC5xSZzkjjreRfN3426517rfsg/XIEC02ggQBb680V0VvP+zaDZ78zqse3rqnnI5EJ6rxA=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>

        <script>
            function showNotification(message, type) {
                let notification = document.createElement('div');
                notification.classList.add('alert', `alert-${type}`);
                notification.textContent = message;
                document.body.appendChild(notification);

                setTimeout(() => {
                    notification.remove();
                }, 3000);
            }


            document.querySelector('#export-pdf').addEventListener('click', generateHorizontalPageBreak);
            function generateHorizontalPageBreak() {
                var doc = new jsPDF('l', 'mm', 'A4');

                doc.setFontSize(16);
                doc.setFont('helvetica', 'bold');
                var title = "Data Resep";
                var pageWidth = doc.internal.pageSize.getWidth();
                doc.text(title, pageWidth / 2, 15, { align: 'center' });

                var today = new Date();
                var dateStr = today.toLocaleDateString();
                doc.setFontSize(10);
                doc.setFont('helvetica', 'normal');
                doc.text("Tanggal: " + dateStr, pageWidth / 2, 22, { align: 'center' });

                var head = [
                    ['No', 'Nama Pasien', 'Tanggal Resep']
                ];

                var body = [];
                document.querySelectorAll('table tbody tr').forEach(function (row) {
                    var rowData = [];
                    row.querySelectorAll('td').forEach(function (cell, index) {
                        if (index < 11) {
                            rowData.push(cell.textContent.trim());
                        }
                    });
                    body.push(rowData);
                });

                doc.autoTable({
                    head: head,
                    body: body,
                    startY: 30,
                    theme: 'grid',
                    headStyles: {
                        fillColor: [22, 160, 133],
                        textColor: 255,
                        fontSize: 10,
                        cellPadding: 3
                    },
                    bodyStyles: {
                        fontSize: 8,
                        cellPadding: 2
                    },
                    margin: { top: 30, bottom: 20 },
                    pageBreak: 'auto',
                    didDrawPage: function (data) {

                        var str = "Page " + doc.internal.getNumberOfPages();
                        doc.setFontSize(10);
                        doc.text(str, data.settings.margin.left, doc.internal.pageSize.getHeight() - 10);
                    }
                });
                doc.save('data-resep.pdf');

            }

            document.querySelector('#export-excel').addEventListener('click', function () {
                var table = document.querySelector("#table");
                var rows = Array.from(table.querySelectorAll("tr"));

                var data = [];

                var header = Array.from(rows[0].querySelectorAll("th")).map(th => th.textContent.trim());

                header.pop();

                data.push(header);

                rows.slice(1).forEach(row => {
                    var rowData = Array.from(row.querySelectorAll("td")).map((td, index) => {
                        if (index < row.querySelectorAll("td").length - 1) {
                            return td.textContent.trim();
                        }
                    }).filter(Boolean);

                    data.push(rowData);
                });

                var wb = XLSX.utils.book_new();
                var ws = XLSX.utils.aoa_to_sheet(data);
                XLSX.utils.book_append_sheet(wb, ws, "Data resep");

                XLSX.writeFile(wb, "data-resep.xlsx");
            });
        </script>

        <script>
            function toggleSidebar() {
                const sidebar = document.querySelector('.sidebar');
                sidebar.classList.toggle('active');
            }
        </script>
</body>

</html>