<?php
require_once ('koneksi.php');

$id = $_POST['id'];

$cek_kode = mysqli_query($koneksi, "select * FROM db_carlog_driver where id='$id'");
$cek = mysqli_num_rows($cek_kode);

if ($cek > 0) {
	$response['kode'] = 1;
} else {
    $response['kode'] = 0;
}
?>
