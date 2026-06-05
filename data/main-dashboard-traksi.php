<?php include 'index.php';  include 'fungsi.php'; //include 'footer.php';
//echo '	<script type="text/javascript">
//		var currURL = window.location.href;
//		var url = (currURL.split(window.location.host)[1]).split("?")[0];
//		window.history.pushState({}, document.title, url);
//    	</script  ';
$time_sekarang = time();	     
if($user_name=='Administrator' or $user_name=='Admin'){$balik = 'BGA';}
elseif(substr($user_name,0,3)=='REG' or substr($user_name,0,3)=='Are' or substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
$balik = $user_name;}else{$balik = '';}
if(isset($_GET['pu'])==''){$pu = $balik;}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' ");// and (em='BGA' or em='REGION' or em='ESTATE')  ");	
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;}  

if(isset($_GET['pi'])==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if(isset($_GET['pl'])==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $_GET['pl'];}
if($pi==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $pi;}
if($pl==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $pl;}
$w0 = substr($pi,8,2);
$w1 = substr($pl,8,2);
$xb0 = substr($pi,5,2); $xb1 = substr($pl,5,2);
$thn1 = substr($pi,0,4); $thn2 = $thn1-1;//$thn2 = substr($pl,0,4);
if(substr($w0,0,1)==0){$ptg1 = substr($w0,1);}else{$ptg1 = $w0;}
if(substr($w1,0,1)==0){$ptg2 = substr($w1,1);}else{$ptg2 = $w1;}

$tsdhi = sdhi($w0);
$bl = 'b'.$bln2;
$sbl = sdbl($bln1);
$tsum = tsum($pu);

$kest = array();
$pint = mysqli_query($conn, "SELECT left(estate,4) as est,left(dateout,10) as tgl FROM db_produksi_btec 
where ".$tsum." and left(kendaraan,2)='DT' and month(dateout)='$bln1' and year(dateout)='$thn1' group by left(estate,4),left(dateout,10) order by left(dateout,10) " );
while ($rw = mysqli_fetch_array($pint)){  array_push($kest, array("est" => $rw['est'],"thi" => $rw['tgl'] ));}
//echo json_encode($kest);
?>

<main id="main" class="main">
<div class="pagetitle">
<h1></h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
<form class="row g-2" >

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Unit  </span>
            <select name="pu" id="pu" class="form-control" aria-describedby="inputGroupPrepend2">
            <option value="<?php echo $pu ?>"  selected><?php echo uk($pu) ?></option>
<?php if($user_name=='Administrator' or $user_name=='Admin'){
$q2 = mysqli_query($conn,"select * from db_region where rank='LOK' or rank='REG' or rank='TRAKSI' ");
}elseif(substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
$q2 = mysqli_query($conn,"select * from db_region where (lokasi='$user_name' and (rank='LOK' or rank='REG' or rank='TRAKSI' )) ");
}elseif(substr($user_name,0,3)=='REG'){
$q2 = mysqli_query($conn,"select * from db_region where (rg='$user_name' and (rank='REG' or rank='TRAKSI' )) ");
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
                    <span class="input-group-text" id="inhi">Tgl Hi</span>
                    <input type="date" name="pi" id="pi" value="<?php echo $pi ?>" class="form-control" aria-describedby="inhi" >
                  </div>
                </div>
                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inhl">Tgl HL</span>
            		<input type="date" name="pl2" id="pl2" value="<?php echo $pl ?>" class="form-control" aria-describedby="inhl" >                   
					<input type="hidden" name="pl" id="pl" class="form-control" value="<?php echo $pl ?>" />                    
                  </div>
                </div>

                <div class="col-2">
                  <button id="ganti" class="btn btn-primary">Kalkulasi</button>
                </div>
                                
</form></div></div>    

<link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css"/>
<script type="text/javascript" src="DataTables/datatables.min.js"></script>
<script type="text/javascript" src="DataTables/jquery.dataTables.js"></script>  
                                           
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

<div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
<div class="card bg-light d-flex flex-fill">
<div class="card-header text-muted border-bottom-0" style="background:#7030A0">
<span class="input-group-text" id="inputGroupPrepend2" style="background:#7030A0; color:#FFF">Angkutan TBS vs Lain2 (ton)</span> 
</div>

<div class="card-body pt-0"  style="background:#7B68EE">
<div class="row">

<div class="col-5 text-center">
<div id="grf1" ></div>
<script>
var options = {
series: [1257, 1194],
colors: ['rgba(75, 172, 198,0.5)', 'rgba(145, 198, 213,0.5)' ],
chart: {width: 280, type: 'pie', },
labels: ['TBS', 'Lain2'],
responsive: [{breakpoint: 380,
options: {chart: {width: 100},
legend: { position: 'bottom'}
} }] };
var chart = new ApexCharts(document.querySelector("#grf1"), options);
chart.render();
</script>
</div>
<br>
<div class="col-7">
<div class="table-responsive">        
<table class="table table-bordered">
<thead>
<tr>
<th style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center"></th>
<th style="vertical-align:middle;text-align:center">1</th>
<th style="vertical-align:middle;text-align:center">2</th>
<th style="vertical-align:middle;text-align:center"></th>
<th style="vertical-align:middle;text-align:center">Var</th>
</tr>
</thead>
<tr>
<td class="td" style="vertical-align:middle;text-align:left;">TBS</td>
<td class="td" style="vertical-align:middle;text-align:right;">1.212</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
</tr>
<tr>
<td class="td" style="vertical-align:middle;text-align:left;">Lain2</td>
<td class="td" style="vertical-align:middle;text-align:right;">1.212</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
</tr>
<tr>
<td class="td" style="vertical-align:middle;text-align:left;">Unit Int Opr</td>
<td class="td" style="vertical-align:middle;text-align:right;">1.212</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
</tr>
<tr>
<td class="td" style="vertical-align:middle;text-align:left;">Rata" TBS</td>
<td class="td" style="vertical-align:middle;text-align:right;">1.212</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
</tr>
<tr>
<td class="td" style="vertical-align:middle;text-align:left;">Rata" All</td>
<td class="td" style="vertical-align:middle;text-align:right;">1.212</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
</tr>
</tbody>
</table>                    
</div></div>
</div>        
</div></div></div>

<div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
<div class="card bg-light d-flex flex-fill">
<div class="card-header text-muted border-bottom-0" style="background:#00504E">
<span class="input-group-text" id="inputGroupPrepend2" style="background:#00504E; color:#FFF">Angkutan TBS DT Internal vs Eksternal (ton)</span>
</div>

<div class="card-body pt-0" style="background:#008B8B;">
<div class="row">

<div class="col-5 text-center">
<div id="grf2" ></div>
<script>
var options = {
series: [1257, 1194],
colors: ['rgba(155, 187, 89,0.5)', 'rgba(185, 205, 150,0.5)' ],
chart: {width: 280, type: 'pie', },
labels: ['Internal', 'Eksternal'],
responsive: [{breakpoint: 380,
options: {chart: {width: 100},
legend: { position: 'bottom'}
} }] };
var chart = new ApexCharts(document.querySelector("#grf2"), options);
chart.render();
</script>
</div>
<br>
<div class="col-7">
<div class="table-responsive">        
<table class="table table-bordered">
<thead>
<tr>
<th style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center"></th>
<th style="vertical-align:middle;text-align:center">1</th>
<th style="vertical-align:middle;text-align:center">2</th>
<th style="vertical-align:middle;text-align:center"></th>
<th style="vertical-align:middle;text-align:center">Var</th>
</tr>
</thead>
<tr>
<td class="td" style="vertical-align:middle;text-align:left;">TBS</td>
<td class="td" style="vertical-align:middle;text-align:right;">1.212</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
</tr>
<tr>
<td class="td" style="vertical-align:middle;text-align:left;">Lain2</td>
<td class="td" style="vertical-align:middle;text-align:right;">1.212</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
</tr>
<tr>
<td class="td" style="vertical-align:middle;text-align:left;">Unit Int Opr</td>
<td class="td" style="vertical-align:middle;text-align:right;">1.212</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
</tr>
<tr>
<td class="td" style="vertical-align:middle;text-align:left;">Rata" TBS</td>
<td class="td" style="vertical-align:middle;text-align:right;">1.212</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
</tr>
<tr>
<td class="td" style="vertical-align:middle;text-align:left;">Rata" All</td>
<td class="td" style="vertical-align:middle;text-align:right;">1.212</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
<td class="td" style="vertical-align:middle;text-align:right;">343</td>
</tr>
</tbody>
</table>                    
</div></div>
</div>        
</div></div></div>

<div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
<div class="card bg-light d-flex flex-fill">
<div class="card-header text-muted border-bottom-0" style="background:#1C41B6">
<span class="input-group-text" id="inputGroupPrepend2" style="background:#1C41B6; color:#FFF">Angkutan TBS DT Internal</span> 
</div>
<div class="card-body pt-0" style="background:#4472C4">
<div class="row">

<div class="col-12 text-center">
<div id="grf3" ></div>
<script>
var options = { series: [{ name: 'Hi', data: [
<?php foreach($kest as $key=>$v){
	$ac1 = mysqli_query($conn, "SELECT sum(netto) as act1 FROM db_produksi_btec WHERE left(kendaraan,2)='DT' and left(dateout,10)='".$v['thi']."' and left(estate,4)='".$v['est']."' ");	
	while ($nb1 = mysqli_fetch_array($ac1)){ echo round($nb1['act1'],2).','; } } ?>
], },  {name: 'HL', data: [
<?php foreach($kest as $key=>$v){
	$ac2 = mysqli_query($conn, "SELECT sum(netto) as act2 FROM db_produksi_btec WHERE left(kendaraan,2)='DT' and left(dateout,10)='".$v['thi']."' and left(estate,4)='".$v['est']."' ");	
	while ($nb2 = mysqli_fetch_array($ac2)){ echo round($nb2['act2'],2).','; } } ?>
] }],
chart: { height: 250,type: 'area', toolbar: { show: false }, },
display: false,
markers: { size: 0 }, colors: ['rgba(255, 192, 0,0.5)', 'rgba(0, 128, 0,0.5)' ],
grid: {show: false }, legend: {show: false}, yaxis: {show: false},
fill: { type: "gradient", gradient: { shadeIntensity: 1, opacityFrom: 0.3, opacityTo: 0.4, stops: [0, 90, 100] } },
dataLabels: {enabled: false }, stroke: {curve: 'smooth', width: 2}, 
xaxis: {type: 'date', lines: { show: false}, categories: [
<?php $n = 0; foreach($kest as $key=>$v){$n=$n+1; echo $n.','; } ?>
] }, tooltip: { x: {  format: 'dd' }, }, };

var chart = new ApexCharts(document.querySelector("#grf3"), options);
chart.render(); 
</script>
</div>
<br>
<div class="col-12">
</div>
</div>        
</div></div></div>

</div>
</section>
                    
<section class="section">
<div class="row"> 
<div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
<div class="card bg-light d-flex flex-fill">
<div class="card-header text-muted border-bottom-0" style="background:#606;color:#FFF">
<span class="input-group-text" id="inputGroupPrepend2" style="background:#606;color:#FFF">Output Road Grader</span> 
</div>


</div></div>

<div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
<div class="card bg-light d-flex flex-fill">
<div class="card-header text-muted border-bottom-0" style="background:#375623;color:#FFF">
<span class="input-group-text" id="inputGroupPrepend2" style="background:#375623;color:#FFF">Output Compactor</span>
</div>

</div></div>

<div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
<div class="card bg-light d-flex flex-fill">
<div class="card-header text-muted border-bottom-0" style="background:#203764;color:#FFF">
<span class="input-group-text" id="inputGroupPrepend2" style="background:#203764;color:#FFF">Output Alat Berat (All)</span>
</div>


</div></div>
<!-- End row -->
</div>
</section>

<script type="text/javascript">
$(document).ready(function(){
//---------------------------------------------------
//$(window).bind("load", function(){
 //ol_prd();  
//});	
//---------------------------------------------------		
function ol_prd(){
	var pu = $("#pu").val();
	var pi = document.getElementById("pi").value;	
	var prd_link = $("#prd_link").val();
	$.ajax({
		type : 'get',
		url : 'link/prd_link.php',
		data : 'pu=' + pu + '&pi=' + pi + '&prd_link=' + prd_link,
		success : function(data){
			$('.data-prd').html(data);		
		} }); 	
	};		
//---------------------------------------------------	
$("#prd_link").change(function(){
	var pu = $("#pu").val();
	var pi = document.getElementById("pi").value;	
	var prd_link = $("#prd_link").val();
	$.ajax({
		type : 'get',
		url : 'link/prd_link.php',
		data : 'pu=' + pu + '&pi=' + pi + '&prd_link=' + prd_link,
		success : function(data){
			$('.data-prd').html(data);		
			
		} }); 	
	});
//---------------------------------------------------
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
