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
header("Content-Disposition: attachment; filename=Mill FFA.xls");
?>
<h1>MILL FFA</h1>             
Periode : <?php echo $bln_text.' '.$thn1; ?>

<table cellpadding="0" cellspacing="0" border="1" class="display" id="example" style="background:#ccff99">
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black;background:#ccff99">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
<th style="vertical-align:middle;text-align:center" rowspan="2" colspan="3">PRODUKSI CPO<br>(TON)</th>
<th style="vertical-align:middle;text-align:center" colspan="9">CPO Produksi</th>
<th style="vertical-align:middle;text-align:center" rowspan="2" colspan="3">PRODUKSI KERNEL<br>(TON)</th>
<th style="vertical-align:middle;text-align:center" colspan="9">PK Produksi</th>
<tr class="text-white bg-primary" style="border: 1px solid black;background:#ccff99">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="3">Hi</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Sd Hi</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Sd Bi</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Hi</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Sd Hi</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Sd Bi</th>
<tr class="text-white bg-primary" style="border: 1px solid black;background:#ccff99">
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">SdBi</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Moist</th>
<th style="vertical-align:middle;text-align:center">Dirt</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Moist</th>
<th style="vertical-align:middle;text-align:center">Dirt</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Moist</th>
<th style="vertical-align:middle;text-align:center">Dirt</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">SdBi</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Moist</th>
<th style="vertical-align:middle;text-align:center">Dirt</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Moist</th>
<th style="vertical-align:middle;text-align:center">Dirt</th>
<th style="vertical-align:middle;text-align:center">FFA</th>
<th style="vertical-align:middle;text-align:center">Moist</th>
<th style="vertical-align:middle;text-align:center">Dirt</th>
</tr>
</thead>
<tbody>
<?php	$no=0;							
if($pu=='BGA'){	$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='MILL' order by reg,rank ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='MILL') and ket_mill='' order by data_order,kelompok  ");	
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu' and ket_mill='') or (rank='MILL' and reg='$pu')  order by data_order,kelompok  ");	
}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' and em='MILL') ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF') ");	}
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $no++;
$msum = msum($region);
$br = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='CPOK' THEN $ptg1 ELSE 0 END) AS cpohi,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='KRNL' THEN $ptg1 ELSE 0 END) AS kerhi, 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='CPOK' THEN $tsdhi ELSE 0 END) AS cposd,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and id_detail='KRNL' THEN $tsdhi ELSE 0 END) AS kersd FROM db_mill ");
while ($ba = mysqli_fetch_array($br)){ $tcpohi = $ba['cpohi']; $tcposd = $ba['cposd']; $tkerhi = $ba['kerhi']; $tkersd = $ba['kersd']; }									
$bc = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='CPOK' THEN $sbl ELSE 0 END) AS cposl,
SUM(CASE WHEN tahun='$thn1' and ".$msum." and ket='Aktual' and id_detail='KRNL' THEN $sbl ELSE 0 END) AS kersl FROM db_mill_bln ");
while ($bd = mysqli_fetch_array($bc)){ $cposl = $bd['cposl']; $kersl = $bd['kersl']; }	
$tcposb = $tcposd+$cposl; $tkersb = $tkersd+$kersl;

$cposumhi = $cposumsd = $cposumsl = $cposumsb = 0;
$kersumhi = $kersumsd = $kersumsl = $kersumsb = 0;
$tCFF1 = $tCFF2 = $tCFF3 = $tCMO1 = $tCMO2 = $tCMO3 = $tCDI1 = $tCDI2 = $tCDI3 = 0;
$tKFF1 = $tKFF2 = $tKFF3 = $tKMO1 = $tKMO2 = $tKMO3 = $tKDI1 = $tKDI2 = $tKDI3 = 0;
if($region=='BGA'){
$stot = mysqli_query($conn, "SELECT * FROM db_region where rank='MILL' ");
}elseif($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU' ){
$stot = mysqli_query($conn, "SELECT * FROM db_region where lokasi='$region' and rank='MILL' ");	
}elseif(substr($region,0,3)=='REG'){
$stot = mysqli_query($conn, "SELECT * FROM db_region where rg='$region' and rank='MILL' ");	
}elseif(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'Are' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
$stot = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$region' and rank='MILL' "); }
while ($atot = mysqli_fetch_array($stot)){ $mill = $atot['nama_region'];
$ary1 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPOK' THEN $ptg1 ELSE 0 END) AS cpohi,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='KRNL' THEN $ptg1 ELSE 0 END) AS kerhi, 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPOK' THEN $tsdhi ELSE 0 END) AS cposd,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='KRNL' THEN $tsdhi ELSE 0 END) AS kersd FROM db_mill ");
while ($bry1 = mysqli_fetch_array($ary1)){ $cpohi = $bry1['cpohi']; $cposd = $bry1['cposd']; $kerhi = $bry1['kerhi']; $kersd = $bry1['kersd']; }									
$ary2 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and mill='$mill' and ket='Aktual' and id_detail='CPOK' THEN $sbl ELSE 0 END) AS cposl,
SUM(CASE WHEN tahun='$thn1' and mill='$mill' and ket='Aktual' and id_detail='KRNL' THEN $sbl ELSE 0 END) AS kersl FROM db_mill_bln ");
while ($bry2 = mysqli_fetch_array($ary2)){ $cposl = $bry2['cposl']; $kersl = $bry2['kersl']; }																			

