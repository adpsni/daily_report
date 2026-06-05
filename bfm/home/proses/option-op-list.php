<?php include '../conn.php';
$no_io = $_GET["op"];
$traksi = $_GET["traksi"];
//$query = mysqli_query($conn_carlog,"SELECT * FROM db_io where traksi='$traksi' and estate>'' order by no_io ");
//while ($r = mysqli_fetch_array($query)){ echo '<option value="'.$r['no_io'].'" >'; } 


$query = mysqli_query($conn_carlog,"SELECT * FROM db_io where no_io='$no_io' ");
while ($r = mysqli_fetch_array($query)){
echo '<option value="'.$r['nik'].'-'.$r['nama'].'" selected>'.$r['nik'].'-'.$r['nama'].'</option>'; }

$query2 = mysqli_query($conn_carlog,"SELECT * FROM db_io where traksi='$traksi' ");
while ($r2 = mysqli_fetch_array($query2)){ echo '<option value="'.$r2['nik'].'-'.$r2['nama'].'" >'.$r2['nik'].'-'.$r2['nama'].'</option>'; } 
?>