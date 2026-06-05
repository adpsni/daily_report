<?php include 'home.php'; include 'include.php';
include 'conn.php'; 
//================================================================================
$time_sekarang = time();	     
//if($role=='Administrator' or $role=='Admin'){$balik = 'BGA';}
//elseif(substr($role,0,3)=='REG' or substr($role,0,3)=='Are' or substr($role,0,3)=='KAL' or substr($role,0,3)=='RIA'){
//$balik = $role;}else{$balik = '';}
//if(isset($_GET['pu'])==$role){$pu = $balik;}else{$pu = $_GET['pu'];}
//if(strlen($role)==4){$dis='disabled';}else{$dis='';}
//$pu0 = mysqli_query($conn_dashboard, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='TRAKSI')  ");	
//if(mysqli_num_rows($pu0)==0){$pu =$role; }else{$pu = $pu;} 	
if(isset($_GET['traksi'])==''){$traksi = $traksiku;}else{$traksi = $_GET['traksi'];}
//if(isset($_GET['no_io'])==''){$no_io = '';}else{$no_io = $_GET['no_io'];}
if(isset($_GET['mulai'])==''){$mulai='';}else{$mulai=$_GET['mulai'];}
if(isset($_GET['sampai'])==''){$sampai='';}else{$sampai=$_GET['sampai'];}
if(isset($_GET['driver'])==''){$driver='';}else{$driver=$_GET['driver'];}
if(isset($_GET['nik'])==''){$nik='';}else{$nik=$_GET['nik'];}
?> 

<main id="main" class="main">
<div class="pagetitle">
<h1>Laporan Premi Transport Proporsi</h1>
</div>
<div class="row"><div class="col-lg-12">
  <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" > 
                    
    <div class="col-md-2">
      <div class="input-group">
        <span class="input-group-text">Traksi</span>
        <select  id='traksi' name='traksi' class="form-control select2bs4" required>
        <option value="<?php echo $traksi ?>"  selected><?php echo $traksi ?></option>
        <?php $query = mysqli_query($conn,"SELECT * FROM db_traksi group by traksi ");
        while ($r = mysqli_fetch_array($query)){
        echo '<option value="'.$r['traksi'].'">'.$r['traksi'].'</option>'; } ?>
        </select>
      </div>
    </div>  
                            
    <div class="col-md-4">
    <div class="input-group-prepend">  
		<span class="input-group-text">Driver</span>
		<span class="input-group-text" id="nik2" style="width:110px"><?php echo $nik ?></span>
		<input type="hidden" name="nik" id="nik" class="form-control" value="<?php echo $nik ?>" readonly>
        <select name="driver" id="driver" class="form-control select2bs4" >
		<option value="<?php echo $driver ?>"  selected><?php echo $driver ?></option>
        </select>
    </div>
    </div> 	
          

    <div class="col-md-3">
      <div class="input-group">
        <span class="input-group-text"></span>
        <input type="text" name="mulai" id="mulai" class="form-select" value="<?php echo $mulai ?>" maxlength="10" style="font-size:14px" readonly />
        <span class="input-group-text" id="satu">s/d</span>
        <input type="text" name="sampai" id="sampai" class="form-select" value="<?php echo $sampai ?>" maxlength="10" style="font-size:14px" readonly />                  
      </div>                  
    </div>           
    <div class="col-md-2">
        <button type="button"  id="kalkulasi" class="btn btn-primary">Kalkulasi</button>
        <button class="btn btn-warning" type="button" id="imgku" style="display:none" disabled>
        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
        Loading...
        </button>
    </div>  
                    
  </form>
</div></div>   
<br>

<section class="section">
<div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-body">

<div class="table-responsive"> 
<div id="contents-table"></div>      
</div>
</div></div></div>
</div></section>

<script type="text/javascript">
window.onload = function(){
		//$.ajax({
		//	type : 'get',
		//	url : 'proses/driver-list-driver.php',
		//	data : 'traksi=' + $("#traksi").val() + '&laporan=1' ,
		//	success : function(data){$('#driver').html(data);} 
		//}); 
}
$("#kalkulasi").on('click', function () {
	$("#kalkulasi").hide();
    $("#imgku").fadeIn();
    $.ajax({
      url : 'proses/table-premi-transport-proporsi.php',
      type: "get",
      data : 'traksi=' + $('#traksi').val() + '&tgl_awal=' + $('#mulai').val() + '&tgl_ahir=' + $('#sampai').val() + '&nik=' + $('#nik').val(),
      success: function(data){
        $('#contents-table').html(data);
        $("#imgku").fadeOut();
        $("#kalkulasi").show();
      } 
  });		
});	 
</script>
<script type="text/javascript">
$(document).ready(function(){

	//$("#traksi").change(function(){
	//	$.ajax({
	//		type : 'get',
	//		url : 'proses/driver-list-driver.php',
	//		data : 'traksi=' + $("#traksi").val() + '&laporan=1',
	//		success : function(data){$('#driver').html(data);} 
	//	}); 
	//});	
	$("#traksi").change(function(){
    $.ajax({
			type : 'get',
			url : 'proses/new-driver.php',
			data : 'traksi=' + $("#traksi").val() ,
			success : function(data){$('#driver').html(data);} 
		}); 
	});	
	$("#driver").change(function(){
		$.ajax({
			type : 'get',
			url : 'proses/new-nik2.php',
			data : 'nama=' + $("#driver").val() + '&traksi=' + $("#traksi").val() ,
			success : function(data){$('#nik').val(data); $('#nik2').html(data);} 
		}); 
	});		
/* 	$("#driver, #mulai, #sampai").change(function(){
		$("#imgku").fadeIn();		
		$.ajax({
      url : 'proses/table-premi-transport-proporsi.php', // proses/table-premi-transport-proporsi.php || proses/hasil-proporsi-tes.php
      type: "get",
      data : 'traksi=' + $('#traksi').val() + '&tgl_awal=' + $('#mulai').val() + '&tgl_ahir=' + $('#sampai').val() + '&nik=' + $('#driver').val(),
      success: function(data){
				$('#contents-table').html(data);
				$("#imgku").fadeOut();
      } 
    });			
	}); */	
			var table3 = $('#example3').DataTable( {
						"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
						"iDisplayLength": 50,   		
						bSort: false,fixedColumns: true,
						fixedColumns: {left: 3 },		
						fixedHeader: {header: true, footer: true}
					});	
});
</script>