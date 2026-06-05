<?php include '../data/conn.php'; include '../data/comp_ip.php'; 
$time_sekarang = time();
include '../data/fungsi.php';
if(isset($_GET['ep'])==''){$ep = '';}else{$ep = $_GET['ep'];}
if($ep == 1){$tt = '.'; $km = ','; }elseif($ep == 2){ $tt = '.'; $km = '.'; }
if($user_name=='Administrator' or $user_name=='Admin'){$balik = 'BGA';}
elseif(substr($user_name,0,3)=='REG' or substr($user_name,0,3)=='Are' or substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
$balik = $user_name;}else{$balik = '';}
if(isset($_GET['pu'])==''){$pu = $balik;}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (rank='LOK' or rank='REG' or rank='TRAKSI')  ");	
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;} 

if(isset($_GET['kd'])==''){$kend = 'ALL'; $kend2='ALL UNIT';}else{
	$kend = $_GET['kd'];
	$fd = mysqli_query($conn,"select * from db_trs_kel_unit where id='$kend' ");
	if(mysqli_num_rows($fd)==0){$kend2='ALL UNIT';}else{
	while ($r = mysqli_fetch_array($fd)){ $kend2 = $r['kelompok'];} } }
	if($kend=='ALL'){$sket = " ket>'' ";}else{$sket=" ket='$kend' ";} 
	
if(isset($_GET['pi'])==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = date("d-m-Y",strtotime($_GET['pi']));}
if(isset($_GET['pl'])==''){$pl = date("d-m-Y",strtotime("-2 days",$time_sekarang));}else{$pl = date("d-m-Y",strtotime($_GET['pl']));}

$w0 = substr($pi,0,2);
$w1 = substr($pl,0,2);
$xb0 = substr($pi,3,2); $xb1 = substr($pl,3,2);
$thn1 = substr($pi,6,4); $thkt = substr($pl,6,4); 
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($w1,0,1)==0){$ptg2 = 'tgl'.substr($w1,1);}else{$ptg2 = 'tgl'.$w1;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
if(substr($xb1,0,1)==0){$blkt = substr($xb1,1);}else{$blkt = $xb1;}
$bln = date('m', strtotime('-1 month', strtotime( $pi )));
if(substr($bln,0,1)==0){$bln2 = substr($bln,1);}else{$bln2 = $bln;}
$thn2 = date('Y', strtotime('-1 year', strtotime( $pi )));

$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);
$tsum = tsum($pu);

if($bln1==10){$bulan = 'OKTOBER';}elseif($bln1==11){$bulan = 'NOVEMBER';}elseif($bln1==12){$bulan = 'DESEMBER';}else{$bulan = bulan_angka($bln1);}	 

if(substr($pu,0,3)=='BGA' or substr($pu,0,3)=='REG' or substr($pu,0,3)=='Are' or substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){
	$kode=1; $list=" no_io>'' and ".$sket." order by traksi,no_io ";}else{ $kode=2; $list=" traksi='$pu' and ".$sket." order by traksi,no_io ";}	
if($bln1==10){$bln_text = 'OKTOBER';}elseif($bln1==11){$bln_text = 'NOVEMBER';}elseif($bln1==12){$bln_text = 'DESEMBER';}else{$bln_text = bulan_angka($bln1);}	 
$bb = array('JAN','FEB','MAR','APR','MEI','JUN','JUL','AGT','SEP','OKT','NOV','DES');
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Monitoring Breakdown.xls");
?>
<h1>Monitoring Breakdown</h1>             
Periode : <?php echo $bln_text.' '.$thn1; ?>

