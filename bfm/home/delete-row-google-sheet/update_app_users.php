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
        
$RW 			= 'Users!A'.$_GET['RW'].':J'.$_GET['RW'];
$USERID 		= $_GET['USERID'];
$PASS 			= $_GET['PASS'];
$DISPLAYNAME 	= ucwords($_GET['DISPLAYNAME']);
$NIK 			= $_GET['NIK'];
$ROLE 			= $_GET['ROLE'];
$REGION 		= $_GET['REGION'];
$KODE_IO 		= $_GET['KODE_IO'];
$NO_HP 			= $_GET['NO_HP'];
$ESTATE 		= $_GET['ESTATE'];
$TRAKSI 		= $_GET['TRAKSI'];

$range = $RW;
$values = [ [$USERID,$PASS,$DISPLAYNAME,$NIK,$ROLE,$REGION,$KODE_IO,$NO_HP,$ESTATE,$TRAKSI], ];
$body = new Google_Service_Sheets_ValueRange([ 'values' => $values ]);
$params = [ 'valueInputOption' => 'RAW' ];		
$result = $service->spreadsheets_values->update($spreadsheetId, $range, $body, $params);

echo "<script>window.location='../k-users-io?region=$REGION';</script>";
?>