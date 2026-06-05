<?php 
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'kalibrasi_unit');
mysqli_query($conn, "UPDATE db_user_fuel set zoom='$_POST[u]' where username='$_POST[ny]' ");
