<?php

include "../config/auth.php";
include "../config/koneksi.php";

$id=$_SESSION['id_user'];

$data=mysqli_query(

$koneksi,

"SELECT peminjaman.*,buku.judul_buku

FROM peminjaman

JOIN buku

ON peminjaman.id_buku=buku.id_buku

WHERE peminjaman.id_user='$id'"

);

?>

<h2>Status Peminjaman Saya</h2>

<table border="1" cellpadding="10">

<tr>

<th>No</th>

<th>Buku</th>

<th>Tanggal</th>

<th>Status</th>

</tr>

<?php

$no=1;

while($d=mysqli_fetch_array($data)){

?>
<link rel="stylesheet" href="assets/css/style.css">

<div class="container">
    
<tr>

<td><?= $no++ ?></td>

<td><?= $d['judul_buku'] ?></td>

<td><?= $d['tanggal_pinjam'] ?></td>

<td><?= $d['status'] ?></td>

</tr>

<?php

}

?>

</table>

<br>

<a href="dashboard.php">

Kembali

</a>
</div>