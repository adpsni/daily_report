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
if($w0<=10){$wa = 1; $wb = 10;}else{$wa = 1; $wb = $w0;}
if($bln1==10){$bln_text = 'OKTOBER';}elseif($bln1==11){$bln_text = 'NOVEMBER';}elseif($bln1==12){$bln_text = 'DESEMBER';}else{$bln_text = bulan_angka($bln1);}	 
$bb = array('JAN','FEB','MAR','APR','MEI','JUN','JUL','AGT','SEP','OKT','NOV','DES');
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Produksi Eksternal.xls");
?>
<h1>DETAIL PRODUKSI EKSTERNAL</h1>             
Periode : <?php echo $bln_text.' '.$thn1; ?>
                                                                                                              
<table cellpadding="0" cellspacing="0" border="1" class="display" id="example">
<thead class="bg-primary">
<tr class="text-white" >
<th style="vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
<th style="vertical-align:middle;text-align:center" colspan="3">AKTUAL (Ton)</th>
<th style="vertical-align:middle;text-align:center" colspan="2">BUDGET (Ton)</th>
<th style="vertical-align:middle;text-align:center" colspan="<?php echo $wb+7 ?>">PRODUKSI <?php echo $thn1 ?> (Ton)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">GROWTH (%)</th>
<th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
<tr>
<th style="vertical-align:middle;text-align:center" colspan="3"><?php echo $thn2 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="2"><?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="<?php echo $w0+4 ?>">AKTUAL BULAN INI PERTANGGAL</th>
<th style="vertical-align:middle;text-align:center" colspan="3">TOTAL</th>
<th style="vertical-align:middle;text-align:center" colspan="2"><?php echo $thn2 ?></th>
<th style="vertical-align:middle;text-align:center"><?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="2">vs BGT</th>
<tr>
<th style="vertical-align:middle;text-align:center">sdBL</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<?php
//if($w0<=5){$wa = 1; $wb = 5;}else{$wa = $w0-4; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='';}else{$tm=''; $tm2='';}	
echo '<th style="vertical-align:middle;color:'.$tm.';background:'.$tm2.';text-align:center">Tgl<br><strong>'.$ms.'</strong></th>'; } ?>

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
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where (em='BGA' or em='REGION') and ket_mill='' order by bg ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or (rank='REG' and ket_mill='') or (rank='AREA' and ket_mill='') or (rank='MILL' and ket_mill=''))  order by data_order,kelompok "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu' and ket_mill='') or (rank='MILL' and reg='$pu' and ket_mill='') order by data_order,kelompok ");
}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' and ket_mill='' or (kelompok='$pu' and em='MILL') order by ar ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' and ket_mill='' or(kelompok='$pu' and kkr='AKTIF')  ");	}	
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $no++;
if(substr($region,0,3)=='BGA'){$msum = "id_area>'' ";}
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){$msum = "id_lokasi='".$region."'";}
elseif(substr($region,0,3)=='REG'){$msum = "id_region='".$region."'";}
elseif(substr($region,0,3)=='Are'){$msum = "id_area='".$region."'";}
else{$msum = "mill='".$region."'";}
		
