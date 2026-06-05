<?php include '../conn.php';
if($_POST['type'] == 'slc'){
$ftb = $_POST["kel"];	
echo '<option value="'.$ftb.'" selected>'.$ftb.'</option>';
$query = mysqli_query($conn,"SELECT * FROM db_jabatan group by kelompok");
while ($buff = mysqli_fetch_array($query)){
$kel = $buff['kelompok'];
if ($kel <> $ftb){ echo '<option value="'.$kel.'">'.$kel.'</option>';} } 
}elseif($_POST['type'] == 'nid'){
$ftb = $_POST["kel"];	
$qs = mysqli_query($conn,"select * from db_jabatan where kelompok='$ftb' ");	
switch ($ftb){
case  'KEBUN' : $n = 'K'; break;
case  'REGION' : $n = 'R'; break;
case  'PABRIK' : $n = 'P'; break;
case  'SUPPORT' : $n = 'S'; break;
case  'TRAKSI' : $n = 'T'; break;	}	
$Rq1 = $n.sprintf("%02d", mysqli_num_rows($qs)+1);
echo '<option value="'.$Rq1.'">'.$Rq1.'</option>';
 } ?>