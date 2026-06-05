<?php include '../conn.php';
$gkp = $_GET["gkp"];
$no_io = $_GET["no_io"];	

echo '<option value="'.$no_io.'" selected>-Pilih-</option>'; 
$query = mysqli_query($conn,"SELECT * FROM db_input_kalibrasi where gkp='$gkp' group by no_io order by kode, no_io ");
while ($r = mysqli_fetch_array($query)){ 
echo '<option value="'.$r['no_io'].'" >'.$r['no_io'].'</option>'; 
} ?>