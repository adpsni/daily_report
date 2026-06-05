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
$sbl = sdbl($bln1);
$bi = 'b' . $bln1;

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
  $bg1 = 'b2';
  $bg2 = 'b3';
  $bg3 = 'b4';
  $bg4 = 'b5';
  $bg5 = 'b6';
} elseif ($bln1 == '7') {
  $bg1 = 'b3';
  $bg2 = 'b4';
  $bg3 = 'b5';
  $bg4 = 'b6';
  $bg5 = 'b7';
} elseif ($bln1 == '8') {
  $bg1 = 'b4';
  $bg2 = 'b5';
  $bg3 = 'b6';
  $bg4 = 'b7';
  $bg5 = 'b8';
} elseif ($bln1 == '9') {
  $bg1 = 'b5';
  $bg2 = 'b6';
  $bg3 = 'b7';
  $bg4 = 'b8';
  $bg5 = 'b9';
} elseif ($bln1 == '10') {
  $bg1 = 'b6';
  $bg2 = 'b7';
  $bg3 = 'b8';
  $bg4 = 'b9';
  $bg5 = 'b10';
} elseif ($bln1 == '11') {
  $bg1 = 'b7';
  $bg2 = 'b8';
  $bg3 = 'b9';
  $bg4 = 'b10';
  $bg5 = 'b11';
} elseif ($bln1 == '12') {
  $bg1 = 'b8';
  $bg2 = 'b9';
  $bg3 = 'b10';
  $bg4 = 'b11';
  $bg5 = 'b12';
}
?>

