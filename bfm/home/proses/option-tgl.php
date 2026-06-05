<?php include '../conn.php';
//$thn = date("Y");
$io = $_GET["io"];
$traksi = $_GET["traksi"];	
$max_kalibrasi = mysqli_query($conn,"SELECT max(tgl_input) as maksimal from db_input_kalibrasi WHERE no_io='$io' and traksi='$traksi'  "); //and year(tgl_input)='$thn'
//if(mysqli_num_rows($max_kalibrasi)==0){$tgl_kal='';}else{
	while($r = mysqli_fetch_array($max_kalibrasi)) { $tgl_kal = date("d-m-Y", strtotime($r['maksimal'])); }	
//}
	echo $tgl_kal;	
?>