<?php
include '../conn.php';
$limit = 10 * 1024;
//$ekstensi =  array('png','jpg','jpeg','gif');
$bln1 = $_POST['bln1'];
$pu = $_POST['pu'];
$nama = $_POST['nama_pejabat'];
//$jumlahFile = count($_FILES['foto']['name']);
//for($x=0; $x<$jumlahFile; $x++){	
	
	$namafile = $_FILES['file']['name'];
	$ukuran = $_FILES['file']['size'];
	$tipefile = $_FILES['file']['type'];
	$tmpfile = $_FILES['file']['tmp_name'];
	//$cek_nama = str_replace('.jpeg','',$namafile);

if($namafile==''){
		echo "<script>
	window.location='../tbl_pejabat?pu=$pu';
	alert('tidak ada foto yang disimpan...');
	</script>";
}elseif($tipefile==!'jpeg'){
		echo "<script>
	window.location='../tbl_pejabat?pu=$pu';
	alert('Ekkstensi file harus [jpeg]');
	</script>";	
}else{
	
	    // Cek apakah file gambar sebelumnya ada di folder foto
        if(is_file('../../Foto/'.$nama.'.jpeg')){ // Jika gambar ada
            unlink($tmpfile, '../../Foto/'.$nama.'.jpeg'); } // Hapus file gambar sebelumnya yang ada di folder images
        // Proses ubah data ke Database
        //$query = "update user set username='$username', foto='$fotobaru' where id_user='$id_user' ";
        //$sql = mysql_query($query); // Eksekusi/ Jalankan query dari variabel $query


			move_uploaded_file($tmpfile, '../../Foto/'.$nama.'.jpeg'); //Simpan ke folder images
				mysqli_query($conn,"update db_pejabat set foto='1' where nama='$nama' "); 
				
	echo "<script>
	window.location='../tbl_pejabat?pu=$pu&bln=$bln1';
	alert('Foto : ".$nama." | berhasil disimpan...');
	</script>";
}

