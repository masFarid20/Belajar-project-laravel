<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1>Edit Mahasiswa</h1>

    <form action="/update/{{$data->id}}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama</label>

            <input type="text"
            name="nama"
            class="form-control"
            value="{{$data->Nama}}">
        </div>

        <div class="mb-3">
            <label>NIM</label>

            <input type="text"
            name="nim"
            class="form-control"
            value="{{$data->nim}}">
        </div>

        <div class="mb-3">
            <label>Adress</label>

            <textarea name="adress"
            class="form-control">{{$data->adress}}</textarea>
        </div>

        <button class="btn btn-success">
            Update
        </button>

    </form>

</div>

</body>
</html>