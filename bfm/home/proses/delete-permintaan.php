<?php include '../conn.php';
$tgl_delete = date("Y-m-d");
$id = $_GET["id"];				
mysqli_query($conn,"UPDATE db_request_fuel set STATUS='HAPUS' where ID='$id' ");
?>