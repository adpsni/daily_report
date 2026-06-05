<?php if(isset($_GET['c'])==1){include 'conn.php'; }else{include 'index.php';}  include 'fungsi.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    	</script>  ';
$time_sekarang = time();	     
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
 ?>
<script src="../select2/jquery.min.js"></script>
<link rel="stylesheet" href="../select2/select2.min.css">
<script src="../select2/select2.min.js"></script>  
<main id="main" class="main">
<div class="pagetitle">
<?php 
$nf = str_replace("/daily_report/data/","",$_SERVER['PHP_SELF']);
$nf2 = str_replace(".php","",$nf);
$sld = mysqli_query($conn, "SELECT * FROM db_menu where file_link='$nf2' ");
while ($sl = mysqli_fetch_array($sld)){ $hrdku = $sl['head']; }
if(isset($_GET['c'])==1){ 
include 'slide_war_room.php'; 
echo ' 
<h1 style="font-family:Bernard MT Condensed; text-align:center">
<button class="btn btn-info" onclick="plus()"><i class="bi bi-zoom-in"></i> +</button>
 '.$hrdku.'
<button class="btn btn-info" onclick="minus()"><i class="bi bi-zoom-out"></i> --</button> </h1>';
}else{
echo '<h1>'.$hrdku.'</h1>'; } ?>
</div>

<?php if(isset($_GET['c'])==1){ }else{?>
<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Unit  </span>
                    <select name="pu" id="pu" class="form-select" style="width:75%">
                    <option value="<?php echo $pu ?>"  selected><?php echo uk($pu) ?></option>
                    <?php if($user_name=='Administrator' or $user_name=='Admin'){
                    $q2 = mysqli_query($conn,"select * from db_region where em='BGA' or em='REGION' or em='TRAKSI' ");
                    }elseif(substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
                    $q2 = mysqli_query($conn,"select * from db_region where (lokasi='$user_name' and (rank='LOK' or rank='REG' or rank='AREA' or rank='TRAKSI' )) ");
                    }elseif(substr($user_name,0,3)=='REG'){
                    $q2 = mysqli_query($conn,"select * from db_region where (rg='$user_name' and (rank='REG' or rank='AREA' or rank='TRAKSI' )) ");
                    }elseif(substr($user_name,0,3)=='Are'){
                    $q2 = mysqli_query($conn,"select * from db_region where (ar='$user_name' and (rank='AREA' or rank='TRAKSI' )) ");}
                    while ($data = mysqli_fetch_array($q2)) {
                    if($pu == $data['nama_region']){ $f = 'disabled';}else{$f = '';}
                    echo "<option value=".$data['nama_region']." $f>".uk($data['nama_region'])."</option>"; } ?>
                    </select>                    
                  </div>
                </div>  
                                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Tgl Hi</span>
                    <input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
                  </div>
                </div>
                
                <div class="col-md-3">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Unit</span>
                    <select name="kd" id="kd" class="form-select" aria-describedby="inputGroupPrepend2">
                    <option value="<?php echo $kend ?>"  selected><?php echo uk($kend2) ?></option>
                    <option value="ALL">ALL UNIT</option>
                    <?php 
                    $q2 = mysqli_query($conn,"select * from db_trs_kel_unit ");
                    while ($data = mysqli_fetch_array($q2)) {	
                    if($kend == $data['id']){ $f = 'disabled';}else{$f = '';}
                    echo "<option value=".$data['id']." $f>".$data['kelompok']."</option>";  } ?>
                    </select>                    
                   </div>
                </div> 
                
                <div class="col-2">
                  <button type="submit" class="btn btn-primary">Kalkulasi</button>
                </div>
                
              </form>
</div></div> 
<?php } ?>  
<link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css"/>
<script type="text/javascript" src="DataTables/datatables.min.js"></script>  
                                           
