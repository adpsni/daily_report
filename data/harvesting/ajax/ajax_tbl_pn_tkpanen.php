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
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Master<br>Hancak</th>
                  <th style="vertical-align:middle;text-align:center" colspan="5">HISTORIS BULANAN</th>
                  <th style="vertical-align:middle;text-align:center" colspan="12">Historis Per Tanggal Bulan ini</th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">REKAP</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">Var TK<br>(Aktual vs Kebutuhan)</th>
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
                  <th style="vertical-align:middle;text-align:center">Hi</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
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

                $tgl_efektif = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and ket='' and tgl <=$w0 ");
                $countTgl = mysqli_num_rows($tgl_efektif);

                $Fatil = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='TKPN' AND $where");

                $bhc = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='MHCK' AND $where");

                // $tbl_rut = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='RUTT' AND $where");
                $data_rut = sph_rut_oss($thn1, 'RUT');
                // $tbl_ltsm = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='LSTM' AND $where");



                $t2 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='TKPN' AND $where");

                $tgl_hi = date("Y-m-d", strtotime($pi));
                $tbl_ancak_panen = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='MHCK' AND $where");
                // $hancak = mysqli_query($conn, "SELECT b.tanggal_transaksi, a.nama_provinsi as id_lokasi,a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.divisi, b.jumlah_ancak  FROM master_data.master_unit_usaha a INNER JOIN oss.db_taksasi_panen b ON b.divisi = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tanggal_transaksi='$tgl_hi'AND $where");

                if ($thn1 == 2025 && $bln1 >= 10) {
                  $tgl_hi = date("Y-m-d", strtotime($pi));
                  $tgl_hl = date("Y-m-d", strtotime($pl));
                  $tk_panen = lhk_oss($pu, $tgl_hi, $tgl_hl);
                  $t1 =  $tk_panen['tk_hadir'];
                } elseif ($thn1 > 2025) {
                  $tgl_hi = date("Y-m-d", strtotime($pi));
                  $tgl_hl = date("Y-m-d", strtotime($pl));
                  $tk_panen = lhk_oss($pu, $tgl_hi, $tgl_hl);
                  $t1 =  $tk_panen['tk_hadir'];
                } else {
                  $t1 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='TKPN' AND $where");
                }

                $data = [];
                foreach ($rg as $key => $tp) {
                  $data[$key] = $tp;
                  $region = $tp['nama_region'];
                  $no++;

                  $luas_tsm = get_sum_bi2('actual', $tbl_est_ha_tsm_thi, $region);
                  // $rut = get_sum_bi_avarage($bi, $tbl_rut, $region);
                    $rut = get_sum_bi_avarage('rut_tsm', $data_rut, $region);
                  $data[$key] += ['rut' => $rut, 'luas_tsm' => $luas_tsm];
                  $hck = get_sum_bi_ancak($bi, $tbl_ancak_panen, $region);
                  // $hck = get_tgpn_oss($hancak, $region, 'jumlah_ancak');
                  $data[$key] += ['hck' => $hck];
                  $hck = 0;


                  //-----------------------------------------------------------------


                  $hi = get_sum_hi($ptg1, $t1, $region);
                  $hl = get_sum_hi($ptg2, $t1, $region);
                  // $shi = get_sum_tsdhi_avg($w0, $t1, $region);
                  $nshi = get_sum_tsdhi_hke($tgl_efektif, $t1, $region);
                  $shi = pembagian($nshi, $countTgl);

                  $data[$key] += ['hi' => $hi, 'shi' => $shi];

                  $x = 31;
                  $b1 = preg_replace('/\D/', '', $bg1);
                  $b2 = preg_replace('/\D/', '', $bg2);
                  $b3 = preg_replace('/\D/', '', $bg3);
                  $b4 = preg_replace('/\D/', '', $bg4);
                  $b5 = preg_replace('/\D/', '', $bg5);
                  if ($bln1 == $b1) {
                    $val1 = $shi;
                  } else {
                    $val1 = get_sum_bl($bg1, $Fatil, $region);
                  }
                  if ($bln1 == $b2) {
                    $val2 = $shi;
                  } else {
                    $val2 = get_sum_bl($bg2, $Fatil, $region);
                  }
                  if ($bln1 == $b3) {
                    $val3 = $shi;
                  } else {
                    $val3 = get_sum_bl($bg3, $Fatil, $region);
                  }
                  if ($bln1 == $b4) {
                    $val4 = $shi;
                  } else {
                    $val4 = get_sum_bl($bg4, $Fatil, $region);
                  }
                  if ($bln1 == $b5) {
                    $val5 = $shi;
                  } else {
                    $val5 = get_sum_bl($bg5, $Fatil, $region);
                  }
                  $dataBulan = [$val1, $val2, $val3, $val4, $val5];
                  $data[$key] += ['data_bulan' => $dataBulan];

                  $sbln = get_sum_sbi($bln1, $Fatil, $region);

                  $sbld = $sbln;
                  if ($sbld == 0) {
                    $sbi = 0;
                    $data[$key] += ['sbi' => $sbi];
                  } else {
                    $sbi = ($sbld + $shi) / $bln1;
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

                  // HISTORI PERTANGGAL
                  if ($w0 <= 10) {
                    $wa = 1;
                    $wb = 10;
                  } else {
                    $wa = $w0 - 9;
                    $wb = $w0;
                  }
                  for ($ms = $wa; $ms <= $wb; $ms++) {
                    $ripe = 'tgl' . $ms;
                    if ($ms == 1) {
                      $m = 1;
                    } else {
                      $m = $ms - 1;
                    }
                    $ripem = 'tgl' . $m;
                    if ($ms <= $w0) {
                      $lp = get_sum_hi($ripe, $t1, $region);
                      $lpm = get_sum_hi($ripem, $t1, $region);
                    } else {
                      $lp = 0;
                      $lpm = 0;
                    }


                    $data[$key]['data_tgl'][] = ['lp' => $lp, 'lpm' => $lpm];
                  }
                }
                foreach ($data as $key => $row) {
                  $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];

                  if ($row['kurang'] < 0) {
                    $fp0 = '#FFF';
                    $wp0 = '#F00';
                  } elseif ($row['kurang'] > 0) {
                    $fp0 = '#000';
                    $wp0 = '#0F0';
                  } //biru
                  else {
                    $fp0 = '#FFF';
                    $wp0 = '';
                  }

                ?>
                  <tr class="<?php echo $tebal ?>" style="border: 1px solid black">
                    <td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($row['nama_region']); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?= $row['rut'] == 0 ? '' : number_format($row['rut'], 2); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?= $row['luas_tsm'] == 0 ? '' : number_format($row['luas_tsm'], 0); ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:
                      <?= $bb ?>">
                      <?= $row['hck'] == 0 ? '' : number_format($row['hck'], 0); ?></td>
                    <?php foreach ($row['data_bulan'] as $val) {
                    ?>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $val == 0 ? '' : number_format($val, 0); ?></td>
                    <?php } ?>

                    <?php foreach ($row['data_tgl'] as $row2) {
                    ?>
                      <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row2['lp'] < $row2['lpm'] ? '#F00' : '' ?>;background-color:<?= $bb ?>"> <?= $row2['lp'] == 0 ? '' : number_format($row2['lp'], 0); ?>
                      </td>
                    <?php } ?>


                    <td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?= $bb ?>;color:
                    <?php if ($row['kurang'] > 0) {
                      echo '#0F0';
                    } else {
                      echo '#F00';
                    } ?>">
                      <?php
                      if ($row['kurang'] > 0) {
                        echo '▲';
                      } elseif ($row['kurang'] < 0) {
                        echo '▼';
                      } else {
                        echo '';
                      }
                      ?>
                    </td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>;background-color:<?= $wp0 ?>;color:<?= $fp0 ?>">
                      <?php
                      if ($row['kurang']  == 0) {
                        echo '';
                      } else {
                        echo number_format($row['kurang'], 0);
                      }
                      ?>
                    </td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                      <?= $row['shi'] == 0 ? '' : number_format($row['shi'], 0); ?>
                    </td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                      <?= $row['sbi'] == 0 ? '' : number_format($row['sbi'], 0); ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:
                      <?php echo $bb ?>;color:<?= $row['hi'] - $row['hck'] < 0 ? 'red' : '' ?>">
                      <?php if (($row['hi'] - $row['hck']) == 0) {
                        echo '';
                      } else {
                        echo replace(number_format($row['hi'] - $row['hck'], 0));
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:
                      <?php echo $bb ?>;color:<?= $row['shi'] - $row['hck'] < 0 ? 'red' : '' ?>">
                      <?php if (($row['shi'] - $row['hck']) == 0) {
                        echo '';
                      } else {
                        echo replace(number_format($row['shi'] - $row['hck'], 0));
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;color:<?= $row['sbi'] - $row['hck'] < 0 ? 'red' : '' ?>">
                      <?php if (($row['sbi'] - $row['hck']) == 0) {
                        echo '';
                      } else {
                        echo replace(number_format($row['sbi'] - $row['hck'], 0));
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
        left: 1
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