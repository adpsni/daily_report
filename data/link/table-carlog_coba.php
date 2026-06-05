<?php include '../conn.php'; include '../fungsi.php';
$no = 0; $list=array();
$kode = $_GET['kode'];
$pu = $_GET['pu'];
//$pilih = $_GET['pilih'];
if($kode=='tgl'){
	$pilih = date("Y-m-d", strtotime($_GET['pilih']));
	$sub = "no_io";
	$whr = " tgl='$pilih' order by tgl,no_io ";
}elseif($kode=='noi'){
	$pilih = $_GET['pilih'];
	$sub = "tgl";
	$whr = "no_io='$pilih' order by tgl,no_io ";
}elseif($kode=='drv'){
	$pilih = $_GET['pilih'];
	$sub = "tgl";
	$whr = "driver='$pilih' order by tgl,driver ";
}
$data = mysqli_query($conn_carlog, "SELECT * FROM db_carlog where $whr "); 
while ($r = mysqli_fetch_array($data)) { 
array_push($list, array('tgl'=>$r['tgl'],'no_io'=>$r['no_io'],'driver'=>$r['driver'],'jam_awal'=>$r['jam_awal'],'jam_ahir'=>$r['jam_ahir'],'total_jam'=>$r['total_jam'],
'hm_awal'=>$r['hm_awal'],'hm_ahir'=>$r['hm_ahir'],'total_hm'=>$r['total_hm'],'dari'=>$r['dari'],'tujuan'=>$r['tujuan'],'keperluan'=>$r['keperluan'],
'output'=>$r['output'],'sat'=>$r['sat'],'blok'=>$r['blok'],'lokasi'=>$r['estate'].$r['divisi'] ));
}

$output = array("data" => $list );
//output to json format
echo json_encode($output);
//echo json_encode($list);
?>
