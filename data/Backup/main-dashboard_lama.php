<?php include 'index.php';  include 'fungsi.php'; //include 'footer.php';
//echo '	<script type="text/javascript">
//		var currURL = window.location.href;
//		var url = (currURL.split(window.location.host)[1]).split("?")[0];
//		window.history.pushState({}, document.title, url);
//    </script  ';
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
$cnf4 = str_replace("RNPN","RENC VS AKT LUAS DIPANEN",$cnf4);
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
			<?php if($user_name=='Administrator' or $user_name=='Admin'){
            $q2 = mysqli_query($conn,"select * from db_region where em='BGA' or em='REGION' or em='ESTATE' ");
            }elseif(substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
            $q2 = mysqli_query($conn,"select * from db_region where (lokasi='$user_name' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE' )) ");
            }elseif(substr($user_name,0,3)=='REG'){
            $q2 = mysqli_query($conn,"select * from db_region where (rg='$user_name' and (rank='REG' or rank='AREA' or rank='ESTATE' )) ");
            }elseif(substr($user_name,0,3)=='Are'){
            $q2 = mysqli_query($conn,"select * from db_region where (ar='$user_name' and (rank='AREA' or rank='ESTATE' )) ");}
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
</div></div>
<!-- End row -->
</div>

 <style type="text/css">
