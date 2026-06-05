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
<h1>MILL | OIL LOSESS</h1>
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
<?php if($user_name=='Administrator' or $user_name=='Admin'){
$q2 = mysqli_query($conn,"select * from db_region where em='BGA' or em='REGION' or em='MILL' ");
}elseif(substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
$q2 = mysqli_query($conn,"select * from db_region where (lokasi='$user_name' and (rank='LOK' or rank='REG' or rank='AREA' or rank='MILL' )) ");
}elseif(substr($user_name,0,3)=='REG'){
$q2 = mysqli_query($conn,"select * from db_region where (rg='$user_name' and (rank='REG' or rank='AREA' or rank='MILL' )) ");
}elseif(substr($user_name,0,3)=='Are'){
$q2 = mysqli_query($conn,"select * from db_region where (ar='$user_name' and (rank='AREA' or rank='MILL' )) ");}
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
<th style="vertical-align:middle;text-align:center" colspan="18">Oil Losess</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" colspan="3">Empty Bunch<br>(Std : 0,34)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Fruit Losess<br>(Std : 0,05)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Press Cake Fibre<br>(Std : 0,46)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Nut<br>(Std : 0,05)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Final Effluent<br>(Std : 0,40)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Total<br>(Std : 1,30)</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">SdBi</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">SdBi</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">SdBi</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">SdBi</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">SdBi</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">SdBi</th>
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
if($tp['em']=='MILL'){$list = str_replace("Area_","AR",$tp['ar']).'-'.$region;}else{$list = $region;}

$vpt7 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO OIL HI Empty Bunch' THEN $ptg1 ELSE NULL END) AS HI1, 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO OIL HI Fruit Losess' THEN $ptg1 ELSE NULL END) AS HI2,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO OIL HI Press Cake Fibre' THEN $ptg1 ELSE NULL END) AS HI3,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO OIL HI Nut' THEN $ptg1 ELSE NULL END) AS HI4,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO OIL HI Final Effluent' THEN $ptg1 ELSE NULL END) AS HI5,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO OIL HI Total' THEN $ptg1 ELSE NULL END) AS HI6,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO OIL SDHI Empty Bunch' THEN $ptg1 ELSE NULL END) AS SD1, 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO OIL SDHI Fruit Losess' THEN $ptg1 ELSE NULL END) AS SD2,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO OIL SDHI Press Cake Fibre' THEN $ptg1 ELSE NULL END) AS SD3,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO OIL SDHI Nut' THEN $ptg1 ELSE NULL END) AS SD4,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO OIL SDHI Final Effluent' THEN $ptg1 ELSE NULL END) AS SD5,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO OIL SDHI Total' THEN $ptg1 ELSE NULL END) AS SD6,	
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO OIL SDBI Empty Bunch' THEN $ptg1 ELSE NULL END) AS SB1, 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO OIL SDBI Fruit Losess' THEN $ptg1 ELSE NULL END) AS SB2,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO OIL SDBI Press Cake Fibre' THEN $ptg1 ELSE NULL END) AS SB3,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO OIL SDBI Nut' THEN $ptg1 ELSE NULL END) AS SB4,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO OIL SDBI Final Effluent' THEN $ptg1 ELSE NULL END) AS SB5,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and mill='$region' and ket='Aktual' and detail='CPO OIL SDBI Total' THEN $ptg1 ELSE NULL END) AS SB6																
									FROM db_lain2 ");
while ($hpt7 = mysqli_fetch_array($vpt7)){
	$HI1 = $hpt7['HI1']; $HI2 = $hpt7['HI2']; $HI3 = $hpt7['HI3']; $HI4 = $hpt7['HI4']; $HI5 = $hpt7['HI5']; $HI6 = $hpt7['HI6']; 
	$SD1 = $hpt7['SD1']; $SD2 = $hpt7['SD2']; $SD3 = $hpt7['SD3']; $SD4 = $hpt7['SD4']; $SD5 = $hpt7['SD5']; $SD6 = $hpt7['SD6']; 
	$SB1 = $hpt7['SB1']; $SB2 = $hpt7['SB2']; $SB3 = $hpt7['SB3']; $SB4 = $hpt7['SB4']; $SB5 = $hpt7['SB5']; $SB6 = $hpt7['SB6']; 	}
	

