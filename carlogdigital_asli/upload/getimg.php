<?php 
include"koneksi.php";

$sql = mysqli_query($koneksi,"select judul from db_gambar order by RAND() limit 1");
$rs=mysqli_fetch_array($sql,MYSQLI_NUM);

if ($rs[0]!=[0]){
	echo $rs[0];
}else{
	echo "Failed!";
}
mysqli_free_result($sql);
?>