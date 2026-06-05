<?php include 'index.php'; include 'footer.php'; include 'fungsi.php';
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
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");	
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
$sbh = sdbh($bln1);

if(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'ARE' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
if(strlen($pu)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($pu,0,3)=='BGA'){ $esumt = "id_area>'' "; }
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){ $esumt = "id_lokasi='".$pu."'"; }
elseif(substr($pu,0,3)=='REG'){ $esumt = "id_region='".$pu."'"; }
elseif(substr($pu,0,3)=='ARE'){ $esumt = "id_area='".$pu."'"; }
else{$esumt = $est."='".$pu."'"; }
$bl = 'b'.$bln2;

$item = 'RPNS'; //Ripeness
$std = mysqli_query($conn, "SELECT 
	sum(CASE WHEN id='$item' and detail='Excellent' THEN sub1 ELSE 0 END) AS exce1,
	sum(CASE WHEN id='$item' and detail='Excellent' THEN sub2 ELSE 0 END) AS exce2,
	sum(CASE WHEN id='$item' and detail='Good' THEN sub1 ELSE 0 END) AS good1,
	sum(CASE WHEN id='$item' and detail='Good' THEN sub2 ELSE 0 END) AS good2,
	sum(CASE WHEN id='$item' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS sati1,
	sum(CASE WHEN id='$item' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS sati2,
	sum(CASE WHEN id='$item' and detail='Fair' THEN sub1 ELSE 0 END) AS fair1,
	sum(CASE WHEN id='$item' and detail='Fair' THEN sub2 ELSE 0 END) AS fair2,
	sum(CASE WHEN id='$item' and detail='Poor' THEN sub1 ELSE 0 END) AS poor1,
	sum(CASE WHEN id='$item' and detail='Poor' THEN sub2 ELSE 0 END) AS poor2				
                                     FROM db_mutubuah_std  ");	
while ($std2 = mysqli_fetch_array($std)) { 
//$exce1 = $std2['exce1'];$exce2 = $std2['exce2'];
$good1 = $std2['good1'];$good2 = $std2['good2'];
$sati1 = $std2['sati1'];$sati2 = $std2['sati2'];
$fair1 = $std2['fair1'];$fair2 = $std2['fair2'];
$poor1 = $std2['poor1'];$poor2 = $std2['poor2']; }

$v1 = mysqli_query($conn, "SELECT sum($bl) as abl FROM db_panen_bln where tahun='$thn1' and ".$esumt." and ket='Aktual' and detail='Luas Dipanen' ");
while ($hp1 = mysqli_fetch_array($v1)){$abl_int = $hp1['abl']; }

$t1 = mysqli_query($conn, "SELECT sum($tsdhi) as Ptshi FROM db_panen where periode='$bln1' and ".$esumt." and ket='Aktual' and detail='Luas Dipanen' ");
while ($pt1 = mysqli_fetch_array($t1)){ $nshi = $pt1['Ptshi']; }
$jshi = 0;
for($ns = 1; $ns<=$w0;$ns++){
$tgl = 'tgl'.$ns;
$bfr0 = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_panen WHERE periode='$bln1' and ".$esumt." and ket='Aktual' and detail='Luas Dipanen' ");	
while ($bfr = mysqli_fetch_array($bfr0)){
$n0 = $bfr['tgl']; if($n0==0){$jshi=$jshi;}else{$jshi++; } }  }
if($nshi==0 or $jshi==0){$abi_int=0;}else{$abi_int = $nshi/$jshi;}
	if($abl_int==0 or $abi_int==0){$var_int=0;}else{$var_int = round(($abi_int-$abl_int),0);}
	//if($var_int>0){$grw_int='up2.png';}elseif($var_int<0){$grw_int='dw2.png';}

$v3 = mysqli_query($conn, "SELECT sum($bl) as abl FROM db_panen_bln where tahun='$thn1' and ".$esumt." and ket='Aktual' and detail='Pusingan > 9 hari' ");
while ($hp3 = mysqli_fetch_array($v3)){$abl_ext = $hp3['abl']; }
$t1 = mysqli_query($conn, "SELECT sum($tsdhi) as Ptshi FROM db_panen where tahun='$thn1' and periode='$bln1' and ".$esumt." and ket='Aktual' and detail='Pusingan > 9 hari' ");
while ($pt1 = mysqli_fetch_array($t1)){ $nshi = $pt1['Ptshi']; }
$jshi = 0;
for($ns = 1; $ns<=$w0;$ns++){
$tgl = 'tgl'.$ns;
$bfr0 = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_panen WHERE tahun='$thn1' and periode='$bln1' and ".$esumt." and ket='Aktual' and detail='Pusingan > 9 hari' ");	
while ($bfr = mysqli_fetch_array($bfr0)){
$n0 = $bfr['tgl']; if($n0==0){$jshi=$jshi;}else{$jshi++; } }  }
if($nshi==0 or $jshi==0){$abi_ext=0;}else{$abi_ext = $nshi/$jshi;}
	if($abl_ext==0 or $abi_ext==0){$var_ext=0;}else{$var_ext = round(($abi_ext-$abl_ext),0);}
	//if($var_ext>0){$grw_ext='dw3.png';}elseif($var_ext<0){$grw_ext='up3.png';}
	
$v5 = mysqli_query($conn, "SELECT sum($bl) as abl FROM db_mutubuah_bln where tahun='$thn1' and estate='$pu' and ket='Aktual' and detail='Ripeness' ");
while ($hp5 = mysqli_fetch_array($v5)){$abl_rst = $hp5['abl']; }
$t1 = mysqli_query($conn, "SELECT sum($tsdhi) as Ptshi FROM db_mutubuah where tahun='$thn1' and periode='$bln1' and estate='$pu' and ket='Aktual' and detail='Ripeness' ");
while ($pt1 = mysqli_fetch_array($t1)){ $nshi = $pt1['Ptshi']; }
$jshi = 0;
for($ns = 1; $ns<=$w0;$ns++){
$tgl = 'tgl'.$ns;
$bfr0 = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and ket='Aktual' and detail='Ripeness' ");	
while ($bfr = mysqli_fetch_array($bfr0)){
$n0 = $bfr['tgl']; if($n0==0){$jshi=$jshi;}else{$jshi++; } }  }
if($nshi==0 or $jshi==0){$abi_rst=0;}else{$abi_rst = $nshi/$jshi;}
	if($abl_rst==0 or $abi_rst==0){$var_rst=0;}else{$var_rst = round(($abi_rst-$abl_rst),2);}
	//if($var_rst>0){$grw_rst='up2.png';}elseif($var_rst<0){$grw_rst='dw2.png';}	
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>DASHBOARD HARVESTING</h1>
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
			<?php $q2 = mysqli_query($conn,"select * from db_region where em='BGA' or em='REGION' or em='ESTATE' ");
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
                
              </form>
</div></div>   
<br>  

		<style type="text/css" title="currentStyle">
			@import "../media/media_datatable/css/demo_page.css";
			@import "../media/media_datatable/css/demo_table.css";
			@import "../media/media_datatable/examples_support/syntax/css/shCore.css";
		</style>                                      
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.js"></script>
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/media_FixedColumns/js/FixedColumns.js"></script>  
<script type="text/javascript" language="javascript" src="../media/media_datatable/examples_support/syntax/js/shCore.js"></script>   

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
<script>
var $table = $('.table');
var $fixedColumn = $table.clone().insertBefore($table).addClass('fixed-column');

$fixedColumn.find('th:not(:first-child),td:not(:first-child)').remove();

$fixedColumn.find('tr').each(function (i, elem) {
    $(this).height($table.find('tr:eq(' + i + ')').height());
});
</script>

<section class="section">
<div class="row">

<div class="col-lg-4">
<div class="card">
<div class="card-body">
<h5 class="card-title"><strong>LUAS di PANEN HARIAN (Ha)</strong></h5>
                        
                        Akt BL :<span style="margin-left:10px"><?php echo number_format($abl_int,0) ?> Ha</span>
                        <strong>|</strong> Akt Bi :<span style="margin-left:10px"><?php echo number_format($abi_int,0) ?> Ha</span>
                        <strong>|</strong> Var :<span style="margin-left:5px;color:<?php if($var_int>0){echo '#0F0';}else{echo '#F00';} ?>">
                        <?php if($var_int>0){echo '▲';}elseif($var_int<0){echo '▼';} ?> </span>
						<span style="color:<?php if($var_int>0){echo '#00F';}else{echo '#F00';} ?>"><?php echo number_format($var_int,0,",",".") ?> Ha</span>                        
                                <canvas id="luas"></canvas>                     
                                                                                                                                           
<div class="table-responsiveX">        
<table id="example" class="element table-bordered" width="100%"> 
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Target<br>Panen</th>
<th style="vertical-align:middle;text-align:center" colspan="5">LUAS DIPANEN HARIAN</th>
<tr class="text-white" style="border: 1px solid black">
<?php
//if($w0<=5){$wa = 1; $wb = 4;}else{$wa = $w0-5; $wb = $w0;}
if($w0<=3){$wa = 1; $wb = 3;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){
echo '<th style="vertical-align:middle;text-align:center">Tgl<br><strong>'.$ms.'</strong></th>'; } ?>
<th style="vertical-align:middle;text-align:center">%</th>
</tr>
</thead>
<tbody>
<?php
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='REGION' order by bg ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (ar='$pu' and em='ESTATE') or (ar='$pu' and em='DIVISI' and kkr='AKTIF') order by ar ");
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}
$no = 0;
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $no++;
if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($region,0,3)=='BGA'){ $esum = "id_area>'' "; $msum = "id_area>'' "; $tsum = "id_area>'' ";}
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $esum = "id_lokasi='".$region."'"; $msum = "id_lokasi='".$region."'";  $tsum = "id_lokasi='".$region."'";}
elseif(substr($region,0,3)=='REG'){ $esum = "id_region='".$region."'"; $msum = "id_region='".$region."'"; $tsum = "id_region='".$region."'";}
elseif(substr($region,0,3)=='ARE'){ $esum = "id_area='".$region."'"; $msum = "id_area='".$region."'"; $tsum = "id_area='".$region."'";}
else{$esum = $est."='".$region."'"; $msum = "mill='".$region."'"; $tsum = "traksi='".$region."'";}
//sd bulan lalu
$vpt1 = mysqli_query($conn, "SELECT sum($ptg1) as tg FROM db_panen where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and detail='Luas Dipanen' ");
if(mysqli_num_rows($vpt1)==0){$ahi=0;}else{while ($hpt1 = mysqli_fetch_array($vpt1)){$ahi = $hpt1['tg']; } }
$vpt2 = mysqli_query($conn, "SELECT sum(target_panen) as tgp FROM db_panen_bln where ".$esum." and ket='Aktual' and detail='Luas Target Panen' and tahun='$thn1' ");
if(mysqli_num_rows($vpt2)==0){$thi=0;}else{while ($hpt2 = mysqli_fetch_array($vpt2)){$thi = $hpt2['tgp']; } }
if($ahi>0 and $thi>0){$persen1 = round(($ahi/$thi)*100,2);}else{$persen1 = 0;}

