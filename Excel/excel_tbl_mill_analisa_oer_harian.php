<?php
include '../data/conn.php'; include '../data/comp_ip.php'; 
$time_sekarang = time();
include '../data/fungsi.php';

if(isset($_GET['ep'])==''){$ep = '';}else{$ep = $_GET['ep'];}
if($ep == 1){$tt = '.'; $km = ','; }elseif($ep == 2){ $tt = '.'; $km = '.'; }	
if(isset($_GET['pu'])==''){$pu = 'BGA';}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");	
if(mysqli_num_rows($pu0)==0){if($user_name=='Administrator' or $user_name=='Admin'){$pu = 'BGA';}else{$pu=$user_name;} }else{$pu = $pu;}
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
$bl = 'b'.$bln2;
$sbl = sdbl($bln1);

$tsw = str_replace('tgl','',$ptg1);
if($tsw<4){ $dtgl = array(1,2,3); }else{ $dtgl = array($tsw-2,$tsw-1,$tsw); }
//$y1 = date("Y-m-d",strtotime("-0 days",$pi));
//$y2 = date("Y-m-d",strtotime("-1 days",$pi));
//$y3 = date("Y-m-d",strtotime("-2 days",$pi));
//$dtgl = array($y1,$y2,$y3);
$stg=array();
foreach($dtgl as $key=>$y){ $hari = $thn1.'-'.$bln1.'-'.$y;
	array_push($stg, array('tgl_ku'=>$y, 'tgl_db'=>'tgl'.$y, 'bln'=>$bln1, 'thn'=>$thn1, 'hari'=>hari($hari) ));
}


$stdrpns = mysqli_query($conn, "SELECT * FROM db_mutubuah_std where id='RPNS' and detail='Standar'  ");	
while ($std1 = mysqli_fetch_array($stdrpns)) {	$rpns1 = $std1['sub1']; $rpns2 = $std1['sub2']; }	
$stdlose = mysqli_query($conn, "SELECT * FROM db_mutubuah_std where id='LOSE' and detail='Standar'  ");	
while ($std3 = mysqli_fetch_array($stdlose)) {	$lose1 = $std3['sub1']; $lose2 = $std3['sub2']; }

$nl1 = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Excellent' THEN sub1 ELSE 0 END) AS rpns_exce1,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Excellent' THEN sub2 ELSE 0 END) AS rpns_exce2,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Good' THEN sub1 ELSE 0 END) AS rpns_good1,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Good' THEN sub2 ELSE 0 END) AS rpns_good2,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS rpns_sati1,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS rpns_sati2,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Fair' THEN sub1 ELSE 0 END) AS rpns_fair1,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Fair' THEN sub2 ELSE 0 END) AS rpns_fair2,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Poor' THEN sub1 ELSE 0 END) AS rpns_poor1,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Poor' THEN sub2 ELSE 0 END) AS rpns_poor2,

	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Excellent' THEN sub1 ELSE 0 END) AS lose_exce1,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Excellent' THEN sub2 ELSE 0 END) AS lose_exce2,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Good' THEN sub1 ELSE 0 END) AS lose_good1,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Good' THEN sub2 ELSE 0 END) AS lose_good2,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS lose_sati1,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS lose_sati2,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Fair' THEN sub1 ELSE 0 END) AS lose_fair1,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Fair' THEN sub2 ELSE 0 END) AS lose_fair2,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Poor' THEN sub1 ELSE 0 END) AS lose_poor1,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Poor' THEN sub2 ELSE 0 END) AS lose_poor2
                                     FROM db_mutubuah_std  ");	
