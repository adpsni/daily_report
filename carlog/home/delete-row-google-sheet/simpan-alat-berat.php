<?php 
error_reporting(E_ALL ^ E_NOTICE);
ini_set('display_errors','Off');
include '../conn.php';
//================================================
$feed = 'https://docs.google.com/spreadsheets/d/e/2PACX-1vSRkk8hfE36UQX7ilmsjGl5DHEMB4_gYlaZh01I11PhCfZWGzkEvcRWcZ36JT8pjflw9O_iSmrr-WV0/pub?gid=0&single=true&output=csv';
$keys = array(); $newArray = array();
function csvToArray($file, $delimiter) { 
  if (($handle = fopen($file, 'r')) !== FALSE) {  $i = 0; 
    while (($lineArray = fgetcsv($handle, 4000, $delimiter, '"')) !== FALSE) { 
      for ($j = 0; $j < count($lineArray); $j++) {  $arr[$i][$j] = $lineArray[$j];  }  $i++;  } 
    fclose($handle); } 
  return $arr; 
} 

$data = csvToArray($feed, ',');
$count = count($data) - 1;
$labels = array_shift($data);  
foreach ($labels as $label) {$keys[] = $label;}

for ($j = 0; $j < $count; $j++) {
  $d = array_combine($keys, $data[$j]);
  $newArray[$j] = $d;
}
//================================================
foreach ($newArray as $value){ 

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
		
	//if($value["Estate"]=='Metro / Region'){$estate='Metro/Region';
	//}elseif($value["Estate"]==''){$estate=$value["Traksi"];
	//}else{$estate=$value["Estate"];}
	//$area = str_replace(" ","_",$value["Area"]);
	//$g = mysqli_query($conn, "SELECT * FROM db_traksi WHERE region='".$value["Region"]."' ");
	//while($r = mysqli_fetch_array($g)){ $region = $r['id_region']; }		
	
		//$kode = substr($value["Code IO"],4,2);
		$tgl = 	date("Y-m-d", strtotime( $value["Date"] )); //substr($value["Date"],7,4).'-'.substr($value["Date"],4,2).'-'.substr($value["Date"],1,2) ));
		$tgl_transaksi = date("Y-m-d H:m:s", strtotime( $value["Date Trans"] ));//substr($value["Date Trans"],7,4).'-'.substr($value["Date Trans"],4,2).'-'.substr($value["Date Trans"],1,2).' '.substr($value["Date Trans"],12,8) ));
	//while($r = mysqli_fetch_array($g)){ $gkp = $r['gkp']; }
	$query = mysqli_query($conn, "SELECT * FROM db_carlog_alat_berat WHERE id='".$value["ID"]."' ");
	//if(strlen($value["ID"])>3){
		if(mysqli_num_rows($query)==0 ){
			mysqli_query($conn,"INSERT INTO db_carlog_alat_berat set 
			id='".$value["ID"]."', 
			tgl_transaksi='".date("Y-m-d H:m:s", strtotime( $value["Date Trans"] ))."', 
			user='".$value["User"]."',
			tgl='".date("Y-m-d", strtotime( $value["Date"] ))."', 
			traksi='".$value["Traksi"]."', 
			no_io='".$value["Code IO"]."',
			nik='".$value["NIK"]."', 
			driver='".$value["Driver"]."', 
			jam_awal='$jam1', 
			jam_ahir='$jam2', 
			total_jam='$total_jam', 
			hm_awal='".$value["Start KM/HM"]."', 
			hm_ahir='".$value["End KM/HM"]."', 
			total_hm='".$value["Total KM/HM"]."', 
			activity='', 
			keperluan='".$value["Purpose"]."', 
			output='".$value["Output"]."', 
			sat='".$value["UOM"]."', 
			id_region='".$value["Region"]."', 
			estate='".$value["Estate"]."', 
			divisi='".$value["Div"]."', 
			blok='".$value["Blok"]."', 
			estate_ver='".$value["Estate"]."', 
			divisi_ver='".$value["Div"]."', 
			blok_ver='".$value["Blok"]."', 
			foto_km='".$value["Photo of End KM/HM"]."',
			foto_output='".$value["Photo of Output"]."',
			keterangan='".$value["Keterangan"]."',
			gps='".$value["GPS"]."'
			");
		}else{
			mysqli_query($conn,"UPDATE db_carlog_alat_berat set
			tgl_transaksi='".date("Y-m-d H:m:s", strtotime( $value["Date Trans"] ))."', 
			user='".$value["User"]."',
			tgl='".date("Y-m-d", strtotime( $value["Date"] ))."', 
			traksi='".$value["Traksi"]."', 
			no_io='".$value["Code IO"]."',
			nik='".$value["NIK"]."', 
			driver='".$value["Driver"]."', 
			jam_awal='$jam1', 
			jam_ahir='$jam2', 
			total_jam='$total_jam', 
			hm_awal='".$value["Start KM/HM"]."', 
			hm_ahir='".$value["End KM/HM"]."', 
			total_hm='".$value["Total KM/HM"]."', 
			keperluan='".$value["Purpose"]."', 
			output='".$value["Output"]."', 
			sat='".$value["UOM"]."', 
			id_region='".$value["Region"]."', 
			estate='".$value["Estate"]."', 
			divisi='".$value["Div"]."', 
			blok='".$value["Blok"]."', 
			estate_ver='".$value["Estate"]."', 
			divisi_ver='".$value["Div"]."', 
			blok_ver='".$value["Blok"]."',   
			foto_km='".$value["Photo of End KM/HM"]."',
			foto_output='".$value["Photo of Output"]."',
			keterangan='".$value["Keterangan"]."',
			gps='".$value["GPS"]."'
			where id='".$value["ID"]."' ");
		}
	//} 
	echo $value["ID"];
}

$del = mysqli_query($conn, "delete from db_carlog_alat_berat where id='' ");	

echo "<script>window.location='../dashboard';</script>";
?>