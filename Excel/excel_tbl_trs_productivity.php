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
//$sebulan = sbln($w0);
$sebulan = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26+tgl27+tgl28+tgl29+tgl30+tgl31';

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

//========================================FORMULASI DATA
$data1 = array(); $no = 0;
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where rank='LOK' or rank='REG' or rank='TRAKSI' order by reg,data_order ");	}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or rank='REG' or rank='TRAKSI' order by reg,nama_region "); }elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or  kelompok='$pu' and rank='TRAKSI' ");}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or ar='$pu' and rank='TRAKSI' ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu'  ");	}
while ($tp = mysqli_fetch_array($rg)){  $region = $tp['nama_region']; $no++; 
$tsum = tsum($region);

$ly = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and id_detail='ATBI' THEN $bg1 ELSE 0 END) AS pbg1,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and id_detail='ATBI' THEN $bg2 ELSE 0 END) AS pbg2,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and id_detail='ATBI' THEN $bg3 ELSE 0 END) AS pbg3,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and id_detail='RTBI' THEN $bg1 ELSE 0 END) AS rit1,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and id_detail='RTBI' THEN $bg2 ELSE 0 END) AS rit2,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and id_detail='RTBI' THEN $bg3 ELSE 0 END) AS rit3,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and id_detail='ATBI' THEN $sbl ELSE 0 END) AS tonsl,	
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and id_detail='RTBI' THEN $sbl ELSE 0 END) AS ritsl,	
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='AJJK' THEN $bg1 ELSE 0 END) AS ly11,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='AJJK' THEN $bg2 ELSE 0 END) AS ly12,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='AJJK' THEN $bg3 ELSE 0 END) AS ly13,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='AKLN' THEN $bg1 ELSE 0 END) AS ly21,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='AKLN' THEN $bg2 ELSE 0 END) AS ly22,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='AKLN' THEN $bg3 ELSE 0 END) AS ly23,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='AJJK' THEN $sbl ELSE 0 END) AS slb1,
						SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='AKLN' THEN $sbl ELSE 0 END) AS slb2		
                                     FROM db_trs_bln ");									 
while ($x2 = mysqli_fetch_array($ly)){
$avn1=$x2['pbg1']; $avn2=$x2['pbg2']; $avn3=$x2['pbg3']; $tonsl=$x2['tonsl'];
$rit1=$x2['rit1']; $rit2=$x2['rit2']; $rit3=$x2['rit3']; $ritsl=$x2['ritsl'];	
	$ly11=$x2['ly11']; $ly12=$x2['ly12']; $ly13=$x2['ly13'];
	$ly21=$x2['ly21']; $ly22=$x2['ly22']; $ly23=$x2['ly23'];
	$lynsbl = $x2['slb1']+$x2['slb2'];  }

$ar2 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='AJJK' THEN $tsdhi ELSE 0 END) AS sly1,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='AKLN' THEN $tsdhi ELSE 0 END) AS sly2 FROM db_trs_harian ");
while ($y1 = mysqli_fetch_array($ar2)){ $lynshi = $y1['sly1']+$y1['sly2']; }

$hb2 = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and id_detail='ATBI' THEN $tsdhi ELSE 0 END) AS tonsd,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and id_detail='RTBI' THEN $tsdhi ELSE 0 END) AS ritsd										
                                     FROM db_trs_tbsint_harian ");									 								 
while ($x1 = mysqli_fetch_array($hb2)){ $tbsshi=$x1['tonsd'];$ritshi=$x1['ritsd']; }
$ritsbi=$ritsl+$ritshi;	
$tbssbi=$tonsl+$tbsshi;

if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
if($avn1==0 or $rit1==0){$ton_un1=0;}else{$ton_un1=$avn1/$rit1;}
if($avn2==0 or $rit2==0){$ton_un2=0;}else{$ton_un2=$avn2/$rit2;}
if($avn3==0 or $rit3==0){$ton_un3=0;}else{$ton_un3=$avn3/$rit3;}
if($tbsshi==0 or $ritshi==0){$ton_unsd=0;}else{$ton_unsd=$tbsshi/$ritshi;}
if($tbssbi==0 or $ritsbi==0){$ton_unsb=0;}else{$ton_unsb=$tbssbi/$ritsbi;}