while ($dt1 = mysqli_fetch_array($nl1)) { 
$rpns_good1 = $dt1['rpns_good1'];$rpns_good2 = $dt1['rpns_good2'];
$rpns_sati1 = $dt1['rpns_sati1'];$rpns_sati2 = $dt1['rpns_sati2'];
$rpns_fair1 = $dt1['rpns_fair1'];$rpns_fair2 = $dt1['rpns_fair2'];
$rpns_poor1 = $dt1['rpns_poor1'];$rpns_poor2 = $dt1['rpns_poor2']; 

$lose_good1 = $dt1['lose_good1'];$lose_good2 = $dt1['lose_good2'];
$lose_sati1 = $dt1['lose_sati1'];$lose_sati2 = $dt1['lose_sati2'];
$lose_fair1 = $dt1['lose_fair1'];$lose_fair2 = $dt1['lose_fair2'];
$lose_poor1 = $dt1['lose_poor1'];$lose_poor2 = $dt1['lose_poor2'];
} 
if($bln1==10){$bln_text = 'OKTOBER';}elseif($bln1==11){$bln_text = 'NOVEMBER';}elseif($bln1==12){$bln_text = 'DESEMBER';}else{$bln_text = bulan_angka($bln1);}	
if($w0<=10){$wa = 1; $wb = 10;}else{$wa = 1; $wb = $w0;}
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Analisa Mill Harian.xls");
?>
<h1>Analisa Mill Harian</h1>             
Periode : <?php echo $bln_text.' '.$thn1; ?>
<br>
Tanggal : <?php echo $pi; ?>
<br>                                                                                                               
<table cellpadding="0" cellspacing="0" border="1" class="display" id="example">                                                                
<thead class="bg-primary">
<tr class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="21">ANALISA OER HARIAN</th>
<tr class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">
<th style="vertical-align:middle;text-align:center" colspan="6">OER (%)</th>
<th style="vertical-align:middle;text-align:center" colspan="5">RIPENESS (%) (Std <?php echo $rpns1.' '.$rpns2 ?>%)</th>
<th style="vertical-align:middle;text-align:center" colspan="5">BRONDOLAN (%) (Std <?php echo $lose1.' '.$lose2 ?>%)</th>
<th style="vertical-align:middle;text-align:center" colspan="5">OIL LOSSES (%) (Std < 1.3 %)</th>
<tr class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">
<th style="vertical-align:middle;text-align:center">BGT</th>
<?php foreach($stg as $key=>$y){
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1' and tgl='".$y['tgl_ku']."' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='#FFF';}else{$tm='#FFF'; $tm2='#FFF';}	
echo '<th class="bg-primary" style="vertical-align:middle;color:'.$tm.';background:#ccff99;text-align:center"><strong>'.$y['hari'].'<br>'.$y['tgl_ku'].'</strong></th>'; } ?>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<?php foreach($stg as $key=>$y){
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1' and tgl='".$y['tgl_ku']."' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='#FFF';}else{$tm='#FFF'; $tm2='#FFF';}	
echo '<th class="bg-primary" style="vertical-align:middle;color:'.$tm.';background:#ccff99;text-align:center"><strong>'.$y['hari'].'<br>'.$y['tgl_ku'].'</strong></th>'; } ?>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<?php foreach($stg as $key=>$y){
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1' and tgl='".$y['tgl_ku']."' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='#FFF';}else{$tm='#FFF'; $tm2='#FFF';}	
echo '<th class="bg-primary" style="vertical-align:middle;color:'.$tm.';background:#ccff99;text-align:center"><strong>'.$y['hari'].'<br>'.$y['tgl_ku'].'</strong></th>'; } ?>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<?php foreach($stg as $key=>$y){
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1' and tgl='".$y['tgl_ku']."' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='#FFF';}else{$tm='#FFF'; $tm2='#FFF';}	
echo '<th class="bg-primary" style="vertical-align:middle;color:'.$tm.';background:#ccff99;text-align:center"><strong>'.$y['hari'].'<br>'.$y['tgl_ku'].'</strong></th>'; } ?>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
</tr>
</thead>
<tbody>
<?php $no=0;
if($pu=='BGA'){	$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='MILL' order by reg,rank ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
	$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='MILL') order by data_order,kelompok  ");	
	}elseif(substr($pu,0,3)=='REG'){
	$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='MILL' and reg='$pu') order by data_order,kelompok  ");	
}elseif(substr($pu,0,4)=='Area'){$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' and em='MILL') ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
	$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}	
while ($tp = mysqli_fetch_array($rg)){ 
$region = $tp['nama_region']; $no++;
$mill = msum($region);
//-----------------------------------------------------------------	RIPENESS DAN LOSSES BRONDOLAN
$dhi = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='RPNS' THEN $tsdhi ELSE 0 END) AS rpnsshi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='LOSE' THEN $tsdhi ELSE 0 END) AS loseshi FROM db_mutubuah  ");	
while ($y = mysqli_fetch_array($dhi)){ $rpnsshi = $y['rpnsshi']; $loseshi = $y['loseshi']; }
$mbl = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='RPNS' THEN $sbl ELSE 0 END) AS rpnsb,
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='LOSE' THEN $sbl ELSE 0 END) AS loseb					
                                     FROM db_mutubuah_bln  ");	
