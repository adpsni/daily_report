<?php
include '../../conn.php';
include '../../function/get_lhpp.php';
include '../../fungsi_new.php';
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
	// $bln = date('m', strtotime('-1 month', strtotime($pi)));
	// if (substr($bln, 0, 1) == 0) {
	// 	$bln2 = substr($bln, 1);
	// } else {
	// 	$bln2 = $bln;
	// }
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


	<div class="card-body pt-0 bg-white"> <!-- #008B8B -->
		<div class="row">
			<div class="col-md-12">
				<div id="grafik_oer1"></div>
			</div>
		</div>
		<div class="row mt-1">
			<span class="fw-bold" style="font-size: 18px;">PRODUKSI <?= strtoupper($_GET['lap_oer']) ?> - HARI INI</span>
			<div class="table-responsive">
				<table id="example" class="table-hover table-bordered" width="100%">
					<thead style="background-color:#009999;">
						<tr class="text-white">
							<?php $sat = $_GET['lap_oer'] == 'oer' || $_GET['lap_oer'] == 'ker' ? '%' : 'TON'; ?>
							<th class="py-3" style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
							<th class="py-3" style="vertical-align:middle;text-align:center" rowspan="2">BGT HI<br>(<?= $sat ?>)</th>
							<th class="py-3" style="vertical-align:middle;text-align:center" colspan="3">AKTUAL (<?= $sat ?>)</th>
							<th class="py-3" style="vertical-align:middle;text-align:center" rowspan="2">%BGT</th>

						<tr class="text-white">
							<th class="py-3" style="vertical-align:middle;text-align:center">HL</th>
							<th class="py-3" style="vertical-align:middle;text-align:center">HI</th>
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

						$data = [];
						$lap_oer = $_GET['lap_oer'];

						if ($lap_oer == 'oer') {
							$tbl_cpok = get_lhpp_actual('CPOK', $thn1, $xb0, $w0);
							$bgt_oer_ker = get_lhpp_budget_produksi($thn1, $xb0, $w0);
						
							foreach ($rg as $key => $tp) {
								$data[$key] = $tp;
								$region = $tp['nama_region'];
							$bgt =	get_sum_value_mill_var('bgt_oer_setahun',$bgt_oer_ker, $region);
								$cpo = get_sum_hi_mill($ptg1, $tbl_cpok, $region);
								$tbo = get_sum_hi_mill($ptg1, $tbl_tbs_olah, $region);

								$cpo2 = get_sum_hi_mill($ptg2, $tbl_cpok, $region);
								$tbo2 = get_sum_hi_mill($ptg2, $tbl_tbs_olah, $region);

								$hi = bagi_kali_2v_100($cpo, $tbo);
								$hl = bagi_kali_2v_100($cpo2, $tbo2);
								$persen_bgt = ach($hi, $bgt);
								$var = $hi - $hl;

								$data[$key] += ['bgt' => number_format($bgt, 2, ',', '.'), 'hl' => number_format($hl, 2, ',', '.'), 'hi' => $hl = number_format($hi, 2, ',', '.'), 'var' => number_format($var, 2, ',', '.'), 'persen_bgt' => number_format($persen_bgt, 2, ',', '.')];
							}
						} elseif ($lap_oer == 'ker') {
							$tbl_ker = get_lhpp_actual('KRNL', $thn1, $xb0, $w0);

							$bgt_oer_ker = get_lhpp_budget_produksi($thn1, $xb0, $w0);

							foreach ($rg as $key => $tp) {
								$data[$key] = $tp;
								$region = $tp['nama_region'];
									$bgt =	get_sum_value_mill_var('bgt_ker_setahun',$bgt_oer_ker, $region);
								$ker = get_sum_hi_mill($ptg1, $tbl_ker, $region);
								$tbo = get_sum_hi_mill($ptg1, $tbl_tbs_olah, $region);

								$ker2 = get_sum_hi_mill($ptg2, $tbl_ker, $region);
								$tbo2 = get_sum_hi_mill($ptg2, $tbl_tbs_olah, $region);

								$hi = bagi_kali_2v_100($ker, $tbo);
								$hl = bagi_kali_2v_100($ker2, $tbo2);
								$persen_bgt = ach($hi, $bgt);
								$var = $hi - $hl;

								$data[$key] += ['bgt' => number_format($bgt, 2, ',', '.'), 'hl' => number_format($hl, 2, ',', '.'), 'hi' => $hl = number_format($hi, 2, ',', '.'), 'var' => number_format($var, 2, ',', '.'), 'persen_bgt' => number_format($persen_bgt, 2, ',', '.')];
							}
						} elseif ($lap_oer == 'cpo') {
							$tbl_cpok = get_lhpp_actual('CPOK', $thn1, $xb0, $w0);
							$tbl_budget_cpo = get_lhpp_budget2('CPOK', $thn1, $xb0, $w0);

							foreach ($rg as $key => $tp) {
								$data[$key] = $tp;
								$region = $tp['nama_region'];
								$bgt = get_sum_hi_mill($ptg1, $tbl_budget_cpo, $region);
								$hi = get_sum_hi_mill($ptg1, $tbl_cpok, $region);
								$hl = get_sum_hi_mill($ptg2, $tbl_cpok, $region);
								$var = $hi - $hl;
								$persen_bgt = ach($hi, $bgt);

								$data[$key] += ['bgt' => number_format($bgt, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'hi' => $hl = number_format($hi, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.'), 'persen_bgt' => number_format($persen_bgt, 0, ',', '.')];
							}
						} else {
							$tbl_ker = get_lhpp_actual('KRNL', $thn1, $xb0, $w0);
							$tbl_budget_kernel = get_lhpp_budget2('KRNL', $thn1, $xb0, $w0);
							foreach ($rg as $key => $tp) {
								$data[$key] = $tp;
								$region = $tp['nama_region'];
								$bgt = get_sum_hi_mill($ptg1, $tbl_budget_kernel, $region);
								$hi = get_sum_hi_mill($ptg1, $tbl_ker, $region);
								$hl = get_sum_hi_mill($ptg2, $tbl_ker, $region);
								$var = $hi - $hl;
								$persen_bgt = ach($hi, $bgt);

								$data[$key] += ['bgt' => number_format($bgt, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'hi' => $hl = number_format($hi, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.'), 'persen_bgt' => number_format($persen_bgt, 0, ',', '.')];
							}
						}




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
								<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?= $row['hl'] == '0' || $row['hl'] == '0,00' ? '' : $row['hl']; ?></td>
								<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?= $row['hi'] == '0' || $row['hi'] == '0,00' ? '' : $row['hi']; ?></td>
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
	$fr0 = mysqli_query($conn, "SELECT ket as ket FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl ='$tanggal'");
	$ket = mysqli_fetch_array($fr0);
	if ($lap_oer == 'oer') {
		$bgt =	get_sum_value_mill_var('bgt_oer_setahun',$bgt_oer_ker, $pu);
		$cpo = get_sum_hi_mill($ptg1, $tbl_cpok, $pu);
		$tbo = get_sum_hi_mill($ptg1, $tbl_tbs_olah, $pu);

		$cpo2 = get_sum_hi_mill($ptg2, $tbl_cpok, $pu);
		$tbo2 = get_sum_hi_mill($ptg2, $tbl_tbs_olah, $pu);

		$hi = bagi_kali_2v_100($cpo, $tbo);
		$hl = bagi_kali_2v_100($cpo2, $tbo2);

		$bgt = round($bgt, 2);
		$hi = round($hi, 2);
		$hl = round($hl, 2);
		if ($ket == '') {
			$bgt = $bgt;
		} else {
			$bgt = '';
		}
	} elseif ($lap_oer == 'ker') {
		$bgt =	get_sum_value_mill_var('bgt_ker_setahun',$bgt_oer_ker, $pu);
		$cpo = get_sum_hi_mill($ptg1, $tbl_ker, $pu);
		$tbo = get_sum_hi_mill($ptg1, $tbl_tbs_olah, $pu);

		$cpo2 = get_sum_hi_mill($ptg2, $tbl_ker, $pu);
		$tbo2 = get_sum_hi_mill($ptg2, $tbl_tbs_olah, $pu);

		$hi = bagi_kali_2v_100($cpo, $tbo);
		$hl = bagi_kali_2v_100($cpo2, $tbo2);

		$bgt = round($bgt, 2);
		$hi = round($hi, 2);
		$hl = round($hl, 2);
		if ($ket == '') {
			$bgt = $bgt;
		} else {
			$bgt = '';
		}
	} elseif ($lap_oer == 'cpo') {

		$bgt = get_sum_hi_mill($ptg1, $tbl_budget_cpo, $pu);
		$hi = get_sum_hi_mill($ptg1, $tbl_cpok, $pu);
		$hl = get_sum_hi_mill($ptg2, $tbl_cpok, $pu);
		$bgt = round($bgt, 0);
		$hi = round($hi, 0);
		$hl = round($hl, 0);
		if ($ket == '') {
			$bgt = $bgt;
		} else {
			$bgt = '';
		}
	} else {

		$bgt = get_sum_hi_mill($ptg1, $tbl_budget_kernel, $pu);
		$hi = get_sum_hi_mill($ptg1, $tbl_ker, $pu);
		$hl = get_sum_hi_mill($ptg2, $tbl_ker, $pu);

		$bgt = round($bgt, 0);
		$hi = round($hi, 0);
		$hl = round($hl, 0);
		if ($ket == '') {
			$bgt = $bgt;
		} else {
			$bgt = '';
		}
	}

	?>
	<script>
		var options = {
			series: [{
				name: 'LAP OER',
				data: [<?= $bgt . ',' . $hl . ',' . $hi ?>]
			}],
			chart: {
				height: 350,
				type: 'bar'
			},
			colors: ['rgba(77, 77, 77, 1)', '#a3e657', '#7acfcf'], // warna per batang
			plotOptions: {
				bar: {
					columnWidth: '40%',
					borderRadius: 4,
					distributed: true,
					dataLabels: {
						position: 'top'
					}
				}
			},

			dataLabels: {
				enabled: true,
				formatter: function(val) {
					// 💡 Format angka dengan gaya Indonesia (pakai titik ribuan)
					return val.toLocaleString('id-ID');
				},
				offsetY: -20,
				style: {
					fontSize: '12px',
					colors: ['#304758']
				}
			},
			xaxis: {
				categories: ['Budget', 'Hari Lalu', 'Hari Ini']
			},
		};

		var chart = new ApexCharts(document.querySelector("#grafik_oer1"), options);
		chart.render();
	</script>

<?php
}
?>