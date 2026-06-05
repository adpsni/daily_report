<?php include '../conn.php';
echo '<option value="" selected>-Pilih-</option>';
$query = mysqli_query($conn,"SELECT * FROM db_request_fuel where CODE_REGION='".$_GET['region']."' and 
CODE_TRAKSI='".$_GET['traksi']."' and CODE_ESTATE='".$_GET['estate']."' and STATUS='' group by CODE_IO ORDER BY CODE_IO ");
while ($r = mysqli_fetch_array($query)){echo "<option value=".$r['CODE_IO']." >".$r['CODE_IO']."</option>"; }
?>