if($HI1>0.34){$fph1 = '#FFF'; $wph1 = '#F00';}elseif($HI1>0 and $HI1<=0.34 ){$fph1 = '#000'; $wph1 = '#0F0';}else{$fph1 = '#FFF'; $wph1 = '';}
if($HI2>0.05){$fph2 = '#FFF'; $wph2 = '#F00';}elseif($HI2>0 and $HI2<=0.05 ){$fph2 = '#000'; $wph2 = '#0F0';}else{$fph2 = '#FFF'; $wph2 = '';}
if($HI3>0.46){$fph3 = '#FFF'; $wph3 = '#F00';}elseif($HI3>0 and $HI3<=0.46 ){$fph3 = '#000'; $wph3 = '#0F0';}else{$fph3 = '#FFF'; $wph3 = '';}
if($HI4>0.05){$fph4 = '#FFF'; $wph4 = '#F00';}elseif($HI4>0 and $HI4<=0.05 ){$fph4 = '#000'; $wph4 = '#0F0';}else{$fph4 = '#FFF'; $wph4 = '';}
if($HI5>0.40){$fph5 = '#FFF'; $wph5 = '#F00';}elseif($HI5>0 and $HI5<=0.40 ){$fph5 = '#000'; $wph5 = '#0F0';}else{$fph5 = '#FFF'; $wph5 = '';}
if($HI6>1.30){$fph6 = '#FFF'; $wph6 = '#F00';}elseif($HI6>0 and $HI6<=1.30 ){$fph6 = '#000'; $wph6 = '#0F0';}else{$fph6 = '#FFF'; $wph6 = '';}

if($SD1>0.34){$fps1 = '#FFF'; $wps1 = '#F00';}elseif($SD1>0 and $SD1<=0.34 ){$fps1 = '#000'; $wps1 = '#0F0';}else{$fps1 = '#FFF'; $wps1 = '';}
if($SD2>0.05){$fps2 = '#FFF'; $wps2 = '#F00';}elseif($SD2>0 and $SD2<=0.05 ){$fps2 = '#000'; $wps2 = '#0F0';}else{$fps2 = '#FFF'; $wps2 = '';}
if($SD3>0.46){$fps3 = '#FFF'; $wps3 = '#F00';}elseif($SD3>0 and $SD3<=0.46 ){$fps3 = '#000'; $wps3 = '#0F0';}else{$fps3 = '#FFF'; $wps3 = '';}
if($SD4>0.05){$fps4 = '#FFF'; $wps4 = '#F00';}elseif($SD4>0 and $SD4<=0.05 ){$fps4 = '#000'; $wps4 = '#0F0';}else{$fps4 = '#FFF'; $wps4 = '';}
if($SD5>0.40){$fps5 = '#FFF'; $wps5 = '#F00';}elseif($SD5>0 and $SD5<=0.40 ){$fps5 = '#000'; $wps5 = '#0F0';}else{$fps5 = '#FFF'; $wps5 = '';}
if($SD6>1.30){$fps6 = '#FFF'; $wps6 = '#F00';}elseif($SD6>0 and $SD6<=1.30 ){$fps6 = '#000'; $wps6 = '#0F0';}else{$fps6 = '#FFF'; $wps6 = '';}

if($SB1>0.34){$fpb1 = '#FFF'; $wpb1 = '#F00';}elseif($SB1>0 and $SB1<=0.34 ){$fpb1 = '#000'; $wpb1 = '#0F0';}else{$fpb1 = '#FFF'; $wpb1 = '';}
if($SB2>0.05){$fpb2 = '#FFF'; $wpb2 = '#F00';}elseif($SB2>0 and $SB2<=0.05 ){$fpb2 = '#000'; $wpb2 = '#0F0';}else{$fpb2 = '#FFF'; $wpb2 = '';}
if($SB3>0.46){$fpb3 = '#FFF'; $wpb3 = '#F00';}elseif($SB3>0 and $SB3<=0.46 ){$fpb3 = '#000'; $wpb3 = '#0F0';}else{$fpb3 = '#FFF'; $wpb3 = '';}
if($SB4>0.05){$fpb4 = '#FFF'; $wpb4 = '#F00';}elseif($SB4>0 and $SB4<=0.05 ){$fpb4 = '#000'; $wpb4 = '#0F0';}else{$fpb4 = '#FFF'; $wpb4 = '';}
if($SB5>0.40){$fpb5 = '#FFF'; $wpb5 = '#F00';}elseif($SB5>0 and $SB5<=0.40 ){$fpb5 = '#000'; $wpb5 = '#0F0';}else{$fpb5 = '#FFF'; $wpb5 = '';}
if($SB6>1.30){$fpb6 = '#FFF'; $wpb6 = '#F00';}elseif($SB6>0 and $SB6<=1.30 ){$fpb6 = '#000'; $wpb6 = '#0F0';}else{$fpb6 = '#FFF'; $wpb6 = '';}

