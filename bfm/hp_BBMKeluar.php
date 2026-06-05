<?php
require_once('hp_koneksi.php');

$id = $_POST["id"];
$tgl_dikeluarkan = $_POST["tgl_dikeluarkan"];
$spbu = $_POST["spbu"];
$fuel_aktual = $_POST["fuel_aktual"];
$ket_dikeluarkan = $_POST["ket_dikeluarkan"];
$user_fuel = $_POST["user_fuel"];

$cek_kode=mysqli_query($koneksi,"select * from db_input_fuel WHERE id='$id' ");

$cek=mysqli_num_rows($cek_kode);

if($cek>0){
	$input=mysqli_query($koneksi,"UPDATE db_input_fuel SET tgl_dikeluarkan = '$tgl_dikeluarkan', spbu = '$spbu',
    fuel_aktual= '$fuel_aktual', ket_dikeluarkan= '$ket_dikeluarkan', user_fuel = '$user_fuel'
    WHERE id = '$id' ");
echo "1";
}
else{
echo "2";}

?>

    