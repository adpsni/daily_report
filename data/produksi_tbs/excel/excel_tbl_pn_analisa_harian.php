<?php
include '../../conn.php';
include '../../comp_ip.php';
include '../../fungsi_new.php';
include '../../api/oss.php';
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
// $pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");
// if (mysqli_num_rows($pu0) == 0) {
// 	if ($user_name == 'Administrator' or $user_name == 'Admin') {
// 		$pu = 'BGA';
// 	} else {
// 		$pu = $user_name;
// 	}
// } else {
// 	$pu = $pu;
// }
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
$tsdhi = sdhi($w0);
$bi = 'b' . $bln1;
$bl = 'b' . $bln2;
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
$bb = array('JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGT', 'SEP', 'OKT', 'NOV', 'DES');
if ($w0 <= 10) {
	$wa = 1;
	$wb = 10;
} else {
	$wa = 1;
	$wb = $w0;
}
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Analisa Produksi.xls");
?>
<h1>Monitoring Management Panen Harian</h1>
Periode : <?php echo $bln_text . ' ' . $thn1; ?>
<br>
Tanggal : <?php echo $pi; ?>
<br>
<table cellpadding="0" cellspacing="0" border="1" class="display" id="example">
	<thead class="bg-primary">
		<tr class="text-white" style="background:#ccff99">
			<th class="text-white bg-primary" style="position: sticky; left: 0; z-index: 3;vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="3">RUT</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="3"><br>LUAS<br>TM</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="3">SPH</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="3">Target<br>Luas<br>Panen</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="3" rowspan="2">Ton</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="3" rowspan="2">Luas Dipanen</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="3" rowspan="2">Hancak Tidak Tuntas</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="3" rowspan="2">Pusingan >9 hari</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="3" rowspan="2">TK Panen</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="6">Output TK Panen</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="3" rowspan="2">% HKE</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="3" rowspan="2">AKP (%)</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="3" rowspan="2">Restan (Ton)</th>
		<tr style="background:#ccff99">
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="3">Kg/ HK</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="3">Ha/ HK</th>
		<tr style="background:#ccff99">
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">HL</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">Hi</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99"></th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">HL</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">Hi</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99"></th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">HL</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">Hi</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99"></th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">HL</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">Hi</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99"></th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">HL</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">Hi</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99"></th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">HL</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">Hi</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99"></th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">HL</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">Hi</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99"></th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">HL</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">Hi</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99"></th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">HL</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">Hi</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99"></th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">HL</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99">Hi</th>
			<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#ccff99"></th>
		</tr>
	</thead>
	<tbody>
	  <?php
                $no = 0;
                $tahun_sekarang = date('Y');
                $data_reg = get_estate($pu);
                $rg = $data_reg['data_region'];
                $where = $data_reg['where'];
                $field = field('Estate');
                $field_harian = $field['hari'];
                $field_bulanan = $field['bulan'];

                $fields_atp = [];
                $fields_rtp = [];
                for ($i = 1; $i <= $bln1; $i++) {
                  $fields_atp[] = "atp_rpt$i";
                  $fields_rtp[] = "rtp_rpt$i";
                }
                $sum_atp = implode("+", $fields_atp);
                $sum_rtp = implode("+", $fields_rtp);

                $tbl_est_ha_tsm_thi = mysqli_query($conn_monthly, "SELECT a.nama_provinsi AS id_lokasi, a.cluster_region, a.class, a.nama_region AS id_region, a.kelompok, a.status, a.nama_unit AS estate, IFNULL(sum_tsm,0) - IFNULL(b.sum_atp,0) AS actual, IFNULL(sum_tsm,0) - IFNULL(b.sum_rtp,0) AS rencana FROM master_data.master_unit_usaha a
                LEFT JOIN ( SELECT unit, tahun, SUM($bi) AS sum_tsm FROM db_monthly_report.tbl_monthly_estate WHERE tahun='$thn1' AND id_detail='ESTLSTM' GROUP BY unit, tahun) c ON c.unit = a.nama_unit AND c.tahun='$thn1'
                LEFT JOIN (SELECT unit, tahun, SUM($sum_atp) AS sum_atp, SUM($sum_rtp) AS sum_rtp FROM db_monthly_report.tbl_blok_replanting WHERE tahun='$thn1'GROUP BY unit, tahun) b ON b.unit = a.nama_unit AND b.tahun='$thn1' WHERE a.kelompok='Divisi'AND a.status='Y' AND a.tahun='$tahun_sekarang' AND $where ");

                $tabel_pb_rut = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.id_detail='RUTT' AND $where");

                if ($thn1 == 2025 && $bln1 >= 10) {
                  $tgl_hi = date("Y-m-d", strtotime($pi));
                  $tgl_hl = date("Y-m-d", strtotime($pl));
                  $data_luas_panen = luas_and_puspanen_oss($pu, $tgl_hi, $tgl_hl);
                  $luas_panen_actual =  $data_luas_panen['luas_panen_aktual'];
                  $pus_9 =  $data_luas_panen['pus_9'];
                  $taksasi = taksasi_oss($pu, $tgl_hi, $tgl_hl);
                  $luas_panen_taksasi =  $taksasi['luas_panen_taksasi'];
                  $lhk = lhk_oss($pu, $tgl_hi, $tgl_hl);
                  $tk_panen =  $lhk['tk_hadir'];
                  $tbl_tkps = $lhk['tk_tersedia'];
                  $tabel_panen_harian_restan =  $lhk['restan_kg'];
                  $jjpn =  $lhk['janjang_panen'];
                } elseif ($thn1 > 2025) {
                  $tgl_hi = date("Y-m-d", strtotime($pi));
                  $tgl_hl = date("Y-m-d", strtotime($pl));
                  $data_luas_panen = luas_and_puspanen_oss($pu, $tgl_hi, $tgl_hl);
                  $luas_panen_actual =  $data_luas_panen['luas_panen_aktual'];
                  $pus_9 =  $data_luas_panen['pus_9'];
                  $taksasi = taksasi_oss($pu, $tgl_hi, $tgl_hl);
                  $luas_panen_taksasi =  $taksasi['luas_panen_taksasi'];
                  $lhk = lhk_oss($pu, $tgl_hi, $tgl_hl);
                  $tk_panen =  $lhk['tk_hadir'];
                  $tbl_tkps = $lhk['tk_tersedia'];
                  $tabel_panen_harian_restan =  $lhk['restan_kg'];
                  $jjpn =  $lhk['janjang_panen'];
                } else {
                  $luas_panen_actual = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='LSPN' AND $where");

                  $hancak = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='HTKS' AND $where");

                  $pus_9 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PUS9' AND $where");

                  $tk_panen = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='TKPN' AND $where");

                  $tbl_tkps = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='TKPS' AND $where");
                  $tabel_panen_harian_restan = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='RSTN' AND $where");

                  $jjpn = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='JJPN' AND $where");
                }

                $tabel_pkkt = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PKKT' AND $where");

                $tabel_produksi_harian = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");



                $tgl_hi = date("Y-m-d", strtotime($pi));
                $tbl_tgpn_hi = mysqli_query($conn, "SELECT b.tanggal_transaksi, a.nama_provinsi as id_lokasi,a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.divisi, b.luas_panen_normal  FROM master_data.master_unit_usaha a INNER JOIN oss.db_taksasi_panen b ON b.divisi = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tanggal_transaksi='$tgl_hi'AND $where");

                if ($db_unit->num_rows > 0) {
                  $rg = order_unit($pu, $db_unit);
                }

                $data = [];
                foreach ($rg as $key => $tp) {
                  $data[$key] = $tp;
                  $region = $tp['nama_region'];
                  $no++;

                  $rut = get_sum_bi_avarage($bi, $tabel_pb_rut, $region);
                  $data[$key] += ['rut' => $rut];

                  $lstm = get_sum_bi2('actual', $tbl_est_ha_tsm_thi, $region);
                  $tgpn = get_tgpn_oss($tbl_tgpn_hi, $region, 'luas_panen_normal');
                  // $lstm = get_bi_estate_id($tabel_panen_bulan, $region, 'LSTM', $bi);
                  $jpkk = get_sum_bi2($bi, $tabel_pkkt, $region);
                  $spht = get_bi_estate_id($tabel_panen_bulan, $region, 'SPHT', $bi);
                  $spht = pembagian($jpkk, $lstm);
                  $data[$key] += ['luas' => $luas, 'lstm' => $lstm, 'tgpn' => $tgpn, 'spht' => $spht];

                  $hi_hl = get_sum_hi_hl($ptg1, $ptg2, $tabel_produksi_harian, $region);
                  $prhi = $hi_hl['hi'];
                  $prhl = $hi_hl['hl'];
                  $data[$key] += ['prhi' => $prhi, 'prhl' => $prhl];


                  $lshi = get_sum_hi($ptg1, $luas_panen_actual, $region);
                  $lshl = get_sum_hi($ptg2, $luas_panen_actual, $region);
                   $hi_hl = get_sum_hi_hl($ptg1, $ptg2, $tabel_panen_harian_restan, $region);
                  if ($thn1 == 2025 && $bln1 >= 10) {
                    $tthi = get_sum_hi_3($ptg1, $luas_panen_taksasi, $luas_panen_actual, $region);
                    $tthl = get_sum_hi_3($ptg2, $luas_panen_taksasi, $luas_panen_actual, $region);

                    $rshi = pembagian($hi_hl['hi'], 1000);
                    $rshl = pembagian($hi_hl['hl'], 1000);
                  } elseif ($thn1 > 2025) {
                    $tthi = get_sum_hi_3($ptg1, $luas_panen_taksasi, $luas_panen_actual, $region);
                    $tthl = get_sum_hi_3($ptg2, $luas_panen_taksasi, $luas_panen_actual, $region);
                    $rshi = pembagian($hi_hl['hi'], 1000);
                    $rshl = pembagian($hi_hl['hl'], 1000);
                  } else {
                    $tthi = get_sum_hi($ptg1, $hancak, $region);
                    $tthl = get_sum_hi($ptg2, $hancak, $region);
                    $rshi =$hi_hl['hi'];
                    $rshl = $hi_hl['hl'];
                  }
                  $pphi = get_sum_hi($ptg1, $pus_9, $region);
                  $pphl = get_sum_hi($ptg2, $pus_9, $region);

                  $tkhi = get_sum_hi($ptg1, $tk_panen, $region);
                  $tkhl = get_sum_hi($ptg2, $tk_panen, $region);

                  $tshi = get_sum_hi($ptg1, $tbl_tkps, $region);
                  $tshl = get_sum_hi($ptg2, $tbl_tkps, $region);



                  $jjgi = get_sum_hi($ptg1, $jjpn, $pu);
                  $jjgl = get_sum_hi($ptg2, $jjpn, $pu);

                  $d = [
                    'lshi' => $lshi,
                    'lshl' => $lshl,
                    'tthi' => $tthi,
                    'tthl' => $tthl,
                    'pphi' => $pphi,
                    'pphl' => $pphl,
                    'tkhi' => $tkhi,
                    'tkhl' => $tkhl,
                    'tshi' => $tshi,
                    'tshl' => $tshl,
                    'rshi' => $rshi,
                    'rshl' => $rshl,
                    'jjgi' => $jjgi,
                    'jjgl' => $jjgl
                  ];
                  $data[$key] += $d;

                  if ($jjgi == 0 or $lshi == 0 or $spht == 0) {
                    $akpi = 0;
                    $data[$key] += ['akpi' => $akpi];
                  } else {
                    $akpi = ($jjgi / ($lshi * $spht)) * 100;
                    $data[$key] += ['akpi' => $akpi];
                  }
                  if ($jjgl == 0 or $lshl == 0 or $spht == 0) {
                    $akpl = 0;
                    $data[$key] += ['akpl' => $akpl];
                  } else {
                    $akpl = ($jjgl / ($lshl * $spht)) * 100;
                    $data[$key] += ['akpl' => $akpl];
                  }
                  if ($prhi == 0 or $tkhi == 0) {
                    $kg_hkhi = 0;
                    $data[$key] += ['kg_hkhi' => $kg_hkhi];
                  } else {
                    $kg_hkhi = ($prhi / $tkhi) * 1000;
                    $data[$key] += ['kg_hkhi' => $kg_hkhi];
                  }
                  if ($prhl == 0 or $tkhl == 0) {
                    $kg_hkhl = 0;
                    $data[$key] += ['kg_hkhl' => $kg_hkhl];
                  } else {
                    $kg_hkhl = ($prhl / $tkhl) * 1000;
                    $data[$key] += ['kg_hkhl' => $kg_hkhl];
                  }
                  if ($lshi == 0 or $tkhi == 0) {
                    $ha_hkhi = 0;
                    $data[$key] += ['ha_hkhi' => $ha_hkhi];
                  } else {
                    $ha_hkhi = $lshi / $tkhi;
                    $data[$key] += ['ha_hkhi' => $ha_hkhi];
                  }
                  if ($lshl == 0 or $tkhl == 0) {
                    $ha_hkhl = 0;
                    $data[$key] += ['ha_hkhl' => $ha_hkhl];
                  } else {
                    $ha_hkhl = $lshl / $tkhl;
                    $data[$key] += ['ha_hkhl' => $ha_hkhl];
                  }
                  if ($tshi == 0 or $tkhi == 0) {
                    $hkehi = 0;
                    $data[$key] += ['hkehi' => $hkehi];
                  } else {
                    $hkehi = ($tkhi / $tshi) * 100;
                    $data[$key] += ['hkehi' => $hkehi];
                  }
                  if ($tshl == 0 or $tkhl == 0) {
                    $hkehl = 0;
                    $data[$key] += ['hkehl' => $hkehl];
                  } else {
                    $hkehl = ($tkhl / $tshl) * 100;
                    $data[$key] += ['hkehl' => $hkehl];
                  }
                }
		foreach ($data as $key => $row) {
			$style = strukturColor($key, $row['nama_region'], $pu, 'bold');
			$bb = $style['bb'];
			$tebal = $style['tebal'];
		?>
			<tr style="border: 1px solid black;font-weight:<?= $tebal ?>">
				<td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?= $bb ?>"><?= uk($row['nama_region']); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
					<?= ($row['rut'] == 0) ? '' : str_replace($tt, $km, $row['rut']); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
					<?= ($row['lstm'] == 0) ? '' : str_replace($tt, $km, $row['lstm']); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
					<?= ($row['spht'] == 0) ? '' :  str_replace($tt, $km, $row['spht']); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
					<?= ($row['tgpn'] == 0) ? '' : str_replace($tt, $km, $row['tgpn']); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
					<?= ($row['prhl'] == 0) ? '' : str_replace($tt, $km, $row['prhl']); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
					<?= ($row['prhi'] == 0) ? '' : str_replace($tt, $km, $row['prhi']); ?></td>
				<td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?= $bb ?>;color:
                        <?= (($row['prhi'] - $row['prhl']) < 0) ? '#F00' : '#0F0'; ?>">
					<?= (($row['prhi'] - $row['prhl']) < 0) ? '▼' : ((($row['prhi'] - $row['prhl']) > 0) ? '▲' : '') ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
					<?= ($row['lshl'] == 0) ? '' : str_replace($tt, $km, $row['lshl']); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
					<?= ($row['lshi'] == 0) ? '' : str_replace($tt, $km, $row['lshi']); ?></td>

				<td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?= $bb ?>;color:
                        <?= (($row['lshi'] - $row['lshl']) < 0) ? '#F00' : '#0F0' ?>">
					<?= (($row['lshi'] - $row['lshl']) < 0) ? '▼' : ((($row['lshi'] - $row['lshl']) > 0) ? '▲' : ''); ?></td>

				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
					<?= ($row['tthl'] == 0) ? '' : str_replace($tt, $km, $row['tthl']); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
					<?= ($row['tthi'] == 0) ? '' : str_replace($tt, $km, $row['tthi']); ?></td>
				<td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?= $bb ?>;color:<?= (($row['tthi'] - $row['tthl']) > 0) ? '#F00' : '#0F0'; ?>">
					<?= (($row['tthi'] - $row['tthl']) > 0) ? '▲' : ((($row['tthi'] - $row['tthl']) < 0) ? '▼' : '')   ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
					<?= ($row['pphl'] == 0) ? '' : str_replace($tt, $km, $row['pphl']); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
					<?= ($row['pphi'] == 0) ? '' : str_replace($tt, $km, $row['pphi']); ?></td>
				<td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?= $bb ?>;color:<?= (($row['pphi'] - $row['pphl']) > 0) ? '#F00' : '#0F0' ?>">
					<?= (($row['pphi'] - $row['pphl']) > 0) ? '▲' : ((($row['pphi'] - $row['pphl']) < 0) ? '▼' : '') ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
					<?= ($row['tkhl'] == 0) ? '' : str_replace($tt, $km, $row['tkhl']) ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
					<?= ($row['tkhi'] == 0) ? '' : str_replace($tt, $km, $row['tkhi']); ?></td>
				<td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?= $bb ?>;color:<?= (($row['tkhi'] - $row['tkhl']) < 0) ? '#F00' : '#0F0'; ?>">
					<?= (($row['tkhi'] - $row['tkhl']) < 0) ? '▼' : ((($row['tkhi'] - $row['tkhl']) > 0) ? '▲' : '') ?></td>

				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= ($row['kg_hkhl'] == 0) ? '' : str_replace($tt, $km, $row['kg_hkhl']); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= ($row['kg_hkhi'] == 0) ? '' : str_replace($tt, $km, $row['kg_hkhi']); ?></td>
				<td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?= $bb ?>;color:<?= (($row['kg_hkhi'] - $row['kg_hkhl']) < 0) ? '#F00' : '#0F0' ?>">
					<?= (($row['kg_hkhi'] - $row['kg_hkhl']) < 0) ? '▼' : ((($row['kg_hkhi'] - $row['kg_hkhl']) > 0) ? '▲' : '') ?></td>

				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
					<?= ($row['ha_hkhl'] == 0) ? '' : str_replace($tt, $km, $row['ha_hkhl']); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
					<?= ($row['ha_hkhi'] == 0) ? '' : str_replace($tt, $km, $row['ha_hkhi']); ?></td>
				<td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?= $bb ?>;color:<?= (($row['ha_hkhi'] - $row['ha_hkhl']) < 0) ? '#F00' : '#0F0' ?>">
					<?= (($row['ha_hkhi'] - $row['ha_hkhl']) < 0) ? '▼' : ((($row['ha_hkhi'] - $row['ha_hkhl']) > 0) ? '▲' : '') ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
					<?= ($row['hkehl'] == 0) ? '' : str_replace($tt, $km, $row['hkehl']); ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
					<?= ($row['hkehi'] == 0) ? '' : str_replace($tt, $km, $row['hkehi']); ?></td>
				<td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?= $bb ?>;color:<?= (($row['hkehi'] - $row['hkehl']) < 0) ? '#F00' : '#0F0'; ?>">
					<?= (($row['hkehi'] - $row['hkehl']) < 0) ? '▼' : ((($row['hkehi'] - $row['hkehl']) > 0) ? '▲' : '') ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
					<?= ($row['akpl'] == 0) ? '' : str_replace($tt, $km, $row['akpl']) ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
					<?= ($row['akpi'] == 0) ? '' : str_replace($tt, $km, $row['akpi']) ?></td>
				<td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?= $bb ?>;color:<?= (($row['akpi'] - $row['akpl']) < 0) ? '#F00' : '#0F0' ?>">
					<?= (($row['akpi'] - $row['akpl']) < 0) ? '▼' : ((($row['akpi'] - $row['akpl']) > 0) ? '▲' : '') ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
					<?= ($row['rshl'] == 0) ? '' : str_replace($tt, $km, $row['rshl']) ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
					<?= ($row['rshi'] == 0) ? '' : str_replace($tt, $km, $row['rshi']) ?></td>
				<td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?= $bb ?>;color:<?= (($row['rshi'] - $row['rshl']) > 0) ? '#F00' : '#0F0' ?>">
					<?= (($row['rshi'] - $row['rshl']) > 0) ? '▲' : ((($row['rshi'] - $row['rshl']) < 0) ? '▼' : '')  ?></td>
			</tr>

		<?php
		} ?>
	</tbody>
</table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>