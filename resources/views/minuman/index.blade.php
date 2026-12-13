<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Minuman - Menu Minuman</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

    <style>
        body {
            min-height: 100vh;
            background:
                linear-gradient(rgba(255,255,255,.40), rgba(255,255,255,.40)),
                url("{{ asset('images/login-bg.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .sidebar {
            min-height: 100vh;
            background: #263449;
            color: white;
            padding: 25px 15px;
        }

        .sidebar h4 {
            color: white;
            font-weight: bold;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #ddd;
            text-decoration: none;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #d97706;
            color: white;
        }

        .content {
            padding: 30px;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            background: rgba(255,255,255,.95);
        }

        .table thead th {
            background: #263449;
            color: white;
        }

        .gambar-minuman {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 6px;
        }

        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
            }

            .content {
                padding: 20px 12px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar">

            <h4>MENU ADMIN</h4>

            <a href="{{ route('minuman.index') }}" class="active">
                Data Minuman
            </a>

            <a href="{{ route('admin.index') }}">
                Data Admin
            </a>

            <hr>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger w-100">
                    Logout
                </button>
            </form>

        </div>

        <!-- CONTENT -->
        <div class="col-md-10 content">

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

                <div>
                    <h3 class="fw-bold">Data Menu Minuman</h3>
                    <p class="text-secondary">
                        Kelola data menu minuman website.
                    </p>
                </div>

                <div>
                    <a href="{{ route('minuman.pdf') }}" class="btn btn-danger">
                        Export PDF
                    </a>

                    <a href="{{ route('minuman.create') }}" class="btn btn-warning">
                        Tambah Minuman
                    </a>
                </div>

            </div>

            <!-- NOTIFIKASI -->
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- TABEL MINUMAN -->
            <div class="card p-4">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle"
                           id="tabelMinuman">

                        <thead>
                            <tr>
                                <th>ID Minuman</th>
                                <th>Gambar</th>
                                <th>Nama Minuman</th>
                                <th>Jenis</th>
                                <th>Harga</th>
                                <th>Ukuran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($minumans as $minuman)
                                <tr>

                                    <td>{{ $minuman->id }}</td>

                                    <td>
                                        <img
                                            src="{{ asset('storage/'.$minuman->gambar) }}"
                                            class="gambar-minuman"
                                            alt="Gambar Minuman">
                                    </td>

                                    <td>{{ $minuman->nama_minuman }}</td>

                                    <td>{{ $minuman->jenis }}</td>

                                    <td>
                                        Rp {{ number_format($minuman->harga, 0, ',', '.') }}
                                    </td>

                                    <td>{{ $minuman->ukuran }}</td>

                                    <td>
                                        <a href="{{ route('minuman.edit', $minuman->id) }}"
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('minuman.destroy', $minuman->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus data minuman ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>

                                        </form>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>

                    </table>

                </div>

            </div>

        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function () {
        $('#tabelMinuman').DataTable({
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Selanjutnya"
                },
                zeroRecords: "Data tidak ditemukan",
                emptyTable: "Belum ada data minuman"
            }
        });
    });
</script>

</body>
</html>
