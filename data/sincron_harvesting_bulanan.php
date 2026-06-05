<?php
include 'index.php';
include 'include.php';
include 'api/oss.php';

function pembagian($a, $b)
{

	if ($a == 0 || $b == 0) {
		$hasil = 0;
	} else {
		$hasil = $a / $b;
	}
	return $hasil;
}

function get_sum_hi($ptg1, $tbl, $pu)
{
	$prhi = 0;
	$long = $tbl->num_rows - 1;
	foreach ($tbl as $kk => $l) {
		if ($l['estate'] == $pu) {
			$prhi += (float)$l[$ptg1];
		}
		if ($kk === $long) {
			$hi = $prhi;
		}
	}

	return $hi;
}

function get_sum_tsdhi($w0, $tbl, $pu)
{

	$lp = 0;
	$a = $tbl->num_rows - 1;
	foreach ($tbl as $b => $pt1) {
		if ($w0 == '01') {
			$tg = (float)$pt1['tgl1'];
		} elseif ($w0 == '02') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'];
		} elseif ($w0 == '03') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'];
		} elseif ($w0 == '04') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'];
		} elseif ($w0 == '05') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'];
		} elseif ($w0 == '06') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'];
		} elseif ($w0 == '07') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'];
		} elseif ($w0 == '08') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'];
		} elseif ($w0 == '09') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'];
		} elseif ($w0 == '10') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'];
		} elseif ($w0 == '11') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'];
		} elseif ($w0 == '12') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'];
		} elseif ($w0 == '13') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'];
		} elseif ($w0 == '14') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'];
		} elseif ($w0 == '15') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'];
		} elseif ($w0 == '16') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'];
		} elseif ($w0 == '17') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'];
		} elseif ($w0 == '18') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'];
		} elseif ($w0 == '19') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'];
		} elseif ($w0 == '20') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'];
		} elseif ($w0 == '21') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'];
		} elseif ($w0 == '22') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'];
		} elseif ($w0 == '23') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'];
		} elseif ($w0 == '24') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'];
		} elseif ($w0 == '25') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'];
		} elseif ($w0 == '26') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'];
		} elseif ($w0 == '27') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'];
		} elseif ($w0 == '28') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'];
		} elseif ($w0 == '29') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'];
		} elseif ($w0 == '30') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'];
		} elseif ($w0 == '31') {
			$tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'] + (float)$pt1['tgl31'];
		}

		if ($pt1['estate'] == $pu) {
			$lp += $tg;
		}
		if ($b == $a) {
			$hasil = $lp;
		}
	}
	return $hasil;
}
function bulan_angka($x)
{
	$x = str_replace("1", "JANUARI", $x);
	$x = str_replace("2", "FEBRUARI", $x);
	$x = str_replace("3", "MARET", $x);
	$x = str_replace("4", "APRIL", $x);
	$x = str_replace("5", "MEI", $x);
	$x = str_replace("6", "JUNI", $x);
	$x = str_replace("7", "JULI", $x);
	$x = str_replace("8", "AGUSTUS", $x);
	$x = str_replace("9", "SEPTEMBER", $x);
	$x = str_replace("10", "OKTOBER", $x);
	$x = str_replace("11", "NOVEMBER", $x);
	$x = str_replace("12", "DESEMBER", $x);
	return $x;
}

$time_sekarang = time();
$skr = date('Y-m-d', strtotime('-0 days', $time_sekarang));
$sekarang = substr($skr, 8, 2);

$tgl = $_GET['tgl'];
if (isset($_GET['bln'])) {
	$bln = $_GET['bln'];
} else {
	$bln = '';
}
if (isset($_GET['thn'])) {
	$thn1 = $_GET['thn'];
} else {
	$thn1 = substr($skr, 0, 4);
}
if (substr(substr($skr, 5, 2), 0, 1) == 0) {
	$bulan = substr(substr($skr, 5, 2), 1);
} else {
	$bulan = substr($skr, 5, 2);
}
if (isset($_GET['bln'])) {
	$bln1 = $bln;
} else {
	$bln1 = $bulan;
}
if ($bln1 == 10) {
	$periode = 'OKTOBER';
} elseif ($bln1 == 11) {
	$periode = 'NOVEMBER';
} elseif ($bln1 == 12) {
	$periode = 'DESEMBER';
} else {
	$periode = bulan_angka($bln1);
}
?>
<main id="main" class="main">
	<div id="zoom_content">
		<div class="pagetitle">
			<h1>Sincron Harvesting Management Bulanan</h1>

		</div><!-- End Page Title -->

		<div class="row mt-3">
			<div class="col-lg-12">
				<form class="row g-2">

					<div class="col-md-2">
						<div class="input-group">
							<span class="input-group-text" id="inputGroupPrepend2">Bulan</span>
							<select id="bln" name="bln" aria-describedby="inputGroupPrepend2" class="form-control select2bs4" required>
								<option value="<?php echo $bln1 ?>" selected><?php echo $periode ?></option>
								<option value="1" <?php if ($bln1 == 1) {
																		echo 'disabled';
																	} else {
																		echo '';
																	} ?>>JANUARI</option>
								<option value="2" <?php if ($bln1 == 2) {
																		echo 'disabled';
																	} else {
																		echo '';
																	} ?>>FEBRUARI</option>
								<option value="3" <?php if ($bln1 == 3) {
																		echo 'disabled';
																	} else {
																		echo '';
																	} ?>>MARET</option>
								<option value="4" <?php if ($bln1 == 4) {
																		echo 'disabled';
																	} else {
																		echo '';
																	} ?>>APRIL</option>
								<option value="5" <?php if ($bln1 == 5) {
																		echo 'disabled';
																	} else {
																		echo '';
																	} ?>>MEI</option>
								<option value="6" <?php if ($bln1 == 6) {
																		echo 'disabled';
																	} else {
																		echo '';
																	} ?>>JUNI</option>
								<option value="7" <?php if ($bln1 == 7) {
																		echo 'disabled';
																	} else {
																		echo '';
																	} ?>>JULI</option>
								<option value="8" <?php if ($bln1 == 8) {
																		echo 'disabled';
																	} else {
																		echo '';
																	} ?>>AGUSTUS</option>
								<option value="9" <?php if ($bln1 == 9) {
																		echo 'disabled';
																	} else {
																		echo '';
																	} ?>>SEPTEMBER</option>
								<option value="10" <?php if ($bln1 == 10) {
																			echo 'disabled';
																		} else {
																			echo '';
																		} ?>>OKTOBER</option>
								<option value="11" <?php if ($bln1 == 11) {
																			echo 'disabled';
																		} else {
																			echo '';
																		} ?>>NOVEMBER</option>
								<option value="12" <?php if ($bln1 == 12) {
																			echo 'disabled';
																		} else {
																			echo '';
																		} ?>>DESEMBER</option>
							</select>
						</div>
					</div>

					<div class="col-md-2">
						<div class="input-group">
							<span class="input-group-text" id="inputGroupPrepend2">Thn</span>
							<select id="thn" name="thn" aria-describedby="inputGroupPrepend2" class="form-control select2bs4" required>
								<option value="<?php echo $thn1 - 1 ?>"><?php echo $thn1 - 1 ?></option>
								<option value="<?php echo $thn1 ?>" selected><?php echo $thn1 ?></option>
							</select>
						</div>
					</div>


					<div class="col-2">
						<button id="aksi" class="btn btn-primary">Kalkulasi</button>
					</div>
				</form>
			</div>
		</div>
		<br>

		<div id="progress" class="progress-bar" role="progressbar" style="width:800px;height:30px;
				border-radius: 2em; 
				border: 1px solid #089975; 
				box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); 
				padding: 1px; 
				color: white; 
				font-size: 20px; 
				vertical-align: middle"></div>
		<div id="isian"></div>
	</div>
