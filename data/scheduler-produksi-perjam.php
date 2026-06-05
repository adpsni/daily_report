<?php
$db_host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "doc_dashboard";
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if(mysqli_connect_errno()){echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();}   
echo 'Produksi per Jam';
$time_sekarang = time();	    

$y1 = date("Y-m-d",strtotime("-0 days",$time_sekarang));
$y2 = date("Y-m-d",strtotime("-1 days",$time_sekarang));
$y3 = date("Y-m-d",strtotime("-2 days",$time_sekarang)); 
$dtgl = array($y1,$y2,$y3);
//$dtgl = array($y1);
	
//GET BTEC	 ========================================================	
$dvs = array();
$gm = mysqli_query($conn, "SELECT * FROM db_region WHERE rank='DIVISI' order by wag ");	
while ($m = mysqli_fetch_array($gm)) { array_push($dvs, array("divisi" => $m['nama_region'] ));  }

$data = array();
foreach($dvs as $key=>$val){ $divisi = $val['divisi'];
foreach($dtgl as $key=>$yt){ $date_loop = $yt; $tgl= substr($yt,8,2);
if(substr($tgl,0,1)=='0'){$tg2='tgl'.substr($tgl,0,1);}else{$tg2='tgl'.$tgl;}
	
	for($ms=1; $ms<=12;$ms++){ 
	$ja = ($ms*2)-2;	
		if($ms==1){$jama = 0; $jamb=2;}
	elseif($ms==2){$jama = 2; $jamb=4;}
	elseif($ms==3){$jama = 4; $jamb=6;}
	elseif($ms==4){$jama = 6; $jamb=8;}
	elseif($ms==5){$jama = 8; $jamb=10;}
	elseif($ms==6){$jama = 10;$jamb=12;}
	elseif($ms==7){$jama = 12;$jamb=14;}
	elseif($ms==8){$jama = 14;$jamb=16;}
	elseif($ms==9){$jama = 16;$jamb=18;}
	elseif($ms==10){$jama = 18;$jamb=20;}
	elseif($ms==11){$jama = 20;$jamb=22;}
	elseif($ms==12){$jama = 22;$jamb=24;} //"whr" => "hour(dateout)>='$jama' AND hour(dateout)<'$jamb' and left(dateout,10)='$date_loop'"
	if($ms==12){$jb='00';}else{$jb = $ms*2;}
	array_push($data, array("divisi"=>$divisi, "dtgl"=>$date_loop, "tgl"=>$tg2."_".$jamb, "ja"=>$jama, "jb"=>$jamb, ));}

} } 

$data2=array();
foreach ($data as $key=>$v){ $div = $v['divisi']; $tgl = $v['dtgl']; $ja = $v['ja']; $jb = $v['jb']; $tgl_update=$v['tgl'];
	$hb = mysqli_query($conn, "SELECT 
SUM(CASE WHEN left(dateout,10)='$tgl' AND estate='$div' AND int_ext='I' AND hour(dateout)>='$ja' AND hour(dateout)<'$jb' THEN netto ELSE 0 END) AS ton_int,
SUM(CASE WHEN left(dateout,10)='$tgl' AND estate='$div' AND int_ext='I' AND hour(dateout)>='$ja' AND hour(dateout)<'$jb' THEN 1 ELSE 0 END) AS rit_int,
SUM(CASE WHEN left(dateout,10)='$tgl' AND estate='$div' AND int_ext='E' AND hour(dateout)>='$ja' AND hour(dateout)<'$jb' THEN netto ELSE 0 END) AS ton_ext,
SUM(CASE WHEN left(dateout,10)='$tgl' AND estate='$div' AND int_ext='E' AND hour(dateout)>='$ja' AND hour(dateout)<'$jb' THEN 1 ELSE 0 END) AS rit_ext FROM db_produksi_btec ");							 
while ($r = mysqli_fetch_array($hb)){
array_push($data2, array('tgl'=>$tgl, 'div'=>$div,'tgl_update'=>$tgl_update,'ton_int'=>$r['ton_int'],'rit_int'=>$r['rit_int'],'ton_ext'=>$r['ton_ext'],'rit_ext'=>$r['rit_ext'] ));	

} }
echo json_encode($data2);

foreach($data2 as $key=>$d){ $thn = date("Y", strtotime($d['tgl'])); 
$blnx = date("m", strtotime($d['tgl'])); if($blnx<=9){$bln=substr($blnx,0,1);}else{$bln=$blnx;}  
$div = $d['div']; $tgl_update = $d['tgl_update'];
mysqli_query($conn,"update db_produksi_perjam set ".$tgl_update."='".$d['ton_int']."' where tahun='$thn' and periode='$bln' and estate='$div' and ket='TON' and int_ext='I'");
mysqli_query($conn,"update db_produksi_perjam set ".$tgl_update."='".$d['rit_int']."' where tahun='$thn' and periode='$bln' and estate='$div' and ket='RIT' and int_ext='I'");
mysqli_query($conn,"update db_produksi_perjam set ".$tgl_update."='".$d['ton_ext']."' where tahun='$thn' and periode='$bln' and estate='$div' and ket='TON' and int_ext='E'");
mysqli_query($conn,"update db_produksi_perjam set ".$tgl_update."='".$d['rit_ext']."' where tahun='$thn' and periode='$bln' and estate='$div' and ket='RIT' and int_ext='E'");

}


?>		