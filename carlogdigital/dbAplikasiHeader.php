<?php
require_once ('koneksi.php');

$id_header = $_POST['id_header'];
$user = $_POST['user'];
$tgl_transaksi = date('Y-m-d H:i:s', strtotime($_POST['tgl_transaksi']));
$tgl = date('Y-m-d', strtotime($_POST['tgl']));
$traksi = $_POST['traksi'];
$id_area = $_POST['id_area'];
$id_region = $_POST['id_region'];
$id_lokasi = $_POST['id_lokasi'];
$no_io = $_POST['no_io'];
$nik = $_POST['nik'];
$driver = $_POST['driver'];
$nik_helper = $_POST['nik_helper'];
$nama_helper = $_POST['nama_helper'];
$hm_awal = $_POST['hm_awal'];
$hm_ahir = $_POST['hm_ahir'];
$total_hm = $_POST['total_hm'];
$jam_awal = $_POST['jam_awal'];
$jam_ahir = $_POST['jam_ahir'];
$total_jam = $_POST['total_jam'];
$luas = $_POST['luas'];
$trip = $_POST['trip'];
$dosis = $_POST['dosis'];
$tonase = $_POST['tonase'];
$estate = $_POST['estate'];
$divisi = $_POST['divisi'];
$blok = $_POST['blok'];
$status = $_POST['status'];

$input = mysqli_query($koneksi, "INSERT INTO db_ehs_aplikasi_header set 
	id_header='$id_header',
	user='$user',
	tgl_transaksi='$tgl_transaksi',
	tgl='$tgl',
	traksi='$traksi',
	id_region='$id_region',
	no_io='$no_io',
	nik='$nik',
	driver='$driver',
	nik_helper='$nik_helper',
	nama_helper='$nama_helper',
	hm_awal='$hm_awal',
	hm_ahir='$hm_ahir',
	total_hm='$total_hm',
	jam_awal='$jam_awal',
	jam_ahir='$jam_ahir',
	total_jam='$total_jam',
	luas='$luas',
	trip='$trip',
	dosis='$dosis',
	tonase='$tonase',
	estate='$estate',
	divisi='$divisi',
	blok='$blok'		
	ON DUPLICATE KEY UPDATE
	user='$user',
	tgl_transaksi='$tgl_transaksi',
	tgl='$tgl',
	traksi='$traksi',
	id_region='$id_region',
	no_io='$no_io',
	nik='$nik',
	driver='$driver',
	nik_helper='$nik_helper',
	nama_helper='$nama_helper',
	hm_awal='$hm_awal',
	hm_ahir='$hm_ahir',
	total_hm='$total_hm',
	jam_awal='$jam_awal',
	jam_ahir='$jam_ahir',
	total_jam='$total_jam',
	luas='$luas',
	trip='$trip',
	dosis='$dosis',
	tonase='$tonase',
	estate='$estate',
	divisi='$divisi',
	blok='$blok'
	");
    

    if ($input) {
        echo 'Data berhasil disimpan';
    }else{
		echo 'Data Gagal disimpan';
	}
?>
