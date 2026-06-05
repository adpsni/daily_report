<?php include 'index.php';
include 'fungsi.php';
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
			<h1>B1. Aktual TBS Internal [Extention .xlsx]</h1>
		</div><!-- End Page Title -->
		<span>
			Save As file Upload sebelumnya dengan extensi xls menjadi xlsx
		</span>

		<script type="text/javascript" src="../Excel/excel-reader-html/xlsx.full.min.js"></script>



		<div class="row">
			<div class="col-lg-12">
				<form class="row g-2" name="form_upload" id="form_upload" action="<?php echo $_SERVER['REQUEST_URI'] ?>" onSubmit="return validateForm()" method="post" enctype="multipart/form-data">
					<div class="col-md-5">
						<div class="input-group">
							<input type="file" id="ambil" name="ambil" class="form-control" accept=".xlsx" aria-describedby="inputGroupPrepend2">
							<input type="hidden" id="row" name="row" value="">
							<input type="hidden" id="tahun" name="tahun">
							<div id="hidden_inputs_container">
								<!-- Hidden inputs akan dibuat di sini -->
							</div>
						</div>
					</div>

					<div class="col-2">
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
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (isset($_POST['upload'])) {
		$id_uploads = $_POST['id_detail'];
		$thi = $_POST['tahun'];

		$db_monitoring_upload = mysqli_query($conn, "SELECT * from db_monitoring_upload_bln where tahun='$thi' and id_menu='2B-A' and ket='BULANAN' and user='$fullname' ");
		$master_unit = mysqli_query($conn_master, "SELECT * from master_unit_usaha where tahun='$tahun_sekarang' and kelompok='Estate' and status='Y'");
		$data_region = [];
		while ($row = mysqli_fetch_assoc($master_unit)) {
			$data_region[] = $row;
		}

		$delete_success = false;
		foreach ($id_uploads as $id_upload) {
			if ($id_upload == 'Produksi (Ton)') {
				$delete_success = mysqli_query($conn, "DELETE FROM db_produksi_aktual_bulanan WHERE tahun='$thi' AND ket='Aktual' AND id_detail='PRDT'");
			} elseif ($id_upload == 'Produksi (Janjang)') {
				$delete_success = mysqli_query($conn, "DELETE FROM db_produksi_aktual_bulanan WHERE tahun='$thi' AND ket='Aktual' AND id_detail='PRDJ'");
			}
		}

		if ($delete_success) {
			date_default_timezone_set('Asia/Jakarta');
			// require('../Excel/spreadsheet-reader-master/php-excel-reader/excel_reader2.php');
			require('../Excel/spreadsheet-reader-master/SpreadsheetReader.php');

			$target_dir = "../temp/" . basename($_FILES['ambil']['name']);
			move_uploaded_file($_FILES['ambil']['tmp_name'], $target_dir);
			$Reader = new SpreadsheetReader($target_dir);

			$total_rows = $_POST['row'];
			$current_percent = 0;
			$f = 0;
			$processed_regs = [];
			foreach ($Reader as $Key => $r) {
				$upl	 = $r[19];
				if ($upl == 1) {
					$f++;
					$data = ['tahun' => $r[0]];
					$tahun 	 = $r[0];
					$estate  = $r[1];
					$ket	 = $r[2];
					$detail	 = $r[3];
					$status	 = $r[4];
					$cek	 = $r[19];

					$b1 = $r[5];
					$b2 = $r[6];
					$b3 = $r[7];
					$b4 = $r[8];
					$b5 = $r[9];
					$b6 = $r[10];
					$b7 = $r[11];
					$b8 = $r[12];
					$b9 = $r[13];
					$b10 = $r[14];
					$b11 = $r[15];
					$b12 = $r[16];
					$total = $r[17];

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
								mysqli_query($conn, "update db_monitoring_upload_bln set " . $bi . "='$tgl_upload' where tahun='$tahun' and estate='$reg' and id_menu='2B-A' and ket='BULANAN' and user='$fullname'");
							} else {
								mysqli_query($conn, "INSERT INTO db_monitoring_upload_bln (tahun, estate, user, id_menu, detail_menu, ket, $bi) VALUES ('$tahun', '$reg', '$fullname', '2B-A', 'AKTUAL TBS INTERNAL', 'BULANAN', '$tgl_upload');");
							}
						}
					}

					$idunit = mysqli_query($conn, "select * from db_region where nama_region='$estate' ");
					while ($row2 = mysqli_fetch_array($idunit)) {
						$id_area = $row2['ar'];
						$id_region = $row2['rg'];
						$id_lokasi = $row2['lokasi'];
					}
					$kodeid = mysqli_query($conn, "select * from db_menu_detail where sub_menu='$detail' ");
					if (mysqli_num_rows($kodeid) == 0) {
						$id_detail = '';
					} else {
						while ($row2 = mysqli_fetch_array($kodeid)) {
							$id_detail = $row2['id_detail'];
						}
					}
					// if ($cek == 1) {
					mysqli_query($conn, "INSERT INTO db_produksi_aktual_bulanan set 
					tahun='$tahun', 
					estate='$estate', 
					ket='$ket', 
					id_detail='$id_detail', 
					detail='$detail',
					status='$status', 
					id_area='$id_area', id_region='$id_region', id_lokasi='$id_lokasi',
					b1='$b1',b2='$b2',b3='$b3',b4='$b4',b5='$b5',b6='$b6',b7='$b7',b8='$b8',b9='$b9',b10='$b10',b11='$b11',b12='$b12',total='$total'
					ON DUPLICATE KEY UPDATE 
		                detail='$detail',id_area='$id_area',id_region='$id_region',id_lokasi='$id_lokasi',
					b1='$b1',b2='$b2',b3='$b3',b4='$b4',b5='$b5',b6='$b6',b7='$b7',b8='$b8',b9='$b9',b10='$b10',b11='$b11',b12='$b12',total='$total'
				");
					// }
					$current_percent = round(($Key) / $total_rows * 100);
					echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:' . $current_percent . '%; height:25px; background-color:#006;\">' . $current_percent . '%</div>";</script>';

					echo '<script language="javascript">document.getElementById("data2").innerHTML="Proses upload Data Aktual Produksi Bulanan [' . number_format(($Key), 0, ",", ".") . ' row] selesai...";</script>';
				}
			}
			echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:100%; height:25px; background-color:#006;\">100%</div>";</script>';
		}
	}
}

?>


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
				document.getElementById('row').value = sheet_data.length;
				var table_output = '<table class="table-hover table-bordered" width="100%">';
				for (var row = 0; row < sheet_data.length; row++) {


					table_output += '<tr >';
					for (var cell = 0; cell < 5; cell++) {
						if (row != 0) {
							addHiddenInput(sheet_data[row][3])
							const tahun = document.getElementById('tahun').value = sheet_data[1][0];

						}
						// document.getElementById('periode').value = sheet_data[row][1];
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

	function addHiddenInput(value) {
		// Ambil container tempat menyimpan input tersembunyi
		const container = document.getElementById('hidden_inputs_container');

		// Periksa apakah nilai sudah ada di hidden inputs
		const inputs = document.getElementsByName('id_detail[]');
		const exists = Array.from(inputs).some(input => input.value === value);

		if (!exists) {
			// Jika belum ada, buat elemen hidden input baru
			const newInput = document.createElement('input');
			newInput.type = 'hidden';
			newInput.name = 'id_detail[]';
			newInput.value = value;
			container.appendChild(newInput);
		}
	}
</script>