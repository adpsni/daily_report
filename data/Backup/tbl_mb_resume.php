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
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");	
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;} 
if(isset($_GET['pi'])==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if(isset($_GET['pl'])==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $_GET['pl'];}
if($pi==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $pi;}
if($pl==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $pl;}
if((substr($pi,8,2)-1)<10){$x1 = '0'.(substr($pi,8,2)-1);}else{$x1=(substr($pi,8,2)-1);}
if((substr($pi,8,2)-2)<10){$x2 = '0'.(substr($pi,8,2)-2);}else{$x2=(substr($pi,8,2)-2);}
$plh1 = substr($pi,0,8).$x1;$plh2 = substr($pi,0,8).$x2;
$w0=substr($pi,8,2); $w1=substr($plh1,8,2); $w2=substr($plh2,8,2);
$xb0 = substr($pi,5,2); $xb1 = substr($pl,5,2);
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
$thn1 = substr($pi,0,4); $thn2 = $thn1-1;//$thn2 = substr($pl,0,4);

if($w0=='01' or $w0=='02'){$ptg1='tgl3'; $ptg2='tgl2'; $ptg3='tgl1';}else{	
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($w1,0,1)==0){$ptg2 = 'tgl'.substr($w1,1);}else{$ptg2 = 'tgl'.$w1;}
if(substr($w2,0,1)==0){$ptg3 = 'tgl'.substr($w2,1);}else{$ptg3 = 'tgl'.$w2;} }

$pta = str_replace("tgl","",$ptg1);
$bln2=$bln1-1;
$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);
$sbh = sdbh($bln1);

$stdrpns = mysqli_query($conn, "SELECT * FROM db_mutubuah_std where id='RPNS' and detail='Standar'  ");	
while ($std1 = mysqli_fetch_array($stdrpns)) {	$rpns1 = $std1['sub1']; $rpns2 = $std1['sub2']; }	
$stdkont = mysqli_query($conn, "SELECT * FROM db_mutubuah_std where id='KONT' and detail='Standar'  ");	
while ($std2 = mysqli_fetch_array($stdkont)) {	$kont1 = $std2['sub1']; $kont2 = $std2['sub2']; }
$stdlose = mysqli_query($conn, "SELECT * FROM db_mutubuah_std where id='LOSE' and detail='Standar'  ");	
while ($std3 = mysqli_fetch_array($stdlose)) {	$lose1 = $std3['sub1']; $lose2 = $std3['sub2']; }
$stdunrp = mysqli_query($conn, "SELECT * FROM db_mutubuah_std where id='UNRP' and detail='Standar'  ");	
while ($std4 = mysqli_fetch_array($stdunrp)) {	$unrp1 = $std4['sub1']; $unrp2 = $std4['sub2']; }	
$stdundr = mysqli_query($conn, "SELECT * FROM db_mutubuah_std where id='UNDR' and detail='Standar'  ");	
while ($std5 = mysqli_fetch_array($stdundr)) {	$undr1 = $std5['sub1']; $undr2 = $std5['sub2']; }
$stdover = mysqli_query($conn, "SELECT * FROM db_mutubuah_std where id='OVER' and detail='Standar'  ");	
while ($std6 = mysqli_fetch_array($stdover)) {	$over1 = $std6['sub1']; $over2 = $std6['sub2']; }

