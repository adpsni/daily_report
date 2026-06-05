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
$list_driver = $response->getValues();

$traksi = $_GET["traksi"];
echo "<option value='' selected>-Pilih-</option>";

foreach ($list_driver as $row){
        //if($_GET["laporan"]==1){//Kendaraan
            if( ($traksi==$row[9] or $traksi==$row[8])  ){ //and (substr($row[6],4,2)=='DT' or substr($row[6],4,2)=='LT')
                echo '<option value="' . $row[8] . '-' . $row[1] . '-' . $row[2] . '">' . $row[8] . '-' . $row[1] . '-' . $row[2] . '</option>';
            }
        //}else if($_GET["laporan"]==2){//Alat Berat
        //    if( ($traksi==$row[9] or $traksi==$row[8]) and (substr($row[6],4,2)=='BD' or substr($row[6],4,2)=='BL' or substr($row[6],4,2)=='CB' or 
        //        substr($row[6],4,2)=='CM' or substr($row[6],4,2)=='EX' or substr($row[6],4,2)=='FL' or 
        //        substr($row[6],4,2)=='FT' or substr($row[6],4,2)=='GD' or substr($row[6],4,2)=='KM' or 
        //        substr($row[6],4,2)=='WA' or substr($row[6],4,2)=='WN') ){
        //        echo '<option value="' . $row[8] . '-' . $row[1] . '-' . $row[2] . '">' . $row[8] . '-' . $row[1] . '-' . $row[2] . '</option>';
        //    }
        //}else if($_GET["laporan"]==3) { //Mesin Penunjang
        //    if(($traksi==$row[9] or $traksi==$row[8]) and (substr($row[6],4,2)=='GS' or substr($row[6],4,2)=='PP') ){
        //        echo '<option value="' . $row[8] . '-' . $row[1] . '-' . $row[2] . '">' . $row[8] . '-' . $row[1] . '-' . $row[2] . '</option>';
        //    }
        //}
}
 ?>