<!DOCTYPE html>
<html>
<head>
    <title>Data Jadwal</title>

    <style>
        body{
            font-family: Arial;
            background: #f4f6f9;
            padding: 20px;
        }

        .container{
            width: 90%;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td{
            border: 1px solid #ddd;
        }

        th{
            background: #007bff;
            color: white;
        }

        th, td{
            padding: 12px;
            text-align: center;
        }

        .btn{
            padding: 8px 14px;
            text-decoration: none;
            color: white;
            border-radius: 5px;
        }

        .tambah{
            background: blue;
        }

        .detail{
            background: green;
        }

        .edit{
            background: orange;
        }

        .hapus{
            background: red;
            border: none;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Data Jadwal</h1>

    <a href="{{ route('jadwal.create') }}" class="btn tambah">
        Tambah Jadwal
    </a>

    <table>
        <tr>
            <th>ID</th>
            <th>Kode MK</th>
            <th>NIDN</th>
            <th>Kelas</th>
            <th>Hari</th>
            <th>Jam</th>
            <th>Aksi</th>
        </tr>

        @foreach($jadwal as $j)
        <tr>
            <td>{{ $j->id }}</td>
            <td>{{ $j->kode_matakuliah }}</td>
            <td>{{ $j->nidn }}</td>
            <td>{{ $j->kelas }}</td>
            <td>{{ $j->hari }}</td>
            <td>{{ $j->jam }}</td>

            <td>
                <a href="{{ route('jadwal.show',$j->id) }}" class="btn detail">
                    Detail
                </a>

                <a href="{{ route('jadwal.edit',$j->id) }}" class="btn edit">
                    Edit
                </a>

                <form action="{{ route('jadwal.destroy',$j->id) }}"
                      method="POST"
                      style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button class="btn hapus">
                        Hapus
                    </button>

                </form>
            </td>
        </tr>
        @endforeach

    </table>

</div>

</body>
</html>