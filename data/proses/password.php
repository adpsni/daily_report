<?php include '../conn.php';
$fullname = $_POST['fn'];

$qr = mysqli_query($conn,"select * From db_user where fullname='$fullname' ");
if(mysqli_num_rows($qr)==0){$pass = '';}else{
while ($bf = mysqli_fetch_array($qr)){ $pass = $bf['pass']; } }
if($_COOKIE['pass']==$pass){echo $pass; }else{echo '';}
?>

