<?php

include "../config/auth.php";
include "../config/koneksi.php";

$id=$_GET['id'];

$data=mysqli_fetch_array(

mysqli_query(

$koneksi,

"SELECT * FROM peminjaman
WHERE id_pinjam='$id'"

)

);

mysqli_query(

$koneksi,

"UPDATE peminjaman
SET status='Dikembalikan'

WHERE id_pinjam='$id'"

);

mysqli_query(

$koneksi,

"UPDATE buku
SET stok=stok+1

WHERE id_buku='".$data['id_buku']."'"

);

header("Location:peminjaman.php");

?>