<?php 
date_default_timezone_set('Asia/Jakarta');
//session_start();
error_reporting(E_ALL ^ E_NOTICE);
ini_set('display_errors','Off');
date_default_timezone_set('Asia/Jakarta');
$conn = mysqli_connect("localhost", "root", "", "doc_carlog");
$conn_dashboard = mysqli_connect("localhost", "root", "", "doc_dashboard");
$conn_kalibrasi = mysqli_connect("localhost", "root", "", "kalibrasi_unit");
	
if(mysqli_connect_errno()){echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();} 
if(isset($_COOKIE['fullname'])){
	$fullname		= $_COOKIE['fullname'];
	$nik_log		= $_COOKIE['nik'];
	$pengguna		= $_COOKIE['pengguna'];
	$alokasi_unit	= $_COOKIE['alokasi_unit'];
	$traksi_log		= $_COOKIE['traksi'];
	$no_io_log		= $_COOKIE['no_io'];
	$role			= $_COOKIE['role'];
	
	$q1 = mysqli_query($conn,"SELECT * from db_nama_kendaraan where no_io='$no_io_log' ");
	while ($r = mysqli_fetch_array($q1)) {$nama_kendaraan_log = $r['nama_kendaraan'];}

	$q2 = mysqli_query($conn,"SELECT zoom from db_user_hp where username='$fullname' ");
	while ($r = mysqli_fetch_array($q2)) {$zoom = $r['zoom'];}

}else{
	header("location: login");
}
	
?>