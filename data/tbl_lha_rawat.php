<?php if (isset($_GET['c']) == 1) {
  include 'conn.php';
} else {
  include 'index.php';
}
include 'include.php';
include 'fungsi.php';
echo '  <script type="text/javascript">
    var currURL = window.location.href;
    var url = (currURL.split(window.location.host)[1]).split("?")[0];
    window.history.pushState({}, document.title, url);
    </script>  ';
$ts = time();
$time_sekarang = date("d-m-Y", strtotime("-1 days", $ts)); //date('d-m-Y');


$conn_oss = mysqli_connect('localhost', 'root', '', 'oss');
?>
<main id="main" class="main">
  <div id="zoom_content">


    <div class="pagetitle">
      <?php
      $nf = str_replace("/daily_report/data/", "", $_SERVER['PHP_SELF']);
      $nf2 = str_replace(".php", "", $nf);
      $sld = mysqli_query($conn, "SELECT * FROM db_menu where file_link='$nf2' ");
      while ($sl = mysqli_fetch_array($sld)) {
        $hrdku = $sl['head'];
      }
      echo '<h1>' . $hrdku . '</h1>';
      ?>
    </div>

    <div class="row">
      <div class="col-lg-12">
        <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">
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
              <input type="text" name="pi" id="pi" class="form-select" value="<?php echo $time_sekarang ?>" maxlength="10" readonly />
            </div>
          </div>

          <div class="col-1">
            <button class="btn btn-warning" type="button" id="imgku" style="display:none" disabled>
              <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
              Proses...
            </button>
          </div>

          <div class="col-md-2">
            <div class="input-group">
              <span class="input-group-text" id="indown">Export</span>
              <select id="export" class="form-select" aria-describedby="indown">
                <option value="" selected>--</option>
                <option value="1">Excel Indonesia</option>
                <option value="2">Excel English</option>
              </select>
              <span class="input-group-text">
                <a id="download" name="download"><img src="../img/excel-icon.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>
            </div>
          </div>

        </form>
      </div>
    </div>
    <nav class="navbar bg-body-tertiary" style="padding-left :0; margin-left:0;">
      <form class="justify-content-start filter-data">
        <input type="hidden" id="detail_v" class="form-control">
        <input type="hidden" id="sat_v" class="form-control">
        <input type="button" id="Slashing_Nephrolepis" value="Slashing Nephrolepis" class="btn btn-outline-primary mt-2" style="width:250px">
        <input type="button" id="Aplikasi_Jangkos" value="Aplikasi Jangkos" class="btn btn-outline-primary mt-2" style="width:250px">
        <input type="button" id="Aplikasi_Kompos" value="Aplikasi Kompos" class="btn btn-outline-primary mt-2" style="width:250px">
        <input type="button" id="Focal_Feeder" value="Focal Feeder" class="btn btn-outline-primary mt-2" style="width:250px">
        <input type="button" id="Penyisipan_Pokok" value="Penyisipan Pokok" class="btn btn-outline-primary mt-2" style="width:250px">
        <input type="button" id="Piringan_Chemist" value="Piringan Chemist" class="btn btn-outline-primary mt-2" style="width:250px">
        <input type="button" id="Gawangan_Chemist" value="Gawangan Chemist" class="btn btn-outline-primary mt-2" style="width:250px">
      </form>
    </nav>
    <section id="data_content">

    </section>
    <!-- <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <div id="view"></div>
              <div class="table-responsive">
                <a href="https://dashboard.bumitama.co.id/oss/dashboard/report_lha_perawatan" target="_blank"><span><u>Link Detail Pekerjaan</u></span></a>
                <table id="tableID" class="detail table-hover table-bordered" width="100%">
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section> -->
  </div>
  <link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
  <script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
  <style type="text/css">
    div.ui-datepicker {
      font-size: 16px;
      text-align: center;
    }
  </style>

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
      });
      $("#Slashing_Nephrolepis, #Aplikasi_Jangkos, #Aplikasi_Kompos, #Focal_Feeder, #Penyisipan_Pokok, #Piringan_Chemist, #Gawangan_Chemist").click(function() {
        ck = $(this).val();
        getData(ck)
      })
      $("#pu, #pi").change(function() {
        ck = $(".filter-data .active").val()
        if (ck) {
          getData(ck);
        } else {
          console.log('Pilih filter');
        }
      });

      function getData(ck) {

        if (ck == 'Slashing Nephrolepis') {
          detail_activity = 'Slashing_Nephrolepis';
          sat = 'HA';
          $("#Aplikasi_Jangkos, #Aplikasi_Kompos, #Focal_Feeder, #Penyisipan_Pokok, #Piringan_Chemist, #Gawangan_Chemist").removeClass().addClass('btn btn-outline-primary mt-2');
          $("#Slashing_Nephrolepis").removeClass().addClass('btn btn-outline-primary mt-2 active');
          $('#detail_v').val(detail_activity);
          $('#sat_v').val(sat);
        } else if (ck == 'Aplikasi Jangkos') {
          detail_activity = 'Aplikasi_Jangkos';
          sat = 'HA';
          $("#Slashing_Nephrolepis, #Aplikasi_Kompos, #Focal_Feeder, #Penyisipan_Pokok, #Piringan_Chemist, #Gawangan_Chemist").removeClass().addClass('btn btn-outline-primary mt-2');
          $("#Aplikasi_Jangkos").removeClass().addClass('btn btn-outline-primary mt-2 active');
          $('#detail_v').val(detail_activity);
          $('#sat_v').val(sat);
        } else if (ck == 'Aplikasi Kompos') {
          detail_activity = 'Aplikasi_Kompos';
          sat = 'HA';
          $("#Slashing_Nephrolepis, #Aplikasi_Jangkos, #Focal_Feeder, #Penyisipan_Pokok, #Piringan_Chemist, #Gawangan_Chemist").removeClass().addClass('btn btn-outline-primary mt-2');
          $("#Aplikasi_Kompos").removeClass().addClass('btn btn-outline-primary mt-2 active');
          $('#detail_v').val(detail_activity);
          $('#sat_v').val(sat);
        } else if (ck == 'Focal Feeder') {
          detail_activity = 'Focal_Feeder';
          sat = 'UNIT';
          $("#Slashing_Nephrolepis, #Aplikasi_Jangkos, #Aplikasi_Kompos, #Penyisipan_Pokok, #Piringan_Chemist, #Gawangan_Chemist").removeClass().addClass('btn btn-outline-primary mt-2');
          $("#Focal_Feeder").removeClass().addClass('btn btn-outline-primary mt-2 active');
          $('#detail_v').val(detail_activity);
          $('#sat_v').val(sat);
          $('#sat_v').val(sat);
        } else if (ck == 'Penyisipan Pokok') {
          detail_activity = 'Penyisipan_Pokok';
          sat = 'PKK';
          $("#Slashing_Nephrolepis, #Aplikasi_Jangkos, #Aplikasi_Kompos, #Focal_Feeder, #Piringan_Chemist, #Gawangan_Chemist").removeClass().addClass('btn btn-outline-primary mt-2');
          $("#Penyisipan_Pokok").removeClass().addClass('btn btn-outline-primary mt-2 active');
          $('#detail_v').val(detail_activity);
          $('#sat_v').val(sat);
        } else if (ck == 'Piringan Chemist') {
          detail_activity = 'Piringan_Chemist';
          sat = 'HA';
          $("#Slashing_Nephrolepis, #Aplikasi_Jangkos, #Aplikasi_Kompos, #Focal_Feeder, #Penyisipan_Pokok, #Gawangan_Chemist").removeClass().addClass('btn btn-outline-primary mt-2');
          $("#Piringan_Chemist").removeClass().addClass('btn btn-outline-primary mt-2 active');
          $('#detail_v').val(detail_activity);
          $('#sat_v').val(sat);
        } else if (ck == 'Gawangan Chemist') {
          detail_activity = 'Gawangan_Chemist';
          sat = 'HA';
          $("#Slashing_Nephrolepis, #Aplikasi_Jangkos, #Aplikasi_Kompos, #Focal_Feeder, #Penyisipan_Pokok, #Piringan_Chemist").removeClass().addClass('btn btn-outline-primary mt-2');
          $("#Gawangan_Chemist").removeClass().addClass('btn btn-outline-primary mt-2 active');
          $('#detail_v').val(detail_activity);
          $('#sat_v').val(sat);
        }
        $("#imgku").fadeIn();
        $('#pu, #pi, #Slashing_Nephrolepis, #Aplikasi_Jangkos, #Aplikasi_Kompos, #Focal_Feeder, #Penyisipan_Pokok, #Piringan_Chemist, #Gawangan_Chemist').attr("disabled", "disabled");
        $.ajax({
          url: 'ajax/option/tbl-lha-rawat.php',
          type: "get",
          data: 'pu=' + $('#pu').val() + '&pi=' + $('#pi').val() + '&detail_activity=' + detail_activity + '&sat=' + sat,
          success: function(data) {
            // console.log('data', data);
            //  $('table.detail').html(data);
            $('#data_content').html(data);
            $("#imgku").fadeOut();
            $('#pu, #pi, #Slashing_Nephrolepis, #Aplikasi_Jangkos, #Aplikasi_Kompos, #Focal_Feeder, #Penyisipan_Pokok, #Piringan_Chemist, #Gawangan_Chemist').removeAttr("disabled");
          }
        });
      }



      $('#download').click(function() {
        f = document.getElementById('export').value;
        if (f == '') {
          document.getElementById('export').focus();
        } else {
          var url = 'ajax/option/excel-tbl-lha-rawat?&pu=' + $('#pu').val() + '&pi=' + $('#pi').val() +
            '&detail_activity=' + $('#detail_v').val() + '&sat=' + $('#sat_v').val() + "&ep=" + f;
          window.location.href = url;
        }
      });


      // $('#download').click(function () {
      //     var url = 'ajax/option/excel-tbl-lha-rawat?&pu=' + $('#pu').val() + '&pi=' + $('#pi').val() + '&detail_activity=' + $('#detail_v').val() + '&sat=' + $('#sat_v').val();  
      //     window.location.href = url;  
      // }); 


      // var tableID = $('tableID').DataTable();
      // $('#tableID').each(function() {
      //   // $("#tableID").delegate("tbody tr.parent", "click", function() {
      //   // $(this).nextUntil('.parent').toggle();
      //   //$(this).find('i').toggleClass('bi bi-plus-circle-fill text-info');
      //   //$(this).find('i').toggleClass('bi bi-dash-circle-fill text-danger');
      //   //});
      // });

    });
  </script>