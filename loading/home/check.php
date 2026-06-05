<?php
error_reporting(E_ALL ^ E_NOTICE);
ini_set('display_errors','Off');
$conn = mysqli_connect("localhost", "root", "", "loading");
$err = '';
session_start();
$data = array();
date_default_timezone_set('Asia/Jakarta');
$lst = date("Y-m-d H:i:s", time());

function isMobileDevice() {
return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
}
if(isMobileDevice()){$view_by = "Mobile";}else {$view_by = "Dekstop";}

//if (isset($_POST['login'])) {
	$username=$_POST['username'];
	$password=$_POST['password'];
    //$alphas = range('a','z');

	// CEK LDAP
		$ldaphost = "192.168.7.8";
		$ldapport = 389; 
		$ldapconn = ldap_connect($ldaphost, $ldapport) or die("Tidak bisa Conect ke : $ldaphost");
		ldap_set_option($ldapconn, LDAP_OPT_PROTOCOL_VERSION, 3);
		ldap_set_option($ldapconn, LDAP_OPT_REFERRALS, 0);
			
		$userldap = $username.'@bumitama.com';
		if($ldapconn){
			$ldapbind = ldap_bind($ldapconn,$userldap,$password);
		}		
	// CEK DBK
		$list = array();
		$api_bearer		= "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MzcyNzY1NjIsImlzcyI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSIsImF1ZCI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSJ9.oPGZ5GIaWbS4UY01lA5lcbkSS2ZDPyma91U6SXQbfvA";
		$headers = array('Authorization: Bearer '.$GLOBALS['api_bearer']);
		$cu = curl_init();
			curl_setopt($cu, CURLOPT_URL			, '192.168.7.107:5005/api/GetKaryawan/'.$username.'/active');
			curl_setopt($cu, CURLOPT_RETURNTRANSFER	, 1);
			curl_setopt($cu, CURLOPT_HTTPHEADER		, $headers);
		$result = curl_exec($cu);
		$hasil = json_decode($result);
		
		foreach ($hasil->reslt as $v) { $list[] = $v->nik_new; }
		$go_dbk = in_array($password, $list);
        if($go_dbk == true){
            foreach ($hasil->reslt as $v) { 
                if($v->nik_new == $password){
                    $username_dbk = $v->nama; 
                }
            }
        }

    if($ldapbind == true){
        $masuk = 1;
        $username_go = $username;
    }else if($go_dbk == true){
        $masuk = 1;
        $username_go = $username_dbk;
    }else{
        $masuk = 0;
    }
	//==================================================
	if ($masuk == 1) {
		mysqli_query($conn,"UPDATE mst_user set last_login='$lst' where username='$username_go' ");
		setcookie("username", $username_go);
        setcookie("password", $password);
		array_push($data, array('s'=>1, 'u'=>$username_go, 'link'=>'dashboard.php'));
	}else{
		$err =  '<div class="alert alert-danger">
                <a href="#" class="close" data-dismiss="alert" aria-label="close">x</a>
                <p><strong>Check..!</strong></p>
                Username atau password salah..!
            </div>';
			array_push($data, array('s'=>0, 'u'=>'', 'link'=>$err));
	}
	
//}
echo json_encode($data);
?>

