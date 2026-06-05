<?php 
if(isset($_COOKIE['pengguna'])){
$db_host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "doc_dashboard";
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if(mysqli_connect_errno()){echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();}   
$pengguna =  $_COOKIE['pengguna']; 
$user_name =  $_COOKIE['user_name'];
$fullname =  $_COOKIE['fullname']; 
$versi =  $_COOKIE['versi']; 
$akses =  $_COOKIE['user_akses'];

$qr = mysqli_query($conn,"select * From db_user where fullname='$fullname' ");
while ($bf = mysqli_fetch_array($qr)){ $email = $bf['email']; }

}else{
    session_start();
    session_destroy();
header("location: ../login.php");
}
?>