while ($y2 = mysqli_fetch_array($mbl)){ $rpnssbl = $y2['rpnsb']; $losesbl = $y2['lose'];  }
//============================================
$rata1 = array(); $rata2 = array();
$rrpnr=mysqli_query($conn, "SELECT * FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='RPNS' ");
$rlosr=mysqli_query($conn, "SELECT * FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='LOSE' ");
$dr1=mysqli_fetch_array($rrpnr); $dr2=mysqli_fetch_array($rlosr);

for($ns=1; $ns<=$w0;$ns++){ $tgl = 'tgl'.$ns;
	if( $dr1[$tgl]>0 ){ array_push($rata1, array('rpns'=>$dr1[$tgl] )); }  
	if( $dr2[$tgl]>0 ){ array_push($rata2, array('lose'=>$dr2[$tgl] )); }  
}
$jml_rpnr=count($rata1);  
$sum_rpnr=array_sum(array_column($rata1,'rpns'));
$rpnssd=$sum_rpnr/$jml_rpnr;
	$jml_losr=count($rata2);  
	$sum_losr=array_sum(array_column($rata2,'lose'));
	$losesd=$sum_losr/$jml_losr;
//echo 'Rpns : '.$jml_rpns.'|'.$sum_rpns.'|'.$rpnssd.' | Lose : '.$losesd.'<br>'; 
//============================================
//$j1 = $j2 = 0;
//for($ns=1; $ns<=$w0;$ns++){ $tgl = 'tgl'.$ns;
//$bfr0 = mysqli_query($conn, "SELECT 
//						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='RPNS' THEN $tgl ELSE 0 END) AS rpnstg,
//						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='LOSE' THEN $tgl ELSE 0 END) AS losetg FROM db_mutubuah  ");	
//while ($r = mysqli_fetch_array($bfr0)){ if($r['rpnstg']==0){$j1=$j1;}else{$j1++; } if($r['losetg']==0){$j2=$j2;}else{$j2++; }  }  }
//if($rpnsshi==0){$rpnssd=0;}else{$rpnssd = $rpnsshi/$j1;}
//if($loseshi==0){$losesd=0;}else{$losesd = $loseshi/$j2;}
//-----------------------------------------------------------------
$sb1 = array(); $sb2 = array();
$srpns=mysqli_query($conn, "SELECT * FROM db_mutubuah_bln WHERE tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='RPNS' ");
$sloss=mysqli_query($conn, "SELECT * FROM db_mutubuah_bln WHERE tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='LOSE' ");
$ds1=mysqli_fetch_array($srpns); $ds2=mysqli_fetch_array($sloss);
if($bln1==1){$bln3=1;}else{$bln3=$bln1-1;}
for($ns=1; $ns<=$bln3;$ns++){ $bsbl = 'b'.$ns;
	if( $ds1[$bsbl]>0 ){ array_push($sb1, array('rpns'=>$ds1[$bsbl] )); }  
	if( $ds2[$bsbl]>0 ){ array_push($sb2, array('lose'=>$ds2[$bsbl] )); }  
}
$jml_rpns=count($sb1);  
$sum_rpns=array_sum(array_column($sb1,'rpns'));
$rpnssb=($sum_rpns+$sum_rpnr)/($jml_rpns+$jml_rpnr);
	$jml_loss=count($sb2);  
	$sum_loss=array_sum(array_column($sb2,'lose'));
	$losesb=($sum_loss+$sum_losr)/($jml_loss+$jml_losr);
