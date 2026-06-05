<?php include '../conn.php';
$gkp = $_GET["gkp"];
$traksi = $_GET["traksi"];	
if($gkp=='X'){$whr=" gkp>'' and traksi='$traksi' ";}else{$whr=" gkp='$gkp' and traksi='$traksi' ";}
echo '<option value="X" selected>-Pilih-</option>'; 
$query = mysqli_query($conn,"SELECT * FROM db_nama_kendaraan where $whr order by no_io ");
while ($r = mysqli_fetch_array($query)){ 
echo '<option value="'.$r['no_io'].'" >'.$r['no_io'].'</option>'; 
} ?>