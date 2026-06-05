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
header("Content-Disposition: attachment; filename=Mill Palm Product.xls");
?>
<h1>MILL PALM PRODUCT</h1>             
Periode : <?php echo $bln_text.' '.$thn1; ?>

<table cellpadding="0" cellspacing="0" border="1" class="display" id="example" style="background:#ccff99">
<thead class="bg-primary">
<tr class="text-white" style="background:#ccff99">
<th style="vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
<th style="vertical-align:middle;text-align:center" rowspan="3">TPH</th>
<th style="vertical-align:middle;text-align:center" colspan="5">CPO (Ton)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">PERFORM (%)</th>
<th style="vertical-align:middle;text-align:center" colspan="5">KERNEL (TON)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">PERFORM (%)</th>
<tr class="text-white" style="background:#ccff99">
<th style="vertical-align:middle;text-align:center" rowspan="2">Akt<br><?php echo $thn2 ?><br>sdBi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">AKT <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="2">BGT <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br>sdBi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">ACH</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Akt<br><?php echo $thn2 ?><br>sdBi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">AKT <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="2">BGT <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br>sdBi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">ACH</th>
<tr class="text-white" style="background:#ccff99">
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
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
$no = 0;
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $no++;

$msum = msum($region);
$vpt1 = mysqli_query($conn, "SELECT * FROM db_mill_bgt where tahun='$thn1' and mill='$region' and ket='Budget' and id_detail='TPHT' ");
$vpt2 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='CPOK' THEN $tsdhi ELSE 0 END) AS  atlsdhi,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='CPOK' THEN $tsdhi ELSE 0 END) AS  atisdhi,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Budget' and id_detail='CPOK' THEN $tsdhi ELSE 0 END) AS  btisdhi,
SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='KRNL' THEN $tsdhi ELSE 0 END) AS  Katlsdhi,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='KRNL' THEN $tsdhi ELSE 0 END) AS  Katisdhi,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Budget' and id_detail='KRNL' THEN $tsdhi ELSE 0 END) AS  Kbtisdhi FROM db_mill ");
while ($hpt1 = mysqli_fetch_array($vpt1)){$tph = $hpt1['budget']; } 
while ($hpt2 = mysqli_fetch_array($vpt2)){$atlsdhi = $hpt2['atlsdhi']; $atisdhi = $hpt2['atisdhi']; $btisdhi = $hpt2['btisdhi'];
										  $Katlsdhi = $hpt2['Katlsdhi']; $Katisdhi = $hpt2['Katisdhi']; $Kbtisdhi = $hpt2['Kbtisdhi'];} 

$vpt3 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn2' and ".$msum." and ket='Aktual' and id_detail='CPOK' THEN $sbl ELSE 0 END) AS  atlsdbl,
SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='CPOK' THEN $sbl ELSE 0 END) AS  atisdbl,
SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Budget' and id_detail='CPOK' THEN $sbl ELSE 0 END) AS  btisdbl,
SUM(CASE WHEN tahun='$thn2' and ".$msum." and ket='Aktual' and id_detail='KRNL' THEN $sbl ELSE 0 END) AS  Katlsdbl,
SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='KRNL' THEN $sbl ELSE 0 END) AS  Katisdbl,
SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Budget' and id_detail='KRNL' THEN $sbl ELSE 0 END) AS  Kbtisdbl FROM db_mill_bln ");
while ($hpt3 = mysqli_fetch_array($vpt3)){$atlsdbl = $hpt3['atlsdbl']; $atisdbl = $hpt3['atisdbl']; $btisdbl = $hpt3['btisdbl'];
										  $Katlsdbl = $hpt3['Katlsdbl']; $Katisdbl = $hpt3['Katisdbl']; $Kbtisdbl = $hpt3['Kbtisdbl'];} 
$atlsdbi = $atlsdbl+$atlsdhi;
$atisdbi = $atisdbl+$atisdhi;
$btisdbi = $btisdbl+$btisdhi;

$Katlsdbi = $Katlsdbl+$Katlsdhi;
$Katisdbi = $Katisdbl+$Katisdhi;
$Kbtisdbi = $Kbtisdbl+$Kbtisdhi;

if($atisdbi==0 or $atlsdbi==0){ $g_cpo=0; }else{ $g_cpo = ($atisdbi/$atlsdbi)*100; }	
if($atisdhi==0 or $atlsdhi==0){ $g_cposdhi=0; }else{ $g_cposdhi = ($atisdhi/$btisdhi)*100; }
if($atisdbi==0 or $atisdbi==0){ $g_cposdbi=0; }else{ $g_cposdbi = ($atisdbi/$btisdbi)*100; }
if($Katisdbi==0 or $Katlsdbi==0){ $g_ker=0; }else{ $g_ker = ($Katisdbi/$Katlsdbi)*100; }
if($Katisdhi==0 or $Katlsdhi==0){ $g_kersdhi=0; }else{ $g_kersdhi = ($Katisdhi/$Kbtisdhi)*100; }
if($atisdbi==0 or $atisdbi==0){ $g_kersdbi=0; }else{ $g_kersdbi = ($Katisdbi/$Kbtisdbi)*100; }

if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
str_replace($tt,$km,$tph)
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="str" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tph==0){echo '';}else{echo str_replace($tt,$km,$tph);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($atlsdbi==0){echo '';}else{echo str_replace($tt,$km,$atlsdbi);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($atisdhi==0){echo '';}else{echo str_replace($tt,$km,$atisdhi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($atisdbi==0){echo '';}else{echo str_replace($tt,$km,$atisdbi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($btisdhi==0){echo '';}else{echo str_replace($tt,$km,$btisdhi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($btisdbi==0){echo '';}else{echo str_replace($tt,$km,$btisdbi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($g_cpo) ?>;color:<?php echo fn_font($g_cpo) ?>">
<?php if($g_cpo==0){echo '';}else{echo str_replace($tt,$km,$g_cpo);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($g_cposdhi) ?>;color:<?php echo fn_font($g_cposdhi) ?>">
<?php if($g_cposdhi==0){echo '';}else{echo str_replace($tt,$km,$g_cposdhi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($g_cposdbi) ?>;color:<?php echo fn_font($g_cposdbi) ?>">
<?php if($g_cposdbi==0){echo '';}else{echo str_replace($tt,$km,$g_cposdbi);} ?></td>

<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($Katlsdbi==0){echo '';}else{echo str_replace($tt,$km,$Katlsdbi);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($Katisdhi==0){echo '';}else{echo str_replace($tt,$km,$Katisdhi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($Katisdbi==0){echo '';}else{echo str_replace($tt,$km,$Katisdbi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($Kbtisdhi==0){echo '';}else{echo str_replace($tt,$km,$Kbtisdhi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($Kbtisdbi==0){echo '';}else{echo str_replace($tt,$km,$Kbtisdbi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($g_ker) ?>;color:<?php echo fn_font($g_ker) ?>">
<?php if($g_ker==0){echo '';}else{echo str_replace($tt,$km,$g_ker);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($g_kersdhi) ?>;color:<?php echo fn_font($g_kersdhi) ?>">
<?php if($g_kersdhi==0){echo '';}else{echo str_replace($tt,$km,$g_kersdhi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($g_kersdbi) ?>;color:<?php echo fn_font($g_kersdbi) ?>">
<?php if($g_kersdbi==0){echo '';}else{echo str_replace($tt,$km,$g_kersdbi);} ?></td>
 </tr>
 <?php } ?>
 </tbody>
  </table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>  