<table cellpadding="0" cellspacing="0" border="1" class="display" id="example">
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black;background:#06F;color:#FFF">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">No</th>
<?php if($kode==1){ ?>
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">Traksi</th>
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">Kelompok<br>Unit</th>
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">Unit</th>
<?php }else{ ?>
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">Kelompok</th>
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">IO</th>
<?php } ?>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="3">Tahun<br>Perolehan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="3">Komponen</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="4">Breakdown</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="4">Langkah Perbaikan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="3">Lokasi</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="3">RP/PO/SPK</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="3">Keterangan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="3">Status</th>
</tr>
<tr class="text-white bg-primary" style="border: 1px solid black;background:#06F;color:#FFF">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Start</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="3">Durasi</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Status</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Target RFU</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Tanggal<br>Selesai</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Progress</th>
</tr>
<tr class="text-white bg-primary" style="border: 1px solid black;background:#06F;color:#FFF">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Tahun</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Bulan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Hari</th>
</thead>
<tbody>							
<?php $no = 0;
$data = mysqli_query($conn, "SELECT * FROM monitoring_breakdown where ".$tsum." and ".$list." "); //".$tsum." and
$no2=0;
while ($r = mysqli_fetch_array($data)){ $no2++;
$kl = substr($r['no_io'],4,2); 
$kp = mysqli_query($conn, "SELECT * FROM db_trs_kel_unit where id='$kl' ");
while ($r2 = mysqli_fetch_array($kp)){$kelompok_unit = $r2['kelompok']; }

//if($no2<=9){$no2='0'.$no2;}else{$no2=$no2;}
if($r['tgl_selesai']=='' or $r['tgl_selesai']==0){
$sekarang = date("Y-m-d",strtotime("-0 days",$time_sekarang));
}else{ $sekarang=$r['tgl_selesai'];}
$bd = $r['tgl_bd'];

$diff = abs(strtotime($sekarang) - strtotime($bd));
$years = floor($diff / (365*60*60*24));
$months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
$days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
if(substr($r['tgl_selesai'],0,4)=='0000'){
	if($months>=2){$fnb=$merah; $clr=$putih;}elseif( ($months>0 and $months<2) or $days>=14){$fnb=$kuning; $clr=$hitam;}else{$fnb=$putih; $clr=$hitam;}	
	$rfu = 'Breakdown';
}else{
	$fnb=$putih; $clr=$hitam;
	$rfu = 'Ready for Use';
}
$durasi = dateDiff($bd,$sekarang);
?>
<tr style="border: 1px solid black">
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $no2; ?></td>
<?php if($kode==1){ ?>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $r['traksi'] ?></td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:left;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $kelompok_unit; ?></td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $r['no_io']; ?></td>
<?php }else{ ?>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:left;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $kelompok_unit; ?></td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $r['no_io']; ?></td>
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $r['tahun_peroleh']; ?></td>
<td class="td" style="vertical-align:middle;text-align:left;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $r['komponen']; ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo date("d-m-Y", strtotime($r['tgl_bd'])); ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php if($years==0){echo '';}else{echo $years;} ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php if($months==0){echo '';}else{echo $months;} ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php if($days==0){echo '';}else{echo $days;} ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $r['status_bd']; ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>">
<?php if($r['target_rfu']=='0000-00-00'){echo '';}else{echo date("d-m-Y", strtotime($r['target_rfu']));} ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>">
<?php if($r['tgl_selesai']=='0000-00-00'){echo '';}else{echo date("d-m-Y", strtotime($r['tgl_selesai']));} ?></td>
<td class="td" style="vertical-align:middle;text-align:left;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $r['progres']; ?></td>
<td class="td" style="vertical-align:middle;text-align:left;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $r['lokasi_perbaikan']; ?></td>
<td class="td" style="vertical-align:middle;text-align:left;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $r['pr_po_spk']; ?></td>
<td class="td" style="vertical-align:middle;text-align:left;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $r['keterangan']; ?></td>
<td class="td" style="vertical-align:middle;text-align:left;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $rfu; ?></td>
</tr>      
<?php } //} ?>
</tbody>
</table>

<?php
function dateDiff ($d1, $d2) { 
    return round(abs(strtotime($d1) - strtotime($d2))/86400);
} // end function dateDiff
?>

<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>