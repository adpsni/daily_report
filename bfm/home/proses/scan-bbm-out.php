<?php include '../conn.php';
$f = mysqli_query($conn, "select * From db_input_fuel where id='".$_GET['id']."' ");
while ($r = mysqli_fetch_array($f)){$fuel_aktual = $r['fuel_aktual'];}
echo $fuel_aktual;
?>