<?php

include "../config/auth.php";

?>

<link rel="stylesheet" href="../assets/css/style.css">

<div class="container">

<h1>Dashboard User</h1>

<p>

Selamat datang,

<b>

<?= $_SESSION['nama']; ?>

</b>

</p>

<hr>

<div class="menu">

<a href="pinjam.php">

Status Peminjaman

</a>

<a href="../logout.php">

Logout

</a>

</div>

<h3>

Silakan cek status peminjaman buku Anda

</h3>

</div>