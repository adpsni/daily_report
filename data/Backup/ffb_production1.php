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
if($bln1==1){$bln2=12;}else{$bln2=$bln1-1;}
$tsdhi = sdhi($w0);
$bl = 'b'.$bln2;
$sbl = sdbl($bln1);

if(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'ARE' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
if(strlen($pu)==4){$pd='LEFT(estate,4)';}else{$pd = 'estate';} }else{$est='estate'; }
if(substr($pu,0,3)=='BGA'){ $dsum = "id_area>'' "; $msum = "id_area>'' ";}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){ $dsum = "id_lokasi='".$pu."'"; $msum = "id_lokasi='".$pu."'";}
elseif(substr($pu,0,3)=='REG'){ $dsum = "id_region='".$pu."'"; $msum = "id_region='".$pu."'";}
elseif(substr($pu,0,3)=='ARE'){ $dsum = "id_area='".$pu."'"; $msum = "id_area='".$pu."'";}
else{$dsum = $pd."='".$pu."'"; $msum = "mill='".$pu."'";}

if($bln1==1){
$v1 = mysqli_query($conn, "SELECT sum(b12) as abl FROM db_produksi_aktual_bulanan where tahun='$thn2' and ".$dsum." and ket='Aktual' and detail='Produksi (Ton)' ");
}else{
$v1 = mysqli_query($conn, "SELECT sum($bl) as abl FROM db_produksi_aktual_bulanan where tahun='$thn1' and ".$dsum." and ket='Aktual' and detail='Produksi (Ton)' "); }
while ($hp1 = mysqli_fetch_array($v1)){$abl_int = $hp1['abl']; }
$v2 = mysqli_query($conn, "SELECT sum($tsdhi) as abi FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ".$dsum." and ket='Aktual' and detail='Produksi (Ton)' ");
while ($hp2 = mysqli_fetch_array($v2)){$abi_int = $hp2['abi']; }
if($abl_int==0 or $abi_int==0){$var_int=0;}else{$var_int = (($abi_int-$abl_int)/$abl_int)*100;}

$v3 = mysqli_query($conn, "SELECT sum($bl) as abl FROM db_mill_bln where tahun='$thn1' and ".$msum." and ket='Aktual' and detail='TBS EKSTERNAL' ");
while ($hp3 = mysqli_fetch_array($v3)){$abl_ext = $hp3['abl']; }
$v4 = mysqli_query($conn, "SELECT sum($tsdhi) as abi FROM db_mill where tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='TBS EKSTERNAL' ");
while ($hp4 = mysqli_fetch_array($v4)){$abi_ext = $hp4['abi']; }
if($abl_ext==0 or $abi_ext==0){$var_ext=0;}else{$var_ext = (($abi_ext-$abl_ext)/$abl_ext)*100;}

$v5 = mysqli_query($conn, "SELECT sum($ptg1) as ahi, sum($ptg2) as ahl FROM db_panen where tahun='$thn1' and periode='$bln1' and ".$dsum." and ket='Aktual' and detail='Restan Ton' ");
while ($hp5 = mysqli_fetch_array($v5)){$ahi_rst = $hp5['ahi']; $ahl_rst = $hp5['ahl']; }
if($ahi_rst==0 or $ahl_rst==0){$var_rst=0;}else{$var_rst = ($ahi_rst-$ahl_rst);} ?>

<main id="main" class="main">
<div class="pagetitle">
<h1>FFB PRODUCTION</h1>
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

<?php // Layout 4 = tiga layar | 6 = dua layar ?>
<section class="section">
<div class="row">

<div class="col-lg-4">
<div class="card">
<div class="card-body">
<h5 class="card-title"><strong>PRODUKSI TBS INTERNAL (TON)</strong></h5>
              
Akt BL :<span style="margin-left:10px"><?php echo number_format($abl_int,0) ?></span>
<strong>|</strong> Akt Bi :<span style="margin-left:10px"><?php echo number_format($abi_int,0) ?></span>
<strong>|</strong> Var :<span style="margin-left:5px;color:<?php if($var_int>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($var_int>0){echo '▲';}elseif($var_int<0){echo '▼';} ?> </span>
<span style="color:<?php if($var_int>0){echo '#00F';}else{echo '#F00';} ?>"><?php echo number_format($var_int,2,",",".") ?></span>
<canvas id="ffb_prod_int"></canvas>
                                                   
<div class="table-responsiveX">       
<table id="example" class="element table-bordered" width="100%"> 
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">sdBi<br><?php echo $thn2 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="4">BULAN INI</th>
<th style="vertical-align:middle;text-align:center" colspan="2">TOTAL <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br><?php echo $thn2 ?><br>sdBi %</th>
<th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center">HL</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Hi-HL</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>

