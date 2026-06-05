<?php include '../data/conn.php'; include '../data/comp_ip.php'; 
$time_sekarang = time();
include '../data/fungsi.php';
if(isset($_GET['ep'])==''){$ep = '';}else{$ep = $_GET['ep'];}
if($ep == 1){$tt = '.'; $km = ','; }elseif($ep == 2){ $tt = '.'; $km = '.'; }
if($user_name=='Administrator' or $user_name=='Admin'){$balik = 'BGA';}
elseif(substr($user_name,0,3)=='REG' or substr($user_name,0,3)=='Are' or substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
$balik = $user_name;}else{$balik = '';}
if(isset($_GET['pu'])==''){$pu = $balik;}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='TRAKSI')  ");	
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;} 
if(isset($_GET['kd'])==''){$kend = 'DT'; $kend2='DUMP TRUCK';}else{
	$kend = $_GET['kd'];
	$fd = mysqli_query($conn,"select * from db_trs_kel_unit where id='$kend' ");
	if(mysqli_num_rows($fd)==0){$kend2='ALL UNIT';}else{
   	while ($r = mysqli_fetch_array($fd)){ $kend2 = $r['kelompok'];} } }
	if($kend=='ALL'){$sket = " ket>'' ";}else{$sket=" ket='$kend' ";} 
	
if(isset($_GET['pi'])==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = date("d-m-Y",strtotime($_GET['pi']));}

$w0 = substr($pi,0,2);
$xb0 = substr($pi,3,2);
$thn1 = substr($pi,6,4);
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
$bln = date('m', strtotime('-1 month', strtotime( $pi )));
if(substr($bln,0,1)==0){$bln2 = substr($bln,1);}else{$bln2 = $bln;}
$thn2 = date('Y', strtotime('-1 year', strtotime( $pi )));

$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);

if($bln1=='1'){  	  $bg1='b1';$bt1=1; $bg2='b2';$bt2=2; $bg3='b3';$bt3=3; 
}elseif($bln1=='2'){  $bg1='b1';$bt1=1; $bg2='b2';$bt2=2; $bg3='b3';$bt3=3; 
}elseif($bln1=='3'){  $bg1='b1';$bt1=1; $bg2='b2';$bt2=2; $bg3='b3';$bt3=3; 
}elseif($bln1=='4'){  $bg1='b1';$bt1=1; $bg2='b2';$bt2=2; $bg3='b3';$bt3=3; 
}elseif($bln1=='5'){  $bg1='b2';$bt1=2; $bg2='b3';$bt2=3; $bg3='b4';$bt3=4; 
}elseif($bln1=='6'){  $bg1='b3';$bt1=3; $bg2='b4';$bt2=4; $bg3='b5';$bt3=5; 
}elseif($bln1=='7'){  $bg1='b4';$bt1=4; $bg2='b5';$bt2=5; $bg3='b6';$bt3=6; 
}elseif($bln1=='8'){  $bg1='b5';$bt1=5; $bg2='b6';$bt2=6; $bg3='b7';$bt3=7; 
}elseif($bln1=='9'){  $bg1='b6';$bt1=6; $bg2='b7';$bt2=7; $bg3='b8';$bt3=8; 
}elseif($bln1=='10'){  $bg1='b7';$bt1=7; $bg2='b8';$bt2=8; $bg3='b9';$bt3=9; 
}elseif($bln1=='11'){  $bg1='b8';$bt1=8; $bg2='b9';$bt2=9; $bg3='b10';$bt3=10; 
}elseif($bln1=='12'){  $bg1='b9';$bt1=9; $bg2='b10';$bt2=10; $bg3='b11';$bt3=11; }

