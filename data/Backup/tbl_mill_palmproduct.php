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
$sbl = sdbl($bln1);
$tsdhi = sdhi($w0);
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>MILL | PALM PRODUCT</h1>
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
<th style="vertical-align:middle;text-align:center" rowspan="3">TPH</th>
<th style="vertical-align:middle;text-align:center" colspan="5">CPO (Ton)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">PERFORM (%)</th>
<th style="vertical-align:middle;text-align:center" colspan="5">KERNEL (TON)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">PERFORM (%)</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" rowspan="2">Akt<br><?php echo $thn2 ?><br>sdBi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">AKT <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="2">BGT <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br>sdBi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">ACH</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Akt<br><?php echo $thn2 ?><br>sdBi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">AKT <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" colspan="2">BGT <?php echo $thn1 ?></th>
<th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br>sdBi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">ACH</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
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
$no = 0;
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $no++;
if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($region,0,3)=='BGA'){ $esum = "id_area>'' "; $msum = "id_area>'' "; $tsum = "id_area>'' ";}
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $esum = "id_lokasi='".$region."'"; $msum = "id_lokasi='".$region."'";  $tsum = "id_lokasi='".$region."'";}
elseif(substr($region,0,3)=='REG'){ $esum = "id_region='".$region."'"; $msum = "id_region='".$region."'"; $tsum = "id_region='".$region."'";}
elseif(substr($region,0,3)=='Are'){ $esum = "id_area='".$region."'"; $msum = "id_area='".$region."'"; $tsum = "id_area='".$region."'";}
else{$esum = $est."='".$region."'"; $msum = "mill='".$region."'"; $tsum = "traksi='".$region."'";}
//PRODUKSI CPO
$vpt1 = mysqli_query($conn, "SELECT * FROM db_mill where tahun='$thn1' and periode='1' and mill='$region' and ket='Budget' and detail='TPH' ");
$vpt2 = mysqli_query($conn, "SELECT sum($tsdhi) as atlsdhi FROM db_mill where tahun='$thn2' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='CPO' ");
$vpt3 = mysqli_query($conn, "SELECT sum($tsdhi) as atisdhi FROM db_mill where tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='CPO' ");
$vpt4 = mysqli_query($conn, "SELECT sum($tsdhi) as btisdhi FROM db_mill where tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Budget' and detail='CPO' ");
if(mysqli_num_rows($vpt1) == 0){ $tph = 0; }else{while ($hpt1 = mysqli_fetch_array($vpt1)){$tph = $hpt1['tgl1']; } }
if(mysqli_num_rows($vpt2) == 0){ $atlsdhi = 0; }else{while ($hpt2 = mysqli_fetch_array($vpt2)){$atlsdhi = $hpt2['atlsdhi']; } }
if(mysqli_num_rows($vpt3) == 0){ $atisdhi = 0; }else{while ($hpt3 = mysqli_fetch_array($vpt3)){$atisdhi = $hpt3['atisdhi']; } }
if(mysqli_num_rows($vpt4) == 0){ $btisdhi = 0; }else{while ($hpt4 = mysqli_fetch_array($vpt4)){$btisdhi = $hpt4['btisdhi']; } }

