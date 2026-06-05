<?php include '../../conn.php';
include '../../fungsi.php';
if (isset($_GET['ext_link'])) {
	$pu = $_GET["pu"];
	$pi = $_GET["pi"];
	$pl = date("d-m-Y", strtotime('-1 day', strtotime($pi)));
	$pst_ext = $_GET["ext_link"];
	if ($pst_ext == 'CPOK') {
		$pst_ext2 = 'OER1';
	} else {
		$pst_ext2 = 'KER1';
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

	function pst_ext($cnf2)
	{
		$cnf2 = str_replace("CPOK", "OER", $cnf2);
		$cnf2 = str_replace("KRNL", "KER", $cnf2);
		return $cnf2;
	}
	function ext_link($cnf2)
	{
		$cnf2 = str_replace("CPOK", "tbl_mill_oer", $cnf2);
		$cnf2 = str_replace("KRNL", "tbl_mill_ker", $cnf2);
		return $cnf2;
	}

	$pbgt1 = mysqli_query($conn, "SELECT * FROM db_mill_bgt where tahun='$thn1' and mill='$pu' and ket='Budget' and id_detail='$pst_ext2' ");
	$pact0 = mysqli_query($conn, "SELECT sum($ptg1) as act0 FROM db_mill_sistem where tahun='$thn1' and periode='$bln1' and " . $mshow . " and ket='Aktual' and id_detail='TOLH' ");
	$pact2 = mysqli_query($conn, "SELECT sum($ptg1) as act2 FROM db_mill_sistem where tahun='$thn1' and periode='$bln1' and " . $mshow . " and ket='Aktual' and id_detail='$pst_ext' ");
	if (mysqli_num_rows($pbgt1) == 0) {
		$bgtext = 0;
	} else {
		while ($nb1 = mysqli_fetch_array($pbgt1)) {
			$bgtext = $nb1['budget'];
		}
	}
	while ($n = mysqli_fetch_array($pact0)) {
		$exta = $n['act0'];
	}
	while ($n = mysqli_fetch_array($pact2)) {
		$extb = $n['act2'];
	}
	if ($exta == 0 or $extb == 0) {
		$acthib = 0;
	} else {
		$acthib = ($extb / $exta) * 100;
	}
	if ($acthib == 0 or $bgtext == 0) {
		$psnhib = 0;
	} else {
		$psnhib = ($acthib / $bgtext) * 100;
	}
	//sdhi Tahun Lalu	
	$bitl1 = mysqli_query($conn, "SELECT sum($tsdhi) as acttl1 FROM db_mill_sistem where tahun='$thn2' and periode='$bln2' and " . $mshow . " and ket='Aktual' and id_detail='TOLH' ");
	$bitl2 = mysqli_query($conn, "SELECT sum($tsdhi) as acttl2 FROM db_mill_sistem where tahun='$thn2' and periode='$bln2' and " . $mshow . " and ket='Aktual' and id_detail='$pst_ext' ");
	while ($n = mysqli_fetch_array($bitl1)) {
		$exttl1 = $n['acttl1'];
	}
	while ($n = mysqli_fetch_array($bitl2)) {
		$exttl2 = $n['acttl2'];
	}
	if ($exttl1 == 0 or $exttl2 == 0) {
		$actbitlb = 0;
	} else {
		$actbitlb = ($exttl2 / $exttl1) * 100;
	}

	$pbgt3 = mysqli_query($conn, "SELECT sum($tsdhi) as bgt3 FROM db_mill_sistem where tahun='$thn1' and periode='$bln1' and " . $mshow . " and ket='Aktual' and id_detail='TOLH' ");
	$pact4 = mysqli_query($conn, "SELECT sum($tsdhi) as act4 FROM db_mill_sistem where tahun='$thn1' and periode='$bln1' and " . $mshow . " and ket='Aktual' and id_detail='$pst_ext' ");
	while ($n = mysqli_fetch_array($pbgt3)) {
		$ext1 = $n['bgt3'];
	}
	while ($n = mysqli_fetch_array($pact4)) {
		$ext2 = $n['act4'];
	}
	if ($ext1 == 0 or $ext2 == 0) {
		$actsdhib = 0;
	} else {
		$actsdhib = ($ext2 / $ext1) * 100;
	}
	if ($actsdhib == 0 or $bgtext == 0) {
		$psnsdhib = 0;
	} else {
		$psnsdhib = ($actsdhib / $bgtext) * 100;
	}

	$pbgtbl = mysqli_query($conn, "SELECT sum($bl) as bgtbl from db_mill_bln where tahun='$thn1' and " . $mshow . " and ket='Aktual' and id_detail='TOLH' ");
	$pactbl = mysqli_query($conn, "SELECT sum($bl) as actbl from db_mill_bln where tahun='$thn1' and " . $mshow . " and ket='Aktual' and id_detail='$pst_ext' ");
	while ($n = mysqli_fetch_array($pbgtbl)) {
		$extbl1 = $n['bgtbl'];
	}
	while ($n = mysqli_fetch_array($pactbl)) {
		$extbl2 = $n['actbl'];
	}
	if ($extbl1 == 0 or $extbl2 == 0) {
		$actbltib = 0;
	} else {
		$actbltib = ($extbl2 / $extbl1) * 100;
	}

	$pbgtsbl = mysqli_query($conn, "SELECT sum($sbl) as bgtsbl from db_mill_bln where tahun='$thn2' and " . $mshow . " and ket='Aktual' and id_detail='TOLH' ");
	$pactsbl = mysqli_query($conn, "SELECT sum($sbl) as actsbl from db_mill_bln where tahun='$thn2' and " . $mshow . " and ket='Aktual' and id_detail='$pst_ext' ");
	while ($nb5 = mysqli_fetch_array($pbgtsbl)) {
		$extsbl1 = $nb5['bgtsbl'];
	}
	while ($nb6 = mysqli_fetch_array($pactsbl)) {
		$extsbl2 = $nb6['actsbl'];
	}
	if ($extsbl1 == 0 or $extsbl2 == 0) {
		$actsdblb = 0;
	} else {
		$actsdblb = ($extsbl2 / $extsbl1) * 100;
	}

	$pbgt5 = mysqli_query($conn, "SELECT sum($sbl) as bgt5 from db_mill_bln where tahun='$thn1' and " . $mshow . " and ket='Aktual' and id_detail='TOLH' ");
	$pact6 = mysqli_query($conn, "SELECT sum($sbl) as act6 from db_mill_bln where tahun='$thn1' and " . $mshow . " and ket='Aktual' and id_detail='$pst_ext' ");
	while ($nb5 = mysqli_fetch_array($pbgt5)) {
		$ext3 = $nb5['bgt5'];
	}
	while ($nb6 = mysqli_fetch_array($pact6)) {
		$ext4 = $nb6['act6'];
	}
	if ($ext3 == 0 or $ext4 == 0) {
		$actsdblb = 0;
	} else {
		$actsdblb = ($ext4 / $ext3) * 100;
	}
	if (($ext1 + $ext3) == 0 or ($ext2 + $ext4) == 0) {
		$actsdbib = 0;
	} else {
		$actsdbib = (($ext2 + $ext4) / ($ext1 + $ext3)) * 100;
	}
	if (($exttl2 + $extsbl2) == 0 or ($exttl1 + $extsbl1) == 0) {
		$actsdtib = 0;
	} else {
		$actsdtib = (($exttl2 + $extsbl2) / ($exttl1 + $extsbl1)) * 100;
	}
	if ($actsdbib == 0 or $bgtext == 0) {
		$psnsdbib = 0;
	} else {
		$psnsdbib = ($actsdbib / $bgtext) * 100;
	}

	//echo round($actsdbib,2).','.round($actsdtib,2);

	if ($actsdhib == 0 or $actbitlb == 0) {
		$grwsdhib = '';
	} else {
		$grwsdhib = ($actsdhib / $actbitlb) * 100;
	}
	if ($grwsdhib > 100 and $grwsdhib == !'') {
		$ggrwsdhib = ($grwsdhib - 100) . '%';
		$bg_ggrwsdhib = '#0F0';
		$fn_ggrwsdhib = '#000';
	} elseif ($grwsdhib < 100 and $grwsdhib == !'') {
		$ggrwsdhib = '-' . (100 - $grwsdhib);
		$bg_ggrwsdhib = '#F00';
		$fn_ggrwsdhib = '#FFF';
	} else {
		$ggrwsdhib = '';
		$bg_ggrwsdhib = '';
		$fn_ggrwsdhib = '';
	}

	if ($actsdhib == 0 or $actbltib == 0) {
		$biblb = '';
	} else {
		$biblb = ($actsdhib / $actbltib) * 100;
	}
	if ($biblb > 100 and $biblb == !'') {
		$gbiblb = ($biblb - 100) . '%';
		$bg_gbiblb = '#0F0';
		$fn_gbiblb = '#000';
	} elseif ($biblb < 100 and $biblb == !'') {
		$gbiblb = '-' . (100 - $biblb);
		$bg_gbiblb = '#F00';
		$fn_gbiblb = '#FFF';
	} else {
		$gbiblb = '';
		$bg_gbiblb = '';
		$fn_gbiblb = '';
	}

	if ($actsdbib == 0 or $actsdtib == 0) {
		$grwsdbib = '';
	} else {
		$grwsdbib = ($actsdbib / $actsdtib) * 100;
	}
	if ($grwsdbib > 100 and $grwsdbib == !'') {
		$ggrwsdbib = ($grwsdbib - 100) . '%';
		$bg_ggrwsdbib = '#0F0';
		$fn_ggrwsdbib = '#000';
	} elseif ($grwsdbib < 100 and $grwsdbib == !'') {
		$ggrwsdbib = '-' . (100 - $grwsdbib);
		$bg_ggrwsdbib = '#F00';
		$fn_ggrwsdbib = '#FFF';
	} else {
		$ggrwsdbib = '';
		$bg_ggrwsdbib = '';
		$fn_ggrwsdbib = '';
	}
	$url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
?>
	<div class="card-body pt-0" style="background:#FFF"> <!-- #008B8B -->
		<div class="row">
			<div class="col-3">
				<h3 class="card-title" align="right" style="color:#000">
					<span align="right" style="font-size:14px">Aktual Hi</span><br>
					<span align="right" style="font-size:20px;color:#000">
						<strong><?php echo round($acthib, 2) ?></strong></span><br>
					<span align="right" style="font-size:20px;background:<?php echo bg_grwn($psnhib) ?>;color:<?php echo fn_font($psnhib) ?>">
						<strong><?php echo ribu($psnhib) ?> %<span style="background:<?php echo bg_grwn($psnhib) ?>;color:<?php echo fn_font($psnhib) ?>"> Bgt</span></strong></span>
				</h3>
				<h3 class="card-title" align="right" style="color:#000">
					<span align="right" style="font-size:14px">Aktual sdHi</span><br>
					<span align="right" style="font-size:20px;color:#000">
						<strong><?php echo round($actsdhib, 2) ?></strong></span><br>
					<span align="right" style="font-size:20px;background:<?php echo bg_grwn($psnsdhib) ?>;color:<?php echo fn_font($psnsdhib) ?>">
						<strong><?php echo ribu($psnsdhib) ?> %<span style="background:<?php echo bg_grwn($psnsdhib) ?>;color:<?php echo fn_font($psnsdhib) ?>"> Bgt</span></strong></span>
				</h3>
				<h3 class="card-title" align="right" style="color:#000">
					<span align="right" style="font-size:14px">Aktual sdBi</span><br>
					<span align="right" style="font-size:20px;color:#000">
						<strong><?php echo round($actsdbib, 2) ?></strong></span><br>
					<span align="right" style="font-size:20px;background:<?php echo bg_grwn($psnsdbib) ?>;color:<?php echo fn_font($psnsdbib) ?>">
						<strong><?php echo ribu($psnsdbib) ?> %<span style="background:<?php echo bg_grwn($psnsdbib) ?>;color:<?php echo fn_font($psnsdbib) ?>"> Bgt</span></strong></span>
				</h3>
			</div>

			<div class="col-9 text-center">
				<h6 class="card-title" style="color:#000">
					<?php echo pst_ext($pst_ext) ?> Bi (%)
				</h6>
				<div id="grafik-extraction"></div>
			</div>
		</div>
	</div>


	<div class="card-body pt-0" style="background:#FFF"> <!-- #008B8B -->
		<div class="row">
			<h6 class="card-title text-left" style="color:#000">
				<table style='border-collapse: collapse;' border='0' width="100%">
					<td width="30px"></td>
					<td>
						<span style="margin-left:2px"></span>
						<u>GROWTH <?php echo pst_ext($pst_ext); ?></u>
					</td>
					<td style="width:150px;">
						<a target="_blank" href="<?= $url_pengolahan . ext_link($pst_ext) ?>" class="btn btn-danger">Link Detail</a>
					</td>
				</table>
			</h6>
			<div class="col-3">
				<h3 class="card-title" align="right" style="color:#000">
					<center>
						<span style="font-size:15px;border:#000;color:#000"><?php echo $thn2 ?> vs <?php echo $thn1 ?></span>
						<div class="lingkaran1 text-center" style="background:<?php echo bg_grwn($grwsdhib) ?>;color:<?php echo fn_font($grwsdhib) ?>">
							<br><span style="font-size:30px"><?php echo round($ggrwsdhib, 1) ?>%</span><br>
						</div>
					</center>
					<br><br><br>
					<center>
						<span style="font-size:15px;border:#000;color:#000"><?php echo $thn2 ?> vs <?php echo $thn1 ?></span>
						<div class="lingkaran1 text-center" style="background:<?php echo bg_grwn($grwsdbib) ?>;color:<?php echo fn_font($grwsdbib) ?>">
							<br><span style="font-size:30px"><?php echo round($ggrwsdbib, 1) ?>%</span><br>
						</div>
					</center>
			</div>

			<div class="col-9 text-center">
				<div id="grafik-extraction-bar-bi"></div>
				<div id="grafik-extraction-bar-sd"></div>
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
	if ($pst_ext == 'CPOK') {
		$min = 18;
	} else {
		$min = 3;
	}
	$bgt2 = mysqli_query($conn, "SELECT * FROM db_mill_bgt WHERE tahun='$xthn2' and mill='$pu' and ket='Budget' and id_detail='$pst_ext2' ");
	while ($n = mysqli_fetch_array($bgt2)) {
		$budget2 = $n['budget'];
	}
	$bgt1 = mysqli_query($conn, "SELECT * FROM db_mill_bgt WHERE tahun='$xthn1' and mill='$pu' and ket='Budget' and id_detail='$pst_ext2' ");
	while ($n = mysqli_fetch_array($bgt1)) {
		$budget1 = $n['budget'];
	}


	$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$xthn2' and periode='$xbln2'");
	$pact0 = mysqli_query($conn, "SELECT * FROM db_mill_sistem where tahun='$xthn2' and periode='$xbln2' and " . $mshow . " and ket='Aktual' and id_detail='TOLH' ");
	$pact2 = mysqli_query($conn, "SELECT * FROM db_mill_sistem where tahun='$xthn2' and periode='$xbln2' and " . $mshow . " and ket='Aktual' and id_detail='$pst_ext' ");

	foreach ($result2 as $x2) {
		$tgl = 'tgl' . $x2['tgl'];
		while ($fr = mysqli_fetch_array($fr0)) {
			if ($fr['tgl'] == $x2['tgl']) {
				$ml = $fr['ket'];
			}
		}
		$a = $pact0->num_rows - 1;
		$act0 = 0;
		foreach ($pact0 as $b => $nb0) {
			$act0 += (float)$nb0[$tgl];
			if ($b == $a) {
				$exta = $act0;
			}
		}
		$c = $pact2->num_rows - 1;
		$act2 = 0;
		foreach ($pact2 as $d => $nb2) {
			$act2 += (float)$nb2[$tgl];
			if ($d == $c) {
				$extb = $act2;
			}
		}
		if ($exta == 0 or $extb == 0) {
			$ract = 0;
		} else {
			$ract = ($extb / $exta) * 100;
		}
		if ($ml == '') {
			array_push($data2, array('dtgl' => $x2['tgl'], 'dbgt' => round($budget2, 2), 'dact' => round($ract, 2)));
		}
	}

	$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$xthn1' and periode='$xbln1'");
	$pact0 = mysqli_query($conn, "SELECT * FROM db_mill_sistem where tahun='$xthn1' and periode='$xbln1' and " . $mshow . " and ket='Aktual' and id_detail='TOLH' ");
	$pact2 = mysqli_query($conn, "SELECT * FROM db_mill_sistem where tahun='$xthn1' and periode='$xbln1' and " . $mshow . " and ket='Aktual' and id_detail='$pst_ext' ");

	foreach ($result1 as $x1) {
		$tgl = 'tgl' . $x1['tgl'];
		while ($fr = mysqli_fetch_array($fr0)) {
			if ($fr['tgl'] == $x1['tgl']) {
				$ml = $fr['ket'];
			}
		}

		$a = $pact0->num_rows - 1;
		$act0 = 0;
		foreach ($pact0 as $b => $nb0) {
			$act0 += (float)$nb0[$tgl];
			if ($b == $a) {
				$exta = $act0;
			}
		}
		$c = $pact2->num_rows - 1;
		$act2 = 0;
		foreach ($pact2 as $d => $nb2) {
			$act2 += (float)$nb2[$tgl];
			if ($d == $c) {
				$extb = $act2;
			}
		}
		if ($exta == 0 or $extb == 0) {
			$ract = 0;
		} else {
			$ract = ($extb / $exta) * 100;
		}
		if ($ml == '') {
			array_push($data1, array('dtgl' => $x1['tgl'], 'dbgt' => round($budget1, 2), 'dact' => round($ract, 2)));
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
		var chart = new ApexCharts(document.querySelector("#grafik-extraction"), options);
		chart.render();
		//===================================================
		var options = {
			series: [{
				data: [<?php echo round($actsdhib, 2) . ',' . round($actbitlb, 2) ?>]
			}],
			chart: {
				type: 'bar',
				height: 150,
				toolbar: {
					show: false
				},
			},
			colors: ['#33b2df', '#d4526e', '#f48024'],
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
				categories: ['Bi <?php echo $thn1 ?>', 'Bi <?php echo $thn2 ?>'],
				labels: {
					show: true
				}
			}
		};
		var chart = new ApexCharts(document.querySelector("#grafik-extraction-bar-bi"), options);
		chart.render();
		//===================================================
		var options = {
			series: [{
				data: [<?php echo round($actsdbib, 2) . ',' . round($actsdtib, 2) ?>]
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
				categories: ['Act <?php echo $thn1 ?>', 'Act <?php echo $thn2 ?>'],
				labels: {
					show: true
				}
			}
		};
		var chart = new ApexCharts(document.querySelector("#grafik-extraction-bar-sd"), options);
		chart.render();
		//===================================================
	</script>

<?php } ?>