<?php
include '../data/conn.php';
include '../data/comp_ip.php';
$time_sekarang = time();
include '../data/fungsi.php';

if (isset($_GET['ep']) == '') {
	$ep = '';
} else {
	$ep = $_GET['ep'];
}
if ($ep == 1) {
	$tt = '.';
	$km = ',';
} elseif ($ep == 2) {
	$tt = '.';
	$km = '.';
}
if (isset($_GET['pu']) == '') {
	$pu = 'BGA';
} else {
	$pu = $_GET['pu'];
}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");
if (mysqli_num_rows($pu0) == 0) {
	if ($user_name == 'Administrator' or $user_name == 'Admin') {
		$pu = 'BGA';
	} else {
		$pu = $user_name;
	}
} else {
	$pu = $pu;
}
if (isset($_GET['pi']) == '') {
	$pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
	$pi = $_GET['pi'];
}
if (isset($_GET['pl']) == '') {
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
//$pta = str_replace("tgl","",$ptg1);
$bln2 = $bln1 - 1;
$tsdhi = sdhi($w0);
$bl = 'b' . $bln2;
$sbl = sdbl($bln1);

if ($bln1 == '1') {
	$bg1 = 'b1';
	$bg2 = 'b2';
	$bg3 = 'b3';
	$bg4 = 'b4';
	$bg5 = 'b5';
} elseif ($bln1 == '2') {
	$bg1 = 'b1';
	$bg2 = 'b2';
	$bg3 = 'b3';
	$bg4 = 'b4';
	$bg5 = 'b5';
} elseif ($bln1 == '3') {
	$bg1 = 'b1';
	$bg2 = 'b2';
	$bg3 = 'b3';
	$bg4 = 'b4';
	$bg5 = 'b5';
} elseif ($bln1 == '4') {
	$bg1 = 'b1';
	$bg2 = 'b2';
	$bg3 = 'b3';
	$bg4 = 'b4';
	$bg5 = 'b5';
} elseif ($bln1 == '5') {
	$bg1 = 'b1';
	$bg2 = 'b2';
	$bg3 = 'b3';
	$bg4 = 'b4';
	$bg5 = 'b5';
} elseif ($bln1 == '6') {
	$bg1 = 'b1';
	$bg2 = 'b2';
	$bg3 = 'b3';
	$bg4 = 'b4';
	$bg5 = 'b5';
} elseif ($bln1 == '7') {
	$bg1 = 'b2';
	$bg2 = 'b3';
	$bg3 = 'b4';
	$bg4 = 'b5';
	$bg5 = 'b6';
} elseif ($bln1 == '8') {
	$bg1 = 'b3';
	$bg2 = 'b4';
	$bg3 = 'b5';
	$bg4 = 'b6';
	$bg5 = 'b7';
} elseif ($bln1 == '9') {
	$bg1 = 'b4';
	$bg2 = 'b5';
	$bg3 = 'b6';
	$bg4 = 'b7';
	$bg5 = 'b8';
} elseif ($bln1 == '10') {
	$bg1 = 'b5';
	$bg2 = 'b6';
	$bg3 = 'b7';
	$bg4 = 'b8';
	$bg5 = 'b9';
} elseif ($bln1 == '11') {
	$bg1 = 'b6';
	$bg2 = 'b7';
	$bg3 = 'b8';
	$bg4 = 'b9';
	$bg5 = 'b10';
} elseif ($bln1 == '12') {
	$bg1 = 'b7';
	$bg2 = 'b8';
	$bg3 = 'b9';
	$bg4 = 'b10';
	$bg5 = 'b11';
}
if ($bln1 == 10) {
	$bln_text = 'OKTOBER';
} elseif ($bln1 == 11) {
	$bln_text = 'NOVEMBER';
} elseif ($bln1 == 12) {
	$bln_text = 'DESEMBER';
} else {
	$bln_text = bulan_angka($bln1);
}
$bb = array('JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGT', 'SEP', 'OKT', 'NOV', 'DES');
if ($w0 <= 10) {
	$wa = 1;
	$wb = 10;
} else {
	$wa = 1;
	$wb = $w0;
}
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Restan Kebun Detail.xls");
?>
<h1>DETAIL RESTAN KEBUN</h1>
Periode : <?php echo $bln_text . ' ' . $thn1; ?>

<table cellpadding="0" cellspacing="0" border="1" class="display" id="example">
	<thead class="bg-primary">
		<tr class="text-white">
			<th style="vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
			<th style="vertical-align:middle;text-align:center" colspan="5">HISTORIS BULANAN</th>
			<th style="vertical-align:middle;text-align:center" colspan="<?php echo $wb + 2 ?>">Historis Per Tanggal Bulan ini</th>
			<th style="vertical-align:middle;text-align:center" colspan="2">REKAP</th>
		<tr>
			<th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg1) - 1] ?></th>
			<th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg2) - 1] ?></th>
			<th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg3) - 1] ?></th>
			<th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg4) - 1] ?></th>
			<th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg5) - 1] ?></th>
			<?php
			//if($w0<=10){$wa = 1; $wb = 10;}else{$wa = $w0-9; $wb = $w0;}
			for ($ms = $wa; $ms <= $wb; $ms++) {
				$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");
				while ($fr = mysqli_fetch_array($fr0)) {
					$ml = $fr['ket'];
				}
				if ($ml == 'M' or $ml == 'L') {
					$tm = '#F00';
					$tm2 = '';
				} else {
					$tm = '';
					$tm2 = '';
				}
				echo '<th style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center">Tgl<br><strong>' . $ms . '</strong></th>';
			} ?>
			<th style="vertical-align:middle;text-align:center">Var</th>
			<th style="vertical-align:middle;text-align:center">Hi-HL</th>
			<th style="vertical-align:middle;text-align:center">sdHi</th>
			<th style="vertical-align:middle;text-align:center">sdBi</th>
		</tr>
	</thead>
	<tbody>
		<?php $no = 0;
		$rg = mysqli_query($conn, "SELECT * FROM db_region where rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE' or rank='DIVISI'  ");
		while ($tp = mysqli_fetch_array($rg)) {
			$region = $tp['nama_region'];
			$status = $tp['reg'];
			$no++;
			if (substr($region, 3, 1) == 'E' and substr($region, 4, 1) > 0) {
				$status = $status;
			} else {
				$status = '';
			}
			$esum = esum($region);
			$Fatil = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and " . $esum . " and ket='Aktual' and id_detail='RSTN' THEN $bg1 ELSE 0 END) AS pbg1,
						SUM(CASE WHEN tahun='$thn1' and " . $esum . " and ket='Aktual' and id_detail='RSTN' THEN $bg2 ELSE 0 END) AS pbg2,
						SUM(CASE WHEN tahun='$thn1' and " . $esum . " and ket='Aktual' and id_detail='RSTN' THEN $bg3 ELSE 0 END) AS pbg3,
						SUM(CASE WHEN tahun='$thn1' and " . $esum . " and ket='Aktual' and id_detail='RSTN' THEN $bg4 ELSE 0 END) AS pbg4,
						SUM(CASE WHEN tahun='$thn1' and " . $esum . " and ket='Aktual' and id_detail='RSTN' THEN $bg5 ELSE 0 END) AS pbg5,
						SUM(CASE WHEN tahun='$thn1' and " . $esum . " and ket='Aktual' and id_detail='RSTN' THEN $sbl ELSE 0 END) AS psbl							
                                     FROM db_panen_bln  ");
			while ($pt0 = mysqli_fetch_array($Fatil)) {
				if ($pt0['pbg1'] == 0) {
					$hbg1 = 0;
				} else {
					$hbg1 = $pt0['pbg1'];
				}
				if ($pt0['pbg2'] == 0) {
					$hbg2 = 0;
				} else {
					$hbg2 = $pt0['pbg2'];
				}
				if ($pt0['pbg3'] == 0) {
					$hbg3 = 0;
				} else {
					$hbg3 = $pt0['pbg3'];
				}
				if ($pt0['pbg4'] == 0) {
					$hbg4 = 0;
				} else {
					$hbg4 = $pt0['pbg4'];
				}
				if ($pt0['pbg5'] == 0) {
					$hbg5 = 0;
				} else {
					$hbg5 = $pt0['pbg5'];
				}
				if ($pt0['psbl'] == 0) {
					$psbl = 0;
				} else {
					$psbl = $pt0['psbl'];
				}
			}

			$t1 = mysqli_query($conn, "SELECT sum($ptg1) as Pptg1, sum($ptg2) as Pptg2, sum($tsdhi) as Ptshi FROM 
db_panen where tahun='$thn1' and periode='$bln1' and " . $esum . " and ket='Aktual' and id_detail='RSTN' ");
			while ($pt1 = mysqli_fetch_array($t1)) {
				$hi = $pt1['Pptg1'];
				$hl = $pt1['Pptg2'];
				$nshi = $pt1['Ptshi'];
			}
			$jshi = 0;
			for ($ns = 1; $ns <= $w0; $ns++) {
				$tgl = 'tgl' . $ns;
				$bfr0 = mysqli_query($conn, "SELECT sum($tgl) as tgl FROM db_panen WHERE tahun='$thn1' and periode='$bln1' and " . $esum . " and ket='Aktual' and id_detail='RSTN' ");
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
				$shi = 0;
			} else {
				$shi = $nshi / $jshi;
			}

			$bfr1 = mysqli_query($conn, "SELECT sum($sbl) as sbl  FROM db_panen_bln WHERE tahun='$thn1' and " . $esum . " and ket='Aktual' and id_detail='RSTN' ");
			while ($bfr2 = mysqli_fetch_array($bfr1)) {
				if ($bfr2['sbl'] == 0) {
					$sbld = 0;
				} else {
					$sbld = $bfr2['sbl'];
				}
			}
			if ($sbld == 0 or $shi == 0) {
				$sbi = 0;
			} else {
				$sbi = ($sbld + $shi) / $bln1;
			}

			if ($hi == 0 or $hl == 0) {
				$kurang = '';
			} else {
				$kurang = round(($hi - $hl), 2);
			}
			if ($kurang > 0) {
				$fp0 = '#FFF';
				$wp0 = '#F00';
			} //merah
			elseif ($kurang < 0) {
				$fp0 = '#000';
				$wp0 = '#0F0';
			} //biru
			else {
				$fp0 = '#FFF';
				$wp0 = '';
			}
			if ($no == 1) {
				$bb = '#96CBCB';
				$tebal = 'strong';
			} elseif ($pu == 'BGA' and ($region == 'KALTENG' or $region == 'KALBAR' or $region == 'RIAU')) {
				$bb = '#CFF';
				$tebal = 'strong';
			} elseif (substr($region, 0, 4) == 'Area' and ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU' or substr($pu, 0, 3) == 'REG')) {
				$bb = '#FFC';
				$tebal = 'strong';
			} elseif (substr($region, 0, 3) == 'REG' and ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU' or substr($pu, 0, 3) == 'REG')) {
				$bb = '#CFF';
				$tebal = 'strong';
			} elseif (substr($region, 0, 3) == 'REG' and substr($pu, 0, 3) == 'BGA') {
				$bb = '#FFC';
				$tebal = 'strong';
			} elseif (substr($region, 0, 2) == 'Ar' and substr($pu, 0, 4) == 'Area') {
				$bb = '#FFC';
				$tebal = 'strong';
			} elseif (strlen($region) == 4 and substr($pu, 0, 4) == 'Area') {
				$bb = '#FFC';
				$tebal = 'strong';
			} else {
				$bb = '#FFF';
				$tebal = '';
			}
		?>
			<tr class="<?php echo $tebal ?>">
				<td style="font-size:14px;vertical-align:middle;text-align:center;width:100;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td>
				<td class="str" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if ($hbg1 == 0) {
																																																														echo '';
																																																													} else {
																																																														echo str_replace($tt, $km, $hbg1);
																																																													} ?></td>
				<td class="str" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if ($hbg2 == 0) {
																																																														echo '';
																																																													} else {
																																																														echo str_replace($tt, $km, $hbg2);
																																																													} ?></td>
				<td class="str" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if ($hbg3 == 0) {
																																																														echo '';
																																																													} else {
																																																														echo str_replace($tt, $km, $hbg3);
																																																													} ?></td>
				<td class="str" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if ($hbg4 == 0) {
																																																														echo '';
																																																													} else {
																																																														echo str_replace($tt, $km, $hbg4);
																																																													} ?></td>
				<td class="str" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if ($hbg5 == 0) {
																																																														echo '';
																																																													} else {
																																																														echo str_replace($tt, $km, $hbg5);
																																																													} ?></td>
				<?php //if($w0<=10){$wa = 1; $wb = 10;}else{$wa = $w0-9; $wb = $w0;}
				for ($ms = $wa; $ms <= $wb; $ms++) {
					$ripe = 'tgl' . $ms;
					if ($ms == 1) {
						$m = 1;
					} else {
						$m = $ms - 1;
					}
					$ripem = 'tgl' . $m;
					$Crh = mysqli_query($conn, "SELECT sum($ripe) as ripe, sum($ripem) as ripem  FROM db_panen where tahun='$thn1' and periode='$bln1' and " . $esum . " and ket='Aktual' and id_detail='RSTN' ");
					while ($cr = mysqli_fetch_array($Crh)) {
						$lp = $cr['ripe'];
						$lpm = $cr['ripem'];
					}
					if ($lp > $lpm and $lp <> 0) {
						$merah = '#F00';
					} elseif ($lp == 0) {
						$merah = '#FFF';
					} else {
						$merah = '';
					} ?>
					<td class="str" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if ($lp == 0) {
																																																															echo '';
																																																														} else {
																																																															echo str_replace($tt, $km, $lp);
																																																														} ?></td>
				<?php } ?>
				<td style="font-size:14px;vertical-align:middle;text-align:center;width:30;color:<?php if ($kurang < 0) {
																																														echo '#0F0';
																																													} else {
																																														echo '#F00';
																																													} ?>;background-color:<?php echo $bb ?>">
					<?php if ($kurang > 0) {
						echo '▲';
					} elseif ($kurang < 0) {
						echo '▼';
					} else {
						echo '';
					}	 ?></td>
				<td class="str" style="font-size:14px;vertical-align:middle;text-align:right;background:<?php echo $wp0 ?>;color:<?php echo $fp0 ?>">
					<?php if ($kurang == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $kurang);
					} ?></td>
				<td class="str" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if ($shi == 0) {
																																																														echo '';
																																																													} else {
																																																														echo str_replace($tt, $km, $shi);
																																																													} ?></td>
				<td class="str" style="font-size:14px;vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if ($sbi == 0) {
																																																														echo '';
																																																													} else {
																																																														echo str_replace($tt, $km, $sbi);
																																																													} ?></td>
			</tr>
		<?php } ?>
	</tbody>
</table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>