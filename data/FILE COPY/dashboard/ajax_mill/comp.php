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
if (isset($_GET['type']) == '') {
  $type = 'all';
} else {
  $type = $_GET['type'];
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
?>

<?php $bb = array('JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGT', 'SEP', 'OKT', 'NOV', 'DES');
$tahun_sekarang = date('Y');
$data_reg = get_mill($pu);
$data_region = $data_reg['data_region'];
$where = $data_reg['where'];

$count_rows = count($data_region);
$url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
?>
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <div class="table-responsive content-table">
          <!--<table id="example" class="table table-hover table-bordered" width="100%"> -->
          <table id="example" class="table-hover table-bordered" width="100%">
            <thead class="bg-primary">
              <tr class="text-white" style="border: 1px solid black">
                <th class="text-white bg-primary subject" style="vertical-align:middle;text-align:center" rowspan="2" colspan="2">SUBJECT</th>
                <th class="text-white bg-primary sat" style="vertical-align:middle;text-align:center" rowspan="2">SAT</th>
                <th style="vertical-align:middle;text-align:center" colspan="<?= $count_rows ?>">KINERJA MLLL</th>

              <tr class="text-white" style="border: 1px solid black">
                <?php

                foreach ($data_region as $r) {
                  $region = $r['nama_region'];
                ?>
                  <th class="bg-primary " style="vertical-align:middle;text-align:center; white-space: nowrap;"><?= uk($region) ?></th>
                <?php
                }
                ?>

              </tr>

            </thead>
            <tbody>
              <?php
              $field = field('Mill');
              $field_harian = $field['hari'];
              $field_bulanan = $field['bulan'];
              $field_mill_bgt = $field['field_mill_bgt'];

              // OER
              $tbl_cpo1 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='CPOK' AND $where");

              $tbl_cpo2 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='CPOK' AND $where");

              $tbl_tbo1 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='TOLH' AND $where");

              $tbl_tbo2 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='TOLH' AND $where");

              $tbl_cpo_bln1 = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='CPOK' AND $where");

              $tbl_cpo_bln2 = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='CPOK' AND $where");

              $tbl_tbo1_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='TOLH' AND $where");

              $tbl_tbo2_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='TOLH' AND $where");

              $tbl_budget_oer = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' AND b.id_detail='OER1' AND $where");


              // KER
              $tbl_ker1 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='KRNL' AND $where");

              $tbl_ker2 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='KRNL' AND $where");

              $tbl_ker1_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='KRNL' AND $where");

              $tbl_ker2_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn2' and b.ket='Aktual' and b.id_detail='KRNL' AND $where");

              $tbl_budget_ker = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' AND b.id_detail='KER1' AND $where");

              // PALM PRODUCT
              $tbl_hrol = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='HROL' AND $where");

              $tbl_budget_cpo = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail ='CPOK' AND $where");

              $tbl_budget_kernel = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail ='KRNL' AND $where");

              $tbl_budget_kernel_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='KRNL' AND $where");

              $tbl_budget_cpo_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='CPOK' AND $where");

              $tbl_tbs_terima = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='TBSM' AND $where");

              $tbl_restan_olah = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='RSOL' AND $where");

              $tbl_tbs_terima_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='TBSM' AND $where");

              $tbl_restan_olah_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='RSOL' AND $where");

              $tbl_hrol_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='HROL' AND $where");

              // MILL QUALITY
              $tbl_jam_olah = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='JAMO' AND $where");

              $tbl_throughput = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='TPHI' AND $where");

              $tbl_throughput_sdhi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='TPHD' AND $where");

              $tbl_utilitas = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='UTLI' AND $where");


              $tbl_ffa = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='CPIF' AND $where");

              $tbl_ffa_sdhi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='CPDF' AND $where");

              $tbl_ffa_sbi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='CPSF' AND $where");

              $tbl_oil_loses = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='CITT' AND $where");

              $tbl_oil_loses_sdhi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='CDTT' AND $where");

              $tbl_oil_loses_sdbi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='CBTT' AND $where");

              $tbl_kernel_loses = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='KITT' AND $where");

              $tbl_kernel_loses_sdhi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='KDTT' AND $where");

              $tbl_kernel_loses_sdbi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='KBTT' AND $where");


              $kernel_bln = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Aktual' AND b.id_detail ='KRNL' AND $where");

              $cpo_bln = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Aktual' AND b.id_detail ='CPOK' AND $where");

              $tbl_oil_loses_bln = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Aktual' AND b.id_detail ='CITT' AND $where");

              $tbl_ffa_bln = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Aktual' AND b.id_detail ='CPIF' AND $where");

              $tbl_kernel_loses_bln = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Aktual' AND b.id_detail ='KITT' AND $where");


              $tbl_jam_olah_bln = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='JAMO' AND $where");



              $tbl_budget_throughput = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' AND b.id_detail='TPHT' AND $where");

              $rg2 = mysqli_query($conn_master, "SELECT nama_unit, nama_provinsi,nama_region,class FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok = 'Mill' AND status = 'Y'");

              $tbl_throughput_sdbi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='TPHB' AND $where");

              // STOK MANAGEMENT
              $tbl_cpo_outspace = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='SOTT' AND $where");
              $tbl_cpo_inspace = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='SINT' AND $where");
              $tbl_kernel = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail ='KSTT' AND $where");

              $url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';

              $subject1 = [
                ['type' => '1', 'url' => $url_pengolahan . 'tbl_mill_oer', 'subject' => 'Aktual OER ' . $thn2, 'keterangan' => [['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => '%']]],
                ['type' => '2', 'url' => $url_pengolahan . 'tbl_mill_oer', 'subject' => 'Aktual OER ' . $thn1, 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => '%'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => '%']]],
                ['type' => '3', 'url' => $url_pengolahan . 'tbl_mill_oer', 'subject' => 'Budget OER ' . $thn1, 'keterangan' => [['type' => 'hi', 'ket' => 'Setahun', 'sat' => '%']]],
                ['type' => '4', 'subject' => 'Pencapaian Budget', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => '%'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => '%']]],
                ['type' => '5', 'subject' => 'OER ' . $thn1 . ' vs ' . $thn2, 'keterangan' => [['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => '%']]],

              ];



              $data_oer = [];
              foreach ($subject1 as $key => $val) {
                $data_oer[$key] = ['type' => $val['type'], 'url' => $val['url'], 'subject' => $val['subject']];

                foreach ($val['keterangan'] as $k => $val2) {

                  if ($type == 'all') {
                    $data_oer[$key]['keterangan'][] = ['type' => $val2['type'], 'ket' => $val2['ket'], 'satuan' => $val2['sat']];
                  } elseif (substr($val2['type'], 0, 4) == $type) {
                    $data_oer[$key]['keterangan'][] = ['type' => $val2['type'], 'ket' => $val2['ket'], 'satuan' => $val2['sat']];
                  } elseif ($val['type'] == '3' && $type != 'hi') {
                    $data_oer[$key]['keterangan'][] = ['type' => $val2['type'], 'ket' => $val2['ket'], 'satuan' => $val2['sat']];
                  } else {
                    $data_oer[$key]['keterangan'][$k] = [];
                  }


                  $hi - 0;
                  $sdhi = 0;
                  $sdbi = 0;
                  foreach ($data_region as $row) {
                    $region = $row['nama_region'];
                    if ($val['type'] == '1') {
                      $cptisdhi = get_sum_tsdhi_mill($w0, $tbl_cpo2, $region);
                      $totisdhi = get_sum_tsdhi_mill($w0, $tbl_tbo2, $region);
                      if ($cptisdhi == 0 or $totisdhi == 0) {
                        $sdhi = 0;
                      } else {
                        $sdhi = ($cptisdhi / $totisdhi) * 100;
                      }
                      $cpotisdbl = get_sum_sbi_mill($bln1, $tbl_cpo_bln2, $region);
                      $tbotisdbl = get_sum_sbi_mill($bln1, $tbl_tbo2_bln, $region);
                      if (($cpotisdbl + $cptisdhi) == 0 or ($tbotisdbl + $totisdhi) == 0) {
                        $sdbi = 0;
                      } else {
                        $sdbi = (($cpotisdbl + $cptisdhi) / ($tbotisdbl + $totisdhi)) * 100;
                      }
                      if ($type == 'all') {
                        $data_oer[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                        $data_oer[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 2, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_oer[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_oer[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 2, ',', '.')];
                      } else {
                        $data_oer[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '2') {
                      $cpo = get_sum_hi_mill($ptg1, $tbl_cpo1, $region);
                      $tbo = get_sum_hi_mill($ptg1, $tbl_tbo1, $region);
                      if ($cpo == 0 or $tbo == 0) {
                        $hi = 0;
                      } else {
                        $hi = ($cpo / $tbo) * 100;
                      }
                      $cptisdhi = get_sum_tsdhi_mill($w0, $tbl_cpo1, $region);
                      $totisdhi = get_sum_tsdhi_mill($w0, $tbl_tbo1, $region);
                      if ($cptisdhi == 0 or $totisdhi == 0) {
                        $sdhi = 0;
                      } else {
                        $sdhi = ($cptisdhi / $totisdhi) * 100;
                      }

                      $cpotisdbl = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $region);
                      $tbotisdbl = get_sum_sbi_mill($bln1, $tbl_tbo1_bln, $region);
                      if (($cpotisdbl + $cptisdhi) == 0 or ($tbotisdbl + $totisdhi) == 0) {
                        $sdbi = 0;
                      } else {
                        $sdbi = (($cpotisdbl + $cptisdhi) / ($tbotisdbl + $totisdhi)) * 100;
                      }
                      if ($type == 'all') {
                        $data_oer[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 2, ',', '.')];
                        $data_oer[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                        $data_oer[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 2, ',', '.')];
                      } elseif ($type == 'hi') {
                        $data_oer[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 2, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_oer[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_oer[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 2, ',', '.')];
                      } else {
                        $data_oer[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '3') {
                      $hi = get_sum_bgt_mill_avarage($tbl_budget_oer, $region);
                      if ($type == 'all') {
                        $data_oer[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 2, ',', '.')];
                      } elseif ($type == 'hi') {
                        $data_oer[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 2, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_oer[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 2, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_oer[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 2, ',', '.')];
                      } else {
                        $data_oer[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '4') {
                      $budget_oer = get_sum_bgt_mill_avarage($tbl_budget_oer, $region);
                      $cpo = get_sum_hi_mill($ptg1, $tbl_cpo1, $region);
                      $tbo = get_sum_hi_mill($ptg1, $tbl_tbo1, $region);

                      $aktual_oer = bagi_kali_2v_100($cpo, $tbo);

                      $hi = ach($aktual_oer, $budget_oer);


                      $cptisdhi = get_sum_tsdhi_mill($w0, $tbl_cpo1, $region);
                      $totisdhi = get_sum_tsdhi_mill($w0, $tbl_tbo1, $region);

                      $cpo_sdhi = bagi_kali_2v_100($cptisdhi, $totisdhi);
                      $sdhi = ach($cpo_sdhi, $budget_oer);


                      $cpotisdbl = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $region);
                      $tbotisdbl = get_sum_sbi_mill($bln1, $tbl_tbo1_bln, $region);
                      if (($cpotisdbl + $cptisdhi) == 0 or ($tbotisdbl + $totisdhi) == 0) {
                        $cpo_sdbi = 0;
                      } else {
                        $cpo_sdbi = (($cpotisdbl + $cptisdhi) / ($tbotisdbl + $totisdhi)) * 100;
                      }

                      $sdbi = ach($cpo_sdbi, $budget_oer);

                      if ($type == 'all') {
                        $data_oer[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 2, ',', '.')];
                        $data_oer[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                        $data_oer[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 2, ',', '.')];
                      } elseif ($type == 'hi') {
                        $data_oer[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 2, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_oer[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_oer[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 2, ',', '.')];
                      } else {
                        $data_oer[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '5') {
                      $cptisdhi_2023 = get_sum_tsdhi_mill($w0, $tbl_cpo1, $region);
                      $totisdhi_2023 = get_sum_tsdhi_mill($w0, $tbl_tbo1, $region);
                      if ($cptisdhi_2023 == 0 or $totisdhi_2023 == 0) {
                        $sdhi_2023 = 0;
                      } else {
                        $sdhi_2023 = ($cptisdhi_2023 / $totisdhi_2023) * 100;
                      }

                      $cptisdhi_2022 = get_sum_tsdhi_mill($w0, $tbl_cpo2, $region);
                      $totisdhi_2022 = get_sum_tsdhi_mill($w0, $tbl_tbo2, $region);
                      if ($cptisdhi_2022 == 0 or $totisdhi_2022 == 0) {
                        $sdhi_2022 = 0;
                      } else {
                        $sdhi_2022 = ($cptisdhi_2022 / $totisdhi_2022) * 100;
                      }
                      $cpotisdbl = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $region);
                      $tbotisdbl = get_sum_sbi_mill($bln1, $tbl_tbo1_bln, $region);
                      if (($cpotisdbl + $cptisdhi) == 0 or ($tbotisdbl + $totisdhi) == 0) {
                        $sdbi_2023 = 0;
                      } else {
                        $sdbi_2023 = (($cpotisdbl + $cptisdhi) / ($tbotisdbl + $totisdhi)) * 100;
                      }
                      $cpotisdbl = get_sum_sbi_mill($bln1, $tbl_cpo_bln2, $region);
                      $tbotisdbl = get_sum_sbi_mill($bln1, $tbl_tbo2_bln, $region);
                      if (($cpotisdbl + $cptisdhi) == 0 or ($tbotisdbl + $totisdhi) == 0) {
                        $sdbi_2022 = 0;
                      } else {
                        $sdbi_2022 = (($cpotisdbl + $cptisdhi) / ($tbotisdbl + $totisdhi)) * 100;
                      }

                      $sdhi = growth($sdhi_2023, $sdhi_2022);


                      $sdbi = growth($sdbi_2023, $sdbi_2022);



                      if ($type == 'all') {
                        $data_oer[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                        $data_oer[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 2, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_oer[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_oer[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 2, ',', '.')];
                      } else {
                        $data_oer[$key]['keterangan'] = [];
                      }
                    }
                  }
                }
              }

              $subject2 = [
                ['type' => '1', 'url' => $url_pengolahan . 'tbl_mill_ker', 'subject' => 'Aktual KER ' . $thn2, 'keterangan' => [['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => '%']]],
                ['type' => '2', 'url' => $url_pengolahan . 'tbl_mill_ker', 'subject' => 'Aktual KER ' . $thn1, 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => '%'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => '%']]],
                ['type' => '3', 'url' => $url_pengolahan . 'tbl_mill_ker', 'subject' => 'Budget KER ' . $thn1, 'keterangan' => [['type' => 'hi', 'ket' => 'Setahun', 'sat' => '%']]],
                ['type' => '4', 'subject' => 'Pencapaian Budget', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => '%'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => '%']]],
                ['type' => '5', 'subject' => 'KER ' . $thn1 . ' vs ' . $thn2, 'keterangan' => [['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => '%']]],

              ];


              $data_ker = [];
              foreach ($subject2 as $key => $val) {
                $data_ker[$key] = ['type' => $val['type'], 'url' => $val['url'], 'subject' => $val['subject']];

                foreach ($val['keterangan'] as $k => $val2) {
                  if ($type == 'all') {
                    $data_ker[$key]['keterangan'][] = ['type' => $val2['type'], 'ket' => $val2['ket'], 'satuan' => $val2['sat']];
                  } elseif (substr($val2['type'], 0, 4) == $type) {
                    $data_ker[$key]['keterangan'][] = ['type' => $val2['type'], 'ket' => $val2['ket'], 'satuan' => $val2['sat']];
                  } elseif ($val['type'] == '3' && $type != 'hi') {
                    $data_ker[$key]['keterangan'][] = ['type' => $val2['type'], 'ket' => $val2['ket'], 'satuan' => $val2['sat']];
                  } else {
                    $data_ker[$key]['keterangan'][$k] = [];
                  }

                  $hi - 0;
                  $sdhi = 0;
                  $sdbi = 0;
                  foreach ($data_region as $row) {
                    $region = $row['nama_region'];
                    if ($val['type'] == '1') {
                      $kertisdhi = get_sum_tsdhi_mill($w0, $tbl_ker2, $region);
                      $totisdhi = get_sum_tsdhi_mill($w0, $tbl_tbo2, $region);
                      if ($kertisdhi == 0 or $totisdhi == 0) {
                        $sdhi = 0;
                      } else {
                        $sdhi = ($kertisdhi / $totisdhi) * 100;
                      }
                      $kertisdbl = get_sum_sbi_mill($bln1, $tbl_ker2_bln, $region);
                      $tbotisdbl = get_sum_sbi_mill($bln1, $tbl_tbo2_bln, $region);
                      if (($kertisdbl + $kertisdhi) == 0 or ($tbotisdbl + $totisdhi) == 0) {
                        $sdbi = 0;
                      } else {
                        $sdbi = (($kertisdbl + $kertisdhi) / ($tbotisdbl + $totisdhi)) * 100;
                      }
                      if ($type == 'all') {
                        $data_ker[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                        $data_ker[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 2, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_ker[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_ker[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 2, ',', '.')];
                      } else {
                        $data_ker[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '2') {
                      $ker = get_sum_hi_mill($ptg1, $tbl_ker1, $region);
                      $tbo = get_sum_hi_mill($ptg1, $tbl_tbo1, $region);
                      if ($ker == 0 or $tbo == 0) {
                        $hi = 0;
                      } else {
                        $hi = ($ker / $tbo) * 100;
                      }
                      $kertisdhi = get_sum_tsdhi_mill($w0, $tbl_ker1, $region);
                      $totisdhi = get_sum_tsdhi_mill($w0, $tbl_tbo1, $region);
                      if ($kertisdhi == 0 or $totisdhi == 0) {
                        $sdhi = 0;
                      } else {
                        $sdhi = ($kertisdhi / $totisdhi) * 100;
                      }

                      $kertisdbl = get_sum_sbi_mill($bln1, $tbl_ker1_bln, $region);
                      $tbotisdbl = get_sum_sbi_mill($bln1, $tbl_tbo1_bln, $region);
                      if (($kertisdbl + $kertisdhi) == 0 or ($tbotisdbl + $totisdhi) == 0) {
                        $sdbi = 0;
                      } else {
                        $sdbi = (($kertisdbl + $kertisdhi) / ($tbotisdbl + $totisdhi)) * 100;
                      }
                      if ($type == 'hi') {
                        $data_ker[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 2, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_ker[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_ker[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 2, ',', '.')];
                      } else {
                        $data_ker[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '3') {
                      $hi = get_sum_bgt_mill_avarage($tbl_budget_ker, $region);

                      if ($type == 'hi') {
                        $data_ker[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 2, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_ker[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 2, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_ker[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 2, ',', '.')];
                      } else {
                        $data_ker[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '4') {
                      $budget_ker = get_sum_bgt_mill_avarage($tbl_budget_ker, $region);
                      $ker = get_sum_hi_mill($ptg1, $tbl_ker1, $region);
                      $tbo = get_sum_hi_mill($ptg1, $tbl_tbo1, $region);

                      $aktual_ker = bagi_kali_2v_100($ker, $tbo);
                      $hi = ach($aktual_ker, $budget_ker);



                      $kertisdhi = get_sum_tsdhi_mill($w0, $tbl_ker1, $region);
                      $totisdhi = get_sum_tsdhi_mill($w0, $tbl_tbo1, $region);

                      $ker_sdhi = bagi_kali_2v_100($kertisdhi, $totisdhi);
                      $sdhi = ach($ker_sdhi, $budget_ker);

                      $kertisdbl = get_sum_sbi_mill($bln1, $tbl_ker1_bln, $region);
                      $tbotisdbl = get_sum_sbi_mill($bln1, $tbl_tbo1_bln, $region);
                      if (($kertisdbl + $kertisdhi) == 0 or ($tbotisdbl + $totisdhi) == 0) {
                        $ker_sdbi = 0;
                      } else {
                        $ker_sdbi = (($kertisdbl + $kertisdhi) / ($tbotisdbl + $totisdhi)) * 100;
                      }

                      $sdbi = ach($ker_sdbi, $budget_ker);
                      if ($type == 'hi') {
                        $data_ker[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 2, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_ker[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_ker[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 2, ',', '.')];
                      } else {
                        $data_ker[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '5') {
                      $kertisdhi_2023 = get_sum_tsdhi_mill($w0, $tbl_ker1, $region);
                      $totisdhi_2023 = get_sum_tsdhi_mill($w0, $tbl_tbo1, $region);
                      if ($kertisdhi_2023 == 0 or $totisdhi_2023 == 0) {
                        $sdhi_2023 = 0;
                      } else {
                        $sdhi_2023 = ($kertisdhi_2023 / $totisdhi_2023) * 100;
                      }

                      $kertisdhi_2022 = get_sum_tsdhi_mill($w0, $tbl_ker2, $region);
                      $totisdhi_2022 = get_sum_tsdhi_mill($w0, $tbl_tbo2, $region);
                      if ($kertisdhi_2022 == 0 or $totisdhi_2022 == 0) {
                        $sdhi_2022 = 0;
                      } else {
                        $sdhi_2022 = ($kertisdhi_2022 / $totisdhi_2022) * 100;
                      }
                      $kertisdbl = get_sum_sbi_mill($bln1, $tbl_ker1_bln, $region);
                      $tbotisdbl = get_sum_sbi_mill($bln1, $tbl_tbo1_bln, $region);
                      if (($kertisdbl + $kertisdhi_2023) == 0 or ($tbotisdbl + $totisdhi_2023) == 0) {
                        $sdbi_2023 = 0;
                      } else {
                        $sdbi_2023 = (($kertisdbl + $kertisdhi_2023) / ($tbotisdbl + $totisdhi_2023)) * 100;
                      }
                      $kertisdbl = get_sum_sbi_mill($bln1, $tbl_ker2_bln, $region);
                      $tbotisdbl = get_sum_sbi_mill($bln1, $tbl_tbo2_bln, $region);
                      if (($kertisdbl + $kertisdhi_2022) == 0 or ($tbotisdbl + $totisdhi_2022) == 0) {
                        $sdbi_2022 = 0;
                      } else {
                        $sdbi_2022 = (($kertisdbl + $kertisdhi_2022) / ($tbotisdbl + $totisdhi_2022)) * 100;
                      }

                      $sdhi = growth($sdhi_2023, $sdhi_2022);

                      $sdbi = growth($sdbi_2023, $sdbi_2022);


                      if ($type == 'all') {
                        $data_ker[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                        $data_ker[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 2, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_ker[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_ker[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 2, ',', '.')];
                      } else {
                        $data_ker[$key]['keterangan'] = [];
                      }
                    }
                  }
                }
              }

              $subject3 = [
                ['type' => '1', 'url' => $url_pengolahan . 'mill_process1', 'subject' => 'TBS Terima', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Ton'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Ton'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Ton']]],
                ['type' => '2', 'url' => $url_pengolahan . 'mill_process1', 'subject' => 'TBS Olah', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Ton'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Ton'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Ton']]],
                ['type' => '3', 'url' => $url_pengolahan . 'mill_process1', 'subject' => 'Restan Olah', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Ton']]],
                ['type' => '4', 'url' => $url_pengolahan . 'tbl_mill_palmproduct',  'subject' => 'Aktual CPO ' . $thn2, 'keterangan' => [['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Ton'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Ton']]],
                ['type' => '5', 'url' => $url_pengolahan . 'tbl_mill_palmproduct', 'subject' => 'Aktual CPO ' . $thn1, 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Ton'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Ton'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Ton']]],
                ['type' => '6', 'url' => $url_pengolahan . 'tbl_mill_palmproduct',  'subject' => 'Budget CPO ' . $thn1, 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Ton'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Ton'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Ton']]],
                ['type' => '7', 'subject' => 'Pencapaian Budget', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => '%'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => '%']]],
                ['type' => '8', 'subject' => 'CPO ' . $thn1 . ' vs ' . $thn2, 'keterangan' => [
                  ['type' => 'hi', 'ket' => 'Hi', 'sat' => '%'],
                  ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'],
                  ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => '%']
                ]],
                ['type' => '9', 'url' => $url_pengolahan . 'tbl_mill_palmproduct', 'subject' => 'Aktual Kernel ' . $thn2, 'keterangan' => [['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Ton'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Ton']]],
                ['type' => '10', 'url' => $url_pengolahan . 'tbl_mill_palmproduct',  'subject' => 'Aktual Kernel ' . $thn1, 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Ton'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Ton'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Ton']]],
                ['type' => '11', 'url' => $url_pengolahan . 'tbl_mill_palmproduct', 'subject' => 'Budget Kernel ' . $thn1, 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Ton'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Ton'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Ton']]],
                ['type' => '12', 'subject' => 'Pencapaian Budget', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => '%'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => '%']]],
                ['type' => '13', 'subject' => 'Kernel ' . $thn1 . ' vs ' . $thn2, 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => '%'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => '%']]],
              ];



              $data_palm = [];
              foreach ($subject3 as $key => $val) {
                $data_palm[$key] = ['type' => $val['type'], 'url' => $val['url'], 'subject' => $val['subject']];
                foreach ($val['keterangan'] as $k => $val2) {
                  if ($type == 'all') {
                    $data_palm[$key]['keterangan'][] = ['type' => $val2['type'], 'ket' => $val2['ket'], 'satuan' => $val2['sat']];
                  } elseif (substr($val2['type'], 0, 4) == $type) {
                    $data_palm[$key]['keterangan'][] = ['type' => $val2['type'], 'ket' => $val2['ket'], 'satuan' => $val2['sat']];
                  } else {
                    $data_palm[$key]['keterangan'][$k] = [];
                  }

                  $hi - 0;
                  $sdhi = 0;
                  $sdbi = 0;
                  foreach ($data_region as $row) {
                    $region = $row['nama_region'];
                    if ($val['type'] == '1') {
                      $hi = get_sum_hi_mill($ptg1, $tbl_tbs_terima, $region);
                      $sdhi = get_sum_tsdhi_mill($w0, $tbl_tbs_terima, $region);
                      $sbi = get_sum_sbi_mill($bln1, $tbl_tbs_terima_bln, $region);
                      $sdbi = $sbi + $sdhi;
                      if ($type == 'hi') {
                        $data_palm[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 0, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 0, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 0, ',', '.')];
                      } else {
                        $data_palm[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '2') {
                      $hi = get_sum_hi_mill($ptg1, $tbl_tbo1, $region);
                      $sdhi = get_sum_tsdhi_mill($w0, $tbl_tbo1, $region);
                      $sbi = get_sum_sbi_mill($bln1, $tbl_tbo1_bln, $region);
                      $sdbi = $sbi + $sdhi;

                      if ($type == 'hi') {
                        $data_palm[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 0, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 0, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 0, ',', '.')];
                      } else {
                        $data_palm[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '3') {
                      $hi = get_sum_hi_mill($ptg1, $tbl_restan_olah, $region);

                      if ($type == 'all') {
                        $data_palm[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 0, ',', '.')];
                      } elseif ($type == 'hi') {
                        $data_palm[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 0, ',', '.')];
                      } else {
                        $data_palm[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '4') {
                      $sdhi = get_sum_tsdhi_mill($w0, $tbl_cpo2, $region);
                      $sbi = get_sum_sbi_mill($bln1, $tbl_cpo_bln2, $region);
                      $sdbi = $sbi + $sdhi;

                      if ($type == 'all') {
                        $data_palm[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 0, ',', '.')];
                        $data_palm[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 0, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 0, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 0, ',', '.')];
                      } else {
                        $data_palm[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '5') {
                      $hi = get_sum_hi_mill($ptg1, $tbl_cpo1, $region);
                      $sdhi = get_sum_tsdhi_mill($w0, $tbl_cpo1, $region);
                      $sbi = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $region);
                      $sdbi = $sbi + $sdhi;

                      if ($type == 'hi') {
                        $data_palm[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 0, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 0, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 0, ',', '.')];
                      } else {
                        $data_palm[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '6') {
                      $hi = get_sum_hi_mill($ptg1, $tbl_budget_cpo, $region);
                      $sdhi = get_sum_tsdhi_mill($w0, $tbl_budget_cpo, $region);
                      $sbi = get_sum_sbi_mill($bln1, $tbl_budget_cpo_bln, $region);
                      $sdbi = $sbi + $sdhi;
                      if ($type == 'hi') {
                        $data_palm[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 0, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 0, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 0, ',', '.')];
                      } else {
                        $data_palm[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '7') {
                      $cpo = get_sum_hi_mill($ptg1, $tbl_cpo1, $region);
                      $budget_cpo = get_sum_hi_mill($ptg1, $tbl_budget_cpo, $region);
                      $hi = ach($cpo, $budget_cpo);
                      $sdhi_cpo = get_sum_tsdhi_mill($w0, $tbl_cpo1, $region);
                      $sdhi_budget = get_sum_tsdhi_mill($w0, $tbl_budget_cpo, $region);
                      $sbi_cpo = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $region);
                      $sbi_budget = get_sum_sbi_mill($bln1, $tbl_budget_cpo_bln, $region);
                      $sdhi = ach($sdhi_cpo, $sdhi_budget);
                      $sdbi_cpo = $sbi_cpo + $sdhi_cpo;
                      $sdbi_budget = $sbi_budget + $sdhi_budget;
                      $sdbi = ach($sdbi_cpo, $sdbi_budget);

                      if ($type == 'hi') {
                        $data_palm[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 2, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 2, ',', '.')];
                      } else {
                        $data_palm[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '8') {
                      // $hi1 = get_sum_hi_mill($ptg1, $tbl_cpo1, $region);
                      // $hi2 = get_sum_hi_mill($ptg1, $tbl_cpo2, $region);

                      // $hi = growth($hi1, $hi2);

                      $sbi_cpo1 = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $region);
                      $sdhi_cpo1 = get_sum_tsdhi_mill($w0, $tbl_cpo1, $region);
                      $sbi1 = $sbi_cpo1 + $sdhi_cpo1;

                      $sbi_cpo2 = get_sum_sbi_mill($bln1, $tbl_cpo_bln2, $region);
                      $sdhi_cpo2 = get_sum_tsdhi_mill($w0, $tbl_cpo2, $region);
                      $sbi2 = $sbi_cpo2 + $sdhi_cpo2;

                      $sdhi = growth($sdhi_cpo1, $sdhi_cpo2);
                      $sdbi = growth($sbi1, $sbi2);



                      // if ($type == 'hi') {
                      //   $data_palm[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 2, ',', '.')];
                      // } else
                      if ($type == 'sdhi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 2, ',', '.')];
                      } else {
                        $data_palm[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '9') {
                      $sdhi = get_sum_tsdhi_mill($w0, $tbl_ker2, $region);
                      $sbi = get_sum_sbi_mill($bln1, $tbl_ker2_bln, $region);
                      $sdbi = $sbi + $sdhi;
                      if ($type == 'all') {
                        $data_palm[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 0, ',', '.')];
                        $data_palm[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 0, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 0, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 0, ',', '.')];
                      } else {
                        $data_palm[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '10') {
                      $hi = get_sum_hi_mill($ptg1, $tbl_ker1, $region);
                      $sdhi = get_sum_tsdhi_mill($w0, $tbl_ker1, $region);
                      $rata2 = $sdhi / $w0;
                      $sbi = get_sum_sbi_mill($bln1, $tbl_ker1_bln, $region);
                      $sdbi = $sbi + $sdhi;

                      if ($type == 'hi') {
                        $data_palm[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 0, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 0, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 0, ',', '.')];
                      } else {
                        $data_palm[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '11') {
                      $hi = get_sum_hi_mill($ptg1, $tbl_budget_kernel, $region);
                      $sdhi = get_sum_tsdhi_mill($w0, $tbl_budget_kernel, $region);
                      $sbi = get_sum_sbi_mill($bln1, $tbl_budget_kernel_bln, $region);
                      $sdbi = $sbi + $sdhi;


                      if ($type == 'hi') {
                        $data_palm[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 0, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 0, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 0, ',', '.')];
                      } else {
                        $data_palm[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '12') {
                      $ker = get_sum_hi_mill($ptg1, $tbl_ker1, $region);
                      $budget_kernel = get_sum_hi_mill($ptg1, $tbl_budget_kernel, $region);
                      $hi = ach($ker, $budget_kernel);

                      $sdhi_kernel = get_sum_tsdhi_mill($w0, $tbl_ker1, $region);
                      $sdhi_kernel = get_sum_tsdhi_mill($w0, $tbl_ker1, $region);
                      $sdhi_budget = get_sum_tsdhi_mill($w0, $tbl_budget_kernel, $region);
                      $sbi_kernel = get_sum_sbi_mill($bln1, $tbl_ker1_bln, $region);
                      $sbi_budget = get_sum_sbi_mill($bln1, $tbl_budget_kernel_bln, $region);
                      $hi_hl = ach($hi_hl_kernel, $budget) * 100;
                      $sdhi = ach($sdhi_kernel, $sdhi_budget);
                      $sdbi_kernel = $sbi_kernel + $sdhi_kernel;
                      $sdbi_budget = $sbi_budget + $sdhi_budget;
                      $sdbi = ach($sdbi_kernel, $sdbi_budget);

                      if ($type == 'hi') {
                        $data_palm[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 2, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 2, ',', '.')];
                      } else {
                        $data_palm[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '13') {
                      // $hi1 = get_sum_hi_mill($ptg1, $tbl_ker1, $region);
                      // $hi2 = get_sum_hi_mill($ptg1, $tbl_ker2, $region);
                      // if ($hi1 == 0 || $hi2 == 0) {
                      //   $hi = 0;
                      // } else {
                      //   $hi = (($hi1 - $hi2) / $hi2) * 100;
                      // }

                      $sbi_kernel1 = get_sum_sbi_mill($bln1, $tbl_ker1_bln, $region);
                      $sdhi_kernel1 = get_sum_tsdhi_mill($w0, $tbl_ker1, $region);
                      $sbi1 = $sbi_kernel1 + $sdhi_kernel1;

                      $sbi_kernel2 = get_sum_sbi_mill($bln1, $tbl_ker2_bln, $region);
                      $sdhi_kernel2 = get_sum_tsdhi_mill($w0, $tbl_ker2, $region);
                      $sbi2 = $sbi_kernel2 + $sdhi_kernel2;

                      $sdhi = growth($sdhi_kernel1, $sdhi_kernel2);
                      $sdbi = growth($sbi1, $sbi2);


                      // if ($type == 'hi') {
                      //   $data_palm[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 2, ',', '.')];
                      // } else
                      if ($type == 'sdhi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_palm[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 2, ',', '.')];
                      } else {
                        $data_palm[$key]['keterangan'] = [];
                      }
                    }
                  }
                }
              }

              $subject4 = [
                ['type' => '1', 'url' => $url_pengolahan . 'tbl_mill_process', 'subject' => 'Kapasitas Terpasang', 'sat' => 'Tph', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Tph'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Tph'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Tph']]],
                ['type' => '2', 'url' => $url_pengolahan . 'tbl_mill_process', 'subject' => 'Throughput', 'sat' => 'Tph', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Tph'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => 'Tph'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => 'Tph']]],
                ['type' => '3', 'url' => $url_pengolahan . 'tbl_mill_process', 'subject' => 'Pencapaian', 'sat' => '%', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => 'Tph'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => '%']]],
                ['type' => '4', 'url' => $url_pengolahan . 'tbl_mill_process', 'subject' => 'Utilitas', 'sat' => '%', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => '%'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => '%']]],
                ['type' => '5', 'url' => $url_pengolahan . 'tbl_mill_ffa', 'subject' => 'FFA Produksi', 'sat' => '%', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => '%'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => '%']]],
                ['type' => '6', 'url' => $url_pengolahan . 'tbl_mill_cpolosess', 'subject' => 'Oil Losses', 'sat' => '%', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => '%'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => '%']]],
                ['type' => '7', 'url' => $url_pengolahan . 'tbl_mill_kerlosess', 'subject' => 'Kernel Losses', 'sat' => '%', 'keterangan' => [['type' => 'hi', 'ket' => 'Hi', 'sat' => '%'], ['type' => 'sdhi', 'ket' => 'sdHi', 'sat' => '%'], ['type' => 'sdbi', 'ket' => 'sdBi', 'sat' => '%']]],
              ];



              $data_mill = [];
              foreach ($subject4 as $key => $val) {
                $data_mill[$key] = ['type' => $val['type'], 'url' => $val['url'], 'subject' => $val['subject'], 'satuan' => $val['sat']];
                foreach ($val['keterangan'] as $k => $val2) {
                  if ($type == 'all') {
                    $data_mill[$key]['keterangan'][] = ['type' => $val2['type'], 'ket' => $val2['ket'], 'satuan' => $val2['sat']];
                  } elseif (substr($val2['type'], 0, 4) == $type) {
                    $data_mill[$key]['keterangan'][] = ['type' => $val2['type'], 'ket' => $val2['ket'], 'satuan' => $val2['sat']];
                  } else {
                    $data_mill[$key]['keterangan'][$k] = [];
                  }
                  $hi = 0;
                  $sdhi = 0;
                  $sdbi = 0;
                  foreach ($data_region as $row) {
                    $region = $row['nama_region'];

                    $stot = stot2($rg2, $region);
                    if ($val['type'] == '1') {
                      $budget_throughput = get_sum_bgt_mill($tbl_budget_throughput, $region);
                      if ($type == 'hi') {
                        $data_mill[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($budget_throughput, 0, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_mill[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($budget_throughput, 0, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_mill[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($budget_throughput, 0, ',', '.')];
                      } else {
                        $data_mill[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '2') {
                      $tph_hi = 0;
                      $tph_sdhi = 0;
                      $tph_sdbi = 0;
                      foreach ($stot as $atot) {
                        $mill = $atot['nama_region'];
                        $th = get_esum_hi_mill($ptg1, $tbl_throughput, $mill);
                        $tph_hi += $th;
                        $shi = get_esum_hi_mill($ptg1, $tbl_throughput_sdhi, $mill);
                        $tph_sdhi += $shi;

                        $th = get_esum_hi_mill($ptg1, $tbl_throughput_sdbi, $mill);
                        $tph_sdbi += $th;
                      }
                      $hi = $tph_hi;
                      $sdhi = $tph_sdhi;
                      $sdbi = $tph_sdbi;

                      if ($type == 'hi') {
                        $data_mill[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 0, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_mill[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 0, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_mill[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 0, ',', '.')];
                      } else {
                        $data_mill[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '3') {
                      $budget_throughput = get_sum_bgt_mill($tbl_budget_throughput, $region);
                      $tph_hi = 0;
                      $tph_sdhi = 0;
                      $tph_sdbi = 0;
                      foreach ($stot as $atot) {
                        $mill = $atot['nama_region'];
                        $th = get_esum_hi_mill($ptg1, $tbl_throughput, $mill);
                        $tph_hi += $th;
                        $shi = get_esum_hi_mill($ptg1, $tbl_throughput_sdhi, $mill);
                        $tph_sdhi += $shi;

                        $th = get_esum_hi_mill($ptg1, $tbl_throughput_sdbi, $mill);
                        $tph_sdbi += $th;
                      }
                      $hi = ach($tph_hi, $budget_throughput);
                      $sdhi = ach($tph_sdhi, $budget_throughput);
                      $sdbi = ach($tph_sdbi, $budget_throughput);


                      if ($type == 'hi') {
                        $data_mill[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 2, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_mill[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_mill[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 2, ',', '.')];
                      } else {
                        $data_mill[$key]['keterangan'] = [];
                      }
                    } elseif ($val['type'] == '4') {

                      if ($region == 'BGA' || substr($region, 0, 3) == 'KAL' || substr($region, 0, 3) == 'RIA' || substr($region, 0, 3) == 'MDO') {
                        $hi = get_esum_hi_mill_avg($ptg1, $tbl_utilitas, $region);
                        $hrt = hol_mill($region);
                      } else {
                        $xx = 0;
                        foreach ($stot as $atot) {
                          $mill = $atot['nama_region'];
                          $th = get_esum_hi_mill_avg($ptg1, $tbl_utilitas, $mill);
                          $xx += $th;
                        }
                        $hi = $xx;
                        $hrt = 1;
                      }

                      $u1 = 0;
                      $u2 = 0;
                      $h1 = 0;
                      $h2 = 0;
                      $budget_throughput = get_sum_bgt_mill($tbl_budget_throughput, $region);
                      foreach ($stot as $atot) {
                        $mill = $atot['nama_region'];

                        $utl_sdhi = sum_tsdhi_mill($w0, $tbl_tbo1, $mill);
                        $utl_bln = sum_sbi_mill($bln1, $tbl_tbo1_bln, $mill);
                        $hrol_sdhi = sum_tsdhi_mill($w0, $tbl_hrol, $mill);
                        $hrol_bln = sum_sbi_mill($bln1, $tbl_hrol_bln, $mill);
                        $u1 += $utl_sdhi;
                        $h1 += $hrol_sdhi;
                        $tbsatisdhi = $u1;
                        $hriatisdhi = $h1;
                        $hariti_sdhi = $hriatisdhi / $hrt;

                        if ($tbsatisdhi == 0 or $hariti_sdhi == 0 or $budget_throughput == 0) {
                          $actual_utilitas = 0;
                        } else {
                          $actual_utilitas = ($tbsatisdhi / (20 * $hariti_sdhi * $budget_throughput)) * 100;
                        }

                        $u2 += $utl_bln;
                        $h2 += $hrol_bln;
                        $tbsatisdbi = $u2 + $u1;
                        $hriatisdbi = $h2 + $h1;
                        $hariti_sdbi = $hriatisdbi / $hrt;
                        if ($tbsatisdbi == 0 or $hariti_sdbi == 0 or $budget_throughput == 0) {
                          $utilitas_thi = 0;
                        } else {
                          $utilitas_thi = ($tbsatisdbi / (20 * $hariti_sdbi * $budget_throughput)) * 100;
                        }
                      }

                      $sdhi = $actual_utilitas;
                      $sdbi = $utilitas_thi;


                      if ($type == 'hi') {
                        $data_mill[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 2, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_mill[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_mill[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 2, ',', '.')];
                      }
                    } elseif ($val['type'] == '5') {
                      $x1 = 0;
                      $x2 = 0;
                      $x3 = 0;
                      foreach ($stot as $long => $atot) {
                        $mill = $atot['nama_region'];
                        $cposd = get_sum_tsdhi_mill($w0, $tbl_cpo1, $mill);
                        $cposl = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $mill);

                        $a = get_sum_hi_mill($ptg1, $tbl_ffa, $mill);
                        $x1 += ($cposd + $cposl) * $a;

                        $b = get_sum_hi_mill($ptg1, $tbl_ffa_sdhi, $mill);
                        $x2 += ($cposd + $cposl) * $b;

                        $c = get_sum_hi_mill($ptg1, $tbl_ffa_sbi, $mill);
                        $x3 += ($cposd + $cposl) * $c;
                      }
                      $cposd = get_sum_tsdhi_mill($w0, $tbl_cpo1, $region);
                      $cposl = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $region);
                      $cpsumb = $cposd + $cposl;
                      $hi = pembagian($x1, $cpsumb);
                      $sdhi = pembagian($x2, $cpsumb);
                      $sdbi = pembagian($x3, $cpsumb);


                      if ($type == 'hi') {
                        $data_mill[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 2, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_mill[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_mill[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 2, ',', '.')];
                      }
                    } elseif ($val['type'] == '6') {
                      $hi = get_esum_hi_mill($ptg1, $tbl_oil_loses, $region);
                      $sdhi = get_esum_hi_mill($ptg1, $tbl_oil_loses_sdhi, $region);
                      $sdbi = get_esum_hi_mill($ptg1, $tbl_oil_loses_sdbi, $region);
                      if ($type == 'hi') {
                        $data_mill[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 2, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_mill[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_mill[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($sdbi, 2, ',', '.')];
                      }
                    } elseif ($val['type'] == '7') {
                      $x3 = 0;
                      $x4 = 0;
                      $x5 = 0;
                      foreach ($stot as $long => $atot) {
                        $mill = $atot['nama_region'];
                        $cposd = get_sum_tsdhi_mill($w0, $tbl_cpo1, $mill);
                        $cposl = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $mill);
                        $c = get_sum_hi_mill($ptg1, $tbl_kernel_loses, $mill);
                        $x3 += ($cposd + $cposl) * $c;
                        $d = get_sum_hi_mill($ptg1, $tbl_kernel_loses_sdhi, $mill);
                        $x4 += ($cposd + $cposl) * $d;

                        $d = get_sum_hi_mill($ptg1, $tbl_kernel_loses_sdbi, $mill);
                        $x5 += ($cposd + $cposl) * $d;
                      }
                      $cposd = get_sum_tsdhi_mill($w0, $tbl_cpo1, $region);
                      $cposl = get_sum_sbi_mill($bln1, $tbl_cpo_bln1, $region);

                      $cpsumb = $cposd + $cposl;

                      $hi = pembagian($x3, $cpsumb);
                      $sdhi = pembagian($x4, $cpsumb);
                      $sdbi = pembagian($x5, $cpsumb);

                      if ($type == 'hi') {
                        $data_mill[$key]['keterangan'][$k]['data_hi'][] = ['hi' => number_format($hi, 2, ',', '.')];
                      } elseif ($type == 'sdhi') {
                        $data_mill[$key]['keterangan'][$k]['data_sdhi'][] = ['sdhi' => number_format($sdhi, 2, ',', '.')];
                      } elseif ($type == 'sdbi') {
                        $data_mill[$key]['keterangan'][$k]['data_sdbi'][] = ['sdbi' => number_format($hi, 2, ',', '.')];
                      }
                    }
                  }
                }
              }

              $subject5 = [
                ['type' => '1', 'url' => $url_pengolahan . 'tbl_mill_stock', 'subject' => 'Stock CPO', 'sat' => 'Ton'],
                ['type' => '2', 'url' => $url_pengolahan . 'tbl_mill_stock', 'subject' => 'Outspace', 'sat' => 'Ton'],
                ['type' => '3', 'subject' => 'FFA', 'sat' => 'Ton'],
                ['type' => '4', 'url' => $url_pengolahan . 'tbl_mill_stock', 'subject' => 'Stock Kernel', 'sat' => 'Ton'],
                // ['type' => '5', 'subject' => 'Outspace', 'sat' => 'Ton'],
                // ['type' => '6', 'subject' => 'FFA', 'sat' => 'Ton'],
              ];


              $data_stock = [];
              foreach ($subject5 as $key => $val) {
                $data_stock[$key] = ['type' => $val['type'], 'url' => $val['url'], 'subject' => $val['subject'], 'satuan' => $val['sat']];
                $hi - 0;
                foreach ($data_region as $row) {
                  $region = $row['nama_region'];
                  if ($val['type'] == '1') {
                    $outspace = get_sum_hi_mill($ptg1, $tbl_cpo_outspace, $region);
                    $inspace = get_sum_hi_mill($ptg1, $tbl_cpo_inspace, $region);
                    $hi = $inspace + $outspace;
                    $data_stock[$key]['data_hi'][] = ['hi' => number_format($hi, 0, ',', '.')];
                  } elseif ($val['type'] == '2') {
                    $hi = get_sum_hi_mill($ptg1, $tbl_cpo_outspace, $region);
                    $data_stock[$key]['data_hi'][] = ['hi' => number_format($hi, 0, ',', '.')];
                  } elseif ($val['type'] == '3') {
                    $hi = 0;
                    $data_stock[$key]['data_hi'][] = ['hi' => number_format($hi, 0, ',', '.')];
                  } elseif ($val['type'] == '4') {
                    $hi = get_sum_hi_mill($ptg1, $tbl_kernel, $region);
                    $data_stock[$key]['data_hi'][] = ['hi' => number_format($hi, 0, ',', '.')];
                    // } elseif ($val['type'] == '5') {
                    //   $hi = 0;
                    //   $data_stock[$key]['data_hi'][] = ['hi' => number_format($hi, 0, ',', '.')];
                    // } elseif ($val['type'] == '6') {
                    //   $hi = 0;
                    //   $data_stock[$key]['data_hi'][] = ['hi' => number_format($hi, 0, ',', '.')];
                  }
                }
              }
              ?>

              <tr class="fw-bold" style="border: 1px solid black">
                <td class="td" style="vertical-align:middle;text-align:left;background-color:#FFC" colspan="<?= $count_rows + 4 ?>">OER PERFORMANCE</td>
              </tr>

              <?php
              foreach ($data_oer as $k => $row) {
                $count = count($row['keterangan']);
                if ($count != 0 && $type == 'hi') {
                  $number = $k;
                } else {
                  $number = $k + 1;
                }
                if ($count != 0) {

                  if ($row['type'] == '4' || $row['type'] == '5') {
                    $bold = 'bold';
                    $bg = '#CFF';
                  } else {
                    $bold = '';
                    $bg = '#FFF';
                  }
              ?>
                  <tr style="font-weight:<?= $bold ?>;background-color:<?= $bg ?>">
                    <td class="td1" style="vertical-align:middle;text-align:left;" rowspan="<?= $count + 1 ?>"><?= $number ?></td>
                    <?php
                    if ($row['url'] != '') {
                    ?>
                      <td nowrap class="td2" style="vertical-align:middle;text-align:left;background-color:<?= $bg ?>" rowspan="<?= $count + 1 ?>">
                        <a target="_blank" href="<?= $row['url'] ?>"><?= $row['subject'] ?>
                        </a>
                      </td>
                    <?php
                    } else {
                    ?>
                      <td nowrap class="td2" style="vertical-align:middle;text-align:left;background-color:<?= $bg ?>" rowspan="<?= $count + 1 ?>"><?= $row['subject'] ?></td>
                    <?php
                    }
                    ?>


                    <?php
                    foreach ($row['keterangan'] as $row2) {

                    ?>
                  <tr style="font-weight:<?= $bold ?>;background-color:<?= $bg ?>">
                    <?php if ($row2['type'] !== NULL) { ?>
                      <!-- <td class=" td3 text-right" style="background-color:<?= $bg ?>"><?= $row2['ket'] ?></td> -->
                      <td class="text-center td3" style="background-color:<?= $bg ?>"><?= $row2['satuan'] ?></td>
                      <?php
                      }
                      if ($row2['type'] == 'hi') {
                        $hi_color = '';
                        $text_color_hi = '';
                        foreach ($row2['data_hi'] as $val) {
                          if ($row['type'] == '4') {
                            if ($val['hi'] == '0' || $val['hi'] == '0,00') {
                              $hi_color = $bg;
                              $text_color_hi = '#000';
                            } elseif ($val['hi'] < 90) {
                              $hi_color = 'red';
                              $text_color_hi = 'white';
                            } elseif ($val['hi'] > 99) {
                              $hi_color = 'lime';
                              $text_color_hi = 'black';
                            } else {
                              $hi_color = 'yellow';
                              $text_color_hi = 'black';
                            }
                          } elseif ($row['type'] == '5') {
                            if ($val['hi'] == '0' || $val['hi'] == '0,00') {
                              $hi_color = $bg;
                              $text_color_hi = '#000';
                            } elseif ($val['hi'] < -10) {
                              $hi_color = 'red';
                              $text_color_hi = 'white';
                            } elseif ($val['hi'] > 0) {
                              $hi_color = 'lime';
                              $text_color_hi = 'black';
                            } else {
                              $hi_color = 'yellow';
                              $text_color_hi = 'black';
                            }
                          }
                      ?>
                        <td style="vertical-align:middle;text-align:right;background-color:<?= $hi_color  ?>;color:<?= $text_color_hi ?>"><?= $val['hi'] == '0' || $val['hi'] == '0,00' ? '' : $val['hi'] ?></td>
                      <?php }
                      }
                      if ($row2['type'] == 'sdhi') {
                        $sdhi_color = '';
                        $text_color_sdhi = '';
                        foreach ($row2['data_sdhi'] as $val) {

                          if ($row['type'] == '4') {
                            if ($val['sdhi'] == '0' || $val['sdhi'] == '0,00') {
                              $sdhi_color = $bg;
                              $text_color_sdhi = '#000';
                            } elseif ($val['sdhi'] < 90) {
                              $sdhi_color = 'red';
                              $text_color_sdhi = 'white';
                            } elseif ($val['sdhi'] > 99) {
                              $sdhi_color = 'lime';
                              $text_color_sdhi = 'black';
                            } else {
                              $sdhi_color = 'yellow';
                              $text_color_sdhi = 'black';
                            }
                          } elseif ($row['type'] == '5') {
                            if ($val['sdhi'] == '0' || $val['sdhi'] == '0,00') {
                              $sdhi_color = $bg;
                              $text_color_sdhi = '#000';
                            } elseif ($val['sdhi'] < -10) {
                              $sdhi_color = 'red';
                              $text_color_sdhi = 'white';
                            } elseif ($val['sdhi'] > 0) {
                              $sdhi_color = 'lime';
                              $text_color_sdhi = 'black';
                            } else {
                              $sdhi_color = 'yellow';
                              $text_color_sdhi = 'black';
                            }
                          }
                      ?>
                        <td style="vertical-align:middle;text-align:right;background-color:<?= $sdhi_color ?>;color:<?= $text_color_sdhi ?>"><?= $val['sdhi'] == '0' || $val['sdhi'] == '0,00' ? '' : $val['sdhi']  ?></td>
                      <?php }
                      }
                      if ($row2['type'] == 'sdbi') {
                        $sdbi_color = '';
                        $text_color_sdbi = '';
                        foreach ($row2['data_sdbi'] as $val) {
                          if ($row['type'] == '4') {
                            if ($val['sdbi'] == '0' || $val['sdbi'] == '0,00') {
                              $sdbi_color = $bg;
                              $text_color_sdbi = '#000';
                            } elseif ($val['sdbi'] < 90) {
                              $sdbi_color = 'red';
                              $text_color_sdbi = 'white';
                            } elseif ($val['sdbi'] > 99) {
                              $sdbi_color = 'lime';
                              $text_color_sdbi = 'black';
                            } else {
                              $sdbi_color = 'yellow';
                              $text_color_sdbi = 'black';
                            }
                          } elseif ($row['type'] == '5') {
                            if ($val['sdbi'] == '0' || $val['sdbi'] == '0,00') {
                              $sdbi_color = $bg;
                              $text_color_sdbi = '#000';
                            } elseif ($val['sdbi'] < -10) {
                              $sdbi_color = 'red';
                              $text_color_sdbi = 'white';
                            } elseif ($val['sdbi'] > 0) {
                              $sdbi_color = 'lime';
                              $text_color_sdbi = 'black';
                            } else {
                              $sdbi_color = 'yellow';
                              $text_color_sdbi = 'black';
                            }
                          }
                      ?>
                        <td style="vertical-align:middle;text-align:right;background-color:<?= $sdbi_color ?>;color:<?= $text_color_sdbi ?>"><?= $val['sdbi'] == '0' || $val['sdbi'] == '0,00' ? '' : $val['sdbi']  ?></td>
                    <?php }
                      } ?>
                  </tr>
                <?php } ?>
                </tr>
            <?php
                }
              } ?>

            <tr class="fw-bold" style="border: 1px solid black">
              <td class="td" style="vertical-align:middle;text-align:left;background-color:#FFC" colspan="<?= $count_rows + 4 ?>">KER PERFORMANCE</td>
            </tr>

            <?php
            foreach ($data_ker as $k => $row) {
              $count = count($row['keterangan']);
              if ($count != 0 && $type == 'hi') {
                $number = $k;
              } else {
                $number = $k + 1;
              }
              if ($count != 0) {
                if ($row['type'] == '4' || $row['type'] == '5') {
                  $bold = 'bold';
                  $bg = '#CFF';
                } else {
                  $bold = '';
                  $bg = '#FFF';
                }
            ?>
                <tr style="font-weight:<?= $bold ?>;background-color:<?= $bg ?>">
                  <td class=" td1" style="vertical-align:middle;text-align:left;" rowspan="<?= $count + 1 ?>"><?= $number ?></td>
                  <?php
                  if ($row['url'] != '') {
                  ?>
                    <td nowrap class=" td2" style="vertical-align:middle;text-align:left;background-color:<?= $bg ?>" rowspan="<?= $count + 1 ?>">
                      <a target="_blank" href="<?= $row['url'] ?>"><?= $row['subject'] ?>
                      </a>
                    </td>
                  <?php
                  } else {
                  ?>
                    <td nowrap class=" td2" style="vertical-align:middle;text-align:left;background-color:<?= $bg ?>" rowspan="<?= $count + 1 ?>"><?= $row['subject'] ?></td>
                  <?php
                  }
                  ?>
                  <?php

                  foreach ($row['keterangan'] as $row2) {
                  ?>
                <tr style="font-weight:<?= $bold ?>;background-color:<?= $bg ?>">
                  <?php if ($row2['type'] !== NULL) { ?>
                    <!-- <td class=" td3 text-right" style="background-color:<?= $bg ?>"><?= $row2['ket'] ?></td> -->
                    <td class="text-center  td3" style="font-weight:<?= $bold ?>;background-color:<?= $bg ?>"><?= $row2['satuan'] ?></td>
                    <?php
                    }
                    if ($row2['type'] == 'hi') {
                      $hi_color = '';
                      $text_color_hi = '';
                      foreach ($row2['data_hi'] as $val) {

                        if ($row['type'] == '4') {
                          if ($val['hi'] == '0' || $val['hi'] == '0,00') {
                            $hi_color = $bg;
                            $text_color_hi = '#000';
                          } elseif ($val['hi'] < 90) {
                            $hi_color = 'red';
                            $text_color_hi = 'white';
                          } elseif ($val['hi'] > 99) {
                            $hi_color = 'lime';
                            $text_color_hi = 'black';
                          } else {
                            $hi_color = 'yellow';
                            $text_color_hi = 'black';
                          }
                        } elseif ($row['type'] == '5') {
                          if ($val['hi'] == '0' || $val['hi'] == '0,00') {
                            $hi_color = $bg;
                            $text_color_hi = '#000';
                          } elseif ($val['hi'] < -10) {
                            $hi_color = 'red';
                            $text_color_hi = 'white';
                          } elseif ($val['hi'] > 0) {
                            $hi_color = 'lime';
                            $text_color_hi = 'black';
                          } else {
                            $hi_color = 'yellow';
                            $text_color_hi = 'black';
                          }
                        }
                    ?>
                      <td style="vertical-align:middle;text-align:right;background-color:<?= $hi_color ?>;color:<?= $text_color_hi ?>"><?= $val['hi'] == '0' || $val['hi'] == '0,00' ? '' : $val['hi']  ?></td>
                    <?php }
                    }
                    if ($row2['type'] == 'sdhi') {
                      $sdhi_color = '';
                      $text_color_sdhi = '';
                      foreach ($row2['data_sdhi'] as $val) {
                        if ($row['type'] == '4') {
                          if ($val['sdhi'] == '0' || $val['sdhi'] == '0,00') {
                            $sdhi_color = $bg;
                            $text_color_sdhi = '#000';
                          } elseif ($val['sdhi'] < 90) {
                            $sdhi_color = 'red';
                            $text_color_sdhi = 'white';
                          } elseif ($val['sdhi'] > 99) {
                            $sdhi_color = 'lime';
                            $text_color_sdhi = 'black';
                          } else {
                            $sdhi_color = 'yellow';
                            $text_color_sdhi = 'black';
                          }
                        } elseif ($row['type'] == '5') {

                          if ($val['sdhi'] == '0' || $val['sdhi'] == '0,00') {
                            $sdhi_color = $bg;
                            $text_color_hi = '#000';
                          } elseif ($val['sdhi'] < -10) {
                            $sdhi_color = 'red';
                            $text_color_sdhi = 'white';
                          } elseif ($val['sdhi'] > 0) {
                            $sdhi_color = 'lime';
                            $text_color_sdhi = 'black';
                          } else {
                            $sdhi_color = 'yellow';
                            $text_color_sdhi = 'black';
                          }
                        }

                    ?>
                      <td style="vertical-align:middle;text-align:right;background-color:<?= $sdhi_color ?>;color:<?= $text_color_sdhi ?>"><?= $val['sdhi'] == '0' || $val['sdhi'] == '0,00' ? '' : $val['sdhi']  ?></td>
                    <?php }
                    }
                    if ($row2['type'] == 'sdbi') {
                      $sdbi_color = '';
                      $text_color_sdbi = '';
                      foreach ($row2['data_sdbi'] as $val) {
                        if ($row['type'] == '4') {
                          if ($val['sdbi'] == '0' || $val['sdbi'] == '0,00') {
                            $sdbi_color = $bg;
                            $text_color_sdbi = '#000';
                          } elseif ($val['sdbi'] < 90) {
                            $sdbi_color = 'red';
                            $text_color_sdbi = 'white';
                          } elseif ($val['sdbi'] > 99) {
                            $sdbi_color = 'lime';
                            $text_color_sdbi = 'black';
                          } else {
                            $sdbi_color = 'yellow';
                            $text_color_sdbi = 'black';
                          }
                        } elseif ($row['type'] == '5') {
                          if ($val['sdbi'] == '0' || $val['sdbi'] == '0,00') {
                            $sdbi_color = $bg;
                            $text_color_sdbi = '#000';
                          } elseif ($val['sdbi'] < -10) {
                            $sdbi_color = 'red';
                            $text_color_sdbi = 'white';
                          } elseif ($val['sdbi'] > 0) {
                            $sdbi_color = 'lime';
                            $text_color_sdbi = 'black';
                          } else {
                            $sdbi_color = 'yellow';
                            $text_color_sdbi = 'black';
                          }
                        }
                    ?>
                      <td style="vertical-align:middle;text-align:right;background-color:<?= $sdbi_color ?>;color:<?= $text_color_sdbi ?>"><?= $val['sdbi'] == '0' || $val['sdbi'] == '0,00' ? '' : $val['sdbi']  ?></td>
                  <?php }
                    } ?>
                </tr>
              <?php } ?>
              </tr>
          <?php
              }
            } ?>


          <tr class="fw-bold" style="border: 1px solid black">
            <td class="td" style="vertical-align:middle;text-align:left;background-color:#FFC" colspan="<?= $count_rows + 4 ?>">PALM PRODUCT</td>
          </tr>
          <?php
          foreach ($data_palm as $k => $row) {
            $count = count($row['keterangan']);

            if ($count != 0) {
              if ($row['type'] == '7' || $row['type'] == '8' || $row['type'] == '12' || $row['type'] == '13') {
                $bold = 'bold';
                $bg = '#CFF';
              } else {
                $bold = '';
                $bg = '#FFF';
              }
          ?>
              <tr style="font-weight:<?= $bold ?>;background-color:<?= $bg ?>">
                <td class=" td1" style="vertical-align:middle;text-align:left;" rowspan="<?= $count + 1 ?>"><?= $k + 1 ?></td>
                <?php
                if ($row['url'] != '') {
                ?>
                  <td class=" td2" style="vertical-align:middle;text-align:left;background-color:<?= $bg ?>" rowspan="<?= $count + 1 ?>" nowrap>
                    <a target="_blank" href="<?= $row['url'] ?>"><?= $row['subject'] ?>
                    </a>
                  </td>
                <?php
                } else {
                ?>
                  <td nowrap class=" td2" style="vertical-align:middle;text-align:left;background-color:<?= $bg ?>" rowspan="<?= $count + 1 ?>"><?= $row['subject'] ?></td>
                <?php
                }
                ?>

                <?php foreach ($row['keterangan'] as $row2) {

                ?>
              <tr style="font-weight:<?= $bold ?>;background-color:<?= $bg ?>">
                <?php if ($row2['type'] !== NULL) { ?>
                  <!-- <td class=" td3 text-right" style="background-color:<?= $bg ?>"><?= $row2['ket'] ?></td> -->
                  <td class="text-center  td3" style="background-color:<?= $bg ?>"><?= $row2['satuan'] ?></td>
                  <?php
                  }
                  if ($row2['type'] == 'hi') {
                    $hi_color = '';
                    $text_color_hi = '';
                    foreach ($row2['data_hi'] as $val) {
                      if ($row['type'] == '7' || $row['type'] == '12') {
                        if ($val['hi'] == '0' || $val['hi'] == '0,00') {
                          $hi_color = $bg;
                          $text_color_hi = '#000';
                        } elseif ($val['hi'] < 90) {
                          $hi_color = 'red';
                          $text_color_hi = 'white';
                        } elseif ($val['hi'] > 99) {
                          $hi_color = 'lime';
                          $text_color_hi = 'black';
                        } else {
                          $hi_color = 'yellow';
                          $text_color_hi = 'black';
                        }
                      } elseif ($row['type'] == '8' || $row['type'] == '13') {
                        if ($val['hi'] == '0' || $val['hi'] == '0,00') {
                          $hi_color = $bg;
                          $text_color_hi = '#000';
                        } elseif ($val['hi'] < -10) {
                          $hi_color = 'red';
                          $text_color_hi = 'white';
                        } elseif ($val['hi'] > 0) {
                          $hi_color = 'lime';
                          $text_color_hi = 'black';
                        } else {
                          $hi_color = 'yellow';
                          $text_color_hi = 'black';
                        }
                      }
                  ?>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $hi_color  ?>;color:<?= $text_color_hi ?>"><?= $val['hi'] == '0' || $val['hi'] == '0,00' ? '' : $val['hi']  ?></td>
                  <?php }
                  }
                  if ($row2['type'] == 'sdhi') {
                    $sdhi_color = '';
                    $text_color_sdhi = '';
                    foreach ($row2['data_sdhi'] as $val) {

                      if ($row['type'] == '7' || $row['type'] == '12') {
                        if ($val['sdhi'] == '0' || $val['sdhi'] == '0,00') {
                          $sdhi_color = $bg;
                          $text_color_sdhi = '#000';
                        } elseif ($val['sdhi'] < 90) {
                          $sdhi_color = 'red';
                          $text_color_sdhi = 'white';
                        } elseif ($val['sdhi'] > 99) {
                          $sdhi_color = 'lime';
                          $text_color_sdhi = 'black';
                        } else {
                          $sdhi_color = 'yellow';
                          $text_color_sdhi = 'black';
                        }
                      } elseif ($row['type'] == '8' || $row['type'] == '13') {
                        if ($val['sdhi'] == '0' || $val['sdhi'] == '0,00') {
                          $sdhi_color = $bg;
                          $text_color_sdhi = '#000';
                        } elseif ($val['sdhi'] < -10) {
                          $sdhi_color = 'red';
                          $text_color_sdhi = 'white';
                        } elseif ($val['sdhi'] > 0) {
                          $sdhi_color = 'lime';
                          $text_color_sdhi = 'black';
                        } else {
                          $sdhi_color = 'yellow';
                          $text_color_sdhi = 'black';
                        }
                      }

                  ?>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $sdhi_color ?>;color:<?= $text_color_sdhi ?>"><?= $val['sdhi'] == '0' || $val['sdhi'] == '0,00' ? '' : $val['sdhi']  ?></td>
                  <?php }
                  }
                  if ($row2['type'] == 'sdbi') {
                    $sdbi_color = '';
                    $text_color_sdbi = '';
                    foreach ($row2['data_sdbi'] as $val) {
                      if ($row['type'] == '7' || $row['type'] == '12') {
                        if ($val['sdbi'] == '0' || $val['sdbi'] == '0,00') {
                          $sdbi_color = $bg;
                          $text_color_sdbi = '#000';
                        } elseif ($val['sdbi'] < 90) {
                          $sdbi_color = 'red';
                          $text_color_sdbi = 'white';
                        } elseif ($val['sdbi'] > 99) {
                          $sdbi_color = 'lime';
                          $text_color_sdbi = 'black';
                        } else {
                          $sdbi_color = 'yellow';
                          $text_color_sdbi = 'black';
                        }
                      } elseif ($row['type'] == '8' || $row['type'] == '13') {
                        if ($val['sdbi'] == '0' || $val['sdbi'] == '0,00') {
                          $sdbi_color = $bg;
                          $text_color_sdbi = '#000';
                        } elseif ($val['sdbi'] < -10) {
                          $sdbi_color = 'red';
                          $text_color_sdbi = 'white';
                        } elseif ($val['sdbi'] > 0) {
                          $sdbi_color = 'lime';
                          $text_color_sdbi = 'black';
                        } else {
                          $sdbi_color = 'yellow';
                          $text_color_sdbi = 'black';
                        }
                      }
                  ?>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $sdbi_color ?>;color:<?= $text_color_sdbi ?>"><?= $val['sdbi'] == '0' || $val['sdbi'] == '0,00' ? '' : $val['sdbi']  ?></td>
                <?php }
                  } ?>
              </tr>
            <?php } ?>

            </tr>
        <?php
            }
          } ?>

        <tr class="fw-bold" style="border: 1px solid black">
          <td class="td" style="vertical-align:middle;text-align:left;background-color:#FFC" colspan="<?= $count_rows + 4 ?>">MILL QUALITY</td>
        </tr>
        <?php
        foreach ($data_mill as $k => $row) {
          if ($row['type'] == '3' || $row['type'] == '4') {
            $bold = 'bold';
            $bg = '#CFF';
          } else {
            $bold = '';
            $bg = '#fff';
          }
        ?>
          <tr style="font-weight:<?= $bold ?>;background-color:<?= $bg ?>">
            <td class=" td1" style="vertical-align:middle;text-align:left;"><?= $k + 1 ?></td>
            <?php
            if ($row['url'] != '') {
            ?>
              <td class=" td2" style="vertical-align:middle;text-align:left;background-color:<?= $bg ?>" nowrap>
                <a target="_blank" href="<?= $row['url'] ?>"><?= $row['subject'] ?>
                </a>
              </td>
            <?php
            } else {
            ?>
              <td class=" td2" style="vertical-align:middle;text-align:left;background-color:<?= $bg ?>" nowrap><?= $row['subject'] ?></td>
            <?php
            }
            ?>

            <td class=" td3" style="vertical-align:middle;text-align:center;background-color: <?= $bg ?>;"><?= $row['satuan'] ?></td>
            <?php
            foreach ($row['keterangan'] as $row2) {
              if ($row2['type'] == 'hi') {
                $hi_color = '';
                $text_color_hi = '';
                foreach ($row2['data_hi'] as $val) {
                  if ($row['type'] == '3') {
                    if ($val['hi'] == '0' || $val['hi'] == '0,00') {
                      $hi_color = $bg;
                      $text_color_hi = '#000';
                    } elseif ($val['hi'] < 90) {
                      $hi_color = 'red';
                      $text_color_hi = 'white';
                    } elseif ($val['hi'] > 99) {
                      $hi_color = 'lime';
                      $text_color_hi = 'black';
                    } else {
                      $hi_color = 'yellow';
                      $text_color_hi = 'black';
                    }
                  }
            ?>
                  <td class="" style="vertical-align:middle;text-align:right;background-color:<?= $hi_color  ?>;color:<?= $text_color_hi ?>"><?= $val['hi'] == '0' || $val['hi'] == '0,00' ? '' : $val['hi']  ?></td>
                <?php }
              } elseif ($row2['type'] == 'sdhi') {
                $sdhi_color = '';
                $text_color_sdhi = '';
                foreach ($row2['data_sdhi'] as $val) {
                  if ($row['type'] == '3') {
                    if ($val['sdhi'] == '0' || $val['sdhi'] == '0,00') {
                      $sdhi_color = $bg;
                      $text_color_sdhi = '#000';
                    } elseif ($val['sdhi'] < 90) {
                      $sdhi_color = 'red';
                      $text_color_sdhi = 'white';
                    } elseif ($val['sdhi'] > 99) {
                      $sdhi_color = 'lime';
                      $text_color_sdhi = 'black';
                    } else {
                      $sdhi_color = 'yellow';
                      $text_color_sdhi = 'black';
                    }
                  } ?>
                  <td class="" style="vertical-align:middle;text-align:right;background-color:<?= $sdhi_color ?>;color:<?= $text_color_sdhi ?>"><?= $val['sdhi'] == '0' || $val['sdhi'] == '0,00' ? '' : $val['sdhi']  ?></td>
                <?php }
              } elseif ($row2['type'] == 'sdbi') {
                $sdbi_color = '';
                $text_color_sdbi = '';
                foreach ($row2['data_sdbi'] as $val) {
                  if ($row['type'] == '3') {
                    if ($val['sdbi'] == '0' || $val['sdbi'] == '0,00') {
                      $sdbi_color = $bg;
                      $text_color_sdbi = '#000';
                    } elseif ($val['sdbi'] < 90) {
                      $sdbi_color = 'red';
                      $text_color_sdbi = 'white';
                    } elseif ($val['sdbi'] > 99) {
                      $sdbi_color = 'lime';
                      $text_color_sdbi = 'black';
                    } else {
                      $sdbi_color = 'yellow';
                      $text_color_sdbi = 'black';
                    }
                  } ?>
                  <td class="" style="vertical-align:middle;text-align:right;background-color:<?= $sdbi_color ?>;color:<?= $text_color_sdbi ?>"><?= $val['sdbi'] == '0' || $val['sdbi'] == '0,00' ? '' : $val['sdbi']  ?></td>
              <?php }
              } ?>

            <?php }
            ?>
          </tr>
        <?php
        } ?>

        <tr class="fw-bold" style="border: 1px solid black">
          <td class="td" style="vertical-align:middle;text-align:left;background-color:#FFC" colspan="<?= $count_rows + 4 ?>">STOCK MANAGEMENT</td>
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
          <tr>
            <td class=" td1" style="vertical-align:middle;text-align:left;"><?= $no ?></td>
            <?php

            if ($row['url'] != '') {
            ?>
              <td class=" td2" style="vertical-align:middle;text-align:left;background-color:<?= $bg ?>" nowrap>
                <a target="_blank" style=" color: <?= $color ?>;" href="<?= $row['url'] ?>"><?= $row['subject'] ?>
                </a>
              </td>
            <?php
            } else {
            ?>
              <td class=" td2" style="vertical-align:middle;text-align:left;background-color:<?= $bg ?>; color: <?= $color ?>;" nowrap><?= $row['subject'] ?></td>
            <?php
            }
            ?>
            <td class=" td3" style="vertical-align:middle;text-align:center;"><?= $row['satuan'] ?></td>
            <?php
            foreach ($row['data_hi'] as $val) {
            ?>
              <td class="" style="vertical-align:middle;text-align:right;background-color:<?= $bg ?>;"><?= $val['hi'] == '0' || $val['hi'] == '0,00' ? '' : $val['hi'] ?></td>
            <?php } ?>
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
    // const td4Width = document.querySelector('.td4').offsetWidth;
    document.documentElement.style.setProperty('--col1-width', `${col1Width}px`);
    document.documentElement.style.setProperty('--col2-width', `${col2Width}px`);
    document.documentElement.style.setProperty('--td1-width', `${td1Width}px`);
    document.documentElement.style.setProperty('--td2-width', `${td2Width}px`);
    document.documentElement.style.setProperty('--td3-width', `${td3Width}px`);
    // document.documentElement.style.setProperty('--td4-width', `${td4Width}px`);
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