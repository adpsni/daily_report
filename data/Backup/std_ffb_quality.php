<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
$time_sekarang = time();	     

if(isset($_POST['kode'])){
$kode = $_POST['kode'];	
$item = $_POST['item'];	
$detail = $_POST['detail'];	
$frm = $_POST['frm'];	
$tom = $_POST['tom'];	
mysqli_query($conn,"update db_mutubuah_std set sub1='$frm', sub2='$tom', update_by='$fullname' where id2='$kode' "); 
}else{
$kode = '';	
$item = '';	
$detail = '';	
$frm = '';	
$tom = '';	}
if($fullname == 'fahrul.fauzi' or $fullname == 'tri.widyanto'){
	$dis = '';;}else{$dis='disabled';} 
?>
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
<main id="main" class="main">
<div class="pagetitle">
<h1>LEGENDA FFB QUALITY</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<br>

<div class="row"><div class="col-lg-12">
<form class="row g-2" id="form-data" enctype="multipart/form-data" action="<?php echo $_SERVER['REQUEST_URI'] ?>" method="post" >
<div class="col-md-2"><div class="input-group">
<span class="input-group-text" id="inputitem">Item</span>
<input type="text" id="item" name="item" value="<?php echo $item ?>" class="form-control" aria-describedby="inputitem" required readonly/>
<input type="hidden" id="kode" name="kode" class="form-control"/>
</div> </div> 
<div class="col-md-2"><div class="input-group">
<span class="input-group-text" id="inputdetail">Uraian</span>
<input type="text" id="detail" name="detail" value="<?php echo $detail ?>" class="form-control" aria-describedby="inputdetail" required readonly/>
</div> </div>              
<div class="col-md-2"><div class="input-group">
<span class="input-group-text" id="inputfrm">From</span>
<input type="text" id="frm" name="frm"  value="<?php echo $frm ?>" class="form-control" aria-describedby="inputfrm" required <?php echo $dis ?> />
</div> </div>

<div class="col-md-2"><div class="input-group">
<span class="input-group-text" id="inputtom">To >=</span>
<input type="text" id="tom" name="tom" value="<?php echo $tom ?>" class="form-control" aria-describedby="inputtom" required <?php echo $dis ?> />
</div> </div>

<div class="col-md-3">
<input name="proses" type="submit" value="Update" class="btn btn-primary" <?php echo $dis ?> >
</div>               
</form>
</div></div>  

<br>

<link rel="stylesheet" href="../xchecked/bootstrap.min.css">
<script src="../checked/jquery.min.js"></script>
		<style type="text/css" title="currentStyle">
			@import "../media/media_datatable/css/demo_page.css";
			@import "../media/media_datatable/css/demo_table.css";		
		</style>                                      
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.js"></script>
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.dataTables.js"></script>

<div style="padding-top: 3px;">
<div class="table_wrapper">
<div class="tableFixHead">
<table class="table">
<thead>
<th class="text th" style="position: sticky;text-align:center; background-color:#FF8080;">No</th>
<th class="text th" style="text-align:center; background-color:#FF8080;">Item</th>
<th class="text th" style="text-align:center; background-color:#FF8080;">Uraian</th>
<th class="text th" style="text-align:center; background-color:#FF8080;">Form</th>
<th class="text th" style="text-align:center; background-color:#FF8080;">To</th>
<th class="text th" style="text-align:center; background-color:#FF8080;">Edit</th>
</thead>
<tr>
<?php
$i=1;
$result = mysqli_query($conn,"SELECT * FROM db_mutubuah_std ");
while($row = mysqli_fetch_array($result)) { $wn = $row['detail']; $id2 = $row['id2'];
    if($wn=='Poor' 		   ){$fn = '#FFF'; $wb = '#F00';}//merah
elseif($wn=='Satisfactory' ){$fn = '#000'; $wb = '#FC0';}//kuning tua
elseif($wn=='Fair'         ){$fn = '#000'; $wb = '#FF0';}//kuning
elseif($wn=='Good'         ){$fn = '#000'; $wb = '#0F0';}//hijau
elseif($wn=='Excellent'    ){$fn = '#FFF'; $wb = '#00F';}//biru
elseif($wn=='Standar'    ){$fn = '#000'; $wb = '#F4F4F4';}
else{$fn = '#000'; $wb = '';}
?>
<td class="td" style="text-align:center; background-color:<?php if($wn=='Standar'){echo '#F4F4F4';} ?>">
<?php echo $i ?>
<input type="hidden" id="idkode<?php echo $i ?>" value="<?php echo $id2; ?>"/>
<input type="hidden" id="iditem<?php echo $i ?>" value="<?php echo $row['item']; ?>"/>
<input type="hidden" id="iddetail<?php echo $i ?>" value="<?php echo $row['detail']; ?>"/>
<input type="hidden" id="idfr<?php echo $i ?>" value="<?php echo $row['sub1']; ?>"/>
<input type="hidden" id="idto<?php echo $i ?>" value="<?php echo $row['sub2']; ?>"/>
</td>
<td class="td" align="left" style="background-color:<?php if($wn=='Standar'){echo '#F4F4F4';} ?>"><?php echo $row["item"] ?></td>
<td class="td" align="left" style="background:<?php echo $wb ?>;color:<?php echo $fn ?>"><?php echo $row["detail"] ?></td>
<td class="td" align="center" style="background-color:<?php if($wn=='Standar'){echo '#F4F4F4';} ?>"><?php echo $row["sub1"] ?></td>
<td class="td" align="center" style="background-color:<?php if($wn=='Standar'){echo '#F4F4F4';} ?>"><?php echo $row["sub2"] ?></td>
<td class="td" align="left" style="background-color:<?php if($wn=='Standar'){echo '#F4F4F4';} ?>">
<div style="height:auto;text-align:center">
<a data-id="row-<?php echo $i ?>" href="javascript:editRow(<?php echo $i ?>);" class="bi bi-pencil-square" title="Edit Legend"></a>
</div>
</td>
</tr>
<?php $i++;
} ?>
</tr>
</table>
</div></div></div>
</div></div></div></div></section>


<script type="text/javascript">
//window.onload = function(){document.getElementById('item').disabled=true; document.getElementById('detail').disabled=true;}
function editRow(id) {
if ( 'undefined' != typeof id ) {
//var d = $(this).attr('id2'); 
document.getElementById("kode").value = document.getElementById('idkode' + id).value;
document.getElementById("item").value = document.getElementById('iditem' + id).value; 
document.getElementById("detail").value = document.getElementById('iddetail' + id).value; 
document.getElementById("frm").value = document.getElementById('idfr' + id).value; 
document.getElementById("tom").value = document.getElementById('idto' + id).value; 
document.getElementById("frm").focus();
//alert('ok');
}}
</script>

<script>
$(document).ready(function () {
        var table = $('.content-table').DataTable({
            scrollY: '70vh',
            scrollCollapse: true,
            scrollX: true,
			"bSort": false,

            columnDefs: [ { targets: [0,1], width: '100px' }, ],
            initComplete: function () {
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
            var column = table.column($(this).attr('data-column'));
            column.visible(!column.visible());
        });

    });
</script> 