.table { font-family: arial, sans-serif;
 /* border-collapse: collapse; */
}
.th {
/*  width: 126px; */
  height: 20px; padding: 0px 16px; text-align: left; background-color: #fafafa; }
.td { height: 20px; max-height: 56px; overflow: hidden; border-bottom: 2px solid #dddddd; border-left: 2px solid #dddddd;}
.pink_color {background-color: pink;}
.table_wrapper { position: relative;}
.table_scroll {  height: 73vh; overflow: auto;}
.table_wrapper table { width: 100%;}
.table_wrapper table thead th .text { position: absolute; z-index: 2;}
.tableFixHead{  overflow: auto; height: 70vh; }
.tableFixHead thead th { position: sticky; top: 0; z-index: 1; }
@media only screen and (min-width: 1440px) {
  .table_scroll { height: 77vh; overflow: auto; } }
</style>   

<!-- Tab1 -->
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Default Tabs</h5>

              <!-- Default Tabs -->
              <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true">
                  Luas Dipanen</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#hancak" type="button" role="tab" aria-controls="profile" aria-selected="false">
                  Hancak Tdk Tuntas</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#restan" type="button" role="tab" aria-controls="contact" aria-selected="false">
                  Restan</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#puspanen" type="button" role="tab" aria-controls="contact" aria-selected="false">
                  Pus > 9 Hari</button>
                </li>    
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#tkpanen" type="button" role="tab" aria-controls="contact" aria-selected="false">
                  TK Panen</button>
                </li>   
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#output" type="button" role="tab" aria-controls="contact" aria-selected="false">
                  Output</button>
                </li>  
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#hkepanen" type="button" role="tab" aria-controls="contact" aria-selected="false">
                  HKE</button>
                </li>                                                           
              </ul>
              <div class="tab-content pt-2" id="myTabContent">
                <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
<div style="padding-top: 3px;">
<div class="table_wrapper">
<div class="tableFixHead">
<table class="table">
<thead>
<th class="text th" style="position: sticky;text-align:center;color:#FFF;background-color:#7030A0;">Unit</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">Hari Lalu</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">Hari Ini</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;" colspan="2">Hi-HL</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">sdHi</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">sdBi</th>
</thead>
<?php
$no = 0; if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='REGION' order by bg ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' and em='ESTATE') order by ar ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}
while ($tp = mysqli_fetch_array($rg)){ 
$region = $tp['nama_region']; $no++;
if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($region,0,3)=='BGA'){ $esum = "id_area>'' "; }
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $esum = "id_lokasi='".$region."'"; }
elseif(substr($region,0,3)=='REG'){ $esum = "id_region='".$region."'"; }
elseif(substr($region,0,3)=='Are'){  $esum = "id_area='".$region."'"; }
else{ $esum = $est."='".$region."'"; }
//-----------------------------------------------------------------
$t1 = mysqli_query($conn, "SELECT sum($ptg1) as Pptg1, sum($ptg2) as Pptg2, sum($tsdhi) as Ptshi FROM 
db_panen where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and detail='Luas Dipanen' ");
while ($pt1 = mysqli_fetch_array($t1)){$hi = $pt1['Pptg1']; $hl = $pt1['Pptg2']; $nshi = $pt1['Ptshi']; }
$jshi = 0;
for($ns = 1; $ns<=$w0;$ns++){
$tgl = 'tgl'.$ns;
$bfr0 = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_panen WHERE tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and detail='Luas Dipanen' ");	
while ($bfr = mysqli_fetch_array($bfr0)){
$n0 = $bfr['tgl']; if($n0==0){$jshi=$jshi;}else{$jshi++; } }  }
if($nshi==0 or $jshi==0){$shi=0;}else{$shi = $nshi/$jshi;}

$bfr1 = mysqli_query($conn, "SELECT sum($sbl) as sbl  FROM db_panen_bln WHERE tahun='$thn1' and ".$esum." and ket='Aktual' and detail='Luas Dipanen' ");	
while ($bfr2 = mysqli_fetch_array($bfr1)){ if($bfr2['sbl']==0){$sbld=0;}else{$sbld = $bfr2['sbl']; } }
if($sbld==0 or $shi==0){$sbi=0;}else{$sbi= ($sbld+$shi)/$bln1;}
//-----------------------------------------------------------------
if($hi==0 or $hl==0){$kurang=''; }else{ $kurang = ($hi-$hl); }
if($kurang<0 ){
$fp0 = '#FFF'; $wp0 = '#F00';}//merah
elseif($kurang>0 ){
$fp0 = '#000'; $wp0 = '#0F0';}//biru
else{$fp0 = '#FFF'; $wp0 = '';}
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}	
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="td" style="vertical-align:middle;text-align:center;width:150;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($hl==0){echo '';}else{echo number_format($hl,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($hi==0){echo '';}else{echo number_format($hi,0);} ?></td> 
<td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php if($kurang>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($kurang>0){ echo '▲';}elseif($kurang<0){ echo '▼';}else{echo '';}	 ?></td>
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>
;background:<?php echo $wp0 ?>;color:<?php echo $fp0 ?>"><?php if($kurang==0){echo '';}else{echo number_format($kurang,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($shi==0){echo '';}else{echo number_format($shi,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($sbi==0){echo '';}else{echo number_format($sbi,0);} ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>
</div></div></div>

                </div>
                <div class="tab-pane fade" id="hancak" role="tabpanel" aria-labelledby="hancak-tab">

<div style="padding-top: 3px;">
<div class="table_wrapper">
<div class="tableFixHead">
<table class="table">
<thead>
<th class="text th" style="position: sticky;text-align:center;color:#FFF;background-color:#7030A0;">Unit</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">Hari Lalu</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">Hari Ini</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;" colspan="2">Hi-HL</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">sdHi</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">sdBi</th>
</thead>
<?php
$no = 0; if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='REGION' order by bg ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' and em='ESTATE') order by ar ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}
while ($tp = mysqli_fetch_array($rg)){ 
$region = $tp['nama_region']; $no++;
if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($region,0,3)=='BGA'){ $esum = "id_area>'' "; }
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $esum = "id_lokasi='".$region."'"; }
elseif(substr($region,0,3)=='REG'){ $esum = "id_region='".$region."'"; }
elseif(substr($region,0,3)=='Are'){  $esum = "id_area='".$region."'"; }
else{ $esum = $est."='".$region."'"; }
//-----------------------------------------------------------------
$t1 = mysqli_query($conn, "SELECT sum($ptg1) as Pa1,sum($ptg2) as Pa2, sum($tsdhi) as Pa3 FROM 
db_panen where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and detail='Luas Dipanen' ");
while ($pt1 = mysqli_fetch_array($t1)){$hia = $pt1['Pa1']; $hla = $pt1['Pa2']; $shia = $pt1['Pa3']; }

$t2 = mysqli_query($conn, "SELECT sum($ptg1) as Pr1,sum($ptg2) as Pr2, sum($tsdhi) as Pr3 FROM 
db_panen where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and detail='Rencana Dipanen' ");
while ($pt2 = mysqli_fetch_array($t2)){$hir = $pt2['Pr1']; $hlr = $pt2['Pr2']; $shir = $pt2['Pr3']; }

$hi = $hir-$hia; $hl = $hlr-$hla;

$jshia = 0;
for($nsa = 1; $nsa<=$w0;$nsa++){
$tgl = 'tgl'.$nsa;
$bfr0 = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_panen WHERE tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and detail='Luas Dipanen' ");	
while ($bfr = mysqli_fetch_array($bfr0)){
$n0 = $bfr['tgl']; if($n0==0){$jshia=$jshia;}else{$jshia++; } }  }
if($shia==0 or $jshia==0){$shi_acta=0;}else{$shi_acta = $shia/$jshia;}

$jshir = 0;
for($nsr = 1; $nsr<=$w0;$nsr++){
$tgl = 'tgl'.$nsr;
$bfr0 = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_panen WHERE tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and detail='Rencana Dipanen' ");	
while ($bfr = mysqli_fetch_array($bfr0)){
$n0 = $bfr['tgl']; if($n0==0){$jshir=$jshir;}else{$jshir++; } }  }
if($shir==0 or $jshir==0){$shi_actr=0;}else{$shi_actr = $shir/$jshir;}

$shi = $shi_actr-$shi_acta;

$bfa2 = mysqli_query($conn, "SELECT sum($sbl) as sbl  FROM db_panen_bln WHERE tahun='$thn1' and ".$esum." and ket='Aktual' and detail='Hancak Tidak Tuntas' ");	
while ($bfr2 = mysqli_fetch_array($bfa2)){ if($bfr2['sbl']==0){$sbla=0;}else{$sbla = $bfr2['sbl']; } }
if($sbla==0 or $shi==0){$sbi=0;}else{$sbi = ($sbla+$shi)/$bln1;}	
//-----------------------------------------------------------------
if($hi==0 or $hl==0){$kurang=''; }else{ $kurang = ($hi-$hl); }
if($kurang<0 ){
$fp0 = '#FFF'; $wp0 = '#F00';}//merah
elseif($kurang>0 ){
$fp0 = '#000'; $wp0 = '#0F0';}//biru
else{$fp0 = '#FFF'; $wp0 = '';}
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}	
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="td" style="vertical-align:middle;text-align:center;width:150;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($hl==0){echo '';}else{echo number_format($hl,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($hi==0){echo '';}else{echo number_format($hi,0);} ?></td> 
<td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php if($kurang>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($kurang>0){ echo '▲';}elseif($kurang<0){ echo '▼';}else{echo '';}	 ?></td>
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>
;background:<?php echo $wp0 ?>;color:<?php echo $fp0 ?>"><?php if($kurang==0){echo '';}else{echo number_format($kurang,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($shi==0){echo '';}else{echo number_format($shi,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($sbi==0){echo '';}else{echo number_format($sbi,0);} ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>
</div></div></div>

                </div>
                <div class="tab-pane fade" id="restan" role="tabpanel" aria-labelledby="restan-tab">

<div style="padding-top: 3px;">
<div class="table_wrapper">
<div class="tableFixHead">
<table class="table">
<thead>
<th class="text th" style="position: sticky;text-align:center;color:#FFF;background-color:#7030A0;">Unit</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">Hari Lalu</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">Hari Ini</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;" colspan="2">Hi-HL</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">sdHi</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">sdBi</th>
</thead>
<?php
$no = 0; if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='REGION' order by bg ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' and em='ESTATE') order by ar ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}
while ($tp = mysqli_fetch_array($rg)){ 
$region = $tp['nama_region']; $no++;
if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($region,0,3)=='BGA'){ $esum = "id_area>'' "; }
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $esum = "id_lokasi='".$region."'"; }
elseif(substr($region,0,3)=='REG'){ $esum = "id_region='".$region."'"; }
elseif(substr($region,0,3)=='Are'){  $esum = "id_area='".$region."'"; }
else{ $esum = $est."='".$region."'"; }
//-----------------------------------------------------------------
$t1 = mysqli_query($conn, "SELECT sum($ptg1) as Pptg1, sum($ptg2) as Pptg2, sum($tsdhi) as Ptshi FROM 
db_panen where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='RSTN' ");
while ($pt1 = mysqli_fetch_array($t1)){$hi = $pt1['Pptg1']; $hl = $pt1['Pptg2']; $nshi = $pt1['Ptshi']; }
$jshi = 0;
for($ns = 1; $ns<=$w0;$ns++){
$tgl = 'tgl'.$ns;
$bfr0 = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_panen WHERE tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='RSTN' ");	
while ($bfr = mysqli_fetch_array($bfr0)){
$n0 = $bfr['tgl']; if($n0==0){$jshi=$jshi;}else{$jshi++; } }  }
if($nshi==0 or $jshi==0){$shi=0;}else{$shi = $nshi/$jshi;}

$bfr1 = mysqli_query($conn, "SELECT sum($sbl) as sbl  FROM db_panen_bln WHERE tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='RSTN' ");	
while ($bfr2 = mysqli_fetch_array($bfr1)){ if($bfr2['sbl']==0){$sbld=0;}else{$sbld = $bfr2['sbl']; } }
if($sbld==0 or $shi==0){$sbi=0;}else{$sbi= ($sbld+$shi)/$bln1;}
//-----------------------------------------------------------------
if($hi==0 or $hl==0){$kurang=''; }else{ $kurang = ($hi-$hl); }
if($kurang<0 ){
$fp0 = '#FFF'; $wp0 = '#F00';}//merah
elseif($kurang>0 ){
$fp0 = '#000'; $wp0 = '#0F0';}//biru
else{$fp0 = '#FFF'; $wp0 = '';}
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}	
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="td" style="vertical-align:middle;text-align:center;width:150;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($hl==0){echo '';}else{echo number_format($hl,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($hi==0){echo '';}else{echo number_format($hi,0);} ?></td> 
<td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php if($kurang>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($kurang>0){ echo '▲';}elseif($kurang<0){ echo '▼';}else{echo '';}	 ?></td>
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>
;background:<?php echo $wp0 ?>;color:<?php echo $fp0 ?>"><?php if($kurang==0){echo '';}else{echo number_format($kurang,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($shi==0){echo '';}else{echo number_format($shi,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($sbi==0){echo '';}else{echo number_format($sbi,0);} ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>
</div></div></div>

                </div>
                <div class="tab-pane fade" id="puspanen" role="tabpanel" aria-labelledby="puspanen-tab">

<div style="padding-top: 3px;">
<div class="table_wrapper">
<div class="tableFixHead">
<table class="table">
<thead>
<th class="text th" style="position: sticky;text-align:center;color:#FFF;background-color:#7030A0;">Unit</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">Hari Lalu</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">Hari Ini</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;" colspan="2">Hi-HL</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">sdHi</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">sdBi</th>
</thead>
<?php
$no = 0; if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='REGION' order by bg ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' and em='ESTATE') order by ar ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}
while ($tp = mysqli_fetch_array($rg)){ 
$region = $tp['nama_region']; $no++;
if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($region,0,3)=='BGA'){ $esum = "id_area>'' "; }
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $esum = "id_lokasi='".$region."'"; }
elseif(substr($region,0,3)=='REG'){ $esum = "id_region='".$region."'"; }
elseif(substr($region,0,3)=='Are'){  $esum = "id_area='".$region."'"; }
else{ $esum = $est."='".$region."'"; }
//-----------------------------------------------------------------
$t1 = mysqli_query($conn, "SELECT sum($ptg1) as Pptg1, sum($ptg2) as Pptg2, sum($tsdhi) as Ptshi FROM 
db_panen where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PUS9' ");
while ($pt1 = mysqli_fetch_array($t1)){$hi = $pt1['Pptg1']; $hl = $pt1['Pptg2']; $nshi = $pt1['Ptshi']; }
$jshi = 0;
for($ns = 1; $ns<=$w0;$ns++){
$tgl = 'tgl'.$ns;
$bfr0 = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_panen WHERE tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PUS9' ");	
while ($bfr = mysqli_fetch_array($bfr0)){
$n0 = $bfr['tgl']; if($n0==0){$jshi=$jshi;}else{$jshi++; } }  }
if($nshi==0 or $jshi==0){$shi=0;}else{$shi = $nshi/$jshi;}

$bfr1 = mysqli_query($conn, "SELECT sum($sbl) as sbl  FROM db_panen_bln WHERE tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PUS9' ");	
while ($bfr2 = mysqli_fetch_array($bfr1)){ if($bfr2['sbl']==0){$sbld=0;}else{$sbld = $bfr2['sbl']; } }
if($sbld==0 or $shi==0){$sbi=0;}else{$sbi= ($sbld+$shi)/$bln1;}
//-----------------------------------------------------------------
if($hi==0 or $hl==0){$kurang=''; }else{ $kurang = ($hi-$hl); }
if($kurang<0 ){
$fp0 = '#FFF'; $wp0 = '#F00';}//merah
elseif($kurang>0 ){
$fp0 = '#000'; $wp0 = '#0F0';}//biru
else{$fp0 = '#FFF'; $wp0 = '';}
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}	
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="td" style="vertical-align:middle;text-align:center;width:150;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($hl==0){echo '';}else{echo number_format($hl,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($hi==0){echo '';}else{echo number_format($hi,0);} ?></td> 
<td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php if($kurang>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($kurang>0){ echo '▲';}elseif($kurang<0){ echo '▼';}else{echo '';}	 ?></td>
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>
;background:<?php echo $wp0 ?>;color:<?php echo $fp0 ?>"><?php if($kurang==0){echo '';}else{echo number_format($kurang,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($shi==0){echo '';}else{echo number_format($shi,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($sbi==0){echo '';}else{echo number_format($sbi,0);} ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>
</div></div></div>

                </div>
                <div class="tab-pane fade" id="tkpanen" role="tabpanel" aria-labelledby="tkpanen-tab">

<div style="padding-top: 3px;">
<div class="table_wrapper">
<div class="tableFixHead">
<table class="table">
<thead>
<th class="text th" style="position: sticky;text-align:center;color:#FFF;background-color:#7030A0;">Unit</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">Hari Lalu</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">Hari Ini</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;" colspan="2">Hi-HL</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">sdHi</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">sdBi</th>
</thead>
<?php
$no = 0; if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='REGION' order by bg ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' and em='ESTATE') order by ar ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}
while ($tp = mysqli_fetch_array($rg)){ 
$region = $tp['nama_region']; $no++;
if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($region,0,3)=='BGA'){ $esum = "id_area>'' "; }
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $esum = "id_lokasi='".$region."'"; }
elseif(substr($region,0,3)=='REG'){ $esum = "id_region='".$region."'"; }
elseif(substr($region,0,3)=='Are'){  $esum = "id_area='".$region."'"; }
else{ $esum = $est."='".$region."'"; }
//-----------------------------------------------------------------
$t1 = mysqli_query($conn, "SELECT sum($ptg1) as Pptg1, sum($ptg2) as Pptg2, sum($tsdhi) as Ptshi FROM 
db_panen where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='TKPN' ");
while ($pt1 = mysqli_fetch_array($t1)){$hi = $pt1['Pptg1']; $hl = $pt1['Pptg2']; $nshi = $pt1['Ptshi']; }
$jshi = 0;
for($ns = 1; $ns<=$w0;$ns++){
$tgl = 'tgl'.$ns;
$bfr0 = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_panen WHERE tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='TKPN' ");	
while ($bfr = mysqli_fetch_array($bfr0)){
$n0 = $bfr['tgl']; if($n0==0){$jshi=$jshi;}else{$jshi++; } }  }
if($nshi==0 or $jshi==0){$shi=0;}else{$shi = $nshi/$jshi;}

$bfr1 = mysqli_query($conn, "SELECT sum($sbl) as sbl  FROM db_panen_bln WHERE tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='TKPN' ");	
while ($bfr2 = mysqli_fetch_array($bfr1)){ if($bfr2['sbl']==0){$sbld=0;}else{$sbld = $bfr2['sbl']; } }
if($sbld==0 or $shi==0){$sbi=0;}else{$sbi= ($sbld+$shi)/$bln1;}
//-----------------------------------------------------------------
if($hi==0 or $hl==0){$kurang=''; }else{ $kurang = ($hi-$hl); }
if($kurang<0 ){
$fp0 = '#FFF'; $wp0 = '#F00';}//merah
elseif($kurang>0 ){
$fp0 = '#000'; $wp0 = '#0F0';}//biru
else{$fp0 = '#FFF'; $wp0 = '';}
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}	
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="td" style="vertical-align:middle;text-align:center;width:150;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($hl==0){echo '';}else{echo number_format($hl,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($hi==0){echo '';}else{echo number_format($hi,0);} ?></td> 
<td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php if($kurang>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($kurang>0){ echo '▲';}elseif($kurang<0){ echo '▼';}else{echo '';}	 ?></td>
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>
;background:<?php echo $wp0 ?>;color:<?php echo $fp0 ?>"><?php if($kurang==0){echo '';}else{echo number_format($kurang,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($shi==0){echo '';}else{echo number_format($shi,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($sbi==0){echo '';}else{echo number_format($sbi,0);} ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>
</div></div></div>

                </div>
                <div class="tab-pane fade" id="output" role="tabpanel" aria-labelledby="output-tab">

<div style="padding-top: 3px;">
<div class="table_wrapper">
<div class="tableFixHead">
<table class="table">
<thead>
<th class="text th" style="position: sticky;text-align:center;color:#FFF;background-color:#7030A0;">Unit</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">Hari Lalu</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">Hari Ini</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;" colspan="2">Hi-HL</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">sdHi</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">sdBi</th>
</thead>
<?php
$no = 0; if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='REGION' order by bg ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' and em='ESTATE') order by ar ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}
while ($tp = mysqli_fetch_array($rg)){ 
$region = $tp['nama_region']; $no++;
if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($region,0,3)=='BGA'){ $esum = "id_area>'' "; }
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $esum = "id_lokasi='".$region."'"; }
elseif(substr($region,0,3)=='REG'){ $esum = "id_region='".$region."'"; }
elseif(substr($region,0,3)=='Are'){  $esum = "id_area='".$region."'"; }
else{ $esum = $est."='".$region."'"; }
//-----------------------------------------------------------------
$Fatila = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='PRDT' THEN $sbl ELSE 0 END) AS psbl FROM db_produksi_aktual_bulanan ");						
$Fatilb = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='HKPN' THEN $sbl ELSE 0 END) AS tsbl FROM db_panen_bln  ");								
while ($pt0 = mysqli_fetch_array($Fatila)){if($pt0['psbl']==0){$psbl=0;}else{$psbl=$pt0['psbl']*1000; }}
while ($pt0 = mysqli_fetch_array($Fatilb)){if($pt0['tsbl']==0){$tsbl=0;}else{$tsbl=$pt0['tsbl']; } }
 
