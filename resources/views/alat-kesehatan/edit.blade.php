<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Alat Kesehatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-warning">
            <h5 class="mb-0">Edit Alat Kesehatan</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('alat-kesehatan.update', $alatKesehatan->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" value="{{ $alatKesehatan->nama }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Merk</label>
                    <input type="text" name="merk" class="form-control" value="{{ $alatKesehatan->merk }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto</label><br>
                    @if($alatKesehatan->foto)
                        <img src="{{ asset('storage/'.$alatKesehatan->foto) }}" class="img-thumbnail mb-2" width="120">
                    @endif
                    <input type="file" name="foto" class="form-control">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('alat-kesehatan.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
