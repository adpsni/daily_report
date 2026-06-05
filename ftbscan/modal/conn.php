<?php 
if(isset($_COOKIE['user_id'])){
$db_host = "localhost";$db_user = "root";$db_pass = "";$db_name = "doc_wil5";
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if(mysqli_connect_errno()){echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();}   
date_default_timezone_set('Asia/Jakarta');
$user_id =  $_COOKIE['user_id']; 
$user_name =  $_COOKIE['user_name']; 
$qr = "select * From db_user where user='$user_name' ";
$rs = mysqli_query($conn, $qr);	
while ($bf = mysqli_fetch_array($rs)){$periode_aktif = $bf['periode']; $akses = $bf['akses'];}
}else{
    session_start();
    session_destroy();	
header("location: login.php");
}
?>