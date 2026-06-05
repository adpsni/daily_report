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


//========================================FORMULASI DATA
$data1 = array(); $no = 0;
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

$dhr = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Target' and id_detail='PPMT' and ".$sket." THEN $tsdhi ELSE 0 END) AS pmtgtsd,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='PPMT' and ".$sket." THEN $tsdhi ELSE 0 END) AS pmactsd
                                     FROM db_trs_harian ");
while ($x1 = mysqli_fetch_array($dhr)){$pmactsd=$x1['pmactsd']; $pmtgtsd=$x1['pmtgtsd'];}
										 
$hb = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='PPMT' and ".$sket." THEN $bg1 ELSE 0 END) AS pmtgt1,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='PPMT' and ".$sket." THEN $bg2 ELSE 0 END) AS pmtgt2,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='PPMT' and ".$sket." THEN $bg3 ELSE 0 END) AS pmtgt3,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='PPMT' and ".$sket." THEN $bg1 ELSE 0 END) AS pmact1,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='PPMT' and ".$sket." THEN $bg2 ELSE 0 END) AS pmact2,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='PPMT' and ".$sket." THEN $bg3 ELSE 0 END) AS pmact3,	
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='UNOP' and ".$sket." THEN $bg1 ELSE 0 END) AS pptgt1,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='UNOP' and ".$sket." THEN $bg2 ELSE 0 END) AS pptgt2,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='UNOP' and ".$sket." THEN $bg3 ELSE 0 END) AS pptgt3,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='UNOP' and ".$sket." THEN $bg1 ELSE 0 END) AS ppact1,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='UNOP' and ".$sket." THEN $bg2 ELSE 0 END) AS ppact2,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='UNOP' and ".$sket." THEN $bg3 ELSE 0 END) AS ppact3,									
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='PPMT' and ".$sket." THEN $sbl ELSE 0 END) AS pmtgtsl,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='PPMT' and ".$sket." THEN $sbl ELSE 0 END) AS pmactsl
                                     FROM db_trs_bln ");									 
while ($x1 = mysqli_fetch_array($hb)){
	$pmtgt1=$x1['pmtgt1']; $pmtgt2=$x1['pmtgt2']; $pmtgt3=$x1['pmtgt3'];
	$pmact1=$x1['pmact1']; $pmact2=$x1['pmact2']; $pmact3=$x1['pmact3'];
	$pptgt1=$x1['pptgt1']; $pptgt2=$x1['pptgt2']; $pptgt3=$x1['pptgt3'];
	$ppact1=$x1['ppact1']; $ppact2=$x1['ppact2']; $ppact3=$x1['ppact3'];
	$pmactsl=$x1['pmactsl']; $pmtgtsl=$x1['pmtgtsl']; }
if($pptgt1==0 or $ppact1==0 or $ppact1>$pptgt1){$bdact1=0;}else{$bdact1=$pptgt1-$ppact1;}
if($pptgt2==0 or $ppact2==0 or $ppact2>$pptgt2){$bdact2=0;}else{$bdact2=$pptgt2-$ppact2;}
if($pptgt3==0 or $ppact3==0 or $ppact3>$pptgt3){$bdact3=0;}else{$bdact3=$pptgt3-$ppact3;}
	if($pmtgt1==0 or $pmact1==0){$pmper1=0;}else{$pmper1=($pmact1/$pmtgt1)*100;}
	if($pmtgt2==0 or $pmact2==0){$pmper2=0;}else{$pmper2=($pmact2/$pmtgt2)*100;}
	if($pmtgt3==0 or $pmact3==0){$pmper3=0;}else{$pmper3=($pmact3/$pmtgt3)*100;}
	if($pmtgtsd==0 or $pmactsd==0){$pmpersd=0;}else{$pmpersd=($pmactsd/$pmtgtsd)*100;}
	if(($pmtgtsl+$pmtgtsd)==0 or ($pmactsl+$pmactsd)==0){$pmpersb=0;}else{$pmpersb=(($pmactsl+$pmactsd)/($pmtgtsl+$pmtgtsd))*100;}
if($pptgt1==0 or $bdact1==0){$bdper1=0;}else{$bdper1=($bdact1/$pptgt1)*100;}
if($pptgt2==0 or $bdact2==0){$bdper2=0;}else{$bdper2=($bdact2/$pptgt2)*100;}
if($pptgt3==0 or $bdact3==0){$bdper3=0;}else{$bdper3=($bdact3/$pptgt3)*100;}	

	
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}

