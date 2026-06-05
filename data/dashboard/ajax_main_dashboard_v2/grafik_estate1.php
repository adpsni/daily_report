<?php
include '../../conn.php';
include '../../fungsi.php';
// if (isset($_GET['mqt_link'])) {
if (isset($_GET['lap_work_quality']) && isset($_GET['detail_work_quality'])) {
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
?>


	<div class="card-body pt-0 bg-white"> <!-- #008B8B -->
		<div class="row">
			<div id="grafik_estate1"></div>
		</div>
	</div>

	<?php
	if ($bln1 == 1) {
		$thn1 = $thn2;
	}

	$lap_work = $_GET['lap_work_quality'];
	$lap_detail = $_GET['detail_work_quality'];
	if ($lap_work == 'work_quality') {
		$work_qlty = mysqli_query($conn, "SELECT * FROM db_work_quality_bln WHERE tahun='$thn1' and estate='$pu' and ket='Aktual' and id_detail='$lap_detail'");
	} elseif ($lap_work == 'ffb_quality') {
		$work_qlty = mysqli_query($conn, "SELECT * FROM db_mutubuah_bln WHERE tahun='$thn1' and estate='$pu' and ket='Aktual' and id_detail='$lap_detail'");
		$target_db = mysqli_query($conn, "SELECT sub2 FROM db_mutubuah_std WHERE tahun='$thn1' and id='$lap_detail' and detail='Standar'");
		$data_target = mysqli_fetch_array($target_db);
	}


	$mg = date('Y-01-01', strtotime($pi));
	$tgl_awal = date('Y-m-01', strtotime($mg));

	$pi_year = date('Y', strtotime($pi));
	$pl_year = date('Y', strtotime($pl));
	$current_year = date('Y');

	$month = date('m', strtotime($pi));

	if (substr($month, 0, 1) == 0) {
		$current_month = substr($month, 1);
	} else {
		$current_month = $month;
	}

	if ($pl_year - $pi_year > 0) {
		$tgl_ahir = date('Y-m-t', strtotime($pi));
	} elseif ($current_month != 1 && $pl_year == $pi_year && $current_year - $pi_year > 0) {
		$tgl_ahir = date('Y-m-t', strtotime($pi));
	} else {
		if (date('d', strtotime($pi)) == '31') {
			$tgl_ahir = date('Y-m-d', strtotime('-31 days', strtotime($pi)));
		} else {
			$tgl_ahir = date('Y-m-t', strtotime('-1 month', strtotime($pi)));
		}

		if (date('m', strtotime($tgl_ahir)) == '12') {
			$tgl_ahir = date('Y-m-d', strtotime($tgl_ahir));
			$tgl_ahir = date('Y-12-d', strtotime($tgl_ahir));
			$tgl_awal = date('Y-m-01', strtotime('-1 year', strtotime($tgl_awal)));
		}
	}

	// var_dump($tgl_awal, $tgl_ahir, $current_year, $pi_year);

	$interval = DateInterval::createFromDateString('1 month');
	$period = new DatePeriod(new DateTime($tgl_awal), $interval, new DateTime($tgl_ahir));

	$internal = array();
	// var_dump(iterator_count($period));
	foreach ($period as $date) {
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

		$bln2 = date('m', strtotime('-1 month', strtotime($pi)));
		if (substr($bln2, 0, 1) == 0) {
			$bl2 = substr($bln2, 1);
			$bl = 'b' . $bl2;
		} else {
			$bl2 = $bln2;
			$bl = 'b' . $bl2;
		}

		$lap_work = $_GET['lap_work_quality'];
		$lap_detail = $_GET['detail_work_quality'];
		if ($lap_work == 'work_quality') {
			$actual = get_bi_work_quality($bi, $work_qlty, $pu);
			$target = 80;
		} elseif ($lap_work == 'ffb_quality') {
			$actual = get_bi_work_quality($bi, $work_qlty, $pu);
			$target = $data_target['sub2'];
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
		array_push($internal, array('bln' => $bb, 'target' => round($target, 2), 'act' => round($actual, 2)));
	}
	// var_dump($internal);
	?>
	<script>
		var options = {
			series: [{
				name: 'Target',
				type: 'line',
				data: [<?php foreach ($internal as $key => $v) {
							echo $v['target'] . ',';
						} ?>]

			}, {
				name: 'Aktual',
				type: 'column',
				data: [<?php foreach ($internal as $key => $v) {
							echo $v['act'] . ',';
						} ?>],
			}],

			chart: {
				height: 500,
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
			colors: ['#000', '#008FFB'],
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
								foreach ($internal as $key => $v) {
									$bulan = $v['bln'];
									echo "\"$bulan\",";
								}
								?>]
			},
			yaxis: [{
					axisTicks: {
						show: true,
					},
					axisBorder: {
						show: true,
						color: '#000'
					},
					labels: {
						style: {
							colors: '#000',
						}
					},

					tooltip: {
						enabled: true
					}
				}

			],

			legend: {
				position: 'bottom',
				horizontalAlign: 'center',
				offsetX: 40
			},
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
				},
				horizontal: true,
				dropShadow: {
					enabled: false
				}
			},
		};
		var chart = new ApexCharts(document.querySelector("#grafik_estate1"), options);
		chart.render();
	</script>

<?php
}
?>