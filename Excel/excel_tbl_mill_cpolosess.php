<?php include '../data/conn.php'; include '../data/comp_ip.php'; 
$time_sekarang = time();
include '../data/fungsi.php';
if(isset($_GET['ep'])==''){$ep = '';}else{$ep = $_GET['ep'];}
if($ep == 1){$tt = '.'; $km = ','; }elseif($ep == 2){ $tt = '.'; $km = '.'; }	
if(isset($_GET['pu'])==''){$pu = 'BGA';}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='MILL')  ");	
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
if($bln1==10){$bln_text = 'OKTOBER';}elseif($bln1==11){$bln_text = 'NOVEMBER';}elseif($bln1==12){$bln_text = 'DESEMBER';}else{$bln_text = bulan_angka($bln1);}	
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Mill CPO Losess.xls");
?>
<h1>MILL CPO LOSESS</h1>             
Periode : <?php echo $bln_text.' '.$thn1; ?>

<table cellpadding="0" cellspacing="0" border="1" class="display" id="example" style="background:#ccff99">
<thead class="bg-primary">
<tr class="text-white" style="background:#ccff99">
<th style="vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
<th style="vertical-align:middle;text-align:center" rowspan="2" colspan="3">PRODUKSI CPO<br>(TON)</th>
<th style="vertical-align:middle;text-align:center" colspan="18">Oil Losess (%)</th>
<tr class="text-white" style="background:#ccff99">
<th style="vertical-align:middle;text-align:center" colspan="3">Empty Bunch<br>(Std : 0,34)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Fruit Losess<br>(Std : 0,05)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Press Cake Fibre<br>(Std : 0,46)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Nut<br>(Std : 0,05)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Final Effluent<br>(Std : 0,40)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Total<br>(Std : 1,30)</th>
<tr class="text-white" style="background:#ccff99">
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">SdBi</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">SdBi</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">SdBi</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">SdBi</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">SdBi</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">SdBi</th>
</tr>
</thead>
<tbody>
<?php $no=0;					
if($pu=='BGA'){	$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='MILL' order by reg,rank ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
	$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='MILL') and ket_mill='' order by data_order,kelompok  ");	}elseif(substr($pu,0,3)=='REG'){
	$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu' and ket_mill='') or (rank='MILL' and reg='$pu') order by data_order,kelompok  ");	
}elseif(substr($pu,0,4)=='Area'){$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' and em='MILL') ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
	$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $no++;
$msum = msum($region);
$ar = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='CPOK' THEN $ptg1 ELSE 0 END) AS cpohi, 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='CPOK' THEN $tsdhi ELSE 0 END) AS cposd FROM db_mill ");
while ($br = mysqli_fetch_array($ar)){ $tcpohi = $br['cpohi']; $tcposd = $br['cposd']; }									
$ab = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='CPOK' THEN $sbl ELSE 0 END) AS cposl FROM db_mill_bln ");
while ($bc = mysqli_fetch_array($ab)){ $tcposl = $bc['cposl']; }
$tcposb = $tcposd+$tcposl;

$cposumhi = $cposumsd = $cposumsl = $cposumsb = $hsl = 0;
$tHI1 = $tSD1 = $tSB1 = $tHI2 = $tSD2 = $tSB2 = $tHI3 = $tSD3 = $tSB3 = 0;
$tHI4 = $tSD4 = $tSB4 = $tHI5 = $tSD5 = $tSB5 = $tHI6 = $tSD6 = $tSB6 = 0;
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
while ($atot = mysqli_fetch_array($stot)){ $mill = $atot['nama_region'];
$ary1 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPOK' THEN $ptg1 ELSE 0 END) AS cpohi, 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPOK' THEN $tsdhi ELSE 0 END) AS cposd FROM db_mill ");
while ($bry1 = mysqli_fetch_array($ary1)){ $cpohi = $bry1['cpohi']; $cposd = $bry1['cposd']; }									
$ary2 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and mill='$mill' and ket='Aktual' and id_detail='CPOK' THEN $sbl ELSE 0 END) AS cposl FROM db_mill_bln ");
while ($bry2 = mysqli_fetch_array($ary2)){ $cposl = $bry2['cposl']; }																			