//========================================FORMULASI DATA
$data1 = array(); $no = 0;
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where rank='LOK' or rank='REG' or rank='TRAKSI' order by reg,data_order ");	}
elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or lokasi='$pu' and rank='TRAKSI' order by reg,nama_region "); }
elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or  kelompok='$pu' and rank='TRAKSI' ");}
elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or ar='$pu' and rank='TRAKSI' ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu'  ");	}
while ($tp = mysqli_fetch_array($rg)){  $region = $tp['nama_region']; $no++; 
$tsum = tsum($region);

$dhr = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Target' and id_detail='PPMT' and ".$sket." THEN $tsdhi ELSE 0 END) AS pmtgtsd,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='PPMT' and ".$sket." THEN $tsdhi ELSE 0 END) AS pmactsd
                                     FROM db_trs_harian ");
while ($x1 = mysqli_fetch_array($dhr)){$pmactsd=$x1['pmactsd']; $pmtgtsd=$x1['pmtgtsd'];}
										 
$hb = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='PPMT' and ".$sket." THEN $bg1 ELSE 0 END) AS pmtgt1,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='PPMT' and ".$sket." THEN $bg2 ELSE 0 END) AS pmtgt2,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='PPMT' and ".$sket." THEN $bg3 ELSE 0 END) AS pmtgt3,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='PPMT' and ".$sket." THEN $bg1 ELSE 0 END) AS pmact1,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='PPMT' and ".$sket." THEN $bg2 ELSE 0 END) AS pmact2,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='PPMT' and ".$sket." THEN $bg3 ELSE 0 END) AS pmact3,	
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='UNOP' and ".$sket." THEN $bg1 ELSE 0 END) AS pptgt1,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='UNOP' and ".$sket." THEN $bg2 ELSE 0 END) AS pptgt2,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='UNOP' and ".$sket." THEN $bg3 ELSE 0 END) AS pptgt3,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='UNOP' and ".$sket." THEN $bg1 ELSE 0 END) AS ppact1,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='UNOP' and ".$sket." THEN $bg2 ELSE 0 END) AS ppact2,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='UNOP' and ".$sket." THEN $bg3 ELSE 0 END) AS ppact3,									
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='PPMT' and ".$sket." THEN $sbl ELSE 0 END) AS pmtgtsl,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='PPMT' and ".$sket." THEN $sbl ELSE 0 END) AS pmactsl
                                     FROM db_trs_bln ");									 
while ($x1 = mysqli_fetch_array($hb)){
	$pmtgt1=$x1['pmtgt1']; $pmtgt2=$x1['pmtgt2']; $pmtgt3=$x1['pmtgt3'];
	$pmact1=$x1['pmact1']; $pmact2=$x1['pmact2']; $pmact3=$x1['pmact3'];
	$pptgt1=$x1['pptgt1']; $pptgt2=$x1['pptgt2']; $pptgt3=$x1['pptgt3'];
	$ppact1=$x1['ppact1']; $ppact2=$x1['ppact2']; $ppact3=$x1['ppact3'];
	$pmactsl=$x1['pmactsl']; $pmtgtsl=$x1['pmtgtsl']; }
if($pptgt1==0 or $ppact1==0 or $ppact1>$pptgt1){$bdact1=0;}else{$bdact1=$pptgt1-$ppact1;}
if($pptgt2==0 or $ppact2==0 or $ppact2>$pptgt2){$bdact2=0;}else{$bdact2=$pptgt2-$ppact2;}
if($pptgt3==0 or $ppact3==0 or $ppact3>$pptgt3){$bdact3=0;}else{$bdact3=$pptgt3-$ppact3;}
	if($pmtgt1==0 or $pmact1==0){$pmper1=0;}else{$pmper1=($pmact1/$pmtgt1)*100;}
	if($pmtgt2==0 or $pmact2==0){$pmper2=0;}else{$pmper2=($pmact2/$pmtgt2)*100;}
	if($pmtgt3==0 or $pmact3==0){$pmper3=0;}else{$pmper3=($pmact3/$pmtgt3)*100;}
	if($pmtgtsd==0 or $pmactsd==0){$pmpersd=0;}else{$pmpersd=($pmactsd/$pmtgtsd)*100;}
	if(($pmtgtsl+$pmtgtsd)==0 or ($pmactsl+$pmactsd)==0){$pmpersb=0;}else{$pmpersb=(($pmactsl+$pmactsd)/($pmtgtsl+$pmtgtsd))*100;}