$ary3 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPIF' THEN $ptg1 ELSE 0 END) AS CFF1, 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPDF' THEN $ptg1 ELSE 0 END) AS CFF2, 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPSF' THEN $ptg1 ELSE 0 END) AS CFF3,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPIM' THEN $ptg1 ELSE 0 END) AS CMO1,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPDM' THEN $ptg1 ELSE 0 END) AS CMO2,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPSM' THEN $ptg1 ELSE 0 END) AS CMO3,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPID' THEN $ptg1 ELSE 0 END) AS CDI1,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPDD' THEN $ptg1 ELSE 0 END) AS CDI2,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='CPSD' THEN $ptg1 ELSE 0 END) AS CDI3,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='KRIF' THEN $ptg1 ELSE 0 END) AS KFF1, 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='KRDF' THEN $ptg1 ELSE 0 END) AS KFF2, 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='KRBF' THEN $ptg1 ELSE 0 END) AS KFF3,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='KRIM' THEN $ptg1 ELSE 0 END) AS KMO1,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='KRDM' THEN $ptg1 ELSE 0 END) AS KMO2,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='KRBM' THEN $ptg1 ELSE 0 END) AS KMO3,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='KRID' THEN $ptg1 ELSE 0 END) AS KDI1,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='KRDD' THEN $ptg1 ELSE 0 END) AS KDI2,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='KRBD' THEN $ptg1 ELSE 0 END) AS KDI3
FROM db_mill ");
while ($bry3 = mysqli_fetch_array($ary3)){ 
	$oCFF1 = $bry3['CFF1']; $oCMO1 = $bry3['CMO1']; $oCDI1 = $bry3['CDI1']; $oKFF1 = $bry3['KFF1']; $oKMO1 = $bry3['KMO1']; $oKDI1 = $bry3['KDI1']; 
	$oCFF2 = $bry3['CFF2']; $oCMO2 = $bry3['CMO2']; $oCDI2 = $bry3['CDI2']; $oKFF2 = $bry3['KFF2']; $oKMO2 = $bry3['KMO2']; $oKDI2 = $bry3['KDI2']; 
	$oCFF3 = $bry3['CFF3']; $oCMO3 = $bry3['CMO3']; $oCDI3 = $bry3['CDI3']; $oKFF3 = $bry3['KFF3']; $oKMO3 = $bry3['KMO3']; $oKDI3 = $bry3['KDI3']; }
$cposumhi += $cpohi;
$cposumsd += $cposd;
$cposumsl += $cposl;
$cposumsb = $cposumsd+$cposumsl;
	$kersumhi += $kerhi;
	$kersumsd += $kersd;
	$kersumsl += $kersl;
	$kersumsb = $kersumsd+$kersumsl;

