<?php 
session_start();
session_destroy();	
$_COOKIE['username']='';
$_COOKIE['password']='';

$cookie_name = "cookie_username";
$cookie_value = "";
$time = time() - (60 * 60);
setcookie($cookie_name,$cookie_value,$time,"/");

$cookie_name = "cookie_password";
$cookie_value = "";
$time = time() - (60 * 60);
setcookie($cookie_name,$cookie_value,$time,"/");

header("location: login");
//if (!empty($_SERVER['HTTPS'])
//&& ('on' == $_SERVER['HTTPS'])) {
//$uri = 'https://';
//} else {
//$uri = 'http://';
//}
//$uri .= $_SERVER['HTTP_HOST'];
//header('Location:'.$uri);
//exit;
?>