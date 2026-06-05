<?php include 'index.php';
include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
   </script>  ';
$time_sekarang = time();
$now = date("d-m-Y", strtotime("-1 days", $time_sekarang));
$tahun_sekarang = date("Y");
$tgl_upload = date("Y-m-d H:i:s", strtotime("-1 days", $time_sekarang));

$thn1 = substr($now, 6, 4);
$thn2 = $thn1 - 1;
$bln1 = max(1, date('n') - 1);


$bi = 'b' . $bln1;
?>
<main id="main" class="main">
	<div id="zoom_content">
		<div class="pagetitle">
			<h1>B2. Budget & Sensus Produksi Harian (Setahun)</h1>
			<nav>
				<ol class="breadcrumb">
				</ol>
			</nav>
		</div><!-- End Page Title -->
		<script type="text/javascript" src="../Excel/excel-reader-html/xlsx.full.min.js"></script>

		<div class="row">
			<div class="col-lg-12">
				<form class="row g-2" name="form_upload" id="form_upload" action="<?php echo $_SERVER['REQUEST_URI'] ?>" onSubmit="return validateForm()" method="post" enctype="multipart/form-data" data-toggle="validator">
					<div class="col-md-5">
						<div class="input-group">
							<input type="file" id="ambil" name="ambil" class="form-control" accept=".xlsx" aria-describedby="inputGroupPrepend2">
						</div>
					</div>
					<div class="col-2">
						<input name="upload" type="submit" value="Upload" class="btn btn-primary">
					</div>

					<div class="col-md-5">
						<div class="input-group">
							<input type="hidden" id="tahun" name="tahun" value="">
							<input type="hidden" id="periode" name="periode" value="">
							<input type="hidden" id="estate" name="estate" value="">
							<input type="hidden" id="ket" name="ket" value="">
							<input type="hidden" id="detail" name="detail" value="">
							<input type="hidden" id="status" name="status" value="">
							<input type="hidden" id="row" name="row" value="">
						</div>
					</div>

				</form>
			</div>
		</div>
		<br>
		<!-- ============================================================== -->
		<div id="progress" class="progress-bar" role="progressbar" style="width:590px;border:1px solid #ccc;"></div>

		<div id="isian"></div>
		<div id="data2"></div>
		<div id="excel_data" class="mt-5"></div>

	</div>
</main>
<script>
	$(document).ready(function() {
		var table = $('#Tes').DataTable({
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
			} //,
			// fixedHeader: {
			// 	header: true,
			// 	footer: true
			// }
		});

		//$('#example tr').eq(i).children().eq(4).html(); 

	});
