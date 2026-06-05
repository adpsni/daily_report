<?php
include '../../conn.php';
include '../../fungsi_new.php';
include '../../api/oss.php';
// if (isset($_GET['prd_link'])) {
$pu = $_GET["pu"];
$pi = $_GET["pi"];
$pl = date("d-m-Y", strtotime('-1 day', strtotime($pi)));
$pst_prd = $_GET["prd_link"];


$w0 = substr($pi, 0, 2);
$w1 = substr($pl, 0, 2);
$xb0 = substr($pi, 3, 2);
$xb1 = substr($pl, 3, 2);
$thn1 = substr($pi, 6, 4);
$thkt = substr($pl, 6, 4);
if (substr($w0, 0, 1) == 0) {
  $ptg1 = 'tgl' . substr($w0, 1);
  $tanggal = substr($w0, 1);
} else {
  $ptg1 = 'tgl' . $w0;
  $tanggal = $w0;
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
if ($bln1 == '1') {
  $bln2 = '0';
} else {
  $bln2 = $bln1 - 1;
}
$thn2 = $thn1 - 1;


$tsdhi = sdhi($w0);
$bl = 'b' . $bln2;
$bi = 'b' . $bln1;
$sbl = sdbl($bln1);
$sebulan = sbln($bln1);
$eshow = esum($pu);
$mshow = msum($pu);

$tahun_sekarang = date('Y');
$data_reg = get_estate($pu);
$rg = $data_reg['data_region'];
$where = $data_reg['where'];

$field = field('Estate');
$field_harian = $field['hari'];
$field_bulanan = $field['bulan'];

$fr0 = mysqli_query($conn, "SELECT ket as ket FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl ='$tanggal'");

// MANAGEMENT PANEN
// LIKE CONCAT(a.nama_unit, '%')
$fields_atp = [];
$fields_rtp = [];
for ($i = 1; $i <= $bln1; $i++) {
  $fields_atp[] = "atp_rpt$i";
  $fields_rtp[] = "rtp_rpt$i";
}
$sum_atp = implode("+", $fields_atp);
$sum_rtp = implode("+", $fields_rtp);


$tbl_lstm = mysqli_query($conn_monthly, "SELECT a.nama_provinsi AS id_lokasi, a.cluster_region, a.class, a.nama_region AS id_region, a.kelompok, a.status, a.nama_unit AS estate, IFNULL(sum_tsm,0) - IFNULL(b.sum_atp,0) AS actual, IFNULL(sum_tsm,0) - IFNULL(b.sum_rtp,0) AS rencana FROM master_data.master_unit_usaha a
                LEFT JOIN ( SELECT unit, tahun, SUM($bi) AS sum_tsm FROM db_monthly_report.tbl_monthly_estate WHERE tahun='$thn1' AND id_detail='ESTLSTM' GROUP BY unit, tahun) c ON c.unit = a.nama_unit AND c.tahun='$thn1'
                LEFT JOIN (SELECT unit, tahun, SUM($sum_atp) AS sum_atp, SUM($sum_rtp) AS sum_rtp FROM db_monthly_report.tbl_blok_replanting WHERE tahun='$thn1'GROUP BY unit, tahun) b ON b.unit = a.nama_unit AND b.tahun='$thn1' WHERE a.kelompok='Divisi'AND a.status='Y' AND a.tahun='$tahun_sekarang' AND $where ");

if ($thn1 == 2025 && $bln1 >= 10) {
  $tgl_hi = date("Y-m-d", strtotime($pi));
  $tgl_hl = date("Y-m-d", strtotime($pl));
  $array_data = luas_and_puspanen_oss($pu, $tgl_hi, $tgl_hl);
  $tbl_luas_panen =  $array_data['luas_panen_aktual'];
  $tbl_pus =  $array_data['pus_9'];

  $data_lhk = lhk_oss($pu, $tgl_hi, $tgl_hl);
  $tbl_tkpanen =  $data_lhk['tk_hadir'];
  $tbl_tkps =  $data_lhk['tk_tersedia'];
  $tbl_restan =  $data_lhk['restan_kg'];
  $jjpn =  $data_lhk['janjang_panen'];

  $data_taksasi = taksasi_oss($pu, $tgl_hi, $tgl_hl);
  $tbl_luas_panen_taksasi = $data_taksasi['luas_panen_taksasi'];
} elseif ($thn1 > 2025) {
  $tgl_hi = date("Y-m-d", strtotime($pi));
  $tgl_hl = date("Y-m-d", strtotime($pl));
  $array_data = luas_and_puspanen_oss($pu, $tgl_hi, $tgl_hl);
  $tbl_luas_panen =  $array_data['luas_panen_aktual'];
  $tbl_pus =  $array_data['pus_9'];

  $data_lhk = lhk_oss($pu, $tgl_hi, $tgl_hl);
  $tbl_tkpanen =  $data_lhk['tk_hadir'];
  $tbl_tkps =  $data_lhk['tk_tersedia'];
  $tbl_restan =  $data_lhk['restan_kg'];
  $jjpn =  $data_lhk['janjang_panen'];

  $data_taksasi = taksasi_oss($pu, $tgl_hi, $tgl_hl);
  $tbl_luas_panen_taksasi = $data_taksasi['luas_panen_taksasi'];
} else {
  $tbl_luas_panen = mysqli_query($conn_master, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='LSPN' AND $where");
  $tbl_pus = mysqli_query($conn_master, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PUS9' AND $where");
  $tbl_tkpanen = mysqli_query($conn_master, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='TKPN' AND $where");
  $tbl_tkps = mysqli_query($conn_master, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='TKPS' AND $where");

  $tbl_restan = mysqli_query($conn_master, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='RSTN' AND $where");

  $jjpn = mysqli_query($conn_master, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='jjpn' AND $where");
  $tbl_hancak = mysqli_query($conn_master, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='HTKS' AND $where");
}


$tbl_produksi_harian = mysqli_query($conn_master, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");



$tgl_hi = date("Y-m-d", strtotime($pi));
$tbl_tgpn_hi = mysqli_query($conn, "SELECT b.tanggal_transaksi, a.nama_provinsi as id_lokasi,a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.divisi, b.luas_panen_normal  FROM master_data.master_unit_usaha a INNER JOIN oss.db_taksasi_panen b ON b.divisi = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tanggal_transaksi='$tgl_hi'AND $where");

$tgl_hl = date("Y-m-d", strtotime('-1 day', strtotime($pi)));
$tbl_tgpn_hl = mysqli_query($conn, "SELECT b.tanggal_transaksi, a.nama_provinsi as id_lokasi,a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.divisi, b.luas_panen_normal  FROM master_data.master_unit_usaha a INNER JOIN oss.db_taksasi_panen b ON b.divisi = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tanggal_transaksi='$tgl_hl'AND $where");

// MUTU BUAH
$tbl_ripe = mysqli_query($conn_master, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='RPNS' AND $where");

$tbl_unripe = mysqli_query($conn_master, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='UNRP' AND $where");

$tbl_undripe = mysqli_query($conn_master, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='UNDR' AND $where");

$tbl_overipe = mysqli_query($conn_master, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='OVER' AND $where");

$tbl_brondol = mysqli_query($conn_master, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='LOSE' AND $where");

$tbl_kontaminasi = mysqli_query($conn_master, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='KONT' AND $where");

// BUDGET AKTUAL


$tbl_budget = mysqli_query($conn_master, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Budget' and b.id_detail='PRDT' AND $where");
// AKP

// $tbl_lstm = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='LSTM' AND $where");

$tabel_pkkt = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PKKT' AND $where");

$list = [['type' => 1, 'list' => ''], ['type' => 2, 'list' => '▶ Management Panen'], ['type' => 3, 'list' => '▶ Mutu Buah']];

$data_list = [];
foreach ($list as $key => $val) {
  $data_list[$key] = ['type' => $val['type'], 'list' => $val['list']];
  if ($val['type'] == 1) {
    $ket = mysqli_fetch_array($fr0);
    $budget = get_sum_hi($ptg1, $tbl_budget, $pu);
    if ($ptg1 == 'tgl1') {
      $budget_hl = 0;
    } else {
      $budget_hl = get_sum_hi($ptg2, $tbl_budget, $pu);
    }
    foreach ($fr0 as $r) {
      $ket = $r['ket'];
    }

    if ($ket == '') {
      $budget = $budget;
    } else {
      $budget = '';
    }
    $aktual_hi = get_sum_hi($ptg1, $tbl_produksi_harian, $pu);
    $aktual_hl = get_sum_hl($ptg2, $tbl_produksi_harian, $pu);
    $aktual_var = $aktual_hi - $aktual_hl;

    $persentase = bagi_kali_2v_100($aktual_hi, $budget);
    $ach_budget_hi = bagi_kali_2v_100($aktual_hi, $budget);
    $ach_budget_hl = bagi_kali_2v_100($aktual_hl, $budget_hl);

    $ach_budget_var = $ach_budget_hi - $ach_budget_hl;

    $aktual_hi = number_format($aktual_hi, 0, ',', '.');
    $aktual_hl = number_format($aktual_hl, 0, ',', '.');
    $aktual_var = number_format($aktual_var, 0, ',', '.');
    $budget = number_format($budget, 0, ',', '.');
    $budget_hl = number_format($budget_hl, 0, ',', '.');
    $ach_budget_hi = number_format($ach_budget_hi, 2, ',', '.');
    $ach_budget_hl = number_format($ach_budget_hl, 2, ',', '.');
    $ach_budget_var = number_format($ach_budget_var, 2, ',', '.');
    $budget_var = 0;
    if ($budget_var > 0) {
      $color_budget = 'text-dark';
    } elseif ($budget_var < 0) {
      $color_budget = 'text-danger';
    } else {
      $color_budget = 'text-white';
    }

    if ($aktual_var > 0) {
      $color_aktual = 'text-dark';
    } elseif ($aktual_var < 0) {
      $color_aktual = 'text-danger';
    } else {
      $color_aktual = 'text-white';
    }
    if ($ach_budget_var < 90) {
      $ach_color = 'text-danger';
      $bgColor = '#dbdbdb';
      $bold = 'bold';
      $padding = 'py-4';
    } elseif ($ach_budget_var > 99) {
      $ach_color = 'text-dark';
      $bgColor = '#dbdbdb';
      $bold = 'bold';
      $padding = 'py-4';
    }
    $data_list[$key] += ['detail_list' => [
      ['nama' => 'Budget Produksi', 'sat' => 'Ton', 'hi' => $budget, 'url' => '', 'hl' => $budget_hl, 'var' => $budget_var, 'color' => $color_budget, 'bgColor' => '', 'bold' => '', 'padding' => ''],
      ['nama' => 'Aktual Produksi', 'sat' => 'Ton', 'url' => 'produksi_tbs_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=tbl_prod_int', 'hi' => $aktual_hi, 'hl' => $aktual_hl, 'var' => $aktual_var, 'color' => $color_aktual, 'bgColor' => '', 'bold' => '', 'padding' => ''],
      ['nama' => 'Ach Budget', 'sat' => '%', 'hi' => $ach_budget_hi, 'url' => '', 'hl' => $ach_budget_hl, 'var' => $ach_budget_var, 'color' => $ach_color, 'bgColor' => $bgColor, 'bold' => $bold, 'padding' => $padding]
    ]];
  } elseif ($val['type'] == 2) {
    $hi_rstn = get_sum_hi($ptg1, $tbl_restan, $pu);
    $hl_rstn = get_sum_hi($ptg2, $tbl_restan, $pu);
    $restan_hi = pembagian($hi_rstn, 1000);
    $restan_hl = pembagian($hl_rstn, 1000);
    $restan_var = $restan_hi - $restan_hl;
    $restan_hi = number_format($restan_hi, 0, ',', '.');
    $restan_hl = number_format($restan_hl, 0, ',', '.');
    $restan_var = number_format($restan_var, 0, ',', '.');
    if ($restan_var > 0) {
      $color_restan = 'text-primary';
    } elseif ($restan_var < 0) {
      $color_restan = 'text-danger';
    } else {
      $color_restan = 'text-white';
    }
    $lstm = get_sum_bl('actual', $tbl_lstm, $pu);
    $jpkk = get_sum_bi2($bi, $tabel_pkkt, $pu);
    $spht = pembagian($jpkk, $lstm);

    // $spht = get_sum_bi_avarage($bi, $sphti, $pu);
    $jjgi = get_sum_hi($ptg1, $jjpn, $pu);
    $luas_panen = get_sum_hi($ptg1, $tbl_luas_panen, $pu);
    if ($jjgi == 0 or $luas_panen == 0 or $spht == 0) {
      $akpi_hi = 0;
    } else {
      $akpi_hi = ($jjgi / ($luas_panen * $spht)) * 100;
    }
    $jjgi = get_sum_hi($ptg2, $jjpn, $pu);
    $luas_panen = get_sum_hi($ptg2, $tbl_luas_panen, $pu);
    if ($jjgi == 0 or $luas_panen == 0 or $spht == 0) {
      $akpi_hl = 0;
    } else {
      $akpi_hl = ($jjgi / ($luas_panen * $spht)) * 100;
    }

    if ($akpi_hi == 0 || $akpi_hl == 0) {
      $akpi_var = 0;
    } else {
      $akpi_var = $akpi_hi - $akpi_hl;
    }
    $akpi_hi = number_format($akpi_hi, 0, ',', '.');
    $akpi_hl = number_format($akpi_hl, 0, ',', '.');
    $akpi_var = number_format($akpi_var, 0, ',', '.');
    if ($akpi_var > 0) {
      $color_akpi = 'text-primary';
    } elseif ($akpi_var < 0) {
      $color_akpi = 'text-danger';
    } else {
      $color_akpi = 'text-white';
    }

    $tgpn_hi = get_tgpn_oss($tbl_tgpn_hi, $pu, 'luas_panen_normal');
    $tgpn_hl = get_tgpn_oss($tbl_tgpn_hl, $pu, 'luas_panen_normal');
    $tgpn_var = $tgpn_hi - $tgpn_hl;
    if ($tgpn_var > 0) {
      $color_tgpn = 'text-primary';
    } elseif ($tgpn_var < 0) {
      $color_tgpn = 'text-danger';
    } else {
      $color_tgpn = 'text-white';
    }
    $tgpn_hi = number_format($tgpn_hi, 0, ',', '.');
    $tgpn_hl = number_format($tgpn_hl, 0, ',', '.');
    $tgpn_var = number_format($tgpn_var, 0, ',', '.');

    $luas_panen_hi = get_sum_hi($ptg1, $tbl_luas_panen, $pu);
    $luas_panen_hl = get_sum_hi($ptg2, $tbl_luas_panen, $pu);
    $luas_panen_var = $luas_panen_hi - $luas_panen_hl;
    $luas_panen_hi = number_format($luas_panen_hi, 0, ',', '.');
    $luas_panen_hl = number_format($luas_panen_hl, 0, ',', '.');
    $luas_panen_var = number_format($luas_panen_var, 0, ',', '.');
    if ($luas_panen_var > 0) {
      $color_panen = 'text-primary';
    } elseif ($luas_panen_var < 0) {
      $color_panen = 'text-danger';
    } else {
      $color_panen = 'text-white';
    }

    if ($thn1 == 2025 && $bln1 >= 10) {
      $hancak_hi = get_sum_hi_3($ptg1, $tbl_luas_panen_taksasi, $tbl_luas_panen, $pu);
      $hancak_hl = get_sum_hi_3($ptg2, $tbl_luas_panen_taksasi, $tbl_luas_panen, $pu);
    } elseif ($thn1 > 2025) {
      $hancak_hi = get_sum_hi_3($ptg1, $tbl_luas_panen_taksasi, $tbl_luas_panen, $pu);
      $hancak_hl = get_sum_hi_3($ptg2, $tbl_luas_panen_taksasi, $tbl_luas_panen, $pu);
    } else {
      $hancak_hi = get_sum_hi($ptg1, $tbl_hancak, $pu);
      $hancak_hl = get_sum_hi($ptg2, $tbl_hancak, $pu);
    }

    $hancak_var = $hancak_hi - $hancak_hl;
    $hancak_hi = number_format($hancak_hi, 0, ',', '.');
    $hancak_hl = number_format($hancak_hl, 0, ',', '.');
    $hancak_var = number_format($hancak_var, 0, ',', '.');

    if ($hancak_var > 0) {
      $color_hancak = 'text-danger';
    } elseif ($hancak_var < 0) {
      $color_hancak = 'text-primary';
    } else {
      $color_hancak = 'text-white';
    }

    $pusingan_hi = get_sum_hi($ptg1, $tbl_pus, $pu);
    $pusingan_hl = get_sum_hi($ptg2, $tbl_pus, $pu);
    $pusingan_var = $pusingan_hi - $pusingan_hl;
    $pusingan_hi = number_format($pusingan_hi, 0, ',', '.');
    $pusingan_hl = number_format($pusingan_hl, 0, ',', '.');
    $pusingan_var = number_format($pusingan_var, 0, ',', '.');
    if ($pusingan_var > 0) {
      $color_pusingan = 'text-danger';
    } elseif ($pusingan_var < 0) {
      $color_pusingan = 'text-primary';
    } else {
      $color_pusingan = 'text-white';
    }

    $tk_panen_hi = get_sum_hi($ptg1, $tbl_tkpanen, $pu);
    $tk_panen_hl = get_sum_hi($ptg2, $tbl_tkpanen, $pu);
    $tk_panen_var = $tk_panen_hi - $tk_panen_hl;
    $tk_panen_hi = number_format($tk_panen_hi, 0, ',', '.');
    $tk_panen_hl = number_format($tk_panen_hl, 0, ',', '.');
    $tk_panen_var = number_format($tk_panen_var, 0, ',', '.');
    if ($tk_panen_var > 0) {
      $color_tk_panen = 'text-primary';
    } elseif ($tk_panen_var < 0) {
      $color_tk_panen = 'text-danger';
    } else {
      $color_tk_panen = 'text-white';
    }

    $hasil_ouputpanen1 = get_sum_hi($ptg1, $tbl_tkpanen, $pu);
    $hasil_produksi1 = get_sum_hi($ptg1, $tbl_produksi_harian, $pu);
    $produksi1 = $hasil_produksi1 * 1000;
    if ($hasil_ouputpanen1 == 0 or $produksi1 == 0) {
      $output_panen_hi = 0;
    } else {
      $output_panen_hi = ($produksi1 / $hasil_ouputpanen1);
    }

    $hasil_ouputpanen2 = get_sum_hi($ptg2, $tbl_tkpanen, $pu);
    $hasil_produksi2 = get_sum_hi($ptg2, $tbl_produksi_harian, $pu);
    $produksi2 = $hasil_produksi2 * 1000;
    if ($hasil_ouputpanen2 == 0 or $produksi2 == 0) {
      $output_panen_hl = 0;
    } else {
      $output_panen_hl = ($produksi2 / $hasil_ouputpanen2);
    }
    $output_panen_var = $output_panen_hi - $output_panen_hl;
    $output_panen_hi =  number_format($output_panen_hi, 0, ',', '.');
    $output_panen_hl =  number_format($output_panen_hl, 0, ',', '.');
    $output_panen_var =  number_format($output_panen_var, 0, ',', '.');
    if ($output_panen_var > 0) {
      $color_output_panen = 'text-primary';
    } elseif ($output_panen_var < 0) {
      $color_output_panen = 'text-danger';
    } else {
      $color_output_panen = 'text-white';
    }

    $ashi1 = get_sum_hi($ptg1, $tbl_tkpanen, $pu);
    $tshi1 = get_sum_hi($ptg1, $tbl_tkps, $pu);
    if ($ashi1 == 0 or $tshi1 == 0) {
      $hke_hi = 0;
    } else {
      $hke_hi = ($ashi1 / $tshi1) * 100;
    }
    $ashi2 = get_sum_hi($ptg2, $tbl_tkpanen, $pu);
    $tshi2 = get_sum_hi($ptg2, $tbl_tkps, $pu);
    if ($ashi2 == 0 or $tshi2 == 0) {
      $hke_hl = 0;
    } else {
      $hke_hl = ($ashi2 / $tshi2) * 100;
    }
    $hke_var = $hke_hi - $hke_hl;
    $hke_hi = number_format($hke_hi, 0, ',', '.');
    $hke_hl = number_format($hke_hl, 0, ',', '.');
    $hke_var = number_format($hke_var, 0, ',', '.');
    if ($hke_var > 0) {
      $color_hke = 'text-primary';
    } elseif ($hke_var < 0) {
      $color_hke = 'text-danger';
    } else {
      $color_hke = 'text-white';
    }

    $url_produksi = 'produksi_tbs_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
    $url_harvesting = 'harvesting_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';

    $data_list[$key] += ['detail_list' => [
      ['nama' => 'Restan', 'sat' => 'Ton', 'url' => $url_produksi . 'tbl_restan', 'hi' => $restan_hi, 'hl' => $restan_hl, 'var' => $restan_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_restan],
      ['nama' => 'AKP', 'sat' => '%', 'url' => $url_produksi . 'tbl_pn_analisa_harian', 'hi' => $akpi_hi, 'hl' => $akpi_hl, 'var' => $akpi_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_akpi],
      ['nama' => 'Target Panen Normal', 'sat' => 'Ha', 'url' => $url_harvesting . 'tbl_pn_luaspanen', 'hi' => $tgpn_hi, 'hl' => $tgpn_hl, 'var' => $tgpn_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_tgpn],
      ['nama' => 'Luas Panen', 'sat' => 'Ha', 'url' => $url_harvesting . 'tbl_pn_luaspanen', 'hi' => $luas_panen_hi, 'hl' => $luas_panen_hl, 'var' => $luas_panen_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_panen],
      ['nama' => 'Tdk Tuntas', 'sat' => 'Ha', 'url' => $url_harvesting . 'tbl_pn_hancak', 'hi' => $hancak_hi, 'hl' => $hancak_hl, 'var' => $hancak_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_hancak],
      ['nama' => 'Pus. > 9 Hari', 'sat' => 'Ha', 'url' => $url_harvesting . 'tbl_pn_pus', 'hi' => $pusingan_hi, 'hl' => $pusingan_hl, 'var' => $pusingan_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_pusingan],
      ['nama' => 'TK Panen Inti', 'sat' => 'Org', 'url' => $url_harvesting . 'tbl_pn_tkpanen', 'hi' => $tk_panen_hi, 'hl' => $tk_panen_hl, 'var' => $tk_panen_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_tk_panen],
      ['nama' => 'Output Panen', 'sat' => 'Kg/Tk', 'url' => $url_harvesting . 'tbl_pn_putpanen', 'hi' => $output_panen_hi, 'hl' => $output_panen_hl, 'var' => $output_panen_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_output_panen],
      ['nama' => 'HKE', 'sat' => '%', 'url' => $url_harvesting . 'tbl_pn_hkepanen', 'hi' => $hke_hi, 'hl' => $hke_hl, 'var' => $hke_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_hke]
    ]];
  } else {

    $nol = 0;
    $ripe_hi = get_esum_hi_avg_mutubuah($ptg1, $tbl_ripe,  $tbl_produksi_harian, $pu);
    $ripe_hl = get_esum_hi_avg_mutubuah($ptg2, $tbl_ripe,  $tbl_produksi_harian, $pu);
    // $ripe_hi = get_esum_hi_avg($ptg1, $tbl_ripe, $pu);
    // $ripe_hl = get_esum_hi_avg($ptg2, $tbl_ripe, $pu);
    $ripe_var = $ripe_hi - $ripe_hl;
    $ripe_hi = $ripe_hi;
    $ripe_hl = $ripe_hl;
    $ripe_var = $ripe_var;
    if ($ripe_var > $nol) {
      $color_ripe = 'text-primary';
    } elseif ($ripe_var < $nol) {
      $color_ripe = 'text-danger';
    } else {
      $color_ripe = 'text-white';
    }
    $unripe_hi = get_esum_hi_avg_mutubuah($ptg1, $tbl_unripe,  $tbl_produksi_harian, $pu);
    $unripe_hl = get_esum_hi_avg_mutubuah($ptg2, $tbl_unripe,  $tbl_produksi_harian, $pu);
    // $unripe_hi = get_esum_hi_avg($ptg1, $tbl_unripe, $pu);
    // $unripe_hl = get_esum_hi_avg($ptg2, $tbl_unripe, $pu);
    $unripe_var = $unripe_hi - $unripe_hl;
    $unripe_hi = $unripe_hi;
    $unripe_hl = $unripe_hl;
    $unripe_var = $unripe_var;
    if ($unripe_var > $nol) {
      $color_unripe = 'text-danger';
    } elseif ($unripe_var < $nol) {
      $color_unripe = 'text-primary';
    } else {
      $color_unripe = 'text-white';
    }
    $underipe_hi = get_esum_hi_avg_mutubuah($ptg1, $tbl_undripe,  $tbl_produksi_harian, $pu);
    $underipe_hl = get_esum_hi_avg_mutubuah($ptg2, $tbl_undripe,  $tbl_produksi_harian, $pu);
    // $underipe_hi = get_esum_hi_avg($ptg1, $tbl_undripe, $pu);
    // $underipe_hl = get_esum_hi_avg($ptg2, $tbl_undripe, $pu);
    $underipe_var = $underipe_hi - $underipe_hl;
    $underipe_hi = $underipe_hi;
    $underipe_hl = $underipe_hl;
    $underipe_var = $underipe_var;
    if ($underipe_var > $nol) {
      $color_underipe = 'text-danger';
    } elseif ($underipe_var < $nol) {
      $color_underipe = 'text-primary';
    } else {
      $color_underipe = 'text-white';
    }
    $overipe_hi = get_esum_hi_avg_mutubuah($ptg1, $tbl_overipe,  $tbl_produksi_harian, $pu);
    $overipe_hl = get_esum_hi_avg_mutubuah($ptg2, $tbl_overipe,  $tbl_produksi_harian, $pu);
    // $overipe_hi = get_esum_hi_avg($ptg1, $tbl_overipe, $pu);
    // $overipe_hl = get_esum_hi_avg($ptg2, $tbl_overipe, $pu);
    $overipe_var = $overipe_hi - $overipe_hl;
    $overipe_hi = $overipe_hi;
    $overipe_hl = $overipe_hl;
    $overipe_var = $overipe_var;
    if ($overipe_var > $nol) {
      $color_overipe = 'text-danger';
    } elseif ($overipe_var < $nol) {
      $color_overipe = 'text-primary';
    } else {
      $color_overipe = 'text-white';
    }

    $brondol_hi = get_esum_hi_avg_mutubuah($ptg1, $tbl_brondol,  $tbl_produksi_harian, $pu);
    $brondol_hl = get_esum_hi_avg_mutubuah($ptg2, $tbl_brondol,  $tbl_produksi_harian, $pu);
    // $brondol_hi = get_esum_hi_avg($ptg1, $tbl_brondol, $pu);
    // $brondol_hl = get_esum_hi_avg($ptg2, $tbl_brondol, $pu);
    $brondol_var = $brondol_hi - $brondol_hl;
    $brondol_hi = $brondol_hi;
    $brondol_hl = $brondol_hl;
    $brondol_var = $brondol_var;
    if ($brondol_var > $nol) {
      $color_brondol = 'text-primary';
    } elseif ($brondol_var < $nol) {
      $color_brondol = 'text-danger';
    } else {
      $color_brondol = 'text-white';
    }

    $kontaminasi_hi = get_esum_hi_avg_mutubuah($ptg1, $tbl_kontaminasi,  $tbl_produksi_harian, $pu);
    $kontaminasi_hl = get_esum_hi_avg_mutubuah($ptg2, $tbl_kontaminasi,  $tbl_produksi_harian, $pu);
    // $kontaminasi_hi = get_esum_hi_avg($ptg1, $tbl_kontaminasi, $pu);
    // $kontaminasi_hl = get_esum_hi_avg($ptg2, $tbl_kontaminasi, $pu);
    $kontaminasi_var = $kontaminasi_hi - $kontaminasi_hl;
    $kontaminasi_hi = $kontaminasi_hi;
    $kontaminasi_hl = $kontaminasi_hl;
    $kontaminasi_var = $kontaminasi_var;
    if ($kontaminasi_var > $nol) {
      $color_kontaminasi = 'text-danger';
    } elseif ($kontaminasi_var < $nol) {
      $color_kontaminasi = 'text-primary';
    } else {
      $color_kontaminasi = 'text-white';
    }
    $url_mutubuah = 'mutu_buah_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
    $data_list[$key] += ['detail_list' => [
      ['nama' => 'Ripe', 'sat' => '%', 'url' => $url_mutubuah . 'tbl_mb_ripeness', 'hi' => $ripe_hi, 'hl' => $ripe_hl, 'var' => $ripe_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_ripe],
      ['nama' => 'Unripe', 'sat' => '%', 'url' => $url_mutubuah . 'tbl_mb_unripe', 'hi' => $unripe_hi, 'hl' => $unripe_hl, 'var' => $unripe_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_unripe],
      ['nama' => 'Underripe', 'sat' => '%', 'url' => $url_mutubuah . 'tbl_mb_underripe', 'hi' => $underipe_hi, 'hl' => $underipe_hl, 'var' => $underipe_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_underipe],
      ['nama' => 'Overripe', 'sat' => '%', 'url' => $url_mutubuah . 'tbl_mb_overripe', 'hi' => $overipe_hi, 'hl' => $overipe_hl, 'var' => $overipe_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_overipe],
      ['nama' => '% Brondol', 'sat' => '%', 'url' => $url_mutubuah . 'tbl_mb_brondolan', 'hi' => $brondol_hi, 'hl' => $brondol_hl, 'var' => $brondol_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_brondol],
      ['nama' => 'Kontaminasi', 'sat' => '%', 'url' => $url_mutubuah . 'tbl_mb_kontaminasi', 'hi' => $kontaminasi_hi, 'hl' => $kontaminasi_hl, 'var' => $kontaminasi_var, 'bgColor' => '', 'bold' => '', 'padding' => '', 'color' => $color_kontaminasi]
    ]];
  }
}





$item = 'RPNS';
$ripeness = mysqli_query($conn, "SELECT
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub1 ELSE 0 END) AS exce1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub2 ELSE 0 END) AS exce2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub1 ELSE 0 END) AS good1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub2 ELSE 0 END) AS good2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS sati1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS sati2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub1 ELSE 0 END) AS fair1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub2 ELSE 0 END) AS fair2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub1 ELSE 0 END) AS poor1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub2 ELSE 0 END) AS poor2       
                                     FROM db_mutubuah_std  ");
while ($std2 = mysqli_fetch_array($ripeness)) {
  $good_ripe1 = $std2['good1'];
  $good_ripe2 = $std2['good2'];
  $sati_ripe1 = $std2['sati1'];
  $sati_ripe2 = $std2['sati2'];
  $fair_ripe1 = $std2['fair1'];
  $fair_ripe2 = $std2['fair2'];
  $poor_ripe1 = $std2['poor1'];
  $poor_ripe2 = $std2['poor2'];
}
$item = 'UNRP'; //Unripe
$unr = mysqli_query($conn, "SELECT 
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub1 ELSE 0 END) AS exce1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub2 ELSE 0 END) AS exce2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub1 ELSE 0 END) AS good1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub2 ELSE 0 END) AS good2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS sati1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS sati2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub1 ELSE 0 END) AS fair1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub2 ELSE 0 END) AS fair2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub1 ELSE 0 END) AS poor1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub2 ELSE 0 END) AS poor2       
  FROM db_mutubuah_std  ");
while ($std2 = mysqli_fetch_array($unr)) {
  $exce_unripe1 = $std2['exce1'];
  $exce_unripe2 = $std2['exce2'];
  $good_unripe1 = $std2['good1'];
  $good_unripe2 = $std2['good2'];
  $sati_unripe1 = $std2['sati1'];
  $sati_unripe2 = $std2['sati2'];
  $fair_unripe1 = $std2['fair1'];
  $fair_unripe2 = $std2['fair2'];
  $poor_unripe1 = $std2['poor1'];
  $poor_unripe2 = $std2['poor2'];
}
$item = 'OVER'; //Overripe
$over = mysqli_query($conn, "SELECT 
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub1 ELSE 0 END) AS exce1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub2 ELSE 0 END) AS exce2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub1 ELSE 0 END) AS good1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub2 ELSE 0 END) AS good2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS sati1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS sati2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub1 ELSE 0 END) AS fair1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub2 ELSE 0 END) AS fair2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub1 ELSE 0 END) AS poor1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub2 ELSE 0 END) AS poor2       
                                     FROM db_mutubuah_std  ");
