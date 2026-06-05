<?php include '../data/conn.php'; include '../data/comp_ip.php'; 
$time_sekarang = time();
include '../data/fungsi.php';
if(isset($_GET['ep'])==''){$ep = '';}else{$ep = $_GET['ep'];}
if($ep == 1){$tt = '.'; $km = ','; }elseif($ep == 2){ $tt = '.'; $km = '.'; }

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


if($bln1=='1'){  $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='2'){ $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='3'){  $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='4'){  $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='5'){  $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='6'){  $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='7'){  $bg1='b2';$bg2='b3';$bg3='b4';$bg4='b5';$bg5='b6';
}elseif($bln1=='8'){  $bg1='b3';$bg2='b4';$bg3='b5';$bg4='b6';$bg5='b7';
}elseif($bln1=='9'){  $bg1='b4';$bg2='b5';$bg3='b6';$bg4='b7';$bg5='b8';
}elseif($bln1=='10'){ $bg1='b5';$bg2='b6';$bg3='b7';$bg4='b8';$bg5='b9';
}elseif($bln1=='11'){ $bg1='b6';$bg2='b7';$bg3='b8';$bg4='b9';$bg5='b10';
}elseif($bln1=='12'){ $bg1='b7';$bg2='b8';$bg3='b9';$bg4='b10';$bg5='b11';}

if($w0<=10){$wa = 1; $wb = 10;}else{$wa = 1; $wb = $w0;}

$item = 'RPNS'; //Ripeness
$std = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub1 ELSE 0 END) AS exce1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub2 ELSE 0 END) AS exce2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub1 ELSE 0 END) AS good1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub2 ELSE 0 END) AS good2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS sati1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS sati2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub1 ELSE 0 END) AS fair1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub2 ELSE 0 END) AS fair2,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub1 ELSE 0 END) AS poor1,
	sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub2 ELSE 0 END) AS poor2				
                                     FROM db_mutubuah_std  ");	
while ($std2 = mysqli_fetch_array($std)) { 
//$exce1 = $std2['exce1'];$exce2 = $std2['exce2'];
$good1 = $std2['good1'];$good2 = $std2['good2'];
$sati1 = $std2['sati1'];$sati2 = $std2['sati2'];
$fair1 = $std2['fair1'];$fair2 = $std2['fair2'];
$poor1 = $std2['poor1'];$poor2 = $std2['poor2']; } 
$bb = array('JAN','FEB','MAR','APR','MEI','JUN','JUL','AGT','SEP','OKT','NOV','DES');
if($bln1==10){$bln_text = 'OKTOBER';}elseif($bln1==11){$bln_text = 'NOVEMBER';}elseif($bln1==12){$bln_text = 'DESEMBER';}else{$bln_text = bulan_angka($bln1);}	 
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Mutu Buah Ripeness.xls");
?>
<h1>MUTU BUAH RIPENESS</h1>             
Periode : <?php echo $bln_text.' '.$thn1; ?>

<table cellpadding="0" cellspacing="0" border="1" class="display" id="example">
<thead class="bg-primary">
<tr class="text-white" >
<th style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
<th style="vertical-align:middle;text-align:center" colspan="5">HISTORIS BULANAN</th>
<th style="vertical-align:middle;text-align:center" colspan="<?php echo $wb+2 ?>">Historis Per Tanggal Bulan ini</th>
<th style="vertical-align:middle;text-align:center" colspan="2">REKAP</th>
<tr>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg1)-1] ?></th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg2)-1] ?></th>
<th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg3)-1] ?></th>
<th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg4)-1] ?></th>
<th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg5)-1] ?></th>
<?php
for($ms = $wa; $ms<=$wb;$ms++){
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='';}else{$tm=''; $tm2='';}	
echo '<th style="vertical-align:middle;color:'.$tm.';background:'.$tm2.';text-align:center">Tgl<br><strong>'.$ms.'</strong></th>'; } ?>
<th style="vertical-align:middle;text-align:center">Var</th>
<th style="vertical-align:middle;text-align:center">Hi-HL</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
</tr>
</thead>
<tbody>
<?php $no=0;
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='REGION' order by bg ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (ar='$pu' and em='ESTATE') or (ar='$pu' and em='DIVISI' and kkr='AKTIF') order by ar ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $no++;
//-----------------------------------------------------------------
$Fatil = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and detail='Ripeness' THEN $bg1 ELSE 0 END) AS bg1,
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and detail='Ripeness' THEN $bg2 ELSE 0 END) AS bg2,
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and detail='Ripeness' THEN $bg3 ELSE 0 END) AS bg3,
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and detail='Ripeness' THEN $bg4 ELSE 0 END) AS bg4,
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and detail='Ripeness' THEN $bg5 ELSE 0 END) AS bg5						
                                     FROM db_mutubuah_bln  ");									 
