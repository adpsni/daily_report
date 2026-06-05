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
 ?>
  
<main id="main" class="main">
<div class="pagetitle">
<h1>PREVENTIVE MAINTENANCE</h1>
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
                                       
<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<br>

<div class="table-responsive"> 
<table id="example" class="content-table compact table-bordered" width="100%"> 
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th style="vertical-align:middle;text-align:center; width:35px" rowspan="3">Region</th>
<th style="vertical-align:middle;text-align:center; width:35px" rowspan="3">Area</th>
<th style="vertical-align:middle;text-align:center; width:35px" rowspan="3">Traksi</th>
<th style="vertical-align:middle;text-align:center; width:35px" rowspan="3">Uraian</th>
<th style="vertical-align:middle;text-align:center; width:35px" colspan="15"><?php echo bulan_angka($bln1).' '.$thn1 ?></th>
<th style="vertical-align:middle;text-align:center; width:35px" rowspan="3">sdHi</th>
<tr class="text-white" style="border: 1px solid black">
<?php
if($w0<=15){$wa = 1; $wb = 15;}else{$wa = $w0-14; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='';}else{$tm=''; $tm2='';}	
echo '<th style="vertical-align:middle;color:'.$tm.';background:'.$tm2.';text-align:center">Tgl<br><strong>'.$ms.'</strong></th>'; } ?>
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
if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($region,0,3)=='BGA'){ $esum = "id_area>'' "; $msum = "id_area>'' "; $tsum = "id_area>'' ";}
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $esum = "id_lokasi='".$region."'"; $msum = "id_lokasi='".$region."'";  $tsum = "id_lokasi='".$region."'";}
elseif(substr($region,0,3)=='REG'){ $esum = "id_region='".$region."'"; $msum = "id_region='".$region."'"; $tsum = "id_region='".$region."'";}
elseif(substr($region,0,3)=='ARE'){ $esum = "id_area='".$region."'"; $msum = "id_area='".$region."'"; $tsum = "id_area='".$region."'";}
else{$esum = $est."='".$region."'"; $msum = "mill='".$region."'"; $tsum = "traksi='".$region."'";}

$dtl = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$region' ");
while ($dtl1 = mysqli_fetch_array($dtl)){$reg = $dtl1['reg']; $area = $dtl1['ar']; $nama = $dtl1['nama_penjabat']; }
if($reg==0){$reg=$region;}else{$reg=$reg;}
if($region=='BGA' or $region=='KALBAR' or $region=='KALTENG' or $region=='RIAU' or substr($region,0,3)=='REG'){
$traksi = '';}else{$traksi = $region;}	
if(strlen($area)==2){$area = '';}else{$area = $area;}


echo '
<td style="vertical-align:middle;text-align:center" rowspan="3">'.$reg.'</td>
<td style="vertical-align:middle;text-align:center" rowspan="3">'.str_replace("AREA ","",uk($area)).'</td>
<td style="vertical-align:middle;text-align:center" rowspan="3">'.$traksi.'</td>'; 

