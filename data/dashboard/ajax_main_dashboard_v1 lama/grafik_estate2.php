<?php
include '../../conn.php';
include '../../fungsi.php';
// include '../../include.php';
if (isset($_GET['lap_work_quality']) && isset($_GET['detail_work_quality'])) {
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
	if (date('d', strtotime($pi)) == '31') {
		$bln = date('m', strtotime('-31 days', strtotime($pi)));
	} else {
		$bln = date('m', strtotime('-1 month', strtotime($pi)));
	}
	if (substr($bln, 0, 1) == 0) {
		$bln_lalu = substr($bln, 1);
	} else {
		$bln_lalu = $bln;
	}
	// var_dump($pl_year, $pi_year);
	if ($current_month != 1 && $current_year == $pi_year) {
		$thn1 = $pi_year;
		$bg1 = 'b' . ($bln_lalu - 2);
		$bg2 = 'b' . ($bln_lalu - 1);
		$bg3 = 'b' . ($bln_lalu);
		$bg4 = 'b' . $bln_lalu;
		$bln1 = $bln_lalu;
		// var_dump('ok1', $current_month, $bln1, $thn1);
	} elseif ($current_month == 1 && $current_year == $pi_year) {
		$thn1 = $pi_year - 1;
		$bg1 = 'b' . ($bln_lalu - 2);
		$bg2 = 'b' . ($bln_lalu - 1);
		$bg3 = 'b' . ($bln_lalu);
		$bg4 = 'b' . $bln_lalu;
		$bln1 = $bln_lalu;
		// var_dump('ok2', $current_month, $bln1, $thn1);
	} elseif ($current_month != 1 && $current_year != $pi_year) {
		$thn1 = $pi_year;
		$bg1 = 'b' . ($current_month - 2);
		$bg2 = 'b' . ($current_month - 1);
		$bg3 = 'b' . ($current_month);
		$bg4 = 'b' . $current_month;
		$bln1 = $current_month;
		// var_dump('ok3', $current_month, $bln1, $thn1);
	} elseif ($current_month == 1 && $current_year != $pi_year) {
		$thn1 = $pi_year - 1;
		$bg1 = 'b' . ($bln_lalu - 2);
		$bg2 = 'b' . ($bln_lalu - 1);
		$bg3 = 'b' . ($bln_lalu);
		$bg4 = 'b' . $bln_lalu;
		$bln1 = $bln_lalu;
		// var_dump('ok4', $current_month, $bln1, $thn1);
	}
	// if ($pi_year - $pl_year > 0) {
	// 	$thn1 = $pl_year;
	// 	$bg1 = 'b' . ($bln_lalu - 2);
	// 	$bg2 = 'b' . ($bln_lalu - 1);
	// 	$bg3 = 'b' . ($bln_lalu);
	// 	$bg4 = 'b' . $bln_lalu;
	// 	$bln1 = $bln_lalu;
	// 	var_dump('ok1', $bln1, $thn1);
	// } elseif ($current_month != 1 && $pl_year == $pi_year && $current_year - $pi_year > 0) {
	// 	$thn1 = $pi_year;
	// 	$bg1 = 'b' . ($current_month - 2);
	// 	$bg2 = 'b' . ($current_month - 1);
	// 	$bg3 = 'b' . $current_month;
	// 	$bg4 = 'b' . $current_month;
	// 	var_dump('ok2', $bln1, $thn1);
	// } else {
	// 	$thn1 = $pi_year;
	// 	$bg1 = 'b' . ($bln_lalu - 2);
	// 	$bg2 = 'b' . ($bln_lalu - 1);
	// 	$bg3 = 'b' . ($bln_lalu);
	// 	$bg4 = 'b' . $bln_lalu;
	// 	$bln1 = $bln_lalu;
	// 	var_dump('ok3', $bln1, $thn1);
	// }

	// if ($current_month == 1 && $current_year == $pi_year) {
	// 	$thn1 = $pi_year - 1;
	// 	$bg1 = 'b' . ($bln_lalu - 2);
	// 	$bg2 = 'b' . ($bln_lalu - 1);
	// 	$bg3 = 'b' . ($bln_lalu);
	// 	$bg4 = 'b' . $bln_lalu;
	// } elseif ($current_year > $pi_year) {
	// 	$thn1 = $pi_year;
	// 	$bg1 = 'b' . ($current_month - 2);
	// 	$bg2 = 'b' . ($current_month - 1);
	// 	$bg3 = 'b' . $current_month;
	// 	$bg4 = 'b' . $current_month;
	// } else {
	// 	$thn1 = $pi_year;
	// 	$bg1 = 'b' . ($current_month - 3);
	// 	$bg2 = 'b' . ($current_month - 2);
	// 	$bg3 = 'b' . ($current_month - 1);
	// 	$bg4 = 'b' . $current_month;
	// }


	if (substr($pu, 0, 3) == 'BGA') {
		$fln = 1;
	} elseif (substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
		$fln = 2;
	} elseif (substr($pu, 0, 3) == 'REG') {
		$fln = 3;
	} elseif (substr($pu, 0, 3) == 'Are') {
		$fln = 4;
	} elseif (substr($pu, 3, 1) == 'E') {
		$fln = 5;
	}


	$lap_work = $_GET['lap_work_quality'];
	$lap_detail = $_GET['detail_work_quality'];

	if ($lap_work == 'work_quality') {
		$dbl = mysqli_query($conn, "SELECT * FROM db_work_quality_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='$lap_detail' ");

		if ($pu == 'BGA') {
			$whr = "a.lokasi<>'' and a.rank='REG' ";
			// } elseif ($pu == 'BGA' and $item == 'AREA') {
			// 	$whr = "a.lokasi<>'' and a.rank='AREA' ";
			// } elseif ($pu == 'BGA' and $item == 'ESTATE') {
			// 	$whr = "a.lokasi<>'' and a.rank='ESTATE' ";
			// } elseif ($pu == 'BGA' and $item == 'DIVISI') {
			// 	$whr = "a.lokasi<>'' and a.rank='DIVISI' and a.kkr='AKTIF' ";
		} elseif (substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
			$whr = "a.lokasi='$pu' and a.rank='REG' ";
			// } elseif ((substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') and $item == 'AREA') {
			// 	$whr = "a.lokasi='$pu' and a.rank='AREA' ";
			// } elseif ((substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') and $item == 'ESTATE') {
			// 	$whr = "a.lokasi='$pu' and a.rank='ESTATE' ";
			// } elseif ((substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') and $item == 'DIVISI') {
			// 	$whr = "a.lokasi='$pu' and a.rank='DIVISI' and a.kkr='AKTIF' ";
		} elseif (substr($pu, 0, 3) == 'REG') {
			$whr = "a.rg='$pu' and a.rank='AREA' ";
			// } elseif (substr($pu, 0, 3) == 'REG' and $item == 'ESTATE') {
			// 	$whr = "a.rg='$pu' and a.rank='ESTATE' ";
			// } elseif (substr($pu, 0, 3) == 'REG' and $item == 'DIVISI') {
			// 	$whr = "a.rg='$pu' and a.rank='DIVISI' and a.kkr='AKTIF' ";
		} elseif (substr($pu, 0, 3) == 'Are') {
			$whr = "a.ar='$pu' and a.rank='ESTATE' ";
			// } elseif (substr($pu, 0, 3) == 'Are' and $item == 'DIVISI') {
			// 	$whr = "a.ar='$pu' and a.rank='DIVISI' and a.kkr='AKTIF' ";
		} elseif (substr($pu, 3, 1) == 'E') {
			$whr = "left(a.nama_region,4)='$pu' and a.rank='DIVISI' and a.kkr='AKTIF' ";
		}
		$ck = mysqli_query($conn, "SELECT a.lokasi, a.rg, a.ar, a.nama_region, b.$bl as nik, c.nama_tampil,c.nama, c.foto FROM db_region a left join db_pejabat_unit b on b.tahun=$thn1 and b.estate=a.nama_region left join db_pejabat c on b.$bl=c.nik where $whr");
		$data = array();
		// $ck = mysqli_query($conn, "SELECT a.lokasi, a.rg, a.ar, a.nama_region, b.$bi as nik, c.nama_tampil,c.nama, c.foto FROM db_region a left join db_pejabat_unit b on b.tahun=$thn1 and b.estate=a.nama_region left join db_pejabat c on b.$bi=c.nik where $whr");
		// $data = array();

		foreach ($ck as $list) {
			$sbi = 0;
			$jl = 0;
			$region = $list['nama_region'];
			for ($i = 1; $i <= $bln1; $i++) {
				$list_region = $list['nama_region'];
				$bj = 'b' . $i;

				foreach ($dbl as $k => $v) {
					if ($v['estate'] == strtoupper($list['nama_region'])) {
						if ($v[$bj] > 0) {
							$sbi += $v[$bj];
							$jl++;
						}
					}
				}
			}
			if ($sbi == 0 && $jl == 0) {
				$ttl = 0;
			} else {
				$ttl = $sbi / $jl;
			}
			$ls = mysqli_query($conn, "SELECT * FROM db_work_quality_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='$lap_detail' and estate='$list[nama_region]' ");
			$f = mysqli_fetch_array($ls);
			$data[$list['nama_region']] = [
				$f[$bg1], $f[$bg2], $f[$bg3], $ttl,
				$item, $list['ar'], $list['rg'], $list['nik'], $list['nama_tampil'], $jl, $list['foto'], $list['nama'], [$lap_detail]
			];
		}
	} elseif ($lap_work == 'ffb_quality') {
		if ($pu == 'BGA') {
			$whr = "a.lokasi<>'' and a.rank='REG' ";
			// } elseif ($pu == 'BGA' and $item == 'AREA') {
			// 	$whr = "a.lokasi<>'' and a.rank='AREA' ";
			// } elseif ($pu == 'BGA' and $item == 'ESTATE') {
			// 	$whr = "a.lokasi<>'' and a.rank='ESTATE' ";
			// } elseif ($pu == 'BGA' and $item == 'DIVISI') {
			// 	$whr = "a.lokasi<>'' and a.rank='DIVISI' and a.kkr='AKTIF' ";
		} elseif (substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
			$whr = "a.lokasi='$pu' and a.rank='REG' ";
			// } elseif ((substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') and $item == 'AREA') {
			// 	$whr = "a.lokasi='$pu' and a.rank='AREA' ";
			// } elseif ((substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') and $item == 'ESTATE') {
			// 	$whr = "a.lokasi='$pu' and a.rank='ESTATE' ";
			// } elseif ((substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') and $item == 'DIVISI') {
			// 	$whr = "a.lokasi='$pu' and a.rank='DIVISI' and a.kkr='AKTIF' ";
		} elseif (substr($pu, 0, 3) == 'REG') {
			$whr = "a.rg='$pu' and a.rank='AREA' ";
			// } elseif (substr($pu, 0, 3) == 'REG' and $item == 'ESTATE') {
			// 	$whr = "a.rg='$pu' and a.rank='ESTATE' ";
			// } elseif (substr($pu, 0, 3) == 'REG' and $item == 'DIVISI') {
			// 	$whr = "a.rg='$pu' and a.rank='DIVISI' and a.kkr='AKTIF' ";
		} elseif (substr($pu, 0, 3) == 'Are') {
			$whr = "a.ar='$pu' and a.rank='ESTATE' ";
			// } elseif (substr($pu, 0, 3) == 'Are' and $item == 'DIVISI') {
			// 	$whr = "a.ar='$pu' and a.rank='DIVISI' and a.kkr='AKTIF' ";
		} elseif (substr($pu, 3, 1) == 'E') {
			$whr = "left(a.nama_region,4)='$pu' and a.rank='DIVISI' and a.kkr='AKTIF' ";
		}

		$ck = mysqli_query($conn, "SELECT a.lokasi, a.rg, a.ar, a.nama_region,b.$bl as nik, c.nama_tampil,c.nama, c.foto FROM db_region a left join db_pejabat_unit b on b.tahun=$thn1 and b.estate=a.nama_region left join db_pejabat c on b.$bl=c.nik where $whr  ");
		// $ck = mysqli_query($conn, "SELECT a.lokasi, a.rg, a.ar, a.nama_region,b.$bi as nik, c.nama_tampil,c.nama, c.foto FROM db_region a left join db_pejabat_unit b on b.tahun=$thn1 and b.estate=a.nama_region left join db_pejabat c on b.$bi=c.nik where $whr  ");
		$dbl = mysqli_query($conn, "SELECT * FROM db_mutubuah_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='$lap_detail' ");
		$data = array();

		foreach ($ck as $list) {
			$list_region = $list['nama_region'];
			$sbi = 0;
			$jl = 0;
			for ($i = 1; $i <= $bln1; $i++) {
				$bj = 'b' . $i;
				foreach ($dbl as $k => $v) {
					if ($v['estate'] == strtoupper($list['nama_region'])) {
						if ($v[$bj] > 0) {
							$sbi += $v[$bj];
							$jl++;
						}
					}
				}
			}

			if ($sbi == 0 && $jl == 0) {
				$ttl = 0;
			} else {
				$ttl = $sbi / $jl;
			}
			$ls = mysqli_query($conn, "SELECT *
        FROM db_mutubuah_bln WHERE tahun='$thn1' and id_detail='$lap_detail' and estate='$list[nama_region]' ");
			$f = mysqli_fetch_array($ls);
			$data[$list['nama_region']] = [
				$f[$bg1], $f[$bg2], $f[$bg3], $ttl,
				$item, $list['ar'], $list['rg'], $list['nik'], $list['nama_tampil'], $jl, $list['foto'], $list['nama'], [$lap_detail]
			];
		}
	}

	if ($data[$list_region][12][0] == 'UNRP' || $data[$list_region][12][0] == 'UNDR' || $data[$list_region][12][0] == 'OVER' || $data[$list_region][12][0] == 'KONT') {
		$sorting_sdbi = array_column($data, 3);
		array_multisort($sorting_sdbi, SORT_ASC, $data);

		$top_sdbi = array_slice($data, 0, 1);
		$bottom_sdbi = array_slice($data, -1);

		$sorting_bi = array_column($data, 2);
		array_multisort($sorting_bi, SORT_ASC, $data);
		$top_bi = array_slice($data, 0, 1);
		$bottom_bi = array_slice($data, -1);
	} else {
		$sorting_sdbi = array_column($data, 3);
		array_multisort($sorting_sdbi, SORT_DESC, $data);

		$top_sdbi = array_slice($data, 0, 1);
		$bottom_sdbi = array_slice($data, -1);

		$sorting_bi = array_column($data, 2);
		array_multisort($sorting_bi, SORT_DESC, $data);
		$top_bi = array_slice($data, 0, 1);
		$bottom_bi = array_slice($data, -1);
	}
?>

	<?php $bb = array('Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agst', 'Sep', 'Okt', 'Nov', 'Des'); ?>
	<div class="card-body pt-0 bg-white"> <!-- #008B8B -->
		<div class="row">
			<div class="col-md-6">
				<div class="card-body" style="background-color: #EDEDED ;">
					<div class="row mb-3">
						<h6 class="fw-bold">Teratas <?php echo $bb[str_replace('b', '', $bg4) - 1] . ' ' . $thn1 ?></h6>
						<?php foreach ($top_bi as $key => $top) {
						?>

							<div class="col-md-12 mb-3 px-4">
								<div class="d-flex justify-content-center align-items-center" style="background-color: lime;">
									<p class="card-text text-center"><?= $key ?></p>
								</div>
								<img src="<?php echo $top[10] == 1 ? '../Foto/' . $top[11] . '.jpeg' : '../img/Blank_foto.png'; ?>" class="card-img-top" alt="..." width="100" height="200">
								<div class="d-flex justify-content-center align-items-center" style="background-color: lime;">
									<p class="card-text text-center"><?= $top[8] ?></p>
								</div>
							</div>

						<?php } ?>
					</div>
					<div class="row">
						<h6 class="fw-bold">Terbawah <?php echo $bb[str_replace('b', '', $bg4) - 1] . ' ' . $thn1 ?></h6>
						<?php foreach ($bottom_bi as $key => $bottom) {
						?>
							<div class="col-md-12 mb-3 px-4">
								<div class="d-flex justify-content-center align-items-center" style="background-color: red;">
									<p class="card-text text-center"><?= $key ?></p>
								</div>
								<img src="<?php echo $bottom[10] == 1 ? '../Foto/' . $bottom[11] . '.jpeg' : '../img/Blank_foto.png'; ?>" class="card-img-top" alt="..." width="100" height="200">
								<div class="d-flex justify-content-center align-items-center" style="background-color: red;">
									<p class="card-text text-center"><?= $bottom[8] ?></p>
								</div>
							</div>
						<?php } ?>
					</div>

				</div>
			</div>
			<div class="col-md-6">
				<div class="card-body" style="background-color: #EDEDED ;">
					<div class="row mb-3">
						<h6 class="fw-bold">Teratas sd <?php echo $bb[str_replace('b', '', $bg4) - 1] . ' ' . $thn1 ?></h6>
						<?php foreach ($top_sdbi as $key => $top) {
						?>

							<div class="col-md-12 mb-3 px-4">
								<div class="d-flex justify-content-center align-items-center" style="background-color: lime;">
									<p class="card-text text-center"><?= $key ?></p>
								</div>
								<img src="<?php echo $top[10] == 1 ? '../Foto/' . $top[11] . '.jpeg' : '../img/Blank_foto.png'; ?>" class="card-img-top" alt="..." width="100" height="200">
								<div class="d-flex justify-content-center align-items-center" style="background-color: lime;">
									<p class="card-text text-center"><?= $top[8] ?></p>
								</div>
							</div>

						<?php } ?>
					</div>
					<div class="row">
						<h6 class="fw-bold">Terbawah sd <?php echo $bb[str_replace('b', '', $bg4) - 1] . ' ' . $thn1 ?></h6>
						<?php foreach ($bottom_sdbi as $key => $bottom) {
						?>
							<div class="col-md-12 mb-3 px-4">
								<div class="d-flex justify-content-center align-items-center" style="background-color: red;">
									<p class="card-text text-center"><?= $key ?></p>
								</div>
								<img src="<?php echo $bottom[10] == 1 ? '../Foto/' . $bottom[11] . '.jpeg' : '../img/Blank_foto.png'; ?>" class="card-img-top" alt="..." width="100" height="200">
								<div class="d-flex justify-content-center align-items-center" style="background-color: red;">
									<p class="card-text text-center"><?= $bottom[8] ?></p>
								</div>
							</div>
						<?php } ?>

					</div>

				</div>
			</div>

		</div>



	</div>


	<?php
	$data1 = [
		[
			"dtgl" => "2",
			"dbgt" => 28197.0,
			"dact" => 25723.0
		],
		[
			"dtgl" => "3",
			"dbgt" => 28197.0,
			"dact" => 27224.0
		],
		[
			"dtgl" => "5",
			"dbgt" => 28197.0,
			"dact" => 25130.0
		],
		[
			"dtgl" => "6",
			"dbgt" => 28197.0,
			"dact" => 23061.0
		],
		[
			"dtgl" => "7",
			"dbgt" => 28197.0,
			"dact" => 21859.0
		],
		[
			"dtgl" => "8",
			"dbgt" => 28197.0,
			"dact" => 21035.0
		]
	];
	$data2 = [
		[
			"dtgl" => "9",
			"dbgt" => 28197.0,
			"dact" => 22650.0
		],
		[
			"dtgl" => "10",
			"dbgt" => 28197.0,
			"dact" => 23484.0
		],
		[
			"dtgl" => "11",
			"dbgt" => 28197.0,
			"dact" => 24449.0
		],
		[
			"dtgl" => "12",
			"dbgt" => 28197.0,
			"dact" => 23797.0
		],
		[
			"dtgl" => "13",
			"dbgt" => 28197.0,
			"dact" => 24197.0
		],
		// ... dan seterusnya
	];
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
		var chart = new ApexCharts(document.querySelector("#grafik_estate2"), options);
		chart.render();
	</script>
<?php
}
?>