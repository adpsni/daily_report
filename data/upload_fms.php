<?php include 'index.php';
include 'fungsi.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
   </script>  ';
$time_sekarang = time();
$last_upload = date("Y-m-d H:i:s", time());

if (isset($_POST['tgl']) == '') {
	$pi = date("d-m-Y", strtotime("-1 days", time()));
} else {
	$pi = $_POST['tgl'];
}
$w0 = substr($pi, 0, 2);
$xb0 = substr($pi, 3, 2);
$thn1 = substr($pi, 6, 4);
$thn2 = $thn1 - 1;
if (substr($w0, 0, 1) == 0) {
	$ptg1 = 'tgl' . substr($w0, 1);
} else {
	$ptg1 = 'tgl' . $w0;
}
if (substr($xb0, 0, 1) == 0) {
	$bln1 = substr($xb0, 1);
} else {
	$bln1 = $xb0;
} ?>

<main class="px-3">
	<section class="section">
		<nav class="navbar bg-body-tertiary" style="padding-left :0; margin-left:0;">
			<form class="justify-content-start">
				<?php
				$directoryURI = $_SERVER['REQUEST_URI'];
				$path = parse_url($directoryURI, PHP_URL_PATH);
				$components = explode('/', $path);
				$first_part = $components[3];
				if (
					$first_part == "ffb_production1"
				) {
					$active = 'active';
				}
				$cekmenu = mysqli_query($conn, "SELECT * FROM db_otoritas WHERE fullname='$fullname' and sub1='$id_sub' group by file_link,fullname order by sub1,order1 ");
				if (mysqli_num_rows($cekmenu) > 0) {
					$kb2 = mysqli_query($conn, "SELECT * FROM db_menu WHERE sub1='$id_sub'");
					while ($fn2 = mysqli_fetch_array($kb2)) {
						$link = $fn2['file_link'];
						$url = $link . '?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl;
				?>
						<!-- <button class="btn btn-outline-success me-2" type="button">Main button</button> -->
						<a href="<?= $url ?>" class="btn btn-outline-primary mt-2 <?= $first_part == $link ? 'active' : '' ?>" type="button"><?= $fn2['group3']; ?></a>
				<?php }
				} ?>
			</form>
		</nav>
		<div class="pagetitle">
			<h1>Upload FMS</h1>
		</div><!-- End Page Title -->

		<script type="text/javascript" src="../Excel/excel-reader-html/xlsx.full.min.js"></script>

		<link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css" />
		<script type="text/javascript" src="DataTables/datatables.min.js"></script>

		<style>
			.table-responsive>.fixed-column {
				position: absolute;
				display: inline-block;
				width: auto;
				border-right: 1px solid #ddd;
				background: #FFF;
			}

			@media(min-width:768px) {
				.table-responsive>.fixed-column {
					display: none;
				}
			}
		</style>

		<div class="row">
			<div class="col-lg-12">
				<form class="row g-2" name="form_upload" id="form_upload" action="<?php echo $_SERVER['REQUEST_URI'] ?>" onSubmit="return validateForm()" method="post" enctype="multipart/form-data">
					<div class="col-md-5">
						<div class="input-group">
							<input type="file" id="ambil" name="ambil" class="form-control" accept=".xlsx" aria-describedby="inputGroupPrepend2">
						</div>
					</div>
					<div class="col-md-3">
						<div class="input-group">
							<span class="input-group-text" id="inputGroupPrepend2">Tanggal Transaksi Laporan</span>
							<input type="text" name="tgl" id="tgl" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
						</div>
					</div>
					<div class="col-2">
						<input name="upload" type="submit" value="Upload" class="btn btn-primary">
					</div>
				</form>

				<div id="excel_data" class="mt-5"></div>
			</div>
		</div>
		<!-- ============================================================== -->

	</section>



	<script type="text/javascript">
		function validateForm() {
			function hasExtension(inputID, exts) {
				var fileName = document.getElementById(inputID).value;
				return (new RegExp('(' + exts.join('|').replace(/\./g, '\\.') + ')$')).test(fileName);
			}

			if (!hasExtension('ambil', ['.xlsx'])) {
				alert("Hanya file xlsx (Excel Workbooks) yang diijinkan.");
				return false;
			}
		}


		//const convertTime12to24 = (time12h) => {
		//const [time, modifier] = time12h.split(' ');
		//  let [hours, minutes] = time.split(':');
		//  if (hours === '12') {hours = '00';}
		//  if (modifier === 'PM') {hours = parseInt(hours, 10) + 12;}
		//  return `${hours}:${minutes}`;
		//}

		//console.log(convertTime12to24('01:02 PM'));
		//console.log(convertTime12to24('05:06 PM'));
		//console.log(convertTime12to24('12:00 PM'));
		//console.log(convertTime12to24('12:00 AM'));

		//function getTwentyFourHourTime(amPmString) { 
		//        var d = new Date("1/1/2013 " + amPmString); 
		//        return d.getHours() + ':' + d.getMinutes(); }
		//getTwentyFourHourTime("8:45 PM"); // "20:45"
		//getTwentyFourHourTime("8:45 AM"); // "8:45"
	</script>
	<?php
	if (isset($_POST['upload'])) {
		date_default_timezone_set('Asia/Jakarta');
		require('../Excel/spreadsheet-reader-master/php-excel-reader/excel_reader2.php');
		require('../Excel/spreadsheet-reader-master/SpreadsheetReader.php');

		$target_dir = "../temp/" . basename($_FILES['ambil']['name']);
		move_uploaded_file($_FILES['ambil']['tmp_name'], $target_dir);
		$Reader = new SpreadsheetReader($target_dir);

		$list_upload = array();
		foreach ($Reader as $Key => $r) {
			if ($Key < 1) continue;
			$tgl = 	date("Y-m-d", strtotime(substr($r[0], 6, 4) . '-' . substr($r[0], 0, 2) . '-' . substr($r[0], 3, 2)));
			$no_io = $r[1];
			$type_kend = $r[2];
			$driver = $r[3];
			$odometer = $r[4];
			$driving_time = $r[5];
			$stop_duration = $r[6];
			$idle_duration = $r[7];
			$effective_driving = $r[8];
			$total_distance = $r[9];
			$max_speed = $r[10];
			$overspeed_duration = $r[11];
			$harsh_accel = $r[12];
			$harsh_breaking = $r[13];
			$harsh_cornering_count = $r[14];
			$total_refuelling = $r[15];
			$total_fuel_consumption = $r[16];
			$fuel_economy = $r[17];
			$fuel_efficiency = $r[18];

			array_push($list_upload, array(
				'tgl' => date("d-m-Y", strtotime($tgl)), 'no_io' => $no_io, 'type_kend' => $type_kend, 'driver' => $driver, 'odometer' => $odometer,
				'driving_time' => $driving_time, 'stop_duration' => $stop_duration, 'idle_duration' => $idle_duration, 'effective_driving' => $effective_driving, 'total_distance' => $total_distance,
				'max_speed' => $max_speed, 'overspeed_duration' => $overspeed_duration, 'harsh_accel' => $harsh_accel, 'harsh_breaking' => $harsh_breaking,
				'harsh_cornering_count' => $harsh_cornering_count, 'total_refuelling' => $total_refuelling, 'total_fuel_consumption' => $total_fuel_consumption, 'fuel_economy' => $fuel_economy,
				'fuel_efficiency' => $fuel_efficiency
			));
			//if($no_io>''){
			$cek = mysqli_query($conn, "select * from db_fms where tgl='$tgl' and no_io='$no_io' ");
			if (mysqli_num_rows($cek) > 0) {
				mysqli_query($conn, "update db_fms set type_kend='$type_kend', driver='$driver', odometer='$odometer', driving_time='$driving_time', stop_duration='$stop_duration', 
							idle_duration='$idle_duration', effective_driving='$effective_driving', total_distance='$total_distance', max_speed='$max_speed', 
							overspeed_duration='$overspeed_duration', harsh_accel='$harsh_accel', harsh_breaking='$harsh_breaking', harsh_cornering_count='$harsh_cornering_count', 
							total_refuelling='$total_refuelling', total_fuel_consumption='$total_fuel_consumption', fuel_economy='$fuel_economy', fuel_efficiency='$fuel_efficiency' 
							where tgl='$tgl' and no_io='$no_io' ");
			} else {
				mysqli_query($conn, "INSERT INTO db_fms(tgl, no_io, type_kend, driver, odometer, driving_time, stop_duration, idle_duration, effective_driving, total_distance, max_speed, 
						overspeed_duration, harsh_accel, harsh_breaking, harsh_cornering_count, total_refuelling, total_fuel_consumption, fuel_economy, fuel_efficiency ) 
						VALUES ('$tgl', '$no_io', '$type_kend', '$driver', '$odometer', '$driving_time', '$stop_duration', '$idle_duration', '$effective_driving', 
						'$total_distance', '$max_speed', '$overspeed_duration', '$harsh_accel', '$harsh_breaking', '$harsh_cornering_count', '$total_refuelling', 
						'$total_fuel_consumption', '$fuel_economy', '$fuel_efficiency' )");
			}
		}

		//}


		echo '	
<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<div class="table-responsive">        
<table id="example2" class="table-hover table-bordered" width="100%">  
<tr class="text-white bg-primary" style="border: 1px solid black">                            
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Tanggal</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Vehicle Name</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Vehicle Type</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Driver Name</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Odometer</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Driving Time (Minutes)</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Stop Duration (Minutes)</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Idle Duration (Minutes)</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Effective Driving Time (Minutes)</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Total Distance (Km)</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Max Speed (Km/h)</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Overspeed Duration (Seconds)</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Harsh Accel</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Harsh Breaking</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Harsh Cornering Count</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Total Refuelling</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Total Fuel Consumption</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Fuel Economy (Km/L)</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Fuel Efficiency (L / 100 Km)</th>
		</tr>';
		foreach ($list_upload as $key => $f) {
			echo '<tr>
			<td style="vertical-align:middle;text-align:center;">' . $f['tgl'] . '</td>
			<td style="vertical-align:middle;text-align:center;">' . $f['no_io'] . '</td>
			<td style="vertical-align:middle;text-align:left;">' . $f['type_kend'] . '</td>
			<td style="vertical-align:middle;text-align:center;">' . $f['driver'] . '</td>
			<td style="vertical-align:middle;text-align:center;">' . $f['odometer'] . '</td>
			<td style="vertical-align:middle;text-align:center;">' . $f['driving_time'] . '</td>
			<td style="vertical-align:middle;text-align:left;">' . $f['stop_duration'] . '</td>
			<td style="vertical-align:middle;text-align:left;">' . $f['idle_duration'] . '</td>
			<td style="vertical-align:middle;text-align:center;">' . $f['effective_driving'] . '</td>
			<td style="vertical-align:middle;text-align:center;">' . $f['total_distance'] . '</td>
			<td style="vertical-align:middle;text-align:center;">' . $f['max_speed'] . '</td>
			<td style="vertical-align:middle;text-align:left;">' . $f['overspeed_duration'] . '</td>
			<td style="vertical-align:middle;text-align:right;">' . $f['harsh_accel'] . '</td>
			<td style="vertical-align:middle;text-align:center;">' . $f['harsh_breaking'] . '</td>
			<td style="vertical-align:middle;text-align:center;">' . $f['harsh_cornering_count'] . '</td>
			<td style="vertical-align:middle;text-align:center;">' . $f['total_refuelling'] . '</td>
			<td style="vertical-align:middle;text-align:center;">' . $f['total_fuel_consumption'] . '</td>
			<td style="vertical-align:middle;text-align:center;">' . $f['fuel_economy'] . '</td>
			<td style="vertical-align:middle;text-align:center;">' . $f['fuel_efficiency'] . '</td>
			</tr>';
		}
		echo '</table>
		      </div>
			  </div></div></div></div></section>';
	}
	?>


	<link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
	<script src="../XJQuery/jquery-1.9.1.js"></script>
	<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
	<style type="text/css">
		div.ui-datepicker {
			font-size: 16px;
			text-align: center;
		}
	</style>
	<script type="text/javascript">
		$(document).ready(function() {
			$("#tgl").datepicker({
				buttonImageOnly: true,
				changeMonth: true,
				changeYear: true,
				dateFormat: "dd-mm-yy"
			});
			$("#tgl").datepicker({
				onClose: function() {
					var date2 = $('#tgl').datepicker('getDate');
					date2.setDate(date2.getDate() - 1)
				}
			});
		});
	</script>
	<script>
		$(document).ready(function() {
			var table = $('#example2').DataTable({
				"aLengthMenu": [
					[10, 25, 50, 100, -1],
					[10, 25, 50, 100, "All"]
				],
				"iDisplayLength": 50,
				//responsive: true,
				//paging: false,	   		
				bSort: false,
				fixedColumns: true,
				fixedColumns: {
					left: 2
				},
				fixedHeader: {
					header: true,
					footer: true
				}
			});

			var table = $('#example3').DataTable({
				"aLengthMenu": [
					[10, 25, 50, 100, -1],
					[10, 25, 50, 100, "All"]
				],
				"iDisplayLength": 50,
				//responsive: true,
				//paging: false,	   		
				bSort: false,
				fixedColumns: true,
				fixedColumns: {
					left: 2
				},
				fixedHeader: {
					header: true,
					footer: true
				}
			});

			//$('#example tr').eq(i).children().eq(4).html(); 

		});
	</script>

	<script type="text/javascript">
		const excel_file = document.getElementById('ambil');
		//var hasil = document.getElementById('example2');
		excel_file.addEventListener('change', (event) => {

			if (!['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel'].includes(event.target.files[0].type)) {
				document.getElementById('excel_data').innerHTML = '<div class="alert alert-danger">Only .xlsx or .xls file format are allowed</div>';
				excel_file.value = '';
				return false;
			}

			//$('#hasil2').hide();

			var reader = new FileReader();
			reader.readAsArrayBuffer(event.target.files[0]);
			reader.onload = function(event) {
				var data = new Uint8Array(reader.result);
				var work_book = XLSX.read(data, {
					type: 'array'
				});
				var sheet_name = work_book.SheetNames;
				var sheet_data = XLSX.utils.sheet_to_json(work_book.Sheets[sheet_name[0]], {
					header: 1
				});
				if (sheet_data.length > 0) {
					var table_output = '<table id="example3" class="table-hover table-bordered" width="100%">';
					for (var row = 0; row < sheet_data.length; row++) { //sheet_data.length;
						table_output += '<tr >';
						for (var cell = 0; cell < 16; cell++) { //sheet_data[row].length;
							if (row == 0) {
								table_output += '<th>' + sheet_data[row][cell] + '</th>'; //sheet_data[row][cell]
							} else {
								table_output += '<td>' + sheet_data[row][cell] + '</td>';
							}
						}
						table_output += '</tr>';
					}
					table_output += '</table>';
					document.getElementById('excel_data').innerHTML = table_output;
				}
				//excel_file.value = '';
			}
		});
	</script>