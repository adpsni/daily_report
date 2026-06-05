<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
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
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='MILL')  ");	
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;} 
if(isset($_GET['pi'])==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if(isset($_GET['pl'])==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $_GET['pl'];}
if($pi==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $pi;}
if($pl==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $pl;}
$w0 = substr($pi,8,2);
$w1 = substr($pl,8,2);
$xb0 = substr($pi,5,2); $xb1 = substr($pl,5,2);
$thn1 = substr($pi,0,4); $thn2 = $thn1-1;//$thn2 = substr($pl,0,4);
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($w1,0,1)==0){$ptg2 = 'tgl'.substr($w1,1);}else{$ptg2 = 'tgl'.$w1;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
$pta = str_replace("tgl","",$ptg1);
$bln2=$bln1-1;
$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>MILL | KERNEL</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Unit  </span>
            <select name="pu" id="pu" class="form-control" aria-describedby="inputGroupPrepend2">
			<option value="<?php echo $pu ?>"  selected><?php echo uk($pu) ?></option>
			<?php $q2 = mysqli_query($conn,"select * from db_region where em='BGA' or em='REGION' or em='MILL' ");
            while ($data = mysqli_fetch_array($q2)) {
            if($pu == $data['nama_region']){ $f = 'disabled';}else{$f = '';}
            echo "<option value=".$data['nama_region']." $f>".uk($data['nama_region'])."</option>"; } ?>
            </select>                    
                  </div>
                </div>  
                                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Tgl Hi  </span>
                    <input type="date" name="pi" id="pi" value="<?php echo $pi ?>" class="form-control" aria-describedby="inputGroupPrepend2" >
                  </div>
                </div>
                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Tgl HL</span>
            		<input type="date" name="pl2" id="pl2" value="<?php echo $pl ?>" class="form-control" aria-describedby="inputGroupPrepend2" >
					<input type="hidden" name="pl" id="pl" value="<?php echo $pl ?>" />                    
                  </div>
                </div>

                <div class="col-2">
                  <button type="submit" class="btn btn-primary">Ganti Pilihan</button>
                </div>
                
                <div class="col-md-3">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Export</span>
                    <select id="export" class="form-control" aria-describedby="inputGroupPrepend2" >
                    <option value="" selected>--</option>
                    <option value="1">Excel Indonesia</option>
                    <option value="2">Excel English</option>
                    </select>   
                    <span class="input-group-text" id="inputGroupPrepend2">
                    <a id="download" name="download"><img src="../img/download.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>               
                  </div>
                </div>
              </form>
</div></div>   
<br>  
                                    
		<style type="text/css" title="currentStyle">
			@import "../media/media_datatable/css/demo_page.css";
			@import "../media/media_datatable/css/demo_table.css";
			@import "../media/media_datatable/examples_support/syntax/css/shCore.css";
			@import "../media/media_datatable/css/demo_table_jui.css";
			@import "../media/media_datatable/examples_support/themes/smoothness/jquery-ui-1.8.4.custom.css";
			@import "../media/media_datatable/media_ColVis/css/ColVisAlt.css";			
		</style>                                      
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.js"></script>
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/media_FixedColumns/js/FixedColumns.js"></script>  
<script type="text/javascript" language="javascript" src="../media/media_datatable/examples_support/syntax/js/shCore.js"></script> 
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/media_FixedColumns/js/FixedHeader.js"></script> 
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/media_ColVis/js/ColVis.js"></script>  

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
<div class="col-lg-12">
<div class="card"><div class="card-body">
<br>

<div class="table-responsive"> 
<table id="example" class="content-table compact table-bordered" width="100%">   
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
<th style="vertical-align:middle;text-align:center" colspan="3">AKTUAL (KER)</th>
<th style="vertical-align:middle;text-align:center" colspan="2">BUDGET (KER)</th>
<th style="vertical-align:middle;text-align:center" colspan="12">TAHUN <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="3">GROWTH (%)</th>
<th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" colspan="3"><?php echo $thn2 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="2"><?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="9">AKTUAL BULAN INI PERTANGGAL</th>
<th style="vertical-align:middle;text-align:center" colspan="3">TOTAL</th>
<th style="vertical-align:middle;text-align:center" colspan="2"><?php echo $thn2 ?></th>
<th style="vertical-align:middle;text-align:center"><?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="2">vs BGT</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center">sdBL</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<?php
if($w0<=5){$wa = 1; $wb = 5;}else{$wa = $w0-4; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){
echo '<th style="vertical-align:middle;text-align:center"><strong>'.$ms.'</strong></th>'; } ?>

<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">HL</th>
<th style="vertical-align:middle;text-align:center">Var</th>
<th style="vertical-align:middle;text-align:center">Hi-HL</th>
<th style="vertical-align:middle;text-align:center">BL</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">Bi-BL</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
</tr>
</thead>
<tbody>
<?php $no=0;
if($pu=='BGA'){	$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='MILL' order by reg,rank ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
	$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='MILL') order by data_order,kelompok  ");	}elseif(substr($pu,0,3)=='REG'){
	$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='MILL' and reg='$pu') order by data_order,kelompok  ");	
}elseif(substr($pu,0,4)=='Area'){$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' and em='MILL') ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
	$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}	
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $no++;
if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($region,0,3)=='BGA'){ $esum = "id_area>'' "; $msum = "id_area>'' "; $tsum = "id_area>'' ";}
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $esum = "id_lokasi='".$region."'"; $msum = "id_lokasi='".$region."'";  $tsum = "id_lokasi='".$region."'";}
elseif(substr($region,0,3)=='REG'){ $esum = "id_region='".$region."'"; $msum = "id_region='".$region."'"; $tsum = "id_region='".$region."'";}
elseif(substr($region,0,3)=='Are'){ $esum = "id_area='".$region."'"; $msum = "id_area='".$region."'"; $tsum = "id_area='".$region."'";}
else{$esum = $est."='".$region."'"; $msum = "mill='".$region."'"; $tsum = "traksi='".$region."'";}

