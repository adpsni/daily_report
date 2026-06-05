<?php
include '../../conn.php';
include '../../fungsi_new.php';
// include '../../include.php';

$time_sekarang = time();
if ($user_name == 'Administrator' or $user_name == 'Admin') {
  $balik = 'BGA';
} elseif (substr($user_name, 0, 3) == 'REG' or substr($user_name, 0, 3) == 'Are' or substr($user_name, 0, 3) == 'KAL' or substr($user_name, 0, 3) == 'RIA') {
  $balik = $user_name;
} else {
  $balik = '';
}
if (isset($_GET['pu']) == '') {
  $pu = $balik;
} else {
  $pu = $_GET['pu'];
}
$pu0 = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE (nama_provinsi='$pu' or class='$pu' or nama_region='$pu' or nama_unit='$pu') AND kelompok='MILL'");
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
if ($pi == '') {
  $pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
  $pi = date("d-m-Y", strtotime($pi));
}
if ($pl == '') {
  $pl = date("d-m-Y", strtotime("-2 days", $time_sekarang));
} else {
  $pl = date("d-m-Y", strtotime($pl));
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
  $bln_awal = 1;
  $bln_akhir = 4;
  // $bg5 = 'b5';
} elseif ($bln1 == '2') {
  $bg1 = 'b1';
  $bg2 = 'b2';
  $bg3 = 'b3';
  $bg4 = 'b4';
  $bln_awal = 1;
  $bln_akhir = 4;
  // $bg5 = 'b5';
} elseif ($bln1 == '3') {
  $bg1 = 'b1';
  $bg2 = 'b2';
  $bg3 = 'b3';
  $bg4 = 'b4';
  $bln_awal = 1;
  $bln_akhir = 4;
  // $bg5 = 'b5';
} elseif ($bln1 == '4') {
  $bg1 = 'b1';
  $bg2 = 'b2';
  $bg3 = 'b3';
  $bg4 = 'b4';
  $bln_awal = 1;
  $bln_akhir = 4;
  // $bg5 = 'b5';
} elseif ($bln1 == '5') {
  $bg1 = 'b1';
  $bg2 = 'b2';
  $bg3 = 'b3';
  $bg4 = 'b4';
  $bln_awal = 1;
  $bln_akhir = 4;
  // $bg5 = 'b5';
} elseif ($bln1 == '6') {
  // $bg1 = 'b1';
  $bg1 = 'b2';
  $bg2 = 'b3';
  $bg3 = 'b4';
  $bg4 = 'b5';
  $bln_awal = 2;
  $bln_akhir = 5;
} elseif ($bln1 == '7') {
  // $bg1 = 'b2';
  $bg1 = 'b3';
  $bg2 = 'b4';
  $bg3 = 'b5';
  $bg4 = 'b6';
  $bln_awal = 3;
  $bln_akhir = 6;
} elseif ($bln1 == '8') {
  // $bg1 = 'b3';
  $bg1 = 'b4';
  $bg2 = 'b5';
  $bg3 = 'b6';
  $bg4 = 'b7';
  $bln_awal = '4';
  $bln_akhir = '7';
} elseif ($bln1 == '9') {
  // $bg1 = 'b4';
  $bg1 = 'b5';
  $bg2 = 'b6';
  $bg3 = 'b7';
  $bg4 = 'b8';
  $bln_awal = 5;
  $bln_akhir = 8;
} elseif ($bln1 == '10') {
  // $bg1 = 'b5';
  $bg1 = 'b6';
  $bg2 = 'b7';
  $bg3 = 'b8';
  $bg4 = 'b9';
  $bln_awal = 6;
  $bln_akhir = 9;
} elseif ($bln1 == '11') {
  // $bg1 = 'b6';
  $bg1 = 'b7';
  $bg2 = 'b8';
  $bg3 = 'b9';
  $bg4 = 'b10';
  $bln_awal = 7;
  $bln_akhir = 10;
} elseif ($bln1 == '12') {
  // $bg1 = 'b7';
  $bg1 = 'b8';
  $bg2 = 'b9';
  $bg3 = 'b10';
  $bg4 = 'b11';
  $bln_awal = 8;
  $bln_akhir = 11;
}
$url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
?>
<?php $bb = array('JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGT', 'SEP', 'OKT', 'NOV', 'DES'); ?>

