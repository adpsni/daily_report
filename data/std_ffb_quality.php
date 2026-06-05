<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
$time_sekarang = time();	     
$tahun = '2023';//UNTUK TAHUN 2023
if(isset($_POST['kode'])){
$kode = $_POST['kode'];	
$item = $_POST['item'];	
$detail = $_POST['detail'];	
$frm = $_POST['frm'];	
$tom = $_POST['tom'];	
mysqli_query($conn,"update db_mutubuah_std set sub1='$frm', sub2='$tom', update_by='$fullname' where tahun='$tahun' and id2='$kode' "); 
}else{
$kode = '';	
$item = '';	
$detail = '';	
$frm = '';	
$tom = '';	}
if($fullname == 'fahrul.fauzi' or $fullname == 'tri.widyanto'){
	$dis = '';}else{$dis='disabled';} 
?>
<link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css"/>
<script type="text/javascript" src="DataTables/datatables.min.js"></script>
<script type="text/javascript" src="DataTables/jquery.dataTables.js"></script>  
                                           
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

<main id="main" class="main">
<div class="pagetitle">
<h1>LEGENDA FFB QUALITY</h1></div><!-- End Page Title -->

<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">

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

<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<div class="table-responsive">  
<table id="example" class="table table-hover table-bordered" width="100%">                                                                 
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center">No</th>
<th class="text-white bg-primary" style="text-align:center;">Item</th>
<th class="text-white bg-primary" style="text-align:center;">Uraian</th>
<th class="text-white bg-primary" style="text-align:center;">Form</th>
<th class="text-white bg-primary" style="text-align:center;">To</th>
<th class="text-white bg-primary" style="text-align:center;">Edit</th>
</tr>
</thead>
<tbody>
<?php
$i=1;
$result = mysqli_query($conn,"SELECT * FROM db_mutubuah_std where tahun='$tahun' ");
while($row = mysqli_fetch_array($result)) { $wn = $row['detail']; $id2 = $row['id2'];
    if($wn=='Poor' 		   ){$fn = '#FFF'; $wb = '#F00';}//merah
elseif($wn=='Satisfactory' ){$fn = '#000'; $wb = '#FC0';}//kuning tua
elseif($wn=='Fair'         ){$fn = '#000'; $wb = '#FF0';}//kuning
elseif($wn=='Good'         ){$fn = '#000'; $wb = '#0F0';}//hijau
elseif($wn=='Excellent'    ){$fn = '#FFF'; $wb = '#00F';}//biru
elseif($wn=='Standar'    ){$fn = '#000'; $wb = '#F4F4F4';}
else{$fn = '#000'; $wb = '';}
?>
<tr style="border: 1px solid black">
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
<a data-id="row-<?php echo $i ?>" href="javascript:editRow(<?php echo $i ?>);" class="bi bi-pencil-square" title="Edit Legend"> Edit</a>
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
$(document).ready(function () { //position:"fixed",top:0
    var table = $('#example').DataTable( {
         "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 50,
		//responsive: true,
		//paging: false,	   		
		bSort: false,
		fixedColumns: true,
		fixedColumns: {left: 3 },		
        fixedHeader: {
            header: true,
            footer: true
        }
    } );	
});
</script>