//====================================
//if($rpnssd==0){$m1=0;}else{$m1=1;} if($losesd==0){$m2=0;}else{$m2=1;}
//$k1 = $k2 = 0;
//if($bln1==1){$bln3=1;}else{$bln3=$bln1-1;}
//for($ns2=1; $ns2<=$bln3;$ns2++){ $blnsbl = 'b'.$ns2;
//$rf = mysqli_query($conn, "SELECT 
//						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='RPNS' THEN $blnsbl ELSE 0 END) AS rpnsbb,
//						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='LOSE' THEN $blnsbl ELSE 0 END) AS losebb					
//                                     FROM db_mutubuah_bln  ");		
//while ($r1 = mysqli_fetch_array($rf)){ if($r1['rpnsbb']==0){$k1=$k1;}else{$k1++; } if($r1['losebb']==0){$k2=$k2;}else{$k2++; }  }  }

//if(($rpnssbl+$rpnssd)==0){$rpnssb=0;}else{$rpnssb=($rpnssbl+$rpnssd)/($m1+$k1);}
//if(($losesbl+$losesd)==0){$losesb=0;}else{$losesb=($losesbl+$losesd)/($m2+$k2);}
//-----------------------------------------------------------------	OER
$bgt = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn1' and mill='$region' and ket='Budget' and id_detail='OER1' THEN budget ELSE 0 END) AS bgt from db_mill_bgt ");
while ($r = mysqli_fetch_array($bgt)){$bgtoer = $r['bgt']; }

$vcp0 = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn1' and ".$mill." and ket='Aktual' and id_detail='CPOK' THEN $bl ELSE 0 END) AS cpobl,
									SUM(CASE WHEN tahun='$thn1' and ".$mill." and ket='Aktual' and id_detail='TOLH' THEN $bl ELSE 0 END) AS tbobl,
									SUM(CASE WHEN tahun='$thn1' and ".$mill." and ket='Aktual' and id_detail='CPOK' THEN $sbl ELSE 0 END) AS cpotisdbl,
									SUM(CASE WHEN tahun='$thn1' and ".$mill." and ket='Aktual' and id_detail='TOLH' THEN $sbl ELSE 0 END) AS tbotisdbl								
									from db_mill_bln ");
while ($hp = mysqli_fetch_array($vcp0)){$cpobl = $hp['cpobl']; $tbobl = $hp['tbobl'];
										  $cpotisdbl = $hp['cpotisdbl']; $tbotisdbl = $hp['tbotisdbl']; }
if($cpobl == 0 or $tbobl == 0){ $oerbl = 0; }else{ $oerbl = ($cpobl/$tbobl)*100; }

$vcp1 = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$mill." and ket='Aktual' and id_detail='CPOK' THEN $tsdhi ELSE 0 END) AS cpotisdhi,
									SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$mill." and ket='Aktual' and id_detail='TOLH' THEN $tsdhi ELSE 0 END) AS tbotisdhi
									from db_mill ");
						
while ($hc = mysqli_fetch_array($vcp1)){$cphi = $hc['cpohi']; $cphl = $hc['cpohl']; $tohi = $hc['tbohi']; $tohl = $hc['tbohl']; $cptisdhi = $hc['cpotisdhi'];
										  $totisdhi = $hc['tbotisdhi']; }


if($cptisdhi == 0 or $totisdhi == 0){ $oersd = 0; }else{ $oersd = ($cptisdhi/$totisdhi)*100; }
if($cpotisdbl == 0 or $tbotisdbl == 0){ $oersl = 0; }else{ $oersl = ($cpotisdbl/$tbotisdbl)*100; }
if(($cpotisdbl+$cptisdhi)==0 or ($tbotisdbl+$totisdhi)==0){$oersb =0;}else{$oersb = (($cpotisdbl+$cptisdhi)/($tbotisdbl+$totisdhi))*100;}
//-----------------------------------------------------------------	OIL LOSSES

