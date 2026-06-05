<?php
include '../../conn.php';
include '../../fungsi_new.php';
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
// $bln = date('m', strtotime('-1 month', strtotime($pi)));
// if (substr($bln, 0, 1) == 0) {
// 	$bln2 = substr($bln, 1);
// } else {
// 	$bln2 = $bln;
// }
if ($bln1 == '01') {
	$bln2 = '12';
} else {
	$bln2 = $bln1 - 1;
}
$thn2 = date('Y', strtotime('-1 year', strtotime($pi)));

$tsdhi = sdhi($w0);
$bl = 'b' . $bln2;
$bi = 'b' . $bln1;
$sbl = sdbl($bln1);
$sebulan = sbln($bln1);
$eshow = esum($pu);
$mshow = msum($pu);

// BUDGET AKTUAL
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


$tbl_aktual = mysqli_query($conn, "SELECT $field_tbl_external FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec_eksternal_harian b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND $where");

$tbl_budget = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail='TBSE' AND $where");

$tbl_aktual_bl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun ='$thn1' and b.ket='Aktual' and b.id_detail='TBSE' AND $where");


$budget = get_sum_tsdhi($w0, $tbl_budget, $pu);
$aktual_sdhi = get_sum_tsdhi($w0, $tbl_aktual, $pu);
$aktual_bl = get_sum_bl($bl, $tbl_aktual_bl, $pu);

if ($aktual_sdhi == 0 || $budget == 0) {
	$ach_budget = 0;
} else {
	$ach_budget = $aktual_sdhi / $budget * 100;
}

if ($aktual_sdhi == 0 || $aktual_bl == 0) {
	$growt_bl = 0;
} else {
	$growt_bl = (($aktual_sdhi - $aktual_bl) / $aktual_bl) * 100;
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
			<div id="grafik_tbs_eksternal2"></div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-6 mb-3">
			<span class="condensed" style="text-align:left;;margin-bottom: 0;">satuan : (Ton)</span>
			<div class="chart-item condensed fw-bold">
				<div style="flex:1;text-align:left;">Budget</div><span><span class="dot">: <?= str_replace(',', '.', number_format($budget, 0)); ?></span></span>
			</div>
			<div class="chart-item condensed fw-bold">
				<a target="_blank" href="<?= 'produksi_tbs_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=tbl_prod_ext' ?>" style="flex:1;text-align:left;">Aktual sdHi</a><span class="fw-bold"><span class="dot">: <?= str_replace(',', '.', number_format($aktual_sdhi, 0)); ?></span></span>
			</div>

			<div class="chart-item condensed fw-bold">
				<div style="flex:1;text-align:left;">Aktual BL</div><span><span class="dot">: <?= str_replace(',', '.', number_format($aktual_bl, 0)); ?></span></span>
			</div>
		</div>
		<div class="col-md-6 condensed">
			<span>Performance sdHI Bulan ini</span>
			<div class="d-flex justify-content-between text-center mt-2 mb-2 row">
				<div class="col-6">
					<h4 class="fw-bold p-1" style="background-color:<?= $ach_color ?>;color:<?= $text_color_ach ?>"><?= number_format($ach_budget, 1, ',', '.'); ?>%</h4>
					<span>Ach Budget</span>
				</div>
				<div class="col-6">
					<h4 class="fw-bold p-1" style="background-color:<?= $growt_color ?>;color:<?= $text_color_growt ?>"><?= number_format($growt_bl,  1, ',', '.'); ?>%</h4>
					<span>Growth BL</span>
				</div>
			</div>
		</div>
	</div>
</div>


<?php

$eksternal = array();
// $mg = date('Y-m-d', strtotime('-31 day', strtotime($pi)));
$mg = date('Y-m-01', strtotime($pi));
$tgl_awal = date('Y-m-d', strtotime($mg));
$tgl_ahir = date('Y-m-d', strtotime($pi));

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
	} else {
		$bl1 = $bln;
	}


	$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$th1' and periode='$bl1' and tgl='$tg2' ");
	while ($r = mysqli_fetch_array($fr0)) {
		$ml = $r['ket'];
	}
	$bgtint = get_sum_hi_mill($tg1, $tbl_budget, $pu);
	$actint = get_sum_hi_mill($tg1, $tbl_aktual, $pu);

	if ($ml == '') {
		array_push($eksternal, array('tgl' => $tg2, 'bgt' => round($bgtint), 'act' => round($actint)));
	}
}
// var_dump($eksternal);

?>
<script>
	var options = {
		series: [{
			name: 'Budget',
			data: [<?php foreach ($eksternal as $key => $v) {
								echo $v['bgt'] . ',';
							} ?>],
		}, {
			name: 'Aktual',
			data: [<?php foreach ($eksternal as $key => $v) {
								echo $v['act'] . ',';
							} ?>]
		}],
		chart: {
			height: 350,
			type: 'area'
		},
		display: false,
		markers: {
			size: 0
		},
		colors: ['#000', '#F00'],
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
		xaxis: {
			// type: 'datetime',
			categories: [<?php foreach ($eksternal as $key => $v) {
											echo $v['tgl'] . ',';
										} ?>]
		},
		tooltip: {
			x: {
				format: 'dd'
			},
		},
	};
	var chart = new ApexCharts(document.querySelector("#grafik_tbs_eksternal2"), options);
	chart.render();
</script>