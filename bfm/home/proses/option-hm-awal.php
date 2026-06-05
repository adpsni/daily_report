<?php include '../conn.php';
$io = $_GET["io"];	
$max_kalibrasi = mysqli_query($conn,"SELECT max(tgl_input) as maksimal,hm_awal from db_input_fuel WHERE no_io='$io' ");
while($r = mysqli_fetch_array($max_kalibrasi)) { $hm_awal = $r['hm_awal']; }
echo $hm_awal;
?>