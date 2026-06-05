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
if (isset($_GET['pu']) == '') {
  $pu = $balik;
} else {
  $pu = $_GET['pu'];
}
$pu0 = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE (nama_provinsi='$pu' or class='$pu' or nama_region='$pu' or nama_unit='$pu') AND kelompok='Mill'");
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

$tsw = str_replace('tgl', '', $ptg1);
if ($tsw < 4) {
  $dtgl = array(1, 2, 3);
} else {
  $dtgl = array($tsw - 2, $tsw - 1, $tsw);
}
//$y1 = date("Y-m-d",strtotime("-0 days",$pi));
//$y2 = date("Y-m-d",strtotime("-1 days",$pi));
//$y3 = date("Y-m-d",strtotime("-2 days",$pi));
//$dtgl = array($y1,$y2,$y3);
$stg = array();
foreach ($dtgl as $key => $y) {
  $hari = $thn1 . '-' . $bln1 . '-' . $y;
  array_push($stg, array('tgl_ku' => $y, 'tgl_db' => 'tgl' . $y, 'bln' => $bln1, 'thn' => $thn1, 'hari' => hari($hari)));
}


$stdrpns = mysqli_query($conn, "SELECT * FROM db_mutubuah_std where id='RPNS' and detail='Standar'  ");
while ($std1 = mysqli_fetch_array($stdrpns)) {
  $rpns1 = $std1['sub1'];
  $rpns2 = $std1['sub2'];
}
$stdlose = mysqli_query($conn, "SELECT * FROM db_mutubuah_std where id='LOSE' and detail='Standar'  ");
while ($std3 = mysqli_fetch_array($stdlose)) {
  $lose1 = $std3['sub1'];
  $lose2 = $std3['sub2'];
}

$nl1 = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Excellent' THEN sub1 ELSE 0 END) AS rpns_exce1,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Excellent' THEN sub2 ELSE 0 END) AS rpns_exce2,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Good' THEN sub1 ELSE 0 END) AS rpns_good1,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Good' THEN sub2 ELSE 0 END) AS rpns_good2,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS rpns_sati1,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS rpns_sati2,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Fair' THEN sub1 ELSE 0 END) AS rpns_fair1,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Fair' THEN sub2 ELSE 0 END) AS rpns_fair2,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Poor' THEN sub1 ELSE 0 END) AS rpns_poor1,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Poor' THEN sub2 ELSE 0 END) AS rpns_poor2,

	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Excellent' THEN sub1 ELSE 0 END) AS lose_exce1,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Excellent' THEN sub2 ELSE 0 END) AS lose_exce2,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Good' THEN sub1 ELSE 0 END) AS lose_good1,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Good' THEN sub2 ELSE 0 END) AS lose_good2,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS lose_sati1,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS lose_sati2,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Fair' THEN sub1 ELSE 0 END) AS lose_fair1,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Fair' THEN sub2 ELSE 0 END) AS lose_fair2,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Poor' THEN sub1 ELSE 0 END) AS lose_poor1,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Poor' THEN sub2 ELSE 0 END) AS lose_poor2
                                     FROM db_mutubuah_std  ");
