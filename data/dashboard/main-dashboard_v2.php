<?php
include '../conn.php';
include '../fungsi.php';

$time_sekarang = time();
if ($user_name == 'Administrator' or $user_name == 'Admin') {
	$balik = 'BGA';
} elseif (substr($user_name, 0, 3) == 'REG' or substr($user_name, 0, 3) == 'Are' or substr($user_name, 0, 3) == 'KAL' or substr($user_name, 0, 3) == 'RIA') {
	$balik = $user_name;
} else {
	$balik = '';
}
if (!isset($_GET['pu']) || $_GET['pu'] == '') {
	$pu = $balik;
} else {
	$pu = $_GET['pu'];
}
$pu0 = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE (nama_provinsi='$pu' or class='$pu' or nama_region='$pu' or nama_unit='$pu') AND kelompok='Estate'");
if (mysqli_num_rows($pu0) == 0) {
	$pu = 'BGA';
} else {
	$pu = $pu;
}

if (!isset($_GET['pi']) || $_GET['pi'] == '') {
	$pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
	$pi = $_GET['pi'];
}
if (!isset($_GET['pl']) || $_GET['pl'] == '') {
	$pl = date("d-m-Y", strtotime("-2 days", $time_sekarang));
} else {
	$pl = $_GET['pl'];
}
if ($pi == '') {
	$pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
	$pi = date("d-m-Y", strtotime($pi));
}


$w0 = substr($pi, 0, 2);
$w1 = substr($pl, 0, 2);
$xb0 = substr($pi, 3, 2);
$thn1 = substr($pi, 6, 4);
$thn2 = $thn1 - 1;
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

$bln = date('m', strtotime('-1 month', strtotime($pi)));
//if ($bln1 == 1) {
//	$bln2 = 12;
//} else {
//	$bln2 = $bln1 - 1;
//}
if ($bln == 10) {
	$bln2 = '9';
} else {
	$bln2 = $bln;
}
$tsdhi = sdhi($w0);
$bl = 'b' . $bln2;
$bi = 'b' . $bln1;
$sbl = sdbl($bln1);
$sebulan = sbln($bln1);
$eshow = esum($pu);
$mshow = msum($pu);


$current_year = date('Y');
$month = date('m', strtotime($pi));

if (substr($month, 0, 1) == 0) {
	$current_month = substr($month, 1);
} else {
	$current_month = $month;
}

$bulan = array(
	'1' => 'JAN',
	'2' => 'FEB',
	'3' => 'MAR',
	'4' => 'APR',
	'5' => 'MEI',
	'6' => 'JUN',
	'7' => 'JUL',
	'8' => 'AGST',
	'9' => 'SEP',
	'10' => 'OKT',
	'11' => 'NOV',
	'12' => 'DES'
);
if ($bln1 == 1 && $thn1 == $current_year) {
	$x = 12;
	$tahunx = $thn1 - 1;
} elseif ($bln1 != 1 && $thn1 == $current_year) {
	$x = $bln1 - 1;
	$tahunx = $thn1;
} elseif ($bln1 == 1 && $thn1 != $current_year) {
	$x = 12;
	$tahunx = $thn1 - 1;
} elseif ($bln1 != 1 && $thn1 != $current_year) {
	$x = $bln1;
	$tahunx = $thn1;
}

$bulan_teks2 = $bulan[$x];
$bulan_teks = $bulan[$bln1];
$format_baru = $w0 . ' ' . $bulan_teks . ' ' . $thn1;
$format_baru2 =  $bulan_teks2 . ' ' . $tahunx;
?>
<style type="text/css">
	body {
		font-family: sans-serif;
	}

	.lingkaran1 {
		width: 100px;
		height: 80px;
		background: #dac52c;
		border-radius: 10%;
	}