if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo str_replace("rea ","R",uk($region)); ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
<?php if($thi==0){echo '';}else{echo number_format(round($thi,0),0,",",".");} ?></td> 
<?php
if($w0<=3){$wa = 1; $wb = 3;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $panen = 'tgl'.$ms;
$Crh = mysqli_query($conn, "SELECT sum($panen) as panen FROM db_panen where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and detail='Luas Dipanen' ");	
while ($cr = mysqli_fetch_array($Crh)){$luas = $cr['panen']; }
if($luas==0){$clr = '#FFF'; }else{$clr = ''; }  ?>
<td style="vertical-align:middle;text-align:right;color:<?php echo $clr ?>;background-color:<?php echo $bb ?>"><?php if($luas==0){echo '';}else{echo number_format($luas,0);} ?></td>
<?php } ?>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($persen1==0){echo '';}else{echo round($persen1,0).'%';} ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>
</div>
</div></div></div>

<div class="col-lg-4">
<div class="card">
<div class="card-body">
<h5 class="card-title"><strong>PUSINGAN PANEN > 9 HARI (Ha)</strong></h5>
                        Akt BL :<span style="margin-left:10px"><?php echo number_format($abl_ext,0) ?> Ha</span>
                        <strong>|</strong> Akt Bi :<span style="margin-left:10px"><?php echo number_format($abi_ext,0) ?> Ha</span>
                        <strong>|</strong> Var :<span style="margin-left:5px;color:<?php if($var_ext<0){echo '#0F0';}else{echo '#F00';} ?>">
                        <?php if($var_ext>0){echo '▲';}elseif($var_ext<0){echo '▼';} ?> </span>
						<span style="color:<?php if($var_ext<0){echo '#00F';}else{echo '#F00';} ?>"><?php echo number_format($var_ext,0) ?> Ha</span>                    
                                <canvas id="pusingan"></canvas>

