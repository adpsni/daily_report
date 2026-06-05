<?php include 'index.php';
include 'fungsi_new.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
$time_sekarang = time();
if ($user_name == 'Administrator' or $user_name == 'Admin') {
	$balik = 'BGA';
} elseif (substr($user_name, 0, 3) == 'REG' or substr($user_name, 0, 3) == 'Are' or substr($user_name, 0, 3) == 'KAL' or substr($user_name, 0, 3) == 'RIA') {
	$balik = $user_name;
} else {
	$balik = '';
}
if (isset($_GET['pu']) == '') {
	$pu = $balik;
} else {
	$pu = $_GET['pu'];
}
// $pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");
// if (mysqli_num_rows($pu0) == 0) {
// 	$pu = 'BGA';
// } else {
// 	$pu = $pu;
// }
if (!isset($_GET['pi']) || $_GET['pi'] == '') {
	$pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
	$pi = $_GET['pi'];
}
if (!isset($_GET['pl']) || $_GET['pl'] == '') {
	$pl = date("d-m-Y", strtotime("-2 days", $time_sekarang));
} else {
	$pl = $_GET['pl'];
}
if ($pi == '') {
	$pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
	$pi = date("d-m-Y", strtotime($pi));
}
if ($pl == '') {
	$pl = date("d-m-Y", strtotime("-2 days", $time_sekarang));
} else {
	$pl = date("d-m-Y", strtotime($pl));
}

// if (isset($_GET['input_catatan']) == '') {
// 	$catatan = '';
// } else {
// 	$catatan = $_GET['input_catatan'];
// }
$tgl_hi = explode(', ', tgl_indo($pi))[1];
$nama_bulan = explode(' ', tgl_indo($pi))[2];

$w0 = substr($pi, 0, 2);
$w1 = substr($pl, 0, 2);
$xb0 = substr($pi, 3, 2);
$xb1 = substr($pl, 3, 2);
$thn1 = substr($pi, 6, 4);
$thn2 = $thn1 - 1; //$thn2 = substr($pl,0,4);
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
$tgl_terpilih = date('Y-m-d', strtotime($pi));
$tgl_awal = date('Y-m-01', strtotime($pi));
$pta = str_replace("tgl", "", $ptg1);
$bln2 = $bln1 - 1;
$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);

$conn_master = mysqli_connect('localhost', 'root', '', 'master_data');
$tahun_sekarang = date('Y');