if($pptgt1==0 or $bdact1==0){$bdper1=0;}else{$bdper1=($bdact1/$pptgt1)*100;}
if($pptgt2==0 or $bdact2==0){$bdper2=0;}else{$bdper2=($bdact2/$pptgt2)*100;}
if($pptgt3==0 or $bdact3==0){$bdper3=0;}else{$bdper3=($bdact3/$pptgt3)*100;}	

	
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}

//==================================================================== SDHI	
$dtgt=$dact=$jtgt=$jact=0;
for($ns = 1; $ns<=$w0;$ns++){$tgl = 'tgl'.$ns;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ns' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
$bfr0 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Target' and id_detail='UNOP' and ".$sket." THEN $tgl ELSE 0 END) AS tgt,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='UNOP' and ".$sket." THEN $tgl ELSE 0 END) AS act FROM db_trs_harian ");
while ($x = mysqli_fetch_array($bfr0)){
if($x['tgt']==0 or $ml=='M' or $ml=='L'){$jtgt=$jtgt; $dtgt=$dtgt;}else{$jtgt++; $dtgt+=$x['tgt'];}
if($x['act']==0 or $ml=='M' or $ml=='L'){$jact=$jact; $dact=$dact;}else{$jact++; $dact+=$x['act'];} } }

if($jtgt==0 or $dtgt==0){$pptgtsd=0;}else{$pptgtsd = round($dtgt,0)/$jtgt;}
if($jact==0 or $dact==0){$ppactsd=0;}else{$ppactsd = round($dact,0)/$jact;}
	if($pptgtsd==0 or $ppactsd==0 or $ppactsd>$pptgtsd){$bdactsd=0;}else{$bdactsd=round($pptgtsd,0)-round($ppactsd,0);}
	if($bdactsd==0 or $pptgtsd==0){$bdpersd=0;}else{$bdpersd=($bdactsd/$pptgtsd)*100;}
//==================================================================== SDBL
$sltgt=$slact=$tgtjbl=$actjbl=0;
if($pptgtsd==0){$tgtjbi=0;}else{$tgtjbi=1;} if($ppactsd==0){$actjbl=0;}else{$actjbl=1;}
if($bln1==1){$bln3=1;}else{$bln3=$bln1-1;}
for($ns=1; $ns<=$bln3;$ns++){ $bln='b'.$ns;
$rf = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='UNOP' and ".$sket." THEN $bln ELSE 0 END) AS tgt,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='UNOP' and ".$sket." THEN $bln ELSE 0 END) AS act
						FROM db_trs_bln ");	
while ($r = mysqli_fetch_array($rf)){
if($r['tgt']==0){$tgtjbl=$tgtjbl; $sltgt=$sltgt;}else{$tgtjbl++; $sltgt+=$r['tgt'];} 
if($r['act']==0){$actjbl=$actjbl; $slact=$slact;}else{$actjbl++; $slact+=$r['act'];}  }  }
if($sltgt+$pptgtsd==0){$pptgtsb=0;}else{$pptgtsb=($sltgt+$pptgtsd)/($tgtjbi+$tgtjbl);} 
if($slact+$ppactsd==0){$ppactsb=0;}else{$ppactsb=($slact+$ppactsd)/($actjbi+$actjbl); }
	if($pptgtsb==0 or $ppactsb==0 or $ppactsb>$pptgtsb){$bdactsb=0;}else{$bdactsb=($pptgtsb-$ppactsb);}
	if($pptgtsb==0 or $bdactsb==0){$bdpersb=0;}else{$bdpersb=($bdactsb/$pptgtsb)*100;}
//====================================================================


