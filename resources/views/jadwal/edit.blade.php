<!DOCTYPE html>
<html>
<head>
    <title>Edit Jadwal</title>

    <style>
        body{
            font-family: Arial;
            background: #f4f6f9;
        }

        .container{
            width: 400px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        input{
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
        }

        button{
            background: orange;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Edit Jadwal</h1>

    <form action="{{ route('jadwal.update',$jadwal->id) }}" method="POST">

        @csrf
        @method('PUT')

        <label>Kode Mata Kuliah</label>
        <input type="text"
               name="kode_matakuliah"
               value="{{ $jadwal->kode_matakuliah }}">

        <label>NIDN</label>
        <input type="text"
               name="nidn"
               value="{{ $jadwal->nidn }}">

        <label>Kelas</label>
        <input type="text"
               name="kelas"
               value="{{ $jadwal->kelas }}">

        <label>Hari</label>
        <input type="text"
               name="hari"
               value="{{ $jadwal->hari }}">

        <label>Jam</label>
        <input type="time"
               name="jam"
               value="{{ $jadwal->jam }}">

        <button type="submit">
            Update
        </button>

    </form>

</div>

</body>
</html>