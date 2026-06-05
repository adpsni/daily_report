<?php include 'index.php'; include 'footer.php'; include 'fungsi.php';
$time_sekarang = time();	     
if($user_name=='Administrator' or $user_name=='Admin'){$balik = 'BGA';}
elseif(substr($user_name,0,3)=='REG' or substr($user_name,0,3)=='Are' or substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
$balik = $user_name;}else{$balik = '';}
if(isset($_GET['pu'])==''){$pu = $balik;}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");	
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;} 

if(isset($_POST['mb'])==''){$mb = 'RPNS';}else{$mb = $_POST['mb'];}
$q2 = mysqli_query($conn,"select * from db_mutubuah_std where id='$mb' ");
while ($data = mysqli_fetch_array($q2)) { $mb2 = $data['item']; }
if(isset($_POST['pi'])==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $_POST['pi'];}
if($pi==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $pi;}
$w0 = substr($pi,8,2);
$xb0 = substr($pi,5,2); $xb1 = substr($pl,5,2);
$thn1 = substr($pi,0,4); $thn2 = $thn1-1;//$thn2 = substr($pl,0,4);
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
$bln1 = (int)date('m', strtotime($pi));
if ($bln1 == 1) {
	$bln2 = 12;
} else {
	$bln2 = (int)date('m', strtotime($pi))-1;
}

