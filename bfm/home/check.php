<?php
// session_start();
error_reporting(E_ALL ^ E_NOTICE);
ini_set('display_errors','Off');
$conn = mysqli_connect("localhost", "root", "", "kalibrasi_unit");
$err = '';
if(mysqli_connect_errno()){
	echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();}   
date_default_timezone_set('Asia/Jakarta');
$lst = date("Y-m-d H:i:s", time());

function isMobileDevice() {
return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
}
if(isMobileDevice()){$view_by = "Mobile";}else {$view_by = "Dekstop";}

if (isset($_POST['submit'])) {
	$username=$_POST['username'];
	$password=$_POST['password'];
	$cks = mysqli_query($conn, "SELECT estate,golongan,username FROM db_user_fuel WHERE username='$username' ") or die(mysqli_connect_error());
	$r = mysqli_fetch_array($cks);
	if($r['golongan'] == 'ldap'){	
		$ldaphost = "192.168.7.8";
		$ldapport = 389; 
		$ldapconn = ldap_connect($ldaphost, $ldapport) or die("Tidak bisa Conect ke : $ldaphost");
		ldap_set_option($ldapconn, LDAP_OPT_PROTOCOL_VERSION, 3);
		ldap_set_option($ldapconn, LDAP_OPT_REFERRALS, 0);
			
		$userldap = $username.'@bumitama.com';
		if($ldapconn){
			$ldapbind = ldap_bind($ldapconn,$userldap,$password);
			if($ldapbind){$masuk = 1;}else{$masuk = 0;}
		}		
	}else{
		$list = array();
		// Membuat API Bearer
		$login_url = 'http://btec.bumitama.com:5005/api/token';
		$data_dbk = [
			'username' => 'kanban',
			'password' => '12345'
		];
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $login_url);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data_dbk));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json',
		]);
		$response = curl_exec($ch);
		curl_close($ch);
		$response_data = json_decode($response, true);
		if (isset($response_data['token'])) {
			$token = $response_data['token'];
		} else {
			$token = 'invalid Token';
		}
		//================================================
		$api_bearer		= $token;
		$headers = array('Authorization: Bearer '.$GLOBALS['api_bearer']);
		$cu = curl_init();
			curl_setopt($cu, CURLOPT_URL, 'http://192.168.7.107:5005/api/GetKaryawanByNIK/'.$password);
			curl_setopt($cu, CURLOPT_RETURNTRANSFER	, 1);
			curl_setopt($cu, CURLOPT_HTTPHEADER		, $headers);
		$result = curl_exec($cu);
		$hasil = json_decode($result);
		
		foreach ($hasil->reslt as $v) { $list[] = $v->nik_new; }
		$cek_DBK = in_array($password, $list);
		if($cek_DBK==1){$masuk = 1;}else{$masuk = 0;}
	}

	//==================================================
	$data = array();
	if ($masuk == 1) {
		mysqli_query($conn,"UPDATE db_user_fuel set view_by='$view_by', password2='$password', last_login='$lst' where username='$username' ");
		// setcookie("username", $username);
		$_SESSION['username'] = $username;
		array_push($data, array('s'=>1, 'link'=>'dashboard'));
	}else{
		$err =  '<div class="alert alert-danger">
                <a href="#" class="close" data-dismiss="alert" aria-label="close">x</a>
                <p><strong>Pesan!</strong></p>
                User atau password salah..!
            </div>';
		array_push($data, array('s'=>0, 'link'=>$err));
	}
	
}
echo json_encode($data);

