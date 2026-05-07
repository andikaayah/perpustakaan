<!-- resources/views/anggota/index.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <title>Data Anggota</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        .container {
            width: 90%;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        h1 {
            color: #333;
        }

        .btn {
            text-decoration: none;
            color: white;
            background: #3490dc;
            padding: 8px 12px;
            border-radius: 5px;
        }

        .btn:hover {
            background: #2779bd;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        table th {
            background: #3490dc;
            color: white;
        }

        .btn-edit {
            background: orange;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn-delete {
            background: red;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
        }

        form {
            display: inline;
        }
    </style>

</head>
<body>

<div class="container">

    <h1>Data Anggota</h1>

    <a href="{{ route('anggota.create') }}" class="btn">
        Tambah Data
    </a>

    <table>
        <tr>
            <th>ID Anggota</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Tanggal Lahir</th>
            <th>Aksi</th>
        </tr>

        @foreach($anggota as $a)
        <tr>
            <td>{{ $a->id_anggota }}</td>
            <td>{{ $a->nama_anggota }}</td>
            <td>{{ $a->jurusan }}</td>
            <td>{{ $a->tanggal_lahir }}</td>
            <td>

                <a href="{{ route('anggota.edit', $a->id) }}"
                   class="btn-edit">
                    Edit
                </a>

                <form action="{{ route('anggota.destroy', $a->id) }}"
                      method="POST">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn-delete">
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