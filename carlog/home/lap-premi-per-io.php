<?php include 'home.php'; include 'include.php';
//echo '	<script type="text/javascript">
//		var currURL = window.location.href;
//		var url = (currURL.split(window.location.host)[1]).split("?")[0];
//		window.history.pushState({}, document.title, url);
//    </script  ';
$time_sekarang = time();	     
// if($role=='Administrator' or $role=='Admin'){$balik = 'BGA';}
// elseif(substr($role,0,3)=='REG' or substr($role,0,3)=='Are' or substr($role,0,3)=='KAL' or substr($role,0,3)=='RIA'){
// $balik = $role;}else{$balik = '';}
// if(isset($_GET['pu'])==$role){$pu = $balik;}else{$pu = $_GET['pu'];}
// if(strlen($role)==4){$dis='disabled';}else{$dis='';}
// $pu0 = mysqli_query($conn_dashboard, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='TRAKSI')  ");	
// if(mysqli_num_rows($pu0)==0){$pu =$role; }else{$pu = $pu;} 

// if(isset($_GET['periode'])==''){$periode=$bulan;}else{$periode=$_GET['periode'];}
if(isset($_GET['no_io'])==''){$no_io='';}else{$no_io=$_GET['no_io'];}
if(isset($_GET['mulai'])==''){$mulai='';}else{$mulai=$_GET['mulai'];}
if(isset($_GET['sampai'])==''){$sampai='';}else{$sampai=$_GET['sampai'];}
$prd = array('JANUARI','FEBRUARI','MARET','APRIL','MEI','JUNI','JULI','AGUSTUS','SEPTEMBER','OKTOBER','NOVEMBER','DESEMBER');

?> 
<main id="main" class="main">
<div class="pagetitle">
<h1>LAPORAN ESTIMASI PREMI TRANSPORT</h1>
</div>
<div class="row">
	<div class="col-lg-12">
		<!-- Browser Default Validation -->
		<form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">
			<div class="col-md-2">
				<div class="input-group-prepend">
					<span class="input-group-text">Unit</span>
					<select id='traksi' name='traksi' class="form-control select2bs4" style="width: 100%;" required>
						<option value="<?php echo $traksiku ?>" selected><?php echo $traksiku ?></option>
						<?php 
					$q2 = mysqli_query($conn,"select * from db_unit where CODE_GROUP='TRAKSI' ");
					while ($r = mysqli_fetch_array($q2)) {
					echo "<option value=".$r['CODE_UNIT'].">".$r['CODE_UNIT']."</option>"; }
                    ?>
					</select>
				</div>
			</div>


			<!-- <div class="col-md-3">
				<div class="input-group-prepend">
					<span class="input-group-text">Periode</span>
					<select id='periode' name='periode' class="form-control select2bs4" style="width: 100%;" required>
                    <option value="<?php //echo $periode ?>"  selected><?php //echo $prd[$periode-1] ?></option>
					<?php //for($n=0;$n<=11;$n++){
					//echo '<option value="'.($n+1).'" >'.$prd[$n].'</option>';
					//} ?>
					</select>
					<select id='tahun' name='tahun' class="form-control select2bs4" style="width: 40%;" required>
                    <option value="2023"  selected>2023</option>
					</select>                    
				</div>
			</div> -->

			<div class="col-md-3">
			<div class="input-group-prepend">
                <span class="input-group-text"></span>
				<input type="text" name="mulai" id="mulai" class="form-select" value="<?php echo $mulai ?>" maxlength="10" style="font-size:14px" readonly />
                <span class="input-group-text">s/d</span>
				<input type="text" name="sampai" id="sampai" class="form-select" value="<?php echo $sampai ?>" maxlength="10" style="font-size:14px" readonly />
            </div>                  
            </div>

			<div class="col-md-2">
				<div class="input-group-prepend">
					<span class="input-group-text">No IO</span>
					<select id='no_io' name='no_io' class="form-control select2bs4" style="width: 100%;" required>
					</select>
				</div>
			</div>

			<div class="col-2">
				<button type="button" id="kalkulasi" class="btn btn-success">Proses</button>
				<button class="btn btn-warning" type="button" id="imgku" style="display:none" disabled>
					<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
					Loading...
				</button>
			</div>
			<div class="col-md-2">
			<div class="input-group-prepend"> 
				<span class="input-group-text" id="inputGroupPrepend2">
				<a id="download" name="download" style="cursor:pointer"><i class="bx bxs-file-pdf toggle-sidebar-btn"></i> Download Excel</a></span>               
			</div>
			</div>  
		</form>
	</div>
