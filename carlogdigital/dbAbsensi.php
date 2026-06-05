<?php
require_once ('koneksi.php');
$id = $_POST['id'];
$tgl_transaksi = $_POST['tgl_transaksi'];
$jam = $_POST['jam'];
$status = $_POST['status'];
$alasan = $_POST['alasan'];
$start = $_POST['start'];
$end = $_POST['end'];
$durasi = $_POST['durasi'];
$nik = $_POST['nik'];
$driver = $_POST['driver'];
$no_io = $_POST['no_io'];
$foto = $_POST['foto'];
$lokasi_foto = $_POST['lokasi_foto'];
$keterangan = $_POST['keterangan'];
$traksi = $_POST['traksi'];
$jenis_absensi = $_POST['jenis_absensi'];
$apk_versi = $_POST['apk_versi'];

$cek_kode = mysqli_query($koneksi, "select * FROM db_absensi_v2 where id='$id' ");
$cek = mysqli_num_rows($cek_kode);

if ($cek > 0) {
	$input = mysqli_query($koneksi, "UPDATE db_absensi_v2 set 
	id='$id', 
	tgl_transaksi='$tgl_transaksi', 
	jam='$jam',
    status='$status', 
	alasan='$alasan', 
	start='$start', 
	end='$end',  
	durasi='$durasi', 
	nik='$nik', 
	driver='$driver',
	no_io='$no_io', 
	foto='$foto', 
	lokasi_foto='$lokasi_foto', 
	keterangan='$keterangan', 
	traksi='$traksi',
	jenis_absensi='$jenis_absensi', 
	apk_versi='$apk_versi'
	WHERE
	id='$id'
	");

} else {
	$input = mysqli_query($koneksi, "INSERT INTO db_absensi_v2 set 
	id='$id', 
	tgl_transaksi='$tgl_transaksi', 
	jam='$jam',
    status='$status', 
	alasan='$alasan', 
	start='$start', 
	end='$end',  
	durasi='$durasi', 
	nik='$nik', 
	driver='$driver',
	no_io='$no_io', 
	foto='$foto', 
	lokasi_foto='$lokasi_foto', 
	keterangan='$keterangan', 
	traksi='$traksi',
	jenis_absensi='$jenis_absensi', 
	apk_versi='$apk_versi' ");

	if ($input) {
		echo 'Data berhasil disimpan';
	}
}
?>
