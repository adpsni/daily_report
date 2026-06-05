<?php
include '../../conn.php';
include '../../fungsi_new.php';
// if (isset($_GET['mqt_link'])) {
$pu = $_GET["pu"];
$pi = $_GET["pi"];
$pl = date("d-m-Y", strtotime('-1 day', strtotime($pi)));
$pst_prd = $_GET["prd_link"];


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

// BUDGET
$tahun_sekarang = date('Y');
if ($pu == 'BGA') {
	$where = "a.nama_provinsi>''";
} elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
	$where = "a.nama_provinsi='$pu'";
} elseif (substr($pu, 0, 3) == 'MDO') {
	$where = "a.class='$pu'";
} elseif (substr($pu, 0, 3) == 'REG') {
	$where = "a.nama_region='$pu'";
} elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
	$where = "LEFT(nama_unit,4)='$pu'";
}
$field = field('Mill');
$field_bulanan = $field['bulan'];
$field_harian = $field['hari'];
$field_tbl_external = $field['hari_tbl_external'];



$tbl_budget_hr = mysqli_query($conn, "SELECT $field_harian  FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail='TBSE' AND $where");

$tbl_budget_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun ='$thn1' and b.ket='Budget' and b.id_detail='TBSE' AND $where");

$tbl_aktual_sdhi = mysqli_query($conn, "SELECT $field_tbl_external FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec_eksternal_harian b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND $where");

$tbl_aktual_bi = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun ='$thn1' and b.ket='Aktual' and b.id_detail='TBSE' AND $where");

$tbl_aktual_sdhl = mysqli_query($conn, "SELECT $field_tbl_external FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec_eksternal_harian b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND $where");

$tbl_aktual_bl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun ='$thn2' and b.ket='Aktual' and b.id_detail='TBSE' AND $where");


$hasil_budget_hr = get_sum_tsdhi($w0, $tbl_budget_hr, $pu);
$hasil_budget_bln = get_sum_sbi($bln1, $tbl_budget_bln, $pu);
$budget = $hasil_budget_bln + $hasil_budget_hr;
$aktual_sdhi = get_sum_tsdhi($w0, $tbl_aktual_sdhi, $pu);
$aktual_bi = get_sum_sbi($bln1, $tbl_aktual_bi, $pu);
$aktual_sdhl = get_sum_tsdhi($w0, $tbl_aktual_sdhl, $pu);
$aktual_bl = get_sum_sbi($bln1, $tbl_aktual_bl, $pu);
$aktual_thi = $aktual_bi + $aktual_sdhi;
$aktual_thl = $aktual_bl + $aktual_sdhl;

if ($aktual_thi == 0 || $budget == 0) {
	$ach_budget = 0;
} else {
	$ach_budget = $aktual_thi / $budget * 100;
}

if ($aktual_thi == 0 || $aktual_thl == 0) {
	$growt_bl = 0;
} else {
	$growt_bl = (($aktual_thi - $aktual_thl) / $aktual_thl) * 100;
}



if ($ach_budget < 90) {
	$ach_color = 'red';
	$text_color_ach = 'white';
} elseif ($ach_budget > 99) {
	$ach_color = 'lime';
	$text_color_ach = 'black';
} else {
	$ach_color = 'yellow';
	$text_color_ach = 'black';
}
if ($growt_bl < -10) {
	$growt_color = 'red';
	$text_color_growt = 'white';
} elseif ($growt_bl > 0) {
	$growt_color = 'lime';
	$text_color_growt = 'black';
} else {
	$growt_color = 'yellow';
	$text_color_growt = 'black';
}


?>


<div class="card-body pt-0 bg-white"> <!-- #008B8B -->
	<div class="row">
		<div class="col-md-12 mb-5">
			<div id="grafik_tbs_eksternal3"></div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-6 mb-3">
			<span class="condensed" style="text-align:left;;margin-bottom: 0;">satuan : (Ton)</span>
			<div class="chart-item condensed fw-bold">
				<div style="flex:1;text-align:left;">Budget <?= $thn1 ?></div><span><span class="dot">: <?= str_replace(',', '.', number_format($budget, 0)); ?></span></span>
			</div>
			<div class="chart-item condensed fw-bold">
				<a target="_blank" href="<?= 'produksi_tbs_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=tbl_prod_ext' ?>" style="flex:1;text-align:left;">Aktual <?= $thn1 ?>
				</a><span class="fw-bold"><span class="dot">: <?= str_replace(',', '.', number_format($aktual_thi, 0)); ?></span></span>
			</div>

			<div class="chart-item condensed fw-bold">
				<div style="flex:1;text-align:left;">Aktual <?= $thn1 - 1 ?></div><span><span class="dot">: <?= str_replace(',', '.', number_format($aktual_thl, 0)); ?></span></span>
			</div>
		</div>
		<div class="col-md-6 condensed">
			<span>Performance sd Bulan ini</span>
			<div class="d-flex justify-content-between text-center mt-2 mb-2 row">
				<div class="col-6">
					<h4 class="fw-bold p-1" style="background-color:<?= $ach_color ?>;color:<?= $text_color_ach ?>"><?= number_format($ach_budget, 1, ',', '.'); ?>%</h4>
					<span>Ach Budget</span>
				</div>
				<div class="col-6">
					<h4 class="fw-bold p-1" style="background-color:<?= $growt_color ?>;color:<?= $text_color_growt ?>"><?= number_format($growt_bl, 1, ',', '.'); ?>%</h4>
					<span>Growth TL</span>
				</div>
			</div>
		</div>
	</div>
