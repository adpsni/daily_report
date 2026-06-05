
<?php
include '../data/conn.php'; include '../data/comp_ip.php'; 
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
$bl = 'b'.$bln2;
$sbl = sdbl($bln1);

if($bln1==1){
$sdblbbc = '';
$sdhibbc = $tsdhi;
}elseif($bln1==2){
$sdblbbc = 'b1';
$sdhibbc = $tsdhi;
}elseif($bln1==3){
$sdblbbc = 'b1+b2';
$sdhibbc = $tsdhi;
}elseif($bln1==4){
$sdblbbc = 'b1+b2+b3';
$sdhibbc = $tsdhi;
}elseif($bln1==5){
$sdblbbc = '';
$sdhibbc = $tsdhi;
}elseif($bln1==6){
$sdblbbc = 'b5';
$sdhibbc = $tsdhi;
}elseif($bln1==7){
$sdblbbc = 'b5+b6';
$sdhibbc = $tsdhi;
}elseif($bln1==8){
$sdblbbc = 'b5+b6+b7';
$sdhibbc = $tsdhi;
}elseif($bln1==9){
$sdblbbc = '';
$sdhibbc = $tsdhi;
}elseif($bln1==10){
$sdblbbc = 'b9+b10';
$sdhibbc = $tsdhi;
}elseif($bln1==11){
$sdblbbc = 'b9+b10';
$sdhibbc = $tsdhi;
}elseif($bln1==12){
$sdblbbc = 'b9+b10+b11';
$sdhibbc = $tsdhi;
}

if($bln1==1 or $bln1==2 or $bln1==3 or $bln1==4){
$sbbc = 'BBC1'; $tb1 = 'JAN'; $tb2 = 'FEB'; $tb3 = 'MAR'; $tb4 = 'APR'; $tbbc = 'b1+b2+b3+b4';
$cw1=1;$cw2=2;$cw3=3;$cw4=4;}	
if($bln1==5 or $bln1==6 or $bln1==7 or $bln1==8){
$sbbc = 'BBC2'; $tb1 = 'MEI'; $tb2 = 'JUN'; $tb3 = 'JUL'; $tb4 = 'AGT'; $tbbc = 'b5+b6+b7+b8';
$cw1=5;$cw2=6;$cw3=7;$cw4=8;}	
if($bln1==9 or $bln1==10 or $bln1==11 or $bln1==12){
$sbbc = 'BBC3'; $tb1 = 'SEP'; $tb2 = 'OKT'; $tb3 = 'NOV'; $tb4 = 'DES'; $tbbc = 'b9+b10+b11+b12';
$cw1=9;$cw2=10;$cw3=11;$cw4=12;}	

$x1 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw1' ");
$x2 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw1' and (ket='M' or ket='L') ");
while ($b1 = mysqli_fetch_array($x1)){ $hk_bi_cw1 = $b1['tgl'];}
while ($b2 = mysqli_fetch_array($x2)){ $mcw1 = $b2['tgl'];}
$hke_cw1 = $hk_bi_cw1-$mcw1;
$x3 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw2' ");
$x4 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw2' and (ket='M' or ket='L') ");
while ($b1 = mysqli_fetch_array($x3)){ $hk_bi_cw2 = $b1['tgl'];}
while ($b2 = mysqli_fetch_array($x4)){ $mcw2 = $b2['tgl'];}
$hke_cw2 = $hk_bi_cw2-$mcw2;
$x5 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw3' ");
$x6 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw3' and (ket='M' or ket='L') ");
while ($b1 = mysqli_fetch_array($x5)){ $hk_bi_cw3 = $b1['tgl'];}
while ($b2 = mysqli_fetch_array($x6)){ $mcw3 = $b2['tgl'];}
$hke_cw3 = $hk_bi_cw3-$mcw3;
$x7 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw4' ");
$x8 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw4' and (ket='M' or ket='L') ");
while ($b1 = mysqli_fetch_array($x7)){ $hk_bi_cw4 = $b1['tgl'];}
while ($b2 = mysqli_fetch_array($x8)){ $mcw4 = $b2['tgl'];}
$hke_cw4 = $hk_bi_cw4-$mcw4;
$hke_sdbi = $hke_cw1+$hke_cw2+$hke_cw3+$hke_cw4;

