<?php
include '../conn.php';
include '../fungsi.php';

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


?>

<style>
  :root {
    --col1-width: 0;
    --col2-width: 0;

    /* --td-width: 0; */
    --td1_est-width: 0;
    --td2_est-width: 0;
    --td3_est-width: 0;
    --td1_comp-width: 0;
    --td2_comp-width: 0;
    --td3_comp-width: 0;
    --td4_comp-width: 0;
    --td1_x-width: 0;
    --td2_x-width: 0;
    --td3_x-width: 0;
    --td4_x-width: 0;
  }

  .td1_est {
    position: sticky;
    left: 0;
    z-index: 0;
    vertical-align: middle;
    text-align: left;
    background-color: #f4f4f4;
    width: var(--td1_est-width);
  }

  .td2_est {
    position: sticky;
    left: var(--td1_est-width);
    z-index: 0;
    vertical-align: middle;
    /* white-space: wrap; */
    text-align: left;
    background-color: #f4f4f4;
    width: var(--td2_est-width);
  }

  .td3_est {
    position: sticky;
    left: calc(var(--td1_est-width) + var(--td2_est-width));
    z-index: 0;
    /* white-space: nowrap; */
    vertical-align: middle;
    /* text-align: center; */
    background-color: #f4f4f4;
    width: var(--td3_est-width);
  }


  .td1_comp {
    position: sticky;
    left: 0;
    z-index: 0;
    vertical-align: middle;
    text-align: left;
    background-color: #f4f4f4;
    width: var(--td1_comp-width);
  }

  .td2_comp {
    position: sticky;
    left: var(--td1_comp-width);
    z-index: 0;
    vertical-align: middle;
    /* white-space: wrap; */
    text-align: left;
    background-color: #f4f4f4;
    width: var(--td2_comp-width);
  }

  .td3_comp {
    position: sticky;
    left: calc(var(--td1_comp-width) + var(--td2_comp-width));
    z-index: 0;
    /* white-space: nowrap; */
    vertical-align: middle;
    /* text-align: center; */
    background-color: #f4f4f4;
    width: var(--td3_comp-width);
  }

  .td4_comp {
    position: sticky;
    left: calc(var(--td1_comp-width) + var(--td2_comp-width) + var(--td3_comp-width));
    z-index: 0;
    /* white-space: nowrap; */
    vertical-align: middle;
    text-align: center;
    background-color: #f4f4f4;
    width: var(--td4_comp-width);
  }

  .td1_x {
    position: sticky;
    left: 0;
    z-index: 0;
    vertical-align: middle;
    text-align: left;
    background-color: #f4f4f4;
    width: var(--td1_x-width);
  }

  .td2_x {
    position: sticky;
    left: var(--td1_x-width);
    z-index: 0;
    vertical-align: middle;
    /* white-space: wrap; */
    text-align: left;
    background-color: #f4f4f4;
    width: var(--td2_x-width);
  }

  .td3_x {
    position: sticky;
    left: calc(var(--td1_x-width) + var(--td2_x-width));
    z-index: 0;
    /* white-space: nowrap; */
    vertical-align: middle;
    /* text-align: center; */
    background-color: #f4f4f4;
    width: var(--td3_x-width);
  }

  .td4_x {
    position: sticky;
    left: calc(var(--td1_x-width) + var(--td2_x-width) + var(--td3_x-width));
    z-index: 0;
    /* white-space: nowrap; */
    vertical-align: middle;
    text-align: center;
    background-color: #f4f4f4;
    width: var(--td4_x-width);
  }

  .subject {
    position: sticky;
    left: 0;
    z-index: 0;
    vertical-align: middle;
    text-align: center;
    background-color: #f4f4f4;
    width: var(--col1-width);
  }

  .sat {
    position: sticky;
    left: var(--col1-width);
    z-index: 0;
    vertical-align: middle;
    text-align: center;
    background-color: #f4f4f4;
    width: var(--col2-width);
  }

  .fixed-header {
    position: sticky;
    top: 0;
    z-index: 1;
    background-color: #fff;
    /* You can adjust the background color as needed */
    box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
    /* Optional: Add a shadow for a visual effect */
  }

  @media (min-width: 320px) {
    .table-responsive {
      /* width: 100%; */
      overflow-x: auto;
      max-height: 130vh;
    }
  }

  @media (min-width: 375px) {
    .table-responsive {
      overflow-x: auto;
      max-height: 130vh;
    }

  }

  @media (min-width: 425px) {
    .table-responsive {
      overflow-x: auto;
      max-height: 130vh;
    }
  }


  @media (min-width: 768px) {
    .table-responsive {
      overflow-x: auto;
      max-height: 135vh;
    }
  }


  @media (min-width: 992px) {
    .table-responsive {
      overflow-x: auto;
      max-height: 135vh;
    }
  }


  @media (min-width: 1024px) {
    .table-responsive {
      overflow-x: auto;
      max-height: 140vh;
    }
  }

  @media (min-width: 1200px) {
    .table-responsive {
      overflow-x: auto;
      max-height: 140vh;
    }
  }


  @media (min-width: 1400px) {
    .table-responsive {
      overflow-x: auto;
      max-height: 145vh;
    }
  }
