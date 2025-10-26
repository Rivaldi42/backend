<!DOCTYPE html>
<html>
<head>
    <title>Formulir Pendaftaran Siswa Baru | SMK Coding</title>
</head>
<body>
    <header>
        <h3>Formulir Pendaftaran</h3>
    </header>

    <form action="proses-daftar.php" method="POST">
        <p>
            <label>Nama: </label>
            <input type="text" name="nama" required>
        </p>
        <p>
            <label>Alamat: </label>
            <textarea name="alamat" required></textarea>
        </p>
        <p>
            <label>Jenis Kelamin: </label>
            <label><input type="radio" name="jenis_kelamin" value="Laki-laki" required> Laki-laki</label>
            <label><input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan</label>
        </p>
        <p>
            <label>Agama: </label>
            <select name="agama" required>
                <option>Islam</option>
                <option>Kristen</option>
                <option>Hindu</option>
                <option>Buddha</option>
                <option>Konghucu</option>
            </select>
        </p>
        <p>
            <input type="submit" value="Daftar" name="daftar">
        </p>
    </form>
</body>
</html>
