<?php
require_once ('koneksifuel.php');
$ID = $_POST['ID'];
$USER_ID = $_POST['USER_ID'];
$DATE_CREATE = $_POST['DATE_CREATE'];
$DATE = $_POST['DATE'];
$CODE_IO = $_POST['CODE_IO'];
$CODE_NIK = $_POST['CODE_NIK'];
$CODE_DRIVER = $_POST['CODE_DRIVER'];
$CODE_REGION = $_POST['CODE_REGION'];
$CODE_TRAKSI = $_POST['CODE_TRAKSI'];
$FIRST_HM = $_POST['FIRST_HM'];
$LAST_HM = $_POST['LAST_HM'];
$FUEL_REQUEST = $_POST['FUEL_REQUEST'];
$CODE_ESTATE = $_POST['CODE_ESTATE'];
$FOTO_KM = $_POST['FOTO_KM'];
$REMARKS = $_POST['REMARKS'];
$GPS = $_POST['GPS'];
$APK_VERSI = $_POST['APK_VERSI'];


$CODE_GROUP = substr($_POST['CODE_IO'],4,2);


$cek_kode = mysqli_query($koneksi, "select * FROM db_request_fuel where ID='$ID' ");
$cek = mysqli_num_rows($cek_kode);

if ($cek > 0) {
	echo 'Data sudah ada';
} else {
	$input = mysqli_query($koneksi, "INSERT INTO db_request_fuel set 
	ID='$ID', 
	USER_ID='$USER_ID', 
	DATE_CREATE='$DATE_CREATE',
    DATE='$DATE', 
	CODE_IO='$CODE_IO', 
	CODE_GROUP='$CODE_GROUP', 
	CODE_NIK='$CODE_NIK',  
	CODE_DRIVER='$CODE_DRIVER', 
	CODE_REGION='$CODE_REGION', 
	CODE_TRAKSI='$CODE_TRAKSI',
    FIRST_HM='$FIRST_HM', 
	LAST_HM='$LAST_HM', 
	FUEL_REQUEST='$FUEL_REQUEST', 
	CODE_ESTATE='$CODE_ESTATE', 
	FOTO_KM='$FOTO_KM', 
	REMARKS='$REMARKS', 
	GPS='$GPS', 
	APK_VERSI='$APK_VERSI' ");

	if ($input) {
		echo 'Data berhasil disimpan';
	}
}
?>
