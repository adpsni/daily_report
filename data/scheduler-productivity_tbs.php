<?php  
echo 'Productivity TBS';
$db_host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "doc_dashboard";
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if(mysqli_connect_errno()){echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();}   

$time_sekarang = time();
$skr = date("Y-m-d",strtotime("-0 days",$time_sekarang));
if(substr(substr($skr,5,2),0,1)==0){$bln = substr(substr($skr,5,2),1);}else{$bln = substr($skr,5,2);}
$thn = substr($skr,0,4);

//$y1 = date("Y-m-d",strtotime("-14 days",$time_sekarang));
//$y2 = date("Y-m-d",strtotime("-0 days",$time_sekarang));
//$dtgl = array($y1,$y2); ?>                                                      
<?php
$awal = date("Y-m-d",strtotime("-1 days",$time_sekarang));
$ahir = date("Y-m-d",strtotime("-0 days",$time_sekarang));
$dtgl = new DatePeriod(new DateTime($awal), new DateInterval('P1D'), new DateTime($ahir.'+1 day'));

//$nama_region = array();
//$unhtks=mysqli_query($conn, "select * from db_region where rank='DIVISI' ");
//while($r = mysqli_fetch_array($unhtks)) { array_push($nama_region, array('dvs' => $r['nama_region'], 'lks' => $r['lokasi'], 'rgn' => $r['rg'], 'are' => $r['ar'] )); }
foreach($dtgl as $key=>$y){
	//$tgl=$date->format("d");
	if(substr(substr($y,8,2),0,1)==0){$tgl2 = 'tgl'.substr(substr($y,8,2),1);}else{$tgl2 = 'tgl'.substr($y,8,2);}
	if(substr(substr($y,5,2),0,1)==0){$bln1 = substr(substr($y,5,2),1);}else{$bln1 = substr($y,5,2);}
	$thn1 = substr($y,0,4);	
		$result = mysqli_query($conn,"SELECT * FROM db_produksi_btec where left(dateout,10)='$y' group by traksi,estate,int_ext order by estate,int_ext ");
		while($row = mysqli_fetch_array($result)) { 
			$traksi = $row["traksi"]; $estate = $row["estate"]; $stt = $row["int_ext"];
			$akt_ton = 'ATB'.$stt;
			$akt_rit = 'RTB'.$stt;
			$btec = mysqli_query($conn, "SELECT 
			SUM(CASE WHEN left(dateout,10)='$y' and traksi='$traksi' and estate='$estate' and int_ext='$stt' THEN netto ELSE 0 END) AS ton, 
			SUM(CASE WHEN left(dateout,10)='$y' and traksi='$traksi' and estate='$estate' and int_ext='$stt' THEN 1 ELSE 0 END) AS rit FROM db_produksi_btec ");
			while($r = mysqli_fetch_array($btec)) { $ton = $r['ton']; $rit = $r['rit']; }
			$whr = " tahun='$thn1' and periode='$bln1' and traksi='$traksi' and estate='$estate' ";
			$result_ton=mysqli_query($conn, "select * from db_trs_tbsint_harian where $whr and id_detail='$akt_ton' ");
			$result_rit=mysqli_query($conn, "select * from db_trs_tbsint_harian where $whr and id_detail='$akt_rit' ");
				if(mysqli_num_rows($result_ton) > 0){
					mysqli_query($conn,"update db_trs_tbsint_harian set ".$tgl2."='$ton' where $whr and id_detail='$akt_ton' ");
					//echo $traksi.'|'.$estate.'|'.$y.'||'.$tgl2.'|'.$akt_ton.'=>'.$ton.'<br>';
				}
				if(mysqli_num_rows($result_rit) > 0){
					mysqli_query($conn,"update db_trs_tbsint_harian set ".$tgl2."='$rit' where $whr and id_detail='$akt_rit' ");
					//echo $traksi.'|'.$estate.'|'.$y.'||'.$tgl2.'|'.$akt_rit.'=>'.$rit.'<br>';
				}	
					
		}
}
?>
