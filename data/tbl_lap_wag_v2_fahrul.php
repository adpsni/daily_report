<?php include 'index.php';
include 'fungsi.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
$time_sekarang = time();
if ($user_name == 'Administrator' or $user_name == 'Admin') {
	$balik = 'BGA';
} elseif (substr($user_name, 0, 3) == 'REG' or substr($user_name, 0, 3) == 'Are' or substr($user_name, 0, 3) == 'KAL' or substr($user_name, 0, 3) == 'RIA') {
	$balik = $user_name;
} else {
	$balik = '';
}
if (isset($_GET['pu']) == '') {
	$pu = $balik;
} else {
	$pu = $_GET['pu'];
}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");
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
if ($pl == '') {
	$pl = date("d-m-Y", strtotime("-2 days", $time_sekarang));
} else {
	$pl = date("d-m-Y", strtotime($pl));
}

// if (isset($_GET['input_catatan']) == '') {
// 	$catatan = '';
// } else {
// 	$catatan = $_GET['input_catatan'];
// }
$tgl_hi = explode(', ', tgl_indo($pi))[1];
$nama_bulan = explode(' ', tgl_indo($pi))[2];

$w0 = substr($pi, 0, 2);
$w1 = substr($pl, 0, 2);
$xb0 = substr($pi, 3, 2);
$xb1 = substr($pl, 3, 2);
$thn1 = substr($pi, 6, 4);
$thn2 = $thn1 - 1; //$thn2 = substr($pl,0,4);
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
$tgl_terpilih = date('Y-m-d', strtotime($pi));
$tgl_awal = date('Y-m-01', strtotime($pi));
$pta = str_replace("tgl", "", $ptg1);
$bln2 = $bln1 - 1;
$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);
?>
<!-- <script src="../select2/jquery.min.js"></script> -->
<link rel="stylesheet" href="../select2/select2.min.css">
<script src="../select2/select2.min.js"></script>
<main id="main" class="main">
	<div id="zoom_content">


		<div class="pagetitle">
			<h1>LAPORAN HARIAN WAG</h1>
			<nav>
				<ol class="breadcrumb">
				</ol>
			</nav>
		</div><!-- End Page Title -->

		<div class="row">
			<div class="col-lg-12">
				<!-- Browser Default Validation -->
				<form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">

					<div class="col-md-2">
						<div class="input-group">
							<span class="input-group-text" id="inputGroupPrepend2">Unit </span>
							<select name="pu" id="pu" class="form-select" style="width:75%">
								<option value="<?php echo $pu ?>"><?php echo uk($pu) ?></option>
								<option value="BGA">BGA</option>
								<?php
								echo '<optgroup label="LOKASI" >';
								$q2 = mysqli_query($conn, "select * from db_region where rank='LOK' and nama_region<>'BGA' ");
								while ($r = mysqli_fetch_array($q2)) {
									if ($pu == $r['nama_region']) {
										$f = 'disabled';
									} else {
										$f = '';
									}
									echo "<option value=" . $r['nama_region'] . " data-subtext=" . $r['nama_region'] . " $f>" . uk($r['nama_region']) . "</option>";
								}
								echo '</optgroup>';
								echo '<optgroup label="REGION" >';
								$q2 = mysqli_query($conn, "select * from db_region where rank='REG' ");
								while ($r = mysqli_fetch_array($q2)) {
									if ($pu == $r['nama_region']) {
										$f = 'disabled';
									} else {
										$f = '';
									}
									echo "<option value=" . $r['nama_region'] . " data-subtext=" . $r['nama_region'] . " $f>" . uk($r['nama_region']) . "</option>";
								}
								echo '</optgroup>';
								echo '<optgroup label="AREA" >';
								$q2 = mysqli_query($conn, "select * from db_region where rank='AREA' ");
								while ($r = mysqli_fetch_array($q2)) {
									if ($pu == $r['nama_region']) {
										$f = 'disabled';
									} else {
										$f = '';
									}
									echo "<option value=" . $r['nama_region'] . " data-subtext=" . $r['nama_region'] . " $f>" . uk($r['nama_region']) . "</option>";
								}
								echo '</optgroup>';
								echo '<optgroup label="ESTATE" >';
								$q2 = mysqli_query($conn, "select * from db_region where rank='ESTATE' ");
								while ($r = mysqli_fetch_array($q2)) {
									if ($pu == $r['nama_region']) {
										$f = 'disabled';
									} else {
										$f = '';
									}
									echo "<option value=" . $r['nama_region'] . " data-subtext=" . $r['nama_region'] . " $f>" . uk($r['nama_region']) . "</option>";
								}
								echo '</optgroup>';
								?>
							</select>
						</div>
					</div>

					<div class="col-md-2">
						<div class="input-group">
							<span class="input-group-text" id="inputGroupPrepend2">Tgl Hi</span>
							<input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
						</div>
					</div>

					<!-- <div class="col-md-5">
						<div class="input-group">
                            <textarea id="input_catatan" name="input_catatan" placeholder="Isikan Catatan disini" style="width:100%; height:80px" value="<?php //echo $catatan ?>" ></textarea>
                        </div>
					</div> -->

					<div class="col-1">
						<!--<a href="https://api.whatsapp.com/send/?phone=6285735501035&text=Nama%3A%0ANo.+HP%3A%0AAlamat%3A%0APesanan%3A%0AJumlah%3A&type=phone_number&app_absent=0">Chat via WhatsApp1</a>
                 <a href="https://wa.me/6281253932190?text=Assalamu%27alaikum%2C%20perkenalkan%20nama%20saya.....">Chat via WhatsApp2</a>
                 <img name="kirim" id="kirim" src="../img/wa.png" style="cursor:pointer" width="45px" height="45px" /> -->
						<button type="submit" id="sub" name="sub" class="btn btn-primary">Kalkulasi</button>
					</div>

				</form>
			</div>
		</div>
		<br>

		<!-- 		<style type="text/css" title="currentStyle">
			@import "../media/media_datatable/css/demo_page.css";
			@import "../media/media_datatable/css/demo_table.css";
			@import "../media/media_datatable/examples_support/syntax/css/shCore.css";
			@import "../media/media_datatable/css/demo_table_jui.css";
			@import "../media/media_datatable/examples_support/themes/smoothness/jquery-ui-1.8.4.custom.css";
			@import "../media/media_datatable/media_ColVis/css/ColVisAlt.css";			
		</style>                                      
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.js"></script>
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/media_FixedColumns/js/FixedColumns.js"></script>  
<script type="text/javascript" language="javascript" src="../media/media_datatable/examples_support/syntax/js/shCore.js"></script> 
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/media_FixedColumns/js/FixedHeader.js"></script> 
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/media_ColVis/js/ColVis.js"></script>  -->

		<style>
			.table-responsive>.fixed-column {
				position: absolute;
				display: inline-block;
				width: auto;
				border-right: 1px solid #ddd;
				background: #FFF;
			}

			@media(min-width:768px) {
				.table-responsive>.fixed-column {
					display: none;
				}
			}
		</style>


		<section class="section">
			<div class="row">
				<div class="col-lg-6">
					<div class="card">
						<div class="card-body">
							<h5 class="card-header">Data Pencapaian Produksi</h5>
							<br>
							<a href="#" onclick="Copy1('sample');return false;" class="btn btn-primary">Copy Text</a>
							<br>
							<?php
							if (isset($_GET['sub'])) {
								$tb = ""; //"\n"; chr(32);
								$en = "\n";
								$no = 0;
								$data = array();
								if ($pu == 'BGA') {
									$name_filter = 'BGA';
									$grp_flt = 'id_lokasi';
									$rg = mysqli_query($conn, "SELECT * FROM db_region where rank='LOK' or rank='AREA' order by wag ");
								} elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
									$name_filter = 'id_lokasi';
									$grp_flt = 'id_lokasi';
									$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA') order by wag ");
								} elseif (substr($pu, 0, 3) == 'REG') {
									$name_filter = 'id_region';
									$grp_flt = 'id_region';
									$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or 
										(rank='ESTATE' and reg='$pu') or (rank='DIVISI' and kkr='AKTIF' and rg='$pu') order by wag ");
								} elseif (substr($pu, 0, 4) == 'Area') {
									$name_filter = 'id_area';
									$grp_flt = 'id_area';
									$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (ar='$pu' and em='ESTATE') or (ar='$pu' and em='DIVISI' and kkr='AKTIF') order by wag ");
								} elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
									$name_filter = 'left(estate,4)';
									$grp_flt = 'left(estate,4)';
									$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");
								}
								while ($tp = mysqli_fetch_array($rg)) {
									$region = $tp['nama_region'];
									$no++;
									$esum = esum($region);
									//-----------------------------------------------------------------
									$ak1 = mysqli_query($conn, "SELECT 
										SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and $esum and ket='Aktual' and id_detail='PRDT' THEN $ptg1 ELSE 0 END) AS akthi,
										SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and $esum and ket='Aktual' and id_detail='PRDT' THEN $tsdhi ELSE 0 END) AS aktsd FROM db_produksi_aktual_harian ");
									$ak2 = mysqli_query($conn, "SELECT 
										SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and $esum and ket='Budget' and id_detail='PRDT' THEN $tsdhi ELSE 0 END) AS bgtsd						
										FROM db_produksi_budget_harian ");
									$ak3 = mysqli_query($conn, "SELECT 
										SUM(CASE WHEN tahun='$thn1' and $esum and ket='Aktual' and id_detail='PRDT' THEN $sbl ELSE 0 END) AS aktsl						
										FROM db_produksi_aktual_bulanan ");
									$ak4 = mysqli_query($conn, "SELECT 
										SUM(CASE WHEN tahun='$thn1' and $esum and ket='Budget' and id_detail='PRDT' THEN $sbl ELSE 0 END) AS bgtsl						
										FROM db_produksi_budget_bulanan ");
									$ak5 = mysqli_query($conn, "SELECT 
										SUM(CASE WHEN tahun='$thn1' and $esum and ket='Budget' and id_detail='PRDT' THEN b1+b2+b3+b4+b5+b6+b7+b8+b9+b10+b11+b12 ELSE 0 END) AS bgtsthn						
										FROM db_produksi_budget_bulanan ");
									$hkesi = mysqli_num_rows(mysqli_query($conn, "SELECT * from db_tgl WHERE strtotime BETWEEN '$tgl_awal' AND '$tgl_terpilih' AND ket='' "));
									$hkesd = mysqli_num_rows(mysqli_query($conn, "SELECT * from db_tgl WHERE strtotime BETWEEN '2024-01-01' AND '$tgl_terpilih' AND ket='' "));
									$hkest = mysqli_num_rows(mysqli_query($conn, "SELECT * from db_tgl WHERE strtotime BETWEEN '2024-01-01' AND '2024-12-31' AND ket='' "));
									// $rata2_harian = mysqli_query($conn, "SELECT 
									// periode,
									// sum(tgl1) as tgl1, sum(tgl2) as tgl2, sum(tgl3) as tgl3, sum(tgl4) as tgl4, sum(tgl5) as tgl5, 
									// sum(tgl6) as tgl6, sum(tgl7) as tgl7, sum(tgl8) as tgl8, sum(tgl9) as tgl9, sum(tgl10) as tgl10,
									// sum(tgl11) as tgl11, sum(tgl12) as tgl12, sum(tgl13) as tgl13, sum(tgl14) as tgl14, sum(tgl15) as tgl15, 
									// sum(tgl16) as tgl16, sum(tgl17) as tgl17, sum(tgl18) as tgl18, sum(tgl19) as tgl19, sum(tgl20) as tgl20,
									// sum(tgl21) as tgl21, sum(tgl22) as tgl22, sum(tgl23) as tgl23, sum(tgl24) as tgl24, sum(tgl25) as tgl25, 
									// sum(tgl26) as tgl26, sum(tgl27) as tgl27, sum(tgl28) as tgl28, sum(tgl29) as tgl29, sum(tgl30) as tgl30, sum(tgl31) as tgl31
									// FROM db_produksi_aktual_harian
									// WHERE tahun='$thn1' AND periode BETWEEN 1 AND $bln1 AND id_detail='PRDT' group by periode ");

									// while ($as1 = mysqli_fetch_array($ak1)) {
									foreach($ak1 as $key2 => $r){
										$akthi = $r['akthi'];
										$aktsd = $r['aktsd'];
									}
									// while ($as2 = mysqli_fetch_array($ak2)) {
									foreach($ak2 as $key2 => $r){
										$bgtsd = $r['bgtsd'];
									}
									// while ($as3 = mysqli_fetch_array($ak3)) {
									foreach($ak3 as $key2 => $r){
										$aktsl = $r['aktsl'];
									}
									// while ($as4 = mysqli_fetch_array($ak4)) {
									foreach($ak4 as $key2 => $r){
										$bgtsl = $r['bgtsl'];
									}
									foreach($ak5 as $key2 => $r){
										$bgtsthn = $r['bgtsthn'];
									}

									if (($aktsd + $aktsl) == 0) {
										$aktsb = 0;
									} else {
										$aktsb = ($aktsd + $aktsl);
									}
									if (($bgtsd + $bgtsl) == 0) {
										$bgtsb = 0;
									} else {
										$bgtsb = ($bgtsd + $bgtsl);
									}
									if ($aktsb == 0 or $bgtsb == 0) {
										$penc = 0;
									} else {
										$penc = ($aktsb / $bgtsb) * 100;
									}

									if ($akthi > 1000) {
										$rhi = 0;
									} else {
										$rhi = 0;
									} // 3-2
									if ($aktsd > 1000) {
										$rsd = 6;
									} else {
										$rsd = 0;
									} // 6-5
									if ($aktsb < 1000000) {
										$rsb = 0;
									} else {
										$rsb = 0;
									} // 5-6

									array_push($data, array(
										'dvs' => $region, 'phi' => round($akthi, 0), 'psd' => round($aktsd, 0), 'psb' => round($aktsb, 0), 'pen' => round($penc, 0),
										'ldvs' => strlen($region), 'lphi' => strlen(round($akthi, 0)) + $rhi, 'lpsd' => strlen(round($aktsd, 0)) + $rsd,
										'lpsb' => strlen(round($aktsb, 0)) + $rsb, 'lpen' => strlen(round($penc, 0)) + 1
									));
								}

								$ldvs = $lphi = $lpsd = $lpsb = $lpen = 0;
								foreach ($data as $key => $val) {
									if ($val['ldvs'] > $ldvs) {
										$ldvs = $val['ldvs'];
									}
									if ($val['lphi'] > $lphi) {
										$lphi = $val['lphi'];
									}
									if ($val['lpsd'] > $lpsd) {
										$lpsd = $val['lpsd'];
									}
									if ($val['lpsb'] > $lpsb) {
										$lpsb = $val['lpsb'];
									}
									if ($val['lpen'] > $lpen) {
										$lpen = $val['lpen'];
									}
								}

								echo '<div id="sample" style="width:100%">';
								echo 'Selamat Pagi' . $en;
								echo 'Berikut kami sampaikan laporan produksi *' . tgl_indo($pi) . '*';
								echo $en . $en;
								echo
								'Area ' . str_repeat($tb, 0) . '/Hi /' . str_repeat($tb, 0) . 'sdHi /' . str_repeat($tb, 0) . 'sdBi /' . str_repeat($tb, 0) . ' %Bgt' . $en;
								foreach ($data as $key => $val) {
									$rg = $val['dvs'];
									if ($pu == 'BGA' and $rg == 'BGA') {
										$bbl = '*';
									} elseif ($pu == 'KALTENG' and $rg == 'KALTENG') {
										$bbl = '*';
									} elseif ($pu == 'KALBAR' and $rg == 'KALBAR') {
										$bbl = '*';
									} elseif ($pu == 'RIAU' and $rg == 'RIAU') {
										$bbl = '*';
										$un = 'Riau';
									} elseif ((substr($pu, 0, 3) == 'REG' and substr($rg, 0, 3) == 'REG') or (substr($pu, 0, 3) == 'REG' and substr($rg, 3, 1) == 'E' and substr($rg, 4, 1) == 0)) {
										$bbl = '*';
									} elseif (substr($rg, 0, 3) == 'REG' and substr($pu, 0, 3) == 'BGA') {
										$bbl = '*';
									} elseif (substr($rg, 0, 2) == 'Ar' and substr($pu, 0, 2) == 'Ar') {
										$bbl = '*';
									} elseif (strlen($rg) == 4 and substr($pu, 0, 4) == 'Area') {
										$bbl = '*';
									} else {
										$bbl = '';
									}

									if ($pu == 'BGA' and $rg == 'Area_10') {
										$ent = $en;
									} elseif ($pu == 'KALTENG' and $rg == 'Area_5C') {
										$ent = $en;
									} elseif ($pu == 'KALBAR' and $rg == 'Area_10') {
										$ent = $en;
									} elseif ((substr($pu, 0, 3) == 'REG' and substr($rg, 0, 3) == 'REG') or (substr($pu, 0, 3) == 'REG' and substr($rg, 3, 1) == 'E' and substr($rg, 4, 1) == 0)) {
										$ent = $en;
									} elseif ((substr($pu, 0, 2) == 'Ar' and substr($rg, 0, 2) == 'Ar') or (substr($pu, 0, 2) == 'Ar' and substr($rg, 3, 1) == 'E' and substr($rg, 4, 1) == 0)) {
										$ent = $en;
									} else {
										$ent = '';
									}
									if ($pu == 'BGA' and $rg == 'KALTENG') {
										$un = 'Kalteng';
									} elseif ($pu == 'BGA' and $rg == 'KALBAR') {
										$un = 'Kalbar';
									} elseif ($pu == 'BGA' and $rg == 'RIAU') {
										$un = 'Riau';
									} else {
										$un = uk($rg);
									}
									if ($rg <> $pu and substr($pu, 0, 2) <> 'Ar') {
										$bc = '*';
										$bd = ' :* ';
									} elseif (substr($pu, 0, 2) == 'Ar' and substr($rg, 3, 1) == 'E' and substr($rg, 4, 1) == 0) {
										$bc = '';
										$bd = ' :* ';
									} else {
										$bc = '';
										$bd = ' : ';
									}
									if ($bbl == '*') {
										$bdp = ' : ';
										$bc = '';
									} else {
										$bdp = ' :* ';
										$bc = '*';
									}

									echo
									$bbl . $bc . $un . $bdp . number_format($val['phi'], 0, ',', '.') . '/' . number_format($val['psd'], 0, ',', '.') . '/' . number_format($val['psb'], 0, ',', '.') . '/(' . number_format($val['pen'], 0) . '%)' . $bbl;
									echo $ent;
									echo $en;
								}
								echo $en;

                                // echo '*'.$catatan.'*';
								echo $en;
								// $array_ada = array();
								// foreach($rata2_harian as $key5 => $m){
								// 	for($i = 1; $i <= 31; $i++){
								// 		if($m['tgl'.$i] > 0){
								// 			$array_ada[] = $m['tgl'.$i];
								// 		}
								// 	}
								// }
								$bgt_setahun = round($bgtsb/$hkesd,0);
								$act_tonase1 = round(($aktsb/$hkesd),0);
								$act_tonase2 = round(($aktsd/$hkesi),0);
								$persen1 = round((($aktsd/$hkesi)/($bgtsb/$hkesd))*100,0);
								$persen2 = round((($aktsb/$hkesd)/($bgtsb/$hkesd))*100,0);


								echo '*Catatan :';
								echo $en;
								echo '1. Produksi rata-rata s/d hari ini (tgl '.$tgl_hi.') sebesar '.number_format($act_tonase1, 0, ',', '.').' ton, atau '.$persen1.'% terhadap produksi harian annual budget ('.number_format($bgt_setahun, 0, ',', '.').' ton).';
								echo $en;
								echo '2. Produksi rata-rata harian bulan '.$nama_bulan.' ini sebesar '.number_format($act_tonase2, 0, ',', '.').' ton, atau '.$persen2.'% terhadap produksi harian annual budget.*';
                                echo $en;
								echo 'HKE sdhi : '.$hkesi.', HKE sdbi : '.$hkesd.', HKE Setahun : '.$hkest;
								echo $en;

                                echo $en;
								echo '_Sumber : Daily Productivity Dashboard_';
								echo $en;
								echo 'https://dashboard.bumitama.com/daily_report';

								echo '</div>';
							}
							?>
						</div>
					</div>
				</div>

				<div class="col-lg-6">
					<div class="card">
						<div class="card-body">
							<h5 class="card-header">Laporan Wag</h5>
							<br>

							<textarea id="topaste" style="width:100%; height:520px"></textarea>

						</div>
					</div>
				</div>
			</div>
		</section>
	</div>
</main>
<script>
	function Copy1(id) {
		var r = document.createRange();
		r.selectNode(document.getElementById(id));
		window.getSelection().removeAllRanges();
		window.getSelection().addRange(r);
		document.execCommand('copy');
		window.getSelection().removeAllRanges();

		textarea = document.getElementById('topaste');
		textarea.focus();
		textarea.value = document.getElementById(id).innerHTML;

	}


	function Copy2() {
		//$("topaste").text($("#topaste").text().replace("_","~"));

		//var element = $("#sample");
		//var textToReplace = element.text();
		//var newText = textToReplace.replace("_"," ");
		//element.text(newText);


		//$(".sample").text(function(){
		//	return $(this).text().replace("_"," ");
		//});


		//var r = document.createRange();
		//r.selectNode(document.getElementById(id));
		//window.getSelection().removeAllRanges();
		//window.getSelection().addRange(r);
		//document.execCommand('copy');
		//window.getSelection().removeAllRanges();

	}

	jQuery.get('../wa_txt/wa_txt.txt', function(data) {
		$('#div').html(data.replace('n', ''));
	});
</script>
<link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
<style type="text/css">
	div.ui-datepicker {
		font-size: 16px;
		text-align: center;
	}
</style>
<script type="text/javascript">
	$("#pu").select2();
	$(document).ready(function() {
		$("#pi, #pl").datepicker({
			buttonImageOnly: true,
			changeMonth: true,
			changeYear: true,
			dateFormat: "dd-mm-yy"
		});

		$('#kirim').click(function() {
			var unt = $('#pu').val();
			var tgl = $('#pi').val();
			window.location = 'link/kirim-wa.php?pu=' + unt + '&pi=' + tgl;
		});
	})
</script>