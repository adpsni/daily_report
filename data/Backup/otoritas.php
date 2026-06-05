<?php include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
//if(isset($_POST['unit'])){$fullnama = $_GET["user"]; }else{ $hsl = '';}
	
if(isset($_GET['save'])){
	$fullnama = $_GET['user'];
	$no = $_GET['no'];

if($_GET['user'] == '' ){
	echo "<script>alert('tidak ada user yang diupdate ....'); window.history.go(-1);</script>";
	die(); }
		
		for($i=1;$i<$no;$i++){	
			$id1 = $_GET['id1'.$i];
			$id2 = $_GET['id2'.$i];
			$lnk2 = $_GET['lnk'.$i];
			if($id1>0){	
			$ada = mysqli_query($conn,"select * from db_otoritas where id1='$id1' and id2='$id2' and fullname='$fullnama' ");
            if(mysqli_num_rows($ada)==0){
				mysqli_query($conn, "INSERT INTO db_otoritas (id1, id2, file_link, fullname) VALUES ('$id1', '$id2', '$lnk2', '$fullnama' );");
			}
			$message = "Data updated successfully !";
			}
		}
 }

if(isset($_GET['user'])==''){$user_otoritas =  ''; $dis = 'disabled';}else{$user_otoritas = $_GET['user']; $dis = '';}
?>

<link rel="stylesheet" href="../xchecked/bootstrap.min.css">
<script src="../checked/jquery.min.js"></script>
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
<h1>OTORITAS USER <?php echo $user_otoritas ?></h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="col-lg-12">
<div class="card"><div class="card-body">
<br>
    


              <!-- Browser Default Validation -->
              <form id="form-data" enctype="multipart/form-data" method="get" >


<div class="col-4">
<div class="input-group">
<span class="input-group-text" id="inputGroupPrepend2">User  </span>
<select name="user" id="user" class="form-control"  style="width:15%"required>
<option value="<?php echo $user_otoritas ?>"   <?php echo $dis ?> selected><?php echo $user_otoritas ?></option>
            <?php //<div style='overflow-x:scroll;overflow-y:scroll;width:100%;height:50%'>    
            $q2 = mysqli_query($conn,"select * from db_user ");
            while ($data = mysqli_fetch_array($q2)) {	
            echo "<option value=".$data['fullname']." $f>".uk($data['fullname'])."</option>"; } ?>
</select> 

<span style="margin-left:20px"><button type="submit" class="btn btn-primary" name="save">Update Otoritas</button></span>

</div>
<div>
</div></div>

<br>

<div style="padding-top: 3px;">
    <div class="table_wrapper">
        <div class="tableFixHead">
<table class="table">
<thead>
<th class="text th" style="text-align:center; background-color:#FF8080;font-size:16px">Group</th>
<th class="text th" style="text-align:center; background-color:#FF8080;font-size:16px">No</th>
<th class="text th" style="text-align:center; background-color:#FF8080;font-size:16px">Akses</th>
<th class="text th" style="text-align:center; background-color:#FF8080;font-size:16px">Tabel Link</th>
<th class="text th" style="text-align:center; background-color:#FF8080;font-size:16px">Status</th>
</thead>
<?php
$i=1;
$result = mysqli_query($conn,"SELECT * FROM db_menu");
while($row = mysqli_fetch_array($result)) { 
            $abl = mysqli_query($conn,"select * from db_otoritas where id1='".$row["id1"]."' and id2='".$row["id2"]."' and fullname='".$user_otoritas."' ");
			if(isset($_GET['user'])==0){$slc = '';
			$group4 = '';
			$ida = '';
			$idb = '';
			$lnk = '';
			}else{
			$group4 = $row["group4"];
			$ida = $row["id1"];
			$idb = $row["id2"];
			$lnk = $row["file_link"];				
            if(mysqli_num_rows($abl)>0){$slc = 'checked';}else{$slc='';} }
?>
<tr>
<td class="td" style="font-size:16px"><?php echo $row["group1"]; ?></td>
<td class="td" align="center" style="font-size:16px"><?php echo $row["id1"].'.'.$row["id2"]; ?></td>
<td>
<div class="form-check form-switch">
<input class="form-check-input" type="checkbox" id="checkItem<?php echo $i ?>" name="check[]" value="<?php echo $group4; ?>" <?php echo $slc ?> onclick="myFunction<?php echo $i ?>()">
<label class="form-check-label" for="checkItem<?php echo $i ?>"> <?php echo $row["group4"]; ?></label>
</div>
<input type="hidden" id="id1<?php echo $i ?>" name="id1<?php echo $i ?>" value="<?php if($slc==''){echo '';}else{echo $ida;} ?>">
<input type="hidden" id="id2<?php echo $i ?>" name="id2<?php echo $i ?>" value="<?php if($slc==''){echo '';}else{echo $idb;} ?>">
<input type="hidden" id="lnk<?php echo $i ?>" name="lnk<?php echo $i ?>" value="<?php if($slc==''){echo '';}else{echo $lnk;} ?>">

<script>
function myFunction<?php echo $i ?>() {
var checkBox = document.getElementById("checkItem<?php echo $i ?>");
  //var kode = document.getElementById("kode<?php //echo $i ?>");
  if (checkBox.checked == true){
    document.getElementById("id1<?php echo $i ?>").value = <?php echo $row["id1"] ?>;
	document.getElementById("id2<?php echo $i ?>").value = <?php echo $row["id2"] ?>;
	document.getElementById("lnk<?php echo $i ?>").value = <?php echo $row["file_link"] ?>;
  } else {
     document.getElementById("id1<?php echo $i ?>").value = "";
	 document.getElementById("id2<?php echo $i ?>").value = "";
	 document.getElementById("lnk<?php echo $i ?>").value = "";
  }
}
</script>
</td>
<td class="td" style="font-size:16px"><?php echo $row["file_link"]; ?></td>
<td class="td" align="center" style="font-size:16px"><?php echo $row["status"]; ?></td>
</tr>
<?php $i++; } ?>
<input type="hidden" id="no" name="no" value="<?php echo $i; ?>">
</table>
</div></div></div>
</form>





<script>
//window.onload = function(){ }
$("#checkAl").click(function () {
$('input:checkbox').not(this).prop('checked', this.checked);
});
</script>
<script type="text/javascript">
$(document).ready(function(){
	$("#user").change(function(){
	var t = $("#user").val();
				window.location = '?user=' + t ;
	});
});
</script>