while ($std2 = mysqli_fetch_array($over)) {
  $exce_overipe1 = $std2['exce1'];
  $exce_overipe2 = $std2['exce2'];
  $good_overipe1 = $std2['good1'];
  $good_overipe2 = $std2['good2'];
  $sati_overipe1 = $std2['sati1'];
  $sati_overipe2 = $std2['sati2'];
  $fair_overipe1 = $std2['fair1'];
  $fair_overipe2 = $std2['fair2'];
  $poor_overipe1 = $std2['poor1'];
  $poor_overipe2 = $std2['poor2'];
}
$item = 'UNDR'; //Underripe
$under = mysqli_query($conn, "SELECT 
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub1 ELSE 0 END) AS exce1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub2 ELSE 0 END) AS exce2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub1 ELSE 0 END) AS good1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub2 ELSE 0 END) AS good2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS sati1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS sati2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub1 ELSE 0 END) AS fair1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub2 ELSE 0 END) AS fair2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub1 ELSE 0 END) AS poor1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub2 ELSE 0 END) AS poor2       
                                     FROM db_mutubuah_std  ");
while ($std2 = mysqli_fetch_array($under)) {
  $exce_underipe1 = $std2['exce1'];
  $exce_underipe2 = $std2['exce2'];
  $good_underipe1 = $std2['good1'];
  $good_underipe2 = $std2['good2'];
  $sati_underipe1 = $std2['sati1'];
  $sati_underipe2 = $std2['sati2'];
  $fair_underipe1 = $std2['fair1'];
  $fair_underipe2 = $std2['fair2'];
  $poor_underipe1 = $std2['poor1'];
  $poor_underipe2 = $std2['poor2'];
}

