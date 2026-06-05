<?php
include '../conn.php';
include '../fungsi_new.php';
$time_sekarang = time();

$tahun = date('Y');


?>
<div class="content">
  <section class="mt-5">
    <div class="pagetitle">
      <h1>Monitoring Upload Budget & Sensus Produksi Harian (Setahun)</h1>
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

          <div class="col-md-1">
            <button class="btn btn-warning" type="button" id="load" style="display:none" disabled>
              <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
              Proses...
            </button>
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
  $('#tahun').change(function() {
    load_data()
  })

  function load_data() {
    $("#load").fadeIn();
    var tahun = $("#tahun").val();

    $.ajax({
      type: 'get',
      url: 'monitoring_bulanan/ajax/ajax_upload_produksi_budget_harian.php',
      data: 'tahun=' + tahun ,
      success: function(data) {
        $("#load").fadeOut();
        $('#data_content').html(data);
      }
    });
  }


</script>
