<?php include 'index.php';
include 'fungsi.php'; //include 'footer.php'; include 'conn.php'; 
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
   </script>  ';
$time_sekarang = time();
$last_upload = date("Y-m-d H:i:s", time());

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
} ?>

<main id="main" class="main">
	<div class="pagetitle">
		<h1>A8. Lap Harian Traksi</h1>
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
	<div id="data2"></div>
	</div>
	</div>
	<script type="text/javascript">
		function validateForm() {
			function hasExtension(inputID, exts) {
				var fileName = document.getElementById(inputID).value;
				return (new RegExp('(' + exts.join('|').replace(/\./g, '\\.') + ')$')).test(fileName);
			}

			if (!hasExtension('ambil', ['.xls'])) {
				alert("Hanya file XLS (Excel 2003) yang diijinkan.");
				return false;
			}
		}
	</script>

	<?php
	require('../Excel/spreadsheet-reader-master/php-excel-reader/excel_reader2.php');
	require('../Excel/spreadsheet-reader-master/SpreadsheetReader.php');
	if (isset($_POST['upload'])) {

		$target = "../temp/" . basename($_FILES['ambil']['name']);
		move_uploaded_file($_FILES['ambil']['tmp_name'], $target);
		$data = new Spreadsheet_Excel_Reader($target, false);
		$baris = $data->rowcount($sheet_index = 0);
		for ($i = 2; $i <= $baris; $i++) {
			$upl  = $data->val($i, 'C');
			if (strlen($upl) > 0) {
				$k = $i - 1;
				$percent = 1 + intval($k / $baris * 100) . "%";
				echo '<script language="javascript">
        document.getElementById("progress").innerHTML="<div style=\"width: ' . $percent . '; height:25px; background-color:#006;\">' . $percent . '</div>";
		document.getElementById("isian").innerHTML="Row : ' . number_format($k, 0, ",", ".") . '";
		document.getElementById("data2").innerHTML="File : ' . basename($_FILES['ambil']['name']) . '";
        </script>';


				$tahun = $data->val($i, 'A');
				$periode = $data->val($i, 'B');
				$traksi  = $data->val($i, 'C');
				$status	 = $data->val($i, 'D');
				$detail	 = $data->val($i, 'E');
				$ket	 = $data->val($i, 'F');
				$target_harian	 = $data->val($i, 'G');

				$tgl1 = koma_titik($data->val($i, 'H'));
				$tgl2 = koma_titik($data->val($i, 'I'));
				$tgl3 = koma_titik($data->val($i, 'J'));
				$tgl4 = koma_titik($data->val($i, 'K'));
				$tgl5 = koma_titik($data->val($i, 'L'));
				$tgl6 = koma_titik($data->val($i, 'M'));
				$tgl7 = koma_titik($data->val($i, 'N'));
				$tgl8 = koma_titik($data->val($i, 'O'));
				$tgl9 = koma_titik($data->val($i, 'P'));
				$tgl10 = koma_titik($data->val($i, 'Q'));
				$tgl11 = koma_titik($data->val($i, 'R'));
				$tgl12 = koma_titik($data->val($i, 'S'));
				$tgl13 = koma_titik($data->val($i, 'T'));
				$tgl14 = koma_titik($data->val($i, 'U'));
				$tgl15 = koma_titik($data->val($i, 'V'));
				$tgl16 = koma_titik($data->val($i, 'W'));
				$tgl17 = koma_titik($data->val($i, 'X'));
				$tgl18 = koma_titik($data->val($i, 'Y'));
				$tgl19 = koma_titik($data->val($i, 'Z'));
				$tgl20 = koma_titik($data->val($i, 'AA'));
				$tgl21 = koma_titik($data->val($i, 'AB'));
				$tgl22 = koma_titik($data->val($i, 'AC'));
				$tgl23 = koma_titik($data->val($i, 'AD'));
				$tgl24 = koma_titik($data->val($i, 'AE'));
				$tgl25 = koma_titik($data->val($i, 'AF'));
				$tgl26 = koma_titik($data->val($i, 'AG'));
				$tgl27 = koma_titik($data->val($i, 'AH'));
				$tgl28 = koma_titik($data->val($i, 'AI'));
				$tgl29 = koma_titik($data->val($i, 'AJ'));
				$tgl30 = koma_titik($data->val($i, 'AK'));
				$tgl31 = koma_titik($data->val($i, 'AL'));

				//----------------------------------------------  
				//Update Monitoring Upload 
				//	1."FFB PRODUCTION"
				//	2."MILL PROCESS"
				//	3."MILL EXTRACTION" 
				//	4."HARVESTING"
				//	5."FFB QUALITY" 
				//	6."RAINFALL"
				//	7."TRACTION" 

				$idunit = mysqli_query($conn, "select * from db_region where nama_region='$traksi' ");
				while ($row2 = mysqli_fetch_array($idunit)) {
					$id_area = $row2['ar'];
					$id_region = $row2['rg'];
					$id_lokasi = $row2['lokasi'];
				}
				$dtl = mysqli_query($conn, "select * from db_menu_detail where sub_menu='$detail' ");
				while ($rw = mysqli_fetch_array($dtl)) {
					$id_detail = $rw['id_detail'];
				}

				//if(substr($estate,0,4)=='AREA'){
				$result = mysqli_query($conn, "select * from db_monitoring_upload where tahun='$tahun' and periode='$periode' and id_menu='7' and ket='HARIAN' and user='$fullname' ");
				if (mysqli_num_rows($result) > 0) {
					mysqli_query($conn, "update db_monitoring_upload set traksi='$traksi', " . $ptg1 . "='$last_upload' where tahun='$tahun' and periode='$periode' and id_menu='7' and ket='HARIAN' and user='$fullname' ");
				} else {
					mysqli_query($conn, "INSERT INTO db_monitoring_upload (tahun, periode, estate, user, id_menu, detail_menu, ket, $ptg1) VALUES 
		('$tahun', '$periode', '$traksi', '$fullname', '7', 'TRACTION', 'HARIAN' '$last_upload' );");
				} //}
				//----------------------------------------------

				$result = mysqli_query($conn, "select * from db_trs_harian where tahun='$tahun' and periode='$periode' and traksi='$traksi' and status='$status' and ket='$ket' and detail='$detail' ");
				if (mysqli_num_rows($result) > 0) {
					if ($detail <> 'ANGKUT TBS INTERNAL' or $detail <> 'ANGKUT TBS EKSTERNAL') {
						mysqli_query($conn, "update db_trs_harian set target_harian='$target_harian', tgl1='$tgl1', tgl2='$tgl2',tgl3='$tgl3', tgl4='$tgl4',tgl5='$tgl5', 
		tgl6='$tgl6',tgl7='$tgl7', tgl8='$tgl8',tgl9='$tgl9', tgl10='$tgl10', tgl11='$tgl11', tgl12='$tgl12', tgl13='$tgl13', tgl14='$tgl14', 
		tgl15='$tgl15', tgl16='$tgl16', tgl17='$tgl17', tgl18='$tgl18', tgl19='$tgl19',tgl20='$tgl20',tgl21='$tgl21',tgl22='$tgl22',
		tgl23='$tgl23',tgl24='$tgl24',tgl25='$tgl25',tgl26='$tgl26',tgl27='$tgl27',tgl28='$tgl28',tgl29='$tgl29',tgl30='$tgl30',tgl31='$tgl31',
		id_area='$id_area',id_region='$id_region',id_lokasi='$id_lokasi',id_detail='$id_detail'
		where tahun='$tahun' and periode='$periode' and traksi='$traksi' and status='$status' and ket='$ket' and detail='$detail' ");
					}
				} else {
					if ($detail <> 'ANGKUT TBS INTERNAL' or $detail <> 'ANGKUT TBS EKSTERNAL') {
						mysqli_query($conn, "INSERT INTO db_trs_harian (tahun,periode,traksi,id_area,id_region,id_lokasi,status,ket,id_detail,detail,
						target_harian,tgl1,tgl2,tgl3,tgl4,tgl5,tgl6,tgl7,tgl8,tgl9,tgl10,tgl11,tgl12,tgl13,tgl14,tgl15,tgl16,tgl17,
						tgl18,tgl19,tgl20,tgl21,tgl22,tgl23,tgl24,tgl25,tgl26,tgl27,tgl28,tgl29,tgl30,tgl31) 
						VALUES ('$tahun', '$periode', '$traksi','$id_area','$id_region','$id_lokasi', '$status', '$ket', '$id_detail', '$detail', '$target_harian',
						'$tgl1', '$tgl2', '$tgl3', '$tgl4', '$tgl5', '$tgl6', '$tgl7', '$tgl8','$tgl9', '$tgl10',
						'$tgl11', '$tgl12', '$tgl13', '$tgl14', '$tgl15', '$tgl16', '$tgl17', '$tgl18','$tgl19', '$tgl20',
						'$tgl21', '$tgl22', '$tgl23', '$tgl24', '$tgl25', '$tgl26', '$tgl27', '$tgl28','$tgl29', '$tgl30', '$tgl31' );");
					}

					flush();
					sleep(1);
				}
			} //$Up_Zero
		} // for
		unlink($target);
		echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:100%; height:25px; background-color:#006;\">100%</div>";</script>';
		echo '<script language="javascript">alert("Proses upload Data [Traksi Harian] selesai...");</script>';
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