$item = 'LOSE'; //Ripeness
$brndl = mysqli_query($conn, "SELECT 
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub1 ELSE 0 END) AS exce1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub2 ELSE 0 END) AS exce2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub1 ELSE 0 END) AS good1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub2 ELSE 0 END) AS good2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS sati1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS sati2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub1 ELSE 0 END) AS fair1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub2 ELSE 0 END) AS fair2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub1 ELSE 0 END) AS poor1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub2 ELSE 0 END) AS poor2       
                                     FROM db_mutubuah_std  ");
while ($std2 = mysqli_fetch_array($brndl)) {
  $exce_brondol1 = $std2['exce1'];
  $exce_brondol2 = $std2['exce2'];
  $good_brondol1 = $std2['good1'];
  $good_brondol2 = $std2['good2'];
  $sati_brondol1 = $std2['sati1'];
  $sati_brondol2 = $std2['sati2'];
  $fair_brondol1 = $std2['fair1'];
  $fair_brondol2 = $std2['fair2'];
  $poor_brondol1 = $std2['poor1'];
  $poor_brondol2 = $std2['poor2'];
}
$item = 'KONT'; //Kontaminasi
$kont = mysqli_query($conn, "SELECT 
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub1 ELSE 0 END) AS exce1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Excellent' THEN sub2 ELSE 0 END) AS exce2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub1 ELSE 0 END) AS good1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Good' THEN sub2 ELSE 0 END) AS good2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS sati1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS sati2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub1 ELSE 0 END) AS fair1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Fair' THEN sub2 ELSE 0 END) AS fair2,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub1 ELSE 0 END) AS poor1,
  sum(CASE WHEN tahun='$thn1' and id='$item' and detail='Poor' THEN sub2 ELSE 0 END) AS poor2       
                                     FROM db_mutubuah_std  ");
