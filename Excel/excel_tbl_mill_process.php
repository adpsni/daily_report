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
header("Content-Disposition: attachment; filename=Mill Utilitas.xls");
?>
<h1>MILL UTILITAS</h1>             
Periode : <?php echo $bln_text.' '.$thn1; ?>

<table cellpadding="0" cellspacing="0" border="1" class="display" id="example" style="background:#ccff99">
<thead class="bg-primary">
<tr class="text-white" style="background:#ccff99">
<th style="vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
<th style="vertical-align:middle;text-align:center" rowspan="3">TPH</th>
<th style="vertical-align:middle;text-align:center" colspan="6">TBS OLAH (Ton)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">PERFORM (%)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">THROUGHPUT (TPH)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">PERFORM (%)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">UTILITAS(%)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">PERFORM (%)</th>
<th style="vertical-align:middle;text-align:center" rowspan="3">-</th>

<th style="vertical-align:middle;text-align:center" colspan="4">ACT <?php echo $thn2 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="5">ACT <?php echo $thn1 ?></th>
<tr class="text-white" style="background:#ccff99">
<th style="vertical-align:middle;text-align:center" colspan="2">AKT <?php echo $thn2 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="2">AKT <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="2">BGT <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br>sdBi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Akt<br><?php echo $thn2 ?><br>sdBi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">AKT <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br>sdBi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Akt<br><?php echo $thn2 ?><br>sdBi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">AKT <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br>sdBi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>

<th style="vertical-align:middle;text-align:center">Hari<br>Olah</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Jam<br>Olah</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Kapasitas<br>Olah</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Hari<br>Olah</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Jam<br>Olah</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Kapasitas<br>Olah</th>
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
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>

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
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $no++;
//$msum = msum($region);
if(substr($region,0,3)=='BGA' or substr($region,0,3)=='REG' or substr($region,0,3)=='Are' or substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){
	$hrt = hol_mill($region);}else{ $hrt = 1;}
$bgt = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and mill='$region' and ket='Budget' and id_detail='TPHT' THEN budget ELSE 0 END) AS tpht,
						SUM(CASE WHEN tahun='$thn1' and mill='$region' and ket='Budget' and id_detail='TPHA' THEN budget ELSE 0 END) AS tpha				
                                     FROM db_mill_bgt  ");	
while ($rw3 = mysqli_fetch_array($bgt)){ $tpht=$rw3['tpht']; $tpha=$rw3['tpha']; }									 
$Atphtlsdbi = $Atphtisdhi = $Atphtisdbi = $Ttbsbtisdbl = $Ttbsbtisdhi = 0; 
$Thriatlsdbl = $Thriatlsdhi = $Thriatisdbl = $Thriatisdhi = 0;
$Tjamatlsdbl = $Tjamatlsdhi = $Tjamatisdbl = $Tjamatisdhi = 0;
$Ttbsatlsdbl = $Ttbsatlsdhi = $Ttbsatisdbl = $Ttbsatisdhi = 0;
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
while ($atot = mysqli_fetch_array($stot)){ $mill = $atot['nama_region']; //$msum = msum($region);
$dsd = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='TOLH' THEN $tsdhi ELSE 0 END) AS tbotl,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='TOLH' THEN $tsdhi ELSE 0 END) AS tboti,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Budget' and id_detail='TOLH' THEN $tsdhi ELSE 0 END) AS tbotg,
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='HROL' THEN $tsdhi ELSE 0 END) AS hrotl,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='HROL' THEN $tsdhi ELSE 0 END) AS hroti,
						SUM(CASE WHEN tahun='$thn2' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='JAMO' THEN $tsdhi ELSE 0 END) AS jmotl,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$mill' and ket='Aktual' and id_detail='JAMO' THEN $tsdhi ELSE 0 END) AS jmoti						
                                     FROM db_mill  ");	