$vcp0 = mysqli_query($conn, "SELECT sum(total) as cpotibl FROM db_mill where tahun='$thn1' and periode='$bln2' and ".$msum." and ket='Aktual' and detail='KERNEL' ");
$vto0 = mysqli_query($conn, "SELECT sum(total) as tbotibl FROM db_mill where tahun='$thn1' and periode='$bln2' and ".$msum." and ket='Aktual' and detail='TBS OLAH' ");
while ($hpt0 = mysqli_fetch_array($vcp0)){$cpobl = $hpt0['cpotibl']; }
while ($hto0 = mysqli_fetch_array($vto0)){$tbobl = $hto0['tbotibl']; }
if($cpobl == 0 or $tbobl == 0){ $bl = 0; }else{ $bl = ($cpobl/$tbobl)*100; }

$vcp1 = mysqli_query($conn, "SELECT sum($ptg1) as cptg1,sum($ptg2) as cptg2 FROM db_mill where tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='KERNEL' ");
$vto1 = mysqli_query($conn, "SELECT sum($ptg1) as optg1,sum($ptg2) as optg2 FROM db_mill where tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='TBS OLAH' ");
while ($hcp1 = mysqli_fetch_array($vcp1)){$cphi = $hcp1['cptg1']; $cphl = $hcp1['cptg2']; }
while ($hto1 = mysqli_fetch_array($vto1)){$tohi = $hto1['optg1']; $tohl = $hto1['optg2']; }
if($cphi == 0 or $tohi == 0){ $hi = 0; }else{ $hi = ($cphi/$tohi)*100; }
if($cphl == 0 or $tohl == 0){ $hl = 0; }else{ $hl = ($cphl/$tohl)*100; }

