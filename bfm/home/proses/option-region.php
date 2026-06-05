<?php include '../conn.php';
$estate = $_GET["estate"];
$query = mysqli_query($conn_carlog,"SELECT * FROM db_master_unit where nama_region='$estate' ");
$r = mysqli_fetch_array($query);
echo $r['rg'];
?>