</style>
<style>
	/* .text1 {
		writing-mode: tb-rl;
		-webkit-transform: rotate(-90deg);
		-moz-transform: rotate(-90deg);
		-o-transform: rotate(-90deg);
		-ms-transform: rotate(-90deg);
		transform: rotate(180deg);
		white-space: nowrap;
	} */

	/*  SPAPSI TITIK DUA */
	.chart-item {
		display: flex;
		justify-content: space-between;
		align-items: center;
		width: 100%;
		/* Atur lebar minimum */
		margin-bottom: 5px;
	}

	.chart-item a {
		flex: 1;
		text-decoration: underline;
	}

	.chart-item span {
		flex: 1;
		/* display: flex; */
		/* justify-content: flex-start; */
		/* align-items: center; */
	}

	/* .dot { */
	/* margin: 0 5px;
		width: 10px;
		text-align: center; */
	/* } */

	/* END SPAPSI TITIK DUA */

	/* PROGRESS CIRCLE */
	.kotak {
		width: 50%;
	}

	.kotak-mill {
		width: 75%;
	}

	.ach-budget-mill {
		position: absolute;
		top: 70%;
		left: 50%;
		transform: translate(-50%, -50%);
		font-size: 12px;
		font-weight: bold;
		color: #4507f0;
	}

	.progress-value-mill {
		position: absolute;
		top: 50%;
		/* Sesuaikan posisi atas */
		left: 50%;
		transform: translate(-50%, -50%);
		/* Sesuaikan posisi kiri */
		font-size: 35px;
		font-weight: bold;
		color: #4507f0;
	}

	.progress-value-mill2 {
		position: absolute;
		top: 50%;
		/* Sesuaikan posisi atas */
		left: 50%;
		transform: translate(-50%, -50%);
		/* Sesuaikan posisi kiri */
		font-size: 35px;
		font-weight: bold;
		color: #4507f0;
	}

	.circular-progress-mill {
		position: relative;
		width: 100%;
		/* Menggunakan lebar 100% daripada tinggi 100% */
		padding-bottom: 100%;
		/* Membuatnya menjadi kotak berdasarkan aspek rasio 1:1 */
		border-radius: 50%;
		background: conic-gradient(#4507f0 3.6deg, #ededed 0deg);
		display: flex;
		align-items: center;
		justify-content: center;
	}

	.circular-progress-mill::before {
		content: "";
		position: absolute;
		top: 5%;
		/* Sesuaikan posisi atas */
		left: 5%;
		/* Sesuaikan posisi kiri */
		height: 90%;
		/* Sesuaikan tinggi */
		width: 90%;
		/* Sesuaikan lebar */
		border-radius: 50%;
		background-color: #fff;
	}

	.circular-progress-mill2 {
		position: relative;
		width: 100%;
		/* Menggunakan lebar 100% daripada tinggi 100% */
		padding-bottom: 100%;
		/* Membuatnya menjadi kotak berdasarkan aspek rasio 1:1 */
		border-radius: 50%;
		background: conic-gradient(#4507f0 3.6deg, #ededed 0deg);
		display: flex;
		align-items: center;
		justify-content: center;
	}

	.circular-progress-mill2::before {
		content: "";
		position: absolute;
		top: 5%;
		/* Sesuaikan posisi atas */
		left: 5%;
		/* Sesuaikan posisi kiri */
		height: 90%;
		/* Sesuaikan tinggi */
		width: 90%;
		/* Sesuaikan lebar */
		border-radius: 50%;
		background-color: #fff;
	}

	.circular-progress {
		position: relative;
		width: 100%;
		/* Menggunakan lebar 100% daripada tinggi 100% */
		padding-bottom: 100%;
		/* Membuatnya menjadi kotak berdasarkan aspek rasio 1:1 */
		border-radius: 50%;
		background: conic-gradient(#4507f0 3.6deg, #ededed 0deg);
		display: flex;
		align-items: center;
		justify-content: center;
	}

	.circular-progress::before {
		content: "";
		position: absolute;
		top: 5%;
		/* Sesuaikan posisi atas */
		left: 5%;
		/* Sesuaikan posisi kiri */
		height: 90%;
		/* Sesuaikan tinggi */
		width: 90%;
		/* Sesuaikan lebar */
		border-radius: 50%;
		background-color: #fff;
	}

	.progress-value {
		position: absolute;
		top: 50%;
		/* Sesuaikan posisi atas */
		left: 50%;
		transform: translate(-50%, -50%);
		/* Sesuaikan posisi kiri */
		font-size: 40px;
		font-weight: 600;
		color: #4507f0;
	}

	.ach-budget {
		position: absolute;
		top: 65%;
		left: 50%;
		transform: translate(-50%, -50%);
		font-size: 16px;
		font-weight: 600;
		color: #4507f0;
	}


	.hotnews {
		width: 180px;
		height: 180px;
		/* background-image: url(../img/hotnews.png); */
		display: inline-block;
		background-repeat: no-repeat;
		text-indent: -9999px;
		position: absolute;
		/* top: -3px; */
		z-index: 999;
		/* right: -112px; */
	}

	@media (max-width: 576px) {
		.hotnews {
			width: 80px;
			height: 80px;

		}

		.slider {
			height: 200px;
		}
	}


	@media (max-width: 768px) {
		.hotnews {
			width: 80px;
			height: 80px;

		}

		.slider {
			height: 300px;
		}
	}

	/* END PROGRESS CIRCLE */
</style>
<div id="content">

	<section class="section mt-5">
		<div class="row mt-2 mb-2">
			<div class="col-md-12">
				<!-- Browser Default Validation -->
				<form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" action="javascript:void(0)">

					<div class="col-md-2">
						<div class="input-group-prepend">
							<span class="input-group-text">Unit Kerja</span>
							<select name="pu" id="pu" class="form-control select2bs4" style="width:100%">
								<option value="<?php echo $pu ?>"><?php echo uk($pu) ?></option>
								<option value="BGA">BGA</option>
								<?php
								$tahun_sekarang = date('Y');
								echo '<optgroup label="LOKASI" >';
								$q2 = mysqli_query($conn_master, "SELECT nama_provinsi as nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' GROUP BY nama_provinsi ORDER BY id_provinsi");
								while ($r = mysqli_fetch_array($q2)) {
									if ($pu == $r['nama_region']) {
										$f = 'disabled';
									} else {
										$f = '';
									}
									echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
								}
								echo '</optgroup>';
								echo '<optgroup label="MDO" >';
								$q2 = mysqli_query($conn_master, "SELECT class as nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' GROUP BY class");
								while ($r = mysqli_fetch_array($q2)) {
									if ($pu == $r['nama_region']) {
										$f = 'disabled';
									} else {
										$f = '';
									}
									echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
								}
								echo '</optgroup>';
								echo '<optgroup label="REGION" >';
								$q2 = mysqli_query($conn_master, "SELECT nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' GROUP BY nama_region ORDER BY id_region");
								while ($r = mysqli_fetch_array($q2)) {
									if ($pu == $r['nama_region']) {
										$f = 'disabled';
									} else {
										$f = '';
									}
									echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
								}
								echo '</optgroup>';
								echo '<optgroup label="ESTATE" >';
								$q2 = mysqli_query($conn_master, "SELECT nama_unit as nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' ORDER BY id");
								while ($r = mysqli_fetch_array($q2)) {
									if ($pu == $r['nama_region']) {
										$f = 'disabled';
									} else {
										$f = '';
									}
									echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
								}
								echo '</optgroup>';
								?>
							</select>
						</div>
					</div>

					<div class="col-md-3">
						<div class="input-group">
							<span class="input-group-text" id="inputGroupPrepend2">Tanggal Laporan</span>
							<input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
							<span class="input-group-text d-none">Tgl HL</span>
							<input type="text" name="pl" id="pl" class="form-select d-none" value="<?php echo $pl ?>" maxlength="10" readonly />
						</div>
					</div>

					<div class="col-2">
						<button id="submit" type="submit" class="btn btn-primary">Kalkulasi</button>
					</div>
					<div class="col-2">
						<button class="btn btn-warning" type="button" id="submit_load" style="display:none" disabled>
							<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
							Proses...
						</button>
					</div>

				</form>

			</div>

		</div>

		<?php //$all_news = mysqli_query($conn, "select * from db_newspaper where status = 1 ORDER BY created_at DESC"); 
		?>
		<!--<div id="carouselExampleIndicators" class="carousel slide mb-3" data-ride="carousel"> -->


		<!--<ol class="carousel-indicators"> -->
		<?php
		//foreach ($all_news as $key => $row) {
		?>
		<!-- <li data-target="#carouselExampleIndicators" data-slide-to=" $key ?>" class=" $key == 0 ? 'active' : '' ?>"></li> -->
		<?php //} 
		?>
		<!--</ol> -->
		<!-- <div class="carousel-inner">
				<div><img class="hotnews" src="../img/hotnews.png" alt=""></div>
				<?php
				//foreach ($all_news as $key => $row) {
				?>
					<div class="carousel-item  $key == 0 ? 'active' : '' ?>">
						<div class="row d-flex justify-content-center">
							<div class="col-lg-12">
								<img class="d-block slider" style="width: 100%;" src="all_image/img_newspaper/ $row['gambar'] ?>" alt="First slide">
							</div>
						</div>
					</div>
				<?php //} 
				?>
				<a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
					<span class="carousel-control-prev-icon" aria-hidden="true"></span>
					<span class="sr-only">Previous</span>
				</a>
				<a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
					<span class="carousel-control-next-icon" aria-hidden="true"></span>
					<span class="sr-only">Next</span>
				</a>
			</div> -->
	</section>

	<section class="section mt-3">
		<div class="row">
			<h4 class="fw-bold">● PRODUKSI TBS INTERNAL</h4>
			<div class="col-12 col-sm-6 col-md-6 col-lg-4 d-flex align-items-stretch flex-column">
				<div class="card bg-white d-flex flex-fill">
					<div class="card-header d-flex flex-column text-muted border-bottom-0" style="background-color:#FFF"> <!-- #203764 -->
						<h4 class="text-primary fw-bold">TBS INTERNAL HARI INI</h4>
						<p class="fw-bold title" style="text-decoration: underline;"><?php echo uk(strtoupper($pu)) . ' - ' . $format_baru ?> </p>
					</div>
					<div class="text-center">
						<button class="btn btn-warning mx-auto" type="button" id="load_internal_hi" style="display:none" disabled>
							<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
							Proses...
						</button>
					</div>
					<div class="data-grafik_tbs_internal1"></div>
				</div>
			</div>

			<div class="col-12 col-sm-6 col-md-6 col-lg-4 d-flex align-items-stretch flex-column">
				<div class="card bg-white d-flex flex-fill">
					<div class="card-header d-flex flex-column text-muted border-bottom-0" style="background-color:#FFF"> <!-- #203764 -->
						<h4 class="text-primary fw-bold">TBS INTERNAL sd HARI INI</h4>
						<p class="fw-bold title" style="text-decoration: underline;"><?php echo uk(strtoupper($pu)) . ' - ' . $format_baru ?> </p>
					</div>
					<div class="text-center">
						<button class="btn btn-warning mx-auto" type="button" id="load_internal_sdhi" style="display:none" disabled>
							<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
							Proses...
						</button>
					</div>
					<div class="data-grafik_tbs_internal2"></div>
				</div>
			</div>

			<div class="col-12 col-sm-6 col-md-6 col-lg-4 d-flex align-items-stretch flex-column">
				<div class="card bg-white d-flex flex-fill">
					<div class="card-header d-flex flex-column text-muted border-bottom-0" style="background-color:#FFF"> <!-- #203764 -->
						<h4 class="text-primary fw-bold">TBS INTERNAL sd BULAN INI</h4>
						<p class="fw-bold title" style="text-decoration: underline;"><?php echo uk(strtoupper($pu)) . ' - ' . $format_baru ?> </p>
					</div>
					<div class="text-center">
						<button class="btn btn-warning mx-auto" type="button" id="load_internal_sdbi" style="display:none" disabled>
							<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
							Proses...
						</button>
					</div>
					<div class="data-grafik_tbs_internal3"></div>
				</div>
			</div>
			<!-- End row -->
		</div>
	</section>

	<section class="section">
		<div class="row">
			<h4 class="fw-bold">● PRODUKSI TBS EKSTERNAL</h4>
			<div class="col-12 col-sm-6 col-md-6 col-lg-4 d-flex align-items-stretch flex-column">
				<div class="card bg-white d-flex flex-fill">
					<div class="card-header d-flex flex-column text-muted border-bottom-0" style="background-color:#FFF"> <!-- #203764 -->
						<h4 class="text-primary fw-bold">TBS EKSTERNAL HARI INI</h4>
						<p class="fw-bold title" style="text-decoration: underline;"><?php echo uk(strtoupper($pu)) . ' - ' . $format_baru ?> </p>
					</div>
					<div class="text-center">
						<button class="btn btn-warning mx-auto" type="button" id="load_eksternal_hi" style="display:none" disabled>
							<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
							Proses...
						</button>
					</div>
					<div class="data-grafik_tbs_eksternal1"></div>
				</div>
			</div>

			<div class="col-12 col-sm-6 col-md-6 col-lg-4 d-flex align-items-stretch flex-column">
				<div class="card bg-white d-flex flex-fill">
					<div class="card-header d-flex flex-column text-muted border-bottom-0" style="background-color:#FFF"> <!-- #203764 -->
						<h4 class="text-primary fw-bold">TBS EKSTERNAL sd HARI INI</h4>
						<p class="fw-bold title" style="text-decoration: underline;"><?php echo uk(strtoupper($pu)) . ' - ' . $format_baru ?> </p>
					</div>
					<div class="text-center">
						<button class="btn btn-warning mx-auto" type="button" id="load_eksternal_sdhi" style="display:none" disabled>
							<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
							Proses...
						</button>
					</div>
					<div class="data-grafik_tbs_eksternal2"></div>
				</div>
			</div>

			<div class="col-12 col-sm-6 col-md-6 col-lg-4 d-flex align-items-stretch flex-column">
				<div class="card bg-white d-flex flex-fill">
					<div class="card-header d-flex flex-column text-muted border-bottom-0" style="background-color:#FFF"> <!-- #203764 -->
						<h4 class="text-primary fw-bold">TBS EKSTERNAL sd BULAN INI</h4>
						<p class="fw-bold title" style="text-decoration: underline;"><?php echo uk(strtoupper($pu)) . ' - ' . $format_baru ?> </p>
					</div>
					<div class="text-center">
						<button class="btn btn-warning mx-auto" type="button" id="load_eksternal_sdbi" style="display:none" disabled>
							<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
							Proses...
						</button>
					</div>
					<div class="data-grafik_tbs_eksternal3"></div>
				</div>
			</div>
			<!-- End row -->
		</div>
	</section>

	<section class="section">
		<div class="row">
			<h4 class="fw-bold">● PENGOLAHAN MILL</h4>
			<div class="col-12 col-sm-6 col-md-6 col-lg-4 d-flex align-items-stretch flex-column">
				<div class="card bg-white d-flex flex-fill">
					<div class="card-header d-flex flex-column text-muted border-bottom-0" style="background-color:#FFF"> <!-- #203764 -->
						<h4 class="text-primary fw-bold">PENGOLAHAN MILL HARI INI</h4>
						<p class="fw-bold title" style="text-decoration: underline;"><?php echo uk(strtoupper($pu)) . ' - ' . $format_baru ?> </p>
					</div>
					<div class="text-center">
						<button class="btn btn-warning mx-auto" type="button" id="load_mill_hi" style="display:none" disabled>
							<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
							Proses...
						</button>
					</div>
					<div class="data-grafik_mill1"></div>
				</div>
			</div>

			<div class="col-12 col-sm-6 col-md-6 col-lg-4 d-flex align-items-stretch flex-column bg-white">
				<div class="card bg-white d-flex flex-fill">
					<div class="card-header d-flex flex-column text-muted border-bottom-0" style="background-color:#FFF"> <!-- #203764 -->
						<h4 class="text-primary fw-bold">PENGOLAHAN MILL sd HARI INI</h4>
						<p class="fw-bold title" style="text-decoration: underline;"><?php echo uk(strtoupper($pu)) . ' - ' . $format_baru ?> </p>
					</div>
					<div class="row bg-white me-0 ms-2">
						<div class="input-group mb-3 bg-white" id="lap_mill_sdhi">
							<label class="input-group-text" for="inputGroupSelect01">Pilih Laporan</label>
							<button type="button" class="btn btn-outline-primary lap_mill_sdhi active" id="oer">OER</button>
							<button type="button" class="btn btn-outline-primary lap_mill_sdhi" id="ker">KER</button>
							<button type="button" class="btn btn-outline-primary lap_mill_sdhi" id="cpo">CPO</button>
							<button type="button" class="btn btn-outline-primary lap_mill_sdhi" id="kernel">KERNEL</button>
						</div>
					</div>
					<div class="text-center">
						<button class="btn btn-warning mx-auto" type="button" id="load_mill_sdhi" style="display:none" disabled>
							<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
							Proses...
						</button>
					</div>
					<div class="data-grafik_mill2"></div>
				</div>
			</div>

			<div class="col-12 col-sm-6 col-md-6 col-lg-4 d-flex align-items-stretch flex-column">
				<div class="card bg-white d-flex flex-fill">
					<div class="card-header d-flex flex-column text-muted border-bottom-0" style="background-color:#FFF"> <!-- #203764 -->
						<h4 class="text-primary fw-bold">PENGOLAHAN MILL sd BULAN INI</h4>
						<p class="fw-bold title" style="text-decoration: underline;"><?php echo uk(strtoupper($pu)) . ' - ' . $format_baru ?> </p>
					</div>
					<div class="row bg-white me-0 ms-2">
						<div class="input-group mb-3 bg-white" id="lap_mill_sdbi">
							<label class="input-group-text" for="inputGroupSelect01">Pilih Laporan</label>
							<button type="button" class="btn btn-outline-primary lap_mill_sdbi active" id="oer">OER</button>
							<button type="button" class="btn btn-outline-primary lap_mill_sdbi" id="ker">KER</button>
							<button type="button" class="btn btn-outline-primary lap_mill_sdbi" id="cpo">CPO</button>
							<button type="button" class="btn btn-outline-primary lap_mill_sdbi" id="kernel">KERNEL</button>
						</div>
					</div>
					<div class="text-center">
						<button class="btn btn-warning mx-auto" type="button" id="load_mill_sdbi" style="display:none" disabled>
							<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
							Proses...
						</button>
					</div>
					<div class="data-grafik_mill3"></div>
				</div>
			</div>
			<!-- End row -->
		</div>
	</section>

	<!-- <section class="section">
		<div class="row">
			<h4 class="fw-bold">● CLIMATE CHANGE</h4>
			<div class="col-12 col-sm-6 col-md-6 col-lg-4 d-flex align-items-stretch flex-column">
				<div class="card bg-white d-flex flex-fill">
					<div class="card-header d-flex flex-column text-muted border-bottom-0" style="background-color:#FFF"> 
						<h4 class="text-primary fw-bold">CURAH HUJAN HARI INI</h4>
						<p class="fw-bold title" style="text-decoration: underline;"><?= 'BGA - ' . $format_baru ?> </p>
					</div>
					<div class="text-center">
						<button class="btn btn-warning mx-auto" type="button" id="load_rain_hi" style="display:none" disabled>
							<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
							Proses...
						</button>
					</div>
					<div class="data-grafik_rain1"></div>
				</div>
			</div>

			<div class="col-12 col-sm-6 col-md-6 col-lg-4 d-flex align-items-stretch flex-column">
				<div class="card bg-white d-flex flex-fill">
					<div class="card-header d-flex flex-column text-muted border-bottom-0" style="background-color:#FFF"> 
						<h4 class="text-primary fw-bold">HISTORIS CURAH HUJAN TAHUN INI</h4>
						<p class="fw-bold title" style="text-decoration: underline;"><?= 'BGA - ' . $format_baru ?> </p>
					</div>
					<div class="text-center">
						<button class="btn btn-warning mx-auto" type="button" id="load_rain_sdhi" style="display:none" disabled>
							<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
							Proses...
						</button>
					</div>
					<div class="data-grafik_rain2"></div>
				</div>
			</div>

			<div class="col-12 col-sm-6 col-md-6 col-lg-4 d-flex align-items-stretch flex-column">
				<div class="card bg-white d-flex flex-fill">
					<div class="card-header d-flex flex-column text-muted border-bottom-0" style="background-color:#FFF"> 
						<h4 class="text-primary fw-bold">HISTORIS CURAH HUJAN</h4>
						<p class="fw-bold title" style="text-decoration: underline;"><?= 'BGA - ' . $format_baru ?> </p>
					</div>
					<div class="text-center">
						<button class="btn btn-warning mx-auto" type="button" id="load_rain_sdbi" style="display:none" disabled>
							<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
							Proses...
						</button>
					</div>
					<div class="data-grafik_rain3"></div>
				</div>
			</div>
		</div>
	</section> -->

	<section class="section">
		<!-- <div class="row">
			<h4 class="fw-bold">● ESTATE MONTHLY PERFORMANCE</h4>
			<div class="col-12 col-sm-6 col-md-6 col-lg-4 d-flex align-items-stretch flex-column">
				<div class="card bg-white d-flex flex-fill">
					<div class="card-header d-flex flex-column text-muted border-bottom-0" style="background-color:#FFF"> 
						<h4 class="text-primary work-title fw-bold">WORK QUALITY HARVESTING</h4>
						<p class="fw-bold title2" style="text-decoration: underline;"><?php echo uk(strtoupper($pu)) . ' - ' . $format_baru2 ?> </p>
					</div>
					<div class="row bg-white me-0 ms-2">
						<div class="col-6">
							<div class="input-group mb-3 bg-white">
								<label class="input-group-text" for="inputGroupSelect01">Pilih Laporan</label>
								<select class="form-select" id="lap_work_quality">
									<option value="work_quality" selected>Work Quality</option>
									<option value="ffb_quality">FFB Quality</option>
								</select>
							</div>
						</div>
						<div class="col-6">
							<select class="form-select" id="detail_work_quality">
								<option value="QLHV" selected>Harvesting</option>
								<option value="PMMN">Manuring</option>
								<option value="PSPT">Spraying</option>
							</select>
						</div>
					</div>
					<div class="data-grafik_estate1"></div>
				</div>
			</div>

			<div class="col-12 col-sm-6 col-md-6 col-lg-4 d-flex align-items-stretch flex-column">
				<div class="card bg-white d-flex flex-fill">
					<div class="card-header d-flex flex-column text-muted border-bottom-0" style="background-color:#FFF"> 
						<h4 class="text-primary work-title fw-bold">WORK QUALITY-HARVESTING</h4>
						<p class="fw-bold title2" style="text-decoration: underline;"><?php echo uk(strtoupper($pu)) . ' - ' . $format_baru2 ?> </p>
					</div>
					<div class="data-grafik_estate2"></div>
				</div>
			</div>

			<div class="col-12 col-sm-6 col-md-6 col-lg-4 d-flex align-items-stretch flex-column">
				<div class="card bg-white d-flex flex-fill">
					<div class="card-header d-flex flex-column text-muted border-bottom-0" style="background-color:#FFF"> 
						<h4 class="text-primary work-title fw-bold">WORK QUALITY-HARVESTING</h4>
						<p class="fw-bold title2" style="text-decoration: underline;"><?php echo uk(strtoupper($pu)) . ' - ' . $format_baru2 ?> </p>
					</div>
					<div class="data-grafik_estate3"></div>
				</div>
			</div>
		</div> -->

		<!-- <div class="row">
			<h4 class="fw-bold">● ESTATE MONTHLY PERFORMANCE</h4>
			<div class="col-12 col-sm-6 col-md-6 col-lg-4 d-flex align-items-stretch flex-column">
				<div class="card bg-white d-flex flex-fill">
					<div class="card-header d-flex flex-column text-muted border-bottom-0" style="background-color:#FFF">
						<h4 class="text-primary work-title1 fw-bold">WORK QUALITY HARVESTING</h4>
						<p class="fw-bold title2" style="text-decoration: underline;"><?php echo uk(strtoupper($pu)) . ' - ' . $format_baru2 ?> </p>
					</div>
					<div class="row bg-white me-0 ms-2">
						<div class="col-8">
							<div class="input-group mb-3 bg-white">
								<label class="input-group-text" for="inputGroupSelect01">Pilih Laporan</label>
								<select class="form-select" id="lap_work_quality1">
									<option value="QLHV" selected>Harvesting</option>
									<option value="PMMN">Manuring</option>
									<option value="PSPT">Spraying</option>
								</select>
							</div>
						</div>
					</div>
					<div class="data-grafik_estate_work_quality1"></div>
				</div>
			</div>
			<div class="col-12 col-sm-6 col-md-6 col-lg-4 d-flex align-items-stretch flex-column">
				<div class="card bg-white d-flex flex-fill">
					<div class="card-header d-flex flex-column text-muted border-bottom-0" style="background-color:#FFF"> 
						<h4 class="text-primary work-title2 fw-bold">WORK QUALITY MANURING</h4>
						<p class="fw-bold title2" style="text-decoration: underline;"><?php echo uk(strtoupper($pu)) . ' - ' . $format_baru2 ?> </p>
					</div>
					<div class="row bg-white me-0 ms-2">
						<div class="col-8">
							<div class="input-group mb-3 bg-white">
								<label class="input-group-text" for="inputGroupSelect01">Pilih Laporan</label>
								<select class="form-select" id="lap_work_quality2">
									<option value="QLHV">Harvesting</option>
									<option value="PMMN" selected>Manuring</option>
									<option value="PSPT">Spraying</option>
								</select>
							</div>
						</div>
					</div>
					<div class="data-grafik_estate_work_quality2"></div>
				</div>
			</div>
			<div class="col-12 col-sm-6 col-md-6 col-lg-4 d-flex align-items-stretch flex-column">
				<div class="card bg-white d-flex flex-fill">
					<div class="card-header d-flex flex-column text-muted border-bottom-0" style="background-color:#FFF">
						<h4 class="text-primary work-title3 fw-bold">WORK QUALITY SPRAYING</h4>
						<p class="fw-bold title2" style="text-decoration: underline;"><?php echo uk(strtoupper($pu)) . ' - ' . $format_baru2 ?> </p>
					</div>
					<div class="row bg-white me-0 ms-2">
						<div class="col-8">
							<div class="input-group mb-3 bg-white">
								<label class="input-group-text" for="inputGroupSelect01">Pilih Laporan</label>
								<select class="form-select" id="lap_work_quality3">
									<option value="QLHV">Harvesting</option>
									<option value="PMMN">Manuring</option>
									<option value="PSPT" selected>Spraying</option>
								</select>
							</div>
						</div>
					</div>
					<div class="data-grafik_estate_work_quality3"></div>
				</div>
			</div>

		</div>
		<div class="row">
			<div class="col-12 col-sm-6 col-md-6 col-lg-4 d-flex align-items-stretch flex-column">
				<div class="card bg-white d-flex flex-fill">
					<div class="card-header d-flex flex-column text-muted border-bottom-0" style="background-color:#FFF">
						<h4 class="text-primary ffb-title1 fw-bold">FFB QUALITY RIPENESS</h4>
						<p class="fw-bold title2" style="text-decoration: underline;"><?php echo uk(strtoupper($pu)) . ' - ' . $format_baru2 ?> </p>
					</div>
					<div class="row bg-white me-0 ms-2">
						<div class="col-8">
							<div class="input-group mb-3 bg-white">
								<label class="input-group-text" for="inputGroupSelect01">Pilih Laporan</label>
								<select class="form-select" id="lap_ffb_quality1">
									<option value="RPNS" selected>Ripeness</option>
									<option value="UNRP">Unripe</option>
									<option value="UNDR">Underripe</option>
									<option value="OVER">Overripe</option>
									<option value="KONT">Kontaminasi</option>
									<option value="VCUT">V-Cut</option>
									<option value="LOSE">% Brondolan</option>
									<option value="EMPT">Empty Bunch</option>
								</select>
							</div>
						</div>
					</div>
					<div class="data-grafik_estate_ffb_quality1"></div>
				</div>
			</div>
			<div class="col-12 col-sm-6 col-md-6 col-lg-4 d-flex align-items-stretch flex-column">
				<div class="card bg-white d-flex flex-fill">
					<div class="card-header d-flex flex-column text-muted border-bottom-0" style="background-color:#FFF"> 
						<h4 class="text-primary ffb-title2 fw-bold">FFB QUALITY UNRIPE</h4>
						<p class="fw-bold title2" style="text-decoration: underline;"><?php echo uk(strtoupper($pu)) . ' - ' . $format_baru2 ?> </p>
					</div>
					<div class="row bg-white me-0 ms-2">
						<div class="col-8">
							<div class="input-group mb-3 bg-white">
								<label class="input-group-text" for="inputGroupSelect01">Pilih Laporan</label>
								<select class="form-select" id="lap_ffb_quality2">
									<option value="RPNS">Ripeness</option>
									<option value="UNRP" selected>Unripe</option>
									<option value="UNDR">Underripe</option>
									<option value="OVER">Overripe</option>
									<option value="KONT">Kontaminasi</option>
									<option value="VCUT">V-Cut</option>
									<option value="LOSE">% Brondolan</option>
									<option value="EMPT">Empty Bunch</option>
								</select>
							</div>
						</div>
					</div>
					<div class="data-grafik_estate_ffb_quality2"></div>
				</div>
			</div>
			<div class="col-12 col-sm-6 col-md-6 col-lg-4 d-flex align-items-stretch flex-column">
				<div class="card bg-white d-flex flex-fill">
					<div class="card-header d-flex flex-column text-muted border-bottom-0" style="background-color:#FFF"> 
						<h4 class="text-primary ffb-title3 fw-bold">FFB QUALITY KONTAMINASI</h4>
						<p class="fw-bold title2" style="text-decoration: underline;"><?php echo uk(strtoupper($pu)) . ' - ' . $format_baru2 ?> </p>
					</div>
					<div class="row bg-white me-0 ms-2">
						<div class="col-8">
							<div class="input-group mb-3 bg-white">
								<label class="input-group-text" for="inputGroupSelect01">Pilih Laporan</label>
								<select class="form-select" id="lap_ffb_quality3">
									<option value="RPNS" selected>Ripeness</option>
									<option value="UNRP">Unripe</option>
									<option value="UNDR">Underripe</option>
									<option value="OVER">Overripe</option>
									<option value="KONT" selected>Kontaminasi</option>
									<option value="VCUT">V-Cut</option>
									<option value="LOSE">% Brondolan</option>
									<option value="EMPT">Empty Bunch</option>
								</select>
							</div>
						</div>
					</div>
					<div class="data-grafik_estate_ffb_quality3"></div>
				</div>
			</div>
		</div> -->
	</section>

</div>


<!-- <script>
	$(document).ready(function() {
		$("#lap_work_quality").change(function() {
			if ($(this).val() === "ffb_quality") {
				$('.work-title').html('FFB QUALITY RIPENESS')
				$("#detail_work_quality").html(`
                <option value="RPNS" selected>Ripeness</option>
                <option value="UNRP">Unripe</option>
                <option value="UNDR">Underripe</option>
                <option value="OVER">Overripe</option>
                <option value="KONT">Kontaminasi</option>
                <option value="VCUT">V-Cut</option>
                <option value="LOSE">% Brondolan</option>
                <option value="EMPT">Empty Bunch</option>
            `);
			} else {
				$('.work-title').html('WORK QUALITY HARVESTING')
				// Jika lap_work_quality tidak memiliki nilai "FFB Quality", kembalikan ke opsi default
				$("#detail_work_quality").html(`
                <option value="QLHV" selected>Harvesting</option>
                <option value="PMMN">Manuring</option>
                <option value="PSPT">Spraying</option>
            `);
			}
		});

		$("#detail_work_quality").change(function() {

			var title = $('#detail_work_quality').val()
			// console.log(title);
			if (title === "QLHV") {
				$('.work-title').html('WORK QUALITY HARVESTING')
			} else if (title === 'PMMN') {
				$('.work-title').html('WORK QUALITY MANURING')
			} else if (title === 'PSPT') {
				$('.work-title').html('WORK QUALITY SPRAYING')
			} else if (title === 'RPNS') {
				$('.work-title').html('FFB QUALITY RIPENESS')
			} else if (title === 'UNRP') {
				$('.work-title').html('FFB QUALITY UNRIPE')
			} else if (title === 'OVER') {
				$('.work-title').html('FFB QUALITY OVERRIPE')
			} else if (title === 'KONT') {
				$('.work-title').html('FFB QUALITY KONTAMINASI')
			} else if (title === 'VCUT') {
				$('.work-title').html('FFB QUALITY V-CUT')
			} else if (title === 'LOSE') {
				$('.work-title').html('FFB QUALITY BRONDOLAN')
			} else if (title === 'EMPT') {
				$('.work-title').html('FFB QUALITY EMPTY BUNCH')
			}
		});

	});
</script> -->

<script type="text/javascript">
	$(document).ready(function() {
		//---------------------------------------------------
		changeURL('management');

		// $("#submit_load").fadeIn();
		// var currentChartRequests = [];
		grafik_tbs_internal1();
		grafik_tbs_internal2();
		grafik_tbs_internal3();
		grafik_tbs_eksternal1();
		grafik_tbs_eksternal2();
		grafik_tbs_eksternal3();
		grafik_mill1();
		grafik_mill2();
		grafik_mill3();
		// grafik_rain1();
		// grafik_rain2();
		// grafik_rain3();

		// grafik_estate_work_quality1();
		// grafik_estate_work_quality2();
		// grafik_estate_work_quality3();
		// grafik_estate_ffb_quality1();
		// grafik_estate_ffb_quality2();
		// grafik_estate_ffb_quality3();

		//---------------------------------------------------		

		$('#submit').click(function() {
			changeURL('management');
			abortAllRequests();
			// $("#submit_load").fadeIn();
			let pu = $("#pu").val();
			let pi = $("#pi").val();
			let pl = $("#pl").val();
			$('#region').val(pu)
			$('#tgl_hi').val(pi)
			$('#tgl_hl').val(pl)
			let currentYear = new Date().getFullYear();
			let month = new Date(pi).getMonth() + 1;
			let w0 = pi.substring(0, 2);
			let w1 = pi.substring(0, 2);
			let xb0 = pi.substring(3, 5);
			let thn1 = pi.substring(6, 10);
			let thn2 = thn1 - 1;
			let bln1 = (xb0[0] === '0') ? xb0[1] : xb0;

			let bln = new Date(pi);
			bln.setMonth(bln.getMonth() - 1);
			let bln2 = (bln.getMonth() === 9) ? '9' : bln.getMonth() + 1;

			let bulan = {
				'1': 'JAN',
				'2': 'FEB',
				'3': 'MAR',
				'4': 'APR',
				'5': 'MEI',
				'6': 'JUN',
				'7': 'JUL',
				'8': 'AGST',
				'9': 'SEP',
				'10': 'OKT',
				'11': 'NOV',
				'12': 'DES'
			};

			let x, tahunx;
			if (bln1 == 1 && thn1 == currentYear) {
				x = 12;
				tahunx = thn1 - 1;
			} else if (bln1 != 1 && thn1 == currentYear) {
				x = bln1 - 1;
				tahunx = thn1;
			} else if (bln1 == 1 && thn1 != currentYear) {
				x = 12;
				tahunx = thn1 - 1;
			} else if (bln1 != 1 && thn1 != currentYear) {
				x = bln1;
				tahunx = thn1;
			}

			let bulanTeks2 = bulan[x];
			let bulanTeks = bulan[bln1];
			let formatBaru = `${w0} ${bulanTeks} ${thn1}`;
			let formatBaru2 = `${bulanTeks2} ${tahunx}`;

			$('.title').html(`${pu} - ${formatBaru}`);
			$('.title2').html(`${pu} - ${formatBaru2}`);

			grafik_tbs_internal1();
			grafik_tbs_internal2();
			grafik_tbs_internal3();
			grafik_tbs_eksternal1();
			grafik_tbs_eksternal2();
			grafik_tbs_eksternal3();
			grafik_mill1();
			grafik_mill2();
			grafik_mill3();
			// grafik_rain1();
			// grafik_rain2();
			// grafik_rain3();
			// grafik_estate_work_quality1();
			// grafik_estate_work_quality2();
			// grafik_estate_work_quality3();
			// grafik_estate_ffb_quality1();
			// grafik_estate_ffb_quality2();
			// grafik_estate_ffb_quality3();
		});

		// =================================================
		function grafik_tbs_internal1() {
			$("#load_internal_hi").fadeIn();
			$('.data-grafik_tbs_internal1').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();
			// console.log(pu, pi);
			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v2/grafik_tbs_internal1.php',
				data: 'pu=' + pu + '&pi=' + pi,
				success: function(data) {
					$("#load_internal_hi").fadeOut();
					$('.data-grafik_tbs_internal1').html(data);
				}
			});
			currentChartRequests.push(request);
		};
		//---------------------------------------------------	
		function grafik_tbs_internal2() {
			$("#load_internal_sdhi").fadeIn();
			$('.data-grafik_tbs_internal2').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();
			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v2/grafik_tbs_internal2.php',
				data: 'pu=' + pu + '&pi=' + pi,
				success: function(data) {
					$("#load_internal_sdhi").fadeOut();
					$('.data-grafik_tbs_internal2').html(data);
				}
			});
			currentChartRequests.push(request);
		};
		//---------------------------------------------------	
		function grafik_tbs_internal3() {
			$("#load_internal_sdbi").fadeIn();
			$('.data-grafik_tbs_internal3').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();
			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v2/grafik_tbs_internal3.php',
				data: 'pu=' + pu + '&pi=' + pi,
				success: function(data) {
					$("#load_internal_sdbi").fadeOut();
					$('.data-grafik_tbs_internal3').html(data);
				}
			});
			currentChartRequests.push(request);
		};
		//---------------------------------------------------		
		function grafik_tbs_eksternal1() {
			$("#load_eksternal_hi").fadeIn();
			$('.data-grafik_tbs_eksternal1').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();
			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v2/grafik_tbs_eksternal1.php',
				data: 'pu=' + pu + '&pi=' + pi,
				success: function(data) {
					$("#load_eksternal_hi").fadeOut();
					$('.data-grafik_tbs_eksternal1').html(data);
				}
			});
			currentChartRequests.push(request);
		};
		//---------------------------------------------------		
		function grafik_tbs_eksternal2() {
			$("#load_eksternal_sdhi").fadeIn();
			$('.data-grafik_tbs_eksternal2').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();
			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v2/grafik_tbs_eksternal2.php',
				data: 'pu=' + pu + '&pi=' + pi,
				success: function(data) {
					$("#load_eksternal_sdhi").fadeOut();
					$('.data-grafik_tbs_eksternal2').html(data);
				}
			});
			currentChartRequests.push(request);
		};
		//---------------------------------------------------		
		function grafik_tbs_eksternal3() {
			$("#load_eksternal_sdbi").fadeIn();
			$('.data-grafik_tbs_eksternal3').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();
			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v2/grafik_tbs_eksternal3.php',
				data: 'pu=' + pu + '&pi=' + pi,
				success: function(data) {
					$("#load_eksternal_sdbi").fadeOut();
					$('.data-grafik_tbs_eksternal3').html(data);
				}
			});
			currentChartRequests.push(request);
		};
		//---------------------------------------------------		
		function grafik_mill1() {
			$("#load_mill_hi").fadeIn();
			$('.data-grafik_mill1').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();
			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v2/grafik_mill1.php',
				data: 'pu=' + pu + '&pi=' + pi,
				success: function(data) {
					$("#load_mill_hi").fadeOut();
					$('.data-grafik_mill1').html(data);
				}
			});
			currentChartRequests.push(request);
		};
		//---------------------------------------------------		
		function grafik_mill2() {
			$("#load_mill_sdhi").fadeIn();
			$('.data-grafik_mill2').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();
			var lap_mill = $("#lap_mill_sdhi .active").text().toLowerCase();
			// console.log('lap_mill sdhi', lap_mill);
			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v2/grafik_mill2.php',
				data: 'pu=' + pu + '&pi=' + pi + '&lap_mill=' + lap_mill,
				success: function(data) {
					$("#load_mill_sdhi").fadeOut();
					$('.data-grafik_mill2').html(data);
				}
			});
			currentChartRequests.push(request);
		};
		//---------------------------------------------------		
		function grafik_mill3() {
			$("#load_mill_sdbi").fadeIn();
			$('.data-grafik_mill3').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();
			var lap_mill = $("#lap_mill_sdbi .active").text().toLowerCase();
			// console.log('lap_mill sdbi', lap_mill);
			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v2/grafik_mill3.php',
				data: 'pu=' + pu + '&pi=' + pi + '&lap_mill=' + lap_mill,
				success: function(data) {
					$("#load_mill_sdbi").fadeOut();
					$('.data-grafik_mill3').html(data);
				}
			});
			currentChartRequests.push(request);
		};
		//---------------------------------------------------		
		function grafik_estate_work_quality1() {
			$('.data-grafik_estate_work_quality1').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();
			var lap_work_quality1 = $("#lap_work_quality1").val();

			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v2/grafik_estate_work_quality1.php',
				data: 'pu=' + pu + '&pi=' + pi + '&lap_work_quality1=' + lap_work_quality1,
				success: function(data) {
					$('.data-grafik_estate_work_quality1').html(data);
				}
			});
			currentChartRequests.push(request);
		};

		function grafik_estate_work_quality2() {
			$('.data-grafik_estate_work_quality2').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();
			var lap_work_quality2 = $("#lap_work_quality2").val();

			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v2/grafik_estate_work_quality2.php',
				data: 'pu=' + pu + '&pi=' + pi + '&lap_work_quality2=' + lap_work_quality2,
				success: function(data) {
					$('.data-grafik_estate_work_quality2').html(data);
				}
			});
			currentChartRequests.push(request);
		};

		function grafik_estate_work_quality3() {
			$('.data-grafik_estate_work_quality3').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();
			var lap_work_quality3 = $("#lap_work_quality3").val();

			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v2/grafik_estate_work_quality3.php',
				data: 'pu=' + pu + '&pi=' + pi + '&lap_work_quality3=' + lap_work_quality3,
				success: function(data) {
					$('.data-grafik_estate_work_quality3').html(data);
				}
			});
			currentChartRequests.push(request);
		};

		function grafik_estate_ffb_quality1() {
			$('.data-grafik_estate_ffb_quality1').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();
			var lap_ffb_quality1 = $("#lap_ffb_quality1").val();

			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v2/grafik_estate_ffb_quality1.php',
				data: 'pu=' + pu + '&pi=' + pi + '&lap_ffb_quality1=' + lap_ffb_quality1,
				success: function(data) {
					$('.data-grafik_estate_ffb_quality1').html(data);
				}
			});
			currentChartRequests.push(request);
		};

		function grafik_estate_ffb_quality2() {
			$('.data-grafik_estate_ffb_quality2').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();
			var lap_ffb_quality2 = $("#lap_ffb_quality2").val();

			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v2/grafik_estate_ffb_quality2.php',
				data: 'pu=' + pu + '&pi=' + pi + '&lap_ffb_quality2=' + lap_ffb_quality2,
				success: function(data) {
					$('.data-grafik_estate_ffb_quality2').html(data);
				}
			});
			currentChartRequests.push(request);
		};

		function grafik_estate_ffb_quality3() {
			$('.data-grafik_estate_ffb_quality3').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();
			var lap_ffb_quality3 = $("#lap_ffb_quality3").val();

			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v2/grafik_estate_ffb_quality3.php',
				data: 'pu=' + pu + '&pi=' + pi + '&lap_ffb_quality3=' + lap_ffb_quality3,
				success: function(data) {
					$('.data-grafik_estate_ffb_quality3').html(data);
				}
			});
			currentChartRequests.push(request);
		};
		//---------------------------------------------------		

		//---------------------------------------------------		
		function grafik_rain1() {
			$("#load_rain_hi").fadeIn();
			$('.data-grafik_rain1').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();

			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v2/grafik_rain1.php',
				data: 'pu=' + pu + '&pi=' + pi,
				success: function(data) {
					$("#load_rain_hi").fadeOut();
					$('.data-grafik_rain1').html(data);
				}
			});
			currentChartRequests.push(request);
		};
		//---------------------------------------------------		
		function grafik_rain2() {
			$("#load_rain_sdhi").fadeIn();
			$('.data-grafik_rain2').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();

			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v2/grafik_rain2.php',
				data: 'pu=' + pu + '&pi=' + pi,
				success: function(data) {
					$("#load_rain_sdhi").fadeOut();
					$('.data-grafik_rain2').html(data);
				}
			});
			currentChartRequests.push(request);
		};
		//---------------------------------------------------		
		function grafik_rain3() {
			$("#load_rain_sdbi").fadeIn();
			$('.data-grafik_rain3').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();

			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v2/grafik_rain3.php',
				data: 'pu=' + pu + '&pi=' + pi,
				success: function(data) {
					$("#load_rain_sdbi").fadeOut();
					$('.data-grafik_rain3').html(data);
				}
			});
			currentChartRequests.push(request);
		};
		//---------------------------------------------------	
		$(".lap_mill_sdhi").click(function() {
			$("#lap_mill_sdhi .active").removeClass('active');
			$("#lap_mill_sdbi .active").removeClass('active');
			$(this).addClass('active')
			grafik_mill2();

			var val = $(this).text().toLowerCase();
			// console.log('click sdhi', val);
			$('#lap_mill_sdbi #' + val).addClass('active')
			grafik_mill3();

		});

		$(".lap_mill_sdbi").click(function() {
			$("#lap_mill_sdbi .active").removeClass('active');
			$("#lap_mill_sdhi .active").removeClass('active');
			$(this).addClass('active')
			grafik_mill3();
			var val = $(this).text().toLowerCase();
			// console.log('click sdbi', val);
			$('#lap_mill_sdhi #' + val).addClass('active')
			grafik_mill2();
		});


		$("#lap_work_quality1").change(function() {
			// abortAllChartRequests()
			grafik_estate_work_quality1();
		});
		$("#lap_work_quality2").change(function() {
			// abortAllChartRequests()
			grafik_estate_work_quality2();
		});
		$("#lap_work_quality3").change(function() {
			// abortAllChartRequests()
			grafik_estate_work_quality3();
		});
		$("#lap_ffb_quality1").change(function() {
			// abortAllChartRequests()
			grafik_estate_ffb_quality1();
		});
		$("#lap_ffb_quality2").change(function() {
			// abortAllChartRequests()
			grafik_estate_ffb_quality2();
		});
		$("#lap_ffb_quality3").change(function() {
			// abortAllChartRequests()
			grafik_estate_ffb_quality3();
		});


		//--------------------------------------------------------	
		function getParameterValue(parameterName) {
			var url = window.location.href;
			var index = url.indexOf("?");
			var paramString = index !== -1 ? url.substring(index + 1) : '';
			var params = paramString.split("&");
			for (var i = 0; i < params.length; i++) {
				var pair = params[i].split("=");
				if (pair[0] === parameterName) {
					return pair[1];
				}
			}
			return null;
		}

	

		function changeURL(id) {
			var pu_val = getParameterValue("pu");
			var pi_val = getParameterValue("pi");
			var pl_val = getParameterValue("pl");
			var tabIdValue = id;
			var pu = $("#pu").val();
			var pi = $("#pi").val();
			var dateComponents = pi.split("-");
			var day = parseInt(dateComponents[0], 10);
			var month = parseInt(dateComponents[1], 10) - 1;
			var year = parseInt(dateComponents[2], 10);
			var parsedDate = new Date(year, month, day);
			parsedDate.setDate(parsedDate.getDate() - 1);
			var pl = ("0" + parsedDate.getDate()).slice(-2) + "-" + ("0" + (parsedDate.getMonth() + 1)).slice(-2) + "-" + parsedDate.getFullYear();

			var params = new URLSearchParams();
			params.set('pu', pu);
			params.set('pi', pi);
			params.set('pl', pl);
			params.set('tab_id', tabIdValue);

			// Buat URL baru dengan path awal + parameter baru
			var newURL = window.location.origin + window.location.pathname + '?' + params.toString();

			// Update di address bar tanpa reload
			history.pushState(null, null, newURL);

			$('a.navUrl').each(function() {
				var href = $(this).attr('href');
				var newHref = href.includes("?") ?
					href
					.replace(/pu=[^&]*/, 'pu=' + pu)
					.replace(/pi=[^&]*/, 'pi=' + pi)
					.replace(/pl=[^&]*/, 'pl=' + pl) :
					href + "?pu=" + pu + "&pi=" + pi + "&pl=" + pl;
				$(this).attr('href', newHref); // Update the href
			});
		}
	});


	//---------------------------------------------------
