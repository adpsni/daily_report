<?php include 'index.php';  include 'fungsi.php'; //include 'footer.php';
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
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($w1,0,1)==0){$ptg2 = 'tgl'.substr($w1,1);}else{$ptg2 = 'tgl'.$w1;}

if(isset($_GET['prd_link'])==''){$pst_prd = 'PRDT';}else{$pst_prd = $_GET['prd_link'];}
if(isset($_GET['ext_link'])==''){$pst_ext = 'CPOK';}else{$pst_ext = $_GET['ext_link'];}
if($pst_ext=='CPOK'){$pst_ext2='OER1';}else{$pst_ext2='KER1';}
if(isset($_GET['plm_link'])==''){$pst_plm = 'CPOK';}else{$pst_plm = $_GET['plm_link'];}
if(isset($_GET['mgn_link'])==''){$pst_mgn = 'LSPN';}else{$pst_mgn = $_GET['mgn_link'];}
if(isset($_GET['mbh_link'])==''){$pst_mbh = 'RPNS';}else{$pst_mbh = $_GET['mbh_link'];}
if(isset($_GET['mqt_link'])==''){$pst_mqt = 'UTLI';}else{$pst_mqt = $_GET['mqt_link'];}

function pst_prd($cnf1){
$cnf1 = str_replace("PRDT","FFB INTERNAL",$cnf1); 	
$cnf1 = str_replace("TBSE","FFB EKSTERNAL",$cnf1); 	
return $cnf1; }
function pst_ext($cnf2){
$cnf2 = str_replace("CPOK","OER",$cnf2); 	
$cnf2 = str_replace("KRNL","KER",$cnf2); 	
return $cnf2; }
function pst_plm($cnf3){
$cnf3 = str_replace("CPOK","CPO",$cnf3); 	
$cnf3 = str_replace("KRNL","KERNEL",$cnf3); 	
return $cnf3; }

function pst_mgn($cnf4){
$cnf4 = str_replace("RSTN","RESTAN",$cnf4); 	
$cnf4 = str_replace("LSPN","LUAS DIPANEN",$cnf4);
$cnf4 = str_replace("HTKS","HANCAK TIDAK TUNTAS",$cnf4);
$cnf4 = str_replace("PUS9","PUS. PANEN >9 HARI",$cnf4); 
$cnf4 = str_replace("TKPN","TK PANEN",$cnf4);
$cnf4 = str_replace("OUTP","OUTPUT",$cnf4);	//BLANKK
$cnf4 = str_replace("HKEP","HKE",$cnf4); //BLANK
return $cnf4; }

function pst_mbh($cnf5){
$cnf5 = str_replace("RPNS","RIPENESS",$cnf5); 	
$cnf5 = str_replace("UNRP","UNRIPE",$cnf5); 
$cnf5 = str_replace("UNDR","UNDERRIPE",$cnf5); 
$cnf5 = str_replace("OVER","OVERRIPE",$cnf5); 
$cnf5 = str_replace("EMPT","EMPTY BUNCH",$cnf5); //BLANK 
$cnf5 = str_replace("LOSE","% BRONDOL",$cnf5); 
$cnf5 = str_replace("KONT","KONTAMINASI",$cnf5); 	
return $cnf5; }

function pst_mqt($cnf6){
$cnf6 = str_replace("UTLI","UTILITAS",$cnf6); 	
$cnf6 = str_replace("TPHI","THROUGHPUT",$cnf6); 
$cnf6 = str_replace("CITT","OIL LOSSES",$cnf6); 
$cnf6 = str_replace("KITT","KERNEL LOSSES",$cnf6); 
$cnf6 = str_replace("CPIF","FFA",$cnf6); 
$cnf6 = str_replace("RSOL","RESTAN OLAH",$cnf6);  	
return $cnf6; }