if($ton_un1>0 and $ton_un1<6.5){$bgr1=$merah; $fnr1=$putih;}elseif($ton_un1>=6.5){$bgr1=$hijau; $fnr1=$hitam;}else{$bgr1=''; $fnr1='';} 
if($ton_un2>0 and $ton_un2<6.5){$bgr2=$merah; $fnr2=$putih;}elseif($ton_un2>=6.5){$bgr2=$hijau; $fnr2=$hitam;}else{$bgr2=''; $fnr2='';} 
if($ton_un3>0 and $ton_un3<6.5){$bgr3=$merah; $fnr3=$putih;}elseif($ton_un3>=6.5){$bgr3=$hijau; $fnr3=$hitam;}else{$bgr3=''; $fnr3='';} 
if($ton_unsd>0 and $ton_unsd<6.5){$bgsd=$merah; $fnsd=$putih;}elseif($ton_unsd>=6.5){$bgsd=$hijau; $fnsd=$hitam;}else{$bgsd=''; $fnsd='';} 
if($ton_unsb>0 and $ton_unsb<6.5){$bgsb=$merah; $fnsb=$putih;}elseif($ton_unsb>=6.5){$bgsb=$hijau; $fnsb=$hitam;}else{$bgsb=''; $fnsb='';} 

array_push($data1, array("un" => $region, "bb" => $bb, "tebal" => $tebal, 
						 "ton_tbs1" => $avn1, "ton_tbs2" => $avn2, "ton_tbs3" => $avn3, 
						 "ton_lyn1" => $ly11+$ly21, "ton_lyn2" => $ly12+$ly22, "ton_lyn3" => $ly13+$ly23,
						 "ton_ttl1" => $avn1+$ly11+$ly21, "ton_ttl2" => $avn2+$ly12+$ly22, "ton_ttl3" => $avn3+$ly13+$ly23,
						 "tbs_rit1" => $rit1, "tbs_rit2" => $rit2, "tbs_rit3" => $rit3, 
						 'fn1'=>$fnr1, 'bg1'=>$bgr1, 'fn2'=>$fnr2, 'bg2'=>$bgr2, 'fn3'=>$fnr3, 'bg3'=>$bgr3,
						 "ton_un1" => $ton_un1, "ton_un2" => $ton_un2, "ton_un3" => $ton_un3, "ton_unsd" => $ton_unsd, "ton_unsb" => $ton_unsb, 
						 "tbssd" => $tbsshi, "tbssb" => $tbssbi, "ritsd" => $ritshi, "ritsb" => $ritsbi, 'fnsd'=>$fnsd, 'bgsd'=>$bgsd, 'fnsb'=>$fnsb, 'bgsb'=>$bgsb,
						 "lynsd" => $lynshi, "lynsb" => $lynsbl+$lynshi, "tonsd" => $tbsshi+$lynshi, "tonsb" => $tbssbi+$lynsbl+$lynshi )); }

if($w0<=10){$wa=1; $wb=10;}else{$wa=1; $wb=$w0;}
if($bln1==10){$bln_text = 'OKTOBER';}elseif($bln1==11){$bln_text = 'NOVEMBER';}elseif($bln1==12){$bln_text = 'DESEMBER';}else{$bln_text = bulan_angka($bln1);}	 
$bb = array('JAN','FEB','MAR','APR','MEI','JUN','JUL','AGT','SEP','OKT','NOV','DES');
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Productivity DT.xls");
?>
<h1>Productivity DT</h1>             
Periode : <?php echo $bln_text.' '.$thn1; ?>

<table cellpadding="0" cellspacing="0" border="1" class="display" id="example">
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black;background:#06F;color:#FFF">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Unit</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="2">Uraian</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="2">Target</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="3">Historis Bulanan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="<?php echo $wb ?>">Historis Pertanggal Bulan Ini</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2">Rekap</th>
</tr>
<tr class="text-white bg-primary" style="border: 1px solid black;background:#06F;color:#FFF">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg1)-1] ?></th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg2)-1] ?></th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg3)-1] ?></th>
<?php

for($ms=$wa; $ms<=$wb;$ms++){$hari = $thn1.'-'.$bln1.'-'.$ms;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='';}else{$tm=''; $tm2='';}
echo '<th class="bg-primary" style="vertical-align:middle;color:'.$tm.';background:'.$tm2.';text-align:center">'.hari($hari).'<br><strong>'.$ms.'</strong></th>'; } ?>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">sdHi</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">sdBi</th>
</thead>
<tbody>							