while ($std2 = mysqli_fetch_array($kont)) {
  //$exce1 = $std2['exce1'];$exce2 = $std2['exce2'];
  $good_kontaminasi1 = $std2['good1'];
  $good_kontaminasi2 = $std2['good2'];
  $sati_kontaminasi1 = $std2['sati1'];
  $sati_kontaminasi2 = $std2['sati2'];
  $fair_kontaminasi1 = $std2['fair1'];
  $fair_kontaminasi2 = $std2['fair2'];
  $poor_kontaminasi1 = $std2['poor1'];
  $poor_kontaminasi2 = $std2['poor2'];
}


$tanggal = date('Y-m-d', strtotime($pi));
$tbl_comments = mysqli_query($conn, "SELECT * FROM db_comments where tanggal='$tanggal' and unit='$pu' and kategori='int'");

$ar = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE nama_region LIKE 'REG%' AND kelompok = 'ESTATE' AND status='Y';");

$count_area = notif_dashboard_management_panen($ar, $tbl_luas_panen, $ptg1, $pu);
// var_dump($count_area);


// $ar = mysqli_query($conn, "SELECT * FROM db_region WHERE garis='B' ");
// $data = [];
// while ($a = mysqli_fetch_array($ar)) {
//   $length = $tbl_luas_panen->num_rows - 1;
//   $lnk = 0;
//   foreach ($tbl_luas_panen as $k => $p) {
//     if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU') && $p['id_area'] == $a['nama_region']) {
//       if ($p['id_area'] == $a['nama_region']) {
//         $lnk += (float)$p[$ptg1];
//       }
//     } elseif ($l['id_lokasi'] == $pu) {
//     } elseif ($l['id_region'] == $pu) {
//     } elseif ($l['id_area'] == $pu) {
//     }
//     if ($k == $length) {
//       $prd = $lnk;
//       if ($prd > 0) {
//         $prd2 = 'ok';
//       } else {
//         $prd2 = 'no';
//       }
//       array_push($data, ['nama_region' => $a['nama_region'], 'prd' => $prd2]);
//     }
//   }
// }
// $x = [];
// foreach ($data as $k => $a) {
//   $long = $tbl_luas_panen->num_rows - 1;
//   foreach ($tbl_luas_panen as $kk => $l) {
//     if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
//       if ($l['id_area'] == $a['nama_region'] && $a['prd'] == 'no') {
//         $status = $a['prd'];
//         array_push($x, $a['nama_region']);
//       }
//     } elseif ($l['id_lokasi'] == $pu) {
//       if ($l['id_area'] == $a['nama_region'] && $a['prd'] == 'no') {
//         $status = $a['prd'];
//         array_push($x, $a['nama_region']);
//       }
//     } elseif ($l['id_region'] == $pu) {
//       if ($l['id_area'] == $a['nama_region'] && $a['prd'] == 'no') {
//         $status = $a['prd'];
//         array_push($x, $a['nama_region']);
//       }
//     } elseif ($l['id_area'] == $pu) {
//       if ($l['id_area'] == $a['nama_region'] && $a['prd'] == 'no') {
//         $status = $a['prd'];
//         array_push($x, $a['nama_region']);
//       }
//     } elseif (substr($l['estate'], 0, 4) == $pu) {
//       $prhi += (float)$l[$ptg1];
//       if ($prhi == 0) {
//         array_push($x, $l['estate']);
//       }
//     } elseif ($l['estate'] == $pu) {
//       $prhi += (float)$l[$ptg1];
//       if ($prhi == 0) {
//         array_push($x, $l['estate']);
//       }
//     }
//   }
// }
// $count_area = count($x);


