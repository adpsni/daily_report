<?php include '../conn.php';	
$query2 = mysqli_query($conn_carlog,"SELECT * FROM db_unit where CODE_UNIT='".$_GET['REGION2']."' ");
while ($r = mysqli_fetch_array($query2)){ $REGION = $r['DESCRIPTION']; }
$query3 = mysqli_query($conn_carlog,"SELECT * FROM db_unit where CODE_UNIT='".$_GET['AREA2']."' ");
while ($r = mysqli_fetch_array($query3)){ $AREA = $r['DESCRIPTION']; }
if(substr($_GET['ESTATE2'],3,1)=='E'){
    $role = 'ESTATE';
}elseif(substr($_GET['ESTATE2'],3,1)=='T'){
    $role = 'TRAKSI';
}elseif(substr($_GET['ESTATE2'],3,1)=='M'){
    $role = 'PABRIK';
}else{    
    $role = $_GET['ESTATE2'];
}

mysqli_query($conn,"INSERT db_user_fuel set 
                    id='".$_GET['ID2']."',
					username='".$_GET['USERID2']."', 
					nama='".$_GET['USERNAME2']."', 
					password='".$_GET['PASSWORD2']."', 
					traksi='".$_GET['TRAKSI2']."', 
					id_area='$AREA',
					id_region='".$_GET['REGION2']."', 
					id_region2='$REGION', 
					id_lokasi='".$_GET['LOKASI2']."', 
					estate='".$_GET['ESTATE2']."', 
					spbu='".$_GET['SPBU2']."', 
					role='$role',
					status='AKTIF'  ");
?>