$vpt1 = mysqli_query($conn, "SELECT sum($ptg1) as ptg1, sum($ptg2) as ptg2 FROM db_mill where tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='TBS EKSTERNAL' ");
while ($hpt1 = mysqli_fetch_array($vpt1)){$hi = $hpt1['ptg1']; $hl = $hpt1['ptg2']; }
$vpt0 = mysqli_query($conn, "SELECT sum(total) as bl FROM db_mill where tahun='$thn1' and periode='$bln2' and ".$msum." and ket='Aktual' and detail='TBS EKSTERNAL' ");
while ($hpt0 = mysqli_fetch_array($vpt0)){$bl = $hpt0['bl']; }
$vpt2 = mysqli_query($conn, "SELECT sum($tsdhi) as atlsdhi FROM db_mill where tahun='$thn2' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='TBS EKSTERNAL' ");
$vpt3 = mysqli_query($conn, "SELECT sum($tsdhi) as atisdhi FROM db_mill where tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='TBS EKSTERNAL' ");
$vpt4 = mysqli_query($conn, "SELECT sum($tsdhi) as btisdhi FROM db_mill where tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Budget' and detail='TBS EKSTERNAL' ");
while ($hpt2 = mysqli_fetch_array($vpt2)){$atlsdhi = $hpt2['atlsdhi']; }
while ($hpt3 = mysqli_fetch_array($vpt3)){$atisdhi = $hpt3['atisdhi']; }
while ($hpt4 = mysqli_fetch_array($vpt4)){$btisdhi = $hpt4['btisdhi']; }
$vpt5 = mysqli_query($conn, "SELECT sum($sbl) as atlsdbl FROM db_mill_bln where tahun='$thn2' and ".$msum." and ket='Aktual' and detail='TBS EKSTERNAL' ");
$vpt6 = mysqli_query($conn, "SELECT sum($sbl) as atisdbl FROM db_mill_bln where tahun='$thn1' and ".$msum." and ket='Aktual' and detail='TBS EKSTERNAL' ");
$vpt7 = mysqli_query($conn, "SELECT sum($sbl) as btisdbl FROM db_mill_bln where tahun='$thn1' and ".$msum." and ket='Budget' and detail='TBS EKSTERNAL' ");
while ($hpt5 = mysqli_fetch_array($vpt5)){$atlsdbl = $hpt5['atlsdbl'];}
while ($hpt6 = mysqli_fetch_array($vpt6)){$atisdbl = $hpt6['atisdbl'];}
while ($hpt7 = mysqli_fetch_array($vpt7)){$btisdbl = $hpt7['btisdbl'];}
$atlsdbi = $atlsdbl+$atlsdhi;
$atisdbi = $atisdbl+$atisdhi;
$btisdbi = $btisdbl+$btisdhi;