$ary3 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CIEB' THEN $ptg1 ELSE 0 END) AS HI1, 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CDEB' THEN $ptg1 ELSE 0 END) AS SD1, 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CBEB' THEN $ptg1 ELSE 0 END) AS SB1,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CILF' THEN $ptg1 ELSE 0 END) AS HI2,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CDLF' THEN $ptg1 ELSE 0 END) AS SD2,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CBLF' THEN $ptg1 ELSE 0 END) AS SB2,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CIPC' THEN $ptg1 ELSE 0 END) AS HI3,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CDPC' THEN $ptg1 ELSE 0 END) AS SD3,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CBPC' THEN $ptg1 ELSE 0 END) AS SB3,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CINT' THEN $ptg1 ELSE 0 END) AS HI4,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CDNT' THEN $ptg1 ELSE 0 END) AS SD4,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CBNT' THEN $ptg1 ELSE 0 END) AS SB4,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CIFE' THEN $ptg1 ELSE 0 END) AS HI5,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CDFE' THEN $ptg1 ELSE 0 END) AS SD5,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CBFE' THEN $ptg1 ELSE 0 END) AS SB5,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CITT' THEN $ptg1 ELSE 0 END) AS HI6,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CDTT' THEN $ptg1 ELSE 0 END) AS SD6,	
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CBTT' THEN $ptg1 ELSE 0 END) AS SB6 FROM db_mill ");
while ($bry3 = mysqli_fetch_array($ary3)){ 
	$oHI1 = $bry3['HI1']; $oHI2 = $bry3['HI2']; $oHI3 = $bry3['HI3']; $oHI4 = $bry3['HI4']; $oHI5 = $bry3['HI5']; $oHI6 = $bry3['HI6']; 
	$oSD1 = $bry3['SD1']; $oSD2 = $bry3['SD2']; $oSD3 = $bry3['SD3']; $oSD4 = $bry3['SD4']; $oSD5 = $bry3['SD5']; $oSD6 = $bry3['SD6']; 
	$oSB1 = $bry3['SB1']; $oSB2 = $bry3['SB2']; $oSB3 = $bry3['SB3']; $oSB4 = $bry3['SB4']; $oSB5 = $bry3['SB5']; $oSB6 = $bry3['SB6']; }
$cposumhi += $cpohi;
$cposumsd += $cposd;
$cposumsl += $cposl;
$cposumsb = $cposumsd+$cposumsl;

$tHI1 += ($cposd+$cposl)*$oHI1;
$HI1 = $tHI1/$cposumsb;
	$tSD1 += ($cposd+$cposl)*$oSD1;
	$SD1 = $tSD1/$cposumsb; 
		$tSB1 += ($cposd+$cposl)*$oSB1;
		$SB1 = $tSB1/$cposumsb; 
$tHI2 += ($cposd+$cposl)*$oHI2;
$HI2 = $tHI2/$cposumsb;
	$tSD2 += ($cposd+$cposl)*$oSD2;
	$SD2 = $tSD2/$cposumsb; 
		$tSB2 += ($cposd+$cposl)*$oSB2;
		$SB2 = $tSB2/$cposumsb; 		
$tHI3 += ($cposd+$cposl)*$oHI3;
$HI3 = $tHI3/$cposumsb;
	$tSD3 += ($cposd+$cposl)*$oSD3;
	$SD3 = $tSD3/$cposumsb; 
		$tSB3 += ($cposd+$cposl)*$oSB3;
		$SB3 = $tSB3/$cposumsb; 
$tHI4 += ($cposd+$cposl)*$oHI4;
$HI4 = $tHI4/$cposumsb;
	$tSD4 += ($cposd+$cposl)*$oSD4;
	$SD4 = $tSD4/$cposumsb; 
		$tSB4 += ($cposd+$cposl)*$oSB4;
		$SB4 = $tSB4/$cposumsb; 
