<?php
//$db_host = "binari.site";$db_user = "binq9199_snifrl";$db_pass = "Snifrl2022";$db_name = "binq9199_doc_dashboard";
$db_host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "doc_dashboard";
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if(mysqli_connect_errno()){
	echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();}   
date_default_timezone_set('Asia/Jakarta');
$time_sekarang = time();
$Last_login = date("Y-m-d H:i:s", time());

$hostname = gethostbyaddr($_SERVER['REMOTE_ADDR']);
if(!empty($_SERVEER['HTTP_CLIENT_IP'])){
	$view_ip = $_SERVER['HTTP_CLIENT_IP']; }
	elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
	$view_ip = $_SERVER['HTTP_X_FORWARDED_FOR'];}
	else{$view_ip = $_SERVER['REMOTE_ADDR'];}
	

session_start();
$error='';
if (isset($_SESSION['session_fullname'])) {
	if (empty($_SESSION['session_fullname']) || empty($_SESSION['session_password']) ) {
			$error = "Username or Password is invalid";
	}else{
//======================================	
function isMobileDevice() {
    return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
}
if(isMobileDevice()){
$view_dengan = "Mobile";
}else {
$view_dengan = "Dekstop";
}
		
		$fullname=$_SESSION['session_fullname'];		
		$password=$_SESSION['session_password'];
		$resolusi=$_SESSION['session_resolution'];
		$pass = $password;

		$query = mysqli_query($conn, "SELECT * FROM db_user WHERE fullname='$fullname' ");// or die(mysqli_error());
		$rows = mysqli_num_rows($query);
		while ($usr = mysqli_fetch_array($query)){$usr_aktif = $usr['pengguna']; $user_name = $usr['user']; $user_akses = $usr['status']; } 
		if ($rows == 1) {
			$a = mysqli_fetch_assoc($query);


			$ltime = 0;//time()+3600;
  			//setcookie("sess_nama", $fullname, $ltime);
  			//setcookie("sess_pass",$password, $ltime);
						
			//setcookie("pengguna", $usr_aktif, $ltime);
			//setcookie("fullname", $_SESSION['session_fullname'], $ltime);
			//setcookie("user_name", $user_name, $ltime);
			//setcookie("pass", $_SESSION['session_password'], $ltime);//password LDAP
			//setcookie("user_akses", $user_akses, $ltime);
			//setcookie("mode", $view_dengan, $ltime);
			
			$_SESSION['pengguna'] = $usr_aktif;
			$_SESSION['user_name'] = $user_name;
			$_SESSION['pass'] = $_SESSION['session_password'];
			$_SESSION['user_akses'] = $user_akses;
			$_SESSION['mode'] = $view_dengan;
			//===========================================			
			//echo session_save_path();
			//session_start();
			//$_SESSION['user'] = 'agusph';
			//$_SESSION['auth'] = 1;
			//===========================================
                mysqli_query($conn, "UPDATE db_user SET last_login='$Last_login', view_by='$view_dengan', view_ip='$view_ip', pass='".$_SESSION['session_password']."',
				resolusi='".$_SESSION['session_resolution']."' WHERE fullname='".$_SESSION['session_fullname']."' ");			
					header("location: data/main-dashboard");
		} else {
			$error = "Username atau Password salah.";
			header("location: login");
		}
	}
}
?>


