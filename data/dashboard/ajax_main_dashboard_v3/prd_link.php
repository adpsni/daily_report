<?php include '../../conn.php';
include '../../fungsi.php';
if (isset($_GET['prd_link'])) {
	$pu = $_GET["pu"];
	$pi = $_GET["pi"];
	$pl = date("d-m-Y", strtotime('-1 day', strtotime($pi)));
	$pst_prd = $_GET["prd_link"];
	if (isset($_GET['prd_link']) == '') {
		$pst_prd = 'PRDT';
	} else {
		$pst_prd = $_GET['prd_link'];
	}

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

	function pst_prd($cnf1)
	{
		$cnf1 = str_replace("PRDT", "FFB INTERNAL", $cnf1);
		$cnf1 = str_replace("TBSE", "FFB EKSTERNAL", $cnf1);
		return $cnf1;
	}
	function prd_link($cnf1)
	{
		$cnf1 = str_replace("PRDT", "tbl_prod_int", $cnf1);
		$cnf1 = str_replace("TBSE", "tbl_prod_ext", $cnf1);
		return $cnf1;
	}
	$en = "\n";

	$hk = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ket='' THEN 1 ELSE 0 END) AS hke FROM db_tgl ");
	while ($d = mysqli_fetch_array($hk)) {
		$hke = $d['hke'];
	}

	if ($pst_prd == 'PRDT') {
		$pbgt1 = mysqli_query($conn, "SELECT sum($sebulan) as bgt1 FROM db_produksi_budget_harian where tahun='$thn1' and periode='$bln1' and " . $eshow . " and ket='Budget' and id_detail='$pst_prd' ");
		$pact2 = mysqli_query($conn, "SELECT sum($ptg1) as act2 FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and " . $eshow . " and ket='Aktual' and id_detail='$pst_prd' ");
	} else {
		$pbgt1 = mysqli_query($conn, "SELECT sum($sebulan) as bgt1 FROM db_mill_sistem where tahun='$thn1' and periode='$bln1' and " . $mshow . " and ket='Budget' and id_detail='$pst_prd' ");
		$pact2 = mysqli_query($conn, "SELECT sum($ptg1) as act2 FROM db_mill_sistem where tahun='$thn1' and periode='$bln1' and " . $mshow . " and ket='Aktual' and id_detail='$pst_prd' ");
	}
	while ($n = mysqli_fetch_array($pbgt1)) {
		$bgthia = $n['bgt1'];
	}
	while ($n = mysqli_fetch_array($pact2)) {
		$acthia = $n['act2'];
	}
	if ($bgthia == 0 or $hke == 0) {
		$bgthia = 0;
	} else {
		$bgthia = $bgthia / $hke;
	}
	if ($bgthia == 0 or $acthia == 0) {
		$psnhia = 0;
	} else {
		$psnhia = ($acthia / $bgthia) * 100;
	}
	if ($pst_prd == 'PRDT') {
		$pbgt3 = mysqli_query($conn, "SELECT sum($tsdhi) as bgt3 FROM db_produksi_budget_harian where tahun='$thn1' and periode='$bln1' and " . $eshow . " and ket='Budget' and id_detail='$pst_prd' ");
		$pact4 = mysqli_query($conn, "SELECT sum($tsdhi) as act4 FROM db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and " . $eshow . " and ket='Aktual' and id_detail='$pst_prd' ");
		$pact5 = mysqli_query($conn, "SELECT sum($tsdhi) as act5 FROM db_produksi_aktual_harian where tahun='$thn2' and periode='$bln1' and " . $eshow . " and ket='Aktual' and id_detail='$pst_prd' ");
	} else {
		$pbgt3 = mysqli_query($conn, "SELECT sum($tsdhi) as bgt3 FROM db_mill_sistem where tahun='$thn1' and periode='$bln1' and " . $mshow . " and ket='Budget' and id_detail='$pst_prd' ");
		$pact4 = mysqli_query($conn, "SELECT sum($tsdhi) as act4 FROM db_mill_sistem where tahun='$thn1' and periode='$bln1' and " . $mshow . " and ket='Aktual' and id_detail='$pst_prd' ");
		$pact5 = mysqli_query($conn, "SELECT sum($tsdhi) as act5 FROM db_mill_sistem where tahun='$thn2' and periode='$bln1' and " . $mshow . " and ket='Aktual' and id_detail='$pst_prd' ");
	}
	while ($n = mysqli_fetch_array($pbgt3)) {
		$bgtsdhia = $n['bgt3'];
	}
	while ($n = mysqli_fetch_array($pact4)) {
		$actsdhia = $n['act4'];
	}
	while ($n = mysqli_fetch_array($pact5)) {
		$actbitla = $n['act5'];
	}
	if ($bgtsdhia == 0 or $actsdhia == 0) {
		$psnsdhia = 0;
	} else {
		$psnsdhia = ($actsdhia / $bgtsdhia) * 100;
	}
	if ($pst_prd == 'PRDT') {
		$pbgt6 = mysqli_query($conn, "SELECT sum($sbl) as bgt6 FROM db_produksi_budget_bulanan where tahun='$thn1' and " . $eshow . " and ket='Budget' and id_detail='$pst_prd' ");
		$pact7 = mysqli_query($conn, "SELECT sum($sbl) as act7 FROM db_produksi_aktual_bulanan where tahun='$thn1' and " . $eshow . " and ket='Aktual' and id_detail='$pst_prd' ");
		$pact8 = mysqli_query($conn, "SELECT sum($bl)  as act8 FROM db_produksi_aktual_bulanan where tahun='$thn1' and " . $eshow . " and ket='Aktual' and id_detail='$pst_prd' ");
		$pact9 = mysqli_query($conn, "SELECT sum($sbl) as act9 FROM db_produksi_aktual_bulanan where tahun='$thn2' and " . $eshow . " and ket='Aktual' and id_detail='$pst_prd' ");
	} else {
		$pbgt6 = mysqli_query($conn, "SELECT sum($sbl) as bgt6 FROM db_mill_bln where tahun='$thn1' and " . $mshow . " and ket='Budget' and id_detail='$pst_prd' ");
		$pact7 = mysqli_query($conn, "SELECT sum($sbl) as act7 FROM db_mill_bln where tahun='$thn1' and " . $mshow . " and ket='Aktual' and id_detail='$pst_prd' ");
		$pact8 = mysqli_query($conn, "SELECT sum($bl)  as act8 FROM db_mill_bln where tahun='$thn1' and " . $mshow . " and ket='Aktual' and id_detail='$pst_prd' ");
		$pact9 = mysqli_query($conn, "SELECT sum($sbl) as act9 FROM db_mill_bln where tahun='$thn2' and " . $mshow . " and ket='Aktual' and id_detail='$pst_prd' ");
	}
	while ($n = mysqli_fetch_array($pbgt6)) {
		$bgtsdbla = $n['bgt6'];
	}
	while ($n = mysqli_fetch_array($pact7)) {
		$actsdbla = $n['act7'];
	}
	while ($n = mysqli_fetch_array($pact8)) {
		$actbltia = $n['act8'];
	}
	while ($n = mysqli_fetch_array($pact9)) {
		$actsbtia = $n['act9'];
	}
	$actsdtia = $actsbtia + $actbitla;
	$bgtsdbia = $bgtsdbla + $bgtsdhia;
	$actsdbia = $actsdbla + $actsdhia;
	if ($bgtsdbia == 0 or $actsdbia == 0) {
		$psnsdbia = 0;
	} else {
		$psnsdbia = ($actsdbia / $bgtsdbia) * 100;
	}


	if ($actsdhia == 0 or $actbitla == 0) {
		$grwsdhia = '';
	} else {
		$grwsdhia = ($actsdhia / $actbitla) * 100;
	}
	if ($grwsdhia > 100 and $grwsdhia == !'') {
		$ggrwsdhia = ($grwsdhia - 100) . '%';
		$bg_ggrwsdhia = '#0F0';
		$fn_ggrwsdhia = '#000';
	} elseif ($grwsdhia < 100 and $grwsdhia == !'') {
		$ggrwsdhia = '-' . (100 - $grwsdhia);
		$bg_ggrwsdhia = '#F00';
		$fn_ggrwsdhia = '#FFF';
	} else {
		$ggrwsdhia = '';
		$bg_ggrwsdhia = '';
		$fn_ggrwsdhia = '';
	}

	if ($actsdhia == 0 or $actbltia == 0) {
		$bibla = '';
	} else {
		$bibla = ($actsdhia / $actbltia) * 100;
	}
	if ($bibla > 100 and $bibla == !'') {
		$gbibla = ($bibla - 100) . '%';
		$bg_gbibla = '#0F0';
		$fn_gbibla = '#000';
	} elseif ($bibla < 100 and $bibla == !'') {
		$gbibla = '-' . (100 - $bibla);
		$bg_gbibla = '#F00';
		$fn_gbibla = '#FFF';
	} else {
		$gbibla = '';
		$bg_gbibla = '';
		$fn_gbibla = '';
	}

	if ($actsdbia == 0 or $actsdtia == 0) {
		$grwsdbia = '';
	} else {
		$grwsdbia = ($actsdbia / $actsdtia) * 100;
	}
	if ($grwsdbia > 100 and $grwsdbia == !'') {
		$ggrwsdbia = ($grwsdbia - 100) . '%';
		$bg_ggrwsdbia = '#0F0';
		$fn_ggrwsdbia = '#000';
	} elseif ($grwsdbia < 100 and $grwsdbia == !'') {
		$ggrwsdbia = '-' . (100 - $grwsdbia);
		$bg_ggrwsdbia = '#F00';
		$fn_ggrwsdbia = '#FFF';
	} else {
		$ggrwsdbia = '';
		$bg_ggrwsdbia = '';
		$fn_ggrwsdbia = '';
	}
	$url_produksi = 'produksi_tbs_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
