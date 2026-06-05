<?php include '../../conn.php';
include '../../fungsi.php';
if (isset($_GET['mgn_link'])) {
	$pu = $_GET['pu'];
	$pi = $_GET['pi'];
	$pl = date('d-m-Y', strtotime('-1 day', strtotime($pi)));
	$pst_mgn = $_GET['mgn_link'];

	$ptg1 = (int) date('d', strtotime($pi));
	$ptg2 = (int) date('d', strtotime($pl));
	$bln1 = (int) date('m', strtotime($pi));
	$blkt = (int) date('m', strtotime($pl));
	$thn1 = (int) date('Y', strtotime($pi));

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

	function pst_mgn($cnf4)
	{
		$cnf4 = str_replace('RSTN', 'RESTAN', $cnf4);
		$cnf4 = str_replace('LSPN', 'LUAS DIPANEN', $cnf4);
		$cnf4 = str_replace('HTKS', 'HANCAK TIDAK TUNTAS', $cnf4);
		$cnf4 = str_replace('PUS9', 'PUS. PANEN >9 HARI', $cnf4);
		$cnf4 = str_replace('TKPN', 'TK PANEN', $cnf4);
		$cnf4 = str_replace('OUTP', 'OUTPUT', $cnf4);
		$cnf4 = str_replace('HKEP', 'HKE', $cnf4);
		return $cnf4;
	}

	function pst_kode($cnf4)
	{
		$cnf4 = str_replace('RSTN', 'TON', $cnf4);
		$cnf4 = str_replace('HTKS', 'HA', $cnf4);
		$cnf4 = str_replace('LSPN', 'HA', $cnf4);
		$cnf4 = str_replace('PUS9', 'HA', $cnf4);
		$cnf4 = str_replace('TKPN', 'TK', $cnf4);
		$cnf4 = str_replace('OUTP', 'KG/TK', $cnf4);
		$cnf4 = str_replace('HKEP', '%', $cnf4);
		return $cnf4;
	}

	function mgn_link($cnf4)
	{
		$cnf4 = str_replace('RSTN', 'tbl_restan', $cnf4);
		$cnf4 = str_replace('HTKS', 'tbl_pn_hancak', $cnf4);
		$cnf4 = str_replace('LSPN', 'tbl_pn_luaspanen', $cnf4);
		$cnf4 = str_replace('PUS9', 'tbl_pn_pus', $cnf4);
		$cnf4 = str_replace('TKPN', 'tbl_pn_tkpanen', $cnf4);
		$cnf4 = str_replace('OUTP', 'tbl_pn_putpanen', $cnf4);
		$cnf4 = str_replace('tbl_pn_hkepanen', '%', $cnf4);
		return $cnf4;
	}

	if ($pst_mgn == 'RSTN' || $pst_mgn == 'LSPN' || $pst_mgn == 'PUS9' || $pst_mgn == 'TKPN' || $pst_mgn == 'OUTP' || $pst_mgn == 'HKEP') {
		$tgt_lbl = 'Target';
		$act_lbl = 'Aktual';
	} elseif ($pst_mgn == 'HTKS') {
		$tgt_lbl = 'Rencana';
		$act_lbl = 'Aktual';
	}

	if ($pst_mgn == 'LSPN') {
		$tgt = mysqli_query($conn, "SELECT sum($bi) as tgp FROM db_panen_bln WHERE $eshow and ket='Aktual' and id_detail='LTGP' and tahun='$thn1' ");
		while ($nt1 = mysqli_fetch_array($tgt)) {
			$tgtp = $nt1['tgp'];
		}
	} elseif ($pst_mgn == 'RSTN') {
		$tgtp = 0;
	} elseif ($pst_mgn == 'PUS9') {
		$tgtp = 0;
	} elseif ($pst_mgn == 'TKPN') {
		$tgt = mysqli_query($conn, "SELECT sum($bi) as tgp FROM db_panen_bln WHERE $eshow and id_detail='MHCK' and tahun='$thn1' ");
		while ($nt1 = mysqli_fetch_array($tgt)) {
			$tgtp = $nt1['tgp'];
		}
	} elseif ($pst_mgn == 'HTKS') {
		$tgtp = 0;
	} elseif ($pst_mgn == 'OUTP') {
		$tgt = mysqli_query($conn, "SELECT b1 as tgp FROM db_panen_bln WHERE tahun='$thn1' and estate='$pu' and ket='Target' and id_detail ='TOUP'");
		while ($nt1 = mysqli_fetch_array($tgt)) {
			$tgtp = number_format($nt1['tgp'], 3, ',', '.');
		}
	} elseif ($pst_mgn == 'HKEP') {
		$tgtp = 93;
	}

	if ($pst_mgn == 'OUTP') {  //--------------------------------------------------------------------------------
		$Fatila = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn1' and $eshow and ket='Aktual' and id_detail='PRDT' THEN $sbl ELSE 0 END) AS psbl FROM db_produksi_aktual_bulanan ");
		$Fatilb = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn1' and $eshow and ket='Aktual' and id_detail='HKPN' THEN $sbl ELSE 0 END) AS tsbl FROM db_panen_bln  ");
		while ($r = mysqli_fetch_array($Fatila)) {
			$psbl = $r['psbl'] * 1000;
		}
		while ($r = mysqli_fetch_array($Fatilb)) {
			$tsbl = $r['tsbl'];
		}

		$t1 = mysqli_query($conn, "SELECT sum($ptg1) as Pptg1, sum($ptg2) as Pptg2, sum($tsdhi) as Ptshi FROM 
				db_produksi_aktual_harian where tahun='$thn1' and periode='$bln1' and $eshow and ket='Aktual' and id_detail='PRDT' ");
		while ($r = mysqli_fetch_array($t1)) {
			$Phl = $r['Pptg2'] * 1000;
			$Phi = $r['Pptg1'] * 1000;
			$Ptshi = $r['Ptshi'] * 1000;
		}

		$t2 = mysqli_query($conn, "SELECT sum($ptg1) as Tptg1, sum($ptg2) as Tptg2, sum($tsdhi) as Ttshi FROM 
			db_panen where tahun='$thn1' and periode='$bln1' and $eshow and ket='Aktual' and id_detail='TKPN' ");
		while ($r = mysqli_fetch_array($t2)) {
			$Thi = $r['Tptg1'];
			$Thl = $r['Tptg2'];
			$Ttshi = $r['Ttshi'];
		}
		if ($Phl == 0 or $Thl == 0) {
			$mgnhl_act = 0;
		} else {
			$mgnhl_act = ($Phl / $Thl);
		}
		if ($Phi == 0 or $Thi == 0) {
			$mgnhi_act = 0;
		} else {
			$mgnhi_act = ($Phi / $Thi);
		}
		if ($mgnhi_act == 0 or $mgnhl_act == 0) {
			$hihl = 0;
		} else {
			$hihl = $mgnhi_act - $mgnhl_act;
		}
		if ($Ptshi == 0 or $Ttshi == 0) {
			$mgnsd_act = 0;
		} else {
			$mgnsd_act = ($Ptshi / $Ttshi);
		}
		if (($psbl + $Ptshi) == 0 or ($tsbl + $Ttshi) == 0) {
			$mgnsb_act = 0;
		} else {
			$mgnsb_act = (($psbl + $Ptshi) / ($tsbl + $Ttshi));
		}
	} elseif ($pst_mgn == 'HKEP') {  //----------------------------------------------------------------
		$Fatil = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and  $eshow and ket='Aktual' and id_detail='AKBK' THEN $sbl ELSE 0 END) AS akbl,
						SUM(CASE WHEN tahun='$thn1' and  $eshow and ket='Aktual' and id_detail='ABDB' THEN $sbl ELSE 0 END) AS adbl,
						SUM(CASE WHEN tahun='$thn1' and  $eshow and ket='Aktual' and id_detail='ABTD' THEN $sbl ELSE 0 END) AS atbl																			
                        FROM db_panen_bln  ");
		while ($r = mysqli_fetch_array($Fatil)) {
			$akbl = $r['akbl'];
			$adbl = $r['adbl'];
			$atbl = $r['atbl'];
		}

		$t1 = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and $eshow and ket='Aktual' and id_detail='TKPN' THEN $ptg2 ELSE 0 END) AS thla,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and $eshow and ket='Aktual' and id_detail='TKPN' THEN $ptg1 ELSE 0 END) AS thia,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and $eshow and ket='Aktual' and id_detail='TKPN' THEN $tsdhi ELSE 0 END) AS tsda,						
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and $eshow and ket='Aktual' and id_detail='TKPS' THEN $ptg2 ELSE 0 END) AS thlt,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and $eshow and ket='Aktual' and id_detail='TKPS' THEN $ptg1 ELSE 0 END) AS thit,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and $eshow and ket='Aktual' and id_detail='TKPS' THEN $tsdhi ELSE 0 END) AS tsdt												
                        FROM db_panen  ");
		while ($r = mysqli_fetch_array($t1)) {
			$ahi = $r['thia'];
			$ahl = $r['thla'];
			$ashi = $r['tsda'];
			$thi = $r['thit'];
			$thl = $r['thlt'];
			$tshi = $r['tsdt'];
		}

		if ($ahl == 0 or $thl == 0) {
			$mgnhl_act = 0;
		} else {
			$mgnhl_act = ($ahl / $thl) * 100;
		}
		if ($ahi == 0 or $thi == 0) {
			$mgnhi_act = 0;
		} else {
			$mgnhi_act = ($ahi / $thi) * 100;
		}
		if ($mgnhi_act == 0 or $mgnhl_act == 0) {
			$hihl = 0;
		} else {
			$hihl = $mgnhi_act - $mgnhl_act;
		}
		if ($ashi == 0 or $tshi == 0) {
			$mgnsd_act = 0;
		} else {
			$mgnsd_act = ($ashi / $tshi) * 100;
		}
		if (($akbl + $ashi) == 0 or ($adbl + $atbl + $tshi) == 0) {
			$mgnsb_act = 0;
		} else {
			$mgnsb_act = (($akbl + $ashi) / ($akbl + $adbl + $atbl + $tshi)) * 100;
		}
	} elseif ($pst_mgn == 'HTKS') {  //----------------------------------------------------------------
		$t1 = mysqli_query($conn, "SELECT sum($ptg1) as Pa1, sum($ptg2) as Pa2, sum($tsdhi) as Pa3 FROM 
db_panen where tahun='$thn1' and periode='$bln1' and $eshow and ket='Aktual' and id_detail='HTKS' ");
		while ($r = mysqli_fetch_array($t1)) {
			$mgnhl_act = $r['Pa2'];
			$mgnhi_act = $r['Pa1'];
			$shia = $r['Pa3'];
		}
		if ($mgnhi_act == 0 or $mgnhl_act == 0) {
			$hihl = 0;
		} else {
			$hihl = $mgnhi_act - $mgnhl_act;
		}
		$jshia = 0;
		for ($nsa = 1; $nsa <= $w0; $nsa++) {
			$tgl = 'tgl' . $nsa;
			$bfr0 = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_panen WHERE tahun='$thn1' and periode='$bln1' and $eshow and ket='Aktual' and id_detail='HTKS' ");
			while ($bfr = mysqli_fetch_array($bfr0)) {
				$n0 = $bfr['tgl'];
				if ($n0 == 0) {
					$jshia = $jshia;
				} else {
					$jshia++;
				}
			}
		}
		if ($shia == 0 or $jshia == 0) {
			$mgnsd_act = 0;
		} else {
			$mgnsd_act = $shia / $jshia;
		}
		$bfa2 = mysqli_query($conn, "SELECT sum($sbl) as sbl  FROM db_panen_bln WHERE tahun='$thn1' and $eshow and ket='Aktual' and id_detail='HTKS' ");
		while ($bfr2 = mysqli_fetch_array($bfa2)) {
			if ($bfr2['sbl'] == 0) {
				$sbla = 0;
			} else {
				$sbla = $bfr2['sbl'];
			}
		}
		if ($sbla == 0 or $mgnsd_act == 0) {
			$mgnsb_act = 0;
		} else {
			$mgnsb_act = ($sbla + $mgnsd_act) / $bln1;
		}
	} else {  //----------------------------------------------------------------
		$t1 = mysqli_query($conn, "SELECT sum($ptg1) as Pptg1, sum($ptg2) as Pptg2, sum($tsdhi) as Ptshi FROM 
db_panen where tahun='$thn1' and periode='$bln1' and $eshow and ket='Aktual' and id_detail='$pst_mgn' ");
		while ($r = mysqli_fetch_array($t1)) {
			$mgnhl_act = $r['Pptg2'];
			$mgnhi_act = $r['Pptg1'];
			$nshi = $r['Ptshi'];
		}
		if ($mgnhi_act == 0 or $mgnhl_act == 0) {
			$hihl = 0;
		} else {
			$hihl = $mgnhi_act - $mgnhl_act;
		}
		$jshi = 0;
		for ($ns = 1; $ns <= $w0; $ns++) {
			$tgl = 'tgl' . $ns;
			$bfr0 = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_panen WHERE tahun='$thn1' and periode='$bln1' and $eshow and ket='Aktual' and id_detail='$pst_mgn' ");
			while ($bfr = mysqli_fetch_array($bfr0)) {
				$n0 = $bfr['tgl'];
				if ($n0 == 0) {
					$jshi = $jshi;
				} else {
					$jshi++;
				}
			}
		}
		if ($nshi == 0 or $jshi == 0) {
			$mgnsd_act = 0;
		} else {
			$mgnsd_act = $nshi / $jshi;
		}
		$bfr1 = mysqli_query($conn, "SELECT sum($sbl) as sbl  FROM db_panen_bln WHERE tahun='$thn1' and $eshow and ket='Aktual' and id_detail='$pst_mgn' ");
		while ($bfr2 = mysqli_fetch_array($bfr1)) {
			if ($bfr2['sbl'] == 0) {
				$sbl = 0;
			} else {
				$sbl = $bfr2['sbl'];
			}
		}
		if ($sbl == 0 or $mgnsd_act == 0) {
			$mgnsb_act = 0;
		} else {
			$mgnsb_act = ($sbl + $mgnsd_act) / $bln1;
		}
	}

	if ($mgnhl_act == 0 or $tgtp == 0) {
		$var_mgnhl_act = '';
	} else {
		$var_mgnhl_act = round(($mgnhl_act / $tgtp) * 100, 1);
	}
	if ($mgnhi_act == 0 or $tgtp == 0) {
		$var_mgnhi_act = '';
	} else {
		$var_mgnhi_act = round(($mgnhi_act / $tgtp) * 100, 1);
	}
	if ($mgnhi_act == 0 or $mgnhl_act == 0 or $tgtp == 0) {
		$var_hihl = '';
	} else {
		$var_hihl = round(((($mgnhi_act / $tgtp) * 100) - (($mgnhl_act / $tgtp) * 100)), 1);
	}
	if ($mgnsd_act == 0 or $tgtp == 0) {
		$var_mgnsd_act = '';
	} else {
		$var_mgnsd_act = round(($mgnsd_act / $tgtp) * 100, 1);
	}
	if ($mgnsb_act == 0 or $tgtp == 0) {
		$var_mgnsb_act = '';
	} else {
		$var_mgnsb_act = round(($mgnsb_act / $tgtp) * 100, 1);
	}
	if ($pst_mgn == 'PUS9' or $pst_mgn == 'HTKS' or $pst_mgn == 'RSTN') {
		$clr1 = '#F00';
		$nt1 = '▲';
		$clr2 = '#0F0';
		$nt2 = '▼';
	} else {
		$clr1 = '#0F0';
		$nt1 = '▲';
		$clr2 = '#F00';
		$nt2 = '▼';
	}
	$url_harvesting = 'harvesting_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
	//if(($mgnhi_act-$mgnhl_act)>0){$clr='#0F0';}else{$clr='#F00';}
	//if(($var_mgnhi_act-$var_mgnhl_act)>0){$nt='▲';}elseif(($var_mgnhi_act-$var_mgnhl_act)<0){$nt='▼';}else{$nt='';}
?>
	<div class="card-body pt-0" style="background:#FFF"> <!-- #203764 -->
		<div class="row">
			<div class="col-12">
				<h6 class="card-title">
					<table style='border-collapse: collapse;' border='0' width="100%">
						<td width="30px"></td>
						<td>
							<div>
								<span style="margin-left:2px"></span>
								<u><?php echo pst_mgn($pst_mgn) ?> Bi (<?php echo pst_kode($pst_mgn) ?>)</u>
							</div>
							<div class="mt-3">
								<span class="fw-bold text-dark">diupdate Maks Jam 09:00</span>
							</div>
						</td>
						<td style="width:150px;">
							<?php
							if ($pst_mgn == 'RSTN') {
							?>
								<a target="_blank" href="<?= 'produksi_tbs_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=' . mgn_link($pst_mgn) ?>" class="btn btn-danger">Link Detail</a>
							<?php
							} else { ?>
								<a target="_blank" href="<?= $url_harvesting . mgn_link($pst_mgn) ?>" class="btn btn-danger">Link Detail</a>
							<?php } ?>
						</td>
					</table>
				</h6>
				<div id="grafik-management-panen"></div>
			</div>
		</div>
	</div>

	<div class="card-body pt-0" style="background:#FFF"> <!-- #7030A0 -->
		<div class="row">
			<div class="col-12">
				<h3 class="card-title" align="left">
					<?php if ($pst_mgn == 'OUTP') {
						echo 'Target (' . pst_kode($pst_mgn) . '): ' . round($tgtp, 2);
					} else {
						echo 'Target (' . pst_kode($pst_mgn) . ') : ' . ribu($tgtp);
					} ?>
					<table id="example" class="table table-hover" width="100%">
						<thead class="bg-primary">
							<tr class="text-white bg-primary" style="border: 1px solid black">
								<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Uraian</th>
								<!-- <th style="vertical-align:middle;text-align:center">Sat</th> -->
								<th style="vertical-align:middle;text-align:center">HL</th>
								<th style="vertical-align:middle;text-align:center">Hi</th>
								<th style="vertical-align:middle;text-align:center" colspan="2">Hi-HL</th>
								<th style="vertical-align:middle;text-align:center">sdHi</th>
								<th style="vertical-align:middle;text-align:center">sdBi</th>
							</tr>
						</thead>
						<tbody>
							<td class="td" style="vertical-align:middle;text-align:center">Aktual</td>
							<!-- <td class="td" style="vertical-align:middle;text-align:center"><?php echo pst_kode($pst_mgn) ?></td> -->
							<td class="td" style="vertical-align:middle;text-align:right">
								<?php if ($pst_mgn == 'OUTP') {
									echo ribu($mgnhl_act);
								} else {
									echo ribu($mgnhl_act);
								} ?></td>
							<td class="td" style="vertical-align:middle;text-align:right">
								<?php if ($pst_mgn == 'OUTP') {
									echo ribu($mgnhi_act);
								} else {
									echo ribu($mgnhi_act);
								} ?></td>
							<td class="td" style="vertical-align:middle;text-align:center;color:
							<?php if (($mgnhi_act - $mgnhl_act) > 0) {
								echo $clr1;
							} else {
								echo $clr2;
							} ?>">
								<?php if (($mgnhi_act - $mgnhl_act) > 0) {
									echo $nt1;
								} elseif (($mgnhi_act - $mgnhl_act) < 0) {
									echo $nt2;
								} else {
									echo '';
								} ?></td>
							<td class="td" style="vertical-align:middle;text-align:right">
								<?php if ($pst_mgn == 'OUTP') {
									echo ribu($mgnhi_act - $mgnhl_act);
								} else {
									echo ribu($mgnhi_act - $mgnhl_act);
								} ?></td>
							<td class="td" style="vertical-align:middle;text-align:right">
								<?php if ($pst_mgn == 'OUTP') {
									echo ribu($mgnsd_act);
								} else {
									echo ribu($mgnsd_act);
								} ?></td>
							<td class="td" style="vertical-align:middle;text-align:right">
								<?php if ($pst_mgn == 'OUTP') {
									echo ribu($mgnsb_act);
								} else {
									echo ribu($mgnsb_act);
								} ?></td>
							<tr>
								<td class="td" style="vertical-align:middle;text-align:center">Ach</td>
								<!-- <td class="td" style="vertical-align:middle;text-align:center">%</td> -->
								<td class="td" style="vertical-align:middle;text-align:right;background:<?php echo bg_grwn($var_mgnhl_act) ?>;color:<?php echo fn_font($var_mgnhl_act) ?>">
									<?php echo $var_mgnhl_act; ?></td>
								<td class="td" style="vertical-align:middle;text-align:right;background:<?php echo bg_grwn($var_mgnhi_act) ?>;color:<?php echo fn_font($var_mgnhi_act) ?>">
									<?php echo $var_mgnhi_act ?></td>
								<td class="td" style="vertical-align:middle;text-align:center;color:
								<?php if (($var_mgnhi_act - $var_mgnhl_act) > 0) {
									echo $clr1;
								} else {
									echo $clr2;
								} ?>">
									<?php if (($var_mgnhi_act - $var_mgnhl_act) > 0) {
										echo $nt1;
									} elseif (($var_mgnhi_act - $var_mgnhl_act) < 0) {
										echo $nt2;
									} else {
										echo '';
									} ?></td>
								<td class="td" style="vertical-align:middle;text-align:right"><?php echo $var_hihl ?></td>
								<td class="td" style="vertical-align:middle;text-align:right;background:<?php echo bg_grwn($var_mgnsd_act) ?>;color:<?php echo fn_font($var_mgnsd_act) ?>">
									<?php echo $var_mgnsd_act ?></td>
								<td class="td" style="vertical-align:middle;text-align:right;background:<?php echo bg_grwn($var_mgnsb_act) ?>;color:<?php echo fn_font($var_mgnsb_act) ?>">
									<?php echo $var_mgnsb_act ?></td>
							</tr>
						</tbody>
					</table>
			</div>
		</div>
	</div>

	<?php
	$tgl_mulai2 = date('d-m-Y', strtotime('-31 day', strtotime($pi)));
	$tgl_akhir2 = date('t-m-Y', strtotime($tgl_mulai2));
	$tgl_mulai1 = date('01-m-Y', strtotime($pi));
	$tgl_akhir1 = date('d-m-Y', strtotime($pi));
	$xbln1 = (int) date('m', strtotime($tgl_mulai1));
	$xbln2 = (int) date('m', strtotime($tgl_mulai2));
	$xthn1 = (int) date('Y', strtotime($tgl_mulai1));
	$xthn2 = (int) date('Y', strtotime($tgl_mulai2));
	$ybln1 = 'b' . $xbln1;
	$ybln2 = 'b' . $xbln2;

	// $tgl_mulai2 = date('d-m-Y', strtotime('-31 day', strtotime($pi)));
	// $tgl_akhir2 = date('t-m-Y', strtotime($tgl_mulai2));
	// $tgl_mulai1 = date('01-m-Y', strtotime($pi));
	// $tgl_akhir1 = date('d-m-Y', strtotime($pi));
	// $xbln1 = (int) date('m', strtotime($tgl_mulai1));
	// $xbln2 = (int) date('m', strtotime($tgl_mulai2));
	// $xthn1 = (int) date('Y', strtotime($tgl_mulai1));
	// $xthn2 = (int) date('T', strtotime($tgl_mulai2));
	// $ybln1 = 'b' . $xbln1;
	// $ybln2 = 'b' . $xbln2;
	// if (substr(substr($tgl_mulai1, 3, 2), 0, 1) == 0) {
	// 	$xbln1 = substr(substr($tgl_mulai1, 3, 2), 1);
	// } else {
	// 	$xbln1 = substr($tgl_mulai1, 3, 2);
	// }
	// if (substr(substr($tgl_mulai2, 3, 2), 0, 1) == 0) {
	// 	$xbln2 = substr(substr($tgl_mulai2, 3, 2), 1);
	// } else {
	// 	$xbln2 = substr($tgl_mulai2, 3, 2);
	// }
	// $xthn1 = substr($tgl_mulai1, 6, 4);
	// $xthn2 = substr($tgl_mulai2, 6, 4);
	for ($ms2 = substr($tgl_mulai2, 0, 2); $ms2 <= substr($tgl_akhir2, 0, 2); $ms2++) {
		$fr2 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$xthn2' and periode='$xbln2' and tgl='$ms2' and ket<>'M' and ket<>'L' ");
		while ($f2 = mysqli_fetch_array($fr2)) {
			$result2[] = $f2;
		}
	}
	// var_dump(substr($tgl_akhir1, 0, 2));
	for ($ms1 = substr($tgl_mulai1, 0, 2); $ms1 <= substr($tgl_akhir1, 0, 2); $ms1++) {
		$fr1 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$xthn1' and periode='$xbln1' and tgl='$ms1' and ket<>'M' and ket<>'L' ");
		while ($f1 = mysqli_fetch_array($fr1)) {
			$result1[] = $f1;
		}
	}

	$data1 = array();
	$data2 = array();

	if ($pst_mgn == 'OUTP') {
		$ac5a = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$xthn2' and periode='$xbln2' and " . $eshow . " and ket='Aktual' and id_detail='PRDT'");
		$ac5b = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$xthn2' and periode='$xbln2' and " . $eshow . " and ket='Aktual' and id_detail='TKPN'");
	} elseif ($pst_mgn == 'HKEP') {
		$ac5 = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$xthn2' and periode='$xbln2' and " . $eshow . " and ket='Aktual' and id_detail in ('TKPN','TKPS')");
	} elseif ($pst_mgn == 'HTKS') {
		$ac5 = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$xthn2' and periode='$xbln2' and " . $eshow . " and ket='Aktual' and id_detail in ('RNPN','LSPN')");
	} else {
		$ac5 = mysqli_query($conn, "SELECT * FROM db_panen WHERE tahun='$xthn2' and periode='$xbln2' and " . $eshow . " and ket='Aktual' and id_detail='$pst_mgn' ");
	}
	$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$xthn2' and periode='$xbln2'");
	foreach ($result2 as $x2) {
		$tgl = 'tgl' . $x2['tgl'];
		//for($ms=1; $ms<=$w0;$ms++){ $tgl = 'tgl'.$ms;

		while ($fr = mysqli_fetch_array($fr0)) {
			if ($fr['tgl'] == $x2['tgl']) {
				$ml = $fr['ket'];
			}
		}
		if ($pst_mgn == 'OUTP') {
			$a = $ac5a->num_rows - 1;
			$tkact = 0;
			foreach ($ac5a as $b => $r) {
				$tkact += (float)$r[$tgl];
				if ($b == $a) {
					$prd = $tkact * 1000;
				}
			}
			$c = $ac5b->num_rows - 1;
			$tktsd = 0;
			foreach ($ac5b as $d => $r) {
				$tktsd += (float)$r[$tgl];
				if ($d == $c) {
					$tka = $tktsd * 1000;
				}
			}

			if ($prd > 0 and $tka > 0) {
				$act = ($prd / $tka);
			} else {
				$act = 0;
			}
		} elseif ($pst_mgn == 'HKEP') {
			$a = $ac5->num_rows - 1;
			$tkact = 0;
			$tktsd = 0;
			foreach ($ac5 as $b => $r) {
				if ($r['id_detail'] == 'TKPN') {
					$tkact += (float)$r[$tgl];
				} elseif ($r['id_detail'] == 'TKPS') {
					$tktsd += (float)$r[$tgl];
				}
				if ($b == $a) {
					if ($tkact > 0 or $tktsd > 0) {
						$act = ($tkact / $tktsd) * 100;
					} else {
						$act = 0;
					}
				}
			}
		} elseif ($pst_mgn == 'HTKS') {
			$a = $ac5->num_rows - 1;
			$rp = 0;
			$pn = 0;
			foreach ($ac5 as $b => $r) {
				if ($r['id_detail'] == 'RNPN') {
					$rp += (float)$r[$tgl];
				} elseif ($r['id_detail'] == 'LSPN') {
					$pn += (float)$r[$tgl];
				}
				if ($b == $a) {
					$rpn = round($rp);
					$pnn = round($pn, 0);
				}
			}

			if ($rpn == 0 or $pnn == 0 or $pnn > $rpn) {
				$act = 0;
			} else {
				$act = $rpn - $pnn;
			}
		} else {
			$a = $ac5->num_rows - 1;
			$act5 = 0;
			foreach ($ac5 as $b => $r) {
				$act5 += (float)$r[$tgl];
				if ($b == $a) {
					$act = $act5;
				}
			}
		}
		if ($pst_mgn == 'OUTP' or $pst_mgn == 'HKEP') {
			$tgtp = round($tgtp, 2);
			$act = round($act, 2);
		} else {
			$tgtp = round($tgtp, 0);
			$act = round($act, 0);
		}
		if ($ml == '') {
			array_push($data2, array('dtgl' => $x2['tgl'], 'dbgt' => $tgtp, 'dact' => $act));
		}
	}

	$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$xthn1' and periode='$xbln1'");
	if ($pst_mgn == 'OUTP') {
		$ac5a = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where tahun='$xthn1' and periode='$xbln1' and " . $eshow . " and ket='Aktual' and id_detail='PRDT'");
		$ac5b = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$xthn1' and periode='$xbln1' and " . $eshow . " and ket='Aktual' and id_detail='TKPN'");
	} elseif ($pst_mgn == 'HKEP') {
		$aca5 = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$xthn1' and periode='$xbln1' and " . $eshow . " and ket='Aktual' and id_detail in ('TKPN','TKPS')");
	} elseif ($pst_mgn == 'HTKS') {
		$acb5 = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$xthn1' and periode='$xbln1' and " . $eshow . " and ket='Aktual' and id_detail in ('RNPN','LSPN')");
	} else {
		$acc5 = mysqli_query($conn, "SELECT * FROM db_panen WHERE tahun='$xthn1' and periode='$xbln1' and $eshow and ket='Aktual' and id_detail='$pst_mgn' ");
	}


	foreach ($result1 as $x1) {
		$tgl = 'tgl' . $x1['tgl'];
		//for($ms=1; $ms<=$w0;$ms++){ $tgl = 'tgl'.$ms;

		while ($fr = mysqli_fetch_array($fr0)) {
			if ($fr['tgl'] == $x1['tgl']) {
				$ml = $fr['ket'];
			}
		}
		if ($pst_mgn == 'OUTP') {
			$a = $ac5a->num_rows - 1;
			$tkact = 0;
			foreach ($ac5a as $b => $r) {
				$tkact += (float)$r[$tgl];
				if ($b == $a) {
					$prd = $tkact * 1000;
				}
			}
			$c = $ac5b->num_rows - 1;
			$tktsd = 0;
			foreach ($ac5b as $d => $r) {
				$tktsd += (float)$r[$tgl];
				if ($d == $c) {
					$tka = $tktsd * 1000;
				}
			}
			if ($prd > 0 and $tka > 0) {
				$act = ($prd / $tka);
			} else {
				$act = 0;
			}
		} elseif ($pst_mgn == 'HKEP') {
			$a = $aca5->num_rows - 1;
			$tkact = 0;
			$tktsd = 0;
			foreach ($aca5 as $b => $r) {
				if ($r['id_detail'] == 'TKPN') {
					$tkact += (float)$r[$tgl];
				} elseif ($r['id_detail'] == 'TKPS') {
					$tktsd += (float)$r[$tgl];
				}
				if ($b == $a) {
					if ($tkact > 0 or $tktsd > 0) {
						$act = ($tkact / $tktsd) * 100;
					} else {
						$act = 0;
					}
				}
			}
		} elseif ($pst_mgn == 'HTKS') {
			$a = $acb5->num_rows - 1;
			$rp = 0;
			$pn = 0;
			foreach ($acb5 as $b => $r) {
				if ($r['id_detail'] == 'RNPN') {
					$rp += (float)$r[$tgl];
				} elseif ($r['id_detail'] == 'LSPN') {
					$pn += (float)$r[$tgl];
				}
				if ($b == $a) {
					$rpn = round($rp);
					$pnn = round($pn, 0);
				}
			}
			if ($rpn == 0 or $pnn == 0 or $pnn > $rpn) {
				$act = 0;
			} else {
				$act = $rpn - $pnn;
			}
		} else {
			$i = $acc5->num_rows - 1;
			$act5 = 0;
			foreach ($acc5 as $j => $r) {
				$act5 += $r[$tgl];
				if ($j == $i) {
					$act = $act5;
				}
			}
		}
		if ($pst_mgn == 'OUTP' or $pst_mgn == 'HKEP') {
			$tgtp = round($tgtp, 2);
			$act = round($act, 2);
		} else {
			$tgtp = round($tgtp, 0);
			$act = round($act, 0);
		}
		if ($ml == '') {
			array_push($data1, array('dtgl' => $x1['tgl'], 'dbgt' => $tgtp, 'dact' => $act));
		}
	}
	?>
	<script>
		var options = {
			series: [{
				name: ' <?php echo $tgt_lbl ?>',
				data: [<?php foreach ($data2 as $key => $v2) {
							echo $v2['dbgt'] . ',';
						}
						foreach ($data1 as $key => $v1) {
							echo $v1['dbgt'] . ',';
						} ?>],
			}, {
				name: ' <?php echo $act_lbl ?>',
				data: [<?php foreach ($data2 as $key => $v2) {
							echo $v2['dact'] . ',';
						}
						foreach ($data1 as $key => $v1) {
							echo $v1['dact'] . ',';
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
									echo $v2['dtgl'] . ',';
								}
								foreach ($data1 as $key => $v1) {
									echo $v1['dtgl'] . ',';
								} ?>]
			},
			tooltip: {
				x: {
					format: 'dd'
				},
			},
		};
		var chart = new ApexCharts(document.querySelector("#grafik-management-panen"), options);
		chart.render();
	</script>
<?php } ?>