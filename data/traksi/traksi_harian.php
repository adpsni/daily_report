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

  .subject {
    position: sticky;
    left: 0;
    z-index: 0;
    white-space: nowrap;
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

  .text1 {
    writing-mode: tb-rl;
    -webkit-transform: rotate(-90deg);
    -moz-transform: rotate(-90deg);
    -o-transform: rotate(-90deg);
    -ms-transform: rotate(-90deg);
    transform: rotate(180deg);
    white-space: nowrap;
    /* float: left; */
    font-size: 24px;
    text-align: center;
  }
</style>
<div class="content">
  <section class="mt-5">
    <div class="pagetitle">
      <h1>Data Upload Traksi Harian</h1>
    </div><!-- End Page Title -->

    <div class="row">
      <div class="col-lg-12">
        <!-- Browser Default Validation -->
        <form action="javascript:void(0);" class="row g-2" id="form-data" enctype="multipart/form-data" method="get">
          <!-- <input type="hidden" name="pu" id="pu" value="<?= $pu ?>"> -->
          <div class="col-md-2">
            <div class="input-group-prepend">
              <span class="input-group-text" id="inputGroupPrepend2">Unit </span>
              <select name="pu" id="pu" class="form-control select2bs4">
                <option value="<?php echo $pu ?>"><?php echo uk($pu) ?></option>
                <option value="BGA">BGA</option>
                <?php
                $tahun_sekarang = date('Y');
                echo '<optgroup label="LOKASI" >';
                $q2 = mysqli_query($conn_master, "SELECT nama_provinsi as nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='TRAKSI' AND status = 'Y' GROUP BY nama_provinsi ORDER BY id_provinsi");
                while ($r = mysqli_fetch_array($q2)) {
                  if ($pu == $r['nama_region']) {
                    $f = 'disabled';
                  } else {
                    $f = '';
                  }
                  echo '<option value=' . str_replace(' ', '_', $r['nama_region']) . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
                }
                echo '</optgroup>';
                // echo '<optgroup label="MDO" >';
                // $q2 = mysqli_query($conn_master, "SELECT class as nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='TRAKSI' AND status = 'Y' GROUP BY class");
                // while ($r = mysqli_fetch_array($q2)) {
                //   if ($pu == $r['nama_region']) {
                //     $f = 'disabled';
                //   } else {
                //     $f = '';
                //   }
                //   echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
                // }
                // echo '</optgroup>';
                // echo '<optgroup label="REGION" >';
                // $q2 = mysqli_query($conn_master, "SELECT nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='TRAKSI' AND status = 'Y' GROUP BY nama_region ORDER BY id_region");
                // while ($r = mysqli_fetch_array($q2)) {
                //   if ($pu == $r['nama_region']) {
                //     $f = 'disabled';
                //   } else {
                //     $f = '';
                //   }
                //   echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
                // }
                // echo '</optgroup>';
                echo '<optgroup label="TRAKSI" >';
                $q2 = mysqli_query($conn_master, "SELECT nama_unit as nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='TRAKSI' AND status = 'Y' ORDER BY id");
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

          <div class="col-md-2">
            <div class="input-group">
              <span class="input-group-text" id="inputGroupPrepend2">Tanggal Laporan</span>
              <input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
            </div>
          </div>

          <!-- <div class="col-md-2">
            <button id="submit" type="submit" class="btn btn-primary">Kalkulasi</button>
          </div> -->
          <div class="col-md-3">
            <div class="input-group">
              <span class="input-group-text" id="inputGroupPrepend2">Kendaraan</span>
              <select id="jenis_kendaraan" name="jenis_kendaraan" class="form-control select2bs4" aria-describedby="inputGroupPrepend2">
                <option value="<?php echo $jenis_kendaraan ?>"><?php echo uk($jenis_kendaraan) ?></option>
                <?php
                $rg = mysqli_query($conn, "SELECT jenis_kendaraan FROM db_traksi_harian GROUP BY jenis_kendaraan ORDER BY jenis_kendaraan");
                while ($r = mysqli_fetch_array($rg)) {
                  $unit = str_replace(' ', '_', $r['jenis_kendaraan']);
                  if ($jenis_kendaraan == $r['jenis_kendaraan']) {
                    $f = 'disabled';
                  } else {
                    $f = '';
                  }
                  echo '<option value=' . strtoupper($unit) . ' data-subtext=' . $r['jenis_kendaraan'] . " $f>" . uk($r['jenis_kendaraan']) . '</option>';
                }
                ?>

              </select>
            </div>
          </div>
          <div class="col-md-2">
            <div class="input-group">
              <span class="input-group-text" id="inputGroupPrepend2">Status</span>
              <select id="status" name="status" class="form-select" aria-describedby="inputGroupPrepend2">
                <option value="Aktual" selected>Aktual</option>
                <option value="Target">Target</option>
              </select>
            </div>
          </div>
          <div class="col-md-1">
            <button class="btn btn-warning" type="button" id="load" style="display:none" disabled>
              <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
              Proses...
            </button>
          </div>

          <div class="col-md-2">
            <div class="input-group">
              <span class="input-group-text" id="inputGroupPrepend2">Export Excel</span>
              <span class="input-group-text" id="inputGroupPrepend2">
                <a id="download" name="download"><img src="../img/download.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>
            </div>
          </div>

        </form>
      </div>
    </div>


  </section>
  <section id="data_content">

  </section>
</div>
<script>
  $(document).ready(function() {
    getData()
  });


  $('#submit').click(function() {
    getData()
  })
  $('#jenis_kendaraan,#status,#pi,#pu').change(function() {
    getData()
  })

  function getData() {
    changeURL("traksi_harian");
    $('#data_content').html('');
    $("#load").fadeIn();

    var pu = $("#pu").val();
    var pi = $("#pi").val();
    var pl = $("#pl").val();
    var status = $("#status").val();
    var jenis_kendaraan = $("#jenis_kendaraan").val();
    console.log('pu', pu);
    $('#tgl_hi').val(pi)
    $('#tgl_hl').val(pl)
    $.ajax({
      type: 'get',
      url: 'traksi/ajax/ajax_traksi_harian.php',
      data: 'pu=' + pu + '&pi=' + pi + '&pl=' + pl + '&status=' + status + '&jenis_kendaraan=' + jenis_kendaraan,
      success: function(data) {
        $("#load").fadeOut();
        $('#data_content').html(data);
      }
    });
  }
  // ================================================================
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


  // =======================================================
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
      var pu = $("#pu").val();
      var type = $("#type").val();
      var status = $("#status").val();
      var jenis_kendaraan = $("#jenis_kendaraan").val();
      var url = 'traksi/excel/excel_traksi_harian?pi=' + pi + '&pu=' + pu + '&type=' + type + '&status=' + status + '&jenis_kendaraan=' + jenis_kendaraan;
      window.location.href = url;
    });
  });
</script>