//==================================================================== SDHI	
$dtgt=$dact=$jtgt=$jact=0;
for($ns = 1; $ns<=$w0;$ns++){$tgl = 'tgl'.$ns;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ns' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
$bfr0 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Target' and id_detail='UNOP' and ".$sket." THEN $tgl ELSE 0 END) AS tgt,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='UNOP' and ".$sket." THEN $tgl ELSE 0 END) AS act FROM db_trs_harian ");
while ($x = mysqli_fetch_array($bfr0)){
if($x['tgt']==0 or $ml=='M' or $ml=='L'){$jtgt=$jtgt; $dtgt=$dtgt;}else{$jtgt++; $dtgt+=$x['tgt'];}
if($x['act']==0 or $ml=='M' or $ml=='L'){$jact=$jact; $dact=$dact;}else{$jact++; $dact+=$x['act'];} } }

if($jtgt==0 or $dtgt==0){$pptgtsd=0;}else{$pptgtsd = round($dtgt,0)/$jtgt;}
if($jact==0 or $dact==0){$ppactsd=0;}else{$ppactsd = round($dact,0)/$jact;}
	if($pptgtsd==0 or $ppactsd==0 or $ppactsd>$pptgtsd){$bdactsd=0;}else{$bdactsd=round($pptgtsd,0)-round($ppactsd,0);}
	if($bdactsd==0 or $pptgtsd==0){$bdpersd=0;}else{$bdpersd=($bdactsd/$pptgtsd)*100;}
//==================================================================== SDBL
$sltgt=$slact=$tgtjbl=$actjbl=0;
if($pptgtsd==0){$tgtjbi=0;}else{$tgtjbi=1;} if($ppactsd==0){$actjbl=0;}else{$actjbl=1;}
if($bln1==1){$bln3=1;}else{$bln3=$bln1-1;}
for($ns=1; $ns<=$bln3;$ns++){ $bln='b'.$ns;
$rf = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Target' and id_detail='UNOP' and ".$sket." THEN $bln ELSE 0 END) AS tgt,
SUM(CASE WHEN tahun='$thn1' and ".$tsum." and status='Aktual' and id_detail='UNOP' and ".$sket." THEN $bln ELSE 0 END) AS act
						FROM db_trs_bln ");	
while ($r = mysqli_fetch_array($rf)){
if($r['tgt']==0){$tgtjbl=$tgtjbl; $sltgt=$sltgt;}else{$tgtjbl++; $sltgt+=$r['tgt'];} 
if($r['act']==0){$actjbl=$actjbl; $slact=$slact;}else{$actjbl++; $slact+=$r['act'];}  }  }
if($sltgt+$pptgtsd==0){$pptgtsb=0;}else{$pptgtsb=($sltgt+$pptgtsd)/($tgtjbi+$tgtjbl);} 
if($slact+$ppactsd==0){$ppactsb=0;}else{$ppactsb=($slact+$ppactsd)/($actjbi+$actjbl); }
	if($pptgtsb==0 or $ppactsb==0 or $ppactsb>$pptgtsb){$bdactsb=0;}else{$bdactsb=($pptgtsb-$ppactsb);}
	if($pptgtsb==0 or $bdactsb==0){$bdpersb=0;}else{$bdpersb=($bdactsb/$pptgtsb)*100;}
//====================================================================

array_push($data1, array("un" => $region, "bb" => $bb, "tebal" => $tebal, 
						 "pmtgt1" => $pmtgt1, "pmtgt2" => $pmtgt2, "pmtgt3" => $pmtgt3,
						 "pmact1" => $pmact1, "pmact2" => $pmact2, "pmact3" => $pmact3, 
						 "pmper1" => $pmper1, "pmper2" => $pmper2, "pmper3" => $pmper3,
						 "pmtgtsd" => $pmtgtsd, "pmactsd" => $pmactsd, "pmpersd" => $pmpersd,
						 "pmtgtsb" => $pmtgtsl+$pmtgtsd, "pmactsb" => $pmactsl+$pmactsd, "pmpersb" => $pmpersb,
						 "pptgt1" => $pptgt1, "pptgt2" => $pptgt2, "pptgt3" => $pptgt3,
						 "bdact1" => $bdact1, "bdact2" => $bdact2, "bdact3" => $bdact3,
						 "bdper1" => $bdper1, "bdper2" => $bdper2, "bdper3" => $bdper3,
						 "pptgtsd" => $pptgtsd, "bdactsd" => $bdactsd, "bdpersd" => $bdpersd, 
						 "pptgtsb" => $pptgtsb, "bdactsb" => $bdactsb, "bdpersb" => $bdpersb, 
						  ));
} ?>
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
</style>
    
            

