<?php
include '../../conn.php';
include '../../fungsi_new.php';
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
$bl = 'b' . $bln2;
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
<section>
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
              <thead style="background-color:#2eb845;">
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white subject" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center;background-color:#2eb845;" rowspan="2" colspan="2">Subject</th>
                  <th class="text-white sat" style="vertical-align:middle;text-align:center;background-color:#2eb845;" rowspan="2">Stn</th>
                  <th style="vertical-align:middle;text-align:center;background-color:#4777c4" colspan="<?= $w0 ?>">BL</th>
                  <!-- <th style="vertical-align:middle;text-align:center; background-color:#0aa6c9" colspan="5"><?php echo $bb[str_replace('b', '', $bi) - 1] ?></th> -->
                  <th style="vertical-align:middle;text-align:center;background-color:#2180de" colspan="<?= $w0 ?>">BI</th>
                  <th style="vertical-align:middle;text-align:center;background-color:#dba80d" colspan="3">Varian Hi - HL</th>
                <tr class="text-white" style="border: 1px solid black">

                  <?php
                  for ($ms = 1; $ms <= $w0; $ms++) {
                    $hari = $thn1 . '-' . $bln1 . '-' . $ms;
                    $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");
                    while ($fr = mysqli_fetch_array($fr0)) {
                      $ml = $fr['ket'];
                    }
                    if ($ml == 'M' or $ml == 'L') {
                      $tm = '#F00';
                      $tm2 = '#4777c4';
                    } else {
                      $tm = '#FFF';
                      $tm2 = '#4777c4';
                    }
                    echo '<th style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center">' . hari($hari) . '<br><strong>' . $ms . '</strong></th>';
                  } ?>
                  <!-- <th nowrap style="vertical-align:middle;text-align:center;background-color:#0aa6c9">M1 <br> Tgl 1-2 (1 HKE)</th>
                  <th nowrap style="vertical-align:middle;text-align:center;background-color:#0aa6c9">M2 <br> Tgl 3-9 (6 HKE)</th>
                  <th nowrap style="vertical-align:middle;text-align:center;background-color:#0aa6c9">M3 <br> Tgl 10-16 (6 HKE)</th>
                  <th nowrap style="vertical-align:middle;text-align:center;background-color:#0aa6c9">M4 <br> Tgl 17-23 (6 HKE)</th>
                  <th nowrap style="vertical-align:middle;text-align:center;background-color:#0aa6c9">M5 <br> Tgl 24-28 (5 HKE)</th> -->
                  <?php
                  for ($ms = 1; $ms <= $w0; $ms++) {
                    $hari = $thn1 . '-' . $bln1 . '-' . $ms;
                    $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");
                    while ($fr = mysqli_fetch_array($fr0)) {
                      $ml = $fr['ket'];
                    }
                    if ($ml == 'M' or $ml == 'L') {
                      $tm = '#F00';
                      $tm2 = '#2180de';
                    } else {
                      $tm = '#FFF';
                      $tm2 = '#2180de';
                    }
                    echo '<th style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center">' . hari($hari) . '<br><strong>' . $ms . '</strong></th>';
                  }
                  ?>
                  <th style="vertical-align:middle;text-align:center;background-color:#dba80d"><?= substr($w0, 0, 1) == 0 ? substr($w0, 1) : $w0 ?></th>
                  <th style="vertical-align:middle;text-align:center;background-color:#dba80d"><?= $w0 - 1 ?></th>
                  <th style="vertical-align:middle;text-align:center;background-color:#dba80d">(+/-)</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 0;


                $tahun_sekarang = date('Y');
                $data_reg = get_estate3($pu);
                $rg = $data_reg['data_region'];
                $where = $data_reg['where'];

                $field = field('Estate');
                $field_harian = $field['hari'];
                $field_bulanan = $field['bulan'];

                $tbl_aktual_janjang_bi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDJ' AND $where");
                $tbl_aktual_janjang_bl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln2' and b.ket='Aktual' and b.id_detail='PRDJ' AND $where");

                $tbl_produksi_harian_bi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

                $tbl_produksi_harian_bl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln2' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

                $tbl_tkpn_bi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='TKPN' AND $where");
                $tbl_tkpn_bl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln2' and b.ket='Aktual' and b.id_detail='TKPN' AND $where");

                $tbl_tkps_bi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='TKPS' AND $where");
                $tbl_tkps_bl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln2' and b.ket='Aktual' and b.id_detail='TKPS' AND $where");

                $tbl_jjpn_bi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='JJPN' AND $where");
                $tbl_jjpn_bl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln2' and b.ket='Aktual' and b.id_detail='JJPN' AND $where");

                $tbl_jjkr_bi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='JJKR' AND $where");
                $tbl_jjkr_bl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln2' and b.ket='Aktual' and b.id_detail='JJKR' AND $where");

                $tbl_rstn_bi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='RSTN' AND $where");
                $tbl_rstn_bl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln2' and b.ket='Aktual' and b.id_detail='RSTN' AND $where");

                $tbl_lspn_bi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='LSPN' AND $where");
                $tbl_lspn_bl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln2' and b.ket='Aktual' and b.id_detail='LSPN' AND $where");

                $tbl_pus9_bi = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PUS9' AND $where");
                $tbl_pus9_bl = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln2' and b.ket='Aktual' and b.id_detail='PUS9' AND $where");

                $tbl_taksasi_oss_bi = mysqli_query($conn, "SELECT b.tanggal_transaksi, a.nama_provinsi as id_lokasi,a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.divisi, b.luas_panen,b.luas_panen_normal,b.akp,b.jumlah_ancak,b.produksi  FROM master_data.master_unit_usaha a INNER JOIN oss.db_taksasi_panen b ON b.divisi = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND MONTH(b.tanggal_transaksi) = '$bln1' AND YEAR(b.tanggal_transaksi) = '$thn1' AND $where");
                $tbl_taksasi_oss_bl = mysqli_query($conn, "SELECT b.tanggal_transaksi, a.nama_provinsi as id_lokasi,a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.divisi, b.luas_panen,b.luas_panen_normal,b.akp,b.jumlah_ancak,b.produksi  FROM master_data.master_unit_usaha a INNER JOIN oss.db_taksasi_panen b ON b.divisi = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND MONTH(b.tanggal_transaksi) = '$bln1' AND YEAR(b.tanggal_transaksi) = '$thn1' AND $where");

                $tbl_spht = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='SPHT' AND $where");

                $tbl_pusingan_blok_bi = mysqli_query($conn, "SELECT b.tahun, b.periode, a.nama_provinsi as id_lokasi,a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.status, b.id_detail, b.detail, b.kadvel, b.blok,b.tt,b.luastm,b.luaspn,b.tgl1,b.tgl2,b.tgl3,b.tgl4,b.tgl5,b.tgl6,b.tgl7,b.tgl8,b.tgl9,b.tgl10,b.tgl11,b.tgl12,b.tgl13,b.tgl14,b.tgl15,b.tgl16,b.tgl17,b.tgl18,b.tgl19,b.tgl20,b.tgl21,b.tgl22,b.tgl23,b.tgl24,b.tgl25,b.tgl26,b.tgl27,b.tgl28,b.tgl29,b.tgl30,b.tgl31,b.total FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_pusingan_blok b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.id_detail='PUSP' AND $where");
                $tbl_pusingan_blok_bl = mysqli_query($conn, "SELECT b.tahun, b.periode, a.nama_provinsi as id_lokasi,a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.status, b.id_detail, b.detail, b.kadvel, b.blok,b.tt,b.luastm,b.luaspn,b.tgl1,b.tgl2,b.tgl3,b.tgl4,b.tgl5,b.tgl6,b.tgl7,b.tgl8,b.tgl9,b.tgl10,b.tgl11,b.tgl12,b.tgl13,b.tgl14,b.tgl15,b.tgl16,b.tgl17,b.tgl18,b.tgl19,b.tgl20,b.tgl21,b.tgl22,b.tgl23,b.tgl24,b.tgl25,b.tgl26,b.tgl27,b.tgl28,b.tgl29,b.tgl30,b.tgl31,b.total FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_pusingan_blok b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln2' and b.id_detail='PUSP' AND (b.luaspn > 0 OR b.luaspn IS NULL) AND $where");


                $subject = [
                  ['type' => '1', 'subject' => 'Target Produksi', 'sat' => 'Ton'],
                  ['type' => '2', 'subject' => 'Produksi Aktual', 'sat' => 'Ton'],
                  ['type' => '3', 'subject' => 'Ach vs Target ', 'sat' => '%'],
                  ['type' => '4', 'subject' => 'Janjang Panen ', 'sat' => 'Jjg'],
                  ['type' => '5', 'subject' => 'Janjang Kirim', 'sat' => 'Jjg'],
                  ['type' => '6', 'subject' => 'Janjang Restan', 'sat' => 'Jjg'],
                  ['type' => '7', 'subject' => 'Restan ', 'sat' => 'Ton'],
                  ['type' => '8', 'subject' => 'BJR Restan ', 'sat' => 'Kg/Jjg'],
                  ['type' => '9', 'subject' => 'Seksi Panen Normal ', 'sat' => 'Ha'],
                  ['type' => '10', 'subject' => 'Luas RKH Panen ', 'sat' => 'Ha'],
                  ['type' => '11', 'subject' => 'Luas Aktual Panen ', 'sat' => 'Ha'],
                  ['type' => '12', 'subject' => 'Terhadap Seksi Normal ', 'sat' => 'Ha'],
                  ['type' => '13', 'subject' => 'Varian vs RKH ', 'sat' => 'Ha'],
                  ['type' => '14', 'subject' => 'Jumlah Ancak Panen ', 'sat' => 'Tk'],
                  ['type' => '15', 'subject' => 'TK Panen Aktual ', 'sat' => 'Tk'],
                  ['type' => '16', 'subject' => 'Varian (+/-) ', 'sat' => 'Tk'],
                  ['type' => '17', 'subject' => 'Ha Cover ', 'sat' => 'Ha/Tk'],
                  ['type' => '18', 'subject' => 'Output Panen ', 'sat' => 'Kg/Hk'],
                  ['type' => '19', 'subject' => 'Pusingan <=7 Hari ', 'sat' => 'Ha'],
                  ['type' => '20', 'subject' => 'Pusingan 8-9 Hari ', 'sat' => 'Ha'],
                  ['type' => '21', 'subject' => 'Pusingan >9 Hari ', 'sat' => 'Ha'],
                  ['type' => '22', 'subject' => 'HKE ', 'sat' => '%'],
                  ['type' => '23', 'subject' => '% Siap Borong ', 'sat' => '%'],
                  ['type' => '24', 'subject' => 'AKP Panen ', 'sat' => '%'],
                  ['type' => '25', 'subject' => 'BJR ', 'sat' => 'Kg/Jjg'],
                ];
                $data = [];
                // NAMA REGION

                foreach ($rg as $key => $tp) {
                  $data[$key] = $tp;
                  $region = $tp['nama_region'];
                  foreach ($subject as $k => $row) {
                    $data[$key]['data_subject'][$k] = ['type' => $row['type'], 'subject' => $row['subject'], 'sat' => $row['sat']];
                    for ($i = 1; $i <= $w0; $i++) {
                      $tgl1 = 'tgl' . $i;
                      if ($i == 1) {
                        $j = 1;
                      } else {
                        $j = $i - 1;
                      }

                      $tgl2 = 'tgl' . $j;

                      $bln_ini = $bln1 < 10 ? '0' . $bln1 : $bln1;
                      $bln_lalu = $bln2 < 10 ? '0' . $bln2 : $bln2;
                      $hari_ini = $i < 10 ? '0' . $i : $i;
                      $hari_lalu = $j < 10 ? '0' . $j : $j;
                      $tgl_hi = $thn1 . '-' . $bln_ini . '-' . $hari_ini;
                      $tgl_hl = $thn1 . '-' . $bln_ini . '-' . $hari_lalu;
                      $tgl_bl_hi = $thn1 . '-' . $bln_lalu . '-' . $hari_ini;

                      if ($row['type'] == '1') {
                        $bi_hi = get_tgpn_oss2($tbl_taksasi_oss_bi, $tgl_hi, $region, 'produksi');
                        $hi_bi = pembagian($bi_hi, 1000);
                        $bl_hi = get_tgpn_oss2($tbl_taksasi_oss_bl, $tgl_bl_hi, $region, 'produksi');
                        $hi_bl = pembagian($bl_hi, 1000);
                        if ($ptg1 == $tgl1) {
                          $hi = $hi_bi;
                          $get_hl =  get_tgpn_oss2($tbl_taksasi_oss_bi, $tgl_hl, $region, 'produksi');
                          $hl = pembagian($get_hl, 1000);
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '2') {
                        $get_hi_bi = get_sum_hi_hl($tgl1, $tgl2, $tbl_produksi_harian_bi, $region);
                        $get_hi_bl = get_sum_hi_hl($tgl1, $tgl2, $tbl_produksi_harian_bl, $region);
                        $hi_bi = $get_hi_bi['hi'];
                        $hi_bl = $get_hi_bl['hi'];


                        if ($ptg1 == $tgl1) {
                          $hi = $get_hi_bi['hi'];
                          $hl = $get_hi_bi['hl'];
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '3') {
                        $get_actual_bi = get_sum_hi_hl($tgl1, $tgl2, $tbl_produksi_harian_bi, $region);
                        $get_actual_bl = get_sum_hi_hl($tgl1, $tgl2, $tbl_produksi_harian_bl, $region);
                        $actual_bi = $get_actual_bi['hi'];
                        $actual_bi_hl = $get_actual_bi['hl'];
                        $actual_bl = $get_actual_bl['hi'];

                        $target_hi = get_tgpn_oss2($tbl_taksasi_oss_bi, $tgl_hi, $region, 'produksi');
                        $target_bi = pembagian($target_hi, 1000);
                        $target_hl = get_tgpn_oss2($tbl_taksasi_oss_bl, $tgl_bl_hi, $region, 'produksi');
                        $target_bl = pembagian($target_hl, 1000);


                        $hi_bi = ach($actual_bi, $target_bi);
                        $hi_bl = ach($actual_bl, $target_bl);

                        if ($ptg1 == $tgl1) {
                          $hi = $hi_bi;

                          $target_hl = get_tgpn_oss2($tbl_taksasi_oss_bi, $tgl_hl, $region, 'produksi');
                          $target_bi_hl = pembagian($target_hl, 1000);
                          $actual_bi_hl = $get_actual_bi['hl'];
                          $hl = ach($actual_bi_hl, $target_bi_hl);
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '4') {
                        $get_hi_bi = get_sum_hi_hl($tgl1, $tgl2, $tbl_jjpn_bi, $region);
                        $get_hi_bl = get_sum_hi_hl($tgl1, $tgl2, $tbl_jjpn_bl, $region);
                        $hi_bi = $get_hi_bi['hi'];
                        $hi_bl = $get_hi_bl['hi'];
                        if ($ptg1 == $tgl1) {
                          $hi = $get_hi_bi['hi'];
                          $hl = $get_hi_bi['hl'];
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '5') {
                        $get_hi_bi = get_sum_hi_hl($tgl1, $tgl2, $tbl_jjkr_bi, $region);
                        $get_hi_bl = get_sum_hi_hl($tgl1, $tgl2, $tbl_jjkr_bl, $region);
                        $hi_bi = $get_hi_bi['hi'];
                        $hi_bl = $get_hi_bl['hi'];
                        if ($ptg1 == $tgl1) {
                          $hi = $get_hi_bi['hi'];
                          $hl = $get_hi_bi['hl'];
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '6') {
                        $get_hi_bi_jjpn = get_sum_hi_hl($tgl1, $tgl2, $tbl_jjpn_bi, $region);
                        $get_hi_bl_jjpn = get_sum_hi_hl($tgl1, $tgl2, $tbl_jjpn_bl, $region);
                        $get_hi_bi_jjkr = get_sum_hi_hl($tgl1, $tgl2, $tbl_jjkr_bi, $region);
                        $get_hi_bl_jjkr = get_sum_hi_hl($tgl1, $tgl2, $tbl_jjkr_bl, $region);

                        $hi_bi = $get_hi_bi_jjpn['hi'] - $get_hi_bi_jjkr['hi'];
                        $hi_bl = $get_hi_bl_jjpn['hi'] - $get_hi_bl_jjkr['hi'];

                        if ($ptg1 == $tgl1) {
                          $hi = $get_hi_bi_jjpn['hi'] - $get_hi_bi_jjkr['hi'];
                          $hl = $get_hi_bi_jjpn['hl'] - $get_hl_bi_jjkr['hi'];
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '7') {
                        $get_hi_bi = get_sum_hi_hl($tgl1, $tgl2, $tbl_rstn_bi, $region);
                        $get_hi_bl = get_sum_hi_hl($tgl1, $tgl2, $tbl_rstn_bl, $region);
                        $hi_bi = $get_hi_bi['hi'];
                        $hi_bl = $get_hi_bl['hi'];
                        if ($ptg1 == $tgl1) {
                          $hi = $get_hi_bi['hi'];
                          $hl = $get_hi_bi['hl'];
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '8') {
                        $get_hi_restan_bi = get_sum_hi_hl($tgl1, $tgl2, $tbl_rstn_bi, $region);
                        $get_hi_restan_bl = get_sum_hi_hl($tgl1, $tgl2, $tbl_rstn_bl, $region);

                        $get_hi_bi_jjpn = get_sum_hi_hl($tgl1, $tgl2, $tbl_jjpn_bi, $region);
                        $get_hi_bl_jjpn = get_sum_hi_hl($tgl1, $tgl2, $tbl_jjpn_bl, $region);
                        $get_hi_bi_jjkr = get_sum_hi_hl($tgl1, $tgl2, $tbl_jjkr_bi, $region);
                        $get_hi_bl_jjkr = get_sum_hi_hl($tgl1, $tgl2, $tbl_jjkr_bl, $region);

                        $hi_jjr_bi = $get_hi_bi_jjpn['hi'] - $get_hi_bi_jjkr['hi'];
                        $hi_jjr_bl = $get_hi_bl_jjpn['hi'] - $get_hi_bl_jjkr['hi'];

                        $bjr_rstn_bi_hi = bagi_kali_2v_1000($get_hi_restan_bi['hi'], $hi_jjr_bi);
                        $bjr_rstn_bl_hi = bagi_kali_2v_1000($get_hi_restan_bl['hi'], $hi_jjr_bl);


                        $hi_bi = $bjr_rstn_bi_hi;
                        $hi_bl = $bjr_rstn_bl_hi;
                        if ($ptg1 == $tgl1) {
                          $hi = $hi_bi;
                          $hl_jjr_bi = $get_hi_bi_jjpn['hl'] - $get_hi_bi_jjkr['hl'];
                          $hl = bagi_kali_2v_1000($get_hi_restan_bi['hl'], $hl_jjr_bi);
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '9') {
                        $hi_bi = get_tgpn_oss2($tbl_taksasi_oss_bi, $tgl_hi, $region, 'luas_panen_normal');
                        $hi_bl = get_tgpn_oss2($tbl_taksasi_oss_bl, $tgl_bl_hi, $region, 'luas_panen_normal');

                        if ($ptg1 == $tgl1) {
                          $hi =  $hi_bi;
                          $hl = get_tgpn_oss2($tbl_taksasi_oss_bi, $tgl_hl, $region, 'luas_panen_normal');
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '10') {
                        $hi_bi = get_tgpn_oss2($tbl_taksasi_oss_bi, $tgl_hi, $region, 'luas_panen');
                        $hi_bl = get_tgpn_oss2($tbl_taksasi_oss_bl, $tgl_bl_hi, $region, 'luas_panen');

                        if ($ptg1 == $tgl1) {
                          $hi = $hi_bi;
                          $hl = get_tgpn_oss2($tbl_taksasi_oss_bi, $tgl_hl, $region, 'luas_panen');
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '11') {
                        $get_hi_bi = get_sum_hi_hl($tgl1, $tgl2, $tbl_lspn_bi, $region);
                        $get_hi_bl = get_sum_hi_hl($tgl1, $tgl2, $tbl_lspn_bl, $region);
                        $hi_bi = $get_hi_bi['hi'];
                        $hi_bl = $get_hi_bl['hi'];
                        if ($ptg1 == $tgl1) {
                          $hi = $get_hi_bi['hi'];
                          $hl = $get_hi_bi['hl'];
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '12') {
                        $get_lspn_bi = get_sum_hi_hl($tgl1, $tgl2, $tbl_lspn_bi, $region);
                        $seksi_panen_bi = get_tgpn_oss2($tbl_taksasi_oss_bi, $tgl_hi, $region, 'luas_panen_normal');


                        $get_lspn_bl = get_sum_hi_hl($tgl1, $tgl2, $tbl_lspn_bl, $region);
                        $seksi_panen_bl = get_tgpn_oss2($tbl_taksasi_oss_bl, $tgl_bl_hi, $region, 'luas_panen_normal');

                        $hi_bi = pembagian($get_lspn_bi['hi'], $seksi_panen_bi);
                        $hi_bl = pembagian($get_lspn_bl['hi'], $seksi_panen_bl);
                        if ($ptg1 == $tgl1) {
                          $hi = $hi_bi;
                          $seksi_panen_bi_hl = get_tgpn_oss2($tbl_taksasi_oss_bi, $tgl_hl, $region, 'luas_panen_normal');
                          $hl = pembagian($get_lspn_bi['hl'], $seksi_panen_bi_hl);;
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 2, ',', '.'), 'hl' => number_format($hl, 2, ',', '.'), 'var' => number_format($var, 2, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 2, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 2, ',', '.')];
                      } elseif ($row['type'] == '13') {
                        $get_lspn_bi = get_sum_hi_hl($tgl1, $tgl2, $tbl_lspn_bi, $region);
                        $luas_rkh_bi = get_tgpn_oss2($tbl_taksasi_oss_bi, $tgl_hi, $region, 'luas_panen');

                        $get_lspn_bl = get_sum_hi_hl($tgl1, $tgl2, $tbl_lspn_bl, $region);
                        $luas_rkh_bl = get_tgpn_oss2($tbl_taksasi_oss_bl, $tgl_bl_hi, $region, 'luas_panen');

                        $hi_bi = $get_lspn_bi['hi'] - $luas_rkh_bi;
                        $hi_bl = $get_lspn_bl['hi'] - $luas_rkh_bl;
                        if ($ptg1 == $tgl1) {
                          $hi = $hi_bi;
                          $luas_rkh_bi_hl = get_tgpn_oss2($tbl_taksasi_oss_bi, $tgl_hl, $region, 'luas_panen');
                          $hl = $get_lspn_bi['hl'] - $luas_rkh_bi_hl;
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '14') {
                        $hi_bi = get_tgpn_oss2($tbl_taksasi_oss_bi, $tgl_hi, $region, 'jumlah_ancak');
                        $hi_bl = get_tgpn_oss2($tbl_taksasi_oss_bl, $tgl_bl_hi, $region, 'jumlah_ancak');

                        if ($ptg1 == $tgl1) {
                          $hi =  $hi_bi;
                          $hl = get_tgpn_oss2($tbl_taksasi_oss_bi, $tgl_hl, $region, 'jumlah_ancak');
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '15') {
                        $get_hi_bi = get_sum_hi_hl($tgl1, $tgl2, $tbl_tkpn_bi, $region);
                        $get_hi_bl = get_sum_hi_hl($tgl1, $tgl2, $tbl_tkpn_bl, $region);
                        $hi_bi = $get_hi_bi['hi'];
                        $hi_bl = $get_hi_bl['hi'];
                        if ($ptg1 == $tgl1) {
                          $hi = $get_hi_bi['hi'];
                          $hl = $get_hi_bi['hl'];
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '16') {
                        $get_tkpn_hi_bi = get_sum_hi_hl($tgl1, $tgl2, $tbl_tkpn_bi, $region);
                        $get_tkpn_hi_bl = get_sum_hi_hl($tgl1, $tgl2, $tbl_tkpn_bl, $region);
                        $tkpn_hi_bi = $get_tkpn_hi_bi['hi'];
                        $tkpn_hi_bl = $get_tkpn_hi_bl['hi'];

                        $get_hi_ancak = get_tgpn_oss2($tbl_taksasi_oss_bi, $tgl_hi, $region, 'jumlah_ancak');
                        $get_hl_ancak = get_tgpn_oss2($tbl_taksasi_oss_bl, $tgl_bl_hi, $region, 'jumlah_ancak');

                        $hi_bi = $tkpn_hi_bi - $get_hi_ancak;
                        $hi_bl = $tkpn_hi_bl - $get_hl_ancak;
                        if ($ptg1 == $tgl1) {
                          $hi = $hi_bi;
                          $tkpn_hl_bi = $get_tkpn_hi_bi['hl'];
                          $hl = $tkpn_hl_bi -  $get_hi_ancak;
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '17') {
                        $get_lspn_bi = get_sum_hi_hl($tgl1, $tgl2, $tbl_lspn_bi, $region);
                        $get_tkpn_bi = get_sum_hi_hl($tgl1, $tgl2, $tbl_tkpn_bi, $region);

                        $get_lspn_bl = get_sum_hi_hl($tgl1, $tgl2, $tbl_lspn_bl, $region);
                        $get_tkpn_bl = get_sum_hi_hl($tgl1, $tgl2, $tbl_tkpn_bl, $region);

                        $hi_bi = pembagian($get_lspn_bi['hi'], $get_tkpn_bi['hi']);
                        $hi_bl = pembagian($get_lspn_bl['hi'], $get_tkpn_bl['hi']);
                        if ($ptg1 == $tgl1) {
                          $hi = pembagian($get_lspn_bi['hi'], $get_tkpn_bi['hi']);
                          $hl = pembagian($get_lspn_bi['hl'], $get_tkpn_bi['hl']);
                          $hi = number_format($hi);
                          $hl = number_format($hl);
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => $hi, 'hl' => $hl, 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '18') {
                        $get_act_bi = get_sum_hi_hl($tgl1, $tgl2, $tbl_produksi_harian_bi, $region);
                        $get_tkpn_bi = get_sum_hi_hl($tgl1, $tgl2, $tbl_tkpn_bi, $region);

                        $get_act_bl = get_sum_hi_hl($tgl1, $tgl2, $tbl_produksi_harian_bl, $region);
                        $get_tkpn_bl = get_sum_hi_hl($tgl1, $tgl2, $tbl_tkpn_bl, $region);

                        $hi_bi = pembagian(($get_act_bi['hi'] * 1000), $get_tkpn_bi['hi']);
                        $hi_bl = pembagian(($get_act_bl['hi'] * 1000), $get_tkpn_bl['hi']);
                        if ($ptg1 == $tgl1) {
                          $hi = $hi_bi;
                          $hl =  pembagian(($get_act_bi['hl'] * 1000), $get_tkpn_bi['hl']);;
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '19') {
                        $hi_bi = get_sum_hi_blok_est($tgl1, $tbl_pusingan_blok_bi, $region, '7');
                        $hl_bi = get_sum_hi_blok_est($tgl1, $tbl_pusingan_blok_bi, $region, '7');
                        $hi_bl = get_sum_hi_blok_est($tgl2, $tbl_pusingan_blok_bl, $region, '7');

                        if ($ptg1 == $tgl1) {
                          $hi = $hi_bi;
                          $hl = $hl_bi;
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '20') {
                        $hi_bi = get_sum_hi_blok_est($tgl1, $tbl_pusingan_blok_bi, $region, '8-9');
                        $hl_bi = get_sum_hi_blok_est($tgl1, $tbl_pusingan_blok_bi, $region, '8-9');
                        $hi_bl = get_sum_hi_blok_est($tgl2, $tbl_pusingan_blok_bl, $region, '8-9');

                        if ($ptg1 == $tgl1) {
                          $hi = $hi_bi;
                          $hl = $hl_bi;
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '21') {
                        $hi_bi = get_sum_hi_blok_est($tgl1, $tbl_pusingan_blok_bi, $region, '9');
                        $hl_bi = get_sum_hi_blok_est($tgl1, $tbl_pusingan_blok_bi, $region, '9');
                        $hi_bl = get_sum_hi_blok_est($tgl2, $tbl_pusingan_blok_bl, $region, '9');

                        // $get_hi_bi = get_sum_hi_hl($tgl1, $tgl2, $tbl_pus9_bi, $region);
                        // $get_hi_bl = get_sum_hi_hl($tgl1, $tgl2, $tbl_pus9_bl, $region);

                        if ($ptg1 == $tgl1) {
                          $hi = $hi_bi;
                          $hl = $hl_bi;
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '22') {
                        $tkpn_bi = get_sum_hi_hl($tgl1, $tgl2, $tbl_tkpn_bi, $region);
                        $tkps_bi = get_sum_hi_hl($tgl1, $tgl2, $tbl_tkps_bi, $region);
                        $hke_bi_hi = bagi_kali_2v_100($tkpn_bi['hi'], $tkps_bi['hi']);
                        $hke_bi_hl = bagi_kali_2v_100($tkpn_bi['hl'], $tkps_bi['hl']);

                        $tkpn_bl = get_sum_hi_hl($tgl1, $tgl2, $tbl_tkpn_bl, $region);
                        $tkps_bl = get_sum_hi_hl($tgl1, $tgl2, $tbl_tkps_bl, $region);
                        $hke_bl_hi = bagi_kali_2v_100($tkpn_bl['hi'], $tkpn_bl['hi']);

                        $hi_bi = $hke_bi_hi;
                        $hi_bl = $hke_bl_hi;
                        if ($ptg1 == $tgl1) {
                          $hi = $hke_bi_hi;
                          $hl = $hke_bi_hl;
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '23') {
                        $hi_bi = 0;
                        $hi_bl = 0;
                        if ($ptg1 == $tgl1) {
                          $hi = 0;
                          $hl = 0;
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '24') {
                        $hi_bi = get_tgpn_oss_avg($tbl_taksasi_oss_bi, $tgl_hi, $region, 'akp');
                        $hi_bl = get_tgpn_oss_avg($tbl_taksasi_oss_bl, $tgl_bl_hi, $region, 'akp');

                        if ($ptg1 == $tgl1) {
                          $hi =  $hi_bi;
                          $hl = get_tgpn_oss_avg($tbl_taksasi_oss_bi, $tgl_hl, $region, 'akp');
                          $var = $hi - $hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 0, ',', '.'), 'hl' => number_format($hl, 0, ',', '.'), 'var' => number_format($var, 0, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 0, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 0, ',', '.')];
                      } elseif ($row['type'] == '25') {
                        $produksi_bi = get_sum_hi_hl($tgl1, $tgl2, $tbl_produksi_harian_bi, $region);
                        $janjang_bi = get_sum_hi_hl($tgl1, $tgl2, $tbl_aktual_janjang_bi, $region);
                        $bjr_bi_hi = bagi_kali_2v_1000($produksi_bi['hi'], $janjang_bi['hi']);
                        $bjr_bi_hl = bagi_kali_2v_1000($produksi_bi['hl'], $janjang_bi['hl']);

                        $produksi_bl = get_sum_hi_hl($tgl1, $tgl2, $tbl_produksi_harian_bl, $region);
                        $janjang_bl = get_sum_hi_hl($tgl1, $tgl2, $tbl_aktual_janjang_bl, $region);
                        $bjr_bl_hi = bagi_kali_2v_100($produksi_bl['hi'], $janjang_bl['hi']);

                        $hi_bi = $bjr_bi_hi;
                        $hi_bl = $bjr_bl_hi;
                        if ($ptg1 == $tgl1) {
                          $hi = $bjr_bi_hi;
                          $hl = $bjr_bi_hl;
                          $var =  $bjr_bi_hi - $bjr_bi_hl;
                          $data[$key]['data_subject'][$k] += ['hi' => number_format($hi, 2, ',', '.'), 'hl' => number_format($hl, 2, ',', '.'), 'var' => number_format($var, 2, ',', '.')];
                        }

                        $data[$key]['data_subject'][$k]['data_bi'][] = ['data_tgl' => number_format($hi_bi, 2, ',', '.')];
                        $data[$key]['data_subject'][$k]['data_bl'][] = ['data_tgl' => number_format($hi_bl, 2, ',', '.')];
                      }
                    }
                  }
                }
                foreach ($data as $key => $row) {
                  $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];

                  if (!empty($row['data_subject'])) {
                    $rowspan = count($row['data_subject']) + 1;
                  } else {
                    $rowspan = 1;
                  }

                ?>
                  <tr class="<?php echo $tebal ?>" style="border: 1px solid black">
                    <td class="td1 text1" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>" rowspan="<?= $rowspan ?>"><?php echo uk($row['nama_region']); ?></td>
                    <?php
                    foreach ($row['data_subject'] as $val) {
                      if ($val['type'] == '1' || $val['type'] == '9' || $val['type'] == '14' || $val['type'] == '18' || $val['type'] == '23' || $val['type'] == '24') {
                        $bg_color = '#FFC';
                      } else {
                        $bg_color = '';
                      }
                    ?>
                  <tr>
                    <td nowrap class="td2 fw-bold" style="vertical-align:middle;text-align:left;background-color:<?= $bg_color ?>"><?= $val['subject']; ?></td>
                    <td class="td3 fw-bold" style="vertical-align:middle;text-align:center;background-color:<?= $bg_color ?>"><?= $val['sat']; ?></td>

                    <?php foreach ($val['data_bl'] as $val2) {
                        if ($val2['data_tgl'] < 0) {
                          $text_color = '#F00';
                        } else {
                          $text_color = '';
                        }
                    ?>
                      <td class="fw-bold" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;color:<?= $text_color ?>"><?= $val2['data_tgl'] == '0' || $val2['data_tgl'] == '0,00' ? '' : replace($val2['data_tgl']) ?></td>
                    <?php
                      }
                    ?>
                    <!-- <td style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;"></td>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;"></td>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;"></td>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;"></td>
                    <td style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;"></td> -->
                    <?php foreach ($val['data_bi'] as $val2) {
                        if ($val2['data_tgl'] < 0) {
                          $text_color = '#F00';
                        } else {
                          $text_color = '';
                        }
                    ?>
                      <td class="fw-bold" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;color:<?= $text_color ?>"><?= $val2['data_tgl'] == '0' || $val2['data_tgl'] == '0,00' ? '' : replace($val2['data_tgl']) ?></td>
                    <?php
                      }
                    ?>

                    <?php if ($val['var'] < 0) {
                        $color = '#F00';
                        $var = '▼';
                        $text_color = '#F00';
                      } elseif ($val['var'] > 0) {
                        $color = '#0F0';
                        $var = '▲';
                        $text_color = '#000';
                      } else {
                        $color = '#fcbf08';
                        $var = '';
                        // $var = '▷';
                        $text_color = '';
                      }
                    ?>

                    <td class="fw-bold" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;"><?= $val['hi'] == '0' || $val['hi'] == '0,00' ? '' : replace($val['hi']) ?></td>
                    <td class="fw-bold" style="vertical-align:middle;text-align:right;background-color:<?= $bg_color ?>;"><?= $val['hl'] == '0' || $val['hl'] == '0,00' ? '' : replace($val['hl']) ?></td>
                    <td class="fw-bold" nowrap style="vertical-align:middle;color:<?= $text_color ?>;background-color:<?= $bg_color ?>;">
                      <div style="display:flex; justify-content:space-between">
                        <span style="color:<?= $color ?>"><?= $var ?></span><span><?= $val['var'] == '0' || $val['var'] == '0,00' ? '' : replace($val['var']) ?></span>
                      </div>
                    </td>
                  </tr>
                <?php } ?>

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