<?php
include '../../conn.php';
include '../../fungsi_new.php';
include '../../function/get_lhpp.php';
if (isset($_GET['lap_oer'])) {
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
	if ($bln1 == '1') {
		$bln2 = '0';
	} else {
		$bln2 = $bln1 - 1;
	}
	$thn2 = $thn1 - 1;


	$tsdhi = sdhi($w0);
	$bl = 'b' . $bln2;
	$bi = 'b' . $bln1;
?>
	<div class="card-body pt-0 bg-white">
		<div class="row">
			<div class="col-md-12">
				<div id="grafik_oer2"></div>
			</div>
		</div>
		<div class="row mt-1">
			<span class="fw-bold" style="font-size: 18px;">PRODUKSI <?= strtoupper($_GET['lap_oer']) ?> - SDHI</span>
			<div class="table-responsive">
				<table id="example" class="table-hover table-bordered" width="100%">
					<thead style="background-color:#009999;">
						<tr class="text-white">
							<?php $sat = $_GET['lap_oer'] == 'oer' || $_GET['lap_oer'] == 'ker' ? '%' : 'TON';
							?>
							<th class="py-3" style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
							<th class="py-3" style="vertical-align:middle;text-align:center" rowspan="2">BGT SDHI<br>(<?= $sat ?>)</th>
							<th class="py-3" style="vertical-align:middle;text-align:center" colspan="3" nowrap>AKTUAL SDHI (<?= $sat ?>)</th>
							<th class="py-3" style="vertical-align:middle;text-align:center" rowspan="2">%BGT</th>

						<tr class="text-white">
							<th class="py-3" style="vertical-align:middle;text-align:center">BL</th>
							<th class="py-3" style="vertical-align:middle;text-align:center">BI</th>
							<th class="py-3" style="vertical-align:middle;text-align:center">VAR</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$tahun_sekarang = date('Y');
						$data_reg = get_mill($pu);
						$rg = $data_reg['data_region'];
						$where = $data_reg['where'];

						$field = field('Mill');
						$field_harian = $field['hari'];
						$field_bulanan = $field['bulan'];
						$field_mill_bgt = $field['field_mill_bgt'];
						$field_tbl_external = $field['hari_tbl_external'];

						$tbl_tbs_olah = get_lhpp_actual('TOLH', $thn1, $xb0, $w0);
						// $tbl_tbs_olah_bl = get_lhpp_actual('TOLH', $thn1, $xb2, $w0);

						$query = "SELECT COUNT(tgl) AS tgl FROM db_tgl WHERE tahun='$thn1' AND periode='$bln1' and ket NOT IN('M','L')";
						$result = mysqli_query($conn, $query);
						$data = mysqli_fetch_assoc($result);
						$hk_bi = $data['tgl'];

						$query2 = "SELECT COUNT(tgl) AS hke_terpakai FROM db_tgl WHERE tahun='$thn1' AND periode='$bln1' AND ket='' AND tgl BETWEEN 1 AND $w0";
						$result2 = mysqli_query($conn, $query2);
						$data2 = mysqli_fetch_assoc($result2);
						$hke_terpakai = $data2['hke_terpakai'];

						$data = [];
						$lap_oer = $_GET['lap_oer'];
						if ($lap_oer == 'oer') {
							$tbl_cpok = get_lhpp_actual('CPOK', $thn1, $xb0, $w0);
							// $tbl_cpok_bl = get_lhpp_actual('CPOK', $thn1, $xb2, $w0);

							$bgt_oer_ker = get_lhpp_budget_produksi($thn1, $xb0, $w0);

							$tbl_cpok_bln_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='CPOK' AND $where");

							$tbl_tbo_bln_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='TOLH' AND $where");

							foreach ($rg as $key => $tp) {
								$data[$key] = $tp;
								$region = $tp['nama_region'];
								$bgt =	get_sum_value_mill_var('bgt_oer_setahun', $bgt_oer_ker, $region);
								$cpo = get_sum_tsdhi_mill($w0, $tbl_cpok, $region);
								$tbo = get_sum_tsdhi_mill($w0, $tbl_tbs_olah, $region);
								$sdhi = bagi_kali_2v_100($cpo, $tbo);

								$cpo_bulan_lalu = get_sum_bi_mill($bl, $tbl_cpok_bln_thl, $region);
								$tbo_bulan_lalu = get_sum_bi_mill($bl, $tbl_tbo_bln_thl, $region);
								$rata_rata_cpo = pembagian($cpo_bulan_lalu, $hk_bi);
								$rata_rata_tbo = pembagian($tbo_bulan_lalu, $hk_bi);
								$cpo_bl = $rata_rata_cpo * $hke_terpakai;
								$tbo_bl = $rata_rata_tbo * $hke_terpakai;
								$sdhi_bl = bagi_kali_2v_100($cpo_bl, $tbo_bl);

								$var = $sdhi - $sdhi_bl;
								$persen_bgt = bagi_kali_2v_100($sdhi, $bgt);


								$data[$key] += ['bgt' => number_format($bgt, 2, ',', '.'), 'sdhi_bl' => number_format($sdhi_bl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'var' => number_format($var, 2, ',', '.'), 'persen_bgt' => number_format($persen_bgt, 2, ',', '.')];
							}
						} elseif ($lap_oer == 'ker') {
							$tbl_ker = get_lhpp_actual('KRNL', $thn1, $xb0, $w0);
							// $tbl_ker_bl = get_lhpp_actual('KRNL', $thn1, $xb2, $w0);

							$bgt_oer_ker = get_lhpp_budget_produksi($thn1, $xb0, $w0);

							$tbl_ker_bln_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='KRNL' AND $where");

							$tbl_tbo_bln_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='TOLH' AND $where");

							foreach ($rg as $key => $tp) {
								$data[$key] = $tp;
								$region = $tp['nama_region'];
								$bgt =	get_sum_value_mill_var('bgt_ker_setahun', $bgt_oer_ker, $region);
								$ker = get_sum_tsdhi_mill($w0, $tbl_ker, $region);
								$tbo = get_sum_tsdhi_mill($w0, $tbl_tbs_olah, $region);
								$sdhi = bagi_kali_2v_100($ker, $tbo);

								$ker_bulan_lalu = get_sum_bi_mill($bl, $tbl_ker_bln_thl, $region);
								$tbo_bulan_lalu = get_sum_bi_mill($bl, $tbl_tbo_bln_thl, $region);
								$rata_rata_ker = pembagian($ker_bulan_lalu, $hk_bi);
								$rata_rata_tbo = pembagian($tbo_bulan_lalu, $hk_bi);
								$ker_bl = $rata_rata_ker * $hke_terpakai;
								$tbo_bl = $rata_rata_tbo * $hke_terpakai;
								$sdhi_bl = bagi_kali_2v_100($ker_bl, $tbo_bl);

								$var = $sdhi - $sdhi_bl;
								$persen_bgt = bagi_kali_2v_100($sdhi, $bgt);


								$data[$key] += ['bgt' => number_format($bgt, 2, ',', '.'), 'sdhi_bl' => number_format($sdhi_bl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'var' => number_format($var, 2, ',', '.'), 'persen_bgt' => number_format($persen_bgt, 2, ',', '.')];
							}
						} elseif ($lap_oer == 'cpo') {
							$tbl_cpok = get_lhpp_actual('CPOK', $thn1, $xb0, $w0);
							// $tbl_cpok_bl = get_lhpp_actual('CPOK', $thn1, $xb2, $w0);

							$tbl_budget_cpo = get_lhpp_budget2('CPOK', $thn1, $xb0, $w0);

							$tbl_cpok_bln_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='CPOK' AND $where");

							foreach ($rg as $key => $tp) {
								$data[$key] = $tp;
								$region = $tp['nama_region'];

								$bgt = get_sum_tsdhi_mill($w0, $tbl_budget_cpo, $region);
								$sdhi = get_sum_tsdhi_mill($w0, $tbl_cpok, $region);

								$cpo_bulan_lalu = get_sum_bi_mill($bl, $tbl_cpok_bln_thl, $region);
								$rata_rata_cpo = pembagian($cpo_bulan_lalu, $hk_bi);
								$sdhi_bl = $rata_rata_cpo * $hke_terpakai;

								$var = $sdhi - $sdhi_bl;
								$persen_bgt = bagi_kali_2v_100($sdhi, $bgt);


								$data[$key] += ['bgt' => number_format($bgt, 0, ',', '.'), 'sdhi_bl' => number_format($sdhi_bl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.'), 'persen_bgt' => number_format($persen_bgt, 0, ',', '.')];
							}
						} else {
							$tbl_ker = get_lhpp_actual('KRNL', $thn1, $xb0, $w0);
							// $tbl_ker_bl = get_lhpp_actual('KRNL', $thn1, $xb2, $w0);

							$tbl_budget_ker = get_lhpp_budget2('KRNL', $thn1, $xb0, $w0);

							$tbl_ker_bln_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='KRNL' AND $where");
							foreach ($rg as $key => $tp) {
								$data[$key] = $tp;
								$region = $tp['nama_region'];
								$bgt = get_sum_tsdhi_mill($w0, $tbl_budget_ker, $region);
								$sdhi = get_sum_tsdhi_mill($w0, $tbl_ker, $region);

								$ker_bulan_lalu = get_sum_bi_mill($bl, $tbl_ker_bln_thl, $region);
								$rata_rata_ker = pembagian($ker_bulan_lalu, $hk_bi);
								$sdhi_bl = $rata_rata_ker * $hke_terpakai;

								$var = $sdhi - $sdhi_bl;
								$persen_bgt = bagi_kali_2v_100($sdhi, $bgt);


								$data[$key] += ['bgt' => number_format($bgt, 0, ',', '.'), 'sdhi_bl' => number_format($sdhi_bl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.'), 'persen_bgt' => number_format($persen_bgt, 0, ',', '.')];
							}
						}
						// NAMA REGION


						foreach ($data as $key => $row) {
							$style = strukturColor($key, $row['nama_region'], 'BGA', 'strong');
							$bb = $style['bb'];
							$tebal = $style['tebal'];
							if ($row['var'] == '0' || $row['var'] == '0,00') {
								$var_color = '';
								$var_bgColor = $bb;
							} elseif ($row['var'] < '0' || $row['var'] < '0,00') {
								$var_color = 'white';
								$var_bgColor = 'red';
							} elseif ($row['var'] > '0' || $row['var'] > '0,00') {
								$var_color = 'black';
								$var_bgColor = 'lime';
							}

							if ($row['persen_bgt'] == '0' || $row['persen_bgt'] == '0,00') {
								$persen_bgColor = $bb;
								$persen_color = '';
							} elseif ($row['persen_bgt'] < 90) {
								$persen_bgColor = 'red';
								$persen_color = 'white';
							} elseif ($row['persen_bgt'] > 99) {
								$persen_bgColor = 'lime';
								$persen_color = 'black';
							} else {
								$persen_bgColor = 'yellow';
								$persen_color = 'black';
							}

						?>
							<tr class="<?php echo $tebal ?>" style="border: 1px solid black">
								<td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($row['nama_region']); ?></td>
								<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?= $row['bgt'] == '0' || $row['bgt'] == '0,00' ? '' : $row['bgt']; ?></td>

								<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?= $row['sdhi_bl'] == '0' || $row['sdhi_bl'] == '0,00' ? '' : $row['sdhi_bl']; ?></td>

								<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?= $row['sdhi'] == '0' || $row['sdhi'] == '0,00' ? '' : $row['sdhi']; ?></td>

								<td style="vertical-align:middle;text-align:right;background-color:<?= $var_bgColor ?>;color:<?= $var_color ?>"><?= $row['var'] == '0' || $row['var'] == '0,00' ? '' : $row['var']; ?></td>

								<td style="vertical-align:middle;text-align:right;background-color:<?= $persen_bgColor ?>;color:<?= $persen_color ?>"><?= $row['persen_bgt'] == '0' || $row['persen_bgt'] == '0,00' ? '' : $row['persen_bgt']; ?></td>
							</tr>
						<?php } ?>
					</tbody>
				</table>
			</div>

		</div>
	</div>

	<?php

	$lap_oer2 = array();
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
			$bi = 'b' . $bl1;
		} else {
			$bl1 = $bln;
		}


		$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$th1' and periode='$bl1' and tgl='$tg2' ");
		while ($r = mysqli_fetch_array($fr0)) {
			$ml = $r['ket'];
		}

		if ($lap_oer == 'oer') {
			$bgt =	get_sum_value_mill_var('bgt_oer_setahun', $bgt_oer_ker, $pu);
			$cpo = get_sum_hi_mill($tg1, $tbl_cpok, $pu);
			$tbo = get_sum_hi_mill($tg1, $tbl_tbs_olah, $pu);
			$sdhi = bagi_kali_2v_100($cpo, $tbo);

			$cpo_bulan_lalu = get_sum_bi_mill($bl, $tbl_cpok_bln_thl, $pu);
			$tbo_bulan_lalu = get_sum_bi_mill($bl, $tbl_tbo_bln_thl, $pu);
			$rata_rata_cpo = pembagian($cpo_bulan_lalu, $hk_bi);
			$rata_rata_tbo = pembagian($tbo_bulan_lalu, $hk_bi);
			$sdhi_bl = bagi_kali_2v_100($rata_rata_cpo, $rata_rata_tbo);

			if ($ml == '') {
				array_push($lap_oer2, array('tgl' => $tg2, 'bgt' => round($bgt, 2), 'sdhi' => round($sdhi, 2), 'sdhi_bl' => round($sdhi_bl, 2),));
			}
		} elseif ($lap_oer == 'ker') {
			$bgt =	get_sum_value_mill_var('bgt_ker_setahun', $bgt_oer_ker, $pu);
			$ker = get_sum_hi_mill($tg1, $tbl_ker, $pu);
			$tbo = get_sum_hi_mill($tg1, $tbl_tbs_olah, $pu);
			$sdhi = bagi_kali_2v_100($ker, $tbo);

			$ker_bulan_lalu = get_sum_bi_mill($bl, $tbl_ker_bln_thl, $pu);
			$tbo_bulan_lalu = get_sum_bi_mill($bl, $tbl_tbo_bln_thl, $pu);
			$rata_rata_ker = pembagian($ker_bulan_lalu, $hk_bi);
			$rata_rata_tbo = pembagian($tbo_bulan_lalu, $hk_bi);
			$sdhi_bl = bagi_kali_2v_100($rata_rata_ker, $rata_rata_tbo);

			if ($ml == '') {
				array_push($lap_oer2, array('tgl' => $tg2, 'bgt' => round($bgt, 2), 'sdhi' => round($sdhi, 2), 'sdhi_bl' => round($sdhi_bl, 2),));
			}
		} elseif ($lap_oer == 'cpo') {
			$bgt = get_sum_hi_mill($tg1, $tbl_budget_cpo, $pu);
			$sdhi = get_sum_hi_mill($tg1, $tbl_cpok, $pu);

			$cpo_bulan_lalu = get_sum_bi_mill($bl, $tbl_cpok_bln_thl, $pu);
			$sdhi_bl = pembagian($cpo_bulan_lalu, $hk_bi);

			if ($ml == '') {
				array_push($lap_oer2, array('tgl' => $tg2, 'bgt' => round($bgt, 0), 'sdhi' => round($sdhi, 0), 'sdhi_bl' => round($sdhi_bl, 0),));
			}
		} else {
			$bgt = get_sum_hi_mill($tg1, $tbl_budget_ker, $pu);
			$sdhi = get_sum_hi_mill($tg1, $tbl_ker, $pu);

			$ker_bulan_lalu = get_sum_bi_mill($bl, $tbl_ker_bln_thl, $pu);
			$sdhi_bl = pembagian($ker_bulan_lalu, $hk_bi);

			if ($ml == '') {
				array_push($lap_oer2, array('tgl' => $tg2, 'bgt' => round($bgt, 0), 'sdhi' => round($sdhi, 0), 'sdhi_bl' => round($sdhi_bl, 0),));
			}
		}
	}

	?>


	<script>
		var options = {
			series: [{
				name: 'Budget',
				data: [<?php foreach ($lap_oer2 as $key => $v) {
									echo $v['bgt'] . ',';
								} ?>],
			}, {
				name: 'Aktual BL',
				data: [<?php foreach ($lap_oer2 as $key => $v) {
									echo $v['sdhi_bl'] . ',';
								} ?>],
			}, {
				name: 'Aktual BI',
				data: [<?php foreach ($lap_oer2 as $key => $v) {
									echo $v['sdhi'] . ',';
								} ?>],
			}],
			chart: {
				height: 350,
				type: 'area'
			},
			chart: {
				height: 350,
				type: 'area'
			},
			display: false,
			markers: {
				size: 0
			},
			colors: ['#000', '#a3e657', '#F00'], // warna per batang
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
				categories: [<?php foreach ($lap_oer2 as $key => $v) {
												echo $v['tgl'] . ',';
											} ?>]
			},
			// tooltip: {
			// 	x: {
			// 		format: 'dd/MM/yy HH:mm'
			// 	},
			// },
		};

		var chart = new ApexCharts(document.querySelector("#grafik_oer2"), options);
		chart.render();
	</script>

<?php
}
?>