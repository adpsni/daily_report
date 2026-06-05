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
$sbl = sdbl($bln1);
if($bln1==10){$bln_text = 'OKTOBER';}elseif($bln1==11){$bln_text = 'NOVEMBER';}elseif($bln1==12){$bln_text = 'DESEMBER';}else{$bln_text = bulan_angka($bln1);}	
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Mill Stock.xls");
?>
<h1>MILL STOCK</h1>             
Periode : <?php echo $bln_text.' '.$thn1; ?>

<table cellpadding="0" cellspacing="0" border="1" class="display" id="example" style="background:#ccff99">
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
<th style="vertical-align:middle;text-align:center" colspan="6">Pengiriman CPO (Ton)</th>
<th style="vertical-align:middle;text-align:center" colspan="13">Stock CPO per Storage</th>
<th style="vertical-align:middle;text-align:center" colspan="4" rowspan="2">Stock PK</th>
<tr class="text-white bg-primary" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" colspan="3">CPO</th>
<th style="vertical-align:middle;text-align:center" colspan="3">KERNEL</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Stock CPO (Hi)</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Storage 1</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Storage 2</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Storage 3</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Storage 4</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Storage 5</th>
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">SdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">SdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">Total</th>
<th style="vertical-align:middle;text-align:center">In<br>Spec</th>
<th style="vertical-align:middle;text-align:center">Out<br>Spec</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Ton</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Ton</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Ton</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Ton</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Ton</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Moist</th>
<th style="vertical-align:middle;text-align:center">Dirt</th>
<th style="vertical-align:middle;text-align:center">Ton</th>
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
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $em = $tp['em']; $no++;
$msum = msum($region);
$ar = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='SINT' THEN $ptg1 ELSE 0 END) AS inshi,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='SOTT' THEN $ptg1 ELSE 0 END) AS outhi,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='MKSK' THEN $ptg1 ELSE 0 END) AS cpohi,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='IKSK' THEN $ptg1 ELSE 0 END) AS kerhi, 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='MKSK' THEN $tsdhi ELSE 0 END) AS cposd,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='IKSK' THEN $tsdhi ELSE 0 END) AS kersd FROM db_mill ");
while ($br = mysqli_fetch_array($ar)){ $tcpohi = $br['cpohi']; $tcposd = $br['cposd']; $tkerhi = $br['kerhi']; $tkersd = $br['kersd'];
										   $CPTO = $br['outhi']; $CPTI = $br['inshi']; }									
$ab = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='MKSK' THEN $sbl ELSE 0 END) AS cposl,
SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='IKSK' THEN $sbl ELSE 0 END) AS kersl FROM db_mill_bln ");
while ($bc = mysqli_fetch_array($ab)){ $tcposl = $bc['cposl']; $tkersl = $bc['kersl']; }	
$tcposb = $tcposd+$tcposl; $tkersb = $tkersd+$tkersl;

$cposumhi = $cposumsd = $cposumsl = $cposumsb = 0;
$kersumhi = $kersumsd = $kersumsl = $kersumsb = 0;
$tCPT1 = $tCPT2 = $tCPT3 = $tCPT4 = $tCPT5 = $tCPF1 = $tCPF2 = $tCPF3 = $tCPF4 = $tCPF5 = 0;
$tKSTT = $tKSTF = $tKSTM = $tKSTD = 0;
//$CPT1I = $CPT2I = $CPT3I = $CPT4I = $CPT5I = $CPT1O = $CPT2O = $CPT3O = $CPT4O = $CPT5O = 0;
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
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='MKSK' THEN $ptg1 ELSE 0 END) AS cpohi,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='IKSK' THEN $ptg1 ELSE 0 END) AS kerhi, 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='MKSK' THEN $tsdhi ELSE 0 END) AS cposd,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='IKSK' THEN $tsdhi ELSE 0 END) AS kersd FROM db_mill ");
while ($bry1 = mysqli_fetch_array($ary1)){ $cpohi = $bry1['cpohi']; $cposd = $bry1['cposd']; $kerhi = $bry1['kerhi']; $kersd = $bry1['kersd']; }									
$ary2 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and mill='$mill' and ket='Aktual' and id_detail='MKSK' THEN $sbl ELSE 0 END) AS cposl,
SUM(CASE WHEN tahun='$thn1' and mill='$mill' and ket='Aktual' and id_detail='IKSK' THEN $sbl ELSE 0 END) AS kersl FROM db_mill_bln ");
while ($bry2 = mysqli_fetch_array($ary2)){ $cposl = $bry2['cposl']; $kersl = $bry2['kersl']; }																			