$vpt5 = mysqli_query($conn, "SELECT sum($sbl) as atlsdbl FROM db_mill_bln where tahun='$thn2' and ".$msum." and ket='Aktual' and detail='CPO' ");
$vpt6 = mysqli_query($conn, "SELECT sum($sbl) as atisdbl FROM db_mill_bln where tahun='$thn1' and ".$msum." and ket='Aktual' and detail='CPO' ");
$vpt7 = mysqli_query($conn, "SELECT sum($sbl) as btisdbl FROM db_mill_bln where tahun='$thn1' and ".$msum." and ket='Budget' and detail='CPO' ");
if(mysqli_num_rows($vpt5) == 0){ $atlsdbl = 0; }else{while ($hpt5 = mysqli_fetch_array($vpt5)){$atlsdbl = $hpt5['atlsdbl'];} }
if(mysqli_num_rows($vpt6) == 0){ $atisdbl = 0; }else{while ($hpt6 = mysqli_fetch_array($vpt6)){$atisdbl = $hpt6['atisdbl'];} }
if(mysqli_num_rows($vpt7) == 0){ $btisdbl = 0; }else{while ($hpt7 = mysqli_fetch_array($vpt7)){$btisdbl = $hpt7['btisdbl'];} }
if(($atlsdbl+$atlsdhi)==0){$atlsdbi =0;}else{$atlsdbi = $atlsdbl+$atlsdhi;}
if(($atisdbl+$atisdhi)==0){$atisdbi =0;}else{$atisdbi = $atisdbl+$atisdhi;}
if(($btisdbl+$btisdhi)==0){$btisdbi =0;}else{$btisdbi = $btisdbl+$btisdhi;}
//PRODUKSI KERNEL
$wpt2 = mysqli_query($conn, "SELECT sum($tsdhi) as atlsdhi FROM db_mill where tahun='$thn2' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='KERNEL' ");
$wpt3 = mysqli_query($conn, "SELECT sum($tsdhi) as atisdhi FROM db_mill where tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Aktual' and detail='KERNEL' ");
$wpt4 = mysqli_query($conn, "SELECT sum($tsdhi) as btisdhi FROM db_mill where tahun='$thn1' and periode='$bln1' and ".$msum." and ket='Budget' and detail='KERNEL' ");
if(mysqli_num_rows($wpt2) == 0){ $Katlsdhi = 0; }else{while ($kpt2 = mysqli_fetch_array($wpt2)){$Katlsdhi = $kpt2['atlsdhi']; } }
if(mysqli_num_rows($wpt3) == 0){ $Katisdhi = 0; }else{while ($kpt3 = mysqli_fetch_array($wpt3)){$Katisdhi = $kpt3['atisdhi']; } }
if(mysqli_num_rows($wpt4) == 0){ $Kbtisdhi = 0; }else{while ($kpt4 = mysqli_fetch_array($wpt4)){$Kbtisdhi = $kpt4['btisdhi']; } }
$wpt5 = mysqli_query($conn, "SELECT sum($sbl) as atlsdbl FROM db_mill_bln where tahun='$thn2' and ".$msum." and ket='Aktual' and detail='KERNEL' ");
$wpt6 = mysqli_query($conn, "SELECT sum($sbl) as atisdbl FROM db_mill_bln where tahun='$thn1' and ".$msum." and ket='Aktual' and detail='KERNEL' ");
$wpt7 = mysqli_query($conn, "SELECT sum($sbl) as btisdbl FROM db_mill_bln where tahun='$thn1' and ".$msum." and ket='Budget' and detail='KERNEL' ");
if(mysqli_num_rows($wpt5) == 0){ $Katlsdbl = 0; }else{while ($kpt5 = mysqli_fetch_array($wpt5)){$Katlsdbl = $kpt5['atlsdbl'];} }
if(mysqli_num_rows($wpt6) == 0){ $Katisdbl = 0; }else{while ($kpt6 = mysqli_fetch_array($wpt6)){$Katisdbl = $kpt6['atisdbl'];} }
if(mysqli_num_rows($wpt7) == 0){ $Kbtisdbl = 0; }else{while ($kpt7 = mysqli_fetch_array($wpt7)){$Kbtisdbl = $kpt7['btisdbl'];} }
if(($Katlsdbl+$Katlsdhi)==0){$Katlsdbi =0;}else{$Katlsdbi = $Katlsdbl+$Katlsdhi;}
if(($Katisdbl+$Katisdhi)==0){$Katisdbi =0;}else{$Katisdbi = $Katisdbl+$Katisdhi;}
if(($Kbtisdbl+$Kbtisdhi)==0){$Kbtisdbi =0;}else{$Kbtisdbi = $Kbtisdbl+$Kbtisdhi;}

if($atisdbi==0 or $atlsdbi==0){ $g_cpo=0; }else{ $g_cpo = ($atisdbi/$atlsdbi)*100; }
if($g_cpo>0 and $g_cpo<=90 ){$fp1 = '#FFF'; $wp1 = '#F00';}
elseif($g_cpo>90 and $g_cpo<=100 ){$fp1 = '#000'; $wp1 = '#FF0';}elseif($g_cpo>100){ $fp1 = '#000'; $wp1 = '#0F0';}else{ $fp1 = '#FFF'; $wp1 = '';}		
if($atisdhi==0 or $atlsdhi==0){ $g_cposdhi=0; }else{ $g_cposdhi = ($atisdhi/$btisdhi)*100; }
if($g_cposdhi>0 and $g_cposdhi<=90 ){$fp2 = '#FFF'; $wp2 = '#F00';}
elseif($g_cposdhi>90 and $g_cposdhi<=100 ){$fp2 = '#000'; $wp2 = '#FF0';}elseif($g_cposdhi>100){ $fp2 = '#000'; $wp2 = '#0F0';}else{ $fp2 = '#FFF'; $wp2 = '';}	
if($atisdbi==0 or $atisdbi==0){ $g_cposdbi=0; }else{ $g_cposdbi = ($atisdbi/$btisdbi)*100; }
if($g_cposdbi>0 and $g_cposdbi<=90 ){$fp3 = '#FFF'; $wp3 = '#F00';}
elseif($g_cposdbi>90 and $g_cposdbi<=100 ){$fp3 = '#000'; $wp3 = '#FF0';}elseif($g_cposdbi>100){ $fp3 = '#000'; $wp3 = '#0F0';}else{ $fp3 = '#FFF'; $wp3 = '';}