array_push($data1, array("un" => $region, "bb" => $bb, "tebal" => $tebal, 
						 "pmtgt1" => $pmtgt1, "pmtgt2" => $pmtgt2, "pmtgt3" => $pmtgt3,
						 "pmact1" => $pmact1, "pmact2" => $pmact2, "pmact3" => $pmact3, 
						 "pmper1" => $pmper1, "pmper2" => $pmper2, "pmper3" => $pmper3,
						 "pmtgtsd" => $pmtgtsd, "pmactsd" => $pmactsd, "pmpersd" => $pmpersd,
						 "pmtgtsb" => $pmtgtsl+$pmtgtsd, "pmactsb" => $pmactsl+$pmactsd, "pmpersb" => $pmpersb,
						 "pptgt1" => $pptgt1, "pptgt2" => $pptgt2, "pptgt3" => $pptgt3,
						 "bdact1" => $bdact1, "bdact2" => $bdact2, "bdact3" => $bdact3,
						 "bdper1" => $bdper1, "bdper2" => $bdper2, "bdper3" => $bdper3,
						 "pptgtsd" => $pptgtsd, "bdactsd" => $bdactsd, "bdpersd" => $bdpersd, 
						 "pptgtsb" => $pptgtsb, "bdactsb" => $bdactsb, "bdpersb" => $bdpersb, 
						  ));
}

if($w0<=5){$wa = 1; $wb = 5;}else{$wa = 1; $wb = $w0;}
if($bln1==10){$bln_text = 'OKTOBER';}elseif($bln1==11){$bln_text = 'NOVEMBER';}elseif($bln1==12){$bln_text = 'DESEMBER';}else{$bln_text = bulan_angka($bln1);}	 
$bb = array('JAN','FEB','MAR','APR','MEI','JUN','JUL','AGT','SEP','OKT','NOV','DES');
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Preventive Maintenance.xls");
?>
<h1>Preventive Maintenance</h1>             
Periode : <?php echo $bln_text.' '.$thn1; ?>

<table cellpadding="0" cellspacing="0" border="1" class="display" id="example">
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black;background:#06F;color:#FFF">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Unit</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="2">Uraian</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="3">Historis Bulanan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="<?php echo $wb ?>">Historis Pertanggal Bulan Ini</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2">Rekap</th>
</tr>
<tr class="text-white bg-primary" style="border: 1px solid black;background:#06F;color:#FFF">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg1)-1] ?></th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg2)-1] ?></th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg3)-1] ?></th>
<?php

for($ms = $wa; $ms<=$wb;$ms++){$hari = $thn1.'-'.$bln1.'-'.$ms;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='';}else{$tm=''; $tm2='';}
echo '<th class="bg-primary" style="vertical-align:middle;color:'.$tm.';background:'.$tm2.';text-align:center">'.hari($hari).'<br><strong>'.$ms.'</strong></th>'; } ?>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">sdHi</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">sdBi</th>
</thead>
<tbody>							

<?php foreach ($data1 as $key=>$d){ ?>
<tr class="<?php echo $d['tebal'] ?>" style="border: 1px solid black">	
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>" ><?php echo uk($d['un']) ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>">Target</td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pmtgt1']==0){echo '';}else{echo str_replace($tt,$km,$d['pmtgt1']);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pmtgt2']==0){echo '';}else{echo str_replace($tt,$km,$d['pmtgt2']);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pmtgt3']==0){echo '';}else{echo str_replace($tt,$km,$d['pmtgt3']);} ?></td>
<?php 
$lsum = tsum($d['un']);
if($w0<=5){$wa = 1; $wb = 5;}else{$wa = 1; $wb = $w0;}
for($ms=$wa; $ms<=$wb;$ms++){ if($ms<=9){$ms1='0'.$ms;}else{$ms1=$ms;} 
$tgl = 'tgl'.$ms;
$lyn = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$lsum." and status='Target' and id_detail='PPMT' and ".$sket." THEN $tgl ELSE 0 END) AS pmtgt					
                                     FROM db_trs_harian ");	
while ($y3 = mysqli_fetch_array($lyn)){ $pmtgt = $y3['pmtgt'];} 
?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($pmtgt==0){echo '';}else{echo str_replace($tt,$km,$pmtgt);} ?></td> 
<?php } ?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pmtgtsd']==0){echo '';}else{echo str_replace($tt,$km,$d['pmtgtsd']);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pmtgtsb']==0){echo '';}else{echo str_replace($tt,$km,$d['pmtgtsb']);} ?></td> 
 
