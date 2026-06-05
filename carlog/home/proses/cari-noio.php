<?php include '../conn.php';
$id_region = $_GET['id_region'];
echo '<option value="" selected>-Pilih-</option>';
$query = mysqli_query($conn_kalibrasi,"SELECT * FROM db_input_fuel where id_region='$id_region' group by no_io ");
while ($r = mysqli_fetch_array($query)){echo "<option value=".$r['no_io']." >".$r['no_io']."</option>"; }
?>