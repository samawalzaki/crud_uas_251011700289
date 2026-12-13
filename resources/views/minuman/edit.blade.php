<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu Minuman</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm">
        <div class="card-header bg-warning">
            <h4 class="mb-0">Edit Menu Minuman</h4>
        </div>

        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('minuman.update', $minuman->id) }}"
                  method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Gambar Minuman</label>

                    <div class="mb-2">
                        <img src="{{ asset('storage/'.$minuman->gambar) }}"
                             width="120" alt="Gambar Minuman">
                    </div>

                    <input type="file" name="gambar" class="form-control" accept="image/*">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Minuman</label>
                    <input type="text" name="nama_minuman"
                           class="form-control"
                           value="{{ old('nama_minuman', $minuman->nama_minuman) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis</label>
                    <input type="text" name="jenis"
                           class="form-control"
                           value="{{ old('jenis', $minuman->jenis) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga"
                           class="form-control"
                           value="{{ old('harga', $minuman->harga) }}"
                           min="0" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ukuran</label>
                    <input type="text" name="ukuran"
                           class="form-control"
                           value="{{ old('ukuran', $minuman->ukuran) }}"
                           required>
                </div>

                <button type="submit" class="btn btn-warning">
                    Update
                </button>

                <a href="{{ route('minuman.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