function growth_lap_wa($a, $b)
{
	if ($a == 0 || $b == 0) {
		$growth =  0;
	} else {
		$growth = (($a - $b) / $b) * 100;
	}
	return $growth;
}
function order_unit_wa($pu, $result)
{
	$data =  [];
	// BGA
	if ($pu == 'BGA') {
		$data_reg = [];
		$data_class = [];
		$data_prov = [];
		$lastClass = [];
		$lastRegion = null;
		$lastProvinsi = [];
		while ($row = $result->fetch_assoc()) {
			$provinsi = $row['nama_provinsi'];
			$class = $row['class'];
			$region = $row['nama_region'];

			if ($region !== $lastRegion) {
				$data_reg[] = ['nama_region' => $region];
				$lastRegion = $region;
			}
			if (!in_array($class, $lastClass)) {
				$data_class[] = ['nama_region' => $class];
				$lastClass[] = $class;
			}
			if (!in_array($provinsi, $lastProvinsi)) {
				$data_prov[] = ['nama_region' => $provinsi];
				$lastProvinsi[] = $provinsi;
			}
		}
		$data = array_merge($data_reg, $data_class, $data_prov);
		array_push($data, ['nama_region' => 'BGA']);
	} elseif (substr($pu, 0, 3) == 'KAL' || substr($pu, 0, 3) == 'RIA') {
		$data_reg = [];
		$data_class = [];
		$data_prov = [];
		$lastClass = [];
		$lastRegion = null;
		$lastProvinsi = [];
		while ($row = $result->fetch_assoc()) {
			$provinsi = $row['nama_provinsi'];
			$class = $row['class'];
			$region = $row['nama_region'];

			if ($region !== $lastRegion) {
				$data_reg[] = ['nama_region' => $region];
				$lastRegion = $region;
			}
			if (!in_array($class, $lastClass)) {
				$data_class[] = ['nama_region' => $class];
				$lastClass[] = $class;
			}
			if (!in_array($provinsi, $lastProvinsi)) {
				$data_prov[] = ['nama_region' => $provinsi];
				$lastProvinsi[] = $provinsi;
			}
		}
		$data = array_merge($data_reg, $data_class, $data_prov);
	} elseif (substr($pu, 0, 3) == 'MDO') {
		$data_reg = [];
		$data_class = [];
		$lastClass = [];
		$lastRegion = null;
		while ($row = $result->fetch_assoc()) {
			$class = $row['class'];
			$region = $row['nama_region'];

			if ($region !== $lastRegion) {
				$data_reg[] = ['nama_region' => $region];
				$lastRegion = $region;
			}
			if (!in_array($class, $lastClass)) {
				$data_class[] = ['nama_region' => $class];
				$lastClass[] = $class;
			}
		
		}
		$data = array_merge($data_reg, $data_class);
	} elseif (substr($pu, 0, 3) == 'REG') {
		$data_reg = [];
		$data_estate = [];
		$lastRegion = null;
		$lastestate = [];
		while ($row = $result->fetch_assoc()) {
			$region = $row['nama_region'];
			$estate = $row['nama_unit'];

			if (!in_array($estate, $lastestate)) {
				$data_estate[] = ['nama_region' => $estate];
				$lastestate[] = $estate;
			}

			if ($region !== $lastRegion) {
				$data_reg[] = ['nama_region' => $region];
				$lastRegion = $region;
			}
		}
		$data = array_merge($data_estate, $data_reg);
	} elseif (substr($pu, 3, 1) == 'E') {
		$data_div = [];
		$data_estate = [];
		$lastdivisi = null;
		$lastestate = [];
		while ($row = $result->fetch_assoc()) {
			$divisi = $row['nama_unit'];
			$estate = substr($row['nama_unit'], 0, 4);
			if ($divisi !== $lastdivisi && strlen($row['nama_unit']) == 5) {
				$data_div[] = ['nama_region' => $divisi];
				$lastdivisi = $divisi;
			}
			if (!in_array($estate, $lastestate)) {
				$data_estate[] = ['nama_region' => $estate];
				$lastestate[] = $estate;
			}
		}
		$data = array_merge($data_div, $data_estate);
	}

	return $data;
}

function sdhi_func($w0, $tbl, $region)
{
	$hasil_shi = 0;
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
		if ($region == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
			$hasil_shi += $tg;
		} elseif ($pt1['id_lokasi'] == $region) {
			$hasil_shi += $tg;
		} elseif ($pt1['class'] == $region) {
			$hasil_shi += $tg;
		} elseif ($pt1['id_region'] == $region) {
			$hasil_shi += $tg;
		} elseif (substr($pt1['estate'], 0, 4) == $region) {
			$hasil_shi += $tg;
		} elseif ($pt1['estate'] == $region) {
			$hasil_shi += $tg;
		}
		if ($b == $a) {
			$shi = $hasil_shi;
		}
	}
	return $shi;
}

