<?php include '../conn.php';
$io = $_GET["io"];
$trs = mysqli_query($conn_carlog,"SELECT * from db_nama_kendaraan WHERE no_io='$io' ");
while($r = mysqli_fetch_array($trs)) { $kelompok = $r['kelompok']; }
echo $kelompok;
?>