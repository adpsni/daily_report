<?php if(isset($_GET['c'])==1){include 'conn.php'; }else{include 'index.php'; }  include 'fungsi.php'; 
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
$time_sekarang = time();	     
//======================================================
$today = date("d-m-Y");
$tmin = date('01-m-Y', strtotime($today));
$tmax = date('t-m-Y', strtotime($today));
if(isset($_GET['mulai'])==''){$mulai=$today;}else{$mulai=$_GET['mulai'];}
$tahun = date('Y', strtotime($mulai));
$bulan = date('m', strtotime($mulai));
$tanggal = date('d', strtotime($mulai));
$tsdhi = sdhi( date('d', strtotime($mulai)) );
$hari_ini = 'tgl'.$tanggal;

$list_traksi=array();
$tr = mysqli_query($conn, "SELECT * FROM db_attr_traksi ");	
while ($r = mysqli_fetch_array($tr)){ 
  array_push($list_traksi, array('area'=>$r['id_area'],'traksi'=>$r['traksi'],'em'=>$r['em'],'kasie'=>$r['kasie'])); 
}
$group_kode = array();
$gk = mysqli_query($conn, "SELECT * FROM db_trs_kel_unit group by group_kode order by ord ASC ");	
while ($r = mysqli_fetch_array($gk)){ 
  array_push($group_kode, array('group_kode'=>$r['group_kode'],'group_detail'=>$r['group_detail'])); 
}

?>
<script src="../select2/jquery.min.js"></script>
<link rel="stylesheet" href="../select2/select2.min.css">
<script src="../select2/select2.min.js"></script>  
<main id="main" class="main">
<div class="pagetitle">
<?php 
$nf = str_replace("/daily_report/data/","",$_SERVER['PHP_SELF']);
$nf2 = str_replace(".php","",$nf);
$sld = mysqli_query($conn, "SELECT * FROM db_menu where file_link='$nf2' ");
while ($sl = mysqli_fetch_array($sld)){ $hrdku = $sl['head']; }
if(isset($_GET['c'])==1){ 
include 'slide_war_room.php'; 
echo ' 
<h1 style="font-family:Bernard MT Condensed; text-align:center">
<button class="btn btn-info" onclick="plus()"><i class="bi bi-zoom-in"></i> +</button>
'.$hrdku.'
<button class="btn btn-info" onclick="minus()"><i class="bi bi-zoom-out"></i> --</button> </h1>';
}else{
echo '<h1>'.$hrdku.'</h1>'; } ?>
</div>

<div class="row"><div class="col-lg-12">
<form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >
  <div class="col-md-3">
		<div class="input-group">
      <span class="input-group-text">Tanggal</span>
			<input type="text" name="mulai" id="mulai" class="form-select" value="<?php echo $mulai ?>" maxlength="10" style="font-size:14px" readonly />
		</div>                  
  </div>
  <div class="col-2">
    <button type="submit" class="btn btn-primary">Kalkulasi</button>
  </div>  
</form>
</div></div>   

<section class="section"><div class="row">
<div class="col-lg-12">
<button class="btn ">
<div class="card"><div class="card-body">
<div class="table-responsive">        
<table id="<?php if(isset($_GET['c'])==1){ echo 'no';}else{ echo 'example';} ?>" class="table-hover table-bordered" width="100%">
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="5">Group</th>
<th style="vertical-align:middle;text-align:center" rowspan="5">Per</th>
<th style="vertical-align:middle;text-align:center" rowspan="5">Uraian</th>
<th style="vertical-align:middle;text-align:center" rowspan="5">UoM</th>
<th style="vertical-align:middle;text-align:center" rowspan="5">Total</th>
<tr>
<?php foreach($list_traksi as $key=>$v){ ?>
<th style="vertical-align:middle;text-align:center"><?php echo $v['area'] ?></th>
<?php } ?>
<tr>
<?php foreach($list_traksi as $key=>$v){ ?>
<th style="vertical-align:middle;text-align:center"><?php echo $v['traksi'] ?></th>
<?php } ?>
<tr>
<?php foreach($list_traksi as $key=>$v){ ?>
<th style="vertical-align:middle;text-align:center"><?php echo $v['em'] ?></th>
<?php } ?>
<tr>
<?php foreach($list_traksi as $key=>$v){ ?>
<th style="vertical-align:middle;text-align:center"><?php echo $v['kasie'] ?></th>
<?php } ?>
</tr>
</thead>
<tbody>
<?php							
$bb = '';
/* if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';} */
?>
<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
<td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">BREAKDOWN UNIT</td> 
<td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">HI</td>
<td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:left;background-color:bisque">a. Populasi unit</td>
<td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:left;background-color:bisque">Unit</td>
<td class="td"  style="vertical-align:middle;text-align:left;font-weight:bold;background-color:bisque"></td>
<?php foreach($list_traksi as $key=>$v2){
  $dta2 = mysqli_query($conn, "SELECT sum($hari_ini) as hasil FROM db_trs_harian where tahun='$tahun' and periode='$bulan' and traksi='".$v2['traksi']."' and group_kode='".$v['group_kode']."' and id_detail='UNOP' ");
  while ($r2 = mysqli_fetch_array($dta2)) {$hasil_sub = $r2['hasil'];} ?>
  <td class="td"  style="vertical-align:middle;text-align:left;background-color:bisque"><?php echo $hasil_sub ?></td>
  <?php } ?>