$ary3 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPT1' THEN $ptg1 ELSE 0 END) AS CPT1, 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPF1' THEN $ptg1 ELSE 0 END) AS CPF1, 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPT2' THEN $ptg1 ELSE 0 END) AS CPT2,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPF2' THEN $ptg1 ELSE 0 END) AS CPF2,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPT3' THEN $ptg1 ELSE 0 END) AS CPT3,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPF3' THEN $ptg1 ELSE 0 END) AS CPF3,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPT4' THEN $ptg1 ELSE 0 END) AS CPT4,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPF4' THEN $ptg1 ELSE 0 END) AS CPF4,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPT5' THEN $ptg1 ELSE 0 END) AS CPT5,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPF5' THEN $ptg1 ELSE 0 END) AS CPF5, 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='KSTT' THEN $ptg1 ELSE 0 END) AS KSTT, 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='KSTF' THEN $ptg1 ELSE 0 END) AS KSTF,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='KSTM' THEN $ptg1 ELSE 0 END) AS KSTM,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='KSTD' THEN $ptg1 ELSE 0 END) AS KSTD
FROM db_mill ");
while ($bry3 = mysqli_fetch_array($ary3)){ 
	$oCPT1 = $bry3['CPT1']; $oCPT2 = $bry3['CPT2']; $oCPT3 = $bry3['CPT3']; $oCPT4 = $bry3['CPT4']; $oCPT5 = $bry3['CPT5'];
	$oCPF1 = $bry3['CPF1']; $oCPF2 = $bry3['CPF2']; $oCPF3 = $bry3['CPF3']; $oCPF4 = $bry3['CPF4']; $oCPF5 = $bry3['CPF5']; 
	$oKSTT = $bry3['KSTT']; $oKSTF = $bry3['KSTF']; $oKSTM = $bry3['KSTM']; $oKSTD = $bry3['KSTD']; }

$cposumhi += $cpohi;
$cposumsd += $cposd;
$cposumsl += $cposl;
$cposumsb = $cposumsd+$cposumsl;
	$kersumhi += $kerhi;
	$kersumsd += $kersd;
	$kersumsl += $kersl;
	$kersumsb = $kersumsd+$kersumsl;

$tCPT1 += $oCPT1;
$CPT1 = $tCPT1;
$tCPF1 += $oCPT1*$oCPF1;
if($tCPF1==0 or $tCPT1==0){$CPF1='';}else{$CPF1 = $tCPF1/$tCPT1;}
	$tCPT2 += $oCPT2;
	$CPT2 = $tCPT2;
	$tCPF2 += $oCPT2*$oCPF2;
	if($tCPF2==0 or $tCPT2==0){$CPF2='';}else{$CPF2 = $tCPF2/$tCPT2;}
$tCPT3 += $oCPT3;
$CPT3 = $tCPT3;
$tCPF3 += $oCPT3*$oCPF3;
if($tCPF3==0 or $tCPT3==0){$CPF3='';}else{$CPF3 = $tCPF3/$tCPT3;}
	$tCPT4 += $oCPT4;
	$CPT4 = $tCPT4;
	$tCPF4 += $oCPT4*$oCPF4;
	if($tCPF4==0 or $tCPT4==0){$CPF4='';}else{$CPF4 = $tCPF4/$tCPT4;}
$tCPT5 += $oCPT5;
$CPT5 = $tCPT5;
$tCPF5 += $oCPT5*$oCPF5;
if($tCPF5==0 or $tCPT5==0){$CPF5='';}else{$CPF5 = $tCPF5/$tCPT5;}	

$tKSTT += $oKSTT;
$KSTT = $tKSTT;

