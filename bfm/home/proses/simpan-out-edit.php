<?php include '../conn.php';	
$id = $_GET["id"];
$no_io = $_GET["no_io"];
$no_bon = $_GET["no_bon"];
$tgl_create = $_GET["tgl_create"];	
$tgl_input = date('Y-m-d',strtotime($_GET["tgl_input"]));
$gkp=$r['kelompok'];
$kode=substr($r['no_io'],5,2);
//	$lnk = mysqli_query($conn,"SELECT * FROM db_nama_kendaraan where no_io='$no_io' ");
//	while ($r = mysqli_fetch_array($lnk)){$gkp=$r['gkp']; $kode=$r['kode']; }
$nik = $_GET["nik"];
$driver = $_GET["driver"];
$hm_awal = str_replace('.','',$_GET["hm_awal"]);
$hm_ahir = str_replace('.','',$_GET["hm_ahir"]);
$total_hm = str_replace('.','',$_GET["total_hm"]);

$fuel_kalibrasi = str_replace('.','',$_GET["fuel_kalibrasi"]);
$fuel_manual = str_replace('.','',$_GET["fuel_manual"]);
$fuel_driver = str_replace('.','',$_GET["fuel_driver"]);

$rasio_kalibrasi = $_GET["rasio_kalibrasi"];
$pengisian_ke = $_GET["pengisian_ke"];
$region = $_GET["region"];
$traksi = $_GET["traksi"];
$estate = $_GET["estate"];
$keterangan = $_GET["keterangan"];
$spbu = $_GET["spbu"];
$reservasi = $_GET["reservasi"];
$terakhir_kalibrasi = date('Y-m-d',strtotime($_GET["terakhir_kalibrasi"]));
$foto_km = $_GET["foto_km"];
$keperluan = $_GET["keperluan"];

$query = mysqli_query($conn, "SELECT * FROM db_input_fuel WHERE id='$id' ");
/* if(mysqli_num_rows($query)==0 ){
mysqli_query($conn,"INSERT INTO db_input_fuel set
				id='$id',
				no_bon='$no_bon',
				tgl_create='$tgl_create',
				tgl_input='$tgl_input',
				no_reservasi='$reservasi',
				spbu='$spbu',
				gkp='$gkp',
				kode='$kode',
				no_io='$no_io',
				nik='$nik',
				driver='$driver',
				hm_awal='$hm_awal',
				hm_ahir='$hm_ahir',
				total_hm='$total_hm',
				terakhir_kalibrasi='$terakhir_kalibrasi',
				fuel_kalibrasi='$fuel_kalibrasi',
				rasio_kalibrasi='$rasio_kalibrasi',
				fuel_driver='$fuel_driver',
				fuel_manual='$fuel_manual',
				pengisian_ke='$pengisian_ke',
				region='$region',
				traksi='$traksi',
				estate='$estate',
				keterangan='$keterangan',
				keperluan='$keperluan',
				foto_km='$foto_km',
				user_name='$username',
				comp_bon='$comp',
				ip_bon='$ip'
				");
}else{ */
mysqli_query($conn,"UPDATE db_input_fuel set 
				no_bon='$no_bon',
				no_reservasi='$reservasi',
				spbu='$spbu',
				gkp='$gkp',
				kode='$kode',
				no_io='$no_io',
				nik='$nik',
				driver='$driver',
				hm_awal='$hm_awal',
				hm_ahir='$hm_ahir',
				total_hm='$total_hm',
				terakhir_kalibrasi='$terakhir_kalibrasi',
				fuel_kalibrasi='$fuel_kalibrasi',
				rasio_kalibrasi='$rasio_kalibrasi',
				fuel_driver='$fuel_driver',
				fuel_manual='$fuel_manual',
				region='$region',
				traksi='$traksi',
				estate='$estate',
				keterangan='$keterangan',
				keperluan='$keperluan' where id='$id' ");
}

mysqli_query($conn,"UPDATE db_request_fuel set STATUS='DONE', POST_BY='$username', POST_DATE='$waktu' where ID='$id' ");
					
	//echo "<script>window.location='../out-fuel';</script";
	echo "<script>window.location='../k-list';</script>";
	

?>