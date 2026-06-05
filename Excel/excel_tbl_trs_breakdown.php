<?php include '../data/conn.php'; include '../data/comp_ip.php'; 
$time_sekarang = time();
include '../data/fungsi.php';
if(isset($_GET['ep'])==''){$ep = '';}else{$ep = $_GET['ep'];}
if($ep == 1){$tt = '.'; $km = ','; }elseif($ep == 2){ $tt = '.'; $km = '.'; }
if($user_name=='Administrator' or $user_name=='Admin'){$balik = 'BGA';}
elseif(substr($user_name,0,3)=='REG' or substr($user_name,0,3)=='Are' or substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
$balik = $user_name;}else{$balik = '';}
if(isset($_GET['pu'])==''){$pu = $balik;}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='TRAKSI')  ");	
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;} 
if(isset($_GET['kd'])==''){$kend = 'DT'; $kend2='DUMP TRUCK';}else{
	$kend = $_GET['kd'];
	$fd = mysqli_query($conn,"select * from db_trs_kel_unit where id='$kend' ");
	if(mysqli_num_rows($fd)==0){$kend2='ALL UNIT';}else{
   	while ($r = mysqli_fetch_array($fd)){ $kend2 = $r['kelompok'];} } }
	if($kend=='ALL'){$sket = " ket>'' ";}else{$sket=" ket='$kend' ";} 
	
if(isset($_GET['pi'])==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = date("d-m-Y",strtotime($_GET['pi']));}

$w0 = substr($pi,0,2);
$xb0 = substr($pi,3,2);
$thn1 = substr($pi,6,4);
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
$bln = date('m', strtotime('-1 month', strtotime( $pi )));
if(substr($bln,0,1)==0){$bln2 = substr($bln,1);}else{$bln2 = $bln;}
$thn2 = date('Y', strtotime('-1 year', strtotime( $pi )));

$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);

if($bln1=='1'){  	  $bg1='b1';$bt1=1; $bg2='b2';$bt2=2; $bg3='b3';$bt3=3; 
}elseif($bln1=='2'){  $bg1='b1';$bt1=1; $bg2='b2';$bt2=2; $bg3='b3';$bt3=3; 
}elseif($bln1=='3'){  $bg1='b1';$bt1=1; $bg2='b2';$bt2=2; $bg3='b3';$bt3=3; 
}elseif($bln1=='4'){  $bg1='b1';$bt1=1; $bg2='b2';$bt2=2; $bg3='b3';$bt3=3; 
}elseif($bln1=='5'){  $bg1='b2';$bt1=2; $bg2='b3';$bt2=3; $bg3='b4';$bt3=4; 
}elseif($bln1=='6'){  $bg1='b3';$bt1=3; $bg2='b4';$bt2=4; $bg3='b5';$bt3=5; 
}elseif($bln1=='7'){  $bg1='b4';$bt1=4; $bg2='b5';$bt2=5; $bg3='b6';$bt3=6; 
}elseif($bln1=='8'){  $bg1='b5';$bt1=5; $bg2='b6';$bt2=6; $bg3='b7';$bt3=7; 
}elseif($bln1=='9'){  $bg1='b6';$bt1=6; $bg2='b7';$bt2=7; $bg3='b8';$bt3=8; 
}elseif($bln1=='10'){  $bg1='b7';$bt1=7; $bg2='b8';$bt2=8; $bg3='b9';$bt3=9; 
}elseif($bln1=='11'){  $bg1='b8';$bt1=8; $bg2='b9';$bt2=9; $bg3='b10';$bt3=10; 
}elseif($bln1=='12'){  $bg1='b9';$bt1=9; $bg2='b10';$bt2=10; $bg3='b11';$bt3=11; }
if($bln1==10){$bln_text = 'OKTOBER';}elseif($bln1==11){$bln_text = 'NOVEMBER';}elseif($bln1==12){$bln_text = 'DESEMBER';}else{$bln_text = bulan_angka($bln1);}	 
$bb = array('JAN','FEB','MAR','APR','MEI','JUN','JUL','AGT','SEP','OKT','NOV','DES');
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Breakdown.xls");
?>
<h1>Breakdown</h1>             
Periode : <?php echo $bln_text.' '.$thn1; ?>

