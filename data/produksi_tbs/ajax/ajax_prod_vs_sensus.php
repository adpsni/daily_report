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
  $pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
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
$bln = date('m', strtotime('-1 month', strtotime($pi)));
if (substr($bln, 0, 1) == 0) {
  $bln2 = substr($bln, 1);
} else {
  $bln2 = $bln;
}
$thn2 = date('Y', strtotime('-1 year', strtotime($pi)));

$tsdhi = sdhi($w0);
$bi = 'b' . $bln1;
$bl = 'b' . $bln2;
$sbl = sdbl($bln1);
if ($bln1 == 10) {
  $blna = 'OKTOBER';
  $blnb = 'OKT';
} elseif ($bln1 == 11) {
  $bln = 'NOVEMBER';
  $blnb = 'NOV';
} elseif ($bln1 == 12) {
  $blna = 'DESEMBER';
  $blnb = 'DES';
} else {
  $blna = bulan_angka($bln1);
  $blnb = ba($bln1);
}

if ($bln1 == 1) {
  $sdblbbc = '';
  $sdhibbc = $tsdhi;
} elseif ($bln1 == 2) {
  $sdblbbc = 'b1';
  $sdhibbc = $tsdhi;
} elseif ($bln1 == 3) {
  $sdblbbc = 'b1+b2';
  $sdhibbc = $tsdhi;
} elseif ($bln1 == 4) {
  $sdblbbc = 'b1+b2+b3';
  $sdhibbc = $tsdhi;
} elseif ($bln1 == 5) {
  $sdblbbc = '';
  $sdhibbc = $tsdhi;
} elseif ($bln1 == 6) {
  $sdblbbc = 'b5';
  $sdhibbc = $tsdhi;
} elseif ($bln1 == 7) {
  $sdblbbc = 'b5+b6';
  $sdhibbc = $tsdhi;
} elseif ($bln1 == 8) {
  $sdblbbc = 'b5+b6+b7';
  $sdhibbc = $tsdhi;
} elseif ($bln1 == 9) {
  $sdblbbc = '';
  $sdhibbc = $tsdhi;
} elseif ($bln1 == 10) {
  $sdblbbc = 'b9+b10';
  $sdhibbc = $tsdhi;
} elseif ($bln1 == 11) {
  $sdblbbc = 'b9+b10';
  $sdhibbc = $tsdhi;
} elseif ($bln1 == 12) {
  $sdblbbc = 'b9+b10+b11';
  $sdhibbc = $tsdhi;
}

if ($bln1 == 1 or $bln1 == 2 or $bln1 == 3 or $bln1 == 4) {
  $sbbc = 'BBC1';
  $tb1 = 'JAN';
  $tb2 = 'FEB';
  $tb3 = 'MAR';
  $tb4 = 'APR';
  $tbbc = 'b1+b2+b3+b4';
  $cw1 = 1;
  $cw2 = 2;
  $cw3 = 3;
  $cw4 = 4;
}
if ($bln1 == 5 or $bln1 == 6 or $bln1 == 7 or $bln1 == 8) {
  $sbbc = 'BBC2';
  $tb1 = 'MEI';
  $tb2 = 'JUN';
  $tb3 = 'JUL';
  $tb4 = 'AGT';
  $tbbc = 'b5+b6+b7+b8';
  $cw1 = 5;
  $cw2 = 6;
  $cw3 = 7;
  $cw4 = 8;
}
if ($bln1 == 9 or $bln1 == 10 or $bln1 == 11 or $bln1 == 12) {
  $sbbc = 'BBC3';
  $tb1 = 'SEP';
  $tb2 = 'OKT';
  $tb3 = 'NOV';
  $tb4 = 'DES';
  $tbbc = 'b9+b10+b11+b12';
  $cw1 = 9;
  $cw2 = 10;
  $cw3 = 11;
  $cw4 = 12;
}

