<?php 
session_start();
session_destroy();	
//$_COOKIE['pengguna']='';
//$_COOKIE['user_name']='';
//$_COOKIE['fullname']='';
//$_COOKIE['user_akses']='';
//$_COOKIE['mode']='';
			
$cookie_name = "cookie_username";
$cookie_value = "";
$time = time() - (60 * 60);
setcookie($cookie_name,$cookie_value,$time,"/");

$cookie_pass = "cookie_password";
$cookie_value = "";
$time = time() - (60 * 60);
setcookie($cookie_pass,$cookie_value,$time,"/");

$cookie_peng = "pengguna";
$cookie_value = "";
$time = time() - (60 * 60);
setcookie($cookie_peng,$cookie_value,$time,"/");

$cookie_user = "user_name";
$cookie_value = "";
$time = time() - (60 * 60);
setcookie($cookie_user,$cookie_value,$time,"/");

$cookie_pass = "pass";
$cookie_value = "";
$time = time() - (60 * 60);
setcookie($cookie_pass,$cookie_value,$time,"/");

$cookie_aktf = "user_akses";
$cookie_value = "";
$time = time() - (60 * 60);
setcookie($cookie_aktf,$cookie_value,$time,"/");

$cookie_mode = "mode";
$cookie_value = "";
$time = time() - (60 * 60);
setcookie($cookie_mode,$cookie_value,$time,"/");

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