<div class="table-responsiveX">        
<table id="example" class="element table-bordered" width="100%">
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Luas<br>Panen</th>
<th style="vertical-align:middle;text-align:center" colspan="5">PUSINGAN PANEN > 9 HARI</th>
<tr class="text-white" style="border: 1px solid black">
<?php
//if($w0<=5){$wa = 1; $wb = 4;}else{$wa = $w0-5; $wb = $w0;}
if($w0<=3){$wa = 1; $wb = 3;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){
echo '<th style="vertical-align:middle;text-align:center">Tgl<br><strong>'.$ms.'</strong></th>'; } ?>
<th style="vertical-align:middle;text-align:center">%</th>
</tr>
</thead>
<tbody>
<?php $no=0;
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='REGION' order by bg ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (ar='$pu' and em='ESTATE') or (ar='$pu' and em='DIVISI' and kkr='AKTIF') order by ar ");
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $no++;
if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($region,0,3)=='BGA'){ $esum = "id_area>'' "; $msum = "id_area>'' "; $tsum = "id_area>'' ";}
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $esum = "id_lokasi='".$region."'"; $msum = "id_lokasi='".$region."'";  $tsum = "id_lokasi='".$region."'";}
elseif(substr($region,0,3)=='REG'){ $esum = "id_region='".$region."'"; $msum = "id_region='".$region."'"; $tsum = "id_region='".$region."'";}
elseif(substr($region,0,3)=='ARE'){ $esum = "id_area='".$region."'"; $msum = "id_area='".$region."'"; $tsum = "id_area='".$region."'";}
else{$esum = $est."='".$region."'"; $msum = "mill='".$region."'"; $tsum = "traksi='".$region."'";}
//sd bulan lalu
$vpt1 = mysqli_query($conn, "SELECT sum($ptg1) as ptg1 FROM db_panen where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PUS9' ");
if(mysqli_num_rows($vpt1)==0){$ahi=0;}else{while ($hpt = mysqli_fetch_array($vpt1)){$ahi = $hpt['ptg1']; } }
$vpt2 = mysqli_query($conn, "SELECT sum(b1) as b1 FROM db_panen_bln where tahun='$thn1' and ".$esum." and ket='Aktual' and detail='Luas Tanaman' ");
if(mysqli_num_rows($vpt2)==0){$pnn=0;}else{while ($hpt = mysqli_fetch_array($vpt2)){$pnn = $hpt['b1']; } }
if($ahi==0 or $pnn==0){$persen1 = 0;}else{$persen1 = ($ahi/$pnn)*100;} 

