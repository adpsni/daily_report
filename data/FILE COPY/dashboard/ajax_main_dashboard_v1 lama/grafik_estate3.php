<?php
include '../../conn.php';
include '../../fungsi.php';
// include '../../include.php';
if (isset($_GET['lap_work_quality']) && isset($_GET['detail_work_quality'])) {
  $pu = $_GET["pu"];
  $pi = $_GET["pi"];
  $lap_work = $_GET['lap_work_quality'];
  $lap_detail = $_GET['detail_work_quality'];
  $pl = date("d-m-Y", strtotime('-1 day', strtotime($pi)));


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
  $bl = 'b' . $bln2;
  $bi = 'b' . $bln1;
  $sbl = sdbl($bln1);
  $sebulan = sbln($bln1);
  $eshow = esum($pu);
  $mshow = msum($pu);

  if ($bln1 == 1) {
    $thn1 = $thn1 - 1;
  }

  if ($lap_work == 'ffb_quality') {
    $n = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and id='$lap_detail' and detail='Excellent' THEN sub1 ELSE 0 END) AS exce1,
	sum(CASE WHEN tahun='$thn1' and id='$lap_detail' and detail='Excellent' THEN sub2 ELSE 0 END) AS exce2,
	sum(CASE WHEN tahun='$thn1' and id='$lap_detail' and detail='Good' THEN sub1 ELSE 0 END) AS good1,
	sum(CASE WHEN tahun='$thn1' and id='$lap_detail' and detail='Good' THEN sub2 ELSE 0 END) AS good2,
	sum(CASE WHEN tahun='$thn1' and id='$lap_detail' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS sati1,
	sum(CASE WHEN tahun='$thn1' and id='$lap_detail' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS sati2,
	sum(CASE WHEN tahun='$thn1' and id='$lap_detail' and detail='Fair' THEN sub1 ELSE 0 END) AS fair1,
	sum(CASE WHEN tahun='$thn1' and id='$lap_detail' and detail='Fair' THEN sub2 ELSE 0 END) AS fair2,
	sum(CASE WHEN tahun='$thn1' and id='$lap_detail' and detail='Poor' THEN sub1 ELSE 0 END) AS poor1,
	sum(CASE WHEN tahun='$thn1' and id='$lap_detail' and detail='Poor' THEN sub2 ELSE 0 END) AS poor2
  FROM db_mutubuah_std  ");
    while ($d = mysqli_fetch_array($n)) {
      $good1 = $d['good1'];
      $good2 = $d['good2'];
      $sati1 = $d['sati1'];
      $sati2 = $d['sati2'];
      $fair1 = $d['fair1'];
      $fair2 = $d['fair2'];
      $poor1 = $d['poor1'];
      $poor2 = $d['poor2'];
    }
  }


  $mg = date('Y-01-01', strtotime($pi));
  $tgl_awal = date('Y-m-01', strtotime($mg));

  $pi_year = date('Y', strtotime($pi));
  $pl_year = date('Y', strtotime($pl));
  $current_year = date('Y');
  $month = date('m', strtotime($pi));

  if (substr($month, 0, 1) == 0) {
    $current_month = substr($month, 1);
  } else {
    $current_month = $month;
  }
  if (date('d', strtotime($pi)) == '31') {
    $bln_l = date('m', strtotime('-31 days', strtotime($pi)));
  } else {
    $bln_l = date('m', strtotime('-1 month', strtotime($pi)));
  }
  if (substr($bln_l, 0, 1) == 0) {
    $bln_lalu = substr($bln_l, 1);
  } else {
    $bln_lalu = $bln_l;
  }


  if ($current_month != 1 && $current_year == $pi_year) {
    $thn1 = $pi_year;
    $bg1 = 'b' . ($bln_lalu - 2);
    $bg2 = 'b' . ($bln_lalu - 1);
    $bg3 = 'b' . ($bln_lalu);
    $bln1 = $bln_lalu;
    // var_dump('ok1', $current_month, $bln1, $thn1);
  } elseif ($current_month == 1 && $current_year == $pi_year) {
    $thn1 = $pi_year - 1;
    $bg1 = 'b' . ($bln_lalu - 2);
    $bg2 = 'b' . ($bln_lalu - 1);
    $bg3 = 'b' . ($bln_lalu);
    $bg4 = 'b' . $bln_lalu;
    $bln1 = $bln_lalu;
    // var_dump('ok2', $current_month, $bln1, $thn1);
  } elseif ($current_month != 1 && $current_year != $pi_year) {
    $thn1 = $pi_year;
    $bg1 = 'b' . ($current_month - 2);
    $bg2 = 'b' . ($current_month - 1);
    $bg3 = 'b' . ($current_month);
    $bg4 = 'b' . $current_month;
    $bln1 = $current_month;
    // var_dump('ok3', $current_month, $bln1, $thn1);
  } elseif ($current_month == 1 && $current_year != $pi_year) {
    $thn1 = $pi_year - 1;
    $bg1 = 'b' . ($bln_lalu - 2);
    $bg2 = 'b' . ($bln_lalu - 1);
    $bg3 = 'b' . ($bln_lalu);
    $bg4 = 'b' . $bln_lalu;
    $bln1 = $bln_lalu;
    // var_dump('ok4', $current_month, $bln1, $thn1);
  }

  // if ($pi_year - $pl_year > 0) {
  //   $thn1 = $pl_year;
  //   $bg1 = 'b' . ($bln_lalu - 2);
  //   $bg2 = 'b' . ($bln_lalu - 1);
  //   $bg3 = 'b' . ($bln_lalu);
  //   $bln1 = $bln_lalu;
  //   var_dump('ok1', $bln1, $thn1);
  // } elseif ($current_month == 1 && $pl_year == $pi_year && $current_year - $pi_year > 0) {
  //   $thn1 = $pi_year;
  //   $bg1 = 'b' . ($current_month - 2);
  //   $bg2 = 'b' . ($current_month - 1);
  //   $bg3 = 'b' . $current_month;
  //   var_dump('ok2', $bln1, $thn1);
  // } else {
  //   $thn1 = $pi_year;
  //   $bg1 = 'b' . ($bln_lalu - 2);
  //   $bg2 = 'b' . ($bln_lalu - 1);
  //   $bg3 = 'b' . ($bln_lalu);
  //   $bln1 = $bln_lalu;
  //   var_dump('ok3', $bln1, $thn1);
  // }
  // var_dump($bln1, $thn1);
  // if ($current_month == 1 && $current_year == $pi_year) {
  //   var_dump('ok1');
  //   $thn1 = $pi_year - 1;
  //   $bg1 = 'b' . ($bln_lalu - 2);
  //   $bg2 = 'b' . ($bln_lalu - 1);
  //   $bg3 = 'b' . ($bln_lalu);
  // } elseif ($current_year > $pi_year) {
  //   var_dump('ok2');
  //   $thn1 = $pi_year;
  //   $bg1 = 'b' . ($current_month - 2);
  //   $bg2 = 'b' . ($current_month - 1);
  //   $bg3 = 'b' . $current_month;
  // } else {
  //   var_dump('ok3');
  //   $thn1 = $pi_year;
  //   $bg1 = 'b' . ($current_month - 3);
  //   $bg2 = 'b' . ($current_month - 2);
  //   $bg3 = 'b' . ($current_month - 1);
  // }
  $tp = array();
  if (substr($pu, 0, 3) == 'BGA') {
    $fln = 1;
  } elseif (substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
    $fln = 2;
  } elseif (substr($pu, 0, 3) == 'REG') {
    $fln = 3;
  } elseif (substr($pu, 0, 3) == 'Are') {
    $fln = 4;
  } elseif (substr($pu, 3, 1) == 'E') {
    $fln = 5;
  }

  //$tp = array('PROVINSI', 'REGION', 'AREA', 'ESTATE','DIVISI');
  $tp = array('REGION', 'AREA', 'ESTATE', 'DIVISI');

  if ($lap_work == 'work_quality') {
    $dbl = mysqli_query($conn, "SELECT * FROM db_work_quality_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='$lap_detail' ");
    $ls = mysqli_query($conn, "SELECT * FROM db_work_quality_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='$lap_detail' ");
    $data = array();
    foreach ($tp as $item) {
      //if($pu=='BGA' and $item=='PROVINSI'){$whr = "a.lokasi<>'' and a.rank='LOK' ";}
      if ($pu == 'BGA' and $item == 'REGION') {
        $whr = "a.lokasi<>'' and a.rank='REG' ";
      } elseif ($pu == 'BGA' and $item == 'AREA') {
        $whr = "a.lokasi<>'' and a.rank='AREA' ";
      } elseif ($pu == 'BGA' and $item == 'ESTATE') {
        $whr = "a.lokasi<>'' and a.rank='ESTATE' ";
      } elseif ($pu == 'BGA' and $item == 'DIVISI') {
        $whr = "a.lokasi<>'' and a.rank='DIVISI' and a.kkr='AKTIF' ";
      } elseif ((substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') and $item == 'REGION') {
        $whr = "a.lokasi='$pu' and a.rank='REG' ";
      } elseif ((substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') and $item == 'AREA') {
        $whr = "a.lokasi='$pu' and a.rank='AREA' ";
      } elseif ((substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') and $item == 'ESTATE') {
        $whr = "a.lokasi='$pu' and a.rank='ESTATE' ";
      } elseif ((substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') and $item == 'DIVISI') {
        $whr = "a.lokasi='$pu' and a.rank='DIVISI' and a.kkr='AKTIF' ";
      } elseif (substr($pu, 0, 3) == 'REG' and $item == 'AREA') {
        $whr = "a.rg='$pu' and a.rank='AREA' ";
      } elseif (substr($pu, 0, 3) == 'REG' and $item == 'ESTATE') {
        $whr = "a.rg='$pu' and a.rank='ESTATE' ";
      } elseif (substr($pu, 0, 3) == 'REG' and $item == 'DIVISI') {
        $whr = "a.rg='$pu' and a.rank='DIVISI' and a.kkr='AKTIF' ";
      } elseif (substr($pu, 0, 3) == 'Are' and $item == 'ESTATE') {
        $whr = "a.ar='$pu' and a.rank='ESTATE' ";
      } elseif (substr($pu, 0, 3) == 'Are' and $item == 'DIVISI') {
        $whr = "a.ar='$pu' and a.rank='DIVISI' and a.kkr='AKTIF' ";
      } elseif (substr($pu, 3, 1) == 'E' and $item == 'DIVISI') {
        $whr = "left(a.nama_region,4)='$pu' and a.rank='DIVISI' and a.kkr='AKTIF' ";
      }

      $ck = mysqli_query($conn, "SELECT a.lokasi, a.rg, a.ar, a.nama_region, b.$bl as nik, c.nama_tampil, c.foto FROM db_region a left join db_pejabat_unit b on b.tahun=$thn1 and b.estate=a.nama_region left join db_pejabat c on b.$bl=c.nik where $whr");
      // $ck = mysqli_query($conn, "SELECT a.lokasi, a.rg, a.ar, a.nama_region, b.$bi as nik, c.nama_tampil, c.foto FROM db_region a left join db_pejabat_unit b on b.tahun=$thn1 and b.estate=a.nama_region left join db_pejabat c on b.$bi=c.nik where $whr");



      foreach ($ck as $list) {
        $sbi = 0;
        $jl = 0;
        $region = $list['nama_region'];

        for ($i = 1; $i <= $bln1; $i++) {
          $bj = 'b' . $i;

          foreach ($dbl as $k => $v) {
            if (strtoupper($v['estate']) == strtoupper($list['nama_region'])) {
              if ($v[$bj] > 0) {
                $sbi += $v[$bj];
                $jl++;
              }
            }
          }
        }
        if ($sbi == 0 && $jl == 0) {
          $ttl = 0;
        } else {
          $ttl = $sbi / $jl;
        }

        // $ls = mysqli_query($conn, "SELECT * FROM db_work_quality_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='$lap_detail' and estate='$list[nama_region]' ");

        $b1 = 0;
        $b2 = 0;
        $b3 = 0;
        foreach ($ls as $row) {
          if (strtoupper($row['estate']) == strtoupper($region)) {
            $b1 = $row[$bg1];
            $b2 = $row[$bg2];
            $b3 = $row[$bg3];
          }
        }
        // $f = mysqli_fetch_array($ls);
        $data[$list['nama_region']] = [
          $b1, $b2, $b3, $ttl,
          $item, $list['ar'], $list['rg'], $list['nik'], $list['nama_tampil'], $jl, $list['foto'], [$lap_detail]
        ];
      }
    }
  } elseif ($lap_work == 'ffb_quality') {
    $dbl = mysqli_query($conn, "SELECT * FROM db_mutubuah_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='$lap_detail' ");
    $ls = mysqli_query($conn, "SELECT *
        FROM db_mutubuah_bln WHERE tahun='$thn1' and id_detail='$lap_detail' ");
    $data = array();
    foreach ($tp as $item) {
      //if($pu=='BGA' and $item=='PROVINSI'){$whr = "a.lokasi<>'' and a.rank='LOK' ";}
      if ($pu == 'BGA' and $item == 'REGION') {
        $whr = "a.lokasi<>'' and a.rank='REG' ";
      } elseif ($pu == 'BGA' and $item == 'AREA') {
        $whr = "a.lokasi<>'' and a.rank='AREA' ";
      } elseif ($pu == 'BGA' and $item == 'ESTATE') {
        $whr = "a.lokasi<>'' and a.rank='ESTATE' ";
      } elseif ($pu == 'BGA' and $item == 'DIVISI') {
        $whr = "a.lokasi<>'' and a.rank='DIVISI' and a.kkr='AKTIF' ";
      } elseif ((substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') and $item == 'REGION') {
        $whr = "a.lokasi='$pu' and a.rank='REG' ";
      } elseif ((substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') and $item == 'AREA') {
        $whr = "a.lokasi='$pu' and a.rank='AREA' ";
      } elseif ((substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') and $item == 'ESTATE') {
        $whr = "a.lokasi='$pu' and a.rank='ESTATE' ";
      } elseif ((substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') and $item == 'DIVISI') {
        $whr = "a.lokasi='$pu' and a.rank='DIVISI' and a.kkr='AKTIF' ";
      } elseif (substr($pu, 0, 3) == 'REG' and $item == 'AREA') {
        $whr = "a.rg='$pu' and a.rank='AREA' ";
      } elseif (substr($pu, 0, 3) == 'REG' and $item == 'ESTATE') {
        $whr = "a.rg='$pu' and a.rank='ESTATE' ";
      } elseif (substr($pu, 0, 3) == 'REG' and $item == 'DIVISI') {
        $whr = "a.rg='$pu' and a.rank='DIVISI' and a.kkr='AKTIF' ";
      } elseif (substr($pu, 0, 3) == 'Are' and $item == 'ESTATE') {
        $whr = "a.ar='$pu' and a.rank='ESTATE' ";
      } elseif (substr($pu, 0, 3) == 'Are' and $item == 'DIVISI') {
        $whr = "a.ar='$pu' and a.rank='DIVISI' and a.kkr='AKTIF' ";
      } elseif (substr($pu, 3, 1) == 'E' and $item == 'DIVISI') {
        $whr = "left(a.nama_region,4)='$pu' and a.rank='DIVISI' and a.kkr='AKTIF' ";
      }

      $ck = mysqli_query($conn, "SELECT a.lokasi, a.rg, a.ar, a.nama_region,b.$bl as nik, c.nama_tampil, c.foto FROM db_region a left join db_pejabat_unit b on b.tahun=$thn1 and b.estate=a.nama_region left join db_pejabat c on b.$bl=c.nik where $whr  ");
      // $ck = mysqli_query($conn, "SELECT a.lokasi, a.rg, a.ar, a.nama_region,b.$bi as nik, c.nama_tampil, c.foto FROM db_region a left join db_pejabat_unit b on b.tahun=$thn1 and b.estate=a.nama_region left join db_pejabat c on b.$bi=c.nik where $whr  ");
      foreach ($ck as $list) {
        $region = $list['nama_region'];
        $sbi = 0;
        $jl = 0;
        for ($i = 1; $i <= $bln1; $i++) {
          $bj = 'b' . $i;

          foreach ($dbl as $k => $v) {
            if (strtoupper($v['estate']) == strtoupper($list['nama_region'])) {
              if ($v[$bj] > 0) {
                $sbi += $v[$bj];
                $jl++;
              }
            }
          }
        }

        if ($sbi == 0 && $jl == 0) {
          $ttl = 0;
        } else {
          $ttl = $sbi / $jl;
        }

        // $ls = mysqli_query($conn, "SELECT *
        // FROM db_mutubuah_bln WHERE tahun='$thn1' and id_detail='$lap_detail' and estate='$list[nama_region]' ");
        // $f = mysqli_fetch_array($ls);
        $b1 = 0;
        $b2 = 0;
        $b3 = 0;
        foreach ($ls as $row) {
          if (strtoupper($row['estate']) == strtoupper($region)) {
            $b1 = $row[$bg1];
            $b2 = $row[$bg2];
            $b3 = $row[$bg3];
          }
        }
        $data[$list['nama_region']] = [
          $b1, $b2, $b3, $ttl,
          $item, $list['ar'], $list['rg'], $list['nik'], $list['nama_tampil'], $jl, $list['foto'], [$lap_detail]
        ];
      }
    }
  }

  if ($data[$region][11][0] == 'UNRP' || $data[$region][11][0] == 'UNDR' || $data[$region][11][0] == 'OVER' || $data[$region][11][0] == 'KONT') {
    $sorting_keys = array_column($data, 3);
    array_multisort($sorting_keys, SORT_ASC, $data);
  } else {
    $sorting_keys = array_column($data, 3);
    array_multisort($sorting_keys, SORT_DESC, $data);
  }

  // var_dump($data);
?>
  <?php //var_dump($bg1, $bg2, $bg3); 
  ?>
  <?php $bb = array('JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGT', 'SEP', 'OKT', 'NOV', 'DES'); ?>

  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">

          <ul class="nav nav-tabs nav-pills mb-3" id="pills-tab" role="tablist">
            <?php
            $n = 0;
            foreach ($tp as $item) {
              $n++;
              if ($n == 1) {
                $ac = 'active';
              } else {
                $ac = '';
              } ?>
              <li class="nav-item" role="presentation">
                <button class="nav-link <?php echo $ac ?>" id="pills-<?php echo $n ?>-tab" name="btn_id" data-bs-toggle="pill" data-bs-target="#fill-<?php echo $n ?>" type="button" role="tab" aria-controls="pills-<?php echo $n ?>" aria-selected="true"><?php echo $item; ?></button>
              </li>
            <?php
            } ?>
          </ul>

          <div class="tab-content pt-<?php echo $n ?>" id="myTabContent">
            <?php
            $nt = 0;
            foreach ($tp as $item) {
              $nt++;
              if ($nt == 1) {
                $ac = 'active';
              } else {
                $ac = '';
              } ?>
              <div class="tab-pane fade show <?php echo $ac ?>" id="fill-<?php echo $nt ?>" role="tabpanel" aria-labelledby="<?php echo $nt ?>-tab">
                <div class="table-responsive">
                  <table id="example" class="table-hover table-bordered" width="100%">
                    <thead class="bg-primary">
                      <tr class="text-white" style="border: 1px solid black">
                        <th class="text-white bg-primary" style="left:0;vertical-align:middle;text-align:center; width:100px">No</th>
                        <th class="text-white bg-primary" style="left:0;vertical-align:middle;text-align:center; ">Unit</th>
                        <th class="text-white bg-primary" style="left:0;vertical-align:middle;text-align:center">Nama<br>Pejabat</th>
                        <?php if ($bg1 != 'b0') {
                        ?>
                          <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg1) - 1] ?></th>
                        <?php } ?>

                        <?php if ($bg2 !== 'b0') {
                        ?>
                          <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg2) - 1] ?></th>
                        <?php
                        } ?>
                        <?php if ($bg3 !== 'b0') {
                        ?>
                          <th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg3) - 1] ?></th>
                        <?php
                        } ?>


                        <!-- <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Bi</th> -->
                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">sdBi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $no = 0;
                      // var_dump($data);
                      foreach ($data as $key => $values) {
                        // if ($values[5] == $item) {
                        if ($values[4] == $item) {
                          $no++; ?>
                          <tr>
                            <td class="td" style="left:0;vertical-align:middle;text-align:center;background:#FFF;white-space: nowrap"><?php echo $no; ?></td>
                            <td class="td" style="left:0;vertical-align:middle;text-align:center;background:#FFF;white-space: nowrap"><?php echo uk($key); ?></td>

                            <td class="td" style="left:0;width:300px;vertical-align:middle;text-align:left;background:#FFF;cursor:pointer;white-space: nowrap; color:
                            <?php if ($values[10] == 1) {
                              echo '#00F';
                            } else {
                              echo '';
                            } ?>" data-bs-toggle="modal" href="#lihat_foto" data-nik="<?php echo $values[7] ?>" data-nama="<?php echo $values[8] ?>" data-region="<?php echo $values[6] ?>" data-area="<?php echo uk($values[5]) ?>" data-unit="<?php echo $key ?>" data-cda="<?php echo $values[10] ?>">
                              <?php echo $values[8] ?></td>

                            <?php

                            $v = 0;
                            foreach ($values as $value) {

                              $v++;
                              if ($v <= 4) {
                                if ($lap_work == 'work_quality') {
                                  if ($v > $bln1 && $v < 3) {
                                    $wb0 = '';
                                    $wf0 = $hitam;
                                  } else {
                                    if ($value > 0 && $value <= 50) {
                                      $wb0 = $merah;
                                      $wf0 = $putih;
                                    } elseif ($value > 50 && $value <= 70) {
                                      $wb0 = $kuning;
                                      $wf0 = $hitam;
                                    } elseif ($value > 70 && $value <= 80) {
                                      $wb0 = $lime;
                                      $wf0 = $hitam;
                                    } elseif ($value > 80 && $value <= 90) {
                                      $wb0 = $hijau;
                                      $wf0 = $hitam;
                                    } elseif ($value > 90 && $value <= 1000) {
                                      $wb0 = $biru;
                                      $wf0 = $putih;
                                    } else {
                                      $wb0 = '';
                                      $wf0 = $hitam;
                                    }
                                  }
                                } else {
                                  if ($v > $bln1 && $v < 3) {
                                    $wf0 = '#FFF';
                                    $wb0 = '';
                                  } else {
                                    if ($value > 0 && $value > $poor1 and $value <= $poor2) {
                                      $wf0 = '#FFF';
                                      $wb0 = $merah;
                                    } elseif ($value > 0 && $value > $sati1 && $value <= $sati2) {
                                      $wf0 = '#000';
                                      $wb0 = $lime;
                                    } elseif ($value > 0 && $value > $fair1 && $value <= $fair2) {
                                      $wf0 = '#000';
                                      $wb0 = $kuning;
                                    } elseif ($value > 0 && $value > $good1 && $value <= $good2) {
                                      $wf0 = '#000';
                                      $wb0 = $hijau;
                                    } else {
                                      $wf0 = '#FFF';
                                      $wb0 = '';
                                    }
                                  }
                                }
                            ?>

                                <td class="td" style="vertical-align:middle;text-align:right;background:<?php echo $wb0 ?>;color:<?php echo $wf0 ?>">
                                <?php
                                // if ($v > $bln1 && $v < 3) {
                                // echo 'oooo';
                                // } else {
                                if (!empty($value)) {
                                  echo number_format($value, 2, ',', ',');
                                } else {
                                  echo '';
                                }
                                // }
                              }
                                ?></td>
                              <?php } ?>

                          </tr>
                      <?php
                        }
                      }
                      ?>
                    </tbody>
                  </table>
                </div>
              </div>
            <?php
            } ?>
          </div>

        </div>
      </div>
    </div>
  </div>



  <script>
    $(document).ready(function() {
      var activeTable = null;

      function initializeDataTable(tabId) {
        if (activeTable !== null && typeof activeTable !== 'undefined') {
          activeTable.destroy();
          activeTable = null;
        }
        console.log(tabId);


        activeTable = $(tabId).find('table').DataTable({
          "aLengthMenu": [
            [20, 40, 60, 80, 100, -1],
            [20, 40, 60, 80, 100, "All"]
          ],
          "iDisplayLength": 20,
          "oLanguage": {
            "sInfo": "", //mengosongkan teks "Showing 1 to 10 of 159 entries"
          },
          // responsive: true,
          paging: true,
          searching: false,
          bSort: false,
          fixedColumns: {
            left: 3
          },
        });
      }
      // Inisialisasi DataTables untuk tab pertama
      initializeDataTable('#fill-1');

      $('button[name="btn_id"]').on('click', function() {
        var targetTabId = $(this).data('bs-target');
        console.log(targetTabId); // Ambil data-bs-target yang mengacu pada ID tab yang sesuai
        initializeDataTable(targetTabId); // Inisialisasi DataTables untuk tab yang baru aktif
      });
    });
  </script>
<?php
}
?>