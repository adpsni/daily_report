<?php include '../conn.php';
echo '<option value="" selected>-Pilih-</option>';
$query2 = mysqli_query($conn,"SELECT * FROM db_master_unit where rank='TRAKSI' ");
while ($r = mysqli_fetch_array($query2)){ 
echo '<option value="'.$r['nama_region'].'" >'.$r['nama_region'].'</option>'; }?>