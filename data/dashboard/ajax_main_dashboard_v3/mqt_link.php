<?php include '../../conn.php';
include '../../fungsi.php';
if (isset($_GET['mqt_link'])) {
	$pu = $_GET["pu"];
	$pi = $_GET["pi"];
	$pl = date("d-m-Y", strtotime('-1 day', strtotime($pi)));
	$pst_mqt = $_GET["mqt_link"];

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
	$mill = msum($pu);

	function pst_mqt($cnf6)
	{
		$cnf6 = str_replace("UTLI", "UTILITAS", $cnf6);
		$cnf6 = str_replace("TPHI", "THROUGHPUT", $cnf6);
		$cnf6 = str_replace("CITT", "OIL LOSSES", $cnf6);
		$cnf6 = str_replace("KITT", "KERNEL LOSSES", $cnf6);
		$cnf6 = str_replace("CPIF", "FFA", $cnf6);
		$cnf6 = str_replace("RSOL", "RESTAN OLAH", $cnf6);
		return $cnf6;
	}
	function mqt_link($cnf6)
	{
		$cnf6 = str_replace("UTLI", "tbl_mill_process", $cnf6);
		$cnf6 = str_replace("TPHI", "tbl_mill_process", $cnf6);
		$cnf6 = str_replace("CITT", "tbl_mill_cpolosess", $cnf6);
		$cnf6 = str_replace("KITT", "tbl_mill_kerlosess", $cnf6);
		$cnf6 = str_replace("CPIF", "tbl_mill_ffa", $cnf6);
		$cnf6 = str_replace("RSOL", "mill_process1", $cnf6);
		return $cnf6;
	}

	if ($pst_mqt == 'CITT') {
		$fn = 2;
		$pst_mqt2 = 'CDTT';
		$pst_mqt3 = 'CBTT';
	} elseif ($pst_mqt == 'KITT') {
		$fn = 2;
		$pst_mqt2 = 'KDTT';
		$pst_mqt3 = 'KBTT';
	} elseif ($pst_mqt == 'CPIF') {
		$fn = 2;
		$pst_mqt2 = 'CPDF';
		$pst_mqt3 = 'CPSF';
	} elseif ($pst_mqt == 'UTLI') {
		$fn = 2;
		$pst_mqt2 = 'UTLD';
		$pst_mqt3 = 'UTLB';
	} elseif ($pst_mqt == 'TPHI') {
		$fn = 0;
		$pst_mqt2 = 'TPHD';
		$pst_mqt3 = 'TPHB';
	} elseif ($pst_mqt == 'RSOL') {
		$fn = 0;
		$pst_mqt2 = 'RSOL';
		$pst_mqt3 = 'RSOL';
	}

	if (substr($pu, 3, 1) == 'M') {
		$db_mill = 'db_mill_sistem';
		$wm = " mill='$mill' ";
	} else {
		$db_mill = 'db_mill_sistem';
		$wm = " mill='$pu' ";
	}

	$tgt1 = mysqli_query($conn, "SELECT * FROM db_mill_bgt WHERE tahun='$thn1' and mill='$pu' and ket='Budget' and id_detail='TPHA' ");
	$tgt2 = mysqli_query($conn, "SELECT * FROM db_mill_bgt WHERE tahun='$thn1' and mill='$pu' and ket='Budget' and id_detail='TPHT' ");
	if ($pst_mqt == 'CITT') {
		$mqthl_bgt = $mqthi_bgt = $mqtsd_bgt = $mqtsb_bgt = '1.3';
		$km = 2; //OIL LOSSES
	} elseif ($pst_mqt == 'KITT') {
		$mqthl_bgt = $mqthi_bgt = $mqtsd_bgt = $mqtsb_bgt = '0.24';
		$km = 2; //KERNEL LOSSES
	} elseif ($pst_mqt == 'CPIF') {
		$mqthl_bgt = $mqthi_bgt = $mqtsd_bgt = $mqtsb_bgt = '3.5';
		$km = 2; //FFA
	} elseif ($pst_mqt == 'UTLI') {
		$km = 2; //UTILITAS

		while ($r = mysqli_fetch_array($tgt1)) {
			$tphutl = $r['budget'];
		}
		$ary2 = mysqli_query($conn, "SELECT 
					SUM(CASE WHEN tahun='$thn1' and  periode='$bln1' and " . $mill . " and ket='Aktual' and id_detail='TOLH' THEN $ptg2 ELSE 0 END) AS tolhhl,
					SUM(CASE WHEN tahun='$thn1' and  periode='$bln1' and " . $mill . " and ket='Aktual' and id_detail='TOLH' THEN $ptg1 ELSE 0 END) AS tolhhi,					
					SUM(CASE WHEN tahun='$thn1' and  periode='$bln1' and " . $mill . " and ket='Aktual' and id_detail='TOLH' THEN $tsdhi ELSE 0 END) AS tolhsd,
					SUM(CASE WHEN tahun='$thn1' and  periode='$bln1' and " . $mill . " and ket='Aktual' and id_detail='HROL' THEN $ptg2 ELSE 0 END) AS hrolhl,
					SUM(CASE WHEN tahun='$thn1' and  periode='$bln1' and " . $mill . " and ket='Aktual' and id_detail='HROL' THEN $ptg1 ELSE 0 END) AS hrolhi,					
					SUM(CASE WHEN tahun='$thn1' and  periode='$bln1' and " . $mill . " and ket='Aktual' and id_detail='HROL' THEN $tsdhi ELSE 0 END) AS hrolsd FROM db_mill_sistem ");
		while ($r = mysqli_fetch_array($ary2)) {
			$tolhhl = $r['tolhhl'];
			$tolhhi = $r['tolhhi'];
			$tolhsd = $r['tolhsd'];
			$hrolhl = $r['hrolhl'];
			$hrolhi = $r['hrolhi'];
			$hrolsd = $r['hrolsd'];
		}

		$dsl = mysqli_query($conn, "SELECT 
											SUM(CASE WHEN tahun='$thn1' and " . $mill . " and ket='Aktual' and id_detail='TOLH' THEN $sbl ELSE 0 END) AS tolhsl,					
											SUM(CASE WHEN tahun='$thn1' and " . $mill . " and ket='Aktual' and id_detail='HROL' THEN $sbl ELSE 0 END) AS hrolsl FROM db_mill_bln  ");
		while ($r = mysqli_fetch_array($ary2)) {
			$tolhsl = $r['tolhsl'];
			$hrolsl = $r['hrolsl'];
		}

		if (substr($pu, 0, 3) == 'BGA' or substr($pu, 0, 3) == 'REG' or substr($pu, 0, 3) == 'Are' or substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
			$hrt = hol_mill($pu);
		} else {
			$hrt = 1;
		}
		$mqthl_bgt = ($tolhhl / (20 * $tphutl * $hrolhl)) * 100;
		$mqthi_bgt = ($tolhhi / (20 * $tphutl * $hrolhi)) * 100;
		$mqtsd_bgt = ($tolhsd / (20 * $tphutl * $hrolsd)) * 100;
		$mqtsb_bgt = (($tolhsl + $tolhsd) / (20 * $tphutl * ($hrolsl + $hrolsd))) * 100;
	} elseif ($pst_mqt == 'TPHI') {
		$km = 2; //THROUGHPUT

		while ($r = mysqli_fetch_array($tgt2)) {
			$mqthl_bgt = $mqthi_bgt = $mqtsd_bgt = $mqtsb_bgt = $r['budget'];
		}
	} elseif ($pst_mqt == 'RSOL') {
		$mqthl_bgt = $mqthi_bgt = $mqtsd_bgt = $mqtsb_bgt == 0;
		$km = 0;
	} //RESTAN OLAH


	$bgt = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and mill='$mill' and ket='Budget' and id_detail='TPHT' THEN budget ELSE 0 END) AS tpht,
						SUM(CASE WHEN tahun='$thn1' and mill='$mill' and ket='Budget' and id_detail='TPHA' THEN budget ELSE 0 END) AS tpha				
                                     FROM db_mill_bgt  ");
	while ($r = mysqli_fetch_array($bgt)) {
		$tpht = $r['tpht'];
		$tpha = $r['tpha'];
	}

	if ($pst_mqt == 'RSOL') {
		$t1 = mysqli_query($conn, "SELECT sum($ptg1) as ptg1, sum($ptg2) as ptg2, sum($tsdhi) as tshi FROM 
	db_mill where tahun='$thn1' and  periode='$bln1' and " . $mill . " and ket='Aktual' and id_detail='RSOL' ");
		while ($r = mysqli_fetch_array($t1)) {
			$rstnhi = $r['ptg1'];
			$rstnhl = $r['ptg2'];
			$nshi = $r['tshi'];
		}
		$jshi = 0;
		$bfr0 = mysqli_query($conn, "SELECT * FROM db_mill_sistem WHERE tahun='$thn1' and periode='$bln1' and " . $mill . " and ket='Aktual' and id_detail='RSOL' ");
		for ($ns = 1; $ns <= $w0; $ns++) {
			$tgl = 'tgl' . $ns;
			// $b = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_mill_sistem WHERE tahun='$thn1' and periode='$bln1' and " . $mill . " and ket='Aktual' and id_detail='RSOL' ");
			$a = $bfr0->num_rows - 1;
			$n0 = 0;
			foreach ($bfr0 as $b => $r) {
				$n0 += (float)$r[$tgl];
				if ($b == $a) {
					$x = $n0;
					if ($x == 0) {
						$jshi = $jshi;
					} else {
						$jshi++;
					}
				}
			}
			// while ($r1 = mysqli_fetch_array($b)) {
			// 	$n0 = $r1['tgl'];
			// 	if ($n0 == 0) {
			// 		$jshi = $jshi;
			// 	} else {
			// 		$jshi++;
			// 	}
			// }
		}
		if ($nshi == 0 or $jshi == 0) {
			$rstnsd = 0;
		} else {
			$rstnsd = $nshi / $jshi;
		}

		$b1 = mysqli_query($conn, "SELECT sum($sbl) as sbl FROM db_mill_bln WHERE tahun='$thn1' and " . $mill . " and ket='Aktual' and id_detail='RSOL' ");
		while ($r2 = mysqli_fetch_array($b1)) {
			if ($r2['sbl'] == 0) {
				$rstnsl = 0;
			} else {
				$rstnsl = $r2['sbl'];
			}
		}
		if (($rstnsd + $rstnsl) == 0) {
			$rstnsb = 0;
		} else {
			$rstnsb = ($rstnsl + $rstnsd) / $bln1;
		}
	} else {
		$ary2 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and  periode='$bln1' and " . $wm . " and ket='Aktual' and id_detail='$pst_mqt' THEN $ptg2 ELSE 0 END) AS millhl,
SUM(CASE WHEN tahun='$thn1' and  periode='$bln1' and " . $wm . " and ket='Aktual' and id_detail='$pst_mqt' THEN $ptg1 ELSE 0 END) AS millhi,					
SUM(CASE WHEN tahun='$thn1' and  periode='$bln1' and " . $wm . " and ket='Aktual' and id_detail='$pst_mqt2' THEN $ptg1 ELSE 0 END) AS millsd,
SUM(CASE WHEN tahun='$thn1' and  periode='$bln1' and " . $wm . " and ket='Aktual' and id_detail='$pst_mqt3' THEN $ptg1 ELSE 0 END) AS millsb FROM $db_mill ");
		while ($r = mysqli_fetch_array($ary2)) {
			$millhl = $r['millhl'];
			$millhi = $r['millhi'];
			$millsd = $r['millsd'];
			$millsb = $r['millsb'];
		}
	} //end RSTN

	//===============================================
	if ($pst_mqt == 'RSOL') {
		$mqthl_act = $rstnhl;
		$mqthi_act = $rstnhi;
		$mqtsd_act = $rstnsd;
		$mqtsb_act = $rstnsb;
	} else {
		$mqthl_act = $millhl;
		$mqthi_act = $millhi;
		$mqtsd_act = $millsd;
		$mqtsb_act = $millsb;
	}


	if ($mqthl_act == 0 or $mqthl_bgt == 0) {
		$var_mqthl_act = '';
	} else {
		$var_mqthl_act = round(($mqthl_act / $mqthl_bgt) * 100, 1);
	}
	if ($mqthi_act == 0 or $mqthi_bgt == 0) {
		$var_mqthi_act = '';
	} else {
		$var_mqthi_act = round(($mqthi_act / $mqthi_bgt) * 100, 1);
	}
	if ($mqthi_act == 0 or $mqthl_act == 0 or $mqthi_bgt == 0) {
		$var_hihl = '';
	} else {
		$var_hihl = round(((($mqthi_act / $mqthi_bgt) * 100) - (($mqthl_act / $mqthl_bgt) * 100)), 1);
	}
	if ($mqtsd_act == 0 or $mqtsd_bgt == 0) {
		$var_mqtsd_act = '';
	} else {
		$var_mqtsd_act = round(($mqtsd_act / $mqtsd_bgt) * 100, 1);
	}
	if ($mqtsb_act == 0 or $mqtsb_bgt == 0) {
		$var_mqtsb_act = '';
	} else {
		$var_mqtsb_act = round(($mqtsb_act / $mqtsb_bgt) * 100, 1);
	}
	if ($pst_mqt == 'UTLI' or $pst_mqt == 'TPHI') {
		$clr1 = '#0F0';
		$nt1 = '▲';
		$clr2 = '#F00';
		$nt2 = '▼';
	} else {
		$clr1 = '#F00';
		$nt1 = '▲';
		$clr2 = '#0F0';
		$nt2 = '▼';
	}
	$url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
	//if($mqthl_act>$tgtp){$fndhl = '#FFF'; $wrnhl = '#F00';}elseif($mqthl_act>0 and $mqthl_act<=$tgtp){$fndhl = '#000'; $wrnhl = '#0F0';}else{$fndhl = '#fff'; $wrnhl = '';}
	//if($mqthi_act>$tgtp){$fndhi = '#FFF'; $wrnhi = '#F00';}elseif($mqthi_act>0 and $mqthi_act<=$tgtp){$fndhi = '#000'; $wrnhi = '#0F0';}else{$fndhi = '#fff'; $wrnhi = '';}
	//if($mqtsd_act>$tgtp){$fndsd = '#FFF'; $wrnsd = '#F00';}elseif($mqtsd_act>0 and $mqtsd_act<=$tgtp){$fndsd = '#000'; $wrnsd = '#0F0';}else{$fndsd = '#fff'; $wrnsd = '';}
	//if($mqtsb_act>$tgtp){$fndsb = '#FFF'; $wrnsb = '#F00';}elseif($mqtsb_act>0 and $mqtsb_act<=$tgtp){$fndsb = '#000'; $wrnsb = '#0F0';}else{$fndsb = '#fff'; $wrnsb = '';}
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
								<u><?php echo pst_mqt($pst_mqt) ?> Bi</u>
							</div>
							<div class="mt-3">
								<span class="fw-bold text-dark">diupdate Maks Jam 10:00</span>
							</div>
						</td>
						<td style="width:150px;">
							<a target="_blank" href="<?= $url_pengolahan . mqt_link($pst_mqt) ?>" class="btn btn-danger">Link Detail</a>
						</td>
					</table>
				</h6>
				<div id="grafik-mill-quality"></div>
			</div>
		</div>
	</div>

	<div class="card-body pt-0" style="background:#FFF"> <!-- #7030A0 -->
		<div class="row">
			<div class="col-12">
				<h3 class="card-title" align="left">
					<?php echo "Target : " . round($mqthi_bgt, 2); ?>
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
							<!-- <td class="td" style="vertical-align:middle;text-align:center">%</td> -->
							<td class="td" style="vertical-align:middle;text-align:right;background:<?php echo $wnrhl ?>;color:<?php echo $fndhl ?>">
								<?php if ($pst_mqt == 'RSOL') {
									echo ribu($mqthl_act);
								} else {
									echo round($mqthl_act, 2);
								} ?></td>
							<td class="td" style="vertical-align:middle;text-align:right;background:<?php echo $wnrhi ?>;color:<?php echo $fndhi ?>">
								<?php if ($pst_mqt == 'RSOL') {
									echo ribu($mqthi_act);
								} else {
									echo round($mqthi_act, 2);
								} ?></td>
							<td class="td" style="vertical-align:middle;text-align:center;color:<?php if (($mqthi_act - $mqthl_act) > 0) {
																									echo $clr1;
																								} else {
																									echo $clr2;
																								} ?>">
								<?php if (($mqthi_act - $mqthl_act) > 0) {
									echo $nt1;
								} elseif (($mqthi_act - $mqthl_act) < 0) {
									echo $nt2;
								} else {
									echo '';
								} ?></td>
							<td class="td" style="vertical-align:middle;text-align:right">
								<?php if ($pst_mqt == 'RSOL') {
									echo ribu($mqthi_act - $mqthl_act);
								} else {
									echo round($mqthi_act - $mqthl_act, 2);
								} ?></td>
							<td class="td" style="vertical-align:middle;text-align:right;background:<?php echo $wnrsd ?>;color:<?php echo $fndsd ?>">
								<?php if ($pst_mqt == 'RSOL') {
									echo ribu($mqtsd_act);
								} else {
									echo round($mqtsd_act, 2);
								} ?></td>
							<td class="td" style="vertical-align:middle;text-align:right;background:<?php echo $wnrsb ?>;color:<?php echo $fndsb ?>">
								<?php if ($pst_mqt == 'RSOL') {
									echo ribu($mqtsb_act);
								} else {
									echo round($mqtsb_act, 2);
								} ?></td>
							<tr>
								<td class="td" style="vertical-align:middle;text-align:center">Ach</td>
								<!-- <td class="td" style="vertical-align:middle;text-align:center">%</td> -->
								<td class="td" style="vertical-align:middle;text-align:right;
background:<?php if ($pst_mqt == 'UTLI' or $pst_mqt == 'TPHI' or $pst_mqt == 'RSOL') {
				echo bg_grwn($var_mqthl_act);
			} else {
				echo bg_grwn_min($var_mqthl_act);
			} ?>;
color:<?php if ($pst_mqt == 'UTLI' or $pst_mqt == 'TPHI' or $pst_mqt == 'RSOL') {
			echo fn_font($var_mqthl_act);
		} else {
			echo fn_font_min($var_mqthl_act);
		} ?>">
									<?php echo $var_mqthl_act; ?></td>
								<td class="td" style="vertical-align:middle;text-align:right;
background:<?php if ($pst_mqt == 'UTLI' or $pst_mqt == 'TPHI' or $pst_mqt == 'RSOL') {
				echo bg_grwn($var_mqthi_act);
			} else {
				echo bg_grwn_min($var_mqthi_act);
			} ?>;
color:<?php if ($pst_mqt == 'UTLI' or $pst_mqt == 'TPHI' or $pst_mqt == 'RSOL') {
			echo fn_font($var_mqthi_act);
		} else {
			echo fn_font_min($var_mqthi_act);
		} ?>">
									<?php echo $var_mqthi_act ?></td>
								<td class="td" style="vertical-align:middle;text-align:center;color:<?php if (($var_mqthi_act - $var_mqthl_act) > 0) {
																										echo $clr1;
																									} else {
																										echo $clr2;
																									} ?>">
									<?php if (($var_mqthi_act - $var_mqthl_act) > 0) {
										echo $nt1;
									} elseif (($var_mqthi_act - $var_mqthl_act) < 0) {
										echo $nt2;
									} else {
										echo '';
									} ?></td>
								<td class="td" style="vertical-align:middle;text-align:right"><?php echo $var_hihl ?></td>
								<td class="td" style="vertical-align:middle;text-align:right;
