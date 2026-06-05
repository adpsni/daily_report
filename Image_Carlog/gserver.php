<?php 
//Koneksi database MySQL - PHP 
$host = "localhost"; //Nama Host Server (localhost sebagai default) 
$user = "root"; // Nama Pengguna 
$pass = ""; // Kata Sandi 
$dbase = "db_polisik3"; // Nama Database 
$koneksi = mysqli_connect($host,$user,$pass,$dbase); 

//Tempat input data
$nama_file		= $_POST['nama_file'];
$encode_base64      = $_POST['encode_base64'];

//Kode perintah ini digunakan jika tidak membuat custom nama file dari aplikasi.
//$filename = "bukti-foto_";

$snow = strtotime(date("Y-m-d H:i:s")); 
$gambar = $nama_file . $snow . ".png"; 

//Jika tidak upload gambar atau gagal konversi file ke Encode Base64.
if($encode_base64 == null || $encode_base64 == ''){
 $query = "INSERT INTO tbl_indoor VALUES (null, '$nama_file','')";
}

//Jika ada upload gambar.
else{
  $query = "INSERT INTO tbl_indoor VALUES (null, '$nama_file',  '$gambar')";
}

$result = mysqli_query($koneksi, $query); 

//Jika tidak ada error dalam upload gambar ke dalam MySQL.
if($result){
//Melakukan Deskripsi Code Base64 menjadi file utuh.
$bin = base64_decode(str_replace(array('-', '_',' ','\n'), array('+', '/','+',' '), $Encode_Base64)); 

//Menambahkan file gambar baru setelah upload ke dalam hosting / server.
$ifp = fopen("daily_report/Image_Carlog/". $gambar, "wb"); 
fwrite( $ifp, $bin ); 
fclose( $ifp ); 
}

//Jika gagal upload gambar ke dalam MySQL.
else{
echo"2";
}

//Menutupi koneksi MySQL
mysqli_close($koneksi); 

?>