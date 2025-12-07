<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>laravel_leonard3368</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <div class="container">
    <table class="table">
    <thead>
    <tr>
        <th scope="col">ID</th>
        <th scope="col">Nama Rumah Sakit</th>
        <th scope="col">Alamat</th>
        <th scope="col">Email</th>
        <th scope="col">Telepon</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($data as $rs)
    <tr id="row-{{ $rs->id }}">
        <td>{{ $rs->id }}</td>
        <td>{{ $rs->nama }}</td>
        <td>{{ $rs->alamat }}</td>
        <td>{{ $rs->email }}</td>
        <td>{{ $rs->telepon }}</td>
        <td>
            <button class="btn btn-danger btn-sm delete-btn" onclick="deleteRs({{ $rs->id }})" >
                Delete
            </button>
        </td>
    </tr>
    @endforeach
    </tbody>
    </table>
    <table class="table mt-10">
    <thead>
    <tr>
        <th scope="col">ID</th>
        <th scope="col">Nama Pasien</th>
        <th scope="col">Alamat</th>
        <th scope="col">Telepon</th>
        <th scope="col">ID Rumah Sakit</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($data as $ps)
    <tr id="row-{{ $ps->id }}">
        <td>{{ $ps->id }}</td>
        <td>{{ $ps->nama }}</td>
        <td>{{ $ps->alamat }}</td>
        <td>{{ $ps->telepon }}</td>
        <td>{{ $ps->id_rs }}</td>
        <td>
            <button class="btn btn-danger btn-sm delete-btn" onclick="deletePs({{ $ps->id }})" >
                Delete
            </button>
        </td>
    </tr>
    @endforeach
    </tbody>
    </table>
    </div>

    <script type="text/javascript">
        function deleteRs(id){
            console.log(id)
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })
            $.ajax({
                url: '/rumahsakit/'+id,
                type: 'DELETE',
                success:()=>{
                    alert('deleted')
                },
                error: ()=>{
                    alert('not deleted')
                }
            })
        }
    </script>
</body>
</html>
