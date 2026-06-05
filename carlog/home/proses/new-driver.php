<?php include '../conn.php';
require_once '../delete-row-google-sheet/vendor/autoload.php';
$client = new Google\Client();
$client->setApplicationName ('Google Sheets API PHP Quickstart');
$client->setScopes(Google_Service_Sheets::SPREADSHEETS);
$client->setAuthConfig('../delete-row-google-sheet/credentials.json');
$client->setAccessType('offline');
$client->setPrompt('select_account consent');
$service = new Google_Service_Sheets($client);
$spreadsheetId ='1GQRkGViA8n2AEcEiPH4Qcbhr9UqtcCfG-KvyrVxcIPQ';
$range = 'Users!A2:J';
$response = $service->spreadsheets_values->get($spreadsheetId, $range);
$driver = $response->getValues();

echo '<option value="" >-Pilih-</option>';
foreach ($driver as $row){
if($_GET['traksi']==$row[9] ){
echo '<option value="'.$row[2].'" >'.$row[2].'</option>';
}
}

/* $traksi = $_GET["traksi"];
$no_io = $_GET["no_io"];

$query = mysqli_query($conn,"SELECT * FROM db_io where no_io='$no_io' and traksi='$traksi' ");
while ($r = mysqli_fetch_array($query)){ 
	echo '<option value="'.$r['nama'].'" selected>'.$r['nama'].'</option>'; 
}

$query2 = mysqli_query($conn,"SELECT * FROM db_io where traksi='$traksi' ");
while ($r2 = mysqli_fetch_array($query2)){ //$nama= $r['nama'];
echo '<option value="'.$r2['nama'].'" >'.$r2['nama'].'</option>'; 
	//$query2 = mysqli_query($conn,"SELECT * FROM db_io ");
	//while ($r2 = mysqli_fetch_array($query2)){ 
	//if($r2['nama']==$nama){$f='disabled';}else{$f='';}
	//	echo '<option value="'.$r2['nama'].'" $f>'.$r2['nama'].'</option>'; 
	//} 
}  */


?>