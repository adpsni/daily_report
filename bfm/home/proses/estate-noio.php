<?php include '../conn.php';

//$search_array = array('user_from','lucky_draw_id','prize_id');
//if (in_array('prize_id', $search_array)) {
//    echo "The 'prize_id' element is in the array";
//}

//=================================================
$estate = $_GET["estate"];
$traksi = $_GET["traksi"];
if(isset($_GET["noio"])){
	echo '<option value="'.$_GET["noio"].'" selected>'.$_GET["noio"].'</option>'; 
}else{
	echo '<option value="" selected>-Pilih-</option>';
}	
//$query = mysqli_query($conn,"SELECT * FROM db_io where traksi='$traksi' group by estate order by estate ");
//while ($r = mysqli_fetch_array($query)){ $estate = $r['estate'];
	//echo '<optgroup label="'.$estate.'" >';
	//$query2 = mysqli_query($conn,"SELECT * FROM db_io where traksi='$traksi' and estate='$estate' order by estate,no_io ");
	//while ($r = mysqli_fetch_array($query2)){
	//echo "<option value=".$r['no_io'].">".$r['no_io']."</option>"; }
	//echo '</optgroup>';
//}

	//$query = mysqli_query($conn,"SELECT * FROM db_io_new where traksi='$traksi' group by no_io order by no_io ");
	//while ($r = mysqli_fetch_array($query)){
	//	echo '<option value="'.$r['no_io'].'">'.$r['no_io'].'</option>'; 
	//} 


	require_once '../delete-row-google-sheet/vendor/autoload.php';
	$client = new Google\Client();
			$client->setApplicationName ('Google Sheets API PHP Quickstart');
			$client->setScopes(Google_Service_Sheets::SPREADSHEETS);
			$client->setAuthConfig('../delete-row-google-sheet/credentials.json');
			$client->setAccessType('offline');
			$client->setPrompt('select_account consent');
			$service = new Google_Service_Sheets($client);
			$spreadsheetId ='1GQRkGViA8n2AEcEiPH4Qcbhr9UqtcCfG-KvyrVxcIPQ';
	
	$list_Code_IO = 'Code_IO!A2:D';
	$response = $service->spreadsheets_values->get($spreadsheetId, $list_Code_IO);
	$list_IO = $response->getValues();

foreach ($list_IO as $row) {
	if ($row[3] == $traksi) {
		echo '<option value="' . $row[0] . '">' . $row[0] . '</option>';
	}
}

?>