$sebulan = $ml = 0;
for($pb=$cw1;$pb<=$cw4;$pb++){
$sbln = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$pb' ");
$hml = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$pb' and (ket='M' or ket='L') ");
while ($ttl = mysqli_fetch_array($sbln)){ $sebulan += $ttl['tgl'];}
while ($ttl = mysqli_fetch_array($hml)){ $ml += $ttl['tgl'];} }
$hke = $sebulan-$ml;

$terpakai = $mltpk = 0;
for($pb=$cw1;$pb<=$bln1;$pb++){
$sbln = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$pb' ");
$hml = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$pb' and (ket='M' or ket='L') ");
while ($ttl = mysqli_fetch_array($sbln)){ $terpakai += $ttl['tgl'];}
while ($ttl = mysqli_fetch_array($hml)){ $mltpk += $ttl['tgl'];} }
$hke_terpakai_sdbi = $terpakai-$mltpk;

$hb1 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' ");
$hb2 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and (ket='M' or ket='L') ");
while ($b1 = mysqli_fetch_array($hb1)){ $hk_bi_sebulan = $b1['tgl'];}
while ($b2 = mysqli_fetch_array($hb2)){ $mlbi = $b2['tgl'];}
$hke_bi = $hk_bi_sebulan-$mlbi;

$hke_sd = 0;
for($to=1;$to<=$w0;$to++){
$hb3 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$to' ");
while ($b3 = mysqli_fetch_array($hb3)){ if($b3['ket']==''){$hke_sd=$hke_sd+1;}else{$hke_sd=$hke_sd;} } }
if($bln1==1 or $bln1==5 or $bln1==9){$hke_sbl = '';	
}elseif($bln1==2 or $bln1==6 or $bln1==10){$hke_sbl = $hke_cw1;	
}elseif($bln1==3 or $bln1==7 or $bln1==11){$hke_sbl = $hke_cw1+$hke_cw2;	
}elseif($bln1==4 or $bln1==8 or $bln1==12){$hke_sbl = $hke_cw1+$hke_cw2+$hke_cw3;}		

$hke_sisa = $hke_bi-$hke_sd;
$sisa_hari = $hke_bi-($hke_bi-$hke_sisa);
$sisa_hke_bbc = ($hke_sdbi-($hke_sbl+($hke_bi-$hke_sisa)));
if($bln1==10){$bln_text = 'OKTOBER';}elseif($bln1==11){$bln_text = 'NOVEMBER';}elseif($bln1==12){$bln_text = 'DESEMBER';}else{$bln_text = bulan_angka($bln1);}	 
$bb = array('JAN','FEB','MAR','APR','MEI','JUN','JUL','AGT','SEP','OKT','NOV','DES');
if($w0<=10){$wa = 1; $wb = 10;}else{$wa = 1; $wb = $w0;}
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Pencapaian Sensus ".str_replace('C','C ',$sbbc).".xls");
?>
<h1>MONITORING PENCAPAIAN SENSUS - <?php echo str_replace('C','C ',$sbbc) ?> TAHUN <?php echo $thn1 ?></h1>             
Periode : <?php echo $bln_text.' '.$thn1; ?>
                                                                                                               
