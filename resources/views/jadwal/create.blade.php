<!DOCTYPE html>
<html>
<head>
    <title>Tambah Jadwal</title>

    <style>
        body{
            font-family: Arial;
            background: #f4f6f9;
        }

        .container{
            width: 450px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1{
            text-align: center;
            margin-bottom: 30px;
        }

        label{
            font-weight: bold;
        }

        input{
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button{
            background: blue;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        a{
            text-decoration: none;
        }

        .error{
            color: red;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Tambah Jadwal</h1>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('jadwal.store') }}" method="POST">

        @csrf

        <label>Kode Mata Kuliah</label>
        <input type="text" name="kode_matakuliah">

        <label>NIDN</label>
        <input type="text" name="nidn">

        <label>Kelas</label>
        <input type="text" name="kelas">

        <label>Hari</label>
        <input type="text" name="hari">

        <label>Jam</label>
        <input type="time" name="jam">

        <button type="submit">
            Simpan
        </button>

    </form>

    <br>

    <a href="{{ route('jadwal.index') }}">
        Kembali
    </a>

</div>

</body>
</html>