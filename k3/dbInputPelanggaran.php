<?php
require_once ('koneksi.php');

$ID = $_POST['ID'];
$user = $_POST['user'];
$date = $_POST['date'];
$region = $_POST['region'];
$nama_terlapor = $_POST['nama_terlapor'];
$jenis_pelanggaran = $_POST['jenis_pelanggaran'];
$keterangan = $_POST['keterangan'];
$gps = $_POST['gps'];
$foto = $_POST['foto'];
$apk_versi = $_POST['apk_versi'];

$cek_kode = mysqli_query($koneksi, "select * db_pelanggaran where ID='$ID'");
$cek = mysqli_num_rows($cek_kode);

if ($cek > 0) {
    echo 'Data sudah ada';
} else {
    $input = mysqli_query($koneksi, "INSERT INTO db_pelanggaran (ID, user, date,
	region, nama_terlapor, jenis_pelanggaran, keterangan, gps, foto, apk_versi)
	
    VALUES ('$ID', '$user', '$date', '$region', '$nama_terlapor',
    '$jenis_pelanggaran', '$keterangan', '$gps','$foto','$apk_versi')");

    if ($input) {
        echo 'Data berhasil disimpan';
    }
}
?>
