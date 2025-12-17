<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Buku Baru</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card">
          <div class="card-header">Tambah Buku Baru</div>
          <div class="card-body">

            <form action="{{ route('books.store') }}" method="POST">
              @csrf <div class="mb-3">
                <label class="form-label">Judul</label>
                <input type="text" name="judul" class="form-control" placeholder="Tambahkan judul buku" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Penulis</label>
                <input type="text" name="penulis" class="form-control" placeholder="Tambahkan penulis" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Penerbit</label>
                <input type="text" name="penerbit" class="form-control" placeholder="Tambahkan penerbit" required>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Tahun Terbit</label>
                  <input type="number" name="tahun_terbit" class="form-control" placeholder="2024" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Stok</label>
                  <input type="number" name="stok" class="form-control" value="0" required>
                </div>
              </div>

              <button type="submit" class="btn btn-primary">Simpan Buku</button>
              <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>

</body>

</html>