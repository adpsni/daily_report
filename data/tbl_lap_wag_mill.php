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
			<h1>LAPORAN HARIAN WAG [MILL]</h1>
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
								<option value="BGA" selected>BGA</option>
							</select>
						</div>
					</div>

					<div class="col-md-2">
						<div class="input-group">
							<span class="input-group-text" id="inputGroupPrepend2">Tgl Hi</span>
							<input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
						</div>
					</div>

					<div class="col-1">
						<button type="submit" id="sub" name="sub" class="btn btn-primary">Kalkulasi</button>
					</div>

				</form>
			</div>
		</div>
		<br>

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
								echo '<div id="sample" style="width:100%">';
								echo 'Selamat Pagi' . $en;
								echo 'Berikut kami sampaikan laporan produksi Mill *' . tgl_indo($pi) . '*';
								echo $en . $en;
								echo
								'MILL ' . str_repeat($tb, 0) . ' / OER /' . str_repeat($tb, 0) . ' KER /' . str_repeat($tb, 0) . ' PP /' . str_repeat($tb, 0) . ' (%PP to Budget)';
								echo $en;


								$rg = mysqli_query($conn, "SELECT * FROM db_region where em='MILL' order by wag ");
								while ($tp = mysqli_fetch_array($rg)) {
									$region = $tp['nama_region'];
									$no++;
									$msum = msum($region);
									//-----------------------------------------------------------------
									$or = mysqli_query($conn, "SELECT 
								SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and $msum and ket='Aktual' and id_detail='CPOK' THEN $ptg1 ELSE 0 END) AS oerakthi,
								SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and $msum and ket='Aktual' and id_detail='KRNL' THEN $ptg1 ELSE 0 END) AS kerakthi,	
								SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and $msum and ket='Aktual' and id_detail='TOLH' THEN $ptg1 ELSE 0 END) AS tolakthi					
								FROM db_mill ");
									$ob = mysqli_query($conn, "SELECT 
								SUM(CASE WHEN tahun='$thn1' and $msum and ket='Budget' and id_detail='OER1' THEN budget ELSE 0 END) AS oerbgthi,
								SUM(CASE WHEN tahun='$thn1' and $msum and ket='Budget' and id_detail='KER1' THEN budget ELSE 0 END) AS kerbgthi						
								FROM db_mill_bgt ");
									while ($r1 = mysqli_fetch_array($or)) {
										$oerakthi = $r1['oerakthi'];
										$kerakthi = $r1['kerakthi'];
										$tolakthi = $r1['tolakthi'];
									}
									while ($r1 = mysqli_fetch_array($ob)) {
										$oerbgthi = $r1['oerbgthi'];
										$kerbgthi = $r1['kerbgthi'];
									}

									if ($tolakthi == 0 || $oerakthi == 0) {
										$oerhi = 0;
									} else {
										$oerhi = ($oerakthi / $tolakthi) * 100;
									}
									if ($tolakthi == 0 || $kerakthi == 0) {
										$kerhi = 0;
									} else {
										$kerhi = ($kerakthi / $tolakthi) * 100;
									}
									$palmhi = $oerhi + $kerhi;
									//====================================
									if (($oerhi + $kerhi) == 0 || ($oerbgthi + $kerbgthi) == 0) {
										$per_palmhi = 0;
									} else {
										$per_palmhi = (($oerhi + $kerhi) / ($oerbgthi + $kerbgthi)) * 100;
									}

									echo
									'*' . $region . ' :* ' . round($oerhi, 2) . '/' . round($kerhi, 2) . '/' . round($palmhi, 2) . '/(' . round($per_palmhi, 2) . '%)';
									echo $en;
								}

								echo $en;
							}

							$or = mysqli_query($conn, "SELECT 
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='CPOK' THEN $ptg1 ELSE 0 END) AS oerakthi,
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='KRNL' THEN $ptg1 ELSE 0 END) AS kerakthi,	
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='TOLH' THEN $ptg1 ELSE 0 END) AS tolakthi,
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='CPOK' THEN $tsdhi ELSE 0 END) AS oeraktsd,
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='KRNL' THEN $tsdhi ELSE 0 END) AS keraktsd,	
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='TOLH' THEN $tsdhi ELSE 0 END) AS tolaktsd						
		FROM db_mill ");
							$on = mysqli_query($conn, "SELECT 
		SUM(CASE WHEN tahun='$thn1' and ket='Aktual' and id_detail='CPOK' THEN $sbl ELSE 0 END) AS oeraktsl,
		SUM(CASE WHEN tahun='$thn1' and ket='Aktual' and id_detail='KRNL' THEN $sbl ELSE 0 END) AS keraktsl,	
		SUM(CASE WHEN tahun='$thn1' and ket='Aktual' and id_detail='TOLH' THEN $sbl ELSE 0 END) AS tolaktsl						
		FROM db_mill_bln ");
							$ob = mysqli_query($conn, "SELECT 
		SUM(CASE WHEN tahun='$thn1' and mill='BGA' and ket='Budget' and id_detail='OER1' THEN budget ELSE 0 END) AS oerbgthi,
		SUM(CASE WHEN tahun='$thn1' and mill='BGA' and ket='Budget' and id_detail='KER1' THEN budget ELSE 0 END) AS kerbgthi						
		FROM db_mill_bgt ");
							while ($r1 = mysqli_fetch_array($or)) {
								$oerakthi = $r1['oerakthi'];
								$kerakthi = $r1['kerakthi'];
								$tolakthi = $r1['tolakthi'];
								$oeraktsd = $r1['oeraktsd'];
								$keraktsd = $r1['keraktsd'];
								$tolaktsd = $r1['tolaktsd'];
							}
							while ($r1 = mysqli_fetch_array($on)) {
								$oeraktsl = $r1['oeraktsl'];
								$keraktsl = $r1['keraktsl'];
								$tolaktsl = $r1['tolaktsl'];
							}
							while ($r1 = mysqli_fetch_array($ob)) {
								$oerbgthi = $r1['oerbgthi'];
								$kerbgthi = $r1['kerbgthi'];
							}

							if ($tolakthi == 0 || $oerakthi == 0) {
								$oerhi = 0;
							} else {
								$oerhi = ($oerakthi / $tolakthi) * 100;
							}
							if ($tolakthi == 0 || $kerakthi == 0) {
								$kerhi = 0;
							} else {
								$kerhi = ($kerakthi / $tolakthi) * 100;
							}
							$palmhi = $oerhi + $kerhi; //===============================
							if ($tolaktsd == 0 || $oeraktsd == 0) {
								$oersd = 0;
							} else {
								$oersd = ($oeraktsd / $tolaktsd) * 100;
							}
							if ($tolaktsd == 0 || $keraktsd == 0) {
								$kersd = 0;
							} else {
								$kersd = $keraktsd / $tolaktsd;
							}
							$palmsd = $oersd + $kersd; //===============================
							if (($tolaktsd + $tolaktsl) == 0 || ($oeraktsd + $oeraktsl) == 0) {
								$oersb = 0;
							} else {
								$oersb = (($oeraktsd + $oeraktsl) / ($tolaktsd + $tolaktsl)) * 100;
							}
							if (($tolaktsd + $tolaktsl) == 0 || ($keraktsd + $keraktsl) == 0) {
								$kersb = 0;
							} else {
								$kersb = (($keraktsd + $keraktsl) / ($tolaktsd + $tolaktsl)) * 100;
							}
							$palmsb = $oersb + $kersb; //===============================
							//====================================
							if (($oerhi + $kerhi) == 0 || ($oerbgthi + $kerbgthi) == 0) {
								$per_palmhi = 0;
							} else {
								$per_palmhi = (($oerhi + $kerhi) / ($oerbgthi + $kerbgthi)) * 100;
							}
							if (($oersd + $kersd) == 0 || ($oerbgthi + $kerbgthi) == 0) {
								$per_palmsd = 0;
							} else {
								$per_palmsd = (($oersd + $kersd) / ($oerbgthi + $kerbgthi)) * 100;
							}
							if (($oersb + $kersb) == 0 || ($oerbgthi + $kerbgthi) == 0) {
								$per_palmsb = 0;
							} else {
								$per_palmsb = (($oersb + $kersb) / ($oerbgthi + $kerbgthi)) * 100;
							}

							echo '*BGA HI :* ' . round($oerhi, 2) . '/' . round($kerhi, 2) . '/' . round($palmhi, 2) . '/(' . round($per_palmhi, 2) . '%)';
							echo $en;
							echo '*BGA SDHI :* ' . round($oersd, 2) . '/' . round($kersd, 2) . '/' . round($palmsd, 2) . '/(' . round($per_palmsd, 2) . '%)';
							echo $en;
							echo '*BGA SDBI : ' . round($oersb, 2) . '/' . round($kersb, 2) . '/' . round($palmsb, 2) . '/(' . round($per_palmsb, 2) . '%)*';
							echo $en;
							echo $en;
							echo '_Sumber : Daily Productivity Dashboard_';
							echo $en;
							echo 'https://dashboard.bumitama.com/daily_report';

							echo '</div>';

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

		//result = rpl.replace('_',' ');
		textarea = document.getElementById('topaste');
		textarea.focus();
		//textarea.value = document.getElementById(id).innerHTML;
		textarea.value = document.getElementById(id).innerHTML;

		//$('topaste').text($('#topaste').text().replace('_',' '));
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