$tHI5 += ($cposd+$cposl)*$oHI5;
$HI5 = $tHI5/$cposumsb;
	$tSD5 += ($cposd+$cposl)*$oSD5;
	$SD5 = $tSD5/$cposumsb; 
		$tSB5 += ($cposd+$cposl)*$oSB5;
		$SB5 = $tSB5/$cposumsb; 		
$tHI6 += ($cposd+$cposl)*$oHI6;
$HI6 = $tHI6/$cposumsb;
	$tSD6 += ($cposd+$cposl)*$oSD6;
	$SD6 = $tSD6/$cposumsb; 
		$tSB6 += ($cposd+$cposl)*$oSB6;
		$SB6 = $tSB6/$cposumsb; 		
} 
	

if($HI1>0.34){$fph1 = '#FFF'; $wph1 = '#F00';}elseif($HI1>0 and $HI1<=0.34 ){$fph1 = '#000'; $wph1 = '#0F0';}else{$fph1 = '#FFF'; $wph1 = '';}
if($HI2>0.05){$fph2 = '#FFF'; $wph2 = '#F00';}elseif($HI2>0 and $HI2<=0.05 ){$fph2 = '#000'; $wph2 = '#0F0';}else{$fph2 = '#FFF'; $wph2 = '';}
if($HI3>0.46){$fph3 = '#FFF'; $wph3 = '#F00';}elseif($HI3>0 and $HI3<=0.46 ){$fph3 = '#000'; $wph3 = '#0F0';}else{$fph3 = '#FFF'; $wph3 = '';}
if($HI4>0.05){$fph4 = '#FFF'; $wph4 = '#F00';}elseif($HI4>0 and $HI4<=0.05 ){$fph4 = '#000'; $wph4 = '#0F0';}else{$fph4 = '#FFF'; $wph4 = '';}
if($HI5>0.40){$fph5 = '#FFF'; $wph5 = '#F00';}elseif($HI5>0 and $HI5<=0.40 ){$fph5 = '#000'; $wph5 = '#0F0';}else{$fph5 = '#FFF'; $wph5 = '';}
if($HI6>1.30){$fph6 = '#FFF'; $wph6 = '#F00';}elseif($HI6>0 and $HI6<=1.30 ){$fph6 = '#000'; $wph6 = '#0F0';}else{$fph6 = '#FFF'; $wph6 = '';}

if($SD1>0.34){$fps1 = '#FFF'; $wps1 = '#F00';}elseif($SD1>0 and $SD1<=0.34 ){$fps1 = '#000'; $wps1 = '#0F0';}else{$fps1 = '#FFF'; $wps1 = '';}
if($SD2>0.05){$fps2 = '#FFF'; $wps2 = '#F00';}elseif($SD2>0 and $SD2<=0.05 ){$fps2 = '#000'; $wps2 = '#0F0';}else{$fps2 = '#FFF'; $wps2 = '';}
if($SD3>0.46){$fps3 = '#FFF'; $wps3 = '#F00';}elseif($SD3>0 and $SD3<=0.46 ){$fps3 = '#000'; $wps3 = '#0F0';}else{$fps3 = '#FFF'; $wps3 = '';}
if($SD4>0.05){$fps4 = '#FFF'; $wps4 = '#F00';}elseif($SD4>0 and $SD4<=0.05 ){$fps4 = '#000'; $wps4 = '#0F0';}else{$fps4 = '#FFF'; $wps4 = '';}
if($SD5>0.40){$fps5 = '#FFF'; $wps5 = '#F00';}elseif($SD5>0 and $SD5<=0.40 ){$fps5 = '#000'; $wps5 = '#0F0';}else{$fps5 = '#FFF'; $wps5 = '';}
if($SD6>1.30){$fps6 = '#FFF'; $wps6 = '#F00';}elseif($SD6>0 and $SD6<=1.30 ){$fps6 = '#000'; $wps6 = '#0F0';}else{$fps6 = '#FFF'; $wps6 = '';}

