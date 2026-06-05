<?php include 'home.php'; include 'include.php';
date_default_timezone_set('Asia/Jakarta');
// error_reporting(E_ALL ^ E_NOTICE);
// ini_set('display_errors','Off');
$db_host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "doc_carlog";
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
	$db_host2 = "localhost"; $db_user2 = "root"; $db_pass2 = ""; $db_name2 = "doc_dashboard";
	$conn_dashboard = mysqli_connect($db_host2, $db_user2, $db_pass2, $db_name2);
		$db_host3 = "localhost"; $db_user3 = "root"; $db_pass3 = ""; $db_name3 = "kalibrasi_unit";
		$conn_kalibrasi = mysqli_connect($db_host3, $db_user3, $db_pass3, $db_name3);
	
if(mysqli_connect_errno()){echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();} 
?> 

<main id="main" class="main">
<div class="pagetitle">
<h1>Laporan Carlog Driver
<a id="download" name="download" style="cursor:pointer" class="btn btn-info"><i class="bx bxs-file-pdf toggle-sidebar-btn"></i> PDF</a></span>
</h1>
</div>
<div class="row">
	<div class="col-lg-12">
		<!-- Browser Default Validation -->
		<form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">
			<div class="col-md-2">
				<div class="input-group-prepend">
					<span class="input-group-text">Traksi</span>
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

			<div class="col-md-4">
			<div class="input-group-prepend">
				<span class="input-group-text">Driver</span>
				<input type="text" name="nik" id="nik" class="form-control" style="width:120px" value="<?php echo $nik_log ?>" readonly required>
				<select name="driver" id="driver" class="form-control select2bs4" style="width:100%" >
				<option value="<?php echo $pengguna ?>" selected><?php echo $pengguna ?></option>
				</select>   
			</div>
			</div>


			<div class="col-md-3">
				<div class="input-group">
					<span class="input-group-text"></span>
					<input type="text" name="mulai" id="mulai" class="form-select" maxlength="10"
						style="font-size:14px" readonly  required/>
					<span class="input-group-text">s/d</span>
					<input type="text" name="sampai" id="sampai" class="form-select" maxlength="10"
						style="font-size:14px" readonly  required/>
				</div>
			</div>
			<div class="col-md-1">
				<button type="button"  id="kalkulasi" class="btn btn-primary">Kalkulasi</button>
			</div> 
		</form>
	</div>
</div>
<br>

<section class="section">
<div class="row">
<div class="col-lg-12">
<div class="card">
                    <button class="btn btn-warning" type="button" id="imgku" style="display:none" disabled>
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    Load
                    </button>
	<div id='tbl' class="table-responsive"> 
	<div id="contents-table"></div>      
	</div>

</div></div>
</div></section>

<script type="text/javascript">
window.onload = function(){ }

$(document).ready(function(){	
	if($("#role").val()=='Driver'){
        //$('#no_io').html(data);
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
		
	$("#kalkulasi").click(function(){
		if( $( "#traksi" ).val()==''){
			$( "#traksi" ).focus();
		}else if( $( "#nik" ).val()==''){
			$( "#driver" ).focus();
		}else if( $( "#mulai" ).val()==''){
			$( "#mulai" ).focus();
		}else if( $( "#sampai" ).val()==''){
			$( "#sampai" ).focus();
		}else{		
			$("#kalkulasi").fadeOut();
			$("#imgku").fadeIn();
			$("#tbl").fadeOut();
			$.ajax({
				url : 'proses/table-carlog-driver-pdf.php',
				type: "get",
				data : 'traksi=' + $('#traksi').val() + '&mulai=' + $('#mulai').val() + '&sampai=' + $('#sampai').val() + '&nik=' + $('#nik').val(),
				success: function(data){
					$('#contents-table').html(data);
					$("#imgku").fadeOut();
					$("#tbl").fadeIn();
					$("#kalkulasi").fadeIn();
				} });	
		}		
	});			 	
});	
</script>
<script type="text/javascript">
$(document).ready(function(){
	$('#download').click(function () {
		if( $( "#nik" ).val()==''){
			$( "#driver" ).focus();
		}else if( $( "#mulai" ).val()==''){
			$( "#mulai" ).focus();
		}else if( $( "#sampai" ).val()==''){
			$( "#sampai" ).focus();
		}else{
			var url = 'pdf/pdf-carlog-harian-driver-pdf?traksi=' + $('#traksi').val() + '&mulai=' + $('#mulai').val() + '&sampai=' + $('#sampai').val() + 
			'&nik=' + $('#nik').val() + '&driver=' + $('#driver').val();
			window.location.href = url;
		}
	}); 

			var table = $('#example').DataTable( {
						"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
						"iDisplayLength": 50,
						//responsive: true,
						//paging: false,	   		
						bSort: false,fixedColumns: true,
						fixedColumns: {left: 4 },		
						fixedHeader: {header: true, footer: true}
					});	
});
</script>
    