<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
</tr>
</thead>
<tbody>
<?php //------------------------------------- TBS INTERNAL									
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
elseif(substr($region,0,3)=='Are'){ $esum = "id_area='".$region."'"; $msum = "id_area='".$region."'"; $tsum = "id_area='".$region."'";}
else{$esum = $est."='".$region."'"; $msum = "mill='".$region."'"; $tsum = "traksi='".$region."'";}

$vpt1 = mysqli_query($conn, "SELECT sum($ptg1) as ptg1,sum($ptg2) as ptg2 FROM db_produksi_aktual_harian where 
		tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' ");
while ($hpt = mysqli_fetch_array($vpt1)){$hi = $hpt['ptg1']; $hl = $hpt['ptg2']; }
$vpt2 = mysqli_query($conn, "SELECT sum($tsdhi) as atlsdhi FROM db_produksi_aktual_harian where tahun='$thn2' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' ");
$vpt3 = mysqli_query($conn, "SELECT sum($tsdhi) as atisdhi FROM db_produksi_aktual_harian where tahun='$thn1' and  periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' ");
$vpt4 = mysqli_query($conn, "SELECT sum($tsdhi) as btisdhi FROM db_produksi_budget_harian where tahun='$thn1' and  periode='$bln1' and ".$esum." and ket='Budget' and id_detail='PRDT' ");
while ($hpt2 = mysqli_fetch_array($vpt2)){$atlsdhi = $hpt2['atlsdhi']; }
while ($hpt3 = mysqli_fetch_array($vpt3)){$atisdhi = $hpt3['atisdhi']; }
while ($hpt4 = mysqli_fetch_array($vpt4)){$btisdhi = $hpt4['btisdhi']; }
$vpt5 = mysqli_query($conn, "SELECT sum($sbl) as atlsdbl FROM db_produksi_aktual_bulanan where tahun='$thn2' and ".$esum." and ket='Aktual' and id_detail='PRDT' ");
$vpt6 = mysqli_query($conn, "SELECT sum($sbl) as atisdbl FROM db_produksi_aktual_bulanan where tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' ");
$vpt7 = mysqli_query($conn, "SELECT sum($sbl) as btisdbl FROM db_produksi_budget_bulanan where tahun='$thn1' and ".$esum." and ket='Budget' and id_detail='PRDT' ");
if(mysqli_num_rows($vpt5)==0){$atlsdbl=0;}else{while ($hpt5 = mysqli_fetch_array($vpt5)){$atlsdbl = $hpt5['atlsdbl'];} }
if(mysqli_num_rows($vpt6)==0){$atisdbl=0;}else{while ($hpt6 = mysqli_fetch_array($vpt6)){$atisdbl = $hpt6['atisdbl'];} }
if(mysqli_num_rows($vpt7)==0){$btisdbl=0;}else{while ($hpt7 = mysqli_fetch_array($vpt7)){$btisdbl = $hpt7['btisdbl'];} }
$atlsdbi = $atlsdbl+$atlsdhi;
$atisdbi = $atisdbl+$atisdhi;
$btisdbi = $btisdbl+$btisdhi;
if($hi >0 and $hl >0){$hivshl = round($hi-$hl,0);}else{$hivshl = 0;}
if($hivshl<0){$fn = '#FFF'; $wn = '#F00';}elseif($hivshl>0){ $fn = '#000'; $wn = '#0F0';} else{ $fn = '#FFF'; $wn = '';} 
if($atisdbi == 0 or $atlsdbi == 0){ $persentl = 0; }else{ $persentl = round(($atisdbi/$atlsdbi)*100,0); }
if($persentl>0 and $persentl<=90 ){//merah
	$fp1 = '#FFF'; $wp1 = '#F00';}
elseif($persentl>90 and $persentl<=100 ){//kuning
$fp1 = '#000'; $wp1 = '#FF0';}	
else{ $fp1 = '#000'; $wp1 = '#0F0';}	
if($atisdhi == 0 or $btisdhi == 0){ $persensdhi = 0; }else{ $persensdhi = round(($atisdhi/$btisdhi)*100,0); }
if($persensdhi>0 and $persensdhi<=90 ){//merah
	$fp2 = '#FFF'; $wp2 = '#F00';}
elseif($persensdhi>90 and $persensdhi<=100 ){//kuning
$fp2 = '#000'; $wp2 = '#FF0';}	
else{ $fp2 = '#000'; $wp2 = '#0F0';	}
if($atisdbi == 0 or $btisdbi == 0){ $persensdbi = 0; }else{ $persensdbi = round(($atisdbi/$btisdbi)*100,0); }
if($persensdbi>0 and $persensdbi<=90 ){//merah
	$fp3 = '#FFF'; $wp3 = '#F00';}
elseif($persensdbi>90 and $persensdbi<=100 ){//kuning
$fp3 = '#000'; $wp3 = '#FF0';}	
else{ $fp3 = '#000'; $wp3 = '#0F0';	}
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td  style="vertical-align:middle;text-align:center;width:10;background-color:<?php echo $bb ?>"><?php echo str_replace("rea ","R",uk($region)); ?></td> 
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($atlsdbi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($atlsdbi==0){echo '';}else{echo number_format($atlsdbi,0);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($hl>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($hl==0){echo '';}else{echo number_format($hl,0);}  ?></td> 
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($hi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($hi==0){echo '';}else{echo number_format($hi,0);}  ?></td>
<td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php if($hivshl>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($hivshl>0){ echo '▲';}elseif($hivshl<0){ echo '▼';}else{echo '';}	 ?></td>
<td style="vertical-align:middle;text-align:right;width:50;background-color:<?php echo $bb ?>;background:<?php echo $wn ?>;color:<?php echo $fn ?>">
<?php if($hivshl==0){echo '';}else{echo number_format($hivshl,0);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($atisdhi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($atisdhi==0){echo '';}else{echo number_format($atisdhi,0);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($atisdbi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($atisdbi==0){echo '';}else{echo number_format($atisdbi,0);} ?></td>
<td style="vertical-align:middle;text-align:center;width:5;background-color:<?php echo $bb ?>;background:<?php echo $wp1 ?>;color:<?php echo $fp1 ?>">
<?php if($persentl==0){echo '';}else{echo $persentl;} ?></td>
<td style="vertical-align:middle;text-align:center;width:5;background-color:<?php echo $bb ?>;background:<?php echo $wp2 ?>;color:<?php echo $fp2 ?>">
<?php if($persensdhi==0){echo '';}else{echo $persensdhi;} ?></td>
<td style="vertical-align:middle;text-align:center;width:5;background-color:<?php echo $bb ?>;background:<?php echo $wp3 ?>;color:<?php echo $fp3 ?>">
<?php if($persensdbi==0){echo '';}else{echo $persensdbi;}  ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>
</div>
</div></div></div>

<div class="col-lg-4">
<div class="card">
<div class="card-body">
<h5 class="card-title"><strong>PRODUKSI TBS EKSTERNAL (TON)</strong></h5>
                   
Akt BL :<span style="margin-left:10px"><?php echo number_format($abl_ext,0) ?></span>
<strong>|</strong> Akt Bi :<span style="margin-left:10px"><?php echo number_format($abi_ext,0) ?></span>
<strong>|</strong> Var :<span style="margin-left:5px;color:<?php if($var_ext>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($var_ext>0){echo '▲';}elseif($var_ext<0){echo '▼';} ?> </span>
<span style="color:<?php if($var_ext>0){echo '#00F';}else{echo '#F00';} ?>"><?php echo number_format($var_ext,2,",",".") ?></span>
<canvas id="ffb_prod_ext"></canvas>

<div class="table-responsiveX">        
<table id="example" class="element table-bordered" width="100%"> 
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">sdBi<br><?php echo $thn2 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="4">BULAN INI</th>
<th style="vertical-align:middle;text-align:center" colspan="2">TOTAL <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br><?php echo $thn2 ?><br>sdBi %</th>
<th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center">HL</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Hi-HL</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>

<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
</tr>
</thead>
<tbody>
<?php $no = 0;//------------------------------------- TBS EKSTERNAL								
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where (em='BGA' or em='REGION') and ket_mill='' order by bg ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or (rank='REG' and ket_mill='') or (rank='AREA' and ket_mill='') or (rank='MILL' and ket_mill=''))  order by data_order,kelompok "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu' and ket_mill='') or (rank='MILL' and reg='$pu' and ket_mill='') order by data_order,kelompok ");
}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' and ket_mill='' or (kelompok='$pu' and em='MILL') order by ar ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' and ket_mill='' or(kelompok='$pu' and kkr='AKTIF')  ");	}	
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $no++;
//if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
//if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($region,0,3)=='BGA'){  $msum = "id_area>'' "; }
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $msum = "id_lokasi='".$region."'";}
elseif(substr($region,0,3)=='REG'){ $msum = "id_region='".$region."'"; }
elseif(substr($region,0,3)=='Are'){ $msum = "id_area='".$region."'";}
else{ $msum = "mill='".$region."'"; }

$Bvpt1 = mysqli_query($conn, "SELECT sum($ptg1) as ptg1, sum($ptg2) as ptg2 FROM db_mill where tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='TBS EKSTERNAL' ");
//if($tp['em']=='ESTATE'){$Bhi =0; $Bhl =0;}else{
if(mysqli_num_rows($Bvpt1)==0){$Bhi =0; $Bhl =0;}else{
	while ($Bhpt = mysqli_fetch_array($Bvpt1)){$Bhi = $Bhpt['ptg1']; $Bhl = $Bhpt['ptg2']; } } 
	//}
$Bvpt2 = mysqli_query($conn, "SELECT sum($tsdhi) as Batlsdhi FROM db_mill where tahun='$thn2' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='TBS EKSTERNAL' ");
$Bvpt3 = mysqli_query($conn, "SELECT sum($tsdhi) as Batisdhi FROM db_mill where tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='TBS EKSTERNAL' ");
$Bvpt4 = mysqli_query($conn, "SELECT sum($tsdhi) as Bbtisdhi FROM db_mill where tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Budget' and detail='TBS EKSTERNAL' ");
//if($tp['em']=='ESTATE'){$Batlsdhi=0; $Batisdhi=0; $Bbtisdhi=0;}else{
if(mysqli_num_rows($Bvpt2)==0){$Batlsdhi=0;}else{while ($Bhpt2 = mysqli_fetch_array($Bvpt2)){$Batlsdhi = $Bhpt2['Batlsdhi']; } }
if(mysqli_num_rows($Bvpt3)==0){$Batisdhi=0;}else{while ($Bhpt3 = mysqli_fetch_array($Bvpt3)){$Batisdhi = $Bhpt3['Batisdhi']; } }
if(mysqli_num_rows($Bvpt4)==0){$Bbtisdhi=0;}else{while ($Bhpt4 = mysqli_fetch_array($Bvpt4)){$Bbtisdhi = $Bhpt4['Bbtisdhi']; } } 
//}
$Bvpt5 = mysqli_query($conn, "SELECT sum($sbl) as Batlsdbl FROM db_mill_bln where tahun='$thn2' and ".$msum." and ket='Aktual' and detail='TBS EKSTERNAL' ");
$Bvpt6 = mysqli_query($conn, "SELECT sum($sbl) as Batisdbl FROM db_mill_bln where tahun='$thn1' and ".$msum." and ket='Aktual' and detail='TBS EKSTERNAL' ");
$Bvpt7 = mysqli_query($conn, "SELECT sum($sbl) as Bbtisdbl FROM db_mill_bln where tahun='$thn1' and ".$msum." and ket='Budget' and detail='TBS EKSTERNAL' ");
//if($tp['em']=='ESTATE'){$Batlsdbl=0; $Batisdbl=0; $Bbtisdbl=0;}else{
if(mysqli_num_rows($Bvpt5)==0){$Batlsdbl=0;}else{while ($Bhpt5 = mysqli_fetch_array($Bvpt5)){$Batlsdbl = $Bhpt5['Batlsdbl'];} }
if(mysqli_num_rows($Bvpt6)==0){$Batisdbl=0;}else{while ($Bhpt6 = mysqli_fetch_array($Bvpt6)){$Batisdbl = $Bhpt6['Batisdbl'];} }
if(mysqli_num_rows($Bvpt7)==0){$Bbtisdbl=0;}else{while ($Bhpt7 = mysqli_fetch_array($Bvpt7)){$Bbtisdbl = $Bhpt7['Bbtisdbl'];} } 
//}
$Batlsdbi = $Batlsdbl+$Batlsdhi;
$Batisdbi = $Batisdbl+$Batisdhi;
$Bbtisdbi = $Bbtisdbl+$Bbtisdhi;
if($Bhi == 0 or $Bhl ==0 ){$Bhivshl = 0;}else{$Bhivshl = round($Bhi-$Bhl,0);}
if(round($Bhi-$Bhl,0)<0){$Bfn = '#FFF'; $Bwn = '#F00';}elseif(round($Bhi-$Bhl,0)>0){ $Bfn = '#000'; $Bwn = '#0F0';}else{ $Bfn = '#FFF'; $Bwn = '';}
if($Batisdbi == 0 or $Batlsdbi == 0){ $Bpersentl = 0; }else{ $Bpersentl = round(($Batisdbi/$Batlsdbi)*100,0); }
if($Bpersentl>0 and $Bpersentl<=90 ){//merah
	$Bfp1 = '#FFF'; $Bwp1 = '#F00';}
elseif($Bpersentl>90 and $Bpersentl<=100 ){//kuning
$Bfp1 = '#000'; $Bwp1 = '#FF0';}	
elseif($Bpersentl>100){$Bfp1 = '#000'; $Bwp1 = '#0F0';}else{$Bfp1 = '#FFF'; $Bwp1 = '';}	
if($Batisdhi == 0 or $Bbtisdhi == 0){ $Bpersensdhi = 0; }else{ $Bpersensdhi = round(($Batisdhi/$Bbtisdhi)*100,0); }
if($Bpersensdhi>0 and $Bpersensdhi<=90 ){//merah
	$Bfp2 = '#FFF'; $Bwp2 = '#F00';}
elseif($Bpersensdhi>90 and $Bpersensdhi<=100 ){//kuning
$Bfp2 = '#000'; $Bwp2 = '#FF0';}	
elseif($Bpersensdhi>100){ $Bfp2 = '#000'; $Bwp2 = '#0F0';}else{ $Bfp2 = '#FFF'; $Bwp2 = '';}
if($Batisdbi == 0 or $Bbtisdbi == 0){ $Bpersensdbi = 0; }else{ $Bpersensdbi = round(($Batisdbi/$Bbtisdbi)*100,0); }
if($Bpersensdbi>0 and $Bpersensdbi<=90 ){//merah
	$Bfp3 = '#FFF'; $Bwp3 = '#F00';}
elseif($Bpersensdbi>90 and $Bpersensdbi<=100 ){//kuning
$Bfp3 = '#000'; $Bwp3 = '#FF0';}	
elseif($Bpersensdbi>100){ $Bfp3 = '#000'; $Bwp3 = '#0F0';}else{ $Bfp3 = '#FFF'; $Bwp3 = '';}
if($no==1){$bb = '#96CBCB'; $tebal = '';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = '';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = '';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = '';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = '';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = '';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;width:10;background-color:<?php echo $bb ?>"><?php echo str_replace("rea ","R",uk($region)); ?></td> 
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($Batlsdbi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($Batlsdbi==0){echo '';}else{echo number_format($Batlsdbi,0);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($Bhl>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($Bhl==0){echo '';}else{echo number_format($Bhl,0);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($Bhi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($Bhi==0){echo '';}else{echo number_format($Bhi,0);} ?></td>
<td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php if($Bhivshl>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($Bhivshl>0){ echo '▲';}elseif($Bhivshl<0){ echo '▼';}else{echo '';} ?></td>
<td style="vertical-align:middle;text-align:right;width:50;background-color:<?php echo $bb ?>;background:<?php echo $Bwn ?>;color:<?php echo $Bfn ?>">
<?php if(($Bhi-$Bhl)==0){echo '';}else{echo number_format(($Bhi-$Bhl),0);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($Batisdhi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($Batisdhi==0){echo '';}else{echo number_format($Batisdhi,0);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($Batisdbi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($Batisdbi==0){echo '';}else{echo number_format($Batisdbi,0);} ?></td>
<td style="vertical-align:middle;text-align:center;width:30;background-color:<?php echo $bb ?>;background:<?php echo $Bwp1 ?>;color:<?php echo $Bfp1 ?>">
<?php if($Bpersentl==0){echo '';}else{echo $Bpersentl;} ?></td>
<td style="vertical-align:middle;text-align:center;width:30;background-color:<?php echo $bb ?>;background:<?php echo $Bwp2 ?>;color:<?php echo $Bfp2 ?>">
<?php if($Bpersensdhi==0){echo '';}else{echo $Bpersensdhi;} ?></td>
<td style="vertical-align:middle;text-align:center;width:30;background-color:<?php echo $bb ?>;background:<?php echo $Bwp3 ?>;color:<?php echo $Bfp3 ?>">
<?php if($Bpersensdbi==0){echo '';}else{echo $Bpersensdbi;}  ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>  
</table>
</div>
</div></div></div>

<div class="col-lg-4">
<div class="card">
<div class="card-body">
<h5 class="card-title"><strong>RESTAN KEBUN/ESTATE (TON)</strong></h5>
                   
                        Hari lalu :<span style="margin-left:10px"><?php echo number_format($ahl_rst,0) ?></span>
                        <strong>|</strong> Hari ini :<span style="margin-left:10px"><?php echo number_format($ahi_rst,0) ?> </span>
                        <strong>|</strong> Var :<span style="margin-left:5px;color:<?php if($var_rst>0){echo '#0F0';}else{echo '#F00';} ?>">
                        <?php if($var_rst>0){echo '▲';}elseif($var_rst<0){echo '▼';} ?> </span>
						<span style="color:<?php if($var_rst>0){echo '#00F';}else{echo '#F00';} ?>"><?php echo number_format($var_rst,0,",",".") ?></span>                        
                                <canvas id="restan_tbs"></canvas>


<div class="table-responsiveX">        
<table id="example" class="element table-bordered" width="100%">    
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">TBS<br>HI</th>
<th style="vertical-align:middle;text-align:center" colspan="5">RESTAN TBS HARIAN</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Persen<br>(%)</th>
<tr class="text-white" style="border: 1px solid black">
<?php
//if($w0<=7){$wa = 1; $wb = 8;}else{$wa = $w0-7; $wb = $w0;}
if($w0<=5){$wa = 1; $wb = 5;}else{$wa = $w0-4; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){
echo '<th style="vertical-align:middle;text-align:center">Tgl<br><strong>'.$ms.'</strong></th>'; } ?>
</tr>
</thead>
<tbody>
<?php $no = 0;//------------------------------------- RESTAN HARIAN (TON)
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
elseif(substr($region,0,3)=='Are'){ $esum = "id_area='".$region."'"; $msum = "id_area='".$region."'"; $tsum = "id_area='".$region."'";}
else{$esum = $est."='".$region."'"; $msum = "mill='".$region."'"; $tsum = "traksi='".$region."'";}

$Cpt1 = mysqli_query($conn, "SELECT sum($ptg1) as ptg1 FROM db_panen where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and detail='Restan Ton' ");
$Cpt2 = mysqli_query($conn, "SELECT sum($ptg1) as ptg1 FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and detail='Produksi (Ton)' ");
if(mysqli_num_rows($Cpt1)==0){$Chi=0;}else{
while ($Chpt1 = mysqli_fetch_array($Cpt1)){$Chi = $Chpt1['ptg1']; }}
while ($Chpt2 = mysqli_fetch_array($Cpt2)){$Cpi = $Chpt2['ptg1']; }
if($Chi == 0 or $Cpi == 0){$Cfn = '#FFF'; $Cwn = '#F00'; $Cpersentl = '';
}else{ $Cfn = '#000'; $Cwn = '#0F0'; $Cpersentl = round(($Chi/$Cpi)*100,0); }
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;width:150;background-color:<?php echo $bb ?>"><?php echo str_replace("rea ","R",uk($tp['nama_region'])); ?></td> 
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($Cpi>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($Cpi==0){echo '';}else{echo number_format($Cpi,0);} ?></td> 
<?php
//if($w0<=7){$wa = 1; $wb = 8;}else{$wa = $w0-7; $wb = $w0;}
if($w0<=4){$wa = 1; $wb = 5;}else{$wa = $w0-4; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $restan = 'tgl'.$ms;
$Crh = mysqli_query($conn, "SELECT sum($restan) as restan FROM db_panen where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and detail='Restan Ton' ");	
while ($cr = mysqli_fetch_array($Crh)){$rstn = $cr['restan']; }
if($rstn>0){$clr= '';}else{$clr='#FFF';} ?>
<td style="vertical-align:middle;text-align:right;width:60;color:<?php echo $clr ?>;background-color:<?php echo $bb ?>">
<?php if($rstn==0){echo '';}else{echo number_format($rstn,0);} ?></td>
<?php } ?>
<td style="vertical-align:middle;text-align:right;width:60;color:<?php if($Cpersentl>0){echo '';}else{echo '#FFF';} ?>;background-color:<?php echo $bb ?>">
<?php if($Cpersentl==0){echo '';}else{echo $Cpersentl.'%';} ?></td>
 </tr>
 <?php }  ?>
 </tbody>
</table>
</table>
</div>
</div></div></div>
</div></div></section> 
             
<?php $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln2' and ket<>'M' and ket<>'L' ");	
while ($fr = mysqli_fetch_array($fr0)){$result1[] = $fr; }
for($ms = 1; $ms<=$w0;$ms++){	
$fr1 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and  periode='$bln1' and tgl='$ms' and ket<>'M' and ket<>'L'  ");	
while ($fr2 = mysqli_fetch_array($fr1)){$result2[] = $fr2;   } } 
if(strlen($pu)==4){$est='LEFT(estate,4)';}else{$est = 'estate';}
if(substr($pu,0,3)=='BGA'){ $esum = "id_area>'' "; $msum = "id_area>'' "; $tsum = "id_area>'' ";}
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){ $esum = "id_lokasi='".$pu."'"; $msum = "id_lokasi='".$pu."'";  $tsum = "id_lokasi='".$pu."'";}
elseif(substr($pu,0,3)=='REG'){ $esum = "id_region='".$pu."'"; $msum = "id_region='".$pu."'"; $tsum = "id_region='".$pu."'";}
elseif(substr($pu,0,3)=='ARE'){ $esum = "id_area='".$pu."'"; $msum = "id_area='".$pu."'"; $tsum = "id_area='".$pu."'";}
else{$esum = $est."='".$pu."'"; $msum = "mill='".$pu."'"; $tsum = "traksi='".$pu."'";}
?>
<script>
//----------------------------------------------------------------------------------------------------------------					
if ($("#ffb_prod_int").length) {
var ctx = document.getElementById("ffb_prod_int").getContext("2d");
var myChart = new Chart(ctx, {
type: "line",
data: {
labels: [<?php 
	foreach($result1 as $a1){ $act1 = 'tgl'.$a1['tgl']; 
	$ac1 = mysqli_query($conn, "SELECT sum($act1) as act1 FROM db_produksi_aktual_harian WHERE tahun='$thn1' and periode='$bln2' and ".$esum." and ket='Aktual' and detail='Produksi (Ton)' "); 
	while ($nb1 = mysqli_fetch_array($ac1)){ if($nb1['act1']>0){echo str_replace("tgl","",$act1).',';} } } 
	foreach($result2 as $a2){ $act2 = 'tgl'.$a2['tgl'];
	$ac2 = mysqli_query($conn, "SELECT sum($act2) as act2 FROM db_produksi_aktual_harian WHERE tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and detail='Produksi (Ton)' ");	
	while ($nb2 = mysqli_fetch_array($ac2)){ if($nb2['act2']>0){echo str_replace("tgl","",$act2).',';} } }
?>],
datasets: [
{label: "Budget",
	data: [<?php 
	foreach($result1 as $a3){ $act3 = 'tgl'.$a3['tgl']; 
	$ac3 = mysqli_query($conn, "SELECT sum($act3) as act3 FROM db_produksi_budget_harian WHERE tahun='$thn1' and periode='$bln2' and ".$esum." and ket='Budget' and detail='Produksi (Ton)' "); 
	while ($nb3 = mysqli_fetch_array($ac3)){ if($nb3['act3']>0){echo round($nb3['act3'],0).',';} } } 
	foreach($result2 as $a4){ $act4 = 'tgl'.$a4['tgl'];
	$ac4 = mysqli_query($conn, "SELECT sum($act4) as act4 FROM db_produksi_budget_harian WHERE tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Budget' and detail='Produksi (Ton)' ");	
	while ($nb4 = mysqli_fetch_array($ac4)){ if($nb4['act4']>0){echo round($nb4['act4'],0).',';} } }
	?>],
	backgroundColor: "rgba(255, 64, 123,0)",
	borderColor: "rgba(255, 64, 123,1)",
	pointRadius: 0, borderWidth: 6 }, 
{label: "Aktual",
	data: [<?php 
	foreach($result1 as $a5){ $act5 = 'tgl'.$a5['tgl']; 
	$ac5 = mysqli_query($conn, "SELECT sum($act5) as act5 FROM db_produksi_aktual_harian WHERE tahun='$thn1' and periode='$bln2' and ".$esum." and ket='Aktual' and detail='Produksi (Ton)' "); 
	while ($nb5 = mysqli_fetch_array($ac5)){ if($nb5['act5']>0){echo round($nb5['act5'],0).',';} } } 
	foreach($result2 as $a6){ $act6 = 'tgl'.$a6['tgl']; 
	$ac6 = mysqli_query($conn, "SELECT sum($act6) as act6 FROM db_produksi_aktual_harian WHERE tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and detail='Produksi (Ton)' "); 
	while ($nb6 = mysqli_fetch_array($ac6)){ if($nb6['act6']>0){echo round($nb6['act6'],0).',';} } }  
	?>],
	backgroundColor: "rgba(0, 0, 255,0.1)",
	borderColor: "rgba(89, 105, 255,1)",
	pointRadius: 4, borderWidth: 5 },
 
		  ] },

options: {	
responsive: true,	
tooltips: {mode: 'index', intersect: false, 
callbacks: {label: function(tooltipItem, data) {return currency(tooltipItem.yLabel,'.');}} },
hover: {mode: 'nearest',intersect: false},
legend: {display: true, position: "top",
} }				
		
		 }); }	
//----------------------------------------------------------			
if ($("#ffb_prod_ext").length) {
var ctx = document.getElementById("ffb_prod_ext").getContext("2d");
var myChart = new Chart(ctx, {
type: "line",
data: {
labels: [<?php 
	foreach($result1 as $a1){ $act1 = 'tgl'.$a1['tgl']; 
	$ac1 = mysqli_query($conn, "SELECT sum($act1) as act1 FROM db_mill WHERE tahun='$thn1' and periode='$bln2' and ".$msum." and ket='Aktual' and detail='TBS EKSTERNAL' "); 
	while ($nb1 = mysqli_fetch_array($ac1)){ if($nb1['act1']>0){echo str_replace("tgl","",$act1).',';} } } 
	foreach($result2 as $a2){ $act2 = 'tgl'.$a2['tgl'];
	$ac2 = mysqli_query($conn, "SELECT sum($act2) as act2 FROM db_mill WHERE tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='TBS EKSTERNAL' ");	
	while ($nb2 = mysqli_fetch_array($ac2)){ if($nb2['act2']>0){echo str_replace("tgl","",$act2).',';} } }
?>],
datasets: [
{label: "Budget",
	data: [<?php 
	foreach($result1 as $a3){ $act3 = 'tgl'.$a3['tgl']; 
	$ac3 = mysqli_query($conn, "SELECT sum($act3) as act3 FROM db_mill WHERE tahun='$thn1' and periode='$bln2' and ".$msum." and ket='Budget' and detail='TBS EKSTERNAL' "); 
	while ($nb3 = mysqli_fetch_array($ac3)){ if($nb3['act3']>0){echo round($nb3['act3'],0).',';} } } 
	foreach($result2 as $a4){ $act4 = 'tgl'.$a4['tgl'];
	$ac4 = mysqli_query($conn, "SELECT sum($act4) as act4 FROM db_mill WHERE tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Budget' and detail='TBS EKSTERNAL' ");	
	while ($nb4 = mysqli_fetch_array($ac4)){ if($nb4['act4']>0){echo round($nb4['act4'],0).',';} } }
	?>],
	backgroundColor: "rgba(255, 64, 123,0)",
	borderColor: "rgba(255, 64, 123,1)",
	pointRadius: 0, borderWidth: 6 }, 
{label: "Aktual",
	data: [<?php 
	foreach($result1 as $a5){ $act5 = 'tgl'.$a5['tgl']; 
	$ac5 = mysqli_query($conn, "SELECT sum($act5) as act5 FROM db_mill WHERE tahun='$thn1' and periode='$bln2' and ".$msum." and ket='Aktual' and detail='TBS EKSTERNAL' "); 
	while ($nb5 = mysqli_fetch_array($ac5)){ if($nb5['act5']>0){echo round($nb5['act5'],0).',';} } } 
	foreach($result2 as $a6){ $act6 = 'tgl'.$a6['tgl']; 
	$ac6 = mysqli_query($conn, "SELECT sum($act6) as act6 FROM db_mill WHERE tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='TBS EKSTERNAL' "); 
	while ($nb6 = mysqli_fetch_array($ac6)){ if($nb6['act6']>0){echo round($nb6['act6'],0).',';} } }  
	?>],
	backgroundColor: "rgba(0, 0, 255,0.1)",
	borderColor: "rgba(89, 105, 255,1)",
	pointRadius: 4, borderWidth: 5 },
		  ] },

			
options: {
responsive: true,
stacked: true,	
tooltips: {mode: 'index',intersect: false, 
callbacks: {label: function(tooltipItem, data) {return currency(tooltipItem.yLabel,'.');}} },
hover: {mode: 'nearest',intersect: false},
legend: {display: true, position: "top",
} }			
		
		 }); }	
//----------------------------------------------------------			
if ($("#restan_tbs").length) {
var ctx = document.getElementById("restan_tbs").getContext("2d");
var myChart = new Chart(ctx, {
type: "line",
data: {
labels: [<?php 
	foreach($result1 as $a1){ $act1 = 'tgl'.$a1['tgl']; 
	$ac1 = mysqli_query($conn, "SELECT sum($act1) as act1 FROM db_panen WHERE tahun='$thn1' and periode='$bln2' and ".$esum." and ket='Aktual' and detail='Restan Ton' "); 
	while ($nb1 = mysqli_fetch_array($ac1)){ echo str_replace("tgl","",$act1).','; } } 
	foreach($result2 as $a2){ $act2 = 'tgl'.$a2['tgl'];
	$ac2 = mysqli_query($conn, "SELECT sum($act2) as act2 FROM db_panen WHERE tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and detail='Restan Ton' ");	
	while ($nb2 = mysqli_fetch_array($ac2)){ echo str_replace("tgl","",$act2).','; } }
?>],
datasets: [
{label: "Restan",
	data: [<?php 
	foreach($result1 as $a3){ $act3 = 'tgl'.$a3['tgl']; 
	$ac3 = mysqli_query($conn, "SELECT sum($act3) as act3 FROM db_panen WHERE tahun='$thn1' and periode='$bln2' and ".$esum." and ket='Aktual' and detail='Restan Ton' "); 
	while ($nb3 = mysqli_fetch_array($ac3)){ echo round($nb3['act3'],0).','; } } 
	foreach($result2 as $a4){ $act4 = 'tgl'.$a4['tgl'];
	$ac4 = mysqli_query($conn, "SELECT sum($act4) as act4 FROM db_panen WHERE tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and detail='Restan Ton' ");	
	while ($nb4 = mysqli_fetch_array($ac4)){ echo round($nb4['act4'],0).','; } }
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