<section class="section"><div class="row">

<div class="col-lg-6">
<div class="card">
<div class="card-body">
<h5><u>Preventive Maintenance</u> </h5>
<div id="Grafik-Pm" style="max-width: 920px; margin: 0px auto;"></div>
<br>
<div class="table-responsive">      
<?php $bb = array('JAN','FEB','MAR','APR','MEI','JUN','JUL','AGT','SEP','OKT','NOV','DES'); ?>    
<!--<table id="example2" class=" compact table-bordered" width="100%"> -->
<table id="<?php if(isset($_GET['c'])==1){ echo 'no';}else{ echo 'example2';} ?>" class="table-hover table-bordered" width="100%">
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Unit</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="2">Uraian</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="3">Historis Bulanan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="5">Historis Pertanggal Bulan Ini</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2">Rekap</th>
</tr>
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg1)-1] ?></th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg2)-1] ?></th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg3)-1] ?></th>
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

<?php foreach ($data1 as $key=>$d){ ?>
<tr class="<?php echo $d['tebal'] ?>" style="border: 1px solid black">	
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>" ><?php echo uk($d['un']) ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>">Target</td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pmtgt1']==0){echo '';}else{echo ribu($d['pmtgt1']);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pmtgt2']==0){echo '';}else{echo ribu($d['pmtgt2']);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pmtgt3']==0){echo '';}else{echo ribu($d['pmtgt3']);} ?></td>
<?php 
$lsum = tsum($d['un']);
if($w0<=5){$wa = 1; $wb = 5;}else{$wa = $w0-4; $wb = $w0;}
for($ms=$wa; $ms<=$wb;$ms++){ if($ms<=9){$ms1='0'.$ms;}else{$ms1=$ms;} 
$tgl = 'tgl'.$ms;
$lyn = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$lsum." and status='Target' and id_detail='PPMT' and ".$sket." THEN $tgl ELSE 0 END) AS pmtgt					
                                     FROM db_trs_harian ");	
while ($y3 = mysqli_fetch_array($lyn)){ $pmtgt = $y3['pmtgt'];} 
?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($pmtgt==0){echo '';}else{echo ribu($pmtgt);} ?></td> 
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pmtgtsd']==0){echo '';}else{echo ribu($d['pmtgtsd']);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pmtgtsb']==0){echo '';}else{echo ribu($d['pmtgtsb']);} ?></td> 
 
<tr class="<?php echo $d['tebal'] ?>" style="border: 1px solid black">	
<td class="td" style="text-align:center;color:#FFF"><?php echo uk($d['un']) ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>">Aktual</td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pmact1']==0){echo '';}else{echo ribu($d['pmact1']);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pmact2']==0){echo '';}else{echo ribu($d['pmact2']);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pmact3']==0){echo '';}else{echo ribu($d['pmact3']);} ?></td>
<?php 
$lsum = tsum($d['un']);
if($w0<=5){$wa = 1; $wb = 5;}else{$wa = $w0-4; $wb = $w0;}
for($ms=$wa; $ms<=$wb;$ms++){ if($ms<=9){$ms1='0'.$ms;}else{$ms1=$ms;} 
$tgl = 'tgl'.$ms;
$lyn = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$lsum." and status='Aktual' and id_detail='PPMT' and ".$sket." THEN $tgl ELSE 0 END) AS pmact					
                                     FROM db_trs_harian ");	
while ($y3 = mysqli_fetch_array($lyn)){ $pmact = $y3['pmact'];} 
?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($pmact==0){echo '';}else{echo ribu($pmact);} ?></td> 
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pmactsd']==0){echo '';}else{echo ribu($d['pmactsd']);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pmactsb']==0){echo '';}else{echo ribu($d['pmactsb']);} ?></td> 