if($Katisdbi==0 or $Katlsdbi==0){ $g_ker=0; }else{ $g_ker = ($Katisdbi/$Katlsdbi)*100; }
if($g_ker>0 and $g_ker<=90 ){$fp4 = '#FFF'; $wp4 = '#F00';}
elseif($g_ker>90 and $g_ker<=100 ){$fp4 = '#000'; $wp4 = '#FF0';}elseif($g_ker>100 ){ $fp4 = '#000'; $wp4 = '#0F0';}else{ $fp4 = '#FFF'; $wp4 = '';}	

if($Katisdhi==0 or $Katlsdhi==0){ $g_kersdhi=0; }else{ $g_kersdhi = ($Katisdhi/$Kbtisdhi)*100; }
if($g_kersdhi>0 and $g_kersdhi<=90 ){$fp5 = '#FFF'; $wp5 = '#F00';}
elseif($g_kersdhi>90 and $g_kersdhi<=100 ){$fp5 = '#000'; $wp5 = '#FF0';}elseif($g_kersdhi>100){ $fp5 = '#000'; $wp5 = '#0F0';}else{ $fp5 = '#FFF'; $wp5 = '';}

if($atisdbi==0 or $atisdbi==0){ $g_kersdbi=0; }else{ $g_kersdbi = ($Katisdbi/$Kbtisdbi)*100; }
if($g_kersdbi>0 and $g_kersdbi<=90 ){$fp6 = '#FFF'; $wp6 = '#F00';}
elseif($g_kersdbi>90 and $g_kersdbi<=100 ){$fp6 = '#000'; $wp6 = '#FF0';}elseif($g_kersdbi>100){ $fp6 = '#000'; $wp6 = '#0F0';}else{ $fp6 = '#FFF'; $wp6 = '';}

if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($tph==0){echo '';}else{echo number_format($tph,0,",",".");} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($atlsdbi==0){echo '';}else{echo number_format(round($atlsdbi,0),0,",",".");} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($atisdhi==0){echo '';}else{echo number_format(round($atisdhi,0),0,",",".");} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($atisdbi==0){echo '';}else{echo number_format(round($atisdbi,0),0,",",".");} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($btisdhi==0){echo '';}else{echo number_format(round($btisdhi,0),0,",",".");} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($btisdbi==0){echo '';}else{echo number_format(round($btisdbi,0),0,",",".");} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp1 ?>;color:<?php echo $fp1 ?>">
<?php if($g_cpo==0){echo '';}else{echo number_format($g_cpo,0,",",".");} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp2 ?>;color:<?php echo $fp2 ?>">
<?php if($g_cposdhi==0){echo '';}else{echo number_format($g_cposdhi,0,",",".");} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp3 ?>;color:<?php echo $fp3 ?>">
<?php if($g_cposdbi==0){echo '';}else{echo number_format($g_cposdbi,0,",",".");} ?></td>

<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($Katlsdbi==0){echo '';}else{echo number_format(round($Katlsdbi,0),0,",",".");} ?></td> 
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($Katisdhi==0){echo '';}else{echo number_format(round($Katisdhi,0),0,",",".");} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($Katisdbi==0){echo '';}else{echo number_format(round($Katisdbi,0),0,",",".");} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($Kbtisdhi==0){echo '';}else{echo number_format(round($Kbtisdhi,0),0,",",".");} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($Kbtisdbi==0){echo '';}else{echo number_format(round($Kbtisdbi,0),0,",",".");} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp4 ?>;color:<?php echo $fp4 ?>">
<?php if($g_ker==0){echo '';}else{echo number_format($g_ker,0,",",".");} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp5 ?>;color:<?php echo $fp5 ?>">
<?php if($g_kersdhi==0){echo '';}else{echo number_format($g_kersdhi,0,",",".");} ?></td>
<td style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp6 ?>;color:<?php echo $fp6 ?>">
<?php if($g_kersdbi==0){echo '';}else{echo number_format($g_kersdbi,0,",",".");} ?></td>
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
var url = "../Excel/excel_tbl_mill_palmproduct?pu=<?php echo $pu?>&pi=<?php echo $pi?>&pl=<?php echo $pl?>&ep=" + f;	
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