?>

<div class="card-body pt-0 bg-white"> <!-- #7B68EE -->
  <div class="row mb-3 mt-5 mb-5 d-flex justify-content-center">
    <div class="kotak">
      <div class="circular-progress condensed">
        <span class="progress-value">0%</span>
        <div class="ach-budget">Ach Budget</div>
      </div>
    </div>
  </div>
  <!-- <div class="row mt-4">
    <div class="col-md-12">
      <li class="nav-item d-none d-inline-block mb-2">
        <div class="dropdown">
          <button type="button" class="btn btn-info dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            show comments
            <span class="btn-status btn-sm-status btn-status-danger position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= mysqli_num_rows($tbl_comments) ?></span>
          </button>
          <div class="dropdown-menu dropdown-menu-end dropdown-card navbar-dropdown-menu navbar-dropdown-menu-borderless" aria-labelledby="navbarNotificationsDropdown" style="width: 25rem;">
            <div class="card">
              <div class="card-header card-header-content-between">
                <h4 class="card-title mb-0">Comments</h4>
              </div>
              <?php if (mysqli_num_rows($tbl_comments) == 0) { ?>
                <p class="text-center text-secondary mt-2">No data ..</p>
              <?php } else { ?>
                <div class="card-body-height">
                  <div class="tab-content" id="notificationTabContent">
                    <div class="tab-pane fade show active" id="notificationNavOne" role="tabpanel" aria-labelledby="notificationNavOne-tab">
                      <ul class="list-group list-group-flush navbar-card-list-group">
                        <?php
                        foreach ($tbl_comments as $row) {
                        ?>
                          <li class="list-group-item form-check-select">
                            <div class="row">
                              <div class="col ms-n2">
                                <h5 class="mb-1"><?= $row['username'] ?></h5>
                                <p class="text-body fs-5"><?= substr($row['comment'], 0, 40); ?> ... <span class="badge bg-success">show</span></p>
                              </div>

                            </div>
                            <a target="_blank" href="javascript:void(0)" data-id="<?= $row['id'] ?>" data-bs-toggle="modal" data-bs-target="#int_modal" class="stretched-link show_comment_int"></a>
                          </li>
                        <?php } ?>
                      </ul>
                    </div>
                  </div>
                </div>

              <?php } ?>
            </div>
          </div>
        </div>
      </li>
      <form action="javascript:void(0);" id="form-comments" method="post">
        <div class="form-floating mb-2">
          <textarea class="form-control" placeholder="Leave a comment here" id="comment" name="comment" style="height: 100px"></textarea>
          <label for="floatingTextarea2">Comments</label>
          <span class="text-danger">
            <p id="comment_int-error"></p>
          </span>
        </div>
        <div class="d-flex justify-content-end">
          <button type="button" id="add_int" class="btn btn-primary">add comments</button>
        </div>
      </form>
    </div>
  </div> -->
  <div class="row mt-5">
    <?php
    $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$w0' ");
    while ($fr = mysqli_fetch_array($fr0)) {
      $ml = $fr['ket'];
    }
    if ($ml == 'M' or $ml == 'L') {
      $count_area = 0;
    } else {
      $count_area = $count_area;
    }

    ?>
    <span class="fw-bold text-primary" style="font-size: 18px;">Performance Hari ini</span>
    <div class="table-responsive">
      <table id="example" class="table-hover table-bordered" width="100%">
        <thead style="background-color:#ab4bdb;">
          <tr class="text-white">
            <th class="py-3" style="vertical-align:middle;text-align:center">Uraian</th>
            <th class="" style="vertical-align:middle;text-align:center">Sat</th>
            <th style="vertical-align:middle;text-align:center">Hari Lalu</th>
            <th style="vertical-align:middle;text-align:center">Hari Ini</th>
            <th style="vertical-align:middle;text-align:center">Var</th>
          </tr>
        </thead>
        <tbody>
          <?php
          foreach ($data_list as $row) {
            if ($row['type'] != 1) {
          ?>
              <tr>
                <td class="fw-bold" style="vertical-align:middle;text-align:left;" colspan="5"><span><?= $row['list'] ?>
                    <?php if ($row['list'] == '▶ Management Panen') { ?>
                  </span><span><?= $count_area == 0 ? '' : ' || ' ?></span><span class="text-danger fw-bold"><i><?= $count_area == 0 ? '' : 'Note: Data belum final' ?> </i></span>
                <?php } ?>
                </td>
              </tr>
            <?php
            }
            $color_hi = '';
            $color_hl = '';
            $bg_color_hi = '';
            $bg_color_hl = '';
            foreach ($row['detail_list'] as $r) {
              if ($r['nama'] == 'Ripe') {
                if ($r['hi'] == 0) {
                  $hi = '';
                } else {
                  $hi = number_format($r['hi'], 2, ',', '.');
                }
                if ($r['hl'] == 0) {
                  $hl = '';
                } else {
                  $hl = number_format($r['hl'], 2, ',', '.');
                }
                if ($r['var'] == 0) {
                  $var = '';
                } else {
                  $var = number_format($r['var'], 2, ',', '.');
                }
                if ($r['hi'] > $poor_ripe1 && $r['hi'] <= $poor_ripe2) {
                  $color_hi = '#FFF';
                  $bg_color_hi = $merah;
                } elseif ($r['hi'] > $sati_ripe1 && $r['hi'] <= $sati_ripe2) {
                  $color_hi = '#000';
                  $bg_color_hi = $lime;
                } elseif ($r['hi'] > $fair_ripe1 && $r['hi'] <= $fair_ripe2) {
                  $color_hi = '#000';
                  $bg_color_hi = $kuning;
                } elseif ($r['hi'] > $good_ripe1 && $r['hi'] <= $good_ripe2) {
                  $color_hi = '#000';
                  $bg_color_hi = $hijau;
                } else {
                  $color_hi = '#000';
                  $bg_color_hi = '';
                }
                if ($r['hl'] > $poor_ripe1 && $r['hl'] <= $poor_ripe2) {
                  $color_hl = '#FFF';
                  $bg_color_hl = $merah;
                } elseif ($r['hl'] > $sati_ripe1 && $r['hl'] <= $sati_ripe2) {
                  $color_hl = '#000';
                  $bg_color_hl = $lime;
                } elseif ($r['hl'] > $fair_ripe1 && $r['hl'] <= $fair_ripe2) {
                  $color_hl = '#000';
                  $bg_color_hl = $kuning;
                } elseif ($r['hl'] > $good_ripe1 && $r['hl'] <= $good_ripe2) {
                  $color_hl = '#000';
                  $bg_color_hl = $hijau;
                } else {
                  $color_hl = '#000';
                  $bg_color_hl = '';
                }
              } elseif ($r['nama'] == 'Unripe') {
                if ($r['hi'] == 0) {
                  $hi = '';
                } else {
                  $hi = number_format($r['hi'], 2, ',', '.');
                }
                if ($r['hl'] == 0) {
                  $hl = '';
                } else {
                  $hl = number_format($r['hl'], 2, ',', '.');
                }
                if ($r['var'] == 0) {
                  $var = '';
                } else {
                  $var = number_format($r['var'], 2, ',', '.');
                }
                if ($r['hi'] > $poor_unripe1 && $r['hi'] <= $poor_unripe2) {
                  $color_hi = '#FFF';
                  $bg_color_hi = $merah;
                } elseif ($r['hi'] > $sati_unripe1 && $r['hi'] <= $sati_unripe2) {
                  $color_hi = '#000';
                  $bg_color_hi = $lime;
                } elseif ($r['hi'] > $fair_unripe1 && $r['hi'] <= $fair_unripe2) {
                  $color_hi = '#000';
                  $bg_color_hi = $kuning;
                } elseif ($r['hi'] > $good_unripe1 && $r['hi'] <= $good_unripe2) {
                  $color_hi = '#000';
                  $bg_color_hi = $hijau;
                } else {
                  $color_hi = '#000';
                  $bg_color_hi = '';
                }

                if ($r['hl'] > $poor_unripe1 && $r['hl'] <= $poor_unripe2) {
                  $color_hl = '#FFF';
                  $bg_color_hl = $merah;
                } elseif ($r['hl'] > $sati_unripe1 && $r['hl'] <= $sati_unripe2) {
                  $color_hl = '#000';
                  $bg_color_hl = $lime;
                } elseif ($r['hl'] > $fair_unripe1 && $r['hl'] <= $fair_unripe2) {
                  $color_hl = '#000';
                  $bg_color_hl = $kuning;
                } elseif ($r['hl'] > $good_unripe1 && $r['hl'] <= $good_unripe2) {
                  $color_hl = '#000';
                  $bg_color_hl = $hijau;
                } else {
                  $color_hl = '#000';
                  $bg_color_hl = '';
                }
              } elseif ($r['nama'] == 'Underripe') {
                if ($r['hi'] == 0) {
                  $hi = '';
                } else {
                  $hi = number_format($r['hi'], 2, ',', '.');
                }
                if ($r['hl'] == 0) {
                  $hl = '';
                } else {
                  $hl = number_format($r['hl'], 2, ',', '.');
                }
                if ($r['var'] == 0) {
                  $var = '';
                } else {
                  $var = number_format($r['var'], 2, ',', '.');
                }
                if ($r['hi'] > $poor_underipe1 && $r['hi'] <= $poor_underipe2) {
                  $color_hi = '#FFF';
                  $bg_color_hi = $merah;
                } elseif ($r['hi'] > $sati_underipe1 && $r['hi'] <= $sati_underipe2) {
                  $color_hi = '#000';
                  $bg_color_hi = $lime;
                } elseif ($r['hi'] > $fair_underipe1 && $r['hi'] <= $fair_underipe2) {
                  $color_hi = '#000';
                  $bg_color_hi = $kuning;
                } elseif ($r['hi'] > $good_underipe1 && $r['hi'] <= $good_underipe2) {
                  $color_hi = '#000';
                  $bg_color_hi = $hijau;
                } else {
                  $color_hi = '#000';
                  $bg_color_hi = '';
                }
                if ($r['hl'] > $poor_underipe1 && $r['hl'] <= $poor_underipe2) {
                  $color_hl = '#FFF';
                  $bg_color_hl = $merah;
                } elseif ($r['hl'] > $sati_underipe1 && $r['hl'] <= $sati_underipe2) {
                  $color_hl = '#000';
                  $bg_color_hl = $lime;
                } elseif ($r['hl'] > $fair_underipe1 && $r['hl'] <= $fair_underipe2) {
                  $color_hl = '#000';
                  $bg_color_hl = $kuning;
                } elseif ($r['hl'] > $good_underipe1 && $r['hl'] <= $good_underipe2) {
                  $color_hl = '#000';
                  $bg_color_hl = $hijau;
                } else {
                  $color_hl = '#000';
                  $bg_color_hl = '';
                }
              } elseif ($r['nama'] == 'Overripe') {
                if ($r['hi'] == 0) {
                  $hi = '';
                } else {
                  $hi = number_format($r['hi'], 2, ',', '.');
                }
                if ($r['hl'] == 0) {
                  $hl = '';
                } else {
                  $hl = number_format($r['hl'], 2, ',', '.');
                }
                if ($r['var'] == 0) {
                  $var = '';
                } else {
                  $var = number_format($r['var'], 2, ',', '.');
                }
                if ($r['hi'] > $poor_overipe1 && $r['hi'] <= $poor_overipe2) {
                  $color_hi = '#FFF';
                  $bg_color_hi = $merah;
                } elseif ($r['hi'] > $sati_overipe1 && $r['hi'] <= $sati_overipe2) {
                  $color_hi = '#000';
                  $bg_color_hi = $lime;
                } elseif ($r['hi'] > $fair_overipe1 && $r['hi'] <= $fair_overipe2) {
                  $color_hi = '#000';
                  $bg_color_hi = $kuning;
                } elseif ($r['hi'] > $good_overipe1 && $r['hi'] <= $good_overipe2) {
                  $color_hi = '#000';
                  $bg_color_hi = $hijau;
                } else {
                  $color_hi = '#000';
                  $bg_color_hi = '';
                }
                if ($r['hl'] > $poor_overipe1 && $r['hl'] <= $poor_overipe2) {
                  $color_hl = '#FFF';
                  $bg_color_hl = $merah;
                } elseif ($r['hl'] > $sati_overipe1 && $r['hl'] <= $sati_overipe2) {
                  $color_hl = '#000';
                  $bg_color_hl = $lime;
                } elseif ($r['hl'] > $fair_overipe1 && $r['hl'] <= $fair_overipe2) {
                  $color_hl = '#000';
                  $bg_color_hl = $kuning;
                } elseif ($r['hl'] > $good_overipe1 && $r['hl'] <= $good_overipe2) {
                  $color_hl = '#000';
                  $bg_color_hl = $hijau;
                } else {
                  $color_hl = '#000';
                  $bg_color_hl = '';
                }
              } elseif ($r['nama'] == '% Brondol') {
                if ($r['hi'] == 0) {
                  $hi = '';
                } else {
                  $hi = number_format($r['hi'], 2, ',', '.');
                }
                if ($r['hl'] == 0) {
                  $hl = '';
                } else {
                  $hl = number_format($r['hl'], 2, ',', '.');
                }
                if ($r['var'] == 0) {
                  $var = '';
                } else {
                  $var = number_format($r['var'], 2, ',', '.');
                }
                if ($r['hi'] > $poor_brondol1 && $r['hi'] <= $poor_brondol2) {
                  $color_hi = '#FFF';
                  $bg_color_hi = $merah;
                } elseif ($r['hi'] > $sati_brondol1 && $r['hi'] <= $sati_brondol2) {
                  $color_hi = '#000';
                  $bg_color_hi = $lime;
                } elseif ($r['hi'] > $fair_brondol1 && $r['hi'] <= $fair_brondol2) {
                  $color_hi = '#000';
                  $bg_color_hi = $kuning;
                } elseif ($r['hi'] > $good_brondol1 && $r['hi'] <= $good_brondol2) {
                  $color_hi = '#000';
                  $bg_color_hi = $hijau;
                } else {
                  $color_hi = '#000';
                  $bg_color_hi = '';
                }
                if ($r['hl'] > $poor_brondol1 && $r['hl'] <= $poor_brondol2) {
                  $color_hl = '#FFF';
                  $bg_color_hl = $merah;
                } elseif ($r['hl'] > $sati_brondol1 && $r['hl'] <= $sati_brondol2) {
                  $color_hl = '#000';
                  $bg_color_hl = $lime;
                } elseif ($r['hl'] > $fair_brondol1 && $r['hl'] <= $fair_brondol2) {
                  $color_hl = '#000';
                  $bg_color_hl = $kuning;
                } elseif ($r['hl'] > $good_brondol1 && $r['hl'] <= $good_brondol2) {
                  $color_hl = '#000';
                  $bg_color_hl = $hijau;
                } else {
                  $color_hl = '#000';
                  $bg_color_hl = '';
                }
              } elseif ($r['nama'] == 'Kontaminasi') {
                if ($r['hi'] == 0) {
                  $hi = '';
                } else {
                  $hi = number_format($r['hi'], 2, ',', '.');
                }
                if ($r['hl'] == 0) {
                  $hl = '';
                } else {
                  $hl = number_format($r['hl'], 2, ',', '.');
                }
                if ($r['var'] == 0) {
                  $var = '';
                } else {
                  $var = number_format($r['var'], 2, ',', '.');
                }

                if ($r['hi'] > $poor_kontaminasi1 && $r['hi'] <= $poor_kontaminasi2) {
                  $color_hi = '#FFF';
                  $bg_color_hi = $merah;
                } elseif ($r['hi'] > $sati_kontaminasi1 && $r['hi'] <= $sati_kontaminasi2) {
                  $color_hi = '#000';
                  $bg_color_hi = $lime;
                } elseif ($r['hi'] > $fair_kontaminasi1 && $r['hi'] <= $fair_kontaminasi2) {
                  $color_hi = '#000';
                  $bg_color_hi = $kuning;
                } elseif ($r['hi'] > $good_kontaminasi1 && $r['hi'] <= $good_kontaminasi2) {
                  $color_hi = '#000';
                  $bg_color_hi = $hijau;
                } else {
                  $color_hi = '#000';
                  $bg_color_hi = '';
                }
                if ($r['hl'] > $poor_kontaminasi1 && $r['hl'] <= $poor_kontaminasi2) {
                  $color_hl = '#FFF';
                  $bg_color_hl = $merah;
                } elseif ($r['hl'] > $sati_kontaminasi1 && $r['hl'] <= $sati_kontaminasi2) {
                  $color_hl = '#000';
                  $bg_color_hl = $lime;
                } elseif ($r['hl'] > $fair_kontaminasi1 && $r['hl'] <= $fair_kontaminasi2) {
                  $color_hl = '#000';
                  $bg_color_hl = $kuning;
                } elseif ($r['hl'] > $good_kontaminasi1 && $r['hl'] <= $good_kontaminasi2) {
                  $color_hl = '#000';
                  $bg_color_hl = $hijau;
                } else {
                  $color_hl = '#000';
                  $bg_color_hl = '';
                }
              } elseif ($r['nama'] == 'Ach Budget') {
                $hl = $r['hl'];
                $hi = $r['hi'];
                $var = $r['var'];
                if ($r['hi'] < 90) {
                  $bg_color_hi = 'red';
                  $color_hi = 'white';
                } elseif ($r['hi'] > 99) {
                  $bg_color_hi = 'lime';
                  $color_hi = 'black';
                } else {
                  $bg_color_hi = 'yellow';
                  $color_hi = 'black';
                }
                if ($r['hl'] < 90) {
                  $bg_color_hl = 'red';
                  $color_hl = 'white';
                } elseif ($r['hl'] > 99) {
                  $bg_color_hl = 'lime';
                  $color_hl = 'black';
                } else {
                  $bg_color_hl = 'yellow';
                  $color_hl = 'black';
                }
              } else {
                if ($r['hi'] == 0) {
                  $hi = '';
                } else {
                  $hi = $r['hi'];
                }
                if ($r['hl'] == 0) {
                  $hl = '';
                } else {
                  $hl = $r['hl'];
                }
                if ($r['var'] === 0) {
                  $var = '';
                } else {
                  $var = $r['var'];
                }
              }


            ?>
              <tr>
                <td class="<?= $r['padding'] ?>" style="vertical-align:middle;text-align:left;background-color:<?= $r['bgColor'] ?>;font-weight:<?= $r['bold'] ?>">
                  <?php if (isset($r['url'])) {
                  ?>
                    <a target="_blank" href="<?= $r['url'] ?>"><?= $r['nama'] ?></a>
                  <?php } else { ?>
                    <span><?= $r['nama'] ?></span>
                  <?php } ?>
                </td>
                <td style="vertical-align:middle;text-align:center;background-color:<?= $r['bgColor'] ?>;font-weight:<?= $r['bold'] ?>"><?= $r['sat'] ?></td>
                <td style="background-color:<?= $bg_color_hl ?>;color:<?= $color_hl ?>;vertical-align:middle;text-align:right;"><?= $hl ?></td>
                <td style="background-color:<?= $bg_color_hi ?>;color:<?= $color_hi ?>;vertical-align:middle;text-align:right;"><?= $hi ?></td>
                <td class="<?= $r['color'] ?> fw-bold" style="vertical-align:middle;text-align:right;"><?= $var ?></td>
              </tr>
          <?php
            }
          }
          ?>


        </tbody>
      </table>
    </div>
  </div>

