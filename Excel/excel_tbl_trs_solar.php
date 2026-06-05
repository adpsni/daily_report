<?php include '../data/conn.php'; include '../data/comp_ip.php'; 
$time_sekarang = time();
include '../data/fungsi.php';
if(isset($_GET['ep'])==''){$ep = '';}else{$ep = $_GET['ep'];}
if($ep == 1){$tt = '.'; $km = ','; }elseif($ep == 2){ $tt = '.'; $km = '.'; }
if(isset($_GET['pu'])==''){$pu = 'BGA';}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='TRAKSI')  ");		
if(mysqli_num_rows($pu0)==0){if($user_name=='Administrator' or $user_name=='Admin'){$pu = 'BGA';}else{$pu=$user_name;} }else{$pu = $pu;}
if(isset($_GET['pi'])==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if($pi==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = date("d-m-Y",strtotime($pi));}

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

$cluster = array();
$cls = mysqli_query($conn, "SELECT * FROM db_trs_kel_unit group by cluster order by ord ASC ");
while ($sl = mysqli_fetch_array($cls)){ array_push($cluster,array('cluster'=>$sl['cluster'] )); }
if($bln1==10){$bln_text = 'OKTOBER';}elseif($bln1==11){$bln_text = 'NOVEMBER';}elseif($bln1==12){$bln_text = 'DESEMBER';}else{$bln_text = bulan_angka($bln1);}	 
$bb = array('JAN','FEB','MAR','APR','MEI','JUN','JUL','AGT','SEP','OKT','NOV','DES');
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Konsumsi Solar.xls");
?>
<h1>Konsumsi Solar</h1>             
Periode : <?php echo $bln_text.' '.$thn1; ?>

<table cellpadding="0" cellspacing="0" border="1" class="display" id="example">
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black;background:#06F;color:#FFF">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Unit</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Kelompok<br>Unit</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Std<br>Rasio</th>
<?php
if($w0<=10){$wa = 1; $wb = 10;}else{$wa = 1; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){$hari = $thn1.'-'.$bln1.'-'.$ms;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='';}else{$tm=''; $tm2='';}
echo '<th class="bg-primary" style="vertical-align:middle;color:'.$tm.';background:'.$tm2.';text-align:center" colspan="3">'.hari($hari).'<br><strong>Tgl '.$ms.'</strong></th>'; } ?>
</tr>
<tr class="text-white bg-primary" style="border: 1px solid black;background:#06F;color:#FFF">
<?php
if($w0<=10){$wa = 1; $wb = 10;}else{$wa = 1; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){$hari = $thn1.'-'.$bln1.'-'.$ms;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='';}else{$tm=''; $tm2='';}
echo '<th class="bg-primary" style="vertical-align:middle;color:'.$tm.';background:'.$tm2.';text-align:center">HM/KM</th>'; 
echo '<th class="bg-primary" style="vertical-align:middle;color:'.$tm.';background:'.$tm2.';text-align:center">BBM<br>(Ltr)</th>'; 
echo '<th class="bg-primary" style="vertical-align:middle;color:'.$tm.';background:'.$tm2.';text-align:center">Rasio</th>'; 
} ?>
</thead>
<tbody>							
<?php $no = 0;
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where rank='LOK' or rank='REG' or rank='TRAKSI' order by reg,data_order ");	}
elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or lokasi='$pu' and rank='TRAKSI' order by reg,nama_region "); }
elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or  kelompok='$pu' and rank='TRAKSI' ");}
elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or ar='$pu' and rank='TRAKSI' ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu'  ");	}
while ($tp = mysqli_fetch_array($rg)){  $region = $tp['nama_region']; $no++; 
$tsum = tsum($region);

if(substr($region,0,3)=='BGA' or substr($region,0,3)=='REG' or substr($region,0,3)=='Are' or substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){
	$hrt = hol_traksi($region);}else{ $hrt = 1;}
$jm = mysqli_query($conn, "SELECT sum($pb) as pb FROM db_traksi_target_bln WHERE tahun='$thn1' and ".$tsum." and id_detail='JAAB' ");	
while ($fr = mysqli_fetch_array($jm)){$jam_ab = $fr['pb']; }

if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';} ?>

<?php
//=======================================================
$harian = array();
if($w0<=10){$wa=1; $wb=10;}else{$wa=1; $wb=$w0;}
for($ms=$wa; $ms<=$wb; $ms++){ $hr = 'tgl'.$ms;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
$result = mysqli_query($conn, "SELECT
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='BMDT' and cluster>'' THEN $hr ELSE 0 END) AS bbm,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='KMDT' and cluster>'' THEN $hr ELSE 0 END) AS kmd FROM db_trs_harian ");
while ($v = mysqli_fetch_array($result)){ $bbm = $v['bbm']; $kmd = $v['kmd']; }
if($bbm==0 or $kmd==0){$rasio =0;}else{$rasio = ($kmd/$bbm);}
//if($ml=='M' or $ml=='L'){$bbm=$km=$rasio='';}else{$bbm=$bbm; $km=$km; $rasio = $rasio;}
	array_push($harian, array("bbm" => $bbm, "kmd" => $kmd, "rasio" => $rasio, "hr" => $hr ));    } ?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($region) ?></td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Total</td> 
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"></td> 
<?php foreach ($harian as $key=>$v){ ?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;font-weight:bold"><?php if($v['bbm']==0){echo '';}else{echo str_replace($tt,$km,$v['bbm']);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;font-weight:bold"><?php if($v['kmd']==0){echo '';}else{echo str_replace($tt,$km,$v['kmd']);} ?></td> 
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;font-weight:bold;
background:<?php echo bg_grwn_slr($v['rasio']) ?>;color:<?php echo fn_font_slr($v['rasio']) ?>"><?php if($v['rasio']==0){echo '';}else{echo str_replace($tt,$km,$v['rasio']);} ?></td> 
<?php } ?>
 	  </tr> 
<?php foreach($cluster as $key=>$c){ 
?>      
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php //echo uk($region) ?></td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo $c['cluster']; ?></td> 
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"></td>   
<?php foreach ($harian as $key=>$v){ $tgl = $v['hr'];
$result = mysqli_query($conn, "SELECT
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='BMDT' and cluster='".$c['cluster']."' THEN $tgl ELSE 0 END) AS bbm,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='KMDT' and cluster='".$c['cluster']."' THEN $tgl ELSE 0 END) AS kmd FROM db_trs_harian ");
while ($y = mysqli_fetch_array($result)){ $bbm = $y['bbm']; $kmd = $y['kmd']; }
if($bbm==0 or $kmd==0){$rasio =0;}else{$rasio = ($kmd/$bbm);}
?>  
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($bbm==0){echo '';}else{echo str_replace($tt,$km,$bbm);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($kmd==0){echo '';}else{echo str_replace($tt,$km,$kmd);} ?></td> 
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo bg_grwn_slr($rasio) ?>;color:<?php echo fn_font_slr($rasio) ?>"><?php if($rasio==0){echo '';}else{echo str_replace($tt,$km,$rasio);} ?></td> 
<?php } ?>
</tr>
<?php } ?>          
<?php } ?>
 </tbody>
</table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>