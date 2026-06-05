<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
$time_sekarang = time();	     
if(isset($_GET['kd'])==''){$kend = 'TOTAL';}else{$kend = $_GET['kd'];}
$pk0 = mysqli_query($conn, "SELECT * FROM db_trs_kel_unit WHERE id='$kend' ");	
if(mysqli_num_rows($pk0)==0){$kend2='TOTAL';}else{ while ($pk = mysqli_fetch_array($pk0)) {$kend2 = $pk['kelompok']; };}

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
$bl = 'b'.$bln2;
$sbl = sdbl($bln1);
?>
  
<main id="main" class="main">
<div class="pagetitle">
<h1>UNIT BREAKDOWN</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Unit</span>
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

                <div class="col-md-3">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Kendaraan</span>
            <select name="kd" id="kd" class="form-control" aria-describedby="inputGroupPrepend2">
            <option value="<?php echo $kend ?>"  selected><?php echo uk($kend2) ?></option>
            <option value="TOTAL" >TOTAL</option>
            <?php 
            $q2 = mysqli_query($conn,"select * from db_trs_kel_unit ");
            while ($data = mysqli_fetch_array($q2)) {	
            if($kend == $data['id']){ $f = 'disabled';}else{$f = '';}
            echo "<option value=".$data['id']." $f>".$data['kelompok']."</option>";  } ?>
            </select>                    
                  </div>
                </div> 
                                                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Tgl Hi</span>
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
<th style="vertical-align:middle;text-align:center" rowspan="2">Traksi</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Item</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Ket</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Pop</th>
<th style="vertical-align:middle;text-align:center" colspan="10">Tanggal</th>
<tr class="text-white" style="border: 1px solid black">
<?php
if($w0<=10){$wa = 1; $wb = 10;}else{$wa = $w0-9; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='';}else{$tm=''; $tm2='';}	
echo '<th style="vertical-align:middle;color:'.$tm.';background:'.$tm2.';text-align:center">Tgl<br><strong>'.$ms.'</strong></th>'; } ?>
</tr>
</thead>
<tbody>
<?php $no=0;//$result = array(); 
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

