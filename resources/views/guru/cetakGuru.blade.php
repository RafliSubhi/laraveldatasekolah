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
    <h2>Data Guru</h2>
<table class="table table-striped table-bordered">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIP</th>
        <th>JenisKelamin</th>
        <th>Alamat</th>
        <th>Email</th>
        <th>IdMapel</th>
    </tr>
    @foreach ($cetakguru as $item)
    <tr>
        <td>{{ $loop->iteration}}</td>
        <td>{{ $item->nama}}</td>
        <td>{{ $item->nip}}</td>
        <td>{{ $item->jeniskelamin}}</td>
        <td>{{ $item->alamat}}</td>
        <td>{{ $item->email}}</td>
        <td>{{ $item->idmapel}}</td>
    </tr>
    @endforeach
</table>

<script languange="javascript">
    window.print();
</script>
</body>
</html>