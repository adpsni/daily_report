<?php include 'Header.php'; include 'footer.php'; include 'fungsi.php';
$time_sekarang = time();	     
if($_GET['pu']==''){$pu = 'BGA';}else{$pu = stripslashes($_GET['pu']);}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");	
if(mysqli_num_rows($pu0)==0){if($user_name=='administrator' or $user_name=='admin'){$pu = 'BGA';}else{$pu=$user_name;} }else{$pu = $pu;}
if($_GET['pi']==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if($_GET['pl']==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $_GET['pl'];}  ?>

<div class="breadcome-area">
<div class="container-fluid">
<div class="row">                              
<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
<ul class="breadcome-menu">                 
</ul>
</div></div></div></div>
<br>
<!-- Static Table Start -->
<div class="data-table-area mg-b-15">
<div class="container-fluid">
<div class="row">
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
<div class="sparkline13-list">
<div class="sparkline13-hd">
<div class="main-sparkline13-hd">
<h1>CONFIGURATION</h1>
<hr>
</div>
</div>
<div class="sparkline13-graph">
<div class="datatable-dashv1-list custom-datatable-overright">

<div class="form-group">
<div class="row form-group">
<div class="col col-md-2">
<label for="cc-name" class="control-label mb-1">Table Height</label>
<select name="periode" id="periode" class="form-control cc-name valid">
<option value="1" $f>JANUARI</option>
<option value="2" $f>FEBRUARI</option>
<option value="3" $f>MARET</option>
<option value="4" $f>APRIL</option>
<option value="5" $f>MEI</option>
<option value="6" $f>JUNI</option>
<option value="7" $f>JULI</option>
<option value="8" $f>AGUSTUS</option>
<option value="9" $f>SEPTEMBER</option>
<option value="10" $f>OKTOBER</option>
<option value="11" $f>NOVEMBER</option>
<option value="12" $f>DESEMBER</option>
</select>
</div>
<div class="col col-md-2">
<label for="cc-name" class="control-label mb-1">Table Height</label>
<select name="Table_height" id="Table_height" class="form-control cc-name valid">
<?php $qh = mysqli_query($conn,"select * From db_config where ket='Table_height' ");
while ($bf2 = mysqli_fetch_array($qh)){	
echo "<option value=1_".$bf2['PC'].">".'PC : '.$bf2['PC']."</option>";
echo "<option value=2_".$bf2['HP'].">".'HP : '.$bf2['HP']."</option>";  } ?>
</select>
</div>
<div class="col col-md-2">
<label for="cc-name" class="control-label mb-1">Table Width</label>
<select name="Table_width" id="Table_width" class="form-control cc-name valid">
<?php $qh = mysqli_query($conn,"select * From db_config where ket='Table_width' ");
while ($bf2 = mysqli_fetch_array($qh)){	
echo "<option value=1_".$bf2['PC'].">".'PC : '.$bf2['PC']."</option>";
echo "<option value=2_".$bf2['HP'].">".'HP : '.$bf2['HP']."</option>";  } ?>
</select>
</div>
<div class="col col-md-2">
<label for="cc-name" class="control-label mb-1">Grafik Aktif</label>
<select name="Grafik_aktif" id="Grafik_aktif" class="form-control cc-name valid">
<option value="" $f>Grafik 0</option>
<option value="1" $f>Grafik 1</option>
<option value="2" $f>Grafik 2</option>
</select>
</div>
</div>
</div>


<div class="form-group">
<div class="row form-group">
<div class="col col-md-2">
<input type="text" value="<?php  ?>" name="edit_periode" class="form-control cc-name valid" readonly/>
</div>
<div class="col col-md-2">
<input type="text" value="<?php echo $versi_table ?>" name="edit_height" class="form-control cc-name valid" readonly/>
</div>
<div class="col col-md-2">
<input type="text" value="<?php echo $versi_width ?>" name="edit_width" class="form-control cc-name valid" readonly/>
</div>
<div class="col col-md-2">
<input type="text" value="<?php echo $Grafik_aktif  ?>" name="edit_grafik" class="form-control cc-name valid" readonly/>
</div>
</div>
</div> 

<div class="form-group">
<div class="row form-group">
<div class="col col-md-2">
<input type="submit" value="Post" onclick="Table_p();" class="btn btn-success" />
</div>
<div class="col col-md-2">
<input type="submit" value="Post" onclick="Table_h();" class="btn btn-success" />
</div>
<div class="col col-md-2">
<input type="submit" value="Post" onclick="Table_w();" class="btn btn-success" />
</div>
<div class="col col-md-2">
<input type="submit" value="Post" onclick="Grafik();" class="btn btn-success" />
</div>
</div>
</div>        


<script type="text/javascript">
function Table_p(){
hsl = $("#periode").val();	
if(hsl==''){ alert('Gagal....'); return false;}else{ 
$.ajax({ type: 'POST',
		 url: "update_config.php",
		 data: 'versi=&hasil=' + hsl + '&ket=periode',
		 success: function() {  alert('sukses....');  }, 
		 error: function(response){
		 console.log(response.responseText);
		 } });
} }

function Table_h(){
hsl = $("#Table_height").val();
k1 = hsl.substr(0,2);
k2 = hsl.substr(0,1);
if(k2=='1'){versi = 'PC';}else{versi='HP';}
dt = hsl.replace(k1,"");	
if(hsl==''){ alert('Gagal....'); return false;}else{ 
$.ajax({ type: 'POST',
		 url: "update_config.php",
		 data: 'versi=' + versi + '&hasil=' + dt + '&ket=Table_height',
		 success: function() {  alert('sukses....');  }, 
		 error: function(response){
		 console.log(response.responseText);
		 } });
} }

function Table_w(){
hsl = $("#Table_width").val();	
if(hsl==''){ alert('Gagal....'); return false;}else{ alert('Sukses....'); } }

function Grafik(){
hsl = $("#Grafik_aktif").val();	
if(hsl==''){ alert('Gagal....'); return false;}else{ 
//window.location = 'update_config.php?versi=0&hasil=' + hsl + '&ket=Grafik_aktif';
$.ajax({ type: 'POST',
		 url: "update_config.php",
		 data: 'versi=&hasil=' + hsl + '&ket=Grafik_aktif',
		 success: function() {  alert('sukses....'); }, 
		 error: function(response){
		 console.log(response.responseText);
		 } });


 } }
</script>