if(isset($_GET['pi'])==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if($pi==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $pi;}
$w0 = substr($pi,8,2);
$xb0 = substr($pi,5,2);
$thn1 = substr($pi,0,4); $thn2 = $thn1-1;
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
$pta = str_replace("tgl","",$ptg1);
if($bln1==1){$bln2=12;}else{$bln2=$bln1-1;}
$tsdhi = sdhi($w0);
$bl = 'b'.$bln2;
$sbl = sdbl($bln1);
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
                    <input type="hidden" name="pl2" id="pl2" value="<?php echo $pl ?>" class="form-control" aria-describedby="inputGroupPrepend2" >
                    <input type="hidden" name="pl" id="pl" value="<?php echo $pl ?>" class="form-control" aria-describedby="inputGroupPrepend2" >
                  </div>
                </div>

                <div class="col-2">
                  <button id="ganti" class="btn btn-primary">Ganti Pilihan</button>
                </div>
                                
</form></div></div>   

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

<div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
<div class="card bg-light d-flex flex-fill">
<div class="card-header text-muted border-bottom-0" style="background:#7030A0">
<div class="input-group">
<span class="input-group-text" id="inputGroupPrepend2" style="background:#7030A0; color:#FFF">FFB PRODUCTION</span>
<select id="prd_link" name="prd_link" aria-describedby="inputGroupPrepend2" class="form-control" style="background:#9751CB; color:#FFF;cursor:pointer">
<option value="<?php echo $pst_prd ?>" selected><?php echo pst_prd($pst_prd) ?></option>
<?php 
$smu2 = mysqli_query($conn, "SELECT * FROM db_menu_utama WHERE id='1' ");	
	while ($smu = mysqli_fetch_array($smu2)){
	//if($smu['id_detail1']==$pst_prd){$f = 'disabled';}else{$f='';}	
	if($smu['id_detail1']<>$pst_prd){
echo '<option value="'.$smu['id_detail1'].'" '.$f.'>'.$smu['detail_menu'].'</option>
	  ';  } }  ?>
</select>  
</div></div>

<div class="data-prd"></div>
               
</div></div>

<div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
<div class="card bg-light d-flex flex-fill">
<div class="card-header text-muted border-bottom-0" style="background:#00504E">
<div class="input-group">
<span class="input-group-text" id="inputGroupPrepend2" style="background:#00504E; color:#FFF">MILL EXTRACTION</span>
<select id="ext_link" name="ext_link" aria-describedby="inputGroupPrepend2" class="form-control" style="background:#00706D; color:#FFF;cursor:pointer">
<option value="<?php echo $pst_ext ?>" selected><?php echo pst_ext($pst_ext) ?></option>
<?php 
$smu2 = mysqli_query($conn, "SELECT * FROM db_menu_utama WHERE id='2' ");	
	while ($smu = mysqli_fetch_array($smu2)){
	//if($smu['id_detail1']==$pst_ext){$f = 'disabled';}else{$f='';}
	if($smu['id_detail1']<>$pst_ext){
echo '<option value="'.$smu['id_detail1'].'" '.$f.'>'.$smu['detail_menu'].'</option>
	  ';  } } ?>
</select> 
</div></div>

<div class="data-ext"></div>

</div></div>

<div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
<div class="card bg-light d-flex flex-fill">
<div class="card-header text-muted border-bottom-0" style="background:#1C41B6">
<div class="input-group">
<span class="input-group-text" id="inputGroupPrepend2" style="background:#1C41B6; color:#FFF">PALM PRODUCT</span>
<select id="plm_link" name="plm_link" aria-describedby="inputGroupPrepend2" class="form-control" style="background:#2049CE; color:#FFF;cursor:pointer">
<option value="<?php echo $pst_plm ?>" selected><?php echo pst_plm($pst_plm) ?></option>
<?php 
$smu2 = mysqli_query($conn, "SELECT * FROM db_menu_utama WHERE id='3' ");	
	while ($smu = mysqli_fetch_array($smu2)){
	//if($smu['id_detail1']==$pst_plm){$f = 'disabled';}else{$f='';}	
	if($smu['id_detail1']<>$pst_plm){
echo '<option value="'.$smu['id_detail1'].'" '.$f.'>'.$smu['detail_menu'].'</option>
	  '; } }  ?>
</select>  
</div></div>

<div class="data-plm"></div>
                
</div></div>
<!-- End row -->
</div>
</section>
                    
<section class="section">
<div class="row"> 
<div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
<div class="card bg-light d-flex flex-fill">
<div class="card-header text-muted border-bottom-0" style="background:#606;color:#FFF">
<div class="input-group">
<span class="input-group-text" id="inputGroupPrepend2" style="background:#606;color:#FFF">MANAGEMENT PANEN</span>
<select id="mgn_link" name="mgn_link" aria-describedby="inputGroupPrepend2" class="form-control" style="background:#800080;color:#FFF;cursor:pointer">
<option value="<?php echo $pst_mgn ?>" selected><?php echo pst_mgn($pst_mgn) ?></option>
<?php 
$smu2 = mysqli_query($conn, "SELECT * FROM db_menu_utama WHERE id='4' ");	
	while ($smu = mysqli_fetch_array($smu2)){
	//if($smu['id_detail1']==$pst_mgn){$f = 'disabled';}else{$f='';}
	if($smu['id_detail1']<>$pst_mgn){
echo '<option value="'.$smu['id_detail1'].'" '.$f.'>'.$smu['detail_menu'].'</option>
	  ';  } } ?>
</select>  
</div></div>

<div class="data-mgn"></div>
<div class="tbel-mgn"></div>

</div></div>

<div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
<div class="card bg-light d-flex flex-fill">
<div class="card-header text-muted border-bottom-0" style="background:#375623;color:#FFF">
<div class="input-group">
<span class="input-group-text" id="inputGroupPrepend2" style="background:#375623;color:#FFF">MUTU BUAH</span>
<select id="mbh_link" name="mbh_link" aria-describedby="inputGroupPrepend2" class="form-control" style="background:#416529;color:#FFF;cursor:pointer">
<option value="<?php echo $pst_mbh ?>" selected><?php echo pst_mbh($pst_mbh) ?></option>
<?php 
$smu2 = mysqli_query($conn, "SELECT * FROM db_menu_utama WHERE id='5' ");	
	while ($smu = mysqli_fetch_array($smu2)){
	//if($smu['id_detail1']==$pst_mbh){$f = 'disabled';}else{$f='';}	
	if($smu['id_detail1']<>$pst_mbh){
echo '<option value="'.$smu['id_detail1'].'" '.$f.'>'.$smu['detail_menu'].'</option>
	  '; } }  ?>
</select>  
</div></div>

<div class="data-mbh"></div>
<div class="tbel-mbh"></div>
</div></div>

<div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
<div class="card bg-light d-flex flex-fill">
<div class="card-header text-muted border-bottom-0" style="background:#203764;color:#FFF">
<div class="input-group">
<span class="input-group-text" id="inputGroupPrepend2" style="background:#203764;color:#FFF">MILL QUALITY</span>
<select id="mqt_link" name="mqt_link" aria-describedby="inputGroupPrepend2" class="form-control" style="background:#305496;color:#FFF;cursor:pointer" >
<option value="<?php echo $pst_mqt ?>" selected><?php echo pst_mqt($pst_mqt) ?></option>
<?php 
$smu2 = mysqli_query($conn, "SELECT * FROM db_menu_utama WHERE id='6' ");	
	while ($smu = mysqli_fetch_array($smu2)){
	//if($smu['id_detail1']==$pst_mqt){$f = 'disabled';}else{$f='';}
	if($smu['id_detail1']<>$pst_mqt){
echo '<option value="'.$smu['id_detail1'].'" '.$f.'>'.$smu['detail_menu'].'</option>
	  '; } } ?>
</select>  
</div></div>

<div class="data-mqt"></div>
<div class="tbel-mqt"></div>
</div></div>
<!-- End row -->
</div>
</section>

<script type="text/javascript" src="xlink/jquery.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
//---------------------------------------------------
$(window).bind("load", function(){
 ol_prd(); ol_ext(); ol_plm();
 ol_mgn(); ol_mbh(); ol_mqt(); 
});	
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
function ol_ext(){	
	var pu = $("#pu").val();
	var pi = document.getElementById("pi").value;	
	var ext_link = $("#ext_link").val();
	$.ajax({
		type : 'get',
		url : 'link/ext_link.php',
		data : 'pu=' + pu + '&pi=' + pi + '&ext_link=' + ext_link,
		success : function(data){
			$('.data-ext').html(data);
		} }); 
	};
function ol_plm(){	
	var pu = $("#pu").val();
	var pi = document.getElementById("pi").value;	
	var plm_link = $("#plm_link").val();
	$.ajax({
		type : 'get',
		url : 'link/plm_link.php',
		data : 'pu=' + pu + '&pi=' + pi + '&plm_link=' + plm_link,
		success : function(data){
			$('.data-plm').html(data);
		} }); 
	};	
function ol_mgn(){	
	var pu = $("#pu").val();
	var pi = document.getElementById("pi").value;
	var pl = document.getElementById("pl").value;	
	var mgn_link = $("#mgn_link").val();
	$.ajax({
		type : 'get',
		url : 'link/mgn_link.php',
		data : 'pu=' + pu + '&pi=' + pi + '&mgn_link=' + mgn_link,
		success : function(data){
			$('.data-mgn').html(data);
		} }); 
	//---------------------------------------------------	
	$.ajax({
		type : 'get',
		url : 'link/mgn_popup.php',
		data : 'pu=' + pu + '&pi=' + pi + '&pl=' + pl + '&mgn_link=' + mgn_link,
		success : function(data){
			$('.tbel-mgn').html(data);
		} }); 				
	};
function ol_mbh(){	
	var pu = $("#pu").val();
	var pi = document.getElementById("pi").value;	
	var pl = document.getElementById("pl").value;
	var mbh_link = $("#mbh_link").val();
	$.ajax({
		type : 'get',
		url : 'link/mbh_link.php',
		data : 'pu=' + pu + '&pi=' + pi + '&mbh_link=' + mbh_link,
		success : function(data){
			$('.data-mbh').html(data);
		} }); 	
	//---------------------------------------------------	
	$.ajax({
		type : 'get',
		url : 'link/mbh_popup.php',
		data : 'pu=' + pu + '&pi=' + pi + '&pl=' + pl + '&mbh_link=' + mbh_link,
		success : function(data){
			$('.tbel-mbh').html(data);
		} }); 				
	};		
function ol_mqt(){	
	var pu = $("#pu").val();
	var pi = document.getElementById("pi").value;	
	var pl = document.getElementById("pl").value;
	var mqt_link = $("#mqt_link").val();
	$.ajax({
		type : 'get',
		url : 'link/mqt_link.php',
		data : 'pu=' + pu + '&pi=' + pi + '&mqt_link=' + mqt_link,
		success : function(data){
			$('.data-mqt').html(data);
		} }); 	
	//---------------------------------------------------	
	$.ajax({
		type : 'get',
		url : 'link/mqt_popup.php',
		data : 'pu=' + pu + '&pi=' + pi + '&pl=' + pl + '&mqt_link=' + mqt_link,
		success : function(data){
			$('.tbel-mqt').html(data);
		} }); 				
	};	
//---------------------------------------------------		
$("#ganti").change(function(){	
document.getElementById('prd_link').focus();	
 ol_prd(); ol_ext(); ol_plm();
 ol_mgn(); ol_mbh(); ol_mqt();   	
});			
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
$("#ext_link").change(function(){
	var pu = $("#pu").val();
	var pi = document.getElementById("pi").value;	
	var ext_link = $("#ext_link").val();
	$.ajax({
		type : 'get',
		url : 'link/ext_link.php',
		data : 'pu=' + pu + '&pi=' + pi + '&ext_link=' + ext_link,
		success : function(data){
			$('.data-ext').html(data);
		} }); 	
	});
//---------------------------------------------------
$("#plm_link").change(function(){
	var pu = $("#pu").val();
	var pi = document.getElementById("pi").value;	
	var plm_link = $("#plm_link").val();
	$.ajax({
		type : 'get',
		url : 'link/plm_link.php',
		data : 'pu=' + pu + '&pi=' + pi + '&plm_link=' + plm_link,
		success : function(data){
			$('.data-plm').html(data);
		} }); 	
	});
//---------------------------------------------------
$("#mgn_link").change(function(){
	var pu = $("#pu").val();
	var pi = document.getElementById("pi").value;
	var pl = document.getElementById("pl").value;	
	var mgn_link = $("#mgn_link").val();
	$.ajax({
		type : 'get',
		url : 'link/mgn_link.php',
		data : 'pu=' + pu + '&pi=' + pi + '&mgn_link=' + mgn_link,
		success : function(data){
			$('.data-mgn').html(data);
		} }); 
	//---------------------------------------------------	
	$.ajax({
		type : 'get',
		url : 'link/mgn_popup.php',
		data : 'pu=' + pu + '&pi=' + pi + '&pl=' + pl + '&mgn_link=' + mgn_link,
		success : function(data){
			$('.tbel-mgn').html(data);
		} }); 		
			
	});
//---------------------------------------------------
$("#mbh_link").change(function(){
	var pu = $("#pu").val();
	var pi = document.getElementById("pi").value;
	var pl = document.getElementById("pl").value;	
	var mbh_link = $("#mbh_link").val();
	$.ajax({
		type : 'get',
		url : 'link/mbh_link.php',
		data : 'pu=' + pu + '&pi=' + pi + '&mbh_link=' + mbh_link,
		success : function(data){
			$('.data-mbh').html(data);
		} }); 	
	//---------------------------------------------------	
	$.ajax({
		type : 'get',
		url : 'link/mbh_popup.php',
		data : 'pu=' + pu + '&pi=' + pi + '&pl=' + pl + '&mbh_link=' + mbh_link,
		success : function(data){
			$('.tbel-mbh').html(data);
		} }); 	
				
	});
//---------------------------------------------------
$("#mqt_link").change(function(){
	var pu = $("#pu").val();
	var pi = document.getElementById("pi").value;
	var pl = document.getElementById("pl").value;	
	var mqt_link = $("#mqt_link").val();
	$.ajax({
		type : 'get',
		url : 'link/mqt_link.php',
		data : 'pu=' + pu + '&pi=' + pi + '&mqt_link=' + mqt_link,
		success : function(data){
			$('.data-mqt').html(data);
		} }); 	
	//---------------------------------------------------	
	$.ajax({
		type : 'get',
		url : 'link/mqt_popup.php',
		data : 'pu=' + pu + '&pi=' + pi + '&pl=' + pl + '&mqt_link=' + mqt_link,
		success : function(data){
			$('.tbel-mqt').html(data);
		} }); 	
				
	});
//---------------------------------------------------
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
//---------------------------------------------------
</script>
