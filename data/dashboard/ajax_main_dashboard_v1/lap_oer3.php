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
				<div id="grafik_oer3"></div>
			</div>
		</div>
		<div class="row mt-1">
			<span class="fw-bold" style="font-size: 18px;">PRODUKSI <?= strtoupper($_GET['lap_oer']) ?> - SDBI</span>
			<div class="table-responsive">
				<table id="example" class="table-hover table-bordered" width="100%">
					<thead style="background-color:#009999;">
						<tr class="text-white">
							<?php $sat = $_GET['lap_oer'] == 'oer' || $_GET['lap_oer'] == 'ker' ? '%' : 'TON'; ?>
							<th class="py-3" style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
							<th class="py-3" style="vertical-align:middle;text-align:center" rowspan="2">BGT SDBI<br>(<?= $sat ?>)</th>
							<th class="py-3" style="vertical-align:middle;text-align:center" colspan="3">AKTUAL SDBI (<?= $sat ?>)</th>
							<th class="py-3" style="vertical-align:middle;text-align:center" rowspan="2">%BGT</th>

						<tr class="text-white">
							<th class="py-3" style="vertical-align:middle;text-align:center"><?= $thn2 ?></th>
							<th class="py-3" style="vertical-align:middle;text-align:center"><?= $thn1 ?></th>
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
						$tbl_tbs_olah_thl = get_lhpp_actual('TOLH', $thn2, $xb0, $w0);
						$data = [];
						$lap_oer = $_GET['lap_oer'];
						if ($lap_oer == 'oer') {
							$tbl_cpok = get_lhpp_actual('CPOK', $thn1, $xb0, $w0);
							$tbl_cpok_thl = get_lhpp_actual('CPOK', $thn2, $xb0, $w0);

							$bgt_oer_ker = get_lhpp_budget_produksi($thn1, $xb0, $w0);

							$tbl_cpok_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='CPOK' AND $where");

							$tbl_cpok_bln_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='CPOK' AND $where");

							$tbl_tbo_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='TOLH' AND $where");

							$tbl_tbo_bln_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='TOLH' AND $where");

							foreach ($rg as $key => $tp) {
								$data[$key] = $tp;
								$region = $tp['nama_region'];
								$bgt =	get_sum_value_mill_var('bgt_oer_setahun', $bgt_oer_ker, $region);
								// THI
								$cpo_sdhi = get_sum_tsdhi_mill($w0, $tbl_cpok, $region);
								$tbo_sdhi = get_sum_tsdhi_mill($w0, $tbl_tbs_olah, $region);

								$cpo_sbi = get_sum_sbi_mill($bln1, $tbl_cpok_bln, $region);
								$tbo_sbi = get_sum_sbi_mill($bln1, $tbl_tbo_bln, $region);

								$cpo_thi = $cpo_sdhi + $cpo_sbi;
								$tbo_thi = $tbo_sdhi + $tbo_sbi;
								$thi = bagi_kali_2v_100($cpo_thi, $tbo_thi);

								// THL
								$cpo_sdhi_thl = get_sum_tsdhi_mill($w0, $tbl_cpok_thl, $region);
								$cpo_sbi_thl = get_sum_sbi_mill($bln1, $tbl_cpok_bln_thl, $region);

								$tbo_sdhi_thl = get_sum_tsdhi_mill($w0, $tbl_tbs_olah_thl, $region);
								$tbo_sbi_thl = get_sum_sbi_mill($bln1, $tbl_tbo_bln_thl, $region);

								$cpo_thl = $cpo_sdhi_thl + $cpo_sbi_thl;
								$tbo_thl = $tbo_sdhi_thl + $tbo_sbi_thl;
								$thl = bagi_kali_2v_100($cpo_thl, $tbo_thl);

								$var = $thi - $thl;
								$persen_bgt = bagi_kali_2v_100($thi, $bgt);


								$data[$key] += ['bgt' => number_format($bgt, 2, ',', '.'), 'thl' => number_format($thl, 2, ',', '.'), 'thi' => number_format($thi, 2, ',', '.'), 'var' => number_format($var, 2, ',', '.'), 'persen_bgt' => number_format($persen_bgt, 2, ',', '.')];
							}
						} elseif ($lap_oer == 'ker') {
							$tbl_ker = get_lhpp_actual('KRNL', $thn1, $xb0, $w0);
							$tbl_ker_thl = get_lhpp_actual('KRNL', $thn2, $xb0, $w0);

							$tbl_ker_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='KRNL' AND $where");

							$tbl_ker_bln_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='KRNL' AND $where");

							$tbl_tbo_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='TOLH' AND $where");

							$tbl_tbo_bln_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='TOLH' AND $where");

							$bgt_oer_ker = get_lhpp_budget_produksi($thn1, $xb0, $w0);

							foreach ($rg as $key => $tp) {
								$data[$key] = $tp;
								$region = $tp['nama_region'];
								$bgt =	get_sum_value_mill_var('bgt_ker_setahun', $bgt_oer_ker, $region);
								// THI
								$ker_sdhi = get_sum_tsdhi_mill($w0, $tbl_ker, $region);
								$tbo_sdhi = get_sum_tsdhi_mill($w0, $tbl_tbs_olah, $region);

								$ker_sbi = get_sum_sbi_mill($bln1, $tbl_ker_bln, $region);
								$tbo_sbi = get_sum_sbi_mill($bln1, $tbl_tbo_bln, $region);

								$ker_thi = $ker_sdhi + $ker_sbi;
								$tbo_thi = $tbo_sdhi + $tbo_sbi;
								$thi = bagi_kali_2v_100($ker_thi, $tbo_thi);

								// THL
								$ker_sdhi_thl = get_sum_tsdhi_mill($w0, $tbl_ker_thl, $region);
								$ker_sbi_thl = get_sum_sbi_mill($bln1, $tbl_ker_bln_thl, $region);

								$tbo_sdhi_thl = get_sum_tsdhi_mill($w0, $tbl_tbs_olah_thl, $region);
								$tbo_sbi_thl = get_sum_sbi_mill($bln1, $tbl_tbo_bln_thl, $region);

								$ker_thl = $ker_sdhi_thl + $ker_sbi_thl;
								$tbo_thl = $tbo_sdhi_thl + $tbo_sbi_thl;
								$thl = bagi_kali_2v_100($ker_thl, $tbo_thl);

								$var = $thi - $thl;
								$persen_bgt = bagi_kali_2v_100($thi, $bgt);


								$data[$key] += ['bgt' => number_format($bgt, 2, ',', '.'), 'thl' => number_format($thl, 2, ',', '.'), 'thi' => number_format($thi, 2, ',', '.'), 'var' => number_format($var, 2, ',', '.'), 'persen_bgt' => number_format($persen_bgt, 2, ',', '.')];
							}
						} elseif ($lap_oer == 'cpo') {
							$tbl_cpok = get_lhpp_actual('CPOK', $thn1, $xb0, $w0);
							$tbl_cpok_thl = get_lhpp_actual('CPOK', $thn2, $xb0, $w0);

							$tbl_budget_cpo = get_lhpp_budget2('CPOK', $thn1, $xb0, $w0);
							$tbl_budget_cpo_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='CPOK' AND $where");

							$tbl_cpok_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='CPOK' AND $where");

							$tbl_cpok_bln_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='CPOK' AND $where");

							foreach ($rg as $key => $tp) {
								$data[$key] = $tp;
								$region = $tp['nama_region'];

								$budget_sdhi = get_sum_tsdhi_mill($w0, $tbl_budget_cpo, $region);
								$budget_bi = get_sum_sbi_mill($bln1, $tbl_budget_cpo_bln, $region);
								$bgt = $budget_bi + $budget_sdhi;

								// THI
								$cpo_sdhi = get_sum_tsdhi_mill($w0, $tbl_cpok, $region);
								$cpo_sbi = get_sum_sbi_mill($bln1, $tbl_cpok_bln, $region);
								$thi = $cpo_sbi + $cpo_sdhi;
								// THL
								$cpo_sdhi_thl = get_sum_tsdhi_mill($w0, $tbl_cpok_thl, $region);
								$cpo_sbi_thl = get_sum_sbi_mill($bln1, $tbl_cpok_bln_thl, $region);
								$thl = $cpo_sbi_thl + $cpo_sdhi_thl;

								$var = $thi - $thl;
								$persen_bgt = bagi_kali_2v_100($thi, $bgt);


								$data[$key] += ['bgt' => number_format($bgt, 0, ',', '.'), 'thl' => number_format($thl, 0, ',', '.'), 'thi' => number_format($thi, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.'), 'persen_bgt' => number_format($persen_bgt, 0, ',', '.')];
							}
						} else {
							$tbl_ker = get_lhpp_actual('KRNL', $thn1, $xb0, $w0);
							$tbl_ker_thl = get_lhpp_actual('KRNL', $thn2, $xb0, $w0);

							$tbl_budget_ker = get_lhpp_budget2('KRNL', $thn1, $xb0, $w0);
							$tbl_budget_ker_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='KRNL' AND $where");

							$tbl_ker_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='KRNL' AND $where");

							$tbl_ker_bln_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='KRNL' AND $where");

							foreach ($rg as $key => $tp) {
								$data[$key] = $tp;
								$region = $tp['nama_region'];

								$budget_sdhi = get_sum_tsdhi_mill($w0, $tbl_budget_ker, $region);
								$budget_bi = get_sum_sbi_mill($bln1, $tbl_budget_ker_bln, $region);
								$bgt = $budget_bi + $budget_sdhi;

								// THI
								$ker_sdhi = get_sum_tsdhi_mill($w0, $tbl_ker, $region);
								$ker_sbi = get_sum_sbi_mill($bln1, $tbl_ker_bln, $region);
								$thi = $ker_sbi + $ker_sdhi;
								// THL
								$ker_sdhi_thl = get_sum_tsdhi_mill($w0, $tbl_ker_thl, $region);
								$ker_sbi_thl = get_sum_sbi_mill($bln1, $tbl_ker_bln_thl, $region);
								$thl = $ker_sbi_thl + $ker_sdhi_thl;

								$var = $thi - $thl;
								$persen_bgt = bagi_kali_2v_100($thi, $bgt);


								$data[$key] += ['bgt' => number_format($bgt, 0, ',', '.'), 'thl' => number_format($thl, 0, ',', '.'), 'thi' => number_format($thi, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.'), 'persen_bgt' => number_format($persen_bgt, 0, ',', '.')];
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

								<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?= $row['thl'] == '0' || $row['thl'] == '0,00' ? '' : $row['thl']; ?></td>

								<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?= $row['thi'] == '0' || $row['thi'] == '0,00' ? '' : $row['thi']; ?></td>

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

	$lap_oer = $_GET['lap_oer'];

	$lap_oer3 = array();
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
		$bln2 = date('m', strtotime('-1 month', strtotime($pi)));
		if (substr($bln2, 0, 1) == 0) {
			$bl2 = substr($bln2, 1);
			$bl = 'b' . $bl2;
		} else {
			$bl2 = $bln2;
			$bl = 'b' . $bl2;
		}

		$lap_oer = $_GET['lap_oer'];
		if ($lap_oer == 'oer') {

			if ($key + 1 == $bulan_aktiv) {
				$cpo_sdhi = get_sum_tsdhi_mill($w0, $tbl_cpok, $pu);
				$tbo_sdhi = get_sum_tsdhi_mill($w0, $tbl_tbs_olah, $pu);
			$budget =	get_sum_value_mill_var('bgt_oer_setahun',$bgt_oer_ker, $pu);
				$cpo_bl = get_bi_bl($bi, $tbl_cpok_bln_thl, $pu);
				$tbo_bl = get_bi_bl($bi, $tbl_tbo_bln_thl, $pu);
				$thi = bagi_kali_2v_100($cpo_sdhi, $tbo_sdhi);
				$thl = bagi_kali_2v_100($cpo_bl, $tbo_bl);

				$bgt =  round($budget, 2);
				$thi = round($thi, 2);
				$thl = round($thl, 2);
			} else {
$budget =	get_sum_value_mill_var('bgt_oer_setahun',$bgt_oer_ker, $pu);
				$cpo_bi = get_bi_bl($bi, $tbl_cpok_bln, $pu);
				$tbo_bi = get_bi_bl($bi, $tbl_tbo_bln, $pu);

				$cpo_bl = get_bi_bl($bi, $tbl_cpok_bln_thl, $pu);
				$tbo_bl = get_bi_bl($bi, $tbl_tbo_bln_thl, $pu);

				$thi = bagi_kali_2v_100($cpo_bi, $tbo_bi);
				$thl = bagi_kali_2v_100($cpo_bl, $tbo_bl);
				$bgt =  round($budget, 2);
				$thi = round($thi, 2);
				$thl = round($thl, 2);
			}
		} elseif ($lap_oer == 'ker') {
			if ($key + 1 == $bulan_aktiv) {
				$ker_sdhi = get_sum_tsdhi_mill($w0, $tbl_ker, $pu);
				$tbo_sdhi = get_sum_tsdhi_mill($w0, $tbl_tbs_olah, $pu);
			$budget =	get_sum_value_mill_var('bgt_ker_setahun',$bgt_oer_ker, $pu);
				$ker_bl = get_bi_bl($bi, $tbl_ker_bln_thl, $pu);
				$tbo_bl = get_bi_bl($bi, $tbl_tbo_bln_thl, $pu);
				$thi = bagi_kali_2v_100($ker_sdhi, $tbo_sdhi);
				$thl = bagi_kali_2v_100($ker_bl, $tbo_bl);

				$bgt =  round($budget, 2);
				$thi = round($thi, 2);
				$thl = round($thl, 2);
			} else {
			$budget =	get_sum_value_mill_var('bgt_ker_setahun',$bgt_oer_ker, $pu);
				$ker_bi = get_bi_bl($bi, $tbl_ker_bln, $pu);
				$tbo_bi = get_bi_bl($bi, $tbl_tbo_bln, $pu);

				$ker_bl = get_bi_bl($bi, $tbl_ker_bln_thl, $pu);
				$tbo_bl = get_bi_bl($bi, $tbl_tbo_bln_thl, $pu);

				$thi = bagi_kali_2v_100($ker_bi, $tbo_bi);
				$thl = bagi_kali_2v_100($ker_bl, $tbo_bl);
				$bgt =  round($budget, 2);
				$thi = round($thi, 2);
				$thl = round($thl, 2);
			}
		} elseif ($lap_oer == 'cpo') {

			if ($key + 1 == $bulan_aktiv) {
				$thi = get_sum_tsdhi_mill($w0, $tbl_cpok, $pu);
				$budget = get_bi_bl($bi, $tbl_budget_cpo_bln, $pu);
				$thl = get_bi_bl($bi, $tbl_cpok_bln_thl, $pu);
				$bgt =  round($budget, 0);
				$thi = round($thi, 0);
				$thl = round($thl, 0);
			} else {
				$budget = get_bi_bl($bi, $tbl_budget_cpo_bln, $pu);
				$thi = get_bi_bl($bi, $tbl_cpok_bln, $pu);
				$thl = get_bi_bl($bi, $tbl_cpok_bln_thl, $pu);
				$bgt =  round($budget, 0);
				$thi = round($thi, 0);
				$thl = round($thl, 0);
			}
		} else {
			if ($key + 1 == $bulan_aktiv) {
				$thi = get_sum_tsdhi_mill($w0, $tbl_ker, $pu);
				$budget = get_bi_bl($bi, $tbl_budget_ker_bln, $pu);
				$thl = get_bi_bl($bi, $tbl_ker_bln_thl, $pu);
				$bgt =  round($budget, 0);
				$thi = round($thi, 0);
				$thl = round($thl, 0);
			} else {
				$budget = get_bi_bl($bi, $tbl_budget_ker_bln, $pu);
				$thi = get_bi_bl($bi, $tbl_ker_bln, $pu);
				$thl = get_bi_bl($bi, $tbl_ker_bln_thl, $pu);
				$bgt =  round($budget, 0);
				$thi = round($thi, 0);
				$thl = round($thl, 0);
			}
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
		if ($key < $bulan_aktiv) {
			array_push($lap_oer3, array('bln' => $bb, 'bgt' => $bgt, 'thi' => $thi, 'thl' => $thl));
		} else {
			array_push($lap_oer3, array('bln' => $bb, 'bgt' => $bgt, 'thi' => null, 'thl' => $thl));
		}
	}

	?>
	<script>
		var options = {
			series: [{
				name: 'Bgt <?= $thn1 ?>',
				data: [<?php foreach ($lap_oer3 as $key => $v) {
									echo $v['bgt'] . ',';
								} ?>]

			}, {
				name: 'Akt <?= $thn1 ?>',
				data: [<?php foreach ($lap_oer3 as $key => $v) {
									if ($v['thi'] !== null) {
										echo $v['thi'] . ',';
									}
								} ?>]
			}, {
				name: 'Akt <?= $thn1 - 1 ?>',
				data: [<?php foreach ($lap_oer3 as $key => $v) {
									echo $v['thl'] . ',';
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
				curve: 'smooth',
				width: 2
			},
			xaxis: {
				categories: [
					<?php
					foreach ($lap_oer3 as $key => $v) {
						$bulan = $v['bln'];
						echo "\"$bulan\",";
					}
					?>
				]
			},
			// tooltip: {
			// 	x: {
			// 		format: 'dd'
			// 	},
			// },
		};
		var chart = new ApexCharts(document.querySelector("#grafik_oer3"), options);
		chart.render();
	</script>

<?php
}
?>