<style>
.table-responsive>.fixed-column {
    position: absolute;
    display: inline-block;
    width: auto;
    border-right: 1px solid #ddd;
    background:#FFF;}
@media(min-width:768px) {
    .table-responsive>.fixed-column {
        display: none; } }

.table-responsive2>.fixed-column {
    position: absolute;
    display: inline-block;
    width: auto;
    border-right: 1px solid #ddd;
    background:#FFF;}
@media(min-width:768px) {
    .table-responsive2>.fixed-column {
        display: none; } }		
</style>
                                       
<section class="section">
<div class="row">
<div class="col-lg-6">
<div class="card">
<div class="card-body">
<h5><u>Monitoring Harian Preventive Maintenance (unit)</u> </h5>
<div id="Grafik-Pm" style="max-width: 100%; margin: 0px auto;"></div>
<br>
<div class="table-responsive">        
<!--<table id="example2" class=" compact table-bordered" width="100%"> -->
<table id="<?php if(isset($_GET['c'])==1){ echo 'no';}else{ echo 'example2';} ?>" class="table-hover table-bordered" width="100%">
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Unit</th>
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center;" rowspan="2">Uraian</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="3">Historis Bulanan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="5">Historis Pertanggal Bulan Ini</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2">Rekap</th>
</tr>
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo tbln($bg1) ?></th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo tbln($bg2) ?></th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo tbln($bg3) ?></th>
<?php
if($w0<=5){$wa = 1; $wb = 5;}else{$wa = $w0-4; $wb = $w0;}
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
$rg = mysqli_query($conn, "SELECT * FROM db_region where rank='LOK' or rank='REG' or rank='TRAKSI' order by reg,data_order ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or rank='REG' or rank='TRAKSI' order by reg,nama_region "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or  kelompok='$pu' and rank='TRAKSI' ");
}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or ar='$pu' and rank='TRAKSI' ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu'  ");	}
while ($tp = mysqli_fetch_array($rg)){  $region = $tp['nama_region']; $no++; 
$tsum = tsum($region);
//PPMT = PM | UNOP = UNIT OPERASI
$hb = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='PPMT' and ".$sket." THEN $bg1 ELSE 0 END) AS tgt1,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='PPMT' and ".$sket." THEN $bg2 ELSE 0 END) AS tgt2,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='PPMT' and ".$sket." THEN $bg3 ELSE 0 END) AS tgt3,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='PPMT' and ".$sket." THEN $bg1 ELSE 0 END) AS act1,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='PPMT' and ".$sket." THEN $bg2 ELSE 0 END) AS act2,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='PPMT' and ".$sket." THEN $bg3 ELSE 0 END) AS act3
						FROM db_trs_bln ");
								 
while ($x1 = mysqli_fetch_array($hb)){
	$tgt1=round($x1['tgt1'],0); $tgt2=round($x1['tgt2'],0); $tgt3=round($x1['tgt3'],0);
	$act1=round($x1['act1'],0); $act2=round($x1['act2'],0); $act3=round($x1['act3'],0); }
if($act1==0 or $tgt1==0){$per1='';}else{$per1=($act1/$tgt1)*100;}
if($act2==0 or $tgt2==0){$per2='';}else{$per2=($act2/$tgt2)*100;}
if($act3==0 or $tgt3==0){$per3='';}else{$per3=($act3/$tgt3)*100;}
//==================================================================== SDHI	
$dtgt=$dact=$jtgt=$jact=0;
for($ns = 1; $ns<=$w0;$ns++){$tgl = 'tgl'.$ns;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ns' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
$bfr0 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Target' and id_detail='PPMT' and ".$sket." THEN $tgl ELSE 0 END) AS tgt,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='PPMT' and ".$sket." THEN $tgl ELSE 0 END) AS act FROM db_trs_harian ");
while ($x = mysqli_fetch_array($bfr0)){
if($x['tgt']==0 or $ml=='M' or $ml=='L'){$jtgt=$jtgt; $dtgt=$dtgt;}else{$jtgt++; $dtgt+= $x['tgt'];}
if($x['act']==0 or $ml=='M' or $ml=='L'){$jact=$jact; $dact=$dact;}else{$jact++; $dact+= $x['act'];} } }
//if($jtgt==0 or $dtgt==0){$sdtgt=0;}else{$sdtgt = round($dtgt,0)/$jtgt;}
//($jact==0 or $dact==0){$sdact=0;}else{$sdact = round($dact,0)/$jact;}
//if($sdact==0 or $sdtgt==0){$sdper=0;}else{$sdper = ($sdact/$sdtgt)*100;}
if($dact==0 or $dtgt==0){$dper=0;}else{$dper = ($dact/$dtgt)*100;}
//==================================================================== SDBL
$sltgt=$slact=$tgtjbl=$actjbl=0;
if($sdtgt==0){$tgtjbi=0;}else{$tgtjbi=1;} if($sdact==0){$actjbl=0;}else{$actjbl=1;}
if($bln1==1){$bln3=1;}else{$bln3=$bln1-1;}
for($ns=1; $ns<=$bln3;$ns++){ $bln='b'.$ns;
$rf = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='PPMT' and ".$sket." THEN $bln ELSE 0 END) AS tgt,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='PPMT' and ".$sket." THEN $bln ELSE 0 END) AS act
						FROM db_trs_bln ");	
