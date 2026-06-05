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
$bl = 'b'.$bln2;
$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);
if($bln1==10){$bln_text = 'OKTOBER';}elseif($bln1==11){$bln_text = 'NOVEMBER';}elseif($bln1==12){$bln_text = 'DESEMBER';}else{$bln_text = bulan_angka($bln1);}	 
if($w0<=10){$wa = 1; $wb = 10;}else{$wa = 1; $wb = $w0;}
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Mill OER.xls");
?>
<h1>MILL OER</h1>             
Periode : <?php echo $bln_text.' '.$thn1; ?>

<table cellpadding="0" cellspacing="0" border="1" class="display" id="example" style="background:#ccff99">
<thead class="bg-primary">
<tr class="text-white" style=";background:#ccff99">
<th style="vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
<th style="vertical-align:middle;text-align:center" colspan="3">AKTUAL</th>
<th style="vertical-align:middle;text-align:center" colspan="2">BUDGET</th>
<th style="vertical-align:middle;text-align:center" colspan="<?php echo $wb+7 ?>">TAHUN <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="3">GROWTH (%)</th>
<th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
<tr style=";background:#ccff99">
<th style="vertical-align:middle;text-align:center" colspan="3"><?php echo $thn2 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="2"><?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="<?php echo $wb+4 ?>">AKTUAL BULAN INI PER TANGGAL</th>
<th style="vertical-align:middle;text-align:center" colspan="3">TOTAL</th>
<th style="vertical-align:middle;text-align:center" colspan="2"><?php echo $thn2 ?></th>
<th style="vertical-align:middle;text-align:center"><?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="2">vs BGT</th>
<tr style=";background:#ccff99">
<th style="vertical-align:middle;text-align:center">sdBL</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<?php
//if($w0<=5){$wa = 1; $wb = 5;}else{$wa = $w0-4; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){
echo '<th style="vertical-align:middle;text-align:center"><strong>'.$ms.'</strong></th>'; } ?>

<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">HL</th>
<th style="vertical-align:middle;text-align:center">Var</th>
<th style="vertical-align:middle;text-align:center">Hi-HL</th>
<th style="vertical-align:middle;text-align:center">BL</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">Bi-BL</th>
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
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $no++;
$mill = msum($region);
$vcp0 = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn1' and ".$mill." and ket='Aktual' and id_detail='CPOK' THEN $bl ELSE 0 END) AS cpobl,
									SUM(CASE WHEN tahun='$thn1' and ".$mill." and ket='Aktual' and id_detail='TOLH' THEN $bl ELSE 0 END) AS tbobl,
									SUM(CASE WHEN tahun='$thn2' and ".$mill." and ket='Aktual' and id_detail='CPOK' THEN $sbl ELSE 0 END) AS cpotlsdbl,
									SUM(CASE WHEN tahun='$thn2' and ".$mill." and ket='Aktual' and id_detail='TOLH' THEN $sbl ELSE 0 END) AS tbotlsdbl,
									SUM(CASE WHEN tahun='$thn1' and ".$mill." and ket='Aktual' and id_detail='CPOK' THEN $sbl ELSE 0 END) AS cpotisdbl,
									SUM(CASE WHEN tahun='$thn1' and ".$mill." and ket='Aktual' and id_detail='TOLH' THEN $sbl ELSE 0 END) AS tbotisdbl,
									SUM(CASE WHEN tahun='$thn1' and ".$mill." and ket='Budget' and id_detail='CPOK' THEN total ELSE 0 END) AS bcpo,
									SUM(CASE WHEN tahun='$thn1' and ".$mill." and ket='Budget' and id_detail='TOLH' THEN total ELSE 0 END) AS btbo
									from db_mill_bln ");
while ($hp = mysqli_fetch_array($vcp0)){$cpobl = $hp['cpobl']; $tbobl = $hp['tbobl'];
										  $cpotlsdbl = $hp['cpotlsdbl']; $tbotlsdbl = $hp['tbotlsdbl'];
										  $cpotisdbl = $hp['cpotisdbl']; $tbotisdbl = $hp['tbotisdbl'];
										  $bcpo = $hp['bcpo']; $btbo = $hp['btbo']; }
