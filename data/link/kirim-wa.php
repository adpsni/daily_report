<?php include '../conn.php';  include '../fungsi.php';
if(isset($_GET['pu']) or isset($_GET['pi']) ){

$time_sekarang = time();	     
if($user_name=='Administrator' or $user_name=='Admin'){$balik = 'BGA';}
elseif(substr($user_name,0,3)=='REG' or substr($user_name,0,3)=='Are' or substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
$balik = $user_name;}else{$balik = '';}
if(isset($_GET['pu'])==''){$pu = $balik;}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");	
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;} 
if(isset($_GET['pi'])==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if(isset($_GET['pl'])==''){$pl = date("d-m-Y",strtotime("-2 days",$time_sekarang));}else{$pl = $_GET['pl'];}
if($pi==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = date("d-m-Y",strtotime($pi));}
if($pl==''){$pl = date("d-m-Y",strtotime("-2 days",$time_sekarang));}else{$pl = date("d-m-Y",strtotime($pl));}

$w0 = substr($pi,0,2);
$w1 = substr($pl,0,2);
$xb0 = substr($pi,3,2); $xb1 = substr($pl,3,2);
$thn1 = substr($pi,6,4); $thn2 = $thn1-1;//$thn2 = substr($pl,0,4);
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($w1,0,1)==0){$ptg2 = 'tgl'.substr($w1,1);}else{$ptg2 = 'tgl'.$w1;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
$pta = str_replace("tgl","",$ptg1);
$bln2=$bln1-1;
$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);
	
$pu = $_GET['pu'];
$tb = "";//"\n"; chr(32);
$en = "\n";//"\r\n\r\n";//'<br>';//"\n";
$no = 0; 
$data = array();
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where rank='LOK' or rank='AREA' order by wag ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA') order by wag "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or 
(rank='ESTATE' and reg='$pu') or (rank='DIVISI' and kkr='AKTIF' and rg='$pu') order by wag ");
}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (ar='$pu' and em='ESTATE') or (ar='$pu' and em='DIVISI' and kkr='AKTIF') order by wag ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $no++;
$esum = esum($region);
//-----------------------------------------------------------------
$ak1 = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $ptg1 ELSE 0 END) AS akthi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $tsdhi ELSE 0 END) AS aktsd						
                                     FROM db_produksi_aktual_harian ");
//$ak1 = mysqli_query($GLOBALS['kanban'], "SELECT sum(netto)/1000 as kg FROM ".$db['dbname'].".wbdata where unitcode='$pu' and left(vehnocode,2)='DT' and left(datein,10)='$tgl' " ); 
									 
$ak2 = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Budget' and id_detail='PRDT' THEN $tsdhi ELSE 0 END) AS bgtsd						
                                     FROM db_produksi_budget_harian ");
$ak3 = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $sbl ELSE 0 END) AS aktsl						
                                     FROM db_produksi_aktual_bulanan ");	
$ak4 = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Budget' and id_detail='PRDT' THEN $sbl ELSE 0 END) AS bgtsl						
                                     FROM db_produksi_budget_bulanan ");										 								 									 									 
while ($as1 = mysqli_fetch_array($ak1)){$akthi=$as1['akthi']; $aktsd=$as1['aktsd']; }
while ($as2 = mysqli_fetch_array($ak2)){$bgtsd=$as2['bgtsd']; }
while ($as3 = mysqli_fetch_array($ak3)){$aktsl=$as3['aktsl']; }
while ($as4 = mysqli_fetch_array($ak4)){$bgtsl=$as4['bgtsl']; }

if(($aktsd+$aktsl)==0){$aktsb=0;}else{$aktsb = ($aktsd+$aktsl);}
if(($bgtsd+$bgtsl)==0){$bgtsb=0;}else{$bgtsb = ($bgtsd+$bgtsl);}
if($aktsb==0 or $bgtsb==0){$penc=0;}else{$penc=($aktsb/$bgtsb)*100;}

if($akthi>1000){$rhi=0;}else{$rhi=0;}// 3-2
if($aktsd>1000){$rsd=6;}else{$rsd=0;}// 6-5
if($aktsb<1000000){$rsb=0;}else{$rsb=0;}// 5-6

array_push($data, array('dvs'=>$region, 'phi'=>round($akthi,0), 'psd'=>round($aktsd,0), 'psb'=>round($aktsb,0), 'pen'=>round($penc,0),
								'ldvs'=>strlen($region),'lphi'=>strlen(round($akthi,0))+$rhi,'lpsd'=>strlen(round($aktsd,0))+$rsd,
								'lpsb'=>strlen(round($aktsb,0))+$rsb,'lpen'=>strlen(round($penc,0))+1    ));
}

$ldvs = $lphi = $lpsd = $lpsb = $lpen = 0;
foreach($data as $key => $val){
if($val['ldvs']>$ldvs){ $ldvs = $val['ldvs']; }
if($val['lphi']>$lphi){ $lphi = $val['lphi']; } 
if($val['lpsd']>$lpsd){ $lpsd = $val['lpsd']; }
if($val['lpsb']>$lpsb){ $lpsb = $val['lpsb']; } 
if($val['lpen']>$lpen){ $lpen = $val['lpen']; }
}