while ($dt1 = mysqli_fetch_array($nl1)) {
  $rpns_good1 = $dt1['rpns_good1'];
  $rpns_good2 = $dt1['rpns_good2'];
  $rpns_sati1 = $dt1['rpns_sati1'];
  $rpns_sati2 = $dt1['rpns_sati2'];
  $rpns_fair1 = $dt1['rpns_fair1'];
  $rpns_fair2 = $dt1['rpns_fair2'];
  $rpns_poor1 = $dt1['rpns_poor1'];
  $rpns_poor2 = $dt1['rpns_poor2'];

  $lose_good1 = $dt1['lose_good1'];
  $lose_good2 = $dt1['lose_good2'];
  $lose_sati1 = $dt1['lose_sati1'];
  $lose_sati2 = $dt1['lose_sati2'];
  $lose_fair1 = $dt1['lose_fair1'];
  $lose_fair2 = $dt1['lose_fair2'];
  $lose_poor1 = $dt1['lose_poor1'];
  $lose_poor2 = $dt1['lose_poor2'];
} ?>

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
              <thead class="bg-primary">
                <tr class="text-white" style="border: 1px solid black">
                  <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="3">TPH</th>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="21">ANALISA OER HARIAN</th>
                <tr class="text-white" style="border: 1px solid black">
                  <th style="vertical-align:middle;text-align:center" colspan="6">OER (%)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="5">RIPENESS (%) (Std <?php echo $rpns1 . ' ' . $rpns2 ?>%)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="5">BRONDOLAN (%) (Std <?php echo $lose1 . ' ' . $lose2 ?>%)</th>
                  <th style="vertical-align:middle;text-align:center" colspan="5">OIL LOSSES (%) (Std < 1.3 %)</th>
                <tr class="text-white" style="border: 1px solid black">
                  <th style="vertical-align:middle;text-align:center">BGT</th>
                  <?php foreach ($stg as $key => $y) {
                    $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1' and tgl='" . $y['tgl_ku'] . "' ");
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
                    echo '<th class="bg-primary" style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center"><strong>' . $y['hari'] . '<br>' . $y['tgl_ku'] . '</strong></th>';
                  } ?>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <?php foreach ($stg as $key => $y) {
                    $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1' and tgl='" . $y['tgl_ku'] . "' ");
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
                    echo '<th class="bg-primary" style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center"><strong>' . $y['hari'] . '<br>' . $y['tgl_ku'] . '</strong></th>';
                  } ?>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <?php foreach ($stg as $key => $y) {
                    $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1' and tgl='" . $y['tgl_ku'] . "' ");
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
                    echo '<th class="bg-primary" style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center"><strong>' . $y['hari'] . '<br>' . $y['tgl_ku'] . '</strong></th>';
                  } ?>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                  <?php foreach ($stg as $key => $y) {
                    $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1' and tgl='" . $y['tgl_ku'] . "' ");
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
                    echo '<th class="bg-primary" style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center"><strong>' . $y['hari'] . '<br>' . $y['tgl_ku'] . '</strong></th>';
                  } ?>
                  <th style="vertical-align:middle;text-align:center">sdHi</th>
                  <th style="vertical-align:middle;text-align:center">sdBi</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 0;
                $tahun_sekarang = date('Y');
                $data_reg = get_mill($pu);
                $rg = $data_reg['data_region'];
                $where = $data_reg['where'];

                $field = field('Mill');
                $field_harian = $field['hari'];
                $field_bulanan = $field['bulan'];
                $field_mill_bgt = $field['field_mill_bgt'];

                $field2 = field('Estate');
                $field_harian_est = $field2['hari'];
                $field_bulanan_est = $field2['bulan'];
                $rg2 = mysqli_query($conn_master, "SELECT nama_unit, nama_provinsi,nama_region,class FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok = 'Mill' AND status = 'Y'");


                $tbl_tph = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.ket='Budget' AND b.id_detail='TPHT' AND $where");

                $bgt = mysqli_query($conn, "SELECT $field_mill_bgt FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bgt b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' AND b.id_detail='OER1' AND $where");

                $vcp0 = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail in ('CPOK','TOLH') AND $where");

                $db_mill = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail in ('CPOK' ,'TOLH') AND $where");

                // $db_mill = mysqli_query($conn, "SELECT * FROM  db_mill_sistem where  ket='Aktual' and id_detail in ('CPOK', 'TOLH') AND $where");

                $ary1 = mysqli_query($conn, "SELECT  $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail = 'CPOK' AND $where");

                $ary3 = mysqli_query($conn, "SELECT  $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail in ('CITT', 'CDTT', 'CBTT') AND $where");

                $mill_db = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail = 'CITT' AND $where");

                $mill_dashboard = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Aktual' AND b.id_detail = 'CITT' AND $where");

                $ary2 = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_bln b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='CPOK' AND $where");

                $mbl = mysqli_query($conn, "SELECT $field_bulanan_est FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail in ('RPNS','LOSE') AND $where");

                $dhi = mysqli_query($conn, "SELECT $field_harian_est FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail in ('RPNS','LOSE') AND $where");

                $srpn = mysqli_query($conn, "SELECT $field_harian_est FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mutubuah b ON b.estate = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail in ('RPNS','LOSE') AND $where");

                $data = [];
                // NAMA UNIT
                foreach ($rg as $key => $val) {
                  $data[$key] = $val;
                  $region = $val['nama_region'];
                  $no++;

                  $tph = get_sum_bgt_mill($tbl_tph, $region);
                  $data[$key] += ['tph' => $tph];

                  //-----------------------------------------------------------------	RIPENESS DAN LOSSES BRONDOLAN

                  $rpnsshi = get_sum_tsdhi_estate_id($w0, $dhi, 'RPNS', $region);
                  $loseshi = get_sum_tsdhi_estate_id($w0, $dhi, 'LOSE', $region);

                  $rpnssbl = get_mbsum_sbi_id($bln1, $mbl, 'RPNS', $region);
                  $losesbl = get_mbsum_sbi_id($bln1, $mbl, 'LOSE', $region);

                  $rata1 = array();
                  $rata2 = array();
                  for ($ns = 1; $ns <= $w0; $ns++) {
                    $tgl = 'tgl' . $ns;

                    $dr1 = get_hi_est_id($dhi, $region, $thn1, $bln1, 'RPNS', $tgl);
                    $dr2 = get_hi_est_id($dhi, $region, $thn1, $bln1, 'LOSE', $tgl);
                    if ($dr1 > 0) {
                      array_push($rata1, ['rpns' => $dr1]);
                    }
                    if ($dr2 > 0) {
                      array_push($rata2, ['lose' => $dr2]);
                    }
                  }

                  $jml_rpnr = count($rata1);
                  $sum_rpnr = array_sum(array_column($rata1, 'rpns'));

                  $rpnssd = $jml_rpnr > 0 ? $sum_rpnr / $jml_rpnr : 0;
                  $data[$key] += ['rpnssd' => $rpnssd];
                  $jml_losr = count($rata2);
                  $sum_losr = array_sum(array_column($rata2, 'lose'));
                  $losesd = $jml_losr > 0 ? $sum_losr / $jml_losr : 0;
                  $data[$key] += ['losesd' => $losesd];
                  $sb1 = array();
                  $sb2 = array();
                  $bln3 = ($bln1 == 1) ? 1 : $bln1 - 1;

                  for ($ns = 1; $ns <= $bln3; $ns++) {
                    $bsbl = 'b' . $ns;
                    $ds1 = 0;
                    $ds2 = 0;
                    $ds1 = get_sum_bi_id_est($bsbl, $mbl, 'RPNS', $region);
                    $ds2 = get_sum_bi_id_est($bsbl, $mbl, 'LOSE', $region);
                    if ($ds1 > 0) {
                      $sb1[] = array('rpns' => $ds1);
                    }

                    if ($ds2 > 0) {
                      $sb2[] = array('lose' => $ds2);
                    }
                  }

                  $jml_rpns = count($sb1);
                  $sum_rpns = array_sum(array_column($sb1, 'rpns'));
                  $rpnssb = ($jml_rpns + $jml_rpnr > 0) ? ($sum_rpns + $sum_rpnr) / ($jml_rpns + $jml_rpnr) : 0;
                  $data[$key]['rpnssb'] = $rpnssb;

                  $jml_loss = count($sb2);
                  $sum_loss = array_sum(array_column($sb2, 'lose'));
                  $losesb = ($jml_loss + $jml_losr > 0) ? ($sum_loss + $sum_losr) / ($jml_loss + $jml_losr) : 0;
                  $data[$key]['losesb'] = $losesb;

                  // KOLOM BGT
                  $bg = get_sum_bgt_mill_avarage($bgt, $region);
                  $data[$key] += ['bgtoer' => $bg];


                  // KOLOM HARI OER %
                  foreach ($stg as $y) {
                    $aa = $db_mill->num_rows - 1;
                    $cpk = 0;
                    $tlh = 0;
                    $oerhi = 0;
                    $cpok = get_hi_mill_id($db_mill, $region, $y['thn'], $y['bln'], 'CPOK', $y['tgl_db']);
                    $tolh = get_hi_mill_id($db_mill, $region, $y['thn'], $y['bln'], 'TOLH', $y['tgl_db']);
                    if ($cpok == 0 or $tolh == 0) {
                      $oerhi = 0;
                    } else {
                      $oerhi = ($cpok / $tolh) * 100;
                    }
                    $data[$key]['data_oerhi'][] = ['oerhi' => $oerhi];
                  }
                  $cpo_bln = get_sum_sbi_id_ket_2($bln1, 'b1', $thn1, $thn2, $vcp0, 'CPOK', 'Aktual', $region);
                  $cpobl =  $cpo_bln['bl'];
                  $cpotisdbl = $cpo_bln['sdbi'];

                  $tbo_bln = get_sum_sbi_id_ket_2($bln1, 'b1', $thn1, $thn2, $vcp0, 'TOLH', 'Aktual', $region);
                  $tbobl =  $tbo_bln['bl'];
                  $tbotisdbl = $tbo_bln['sdbi'];

                  if ($cpobl == 0 or $tbobl == 0) {
                    $oerbl = 0;
                  } else {
                    $oerbl = ($cpobl / $tbobl) * 100;
                  }

                  $cptisdhi = get_sum_tsdhi_id_2($w0, $db_mill, $thn1, $bln1, 'CPOK', $region);
                  $totisdhi = get_sum_tsdhi_id_2($w0, $db_mill, $thn1, $bln1, 'TOLH', $region);


                  if ($cptisdhi == 0 or $totisdhi == 0) {
                    $data[$key] += ['oersd' => 0];
                  } else {
                    $oersd = ($cptisdhi / $totisdhi) * 100;
                    $data[$key] += ['oersd' => $oersd];
                  }
                  if ($cpotisdbl == 0 or $tbotisdbl == 0) {
                    $data[$key] += ['oersl' => 0];
                  } else {
                    $oersl = ($cpotisdbl / $tbotisdbl) * 100;
                    $data[$key] += ['oersl' => $oersl];
                  }
                  if (($cpotisdbl + $cptisdhi) == 0 or ($tbotisdbl + $totisdhi) == 0) {
                    $data[$key] += ['oersb' => 0];
                  } else {
                    $oersb = (($cpotisdbl + $cptisdhi) / ($tbotisdbl + $totisdhi)) * 100;
                    $data[$key] += ['oersb' => $oersb];
                  }


                  foreach ($stg as $y) {
                    $rata3 = array();
                    $rata4 = array();
                    $rpns = get_esum_hi_avg_id($y['tgl_db'], $srpn, 'RPNS', $region);
                    $loses = get_esum_hi_avg_id($y['tgl_db'], $srpn, 'LOSE', $region);
                    if ($rpns > 0) {
                      array_push($rata3, ['rpns' => $rpns]);
                    }
                    if ($loses > 0) {
                      array_push($rata4, ['lose' => $loses]);
                    }
                    // print_r($rata3);
                    $jml_rpnr = count($rata3);
                    $sum_rpnr = array_sum(array_column($rata3, 'rpns'));
                    if ($sum_rpnr == 0 || $jml_rpnr == 0) {
                      $rpnshi = 0;
                      $data[$key]['data_rpnshi'][] = ['rpnshi' => $rpnshi];
                    } else {
                      $rpnshi = $sum_rpnr / $jml_rpnr;
                      $data[$key]['data_rpnshi'][] = ['rpnshi' => $rpnshi];
                    }


                    $jml_losr = count($rata4);
                    $sum_losr = array_sum(array_column($rata4, 'lose'));
                    if ($sum_losr == 0 or $jml_losr == 0) {
                      $losehi = 0;
                      $data[$key]['data_losehi'][] = ['losehi' => 0];
                    } else {
                      $losehi = $sum_losr / $jml_losr;
                      $data[$key]['data_losehi'][] = ['losehi' => $losehi];
                    }
                  }


                  $stot = stot2($rg2, $region);
                  $cposumsd = 0;
                  $cposumsl = 0;
                  $cposumsb = 0;
                  $tHI1 = 0;
                  $tSD1 = 0;
                  $tSB1 = 0;
                  foreach ($stot as $atot) {
                    $mill_ulang = $atot['nama_region'];
                    $cpsd = sum_tsdhi_mill($w0, $ary1, $mill_ulang);
                    $cposd = $cpsd;

                    $cpsl = sum_sbi_mill($bln1, $ary2, $mill_ulang);
                    $cposl = $cpsl;

                    $oHI1 = get_hi_mill_id_2($ary3, 'CITT', $mill_ulang, $ptg1);
                    $oSD1 = get_hi_mill_id_2($ary3, 'CDTT', $mill_ulang, $ptg1);
                    $oSB1 = get_hi_mill_id_2($ary3, 'CBTT', $mill_ulang, $ptg1);


                    $cposumsd += $cposd;
                    $cposumsl += $cposl;
                    $cposumsb = $cposumsd + $cposumsl;

                    $tHI1 += ($cposd + $cposl) * $oHI1;
                    $oilhi = $tHI1 / $cposumsb;
                    $tSD1 += ($cposd + $cposl) * $oSD1;

                    $tSB1 += ($cposd + $cposl) * $oSB1;
                  }
                  $oilsd = $tSD1 / $cposumsb;
                  $data[$key] += ['oilsd' => $oilsd];
                  $oilsb = $tSB1 / $cposumsb;
                  $data[$key] += ['oilsb' => $oilsb];

                  foreach ($stg as $y) {
                    if (substr($region, 3, 1) == 'M') {
                      $oilhi = get_esum_hi_mill($y['tgl_db'], $mill_db, $region);
                    } else {
                      $oilhi = get_esum_hi_mill_avg($y['tgl_db'], $mill_dashboard, $region);
                    }
                    $data[$key]['data_oilhi'][] = ['oilhi' => $oilhi];
                  }
                }


                // print_r($data);
                foreach ($data as $key => $row) {

                  if ($rpnsh2 > $rpns_poor1 and $rpnsh2 <= $rpns_poor2) {
                    $fph2 = '#FFF';
                    $wph2 = $merah;
                  } elseif ($rpnsh2 > $rpns_sati1 and $rpnsh2 <= $rpns_sati2) {
                    $fph2 = '#000';
                    $wph2 = $lime;
                  } elseif ($rpnsh2 > $rpns_fair1 and $rpnsh2 <= $rpns_fair2) {
                    $fph2 = '#000';
                    $wph2 = $kuning;
                  } elseif ($rpnsh2 > $rpns_good1 and $rpnsh2 <= $rpns_good2) {
                    $fph2 = '#000';
                    $wph2 = $hijau;
                  } else {
                    $fph2 = '#FFF';
                    $wph2 = '';
                  }
                  if ($rpnsh3 > $rpns_poor1 and $rpnsh3 <= $rpns_poor2) {
                    $fph3 = '#FFF';
                    $wph3 = $merah;
                  } elseif ($rpnsh3 > $rpns_sati1 and $rpnsh3 <= $rpns_sati2) {
                    $fph3 = '#000';
                    $wph3 = $lime;
                  } elseif ($rpnsh3 > $rpns_fair1 and $rpnsh3 <= $rpns_fair2) {
                    $fph3 = '#000';
                    $wph3 = $kuning;
                  } elseif ($rpnsh3 > $rpns_good1 and $rpnsh3 <= $rpns_good2) {
                    $fph3 = '#000';
                    $wph3 = $hijau;
                  } else {
                    $fph3 = '#FFF';
                    $wph3 = '';
                  }
                  if ($row['rpnssd'] > $rpns_poor1 and $row['rpnssd'] <= $rpns_poor2) {
                    $fph4 = '#FFF';
                    $wph4 = $merah;
                  } elseif ($row['rpnssd'] > $rpns_sati1 and $row['rpnssd'] <= $rpns_sati2) {
                    $fph4 = '#000';
                    $wph4 = $lime;
                  } elseif ($row['rpnssd'] > $rpns_fair1 and $row['rpnssd'] <= $rpns_fair2) {
                    $fph4 = '#000';
                    $wph4 = $kuning;
                  } elseif ($row['rpnssd'] > $rpns_good1 and $row['rpnssd'] <= $rpns_good2) {
                    $fph4 = '#000';
                    $wph4 = $hijau;
                  } else {
                    $fph4 = '#FFF';
                    $wph4 = '';
                  }
                  if ($row['rpnssb'] > $rpns_poor1 and $row['rpnssb'] <= $rpns_poor2) {
                    $fph5 = '#FFF';
                    $wph5 = $merah;
                  } elseif ($row['rpnssb'] > $rpns_sati1 and $row['rpnssb'] <= $rpns_sati2) {
                    $fph5 = '#000';
                    $wph5 = $lime;
                  } elseif ($row['rpnssb'] > $rpns_fair1 and $row['rpnssb'] <= $rpns_fair2) {
                    $fph5 = '#000';
                    $wph5 = $kuning;
                  } elseif ($row['rpnssb'] > $rpns_good1 and $row['rpnssb'] <= $rpns_good2) {
                    $fph5 = '#000';
                    $wph5 = $hijau;
                  } else {
                    $fph5 = '#FFF';
                    $wph5 = '';
                  }
                  //Berondolan
                  if ($loseh1 > $lose_poor1 and $loseh1 <= $lose_poor2) {
                    $fpj1 = '#FFF';
                    $wpj1 = $merah;
                  } elseif ($loseh1 > $lose_sati1 and $loseh1 <= $lose_sati2) {
                    $fpj1 = '#000';
                    $wpj1 = $lime;
                  } elseif ($loseh1 > $lose_fair1 and $loseh1 <= $lose_fair2) {
                    $fpj1 = '#000';
                    $wpj1 = $kuning;
                  } elseif ($loseh1 > $lose_good1 and $loseh1 <= $lose_good2) {
                    $fpj1 = '#000';
                    $wpj1 = $hijau;
                  } else {
                    $fpj1 = '#FFF';
                    $wpj1 = '';
                  }
                  if ($loseh2 > $lose_poor1 and $loseh2 <= $lose_poor2) {
                    $fpj2 = '#FFF';
                    $wpj2 = $merah;
                  } elseif ($loseh2 > $lose_sati1 and $loseh2 <= $lose_sati2) {
                    $fpj2 = '#000';
                    $wpj2 = $lime;
                  } elseif ($loseh2 > $lose_fair1 and $loseh2 <= $lose_fair2) {
                    $fpj2 = '#000';
                    $wpj2 = $kuning;
                  } elseif ($loseh2 > $lose_good1 and $loseh2 <= $lose_good2) {
                    $fpj2 = '#000';
                    $wpj2 = $hijau;
                  } else {
                    $fpj2 = '#FFF';
                    $wpj2 = '';
                  }
                  if ($loseh3 > $lose_poor1 and $loseh3 <= $lose_poor2) {
                    $fpj3 = '#FFF';
                    $wpj3 = $merah;
                  } elseif ($loseh3 > $lose_sati1 and $loseh3 <= $lose_sati2) {
                    $fpj3 = '#000';
                    $wpj3 = $lime;
                  } elseif ($loseh3 > $lose_fair1 and $loseh3 <= $lose_fair2) {
                    $fpj3 = '#000';
                    $wpj3 = $kuning;
                  } elseif ($loseh3 > $lose_good1 and $loseh3 <= $lose_good2) {
                    $fpj3 = '#000';
                    $wpj3 = $hijau;
                  } else {
                    $fpj3 = '#FFF';
                    $wpj3 = '';
                  }
                  if ($row['losesd'] > $lose_poor1 and $row['losesd'] <= $lose_poor2) {
                    $fpj4 = '#FFF';
                    $wpj4 = $merah;
                  } elseif ($row['losesd'] > $lose_sati1 and $row['losesd'] <= $lose_sati2) {
                    $fpj4 = '#000';
                    $wpj4 = $lime;
                  } elseif ($row['losesd'] > $lose_fair1 and $row['losesd'] <= $lose_fair2) {
                    $fpj4 = '#000';
                    $wpj4 = $kuning;
                  } elseif ($row['losesd'] > $lose_good1 and $row['losesd'] <= $lose_good2) {
                    $fpj4 = '#000';
                    $wpj4 = $hijau;
                  } else {
                    $fpj4 = '#FFF';
                    $wpj4 = '';
                  }
                  if ($row['losesb'] > $lose_poor1 and $row['losesb'] <= $lose_poor2) {
                    $fpj5 = '#FFF';
                    $wpj5 = $merah;
                  } elseif ($row['losesb'] > $lose_sati1 and $row['losesb'] <= $lose_sati2) {
                    $fpj5 = '#000';
                    $wpj5 = $lime;
                  } elseif ($row['losesb'] > $lose_fair1 and $row['losesb'] <= $lose_fair2) {
                    $fpj5 = '#000';
                    $wpj5 = $kuning;
                  } elseif ($row['losesb'] > $lose_good1 and $row['losesb'] <= $lose_good2) {
                    $fpj5 = '#000';
                    $wpj5 = $hijau;
                  } else {
                    $fpj5 = '#FFF';
                    $wpj5 = '';
                  }

                  $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
                  $bb = $style['bb'];
                  $tebal = $style['tebal'];

                ?>
                  <tr class="<?php echo $tebal ?>" style="border: 1px solid black">
                    <td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($row['nama_region']); ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                      <?= $row['tph'] == 0 ? '' : number_format($row['tph'], 0, ",", ".") ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;">
                      <?= ($row['bgtoer'] == 0) ?  '' : number_format($row['bgtoer'], 2); ?></td>
                    <?php foreach ($row['data_oerhi'] as $r) { ?>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
													color:<?= ($r['oerhi'] < $row['bgtoer']) ? '#F00' : '' ?>">
                        <?php if ($r['oerhi'] == 0) {
                          echo '';
                        } else {
                          echo number_format($r['oerhi'], 2);
                        } ?></td>
                    <?php } ?>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;color:<?= ($row['oersd'] < $row['bgtoer']) ? '#F00' : '' ?>">
                      <?php if ($row['oersd'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['oersd'], 2);
                      } ?></td>

                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;color:<?= ($row['oersb'] < $row['bgtoer']) ? '#F00' : '' ?>">
                      <?php if ($row['oersb'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['oersb'], 2);
                      } ?></td>
                    <?php foreach ($row['data_rpnshi'] as $rr) {
                      if ($rr['rpnshi'] > $rpns_poor1 and $rr['rpnshi'] <= $rpns_poor2) {
                        $fphi = '#FFF';
                        $wphi = $merah;
                      } elseif ($rr['rpnshi'] > $rpns_sati1 and $rr['rpnshi'] <= $rpns_sati2) {
                        $fphi = '#000';
                        $wphi = $lime;
                      } elseif ($rr['rpnshi'] > $rpns_fair1 and $rr['rpnshi'] <= $rpns_fair2) {
                        $fphi = '#000';
                        $wphi = $kuning;
                      } elseif ($rr['rpnshi'] > $rpns_good1 and $rr['rpnshi'] <= $rpns_good2) {
                        $fphi = '#000';
                        $wphi = $hijau;
                      } else {
                        $fphi = '#FFF';
                        $wphi = '';
                      }
                    ?>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wphi ?>;color:<?php echo $fphi ?>">
                        <?php if ($rr['rpnshi'] == 0) {
                          echo '';
                        } else {
                          echo number_format($rr['rpnshi'], 2);
                        } ?></td>
                    <?php } ?>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wph4 ?>;color:<?php echo $fph4 ?>">
                      <?php if ($row['rpnssd'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['rpnssd'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wph5 ?>;color:<?php echo $fph5 ?>">
                      <?php if ($row['rpnssb'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['rpnssb'], 2);
                      } ?></td>

                    <?php foreach ($row['data_losehi'] as $rrr) {
                      if ($rrr['losehi'] > $lose_poor1 and $rrr['losehi'] <= $lose_poor2) {
                        $fpji = '#FFF';
                        $wpji = $merah;
                      } elseif ($rrr['losehi'] > $lose_sati1 and $rrr['losehi'] <= $lose_sati2) {
                        $fpji = '#000';
                        $wpji = $lime;
                      } elseif ($rrr['losehi'] > $lose_fair1 and $rrr['losehi'] <= $lose_fair2) {
                        $fpji = '#000';
                        $wpji = $kuning;
                      } elseif ($rrr['losehi'] > $lose_good1 and $rrr['losehi'] <= $lose_good2) {
                        $fpji = '#000';
                        $wpji = $hijau;
                      } else {
                        $fpji = '#FFF';
                        $wpji = '';
                      }

                    ?>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpji ?>;color:<?php echo $fpji ?>">
                        <?php if ($rrr['losehi'] == 0) {
                          echo '';
                        } else {
                          echo number_format($rrr['losehi'], 2);
                        } ?></td>
                    <?php } ?>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpj4 ?>;color:<?php echo $fpj4 ?>">
                      <?php if ($row['losesd'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['losesd'], 2);
                      } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpj5 ?>;color:<?php echo $fpj5 ?>">
                      <?php if ($row['losesb'] == 0) {
                        echo '';
                      } else {
                        echo number_format($row['losesb'], 2);
                      } ?></td>

                    <?php foreach ($row['data_oilhi'] as $x) {
                    ?>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;color:<?= ($x['oilhi'] > 1.3) ? '#F00' : '' ?>">
                        <?php if ($x['oilhi'] == 0) {
                          echo '';
                        } else {
                          echo number_format($x['oilhi'], 2);
                        } ?></td>
                    <?php } ?>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
color:<?php if ($row['oilsd'] > 1.3) {
                    echo '#F00';
                  } else {
                    echo '';
                  } ?>"><?php if ($row['oilsd'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['oilsd'], 2);
                        } ?></td>
                    <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
color:<?php if ($row['oilsb'] > 1.3) {
                    echo '#F00';
                  } else {
                    echo '';
                  } ?>"><?php if ($row['oilsb'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['oilsb'], 2);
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
      // fixedHeader: {
      //   header: true,
      //   footer: true
      // }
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