</script>
<script>
	$("#lap_work_quality1").change(function() {
		var title = $('#lap_work_quality1').val()
		if (title === "QLHV") {
			$('.work-title1').html('WORK QUALITY HARVESTING')
		} else if (title === 'PMMN') {
			$('.work-title1').html('WORK QUALITY MANURING')
		} else if (title === 'PSPT') {
			$('.work-title1').html('WORK QUALITY SPRAYING')
		}
	});
	$("#lap_work_quality2").change(function() {
		var title = $('#lap_work_quality2').val()
		if (title === "QLHV") {
			$('.work-title2').html('WORK QUALITY HARVESTING')
		} else if (title === 'PMMN') {
			$('.work-title2').html('WORK QUALITY MANURING')
		} else if (title === 'PSPT') {
			$('.work-title2').html('WORK QUALITY SPRAYING')
		}
	});
	$("#lap_work_quality3").change(function() {
		var title = $('#lap_work_quality3').val()
		if (title === "QLHV") {
			$('.work-title3').html('WORK QUALITY HARVESTING')
		} else if (title === 'PMMN') {
			$('.work-title3').html('WORK QUALITY MANURING')
		} else if (title === 'PSPT') {
			$('.work-title3').html('WORK QUALITY SPRAYING')
		}
	});
	$("#lap_ffb_quality1").change(function() {
		var title = $('#lap_ffb_quality1').val()
		if (title === 'RPNS') {
			$('.ffb-title1').html('FFB QUALITY RIPENESS')
		} else if (title === 'UNRP') {
			$('.ffb-title1').html('FFB QUALITY UNRIPE')
		} else if (title === 'UNDR') {
			$('.ffb-title1').html('FFB QUALITY UNDERRIPE')
		} else if (title === 'OVER') {
			$('.ffb-title1').html('FFB QUALITY OVERRIPE')
		} else if (title === 'KONT') {
			$('.ffb-title1').html('FFB QUALITY KONTAMINASI')
		} else if (title === 'VCUT') {
			$('.ffb-title1').html('FFB QUALITY V-CUT')
		} else if (title === 'LOSE') {
			$('.ffb-title1').html('FFB QUALITY BRONDOLAN')
		} else if (title === 'EMPT') {
			$('.ffb-title1').html('FFB QUALITY EMPTY BUNCH')
		}
	});
	$("#lap_ffb_quality2").change(function() {
		var title = $('#lap_ffb_quality2').val()
		if (title === 'RPNS') {
			$('.ffb-title2').html('FFB QUALITY RIPENESS')
		} else if (title === 'UNRP') {
			$('.ffb-title2').html('FFB QUALITY UNRIPE')
		} else if (title === 'UNDR') {
			$('.ffb-title2').html('FFB QUALITY UNDERRIPE')
		} else if (title === 'OVER') {
			$('.ffb-title2').html('FFB QUALITY OVERRIPE')
		} else if (title === 'KONT') {
			$('.ffb-title2').html('FFB QUALITY KONTAMINASI')
		} else if (title === 'VCUT') {
			$('.ffb-title2').html('FFB QUALITY V-CUT')
		} else if (title === 'LOSE') {
			$('.ffb-title2').html('FFB QUALITY BRONDOLAN')
		} else if (title === 'EMPT') {
			$('.ffb-title2').html('FFB QUALITY EMPTY BUNCH')
		}
	});
	$("#lap_ffb_quality3").change(function() {
		var title = $('#lap_ffb_quality3').val()
		if (title === 'RPNS') {
			$('.ffb-title3').html('FFB QUALITY RIPENESS')
		} else if (title === 'UNRP') {
			$('.ffb-title3').html('FFB QUALITY UNRIPE')
		} else if (title === 'UNDR') {
			$('.ffb-title3').html('FFB QUALITY UNDERRIPE')
		} else if (title === 'OVER') {
			$('.ffb-title3').html('FFB QUALITY OVERRIPE')
		} else if (title === 'KONT') {
			$('.ffb-title3').html('FFB QUALITY KONTAMINASI')
		} else if (title === 'VCUT') {
			$('.ffb-title3').html('FFB QUALITY V-CUT')
		} else if (title === 'LOSE') {
			$('.ffb-title3').html('FFB QUALITY BRONDOLAN')
		} else if (title === 'EMPT') {
			$('.ffb-title3').html('FFB QUALITY EMPTY BUNCH')
		}
	});
</script>
<script type="text/javascript">
	$(document).ready(function() {
		var tanggalSekarang = new Date();
		var tahunSekarang = tanggalSekarang.getFullYear();
		$("#pi").datepicker({
			dateFormat: "dd-mm-yy",
			changeMonth: true,
			changeYear: true,
			beforeShowDay: function(date) {
				if (date.getFullYear() <= tahunSekarang) {
					return [true, ''];
				} else {
					return [false, '', 'Unavailable'];
				}
			},
			onClose: function() {
				var date2 = $('#pi').datepicker('getDate');
				date2.setDate(date2.getDate() - 1)
				$("#pl").datepicker("setDate", date2);
			}
		});
		$("#pl").datepicker({
			dateFormat: "dd-mm-yy",
			changeMonth: true,
			changeYear: true,
			beforeShowDay: function(date) {
				if (date.getFullYear() <= tahunSekarang) {
					return [true, ''];
				} else {
					return [false, '', 'Unavailable'];
				}
			},
		});
	});
</script>
<script>
	$(function() {
		$('.select2').select2()
		$('.select2bs4').select2({
			theme: 'bootstrap4'
		})
	});
</script>