</div>


<!-- Modal -->
<div class="modal fade" id="int_modal" tabindex="-1" aria-labelledby="internalModalLabel" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="internalModalLabel">Detail Comments</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <!-- Body -->
      <div id="body_int"></div>
    </div>
  </div>
</div>
<script>
  let circularProgress = document.querySelector(".circular-progress"),
    progressValue = document.querySelector(".progress-value");
  let progressStartValue = 0,
    progressEndValue = <?php echo ($persentase == 0) ? 0 : number_format($persentase, 0); ?>;
  speed = 10;
  if (progressEndValue === 0) {
    progressValue.innerHTML = "0%";
  } else {
    let progress = setInterval(() => {
      progressStartValue++;
      progressValue.textContent = `${progressStartValue}%`
      circularProgress.style.background = `conic-gradient(#7d2ae8 ${progressStartValue * 3.6}deg, #ededed 0deg)`
      if (progressStartValue == progressEndValue) {
        clearInterval(progress);
      }
    }, speed);
  }
</script>

<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script type="text/javascript">
  $(document).ready(function() {

    $('body').on('click', '#add_int', function(event) {
      event.preventDefault();
      const comment = $('#comment').val();
      const pu = <?php echo json_encode($pu); ?>;
      const pi = <?php echo json_encode($pi); ?>;
      const kategori = 'int';
      const formData = {
        'comment': comment,
        'pu': pu,
        'pi': pi,
        'kategori': kategori
      };

      // console.log(pi);

      $.ajax({
        type: 'POST',
        url: 'dashboard/ajax_main_dashboard_v1/ajax.php',
        data: formData,
        dataType: 'json',
        success: function(data) {
          // console.log(data);
          $('#comment').val('');
          if (data.type == 'success') {
            Toastify({
              text: data.pesan,
              position: "center",
              duration: 3000

            }).showToast();
          }


          if (data.comment) {
            $('#comment_int-error').html(data.comment);
          } else {
            $('#comment_int-error').html('');
          }
        },

      });
    });


    $('body').on('click', '.show_comment_int', function() {
      event.preventDefault();
      var id = $(this).data('id');
      $.ajax({
        type: 'GET',
        url: 'dashboard/ajax_main_dashboard_v1/show_comment.php',
        data: 'id=' + id,
        // dataType: 'json',
        success: function(data) {
          // // console.log(data);
          $('#body_int').html(data);
        },
      });
    });


  });
</script>