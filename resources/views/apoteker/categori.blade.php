<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Kategori</title>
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
                <h4>Apoteker</h4>
                <p>Welcome, <strong>Apoteker</strong></p>
            </div>

            <div class="menu flex flex-col gap-2">
                <a href="{{ route('apoteker.dashboard') }}">
                    <i class="bi bi-calendar-check"></i> Resep Hari Ini
                </a>
                <a href="{{ route('apoteker.Dataobat') }}">
                    <i class="bi bi-capsule"></i> Data Obat
                </a>
                {{-- <a href="{{ route('apoteker.kategori') }}">
                    <i class="bi bi-collection"></i> Data Kategori Obat
                </a> --}}
                <a href="{{ route('logout') }}">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>

        </div>
        <div class="content container-fluid">
            <button class="btn  sidebar-toggler" style="width: 100%;" onclick="toggleSidebar()">☰</button>

            <div class="row g-4">
                <div class="col-md-12">
                    <div class="summary-box">
                        <h5>Total Kategori</h5>
                        <h1> <strong>{{$Kategoricount}}</strong></h1>
                    </div>
                </div>

            </div>
            <div class="mt-4">

                <script>


                    function searchTable() {
                        const input = document.getElementById('searchInput');
                        const filter = input.value.toLowerCase();

                        const table = document.getElementById('table');
                        const rows = table.getElementsByTagName('tr');

                        for (let i = 1; i < rows.length; i++) {
                            const cells = rows[i].getElementsByTagName('td');
                            let rowContainsSearchTerm = false;

                            for (let j = 0; j < cells.length; j++) {
                                const cell = cells[j];
                                if (cell) {
                                    if (cell.textContent.toLowerCase().includes(filter)) {
                                        rowContainsSearchTerm = true;
                                    }
                                }
                            }

                            rows[i].style.display = rowContainsSearchTerm ? '' : 'none';
                        }
                    }
                </script>

            </div>

            <div class="mt-4">
                <div class="col">
                    <button id="tambahObatBtn" class="btn btn-secondary">Tambah Kategori</button>
                    <button id="export-pdf" class="btn btn-danger mt-3 mb-3  me-1 ">Export to pdf</button>
                    <button id="export-excel" class="btn btn-success me-2"> Export to excel</button>

                </div>
                <!-- Form tambah obat -->
                <div id="formTambahObat" style="display: none;">
                    <form action="{{ route('kategori.simpankategori') }}" method="POST">
                        @csrf
                        <input type="text" name="nama_kategori" class="form-control mt-2" placeholder="Nama Kategori"
                            pattern="[A-Za-z\s]+" title="Hanya boleh huruf dan spasi" required>
                        <button type="submit" class="form-control mt-2 btn btn-dark">Simpan</button>
                    </form>
                </div>
            </div>
            <div class="table-container mt-3">
                <input type="text" id="searchInput" class="form-control mb-3" placeholder="Search users"
                    onkeyup="searchTable()" />
                <div style="overflow-x: auto; max-height: 400px;">

                    <table id="table" class="table table-bordered table-hover">
                        @php
                            $counter = ($datakategori->currentPage() - 1) * $datakategori->perPage();
                        @endphp

                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($datakategori as $index => $kategori)
                                <tr>
                                    <td>{{ $counter + $loop->iteration }}</td>
                                    <td>{{ $kategori->nama_kategori }}</td>
                                    <td>
                                        <a href="{{ route('edit.kategori', $kategori->id_kategori) }}"
                                            class="btn btn-warning">✏️</a>
                                        <form action="{{ route('delete.kategori', $kategori->id_kategori) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">🗑️</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between mt-4 mr-5 ml-5">


                    <nav>
                        <div class="d-flex justify-content-center">
                            {{ $datakategori->links('pagination::bootstrap-4') }}

                        </div>
                    </nav>
                </div>

            </div>





        </div>
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.6/jspdf.plugin.autotable.min.js"></script>


    <!-- Memasukkan SheetJS sebelum kode yang memanggilnya -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.core.min.js"
        integrity="sha512-UhlYw//T419BPq/emC5xSZzkjjreRfN3426517rfsg/XIEC02ggQBb680V0VvP+zaDZ78zqse3rqnnI5EJ6rxA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>

        document.querySelector('form').addEventListener('submit', function (event) {
            var submitButton = this.querySelector('button[type="submit"]');
            submitButton.disabled = true; // Menonaktifkan tombol submit
            submitButton.innerHTML = 'Sedang Mengirim...'; // Mengubah teks tombol

            // Anda bisa menambahkan logika untuk memastikan form dikirim hanya sekali
            // Jika perlu, tambahkan AJAX request atau sesuatu untuk mengirimkan data secara asynchronous
        });

        document.getElementById('tambahObatBtn').addEventListener('click', function () {
            var form = document.getElementById('formTambahObat');

            // Toggle visibility
            if (form.style.display === 'none') {
                form.style.display = 'block';
            } else {
                form.style.display = 'none';
            }
        });

        function showNotification(message, type) {
            let notification = document.createElement('div');
            notification.classList.add('alert', `alert-${type}`);
            notification.textContent = message;
            document.body.appendChild(notification);

            // Auto hide after 3 seconds
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }



        document.querySelector('#export-pdf').addEventListener('click', generateHorizontalPageBreak);


       
        function generateHorizontalPageBreak() {
            var doc = new jsPDF('l', 'mm', 'A4');

            doc.setFontSize(16);
            doc.setFont('helvetica', 'bold');
            var title = "Data Kategori";
            var pageWidth = doc.internal.pageSize.getWidth();
            doc.text(title, pageWidth / 2, 15, { align: 'center' });

            var today = new Date();
            var dateStr = today.toLocaleDateString();
            doc.setFontSize(10);
            doc.setFont('helvetica', 'normal');
            doc.text("Tanggal: " + dateStr, pageWidth / 2, 22, { align: 'center' });

            var head = [
                ['No', 'Nama']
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
            doc.save('dataKategori.pdf');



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
            XLSX.utils.book_append_sheet(wb, ws, "Data Kategori"); 

            XLSX.writeFile(wb, "Data Kategori.xlsx");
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