function sdbi_func($bln1, $tbl, $region)
{
	$hasil_sbi = 0;
	$a = $tbl->num_rows - 1;
	foreach ($tbl as $b => $bfr2) {
		if ($bln1 == '1') {
			$bl = '';
		} elseif ($bln1 == '2') {
			$bl = (float)$bfr2['b1'];
		} elseif ($bln1 == '3') {
			$bl = (float)$bfr2['b1'] + (float)$bfr2['b2'];
		} elseif ($bln1 == '4') {
			$bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'];
		} elseif ($bln1 == '5') {
			$bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'];
		} elseif ($bln1 == '6') {
			$bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'];
		} elseif ($bln1 == '7') {
			$bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'];
		} elseif ($bln1 == '8') {
			$bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'];
		} elseif ($bln1 == '9') {
			$bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'];
		} elseif ($bln1 == '10') {
			$bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'];
		} elseif ($bln1 == '11') {
			$bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'];
		} elseif ($bln1 == '12') {
			$bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'] + (float)$bfr2['b11'];
		}
		if ($region == 'BGA' && ($bfr2['id_lokasi'] == 'KALTENG' || $bfr2['id_lokasi'] == 'KALBAR' || $bfr2['id_lokasi'] == 'RIAU')) {
			$hasil_sbi += $bl;
		} elseif ($bfr2['id_lokasi'] == $region) {
			$hasil_sbi += $bl;
		} elseif ($bfr2['class'] == $region) {
			$hasil_sbi += $bl;
		} elseif ($bfr2['id_region'] == $region) {
			$hasil_sbi += $bl;
		} elseif (substr($bfr2['estate'], 0, 4) == $region) {
			$hasil_sbi += $bl;
		} elseif ($bfr2['estate'] == $region) {
			$hasil_sbi += $bl;
		}
		if ($b == $a) {
			$sbi = $hasil_sbi;
		}
	}
	return $sbi;
}

?>
<script src="../select2/jquery.min.js"></script>
<link rel="stylesheet" href="../select2/select2.min.css">
<script src="../select2/select2.min.js"></script>

