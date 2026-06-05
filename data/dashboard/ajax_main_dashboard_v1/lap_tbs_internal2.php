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
$thn2 = $thn1 -1;

$tsdhi = sdhi($w0);
$bl = 'b' . $bln2;
$bi = 'b' . $bln1;
$sbl = sdbl($bln1);



?>
<div class="card-body pt-0 bg-white"> <!-- #008B8B -->
	<div class="row">
		<div class="col-md-12">
			<div id="grafik_tbs_internal2"></div>
		</div>
	</div>
	<div class="row mt-1">
		<span class="fw-bold" style="font-size: 18px;">PRODUKSI TBS INTERNAL - SDHI</span>
		<div class="table-responsive">
			<table id="example" class="table-hover table-bordered" width="100%">
				<thead style="background-color:#009999;">
					<tr class="text-white">
						<th class="py-3" style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
						<th class="py-3" style="vertical-align:middle;text-align:center" rowspan="2">BGT SDHI<br>(TON)</th>
						<th class="py-3" style="vertical-align:middle;text-align:center" colspan="2" nowrap>AKTUAL SDHI (TON)</th>
						<th class="py-3" style="vertical-align:middle;text-align:center" rowspan="2">%GRW</th>
						<th class="py-3" style="vertical-align:middle;text-align:center" rowspan="2">%BGT</th>

					<tr class="text-white">
						<th class="py-3" style="vertical-align:middle;text-align:center">BL</th>
						<th class="py-3" style="vertical-align:middle;text-align:center">BI</th>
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

					$tbl_budget = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_harian b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Budget' and b.id_detail='PRDT' AND $where");

					$tbl_aktual = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate=a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

					$tbl_aktual_bl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

					$hb1 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and ket NOT IN('M','L') ");
					while ($b1 = mysqli_fetch_array($hb1)) {
						$hk_bi = $b1['tgl'];
					}

					$query = "SELECT COUNT(tgl) AS tgl FROM db_tgl WHERE tahun='$thn1' AND periode='$bln1' and ket NOT IN('M','L')";
					$result = mysqli_query($conn, $query);
					$data = mysqli_fetch_assoc($result);
					$hk_bi = $data['tgl'];

					$query2 = "SELECT COUNT(tgl) AS hke_terpakai FROM db_tgl WHERE tahun='$thn1' AND periode='$bln1' AND ket='' AND tgl BETWEEN 1 AND $w0";
					$result2 = mysqli_query($conn, $query2);
					$data2 = mysqli_fetch_assoc($result2);
					$hke_terpakai = $data2['hke_terpakai'];

					$data = [];
					// NAMA REGION
					foreach ($rg as $key => $tp) {
						$data[$key] = $tp;
						$region = $tp['nama_region'];

						$bgt = get_sum_tsdhi($w0, $tbl_budget, $region);

						$sdhi = get_sum_tsdhi($w0, $tbl_aktual, $region);

						$aktual_bl = get_sum_bi2($bl, $tbl_aktual_bl, $region);
						$rata_rata_hi = pembagian($aktual_bl , $hk_bi);
						$sdhi_bl = $rata_rata_hi * $hke_terpakai;

						$growth = growth($sdhi, $sdhi_bl);
						$persen_bgt = bagi_kali_2v_100($sdhi, $bgt);


						$data[$key] += ['bgt' => $bgt, 'sdhi_bl' => $sdhi_bl, 'sdhi' => $sdhi, 'growth' => $growth, 'persen_bgt' => $persen_bgt];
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
							<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?= $row['sdhi_bl'] == 0 ? '' : number_format($row['sdhi_bl'], 0, ',', '.'); ?></td>
							<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?= $row['sdhi'] == 0 ? '' : number_format($row['sdhi'], 0, ',', '.'); ?></td>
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
$aktual_bl = get_sum_bi2($bl, $tbl_aktual_bl, $pu);
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' ");
$mg = date('Y-m-01', strtotime($pi));
$tgl_awal = date('Y-m-d', strtotime($mg));
$tgl_ahir = date('Y-m-d', strtotime($pi));

$period = new DatePeriod(new DateTime($tgl_awal), new DateInterval('P1D'), new DateTime($tgl_ahir . '+1 day'));
$lap_internal2 = array();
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



	foreach ($fr0 as $r) {
		if ($r['tgl'] == $tg2) {
			$ml = $r['ket'];
		}
	}
	$budget = get_sum_hi($tg1, $tbl_budget, $pu);
	$sdhi = get_sum_hi($tg1, $tbl_aktual, $pu);
	$sdhi_bl = pembagian($aktual_bl , $hk_bi);

	if ($ml == '') {
		array_push($lap_internal2, array('tgl' => $tg2, 'bgt' => round($budget), 'sdhi' => round($sdhi), 'sdhi_bl' => round($sdhi_bl)));
	}
}

?>

<script>
	var options = {
		series: [{
			name: 'Budget',
			data: [<?php foreach ($lap_internal2 as $key => $v) {
								echo $v['bgt'] . ',';
							} ?>],
		}, {
			name: 'Aktual BL',
			data: [<?php foreach ($lap_internal2 as $key => $v) {
								echo $v['sdhi_bl'] . ',';
							} ?>],
		}, {
			name: 'Aktual BI',
			data: [<?php foreach ($lap_internal2 as $key => $v) {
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
			categories: [<?php foreach ($lap_internal2 as $key => $v) {
											echo $v['tgl'] . ',';
										} ?>]
		},
		// tooltip: {
		// 	x: {
		// 		format: 'dd/MM/yy HH:mm'
		// 	},
		// },
	};

	var chart = new ApexCharts(document.querySelector("#grafik_tbs_internal2"), options);
	chart.render();
</script>