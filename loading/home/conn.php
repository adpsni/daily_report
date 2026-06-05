<?php 
date_default_timezone_set('Asia/Jakarta');
//session_start();
error_reporting(E_ALL ^ E_NOTICE);
ini_set('display_errors','Off');
$dd = sprintf("%02d",date("d", time()));
$mm = sprintf("%02d",date("m", time()));
$yy = date("Y", time());
$date = date("Y-m-d", time());

if(isset($_COOKIE['username'])){
$db_host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "loading";
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if(mysqli_connect_errno()){echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();}
 
$username =  $_COOKIE['username'];
//$password =  $_COOKIE['password'];
//$pengguna = $_COOKIE['pengguna'];

 
}else{
	echo 'ada yang salah....';
		session_destroy();	
		$_COOKIE['username']='';
		//$_COOKIE['password']='';  
		//$_COOKIE['pengguna']='';
header("location: login.php");
}
?>