<table cellpadding="0" cellspacing="0" border="1" class="display" id="example">
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black;background:#06F;color:#FFF">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Unit</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="2">Uraian</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="3">Historis Bulanan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="<?php echo $wb ?>">Historis Pertanggal Bulan Ini</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2">Rekap</th>
</tr>
<tr class="text-white bg-primary" style="border: 1px solid black;background:#06F;color:#FFF">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg1)-1] ?></th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg2)-1] ?></th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg3)-1] ?></th>
<?php
if($w0<=15){$wa = 1; $wb = 15;}else{$wa = 1; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){$hari = $thn1.'-'.$bln1.'-'.$ms;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='';}else{$tm=''; $tm2='';}
echo '<th class="bg-primary" style="vertical-align:middle;color:'.$tm.';background:'.$tm2.';text-align:center">'.hari($hari).'<br><strong>'.$ms.'</strong></th>'; } ?>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">sdHi</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">sdBi</th>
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
$hb = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='UNOP' and ".$sket." THEN $bg1 ELSE 0 END) AS tgt1,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='UNOP' and ".$sket." THEN $bg2 ELSE 0 END) AS tgt2,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='UNOP' and ".$sket." THEN $bg3 ELSE 0 END) AS tgt3,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='UNOP' and ".$sket." THEN $bg1 ELSE 0 END) AS act1,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='UNOP' and ".$sket." THEN $bg2 ELSE 0 END) AS act2,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='UNOP' and ".$sket." THEN $bg3 ELSE 0 END) AS act3
						FROM db_trs_bln ");
								 
while ($x1 = mysqli_fetch_array($hb)){
	$tgt1=round($x1['tgt1'],0); $tgt2=round($x1['tgt2'],0); $tgt3=round($x1['tgt3'],0);
	$act1=round($x1['act1'],0); $act2=round($x1['act2'],0); $act3=round($x1['act3'],0); }
if($tgt1==0 or $act1==0 or $act1>$tgt1){$bdn1=0;}else{$bdn1=$tgt1-$act1;}
if($tgt2==0 or $act2==0 or $act2>$tgt2){$bdn2=0;}else{$bdn2=$tgt2-$act2;}
if($tgt3==0 or $act3==0 or $act3>$tgt3){$bdn3=0;}else{$bdn3=$tgt3-$act3;}
if($bdn1==0 or $tgt1==0){$per1='';}else{$per1=($bdn1/$tgt1)*100;}
if($bdn2==0 or $tgt2==0){$per2='';}else{$per2=($bdn2/$tgt2)*100;}
if($bdn3==0 or $tgt3==0){$per3='';}else{$per3=($bdn3/$tgt3)*100;}	
//if($act1==0 or $tgt1==0){$per1='';}else{$per1=($act1/$tgt1)*100;}
//if($act2==0 or $tgt2==0){$per2='';}else{$per2=($act2/$tgt2)*100;}
//if($act3==0 or $tgt3==0){$per3='';}else{$per3=($act3/$tgt3)*100;}
//==================================================================== SDHI	
$dtgt=$dact=$jtgt=$jact=0;
for($ns = 1; $ns<=$w0;$ns++){$tgl = 'tgl'.$ns;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ns' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
$bfr0 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Target' and id_detail='UNOP' and ".$sket." THEN $tgl ELSE 0 END) AS tgt,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='UNOP' and ".$sket." THEN $tgl ELSE 0 END) AS act FROM db_trs_harian ");
while ($x = mysqli_fetch_array($bfr0)){
if($x['tgt']==0 or $ml=='M' or $ml=='L'){$jtgt=$jtgt; $dtgt=$dtgt;}else{$jtgt++; $dtgt+= $x['tgt'];}
if($x['act']==0 or $ml=='M' or $ml=='L'){$jact=$jact; $dact=$dact;}else{$jact++; $dact+= $x['act'];} } }
if($jtgt==0 or $dtgt==0){$sdtgt=0;}else{$sdtgt = round($dtgt,0)/$jtgt;}
if($jact==0 or $dact==0){$sdact=0;}else{$sdact = round($dact,0)/$jact;}
if($sdtgt==0 or $sdact==0 or $sdact>$sdtgt){$sdbdn=0;}else{$sdbdn=$sdtgt-$sdact;}
if($sdtgt==0 or $sdbdn==0){$sdper=0;}else{$sdper = ($sdbdn/$sdtgt)*100;}
//if($sdact==0 or $sdtgt==0){$sdper=0;}else{$sdper = ($sdact/$sdtgt)*100;}
//==================================================================== SDBL
$sltgt=$slact=$tgtjbl=$actjbl=0;
if($sdtgt==0){$tgtjbi=0;}else{$tgtjbi=1;} if($sdact==0){$actjbl=0;}else{$actjbl=1;}
if($bln1==1){$bln3=1;}else{$bln3=$bln1-1;}
for($ns=1; $ns<=$bln3;$ns++){ $bln='b'.$ns;
$rf = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='UNOP' and ".$sket." THEN $bln ELSE 0 END) AS tgt,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='UNOP' and ".$sket." THEN $bln ELSE 0 END) AS act
						FROM db_trs_bln ");	