<main id="main" class="main">
	<div id="zoom_content">
		<div class="pagetitle">
			<h1>LAPORAN HARIAN WAG</h1>
			<nav>
				<ol class="breadcrumb">
				</ol>
			</nav>
		</div><!-- End Page Title -->

		<div class="row">
			<div class="col-lg-12">
				<!-- Browser Default Validation -->
				<form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">

					<div class="col-md-2">
						<div class="input-group">
							<span class="input-group-text" id="inputGroupPrepend2">Unit </span>
							<select name="pu" id="pu" class="form-control select2bs4" style="width:75%">
								<option value="<?php echo $pu ?>"><?php echo uk($pu) ?></option>
								<option value="BGA">BGA</option>
								<?php
								$tahun_sekarang = date('Y');
								echo '<optgroup label="LOKASI" >';
								$q2 = mysqli_query($conn_master, "SELECT nama_provinsi as nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' GROUP BY nama_provinsi ORDER BY id_provinsi");
								while ($r = mysqli_fetch_array($q2)) {
									if ($pu == $r['nama_region']) {
										$f = 'disabled';
									} else {
										$f = '';
									}
									echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
								}
								echo '</optgroup>';
								echo '<optgroup label="MDO" >';
								$q2 = mysqli_query($conn_master, "SELECT class as nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' GROUP BY class");
								while ($r = mysqli_fetch_array($q2)) {
									if ($pu == $r['nama_region']) {
										$f = 'disabled';
									} else {
										$f = '';
									}
									echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
								}
								echo '</optgroup>';
								echo '<optgroup label="REGION" >';
								$q2 = mysqli_query($conn_master, "SELECT nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' GROUP BY nama_region ORDER BY id_region");
								while ($r = mysqli_fetch_array($q2)) {
									if ($pu == $r['nama_region']) {
										$f = 'disabled';
									} else {
										$f = '';
									}
									echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
								}
								echo '</optgroup>';
								echo '<optgroup label="ESTATE" >';
								$q2 = mysqli_query($conn_master, "SELECT nama_unit as nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' ORDER BY id");
								while ($r = mysqli_fetch_array($q2)) {
									if ($pu == $r['nama_region']) {
										$f = 'disabled';
									} else {
										$f = '';
									}
									echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
								}
								echo '</optgroup>';
								?>
							</select>
						</div>
					</div>

					<div class="col-md-2">
						<div class="input-group">
							<span class="input-group-text" id="inputGroupPrepend2">Tgl Hi</span>
							<input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
						</div>
					</div>

					<!-- <div class="col-md-5">
						<div class="input-group">
                            <textarea id="input_catatan" name="input_catatan" placeholder="Isikan Catatan disini" style="width:100%; height:80px" value="<?php //echo $catatan 
																																																																													?>" ></textarea>
                        </div>
					</div> -->

					<div class="col-1">
						<!--<a href="https://api.whatsapp.com/send/?phone=6285735501035&text=Nama%3A%0ANo.+HP%3A%0AAlamat%3A%0APesanan%3A%0AJumlah%3A&type=phone_number&app_absent=0">Chat via WhatsApp1</a>
                 <a href="https://wa.me/6281253932190?text=Assalamu%27alaikum%2C%20perkenalkan%20nama%20saya.....">Chat via WhatsApp2</a>
                 <img name="kirim" id="kirim" src="../img/wa.png" style="cursor:pointer" width="45px" height="45px" /> -->
						<button type="submit" id="sub" name="sub" class="btn btn-primary">Kalkulasi</button>
					</div>

				</form>
			</div>
		</div>
		<br>

		<!-- 		<style type="text/css" title="currentStyle">
			@import "../media/media_datatable/css/demo_page.css";
			@import "../media/media_datatable/css/demo_table.css";
			@import "../media/media_datatable/examples_support/syntax/css/shCore.css";
			@import "../media/media_datatable/css/demo_table_jui.css";
			@import "../media/media_datatable/examples_support/themes/smoothness/jquery-ui-1.8.4.custom.css";
			@import "../media/media_datatable/media_ColVis/css/ColVisAlt.css";			
		</style>                                      
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.js"></script>
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/media_FixedColumns/js/FixedColumns.js"></script>  
<script type="text/javascript" language="javascript" src="../media/media_datatable/examples_support/syntax/js/shCore.js"></script> 
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/media_FixedColumns/js/FixedHeader.js"></script> 
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/media_ColVis/js/ColVis.js"></script>  -->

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


		<section class="section">
			<div class="row">
				<div class="col-lg-6">
					<div class="card">
						<div class="card-body">
							<h5 class="card-header">Data Pencapaian Produksi</h5>
							<br>
							<a href="#" onclick="Copy1('sample');return false;" class="btn btn-primary">Copy Text</a>
							<br>
							<?php
							if (isset($_GET['sub'])) {
								$tb = ""; //"\n"; chr(32);
								$en = "\n";
								$no = 0;

								$tahun_sekarang = date('Y');
								$where = '';
								if ($pu == 'BGA') {
									$db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate'  AND status = 'Y' ORDER BY id_region");
									$where = "a.nama_provinsi>''";
								} elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
									$db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND nama_provinsi='$pu' AND kelompok='Estate'  AND status = 'Y'");
									$where = "a.nama_provinsi='$pu'";
								} elseif (substr($pu, 0, 3) == 'MDO') {
									$db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND class='$pu' AND kelompok='Estate' ");
									$where = "a.class='$pu'";
								} elseif (substr($pu, 0, 3) == 'REG') {
									$db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND nama_region='$pu' AND (kelompok='Estate' or kelompok='Estate') AND status = 'Y'");
									$where = "a.nama_region='$pu'";
								} elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
									$db_unit = mysqli_query($conn_master, "SELECT* FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND LEFT(nama_unit, 4) = '$pu' AND (kelompok='Estate' or kelompok='Divisi') AND status = 'Y'");
									$where = "LEFT(nama_unit,4)='$pu'";
								}
								if ($db_unit->num_rows > 0) {
									$data_unit = order_unit_wa($pu, $db_unit);
								}

								$field = field('Estate');
								$field_harian = $field['hari'];
								$field_bulanan = $field['bulan'];

								// TAHUN INI
								$tabel_produksi_harian_thi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

								$tabel_produksi_bulanan_thi = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

								$tabel_produksi_budget_bulanan = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='PRDT' AND $where");

								$tabel_produksi_budget_harian = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Budget' and b.id_detail='PRDT' AND $where");


								// TAHUN LALU
								$tabel_produksi_bulanan_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

								$tabel_produksi_harian_thl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");


								$tbl_hke = mysqli_query($conn, "SELECT count(tgl) as jumlah_hke_bi FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' AND ket='' ");
								$tbl_hke2 = mysqli_query($conn, "SELECT COUNT(tgl) AS jumlah_hke_sdhi FROM db_tgl WHERE tahun = '$thn1' AND periode = '$bln1' AND ket = '' AND DAY(strtotime) <= $w0;");

								$val_bi = mysqli_fetch_assoc($tbl_hke);
								$hke_bi = $val_bi['jumlah_hke_bi'];
								$val_sdhi = mysqli_fetch_assoc($tbl_hke2);
								$hke_sdhi = $val_sdhi['jumlah_hke_sdhi'];

								$data = [];
								// NAMA UNIT
								foreach ($data_unit as $key => $val) {

									if (substr($val['nama_region'], 0, 3) == 'REG') {
										$data[$key] = str_replace('REG', 'R', $val);
									} else {
										$data[$key] = $val;
									}
									$region = $val['nama_region'];

									// HI
									$prhi = 0;
									$long = $tabel_produksi_harian_thi->num_rows - 1;
									foreach ($tabel_produksi_harian_thi as $kk => $l) {
										if ($region == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
											$prhi += (float)$l[$ptg1];
										} elseif ($l['id_lokasi'] == $region) {
											$prhi += (float)$l[$ptg1];
										} elseif ($l['class'] == $region) {
											$prhi += (float)$l[$ptg1];
										} elseif ($l['id_region'] == $region) {
											$prhi += (float)$l[$ptg1];
										} elseif (substr($l['estate'], 0, 4) == $region) {
											$prhi += (float)$l[$ptg1];
										} elseif ($l['estate'] == $region) {
											$prhi += (float)$l[$ptg1];
										}
										if ($kk === $long) {
											$data[$key] += ['hi' => $prhi];
										}
									}

									// TAHUN INI
									$sdhi = sdhi_func($w0, $tabel_produksi_harian_thi, $region);
									$sbi = sdbi_func($bln1, $tabel_produksi_bulanan_thi, $region);
									$sdbi = $sbi + $sdhi;

									$budget_sdhi = sdhi_func($w0, $tabel_produksi_budget_harian, $region);
									$budget_sbi = sdbi_func($bln1, $tabel_produksi_budget_bulanan, $region);
									$budget = $budget_sdhi + $budget_sbi;

									if ($sdbi == 0 or $budget == 0) {
										$persen_bgt = 0;
									} else {
										$persen_bgt = ($sdbi / $budget) * 100;
									}
									// ======

									// TAHUN LALU
									$sdhi_thl = sdhi_func('31', $tabel_produksi_harian_thl, $region);
									$sdhi_bagi_hke = ($sdhi_thl / $hke_bi) * $hke_sdhi;
									$sbi_thl = sdbi_func($bln1, $tabel_produksi_bulanan_thl, $region);
									$sdbi_thl = $sdhi_bagi_hke + $sbi_thl;

									if ($region == 'BGA') {
										$growth = growth_lap_wa($sdbi, $sdbi_thl);
									} else {
										$growth = growth_lap_wa($sdbi, $sdbi_thl);
									}



									$data[$key] += ['sdhi' => $sdhi, 'sdbi' => $sdbi, 'persen_bgt' => $persen_bgt, 'growth' => $growth];
								}


								echo '<div id="sample" style="width:100%">';
								echo 'Selamat Pagi' . $en;
								echo 'Berikut kami sampaikan laporan produksi *' . tgl_indo($pi) . '*';
								echo $en . $en;
								echo
								'Region: ' . str_repeat($tb, 0) . 'Hi/' . str_repeat($tb, 0) . 'sdHi/' . str_repeat($tb, 0) . 'sdBi' . str_repeat($tb, 0) . ' (%Bgt)' . str_repeat($tb, 0) . '(%Grw)' . $en;
								foreach ($data as $key => $val) {
									$unit = $val['nama_region'];


									if ($pu == 'BGA' and $unit == 'R10') {
										$bbl = '*';
									} elseif ($pu == 'KALTENG' and $unit == 'KALTENG') {
										$bbl = '*';
									} elseif ($pu == 'KALBAR' and $unit == 'KALBAR') {
										$bbl = '*';
									} elseif ($pu == 'RIAU' and $unit == 'RIAU') {
										$bbl = '*';
										$un = 'Riau';
									} elseif ((substr($pu, 0, 3) == 'REG' and substr($unit, 0, 1) == 'R') or (substr($pu, 0, 1) == 'R' and substr($unit, 3, 1) == 'E' and substr($unit, 4, 1) == 0)) {
										$bbl = '*';
									} elseif (substr($unit, 0, 1) == 'R' and substr($pu, 0, 3) == 'BGA') {
										$bbl = '*';
									} elseif (substr($unit, 0, 2) == 'Ar' and substr($pu, 0, 2) == 'Ar') {
										$bbl = '*';
									} elseif (strlen($unit) == 4 and substr($pu, 0, 4) == 'Area') {
										$bbl = '*';
									} else {
										$bbl = '';
									}
									if ($pu == 'BGA' and ($unit == 'MDO4' || $unit == 'R10')) {
										$ent = $en;
									} elseif ($pu == 'KALTENG' and ($unit == 'MDO3' || $unit == 'R5B')) {
										$ent = $en;
									} elseif ($pu == 'KALBAR' and ($unit == 'MDO3' || $unit == 'R10')) {
										$ent = $en;
									} elseif ($pu == 'RIAU' and ($unit == 'MDO1' || $unit == 'R9')) {
										$ent = $en;
									} elseif ((substr($pu, 0, 3) == 'REG') && (substr($unit, 0, 1) == 'R')) {
										$ent = $en;
									} else {
										$ent = '';
									}
									if ($pu == 'BGA' and $unit == 'KALTENG') {
										$un = 'Kalteng';
									} elseif ($pu == 'BGA' and $unit == 'KALBAR') {
										$un = 'Kalbar';
									} elseif ($pu == 'BGA' and $unit == 'RIAU') {
										$un = 'Riau';
									} else {
										$un = str_replace("_", " ", $unit);
									}
									if ($unit <> $pu and substr($pu, 0, 2) <> 'Ar') {
										$bc = '*';
										$bd = ' :* ';
									} elseif (substr($pu, 0, 2) == 'Ar' and substr($unit, 3, 1) == 'E' and substr($unit, 4, 1) == 0) {
										$bc = '';
										$bd = ' :* ';
									} else {
										$bc = '';
										$bd = ' : ';
									}
									if ($bbl == '*') {
										$bdp = ' : ';
										$bc = '';
									} else {
										$bdp = ' :* ';
										$bc = '*';
									}
									echo
									'*' . $un . ':* ' . number_format($val['hi'], 0, ',', '.') . '/' . number_format($val['sdhi'], 0, ',', '.') . '/' . number_format($val['sdbi'], 0, ',', '.') . ' (' . number_format($val['persen_bgt'], 0) . '%)(' . number_format($val['growth'], 0) . '%)';
									// $bbl . $bc . $un . $bdp . number_format($val['phi'], 0, ',', '.') . '/' . number_format($val['psd'], 0, ',', '.') . '/' . number_format($val['psb'], 0, ',', '.') . '/(' . number_format($val['pen'], 0) . '%)' . $bbl;
									echo $ent;
									echo $en;
								}
								echo $en;

								// echo '*'.$catatan.'*';
								// echo $en;
								// $array_ada = array();
								// foreach($rata2_harian as $key5 => $m){
								// 	for($i = 1; $i <= 31; $i++){
								// 		if($m['tgl'.$i] > 0){
								// 			$array_ada[] = $m['tgl'.$i];
								// 		}
								// 	}
								// }
								// $bgt_setahun = round($bgtsb / $hkesd, 0);
								// $act_tonase1 = round(($aktsb / $hkesd), 0);
								// $act_tonase2 = round(($aktsd / $hkesi), 0);
								// $persen1 = round((($aktsd / $hkesi) / ($bgtsb / $hkesd)) * 100, 0);
								// $persen2 = round((($aktsb / $hkesd) / ($bgtsb / $hkesd)) * 100, 0);


								// echo '*Catatan :';
								// echo $en;
								// echo '1. Produksi rata-rata s/d hari ini (tgl ' . $tgl_hi . ') sebesar ' . number_format($act_tonase1, 0, ',', '.') . ' ton, atau ' . $persen1 . '% terhadap produksi harian annual budget (' . number_format($bgt_setahun, 0, ',', '.') . ' ton).';
								// echo $en;
								// echo '2. Produksi rata-rata harian bulan ' . $nama_bulan . ' ini sebesar ' . number_format($act_tonase2, 0, ',', '.') . ' ton, atau ' . $persen2 . '% terhadap produksi harian annual budget.*';
								// echo $en;
								// echo 'HKE sdhi : ' . $hkesi . ', HKE sdbi : ' . $hkesd . ', HKE Setahun : ' . $hkest;
								// echo $en;

								echo $en;
								echo '_Sumber : Daily Productivity Dashboard_';
								echo $en;
								echo 'https://dashboard.bumitama.co.id/daily_report';

								echo '</div>';
							}
							?>
						</div>
					</div>
				</div>

				<div class="col-lg-6">
					<div class="card">
						<div class="card-body">
							<h5 class="card-header">Laporan Wag</h5>
							<br>

							<textarea id="topaste" style="width:100%; height:520px"></textarea>

						</div>
					</div>
				</div>
			</div>
		</section>
	</div>
