<?php include 'home.php'; include 'include.php';
//echo '	<script type="text/javascript">
//		var currURL = window.location.href;
//		var url = (currURL.split(window.location.host)[1]).split("?")[0];
//		window.history.pushState({}, document.title, url);
//    </script  ';
$time_sekarang = time();
$conn = mysqli_connect("localhost", "root", "", "doc_carlog");
$conn_dashboard = mysqli_connect("localhost", "root", "", "doc_dashboard");
$conn_kalibrasi = mysqli_connect("localhost", "root", "", "kalibrasi_unit");
if(mysqli_connect_errno()){echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();} 

?> 
<main id="main" class="main">
<div class="pagetitle">
<h1>LAPORAN ESTIMASI PREMI <?php echo $no_io_log.' | '.$nama_kendaraan_log ?> <?php echo ' '.$traksi_log ?> 
</h1>
</div>
<div class="row">
	<div class="col-lg-12">
		<form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">
			<div class="col-md-2">
				<div class="input-group-prepend">
					<span class="input-group-text">Unit</span>
					<input type="hidden" id="role" name="role" value="<?php echo $role ?>" />
					<select id='traksi' name='traksi' class="form-control select2bs4" required>
						<option value="<?php echo $traksi_log ?>" selected><?php echo $traksi_log ?></option>
						<?php 
						if($role != 'Driver'){
							echo '<optgroup label="TRAKSI" >';
							$q2 = mysqli_query($conn,"select * from db_unit where CODE_GROUP='TRAKSI' ");
							while ($r = mysqli_fetch_array($q2)) {
							echo "<option value=".$r['CODE_UNIT'].">".$r['CODE_UNIT']."</option>"; }
							echo '</optgroup>';
						}
						?>
					</select>
				</div>
			</div>

			<div class="col-md-3">
			<div class="input-group-prepend">
                <span class="input-group-text"></span>
				<input type="text" name="mulai" id="mulai" class="form-select" value="<?php echo $mulai ?>" maxlength="10" style="font-size:14px" readonly />
                <span class="input-group-text">s/d</span>
				<input type="text" name="sampai" id="sampai" class="form-select" value="<?php echo $sampai ?>" maxlength="10" style="font-size:14px" readonly />
            </div>                  
            </div>

			<div class="col-md-4">
				<div class="input-group-prepend">
					<span class="input-group-text">Driver</span>
					<input type="text" name="nik" id="nik" class="form-control" style="width:120px" value="<?php echo $nik_log ?>" readonly required>
					<select name="driver" id="driver" class="form-control select2bs4">
					<option value="<?php echo $pengguna ?>" selected><?php echo $pengguna ?></option>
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
		</div>
	</div>
</div>
</div></section>

<script type="text/javascript">
window.onload = function(){
	if($("#role").val()=='Driver'){
    }else{
		$("#traksi").change(function(){
			$.ajax({
				type : 'get',
				url : 'proses/filter-driver-db-kend.php',
				data : 'traksi=' + $("#traksi").val() ,
				success : function(data){$('#driver').html(data);} 
			}); 
		});
		$("#driver").change(function(){
			$.ajax({
				type : 'get',
				url : 'proses/get-nik-db.php',
				data : 'traksi=' + $("#traksi").val() + '&nama=' + $("#driver").val() ,
				success : function(data){$('#nik').val(data);} 
			}); 
		});	
	}			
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
		$('#kalkulasi, #traksi, #driver, #mulai, #sampai, #download, #kalkulasi').attr("disabled","disabled");
        $.ajax( {
				url : 'table/generate-premi-nama.php',
                type: "get",
				data : 'nik='+ $('#nik').val() + '&traksi='+ $('#traksi').val() + '&mulai='+ $('#mulai').val() + '&sampai='+ $('#sampai').val(),
                success: function(data) {
                    $('#contents-table').html(data);
                    $('#driver').attr('placeholder', $('#driver').val());
                    $("#imgku").fadeOut();
                    $("#kalkulasi").show();
					$('#kalkulasi, #traksi, #driver, #mulai, #sampai, #download, #kalkulasi').removeAttr("disabled");
                }
            }
        );
    });

	$("#traksi, #mulai, #sampai").change(function(){
		if($("#role").val()=='Driver'){
		}else{
			$("#imgku").fadeIn();		
			$("#kalkulasi").hide();
			$.ajax({
				type : 'get',
				url : 'option/filter-driver-db-kend.php',
				data : 'traksi=' + $("#traksi").val() + '&mulai=' + $('#mulai').val() + '&sampai=' + $('#sampai').val(),
				success : function(data){
					$("#imgku").fadeOut();
					$('#kalkulasi').show();	
					$('#driver').html(data);
				} 
			});
		}
	});	
	$("#driver").change(function(){
		$("#imgku").fadeIn();		
		$("#kalkulasi").hide();
		$.ajax({
			type : 'post',
			url : 'option/get-nik.php',
			data : 'traksi=' + $("#traksi").val() + '&nama=' + $("#driver").val(),
			success : function(data){
				$("#imgku").fadeOut();
				$('#kalkulasi').show();				
				$('#nik').val(data);
			} 
		});       
	});
	$('#download').click(function () {
			var url = 'excel/excel-generate-premi-nama?nik='+ $('#nik').val() + '&driver='+ $('#driver').val() + '&traksi='+ $('#traksi').val() + '&mulai='+ $('#mulai').val() + '&sampai='+ $('#sampai').val();
			window.location.href = url;
	});   	

});	
</script>
    