$tCFF1 += ($cposd+$cposl)*$oCFF1;
$CFF1 = $tCFF1/$cposumsb;
$tCFF2 += ($cposd+$cposl)*$oCFF2;
$CFF2 = $tCFF2/$cposumsb;
$tCFF3 += ($cposd+$cposl)*$oCFF3;
$CFF3 = $tCFF3/$cposumsb;
	$tCMO1 += ($cposd+$cposl)*$oCMO1;
	$CMO1 = $tCMO1/$cposumsb;
	$tCMO2 += ($cposd+$cposl)*$oCMO2;
	$CMO2 = $tCMO2/$cposumsb;
	$tCMO3 += ($cposd+$cposl)*$oCMO3;
	$CMO3 = $tCMO3/$cposumsb;
		$tCDI1 += ($cposd+$cposl)*$oCDI1;
		$CDI1 = $tCDI1/$cposumsb;
		$tCDI2 += ($cposd+$cposl)*$oCDI2;
		$CDI2 = $tCDI2/$cposumsb;
		$tCDI3 += ($cposd+$cposl)*$oCDI3;
		$CDI3 = $tCDI3/$cposumsb;	
$tKFF1 += ($kersd+$kersl)*$oKFF1;
$KFF1 = $tKFF1/$kersumsb;
$tKFF2 += ($kersd+$kersl)*$oKFF2;
$KFF2 = $tKFF2/$kersumsb;
$tKFF3 += ($kersd+$kersl)*$oKFF3;
$KFF3 = $tKFF3/$kersumsb;
	$tKMO1 += ($kersd+$kersl)*$oKMO1;
	$KMO1 = $tKMO1/$kersumsb;
	$tKMO2 += ($kersd+$kersl)*$oKMO2;
	$KMO2 = $tKMO2/$kersumsb;
	$tKMO3 += ($kersd+$kersl)*$oKMO3;
	$KMO3 = $tKMO3/$kersumsb;
		$tKDI1 += ($kersd+$kersl)*$oKDI1;
		$KDI1 = $tKDI1/$kersumsb;
		$tKDI2 += ($kersd+$kersl)*$oKDI2;
		$KDI2 = $tKDI2/$kersumsb;
		$tKDI3 += ($kersd+$kersl)*$oKDI3;
		$KDI3 = $tKDI3/$kersumsb;				
} 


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