$cposumsd = $cposumsl = $cposumsb = 0;
$tHI1 = $tSD1 = $tSB1 = 0;
if($region=='BGA'){
$stot = mysqli_query($conn, "SELECT * FROM db_region where rank='MILL' ");
}elseif($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU' ){
$stot = mysqli_query($conn, "SELECT * FROM db_region where lokasi='$region' and rank='MILL' ");	
}elseif(substr($region,0,3)=='REG'){
$stot = mysqli_query($conn, "SELECT * FROM db_region where rg='$region' and rank='MILL' ");
}elseif(substr($region,0,3)=='Are'){
$stot = mysqli_query($conn, "SELECT * FROM db_region where ar='$region' and rank='MILL' ");	
}elseif(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'Are' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
$stot = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$region' and rank='MILL' "); }
while ($atot = mysqli_fetch_array($stot)){ $mill_ulang = $atot['nama_region'];																		

$ary1 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill_ulang' and ket='Aktual' and id_detail='CPOK' THEN $tsdhi ELSE 0 END) AS cposd FROM db_mill ");
while ($bry1 = mysqli_fetch_array($ary1)){ $cpohi = $bry1['cpohi']; $cposd = $bry1['cposd']; }									
$ary2 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and mill='$mill_ulang' and ket='Aktual' and id_detail='CPOK' THEN $sbl ELSE 0 END) AS cposl FROM db_mill_bln ");
while ($bry2 = mysqli_fetch_array($ary2)){ $cposl = $bry2['cposl']; }	
$ary3 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill_ulang' and ket='Aktual' and id_detail='CITT' THEN $ptg1 ELSE 0 END) AS ohi,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill_ulang' and ket='Aktual' and id_detail='CDTT' THEN $ptg1 ELSE 0 END) AS osd,	
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill_ulang' and ket='Aktual' and id_detail='CBTT' THEN $ptg1 ELSE 0 END) AS osb FROM db_mill ");
while ($bry3 = mysqli_fetch_array($ary3)){ $oHI1 = $bry3['ohi']; $oSD1 = $bry3['osd']; $oSB1 = $bry3['osb']; }
$cposumsd += $cposd;
$cposumsl += $cposl;
$cposumsb = $cposumsd+$cposumsl;

$tHI1 += ($cposd+$cposl)*$oHI1;
$oilhi = $tHI1/$cposumsb;
	$tSD1 += ($cposd+$cposl)*$oSD1;
	$oilsd = $tSD1/$cposumsb; 
		$tSB1 += ($cposd+$cposl)*$oSB1;
		$oilsb = $tSB1/$cposumsb; 		
} 	
//-----------------------------------------------------------------				 
//ripeness
	if($rpnsh1>$rpns_poor1 and $rpnsh1<=$rpns_poor2 ){$fph1 = '#FFF'; $wph1 = $merah;}
elseif($rpnsh1>$rpns_sati1 and $rpnsh1<=$rpns_sati2 ){$fph1 = '#000'; $wph1 = $lime;}
elseif($rpnsh1>$rpns_fair1 and $rpnsh1<=$rpns_fair2 ){$fph1 = '#000'; $wph1 = $kuning;}
elseif($rpnsh1>$rpns_good1 and $rpnsh1<=$rpns_good2 ){$fph1 = '#000'; $wph1 = $hijau;}
								 		   		 else{$fph1 = '#FFF'; $wph1 = '';}
	if($rpnsh2>$rpns_poor1 and $rpnsh2<=$rpns_poor2 ){$fph2 = '#FFF'; $wph2 = $merah;}
elseif($rpnsh2>$rpns_sati1 and $rpnsh2<=$rpns_sati2 ){$fph2 = '#000'; $wph2 = $lime;}
elseif($rpnsh2>$rpns_fair1 and $rpnsh2<=$rpns_fair2 ){$fph2 = '#000'; $wph2 = $kuning;}
elseif($rpnsh2>$rpns_good1 and $rpnsh2<=$rpns_good2 ){$fph2 = '#000'; $wph2 = $hijau;}
								 		   		 else{$fph2 = '#FFF'; $wph2 = '';}
	if($rpnsh3>$rpns_poor1 and $rpnsh3<=$rpns_poor2 ){$fph3 = '#FFF'; $wph3 = $merah;}
elseif($rpnsh3>$rpns_sati1 and $rpnsh3<=$rpns_sati2 ){$fph3 = '#000'; $wph3 = $lime;}
elseif($rpnsh3>$rpns_fair1 and $rpnsh3<=$rpns_fair2 ){$fph3 = '#000'; $wph3 = $kuning;}
elseif($rpnsh3>$rpns_good1 and $rpnsh3<=$rpns_good2 ){$fph3 = '#000'; $wph3 = $hijau;}
								 		   		 else{$fph3 = '#FFF'; $wph3 = '';}										   										   
	if($rpnssd>$rpns_poor1 and $rpnssd<=$rpns_poor2 ){$fph4 = '#FFF'; $wph4 = $merah;}
