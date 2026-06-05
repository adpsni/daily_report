<?php
require_once ('koneksi.php');

$id 			= $_POST['id'];
$tgl_transaksi	= date('Y-m-d H:i:s', strtotime($_POST['tgl_transaksi']));
$tgl 			= date('Y-m-d', strtotime($_POST['tgl']));
$traksi 		= $_POST['traksi'];
$id_area 		= str_replace(' ','_',$_POST['id_area']);
$id_region 		= $_POST['id_region'];
$no_io 			= $_POST['no_io'];
$nik 			= $_POST['nik'];
$driver 		= $_POST['driver'];
$jam_awal 		= $_POST['jam_awal'];
$jam_ahir 		= $_POST['jam_ahir'];
$total_jam 		= $_POST['total_jam'];
$dari 			= $_POST['dari'];
$tujuan 		= $_POST['tujuan'];
$hm_awal 		= str_replace('.', '',$_POST['hm_awal']);
$hm_ahir 		= str_replace('.', '',$_POST['hm_ahir']);
$total_hm 		= str_replace('.', '',$_POST['total_hm']);
$keperluan 		= $_POST['keperluan'];
$output 		= str_replace('.', '',$_POST['output']);
$sat 			= $_POST['sat'];
$blok 			= $_POST['blok'];
$estate 		= $_POST['estate'];
$divisi 		= $_POST['divisi'];
$user 			= $_POST['user'];
$foto_km 		= $_POST['foto_km'];
$foto_output 	= $_POST['foto_output'];
$keterangan 	= $_POST['keterangan'];
$barcode 		= $_POST['barcode'];
$gps 			= $_POST['gps'];
$status_driver	= $_POST['status_driver'];
$versi_apk 		= $_POST['versi_apk'];

$g = mysqli_query($koneksi, "SELECT * FROM db_kelompok WHERE kode='" . substr($no_io, 4, 2) . "' ");
while ($r = mysqli_fetch_array($g)) {
    $gkp = $r['gkp'];
    $kode = $r['kode'];
}

$fso = mysqli_query($koneksi, "SELECT * FROM db_fuso WHERE fuso='$no_io' ");
if (mysqli_num_rows($fso) > 0) {
    $kend = 'FUSO';
} else {
    $kend = 'DT';
}

if ($estate == 'Metro/Region' or $estate == '') {
    $et = $traksi;
} else {
    $et = $estate;
}
$g2 = mysqli_query($koneksi, "SELECT * FROM db_unit WHERE CODE_UNIT='$et' ");
while ($r2 = mysqli_fetch_array($g2)) {
    $id_region = $r2['CODE_REGION'];
    $id_lokasi = $r2['CODE_LOCATION'];
}
$g3 = mysqli_query($koneksi, "SELECT * FROM db_keperluan where keperluan='$keperluan' ");
while ($r3 = mysqli_fetch_array($g3)) {
	$angkutan_utama = $r3['angkutan_utama'];
}
if( mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM db_carlog_driver_v2 where id='$id' and status='' ")) > 0){
	$type = 'UPDATE db_carlog_driver_v2 ';
	$inid = '';
	$where = "where id='$id' ";
	$pesan = "Data berhasil diupdate";
} else if( mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM db_carlog_driver_v2 where id='$id' ")) == 0){
	$type = 'INSERT INTO db_carlog_driver_v2 ';
	$inid = "id='$id', ";
	$where = '';	
	$pesan = "Data berhasil disimpan";
}	
mysqli_query($koneksi," $type SET 
	$inid 
	tgl_transaksi='$tgl_transaksi',
	tgl='$tgl',
	traksi='$traksi',
	id_area='$id_area', 
	id_region='$id_region',
	id_lokasi='$id_lokasi',	
	no_io='$no_io',
	gkp='$gkp',
	kode='$kode',	
	nik='$nik', 
	driver='$driver',
	jam_awal='$jam_awal', 
	jam_ahir='$jam_ahir', 
	total_jam='$total_jam', 
	dari='$dari', 
	tujuan='$tujuan',
	hm_awal='$hm_awal', 
	hm_ahir='$hm_ahir', 
	total_hm='$total_hm', 
	keperluan='$keperluan', 
	output='$output', 
	sat='$sat',
	blok='$blok',
	blok_ver='$blok',	
	estate='$estate',
	estate_ver='$estate',	
	divisi='$divisi', 
	divisi_ver='$divisi',
	user='$user',
	foto_km='$foto_km', 
	foto_output='$foto_output', 
	keterangan='$keterangan', 
	barcode='$barcode',
	angkutan_utama='$angkutan_utama', 
	kend='$kend',
	gps='$gps',
	status_driver='$status_driver',	
	versi_apk='$versi_apk'
	$where 
");
echo $pesan;