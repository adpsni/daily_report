<?php include '../conn.php';
$kode = substr($_GET["io"],4,2);
$trs = mysqli_query($conn,"SELECT * from db_kelompok_kendaraan WHERE kode='$kode' ");
while($r = mysqli_fetch_array($trs)) { $ket = $r['ket']; }
echo $ket;
?>