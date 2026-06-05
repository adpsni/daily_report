<?php include 'index.php';
include 'fungsi.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
   </script>  ';
$time_sekarang = time();
$tahun_sekarang = date("Y");
if (isset($_POST['tgl']) == '') {
	$pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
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
}
$tgl_upload = date("Y-m-d H:i:s");
?>
<script type="text/javascript" src="../Excel/excel-reader-html/xlsx.full.min.js"></script>
<main id="main" class="main">
	<div id="zoom_content">
		<div class="pagetitle">
			<h1>A7. Rainfall</h1>
			<span>
				Save As file Upload sebelumnya dengan extensi xls menjadi xlsx
			</span>
			<nav>
				<ol class="breadcrumb">
				</ol>
			</nav>
		</div><!-- End Page Title -->

		<div class="row">
			<div class="col-lg-12">
				<form class="row g-2" name="form_upload" id="form_upload" action="<?php echo $_SERVER['REQUEST_URI'] ?>" onSubmit="return validateForm()" method="post" enctype="multipart/form-data">
					<div class="col-md-5">
						<div class="input-group">
							<input type="file" id="ambil" name="ambil" class="form-control" aria-describedby="inputGroupPrepend2">
						</div>
					</div>
					<input type="hidden" id="tahun" name="tahun" value="">
					<input type="hidden" id="periode" name="periode" value="">
					<input type="hidden" id="ket" name="ket" value="">
					<input type="hidden" id="row" name="row" value="">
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
			</div>
		</div>
		<br>
		<!-- ============================================================== -->
		<div id="progress" class="progress-bar" role="progressbar" style="width:590px;border:1px solid #ccc;"></div>
		<div id="isian"></div>
		<div id="isian2"></div>
		<div id="data2"></div>
		<div id="excel_data" class="mt-5"></div>
	</div>
