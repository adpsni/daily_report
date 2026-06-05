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
// function getDesiredNumbers($number, $range)
// {
// 	$desiredNumbers = array();
// 	$lowerBound = max(1, $number - $range + 1);
// 	$upperBound = $number;

// 	for ($i = $lowerBound; $i <= $upperBound; $i++) {
// 		$desiredNumbers[] = $i;
// 	}

// 	return $desiredNumbers;
// }
?>


<div class="card-body pt-0 bg-white"> <!-- #008B8B -->
	<div class="row bg-white">
		<div class="col-12 text-center mb-5">
			<div id="grafik_rain3"></div>
		</div>

		<div class="table-responsive" style="padding-left:0;padding-right:0">
			<table id="example5" class="element table-bordered" width="100%">
				<thead class="bg-primary">
					<tr class="text-white" style="border: 1px solid black">
						<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
						<th style="vertical-align:middle;text-align:center" colspan="13">Rainfall (mm) Tahun <?= $thn1 - 1 ?></th>
						<th style="vertical-align:middle;text-align:center" colspan="13">Rainfall (mm) Tahun <?= $thn1 ?></th>
					<tr class="text-white" style="border: 1px solid black">
						<?php for ($ms = 1; $ms <= 12; $ms++) {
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
						<th style="vertical-align:middle;text-align:center;background-color:#ebd691; color:#000"><br>sd.Bi<br><br></th>
						<?php for ($ms = 1; $ms <= 12; $ms++) {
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
						<th style="vertical-align:middle;text-align:center;background-color:#ebd691; color:#000"><br>sd.Bi<br><br></th>
					</tr>
				</thead>
				<tbody>
					<?php
					$x = $thn1;
					$y = $thn1 - 1;

					if ($pu == 'BGA') {
						$rg = mysqli_query($conn, "SELECT * from db_region where (rank='AREA' and left(ar_ch,4)='Area') or rank='LOK' ");
						$rs1 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$x' and id_detail='CHJN' ");
						$rs2 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$y' and id_detail='CHJN' ");
					} elseif (substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
						$rg = mysqli_query($conn, "SELECT * from db_region where (rank='AREA' and left(ar_ch,4)='Area' and lokasi='$pu') or nama_region='$pu' ");
						$rs1 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$x' and id_detail='CHJN' ");
					} else {
						$rg = mysqli_query($conn, "SELECT * from db_region where ar_ch='$pu2' and (rank='AREA' and left(ar_ch,4)='Area') ");
						$rs2 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$y' and id_detail='CHJN' ");
					}

					while ($tp = mysqli_fetch_array($rg)) {
						$region = str_replace('Area_', '', $tp['ar_ch']); ?>
						<tr style="border: 1px solid black">
							<td style="vertical-align:middle;text-align:center;width:10;border-bottom:<?php echo $bb ?>"><?php echo $region; ?></td>
							<?php
							$data_ch_sd = 0;
							$lenght = 12;
							for ($msb = 1; $msb <= $lenght; $msb++) {
								$btg = 'b' . $msb;

								$data_ch = 0;
								foreach ($rs2 as $dd => $pt1) {
									if ($pt1['estate'] == $region && $pt1['periode'] == $msb) {
										$data_ch = (float)$pt1['total'];
									}
								}

								$data_ch_sd += $data_ch;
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
							echo '<td style="vertical-align:middle;text-align:right;font-weight:bold;background-color:#ebd691;">' . number_format($data_ch_sd, 0) . '</td>';
							?>

							<?php
							$data_ch_sd = 0;
							$lenght = 12;
							for ($msb = 1; $msb <= $lenght; $msb++) {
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
											if ($msb <= $bln1) {
												$data_ch += (float)$pt1['tgl' . $w];
											} else {
												$data_ch += 0;
											}
										}
									}
								}
								$data_ch_sd += $data_ch;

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
							echo '<td style="vertical-align:middle;text-align:right;font-weight:bold;background-color:#ebd691;">' . number_format($data_ch_sd, 0) . '</td>';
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
$tgl_ahir = date('Y-12-31', strtotime($pi));
// $tgl_ahir = date('Y-m-t', strtotime($pi));

$month = date('m', strtotime($pi));
if (substr($month, 0, 1) == 0) {
	$bulan_aktiv = substr($month, 1);
} else {
	$bulan_aktiv = $month;
}
$interval = DateInterval::createFromDateString('1 month'); // Interval 1 bulan
$period = new DatePeriod(new DateTime($tgl_awal), $interval, new DateTime($tgl_ahir));

$produksi_bln = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan WHERE tahun='$thn1' and id_detail='PRDT' and ket='Aktual' ");
$produksi_hari = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian WHERE tahun='$thn1' and periode='$bln1' and id_detail='PRDT' and ket='Aktual' ");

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
		$bi = 'b' . $bl1;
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
	$x = $th1;
	$y = $th1 - 1;

	$ac1 = mysqli_query($conn, "SELECT * FROM db_curah_hujan WHERE tahun='$x' and periode='$bl1' and estate='$pu' and id_detail='CHJN' ");

	$ac2 = mysqli_query($conn, "SELECT total as total FROM db_curah_hujan WHERE tahun='$y' and periode='$bl1' and estate='$pu' and id_detail='CHJN' ");
	$ch = 0;
	$act = 0;
	if ($key + 1 == (int)$bulan_aktiv) {

		$ch = get_mbsum_tsdhi($w0, $ac1, $pu);
		$act = get_sum_tsdhi($w0, $produksi_hari, $pu);
	} elseif ($key + 1 < (int)$bulan_aktiv) {
		while ($nb4 = mysqli_fetch_array($ac1)) {
			$ch = $nb4['total'];
		}
		// var_dump($bi);
		$act = get_sum_bl($bi, $produksi_bln, $pu);
	}
	$ch1 = $ch;
	$produksi = $act;
	while ($nb4 = mysqli_fetch_array($ac2)) {
		$ch2 = $nb4['total'];
	}


	array_push($rain, array('bln' => $bb, 'produksi' => number_format($produksi, 0, ',', '.'), 'ch1' => round($ch1), 'ch2' => round($ch2)));
}
// var_dump($rain);
?>
<script>
	var options = {
		series: [{
				name: 'Produksi <?= $thn1 ?>',
				type: 'column',
				data: [<?php foreach ($rain as $key => $v) {
									if ($v['produksi'] != null && $v['produksi'] != 0) {
										echo $v['produksi'] . ',';
									}
								} ?>]
			},
			{
				name: 'CH <?= $thn1 ?>',
				type: 'line',
				data: [<?php foreach ($rain as $key => $v) {
									if ($v['ch1'] != null) {
										echo $v['ch1'] . ',';
									}
								} ?>]
			},
			{
				name: 'CH <?= $thn1 - 1 ?>',
				type: 'line',
				data: [<?php foreach ($rain as $key => $v) {
									echo $v['ch2'] . ',';
								} ?>]
			}

		],
		chart: {
			height: 450,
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
			enabledOnSeries: [0],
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
			width: [0, 3, 3],
			curve: 'smooth'
		},
		colors: ['#008FFB', '#F00', '#000'],
		fill: {
			opacity: [0.25, 1, 1],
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
			// type: 'datetime',
			categories: [<?php
										foreach ($rain as $key => $v) {
											$bulan = $v['bln'];
											echo "\"$bulan\",";
										}
										?>]
		},

		yaxis: [{

				// axisTicks: {
				// 	show: true,
				// },
				// axisBorder: {
				// 	show: true,
				// 	color: '#008FFB'
				// },
				// labels: {
				// 	style: {
				// 		colors: '#008FFB',
				// 	}
				// },
				// title: {
				// 	text: "Produksi",
				// 	style: {
				// 		color: '#008FFB',
				// 	}
				// },
				// tooltip: {
				// 	enabled: true
				// }

			},
			{
				opposite: true,
				labels: {
					formatter: function(value) {
						// Format the Y-axis 2 labels as needed and round to 2 decimal places
						return new Intl.NumberFormat('en-US', {
							style: 'decimal',
							minimumFractionDigits: 2,
							maximumFractionDigits: 2,
						}).format(value);
					},
				},
				// axisTicks: {
				// 	show: true,
				// },
				// axisBorder: {
				// 	show: true,
				// 	color: '#008FFB'
				// },
				// labels: {
				// 	style: {
				// 		colors: '#008FFB',
				// 	}
				// },
				// title: {
				// 	text: "Curah Hujan (mm)",
				// 	style: {
				// 		color: '#008FFB',
				// 	}
				// },
				// tooltip: {
				// 	enabled: true
				// }

			}
		]
	};
	var chart = new ApexCharts(document.querySelector("#grafik_rain3"), options);
	chart.render();
</script>


<!-- <script>
	$(document).ready(function() {
		// console.log('ok');
		var table2 = $('#example4').DataTable({
			paging: false,
			bSort: false,
			info: false,
			searching: false,
			fixedColumns: {
				left: 1
			},
			fixedHeader: {
				header: true,
				footer: true
			},

		});

		//=================================================	
	});
</script> -->
<script>
	$(document).ready(function() {
		// console.log('ok');
		var table = $('#example5').DataTable({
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