if($hi==0 or $hl==0){$kurang=''; }else{ $kurang = round(($hi-$hl),2); }
if($atlsdhi==0 or $atisdhi==0){$persdhi=''; }else{ $persdhi = round(($atisdhi/$atlsdhi)*100,2); }
if($atlsdbi==0 or $atisdbi==0){$persdbi=''; }else{ $persdbi = round(($atisdbi/$atlsdbi)*100,2); }
if($atisdhi==0 or $bl==0){$bibl=''; }else{ $bibl = round(($atisdhi/$bl)*100,2); }	
if($btisdhi==0 or $atisdhi==0){$persdhib=''; }else{ $persdhib = round(($atisdhi/$btisdhi)*100,2); }
if($btisdbi==0 or $atisdbi==0){$persdbib=''; }else{ $persdbib = round(($atisdbi/$btisdbi)*100,2); }
if($persdhi>0 and $persdhi<=90){$fp1 = '#FFF'; $wp1 = '#F00';}
elseif($persdhi>90 and $persdhi<=100){$fp1 = '#000'; $wp1 = '#FF0';}	
elseif($persdhi>100){$fp1 = '#000'; $wp1 = '#0F0';}else{$fp1 = '#FFF'; $wp1 = '';}	
if($persdbi>0 and $persdbi<=90){$fp2 = '#FFF'; $wp2 = '#F00';}
elseif($persdbi>90 and $persdbi<=100){$fp2 = '#000'; $wp2 = '#FF0';}	
elseif($persdbi>100){$fp2 = '#000'; $wp2 = '#0F0';}else{$fp2 = '#FFF'; $wp2 = '';}	
if($persdhib>0 and $persdhib<=90){$fp3 = '#FFF'; $wp3 = '#F00';}
elseif($persdhib>90 and $persdhib<=100){$fp3 = '#000'; $wp3 = '#FF0';}	
elseif($persdhib>100){$fp3 = '#000'; $wp3 = '#0F0';}else{$fp3 = '#FFF'; $wp3 = '';}	
if($persdbib>0 and $persdbib<=90){$fp4 = '#FFF'; $wp4 = '#F00';}
elseif($persdbib>90 and $persdbib<=100){$fp4 = '#000'; $wp4 = '#FF0';}	
elseif($persdbib>100){$fp4 = '#000'; $wp4 = '#0F0';}else{$fp4 = '#FFF'; $wp4 = '';}	
if($bibl>0 and $bibl<=90){$fp5 = '#FFF'; $wp5 = '#F00';}
elseif($bibl>90 and $bibl<=100){$fp5 = '#000'; $wp5 = '#FF0';}	
elseif($bibl>100){$fp5 = '#000'; $wp5 = '#0F0';}else{$fp5 = '#FFF'; $wp5 = '';}	
if($kurang<0 ){$fp0 = '#FFF'; $wp0 = '#F00';}elseif($kurang>0 ){
$fp0 = '#000'; $wp0 = '#0F0';}else{$fp0 = '#FFF'; $wp0 = '';}
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}	
?>
<tr class="<?php echo $tebal ?>">
<td style="vertical-align:middle;text-align:center;width:150;background-color:<?php echo $bb ?>;"><?php echo uk($region); ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;color:<?php if($atlsdbl>0){echo '';}else{echo '#FFF';} ?>;">
<?php echo str_replace($tt,$km,$atlsdbl) ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;color:<?php if($atlsdhi>0){echo '';}else{echo '#FFF';} ?>;">
<?php echo str_replace($tt,$km,$atlsdhi) ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;color:<?php if($atlsdbi>0){echo '';}else{echo '#FFF';} ?>;">
<?php echo str_replace($tt,$km,$atlsdbi) ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;color:<?php if($btisdhi>0){echo '';}else{echo '#FFF';} ?>;">
<?php echo str_replace($tt,$km,$btisdhi) ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;color:<?php if($btisdbi>0){echo '';}else{echo '#FFF';} ?>;">
<?php echo str_replace($tt,$km,$btisdbi) ?></td>
<?php //if($w0<=5){$wa = 1; $wb = 5;}else{$wa = $w0-4; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $prd = 'tgl'.$ms;
$Crh = mysqli_query($conn, "SELECT sum($prd) as prd FROM db_mill where tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='TBS EKSTERNAL' ");	
while ($cr = mysqli_fetch_array($Crh)){$prd2 = $cr['prd']; }
?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;color:<?php if($prd2>0){echo '';}else{echo '#FFF';} ?>;">
<?php echo str_replace($tt,$km,$prd2) ?></td>
<?php } ?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;color:<?php if($hi>0){echo '';}else{echo '#FFF';} ?>;">
<?php echo str_replace($tt,$km,$hi) ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;color:<?php if($hl>0){echo '';}else{echo '#FFF';} ?>;">
<?php echo str_replace($tt,$km,$hl) ?></td>
<td style="vertical-align:middle;text-align:center;width:30;background-color:<?php echo $bb ?>;color:<?php if($kurang>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($kurang>0){ echo '▲';}elseif($kurang<0){ echo '▼';}else{echo '';}	 ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
;background:<?php echo $wp0 ?>;color:<?php echo $fp0 ?>"><?php echo str_replace($tt,$km,$kurang) ?></td>

<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;color:<?php if($bl>0){echo '';}else{echo '#FFF';} ?>;">
<?php echo str_replace($tt,$km,$bl) ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;color:<?php if($atisdhi>0){echo '';}else{echo '#FFF';} ?>;">
<?php echo str_replace($tt,$km,$atisdhi) ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;color:<?php if($atisdbi>0){echo '';}else{echo '#FFF';} ?>;">
<?php echo str_replace($tt,$km,$atisdbi) ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp1 ?>;color:<?php echo $fp1 ?>">
<?php echo str_replace($tt,$km,$persdhi) ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp2 ?>;color:<?php echo $fp2 ?>">
<?php echo str_replace($tt,$km,$persdbi) ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp5 ?>;color:<?php echo $fp5 ?>">
<?php echo str_replace($tt,$km,$bibl) ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp3 ?>;color:<?php echo $fp3 ?>">
<?php echo str_replace($tt,$km,$persdhib) ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp4 ?>;color:<?php echo $fp4 ?>">
<?php echo str_replace($tt,$km,$persdbib) ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>