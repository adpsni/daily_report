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
if (isset($_GET['shw']) == '') {
  $shw = 'Tanggal';
} else {
  $shw = $_GET['shw'];
}


if (!isset($_GET['pi']) || $_GET['pi'] == '') {
  $pi = date('d-m-Y', strtotime('-1 days', $time_sekarang));
} else {
  $pi = $_GET['pi'];
}
if (!isset($_GET['pl']) || $_GET['pl'] == '') {
  $pl = date('d-m-Y', strtotime('-2 days', $time_sekarang));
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
if ($w0 <= 10) {
  $wa = 1;
  $wb = 10;
} else {
  $wa = 1;
  $wb = $w0;
}
// date("Y-m-d h:i:s");

$ril = $thn1 . '-' . $xb0 . '-' . $w0;
$jam_detail = array();
for ($ms = 1; $ms <= 12; $ms++) {
  $ja = ($ms * 2) - 2;
  if ($ms == 1) {
    $jama = 0;
    $jamb = 2;
  } elseif ($ms == 2) {
    $jama = 2;
    $jamb = 4;
  } elseif ($ms == 3) {
    $jama = 4;
    $jamb = 6;
  } elseif ($ms == 4) {
    $jama = 6;
    $jamb = 8;
  } elseif ($ms == 5) {
    $jama = 8;
    $jamb = 10;
  } elseif ($ms == 6) {
    $jama = 10;
    $jamb = 12;
  } elseif ($ms == 7) {
    $jama = 12;
    $jamb = 14;
  } elseif ($ms == 8) {
    $jama = 14;
    $jamb = 16;
  } elseif ($ms == 9) {
    $jama = 16;
    $jamb = 18;
  } elseif ($ms == 10) {
    $jama = 18;
    $jamb = 20;
  } elseif ($ms == 11) {
    $jama = 20;
    $jamb = 22;
  } elseif ($ms == 12) {
    $jama = 22;
    $jamb = 24;
  }
  if ($ms == 12) {
    $jb = '00';
  } else {
    $jb = $ms * 2;
  }
  // array_push($jam_detail, array("whr" => " $jama' AND hour(dateout)<'$jamb' and left(dateout,10)='$ril'", "tgl" => $ja . '.01<br>' . $jb . '.00', "wrn" => "#FFF", "bgn" => ""));
  array_push($jam_detail, array('type' => 'jam', 'jama' => "$jama", 'jamb' => "$jamb", 'ril' => "$ril", 'tgl' => $ja . '.01<br>' . $jb . '.00', 'wrn' => '#FFF', 'bgn' => ''));
}

$tgl_detail = array();
for ($ms = $wa; $ms <= $wb; $ms++) {
  if ($ms <= 9) {
    $ms1 = '0' . $ms;
  } else {
    $ms1 = $ms;
  }
  $ltgl = $thn1 . '-' . $xb0 . '-' . $ms1;
  $fr0 = mysqli_query($conn, "SELECT ket FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");
  while ($fr = mysqli_fetch_array($fr0)) {
    $tgl = $fr['ket'];
    if ($tgl == 'M' or $tgl == 'L') {
      $wrn = '#F00';
      $bgn = '';
    } else {
      $wrn = '#FFF';
      $bgn = '';
    }

    array_push($tgl_detail, array('type' => 'date', 'whr' => "$ltgl", 'tgl' => $ms, 'wrn' => $wrn, 'bgn' => $bgn));
  }
}
if ($shw == 'Tanggal') {
  $data_show = $tgl_detail;
  $ket = 'Tanggal';
  $r = 0;
  $colspan = $wb;
} else {
  $data_show = $jam_detail;
  $ket = 'Jam';
  $r = 0;
  $colspan = 12;
}
?>

<style>
  :root {
    --col1-width: 0;
    --col2-width: 0;
    --col3-width: 0;
  }

  .td1 {
    position: sticky;
    left: 0;
    z-index: 0;
    vertical-align: middle;
    text-align: center;
    background-color: #f4f4f4;
    width: var(--col1-width);
  }

  .td2 {
    position: sticky;
    left: var(--col1-width);
    z-index: 0;
    vertical-align: middle;
    text-align: left;
    background-color: #f4f4f4;
    width: var(--col2-width);
  }

  .td3 {
    position: sticky;
    left: calc(var(--col1-width) + var(--col2-width));
    z-index: 0;
    vertical-align: middle;
    text-align: center;
    background-color: #f4f4f4;
    width: var(--col3-width);
  }

  .unit {
    position: sticky;
    left: 0;
    z-index: 0;
    vertical-align: middle;
    text-align: center;
    background-color: #f4f4f4;
    width: var(--col1-width);
  }

  .angkut {
    position: sticky;
    left: var(--col1-width);
    z-index: 0;
    vertical-align: middle;
    text-align: left;
    background-color: #f4f4f4;
    width: var(--col2-width);
  }

  .ket {
    position: sticky;
    left: calc(var(--col1-width) + var(--col2-width));
    z-index: 0;
    vertical-align: middle;
    text-align: center;
    background-color: #f4f4f4;
    width: var(--col3-width);
  }
</style>
<div id="content">
  <!-- <div id="overlay">
    <div class="cv-spinner">
      <span id="spinner" class="spinner"></span>
      <span id="progress-text">0%</span>
    </div>
  </div> -->

  <div class="pagetitle mt-5">
    <h1>Laporan Penerimaan TBS Internal Harian per [<?php echo $ket ?>]</h1>
  </div><!-- End Page Title -->

  <div class="row">
    <div class="col-lg-12">
      <!-- Browser Default Validation -->
      <form action="javascript:void(0);" class="row g-2" id="form-data" enctype="multipart/form-data" method="get">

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
          </div>
        </div>

        <div class="col-md-2">
          <div class="input-group">
            <span class="input-group-text">Show</span>
            <select name="shw" id="shw" class="form-select">
              <option value="<?php echo $shw ?>" selected><?php echo $shw ?></option>
              <option value="Tanggal" <?php if ($shw == 'Tanggal') {
                                        echo 'disabled';
                                      } else {
                                        echo '';
                                      } ?>>Tanggal</option>
              <option value="Jam" <?php if ($shw == 'Jam') {
                                    echo 'disabled';
                                  } else {
                                    echo '';
                                  } ?>>Jam</option>
            </select>
          </div>
        </div>

        <div class="col-md-1">
          <button id="kalkulasi" type="submit" name="submit" class="btn btn-primary">Kalkulasi</button>
        </div>
        <div class="col-md-1">
          <button class="btn btn-warning" type="button" id="load" style="display:none" disabled>
            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
            Proses...
          </button>
        </div>


      </form>
    </div>
  </div>

  <section class="section">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <table id="data_content" class="table-hover table-bordered" width="100%">

              </table>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<script type="text/javascript">
  $(document).ready(function() {

    $('#download').click(function() {
      var pi = $('#pi').val();
      var pu = $('#pu').val();
      console.log('PU', pu, pi);

      var url = "../Excel/excel-wb-mill-internal?pu=" + pu + "&pi=" + pi
      window.location.href = url;
    });
    $('#download2').click(function() {
      var pi = $('#pi').val();
      var pu = $('#pu').val();
      var url = "../Excel/excel-wb-mill-eksternal?pu=" + pu + "&pi=" + pi
      window.location.href = url;
    });
  });
</script>


<script>
  $(document).ready(function() {
    changeURL("tbl_tbs_harian_estate");
    getData()



    $('#kalkulasi').click(function() {
      changeURL("tbl_tbs_harian_estate");
      getData()
    });

    function getData() {
      $('#data_content').html('');
      $("#load").fadeIn();

      const form = $('#form-data');
      const formData = {};
      const serializedData = form.serializeArray();
      serializedData.forEach(item => {
        formData[item.name] = item.value;
      });
      console.log('formdata', formData);
      $.ajax({
        type: 'get',
        url: 'kanban_tbs_internal/ajax/pengiriman_tbs_harian_estate.php',
        data: formData,
        success: function(data) {

          $('#data_content').html(data);
          $("#load").fadeOut();
          const col1Width = document.querySelector('.unit').offsetWidth;
          const col2Width = document.querySelector('.angkut').offsetWidth;
          const col3Width = document.querySelector('.ket').offsetWidth;
          document.documentElement.style.setProperty('--col1-width', `${col1Width}px`);
          document.documentElement.style.setProperty('--col2-width', `${col2Width}px`);
          document.documentElement.style.setProperty('--col3-width', `${col3Width}px`);
        },

      });
    }
    // Reinitialize DataTable after updating the table content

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

      $('#region').val(pu)
      $('#tgl_hi').val(pi)
      $('#tgl_hl').val(pl)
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




  });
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

  $(function() {
    $('.select2').select2()
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })
  });
</script>