<tr>
<?php foreach($group_kode as $key=>$v){
$dtl = mysqli_query($conn, "SELECT * FROM db_trs_kel_unit where group_kode='".$v['group_kode']."' ");	
while ($r = mysqli_fetch_array($dtl)){ $id = $r['id']; $kelompok = $r['kelompok']; ?>
<td><td>
<td class="td"  style="vertical-align:middle;text-align:left;background-color:<?php echo $bb ?>"><?php echo $kelompok ?></td> 
<td class="td"  style="vertical-align:middle;text-align:left;background-color:<?php echo $bb ?>">Unit</td>
<td class="td"  style="vertical-align:middle;text-align:left;background-color:<?php echo $bb ?>"></td>
  <?php foreach($list_traksi as $key=>$v2){
  $dta = mysqli_query($conn, "SELECT sum($hari_ini) as hasil FROM db_trs_harian where tahun='$tahun' and periode='$bulan' and traksi='".$v2['traksi']."' and cluster='$kelompok' and id_detail='UNOP' ");
  while ($r2 = mysqli_fetch_array($dta)) {$hasil = $r2['hasil'];} ?>
  <td class="td"  style="vertical-align:middle;text-align:left;background-color:<?php echo $bb ?>"><?php echo $hasil ?></td>
  <?php } ?>
<tr>  
<?php } ?>
<tr> 
<td><td>
<td class="td"  style="vertical-align:middle;text-align:left;font-weight:bold;background-color:azure"><?php echo $v['group_detail'] ?></td>
<td class="td"  style="vertical-align:middle;text-align:left;font-weight:bold;background-color:azure">Unit</td>
<td class="td"  style="vertical-align:middle;text-align:left;font-weight:bold;background-color:azure"></td>
<?php foreach($list_traksi as $key=>$v2){
  $dta2 = mysqli_query($conn, "SELECT sum($hari_ini) as hasil FROM db_trs_harian where tahun='$tahun' and periode='$bulan' and traksi='".$v2['traksi']."' and group_kode='".$v['group_kode']."' and id_detail='UNOP' ");
  while ($r2 = mysqli_fetch_array($dta2)) {$hasil_sub = $r2['hasil'];} ?>
  <td class="td"  style="vertical-align:middle;text-align:left;background-color:azure"><?php echo $hasil_sub ?></td>
  <?php } ?>
<tr> 
<?php } ?>
</tr>
</tbody>
</table>
</div>
</div></div></div></div></section>


<link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css"/>
<script type="text/javascript" src="DataTables/datatables.min.js"></script> 
<link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
<style type="text/css">div.ui-datepicker{font-size:16px; text-align:center; }</style>  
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
<script type="text/javascript">
$("#pu").select2();
$(document).ready(function(){
    $( "#mulai" ).datepicker({ dateFormat: "dd-mm-yy",changeMonth: true, changeYear: true });
});	
</script>
<script type="text/javascript">
window.onload = function(){

}
$(document).ready(function(){
	$("#lap").change(function(){
    $.ajax({
      url : 'link/table-fms.php',
      type: "get",
      data : 'kode=tgl&pu=' + $('#pu').val() + '&pilih=' + pilih ,
      success: function(data){
        $('#list_laporan').html(data);
      } 
    });
  });		 	
});	
</script>
<script type="text/javascript">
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


    
<script>
$(document).ready(function () {
    var table = $('#example2').DataTable( {
        "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 50,		
		paging: false, bSort: false, fixedColumns: {left: 2 }
    } );	
    });
</script>

    