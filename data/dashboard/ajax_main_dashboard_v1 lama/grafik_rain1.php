<?php
include '../../conn.php';
include '../../fungsi.php';
// include '../../include.php';
// if (isset($_GET['mqt_link'])) {
$pu = $_GET["pu"];
$pi = $_GET["pi"];
$pl = date("d-m-Y", strtotime('-1 day', strtotime($pi)));
$w0 = substr($pi, 0, 2);
$w1 = substr($pl, 0, 2);
$xb0 = substr($pi, 3, 2);
$xb1 = substr($pl, 3, 2);
$thn1 = substr($pi, 6, 4);
$thkt = substr($pl, 6, 4);
if (substr($w0, 0, 1) == 0) {
	$ptg1 = 'tgl' . substr($w0, 1);
} else {
	$ptg1 = 'tgl' . $w0;
}
if (substr($w1, 0, 1) == 0) {
	$ptg2 = 'tgl' . substr($w1, 1);
} else {
	$ptg2 = 'tgl' . $w1;
}
if (substr($xb0, 0, 1) == 0) {
	$bln1 = substr($xb0, 1);
} else {
	$bln1 = $xb0;
}
if (substr($xb1, 0, 1) == 0) {
	$blkt = substr($xb1, 1);
} else {
	$blkt = $xb1;
}
$bln = date('m', strtotime('-1 month', strtotime($pi)));
if (substr($bln, 0, 1) == 0) {
	$bln2 = substr($bln, 1);
} else {
	$bln2 = $bln;
}
$thn2 = date('Y', strtotime('-1 year', strtotime($pi)));

$tsdhi = sdhi($w0);
$bl = 'b' . $bln2;
$bi = 'b' . $bln1;
$sbl = sdbl($bln1);
$sebulan = sbln($bln1);
$eshow = esum($pu);
$mshow = msum($pu);
$pu = 'BGA';

function get_sum_tgl($w0, $tbl, $msb)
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

		if ($pt1['periode'] == $msb) {
			$lp += $tg;
		}
		if ($b == $a) {
			$hasil = $lp;
		}
	}
	return $hasil;
}
?>