<tr class="<?php echo $d['tebal'] ?>" style="border: 1px solid black">	
<td class="td" style="text-align:center;color:#FFF"><?php echo uk($d['un']) ?></td>		
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>">Ach %</td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;
background:<?php echo bg_grwn(round($d['pmper1'],0)) ?>;color:<?php echo fn_font(round($d['pmper1'],0)) ?>"><?php if($d['pmper1']==0){echo '';}else{echo ribu($d['pmper1']);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;
background:<?php echo bg_grwn(round($d['pmper2'],0)) ?>;color:<?php echo fn_font(round($d['pmper2'],0)) ?>"><?php if($d['pmper2']==0){echo '';}else{echo ribu($d['pmper2']);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;
background:<?php echo bg_grwn(round($d['pmper3'],0)) ?>;color:<?php echo fn_font(round($d['pmper3'],0)) ?>"><?php if($d['pmper3']==0){echo '';}else{echo ribu($d['pmper3']);} ?></td>
<?php 
$lsum = tsum($d['un']);
if($w0<=5){$wa = 1; $wb = 5;}else{$wa = $w0-4; $wb = $w0;}
for($ms=$wa; $ms<=$wb;$ms++){ if($ms<=9){$ms1='0'.$ms;}else{$ms1=$ms;} 
$tgl = 'tgl'.$ms;
$lyn = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$lsum." and status='Target' and id_detail='PPMT' and ".$sket." THEN $tgl ELSE 0 END) AS pmtgt,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$lsum." and status='Aktual' and id_detail='PPMT' and ".$sket." THEN $tgl ELSE 0 END) AS pmact					
                                     FROM db_trs_harian ");	
while ($y3 = mysqli_fetch_array($lyn)){ $pmtgt = $y3['pmtgt'];  $pmact = $y3['pmact']; } 
if($pmtgt==0 or $pmact==0){$pmper=0;}else{$pmper=($pmact/$pmtgt)*100;}
?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;
background:<?php echo bg_grwn($pmper) ?>;color:<?php echo fn_font($pmper) ?>"><?php if($pmper==0){echo '';}else{echo ribu($pmper);} ?></td> 
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;
background:<?php echo bg_grwn($d['pmpersd']) ?>;color:<?php echo fn_font($d['pmpersd']) ?>"><?php if($d['pmpersd']==0){echo '';}else{echo ribu($d['pmpersd']);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;
background:<?php echo bg_grwn($d['pmpersb']) ?>;color:<?php echo fn_font($d['pmpersb']) ?>"><?php if($d['pmpersb']==0){echo '';}else{echo ribu($d['pmpersb']);} ?></td> 
 	  </tr>
<?php } 	?>
 </tr>
 </tbody>
</table>
</div>
</div></div></div>

<div class="col-lg-6">
<div class="card">
<div class="card-body">
<h5><u>Breakdown</u> </h5>
<div id="Grafik-Bd" style="max-width: 920px; margin: 0px auto;"></div>
<br>
<div class="table-responsive">        
<!--<table id="example4" class=" compact table-bordered" width="100%"> -->
<table id="<?php if(isset($_GET['c'])==1){ echo 'no';}else{ echo 'example4';} ?>" class="table-hover table-bordered" width="100%">
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Unit</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="2">Uraian</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="3">Historis Bulanan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="5">Historis Pertanggal Bulan Ini</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2">Rekap</th>
</tr>
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg1)-1] ?></th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg2)-1] ?></th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b','',$bg3)-1] ?></th>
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

