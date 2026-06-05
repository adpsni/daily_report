<?php 
error_reporting(E_ALL ^ E_NOTICE);
ini_set('display_errors','Off');
$db_host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "doc_carlog";
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

$draw = $_POST['draw'];
$row = $_POST['start'];
$rowperpage = $_POST['length']; // Rows display per page
$columnIndex = $_POST['order'][0]['column']; // Column index
$columnName = $_POST['columns'][$columnIndex]['data']; // Column name
$columnSortOrder = $_POST['order'][0]['dir']; // asc or desc
//$searchValue = $_POST['search']['value']; // Search value
$searchValue = mysqli_real_escape_string($conn,$_POST['search']['value']); // Search value

$no = 0; $list=array();
$sub = "tgl";
//$traksi = $_GET['traksi'];

$searchBynm = substr($_POST['searchBynm'],0,9);
$searchByta = date('Y-m-d', strtotime($_POST['searchByta']));
$searchByth = date('Y-m-d', strtotime($_POST['searchByth']));

$searchQuery = " ";
$searchQuery = " and (nik like '%".$searchBynm."%' and tgl BETWEEN '".$searchByta."' AND '".$searchByth."' ) ";
//$whr = " tgl BETWEEN '$tgl_awal' and '$tgl_ahir' and nik='$nik' order by tgl,no_io ";

$sel = mysqli_query($conn,"select count(*) as allcount from db_carlog_driver WHERE 1 ".$searchQuery);
$records = mysqli_fetch_assoc($sel);
$totalRecords = $records['allcount'];

$sel = mysqli_query($conn,"select count(*) as allcount from db_carlog_driver WHERE 1 ".$searchQuery);
$records = mysqli_fetch_assoc($sel);
$totalRecordwithFilter = $records['allcount'];

$empQuery = "select * from db_carlog_driver WHERE 1 ".$searchQuery." order by tgl,no_io ".$columnSortOrder." limit ".$row.",".$rowperpage;
$empRecords = mysqli_query($conn, $empQuery);
$data = array();

while ($row = mysqli_fetch_assoc($empRecords)) {
	$dver = mysqli_query($conn, "SELECT * FROM db_carlog_validasi where id='".$row['id']."' "); 
	if(mysqli_num_rows($dver)>0){ 
		while ($r2 = mysqli_fetch_array($dver)) {
		$no_io=$r2['no_io']; $driver=$r2['driver']; $jam_awal=$r2['jam_awal']; $jam_ahir=$r2['jam_ahir'];
		$total_hm=$r2['total_hm']; $lokasi_kerja = str_replace($r2['dari'],'Mill ','').str_replace($r2['tujuan'],'Mill ','');
		$keperluan=$r2['keperluan']; $output=$r2['output']; $sat=$r2['sat'];
		$konversi=$r2['konversi']; $blok=$r2['blok']; $estate=$r2['estate'].$r2['divisi']; 
		} 
	}else{
		$no_io=$r['no_io']; $driver=$r['driver']; $jam_awal=$r['jam_awal']; $jam_ahir=$r['jam_ahir']; $total_hm=$r['total_hm'];
		$lokasi_kerja = str_replace($r['dari'],'Mill ','').str_replace($r['tujuan'],'Mill ','');
		$keperluan=$r['keperluan']; $output=$r['output']; $sat=$r['sat'];
		$konversi=$r['konversi']; $blok=$r['blok_ver']; $estate=$r['estate_ver'].$r['divisi_ver']; 
	}
	
	$time1 = $jam_awal;
	$time2 = $jam_ahir; 

	$diff  = strtotime($time2) - strtotime($time1);
	$jam   = floor($diff / (60 * 60));
	$menit = $diff - ( $jam * (60 * 60) );
	$detik = $diff % 60;
	$total_jam = sprintf("%02d",$jam).':'.sprintf("%02d",floor( $menit / 60 ));	
	
//array_push($list, array('tgl'=>$r['tgl'],'no_io'=>$r['no_io'],'driver'=>$driver,'total_jam'=>$total_jam,
//'total_hm'=>$total_hm,'lokasi_kerja'=>$lokasi_kerja,'keperluan'=>$keperluan,
//'output'=>$output,'sat'=>$sat,'konversi'=>$konversi,'blok'=>$blok,'estate'=>$estate, 'status'=>$status ));
	
    $data[] = array(
    		"tgl"		=>date("d-m-Y", strtotime($row['tgl'])),
    		"no_io"		=>$row['no_io'],
    		"keperluan"	=>$row['keperluan'],
    		"total_hm"	=>$row['total_hm'],
			"estate"	=>$row['estate'],
    		"blok"		=>$row['blok'],
			"output"	=>$row['output'],
			"konversi"	=>$row['konversi'],
			"sat"	=>$row['sat']
    	);
}

$response = array(
    "draw" => intval($draw),
    "iTotalRecords" => $totalRecords,
    "iTotalDisplayRecords" => $totalRecordwithFilter,
    "aaData" => $data
);

echo json_encode($response);