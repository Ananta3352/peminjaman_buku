<?php
include "../config/auth.php";
include "../config/koneksi.php";

$data=mysqli_query(

$koneksi,

"SELECT peminjaman.*, users.nama, buku.judul_buku
FROM peminjaman
JOIN users ON peminjaman.id_user=users.id_user
JOIN buku ON peminjaman.id_buku=buku.id_buku"

);

?>

<link rel="stylesheet" href="../assets/css/style.css">

<div class="container">

<h1>Data Peminjaman</h1>

<a class="btn" href="tambah_peminjaman.php">

+ Tambah Peminjaman

</a>

<br><br>

<table>

<tr>

<th>No</th>
<th>User</th>
<th>Buku</th>
<th>Tanggal Pinjam</th>
<th>Status</th>
<th>Aksi</th>

</tr>

<?php

$no=1;

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $d['nama'] ?></td>

<td><?= $d['judul_buku'] ?></td>

<td><?= $d['tanggal_pinjam'] ?></td>

<td><?= $d['status'] ?></td>

<td>

<?php

if($d['status']=="Menunggu"){

?>

<a href="setujui.php?id=<?= $d['id_pinjam'] ?>">

Setujui

</a>

|

<a href="pengembalian.php?id=<?= $d['id_pinjam'] ?>">

Kembalikan

</a>

<?php

}

elseif($d['status']=="Disetujui"){

?>

<a href="pengembalian.php?id=<?= $d['id_pinjam'] ?>">

Kembalikan

</a>

<?php

}

else{

echo "-";

}

?>

</td>

</tr>

<?php } ?>

</table>

<br>

<a href="dashboard.php">

Kembali

</a>

</div>