$t1 = mysqli_query($conn, "SELECT sum($ptg1) as Pptg1, sum($ptg2) as Pptg2, sum($tsdhi) as Ptshi FROM 
db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='PRDT' ");
while ($pt1 = mysqli_fetch_array($t1)){
	if($pt1['Pptg1']==0){$Phi = 0;}else{$Phi = $pt1['Pptg1']*1000;}
	if($pt1['Pptg2']==0){$Phl = 0;}else{$Phl = $pt1['Pptg2']*1000;}
	if($pt1['Ptshi']==0){$Ptshi = 0;}else{$Ptshi = $pt1['Ptshi']*1000;} }

$t2 = mysqli_query($conn, "SELECT sum($ptg1) as Tptg1, sum($ptg2) as Tptg2, sum($tsdhi) as Ttshi FROM 
db_panen where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='TKPN' ");
while ($pt2 = mysqli_fetch_array($t2)){
	if($pt2['Tptg1']==0){$Thi = 0;}else{$Thi = $pt2['Tptg1'];} 
	if($pt2['Tptg2']==0){$Thl = 0;}else{$Thl = $pt2['Tptg2'];} 
	if($pt2['Ttshi']==0){$Ttshi = 0;}else{$Ttshi = $pt2['Ttshi'];} }
if($Phi==0 or $Thi==0){$hi=0;}else{$hi = ($Phi/$Thi); }
if($Phl==0 or $Thl==0){$hl=0;}else{$hl = ($Phl/$Thl); }
if($Ptshi==0 or $Ttshi==0){$shi=0;}else{$shi = ($Ptshi/$Ttshi); }
if(($psbl+$Ptshi)==0 or ($tsbl+$Ttshi)==0){$sbi=0;}else{$sbi = (($psbl+$Ptshi)/($tsbl+$Ttshi)); }
//-----------------------------------------------------------------
if($hi==0 or $hl==0){$kurang=''; }else{ $kurang = ($hi-$hl); }
if($kurang<0 ){
$fp0 = '#FFF'; $wp0 = '#F00';}//merah
elseif($kurang>0 ){
$fp0 = '#000'; $wp0 = '#0F0';}//biru
else{$fp0 = '#FFF'; $wp0 = '';}
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}	
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="td" style="vertical-align:middle;text-align:center;width:150;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($hl==0){echo '';}else{echo number_format($hl,0);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($hi==0){echo '';}else{echo number_format($hi,0);} ?></td> 
<td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php if($kurang>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($kurang>0){ echo '▲';}elseif($kurang<0){ echo '▼';}else{echo '';}	 ?></td>
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>
;background:<?php echo $wp0 ?>;color:<?php echo $fp0 ?>"><?php if($kurang==0){echo '';}else{echo number_format($kurang,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($shi==0){echo '';}else{echo number_format($shi,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($sbi==0){echo '';}else{echo number_format($sbi,0);} ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>
</div></div></div>

                </div>  
                <div class="tab-pane fade" id="hkepanen" role="tabpanel" aria-labelledby="hkepanen-tab">

<div style="padding-top: 3px;">
<div class="table_wrapper">
<div class="tableFixHead">
<table class="table">
<thead>
<th class="text th" style="position: sticky;text-align:center;color:#FFF;background-color:#7030A0;">Unit</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">Hari Lalu</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">Hari Ini</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;" colspan="2">Hi-HL</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">sdHi</th>
<th class="text th" style="text-align:center;color:#FFF;background-color:#7030A0;">sdBi</th>
</thead>
<?php
$no = 0; if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='REGION' order by bg ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (kelompok='$pu' and em='ESTATE') order by ar ");	
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}
while ($tp = mysqli_fetch_array($rg)){ 
$region = $tp['nama_region']; $no++;
if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($region,0,3)=='BGA'){ $esum = "id_area>'' "; }
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $esum = "id_lokasi='".$region."'"; }
elseif(substr($region,0,3)=='REG'){ $esum = "id_region='".$region."'"; }
elseif(substr($region,0,3)=='Are'){  $esum = "id_area='".$region."'"; }
else{ $esum = $est."='".$region."'"; }
//-----------------------------------------------------------------
$Fatil = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='AKBK' THEN $sbl ELSE 0 END) AS akbl,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='ABDB' THEN $sbl ELSE 0 END) AS adbl,
						SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='ABTD' THEN $sbl ELSE 0 END) AS atbl																			
                        FROM db_panen_bln  ");									 
