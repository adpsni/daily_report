<?php include '../conn.php';
$thn = date("Y");
$io = $_GET["io"];
$traksi = $_GET["traksi"];	
$max_kalibrasi = mysqli_query($conn,"SELECT count(traksi) as traksi from db_input_fuel WHERE no_io='$io' and traksi='$traksi' and year(tgl_input)='$thn' ");
while($r = mysqli_fetch_array($max_kalibrasi)) { $ke=$r['traksi']; }
echo $ke;
?>