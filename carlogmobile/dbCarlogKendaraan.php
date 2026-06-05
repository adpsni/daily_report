<?php
require_once('koneksi.php');

$id=$_POST["id"];
$tgl_transaksi=$_POST["tgl_transaksi"];
$tgl=$_POST["tgl"];
$traksi=$_POST["traksi"];
$id_area=$_POST["id_area"];
$id_region=$_POST["id_region"];
$no_io=$_POST["no_io"];
$nik=$_POST["nik"];
$driver=$_POST["driver"];
$jam_awal=$_POST["jam_awal"];
$jam_ahir=$_POST["jam_ahir"];
$total_jam=$_POST["total_jam"];
$dari=$_POST["dari"];
$tujuan=$_POST["tujuan"];
$hm_awal=$_POST["hm_awal"];
$hm_ahir=$_POST["hm_ahir"];
$total_hm=$_POST["total_hm"];
$keperluan=$_POST["keperluan"];
$output=$_POST["output"];
$sat=$_POST["sat"];
$blok=$_POST["blok"];
$estate=$_POST["estate"];
$divisi=$_POST["divisi"];
$user=$_POST["user"];
$foto_km=$_POST["foto_km"];
$foto_output=$_POST["foto_output"];
$keterangan=$_POST["keterangan"];
$barcode=$_POST["barcode"];
$gps=$_POST["gps"];
$versi_apk=$_POST["versi_apk"];

$cek_kode=mysqli_query($koneksi,"select * db_carlog_driver_v2 where id='$id'");
$cek=mysqli_num_rows($cek_kode);

if($cek>0){
	echo "Data sudah ada";
	}

else{
    $input=mysqli_query($koneksi, "INSERT INTO db_carlog_driver_v2 (id, tgl_transaksi, tgl, traksi,
    id_area, id_region, no_io, nik, driver,
    jam_awal, jam_ahir, total_jam, dari, tujuan,
    hm_awal, hm_ahir, total_hm, keperluan, output, sat,
    blok, estate, divisi, user,
    foto_km, foto_output, keterangan, barcode, gps, versi_apk)
    VALUES ('$id', '$tgl_transaksi', '$tgl', '$traksi',
    '$id_area', '$id_region', '$no_io', '$nik', '$driver',
    '$jam_awal', '$jam_ahir', '$total_jam', '$dari', '$tujuan',
    '$hm_awal', '$hm_ahir', '$total_hm', '$keperluan', '$output', '$sat',
    '$blok', '$estate', '$divisi', '$user',
    '$foto_km', '$foto_output', '$keterangan', '$barcode', '$gps', '$versi_apk')");

	if($input){
		echo"Data berhasil disimpan";
		}
	}
?>