while ($pt0 = mysqli_fetch_array($Fatil)){
if($pt0['akbl']==0){$akbl=0;}else{$akbl=$pt0['akbl'];}
if($pt0['adbl']==0){$adbl=0;}else{$adbl=$pt0['adbl'];}
if($pt0['atbl']==0){$atbl=0;}else{$atbl=$pt0['atbl'];}
 }

$t1 = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='TKPN' THEN $ptg1 ELSE 0 END) AS thia,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='TKPN' THEN $ptg2 ELSE 0 END) AS thla,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='TKPN' THEN $tsdhi ELSE 0 END) AS tsda,						
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='TKPS' THEN $ptg1 ELSE 0 END) AS thit,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='TKPS' THEN $ptg2 ELSE 0 END) AS thlt,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='TKPS' THEN $tsdhi ELSE 0 END) AS tsdt												
                                     FROM db_panen  ");	
									 
while ($pt1 = mysqli_fetch_array($t1)){$ahi = $pt1['thia']; $ahl = $pt1['thla']; $ashi = $pt1['tsda'];
									   $thi = $pt1['thit']; $thl = $pt1['thlt']; $tshi = $pt1['tsdt']; 
									   }

if($ahi==0 or $thi==0){$hi=0;}else{$hi = ($ahi/$thi)*100; }
if($ahl==0 or $thl==0){$hl=0;}else{$hl = ($ahl/$thl)*100; }
if($ashi==0 or $tshi==0){$shi=0;}else{$shi = ($ashi/$tshi)*100; }
if(($akbl+$ashi)==0 or ($adbl+$atbl+$tshi)==0){$sbi=0;}else{$sbi = (($akbl+$ashi)/($akbl+$adbl+$atbl+$tshi))*100; }
//-----------------------------------------------------------------
if($hi==0 or $hl==0){$kurang=''; }else{ $kurang = ($hi-$hl); }
if($kurang<0 ){
$fp0 = '#FFF'; $wp0 = '#F00';}//merah
elseif($kurang>0 ){
$fp0 = '#000'; $wp0 = '#0F0';}//biru
else{$fp0 = '#FFF'; $wp0 = '';}
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}	
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="td" style="vertical-align:middle;text-align:center;width:150;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($hl==0){echo '';}else{echo number_format($hl,2);} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($hi==0){echo '';}else{echo number_format($hi,2);} ?></td> 
<td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:<?php if($kurang>0){echo '#0F0';}else{echo '#F00';} ?>">
<?php if($kurang>0){ echo '▲';}elseif($kurang<0){ echo '▼';}else{echo '';}	 ?></td>
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>
;background:<?php echo $wp0 ?>;color:<?php echo $fp0 ?>"><?php if($kurang==0){echo '';}else{echo number_format($kurang,0);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($shi==0){echo '';}else{echo number_format($shi,2);} ?></td>
<td class="td" style="vertical-align:middle;text-align:right;width:30;background-color:<?php echo $bb ?>"><?php if($sbi==0){echo '';}else{echo number_format($sbi,2);} ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>
</div></div></div>

                </div>                                                                
              </div><!-- End Default Tabs -->

            </div>
          </div>            