</div>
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
	$("#imgku").fadeIn();		
	$("#kalkulasi").hide();
		$.ajax({
			type : 'get',
			url : 'proses/premi_perIO.php', //new-noio-kendaraan.php',
			data : 'traksi=' + $("#traksi").val() ,
			success : function(data){
				$('#no_io').html(data);
				$("#imgku").fadeOut();
				$("#kalkulasi").show();
			} 
		}); 			
}

$(document).ready(function(){	
    $('#example3').DataTable( {
        "paging": false,
        "bDestroy": true,
		fixedColumns: true, fixedColumns: {left: 2 }
    });

    $("#kalkulasi").on('click', function () {
        $("#kalkulasi").hide();
        $("#imgku").fadeIn();
		$('#kalkulasi, #traksi, #no_io, #mulai, #sampai, #download, #kalkulasi').attr("disabled","disabled");
        $.ajax( {
                //url : 'table/rekap-premi-io.php',
				url : 'table/generate-premi-io.php',
                type: "get",
                //data : 'no_io='+ $('#no_io').val() + '&tahun='+ $('#tahun').val() + '&periode='+ $('#periode').val(),
				data : 'no_io='+ $('#no_io').val() + '&traksi='+ $('#traksi').val() + '&mulai='+ $('#mulai').val() + '&sampai='+ $('#sampai').val(),
                success: function(data) {
                    $('#contents-table').html(data);
                    $('#no_io').attr('placeholder', $('#no_io').val());
                    $("#imgku").fadeOut();
                    $("#kalkulasi").show();
					$('#kalkulasi, #traksi, #no_io, #mulai, #sampai, #download, #kalkulasi').removeAttr("disabled");
                }
            }
        );
    });

	$("#traksi").change(function(){
		$("#imgku").fadeIn();		
		$("#kalkulasi").hide();
		$.ajax({
			type : 'get',
			url : 'proses/premi_perIO.php', //new-noio-kendaraan.php',
			data : 'traksi=' + $("#traksi").val() ,
			success : function(data){
				$('#no_io').html(data);
				$("#imgku").fadeOut();
				$("#kalkulasi").show();
			} 
		}); 
	});	

	$('#download').click(function () {
			//var url = 'excel/excel-rekap-premi-io?no_io='+ $('#no_io').val() + '&tahun='+ $('#tahun').val() + '&periode='+ $('#periode').val();
			var url = 'excel/excel-generate-premi-io?no_io='+ $('#no_io').val() + '&traksi='+ $('#traksi').val() + '&mulai='+ $('#mulai').val() + '&sampai='+ $('#sampai').val();
			window.location.href = url;
	});   	
	// $("#no_io, #mulai, #sampai").change(function(){
	// 	$("#imgku").fadeIn();		
	// 	$("#kalkulasi").hide();
	// 	$.ajax({
    //         url : 'table/rekap-premi-io.php',
    //         type: "get",
    //         data : 'mulai=' + $('#mulai').val() + '&sampai=' + $('#sampai').val() + '&no_io=' + $('#no_io').val(),
    //         success: function(data){
	// 			$('#contents-table').html(data);
	// 			$('#no_io').attr('placeholder', $('#no_io').val() );
	// 			$("#imgku").fadeOut();
	// 			$("#kalkulasi").show();
    //         } });			
	// });			 	
});	
</script>
<script type="text/javascript">

</script>
    