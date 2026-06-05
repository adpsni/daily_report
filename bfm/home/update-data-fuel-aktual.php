<?php
include 'conn.php';

    $qr0 = mysqli_query($conn, "select * From db_request_fuel ");
    while ($r0 = mysqli_fetch_array($qr0)) {
        mysqli_query($conn,"UPDATE db_request_fuel set CODE_GROUP='".substr($r0['CODE_IO'],4,2)."' where ID='".$r0['ID']."' ");
    }

$qr = mysqli_query($conn, "select * From db_input_fuel ");
while ($r = mysqli_fetch_array($qr)) {
    $qr2 = mysqli_query($conn, "select * From db_kelompok_kendaraan where kode='".substr($r['no_io'],4,2)."' ");
    while ($r2 = mysqli_fetch_array($qr2)) {$gkp = $r2['gkp'];}
    $qr3 = mysqli_query($conn, "select * From db_request_fuel where ID='".$r['id']."' ");
    while ($r3 = mysqli_fetch_array($qr3)) {$keperluan = $r3['REMARKS'];}  
    mysqli_query($conn,"UPDATE db_input_fuel set kode='".substr($r['no_io'],4,2)."', gkp='$gkp', keperluan='$keperluan' where id='".$r['id']."' ");
    //echo substr($r['no_io'], 4, 2) . ' | ' . $gkp . ' | ' . $keperluan.' <br>';
}
echo "<script>window.location='dashboard';</script>";