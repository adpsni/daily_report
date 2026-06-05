<?php include '../../conn.php';
include '../../fungsi.php';
if (isset($_GET['mbh_link'])) {
	$pu = $_GET["pu"];
	$pi = $_GET["pi"];
	$pl = date("d-m-Y", strtotime('-1 day', strtotime($pi)));
	$pst_mbh = $_GET["mbh_link"];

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

	function pst_mbh($cnf5)
	{
		$cnf5 = str_replace("RPNS", "RIPENESS", $cnf5); //8
		$cnf5 = str_replace("UNRP", "UNRIPE", $cnf5); //6
		$cnf5 = str_replace("UNDR", "UNDERRIPE", $cnf5); //9
		$cnf5 = str_replace("OVER", "OVERRIPE", $cnf5); //8
		$cnf5 = str_replace("VCUT", "V-CUT", $cnf5); //11
		$cnf5 = str_replace("LOSE", "% BRONDOL", $cnf5); //9
		$cnf5 = str_replace("KONT", "KONTAMINASI", $cnf5); //11	
		return $cnf5;
	}
	function mbh_link($cnf5)
	{
		$cnf5 = str_replace("RPNS", "tbl_mb_ripeness", $cnf5);
		$cnf5 = str_replace("UNRP", "tbl_mb_unripe", $cnf5);
		$cnf5 = str_replace("UNDR", "tbl_mb_underripe", $cnf5);
		$cnf5 = str_replace("OVER", "tbl_mb_overripe", $cnf5);
		$cnf5 = str_replace("VCUT", "tbl_mb_vcut", $cnf5);
		$cnf5 = str_replace("LOSE", "tbl_mb_brondolan", $cnf5);
		$cnf5 = str_replace("KONT", "tbl_mb_kontaminasi", $cnf5);
		return $cnf5;
	}

	$std = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and id='$pst_mbh' and detail='Excellent' THEN sub1 ELSE 0 END) AS exce1,
	sum(CASE WHEN tahun='$thn1' and id='$pst_mbh' and detail='Excellent' THEN sub2 ELSE 0 END) AS exce2,
	sum(CASE WHEN tahun='$thn1' and id='$pst_mbh' and detail='Good' THEN sub1 ELSE 0 END) AS good1,
	sum(CASE WHEN tahun='$thn1' and id='$pst_mbh' and detail='Good' THEN sub2 ELSE 0 END) AS good2,
	sum(CASE WHEN tahun='$thn1' and id='$pst_mbh' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS sati1,
	sum(CASE WHEN tahun='$thn1' and id='$pst_mbh' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS sati2,
	sum(CASE WHEN tahun='$thn1' and id='$pst_mbh' and detail='Fair' THEN sub1 ELSE 0 END) AS fair1,
	sum(CASE WHEN tahun='$thn1' and id='$pst_mbh' and detail='Fair' THEN sub2 ELSE 0 END) AS fair2,
	sum(CASE WHEN tahun='$thn1' and id='$pst_mbh' and detail='Poor' THEN sub1 ELSE 0 END) AS poor1,
	sum(CASE WHEN tahun='$thn1' and id='$pst_mbh' and detail='Poor' THEN sub2 ELSE 0 END) AS poor2				
                                     FROM db_mutubuah_std  ");
	while ($r = mysqli_fetch_array($std)) {
		$good1 = $r['good1'];
		$good2 = $r['good2'];
		$sati1 = $r['sati1'];
		$sati2 = $r['sati2'];
		$fair1 = $r['fair1'];
		$fair2 = $r['fair2'];
		$poor1 = $r['poor1'];
		$poor2 = $r['poor2'];
	}

	$tgt = mysqli_query($conn, "SELECT sum(sub2) as tgm FROM db_mutubuah_std WHERE tahun='$thn1' and id='$pst_mbh' and detail='Standar' ");
	while ($r = mysqli_fetch_array($tgt)) {
		$tgtp = $r['tgm'];
	}

	$t1 = mysqli_query($conn, "SELECT sum($ptg1) as ptg1, sum($ptg2) as ptg2, sum($tsdhi) as shi FROM 
db_mutubuah where tahun='$thn1' and periode='$bln1' and estate='$pu' and ket='Aktual' and id_detail='$pst_mbh' ");
	while ($r = mysqli_fetch_array($t1)) {
		$mbhhi_act = $r['ptg1'];
		$mbhhl_act = $r['ptg2'];
		$nshi = $r['shi'];
	}

	$bfr0 = mysqli_query($conn, "SELECT * FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and estate='$pu' and ket='Aktual' and id_detail='$pst_mbh' ");
	$jshi = 0;
	for ($ns = 1; $ns <= $w0; $ns++) {
		$tgl = 'tgl' . $ns;

		$a = $bfr0->num_rows - 1;
		$n0 = 0;
		foreach ($bfr0 as $b => $r) {
			$n0 += (float)$r[$tgl];
			if ($b == $a) {
				$x = $n0;
				if ($x == 0) {
					$jshi = $jshi;
				} else {
					$jshi++;
				}
			}
		}
	}
	if ($nshi == 0 or $jshi == 0) {
		$mbhsd_act = 0;
	} else {
		$mbhsd_act = $nshi / $jshi;
	}

	$bfr1 = mysqli_query($conn, "SELECT sum($sbl) as sbl  FROM db_mutubuah_bln WHERE tahun='$thn1' and estate='$pu' and ket='Aktual' and id_detail='$pst_mbh' ");
	while ($bfr2 = mysqli_fetch_array($bfr1)) {
		if ($bfr2['sbl'] == 0) {
			$sbl = 0;
		} else {
			$sbl = $bfr2['sbl'];
		}
	}
	if ($sbl == 0 or $mbhsd_act == 0) {
		$mbhsb_act = 0;
	} else {
		$mbhsb_act = ($sbl + $mbhsd_act) / $bln1;
	}


	if ($mbhhl_act > $poor1     and $mbhhl_act <= $poor2) {
		$fhl = '#FFF';
		$whl = $merah;
	} elseif ($mbhhl_act > $sati1 and $mbhhl_act <= $sati2) {
		$fhl = '#000';
		$whl = $lime;
	} elseif ($mbhhl_act > $fair1 and $mbhhl_act <= $fair2) {
		$fhl = '#000';
		$whl = $kuning;
	} elseif ($mbhhl_act > $good1 and $mbhhl_act <= $good2) {
		$fhl = '#000';
		$whl = $hijau;
	} else {
		$fhl = '#FFF';
		$whl = '';
	}
	if ($mbhhi_act > $poor1     and $mbhhi_act <= $poor2) {
		$fhi = '#FFF';
		$whi = $merah;
	} elseif ($mbhhi_act > $sati1 and $mbhhi_act <= $sati2) {
		$fhi = '#000';
		$whi = $lime;
	} elseif ($mbhhi_act > $fair1 and $mbhhi_act <= $fair2) {
		$fhi = '#000';
		$whi = $kuning;
	} elseif ($mbhhi_act > $good1 and $mbhhi_act <= $good2) {
		$fhi = '#000';
		$whi = $hijau;
	} else {
		$fhi = '#FFF';
		$whi = '';
	}
	if ($mbhsd_act > $poor1     and $mbhsd_act <= $poor2) {
		$fhd = '#FFF';
		$whd = $merah;
	} elseif ($mbhsd_act > $sati1 and $mbhsd_act <= $sati2) {
		$fhd = '#000';
		$whd = $lime;
	} elseif ($mbhsd_act > $fair1 and $mbhsd_act <= $fair2) {
		$fhd = '#000';
		$whd = $kuning;
	} elseif ($mbhsd_act > $good1 and $mbhsd_act <= $good2) {
		$fhd = '#000';
		$whd = $hijau;
	} else {
		$fhd = '#FFF';
		$whd = '';
	}
	if ($mbhsb_act > $poor1     and $mbhsb_act <= $poor2) {
		$fhb = '#FFF';
		$whb = $merah;
	} elseif ($mbhsb_act > $sati1 and $mbhsb_act <= $sati2) {
		$fhb = '#000';
		$whb = $lime;
	} elseif ($mbhsb_act > $fair1 and $mbhsb_act <= $fair2) {
		$fhb = '#000';
		$whb = $kuning;
	} elseif ($mbhsb_act > $good1 and $mbhsb_act <= $good2) {
		$fhb = '#000';
		$whb = $hijau;
	} else {
		$fhb = '#FFF';
		$whb = '';
	}

	if ($mbhhl_act == 0 or $tgtp == 0) {
		$var_mbhhl_act = '';
	} else {
		$var_mbhhl_act = round(($mbhhl_act / $tgtp) * 100, 1);
	}
	if ($mbhhi_act == 0 or $tgtp == 0) {
		$var_mbhhi_act = '';
	} else {
		$var_mbhhi_act = round(($mbhhi_act / $tgtp) * 100, 1);
	}
	if ($mbhhi_act == 0 or $mbhhl_act == 0 or $tgtp == 0) {
		$var_hihl = '';
	} else {
		$var_hihl = round(((($mbhhi_act / $tgtp) * 100) - (($mbhhl_act / $tgtp) * 100)), 1);
	}
	if ($mbhsd_act == 0 or $tgtp == 0) {
		$var_mbhsd_act = '';
	} else {
		$var_mbhsd_act = round(($mbhsd_act / $tgtp) * 100, 1);
	}
	if ($mbhsb_act == 0 or $tgtp == 0) {
		$var_mbhsb_act = '';
	} else {
		$var_mbhsb_act = round(($mbhsb_act / $tgtp) * 100, 1);
	}

	if ($pst_mbh == 'UNRP' or $pst_mbh == 'UNDR' or $pst_mbh == 'VCUT' or $pst_mbh == 'KONT') {
		$clr1 = '#F00';
		$nt1 = '▲';
		$clr2 = '#0F0';
		$nt2 = '▼';
	} else {
		$clr1 = '#0F0';
		$nt1 = '▲';
		$clr2 = '#F00';
		$nt2 = '▼';
	}
	$url_mutubuah = 'mutu_buah_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
?>
	<div class="card-body pt-0" style="background:#FFF"> <!-- #375623 -->
		<div class="row">
			<div class="col-12">
				<h6 class="card-title">
					<table style='border-collapse: collapse;' border='0' width="100%">
						<td width="30px"></td>
						<td>
							<div>
								<span style="margin-left:2px"></span>
								<u><?php echo pst_mbh($pst_mbh) ?> Bi</u>
							</div>
							<div class="mt-3">
								<span class="fw-bold text-dark">diupdate Maks Jam 11:00</span>
							</div>
						</td>
						<td style="width:150px;">
							<a target="_blank" href="<?= $url_mutubuah . mbh_link($pst_mbh) ?>" class="btn btn-danger">Link Detail</a>
						</td>
					</table>
				</h6>
				<div id="grafik-mutu-buah"></div>
			</div>
		</div>
	</div>

	<div class="card-body pt-0" style="background:#FFF"> <!-- #7030A0 -->
		<div class="row">
			<div class="col-12">
				<h3 class="card-title" align="left">
					<?php echo "Target % : " . round($tgtp, 2); ?>
					<table id="example" class="table table-hover" width="100%">
						<thead class="bg-primary">
							<tr class="text-white bg-primary" style="border: 1px solid black">
								<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Uraian</th>
								<!-- <th style="vertical-align:middle;text-align:center">Sat</th> -->
								<th style="vertical-align:middle;text-align:center">HL</th>
								<th style="vertical-align:middle;text-align:center">Hi</th>
								<th style="vertical-align:middle;text-align:center" colspan="2">Hi-HL</th>
								<th style="vertical-align:middle;text-align:center">sdHi</th>
								<th style="vertical-align:middle;text-align:center">sdBi</th>
							</tr>
						</thead>
						<tbody>
							<td class="td" style="vertical-align:middle;text-align:center">Aktual</td>
							<!-- <td class="td" style="vertical-align:middle;text-align:center">%</td> -->
							<td class="td" style="vertical-align:middle;text-align:right;background:<?php echo $whl ?>;color:<?php echo $fhl ?>"><?php echo round($mbhhl_act, 2); ?></td>
							<td class="td" style="vertical-align:middle;text-align:right;background:<?php echo $whi ?>;color:<?php echo $fhi ?>"><?php echo round($mbhhi_act, 2); ?></td>
							<td class="td" style="vertical-align:middle;text-align:center;color:<?php if (($mbhhi_act - $mbhhl_act) > 0) {
																									echo $clr1;
																								} else {
																									echo $clr2;
																								} ?>">
								<?php if (($mbhhi_act - $mbhhl_act) > 0) {
									echo $nt1;
								} elseif (($mbhhi_act - $mbhhl_act) < 0) {
									echo $nt2;
								} else {
									echo '';
								} ?></td>
							<td class="td" style="vertical-align:middle;text-align:right"><?php echo round($mbhhi_act - $mbhhl_act, 2); ?></td>
							<td class="td" style="vertical-align:middle;text-align:right;background:<?php echo $whd ?>;color:<?php echo $fhd ?>"><?php echo round($mbhsd_act, 2); ?></td>
							<td class="td" style="vertical-align:middle;text-align:right;background:<?php echo $whb ?>;color:<?php echo $fhb ?>"><?php echo round($mbhsb_act, 2); ?></td>
							<tr>
								<td class="td" style="vertical-align:middle;text-align:center">Ach</td>
								<!-- <td class="td" style="vertical-align:middle;text-align:center">%</td> -->
								<td class="td" style="vertical-align:middle;text-align:right;
background:<?php if ($pst_mbh == 'RPNS' or $pst_mbh == 'LOSE') {
				echo bg_grwn($var_mbhhl_act);
			} else {
				echo bg_grwn_min($var_mbhhl_act);
			} ?>;
color:<?php if ($pst_mbh == 'RPNS' or $pst_mbh == 'LOSE') {
			echo fn_font($var_mbhhl_act);
		} else {
			echo fn_font_min($var_mbhhl_act);
		} ?>">
									<?php echo $var_mbhhl_act; ?></td>
								<td class="td" style="vertical-align:middle;text-align:right;
background:<?php if ($pst_mbh == 'RPNS' or $pst_mbh == 'LOSE') {
				echo bg_grwn($var_mbhhi_act);
			} else {
				echo bg_grwn_min($var_mbhhi_act);
			} ?>;
color:<?php if ($pst_mbh == 'RPNS' or $pst_mbh == 'LOSE') {
			echo fn_font($var_mbhhi_act);
		} else {
			echo fn_font_min($var_mbhhi_act);
		} ?>">
									<?php echo $var_mbhhi_act ?></td>
								<td class="td" style="vertical-align:middle;text-align:center;color:<?php if (($var_mbhhi_act - $var_mbhhl_act) > 0) {
																										echo $clr1;
																									} else {
																										echo $clr2;
																									} ?>">
									<?php if (($var_mbhhi_act - $var_mbhhl_act) > 0) {
										echo $nt1;
									} elseif (($var_mbhhi_act - $var_mbhhl_act) < 0) {
										echo $nt2;
									} else {
										echo '';
									} ?></td>
								<td class="td" style="vertical-align:middle;text-align:right"><?php echo $var_hihl ?></td>
								<td class="td" style="vertical-align:middle;text-align:right;
background:<?php if ($pst_mbh == 'RPNS' or $pst_mbh == 'LOSE') {
				echo bg_grwn($var_mbhsd_act);
			} else {
				echo bg_grwn_min($var_mbhsd_act);
			} ?>;
color:<?php if ($pst_mbh == 'RPNS' or $pst_mbh == 'LOSE') {
			echo fn_font($var_mbhsd_act);
		} else {
			echo fn_font_min($var_mbhsd_act);
		} ?>">
									<?php echo $var_mbhsd_act ?></td>
								<td class="td" style="vertical-align:middle;text-align:right;
background:<?php if ($pst_mbh == 'RPNS' or $pst_mbh == 'LOSE') {
				echo bg_grwn($var_mbhsb_act);
			} else {
				echo bg_grwn_min($var_mbhsb_act);
			} ?>;
color:<?php if ($pst_mbh == 'RPNS' or $pst_mbh == 'LOSE') {
			echo fn_font($var_mbhsb_act);
		} else {
			echo fn_font_min($var_mbhsb_act);
		} ?>">
									<?php echo $var_mbhsb_act ?></td>
							</tr>
						</tbody>
					</table>
			</div>
		</div>
	</div>
	<?php
	$tgl_mulai2 = date("d-m-Y", strtotime('-31 day', strtotime($pi)));
	$tgl_akhir2 = date('t-m-Y', strtotime($tgl_mulai2));
	$tgl_mulai1 = date('01-m-Y', strtotime($pi));
	$tgl_akhir1 = date("d-m-Y", strtotime($pi));
	if (substr(substr($tgl_mulai1, 3, 2), 0, 1) == 0) {
		$xbln1 = substr(substr($tgl_mulai1, 3, 2), 1);
	} else {
		$xbln1 = substr($tgl_mulai1, 3, 2);
	}
	if (substr(substr($tgl_mulai2, 3, 2), 0, 1) == 0) {
		$xbln2 = substr(substr($tgl_mulai2, 3, 2), 1);
	} else {
		$xbln2 = substr($tgl_mulai2, 3, 2);
	}
	$xthn1 = substr($tgl_mulai1, 6, 4);
	$xthn2 = substr($tgl_mulai2, 6, 4);
	for ($ms2 = substr($tgl_mulai2, 0, 2); $ms2 <= substr($tgl_akhir2, 0, 2); $ms2++) {
		$fr2 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$xthn2' and periode='$xbln2' and tgl='$ms2' and ket<>'M' and ket<>'L' ");
		while ($f2 = mysqli_fetch_array($fr2)) {
			$result2[] = $f2;
		}
	}
	for ($ms1 = substr($tgl_mulai1, 0, 2); $ms1 <= substr($tgl_akhir1, 0, 2); $ms1++) {
		$fr1 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$xthn1' and periode='$xbln1' and tgl='$ms1' and ket<>'M' and ket<>'L' ");
		while ($f1 = mysqli_fetch_array($fr1)) {
			$result1[] = $f1;
		}
	}

	$data1 = array();
	$data2 = array();
	$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$xthn2' and periode='$xbln2'");
	$ac4 = mysqli_query($conn, "SELECT * FROM db_mutubuah WHERE tahun='$xthn2' and periode='$xbln2' and estate='$pu' and ket='Aktual' and id_detail='$pst_mbh' ");
	foreach ($result2 as $x2) {
		$tgl = 'tgl' . $x2['tgl'];
		while ($r = mysqli_fetch_array($fr0)) {
			if ($fr['tgl'] == $x2['tgl']) {
				$ml = $fr['ket'];
			}
		}
		$a = $ac4->num_rows - 1;
		$act4 = 0;
		foreach ($ac4 as $b => $r1) {
			$act4 += (float)$r1[$tgl];
			if ($b == $a) {
				$dact = $act4;
			}
		}

		if ($ml == '') {
			array_push($data2, array('dtgl' => $x2['tgl'], 'dbgt' => round($tgtp, 2), 'dact' => round($dact, 2)));
		}
	}
	$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$xthn1' and periode='$xbln1'");
	$ac4 = mysqli_query($conn, "SELECT * FROM db_mutubuah WHERE tahun='$xthn1' and periode='$xbln1' and estate='$pu' and ket='Aktual' and id_detail='$pst_mbh' ");
	foreach ($result1 as $x1) {
		$tgl = 'tgl' . $x1['tgl'];
		while ($r = mysqli_fetch_array($fr0)) {
			if ($fr['tgl'] == $x1['tgl']) {
				$ml = $fr['ket'];
			}
		}
		$a = $ac4->num_rows - 1;
		$act4 = 0;
		foreach ($ac4 as $b => $r1) {
			$act4 += (float)$r1[$tgl];
			if ($b == $a) {
				$dact = $act4;
			}
		}
		if ($ml == '') {
			array_push($data1, array('dtgl' => $x1['tgl'], 'dbgt' => round($tgtp, 2), 'dact' => round($dact, 2)));
		}
	}


	?>

	<script>
		var options = {
			series: [{
				name: ' Standar',
				data: [<?php foreach ($data2 as $key => $v2) {
							echo $v2['dbgt'] . ",";
						}
						foreach ($data1 as $key => $v1) {
							echo $v1['dbgt'] . ",";
						} ?>],
			}, {
				name: ' Aktual',
				data: [<?php foreach ($data2 as $key => $v2) {
							echo $v2['dact'] . ",";
						}
						foreach ($data1 as $key => $v1) {
							echo $v1['dact'] . ",";
						} ?>]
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
				curve: 'smooth',
				width: 2
			},
			legend: {
				position: 'bottom',
				horizontalAlign: 'right',
				offsetX: 40
			},
			xaxis: {
				type: 'date',
				lines: {
					show: false
				},
				labels: {
					show: true
				},
				categories: [<?php foreach ($data2 as $key => $v2) {
									echo $v2['dtgl'] . ",";
								}
								foreach ($data1 as $key => $v1) {
									echo $v1['dtgl'] . ",";
								} ?>]
			},
			tooltip: {
				x: {
					format: 'dd'
				},
			},
		};
		var chart = new ApexCharts(document.querySelector("#grafik-mutu-buah"), options);
		chart.render();
	</script>
<?php } ?>