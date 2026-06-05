<?php
require_once 'vendor/autoload.php';
$client = new Google\Client();
        $client->setApplicationName ('Google Sheets API PHP Quickstart');
        $client->setScopes(Google_Service_Sheets::SPREADSHEETS);
        $client->setAuthConfig('credentials.json');
        $client->setAccessType('offline');
        $client->setPrompt('select_account consent');
        $service = new Google_Service_Sheets($client);
        $spreadsheetId ='1GQRkGViA8n2AEcEiPH4Qcbhr9UqtcCfG-KvyrVxcIPQ';

$range = 'database!A2:AE';
$response = $service->spreadsheets_values->get($spreadsheetId, $range);
$values = $response->getValues();
$akhir = round((count($values)+2)*0.2,0);
//$n=0;
//foreach($values as $row){ 
//$n++;
//}

$batchUpdateRequest = new \Google_Service_Sheets_BatchUpdateSpreadsheetRequest(array(
    'requests' => array(
      'deleteDimension' => array(
          'range' => array(
              'sheetId' => 0,
              'dimension' => "ROWS",
              'startIndex' => 1,
              'endIndex' => $akhir
          ) ) ) ));
$result = $service->spreadsheets->batchUpdate($spreadsheetId, $batchUpdateRequest);


echo "<script>window.location='../dashboard';</script>";
 ?>
