<?php include '../conn.php';
$no_io = $_GET["op"];	
$traksi = $_GET["traksi"];	
//$query = mysqli_query($conn,"SELECT * FROM db_io where no_io='$no_io' ");
//while ($r = mysqli_fetch_array($query)){ 
//echo $r['nik'].'-'.$r['nama'];
//$terpilih = $r['nik'];
//echo '<option value="'.$r['nik'].'" selected>'.$r['nik'].'-'.$r['driver_operator'].'</option>';
//}

//$query2 = mysqli_query($conn,"SELECT * FROM db_master_karyawan where traksi='$traksi' order by nama ");
//while ($r = mysqli_fetch_array($query2)){ 
//if($r['nik']==$terpilih){$dis='disabled';}else{$dis='';}
//echo '<option value="'.$r['nik'].'" $dis>'.$r['nik'].'-'.$r['nama'].'</option>';
//}

//	$_SESSION['io_kalibrasi'] = $no_io;

require_once '../delete-row-google-sheet/vendor/autoload.php';
$client = new Google\Client();
$client->setApplicationName ('Google Sheets API PHP Quickstart');
$client->setScopes(Google_Service_Sheets::SPREADSHEETS);
$client->setAuthConfig('../delete-row-google-sheet/credentials.json');
$client->setAccessType('offline');
$client->setPrompt('select_account consent');
$service = new Google_Service_Sheets($client);
$spreadsheetId ='1GQRkGViA8n2AEcEiPH4Qcbhr9UqtcCfG-KvyrVxcIPQ';
$range = 'Code_IO!A2:D';
$response = $service->spreadsheets_values->get($spreadsheetId, $range);
$kode_io = $response->getValues();

foreach ($kode_io as $row){
	if($traksi==$row[3]){
    if($no_io==$row[0]){$f = 'selected';}else{$f = '';}
		echo '<option value="'.$row[1].'" $f>'.$row[2].'</option>';
	}
}
  ?>