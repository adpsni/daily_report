<?php include '../conn.php';
$query2 = mysqli_query($conn_carlog,"SELECT * FROM db_unit where CODE_UNIT='".$_GET['estate']."' ");
while ($r = mysqli_fetch_array($query2)){ echo $r['CODE_LOCATION']; }?>