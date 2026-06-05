<?php 
error_reporting(E_ALL ^ E_NOTICE);
ini_set('display_errors','Off');

$ldaphost = "192.168.7.8";
$ldapport = 389; 
$ldapconn = ldap_connect($ldaphost, $ldapport)
or die("Could not connect to $ldaphost");
    ldap_set_option($ldapconn, LDAP_OPT_PROTOCOL_VERSION, 3);
    ldap_set_option($ldapconn, LDAP_OPT_REFERRALS, 0);
	
$username = $_POST['fullname'].'@bumitama.com';
//$password = $_POST['password'];
if($ldapconn){
	$ldapbind = ldap_bind($ldapconn,$username); //,$password
	if($ldapbind){		
		$response['kode'] = 1;
	}else{
		$response['kode'] = 0;
	}
}
echo json_encode($response);
?>



