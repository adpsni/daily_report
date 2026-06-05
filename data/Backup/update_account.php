<?php include 'conn.php';
if($_POST['fullname'] == '' or $_POST['email'] == '' or $_POST['password'] == '' ){
	echo "<script>alert('check your Fullname or Email or Password ....'); window.history.go(-1);</script>";
	die(); }
	
//echo $_POST['hasil'];
$idname   =	$_POST['idname'];
$fullname = $_POST['fullname'];
$email 	  =	$_POST['email'];
$password = $_POST['password'];

mysqli_query($conn,"update db_user set pengguna='$fullname', email='$email', pass='$password'  where fullname='$idname' "); 
echo "<script>alert('change user sucess and Please login again '); window.location='../login';</script>";
?>