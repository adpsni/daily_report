<?php
include '../../conn.php';
include '../../fungsi.php';
// include '../../include.php';

$pu = $_GET["pu"];
$pi = $_GET["pi"];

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
if (date('d', strtotime($pi)) == '31') {
  $bln = date('m', strtotime('-31 days', strtotime($pi)));
} else {
  $bln = date('m', strtotime('-1 month', strtotime($pi)));
}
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
  $bln = date('m', strtotime('-31 days', strtotime($pi)));
} else {
  $bln = date('m', strtotime('-1 month', strtotime($pi)));
}
if (substr($bln, 0, 1) == 0) {
  $bln_lalu = substr($bln, 1);
} else {
  $bln_lalu = $bln;
}
// var_dump($pl_year, $pi_year);
if ($current_month == 1 && $current_year == $pi_year) {
  $thn1 = $pi_year - 1;
  $bg1 = 'b' . ($bln_lalu - 2);
  $bg2 = 'b' . ($bln_lalu - 1);
  $bg3 = 'b' . ($bln_lalu);
  $bg4 = 'b' . $bln_lalu;
  $bln1 = $bln_lalu;
  //var_dump('ok1', $current_month, $bg1, $bg2, $bg3);
} else if ($current_month != 1  && $current_year == $pi_year) {
  $thn1 = $pi_year;
  $bg1 = 'b' . ($bln_lalu - 2);
  $bg2 = 'b' . ($bln_lalu - 1);
  $bg3 = 'b' . ($bln_lalu);
  $bg4 = 'b' . $bln_lalu;
  $bln1 = $bln_lalu;
  //var_dump('ok2', $current_month, $bg1, $bg2, $bg3);
} elseif ($current_month != 1 && $current_year != $pi_year) {
  $thn1 = $pi_year;
  $bg1 = 'b' . ($current_month - 2);
  $bg2 = 'b' . ($current_month - 1);
  $bg3 = 'b' . ($current_month);
  $bg4 = 'b' . $current_month;
  $bln1 = $current_month;
  //var_dump('ok3', $current_month, $bg1, $bg2, $bg3);
} elseif ($current_month == 1 && $current_year != $pi_year) {
  $thn1 = $pi_year - 1;
  $bg1 = 'b' . ($bln_lalu - 2);
  $bg2 = 'b' . ($bln_lalu - 1);
  $bg3 = 'b' . ($bln_lalu);
  $bg4 = 'b' . $bln_lalu;
  $bln1 = $bln_lalu;
  //var_dump('ok4', $current_month, $bg1, $bg2, $bg3);
}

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

