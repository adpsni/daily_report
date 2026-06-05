<?php include '../conn.php';	
$query2 = mysqli_query($conn_carlog,"SELECT * FROM db_unit where CODE_UNIT='".$_GET['REGION']."' ");
while ($r = mysqli_fetch_array($query2)){ $REGION = $r['DESCRIPTION']; }
$query3 = mysqli_query($conn_carlog,"SELECT * FROM db_unit where CODE_UNIT='".$_GET['AREA']."' ");
while ($r = mysqli_fetch_array($query3)){ $AREA = $r['DESCRIPTION']; }
if(substr($_GET['ESTATE'],3,1)=='E'){
    $role = 'ESTATE';
}elseif(substr($_GET['ESTATE'],3,1)=='T'){
    $role = 'TRAKSI';
}elseif(substr($_GET['ESTATE'],3,1)=='M'){
    $role = 'PABRIK';
}else{    
    $role = $_GET['ESTATE'];
}

mysqli_query($conn,"UPDATE db_user_fuel set 
					username='".$_GET['USERID']."', 
					nama='".$_GET['USERNAME']."', 
					password='".$_GET['PASSWORD']."', 
					traksi='".$_GET['TRAKSI']."', 
					id_area='$AREA',
					id_region='".$_GET['REGION']."', 
					id_region2='$REGION', 
					id_lokasi='".$_GET['LOKASI']."', 
					estate='".$_GET['ESTATE']."', 
					spbu='".$_GET['SPBU']."', 
					role='$role',
					status='".$_GET['STATUS']."' where id='".$_GET['ID']."' ");
?>