<!-- End Tab1 -->

              
<div class="modal fade" id="detail_mgnx" tabindex="-1" role="dialog">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title" id="Hdr1"></h5>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
	<div class="popup-mgn"></div>
</div></div></div></div>

<div class="modal fade" id="detail_mbhx" tabindex="-1" role="dialog">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title" id="Hdr2"></h5>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
	<div class="popup-mbh"></div>
</div></div></div></div>

<div class="modal fade" id="detail_mqtx" tabindex="-1" role="dialog">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title" id="Hdr3"></h5>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
	<div class="popup-mqt"></div>
</div></div></div></div>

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
	var mgn_link = $("#mgn_link").val();
	$.ajax({
		type : 'get',
		url : 'link/mgn_link.php',
		data : 'pu=' + pu + '&pi=' + pi + '&mgn_link=' + mgn_link,
		success : function(data){
			$('.data-mgn').html(data);
		} }); 	
	};
function ol_mbh(){	
	var pu = $("#pu").val();
	var pi = document.getElementById("pi").value;	
	var mbh_link = $("#mbh_link").val();
	$.ajax({
		type : 'get',
		url : 'link/mbh_link.php',
		data : 'pu=' + pu + '&pi=' + pi + '&mbh_link=' + mbh_link,
		success : function(data){
			$('.data-mbh').html(data);
		} }); 		
	};		
