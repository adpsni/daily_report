<?php
include '../../conn.php';
include '../../comp_ip.php';
include '../../fungsi_new.php';
$time_sekarang = time();
// if (isset($_GET['ep']) == '') {
//   $ep = '';
// } else {
//   $ep = $_GET['ep'];
// }
// if ($ep == 1) {
//   $tt = '.';
//   $km = ',';
// } elseif ($ep == 2) {
//   $tt = '.';
//   $km = '.';
// }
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
  $jenis_unit_condition = "AND b.jenis_kendaraan >''";
} else {
  $jenis_kendaraan = str_replace('_', ' ', $_GET['jenis_kendaraan']);
  $jenis_unit_condition = "AND b.jenis_kendaraan='$jenis_kendaraan'";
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

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data Upload Traksi.xls");
?>
<h1>LAPORAN DATA UPLOAD HARIAN</h1>
UNIT : <?php echo $pu . '<br>' ?>
Periode : <?php echo $bln_text . ' ' . $thn1; ?>
<?php $bb = array('JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGT', 'SEP', 'OKT', 'NOV', 'DES'); ?>
<table cellpadding="0" cellspacing="0" border="1" class="display" id="example">
  <thead class="bg-primary">
    <tr class="text-white" style="background:#ccff99">
      <th class="text-white bg-primary" style="position:sticky;left:0;z-index:0;vertical-align:middle;text-align:center" rowspan="2">TRAKSI</th>
      <th style="vertical-align:middle;text-align:center" colspan="5">DATA KENDARAAN</th>
      <th style="vertical-align:middle;text-align:center" colspan="<?= $w0 ?>">HISTORIS PERTANGGAL BULAN INI</th>
      <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">HI</th>
    <tr class="text-white" style="background:#ccff99">
      <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">JENIS KENDARAAN</th>
      <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">KET</th>
      <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">SATUAN</th>
      <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">STATUS</th>
      <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">JENIS AKTIVITAS</th>
      <?php
      for ($ms = 1; $ms <= $w0; $ms++) {
        $hari = $thn1 . '-' . $bln1 . '-' . $ms;
        $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");
        while ($fr = mysqli_fetch_array($fr0)) {
          $ml = $fr['ket'];
        }
        if ($ml == 'M' or $ml == 'L') {
          $tm = '#F00';
        } else {
          $tm = '#000000';
        }
        echo '<th class="bg-primary" style="vertical-align:middle;color:' . $tm . ';text-align:center">' . hari($hari) . '<br><strong>' . $ms . '</strong></th>';
      } ?>
    </tr>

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


    $data_harian = mysqli_query($conn, "SELECT $field_traksi_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_traksi_harian b ON b.traksi = a.nama_unit WHERE a.kelompok='Traksi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' $jenis_unit_condition and b.status ='$status' AND $where_traksi");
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

          for ($ms = 1; $ms <= $w0; $ms++) {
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
        $rowspan = count($row['data_kendaraan']);
        $bg_color = '';
        $text_color = '';
      } else {
        $rowspan = 1;
        $bg_color = '#f54248';
        $text_color = '#ffffff';
      }

    ?>
      <tr style="border: 1px solid black;background-color:<?= $bg_color ?>;color:<?= $text_color ?>">
        <td class="td text-center <?= $rowspan > 6 ? 'text1' : '' ?>" nowrap style="position:sticky; left: 0; z-index: 0; vertical-align:middle;text-align:left;font-weight:bold" rowspan="<?= $rowspan ?>"><?= uk($row['nama_region']); ?></td>
        <?php
        if (empty($row['data_kendaraan'])) {
          $x = $w0 + 5;
          for ($i = 0; $i <= $x; $i++) {
            echo '<td></td>';
          }
        } else {

          foreach ($row['data_kendaraan'] as $val) { ?>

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
        }
      } ?>

  </tbody>
</table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>