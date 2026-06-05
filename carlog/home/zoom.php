<?php include 'conn.php';
	//$zoom =  ;
	mysqli_query($conn,"update db_user_hp set zoom='".$_POST['zoom']."' where username='$fullname' ");
?>