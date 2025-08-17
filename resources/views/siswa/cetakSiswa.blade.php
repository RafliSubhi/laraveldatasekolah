<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <h2>Data Siswa</h2>
<table class="table table-striped table-bordered">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIS</th>
        <th>Alamat</th>
    </tr>
    @foreach ($cetaksiswa as $item)
    <tr>
        <td>{{ $loop->iteration}}</td>
        <td>{{ $item->nama}}</td>
        <td>{{ $item->nis}}</td>
        <td>{{ $item->alamat}}</td>
    </tr>
    @endforeach
</table>

<script languange="javascript">
    window.print();
</script>
</body>
</html>