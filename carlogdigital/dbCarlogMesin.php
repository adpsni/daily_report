<?php
require_once('koneksi.php');
$id				= $_POST["id"];
$tgl_transaksi	= date('Y-m-d H:i:s', strtotime($_POST["tgl_transaksi"]));
$user			= $_POST["user"];
$tgl			= date('Y-m-d', strtotime($_POST["tgl"]));
$traksi			= $_POST["traksi"];
$no_io			= $_POST["no_io"];
$nik			= $_POST["nik"];
$driver			= $_POST["driver"];
$jam_awal		= $_POST["jam_awal"];
$jam_ahir		= $_POST["jam_ahir"];
$total_jam		= $_POST["total_jam"];
$hm_awal		= str_replace('.', '',$_POST["hm_awal"]);
$hm_ahir		= str_replace('.', '',$_POST["hm_ahir"]);
$total_hm		= str_replace('.', '',$_POST["total_hm"]);
// $id_region		= $_POST["id_region"];
// $id_area		= $_POST["id_area"];
$estate			= $_POST["estate"];
$divisi			= $_POST["divisi"];
$foto_output	= $_POST["foto_output"];
$keterangan		= $_POST["keterangan"];
$gps			= $_POST["gps"];
$apk_versi		= $_POST["apk_versi"];

$carlog = mysqli_connect('localhost', 'root', '', 'doc_carlog');
$query = mysqli_query($carlog, "SELECT * FROM db_unit where CODE_UNIT='$estate' ");
while ($r = mysqli_fetch_array($query)) {
	$id_lokasi = $R['CODE_LOCATION'];
	$id_region = $R['CODE_REGION'];
	$id_area = $R['CODE_AREA'];
}

if( mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM db_carlog_mesin_v2 where id='$id' and status='' ")) == 1){
	$type = 'UPDATE db_carlog_mesin_v2 ';
	$inid = '';
	$where = "where id='$id' ";
	$pesan = "Data berhasil diupdate";
} else if( mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM db_carlog_mesin_v2 where id='$id' ")) == 0){
	$type = 'INSERT INTO db_carlog_mesin_v2 ';
	$inid = "id='$id', ";
	$where = '';	
	$pesan = "Data berhasil disimpan";
}	
mysqli_query($koneksi," $type set 
	$inid 
	tgl_transaksi='$tgl_transaksi',
	user='$user',
	tgl='$tgl',
	traksi='$traksi',
	no_io='$no_io',
	nik='$nik',
	driver='$driver',
	jam_awal='$jam_awal',
	jam_ahir='$jam_ahir',
	total_jam='$total_jam',
	hm_awal='$hm_awal',
	hm_ahir='$hm_ahir',
	total_hm='$total_hm',
	id_lokasi='$id_lokasi',
	id_region='$id_region',
	id_area='$id_area',
	estate='$estate',
	divisi='$divisi',
	estate_ver='$estate',
	divisi_ver='$divisi',
	foto_output='$foto_output',
	keterangan='$keterangan',
	gps='$gps',
	apk_versi='$apk_versi'
	$where 
");
echo $pesan;