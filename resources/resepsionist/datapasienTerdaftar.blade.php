<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Pasien Terdaftar</title>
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

        .sidebar a:hover {
            background-color: #495057;
        }



        .status-box {
            border: 1px solid #ccc;
            text-align: center;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.20);
            background-color: #fff;



            /* Makes each box take equal space */
            background-color: #f8f9fa;
            text-align: center;
            margin-right: 10px;
        }

        .table-responsive {
            overflow: auto;
            height: 60vh;
        }

        /* Custom styles for responsive sidebar */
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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if (session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: 'Execution Successfully',
                confirmButtonText: 'OK',
            });
        });
    </script>
@endif
@if (session('errorr'))
    <div class="alert alert-danger">
        {{ session('errorr') }}
    </div>
@endif

<body class="bg-light">
    <div class="d-flex flex-column flex-lg-row">
        <button class="btn  sidebar-toggler" onclick="toggleSidebar()">☰</button>
        <div class="sidebar bg-primary text-white pt-4" style="width: 250px; height: 100vh;
            background: linear-gradient(135deg, #1e3c72, #2a5298); 
">

            <div class="logo  flex flex-col justify-center items-center text-center">
                <img src="{{ asset('assets/img/lgoo2.png') }}" width="180px" alt="Deskripsi Gambar">
                <h4 class="text-center">Data Pasien Terdaftar</h4>
                <p class="text-center">Welcome, <strong>Resepsionis</strong></p>
            </div>

            <a href="{{ route('resepsionist.dashboard') }}" class="d-block text-white py-3 px-3 text-decoration-none">
                <i class="bi bi-person-plus me-2"></i> Pendaftaran Pasien
            </a>
            <a href="{{ route('datapasien-terdaftar') }}" class="d-block text-white py-3 px-3 text-decoration-none">
                <i class="bi bi-people me-2"></i> Data Pasien Terdaftar
            </a>
            <a href="{{ route('logout') }}" class="d-block text-white py-3 px-3 text-decoration-none">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </div>
        <div class="content flex-grow-1 p-4">
            <h3><strong>Kelola Data Pasien Terdaftar</strong></h3>
            <p>Kelola Data Pasien Terdaftar di sini.</p>

            <!-- Status Boxes -->
            <div class="row mb-3">
                <div class="col-12 col-md-4 mb-3">
                    <div class="card bg-light text-center p-3 status-box">
                        <h5>Total Pasien</h5>
                        <p>{{ $allcount }}</p>
                    </div>
                </div>
                <div class="col-12 col-md-4 mb-3">
                    <div class="card bg-light text-center p-3 status-box">
                        <h5>Pasien Bulan Ini</h5>
                        <p>{{ $pasienBulanIni }}</p>
                    </div>
                </div>
                <div class="col-12 col-md-4 mb-3">
                    <div class="card bg-light text-center p-3 status-box">
                        <h5>Pasien Hari Ini</h5>
                        <p>{{ $pasienHariIni }}</p>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <button id="export-pdf" class="btn btn-danger me-2">Export to pdf</button>
                <button class="btn btn-success">Export to excel</button>
            </div>

            <!-- Tabel Pasien -->
            <div class="table-responsive">
                <div class="input-group">
                    <input type="text" id="searchInput" class="form-control" placeholder="Cari bedasarkan id pasien">
                    <button class="btn btn-primary" onclick="performSearch()">🔍 Search</button>
                </div>
                <table id="table" class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID Pasien</th>
                            <th>Nama Pasien</th>
                            <th>Tanggal Lahir</th>
                            <th>Jenis Kelamin</th>
                            <th>Pekerjaan</th>
                            <th>No Telepon</th>
                            <th>Alamat</th>
                            <th>Dibuat Pada</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tabelSearch">
                        @foreach ($datapasienTerdaftar as $pasien)
                            <tr>
                                <td>{{ $pasien->id_pasien }}</td>
                                <td>{{ $pasien->nama_pasien }}</td>
                                <td>{{ $pasien->tanggal_lahir }}</td>
                                <td>{{ $pasien->jenis_kelamin }}</td>
                                <td>{{ $pasien->pekerjaan }}</td>
                                <td>{{ $pasien->no_telp }}</td>
                                <td>{{ $pasien->alamat }}</td>
                                <td>{{ $pasien->created_at }}</td>
                                <td>
                                    <a href="{{ route('edit.pasien', ['id_pasien' => $pasien->id_pasien]) }}"
                                        class="btn btn-warning btn-sm">✏️</a>
                                    <form action="{{ route('delete.pasien', ['id_pasien' => $pasien->id_pasien]) }}"
                                        method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div id="binaryTime"></div>
                <div id="linearTime"></div>
            </div>

            <div class="d-flex justify-content-center">
                {{ $datapasienTerdaftar->links('pagination::bootstrap-4') }}
            </div>

        </div>
    </div>
    <script type="text/javascript">
        let DataPasien = <?php echo json_encode($data); ?>;
        console.log("DataPasien:", DataPasien);

        DataPasien.sort((a, b) => {
            let aId = a.id_pasien ? a.id_pasien.toLowerCase() : "";
            let bId = b.id_pasien ? b.id_pasien.toLowerCase() : "";
            return aId.localeCompare(bId);
        });

        function binarySearch(arr, term) {
            let low = 0;
            let high = arr.length - 1;
            const processedTerm = term.toLowerCase();

            while (low <= high) {
                let mid = Math.floor((low + high) / 2);
                let idPasien = arr[mid].id_pasien ? arr[mid].id_pasien.toLowerCase() : "";

                console.log(`Checking mid index ${mid}: ${idPasien}`);

                if (idPasien === processedTerm) {
                    return arr[mid];
                } else if (idPasien < processedTerm) {
                    low = mid + 1;
                } else {
                    high = mid - 1;
                }
            }
            return null;
        }

        function performSearch() {
            const searchTerm = document.getElementById("searchInput").value.trim();
            var baseUrl = "{{ url('/') }}";

            if (!searchTerm) {
                alert("Please enter a search term");
                return;
            }

            document.getElementById("tabelSearch").innerHTML = '';

            const startBinary = performance.now();
            const binaryResult = binarySearch(DataPasien, searchTerm);
            const endBinary = performance.now();
            const binaryTime = endBinary - startBinary;
            document.getElementById("binaryTime").innerText = `Binary Search Time: ${binaryTime.toFixed(2)}ms`;
            console.log(`Binary Search Time: ${binaryTime.toFixed(2)}ms`);

            if (binaryResult) {
                console.log(`Found: ${JSON.stringify(binaryResult)} (Binary Search)`);
            } else {
                console.log("Not Found (Binary Search)");
            }

            const filteredData = binaryResult ? [binaryResult] : [];

            const searchResults = filteredData.map(item => `
            <tr>
                <td>${item.id_pasien}</td>
                <td>${item.nama_pasien}</td>
                <td>${item.tanggal_lahir}</td>
                <td>${item.jenis_kelamin}</td>
                <td>${item.pekerjaan}</td>
                <td>${item.no_telp}</td>
                <td>${item.alamat}</td>
                <td>${new Date(item.created_at).toLocaleString()}</td>
                <td>
                <a href="${baseUrl}/pasien/${item.id_pasien}/edit" class="btn btn-warning btn-sm">✏️</a>
<form action="${baseUrl}/pasien/${item.id_pasien}" method="POST" style="display:inline;">
    <input type="hidden" name="_method" value="DELETE">
    <input type="hidden" name="_token" value="{{ csrf_token() }}">
    <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
</form>

                </td>
            </tr>
        `).join('');

            if (!searchResults) {
                document.getElementById("tabelSearch").innerHTML = '<tr><td colspan="9">Data tidak ditemukan</td></tr>';
            } else {
                document.getElementById("tabelSearch").innerHTML += searchResults;
            }
        }
    </script>



    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.6/jspdf.plugin.autotable.min.js"></script>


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
            var title = "Data Pasien Terdaftar";
            var pageWidth = doc.internal.pageSize.getWidth();
            doc.text(title, pageWidth / 2, 15, { align: 'center' });

            var today = new Date();
            var dateStr = today.toLocaleDateString();
            doc.setFontSize(10);
            doc.setFont('helvetica', 'normal');
            doc.text("Tanggal: " + dateStr, pageWidth / 2, 22, { align: 'center' });

            var head = [
                ['ID Pasien', 'Nama Pasien', 'Tanggal Lahir', 'Jenis Kelamin', 'Pekerjaan', 'No Telepon', 'Alamat', 'Dibuat Pada']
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
            doc.save('datapasien.pdf');


        }


        document.querySelector('.btn-success').addEventListener('click', function () {
            var table = document.querySelector('table');
            var rows = Array.from(table.querySelectorAll('tr'));

            var data = [];

            var header = Array.from(rows[0].querySelectorAll('th')).map(function (headerCell) {
                return headerCell.textContent.trim();
            });

            header.pop();

            data.push(header);

            rows.slice(1).forEach(function (row) {
                var cells = Array.from(row.querySelectorAll('td')).map(function (cell) {
                    return cell.textContent.trim();
                });

                cells.pop();

                data.push(cells);
            });

            var wb = XLSX.utils.book_new();
            var ws = XLSX.utils.aoa_to_sheet(data);
            XLSX.utils.book_append_sheet(wb, ws, 'Data Pasien');

            XLSX.writeFile(wb, 'Data_Pasien.xlsx');
        });
    </script>
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('show');
        }
    </script>


</body>

</html>