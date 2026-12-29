<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Pendaftaran Siswa Baru</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            margin: 0;
            padding: 30px;
        }

        .container {
            width: 90%;
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #ccc;
        }

        h2 {
            text-align: center;
            color: #2457a6;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        input[type="radio"] {
            width: auto;
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background: #2457a6;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #173d78;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Formulir Pendaftaran Siswa Baru</h2>

    <form action="proses-pendaftaran-2.php" method="POST">

        <label>Nama:</label>
        <input type="text" name="nama"
               placeholder="Nama lengkap" required>

        <label>Alamat:</label>
        <textarea name="alamat" required></textarea>

        <label>Jenis Kelamin:</label>
        <input type="radio" name="jenis_kelamin"
               value="Laki-laki" required> Laki-laki

        <input type="radio" name="jenis_kelamin"
               value="Perempuan"> Perempuan

        <label>Agama:</label>
        <select name="agama" required>
            <option value="">Pilih Agama</option>
            <option value="Islam">Islam</option>
            <option value="Kristen">Kristen</option>
            <option value="Hindu">Hindu</option>
            <option value="Budha">Budha</option>
            <option value="Atheis">Atheis</option>
        </select>

        <button type="submit" name="daftar">
            Daftar Sekarang
        </button>

    </form>
</div>

</body>
</html>