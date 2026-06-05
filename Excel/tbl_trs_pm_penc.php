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
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='TRAKSI')  ");	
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
if($w0<=10){$wa=1; $wb=10;}else{$wa=1; $wb=$w0;}
 ?>
  
<main id="main" class="main">
<div class="pagetitle">
<h1>Monitoring Harian Preventive Maintenance (unit)</h1>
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
                    <span class="input-group-text" id="inputGroupPrepend2">Tgl Hi  </span>
                    <input type="date" name="pi" id="pi" value="<?php echo $pi ?>" class="form-control" aria-describedby="inputGroupPrepend2" >
					<input type="hidden" name="pl" id="pl" value="<?php echo $pl ?>" />                    
                  </div>
                </div>

                <div class="col-2">
                  <button type="submit" class="btn btn-primary">Kalkulasi</button>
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
 <style type="text/css">
.table { font-family: arial, sans-serif;
 /* border-collapse: collapse; */
}
.th {
/*  width: 126px; */
  height: 20px; padding: 0px 16px; text-align: left; background-color: #fafafa; }
.td { height: 20px; max-height: 56px; overflow: hidden; border-bottom: 2px solid #dddddd; border-left: 2px solid #dddddd; font-size:12px}
.pink_color {background-color: pink;}
.table_wrapper { position: relative;}
.table_scroll {  height: 73vh; overflow: auto;}
.table_wrapper table { width: 100%;}
.table_wrapper table thead th .text { position: absolute; z-index: 2;}
.tableFixHead{  overflow: auto; height: 70vh; }
.tableFixHead thead th { position: sticky; top: 0; z-index: 1; }
@media only screen and (min-width: 1440px) {
  .table_scroll { height: 77vh; overflow: auto; } }
  
.table-responsive>.fixed-column {
    position: absolute;
    display: inline-block;
    width: auto;
    border-right: 2px solid #ddd;
	border-bottom: 2px solid #dddddd; border-left: 2px solid #dddddd;
    background:#FFF;}
@media(min-width:768px) {
    .table-responsive>.fixed-column {
        display: none; } }  
</style>
                                       
<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<br>
<div id="database" style="height: 300px; width: 100%;"></div>
<br>
<div style="padding-top: 3px;">
    <div class="table_wrapper">
        <div class="tableFixHead">
            <table class="table">
<thead>
<th class="text th" style="position: sticky;left: 0; z-index: 3;text-align:center; background-color:#00F;vertical-align:middle;color:#FFF">Region</th>
<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">Area</th>
<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">Traksi</th>
<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">Uraian</th>
<?php
for($ms = $wa; $ms<=$wb;$ms++){
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='';}else{$tm='#FFF'; $tm2='';}	
echo '<th class="text th" style="vertical-align:middle;color:'.$tm.';background:'.$tm2.';text-align:center;background-color:#00F;">Tgl<br><strong>'.$ms.'</strong></th>'; } ?>
<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">sdHi</th>
</tr>
</thead>
<tbody>							
<?php $no = 0;
echo '<tr style="border: 1px solid black">';
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where rank='LOK' or rank='REG' or rank='TRAKSI' order by reg,data_order ");	}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or rank='REG' or rank='TRAKSI' order by reg,nama_region "); }elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or  kelompok='$pu' and rank='TRAKSI' ");}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or ar='$pu' and rank='TRAKSI' ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu'  ");	}
while ($tp = mysqli_fetch_array($rg)){  $region = $tp['nama_region']; $no++; 
$tsum = tsum($region);

$dtl = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$region' ");
while ($dtl1 = mysqli_fetch_array($dtl)){$reg = $dtl1['reg']; $area = $dtl1['ar']; $nama = $dtl1['nama_penjabat']; }
if($region=='BGA' or $region=='KALBAR' or $region=='KALTENG' or $region=='RIAU' or substr($region,0,3)=='REG'){
$traksi = '';}else{$traksi = $region;}	
if(substr($region,3,1)=='T' and substr($region,4,1)==''){$reg=$reg;}else{$reg=$region;}
if(strlen($area)==2){$area = '';}else{$area = $area;}

if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}

