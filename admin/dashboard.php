<?php

include "../config/auth.php";
include "../config/koneksi.php";

$total_buku=mysqli_num_rows(
mysqli_query(
$koneksi,
"SELECT * FROM buku"
));

$total_user=mysqli_num_rows(
mysqli_query(
$koneksi,
"SELECT * FROM users WHERE role='user'"
));

$total_pinjam=mysqli_num_rows(
mysqli_query(
$koneksi,
"SELECT * FROM peminjaman"
));

?>

<link rel="stylesheet" href="../assets/css/style.css">

<div class="container">

<h1>Dashboard Admin</h1>

<p>

Selamat datang,

<b>

<?= $_SESSION['nama'] ?>

</b>

</p>

<hr>

<div class="menu">

<a href="buku.php">

Kelola Buku

</a>

<a href="peminjaman.php">

Kelola Peminjaman

</a>

<a href="../logout.php">

Logout

</a>

</div>

<div class="card">

Total Buku

<br><br>

<?= $total_buku ?>

</div>

<div class="card">

Total User

<br><br>

<?= $total_user ?>

</div>

<div class="card">

Total Peminjaman

<br><br>

<?= $total_pinjam ?>

</div>

<hr>

<h3>

Sistem Peminjaman Buku Referensi Berbasis Web

</h3>

</div>