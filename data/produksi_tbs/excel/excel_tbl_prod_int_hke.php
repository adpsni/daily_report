<?php
include '../../conn.php';
include '../../comp_ip.php';
include '../../fungsi_new.php';
$time_sekarang = time();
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

if (!isset($_GET['pi']) || $_GET['pi'] == '') {
	$pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
	$pi = $_GET['pi'];
}
if ($pi == '') {
	$pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
	$pi = date("d-m-Y", strtotime($pi));
}

$w0 = substr($pi, 0, 2);
$xb0 = substr($pi, 3, 2);
$xb1 = substr($pi, 3, 2);
$thn1 = substr($pi, 6, 4);
$thkt = substr($pi, 6, 4);
if (substr($xb0, 0, 1) == 0) {
	$bln1 = substr($xb0, 1);
} else {
	$bln1 = $xb0;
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


header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=HKE.xls");
?>
<h1>HKE TAHUN <?php echo $thn1 ?></h1>
Periode : <?php echo $bln_text . ' ' . $thn1; ?>

<table cellpadding="0" cellspacing="0" border="1" class="display" id="example">
	<thead>
		<tr>
			<th style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center;background:#CCCCCC">Periode</th>
			<th style="vertical-align:middle;text-align:center;background:#CCCCCC">Hari<br>Sebulan</th>
			<th style="vertical-align:middle;text-align:center;background:#CCCCCC">Hari<br>Efektif<br>Sebulan</th>
			<th style="vertical-align:middle;text-align:center;background:#CCCCCC">Minggu<br><?php echo '&' ?><br>Libur</th>
			<?php for ($i = 1; $i <= 31; $i++) { ?>
				<th style="vertical-align:middle;text-align:center;background:<?php if ($i == str_replace('tgl', '', $ptg1)) {
																																				echo '#0F9';
																																			} else {
																																				echo '#CCCCCC';
																																			} ?>"><?php echo $i ?></th>
			<?php } ?>
		</tr>
	</thead>
	<tr>
		<?php
		$m = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' ");
		$x = mysqli_num_rows($m);
		$minggu_libur = $terpakai_hke_bi = $sisa_hke = 0;
		for ($i = 1; $i <= $x; $i++) {
			$hml = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and (ket='M' or ket='L') ");
			while ($ta = mysqli_fetch_array($hml)) {
				$mlsb += $ta['tgl'];
			}
		}

		for ($i = 1; $i <= $w0; $i++) {
			$hmi = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$i' ");
			while ($m = mysqli_fetch_array($hmi)) {
				if ($m['ket'] == !'M' or $m['ket'] == !'L') {
					$terpakai_hke_bi++;
				} else {
					$terpakai_hke_bi = $terpakai_hke_bi;
				}
			}
		}

		for ($i = 31; $i >= $w0 + 1; $i--) {
			$hms = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$i' ");
			while ($m = mysqli_fetch_array($hms)) {
				if ($m['ket'] == !'M' or $m['ket'] == !'L') {
					$sisa_hke_bi++;
				} else {
					$sisa_hke_bi = $sisa_hke_bi;
				}
			}
		}

		for ($i = 1; $i <= $x; $i++) {
			$hml = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$i' ");
			while ($y = mysqli_fetch_array($hml)) {
				if ($y['ket'] == 'M' or $y['ket'] == 'L') {
					$minggu_libur = $minggu_libur + 1;
				} else {
					$minggu_libur = $minggu_libur;
				}
			}
		}
		$hke_bi = $x - $minggu_libur;
		//=======================================================================================
		$hke_sbl = $tw = $the = $tlm = 0;
		for ($i = 1; $i <= 12; $i++) {
			if ($i == 10) {
				$nb = 'OKTOBER';
			} elseif ($i == 11) {
				$nb = 'NOVEMBER';
			} elseif ($i == 12) {
				$nb = 'DESEMBER';
			} else {
				$nb = bulan_angka($i);
			}
			// $lm = 0;
			// for ($s = 1; $s <= $x; $s++) {
				$sl = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$i' ");
				$w = mysqli_num_rows($sl);
			// 	$bd = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$i' and tgl='$s' ");
			// 	while ($y = mysqli_fetch_array($bd)) {
			// 		if ($y['ket'] == 'M' or $y['ket'] == 'L') {
			// 			$lm = $lm + 1;
			// 		} else {
			// 			$lm = $lm;
			// 		}
			// 	}
			// }

			 $f = mysqli_query($conn, "SELECT count(ket) as jumlah FROM db_tgl WHERE tahun='$thn1' and periode='$i' and ket IN('L','M') ");
                  $fetch_count=mysqli_fetch_assoc($f);
                  $lm =$fetch_count['jumlah'];
			$he = $w - $lm;
			$tw += $w;
			$the += $he;
			$tlm += $lm;
			if ($i <= ($bln1 - 1)) {
				$hke_sbl += $he;
			} else {
				$hke_sbl = $hke_sbl;
			}
			if ($i == $bln1) {
				$bg = '#0F9';
			} else {
				$bg = '#FFF';
			}
		?>
			<td class="td" style="position:sticky;left:0;z-index:2;text-align:left; background:<?php echo $bg ?>"><?php echo $nb ?></td>
			<td class="td" style="text-align:center; background:<?php echo $bg ?>"><?php echo $w ?></td>
			<td class="td" style="text-align:center; background:<?php echo $bg ?>"><?php echo $he ?></td>
			<td class="td" style="text-align:center; background:<?php echo $bg ?>"><?php echo $lm ?></td>
			<?php $sh = 0;
			for ($it = 1; $it <= 31; $it++) {
				$bd = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$i' and tgl='$it' ");
				if (mysqli_num_rows($bd) == 0) {
					$it1 = '';
				} else {
					while ($y = mysqli_fetch_array($bd)) {
						$it1 = $y['ket'];
						if ($y['ket'] == '') {
							$sh = $sh;
						} else {
							$sh = $sh + 1;
						}
					}
				}

				if ($i == $bln1 and $it <= str_replace('tgl', '', $ptg1) and ($it1 == !'M' or $it1 == !'L')) {
					$bg2 = '#0F9';
					$sh = $sh + 1;
				} elseif ($it1 == 'M' or $it1 == 'L') {
					$bg2 = '#FC6';
					$sh = $sh - 1;
				} else {
					$bg2 = '';
					$sh = $sh;
				}

				if ($it1 == '' and $i == $bln1 and $it <= str_replace('tgl', '', $ptg1)) {
					$sh1 = $sh;
				} else {
					$sh1 = $it1;
				}
			?>
				<td style="text-align:center; background:<?php echo $bg2 ?>"><?php echo $sh1 ?></td>
			<?php } ?>
	<tr>
	<?php } ?>
	<td class="td" align="center" style="position:sticky;left:0;z-index:2;background:#FF9">Total Setahun</td>
	<td class="td" align="center" style="background:#FF9"><?php echo $tw ?></td>
	<td class="td" align="center" style="background:#FF9"><?php echo $the ?></td>
	<td class="td" align="center" style="background:#FF9"><?php echo $tlm ?></td>
	<td class="td" align="center" style="background:#FF9" colspan="31"></td>
	<tr>
		<td class="td" align="center" colspan="2">Sisa HKE Bi</td>
		<td class="td" align="center" colspan="2"><?php echo $hke_bi . ' - ' . $terpakai_hke_bi . ' = ' . ($hke_bi - $terpakai_hke_bi) . ' hari'; ?></td>
		<td class="td" align="center" colspan="31"></td>
	<tr>
		<td class="td" align="center" colspan="2">Sisa HKE sdBi</td>
		<td class="td" align="center" colspan="2"><?php echo $the . ' - ' . ($hke_sbl + $terpakai_hke_bi) . ' = ' . ($the - ($hke_sbl + $terpakai_hke_bi)) . ' hari'; ?></td>
		<td class="td" align="center" colspan="31"></td>

	</tr>
</table>