<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1>Tambah Data Mahasiswa</h1>

    <form action="/store" method="POST">

        @csrf

        <div class="mb-3">
            <label>Nama</label>

            <input type="text"
            name="nama"
            class="form-control">
        </div>

        <div class="mb-3">
            <label>NIM</label>

            <input type="text"
            name="nim"
            class="form-control">
        </div>

        <div class="mb-3">
            <label>Alamat</label>

            <textarea name="address"
            class="form-control"></textarea>
        </div>

        <button class="btn btn-primary">
            Simpan
        </button>

        <a href="/" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

</body>
</html>