<?php
error_reporting(E_ALL ^ E_NOTICE);
ini_set('display_errors', 'Off');

define('WP_DEBUG_DISPLAY', false);
@ini_set('display_errors', 0);
date_default_timezone_set('Asia/Jakarta');
if (isset($_SESSION['fullname'])) {
	$db_host = "localhost";
	$db_user = "root";
	$db_pass = "";
	$db_name = "doc_dashboard";
	$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
	if (mysqli_connect_errno()) {
		echo 'Gagal melakukan koneksi ke Daily Dashboard : ' . mysqli_connect_error();
	}

		
	$pengguna =  $_SESSION['pengguna'];
	$user_name =  $_SESSION['user_name'];
	$fullname =  $_SESSION['fullname'];
	$akses =  $_SESSION['user_akses'];
	$mode =  $_SESSION['view_by'];

	$qr = mysqli_query($conn, "SELECT * From db_user where fullname='$fullname' ");
	while ($bf = mysqli_fetch_array($qr)) {
		$email = $bf['email'];
		$zoom = $bf['zoom'];
		$pengguna =  $bf['pengguna'];
		// $user_name =  $bf['user_name'];
		// $akses =  $bf['user_akses'];
		// $mode =  $bf['mode'];
		$level_akses =  $bf['level_akses'];
	}

	if ($zoom == '') {
		$zoom = '75%';
	} else {
		$zoom = $zoom;
	}

	//connect to kanban
	//$db['host']	= "192.168.6.11";
	//$db['user']	= "premor";
	//$db['pass']	= "Bumitama4";
	//$db['dbname']	= "kanban";
	//$db['tbname']	= "wbdata";
	//$tabel_kanban = $db['dbname'] . ".wbdata";
	//$api_bearer		= "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MzcyNzY1NjIsImlzcyI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSIsImF1ZCI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSJ9.oPGZ5GIaWbS4UY01lA5lcbkSS2ZDPyma91U6SXQbfvA";
	//$kanban 	= mysqli_connect($db['host'],  $db['user'], $db['pass']);

// CONNECT MASTER DATA
// $conn_master = mysqli_connect("192.168.7.142", "adp_dashboard", "Bumitama2025", "master_data", "3306");
	$conn_monthly = mysqli_connect("192.168.7.142", "adp_dashboard", "Bumitama2025", "db_monthly_report","3306");
	$conn_master = mysqli_connect("localhost", "root", "", "master_data");
} else {
	session_start();
	session_destroy();
	 header("location:https://dashboard.bumitama.co.id/daily_report/login");
}
