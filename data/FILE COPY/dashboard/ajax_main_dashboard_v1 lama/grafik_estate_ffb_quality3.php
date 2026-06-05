<?php
include '../../conn.php';
include '../../fungsi.php';
// include '../../include.php';
if (isset($_GET['lap_ffb_quality3'])) {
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
    // var_dump('ok1', $current_month, $bg1, $bg2, $bg3);
  } else if ($current_month != 1  && $current_year == $pi_year) {
    $thn1 = $pi_year;
    $bg1 = 'b' . ($bln_lalu - 2);
    $bg2 = 'b' . ($bln_lalu - 1);
    $bg3 = 'b' . ($bln_lalu);
    $bg4 = 'b' . $bln_lalu;
    $bln1 = $bln_lalu;
    // var_dump('ok2', $current_month, $bg1, $bg2, $bg3);
  } elseif ($current_month != 1 && $current_year != $pi_year) {
    $thn1 = $pi_year;
    $bg1 = 'b' . ($current_month - 2);
    $bg2 = 'b' . ($current_month - 1);
    $bg3 = 'b' . ($current_month);
    $bg4 = 'b' . $current_month;
    $bln1 = $current_month;
    // var_dump('ok3', $current_month, $bg1, $bg2, $bg3);
  } elseif ($current_month == 1 && $current_year != $pi_year) {
    $thn1 = $pi_year - 1;
    $bg1 = 'b' . ($bln_lalu - 2);
    $bg2 = 'b' . ($bln_lalu - 1);
    $bg3 = 'b' . ($bln_lalu);
    $bg4 = 'b' . $bln_lalu;
    $bln1 = $bln_lalu;
    // var_dump('ok4', $current_month, $bg1, $bg2, $bg3);
  }

  if (substr($pu, 0, 3) == 'BGA') {
    $fln = 1;
    $item = 'REGION';
    $tp = array('REGION', 'AREA', 'ESTATE', 'DIVISI');
  } elseif (substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
    $item = 'REGION';
    $tp = array('REGION', 'AREA', 'ESTATE', 'DIVISI');
    $fln = 2;
  } elseif (substr($pu, 0, 3) == 'REG') {
    $item = 'AREA';
    $tp = array('AREA', 'ESTATE', 'DIVISI');
    $fln = 3;
  } elseif (substr($pu, 0, 3) == 'Are') {
    $item = 'ESTATE';
    $tp = array('ESTATE', 'DIVISI');
    $fln = 4;
  } elseif (substr($pu, 3, 1) == 'E') {
    $item = 'DIVISI';
    $tp = array('DIVISI');
    $fln = 5;
  }

?>

  <?php $bb = array('Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agst', 'Sep', 'Okt', 'Nov', 'Des'); ?>
  <div class="card-body pt-0 bg-white mt-4"> <!-- #008B8B -->
    <ul class="nav nav-tabs nav-pills mb-3">
      <?php
      $n = 0;
      foreach ($tp as $val) {
        $n++;
        if ($n == 1) {
          $ac = 'active';
        } else {
          $ac = '';
        } ?>
        <li class="nav-item active_ffb3">
          <button class="ffb3 nav-link <?php echo $ac ?>" name="btn_id_ffb_3"><?php echo $val; ?></button>
        </li>
      <?php
      } ?>
    </ul>
    <div class="text-center">
      <button class="btn btn-warning" type="button" id="load_ffb3" style="display:none" disabled>
        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
        Proses...
      </button>
    </div>
    <div id="data_table_ffb3">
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
                <table id="example_ffb3" class="table-hover table-bordered" width="100%">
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
          </div>
        </div>
      </div>
    </div>


  </div>

  <script>
    $(document).ready(function() {
      var id_tab = $(".ffb3.nav-link.active").text();
      getData3(id_tab);
    });
    $('button[name="btn_id_ffb_3"]').on('click', function() {
      var itemId = $(this).text();

      $('.active_ffb3 .nav-link').removeClass('active');
      $(this).addClass('active');

      getData3(itemId);
    });

    function getData3(id) {
      $("#load_ffb3").fadeIn();
      $('#data_table_ffb3').html('');
      var itemId = id;
      var tableId = 'table_ffb3';
      var pu = $("#pu").val();
      var pi = $("#pi").val();
      var lap_ffb_quality = $("#lap_ffb_quality3").val();
      // console.log('lap_ffb_quality', tableId);
      $.ajax({
        type: 'get',
        url: 'dashboard/ajax_main_dashboard_v1/ajax_ffb3_quality.php',
        data: 'pu=' + pu + '&pi=' + pi + '&lap_ffb_quality=' + lap_ffb_quality + '&itemId=' + itemId + '&tableId=' + tableId,
        success: function(data) {
          $("#load_ffb3").fadeOut();
          $('#data_table_ffb3').html(data);
        }
      });
    }
  </script>
<?php
}
?>