if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;width:100;background-color:<?php echo $bb ?>"><?php echo str_replace("rea ","R",uk($region)); ?></td> 
<td style="vertical-align:middle;text-align:right;color:<?php if($pnn>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($pnn==0){echo '';}else{echo number_format(round($pnn,0),0,",",".");} ?></td> 
<?php
if($w0<=3){$wa = 1; $wb = 3;}else{$wa = $w0-3; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $panen = 'tgl'.$ms;
$Crh = mysqli_query($conn, "SELECT sum($panen) as panen FROM db_panen where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PUS9' ");	
while ($cr = mysqli_fetch_array($Crh)){$luas = $cr['panen']; }
if($luas==0){$clr = '#FFF';}else{$clr = '';} ?>
<td style="vertical-align:middle;text-align:right;color:<?php echo $clr ?>;background-color:<?php echo $bb ?>"><?php if($luas==0){echo '';}else{echo number_format($luas,0);} ?></td>
<?php } ?>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($persen1==0){echo '';}else{echo round($persen1,0).'%';} ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table> 
</div>                            
</div></div></div>

<div class="col-lg-4">
<div class="card">
<div class="card-body">
<h5 class="card-title"><strong>RIPENESS (%)</strong></h5>
                        Akt BL :<span style="margin-left:10px"><?php echo round($abl_rst,2) ?></span>
                        <strong>|</strong> Akt Bi :<span style="margin-left:10px"><?php echo round($abi_rst,2) ?></span>
                        <strong>|</strong> Var :<span style="margin-left:5px;color:<?php if($var_rst>0){echo '#0F0';}else{echo '#F00';} ?>">
                        <?php if($var_rst>0){echo '▲';}elseif($var_rst<0){echo '▼';} ?> </span>
						<span style="color:<?php if($var_rst>0){echo '#00F';}else{echo '#F00';} ?>"><?php echo round($var_rst,2) ?></span>                                               
                                <canvas id="ripeness"></canvas>