echo '
<td class="td" style="position:sticky; left: 0; z-index: 2;vertical-align:middle;text-align:center;background-color:'.$bb.'" rowspan="3">'.$reg.'</td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:'.$bb.'" rowspan="3">'.str_replace("AREA ","",uk($area)).'</td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:'.$bb.'" rowspan="3">'.$traksi.'</td>'; 

echo '<td class="td" style="vertical-align:middle;text-align:center;background-color:'.$bb.'">Target</td>';
for($ms=$wa; $ms<=$wb; $ms++){ $harian = 'tgl'.$ms;
$fr2 = mysqli_query($conn, "SELECT sum($harian) as th2, sum($tsdhi) as tsdhi2 FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and id_detail='PPMT' and status='Target' ");	
while ($fra2 = mysqli_fetch_array($fr2)){ $ml2 = $fra2['th2'];  $sdb = $fra2['tsdhi2'];} 
if($ml2==0){$ml2 = '';}else{$ml2 = ribu($ml2,0);}
echo '
	  <td class="td" style="vertical-align:middle;text-align:right;background-color:'.$bb.'">'.$ml2.'</td>'; }
	  if($sdb==0){$sdb = '';}else{$sdb = ribu($sdb,0);}
echo '<td class="td" style="vertical-align:middle;text-align:right;background-color:'.$bb.'">'.$sdb.'</td> 
 	  </tr style="border: 1px solid black">';

//AKTUAL 
if ($no>0) { echo '<tr>		
<td class="td" style="vertical-align:middle;text-align:center;background-color:'.$bb.'">Aktual</td>';
for($ms3=$wa; $ms3<=$wb; $ms3++){ $harian3 = 'tgl'.$ms3;
$fr3 = mysqli_query($conn, "SELECT sum($harian3) as harian3, sum($tsdhi) as tsdhi3 FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and id_detail='PPMT' and status='Aktual' ");	
while ($fra3 = mysqli_fetch_array($fr3)){ $ml3 = $fra3['harian3']; $sda = $fra3['tsdhi3']; } 
if($ml3==0){$ml3 = '';}else{$ml3 = ribu($ml3,0);}

echo '
	  <td class="td" style="vertical-align:middle;text-align:right;background-color:'.$bb.'">'.$ml3.'</td>'; }
	  if($sda==0){$sda = '';}else{$sda = ribu($sda,0);}
echo '<td class="td" style="vertical-align:middle;text-align:right;background-color:'.$bb.'">'.$sda.'</td> 
 	  </tr>'; 
//PENCAPAIAN %
echo '<tr style="border: 1px solid black">			
<td class="td" style="vertical-align:middle;text-align:center;background-color:'.$bb.'">Var %</td>';
for($ms3 = $wa; $ms3<=$wb; $ms3++){ $harian4 = 'tgl'.$ms3;

$ar = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Target' and id_detail='PPMT' THEN $harian4 ELSE 0 END) AS tharian4, 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Target' and id_detail='PPMT' THEN $tsdhi ELSE 0 END) AS tsdhi4,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='PPMT' THEN $harian4 ELSE 0 END) AS tharian5, 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='PPMT' THEN $tsdhi ELSE 0 END) AS tsdhi5 FROM db_trs_harian ");
while ($ar1 = mysqli_fetch_array($ar)){ $ml4 = $ar1['tharian4']; $sd4 = $ar1['tsdhi4']; $ml5 = $ar1['tharian5']; $sd5 = $ar1['tsdhi5']; } 


if($ml5==0 or $ml4==0){$var_prod ='';}else{$var_prod = ($ml5/$ml4)*100;}
if($var_prod==0){$var_prod = '';}else{$var_prod = round($var_prod,2);}
echo '
	  <td class="td" style="vertical-align:middle;text-align:right;background-color:'.$bb.';background:'.bg_grwn($var_prod).';color:'.fn_font($var_prod).'">'.$var_prod.'</td>'; }
	  if($sd5==0 or $sd4==0){$var_sd = '';}else{$var_sd = round(($sd5/$sd4)*100,2);}
echo '<td class="td" style="vertical-align:middle;text-align:right;background-color:'.$bb.';background:'.bg_grwn($var_sd).';color:'.fn_font($var_sd).'">'.$var_sd.'</td> 
 	  </tr>'; }

 } 	
 
 ?>
 </tr>
 </tbody>