</style>

<div id="content">
  <section class="mt-5">
    <div class="pagetitle">
      <h1>COMPARISON PERFORMANCE OPERATION ESTATE</h1>
    </div>

    <div class="row">
      <div class="col-lg-12">
        <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" action="javascript:void(0)">
          <div class="col-md-2">
            <div class="input-group-prepend">
              <span class="input-group-text">Unit Kerja</span>
              <select name="pu" id="pu" class="form-control select2bs4" style="width:100%">
                <option value="<?php echo $pu ?>"><?php echo uk($pu) ?></option>
                <option value="BGA">BGA</option>
                <?php
                $tahun_sekarang = date('Y');
                echo '<optgroup label="LOKASI" >';
                $q2 = mysqli_query($conn_master, "SELECT nama_provinsi as nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' GROUP BY nama_provinsi ORDER BY id_provinsi");
                while ($r = mysqli_fetch_array($q2)) {
                  if ($pu == $r['nama_region']) {
                    $f = 'disabled';
                  } else {
                    $f = '';
                  }
                  echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
                }
                echo '</optgroup>';
                echo '<optgroup label="MDO" >';
                $q2 = mysqli_query($conn_master, "SELECT class as nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' GROUP BY class");
                while ($r = mysqli_fetch_array($q2)) {
                  if ($pu == $r['nama_region']) {
                    $f = 'disabled';
                  } else {
                    $f = '';
                  }
                  echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
                }
                echo '</optgroup>';
                echo '<optgroup label="REGION" >';
                $q2 = mysqli_query($conn_master, "SELECT nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' GROUP BY nama_region ORDER BY id_region");
                while ($r = mysqli_fetch_array($q2)) {
                  if ($pu == $r['nama_region']) {
                    $f = 'disabled';
                  } else {
                    $f = '';
                  }
                  echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
                }
                echo '</optgroup>';
                echo '<optgroup label="ESTATE" >';
                $q2 = mysqli_query($conn_master, "SELECT nama_unit as nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' ORDER BY id");
                while ($r = mysqli_fetch_array($q2)) {
                  if ($pu == $r['nama_region']) {
                    $f = 'disabled';
                  } else {
                    $f = '';
                  }
                  echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
                }
                echo '</optgroup>';
                ?>
              </select>
            </div>
          </div>

          <div class="col-md-3">
            <div class="input-group">
              <span class="input-group-text">Tanggal Laporan</span>
              <input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
              <span class="input-group-text d-none">Tgl HL</span>
              <input type="text" name="pl" id="pl" class="form-select d-none" value="<?php echo $pl ?>" maxlength="10" readonly />
            </div>
          </div>


          <div class="col-md-1">
            <button type="submit" id="submit" class="btn btn-primary">Kalkulasi</button>
          </div>
          <div class="col-md-2">
            <button class="btn btn-warning" type="button" id="comp_load" style="display:none" disabled>
              <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
              Proses...
            </button>
          </div>

          <div class="col-md-3">
            <div class="input-group">
              <span class="input-group-text">Export</span>
              <select id="export" class="form-select" aria-describedby="inputGroupPrepend2">
                <option value="" selected>--</option>
                <option value="1">Excel Indonesia</option>
                <option value="2">Excel English</option>
              </select>
              <span class="input-group-text">
                <a id="download" name="download"><img src="../img/download.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>
            </div>
          </div>
        </form>
      </div>
    </div>
  </section>
  <!-- <section>
    <div class="col-md-12">
      <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
        <input type="radio" class="btn-check" name="type" id="hi" autocomplete="off" value="hi" checked>
        <label class="btn btn-outline-primary" for="hi">Hari Ini</label>

        <input type="radio" class="btn-check" name="type" id="sdhi" autocomplete="off" value="sdhi">
        <label class="btn btn-outline-primary" for="sdhi">s/d Hari Ini</label>

        <input type="radio" class="btn-check" name="type" id="sdbi" autocomplete="off" value="sdbi">
        <label class="btn btn-outline-primary" for="sdbi">s/d Bulan ini</label>

      </div>
    </div>
  </section> -->
  <section class="mt-3">
    <ul class="nav nav-tabs" role="tablist" id="tabContainer2">
      <li class="nav-item">
        <a onclick="openTab('hi')" id="hi" class="nav-link text-secondary tab" href="#" role="tab" data-toggle="tab">Hari Ini</a>
      </li>
      <li class="nav-item">
        <a onclick="openTab('sdhi')" id="sdhi" class="nav-link text-secondary tab" href="#" role="tab" data-toggle="tab">s/d Hari Ini</a>
      </li>
      <li class="nav-item">
        <a onclick="openTab('sdbi')" id="sdbi" class="nav-link text-secondary tab" href="#" role="tab" data-toggle="tab">s/d Bulan Ini</a>
      </li>
    </ul>
    <div class="tab-content mt-5">
      <div id="data_content">
      </div>
      <div class="text-center">
        <button class="btn btn-warning" type="button" id="load_tab" style="display:none" disabled>
          <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
          Proses...
        </button>
      </div>
    </div>
  </section>
  <!-- <section id="data_content">

  </section> -->