<div class="table-responsiveX">        
<table id="example" class="element table-bordered" width="100%">  
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Std</th>
<th style="vertical-align:middle;text-align:center" colspan="4">RIPENESS</th>
<th style="vertical-align:middle;text-align:center" colspan="2">REKAP</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center">HL</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">-<br>-</th>
<th style="vertical-align:middle;text-align:center">Hi-HL</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
</tr>
</thead>
<tbody>
<?php $no=0;
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='REGION' order by bg ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (ar='$pu' and em='ESTATE') or (ar='$pu' and em='DIVISI' and kkr='AKTIF') order by ar ");
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $no++;

$t1 = mysqli_query($conn, "SELECT sum($ptg1) as Pptg1, sum($ptg2) as Pptg2, sum($tsdhi) as Ptshi FROM 
db_mutubuah where periode='$bln1' and estate='$region' and ket='Aktual' and detail='Ripeness' ");
while ($pt1 = mysqli_fetch_array($t1)){$Chi = $pt1['Pptg1']; $Chl = $pt1['Pptg2']; $nshi = $pt1['Ptshi']; }
//-----------------------------------------------------------------
$jshi = 0;
for($ns = 1; $ns<=$w0;$ns++){ $tgl = 'tgl'.$ns;
$bfr0 = mysqli_query($conn, "SELECT * FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and detail='Ripeness' ");	
while ($bfr = mysqli_fetch_array($bfr0)){$n0 = $bfr[$tgl]; if($n0==0){$jshi=$jshi;}else{$jshi++; } }  }//JUMLAH LEBIH DARI NOL
if($nshi==0 or $jshi==0){$shi=0;}else{$shi = $nshi/$jshi;}

$bfr1 = mysqli_query($conn, "SELECT sum($sbl) as sbl  FROM db_mutubuah_bln WHERE tahun='$thn1' and estate='$region' and ket='Aktual' and detail='Ripeness' ");	
while ($bfr2 = mysqli_fetch_array($bfr1)){ if($bfr2['sbl']==0){$sbl=0;}else{$sbl = $bfr2['sbl']; } }
if(($sbl or $shi)==0){$sbi=0;}else{$sbi= ($sbl+$shi)/$bln1;}
//-----------------------------------------------------------------
if($Chi <> 0 and $Chl <> 0){$Chivshl = $Chi-$Chl;}else{$Chivshl = 0;}
if($Chivshl<0){$Cfn = '#FFF'; $Cwn = '#F00';}elseif($Chivshl>0){ $Cfn = '#000'; $Cwn = '#0F0';}else{ $Cfn = '#000'; $Cwn = '';}

	if($Chi>$poor1 and $Chi<=$poor2 ){$Cfp1 = '#FFF'; $Cwp1 = $merah;}
elseif($Chi>$sati1 and $Chi<=$sati2 ){$Cfp1 = '#000'; $Cwp1 = $lime;}
elseif($Chi>$fair1 and $Chi<=$fair2 ){$Cfp1 = '#000'; $Cwp1 = $kuning;}
elseif($Chi>$good1 and $Chi<=$good2 ){$Cfp1 = '#000'; $Cwp1 = $hijau;}
								 else{$Cfp1 = '#FFF'; $Cwp1 = '';}
	if($Chl>$poor1 and $Chl<=$poor2 ){$Cfp2 = '#FFF'; $Cwp2 = $merah;}
elseif($Chl>$sati1 and $Chl<=$sati2 ){$Cfp2 = '#000'; $Cwp2 = $lime;}
elseif($Chl>$fair1 and $Chl<=$fair2 ){$Cfp2 = '#000'; $Cwp2 = $kuning;}
elseif($Chl>$good1 and $Chl<=$good2 ){$Cfp2 = '#000'; $Cwp2 = $hijau;}
								 else{$Cfp2 = '#FFF'; $Cwp2 = '';}
	if($shi>$poor1 and $shi<=$poor2 ){$fp2 = '#FFF'; $wp2 = $merah;}
elseif($shi>$sati1 and $shi<=$sati2 ){$fp2 = '#000'; $wp2 = $lime;}
elseif($shi>$fair1 and $shi<=$fair2 ){$fp2 = '#000'; $wp2 = $kuning;}
elseif($shi>$good1 and $shi<=$good2 ){$fp2 = '#000'; $wp2 = $hijau;}
								 else{$fp2 = '#FFF'; $wp2 = '';}
	if($sbi>$poor1 and $sbi<=$poor2 ){$fp3 = '#FFF'; $wp3 = $merah;}
elseif($sbi>$sati1 and $sbi<=$sati2 ){$fp3 = '#000'; $wp3 = $lime;}
elseif($sbi>$fair1 and $sbi<=$fair2 ){$fp3 = '#000'; $wp3 = $kuning;}
elseif($sbi>$good1 and $sbi<=$good2 ){$fp3 = '#000'; $wp3 = $hijau;}
								else{$fp3 = '#FFF'; $wp3 = '';}

if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
	
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo str_replace("rea ","R",uk($region)); ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">80.00</td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $Cwp2 ?>;color:<?php echo $Cfp2 ?>">
<?php if($Chl==0){echo '';}else{echo number_format($Chl,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $Cwp1 ?>;color:<?php echo $Cfp1 ?>">
<?php if($Chi==0){echo '';}else{echo number_format($Chi,2);} ?></td>
<td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php if($Chivshl>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($Chivshl>0){ echo '▲';}elseif($Chivshl<0){ echo '▼';}else{echo '';} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $Cwn ?>;color:<?php echo $Cfn ?>"><?php if($Chivshl==0){echo '';}else{echo number_format($Chivshl,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wp2 ?>;color:<?php echo $fp2 ?>"><?php if($shi==0){echo '';}else{echo number_format($shi,2);} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wp3 ?>;color:<?php echo $fp3 ?>"><?php if($sbi==0){echo '';}else{echo number_format($sbi,2);} ?></td>

 </tr>
 <?php } ?>
 </tbody>
</table>  
</div>                              
</div></div></div>
</div></div></section>

<?php $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln2' and ket<>'M' and ket<>'L' ");	
while ($fr = mysqli_fetch_array($fr0)){$result1[] = $fr; }
for($ms = 1; $ms<=$w0;$ms++){	
$fr1 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' and ket<>'M' and ket<>'L'  ");	
while ($fr2 = mysqli_fetch_array($fr1)){$result2[] = $fr2;   } } ?>
<script>
if ($("#luas").length) {
var ctx = document.getElementById("luas").getContext("2d");
var myChart = new Chart(ctx, {
type: "line",
data: {
labels: [<?php 
	foreach($result1 as $a1){ $act1 = 'tgl'.$a1['tgl']; 
	$ac1 = mysqli_query($conn, "SELECT sum($act1) as act1 FROM db_panen WHERE tahun='$thn1' and periode='$bln2' and ".$esumt." and ket='Aktual' and detail='Luas Dipanen' "); 
	while ($nb1 = mysqli_fetch_array($ac1)){ if($nb1['act1']>0){echo str_replace("tgl","",$act1).',';} } } 
	foreach($result2 as $a2){ $act2 = 'tgl'.$a2['tgl'];
	$ac2 = mysqli_query($conn, "SELECT sum($act2) as act2 FROM db_panen WHERE tahun='$thn1' and periode='$bln1' and ".$esumt." and ket='Aktual' and detail='Luas Dipanen' ");	
	while ($nb2 = mysqli_fetch_array($ac2)){ if($nb2['act2']>0){echo str_replace("tgl","",$act2).',';} } }
?>],
datasets: [
{label: "Budget",
	data: [<?php 
	$tgt = mysqli_query($conn, "SELECT sum(target_panen) as tgp FROM db_panen_bln WHERE tahun='$thn1' and ".$esumt." and ket='Aktual' and detail='Luas Target Panen' ");
	while ($nt1 = mysqli_fetch_array($tgt)){$tgtp = $nt1['tgp'];}
	foreach($result1 as $a3){ $act3 = 'tgl'.$a3['tgl']; 
	$ac3 = mysqli_query($conn, "SELECT sum($act3) as act3 FROM db_panen WHERE tahun='$thn1' and periode='$bln2' and ".$esumt." and ket='Aktual' and detail='Luas Dipanen' "); 
	while ($nb3 = mysqli_fetch_array($ac3)){ if($nb3['act3']>0){echo round($tgtp,0).',';} } } 
	foreach($result2 as $a4){ $act4 = 'tgl'.$a4['tgl'];
	$ac4 = mysqli_query($conn, "SELECT sum($act4) as act4 FROM db_panen WHERE tahun='$thn1' and periode='$bln1' and ".$esumt." and ket='Aktual' and detail='Luas Dipanen' ");	
	while ($nb4 = mysqli_fetch_array($ac4)){ if($nb4['act4']>0){echo round($tgtp,0).',';} } }
	?>],
	backgroundColor: "rgba(255, 64, 123,0)",
	borderColor: "rgba(255, 64, 123,1)",
	pointRadius: 0, borderWidth: 6 },
{label: "Aktual",
	data: [<?php 
	foreach($result1 as $a5){ $act5 = 'tgl'.$a5['tgl']; 
	$ac5 = mysqli_query($conn, "SELECT sum($act5) as act5 FROM db_panen WHERE tahun='$thn1' and periode='$bln2' and ".$esumt." and ket='Aktual' and detail='Luas Dipanen' "); 
	while ($nb5 = mysqli_fetch_array($ac5)){ if($nb5['act5']>0){echo round($nb5['act5'],0).',';} } } 
	foreach($result2 as $a6){ $act6 = 'tgl'.$a6['tgl']; 
	$ac6 = mysqli_query($conn, "SELECT sum($act6) as act6 FROM db_panen WHERE tahun='$thn1' and periode='$bln1' and ".$esumt." and ket='Aktual' and detail='Luas Dipanen' "); 
	while ($nb6 = mysqli_fetch_array($ac6)){ if($nb6['act6']>0){echo round($nb6['act6'],0).',';} } }  
	?>],
	backgroundColor: "rgba(0, 0, 255,0.1)",
	borderColor: "rgba(89, 105, 255,1)",
	pointRadius: 4, borderWidth: 5 },
		  ] },

options: {
responsive: true,	
tooltips: {mode: 'index',intersect: false, 
callbacks: {label: function(tooltipItem, data) {return currency(tooltipItem.yLabel,'.');}} },
hover: {mode: 'nearest',intersect: false},
legend: {display: true, position: "top",
} }				
		
		 }); }	
//----------------------------------------------------------			
if ($("#pusingan").length) {
var ctx = document.getElementById("pusingan").getContext("2d");
var myChart = new Chart(ctx, {
type: "line",
data: {
labels: [<?php 
	foreach($result1 as $a1){ $act1 = 'tgl'.$a1['tgl']; 
	$ac1 = mysqli_query($conn, "SELECT sum($act1) as act1 FROM db_panen WHERE tahun='$thn1' and periode='$bln2' and ".$esumt." and ket='Aktual' and detail='Pusingan > 9 hari' "); 
	while ($nb1 = mysqli_fetch_array($ac1)){ if($nb1['act1']>0){echo str_replace("tgl","",$act1).',';} } } 
	foreach($result2 as $a2){ $act2 = 'tgl'.$a2['tgl'];
	$ac2 = mysqli_query($conn, "SELECT sum($act2) as act2 FROM db_panen WHERE tahun='$thn1' and periode='$bln1' and ".$esumt." and ket='Aktual' and detail='Pusingan > 9 hari' ");	
	while ($nb2 = mysqli_fetch_array($ac2)){ if($nb2['act2']>0){echo str_replace("tgl","",$act2).',';} } }
?>],
datasets: [
{label: "Luas (Ha)",
	data: [<?php 
	foreach($result1 as $a3){ $act3 = 'tgl'.$a3['tgl']; 
	$ac3 = mysqli_query($conn, "SELECT sum($act3) as act3 FROM db_panen WHERE tahun='$thn1' and periode='$bln2' and ".$esumt." and ket='Aktual' and detail='Pusingan > 9 hari' "); 
	while ($nb3 = mysqli_fetch_array($ac3)){ if($nb3['act3']>0){echo round($nb3['act3'],0).',';} } } 
	foreach($result2 as $a4){ $act4 = 'tgl'.$a4['tgl'];
	$ac4 = mysqli_query($conn, "SELECT sum($act4) as act4 FROM db_panen WHERE tahun='$thn1' and periode='$bln1' and ".$esumt." and ket='Aktual' and detail='Pusingan > 9 hari' ");	
	while ($nb4 = mysqli_fetch_array($ac4)){ if($nb4['act4']>0){echo round($nb4['act4'],0).',';} } }
	?>],
	backgroundColor: "rgba(255, 64, 123,0.3)",
	borderColor: "rgba(255, 64, 123,1)",
	pointRadius: 4, borderWidth: 6 },
		  ] },

options: {
responsive: true,	
tooltips: {mode: 'index',intersect: false, 
callbacks: {label: function(tooltipItem, data) {return currency(tooltipItem.yLabel,'.');}} },
hover: {mode: 'nearest',intersect: false},
legend: {display: true, position: "top",
} }				
		
		 }); }	
//----------------------------------------------------------			
if ($("#ripeness").length) {
var ctx = document.getElementById("ripeness").getContext("2d");
var myChart = new Chart(ctx, {
type: "line",
data: {
labels: [<?php 
	foreach($result1 as $a1){ $act1 = 'tgl'.$a1['tgl']; 
	$ac1 = mysqli_query($conn, "SELECT sum($act1) as act1 FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln2' and estate='$pu' and ket='Aktual' and detail='Ripeness' "); 
	while ($nb1 = mysqli_fetch_array($ac1)){ if($nb1['act1']>0){echo str_replace("tgl","",$act1).',';} } } 
	foreach($result2 as $a2){ $act2 = 'tgl'.$a2['tgl'];
	$ac2 = mysqli_query($conn, "SELECT sum($act2) as act2 FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and ket='Aktual' and detail='Ripeness' ");	
	while ($nb2 = mysqli_fetch_array($ac2)){ if($nb2['act2']>0){echo str_replace("tgl","",$act2).',';} } }
?>],
datasets: [
{label: "Standar",
	data: [<?php 
	foreach($result1 as $a3){ $act3 = 'tgl'.$a3['tgl']; 
	$ac3 = mysqli_query($conn, "SELECT sum($act3) as act3 FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln2' and estate='$pu' and ket='Aktual' and detail='Ripeness' "); 
	while ($nb3 = mysqli_fetch_array($ac3)){ if($nb3['act3']>0){echo '80,';} } } 
	foreach($result2 as $a4){ $act4 = 'tgl'.$a4['tgl'];
	$ac4 = mysqli_query($conn, "SELECT sum($act4) as act4 FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and ket='Aktual' and detail='Ripeness' ");	
	while ($nb4 = mysqli_fetch_array($ac4)){ if($nb4['act4']>0){echo '80,';} } }
	?>],
	backgroundColor: "rgba(255, 64, 123,0)",
	borderColor: "rgba(255, 64, 123,1)",
	pointRadius: 0, borderWidth: 6 },
{label: "Aktual",
	data: [<?php 
	foreach($result1 as $a5){ $act5 = 'tgl'.$a5['tgl']; 
	$ac5 = mysqli_query($conn, "SELECT sum($act5) as act5 FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln2' and estate='$pu' and ket='Aktual' and detail='Ripeness' "); 
	while ($nb5 = mysqli_fetch_array($ac5)){ if($nb5['act5']>0){echo round($nb5['act5'],2).',';} } } 
	foreach($result2 as $a6){ $act6 = 'tgl'.$a6['tgl']; 
	$ac6 = mysqli_query($conn, "SELECT sum($act6) as act6 FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and ket='Aktual' and detail='Ripeness' "); 
	while ($nb6 = mysqli_fetch_array($ac6)){ if($nb6['act6']>0){echo round($nb6['act6'],2).',';} } }  
	?>],
	backgroundColor: "rgba(0, 0, 255,0.1)",
	borderColor: "rgba(89, 105, 255,1)",
	pointRadius: 4, borderWidth: 5 },
		  ] },

options: {
responsive: true,	
tooltips: {mode: 'index',intersect: false, 
//callbacks: {label: function(tooltipItem, data) {return currency(tooltipItem.yLabel,'.');}}
 },
hover: {mode: 'nearest',intersect: false},
legend: {display: true, position: "top",
} }				
		
		 }); }			
</script>
<script type="text/javascript">
//---------------------------------------------------
$(document).ready(function () {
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