<?php foreach ($data1 as $key=>$d){ ?>
<tr class="<?php echo $d['tebal'] ?>" style="border: 1px solid black">	
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>" ><?php echo uk($d['un']) ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>">Total</td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>"></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['ton_ttl1']==0){echo '';}else{echo str_replace($tt,$km,$d['ton_ttl1']);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['ton_ttl2']==0){echo '';}else{echo str_replace($tt,$km,$d['ton_ttl2']);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['ton_ttl3']==0){echo '';}else{echo str_replace($tt,$km,$d['ton_ttl3']);} ?></td>
<?php $lsum = tsum($d['un']);
if($w0<=10){$wa=1; $wb=10;}else{$wa=1; $wb=$w0;}
for($ms=$wa; $ms<=$wb;$ms++){ $tgl = 'tgl'.$ms; 
$prd = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$lsum." and id_detail='ATBI' THEN $tgl ELSE 0 END) AS netto,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$lsum." and id_detail='RTBI' THEN $tgl ELSE 0 END) AS rit 
						FROM db_trs_tbsint_harian " );
while ($y2 = mysqli_fetch_array($prd)){ $prds = $y2['netto']; $rit = $y2['rit']; } 
if($prds==0 or $rit==0){$ton_un = 0;}else{$ton_un = $prds/$rit;}
$lyn = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$lsum." and status='Aktual' and id_detail='AJJK' THEN $tgl ELSE 0 END) AS ajjk,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$lsum." and status='Aktual' and id_detail='AKLN' THEN $tgl ELSE 0 END) AS akln						
                        FROM db_trs_harian ");	
while ($y3 = mysqli_fetch_array($lyn)){ $ajjk = $y3['ajjk'];  $akln = $y3['akln'];} ?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($prds+$ajjk+$akln==0){echo '';}else{echo str_replace($tt,$km,$prds+$ajjk+$akln);} ?></td> 
<?php } ?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['tonsd']==0){echo '';}else{echo str_replace($tt,$km,$d['tonsd']);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['tonsb']==0){echo '';}else{echo str_replace($tt,$km,$d['tonsb']);} ?></td> 
 
<tr class="<?php echo $d['tebal'] ?>" style="border: 1px solid black">	
<td class="td" style="text-align:center;color:#FFF"><?php echo uk($d['un']) ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>">TBS</td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>"></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['ton_tbs1']==0){echo '';}else{echo str_replace($tt,$km,$d['ton_tbs1']);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['ton_tbs2']==0){echo '';}else{echo str_replace($tt,$km,$d['ton_tbs2']);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['ton_tbs3']==0){echo '';}else{echo str_replace($tt,$km,$d['ton_tbs3']);} ?></td>
<?php $lsum = tsum($d['un']);
if($w0<=10){$wa=1; $wb=10;}else{$wa=1; $wb=$w0;}
for($ms=$wa; $ms<=$wb;$ms++){$tgl = 'tgl'.$ms;
$prd = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$lsum." and id_detail='ATBI' THEN $tgl ELSE 0 END) AS netto FROM db_trs_tbsint_harian " );
while ($y2 = mysqli_fetch_array($prd)){ $prds = $y2['netto']; }  ?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($prds==0){echo '';}else{echo str_replace($tt,$km,$prds);} ?></td> 
<?php } ?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['tbssd']==0){echo '';}else{echo str_replace($tt,$km,$d['tbssd']);} ?></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['tbssb']==0){echo '';}else{echo str_replace($tt,$km,$d['tbssb']);} ?></td> 

<tr class="<?php echo $d['tebal'] ?>" style="border: 1px solid black">	
<td class="td" style="text-align:center;color:#FFF"><?php echo uk($d['un']) ?></td>		
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>">Lain2</td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>"></td>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['ton_lyn1']==0){echo '';}else{echo str_replace($tt,$km,$d['ton_lyn1']);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['ton_lyn2']==0){echo '';}else{echo str_replace($tt,$km,$d['ton_lyn2']);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['ton_lyn3']==0){echo '';}else{echo str_replace($tt,$km,$d['ton_lyn3']);} ?></td>
<?php $lsum = tsum($d['un']);
if($w0<=10){$wa=1; $wb=10;}else{$wa=1; $wb=$w0;}
for($ms=$wa; $ms<=$wb;$ms++){ $tgl = 'tgl'.$ms;
$lyn = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$lsum." and status='Aktual' and id_detail='AJJK' THEN $tgl ELSE 0 END) AS ajjk,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$lsum." and status='Aktual' and id_detail='AKLN' THEN $tgl ELSE 0 END) AS akln						
                                     FROM db_trs_harian ");	
while ($y3 = mysqli_fetch_array($lyn)){ $ajjk = $y3['ajjk'];  $akln = $y3['akln'];} ?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($ajjk+$akln==0){echo '';}else{echo str_replace($tt,$km,$ajjk+$akln);} ?></td> 
<?php } ?>
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['lynsd']==0){echo '';}else{echo str_replace($tt,$km,$d['lynsd']);} ?></td> 
<td class="str" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['lynsb']==0){echo '';}else{echo str_replace($tt,$km,$d['lynsb']);} ?></td> 
 	  </tr>
<?php } 	?>
 </tr>
 </tbody>
</table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>