</div>
<script>
  $(document).ready(function() {
    $('#tabContainer2 li a').first().addClass('active gradient2');
    $('#tabContainer2 li a').first().css({
      'background': 'rgb(255, 255, 255)',
      'background': 'linear-gradient(90deg, rgba(255, 255, 255, 1) 45%, rgba(168, 249, 255, 1) 81%)',
      'font-weight': 'bold',
      'color': '#007bff'
    });
    $("#comp_load").fadeIn();
    var pu = $("#pu").val();
    var pi = $("#pi").val();
    var pl = $("#pl").val();
    var type = 'hi';
    var request = $.ajax({
      type: 'get',
      url: 'dashboard/ajax_estate/comp.php',
      data: 'pu=' + pu + '&pi=' + pi + '&pl=' + pl + '&type=' + type,
      success: function(data) {
        $("#comp_load").fadeOut();
        $('#data_content').html(data);
      }
    });
    currentChartRequests.push(request);
  });

  $('#submit').click(function() {
    $('#data_content').html('');
    $("#comp_load").fadeIn();
    var pu = $("#pu").val();
    var pi = $("#pi").val();
    var pl = $("#pl").val();
    var type = $('.nav-item .gradient2').attr('id');


    $('#region').val(pu)
    $('#tgl_hi').val(pi)
    $('#tgl_hl').val(pl)
    var request = $.ajax({
      type: 'get',
      url: 'dashboard/ajax_estate/comp.php',
      data: 'pu=' + pu + '&pi=' + pi + '&pl=' + pl + '&type=' + type,
      success: function(data) {
        $("#comp_load").fadeOut();
        $('#data_content').html(data);
        $('a.navUrl').each(function() {
          var href = $(this).attr('href');
          var newHref = href.replace(/pu=[^&]*/, 'pu=' + pu)
            .replace(/pi=[^&]*/, 'pi=' + pi)
            .replace(/pl=[^&]*/, 'pl=' + pl);
          $(this).attr('href', newHref); // Atur href yang baru
        });
      }
    });
    currentChartRequests.push(request);
  });

  function openTab(type) {
    $('#data_content').html('');
    $('.nav-item .gradient2').removeAttr('style');
    $('.nav-item .gradient2').removeClass('active');
    $('.nav-item .gradient2').removeClass('gradient2');
    $('.nav-item #' + type).css({
      'background': 'rgb(255, 255, 255)',
      'background': 'linear-gradient(90deg, rgba(255, 255, 255, 1) 45%, rgba(168, 249, 255, 1) 81%)',
      'font-weight': 'bold',
      'color': '#007bff'
    });
    $('.nav-item #' + type).addClass('gradient2')


    var pu = $("#pu").val();
    var pi = $("#pi").val();
    var pl = $("#pl").val();

    $('#region').val(pu)
    $('#tgl_hi').val(pi)
    $('#tgl_hl').val(pl)
    $("#comp_load").fadeIn();
    var request = $.ajax({
      type: 'get',
      url: 'dashboard/ajax_estate/comp.php',
      data: 'pu=' + pu + '&pi=' + pi + '&pl=' + pl + '&type=' + type,
      success: function(data) {
        $("#comp_load").fadeOut();
        $('#data_content').html(data);
      }
    });
    currentChartRequests.push(request);
  };
</script>
<script>

</script>
<script type="text/javascript">
  $(document).ready(function() {
    var tanggalSekarang = new Date();
    var tahunSekarang = tanggalSekarang.getFullYear();
    $("#pi").datepicker({
      dateFormat: "dd-mm-yy",
      changeMonth: true,
      changeYear: true,
      beforeShowDay: function(date) {
        if (date.getFullYear() <= tahunSekarang) {
          return [true, ''];
        } else {
          return [false, '', 'Unavailable'];
        }
      },
      onClose: function() {
        var date2 = $('#pi').datepicker('getDate');
        date2.setDate(date2.getDate() - 1)
        $("#pl").datepicker("setDate", date2);
      }
    });
    $("#pl").datepicker({
      dateFormat: "dd-mm-yy",
      changeMonth: true,
      changeYear: true,
      beforeShowDay: function(date) {
        if (date.getFullYear() <= tahunSekarang) {
          return [true, ''];
        } else {
          return [false, '', 'Unavailable'];
        }
      },
    });
  });
</script>
<script>
  $(function() {
    $('.select2').select2()
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })
  });
</script>
<script type="text/javascript">
  $(document).ready(function() {
    $('#download').click(function() {
      var pu = $("#pu").val();
      var pi = $("#pi").val();
      var pl = $("#pl").val();
      var type = $('.nav-item .gradient2').attr('id');
      f = document.getElementById('export').value;
      if (f == '') {
        document.getElementById('export').focus();
      } else {
        var url = 'dashboard/excel/excel_estate_comp?pu=' + pu + '&pi=' + pi + '&pl=' + pl + '&type=' + type + '&ep=' + f;;
        window.location.href = url;
      }
    });
  });
</script>