<?php include '../conn.php';
$lst=mysqli_query($conn, "SELECT * from db_menu_detail where id='4' and scdl_bln='1' and sub_menu='".$_GET['detail']."' ");
while($r = mysqli_fetch_array($lst)) { 
    $data = $r['id_detail'] ; 
}   
echo $data;

?>