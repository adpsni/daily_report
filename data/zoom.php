
<?php include 'conn.php';
$zoom = $_POST['u'];
mysqli_query($conn, "update db_user set zoom='$zoom' where fullname='$fullname'");
// mysqli_query($conn, "update db_user set zoom='$_POST[u]' where fullname='$_POST[ny]' ");