<tr class="<?php echo $d['tebal'] ?>" style="border: 1px solid black">	
<td class="td" style="text-align:center;color:#FFF"><?php echo uk($d['un']) ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>">Aktual</td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pmact1']==0){echo '';}else{echo str_replace($tt,$km,$d['pmact1']);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pmact2']==0){echo '';}else{echo str_replace($tt,$km,$d['pmact2']);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pmact3']==0){echo '';}else{echo str_replace($tt,$km,$d['pmact3']);} ?></td>
<?php 
$lsum = tsum($d['un']);
if($w0<=5){$wa = 1; $wb = 5;}else{$wa = 1; $wb = $w0;}
for($ms=$wa; $ms<=$wb;$ms++){ if($ms<=9){$ms1='0'.$ms;}else{$ms1=$ms;} 
$tgl = 'tgl'.$ms;
$lyn = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$lsum." and status='Aktual' and id_detail='PPMT' and ".$sket." THEN $tgl ELSE 0 END) AS pmact					
                                     FROM db_trs_harian ");	
while ($y3 = mysqli_fetch_array($lyn)){ $pmact = $y3['pmact'];} 
?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($pmact==0){echo '';}else{echo str_replace($tt,$km,$pmact);} ?></td> 
<?php } ?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pmactsd']==0){echo '';}else{echo str_replace($tt,$km,$d['pmactsd']);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pmactsb']==0){echo '';}else{echo str_replace($tt,$km,$d['pmactsb']);} ?></td> 

<tr class="<?php echo $d['tebal'] ?>" style="border: 1px solid black">	
<td class="td" style="text-align:center;color:#FFF"><?php echo uk($d['un']) ?></td>		
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>">Ach %</td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;
background:<?php echo bg_grwn(round($d['pmper1'],0)) ?>;color:<?php echo fn_font(round($d['pmper1'],0)) ?>"><?php if($d['pmper1']==0){echo '';}else{echo str_replace($tt,$km,$d['pmper1']);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;
background:<?php echo bg_grwn(round($d['pmper2'],0)) ?>;color:<?php echo fn_font(round($d['pmper2'],0)) ?>"><?php if($d['pmper2']==0){echo '';}else{echo str_replace($tt,$km,$d['pmper2']);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;
background:<?php echo bg_grwn(round($d['pmper3'],0)) ?>;color:<?php echo fn_font(round($d['pmper3'],0)) ?>"><?php if($d['pmper3']==0){echo '';}else{echo str_replace($tt,$km,$d['pmper3']);} ?></td>
<?php 
$lsum = tsum($d['un']);
if($w0<=5){$wa = 1; $wb = 5;}else{$wa = 1; $wb = $w0;}
for($ms=$wa; $ms<=$wb;$ms++){ if($ms<=9){$ms1='0'.$ms;}else{$ms1=$ms;} 
$tgl = 'tgl'.$ms;
$lyn = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$lsum." and status='Target' and id_detail='PPMT' and ".$sket." THEN $tgl ELSE 0 END) AS pmtgt,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$lsum." and status='Aktual' and id_detail='PPMT' and ".$sket." THEN $tgl ELSE 0 END) AS pmact					
                                     FROM db_trs_harian ");	
while ($y3 = mysqli_fetch_array($lyn)){ $pmtgt = $y3['pmtgt'];  $pmact = $y3['pmact']; } 
if($pmtgt==0 or $pmact==0){$pmper=0;}else{$pmper=($pmact/$pmtgt)*100;}
?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;
background:<?php echo bg_grwn($pmper) ?>;color:<?php echo fn_font($pmper) ?>"><?php if($pmper==0){echo '';}else{echo str_replace($tt,$km,$pmper);} ?></td> 
<?php } ?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;
background:<?php echo bg_grwn($d['pmpersd']) ?>;color:<?php echo fn_font($d['pmpersd']) ?>"><?php if($d['pmpersd']==0){echo '';}else{echo str_replace($tt,$km,$d['pmpersd']);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;
background:<?php echo bg_grwn($d['pmpersb']) ?>;color:<?php echo fn_font($d['pmpersb']) ?>"><?php if($d['pmpersb']==0){echo '';}else{echo str_replace($tt,$km,$d['pmpersb']);} ?></td> 
 	  </tr>
<?php } 	?>
 </tr>
 </tbody>
</table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>