<?php include '../conn.php';
$traksi = $_GET["traksi"];
echo '<option value="" selected>-Pilih-</option>';
$query = mysqli_query($conn_carlog,"SELECT * FROM db_io where traksi='$traksi' and estate>'' order by no_io ");
while ($r = mysqli_fetch_array($query)){ echo '<option value="'.$r['no_io'].'" >'.$r['no_io'].'</option>'; } 
?>