$x1 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw1' ");
$x2 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw1' and (ket='M' or ket='L') ");
while ($b1 = mysqli_fetch_array($x1)) {
  $hk_bi_cw1 = $b1['tgl'];
}
while ($b2 = mysqli_fetch_array($x2)) {
  $mcw1 = $b2['tgl'];
}
$hke_cw1 = $hk_bi_cw1 - $mcw1;
$x3 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw2' ");
$x4 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw2' and (ket='M' or ket='L') ");
while ($b1 = mysqli_fetch_array($x3)) {
  $hk_bi_cw2 = $b1['tgl'];
}
while ($b2 = mysqli_fetch_array($x4)) {
  $mcw2 = $b2['tgl'];
}
$hke_cw2 = $hk_bi_cw2 - $mcw2;
$x5 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw3' ");
$x6 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw3' and (ket='M' or ket='L') ");
while ($b1 = mysqli_fetch_array($x5)) {
  $hk_bi_cw3 = $b1['tgl'];
}
while ($b2 = mysqli_fetch_array($x6)) {
  $mcw3 = $b2['tgl'];
}
$hke_cw3 = $hk_bi_cw3 - $mcw3;
$x7 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw4' ");
$x8 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$cw4' and (ket='M' or ket='L') ");
while ($b1 = mysqli_fetch_array($x7)) {
  $hk_bi_cw4 = $b1['tgl'];
}
while ($b2 = mysqli_fetch_array($x8)) {
  $mcw4 = $b2['tgl'];
}
$hke_cw4 = $hk_bi_cw4 - $mcw4;
$hke_sdbi = $hke_cw1 + $hke_cw2 + $hke_cw3 + $hke_cw4;

$sebulan = $ml = 0;
for ($pb = $cw1; $pb <= $cw4; $pb++) {
  $sbln = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$pb' ");
  $hml = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$pb' and (ket='M' or ket='L') ");
  while ($ttl = mysqli_fetch_array($sbln)) {
    $sebulan += $ttl['tgl'];
  }
  while ($ttl = mysqli_fetch_array($hml)) {
    $ml += $ttl['tgl'];
  }
}
$hke = $sebulan - $ml;

$terpakai = $mltpk = 0;
for ($pb = $cw1; $pb <= $bln1; $pb++) {
  $sbln = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$pb' ");
  $hml = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$pb' and (ket='M' or ket='L') ");
  while ($ttl = mysqli_fetch_array($sbln)) {
    $terpakai += $ttl['tgl'];
  }
  while ($ttl = mysqli_fetch_array($hml)) {
    $mltpk += $ttl['tgl'];
  }
}
$hke_terpakai_sdbi = $terpakai - $mltpk;

$hb1 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' ");
$hb2 = mysqli_query($conn, "SELECT count(tgl) as tgl FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and (ket='M' or ket='L') ");
while ($b1 = mysqli_fetch_array($hb1)) {
  $hk_bi_sebulan = $b1['tgl'];
}
while ($b2 = mysqli_fetch_array($hb2)) {
  $mlbi = $b2['tgl'];
}
$hke_bi = $hk_bi_sebulan - $mlbi;

$hke_sd = 0;
for ($to = 1; $to <= $w0; $to++) {
  $hb3 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$to' ");
  while ($b3 = mysqli_fetch_array($hb3)) {
    if ($b3['ket'] == '') {
      $hke_sd = $hke_sd + 1;
    } else {
      $hke_sd = $hke_sd;
    }
  }
}
if ($bln1 == 1 or $bln1 == 5 or $bln1 == 9) {
  $hke_sbl = '';
} elseif ($bln1 == 2 or $bln1 == 6 or $bln1 == 10) {
  $hke_sbl = $hke_cw1;
} elseif ($bln1 == 3 or $bln1 == 7 or $bln1 == 11) {
  $hke_sbl = $hke_cw1 + $hke_cw2;
} elseif ($bln1 == 4 or $bln1 == 8 or $bln1 == 12) {
  $hke_sbl = $hke_cw1 + $hke_cw2 + $hke_cw3;
}

$hke_sisa = $hke_bi - $hke_sd;
$sisa_hari = $hke_bi - ($hke_bi - $hke_sisa);
$sisa_hke_bbc = ($hke_sdbi - ($hke_sbl + ($hke_bi - $hke_sisa)));

?>