elseif($rpnssd>$rpns_sati1 and $rpnssd<=$rpns_sati2 ){$fph4 = '#000'; $wph4 = $lime;}
elseif($rpnssd>$rpns_fair1 and $rpnssd<=$rpns_fair2 ){$fph4 = '#000'; $wph4 = $kuning;}
elseif($rpnssd>$rpns_good1 and $rpnssd<=$rpns_good2 ){$fph4 = '#000'; $wph4 = $hijau;}
								 		         else{$fph4 = '#FFF'; $wph4 = '';}
	if($rpnssb>$rpns_poor1 and $rpnssb<=$rpns_poor2 ){$fph5 = '#FFF'; $wph5 = $merah;}
elseif($rpnssb>$rpns_sati1 and $rpnssb<=$rpns_sati2 ){$fph5 = '#000'; $wph5 = $lime;}
elseif($rpnssb>$rpns_fair1 and $rpnssb<=$rpns_fair2 ){$fph5 = '#000'; $wph5 = $kuning;}
elseif($rpnssb>$rpns_good1 and $rpnssb<=$rpns_good2 ){$fph5 = '#000'; $wph5 = $hijau;}
								 		   		 else{$fph5 = '#FFF'; $wph5 = '';}								 
//Berondolan
	if($loseh1>$lose_poor1 and $loseh1<=$lose_poor2 ){$fpj1 = '#FFF'; $wpj1 = $merah;}
elseif($loseh1>$lose_sati1 and $loseh1<=$lose_sati2 ){$fpj1 = '#000'; $wpj1 = $lime;}
elseif($loseh1>$lose_fair1 and $loseh1<=$lose_fair2 ){$fpj1 = '#000'; $wpj1 = $kuning;}
elseif($loseh1>$lose_good1 and $loseh1<=$lose_good2 ){$fpj1 = '#000'; $wpj1 = $hijau;}
								 		   		 else{$fpj1 = '#FFF'; $wpj1 = '';}
	if($loseh2>$lose_poor1 and $loseh2<=$lose_poor2 ){$fpj2 = '#FFF'; $wpj2 = $merah;}
elseif($loseh2>$lose_sati1 and $loseh2<=$lose_sati2 ){$fpj2 = '#000'; $wpj2 = $lime;}
elseif($loseh2>$lose_fair1 and $loseh2<=$lose_fair2 ){$fpj2 = '#000'; $wpj2 = $kuning;}
elseif($loseh2>$lose_good1 and $loseh2<=$lose_good2 ){$fpj2 = '#000'; $wpj2 = $hijau;}
								 		   		 else{$fpj2 = '#FFF'; $wpj2 = '';}
	if($loseh3>$lose_poor1 and $loseh3<=$lose_poor2 ){$fpj3 = '#FFF'; $wpj3 = $merah;}
elseif($loseh3>$lose_sati1 and $loseh3<=$lose_sati2 ){$fpj3 = '#000'; $wpj3 = $lime;}
elseif($loseh3>$lose_fair1 and $loseh3<=$lose_fair2 ){$fpj3 = '#000'; $wpj3 = $kuning;}
elseif($loseh3>$lose_good1 and $loseh3<=$lose_good2 ){$fpj3 = '#000'; $wpj3 = $hijau;}
								 		   		 else{$fpj3 = '#FFF'; $wpj3 = '';}												 												 
	if($losesd>$lose_poor1 and $losesd<=$lose_poor2 ){$fpj4 = '#FFF'; $wpj4 = $merah;}
elseif($losesd>$lose_sati1 and $losesd<=$lose_sati2 ){$fpj4 = '#000'; $wpj4 = $lime;}
elseif($losesd>$lose_fair1 and $losesd<=$lose_fair2 ){$fpj4 = '#000'; $wpj4 = $kuning;}
elseif($losesd>$lose_good1 and $losesd<=$lose_good2 ){$fpj4 = '#000'; $wpj4 = $hijau;}
								 	  	   		 else{$fpj4 = '#FFF'; $wpj4 = '';}
	if($losesb>$lose_poor1 and $losesb<=$lose_poor2 ){$fpj5 = '#FFF'; $wpj5 = $merah;}
