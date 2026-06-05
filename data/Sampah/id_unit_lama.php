<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
$time_sekarang = time();	     
if(isset($_GET['pu'])==''){$pu = 'BGA';}else{$pu = $_GET['pu'];}
if(isset($_GET['pi'])==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if(isset($_GET['pl'])==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $_GET['pl'];}
if($pi==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $pi;}
if($pl==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $pl;}
$w0 = substr($pi,8,2);
$w1 = substr($pl,8,2);
$xb0 = substr($pi,5,2); $xb1 = substr($pl,5,2);
$thn1 = substr($pi,0,4); $thn2 = $thn1-1;//$thn2 = substr($pl,0,4);

?>
<main id="main" class="main">
<div class="pagetitle">
<h1>SINCRON ID UNIT [<?php echo $thn1 ?>]</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<h5 class="card-title"></h5> 

<div class="row"><div class="col-lg-12">
<form class="row g-2" name="sinc" id="sinc" action="id_detail" method="post" enctype="multipart/form-data" data-toggle="validator">              
<div class="col-md-3"><div class="input-group">
<span class="input-group-text" id="inputGroupPrepend2">Database</span>
            <select name="menu" id="menu" class="form-control" aria-describedby="inputGroupPrepend2">
            <option value=""  selected>All Database</option>
<option value="db_curah_hujan" >db_curah_hujan</option>
<option value="db_curah_hujan_bln" >db_curah_hujan_bln</option>
<option value="db_lain2" >db_lain2</option>
<option value="db_mill" >db_mill</option>
<option value="db_mill_bln" >db_mill_bln</option>
<option value="db_mutubuah" >db_mutubuah</option>
<option value="" >db_mutubuah_bln</option>
<option value="" >db_panen</option>
<option value="" >db_panen_bln</option>
<option value="" >db_produksi_aktual_harian</option>
<option value="" >db_produksi_aktual_bulanan</option>
<option value="" >db_produksi_budget_harian</option>
<option value="" >db_produksi_budget_bulanan</option>
<option value="" >db_trs_bln</option>
<option value="" >db_trs_harian</option>
<option value="" >db_trs_tbsint_harian</option>

            </select>
</div> </div>
<div class="col-md-3">
<input name="proses" type="submit" value="Proses Sincron" class="btn btn-primary">
</div>               
</form>
</div></div>  
<br>

<div id="hasil"></div> 

<link rel="stylesheet" href="../xchecked/bootstrap.min.css">
<script src="../checked/jquery.min.js"></script>


<?php
if(isset($_POST['proses'])){
$id_menu =  $_POST['menu'];
$rcd = 0;
$result = mysqli_query($conn,"SELECT * FROM db_menu_detail where id='$id_menu' ");
while($row = mysqli_fetch_array($result)) { $id_detail = $row['id_detail']; $sub_menu = $row['sub_menu'];	
mysqli_query($conn,"update db_mill set id_detail='$id_detail' where tahun='$thn1' and detail='$sub_menu' "); 
echo '<script language="javascript">document.getElementById("hasil").innerHTML="Record : '.$rcd++.' row";</script>';
}	

 } //end POST
?>

<div class="table-responsive">        
<table class="table table-bordered">
<thead>
<tr bgcolor="#FFFF99">
<th style="text-align:center">No</th>
<th style="text-align:center">Ket</th>
<th style="text-align:center">Unit</th>
<th style="text-align:center">Area</th>
<th style="text-align:center">Region</th>
<th style="text-align:center">Lokasi</th>
</tr>
</thead>
<?php
$data_id = 2;
$i=1;
$result = mysqli_query($conn,"SELECT * FROM db_region where rank='MILL' or rank='ESTATE' or rank='TRAKSI' ");
while($row = mysqli_fetch_array($result)) { ?>
<tr>
<td align="center"><?php echo $i; ?></td>
<td align="center"><?php echo $row["rank"] ?></td>
<td align="center"><?php echo $row["nama_region"] ?></td>
<td align="center"><?php echo uk($row["ar"]); ?></td>
<td align="center"><?php echo $row["rg"]; ?></td>
<td align="center"><?php echo $row["lokasi"]; ?></td>
</tr>
<?php
$i++;
}
?>
</table>
</div>

</div></div></div></div></section>

<style>
.table-responsive>.fixed-column {
    position: absolute;
    display: inline-block;
    width: auto;
    border-right: 1px solid #ddd;
    background:#FFF;
}
@media(min-width:768px) {
    .table-responsive>.fixed-column {
        display: none;
    }
}
</style>
<script>
var $table = $('.table');
var $fixedColumn = $table.clone().insertBefore($table).addClass('fixed-column');

$fixedColumn.find('th:not(:first-child),td:not(:first-child)').remove();

$fixedColumn.find('tr').each(function (i, elem) {
    $(this).height($table.find('tr:eq(' + i + ')').height());
});
</script>