if($cpobl == 0 or $tbobl == 0){ $oerbl = 0; }else{ $oerbl = ($cpobl/$tbobl)*100; }
if($bcpo == 0 or $btbo == 0){ $bgtoer = 0; }else{ $bgtoer = ($bcpo/$btbo)*100; }

$vcp1 = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$mill." and ket='Aktual' and id_detail='CPOK' THEN $ptg1 ELSE 0 END) AS cpohi,
									SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$mill." and ket='Aktual' and id_detail='TOLH' THEN $ptg1 ELSE 0 END) AS tbohi,
									SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$mill." and ket='Aktual' and id_detail='CPOK' THEN $ptg2 ELSE 0 END) AS cpohl,
									SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$mill." and ket='Aktual' and id_detail='TOLH' THEN $ptg2 ELSE 0 END) AS tbohl,
									SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$mill." and ket='Aktual' and id_detail='CPOK' THEN $tsdhi ELSE 0 END) AS cpotisdhi,
									SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$mill." and ket='Aktual' and id_detail='TOLH' THEN $tsdhi ELSE 0 END) AS tbotisdhi,
									SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and ".$mill." and ket='Aktual' and id_detail='CPOK' THEN $tsdhi ELSE 0 END) AS cpotlsdhi,
									SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and ".$mill." and ket='Aktual' and id_detail='TOLH' THEN $tsdhi ELSE 0 END) AS tbotlsdhi
									from db_mill ");
						
while ($hc = mysqli_fetch_array($vcp1)){$cphi = $hc['cpohi']; $cphl = $hc['cpohl']; $tohi = $hc['tbohi']; $tohl = $hc['tbohl'];
										  $cptlsdhi = $hc['cpotlsdhi']; $totlsdhi = $hc['tbotlsdhi']; $cptisdhi = $hc['cpotisdhi'];
										  $totisdhi = $hc['tbotisdhi']; }
if($cphi == 0 or $tohi == 0){ $hi = 0; }else{ $hi = ($cphi/$tohi)*100; }
if($cphl == 0 or $tohl == 0){ $hl = 0; }else{ $hl = ($cphl/$tohl)*100; }

if($cptlsdhi == 0 or $totlsdhi == 0){ $atlsdhi = 0; }else{ $atlsdhi = ($cptlsdhi/$totlsdhi)*100; }
if($cptisdhi == 0 or $totisdhi == 0){ $atisdhi = 0; }else{ $atisdhi = ($cptisdhi/$totisdhi)*100; }

if($cpotlsdbl == 0 or $tbotlsdbl == 0){ $atlsdbl = 0; }else{ $atlsdbl = ($cpotlsdbl/$tbotlsdbl)*100; }
if($cpotisdbl == 0 or $tbotisdbl == 0){ $atisdbl = 0; }else{ $atisdbl = ($cpotisdbl/$tbotisdbl)*100; }
if(($cpotlsdbl+$cptlsdhi)==0 or ($tbotlsdbl+$totlsdhi)==0){$atlsdbi =0;}else{$atlsdbi = (($cpotlsdbl+$cptlsdhi)/($tbotlsdbl+$totlsdhi))*100;}
if(($cpotisdbl+$cptisdhi)==0 or ($tbotisdbl+$totisdhi)==0){$atisdbi =0;}else{$atisdbi = (($cpotisdbl+$cptisdhi)/($tbotisdbl+$totisdhi))*100;}