elseif($losesb>$lose_sati1 and $losesb<=$lose_sati2 ){$fpj5 = '#000'; $wpj5 = $lime;}
elseif($losesb>$lose_fair1 and $losesb<=$lose_fair2 ){$fpj5 = '#000'; $wpj5 = $kuning;}
elseif($losesb>$lose_good1 and $losesb<=$lose_good2 ){$fpj5 = '#000'; $wpj5 = $hijau;}
								 		   		 else{$fpj5 = '#FFF'; $wpj5 = '';}

if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;"><?php if($bgtoer==0){echo '';}else{echo str_replace($tt,$km,$bgtoer);} ?></td>
<?php foreach($stg as $key=>$y){		
$data = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='".$y['thn']."' and periode='".$y['bln']."' and ".$mill." and ket='Aktual' and id_detail='CPOK' THEN ".$y['tgl_db']." ELSE 0 END) AS cpok,
SUM(CASE WHEN tahun='".$y['thn']."' and periode='".$y['bln']."' and ".$mill." and ket='Aktual' and id_detail='TOLH' THEN ".$y['tgl_db']." ELSE 0 END) AS tolh from db_mill ");						
while ($r = mysqli_fetch_array($data)){$cpok = $r['cpok']; $tolh = $r['tolh']; }
if($cpok == 0 or $tolh == 0){ $oerhi = 0; }else{ $oerhi = ($cpok/$tolh)*100; } ?>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $bb ?>;color:<?php if($oerhi<$bgtoer){echo '#F00';}else{echo '';} ?>"><?php if($oerhi==0){echo '';}else{echo str_replace($tt,$km,$oerhi);} ?></td>
<?php } ?>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $bb ?>;color:<?php if($oersd<$bgtoer){echo '#F00';}else{echo '';} ?>"><?php if($oersd==0){echo '';}else{echo str_replace($tt,$km,$oersd);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $bb ?>;color:<?php if($oersb<$bgtoer){echo '#F00';}else{echo '';} ?>"><?php if($oersb==0){echo '';}else{echo str_replace($tt,$km,$oersb);} ?></td>
<?php $rata3 = array();	
foreach($stg as $key=>$y){ $tgl = $y['tgl_db'];
if(substr($region,0,3)=='BGA'){ $aku = " id_area>'' and mid(estate,4,1)='M' "; }
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $aku = " id_lokasi='$region' and mid(estate,4,1)='M' "; }
elseif(substr($region,0,3)=='REG'){ $aku = " id_region='$region' and mid(estate,4,1)='M' "; }
elseif(substr($region,0,3)=='Are'){ $aku = " id_area='$region' and mid(estate,4,1)='M' "; }
elseif(substr($region,3,1)=='M'){ $aku = " estate='$region' "; }
$srpn=mysqli_query($conn, "SELECT * FROM db_mutubuah WHERE tahun='".$y['thn']."' and periode='".$y['bln']."' and ".$aku." and ket='Aktual' and id_detail='RPNS' ");
while ($r = mysqli_fetch_array($srpn)){  
	if( $r[$tgl]>0 or $r[$tgl]>'' ){ 
	array_push($rata3, array('rpns'=>$r[$tgl] )); 
	}  
}
$jml_rpnr=count($rata3);  
$sum_rpnr=array_sum(array_column($rata3,'rpns'));
if($sum_rpnr==0 or $jml_rpnr==0){$rpnshi=0;}else{$rpnshi=$sum_rpnr/$jml_rpnr;}
	if($rpnshi>$rpns_poor1 and $rpnshi<=$rpns_poor2 ){$fphi = '#FFF'; $wphi = $merah;}
elseif($rpnshi>$rpns_sati1 and $rpnshi<=$rpns_sati2 ){$fphi = '#000'; $wphi = $lime;}
elseif($rpnshi>$rpns_fair1 and $rpnshi<=$rpns_fair2 ){$fphi = '#000'; $wphi = $kuning;}
elseif($rpnshi>$rpns_good1 and $rpnshi<=$rpns_good2 ){$fphi = '#000'; $wphi = $hijau;}
								 		   		 else{$fphi = '#FFF'; $wphi = '';} ?>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wphi ?>;color:<?php echo $fphi ?>"><?php if($rpnshi==0){echo '';}else{echo str_replace($tt,$km,$rpnshi);} ?></td>