$dsl = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn2' and mill='$mill' and ket='Aktual' and id_detail='TOLH' THEN $sbl ELSE 0 END) AS tbosl,
						SUM(CASE WHEN tahun='$thn1' and mill='$mill' and ket='Aktual' and id_detail='TOLH' THEN $sbl ELSE 0 END) AS tbosi,
						SUM(CASE WHEN tahun='$thn1' and mill='$mill' and ket='Budget' and id_detail='TOLH' THEN $sbl ELSE 0 END) AS tbosg,						
						SUM(CASE WHEN tahun='$thn2' and mill='$mill' and ket='Aktual' and id_detail='HROL' THEN $sbl ELSE 0 END) AS hrosl,
						SUM(CASE WHEN tahun='$thn1' and mill='$mill' and ket='Aktual' and id_detail='HROL' THEN $sbl ELSE 0 END) AS hrosi,
						SUM(CASE WHEN tahun='$thn2' and mill='$mill' and ket='Aktual' and id_detail='JAMO' THEN $sbl ELSE 0 END) AS jmosl,
						SUM(CASE WHEN tahun='$thn1' and mill='$mill' and ket='Aktual' and id_detail='JAMO' THEN $sbl ELSE 0 END) AS jmosi						
                                     FROM db_mill_bln  ");	
									 
while ($rw1 = mysqli_fetch_array($dsd)){ 
$tbsbtisdhi=$rw1['tbotg']; 
$tbsatlsdhi=$rw1['tbotl']; 
$tbsatisdhi=$rw1['tboti']; 
		$hriatlsdhi=$rw1['hrotl']; 
		$hriatisdhi=$rw1['hroti']; 
		$jamatlsdhi=$rw1['jmotl']; 
		$jamatisdhi=$rw1['jmoti']; }
while ($rw2 = mysqli_fetch_array($dsl)){ 
$tbsbtisdbl=$rw2['tbosg']; 
$tbsatlsdbl=$rw2['tbosl']; 
$tbsatisdbl=$rw2['tbosi']; 
		$hriatlsdbl=$rw2['hrosl']; 
		$hriatisdbl=$rw2['hrosi']; 
		$jamatlsdbl=$rw2['jmosl']; 
		$jamatisdbl=$rw2['jmosi']; }

		if($hriatlsdbl==0){$Thriatlsdbl=$Thriatlsdbl;}else{$Thriatlsdbl += $hriatlsdbl;}
		if($hriatlsdhi==0){$Thriatlsdhi=$Thriatlsdhi;}else{$Thriatlsdhi += $hriatlsdhi;}
		if($hriatisdbl==0){$Thriatisdbl=$Thriatisdbl;}else{$Thriatisdbl += $hriatisdbl;}
		if($hriatisdhi==0){$Thriatisdhi=$Thriatisdhi;}else{$Thriatisdhi += $hriatisdhi;}
		
		if($jamatlsdbl==0){$Tjamatlsdbl=$Tjamatlsdbl;}else{$Tjamatlsdbl += $jamatlsdbl;}
		if($jamatlsdhi==0){$Tjamatlsdhi=$Tjamatlsdhi;}else{$Tjamatlsdhi += $jamatlsdhi;}
		if($jamatisdbl==0){$Tjamatisdbl=$Tjamatisdbl;}else{$Tjamatisdbl += $jamatisdbl;}
		if($jamatisdhi==0){$Tjamatisdhi=$Tjamatisdhi;}else{$Tjamatisdhi += $jamatisdhi;}
		
		if($tbsatlsdbl==0){$Ttbsatlsdbl=$Ttbsatlsdbl;}else{$Ttbsatlsdbl += $tbsatlsdbl;}
		if($tbsatlsdhi==0){$Ttbsatlsdhi=$Ttbsatlsdhi;}else{$Ttbsatlsdhi += $tbsatlsdhi;}
		if($tbsatisdbl==0){$Ttbsatisdbl=$Ttbsatisdbl;}else{$Ttbsatisdbl += $tbsatisdbl;}
		if($tbsatisdhi==0){$Ttbsatisdhi=$Ttbsatisdhi;}else{$Ttbsatisdhi += $tbsatisdhi;}
		
		if($tbsbtisdbl==0){$Ttbsbtisdbl=$Ttbsbtisdbl;}else{$Ttbsbtisdbl += $tbsbtisdbl;}
		if($tbsbtisdhi==0){$Ttbsbtisdhi=$Ttbsbtisdhi;}else{$Ttbsbtisdhi += $tbsbtisdhi;}