if($hi==0 or $hl==0){$kurang=''; }else{ $kurang = ($hi-$hl); }
if($atlsdhi==0 or $atisdhi==0){$persdhi=''; }else{ $persdhi = ($atisdhi/$atlsdhi)*100; }
if($atlsdbi==0 or $atisdbi==0){$persdbi=''; }else{ $persdbi = ($atisdbi/$atlsdbi)*100; }
if($atisdhi==0 or $oerbl==0){$bibl=''; }else{ $bibl = ($atisdhi/$oerbl)*100; }	
if($bgtoer==0 or $atisdhi==0){$persdhib=''; }else{ $persdhib = ($atisdhi/$bgtoer)*100; }
if($bgtoer==0 or $atisdbi==0){$persdbib=''; }else{ $persdbib = ($atisdbi/$bgtoer)*100; }

if($kurang<0 ){$fp0 = '#FFF'; $wp0 = '#F00';}elseif($kurang>0 ){
$fp0 = '#000'; $wp0 = '#0F0';}else{$fp0 = '#FFF'; $wp0 = '';}
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;width:100;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($atlsdbl==0){echo '';}else{echo str_replace($tt,$km,$atlsdbl);} ?></td> 
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($atlsdhi==0){echo '';}else{echo str_replace($tt,$km,$atlsdhi);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($atlsdbi==0){echo '';}else{echo str_replace($tt,$km,$atlsdbi);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($bgtoer==0){echo '';}else{echo str_replace($tt,$km,$bgtoer);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($bgtoer==0){echo '';}else{echo str_replace($tt,$km,$bgtoer);} ?></td>
<?php 
//if($w0<=5){$wa = 1; $wb = 5;}else{$wa = $w0-4; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $prd = 'tgl'.$ms;
$Crh1 = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$mill." and ket='Aktual' and id_detail='CPOK' THEN $prd ELSE 0 END) AS cpo,
									SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$mill." and ket='Aktual' and id_detail='TOLH' THEN $prd ELSE 0 END) AS tbo
						from db_mill ");
while ($cr1 = mysqli_fetch_array($Crh1)){$cpo = $cr1['cpo']; $tbo = $cr1['tbo']; }
if($cpo == 0 or $tbo == 0){ $oer = 0; }else{ $oer = ($cpo/$tbo)*100; }
?>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($oer==0){echo '';}else{echo str_replace($tt,$km,$oer);} ?></td>
<?php } ?>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($hi==0){echo '';}else{echo str_replace($tt,$km,$hi);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($hl==0){echo '';}else{echo str_replace($tt,$km,$hl);} ?></td>
<td style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php if($kurang>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($kurang>0){ echo '▲';}elseif($kurang<0){ echo '▼';}else{echo '';}	 ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;width:40;background-color:<?php echo $bb ?>
;background:<?php echo $wp0 ?>;color:<?php echo $fp0 ?>"><?php if($kurang==0){echo '';}else{echo round($kurang,2);} ?></td>

<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($oerbl==0){echo '';}else{echo str_replace($tt,$km,$oerbl);} ?></td> 
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($atisdhi==0){echo '';}else{echo str_replace($tt,$km,$atisdhi);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($atisdbi==0){echo '';}else{echo str_replace($tt,$km,$atisdbi);} ?></td>
	
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo bg_grwn($persdhi) ?>;color:<?php echo fn_font($persdhi) ?>"><?php if($persdhi==0){echo '';}else{echo str_replace($tt,$km,$persdhi);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo bg_grwn($persdbi) ?>;color:<?php echo fn_font($persdbi) ?>"><?php if($persdbi==0){echo '';}else{echo str_replace($tt,$km,$persdbi);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo bg_grwn($bibl) ?>;color:<?php echo fn_font($bibl) ?>"><?php if($bibl==0){echo '';}else{echo str_replace($tt,$km,$bibl);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo bg_grwn($persdhib) ?>;color:<?php echo fn_font($persdhib) ?>"><?php if($persdhib==0){echo '';}else{echo str_replace($tt,$km,$persdhib);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo bg_grwn($persdbib) ?>;color:<?php echo fn_font($persdbib) ?>"><?php if($persdbib==0){echo '';}else{echo str_replace($tt,$km,$persdbib);} ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>