if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;width:150;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td style="vertical-align:middle;text-align:right;width:35;background-color:<?php echo $bb ?>;
background:<?php echo $wph1 ?>;color:<?php echo $fph1 ?>">
<?php if($HI1==0){echo '';}else{echo number_format($HI1,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:35;background-color:<?php echo $bb ?>;
background:<?php echo $wps1 ?>;color:<?php echo $fps1 ?>">
<?php if($SD1==0){echo '';}else{echo number_format($SD1,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:35;background-color:<?php echo $bb ?>;
background:<?php echo $wpb1 ?>;color:<?php echo $fpb1 ?>">
<?php if($SB1==0){echo '';}else{echo number_format($SB1,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:35;background-color:<?php echo $bb ?>;
background:<?php echo $wph2 ?>;color:<?php echo $fph2 ?>">
<?php if($HI2==0){echo '';}else{echo number_format($HI2,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:35;background-color:<?php echo $bb ?>;
background:<?php echo $wps2 ?>;color:<?php echo $fps2 ?>">
<?php if($SD2==0){echo '';}else{echo number_format($SD2,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:35;background-color:<?php echo $bb ?>;
background:<?php echo $wpb2 ?>;color:<?php echo $fpb2 ?>">
<?php if($SB2==0){echo '';}else{echo number_format($SB2,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:35;background-color:<?php echo $bb ?>;
background:<?php echo $wph3 ?>;color:<?php echo $fph3 ?>">
<?php if($HI3==0){echo '';}else{echo number_format($HI3,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:35;background-color:<?php echo $bb ?>;
background:<?php echo $wps3 ?>;color:<?php echo $fps3 ?>">
<?php if($SD3==0){echo '';}else{echo number_format($SD3,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:35;background-color:<?php echo $bb ?>;
background:<?php echo $wpb3 ?>;color:<?php echo $fpb3 ?>">
<?php if($SB3==0){echo '';}else{echo number_format($SB3,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:35;background-color:<?php echo $bb ?>;
background:<?php echo $wph4 ?>;color:<?php echo $fph4 ?>">
<?php if($HI4==0){echo '';}else{echo number_format($HI4,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:35;background-color:<?php echo $bb ?>;
background:<?php echo $wps4 ?>;color:<?php echo $fps4 ?>">
<?php if($SD4==0){echo '';}else{echo number_format($SD4,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:35;background-color:<?php echo $bb ?>;
background:<?php echo $wpb4 ?>;color:<?php echo $fpb4 ?>">
<?php if($SB4==0){echo '';}else{echo number_format($SB4,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:35;background-color:<?php echo $bb ?>;
background:<?php echo $wph5 ?>;color:<?php echo $fph5 ?>">
<?php if($HI5==0){echo '';}else{echo number_format($HI5,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:35;background-color:<?php echo $bb ?>;
background:<?php echo $wps5 ?>;color:<?php echo $fps5 ?>">
<?php if($SD5==0){echo '';}else{echo number_format($SD5,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:35;background-color:<?php echo $bb ?>;
background:<?php echo $wpb5 ?>;color:<?php echo $fpb5 ?>">
<?php if($SB5==0){echo '';}else{echo number_format($SB5,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:35;background-color:<?php echo $bb ?>;
background:<?php echo $wph6 ?>;color:<?php echo $fph6 ?>">
<?php if($HI6==0){echo '';}else{echo number_format($HI6,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:35;background-color:<?php echo $bb ?>;
background:<?php echo $wps6 ?>;color:<?php echo $fps6 ?>">
<?php if($SD6==0){echo '';}else{echo number_format($SD6,2);} ?></td> 
<td style="vertical-align:middle;text-align:right;width:35;background-color:<?php echo $bb ?>;
background:<?php echo $wpb6 ?>;color:<?php echo $fpb6 ?>">
<?php if($SB6==0){echo '';}else{echo number_format($SB6,2);} ?></td>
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
var url = "../Excel/excel_tbl_mill_cpolosess?pu=<?php echo $pu?>&pi=<?php echo $pi?>&pl=<?php echo $pl?>&ep=" + f;	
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