$tKSTF += $oKSTT*$oKSTF;
if($tKSTF==0 or $tKSTT==0){$KSTF='';}else{$KSTF = $tKSTF/$tKSTT;}
$tKSTM += $oKSTT*$oKSTM;
if($tKSTM==0 or $tKSTT==0){$KSTM='';}else{$KSTM = $tKSTM/$tKSTT;}
$tKSTD += $oKSTT*$oKSTD;
if($tKSTD==0 or $tKSTT==0){$KSTD='';}else{$KSTD = $tKSTD/$tKSTT;}	} 


	
if($CPF1>4.7){$fp1 = '#FFF'; $wp1 = '#F00';}//merah
elseif($CPF1>3.5 and $CPF1<=4.7 ){$fp1 = '#000'; $wp1 = '#FF0';}//kuning
elseif($CPF1>0 and $CPF1<=3.5 ){$fp1 = '#000'; $wp1 = '#0F0';}//biru
else{$fp1 = '#FFF'; $wp1 = '';}
if($CPF2>4.7){$fp2 = '#FFF'; $wp2 = '#F00';}//merah
elseif($CPF2>3.5 and $CPF2<=4.7 ){$fp2 = '#000'; $wp2 = '#FF0';}//kuning
elseif($CPF2>0 and $CPF2<=3.5 ){$fp2 = '#000'; $wp2 = '#0F0';}//biru
else{$fp2 = '#FFF'; $wp2 = '';}
if($CPF3>4.7){$fp3 = '#FFF'; $wp3 = '#F00';}//merah
elseif($CPF3>3.5 and $CPF3<=4.7 ){$fp3 = '#000'; $wp3 = '#FF0';}//kuning
elseif($CPF3>0 and $CPF3<=3.5 ){$fp3 = '#000'; $wp3 = '#0F0';}//biru
else{$fp3 = '#FFF'; $wp3 = '';}
if($CPF4>4.7){$fp4 = '#FFF'; $wp4 = '#F00';}//merah
elseif($CPF4>3.5 and $CPF4<=4.7 ){$fp4 = '#000'; $wp4 = '#FF0';}//kuning
elseif($CPF4>0 and $CPF4<=3.5 ){$fp4 = '#000'; $wp4 = '#0F0';}//biru
else{$fp4 = '#FFF'; $wp4 = '';}
if($CPF5>4.7){$fp5 = '#FFF'; $wp5 = '#F00';}//merah
elseif($CPF5>3.5 and $CPF5<=4.7 ){$fp5 = '#000'; $wp5 = '#FF0';}//kuning
elseif($CPF5>0 and $CPF5<=3.5 ){$fp5 = '#000'; $wp5 = '#0F0';}//biru
else{$fp5 = '#FFF'; $wp5 = '';}

if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($tcpohi==0){echo '';}else{echo str_replace($tt,$km,$tcpohi);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($tcposd==0){echo '';}else{echo str_replace($tt,$km,$tcposd);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($tcposb==0){echo '';}else{echo str_replace($tt,$km,$tcposb);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($tkerhi==0){echo '';}else{echo str_replace($tt,$km,$tkerhi);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($tkersd==0){echo '';}else{echo str_replace($tt,$km,$tkersd);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($tkersb==0){echo '';}else{echo str_replace($tt,$km,$tkersb);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if(($CPTI+$CPTO)==0){echo '';}else{echo str_replace($tt,$km,($CPTI+$CPTO));} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($CPTI==0){echo '';}else{echo str_replace($tt,$km,$CPTI);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($CPTO==0){echo '';}else{echo str_replace($tt,$km,$CPTO);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp1 ?>;color:<?php echo $fp1 ?>">
<?php if($CPF1==0){echo '';}else{echo str_replace($tt,$km,$CPF1);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($CPT1==0){echo '';}else{echo str_replace($tt,$km,$CPT1);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp2 ?>;color:<?php echo $fp2 ?>">
<?php if($CPF2==0){echo '';}else{echo str_replace($tt,$km,$CPF2);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($CPT2==0){echo '';}else{echo str_replace($tt,$km,$CPT2);} ?></td> 
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp3 ?>;color:<?php echo $fp3 ?>">
<?php if($CPF3==0){echo '';}else{echo str_replace($tt,$km,$CPF3);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($CPT3==0){echo '';}else{echo str_replace($tt,$km,$CPT3);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp4 ?>;color:<?php echo $fp4 ?>">
<?php if($CPF4==0){echo '';}else{echo str_replace($tt,$km,$CPF4);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($CPT4==0){echo '';}else{echo str_replace($tt,$km,$CPT4);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp5 ?>;color:<?php echo $fp5 ?>">
<?php if($CPF5==0){echo '';}else{echo str_replace($tt,$km,$CPF5);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($CPT5==0){echo '';}else{echo str_replace($tt,$km,$CPT5);}	 ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($KSTF==0){echo '';}else{echo str_replace($tt,$km,$KSTF);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($KSTM==0){echo '';}else{echo str_replace($tt,$km,$KSTM);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($KSTD==0){echo '';}else{echo str_replace($tt,$km,$KSTD);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($KSTT==0){echo '';}else{echo str_replace($tt,$km,$KSTT);} ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>