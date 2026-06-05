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
if (isset($_GET['pu']) == '') {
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
if ($bln1 == 10) {
	$bln_text = 'OKTOBER';
} elseif ($bln1 == 11) {
	$bln_text = 'NOVEMBER';
} elseif ($bln1 == 12) {
	$bln_text = 'DESEMBER';
} else {
	$bln_text = bulan_angka($bln1);
}
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Mill Palm Product.xls");
?>
<h1>MILL PALM PRODUCT</h1>
Periode : <?php echo $bln_text . ' ' . $thn1; ?>

<table cellpadding="0" cellspacing="0" border="1" class="display" id="example" style="background:#ccff99">
	<thead class="bg-primary">
		<tr class="text-white" style="background:#ccff99">
			<th style="vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
			<th style="vertical-align:middle;text-align:center" rowspan="3">TPH</th>
			<th style="vertical-align:middle;text-align:center" colspan="5">CPO (Ton)</th>
			<th style="vertical-align:middle;text-align:center" colspan="3">PERFORM (%)</th>
			<th style="vertical-align:middle;text-align:center" colspan="5">KERNEL (TON)</th>
			<th style="vertical-align:middle;text-align:center" colspan="3">PERFORM (%)</th>
		<tr class="text-white" style="background:#ccff99">
			<th style="vertical-align:middle;text-align:center" rowspan="2">Akt<br><?php echo $thn2 ?><br>sdBi</th>
			<th style="vertical-align:middle;text-align:center" colspan="2">AKT <?php echo $thn1 ?></th>
			<th style="vertical-align:middle;text-align:center" colspan="2">BGT <?php echo $thn1 ?></th>
			<th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br>sdBi</th>
			<th style="vertical-align:middle;text-align:center" colspan="2">ACH</th>
			<th style="vertical-align:middle;text-align:center" rowspan="2">Akt<br><?php echo $thn2 ?><br>sdBi</th>
			<th style="vertical-align:middle;text-align:center" colspan="2">AKT <?php echo $thn1 ?></th>
			<th style="vertical-align:middle;text-align:center" colspan="2">BGT <?php echo $thn1 ?></th>
			<th style="vertical-align:middle;text-align:center" rowspan="2">GRW<br>sdBi</th>
			<th style="vertical-align:middle;text-align:center" colspan="2">ACH</th>
		<tr class="text-white" style="background:#ccff99">
			<th style="vertical-align:middle;text-align:center">sdHi</th>
			<th style="vertical-align:middle;text-align:center">sdBi</th>
			<th style="vertical-align:middle;text-align:center">sdHi</th>
			<th style="vertical-align:middle;text-align:center">sdBi</th>
			<th style="vertical-align:middle;text-align:center">sdHi</th>
			<th style="vertical-align:middle;text-align:center">sdBi</th>
			<th style="vertical-align:middle;text-align:center">sdHi</th>
			<th style="vertical-align:middle;text-align:center">sdBi</th>
			<th style="vertical-align:middle;text-align:center">sdHi</th>
			<th style="vertical-align:middle;text-align:center">sdBi</th>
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

		$vpt1 = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Budget' AND b.id_detail='TPHT' AND $where");

		$vpt2 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun in ('$thn1','$thn2') AND b.periode='$bln1' AND b.ket in ('Budget','Aktual') AND b.id_detail in ('CPOK','KRNL')  AND $where");

		$vpt3 = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun in ('$thn1','$thn2') and b.ket in ('Budget','Aktual') and b.id_detail in ('CPOK','KRNL') AND $where");


		$no = 0;
		$data = [];
		foreach ($rg as $key => $val) {
			$data[$key] = $val;
			$region = $val['nama_region'];
			$no++;
			$tph = get_sum_bgt_mill($vpt1, $region);

			$data[$key] += ['tph' => $tph];

			$cpo = get_sum_tsdhi_hihl_id_2($w0, $ptg1, $ptg2, $thn1, $thn2, $vpt2, 'CPOK', 'Aktual', $region);
			$cpo_sdhi = $cpo['sdhi'];
			$cpo_sdhl = $cpo['sdhl'];

			$budget_cpo = get_sum_tsdhi_hihl_id_2($w0, $ptg1, $ptg2, $thn1, $thn2, $vpt2, 'CPOK', 'Budget', $region);
			$bgt_cpo = $budget_cpo['sdhi'];

			$ker = get_sum_tsdhi_hihl_id_2($w0, $ptg1, $ptg2, $thn1, $thn2, $vpt2, 'KRNL', 'Aktual', $region);
			$ker_sdhi = $ker['sdhi'];
			$ker_sdhl = $ker['sdhl'];

			$budget_ker = get_sum_tsdhi_hihl_id_2($w0, $ptg1, $ptg2, $thn1, $thn2, $vpt2, 'KRNL', 'Budget', $region);
			$bgt_ker = $budget_ker['sdhi'];

			$data[$key] += [
				'atlsdhi' => $cpo_sdhl,
				'atisdhi' => $cpo_sdhi,
				'btisdhi' => $bgt_cpo,
				'Katlsdhi' => $ker_sdhl,
				'Katisdhi' => $ker_sdhi,
				'Kbtisdhi' => $bgt_ker,
			];

			$cpo_bln = get_sum_sbi_id_ket_2($bln1, 'b1', $thn1, $thn2, $vpt3, 'CPOK', 'Aktual', $region);
			$cpo_sdbl = $cpo_bln['sdbl'];
			$cpo_sdbi = $cpo_bln['sdbi'];

			$bgt_cpo_bln = get_sum_sbi_id_ket_2($bln1, 'b1', $thn1, $thn2, $vpt3, 'CPOK', 'Budget', $region);
			$bgt_cpo_sdbi = $bgt_cpo_bln['sdbi'];

			$ker_bln = get_sum_sbi_id_ket_2($bln1, 'b1', $thn1, $thn2, $vpt3, 'KRNL', 'Aktual', $region);
			$ker_sdbl = $ker_bln['sdbl'];
			$ker_sdbi = $ker_bln['sdbi'];

			$bgt_ker_bln = get_sum_sbi_id_ket_2($bln1, 'b1', $thn1, $thn2, $vpt3, 'KRNL', 'Aktual', $region);
			$bgt_ker_sdbi = $bgt_ker_bln['sdbi'];

			$atlsdbi = $cpo_sdbl + $cpo_sdhl;
			$atisdbi = $cpo_sdbi + $cpo_sdhi;
			$btisdbi = $bgt_cpo_sdbi + $bgt_cpo;

			$Katlsdbi = $ker_sdbl + $ker_sdhl;
			$Katisdbi = $ker_sdbi + $ker_sdhi;
			$Kbtisdbi = $bgt_ker_sdbi + $bgt_ker;
			$data[$key] += [
				'atlsdbi' => $atlsdbi,
				'atisdbi' => $atisdbi,
				'btisdbi' => $btisdbi,
				'Katlsdbi' => $Katlsdbi,
				'Katisdbi' => $Katisdbi,
				'Kbtisdbi' => $Kbtisdbi,
			];
			if ($atisdbi == 0 or $atlsdbi == 0) {
				$g_cpo = 0;
			} else {
				$g_cpo = ($atisdbi / $atlsdbi) * 100;
			}
			if ($cpo_sdhi == 0 or $cpo_sdhl == 0) {
				$g_cposdhi = 0;
			} else {
				$g_cposdhi = ($cpo_sdhi / $bgt_cpo) * 100;
			}
			if ($atisdbi == 0 or $atisdbi == 0) {
				$g_cposdbi = 0;
			} else {
				$g_cposdbi = ($atisdbi / $btisdbi) * 100;
			}
			if ($Katisdbi == 0 or $Katlsdbi == 0) {
				$g_ker = 0;
			} else {
				$g_ker = ($Katisdbi / $Katlsdbi) * 100;
			}
			if ($ker_sdhi == 0 or $ker_sdhl == 0) {
				$g_kersdhi = 0;
			} else {
				$g_kersdhi = ($ker_sdhi / $bgt_ker) * 100;
			}
			if ($atisdbi == 0 or $atisdbi == 0) {
				$g_kersdbi = 0;
			} else {
				$g_kersdbi = ($Katisdbi / $Kbtisdbi) * 100;
			}

			$data[$key] += [
				'g_cpo' => $g_cpo,
				'g_cposdhi' => $g_cposdhi,
				'g_cposdbi' => $g_cposdbi,
				'g_ker' => $g_ker,
				'g_kersdhi' => $g_kersdhi,
				'g_kersdbi' => $g_kersdbi,
			];
		}
		foreach ($data as $key => $row) {
			$style = strukturColor($key, $row['nama_region'], $pu, 'strong');
			$bb = $style['bb'];
			$tebal = $style['tebal'];
		?>
			<tr class="" style="border: 1px solid black;font-weight:<?php echo $tebal ?>">
				<td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($row['nama_region']); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
					<?php if ($row['tph'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['tph']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
					<?php if ($row['atlsdbi'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['atlsdbi']);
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
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
					<?php if ($row['btisdhi'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['btisdhi']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
					<?php if ($row['btisdbi'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['btisdbi']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['g_cpo']) ?>;color:<?php echo fn_font($row['g_cpo']) ?>">
					<?php if ($row['g_cpo'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['g_cpo']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['g_cposdhi']) ?>;color:<?php echo fn_font($row['g_cposdhi']) ?>">
					<?php if ($row['g_cposdhi'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['g_cposdhi']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['g_cposdbi']) ?>;color:<?php echo fn_font($row['g_cposdbi']) ?>">
					<?php if ($row['g_cposdbi'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['g_cposdbi']);
					} ?></td>

				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
					<?php if ($row['Katlsdbi'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['Katlsdbi']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
					<?php if ($row['Katisdhi'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['Katisdhi']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
					<?php if ($row['Katisdbi'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['Katisdbi']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
					<?php if ($row['Kbtisdhi'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['Kbtisdhi']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
					<?php if ($row['Kbtisdbi'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['Kbtisdbi']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['g_ker']) ?>;color:<?php echo fn_font($row['g_ker']) ?>">
					<?php if ($row['g_ker'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['g_ker']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['g_kersdhi']) ?>;color:<?php echo fn_font($row['g_kersdhi']) ?>">
					<?php if ($row['g_kersdhi'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['g_kersdhi']);
					} ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['g_kersdbi']) ?>;color:<?php echo fn_font($row['g_kersdbi']) ?>">
					<?php if ($row['g_kersdbi'] == 0) {
						echo '';
					} else {
						echo str_replace($tt, $km, $row['g_kersdbi']);
					} ?></td>
			</tr>
		<?php } ?>
	</tbody>
</table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>