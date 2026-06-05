<?php include '../conn.php';
if(isset($_GET['Plant'])){
$q2 = mysqli_query($conn, "SELECT * from mst_pt where Mill='".$_GET['Plant']."' ");
$r = mysqli_fetch_array($q2);
echo $r['ID_PT'];
}
?>