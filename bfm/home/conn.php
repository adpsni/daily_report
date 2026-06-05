<?php
// session_start();
//date_default_timezone_set('Asia/Jakarta');
error_reporting(E_ALL ^ E_NOTICE);
ini_set('display_errors', 'Off');
$waktu = date('Y-m-d H:i:s', time());

$comp = gethostbyaddr($_SERVER['REMOTE_ADDR']);
if (!empty($_SERVEER['HTTP_CLIENT_IP'])) {
	$ip = $_SERVER['HTTP_CLIENT_IP'];
} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
	$ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
} else {
	$ip = $_SERVER['REMOTE_ADDR'];
}

if (isset($_SESSION['username'])) {
	$conn = mysqli_connect('localhost', 'root', '', 'kalibrasi_unit');
	if (mysqli_connect_errno()) {
		echo 'Gagal melakukan koneksi ke Database : ' . mysqli_connect_error();
	}

	$conn_carlog = mysqli_connect('localhost', 'root', '', 'doc_carlog');
	if (mysqli_connect_errno()) {
		echo 'Gagal melakukan koneksi ke Database : ' . mysqli_connect_error();
	}

	$username = $_SESSION['username'];
	$query = mysqli_query($conn, "SELECT * FROM db_user_fuel WHERE username='$username' and status='AKTIF' ") or die (mysqli_connect_error()); // Tambahkan status_aktif='Aktif'
	while ($usr = mysqli_fetch_array($query)) {
		$nama = $usr['nama'];
		$estate_user = $usr['estate'];
		$region = $usr['id_region'];
		$regionku = $usr['id_region2'];
		$traksi = $usr['traksi'];
		$spbu_user = $usr['spbu'];
		$role = $usr['role'];
		$role2 = $usr['role2'];
		$view_by = $usr['view_by'];
		$zoom_user = $usr['zoom'];
		$akses_user = $usr['akses'];
	}
} else {
	echo 'ada yang salah....';
	session_destroy();
	header('location: login.php');
}
?>