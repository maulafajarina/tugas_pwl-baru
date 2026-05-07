<!DOCTYPE html>
<html>
<head>
    <title>Detail Jadwal</title>

    <style>
        body{
            font-family: Arial;
            background: #f4f6f9;
        }

        .container{
            width: 500px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        table{
            width: 100%;
            border-collapse: collapse;
        }

        td{
            border-bottom: 1px solid #ddd;
            padding: 12px;
        }

        td:first-child{
            font-weight: bold;
            width: 40%;
        }

        a{
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background: gray;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Detail Jadwal</h1>

    <table>

        <tr>
            <td>ID</td>
            <td>{{ $jadwal->id }}</td>
        </tr>

        <tr>
            <td>Kode Mata Kuliah</td>
            <td>{{ $jadwal->kode_matakuliah }}</td>
        </tr>

        <tr>
            <td>NIDN</td>
            <td>{{ $jadwal->nidn }}</td>
        </tr>

        <tr>
            <td>Kelas</td>
            <td>{{ $jadwal->kelas }}</td>
        </tr>

        <tr>
            <td>Hari</td>
            <td>{{ $jadwal->hari }}</td>
        </tr>

        <tr>
            <td>Jam</td>
            <td>{{ $jadwal->jam }}</td>
        </tr>

    </table>

    <a href="{{ route('jadwal.index') }}">
        Kembali
    </a>

</div>

</body>
</html>