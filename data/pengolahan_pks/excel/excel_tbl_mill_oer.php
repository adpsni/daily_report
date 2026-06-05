<?php
include '../../conn.php';
include '../../fungsi_new.php';
include '../../function/get_lhpp.php';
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
if (!isset($_GET['pu']) || $_GET['pu'] == '') {
	$pu = 'BGA';
} else {
	$pu = $_GET['pu'];
}
$pu0 = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE (nama_provinsi='$pu' or nama_region='$pu' or nama_unit='$pu') AND kelompok='Mill'");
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
if (!isset($_GET['pl']) || $_GET['pl'] == '') {
	$pl = date("d-m-Y", strtotime("-2 days", $time_sekarang));
} else {
	$pl = $_GET['pl'];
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
$bl = 'b' . $bln2;
$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);
if ($bln1 == 10) {
	$bln_text = 'OKTOBER';
} elseif ($bln1 == 11) {
	$bln_text = 'NOVEMBER';
} elseif ($bln1 == 12) {
	$bln_text = 'DESEMBER';
} else {
	$bln_text = bulan_angka($bln1);
}
if ($w0 <= 10) {
	$wa = 1;
	$wb = 10;
} else {
	$wa = 1;
	$wb = $w0;
}
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Mill OER.xls");
?>
<h1>MILL OER</h1>
Periode : <?php echo $bln_text . ' ' . $thn1; ?>