<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($CFF1>0 and $CFF1<=3.5 ){echo '#0F0';} if($CFF1>3.5 ){echo '#F00';} ?>;
color:<?php if($CFF1>0 and $CFF1<=3.5){echo '#000';} elseif($CFF1>0 and $CFF1>3.5){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($CFF1==0){echo '';}else{echo str_replace($tt,$km,$CFF1);} ?></td> 
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($CMO1>0 and $CMO1<=0.15 ){echo '#0F0';} if($CMO1>0.15 ){echo '#F00';} ?>;
color:<?php if($CMO1>0 and $CMO1<=0.15){echo '#000';} elseif($CMO1>0 and $CMO1>0.15){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($CMO1==0){echo '';}else{echo str_replace($tt,$km,$CMO1);} ?></td> 
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($CDI1>0 and $CDI1<=0.02 ){echo '#0F0';} if($CDI1>0.02 ){echo '#F00';} ?>;
color:<?php if($CDI1>0 and $CDI1<=0.02){echo '#000';} elseif($CDI1>0 and $CDI1>0.02){echo '#FFF';}  else{echo '#FFF';}?>">
<?php if($CDI1==0){echo '';}else{echo str_replace($tt,$km,$CDI1);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($CFF2>0 and $CFF2<=3.5 ){echo '#0F0';} if($CFF2>3.5 ){echo '#F00';} ?>;
color:<?php if($CFF2>0 and $CFF2<=3.5){echo '#000';} elseif($CFF2>0 and $CFF2>3.5){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($CFF2==0){echo '';}else{echo str_replace($tt,$km,$CFF2);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($CMO2>0 and $CMO2<=0.15 ){echo '#0F0';} if($CMO2>0.15 ){echo '#F00';} ?>;
color:<?php if($CMO2>0 and $CMO2<=0.15){echo '#000';} elseif($CMO2>0 and $CMO2>0.15){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($CMO2==0){echo '';}else{echo str_replace($tt,$km,$CMO2);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($CDI2>0 and $CDI2<=0.02 ){echo '#0F0';} if($CDI2>0.02 ){echo '#F00';} ?>;
color:<?php if($CDI2>0 and $CDI2<=0.02){echo '#000';} elseif($CDI2>0 and $CDI2>0.02){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($CDI2==0){echo '';}else{echo str_replace($tt,$km,$CDI2);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($CFF3>0 and $CFF3<=3.5 ){echo '#0F0';} if($CFF3>3.5 ){echo '#F00';} ?>;
color:<?php if($CFF3>0 and $CFF3<=3.5){echo '#000';} elseif($CFF3>0 and $CFF3>3.5){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($CFF3==0){echo '';}else{echo str_replace($tt,$km,$CFF3);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($CMO3>0 and $CMO3<=0.15 ){echo '#0F0';} if($CMO3>0.15 ){echo '#F00';} ?>;
color:<?php if($CMO3>0 and $CMO3<=0.15){echo '#000';} elseif($CMO3>0 and $CMO3>0.15){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($CMO3==0){echo '';}else{echo str_replace($tt,$km,$CMO3);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($CDI3>0 and $CDI3<=0.02 ){echo '#0F0';} if($CDI3>0.02 ){echo '#F00';} ?>;
color:<?php if($CDI3>0 and $CDI3<=0.02){echo '#000';} elseif($CDI3>0 and $CDI3>0.02){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($CDI3==0){echo '';}else{echo str_replace($tt,$km,$CDI3);} ?></td>

<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($tkerhi==0){echo '';}else{echo str_replace($tt,$km,$tkerhi);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($tkersd==0){echo '';}else{echo str_replace($tt,$km,$tkersd);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($tkersb==0){echo '';}else{echo str_replace($tt,$km,$tkersb);} ?></td>

<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($KFF1>0 and $KFF1<=1){echo '#0F0';} if($KFF1>1){echo '#F00';} ?>;
color:<?php if($KFF1>0 and $KFF1<=1){echo '#000';} elseif($KFF1>0 and $KFF1>1){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($KFF1==0){echo '';}else{echo str_replace($tt,$km,$KFF1);} ?></td> 
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($KMO1>0 and $KMO1<=7){echo '#0F0';} if($KMO1>7){echo '#F00';} ?>;
color:<?php if($KMO1>0 and $KMO1<=7){echo '#000';} elseif($KMO1>0 and $KMO1>7){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($KMO1==0){echo '';}else{echo str_replace($tt,$km,$KMO1);} ?></td> 
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($KDI1>0 and $KDI1<=6){echo '#0F0';} if($KDI1>6){echo '#F00';} ?>;
color:<?php if($KDI1>0 and $KDI1<=6){echo '#000';} elseif($KDI1>0 and $KDI1>6){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($KDI1==0){echo '';}else{echo str_replace($tt,$km,$KDI1);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($KFF2>0 and $KFF2<=1){echo '#0F0';} if($KFF2>1){echo '#F00';} ?>;
color:<?php if($KFF2>0 and $KFF2<=1){echo '#000';} elseif($KFF2>0 and $KFF2>1){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($KFF2==0){echo '';}else{echo str_replace($tt,$km,$KFF2);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($KMO2>0 and $KMO2<=7){echo '#0F0';} if($KMO2>7){echo '#F00';} ?>;
color:<?php if($KMO2>0 and $KMO2<=7){echo '#000';} elseif($KMO2>0 and $KMO2>7){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($KMO2==0){echo '';}else{echo str_replace($tt,$km,$KMO2);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($KDI2>0 and $KDI2<=6){echo '#0F0';} if($KDI2>6){echo '#F00';} ?>;
color:<?php if($KDI2>0 and $KDI2<=6){echo '#000';} elseif($KDI2>0 and $KDI2>6){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($KDI2==0){echo '';}else{echo str_replace($tt,$km,$KDI2);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($KFF3>0 and $KFF3<=1){echo '#0F0';} if($KFF3>1){echo '#F00';} ?>;
color:<?php if($KFF3>0 and $KFF3<=1){echo '#000';} elseif($KFF3>0 and $KFF3>1){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($KFF3==0){echo '';}else{echo str_replace($tt,$km,$KFF3);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($KMO3>0 and $KMO3<=7){echo '#0F0';} if($KMO3>7){echo '#F00';} ?>;
color:<?php if($KMO3>0 and $KMO3<=7){echo '#000';} elseif($KMO3>0 and $KMO3>7){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($KMO3==0){echo '';}else{echo str_replace($tt,$km,$KMO3);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php if($KDI3>0 and $KDI3<=6){echo '#0F0';} if($KDI3>6){echo '#F00';} ?>;
color:<?php if($KDI3>0 and $KDI3<=6){echo '#000';} elseif($KDI3>0 and $KDI3>6){echo '#FFF';} else{echo '#FFF';} ?>">
<?php if($KDI3==0){echo '';}else{echo str_replace($tt,$km,$KDI3);} ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>