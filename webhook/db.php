<?php
$host = 'localhost'; // Ganti dengan host database Anda
$user = 'root'; // Ganti dengan user database Anda
$pass = ''; // Ganti dengan password database Anda
$dbname = 'notification_apps'; // Ganti dengan nama database Anda

$conn_notification_apps = new mysqli($host, $user, $pass, $dbname);

if ($conn_notification_apps->connect_error) {
  die("Koneksi database gagal: " . $conn_notification_apps->connect_error);
}

$conn = mysqli_connect('localhost', 'root', '', 'doc_dashboard');
$conn_master = mysqli_connect('localhost', 'root', '', 'master_data');
