<?php
require_once('koneksiworkshop.php');

$id					= $_POST["id"];
$tgl_transaksi		= date('Y-m-d H:i:s', strtotime($_POST["tgl_transaksi"]));
$user				= $_POST["user"];
$traksi				= $_POST["traksi"];
$lokasi				= $_POST["lokasi"];
$no_io				= $_POST["no_io"];
$nik				= $_POST["nik"];
$driver				= $_POST["driver"];
$kerusakan			= $_POST["kerusakan"];
$jenis_kerusakan	= $_POST["jenis_kerusakan"];
$deskripsi			= $_POST["deskripsi"];
$gps				= $_POST["gps"];
$apk_versi			= $_POST["apk_versi"];

$bkg = mysqli_connect('localhost', 'root', '', 'db_workshop');
$query = mysqli_query($bkg, "SELECT * FROM mst_kerusakan where kerusakan='$kerusakan' ");
while ($r = mysqli_fetch_array($query)) {
	$id_kerusakan = $R['id'];
}

if( mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tbl_booking_service where id_booking='$id' and status='' ")) == 1){
	$type = 'UPDATE tbl_booking_service ';
	$inid = '';
	$where = "where id_booking='$id' ";
	$pesan = "Data berhasil diupdate";
} else if( mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tbl_booking_service where id_booking='$id' ")) == 0){
	$type = 'INSERT INTO tbl_booking_service ';
	$inid = "id_booking='$id', ";
	$where = '';	
	$pesan = "Data berhasil disimpan";
}	
mysqli_query($koneksi," $type set 
	$inid 
	tgl_booking='$tgl_transaksi',	
	lokasi='$lokasi',
	traksi='$traksi',
	no_io='$no_io',
	nik='$nik',
	nama='$driver',
	id_kerusakan='$id_kerusakan',
	kerusakan='$kerusakan',
	jenis_kerusakan='$jenis_kerusakan',
	deskripsi='$deskripsi',	
	user='$user',
	gps='$gps',
	apk_versi='$apk_versi'
	$where 
");
echo $pesan;