<?php include '../conn.php';
$tgl = date("Y-m-d", time());
$id = $_GET["id"];
$spbu = $_GET["spbu"];
$bbm = $_GET["bbm"];
$ket = $_GET["ket"];
mysqli_query($conn,"UPDATE db_input_fuel set tgl_dikeluarkan='$tgl', spbu='$spbu', fuel_aktual='$bbm', ket_dikeluarkan='$ket', user_fuel='$username', comp_fuel='$comp', ip_fuel='$ip' where id='$id' ");
	

?>