<?php $bb = array('JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGT', 'SEP', 'OKT', 'NOV', 'DES'); ?>
<section class="section">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="table-responsive">
            <!--<table id="example" class="table table-hover table-bordered" width="100%"> -->
            <table id="<?php if (isset($_GET['c']) == 1) {
                          echo 'no';
                        } else {
                          echo 'example';
                        } ?>" class="table-hover table-bordered" width="100%">
              <thead class="bg-primary">
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">RUT</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Luas<br>TSM</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Target<br>Panen<br>(Ha)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="5">HISTORIS BULANAN</th>
                  <th style="vertical-align:middle;text-align:center" colspan="12">Historis Per Tanggal Bulan ini</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">REKAP</th>
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg1) - 1] ?></th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg2) - 1] ?></th>
                  <th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg3) - 1] ?></th>
                  <th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg4) - 1] ?></th>
                  <th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg5) - 1] ?></th>
                  <?php
                  if ($w0 <= 10) {
                    $wa = 1;
                    $wb = 10;
                  } else {
                    $wa = $w0 - 9;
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
                  } ?>
                  <th style="vertical-align:middle;text-align:center">Var</th>
                  <th style="vertical-align:middle;text-align:center">Hi-HL</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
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

                $tbl_rut = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='RUTT' AND $where");

                // $tbl_ltsm = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='LSTM' AND $where");

                $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' ");

                $Fatil = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='HTKS' AND $where");

                $Fatil2 = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='LTGP' AND $where");



                $t2 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='HTKS' AND $where");

                $tgl_hi = date("Y-m-d", strtotime($pi));
                $tbl_tgpn_hi = mysqli_query($conn, "SELECT b.tanggal_transaksi, a.nama_provinsi as id_lokasi,a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.divisi, b.luas_panen_normal  FROM master_data.master_unit_usaha a INNER JOIN oss.db_taksasi_panen b ON b.divisi = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tanggal_transaksi='$tgl_hi'AND $where");

                if ($thn1 == 2025 && $bln1 >= 10) {
                  $tgl_hi = date("Y-m-d", strtotime($pi));
                  $tgl_hl = date("Y-m-d", strtotime($pl));
                  $luas_panen = luas_and_puspanen_oss($pu, $tgl_hi, $tgl_hl);
                  $luas_panen_actual =  $luas_panen['luas_panen_aktual'];
                  $taksasi = taksasi_oss($pu, $tgl_hi, $tgl_hl);
                  $luas_panen_taksasi =  $taksasi['luas_panen_taksasi'];
                } elseif ($thn1 > 2025) {
                  $tgl_hi = date("Y-m-d", strtotime($pi));
                  $tgl_hl = date("Y-m-d", strtotime($pl));
                  $luas_panen = luas_and_puspanen_oss($pu, $tgl_hi, $tgl_hl);
                  $luas_panen_actual =  $luas_panen['luas_panen_aktual'];
                  $taksasi = taksasi_oss($pu, $tgl_hi, $tgl_hl);
                  $luas_panen_taksasi =  $taksasi['luas_panen_taksasi'];
                } else {
                  $t1 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='HTKS' AND $where");
                }

                $data = [];
                foreach ($rg as $key => $tp) {
                  $data[$key] = $tp;
                  $region = $tp['nama_region'];
                  $no++;
                  //-----------------------------------------------------------------
                  $luas_tsm = get_sum_bi2('actual', $tbl_est_ha_tsm_thi, $region);
                  $rut = get_sum_bi_avarage($bi, $tbl_rut, $region);

                  $tgpn = get_tgpn_oss($tbl_tgpn_hi, $region, 'luas_panen_normal');
                  $data[$key] += ['rut' => $rut, 'luas_tsm' => $luas_tsm, 'tgpn' => $tgpn];


                  if ($w0 <= 10) {
                    $wa = 1;
                    $wb = 10;
                  } else {
                    $wa = $w0 - 9;
                    $wb = $w0;
                  }
                  $lp = 0;
                  $lpm = 0;
                  for ($ms = $wa; $ms <= $wb; $ms++) {
                    $hi = 'tgl' . $ms;
                    if ($ms == 1) {
                      $m = 1;
                    } else {
                      $m = $ms - 1;
                    }
                    $hl = 'tgl' . $m;
                    if ($ms <= $w0) {
                      if ($thn1 == 2025 && $bln1 >= 10) {
                        $lp = get_sum_hi_3($hi, $luas_panen_taksasi, $luas_panen_actual, $region);
                      } elseif ($thn1 > 2025) {
                        $lp = get_sum_hi_3($hi, $luas_panen_taksasi, $luas_panen_actual, $region);
                      } else {
                        $lp = get_sum_hi($hi, $t1, $region);
                      }
                    } else {
                      $lp = 0;
                      $lpm = 0;
                    }

                    $data[$key]['data_tgl'][] = ['lp' => $lp];
                  }
                  if ($thn1 == 2025 && $bln1 >= 10) {
                    $hi = get_sum_hi_3($ptg1, $luas_panen_taksasi, $luas_panen_actual, $region);
                    $hl = get_sum_hi_3($ptg2, $luas_panen_taksasi, $luas_panen_actual, $region);
                    $shi = get_sum_tsdhi3($w0, $luas_panen_taksasi, $luas_panen_actual, $region);

                    $data[$key] += ['shi' => $shi];
                  } elseif ($thn1 > 2025) {
                    $hi = get_sum_hi_3($ptg1, $luas_panen_taksasi, $luas_panen_actual, $region);
                    $hl = get_sum_hi_3($ptg2, $luas_panen_taksasi, $luas_panen_actual, $region);
                    $shi = get_sum_tsdhi3($w0, $luas_panen_taksasi, $luas_panen_actual, $region);

                    $data[$key] += ['shi' => $shi];
                  } else {
                    $hi = get_sum_hi($ptg1, $t1, $region);
                    $hl = get_sum_hi($ptg2, $t1, $region);
                    $shia = get_sum_tsdhi($w0, $t1, $region);
                    $jshi = 0;
                    for ($ns = 1; $ns <= $w0; $ns++) {
                      $tgl = 'tgl' . $ns;
                      $n0 = get_sum_hi($tgl, $t1, $region);
                      if ($n0 == 0) {
                        $jshi = $jshi;
                      } else {
                        $jshi++;
                      }
                    }
                    if ($shia == 0 or $jshi == 0) {
                      $shi = 0;
                      $data[$key] += ['shi' => $shi];
                    } else {
                      $shi = $shia / $jshi;
                      $data[$key] += ['shi' => $shi];
                    }
                  }

                  $x = 31;
                  $b1 = preg_replace('/\D/', '', $bg1);
                  $b2 = preg_replace('/\D/', '', $bg2);
                  $b3 = preg_replace('/\D/', '', $bg3);
                  $b4 = preg_replace('/\D/', '', $bg4);
                  $b5 = preg_replace('/\D/', '', $bg5);
                  if ($bln1 == $b1) {
                    $val1 = $shi;
                  } else {
                    $val1 = get_sum_tsdhi_estate($x, $b1, $t2, $region);
                    $sum_tgl1 = sum_tgl($b1, $fr0);
                    $val1 = $val1 / $sum_tgl1;
                  }
                  if ($bln1 == $b2) {
                    $val2 = $shi;
                  } else {
                    $val2 = get_sum_tsdhi_estate($x, $b2, $t2, $region);
                    $sum_tgl2 = sum_tgl($b2, $fr0);
                    $val2 = $val2 / $sum_tgl2;
                  }
                  if ($bln1 == $b3) {
                    $val3 = $shi;
                  } else {
                    $val3 = get_sum_tsdhi_estate($x, $b3, $t2, $region);
                    $sum_tgl3 = sum_tgl($b3, $fr0);
                    $val3 = $val3 / $sum_tgl3;
                  }
                  if ($bln1 == $b4) {
                    $val4 = $shi;
                  } else {
                    $val4 = get_sum_tsdhi_estate($x, $b4, $t2, $region);
                    $sum_tgl4 = sum_tgl($b4, $fr0);
                    $val4 = $val4 / $sum_tgl4;
                  }
                  if ($bln1 == $b5) {
                    $val5 = $shi;
                  } else {
                    $val5 = get_sum_tsdhi_estate($x, $b5, $t2, $region);
                    $sum_tgl5 = sum_tgl($b5, $fr0);
                    $val5 = $val5 / $sum_tgl5;
                  }
                  $dataBulan = [
                    'avn1' => $avn1 = $val1,
                    'avn2' => $avn2 = $val2,
                    'avn3' => $avn3 =  $val3,
                    'avn4' => $avn4 = $val4,
                    'avn5' => $avn5 =  $val5
                  ];


                  $data[$key] += $dataBulan;

                  $length = $Fatil->num_rows - 1;
                  $sbln = get_sum_sbi($bln1, $Fatil, $region);

                  if ($sbln == 0) {
                    $sbi = 0;
                    $data[$key] += ['sbi' => $sbi];
                  } else {
                    $sbi = ($sbln + $shi) / $bln1;
                    $data[$key] += ['sbi' => $sbi];
                  }
                  if ($bln1 == 1) {
                    $sbi = $shi;
                    $data[$key] += ['sbi' => $sbi];
                  } else {
                    $sbi = $sbi;
                    $data[$key] += ['sbi' => $sbi];
                  }
                  if ($hi == 0 or $hl == 0) {
                    $kurang = 0;
                    $data[$key] += ['kurang' => $kurang];
                  } else {
                    $kurang = ($hi - $hl);
                    $data[$key] += ['kurang' => $kurang];
                  }
                }
                foreach ($data as $key => $row) {
                  if ($row['kurang'] > 0) {
                    $fp0 = '#FFF';
                    $wp0 = '#F00';
                  } //merah
                  elseif ($row['kurang'] < 0) {
                    $fp0 = '#000';
                    $wp0 = '#0F0';
                  } //biru
                  else {
                    $fp0 = '#FFF';
                    $wp0 = '';
                  }
                  $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];
                ?>
                  <tr class="<?= $tebal ?>" style="border: 1px solid black">
                    <td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?= $bb ?>"><?= uk($row['nama_region']); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?= $row['rut'] == 0 ? '' : number_format($row['rut'], 2); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?= $row['luas_tsm'] == 0 ? '' : number_format($row['luas_tsm'], 0); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;color:#03F;background-color:<?= $bb ?>">
                      <?= $row['tgpn'] == 0 ? '' : number_format($row['tgpn'], 0); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['avn1'] == 0 ? '' : number_format($row['avn1'], 0); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['avn2'] == 0 ? '' : number_format($row['avn2'], 0); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['avn3'] == 0 ? '' : number_format($row['avn3'], 0); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['avn4'] == 0 ? '' : number_format($row['avn4'], 0); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['avn5'] == 0 ? '' : number_format($row['avn5'], 0); ?></td>

                    <?php foreach ($row['data_tgl'] as $row2) {
                    ?>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"> <?= $row2['lp'] == 0 ? '' : number_format($row2['lp'], 0); ?>
                      </td>
                    <?php } ?>

                    <td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?= $bb ?>;color:<?= $row['kurang'] < 0 ? '#0F0' : '#F00' ?>">
                      <?= $row['kurang'] < 0 ? '▼' : ($row['kurang'] > 0 ? '▲' : '') ?> </td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:
                      <?= $bb ?>;background:<?= $wp0 ?>;color:<?= $fp0 ?>">
                      <?= $row['kurang'] == 0 ? '' : number_format($row['kurang'], 0); ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                      <?= $row['shi'] == 0 ? '' : number_format($row['shi'], 0); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                      <?= $row['sbi'] == 0 ? '' : number_format($row['sbi'], 0); ?></td>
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
      // fixedHeader: {
      //     header: true,
      //     footer: true
      // }
    });
    //================================================= 
    //   var table = $('.content-table').DataTable({
    //       scrollY: '70vh',
    //       scrollCollapse: true,
    //       scrollX: true,
    // bSort: false,
    //      //  autoWidth: false,

    //       columnDefs: [ { targets: [0,1], width: '100px' }, ],
    //       initComplete: function () {
    //           this.api().columns().every(function () {
    //               var that = this;
    //               $('input', this.footer()).on('keyup change clear', function () {
    //                   if (that.search() !== this.value) {
    //                       that
    //                           .search(this.value)
    //                           .draw();
    //                   }  });   });   }   });

    //   $('a.toggle-vis').on('click', function (e) {
    //       e.preventDefault();
    //       var column = table.column($(this).attr('data-column'));
    //       column.visible(!column.visible());
    //         });  
    //--------------------------------------------------------
  });
</script>