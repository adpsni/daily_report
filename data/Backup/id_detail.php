<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
$time_sekarang = time();	     
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
if(isset($_GET['tahun'])==''){$thn1 = substr(date("Y-m-d",strtotime("-0 days",$time_sekarang)),0,4);}else{$thn1 = $_GET['tahun'];}

if(isset($_GET['menu'])){
	$id_menu =  $_GET['menu'];
			$result = mysqli_query($conn,"SELECT * FROM db_menu_detail where id='$id_menu' group by id_group ");
			while($row = mysqli_fetch_array($result)) {	$nama_menu = $row['id_group']; }	
	}else{
		$id_menu='';
		$nama_menu='';
		}
if(isset($_GET['db'])){$dbase =  $_GET['db'];}else{$dbase='all';}
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>SINCRON ID KETERANGAN</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >
<div class="col-md-2"><div class="input-group">
<span class="input-group-text" id="inputGroupPrepend2">Tahun</span>
            <select name="tahun" id="tahun" class="form-control" aria-describedby="inputGroupPrepend2">
            <option value="<?php echo $thn1 ?>"  selected><?php echo $thn1 ?></option>
            <option value="<?php echo $thn1-1 ?>" ><?php echo $thn1-1 ?></option>
            <option value="<?php echo $thn1+1 ?>" ><?php echo $thn1+1 ?></option>
            <option value="<?php echo $thn1+2 ?>" ><?php echo $thn1+2 ?></option>
            </select>
</div> </div>              
<div class="col-md-3"><div class="input-group">
<span class="input-group-text" id="inputmenu">Sub</span>
            <select name="menu" id="menu" class="form-control" aria-describedby="inputmenu" disabled>
            <option value="<?php echo $id_menu ?>" selected><?php echo $nama_menu ?></option>
            <?php
			$result = mysqli_query($conn,"SELECT * FROM db_menu_detail group by id_group ");
			while($row = mysqli_fetch_array($result)) {	
			if($row['id']<>$id_menu){	?>	            
            <option value="<?php echo $row['id'] ?>" ><?php echo $row['id_group'] ?></option>
            <?php } }  ?>
            </select>
</div> </div>

<div class="col-md-3"><div class="input-group">
<span class="input-group-text" id="inputdb">Database</span>
            <select name="db" id="db" class="form-control" aria-describedby="inputdb" required>
            <option value="full" selected>full</option>
            <option value="<?php echo $dbase; ?>" disabled><?php if($dbase==''){echo 'All Database';}else{echo $dbase;} ?></option>
            <?php if(isset($_GET['menu'])){
			$result = mysqli_query($conn,"SELECT * FROM db_menu_database where id='$id_menu' group by db ");
			while($row = mysqli_fetch_array($result)) {	
			if($row['db']<>$dbase){	
			?>	
            
            <option value="<?php echo $row['db'] ?>" <?php //if($row['db']==$dbase){echo 'disabled';}else{echo '';} ?> disabled><?php echo $row['db'] ?></option>
			<?php } } } ?>
            
            </select>
</div> </div>

<div class="col-md-3">
<input name="proses" type="submit" value="Proses Sincron" class="btn btn-primary">
</div>               
</form>
</div></div>  

<br>

<link rel="stylesheet" href="../xchecked/bootstrap.min.css">
<script src="../checked/jquery.min.js"></script>


<?php
if(isset($_GET['proses'])){
$thn1 = $_GET['tahun'];	
$id_menu2 =  $_GET['menu'];
$db =  $_GET['db'];
if($db=='full'){
			$rsdb = mysqli_query($conn,"SELECT * FROM db_menu_database group by db ");
			while($rdb = mysqli_fetch_array($rsdb)) { $sdb = $rdb['db']; $id_menu2 = $rdb['id'];
				$result = mysqli_query($conn,"SELECT * FROM db_menu_detail where id='$id_menu2' ");
				while($row = mysqli_fetch_array($result)) { $id_detail = $row['id_detail']; $sub_menu = $row['sub_menu'];	
					mysqli_query($conn,"update ".$sdb." set id_detail='$id_detail' where tahun='$thn1' and detail='$sub_menu' "); 
				}	
			}	
}elseif($db=='all'){		
	$rsdb = mysqli_query($conn,"SELECT * FROM db_menu_database where id='$id_menu2' group by db ");
	while($rdb = mysqli_fetch_array($rsdb)) { $sdb = $rdb['db'];		
		$result = mysqli_query($conn,"SELECT * FROM db_menu_detail where id='$id_menu2' ");
		while($row = mysqli_fetch_array($result)) { $id_detail = $row['id_detail']; $sub_menu = $row['sub_menu'];	
		mysqli_query($conn,"update ".$sdb." set id_detail='$id_detail' where tahun='$thn1' and detail='$sub_menu' "); 
		}	
	}
}else{
	$result = mysqli_query($conn,"SELECT * FROM db_menu_detail where id='$id_menu2' ");
	while($row = mysqli_fetch_array($result)) { $id_detail = $row['id_detail']; $sub_menu = $row['sub_menu'];	
	mysqli_query($conn,"update ".$db." set id_detail='$id_detail' where tahun='$thn1' and detail='$sub_menu' "); 
	}
}
} //end POST
?>
<div class="table-responsive">        
<table class="table table-bordered">
<thead>
<tr bgcolor="#FFFF99">
<th style="text-align:center">No</th>
<th style="text-align:center">Id Detail</th>
<th style="text-align:center">Sub Menu</th>
</tr>
</thead>
<tr>
<?php
if(isset($_GET['menu'])){
$data_id = $_GET["menu"];
$i=1;
$result = mysqli_query($conn,"SELECT * FROM db_menu_detail where id='$data_id' ");
while($row = mysqli_fetch_array($result)) { ?>
<tr>
<td align="center"><?php echo $i ?></td>
<td align="center"><?php echo $row["id_detail"] ?></td>
<td align="left"><?php echo strtoupper($row["sub_menu"]) ?></td>
</tr>
<?php $i++;
}
} ?>
</tr>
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
<script type="text/javascript">
$(document).ready(function(){
	$("#tahun, #menu, #db").change(function(){
	var d = $("#db").val();
	var b = $("#tahun").val();
	var t = $("#menu").val();
				window.location = '?menu=' + t + '&tahun=' + b + '&db=' + d;
	});
});
</script>


<script>
var $table = $('.table');
var $fixedColumn = $table.clone().insertBefore($table).addClass('fixed-column');

$fixedColumn.find('th:not(:first-child),td:not(:first-child)').remove();

$fixedColumn.find('tr').each(function (i, elem) {
    $(this).height($table.find('tr:eq(' + i + ')').height());
});
</script>