echo '<td style="vertical-align:middle;text-align:left">TARGET</td>';
if($w0<=15){$wa = 1; $wb = 15;}else{$wa = $w0-14; $wb = $w0;}
for($ms = $wa; $ms<=$wb; $ms++){ $harian = 'tgl'.$ms;
$fr2 = mysqli_query($conn, "SELECT sum(target_harian) as th2, sum($tsdhi) as tsdhi2 FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and detail='PM' and status='AKTUAL' ");	
if(mysqli_num_rows($fr2)==0){$ml2=0; $sdb=0;}else{
while ($fra2 = mysqli_fetch_array($fr2)){ $ml2 = $fra2['th2'];  $sdb = $fra2['tsdhi2'];} }
if($ml2==0){$ml2 = '';}else{$ml2 = ribu($ml2,0);}
echo '
	  <td style="vertical-align:middle;text-align:right">'.$ml2.'</td>'; }
	  if($sdb==0){$sdb = '';}else{$sdb = ribu($sdb,0);}
echo '<td style="vertical-align:middle;text-align:right">'.$sdb.'</td> 
 	  </tr style="border: 1px solid black">';

//AKTUAL 
if ($no>0) { echo '<tr>
			
<td style="vertical-align:middle;text-align:left">AKTUAL</td>';
if($w0<=15){$wa3 = 1; $wb3 = 15;}else{$wa3 = $w0-14; $wb3 = $w0;}
for($ms3 = $wa3; $ms3<=$wb3; $ms3++){ $harian3 = 'tgl'.$ms3;
$fr3 = mysqli_query($conn, "SELECT sum($harian3) as harian3, sum($tsdhi) as tsdhi3 FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and detail='PM' and status='AKTUAL' ");	
if(mysqli_num_rows($fr3)==0){$ml3=0; $sda=0;}else{
while ($fra3 = mysqli_fetch_array($fr3)){ $ml3 = $fra3['harian3']; $sda = $fra3['tsdhi3']; } }
if($ml3==0){$ml3 = '';}else{$ml3 = ribu($ml3,0);}

echo '
	  <td style="vertical-align:middle;text-align:right">'.$ml3.'</td>'; }
	  if($sda==0){$sda = '';}else{$sda = ribu($sda,0);}
echo '<td style="vertical-align:middle;text-align:right">'.$sda.'</td> 
 	  </tr>'; 
//PENCAPAIAN %
echo '<tr style="border: 1px solid black">
			
<td style="vertical-align:middle;text-align:left">VAR %</td>';
if($w0<=15){$wa3 = 1; $wb3 = 15;}else{$wa3 = $w0-14; $wb3 = $w0;}
for($ms3 = $wa3; $ms3<=$wb3; $ms3++){ $harian4 = 'tgl'.$ms3;
$fr4 = mysqli_query($conn, "SELECT sum(target_harian) as tharian, sum($tsdhi) as tsdhi4 FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and detail='PM' and status='AKTUAL' ");	
if(mysqli_num_rows($fr4)==0){$ml4=0; $sd4 =0;}else{
while ($fra4 = mysqli_fetch_array($fr4)){ $ml4 = $fra4['tharian']; $sd4 = $fra4['tsdhi4']; } }
$fr5 = mysqli_query($conn, "SELECT sum($harian4) as harian4, sum($tsdhi) as tsdhi5 FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and detail='PM' and status='AKTUAL' ");	
if(mysqli_num_rows($fr5)==0){$ml5=0; $sd5 =0;}else{
while ($fra5 = mysqli_fetch_array($fr5)){ $ml5 = $fra5['harian4']; $sd5 = $fra5['tsdhi5'];} }

if($ml5==0 or $ml4==0){$var_prod ='';}else{$var_prod = ($ml5/$ml4)*100;}

if($var_prod>0 and $var_prod<=90){$fp1 = '#FFF'; $wp1 = '#F00';}
elseif($var_prod>90 and $var_prod<=100){$fp1 = '#000'; $wp1 = '#FF0';}	
elseif($var_prod>100){$fp1 = '#000'; $wp1 = '#0F0';}else{$fp1 = '#000'; $wp1 = '';}

if($var_prod==0){$var_prod = '';}else{$var_prod = round($var_prod,2);}
echo '
	  <td style="vertical-align:middle;text-align:right;background:'.$wp1.';color:'.$fp1.'">'.$var_prod.'</td>'; }
	  if($sd5==0 or $sd4==0){$var_sd = '';}else{$var_sd = round(($sd5/$sd4)*100,2);}
	  if($var_sd>0 and $var_sd<=90){$fp2 = '#FFF'; $wp2 = '#F00';}
	  elseif($var_sd>90 and $var_sd<=100){$fp2 = '#000'; $wp2 = '#FF0';}	
	  elseif($var_sd>100){$fp2 = '#000'; $wp2 = '#0F0';}else{$fp2 = '#000'; $wp2 = '';}
echo '<td style="vertical-align:middle;text-align:right;background:'.$wp2.';color:'.$fp2.'">'.$var_sd.'</td> 
 	  </tr>'; }

 } 	
 
 ?>
 </tr>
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
alert('Pilih versi Download');
}else{
var url = "../Excel/excel_tbl_pm_penc?pu=<?php echo $pu?>&pi=<?php echo $pi?>&pl=<?php echo $pl?>";	
window.location.href = url; }	
}); });
</script>