$item = $_GET['itemId'];
$lap_work = $_GET['lap_ffb_quality'];
$n = mysqli_query($conn, "SELECT 
sum(CASE WHEN tahun='$thn1' and id='$lap_work' and detail='Excellent' THEN sub1 ELSE 0 END) AS exce1,
sum(CASE WHEN tahun='$thn1' and id='$lap_work' and detail='Excellent' THEN sub2 ELSE 0 END) AS exce2,
sum(CASE WHEN tahun='$thn1' and id='$lap_work' and detail='Good' THEN sub1 ELSE 0 END) AS good1,
sum(CASE WHEN tahun='$thn1' and id='$lap_work' and detail='Good' THEN sub2 ELSE 0 END) AS good2,
sum(CASE WHEN tahun='$thn1' and id='$lap_work' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS sati1,
sum(CASE WHEN tahun='$thn1' and id='$lap_work' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS sati2,
sum(CASE WHEN tahun='$thn1' and id='$lap_work' and detail='Fair' THEN sub1 ELSE 0 END) AS fair1,
sum(CASE WHEN tahun='$thn1' and id='$lap_work' and detail='Fair' THEN sub2 ELSE 0 END) AS fair2,
sum(CASE WHEN tahun='$thn1' and id='$lap_work' and detail='Poor' THEN sub1 ELSE 0 END) AS poor1,
sum(CASE WHEN tahun='$thn1' and id='$lap_work' and detail='Poor' THEN sub2 ELSE 0 END) AS poor2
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
$dbl = mysqli_query($conn, "SELECT * FROM db_mutubuah_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='$lap_work' ");
$ls = mysqli_query($conn, "SELECT * FROM db_mutubuah_bln WHERE tahun='$thn1' and id_detail='$lap_work' ");
$data = array();
$image_sdbi = array();
$image_bi = array();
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
$ck = mysqli_query($conn, "SELECT a.lokasi, a.rg, a.ar, a.nama_region,b.$bl as nik, c.nama_tampil,c.nama, c.foto FROM db_region a left join db_pejabat_unit b on b.tahun=$thn1 and b.estate=a.nama_region left join db_pejabat c on b.$bl=c.nik where $whr  ");


foreach ($ck as $list) {
  $sbi = 0;
  $jl = 0;
  $region = $list['nama_region'];
  for ($i = 1; $i <= $bln1; $i++) {
    $list_region = $list['nama_region'];
    $bj = 'b' . $i;

    foreach ($dbl as $k => $v) {
      if ($v['estate'] == strtoupper($list['nama_region'])) {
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
  if ($ttl != 0) {
    $image_sdbi[$list['nama_region']] = [
      $b1, $b2, $b3, $ttl,
      $item, $list['ar'], $list['rg'], $list['nik'], $list['nama_tampil'], $jl, $list['foto'], $list['nama'], [$lap_work]
    ];
  }
  if ($b3 != 0) {
    $image_bi[$list['nama_region']] = [
      $b1, $b2, $b3, $ttl,
      $item, $list['ar'], $list['rg'], $list['nik'], $list['nama_tampil'], $jl, $list['foto'], $list['nama'], [$lap_work]
    ];
  }
  $v1 = empty($b1) && $bg1 != 'b0' ? 0 : $b1;
  $v2 = empty($b2) && $bg2 != 'b0' ? 0 : $b2;
  $v3 = empty($b3) && $bg3 != 'b0' ? 0 : $b3;
  if ($ttl !== 0) {
    $data[$list['nama_region']] = [
      $v1, $v2, $v3, $ttl,
      $item, $list['ar'], $list['rg'], $list['nik'], $list['nama_tampil'], $jl, $list['foto'], $list['nama'], [$lap_work]
    ];
  }
}

// if ($data[$list_region][12][0] == 'UNRP' || $data[$list_region][12][0] == 'UNDR' || $data[$list_region][12][0] == 'OVER' || $data[$list_region][12][0] == 'KONT') {
if ($lap_work == 'UNRP' || $lap_work == 'UNDR' || $lap_work == 'OVER' || $lap_work == 'KONT' || $lap_work == 'EMPT') {
  $sorting_sdbi = array_column($image_sdbi, 3);
  array_multisort($sorting_sdbi, SORT_ASC, $image_sdbi);

  $top_sdbi = array_slice($image_sdbi, 0, 1);
  $bottom_sdbi = array_slice($image_sdbi, -1);

  $sorting_bi = array_column($image_bi, 2);
  array_multisort($sorting_bi, SORT_ASC, $image_bi);
  $top_bi = array_slice($image_bi, 0, 1);
  $bottom_bi = array_slice($image_bi, -1);

  $sorting_keys = array_column($data, 3);
  array_multisort($sorting_keys, SORT_ASC, $data);
} else {
  $sorting_sdbi = array_column($image_sdbi, 3);
  array_multisort($sorting_sdbi, SORT_DESC, $image_sdbi);

  $top_sdbi = array_slice($image_sdbi, 0, 1);
  $bottom_sdbi = array_slice($image_sdbi, -1);

  $sorting_bi = array_column($image_bi, 2);
  array_multisort($sorting_bi, SORT_DESC, $image_bi);
  $top_bi = array_slice($image_bi, 0, 1);
  $bottom_bi = array_slice($image_bi, -1);

  $sorting_keys = array_column($data, 3);
  array_multisort($sorting_keys, SORT_DESC, $data);
}


?>
<?php $bb = array('Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agst', 'Sep', 'Okt', 'Nov', 'Des'); ?>
<div class="row mb-2">
  <div class="col-6 px-2 py-2">
    <div class="card-body" style="background-color: #EDEDED ;">
      <div class="row mb-3">
        <h6 class="fw-bold text-center">Teratas <?php echo $bb[str_replace('b', '', $bg4) - 1] . ' ' . $thn1 ?></h6>
        <?php foreach ($top_bi as $key => $top) {
        ?>

          <div class="col-md-12 mb-3 px-2">
            <div class="d-flex justify-content-center align-items-center" style="background-color: lime;border-top-right-radius:5px;border-top-left-radius:5px;">
              <p class="card-text text-center"><?= $key ?></p>
            </div>
            <img src="<?php echo $top[10] == 1 ? '../Foto/' . $top[11] . '.jpeg' : '../img/Blank_foto.png'; ?>" class="card-img-top" alt="..." width="100" height="150">
            <div class="d-flex justify-content-center align-items-center" style="background-color: lime;border-bottom-right-radius:5px;border-bottom-left-radius:5px;">
              <p class="card-text text-center"><?= $top[8] ?></p>
            </div>
          </div>

        <?php } ?>
      </div>
      <div class="row">
        <h6 class="fw-bold text-center">Terbawah <?php echo $bb[str_replace('b', '', $bg4) - 1] . ' ' . $thn1 ?></h6>
        <?php foreach ($bottom_bi as $key => $bottom) {
        ?>
          <div class="col-md-12 mb-3 px-2">
            <div class="d-flex justify-content-center align-items-center" style="background-color: red;border-top-right-radius:5px;border-top-left-radius:5px;">
              <p class="card-text text-center"><?= $key ?></p>
            </div>
            <img src="<?php echo $bottom[10] == 1 ? '../Foto/' . $bottom[11] . '.jpeg' : '../img/Blank_foto.png'; ?>" class="card-img-top" alt="..." width="100" height="150">
            <div class="d-flex justify-content-center align-items-center" style="background-color: red;border-bottom-right-radius:5px;border-bottom-left-radius:5px;">
              <p class="card-text text-center"><?= $bottom[8] ?></p>
            </div>
          </div>
        <?php } ?>
      </div>

    </div>
  </div>
  <div class="col-6 px-2 py-2">
    <div class="card-body" style="background-color: #EDEDED ;">
      <div class="row mb-3">
        <h6 class="fw-bold text-center">Teratas sd <?php echo $bb[str_replace('b', '', $bg4) - 1] . ' ' . $thn1 ?></h6>
        <?php foreach ($top_sdbi as $key => $top) {
        ?>

          <div class="col-md-12 mb-3 px-2">
            <div class="d-flex justify-content-center align-items-center" style="background-color: lime;border-top-right-radius:5px;border-top-left-radius:5px;">
              <p class="card-text text-center"><?= $key ?></p>
            </div>
            <img src="<?php echo $top[10] == 1 ? '../Foto/' . $top[11] . '.jpeg' : '../img/Blank_foto.png'; ?>" class="card-img-top" alt="..." width="100" height="150">
            <div class="d-flex justify-content-center align-items-center" style="background-color: lime;border-bottom-right-radius:5px;border-bottom-left-radius:5px;">
              <p class="card-text text-center"><?= $top[8] ?></p>
            </div>
          </div>

        <?php } ?>
      </div>
      <div class="row">
        <h6 class="fw-bold text-center">Terbawah sd <?php echo $bb[str_replace('b', '', $bg4) - 1] . ' ' . $thn1 ?></h6>
        <?php foreach ($bottom_sdbi as $key => $bottom) {
        ?>
          <div class="col-md-12 mb-3 px-2">
            <div class="d-flex justify-content-center align-items-center" style="background-color: red;border-top-right-radius:5px;border-top-left-radius:5px;">
              <p class="card-text text-center"><?= $key ?></p>
            </div>
            <img src="<?php echo $bottom[10] == 1 ? '../Foto/' . $bottom[11] . '.jpeg' : '../img/Blank_foto.png'; ?>" class="card-img-top" alt="..." width="100" height="150">
            <div class="d-flex justify-content-center align-items-center" style="background-color: red;border-bottom-right-radius:5px;border-bottom-left-radius:5px;">
              <p class="card-text text-center"><?= $bottom[8] ?></p>
            </div>
          </div>
        <?php } ?>

      </div>

    </div>
  </div>

</div>

<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <table id="<?= $_GET['tableId'] ?>" class="table-hover table-bordered" width="100%">
            <thead class="bg-primary">
              <tr class="text-white" style="border: 1px solid black">
                <th class="text-white bg-primary" style="left:0;vertical-align:middle;text-align:center; width:100px">No</th>
                <th class="text-white bg-primary" style="left:0;vertical-align:middle;text-align:center; ">Unit</th>
                <th class="text-white bg-primary" style="left:0;vertical-align:middle;text-align:center">Nama<br>Pejabat</th>
                <?php if ($bg1 != 'b0') {
                ?>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg1) - 1] ?></th>
                <?php } ?>

                <?php if ($bg2 != 'b0') {
                ?>
                  <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg2) - 1] ?></th>
                <?php
                } ?>
                <?php if ($bg3 != 'b0') {
                ?>
                  <th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg3) - 1] ?></th>
                <?php
                } ?>

                <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">sdBi</th>
              </tr>
            </thead>
            <tbody id="content-body">
              <?php
              $no = 0;
              foreach ($data as $key => $values) {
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
                      if ($v <= 4 && !empty($value)) {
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

                    ?>
                        <td class="td" style="vertical-align:middle;text-align:right;background:<?php echo $wb0 ?>;color:<?php echo $wf0 ?>">
                          <?php
                          echo number_format($value, 2, ',', ',');

                          ?></td>

                      <?php } elseif ($value === 0) {
                      ?>
                        <td></td>
                    <?php }
                    } ?>
                  </tr>
              <?php
                }
              }
              ?>
            </tbody>
          </table>
        </div>



      </div>
    </div>
  </div>
</div>

<input type="hidden" value="<?= $_GET['tableId'] ?>" id="tbl_ffb2">

<!-- <script src="../../../JQuery/jquery-1.9.1.js"></script> -->
<script>
  $(document).ready(function() {
    var tbl_ffb2 = $('#tbl_ffb2').val();
    // console.log('table_x', tbl_ffb2);
    var table = $('#' + tbl_ffb2).DataTable({
      "aLengthMenu": [
        [20, 40, 60, 80, 100, -1],
        [20, 40, 60, 80, 100, "All"]
      ],
      "iDisplayLength": 20,
      "oLanguage": {
        "sInfo": "",
      },
      // responsive: true,
      paging: true,
      searching: false,
      bSort: false,
      fixedColumns: {
        left: 3
      },
    });

  });
</script>