$nl1 = mysqli_query($conn, "SELECT 
	sum(CASE WHEN id='RPNS' and detail='Excellent' THEN sub1 ELSE 0 END) AS rpns_exce1,
	sum(CASE WHEN id='RPNS' and detail='Excellent' THEN sub2 ELSE 0 END) AS rpns_exce2,
	sum(CASE WHEN id='RPNS' and detail='Good' THEN sub1 ELSE 0 END) AS rpns_good1,
	sum(CASE WHEN id='RPNS' and detail='Good' THEN sub2 ELSE 0 END) AS rpns_good2,
	sum(CASE WHEN id='RPNS' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS rpns_sati1,
	sum(CASE WHEN id='RPNS' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS rpns_sati2,
	sum(CASE WHEN id='RPNS' and detail='Fair' THEN sub1 ELSE 0 END) AS rpns_fair1,
	sum(CASE WHEN id='RPNS' and detail='Fair' THEN sub2 ELSE 0 END) AS rpns_fair2,
	sum(CASE WHEN id='RPNS' and detail='Poor' THEN sub1 ELSE 0 END) AS rpns_poor1,
	sum(CASE WHEN id='RPNS' and detail='Poor' THEN sub2 ELSE 0 END) AS rpns_poor2,

	sum(CASE WHEN id='KONT' and detail='Excellent' THEN sub1 ELSE 0 END) AS kont_exce1,
	sum(CASE WHEN id='KONT' and detail='Excellent' THEN sub2 ELSE 0 END) AS kont_exce2,
	sum(CASE WHEN id='KONT' and detail='Good' THEN sub1 ELSE 0 END) AS kont_good1,
	sum(CASE WHEN id='KONT' and detail='Good' THEN sub2 ELSE 0 END) AS kont_good2,
	sum(CASE WHEN id='KONT' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS kont_sati1,
	sum(CASE WHEN id='KONT' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS kont_sati2,
	sum(CASE WHEN id='KONT' and detail='Fair' THEN sub1 ELSE 0 END) AS kont_fair1,
	sum(CASE WHEN id='KONT' and detail='Fair' THEN sub2 ELSE 0 END) AS kont_fair2,
	sum(CASE WHEN id='KONT' and detail='Poor' THEN sub1 ELSE 0 END) AS kont_poor1,
	sum(CASE WHEN id='KONT' and detail='Poor' THEN sub2 ELSE 0 END) AS kont_poor2,

	sum(CASE WHEN id='LOSE' and detail='Excellent' THEN sub1 ELSE 0 END) AS lose_exce1,
	sum(CASE WHEN id='LOSE' and detail='Excellent' THEN sub2 ELSE 0 END) AS lose_exce2,
	sum(CASE WHEN id='LOSE' and detail='Good' THEN sub1 ELSE 0 END) AS lose_good1,
	sum(CASE WHEN id='LOSE' and detail='Good' THEN sub2 ELSE 0 END) AS lose_good2,
	sum(CASE WHEN id='LOSE' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS lose_sati1,
	sum(CASE WHEN id='LOSE' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS lose_sati2,
	sum(CASE WHEN id='LOSE' and detail='Fair' THEN sub1 ELSE 0 END) AS lose_fair1,
	sum(CASE WHEN id='LOSE' and detail='Fair' THEN sub2 ELSE 0 END) AS lose_fair2,
	sum(CASE WHEN id='LOSE' and detail='Poor' THEN sub1 ELSE 0 END) AS lose_poor1,
	sum(CASE WHEN id='LOSE' and detail='Poor' THEN sub2 ELSE 0 END) AS lose_poor2,						

	sum(CASE WHEN id='UNRP' and detail='Excellent' THEN sub1 ELSE 0 END) AS unrp_exce1,
	sum(CASE WHEN id='UNRP' and detail='Excellent' THEN sub2 ELSE 0 END) AS unrp_exce2,
	sum(CASE WHEN id='UNRP' and detail='Good' THEN sub1 ELSE 0 END) AS unrp_good1,
	sum(CASE WHEN id='UNRP' and detail='Good' THEN sub2 ELSE 0 END) AS unrp_good2,
	sum(CASE WHEN id='UNRP' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS unrp_sati1,
	sum(CASE WHEN id='UNRP' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS unrp_sati2,
	sum(CASE WHEN id='UNRP' and detail='Fair' THEN sub1 ELSE 0 END) AS unrp_fair1,
	sum(CASE WHEN id='UNRP' and detail='Fair' THEN sub2 ELSE 0 END) AS unrp_fair2,
	sum(CASE WHEN id='UNRP' and detail='Poor' THEN sub1 ELSE 0 END) AS unrp_poor1,
	sum(CASE WHEN id='UNRP' and detail='Poor' THEN sub2 ELSE 0 END) AS unrp_poor2,

	sum(CASE WHEN id='UNDR' and detail='Excellent' THEN sub1 ELSE 0 END) AS undr_exce1,
	sum(CASE WHEN id='UNDR' and detail='Excellent' THEN sub2 ELSE 0 END) AS undr_exce2,
	sum(CASE WHEN id='UNDR' and detail='Good' THEN sub1 ELSE 0 END) AS undr_good1,
	sum(CASE WHEN id='UNDR' and detail='Good' THEN sub2 ELSE 0 END) AS undr_good2,
	sum(CASE WHEN id='UNDR' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS undr_sati1,
	sum(CASE WHEN id='UNDR' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS undr_sati2,
	sum(CASE WHEN id='UNDR' and detail='Fair' THEN sub1 ELSE 0 END) AS undr_fair1,
	sum(CASE WHEN id='UNDR' and detail='Fair' THEN sub2 ELSE 0 END) AS undr_fair2,
	sum(CASE WHEN id='UNDR' and detail='Poor' THEN sub1 ELSE 0 END) AS undr_poor1,
	sum(CASE WHEN id='UNDR' and detail='Poor' THEN sub2 ELSE 0 END) AS undr_poor2,

	sum(CASE WHEN id='OVER' and detail='Excellent' THEN sub1 ELSE 0 END) AS over_exce1,
	sum(CASE WHEN id='OVER' and detail='Excellent' THEN sub2 ELSE 0 END) AS over_exce2,
	sum(CASE WHEN id='OVER' and detail='Good' THEN sub1 ELSE 0 END) AS over_good1,
	sum(CASE WHEN id='OVER' and detail='Good' THEN sub2 ELSE 0 END) AS over_good2,
	sum(CASE WHEN id='OVER' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS over_sati1,
	sum(CASE WHEN id='OVER' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS over_sati2,
	sum(CASE WHEN id='OVER' and detail='Fair' THEN sub1 ELSE 0 END) AS over_fair1,
	sum(CASE WHEN id='OVER' and detail='Fair' THEN sub2 ELSE 0 END) AS over_fair2,
	sum(CASE WHEN id='OVER' and detail='Poor' THEN sub1 ELSE 0 END) AS over_poor1,
	sum(CASE WHEN id='OVER' and detail='Poor' THEN sub2 ELSE 0 END) AS over_poor2
                                     FROM db_mutubuah_std  ");	
while ($dt1 = mysqli_fetch_array($nl1)) { 
$rpns_good1 = $dt1['rpns_good1'];$rpns_good2 = $dt1['rpns_good2'];
$rpns_sati1 = $dt1['rpns_sati1'];$rpns_sati2 = $dt1['rpns_sati2'];
$rpns_fair1 = $dt1['rpns_fair1'];$rpns_fair2 = $dt1['rpns_fair2'];
$rpns_poor1 = $dt1['rpns_poor1'];$rpns_poor2 = $dt1['rpns_poor2']; 

$kont_good1 = $dt1['kont_good1'];$kont_good2 = $dt1['kont_good2'];
$kont_sati1 = $dt1['kont_sati1'];$kont_sati2 = $dt1['kont_sati2'];
$kont_fair1 = $dt1['kont_fair1'];$kont_fair2 = $dt1['kont_fair2'];
$kont_poor1 = $dt1['kont_poor1'];$kont_poor2 = $dt1['kont_poor2']; 

$lose_good1 = $dt1['lose_good1'];$lose_good2 = $dt1['lose_good2'];
$lose_sati1 = $dt1['lose_sati1'];$lose_sati2 = $dt1['lose_sati2'];
$lose_fair1 = $dt1['lose_fair1'];$lose_fair2 = $dt1['lose_fair2'];
$lose_poor1 = $dt1['lose_poor1'];$lose_poor2 = $dt1['lose_poor2'];

$unrp_good1 = $dt1['unrp_good1'];$unrp_good2 = $dt1['unrp_good2'];
$unrp_sati1 = $dt1['unrp_sati1'];$unrp_sati2 = $dt1['unrp_sati2'];
$unrp_fair1 = $dt1['unrp_fair1'];$unrp_fair2 = $dt1['unrp_fair2'];
$unrp_poor1 = $dt1['unrp_poor1'];$unrp_poor2 = $dt1['unrp_poor2'];

$undr_good1 = $dt1['undr_good1'];$undr_good2 = $dt1['undr_good2'];
$undr_sati1 = $dt1['undr_sati1'];$undr_sati2 = $dt1['undr_sati2'];
$undr_fair1 = $dt1['undr_fair1'];$undr_fair2 = $dt1['undr_fair2'];
$undr_poor1 = $dt1['undr_poor1'];$undr_poor2 = $dt1['undr_poor2']; 

$over_good1 = $dt1['over_good1'];$over_good2 = $dt1['over_good2'];
$over_sati1 = $dt1['over_sati1'];$over_sati2 = $dt1['over_sati2'];
$over_fair1 = $dt1['over_fair1'];$over_fair2 = $dt1['over_fair2'];
$over_poor1 = $dt1['over_poor1'];$over_poor2 = $dt1['over_poor2']; 
} ?>
								 
								 
<main id="main" class="main">
<div class="pagetitle">
<h1>RESUME</h1>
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
<th style="vertical-align:middle;text-align:center" colspan="18">SUMMARY MUTU BUAH</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center" colspan="3">Ripeness<br>(Std <?php echo $rpns1.' '.$rpns2 ?>%)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Kontaminasi<br>(Std <?php echo $kont1.' '.$kont2 ?>%)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Loose Fruit (Brondolan)<br>(Std <?php echo $lose1.' '.$lose2 ?>%)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Unripe<br>(Std <?php echo $unrp1.' '.$unrp2 ?>%)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Under Ripe<br>(Std <?php echo $undr1.' '.$undr2 ?>%)</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Over Ripe<br>(Std <?php echo $over1.' '.$over2 ?>%)</th>
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
<th style="vertical-align:middle;text-align:center">sdHi</th>
<th style="vertical-align:middle;text-align:center">sdBi</th>
<th style="vertical-align:middle;text-align:center">Hi</th>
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

while ($tp = mysqli_fetch_array($rg)){ 
$region = $tp['nama_region']; $no++;

$dhi = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and detail='Ripeness' THEN $ptg1 ELSE 0 END) AS th3,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and detail='Kontaminasi' THEN $ptg1 ELSE 0 END) AS ti3,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and detail='Loose Fruit' THEN $ptg1 ELSE 0 END) AS tj3,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and detail='Unripe' THEN $ptg1 ELSE 0 END) AS tk3,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and detail='Underripe' THEN $ptg1 ELSE 0 END) AS tl3,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and detail='Overripe' THEN $ptg1 ELSE 0 END) AS tm3,

						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and detail='Ripeness' THEN $tsdhi ELSE 0 END) AS sdth2,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and detail='Kontaminasi' THEN $tsdhi ELSE 0 END) AS sdti2,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and detail='Loose Fruit' THEN $tsdhi ELSE 0 END) AS sdtj2,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and detail='Unripe' THEN $tsdhi ELSE 0 END) AS sdtk2,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and detail='Underripe' THEN $tsdhi ELSE 0 END) AS sdtl2,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and detail='Overripe' THEN $tsdhi ELSE 0 END) AS sdtm2					
                                     FROM db_mutubuah  ");	

while ($pt0 = mysqli_fetch_array($dhi)){
if($pt0['th3']==0){$th3=0;}else{$th3=$pt0['th3'];} if($pt0['sdth2']==0){$sdth2=0;}else{$sdth2=$pt0['sdth2'];}
if($pt0['ti3']==0){$ti3=0;}else{$ti3=$pt0['ti3'];} if($pt0['sdti2']==0){$sdti2=0;}else{$sdti2=$pt0['sdti2'];}
if($pt0['tj3']==0){$tj3=0;}else{$tj3=$pt0['tj3'];} if($pt0['sdtj2']==0){$sdtj2=0;}else{$sdtj2=$pt0['sdtj2'];}
if($pt0['tk3']==0){$tk3=0;}else{$tk3=$pt0['tk3'];} if($pt0['sdtk2']==0){$sdtk2=0;}else{$sdtk2=$pt0['sdtk2'];}
if($pt0['tl3']==0){$tl3=0;}else{$tl3=$pt0['tl3'];} if($pt0['sdtl2']==0){$sdtl2=0;}else{$sdtl2=$pt0['sdtl2'];}
if($pt0['tm3']==0){$tm3=0;}else{$tm3=$pt0['tm3'];} if($pt0['sdtm2']==0){$sdtm2=0;}else{$sdtm2=$pt0['sdtm2'];}  }
// ------------ Ripeness									 
$jshith = 0;
for($nsth = 1; $nsth<=$w0;$nsth++){ $tglth = 'tgl'.$nsth;
$bfr0 = mysqli_query($conn, "SELECT * FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and detail='Ripeness' ");	
while ($bfr = mysqli_fetch_array($bfr0)){
$nth = $bfr[$tglth]; if($nth==0){$jshith=$jshith;}else{$jshith++; } }  }
if($sdth2==0 or $jshith==0){$th2=0;}else{$th2 = $sdth2/$jshith;}
$bfr1 = mysqli_query($conn, "SELECT sum($sbl) as sbth  FROM db_mutubuah_bln WHERE tahun='$thn1' and estate='$region' and ket='Aktual' and detail='Ripeness' ");	
while ($bfr2 = mysqli_fetch_array($bfr1)){ if($bfr2['sbth']==0){$sbth=0;}else{$sbth = $bfr2['sbth']; } }
if($sbth==0 or $th2==0){$th1=0;}else{$th1= ($sbth+$th2)/$bln1;}
// ------------ Kontaminasi
$jshiti = 0;
for($nsti = 1; $nsti<=$w0;$nsti++){ $tglti = 'tgl'.$nsti;
$bfr0 = mysqli_query($conn, "SELECT * FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and detail='Kontaminasi' ");	
while ($bfr = mysqli_fetch_array($bfr0)){
$nti = $bfr[$tglti]; if($nti==0){$jshiti=$jshiti;}else{$jshiti++; } }  }
if($sdti2==0 or $jshiti==0){$ti2=0;}else{$ti2 = $sdti2/$jshiti;}
$bfr1 = mysqli_query($conn, "SELECT sum($sbl) as sbti  FROM db_mutubuah_bln WHERE tahun='$thn1' and estate='$region' and ket='Aktual' and detail='Kontaminasi' ");	
while ($bfr2 = mysqli_fetch_array($bfr1)){ if($bfr2['sbti']==0){$sbti=0;}else{$sbti = $bfr2['sbti']; } }
if($sbti==0 or $ti2==0){$ti1=0;}else{$ti1= ($sbti+$ti2)/$bln1;}
// ------------ Losess
$jshitj = 0;
for($nstj = 1; $nstj<=$w0;$nstj++){ $tgltj = 'tgl'.$nstj;
$bfr0 = mysqli_query($conn, "SELECT * FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and detail='Loose Fruit' ");	
while ($bfr = mysqli_fetch_array($bfr0)){
$ntj = $bfr[$tgltj]; if($ntj==0){$jshitj=$jshitj;}else{$jshitj++; } }  }
if($sdtj2==0 or $jshitj==0){$tj2=0;}else{$tj2 = $sdtj2/$jshitj;}
$bfr1 = mysqli_query($conn, "SELECT sum($sbl) as sbtj  FROM db_mutubuah_bln WHERE tahun='$thn1' and estate='$region' and ket='Aktual' and detail='Loose Fruit' ");	
while ($bfr2 = mysqli_fetch_array($bfr1)){ if($bfr2['sbtj']==0){$sbtj=0;}else{$sbtj = $bfr2['sbtj']; } }
if($sbtj==0 or $tj2==0){$tj1=0;}else{$tj1= ($sbtj+$tj2)/$bln1;}
// ------------ Unripe
$jshitk = 0;
for($nstk = 1; $nstk<=$w0;$nstk++){ $tgltk = 'tgl'.$nstk;
$bfr0 = mysqli_query($conn, "SELECT * FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and detail='Unripe' ");	
while ($bfr = mysqli_fetch_array($bfr0)){
$ntk = $bfr[$tgltk]; if($ntk==0){$jshitk=$jshitk;}else{$jshitk++; } }  }
if($sdtk2==0 or $jshitk==0){$tk2=0;}else{$tk2 = $sdtk2/$jshitk;}
$bfr1 = mysqli_query($conn, "SELECT sum($sbl) as sbtk  FROM db_mutubuah_bln WHERE tahun='$thn1' and estate='$region' and ket='Aktual' and detail='Unripe' ");	
while ($bfr2 = mysqli_fetch_array($bfr1)){ if($bfr2['sbtk']==0){$sbtk=0;}else{$sbtk = $bfr2['sbtk']; } }
if($sbtk==0 or $tk2==0){$tk1=0;}else{$tk1= ($sbtk+$tk2)/$bln1;}
// ------------ Underripe
$jshitl = 0;
for($nstl = 1; $nstl<=$w0;$nstl++){ $tgltl = 'tgl'.$nstl;
$bfr0 = mysqli_query($conn, "SELECT * FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and detail='Underripe' ");	
while ($bfr = mysqli_fetch_array($bfr0)){
$ntl = $bfr[$tgltl]; if($ntl==0){$jshitl=$jshitl;}else{$jshitl++; } }  }
if($sdtl2==0 or $jshitl==0){$tl2=0;}else{$tl2 = $sdtl2/$jshitl;}
$bfr1 = mysqli_query($conn, "SELECT sum($sbl) as sbtl  FROM db_mutubuah_bln WHERE tahun='$thn1' and estate='$region' and ket='Aktual' and detail='Underripe' ");	
while ($bfr2 = mysqli_fetch_array($bfr1)){ if($bfr2['sbtl']==0){$sbtl=0;}else{$sbtl = $bfr2['sbtl']; } }
if($sbtl==0 or $tl2==0){$tl1=0;}else{$tl1= ($sbtl+$tl2)/$bln1;}
// ------------ Overripe
$jshitm = 0;
for($nstm = 1; $nstm<=$w0;$nstm++){ $tgltm = 'tgl'.$nstm;
$bfr0 = mysqli_query($conn, "SELECT * FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and detail='Overripe' ");	
while ($bfr = mysqli_fetch_array($bfr0)){
$ntm = $bfr[$tgltm]; if($ntm==0){$jshitm=$jshitm;}else{$jshitm++; } }  }
if($sdtm2==0 or $jshitm==0){$tm2=0;}else{$tm2 = $sdtm2/$jshitm;}
$bfr1 = mysqli_query($conn, "SELECT sum($sbl) as sbtm  FROM db_mutubuah_bln WHERE tahun='$thn1' and estate='$region' and ket='Aktual' and detail='Overripe' ");	
while ($bfr2 = mysqli_fetch_array($bfr1)){ if($bfr2['sbtm']==0){$sbtm=0;}else{$sbtm = $bfr2['sbtm']; } }
if($sbtm==0 or $tm2==0){$tm1=0;}else{$tm1= ($sbtm+$tm2)/$bln1;}
//ripeness
	if($th1>$rpns_poor1 and $th1<=$rpns_poor2 ){$fph1 = '#FFF'; $wph1 = $merah;}
elseif($th1>$rpns_sati1 and $th1<=$rpns_sati2 ){$fph1 = '#000'; $wph1 = $lime;}
elseif($th1>$rpns_fair1 and $th1<=$rpns_fair2 ){$fph1 = '#000'; $wph1 = $kuning;}
elseif($th1>$rpns_good1 and $th1<=$rpns_good2 ){$fph1 = '#000'; $wph1 = $hijau;}
								 		   else{$fph1 = '#FFF'; $wph1 = '';}
	if($th2>$rpns_poor1 and $th2<=$rpns_poor2 ){$fph2 = '#FFF'; $wph2 = $merah;}
elseif($th2>$rpns_sati1 and $th2<=$rpns_sati2 ){$fph2 = '#000'; $wph2 = $lime;}
elseif($th2>$rpns_fair1 and $th2<=$rpns_fair2 ){$fph2 = '#000'; $wph2 = $kuning;}
elseif($th2>$rpns_good1 and $th2<=$rpns_good2 ){$fph2 = '#000'; $wph2 = $hijau;}
								 		   else{$fph2 = '#FFF'; $wph2 = '';}
	if($th3>$rpns_poor1 and $th3<=$rpns_poor2 ){$fph3 = '#FFF'; $wph3 = $merah;}
elseif($th3>$rpns_sati1 and $th3<=$rpns_sati2 ){$fph3 = '#000'; $wph3 = $lime;}
elseif($th3>$rpns_fair1 and $th3<=$rpns_fair2 ){$fph3 = '#000'; $wph3 = $kuning;}
elseif($th3>$rpns_good1 and $th3<=$rpns_good2 ){$fph3 = '#000'; $wph3 = $hijau;}
								 		   else{$fph3 = '#FFF'; $wph3 = '';}								 
//kontaminasi
	if($ti1>$kont_poor1 and $ti1<=$kont_poor2 ){$fpi1 = '#FFF'; $wpi1 = $merah;}
elseif($ti1>$kont_sati1 and $ti1<=$kont_sati2 ){$fpi1 = '#000'; $wpi1 = $lime;}
elseif($ti1>$kont_fair1 and $ti1<=$kont_fair2 ){$fpi1 = '#000'; $wpi1 = $kuning;}
elseif($ti1>$kont_good1 and $ti1<=$kont_good2 ){$fpi1 = '#000'; $wpi1 = $hijau;}
								 		   else{$fpi1 = '#FFF'; $wpi1 = '';}
	if($ti2>$kont_poor1 and $ti2<=$kont_poor2 ){$fpi2 = '#FFF'; $wpi2 = $merah;}
elseif($ti2>$kont_sati1 and $ti2<=$kont_sati2 ){$fpi2 = '#000'; $wpi2 = $lime;}
elseif($ti2>$kont_fair1 and $ti2<=$kont_fair2 ){$fpi2 = '#000'; $wpi2 = $kuning;}
elseif($ti2>$kont_good1 and $ti2<=$kont_good2 ){$fpi2 = '#000'; $wpi2 = $hijau;}
								 	  	   else{$fpi2 = '#FFF'; $wpi2 = '';}
	if($ti3>$kont_poor1 and $ti3<=$kont_poor2 ){$fpi3 = '#FFF'; $wpi3 = $merah;}
elseif($ti3>$kont_sati1 and $ti3<=$kont_sati2 ){$fpi3 = '#000'; $wpi3 = $lime;}
elseif($ti3>$kont_fair1 and $ti3<=$kont_fair2 ){$fpi3 = '#000'; $wpi3 = $kuning;}
elseif($ti3>$kont_good1 and $ti3<=$kont_good2 ){$fpi3 = '#000'; $wpi3 = $hijau;}
								 		   else{$fpi3 = '#FFF'; $wpi3 = '';}
//Berondolan
	if($tj1>$lose_poor1 and $tj1<=$lose_poor2 ){$fpj1 = '#FFF'; $wpj1 = $merah;}
elseif($tj1>$lose_sati1 and $tj1<=$lose_sati2 ){$fpj1 = '#000'; $wpj1 = $lime;}
elseif($tj1>$lose_fair1 and $tj1<=$lose_fair2 ){$fpj1 = '#000'; $wpj1 = $kuning;}
elseif($tj1>$lose_good1 and $tj1<=$lose_good2 ){$fpj1 = '#000'; $wpj1 = $hijau;}
								 		   else{$fpj1 = '#FFF'; $wpj1 = '';}
	if($tj2>$lose_poor1 and $tj2<=$lose_poor2 ){$fpj2 = '#FFF'; $wpj2 = $merah;}
elseif($tj2>$lose_sati1 and $tj2<=$lose_sati2 ){$fpj2 = '#000'; $wpj2 = $lime;}
elseif($tj2>$lose_fair1 and $tj2<=$lose_fair2 ){$fpj2 = '#000'; $wpj2 = $kuning;}
elseif($tj2>$lose_good1 and $tj2<=$lose_good2 ){$fpj2 = '#000'; $wpj2 = $hijau;}
								 	  	   else{$fpj2 = '#FFF'; $wpj2 = '';}
	if($tj3>$lose_poor1 and $tj3<=$lose_poor2 ){$fpj3 = '#FFF'; $wpj3 = $merah;}
elseif($tj3>$lose_sati1 and $tj3<=$lose_sati2 ){$fpj3 = '#000'; $wpj3 = $lime;}
elseif($tj3>$lose_fair1 and $tj3<=$lose_fair2 ){$fpj3 = '#000'; $wpj3 = $kuning;}
elseif($tj3>$lose_good1 and $tj3<=$lose_good2 ){$fpj3 = '#000'; $wpj3 = $hijau;}
								 		   else{$fpj3 = '#FFF'; $wpj3 = '';}
//Unripe
	if($tk1>$unrp_poor1 and $tk1<=$unrp_poor2 ){$fpk1 = '#FFF'; $wpk1 = $merah;}
elseif($tk1>$unrp_sati1 and $tk1<=$unrp_sati2 ){$fpk1 = '#000'; $wpk1 = $lime;}
elseif($tk1>$unrp_fair1 and $tk1<=$unrp_fair2 ){$fpk1 = '#000'; $wpk1 = $kuning;}
elseif($tk1>$unrp_good1 and $tk1<=$unrp_good2 ){$fpk1 = '#000'; $wpk1 = $hijau;}
								 		   else{$fpk1 = '#FFF'; $wpk1 = '';}
	if($tk2>$unrp_poor1 and $tk2<=$unrp_poor2 ){$fpk2 = '#FFF'; $wpk2 = $merah;}
elseif($tk2>$unrp_sati1 and $tk2<=$unrp_sati2 ){$fpk2 = '#000'; $wpk2 = $lime;}
elseif($tk2>$unrp_fair1 and $tk2<=$unrp_fair2 ){$fpk2 = '#000'; $wpk2 = $kuning;}
elseif($tk2>$unrp_good1 and $tk2<=$unrp_good2 ){$fpk2 = '#000'; $wpk2 = $hijau;}
								 	  	   else{$fpk2 = '#FFF'; $wpk2 = '';}
	if($tk3>$unrp_poor1 and $tk3<=$unrp_poor2 ){$fpk3 = '#FFF'; $wpk3 = $merah;}
elseif($tk3>$unrp_sati1 and $tk3<=$unrp_sati2 ){$fpk3 = '#000'; $wpk3 = $lime;}
elseif($tk3>$unrp_fair1 and $tk3<=$unrp_fair2 ){$fpk3 = '#000'; $wpk3 = $kuning;}
elseif($tk3>$unrp_good1 and $tk3<=$unrp_good2 ){$fpk3 = '#000'; $wpk3 = $hijau;}
								 		   else{$fpk3 = '#FFF'; $wpk3 = '';}
//Underipe
	if($tl1>$undr_poor1 and $tl1<=$undr_poor2 ){$fpl1 = '#FFF'; $wpl1 = $merah;}
elseif($tl1>$undr_sati1 and $tl1<=$undr_sati2 ){$fpl1 = '#000'; $wpl1 = $lime;}
elseif($tl1>$undr_fair1 and $tl1<=$undr_fair2 ){$fpl1 = '#000'; $wpl1 = $kuning;}
elseif($tl1>$undr_good1 and $tl1<=$undr_good2 ){$fpl1 = '#000'; $wpl1 = $hijau;}
								 		   else{$fpl1 = '#FFF'; $wpl1 = '';}
	if($tl2>$undr_poor1 and $tl2<=$undr_poor2 ){$fpl2 = '#FFF'; $wpl2 = $merah;}
elseif($tl2>$undr_sati1 and $tl2<=$undr_sati2 ){$fpl2 = '#000'; $wpl2 = $lime;}
elseif($tl2>$undr_fair1 and $tl2<=$undr_fair2 ){$fpl2 = '#000'; $wpl2 = $kuning;}
elseif($tl2>$undr_good1 and $tl2<=$undr_good2 ){$fpl2 = '#000'; $wpl2 = $hijau;}
								 	  	   else{$fpl2 = '#FFF'; $wpl2 = '';}
	if($tl3>$undr_poor1 and $tl3<=$undr_poor2 ){$fpl3 = '#FFF'; $wpl3 = $merah;}
elseif($tl3>$undr_sati1 and $tl3<=$undr_sati2 ){$fpl3 = '#000'; $wpl3 = $lime;}
elseif($tl3>$undr_fair1 and $tl3<=$undr_fair2 ){$fpl3 = '#000'; $wpl3 = $kuning;}
elseif($tl3>$undr_good1 and $tl3<=$undr_good2 ){$fpl3 = '#000'; $wpl3 = $hijau;}
								 		   else{$fpl3 = '#FFF'; $wpl3 = '';}
//Overipe
	if($tm1>$over_poor1 and $tm1<=$over_poor2 ){$fpm1 = '#FFF'; $wpm1 = $merah;}
elseif($tm1>$over_sati1 and $tm1<=$over_sati2 ){$fpm1 = '#000'; $wpm1 = $lime;}
elseif($tm1>$over_fair1 and $tm1<=$over_fair2 ){$fpm1 = '#000'; $wpm1 = $kuning;}
elseif($tm1>$over_good1 and $tm1<=$over_good2 ){$fpm1 = '#000'; $wpm1 = $hijau;}
								 		   else{$fpm1 = '#FFF'; $wpm1 = '';}
	if($tm2>$over_poor1 and $tm2<=$over_poor2 ){$fpm2 = '#FFF'; $wpm2 = $merah;}
elseif($tm2>$over_sati1 and $tm2<=$over_sati2 ){$fpm2 = '#000'; $wpm2 = $lime;}
elseif($tm2>$over_fair1 and $tm2<=$over_fair2 ){$fpm2 = '#000'; $wpm2 = $kuning;}
elseif($tm2>$over_good1 and $tm2<=$over_good2 ){$fpm2 = '#000'; $wpm2 = $hijau;}
								 	  	   else{$fpm2 = '#FFF'; $wpm2 = '';}
	if($tm3>$over_poor1 and $tm3<=$over_poor2 ){$fpm3 = '#FFF'; $wpm3 = $merah;}
elseif($tm3>$over_sati1 and $tm3<=$over_sati2 ){$fpm3 = '#000'; $wpm3 = $lime;}
elseif($tm3>$over_fair1 and $tm3<=$over_fair2 ){$fpm3 = '#000'; $wpm3 = $kuning;}
elseif($tm3>$over_good1 and $tm3<=$over_good2 ){$fpm3 = '#000'; $wpm3 = $hijau;}
								 		   else{$fpm3 = '#FFF'; $wpm3 = '';}

if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;width:100px;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td style="vertical-align:middle;text-align:right;width:60px;background-color:<?php echo $bb ?>;
background:<?php echo $wph3 ?>;color:<?php echo $fph3 ?>"><?php if($th3==0){echo '';}else{echo number_format($th3,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60px;background-color:<?php echo $bb ?>;
background:<?php echo $wph2 ?>;color:<?php echo $fph2 ?>"><?php if($th2==0){echo '';}else{echo number_format($th2,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60px;background-color:<?php echo $bb ?>;
background:<?php echo $wph1 ?>;color:<?php echo $fph1 ?>"><?php if($th1==0){echo '';}else{echo number_format($th1,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60px;background-color:<?php echo $bb ?>;
background:<?php echo $wpi3 ?>;color:<?php echo $fpi3 ?>"><?php if($ti3==0){echo '';}else{echo number_format($ti3,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60px;background-color:<?php echo $bb ?>;
background:<?php echo $wpi2 ?>;color:<?php echo $fpi2 ?>"><?php if($ti2==0){echo '';}else{echo number_format($ti2,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60px;background-color:<?php echo $bb ?>;
background:<?php echo $wpi1 ?>;color:<?php echo $fpi1 ?>"><?php if($ti1==0){echo '';}else{echo number_format($ti1,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60px;background-color:<?php echo $bb ?>;
background:<?php echo $wpj3 ?>;color:<?php echo $fpj3 ?>"><?php if($tj3==0){echo '';}else{echo number_format($tj3,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60px;background-color:<?php echo $bb ?>;
background:<?php echo $wpj2 ?>;color:<?php echo $fpj2 ?>"><?php if($tj2==0){echo '';}else{echo number_format($tj2,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60px;background-color:<?php echo $bb ?>;
background:<?php echo $wpj1 ?>;color:<?php echo $fpj1 ?>"><?php if($tj1==0){echo '';}else{echo number_format($tj1,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60px;background-color:<?php echo $bb ?>;
background:<?php echo $wpk3 ?>;color:<?php echo $fpk3 ?>"><?php if($tk3==0){echo '';}else{echo number_format($tk3,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60px;background-color:<?php echo $bb ?>;
background:<?php echo $wpk2 ?>;color:<?php echo $fpk2 ?>"><?php if($tk2==0){echo '';}else{echo number_format($tk2,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60px;background-color:<?php echo $bb ?>;
background:<?php echo $wpk1 ?>;color:<?php echo $fpk1 ?>"><?php if($tk1==0){echo '';}else{echo number_format($tk1,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60px;background-color:<?php echo $bb ?>;
background:<?php echo $wpl3 ?>;color:<?php echo $fpl3 ?>"><?php if($tl3==0){echo '';}else{echo number_format($tl3,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60px;background-color:<?php echo $bb ?>;
background:<?php echo $wpl2 ?>;color:<?php echo $fpl2 ?>"><?php if($tl2==0){echo '';}else{echo number_format($tl2,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60px;background-color:<?php echo $bb ?>;
background:<?php echo $wpl1 ?>;color:<?php echo $fpl1 ?>"><?php if($tl1==0){echo '';}else{echo number_format($tl1,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60px;background-color:<?php echo $bb ?>;
background:<?php echo $wpm3 ?>;color:<?php echo $fpm3 ?>"><?php if($tm3==0){echo '';}else{echo number_format($tm3,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60px;background-color:<?php echo $bb ?>;
background:<?php echo $wpm2 ?>;color:<?php echo $fpm2 ?>"><?php if($tm2==0){echo '';}else{echo number_format($tm2,2);} ?></td>
<td style="vertical-align:middle;text-align:right;width:60px;background-color:<?php echo $bb ?>;
background:<?php echo $wpm1 ?>;color:<?php echo $fpm1 ?>"><?php if($tm1==0){echo '';}else{echo number_format($tm1,2);} ?></td>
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
var url = "../Excel/excel_tbl_mb_resume?pu=<?php echo $pu?>&pi=<?php echo $pi?>&pl=<?php echo $pl?>&ep=" + f;	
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

    });
</script> 