$vcp2 = mysqli_query($conn, "SELECT sum($tsdhi) as cpotlsdhi FROM db_mill where tahun='$thn2' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='KERNEL' ");
$vto2 = mysqli_query($conn, "SELECT sum($tsdhi) as tbotlsdhi FROM db_mill where tahun='$thn2' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='TBS OLAH' ");
$vcp3 = mysqli_query($conn, "SELECT sum($tsdhi) as cpotisdhi FROM db_mill where tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='KERNEL' ");
$vto3 = mysqli_query($conn, "SELECT sum($tsdhi) as tbotisdhi FROM db_mill where tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='TBS OLAH' ");
$vcp0 = mysqli_query($conn, "SELECT tgl1 as bcpo FROM db_mill where tahun='$thn1' and periode='1' and ".$msum." and ket='Budget' and detail='KER %' ");
while ($hcp2 = mysqli_fetch_array($vcp2)){$cptlsdhi = $hcp2['cpotlsdhi']; }
while ($hto2 = mysqli_fetch_array($vto2)){$totlsdhi = $hto2['tbotlsdhi']; }
while ($hcp3 = mysqli_fetch_array($vcp3)){$cptisdhi = $hcp3['cpotisdhi']; }
while ($hto3 = mysqli_fetch_array($vto3)){$totisdhi = $hto3['tbotisdhi']; }
while ($hcp0 = mysqli_fetch_array($vcp0)){$bcptisdhi = $hcp0['bcpo']; }
if($cptlsdhi == 0 or $totlsdhi == 0){ $atlsdhi = 0; }else{ $atlsdhi = ($cptlsdhi/$totlsdhi)*100; }
if($cptisdhi == 0 or $totisdhi == 0){ $atisdhi = 0; }else{ $atisdhi = ($cptisdhi/$totisdhi)*100; }
if(mysqli_num_rows($vcp0) == 0){ $btisdhi = 0; }else{ $btisdhi = $bcptisdhi; }

