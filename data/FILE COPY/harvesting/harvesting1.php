<?php
include '../conn.php';
include '../fungsi_new.php';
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
if (isset($_GET['ket']) == '') {
  $ket = ['produksi', 'tbl_pn_luaspanen', 'tbl_pn_hancak', 'tbl_pn_pus', 'tbl_pn_restankbn', 'tbl_pn_tkpanen', 'tbl_pn_putpanen', 'tbl_pn_hkepanen'];
} else {
  $ket = $_GET['ket'];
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
$bi0 = 'b' . $bln1;
if ($bln1 == '1') {
  $bg1 = 'b1';
  $bg2 = 'b2';
  $bg3 = 'b3';
  $bg4 = 'b4';
  $bg5 = 'b5';
} elseif ($bln1 == '2') {
  $bg1 = 'b1';
  $bg2 = 'b2';
  $bg3 = 'b3';
  $bg4 = 'b4';
  $bg5 = 'b5';
} elseif ($bln1 == '3') {
  $bg1 = 'b1';
  $bg2 = 'b2';
  $bg3 = 'b3';
  $bg4 = 'b4';
  $bg5 = 'b5';
} elseif ($bln1 == '4') {
  $bg1 = 'b1';
  $bg2 = 'b2';
  $bg3 = 'b3';
  $bg4 = 'b4';
  $bg5 = 'b5';
} elseif ($bln1 == '5') {
  $bg1 = 'b1';
  $bg2 = 'b2';
  $bg3 = 'b3';
  $bg4 = 'b4';
  $bg5 = 'b5';
} elseif ($bln1 == '6') {
  $bg1 = 'b1';
  $bg2 = 'b2';
  $bg3 = 'b3';
  $bg4 = 'b4';
  $bg5 = 'b5';
} elseif ($bln1 == '7') {
  $bg1 = 'b2';
  $bg2 = 'b3';
  $bg3 = 'b4';
  $bg4 = 'b5';
  $bg5 = 'b6';
} elseif ($bln1 == '8') {
  $bg1 = 'b3';
  $bg2 = 'b4';
  $bg3 = 'b5';
  $bg4 = 'b6';
  $bg5 = 'b7';
} elseif ($bln1 == '9') {
  $bg1 = 'b4';
  $bg2 = 'b5';
  $bg3 = 'b6';
  $bg4 = 'b7';
  $bg5 = 'b8';
} elseif ($bln1 == '10') {
  $bg1 = 'b5';
  $bg2 = 'b6';
  $bg3 = 'b7';
  $bg4 = 'b8';
  $bg5 = 'b9';
} elseif ($bln1 == '11') {
  $bg1 = 'b6';
  $bg2 = 'b7';
  $bg3 = 'b8';
  $bg4 = 'b9';
  $bg5 = 'b10';
} elseif ($bln1 == '12') {
  $bg1 = 'b7';
  $bg2 = 'b8';
  $bg3 = 'b9';
  $bg4 = 'b10';
  $bg5 = 'b11';
}
?>
<style>
  :root {
    --col1-width: 0;
    --col2-width: 0;
    --col3-width: 0;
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

  .ket {
    position: sticky;
    left: var(--col1-width);
    z-index: 0;
    vertical-align: middle;
    text-align: left;
    background-color: #f4f4f4;
    width: var(--col2-width);
  }

  .sat {
    position: sticky;
    left: calc(var(--col1-width) + var(--col2-width));
    z-index: 0;
    vertical-align: middle;
    text-align: center;
    background-color: #f4f4f4;
    width: var(--col3-width);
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
<div class="content">
  <div id="overlay">
    <div class="cv-spinner">
      <span id="spinner" class="spinner"></span>
      <span id="progress-text">0%</span>
    </div>
  </div>
  <section class="mt-5">
    <div class="pagetitle">
      <h1>Resume Panen</h1>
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
          <div class="col-md-2">
            <div class="dropdown">
              <button type="button" style="border:1px solid #E8E9E7" class="btn btn-white dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi-filter me-1"></i> Filter
              </button>

              <ul class="dropdown-menu" id="filterDropdown">
                <div class="btn-group-vertical" style="width: 100%;" role="group" aria-label="Vertical checkbox button group">
                  <label class="btn btn-outline-primary border-0 text-start text-center">
                    <input type="checkbox" id="selectAllCheckbox" class="btn-check"> Select All
                  </label>
                  <?php
                  $cekmenu = mysqli_query($conn, "SELECT * FROM db_otoritas WHERE fullname='$fullname' and sub1='1D' group by file_link,fullname order by sub1,order1 ");
                  if (mysqli_num_rows($cekmenu) > 0) {
                    $produksiChecked = isset($ket) && in_array('produksi', $ket) ? 'checked' : '';
                  ?>
                    <input type="checkbox" class="btn-check individual-checkbox" name="ket[]" id="ketproduksi" autocomplete="off" value="produksi" <?= $produksiChecked ?>>
                    <label class="btn btn-outline-primary border-0 text-start" for="ketproduksi">Produksi</label>
                    <?php

                    $kb2 = mysqli_query($conn, "SELECT * FROM db_menu WHERE sub1='1D'");
                    while ($fn2 = mysqli_fetch_array($kb2)) {
                      if ($fn2['group3'] !== 'Resume Panen' && $fn2['group3'] !== 'Pus. Blok') {
                        $optionValue = $fn2['file_link'];
                        $optionText = uk($fn2['group3']);
                        $isChecked = isset($ket) && in_array($optionValue, $ket) ? 'checked' : '';
                    ?>
                        <input type="checkbox" class="btn-check individual-checkbox" name="ket[]" id="ket<?= $optionValue ?>" autocomplete="off" value="<?= $optionValue ?>" <?= $isChecked ?>>
                        <label class="btn btn-outline-primary border-0 text-start" for="ket<?= $optionValue ?>"><?= $optionText ?></label>
                  <?php
                      }
                    }
                  }
                  ?>
                </div>
              </ul>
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

          <div class="col-2">
            <button id="submit" type="submit" class="btn btn-primary">Kalkulasi</button>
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
          <?php //} 
          ?>
        </form>
      </div>
    </div>
  </section>

  <?php $bb = array('JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGT', 'SEP', 'OKT', 'NOV', 'DES'); ?>
  <section class="section">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body" id="table-data">

          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
  $(document).ready(function() {
    changeURL('harvesting1')

    $('#submit').click(function() {
      changeURL('harvesting1')
      $("#overlay").fadeIn(300, function() {
        var progressText = document.getElementById('progress-text');
        progressText.textContent = '0%';

        const form = $('#form-data');
        const formArray = form.serializeArray();

        const formData = {
          ket: []
        };

        formArray.forEach(item => {
          if (item.name === 'ket[]') {
            formData.ket.push(item.value); // Add the value to the formData object
          } else {
            formData[item.name] = item.value; // Add other form elements to the formData object
          }
        });
        console.log('formdata', formData);
        $.ajax({
          type: 'get',
          url: 'harvesting/ajax/ajax_harvesting1.php',
          data: formData,
          success: function(data) {
            console.log(data);
            $('#table-data').html(data)
            setTimeout(function() {
              $("#overlay").fadeOut(300);
            }, 500);
            const col1Width = document.querySelector('.unit').offsetWidth;
            const col2Width = document.querySelector('.ket').offsetWidth;
            const col3Width = document.querySelector('.sat').offsetWidth;
            document.documentElement.style.setProperty('--col1-width', `${col1Width}px`);
            document.documentElement.style.setProperty('--col2-width', `${col2Width}px`);
            document.documentElement.style.setProperty('--col3-width', `${col3Width}px`);

          },
          error: function(error) {
            console.error(error);
            setTimeout(function() {
              $("#overlay").fadeOut(300);
            }, 300);
          },
          xhr: function() {
            var xhr = new window.XMLHttpRequest();
            xhr.addEventListener("progress", function(evt) {
              if (evt.lengthComputable) {
                var percentComplete = (evt.loaded / evt.total) * 100;
                progressText.textContent = Math.round(percentComplete) + '%';
              }
            }, false);
            return xhr;
          }
        });
      });
    });


    $("#overlay").fadeIn(300, function() {
      var progressText = document.getElementById('progress-text');
      progressText.textContent = '0%';

      const form = $('#form-data');
      const formArray = form.serializeArray();

      const formData = {
        ket: []
      };

      formArray.forEach(item => {
        if (item.name === 'ket[]') {
          formData.ket.push(item.value); // Add the value to the formData object
        } else {
          formData[item.name] = item.value; // Add other form elements to the formData object
        }
      });
      console.log('formdata', formData);
      $.ajax({
        type: 'get',
        url: 'harvesting/ajax/ajax_harvesting1.php',
        data: formData,
        success: function(data) {
          console.log(data);
          $('#table-data').html(data);

          setTimeout(function() {
            $("#overlay").fadeOut(300);
          }, 500);
          const col1Width = document.querySelector('.unit').offsetWidth;
          const col2Width = document.querySelector('.ket').offsetWidth;
          const col3Width = document.querySelector('.sat').offsetWidth;
          document.documentElement.style.setProperty('--col1-width', `${col1Width}px`);
          document.documentElement.style.setProperty('--col2-width', `${col2Width}px`);
          document.documentElement.style.setProperty('--col3-width', `${col3Width}px`);
        },
        error: function(error) {
          console.error(error);
          setTimeout(function() {
            $("#overlay").fadeOut(300);
          }, 300);
        },
        xhr: function() {
          var xhr = new window.XMLHttpRequest();
          xhr.addEventListener("progress", function(evt) {
            if (evt.lengthComputable) {
              var percentComplete = (evt.loaded / evt.total) * 100;
              progressText.textContent = Math.round(percentComplete) + '%'; // Update the progress text
            }
          }, false);
          return xhr;
        }
      });
    });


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

  })
</script>
<script type="text/javascript">
  $(document).ready(function() {
    $('#download').click(function() {
      const form = $('#form-data');
      const formArray = form.serializeArray();

      const formData = {
        ket: []
      };

      formArray.forEach(item => {
        if (item.name === 'ket[]') {
          formData.ket.push(item.value);
        } else {
          formData[item.name] = item.value;
        }
      });

      // Convert the ket array into a comma-separated string
      const f = document.getElementById('export').value;

      if (f === '') {
        document.getElementById('export').focus();
      } else {
        // Construct the URL using encodeURIComponent for each parameter
        const url = "harvesting/excel/excel_harvesting?" +
          "pu=" + encodeURIComponent(formData.pu) +
          "&ket=" + encodeURIComponent(formData.ket.join(',')) + // Convert ket array to a comma-separated string
          "&pi=" + encodeURIComponent(formData.pi) +
          "&pl=" + encodeURIComponent(formData.pl) +
          "&ep=" + encodeURIComponent(f);

        console.log(url);
        window.location.href = url;
      }
    });
  });
</script>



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
      // fixedColumns: true,
      // fixedColumns: {
      //   left: 3
      // },
      // fixedHeader: {
      //     header: true,
      //     footer: true
      // }
    });
    //================================================= 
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

<script>
  // Disable closing the dropdown when clicking inside the dropdown-menu
  document.getElementById("filterDropdown").addEventListener("click", function(event) {
    event.stopPropagation();
  });
</script>
<script>
  const selectAllCheckbox = document.getElementById("selectAllCheckbox");
  const individualCheckboxes = document.querySelectorAll('.individual-checkbox');

  selectAllCheckbox.addEventListener("click", function() {
    const isChecked = this.checked;
    individualCheckboxes.forEach((checkbox) => {
      checkbox.checked = isChecked;
    });
  });

  individualCheckboxes.forEach((checkbox) => {
    checkbox.addEventListener("click", function() {
      const isAllChecked = document.querySelectorAll('.individual-checkbox:checked').length === individualCheckboxes.length;
      selectAllCheckbox.checked = isAllChecked;
    });
  });
</script>

<script>
  const tableContainer = document.querySelector('.table-responsive');
  const dataTable = document.getElementById('example');
  const tableHead = dataTable.querySelector('thead');
  console.log(tableContainer)
  tableContainer.addEventListener('scroll', () => {
    const scrollTop = tableContainer.scrollTop;
    if (scrollTop > 0) {
      tableHead.classList.add('fixed-header');
    } else {
      tableHead.classList.remove('fixed-header');
    }
  });
</script>
<!-- <script>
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
  }
  // =======================================================
</script> -->