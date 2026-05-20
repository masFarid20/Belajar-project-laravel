<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1>Data Mahasiswa</h1>

    <a href="/tambah" class="btn btn-primary mb-3">
        Tambah Data
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{session('success')}}
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Address</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($data as $index => $item)

            <tr>
                <td>{{$index + 1}}</td>
                <td>{{$item->Nama}}</td>
                <td>{{$item->nim}}</td>
                <td>{{$item->adress}}</td>

                <td>

                    <a href="/edit/{{$item->id}}" class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="/delete/{{$item->id}}" method="POST" class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin hapus data?')">
                            Hapus
                        </button>

                    </form>

                </td>
            </tr>

            @endforeach

        </tbody>
    </table>

</div>

</body>
</html>