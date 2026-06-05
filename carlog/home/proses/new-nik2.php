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
$nama = $response->getValues();


foreach ($nama as $row){
    if($_GET['traksi']==$row[9] and $_GET['nama']==$row[2] ){
        echo $row[3];
    }
}

?>