</div>
<?php
$mg = date('Y-01-01', strtotime($pi));
$tgl_awal = date('Y-m-01', strtotime($mg));
$tgl_ahir = date('Y-12-31', strtotime($pi));

$month = date('m', strtotime($pi));
if (substr($month, 0, 1) == 0) {
	$bulan_aktiv = substr($month, 1);
} else {
	$bulan_aktiv = $month;
}
$interval = DateInterval::createFromDateString('1 month'); // Interval 1 bulan
$period = new DatePeriod(new DateTime($tgl_awal), $interval, new DateTime($tgl_ahir));

$ac = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun in ('$thn1','$thn2') and b.ket='Aktual' and b.id_detail='TBSE' AND $where");

$bg = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun in ('$thn1','$thn2') and b.ket='Budget' and b.id_detail='TBSE' AND $where");

$eksternal = array();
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
		$bi = 'b' . $bl1;
	}

	$bgtint = get_sum_bi_est_tid($bg, $pu, $th1, $bi, 'TBSE');

	if ($key + 1 == $bulan_aktiv) {
		$actint = get_sum_tsdhi($w0, $tbl_aktual_sdhi, $pu);
	} else {
		$actint = get_sum_bi_est_tid($ac, $pu, $th1, $bi, 'TBSE');
	}

	$actint2 = get_sum_bi_est_tid($ac, $pu, $th2, $bi, 'TBSE');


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

	if ($key < $bulan_aktiv) {
		array_push($eksternal, array('bln' => $bb, 'bgt' => round($bgtint), 'act' => round($actint), 'act2' => round($actint2)));
	} else {
		array_push($eksternal, array('bln' => $bb, 'bgt' => round($bgtint), 'act' => null, 'act2' => round($actint2)));
	}

	// array_push($eksternal, array('bln' => $bb, 'bgt' => round($bgtint), 'act' => round($actint), 'act2' => round($actint2)));
}
// foreach ($eksternal as $item) {
// 	$totalAct += $item["act"];
// }
// echo "Total sum dari elemen 'act': " . $totalAct;
?>
<script>
	var options = {
		series: [{
			name: 'Bgt <?= $thn1 ?>',
			data: [<?php foreach ($eksternal as $key => $v) {
								echo $v['bgt'] . ',';
							} ?>]
		}, {
			name: 'Akt <?= $thn1 ?>',
			data: [<?php foreach ($eksternal as $key => $v) {
								if ($v['act'] !== null) {
									echo $v['act'] . ',';
								}
							} ?>]
		}, {
			name: 'Akt <?= $thn1 - 1 ?>',
			data: [<?php foreach ($eksternal as $key => $v) {
								echo $v['act2'] . ',';
							} ?>]
		}],
		chart: {
			height: 350,
			type: 'line'
		},
		colors: ['#000', '#F00', '#a3e657'],
		dataLabels: {
			enabled: false
		},
		stroke: {
			curve: 'straight',
			width: 2
		},
		xaxis: {
			// type: 'datetime',
			categories: [<?php
										foreach ($eksternal as $key => $v) {
											$bulan = $v['bln'];
											echo "\"$bulan\",";
										}
										?>]
		},
		tooltip: {
			x: {
				format: 'dd'
			},
		},
	};
	var chart = new ApexCharts(document.querySelector("#grafik_tbs_eksternal3"), options);
	chart.render();
</script>

<!-- <script>
	var options = {
		series: [{
			name: 'Bgt 2023',
			data: [5, 5, 10, 8, 7, 5, 4, 7, 9]
		}, {
			name: 'Akt 2023',
			data: [10, 15, 3, 12, 6, 10, 12, 15, 8]
		}, {
			name: 'Akt 20233',
			data: [3, 4, 1, 3, 4, 6, 7, 9, 5]
		}],
		chart: {
			height: 250,
			type: 'area',
			toolbar: {
				show: false
			},
		},
		display: false,
		markers: {
			size: 0
		},
		grid: {
			show: false
		},
		legend: {
			show: true
		},
		yaxis: {
			show: true
		},
		fill: {
			type: "gradient",
			gradient: {
				shadeIntensity: 1,
				opacityFrom: 0.3,
				opacityTo: 0.4,
				stops: [0, 90, 100]
			}
		},
		dataLabels: {
			enabled: false
		},
		stroke: {
			curve: 'straight',
			width: 2
		},
		legend: {
			position: 'bottom',
			horizontalAlign: 'right',
			offsetX: 0
		},
		tooltip: {
			x: {
				format: 'dd'
			},
		},
		labels: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16],

		// xaxis: {},
		colors: ['#000000', '#FF2724', '#9EFF24']

	};

	var chart = new ApexCharts(document.querySelector("#grafik_tbs_eksternal3"), options);
	chart.render();
</script> -->
<?php
// } 
?>