<section>
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="table-responsive">
            <table id="<?php if (isset($_GET['c']) == 1) {
                          echo 'no';
                        } else {
                          echo 'example';
                        } ?>" class="table-hover table-bordered" width="100%">
              <thead class="bg-primary">
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="3">RUT<br>TSM</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="3">Luas<br>TSM<br>(Ha)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="18">TONASE</th>
                <tr class="text-white" style="border: 1px solid black">
                  <th style="vertical-align:middle;text-align:center" colspan="2">SENSUS <?php echo str_replace('C', 'C ', $sbbc) ?></th>
                  <th style="vertical-align:middle;text-align:center" colspan="4">AKTUAL <?php echo str_replace('BBC', 'CATURWULAN ', $sbbc) ?></th>
                  <th style="vertical-align:middle;text-align:center" colspan="6">AKTUAL HARIAN BULAN <?php echo $blna ?></th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">REKAP AKTUAL</th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">Ach<br><?php echo str_replace('C', 'C ', $sbbc) ?><br>(%)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">SISA <?php echo str_replace('C', 'C ', $sbbc) ?></th>
                  <th style="vertical-align:middle;text-align:center" rowspan="2">AKT<br>RATA2<br><?php echo $blnb ?></th>
                <tr class="text-white" style="border: 1px solid black">
                  <th style="vertical-align:middle;text-align:center"><?php echo str_replace('BBC', 'CW', $sbbc) ?></th>
                  <th style="vertical-align:middle;text-align:center">Rata2<br>Harian</th>
                  <th style="vertical-align:middle;text-align:center"><?php echo $tb1 ?></th>
                  <th style="vertical-align:middle;text-align:center"><?php echo $tb2 ?></th>
                  <th style="vertical-align:middle;text-align:center"><?php echo $tb3 ?></th>
                  <th style="vertical-align:middle;text-align:center"><?php echo $tb4 ?></th>
                  <?php
                  if ($w0 <= 6) {
                    $wa = 1;
                    $wb = 6;
                  } else {
                    $wa = $w0 - 5;
                    $wb = $w0;
                  }
                  for ($ms = $wa; $ms <= $wb; $ms++) {
                    $hari = $thn1 . '-' . $bln1 . '-' . $ms;
                    $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1' and tgl='$ms' ");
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
                    echo '<th  style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center">' . hari($hari) . '<br><strong>' . $ms . '</strong></th>';
                  } ?>
                  <th style="vertical-align:middle;text-align:center">Bi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">Bulan</th>
                  <th style="vertical-align:middle;text-align:center">Harian</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 0;
                $tahun_sekarang = date('Y');
                $data_reg = get_estate($pu);
                $rg = $data_reg['data_region'];
                $where = $data_reg['where'];
                $field = field('Estate');
                $field_harian = $field['hari'];
                $field_bulanan = $field['bulan'];

                if ($cw1 < $bln1) {
                  $bcw1 = 'b' . $cw1;
                  $tb1 = "b.tahun='$thn1'";
                  $db1 = "master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit";
                  $field_1 = $field_bulanan;
                } else {
                  $bcw1 = $tsdhi;
                  $tb1 = "b.tahun='$thn1' and b.periode='$cw1'";
                  $db1 = "master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit";
                  $field_1 = $field_harian;
                }
                if ($cw2 < $bln1) {
                  $tb2 = "b.tahun='$thn1'";
                  $db2 = "master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit";
                  $field_2 = $field_bulanan;
                } else {
                  $tb2 = "b.tahun='$thn1' and b.periode='$cw2'";
                  $db2 = "master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit";
                  $field_2 = $field_harian;
                }

                if ($cw3 < $bln1) {
                  $tb3 = "b.tahun='$thn1'";
                  $db3 = "master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit";
                  $field_3 = $field_bulanan;
                } else {
                  $tb3 = "b.tahun='$thn1' and b.periode='$cw3'";
                  $db3 = "master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit";
                  $field_3 = $field_harian;
                }
                if ($cw4 < $bln1) {
                  $tb4 = "b.tahun='$thn1'";
                  $db4 = "master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit";
                  $field_4 = $field_bulanan;
                } else {
                  $tb4 = "b.tahun='$thn1' and b.periode='$cw4'";
                  $db4 = "master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit";
                  $field_4 = $field_harian;
                }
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
                // $tabel_pb_rut = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='RUTT' AND $where");

                $tabel_produksi_harian = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

                $tabel_produksi_bulanan = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

                $tabel_produksi_budget_bulanan_prst = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Sensus' and b.id_detail='PRST' AND $where");

                // $tabel_panen_bulan = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='LSTM' AND $where");


                $arr1 = mysqli_query($conn, "SELECT $field_1 FROM $db1 WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND $tb1 and b.ket='Aktual' and b.id_detail='PRDT' AND $where");
                $arr2 = mysqli_query($conn, "SELECT $field_2 FROM $db2 WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND $tb2 and b.ket='Aktual' and b.id_detail='PRDT' AND $where");
                $arr3 = mysqli_query($conn, "SELECT $field_3 FROM $db3 WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND $tb3 and b.ket='Aktual' and b.id_detail='PRDT' AND $where");
                $arr4 = mysqli_query($conn, "SELECT $field_4 FROM $db4 WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND $tb4 and b.ket='Aktual' and b.id_detail='PRDT' AND $where");
                
                $data_rut = sph_rut_oss($thn1, 'RUT');
                
                if ($db_unit->num_rows > 0) {
                  $rg = order_unit($pu, $db_unit);
                }

                $data = [];
                foreach ($rg as $key => $tp) {
                  $data[$key] = $tp;
                  $region = $tp['nama_region'];
                  $no++;

                  // $rut = get_sum_bi_avarage($bi, $tabel_pb_rut, $region);
                  $rut = get_sum_bi_avarage('rut_tsm', $data_rut, $region);
                  $data[$key] += ['rut' => $rut];
                  $luas = get_sum_bi2('actual', $tbl_est_ha_tsm_thi, $region);
                  // $luas = get_sum_bl('b' . $bln1, $tabel_panen_bulan, $region);
                  $data[$key] += ['luas' => $luas];

                  $aktbi =  get_sum_tsdhi($w0, $tabel_produksi_harian, $region);
                  $data[$key] += ['aktbi' => $aktbi];

                  $aktsbl = bbc2($bln1, $tabel_produksi_bulanan, $region);

                  $aktsb = $aktbi + $aktsbl;
                  $data[$key] += ['aktsb' => $aktsb];

                  $snsbbc = bbc($bln1, $tabel_produksi_budget_bulanan_prst, $region);
                  $data[$key] += ['snsbbc' => $snsbbc];

                  $acw1 = sensus($w0, $bln1, $cw1, $arr1, $region);
                  $asd1 = $acw1;
                  $data[$key] += ['asd1' => $asd1];

                  $acw2 = sensus($w0, $bln1, $cw2, $arr2, $region);
                  $asd2 = $acw2;
                  $data[$key] += ['asd2' => $asd2];

                  $acw3 = sensus($w0, $bln1, $cw3, $arr3, $region);
                  $asd3 = $acw3;
                  $data[$key] += ['asd3' => $asd3];

                  $acw4 = sensus($w0, $bln1, $cw4, $arr4, $region);
                  $asd4 = $acw4;
                  $data[$key] += ['asd4' => $asd4];


                  if ($snsbbc == 0 or $aktsb == 0) {
                    $ach_sb = 0;
                    $data[$key] += ['ach_sb' => $ach_sb];
                  } else {
                    $ach_sb = ($aktsb / $snsbbc) * 100;
                    $data[$key] += ['ach_sb' => $ach_sb];
                  }
                  if ($w0 <= 6) {
                    $wa = 1;
                    $wb = 6;
                  } else {
                    $wa = $w0 - 5;
                    $wb = $w0;
                  }
                  for ($ms = $wa; $ms <= $wb; $ms++) {
                    $prd2 = 'tgl' . $ms;
                    if ($ms == 1) {
                      $m = 1;
                    } else {
                      $m = $ms - 1;
                    }
                    $prd3 = 'tgl' . $m;

                    $hi_hl = get_sum_hi_hl($prd2, $prd3, $tabel_produksi_harian, $region);
                    array_push($data[$key], ['prd2' => $hi_hl['hi'], 'prd3' => $hi_hl['hl']]);
                  }
                }
                foreach ($data as $key => $row) {
                  $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];


                ?>
                  <tr class="<?= $tebal ?>" style="border: 1px solid black">
                    <td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?= $bb ?>"><?= uk($row['nama_region']); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                      <?= $row['rut'] == 0 ? '' : number_format($row['rut'], 2); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                      <?= $row['luas'] == 0 ? '' : number_format($row['luas'], 0); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                      <?= $row['snsbbc'] == 0 ? '' : number_format($row['snsbbc'], 0); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                      <?= ($row['snsbbc'] == 0 or $hke == 0) ? '' : number_format($row['snsbbc'] / $hke, 0); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                      <?= $row['asd1'] == 0 ? '' : number_format($row['asd1'], 0); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                      <?= $row['asd2'] == 0 ? '' : number_format($row['asd2'], 0); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                      <?= $row['asd3'] == 0 ? '' : number_format($row['asd3'], 0); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                      <?= $row['asd4'] == 0 ? '' : number_format($row['asd4'], 0); ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[0]['prd2'] < $row[0]['prd3'] ? '#F00' : '' ?>;background-color:<?php echo $bb ?>">
                      <?= $row[0]['prd2'] == 0 ? '' : number_format($row[0]['prd2'], 0); ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[1]['prd2'] < $row[1]['prd3'] ? '#F00' : '' ?>;background-color:<?php echo $bb ?>">
                      <?= $row[1]['prd2'] == 0 ? '' : number_format($row[1]['prd2'], 0); ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[2]['prd2'] < $row[2]['prd3'] ? '#F00' : '' ?>;background-color:<?php echo $bb ?>">
                      <?= $row[2]['prd2'] == 0 ? '' : number_format($row[2]['prd2'], 0); ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[3]['prd2'] < $row[3]['prd3'] ? '#F00' : '' ?>;background-color:<?php echo $bb ?>">
                      <?= $row[3]['prd2'] == 0 ? '' : number_format($row[3]['prd2'], 0); ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[4]['prd2'] < $row[4]['prd3'] ? '#F00' : '' ?>;background-color:<?php echo $bb ?>">
                      <?= $row[4]['prd2'] == 0 ? '' : number_format($row[4]['prd2'], 0); ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[5]['prd2'] < $row[5]['prd3'] ? '#F00' : '' ?>;background-color:<?php echo $bb ?>">
                      <?= $row[5]['prd2'] == 0 ? '' : number_format($row[5]['prd2'], 0); ?></td>


                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                      <?= $row['aktbi'] == 0 ? '' : number_format($row['aktbi'], 0); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                      <?= $row['aktsb'] == 0 ? '' :  number_format($row['aktsb'], 0); ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:
                      <?= $bb ?>;background:<?= bg_grwn($row['ach_sb']) ?>;color:<?= fn_font($row['ach_sb']) ?>">
                      <?= $row['ach_sb'] == 0 ? '' : number_format($row['ach_sb'], 2); ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>;color:<?= (($row['snsbbc'] - $row['aktsb']) < 0) ? '#00F' : '#000'; ?>">
                      <?= ($row['aktsb'] == 0 or $row['snsbbc'] == 0) ? '' : number_format($row['snsbbc'] - $row['aktsb'], 0); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>;color:
                      <?php if ((($row['snsbbc'] - $row['aktsb']) / $sisa_hke_bbc) < 0) {
                        echo '#00F';
                      } else {
                        echo '#000';
                      } ?>">
                      <?= (($row['snsbbc'] - $row['aktsb']) == 0 or $sisa_hke_bbc == 0) ? '' : number_format(($row['snsbbc'] - $row['aktsb']) / $sisa_hke_bbc, 0); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?= ($row['aktbi'] == 0 or $hke_sisa == 0) ? '' : number_format($row['aktbi'] / ($hke_bi - $hke_sisa), 0); ?></td>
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

<script type="text/javascript" charset="utf-8" src="DataTables/KeyTable-2.7.0/js/dataTables.keyTable.js"></script>
<script>
  $(document).ready(function() {
    var table = $('#example').DataTable({
      "aLengthMenu": [
        [10, 25, 50, 100, -1],
        [10, 25, 50, 100, "All"]
      ],
      "iDisplayLength": 50,
      //responsive: true,
      //paging: false,        
      bSort: false,
      fixedColumns: true,
      fixedColumns: {
        left: 2
      },
      fixedHeader: {
        header: true,
        footer: true
      }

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
    //--------------------------------------------------------
  });
</script>