<table cellpadding="0" cellspacing="0" border="1" class="display" id="example">
<thead class="bg-primary">
<tr class="text-white" style="background:#ccff99">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="3">RUT<br>TSM</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="3">Luas<br>TSM<br>(Ha)</th>
<th style="vertical-align:middle;text-align:center" colspan="<?php echo $wb+12 ?>">TONASE</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" colspan="2">SENSUS <?php echo str_replace('C','C ',$sbbc) ?></th>
<th style="vertical-align:middle;text-align:center" colspan="4">AKTUAL <?php echo str_replace('BBC','CATURWULAN ',$sbbc) ?></th>
<th style="vertical-align:middle;text-align:center" colspan="<?php echo $wb ?>">AKTUAL HARIAN BULAN <?php echo bulan_angka($bln1) ?></th>
<th style="vertical-align:middle;text-align:center" colspan="2">REKAP AKTUAL</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Ach<br><?php echo str_replace('C','C ',$sbbc) ?><br>(%)</th>
<th style="vertical-align:middle;text-align:center" colspan="2">SISA <?php echo str_replace('C','C ',$sbbc) ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2">AKT<br>RATA2<br><?php echo ba($bln1) ?></th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center"><?php echo str_replace('BBC','CW',$sbbc) ?></th>
<th style="vertical-align:middle;text-align:center">Rata2<br>Harian</th>
<th style="vertical-align:middle;text-align:center"><?php echo $tb1 ?></th>
<th style="vertical-align:middle;text-align:center"><?php echo $tb2 ?></th>
<th style="vertical-align:middle;text-align:center"><?php echo $tb3 ?></th>
<th style="vertical-align:middle;text-align:center"><?php echo $tb4 ?></th>
<?php
//if($w0<=6){$wa = 1; $wb = 6;}else{$wa = $w0-5; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='';}else{$tm=''; $tm2='';}	
echo '<th  style="vertical-align:middle;color:'.$tm.';background:'.$tm2.';text-align:center">Tgl<br><strong>'.$ms.'</strong></th>'; } ?>
<th style="vertical-align:middle;text-align:center">Bi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">Bulan</th>
<th style="vertical-align:middle;text-align:center">Harian</th>
</tr>
</thead>
<tbody>
<?php $no=0;
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='REGION' order by bg ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or 
(rank='ESTATE' and reg='$pu') or (rank='DIVISI' and kkr='AKTIF' and rg='$pu') order by garis,wag ");
}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (ar='$pu' and em='ESTATE') or (ar='$pu' and em='DIVISI' and kkr='AKTIF') order by ar ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}
while ($tp = mysqli_fetch_array($rg)){  $region = $tp['nama_region']; $no++; 

$ru = mysqli_query($conn,"SELECT * FROM db_panen_bln where tahun='$thn1' and estate='$region' and id_detail='RUTT' ");
while ($b = mysqli_fetch_array($ru)){$rut = $b['b1']; } 


$esum = esum($region);
$lst = mysqli_query($conn,"SELECT sum(b1) as total FROM db_panen_bln where tahun='$thn1' and ".$esum." and id_detail='LTNM' ");
while ($b = mysqli_fetch_array($lst)){$luas = $b['total']; } 



$vpt1 = mysqli_query($conn,"SELECT sum($sdhibbc) as aktbi FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' ");
while ($bi = mysqli_fetch_array($vpt1)){$aktbi = $bi['aktbi']; } 
$vpt2 = mysqli_query($conn,"SELECT sum($sdblbbc) as aktsbl FROM db_produksi_aktual_bulanan where tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' ");
while ($bi = mysqli_fetch_array($vpt2)){$aktsbl = $bi['aktsbl']; } 
$aktsb = $aktbi+$aktsbl;

//jika sensus sd bulan dipilih
//$vpt1 = mysqli_query($conn,"SELECT sum($sdhibbc) as sdhiacw1 FROM db_produksi_budget_harian where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Sensus' and id_detail='PRST' ");
//while ($bi = mysqli_fetch_array($vpt1)){$sdhiacw1 = $bi['sdhiacw1']; } 
//$vpt2 = mysqli_query($conn,"SELECT sum($sdblbbc) as sdblacw1 FROM db_produksi_budget_bulanan where tahun='$thn1' and ".$esum." and ket='Sensus' and id_detail='PRST' ");
//while ($bi = mysqli_fetch_array($vpt2)){$sdblacw1 = $bi['sdblacw1']; } 
//$snsbbc = $sdblacw1+$sdhiacw1;

//jika sensus satu caturwulan
$vpt3 = mysqli_query($conn,"SELECT sum($tbbc) as tbbc FROM db_produksi_budget_bulanan where tahun='$thn1' and ".$esum." and ket='Sensus' and id_detail='PRST' ");
while ($bc = mysqli_fetch_array($vpt3)){$snsbbc = $bc['tbbc']; } 

if($cw1<$bln1){$bcw1='b'.$cw1; $tb1="tahun='$thn1'"; $db1='db_produksi_aktual_bulanan';}else{$bcw1=$tsdhi; $tb1="tahun='$thn1' and periode='$cw1'"; $db1='db_produksi_aktual_harian';}
if($cw2<$bln1){$bcw2='b'.$cw2; $tb2="tahun='$thn1'"; $db2='db_produksi_aktual_bulanan';}else{$bcw2=$tsdhi; $tb2="tahun='$thn1' and periode='$cw2'"; $db2='db_produksi_aktual_harian';}
if($cw3<$bln1){$bcw3='b'.$cw3; $tb3="tahun='$thn1'"; $db3='db_produksi_aktual_bulanan';}else{$bcw3=$tsdhi; $tb3="tahun='$thn1' and periode='$cw3'"; $db3='db_produksi_aktual_harian';}
if($cw4<$bln1){$bcw4='b'.$cw4; $tb4="tahun='$thn1'"; $db4='db_produksi_aktual_bulanan';}else{$bcw4=$tsdhi; $tb4="tahun='$thn1' and periode='$cw4'"; $db4='db_produksi_aktual_harian';}

$ary1 = mysqli_query($conn, "SELECT SUM(CASE WHEN ".$tb1." and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $bcw1 ELSE 0 END) AS acw1 FROM ".$db1." ");
$ary2 = mysqli_query($conn, "SELECT SUM(CASE WHEN ".$tb2." and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $bcw2 ELSE 0 END) AS acw2 FROM ".$db2." ");
$ary3 = mysqli_query($conn, "SELECT SUM(CASE WHEN ".$tb3." and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $bcw3 ELSE 0 END) AS acw3 FROM ".$db3." ");
$ary4 = mysqli_query($conn, "SELECT SUM(CASE WHEN ".$tb4." and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $bcw4 ELSE 0 END) AS acw4 FROM ".$db4." ");
while ($bc = mysqli_fetch_array($ary1)){$acw1 = $bc['acw1'];} 
while ($bc = mysqli_fetch_array($ary2)){$acw2 = $bc['acw2'];} 
while ($bc = mysqli_fetch_array($ary3)){$acw3 = $bc['acw3'];} 
while ($bc = mysqli_fetch_array($ary4)){$acw4 = $bc['acw4'];} 
if($cw1<=$bln1){$asd1 = $acw1;}else{$asd1=0;}
if($cw2<=$bln1){$asd2 = $acw2;}else{$asd2=0;}
if($cw3<=$bln1){$asd3 = $acw3;}else{$asd3=0;}
if($cw4<=$bln1){$asd4 = $acw4;}else{$asd4=0;}

if($snsbbc==0 or $aktsb==0){$ach_sb = '';}else{$ach_sb = ($aktsb/$snsbbc)*100;}
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="str" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($rut==0){echo '';}else{echo str_replace($tt,$km,$rut);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($luas==0){echo '';}else{echo str_replace($tt,$km,$luas);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($snsbbc==0){echo '';}else{echo str_replace($tt,$km,$snsbbc);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($snsbbc==0 or $hke==0){echo '';}else{echo str_replace($tt,$km,$snsbbc/$hke);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($asd1==0){echo '';}else{echo str_replace($tt,$km,$asd1);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($asd2==0){echo '';}else{echo str_replace($tt,$km,$asd2);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($asd3==0){echo '';}else{echo str_replace($tt,$km,$asd3);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($asd4==0){echo '';}else{echo str_replace($tt,$km,$asd4);} ?></td>
<?php //if($w0<=6){$wa = 1; $wb = 6;}else{$wa = $w0-5; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $prd = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $prds = 'tgl'.$m;
$Crh = mysqli_query($conn, "SELECT sum($prd) as prd, sum($prds) as prds FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' ");	
while ($cr = mysqli_fetch_array($Crh)){$prd2 = $cr['prd']; $prd3 = $cr['prds']; }
if($prd2<$prd3 and $prd2<>0){$merah = '#F00';}elseif($prd2==0){$merah='#FFF';}else{$merah='';} ?>
<td class="str" style="vertical-align:middle;text-align:right;color:<?php echo $merah ?>;background-color:<?php echo $bb ?>">
<?php if($prd2==0){echo '';}else{echo str_replace($tt,$km,$prd2);} ?></td>
<?php } ?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($aktbi==0){echo '';}else{echo str_replace($tt,$km,$aktbi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($aktsb==0){echo '';}else{echo str_replace($tt,$km,$aktsb);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo bg_grwn($ach_sb) ?>;color:<?php echo fn_font($ach_sb) ?>"><?php if($ach_sb==0){echo '';}else{echo str_replace($tt,$km,$ach_sb);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;color:<?php if(($snsbbc-$aktsb)<0){echo '#00F';}else{echo '#000';} ?>"><?php if($aktsb==0 or $snsbbc==0){echo '';}else{echo str_replace($tt,$km,$snsbbc-$aktsb);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;color:<?php if((($snsbbc-$aktsb)/$sisa_hke_bbc)<0){echo '#00F';}else{echo '#000';} ?>"><?php if(($snsbbc-$aktsb)==0 or $sisa_hke_bbc==0){echo '';}else{echo str_replace($tt,$km,($snsbbc-$aktsb)/$sisa_hke_bbc);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($aktbi==0 or $hke_sisa==0){echo '';}else{echo str_replace($tt,$km,$aktbi/($hke_bi-$hke_sisa));} ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table> 

<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>