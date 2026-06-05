<?php
include '../conn.php';
include '../fungsi_new.php';
$time_sekarang = time();

$tahun = date('Y');
$bulan = date('m');


?>
<div class="content">
  <section class="mt-5">
    <div class="pagetitle">
      <h1>Monitoring Upload Pusingan Panen per Blok</h1>
    </div><!-- End Page Title -->

    <div class="row">
      <div class="col-lg-12">
        <!-- Browser Default Validation -->
        <form action="javascript:void(0);" class="row g-2" id="form-data" enctype="multipart/form-data" method="get">



          <div class="col-md-2">
            <div class="input-group">
              <span class="input-group-text" id="inputGroupPrepend2">Tahun </span>
              <select name="tahun" id="tahun" class="form-control">
                <?php
                $current_year = date('Y');
                for ($i = 0; $i <= 2; $i++) {
                  $year = $current_year - $i;
                  $selected = ($tahun == $year) ? 'selected' : '';
                  echo '<option value="' . $year . '" ' . $selected . '>' . $year . '</option>';
                }
                ?>
              </select>
            </div>
          </div>

          <div class="col-md-2">
            <div class="input-group">
              <span class="input-group-text" id="inputGroupPrepend3">Bulan</span>
              <select name="bulan" id="bulan" class="form-control">
                <?php
                $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                for ($m = 1; $m <= 12; $m++) {
                  $selected = (isset($bulan) && $bulan == $m) ? 'selected' : '';
                  echo '<option value="' . $m . '" ' . $selected . '>' . $months[$m - 1] . '</option>';
                }
                ?>
              </select>
            </div>
          </div>

          
          <div class="col-md-1">
            <button class="btn btn-warning" type="button" id="load" style="display:none" disabled>
              <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
              Proses...
            </button>
          </div>
          
                                        <div class="col-md-3">
                                            <div class="input-group">
                                                <span class="input-group-text">Export</span>
                                                <!-- <select id="export" class="form-select" aria-describedby="inputGroupPrepend2">
                                                    <option value="" selected>--</option>
                                                    <option value="1">Excel Indonesia</option>
                                                    <option value="2">Excel English</option>
                                                </select> -->
                                                <span class="input-group-text">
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
    load_data()
  });
  $('#tahun,#bulan').change(function() {
    load_data()
  })

  function load_data() {
    $("#load").fadeIn();
    var tahun = $("#tahun").val();
    var bulan = $("#bulan").val();

    $.ajax({
      type: 'get',
      url: 'monitoring_harian/ajax/ajax_upload_pusingan_panen_xlsx.php',
      data: 'tahun=' + tahun + '&bulan=' + bulan,
      success: function(data) {
        $("#load").fadeOut();
        $('#data_content').html(data);
      }
    });
  }
</script>
<script type="text/javascript">
  //---------------------------------------------------
  $(document).ready(function() {
    $('#download').click(function() {
       var tahun = $("#tahun").val();
    var bulan = $("#bulan").val();
        var url = 'monitoring_harian/excel/excel_upload_pusingan_panen_xlsx?tahun=' + tahun + '&bulan=' + bulan;
        window.location.href = url;
      
    });
  });
</script>