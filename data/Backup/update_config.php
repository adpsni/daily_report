<?php include 'conn.php';

if($_POST['ket'] == '' ){
	echo "<script>alert('Tidak ada data yang disimpan ....'); window.history.go(-1);</script";
	die(); }
	
//echo $_POST['hasil'];
$ket = 	$_POST['ket'];
$versi_update = $_POST['versi'];
$hasil = 	$_POST['hasil'];
if(isset($_POST['ket'])=='Table_height'){
mysqli_query($conn,"update db_config set ".$versi_update."='$hasil' where ket='$ket' "); }

if(isset($_POST['ket'])=='Table_grafik'){
mysqli_query($conn,"update db_config set PC='$hasil',HP='$hasil' where ket='$ket' "); 
}

if(isset($_POST['ket'])=='periode'){
mysqli_query($conn,"update db_user set periode2='$hasil' "); 
}
?>