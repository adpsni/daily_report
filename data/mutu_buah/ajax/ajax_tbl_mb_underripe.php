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
  $bg1 = 'b1';
  $bg2 = 'b2';
  $bg3 = 'b3';
  $bg4 = 'b4';
  $bg5 = 'b5';
} elseif ($bln1 == '7') {
  $bg1 = 'b2';
  $bg2 = 'b3';
  $bg3 = 'b4';
  $bg4 = 'b5';
  $bg5 = 'b6';
} elseif ($bln1 == '8') {
  $bg1 = 'b3';
  $bg2 = 'b4';
  $bg3 = 'b5';
  $bg4 = 'b6';
  $bg5 = 'b7';
} elseif ($bln1 == '9') {
  $bg1 = 'b4';
  $bg2 = 'b5';
  $bg3 = 'b6';
  $bg4 = 'b7';
  $bg5 = 'b8';
} elseif ($bln1 == '10') {
  $bg1 = 'b5';
  $bg2 = 'b6';
  $bg3 = 'b7';
  $bg4 = 'b8';
  $bg5 = 'b9';
} elseif ($bln1 == '11') {
  $bg1 = 'b6';
  $bg2 = 'b7';
  $bg3 = 'b8';
  $bg4 = 'b9';
  $bg5 = 'b10';
} elseif ($bln1 == '12') {
  $bg1 = 'b7';
  $bg2 = 'b8';
  $bg3 = 'b9';
  $bg4 = 'b10';
  $bg5 = 'b11';
}
$item = 'UNDR'; //Underripe
$std = mysqli_query($conn, "SELECT 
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
while ($std2 = mysqli_fetch_array($std)) {
  $exce1 = $std2['exce1'];
  $exce2 = $std2['exce2'];
  $good1 = $std2['good1'];
  $good2 = $std2['good2'];
  $sati1 = $std2['sati1'];
  $sati2 = $std2['sati2'];
  $fair1 = $std2['fair1'];
  $fair2 = $std2['fair2'];
  $poor1 = $std2['poor1'];
  $poor2 = $std2['poor2'];
} ?>

<style>
  .table-responsive>.fixed-column {
    position: absolute;
    display: inline-block;
    width: auto;
    border-right: 1px solid #ddd;
    background: #FFF;
  }

  @media(min-width:768px) {
    .table-responsive>.fixed-column {
      display: none;
    }
  }
</style>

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
                <?php if ($w0 <= 10) {
                  $col = $w0 + 2;
                } else {
                  $col = 12;
                }
                ?>
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">RUT</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Luas<br>TSM</th>
                  <th style="vertical-align:middle;text-align:center" colspan="5">HISTORIS BULANAN</th>
                  <th style="vertical-align:middle;text-align:center" colspan="<?= $col ?>">Historis Per Tanggal Bulan ini</th>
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
                    $wb = $w0;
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
                $data_rut = sph_rut_oss($thn1, 'RUT');

                $tbl_hke = mysqli_query($conn, "SELECT count(tgl) as hke FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and ket ='' and tgl<=$w0");
                $hke = mysqli_fetch_assoc($tbl_hke);
                $tbl_mtb = mysqli_query($conn, "SELECT * FROM db_mutubuah WHERE tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='UNDR'");

                // $tabel_produksi_harian = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

                // $tbl_rut = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='RUTT' AND $where");

                // $tbl_ltsm = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='LSTM' AND $where");

                // $t1 = mysqli_query($conn, "S.ELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='UNDR' AND $where");

                $Fatil = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='UNDR' AND $where");

                $data = [];
                // NAMA UNIT
                foreach ($rg as $key => $val) {
                  // var_dump($val);
                  $data[$key] = $val;
                  $region = $val['nama_region'];
                  $no++;
                  $rut = get_sum_bi_avarage('rut_tsm', $data_rut, $region);
                  $luas_tsm = get_sum_bi2('actual', $tbl_est_ha_tsm_thi, $region);
                  // $rut = get_sum_bi_avarage('b1', $tbl_rut, $region);
                  // $luas_tsm = get_sum_bl($bi, $tbl_ltsm, $region);
                  $data[$key] += ['rut' => $rut, 'luas_tsm' => $luas_tsm];

                  //-----------------------------------------------------------------
                  $sbl = get_mbsum_sbi_avg($bln1, $Fatil, $region);
                  $data_bulan = get_sum_bi_estate_b5_avg($bg1, $bg2, $bg3, $bg4, $bg5, $Fatil, $region);
                  $bgg1 = $data_bulan[0];
                  $bgg2 = $data_bulan[1];
                  $bgg3 = $data_bulan[2];
                  $bgg4 = $data_bulan[3];
                  $bgg5 = $data_bulan[4];
                  $data[$key] += ['avn1' => $bgg1, 'avn2' => $bgg2, 'avn3' => $bgg3, 'avn4' => $bgg4, 'avn5' => $bgg5];

                  if ($sbl == 0) {
                    $sbll = 0;
                  } else {
                    $sbll = $sbl;
                  }

                  $nshi = get_sum_tsdhi_est($w0, $tbl_mtb, $region);
                  $sdhi = pembagian($nshi, $hke['hke']);
                  $hi = get_sum_hi_estate($ptg1, $tbl_mtb, $region);
                  $hl = get_sum_hi_estate($ptg2, $tbl_mtb, $region);
                  // $hi = get_esum_hi_avg_mutubuah($ptg1, $t1,  $tabel_produksi_harian, $region);
                  // $hl = get_esum_hi_avg_mutubuah($ptg2, $t1,  $tabel_produksi_harian, $region);

                  if ($hi == 0 or $hl == 0) {
                    $kurang = 0;
                    $data[$key] += ['kurang' => $kurang];
                  } else {
                    $kurang = ($hi - $hl);
                    $data[$key] += ['kurang' => $kurang];
                  }
                  // // //==========================================
                  // SBI
                  // $sdhi_sdbi = get_esum_sdhi_sdbi_avg_mutubuah($w0, $t1, $tabel_produksi_harian, $region, $bln1, $Fatil);
                  // $sdhi = get_esum_sdhi_avg_mutubuah($w0, $t1, $tabel_produksi_harian, $region);
                  // $rata1 = get_esum_tsdhi_sbi_avg($region, $w0, $t1, $bln1, $Fatil);
                  // $data[$key] += ['shi' => $rata1['shi'], 'sbi' => $rata1['sbi']];
                  $arr_sbi = array();
                  for ($b = 1; $b < $bln1; $b++) {
                      $loopB = 'b' . $b;
                      $sum_bulan = get_sum_bi_avarage($loopB, $Fatil, $region);
                      $arr_sbi[] = $sum_bulan;
                  }
                  $arr_sbi[] = $sdhi;
                  $sum_sbi = 0;
                  $cnt_sbi = 0;
                  foreach ($arr_sbi as $val) {
                    if ($val > 0) {
                      $sum_sbi += $val;
                      $cnt_sbi++;
                    }
                  }
                  $avg_sbi = $cnt_sbi > 0 ? $sum_sbi / $cnt_sbi : 0;
                  $data[$key] += ['shi' => $sdhi, 'sbi' => $avg_sbi];

                  if ($w0 <= 10) {
                    $wa = 1;
                    $wb = $w0;
                  } else {
                    $wa = $w0 - 9;
                    $wb = $w0;
                  }
                  for ($ms = $wa; $ms <= $wb; $ms++) {
                    $ripe = 'tgl' . $ms;
                    // $ripeness = get_esum_hi_avg_mutubuah($ripe, $t1,  $tabel_produksi_harian, $region);
                   $ripeness = get_sum_hi_estate($ripe, $tbl_mtb, $region);
                    $data[$key]['data_ripe'][] = ['ripeness' => $ripeness];
                  }
                }

                foreach ($data as $key => $row) {
                  $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];

                  if ($row['kurang'] > 0) {
                    $fp0 = '#FFF';
                    $wp0 = '#F00';
                  } //merah
                  elseif ($row['kurang']  < 0) {
                    $fp0 = '#000';
                    $wp0 = '#0F0';
                  } //biru
                  else {
                    $fp0 = '#FFF';
                    $wp0 = '';
                  }

                  if ($row['shi'] > $poor1 and $row['shi'] <= $poor2) {
                    $fp2 = '#FFF';
                    $wp2 = $merah;
                  } elseif ($row['shi'] > $sati1 and $row['shi'] <= $sati2) {
                    $fp2 = '#000';
                    $wp2 = $lime;
                  } elseif ($row['shi'] > $fair1 and $row['shi'] <= $fair2) {
                    $fp2 = '#000';
                    $wp2 = $kuning;
                  } elseif ($row['shi'] > $good1 and $row['shi'] <= $good2) {
                    $fp2 = '#000';
                    $wp2 = $hijau;
                  } else {
                    $fp2 = '#FFF';
                    $wp2 = '';
                  }

                  if ($row['sbi'] > $poor1 and $row['sbi'] <= $poor2) {
                    $fp3 = '#FFF';
                    $wp3 = $merah;
                  } elseif ($row['sbi'] > $sati1 and $row['sbi'] <= $sati2) {
                    $fp3 = '#000';
                    $wp3 = $lime;
                  } elseif ($row['sbi'] > $fair1 and $row['sbi'] <= $fair2) {
                    $fp3 = '#000';
                    $wp3 = $kuning;
                  } elseif ($row['sbi'] > $good1 and $row['sbi'] <= $good2) {
                    $fp3 = '#000';
                    $wp3 = $hijau;
                  } else {
                    $fp3 = '#FFF';
                    $wp3 = '';
                  }

                  if ($row['avn1'] > $poor1 and $row['avn1'] <= $poor2) {
                    $fs1 = '#FFF';
                    $ws1 = $merah;
                  } elseif ($row['avn1'] > $sati1 and $row['avn1'] <= $sati2) {
                    $fs1 = '#000';
                    $ws1 = $lime;
                  } elseif ($row['avn1'] > $fair1 and $row['avn1'] <= $fair2) {
                    $fs1 = '#000';
                    $ws1 = $kuning;
                  } elseif ($row['avn1'] > $good1 and $row['avn1'] <= $good2) {
                    $fs1 = '#000';
                    $ws1 = $hijau;
                  } else {
                    $fs1 = '#FFF';
                    $ws1 = '';
                  }

                  if ($row['avn2'] > $poor1 and $row['avn2'] <= $poor2) {
                    $fs2 = '#FFF';
                    $ws2 = $merah;
                  } elseif ($row['avn2'] > $sati1 and $row['avn2'] <= $sati2) {
                    $fs2 = '#000';
                    $ws2 = $lime;
                  } elseif ($row['avn2'] > $fair1 and $row['avn2'] <= $fair2) {
                    $fs2 = '#000';
                    $ws2 = $kuning;
                  } elseif ($row['avn2'] > $good1 and $row['avn2'] <= $good2) {
                    $fs2 = '#000';
                    $ws2 = $hijau;
                  } else {
                    $fs2 = '#FFF';
                    $ws2 = '';
                  }

                  if ($row['avn3'] > $poor1 and $row['avn3'] <= $poor2) {
                    $fs3 = '#FFF';
                    $ws3 = $merah;
                  } elseif ($row['avn3'] > $sati1 and $row['avn3'] <= $sati2) {
                    $fs3 = '#000';
                    $ws3 = $lime;
                  } elseif ($row['avn3'] > $fair1 and $row['avn3'] <= $fair2) {
                    $fs3 = '#000';
                    $ws3 = $kuning;
                  } elseif ($row['avn3'] > $good1 and $row['avn3'] <= $good2) {
                    $fs3 = '#000';
                    $ws3 = $hijau;
                  } else {
                    $fs3 = '#FFF';
                    $ws3 = '';
                  }

                  if ($row['avn4'] > $poor1 and $row['avn4'] <= $poor2) {
                    $fs4 = '#FFF';
                    $ws4 = $merah;
                  } elseif ($row['avn4'] > $sati1 and $row['avn4'] <= $sati2) {
                    $fs4 = '#000';
                    $ws4 = $lime;
                  } elseif ($row['avn4'] > $fair1 and $row['avn4'] <= $fair2) {
                    $fs4 = '#000';
                    $ws4 = $kuning;
                  } elseif ($row['avn4'] > $good1 and $row['avn4'] <= $good2) {
                    $fs4 = '#000';
                    $ws4 = $hijau;
                  } else {
                    $fs4 = '#FFF';
                    $ws4 = '';
                  }

                  if ($row['avn5'] > $poor1 and $row['avn5'] <= $poor2) {
                    $fs5 = '#FFF';
                    $ws5 = $merah;
                  } elseif ($row['avn5'] > $sati1 and $row['avn5'] <= $sati2) {
                    $fs5 = '#000';
                    $ws5 = $lime;
                  } elseif ($row['avn5'] > $fair1 and $row['avn5'] <= $fair2) {
                    $fs5 = '#000';
                    $ws5 = $kuning;
                  } elseif ($row['avn5'] > $good1 and $row['avn5'] <= $good2) {
                    $fs5 = '#000';
                    $ws5 = $hijau;
                  } else {
                    $fs5 = '#FFF';
                    $ws5 = '';
                  }
                ?>
                  <tr class="<?php echo $tebal ?>" style="border: 1px solid black">
                    <td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">
                      <span ondblclick="window.location='tbl_mb_ripeness?pu=<?php echo $row['nama_region'] ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>'" style="color:blue;cursor:pointer" title="Double Click"><?php echo uk($row['nama_region']); ?></span>
                    </td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?= $row['rut'] == 0 ? '' : number_format($row['rut'], 2); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?= $row['luas_tsm'] == 0 ? '' : number_format($row['luas_tsm'], 0); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $ws1 ?>;color:<?php echo $fs1 ?>">
                      <?php if ($row['avn1'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['avn1'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $ws2 ?>;color:<?php echo $fs2 ?>">
                      <?php if ($row['avn2'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['avn2'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $ws3 ?>;color:<?php echo $fs3 ?>">
                      <?php if ($row['avn3']  == 0) {
                        echo '';
                      } else {
                        echo number_format($row['avn3'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $ws4 ?>;color:<?php echo $fs4 ?>">
                      <?php if ($row['avn4']  == 0) {
                        echo '';
                      } else {
                        echo number_format($row['avn4'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $ws5 ?>;color:<?php echo $fs5 ?>">
                      <?php if ($row['avn5']  == 0) {
                        echo '';
                      } else {
                        echo number_format($row['avn5'], 2);
                      } ?></td>
                    <?php
                    foreach ($row['data_ripe'] as $r) {
                      if ($r['ripeness'] > $poor1 and $r['ripeness'] <= $poor2) {
                        $fp1 = '#FFF';
                        $wp1 = $merah;
                      } elseif ($r['ripeness'] > $sati1 and $r['ripeness'] <= $sati2) {
                        $fp1 = '#000';
                        $wp1 = $lime;
                      } elseif ($r['ripeness'] > $fair1 and $r['ripeness'] <= $fair2) {
                        $fp1 = '#000';
                        $wp1 = $kuning;
                      } elseif ($r['ripeness'] > $good1 and $r['ripeness'] <= $good2) {
                        $fp1 = '#000';
                        $wp1 = $hijau;
                      } else {
                        $fp1 = '#FFF';
                        $wp1 = '';
                      }

                    ?>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp1 ?>;color:<?php echo $fp1 ?>">
                        <?php if ($r['ripeness'] == 0) {
                          echo '';
                        } else {
                          echo number_format($r['ripeness'], 2);
                        } ?></td>
                    <?php } ?>
                    <td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>;color:
                      <?php if ($row['kurang'] < 0) {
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
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp0 ?>;color:<?php echo $fp0 ?>">
                      <?php if ($row['kurang'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['kurang'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp2 ?>;color:<?php echo $fp2 ?>">
                      <?php if ($row['shi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['shi'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wp3 ?>;color:<?php echo $fp3 ?>">
                      <?php if ($row['sbi'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['sbi'], 2);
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

<!-- MODAL -->
<div class="modal fade" id="standar" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Standar Underripe</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
          <table class="table table-bordered">
            <thead>
              <tr bgcolor="#CCCCCC">
                <th style="text-align:center">No</th>
                <th style="text-align:center">Uraian</th>
                <th style="text-align:center">Standar</th>
              </tr>
            </thead>
            <?php $i = 1;
            $result = mysqli_query($conn, "SELECT * FROM db_mutubuah_std where tahun='$thn1' and id='$item'");
            while ($row = mysqli_fetch_array($result)) {
              $wn = $row["detail"];
              if ($wn == 'Standar') {
                $fn = '#000';
                $wb = '';
                $std_show = $row["sub1"] . ' ' . $row["sub2"] . '%';
              } elseif ($wn == 'Poor') {
                $fn = '#FFF';
                $wb = '#F00';
                if ($row['sub1'] == '>' or $row['sub1'] == '<' or $row['sub1'] == '=') {
                  $psh = ' ';
                } else {
                  $psh = ' sd ';
                }
                $std_show = $row["sub1"] . $psh . $row["sub2"];
              } //merah
              elseif ($wn == 'Satisfactory') {
                $fn = '#000';
                $wb = '#FC0';
                if ($row['sub1'] == '>' or $row['sub1'] == '<' or $row['sub1'] == '=') {
                  $psh = ' ';
                } else {
                  $psh = ' sd ';
                }
                $std_show = $row["sub1"] . $psh . $row["sub2"];
              } //kuning
              elseif ($wn == 'Fair') {
                $fn = '#000';
                $wb = '#FF0';
                if ($row['sub1'] == '>' or $row['sub1'] == '<' or $row['sub1'] == '=') {
                  $psh = ' ';
                } else {
                  $psh = ' sd ';
                }
                $std_show = $row["sub1"] . $psh . $row["sub2"];
              } //kuning tua
              elseif ($wn == 'Good') {
                $fn = '#000';
                $wb = '#0F0';
                if ($row['sub1'] == '>' or $row['sub1'] == '<' or $row['sub1'] == '=') {
                  $psh = ' ';
                } else {
                  $psh = ' sd ';
                }
                $std_show = $row["sub1"] . $psh . $row["sub2"];
              } //biru
              elseif ($wn == 'Excellent') {
                $fn = '#FFF';
                $wb = '#00F';
                if ($row['sub1'] == '>' or $row['sub1'] == '<' or $row['sub1'] == '=') {
                  $psh = ' ';
                } else {
                  $psh = ' sd ';
                }
                $std_show = $row["sub1"] . $psh . $row["sub2"];
              } //Hijau
              else {
                $fn = '#000';
                $wb = '';
                $std_show = '';
              }
            ?>
              <tr>
                <td align="center" style="background:<?php echo $wb ?>;color:<?php echo $fn ?>"><?php echo $i; ?></td>
                <td align="left" style="background:<?php echo $wb ?>;color:<?php echo $fn ?>"><?php echo $row["detail"] ?></td>
                <td align="center" style="background:<?php echo $wb ?>;color:<?php echo $fn ?>"><?php echo $std_show ?></td>
              </tr>
            <?php
              $i++;
            }
            ?>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div><!-- End Disabled Backdrop Modal-->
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