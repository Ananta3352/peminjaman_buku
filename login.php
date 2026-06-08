```php
<?php

session_start();

include "config/koneksi.php";

if(isset($_POST['login'])){

$username=$_POST['username'];

$password=md5($_POST['password']);

$query=mysqli_query(

$koneksi,

"SELECT * FROM users
WHERE username='$username'
AND password='$password'"

);

if(mysqli_num_rows($query)>0){

$data=mysqli_fetch_assoc($query);

$_SESSION['id_user']=$data['id_user'];

$_SESSION['nama']=$data['nama'];

$_SESSION['role']=$data['role'];

if($data['role']=="admin"){

header("Location: admin/dashboard.php");

}else{

header("Location: user/dashboard.php");

}

}else{

echo "<script>alert('Username atau Password salah')</script>";

}

}

?>

<link rel="stylesheet" href="assets/css/style.css">

<div class="container">

<h1>Login</h1>

<form method="POST">

<p>Username</p>

<input type="text"
name="username"
required>

<p>Password</p>

<input type="password"
name="password"
required>

<br>

<button
type="submit"
name="login">

Login

</button>

</form>

<br>

<a href="register.php">

Belum punya akun?

Register

</a>

</div>
```
