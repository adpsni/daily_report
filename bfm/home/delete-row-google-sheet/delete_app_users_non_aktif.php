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

$range = 'Users!A2:J';
$response = $service->spreadsheets_values->get($spreadsheetId, $range);
$values = $response->getValues();

$n = 0;
foreach($values as $row){ $n++;
		if($row[0]==$_GET['userid']){
			//echo $n.'===='.$row[0].'===='.$_GET['userid'];
			$batchUpdateRequest = new \Google_Service_Sheets_BatchUpdateSpreadsheetRequest(array(
			    'requests' => array(
			      'deleteDimension' => array(
			          'range' => array(
			              'sheetId' => 1095048197, //1387982518
			              'dimension' => "ROWS",
			              'startIndex' => $_GET['userrow'],
			              'endIndex' => $_GET['userrow']+1
			          ) ) ) ));
			$result = $service->spreadsheets->batchUpdate($spreadsheetId, $batchUpdateRequest);		
		}
}
//echo "<script>window.location='../vs_carlog';</script";
 ?>
