<?php
include "conn.php";
include "phpqrcode/qrlib.php";

$tempdir_barcode = "temp_barcode/"; 
if (!file_exists($tempdir_barcode))
    mkdir($tempdir_barcode);

/* $query = "SELECT * FROM db_request_fuel where CODE_REGION='$region_user' and status<>'HAPUS' ";
$arsip1 = $conn->prepare($query);
$arsip1->execute();
$res1 = $arsip1->get_result();
while ($row = $res1->fetch_assoc()) { */
    $teks = $_GET['id'];
    $isi_teks1 = $teks;
    $namafile1 = $teks . ".png";
    $quality1 = 'H';
    $ukuran1 = 4;
    $padding1 = 0;
    QRCode::png($isi_teks1, $tempdir_barcode . $namafile1, $quality1, $ukuran1, $padding1);
/* } */