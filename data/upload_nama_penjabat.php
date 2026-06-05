
	<div class="container">
		<h2 style="text-align: center;">UPLOAD MULTI FILE PHP</h2>
		<?php
		if(isset($_GET['alert'])){
			if($_GET['alert']=="gagal_ukuran"){
				?>
				<div class="alert alert-warning">
					<strong>Warning!</strong> Ukuran File Terlalu Besar
				</div>
				<?php
			}elseif ($_GET['alert']=="gagal_ektensi") {
				?>
				<div class="alert alert-warning">
					<strong>Warning!</strong> Ekstensi Gambar Tidak Diperbolehkan
				</div>
				<?php
			}elseif ($_GET['alert']=="simpan") {
				?>
				<div class="alert alert-success">
					<strong>Success!</strong> Gambar Berhasil Disimpan
				</div>
				<?php
			}				
		}
		?>
		<form action="proses_act.php" method="post" enctype="multipart/form-data">			
			<div class="form-group">
				<label>Foto :</label>
				<input type="file" name="foto[]" required="required"  multiple />
				<p style="color: red">Ekstensi yang diperbolehkan .jpeg</p>
			</div>			
			<input type="submit" name="foto" value="Simpan" class="btn btn-primary">
		</form>
	</div>


<?php
if(isset($_GET['foto'])){
$limit = 10 * 1024 * 1024;
$ekstensi =  array('jpeg'); //array('png','jpg','jpeg','gif');
$jumlahFile = count($_FILES['foto']['name']);
 
for($x=0; $x<$jumlahFile; $x++){
	$namafile = $_FILES['foto']['name'][$x];
	$tmp = $_FILES['foto']['tmp_name'][$x];
	$tipe_file = pathinfo($namafile, PATHINFO_EXTENSION);
	$ukuran = $_FILES['foto']['size'][$x];	
	if($ukuran > $limit){
		header("location:index.php?alert=gagal_ukuran");		
	}else{
		if(!in_array($tipe_file, $ekstensi)){
			header("location:index.php?alert=gagal_ektensi");			
		}else{		
			move_uploaded_file($tmp, 'Foto/'.$namafile);
			$x = date('d-m-Y').'-'.$namafile;
			mysqli_query($koneksi,"INSERT INTO gambar VALUES(NULL, '$x')");
			header("location:index.php?alert=simpan");
		}
	}
}

}
?>