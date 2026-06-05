<?php include '../conn.php';
$f = mysqli_query($conn, "select * From db_input_fuel where id='".$_GET['id']."' ");
while ($r = mysqli_fetch_array($f)){$no_io = $r['no_io'];}
echo $no_io;
?>