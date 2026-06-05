<?php
include '../conn.php';
$data = array();
$tbl_update = mysqli_query($conn, "UPDATE db_user set level_akses='$_POST[level_akses]' where fullname='$_POST[fullname]' ");

if($tbl_update){
    array_push($data, array('tipe' => 'success', 'pesan' => '[Level Akses] : '.$_POST['fullname'].' berhasil di update '));
}else{
    array_push($data, array('tipe' => 'error', 'pesan' => 'Maat terjadi kesalahan.'));
}
echo json_encode($data);
?>