while ($r = mysqli_fetch_array($rf)){
if($r['tgt']==0){$tgtjbl=$tgtjbl; $sltgt=$sltgt;}else{$tgtjbl++; $sltgt+=$r['tgt'];} 
if($r['act']==0){$actjbl=$actjbl; $slact=$slact;}else{$actjbl++; $slact+=$r['act'];}  }  }

if($sltgt+$sdtgt==0){$sbtgt=0;}else{$sbtgt=($sltgt+$sdtgt)/($tgtjbi+$tgtjbl);} 
if($slact+$sdact==0){$sbact=0;}else{$sbact=($slact+$sdact)/($actjbi+$actjbl);}
//if($sltgt+$sdtgt==0 or $slact+$sdact==0){$sbbdn=0;}else{$sbbdn=($sltgt+$sdtgt)-($slact+$sdact);}
if($sbtgt==0 or $sbact==0 or $sbact>$sbtgt){$sbbdn=0;}else{$sbbdn=$sbtgt-$sbact;}
if($sbtgt==0 or $sbbdn==0){$sbper=0;}else{$sbper=($sbbdn/$sbtgt)*100;}
//if($sbtgt==0 or $sbact==0){$sbper=0;}else{$sbper=($sbact/$sbtgt)*100;}
//====================================================================
$harian = array();
if($w0<=15){$wa=1; $wb=15;}else{$wa=1; $wb=$w0;}
for($ms=$wa; $ms<=$wb;$ms++){ $tgl='tgl'.$ms; 
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
$rh = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Target' and id_detail='UNOP' and ".$sket." THEN $tgl ELSE 0 END) AS tgt,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='UNOP' and ".$sket." THEN $tgl ELSE 0 END) AS act
						FROM db_trs_harian ");	
while ($c = mysqli_fetch_array($rh)){$tgt=round($c['tgt'],0); $act=round($c['act'],0); }
if($act>$tgt){$mr=''; $bdn=0;}else{$mr='#F00'; $bdn=$tgt-$act;}
if($bdn==0 or $tgt==0){$per=0;}else{$per=($bdn/$tgt)*100;}
//if($act==0 or $tgt==0){$per=0;}else{$per=($act/$tgt)*100;}
if($ml=='M' or $ml=='L'){$tgt=$act=$bdn=$per=0; }else{$tgt=$tgt; $act=$act; $bdn=$bdn; $per=$per;}
array_push($harian, array("tgt" => $tgt, "act" => $act, "bdn" => $bdn, "per" => $per, "mr"=>$mr)); }
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';} ?>

