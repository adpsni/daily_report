<?php
include '../conn.php';
include '../fungsi.php';
$time_sekarang = time();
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
if (isset($_GET['jenis_kendaraan']) == '') {
  $jenis_kendaraan = "ALL";
} else {
  $jenis_kendaraan = str_replace('_', ' ', $_GET['jenis_kendaraan']);
}
?>

<style>
  :root {
    --col1-width: 0;
    --col2-width: 0;
    --col3-width: 0;

    --td1-width: 0;
    --td2-width: 0;
    --td3-width: 0;
  }


  .td1 {
    position: sticky;
    left: 0;
    z-index: 0;
    vertical-align: middle;
    text-align: left;
    background-color: #f4f4f4;
    width: var(--td1-width);
  }

  .td2 {
    position: sticky;
    left: var(--td1-width);
    z-index: 0;
    vertical-align: middle;
    white-space: nowrap;
    text-align: left;
    background-color: #f4f4f4;
    width: var(--td2-width);
  }

  .td3 {
    position: sticky;
    left: calc(var(--td1-width) + var(--td2-width));
    z-index: 0;
    vertical-align: middle;
    text-align: center;
    background-color: #f4f4f4;
    width: var(--td3-width);
  }

  .head1 {
    position: sticky;
    left: 0;
    z-index: 0;
    white-space: nowrap;
    vertical-align: middle;
    text-align: center;
    background-color: #f4f4f4;
    width: var(--col1-width);
  }

  .head2 {
    position: sticky;
    left: var(--col1-width);
    z-index: 0;
    vertical-align: middle;
    text-align: center;
    background-color: #f4f4f4;
    width: var(--col2-width);
  }

  .head3 {
    position: sticky;
    left: calc(var(--col1-width) + var(--col2-width));
    z-index: 0;
    vertical-align: middle;
    text-align: center;
    background-color: #f4f4f4;
    width: var(--col3-width);
  }
</style>
<div class="content">
  <section class="mt-5">
    <div class="pagetitle">
      <h1>Resume</h1>
    </div><!-- End Page Title -->

    <div class="row">
      <div class="col-lg-12">
        <!-- Browser Default Validation -->
        <form action="javascript:void(0);" class="row g-2" id="form-data" enctype="multipart/form-data" method="get">
          <div class="col-md-2">
            <div class="input-group-prepend">
              <span class="input-group-text">Unit Kerja</span>
              <select name="pu" id="pu" class="form-control select2bs4" style="width:100%" readonly disabled>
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
              <!-- <span class="input-group-text">Tgl HL</span>
              <input type="text" name="pl" id="pl" class="form-select" value="<?php echo $pl ?>" maxlength="10" readonly /> -->
            </div>
          </div>


          <div class="col-md-1">
            <button type="submit" id="submit" class="btn btn-primary">Kalkulasi</button>
          </div>
        </form>
      </div>
    </div>


  </section>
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
    let type = 'hi';
    openTab(type)
  });

  $('#submit').click(function() {
    var type = $('.nav-item .gradient2').attr('id');
    openTab(type)

  });

  function openTab(type) {
    console.log('ok');

    changeURL("resume");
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
    $.ajax({
      type: 'get',
      url: 'traksi/ajax/ajax_resume.php',
      data: 'pu=' + pu + '&pi=' + pi + '&pl=' + pl + '&type=' + type,
      success: function(data) {
        $("#comp_load").fadeOut();
        $('#data_content').html(data);
      }
    });

  };

  // ==============================

  function getParameterValue(parameterName) {
    var url = window.location.href;
    var index = url.indexOf("?");
    var paramString = index !== -1 ? url.substring(index + 1) : '';
    var params = paramString.split("&");
    for (var i = 0; i < params.length; i++) {
      var pair = params[i].split("=");
      if (pair[0] === parameterName) {
        return pair[1];
      }
    }
    return null;
  }

  function changeURL(id) {
    var pu_val = getParameterValue("pu");
    var pi_val = getParameterValue("pi");
    var pl_val = getParameterValue("pl");
    var tabIdValue = getParameterValue("tab_id");
    var pu = $("#pu").val();
    var pi = $("#pi").val();
    var dateComponents = pi.split("-");
    var day = parseInt(dateComponents[0], 10);
    var month = parseInt(dateComponents[1], 10) - 1;
    var year = parseInt(dateComponents[2], 10);
    var parsedDate = new Date(year, month, day);
    parsedDate.setDate(parsedDate.getDate() - 1);
    var pl = ("0" + parsedDate.getDate()).slice(-2) + "-" + ("0" + (parsedDate.getMonth() + 1)).slice(-2) + "-" + parsedDate.getFullYear();

    var currentURL = window.location.href;
    var newURL = currentURL
      .replace(new RegExp(pu_val, 'g'), pu)
      .replace(new RegExp(pi_val, 'g'), pi)
      .replace(new RegExp(pl_val, 'g'), pl)
      .replace(new RegExp(tabIdValue, 'g'), id);
    // window.location.href = newURL;
    history.pushState(null, null, newURL);
    $('a.navUrl').each(function() {
      var href = $(this).attr('href');
      var newHref = href.replace(/pu=[^&]*/, 'pu=' + pu)
        .replace(/pi=[^&]*/, 'pi=' + pi)
        .replace(/pl=[^&]*/, 'pl=' + pl);
      $(this).attr('href', newHref); // Atur href yang baru
    });
  }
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
        date2.setDate(date2.getDate())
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

  $(function() {
    $('.select2').select2()
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })
  });
</script>

<script type="text/javascript">
  //---------------------------------------------------
  $(document).ready(function() {
    $('#download').click(function() {

      var pi = $("#pi").val();
      var type = $("#type").val();
      f = document.getElementById('export').value;
      if (f == '') {
        document.getElementById('export').focus();
      } else {
        var url = 'traksi/excel/excel_resume?pi=' + pi + '&type=' + type + '&ep=' + f;
        window.location.href = url;
      }
    });
  });
</script>