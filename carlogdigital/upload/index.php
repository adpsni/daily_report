<?php 

include "koneksi.php";

$judul = time().".png";
$target_dir ='daily_report/carlogdigital/upload/';
$data = file_get_contents('php://input');

if(!(file_put_contents($target_dir.$judul,$data) === FALSE)){
	

$sql=mysqli_query($koneksi,"insert into db_gambar Values ('','$judul')");
if ($sql === true){
	echo "Input Berhasil!";

} else {
	echo "Input Gagal!";
}
}

?>