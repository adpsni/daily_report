<?php
include '../../conn.php';
include '../../fungsi_new.php';
$time_sekarang = time();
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
if (isset($_GET['status']) == '') {
  $status = 'Aktual';
} else {
  $status = $_GET['status'];
}

if (isset($_GET['jenis_kendaraan']) && $_GET['jenis_kendaraan'] === 'ALL') {
  $jenis_kendaraan_condition = "AND b.jenis_kendaraan >''";
} else {
  $jenis_kendaraan = str_replace('_', ' ', $_GET['jenis_kendaraan']);
  $jenis_kendaraan_condition = "AND b.jenis_kendaraan='$jenis_kendaraan'";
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

$bg_bln = get_bg_bln($bln1, 5);
$bg1 = $bg_bln['bg1'] ? $bg_bln['bg1'] : '';
$bg2 = $bg_bln['bg2'] ? $bg_bln['bg2'] : '';
$bg3 = $bg_bln['bg3'] ? $bg_bln['bg3'] : '';
$bg4 = $bg_bln['bg4'] ? $bg_bln['bg4'] : '';
$bg5 = $bg_bln['bg5'] ? $bg_bln['bg5'] : '';

?>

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
            <h4 style="font-weight: bold;text-align:center;">LAPORAN DATA UPLOAD HARIAN</h4>
            <table id="<?php if (isset($_GET['c']) == 1) {
                          echo 'no';
                        } else {
                          echo 'example';
                        } ?>" class="table-hover table-bordered" width="100%">
              <thead class="bg-primary">
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary subject" style="position:sticky;left:0;z-index:0;vertical-align:middle;text-align:center" rowspan="2">TRAKSI</th>
                  <th style="vertical-align:middle;text-align:center" colspan="5">DATA KENDARAAN</th>
                  <th style="vertical-align:middle;text-align:center" colspan="10">HISTORIS PERTANGGAL BULAN INI</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">HI</th>
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">JENIS KENDARAAN</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">KET</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">SATUAN</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">STATUS</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">JENIS AKTIVITAS</th>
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
                </tr>
              </thead>
              <tbody>
                <?php
                $tahun_sekarang = date('Y');
                $data_region = get_traksi($pu, 'All_TRAKSI');
                $rg = $data_region['data_region'];
                $where_traksi = $data_region['where'];

                $field = field('Traksi');
                $field_traksi_harian = $field['traksi_harian'];
                $field_alat_berat = $field['alat_berat'];


                $data_harian = mysqli_query($conn, "SELECT $field_traksi_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_traksi_harian b ON b.traksi = a.nama_unit WHERE a.kelompok='Traksi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' $jenis_kendaraan_condition and b.status ='$status' AND $where_traksi");
                $data = [];
                foreach ($rg as $key => $row) {
                  $region = $row['nama_region'];
                  $data[$key] = ['nama_region' => $region];

                  foreach ($data_harian as $k => $val) {
                    if ($region == $val['traksi']) {
                      $data_kendaraan = [
                        'kendaraan' => $val['jenis_kendaraan'],
                        'ket' => $val['ket'],
                        'satuan' => $val['satuan'],
                        'status' => $val['status'],
                        'jenis_aktivitas' => $val['jenis_aktivitas'],
                        'hi' => $val[$ptg1],
                      ];

                      if ($w0 <= 10) {
                        $wa = 1;
                        $wb = 10;
                      } else {
                        $wa = $w0 - 9;
                        $wb = $w0;
                      }
                      for ($ms = $wa; $ms <= $wb; $ms++) {
                        $tgl = 'tgl' . $ms;
                        if (isset($val[$tgl])) {
                          $hi = (int)$val[$tgl];
                          $data_kendaraan['data_tanggal'][] = ['tgl' => $hi];
                        }
                      }


                      $allZero = true;
                      foreach ($data_kendaraan['data_tanggal'] as $date) {
                        if ($date['tgl'] != 0) {
                          $allZero = false;
                          break;
                        }
                      }
                      if (!$allZero) {
                        $data[$key]['data_kendaraan'][$k] = $data_kendaraan;
                      }
                    }
                  }
                }
                foreach ($data as $row) {
                  if (!empty($row['data_kendaraan'])) {
                    $td1 = 'td1';
                    $rowspan = count($row['data_kendaraan']) + 1;
                    $bg_color = '';
                    $text_color = '';
                  } else {
                    $td1 = '';
                    $rowspan = 1;
                    $bg_color = '#f54248';
                    $text_color = '#ffffff';
                  }

                ?>
                  <tr style="border: 1px solid black;background-color:<?= $bg_color ?>;color:<?= $text_color ?>">
                    <td class="text-center <?= $rowspan > 6 ? 'text1' : ''; ?> <?= $td1 ?>" nowrap style="position:sticky; left: 0; z-index: 0; vertical-align:middle;text-align:left;font-weight:bold" rowspan="<?= $rowspan ?>"><?= uk($row['nama_region']); ?></td>

                    <?php
                    if (empty($row['data_kendaraan'])) {
                      echo '<td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>';
                    } else {


                      foreach ($row['data_kendaraan'] as $val) { ?>
                  <tr>
                    <td style="z-index: 0;vertical-align:middle;text-align:left;"><?= $val['kendaraan'] ?></td>
                    <td style="vertical-align:middle;text-align:center;"><?= $val['ket'] ?></td>
                    <td style="vertical-align:middle;text-align:center;"><?= $val['satuan'] ?></td>
                    <td style="vertical-align:middle;text-align:left;"><?= $val['status'] ?></td>
                    <td style="vertical-align:middle;text-align:left;"><?= $val['jenis_aktivitas'] ?></td>
                    <?php
                        foreach ($val['data_tanggal'] as $val2) { ?>
                      <td style="vertical-align:middle;text-align:right;"><?= $val2['tgl'] == 0 ? '' : $val2['tgl'] ?></td>
                    <?php
                        } ?>
                    <td style="vertical-align:middle;text-align:right;font-weight:bold;background-color:#FFC"><?= $val['hi'] == 0 ? '' : number_format($val['hi']) ?></td>
                  </tr>
              <?php  }
                    } ?>


              </tr>
            <?php

                }
            ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<script>
  // Fungsi yang akan dijalankan saat ukuran layar berubah
  function handleResize() {
    const col1Width = document.querySelector('.subject').offsetWidth;
    // const col2Width = document.querySelector('.sat').offsetWidth;
    // const td1Width = document.querySelector('.td1').offsetWidth;
    // const td2Width = document.querySelector('.td2').offsetWidth;
    // const td3Width = document.querySelector('.td3').offsetWidth;
    document.documentElement.style.setProperty('--col1-width', `${col1Width}px`);
    // document.documentElement.style.setProperty('--col2-width', `${col2Width}px`);
    // document.documentElement.style.setProperty('--td1-width', `${td1Width}px`);
    // document.documentElement.style.setProperty('--td2-width', `${td2Width}px`);
    // document.documentElement.style.setProperty('--td3-width', `${td3Width}px`);
    // }
  }

  $(document).ready(handleResize);
  $(window).resize(handleResize);
</script>