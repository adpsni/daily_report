<?php include '../conn.php';
require_once 'vendor/autoload.php';
$client = new Google\Client();
        $client->setApplicationName ('Google Sheets API PHP Quickstart');
        $client->setScopes(Google_Service_Sheets::SPREADSHEETS);
        $client->setAuthConfig('credentials.json');
        $client->setAccessType('offline');
        $client->setPrompt('select_account consent');
        $service = new Google_Service_Sheets($client);
        $spreadsheetId ='1GQRkGViA8n2AEcEiPH4Qcbhr9UqtcCfG-KvyrVxcIPQ';
        
$RW		 		= $_GET['RW2'];
$USERID 		= $_GET['USERID2'];
$PASS 			= $_GET['PASS2'];
$DISPLAYNAME 	= $_GET['DISPLAYNAME2'];
$NIK 			= $_GET['NIK2'];
$ROLE 			= $_GET['ROLE2'];
$REGION 		= $_GET['REGION2'];
$KODE_IO 		= $_GET['KODE_IO2'];
$NO_HP 			= $_GET['NO_HP2'];
$ESTATE 		= $_GET['ESTATE2'];
$TRAKSI 		= $_GET['TRAKSI2'];


$list_range_Code_IO = 'Code_IO!A2:D';
$response = $service->spreadsheets_values->get($spreadsheetId, $list_range_Code_IO);
$list_Code_IO = $response->getValues();

$list_range_Users = 'Users!A2:J';
$response2 = $service->spreadsheets_values->get($spreadsheetId, $list_range_Users);
$list_Users = $response2->getValues();

$n_Code_IO = $n_Users = 0;
//foreach($list_Code_IO as $row_Code_IO){ if($row_Code_IO[0]==$KODE_IO){ $n_Code_IO++; } }
foreach($list_Users as $row_Users){ 
	if($row_Users[0]==$USERID){ $n_Users++; } 
	if($row_Users[6]==$KODE_IO ){ $n_Code_IO++; }
}	
		

if($n_Users>0){
	echo "<script>alert('Users : ".strtolower($USERID). " sudah ada....');window.location='../k-users-io?region=$REGION';</script>";
}if($n_Code_IO>0){
	echo "<script>alert('Kode IO : ".$KODE_IO. " sudah ada....');window.location='../k-users-io?region=$REGION';</script>";
}else{
	//$range_Code_IO = 'Code_IO';
	//$values_Code_IO = [ [$KODE_IO,$NIK,strtoupper($DISPLAYNAME),$TRAKSI], ];
	//$body_Code_IO = new Google_Service_Sheets_ValueRange([ 'values' => $values_Code_IO ]);
	//$params_Code_IO = ['valueInputOption' => 'RAW'];
	//$insert_Code_IO = ['InsertDataOption' => 'INSERT_ROWS'];
	//$service->spreadsheets_values->append($spreadsheetId, $range, $body_Code_IO, $params_Code_IO, $insert_Code_IO);	
	
	$range = 'Users!A'.$RW.':J'.$RW;
	$values = [ [strtolower($USERID),$PASS,ucwords($DISPLAYNAME),$NIK,$ROLE,$REGION,$KODE_IO,$NO_HP,$ESTATE,$TRAKSI], ];
	$body = new Google_Service_Sheets_ValueRange([ 'values' => $values ]);
	$params = ['valueInputOption' => 'RAW'];
	$insert = ['InsertDataOption' => 'INSERT_ROWS'];
	$service->spreadsheets_values->append($spreadsheetId, $range, $body, $params, $insert);

echo "<script>alert('Users : ".strtolower($USERID). " berhasil ditambah....');window.location='../k-users-io?region=$REGION';</script>";
}


?>