</main>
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
// require('../Excel/spreadsheet-reader-master/php-excel-reader/excel_reader2.php');
require('../Excel/spreadsheet-reader-master/SpreadsheetReader.php');
if (isset($_POST['upload'])) {

	$target = "../temp/" . basename($_FILES['ambil']['name']);
	move_uploaded_file($_FILES['ambil']['tmp_name'], $target);
	$Reader = new SpreadsheetReader($target);
	$tahun = $_POST['tahun'];
	$periode = $_POST['periode'];
	$ket = $_POST['ket'];
	$total_rows = $_POST['row'];
	// $db_monitoring_upload = mysqli_query($conn, "SELECT * from db_monitoring_upload where tahun='$tahun' and periode='$periode' and id_menu='2A-F' and ket='HARIAN' and user='$fullname' ");
	// $master_unit = mysqli_query($conn_master, "SELECT * from master_unit_usaha where tahun='$tahun_sekarang' and kelompok='Estate' and status='Y'");

	// $data_region = [];
	// while ($row = mysqli_fetch_assoc($master_unit)) {
	// 	$data_region[] = $row;
	// }
	$processed_regs = [];
	$f = 0;
	$error = [];
	$current_percent = 0;
	foreach ($Reader as $Key => $r) {
		$f++;
		if ($Key == 0) {
			continue;
		} elseif ($r[37] == 1) {

			$tahun      = $r[0];
			$periode = $r[1];
			$estate  = $r[2];
			$detail     = $r[3];
			$ket     = $r[4];

			$tgl1 = $r[5];
			$tgl2 = $r[6];
			$tgl3 = $r[7];
			$tgl4 = $r[8];
			$tgl5 = $r[9];
			$tgl6 = $r[10];
			$tgl7 = $r[11];
			$tgl8 = $r[12];
			$tgl9 = $r[13];
			$tgl10 = $r[14];
			$tgl11 = $r[15];
			$tgl12 = $r[16];
			$tgl13 = $r[17];
			$tgl14 = $r[18];
			$tgl15 = $r[19];
			$tgl16 = $r[20];
			$tgl17 = $r[21];
			$tgl18 = $r[22];
			$tgl19 = $r[23];
			$tgl20 = $r[24];
			$tgl21 = $r[25];
			$tgl22 = $r[26];
			$tgl23 = $r[27];
			$tgl24 = $r[28];
			$tgl25 = $r[29];
			$tgl26 = $r[30];
			$tgl27 = $r[31];
			$tgl28 = $r[32];
			$tgl29 = $r[33];
			$tgl30 = $r[34];
			$tgl31 = $r[35];
			$total = $r[36];

			if (substr($estate, 0, 3) == 'REG') {
				$unique_key = $tahun . '-' . $periode . '-' . $estate;
				if (in_array($unique_key, $processed_regs)) {
					continue; // sudah diproses kombinasi ini, skip
				} else {
					$processed_regs[] = $unique_key;

					$result = mysqli_query($conn, "SELECT * FROM db_monitoring_upload WHERE tahun='$tahun' AND periode='$periode' AND estate='$estate' AND id_menu='2A-G' ");

					if (mysqli_num_rows($result) > 0) {
						mysqli_query($conn, "UPDATE db_monitoring_upload SET $ptg1='$tgl_upload', user='$fullname' WHERE tahun='$tahun' AND periode='$periode' AND estate='$estate' AND id_menu='2A-G' ");
					} else {
						mysqli_query($conn, "INSERT INTO db_monitoring_upload (tahun, periode, estate, user, id_menu, detail_menu, $ptg1) VALUES ('$tahun', '$periode', '$estate','$fullname','2A-G','RAINFALL', '$tgl_upload');");
					}
				}
			}




			if ($ket == 'Area') {
				$hari_hujan = mysqli_query($conn, "select * from db_curah_hujan where tahun='$tahun' and periode='$periode' and estate='$estate' and ket='Area' and  detail='Hari Hujan' ");
				if (mysqli_num_rows($hari_hujan) > 0) {
					mysqli_query($conn, "update db_curah_hujan set tgl1='$tgl1', tgl2='$tgl2',tgl3='$tgl3', tgl4='$tgl4',tgl5='$tgl5', tgl6='$tgl6',tgl7='$tgl7', tgl8='$tgl8',
	tgl9='$tgl9', tgl10='$tgl10', tgl11='$tgl11', tgl12='$tgl12', tgl13='$tgl13', tgl14='$tgl14', tgl15='$tgl15', tgl16='$tgl16', tgl17='$tgl17', tgl18='$tgl18', tgl19='$tgl19',
	tgl20='$tgl20',tgl21='$tgl21',tgl22='$tgl22',tgl23='$tgl23',tgl24='$tgl24',tgl25='$tgl25',tgl26='$tgl26',tgl27='$tgl27',tgl28='$tgl28',tgl29='$tgl29',tgl30='$tgl30',
	tgl31='$tgl31' where tahun='$tahun' and periode='$periode' and estate='$estate' and ket='Area' and detail='Hari Hujan' ");
				} else {
					mysqli_query($conn, "INSERT INTO db_curah_hujan (tahun,periode,estate,ket,id_detail,detail) VALUES ('$tahun', '$periode', '$estate','Area','HHJN','Hari Hujan' );");
				}
			}

			$result = mysqli_query($conn, "select * from db_curah_hujan where tahun='$tahun' and periode='$periode' and estate='$estate' and detail='$detail' ");
			if (mysqli_num_rows($result) > 0) {
				mysqli_query($conn, "update db_curah_hujan set tgl1='$tgl1', tgl2='$tgl2',tgl3='$tgl3', tgl4='$tgl4',tgl5='$tgl5', tgl6='$tgl6',tgl7='$tgl7', tgl8='$tgl8',
	tgl9='$tgl9', tgl10='$tgl10', tgl11='$tgl11', tgl12='$tgl12', tgl13='$tgl13', tgl14='$tgl14', tgl15='$tgl15', tgl16='$tgl16', tgl17='$tgl17', tgl18='$tgl18', tgl19='$tgl19',
	tgl20='$tgl20',tgl21='$tgl21',tgl22='$tgl22',tgl23='$tgl23',tgl24='$tgl24',tgl25='$tgl25',tgl26='$tgl26',tgl27='$tgl27',tgl28='$tgl28',tgl29='$tgl29',tgl30='$tgl30',
	tgl31='$tgl31',total='$total' where tahun='$tahun' and periode='$periode' and estate='$estate' and ket='$ket' and detail='$detail' ");
			} else {
				mysqli_query($conn, "INSERT INTO db_curah_hujan (tahun,periode,estate,ket,id_detail,detail,tgl1,tgl2,tgl3,tgl4,tgl5,tgl6,tgl7,tgl8,tgl9,tgl10,
						tgl11,tgl12,tgl13,tgl14,tgl15,tgl16,tgl17,tgl18,tgl19,tgl20,tgl21,tgl22,tgl23,tgl24,tgl25, 
						tgl26,tgl27,tgl28,tgl29,tgl30,tgl31, total) VALUES ('$tahun', '$periode', '$estate','$ket','CHJN', '$detail', 
						'$tgl1', '$tgl2', '$tgl3', '$tgl4', '$tgl5', '$tgl6', '$tgl7', '$tgl8','$tgl9', '$tgl10',
						'$tgl11', '$tgl12', '$tgl13', '$tgl14', '$tgl15', '$tgl16', '$tgl17', '$tgl18','$tgl19', '$tgl20',
						'$tgl21', '$tgl22', '$tgl23', '$tgl24', '$tgl25', '$tgl26', '$tgl27', '$tgl28','$tgl29', '$tgl30','$tgl31','$total' );");

				// flush();
				// sleep(1);
			}
			$percent = 1 + intval($Key / $total_rows * 100) . "%";
			echo '<script language="javascript">
        document.getElementById("progress").innerHTML="<div style=\"width: ' . $percent . '; height:25px; background-color:#006;\">' . $percent . '</div>";
		document.getElementById("isian").innerHTML="Row : ' . number_format($Key, 0, ",", ".") . '";
		document.getElementById("data2").innerHTML="File : ' . basename($_FILES['ambil']['name']) . '";
        </script>';
		}
	}

	//replace hari hujan
	$udt = 0;
	$rl = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$tahun' and id_detail='HHJN' and ket='Area' ");
	while ($r = mysqli_fetch_array($rl)) {
		$b = $r['periode'];
		$et = $r['estate'];
		$udt++;

		for ($t = 1; $t <= 31; $t++) {
			$tgl = 'tgl' . $t;
			$percent = intval($udt / mysqli_num_rows($rl) * 100) . "%";
			echo '<script language="javascript">
document.getElementById("progress").innerHTML="<div style=\"width: ' . $percent . '; height:25px; background-color:#006;\">' . $percent . '</div>";
document.getElementById("isian").innerHTML="Hari Hujan : ' . $b . ' | ' . $tgl . '";</script>';
			$hr = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_curah_hujan where tahun='$tahun' and periode='$b' and estate='$et' and id_detail='HHJN' ");
			while ($cr = mysqli_fetch_array($hr)) {
				if ($cr['tgl'] > 0) {
					mysqli_query($conn, "update db_curah_hujan set " . $tgl . "='1' where tahun='$tahun' and periode='$b' and estate='$et' and id_detail='HHJN' ");
				}
			}
		}
	}


	echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:100%; height:25px; background-color:#006;\">100%</div>";</script>';
	echo '<script language="javascript">document.getElementById("isian").innerHTML="Clear....";</script>';
	echo '<script language="javascript">alert("Proses upload Data [Curah Hujan] selesai...");</script>';
} //$_POST['upload'] 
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
<script type="text/javascript">
	const excel_file = document.getElementById('ambil');
	//var hasil = document.getElementById('example2');

	excel_file.addEventListener('change', (event) => {

		if (!['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel'].includes(event.target.files[0].type)) {
			document.getElementById('excel_data').innerHTML = '<div class="alert alert-danger">Only .xlsx or .xls file format are allowed</div>';
			excel_file.value = '';
			return false;
		}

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
				for (var row = 0; row < sheet_data.length; row++) {
					table_output += '<tr >';
					for (var cell = 0; cell < 4; cell++) {
						if (row == 1) {
							console.log(sheet_data[row][0]);
							document.getElementById('tahun').value = sheet_data[row][0];
							document.getElementById('periode').value = sheet_data[row][1];
							document.getElementById('ket').value = sheet_data[row][3];
						}
						if (row == 0) {
							table_output += '<th>' + sheet_data[row][cell] + '</th>';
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