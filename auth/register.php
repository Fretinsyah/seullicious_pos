<?php
session_start();
include "../config/koneksi.php";

if(isset($_POST['register'])){

$username = $_POST['username'];
$password = $_POST['password'];
$nama     = $_POST['nama'];
$role     = $_POST['role'];

$cek = mysqli_query($koneksi,"SELECT * FROM user WHERE username='$username'");

if(mysqli_num_rows($cek)>0){

$error = "Username sudah digunakan";

}else{

mysqli_query($koneksi,"INSERT INTO user (username,password,status) 
VALUES ('$username','$password','user')");

$success = "Register berhasil! Silakan login.";

}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Register POS</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

<style>

body{
height:100vh;
display:flex;
font-family:Segoe UI;
}

.left{
width:50%;
background:url('../upload/login_food.jpg');
background-size:cover;
background-position:center;
}

.right{
width:50%;
display:flex;
align-items:center;
justify-content:center;
background:#f8f5f0;
}

.box{
width:360px;
}

.title{
font-size:32px;
font-weight:bold;
color:#c28b3c;
}

.btn-main{
background:#c28b3c;
border:none;
}

.btn-main:hover{
background:#a8732c;
}

</style>

</head>

<body>

<div class="left"></div>

<div class="right">

<div class="box">

<h2 class="title">Register</h2>

<p>Buat akun baru</p>

<?php if(isset($error)){ ?>

<div class="alert alert-danger">
<?php echo $error ?>
</div>

<?php } ?>

<?php if(isset($success)){ ?>

<div class="alert alert-success">
<?php echo $success ?>
</div>

<?php } ?>

<form method="POST">

<div class="form-group">

<label>Nama Lengkap</label>

<input type="text" name="nama" class="form-control" required>

</div>

<div class="form-group">

<label>Username</label>

<input type="text" name="username" class="form-control" required>

</div>

<div class="form-group">

<label>Password</label>

<input type="password" name="password" class="form-control" required>

</div>

<div class="form-group">

<label>Register Sebagai</label>

<select name="role" class="form-control">

<option value="kasir">User</option>
<option value="admin">Admin / Kasir</option>

</select>

</div>

<button name="register" class="btn btn-main btn-block text-white">
Register
</button>

<p class="mt-3 text-center">

Sudah punya akun? 
<a href="login.php">Login</a>

</p>

</form>

</div>

</div>

</body>
</html>