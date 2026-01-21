<!DOCTYPE html>
<html>
<head>
    <title>Pengaduan Masyarakat</title>
</head>
<body>
    <h2>Form Pengaduan Masyarakat</h2>

    <form action="simpan.php" method="post">
        <label>Nama</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Email</label><br>
        <input type="email" name="email" required><br><br>

        <label>Isi Pengaduan</label><br>
        <textarea name="laporan" required></textarea><br><br>

        <button type="submit">Kirim Pengaduan</button>
    </form>
</body>
</html>
