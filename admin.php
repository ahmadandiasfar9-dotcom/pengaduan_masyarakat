<?php
include 'koneksi.php';
$data = mysqli_query($koneksi, "SELECT * FROM pengaduan ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Pengaduan</title>
</head>
<body>
<h2>Data Pengaduan</h2>

<table border="1" cellpadding="8">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Laporan</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php $no=1; foreach($data as $row): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['nama'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['laporan'] ?></td>
    <td><?= $row['status'] ?></td>
    <td>
        <form action="update_status.php" method="post">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <select name="status">
                <option>Baru</option>
                <option>Diproses</option>
                <option>Selesai</option>
            </select>
            <button type="submit">Update</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>

</table>
</body>
</html>