</script>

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
// var_dump($fullname);
// error_reporting(E_ALL ^ E_NOTICE);
// ini_set('display_errors', 'Off');
if (isset($_POST['upload'])) {
	date_default_timezone_set('Asia/Jakarta');
	// require('../Excel/spreadsheet-reader-master/php-excel-reader/excel_reader2.php');
	require('../Excel/spreadsheet-reader-master/SpreadsheetReader.php');

	$target_dir = "../temp/" . basename($_FILES['ambil']['name']);
	move_uploaded_file($_FILES['ambil']['tmp_name'], $target_dir);
	$Reader = new SpreadsheetReader($target_dir);

	// $data = new Spreadsheet_Excel_Reader($target_dir,false);
	// $total_rows = $data->rowcount($sheet_index=0);

	$tahun = $_POST['tahun'];
	$periode = $_POST['periode'];
	$estate = $_POST['estate'];
	$ket = $_POST['ket'];
	$detail = $_POST['detail'];
	$status = $_POST['status'];

	// mysqli_query($conn,"DELETE FROM db_produksi_budget_harian where tahun='$tahun' and periode='$periode' and estate='$estate' and ket='$ket' and detail='$detail' ");

	$db_produksi_budget_harian = mysqli_query($conn, "select * from db_produksi_budget_harian 
		where tahun='$tahun' and periode='$periode' and estate='$estate' and ket='$ket' and detail='$detail' and status='$status' ");

	$db_monitoring_upload = mysqli_query($conn, "SELECT * from db_monitoring_upload_bln where tahun='$tahun' and id_menu='2B-B' and ket='BULANAN' and user='$fullname' ");
	$master_unit = mysqli_query($conn_master, "SELECT * from master_unit_usaha where tahun='$tahun_sekarang' and kelompok='Estate' and status='Y'");
	$data_region = [];
	while ($row = mysqli_fetch_assoc($master_unit)) {
		$data_region[] = $row;
	}
	$processed_regs = [];

	$total_rows = $_POST['row'];
	$current_percent = 0;
	$f = 0;
	$error = [];
	foreach ($Reader as $Key => $r) {
		 $upl  = $r[39]; //24
        if ($upl == 1) {
		$f++;
		$tahun 	 = $r[0];
		$periode = $r[1];
		$estate  = $r[2];
		$ket	 = $r[3];
		$detail	 = $r[4];
		$status	 = $r[5];

		$tgl1 = $r[6];
		$tgl2 = $r[7];
		$tgl3 = $r[8];
		$tgl4 = $r[9];
		$tgl5 = $r[10];
		$tgl6 = $r[11];
		$tgl7 = $r[12];
		$tgl8 = $r[13];
		$tgl9 = $r[14];
		$tgl10 = $r[15];
		$tgl11 = $r[16];
		$tgl12 = $r[17];
		$tgl13 = $r[18];
		$tgl14 = $r[19];
		$tgl15 = $r[20];
		$tgl16 = $r[21];
		$tgl17 = $r[22];
		$tgl18 = $r[23];
		$tgl19 = $r[24];
		$tgl20 = $r[25];
		$tgl21 = $r[26];
		$tgl22 = $r[27];
		$tgl23 = $r[28];
		$tgl24 = $r[29];
		$tgl25 = $r[30];
		$tgl26 = $r[31];
		$tgl27 = $r[32];
		$tgl28 = $r[33];
		$tgl29 = $r[34];
		$tgl30 = $r[35];
		$tgl31 = $r[36];
		$total = $r[37];

		foreach ($data_region as $row) {
			if ($row['nama_unit'] == substr($estate, 0, 4)) {
				$reg = $row['nama_region'];
				if (in_array($reg, $processed_regs)) {
					continue;
				}
				$processed_regs[] = $reg;
				$i = 0;
				$j = 0;
				$k = $db_monitoring_upload->num_rows - 1;
				foreach ($db_monitoring_upload as $kunc => $row2) {
					if ($row2['estate'] == $reg) {
						$j = $i + 1;
					}
					if ($kunc == $k) {
						$up = $j;
					}
				}
				if ($up > 0) {
					mysqli_query($conn, "update db_monitoring_upload_bln set " . $bi . "='$tgl_upload' where tahun='$tahun' and estate='$reg' and id_menu='2B-B' and ket='BULANAN' and user='$fullname'");
				} else {
					mysqli_query($conn, "INSERT INTO db_monitoring_upload_bln (tahun, estate, user, id_menu, detail_menu, ket, $bi) VALUES ('$tahun', '$reg', '$fullname', '2B-B', 'BUDGET TBS INTERNAL', 'BULANAN', '$tgl_upload');");
				}
			}
		}

		$percent = round(($f) / $total_rows * 100) . "%";
		echo '<script language="javascript">
                    document.getElementById("data2").innerHTML="File : ' . basename($_FILES['ambil']['name']) . '";
                </script>';
		$kodeid = mysqli_query($conn, "select * from db_menu_detail where sub_menu='$detail' ");
		if (mysqli_num_rows($kodeid) == 0) {
			$id_detail = '';
		} else {
			while ($row2 = mysqli_fetch_array($kodeid)) {
				$id_detail = $row2['id_detail'];
			}
		}
		$idunit = mysqli_query($conn, "select * from db_region where nama_region='$estate' ");
		while ($row2 = mysqli_fetch_array($idunit)) {
			$id_area = $row2['ar'];
			$id_region = $row2['rg'];
			$id_lokasi = $row2['lokasi'];
			// $status = $row2['reg'];
		}
		if (strlen($tahun) == 4 && substr($estate, 3, 1) == 'E' && $total > 0) {
			mysqli_query($conn, "INSERT INTO db_produksi_budget_harian set 
						tahun='$tahun', periode='$periode', estate='$estate', ket='$ket', detail='$detail',id_detail='$id_detail',
						status='$status',tgl1='$tgl1', tgl2='$tgl2',tgl3='$tgl3', tgl4='$tgl4',tgl5='$tgl5', tgl6='$tgl6',tgl7='$tgl7', tgl8='$tgl8',tgl9='$tgl9', 
						tgl10='$tgl10', tgl11='$tgl11', tgl12='$tgl12', tgl13='$tgl13', tgl14='$tgl14', tgl15='$tgl15', tgl16='$tgl16', tgl17='$tgl17', tgl18='$tgl18', 
						tgl19='$tgl19',tgl20='$tgl20',tgl21='$tgl21',tgl22='$tgl22', tgl23='$tgl23',tgl24='$tgl24',tgl25='$tgl25',tgl26='$tgl26',tgl27='$tgl27',
						tgl28='$tgl28',tgl29='$tgl29',tgl30='$tgl30',tgl31='$tgl31',total='$total', id_area='$id_area', id_region='$id_region', id_lokasi='$id_lokasi'
					ON DUPLICATE KEY UPDATE 
						detail='$detail',
						tgl1='$tgl1', tgl2='$tgl2',tgl3='$tgl3', tgl4='$tgl4',tgl5='$tgl5', tgl6='$tgl6',tgl7='$tgl7', tgl8='$tgl8',tgl9='$tgl9', 
						tgl10='$tgl10', tgl11='$tgl11', tgl12='$tgl12', tgl13='$tgl13', tgl14='$tgl14', tgl15='$tgl15', tgl16='$tgl16', tgl17='$tgl17', tgl18='$tgl18', 
						tgl19='$tgl19',tgl20='$tgl20',tgl21='$tgl21',tgl22='$tgl22', tgl23='$tgl23',tgl24='$tgl24',tgl25='$tgl25',tgl26='$tgl26',tgl27='$tgl27',
						tgl28='$tgl28',tgl29='$tgl29',tgl30='$tgl30',tgl31='$tgl31',total='$total', id_area='$id_area', id_region='$id_region', id_lokasi='$id_lokasi'
					");
			echo '<script language="javascript">
					document.getElementById("isian").innerHTML="Row : ' . number_format($f , 0, ",", ".") . ' Estate : ' . $estate . '";
					</script>';
		}

		$current_percent = round(($f) / $total_rows * 100);
		echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:' . $current_percent . '%; height:25px; background-color:#006;\">' . $current_percent . '%</div>";</script>';
		if ($f == $total_rows) {
			echo '<script language="javascript">alert("Proses upload Data Budget Harian [' . number_format($f , 0, ",", ".") . ' row] selesai...");</script>';
		}
	}
}
}

?>
<div id="error"></div>
<script type="text/javascript">
	const excel_file = document.getElementById('ambil');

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
				var table_output = '<table class="table-hover table-bordered" width="100%">';
				var count = 0; // Counter untuk jumlah baris yang cell[18] == 1

				for (var row = 0; row < sheet_data.length; row++) {

					if (row == 0) {
						// Header
						table_output += '<tr>';
						for (var cell = 0; cell < 16; cell++) {
							table_output += '<th>' + sheet_data[row][cell] + '</th>';
						}
						table_output += '</tr>';
					} else {
						// Cek jika cell 18 bernilai 1
						if (sheet_data[row][39] == 1) {
							count++; // Tambahkan counter

							table_output += '<tr>';
							for (var cell = 0; cell < 16; cell++) {
								table_output += '<td>' + sheet_data[row][cell] + '</td>';
							}
							table_output += '</tr>';

							// Jika ingin ambil tahun pada baris ini
							if (sheet_data[row][0]) {
								document.getElementById('tahun').value = sheet_data[row][0];
							}
						}
					}

				}

				// Set hasil counter ke input
				document.getElementById('row').value = count;

				table_output += '</table>';
				// document.getElementById('excel_data').innerHTML = table_output;
				document.getElementById('error').style.display = 'none';
			}


			//excel_file.value = '';
		}
	});
</script>