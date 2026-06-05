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


$tawal1 = date('Y-m-01', strtotime($thn1.'-'.$bt1.'-01'));
$tahir1 = date('Y-m-t', strtotime($thn1.'-'.$bt1.'-01'));
$tawal2 = date('Y-m-01', strtotime($thn1.'-'.$bt2.'-01'));
$tahir2 = date('Y-m-t', strtotime($thn1.'-'.$bt2.'-01'));
$tawal3 = date('Y-m-01', strtotime($thn1.'-'.$bt3.'-01'));
$tahir3 = date('Y-m-t', strtotime($thn1.'-'.$bt3.'-01'));

$hk = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bt1' and ket='' THEN 1 ELSE 0 END) AS hke1,
						SUM(CASE WHEN tahun='$thn1' and periode='$bt2' and ket='' THEN 1 ELSE 0 END) AS hke2,
						SUM(CASE WHEN tahun='$thn1' and periode='$bt3' and ket='' THEN 1 ELSE 0 END) AS hke3,	
						SUM(CASE WHEN tahun='$thn1' and periode='$bt1' and ket='M' or ket='L' THEN 1 ELSE 0 END) AS ml1,
						SUM(CASE WHEN tahun='$thn1' and periode='$bt2' and ket='M' or ket='L' THEN 1 ELSE 0 END) AS ml2,
						SUM(CASE WHEN tahun='$thn1' and periode='$bt3' and ket='M' or ket='L' THEN 1 ELSE 0 END) AS ml3																											
                                     FROM db_tgl ");
while ($d = mysqli_fetch_array($hk)){$hke1=$d['hke1']; $hke2=$d['hke2']; $hke3=$d['hke3'];
									  $ml1=$d['ml1']; $ml2=$d['ml2']; $ml3=$d['ml3'];}
if($bln1==10){$bln_text = 'OKTOBER';}elseif($bln1==11){$bln_text = 'NOVEMBER';}elseif($bln1==12){$bln_text = 'DESEMBER';}else{$bln_text = bulan_angka($bln1);}	 
$bb = array('JAN','FEB','MAR','APR','MEI','JUN','JUL','AGT','SEP','OKT','NOV','DES');
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=HM Alat Berat.xls");
?>
<h1>HM Alat Berat</h1>             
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
if($w0<=10){$wa = 1; $wb = 10;}else{$wa = 1; $wb = $w0;}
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

if(substr($region,0,3)=='BGA' or substr($region,0,3)=='REG' or substr($region,0,3)=='Are' or substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){
	$hrt = hol_traksi($region);}else{ $hrt = 1;}
$jm2 = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and id_detail='JAAB' THEN $bln1 ELSE 0 END) AS jam,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and id_detail='JAAB' THEN $bg1 ELSE 0 END) AS jam1,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and id_detail='JAAB' THEN $bg2 ELSE 0 END) AS jam2,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and id_detail='JAAB' THEN $bg3 ELSE 0 END) AS jam3																											
                                     FROM db_traksi_target_bln ");
while ($r = mysqli_fetch_array($jm2)){$jam1 = $r['jam1']; $jam2 = $r['jam2']; $jam3 = $r['jam3']; $jam_ab = $r['jam']; }									 
//============================================
$hk = mysqli_query($conn, "SELECT 
		SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='UNOP' and (ket='RG' or ket='CT' or ket='BL' or ket='EX' or ket='BD') THEN $bg1 ELSE 0 END) AS unop1,
		SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='UNOP' and (ket='RG' or ket='CT' or ket='BL' or ket='EX' or ket='BD') THEN $bg2 ELSE 0 END) AS unop2,
		SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='UNOP' and (ket='RG' or ket='CT' or ket='BL' or ket='EX' or ket='BD') THEN $bg3 ELSE 0 END) AS unop3,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='HMAB' THEN $bg1 ELSE 0 END) AS act1,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='HMAB' THEN $bg2 ELSE 0 END) AS act2,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='HMAB' THEN $bg3 ELSE 0 END) AS act3,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and id_detail='PPMT' and status='Aktual' and ket='GS' THEN $bg1 ELSE 0 END) AS gs1,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and id_detail='UNOP' and status='Aktual' and 
						(ket='RG' or ket='CT' or ket='BL' or ket='EX' or ket='BD') THEN $bg1 ELSE 0 END) AS tt1,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and id_detail='PPMT' and status='Aktual' and ket='GS' THEN $bg2 ELSE 0 END) AS gs2,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and id_detail='UNOP' and status='Aktual' and 
						(ket='RG' or ket='CT' or ket='BL' or ket='EX' or ket='BD') THEN $bg2 ELSE 0 END) AS tt2,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and id_detail='PPMT' and status='Aktual' and ket='GS' THEN $bg3 ELSE 0 END) AS gs3,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and id_detail='UNOP' and status='Aktual' and 
						(ket='RG' or ket='CT' or ket='BL' or ket='EX' or ket='BD') THEN $bg3 ELSE 0 END) AS tt3																												
                                     FROM db_trs_bln ");
