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
        
$RW		 		= $_GET['RW3'];
$DISPLAYNAME 	= $_GET['DISPLAYNAME3'];
$NIK 			= $_GET['NIK3'];
$REGION 		= $_GET['REGION3'];
$KODE_IO 		= $_GET['KODE_IO3'];
$TRAKSI 		= $_GET['TRAKSI3'];

$list_range_Code_IO = 'Code_IO!A2:D';
$response = $service->spreadsheets_values->get($spreadsheetId, $list_range_Code_IO);
$list_Code_IO = $response->getValues();

$n_Code_IO = 0;
foreach($list_Code_IO as $row_IO){ 
	if($row_IO[0]==strtoupper($KODE_IO)){ $n_Code_IO++; } 
}	
		

if($n_Code_IO>0){
	echo "<script>alert('Kode IO : ".strtoupper($KODE_IO). " sudah ada....');window.location='../k-users-io?region=$REGION';</script>";
}else{
	$range_Code_IO = 'Code_IO!A'.$RW.':D'.$RW;
	$values_Code_IO = [ [strtoupper($KODE_IO),$NIK,strtoupper($DISPLAYNAME),$TRAKSI], ];
	$body_Code_IO = new Google_Service_Sheets_ValueRange([ 'values' => $values_Code_IO ]);
	$params_Code_IO = ['valueInputOption' => 'RAW'];
	$insert_Code_IO = ['InsertDataOption' => 'INSERT_ROWS'];
	$service->spreadsheets_values->append($spreadsheetId, $range_Code_IO, $body_Code_IO, $params_Code_IO, $insert_Code_IO);	

echo "<script>alert('Kode IO : ".strtoupper($KODE_IO). " berhasil ditambah....');window.location='../k-users-io?region=$REGION';</script>";
}


?>