<div class="card-body pt-0 bg-white"> <!-- #008B8B -->
	<div class="row bg-white">
		<div class="col-12 text-center mb-5">
			<div id="grafik_rain1"></div>
		</div>
		<div class="table-responsive mb-3" style="padding-left:0;padding-right:0">
			<table id="example1" class="element table-bordered" width="100%">
				<thead class="bg-primary">
					<tr class="text-white" style="border: 1px solid black">
						<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Ket</th>
						<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;width:100px">Hari ini</th>
						<th style="vertical-align:middle;text-align:center;width:100px">sd Hari ini</th>
						<th style="vertical-align:middle;text-align:center;width:100px">sd Bulan ini</th>
						<th style="vertical-align:middle;text-align:center">Keterangan</th>
					</tr>
				</thead>
				<tbody>
					<tr style="border: 1px solid black">
						<?php
						$sd = str_replace("tgl", "", $ptg1);
						$rkp_chjn = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and id_detail='CHJN' ");
						for ($msb = 1; $msb <= $bln1; $msb++) {
							$btg = 'b' . $msb;
							if ($msb == $bln1) {
								$ta = (int)$w0;
							} else {
								$ta = 31;
							}
							$rk1 = 0;
							foreach ($rkp_chjn as $dd => $pt1) {
								if ($pt1['estate'] == $pu && $pt1['periode'] == $msb) {
									for ($w = 1; $w <= $ta; $w++) {
										$rk1 += (float)$pt1['tgl' . $w];
									}
								}
							}

							$hari = 0;
							foreach ($rkp_chjn as $dd => $pt1) {
								if ($pt1['estate'] == $pu && $pt1['periode'] == $msb) {
									for ($w = 1; $w <= $ta; $w++) {
										if ($pt1['tgl' . $w] == 0) {
											$hari = $hari;
										} else {
											$hari++;
										}
									}
								}
							}

							$total_chsdi = $rk1;
							$total_hhsdi = $hari;
						}

						$rkp2 = mysqli_query($conn, "SELECT 
					SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$pu' and id_detail='CHJN' THEN $tsdhi ELSE 0 END) as ch,
					SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$pu' and id_detail='HHJN' THEN $tsdhi ELSE 0 END) as hh
					FROM db_curah_hujan ");
						while ($rk2 = mysqli_fetch_array($rkp2)) {
							$area_chsdi = $rk2['ch'];
							$area_hhsdi = $rk2['hh'];
						}
						if ($pu == 'BGA') {
							$chsdi = $total_chsdi;
							$hhsdi = $total_hhsdi;
						} else {
							$chsdi = $area_chsdi;
							$hhsdi = $area_hhsdi;
						}
						//sd bulan ini
						$rkp = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and id_detail='CHJN' ");
						$thjn = 0;
						$sdhjn = 0;


						$tchhjn = $thhhjn = $sdchhjn = $sdhhhjn = 0;
						for ($msb = 1; $msb <= $bln1; $msb++) {
							$btg = 'b' . $msb;
							if ($msb == $bln1) {
								$ta = (int)$w0;
							} else {
								$ta = 31;
							}
							$rk1 = 0;
							$hari = 0;
							foreach ($rkp_chjn as $dd => $pt1) {
								if ($pt1['estate'] == $pu && $pt1['periode'] == $msb) {
									for ($w = 1; $w <= $ta; $w++) {
										$rk1 += (float)$pt1['tgl' . $w];
										if ($pt1['tgl' . $w] == 0) {
											$hari = $hari;
										} else {
											$hari++;
										}
									}
								}
							}

							$rhh2 = $hari;
							$rch2 = $rk1;
							// 		$rkp = mysqli_query($conn, "SELECT 
							// SUM(CASE WHEN tahun='$thn1' and periode='$msb' and ket='Area' and id_detail='CHJN' THEN $sd ELSE 0 END) AS ch,
							// SUM(CASE WHEN tahun='$thn1' and periode='$msb' and ket='Area' and id_detail='HHJN' THEN $sd ELSE 0 END) AS hh FROM db_curah_hujan ");
							// 		while ($rk = mysqli_fetch_array($rkp)) {
							// 			$rch2 = $rk['ch'] / 13;
							// 			$rhh2 = $rk['hh'] / 13;
							// 		}
							$sdchhjn += $rch2;
							$sdhhhjn += $rhh2;
							// 		$chsd = 0;
							// 		$hhsd = 0;
							// 		for ($mst = 1; $mst <= $tgl; $mst++) {
							// 			$tgl2 = 'tgl' . $mst;
							// 			$chj2 = mysqli_query($conn, "SELECT 
							// SUM(CASE WHEN tahun='$thn1' and periode='$msb' and estate='$pu' and id_detail='CHJN' THEN $tgl2 ELSE 0 END) AS ch,
							// SUM(CASE WHEN tahun='$thn1' and periode='$msb' and estate='$pu' and id_detail='HHJN' THEN $tgl2 ELSE 0 END) AS hh FROM db_curah_hujan ");
							// 			while ($tp2 = mysqli_fetch_array($chj2)) {
							// 				$chsd += $tp2['ch'];
							// 				$hhsd += $tp2['hh'];
							// 			}
							// 		}
						}
						// $tchhjn += $chsd;
						// $thhhjn += $hhsd;
						// if ($pu == 'BGA') {
						$chsbi = $sdchhjn;
						$hhsbi = $sdhhhjn;
						// } else {
						// 	$chsbi = $tchhjn;
						// 	$hhsbi = $thhhjn;
						// }

						$hrn2 = mysqli_query($conn, "SELECT sum($ptg1) as ptg1 FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and id_detail='CHJN' ");
						while ($hr2 = mysqli_fetch_array($hrn2)) {
							$hi = $hr2['ptg1'];
						}
						?>
						<td style="vertical-align:middle;text-align:center;width:40">(Mm)</td>
						<td style="vertical-align:middle;text-align:right;width:40"><?php echo number_format($hi, 0, ",", ".") ?></td>
						<td style="vertical-align:middle;text-align:right;width:40"><?php echo number_format($chsdi, 0, ",", ".") ?></td>
						<td style="vertical-align:middle;text-align:right;width:40"><?php echo number_format($chsbi, 0, ",", ".") ?></td>
						<td style="vertical-align:middle;text-align:right;width:320"></td>
					<tr style="border: 1px solid black">
						<td style="vertical-align:middle;text-align:center;width:40">(Hari)</td>
						<td style="vertical-align:middle;text-align:right;width:40"></td>
						<td style="vertical-align:middle;text-align:right;width:40"><?php echo round($hhsdi, 0) ?></td>
						<td style="vertical-align:middle;text-align:right;width:40"><?php echo round($hhsbi, 0) ?></td>
						<td style="vertical-align:middle;text-align:right;width:320"></td>
					</tr>
				</tbody>
			</table>
		</div>
		<div class="table-responsive" style="padding-left:0;padding-right:0">
			<table id="example2" class="element table-bordered mt-5" width="100%">
				<thead class="bg-primary">
					<tr class="text-white" style="border: 1px solid black">
						<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
						<th style="vertical-align:middle;text-align:center" colspan="10">Curah Hujan Harian (mm)</th>
						<th style="vertical-align:middle;text-align:center" colspan="3">Rekapitulasi</th>
					<tr class="text-white" style="border: 1px solid black">
						<?php

						if ($w0 <= 10) {
							$wa = 1;
							$wb = 10;
						} else {
							$wa = $w0 - 9;
							$wb = $w0;
						}
						for ($ms = $wa; $ms <= $wb; $ms++) {
							$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");
							while ($fr = mysqli_fetch_array($fr0)) {
								$ml = $fr['ket'];
							}
							if ($ml == 'M' or $ml == 'L') {
								$tm = '#F00';
								$tm2 = '';
							} else {
								$tm = '';
								$tm2 = '';
							}
							echo '<th style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center"><strong>Tgl<br>' . $ms . '</strong></th>';
						} ?>
						<th style="vertical-align:middle;text-align:center">Total<br>sdhi<br>(mm)</th>
						<th style="vertical-align:middle;text-align:center">Hari<br>hujan<br>(day)</th>
						<th style="vertical-align:middle;text-align:center">Dry<br>Spell<br>Day(s)</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$sd = str_replace("tgl", "", $ptg1);
					if ($pu == 'BGA') {
						$rg = mysqli_query($conn, "SELECT * from db_region where (rank='AREA' and left(ar_ch,4)='Area') or rank='LOK' ");
						$rs1 = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and id_detail='CHJN' ");
					} elseif (substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
						$rg = mysqli_query($conn, "SELECT * from db_region where (rank='AREA' and left(ar_ch,4)='Area' and lokasi='$pu') or nama_region='$pu' ");
						$rs1 = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and id_detail='CHJN' ");
					} else {
						$rg = mysqli_query($conn, "SELECT * from db_region where ar_ch='$pu2' and (rank='AREA' and left(ar_ch,4)='Area') ");
						$rs1 = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and id_detail='CHJN' ");
					}

					$jh = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and periode='$bln1' and id_detail='CHJN' ");

					while ($tp = mysqli_fetch_array($rg)) {
						$region = str_replace('Area_', '', $tp['ar_ch']);
						$hr = 0;
						$dry = 0;
						$dry2 = array();
						for ($d = 1; $d <= $sd; $d++) {
							$jhr = 'tgl' . $d;
							// $jh = mysqli_query($conn, "SELECT $jhr as jhr FROM db_curah_hujan where tahun='$thn1' and periode='$bln1' and estate='$region' and id_detail='CHJN' ");
							foreach ($jh as $val) {
								if ($val['estate'] == $region) {
									if ($val[$jhr] == 0) {
										$hr = $hr;
										$dry = $dry + 1;
									} else {
										$hr++;
										$dry = 0;
									}
								}
								$dry2[] = array('dta' => $dry);
							}
							// while ($tjh = mysqli_fetch_array($jh)) {
							// 	if ($tjh['jhr'] == 0) {
							// 		$hr = $hr;
							// 		$dry = $dry + 1;
							// 	} else {
							// 		$hr++;
							// 		$dry = 0;
							// 	}
							// 	$dry2[] = array('dta' => $dry);
							// }
						}

						sort($dry2);
						foreach ($dry2 as $key => $val) {
							$data = $val['dta'];
						}
					?>
						<tr style="border: 1px solid black">
							<td style="vertical-align:middle;text-align:center;width:10;border-bottom:<?php echo $bb ?>"><?php echo $region; ?></td>
							<?php
							for ($msb = 1; $msb <= $bln1; $msb++) {
								$btg = 'b' . $msb;
								if ($msb == $bln1) {
									$ta = (int)$w0;
								} else {
									$ta = 31;
								}
								$rk1 = 0;
								foreach ($rkp_chjn as $dd => $pt1) {
									if ($pt1['estate'] == $pu && $pt1['periode'] == $msb) {
										for ($w = 1; $w <= $ta; $w++) {
											$rk1 += (float)$pt1['tgl' . $w];
										}
									}
								}
								$total_sdhi = $rk1;
							}

							if ($w0 <= 10) {
								$wa = 1;
								$wb = 10;
							} else {
								$wa = $w0 - 9;
								$wb = $w0;
							}
							$fr0 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and id_detail='CHJN' ");
							for ($ms = $wa; $ms <= $wb; $ms++) {
								$tgl = 'tgl' . $ms;

								$hi = 0;
								$nshi = 0;
								$m = $fr0->num_rows - 1;
								foreach ($fr0 as $n => $pt1) {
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
									if ($pt1['estate'] == $region) {
										if ($ms > $w0) {
											$hi = '';
											$nshi += $tg;
										} else {
											$hi += (float)$pt1[$tgl];
											$nshi += $tg;
										}
									}
									if ($n === $m) {
										$hi = $hi;
										$area_sdhi = $nshi;
									}

									if ($hi == 0) {
										$wi = '#FFF';
									} else {
										$wi = '';
									}
									if ($hi > 0.5 and $hi <= 20) {
										$fp0 = '#000';
										$wp0 = '#4CFF4C';
									} //Pink
									elseif ($hi > 20 and $hi <= 50) {
										$fp0 = '#000';
										$wp0 = '#ffff66';
									} //Hijau
									elseif ($hi > 50 and $hi <= 100) {
										$fp0 = '#000';
										$wp0 = '#FF69B4';
									} //Kuning
									elseif ($hi > 100 and $hi <= 150) {
										$fp0 = '#FFF';
										$wp0 = '#f10b0b';
									} //Merah
									else {
										$fp0 = '#FFF';
										$wp0 = '';
									}
								}
							?>
								<td style="vertical-align:middle;color:<?php echo $fp0 ?>;background-color:<?php echo $wp0 ?>;text-align:right"><?php echo round($hi, 0) ?></td>


							<?php
							}

							if ($region == 'BGA') {
								$sdhi = $total_sdhi;
							} else {
								$sdhi = $area_sdhi;
							}
							?>
							<td style="vertical-align:middle;text-align:right;width:60">
								<?php if ($sdhi == 0) {
									echo '';
								} else {
									echo number_format(round($sdhi, 0), 0, ",", ".");
								} ?></td>
							<td style="vertical-align:middle;text-align:center;width:60">
								<?php if ($hr == 0) {
									echo '';
								} else {
									echo $hr;
								} ?></td>
							<td style="vertical-align:middle;text-align:center;width:60">
								<?php if ($data == 0) {
									echo '';
								} else {
									echo $data;
								} ?></td>
						</tr>
					<?php
					} ?>
				</tbody>
			</table>
		</div>

	</div>
</div>

<?php
$rain = array();
// $mg = date('Y-m-d', strtotime('-31 day', strtotime($pi)));
$mg = date('Y-m-01', strtotime($pi));
$tgl_awal = date('Y-m-d', strtotime($mg));
$tgl_ahir = date('Y-m-d', strtotime($pi));

$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' ");
$ac1 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and id_detail='CHJN' ");
$period = new DatePeriod(new DateTime($tgl_awal), new DateInterval('P1D'), new DateTime($tgl_ahir . '+1 day'));
foreach ($period as $date) {

	$tgl = $date->format("d");
	$bln = $date->format("m");
	$th1 = $date->format("Y");
	if (substr($tgl, 0, 1) == 0) {
		$tg1 = 'tgl' . substr($tgl, 1);
		$tg2 = substr($tgl, 1);
	} else {
		$tg1 = 'tgl' . $tgl;
		$tg2 = $tgl;
	}
	if (substr($bln, 0, 1) == 0) {
		$bl1 = substr($bln, 1);
		$bi = 'b' . $bl1;
	} else {
		$bl1 = $bln;
	}


	// $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$th1' and periode='$bl1' and tgl='$tg2' ");
	// while ($r = mysqli_fetch_array($fr0)) {
	// 	$ml = $r['ket'];
	// }
	foreach ($fr0 as $r) {
		if ($r['tgl'] == $tg2) {
			$ml = $r['ket'];
		}
	}




	$a = $ac1->num_rows - 1;
	$x = 0;
	foreach ($ac1 as $b => $nb3) {
		$x += (float)$nb3[$tg1];
		if ($b == $a) {
			if ($x > 0) {
				$standar = 20;
				$act = round($x, 2);
			} else {
				$standar = 20;
				$act = '';
			}
		}
	}


	// if ($ml == '') {
		if($standar != 0 && $act != 0){
	array_push($rain, array('tgl' => $tg2, 'standar' => round($standar, 2), 'act' => $act));
	}
}
?>
<script>
	var options = {
		series: [{
			name: 'Standar',
			type: 'line',
			data: [<?php
							foreach ($rain as $key => $v) {
								echo $v['standar'] . ',';
							}
							?>]
		}, {
			name: 'Aktual',
			type: 'column',
			data: [<?php
							foreach ($rain as $key => $v) {
								echo $v['act'] . ',';
							}
							?>]
		}],
		chart: {
			height: 300,
			type: 'line',
			stacked: false
		},
		toolbar: {
			show: false
		},
		dataLabels: {
			enabled: false
		},
		stroke: {
			width: [3, 0],
			curve: 'smooth'
		},
		colors: ['#FF0000', '#008FFB'], //#2eca6a
		//title: { text: 'Pemakain BBM Solar', align: 'left', offsetX: 110 },
		xaxis: {
			categories: [<?php foreach ($rain as $key => $v) {
											echo $v['tgl'] . ',';
										} ?>]
		},
		yaxis: [{
				axisTicks: {
					show: true,
				},
				axisBorder: {
					show: true,
					color: '#008FFB'
				},
				labels: {
					style: {
						colors: '#008FFB',
					}
				},
				title: {
					text: "Curah Hujan (mm)",
					style: {
						color: '#008FFB',
					}
				},
				tooltip: {
					enabled: true
				}
			} //,

			//},
		],

		// legend: {
		// 	position: 'top',
		// 	horizontalAlign: 'left',
		// 	offsetX: 40
		// },
		grid: {
			yaxis: {
				lines: {
					show: false,
				}
			},
			xaxis: {
				lines: {
					show: false,
				}
			}
		},
		fill: {
			opacity: [0.85, 0.25, 1],
			gradient: {
				inverseColors: false,
				shade: 'light',
				type: "vertical",
				opacityFrom: 0.85,
				opacityTo: 0.55,
				stops: [0, 100, 100, 100]
			}
		},

		plotOptions: {
			bar: {
				dataLabels: {
					orientation: 'vertical',
					position: 'top'
				}
			}
		},
		dataLabels: {
			position: 'top',
			enabled: true,
			enabledOnSeries: [1],
			background: {
				enabled: false
			},
			style: {
				fontSize: '11pt',
				colors: ['#000']
			}, //, colors: ['#000']
			horizontal: true,
			dropShadow: {
				enabled: false
			}
		},
	};

	var chart = new ApexCharts(document.querySelector("#grafik_rain1"), options);
	chart.render();
</script>

<script>
	$(document).ready(function() {
		// console.log('ok');
		var table = $('#example1').DataTable({
			searching: false,
			paging: false,
			bSort: false,
			fixedColumns: {
				left: 2
			},
			"oLanguage": {
				"sInfo": "", //mengosongkan teks "Showing 1 to 10 of 159 entries"
			},
		});
		var table = $('#example2').DataTable({
			searching: false,
			paging: false,
			bSort: false,
			fixedColumns: {
				left: 1
			},
			"oLanguage": {
				"sInfo": "", //mengosongkan teks "Showing 1 to 10 of 159 entries"
			},
		});
		//=================================================	
	});
</script>
<?php
// } 
?>