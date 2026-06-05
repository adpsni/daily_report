<?php 
$koneksi =mysqli_connect("localhost","root","","doc_carlog");

//cek koneksi
if (mysqli_connect_error()){
	echo "Konksi database gagal :". mysqli_connect_error();
} 
?>