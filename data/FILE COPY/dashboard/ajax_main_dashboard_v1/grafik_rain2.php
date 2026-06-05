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

if ($bln1 == '1' || $bln1 == '2' || $bln1 == '3') {
	$i = 1;
	$length_bln = 3;
} elseif ($bln1 == '4') {
	$i = 2;
	$length_bln = 4;
} elseif ($bln1 == '5') {
	$i = 3;
	$length_bln = 5;
} elseif ($bln1 == '6') {
	$i = 4;
	$length_bln = 6;
} elseif ($bln1 == '7') {
	$i = 5;
	$length_bln = 7;
} elseif ($bln1 == '8') {
	$i = 6;
	$length_bln = 8;
} elseif ($bln1 == '9') {
	$i = 7;
	$length_bln = 9;
} elseif ($bln1 == '10') {
	$i = 8;
	$length_bln = 10;
} elseif ($bln1 == '11') {
	$i = 9;
	$length_bln = 11;
} elseif ($bln1 == '12') {
	$i = 10;
	$length_bln = 12;
}
?>


<div class="card-body pt-0 bg-white"> <!-- #008B8B -->
	<div class="row bg-white">
		<div class="col-12 text-center mb-5">
			<div id="grafik_rain2"></div>
		</div>
		<div class="table-responsive mb-5" style="padding-left:0;padding-right:0">
			<table id="example3" class="element table-bordered" width="100%">
				<thead class="bg-primary">
					<tr class="text-white" style="border: 1px solid black">
						<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Ket</th>
						<?php
						for ($msb = $i; $msb <= $length_bln; $msb++) {
							if ($msb == 10) {
								$bln = 'OKT';
							} elseif ($msb == 11) {
								$bln = 'NOV';
							} elseif ($msb == 12) {
								$bln = 'DEC';
							} else {
								$bln = ba($msb);
							}
						?>
							<th style="vertical-align:middle;text-align:center"><?php echo ucwords($bln) ?></th>
						<?php } ?>
					</tr>
				</thead>
				<tbody>
					<td style="vertical-align:middle;text-align:center;width:40">(Mm)</td>
					<?php
					$rkp = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and id_detail='CHJN' ");
					$thjn = 0;
					$sdhjn = 0;

					for ($msb = $i; $msb <= $length_bln; $msb++) {
						$btg = 'b' . $msb;
						if ($msb == $bln1) {
							$ta = (int)$w0;
						} else {
							$ta = 31;
						}
						$rk2 = 0;
						foreach ($rkp as $dd => $pt1) {
							if ($pt1['estate'] == $pu && $pt1['periode'] == $msb) {
								for ($w = 1; $w <= $ta; $w++) {
									$rk2 += (float)$pt1['tgl' . $w];
								}
							}
						}
						if ($msb > $bln1) {
							$chsd = '';
						} else {
							$chsd = $rk2;
						}

					?>
						<td style="vertical-align:middle;text-align:right;width:40"><?php echo number_format($chsd, 0, ",", ".") ?></td>
					<?php } ?>
					<tr style="border: 1px solid black">
						<td style="vertical-align:middle;text-align:center;width:40">(Hari)</td>
						<?php
						$rs1 = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and id_detail='CHJN' ");
						// $rkp = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and ket='Area' and id_detail='HHJN' ");
						$thjn = 0;
						$sdhjn = 0;

						for ($msb = $i; $msb <= $length_bln; $msb++) {
							$btg = 'b' . $msb;
							if ($msb == $bln1) {
								$tgl = $w0;
								$sd = sdhi($w0);
							} else {
								$tgl = 31;
								$sd = sbln($tgl);
							}
							$hari = 0;
							foreach ($rs1 as $dd => $pt1) {
								if ($pt1['estate'] == $pu && $pt1['periode'] == $msb) {
									for ($w = 1; $w <= $tgl; $w++) {
										if ($pt1['tgl' . $w] == 0) {
											$hari = $hari;
										} else {
											$hari++;
										}
									}
								}
							}
							// $rkp = mysqli_query($conn, "SELECT 
							//         SUM(CASE WHEN tahun='$thn1' and periode='$msb' and ket='Area' and id_detail='HHJN' THEN $tgl ELSE 0 END) AS sd FROM db_curah_hujan ");
							// while ($rk = mysqli_fetch_array($rkp)) {
							// 	if ($msb > $bln1) {
							// 		$rk2 = '';
							// 	} else {
							// 		$rk2 = $rk['sd'] / 13;
							// 	}
							// }

							// $rk2 = $rk / 13;
							// $rkp = mysqli_query($conn, "SELECT sum($sd) as sd FROM db_curah_hujan where tahun='$thn1' and periode='$msb' and ket='Area' and id_detail='HHJN' ");
							// while ($rk = mysqli_fetch_array($rkp)) {
							// 	$rk2 = $rk['sd'] / 13;
							// }
							// $sdhjn += $rk2;
							// $tchsd = 0;
							// for ($mst = 1; $mst <= $tgl; $mst++) {
							// 	$tgl2 = 'tgl' . $mst;
							// 	$chj2 = mysqli_query($conn, "SELECT sum($tgl2) as tgl2 FROM db_curah_hujan where tahun='$thn1' and periode='$msb' and estate='$pu' and id_detail='HHJN' ");
							// 	while ($tp2 = mysqli_fetch_array($chj2)) {
							// 		$tchsd += $tp2['tgl2'];
							// 	}
							// }
							// $thjn += $chsd;
							// if ($pu == 'BGA') {
							// 	$chsd = $rk2;
							// } else {
							// 	$chsd = $tchsd;
							// } 
							if($msb > $bln1){
								$chsd = '';
							}else{
								$chsd = $hari;
							}
							
							// $chsd = $rk2;
						?>
							<td style="vertical-align:middle;text-align:right;width:40"><?php echo number_format($chsd, 0, ",", ".") ?></td>
						<?php } ?>
					</tr>
				</tbody>
			</table>
		</div>
		<div class="table-responsive" style="padding-left:0;padding-right:0">
			<table id="example4" class="table-bordered" width="100%">
				<thead class="bg-primary">
					<tr class="text-white" style="border: 1px solid black">
						<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
						<th style="vertical-align:middle;text-align:center" colspan="<?php echo 3 + 1 ?>">Rainfall (mm)</th>
						<th style="vertical-align:middle;text-align:center" colspan="<?php echo 3 + 1 ?>">Rainday</th>
					<tr class="text-white" style="border: 1px solid black">
						<?php
						for ($ms = $i; $ms <= $length_bln; $ms++) {
							$bg = 'b' . $ms;
							if ($ms == 10) {
								$bln = 'OKT';
							} elseif ($ms == 11) {
								$bln = 'NOV';
							} elseif ($ms == 12) {
								$bln = 'DEC';
							} else {
								$bln = ba($ms);
							}
							echo '<th style="vertical-align:middle;text-align:center">' . $bln . '</th>';
						} ?>
						<th style="vertical-align:middle;text-align:center"><br>sd.Bi<br><br></th>
						<?php
						for ($ms = $i; $ms <= $length_bln; $ms++) {
							$bg = 'b' . $ms;
							if ($ms == 10) {
								$bln = 'OKT';
							} elseif ($ms == 11) {
								$bln = 'NOV';
							} elseif ($ms == 12) {
								$bln = 'DEC';
							} else {
								$bln = ba($ms);
							}
							echo '<th style="vertical-align:middle;text-align:center">' . $bln . '</th>';
						} ?>
						<th style="vertical-align:middle;text-align:center"><br>sd.Bi<br><br></th>
					</tr>
				</thead>
				<tbody>
					<?php
					if ($pu == 'BGA') {
						$rg = mysqli_query($conn, "SELECT * from db_region where (rank='AREA' and left(ar_ch,4)='Area') or rank='LOK' ");
						$rs1 = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and id_detail='CHJN' ");
						$rs2 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$thn1' and id_detail='HHJN' ");
					} elseif (substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
						$rg = mysqli_query($conn, "SELECT * from db_region where (rank='AREA' and left(ar_ch,4)='Area' and lokasi='$pu') or nama_region='$pu' ");
						$rs1 = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and ket='Area' ");
					} else {
						$rg = mysqli_query($conn, "SELECT * from db_region where ar_ch='$pu2' and (rank='AREA' and left(ar_ch,4)='Area') ");
						$rs1 = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and ket='Area' ");
					}

					while ($tp = mysqli_fetch_array($rg)) {
						$region = str_replace('Area_', '', $tp['ar_ch']); ?>
						<tr style="border: 1px solid black">
							<td style="vertical-align:middle;text-align:center;width:10;border-bottom:<?php echo $bb ?>"><?php echo $region; ?></td>
							<?php
							$data_ch_sd = 0;
							for ($msb = $i; $msb <= $length_bln; $msb++) {
								$btg = 'b' . $msb;
								if ($msb == $bln1) {
									$ta = (int)$w0;
								} else {
									$ta = 31;
								}
								$data_ch = 0;
								foreach ($rs1 as $dd => $pt1) {
									if ($pt1['estate'] == $region && $pt1['periode'] == $msb) {
										for ($w = 1; $w <= $ta; $w++) {
											$data_ch += (float)$pt1['tgl' . $w];
										}
									}
								}
								if ($msb > $bln1) {
									$data_ch = '';
								} else {
									$data_ch = $data_ch;
								}
								if ($data_ch > 0 and $data_ch <= 100) {
									$fp0 = '#000';
									$wp0 = '#FF69B4';
								} //Pink
								elseif ($data_ch > 100 and $data_ch <= 300) {
									$fp0 = '#000';
									$wp0 = '#4CFF4C';
								} //Hijau
								elseif ($data_ch > 300 and $data_ch <= 500) {
									$fp0 = '#000';
									$wp0 = '#ffff66';
								} //Kuning
								elseif ($data_ch > 500) {
									$fp0 = '#FFF';
									$wp0 = '#f10b0b';
								} //Merah
								else {
									$fp0 = '#FFF';
									$wp0 = '';
								}
								echo '<td style="vertical-align:middle;text-align:right;background:' . $wp0 . ';color:' . $fp0 . '">' . round($data_ch, 0) . '</td>';
							}
							$sdchhjn = 0;
							for ($msb = 1; $msb <= $bln1; $msb++) {
								$btg = 'b' . $msb;
								if ($msb == $bln1) {
									$ta = (int)$w0;
								} else {
									$ta = 31;
								}
								$rk1 = 0;
								foreach ($rs1 as $dd => $pt1) {
									if ($pt1['estate'] == $region && $pt1['periode'] == $msb) {
										for ($w = 1; $w <= $ta; $w++) {
											$rk1 += (float)$pt1['tgl' . $w];
										}
									}
								}

								$rch2 = $rk1;

								$sdchhjn += $rch2;
							}
							$data_ch_sd = $sdchhjn;
							echo '<td style="vertical-align:middle;text-align:right;font-weight:bold">' . number_format($data_ch_sd, 0) . '</td>';
							?>

							<?php
							$total_hari = 0;
							for ($msb = $i; $msb <= $length_bln; $msb++) {
								$btg = 'b' . $msb;
								if ($msb == $bln1) {
									$ta = (int)$w0;
								} else {
									$ta = 31;
								}
								// $hari = 0;
								// foreach ($rs2 as $dd => $pt1) {
								// 	$tdhi = 0;
								// 	if ($pt1['estate'] == $region && $pt1['periode'] == $msb) {
								// 		for ($w = 1; $w <= $ta; $w++) {
								// 			$hari += (float)$pt1['tgl' . $w];
								// 		}
								// 	}
								// }
								// $total_hari += $hari;
								$hari = 0;
								foreach ($rs1 as $dd => $pt1) {
									if ($pt1['estate'] == $region && $pt1['periode'] == $msb) {
										for ($w = 1; $w <= $ta; $w++) {
											if ($pt1['tgl' . $w] == 0) {
												$hari = $hari;
											} else {
												$hari++;
											}
										}
									}
								}
								if ($msb > $bln1) {
									$hari = '';
								} else {
									$hari = $hari;
								}
								$total_hari += $hari;
								// $total_hari = 0;
								// for ($msb = $i; $msb <= $bln1; $msb++) {
								// 	$btg = 'b' . $msb;

								// 	$hari = 0;
								// 	foreach ($rs2 as $dd => $pt1) {
								// 		if ($pt1['estate'] == $region && $pt1['periode'] == $msb) {
								// 			$hari = (float)$pt1['total'];
								// 		}
								// 	}


								// 	$total_hari += $hari;
								echo '<td style="vertical-align:middle;text-align:right">' . number_format($hari, 0) . '</td>';
							}
							echo '<td style="vertical-align:middle;text-align:right;font-weight:bold">' . number_format($total_hari, 0) . '</td>';
							?>
						</tr>
					<?php
					} ?>
				</tbody>
			</table>
		</div>

	</div>
