<?php include 'home-hp.php'; include 'include.php';
date_default_timezone_set('Asia/Jakarta');
error_reporting(E_ALL ^ E_NOTICE);
ini_set('display_errors','Off');
$db_host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "doc_carlog";
$conn = mysqli_connect("localhost", "root", "", "doc_carlog");
$conn_dashboard = mysqli_connect("localhost", "root", "", "doc_dashboard");
$conn_kalibrasi = mysqli_connect("localhost", "root", "", "kalibrasi_unit");
	
if(mysqli_connect_errno()){echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();} 
?>         

<main id="main" class="main">
<div class="pagetitle">
<h1>BERITA TERKINI</h1></div>