if($SB1>0.34){$fpb1 = '#FFF'; $wpb1 = '#F00';}elseif($SB1>0 and $SB1<=0.34 ){$fpb1 = '#000'; $wpb1 = '#0F0';}else{$fpb1 = '#FFF'; $wpb1 = '';}
if($SB2>0.05){$fpb2 = '#FFF'; $wpb2 = '#F00';}elseif($SB2>0 and $SB2<=0.05 ){$fpb2 = '#000'; $wpb2 = '#0F0';}else{$fpb2 = '#FFF'; $wpb2 = '';}
if($SB3>0.46){$fpb3 = '#FFF'; $wpb3 = '#F00';}elseif($SB3>0 and $SB3<=0.46 ){$fpb3 = '#000'; $wpb3 = '#0F0';}else{$fpb3 = '#FFF'; $wpb3 = '';}
if($SB4>0.05){$fpb4 = '#FFF'; $wpb4 = '#F00';}elseif($SB4>0 and $SB4<=0.05 ){$fpb4 = '#000'; $wpb4 = '#0F0';}else{$fpb4 = '#FFF'; $wpb4 = '';}
if($SB5>0.40){$fpb5 = '#FFF'; $wpb5 = '#F00';}elseif($SB5>0 and $SB5<=0.40 ){$fpb5 = '#000'; $wpb5 = '#0F0';}else{$fpb5 = '#FFF'; $wpb5 = '';}
if($SB6>1.30){$fpb6 = '#FFF'; $wpb6 = '#F00';}elseif($SB6>0 and $SB6<=1.30 ){$fpb6 = '#000'; $wpb6 = '#0F0';}else{$fpb6 = '#FFF'; $wpb6 = '';}

if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>">
<td style="font-size:14px;vertical-align:middle;text-align:center;width:100;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 

<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo str_replace($tt,$km,$tcpohi) ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo str_replace($tt,$km,$tcposd) ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo str_replace($tt,$km,$tcposb) ?></td>

<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wph1 ?>;color:<?php echo $fph1 ?>">
<?php echo str_replace($tt,$km,$HI1) ?></td> 
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wps1 ?>;color:<?php echo $fps1 ?>">
<?php echo str_replace($tt,$km,$SD1) ?></td> 
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpb1 ?>;color:<?php echo $fpb1 ?>">
<?php echo str_replace($tt,$km,$SB1) ?></td>
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wph2 ?>;color:<?php echo $fph2 ?>">
<?php echo str_replace($tt,$km,$HI2) ?></td> 
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wps2 ?>;color:<?php echo $fps2 ?>">
<?php echo str_replace($tt,$km,$SD2) ?></td> 
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpb2 ?>;color:<?php echo $fpb2 ?>">
<?php echo str_replace($tt,$km,$SB2) ?></td>
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wph3 ?>;color:<?php echo $fph3 ?>">
<?php echo str_replace($tt,$km,$HI3) ?></td> 
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wps3 ?>;color:<?php echo $fps3 ?>">
<?php echo str_replace($tt,$km,$SD3) ?></td> 
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpb3 ?>;color:<?php echo $fpb3 ?>">
<?php echo str_replace($tt,$km,$SB3) ?></td>
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wph4 ?>;color:<?php echo $fph4 ?>">
<?php echo str_replace($tt,$km,$HI4) ?></td> 
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wps4 ?>;color:<?php echo $fps4 ?>">
<?php echo str_replace($tt,$km,$SD4) ?></td> 
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpb4 ?>;color:<?php echo $fpb4 ?>">
<?php echo str_replace($tt,$km,$SB4) ?></td>
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wph5 ?>;color:<?php echo $fph5 ?>">
<?php echo str_replace($tt,$km,$HI5) ?></td> 
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wps5 ?>;color:<?php echo $fps5 ?>">
<?php echo str_replace($tt,$km,$SD5) ?></td> 
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpb5 ?>;color:<?php echo $fpb5 ?>">
<?php echo str_replace($tt,$km,$SB5) ?></td>
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wph6 ?>;color:<?php echo $fph6 ?>">
<?php echo str_replace($tt,$km,$HI6) ?></td> 
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wps6 ?>;color:<?php echo $fps6 ?>">
<?php echo str_replace($tt,$km,$SD6) ?></td> 
<td class="spr" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpb6 ?>;color:<?php echo $fpb6 ?>">
<?php echo str_replace($tt,$km,$SB6) ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>