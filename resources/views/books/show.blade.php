<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku: {{ $book->judul }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4>Detail Informasi Buku</h4>
                </div>
                <div class="card-body">
                    <h2 class="card-title mb-3">{{ $book->judul }}</h2>
                    
                    <ul class="list-group list-group-flush mb-4">
                        <li class="list-group-item">
                            <strong>Penulis:</strong> {{ $book->penulis }}
                        </li>
                        <li class="list-group-item">
                            <strong>Penerbit:</strong> {{ $book->penerbit }}
                        </li>
                        <li class="list-group-item">
                            <strong>Tahun Terbit:</strong> {{ $book->tahun_terbit }}
                        </li>
                        <li class="list-group-item">
                            <strong>Stok Tersedia:</strong> <span class="badge bg-success">{{ $book->stok }}</span>
                        </li>
                        <li class="list-group-item">
                            <strong>Dibuat Pada:</strong> {{ $book->created_at->format('d M Y, H:i') }}
                        </li>
                    </ul>

                    <a href="{{ route('books.index') }}" class="btn btn-secondary">Kembali</a>
                    <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning">Edit Data</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>