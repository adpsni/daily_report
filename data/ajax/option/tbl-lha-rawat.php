<?php
// include '../../fungsi.php';
include '../../fungsi_new.php';
include '../../conn.php';
$conn_oss = mysqli_connect('localhost', 'root', '', 'oss');
$sat = $_GET['sat'];
$detail = $_GET['detail_activity'];
if ($detail == 'Slashing_Nephrolepis') {
  $select_detail = "'134', '133', '249', '250'";
} else if ($detail == 'Aplikasi_Jangkos') {
  $select_detail = "'211', '225', '213', '330', '332'";
} else if ($detail == 'Aplikasi_Kompos') {
  $select_detail = "'212', '331', '214'";
} else if ($detail == 'Focal_Feeder') {
  $select_detail = "'183'";
} else if ($detail == 'Penyisipan_Pokok') {
  $select_detail = "'146', '260'";
} else if ($detail == 'Piringan_Chemist') {
  $select_detail = "'131', '247'";
} else if ($detail == 'Gawangan_Chemist') {
  $select_detail = "'138', '136', '252', '249'";
}
$pu = $_GET['pu'];
$pi = date("Y-m-d", strtotime($_GET['pi']));
$w0 = (int)date('d', strtotime($_GET['pi']));
$bln = (int)date('m', strtotime($_GET['pi']));
$thn = (int)date('Y', strtotime($_GET['pi']));
$bp = 'b' . $bln;
$awal_bulan = date('Y-m-d', strtotime($thn . '-' . sprintf("%02d", $bln) . '-01'));
$awal_tahun = date('Y-m-d', strtotime($thn . '-01-01'));
if ($w0 <= 10) {
  $wa = 1;
  $wb = 10;
} else {
  $wa = $w0 - 9;
  $wb = $w0;
}

if ($bln == 1 || $bln == 2 || $bln == 3) {
  $bg1 = 1;
  $bg2 = 2;
  $bg3 = 3;
} else {
  $bg1 = $bln - 2;
  $bg2 = $bln - 1;
  $bg3 = $bln;
}

