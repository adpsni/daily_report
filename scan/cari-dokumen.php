<?php 
$db_host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "doc_dashboard";
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if(mysqli_connect_errno()){echo 'Gagal melakukan koneksi ke Daily Dashboard : '.mysqli_connect_error();}  

$f = mysqli_query($conn, "select * From db_user where fullname='".$_GET['id']."' ");
while ($r = mysqli_fetch_array($f)){$keterangan = $r['email'];}
echo $keterangan;
?>