<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <div class="table-responsive content-table">
          <!--<table id="example" class="table table-hover table-bordered" width="100%"> -->
          <table id="example" class="table-hover table-bordered" width="100%">
            <thead class="bg-primary">

              <tr class="text-white" style="border: 1px solid black">
                <th class="text-white bg-primary subject" rowspan="2" colspan="2">SUBJECT</th>
                <th class="text-white bg-primary sat" style="vertical-align:middle;text-align:center" rowspan="2">SAT</th>
                <th style="vertical-align:middle;text-align:center" colspan="4 ?>">HISTORIS BULANAN</th>
                <th style="vertical-align:middle;text-align:center" colspan="7">AKTUAL PRODUKSI HARIAN BULAN INI PERTANGGAL</th>
                <th style="vertical-align:middle;text-align:center" rowspan="2">VAR</th>
                <th style="vertical-align:middle;text-align:center" rowspan="2">HI-HL</th>
                <!-- <th style="vertical-align:middle;text-align:center" rowspan="2">RATA2<br>HARIAN</th> -->
                <th style="vertical-align:middle;text-align:center" rowspan="2">SDHI</th>
                <th style="vertical-align:middle;text-align:center" rowspan="2">SDBI</th>
              <tr class="text-white" style="border: 1px solid black">
                <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg1) - 1] ?></th>
                <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg2) - 1] ?></th>
                <th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg3) - 1] ?></th>
                <th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg4) - 1] ?></th>
                <?php
                if ($w0 <= 7) {
                  $wa = 1;
                  $wb = 7;
                } else {
                  $wa = $w0 - 6;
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
              if ($bg1 == $bi) {
                $bg1 = 'b0';
                $bg2 = 'b0';
                $bg3 = 'b0';
                $bg4 = 'b0';
              } elseif ($bg2 == $bi) {
                $bg1 = $bg1;
                $bg2 = 'b0';
                $bg3 = 'b0';
                $bg4 = 'b0';
              } elseif ($bg3 == $bi) {
                $bg1 = $bg1;
                $bg2 = $bg2;
                $bg3 = 'b0';
                $bg4 = 'b0';
              } elseif ($bg4 == $bi) {
                $bg1 = $bg1;
                $bg2 = $bg2;
                $bg3 = $bg3;
                $bg4 = 'b0';
              }

              $subject1 = [
                ['type' => '1', 'url' => $url_pengolahan . 'tbl_mill_oer', 'subject' => 'Aktual OER ' . $thn2, 'sat' => '%'],
                ['type' => '2', 'url' => $url_pengolahan . 'tbl_mill_oer', 'subject' => 'Aktual OER ' . $thn1, 'sat' => '%'],
                ['type' => '3', 'url' => $url_pengolahan . 'tbl_mill_oer', 'subject' => 'Budget OER ' . $thn1, 'sat' => '%'],
                ['type' => '4', 'url' => '', 'subject' => 'Pencapaian Budget', 'sat' => '%'],
                ['type' => '5', 'url' => '', 'subject' => 'OER ' . $thn1 . ' vs ' . $thn2, 'sat' => '%'],
              ];


              $tahun_sekarang = date('Y');
              $where =  get_where($pu);

              $field = field('Mill');
              $field_harian_mill = $field['hari'];
              $field_bulanan_mill = $field['bulan'];
              $field_mill_bgt = $field['field_mill_bgt'];


              // OER
              $tbl_cpo1 = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='CPOK' AND $where");

              $tbl_cpo2 = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='CPOK' AND $where");

              $tbl_tbo1 = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='TOLH' AND $where");

              $tbl_tbo2 = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='TOLH' AND $where");

              $tbl_cpo_bln1 = mysqli_query($conn, "SELECT $field_bulanan_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='CPOK' AND $where");

              $tbl_cpo_bln2 = mysqli_query($conn, "SELECT $field_bulanan_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='CPOK' AND $where");

              $tbl_tbo1_bln = mysqli_query($conn, "SELECT $field_bulanan_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='TOLH' AND $where");

              $tbl_tbo2_bln = mysqli_query($conn, "SELECT $field_bulanan_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='TOLH' AND $where");

              $tbl_budget_oer = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' AND b.id_detail='OER1' AND $where");

              // KER
              $tbl_ker1 = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='KRNL' AND $where");

              $tbl_ker2 = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='KRNL' AND $where");

              $tbl_ker1_bln = mysqli_query($conn, "SELECT $field_bulanan_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='KRNL' AND $where");

              $tbl_ker2_bln = mysqli_query($conn, "SELECT $field_bulanan_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='KRNL' AND $where");

              $tbl_budget_ker = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' AND b.id_detail='KER1' AND $where");

              //PALM PRODUCT
              $tbl_budget_cpo = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail ='CPOK' AND $where");

              $tbl_budget_kernel = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail ='KRNL' AND $where");

              $tbl_budget_kernel_bln = mysqli_query($conn, "SELECT $field_bulanan_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='KRNL' AND $where");

              $tbl_budget_cpo_bln = mysqli_query($conn, "SELECT $field_bulanan_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='CPOK' AND $where");

              $tbl_tbs_terima = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='TBSM' AND $where");

              $tbl_restan_olah = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='RSOL' AND $where");

              $tbl_tbs_terima_bln = mysqli_query($conn, "SELECT $field_bulanan_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='TBSM' AND $where");

              $tbl_restan_olah_bln = mysqli_query($conn, "SELECT $field_bulanan_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='RSOL' AND $where");



              // MILL QUALITY
              $tbl_jam_olah = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='JAMO' AND $where");

              $tbl_throughput = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='TPHI' AND $where");

              $tbl_throughput_sdhi = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='TPHD' AND $where");

              $tbl_utilitas = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='UTLI' AND $where");

              $tbl_utilitas_sdhi = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='UTLD' AND $where");

              $tbl_hrol = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='HROL' AND $where");

              $tbl_ffa = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='CPIF' AND $where");

              $tbl_ffa_sdhi = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='CPDF' AND $where");

              $tbl_ffa_sbi = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='CPSF' AND $where");

              $tbl_oil_loses = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='CITT' AND $where");

              $tbl_oil_loses_sdhi = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='CDTT' AND $where");

              $tbl_oil_loses_sdbi = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='CBTT' AND $where");

              $tbl_kernel_loses = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='KITT' AND $where");

              $tbl_kernel_loses_sdhi = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='KDTT' AND $where");

              $tbl_kernel_loses_sdbi = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='KBTT' AND $where");


              $kernel_bln = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Aktual' AND b.id_detail ='KRNL' AND $where");

              $cpo_bln = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Aktual' AND b.id_detail ='CPOK' AND $where");

              $tbl_oil_loses_bln = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Aktual' AND b.id_detail ='CITT' AND $where");

              $tbl_ffa_bln = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Aktual' AND b.id_detail ='CPIF' AND $where");

              $tbl_kernel_loses_bln = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Aktual' AND b.id_detail ='KITT' AND $where");


              $tbl_jam_olah_bln = mysqli_query($conn, "SELECT $field_bulanan_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='JAMO' AND $where");

              $tbl_hrol_bln = mysqli_query($conn, "SELECT $field_bulanan_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='HROL' AND $where");

              $bgt = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' AND b.id_detail='TPHT' AND $where");

              $rg2 = mysqli_query($conn_master, "SELECT nama_unit, nama_provinsi,nama_region,class FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok = 'Mill' AND status = 'Y'");

              // STOK MANAGEMENT
              $tbl_cpo_outspace = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='SOTT' AND $where");
              $tbl_cpo_inspace = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='SINT' AND $where");
              $tbl_kernel = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='KSTT' AND $where");

              $tbl_cpo_outspace_end = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Aktual' AND b.id_detail ='SOTT' AND $where");
              $tbl_cpo_inspace_end = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Aktual' AND b.id_detail ='SINT' AND $where");
              $tbl_kernel_end = mysqli_query($conn, "SELECT $field_harian_mill FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Aktual' AND b.id_detail ='KSTT' AND $where");


              // LOGIKA OER
              $data_oer = [];
              foreach ($subject1 as $key => $val) {
                $data_oer[$key] = ['type' => $val['type'], 'url' => $val['url'], 'subject' => $val['subject'], 'satuan' => $val['sat']];

                if ($w0 <= 7) {
                  $wa = 1;
                  $wb = 7;
                } else {
                  $wa = $w0 - 6;
                  $wb = $w0;
                }
                for ($ms = $wa; $ms <= $wb; $ms++) {
                  $tg = 'tgl' . $ms;
                  if ($ms == 1) {
                    $m = 1;
                  } else {
                    $m = $ms - 1;
                  }
                  $tg2 = 'tgl' . $m;

                  if ($val['type'] == '1') {
                    $cpo = get_sum_hi_mill($tg, $tbl_cpo2, $pu);
                    $tbo = get_sum_hi_mill($tg, $tbl_tbo2, $pu);
                    if ($cpo == 0 or $tbo == 0) {
                      $hi = 0;
                    } else {
                      $hi = ($cpo / $tbo) * 100;
                    }
                    $cpo2 = get_sum_hi_mill($tg2, $tbl_cpo2, $pu);
                    $tbo2 = get_sum_hi_mill($tg2, $tbl_tbo2, $pu);
                    if ($cpo2 == 0 or $tbo2 == 0) {
                      $hl = 0;
                    } else {
                      $hl = ($cpo2 / $tbo2) * 100;
                    }
                    $hi_hl = $hi - $hl;
                    $data_oer[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.'), 'hi_hl' => number_format($hi_hl, 2, ',', '.')];
                  } elseif ($val['type'] == '2') {
                    $cpo = get_sum_hi_mill($tg, $tbl_cpo1, $pu);
                    $tbo = get_sum_hi_mill($tg, $tbl_tbo1, $pu);
                    if ($cpo == 0 or $tbo == 0) {
                      $hi = 0;
                    } else {
                      $hi = ($cpo / $tbo) * 100;
                    }
                    $cpo2 = get_sum_hi_mill($tg2, $tbl_cpo1, $pu);
                    $tbo2 = get_sum_hi_mill($tg2, $tbl_tbo1, $pu);
                    if ($cpo2 == 0 or $tbo2 == 0) {
                      $hl = 0;
                    } else {
                      $hl = ($cpo2 / $tbo2) * 100;
                    }
                    $hi_hl = $hi - $hl;
                    $data_oer[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.'), 'hi_hl' => number_format($hi_hl, 2, ',', '.')];
                  } elseif ($val['type'] == '3') {
                    $hi = get_sum_bgt_mill_avarage($tbl_budget_oer, $pu);

                    $data_oer[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.')];
                  } elseif ($val['type'] == '4') {
                    $cpo = get_sum_hi_mill($tg, $tbl_cpo1, $pu);
                    $tbo = get_sum_hi_mill($tg, $tbl_tbo1, $pu);
                    if ($cpo == 0 or $tbo == 0) {
                      $aktual_oer = '';
                    } else {
                      $aktual_oer = ($cpo / $tbo) * 100;
                    }

                    $cpo2 = get_sum_hi_mill($tg2, $tbl_cpo1, $pu);
                    $tbo2 = get_sum_hi_mill($tg2, $tbl_tbo1, $pu);
                    if ($cpo2 == 0 or $tbo2 == 0) {
                      $aktual_oer2 = '';
                    } else {
                      $aktual_oer2 = ($cpo / $tbo) * 100;
                    }

                    $budget_oer = get_sum_bgt_mill_avarage($tbl_budget_oer, $pu);
                    if ($aktual_oer == 0 or $budget_oer == 0) {
                      $hi = 0;
                    } else {
                      $hi = ($aktual_oer / $budget_oer) * 100;
                    }
                    if ($aktual_oer2 == 0 or $budget_oer == 0) {
                      $hl = 0;
                    } else {
                      $hl = ($aktual_oer2 / $budget_oer) * 100;
                    }



                    $hi_hl = $hi - $hl;
                    $data_oer[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.'), 'hi_hl' => number_format($hi_hl, 2, ',', '.')];
                  } elseif ($val['type'] == '5') {
                    $cpo_hi = get_sum_hi_mill($tg, $tbl_cpo1, $pu);
                    $tbo_hi = get_sum_hi_mill($tg, $tbl_tbo1, $pu);
                    if ($cpo_hi == 0 or $tbo_hi == 0) {
                      $hi2023 = 0;
                    } else {
                      $hi2023 = ($cpo_hi / $tbo_hi) * 100;
                    }
                    $cpo2_hi = get_sum_hi_mill($tg, $tbl_cpo2, $pu);
                    $tbo2_hi = get_sum_hi_mill($tg, $tbl_tbo2, $pu);
                    if ($cpo2_hi == 0 or $tbo2_hi == 0) {
                      $hi2022 = 0;
                    } else {
                      $hi2022 = ($cpo2_hi / $tbo2_hi) * 100;
                    }
                    if ($hi2023 == 0 or $hi2022 == 0) {
                      $hi = 0;
                    } else {
                      $hi = (($hi2023 - $hi2022) / $hi2022) * 100;
                    }


                    $cpo_hl = get_sum_hi_mill($tg2, $tbl_cpo1, $pu);
                    $tbo_hl = get_sum_hi_mill($tg2, $tbl_tbo1, $pu);
                    if ($cpo_hl == 0 or $tbo_hl == 0) {
                      $hl2023 = 0;
                    } else {
                      $hl2023 = ($cpo_hl / $tbo_hl) * 100;
                    }
                    $cpo2_hl = get_sum_hi_mill($tg2, $tbl_cpo2, $pu);
                    $tbo2_hl = get_sum_hi_mill($tg2, $tbl_tbo2, $pu);
                    if ($cpo2_hl == 0 or $tbo2_hl == 0) {
                      $hl2022 = 0;
                    } else {
                      $hl2022 = ($cpo2_hl / $tbo2_hl) * 100;
                    }

                    if ($hl2023 == 0 or $hl2022 == 0) {
                      $hl = 0;
                    } else {
                      $hl = (($hl2023 - $hl2022) / $hl2022) * 100;
                    }
                    $hi_hl = $hi - $hl;
                    $data_oer[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.'), 'hi_hl' => number_format($hi_hl, 2, ',', '.')];
                  }
                }

                if ($val['type'] == '1') {
                  $data_bulan_oer = get_sum_b4_mill_avg($bg1, $bg2, $bg3, $bg4, $tbl_cpo_bln2, $pu);
                  $data_bulan_tbo = get_sum_b4_mill_avg($bg1, $bg2, $bg3, $bg4, $tbl_tbo2_bln, $pu);
                  if ($data_bulan_oer[0] == 0 || $data_bulan_tbo[0] == 0) {
                    $x0 = 0;
                  } else {
                    $x0 = ($data_bulan_oer[0] / $data_bulan_tbo[0]) * 100;
                  }
                  if ($data_bulan_oer[1] == 0 || $data_bulan_tbo[1] == 0) {
                    $x1 = 0;
                  } else {
                    $x1 = ($data_bulan_oer[1] / $data_bulan_tbo[1]) * 100;
                  }
                  if ($data_bulan_oer[2] == 0 || $data_bulan_tbo[2] == 0) {
                    $x2 = 0;
                  } else {
                    $x2 = ($data_bulan_oer[2] / $data_bulan_tbo[2]) * 100;
                  }
                  if ($data_bulan_oer[3] == 0 || $data_bulan_tbo[3] == 0) {
                    $x3 = 0;
                  } else {
                    $x3 = ($data_bulan_oer[3] / $data_bulan_tbo[3]) * 100;
                  }
                  $data_bulan = [
                    number_format($x0, 2, ',', '.'),
                    number_format($x1, 2, ',', '.'),
                    number_format($x2, 2, ',', '.'),
                    number_format($x3, 2, ',', '.'),
                  ];


                  $cpo = get_sum_hi_mill($ptg1, $tbl_cpo2, $pu);
                  $tbo = get_sum_hi_mill($ptg1, $tbl_tbo2, $pu);

                  if ($cpo == 0 or $tbo == 0) {
                    $hi = 0;
                  } else {
                    $hi = ($cpo / $tbo) * 100;
                  }
                  $cpo = get_sum_hi_mill($ptg2, $tbl_cpo2, $pu);
                  $tbo = get_sum_hi_mill($ptg2, $tbl_tbo2, $pu);
                  if ($cpo == 0 or $tbo == 0) {
                    $hl = 0;
                  } else {
                    $hl = ($cpo / $tbo) * 100;
                  }
                  $cptisdhi = get_sum_tsdhi_mill($w0, $tbl_cpo2, $pu);
                  $totisdhi = get_sum_tsdhi_mill($w0, $tbl_tbo2, $pu);
                  if ($cptisdhi == 0 or $totisdhi == 0) {
                    $sdhi = 0;
                  } else {
                    $sdhi = ($cptisdhi / $totisdhi) * 100;
                  }

                  $cpotisdbl = get_sum_sbi_mill($bln1, $tbl_cpo_bln2, $pu);
                  $tbotisdbl = get_sum_sbi_mill($bln1, $tbl_tbo2_bln, $pu);
                  if (($cpotisdbl + $cptisdhi) == 0 or ($tbotisdbl + $totisdhi) == 0) {
                    $sdbi = 0;
                  } else {
                    $sdbi = (($cpotisdbl + $cptisdhi) / ($tbotisdbl + $totisdhi)) * 100;
                  }
                  $hi_hl = $hi - $hl;
                  $rata2 = $sdhi / $w0;
                  $data_oer[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'rata2' => number_format($rata2, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                } elseif ($val['type'] == '2') {

                  $data_bulan_oer = get_sum_b4_mill_avg($bg1, $bg2, $bg3, $bg4, $tbl_cpo_bln1, $pu);
                  $data_bulan_tbo = get_sum_b4_mill_avg($bg1, $bg2, $bg3, $bg4, $tbl_tbo1_bln, $pu);
                  if ($data_bulan_oer[0] == 0 || $data_bulan_tbo[0] == 0) {
                    $x0 = 0;
                  } else {
                    $x0 = ($data_bulan_oer[0] / $data_bulan_tbo[0]) * 100;
                  }
                  if ($data_bulan_oer[1] == 0 || $data_bulan_tbo[1] == 0) {
                    $x1 = 0;
                  } else {
                    $x1 = ($data_bulan_oer[1] / $data_bulan_tbo[1]) * 100;
                  }
                  if ($data_bulan_oer[2] == 0 || $data_bulan_tbo[2] == 0) {
                    $x2 = 0;
                  } else {
                    $x2 = ($data_bulan_oer[2] / $data_bulan_tbo[2]) * 100;
                  }
                  if ($data_bulan_oer[3] == 0 || $data_bulan_tbo[3] == 0) {
                    $x3 = 0;
                  } else {
                    $x3 = ($data_bulan_oer[3] / $data_bulan_tbo[3]) * 100;
                  }
                  $data_bulan = [
                    number_format($x0, 2, ',', '.'),
                    number_format($x1, 2, ',', '.'),
                    number_format($x2, 2, ',', '.'),
                    number_format($x3, 2, ',', '.'),
                  ];

                  $cpo = get_sum_hi_mill($ptg1, $tbl_cpo1, $pu);
                  $tbo = get_sum_hi_mill($ptg1, $tbl_tbo1, $pu);

                  if ($cpo == 0 or $tbo == 0) {
                    $hi = 0;
                  } else {
                    $hi = ($cpo / $tbo) * 100;
                  }

                  $cpo = get_sum_hi_mill($ptg2, $tbl_cpo1, $pu);
                  $tbo = get_sum_hi_mill($ptg2, $tbl_tbo1, $pu);

                  if ($cpo == 0 or $tbo == 0) {
                    $hl = 0;
                  } else {
                    $hl = ($cpo / $tbo) * 100;
                  }

                  $cptisdhi = get_sum_tsdhi_mill($w0, $tbl_cpo1, $pu);
                  $totisdhi = get_sum_tsdhi_mill($w0, $tbl_tbo1, $pu);
                  if ($cptisdhi == 0 or $totisdhi == 0) {
                    $sdhi = 0;
                  } else {
                    $sdhi = ($cptisdhi / $totisdhi) * 100;
                  }

                  $cpotisdbl = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $pu);
                  $tbotisdbl = get_sum_sbi_mill($bln1, $tbl_tbo1_bln, $pu);
                  if (($cpotisdbl + $cptisdhi) == 0 or ($tbotisdbl + $totisdhi) == 0) {
                    $sdbi = 0;
                  } else {
                    $sdbi = (($cpotisdbl + $cptisdhi) / ($tbotisdbl + $totisdhi)) * 100;
                  }

                  $hi_hl = $hi - $hl;
                  $rata2 = $sdhi / $w0;
                  $data_oer[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'rata2' => number_format($rata2, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                } elseif ($val['type'] == '3') {
                  $budget_oer = get_sum_bgt_mill_avarage($tbl_budget_oer, $pu);
                  $data_bulan = [
                    number_format($budget_oer, 2, ',', '.'),
                    number_format($budget_oer, 2, ',', '.'),
                    number_format($budget_oer, 2, ',', '.'),
                    number_format($budget_oer, 2, ',', '.'),
                  ];
                  $data_oer[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format(($budget_oer - $budget_oer), 2, ',', '.'), 'sdhi' => number_format($budget_oer, 2, ',', '.'), 'rata2' => number_format($budget_oer, 2, ',', '.'), 'sdbi' => number_format($budget_oer, 2, ',', '.')];
                } elseif ($val['type'] == '4') {
                  $budget_oer = get_sum_bgt_mill_avarage($tbl_budget_oer, $pu);
                  $data_bulan_oer = get_sum_b4_mill_avg($bg1, $bg2, $bg3, $bg4, $tbl_cpo_bln1, $pu);
                  $data_bulan_tbo = get_sum_b4_mill_avg($bg1, $bg2, $bg3, $bg4, $tbl_tbo1_bln, $pu);
                  if ($data_bulan_oer[0] == 0 || $data_bulan_tbo[0] == 0) {
                    $a0 = 0;
                  } else {
                    $a0 = ($data_bulan_oer[0] / $data_bulan_tbo[0]) * 100;
                  }
                  if ($data_bulan_oer[1] == 0 || $data_bulan_tbo[1] == 0) {
                    $a1 = 0;
                  } else {
                    $a1 = ($data_bulan_oer[1] / $data_bulan_tbo[1]) * 100;
                  }
                  if ($data_bulan_oer[2] == 0 || $data_bulan_tbo[2] == 0) {
                    $a2 = 0;
                  } else {
                    $a2 = ($data_bulan_oer[2] / $data_bulan_tbo[2]) * 100;
                  }
                  if ($data_bulan_oer[3] == 0 || $data_bulan_tbo[3] == 0) {
                    $a3 = 0;
                  } else {
                    $a3 = ($data_bulan_oer[3] / $data_bulan_tbo[3]) * 100;
                  }

                  if ($a0 == 0 || $budget_oer == 0) {
                    $c0 = 0;
                  } else {
                    $c0 = ($a0 / $budget_oer) * 100;
                  }
                  if ($a1 == 0 || $budget_oer == 0) {
                    $c1 = 0;
                  } else {
                    $c1 = ($a1 / $budget_oer) * 100;
                  }
                  if ($a2 == 0 || $budget_oer == 0) {
                    $c2 = 0;
                  } else {
                    $c2 = ($a2 / $budget_oer) * 100;
                  }
                  if ($a3 == 0 || $budget_oer == 0) {
                    $c3 = 0;
                  } else {
                    $c3 = ($a3 / $budget_oer) * 100;
                  }

                  $data_bulan = [
                    number_format($c0, 2, ',', '.'),
                    number_format($c1, 2, ',', '.'),
                    number_format($c2, 2, ',', '.'),
                    number_format($c3, 2, ',', '.'),
                  ];
                  $cpo = get_sum_hi_mill($ptg1, $tbl_cpo1, $pu);
                  $tbo = get_sum_hi_mill($ptg1, $tbl_tbo1, $pu);
                  if ($cpo == 0 or $tbo == 0) {
                    $aktual_oer = 0;
                  } else {
                    $aktual_oer = ($cpo / $tbo) * 100;
                  }

                  $hi = ($aktual_oer / $budget_oer) * 100;

                  $cpo = get_sum_hi_mill($ptg2, $tbl_cpo1, $pu);
                  $tbo = get_sum_hi_mill($ptg2, $tbl_tbo1, $pu);
                  if ($cpo == 0 or $tbo == 0) {
                    $aktual_oer = 0;
                  } else {
                    $aktual_oer = ($cpo / $tbo) * 100;
                  }
                  $hl = ($aktual_oer / $budget_oer) * 100;
                  $hi_hl = $hi - $hl;

                  $cptisdhi = get_sum_tsdhi_mill($w0, $tbl_cpo1, $pu);
                  $totisdhi = get_sum_tsdhi_mill($w0, $tbl_tbo1, $pu);
                  if ($cptisdhi == 0 or $totisdhi == 0) {
                    $cpo_sdhi = 0;
                  } else {
                    $cpo_sdhi = ($cptisdhi / $totisdhi) * 100;
                  }

                  $sdhi = ($cpo_sdhi / $budget_oer) * 100;
                  $rata2 = $sdhi / $w0;
                  $cpotisdbl = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $pu);
                  $tbotisdbl = get_sum_sbi_mill($bln1, $tbl_tbo1_bln, $pu);
                  if (($cpotisdbl + $cptisdhi) == 0 or ($tbotisdbl + $totisdhi) == 0) {
                    $cpo_sdbi = 0;
                  } else {
                    $cpo_sdbi = (($cpotisdbl + $cptisdhi) / ($tbotisdbl + $totisdhi)) * 100;
                  }
                  $sdbi = ($cpo_sdbi / $budget_oer) * 100;
                  $data_oer[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'rata2' => number_format($rata2, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                } elseif ($val['type'] == '5') {
                  $data_bulan_oer = get_sum_b4_mill_avg($bg1, $bg2, $bg3, $bg4, $tbl_cpo_bln1, $pu);
                  $data_bulan_tbo = get_sum_b4_mill_avg($bg1, $bg2, $bg3, $bg4, $tbl_tbo1_bln, $pu);
                  if ($data_bulan_oer[0] == 0 || $data_bulan_tbo[0] ==  0) {
                    $aktual_0 = number_format(0, 2);
                  } else {
                    $aktual_0 = ($data_bulan_oer[0] / $data_bulan_tbo[0]) * 100;
                  }
                  if ($data_bulan_oer[1] == 0 || $data_bulan_tbo[1] == 0) {
                    $aktual_1 = number_format(0, 2);
                  } else {
                    $aktual_1 = ($data_bulan_oer[1] / $data_bulan_tbo[1]) * 100;
                  }
                  if ($data_bulan_oer[2] == 0 || $data_bulan_tbo[2] == 0) {
                    $aktual_2 = number_format(0, 2);
                  } else {
                    $aktual_2 = ($data_bulan_oer[2] / $data_bulan_tbo[2]) * 100;
                  }
                  if ($data_bulan_oer[3] == 0 || $data_bulan_tbo[3] == 0) {
                    $aktual_3 = number_format(0, 2);
                  } else {
                    $aktual_3 = ($data_bulan_oer[3] / $data_bulan_tbo[3]) * 100;
                  }

                  $data_bulan_oer2 = get_sum_b4_mill_avg($bg1, $bg2, $bg3, $bg4, $tbl_cpo_bln2, $pu);
                  $data_bulan_tbo2 = get_sum_b4_mill_avg($bg1, $bg2, $bg3, $bg4, $tbl_tbo2_bln, $pu);
                  if ($data_bulan_oer2[0] == 0 || $data_bulan_tbo2[0] ==  0) {
                    $aktual2_0 = number_format(0, 2);
                  } else {
                    $aktual2_0 = ($data_bulan_oer2[0] / $data_bulan_tbo2[0]) * 100;
                  }
                  if ($data_bulan_oer2[1] == 0 || $data_bulan_tbo2[1] == 0) {
                    $aktual2_1 = number_format(0, 2);
                  } else {
                    $aktual2_1 = ($data_bulan_oer2[1] / $data_bulan_tbo2[1]) * 100;
                  }
                  if ($data_bulan_oer2[2] == 0 || $data_bulan_tbo2[2] == 0) {
                    $aktual2_2 = number_format(0, 2);
                  } else {
                    $aktual2_2 = ($data_bulan_oer2[2] / $data_bulan_tbo2[2]) * 100;
                  }
                  if ($data_bulan_oer2[3] == 0 || $data_bulan_tbo2[3] == 0) {
                    $aktual2_3 = number_format(0, 2);
                  } else {
                    $aktual2_3 = ($data_bulan_oer2[3] / $data_bulan_tbo2[3]) * 100;
                  }



                  if ($aktual_0 == number_format(0, 2) || $aktual2_0 ==  number_format(0, 2)) {
                    $x0 = 0;
                  } else {
                    $x0 = (($aktual_0 - $aktual2_0) / $aktual2_0) * 100;
                  }
                  if ($aktual_1 ==  number_format(0, 2) || $aktual2_1 ==  number_format(0, 2)) {
                    $x1 = 0;
                  } else {
                    $x1 = (($aktual_1 - $aktual2_1) / $aktual2_1) * 100;
                  }
                  if ($aktual_2 ==  number_format(0, 2) || $aktual2_2 ==  number_format(0, 2)) {
                    $x2 = 0;
                  } else {
                    $x2 = (($aktual_2 - $aktual2_2) / $aktual2_2) * 100;
                  }
                  if ($aktual_3 ==  number_format(0, 2) || $aktual2_3 ==  number_format(0, 2)) {
                    $x3 = 0;
                  } else {
                    $x3 = (($aktual_3 - $aktual2_3) / $aktual2_3) * 100;
                  }

                  $data_bulan = [
                    number_format($x0, 2, ',', '.'),
                    number_format($x1, 2, ',', '.'),
                    number_format($x2, 2, ',', '.'),
                    number_format($x3, 2, ',', '.'),
                  ];

                  $cpo_hi = get_sum_hi_mill($ptg1, $tbl_cpo1, $pu);
                  $tbo_hi = get_sum_hi_mill($ptg1, $tbl_tbo1, $pu);
                  $cpo_hl = get_sum_hi_mill($ptg2, $tbl_cpo1, $pu);
                  $tbo_hl = get_sum_hi_mill($ptg2, $tbl_tbo1, $pu);

                  $cpo2_hi = get_sum_hi_mill($ptg1, $tbl_cpo2, $pu);
                  $tbo2_hi = get_sum_hi_mill($ptg1, $tbl_tbo2, $pu);
                  $cpo2_hl = get_sum_hi_mill($ptg2, $tbl_cpo2, $pu);
                  $tbo2_hl = get_sum_hi_mill($ptg2, $tbl_tbo2, $pu);

                  if ($cpo_hi == 0 or $tbo_hi == 0) {
                    $aktual_oer_hi = 0;
                  } else {
                    $aktual_oer_hi = ($cpo_hi / $tbo_hi) * 100;
                  }

                  if ($cpo2_hi == 0 or $tbo2_hi == 0) {
                    $aktual_oer2_hi = 0;
                  } else {
                    $aktual_oer2_hi = ($cpo2_hi / $tbo2_hi) * 100;
                  }
                  if ($aktual_oer_hi == 0 or $aktual_oer2_hi == 0) {
                    $hi = 0;
                  } else {
                    $hi = (($aktual_oer_hi - $aktual_oer2_hi) / $aktual_oer2_hi) * 100;
                  }


                  if ($cpo_hl == 0 or $tbo_hl == 0) {
                    $aktual_oer_hl = 0;
                  } else {
                    $aktual_oer_hl = ($cpo_hl / $tbo_hl) * 100;
                  }

                  if ($cpo2_hl == 0 or $tbo2_hl == 0) {
                    $aktual_oer2_hl = 0;
                  } else {
                    $aktual_oer2_hl = ($cpo2_hl / $tbo2_hl) * 100;
                  }

                  if ($aktual_oer_hl == 0 or $aktual_oer2_hl == 0) {
                    $hl = 0;
                  } else {
                    $hl = (($aktual_oer_hl - $aktual_oer2_hl) / $aktual_oer2_hl) * 100;
                  }


                  $hi_hl = $hi - $hl;

                  $cptisdhi_2023 = get_sum_tsdhi_mill($w0, $tbl_cpo1, $pu);
                  $totisdhi_2023 = get_sum_tsdhi_mill($w0, $tbl_tbo1, $pu);
                  if ($cptisdhi_2023 == 0 or $totisdhi_2023 == 0) {
                    $sdhi_2023 = 0;
                  } else {
                    $sdhi_2023 = ($cptisdhi_2023 / $totisdhi_2023) * 100;
                  }

                  $cptisdhi_2022 = get_sum_tsdhi_mill($w0, $tbl_cpo2, $pu);
                  $totisdhi_2022 = get_sum_tsdhi_mill($w0, $tbl_tbo2, $pu);
                  if ($cptisdhi_2022 == 0 or $totisdhi_2022 == 0) {
                    $sdhi_2022 = 0;
                  } else {
                    $sdhi_2022 = ($cptisdhi_2022 / $totisdhi_2022) * 100;
                  }

                  if ($sdhi_2023 == 0 or $sdhi_2022 == 0) {
                    $sdhi = 0;
                  } else {
                    $sdhi = (($sdhi_2023 - $sdhi_2022) / $sdhi_2022) * 100;
                  }

                  $cpotisdbl = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $pu);
                  $tbotisdbl = get_sum_sbi_mill($bln1, $tbl_tbo1_bln, $pu);
                  if (($cpotisdbl + $cptisdhi) == 0 or ($tbotisdbl + $totisdhi) == 0) {
                    $sdbi_2023 = 0;
                  } else {
                    $sdbi_2023 = (($cpotisdbl + $cptisdhi) / ($tbotisdbl + $totisdhi)) * 100;
                  }
                  $cpotisdbl = get_sum_sbi_mill($bln1, $tbl_cpo_bln2, $pu);
                  $tbotisdbl = get_sum_sbi_mill($bln1, $tbl_tbo2_bln, $pu);
                  if (($cpotisdbl + $cptisdhi) == 0 or ($tbotisdbl + $totisdhi) == 0) {
                    $sdbi_2022 = 0;
                  } else {
                    $sdbi_2022 = (($cpotisdbl + $cptisdhi) / ($tbotisdbl + $totisdhi)) * 100;
                  }
                  if ($sdbi_2023 == 0 or $sdbi_2022 == 0) {
                    $sdbi = 0;
                  } else {
                    $sdbi = (($sdbi_2023 - $sdbi_2022) / $sdbi_2022) * 100;
                  }

                  $data_oer[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'rata2' => number_format($rata2, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                }
              }

              $subject2 = [
                ['type' => '1', 'url' => $url_pengolahan . 'tbl_mill_ker', 'subject' => 'Aktual KER ' . $thn2, 'sat' => '%'],
                ['type' => '2', 'url' => $url_pengolahan . 'tbl_mill_ker', 'subject' => 'Aktual KER ' . $thn1, 'sat' => '%'],
                ['type' => '3', 'url' => $url_pengolahan . 'tbl_mill_ker', 'subject' => 'Budget KER ' . $thn1, 'sat' => '%'],
                ['type' => '4', 'url' => '', 'subject' => 'Pencapaian Budget', 'sat' => '%'],
                ['type' => '5', 'url' => '', 'subject' => 'KER ' . $thn1 . ' vs ' . $thn2, 'sat' => '%'],
              ];

              // LOGIKA KER
              $data_ker = [];
              foreach ($subject2 as $key => $val) {
                $data_ker[$key] = ['type' => $val['type'], 'url' => $val['url'], 'subject' => $val['subject'], 'satuan' => $val['sat']];

                if ($w0 <= 7) {
                  $wa = 1;
                  $wb = 7;
                } else {
                  $wa = $w0 - 6;
                  $wb = $w0;
                }
                for ($ms = $wa; $ms <= $wb; $ms++) {
                  $tg = 'tgl' . $ms;
                  if ($ms == 1) {
                    $m = 1;
                  } else {
                    $m = $ms - 1;
                  }
                  $tg2 = 'tgl' . $m;



                  if ($val['type'] == '1') {
                    $tbo = get_sum_hi_mill($tg, $tbl_tbo2, $pu);
                    $ker = get_sum_hi_mill($tg, $tbl_ker2, $pu);
                    if ($ker == 0 or $tbo == 0) {
                      $hi = 0;
                    } else {
                      $hi = ($ker / $tbo) * 100;
                    }
                    $tbo = get_sum_hi_mill($tg2, $tbl_tbo2, $pu);
                    $ker = get_sum_hi_mill($tg2, $tbl_ker2, $pu);
                    if ($ker == 0 or $tbo == 0) {
                      $hl = 0;
                    } else {
                      $hl = ($ker / $tbo) * 100;
                    }
                    $hi_hl = $hi - $hl;
                    $data_ker[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.'), 'hi_hl' => number_format($hi_hl, 2, ',', '.')];
                  } elseif ($val['type'] == '2') {
                    $tbo = get_sum_hi_mill($tg, $tbl_tbo1, $pu);
                    $ker = get_sum_hi_mill($tg, $tbl_ker1, $pu);
                    if ($ker == 0 or $tbo == 0) {
                      $hi = 0;
                    } else {
                      $hi = ($ker / $tbo) * 100;
                    }
                    $tbo = get_sum_hi_mill($tg2, $tbl_tbo1, $pu);
                    $ker = get_sum_hi_mill($tg2, $tbl_ker1, $pu);
                    if ($ker == 0 or $tbo == 0) {
                      $hl = 0;
                    } else {
                      $hl = ($ker / $tbo) * 100;
                    }

                    $hi_hl = $hi - $hl;
                    $data_ker[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.'), 'hi_hl' => number_format($hi_hl, 2, ',', '.')];
                  } elseif ($val['type'] == '3') {
                    $hi = get_sum_bgt_mill_avarage($tbl_budget_ker, $pu);

                    $data_ker[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.')];
                  } elseif ($val['type'] == '4') {
                    $ker = get_sum_hi_mill($tg, $tbl_ker1, $pu);
                    $tbo = get_sum_hi_mill($tg, $tbl_tbo1, $pu);
                    if ($ker == 0 or $tbo == 0) {
                      $aktual_ker = 0;
                    } else {
                      $aktual_ker = ($ker / $tbo) * 100;
                    }

                    $ker2 = get_sum_hi_mill($tg2, $tbl_ker1, $pu);
                    $tbo2 = get_sum_hi_mill($tg2, $tbl_tbo1, $pu);
                    if ($ker2 == 0 or $tbo2 == 0) {
                      $aktual_ker2 = 0;
                    } else {
                      $aktual_ker2 = ($ker / $tbo) * 100;
                    }

                    $budget_ker = get_sum_bgt_mill_avarage($tbl_budget_ker, $pu);
                    if ($aktual_ker == 0 or $budget_ker == 0) {
                      $hi = 0;
                    } else {
                      $hi = ($aktual_ker / $budget_ker) * 100;
                    }
                    if ($aktual_ker2 == 0 or $budget_ker == 0) {
                      $hl = 0;
                    } else {
                      $hl = ($aktual_ker2 / $budget_ker) * 100;
                    }



                    $hi_hl = $hi - $hl;
                    $data_ker[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.'), 'hi_hl' => number_format($hi_hl, 2, ',', '.')];
                  } elseif ($val['type'] == '5') {
                    $ker_hi = get_sum_hi_mill($tg, $tbl_ker1, $pu);
                    $tbo_hi = get_sum_hi_mill($tg, $tbl_tbo1, $pu);
                    if ($ker_hi == 0 or $tbo_hi == 0) {
                      $hi2023 = 0;
                    } else {
                      $hi2023 = ($ker_hi / $tbo_hi) * 100;
                    }
                    $ker2_hi = get_sum_hi_mill($tg, $tbl_ker2, $pu);
                    $tbo2_hi = get_sum_hi_mill($tg, $tbl_tbo2, $pu);
                    if ($ker2_hi == 0 or $tbo2_hi == 0) {
                      $hi2022 = 0;
                    } else {
                      $hi2022 = ($ker2_hi / $tbo2_hi) * 100;
                    }

                    if ($hi2023 == 0 or $hi2022 == 0) {
                      $hi = 0;
                    } else {
                      $hi = (($hi2023 - $hi2022) / $hi2022) * 100;
                    }


                    $ker_hl = get_sum_hi_mill($tg2, $tbl_ker1, $pu);
                    $tbo_hl = get_sum_hi_mill($tg2, $tbl_tbo1, $pu);
                    if ($ker_hl == 0 or $tbo_hl == 0) {
                      $hl2023 = 0;
                    } else {
                      $hl2023 = ($ker_hl / $tbo_hl) * 100;
                    }
                    $ker2_hl = get_sum_hi_mill($tg2, $tbl_ker2, $pu);
                    $tbo2_hl = get_sum_hi_mill($tg2, $tbl_tbo2, $pu);
                    if ($ker2_hl == 0 or $tbo2_hl == 0) {
                      $hl2022 = 0;
                    } else {
                      $hl2022 = ($ker2_hl / $tbo2_hl) * 100;
                    }

                    if ($hl2023 == 0 or $hl2022 == 0) {
                      $hl = 0;
                    } else {
                      $hl = (($hl2023 - $hl2022) / $hl2022) * 100;
                    }

                    $hi_hl = $hi - $hl;
                    $data_ker[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.'), 'hi_hl' => number_format($hi_hl, 2, ',', '.')];
                  }
                }

                if ($val['type'] == '1') {
                  $data_bulan_ker = get_sum_b4_mill_avg($bg1, $bg2, $bg3, $bg4, $tbl_ker2_bln, $pu);
                  $data_bulan_tbo = get_sum_b4_mill_avg($bg1, $bg2, $bg3, $bg4, $tbl_tbo2_bln, $pu);
                  if ($data_bulan_ker[0] == 0 || $data_bulan_tbo[0] == 0) {
                    $x0 = 0;
                  } else {
                    $x0 = ($data_bulan_ker[0] / $data_bulan_tbo[0]) * 100;
                  }
                  if ($data_bulan_ker[1] == 0 || $data_bulan_tbo[1] == 0) {
                    $x1 = 0;
                  } else {
                    $x1 = ($data_bulan_ker[1] / $data_bulan_tbo[1]) * 100;
                  }
                  if ($data_bulan_ker[2] == 0 || $data_bulan_tbo[2] == 0) {
                    $x2 = 0;
                  } else {
                    $x2 = ($data_bulan_ker[2] / $data_bulan_tbo[2]) * 100;
                  }
                  if ($data_bulan_ker[3] == 0 || $data_bulan_tbo[3] == 0) {
                    $x3 = 0;
                  } else {
                    $x3 = ($data_bulan_ker[3] / $data_bulan_tbo[3]) * 100;
                  }
                  $data_bulan = [
                    number_format($x0, 2, ',', '.'),
                    number_format($x1, 2, ',', '.'),
                    number_format($x2, 2, ',', '.'),
                    number_format($x3, 2, ',', '.'),
                  ];
                  $ker = get_sum_hi_mill($ptg1, $tbl_ker2, $pu);
                  $tbo = get_sum_hi_mill($ptg1, $tbl_tbo2, $pu);

                  if ($ker == 0 or $tbo == 0) {
                    $hi = 0;
                  } else {
                    $hi = ($ker / $tbo) * 100;
                  }
                  $ker = get_sum_hi_mill($ptg2, $tbl_ker2, $pu);
                  $tbo = get_sum_hi_mill($ptg2, $tbl_tbo2, $pu);
                  if ($ker == 0 or $tbo == 0) {
                    $hl = 0;
                  } else {
                    $hl = ($ker / $tbo) * 100;
                  }
                  $cptisdhi = get_sum_tsdhi_mill($w0, $tbl_ker2, $pu);
                  $totisdhi = get_sum_tsdhi_mill($w0, $tbl_tbo2, $pu);
                  if ($cptisdhi == 0 or $totisdhi == 0) {
                    $sdhi = 0;
                  } else {
                    $sdhi = ($cptisdhi / $totisdhi) * 100;
                  }

                  $kertisdbl = get_sum_sbi_mill($bln1, $tbl_ker2_bln, $pu);
                  $tbotisdbl = get_sum_sbi_mill($bln1, $tbl_tbo2_bln, $pu);
                  if (($kertisdbl + $cptisdhi) == 0 or ($tbotisdbl + $totisdhi) == 0) {
                    $sdbi = 0;
                  } else {
                    $sdbi = (($kertisdbl + $cptisdhi) / ($tbotisdbl + $totisdhi)) * 100;
                  }
                  $hi_hl = $hi - $hl;
                  $rata2 = $sdhi / $w0;
                  $data_ker[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'rata2' => number_format($rata2, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                } elseif ($val['type'] == '2') {
                  $data_bulan_ker = get_sum_b4_mill_avg($bg1, $bg2, $bg3, $bg4, $tbl_ker1_bln, $pu);
                  $data_bulan_tbo = get_sum_b4_mill_avg($bg1, $bg2, $bg3, $bg4, $tbl_tbo1_bln, $pu);
                  if ($data_bulan_ker[0] == 0 || $data_bulan_tbo[0] == 0) {
                    $x0 = 0;
                  } else {
                    $x0 = ($data_bulan_ker[0] / $data_bulan_tbo[0]) * 100;
                  }
                  if ($data_bulan_ker[1] == 0 || $data_bulan_tbo[1] == 0) {
                    $x1 = 0;
                  } else {
                    $x1 = ($data_bulan_ker[1] / $data_bulan_tbo[1]) * 100;
                  }
                  if ($data_bulan_ker[2] == 0 || $data_bulan_tbo[2] == 0) {
                    $x2 = 0;
                  } else {
                    $x2 = ($data_bulan_ker[2] / $data_bulan_tbo[2]) * 100;
                  }
                  if ($data_bulan_ker[3] == 0 || $data_bulan_tbo[3] == 0) {
                    $x3 = 0;
                  } else {
                    $x3 = ($data_bulan_ker[3] / $data_bulan_tbo[3]) * 100;
                  }
                  $data_bulan = [
                    number_format($x0, 2, ',', '.'),
                    number_format($x1, 2, ',', '.'),
                    number_format($x2, 2, ',', '.'),
                    number_format($x3, 2, ',', '.'),
                  ];

                  $ker = get_sum_hi_mill($ptg1, $tbl_ker1, $pu);
                  $tbo = get_sum_hi_mill($ptg1, $tbl_tbo1, $pu);

                  if ($ker == 0 or $tbo == 0) {
                    $hi = 0;
                  } else {
                    $hi = ($ker / $tbo) * 100;
                  }
                  $ker = get_sum_hi_mill($ptg2, $tbl_ker1, $pu);
                  $tbo = get_sum_hi_mill($ptg2, $tbl_tbo1, $pu);
                  if ($ker == 0 or $tbo == 0) {
                    $hl = 0;
                  } else {
                    $hl = ($ker / $tbo) * 100;
                  }
                  $cptisdhi = get_sum_tsdhi_mill($w0, $tbl_ker1, $pu);
                  $totisdhi = get_sum_tsdhi_mill($w0, $tbl_tbo1, $pu);
                  if ($cptisdhi == 0 or $totisdhi == 0) {
                    $sdhi = 0;
                  } else {
                    $sdhi = ($cptisdhi / $totisdhi) * 100;
                  }

                  $kertisdbl = get_sum_sbi_mill($bln1, $tbl_ker1_bln, $pu);
                  $tbotisdbl = get_sum_sbi_mill($bln1, $tbl_tbo1_bln, $pu);
                  if (($kertisdbl + $cptisdhi) == 0 or ($tbotisdbl + $totisdhi) == 0) {
                    $sdbi = 0;
                  } else {
                    $sdbi = (($kertisdbl + $cptisdhi) / ($tbotisdbl + $totisdhi)) * 100;
                  }
                  $hi_hl = $hi - $hl;
                  $rata2 = $sdhi / $w0;
                  $data_ker[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'rata2' => number_format($rata2, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                } elseif ($val['type'] == '3') {
                  $budget_ker = get_sum_bgt_mill_avarage($tbl_budget_ker, $pu);
                  $data_bulan = [
                    number_format($budget_ker, 2, ',', '.'),
                    number_format($budget_ker, 2, ',', '.'),
                    number_format($budget_ker, 2, ',', '.'),
                    number_format($budget_ker, 2, ',', '.'),
                  ];
                  $data_ker[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format(($budget_ker - $budget_ker), 2, ',', '.'), 'sdhi' => number_format($budget_ker, 2, ',', '.'), 'rata2' => number_format($budget_ker, 2, ',', '.'), 'sdbi' => number_format($budget_ker, 2, ',', '.')];
                } elseif ($val['type'] == '4') {
                  $budget_ker = get_sum_bgt_mill_avarage($tbl_budget_ker, $pu);
                  $data_bulan_ker = get_sum_b4_mill_avg($bg1, $bg2, $bg3, $bg4, $tbl_ker1_bln, $pu);
                  $data_bulan_tbo = get_sum_b4_mill_avg($bg1, $bg2, $bg3, $bg4, $tbl_tbo1_bln, $pu);
                  if ($data_bulan_ker[0] == 0 || $data_bulan_tbo[0] == 0) {
                    $a0 = 0;
                  } else {
                    $a0 = ($data_bulan_ker[0] / $data_bulan_tbo[0]) * 100;
                  }
                  if ($data_bulan_ker[1] == 0 || $data_bulan_tbo[1] == 0) {
                    $a1 = 0;
                  } else {
                    $a1 = ($data_bulan_ker[1] / $data_bulan_tbo[1]) * 100;
                  }
                  if ($data_bulan_ker[2] == 0 || $data_bulan_tbo[2] == 0) {
                    $a2 = 0;
                  } else {
                    $a2 = ($data_bulan_ker[2] / $data_bulan_tbo[2]) * 100;
                  }
                  if ($data_bulan_ker[3] == 0 || $data_bulan_tbo[3] == 0) {
                    $a3 = 0;
                  } else {
                    $a3 = ($data_bulan_ker[3] / $data_bulan_tbo[3]) * 100;
                  }

                  if ($a0 == 0 || $budget_ker == 0) {
                    $c0 = 0;
                  } else {
                    $c0 = ($a0 / $budget_ker) * 100;
                  }
                  if ($a1 == 0 || $budget_ker == 0) {
                    $c1 = 0;
                  } else {
                    $c1 = ($a1 / $budget_ker) * 100;
                  }
                  if ($a2 == 0 || $budget_ker == 0) {
                    $c2 = 0;
                  } else {
                    $c2 = ($a2 / $budget_ker) * 100;
                  }
                  if ($a3 == 0 || $budget_ker == 0) {
                    $c3 = 0;
                  } else {
                    $c3 = ($a3 / $budget_ker) * 100;
                  }

                  $data_bulan = [
                    number_format($c0, 2, ',', '.'),
                    number_format($c1, 2, ',', '.'),
                    number_format($c2, 2, ',', '.'),
                    number_format($c3, 2, ',', '.'),
                  ];

                  $ker = get_sum_hi_mill($ptg1, $tbl_ker1, $pu);
                  $tbo = get_sum_hi_mill($ptg1, $tbl_tbo1, $pu);
                  if ($ker == 0 or $tbo == 0) {
                    $aktual_ker = 0;
                  } else {
                    $aktual_ker = ($ker / $tbo) * 100;
                  }

                  $hi = ($aktual_ker / $budget_ker) * 100;

                  $ker = get_sum_hi_mill($ptg2, $tbl_ker1, $pu);
                  $tbo = get_sum_hi_mill($ptg2, $tbl_tbo1, $pu);
                  if ($ker == 0 or $tbo == 0) {
                    $aktual_ker = 0;
                  } else {
                    $aktual_ker = ($ker / $tbo) * 100;
                  }
                  $hl = ($aktual_ker / $budget_ker) * 100;
                  $hi_hl = $hi - $hl;

                  $cptisdhi = get_sum_tsdhi_mill($w0, $tbl_ker1, $pu);
                  $totisdhi = get_sum_tsdhi_mill($w0, $tbl_tbo1, $pu);
                  if ($cptisdhi == 0 or $totisdhi == 0) {
                    $ker_sdhi = 0;
                  } else {
                    $ker_sdhi = ($cptisdhi / $totisdhi) * 100;
                  }

                  $sdhi = ($ker_sdhi / $budget_ker) * 100;
                  $rata2 = $sdhi / $w0;
                  $kertisdbl = get_sum_sbi_mill($bln1, $tbl_ker1_bln, $pu);
                  $tbotisdbl = get_sum_sbi_mill($bln1, $tbl_tbo1_bln, $pu);
                  if (($kertisdbl + $cptisdhi) == 0 or ($tbotisdbl + $totisdhi) == 0) {
                    $ker_sdbi = 0;
                  } else {
                    $ker_sdbi = (($kertisdbl + $cptisdhi) / ($tbotisdbl + $totisdhi)) * 100;
                  }
                  $sdbi = ($ker_sdbi / $budget_ker) * 100;
                  $data_ker[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'rata2' => number_format($rata2, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                } elseif ($val['type'] == '5') {
                  $data_bulan_ker = get_sum_b4_mill_avg($bg1, $bg2, $bg3, $bg4, $tbl_ker1_bln, $pu);
                  $data_bulan_tbo = get_sum_b4_mill_avg($bg1, $bg2, $bg3, $bg4, $tbl_tbo1_bln, $pu);
                  if ($data_bulan_ker[0] == 0 || $data_bulan_tbo[0] ==  0) {
                    $aktual_0 = number_format(0, 2);
                  } else {
                    $aktual_0 = ($data_bulan_ker[0] / $data_bulan_tbo[0]) * 100;
                  }
                  if ($data_bulan_ker[1] == 0 || $data_bulan_tbo[1] == 0) {
                    $aktual_1 = number_format(0, 2);
                  } else {
                    $aktual_1 = ($data_bulan_ker[1] / $data_bulan_tbo[1]) * 100;
                  }
                  if ($data_bulan_ker[2] == 0 || $data_bulan_tbo[2] == 0) {
                    $aktual_2 = number_format(0, 2);
                  } else {
                    $aktual_2 = ($data_bulan_ker[2] / $data_bulan_tbo[2]) * 100;
                  }
                  if ($data_bulan_ker[3] == 0 || $data_bulan_tbo[3] == 0) {
                    $aktual_3 = number_format(0, 2);
                  } else {
                    $aktual_3 = ($data_bulan_ker[3] / $data_bulan_tbo[3]) * 100;
                  }


                  $data_bulan_ker2 = get_sum_b4_mill_avg($bg1, $bg2, $bg3, $bg4, $tbl_ker2_bln, $pu);
                  $data_bulan_tbo2 = get_sum_b4_mill_avg($bg1, $bg2, $bg3, $bg4, $tbl_tbo2_bln, $pu);
                  if ($data_bulan_ker2[0] == 0 || $data_bulan_tbo2[0] ==  0) {
                    $aktual2_0 = number_format(0, 2);
                  } else {
                    $aktual2_0 = ($data_bulan_ker2[0] / $data_bulan_tbo2[0]) * 100;
                  }
                  if ($data_bulan_ker2[1] == 0 || $data_bulan_tbo2[1] == 0) {
                    $aktual2_1 = number_format(0, 2);
                  } else {
                    $aktual2_1 = ($data_bulan_ker2[1] / $data_bulan_tbo2[1]) * 100;
                  }
                  if ($data_bulan_ker2[2] == 0 || $data_bulan_tbo2[2] == 0) {
                    $aktual2_2 = number_format(0, 2);
                  } else {
                    $aktual2_2 = ($data_bulan_ker2[2] / $data_bulan_tbo2[2]) * 100;
                  }
                  if ($data_bulan_ker2[3] == 0 || $data_bulan_tbo2[3] == 0) {
                    $aktual2_3 = number_format(0, 2);
                  } else {
                    $aktual2_3 = ($data_bulan_ker2[3] / $data_bulan_tbo2[3]) * 100;
                  }



                  if ($aktual_0 == number_format(0, 2) || $aktual2_0 == number_format(0, 2)) {
                    $x0 = 0;
                  } else {
                    $x0 = (($aktual_0 - $aktual2_0) / $aktual2_0) * 100;
                  }
                  if ($aktual_1 == number_format(0, 2) || $aktual2_1 == number_format(0, 2)) {
                    $x1 = 0;
                  } else {
                    $x1 = (($aktual_1 - $aktual2_1) / $aktual2_1) * 100;
                  }
                  if ($aktual_2 == number_format(0, 2) || $aktual2_2 == number_format(0, 2)) {
                    $x2 = 0;
                  } else {
                    $x2 = (($aktual_2 - $aktual2_2) / $aktual2_2) * 100;
                  }
                  if ($aktual_3 == number_format(0, 2) || $aktual2_3 == number_format(0, 2)) {
                    $x3 = 0;
                  } else {
                    $x3 = (($aktual_3 - $aktual2_3) / $aktual2_3) * 100;
                  }

                  $data_bulan = [
                    number_format($x0, 2, ',', '.'),
                    number_format($x1, 2, ',', '.'),
                    number_format($x2, 2, ',', '.'),
                    number_format($x3, 2, ',', '.'),
                  ];
                  $ker_hi = get_sum_hi_mill($ptg1, $tbl_ker1, $pu);
                  $tbo_hi = get_sum_hi_mill($ptg1, $tbl_tbo1, $pu);
                  $ker_hl = get_sum_hi_mill($ptg2, $tbl_ker1, $pu);
                  $tbo_hl = get_sum_hi_mill($ptg2, $tbl_tbo1, $pu);

                  $ker2_hi = get_sum_hi_mill($ptg1, $tbl_ker2, $pu);
                  $tbo2_hi = get_sum_hi_mill($ptg1, $tbl_tbo2, $pu);
                  $ker2_hl = get_sum_hi_mill($ptg2, $tbl_ker2, $pu);
                  $tbo2_hl = get_sum_hi_mill($ptg2, $tbl_tbo2, $pu);

                  if ($ker_hi == 0 or $tbo_hi == 0) {
                    $aktual_ker_hi = 0;
                  } else {
                    $aktual_ker_hi = ($ker_hi / $tbo_hi) * 100;
                  }

                  if ($ker2_hi == 0 or $tbo2_hi == 0) {
                    $aktual_ker2_hi = 0;
                  } else {
                    $aktual_ker2_hi = ($ker2_hi / $tbo2_hi) * 100;
                  }

                  if ($aktual_ker_hi == 0 or $aktual_ker2_hi == 0) {
                    $hi = 0;
                  } else {
                    $hi = (($aktual_ker_hi - $aktual_ker2_hi) / $aktual_ker2_hi) * 100;
                  }


                  if ($ker_hl == 0 or $tbo_hl == 0) {
                    $aktual_ker_hl = 0;
                  } else {
                    $aktual_ker_hl = ($ker_hl / $tbo_hl) * 100;
                  }

                  if ($ker2_hl == 0 or $tbo2_hl == 0) {
                    $aktual_ker2_hl = 0;
                  } else {
                    $aktual_ker2_hl = ($ker2_hl / $tbo2_hl) * 100;
                  }

                  if ($aktual_ker_hl == 0 or $aktual_ker2_hl == 0) {
                    $hl = 0;
                  } else {
                    $hl = (($aktual_ker_hl - $aktual_ker2_hl) / $aktual_ker2_hl) * 100;
                  }


                  $hi_hl = $hi - $hl;

                  $cptisdhi_2023 = get_sum_tsdhi_mill($w0, $tbl_ker1, $pu);
                  $totisdhi_2023 = get_sum_tsdhi_mill($w0, $tbl_tbo1, $pu);
                  if ($cptisdhi_2023 == 0 or $totisdhi_2023 == 0) {
                    $sdhi_2023 = 0;
                  } else {
                    $sdhi_2023 = ($cptisdhi_2023 / $totisdhi_2023) * 100;
                  }

                  $cptisdhi_2022 = get_sum_tsdhi_mill($w0, $tbl_ker2, $pu);
                  $totisdhi_2022 = get_sum_tsdhi_mill($w0, $tbl_tbo2, $pu);
                  if ($cptisdhi_2022 == 0 or $totisdhi_2022 == 0) {
                    $sdhi_2022 = 0;
                  } else {
                    $sdhi_2022 = ($cptisdhi_2022 / $totisdhi_2022) * 100;
                  }

                  if ($sdhi_2023 == 0 or $sdhi_2022 == 0) {
                    $sdhi = 0;
                  } else {
                    $sdhi = (($sdhi_2023 - $sdhi_2022) / $sdhi_2022) * 100;
                  }

                  $kertisdbl = get_sum_sbi_mill($bln1, $tbl_ker1_bln, $pu);
                  $tbotisdbl = get_sum_sbi_mill($bln1, $tbl_tbo1_bln, $pu);
                  if (($kertisdbl + $cptisdhi_2023) == 0 or ($tbotisdbl + $totisdhi_2023) == 0) {
                    $sdbi_2023 = 0;
                  } else {
                    $sdbi_2023 = (($kertisdbl + $cptisdhi_2023) / ($tbotisdbl + $totisdhi_2023)) * 100;
                  }
                  $kertisdbl = get_sum_sbi_mill($bln1, $tbl_ker2_bln, $pu);
                  $tbotisdbl = get_sum_sbi_mill($bln1, $tbl_tbo2_bln, $pu);
                  if (($kertisdbl + $cptisdhi_2022) == 0 or ($tbotisdbl + $totisdhi_2022) == 0) {
                    $sdbi_2022 = 0;
                  } else {
                    $sdbi_2022 = (($kertisdbl + $cptisdhi_2022) / ($tbotisdbl + $totisdhi_2022)) * 100;
                  }

                  if ($sdbi_2023 == 0 or $sdbi_2022 == 0) {
                    $sdbi = 0;
                  } else {
                    $sdbi = (($sdbi_2023 - $sdbi_2022) / $sdbi_2022) * 100;
                  }

                  $data_ker[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'rata2' => number_format($rata2, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                }
              }

              $subject3 = [
                ['type' => '1', 'url' => $url_pengolahan . 'mill_process1', 'subject' => 'TBS Terima', 'sat' => 'Ton'],
                ['type' => '2', 'url' => $url_pengolahan . 'mill_process1', 'subject' => 'TBS Olah', 'sat' => 'Ton'],
                ['type' => '3', 'url' => $url_pengolahan . 'mill_process1', 'subject' => 'Restan Olah', 'sat' => 'Ton'],
                ['type' => '4', 'url' => $url_pengolahan . 'tbl_mill_palmproduct', 'subject' => 'CPO Aktual ' . $thn2, 'sat' => 'Ton'],
                ['type' => '5', 'url' => $url_pengolahan . 'tbl_mill_palmproduct', 'subject' => 'Aktual ' . $thn1, 'sat' => 'Ton'],
                ['type' => '6', 'url' => $url_pengolahan . 'tbl_mill_palmproduct', 'subject' => 'Budget ' . $thn1, 'sat' => 'Ton'],
                ['type' => '7', 'url' => '', 'subject' => 'Pencapaian ', 'sat' => '%'],
                ['type' => '8', 'url' => '', 'subject' => 'Growth ', 'sat' => '%'],
                ['type' => '9', 'url' => $url_pengolahan . 'tbl_mill_palmproduct', 'subject' => 'Kernel Aktual ' . $thn2, 'sat' => 'Ton'],
                ['type' => '10', 'url' => $url_pengolahan . 'tbl_mill_palmproduct', 'subject' => 'Aktual ' . $thn1, 'sat' => 'Ton'],
                ['type' => '11', 'url' => $url_pengolahan . 'tbl_mill_palmproduct', 'subject' => 'Budget ' . $thn1, 'sat' => 'Ton'],
                ['type' => '12', 'url' => '', 'subject' => 'Pencapaian ', 'sat' => '%'],
                ['type' => '13', 'url' => '', 'subject' => 'Growth ', 'sat' => '%']
              ];

              $data_palm = [];
              foreach ($subject3 as $key => $val) {
                $data_palm[$key] = ['type' => $val['type'], 'url' => $val['url'], 'subject' => $val['subject'], 'satuan' => $val['sat']];

                if ($w0 <= 7) {
                  $wa = 1;
                  $wb = 7;
                } else {
                  $wa = $w0 - 6;
                  $wb = $w0;
                }

                $wb2 = $wb - 1;
                for ($ms = $wa; $ms <= $wb; $ms++) {
                  $tg = 'tgl' . $ms;
                  if ($ms == 1) {
                    $m = 1;
                  } else {
                    $m = $ms - 1;
                  }
                  $tg2 = 'tgl' . $m;

                  if ($val['type'] == '1') {
                    $hi = get_sum_hi_mill($tg, $tbl_tbs_terima, $pu);
                    $hl = get_sum_hi_mill($tg2, $tbl_tbs_terima, $pu);
                    $hi_hl = $hi - $hl;
                    $data_palm[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hi_hl' => number_format($hi_hl, 0, ',', '.')];
                  } else if ($val['type'] == '2') {
                    // $hi = 0;
                    $hi = get_sum_hi_mill($tg, $tbl_tbo1, $pu);
                    $hl = get_sum_hi_mill($tg2, $tbl_tbo1, $pu);
                    $hi_hl = $hi - $hl;
                    $data_palm[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hi_hl' => number_format($hi_hl, 0, ',', '.')];
                  } else if ($val['type'] == '3') {
                    $hi = get_sum_hi_mill($tg, $tbl_restan_olah, $pu);
                    $hl = get_sum_hi_mill($tg2, $tbl_restan_olah, $pu);
                    $hi_hl = $hi - $hl;
                    $data_palm[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hi_hl' => number_format($hi_hl, 0, ',', '.')];
                  } else if ($val['type'] == '4') {
                    $hi = get_sum_hi_mill($tg, $tbl_cpo2, $pu);
                    $hl = get_sum_hi_mill($tg2, $tbl_cpo2, $pu);
                    $hi_hl = $hi - $hl;
                    $data_palm[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hi_hl' => number_format($hi_hl, 0, ',', '.')];
                  } else if ($val['type'] == '5') {
                    $hi = get_sum_hi_mill($tg, $tbl_cpo1, $pu);
                    $hl = get_sum_hi_mill($tg2, $tbl_cpo1, $pu);
                    $hi_hl = $hi - $hl;
                    $data_palm[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hi_hl' => number_format($hi_hl, 0, ',', '.')];
                  } else if ($val['type'] == '6') {
                    $hi = get_sum_hi_mill($tg, $tbl_budget_cpo, $pu);
                    $hl = get_sum_hi_mill($tg2, $tbl_budget_cpo, $pu);
                    $hi_hl = $hi - $hl;
                    $data_palm[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hi_hl' => number_format($hi_hl, 0, ',', '.')];
                  } else if ($val['type'] == '7') {
                    $cpo = get_sum_hi_mill($tg, $tbl_cpo1, $pu);
                    $budget_cpo = get_sum_hi_mill($tg, $tbl_budget_cpo, $pu);

                    if ($cpo == 0 || $budget_cpo == 0) {
                      $hi = 0;
                    } else {
                      $hi =  ($cpo / $budget_cpo) * 100;
                    }
                    $data_palm[$key]['data_tgl'][] = ['hi' => number_format($hi, 1, ',', '.')];
                  } else if ($val['type'] == '8') {
                    $hi = get_sum_hi_mill($tg, $tbl_cpo1, $pu);
                    $hi2 = get_sum_hi_mill($tg, $tbl_cpo2, $pu);
                    if ($hi == 0 || $hi2 == 0) {
                      $growth = 0;
                    } else {
                      $growth = (($hi - $hi2) / $hi2) * 100;
                    }

                    $data_palm[$key]['data_tgl'][] = ['hi' => number_format($growth, 1, ',', '.'),];
                  } else if ($val['type'] == '9') {
                    $hi = get_sum_hi_mill($tg, $tbl_ker2, $pu);
                    $hl = get_sum_hi_mill($tg2, $tbl_ker2, $pu);
                    $hi_hl = $hi - $hl;
                    $data_palm[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hi_hl' => number_format($hi_hl, 0, ',', '.')];
                  } else if ($val['type'] == '10') {
                    $hi = get_sum_hi_mill($tg, $tbl_ker1, $pu);
                    $hl = get_sum_hi_mill($tg2, $tbl_ker1, $pu);
                    $hi_hl = $hi - $hl;
                    $data_palm[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hi_hl' => number_format($hi_hl, 0, ',', '.')];
                  } else if ($val['type'] == '11') {
                    $hi = get_sum_hi_mill($tg, $tbl_budget_kernel, $pu);

                    $data_palm[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.')];
                  } else if ($val['type'] == '12') {
                    $ker = get_sum_hi_mill($tg, $tbl_ker1, $pu);
                    $budget_kernel = get_sum_hi_mill($tg, $tbl_budget_kernel, $pu);
                    if ($ker == 0 || $budget_kernel == 0) {
                      $hi = 0;
                    } else {
                      $hi = ($ker / $budget_kernel) * 100;
                    }

                    $ker = get_sum_hi_mill($tg2, $tbl_ker1, $pu);
                    $budget_kernel = get_sum_hi_mill($tg2, $tbl_budget_kernel, $pu);
                    if ($ker == 0 || $budget_kernel == 0) {
                      $hl = 0;
                    } else {
                      $hl = ($ker / $budget_kernel) * 100;
                    }


                    $data_palm[$key]['data_tgl'][] = ['hi' => number_format($hi, 1, ',', '.'), 'hl' => number_format($hl, 1, ',', '.')];
                  } else if ($val['type'] == '13') {
                    $hi = get_sum_hi_mill($tg, $tbl_ker1, $pu);
                    $hi2 = get_sum_hi_mill($tg, $tbl_ker2, $pu);
                    if ($hi == 0 || $hi2 == 0) {
                      $growth = 0;
                    } else {
                      $growth = (($hi - $hi2) / $hi2) * 100;
                    }
                    $data_palm[$key]['data_tgl'][] = ['hi' => number_format($growth, 1, ',', '.'),];
                  }
                }

                if ($val['type'] == '1') {
                  $data_bulan_tbs_terima = get_sum_b4_mill($bg1, $bg2, $bg3, $bg4, $tbl_tbs_terima_bln, $pu);
                  $data_bulan = [
                    number_format($data_bulan_tbs_terima[0], 0, ',', '.'),
                    number_format($data_bulan_tbs_terima[1], 0, ',', '.'),
                    number_format($data_bulan_tbs_terima[2], 0, ',', '.'),
                    number_format($data_bulan_tbs_terima[3], 0, ',', '.'),
                  ];

                  $hi = get_sum_hi_mill($ptg1, $tbl_tbs_terima, $pu);
                  $hl = get_sum_hi_mill($ptg2, $tbl_tbs_terima, $pu);
                  $hi_hl = $hi - $hl;
                  $sdhi = get_sum_tsdhi_mill($w0, $tbl_tbs_terima, $pu);
                  $rata2 = $sdhi / $w0;
                  $sbi = get_sum_sbi_mill($bln1, $tbl_tbs_terima_bln, $pu);
                  $sdbi = $sbi + $sdhi;

                  $data_palm[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'rata2' => number_format($rata2, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } else if ($val['type'] == '2') {
                  $data_bulan_tbs_olah = get_sum_b4_mill($bg1, $bg2, $bg3, $bg4, $tbl_tbo1_bln, $pu);
                  $data_bulan = [
                    number_format($data_bulan_tbs_olah[0], 0, ',', '.'),
                    number_format($data_bulan_tbs_olah[1], 0, ',', '.'),
                    number_format($data_bulan_tbs_olah[2], 0, ',', '.'),
                    number_format($data_bulan_tbs_olah[3], 0, ',', '.'),
                  ];

                  $hi = get_sum_hi_mill($ptg1, $tbl_tbo1, $pu);
                  $hl = get_sum_hi_mill($ptg2, $tbl_tbo1, $pu);
                  $sdhi = get_sum_tsdhi_mill($w0, $tbl_tbo1, $pu);
                  $rata2 = $sdhi / $w0;
                  $sbi = get_sum_sbi_mill($bln1, $tbl_tbo1_bln, $pu);
                  $sdbi = $sbi + $sdhi;
                  $hi_hl = $hi - $hl;
                  $data_palm[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'rata2' => number_format($rata2, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } else if ($val['type'] == '3') {
                  $data_bulan_restan_olah = get_sum_b4_mill($bg1, $bg2, $bg3, $bg4, $tbl_restan_olah_bln, $pu);
                  $data_bulan = [
                    number_format($data_bulan_restan_olah[0], 0, ',', '.'),
                    number_format($data_bulan_restan_olah[1], 0, ',', '.'),
                    number_format($data_bulan_restan_olah[2], 0, ',', '.'),
                    number_format($data_bulan_restan_olah[3], 0, ',', '.'),
                  ];

                  $hi = get_sum_hi_mill($ptg1, $tbl_restan_olah, $pu);
                  $hl = get_sum_hi_mill($ptg2, $tbl_restan_olah, $pu);
                  $sdhi = get_sum_tsdhi_mill($w0, $tbl_restan_olah, $pu);
                  $rata2 = $sdhi / $w0;
                  $sbi = get_sum_sbi_mill($bln1, $tbl_restan_olah_bln, $pu);
                  $sdbi = $sbi + $sdhi;
                  $hi_hl = $hi - $hl;
                  $data_palm[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'rata2' => number_format($rata2, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } else if ($val['type'] == '4') {
                  $data_bulan_cpo = get_sum_b4_mill($bg1, $bg2, $bg3, $bg4, $tbl_cpo_bln2, $pu);
                  $data_bulan = [
                    number_format($data_bulan_cpo[0], 0, ',', '.'),
                    number_format($data_bulan_cpo[1], 0, ',', '.'),
                    number_format($data_bulan_cpo[2], 0, ',', '.'),
                    number_format($data_bulan_cpo[3], 0, ',', '.'),
                  ];
                  $hi = get_sum_hi_mill($ptg1, $tbl_cpo2, $pu);
                  $hl = get_sum_hi_mill($ptg2, $tbl_cpo2, $pu);
                  $sdhi = get_sum_tsdhi_mill($w0, $tbl_cpo2, $pu);
                  $rata2 = $sdhi / $w0;
                  $sbi = get_sum_sbi_mill($bln1, $tbl_cpo_bln2, $pu);
                  $sdbi = $sbi + $sdhi;
                  $hi_hl = $hi - $hl;
                  $data_palm[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'rata2' => number_format($rata2, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } else if ($val['type'] == '5') {
                  $data_bulan_cpo = get_sum_b4_mill($bg1, $bg2, $bg3, $bg4, $tbl_cpo_bln1, $pu);
                  $data_bulan = [
                    number_format($data_bulan_cpo[0], 0, ',', '.'),
                    number_format($data_bulan_cpo[1], 0, ',', '.'),
                    number_format($data_bulan_cpo[2], 0, ',', '.'),
                    number_format($data_bulan_cpo[3], 0, ',', '.'),
                  ];

                  $hi = get_sum_hi_mill($ptg1, $tbl_cpo1, $pu);
                  $hl = get_sum_hi_mill($ptg2, $tbl_cpo1, $pu);
                  $sdhi = get_sum_tsdhi_mill($w0, $tbl_cpo1, $pu);
                  $rata2 = $sdhi / $w0;
                  $sbi = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $pu);
                  $sdbi = $sbi + $sdhi;
                  $hi_hl = $hi - $hl;
                  $data_palm[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'rata2' => number_format($rata2, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } else if ($val['type'] == '6') {
                  $data_bulan_budget = get_sum_b4_mill($bg1, $bg2, $bg3, $bg4, $tbl_budget_cpo_bln, $pu);
                  $data_bulan = [
                    number_format($data_bulan_budget[0], 0, ',', '.'),
                    number_format($data_bulan_budget[1], 0, ',', '.'),
                    number_format($data_bulan_budget[2], 0, ',', '.'),
                    number_format($data_bulan_budget[3], 0, ',', '.'),
                  ];

                  $hi = get_sum_hi_mill($ptg1, $tbl_budget_cpo, $pu);
                  $hl = get_sum_hi_mill($ptg2, $tbl_budget_cpo, $pu);
                  $sdhi = get_sum_tsdhi_mill($w0, $tbl_budget_cpo, $pu);
                  $sbi = get_sum_sbi_mill($bln1, $tbl_budget_cpo_bln, $pu);
                  $sdbi = $sbi + $sdhi;
                  $hi_hl = $hi - $hl;
                  $data_palm[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } else if ($val['type'] == '7') {

                  $data_bulan_cpo = get_sum_b4_mill($bg1, $bg2, $bg3, $bg4, $tbl_cpo_bln1, $pu);
                  $data_bulan_budget = get_sum_b4_mill($bg1, $bg2, $bg3, $bg4, $tbl_budget_cpo_bln, $pu);
                  if ($data_bulan_cpo[0] == 0 || $data_bulan_budget[0] == 0) {
                    $x0 = 0;
                  } else {
                    $x0 = ($data_bulan_cpo[0] / $data_bulan_budget[0]) * 100;
                  }
                  if ($data_bulan_cpo[1] == 0 || $data_bulan_budget[1] == 0) {
                    $x1 = 0;
                  } else {
                    $x1 = ($data_bulan_cpo[1] / $data_bulan_budget[1]) * 100;
                  }
                  if ($data_bulan_cpo[2] == 0 || $data_bulan_budget[2] == 0) {
                    $x2 = 0;
                  } else {
                    $x2 = ($data_bulan_cpo[2] / $data_bulan_budget[2]) * 100;
                  }
                  if ($data_bulan_cpo[3] == 0 || $data_bulan_budget[3] == 0) {
                    $x3 = 0;
                  } else {
                    $x3 = ($data_bulan_cpo[3] / $data_bulan_budget[3]) * 100;
                  }

                  $data_bulan = [
                    number_format($x0, 2, ',', '.'),
                    number_format($x1, 2, ',', '.'),
                    number_format($x2, 2, ',', '.'),
                    number_format($x3, 2, ',', '.'),
                  ];

                  $hi_cpo = get_sum_hi_mill($ptg1, $tbl_cpo1, $pu);
                  $hl_cpo = get_sum_hi_mill($ptg2, $tbl_cpo1, $pu);
                  $budget = get_sum_hi_mill($ptg1, $tbl_budget_cpo, $pu);
                  $hi_hl_cpo = $hi_cpo - $hl_cpo;
                  $sdhi_cpo = get_sum_tsdhi_mill($w0, $tbl_cpo1, $pu);
                  $rata2_cpo = $sdhi_cpo / $w0;
                  $rata2 = ($rata2_cpo / $budget) * 100;
                  $hi_hl =  ($hi_hl_cpo / $budget) * 100;
                  $sdhi_cpo = get_sum_tsdhi_mill($w0, $tbl_cpo1, $pu);
                  $sdhi_budget = get_sum_tsdhi_mill($w0, $tbl_budget_cpo, $pu);
                  $sdhi =  ($sdhi_cpo / $sdhi_budget) * 100;
                  $sbi_cpo = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $pu);
                  $sdbi_cpo = $sbi_cpo + $sdhi_cpo;
                  $sbi_budget = get_sum_sbi_mill($bln1, $tbl_budget_cpo_bln, $pu);
                  $sdbi_budget = $sbi_budget + $sdhi_budget;
                  $sdbi = ($sdbi_cpo / $sdbi_budget) * 100;
                  $data_palm[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'rata2' => number_format($rata2, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                } else if ($val['type'] == '8') {
                  $data_bulan_cpo = get_sum_b4_mill($bg1, $bg2, $bg3, $bg4, $tbl_cpo_bln1, $pu);
                  $data_bulan_cpo2 = get_sum_b4_mill($bg1, $bg2, $bg3, $bg4, $tbl_cpo_bln2, $pu);
                  if ($data_bulan_cpo[0] == 0 || $data_bulan_cpo2[0] == 0) {
                    $x0 = 0;
                  } else {
                    $x0 = (($data_bulan_cpo[0] - $data_bulan_cpo2[0]) / $data_bulan_cpo2[0]) * 100;
                  }
                  if ($data_bulan_cpo[1] == 0 || $data_bulan_cpo2[1] == 0) {
                    $x1 = 0;
                  } else {
                    $x1 = (($data_bulan_cpo[1] - $data_bulan_cpo2[1]) / $data_bulan_cpo2[1]) * 100;
                  }
                  if ($data_bulan_cpo[2] == 0 || $data_bulan_cpo2[2] == 0) {
                    $x2 = 0;
                  } else {
                    $x2 = (($data_bulan_cpo[2] - $data_bulan_cpo2[2]) / $data_bulan_cpo2[2]) * 100;
                  }
                  if ($data_bulan_cpo[3] == 0 || $data_bulan_cpo2[3] == 0) {
                    $x3 = 0;
                  } else {
                    $x3 = (($data_bulan_cpo[3] - $data_bulan_cpo2[3]) / $data_bulan_cpo2[3]) * 100;
                  }
                  $data_bulan = [
                    number_format($x0, 2, ',', '.'),
                    number_format($x1, 2, ',', '.'),
                    number_format($x2, 2, ',', '.'),
                    number_format($x3, 2, ',', '.'),
                  ];

                  $sbi_cpo1 = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $pu);
                  $sdhi_cpo1 = get_sum_tsdhi_mill($w0, $tbl_cpo1, $pu);
                  $sbi1 = $sbi_cpo1 + $sdhi_cpo1;

                  $sbi_cpo2 = get_sum_sbi_mill($bln1, $tbl_cpo_bln2, $pu);
                  $sdhi_cpo2 = get_sum_tsdhi_mill($w0, $tbl_cpo2, $pu);
                  $sbi2 = $sbi_cpo2 + $sdhi_cpo2;
                  if ($sdhi_cpo1 == 0 || $sdhi_cpo2 == 0) {
                    $sdhi = 0;
                  } else {
                    $sdhi = (($sdhi_cpo1 - $sdhi_cpo2) / $sdhi_cpo2) * 100;
                  }
                  if ($sbi1 == 0 || $sbi2 == 0) {
                    $sdbi = 0;
                  } else {
                    $sdbi = (($sbi1 - $sbi2) / $sbi2) * 100;
                  }

                  $ac1_hi = get_sum_hi_mill($ptg1, $tbl_cpo1, $pu);
                  $ac1_hl = get_sum_hi_mill($ptg2, $tbl_cpo1, $pu);
                  $ac1_hihl = $ac1_hi - $ac1_hl;
                  $ac2_hi = get_sum_hi_mill($ptg1, $tbl_cpo2, $pu);
                  $ac2_hl = get_sum_hi_mill($ptg2, $tbl_cpo2, $pu);
                  $ac2_hihl = $ac2_hi - $ac2_hl;
                  if ($ac1_hihl == 0 || $ac2_hihl == 0) {
                    $hi_hl = 0;
                  } else {
                    $hi_hl = (($ac1_hihl - $ac2_hihl) / $ac2_hihl) * 100;
                  }

                  $data_palm[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                } else if ($val['type'] == '9') {
                  $data_bulan_kernel = get_sum_b4_mill($bg1, $bg2, $bg3, $bg4, $tbl_ker2_bln, $pu);
                  $data_bulan = [
                    number_format($data_bulan_kernel[0], 0, ',', '.'),
                    number_format($data_bulan_kernel[1], 0, ',', '.'),
                    number_format($data_bulan_kernel[2], 0, ',', '.'),
                    number_format($data_bulan_kernel[3], 0, ',', '.'),
                  ];
                  $hi = get_sum_hi_mill($ptg1, $tbl_ker2, $pu);
                  $hl = get_sum_hi_mill($ptg2, $tbl_ker2, $pu);
                  $sdhi = get_sum_tsdhi_mill($w0, $tbl_ker2, $pu);
                  $rata2 = $sdhi / $w0;
                  $sbi = get_sum_sbi_mill($bln1, $tbl_ker2_bln, $pu);
                  $sdbi = $sbi + $sdhi;
                  $hi_hl = $hi - $hl;
                  $data_palm[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'rata2' => number_format($rata2, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } else if ($val['type'] == '10') {
                  $data_bulan_kernel = get_sum_b4_mill($bg1, $bg2, $bg3, $bg4, $tbl_ker1_bln, $pu);
                  $data_bulan = [
                    number_format($data_bulan_kernel[0], 0, ',', '.'),
                    number_format($data_bulan_kernel[1], 0, ',', '.'),
                    number_format($data_bulan_kernel[2], 0, ',', '.'),
                    number_format($data_bulan_kernel[3], 0, ',', '.'),
                  ];
                  $hi = get_sum_hi_mill($ptg1, $tbl_ker1, $pu);
                  $hl = get_sum_hi_mill($ptg2, $tbl_ker1, $pu);
                  $sdhi = get_sum_tsdhi_mill($w0, $tbl_ker1, $pu);
                  $rata2 = $sdhi / $w0;
                  $sbi = get_sum_sbi_mill($bln1, $tbl_ker1_bln, $pu);
                  $sdbi = $sbi + $sdhi;
                  $hi_hl = $hi - $hl;
                  $data_palm[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'rata2' => number_format($rata2, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } else if ($val['type'] == '11') {
                  $data_bulan_budget = get_sum_b4_mill($bg1, $bg2, $bg3, $bg4, $tbl_budget_kernel_bln, $pu);
                  $data_bulan = [
                    number_format($data_bulan_budget[0], 0, ',', '.'),
                    number_format($data_bulan_budget[1], 0, ',', '.'),
                    number_format($data_bulan_budget[2], 0, ',', '.'),
                    number_format($data_bulan_budget[3], 0, ',', '.'),
                  ];
                  $hi = get_sum_hi_mill($ptg1, $tbl_budget_kernel, $pu);
                  $hl = get_sum_hi_mill($ptg2, $tbl_budget_kernel, $pu);
                  $sdhi = get_sum_tsdhi_mill($w0, $tbl_budget_kernel, $pu);
                  $sbi = get_sum_sbi_mill($bln1, $tbl_budget_kernel_bln, $pu);
                  $sdbi = $sbi + $sdhi;
                  $rata2 = $sdhi / $w0;

                  $hi_hl = $hi - $hl;
                  $data_palm[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } else if ($val['type'] == '12') {
                  $data_bulan_cpo = get_sum_b4_mill($bg1, $bg2, $bg3, $bg4, $tbl_ker1_bln, $pu);
                  $data_bulan_budget = get_sum_b4_mill($bg1, $bg2, $bg3, $bg4, $tbl_budget_kernel_bln, $pu);
                  if ($data_bulan_cpo[0] == 0 || $data_bulan_budget[0] == 0) {
                    $x0 = 0;
                  } else {
                    $x0 = ($data_bulan_cpo[0] / $data_bulan_budget[0]) * 100;
                  }
                  if ($data_bulan_cpo[1] == 0 || $data_bulan_budget[1] == 0) {
                    $x1 = 0;
                  } else {
                    $x1 = ($data_bulan_cpo[1] / $data_bulan_budget[1]) * 100;
                  }
                  if ($data_bulan_cpo[2] == 0 || $data_bulan_budget[2] == 0) {
                    $x2 = 0;
                  } else {
                    $x2 = ($data_bulan_cpo[2] / $data_bulan_budget[2]) * 100;
                  }
                  if ($data_bulan_cpo[3] == 0 || $data_bulan_budget[3] == 0) {
                    $x3 = 0;
                  } else {
                    $x3 = ($data_bulan_cpo[3] / $data_bulan_budget[3]) * 100;
                  }

                  $data_bulan = [
                    number_format($x0, 2, ',', '.'),
                    number_format($x1, 2, ',', '.'),
                    number_format($x2, 2, ',', '.'),
                    number_format($x3, 2, ',', '.'),
                  ];

                  $hi_kernel = get_sum_hi_mill($ptg1, $tbl_ker1, $pu);
                  $hl_kernel = get_sum_hi_mill($ptg2, $tbl_ker1, $pu);
                  $budget = get_sum_hi_mill($ptg1, $tbl_budget_kernel, $pu);
                  $hi_hl_kernel = $hi_kernel - $hl_kernel;
                  $sdhi_kernel = get_sum_tsdhi_mill($w0, $tbl_ker1, $pu);
                  $rata2_kernel = $sdhi_kernel / $w0;
                  $rata2 = ($rata2_kernel / $budget) * 100;
                  $hi_hl =  ($hi_hl_kernel / $budget) * 100;
                  $sdhi_kernel = get_sum_tsdhi_mill($w0, $tbl_ker1, $pu);
                  $sdhi_budget = get_sum_tsdhi_mill($w0, $tbl_budget_kernel, $pu);
                  $sdhi =  ($sdhi_kernel / $sdhi_budget) * 100;
                  $sbi_kernel = get_sum_sbi_mill($bln1, $tbl_ker1_bln, $pu);
                  $sdbi_kernel = $sbi_kernel + $sdhi_kernel;
                  $sbi_budget = get_sum_sbi_mill($bln1, $tbl_budget_kernel_bln, $pu);
                  $sdbi_budget = $sbi_budget + $sdhi_budget;
                  $sdbi = ($sdbi_kernel / $sdbi_budget) * 100;
                  $data_palm[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'rata2' => number_format($rata2, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                } else if ($val['type'] == '13') {
                  $data_bulan_kernel = get_sum_b4_mill($bg1, $bg2, $bg3, $bg4, $tbl_ker1_bln, $pu);
                  $data_bulan_kernel2 = get_sum_b4_mill($bg1, $bg2, $bg3, $bg4, $tbl_ker2_bln, $pu);
                  if ($data_bulan_kernel[0] == 0 || $data_bulan_kernel2[0] == 0) {
                    $x0 = 0;
                  } else {
                    $x0 = (($data_bulan_kernel[0] - $data_bulan_kernel2[0]) / $data_bulan_kernel2[0]) * 100;
                  }
                  if ($data_bulan_kernel[1] == 0 || $data_bulan_kernel2[1] == 0) {
                    $x1 = 0;
                  } else {
                    $x1 = (($data_bulan_kernel[1] - $data_bulan_kernel2[1]) / $data_bulan_kernel2[1]) * 100;
                  }
                  if ($data_bulan_kernel[2] == 0 || $data_bulan_kernel2[2] == 0) {
                    $x2 = 0;
                  } else {
                    $x2 = (($data_bulan_kernel[2] - $data_bulan_kernel2[2]) / $data_bulan_kernel2[2]) * 100;
                  }
                  if ($data_bulan_kernel[3] == 0 || $data_bulan_kernel2[3] == 0) {
                    $x3 = 0;
                  } else {
                    $x3 = (($data_bulan_kernel[3] - $data_bulan_kernel2[3]) / $data_bulan_kernel2[3]) * 100;
                  }
                  $data_bulan = [
                    number_format($x0, 2, ',', '.'),
                    number_format($x1, 2, ',', '.'),
                    number_format($x2, 2, ',', '.'),
                    number_format($x3, 2, ',', '.'),
                  ];


                  $sbi_kernel1 = get_sum_sbi_mill($bln1, $tbl_ker1_bln, $pu);
                  $sdhi_kernel1 = get_sum_tsdhi_mill($w0, $tbl_ker1, $pu);
                  $sbi1 = $sbi_kernel1 + $sdhi_kernel1;

                  $sbi_kernel2 = get_sum_sbi_mill($bln1, $tbl_ker2_bln, $pu);
                  $sdhi_kernel2 = get_sum_tsdhi_mill($w0, $tbl_ker2, $pu);
                  $sbi2 = $sbi_kernel2 + $sdhi_kernel2;
                  if ($sdhi_kernel1 == 0 || $sdhi_kernel2 == 0) {
                    $sdhi = 0;
                  } else {
                    $sdhi = (($sdhi_kernel1 - $sdhi_kernel2) / $sdhi_kernel2) * 100;
                  }
                  if ($sbi1 == 0 || $sbi2 == 0) {
                    $sdbi = 0;
                  } else {
                    $sdbi = (($sbi1 - $sbi2) / $sbi2) * 100;
                  }

                  $kernel1_hi = get_sum_hi_mill($ptg1, $tbl_ker1, $pu);
                  $kernel1_hl = get_sum_hi_mill($ptg2, $tbl_ker1, $pu);
                  $kernel1_hihl = $kernel1_hi - $kernel1_hl;
                  $kernel2_hi = get_sum_hi_mill($ptg1, $tbl_ker2, $pu);
                  $kernel2_hl = get_sum_hi_mill($ptg2, $tbl_ker2, $pu);
                  $kernel2_hihl = $kernel2_hi - $kernel2_hl;
                  if ($kernel1_hihl == 0 || $kernel2_hihl == 0) {
                    $hi_hl = 0;
                  } else {
                    $hi_hl = (($kernel1_hihl - $kernel2_hihl) / $kernel2_hihl) * 100;
                  }

                  $data_palm[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                }
              }

              $subject4 = [
                ['type' => '1', 'url' => $url_pengolahan . 'tbl_mill_process', 'subject' => 'Throughput', 'sat' => 'Tph'],
                ['type' => '2', 'url' => $url_pengolahan . 'tbl_mill_process', 'subject' => 'Utilitas', 'sat' => '%'],
                ['type' => '3', 'url' => $url_pengolahan . 'tbl_mill_ffa', 'subject' => 'FFA Produksi', 'sat' => '%'],
                ['type' => '4', 'url' => $url_pengolahan . 'tbl_mill_cpolosess', 'subject' => 'Oil Losses', 'sat' => '%'],
                ['type' => '5', 'url' => $url_pengolahan . 'tbl_mill_kerlosess', 'subject' => 'Kernel Losses', 'sat' => '%'],
              ];


              $stot = stot2($rg2, $pu);

              if (substr($pu, 0, 3) == 'BGA' or substr($pu, 0, 3) == 'REG' or substr($pu, 0, 3) == 'Are' or substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
                $hrt = hol_mill($pu);
              } else {
                $hrt = 1;
              }
              $tpht = get_esum_bgt_mill($bgt, $pu);
              $data_mill = [];
              foreach ($subject4 as $key => $val) {
                $data_mill[$key] = ['type' => $val['type'], 'url' => $val['url'], 'subject' => $val['subject'], 'satuan' => $val['sat']];

                if ($w0 <= 7) {
                  $wa = 1;
                  $wb = 7;
                } else {
                  $wa = $w0 - 6;
                  $wb = $w0;
                }
                for ($ms = $wa; $ms <= $wb; $ms++) {
                  $tg = 'tgl' . $ms;
                  if ($ms == 1) {
                    $m = 1;
                  } else {
                    $m = $ms - 1;
                  }
                  $tg2 = 'tgl' . $m;



                  if ($val['type'] == '1') {
                    $hi = 0;
                    $hl = 0;
                    foreach ($stot as $atot) {
                      $mill = $atot['nama_region'];
                      $th = get_esum_hi_mill($tg, $tbl_throughput, $mill);
                      $th2 = get_esum_hi_mill($tg2, $tbl_throughput, $mill);
                      $hi += $th;
                      $hl += $th2;
                    }
                    if ($hi == 0) {
                      $hi = 0;
                    } else {
                      $hi = $hi;
                    }
                    if ($hl == 0) {
                      $hl = 0;
                    } else {
                      $hl = $hl;
                    }
                    $hi_hl = $hi - $hl;
                    $data_mill[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.'), 'hi_hl' => number_format($hi_hl, 2, ',', '.')];
                  } else if ($val['type'] == '2') {
                    $hi = get_esum_hi_mill_avg($tg, $tbl_utilitas, $pu);
                    $hl = get_esum_hi_mill_avg($tg2, $tbl_utilitas, $pu);

                    $hi_hl = $hi - $hl;
                    $data_mill[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.'), 'hi_hl' => number_format($hi_hl, 2, ',', '.')];
                  } else if ($val['type'] == '3') {
                    $length = count($stot) - 1;
                    $x1 = 0;
                    $xx1 = 0;
                    foreach ($stot as $long => $atot) {
                      $mill = $atot['nama_region'];
                      $cposd = get_sum_tsdhi_mill($w0, $tbl_cpo1, $mill);
                      $cposl = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $mill);

                      $a = get_sum_hi_mill($tg, $tbl_ffa, $mill);
                      $x1 += ($cposd + $cposl) * $a;
                      $a2 = get_sum_hi_mill($tg2, $tbl_ffa, $mill);
                      $xx1 += ($cposd + $cposl) * $a2;
                    }
                    $cposd = get_sum_tsdhi_mill($w0, $tbl_cpo1, $pu);
                    $cposl = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $pu);

                    $cpsumb = $cposd + $cposl;

                    if ($x1 == 0 || $cpsumb == 0) {
                      $hi = 0;
                    } else {
                      $hi = $x1 / $cpsumb;
                    }
                    if ($xx1 == 0 || $cpsumb == 0) {
                      $hl = 0;
                    } else {
                      $hl = $xx1 / $cpsumb;
                    }
                    $hi_hl = $hi - $hl;
                    $data_mill[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.'), 'hi_hl' => number_format($hi_hl, 2, ',', '.')];
                  } else if ($val['type'] == '4') {

                    $hi = get_esum_hi_mill_avg($tg, $tbl_oil_loses, $pu);
                    $hl = get_esum_hi_mill_avg($tg2, $tbl_oil_loses, $pu);

                    $hi_hl = $hi - $hl;
                    $data_mill[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.'), 'hi_hl' => number_format($hi_hl, 2, ',', '.')];
                  } else if ($val['type'] == '5') {
                    $length = count($stot) - 1;
                    $x3 = 0;
                    $xx3 = 0;
                    foreach ($stot as $long => $atot) {
                      $mill = $atot['nama_region'];
                      $cposd = get_sum_tsdhi_mill($w0, $tbl_cpo1, $mill);
                      $cposl = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $mill);
                      $c = get_sum_hi_mill($tg, $tbl_kernel_loses, $mill);
                      $c2 = get_sum_hi_mill($tg2, $tbl_kernel_loses, $mill);
                      $x3 += ($cposd + $cposl) * $c;
                      $xx3 += ($cposd + $cposl) * $c2;
                    }
                    $cposd = get_sum_tsdhi_mill($w0, $tbl_cpo1, $pu);
                    $cposl = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $pu);

                    $cpsumb = $cposd + $cposl;
                    if ($x3 == 0 || $cpsumb == 0) {
                      $hi = 0;
                    } else {
                      $hi = $x3 / $cpsumb;
                    }
                    if ($xx3 == 0 || $cpsumb == 0) {
                      $hl = 0;
                    } else {
                      $hl = $xx3 / $cpsumb;
                    }



                    $hi_hl = $hi - $hl;
                    $data_mill[$key]['data_tgl'][] = ['hi' => number_format($hi, 2, ',', '.'), 'hi_hl' => number_format($hi_hl, 2, ',', '.')];
                  }
                }

                if ($val['type'] == '1') {

                  $b0 = substr($bg1, 1) + 1;
                  $b1 = substr($bg2, 1) + 1;
                  $b2 = substr($bg3, 1) + 1;
                  $b3 = substr($bg4, 1) + 1;

                  $hi = 0;
                  $hl = 0;
                  $sdhi = 0;
                  $jam_olah_sdbi = 0;
                  $tbs_olah_sdbi = 0;
                  $hasil = 0;
                  $hasil0 = 0;
                  $hasil1 = 0;
                  $hasil2 = 0;
                  $hasil3 = 0;
                  $length = count($stot) - 1;
                  $data_utli = [];
                  foreach ($stot as $k => $atot) {
                    $mill = $atot['nama_region'];
                    $x = get_esum_hi_mill($ptg1, $tbl_throughput, $mill);
                    $y = get_esum_hi_mill($ptg2, $tbl_throughput, $mill);
                    $hi += $x;
                    $hl += $y;
                    $shi = get_esum_hi_mill($ptg1, $tbl_throughput_sdhi, $mill);
                    $sdhi += $shi;

                    $tbs_olah_sdhi = get_sum_tsdhi_mill($w0, $tbl_tbo1, $mill);
                    $tbs_olah_sbi = sum_sbi_mill($bln1, $tbl_tbo1_bln, $mill);
                    $tbs_olah_sdbi += $tbs_olah_sbi + $tbs_olah_sdhi;
                    $jam_olah_sdhi = get_sum_tsdhi_mill($w0, $tbl_jam_olah, $mill);
                    $jam_olah_sbi = sum_sbi_mill($bln1, $tbl_jam_olah_bln, $mill);
                    $jam_olah_sdbi += $jam_olah_sbi + $jam_olah_sdhi;

                    $hasil += pembagian($tbs_olah_sdbi, $jam_olah_sdbi);


                    $x0 = sum_sbi_mill($b0, $tbl_tbo1_bln, $mill);
                    $y0 = sum_sbi_mill($b0, $tbl_jam_olah_bln, $mill);

                    $x1 = sum_sbi_mill($b1, $tbl_tbo1_bln, $mill);
                    $y1 = sum_sbi_mill($b1, $tbl_jam_olah_bln, $mill);

                    $x2 = sum_sbi_mill($b2, $tbl_tbo1_bln, $mill);
                    $y2 = sum_sbi_mill($b2, $tbl_jam_olah_bln, $mill);

                    $x3 = sum_sbi_mill($b3, $tbl_tbo1_bln, $mill);
                    $y3 = sum_sbi_mill($b3, $tbl_jam_olah_bln, $mill);

                    $hasil0 += pembagian($x0, $y0);
                    $hasil1 += pembagian($x1, $y1);
                    $hasil2 += pembagian($x2, $y2);
                    $hasil3 += pembagian($x3, $y3);


                    if ($k == $length) {
                      $sdbi = $hasil;
                      $tph0 = $hasil0;
                      $tph1 = $hasil1;
                      $tph2 = $hasil2;
                      $tph3 = $hasil3;
                    }
                  }
                  $data_bulan = [
                    number_format($tph0, 0, ',', '.'),
                    number_format($tph1, 0, ',', '.'),
                    number_format($tph2, 0, ',', '.'),
                    number_format($tph3, 0, ',', '.'),
                  ];
                  // $sdbi = ($tbs_sbi / $jam_sbi);
                  $hi_hl = $hi - $hl;
                  $data_mill[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($sdhi, 0, ',', '.'), 'sdbi' => number_format($sdbi, 0, ',', '.')];
                } else if ($val['type'] == '2') {
                  if (substr($pu, 0, 3) == 'BGA' or substr($pu, 0, 3) == 'REG' or substr($pu, 0, 3) == 'Are' or substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
                    $hrt = hol_mill($pu);
                  } else {
                    $hrt = 1;
                  }
                  $tpht = get_sum_bgt_mill($bgt, $pu);

                  $data_bulan_hrol = get_sum_b4_mill_avg($bg1, $bg2, $bg3, $bg4, $tbl_hrol_bln, $pu);
                  $tbs_olah_bi = get_sum_b4_mill_avg($bg1, $bg2, $bg3, $bg4, $tbl_tbo1_bln, $pu);

                  if ($tbs_olah_bi[0] == 0 || $data_bulan_hrol[0] == 0 || $hrt == 0 || $tpht == 0) {
                    $x0 = 0;
                  } else {
                    $x0 = ($tbs_olah_bi[0] / (20 * ($data_bulan_hrol[0] / $hrt) * $tpht)) * 100;
                  }
                  if ($tbs_olah_bi[1] == 0 || $data_bulan_hrol[1] == 0 || $hrt == 0 || $tpht == 0) {
                    $x1 = 0;
                  } else {
                    $x1 = ($tbs_olah_bi[1] / (20 * ($data_bulan_hrol[1] / $hrt) * $tpht)) * 100;
                  }
                  if ($tbs_olah_bi[2] == 0 || $data_bulan_hrol[2] == 0 || $hrt == 0 || $tpht == 0) {
                    $x2 = 0;
                  } else {
                    $x2 = ($tbs_olah_bi[2] / (20 * ($data_bulan_hrol[2] / $hrt) * $tpht)) * 100;
                  }
                  if ($tbs_olah_bi[3] == 0 || $data_bulan_hrol[3] == 0 || $hrt == 0 || $tpht == 0) {
                    $x3 = 0;
                  } else {
                    $x3 = ($tbs_olah_bi[3] / (20 * ($data_bulan_hrol[3] / $hrt) * $tpht)) * 100;
                  }

                  $data_bulan = [
                    number_format($x0, 2, ',', '.'),
                    number_format($x1, 2, ',', '.'),
                    number_format($x2, 2, ',', '.'),
                    number_format($x3, 2, ',', '.'),
                  ];


                  $tbs_olah_sdhi = get_sum_tsdhi_mill($w0, $tbl_tbo1, $pu);
                  $tbs_olah_sbi = get_sum_sbi_mill($bln1, $tbl_tbo1_bln, $pu);
                  $tbs_olah_sdbi = $tbs_olah_sbi + $tbs_olah_sdhi;

                  $hrl = get_sum_tsdhi_mill($w0, $tbl_hrol, $pu);
                  $hrl_bln = get_sum_sbi_mill($bln1, $tbl_hrol_bln, $pu);
                  $hrol = $hrl_bln + $hrl;
                  $hrol_sdbi = $hrol / $hrt;
                  if ($tbs_olah_sdbi == 0 || $hrol_sdbi == 0 || $tpht == 0) {
                    $sdbi = 0;
                  } else {
                    $sdbi = ($tbs_olah_sdbi / (20 * $hrol_sdbi * $tpht)) * 100;
                  }

                  $hi = get_esum_hi_mill($ptg1, $tbl_utilitas, $pu);
                  $hl = get_esum_hi_mill($ptg2, $tbl_utilitas, $pu);
                  $hi_hl = $hi - $hl;
                  $sdhi = get_esum_hi_mill_avg($ptg1, $tbl_utilitas_sdhi, $pu);
                  if ($sdhi == 0) {
                    $sdhi = 0;
                  } else {
                    $sdhi = $sdhi;
                  }
                  $data_mill[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'rata2' => '', 'sdhi' => number_format($sdhi, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                } else if ($val['type'] == '3') {
                  // $ffa0 = (cpo_harian / (cpo_harian * ffa_harian)) * 100;
                  for ($i = $bln_awal; $i <= $bln_akhir; $i++) {
                    if ($i != $bln1) {
                      $tanggal_terakhir = date('t', strtotime(date("Y") . '-' . $i . '-01'));
                      $data_hi = 0;
                      for ($j = 1; $j <= $tanggal_terakhir; $j++) {
                        $x = 'tgl' . $j;
                        $x1 = 0;
                        foreach ($stot as $long => $atot) {
                          $mill = $atot['nama_region'];
                          $cpo_harian = get_sum_hi_mill_akhir($x, $i, $cpo_bln, $mill);
                          $a = get_sum_hi_mill_akhir($x, $i, $tbl_ffa_bln, $mill);
                          $x1 += $cpo_harian * $a;
                        }
                        $cposd = get_sum_tsdhi_mill_akhir($tanggal_terakhir, $i, $cpo_bln, $pu);
                        if ($x1 != 0 || $cposd != 0) {
                          $data_hi += $x1 / $cposd;
                        }
                      }
                    } else {
                      $data_hi = 0;
                    }

                    $data[] = $data_hi;
                  }
                  $data_bulan = [
                    number_format($data[0], 2, ',', '.'),
                    number_format($data[1], 2, ',', '.'),
                    number_format($data[2], 2, ',', '.'),
                    number_format($data[3], 2, ',', '.'),
                  ];

                  $hi = 0;
                  $hl = 0;
                  $x1 = 0;
                  $x2 = 0;
                  foreach ($stot as $long => $atot) {
                    $mill = $atot['nama_region'];
                    $cposd = get_sum_tsdhi_mill($w0, $tbl_cpo1, $mill);
                    $cposl = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $mill);
                    $a1 = get_sum_hi_mill($ptg1, $tbl_ffa, $mill);
                    $a2 = get_sum_hi_mill($ptg2, $tbl_ffa, $mill);
                    $hi += ($cposd + $cposl) * $a1;
                    $hl += ($cposd + $cposl) * $a2;

                    $a = get_sum_hi_mill($ptg1, $tbl_ffa_sdhi, $mill);
                    $x1 += ($cposd + $cposl) * $a;
                    $ab = get_sum_hi_mill($ptg1, $tbl_ffa_sbi, $mill);
                    $x2 += ($cposd + $cposl) * $ab;
                  }
                  $cposd = get_sum_tsdhi_mill($w0, $tbl_cpo1, $pu);
                  $cposl = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $pu);

                  $cpsumb = $cposd + $cposl;
                  $hi = $hi / $cpsumb;
                  $hl = $hl / $cpsumb;
                  if ($x1 == 0 || $cpsumb == 0) {
                    $sdhi = 0;
                  } else {
                    $sdhi = $x1 / $cpsumb;
                  }
                  if ($x2 == 0 || $cpsumb == 0) {
                    $sdbi = 0;
                  } else {
                    $sdbi = $x2 / $cpsumb;
                  }


                  $hi_hl = number_format($hi, 2) - number_format($hl, 2);
                  $data_mill[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'rata2' => number_format($rata2, 2, ',', '.'), 'sdhi' => number_format($sdhi, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                } else if ($val['type'] == '4') {
                  for ($i = $bln_awal; $i <= $bln_akhir; $i++) {
                    if ($i != $bln1) {
                      $tanggal_terakhir = date('t', strtotime(date("Y") . '-' . $i . '-01'));
                      $data_oil = 0;
                      for ($j = 1; $j <= $tanggal_terakhir; $j++) {
                        $x = 'tgl' . $j;
                        $oil_harian = 0;
                        foreach ($stot as $long => $atot) {
                          $mill = $atot['nama_region'];
                          $cpo_harian = get_sum_hi_mill_akhir($x, $i, $cpo_bln, $mill);
                          $a = get_sum_hi_mill_akhir($x, $i, $tbl_oil_loses_bln, $mill);
                          $oil_harian += $cpo_harian * $a;
                        }
                        $total_cpo = get_sum_tsdhi_mill_akhir($tanggal_terakhir, $i, $cpo_bln, $pu);
                        if ($oil_harian != 0 || $total_cpo != 0) {
                          $data_oil += $oil_harian / $total_cpo;
                        }
                      }
                    } else {
                      $data_oil = 0;
                    }
                    $oil_loses[] = $data_oil;
                  }

                  $data_bulan = [
                    number_format($oil_loses[0], 2, ',', '.'),
                    number_format($oil_loses[1], 2, ',', '.'),
                    number_format($oil_loses[2], 2, ',', '.'),
                    number_format($oil_loses[3], 2, ',', '.'),
                  ];

                  $sdhi = get_esum_hi_mill_avg($ptg1, $tbl_oil_loses_sdhi, $pu);
                  $sdbi = get_esum_hi_mill_avg($ptg1, $tbl_oil_loses_sdbi, $pu);

                  $hi = get_esum_hi_mill_avg($ptg1, $tbl_oil_loses, $pu);
                  $hl = get_esum_hi_mill_avg($ptg2, $tbl_oil_loses, $pu);
                  $hi_hl = $hi - $hl;
                  $data_mill[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'rata2' => '', 'sdhi' => number_format($sdhi, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                } elseif ($val['type'] == '5') {
                  for ($i = $bln_awal; $i <= $bln_akhir; $i++) {
                    if ($i != $bln1) {
                      $tanggal_terakhir = date('t', strtotime(date("Y") . '-' . $i . '-01'));
                      $data_kernel = 0;
                      for ($j = 1; $j <= $tanggal_terakhir; $j++) {
                        $x = 'tgl' . $j;
                        $kernel_harian = 0;
                        foreach ($stot as $long => $atot) {
                          $mill = $atot['nama_region'];
                          $krnl_harian = get_sum_hi_mill_akhir($x, $i, $kernel_bln, $mill);
                          $a = get_sum_hi_mill_akhir($x, $i, $tbl_kernel_loses_bln, $mill);
                          $kernel_harian += $krnl_harian * $a;
                        }
                        $total_kernel = get_sum_tsdhi_mill_akhir($tanggal_terakhir, $i, $kernel_bln, $pu);
                        if ($kernel_harian != 0 || $total_kernel != 0) {
                          $data_kernel += $kernel_harian / $total_kernel;
                        }
                      }
                    } else {
                      $data_kernel = 0;
                    }
                    $kernel_loses[] = $data_kernel;
                  }

                  $data_bulan = [
                    number_format($kernel_loses[0], 2, ',', '.'),
                    number_format($kernel_loses[1], 2, ',', '.'),
                    number_format($kernel_loses[2], 2, ',', '.'),
                    number_format($kernel_loses[3], 2, ',', '.'),
                  ];


                  $length = count($stot) - 1;
                  $hi = 0;
                  $hl = 0;
                  $x1 = 0;
                  $x2 = 0;
                  foreach ($stot as $long => $atot) {
                    $mill = $atot['nama_region'];
                    $cposd = get_sum_tsdhi_mill($w0, $tbl_cpo1, $mill);
                    $cposl = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $mill);
                    $a1 = get_sum_hi_mill($ptg1, $tbl_kernel_loses, $mill);
                    $a2 = get_sum_hi_mill($ptg2, $tbl_kernel_loses, $mill);
                    $hi += ($cposd + $cposl) * $a1;
                    $hl += ($cposd + $cposl) * $a2;

                    $c = get_sum_hi_mill($ptg1, $tbl_kernel_loses_sdhi, $mill);
                    $x1 += ($cposd + $cposl) * $c;
                    $c2 = get_sum_hi_mill($ptg1, $tbl_kernel_loses_sdbi, $mill);
                    $x2 += ($cposd + $cposl) * $c2;
                  }
                  $cposd = get_sum_tsdhi_mill($w0, $tbl_cpo1, $pu);
                  $cposl = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $pu);

                  $cpsumb = $cposd + $cposl;
                  if ($x1 == 0 || $cpsumb == 0) {
                    $sdhi = 0;
                  } else {
                    $sdhi = $x1 / $cpsumb;
                  }
                  if ($x2 == 0 || $cpsumb == 0) {
                    $sdbi = 0;
                  } else {
                    $sdbi = $x2 / $cpsumb;
                  }

                  $hi = $hi / $cpsumb;
                  $hl = $hl / $cpsumb;
                  $hi_hl = number_format($hi, 2) - number_format($hl, 2);
                  $data_mill[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => number_format($hi_hl, 2, ',', '.'), 'rata2' => '', 'sdhi' => number_format($sdhi, 2, ',', '.'), 'sdbi' => number_format($sdbi, 2, ',', '.')];
                }
              }

              $subject5 = [
                ['type' => '1', 'url' => $url_pengolahan . 'tbl_mill_stock', 'subject' => 'Stock CPO', 'sat' => 'Ton'],
                ['type' => '2', 'url' => $url_pengolahan . 'tbl_mill_stock', 'subject' => 'Outspace', 'sat' => 'Ton'],
                ['type' => '3', 'subject' => 'FFA', 'sat' => '%'],
                ['type' => '4', 'url' => $url_pengolahan . 'tbl_mill_stock', 'subject' => 'Stock Kernel', 'sat' => 'Ton'],
                ['type' => '5', 'subject' => 'FFA', 'sat' => '%'],
              ];


              $data_stock = [];
              foreach ($subject5 as $key => $val) {
                $data_stock[$key] = ['type' => $val['type'], 'url' => $val['url'], 'subject' => $val['subject'], 'satuan' => $val['sat']];

                if ($w0 <= 7) {
                  $wa = 1;
                  $wb = 7;
                } else {
                  $wa = $w0 - 6;
                  $wb = $w0;
                }
                for ($ms = $wa; $ms <= $wb; $ms++) {
                  $tg = 'tgl' . $ms;
                  if ($ms == 1) {
                    $m = 1;
                  } else {
                    $m = $ms - 1;
                  }
                  $tg2 = 'tgl' . $m;


                  if ($val['type'] == '1') {
                    $outspace = get_sum_hi_mill($tg, $tbl_cpo_outspace, $pu);
                    $inspace = get_sum_hi_mill($tg, $tbl_cpo_inspace, $pu);
                    $outspace2 = get_sum_hi_mill($tg2, $tbl_cpo_outspace, $pu);
                    $inspace2 = get_sum_hi_mill($tg2, $tbl_cpo_inspace, $pu);
                    $hi = $inspace + $outspace;
                    $hl = $inspace2 + $outspace2;
                    $hi_hl = $hi - $hl;
                    $data_stock[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.',), 'hi_hl' => number_format($hi_hl, 0, ',', '.')];
                  } else if ($val['type'] == '2') {
                    $hi = get_sum_hi_mill($tg, $tbl_cpo_outspace, $pu);
                    $hl = get_sum_hi_mill($tg2, $tbl_cpo_outspace, $pu);
                    $hi_hl = $hi - $hl;
                    $data_stock[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.',), 'hi_hl' => number_format($hi_hl, 0, ',', '.')];
                  } else if ($val['type'] == '3') {
                    $hi = 0;
                    $hi_hl = 0;
                    $data_stock[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.',), 'hi_hl' => number_format($hi_hl, 0, ',', '.')];
                  } else if ($val['type'] == '4') {
                    $hi = get_sum_hi_mill($tg, $tbl_kernel, $pu);
                    $hl = get_sum_hi_mill($tg2, $tbl_kernel, $pu);
                    $hi_hl = $hi - $hl;
                    $data_stock[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.',), 'hi_hl' => number_format($hi_hl, 0, ',', '.')];
                  } else if ($val['type'] == '5') {
                    $hi = 0;
                    $hi_hl = 0;

                    $data_stock[$key]['data_tgl'][] = ['hi' => number_format($hi, 0, ',', '.',), 'hi_hl' => number_format($hi_hl, 0, ',', '.')];
                  }
                }

                if ($val['type'] == '1') {
                  for ($i = $bln_awal; $i <= $bln_akhir; $i++) {
                    $tanggal_terakhir = date('t', strtotime(date("Y") . '-' . $i . '-01'));
                    $x = 'tgl' . $tanggal_terakhir;
                    $outspace = get_sum_hi_mill_akhir($x, $i, $tbl_cpo_outspace_end, $pu);
                    $inspace = get_sum_hi_mill_akhir($x, $i, $tbl_cpo_inspace_end, $pu);
                    $hi_tgl_akhir = $inspace + $outspace;
                    $cpo_tgl_akhir[] = number_format($hi_tgl_akhir, 0, ',', '.');
                  }
                  $outspace = get_sum_hi_mill($ptg1, $tbl_cpo_outspace, $pu);
                  $inspace = get_sum_hi_mill($ptg1, $tbl_cpo_inspace, $pu);
                  $hi = $inspace + $outspace;
                  $outspace = get_sum_hi_mill($ptg2, $tbl_cpo_outspace, $pu);
                  $inspace = get_sum_hi_mill($ptg2, $tbl_cpo_inspace, $pu);
                  $hl = $inspace + $outspace;
                  $hi_hl = $hi - $hl;

                  $data_stock[$key] += ['data_bulan' => $cpo_tgl_akhir, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($hi, 0, ',', '.'), 'sdbi' => number_format($hi, 0, ',', '.')];
                } else if ($val['type'] == '2') {
                  for ($i = $bln_awal; $i <= $bln_akhir; $i++) {
                    $tanggal_terakhir = date('t', strtotime(date("Y") . '-' . $i . '-01'));
                    $x = 'tgl' . $tanggal_terakhir;
                    $hi_tgl_akhir = get_sum_hi_mill_akhir($x, $i, $tbl_cpo_outspace_end, $pu);

                    $outspace_tgl_akhir[] = number_format($hi_tgl_akhir, 0, ',', '.');
                  }
                  $hi = get_sum_hi_mill($ptg1, $tbl_cpo_outspace, $pu);
                  $hl = get_sum_hi_mill($ptg2, $tbl_cpo_outspace, $pu);
                  $hi_hl = $hi - $hl;
                  $data_stock[$key] += ['data_bulan' => $outspace_tgl_akhir, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($hi, 0, ',', '.'), 'sdbi' => number_format($hi, 0, ',', '.')];
                } else if ($val['type'] == '3') {
                  $data_bulan = ['', '', '', ''];
                  $data_stock[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => '', 'sdhi' => $hi, 'sdbi' => ''];
                } else if ($val['type'] == '4') {
                  $hi = get_sum_hi_mill($tg, $tbl_kernel, $pu);
                  for ($i = $bln_awal; $i <= $bln_akhir; $i++) {
                    $tanggal_terakhir = date('t', strtotime(date("Y") . '-' . $i . '-01'));
                    $x = 'tgl' . $tanggal_terakhir;

                    $hi_tgl_akhir = get_sum_hi_mill_akhir($x, $i, $tbl_kernel_end, $pu);
                    // $data_bln = pembagian($hi_tgl_akhir, $bln_akhir);
                    $kernel_tgl_akhir[] = number_format($hi_tgl_akhir, 0, ',', '.');
                  }
                  $hi = get_sum_hi_mill($ptg1, $tbl_kernel, $pu);
                  $hl = get_sum_hi_mill($ptg2, $tbl_kernel, $pu);
                  $hi_hl = $hi - $hl;
                  $sdhi = get_sum_tsdhi_mill($w0, $tbl_cpo_outspace, $pu);
                  $data_stock[$key] += ['data_bulan' => $kernel_tgl_akhir, 'hi_hl' => number_format($hi_hl, 0, ',', '.'), 'sdhi' => number_format($hi, 0, ',', '.'), 'sdbi' => number_format($hi, 0, ',', '.')];
                } else if ($val['type'] == '5') {
                  $data_bulan = ['', '', '', ''];
                  $data_stock[$key] += ['data_bulan' => $data_bulan, 'hi_hl' => '', 'sdhi' => '', 'sdbi' => ''];
                }
              }
              ?>

              <tr class="fw-bold" style="border: 1px solid black">
                <td class="title" colspan="18">OER PERFORMANCE</td>
              </tr>

              <?php
              $sdbi_color = '';
              $text_color_sdbi = '';
              $sdhi_color = '';
              $text_color_sdhi = '';
              foreach ($data_oer as $k => $row) {
                if ($row['type'] == '4' || $row['type'] == '5') {
                  $bg = '#CFF';
                } else {
                  $bg = '';
                }

              ?>
                <tr class="fw-bold">
                  <td class="fw-bold td1"><?= $k + 1 ?></td>
                  <?php
                  if ($row['url'] != '') {
                  ?>
                    <td class="fw-bold td2" style="background-color:<?= $bg ?>">
                      <a target="_blank" href="<?= $row['url'] ?>"><?= $row['subject'] ?>
                      </a>
                    </td>
                  <?php
                  } else {
                  ?>
                    <td class="fw-bold td2" style="background-color:<?= $bg ?>"><?= $row['subject'] ?></td>
                  <?php
                  }
                  ?>
                  <td class="fw-bold td3" style="background-color:<?= $bg ?>"><?= $row['satuan'] ?></td>
                  <?php
                  $color_val = '';
                  $text_color_val = '';
                  foreach ($row['data_bulan'] as $val) {
                    if ($row['type'] == '4') {
                      if ($val == '') {
                        $color_val = $bg;
                        $text_color_val = '';
                      } elseif ($val < 90) {
                        $color_val = 'red';
                        $text_color_val = 'white';
                      } elseif ($val > 99) {
                        $color_val = 'lime';
                        $text_color_val = 'black';
                      } else {
                        $color_val = 'yellow';
                        $text_color_val = 'black';
                      }
                    } elseif ($row['type'] == '5') {
                      if ($val == '') {
                        $color_val = $bg;
                        $text_color_val = '';
                      } elseif ($val < number_format(0, 2, ',', '.')) {
                        $color_val = 'red';
                        $text_color_val = 'white';
                      } elseif ($val > number_format(0, 2, ',', '.')) {
                        $color_val = 'lime';
                        $text_color_val = 'black';
                      }
                    }
                  ?>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $color_val ?>;color:<?= $text_color_val ?>"><?= $val == '0' || $val == '0,00' ? '' : $val ?></td>
                  <?php }
                  $hi_color = '';
                  $text_color_hi = '';
                  $text_color_hi = '';
                  foreach ($row['data_tgl'] as $row2) {
                    if ($row2['hi'] === 'inf') {
                      $hi_color = '';
                      $text_color_hi = '';
                    } elseif ($row['type'] == '4') {
                      if ($row2['hi'] == '') {
                        $hi_color = $bg;
                        $text_color_hi = '';
                      } elseif ($row2['hi'] < 90) {
                        $hi_color = 'red';
                        $text_color_hi = 'white';
                      } elseif ($row2['hi'] > 99) {
                        $hi_color = 'lime';
                        $text_color_hi = 'black';
                      } else {
                        $hi_color = 'yellow';
                        $text_color_hi = 'black';
                      }
                    } elseif ($row['type'] == '5') {
                      if ($row2['hi'] == '') {
                        $hi_color = $bg;
                        $text_color_hi = '';
                      } elseif ($row2['hi'] < number_format(0, 2, ',', '.')) {
                        $hi_color = 'red';
                        $text_color_hi = 'white';
                      } elseif ($row2['hi'] > number_format(0, 2, ',', '.')) {
                        $hi_color = 'lime';
                        $text_color_hi = 'black';
                      }
                    } else {

                      if ($row2['hi_hl'] < number_format(0, 2, ',', '.')) {
                        $text_color_hi = '#F00';
                        $hi_color = '';
                      } else {
                        $text_color_hi = '#000';
                        $hi_color = $bg;
                      }
                    }
                  ?>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $hi_color ?>;color:<?= $text_color_hi ?>"><?= ($row2['hi'] === '0' || $row2['hi'] == '0,00') ? '' : $row2['hi'] ?></td>
                  <?php }
                  if ($row['hi_hl'] > number_format(0, 2, ',', '.')) {
                    $color = '#0F0';
                    $var = '▲';
                    $bg_color = '#0F0';
                    $text_color = '000';
                  } elseif ($row['hi_hl'] == number_format(0, 2, ',', '.')) {
                    $color = '';
                    $var = '';
                    $bg_color = $bg;
                    $text_color = '';
                  } else {
                    $color = '#F00';
                    $var = '▼';
                    $bg_color = '#F00';
                    $text_color = '#fff';
                  }

                  if ($row['type'] == '4') {
                    if ($row['sdhi'] == '') {
                      $sdhi_color = $bg;
                      $text_color_sdhi = '';
                    } elseif ($row['sdhi'] < 90) {
                      $sdhi_color = 'red';
                      $text_color_sdhi = 'white';
                    } elseif ($row['sdhi'] > 99) {
                      $sdhi_color = 'lime';
                      $text_color_sdhi = 'black';
                    } else {
                      $sdhi_color = 'yellow';
                      $text_color_sdhi = 'black';
                    }
                    if ($row['sdbi'] == '') {
                      $sdbi_color = $bg;
                      $text_color_sdbi = '';
                    } elseif ($row['sdbi'] < 90) {
                      $sdbi_color = 'red';
                      $text_color_sdbi = 'white';
                    } elseif ($row['sdbi'] > 99) {
                      $sdbi_color = 'lime';
                      $text_color_sdbi = 'black';
                    } else {
                      $sdbi_color = 'yellow';
                      $text_color_sdbi = 'black';
                    }
                  } elseif ($row['type'] == '5') {
                    if ($row['sdhi'] == '') {
                      $sdhi_color = $bg;
                      $text_color_sdhi = '';
                    } elseif ($row['sdhi'] < number_format(0, 2, ',', '.')) {
                      $sdhi_color = 'red';
                      $text_color_sdhi = 'white';
                    } elseif ($row['sdhi'] > number_format(0, 2, ',', '.')) {
                      $sdhi_color = 'lime';
                      $text_color_sdhi = 'black';
                    }

                    if ($row['sdbi'] == '') {
                      $sdbi_color = $bg;
                      $text_color_sdbi = '';
                    } elseif ($row['sdbi'] < number_format(0, 2, ',', '.')) {
                      $sdbi_color = 'red';
                      $text_color_sdbi = 'white';
                    } elseif ($row['sdbi'] > number_format(0, 2, ',', '.')) {
                      $sdbi_color = 'lime';
                      $text_color_sdbi = 'black';
                    }
                  }

                  ?>
                  <td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?= $bg ?>;color:<?= $color ?>"><?= $var ?></td>
                  <td style="text-align:right;background-color:<?= $bg_color ?>;color:<?= $text_color ?>"><?= $row['hi_hl'] == '0' || $row['hi_hl'] == '0,00' ? '' : $row['hi_hl'] ?></td>

                  <td style="vertical-align:middle;text-align:right;background-color:<?= $sdhi_color ?>;color:<?= $text_color_sdhi ?>"><?= $row['sdhi'] == '0' || $row['sdhi'] == '0,00' ? '' : $row['sdhi'] ?></td>
                  <td style="vertical-align:middle;text-align:right;background-color:<?= $sdbi_color ?>;color:<?= $text_color_sdbi ?>"><?= $row['sdbi'] == '0' || $row['sdbi'] == '0,00' ? '' : $row['sdbi'] ?></td>
                </tr>
              <?php
              } ?>

              <tr class="fw-bold" style="border: 1px solid black">
                <td class="title" colspan="18">KER PERFORMANCE</td>
              </tr>
              <?php
              $sdbi_color = '';
              $text_color_sdbi = '';
              $sdhi_color = '';
              $text_color_sdhi = '';
              foreach ($data_ker as $k => $row) {
                if ($row['type'] == '4' || $row['type'] == '5') {
                  $bg = '#CFF';
                } else {
                  $bg = '';
                }
              ?>
                <tr class="fw-bold">
                  <td class="fw-bold td1"><?= $k + 1 ?></td>
                  <?php
                  if ($row['url'] != '') {
                  ?>
                    <td class="fw-bold td2" style="background-color:<?= $bg ?>">
                      <a target="_blank" href="<?= $row['url'] ?>"><?= $row['subject'] ?>
                      </a>
                    </td>
                  <?php
                  } else {
                  ?>
                    <td class="fw-bold td2" style="background-color:<?= $bg ?>"><?= $row['subject'] ?></td>
                  <?php
                  }
                  ?>
                  <td class="fw-bold td3" style="background-color:<?= $bg ?>"><?= $row['satuan'] ?></td>
                  <?php
                  $color_val = '';
                  $text_color_val = '';
                  foreach ($row['data_bulan'] as $val) {
                    if ($row['type'] == '4') {
                      if ($val == '') {
                        $color_val = $bg;
                        $text_color_val = '';
                      } elseif ($val < 90) {
                        $color_val = 'red';
                        $text_color_val = 'white';
                      } elseif ($val > 99) {
                        $color_val = 'lime';
                        $text_color_val = 'black';
                      } else {
                        $color_val = 'yellow';
                        $text_color_val = 'black';
                      }
                    } elseif ($row['type'] == '5') {
                      if ($val == '') {
                        $color_val = $bg;
                        $text_color_val = '';
                      } elseif ($val < number_format(0, 2, ',', '.')) {
                        $color_val = 'red';
                        $text_color_val = 'white';
                      } elseif ($val > number_format(0, 2, ',', '.')) {
                        $color_val = 'lime';
                        $text_color_val = 'black';
                      }
                    } else {
                      $color_val = $bg;
                      $text_color_val = 'black';
                    }
                  ?>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $color_val ?>;color:<?= $text_color_val ?>"><?= $val == '0' || $val == '0,00' ? '' : $val ?></td>
                  <?php }
                  $hi_color = '';
                  $text_color_hi = '';
                  foreach ($row['data_tgl'] as $row2) {
                    if ($row2['hi'] === 'inf') {
                      $hi_color = '';
                      $text_color_hi = '';
                    } elseif ($row['type'] == '4') {
                      if ($row2['hi'] == '') {
                        $hi_color = $bg;
                        $text_color_hi = '';
                      } elseif ($row2['hi'] < 90) {
                        $hi_color = 'red';
                        $text_color_hi = 'white';
                      } elseif ($row2['hi'] > 99) {
                        $hi_color = 'lime';
                        $text_color_hi = 'black';
                      } else {
                        $hi_color = 'yellow';
                        $text_color_hi = 'black';
                      }
                    } elseif ($row['type'] == '5') {
                      if ($row2['hi'] == '') {
                        $hi_color = $bg;
                        $text_color_hi = '';
                      } elseif ($row2['hi'] < number_format(0, 2, ',', '.')) {
                        $hi_color = 'red';
                        $text_color_hi = 'white';
                      } elseif ($row2['hi'] > number_format(0, 2, ',', '.')) {
                        $hi_color = 'lime';
                        $text_color_hi = 'black';
                      }
                    } else {

                      if ($row2['hi_hl'] < number_format(0, 2, ',', '.')) {
                        $text_color_hi = '#F00';
                        $hi_color = '';
                      } else {
                        $text_color_hi = '#000';
                        $hi_color = $bg;
                      }
                    }
                  ?>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $hi_color ? $hi_color : $bg ?>;color:<?= $text_color_hi ?>"><?= ($row2['hi'] === '0' || $row2['hi'] == '0,00') ? '' : $row2['hi'] ?></td>
                  <?php }
                  if ($row['hi_hl'] > number_format(0, 2, ',', '.')) {
                    $color = '#0F0';
                    $var = '▲';
                    $bg_color = '#0F0';
                    $text_color = '000';
                  } elseif ($row['hi_hl'] == number_format(0, 2, ',', '.')) {
                    $color = '';
                    $var = '';
                    $bg_color = $bg;
                    $text_color = '';
                  } else {
                    $color = '#F00';
                    $var = '▼';
                    $bg_color = '#F00';
                    $text_color = '#fff';
                  }

                  if ($row['type'] == '4') {

                    if ($row['sdhi'] == '') {
                      $sdhi_color = $bg;
                      $text_color_sdhi = '';
                    } elseif ($row['sdhi'] < 90) {
                      $sdhi_color = 'red';
                      $text_color_sdhi = 'white';
                    } elseif ($row['sdhi'] > 99) {
                      $sdhi_color = 'lime';
                      $text_color_sdhi = 'black';
                    } else {
                      $sdhi_color = 'yellow';
                      $text_color_sdhi = 'black';
                    }
                    if ($row['sdbi'] == '') {
                      $sdbi_color = $bg;
                      $text_color_sdbi = '';
                    } elseif ($row['sdbi'] < 90) {
                      $sdbi_color = 'red';
                      $text_color_sdbi = 'white';
                    } elseif ($row['sdbi'] > 99) {
                      $sdbi_color = 'lime';
                      $text_color_sdbi = 'black';
                    } else {
                      $sdbi_color = 'yellow';
                      $text_color_sdbi = 'black';
                    }
                  } elseif ($row['type'] == '5') {

                    if ($row['sdhi'] == '') {
                      $sdhi_color = $bg;
                      $text_color_sdhi = '';
                    } elseif ($row['sdhi'] < number_format(0, 2, ',', '.')) {
                      $sdhi_color = 'red';
                      $text_color_sdhi = 'white';
                    } elseif ($row['sdhi'] > number_format(0, 2, ',', '.')) {
                      $sdhi_color = 'lime';
                      $text_color_sdhi = 'black';
                    }

                    if ($row['sdbi'] == '') {
                      $sdbi_color = $bg;
                      $text_color_sdbi = '';
                    } elseif ($row['sdbi'] < number_format(0, 2, ',', '.')) {
                      $sdbi_color = 'red';
                      $text_color_sdbi = 'white';
                    } elseif ($row['sdbi'] > number_format(0, 2, ',', '.')) {
                      $sdbi_color = 'lime';
                      $text_color_sdbi = 'black';
                    }
                  }

                  ?>
                  <td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?= $bg ?>;color:<?= $color ?>"><?= $var ?></td>
                  <td style="text-align:right;background-color:<?= $bg_color ? $bg_color : $bg ?>;color:<?= $text_color ?>"><?= $row['hi_hl'] === '0' || $row['hi_hl'] == '0,00' ? '' : $row['hi_hl'] ?></td>
                  <!-- <td style="text-align:right;background-color:<?= $bg ?>"><?= $row['rata2'] ?></td> -->
                  <td style="vertical-align:middle;text-align:right;background-color:<?= $sdhi_color ? $sdhi_color : $bg ?>;color:<?= $text_color_sdhi ?>"><?= $row['sdhi'] === '0' || $row['sdhi'] == '0,00' ? '' : $row['sdhi'] ?></td>
                  <td style="vertical-align:middle;text-align:right;background-color:<?= $sdbi_color ? $sdbi_color : $bg ?>;color:<?= $text_color_sdbi ?>"><?= $row['sdbi'] === '0' || $row['sdbi'] == '0,00' ? '' : $row['sdbi'] ?></td>
                </tr>
              <?php
              } ?>

              <tr class="fw-bold" style="border: 1px solid black">
                <td class="title" colspan="18">PALM PRODUCT</td>
              </tr>
              <?php
              $sdbi_color = '';
              $text_color_sdbi = '';
              $sdhi_color = '';
              $text_color_sdhi = '';
              foreach ($data_palm as $k => $row) {
                $no = $k + 1;
                if ($row['type'] == '1' || $row['type'] == '2' || $row['type'] == '3') {
                  $bg = '';
                  $padding = '';
                  $no = $no;
                } elseif ($row['type'] == '4') {
                  $bg = '#CFF';
                  $no = $no;
                  $padding = '';
                } elseif ($row['type'] == '9') {
                  $bg = '#CFF';
                  $no = 5;
                  $padding = '';
                } else {
                  $padding = '40px';
                  $no = '';
                  $bg = '#CFF';
                }

              ?>
                <tr class="fw-bold">
                  <td class="fw-bold td1"><?= $no ?></td>
                  <?php
                  if ($row['url'] != '') {
                  ?>
                    <td class="fw-bold td2" style="background-color: <?= $bg ?>;padding-left:<?= $padding ?>">
                      <a target="_blank" href="<?= $row['url'] ?>"><?= $row['subject'] ?>
                      </a>
                    </td>
                  <?php
                  } else {
                  ?>
                    <td class="fw-bold td2" style="background-color: <?= $bg ?>;padding-left:<?= $padding ?>"><?= $row['subject'] ?></td>
                  <?php
                  }
                  ?>

                  <td class="fw-bold td3" style="background-color: <?= $bg ?>;"><?= $row['satuan'] ?></td>
                  <?php
                  foreach ($row['data_bulan'] as $val) {
                    if ($row['type'] == '7' || $row['type'] == '12') {
                      if ($val === number_format(0, 2, ',', '.')) {
                        $color_val = $bg;
                        $text_color_val = '';
                      } elseif ($val < 90) {
                        $color_val = 'red';
                        $text_color_val = 'white';
                      } elseif ($val > 99) {
                        $color_val = 'lime';
                        $text_color_val = 'black';
                      } else {
                        $color_val = 'yellow';
                        $text_color_val = 'black';
                      }
                    } elseif ($row['type'] == '8' || $row['type'] == '13') {
                      if ($val < 0) {
                        $color_val = 'red';
                        $text_color_val = 'white';
                      } elseif ($val > 0) {
                        $color_val = 'lime';
                        $text_color_val = 'black';
                      }
                    } else {
                      $color_val = $bg;
                      $text_color_val = '';
                    }
                  ?>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $color_val ?>;color:<?= $text_color_val ?>"><?= $val == 0 ? '' : $val ?></td>
                  <?php } ?>
                  <?php foreach ($row['data_tgl'] as $row2) {
                    if ($row2['hi'] === 'inf') {
                      $hi_color = '';
                      $text_color_hi = '';
                    } elseif ($row['type'] == '7' || $row['type'] == '12') {

                      if ($row2['hi'] == '') {
                        $hi_color = $bg;
                        $text_color_hi = '';
                      } elseif ($row2['hi'] < 90) {
                        $hi_color = 'red';
                        $text_color_hi = 'white';
                      } elseif ($row2['hi'] > 99) {
                        $hi_color = 'lime';
                        $text_color_hi = 'black';
                      } else {
                        $hi_color = 'yellow';
                        $text_color_hi = 'black';
                      }
                    } elseif ($row['type'] == '8' || $row['type'] == '13') {
                      if ($row2['hi'] == '') {
                        $hi_color = $bg;
                        $text_color_hi = '';
                      } elseif ($row2['hi'] < 0) {
                        $hi_color = 'red';
                        $text_color_hi = 'white';
                      } elseif ($row2['hi'] > 0) {
                        $hi_color = 'lime';
                        $text_color_hi = 'black';
                      }
                    } else {

                      if ($row2['hi_hl'] < 0) {
                        $text_color_hi = '#F00';
                        $hi_color = $bg;
                      } else {
                        $text_color_hi = '#000';
                        $hi_color = $bg;
                      }
                    }
                  ?>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $hi_color ?>;color:<?= $text_color_hi ?>"><?= ($row2['hi'] === 'inf' || $row2['hi'] == 0) ? '' : $row2['hi'] ?></td>

                  <?php }
                  if ($row['hi_hl'] == number_format(0, 2, ',', '.') || $row['hi_hl'] == number_format(0, 0, ',', '.')) {
                    $color = '';
                    $var = '';
                    $bg_color = '';
                    $text_color = '';
                  } elseif ($row['hi_hl'] > number_format(0, 2, ',', '.') || $row['hi_hl'] > number_format(0, 0, ',', '.')) {
                    $color = '#0F0';
                    $var = '▲';
                    $bg_color = '#0F0';
                    $text_color = '000';
                  } else {
                    $color = '#F00';
                    $var = '▼';
                    $bg_color = '#F00';
                    $text_color = '#fff';
                  }

                  if ($row['type'] == '7' || $row['type'] == '12') {

                    if ($row['sdhi'] < 90) {
                      $sdhi_color = 'red';
                      $text_color_sdhi = 'white';
                    } elseif ($row['sdhi'] > 99) {
                      $sdhi_color = 'lime';
                      $text_color_sdhi = 'black';
                    } else {
                      $sdhi_color = 'yellow';
                      $text_color_sdhi = 'black';
                    }
                    if ($row['sdbi'] < 90) {
                      $sdbi_color = 'red';
                      $text_color_sdbi = 'white';
                    } elseif ($row['sdbi'] > 99) {
                      $sdbi_color = 'lime';
                      $text_color_sdbi = 'black';
                    } else {
                      $sdbi_color = 'yellow';
                      $text_color_sdbi = 'black';
                    }
                  } elseif ($row['type'] == '8' || $row['type'] == '13') {

                    if ($row['sdhi'] < 0) {
                      $sdhi_color = 'red';
                      $text_color_sdhi = 'white';
                    } elseif ($row['sdhi'] > 0) {
                      $sdhi_color = 'lime';
                      $text_color_sdhi = 'black';
                    }
                    if ($row['sdbi'] < 0) {
                      $sdbi_color = 'red';
                      $text_color_sdbi = 'white';
                    } elseif ($row['sdbi'] > 0) {
                      $sdbi_color = 'lime';
                      $text_color_sdbi = 'black';
                    }
                  } else {
                    $sdhi_color = '';
                    $text_color_sdhi = '';
                    $sdbi_color = '';
                    $text_color_sdbi = '';
                  } ?>
                  <td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?= $bg ?>;color:<?= $color ?>"><?= $var ?></td>
                  <td style="text-align:right;background-color:<?= $bg_color ? $bg_color : $bg ?>;color:<?= $text_color ?>"><?= $row['hi_hl'] === '0' || $row['hi_hl'] == '0,00' ? '' : $row['hi_hl'] ?></td>

                  <!-- <td style="text-align:right;background-color:<?= $bg ?>"><?= $row['rata2'] ?></td> -->
                  <td style="vertical-align:middle;text-align:right;background-color:<?= $sdhi_color ? $sdhi_color : $bg ?>;color:<?= $text_color_sdhi ?>"><?= $row['sdhi'] === '0' || $row['sdhi'] == '0,00' ? '' : $row['sdhi'] ?></td>
                  <td style="vertical-align:middle;text-align:right;background-color:<?= $sdbi_color ? $sdbi_color : $bg ?>;color:<?= $text_color_sdbi ?>"><?= $row['sdbi'] === '0' || $row['sdbi'] == '0,00' ? '' : $row['sdbi'] ?></td>
                </tr>
              <?php
              } ?>


              <tr class="fw-bold" style="border: 1px solid black">
                <td class="title" colspan="18">MILL QUALITY</td>
              </tr>

              <?php
              foreach ($data_mill as $k => $row) {
                if ($row['type'] == '4' || $row['type'] == '5') {
                  $bg = '#CFF';
                } else {
                  $bg = '';
                }
              ?>
                <tr class="fw-bold">
                  <td class="fw-bold td1"><?= $k + 1 ?></td>
                  <?php
                  if ($row['url'] != '') {
                  ?>
                    <td class="fw-bold td2" style="background-color:<?= $bg ?>">
                      <a target="_blank" href="<?= $row['url'] ?>"><?= $row['subject'] ?>
                      </a>
                    </td>
                  <?php
                  } else {
                  ?>
                    <td class="fw-bold td2" style="background-color:<?= $bg ?>"><?= $row['subject'] ?></td>
                  <?php
                  }
                  ?>
                  <td class="fw-bold td3" style="background-color: <?= $bg ?>;"><?= $row['satuan'] ?></td>
                  <?php
                  foreach ($row['data_bulan'] as $val) {
                  ?>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $bg ?>"><?= $val == '0' || $val == '0,00' ? '' : $val ?></td>
                  <?php }
                  $text_hi = '';
                  foreach ($row['data_tgl'] as $row2) {
                    if ($row2['hi_hl'] < number_format(0, 2, ',', '.') || $row2['hi_hl'] < number_format(0, 0, ',', '.')) {
                      $text_hi = '#F00';
                    } else {
                      $text_hi = '#000';
                    }
                  ?>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $bg ?>;color:<?= $text_hi ?>"><?= $row2['hi'] == '0' || $row2['hi'] == '0,00' ? '' : $row2['hi'] ?></td>
                  <?php }
                  if ($row['type'] == 1 || $row['type'] == 2) {
                    if ($row['hi_hl'] == number_format(0, 0, ',', '.') || $row['hi_hl'] == number_format(0, 2, ',', '.')) {
                      $color = '';
                      $var = '';
                      $bg_color = '';
                      $text_color = '';
                    } elseif ($row['hi_hl'] > number_format(0, 0, ',', '.') || $row['hi_hl'] > number_format(0, 2, ',', '.')) {
                      $color = '#0F0';
                      $var = '▲';
                      $bg_color = '#0F0';
                      $text_color = '000';
                    } else {
                      $color = '#F00';
                      $var = '▼';
                      $bg_color = '#F00';
                      $text_color = '#fff';
                    }
                  } else {
                    if (($row['hi_hl']) < number_format(0, 2, ',', '.')) {
                      $color = '#0F0';
                      $var = '▲';
                      $bg_color = '#0F0';
                      $text_color = '000';
                    } elseif ($row['hi_hl'] == number_format(0, 2, ',', '.')) {
                      $color = '';
                      $var = '';
                      $bg_color = '';
                      $text_color = '';
                    } else {
                      $color = '#F00';
                      $var = '▼';
                      $bg_color = '#F00';
                      $text_color = '#fff';
                    }
                  }

                  ?>
                  <td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?= $bg ?>;color:<?= $color ?>"><?= $var ?></td>
                  <td style="text-align:right;background-color:<?= $bg_color ? $bg_color : $bg ?>;color:<?= $text_color ?>"><?= $row['hi_hl'] == '0' || $row['hi_hl'] == '0,00' ? '' : $row['hi_hl'] ?></td>

                  <!-- <td style="text-align:right;background-color:<?= $bg ?>"><?= $row['rata2'] ?></td> -->
                  <td style="text-align:right;background-color: <?= $bg ?>;"><?= $row['sdhi'] === '0' || $row['sdhi'] == '0,00' ? '' : $row['sdhi'] ?></td>
                  <td style="text-align:right;background-color: <?= $bg ?>;"><?= $row['sdbi'] === '0' || $row['sdbi'] == '0,00' ? '' : $row['sdbi'] ?></td>
                </tr>
              <?php
              } ?>

              <tr class="fw-bold" style="border: 1px solid black">
                <td class="title" colspan="18">STOCK MANAGEMENT</td>
              </tr>

              <?php
              foreach ($data_stock as $k => $row) {
                if ($row['subject'] == 'CPO' || $row['subject'] == 'Kernel') {
                  $bg = '#CFF';
                } else {
                  $bg = '';
                }

                if ($row['type'] == '1') {
                  $no = 1;
                  $color = '';
                } elseif ($row['type'] == '4') {
                  $no = 2;
                  $color = '';
                } else {
                  $no = '';
                  $color = 'red';
                }
              ?>

                <tr class="fw-bold">
                  <td class="fw-bold td1"><?= $no ?></td>
                  <?php
                  if ($row['url'] != '') {
                  ?>
                    <td class="fw-bold td2" style="color: <?= $color ?>;">
                      <a target="_blank" style=" color: <?= $color ?>;" href="<?= $row['url'] ?>"><?= $row['subject'] ?>
                      </a>
                    </td>
                  <?php
                  } else {
                  ?>
                    <td class="fw-bold td2" style="color: <?= $color ?>;"><?= $row['subject'] ?></td>
                  <?php
                  }
                  ?>

                  <td class="fw-bold td3" style="pcolor: <?= $color ?>;"><?= $row['satuan'] ?></td>
                  <?php
                  foreach ($row['data_bulan'] as $val) {
                  ?>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $bg ?>;color:<?= $color ?>"><?= $val == 0 ? '' : $val ?></td>
                  <?php }

                  foreach ($row['data_tgl'] as $row2) {
                    if ($row['type'] == '2' || $row['type'] == '5') {
                      $text_hi = 'red';
                    } elseif ($row2['hi_hl'] < 0) {
                      $text_hi = '#F00';
                    } else {
                      $text_hi = '#000';
                    }
                  ?>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $bg ?>;color:<?= $text_hi ?>"><?= $row2['hi'] == '0' || $row2['hi'] == '0,00' ? '' : $row2['hi'] ?></td>
                  <?php }
                  if ($row['type'] == '2') {
                    if ($row['hi_hl'] == number_format(0, 0, ',', '.') || $row['hi_hl'] == number_format(0, 2, ',', '.')) {
                      $color = '';
                      $var = '';
                      $bg_color = '';
                      $text_color = '';
                    } elseif ($row['hi_hl'] < number_format(0, 0, ',', '.') || $row['hi_hl'] < number_format(0, 2, ',', '.')) {
                      $color = '#0F0';
                      $var = '▲';
                      $bg_color = '#0F0';
                      $text_color = '000';
                    } else {
                      $color = '#F00';
                      $var = '▼';
                      $bg_color = '#F00';
                      $text_color = '#fff';
                    }
                  } else {
                    if ($row['hi_hl'] > 0) {
                      $color = '#0F0';
                      $var = '▲';
                      $bg_color = '#0F0';
                      $text_color = '000';
                    } elseif ($row['hi_hl'] == 0) {
                      $color = '';
                      $var = '';
                      $bg_color = '';
                      $text_color = '';
                    } else {
                      $color = '#F00';
                      $var = '▼';
                      $bg_color = '#F00';
                      $text_color = '#fff';
                    }
                  }
                  ?>
                  <td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?= $bg ?>;color:<?= $color ?>"><?= $var ?></td>
                  <td style="text-align:right;background-color:<?= $bg_color ? $bg_color : $bg ?>;color:<?= $text_color ?>"><?= $row['hi_hl'] == '0' || $row['hi_hl'] == '0,00' ? '' : $row['hi_hl'] ?></td>
                  <td style="text-align:right;"><?= $row['sdhi'] == '0' || $row['sdhi'] == '0,00' ? '' : $row['sdhi'] ?></td>
                  <td style="text-align:right;"><?= $row['sdbi'] == '0' || $row['sdbi'] == '0,00' ? '' : $row['sdbi'] ?></td>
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
<script>
  // Fungsi yang akan dijalankan saat ukuran layar berubah
  function handleResize() {
    const col1Width = document.querySelector('.subject').offsetWidth;
    const col2Width = document.querySelector('.sat').offsetWidth;
    const td1Width = document.querySelector('.td1').offsetWidth;
    const td2Width = document.querySelector('.td2').offsetWidth;
    const td3Width = document.querySelector('.td3').offsetWidth;
    document.documentElement.style.setProperty('--col1-width', `${col1Width}px`);
    document.documentElement.style.setProperty('--col2-width', `${col2Width}px`);
    document.documentElement.style.setProperty('--td1-width', `${td1Width}px`);
    document.documentElement.style.setProperty('--td2-width', `${td2Width}px`);
    document.documentElement.style.setProperty('--td3-width', `${td3Width}px`);
    // }
  }

  $(document).ready(handleResize);
  $(window).resize(handleResize);
</script>
<script>
  const tableContainer = document.querySelector('.table-responsive');
  const dataTable = document.getElementById('example');
  const tableHead = dataTable.querySelector('thead');
  console.log(tableContainer)
  tableContainer.addEventListener('scroll', () => {
    const scrollTop = tableContainer.scrollTop;
    console.log(scrollTop)
    if (scrollTop > 0) {
      tableHead.classList.add('fixed-header');
    } else {
      tableHead.classList.remove('fixed-header');
    }
  });
</script>