<?php foreach ($data1 as $key=>$d){ ?>
<tr class="<?php echo $d['tebal'] ?>" style="border: 1px solid black">	
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>" ><?php echo uk($d['un']) ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>">Pop</td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pptgt1']==0){echo '';}else{echo ribu($d['pptgt1']);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pptgt2']==0){echo '';}else{echo ribu($d['pptgt2']);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pptgt3']==0){echo '';}else{echo ribu($d['pptgt3']);} ?></td>
<?php 
$lsum = tsum($d['un']);
if($w0<=5){$wa = 1; $wb = 5;}else{$wa = $w0-4; $wb = $w0;}
for($ms=$wa; $ms<=$wb;$ms++){ if($ms<=9){$ms1='0'.$ms;}else{$ms1=$ms;} 
$tgl = 'tgl'.$ms;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
$lyn = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$lsum." and status='Target' and id_detail='UNOP' and ".$sket." THEN $tgl ELSE 0 END) AS pptgt					
                                     FROM db_trs_harian ");	
while ($y3 = mysqli_fetch_array($lyn)){ $pptgt = $y3['pptgt'];} 
?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($pptgt==0 or $ml=='M' or $ml=='L'){echo '';}else{echo ribu($pptgt);} ?></td> 
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pptgtsd']==0){echo '';}else{echo ribu($d['pptgtsd']);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['pptgtsb']==0){echo '';}else{echo ribu($d['pptgtsb']);} ?></td> 
 
<tr class="<?php echo $d['tebal'] ?>" style="border: 1px solid black">	
<td class="td" style="text-align:center;color:#FFF"><?php echo uk($d['un']) ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>">BD</td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['bdact1']==0){echo '';}else{echo ribu($d['bdact1']);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['bdact2']==0){echo '';}else{echo ribu($d['bdact2']);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['bdact3']==0){echo '';}else{echo ribu($d['bdact3']);} ?></td>
<?php 
$lsum = tsum($d['un']);
if($w0<=5){$wa = 1; $wb = 5;}else{$wa = $w0-4; $wb = $w0;}
for($ms=$wa; $ms<=$wb;$ms++){ if($ms<=9){$ms1='0'.$ms;}else{$ms1=$ms;} 
$tgl = 'tgl'.$ms;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
$lyn = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$lsum." and status='Target' and id_detail='UNOP' and ".$sket." THEN $tgl ELSE 0 END) AS pptgt,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$lsum." and status='Aktual' and id_detail='UNOP' and ".$sket." THEN $tgl ELSE 0 END) AS ppact						
                                     FROM db_trs_harian ");	
while ($y3 = mysqli_fetch_array($lyn)){ $pptgt = $y3['pptgt'];  $ppact = $y3['ppact'];} 
if($pptgt==0 or $ppact==0 or $ppact>$pptgt){$bdact=0;}else{$bdact=$pptgt-$ppact;} 
?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($bdact==0 or $ml=='M' or $ml=='L'){echo '';}else{echo ribu($bdact);} ?></td> 
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['bdactsd']==0){echo '';}else{echo ribu($d['bdactsd']);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>"><?php if($d['bdactsb']==0){echo '';}else{echo ribu($d['bdactsb']);} ?></td> 

<tr class="<?php echo $d['tebal'] ?>" style="border: 1px solid black">	
<td class="td" style="text-align:center;color:#FFF"><?php echo uk($d['un']) ?></td>		
<td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>">BD %</td>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;
background:<?php echo bg_grwn_trs($d['bdper1']) ?>;color:<?php echo fn_font_trs($d['bdper1']) ?>"><?php if($d['bdper1']==0){echo '';}else{echo round($d['bdper1'],2);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;
background:<?php echo bg_grwn_trs($d['bdper2']) ?>;color:<?php echo fn_font_trs($d['bdper2']) ?>"><?php if($d['bdper2']==0){echo '';}else{echo round($d['bdper2'],2);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;
background:<?php echo bg_grwn_trs($d['bdper3']) ?>;color:<?php echo fn_font_trs($d['bdper3']) ?>"><?php if($d['bdper3']==0){echo '';}else{echo round($d['bdper3'],2);} ?></td>
<?php 
$lsum = tsum($d['un']);
if($w0<=5){$wa = 1; $wb = 5;}else{$wa = $w0-4; $wb = $w0;}
for($ms=$wa; $ms<=$wb;$ms++){ if($ms<=9){$ms1='0'.$ms;}else{$ms1=$ms;} 
$tgl = 'tgl'.$ms;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
$lyn = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$lsum." and status='Target' and id_detail='UNOP' and ".$sket." THEN $tgl ELSE 0 END) AS pptgt,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$lsum." and status='Aktual' and id_detail='UNOP' and ".$sket." THEN $tgl ELSE 0 END) AS ppact						
                                     FROM db_trs_harian ");	
while ($y3 = mysqli_fetch_array($lyn)){ $pmtgt = $y3['pmtgt'];  $pmact = $y3['pmact']; $pptgt = $y3['pptgt'];  $ppact = $y3['ppact'];} 
if($pptgt==0 or $ppact==0 or $ppact>$pptgt){$bdact=0;}else{$bdact=$pptgt-$ppact;} 
if($pptgt==0 or $bdact==0){$bdper=0;}else{$bdper=($bdact/$pptgt)*100;}
?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;
background:<?php if($ml=='M' or $ml=='L'){echo '';}else{echo bg_grwn_trs($bdper);} ?>;color:<?php if($ml=='M' or $ml=='L'){echo '';}else{echo fn_font_trs($bdper);} ?>">
<?php if($bdper==0 or $ml=='M' or $ml=='L'){echo '';}else{echo round($bdper,2);} ?></td> 
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;
background:<?php echo bg_grwn_trs($d['bdpersd']) ?>;color:<?php echo fn_font_trs($d['bdpersd']) ?>"><?php if($d['bdpersd']==0){echo '';}else{echo round($d['bdpersd'],2);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;
background:<?php echo bg_grwn_trs($d['bdpersb']) ?>;color:<?php echo fn_font_trs($d['bdpersb']) ?>"><?php if($d['bdpersb']==0){echo '';}else{echo round($d['bdpersb'],2);} ?></td> 
 	  </tr>
<?php } ?>
 </tbody>
</table>
</div>                               
</div></div></div>

</div></section>


<?php $tsum = tsum($pu);
$data2=array();
$mg = date('Y-m-d', strtotime('-1 month', strtotime($pi) ));
$tgl_awal = date('Y-m-d', strtotime($mg));
$tgl_ahir = date('Y-m-d', strtotime($pi));
$period = new DatePeriod(new DateTime($tgl_awal), new DateInterval('P1D'), new DateTime($tgl_ahir.'+1 day'));
foreach ($period as $date) { 
$tgl=$date->format("d"); $bln=$date->format("m"); $th1=$date->format("Y");
if(substr($tgl,0,1)==0){$tg1 = 'tgl'.substr($tgl,1); $tg2 = substr($tgl,1);}else{$tg1 = 'tgl'.$tgl; $tg2 = $tgl;}
if(substr($bln,0,1)==0){$bl1 = substr($bln,1);}else{$bl1 = $bln;}
$dbi = 'b'.$bl1;
$fr0=mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$th1' and periode='$bl1' and tgl='$tg2' ");	
while ($r = mysqli_fetch_array($fr0)){$ml=$r['ket']; } 

//for($ms=1; $ms<=$w0;$ms++){ $akt = 'tgl'.$ms;
//$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
//while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }

$lyn = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$th1' and periode='$bl1' and ".$tsum." and status='Target' and id_detail='PPMT' and ".$sket." THEN $tg1 ELSE 0 END) AS pmtgt,
						SUM(CASE WHEN tahun='$th1' and periode='$bl1' and ".$tsum." and status='Aktual' and id_detail='PPMT' and ".$sket." THEN $tg1 ELSE 0 END) AS pmact,
						SUM(CASE WHEN tahun='$th1' and periode='$bl1' and ".$tsum." and status='Target' and id_detail='UNOP' and ".$sket." THEN $tg1 ELSE 0 END) AS pptgt,
						SUM(CASE WHEN tahun='$th1' and periode='$bl1' and ".$tsum." and status='Aktual' and id_detail='UNOP' and ".$sket." THEN $tg1 ELSE 0 END) AS ppact						
                                     FROM db_trs_harian ");	
while ($y3 = mysqli_fetch_array($lyn)){ $pmtgt = $y3['pmtgt'];  $pmact = $y3['pmact']; $pptgt = $y3['pptgt'];  $ppact = $y3['ppact'];} 
if($pptgt==0 or $ppact==0 or $ppact>$pptgt){$bdact=0;}else{$bdact=$pptgt-$ppact;} 
if($pptgt==0 or $bdact==0){$bdper=0;}else{$bdper=($bdact/$pptgt)*100;}
if($pmtgt==0 or $pmact==0){$pmper=0;}else{$pmper=($pmact/$pmtgt)*100;}
		
	if($ml==''){
		array_push($data2, array("tgl" => $tg2, "bdtgt" => 5, "bdact" => ribu($bdact) , "bdper" => round($bdper,2), 
												"pmtgt" => 100, "pmact" => ribu($pmact) , "pmper" => round($pmper,2) ));
	}
}    
 ?>
<script>
var options = {
          series: [{
          name: ' Target', type: 'line',
          data: [<?php foreach($data2 as $key=>$v){echo $v['pmtgt'].","; } ?>] },{
          name: ' PM %', type: 'column', //column
          data: [<?php foreach($data2 as $key=>$v){echo $v['pmper'].","; } ?>] }],
        chart: { height: 300, type: 'line', stacked: false, },
		toolbar: {show: false},
        stroke: { width: [4, 2],curve: 'smooth' },
		//colors: ['#4154f1', '#775DD0'],
		grid: {yaxis: { lines: { show: false, } }, xaxis: { lines: { show: false, } } },
		legend: {position: 'top', horizontalAlign: 'left' },
        plotOptions: { bar: { dataLabels: { orientation: 'vertical', position: 'top' } } },
		dataLabels: { position: 'top', enabled: true, enabledOnSeries: [1], background: {enabled: false}, style: { fontSize: '10pt', colors: ['#000'] }, //, colors: ['#000']
    	horizontal: true, dropShadow: { enabled: false } },
		//dataLabels: { enabled: true, enabledOnSeries: [1] },
        
        //fill: {
        //  opacity: [0.85, 0.25, 1],
        //  gradient: { inverseColors: false, shade: 'light', type: "vertical",
        //    opacityFrom: 0.65, opacityTo: 0.55, stops: [0, 89, 100] } },
		fill: {opacity: 1},		
        labels: [<?php foreach($data2 as $key=>$v){echo $v['tgl'].","; } ?>],
		markers: {fillColors: ['#00E396', '#775DD0'] },
        markers: { size: 0},
        xaxis: {type: 'date' },
        yaxis: { title: { text: 'Persen (%)', }  }, //, min: 30, max: 100 
        tooltip: {
          shared: true,
          intersect: false, y: {
            formatter: function (y) {
              if (typeof y !== "undefined") {
                return y + " %"; } //y.toFixed(0)
              return y; } } }  };

        var chart = new ApexCharts(document.querySelector("#Grafik-Pm"), options);
        chart.render();
//===============================		
var options = { series: [{
          name: ' Target', type: 'line',
          data: [<?php foreach($data2 as $key=>$v){echo $v['bdtgt'].","; } ?>] },{
          name: ' % BD', type: 'column',
          data: [<?php foreach($data2 as $key=>$v){echo $v['bdper'].","; } ?>] }],
        chart: { height: 300, type: 'line', stacked: false, },
		toolbar: {show: false},
		//colors: ['#775DD0', '#00E396'],
		grid: {yaxis: { lines: { show: false, } }, xaxis: { lines: { show: false, } } },
        stroke: { width: [4, 2],curve: 'smooth' },
		legend: {position: 'top', horizontalAlign: 'left' },
        plotOptions: { bar: { dataLabels: { orientation: 'vertical', position: 'top' } } },
		dataLabels: { position: 'top', enabled: true, enabledOnSeries: [1], background: {enabled: false}, style: { fontSize: '10pt', colors: ['#000'] }, //
    	horizontal: true, dropShadow: { enabled: false } },
		//dataLabels: { enabled: true, enabledOnSeries: [1] },			
		
        
        //fill: {
        //  opacity: [0.85, 0.25, 1],
        //  gradient: { inverseColors: false, shade: 'light', type: "vertical",
        //    opacityFrom: 0.65, opacityTo: 0.55, stops: [0, 89, 100] } },
		fill: {opacity: 1},	
        labels: [<?php foreach($data2 as $key=>$v){echo $v['tgl'].","; } ?>],
		markers: {fillColors: ['#00E396', '#775DD0'] },
        markers: { size: 0},
        xaxis: {type: 'date' },
        yaxis: { title: { text: ' Persen (%)', }  }, // , max: 10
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
</script>                

<script type="text/javascript">
$(document).ready(function(){
$('#download').click(function () {
f = document.getElementById('export').value;	
if(f==''){
document.getElementById('export').focus();
}else{
var url = "../Excel/excel_tbl_trs_pm_bd?pu=<?php echo $pu?>&pi=<?php echo $pi?>&kd=<?php echo $kend ?>&ep=" + f;	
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
<style type="text/css">div.ui-datepicker{font-size:16px; text-align:center; }</style> 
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