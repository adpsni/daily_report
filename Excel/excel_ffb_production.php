<?php include '../data/conn.php'; include '../data/comp_ip.php'; 
$time_sekarang = time();
include '../data/fungsi.php';
if(isset($_GET['export'])){
$ep = $_GET['export'];
if($ep == 1){$tt = '.'; $km = ','; }elseif($ep == 2){ $tt = '.'; $km = '.'; }	
$thn1 = $_GET['tahun'];
$bln1 = $_GET['bulan'];
$pu = $_GET['pu'];
$pilih = $_GET['pilih'];
$nama_file = $_GET['nama_file'];
if($pilih=='BULANAN'){$sd = 12;}else{
$fr = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' ");	
$sd=mysqli_num_rows($fr);}
if($bln1==10){$nama_bulan ='OKT';}elseif($bln1==11){$nama_bulan ='NOV';}elseif($bln1==12){$nama_bulan ='DES';}
else{$nama_bulan = bulan_angka($bln1);}
if($bln1<10){$kb = '0'.$bln1;}else{$kb = $bln1;}
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Produksi Internal Kebun ".$kb.$thn1.".xls"); 
echo '<h1>AKTUAL PRODUKSI INTERNAL '.$pilih.' ['.$pu.']</h1>';             
echo 'Periode sd : '.$nama_bulan.' '.$thn1; 
?>                                                                                                               
<table cellpadding="0" cellspacing="0" border="1" class="display" id="example">
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center">UNIT</th>
<?php
if($pilih=='BULANAN'){
	for($ms = 1; $ms<=$sd;$ms++){ 
		if($ms==10){$nama_bulan2 ='OKT';}elseif($ms==11){$nama_bulan2 ='NOV';}elseif($ms==12){$nama_bulan2 ='DES';}
		else{$nama_bulan2 = ba($ms);}	
	echo '<th style="vertical-align:middle;text-align:center"><strong>'.$nama_bulan2.'</strong></th>'; } 
}else{
	for($ms = 1; $ms<=$sd;$ms++){
	$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1' and tgl='$ms' ");	
	while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
	if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='';}else{$tm=''; $tm2='';}	
	echo '<th style="vertical-align:middle;color:'.$tm.';background:'.$tm2.';text-align:center"><strong>'.$ms.'</strong></th>'; } 
}
?>
<th style="vertical-align:middle;text-align:center">Total</th>
</tr>
</thead>
<tbody>
<?php $no=0;
if($pu=='BGA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='REGION' or em='ESTATE' or em='DIVISI' order by garis "); }
elseif(substr($pu,0,3)=='KAL' or $pu=='RIAU'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or lokasi='$pu' or em='REGION' or em='ESTATE' or em='DIVISI' order by garis "); }
elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or rg='$pu' or em='REGION' or em='ESTATE' or em='DIVISI' order by garis "); }
elseif(substr($pu,0,3)=='Are'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or ar='$pu' or em='ESTATE' or em='DIVISI' order by garis "); }
else{ $rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or em='ESTATE' or em='DIVISI' order by garis "); }
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $no++;
if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($region,0,3)=='BGA'){ $esum = "id_area>'' "; $msum = "id_area>'' "; $tsum = "id_area>'' ";}
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $esum = "id_lokasi='".$region."'"; $msum = "id_lokasi='".$region."'";  $tsum = "id_lokasi='".$region."'";}
elseif(substr($region,0,3)=='REG'){ $esum = "id_region='".$region."'"; $msum = "id_region='".$region."'"; $tsum = "id_region='".$region."'";}
elseif(substr($region,0,3)=='ARE'){ $esum = "id_area='".$region."'"; $msum = "id_area='".$region."'"; $tsum = "id_area='".$region."'";}
else{$esum = $est."='".$region."'"; $msum = "mill='".$region."'"; $tsum = "traksi='".$region."'";}

if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}	
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td style="font-size:14px;vertical-align:middle;text-align:center;width:100;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<?php 
if($pilih=='BULANAN'){
	$total = 0;
	for($ms = 1; $ms<=$sd;$ms++){ $prd = 'b'.$ms;
	if($ms==$bln1){
	$Crh = mysqli_query($conn, "SELECT sum(total) as prd FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$prd' and ".$esum." and ket='Aktual' and id_detail='$nama_file' ");
	}else{
	$Crh = mysqli_query($conn, "SELECT sum($prd) as prd FROM db_produksi_aktual_bulanan where tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='$nama_file' "); }	
	while ($cr = mysqli_fetch_array($Crh)){if($ms<=$bln1){$prd2 = $cr['prd'];}else{$prd2=0;} $total += $prd2;} 
	echo '<td class="str" style="font-size:14px;vertical-align:middle;text-align:right;background-color:'.$bb.'">'.str_replace($tt,$km,$prd2).'</td>'; }
}else{
	$total = 0;
	for($ms = 1; $ms<=$sd;$ms++){ $prd = 'tgl'.$ms; if($ms==1){$m = 1;}else{$m=$ms-1;} $prds = 'tgl'.$m;
	$Crh = mysqli_query($conn, "SELECT sum($prd) as prd, sum($prds) as prds FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' 
	and ".$esum." and ket='Aktual' and id_detail='$nama_file' ");	
	while ($cr = mysqli_fetch_array($Crh)){$prd2 = $cr['prd']; $prd3 = $cr['prds']; $total += $prd2;}
	if($prd2<$prd3 and $prd2<>0){$merah = '#F00';}elseif($prd2==0){$merah='#FFF';}else{$merah='';} 
	echo '<td class="str" style="font-size:14px;vertical-align:middle;text-align:right;background-color:'.$bb.';color:'.$merah.'">'.str_replace($tt,$km,$prd2).'</td>'; } 
}
 ?>
<td class="str" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo str_replace($tt,$km,$total) ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>

<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>
<?php } ?>