<?php
require_once ('koneksifuel.php');
$ID = $_POST['ID'];


$cek_kode = mysqli_query($koneksi, "select * FROM db_request_fuel where ID='$ID' ");
$cek = mysqli_num_rows($cek_kode);

if ($cek > 0) {
	$response['kode'] = 1;
} else {
	$response['kode'] = 0;

}
?>