$bl = array('JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGT', 'SEP', 'OKT', 'NOV', 'DES');
$daylist = array('Sun' => 'Mgu', 'Mon' => 'Sen', 'Tue' => 'Sel', 'Wed' => 'Rab', 'Thu' => 'Kam', 'Fri' => 'Jum', 'Sat' => 'Sab');
?>
<section>
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div id="view"></div>
          <div class="table-responsive">
            <a href="https://dashboard.bumitama.co.id/oss/dashboard/report_lha_perawatan" target="_blank"><span><u>Link Detail Pekerjaan</u></span></a>
            <table id="example" class="table-hover table-bordered" width="100%">
              <thead class="text-uppercase">
                <tr class="text-white bg-primary">
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">RUT<br>(Th)</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">LUAS<br>TSM<br>(Ha)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">PROGRAM <?= $sat ?></th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">HISTORIS AKTUAL BULANAN <?= $sat ?></th>
                  <th style="vertical-align:middle;text-align:center" colspan="10">AKTUAL BULAN INI PERTANGGAL <?= $sat ?></th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">REKAP AKTUAL <?= $sat ?></th>
                  <th style="vertical-align:middle;text-align:center" colspan="2">PERFORMANCE (%)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="3">OUTPUT <?= $sat ?> /HK</th>

                <tr class="text-white bg-primary">
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Setahun</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">BI</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">sdBI</th>
                  <th style="vertical-align:middle;text-align:center"><?= $bl[$bg1 - 1] ?></th>
                  <th style="vertical-align:middle;text-align:center"><?= $bl[$bg2 - 1] ?></th>
                  <th style="vertical-align:middle;text-align:center"><?= $bl[$bg3 - 1] ?></th>
                  <?php
                  for ($ms = $wa; $ms <= $wb; $ms++) {
                    $hari = date('D', strtotime($thn . '-' . $bln . '-' . $ms));
                    $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn' and periode='$bln' and tgl='$ms' ");
                    while ($fr = mysqli_fetch_array($fr0)) {
                      $ml = $fr['ket'];
                    }
                    if ($ml == 'M' or $ml == 'L') {
                      $tm = '#F00';
                      $tm2 = '#FFF';
                    } else {
                      $tm = '#FFF';
                      $tm2 = '#FFF';
                    } ?>
                    <th class="bg-primary" style="vertical-align:middle;color:<?= $tm ?>;background:<?= $tm2 ?>;text-align:center"><?= $daylist[$hari] ?><br><strong><?= $ms ?></strong></th>
                  <?php  } ?>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">Bi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <th style="vertical-align:middle;text-align:center">Hi</th>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>

                </tr>
              </thead>
              <tbody>
                <?php

                $tahun_sekarang = date('Y');
                $data_reg = get_estate($pu);
                $field = field('Estate');
                $rg = $data_reg['data_region'];
                $where = $data_reg['where'];
                $field_bulanan = $field['bulan'];


                $no = 0;
                $field_perawatan = 'b.tanggal, b.kode_aktivitas, a.nama_provinsi as id_lokasi, a.cluster_region, a.class, a.nama_region as id_region, a.kelompok, a.status as status_region, b.id_detail_pekerjaan,b.estate, concat(b.estate,b.divisi) as divisi, b.satuan1, sum(b.hasil_pekerjaan) as hasil_pekerjaan, sum(b.tenaga_kerja) as tenaga_kerja';

                $field_rkt = 'b.tahun_rkt, a.nama_provinsi as id_lokasi, a.cluster_region, a.class, a.nama_region as id_region, a.kelompok, a.status as status_region, UPPER(b.lokasi), b.region, b.area, b.estate, concat(b.estate,b.divisi) as divisi, b.kode_aktivitas, b.id_detail_pekerjaan, b.satuan,
                sum(b.total_setahun) as setahun, sum(b.januari) as jan, sum(b.februari) as feb, sum(b.maret) as mar, sum(b.april) as apr,
                sum(mei) as mei, sum(juni) as jul, sum(juli) as jul, sum(agustus) as agt, sum(september) as sep,
                sum(b.oktober) as okt, sum(b.november) as nop, sum(b.desember) as dsb';

                $db_transaksi_perawatan = mysqli_query($conn_master, "SELECT $field_perawatan FROM master_data.master_unit_usaha a INNER JOIN oss.db_transaksi_perawatan b ON LEFT(a.nama_unit, 4) = b.estate AND RIGHT(a.nama_unit, 1) = b.divisi WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tanggal between '$awal_tahun' and '$pi'and $where and b.status_input='posted' and b.id_detail_pekerjaan IN ($select_detail) group by b.tanggal,UPPER(b.lokasi),b.region, b.area, b.estate, b.divisi,b.kode_aktivitas, b.id_detail_pekerjaan, b.satuan1");

                $tbl_rut = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn' and b.ket='Aktual' and b.id_detail='RUTT' AND $where");

                $tbl_ltsm = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn' and b.ket='Aktual' and b.id_detail='LSTM' AND $where");


                $db_rkt = mysqli_query($conn_master, "SELECT $field_rkt FROM master_data.master_unit_usaha a INNER JOIN oss.db_rkt b ON LEFT(a.nama_unit, 4) = b.estate AND RIGHT(a.nama_unit, 1) = b.divisi WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun_rkt='$thn' and $where and b.id_detail_pekerjaan IN ($select_detail) group by UPPER(b.lokasi), b.region, b.area, b.estate, b.divisi, b.satuan");

                // $db_transaksi_perawatan=mysqli_query($conn_oss, "SELECT
                // tanggal, UPPER(lokasi), region, area, estate, concat(estate,divisi) as divisi, kode_aktivitas, id_detail_pekerjaan, satuan1,
                // sum(hasil_pekerjaan) as hasil_pekerjaan, sum(tenaga_kerja) as tenaga_kerja
                // FROM db_transaksi_perawatan WHERE tanggal between '$awal_tahun' and '$pi'
                // and $whr_oss and status_input='posted' and id_detail_pekerjaan IN ($select_detail)
                // group by tanggal, UPPER(lokasi), region, area, estate, divisi, kode_aktivitas, id_detail_pekerjaan, satuan1 " );
                // $db_rkt=mysqli_query($conn_oss, "SELECT
                // UPPER(lokasi), region, area, estate, concat(estate,divisi) as divisi, kode_aktivitas, id_detail_pekerjaan, satuan,
                // sum(total_setahun) as setahun, sum(januari) as jan, sum(februari) as feb, sum(maret) as mar, sum(april) as apr,
                // sum(mei) as mei, sum(juni) as jul, sum(juli) as jul, sum(agustus) as agt, sum(september) as sep,
                // sum(oktober) as okt, sum(november) as nop, sum(desember) as dsb
                // FROM db_rkt WHERE tahun_rkt='$thn' and $whr_oss and id_detail_pekerjaan IN ($select_detail)
                // group by UPPER(lokasi), region, area, estate, divisi, satuan " );
                $data = [];
                foreach ($rg as $key => $tp) {
                  $no++;
                  $data[$key] = ['nama_region' => $tp['nama_region']];
                  $region = $tp['nama_region'];

                  $rut = get_sum_bi_avarage($bp, $tbl_rut, $region);
                  $luas_tm = get_sum_bl($bp, $tbl_ltsm, $region);
                  $data[$key] += ['rut' => number_format($rut, 2, ',', '.'), 'luas_tm' => number_format($luas_tm, 0, ',', '.')];

                  $sum_rkt_bi = $sum_rkt_sdbi = $sum_rkt_sthn = 0;
                  foreach ($db_rkt as $k0 => $v) {
                    if ($bln == 1) {
                      $rkt_bi = $v['jan'];
                      $rkt_sdbi = $v['jan'];
                    } elseif ($bln == 2) {
                      $rkt_bi = $v['feb'];
                      $rkt_sdbi = $v['jan'] + $v['feb'];
                    } elseif ($bln == 3) {
                      $rkt_bi = $v['mar'];
                      $rkt_sdbi = $v['jan'] + $v['feb'] + $v['mar'];
                    } elseif ($bln == 4) {
                      $rkt_bi = $v['apr'];
                      $rkt_sdbi = $v['jan'] + $v['feb'] + $v['mar'] + $v['apr'];
                    } elseif ($bln == 5) {
                      $rkt_bi = $v['mei'];
                      $rkt_sdbi = $v['jan'] + $v['feb'] + $v['mar'] + $v['apr'] + $v['mei'];
                    } elseif ($bln == 6) {
                      $rkt_bi = $v['jun'];
                      $rkt_sdbi = $v['jan'] + $v['feb'] + $v['mar'] + $v['apr'] + $v['mei'] + $v['jun'];
                    } elseif ($bln == 7) {
                      $rkt_bi = $v['jul'];
                      $rkt_sdbi = $v['jan'] + $v['feb'] + $v['mar'] + $v['apr'] + $v['mei'] + $v['jun'] + $v['jul'];
                    } elseif ($bln == 8) {
                      $rkt_bi = $v['agt'];
                      $rkt_sdbi = $v['jan'] + $v['feb'] + $v['mar'] + $v['apr'] + $v['mei'] + $v['jun'] + $v['jul'] + $v['agt'];
                    } elseif ($bln == 9) {
                      $rkt_bi = $v['sep'];
                      $rkt_sdbi = $v['jan'] + $v['feb'] + $v['mar'] + $v['apr'] + $v['mei'] + $v['jun'] + $v['jul'] + $v['agt'] + $v['sep'];
                    } elseif ($bln == 10) {
                      $rkt_bi = $v['okt'];
                      $rkt_sdbi = $v['jan'] + $v['feb'] + $v['mar'] + $v['apr'] + $v['mei'] + $v['jun'] + $v['jul'] + $v['agt'] + $v['okt'];
                    } elseif ($bln == 11) {
                      $rkt_bi = $v['nop'];
                      $rkt_sdbi = $v['jan'] + $v['feb'] + $v['mar'] + $v['apr'] + $v['mei'] + $v['jun'] + $v['jul'] + $v['agt'] + $v['okt'] + $v['nop'];
                    } elseif ($bln == 12) {
                      $rkt_bi = $v['dsb'];
                      $rkt_sdbi = $v['jan'] + $v['feb'] + $v['mar'] + $v['apr'] + $v['mei'] + $v['jun'] + $v['jul'] + $v['agt'] + $v['okt'] + $v['nop'] + $v['dsb'];
                    }
                    if ($region == 'BGA' && ($v['id_lokasi'] == 'KALTENG' || $v['id_lokasi'] == 'KALBAR' || $v['id_lokasi'] == 'RIAU')) {
                      $sum_rkt_bi += $rkt_bi;
                      $sum_rkt_sdbi += $rkt_sdbi;
                      $sum_rkt_sthn += $v['setahun'];
                    } elseif ($v['id_lokasi'] == $region) {
                      $sum_rkt_bi += $rkt_bi;
                      $sum_rkt_sdbi += $rkt_sdbi;
                      $sum_rkt_sthn += $v['setahun'];
                    } elseif ($v['class'] == $region) {
                      $sum_rkt_bi += $rkt_bi;
                      $sum_rkt_sdbi += $rkt_sdbi;
                      $sum_rkt_sthn += $v['setahun'];
                    } elseif ($v['id_region'] == $region) {
                      $sum_rkt_bi += $rkt_bi;
                      $sum_rkt_sdbi += $rkt_sdbi;
                      $sum_rkt_sthn += $v['setahun'];
                    } elseif (substr($v['divisi'], 0, 4) == $region) {
                      $sum_rkt_bi += $rkt_bi;
                      $sum_rkt_sdbi += $rkt_sdbi;
                      $sum_rkt_sthn += $v['setahun'];
                    } elseif ($v['divisi'] == $region) {
                      $sum_rkt_bi += $rkt_bi;
                      $sum_rkt_sdbi += $rkt_sdbi;
                      $sum_rkt_sthn += $v['setahun'];
                    }
                  }

                  $sum_bg1 = $sum_bg2 = $sum_bg3 = $ha_hari_ini = $tk_hari_ini = 0;
                  foreach ($db_transaksi_perawatan as $k1 => $a) {
                    if ($region == 'BGA' && ($a['id_lokasi'] == 'KALTENG' || $a['id_lokasi'] == 'KALBAR' || $a['id_lokasi'] == 'RIAU')) {
                      if (date('m', strtotime($a['tanggal'])) == $bg1) {
                        $sum_bg1 += $a['hasil_pekerjaan'];
                      } elseif (date('m', strtotime($a['tanggal'])) == $bg2) {
                        $sum_bg2 += $a['hasil_pekerjaan'];
                      } elseif (date('m', strtotime($a['tanggal'])) == $bg3) {
                        $sum_bg3 += $a['hasil_pekerjaan'];
                      }
                      if (date('Y-m-d', strtotime($a['tanggal'])) == $pi) {
                        $ha_hari_ini += $a['hasil_pekerjaan'];
                        $tk_hari_ini += $a['tenaga_kerja'];
                      }
                    } elseif ($a['id_lokasi'] == $region) {
                      if (date('m', strtotime($a['tanggal'])) == $bg1) {
                        $sum_bg1 += $a['hasil_pekerjaan'];
                      } elseif (date('m', strtotime($a['tanggal'])) == $bg2) {
                        $sum_bg2 += $a['hasil_pekerjaan'];
                      } elseif (date('m', strtotime($a['tanggal'])) == $bg3) {
                        $sum_bg3 += $a['hasil_pekerjaan'];
                      }
                      if (date('Y-m-d', strtotime($a['tanggal'])) == $pi) {
                        $ha_hari_ini += $a['hasil_pekerjaan'];
                        $tk_hari_ini += $a['tenaga_kerja'];
                      }
                    } elseif ($a['class'] == $region) {
                      if (date('m', strtotime($a['tanggal'])) == $bg1) {
                        $sum_bg1 += $a['hasil_pekerjaan'];
                      } elseif (date('m', strtotime($a['tanggal'])) == $bg2) {
                        $sum_bg2 += $a['hasil_pekerjaan'];
                      } elseif (date('m', strtotime($a['tanggal'])) == $bg3) {
                        $sum_bg3 += $a['hasil_pekerjaan'];
                      }
                      if (date('Y-m-d', strtotime($a['tanggal'])) == $pi) {
                        $ha_hari_ini += $a['hasil_pekerjaan'];
                        $tk_hari_ini += $a['tenaga_kerja'];
                      }
                    } elseif ($a['id_region'] == $region) {
                      if (date('m', strtotime($a['tanggal'])) == $bg1) {
                        $sum_bg1 += $a['hasil_pekerjaan'];
                      } elseif (date('m', strtotime($a['tanggal'])) == $bg2) {
                        $sum_bg2 += $a['hasil_pekerjaan'];
                      } elseif (date('m', strtotime($a['tanggal'])) == $bg3) {
                        $sum_bg3 += $a['hasil_pekerjaan'];
                      }
                      if (date('Y-m-d', strtotime($a['tanggal'])) == $pi) {
                        $ha_hari_ini += $a['hasil_pekerjaan'];
                        $tk_hari_ini += $a['tenaga_kerja'];
                      }
                    } elseif (substr($a['divisi'], 0, 4) == $region) {
                      if (date('m', strtotime($a['tanggal'])) == $bg1) {
                        $sum_bg1 += $a['hasil_pekerjaan'];
                      } elseif (date('m', strtotime($a['tanggal'])) == $bg2) {
                        $sum_bg2 += $a['hasil_pekerjaan'];
                      } elseif (date('m', strtotime($a['tanggal'])) == $bg3) {
                        $sum_bg3 += $a['hasil_pekerjaan'];
                      }
                      if (date('Y-m-d', strtotime($a['tanggal'])) == $pi) {
                        $ha_hari_ini += $a['hasil_pekerjaan'];
                        $tk_hari_ini += $a['tenaga_kerja'];
                      }
                    } elseif ($a['divisi'] == $region) {
                      if (date('m', strtotime($a['tanggal'])) == $bg1) {
                        $sum_bg1 += $a['hasil_pekerjaan'];
                      } elseif (date('m', strtotime($a['tanggal'])) == $bg2) {
                        $sum_bg2 += $a['hasil_pekerjaan'];
                      } elseif (date('m', strtotime($a['tanggal'])) == $bg3) {
                        $sum_bg3 += $a['hasil_pekerjaan'];
                      }
                      if (date('Y-m-d', strtotime($a['tanggal'])) == $pi) {
                        $ha_hari_ini += $a['hasil_pekerjaan'];
                        $tk_hari_ini += $a['tenaga_kerja'];
                      }
                    }
                  }

                  $sum_ha_sdhi = $sum_ha_sdbi = 0;
                  $sum_tk_sdhi = $sum_tk_sdbi = 0;
                  foreach ($db_transaksi_perawatan as $k2 => $b) {
                    if ($region == 'BGA' && ($b['id_lokasi'] == 'KALTENG' || $b['id_lokasi'] == 'KALBAR' || $b['id_lokasi'] == 'RIAU')) {
                      if (date('Y-m-d', strtotime($b['tanggal'])) >= $awal_bulan && date('Y-m-d', strtotime($b['tanggal'])) <= $pi) {
                        $sum_ha_sdhi += $b['hasil_pekerjaan'];
                        $sum_tk_sdhi += $b['tenaga_kerja'];
                      }
                      if (date('Y-m-d', strtotime($b['tanggal'])) >= $awal_tahun && date('Y-m-d', strtotime($b['tanggal'])) <= $pi) {
                        $sum_ha_sdbi += $b['hasil_pekerjaan'];
                        $sum_tk_sdbi += $b['tenaga_kerja'];
                      }
                    } elseif ($b['id_lokasi'] == $region) {
                      if (date('Y-m-d', strtotime($b['tanggal'])) >= $awal_bulan && date('Y-m-d', strtotime($b['tanggal'])) <= $pi) {
                        $sum_ha_sdhi += $b['hasil_pekerjaan'];
                        $sum_tk_sdhi += $b['tenaga_kerja'];
                      }
                      if (date('Y-m-d', strtotime($b['tanggal'])) >= $awal_tahun && date('Y-m-d', strtotime($b['tanggal'])) <= $pi) {
                        $sum_ha_sdbi += $b['hasil_pekerjaan'];
                        $sum_tk_sdbi += $b['tenaga_kerja'];
                      }
                    } elseif ($b['class'] == $region) {
                      if (date('Y-m-d', strtotime($b['tanggal'])) >= $awal_bulan && date('Y-m-d', strtotime($b['tanggal'])) <= $pi) {
                        $sum_ha_sdhi += $b['hasil_pekerjaan'];
                        $sum_tk_sdhi += $b['tenaga_kerja'];
                      }
                      if (date('Y-m-d', strtotime($b['tanggal'])) >= $awal_tahun && date('Y-m-d', strtotime($b['tanggal'])) <= $pi) {
                        $sum_ha_sdbi += $b['hasil_pekerjaan'];
                        $sum_tk_sdbi += $b['tenaga_kerja'];
                      }
                    } elseif ($b['id_region'] == $region) {
                      if (date('Y-m-d', strtotime($b['tanggal'])) >= $awal_bulan && date('Y-m-d', strtotime($b['tanggal'])) <= $pi) {
                        $sum_ha_sdhi += $b['hasil_pekerjaan'];
                        $sum_tk_sdhi += $b['tenaga_kerja'];
                      }
                      if (date('Y-m-d', strtotime($b['tanggal'])) >= $awal_tahun && date('Y-m-d', strtotime($b['tanggal'])) <= $pi) {
                        $sum_ha_sdbi += $b['hasil_pekerjaan'];
                        $sum_tk_sdbi += $b['tenaga_kerja'];
                      }
                    } elseif (substr($b['divisi'], 0, 4) == $region) {
                      if (date('Y-m-d', strtotime($b['tanggal'])) >= $awal_bulan && date('Y-m-d', strtotime($b['tanggal'])) <= $pi) {
                        $sum_ha_sdhi += $b['hasil_pekerjaan'];
                        $sum_tk_sdhi += $b['tenaga_kerja'];
                      }
                      if (date('Y-m-d', strtotime($b['tanggal'])) >= $awal_tahun && date('Y-m-d', strtotime($b['tanggal'])) <= $pi) {
                        $sum_ha_sdbi += $b['hasil_pekerjaan'];
                        $sum_tk_sdbi += $b['tenaga_kerja'];
                      }
                    } elseif ($b['divisi'] == $region) {
                      if (date('Y-m-d', strtotime($b['tanggal'])) >= $awal_bulan && date('Y-m-d', strtotime($b['tanggal'])) <= $pi) {
                        $sum_ha_sdhi += $b['hasil_pekerjaan'];
                        $sum_tk_sdhi += $b['tenaga_kerja'];
                      }
                      if (date('Y-m-d', strtotime($b['tanggal'])) >= $awal_tahun && date('Y-m-d', strtotime($b['tanggal'])) <= $pi) {
                        $sum_ha_sdbi += $b['hasil_pekerjaan'];
                        $sum_tk_sdbi += $b['tenaga_kerja'];
                      }
                    }
                  }
                  for ($ms = $wa; $ms <= $wb; $ms++) {
                    $dt = date('Y-m-d', strtotime($thn . '-' . $bln . '-' . $ms));
                    $perhari = 0;
                    foreach ($db_transaksi_perawatan as $k3 => $c) {
                      if ($region == 'BGA' && ($c['id_lokasi'] == 'KALTENG' || $c['id_lokasi'] == 'KALBAR' || $c['id_lokasi'] == 'RIAU')) {
                        if (date('Y-m-d', strtotime($c['tanggal'])) == $dt) {
                          $perhari += $c['hasil_pekerjaan'];
                        }
                      } elseif ($c['id_lokasi'] == $region) {
                        if (date('Y-m-d', strtotime($c['tanggal'])) == $dt) {
                          $perhari += $c['hasil_pekerjaan'];
                        }
                      } elseif ($c['class'] == $region) {
                        if (date('Y-m-d', strtotime($c['tanggal'])) == $dt) {
                          $perhari += $c['hasil_pekerjaan'];
                        }
                      } elseif ($c['id_region'] == $region) {
                        if (date('Y-m-d', strtotime($c['tanggal'])) == $dt) {
                          $perhari += $c['hasil_pekerjaan'];
                        }
                      } elseif (substr($c['divisi'], 0, 4) == $region) {
                        if (date('Y-m-d', strtotime($c['tanggal'])) == $dt) {
                          $perhari += $c['hasil_pekerjaan'];
                        }
                      } elseif ($c['divisi'] == $region) {
                        if (date('Y-m-d', strtotime($c['tanggal'])) == $dt) {
                          $perhari += $c['hasil_pekerjaan'];
                        }
                      }
                    }
                    $data[$key]['data_tgl'][] = ['perhari' => number_format($perhari, 0, ',', '.')];
                  }


                  $output_hi = pembagian($ha_hari_ini, $tk_hari_ini);
                  $output_sdhi = pembagian($sum_ha_sdhi, $sum_tk_sdhi);
                  $output_sdbi = pembagian($sum_ha_sdbi, $sum_tk_sdbi);

                  if ($sum_rkt_bi == 0 || $sum_ha_sdhi == 0) {
                    $perf_bi = 0;
                  } else {
                    $perf_bi = ($sum_ha_sdhi / $sum_rkt_bi) * 100;
                  }
                  if ($sum_rkt_sdbi == 0 || $sum_ha_sdbi == 0) {
                    $perf_sdbi = 0;
                  } else {
                    $perf_sdbi = ($sum_ha_sdbi / $sum_rkt_sdbi) * 100;
                  }
                  $data[$key] += [
                    'sum_rkt_sthn' => number_format($sum_rkt_sthn, 0, ',', '.'),
                    'sum_rkt_bi' => number_format($sum_rkt_bi, 0, ',', '.'),
                    'sum_rkt_sdbi' => number_format($sum_rkt_sdbi, 0, ',', '.'),
                    'sum_ha_sdbi' => number_format($sum_ha_sdbi, 0, ',', '.'),
                    'sum_ha_sdhi' => number_format($sum_ha_sdhi, 0, ',', '.'),
                    'sum_bg3' => number_format($sum_bg3, 0, ',', '.'),
                    'sum_bg2' => number_format($sum_bg2, 0, ',', '.'),
                    'sum_bg1' => number_format($sum_bg1, 0, ',', '.'),
                    'perf_bi' => number_format($perf_bi, 0, ',', '.'),
                    'perf_sdbi' => number_format($perf_sdbi, 0, ',', '.'),
                    'output_hi' => number_format($output_hi, 2, ',', '.'),
                    'output_sdhi' => number_format($output_sdhi, 2, ',', '.'),
                    'output_sdbi' => number_format($output_sdbi, 2, ',', '.'),
                  ];
                }
                foreach ($data as $key => $row) {
                  $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];
                ?>
                  <tr class="<?= $tebal ?>" style="border: 1px solid black;cursor:<?= $pointer ?>">
                    <td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?= $bb ?>"><?= str_replace('_', ' ', $row['nama_region']) ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['rut'] == '0,00' ? '' : $row['rut'] ?> </td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['luas_tm'] == 0 ? '' : $row['luas_tm'] ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['sum_rkt_sthn'] == 0 ? '' : $row['sum_rkt_sthn'] ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['sum_rkt_bi'] == 0 ? '' : $row['sum_rkt_bi'] ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['sum_rkt_sdbi'] == 0 ? '' : $row['sum_rkt_sdbi'] ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['sum_bg1'] == 0 ? '' : $row['sum_bg1']  ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['sum_bg2'] == 0 ? '' : $row['sum_bg2'] ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['sum_bg3'] == 0 ? '' : $row['sum_bg3'] ?></td>
                    <?php
                    foreach ($row['data_tgl'] as $val) {
                    ?>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $val['perhari'] == 0 ? '' : $val['perhari'] ?></td>
                    <?php  } ?>

                    <td class="td" style="vertical-align:middle;text-align:right;background:<?= $bb ?>"><?= $row['sum_ha_sdhi'] == 0 ? '' : $row['sum_ha_sdhi'] ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background:<?= $bb ?>"><?= $row['sum_ha_sdbi'] == 0 ? '' : $row['sum_ha_sdbi'] ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;width:20px;background-color:<?= $bb ?>;background:<?= bg_grwn($perf_bi) ?>;color:<?= fn_font($perf_bi) ?>"><?= $row['perf_bi'] == 0 ? '' : $row['perf_bi'] ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;width:20px;background-color:<?= $bb ?>;background:<?= bg_grwn($perf_sdbi) ?>;color:<?= fn_font($perf_sdbi) ?>"><?= $row['perf_sdbi'] == 0 ? '' : $row['perf_sdbi'] ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background:<?= $bb ?>"><?= $row['output_hi'] == '0,00' ? '' : $row['output_hi'] ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background:<?= $bb ?>"><?= $row['output_sdhi'] == '0,00' ? '' : $row['output_sdhi'] ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background:<?= $bb ?>"><?= $row['output_sdbi'] == '0,00' ? '' : $row['output_sdbi'] ?></td>

                  </tr>
                <?php
                } ?>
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
      lengthChange: false,
      searching: false,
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
  });
</script>