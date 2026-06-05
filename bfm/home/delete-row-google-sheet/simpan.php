<?php 
error_reporting(E_ALL ^ E_NOTICE);
ini_set('display_errors','Off');
include '../conn.php'; include 'data.php';	
//$tgl_input = date('Y-m-d',strtotime($_GET["tgl_input"]));
$row_delete = 0;
foreach ($newArray as $value) { $row_delete++;

		$time1 = $value["Start Hour"];
		$j1 = explode(':', $time1);
		if(strpos( $time1, 'AM') === false && $j1[0] !== '12'){ $j1[0] = $j1[0] ;} //+12
		elseif(strpos( $time1, 'PM') === false && $j1[0] == '12'){$j1[0] = '00';}
		$jam1 = preg_replace("/[^0-9 :]/", '', implode(':', $j1));
		
		$time2 = $value["End Hour"];
		$j2 = explode(':', $time2);
		if (strpos( $time2, 'AM') === false && $j2[0] !== '12') {$j2[0] = $j2[0] ;} //+12
		else if (strpos( $time2, 'PM') === false && $j2[0] == '12') {$j2[0] = '00';}
		$jam2 = preg_replace('/[^0-9 :]/', '', implode(':', $j2));

		$diff  = strtotime($jam2) - strtotime($jam1);
		$jam   = floor($diff / (60 * 60));
		$menit = $diff - ( $jam * (60 * 60) );
		$detik = $diff % 60;
		$total_jam = $jam.'.'.floor( $menit / 60 );	
		
	if($value["Estate"]=='Metro / Region'){$estate='Metro/Region';
	}elseif($value["Estate"]==''){$estate=$value["Traksi"];
	}else{$estate=$value["Estate"];}
	$area = str_replace(" ","_",$value["Area"]);
	$g = mysqli_query($conn, "SELECT * FROM db_traksi WHERE region='".$value["Region"]."' ");
	while($r = mysqli_fetch_array($g)){ $region = $r['id_region']; }		
	
		$kode = substr($value["Code IO"],4,2);
		$tgl = 	date("Y-m-d", strtotime( $value["Date"] )); //substr($value["Date"],7,4).'-'.substr($value["Date"],4,2).'-'.substr($value["Date"],1,2) ));
		$tgl_transaksi = date("Y-m-d H:m:s", strtotime( $value["Date Trans"] ));//substr($value["Date Trans"],7,4).'-'.substr($value["Date Trans"],4,2).'-'.substr($value["Date Trans"],1,2).' '.substr($value["Date Trans"],12,8) ));
	$g = mysqli_query($conn, "SELECT * FROM db_kelompok WHERE kode='".substr($value["Code IO"],4,2)."' ");
	while($r = mysqli_fetch_array($g)){ $gkp = $r['gkp']; }
	$query = mysqli_query($conn, "SELECT * FROM db_carlog_driver WHERE id='".$value["ID"]."' ");
	//if(strlen($value["ID"])>3){
		if(mysqli_num_rows($query)==0 ){
			mysqli_query($conn,"INSERT INTO db_carlog_driver
						(id,tgl,tgl_transaksi,traksi,id_area,id_region,id_lokasi,gkp,kode,no_io,nik,driver,jam_awal,jam_ahir,
						 total_jam,dari,tujuan,hm_awal,hm_ahir,total_hm,
						 keperluan,output,sat,blok,estate,divisi,estate_ver,divisi_ver,user,foto_km,foto_output,keterangan,gps) VALUES 
						('".$value["ID"]."', '$tgl', '$tgl_transaksi',
						 '".$value["Traksi"]."', '".$area."', '".$region."',
						 '', '$gkp', '$kode', '".$value["Code IO"]."',
						 '".$value["NIK"]."', '".$value["Driver"]."',
						 '$jam1', '$jam2',
						 '$total_jam', '".$value["Start From"]."',
						 '".$value["End To"]."', '".$value["Start KM/HM"]."',
						 '".$value["End KM/HM"]."', '".$value["Total KM/HM"]."',
						 '".$value["Purpose"]."', '".$value["Output"]."',
						 '".$value["UOM"]."', '".$value["Blok"]."', 
						 '$estate', '".$value["Div"]."', '$estate', '".$value["Div"]."', 
						 '".$value["User"]."',
						 '".$value["Photo of End KM/HM"]."', '".$value["Photo of Output"]."', '".$value["Keterangan"]."', '".$value["GPS"]."' );");
		}else{
			mysqli_query($conn,"UPDATE db_carlog_driver set jam_awal='$jam1', jam_ahir='$jam2', total_jam='$total_jam',
			hm_awal='".$value["Start KM/HM"]."', hm_ahir='".$value["End KM/HM"]."', total_hm='".$value["Total KM/HM"]."',
			driver='".$value["Driver"]."', nik='".$value["NIK"]."', dari='".$value["Start From"]."', tujuan='".$value["End To"]."', keperluan='".$value["Purpose"]."', 
			output='".$value["Output"]."', sat='".$value["UOM"]."', blok='".$value["Blok"]."', divisi='".$value["Div"]."', traksi='".$value["Traksi"]."', estate='$estate', 
			gkp='$gkp', kode='$kode', foto_km='".$value["Photo of End KM/HM"]."', foto_output='".$value["Photo of Output"]."', id_region='$region', id_area='$area', 
			user='".$value["User"]."', tgl='$tgl', tgl_transaksi='$tgl_transaksi' , keterangan='".$value["Keterangan"]."', gps='".$value["GPS"]."',
			estate_ver='$estate', divisi_ver='".$value["Div"]."'
			where id='".$value["ID"]."' ");
		}
	//} 
}

//require_once 'vendor/autoload.php';
//$client = new Google\Client();
//        $client->setApplicationName ('Google Sheets API PHP Quickstart');
//        $client->setScopes(Google_Service_Sheets::SPREADSHEETS);
//        $client->setAuthConfig('credentials.json');
//        $client->setAccessType('offline');
//        $client->setPrompt('select_account consent');
//        $service = new Google_Service_Sheets($client);
//        $spreadsheetId ='1GQRkGViA8n2AEcEiPH4Qcbhr9UqtcCfG-KvyrVxcIPQ';
//        $range = 'database!A2:Z'.$row_delete;

//$batchUpdateRequest = new \Google_Service_Sheets_BatchUpdateSpreadsheetRequest(array(
//    'requests' => array(
//      'deleteDimension' => array(
//          'range' => array(
//              'sheetId' => 0,
//              'dimension' => "ROWS",
//              'startIndex' => 2,
//              'endIndex' => $row_delete
//          ) ) ) ));
//$result = $service->spreadsheets->batchUpdate($spreadsheetId, $batchUpdateRequest);

$del = mysqli_query($conn, "delete from db_carlog_driver where id='' ");	

echo "<script>window.location='../vs_carlog';</script>";
?>