<?php

include "config/koneksi.php";
?>
<link rel="stylesheet" href="assets/css/style.css">

<div class="container">

if(isset($_POST['register'])){

$nama=$_POST['nama'];
$username=$_POST['username'];
$password=md5($_POST['password']);

$cek=mysqli_query(
$koneksi,
"SELECT * FROM users WHERE username='$username'"
);

if(mysqli_num_rows($cek)>0){

echo "<script>
alert('Username sudah dipakai');
</script>";

}else{

mysqli_query(
$koneksi,
"INSERT INTO users
(nama,username,password,role)

VALUES

(
'$nama',
'$username',
'$password',
'user'
)"
);

echo "<script>

alert('Register berhasil');

window.location='login.php';

</script>";

}

}

?>

<h2>Register User</h2>

<form method="POST">

Nama <br>
<input type="text" name="nama" required>

<br><br>

Username <br>
<input type="text" name="username" required>

<br><br>

Password <br>
<input type="password" name="password" required>

<br><br>

<button name="register">

Daftar

</button>

</form>

<br>

<a href="login.php">

Sudah punya akun?

Login

</a>

</div>