while ($r = mysqli_fetch_array($rf)){
if($r['tgt']==0){$tgtjbl=$tgtjbl; $sltgt=$sltgt;}else{$tgtjbl++; $sltgt+=$r['tgt'];} 
if($r['act']==0){$actjbl=$actjbl; $slact=$slact;}else{$actjbl++; $slact+=$r['act'];}  }  }
//if($sltgt+$sdtgt==0){$sbtgt=0;}else{$sbtgt=($sltgt+$sdtgt)/($tgtjbi+$tgtjbl);} 
//if($slact+$sdact==0){$sbact=0;}else{$sbact=($slact+$sdact)/($actjbi+$actjbl); }
//if($sbtgt==0 or $sbact==0){$sbper=0;}else{$sbper=($sbact/$sbtgt)*100;}

if($sltgt+$dtgt==0){$btgt=0;}else{$btgt=($sltgt+$dtgt);} 
if($slact+$dact==0){$bact=0;}else{$bact=($slact+$dact); }
if($btgt==0 or $bact==0){$bper=0;}else{$bper=($bact/$btgt)*100;}
//====================================================================
$harian = array();
if($w0<=5){$wa=1; $wb=5;}else{$wa=$w0-4; $wb=$w0;}
for($ms=$wa; $ms<=$wb;$ms++){ $tgl='tgl'.$ms; 
$rh = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Target' and id_detail='PPMT' and ".$sket." THEN $tgl ELSE 0 END) AS tgt,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='PPMT' and ".$sket." THEN $tgl ELSE 0 END) AS act
						FROM db_trs_harian ");	
while ($c = mysqli_fetch_array($rh)){$tgt=round($c['tgt'],0); $act=round($c['act'],0); }
if($act>$tgt){$mr='';}else{$mr='#F00';}
if($act==0 or $tgt==0){$per=0;}else{$per=($act/$tgt)*100;}
array_push($harian, array("tgt" => $tgt, "act" => $act, "bdn" => $bdn, "per" => $per, "mr"=>$mr)); }
//====================================================================
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';} ?>