if($kend=='TOTAL'){
$itm = mysqli_query($conn, "SELECT * FROM db_trs_kel_unit ");}
else{	
$itm = mysqli_query($conn, "SELECT * FROM db_trs_kel_unit where id='$kend' "); }
while ($itm1 = mysqli_fetch_array($itm)){$kdid = $itm1['id']; $nama = $itm1['kelompok']; 
echo '<tr>';	
$vpt1 = mysqli_query($conn, "SELECT sum(target_harian) as target_harian FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and detail='UNIT OPERASI' and ket='$kdid' ");
while ($hpt = mysqli_fetch_array($vpt1)){ $pop = $hpt['target_harian']; }	

if($no==1){$bb = '#96CBCB'; $tebal = '';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = '';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = '';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = '';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = '';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = '';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td> 
<td style="vertical-align:middle;text-align:left;background-color:<?php echo $bb ?>"><?php echo $nama ?></td>

<td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Unit Operasi</td>
<td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo $pop ?></td>
<?php if($w0<=9){$wa = 1; $wb = 10;}else{$wa = $w0-9; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $akt = 'tgl'.$ms;
$Crh = mysqli_query($conn, "SELECT sum($akt) as opr FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and detail='UNIT OPERASI' and ket='$kdid' ");	
while ($cr = mysqli_fetch_array($Crh)){$opr = $cr['opr']; }
echo '<td style="vertical-align:middle;text-align:right;width:60;background-color:'.$bb.'">'.$opr.'</td>'; } ?>

<tr class="<?php echo $tebal ?>" style="border: 1px solid black"><td><td>
<td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Breakdown</td>
<?php  ?> 
<td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">-</td>
<?php if($w0<=9){$wa = 1; $wb = 10;}else{$wa = $w0-9; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $akt = 'tgl'.$ms;
$Crh = mysqli_query($conn, "SELECT sum($akt) as opr FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and detail='UNIT OPERASI' and ket='$kdid' ");	
while ($cr = mysqli_fetch_array($Crh)){$opr = $cr['opr']; }
if($opr==0){$bd= '';}else{$bd=$pop-$opr;}
echo '<td style="vertical-align:middle;text-align:right;width:60;background-color:'.$bb.'">'.$bd.'</td>'; } ?>

<tr class="<?php echo $tebal ?>" style="border: 1px solid black"><td><td>
<td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">%</td>
<td style="vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">-</td> 
<?php if($w0<=9){$wa = 1; $wb = 10;}else{$wa = $w0-9; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $akt = 'tgl'.$ms;
$Crh = mysqli_query($conn, "SELECT sum($akt) as opr FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and detail='UNIT OPERASI' and ket='$kdid' ");	
while ($cr = mysqli_fetch_array($Crh)){$opr = $cr['opr']; }
if($opr==0){$bd= '';}else{$bd=$pop-$opr;}
if($pop==0 or $bd==0){$per='';}else{$per = round(($bd/$pop)*100,2);}
echo '<td style="vertical-align:middle;text-align:right;width:60;color:#F00;background-color:'.$bb.'">'.$per.'</td>'; } ?> 
<?php  } ?>

<?php if($kend=='TOTAL'){ 
echo '<tr class="'.$tebal.'" style="border: 1px solid black"><td><td>
<td style="vertical-align:middle;text-align:center;background-color:#00C; color:#FFF">Unit Operasi</td>';
$vpt1 = mysqli_query($conn, "SELECT sum(target_harian) as target_harian FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and detail='UNIT OPERASI' and ket>'' ");
while ($hpt = mysqli_fetch_array($vpt1)){ $pop = $hpt['target_harian']; }
echo '<td style="vertical-align:middle;text-align:center;background-color:#00C; color:#FFF">'.$pop.'</td>';
if($w0<=9){$wa = 1; $wb = 10;}else{$wa = $w0-9; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $akt = 'tgl'.$ms;
$Crh = mysqli_query($conn, "SELECT sum($akt) as opr FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and detail='UNIT OPERASI' and ket>'' ");	
while ($cr = mysqli_fetch_array($Crh)){$opr = $cr['opr']; }
echo '<td style="vertical-align:middle;text-align:right;width:60;background-color:#00C; color:#FFF">'.$opr.'</td>'; }

echo '<tr class="'.$tebal.'" style="border: 1px solid black"><td><td>
<td style="vertical-align:middle;text-align:center;background-color:#00C; color:#FFF">Breakdown</td>
<td style="vertical-align:middle;text-align:center;background-color:#00C; color:#FFF"></td>';
if($w0<=9){$wa = 1; $wb = 10;}else{$wa = $w0-9; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $akt = 'tgl'.$ms;
$Crh = mysqli_query($conn, "SELECT sum($akt) as opr FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and detail='UNIT OPERASI' and ket>'' ");	
while ($cr = mysqli_fetch_array($Crh)){$opr = $cr['opr']; }
if($opr==0){$bd= '';}else{$bd=$pop-$opr;}
echo '<td style="vertical-align:middle;text-align:right;width:60;background-color:#00C; color:#FFF">'.$bd.'</td>'; }

echo '<tr class="'.$tebal.'" style="border: 1px solid black"><td><td>
<td style="vertical-align:middle;text-align:center;background-color:#00C; color:#FFF">%</td>
<td style="vertical-align:middle;text-align:center;background-color:#00C; color:#FFF"></td>';
if($w0<=9){$wa = 1; $wb = 10;}else{$wa = $w0-9; $wb = $w0;}
for($ms = $wa; $ms<=$wb;$ms++){ $akt = 'tgl'.$ms;
$Crh = mysqli_query($conn, "SELECT sum($akt) as opr FROM db_trs_harian where tahun='$thn1' and periode='$bln1' and ".$tsum." and status='Aktual' and detail='UNIT OPERASI' and ket>'' ");	
while ($cr = mysqli_fetch_array($Crh)){$opr = $cr['opr']; }
if($opr==0){$bd= '';}else{$bd=$pop-$opr;}
if($pop==0 or $bd==0){$per='';}else{$per = round(($bd/$pop)*100,2);}
echo '<td style="vertical-align:middle;text-align:right;width:60;background-color:#00C; color:#FFF">'.$per.'</td>'; }

?>
<?php  } ?>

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
alert('Pilih versi Download');
}else{
var url = "../Excel/excel_tbl_pm_penc?pu=<?php echo $pu?>&pi=<?php echo $pi?>&pl=<?php echo $pl?>";	
window.location.href = url; }	
}); });
</script>