<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($region) ?></td>
<td class="str" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Pop</td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tgt1==0){echo '';}else{echo str_replace($tt,$km,$tgt1);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tgt2==0){echo '';}else{echo str_replace($tt,$km,$tgt2);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tgt3==0){echo '';}else{echo str_replace($tt,$km,$tgt3);} ?></td>
<?php foreach ($harian as $key=>$v){ ?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($v['tgt']==0){echo '';}else{echo str_replace($tt,$km,$v['tgt']);} ?></td> 
<?php } ?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($sdtgt==0){echo '';}else{echo str_replace($tt,$km,$sdtgt);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($sbtgt==0){echo '';}else{echo str_replace($tt,$km,$sbtgt);} ?></td> 
 	  </tr>

<tr class="<?php echo $tebal ?>" style="border: 1px solid black">	
<td class="td" style="vertical-align:middle;text-align:center;color:#FFF"><?php echo uk($region) ?></td>	
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Opr</td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($act1==0){echo '';}else{echo str_replace($tt,$km,$act1);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($act2==0){echo '';}else{echo str_replace($tt,$km,$act2);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($act3==0){echo '';}else{echo str_replace($tt,$km,$act3);} ?></td>
<?php foreach ($harian as $key=>$v){ ?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($v['act']==0){echo '';}else{echo str_replace($tt,$km,$v['act']);} ?></td>
<?php } ?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($sdact==0){echo '';}else{echo str_replace($tt,$km,$sdact);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($sbact==0){echo '';}else{echo str_replace($tt,$km,$sbact);} ?></td> 
</tr>

<tr class="<?php echo $tebal ?>" style="border: 1px solid black">	
<td class="spr" style="vertical-align:middle;text-align:center;color:#FFF"><?php echo uk($region) ?></td>	
<td class="spr" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">BD</td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($bdn1==0){echo '';}else{echo str_replace($tt,$km,$bdn1);} ?></td> 
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($bdn2==0){echo '';}else{echo str_replace($tt,$km,$bdn2);} ?></td> 
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($bdn3==0){echo '';}else{echo str_replace($tt,$km,$bdn3);} ?></td>
<?php foreach ($harian as $key=>$v){ ?>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($v['bdn']==0){echo '';}else{echo str_replace($tt,$km,$v['bdn']);} ?></td>
<?php } ?>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($sdbdn==0){echo '';}else{echo str_replace($tt,$km,$sdbdn);} ?></td>
<td class="spr" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($sbbdn==0){echo '';}else{echo str_replace($tt,$km,$sbbdn);} ?></td> 
</tr>

<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="td" style="vertical-align:middle;text-align:center;color:#FFF"><?php echo uk($region) ?></td>			
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">BD (%)</td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn_trs($per1) ?>;color:<?php echo fn_font_trs($per1) ?>">
<?php if($per1==0){echo '';}else{echo round($per1,2);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn_trs($per2) ?>;color:<?php echo fn_font_trs($per2) ?>">
<?php if($per2==0){echo '';}else{echo round($per2,2);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn_trs($per3) ?>;color:<?php echo fn_font_trs($per3) ?>">
<?php if($per3==0){echo '';}else{echo round($per3,2);} ?></td>
<?php foreach ($harian as $key=>$v){ ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn_trs($v['per']) ?>;color:<?php echo fn_font_trs($v['per']) ?>">
<?php if($v['per']==0){echo '';}else{echo round($v['per'],2);} ?></td>
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn_trs($sdper) ?>;color:<?php echo fn_font_trs($sdper) ?>">
<?php if($sdper==0){echo '';}else{echo round($sdper,2);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn_trs($sbper) ?>;color:<?php echo fn_font_trs($sbper) ?>">
<?php if($sbper==0){echo '';}else{echo round($sbper,2);} ?></td> 
 	  </tr> 
<?php } ?>
 </tr>
 </tbody>
</table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>