<table cellpadding="0" cellspacing="0" border="1" class="display" id="example" style="background:#ccff99">
	<thead class="bg-primary">
		<tr class="text-white" style="background:#ccff99">
			<th style="vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
			<th style="vertical-align:middle;text-align:center" rowspan="3">TPH</th>
			<th style="vertical-align:middle;text-align:center" colspan="3">AKTUAL</th>
			<th style="vertical-align:middle;text-align:center" colspan="2">BUDGET</th>
			<th style="vertical-align:middle;text-align:center" colspan="<?php echo $wb + 7 ?>">TAHUN <?php echo $thn1 ?></th>
			<th style="vertical-align:middle;text-align:center" colspan="3">GROWTH (%)</th>
			<th style="vertical-align:middle;text-align:center" colspan="2">ACH (%)</th>
		<tr style="background:#ccff99">
			<th style="vertical-align:middle;text-align:center" colspan="3"><?php echo $thn2 ?></th>
			<th style="vertical-align:middle;text-align:center" colspan="2"><?php echo $thn1 ?></th>
			<th style="vertical-align:middle;text-align:center" colspan="<?php echo $wb + 4 ?>">AKTUAL BULAN INI PER TANGGAL</th>
			<th style="vertical-align:middle;text-align:center" colspan="3">TOTAL</th>
			<th style="vertical-align:middle;text-align:center" colspan="2"><?php echo $thn2 ?></th>
			<th style="vertical-align:middle;text-align:center"><?php echo $thn1 ?></th>
			<th style="vertical-align:middle;text-align:center" colspan="2">vs BGT</th>
		<tr style="background:#ccff99">
			<th style="vertical-align:middle;text-align:center">sdBL</th>
			<th style="vertical-align:middle;text-align:center">sdHi</th>
			<th style="vertical-align:middle;text-align:center">sdBi</th>
			<th style="vertical-align:middle;text-align:center">sdHi</th>
			<th style="vertical-align:middle;text-align:center">sdBi</th>
			<?php
			//if($w0<=5){$wa = 1; $wb = 5;}else{$wa = $w0-4; $wb = $w0;}
			for ($ms = $wa; $ms <= $wb; $ms++) {
				echo '<th style="vertical-align:middle;text-align:center"><strong>' . $ms . '</strong></th>';
			} ?>

			<th style="vertical-align:middle;text-align:center">Hi</th>
			<th style="vertical-align:middle;text-align:center">HL</th>
			<th style="vertical-align:middle;text-align:center">Var</th>
			<th style="vertical-align:middle;text-align:center">Hi-HL</th>
			<th style="vertical-align:middle;text-align:center">BL</th>
			<th style="vertical-align:middle;text-align:center">sdHi</th>
			<th style="vertical-align:middle;text-align:center">sdBi</th>
			<th style="vertical-align:middle;text-align:center">sdHi</th>
			<th style="vertical-align:middle;text-align:center">sdBi</th>
			<th style="vertical-align:middle;text-align:center">Bi-BL</th>
			<th style="vertical-align:middle;text-align:center">sdHi</th>
			<th style="vertical-align:middle;text-align:center">sdBi</th>
		</tr>
	</thead>
	<tbody>
		<?php $no = 0;
		$tahun_sekarang = date('Y');
		$data_reg = get_mill($pu);
		$rg = $data_reg['data_region'];
		$where = $data_reg['where'];

		$field = field('Mill');
		$field_harian = $field['hari'];
		$field_bulanan = $field['bulan'];
		$field_mill_bgt = $field['field_mill_bgt'];

		$cpok1 = get_lhpp_actual('CPOK', $thn1, $xb0, $w0);
		$tbo1 = get_lhpp_actual('TOLH', $thn1, $xb0, $w0);
		$cpok2 = get_lhpp_actual('CPOK', $thn2, $xb0, $w0);
		$tbo2 = get_lhpp_actual('TOLH', $thn2, $xb0, $w0);

		$tbl_tph = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Budget' AND b.id_detail='TPHT' AND $where");

		$bgt_oer_ker = get_lhpp_budget_produksi($thn1, $xb0, $w0);

		// $vcp1 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun in ('$thn1','$thn2') AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail in ('CPOK' ,'TOLH') AND $where");

		// $Crh1 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail in ('CPOK','TOLH' ) AND $where");

		$vcp0 = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun in ('$thn1','$thn2') and b.ket='Aktual' and b.id_detail in ('CPOK','TOLH') AND $where");

		$data = [];
		// NAMA UNIT
		foreach ($rg as $key => $val) {
			$data[$key] = $val;
			$region = $val['nama_region'];
			$no++;
			$tph = get_sum_bgt_mill($tbl_tph, $region);
			$data[$key] += ['tph' => $tph];

			$bgtoerti =  get_sum_value_mill_var('bgt_oer_setahun', $bgt_oer_ker, $region);

			$data[$key] += ['bgtoerti' => $bgtoerti];
			$cpo_bln = get_sum_sbi_id_ket_2($bln1, $bl, $thn1, $thn2, $vcp0, 'CPOK', 'Aktual', $region);
			$cpobl = $cpo_bln['bl'];
			$cpotisdbl = $cpo_bln['sdbi'];
			$cpotlsdbl = $cpo_bln['sdbl'];

			$tbo_bln = get_sum_sbi_id_ket_2($bln1, $bl, $thn1, $thn2, $vcp0, 'TOLH', 'Aktual', $region);
			$tbobl = $tbo_bln['bl'];
			$tbotisdbl = $tbo_bln['sdbi'];
			$tbotlsdbl = $tbo_bln['sdbl'];


			if ($cpobl == 0 or $tbobl == 0) {
				$oerbl = 0;
				$data[$key] += ['oerbl' => $oerbl];
			} else {
				$oerbl = ($cpobl / $tbobl) * 100;
				$data[$key] += ['oerbl' => $oerbl];
			}
			$cphi = get_esum_hi_mill($ptg1, $cpok1, $region);
			$cphl = get_esum_hi_mill($ptg2, $cpok1, $region);
			$cptisdhi = get_sum_tsdhi_mill($w0, $cpok1, $region);
			$cptlsdhi = get_sum_tsdhi_mill($w0, $cpok2, $region);

			$tohi = get_esum_hi_mill($ptg1, $tbo1, $region);
			$tohl = get_esum_hi_mill($ptg2, $tbo1, $region);
			$totisdhi = get_sum_tsdhi_mill($w0, $tbo1, $region);
			$totlsdhi = get_sum_tsdhi_mill($w0, $tbo2, $region);


			if ($cphi == 0 or $tohi == 0) {
				$hi = 0;
			} else {
				$hi = ($cphi / $tohi) * 100;
			}
			if ($cphl == 0 or $tohl == 0) {
				$hl = 0;
			} else {
				$hl = ($cphl / $tohl) * 100;
			}



			if ($cptlsdhi == 0 or $totlsdhi == 0) {
				$atlsdhi = 0;
			} else {
				$atlsdhi = ($cptlsdhi / $totlsdhi) * 100;
			}
			if ($cptisdhi == 0 or $totisdhi == 0) {
				$atisdhi = 0;
			} else {
				$atisdhi = ($cptisdhi / $totisdhi) * 100;
			}
			if ($cpotlsdbl == 0 or $tbotlsdbl == 0) {
				$atlsdbl = 0;
			} else {
				$atlsdbl = ($cpotlsdbl / $tbotlsdbl) * 100;
			}
			if ($cpotisdbl == 0 or $tbotisdbl == 0) {
				$atisdbl = 0;
			} else {
				$atisdbl = ($cpotisdbl / $tbotisdbl) * 100;
			}
			if (($cpotlsdbl + $cptlsdhi) == 0 or ($tbotlsdbl + $totlsdhi) == 0) {
				$atlsdbi = 0;
			} else {
				$atlsdbi = (($cpotlsdbl + $cptlsdhi) / ($tbotlsdbl + $totlsdhi)) * 100;
			}
			if (($cpotisdbl + $cptisdhi) == 0 or ($tbotisdbl + $totisdhi) == 0) {
				$atisdbi = 0;
			} else {
				$atisdbi = (($cpotisdbl + $cptisdhi) / ($tbotisdbl + $totisdhi)) * 100;
			}


			if ($atlsdhi == 0 or $atisdhi == 0) {
				$persdhi = 0;
			} else {
				$persdhi = ($atisdhi / $atlsdhi) * 100;
			}
			if ($atlsdbi == 0 or $atisdbi == 0) {
				$persdbi = 0;
			} else {
				$persdbi = ($atisdbi / $atlsdbi) * 100;
			}
			if ($atisdhi == 0 or $oerbl == 0) {
				$bibl = 0;
			} else {
				$bibl = ($atisdhi / $oerbl) * 100;
			}
			if ($bgtoerti == 0 or $atisdhi == 0) {
				$persdhib = 0;
			} else {
				$persdhib = ($atisdhi / $bgtoerti) * 100;
			}
			if ($bgtoerti == 0 or $atisdbi == 0) {
				$persdbib = 0;
			} else {
				$persdbib = ($atisdbi / $bgtoerti) * 100;
			}
			$data[$key] += [
				'hi' => $hi,
				'hl' => $hl,
				'atlsdhi' => $atlsdhi,
				'atisdhi' => $atisdhi,
				'atlsdbl' => $atlsdbl,
				'atlsdbi' => $atlsdbi,
				'atisdbi' => $atisdbi,
				'persdhi' => $persdhi,
				'persdbi' => $persdbi,
				'bibl' => $bibl,
				'persdhib' => $persdhib,
				'persdbib' => $persdbib,

			];

			if ($hi == 0 or $hl == 0) {
				$kurang = 0;
				$data[$key] += ['kurang' => $kurang];
			} else {
				$kurang = ($hi - $hl);
				$data[$key] += ['kurang' => $kurang];
			}

			// if ($w0 <= 10) {
			//   $wa = 1;
			//   $wb = $w0;
			// } else {
			//   $wa = $w0 - 9;
			//   $wb = $w0;
			// }
			for ($ms = $wa; $ms <= $wb; $ms++) {
				$prd = 'tgl' . $ms;
				$cpo = get_esum_hi_mill($prd, $cpok1, $region);
				$tbo = get_esum_hi_mill($prd, $tbo1, $region);

				if ($cpo == 0 or $tbo == 0) {
					$oer = 0;
					$data[$key]['data_aktual'][] = ['oer' => $oer];
				} else {
					$oer = ($cpo / $tbo) * 100;
					$data[$key]['data_aktual'][] = ['oer' => $oer];
				}
			}
		}

		foreach ($data as $key => $row) {
			if ($row['kurang'] < 0) {
				$fp0 = '#FFF';
				$wp0 = '#F00';
			} elseif ($row['kurang'] > 0) {
				$fp0 = '#000';
				$wp0 = '#0F0';
			} else {
				$fp0 = '#FFF';
				$wp0 = '';
			}
			$style = strukturColor($key, $row['nama_region'], $pu, 'strong');
			$bb = $style['bb'];
			$tebal = $style['tebal'];

		?>
			<tr class="" style="border: 1px solid black;font-weight:<?php echo $tebal ?>">
				<td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($row['nama_region']); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
					<?= $row['tph'] == 0 ? '' : str_replace($tt, $km, $row['tph']) ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
					<?php if ($row['atlsdbl'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['atlsdbl']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
					<?php if ($row['atlsdhi'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['atlsdhi']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
					<?php if ($row['atlsdbi']  == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['atlsdbi']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
					<?php if ($row['bgtoerti'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['bgtoerti']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
					<?php if ($row['bgtoerti'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['bgtoerti']);
					} ?></td>
				<?php
				foreach ($row['data_aktual'] as $r) {
				?>
					<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
						<?php if ($r['oer'] == 0) {
							echo '';
						} else {
							echo str_replace($tt, $km, $r['oer']);
						} ?></td>
				<?php } ?>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
					<?php if ($row['hi'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['hi']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
					<?php if ($row['hl'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['hl']);
					} ?></td>
				<td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:
                      <?php if ($row['kurang'] > '0,00') {
												echo '#0F0';
											} else {
												echo '#F00';
											} ?>">
					<?php if ($row['kurang'] > 0) {
						echo '▲';
					} elseif ($row['kurang'] < 0) {
						echo '▼';
					} else {
						echo '';
					}   ?></td>
				<td style="vertical-align:middle;text-align:right;width:40;background-color:<?php echo $bb ?>;background:<?php echo $wp0 ?>;color:<?php echo $fp0 ?>">
					<?php if ($row['kurang'] == '0,00') {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['kurang']);
					} ?></td>

				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
					<?php if ($row['oerbl'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['oerbl']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
					<?php if ($row['atisdhi'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['atisdhi']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
					<?php if ($row['atisdbi'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['atisdbi']);
					} ?></td>

				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['persdhi']) ?>;color:<?php echo fn_font($row['persdhi']) ?>">
					<?php if ($row['persdhi'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['persdhi']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['persdbi']) ?>;color:<?php echo fn_font($row['persdbi']) ?>">
					<?php if ($row['persdbi'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['persdbi']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['bibl']) ?>;color:<?php echo fn_font($row['bibl']) ?>">
					<?php if ($row['bibl'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['bibl']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['persdhib']) ?>;color:<?php echo fn_font($row['persdhib']) ?>">
					<?php if ($row['persdhib'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['persdhib']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['persdbib']) ?>;color:<?php echo fn_font($row['persdbib']) ?>">
					<?php if ($row['persdbib'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['persdbib']);
					} ?></td>
			</tr>
		<?php } ?>
	</tbody>
</table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>