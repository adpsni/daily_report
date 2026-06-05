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

if (!isset($_GET['pi']) || $_GET['pi'] == '') {
	$pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
	$pi = $_GET['pi'];
}
if (!isset($_GET['pl']) || $_GET['pl'] == '') {
	$pl = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
	$pl = $_GET['pl'];
}
if (isset($_GET['type']) == '') {
	$type = 'actual';
} else {
	$type = $_GET['type'];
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
$sbl = sdbl($bln1);
$bi = 'b' . $bln1;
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
header("Content-Disposition: attachment; filename=Traksi Angk. TBS & Non TBS.xls");
?>
<h1>LAPORAN PROPORSI ANGKUTAN TBS DAN NON TBS</h1>
Periode : <?php echo $bln_text . ' ' . $thn1; ?>

<table cellpadding="0" cellspacing="0" border="1" class="display" id="example">
	<thead class="bg-primary">
		<tr class="text-white" style="background:#ccff99">
			<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">TRAKSI</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="3">POPULASI</th>
			<th style="vertical-align:middle;text-align:center" colspan="7">Hari ini</th>
			<th style="vertical-align:middle;text-align:center" colspan="7">sd Hari ini</th>
		<tr class="text-white" style="background:#ccff99">
			<th style="vertical-align:middle;text-align:center" colspan="3">Jumlah Unit</th>
			<th style="vertical-align:middle;text-align:center" colspan="4">Angkutan (Ton)</th>

			<th style="vertical-align:middle;text-align:center" colspan="3">Jumlah Unit</th>
			<th style="vertical-align:middle;text-align:center" colspan="4">Angkutan (Ton)</th>

		<tr class="text-white" style="background:#ccff99">
			<th style="vertical-align:middle;text-align:center">Operasi</th>
			<th style="vertical-align:middle;text-align:center">TBS</th>
			<th style="vertical-align:middle;text-align:center">Non TBS</th>
			<th style="vertical-align:middle;text-align:center">Total</th>
			<th style="vertical-align:middle;text-align:center">TBS</th>
			<th style="vertical-align:middle;text-align:center">Non TBS</th>
			<th style="vertical-align:middle;text-align:center">% TBS</th>

			<th style="vertical-align:middle;text-align:center">Operasi</th>
			<th style="vertical-align:middle;text-align:center">TBS</th>
			<th style="vertical-align:middle;text-align:center">Non TBS</th>
			<th style="vertical-align:middle;text-align:center">Total</th>
			<th style="vertical-align:middle;text-align:center">TBS</th>
			<th style="vertical-align:middle;text-align:center">Non TBS</th>
			<th style="vertical-align:middle;text-align:center">% TBS</th>
		</tr>

	</thead>
	<tbody>
		<?php
		$tgl_awal = date("Y-m-01", strtotime($pi));
		$tgl_hi = date("Y-m-d", strtotime($pi));

		$conn_carlog = mysqli_connect('localhost', 'root', '', 'doc_carlog');
		$conn_mst_kendaraan = mysqli_connect('localhost', 'root', '', 'db_master_kendaraan');

		$field = field('Traksi');
		$field_master_kendaraan = $field['master_kendaraan'];
		$field_carlog = $field['carlog_validasi'];

		$tahun_sekarang = date('Y');
		$db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='TRAKSI' AND status = 'Y' ORDER BY id_provinsi");

		$db_tgl = mysqli_query($conn, "SELECT COUNT(tgl) AS total_tgl FROM db_tgl WHERE tgl<=$w0 AND ket='' AND tahun='$thn1' AND periode ='$bln1'");

		$get_populasi = mysqli_query($conn, "SELECT $field_master_kendaraan FROM master_data.master_unit_usaha a INNER JOIN db_master_kendaraan.tbl_master_kendaraan b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.jenis_unit='Dump Truck'");

		$get_operasi = mysqli_query($conn, "SELECT $field_carlog FROM master_data.master_unit_usaha a INNER JOIN doc_carlog.db_carlog_validasi b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tgl='$tgl_hi' and b.status !='hapus' and b.kode='DT' GROUP BY b.no_io");

		$get_tbs_unit = mysqli_query($conn, "SELECT a.nama_provinsi AS id_lokasi,a.cluster_region,a.class,a.nama_region AS id_region,a.kelompok,a.status AS status_region,b.no_io,b.traksi FROM  master_data.master_unit_usaha a INNER JOIN doc_carlog.db_carlog_validasi b ON b.traksi = a.nama_unit WHERE a.kelompok = 'TRAKSI' AND a.status = 'Y' AND a.tahun = '$tahun_sekarang' AND b.tgl = '$tgl_hi'AND b.status != 'hapus' AND b.kode = 'DT' AND b.keperluan IN ('ANGKUT TBS BIN', 'ANGKUT TBS NON BIN', 'LANGSIR TBS') GROUP BY a.nama_provinsi, a.cluster_region, a.class, a.nama_region, a.kelompok, a.status, b.no_io, b.traksi");


		$get_tbs_ton = mysqli_query($conn, "SELECT $field_carlog FROM master_data.master_unit_usaha a INNER JOIN doc_carlog.db_carlog_validasi b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tgl='$tgl_hi' and b.status !='hapus' and b.keperluan in('ANGKUT TBS BIN','ANGKUT TBS NON BIN', 'LANGSIR TBS') and b.kode='DT'");

		$get_nontbs_unit = mysqli_query($conn, "SELECT $field_carlog FROM master_data.master_unit_usaha a INNER JOIN doc_carlog.db_carlog_validasi b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tgl='$tgl_hi' and b.status !='hapus' and b.keperluan not in('ANGKUT TBS BIN','ANGKUT TBS NON BIN','LANGSIR TBS') and b.kode='DT' GROUP BY b.no_io");

		$get_nontbs_ton = mysqli_query($conn, "SELECT $field_carlog FROM master_data.master_unit_usaha a INNER JOIN doc_carlog.db_carlog_validasi b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tgl='$tgl_hi' and b.status !='hapus' and b.keperluan not in('ANGKUT TBS BIN','ANGKUT TBS NON BIN','LANGSIR TBS') and b.kode='DT'");

		$get_tbs_ton_sdhi = mysqli_query($conn, "SELECT $field_carlog FROM master_data.master_unit_usaha a INNER JOIN doc_carlog.db_carlog_validasi b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tgl BETWEEN '$tgl_awal' AND '$tgl_hi' and b.status !='hapus' and b.keperluan in('ANGKUT TBS BIN','ANGKUT TBS NON BIN','LANGSIR TBS') and b.kode='DT'");

		$get_nontbs_ton_sdhi = mysqli_query($conn, "SELECT $field_carlog FROM master_data.master_unit_usaha a INNER JOIN doc_carlog.db_carlog_validasi b ON b.traksi = a.nama_unit WHERE a.kelompok='TRAKSI' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tgl BETWEEN '$tgl_awal' AND '$tgl_hi' and b.status !='hapus' and b.keperluan not in('ANGKUT TBS BIN','ANGKUT TBS NON BIN','LANGSIR TBS') and b.kode='DT'");

		$get_operasi_sdhi = mysqli_query($conn, "SELECT a.nama_provinsi AS id_lokasi,a.cluster_region, a.class,a.nama_region AS id_region,a.kelompok,a.status AS status_region, subquery.traksi,SUM(subquery.total_no_io) AS jumlah FROM master_data.master_unit_usaha a INNER JOIN (SELECT b.traksi, COUNT(DISTINCT b.no_io) AS total_no_io FROM doc_carlog.db_carlog_validasi b INNER JOIN master_data.master_unit_usaha a ON b.traksi = a.nama_unit WHERE a.kelompok = 'TRAKSI' AND a.status = 'Y' AND a.tahun = '$tahun_sekarang' AND b.tgl BETWEEN '$tgl_awal' AND '$tgl_hi' AND b.status != 'hapus' AND b.kode = 'DT' GROUP BY b.traksi, b.tgl) AS subquery ON a.nama_unit LIKE CONCAT(subquery.traksi, '%') GROUP BY a.nama_unit");

		$get_tbs_unit_sdhi = mysqli_query($conn, "SELECT a.nama_provinsi AS id_lokasi,a.cluster_region, a.class,a.nama_region AS id_region,a.kelompok,a.status AS status_region, subquery.traksi,SUM(subquery.total_no_io) AS jumlah FROM master_data.master_unit_usaha a INNER JOIN (SELECT b.traksi, COUNT(DISTINCT b.no_io) AS total_no_io FROM doc_carlog.db_carlog_validasi b INNER JOIN master_data.master_unit_usaha a ON b.traksi = a.nama_unit WHERE a.kelompok = 'TRAKSI' AND a.status = 'Y' AND a.tahun = '$tahun_sekarang' AND b.tgl BETWEEN '$tgl_awal' AND '$tgl_hi' AND b.status != 'hapus' AND b.keperluan in('ANGKUT TBS BIN','ANGKUT TBS NON BIN','LANGSIR TBS') AND b.kode = 'DT' GROUP BY b.traksi, b.tgl) AS subquery ON a.nama_unit LIKE CONCAT(subquery.traksi, '%') GROUP BY a.nama_unit");

		$get_nontbs_unit_sdhi = mysqli_query($conn, "SELECT a.nama_provinsi AS id_lokasi,a.cluster_region, a.class,a.nama_region AS id_region,a.kelompok,a.status AS status_region, subquery.traksi,SUM(subquery.total_no_io) AS jumlah FROM master_data.master_unit_usaha a INNER JOIN (SELECT b.traksi, COUNT(DISTINCT b.no_io) AS total_no_io FROM doc_carlog.db_carlog_validasi b INNER JOIN master_data.master_unit_usaha a ON b.traksi = a.nama_unit WHERE a.kelompok = 'TRAKSI' AND a.status = 'Y' AND a.tahun = '$tahun_sekarang' AND b.tgl BETWEEN '$tgl_awal' AND '$tgl_hi' AND b.status != 'hapus' AND b.keperluan not in('ANGKUT TBS BIN','ANGKUT TBS NON BIN','LANGSIR TBS') AND b.kode = 'DT' GROUP BY b.traksi, b.tgl) AS subquery ON a.nama_unit LIKE CONCAT(subquery.traksi, '%') GROUP BY a.nama_unit");


		$count_tgl = mysqli_fetch_assoc($db_tgl);
		$total_tgl = $count_tgl['total_tgl'];

		if ($db_unit->num_rows > 0) {
			$rg = order_unit_traksi('BGA', $db_unit);
		}

		$data = [];
		foreach ($rg as $key => $tp) {
			$data[$key] = ['nama_region' => $tp['nama_region']];
			$region = $tp['nama_region'];

			// HI
			$populasi = get_count_traksi($get_populasi, $region);
			$tbs_unit_hi = get_count_traksi($get_tbs_unit, $region);
			$non_tbs_unit_hi = get_count_traksi($get_nontbs_unit, $region);
			$operasi_hi = get_count_traksi($get_operasi, $region);

			$tbs_ton = get_hi_traksi('output', $get_tbs_ton, $region);
			$tbs_ton_hi = bagi_1000($tbs_ton);
			$non_tbs_ton = get_hi_traksi('konversi', $get_nontbs_ton, $region);
			$non_tbs_ton_hi = bagi_1000($non_tbs_ton);
			$total_hi = $tbs_ton_hi + $non_tbs_ton_hi;
			$persen_tbs_hi = ach($tbs_ton_hi, $total_hi);


			// SDHI
			if ($type == 'actual') {
				$operasi_sdhi = get_count_traksi_sdhi($get_operasi_sdhi, $region);
				$tbs_unit_sdhi = get_count_traksi_sdhi($get_tbs_unit_sdhi, $region);
				$non_tbs_unit_sdhi = get_count_traksi_sdhi($get_nontbs_unit_sdhi, $region);
				$tbs_ton = get_hi_traksi('output', $get_tbs_ton_sdhi, $region);
				$non_tbs_ton = get_hi_traksi('konversi', $get_nontbs_ton_sdhi, $region);
			} else {
				$operasi = get_count_traksi_sdhi($get_operasi_sdhi, $region);
				$operasi_sdhi = pembagian($operasi, $total_tgl);
				$tbs_unit = get_count_traksi_sdhi($get_tbs_unit_sdhi, $region);
				$tbs_unit_sdhi = pembagian($tbs_unit, $total_tgl);
				$non_tbs_unit = get_count_traksi_sdhi($get_nontbs_unit_sdhi, $region);
				$non_tbs_unit_sdhi = pembagian($non_tbs_unit, $total_tgl);
				$tbs_sdhi_ton = get_hi_traksi('output', $get_tbs_ton_sdhi, $region);
				$tbs_ton = pembagian($tbs_sdhi_ton, $total_tgl);
				$non_tbs_sdhi_ton = get_hi_traksi('konversi', $get_nontbs_ton_sdhi, $region);
				$non_tbs_ton = pembagian($non_tbs_sdhi_ton, $total_tgl);
			}

			$tbs_ton_sdhi = bagi_1000($tbs_ton);
			$non_tbs_ton_sdhi = bagi_1000($non_tbs_ton);
			$total_sdhi = $tbs_ton_sdhi + $non_tbs_ton_sdhi;

			$persen_tbs_sdhi = ach($tbs_ton_sdhi, $total_sdhi);

			$data[$key] += [
				'populasi' => $populasi,
				'operasi_hi' => $operasi_hi,
				'tbs_unit_hi' => $tbs_unit_hi,
				'non_tbs_unit_hi' => $non_tbs_unit_hi,
				'total_hi' => $total_hi,
				'tbs_ton_hi' => $tbs_ton_hi,
				'non_tbs_ton_hi' => $non_tbs_ton_hi,
				'persen_tbs_hi' => $persen_tbs_hi,
				'operasi_sdhi' => $operasi_sdhi,
				'tbs_unit_sdhi' => $tbs_unit_sdhi,
				'non_tbs_unit_sdhi' => $non_tbs_unit_sdhi,
				'total_sdhi' => $total_sdhi,
				'tbs_ton_sdhi' => $tbs_ton_sdhi,
				'non_tbs_ton_sdhi' => $non_tbs_ton_sdhi,
				'persen_tbs_sdhi' => $persen_tbs_sdhi,
			];
		}

		foreach ($data as $key => $row) {
			$nama_region = $row['nama_region'];
			$style = strukturColorTraksi($key, $nama_region);

			$bg = $style['bg'];
			$bold = $style['bold'];
		?>
			<tr style="border: 1px solid black;font-weight:<?= $bold ?>;background-color:<?= $bg ?>">
				<td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;font-weight:<?= $bold ?>;background-color:<?= $bg ?>"><?= uk($row['nama_region']); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;font-weight:<?= $bold ?>;background-color:<?= $bg ?>"><?= $row['populasi'] == 0 ? '' : number_format($row['populasi'], 0, ',', '.'); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;"><?= $row['operasi_hi'] == 0 ? '' : number_format($row['operasi_hi'], 0, ',', '.'); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;"><?= $row['tbs_unit_hi'] == 0 ? '' : number_format($row['tbs_unit_hi'], 0, ',', '.'); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;"><?= $row['non_tbs_unit_hi'] == 0 ? '' : number_format($row['non_tbs_unit_hi'], 0, ',', '.'); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;"><?= $row['total_hi'] == 0 ? '' : number_format($row['total_hi'], 0, ',', '.'); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;"><?= $row['tbs_ton_hi'] == 0 ? '' : number_format($row['tbs_ton_hi'], 0, ',', '.'); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;"><?= $row['non_tbs_ton_hi'] == 0 ? '' : number_format($row['non_tbs_ton_hi'], 0, ',', '.'); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bg ? $bg : '#FFC' ?>;font-weight:bold""><?= $row['persen_tbs_hi'] == '0.00' ? '' : number_format($row['persen_tbs_hi'], 2, ',', '.'); ?></td>
                    <td class=" td" style="vertical-align:middle;text-align:right;"><?= $row['operasi_sdhi'] == 0 ? '' : number_format($row['operasi_sdhi'], 0, ',', '.'); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;"><?= $row['tbs_unit_sdhi'] == 0 ? '' : number_format($row['tbs_unit_sdhi'], 0, ',', '.'); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;"><?= $row['non_tbs_unit_sdhi'] == 0 ? '' : number_format($row['non_tbs_unit_sdhi'], 0, ',', '.'); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;"><?= $row['total_sdhi'] == 0 ? '' : number_format($row['total_sdhi'], 0, ',', '.'); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;"><?= $row['tbs_ton_sdhi'] == 0 ? '' : number_format($row['tbs_ton_sdhi'], 0, ',', '.'); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;"><?= $row['non_tbs_ton_sdhi'] == 0 ? '' : number_format($row['non_tbs_ton_sdhi'], 0, ',', '.'); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bg ? $bg : '#FFC' ?>;font-weight:bold""><?= $row['persen_tbs_sdhi'] == '0.00' ? '' : number_format($row['persen_tbs_sdhi'], 2, ',', '.'); ?></td>
                  </tr>
                <?php } ?>
              </tbody>
</table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>