$hriatlsdbi = $Thriatlsdbl+$Thriatlsdhi;
$hriatisdbi = $Thriatisdbl+$Thriatisdhi;
$jamatlsdbi = $Tjamatlsdbl+$Tjamatlsdhi;
$jamatisdbi = $Tjamatisdbl+$Tjamatisdhi;
$tbsatlsdbi = $Ttbsatlsdbl+$Ttbsatlsdhi;
$tbsatisdbi = $Ttbsatisdbl+$Ttbsatisdhi;
$tbsbtisdbi = $Ttbsbtisdbl+$Ttbsbtisdhi;

		if($tbsatlsdbi==0 or $jamatlsdbi==0){$Atphtlsdbi=$Atphtlsdbi;}else{$Atphtlsdbi += ($tbsatlsdbi/$jamatlsdbi);}
		if($tbsatisdhi==0 or $jamatisdhi==0){$Atphtisdhi=$Atphtisdhi;}else{$Atphtisdhi += ($tbsatisdhi/$jamatisdhi);}
		if($tbsatisdbi==0 or $jamatisdbi==0){$Atphtisdbi=$Atphtisdbi;}else{$Atphtisdbi += ($tbsatisdbi/$jamatisdbi);}
}

$haritl_sdbi = $hriatlsdbi/$hrt;
$hariti_sdhi = $Thriatisdhi/$hrt;
$hariti_sdbi = $hriatisdbi/$hrt;

if($tbsatlsdbi==0 or $haritl_sdbi==0 or $tpht==0){$utlsdbi =0;}else{$utlsdbi = ($tbsatlsdbi/(20*$haritl_sdbi*$tpht))*100;}
if($Ttbsatisdhi==0 or $hariti_sdhi==0 or $tpht==0){$utisdhi =0;}else{$utisdhi = ($Ttbsatisdhi/(20*$hariti_sdhi*$tpht))*100;}
if($tbsatisdbi==0 or $hariti_sdbi==0 or $tpht==0){$utisdbi =0;}else{$utisdbi = ($tbsatisdbi/(20*$hariti_sdbi*$tpht))*100;}			
 

