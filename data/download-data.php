<?php if (isset($_GET['c']) == 1) {
  include 'conn.php';
} else {
  include 'index.php';
}
include 'fungsi.php'; ?>
<main id="main" class="main">
  <div id="zoom_content">
    <div class="pagetitle">
      <h1>Database Daily Dashboard</h1>
    </div>
    <link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css" />
    <script type="text/javascript" src="DataTables/datatables.min.js"></script>
    <style>
      .table-responsive>.fixed-column {
        position: absolute;
        display: inline-block;
        width: auto;
        border-right: 1px solid #ddd;
        background: #FFF;
      }

      @media(min-width:768px) {
        .table-responsive>.fixed-column {
          display: none;
        }
      }
    </style>

    <?php
    $arr = array('0', 'JANUARI', 'FEBRUARI', 'MARET', 'APRIL', 'MEI', 'JUNI', 'JULI', 'AGUSTUS', 'SEPTEMBER', 'OKTOBER', 'NOVEMBER', 'DESEMBER');
    if (isset($_GET['bl'])) {
      $bl = $_GET['bl'];
    } else {
      $bl = '';
    }
    $pr = $arr[$bl];
    if (isset($_GET['data'])) {
      $data = $_GET['data'];
    } else {
      $data = 'db_pusingan_blok';
    }
    if (isset($_GET['th'])) {
      $th = $_GET['th'];
    } else {
      $th = '';
    }
    $database = array();
    $sql = mysqli_query($conn, "SHOW TABLES FROM doc_dashboard ");
    while ($row = mysqli_fetch_row($sql)) {
      $db = "{$row[0]}";
      array_push($database, array('db' => $db));
    }

    $qColumnNames = mysqli_query($conn, "SHOW COLUMNS FROM $data ") or die("mysql error");
    $numColumns = mysqli_num_rows($qColumnNames);
    $x = 0;
    while ($x < $numColumns) {
      $colname = mysqli_fetch_row($qColumnNames);
      $col[$colname[0]] = $colname[0];
      $x++;
    }
    ?>

    <div class="row">
      <div class="col-lg-12">
        <!-- Browser Default Validation -->
        <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">

          <div class="col-md-2">
            <div class="input-group">
              <span class="input-group-text">Periode</span>
              <select id='bl' name='bl' class="form-select" required>
                <option value="<?php echo $bl ?>" selected><?php echo $pr ?></option>
                <option value="1">JANUARI</option>
                <option value="2">FEBRUARI</option>
                <option value="3">MARET</option>
                <option value="4">APRIL</option>
                <option value="5">MEI</option>
                <option value="6">JUNI</option>
                <option value="7">JULI</option>
                <option value="8">AGUSTUS</option>
                <option value="9">SEPTEMBER</option>
                <option value="10">OKTOBER</option>
                <option value="11">NOVEMBER</option>
                <option value="12">DESEMBER</option>
              </select>
            </div>
          </div>

          <div class="col-md-2">
            <div class="input-group">
              <span class="input-group-text">Tahun</span>
              <select id='th' name='th' class="form-select" required>
                <option value="<?php echo $th ?>" selected><?php echo $th ?></option>
                <option value="2022">2022</option>
                <option value="2023">2023</option>
                <option value="2024">2024</option>
                <option value="2025">2025</option>
                <option value="2026">2026</option>
              </select>
            </div>
          </div>

          <div class="col-md-3">
            <div class="input-group">
              <span class="input-group-text">Database</span>
              <select id='db' name='db' class="form-select" required>
                <option value="<?php echo $data ?>" selected><?php echo $data ?></option>
                <?php $sql = mysqli_query($conn, "SHOW TABLES FROM doc_dashboard ");
                while ($row = mysqli_fetch_row($sql)) {
                  $db = "{$row[0]}";
                  if ($db !== 'db_user' && $db !== 'db_user_notification' && $db !== 'db_user_login_monitoring' && $db !== 'sub_user') {
                    echo '<option value="' . $db . '">' . $db . '</option>';
                  }
                } ?>
              </select>
            </div>
          </div>

          <div class="col-1">
            <button type="button" id="cari" class="btn btn-primary">Kalkulasi</button>
          </div>

          <div class="col-md-3">
            <div class="input-group">
              <span class="input-group-text" id="inputGroupPrepend2">Export</span>
              <select id="export" class="form-select" aria-describedby="inputGroupPrepend2">
                <option value="" selected>--</option>
                <option value="1">Excel Indonesia</option>
                <option value="2">Excel English</option>
              </select>
              <span class="input-group-text" id="inputGroupPrepend2">
                <a id="download" name="download"><img src="../img/excel-icon.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>
            </div>
          </div>

        </form>
      </div>
    </div>
    <br>

    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <div class="table-responsive">
                <table id="example2" class="table-hover table-bordered" width="100%">
                  <thead class="bg-primary">
                    <tr class="text-white">
                      <th style="text-align:center">No</th>
                      <?php foreach ($col as $key) {
                        echo '<th style="text-align:center">' . $key . '</th>';
                      } ?>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $no = 0;
                    if (isset($_GET['bl'])) {
                      if (
                        $data == 'db_curah_hujan' ||
                        $data == 'db_mill' ||
                        $data == 'db_mill_dashboard' ||
                        $data == 'db_mill_sistem' ||
                        $data == 'db_mutubuah' ||
                        $data == 'db_panen' ||
                        $data == 'db_produksi_aktual_harian' ||
                        $data == 'db_produksi_budget_harian' ||
                        $data == 'db_pusingan_blok' ||
                        $data == 'db_trs_harian' ||
                        $data == 'db_trs_tbsint_harian'
                      ) {

                        //if($data = 'db_carlog_driver' or $data = 'db_carlog_posting' or $data = 'db_carlog_validasi'){
                        $wh = " where tahun='$th' and periode='$bl' ";
                      } else {
                        $wh = "";
                      }
                      $query = mysqli_query($conn, "select * From $data $wh ");
                      while ($r = mysqli_fetch_array($query)) {
                        $no++; ?>
                        <tr>
                          <td style="text-align:center"><?php echo $no; ?></td>
                          <?php foreach ($col as $key) {
                            echo '<td>' . $r[$key] . '</td>';
                          } ?>
                        </tr>
                    <?php }
                    } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</main>
<script type="text/javascript">
  $(document).ready(function() {
    var table = $('#example2').DataTable({
      "aLengthMenu": [
        [10, 25, 50, 100, -1],
        [10, 25, 50, 100, "All"]
      ],
      "iDisplayLength": 50,
      bSort: false,
    });

    $("#cari").click(function() {
      $.ajax({
        url: "download-data.php",
        method: "GET",
        //data: $("#db").val(),//$('#form-data').serialize(),
        success: function(data) {
          window.location = 'download-data.php?data=' + $("#db").val() + '&bl=' + $("#bl").val() + '&th=' + $("#th").val();
          //window.location = href;
        }
      });
    });

    $('#download').click(function() {
      f = document.getElementById('export').value;
      if (f == '') {
        document.getElementById('export').focus();
      } else {
        var url = "../excel/excel_download-data?data=" + $('#db').val() + "&bl=" + $('#bl').val() + "&th=" + $('#th').val() + '&ep=' + f;
        window.location.href = url;
      }
    });

  });
</script>