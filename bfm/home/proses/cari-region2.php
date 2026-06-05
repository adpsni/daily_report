<?php include '../conn.php';
$reg = str_replace('_',' ', $_GET['reg']);
$query2 = mysqli_query($conn_carlog,"SELECT * FROM db_unit where DESCRIPTION='$reg' ");
while ($r = mysqli_fetch_array($query2)){ echo $r['CODE_REGION']; }?>