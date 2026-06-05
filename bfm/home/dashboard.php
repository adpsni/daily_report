<?php  
//echo '<br><br><br><br><br>';
include 'home.php';  
//include 'k-list.php';
$today = date("d-m-Y");
$tmin = date('Y-m-01', strtotime($today));
$tmax = date('Y-m-t', strtotime($today));
?>