</main>

<?php
// $tahun = $_GET['thn'];
// $bulan = $_GET['bln'];
// $db = 'b' . $bulan;
if (isset($_GET['bln'])) {
	$tahun = $_GET['thn'];
	$bulan = $_GET['bln'];

	$db = 'b' . $bulan;
	$bi = 'b' . (int)$bulan;


	$data_unit = mysqli_query($conn, "SELECT * from db_region where em='DIVISI' and kkr='AKTIF' ");
	$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$tahun' and periode='$bulan' ");
	$q_tgl = mysqli_query($conn, "SELECT COUNT(tgl) AS jml FROM db_tgl WHERE tahun='$tahun' AND periode='$bulan' AND ket=''");
	$row_tgl = mysqli_fetch_assoc($q_tgl);
	$tgl_aktiv = (int) $row_tgl['jml'];
	$htks = mysqli_query($conn, "SELECT * from db_panen where tahun='$tahun' and periode='$bulan' and id_detail='HTKS' ");
	$lspn = mysqli_query($conn, "SELECT * from db_panen where tahun='$tahun' and periode='$bulan' and id_detail='LSPN' ");
	$jjpn = mysqli_query($conn, "SELECT * from db_panen where tahun='$tahun' and periode='$bulan' and id_detail='JJPN' ");
	$spht = mysqli_query($conn, "SELECT * from db_panen_bln where tahun='$tahun' and id_detail='SPHT' ");

	// GET OSS HARIAN
	$month = str_pad($bulan, 2, '0', STR_PAD_LEFT);
	$tgl_hl = "$tahun-$month-01";
	$tgl_hi = date("Y-m-t", strtotime($tgl_hl));
	$data_lhk_harian = lhk_oss('BGA', $tgl_hi, $tgl_hl);
	$tkPanenTersediaHarian = $data_lhk_harian['tk_tersedia'] ?? [];
	$tk_panenHarian = $data_lhk_harian['tk_hadir'] ?? [];
	// GET OSS BULANAN 
	$tgl_hl = $tahun . '-' . $month . '-01';
		$tgl_hi = date("Y-m-t", strtotime($tgl_hl));
	// BULAN + 1
	$date = new DateTime("$tahun-$month-01");
	$tgl_hl_plus = $date->format('Y-m-01');
	$tgl_hi_plus = (clone $date)->modify('+1 month')->format('Y-m-t');
	// ============

	$data_luas_panen = luas_and_puspanen_oss('BGA', $tgl_hi, $tgl_hl);
	$data_lhk = lhk_oss('BGA', $tgl_hi_plus,$tgl_hl_plus);
	$data_taksasi = taksasi_oss('BGA', $tgl_hi_plus, $tgl_hl_plus);
	$data_produksi = produksi_tbs_oss('BGA', $tgl_hi, $tgl_hl);
	$luasPanenAktual = $data_luas_panen['luas_panen_aktual'] ?? [];
	$target_panen = $data_taksasi['luas_panen_taksasi'];
	$pus9 = $data_luas_panen['pus_9'] ?? [];
	$tk_panen = $data_lhk['tk_hadir'] ?? [];
	$tk_panen_tersedia = $data_lhk['tk_tersedia'] ?? [];
	$janjang_panen = $data_lhk['janjang_panen'] ?? [];
	$janjang_kirim = $data_produksi['janjang_kirim'] ?? [];
	$restan_panen = $data_lhk['restan_kg'] ?? [];


	//==============================================================================================================

	// GET KEY ESTE
	// HARIAN
	$indexTKterserdiaHarian = [];
	foreach ($tkPanenTersediaHarian as $rw) {
		$estateKey = $rw['estate'] ?? null;
		if (!$estateKey) continue;
		$indexTKterserdiaHarian[$estateKey][] = $rw;
	}

	$indexTkPanenaHarian = [];
	foreach ($tk_panenHarian as $rw) {
		$estateKey = $rw['estate'] ?? null;
		if (!$estateKey) continue;
		$indexTkPanenaHarian[$estateKey][] = $rw;
	}

	// BULANAN
	// RESTAN
	$indexRestan = [];
	foreach ($restan_panen as $rw) {
		$estateKey = $rw['estate'] ?? null;
		if (!$estateKey) continue;
		$indexRestan[$estateKey][] = $rw;
	}

	// JANJANG_PANEN
	$indexJanjangPanen = [];
	foreach ($janjang_panen as $rw) {
		$estateKey = $rw['estate'] ?? null;
		if (!$estateKey) continue;
		$indexJanjangPanen[$estateKey][] = $rw;
	}

	// JANJANG KIRIM
	$indexJanjangKirim = [];
	foreach ($janjang_kirim as $rw) {
		$estateKey = $rw['estate'] ?? null;
		if (!$estateKey) continue;
		$indexJanjangKirim[$estateKey][] = $rw;
	}

	// TARGET PANEN
	$indexTargetPanen = [];
	foreach ($target_panen as $rw) {
		$estateKey = $rw['estate'] ?? null;
		if (!$estateKey) continue;
		$indexTargetPanen[$estateKey][] = $rw;
	}

	// TK PANEN
	$indexTkPanen = [];
	foreach ($tk_panen as $rw) {
		$estateKey = $rw['estate'] ?? null;
		if (!$estateKey) continue;
		$indexTkPanen[$estateKey][] = $rw;
	}

	// TK PANEN TERSEDIA
	$indexTkPanenTersedia = [];
	foreach ($tk_panen_tersedia as $rw) {
		$estateKey = $rw['estate'] ?? null;
		if (!$estateKey) continue;
		$indexTkPanenTersedia[$estateKey][] = $rw;
	}

	// LUAS PANEN
	$indexLuasPanen = [];
	foreach ($luasPanenAktual as $rw) {
		$estateKey = $rw['estate'] ?? null;
		if (!$estateKey) continue;
		$indexLuasPanen[$estateKey][] = $rw;
	}

	// PUSINGAN PANEN
	$indexPus9 = [];
	foreach ($pus9 as $rw) {
		$estateKey = $rw['estate'] ?? null;
		if (!$estateKey) continue;
		$indexPus9[$estateKey][] = $rw;
	}
	// ==========================
	// TAMPUNG DATA ARRAY ====================
	$data_lspn = []; //done
	$data_htks = []; //done
	$data_rnpn = []; //done
	$data_jjpn = []; //done
	$data_jjkr = []; //done
	$data_pus9 = []; //done
	$data_rstn = []; //done
	$data_tkpn = []; //done
	$data_tkpn_tersedia = []; //done
	$data_TkPanen_Harian = [];
	$data_tkTersedia_harian = [];
	$data_spht = [];


	foreach ($data_unit as $i) {
		$estate = $i['nama_region'];

		// LUAS PANEN
		if (isset($indexLuasPanen[$estate])) {
			$val_lspn = 0;
			foreach ($indexLuasPanen[$estate] as $rw) {

				if ((float) ($rw[$bi] ?? 0) > 0) {
					$val_lspn = $rw[$bi] / $tgl_aktiv;
					$data_lspn[] = [
						'es' => $estate,
						'ar' => $i['ar'],
						'rg' => $i['rg'],
						'lk' => $i['lokasi'],
						'st' => $i['reg'],
						'ts' => round($val_lspn, 0)
					];
				}
			}
		}

		// TARGET PANEN
		if (isset($indexTargetPanen[$estate])) {
			$val_targetPanen = 0;
			foreach ($indexTargetPanen[$estate] as $rw) {
				if ((float) ($rw[$bi] ?? 0) > 0) {
					$val_targetPanen = $rw[$bi] / $tgl_aktiv;
					$data_rnpn[] = [
						'es' => $estate,
						'ar' => $i['ar'],
						'rg' => $i['rg'],
						'lk' => $i['lokasi'],
						'st' => $i['reg'],
						'ts' => round($val_targetPanen, 0)
					];
				}
			}
		}

		// HANCAK ========================
		$hasil = $val_targetPanen - $val_lspn;

		// 🔹 Masukkan ke dalam array hasil
		$data_htks[] = [
			'es' => $estate,
			'ar' => $i['ar'],
			'rg' => $i['rg'],
			'lk' => $i['lokasi'],
			'st' => $i['reg'],
			'js' => round($js, 0),
			'hs' => round($hs, 0),
			'ts' => round($hasil, 0),
		];
		// ==============================================
// var_dump($indexTargetPanen);
		// PUSINGAN
		if (isset($indexPus9[$estate])) {
			$val_pus9 = 0;
			foreach ($indexPus9[$estate] as $rw) {
				if ((float) ($rw[$bi] ?? 0) > 0) {
					$val_pus9 = $rw[$bi];

					$data_pus9[] = [
						'es' => $estate,
						'ar' => $i['ar'],
						'rg' => $i['rg'],
						'lk' => $i['lokasi'],
						'st' => $i['reg'],
						'ts' => round($val_pus9, 0)
					];
				}
			}
		}

		// TK PANEN
		if (isset($indexTkPanen[$estate])) {
			$val_tkpn = 0;
			foreach ($indexTkPanen[$estate] as $rw) {
				if ((float) ($rw[$bi] ?? 0) > 0) {
					$val_tkpn = $rw[$bi] / $tgl_aktiv;
					$data_tkpn[] = [
						'es' => $estate,
						'ar' => $i['ar'],
						'rg' => $i['rg'],
						'lk' => $i['lokasi'],
						'st' => $i['reg'],
						'ts' => round($val_tkpn, 0)
					];
				}
			}
		}

		if (isset($indexTkPanenTersedia[$estate])) {
			$val_tkpn_tersedia = 0;
			foreach ($indexTkPanenTersedia[$estate] as $rw) {
				if ((float) ($rw[$bi] ?? 0) > 0) {
					$val_tkpn_tersedia = $rw[$bi] / $tgl_aktiv;
					$data_tkpn_tersedia[] = [
						'es' => $estate,
						'ar' => $i['ar'],
						'rg' => $i['rg'],
						'lk' => $i['lokasi'],
						'st' => $i['reg'],
						'ts' => round($val_tkpn_tersedia, 0)
					];
				}
			}
		}

		// HARIAN
		if (isset($indexTKterserdiaHarian[$estate])) {
			foreach ($indexTKterserdiaHarian[$estate] as $rw) {

				$item = [
					'es' => $rw['estate'] ?? $estate,
					'ar' => $i['ar'],
					'rg' => $i['rg'],
					'lk' => $i['lokasi'],
					'st' => $i['reg'],
				];

				$total = 0;
				for ($d = 1; $d <= 31; $d++) {
					$key = 'tgl' . $d;
					$val = (float) ($rw[$key] ?? 0);
					$item[$key] = $val;
					$total += $val; // akumulasi total
				}
				$item['total'] = $total;
				$data_tkTersedia_harian[] = $item;
			}
		}

		if (isset($indexTkPanenaHarian[$estate])) {
			foreach ($indexTkPanenaHarian[$estate] as $rw) {

				$item = [
					'es' => $rw['estate'] ?? $estate,
					'ar' => $i['ar'],
					'rg' => $i['rg'],
					'lk' => $i['lokasi'],
					'st' => $i['reg'],
				];

				$total = 0;
				for ($d = 1; $d <= 31; $d++) {
					$key = 'tgl' . $d;
					$val = (float) ($rw[$key] ?? 0);
					$item[$key] = $val;
					$total += $val; // akumulasi total
				}
				$item['total'] = $total;
				$data_TkPanen_Harian[] = $item;
			}
		}
		// BULANAN
		// JANJANG PANEN
		if (isset($indexJanjangPanen[$estate])) {
			$val_Janjang = 0;
			foreach ($indexJanjangPanen[$estate] as $rw) {
				if ((float) ($rw[$bi] ?? 0) > 0) {
					$val_Janjang = $rw[$bi];
					$data_jjpn[] = [
						'es' => $estate,
						'ar' => $i['ar'],
						'rg' => $i['rg'],
						'lk' => $i['lokasi'],
						'st' => $i['reg'],
						'ts' => round($val_Janjang, 0)
					];
				}
			}
		}

		// JANJANG KIRIM
		if (isset($indexJanjangKirim[$estate])) {
			$val_JanjangKirim = 0;
			foreach ($indexJanjangKirim[$estate] as $rw) {
				if ((float) ($rw[$bi] ?? 0) > 0) {
					$val_JanjangKirim = $rw[$bi] / $tgl_aktiv;
					$data_jjkr[] = [
						'es' => $estate,
						'ar' => $i['ar'],
						'rg' => $i['rg'],
						'lk' => $i['lokasi'],
						'st' => $i['reg'],
						'ts' => round($val_JanjangKirim, 0)
					];
				}
			}
		}

		// RESTAN
		if (isset($indexRestan[$estate])) {
			$val_restan = 0;
			foreach ($indexRestan[$estate] as $rw) {
				if ((float) ($rw[$bi] ?? 0) > 0) {
					$val_restan = ($rw[$bi] / $tgl_aktiv) / 1000;
					$data_rstn[] = [
						'es' => $estate,
						'ar' => $i['ar'],
						'rg' => $i['rg'],
						'lk' => $i['lokasi'],
						'st' => $i['reg'],
						'ts' => round($val_restan, 0)
					];
				}
			}
		}
	}

	//=========================================================

	//==============================================================================================================

	foreach ($data_unit as $key => $i) {
		$estate = $i['nama_region'];
		$sph = 0;
		$jpn = 0;
		$luas = 0;
		for ($ns = 1; $ns <= 31; $ns++) {
			$tgl = 'tgl' . $ns;
			foreach ($fr0 as $m => $y) {
				if ($y['tgl'] == $ns) {
					$ml = $y['ket'];
				}
			}
			foreach ($spht as $ky1 => $rw1) {
				if ($rw1['estate'] == $estate && $ml == '' && (float) $rw1[$tgl] > 0) {
					$sph += (float) $rw1[$tgl];
				}
			}
			foreach ($jjpn as $ky2 => $rw2) {
				if ($rw2['estate'] == $estate && $ml == '' && (float) $rw2[$tgl] > 0) {
					$jpn += (float) $rw2[$tgl];
				}
			}
			foreach ($lspn as $ky3 => $rw3) {
				if ($rw3['estate'] == $estate && $ml == '' && (float) $rw3[$tgl] > 0) {
					$luas += (float) $rw3[$tgl];
				}
			}
		}
		if ($sph == 0 || $jpn == 0 || $luas == 0) {
			$sum = 0;
		} else {
			$sum = $jpn / ($luas * $sph);
		}

		$data_spht[] = [
			'es' => $estate,
			'ar' => $i['ar'],
			'rg' => $i['rg'],
			'lk' => $i['lokasi'],
			'st' => $i['reg'],
			'sph' => $sph,
			'jpn' => $jpn,
			'luas' => $luas,
			'akp' => round($sum, 0)
		];
	}
	// HARIAN
	$rows2 = count($data_TkPanen_Harian);
	$t = 0;
	$periode = (int)$bulan;
	foreach ($data_TkPanen_Harian as $key => $v) {
		if ($v['total'] > 0) {
			$t++;
			$pt = intval($t / $jtkpn * 100) . '%';
			echo '<script language="javascript">
			document.getElementById("progress").innerHTML="<div style=\"width: ' . $pt . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px; color: white; font-size: 15px; vertical-align: middle;height:25px; background-color:#006;\">' . $pt . '</div>";   
			document.getElementById("isian").innerHTML="TK Panen: ' . $t . ' dari ' . $jtkpn . ' ";
			</script>';

			//ALTER TABLE db_panen_bln ADD CONSTRAINT unique_db_panen_bln UNIQUE (tahun, estate, ket, id_detail); // SUDAH
			$masuk = mysqli_query($conn, "INSERT INTO db_panen SET tahun='$tahun', periode='$periode', estate='$v[es]', id_area='$v[ar]', id_region='$v[rg]', id_lokasi='$v[lk]', ket='Aktual', id_detail='TKPN', detail='TK Panen', status='$v[st]', tgl1='$v[tgl1]', tgl2='$v[tgl2]', tgl3='$v[tgl3]', tgl4='$v[tgl4]', tgl5='$v[tgl5]', tgl6='$v[tgl6]', tgl7='$v[tgl7]', tgl8='$v[tgl8]', tgl9='$v[tgl9]', tgl10='$v[tgl10]', tgl11='$v[tgl11]', tgl12='$v[tgl12]', tgl13='$v[tgl13]', tgl14='$v[tgl14]', tgl15='$v[tgl15]', tgl16='$v[tgl16]', tgl17='$v[tgl17]', tgl18='$v[tgl18]', tgl19='$v[tgl19]', tgl20='$v[tgl20]', tgl21='$v[tgl21]', tgl22='$v[tgl22]', tgl23='$v[tgl23]', tgl24='$v[tgl24]', tgl25='$v[tgl25]', tgl26='$v[tgl26]', tgl27='$v[tgl27]', tgl28='$v[tgl28]', tgl29='$v[tgl29]', tgl30='$v[tgl30]', tgl31='$v[tgl31]', total='$v[total]'
			ON DUPLICATE KEY UPDATE id_area='$v[ar]', id_region='$v[rg]', id_lokasi='$v[lk]', detail='TK Panen', status='$v[st]', tgl1='$v[tgl1]', tgl2='$v[tgl2]', tgl3='$v[tgl3]', tgl4='$v[tgl4]', tgl5='$v[tgl5]', tgl6='$v[tgl6]', tgl7='$v[tgl7]', tgl8='$v[tgl8]', tgl9='$v[tgl9]', tgl10='$v[tgl10]', tgl11='$v[tgl11]', tgl12='$v[tgl12]', tgl13='$v[tgl13]', tgl14='$v[tgl14]', tgl15='$v[tgl15]', tgl16='$v[tgl16]', tgl17='$v[tgl17]', tgl18='$v[tgl18]', tgl19='$v[tgl19]', tgl20='$v[tgl20]', tgl21='$v[tgl21]', tgl22='$v[tgl22]', tgl23='$v[tgl23]', tgl24='$v[tgl24]', tgl25='$v[tgl25]', tgl26='$v[tgl26]', tgl27='$v[tgl27]', tgl28='$v[tgl28]', tgl29='$v[tgl29]', tgl30='$v[tgl30]', tgl31='$v[tgl31]', total='$v[total]'");
		}
	}
	$rows2 = count($data_tkTersedia_harian);
	$t = 0;
	$periode = (int)$bulan;
	foreach ($data_tkTersedia_harian as $key => $v) {
		if ($v['total'] > 0) {
			$t++;
			$pt = intval($t / $jtkpn * 100) . '%';
			echo '<script language="javascript">
			document.getElementById("progress").innerHTML="<div style=\"width: ' . $pt . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px; color: white; font-size: 15px; vertical-align: middle;height:25px; background-color:#006;\">' . $pt . '</div>";   
			document.getElementById("isian").innerHTML="TK Panen Tersedia: ' . $t . ' dari ' . $jtkpn . ' ";
			</script>';

			//ALTER TABLE db_panen_bln ADD CONSTRAINT unique_db_panen_bln UNIQUE (tahun, estate, ket, id_detail); // SUDAH
			$masuk = mysqli_query($conn, "INSERT INTO db_panen SET tahun='$tahun', periode='$periode', estate='$v[es]', id_area='$v[ar]', id_region='$v[rg]', id_lokasi='$v[lk]', ket='Aktual', id_detail='TKPS', detail='TK Panen Tersedia', status='$v[st]', tgl1='$v[tgl1]', tgl2='$v[tgl2]', tgl3='$v[tgl3]', tgl4='$v[tgl4]', tgl5='$v[tgl5]', tgl6='$v[tgl6]', tgl7='$v[tgl7]', tgl8='$v[tgl8]', tgl9='$v[tgl9]', tgl10='$v[tgl10]', tgl11='$v[tgl11]', tgl12='$v[tgl12]', tgl13='$v[tgl13]', tgl14='$v[tgl14]', tgl15='$v[tgl15]', tgl16='$v[tgl16]', tgl17='$v[tgl17]', tgl18='$v[tgl18]', tgl19='$v[tgl19]', tgl20='$v[tgl20]', tgl21='$v[tgl21]', tgl22='$v[tgl22]', tgl23='$v[tgl23]', tgl24='$v[tgl24]', tgl25='$v[tgl25]', tgl26='$v[tgl26]', tgl27='$v[tgl27]', tgl28='$v[tgl28]', tgl29='$v[tgl29]', tgl30='$v[tgl30]', tgl31='$v[tgl31]', total='$v[total]'
			ON DUPLICATE KEY UPDATE id_area='$v[ar]', id_region='$v[rg]', id_lokasi='$v[lk]', detail='TK Panen Tersedia', status='$v[st]', tgl1='$v[tgl1]', tgl2='$v[tgl2]', tgl3='$v[tgl3]', tgl4='$v[tgl4]', tgl5='$v[tgl5]', tgl6='$v[tgl6]', tgl7='$v[tgl7]', tgl8='$v[tgl8]', tgl9='$v[tgl9]', tgl10='$v[tgl10]', tgl11='$v[tgl11]', tgl12='$v[tgl12]', tgl13='$v[tgl13]', tgl14='$v[tgl14]', tgl15='$v[tgl15]', tgl16='$v[tgl16]', tgl17='$v[tgl17]', tgl18='$v[tgl18]', tgl19='$v[tgl19]', tgl20='$v[tgl20]', tgl21='$v[tgl21]', tgl22='$v[tgl22]', tgl23='$v[tgl23]', tgl24='$v[tgl24]', tgl25='$v[tgl25]', tgl26='$v[tgl26]', tgl27='$v[tgl27]', tgl28='$v[tgl28]', tgl29='$v[tgl29]', tgl30='$v[tgl30]', tgl31='$v[tgl31]', total='$v[total]'");
		}
	}

	// BULANAN ==========================

	$jlspn = count($data_lspn);
	$jhtks = count($data_htks);
	$jrnpn = count($data_rnpn);
	$jjjkr = count($data_jjkr);
	$jjjpn = count($data_jjpn);
	$jpus9 = count($data_pus9);
	$jrstn = count($data_rstn);
	$jtkpn = count($data_tkpn);
	$jspht = count($data_spht);
	//======================= PROSES 1
	//$cek = mysqli_query($conn, "SELECT * from db_panen_bln where tahun='$tahun' and ket='Aktual' and id_detail='LSPN' ");
	$t = 0;
	foreach ($data_lspn as $key => $v) {
		if ($v['ts'] > 0) {
			$t++;
			$pt = intval($t / $jlspn * 100) . '%';
			echo '<script language="javascript">
			document.getElementById("progress").innerHTML="<div style=\"width: ' . $pt . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px; color: white; font-size: 15px; vertical-align: middle;height:25px; background-color:#006;\">' . $pt . '</div>";   
			document.getElementById("isian").innerHTML="Luas Dipanen : ' . $t . ' dari ' . $jlspn . ' ";
			</script>';

			//ALTER TABLE db_panen_bln ADD CONSTRAINT unique_db_panen_bln UNIQUE (tahun, estate, ket, id_detail); // SUDAH
			mysqli_query($conn, "INSERT INTO db_panen_bln set tahun='$tahun', estate='$v[es]', id_area='$v[ar]', id_region='$v[rg]',
			id_lokasi='$v[lk]', ket='Aktual', id_detail='LSPN', detail='Luas Dipanen', status='$v[st]', $db='$v[ts]' 
			ON DUPLICATE KEY UPDATE
			id_area='$v[ar]', id_region='$v[rg]', id_lokasi='$v[lk]', detail='Luas Dipanen', status='$v[st]', $db='$v[ts]'
			");
		}
	}
	// ======================= PROSES 2
	$t = 0;
	foreach ($data_htks as $key => $v) {
		if ($v['ts'] > 0) {
			$t++;
			$pt = intval($t / $jhtks * 100) . '%';
			echo '<script language="javascript">
			document.getElementById("progress").innerHTML="<div style=\"width: ' . $pt . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px; color: white; font-size: 15px; vertical-align: middle;height:25px; background-color:#006;\">' . $pt . '</div>";   
			document.getElementById("isian").innerHTML="Hancak Tidak Tuntas : ' . $t . ' dari ' . $jhtks . ' ";
			</script>';
			mysqli_query($conn, "INSERT INTO db_panen_bln set tahun='$tahun', estate='$v[es]', id_area='$v[ar]', id_region='$v[rg]',
			id_lokasi='$v[lk]', ket='Aktual', id_detail='HTKS', detail='Hancak Tidak Tuntas', status='$v[st]', $db='$v[ts]' 
			ON DUPLICATE KEY UPDATE
			id_area='$v[ar]', id_region='$v[rg]', id_lokasi='$v[lk]', detail='Hancak Tidak Tuntas', status='$v[st]', $db='$v[ts]'
			");
		}
	}
	// ======================= PROSES 3
	$t = 0;
	foreach ($data_rnpn as $key => $v) {
		if ($v['ts'] > 0) {
			$t++;
			$pt = intval($t / $jrnpn * 100) . '%';
			echo '<script language="javascript">
			document.getElementById("progress").innerHTML="<div style=\"width: ' . $pt . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px; color: white; font-size: 15px; vertical-align: middle;height:25px; background-color:#006;\">' . $pt . '</div>";   
			document.getElementById("isian").innerHTML="Rencana Dipanen : ' . $t . ' dari ' . $jrnpn . ' ";
			</script>';
			mysqli_query($conn, "INSERT INTO db_panen_bln set tahun='$tahun', estate='$v[es]', id_area='$v[ar]', id_region='$v[rg]',
			id_lokasi='$v[lk]', ket='Aktual', id_detail='RNPN', detail='Rencana Dipanen', status='$v[st]', $db='$v[ts]' 
			ON DUPLICATE KEY UPDATE
			id_area='$v[ar]', id_region='$v[rg]', id_lokasi='$v[lk]', detail='Rencana Dipanen', status='$v[st]', $db='$v[ts]'
			");
		}
	}
	//======================= PROSES 4 (SUM)
	$t = 0;
	foreach ($data_jjpn as $key => $v) {
		if ($v['ts'] > 0) {
			$t++;
			$pt = intval($t / $jjjpn * 100) . '%';
			echo '<script language="javascript">
			document.getElementById("progress").innerHTML="<div style=\"width: ' . $pt . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px; color: white; font-size: 15px; vertical-align: middle;height:25px; background-color:#006;\">' . $pt . '</div>";   
			document.getElementById("isian").innerHTML="Janjang Panen : ' . $t . ' dari ' . $jjjpn . ' ";
			</script>';
			$masuk = mysqli_query($conn, "INSERT INTO db_panen_bln set tahun='$tahun', estate='$v[es]', id_area='$v[ar]', id_region='$v[rg]',
			id_lokasi='$v[lk]', ket='Aktual', id_detail='JJPN', detail='Janjang Panen', status='$v[st]', $db='$v[ts]' 
			ON DUPLICATE KEY UPDATE
			id_area='$v[ar]', id_region='$v[rg]', id_lokasi='$v[lk]', detail='Janjang Panen', status='$v[st]', $db='$v[ts]'
			");
		}
	}
	//======================= PROSES 5 (SUM)
	$t = 0;
	foreach ($data_jjkr as $key => $v) {
		if ($v['ts'] > 0) {
			$t++;
			$pt = intval($t / $jjjkr * 100) . '%';
			echo '<script language="javascript">
			document.getElementById("progress").innerHTML="<div style=\"width: ' . $pt . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px; color: white; font-size: 15px; vertical-align: middle;height:25px; background-color:#006;\">' . $pt . '</div>";   
			document.getElementById("isian").innerHTML="Janjang Kirim : ' . $t . ' dari ' . $jjjkr . ' ";
			</script>';
			$masuk = mysqli_query($conn, "INSERT INTO db_panen_bln set tahun='$tahun', estate='$v[es]', id_area='$v[ar]', id_region='$v[rg]',
			id_lokasi='$v[lk]', ket='Aktual', id_detail='JJKR', detail='Janjang Kirim', status='$v[st]', $db='$v[ts]' 
			ON DUPLICATE KEY UPDATE
			id_area='$v[ar]', id_region='$v[rg]', id_lokasi='$v[lk]', detail='Janjang Kirim', status='$v[st]', $db='$v[ts]'
			");
		}
	}
	//======================= PROSES 6
	$t = 0;

	mysqli_query($conn, "UPDATE db_panen_bln set $db='' WHERE tahun='$tahun' AND id_detail='PUS9'");
	foreach ($data_pus9 as $key => $v) {
		if ($v['ts'] > 0) {
			$t++;
			$pt = intval($t / $jpus9 * 100) . '%';
			echo '<script language="javascript">
			document.getElementById("progress").innerHTML="<div style=\"width: ' . $pt . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px; color: white; font-size: 15px; vertical-align: middle;height:25px; background-color:#006;\">' . $pt . '</div>";   
			document.getElementById("isian").innerHTML="Pusingan > 9 hari : ' . $t . ' dari ' . $jpus9 . ' ";
			</script>';
			mysqli_query($conn, "INSERT INTO db_panen_bln set tahun='$tahun', estate='$v[es]', id_area='$v[ar]', id_region='$v[rg]',
			id_lokasi='$v[lk]', ket='Aktual', id_detail='PUS9', detail='Pusingan > 9 hari', status='$v[st]', $db='$v[ts]' 
			ON DUPLICATE KEY UPDATE
			id_area='$v[ar]', id_region='$v[rg]', id_lokasi='$v[lk]', detail='Pusingan > 9 hari', status='$v[st]', $db='$v[ts]'
			");
		}
	}
	//======================= PROSES 7
	$t = 0;
	foreach ($data_rstn as $key => $v) {
		if ($v['ts'] > 0) {
			$t++;
			$pt = intval($t / $jrstn * 100) . '%';
			echo '<script language="javascript">
			document.getElementById("progress").innerHTML="<div style=\"width: ' . $pt . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px; color: white; font-size: 15px; vertical-align: middle;height:25px; background-color:#006;\">' . $pt . '</div>";   
			document.getElementById("isian").innerHTML="Restan Ton : ' . $t . ' dari ' . $jrstn . ' ";
			</script>';
			mysqli_query($conn, "INSERT INTO db_panen_bln set tahun='$tahun', estate='$v[es]', id_area='$v[ar]', id_region='$v[rg]',
			id_lokasi='$v[lk]', ket='Aktual', id_detail='RSTN', detail='Restan Ton', status='$v[st]', $db='$v[ts]' 
			ON DUPLICATE KEY UPDATE
			id_area='$v[ar]', id_region='$v[rg]', id_lokasi='$v[lk]', detail='Restan Ton', status='$v[st]', $db='$v[ts]'
			");
		}
	}
	//======================= PROSES 8
	$t = 0;
	foreach ($data_tkpn as $key => $v) {
		if ($v['ts'] > 0) {
			$t++;
			$pt = intval($t / $jtkpn * 100) . '%';
			echo '<script language="javascript">
			document.getElementById("progress").innerHTML="<div style=\"width: ' . $pt . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px; color: white; font-size: 15px; vertical-align: middle;height:25px; background-color:#006;\">' . $pt . '</div>";   
			document.getElementById("isian").innerHTML="TK Panen: ' . $t . ' dari ' . $jtkpn . ' ";
			</script>';

			//ALTER TABLE db_panen_bln ADD CONSTRAINT unique_db_panen_bln UNIQUE (tahun, estate, ket, id_detail); // SUDAH
			$masuk = mysqli_query($conn, "INSERT INTO db_panen_bln set tahun='$tahun', estate='$v[es]', id_area='$v[ar]', id_region='$v[rg]',
			id_lokasi='$v[lk]', ket='Aktual', id_detail='TKPN', detail='TK Panen', status='$v[st]', $db='$v[ts]' 
			ON DUPLICATE KEY UPDATE
			id_area='$v[ar]', id_region='$v[rg]', id_lokasi='$v[lk]', detail='TK Panen', status='$v[st]', $db='$v[ts]'
			");
		}
	}
	//======================= PROSES 8
	$t = 0;
	$rows = count($data_tkpn_tersedia);
	foreach ($data_tkpn_tersedia as $key => $v) {
		if ($v['ts'] > 0) {
			$t++;
			$pt = intval($t / $jtkpn * 100) . '%';
			echo '<script language="javascript">
			document.getElementById("progress").innerHTML="<div style=\"width: ' . $pt . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px; color: white; font-size: 15px; vertical-align: middle;height:25px; background-color:#006;\">' . $pt . '</div>";   
			document.getElementById("isian").innerHTML="TK Panen Tersedia: ' . $t . ' dari ' . $jtkpn . ' ";
			</script>';

			//ALTER TABLE db_panen_bln ADD CONSTRAINT unique_db_panen_bln UNIQUE (tahun, estate, ket, id_detail); // SUDAH
			$masuk = mysqli_query($conn, "INSERT INTO db_panen_bln set tahun='$tahun', estate='$v[es]', id_area='$v[ar]', id_region='$v[rg]',
			id_lokasi='$v[lk]', ket='Aktual', id_detail='TKPS', detail='TK Panen Tersedia', status='$v[st]', $db='$v[ts]' 
			ON DUPLICATE KEY UPDATE
			id_area='$v[ar]', id_region='$v[rg]', id_lokasi='$v[lk]', detail='TK Panen Tersedia', status='$v[st]', $db='$v[ts]'
			");
		}
	}
	// ========================================
	$t = 0;
	foreach ($data_spht as $key => $v) {
		if ($v['sph'] > 0 || $v['jpn'] > 0 || $v['luas'] > 0) {
			$t++;
			$pt = intval($t / $jspht * 100) . '%';
			echo '<script language="javascript">
			document.getElementById("progress").innerHTML="<div style=\"width: ' . $pt . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px; color: white; font-size: 15px; vertical-align: middle;height:25px; background-color:#006;\">' . $pt . '</div>";   
			document.getElementById("isian").innerHTML="AKP Panen Bulanan : ' . $t . ' dari ' . $jspht . ' ";
			</script>';
			mysqli_query($conn, "INSERT INTO db_panen_bln set tahun='$tahun', estate='$v[es]', id_area='$v[ar]', id_region='$v[rg]',
			id_lokasi='$v[lk]', ket='Aktual', id_detail='AKPN', detail='AKP', status='$v[st]', $db='$v[akp]' 
			ON DUPLICATE KEY UPDATE
			id_area='$v[ar]', id_region='$v[rg]', id_lokasi='$v[lk]', detail='AKP', status='$v[st]', $db='$v[akp]'
			");
		}
	}

	echo '<script language="javascript">
document.getElementById("progress").innerHTML="<div style=\"width: 100%; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px; color: white; font-size: 15px; vertical-align: middle;height:25px; background-color:#006;\">100%</div>";   
document.getElementById("isian").innerHTML="Sukses...... ";
</script>';
}
?>




<?php
// $data_lspn = [];
// $data_pus9 = [];

// // ================================================
// // 🔹 1. Ambil data dasar (hindari error jika kosong)
// $luasPanenAktual = $data_luas_panen['luas_panen_aktual'] ?? [];
// $pus9 = $data_luas_panen['pus_9'] ?? [];

// // ================================================
// // 🔹 2. Buat index berdasarkan estate + hitung jumlah hari aktif (tgl != 0)
// $indexLuasPanen = [];
// $hariAktifPerEstate = [];

// foreach ($luasPanenAktual as $rw) {
//     $estateKey = $rw['estate'] ?? null;
//     if (!$estateKey) continue;

//     // Hitung jumlah tgl yang nilainya > 0
//     $countTgl = 0;
//     foreach ($rw as $key => $val) {
//         if (strpos($key, 'tgl') === 0 && (float)$val > 0) {
//             $countTgl++;
//         }
//     }

//     $indexLuasPanen[$estateKey][] = $rw;
//     $hariAktifPerEstate[$estateKey] = $countTgl;
// }

// // ================================================
// // 🔹 3. Buat index untuk pus_9
// $indexPus9 = [];
// $hariAktifPerEstatePus9 = [];

// foreach ($pus9 as $rw) {
//     $estateKey = $rw['estate'] ?? null;
//     if (!$estateKey) continue;

//     $countTgl = 0;
//     foreach ($rw as $key => $val) {
//         if (strpos($key, 'tgl') === 0 && (float)$val > 0) {
//             $countTgl++;
//         }
//     }

//     $indexPus9[$estateKey][] = $rw;
//     $hariAktifPerEstatePus9[$estateKey] = $countTgl;
// }

// // ================================================
// // 🔹 4. Loop utama (tanpa nested besar)
// foreach ($data_unit as $i) {
//     $estate = $i['nama_region'];

//     // --- Luas Panen Aktual ---
//     if (isset($indexLuasPanen[$estate])) {
//         $hariAktif = $hariAktifPerEstate[$estate] ?? 0;
//         if ($hariAktif == 0) continue;

//         foreach ($indexLuasPanen[$estate] as $rw) {
//             if ((float) ($rw[$bi] ?? 0) > 0) {
//                 $data_lspn[] = [
//                     'es' => $estate,
//                     'ar' => $i['ar'],
//                     'rg' => $i['rg'],
//                     'lk' => $i['lokasi'],
//                     'st' => $i['reg'],
//                     'ts' => (float) $rw[$bi] / $hariAktif // ✅ dibagi jumlah hari aktif
//                 ];
//             }
//         }
//     }

//     // --- Pus 9 ---
//     if (isset($indexPus9[$estate])) {
//         $hariAktif = $hariAktifPerEstatePus9[$estate] ?? 0;
//         if ($hariAktif == 0) continue;

//         foreach ($indexPus9[$estate] as $rw) {
//             if ((float) ($rw[$bi] ?? 0) > 0) {
//                 $data_pus9[] = [
//                     'es' => $estate,
//                     'ar' => $i['ar'],
//                     'rg' => $i['rg'],
//                     'lk' => $i['lokasi'],
//                     'st' => $i['reg'],
//                     'ts' => (float) $rw[$bi] / $hariAktif // ✅ dibagi jumlah hari aktif
//                 ];
//             }
//         }
//     }
// }

// // ================================================
// // 🔹 5. (Opsional) Debug hasil
// /*
// echo "<pre>";
// print_r($data_lspn);
// print_r($data_pus9);
// echo "</pre>";
// */
