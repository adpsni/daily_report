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
if(isset($_GET['pi'])==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = date("d-m-Y",strtotime($_GET['pi']));}
if(isset($_GET['pl'])==''){$pl = date("d-m-Y",strtotime("-2 days",$time_sekarang));}else{$pl = date("d-m-Y",strtotime($_GET['pl']));}
//if($pi==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = date("d-m-Y",strtotime($pi));}
//if($pl==''){$pl = date("d-m-Y",strtotime("-2 days",$time_sekarang));}else{$pl = date("d-m-Y",strtotime($pl));}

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
//BULAN 1
//$m1 = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bt1' "));
//$x1 = mysqli_num_rows($m1);
//for($i1=1;$i1<=$x1;$i1++){
//$h1 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bt1' and tgl='$i1' ");	
//while ($y1 = mysqli_fetch_array($h1)){ if($y1['ket']=='M' or $y1['ket']=='L'){ $ml1+1;}else{$ml1=$ml1;} } }
//$hke1 = $x1-$ml1;
						 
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
                    <span class="input-group-text" id="inputGroupPrepend2">Unit</span>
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
                
                <div class="col-2">
                  <button type="submit" class="btn btn-primary">Kalkulasi</button>
                </div>

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputdown">Export</span>
                    <select id="export" class="form-select" aria-describedby="inputdown" >
                    <option value="" selected>--</option>
                    <option value="1">Indonesia</option>
                    <option value="2">English</option>
                    </select>   
                    <span class="input-group-text" >
                    <a id="download" name="download"><img src="../img/excel-icon.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>               
                  </div>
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
<div class="col-lg-12">
<div class="card">
<div class="card-body">
<h5><u></u> </h5>
<div id="Grafik-Hm" style="height: 250px; max-width: 100%; margin: 0px auto;"></div>
<br>
<div class="table-responsive">        
<!--<table id="example2" class=" compact table-bordered" width="100%"> -->
<?php $bb = array('JAN','FEB','MAR','APR','MEI','JUN','JUL','AGT','SEP','OKT','NOV','DES'); ?> 
<table id="<?php if(isset($_GET['c'])==1){ echo 'no';}else{ echo 'example2';} ?>" class="table-hover table-bordered" width="100%">
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Unit</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="2">Uraian</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="3">Historis Bulanan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="10">Historis Pertanggal Bulan Ini</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2">Rekap</th>
</tr>
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg1)-1] ?></th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg2)-1] ?></th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg3)-1] ?></th>
<?php
if($w0<=10){$wa = 1; $wb = 10;}else{$wa = $w0-9; $wb = $w0;}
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
if($w0<=10){$wa = 1; $wb = 10;}else{$wa = $w0-9; $wb = $w0;}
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
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($tgt1==0){echo '';}else{echo ribu($tgt1);} //'(( ('.$ttl1.'-'.$gs1.')*'.$jam1.')/'.$hrt.')*'.$hke1 ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($tgt2==0){echo '';}else{echo ribu($tgt2);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($tgt3==0){echo '';}else{echo ribu($tgt3);} ?></td>
<?php foreach ($harian as $key=>$v){ ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($v['hmtgt']==0){echo '';}else{echo ribu($v['hmtgt'],0);} ?></td> 
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tgtshi==0){echo '';}else{echo ribu($tgtshi,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tgtsbi==0){echo '';}else{echo ribu($tgtsbi,0);} ?></td> 
 
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">	
<td class="td" style="text-align:center;color:#FFF"><?php echo uk($region) ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Aktual</td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($act1==0){echo '';}else{echo ribu($act1,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($act2==0){echo '';}else{echo ribu($act2,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($act3==0){echo '';}else{echo ribu($act3,0);} ?></td>
<?php foreach ($harian as $key=>$v){ ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($v['hmact']==0){echo '';}else{echo ribu($v['hmact'],0);} ?></td> 
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($actshi==0){echo '';}else{echo ribu($actshi);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($actsbi==0){echo '';}else{echo ribu($actsbi);} ?></td> 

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
</div>
</div></div></div>

</div></section>


<?php
$tsum = tsum($pu); $pb='b'.$bln1;
$data2 = array();
if(substr($pu,0,3)=='BGA' or substr($pu,0,3)=='REG' or substr($pu,0,3)=='Are' or substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){
	$hrt=hol_traksi($pu);}else{ $hrt=1;}
	
$jm = mysqli_query($conn, "SELECT sum($pb) as pb FROM db_traksi_target_bln WHERE tahun='$thn1' and ".$tsum." and id_detail='JAAB' ");	
while ($fr = mysqli_fetch_array($jm)){$jam_ab=$fr['pb']; }

$mg = date('Y-m-d', strtotime('-1 month', strtotime($pi) ));
$tgl_awal = date('Y-m-d', strtotime($mg));
$tgl_ahir = date('Y-m-d', strtotime($pi));
$period = new DatePeriod(new DateTime($tgl_awal), new DateInterval('P1D'), new DateTime($tgl_ahir.'+1 day'));
foreach ($period as $date) { 
$tgl=$date->format("d"); $bln=$date->format("m"); $th1=$date->format("Y");
if(substr($tgl,0,1)==0){$tg1 = 'tgl'.substr($tgl,1); $tg2 = substr($tgl,1);}else{$tg1 = 'tgl'.$tgl; $tg2 = $tgl;}
if(substr($bln,0,1)==0){$bl1 = substr($bln,1);}else{$bl1 = $bln;}
$fr0=mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$th1' and periode='$bl1' and tgl='$tg2' ");	
while ($r = mysqli_fetch_array($fr0)){$ml=$r['ket']; } 

$lyn = mysqli_query($conn, "SELECT 
 SUM(CASE WHEN tahun='$th1' and periode='$bl1' and ".$tsum." and id_detail='HMAB' and status='Aktual' THEN $tg1 ELSE 0 END) AS hm,
 SUM(CASE WHEN tahun='$th1' and periode='$bl1' and ".$tsum." and id_detail='PPMT' and status='Target' and ket='GS' THEN $tg1 ELSE 0 END) AS gs,
 SUM(CASE WHEN tahun='$th1' and periode='$bl1' and ".$tsum." and id_detail='UNOP' and status='Target' and 
 (ket='RG' or ket='CT' or ket='BL' or ket='EX' or ket='BD') THEN $tg1 ELSE 0 END) AS tt FROM db_trs_harian ");	
while ($r = mysqli_fetch_array($lyn)){ $tt=$r['tt']; $gs=$r['gs']; $hm=$r['hm']; } 
$tgt=(($tt-$gs)*$jam_ab)/$hrt;	
if($tgt==0 or $hm==0){$per='';}else{$per=($hm/$tgt)*100;}
	if($ml==''){ array_push($data2, array("tgl" => $tg2, "tgt" => round($tgt,0), "act" => round($hm,0), "per" => round($per,2) )); }

}   ?>
    <script>
var options = { series: [{ 
name: ' HM AB', data: [ <?php foreach($data2 as $key=>$v){ echo $v['per'].','; } ?> ] }],
chart: { height: 250,type: 'area', toolbar: { show: false }, zoom: {enabled: false} }, display: false,
markers: { size: 0 }, colors: [ '#4154f1', '#00E396' ],
grid: {show: false }, legend: {show: true}, yaxis: {show: true},
fill: { type: "gradient", gradient: { shadeIntensity: 1, opacityFrom: 0.3, opacityTo: 0.4, stops: [0, 90, 100] } },
dataLabels: {enabled: false }, stroke: {curve: 'smooth', width: 2}, 
legend: {position: 'bottom', horizontalAlign: 'right',  offsetX: 40 },
xaxis: {type: 'date', lines: { show: false}, labels: { show: true }, 
categories: [<?php foreach($data2 as $key=>$v){ echo $v['tgl'].','; } ?>] }, 
        tooltip: {
          shared: true,
          intersect: false, y: {
            formatter: function (y) {
              if (typeof y !== "undefined") {
                return y.toString() + " %"; }
              return y.toString(); } } }
};
var chart = new ApexCharts(document.querySelector("#Grafik-Hm"), options);
chart.render();
	
        var options = {
          series: [{
          name: 'Target',
          type: 'area',
          data: [<?php foreach($data2 as $key=>$v){echo $v['per'].","; } ?>]
        }],
        chart: { height: 350, type: 'area', stacked: false },
		toolbar: {show: false},
        dataLabels: { enabled: false },
        stroke: { width: [3, 0],curve: 'smooth' },
		colors: ['#4154f1', '#2eca6a'], //#2eca6a
        //title: { text: 'Pemakain BBM Solar', align: 'left', offsetX: 110 },
        xaxis: { categories: [<?php foreach($data2 as $key=>$v){echo $v['tgl'].","; } ?>], },
        yaxis: [
          {
            axisTicks: {  show: true, },
            axisBorder: { show: true,  color: '#008FFB'  },
            labels: { style: { colors: '#008FFB', } },
            title: { text: "Ach Aktual vs Target (%)",style: { color: '#008FFB',} },
            tooltip: { enabled: true } }
        ],
		// topRight, topLeft, bottomRight, bottomLeft
        //tooltip: { fixed: {   enabled: true,  position: 'topLeft',  offsetY: 30,  offsetX: 60 }, },
        legend: {position: 'top', horizontalAlign: 'left',  offsetX: 40 },
        grid: {yaxis: { lines: { show: false, } }, xaxis: { lines: { show: false, } } },		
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

		dataLabels: { orientation: 'vertical', position: 'top', enabled: true, enabledOnSeries: [0,1], background: {enabled: false}, style: { fontSize: '11pt', colors: ['#000'] },
    	horizontal: true, dropShadow: { enabled: false } },
        };

        var chart = new ApexCharts(document.querySelector("#Grafik-Hm2"), options);
        chart.render();
</script>

<script type="text/javascript">
$(document).ready(function(){
$('#download').click(function () {
f = document.getElementById('export').value;	
if(f==''){
document.getElementById('export').focus();
}else{
var url = "../Excel/excel_tbl_trs_hm_penc?pu=<?php echo $pu?>&pi=<?php echo $pi?>&ep=" + f;	
window.location.href = url; }	
}); });
</script> 

<script>
$(document).ready(function () {
    var table = $('#example2').DataTable( {
         "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 50,		
		paging: false,	   		
		bSort: false,
		fixedColumns: {left: 2 }
    } );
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
    