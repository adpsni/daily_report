<?php include '../conn.php';
$io = $_GET["io"];
$traksi = $_GET["traksi"];	
$max_kalibrasi = mysqli_query($conn,"SELECT max(tgl_input) as maksimal from db_input_kalibrasi WHERE no_io='$io' and traksi='$traksi' ");
while($r = mysqli_fetch_array($max_kalibrasi)) { $maksimal = $r['maksimal']; 
$max_kalibrasi2 = mysqli_query($conn,"SELECT * from db_input_kalibrasi WHERE no_io='$io' and traksi='$traksi' and tgl_input='$maksimal' ");
while($r = mysqli_fetch_array($max_kalibrasi2)) { $rasio = $r['rasio_bbm']; } }
echo round($rasio,2);
?>