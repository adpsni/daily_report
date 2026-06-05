<?php
include '../../conn.php';
include '../../fungsi_new.php';
include '../../api/oss.php';
$time_sekarang = time();
if ($user_name == 'Administrator' or $user_name == 'Admin') {
  $balik = 'BGA';
} elseif (substr($user_name, 0, 3) == 'REG' or substr($user_name, 0, 3) == 'Are' or substr($user_name, 0, 3) == 'KAL' or substr($user_name, 0, 3) == 'RIA') {
  $balik = $user_name;
} else {
  $balik = '';
}
if (!isset($_GET['pu']) || $_GET['pu'] == '') {
  $pu = $balik;
} else {
  $pu = $_GET['pu'];
}
$pu0 = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE (nama_provinsi='$pu' or class='$pu' or nama_region='$pu' or nama_unit='$pu') AND kelompok='Estate'");
if (mysqli_num_rows($pu0) == 0) {
  $pu = 'BGA';
} else {
  $pu = $pu;
}
if (!isset($_GET['pi']) || $_GET['pi'] == '') {
  $pi = date('d-m-Y', strtotime('-1 days', $time_sekarang));
} else {
  $pi = $_GET['pi'];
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

if ($bln1 == 1) {
  $bln2 = 12;
} else {
  $bln2 = $bln1 - 1;
}

$thn2 = date('Y', strtotime('-1 year', strtotime($pi)));

$tsdhi = sdhi($w0);
$bi = 'b' . $bln1;
$bl = 'b' . $bln2;
$sbl = sdbl($bln1);

if ($bln1 == 1 or $bln1 == 2 or $bln1 == 3 or $bln1 == 4) {
  $bbc = 'BBC 1';
  $bbc_bln1 = 'b1';
  $bbc_bln2 = 'b2';
  $bbc_bln3 = 'b3';
  $bbc_bln4 = 'b4';
} else if ($bln1 == 5 or $bln1 == 6 or $bln1 == 7 or $bln1 == 8) {
  $bbc = 'BBC 2';
  $bbc_bln1 = 'b5';
  $bbc_bln2 = 'b6';
  $bbc_bln3 = 'b7';
  $bbc_bln4 = 'b8';
} else if ($bln1 == 9 or $bln1 == 10 or $bln1 == 11 or $bln1 == 12) {
  $bbc = 'BBC 3';
  $bbc_bln1 = 'b9';
  $bbc_bln2 = 'b10';
  $bbc_bln3 = 'b11';
  $bbc_bln4 = 'b12';
}

?>

<section>
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="table-responsive">
            <?= $thn1 == '2023' ? '* Exclude Rencana Replanting 2023 Seluas : 2.288 Ha' : '' ?>
            <br>
            <table id="example" class="table-hover table-bordered" width="100%">
              <thead class="bg-primary">
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="3">LUAS<br><?php echo $thn1 ?></th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="3">RUT</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2">AKTUAL</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2">BUDGET</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="10">PRODUKSI <?php echo $thn1 ?></th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="3">SENSUS <?php echo $thn1 ?></th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="3">GROWTH (%)</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2">ACH (%)</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="3">YIELD<br><?php echo $thn1 ?><br>sdBi</th>
                </tr>
                <tr style="border: 1px solid black">
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2"><?php echo $thn2 ?></th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2"><?php echo $thn1 ?></th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="7">AKTUAL BULAN INI PERTANGGAL</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="3">TOTAL</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="3"><?php echo $bbc ?></th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2"><?php echo $thn2 ?></th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;"><?php echo $thn1 ?></th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2">vs BGT</th>
                </tr>
                <tr style="border: 1px solid black">
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">sdHi</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">sdBi</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">sdHi</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">sdBi</th>
                  <?php
                  if ($w0 <= 5) {
                    $wa = 1;
                    $wb = 5;
                  } else {
                    $wa = $w0 - 4;
                    $wb = $w0;
                  }
                  for ($ms = $wa; $ms <= $wb; $ms++) {
                    $hari = $thn1 . '-' . $bln1 . '-' . $ms;
                    $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");
                    while ($fr = mysqli_fetch_array($fr0)) {
                      $ml = $fr['ket'];
                    }
                    if ($ml == 'M' or $ml == 'L') {
                      $tm = '#F00';
                      $tm2 = '#FFF';
                    } else {
                      $tm = '#FFF';
                      $tm2 = '#FFF';
                    }
                    echo '<th class="bg-primary" style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center">' . hari($hari) . '<br><strong>' . $ms . '</strong></th>';
                  }
                  ?>

                  <!-- <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Hi</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">HL</th> -->
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Var</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Hi-HL</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">BL</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">sdHi</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">sdBi</th>

                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Sensus</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Aktual</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Ach<br>(%)</th>

                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">sdHi</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">sdBi</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Bi-BL</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">sdHi</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">sdBi</th>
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

                $hke_bln = mysqli_query($conn, "SELECT count(tgl) as jml_hke_bln FROM db_tgl WHERE tahun='$thn1' and periode='$bln1'and ket NOT IN('M','L')");
                $hke_bln_pakai = mysqli_query($conn, "SELECT count(tgl) as jml_hke_terpakai FROM db_tgl WHERE tahun='$thn1' and periode='$bln1'and ket NOT IN('M','L') and tgl <= $w0");
                $hke_bulan = mysqli_fetch_assoc($hke_bln);
                $hke_bulan_terpakai = mysqli_fetch_assoc($hke_bln_pakai);

                $tabel_produksi_harian = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

                $tabel_produksi_harian_thl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

                $tabel_produksi_bulanan = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

                $tabel_produksi_bulanan_thl = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

                $tabel_produksi_budget_bulanan = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='PRDT' AND $where");

                $tabel_produksi_budget_bulanan_prst = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Sensus' and b.id_detail='PRST' AND $where");

                $tabel_produksi_budget_harian = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Budget' and b.id_detail='PRDT' AND $where");

                // $tabel_panen_bulanan = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='LSTM' AND $where");

                // $tabel_pb_rut = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='RUTT' AND $where");
                $data_rut = sph_rut_oss($thn1, 'RUT');

                $data = [];
                $atlsdbi = 0;
                $atlsdhi = 0;
                // NAMA UNIT
                foreach ($rg as $key => $val) {
                  $data[$key] = $val;
                  $region = $val['nama_region'];
                  $no++;
                  // $luas = get_sum_bi2($bi, $tabel_panen_bulanan, $region);
                  $luas = get_sum_bi2('actual', $tbl_est_ha_tsm_thi, $region);
                  // $rut = get_sum_bi_avarage($bi, $tabel_pb_rut, $region);
                  $rut = get_sum_bi_avarage('rut_tsm', $data_rut, $region);
                  $data[$key] += ['luas' => $luas, 'rutt' => $rut];

                  $tsbbc = bbc($bln1, $tabel_produksi_budget_bulanan_prst, $region);
                  $data[$key] += ['tsnssbbc' => $tsbbc];

                  $asbl = bbc2($bln1, $tabel_produksi_bulanan, $region);
                  $data[$key] += ['asnssdbl' => $asbl];


                  $asdhi =  get_sum_tsdhi($w0, $tabel_produksi_harian, $region);
                  $data[$key] += ['asnssdhi' => $asdhi];

                  $hi_hl = get_sum_hi_hl($ptg1, $ptg2, $tabel_produksi_harian, $region);
                  $hi = (float)$hi_hl['hi'];
                  $hl = (float)$hi_hl['hl'];
                  $data[$key] += ['hi' => $hi, 'hl' => $hl];

                  $bti = get_sum_bl($bl, $tabel_produksi_budget_bulanan, $region);
                  $btiBL = $bti;
                  $data[$key] += ['btiBL' => $btiBL];

                  $hb = get_sum_bl($bl, $tabel_produksi_bulanan, $region);
                  $hbl = $hb;
                  $data[$key] += ['hbl' => $hbl];



                  // sdhi thn lalu
                  $bl_terpilih = get_sum_bi2($bi, $tabel_produksi_bulanan_thl, $region);

                  $jumlah_bl = pembagian($bl_terpilih, $hke_bulan['jml_hke_bln']);
                  $atlsdhi = $jumlah_bl * $hke_bulan_terpakai['jml_hke_terpakai'];

                  $data[$key] += ['atlsdhi' => $atlsdhi];


                  // ===== ====
                  $atlsdb = get_sum_sbi($bln1, $tabel_produksi_bulanan_thl, $region);
                  $atlsdbl = $atlsdb;
                  $data[$key] += ['atlsdbl' => $atlsdbl];

                  // $atlsdh =  get_sum_tsdhi($w0, $tabel_produksi_harian_thl, $region);
                  // $atlsdhi = $atlsdh;
                  // $data[$key] += ['atlsdhi' => $atlsdhi];

                  $atisdh =  get_sum_tsdhi($w0, $tabel_produksi_harian, $region);
                  $atisdhi = $atisdh;
                  $data[$key] += ['atisdhi' => $atisdhi];

                  $btisdh =  get_sum_tsdhi($w0, $tabel_produksi_budget_harian, $region);
                  $btisdhi = $btisdh;
                  $data[$key] += ['btisdhi' => $btisdhi];




                  $atisdb = get_sum_sbi($bln1, $tabel_produksi_bulanan, $region);
                  $atisdbl = $atisdb;
                  $data[$key] += ['atisdbl' => $atisdbl];

                  $btisdb = get_sum_sbi($bln1, $tabel_produksi_budget_bulanan, $region);
                  $btisdbl = $btisdb;
                  $data[$key] += ['btisdbl' => $btisdbl];

                  if ($w0 <= 5) {
                    $wa = 1;
                    $wb = 5;
                  } else {
                    $wa = $w0 - 4;
                    $wb = $w0;
                  }
                  for ($ms = $wa; $ms <= $wb; $ms++) {
                    $prd = 'tgl' . $ms;
                    if ($ms == 1) {
                      $m = 1;
                    } else {
                      $m = $ms - 1;
                    }
                    $prds = 'tgl' . $m;

                    $prd0 = 0;
                    $prd1 = 0;

                    $hi_hl = get_sum_hi_hl($prd, $prds, $tabel_produksi_harian, $region);
                    $prd2 = $hi_hl['hi'];
                    $prd3 = $hi_hl['hl'];

                    $data[$key]['data_aktual'][] = ['prd2' => $prd2, 'prd3' => $prd3];
                  }

                  //================================== SENSUS
                  $asnssdbi = $asbl + $asdhi;
                  if ($tsnssbbc == 0 || $asnssdbi == 0) {
                    $psnssdbi = 0;
                  } else {
                    $psnssdbi = ($asnssdbi / $tsnssbbc) * 100;
                  }
                  //==================================
                  $atlsdbi = $atlsdbl + $atlsdhi;
                  $atisdbi = $atisdbl + $atisdhi;
                  $btisdbi = $btisdbl + $btisdhi;
                  if ($hi == 0 || $hl == 0) {
                    $kurang = 0;
                  } else {
                    $kurang = ($hi - $hl);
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
                  if ($atisdhi == 0 or $hbl == 0) {
                    $bibl = 0;
                  } else {
                    $bibl = ($atisdhi / $hbl) * 100;
                  }
                  //--------------------------------------------------
                  if ($persdhi > 100 and $persdhi == !'') {
                    $gpersdhi = ($persdhi - 100) . '%';
                  } elseif ($persdhi < 100 and $persdhi == !'') {
                    $gpersdhi = '-' . (100 - $persdhi);
                  } else {
                    $gpersdhi = 0;
                  }
                  if ($persdbi > 100 and $persdbi == !'') {
                    $gpersdbi = ($persdbi - 100) . '%';
                  } elseif ($persdbi < 100 and $persdbi == !'') {
                    $gpersdbi = '-' . (100 - $persdbi);
                  } else {
                    $gpersdbi = 0;
                  }
                  if ($bibl > 100 and $bibl == !'') {
                    $gbibl = ($bibl - 100) . '%';
                  } elseif ($bibl < 100 and $bibl == !'') {
                    $gbibl = '-' . (100 - $bibl);
                  } else {
                    $gbibl = 0;
                  }
                  //--------------------------------------------------
                  if ($btisdhi == 0 or $atisdhi == 0) {
                    $persdhib = 0;
                  } else {
                    $persdhib = ($atisdhi / $btisdhi) * 100;
                  }
                  if ($btisdbi == 0 or $atisdbi == 0) {
                    $persdbib = 0;
                  } else {
                    $persdbib = ($atisdbi / $btisdbi) * 100;
                  }

                  $data[$key] += [
                    'kurang' => $kurang,
                    'persdhi' => $persdhi,
                    'persdbi' => $persdbi,
                    'bibl' => $bibl,
                    'gpersdhi' => $gpersdhi,
                    'gpersdbi' => $gpersdbi,
                    'gbibl' => $gbibl,
                    'persdhib' => $persdhib,
                    'persdbib' => $persdbib,
                    'atlsdbi' => $atlsdbi,
                    'atisdbi' => $atisdbi,
                    'btisdbi' => $btisdbi,
                    'tsnssbbc' => $tsnssbbc,
                    'asnssdbi' => $asnssdbi,
                    'psnssdbi' => $psnssdbi,
                  ];
                }

                foreach ($data as $key => $row) {
                  if ($row['kurang'] < 0) {
                    $fp0 = '#FFF';
                    $wp0 = '#F00';
                  } elseif ($row['kurang'] > 0) {
                    $fp0 = '#000';
                    $wp0 = '#0F0';
                  } else {
                    $fp0 = '#000';
                    $wp0 = '';
                  }

                  $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];

                ?>
                  <tr class="<?php echo $tebal ?>" style="border: 1px solid black">
                    <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($row['nama_region']); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['luas'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['luas'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['rutt'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['rutt'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['atlsdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['atlsdhi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['atlsdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['atlsdbi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['btisdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['btisdhi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['btisdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['btisdbi'], 0);
                      } ?></td>
                    <?php
                    foreach ($row['data_aktual'] as $r) {
                      if ($r['prd2'] < $r['prd3'] and $r['prd2'] <> 0) {
                        $merah = '#F00';
                      } elseif ($r['prd2'] == 0) {
                        $merah = '#FFF';
                      } else {
                        $merah = '';
                      }
                    ?>
                      <td class="td" style="vertical-align:middle;text-align:right;color:<?php echo $merah ?>;background-color:<?php echo $bb ?>">
                        <?php if ($r['prd2'] == 0) {
                          echo '';
                        } else {
                          echo number_format($r['prd2'], 0);
                        } ?></td>
                    <?php } ?>
                    <!-- <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php //echo $bb 
                                                                                                        ?>">
                        <?php  //if ($row['hi'] == 0) {
                        //echo '';
                        //} else {
                        //  echo number_format($row['hi'], 0);
                        //}
                        ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php //echo $bb 
                                                                                                    ?>">
                        <?php  //if ($row['hl']  == 0) {
                        //  echo '';
                        //} else {
                        //  echo number_format($row['hl'], 0);
                        //}
                        ?></td> -->
                    <td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:
                      <?php echo $bb ?>;color:
                      <?php if ($row['kurang'] > 0) {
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
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp0 ?>;color:<?php echo $fp0 ?>">
                      <?php if ($row['kurang'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['kurang'], 0);
                      } ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['hbl'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['hbl'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['atisdhi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['atisdhi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['atisdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['atisdbi'], 0);
                      } ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['tsnssbbc'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['tsnssbbc'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['asnssdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['asnssdbi'], 0);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['asnssdbi'] == 0 || $row['tsnssbbc'] == 0 ? '' : round(($row['asnssdbi'] / $row['tsnssbbc']) * 100, 0)) ?>;color:<?php echo fn_font(round(($row['asnssdbi'] / $row['tsnssbbc']) * 100, 0)) ?>">
                      <?php
                      echo $row['asnssdbi'] == 0 || $row['tsnssbbc'] == 0 ? '' : round(($row['asnssdbi'] / $row['tsnssbbc']) * 100, 0);
                      ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['persdhi']) ?>;color:<?php echo fn_font($row['persdhi']) ?>">
                      <?php echo round($row['gpersdhi'], 2) ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['persdbi']) ?>;color:<?php echo fn_font($row['persdbi']) ?>">
                      <?php echo round($row['gpersdbi'], 2) ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['bibl']) ?>;color:<?php echo fn_font($row['bibl']) ?>">
                      <?php echo round($row['gbibl'], 2) ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['persdhib']) ?>;color:<?php echo fn_font($row['persdhib']) ?>">
                      <?php echo number_format($row['persdhib'], 0) ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo bg_grwn($row['persdbib']) ?>;color:<?php echo fn_font($row['persdbib']) ?>">
                      <?php echo number_format($row['persdbib'], 0) ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?php if ($row['luas'] == 0 or $row['atisdbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['atisdbi'] / $row['luas'], 2);
                      } ?></td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>



<script>
  $(document).ready(function() { //position:"fixed",top:0

    var table = $('#example').DataTable({
      "aLengthMenu": [
        [10, 25, 50, 100, -1],
        [10, 25, 50, 100, "All"]
      ],
      "iDisplayLength": 50,
      bSort: false,
      fixedColumns: true,
      fixedColumns: {
        left: 2
      },

    });


    //================================================= 
    var table = $('.content-table').DataTable({
      scrollY: '70vh',
      scrollCollapse: true,
      scrollX: true,
      bSort: false,
      //  autoWidth: false,

      columnDefs: [{
        targets: [0, 1],
        width: '100px'
      }, ],
      initComplete: function() {
        this.api().columns().every(function() {
          var that = this;
          $('input', this.footer()).on('keyup change clear', function() {
            if (that.search() !== this.value) {
              that
                .search(this.value)
                .draw();
            }
          });
        });
      }
    });

    $('a.toggle-vis').on('click', function(e) {
      e.preventDefault();
      var column = table.column($(this).attr('data-column'));
      column.visible(!column.visible());
    });

  });
</script>