while ($c = mysqli_fetch_array($hk)){
	$act1=$c['act1']; $act2=$c['act2']; $act3=$c['act3'];
	$tgt1=((($c['unop1'])*$jam1)/$hrt)*$hke1; $ttl1 = $c['tt1']; $gs1 = $c['gs1'];
	$tgt2=((($c['unop2'])*$jam2)/$hrt)*$hke2; $ttl2 = $c['tt2']; $gs2 = $c['gs2'];
	$tgt3=((($c['unop3'])*$jam3)/$hrt)*$hke3; $ttl3 = $c['tt3']; $gs3 = $c['gs3'];
}							 	
if($tgt1==0 or $act1==0){$per1=0;}else{$per1=($act1/$tgt1)*100;}
if($tgt2==0 or $act2==0){$per2=0;}else{$per2=($act2/$tgt2)*100;}
if($tgt3==0 or $act3==0){$per3=0;}else{$per3=($act3/$tgt3)*100;}
//----------------------------------------------------------------- SDI				
$j1=$j2=$tgtshi=$actshi=0;
for($ns=1; $ns<=$w0;$ns++){ $tgl='tgl'.$ns;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ns' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml=$fr['ket']; }
$dbl2 = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and id_detail='HMAB' and status='Aktual' THEN $tgl ELSE 0 END) AS act,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and id_detail='PPMT' and status='Aktual' and ket='GS' THEN $tgl ELSE 0 END) AS hmgs,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and id_detail='UNOP' and status='Aktual' and 
						(ket='RG' or ket='CT' or ket='BL' or ket='EX' or ket='BD') THEN $tgl ELSE 0 END) AS hmtt
						FROM db_trs_harian ");		
while ($c = mysqli_fetch_array($dbl2)){
if($c['act']==0 or $ml=='M' or $ml=='L'){$j1=$j1; $actshi=$actshi;}else{$j1++; $actshi+=$c['act'];} 
if(($c['hmtt']-$c['hmgs'])==0 or $ml=='M' or $ml=='L'){$j2=$j2; $tgtshi=$tgtshi;}else{$j2++; $tgtshi+=(($c['hmtt']-$c['hmgs'])*$jam_ab)/$hrt;}  }  }
if($actshi==0 or $tgtshi==0){$pershi=0;}else{$pershi=($actshi/$tgtshi)*100;}
//----------------------------------------------------------------- SBI
	if($tgtsbl+$tgtshi==0){$tgtsbi=0;}else{$tgtsbi=($tgtsbl+$tgtshi);}
	if($actsbl+$actshi==0){$actsbi=0;}else{$actsbi=($actsbl+$actshi);}
	if($tgtsbi==0 or $actsbi==0){$persbi=0;}else{$persbi=($actsbi/$tgtsbi)*100;}
//-----------------------------------------------------------------
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';} ?>

