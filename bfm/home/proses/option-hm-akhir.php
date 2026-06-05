<?php include '../conn.php';
$thn = date("Y");
$io = $_GET["io"];
$traksi = $_GET["traksi"];	
//$max_kalibrasi = mysqli_query($conn,"SELECT max(tgl_input) as maksimal, max(hm_ahir) AS hm_ahir from db_input_fuel WHERE no_io='$io' and year(tgl_input)='$thn' ");
//while($r = mysqli_fetch_array($max_kalibrasi)) { $hm_ahir = $r['hm_ahir']; }
$max_kalibrasi = mysqli_query($conn,"SELECT max(tgl_input) as maksimal from db_input_fuel WHERE no_io='$io' and traksi='$traksi' "); //and year(tgl_input)='$thn'
while($r = mysqli_fetch_array($max_kalibrasi)) { $maksimal = $r['maksimal']; 
$max_kalibrasi2 = mysqli_query($conn,"SELECT * from db_input_fuel WHERE no_io='$io' and traksi='$traksi' and tgl_input='$maksimal' ");
while($r = mysqli_fetch_array($max_kalibrasi2)) { $hm_ahir = $r['hm_ahir']; } }
echo $hm_ahir;
?>