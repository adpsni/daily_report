<?php 
session_start();
session_destroy();	
$_COOKIE['fullname']='';
$_COOKIE['password']='';
$_COOKIE['pengguna']='';

$cookie_name = "fullname";
$cookie_value = "";
$time = time() - (60 * 60);
setcookie($cookie_name,$cookie_value,$time,"/");

//unset($_COOKIE["username"]);
//unset($_COOKIE["password"]);
//unset($_COOKIE["pengguna"]);
header("location: login");
?>