<?php $harian = array();
if($w0<=10){$wa = 1; $wb = 10;}else{$wa = 1; $wb = $w0;}
for($ms=$wa; $ms<=$wb;$ms++){ $hr = 'tgl'.$ms;
$lyn = mysqli_query($conn, "SELECT 
 SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and id_detail='HMAB' and status='Aktual' THEN $hr ELSE 0 END) AS hm,
 SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and id_detail='PPMT' and status='Aktual' and ket='GS' THEN $hr ELSE 0 END) AS gs,
 SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and id_detail='UNOP' and status='Aktual' and 
 (ket='RG' or ket='CT' or ket='BL' or ket='EX' or ket='BD') THEN $hr ELSE 0 END) AS tt	FROM db_trs_harian ");	
while ($y = mysqli_fetch_array($lyn)){$gsact=$y['gs']; $hmttl=$y['tt']; $hmact=$y['hm'];} 
$hmtgt = (($hmttl-$gsact)*$jam_ab)/$hrt;
if($hmact==0 or $hmtgt==0){$hmper=0;}else{$hmper=($hmact/$hmtgt)*100;}							
array_push($harian, array("hmtgt" => $hmtgt, "hmact" => $hmact, "hmper" => $hmper )); } //end tgl
?>

<tr class="<?php echo $tebal ?>" style="border: 1px solid black">	
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>" ><?php echo uk($region) ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Target</td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($tgt1==0){echo '';}else{echo str_replace($tt,$km,$tgt1);} //'(( ('.$ttl1.'-'.$gs1.')*'.$jam1.')/'.$hrt.')*'.$hke1 ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($tgt2==0){echo '';}else{echo str_replace($tt,$km,$tgt2);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($tgt3==0){echo '';}else{echo str_replace($tt,$km,$tgt3);} ?></td>
<?php foreach ($harian as $key=>$v){ ?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($v['hmtgt']==0){echo '';}else{echo str_replace($tt,$km,$v['hmtgt']);} ?></td> 
<?php } ?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tgtshi==0){echo '';}else{echo str_replace($tt,$km,$tgtshi);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tgtsbi==0){echo '';}else{echo str_replace($tt,$km,$tgtsbi);} ?></td> 
 
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">	
<td class="str" style="text-align:center;color:#FFF"><?php echo uk($region) ?></td>
<td class="str" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Aktual</td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($act1==0){echo '';}else{echo str_replace($tt,$km,$act1);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($act2==0){echo '';}else{echo str_replace($tt,$km,$act2);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($act3==0){echo '';}else{echo str_replace($tt,$km,$act3);} ?></td>
<?php foreach ($harian as $key=>$v){ ?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($v['hmact']==0){echo '';}else{echo str_replace($tt,$km,$v['hmact']);} ?></td> 
<?php } ?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($actshi==0){echo '';}else{echo str_replace($tt,$km,$actshi);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($actsbi==0){echo '';}else{echo str_replace($tt,$km,$actsbi);} ?></td> 

<tr class="<?php echo $tebal ?>" style="border: 1px solid black">	
<td class="td" style="text-align:center;color:#FFF"><?php echo uk($region) ?></td>		
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Var %</td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($per1) ?>;color:<?php echo fn_font($per1) ?>">
<?php if($per1==0){echo '';}else{echo ribu($per1,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($per2) ?>;color:<?php echo fn_font($per2) ?>">
<?php if($per2==0){echo '';}else{echo ribu($per2,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($per3) ?>;color:<?php echo fn_font($per3) ?>">
<?php if($per3==0){echo '';}else{echo ribu($per3,0);} ?></td>
<?php foreach ($harian as $key=>$v){ ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($v['hmper']) ?>;color:<?php echo fn_font($v['hmper']) ?>">
<?php if($v['hmper']==0){echo '';}else{echo ribu($v['hmper'],0);} ?></td>
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($pershi) ?>;color:<?php echo fn_font($pershi) ?>">
<?php if($pershi==0){echo '';}else{echo ribu($pershi,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($persbi) ?>;color:<?php echo fn_font($persbi) ?>">
<?php if($persbi==0){echo '';}else{echo ribu($persbi,0);} ?></td> 
 	  </tr>
<?php } ?>
 </tr>
 </tbody>
</table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>