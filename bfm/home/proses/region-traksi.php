<?php include '../conn.php';
$region = $_GET["region"];
if(isset($_GET["traksi"])){
	echo '<option value="'.$_GET["traksi"].'" selected>'.$_GET["traksi"].'</option>'; 
}else{
	echo '<option value="" selected>-Pilih-</option>'; 
}	
	$query = mysqli_query($conn_carlog,"SELECT * FROM db_traksi where region='$region' group by traksi ");
	while ($r = mysqli_fetch_array($query)){ 
	if($r['traksi']==$_GET["traksi"]){$d='disabled';}else{$d='';}
	echo '<option value="'.$r['traksi'].'" $d>'.$r['traksi'].'</option>'; } 

	

?>