function ol_mqt(){	
	var pu = $("#pu").val();
	var pi = document.getElementById("pi").value;	
	var mqt_link = $("#mqt_link").val();
	$.ajax({
		type : 'get',
		url : 'link/mqt_link.php',
		data : 'pu=' + pu + '&pi=' + pi + '&mqt_link=' + mqt_link,
		success : function(data){
			$('.data-mqt').html(data);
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
	///$("#Hdr1").children().remove().end().append('<h4>' + mgn_link + '</h4>');	
	///$.ajax({
	//	type : 'get',
	//	url : 'link/mgn_popup.php',
	//	data : 'pu=' + pu + '&pi=' + pi + '&pl=' + pl + '&mgn_link=' + mgn_link,
	//	success : function(data){
	//		$('.popup-mgn').html(data);
	//	} }); 		
			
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
	//$("#Hdr2").children().remove().end().append('<h4>' + mbh_link + '</h4>');	
	//$.ajax({
	//	type : 'get',
	//	url : 'link/mbh_popup.php',
	//	data : 'pu=' + pu + '&pi=' + pi + '&pl=' + pl + '&mbh_link=' + mbh_link,
	//	success : function(data){
	//		$('.popup-mbh').html(data);
	//	} }); 	
				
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
	//$("#Hdr3").children().remove().end().append('<h4>' + mqt_link + '</h4>');	
	//$.ajax({
	//	type : 'get',
	//	url : 'link/mqt_popup.php',
	//	data : 'pu=' + pu + '&pi=' + pi + '&pl=' + pl + '&mqt_link=' + mqt_link,
	//	success : function(data){
	//		$('.popup-mqt').html(data);
	//	} }); 	
				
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