$sb = mysqli_query($conn, "SELECT 
	sum(CASE WHEN id='$mb' and detail='Standar' THEN sub2 ELSE 0 END) AS std FROM db_mutubuah_std  ");
while ($sb2 = mysqli_fetch_array($sb)) { $standar = $sb2['std']; } 
	?>
<main id="main" class="main">
<div class="pagetitle">
<h1>FFB QUALITY DASHBOARD</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputunit">Unit  </span>
            <select name="pu" id="pu" class="form-control" aria-describedby="inputunit">
<option value="<?php echo $pu ?>"  selected><?php echo uk($pu) ?></option>
<?php if($user_name=='Administrator' or $user_name=='Admin'){
$q2 = mysqli_query($conn,"select * from db_region where em='BGA' or em='REGION' or em='ESTATE' ");}else{
$q2 = mysqli_query($conn,"select * from db_region where nama_region='$user_name' or kelompok='$user_name' or (lokasi='$user_name' and em<>'DIVISI' AND em<>'MILL') or (reg='$user_name' and em<>'MILL') ");}
while ($data = mysqli_fetch_array($q2)) {	
if($pu == $data['nama_region']){ $f = 'disabled';}else{$f = '';}
echo "<option value=".$data['nama_region']." $f>".uk($data['nama_region'])."</option>";  } ?>
</select>                  
                  </div>
                </div>  
                                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputhi">Tgl Hi  </span>                   
                    <input type="date" name="pi" id="pi" value="<?php echo $pi ?>" class="form-control" aria-describedby="inputhi" >
                  </div>
                </div>
                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputhl">Tgl HL</span>
            		<input type="date" name="pl2" id="pl2" value="<?php //echo $pl ?>" class="form-control" aria-describedby="inputhl" >
					<input type="hidden" name="pl" id="pl" value="<?php //echo $pl ?>" />                    
                  </div>
                </div>

                
                <div class="col-md-3">
                  <div class="input-group">
                    <span class="input-group-text" id="inputdown">Item</span> 
<select name="mb" id="mb" class="form-control" aria-describedby="inputdown">
<option value="<?php echo $mb ?>"  selected><?php echo strtoupper($mb2) ?></option>
<?php
$q2 = mysqli_query($conn,"select * from db_mutubuah_std group by id ");
while ($data = mysqli_fetch_array($q2)) {	
if($mb == $data['id']){ $f = 'disabled';}else{$f = '';}
echo "<option value=".$data['id']." $f>".strtoupper($data['item'])."</option>";  } ?>
</select>                                  
                  </div>
                </div>
                <div class="col-2">
                  <button type="submit" class="btn btn-success"><i class="bi bi-check-circle"></i></button>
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

<div class="row">
<div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
<div class="card">
<h5 class="card-header"><u>GRAFIK <?php echo strtoupper($mb2).' '.$pu.' '.$standar ?></u></h5>
<div class="card-body">
<canvas id="rpn1"></canvas>
</div></div></div>
</div>
<?php
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln2' and ket<>'M' and ket<>'L' ");	
while ($fr = mysqli_fetch_array($fr0)){$result1[] = $fr; }
for($ms = 1; $ms<=$w0;$ms++){	
$fr1 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' and ket<>'M' and ket<>'L'  ");	
while ($fr2 = mysqli_fetch_array($fr1)){$result2[] = $fr2;   } } 		
?>
      
<script>
if ($("#rpn1").length) {
var ctx = document.getElementById("rpn1").getContext("2d");
var myChart = new Chart(ctx, {	
type: "bar",
data: {
labels: [<?php 
	foreach($result1 as $a1){ $act1 = 'tgl'.$a1['tgl']; 
	$ac1 = mysqli_query($conn, "SELECT sum($act1) as act1 FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln2' and estate='$pu' and id_detail='$mb' "); 
	while ($nb1 = mysqli_fetch_array($ac1)){ if($nb1['act1']>0){echo str_replace("tgl","",$act1).',';} } } 
	foreach($result2 as $a2){ $act2 = 'tgl'.$a2['tgl'];
	$ac2 = mysqli_query($conn, "SELECT sum($act2) as act2 FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and id_detail='$mb' ");	
	while ($nb2 = mysqli_fetch_array($ac2)){ if($nb2['act2']>0){echo str_replace("tgl","",$act2).',';} } }
?>],
datasets: [
{label: "Budget",type: "line",
	data: [<?php 
	foreach($result1 as $a3){ $act3 = 'tgl'.$a3['tgl']; 
	$ac3 = mysqli_query($conn, "SELECT sum($act3) as act3 FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln2' and estate='$pu' and id_detail='$mb' "); 
	while ($nb3 = mysqli_fetch_array($ac3)){ if($nb3['act3']>0){echo $standar.',';} } } 
	foreach($result2 as $a4){ $act4 = 'tgl'.$a4['tgl'];
	$ac4 = mysqli_query($conn, "SELECT sum($act4) as act4 FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and id_detail='$mb' ");	
	while ($nb4 = mysqli_fetch_array($ac4)){ if($nb4['act4']>0){echo $standar.',';} } }
	?>],
	backgroundColor: "rgba(255, 64, 123,0)",
	borderColor: "rgba(255, 64, 123,1)",
	borderWidth: 6 }, 
{label: "Aktual",type: "bar",
	data: [<?php 
	foreach($result1 as $a5){ $act5 = 'tgl'.$a5['tgl']; 
	$ac5 = mysqli_query($conn, "SELECT sum($act5) as act5 FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln2' and estate='$pu' and id_detail='$mb' "); 
	while ($nb5 = mysqli_fetch_array($ac5)){ if($nb5['act5']>0){echo round($nb5['act5'],2).',';} } } 
	foreach($result2 as $a6){ $act6 = 'tgl'.$a6['tgl']; 
	$ac6 = mysqli_query($conn, "SELECT sum($act6) as act6 FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and id_detail='$mb' "); 
	while ($nb6 = mysqli_fetch_array($ac6)){ if($nb6['act6']>0){echo round($nb6['act6'],2).',';} } } 
	?>],
	backgroundColor: "<?php echo 'greenyellow';//if($ripeness>$poor1 and $ripeness<=$poor2 ){ echo 'red';}elseif($ripeness>$sati1 and $ripeness<=$sati2 ){ echo 'yellow';}elseif($ripeness>$fair1 and $ripeness<=$fair2 ){ echo 'sandybrown';}elseif($ripeness>$good1 and $ripeness<=$good2 ){ echo 'greenyellow';}elseif($ripeness>$exce2){ echo 'blue';}else{ echo 'blue';}?>", //0-70 : red, 70-75: yellow, 75-80: sandybrown, 80-100 : greenyellow , blue
	borderColor: "rgba(89, 105, 255,0.5)",
	borderWidth: 1 }
		  ] },
		  
options: {
responsive: true,	
tooltips: {mode: 'index',intersect: false},
hover: {mode: 'nearest',intersect: false},
legend: {display: true, position: "top"} }			
		
		 }); }	
		 
</script>

<script type="text/javascript">
var currURL = window.location.href;
var url = (currURL.split(window.location.host)[1]).split("?")[0];
window.history.pushState({}, document.title, url);
//window.history.pushState('', 'New Page Title', '/Daily Report');
//---------------------------------------------------
    var frm = $('#form-data');
	//endLoading();
    frm.submit(function (ev) {
		startLoading();
        $.ajax({
            type: frm.attr('method'),
            url: frm.attr('action'),
            data: frm.serialize(),
            success: function (data) { 
                window.location.reload();	
				
            } });
        ev.preventDefault();
    });
	endLoading();
//---------------------------------------------------
        function startLoading() {
            $("#divLoading").modal('show');
        }
        function endLoading() {
            $("#divLoading").modal('hide');
        }	
//---------------------------------------------------
//window.onload = function(){document.getElementById('pl2').disabled=true}
$(document).ready(function () {
//--------------------------------------------------------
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