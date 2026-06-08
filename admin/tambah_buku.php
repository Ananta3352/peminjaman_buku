<?php
include "../config/auth.php";
include "../config/koneksi.php";
?>
<link rel="stylesheet" href="assets/css/style.css">

<div class="container">
    
if(isset($_POST['simpan'])){

    $judul = $_POST['judul_buku'];
    $penulis = $_POST['penulis'];
    $stok = $_POST['stok'];

    mysqli_query($koneksi,
        "INSERT INTO buku(judul_buku, penulis, stok)
         VALUES('$judul','$penulis','$stok')");

    header("Location: buku.php");
}
?>

<h2>Tambah Buku</h2>

<form method="POST">

    Judul Buku <br>
    <input type="text" name="judul_buku" required>
    <br><br>

    Penulis <br>
    <input type="text" name="penulis" required>
    <br><br>

    Stok <br>
    <input type="number" name="stok" required>
    <br><br>

    <button type="submit" name="simpan">
        Simpan
    </button>

</form>

<br>
<a href="buku.php">Kembali</a>
</div>