<?php } ?>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wph4 ?>;color:<?php echo $fph4 ?>"><?php if($rpnssd==0){echo '';}else{echo str_replace($tt,$km,$rpnssd);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wph5 ?>;color:<?php echo $fph5 ?>"><?php if($rpnssb==0){echo '';}else{echo str_replace($tt,$km,$rpnssb);} ?></td>
<?php $rata4 = array();
foreach($stg as $key=>$y){	
if(substr($region,0,3)=='BGA'){ $aku = " id_area>'' and mid(estate,4,1)='M' "; }
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $aku = " id_lokasi='$region' and mid(estate,4,1)='M' "; }
elseif(substr($region,0,3)=='REG'){ $aku = " id_region='$region' and mid(estate,4,1)='M' "; }
elseif(substr($region,0,3)=='Are'){ $aku = " id_area='$region' and mid(estate,4,1)='M' "; }
elseif(substr($region,3,1)=='M'){ $aku = " estate='$region' "; }	
$slos=mysqli_query($conn, "SELECT * FROM db_mutubuah WHERE tahun='".$y['thn']."' and periode='".$y['bln']."' and ".$aku." and ket='Aktual' and id_detail='LOSE' ");
while ($r = mysqli_fetch_array($slos)){ $tgl = $y['tgl_db']; 
	if( $r[$tgl]>0 or $r[$tgl]>'' ){ 
	array_push($rata4, array('lose'=>$r[$tgl] )); 
	}  
}
$jml_losr=count($rata4);  
$sum_losr=array_sum(array_column($rata4,'lose'));
if($sum_losr==0 or $jml_losr==0){$losehi=0;}else{$losehi=$sum_losr/$jml_losr;}
	if($losehi>$lose_poor1 and $losehi<=$lose_poor2 ){$fpji = '#FFF'; $wpji = $merah;}
elseif($losehi>$lose_sati1 and $losehi<=$lose_sati2 ){$fpji = '#000'; $wpji = $lime;}
elseif($losehi>$lose_fair1 and $losehi<=$lose_fair2 ){$fpji = '#000'; $wpji = $kuning;}
elseif($losehi>$lose_good1 and $losehi<=$lose_good2 ){$fpji = '#000'; $wpji = $hijau;}
								 		   		 else{$fpji = '#FFF'; $wpji = '';} ?>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpji ?>;color:<?php echo $fpji ?>"><?php if($losehi==0){echo '';}else{echo str_replace($tt,$km,$losehi);} ?></td>
<?php } ?>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpj4 ?>;color:<?php echo $fpj4 ?>"><?php if($losesd==0){echo '';}else{echo str_replace($tt,$km,$losesd);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpj5 ?>;color:<?php echo $fpj5 ?>"><?php if($losesb==0){echo '';}else{echo str_replace($tt,$km,$losesb);} ?></td>

<?php foreach($stg as $key=>$y){	if(substr($region,3,1)=='M'){$db_mill = 'db_mill'; $dmill=$mill;}else{$db_mill = 'db_mill_dashboard';$dmill=" mill='$region' ";}	
$data = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='".$y['thn']."' and periode='".$y['bln']."' and ".$dmill." and ket='Aktual' and id_detail='CITT' THEN ".$y['tgl_db']." ELSE 0 END) AS oilhi from $db_mill ");						
while ($r = mysqli_fetch_array($data)){$oilhi = $r['oilhi']; } ?>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $bb ?>;color:<?php if($oilhi>1.3){echo '#F00';}else{echo '';} ?>"><?php if($oilhi==0){echo '';}else{echo str_replace($tt,$km,$oilhi);} ?></td>
<?php } ?>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $bb ?>;color:<?php if($oilsd>1.3){echo '#F00';}else{echo '';} ?>"><?php if($oilsd==0){echo '';}else{echo str_replace($tt,$km,$oilsd);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $bb ?>;color:<?php if($oilsb>1.3){echo '#F00';}else{echo '';} ?>"><?php if($oilsb==0){echo '';}else{echo str_replace($tt,$km,$oilsb);} ?></td>

 </tr>
 <?php } ?>
 </tbody>
</table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>