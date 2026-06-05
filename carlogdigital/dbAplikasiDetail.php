<?php
require_once ('koneksi.php');

$id_header = $_POST['id_header'];
$id = $_POST['id'];
$tgl_transaksi = date('Y-m-d H:i:s', strtotime($_POST['tgl_transaksi']));
$tgl = date('Y-m-d', strtotime($_POST['tgl']));
$traksi = $_POST['traksi'];
$id_area = $_POST['id_area'];
$id_region = $_POST['id_region'];
$id_lokasi = $_POST['id_lokasi'];
$estate = $_POST['estate'];
$divisi = $_POST['divisi'];
$blok = $_POST['blok'];
$material = $_POST['material'];
$qrcode = $_POST['qrcode'];
$tonase = $_POST['tonase'];

$input = mysqli_query($koneksi, "UPDATE db_ehs_aplikasi_detail set 
	id_header='$id_header',
	id='$id',
	tgl_transaksi='$tgl_transaksi',
	tgl='$tgl',
	traksi='$traksi',
	id_area='$id_area',
	id_region='$id_region',
	id_lokasi='$id_lokasi',
	estate='$estate',
	divisi='$divisi',
	blok='$blok',
	material='$material',
	qrcode='$qrcode',
	tonase='$tonase'
	ON DUPLICATE KEY UPDATE
	tgl_transaksi='$tgl_transaksi',
	tgl='$tgl',
	traksi='$traksi',
	id_area='$id_area',
	id_region='$id_region',
	id_lokasi='$id_lokasi',
	estate='$estate',
	divisi='$divisi',
	blok='$blok',
	material='$material',
	qrcode='$qrcode',
	tonase='$tonase'
	");
    

    if ($input) {
        echo 'Data berhasil disimpan';
    }
}
?>
