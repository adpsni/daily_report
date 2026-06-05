<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
$time_sekarang = time();	     
if(isset($_GET['tgl'])==''){$tgl = date("Y-m-d",strtotime("-0 days",$time_sekarang));}else{$tgl = $_GET['tgl'];}
$w0 = substr($pi,8,2);
$xb0 = substr($pi,5,2); 
$thn1 = substr($pi,0,4);
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}

$mx2 = mysqli_query($conn, "SELECT * FROM db_region WHERE rank='AREA' ");
$mx = mysqli_num_rows($mx2);
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>STATUS UPDATE DAILY</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >           
<div class="col-md-3"><div class="input-group">
<span class="input-group-text" id="inputtgl">Tanggal</span>
<input type="date" name="pi" id="pi" value="<?php echo $pi ?>" class="form-control" aria-describedby="inputtgl" >
</div> </div>

<div class="col-md-3">
<input name="proses" type="submit" value="Ganti Tanggal" class="btn btn-primary">
</div>               
</form>
</div></div>  

<br>

<link rel="stylesheet" href="../Xchecked/bootstrap.min.css">
<script src="../checked/jquery.min.js"></script>


<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<h5 class="card-title"></h5> 

<div class="table-responsive">        
<table class="table table-bordered">
<thead>
<tr bgcolor="#FFFF99">
<th style="vertical-align:middle;text-align:center" rowspan="2">No</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Item</th>
<th style="vertical-align:middle;text-align:center" colspan="<?php echo $mx ?>">Status Update (Area)</th>
<tr bgcolor="#FFFF99">
<?php //for($ms = 1; $ms<=$mx;$ms++){ 
while($row = mysqli_fetch_array($mx2)) { $area = $row['nama_region']; 	
echo '<th style="vertical-align:middle;text-align:center">'.str_replace("Area ","",uk($area)).'</th>'; } ?>
</tr>
</thead>
<tr>
<?php 
	$rsdb = mysqli_query($conn,"SELECT * FROM db_menu_detail group by id ");
	while($rdb = mysqli_fetch_array($rsdb)) { $id = $rdb['id']; $id_group = $rdb['id_group'];
echo '<tr>';
echo '<td style="vertical-align:middle;text-align:center">'.$id.'</td>'; 
echo '<td style="vertical-align:middle;text-align:left">'.$id_group.'</td>'; 

$mx2 = mysqli_query($conn, "SELECT * FROM db_region WHERE rank='AREA' ");
while($row = mysqli_fetch_array($mx2)) { $area = str_replace("Area","AREA",$row['nama_region']); 
if($id==4){
	$result = mysqli_query($conn,"SELECT max($ptg1) as ptg1 FROM db_monitoring_upload where tahun='$thn1' and periode='$bln1' and id_menu='$id' and estate='$area' ");
}else{
	$result = mysqli_query($conn,"SELECT max($ptg1) as ptg1 FROM db_monitoring_upload where tahun='$thn1' and periode='$bln1' and id_menu='$id' ");
}
		//if(mysqli_num_rows($result)==0){$data='';}else{
			while($row2 = mysqli_fetch_array($result)) {$data = $row2['ptg1']; }
			// }
		if(substr($data,11,8) == '00:00:00'){$ada = '';}else{
			//$ada='√';
			$ada = substr($data,11,8);
			} //substr($data,11,8)
echo '<td style="font-size:14px;vertical-align:middle;text-align:center;width:40">'.$ada.'</td>';
} 
echo '</tr>';

} ?>
	

</tr>
</table>
</div></div></div>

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

