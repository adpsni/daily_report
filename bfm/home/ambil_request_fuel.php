<?php include 'conn.php';
error_reporting(E_ALL ^ E_NOTICE);
ini_set('display_errors','Off');
error_reporting(0);

//======================================
//$feed = 'https://docs.google.com/spreadsheets/d/e/2PACX-1vQe9vgJ0Z_aUKx-zfMRKOAvEvoiPUTMnWAyTeW5YCnd2fmeNwRyeQQM3PZKIpogTURbJeDw3JobQRst/pub?gid=2115208679&single=true&output=csv';
$feed = 'https://docs.google.com/spreadsheets/d/e/2PACX-1vQe9vgJ0Z_aUKx-zfMRKOAvEvoiPUTMnWAyTeW5YCnd2fmeNwRyeQQM3PZKIpogTURbJeDw3JobQRst/pub?gid=2115208679&single=true&output=csv';
$keys = array();
$newArray = array();
function csvToArray($file, $delimiter) { 
	if (($handle = fopen($file, 'r')) !== FALSE) { 
		$i = 0; 
		while (($lineArray = fgetcsv($handle, 4000, $delimiter, '"')) !== FALSE) { 
			for ($j = 0; $j < count($lineArray); $j++) { 
				$arr[$i][$j] = $lineArray[$j]; 
			} 
			$i++; 
		} 
		fclose($handle); 
	} 
	return $arr; 
} 

$data = csvToArray($feed, ',');
$count = count($data) - 1;
$labels = array_shift($data);  
foreach ($labels as $label) {
$keys[] = $label;
}
for ($j = 0; $j < $count; $j++) {$d = array_combine($keys, $data[$j]);
$newArray[$j] = $d;
}
//====================================== 
foreach ($newArray as $value) {
	if ($value['Estate'] == 'Metro / Region') {$estate_hasil = 'Metro/Region';}else{$estate_hasil=$value['Estate'];}
	//if(strtoupper($value['Purpose'])=='PENGISIAN BBM' or strtoupper($value['Purpose'])=='PERMINTAAN BBM'){
		$ck = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM db_request_fuel where ID='".$value['ID']."' "));
		// if($ck>0){
		// 	mysqli_query($conn,"UPDATE db_request_fuel set USER_ID='".$value['User']."', DATE_CREATE='".date("Y-m-d H:m:s", strtotime($value['Date Trans']))."', 
		// 	DATE='".date("Y-m-d", strtotime($value['Date']))."', CODE_IO='".$value['Code IO']."', CODE_NIK='".$value['NIK']."', 
		// 	CODE_DRIVER='".$value['Driver']."', CODE_GROUP='".substr($value['Code IO'],4,2)."', CODE_REGION='".$value['Region']."', 
		// 	CODE_TRAKSI='".$value['Traksi']."', CODE_ESTATE='$estate_hasil', 
		// 	LAST_HM='".$value['End KM/HM']."', FUEL_REQUEST='".$value['Output']."', FOTO_KM='".$value['Photo of End KM/HM']."', 
		// 	REMARKS='".$value['Keperluan']."' where ID='".$value['ID']."' ");
		// }else{
		if($ck == 0){
			mysqli_query($conn,"INSERT INTO db_request_fuel set ID='".$value['ID']."', USER_ID='".$value['User']."', 
			DATE_CREATE='".date("Y-m-d H:m:s", strtotime($value['Date Trans']))."', DATE='".date("Y-m-d", strtotime($value['Date']))."', 
			CODE_IO='".$value['Code IO']."', CODE_NIK='".$value['NIK']."', CODE_DRIVER='".$value['Driver']."', CODE_GROUP='".substr($value['Code IO'],4,2)."',
			CODE_REGION='".$value['Region']."', CODE_TRAKSI='".$value['Traksi']."', CODE_ESTATE='$estate_hasil',
			LAST_HM='".$value['End KM/HM']."', FUEL_REQUEST='".$value['Output']."', FOTO_KM='".$value['Photo of End KM/HM']."', REMARKS='".$value['Keperluan']."' ");
		}
	//}
	echo $value['ID'].'<br>';
}


/* $in_fuel = mysqli_query($conn,"SELECT * FROM db_input_fuel ");
while ($r = mysqli_fetch_array($in_fuel)) {
	$id_in = $r['id'];
	$reqs = mysqli_query($conn,"SELECT * FROM db_request_fuel where ID='$id_in' ");
	while ($r2 = mysqli_fetch_array($reqs)) {
		$fotonya = $r2['FOTO_KM'];
	}
	
mysqli_query($conn,"UPDATE db_input_fuel set foto_km='$fotonya' where id='$id_in' ");
} */
if(isset($_GET['code_region'])){$code_region = $_GET['code_region']; }else{$code_region = '';}
echo "<script>window.location='k-request?code_region=".$_GET['code_region']."';</script>";
?>