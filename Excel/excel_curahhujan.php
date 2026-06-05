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

if($bln1==10){$per = 'OKTOBER';}elseif($bln1==11){$per = 'NOVEMBER';}elseif($bln1==12){$per = 'DESEMBER';}else{$per = bulan_angka($ms);}	 

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Curah Hujan ".$thn1.".xls");
?>
<h1>CURAH HUJAN TAHUN <?php echo $thn1 ?> PER AREA</h1>             
Periode : <?php echo $per.' '.$thn1; ?>
<!-- Sheet1 -->
<table cellpadding="0" cellspacing="0" border="1" class="display" id="example">
<thead class="bg-primary">
<tr class="text-white" >
<th style="vertical-align:middle;text-align:center">Bulan</th>
<th style="vertical-align:middle;text-align:center">Tanggal</th>
<?php $rg = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and periode='1' and (estate='BGA' OR ket='Area') and id_detail='CHJN' "); 
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['estate'];
?>
<th style="vertical-align:middle;text-align:center"><?php echo $region ?></th>
<?php } ?>
</tr>
</thead>
<tbody>
<?php 
$tg = mysqli_query($conn, "SELECT * FROM db_tgl where tahun='$thn1' "); 
while ($tg1 = mysqli_fetch_array($tg)){ $tgl = $tg1['tgl']; $bln = $tg1['periode']; $tsum = 'tgl'.$tgl;


?>
<tr>
<td style="vertical-align:middle;text-align:center"><?php echo $bln; ?></td> 
<td style="vertical-align:middle;text-align:center"><?php echo $tgl; ?></td> 
<?php 
$rg = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and periode='1' and (estate='BGA' OR ket='Area') and id_detail='CHJN' "); 
while ($tp = mysqli_fetch_array($rg)){ $estate = $tp['estate'];
$rg2 = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and periode='$bln' and estate='$estate' and id_detail='CHJN' "); 
while ($tp2 = mysqli_fetch_array($rg2)){ $data = $tp2[$tsum];}?>
<td class="spr" style="vertical-align:middle;text-align:right"><?php if($data==0){echo '';}else{echo str_replace($tt,$km,$data);} ?></td> 
<?php } ?>
 </tr>
 <?php } ?>
 </tbody>
</table>