</div>
<?php


$mg = date('Y-01-01', strtotime($pi));
$tgl_awal = date('Y-m-01', strtotime($mg));
// $tgl_ahir = date('Y-12-31', strtotime($pi));
$tgl_ahir = date('Y-m-t', strtotime($pi));

$month = date('m', strtotime($pi));
if (substr($month, 0, 1) == 0) {
	$bulan_aktiv = substr($month, 1);
} else {
	$bulan_aktiv = $month;
}
$interval = DateInterval::createFromDateString('1 month'); // Interval 1 bulan
$period = new DatePeriod(new DateTime($tgl_awal), $interval, new DateTime($tgl_ahir));

$rain = array();
$length = iterator_count($period) - 1;
foreach ($period as $key => $date) {
	$tgl = $date->format("d");
	$bln = $date->format("m");
	$th1 = $date->format("Y");
	$th2 = $date->format("Y") - 1;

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


	if ($bl1 == '1') {
		$bb = 'Jan';
	} elseif ($bl1 == '2') {
		$bb = 'Feb';
	} elseif ($bl1 == '3') {
		$bb = 'Mar';
	} elseif ($bl1 == '4') {
		$bb = 'Apr';
	} elseif ($bl1 == '5') {
		$bb = 'Mei';
	} elseif ($bl1 == '6') {
		$bb = 'Jun';
	} elseif ($bl1 == '7') {
		$bb = 'Jul';
	} elseif ($bl1 == '8') {
		$bb = 'Agt';
	} elseif ($bl1 == '9') {
		$bb = 'Sep';
	} elseif ($bl1 == '10') {
		$bb = 'Okt';
	} elseif ($bl1 == '11') {
		$bb = 'Nov';
	} elseif ($bl1 == '12') {
		$bb = 'Des';
	}
	$ac4 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$th1' and periode='$bl1' and estate='$pu' and id_detail='CHJN' ");
	for ($ms = 1; $ms <= $bl1; $ms++) {
		// $fr3 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$ms' and ket<>'M' and ket<>'L'  ");
		// while ($fg3 = mysqli_fetch_array($fr3)) {
		// 	$act4 = 'tgl' . $fg3['tgl'];

		if ($bl1 == $bln1) {
			$actual = get_mbsum_tsdhi($w0, $ac4, $pu);
		} else {
			while ($nb4 = mysqli_fetch_array($ac4)) {
				$actual = $nb4['total'];
			}
		}
		$standar = 200;
		// while ($nb4 = mysqli_fetch_array($ac4)) {
		// 	if ($bl1 == $bln1) {
		// 		if ($nb4['act4'] > 0) {
		// 			$actual = $nb4['act4'];
		// 			$standar = 20;
		// 		}
		// 	} else {
		// 		$standar = 20;
		// 		$actual = $nb4['total'];
		// 	}
		// }
		// }
	}

	array_push($rain, array('bln' => $bb, 'standar' => round($standar, 2), 'act' => round($actual, 2)));
}
// var_dump($rain);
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
								if ($v['act'] != null && $v['act'] != 0) {
									echo $v['act'] . ',';
								}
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
		stroke: {
			width: [3, 0],
			curve: 'smooth'
		},
		colors: ['#FF0000', '#008FFB'],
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
		xaxis: {
			labels: {
				rotate: -45 // Correct attribute name is 'rotate', not 'labels'
			},
			categories: [<?php
										foreach ($rain as $key => $v) {
											$bulan = $v['bln'];
											echo "\"$bulan\",";
										}
										?>]
		},

	};
	var chart = new ApexCharts(document.querySelector("#grafik_rain2"), options);
	chart.render();
</script>


<script>
	$(document).ready(function() {
		// console.log('ok');
		var table = $('#example3').DataTable({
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
		var table = $('#example4').DataTable({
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