$vcp4 = mysqli_query($conn, "SELECT sum($sbl) as cpotlsdbl FROM db_mill_bln where tahun='$thn2' and ".$msum." and ket='Aktual' and detail='KERNEL' ");
$vto4 = mysqli_query($conn, "SELECT sum($sbl) as tbotlsdbl FROM db_mill_bln where tahun='$thn2' and ".$msum." and ket='Aktual' and detail='TBS OLAH' ");
$vcp5 = mysqli_query($conn, "SELECT sum($sbl) as cpotisdbl FROM db_mill_bln where tahun='$thn1' and ".$msum." and ket='Aktual' and detail='KERNEL' ");
$vto5 = mysqli_query($conn, "SELECT sum($sbl) as tbotisdbl FROM db_mill_bln where tahun='$thn1' and ".$msum." and ket='Aktual' and detail='TBS OLAH' ");
while ($hcp4 = mysqli_fetch_array($vcp4)){$cpotlsdbl = $hcp4['cpotlsdbl']; }
while ($hto4 = mysqli_fetch_array($vto4)){$tbotlsdbl = $hto4['tbotlsdbl']; }
while ($hcp5 = mysqli_fetch_array($vcp5)){$cpotisdbl = $hcp5['cpotisdbl']; }
while ($hto5 = mysqli_fetch_array($vto5)){$tbotisdbl = $hto5['tbotisdbl']; }
if($cpotlsdbl == 0 or $tbotlsdbl == 0){ $atlsdbl = 0; }else{ $atlsdbl = ($cpotlsdbl/$tbotlsdbl)*100; }
if($cpotisdbl == 0 or $tbotisdbl == 0){ $atisdbl = 0; }else{ $atisdbl = ($cpotisdbl/$tbotisdbl)*100; }
$btisdbl = $btisdhi; 
if(($cpotlsdbl+$cptlsdhi)==0 or ($tbotlsdbl+$totlsdhi)==0){$atlsdbi =0;}else{$atlsdbi = (($cpotlsdbl+$cptlsdhi)/($tbotlsdbl+$totlsdhi))*100;}
if(($cpotisdbl+$cptisdhi)==0 or ($tbotisdbl+$totisdhi)==0){$atisdbi =0;}else{$atisdbi = (($cpotisdbl+$cptisdhi)/($tbotisdbl+$totisdhi))*100;}
$btisdbi = $btisdhi;
if($hi==0 or $hl==0){$kurang=''; }else{ $kurang = ($hi-$hl); }
if($atlsdhi==0 or $atisdhi==0){$persdhi=''; }else{ $persdhi = ($atisdhi/$atlsdhi)*100; }
if($atlsdbi==0 or $atisdbi==0){$persdbi=''; }else{ $persdbi = ($atisdbi/$atlsdbi)*100; }
if($atisdhi==0 or $bl==0){$bibl=''; }else{ $bibl = ($atisdhi/$bl)*100; }	
if($btisdhi==0 or $atisdhi==0){$persdhib=''; }else{ $persdhib = ($atisdhi/$btisdhi)*100; }
if($btisdbi==0 or $atisdbi==0){$persdbib=''; }else{ $persdbib = ($atisdbi/$btisdbi)*100; }
if($persdhi>0 and $persdhi<=90){$fp1 = '#FFF'; $wp1 = '#F00';}
elseif($persdhi>90 and $persdhi<=100){$fp1 = '#000'; $wp1 = '#FF0';}	
elseif($persdhi>100){$fp1 = '#000'; $wp1 = '#0F0';}else{$fp1 = '#FFF'; $wp1 = '';}	
if($persdbi>0 and $persdbi<=90){$fp2 = '#FFF'; $wp2 = '#F00';}
elseif($persdbi>90 and $persdbi<=100){$fp2 = '#000'; $wp2 = '#FF0';}	
elseif($persdbi>100){$fp2 = '#000'; $wp2 = '#0F0';}else{$fp2 = '#FFF'; $wp2 = '';}	
if($persdhib>0 and $persdhib<=90){$fp3 = '#FFF'; $wp3 = '#F00';}
elseif($persdhib>90 and $persdhib<=100){$fp3 = '#000'; $wp3 = '#FF0';}	
elseif($persdhib>100){$fp3 = '#000'; $wp3 = '#0F0';}else{$fp3 = '#FFF'; $wp3 = '';}	
if($persdbib>0 and $persdbib<=90){$fp4 = '#FFF'; $wp4 = '#F00';}
elseif($persdbib>90 and $persdbib<=100){$fp4 = '#000'; $wp4 = '#FF0';}	
elseif($persdbib>100){$fp4 = '#000'; $wp4 = '#0F0';}else{$fp4 = '#FFF'; $wp4 = '';}	
if($bibl>0 and $bibl<=90){$fp5 = '#FFF'; $wp5 = '#F00';}
elseif($bibl>90 and $bibl<=100){$fp5 = '#000'; $wp5 = '#FF0';}	
elseif($bibl>100){$fp5 = '#000'; $wp5 = '#0F0';}else{$fp5 = '#FFF'; $wp5 = '';}	
if($kurang<0 ){$fp0 = '#FFF'; $wp0 = '#F00';}elseif($kurang>0 ){
$fp0 = '#000'; $wp0 = '#0F0';}else{$fp0 = '#FFF'; $wp0 = '';}
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;width:150;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($atlsdbl==0){echo '';}else{echo number_format($atlsdbl,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($atlsdhi==0){echo '';}else{echo number_format($atlsdhi,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($atlsdbi==0){echo '';}else{echo number_format($atlsdbi,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($btisdhi==0){echo '';}else{echo number_format($btisdhi,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($btisdbi==0){echo '';}else{echo number_format($btisdbi,2);} ?></td>
<?php if($w0<=5){$wa = 1; $wb = 5;}else{$wa = $w0-4; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $prd = 'tgl'.$ms;

$Crh1 = mysqli_query($conn, "SELECT sum($prd) as cpo FROM db_mill where tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='KERNEL' ");
$Crh2 = mysqli_query($conn, "SELECT sum($prd) as tbo FROM db_mill where tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='TBS OLAH' ");
while ($cr1 = mysqli_fetch_array($Crh1)){$cpo = $cr1['cpo']; }
while ($cr2 = mysqli_fetch_array($Crh2)){$tbo = $cr2['tbo']; }
if($cpo == 0 or $tbo == 0){ $oer = 0; }else{ $oer = ($cpo/$tbo)*100; }
?>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($oer==0){echo '';}else{echo number_format($oer,2);} ?></td>
<?php } ?>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($hi==0){echo '';}else{echo number_format($hi,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($hl==0){echo '';}else{echo number_format($hl,2);} ?></td>
<td style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php if($kurang>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($kurang>0){ echo '▲';}elseif($kurang<0){ echo '▼';}else{echo '';}	 ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>
;background:<?php echo $wp0 ?>;color:<?php echo $fp0 ?>"><?php if($kurang==0){echo '';}else{echo round($kurang,2);}  ?></td>

<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($bl==0){echo '';}else{echo number_format($bl,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($atisdhi==0){echo '';}else{echo number_format($atisdhi,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($atisdbi==0){echo '';}else{echo number_format($atisdbi,2);} ?></td>
	
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wp1 ?>;color:<?php echo $fp1 ?>"><?php echo number_format($persdhi,2) ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wp2 ?>;color:<?php echo $fp2 ?>"><?php echo number_format($persdbi,2) ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wp5 ?>;color:<?php echo $fp5 ?>"><?php echo number_format($bibl,2) ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wp3 ?>;color:<?php echo $fp3 ?>"><?php echo number_format($persdhib,2) ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wp4 ?>;color:<?php echo $fp4 ?>"><?php echo number_format($persdbib,2) ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>
</div>
</div></div></div></div></section>
<script type="text/javascript">
//---------------------------------------------------
$(document).ready(function(){
$('#download').click(function () {
f = document.getElementById('export').value;	
if(f==''){
document.getElementById('export').focus();
}else{
var url = "../Excel/excel_tbl_mill_ker?pu=<?php echo $pu?>&pi=<?php echo $pi?>&pl=<?php echo $pl?>&ep=" + f;	
window.location.href = url; }	
}); });
</script> 
<script>
$(document).ready(function () {
        // Setup - add a text input to each footer cell
        //$('.content-table tfoot th').each(function () {
        //    var title = $(this).text();
            //$(this).html('<input type="text" placeholder="Search ' + title + '" />');
        //});

        // DataTable
        var table = $('.content-table').DataTable({
            scrollY: '70vh',
            scrollCollapse: true,
            scrollX: true,
			"bSort": false,
           //  autoWidth: false,

            columnDefs: [ { targets: [0,1], width: '100px' }, ],
            initComplete: function () {
                // Apply the search
                this.api().columns().every(function () {
                    var that = this;
                    $('input', this.footer()).on('keyup change clear', function () {
                        if (that.search() !== this.value) {
                            that
                                .search(this.value)
                                .draw();
                        }  });   });   }   });

        $('a.toggle-vis').on('click', function (e) {
            e.preventDefault();
            // Get the column API object
            var column = table.column($(this).attr('data-column'));
            // Toggle the visibility
            column.visible(!column.visible());
        });
//--------------------------------------------------------
window.onload = function(){document.getElementById('pl2').disabled=true}
	$("#pi").change(function(){
		document.getElementById('pl2').disabled=false;
	var t = $(this).val();
	thn = t.substr(0,4); bln = t.substr(5,2); tgl = t.substr(8,2)-1;
	if(tgl==0){tgl='01';}else{ if(tgl<=9){tgl='0'+tgl;}else{tgl=tgl;} }
	
		$("#pl2").val(thn+'-'+bln+'-'+tgl);
		$("#pl").val(thn+'-'+bln+'-'+tgl);
		$("#pu").val(document.getElementById('pu').val())
	}); 
//--------------------------------------------------------
	$("#pl2").change(function(){
		var t = $(this).val();
		$("#pl").val(t);
	});	
//--------------------------------------------------------
    });
</script>