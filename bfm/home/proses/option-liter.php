<?php include '../conn.php';
$io = $_GET["io"];
$traksi = $_GET["traksi"];	
$max_kalibrasi = mysqli_query($conn,"SELECT max(tgl_input) as maksimal,fuel1 from db_input_kalibrasi WHERE no_io='$io' and traksi='$traksi' ");
while($r = mysqli_fetch_array($max_kalibrasi)) { echo $r['fuel1']; }
echo $liter;
?>