if($tbsatisdbi==0 or $tbsatlsdbi==0){ $g_tbsolah=0; }else{ $g_tbsolah = ($tbsatisdbi/$tbsatlsdbi)*100; }
if($tbsatlsdhi==0 or $tbsatisdhi==0){ $g_tbsolahsdhi=0; }else{ $g_tbsolahsdhi = ($tbsatisdhi/$tbsbtisdhi)*100; }
if($tbsatisdbi==0 or $tbsbtisdbi==0){ $g_tbsolahsdbi=0; }else{ $g_tbsolahsdbi = ($tbsatisdbi/$tbsbtisdbi)*100; }
//THROUGHPUT %
if($Atphtlsdbi==0 or $Atphtisdbi==0){ $g_tph1=0; }else{ $g_tph1 = ($Atphtisdbi/$Atphtlsdbi)*100; }
if($hriatisdhi==0 or $tpht==0){ $g_tph2=0; }else{ $g_tph2 = ($Atphtisdhi/$tpht)*100; }
if($hriatisdbi==0 or $tpht==0){ $g_tph3=0; }else{ $g_tph3 = ($Atphtisdbi/$tpht)*100; }
//UTILITAS %
if($utlsdbi==0 or $utisdbi==0){ $g_utl1=0; }else{ $g_utl1 = ($utlsdbi/$utisdbi)*100; }
if($utisdhi==0 or $tpha==0){ $g_utl2=0; }else{ $g_utl2 = ($utisdhi/$tpha)*100; }
if($utisdbi==0 or $tpha==0){ $g_utl3=0; }else{ $g_utl3 = ($utisdbi/$tpha)*100; }
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="str" style="vertical-align:middle;text-align:center;width:150;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tpht==0){echo '';}else{echo str_replace($tt,$km,$tpht);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($Ttbsatlsdhi==0){echo '';}else{echo str_replace($tt,$km,$Ttbsatlsdhi);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tbsatlsdbi==0){echo '';}else{echo str_replace($tt,$km,$tbsatlsdbi);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($Ttbsatisdhi==0){echo '';}else{echo str_replace($tt,$km,$Ttbsatisdhi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tbsatisdbi==0){echo '';}else{echo str_replace($tt,$km,$tbsatisdbi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($Ttbsbtisdhi==0){echo '';}else{echo str_replace($tt,$km,$Ttbsbtisdhi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tbsbtisdbi==0){echo '';}else{echo str_replace($tt,$km,$tbsbtisdbi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($g_tbsolah) ?>;color:<?php echo fn_font($g_tbsolah) ?>">
<?php if($g_tbsolah==0){echo '';}else{echo str_replace($tt,$km,$g_tbsolah);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($g_tbsolahsdhi) ?>;color:<?php echo fn_font($g_tbsolahsdhi) ?>">
<?php if($g_tbsolahsdhi==0){echo '';}else{echo str_replace($tt,$km,$g_tbsolahsdhi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($g_tbsolahsdbi) ?>;color:<?php echo fn_font($g_tbsolahsdbi) ?>">
<?php if($g_tbsolahsdbi==0){echo '';}else{echo str_replace($tt,$km,$g_tbsolahsdbi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($Atphtlsdbi==0){echo '';}else{echo str_replace($tt,$km,$Atphtlsdbi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($Atphtisdhi==0){echo '';}else{echo str_replace($tt,$km,$Atphtisdhi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($Atphtisdbi==0){echo '';}else{echo str_replace($tt,$km,$Atphtisdbi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($g_tph1) ?>;color:<?php echo fn_font($g_tph1) ?>">
<?php if($g_tph1==0){echo '';}else{echo str_replace($tt,$km,$g_tph1);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($g_tph2) ?>;color:<?php echo fn_font($g_tph2) ?>">
<?php if($g_tph2==0){echo '';}else{echo str_replace($tt,$km,$g_tph2);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($g_tph3) ?>;color:<?php echo fn_font($g_tph3) ?>">
<?php if($g_tph3==0){echo '';}else{echo str_replace($tt,$km,$g_tph3);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($utlsdbi==0){echo '';}else{echo str_replace($tt,$km,$utlsdbi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($utisdhi==0){echo '';}else{echo str_replace($tt,$km,$utisdhi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($utisdbi==0){echo '';}else{echo str_replace($tt,$km,$utisdbi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($g_utl1) ?>;color:<?php echo fn_font($g_utl1) ?>">
<?php if($g_utl1==0){echo '';}else{echo str_replace($tt,$km,$g_utl1);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($g_utl2) ?>;color:<?php echo fn_font($g_utl2) ?>">
<?php if($g_utl2==0){echo '';}else{echo str_replace($tt,$km,$g_utl2);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($g_utl3) ?>;color:<?php echo fn_font($g_utl3) ?>">
<?php if($g_utl3==0){echo '';}else{echo str_replace($tt,$km,$g_utl3);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"></td>
 </tr>
 <?php } ?>
 </tbody>
</table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>