?>

	<div class="card-body pt-0" style="background:#FFF"> <!-- #7B68EE -->
		<div class="row">
			<div class="col-3">
				<h3 class="card-title" align="right" style="color:#000">
					<span align="right" style="font-size:14px">Aktual Hi </span><br>
					<span align="right" style="font-size:20px;color:#000">
						<strong><?php echo ribu($acthia) ?></strong></span><br>
					<span align="right" style="font-size:20px;background:<?php echo bg_grwn($psnhia) ?>;color:<?php echo fn_font($psnhia) ?>">
						<strong><?php echo ribu($psnhia) ?> %<span style="background:<?php echo bg_grwn($psnhia) ?>;color:<?php echo fn_font($psnhia) ?>"> Bgt</span></strong></span>
				</h3>
				<h3 class="card-title" align="right" style="color:#000">
					<span align="right" style="font-size:14px">Aktual sdHi</span><br>
					<span align="right" style="font-size:20px;color:#000">
						<strong><?php echo ribu($actsdhia) ?></strong></span><br>
					<span align="right" style="font-size:20px;background:<?php echo bg_grwn($psnsdhia) ?>;color:<?php echo fn_font($psnsdhia) ?>">
						<strong><?php echo ribu($psnsdhia) ?> %<span style="background:<?php echo bg_grwn($psnsdhia) ?>;color:<?php echo fn_font($psnsdhia) ?>"> Bgt</span></strong></span>
				</h3>
				<h3 class="card-title" align="right" style="color:#000">
					<span align="right" style="font-size:14px">Aktual sdBi</span><br>
					<span align="right" style="font-size:20px;color:#000">
						<strong><?php echo ribu($actsdbia) ?></strong></span><br>
					<span align="right" style="font-size:20px;background:<?php echo bg_grwn($psnsdbia) ?>;color:<?php echo fn_font($psnsdbia) ?>">
						<strong><?php echo ribu($psnsdbia) ?> %<span style="background:<?php echo bg_grwn($psnsdbia) ?>;color:<?php echo fn_font($psnsdbia) ?>"> Bgt</span></strong></span>
				</h3>
			</div>

			<div class="col-9 text-center">
				<h6 class="card-title" style="color:#000;">
					<?php echo pst_prd($pst_prd) ?> Bi (Ton)
				</h6>
				<span class="fw-bold">di update 1 jam sekali</span>
				<div id="grafik-produksi"></div>
			</div>
		</div>
	</div>


	<div class="card-body pt-0" style="background:#FFF"> <!-- #7B68EE -->
		<div class="row">
			<h6 class="card-title text-left" style="color:#000">
				<table style='border-collapse: collapse;' border='0' width="100%">
					<td width="30px"></td>
					<td>
						<span style="margin-left:2px"></span>
						<u>GROWTH FFB <?php echo pst_prd($pst_prd) ?></u>
					</td>
					<td style="width:150px;">
						<a target="_blank" href="<?= $url_produksi . prd_link($pst_prd) ?>" class="btn btn-danger">Link Detail</a>
					</td>
				</table>
			</h6>
			<div class="col-3">
				<h3 class="card-title" align="right" style="color:#000">
					<center>
						<span style="font-size:15px;border:#000;color:#000"><?php echo $thn2 ?> vs <?php echo $thn1 ?></span>
						<div class="lingkaran1 text-center" style="background:<?php echo bg_grwn($grwsdhia) ?>;color:<?php echo fn_font($grwsdhia) ?>">
							<br><span style="font-size:30px"><?php echo round($ggrwsdhia, 1) ?>%</span><br>
						</div>
					</center>
					<br><br><br>
					<center>
						<span style="font-size:15px;border:#000;color:#000"><?php echo $thn2 ?> vs <?php echo $thn1 ?></span>
						<div class="lingkaran1 text-center" style="background:<?php echo bg_grwn($grwsdbia) ?>;color:<?php echo fn_font($grwsdbia) ?>">
							<br><span style="font-size:30px"><?php echo round($ggrwsdbia, 1) ?>%</span><br>
						</div>
					</center>
			</div>

			<div class="col-9 text-center">
				<div id="grafik-produksi-bar-bi"></div>
				<div id="grafik-produksi-bar-sd"></div>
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
	if ($pst_prd == 'PRDT') {
		$bgt = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian WHERE tahun='$xthn2' and 
	periode='$xbln2' and " . $eshow . " and ket='Budget' and id_detail='$pst_prd' ");
		$act = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian WHERE tahun='$xthn2' and 
	periode='$xbln2' and " . $eshow . " and ket='Aktual' and id_detail='$pst_prd' ");
	} else {
		$bgt = mysqli_query($conn, "SELECT * FROM db_mill_sistem WHERE tahun='$thn1' and 
	periode='$xbln2' and " . $mshow . " and ket='Budget' and id_detail='$pst_prd' ");
		$act = mysqli_query($conn, "SELECT * FROM db_mill_sistem WHERE tahun='$thn1' and 
	periode='$xbln2' and " . $mshow . " and ket='Aktual' and id_detail='$pst_prd' ");
	}

	foreach ($result2 as $x2) {
		$tgl = 'tgl' . $x2['tgl'];
		$tgl2 = 'tgl' . ($x1['tgl'] - 1);
		while ($fr = mysqli_fetch_array($fr0)) {
			if ($fr['tgl'] == $x2['tgl']) {
				$ml = $fr['ket'];
			}
		}

		$a = $bgt->num_rows - 1;
		$hslbgt = 0;
		$hslbgt2 = 0;
		foreach ($bgt as $b => $r1) {
			$hslbgt += (float)$r1[$tgl];
			$hslbgt2 += (float)$r1[$tgl2];
			if ($b == $a) {
				if ($hslbgt == 0) {
					$rbgt = $hslbgt2;
				} else {
					$rbgt = $hslbgt;
				}
			}
		}

		$c = $act->num_rows - 1;
		$hslact = 0;
		foreach ($act as $d => $r2) {
			$hslact += (float)$r2[$tgl];
			if ($d == $c) {
				$ract = $hslact;
			}
		}

		if ($ml == '') {
			array_push($data2, array('dtgl' => $x2['tgl'], 'dbgt' => round($rbgt, 0), 'dact' => round($ract, 0)));
		}
	}

	$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$xthn1' and periode='$xbln1'");
	if ($pst_prd == 'PRDT') {
		$bgt = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian WHERE tahun='$xthn1' and 
	periode='$xbln1' and " . $eshow . " and ket='Budget' and id_detail='$pst_prd' ");
		$act = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian WHERE tahun='$xthn1' and 
	periode='$xbln1' and " . $eshow . " and ket='Aktual' and id_detail='$pst_prd' ");
	} else {
		$bgt = mysqli_query($conn, "SELECT * FROM db_mill_sistem WHERE tahun='$thn1' and 
	periode='$xbln1' and " . $mshow . " and ket='Budget' and id_detail='$pst_prd' ");
		$act = mysqli_query($conn, "SELECT * FROM db_mill_sistem WHERE tahun='$thn1' and 
	periode='$xbln1' and " . $mshow . " and ket='Aktual' and id_detail='$pst_prd' ");
	}
	foreach ($result1 as $x1) {
		$tgl = 'tgl' . $x1['tgl'];
		$tgl2 = 'tgl' . ($x1['tgl'] - 1);
		while ($fr = mysqli_fetch_array($fr0)) {
			if ($fr['tgl'] == $x1['tgl']) {
				$ml = $fr['ket'];
			}
		}

		$a = $bgt->num_rows - 1;
		$hslbgt = 0;
		$hslbgt2 = 0;
		foreach ($bgt as $b => $r1) {
			$hslbgt += (float)$r1[$tgl];
			$hslbgt2 += (float)$r1[$tgl2];
			if ($b == $a) {
				if ($hslbgt == 0) {
					$rbgt = $hslbgt2;
				} else {
					$rbgt = $hslbgt;
				}
			}
		}
		$c = $act->num_rows - 1;
		$hslact = 0;
		foreach ($act as $d => $r2) {
			$hslact += (float)$r2[$tgl];
			if ($d == $c) {
				$ract = $hslact;
			}
		}
		if ($ml == '') {
			array_push($data1, array('dtgl' => $x1['tgl'], 'dbgt' => round($rbgt, 0), 'dact' => round($ract, 0)));
		}
	}
	?>
	<script>
		var options = {
			series: [{
				name: ' Budget',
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
				offsetX: 0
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
		var chart = new ApexCharts(document.querySelector("#grafik-produksi"), options);
		chart.render();
		//===================================================
		var options = {
			series: [{
				data: [<?php echo round($actsdhia) ?>, <?php echo round($actbitla) ?>]
			}],
			chart: {
				type: 'bar',
				height: 150,
				toolbar: {
					show: false
				},
			},
			colors: ['#33b2df', '#f48024'],
			plotOptions: {
				bar: {
					borderRadius: 4,
					horizontal: true,
					dataLabels: {
						position: 'top',
					},
				}
			},
			dataLabels: {
				enabled: true,
				offsetX: -6,
				style: {
					fontSize: '12px',
					colors: ['#fff']
				}
			},
			stroke: {
				show: true,
				width: 1,
				colors: ['#fff']
			},
			title: {
				text: 'AKTUAL sd HARI INI'
			},
			tooltip: {
				shared: true,
				intersect: false
			},
			xaxis: {
				categories: ['<?php echo $thn1 ?>', '<?php echo $thn2 ?>'],
				labels: {
					show: true
				}
			}
		};
		var chart = new ApexCharts(document.querySelector("#grafik-produksi-bar-bi"), options);
		chart.render();
		//===================================================
		var options = {
			series: [{
				data: [<?php echo round($actsdbia) ?>, <?php echo round($actsdtia) ?>]
			}],
			chart: {
				type: 'bar',
				height: 150,
				toolbar: {
					show: false
				},
			},
			toolbar: {
				show: false
			},
			colors: ['#33b2df', '#f48024'],
			plotOptions: {
				bar: {
					borderRadius: 4,
					horizontal: true,
					dataLabels: {
						position: 'top',
					},
				}
			},
			dataLabels: {
				enabled: true,
				offsetX: -6,
				style: {
					fontSize: '12px',
					colors: ['#fff']
				}
			},
			stroke: {
				show: true,
				width: 1,
				colors: ['#fff']
			},
			title: {
				text: 'AKTUAL sd BULAN INI'
			},
			tooltip: {
				shared: true,
				intersect: false
			},
			xaxis: {
				categories: ['<?php echo $thn1 ?>', '<?php echo $thn2 ?>'],
				labels: {
					show: true
				}
			}
		};
		var chart = new ApexCharts(document.querySelector("#grafik-produksi-bar-sd"), options);
		chart.render();
		//===================================================
	</script>
<?php } ?>