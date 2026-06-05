<?php include 'index.php';
include 'fungsi.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
   </script>  ';
$time_sekarang = time();
$last_upload = date("Y-m-d H:i:s", time()); ?>

<main id="main" class="main">
	<div class="pagetitle">
		<h1>Upload Pusingan Per Blok [Extention .xlsx]</h1>
	</div><!-- End Page Title -->
	<span>
		Save As file Upload sebelumnya dengan extensi xls menjadi xlsx
	</span>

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
						<input type="hidden" id="row" name="row" ">
					</div>
				</div>

				<div class=" col-2">
						<input name="upload" type="submit" value="Upload" class="btn btn-primary">
					</div>
			</form>

			<div id="progress" class="progress-bar" role="progressbar" style="width:590px;border:1px solid #ccc;"></div>

			<div id="isian"></div>
			<div id="data2"></div>
			<div id="excel_data" class="mt-5"></div>
		</div>
	</div>
	<!-- ============================================================== -->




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
	</script>
	<?php

	// error_reporting(E_ALL ^ E_NOTICE);
	// ini_set('display_errors', 'Off');
	if (isset($_POST['upload'])) {
		date_default_timezone_set('Asia/Jakarta');
		require('../Excel/spreadsheet-reader-master/php-excel-reader/excel_reader2.php');
		require('../Excel/spreadsheet-reader-master/SpreadsheetReader.php');

		$target_dir = "../temp/" . basename($_FILES['ambil']['name']);
		move_uploaded_file($_FILES['ambil']['tmp_name'], $target_dir);
		$Reader = new SpreadsheetReader($target_dir);
		$total_rows = $_POST['row'];
		$f = 0;
		$error = [];
		$current_percent = 0;
		foreach ($Reader as $Key => $r) {
			$f++;
			if ($Key == 0 && $r[0] == 'Periode' || $Key == 0 && $r[0] == 'periode' || $Key == 0 && $r[0] == 'PERIODE') {
				continue;
			} elseif ($Key == 0 && $r[0] != 'Periode' || $Key == 0 && $r[0] != 'periode' || $Key == 0 && $r[0] != 'PERIODE') {
				$error = ['periode' => $r[0]];
				break;
			} elseif ($Key == 1) {
				continue;
			} elseif (strlen($r[2]) > 5) {
				$error[] = ['unit' => $r[2]];
			} elseif (strlen($r[3]) > 1) {
				$error[] = ['kadvel' => $r[3]];
			} elseif (strlen($r[4]) > 4) {
				$error[] = ['blok' => $r[4]];
			} else {
				//if ($Key < 1 ) continue;	
				// print_r(strlen($r[2]));
				$tahun 	 = $r[0];
				$periode = $r[1];
				$estate  = $r[2];
				$kadvel	 = $r[3];
				$blok	 = $r[4];
				$tt	 	 = $r[5];
				$luastm  = $r[6];
				$luaspn	 = $r[7];


				$tgl1 = $r[8];
				$pus1 = $r[41];
				$tgl2 = $r[9];
				$pus2 = $r[42];
				$tgl3 = $r[10];
				$pus3 = $r[43];
				$tgl4 = $r[11];
				$pus4 = $r[44];
				$tgl5 = $r[12];
				$pus5 = $r[45];
				$tgl6 = $r[13];
				$pus6 = $r[46];
				$tgl7 = $r[14];
				$pus7 = $r[47];
				$tgl8 = $r[15];
				$pus8 = $r[48];
				$tgl9 = $r[16];
				$pus9 = $r[49];
				$tgl10 = $r[17];
				$pus10 = $r[50];
				$tgl11 = $r[18];
				$pus11 = $r[51];
				$tgl12 = $r[19];
				$pus12 = $r[52];
				$tgl13 = $r[20];
				$pus13 = $r[53];
				$tgl14 = $r[21];
				$pus14 = $r[54];
				$tgl15 = $r[22];
				$pus15 = $r[55];
				$tgl16 = $r[23];
				$pus16 = $r[56];
				$tgl17 = $r[24];
				$pus17 = $r[57];
				$tgl18 = $r[25];
				$pus18 = $r[58];
				$tgl19 = $r[26];
				$pus19 = $r[59];
				$tgl20 = $r[27];
				$pus20 = $r[60];
				$tgl21 = $r[28];
				$pus21 = $r[61];
				$tgl22 = $r[29];
				$pus22 = $r[62];
				$tgl23 = $r[30];
				$pus23 = $r[63];
				$tgl24 = $r[31];
				$pus24 = $r[64];
				$tgl25 = $r[32];
				$pus25 = $r[65];
				$tgl26 = $r[33];
				$pus26 = $r[66];
				$tgl27 = $r[34];
				$pus27 = $r[67];
				$tgl28 = $r[35];
				$pus28 = $r[68];
				$tgl29 = $r[36];
				$pus29 = $r[69];
				$tgl30 = $r[37];
				$pus30 = $r[70];
				$tgl31 = $r[38];
				$pus31 = $r[71];
				$total = $r[39];



				if (substr($estate, 0, 4) == 'AREA') {
					$result = mysqli_query($conn, "select * from db_monitoring_upload where tahun='$tahun' and periode='$periode' and estate='$estate' and id_menu='4' and ket='HARIAN' and user='$fullname' ");
					if (mysqli_num_rows($result) > 0) {
						mysqli_query($conn, "update db_monitoring_upload set " . $ptg1 . "='$last_upload' where tahun='$tahun' and periode='$periode' and estate='$estate' and id_menu='4' and ket='HARIAN' and user='$fullname' ");
					} else {
						mysqli_query($conn, "INSERT INTO db_monitoring_upload (tahun, periode, estate,user, id_menu, detail_menu, ket, $ptg1) VALUES 
					('$tahun', '$periode', '$estate','$fullname','4','HARVESTING', 'HARIAN', '$last_upload' );");
					}
				}

				//if(strlen($blok)==4){	
				$percent = 1 + intval(($Key + 1) / $total_rows * 100) . "%";
				echo '<script language="javascript">
			document.getElementById("isian").innerHTML="Row : ' . number_format(($Key + 1), 0, ",", ".") . '";
			document.getElementById("data2").innerHTML="File : ' . basename($_FILES['ambil']['name']) . '";
			</script>';

				$idunit = mysqli_query($conn, "select * from db_region where nama_region='$estate' ");
				while ($row2 = mysqli_fetch_array($idunit)) {
					$id_ar = $row2['ar'];
					$id_rg = $row2['rg'];
					$id_lk = $row2['lokasi'];
					$status = $row2['reg'];
				}

				if (strlen($tahun) == 4) {
					$result = mysqli_query($conn, "select * from db_pusingan_blok where tahun='$tahun' and periode='$periode' and estate='$estate' and blok='$blok' and id_detail='LUAS' ");
					if (mysqli_num_rows($result) > 0) {
						mysqli_query($conn, "update db_pusingan_blok set status='$status',kadvel='$kadvel',tt='$tt',luastm='$luastm',luaspn='$luaspn',  
					tgl1='$tgl1', tgl2='$tgl2', tgl3='$tgl3', tgl4='$tgl4', tgl5='$tgl5', tgl6='$tgl6',tgl7='$tgl7', tgl8='$tgl8', tgl9='$tgl9', tgl10='$tgl10', 
					tgl11='$tgl11', tgl12='$tgl12', tgl13='$tgl13', tgl14='$tgl14', tgl15='$tgl15', tgl16='$tgl16', tgl17='$tgl17', tgl18='$tgl18', tgl19='$tgl19', tgl20='$tgl20',
					tgl21='$tgl21', tgl22='$tgl22', tgl23='$tgl23', tgl24='$tgl24',tgl25='$tgl25', tgl26='$tgl26', tgl27='$tgl27', tgl28='$tgl28', tgl29='$tgl29', tgl30='$tgl30', 
					tgl31='$tgl31', total='$total', id_area='$id_ar', id_region='$id_rg', id_lokasi='$id_lk' 
					where tahun='$tahun' and periode='$periode' and estate='$estate' and blok='$blok' and id_detail='LUAS' ");

						mysqli_query($conn, "update db_pusingan_blok set status='$status',kadvel='$kadvel',tt='$tt',luastm='$luastm',luaspn='$luaspn',  
					tgl1='$pus1', tgl2='$pus2', tgl3='$pus3', tgl4='$pus4', tgl5='$pus5', tgl6='$pus6', tgl7='$pus7', tgl8='$pus8', tgl9='$pus9', tgl10='$pus10', 
					tgl11='$pus11', tgl12='$pus12', tgl13='$pus13', tgl14='$pus14', tgl15='$pus15', tgl16='$pus16', tgl17='$pus17', tgl18='$pus18', tgl19='$pus19', tgl20='$pus20',
					tgl21='$pus21', tgl22='$pus22', tgl23='$pus23', tgl24='$pus24',tgl25='$pus25', tgl26='$pus26', tgl27='$pus27', tgl28='$pus28', tgl29='$pus29', tgl30='$pus30', 
					tgl31='$pus31', id_area='$id_ar', id_region='$id_rg', id_lokasi='$id_lk' 
					where tahun='$tahun' and periode='$periode' and estate='$estate' and blok='$blok' and id_detail='PUSP' ");
					} else {
						mysqli_query($conn, "INSERT INTO db_pusingan_blok (tahun,periode,estate,status,id_area,id_region,id_lokasi,kadvel,blok,tt,luastm,luaspn,id_detail,detail,
					tgl1,tgl2,tgl3,tgl4,tgl5,tgl6,tgl7,tgl8,tgl9,tgl10,tgl11,tgl12,tgl13,tgl14,tgl15,tgl16,tgl17,tgl18,tgl19,tgl20,tgl21,tgl22,tgl23,tgl24,tgl25,tgl26,tgl27,tgl28,tgl29,tgl30,tgl31,total) 
					VALUES ('$tahun','$periode','$estate','$status','$id_ar','$id_rg','$id_lk','$kadvel','$blok','$tt','$luastm','$luaspn','LUAS','Pusingan (Luas)',
					'$tgl1', '$tgl2', '$tgl3', '$tgl4', '$tgl5', '$tgl6', '$tgl7', '$tgl8','$tgl9', '$tgl10', '$tgl11', '$tgl12', '$tgl13', '$tgl14', '$tgl15', 
					'$tgl16', '$tgl17', '$tgl18','$tgl19', '$tgl20', '$tgl21', '$tgl22', '$tgl23', '$tgl24', '$tgl25', '$tgl26', '$tgl27', '$tgl28','$tgl29', '$tgl30','$tgl31','$total' );");


						mysqli_query($conn, "INSERT INTO db_pusingan_blok (tahun,periode,estate,status,id_area,id_region,id_lokasi,kadvel,blok,tt,luastm,luaspn,id_detail,detail,
					tgl1,tgl2,tgl3,tgl4,tgl5,tgl6,tgl7,tgl8,tgl9,tgl10,tgl11,tgl12,tgl13,tgl14,tgl15,tgl16,tgl17,tgl18,tgl19,tgl20,tgl21,tgl22,tgl23,tgl24,tgl25,tgl26,tgl27,tgl28,tgl29,tgl30,tgl31) 
					VALUES ('$tahun','$periode','$estate','$status','$id_ar','$id_rg','$id_lk','$kadvel','$blok','$tt','$luastm','$luaspn','PUSP','Pusingan (Hari)',
					'$pus1', '$pus2', '$pus3', '$pus4', '$pus5', '$pus6', '$pus7', '$pus8','$pus9', '$pus10', '$pus11', '$pus12', '$pus13', '$pus14', '$pus15', 
					'$pus16', '$pus17', '$pus18','$pus19', '$pus20', '$pus21', '$pus22', '$pus23', '$pus24', '$pus25', '$pus26', '$pus27', '$pus28','$pus29', '$pus30','$pus31' );");
					}
				}
			}
			echo $total_rows;
			$current_percent = round(($Key + 1) / $total_rows * 100);
			echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:' . $current_percent . '%;; height:25px; background-color:#006;\">100%</div>";</script>';
			// echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:' . $current_percent . '%; height:25px; background-color:#006;\">100%</div>";</script>';
			if ($current_percent == 100) {
				echo '<script language="javascript">alert("Proses upload Data Pusingan Panen per Blok [' . number_format(($Key + 1), 0, ",", ".") . ' row] selesai...");</script>';
			}
		}
		// echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:100%; height:25px; background-color:#006;\">100%</div>";</script>';
		// echo '<script language="javascript">alert("Proses upload Data Pusingan Panen per Blok [' . number_format(($Key + 1), 0, ",", ".") . ' row] selesai...");</script>';

	}
	function alert($msg)
	{
		echo "<script type='text/javascript'>alert('$msg');</script>";
	}
	if ($error['periode']) {

		alert("Column A1 bukan Periode");
	} elseif ($error) {

	?>
		<div id="error">
			<h4 class="text-center mt-3">DATA GAGAL UPLOAD</h4>
			<table class="table">
				<tr class="text-center">
					<th>NO</th>
					<th>UNIT <mb>
							<p style="color:red; margin-bottom:0; margin-top:5px">tidak boleh lebih dari 5 karakter </p>
					</th>
					<th>KADVEL <mb>
							<p style="color:red; margin-bottom:0; margin-top:5px">tidak boleh lebih dari 1 karakter </p>
					</th>
					<th>BLOK
						<mb>
							<p style="color:red; margin-bottom:0; margin-top:5px">tidak boleh lebih dari 4 karakter </p>
					</th>
				</tr>
				<tbody>
					<?php foreach ($error as $k => $e) {
					?>
						<tr class="text-center">
							<td><?= $k + 1; ?></td>
							<td><?= $e['unit'] ? $e['unit'] : '-';  ?></td>
							<td><?= $e['kadvel'] ? $e['kadvel'] : '-'; ?></td>
							<td><?= $e['blok'] ?  $e['blok'] : '-'; ?></td>
						</tr>
					<?php }
					?>
				</tbody>
			</table>
		</div>
	<?php } ?>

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
					document.getElementById('row').value = sheet_data.length;
					var table_output = '<table class="table-hover table-bordered" width="100%">';
					for (var row = 0; row < sheet_data.length; row++) { //sheet_data.length;
						table_output += '<tr >';
						for (var cell = 0; cell < 7; cell++) { //sheet_data[row].length;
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
					document.getElementById('error').style.display = 'none';
				}
				//excel_file.value = '';
			}
		});
	</script>