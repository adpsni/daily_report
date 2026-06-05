<?php
error_reporting(E_ALL ^ E_NOTICE);
ini_set('display_errors', 'Off');
session_start();
//connect to LDAP
$ldaphost = "192.168.7.8";
$ldapport = 389;
$ldapconn = ldap_connect($ldaphost, $ldapport)
	or die("Could not connect to $ldaphost");
ldap_set_option($ldapconn, LDAP_OPT_PROTOCOL_VERSION, 3);
ldap_set_option($ldapconn, LDAP_OPT_REFERRALS, 0);

if (substr($_POST['fullname'], 0, 9) == 'admin.reg' or substr($_POST['fullname'], 0, 9) == 'admin.are') {
	$username = $_POST['fullname'];
} else {
	$username = $_POST['fullname'] . '@bumitama.com';
}
$password = $_POST['password'];

setcookie("fullname", $_POST['fullname']);
setcookie("pass", $_POST['password']);
if (substr($_POST['fullname'], 0, 9) == 'admin.reg' or substr($_POST['fullname'], 0, 9) == 'admin.are') {
	include 'login_check.php';
} else {
	if ($ldapconn) {
		$ldapbind = ldap_bind($ldapconn, $username, $password);
		if ($ldapbind) {
			if (isset($_POST['fullname'])) {
				if (empty($_POST['fullname']) || empty($_POST['password'])) {
					$_SESSION['error_message'] = 'Username and password tidak boleh kosong.';
					 header("Location: https://dashboard.bumitama.co.id/daily_report/login");
				} else {
					include 'login_check.php';
				}
			}
		} else {
			$_SESSION['error_message'] = 'Username and password salah.';
			header("location: login");
		}
	} else {
		echo 'Gagal Menyambungkan..!';
	}
}
