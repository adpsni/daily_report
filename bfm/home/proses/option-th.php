<?php include '../conn.php';
$th = $_GET["th"];

$query = mysqli_query($conn,"SELECT * FROM db_nama_kendaraan where no_io='$th' ");
while ($r = mysqli_fetch_array($query)){ 
$thn = $r['tahun'];
//echo '<option value="'.$r['tahun'].'" >'.$r['tahun'].'</option>'; 
}
echo $thn;
?>