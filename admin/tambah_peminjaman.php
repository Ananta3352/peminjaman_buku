<?php

include "../config/auth.php";
include "../config/koneksi.php";

if(isset($_POST['simpan'])){

$user=$_POST['user'];
$buku=$_POST['buku'];
$tanggal=$_POST['tanggal'];

mysqli_query(

$koneksi,

"INSERT INTO peminjaman
(id_user,id_buku,tanggal_pinjam,status)

VALUES

('$user','$buku','$tanggal','Menunggu')"

);

header("Location:peminjaman.php");

}

$dataUser=mysqli_query(

$koneksi,

"SELECT * FROM users"

);

$dataBuku=mysqli_query(

$koneksi,

"SELECT * FROM buku
WHERE stok>0"

);

?>

<link rel="stylesheet" href="../assets/css/style.css">

<div class="container">

<h1>Tambah Peminjaman</h1>

<form method="POST">

<p>User</p>

<select name="user">

<?php

while($u=mysqli_fetch_array($dataUser)){

?>

<option value="<?= $u['id_user'] ?>">

<?= $u['nama'] ?>

</option>

<?php } ?>

</select>

<p>Buku</p>

<select name="buku">

<?php

while($b=mysqli_fetch_array($dataBuku)){

?>

<option value="<?= $b['id_buku'] ?>">

<?= $b['judul_buku'] ?>

</option>

<?php } ?>

</select>

<p>Tanggal Pinjam</p>

<input type="date" name="tanggal">

<br><br>

<button class="btn" name="simpan">

Simpan

</button>

</form>

<br>

<a href="peminjaman.php">

Kembali

</a>

</div>