</main>
<script>
	function Copy1(id) {
		var r = document.createRange();
		r.selectNode(document.getElementById(id));
		window.getSelection().removeAllRanges();
		window.getSelection().addRange(r);
		document.execCommand('copy');
		window.getSelection().removeAllRanges();

		textarea = document.getElementById('topaste');
		textarea.focus();
		textarea.value = document.getElementById(id).innerHTML;

	}


	function Copy2() {
		//$("topaste").text($("#topaste").text().replace("_","~"));

		//var element = $("#sample");
		//var textToReplace = element.text();
		//var newText = textToReplace.replace("_"," ");
		//element.text(newText);


		//$(".sample").text(function(){
		//	return $(this).text().replace("_"," ");
		//});


		//var r = document.createRange();
		//r.selectNode(document.getElementById(id));
		//window.getSelection().removeAllRanges();
		//window.getSelection().addRange(r);
		//document.execCommand('copy');
		//window.getSelection().removeAllRanges();

	}

	jQuery.get('../wa_txt/wa_txt.txt', function(data) {
		$('#div').html(data.replace('n', ''));
	});
</script>
<link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
<style type="text/css">
	div.ui-datepicker {
		font-size: 16px;
		text-align: center;
	}
</style>
<script type="text/javascript">
	$("#pu").select2();
	$(document).ready(function() {
		$("#pi, #pl").datepicker({
			buttonImageOnly: true,
			changeMonth: true,
			changeYear: true,
			dateFormat: "dd-mm-yy"
		});

		$('#kirim').click(function() {
			var unt = $('#pu').val();
			var tgl = $('#pi').val();
			window.location = 'link/kirim-wa.php?pu=' + unt + '&pi=' + tgl;
		});
	})
</script>
<!-- Region : Hi/ sdHi/ sdBi/ %Bgt/ %Grw
*R1:* 742/742/101.001/*(80/-10)* -->