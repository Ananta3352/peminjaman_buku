<?php
include "../config/auth.php";
include "../config/koneksi.php";
?>

<link rel="stylesheet" href="../assets/css/style.css">

<div class="container">

<h2>Data Buku</h2>

<a href="tambah_buku.php">+ Tambah Buku</a>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Judul Buku</th>
        <th>Penulis</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

<?php

$no = 1;
$data = mysqli_query($koneksi, "SELECT * FROM buku");

while($row = mysqli_fetch_assoc($data)) {

?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['judul_buku']; ?></td>
    <td><?= $row['penulis']; ?></td>
    <td><?= $row['stok']; ?></td>

    <td>
        <a href="edit_buku.php?id=<?= $row['id_buku']; ?>">Edit</a>
        |
        <a href="hapus_buku.php?id=<?= $row['id_buku']; ?>">
            Hapus
        </a>
    </td>
</tr>

<?php } ?>

</table>

<br>
<a href="dashboard.php">Kembali</a>
</div>