<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($region) ?></td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Target</td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tgt1==0){echo '';}else{echo round($tgt1,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tgt2==0){echo '';}else{echo round($tgt2,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tgt3==0){echo '';}else{echo round($tgt3,0);} ?></td>
<?php foreach ($harian as $key=>$v){ ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($v['tgt']==0){echo '';}else{echo round($v['tgt']);} ?></td> 
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($dtgt==0){echo '';}else{echo round($dtgt,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($btgt==0){echo '';}else{echo round($btgt,0);} ?></td> 

<tr>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">	
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;color:#FFF"><?php echo uk($region) ?></td>	
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Aktual</td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($act1==0){echo '';}else{echo round($act1,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($act2==0){echo '';}else{echo round($act2,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($act3==0){echo '';}else{echo round($act3,0);} ?></td>
<?php foreach ($harian as $key=>$v){ ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($v['act']==0){echo '';}else{echo $v['act'];} ?></td> 
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($dact==0){echo '';}else{echo round($dact,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($bact==0){echo '';}else{echo round($bact,0);} ?></td> 

<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;color:#FFF"><?php echo uk($region) ?></td>			
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Var %</td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn(round($per1,0)) ?>;color:<?php echo fn_font(round($per1,0)) ?>">
<?php if($per1==0){echo '';}else{echo round($per1,2);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn(round($per2,0)) ?>;color:<?php echo fn_font(round($per2,0)) ?>">
<?php if($per2==0){echo '';}else{echo round($per2,2);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn(round($per3,0)) ?>;color:<?php echo fn_font(round($per3,0)) ?>">
<?php if($per3==0){echo '';}else{echo round($per3,2);} ?></td>
<?php foreach ($harian as $key=>$v){ ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn(round($v['per'],0)) ?>;color:<?php echo fn_font(round($v['per'],0)) ?>">
<?php if($v['per']==0){echo '';}else{echo round($v['per'],2);} ?></td>
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn(round($dper,0)) ?>;color:<?php echo fn_font(round($dper,0)) ?>">
<?php if($dper==0){echo '';}else{echo round($dper,2);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn(round($bper,0)) ?>;color:<?php echo fn_font(round($bper,0)) ?>">
<?php if($bper==0){echo '';}else{echo round($bper,2);} ?></td> 
<?php } ?>
 </tr>
 </tbody>
</table>
</div>
</div></div></div>


<div class="col-lg-6">
<div class="card">
<div class="card-body">
<h5><u>Monitoring Harian Populasi & Breakdown (unit)</u> </h5>
<div id="Grafik-Bd" style="max-width: 100%; margin: 0px auto;"></div>
<br>
<div class="table-responsive2">        
<!--<table id="example4" class=" compact table-bordered" width="100%"> -->
<table id="<?php if(isset($_GET['c'])==1){ echo 'no';}else{ echo 'example4';} ?>" class="table-hover table-bordered" width="100%">
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Unit</th>
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center;" rowspan="2">Uraian</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="3">Historis Bulanan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="5">Historis Pertanggal Bulan Ini</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2">Rekap</th>
</tr>
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo tbln($bg1) ?></th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo tbln($bg2) ?></th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo tbln($bg3) ?></th>
<?php
if($w0<=5){$wa = 1; $wb = 5;}else{$wa = $w0-4; $wb = $w0;}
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
$rg = mysqli_query($conn, "SELECT * FROM db_region where rank='LOK' or rank='REG' or rank='TRAKSI' order by reg,data_order ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or rank='REG' or rank='TRAKSI' order by reg,nama_region "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or  kelompok='$pu' and rank='TRAKSI' ");
}elseif(substr($pu,0,4)=='Area'){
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
	
if($act1==0 or $tgt1==0){$bdn1='';}else{$bdn1=($tgt1-$act1);}
if($act2==0 or $tgt2==0){$bdn2='';}else{$bdn2=($tgt2-$act2);}
if($act3==0 or $tgt3==0){$bdn3='';}else{$bdn3=($tgt3-$act3);}
	if($bdn1>$tgt1 or ($bdn1+$tgt1)==0){$per1='';}else{$per1=($bdn1/$tgt1)*100;}
	if($bdn2>$tgt2 or ($bdn2+$tgt2)==0){$per2='';}else{$per2=($bdn2/$tgt2)*100;}
	if($bdn3>$tgt3 or ($bdn3+$tgt3)==0){$per3='';}else{$per3=($bdn3/$tgt3)*100;}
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
	if($sdtgt==0 or $sdact==0){$sdbdn=0;}else{$sdbdn = round($sdtgt,0)-round($sdact,0);}
	if($sdbdn==0 or $sdtgt==0){$sdper=0;}else{$sdper = ($sdbdn/$sdtgt)*100;}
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
if($slact+$sdact==0){$sbact=0;}else{$sbact=($slact+$sdact)/($actjbi+$actjbl); }
	if($sbtgt==0 or $sbact==0){$sbbdn=0;}else{$sbbdn=($sbtgt-$sbact);}
	if($sbtgt==0 or $sbbdn==0){$sbper=0;}else{$sbper=($sbbdn/$sbtgt)*100;}
//====================================================================
$harian = array();
if($w0<=5){$wa=1; $wb=5;}else{$wa=$w0-4; $wb=$w0;}
for($ms=$wa; $ms<=$wb;$ms++){ $tgl='tgl'.$ms; 
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml=$fr['ket']; }
$rh = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Target' and id_detail='UNOP' and ".$sket." THEN $tgl ELSE 0 END) AS tgt,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='UNOP' and ".$sket." THEN $tgl ELSE 0 END) AS act
						FROM db_trs_harian ");	
while ($c = mysqli_fetch_array($rh)){$tgt=round($c['tgt'],0); $act=round($c['act'],0); }
if($act>$tgt){$mr='';}else{$mr='#F00';}
if($act==0 or $tgt==0){$bdn=0;}else{$bdn=($tgt-$act);}
if($bdn==0 or $tgt==0){$per=0;}else{$per=($bdn/$tgt)*100;}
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
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Pop</td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tgt1==0){echo '';}else{echo round($tgt1,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tgt2==0){echo '';}else{echo round($tgt2,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tgt3==0){echo '';}else{echo round($tgt3,0);} ?></td>
<?php foreach ($harian as $key=>$v){ ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($v['tgt']==0){echo '';}else{echo $v['tgt'];} ?></td> 
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($sdtgt==0){echo '';}else{echo round($sdtgt,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($sbtgt==0){echo '';}else{echo round($sbtgt,0);} ?></td> 
 	  </tr>

<?php if ($no>0) { ?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">	
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;color:#FFF"><?php echo uk($region) ?></td>	
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">BD</td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($bdn1==0){echo '';}else{echo round($bdn1,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($bdn2==0){echo '';}else{echo round($bdn2,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($bdn3==0){echo '';}else{echo round($bdn3,0);} ?></td>
<?php foreach ($harian as $key=>$v){ ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($v['bdn']==0){echo '';}else{echo $v['bdn'];} ?></td>
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($sdbdn==0){echo '';}else{echo round($sdbdn,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($sbbdn==0){echo '';}else{echo round($sbbdn,0);} ?></td> 
</tr>

<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;color:#FFF"><?php echo uk($region) ?></td>			
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">BD %</td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn_trs($per1) ?>;color:<?php echo fn_font_trs($per1) ?>">
<?php if($per1==0){echo '';}else{echo round($per1,1);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn_trs($per2) ?>;color:<?php echo fn_font_trs($per2) ?>">
<?php if($per2==0){echo '';}else{echo round($per2,1);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn_trs($per3) ?>;color:<?php echo fn_font_trs($per3) ?>">
<?php if($per3==0){echo '';}else{echo round($per3,1);} ?></td>
<?php foreach ($harian as $key=>$v){ ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn_trs($v['per']) ?>;color:<?php echo fn_font_trs($v['per']) ?>">
<?php if($v['per']==0){echo '';}else{echo round($v['per'],1);} ?></td>
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn_trs($sdper) ?>;color:<?php echo fn_font_trs($sdper) ?>">
<?php if($sdper==0){echo '';}else{echo round($sdper,1);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn_trs($sbper) ?>;color:<?php echo fn_font_trs($sbper) ?>">
<?php if($sbper==0){echo '';}else{echo round($sbper,1);} ?></td> 
 	  </tr> 
<?php }

 } 	
 
 ?>
 </tr>
 </tbody>
</table>
</div>
</div></div></div>

</div></section>
<script type="text/javascript">
$(document).ready(function(){
$('#download').click(function () {
f = document.getElementById('export').value;	
if(f==''){
alert('Pilih versi Download');
}else{
var url = "../Excel/excel_tbl_pm_penc?pu=<?php echo $pu?>&pi=<?php echo $pi?>&pl=<?php echo $pl?>";	
window.location.href = url; }	
}); });
</script>

<?php
$tsum = tsum($pu);
$gpm = array(); $gbd = array();
$ttgtop = array(); $tactop = array(); $tperbd = array(); $tactbd = array();
$ttgtpm = array(); $tactpm = array(); $tperpm = array();

for($ms=1; $ms<=$wb;$ms++){ $akt = 'tgl'.$ms;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
$Crh = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Target' and id_detail='PPMT' and ".$sket." THEN $akt ELSE 0 END) AS tgt,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='PPMT' and ".$sket." THEN $akt ELSE 0 END) AS act,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='UNOP' and ".$sket." THEN $akt ELSE 0 END) AS pop,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Target' and id_detail='UNOP' and ".$sket." THEN $akt ELSE 0 END) AS top 
						FROM db_trs_harian ");		
while ($cr = mysqli_fetch_array($Crh)){
	$tgtop = $cr['top'];
	$actop = $cr['pop'];	
	$tgtpm = $cr['tgt'];
	$actpm = $cr['act']; }
	
	if($tgtop==0 or $actop==0 or $actop>$tgtop){$actbd=0;}else{$actbd=$tgtop-$actop;}
	
	if($tgtpm==0 or $actpm==0){$perpm = 0;}else{$perpm = ($actpm/$tgtpm)*100;}
	if($tgtop==0 or $actop==0){$perbd = 0;}else{$perbd = ($actbd/$tgtop)*100;}
	//if($ml=='L' or $ml=='M'){
	//	$ms=$ms; $tgtpm=''; $actpm=''; $perpm=''; $tgtop=''; $actop=''; $actbd=''; $perbd='';}else{ 
	//			$ms=$ms; $tgtpm=$tgtpm; $actpm=$actpm; $perpm=$perpm; $tgtop=$tgtop; $actop=$actop; $actbd=$actbd; $perbd=$perbd;}

	if($ml==''){
	array_push($gpm, array("tgl" => $ms, "tgt" => round($tgtpm,0), "act" => round($actpm,0) ));
	array_push($gbd, array("tgl" => $ms, "pop" => 5, "bdn" => $actbd ));
	}
		
	array_push($ttgtpm, array("x" => $ms, "y" => $tgtpm ));
	array_push($tactpm, array("x" => $ms, "y" => $actpm )); 	
	array_push($tperpm, array("x" => $ms, "y" => $perpm ));

	array_push($ttgtop, array("x" => $ms, "y" => $tgtop ));
	array_push($tactop, array("x" => $ms, "y" => $actop ));
	array_push($tactbd, array("x" => $ms, "y" => $actbd )); 	
	array_push($tperbd, array("x" => $ms, "y" => $perbd ));
	//} // end while ($cr
}
//--------------------------------------------------------------------     
 ?>
				<script>
var options = {
          series: [{
          name: 'Aktual', type: 'column',
          data: [<?php foreach($gpm as $key=>$v){echo $v['tgt'].","; } ?>] },{
          name: 'Target', type: 'area',
          data: [<?php foreach($gpm as $key=>$v){echo $v['act'].","; } ?>] }],
        chart: { height: 300, type: 'line', stacked: false, },
		toolbar: {show: false},
        stroke: { width: [0, 2],curve: 'smooth' },
		colors: ['#4154f1', '#F08080'], //#2eca6a
		grid: {yaxis: { lines: { show: false, } }, xaxis: { lines: { show: false, } } },
		legend: {position: 'top', horizontalAlign: 'left' },
        plotOptions: { bar: { columnWidth: '50%' } },
        
        fill: {
          opacity: [0.85, 0.25, 1],
          gradient: {
            inverseColors: false,
            shade: 'light',
            type: "vertical",
            opacityFrom: 0.85,
            opacityTo: 0.55,
            stops: [0, 100, 100, 100]
          }
        },
        dataLabels: { enabled: true,enabledOnSeries: [0] },		
        labels: [<?php foreach($gpm as $key=>$v){echo $v['tgl'].","; } ?>],
        markers: { size: 0},
        xaxis: {type: 'date' },
        yaxis: { title: { text: 'Unit', }, min: 0 },
        tooltip: {
          shared: true,
          intersect: false, y: {
            formatter: function (y) {
              if (typeof y !== "undefined") {
                return y + " Un"; } //y.toFixed(0)
              return y; } } }  };

        var chart = new ApexCharts(document.querySelector("#Grafik-Pm"), options);
        chart.render();
//===============================	
var options = {
          series: [{
          name: 'Target', type: 'area',
          data: [<?php foreach($gbd as $key=>$v){echo $v['pop'].","; } ?>] },{
          name: '% BD', type: 'area',
          data: [<?php foreach($gbd as $key=>$v){echo $v['bdn'].","; } ?>] }],
        chart: { height: 300, type: 'area', stacked: false, },
		toolbar: {show: false},
		colors: ['#4154f1', '#ff4000'], //#2eca6a
		grid: {yaxis: { lines: { show: false, } }, xaxis: { lines: { show: false, } } },
        stroke: { width: [2, 5],curve: 'smooth' },
		legend: {position: 'top', horizontalAlign: 'left' },
        //plotOptions: { bar: { columnWidth: '50%' } },
        
        fill: {
        opacity: [0.85, 0.25, 1],
        gradient: {inverseColors: false,shade: 'light',type: "vertical", opacityFrom: 0.85,opacityTo: 0.55,stops: [0, 90, 100, 100]} },
		dataLabels: { enabled: true,enabledOnSeries: [1] },
        labels: [<?php foreach($gbd as $key=>$v){echo $v['tgl'].","; } ?>],
        markers: { size: 0},
        xaxis: {type: 'date' },
        yaxis: { title: { text: ' Persen (%)', }, min: 0 },
        tooltip: {
          shared: true,
          intersect: false, y: {
            formatter: function (y) {
              if (typeof y !== "undefined") {
                return y + " %"; }
              return y; } } }  };

        var chart = new ApexCharts(document.querySelector("#Grafik-Bd"), options);
        chart.render();							
//==================				
                    document.addEventListener("DOMContentLoaded", () => {
                      new ApexCharts(document.querySelector("#Grafik-Pm2"), {
                        series: [{
                          name: 'Target',
                          data: [<?php foreach($gpm as $key=>$v){echo $v['tgt'].","; } ?>],
                        }, {
                          name: 'Aktual',
                          data: [<?php foreach($gpm as $key=>$v){echo $v['act'].","; } ?>]
                        }],
                        chart: {
                        height: 300, type: 'area', toolbar: {  show: false   }, },
                        markers: { size: 5 },
                        colors: ['#F08080', '#4154f1'], //#2eca6a
                        fill: {
                          type: "gradient",
                          gradient: { shadeIntensity: 1, opacityFrom: 0.3, opacityTo: 0.4, stops: [0, 90, 100] }},
                        dataLabels: { enabled: true },
                        stroke: { curve: 'smooth', width: 4 },
						legend: {position: 'top', horizontalAlign: 'left' },
                        xaxis: {		
                          type: 'date',
                          categories: [<?php foreach($gpm as $key=>$v){echo $v['tgl'].","; } ?>] },
                        tooltip: { x: { format: 'dd' }, }
                      }).render();
                    });
                  </script>

				<script>
                    document.addEventListener("DOMContentLoaded", () => {
                      new ApexCharts(document.querySelector("#Grafik-Bd2"), {
                        series: [{
                          name: 'Pop',
                          data: [<?php foreach($gbd as $key=>$v){echo $v['pop'].","; } ?>],
                        }, {
                          name: 'Bdn',
                          data: [<?php foreach($gbd as $key=>$v){echo $v['bdn'].","; } ?>]
                        }],
                        chart: {
                        height: 300, type: 'area', toolbar: {  show: false   }, },
                        markers: { size: 5 },
                        colors: ['#4154f1', '#8B0000'], //#2eca6a
                        fill: {
                          type: "gradient",
                          gradient: { shadeIntensity: 1, opacityFrom: 0.3, opacityTo: 0.4, stops: [0, 90, 100] }},
                        dataLabels: { enabled: true },
                        stroke: { curve: 'smooth', width: 4 },
						legend: {position: 'top', horizontalAlign: 'left' },
                        xaxis: {		
                          type: 'date',
                          categories: [<?php foreach($gbd as $key=>$v){echo $v['tgl'].","; } ?>] },
                          tooltip: { x: { format: 'dd' }, }
                      }).render();
                    });
                  </script>                
<script type="text/javascript" src="canvasjs.min.js"></script>

    <script>
    window.onload = function () {
		//document.getElementById('pl2').disabled=true
	}
	
    var chart1 = new CanvasJS.Chart("Grafik-Pm2", {
    	animationEnabled: true,
		//exportEnabled: true,
    	//title:{text: "Angkutan DT TBS vs Lain2"},
		toolTip: {shared: true},
		axisX:{
			lineColor: "black",
			labelFontColor: "black",
			valueFormatString: "####",
			interval: 1,
			crosshair: {enabled: true, snapToDataPoint: true }
		},
		axisY:[{			
		crosshair: {enabled: true, snapToDataPoint: true },
		gridThickness: 0,
		}],
	axisY2: {
		//title: "Percent",
		suffix: "%",
		titleFontColor: "black",
		labelFontColor: "black",		
		gridThickness: 0,	
	},	
legend: {
		cursor: "pointer",
		verticalAlign: "top",	
		//itemmouseover: function(e) {
		//	e.dataSeries.lineThickness = e.chart.data[e.dataSeriesIndex].lineThickness * 2;
		//	e.dataSeries.markerSize = e.chart.data[e.dataSeriesIndex].markerSize + 2;
		//	e.chart.render();
		//},
		//itemmouseout: function(e) {
		//	e.dataSeries.lineThickness = e.chart.data[e.dataSeriesIndex].lineThickness / 2;
		//	e.dataSeries.markerSize = e.chart.data[e.dataSeriesIndex].markerSize - 2;
		//	e.chart.render();
		//},
		//itemclick: function(e){
    	//if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
    	//	e.dataSeries.visible = false;
    	//}else{
    	//	e.dataSeries.visible = true;}
    	//chart1.render();
    	//} 
	},
	
    	//legend:{cursor: "pointer",itemclick: toggleDataSeries,verticalAlign: "top"},
    	data: [{
    		type: "spline",
			color: "#FFCC00",
    		name: "Target",
    		showInLegend: true,
			//indexLabel: "{y}",
			indexLabelOrientation: "vertical",
    		yValueFormatString: "#,##0.##",
    		dataPoints: <?php echo json_encode($ttgtpm); ?>}, 
    	{
    		type: "spline",
			color: "#00FF00",
    		name: "Aktual",
    		showInLegend: true,
			indexLabel: "{y}",
			//axisYType: "secondary",
			indexLabelOrientation: "vertical",
    		yValueFormatString: "#,##0.##",			
    		dataPoints: <?php echo json_encode($tactpm); ?>}, 
		{
    		type: "spline", //splineArea
			color: "#4c0099",
    		name: "% PM",
    		showInLegend: true,
    		yValueFormatString: "#,##0.##", 
			indexLabelOrientation: "vertical",                	
		axisYType: "secondary",
		indexLabel: "{y}",			
    		dataPoints: <?php echo json_encode($tperpm); ?>}
			]}
	);
    chart1.render();
//=================================
var chart2 = new CanvasJS.Chart("Grafik-Bd2", {
    	animationEnabled: true,
		//exportEnabled: true,
    	//title:{text: "Angkutan DT TBS vs Lain2"},
		toolTip: {shared: true},
		axisX:{
			lineColor: "black",
			labelFontColor: "black",
			valueFormatString: "####",
			interval: 1,
			crosshair: {enabled: true, snapToDataPoint: true }
		},
		axisY:[{			
		crosshair: {enabled: true, snapToDataPoint: true },
		gridThickness: 0,
		}],
	axisY2: {
		//title: "Percent",
		suffix: "%",
		titleFontColor: "black",
		labelFontColor: "black",		
		gridThickness: 0,	
	},	
legend: {
		cursor: "pointer",
		verticalAlign: "top" },
	
    	//legend:{cursor: "pointer",itemclick: toggleDataSeries,verticalAlign: "top"},
    	data: [
    	{
    		type: "spline",
			color: "#FFCC00",
    		name: "Populasi",
    		showInLegend: true,
			//indexLabel: "{y}",
			indexLabelOrientation: "vertical",
    		yValueFormatString: "#,##0.##",			
    		dataPoints: <?php echo json_encode($ttgtop); ?>}, 
			{
    		type: "spline",
			color: "#00FF00",
    		name: "Breakdown",
    		showInLegend: true,
			//indexLabel: "{y}",
			indexLabelOrientation: "vertical",
    		yValueFormatString: "#,##0.##",
    		dataPoints: <?php echo json_encode($tactbd); ?>}, 

		{
    		type: "spline", //splineArea
			color: "#4c0099",
    		name: "% BD",
    		showInLegend: true,
    		yValueFormatString: "#,##0.##",  
			indexLabelOrientation: "vertical",               	
			axisYType: "secondary",
			indexLabel: "{y}",			
    		dataPoints: <?php echo json_encode($tperbd); ?>}
			]}
	);
	chart2.render();

//=================================

//=================================		
	//}
</script>
    
<script>
$(document).ready(function () {
    var table = $('#example2').DataTable( {
         "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 50,		
		paging: false,	   		
		bSort: false,
		fixedColumns: {left: 2 }//,		
        //fixedHeader: {
       //     header: true,
       //     footer: true
       // }
    } );


    var table = $('#example4').DataTable( {
         "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 50,		
		paging: false,	   		
		bSort: false,
		fixedColumns: {left: 2 }//,		
        //fixedHeader: {
        //    header: true,
        //    footer: true
        //}
    } );		
//=================================================	
    });
</script>
<link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
<style type="text/css">div.ui-datepicker{font-size:12px; text-align:center; }</style> 
<script type="text/javascript">
$("#pu").select2();
$(document).ready(function(){
    $( "#pi" ).datepicker({ dateFormat: "dd-mm-yy",changeMonth: true, changeYear: true,
	beforeShowDay: function(date) {
					if (date.getFullYear() <= 2023) { return [true, '']; } 
					else { return [false, '', 'Unavailable']; }
				},
        onClose: function() {
            var date2 = $('#pi').datepicker('getDate');
            date2.setDate(date2.getDate()-1)
            //$( "#pl" ).datepicker("setDate", date2);
        } });
});	
</script>
    