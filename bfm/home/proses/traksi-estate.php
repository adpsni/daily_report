<?php include '../conn.php';
$traksi = $_GET["traksi"];
if(isset($_GET["estate"])){
	echo '<option value="'.$_GET["estate"].'" selected>'.$_GET["estate"].'</option>'; 
}else{
	echo '<option value="" selected>-Pilih-</option>'; 
}	
	//$query = mysqli_query($conn,"SELECT * FROM db_io where traksi='$traksi' group by estate ");
	//while ($r = mysqli_fetch_array($query)){ 
	//if($r['estate']==$_GET["estate"]){$d='disabled';}else{$d='';}
	//echo '<option value="'.$r['estate'].'" $d>'.$r['estate'].'</option>'; } 

	$query = mysqli_query($conn_carlog,"SELECT * FROM db_unit where CODE_UNIT='$traksi' ");
	while ($r = mysqli_fetch_array($query)) { $region = $r['CODE_REGION']; }
		$query2 = mysqli_query($conn_carlog, "SELECT * FROM db_unit where CODE_REGION='$region' and (CODE_GROUP='TRAKSI' or CODE_GROUP='ESTATE' or CODE_GROUP='METRO') ");
		while ($r2 = mysqli_fetch_array($query2)) {
			echo "<option value=" . $r2['CODE_UNIT'] . " >" . ucfirst($r2['DESCRIPTION']) . "</option>";
		}
	
?>