<?php
include '../../conn.php';
include '../../fungsi.php';
// include '../../include.php';
if (isset($_GET['lap_ffb_quality2'])) {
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
        if ($n === 1) {
          $ac = 'active';
        } else {
          $ac = '';
        } ?>
        <li class="nav-item active_ffb2">
          <button class="ffb2 nav-link <?php echo $ac ?>" name="btn_id_ffb_2" data-id="<?= $n ?>"><?php echo $val; ?></button>
        </li>
      <?php
      } ?>
    </ul>
    <div class=" text-center">
      <button class="btn btn-warning" type="button" id="load_ffb2" style="display:none" disabled>
        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
        Proses...
      </button>
    </div>
    <div id="data_table_ffb2">

    </div>


  </div>

  <script>
    $(document).ready(function() {
      var id_tab = $(".ffb2.nav-link.active").text();
      getData2(id_tab);
    });
    $('button[name="btn_id_ffb_2"]').on('click', function() {
      var itemId = $(this).text();

      $('.active_ffb2 .nav-link').removeClass('active');
      $(this).addClass('active');

      getData2(itemId);
    });

    function getData2(id) {
      $("#load_ffb2").fadeIn();
      $('#data_table_ffb2').html('');
      var itemId = id;
      var tableId = 'table_ffb2';
      var pu = $("#pu").val();
      var pi = $("#pi").val();
      var lap_ffb_quality = $("#lap_ffb_quality2").val();
      // console.log('lap_ffb_quality', tableId);
      $.ajax({
        type: 'get',
        url: 'dashboard/ajax_main_dashboard_v1/ajax_ffb2_quality.php',
        data: 'pu=' + pu + '&pi=' + pi + '&lap_ffb_quality=' + lap_ffb_quality + '&itemId=' + itemId + '&tableId=' + tableId,
        success: function(data) {
          $("#load_ffb2").fadeOut();
          $('#data_table_ffb2').html(data);
        }
      });
    }
  </script>
<?php
}
?>