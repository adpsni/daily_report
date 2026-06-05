<?php include '../conn.php';
$fn = mysqli_query($conn, "select * From db_input_fuel where id='".$_GET['id']."' ");
while ($r = mysqli_fetch_array($fn)){$nik = $r['nik'];}

$f = mysqli_query($conn, "select * From db_master_karyawan where nik='$nik' ");
while ($r = mysqli_fetch_array($f)){$nama = $r['nama'];}
echo $nama;
?>