<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
$time_sekarang = time();	     
if(isset($_GET['tahun'])==''){$thn1 = substr(date("Y-m-d",strtotime("-0 days",$time_sekarang)),0,4);}else{$thn1 = $_GET['tahun'];}

?>
<main id="main" class="main">
<div class="pagetitle">
<h1>SINCRON ID UNIT / MILL / TRAKSI</h1>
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


<div class="col-md-3">
<input name="proses" type="submit" value="Proses Sincron" class="btn btn-primary">
</div>               

</div></div>  

<br>
<div id="progress" class="progress-bar" role="progressbar" style="width:590px;border:1px solid #ccc;"></div>
<div id="isian"></div> 

<script src="../checked/jquery.min.js"></script>

<div style="padding-top: 3px;">
    <div class="table_wrapper">
        <div class="tableFixHead">
<table class="table">
<thead>
<th class="text th" style="text-align:center; background-color:#FF8080;font-size:16px">No</th>
<th class="text th" style="text-align:center; background-color:#FF8080;font-size:16px">Database</th>
</thead>
<?php
$i=0;
	$rsdb = mysqli_query($conn,"SELECT * FROM db_menu_database group by db ");
	while($rdb = mysqli_fetch_array($rsdb)) { $sdb = $rdb['db']; $i++; 
?>
<tr>
<td class="td" style="font-size:16px; text-align:center"><?php echo $i; ?></td>
<td class="td" style="font-size:16px">
<div class="form-check form-switch">
<input class="form-check-input" type="checkbox" id="checkItem<?php echo $i ?>" name="check[]" value="<?php echo $sdb; ?>" onclick="myFunction<?php echo $i ?>()">
<label class="form-check-label" for="checkItem<?php echo $i ?>"><?php echo $sdb; ?></label>
</div>
<input type="hidden" id="lnk<?php echo $i ?>" name="lnk<?php echo $i ?>" value="">
<script>
function myFunction<?php echo $i ?>() {
var checkBox = document.getElementById("checkItem<?php echo $i ?>");
  if (checkBox.checked == true){
	document.getElementById("lnk<?php echo $i ?>").value = "<?php echo $sdb ?>";
  } 
  else{
	 document.getElementById("lnk<?php echo $i ?>").value = "";
  }
}
</script>
</td>
</tr>
<?php } ?>
<input type="hidden" id="no" name="no" value="<?php echo $i ?>">
</table>
</div></div></div>
</form>

<?php
if(isset($_GET['proses'])){
$thn1 = $_GET['tahun'];
$no = $_GET['no'];		
	$rsdb = mysqli_query($conn,"SELECT * FROM db_menu_database group by db ");
	while($rdb = mysqli_fetch_array($rsdb)) { $sdb = $rdb['db']; $emt2 = $rdb['emt'];
		$result = mysqli_query($conn,"SELECT * FROM db_region where rank='MILL' or rank='ESTATE' or rank='DIVISI' or rank='TRAKSI' ");
		$udt=0;
		while($row = mysqli_fetch_array($result)) { $est = $row["nama_region"]; $id_area = $row["ar"]; $id_region = $row["rg"]; $id_lokasi = $row["lokasi"]; $id_inplas = $row["reg"];
		$udt++;
		for($n=1;$n<$no;$n++){	$nama_db = $_GET['lnk'.$n]; 
		if($nama_db == $sdb){
				mysqli_query($conn,"update ".$sdb." set id_area='$id_area',id_region='$id_region',id_lokasi='$id_lokasi' where tahun='$thn1' and left(".$emt2.",4)='$est' "); 
				if($sdb=='db_produksi_aktual_harian' or $sdb=='db_produksi_budget_harian' or $sdb=='db_produksi_budget_bulanan' or $sdb=='db_panen' or $sdb=='db_panen_bln'){
					mysqli_query($conn,"update ".$sdb." set status='$id_inplas' where tahun='$thn1' and estate='$est' "); 	
				}//end if($sdb
$percent = intval($udt/mysqli_num_rows($result) * 100)."%";		
echo '<script language="javascript">
document.getElementById("progress").innerHTML="<div style=\"width: '.$percent.'; height:25px; background-color:#006;\">'.$percent.'</div>";
document.getElementById("isian").innerHTML="Kalkulasi : '.$nama_db.' | '.$id_region.'|'.$id_area.'|'.$est.' ('.$udt.' dari '.mysqli_num_rows($result).') ";
</script>';	
		} // end if($nama_db
		} //end for($n
		}// end while($row	
	} //end while($rdb
echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:100%; height:25px; background-color:#006;\">100%</div>";</script>';
echo '<script language="javascript">alert("Proses [Sincron Unit] selesai...");</script>';
} //end POST
?>


</div></div></div></div></section>


    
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
<script type="text/javascript">
$("#checkAl").click(function () {
$('input:checkbox').not(this).prop('checked', this.checked);
});
//---------------------------------------------------
$(document).ready(function(){
	$("#menu").change(function(){
	var b = $("#tahun").val();
	var t = $("#menu").val();
				window.location = '?menu=' + t + '&tahun=' + b + '&db=';
	});
});
//---------------------------------------------------
$(document).ready(function(){
	$("#db").change(function(){
	var d = $("#db").val();
	var b = $("#tahun").val();
	var t = $("#menu").val();
				window.location = '?menu=' + t + '&tahun=' + b + '&db=' + d;
	});	
});
</script>


