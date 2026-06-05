<?php include '../conn.php';
$no_io = $_GET["op"];	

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
$data = array();
foreach ($kode_io as $row){
	if($no_io==$row[1]){
        array_push($data, array('nik'=>$row[1], 'driver'=>$row[2]));
	}
}
echo json_encode($data);
  ?>