while ($pt0 = mysqli_fetch_array($Fatil)){
if($pt0['bg1']==0){$avn1=0;}else{$avn1=$pt0['bg1']; }
if($pt0['bg2']==0){$avn2=0;}else{$avn2=$pt0['bg2']; }
if($pt0['bg3']==0){$avn3=0;}else{$avn3=$pt0['bg3']; }
if($pt0['bg4']==0){$avn4=0;}else{$avn4=$pt0['bg4']; }
if($pt0['bg5']==0){$avn5=0;}else{$avn5=$pt0['bg5']; }  }
 
$t1 = mysqli_query($conn, "SELECT sum($ptg1) as ptg1, sum($ptg2) as ptg2, sum($tsdhi) as shi FROM 
db_mutubuah where tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and detail='Ripeness' ");
while ($pt1 = mysqli_fetch_array($t1)){$hi = $pt1['ptg1']; $hl = $pt1['ptg2']; $nshi = $pt1['shi']; }
$jshi = 0;
for($ns = 1; $ns<=$w0;$ns++){ $tgl = 'tgl'.$ns;
$bfr0 = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and detail='Ripeness' ");	
while ($bfr = mysqli_fetch_array($bfr0)){
$n0 = $bfr['tgl']; if($bfr['tgl']==0){$jshi=$jshi;}else{$jshi++; }  }  }
if($nshi==0 or $jshi==0){$shi=0;}else{$shi = $nshi/$jshi;}

$bfr1 = mysqli_query($conn, "SELECT sum($sbl) as sbll  FROM db_mutubuah_bln WHERE tahun='$thn1' and estate='$region' and ket='Aktual' and detail='Ripeness' ");	
while ($bfr2 = mysqli_fetch_array($bfr1)){ $sbll = $bfr2['sbll'];  }
if(($sbll+$shi)==0){$sbi=0;}else{$sbi= ($sbll+$shi)/$bln1;}
//-----------------------------------------------------------------
if($hi==0 or $hl==0){$kurang=0; }else{ $kurang = ($hi-$hl); } 
if($kurang<0 ){
$fp0 = '#FFF'; $wp0 = '#F00';}//merah
elseif($kurang>0 ){
$fp0 = '#000'; $wp0 = '#0F0';}//biru
else{$fp0 = '#FFF'; $wp0 = '';}

if($shi>$poor1 and $shi<=$poor2 ){$fp2 = '#FFF'; $wp2 = $merah;}
elseif($shi>$sati1 and $shi<=$sati2 ){$fp2 = '#000'; $wp2 = $lime;}
elseif($shi>$fair1 and $shi<=$fair2 ){$fp2 = '#000'; $wp2 = $kuning;}
elseif($shi>$good1 and $shi<=$good2 ){$fp2 = '#000'; $wp2 = $hijau;}
else{$fp2 = '#FFF'; $wp2 = '';}

if($sbi>$poor1 and $sbi<=$poor2 ){$fp3 = '#FFF'; $wp3 = $merah;}
elseif($sbi>$sati1 and $sbi<=$sati2 ){$fp3 = '#000'; $wp3 = $lime;}
elseif($sbi>$fair1 and $sbi<=$fair2 ){$fp3 = '#000'; $wp3 = $kuning;}
elseif($sbi>$good1 and $sbi<=$good2 ){$fp3 = '#000'; $wp3 = $hijau;}
else{$fp3 = '#FFF'; $wp3 = '';}

if($avn1>$poor1 and $avn1<=$poor2 ){$fs1 = '#FFF'; $ws1 = $merah;}
elseif($avn1>$sati1 and $avn1<=$sati2 ){$fs1 = '#000'; $ws1 = $lime;}
elseif($avn1>$fair1 and $avn1<=$fair2 ){$fs1 = '#000'; $ws1 = $kuning;}
elseif($avn1>$good1 and $avn1<=$good2 ){$fs1 = '#000'; $ws1 = $hijau;}
else{$fs1 = '#FFF'; $ws1 = '';}

if($avn2>$poor1 and $avn2<=$poor2 ){$fs2 = '#FFF'; $ws2 = $merah;}
elseif($avn2>$sati1 and $avn2<=$sati2 ){$fs2 = '#000'; $ws2 = $lime;}
elseif($avn2>$fair1 and $avn2<=$fair2 ){$fs2 = '#000'; $ws2 = $kuning;}
elseif($avn2>$good1 and $avn2<=$good2 ){$fs2 = '#000'; $ws2 = $hijau;}
else{$fs2 = '#FFF'; $ws2 = '';}

if($avn3>$poor1 and $avn3<=$poor2 ){$fs3 = '#FFF'; $ws3 = $merah;}
elseif($avn3>$sati1 and $avn3<=$sati2 ){$fs3 = '#000'; $ws3 = $lime;}
elseif($avn3>$fair1 and $avn3<=$fair2 ){$fs3 = '#000'; $ws3 = $kuning;}
elseif($avn3>$good1 and $avn3<=$good2 ){$fs3 = '#000'; $ws3 = $hijau;}
else{$fs3 = '#FFF'; $ws3 = '';}

if($avn4>$poor1 and $avn4<=$poor2 ){$fs4 = '#FFF'; $ws4 = $merah;}
elseif($avn4>$sati1 and $avn4<=$sati2 ){$fs4 = '#000'; $ws4 = $lime;}
elseif($avn4>$fair1 and $avn4<=$fair2 ){$fs4 = '#000'; $ws4 = $kuning;}
elseif($avn4>$good1 and $avn4<=$good2 ){$fs4 = '#000'; $ws4 = $hijau;}
else{$fs4 = '#FFF'; $ws4 = '';}

if($avn5>$poor1 and $avn5<=$poor2 ){$fs5 = '#FFF'; $ws5 = $merah;}
elseif($avn5>$sati1 and $avn5<=$sati2 ){$fs5 = '#000'; $ws5 = $lime;}
elseif($avn5>$fair1 and $avn5<=$fair2 ){$fs5 = '#000'; $ws5 = $kuning;}
elseif($avn5>$good1 and $avn5<=$good2 ){$fs5 = '#000'; $ws5 = $hijau;}
else{$fs5 = '#FFF'; $ws5 = '';}

if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}	
?>
<tr class="<?php echo $tebal ?>">
<td style="font-size:14px;vertical-align:middle;text-align:center;width:150;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $ws1 ?>;color:<?php echo $fs1 ?>">
<?php if($avn1==0){echo '';}else{echo str_replace($tt,$km,$avn1);} ?></td> 
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $ws2 ?>;color:<?php echo $fs2 ?>">
<?php if($avn2==0){echo '';}else{echo str_replace($tt,$km,$avn2);} ?></td> 
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $ws3 ?>;color:<?php echo $fs3 ?>">
<?php if($avn3==0){echo '';}else{echo str_replace($tt,$km,$avn3);} ?></td>
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $ws4 ?>;color:<?php echo $fs4 ?>">
<?php if($avn4==0){echo '';}else{echo str_replace($tt,$km,$avn4);} ?></td>
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $ws5 ?>;color:<?php echo $fs5 ?>">
<?php if($avn5==0){echo '';}else{echo str_replace($tt,$km,$avn5);} ?></td>
<?php
for($ms = $wa; $ms<=$wb;$ms++){ $ripe = 'tgl'.$ms;
$Crh = mysqli_query($conn, "SELECT sum($ripe) as ripe FROM db_mutubuah where tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and detail='Ripeness' ");	
while ($cr = mysqli_fetch_array($Crh)){$ripeness = $cr['ripe']; }
if($ripeness>$poor1 and $ripeness<=$poor2 ){$fp1 = '#FFF'; $wp1 = $merah;}
elseif($ripeness>$sati1 and $ripeness<=$sati2 ){$fp1 = '#000'; $wp1 = $lime;}
elseif($ripeness>$fair1 and $ripeness<=$fair2 ){$fp1 = '#000'; $wp1 = $kuning;}
elseif($ripeness>$good1 and $ripeness<=$good2 ){$fp1 = '#000'; $wp1 = $hijau;}
else{$fp1 = '#FFF'; $wp1 = '';}
?>
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp1 ?>;color:<?php echo $fp1 ?>">
<?php if($ripeness==0){echo '';}else{echo str_replace($tt,$km,$ripeness);} ?></td>
<?php } ?>
<td style="font-size:14px;vertical-align:middle;text-align:center;width:30;background-color:<?php echo $bb ?>;color:<?php if($kurang<0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($kurang>0){ echo '▲';}elseif($kurang<0){ echo '▼';}else{echo '';}	 ?></td>
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp0 ?>;color:<?php echo $fp0 ?>">
<?php if($kurang==0){echo '';}else{echo str_replace($tt,$km,$kurang);} ?></td>
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp2 ?>;color:<?php echo $fp2 ?>">
<?php if($shi==0){echo '';}else{echo str_replace($tt,$km,$shi);} ?></td>
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp3 ?>;color:<?php echo $fp3 ?>">
<?php if($sbi==0){echo '';}else{echo str_replace($tt,$km,$sbi);} ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>