<?php include 'home.php'; include 'include.php';

$data_post = json_decode($_POST['data_post'], true);
foreach ($data_post as $r) {
	$traksi = $r['traksi'];
	$mulai = $r['mulai'];
	$sampai = $r['sampai'];
}

$traksi = ($traksi=='') ? $traksiku : $traksi;
$mulai = ($mulai=='') ? date('d-m-Y', strtotime($waktu)) : $mulai;
$sampai = ($sampai=='') ? date('d-m-Y', strtotime($waktu)) : $sampai; 
?> 
<main id="main" class="main">
<div class="pagetitle">
<h1>Laporan Tanggal Transaksi Fuel</h1>
</div>
<div class="row">
	<div class="col-lg-12">
		<form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">

			<div class="col-md-2">
				<div class="input-group-prepend">
					<span class="input-group-text">Traksi</span>
					<select id='traksi' name='traksi' class="form-control select2bs4" required>
						<option value="<?php echo $traksi ?>" selected><?php echo $traksi ?></option>
						<?php 
						$q2 = mysqli_query($conn_carlog,"select * from db_unit where CODE_GROUP='TRAKSI' ");
						while ($r = mysqli_fetch_array($q2)) {
						echo "<option value=".$r['CODE_UNIT'].">".$r['CODE_UNIT']."</option>"; }
						?>
					</select>
				</div>
			</div>
			<div class="col-md-3">
				<div class="input-group-prepend">
					<span class="input-group-text"></span>
					<input type="text" name="mulai" id="mulai" class="form-select" value="<?php echo $mulai ?>"
						maxlength="10" style="font-size:14px" readonly />
					<span class="input-group-text" id="satu">s/d</span>
					<input type="text" name="sampai" id="sampai" class="form-select" value="<?php echo $sampai ?>"
						maxlength="10" style="font-size:14px" readonly />
				</div>
			</div>
			<div class="col-md-2">
            <button type="button" id="kalkulasi" class="btn btn-primary">Tampilkan</button>
				<button class="btn btn-primary" type="button" id="imgku" style="display:none" disabled>
					<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
					Loading...
				</button>
			</div>
			<div class="col-md-2">
				<div class="input-group-prepend">
					<span class="input-group-text" id="inputGroupPrepend2">
						<a id="download" name="download" style="cursor:pointer"><i
								class="bx bxs-file-pdf toggle-sidebar-btn"></i> Download Excel</a></span>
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
<?php
if($traksi){
	$ta = date("Y-m-d", strtotime($mulai));
	$tb = date("Y-m-d", strtotime($sampai));

	$dayList = array('Sun' => 'Mgu', 'Mon' => 'Sen', 'Tue' => 'Sel', 'Wed' => 'Rab', 'Thu' => 'Kam', 'Fri' => 'Jum', 'Sat' => 'Sab');
	$period = new DatePeriod(new DateTime($mulai), new DateInterval('P1D'), new DateTime($sampai.'+1 day'));
	$jlh = 1; 
	foreach ($period as $date) { $thr = $jlh++; }

	$arr1 = mysqli_query($conn, "SELECT * FROM db_request_fuel where CODE_TRAKSI='$traksi' and DATE BETWEEN '$ta' and '$tb' "); 
	$arr2 = mysqli_query($conn, "SELECT * FROM db_input_fuel where traksi='$traksi' and tgl_input BETWEEN '$ta' and '$tb' "); 
	?>    
	<div class="table-responsive"> 
	<table id="table-laporan" class="table-hover table-bordered" width="100%">                                                               
	<thead class="bg-primary">
	<tr class="text-white bg-primary" style="border: 1px solid black">
	<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">No</th>
	<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">No IO</th>
	<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Alokasi</th>
	<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Ket</th>
	<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="<?php echo $thr ?>">Tanggal</th>
	<tr>
	<?php 
	foreach ($period as $date) { 
		$tgl=$date->format("Y-m-d"); $day = $dayList[date('D', strtotime($tgl))]; ?>
		<th style="vertical-align:middle;text-align:center;background:<?php if($day=='Mgu'){echo 'beige';}else{echo '';} ?>;color:<?php if($day=='Mgu'){echo 'red';}else{echo 'white';} ?>" >
		<?php echo $date->format("d").'<br>'.$day; ?></th>
		<?php 
	} ?>
	</thead>
	<tbody>
	<?php
	$no = 0;
    $data = mysqli_query($conn, "SELECT * FROM db_input_fuel
	where traksi='$traksi' and tgl_input BETWEEN '$ta' and '$tb' 
	GROUP BY kode, no_io
	ORDER BY kode, substring(no_io,5,2) ");   
	while ($r = mysqli_fetch_array($data)) { 
		$no++;
		?>
		<tr style="border: 1px solid black; font-size:14px">
		<td class="td" style="vertical-align:middle;text-align:center;background:honeydew"><?php echo $no ?></td>
		<td class="td" style="vertical-align:middle;text-align:center;white-space:nowrap;background:honeydew;white-space:nowrap"><?php echo $r['no_io'] ?></td>
		<td class="td" style="vertical-align:middle;text-align:center;background:honeydew"><?php echo $r['estate'] ?></td>
		<td class="td" style="vertical-align:middle;text-align:left;background:honeydew;white-space:nowrap">Tgl Permintaan Driver</td> 
			<?php 
			foreach ($period as $date) { 
				$tgl = $date->format("Y-m-d");
				foreach($arr1 as $m=>$row){
					if($row['DATE'] == $tgl && $row['CODE_IO'] == $r['no_io']){
						$tgl_request = date('d-m-Y', strtotime($row['DATE']));
						break;
					}else{
						$tgl_request = '';
					}
				}
				?>
				<td class="td" style="vertical-align:middle;text-align:center;background:honeydew;white-space:nowrap"><?php echo $tgl_request; ?></td> 
			<?php } ?>   
		</tr>
		<tr style="border: 1px solid black; font-size:14px">
		<td class="td" style="vertical-align:middle;text-align:center"></td>
		<td class="td" style="vertical-align:middle;text-align:center"></td>
		<td class="td" style="vertical-align:middle;text-align:center"></td>
		<td class="td" style="vertical-align:middle;text-align:left;white-space:nowrap">Tgl Verifikasi BON</td> 
        <?php 
			foreach ($period as $date) { 
				$tgl = $date->format("Y-m-d");
				foreach($arr2 as $m=>$row){
					if($row['tgl_input'] == $tgl && $row['no_io'] == $r['no_io']){
						$tgl_Bon = date('d-m-Y', strtotime($row['tgl_input']));
						break;
					}else{
						$tgl_Bon = '';
					}
				}
				?>
				<td class="td" style="vertical-align:middle;text-align:center;white-space:nowrap"><?php echo $tgl_Bon; ?></td> 
			<?php } ?>      
		</tr>
		<tr style="border: 1px solid black; font-size:14px">
		<td class="td" style="vertical-align:middle;text-align:center"></td>
		<td class="td" style="vertical-align:middle;text-align:center"></td>
		<td class="td" style="vertical-align:middle;text-align:center"></td>
		<td class="td" style="vertical-align:middle;text-align:left;white-space:nowrap">Tgl Dikeluarkan Fuel</td> 
        <?php 
			foreach ($period as $date) { 
				$tgl = $date->format("Y-m-d");
				foreach($arr2 as $m=>$row){
					if($row['tgl_input'] == $tgl && $row['no_io'] == $r['no_io'] && substr(date('d-m-Y', strtotime($row['tgl_dikeluarkan'])), 8, 11) != '0001'){
						$tgl_dikeluarkan = date('d-m-Y', strtotime($row['tgl_dikeluarkan']));
						break;
					}else{
						$tgl_dikeluarkan = '';
					}
				}
				foreach($arr2 as $m=>$row){
					if($row['tgl_input'] == $tgl && $row['no_io'] == $r['no_io']){
						$tgl_Bon = date('d-m-Y', strtotime($row['tgl_input']));
						break;
					}else{
						$tgl_Bon = '';
					}
				}
				if($tgl_dikeluarkan == '' && $tgl_Bon != ''){$bg = 'bisque';}else{$bg='';}
				if($tgl_dikeluarkan != $tgl_Bon && $tgl_dikeluarkan != ''){$fn = 'red';}else{$fn='';}
				?>
				<td class="td" style="vertical-align:middle;text-align:center;white-space:nowrap;background:<?php echo $bg ?>;color:<?php echo $fn ?>"><?php echo $tgl_dikeluarkan; ?></td> 
			<?php } ?>      
		</tr>        
		<?php 
	} ?>
	</tbody>
	</table> 
	</div>
	<?php 
} ?> 
</div></div></div>
</div></section>  

<script type="text/javascript">
$(document).ready(function(){
    var table_laporan = $('#table-laporan').DataTable( {
		'aLengthMenu': [[10, 20, 50, 100, -1], [10, 20, 50, 100, "All"]],
        'iDisplayLength': 100,
		paging: true,	   		
		bSort: false,
		info:false,
		searching:true,
        fixedColumns: true,
		fixedColumns: {left: 4 }
	}); 
	$('#kalkulasi').click(function() {
        var topost=[];
			topost.push({                              
				"traksi" : $('#traksi').val(), 
				"mulai" : $('#mulai').val(),
				"sampai" : $('#sampai').val(),
			});

		var form = document.createElement("form");
			form.method = "POST";
			form.action = "lap-tgl-transaksi";
			var input = document.createElement("input");
			input.type = "hidden";
			input.name = "data_post";
			input.value = JSON.stringify(topost);
			form.appendChild(input);
			document.body.appendChild(form);
			form.submit();
	});	    
	$('#download').click(function () {
		if( $( "#traksi" ).val()==''){
			$( "#traksi" ).focus();
		}else if( $( "#mulai" ).val()==''){
			$( "#mulai" ).focus();
		}else if( $( "#sampai" ).val()==''){
			$( "#sampai" ).focus();
		}else{
			var url = 'excel/excel-lap-tgl-transaksi?traksi=' + $('#traksi').val() + '&mulai=' + $('#mulai').val() + '&sampai=' + $('#sampai').val();
			window.location.href = url;
		}
	}); 
});
</script>