</table>
</div></div></div>

</div></div></div></div></section>
<script type="text/javascript">
//---------------------------------------------------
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

<script type="text/javascript" src="canvasjs.min.js"></script>
<?php
$tsum = tsum($pu);
$ttgt = array();
$tact = array();
$tpop = array();
for($ms = $wa; $ms<=$wb;$ms++){ $akt = 'tgl'.$ms;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
$Crh = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Target' and id_detail='PPMT' THEN $akt ELSE 0 END) AS tgt,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='PPMT' THEN $akt ELSE 0 END) AS act,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and id_detail='UNOP' THEN $akt ELSE 0 END) AS pop 
						FROM db_trs_harian ");		
while ($cr = mysqli_fetch_array($Crh)){
	$pop = $cr['pop'];
	$tgt = $cr['tgt'];
	$act = $cr['act'];
	if($tgt==0 or $act==0){$per = 0;}else{$per = ($act/$tgt)*100;}
	if($ml==''){
	array_push($ttgt, array("x" => $ms, "y" => 100 )); // round($tgt,0)
	array_push($tact, array("x" => $ms, "y" => round($per,2) )); 
	array_push($tpop, array("x" => $ms, "y" => round($pop,2) )); 	
	} // end if($ml
	} // end while ($cr
}
//--------------------------------------------------------------------     
 ?>

    <script>
    window.onload = function () {
     
    var chart = new CanvasJS.Chart("database", {
    	animationEnabled: true,
		exportEnabled: true,
    	title:{text: "Realisasi Preventive Maintenance (%)"},
		axisX:{
			//valueFormatString: "####",
			valueFormatString: "%",
			interval: 1,
			crosshair: {enabled: true,snapToDataPoint: true },
		},
		axisY:[{
			//title: "Linear Scale",
		//titleFontColor: "#4F81BC",
		//lineColor: "#4F81BC",
		//labelFontColor: "#4F81BC",
		//tickColor: "#4F81BC",
		suffix: " %",
		crosshair: {enabled: true,snapToDataPoint: true },
		gridThickness: 0
		},
		],
	axisY2: {
		//title: "Percent",
		//suffix: "%",
		gridThickness: 0,
		//titleFontColor: "#C0504E",
		//lineColor: "#C0504E",
		//labelFontColor: "#C0504E",
		//tickColor: "#C0504E"
	},
			

    	legend:{cursor: "pointer",itemclick: toggleDataSeries,verticalAlign: "top"},
    	toolTip: {shared: true},
    	data: [
		{
    		type: "stackedColumn",
			color: "#fcd5b5",
    		name: "Popo Unit",
    		showInLegend: true,
			axisYType: "secondary",
			indexLabel: "{y}",
    		yValueFormatString: "#,##0.##",
    		dataPoints: <?php echo json_encode($tpop); ?>},  
		{
    		type: "line",
			color: "#000000",
    		name: "% Target",
    		showInLegend: true,
    		yValueFormatString: "#,##0.##",                 	
		//axisYType: "secondary",
		indexLabel: "{y}",			
    		dataPoints: <?php echo json_encode($ttgt); ?>},			
		{
    		type: "line",
			color: "#00b04f",
    		name: "% Aktual",
    		showInLegend: true,
    		yValueFormatString: "#,##0.##",                 	
		//axisYType: "secondary",
		indexLabel: "{y}",			
    		dataPoints: <?php echo json_encode($tact); ?>}
		
    				
			]}
	);
     
    chart.render();
    function toggleDataSeries(e){
    	if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
    		e.dataSeries.visible = false;
    	}else{
    		e.dataSeries.visible = true;}
    	chart.render();
    } }
    </script>