//$krm[] .= "Selamat Pagi".$en;
//$krm[] .= "Berikut kami sampaikan laporan produksi *".tgl_indo($pi)."*";
//$krm[] .= $en.$en;
$krm[] .=
"Selamat Pagi".$en."Berikut kami sampaikan laporan produksi *".tgl_indo($pi)."*".$en.'Area '.str_repeat($tb,0).'/Hi /'.str_repeat($tb,0).'sdHi /'.str_repeat($tb,0).'sdBi /'.str_repeat($tb,0).' %Bgt'.$en;
$aku=array();
foreach($data as $key => $val){ 
$rg = $val['dvs'];
if($pu=='BGA' and $rg=='BGA' ){$bbl = '*';}
elseif($pu=='KALTENG' and $rg=='KALTENG' ){$bbl = '*';}
elseif($pu=='KALBAR' and $rg=='KALBAR' ){$bbl = '*';}
elseif($pu=='RIAU' and $rg=='RIAU' ){$bbl = '*'; $un = 'Riau';}
elseif((substr($pu,0,3)=='REG' and substr($rg,0,3)=='REG') or(substr($pu,0,3)=='REG' and substr($rg,3,1)=='E' and substr($rg,4,1)==0) ){$bbl = '*';}
elseif(substr($rg,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bbl = '*';}
elseif(substr($rg,0,2)=='Ar' and substr($pu,0,2)=='Ar' ){$bbl = '*';}
elseif(strlen($rg)==4 and substr($pu,0,4)=='Area' ){$bbl = '*'; }
else{$bbl = '';}

if($pu=='BGA' and $rg=='Area_10' ){ $ent = $en; }
elseif($pu=='KALTENG' and $rg=='Area_5C' ){ $ent = $en;}
elseif($pu=='KALBAR' and $rg=='Area_10' ){ $ent = $en;}
elseif((substr($pu,0,3)=='REG' and substr($rg,0,3)=='REG') or (substr($pu,0,3)=='REG' and substr($rg,3,1)=='E' and substr($rg,4,1)==0) ){ $ent = $en; }
elseif((substr($pu,0,2)=='Ar' and substr($rg,0,2)=='Ar') or (substr($pu,0,2)=='Ar' and substr($rg,3,1)=='E' and substr($rg,4,1)==0) ){ $ent = $en; }
else{$ent='';}
if($pu=='BGA' and $rg=='KALTENG'){$un = 'Kalteng';}elseif($pu=='BGA' and $rg=='KALBAR'){$un = 'Kalbar';}elseif($pu=='BGA' and $rg=='RIAU'){$un = 'Riau';}else{$un= uk($rg);}
if($rg<>$pu and substr($pu,0,2)<>'Ar'){$bc = '*'; $bd=' :* ';}elseif(substr($pu,0,2)=='Ar' and substr($rg,3,1)=='E' and substr($rg,4,1)==0){$bc = ''; $bd=' :* ';}else{$bc = ''; $bd=' : ';}
if($bbl=='*'){$bdp=' : '; $bc='';}else{$bdp=' :* '; $bc='*';}

array_push($aku, array('aku'=>
$bbl.$bc.$un.$bdp.
number_format($val['phi'],0,',','.').'/'.
number_format($val['psd'],0,',','.').'/'.
number_format($val['psb'],0,',','.').'/('.
number_format($val['pen'],0).'%)'.$bbl."\n"));
//echo $ent;
//echo $en;
//array_push($aku, array('aku'=>$bbl.$bc.$un.$bdp.number_format($val['phi'],0,',','.').'/'.number_format($val['psd'],0,',','.').'/'.number_format($val['psb'],0,',','.').'/('.number_format($val['pen'],0).'%)'.$bbl));
//$krm[] .= $bbl.$bc.$un.$bdp.number_format($val['phi'],0,',','.').'/'.number_format($val['psd'],0,',','.').'/'.number_format($val['psb'],0,',','.').'/('.number_format($val['pen'],0).'%)'.$bbl.$ent;
//$krm[] .= $ent;
//$krm[] .= $en;
}
//echo json_encode($aku);
//echo $aku;
	//foreach($aku as $key=>$v){ 
	//$saya = $v['aku']; 
	//header("location: https://api.whatsapp.com/send?phone=&text=".$v['aku']);
	//}
	//echo $saya;
	header("location: https://api.whatsapp.com/send?phone=&text=".json_decode($aku->aku));
}

//echo nl2br($aku).'<br>';
//echo "Hello world this is example \r\n in php.";
//echo "<br>";
//echo nl2br("You will find the \n newlines in this string \r\n on the browser window.");


?>

<!-- url = 'https://api.whatsapp.com/send?phone=&text=testing laporan whatapps'; -->