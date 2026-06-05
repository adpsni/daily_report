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
		echo '<option value="" >-Pilih-</option>';
foreach ($nama as $row){
	if($row[4]=='Driver'){
		if($row[9]==$_GET['traksi']){
			echo '<option value="'.$row[2].'" >'.$row[2].'</option>';
		}
	}
}
?>