<?php
include '../../conn.php';
include '../../fungsi_new.php';
include '../../api/oss.php';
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
if ($bln1 == '1') {
	$bln2 = '0';
} else {
	$bln2 = $bln1 - 1;
}
$thn2 = $thn1 - 1;


$tsdhi = sdhi($w0);
$bl = 'b' . $bln2;
$bi = 'b' . $bln1;
$sbl = sdbl($bln1);



?>
<div class="card-body pt-0 bg-white"> <!-- #008B8B -->
	<div class="row">
		<div class="col-md-12">
			<div id="grafik_tbs_internal3"></div>
		</div>
	</div>
	<div class="row mt-1">
		<span class="fw-bold" style="font-size: 18px;">PRODUKSI TBS INTERNAL - SDBI</span>
		<div class="table-responsive">
			<table id="example" class="table-hover table-bordered" width="100%">
				<thead style="background-color:#009999;">
					<tr class="text-white">
						<th class="py-3" style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
						<th class="py-3" style="vertical-align:middle;text-align:center" rowspan="2">BGT SDBI<br>(TON)</th>
						<th class="py-3" style="vertical-align:middle;text-align:center" colspan="2" nowrap>AKTUAL SDBI (TON)</th>
						<th class="py-3" style="vertical-align:middle;text-align:center" rowspan="2">%GRW</th>
						<th class="py-3" style="vertical-align:middle;text-align:center" rowspan="2">%BGT</th>

					<tr class="text-white">
						<th class="py-3" style="vertical-align:middle;text-align:center"><?= $thn2 ?></th>
						<th class="py-3" style="vertical-align:middle;text-align:center"><?= $thn1 ?></th>
					</tr>
				</thead>
				<tbody>
					<?php
					$tahun_sekarang = date('Y');
					$data_reg = get_estate($pu);
					$rg = $data_reg['data_region'];
					$where = $data_reg['where'];

					$field = field('Estate');
					$field_harian = $field['hari'];
					$field_bulanan = $field['bulan'];

					$hke_bln = mysqli_query($conn, "SELECT count(tgl) as jml_hke_bln FROM db_tgl WHERE tahun='$thn1' and periode='$bln1'and ket NOT IN('M','L')");
					$hke_bln_pakai = mysqli_query($conn, "SELECT count(tgl) as jml_hke_terpakai FROM db_tgl WHERE tahun='$thn1' and periode='$bln1'and ket NOT IN('M','L') and tgl <= $w0");
					$hke_bulan = mysqli_fetch_assoc($hke_bln);
					$hke_bulan_terpakai = mysqli_fetch_assoc($hke_bln_pakai);

					$tbl_aktual_bl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

					$tbl_aktual_hi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

					$tbl_aktual_bi = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

					$tbl_budget_hr = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Budget' and b.id_detail='PRDT' AND $where");

					$tbl_budget_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='PRDT' AND $where");

					$data = [];
					// NAMA REGION
					foreach ($rg as $key => $tp) {
						$data[$key] = $tp;
						$region = $tp['nama_region'];

						// BUDGET
						$hasil_budget_shi = get_sum_tsdhi($w0, $tbl_budget_hr, $region);
						$hasil_budget_sbi = get_sum_sbi($bln1, $tbl_budget_bln, $region);
						$bgt = $hasil_budget_shi + $hasil_budget_sbi;

						// AKTUAL TAHUN INI
						$aktual_hi = get_sum_tsdhi($w0, $tbl_aktual_hi, $region);
						$aktual_bi = get_sum_sbi($bln1, $tbl_aktual_bi, $region);
						$aktual_thi = $aktual_bi + $aktual_hi;

						// AKTUAL TAHUN LALU
						$bl_terpilih = get_sum_bi2($bi, $tbl_aktual_bl, $region);

						$jumlah_bl = pembagian($bl_terpilih, $hke_bulan['jml_hke_bln']);
						$aktual_hl = $jumlah_bl * $hke_bulan_terpakai['jml_hke_terpakai'];

						$aktual_bl = get_sum_sbi($bln1, $tbl_aktual_bl, $region);
						$aktual_thl = $aktual_bl + $aktual_hl;

						$growth = growth($aktual_thi, $aktual_thl);
						$persen_bgt = ach($aktual_thi, $bgt);

						$data[$key] += ['bgt' => $bgt, 'aktual_thl' => $aktual_thl, 'aktual_thi' => $aktual_thi, 'growth' => $growth, 'persen_bgt' => $persen_bgt];
					}

					foreach ($data as $key => $row) {
						$style = strukturColor($key, $row['nama_region'], $pu, 'strong');
						$bb = $style['bb'];
						$tebal = $style['tebal'];

						if ($row['growth'] < -10) {
							$growth_color = 'white';
							$growth_bgColor = 'red';
						} elseif ($row['growth'] > 0) {
							$growth_color = 'black';
							$growth_bgColor = 'lime';
						} else {
							$growth_color = 'black';
							$growth_bgColor = 'yellow';
						}

						if ($row['persen_bgt'] < 90) {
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
							<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?= $row['bgt'] == 0 ? '' : number_format($row['bgt'], 0, ',', '.'); ?></td>
							<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?= $row['aktual_thl'] == 0 ? '' : number_format($row['aktual_thl'], 0, ',', '.'); ?></td>
							<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?= $row['aktual_thi'] == 0 ? '' : number_format($row['aktual_thi'], 0, ',', '.'); ?></td>
							<td style="vertical-align:middle;text-align:right;background-color:<?= $growth_bgColor ?>;color:<?= $growth_color ?>"><?= $row['growth'] == 0 ? '' : number_format($row['growth'], 2, ',', '.'); ?></td>

							<td style="vertical-align:middle;text-align:right;background-color:<?= $persen_bgColor ?>;color:<?= $persen_color ?>"><?= $row['persen_bgt'] == 0 ? '' : number_format($row['persen_bgt'], 2, ',', '.'); ?></td>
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
// var_dump($month);

// Aktual
$ac = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun in ('$thn1','$thn2')  and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

$interval = DateInterval::createFromDateString('1 month'); // Interval 1 bulan
$period = new DatePeriod(new DateTime($tgl_awal), $interval, new DateTime($tgl_ahir));

$lap_internal3 = array();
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

	$bgtint = get_sum_bi_est_tid($tbl_budget_bln, $pu, $th1, $bi, 'PRDT');


	if ($key + 1 == $bulan_aktiv) {
		$actint = get_sum_tsdhi($w0, $tbl_aktual_hi, $pu);
	} else {
		$actint = get_sum_bi_est_tid($ac, $pu, $th1, $bi, 'PRDT');
	}

	$actint2 = get_sum_bi_est_tid($ac, $pu, $th2, $bi, 'PRDT');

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

	if ((int)$key < $bulan_aktiv) {
		array_push($lap_internal3, array('bln' => $bb, 'bgt' => round($bgtint), 'act' => round($actint), 'act2' => round($actint2)));
	} else {
		array_push($lap_internal3, array('bln' => $bb, 'bgt' => round($bgtint), 'act' => null, 'act2' => round($actint2)));
	}
}

?>

<script>
	var options = {
		series: [{
			name: 'Bgt <?= $thn1 ?>',
			data: [<?php foreach ($lap_internal3 as $key => $v) {
								echo $v['bgt'] . ',';
							} ?>]

		}, {
			name: 'Akt <?= $thn2 ?>',
			data: [<?php foreach ($lap_internal3 as $key => $v) {
								echo $v['act2'] . ',';
							} ?>]

		}, {
			name: 'Akt <?= $thn1 ?>',
			data: [<?php foreach ($lap_internal3 as $key => $v) {
								if ($v['act'] !== null) {
									echo $v['act'] . ',';
								}
							} ?>]
		}],
		chart: {
			height: 350,
			type: 'line'
		},
		colors: ['rgba(77, 77, 77, 1)', '#a3e657', '#F00'], // warna per batang
		dataLabels: {
			enabled: false
		},

		stroke: {
			curve: 'straight',
			width: 2
		},
		xaxis: {
			categories: [
				<?php
				foreach ($lap_internal3 as $key => $v) {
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
	var chart = new ApexCharts(document.querySelector("#grafik_tbs_internal3"), options);
	chart.render();
</script>