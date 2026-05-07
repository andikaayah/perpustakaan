<!-- resources/views/anggota/create.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Anggota</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            padding: 20px;
        }

        .container {
            width: 50%;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        h1 {
            color: #333;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            margin-top: 15px;
            padding: 10px 15px;
            border: none;
            background: #38c172;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #2d995b;
        }

        .btn-back {
            background: #3490dc;
            text-decoration: none;
            padding: 10px 15px;
            color: white;
            border-radius: 5px;
        }
    </style>

</head>
<body>

<div class="container">

    <h1>Tambah Anggota</h1>

    <form action="{{ route('anggota.store') }}"
          method="POST">

        @csrf

        <input type="text"
               name="id_anggota"
               placeholder="ID Anggota">

        <input type="text"
               name="nama_anggota"
               placeholder="Nama Anggota">

        <input type="text"
               name="jurusan"
               placeholder="Jurusan">

        <input type="date"
               name="tanggal_lahir">

        <button type="submit">
            Simpan
        </button>

        <a href="{{ route('anggota.index') }}"
           class="btn-back">
            Kembali
        </a>

    </form>

</div>

</body>
</html>