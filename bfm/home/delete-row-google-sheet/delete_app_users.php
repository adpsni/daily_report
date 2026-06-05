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
        //$range = 'database!A2:Z4000';
//https://docs.google.com/spreadsheets/d/e/2PACX-1vQe9vgJ0Z_aUKx-zfMRKOAvEvoiPUTMnWAyTeW5YCnd2fmeNwRyeQQM3PZKIpogTURbJeDw3JobQRst/pub?gid=1545722011&single=true&output=csv

$n1 = date("Y-m-d",strtotime("-0 days",time()));
$n2 = date("Y-m-d",strtotime("-1 days",time()));
$range = 'database_coba!A2:AE';
$rsortku = array();
$response = $service->spreadsheets_values->get($spreadsheetId, $range);
$values = $response->getValues();
if(empty($values)){
}else{
	$r=2;	
	foreach($values as $row){$r++;	
	array_push($rsortku, array('n'=>$r, 'id'=>$row[0], 'tgl'=> date("Y-m-d", strtotime($row[3])), 'io'=>$row[5] ));
	}
}

rsort($rsortku);
foreach($rsortku as $key=>$rw){
	//echo $rw['n'].'|'.$rw['id'].'|'.$rw['tgl'].'|'.$rw['io'].'<br>';
		if(date("Y-m-d", strtotime($rw['tgl'])) < $n2){
			$batchUpdateRequest = new \Google_Service_Sheets_BatchUpdateSpreadsheetRequest(array(
			    'requests' => array(
			      'deleteDimension' => array(
			          'range' => array(
			              'sheetId' => 1545722011,
			              'dimension' => "ROWS",
			              'startIndex' => $rw['n'],
			              'endIndex' => $rw['n']+1
			          ) ) ) ));
			$result = $service->spreadsheets->batchUpdate($spreadsheetId, $batchUpdateRequest);		
		}
}
//echo "<script>window.location='../vs_carlog';</script";
 ?>
