<?php
include '../conn.php';
$prs = $_POST['edit'];
$thn = $_POST['thn'];
$unit = str_replace(" ","_",$_POST['unit']);
$nama = str_replace("!","'",$_POST['nama']);
$nik = $_POST['nik'];
$bln = $_POST['bln'];
$bln_bck = str_replace('b','',$bln);
$pu = $_POST['pu'];
$query = mysqli_query($conn, "SELECT * FROM db_pejabat_unit WHERE estate='$unit' and tahun='$thn' ");
if(mysqli_num_rows($query)>0 and $prs=='edit'){
mysqli_query($conn,"update db_pejabat_unit set ".$bln."='$nik' where estate='$unit' and tahun='$thn' "); 
}
			

	echo "<script>
	window.location='../tbl_pejabat?pu=$pu&bln=$bln_bck';
	alert('Unit : ".str_replace("_"," ",$unit)." dengan Pejabat ".$nama.", berhasil di edit...');
	</script>";

//} 

