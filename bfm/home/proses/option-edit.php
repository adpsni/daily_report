<?php include '../conn.php';
$no_io = $_GET["io"];
$nik = $_GET["nik"];
$traksi = $_GET["traksi"];	
$tgl = date("Y-m-d", strtotime($_GET["tgl"]));

$query = mysqli_query($conn,"SELECT * FROM db_input_kalibrasi where nik='$nik' and tgl_input='$tgl' and no_io='$no_io' ");
while ($r = mysqli_fetch_array($query)){ $terpilih = $r['nik'];
	$query = mysqli_query($conn,"SELECT * FROM db_master_karyawan where nik='$terpilih' ");
	while ($r2 = mysqli_fetch_array($query)){$nama = $r2['nama']; }
	echo '<option value="'.$r['nik'].'" selected>'.$r['nik'].'-'.$nama.'</option>';
}

$query = mysqli_query($conn,"SELECT * FROM db_master_karyawan where traksi='$traksi' order by nama ");
while ($r = mysqli_fetch_array($query)){ 
if($r['nik'] == $_GET["nik"]){$dis='disabled';}else{$dis='';}
echo '<option value="'.$r['nik'].'" $dis>'.$r['nik'].'-'.$r['nama'].'</option>';
}

	//$_SESSION['io_kalibrasi'] = $no_io;
  ?>