<?php
include '../conn.php';
$data = array();
$kode = $_POST['kode'];
// echo "UPDATE db_menu set ".$kode."='$_POST[fn]' where sub1='$_POST[sub1]' and order1='$_POST[order1]' ";
$tbl_update = mysqli_query($conn, "UPDATE db_menu set ".$kode."='$_POST[fn]' where sub1='$_POST[sub1]' and order1='$_POST[order1]' ");

if($tbl_update){
    array_push($data, array('tipe' => 'success', 'pesan' => '[Master Menu] berhasil di update '));
}else{
    array_push($data, array('tipe' => 'error', 'pesan' => 'Maat terjadi kesalahan.'));
}
echo json_encode($data);
?>