background:<?php if ($pst_mqt == 'UTLI' or $pst_mqt == 'TPHI' or $pst_mqt == 'RSOL') {
				echo bg_grwn($var_mqtsd_act);
			} else {
				echo bg_grwn_min($var_mqtsd_act);
			} ?>;
color:<?php if ($pst_mqt == 'UTLI' or $pst_mqt == 'TPHI' or $pst_mqt == 'RSOL') {
			echo fn_font($var_mqtsd_act);
		} else {
			echo fn_font_min($var_mqtsd_act);
		} ?>">
									<?php echo $var_mqtsd_act ?></td>
								<td class="td" style="vertical-align:middle;text-align:right;
background:<?php if ($pst_mqt == 'UTLI' or $pst_mqt == 'TPHI' or $pst_mqt == 'RSOL') {
				echo bg_grwn($var_mqtsb_act);
			} else {
				echo bg_grwn_min($var_mqtsb_act);
			} ?>;
color:<?php if ($pst_mqt == 'UTLI' or $pst_mqt == 'TPHI' or $pst_mqt == 'RSOL') {
			echo fn_font($var_mqtsb_act);
		} else {
			echo fn_font_min($var_mqtsb_act);
		} ?>">
									<?php echo $var_mqtsb_act ?></td>
							</tr>
						</tbody>
					</table>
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
	$xmill = msum($pu);
	$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$xthn2' and periode='$xbln2' and");
	if ($pst_mqt == 'RSOL') {
		$ac2 = mysqli_query($conn, "SELECT * FROM db_mill_sistem WHERE tahun='$xthn2' and periode='$xbln2' and " . $xmill . " and ket='Aktual' and id_detail='RSOL' ");
	} else {
		$ary2 = mysqli_query($conn, "SELECT * FROM $db_mill where tahun='$xthn2' and periode='$xbln2' and mill='$pu' and ket='Aktual' and id_detail='$pst_mqt'");
	}

	if ($pst_mqt == 'UTLI') { //UTILITAS
		$tgt1 = mysqli_query($conn, "SELECT * FROM db_mill_bgt WHERE tahun='$xthn2' and mill='$pu' and ket='Budget' and id_detail='TPHA' ");

		$ary2 = mysqli_query($conn, "SELECT * FROM db_mill_sistem where tahun='$xthn2' and  periode='$xbln2' and " . $xmill . " and ket='Aktual' and id_detail in ('TOLH','HROL')");
	} elseif ($pst_mqt == 'TPHI') { //THROUGHPUT
		$tgt2 = mysqli_query($conn, "SELECT * FROM db_mill_bgt WHERE tahun='$xthn2' and mill='$pu' and ket='Budget' and id_detail='TPHT' ");
	}

	foreach ($result2 as $x2) {
		$tgl = 'tgl' . $x2['tgl'];
		while ($r = mysqli_fetch_array($fr0)) {
			if ($fr['tgl'] == $x2['tgl']) {
				$ml = $fr['ket'];
			}
		}
		if ($pst_mqt == 'RSOL') {
			$a = $ac2->num_rows - 1;
			$act2 = 0;
			foreach ($ac2 as $b => $r1) {
				$act2 += (float)$r1[$tgl];
				if ($b == $a) {
					$dact = $act2;
				}
			}
		} else {
			$a = $ary2->num_rows - 1;
			$millhi = 0;
			foreach ($ary2 as $b => $r1) {
				$millhi += (float)$r1[$tgl];
				if ($b == $a) {
					$dact = $millhi;
				}
			}
		}

		if ($pst_mqt == 'CITT') {
			$mqt_bgt = '1.3'; //OIL LOSSES
		} elseif ($pst_mqt == 'KITT') {
			$mqt_bgt = '0.24'; //KERNEL LOSSES
		} elseif ($pst_mqt == 'CPIF') {
			$mqt_bgt = '3.5'; //FFA
		} elseif ($pst_mqt == 'UTLI') { //UTILITAS
			while ($r = mysqli_fetch_array($tgt1)) {
				$tphutl = $r['budget'];
			}
			$a = $ary2->num_rows - 1;
			$tolhhi = 0;
			$hrolhi = 0;
			foreach ($ary2 as $b => $r) {
				if ($r['id_detail'] == 'TOLH') {
					$tolhhi += (float)$r[$tgl];
				} elseif ($r['id_detail'] == 'HROL') {
					$hrolhi += (float)$r[$tgl];
				}
				if ($b == $a) {
					$tolh = $tolhhi;
					$hrol = $hrolhi;
				}
			}
			$mqt_bgt = ($tolh / (20 * $tphutl * $hrol)) * 100;
		} elseif ($pst_mqt == 'TPHI') { //THROUGHPUT
			while ($r = mysqli_fetch_array($tgt2)) {
				$mqt_bgt = $r['budget'];
			}
		} elseif ($pst_mqt == 'RSOL') {
			$mqt_bgt == 0;
		} //RESTAN OLAH

		if ($ml == '') {
			array_push($data2, array('dtgl' => $x2['tgl'], 'dbgt' => round($mqt_bgt, $km), 'dact' => round($dact, $km)));
		}
	}


	$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$xthn1' and periode='$xbln1' and");
	if ($pst_mqt == 'RSOL') {
		$ac2 = mysqli_query($conn, "SELECT * FROM db_mill_sistem WHERE tahun='$xthn1' and periode='$xbln1' and " . $xmill . " and ket='Aktual' and id_detail='RSOL' ");
	} else {
		$ary2 = mysqli_query($conn, "SELECT * FROM $db_mill where tahun='$xthn1' and periode='$xbln1' and mill='$pu' and ket='Aktual' and id_detail='$pst_mqt'");
	}

	if ($pst_mqt == 'UTLI') { //UTILITAS
		$tgt1 = mysqli_query($conn, "SELECT * FROM db_mill_bgt WHERE tahun='$xthn1' and mill='$pu' and ket='Budget' and id_detail='TPHA' ");

		$ary2 = mysqli_query($conn, "SELECT * FROM db_mill_sistem where tahun='$xthn1' and  periode='$xbln1' and " . $xmill . " and ket='Aktual' and id_detail in ('TOLH','HROL')");
	} elseif ($pst_mqt == 'TPHI') { //THROUGHPUT
		$tgt2 = mysqli_query($conn, "SELECT * FROM db_mill_bgt WHERE tahun='$xthn1' and mill='$pu' and ket='Budget' and id_detail='TPHT' ");
	}

	foreach ($result1 as $x1) {
		$tgl = 'tgl' . $x1['tgl'];
		while ($r = mysqli_fetch_array($fr0)) {
			if ($fr['tgl'] == $x1['tgl']) {
				$ml = $fr['ket'];
			}
		}
		if ($pst_mqt == 'RSOL') {
			$a = $ac2->num_rows - 1;
			$act2 = 0;
			foreach ($ac2 as $b => $r1) {
				$act2 += (float)$r1[$tgl];
				if ($b == $a) {
					$dact = $act2;
				}
			}
		} else {
			$a = $ary2->num_rows - 1;
			$millhi = 0;
			foreach ($ary2 as $b => $r1) {
				$millhi += (float)$r1[$tgl];
				if ($b == $a) {
					$dact = $millhi;
				}
			}
		}

		if ($pst_mqt == 'CITT') {
			$mqt_bgt = '1.3'; //OIL LOSSES
		} elseif ($pst_mqt == 'KITT') {
			$mqt_bgt = '0.24'; //KERNEL LOSSES
		} elseif ($pst_mqt == 'CPIF') {
			$mqt_bgt = '3.5'; //FFA
		} elseif ($pst_mqt == 'UTLI') { //UTILITAS
			while ($r = mysqli_fetch_array($tgt1)) {
				$tphutl = $r['budget'];
			}
			$a = $ary2->num_rows - 1;
			$tolhhi = 0;
			$hrolhi = 0;
			foreach ($ary2 as $b => $r) {
				if ($r['id_detail'] == 'TOLH') {
					$tolhhi += (float)$r[$tgl];
				} elseif ($r['id_detail'] == 'HROL') {
					$hrolhi += (float)$r[$tgl];
				}
				if ($b == $a) {
					$tolh = $tolhhi;
					$hrol = $hrolhi;
				}
			}
			$mqt_bgt = ($tolh / (20 * $tphutl * $hrol)) * 100;
		} elseif ($pst_mqt == 'TPHI') { //THROUGHPUT
			while ($r = mysqli_fetch_array($tgt2)) {
				$mqt_bgt = $r['budget'];
			}
		} elseif ($pst_mqt == 'RSOL') {
			$mqt_bgt == 0;
		} //RESTAN OLAH

		if ($ml == '') {
			array_push($data1, array('dtgl' => $x1['tgl'], 'dbgt' => round($mqt_bgt, $km), 'dact' => round($dact, $km)));
		}
	}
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
		var chart = new ApexCharts(document.querySelector("#grafik-mill-quality"), options);
		chart.render();
	</script>
<?php } ?>