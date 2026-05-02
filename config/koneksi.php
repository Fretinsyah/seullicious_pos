<?php

$host="localhost";
$user="root";
$password="";
$db="seullicious_pos";

$koneksi=mysqli_connect($host,$user,$password,$db);

if(!$koneksi){
die("Koneksi gagal");
}

?>