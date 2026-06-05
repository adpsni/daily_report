<?php
include 'index.php';
include 'fungsi.php';
include 'include.php';
echo '<script type="text/javascript">
var currURL = window.location.href;
var url = (currURL.split(window.location.host)[1]).split("?")[0];
window.history.pushState({}, document.title, url);
    </script>  ';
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
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");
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
if ($pi == '') {
  $pi = date('d-m-Y', strtotime('-1 days', $time_sekarang));
} else {
  $pi = date('d-m-Y', strtotime($pi));
}
if ($pl == '') {
  $pl = date('d-m-Y', strtotime('-2 days', $time_sekarang));
} else {
  $pl = date('d-m-Y', strtotime($pl));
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
if (substr($xb1, 0, 1) == 0) {
  $blkt = substr($xb1, 1);
} else {
  $blkt = $xb1;
}
$bln1 = (int)date('m', strtotime($pi));
if ($bln1 == 1) {
  $bln2 = 12;
} else {
  $bln2 = (int)date('m', strtotime($pi)) - 1;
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

<main id="main" class="main">
  <div id="overlay">
    <div class="cv-spinner">
      <span id="spinner" class="spinner"></span>
      <span id="progress-text">0%</span>
    </div>
  </div>

  <div class="pagetitle">
    <h1>Laporan Penerimaan TBS Internal Harian per [<?php echo $ket ?>]</h1>
  </div><!-- End Page Title -->

  <div class="row">
    <div class="col-lg-12">
      <!-- Browser Default Validation -->
      <form action="javascript:void(0);" class="row g-2" id="form-data" enctype="multipart/form-data" method="get">

        <div class="col-md-2">
          <div class="input-group">
            <span class="input-group-text">Unit</span>
            <select name="pu" id="pu" class="form-control select2bs4">
              <option value="<?php echo $pu ?>"><?php echo uk($pu) ?></option>
              <option value="BGA">BGA</option>
              <?php
              echo '<optgroup label="LOKASI" >';
              $q2 = mysqli_query($conn, "select nama_region from db_region where rank='LOK' and nama_region<>'BGA' ");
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
              $q2 = mysqli_query($conn, "select nama_region from db_region where rank='REG' ");
              while ($r = mysqli_fetch_array($q2)) {
                if ($pu == $r['nama_region']) {
                  $f = 'disabled';
                } else {
                  $f = '';
                }
                echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
              }
              echo '</optgroup>';
              echo '<optgroup label="AREA" >';
              $q2 = mysqli_query($conn, "select nama_region from db_region where rank='AREA' ");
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
              $q2 = mysqli_query($conn, "select nama_region from db_region where rank='ESTATE' ");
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
            <span class="input-group-text">Tgl Hi</span>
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

        <div class="col-2">
          <button id="kalkulasi" type="submit" name="submit" class="btn btn-primary">Kalkulasi</button>
        </div>

        <div class="col-md-2">
          <div class="input-group">
            <span class="input-group-text">TBS Internal</span>
            <span class="input-group-text">
              <a id="download" name="download"><img src="../img/excel-icon.jpeg" class="fa-align-center" style="cursor:pointer; width:17px; height:17px"></a>
            </span>
          </div>
        </div>

        <div class="col-md-2">
          <div class="input-group">
            <span class="input-group-text">TBS Eksternal</span>
            <span class="input-group-text">
              <a id="download2" name="download2"><img src="../img/excel-icon.jpeg" class="fa-align-center" style="cursor:pointer; width:17px; height:17px"></a>
            </span>
          </div>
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
              <table id="example" class="table-hover table-bordered" width="100%">

              </table>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>

  <script type="text/javascript">
    $(document).ready(function() {
      $("#pi").datepicker({
        dateFormat: "dd-mm-yy",
        changeMonth: true,
        changeYear: true,
        beforeShowDay: function(date) {
          if (date.getFullYear() <= 2023) {
            return [true, ''];
          } else {
            return [false, '', 'Unavailable'];
          }
        },
        onClose: function() {
          var date2 = $('#pi').datepicker('getDate');
          date2.setDate(date2.getDate() - 1)
        }
      });

      $('#download').click(function() {
        var pi = $('#pi').val();
        var pu = $('#pu').val();
        //var url = "../Excel/excel_produksi_btec_xlsx?pu=" + pu + "&pi=" + pi
        var url = "../Excel/excel-wb-mill-internal?pu=" + pu + "&pi=" + pi
        window.location.href = url;
      });
      $('#download2').click(function() {
        var pi = $('#pi').val();
        var pu = $('#pu').val();
        //var url = "../Excel/excel_produksi_btec_tbs_eksternal_xlsx?pu=" + pu + "&pi=" + pi
        var url = "../Excel/excel-wb-mill-eksternal?pu=" + pu + "&pi=" + pi
        window.location.href = url;
      });
    });
  </script>

  <!-- <script>
    $(document).ready(function() {
      $('body').on('click', '#kalkulasi', function(event) {

        $("#overlay").fadeIn(300, function() {
          var progressText = document.getElementById('progress-text');
          progressText.textContent = '0%';

          const form = $('#form-data');
          const formData = {};
          const serializedData = form.serializeArray();
          serializedData.forEach(item => {
            formData[item.name] = item.value;
          });
          console.log(formData);
          $.ajax({
            type: 'get',
            url: 'ajax/produksi_tbs/penerimaan_tbs_harian.php',
            data: formData,
            success: function(data) {
              console.log(data);
              $('#example').html(data);
              setTimeout(function() {
                $("#overlay").fadeOut(300);
              }, 500);
            },
            error: function(error) {
              console.error(error);
              // Hide the overlay with fadeOut animation on error
              setTimeout(function() {
                $("#overlay").fadeOut(300);
              }, 300);
            },
            xhr: function() {
              var xhr = new window.XMLHttpRequest();
              xhr.addEventListener("progress", function(evt) {
                if (evt.lengthComputable) {
                  // Calculate and update the progress percentage
                  var percentComplete = (evt.loaded / evt.total) * 100;
                  progressText.textContent = Math.round(percentComplete) + '%'; // Update the progress text
                }
              }, false);
              return xhr;
            }
          });
        });
      });
      var table = $('#example').DataTable({
        "aLengthMenu": [
          [10, 25, 50, 100, -1],
          [10, 25, 50, 100, "All"]
        ],
        "iDisplayLength": -1,
        bSort: false,
        fixedColumns: true,
        fixedColumns: {
          left: 3
        },
      });
    })
  </script> -->
  <script>
    $(document).ready(function() {
      $('body').on('click', '#kalkulasi', function(event) {
        $("#overlay").fadeIn(300, function() {
          var progressText = document.getElementById('progress-text');
          progressText.textContent = '0%';

          const form = $('#form-data');
          const formData = {};
          const serializedData = form.serializeArray();
          serializedData.forEach(item => {
            formData[item.name] = item.value;
          });
          console.log(formData);
          $.ajax({
            type: 'get',
            url: 'ajax/produksi_tbs/penerimaan_tbs_harian.php',
            data: formData,
            success: function(data) {
              console.log(data);
              $('#example').html(data);



              setTimeout(function() {
                $("#overlay").fadeOut(300);
              }, 500);
            },
            error: function(error) {
              console.error(error);
              // Hide the overlay with fadeOut animation on error
              setTimeout(function() {
                $("#overlay").fadeOut(300);
              }, 300);
            },
            xhr: function() {
              var xhr = new window.XMLHttpRequest();
              xhr.addEventListener("progress", function(evt) {
                if (evt.lengthComputable) {
                  // Calculate and update the progress percentage
                  var percentComplete = (evt.loaded / evt.total) * 100;
                  progressText.textContent = Math.round(percentComplete) + '%'; // Update the progress text
                }
              }, false);
              return xhr;
            }
          });
        });
      });

      // Reinitialize DataTable after updating the table content
      initializeDataTable();

      function initializeDataTable() {
        var table = $('#example').DataTable({
          "aLengthMenu": [
            [10, 25, 50, 100, -1],
            [10, 25, 50, 100, "All"]
          ],
          "iDisplayLength": -1,
          bSort: false,
          fixedColumns: {
            left: 3
          }
        });
      }
    });
  </script>