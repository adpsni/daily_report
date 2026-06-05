<?php include 'index.php';
include 'fungsi.php'; //include 'style-table-respon.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
	    </script>  ';
$time_sekarang = time();

if (isset($_GET['pu']) == '') {
  $pu = '';
} else {
  $pu = $_GET['pu'];
}
if (isset($_GET['view']) == '') {
  $view = 'BGA';
} else {
  $view = $_GET['view'];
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
if ($pi == '') {
  $pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
  $pi = date("d-m-Y", strtotime($pi));
}
if ($pl == '') {
  $pl = date("d-m-Y", strtotime("-2 days", $time_sekarang));
} else {
  $pl = date("d-m-Y", strtotime($pl));
}

$w0 = substr($pi, 0, 2);
$w1 = substr($pl, 0, 2);
$xb0 = substr($pi, 3, 2);
$xb1 = substr($pl, 3, 2);
$thn1 = substr($pi, 6, 4);
$thn2 = $thn1 - 1; //$thn2 = substr($pl,0,4);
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
$bln2 = $bln1 - 1;
$tsdhi = sdhi($w0);
$bl = 'b' . $bln2;
$sbl = sdbl($bln1);

$div = array();
$tgl = array();
$rd = mysqli_query($conn, "SELECT * FROM db_region WHERE kelompok='$pu' and kkr='AKTIF'  ");
while ($d = mysqli_fetch_array($rd)) {
  array_push($div, array("div" => $d['nama_region']));
}

for ($ms = 1; $ms <= $w0; $ms++) {
  $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1' and tgl='$ms' ");
  while ($fr = mysqli_fetch_array($fr0)) {
    $ml = $fr['ket'];
  }
  if ($ml == 'M' or $ml == 'L') {
    $mc = '#CFF';
  } else {
    $mc = '';
  }
  array_push($tgl, array("lnk_tgl" => 'tgl' . $ms, "plh_tgl" => $ms, "ml" => $ml));
}
?>

<main id="main" class="main">
  <div id="zoom_content">
    <div class="pagetitle">
      <h1>Download Pusingan Panen per Blok</h1>
    </div><!-- End Page Title -->

    <div class="row">
      <div class="col-lg-12">
        <!-- Browser Default Validation -->
        <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">

          <div class="col-md-2">
            <div class="input-group">
              <span class="input-group-text" id="inputGroupPrepend2">Tgl Hi</span>
              <input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
            </div>
          </div>


          <div class="col-md-3">
            <div class="input-group">
              <span class="input-group-text" id="inputGroupPrepend2">Download </span>
              <select name="view" id="view" class="form-select" aria-describedby="inputGroupPrepend2">
                <option value="<?php echo $view ?>" selected><?php echo uk($view) ?></option>
                <?php $q2 = mysqli_query($conn, "select * from db_region where em='BGA' or em='REGION' or em='ESTATE' or (em='DIVISI' and kkr='AKTIF') ");
                while ($data = mysqli_fetch_array($q2)) {
                  if ($view == $data['nama_region']) {
                    $f = 'disabled';
                  } else {
                    $f = '';
                  }
                  echo "<option value=" . $data['nama_region'] . " $f>" . uk($data['nama_region']) . "</option>";
                } ?>
              </select>
              <span class="input-group-text">
                <a id="download" name="download"><img src="../img/excel-icon.jpeg" class="fa-align-center" style="cursor:pointer; width:17px; height:17px"></a></span>
            </div>
          </div>

        </form>
      </div>
    </div>
  </div>
</main>

<script type="text/javascript">
  $(document).ready(function() {
    $('#download').click(function() {
      pi = document.getElementById('pi').value;
      view = document.getElementById('view').value;

      //var start = new Date().getTime();
      //for (i = 0; i < 50000; ++i) { }
      //var end = new Date().getTime();
      //var time = end - start;
      //alert('Execution time: ' + time);

      var url = "../Excel/excel_tbl_pn_pusingan_blok_xlsx?view=" + view + "&pi=" + pi;
      window.location.href = url;

    });
  });
</script>

<link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
<style type="text/css">
  div.ui-datepicker {
    font-size: 16px;
    text-align: center;
  }
</style>
<script type="text/javascript">
  //$(document).ready(function(){ $("#pi, #pl").datepicker({buttonImageOnly: true, changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy"});	})
  $(document).ready(function() {
    $("#pi").datepicker({
      dateFormat: "dd-mm-yy",
      changeMonth: true,
      changeYear: true,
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
    });
  });
</script>