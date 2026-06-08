<?php

include "../config/auth.php";
include "../config/koneksi.php";

$id=$_GET['id'];

$data=mysqli_fetch_array(

mysqli_query(

$koneksi,

"SELECT * FROM buku WHERE id_buku='$id'"

)

);

if(isset($_POST['update'])){

$judul=$_POST['judul_buku'];
$penulis=$_POST['penulis'];
$stok=$_POST['stok'];

mysqli_query(

$koneksi,

"UPDATE buku SET

judul_buku='$judul',

penulis='$penulis',

stok='$stok'

WHERE id_buku='$id'"

);

header("Location:buku.php");

}

?>

<link rel="stylesheet" href="assets/css/style.css">

<div class="container">

<h2>Edit Buku</h2>

<form method="POST">

Judul Buku

<input type="text"
name="judul_buku"
value="<?= $data['judul_buku'] ?>"
required>

Penulis

<input type="text"
name="penulis"
value="<?= $data['penulis'] ?>"
required>

Stok

<input type="number"
name="stok"
value="<?= $data['stok'] ?>"
required>

<button type="submit" name="update">

Update Buku

</button>

</form>

<br>

<a href="buku.php">

Kembali

</a>

</div>