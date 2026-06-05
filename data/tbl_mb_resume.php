<?php if (isset($_GET['c']) == 1) {
  include 'conn.php';
} else {
  include 'index.php';
}
include 'fungsi.php'; //include 'footer.php';
echo '	<script type="text/javascript">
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
$sbl = sdbl($bln1);

$stdrpns = mysqli_query($conn, "SELECT * FROM db_mutubuah_std where tahun='$thn1' and id='RPNS' and detail='Standar'  ");
while ($std1 = mysqli_fetch_array($stdrpns)) {
  $rpns1 = $std1['sub1'];
  $rpns2 = $std1['sub2'];
}
$stdkont = mysqli_query($conn, "SELECT * FROM db_mutubuah_std where tahun='$thn1' and id='KONT' and detail='Standar'  ");
while ($std2 = mysqli_fetch_array($stdkont)) {
  $kont1 = $std2['sub1'];
  $kont2 = $std2['sub2'];
}
$stdlose = mysqli_query($conn, "SELECT * FROM db_mutubuah_std where tahun='$thn1' and id='LOSE' and detail='Standar'  ");
while ($std3 = mysqli_fetch_array($stdlose)) {
  $lose1 = $std3['sub1'];
  $lose2 = $std3['sub2'];
}
$stdunrp = mysqli_query($conn, "SELECT * FROM db_mutubuah_std where tahun='$thn1' and id='UNRP' and detail='Standar'  ");
while ($std4 = mysqli_fetch_array($stdunrp)) {
  $unrp1 = $std4['sub1'];
  $unrp2 = $std4['sub2'];
}
$stdundr = mysqli_query($conn, "SELECT * FROM db_mutubuah_std where tahun='$thn1' and id='UNDR' and detail='Standar'  ");
while ($std5 = mysqli_fetch_array($stdundr)) {
  $undr1 = $std5['sub1'];
  $undr2 = $std5['sub2'];
}
$stdover = mysqli_query($conn, "SELECT * FROM db_mutubuah_std where tahun='$thn1' and id='OVER' and detail='Standar'  ");
while ($std6 = mysqli_fetch_array($stdover)) {
  $over1 = $std6['sub1'];
  $over2 = $std6['sub2'];
}

$nl1 = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Excellent' THEN sub1 ELSE 0 END) AS rpns_exce1,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Excellent' THEN sub2 ELSE 0 END) AS rpns_exce2,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Good' THEN sub1 ELSE 0 END) AS rpns_good1,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Good' THEN sub2 ELSE 0 END) AS rpns_good2,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS rpns_sati1,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS rpns_sati2,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Fair' THEN sub1 ELSE 0 END) AS rpns_fair1,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Fair' THEN sub2 ELSE 0 END) AS rpns_fair2,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Poor' THEN sub1 ELSE 0 END) AS rpns_poor1,
	sum(CASE WHEN tahun='$thn1' and id='RPNS' and detail='Poor' THEN sub2 ELSE 0 END) AS rpns_poor2,

	sum(CASE WHEN tahun='$thn1' and id='KONT' and detail='Excellent' THEN sub1 ELSE 0 END) AS kont_exce1,
	sum(CASE WHEN tahun='$thn1' and id='KONT' and detail='Excellent' THEN sub2 ELSE 0 END) AS kont_exce2,
	sum(CASE WHEN tahun='$thn1' and id='KONT' and detail='Good' THEN sub1 ELSE 0 END) AS kont_good1,
	sum(CASE WHEN tahun='$thn1' and id='KONT' and detail='Good' THEN sub2 ELSE 0 END) AS kont_good2,
	sum(CASE WHEN tahun='$thn1' and id='KONT' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS kont_sati1,
	sum(CASE WHEN tahun='$thn1' and id='KONT' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS kont_sati2,
	sum(CASE WHEN tahun='$thn1' and id='KONT' and detail='Fair' THEN sub1 ELSE 0 END) AS kont_fair1,
	sum(CASE WHEN tahun='$thn1' and id='KONT' and detail='Fair' THEN sub2 ELSE 0 END) AS kont_fair2,
	sum(CASE WHEN tahun='$thn1' and id='KONT' and detail='Poor' THEN sub1 ELSE 0 END) AS kont_poor1,
	sum(CASE WHEN tahun='$thn1' and id='KONT' and detail='Poor' THEN sub2 ELSE 0 END) AS kont_poor2,

	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Excellent' THEN sub1 ELSE 0 END) AS lose_exce1,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Excellent' THEN sub2 ELSE 0 END) AS lose_exce2,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Good' THEN sub1 ELSE 0 END) AS lose_good1,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Good' THEN sub2 ELSE 0 END) AS lose_good2,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS lose_sati1,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS lose_sati2,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Fair' THEN sub1 ELSE 0 END) AS lose_fair1,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Fair' THEN sub2 ELSE 0 END) AS lose_fair2,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Poor' THEN sub1 ELSE 0 END) AS lose_poor1,
	sum(CASE WHEN tahun='$thn1' and id='LOSE' and detail='Poor' THEN sub2 ELSE 0 END) AS lose_poor2,						

	sum(CASE WHEN tahun='$thn1' and id='UNRP' and detail='Excellent' THEN sub1 ELSE 0 END) AS unrp_exce1,
	sum(CASE WHEN tahun='$thn1' and id='UNRP' and detail='Excellent' THEN sub2 ELSE 0 END) AS unrp_exce2,
	sum(CASE WHEN tahun='$thn1' and id='UNRP' and detail='Good' THEN sub1 ELSE 0 END) AS unrp_good1,
	sum(CASE WHEN tahun='$thn1' and id='UNRP' and detail='Good' THEN sub2 ELSE 0 END) AS unrp_good2,
	sum(CASE WHEN tahun='$thn1' and id='UNRP' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS unrp_sati1,
	sum(CASE WHEN tahun='$thn1' and id='UNRP' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS unrp_sati2,
	sum(CASE WHEN tahun='$thn1' and id='UNRP' and detail='Fair' THEN sub1 ELSE 0 END) AS unrp_fair1,
	sum(CASE WHEN tahun='$thn1' and id='UNRP' and detail='Fair' THEN sub2 ELSE 0 END) AS unrp_fair2,
	sum(CASE WHEN tahun='$thn1' and id='UNRP' and detail='Poor' THEN sub1 ELSE 0 END) AS unrp_poor1,
	sum(CASE WHEN tahun='$thn1' and id='UNRP' and detail='Poor' THEN sub2 ELSE 0 END) AS unrp_poor2,

	sum(CASE WHEN tahun='$thn1' and id='UNDR' and detail='Excellent' THEN sub1 ELSE 0 END) AS undr_exce1,
	sum(CASE WHEN tahun='$thn1' and id='UNDR' and detail='Excellent' THEN sub2 ELSE 0 END) AS undr_exce2,
	sum(CASE WHEN tahun='$thn1' and id='UNDR' and detail='Good' THEN sub1 ELSE 0 END) AS undr_good1,
	sum(CASE WHEN tahun='$thn1' and id='UNDR' and detail='Good' THEN sub2 ELSE 0 END) AS undr_good2,
	sum(CASE WHEN tahun='$thn1' and id='UNDR' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS undr_sati1,
	sum(CASE WHEN tahun='$thn1' and id='UNDR' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS undr_sati2,
	sum(CASE WHEN tahun='$thn1' and id='UNDR' and detail='Fair' THEN sub1 ELSE 0 END) AS undr_fair1,
	sum(CASE WHEN tahun='$thn1' and id='UNDR' and detail='Fair' THEN sub2 ELSE 0 END) AS undr_fair2,
	sum(CASE WHEN tahun='$thn1' and id='UNDR' and detail='Poor' THEN sub1 ELSE 0 END) AS undr_poor1,
	sum(CASE WHEN tahun='$thn1' and id='UNDR' and detail='Poor' THEN sub2 ELSE 0 END) AS undr_poor2,

	sum(CASE WHEN tahun='$thn1' and id='OVER' and detail='Excellent' THEN sub1 ELSE 0 END) AS over_exce1,
	sum(CASE WHEN tahun='$thn1' and id='OVER' and detail='Excellent' THEN sub2 ELSE 0 END) AS over_exce2,
	sum(CASE WHEN tahun='$thn1' and id='OVER' and detail='Good' THEN sub1 ELSE 0 END) AS over_good1,
	sum(CASE WHEN tahun='$thn1' and id='OVER' and detail='Good' THEN sub2 ELSE 0 END) AS over_good2,
	sum(CASE WHEN tahun='$thn1' and id='OVER' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS over_sati1,
	sum(CASE WHEN tahun='$thn1' and id='OVER' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS over_sati2,
	sum(CASE WHEN tahun='$thn1' and id='OVER' and detail='Fair' THEN sub1 ELSE 0 END) AS over_fair1,
	sum(CASE WHEN tahun='$thn1' and id='OVER' and detail='Fair' THEN sub2 ELSE 0 END) AS over_fair2,
	sum(CASE WHEN tahun='$thn1' and id='OVER' and detail='Poor' THEN sub1 ELSE 0 END) AS over_poor1,
	sum(CASE WHEN tahun='$thn1' and id='OVER' and detail='Poor' THEN sub2 ELSE 0 END) AS over_poor2
                                     FROM db_mutubuah_std  ");
while ($dt1 = mysqli_fetch_array($nl1)) {
  $rpns_good1 = $dt1['rpns_good1'];
  $rpns_good2 = $dt1['rpns_good2'];
  $rpns_sati1 = $dt1['rpns_sati1'];
  $rpns_sati2 = $dt1['rpns_sati2'];
  $rpns_fair1 = $dt1['rpns_fair1'];
  $rpns_fair2 = $dt1['rpns_fair2'];
  $rpns_poor1 = $dt1['rpns_poor1'];
  $rpns_poor2 = $dt1['rpns_poor2'];

  $kont_good1 = $dt1['kont_good1'];
  $kont_good2 = $dt1['kont_good2'];
  $kont_sati1 = $dt1['kont_sati1'];
  $kont_sati2 = $dt1['kont_sati2'];
  $kont_fair1 = $dt1['kont_fair1'];
  $kont_fair2 = $dt1['kont_fair2'];
  $kont_poor1 = $dt1['kont_poor1'];
  $kont_poor2 = $dt1['kont_poor2'];

  $lose_good1 = $dt1['lose_good1'];
  $lose_good2 = $dt1['lose_good2'];
  $lose_sati1 = $dt1['lose_sati1'];
  $lose_sati2 = $dt1['lose_sati2'];
  $lose_fair1 = $dt1['lose_fair1'];
  $lose_fair2 = $dt1['lose_fair2'];
  $lose_poor1 = $dt1['lose_poor1'];
  $lose_poor2 = $dt1['lose_poor2'];

  $unrp_good1 = $dt1['unrp_good1'];
  $unrp_good2 = $dt1['unrp_good2'];
  $unrp_sati1 = $dt1['unrp_sati1'];
  $unrp_sati2 = $dt1['unrp_sati2'];
  $unrp_fair1 = $dt1['unrp_fair1'];
  $unrp_fair2 = $dt1['unrp_fair2'];
  $unrp_poor1 = $dt1['unrp_poor1'];
  $unrp_poor2 = $dt1['unrp_poor2'];

  $undr_good1 = $dt1['undr_good1'];
  $undr_good2 = $dt1['undr_good2'];
  $undr_sati1 = $dt1['undr_sati1'];
  $undr_sati2 = $dt1['undr_sati2'];
  $undr_fair1 = $dt1['undr_fair1'];
  $undr_fair2 = $dt1['undr_fair2'];
  $undr_poor1 = $dt1['undr_poor1'];
  $undr_poor2 = $dt1['undr_poor2'];

  $over_good1 = $dt1['over_good1'];
  $over_good2 = $dt1['over_good2'];
  $over_sati1 = $dt1['over_sati1'];
  $over_sati2 = $dt1['over_sati2'];
  $over_fair1 = $dt1['over_fair1'];
  $over_fair2 = $dt1['over_fair2'];
  $over_poor1 = $dt1['over_poor1'];
  $over_poor2 = $dt1['over_poor2'];
} ?>
<script src="../select2/jquery.min.js"></script>
<link rel="stylesheet" href="../select2/select2.min.css">
<script src="../select2/select2.min.js"></script>
<main id="main" class="main">
  <div class="pagetitle">
    <?php
    $nf = str_replace("/daily_report/data/", "", $_SERVER['PHP_SELF']);
    $nf2 = str_replace(".php", "", $nf);
    $sld = mysqli_query($conn, "SELECT * FROM db_menu where file_link='$nf2' ");
    while ($sl = mysqli_fetch_array($sld)) {
      $hrdku = $sl['head'];
    }
    if (isset($_GET['c']) == 1) {
      include 'slide_war_room.php';
      echo ' 
<h1 style="font-family:Bernard MT Condensed; text-align:center">
<button class="btn btn-info" onclick="plus()"><i class="bi bi-zoom-in"></i> +</button>
 ' . $hrdku . '
<button class="btn btn-info" onclick="minus()"><i class="bi bi-zoom-out"></i> --</button> </h1>';
    } else {
      echo '<h1>' . $hrdku . '</h1>';
    } ?>
  </div>

  <?php if (isset($_GET['c']) == 1) {
  } else { ?>
    <div class="row">
      <div class="col-lg-12">
        <!-- Browser Default Validation -->
        <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">
          <?php if (isset($_GET['mn'])) { ?>
            <div class="col-2">
              <a onclick="window.history.go(-1);" class="btn btn-danger">Back Dashboard</a>
            </div>
          <?php } else { ?>
            <div class="col-md-2">
              <div class="input-group">
                <span class="input-group-text" id="inputGroupPrepend2">Unit </span>
                <select name="pu" id="pu" class="form-select" style="width:75%">
                  <option value="<?php echo $pu ?>"><?php echo uk($pu) ?></option>
                  <option value="BGA">BGA</option>
                  <?php
                  echo '<optgroup label="LOKASI" >';
                  $q2 = mysqli_query($conn, "select * from db_region where rank='LOK' and nama_region<>'BGA' ");
                  while ($r = mysqli_fetch_array($q2)) {
                    if ($pu == $r['nama_region']) {
                      $f = 'disabled';
                    } else {
                      $f = '';
                    }
                    echo "<option value=" . $r['nama_region'] . " data-subtext=" . $r['nama_region'] . " $f>" . uk($r['nama_region']) . "</option>";
                  }
                  echo '</optgroup>';
                  echo '<optgroup label="REGION" >';
                  $q2 = mysqli_query($conn, "select * from db_region where rank='REG' ");
                  while ($r = mysqli_fetch_array($q2)) {
                    if ($pu == $r['nama_region']) {
                      $f = 'disabled';
                    } else {
                      $f = '';
                    }
                    echo "<option value=" . $r['nama_region'] . " data-subtext=" . $r['nama_region'] . " $f>" . uk($r['nama_region']) . "</option>";
                  }
                  echo '</optgroup>';
                  echo '<optgroup label="AREA" >';
                  $q2 = mysqli_query($conn, "select * from db_region where rank='AREA' ");
                  while ($r = mysqli_fetch_array($q2)) {
                    if ($pu == $r['nama_region']) {
                      $f = 'disabled';
                    } else {
                      $f = '';
                    }
                    echo "<option value=" . $r['nama_region'] . " data-subtext=" . $r['nama_region'] . " $f>" . uk($r['nama_region']) . "</option>";
                  }
                  echo '</optgroup>';
                  echo '<optgroup label="ESTATE" >';
                  $q2 = mysqli_query($conn, "select * from db_region where rank='ESTATE' ");
                  while ($r = mysqli_fetch_array($q2)) {
                    if ($pu == $r['nama_region']) {
                      $f = 'disabled';
                    } else {
                      $f = '';
                    }
                    echo "<option value=" . $r['nama_region'] . " data-subtext=" . $r['nama_region'] . " $f>" . uk($r['nama_region']) . "</option>";
                  }
                  echo '</optgroup>';
                  ?>
                </select>
              </div>
            </div>

            <div class="col-md-2">
              <div class="input-group">
                <span class="input-group-text" id="inputGroupPrepend2">Tgl Hi</span>
                <input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
              </div>
            </div>

            <div class="col-2">
              <button type="submit" class="btn btn-primary">Kalkulasi</button>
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
                  <a id="download" name="download"><img src="../img/download.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>
              </div>
            </div>
          <?php } ?>
        </form>
      </div>
    </div>
  <?php } ?>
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


  <section class="section">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <!--<table id="example" class="table table-hover table-bordered" width="100%"> -->
              <table id="<?php if (isset($_GET['c']) == 1) {
                            echo 'no';
                          } else {
                            echo 'example';
                          } ?>" class="table-hover table-bordered" width="100%">
                <thead class="bg-primary">
                  <tr class="text-white" style="border: 1px solid black">
                    <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">UNIT</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="18">SUMMARY MUTU BUAH</th>
                  <tr class="text-white" style="border: 1px solid black">
                    <th style="vertical-align:middle;text-align:center" colspan="3">Ripeness<br>(Std <?php echo $rpns1 . ' ' . $rpns2 ?>%)</th>
                    <th style="vertical-align:middle;text-align:center" colspan="3">Unripe<br>(Std <?php echo $unrp1 . ' ' . $unrp2 ?>%)</th>
                    <th style="vertical-align:middle;text-align:center" colspan="3">Under Ripe<br>(Std <?php echo $undr1 . ' ' . $undr2 ?>%)</th>
                    <th style="vertical-align:middle;text-align:center" colspan="3">Over Ripe<br>(Std <?php echo $over1 . ' ' . $over2 ?>%)</th>
                    <th style="vertical-align:middle;text-align:center" colspan="3">Loose Fruit (Brondolan)<br>(Std <?php echo $lose1 . ' ' . $lose2 ?>%)</th>
                    <th style="vertical-align:middle;text-align:center" colspan="3">Kontaminasi<br>(Std <?php echo $kont1 . ' ' . $kont2 ?>%)</th>
                  <tr class="text-white" style="border: 1px solid black">
                    <th style="vertical-align:middle;text-align:center">Hi</th>
                    <th style="vertical-align:middle;text-align:center">sdHi</th>
                    <th style="vertical-align:middle;text-align:center">sdBi</th>
                    <th style="vertical-align:middle;text-align:center">Hi</th>
                    <th style="vertical-align:middle;text-align:center">sdHi</th>
                    <th style="vertical-align:middle;text-align:center">sdBi</th>
                    <th style="vertical-align:middle;text-align:center">Hi</th>
                    <th style="vertical-align:middle;text-align:center">sdHi</th>
                    <th style="vertical-align:middle;text-align:center">sdBi</th>
                    <th style="vertical-align:middle;text-align:center">Hi</th>
                    <th style="vertical-align:middle;text-align:center">sdHi</th>
                    <th style="vertical-align:middle;text-align:center">sdBi</th>
                    <th style="vertical-align:middle;text-align:center">Hi</th>
                    <th style="vertical-align:middle;text-align:center">sdHi</th>
                    <th style="vertical-align:middle;text-align:center">sdBi</th>
                    <th style="vertical-align:middle;text-align:center">Hi</th>
                    <th style="vertical-align:middle;text-align:center">sdHi</th>
                    <th style="vertical-align:middle;text-align:center">sdBi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $no = 0;
                  if ($pu == 'BGA') {
                    $rg = mysqli_query($conn, "SELECT nama_region FROM db_region where em='BGA' or em='REGION' order by bg ");
                    $dhi = mysqli_query($conn, "SELECT * FROM db_mutubuah where tahun='$thn1' and periode='$bln1' and ket='Aktual' and SUBSTRING(estate, 4, 1) != 'E' and id_detail in ('RPNS','KONT','LOSE','UNRP','UNDR','OVER') ");
                    $mbl = mysqli_query($conn, "SELECT * FROM db_mutubuah_bln where tahun='$thn1' and ket='Aktual' and SUBSTRING(estate, 4, 1) != 'E' and id_detail in ('RPNS','UNRP','UNDR','OVER','KONT','LOSE') ");
                    $bfr0 = mysqli_query($conn, "SELECT * FROM db_mutubuah where tahun='$thn1' and periode='$bln1' and SUBSTRING(estate, 4, 1) != 'E' and ket='Aktual' and id_detail in ('RPNS','UNRP','UNDR','OVER','KONT','LOSE') ");
                    $rf = mysqli_query($conn, "SELECT * FROM db_mutubuah_bln where tahun='$thn1' and ket='Aktual' and SUBSTRING(estate, 4, 1) != 'E' and id_detail in ('RPNS','UNRP','UNDR','OVER','KONT','LOSE') ");
                  } elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
                    $rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok ");
                    $dhi = mysqli_query($conn, "SELECT * FROM db_mutubuah where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail in ('RPNS','KONT','LOSE','UNRP','UNDR','OVER') ");
                    $mbl = mysqli_query($conn, "SELECT * FROM db_mutubuah_bln where tahun='$thn1' and ket='Aktual' and id_detail in ('RPNS','UNRP','UNDR','OVER','KONT','LOSE') ");
                    $bfr0 = mysqli_query($conn, "SELECT * FROM db_mutubuah where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail in ('RPNS','UNRP','UNDR','OVER','KONT','LOSE') ");
                    $rf = mysqli_query($conn, "SELECT * FROM db_mutubuah_bln where tahun='$thn1' and ket='Aktual' and id_detail in ('RPNS','UNRP','UNDR','OVER','KONT','LOSE') ");
                  } elseif (substr($pu, 0, 3) == 'REG') {
                    $rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
                    $dhi = mysqli_query($conn, "SELECT * FROM db_mutubuah where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail in ('RPNS','KONT','LOSE','UNRP','UNDR','OVER') ");
                    $mbl = mysqli_query($conn, "SELECT * FROM db_mutubuah_bln where tahun='$thn1' and ket='Aktual' and id_detail in ('RPNS','UNRP','UNDR','OVER','KONT','LOSE') ");
                    $bfr0 = mysqli_query($conn, "SELECT * FROM db_mutubuah where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail in ('RPNS','UNRP','UNDR','OVER','KONT','LOSE') ");
                    $rf = mysqli_query($conn, "SELECT * FROM db_mutubuah_bln where tahun='$thn1' and ket='Aktual' and id_detail in ('RPNS','UNRP','UNDR','OVER','KONT','LOSE') ");
                  } elseif (substr($pu, 0, 4) == 'Area') {
                    $rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (ar='$pu' and em='ESTATE') or (ar='$pu' and em='DIVISI' and kkr='AKTIF') order by ar ");
                    $dhi = mysqli_query($conn, "SELECT * FROM db_mutubuah where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail in ('RPNS','KONT','LOSE','UNRP','UNDR','OVER') ");
                    $mbl = mysqli_query($conn, "SELECT * FROM db_mutubuah_bln where tahun='$thn1' and ket='Aktual' and id_detail in ('RPNS','UNRP','UNDR','OVER','KONT','LOSE') ");
                    $bfr0 = mysqli_query($conn, "SELECT * FROM db_mutubuah where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail in ('RPNS','UNRP','UNDR','OVER','KONT','LOSE') ");
                    $rf = mysqli_query($conn, "SELECT * FROM db_mutubuah_bln where tahun='$thn1' and ket='Aktual' and id_detail in ('RPNS','UNRP','UNDR','OVER','KONT','LOSE') ");
                  } elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
                    $rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");
                    $dhi = mysqli_query($conn, "SELECT * FROM db_mutubuah where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail in ('RPNS','KONT','LOSE','UNRP','UNDR','OVER') ");
                    $mbl = mysqli_query($conn, "SELECT * FROM db_mutubuah_bln where tahun='$thn1' and ket='Aktual' and id_detail in ('RPNS','UNRP','UNDR','OVER','KONT','LOSE') ");
                    $bfr0 = mysqli_query($conn, "SELECT * FROM db_mutubuah where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail in ('RPNS','UNRP','UNDR','OVER','KONT','LOSE') ");
                    $rf = mysqli_query($conn, "SELECT * FROM db_mutubuah_bln where tahun='$thn1' and ket='Aktual' and id_detail in ('RPNS','UNRP','UNDR','OVER','KONT','LOSE') ");
                  }

                  $data = [];
                  // NAMA UNIT
                  foreach ($rg as $key => $val) {
                    $data[$key] = $val;
                    $region = $val['nama_region'];
                    $no++;

                    $rpnsh = 0;
                    $rpnssh = 0;
                    $konth = 0;
                    $kontsh = 0;
                    $loseh = 0;
                    $losesh = 0;
                    $unrph = 0;
                    $unrpsh = 0;
                    $undrh = 0;
                    $undrsh = 0;
                    $overh = 0;
                    $oversh = 0;
                    $a = $dhi->num_rows - 1;
                    foreach ($dhi as $b => $pt1) {
                      if ($w0 == '01') {
                        $tg = (float)$pt1['tgl1'];
                      } elseif ($w0 == '02') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'];
                      } elseif ($w0 == '03') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'];
                      } elseif ($w0 == '04') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'];
                      } elseif ($w0 == '05') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'];
                      } elseif ($w0 == '06') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'];
                      } elseif ($w0 == '07') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'];
                      } elseif ($w0 == '08') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'];
                      } elseif ($w0 == '09') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'];
                      } elseif ($w0 == '10') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'];
                      } elseif ($w0 == '11') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'];
                      } elseif ($w0 == '12') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'];
                      } elseif ($w0 == '13') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'];
                      } elseif ($w0 == '14') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'];
                      } elseif ($w0 == '15') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'];
                      } elseif ($w0 == '16') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'];
                      } elseif ($w0 == '17') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'];
                      } elseif ($w0 == '18') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'];
                      } elseif ($w0 == '19') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'];
                      } elseif ($w0 == '20') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'];
                      } elseif ($w0 == '21') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'];
                      } elseif ($w0 == '22') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'];
                      } elseif ($w0 == '23') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'];
                      } elseif ($w0 == '24') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'];
                      } elseif ($w0 == '25') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'];
                      } elseif ($w0 == '26') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'];
                      } elseif ($w0 == '27') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'];
                      } elseif ($w0 == '28') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'];
                      } elseif ($w0 == '29') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'];
                      } elseif ($w0 == '30') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'];
                      } elseif ($w0 == '31') {
                        $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'] + (float)$pt1['tgl31'];
                      }

                      if ($pt1['id_detail'] == 'RPNS' && $pt1['estate'] == strtoupper($region)) {
                        $rpnsh = (float)$pt1[$ptg1];
                        $rpnssh = $tg;
                      } elseif ($pt1['id_detail'] == 'KONT' && $pt1['estate'] == strtoupper($region)) {
                        $konth = (float)$pt1[$ptg1];
                        $kontsh = $tg;
                      } elseif ($pt1['id_detail'] == 'LOSE' && $pt1['estate'] == strtoupper($region)) {
                        $loseh = (float)$pt1[$ptg1];
                        $losesh = $tg;
                      } elseif ($pt1['id_detail'] == 'UNRP' && $pt1['estate'] == strtoupper($region)) {
                        $unrph = (float)$pt1[$ptg1];
                        $unrpsh = $tg;
                      } elseif ($pt1['id_detail'] == 'UNDR' && $pt1['estate'] == strtoupper($region)) {
                        $undrh = (float)$pt1[$ptg1];
                        $undrsh = $tg;
                      } elseif ($pt1['id_detail'] == 'OVER' && $pt1['estate'] == strtoupper($region)) {
                        $overh = (float)$pt1[$ptg1];
                        $oversh = $tg;
                      }
                      if ($b == $a) {
                        $rpnshi = $rpnsh;
                        $rpnsshi = $rpnssh;
                        $konthi = $konth;
                        $kontshi = $kontsh;
                        $losehi = $loseh;
                        $loseshi = $losesh;
                        $unrphi = $unrph;
                        $unrpshi = $unrpsh;
                        $undrhi = $undrh;
                        $undrshi = $undrsh;
                        $overhi = $overh;
                        $overshi = $oversh;
                        $data[$key] += [
                          'rpnshi' => $rpnshi,
                          'unrphi' => $unrphi,
                          'undrhi' => $undrhi,
                          'overhi' => $overhi,
                          'losehi' => $losehi,
                          'konthi' => $konthi,
                        ];
                      }
                    }

                    $rpnsb = 0;
                    $unrpb = 0;
                    $undrb = 0;
                    $overb = 0;
                    $kontb = 0;
                    $loseb = 0;
                    $c = $mbl->num_rows - 1;
                    foreach ($mbl as $d => $pt2) {
                      if ($bln1 == '1') {
                        $sbl = '';
                      } elseif ($bln1 == '2') {
                        $sbl = (float)$pt2['b1'];
                      } elseif ($bln1 == '3') {
                        $sbl = (float)$pt2['b1'] + (float)$pt2['b2'];
                      } elseif ($bln1 == '4') {
                        $sbl = (float)$pt2['b1'] + (float)$pt2['b2'] + (float)$pt2['b3'];
                      } elseif ($bln1 == '5') {
                        $sbl = (float)$pt2['b1'] + (float)$pt2['b2'] + (float)$pt2['b3'] + (float)$pt2['b4'];
                      } elseif ($bln1 == '6') {
                        $sbl = (float)$pt2['b1'] + (float)$pt2['b2'] + (float)$pt2['b3'] + (float)$pt2['b4'] + (float)$pt2['b5'];
                      } elseif ($bln1 == '7') {
                        $sbl = (float)$pt2['b1'] + (float)$pt2['b2'] + (float)$pt2['b3'] + (float)$pt2['b4'] + (float)$pt2['b5'] + (float)$pt2['b6'];
                      } elseif ($bln1 == '8') {
                        $sbl = (float)$pt2['b1'] + (float)$pt2['b2'] + (float)$pt2['b3'] + (float)$pt2['b4'] + (float)$pt2['b5'] + (float)$pt2['b6'] + (float)$pt2['b7'];
                      } elseif ($bln1 == '9') {
                        $sbl = (float)$pt2['b1'] + (float)$pt2['b2'] + (float)$pt2['b3'] + (float)$pt2['b4'] + (float)$pt2['b5'] + (float)$pt2['b6'] + (float)$pt2['b7'] + (float)$pt2['b8'];
                      } elseif ($bln1 == '10') {
                        $sbl = (float)$pt2['b1'] + (float)$pt2['b2'] + (float)$pt2['b3'] + (float)$pt2['b4'] + (float)$pt2['b5'] + (float)$pt2['b6'] + (float)$pt2['b7'] + (float)$pt2['b8'] + (float)$pt2['b9'];
                      } elseif ($bln1 == '11') {
                        $sbl = (float)$pt2['b1'] + (float)$pt2['b2'] + (float)$pt2['b3'] + (float)$pt2['b4'] + (float)$pt2['b5'] + (float)$pt2['b6'] + (float)$pt2['b7'] + (float)$pt2['b8'] + (float)$pt2['b9'] + (float)$pt2['b10'];
                      } elseif ($bln1 == '12') {
                        $sbl = (float)$pt2['b1'] + (float)$pt2['b2'] + (float)$pt2['b3'] + (float)$pt2['b4'] + (float)$pt2['b5'] + (float)$pt2['b6'] + (float)$pt2['b7'] + (float)$pt2['b8'] + (float)$pt2['b9'] + (float)$pt2['b10'] + (float)$pt2['b11'];
                      }

                      if ($pt2['id_detail'] == 'RPNS' && $pt2['estate'] == strtoupper($region)) {
                        $rpnsb = $sbl;
                      } elseif ($pt2['id_detail'] == 'UNRP' && $pt2['estate'] == strtoupper($region)) {
                        $unrpb = $sbl;
                      } elseif ($pt2['id_detail'] == 'UNDR' && $pt2['estate'] == strtoupper($region)) {
                        $undrb = $sbl;
                      } elseif ($pt2['id_detail'] == 'OVER' && $pt2['estate'] == strtoupper($region)) {
                        $overb = $sbl;
                      } elseif ($pt2['id_detail'] == 'KONT' && $pt2['estate'] == strtoupper($region)) {
                        $kontb = $sbl;
                      } elseif ($pt2['id_detail'] == 'LOSE' && $pt2['estate'] == strtoupper($region)) {
                        $loseb = $sbl;
                      }
                      if ($d == $c) {
                        $rpnssbl = $rpnsb;
                        $unrpsbl = $unrpb;
                        $undrsbl =  $undrb;
                        $oversbl =  $overb;
                        $kontsbl =  $kontb;
                        $losesbl =  $loseb;
                      }
                    }

                    $j1 = $j2 = $j3 = $j4 = $j5 = $j6 = 0;
                    for ($ns = 1; $ns <= $w0; $ns++) {
                      $tgl = 'tgl' . $ns;

                      $rpnst = 0;
                      $unrpt = 0;
                      $undrt = 0;
                      $overt = 0;
                      $kontt = 0;
                      $loset = 0;
                      $e = $bfr0->num_rows - 1;
                      foreach ($bfr0 as $f => $pt3) {
                        if ($pt3['id_detail'] == 'RPNS' && $pt3['estate'] == strtoupper($region)) {
                          $rpnst = $pt3[$tgl];
                        } elseif ($pt3['id_detail'] == 'UNRP' && $pt3['estate'] == strtoupper($region)) {
                          $unrpt = $pt3[$tgl];
                        } elseif ($pt3['id_detail'] == 'UNDR' && $pt3['estate'] == strtoupper($region)) {
                          $undrt = $pt3[$tgl];
                        } elseif ($pt3['id_detail'] == 'OVER' && $pt3['estate'] == strtoupper($region)) {
                          $overt = $pt3[$tgl];
                        } elseif ($pt3['id_detail'] == 'KONT' && $pt3['estate'] == strtoupper($region)) {
                          $kontt = $pt3[$tgl];
                        } elseif ($pt3['id_detail'] == 'LOSE' && $pt3['estate'] == strtoupper($region)) {
                          $loset = $pt3[$tgl];
                        }
                        if ($f == $e) {
                          $rpnstg = $rpnst;
                          $unrptg = $unrpt;
                          $undrtg = $undrt;
                          $overtg = $overt;
                          $konttg = $kontt;
                          $losetg = $loset;
                        }
                      }

                      // foreach ($x as $r) {
                      if ($rpnstg == 0) {
                        $j1 = $j1;
                      } else {
                        $j1++;
                      }
                      if ($unrptg == 0) {
                        $j2 = $j2;
                      } else {
                        $j2++;
                      }
                      if ($undrtg == 0) {
                        $j3 = $j3;
                      } else {
                        $j3++;
                      }
                      if ($overtg == 0) {
                        $j4 = $j4;
                      } else {
                        $j4++;
                      }
                      if ($konttg == 0) {
                        $j5 = $j5;
                      } else {
                        $j5++;
                      }
                      if ($losetg == 0) {
                        $j6 = $j6;
                      } else {
                        $j6++;
                      }
                      // }
                    }
                    if ($rpnsshi == 0) {
                      $rpnssd = 0;
                      $data[$key] += ['rpnssd' => $rpnssd];
                    } else {
                      $rpnssd = $rpnsshi / $j1;
                      $data[$key] += ['rpnssd' => $rpnssd];
                    }
                    if ($unrpshi == 0) {
                      $unrpsd = 0;
                      $data[$key] += ['unrpsd' => $unrpsd];
                    } else {
                      $unrpsd = $unrpshi / $j2;
                      $data[$key] += ['unrpsd' => $unrpsd];
                    }
                    if ($undrshi == 0) {
                      $undrsd = 0;
                      $data[$key] += ['undrsd' => $undrsd];
                    } else {
                      $undrsd = $undrshi / $j3;
                      $data[$key] += ['undrsd' => $undrsd];
                    }
                    if ($overshi == 0) {
                      $oversd = 0;
                      $data[$key] += ['oversd' => $oversd];
                    } else {
                      $oversd = $overshi / $j4;
                      $data[$key] += ['oversd' => $oversd];
                    }
                    if ($kontshi == 0) {
                      $kontsd = 0;
                      $data[$key] += ['kontsd' => $kontsd];
                    } else {
                      $kontsd = $kontshi / $j5;
                      $data[$key] += ['kontsd' => $kontsd];
                    }
                    if ($loseshi == 0) {
                      $losesd = 0;
                      $data[$key] += ['losesd' => $losesd];
                    } else {
                      $losesd = $loseshi / $j6;
                      $data[$key] += ['losesd' => $losesd];
                    }
                    //-----------------------------------------------------------------
                    if ($rpnssd == 0) {
                      $m1 = 0;
                    } else {
                      $m1 = 1;
                    }
                    if ($unrpsd == 0) {
                      $m2 = 0;
                    } else {
                      $m2 = 1;
                    }
                    if ($undrsd == 0) {
                      $m3 = 0;
                    } else {
                      $m3 = 1;
                    }
                    if ($oversd == 0) {
                      $m4 = 0;
                    } else {
                      $m4 = 1;
                    }
                    if ($kontsd == 0) {
                      $m5 = 0;
                    } else {
                      $m5 = 1;
                    }
                    if ($losesd == 0) {
                      $m6 = 0;
                    } else {
                      $m6 = 1;
                    }
                    $k1 = $k2 = $k3 = $k4 = $k5 = $k6 = 0;
                    if ($bln1 == 1) {
                      $bln3 = 1;
                    } else {
                      $bln3 = $bln1 - 1;
                    }
                    for ($ns2 = 1; $ns2 <= $bln3; $ns2++) {
                      $blnsbl = 'b' . $ns2;

                      $rpnsb = 0;
                      $unrpb = 0;
                      $undrb = 0;
                      $overb = 0;
                      $kontb = 0;
                      $loseb = 0;
                      $g = $rf->num_rows - 1;
                      foreach ($rf as $h => $pt4) {
                        if ($pt4['id_detail'] == 'RPNS' && $pt4['estate'] == strtoupper($region)) {
                          $rpnsb = $pt4[$blnsbl];
                        } elseif ($pt4['id_detail'] == 'UNRP' && $pt4['estate'] == strtoupper($region)) {
                          $unrpb = $pt4[$blnsbl];
                        } elseif ($pt4['id_detail'] == 'UNDR' && $pt4['estate'] == strtoupper($region)) {
                          $undrb = $pt4[$blnsbl];
                        } elseif ($pt4['id_detail'] == 'OVER' && $pt4['estate'] == strtoupper($region)) {
                          $overb = $pt4[$blnsbl];
                        } elseif ($pt4['id_detail'] == 'KONT' && $pt4['estate'] == strtoupper($region)) {
                          $kontb = $pt4[$blnsbl];
                        } elseif ($pt4['id_detail'] == 'LOSE' && $pt4['estate'] == strtoupper($region)) {
                          $loseb = $pt4[$blnsbl];
                        }
                        if ($h == $g) {
                          $rpnsbb = $rpnsb;
                          $unrpbb = $unrpb;
                          $undrbb = $undrb;
                          $overbb = $overb;
                          $kontbb = $kontb;
                          $losebb = $loseb;
                        }
                      }

                      if ($rpnsbb == 0) {
                        $k1 = $k1;
                      } else {
                        $k1++;
                      }
                      if ($unrpbb == 0) {
                        $k2 = $k2;
                      } else {
                        $k2++;
                      }
                      if ($undrbb == 0) {
                        $k3 = $k3;
                      } else {
                        $k3++;
                      }
                      if ($overbb == 0) {
                        $k4 = $k4;
                      } else {
                        $k4++;
                      }
                      if ($kontbb == 0) {
                        $k5 = $k5;
                      } else {
                        $k5++;
                      }
                      if ($losebb == 0) {
                        $k6 = $k6;
                      } else {
                        $k6++;
                      }
                    }
                    if (($rpnssbl + $rpnssd) == 0) {
                      $rpnssb = 0;
                      $data[$key] += ['rpnssb' => $rpnssb];
                    } else {
                      $rpnssb = ($rpnssbl + $rpnssd) / ($m1 + $k1);
                      $data[$key] += ['rpnssb' => $rpnssb];
                    }
                    if (($unrpsbl + $unrpsd) == 0) {
                      $unrpsb = 0;
                      $data[$key] += ['unrpsb' => $unrpsb];
                    } else {
                      $unrpsb = ($unrpsbl + $unrpsd) / ($m2 + $k2);
                      $data[$key] += ['unrpsb' => $unrpsb];
                    }
                    if (($undrsbl + $undrsd) == 0) {
                      $undrsb = 0;
                      $data[$key] += ['undrsb' => $undrsb];
                    } else {
                      $undrsb = ($undrsbl + $undrsd) / ($m3 + $k3);
                      $data[$key] += ['undrsb' => $undrsb];
                    }
                    if (($oversbl + $oversd) == 0) {
                      $oversb = 0;
                      $data[$key] += ['oversb' => $oversb];
                    } else {
                      $oversb = ($oversbl + $oversd) / ($m4 + $k4);
                      $data[$key] += ['oversb' => $oversb];
                    }
                    if (($kontsbl + $kontsd) == 0) {
                      $kontsb = 0;
                      $data[$key] += ['kontsb' => $kontsb];
                    } else {
                      $kontsb = ($kontsbl + $kontsd) / ($m5 + $k5);
                      $data[$key] += ['kontsb' => $kontsb];
                    }
                    if (($losesbl + $losesd) == 0) {
                      $losesb = 0;
                      $data[$key] += ['losesb' => $losesb];
                    } else {
                      $losesb = ($losesbl + $losesd) / ($m6 + $k6);
                      $data[$key] += ['losesb' => $losesb];
                    }
                    //-----------------------------------------------------------------								 
                    //ripeness

                  }
                  foreach ($data as $key => $row) {
                    if ($key == 0) {
                      $bb = '#96CBCB';
                      $tebal = 'strong';
                    } elseif ($pu == 'BGA' and ($row['nama_region'] == 'KALTENG' or $row['nama_region'] == 'KALBAR' or $row['nama_region'] == 'RIAU')) {
                      $bb = '#CFF';
                      $tebal = 'strong';
                    } elseif (substr($row['nama_region'], 0, 4) == 'Area' and ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU' or substr($pu, 0, 3) == 'REG')) {
                      $bb = '#FFC';
                      $tebal = 'strong';
                    } elseif (substr($row['nama_region'], 0, 3) == 'REG' and ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU' or substr($pu, 0, 3) == 'REG')) {
                      $bb = '#CFF';
                      $tebal = 'strong';
                    } elseif (substr($row['nama_region'], 0, 3) == 'REG' and substr($pu, 0, 3) == 'BGA') {
                      $bb = '#FFC';
                      $tebal = 'strong';
                    } elseif (substr($row['nama_region'], 0, 2) == 'Ar' and substr($pu, 0, 4) == 'Area') {
                      $bb = '#FFC';
                      $tebal = 'strong';
                    } elseif (strlen($row['nama_region']) == 4 and substr($pu, 0, 4) == 'Area') {
                      $bb = '#FFC';
                      $tebal = 'strong';
                    } else {
                      $bb = '#FFF';
                      $tebal = '';
                    }


                    if ($row['rpnshi'] > $rpns_poor1 and $row['rpnshi'] <= $rpns_poor2) {
                      $fph1 = '#FFF';
                      $wph1 = $merah;
                    } elseif ($row['rpnshi'] > $rpns_sati1 and $row['rpnshi'] <= $rpns_sati2) {
                      $fph1 = '#000';
                      $wph1 = $lime;
                    } elseif ($row['rpnshi'] > $rpns_fair1 and $row['rpnshi'] <= $rpns_fair2) {
                      $fph1 = '#000';
                      $wph1 = $kuning;
                    } elseif ($row['rpnshi'] > $rpns_good1 and $row['rpnshi'] <= $rpns_good2) {
                      $fph1 = '#000';
                      $wph1 = $hijau;
                    } else {
                      $fph1 = '#FFF';
                      $wph1 = '';
                    }
                    if ($row['rpnssd'] > $rpns_poor1 and $row['rpnssd'] <= $rpns_poor2) {
                      $fph2 = '#FFF';
                      $wph2 = $merah;
                    } elseif ($row['rpnssd'] > $rpns_sati1 and $row['rpnssd'] <= $rpns_sati2) {
                      $fph2 = '#000';
                      $wph2 = $lime;
                    } elseif ($row['rpnssd'] > $rpns_fair1 and $row['rpnssd'] <= $rpns_fair2) {
                      $fph2 = '#000';
                      $wph2 = $kuning;
                    } elseif ($row['rpnssd'] > $rpns_good1 and $row['rpnssd'] <= $rpns_good2) {
                      $fph2 = '#000';
                      $wph2 = $hijau;
                    } else {
                      $fph2 = '#FFF';
                      $wph2 = '';
                    }
                    if ($row['rpnssb'] > $rpns_poor1 and $row['rpnssb'] <= $rpns_poor2) {
                      $fph3 = '#FFF';
                      $wph3 = $merah;
                    } elseif ($row['rpnssb'] > $rpns_sati1 and $row['rpnssb'] <= $rpns_sati2) {
                      $fph3 = '#000';
                      $wph3 = $lime;
                    } elseif ($row['rpnssb'] > $rpns_fair1 and $row['rpnssb'] <= $rpns_fair2) {
                      $fph3 = '#000';
                      $wph3 = $kuning;
                    } elseif ($row['rpnssb'] > $rpns_good1 and $row['rpnssb'] <= $rpns_good2) {
                      $fph3 = '#000';
                      $wph3 = $hijau;
                    } else {
                      $fph3 = '#FFF';
                      $wph3 = '';
                    }
                    //kontaminasi
                    if ($row['konthi'] > $kont_poor1 and $row['konthi'] <= $kont_poor2) {
                      $fpi1 = '#FFF';
                      $wpi1 = $merah;
                    } elseif ($row['konthi'] > $kont_sati1 and $row['konthi'] <= $kont_sati2) {
                      $fpi1 = '#000';
                      $wpi1 = $lime;
                    } elseif ($row['konthi'] > $kont_fair1 and $row['konthi'] <= $kont_fair2) {
                      $fpi1 = '#000';
                      $wpi1 = $kuning;
                    } elseif ($row['konthi'] > $kont_good1 and $row['konthi'] <= $kont_good2) {
                      $fpi1 = '#000';
                      $wpi1 = $hijau;
                    } else {
                      $fpi1 = '#FFF';
                      $wpi1 = '';
                    }
                    if ($row['kontsd'] > $kont_poor1 and $row['kontsd'] <= $kont_poor2) {
                      $fpi2 = '#FFF';
                      $wpi2 = $merah;
                    } elseif ($row['kontsd'] > $kont_sati1 and $row['kontsd'] <= $kont_sati2) {
                      $fpi2 = '#000';
                      $wpi2 = $lime;
                    } elseif ($row['kontsd'] > $kont_fair1 and $row['kontsd'] <= $kont_fair2) {
                      $fpi2 = '#000';
                      $wpi2 = $kuning;
                    } elseif ($row['kontsd'] > $kont_good1 and $row['kontsd'] <= $kont_good2) {
                      $fpi2 = '#000';
                      $wpi2 = $hijau;
                    } else {
                      $fpi2 = '#FFF';
                      $wpi2 = '';
                    }
                    if ($row['kontsb'] > $kont_poor1 and $row['kontsb'] <= $kont_poor2) {
                      $fpi3 = '#FFF';
                      $wpi3 = $merah;
                    } elseif ($row['kontsb'] > $kont_sati1 and $row['kontsb'] <= $kont_sati2) {
                      $fpi3 = '#000';
                      $wpi3 = $lime;
                    } elseif ($row['kontsb'] > $kont_fair1 and $row['kontsb'] <= $kont_fair2) {
                      $fpi3 = '#000';
                      $wpi3 = $kuning;
                    } elseif ($row['kontsb'] > $kont_good1 and $row['kontsb'] <= $kont_good2) {
                      $fpi3 = '#000';
                      $wpi3 = $hijau;
                    } else {
                      $fpi3 = '#FFF';
                      $wpi3 = '';
                    }
                    //Berondolan
                    if ($row['losehi'] > $lose_poor1 and $row['losehi'] <= $lose_poor2) {
                      $fpj1 = '#FFF';
                      $wpj1 = $merah;
                    } elseif ($row['losehi'] > $lose_sati1 and $row['losehi'] <= $lose_sati2) {
                      $fpj1 = '#000';
                      $wpj1 = $lime;
                    } elseif ($row['losehi'] > $lose_fair1 and $row['losehi'] <= $lose_fair2) {
                      $fpj1 = '#000';
                      $wpj1 = $kuning;
                    } elseif ($row['losehi'] > $lose_good1 and $row['losehi'] <= $lose_good2) {
                      $fpj1 = '#000';
                      $wpj1 = $hijau;
                    } else {
                      $fpj1 = '#FFF';
                      $wpj1 = '';
                    }
                    if ($row['losesd'] > $lose_poor1 and $row['losesd'] <= $lose_poor2) {
                      $fpj2 = '#FFF';
                      $wpj2 = $merah;
                    } elseif ($row['losesd'] > $lose_sati1 and $row['losesd'] <= $lose_sati2) {
                      $fpj2 = '#000';
                      $wpj2 = $lime;
                    } elseif ($row['losesd'] > $lose_fair1 and $row['losesd'] <= $lose_fair2) {
                      $fpj2 = '#000';
                      $wpj2 = $kuning;
                    } elseif ($row['losesd'] > $lose_good1 and $row['losesd'] <= $lose_good2) {
                      $fpj2 = '#000';
                      $wpj2 = $hijau;
                    } else {
                      $fpj2 = '#FFF';
                      $wpj2 = '';
                    }
                    if ($row['losesb'] > $lose_poor1 and $row['losesb'] <= $lose_poor2) {
                      $fpj3 = '#FFF';
                      $wpj3 = $merah;
                    } elseif ($row['losesb'] > $lose_sati1 and $row['losesb'] <= $lose_sati2) {
                      $fpj3 = '#000';
                      $wpj3 = $lime;
                    } elseif ($row['losesb'] > $lose_fair1 and $row['losesb'] <= $lose_fair2) {
                      $fpj3 = '#000';
                      $wpj3 = $kuning;
                    } elseif ($row['losesb'] > $lose_good1 and $row['losesb'] <= $lose_good2) {
                      $fpj3 = '#000';
                      $wpj3 = $hijau;
                    } else {
                      $fpj3 = '#FFF';
                      $wpj3 = '';
                    }
                    //Unripe
                    if ($row['unrphi'] > $unrp_poor1 and $row['unrphi'] <= $unrp_poor2) {
                      $fpk1 = '#FFF';
                      $wpk1 = $merah;
                    } elseif ($row['unrphi'] > $unrp_sati1 and $row['unrphi'] <= $unrp_sati2) {
                      $fpk1 = '#000';
                      $wpk1 = $lime;
                    } elseif ($row['unrphi'] > $unrp_fair1 and $row['unrphi'] <= $unrp_fair2) {
                      $fpk1 = '#000';
                      $wpk1 = $kuning;
                    } elseif ($row['unrphi'] > $unrp_good1 and $row['unrphi'] <= $unrp_good2) {
                      $fpk1 = '#000';
                      $wpk1 = $hijau;
                    } else {
                      $fpk1 = '#FFF';
                      $wpk1 = '';
                    }
                    if ($row['unrpsd'] > $unrp_poor1 and $row['unrpsd'] <= $unrp_poor2) {
                      $fpk2 = '#FFF';
                      $wpk2 = $merah;
                    } elseif ($row['unrpsd'] > $unrp_sati1 and $row['unrpsd'] <= $unrp_sati2) {
                      $fpk2 = '#000';
                      $wpk2 = $lime;
                    } elseif ($row['unrpsd'] > $unrp_fair1 and $row['unrpsd'] <= $unrp_fair2) {
                      $fpk2 = '#000';
                      $wpk2 = $kuning;
                    } elseif ($row['unrpsd'] > $unrp_good1 and $row['unrpsd'] <= $unrp_good2) {
                      $fpk2 = '#000';
                      $wpk2 = $hijau;
                    } else {
                      $fpk2 = '#FFF';
                      $wpk2 = '';
                    }
                    if ($row['unrpsb'] > $unrp_poor1 and $row['unrpsb'] <= $unrp_poor2) {
                      $fpk3 = '#FFF';
                      $wpk3 = $merah;
                    } elseif ($row['unrpsb'] > $unrp_sati1 and $row['unrpsb'] <= $unrp_sati2) {
                      $fpk3 = '#000';
                      $wpk3 = $lime;
                    } elseif ($row['unrpsb'] > $unrp_fair1 and $row['unrpsb'] <= $unrp_fair2) {
                      $fpk3 = '#000';
                      $wpk3 = $kuning;
                    } elseif ($row['unrpsb'] > $unrp_good1 and $row['unrpsb'] <= $unrp_good2) {
                      $fpk3 = '#000';
                      $wpk3 = $hijau;
                    } else {
                      $fpk3 = '#FFF';
                      $wpk3 = '';
                    }
                    //Underipe
                    if ($row['undrhi']  > $undr_poor1 and $row['undrhi'] <= $undr_poor2) {
                      $fpl1 = '#FFF';
                      $wpl1 = $merah;
                    } elseif ($row['undrhi'] > $undr_sati1 and $row['undrhi'] <= $undr_sati2) {
                      $fpl1 = '#000';
                      $wpl1 = $lime;
                    } elseif ($row['undrhi'] > $undr_fair1 and $row['undrhi'] <= $undr_fair2) {
                      $fpl1 = '#000';
                      $wpl1 = $kuning;
                    } elseif ($row['undrhi'] > $undr_good1 and $row['undrhi'] <= $undr_good2) {
                      $fpl1 = '#000';
                      $wpl1 = $hijau;
                    } else {
                      $fpl1 = '#FFF';
                      $wpl1 = '';
                    }
                    if ($row['undrsd']  > $undr_poor1 and $row['undrsd']  <= $undr_poor2) {
                      $fpl2 = '#FFF';
                      $wpl2 = $merah;
                    } elseif ($row['undrsd']  > $undr_sati1 and $row['undrsd']  <= $undr_sati2) {
                      $fpl2 = '#000';
                      $wpl2 = $lime;
                    } elseif ($row['undrsd']  > $undr_fair1 and $row['undrsd']  <= $undr_fair2) {
                      $fpl2 = '#000';
                      $wpl2 = $kuning;
                    } elseif ($row['undrsd']  > $undr_good1 and $row['undrsd']  <= $undr_good2) {
                      $fpl2 = '#000';
                      $wpl2 = $hijau;
                    } else {
                      $fpl2 = '#FFF';
                      $wpl2 = '';
                    }
                    if ($row['undrsb'] > $undr_poor1 and $row['undrsb']  <= $undr_poor2) {
                      $fpl3 = '#FFF';
                      $wpl3 = $merah;
                    } elseif ($row['undrsb']  > $undr_sati1 and $row['undrsb']  <= $undr_sati2) {
                      $fpl3 = '#000';
                      $wpl3 = $lime;
                    } elseif ($row['undrsb']  > $undr_fair1 and $row['undrsb']  <= $undr_fair2) {
                      $fpl3 = '#000';
                      $wpl3 = $kuning;
                    } elseif ($row['undrsb']  > $undr_good1 and $row['undrsb']  <= $undr_good2) {
                      $fpl3 = '#000';
                      $wpl3 = $hijau;
                    } else {
                      $fpl3 = '#FFF';
                      $wpl3 = '';
                    }
                    //Overipe
                    if ($row['overhi']  > $over_poor1 and $row['overhi'] <= $over_poor2) {
                      $fpm1 = '#FFF';
                      $wpm1 = $merah;
                    } elseif ($row['overhi'] > $over_sati1 and $row['overhi'] <= $over_sati2) {
                      $fpm1 = '#000';
                      $wpm1 = $lime;
                    } elseif ($row['overhi'] > $over_fair1 and $row['overhi'] <= $over_fair2) {
                      $fpm1 = '#000';
                      $wpm1 = $kuning;
                    } elseif ($row['overhi'] > $over_good1 and $row['overhi'] <= $over_good2) {
                      $fpm1 = '#000';
                      $wpm1 = $hijau;
                    } else {
                      $fpm1 = '#FFF';
                      $wpm1 = '';
                    }
                    if ($row['oversd'] > $over_poor1 and $row['oversd']  <= $over_poor2) {
                      $fpm2 = '#FFF';
                      $wpm2 = $merah;
                    } elseif ($row['oversd']  > $over_sati1 and $row['oversd']  <= $over_sati2) {
                      $fpm2 = '#000';
                      $wpm2 = $lime;
                    } elseif ($row['oversd']  > $over_fair1 and $row['oversd']  <= $over_fair2) {
                      $fpm2 = '#000';
                      $wpm2 = $kuning;
                    } elseif ($row['oversd']  > $over_good1 and $row['oversd']  <= $over_good2) {
                      $fpm2 = '#000';
                      $wpm2 = $hijau;
                    } else {
                      $fpm2 = '#FFF';
                      $wpm2 = '';
                    }
                    if ($row['oversb'] > $over_poor1 and $row['oversb'] <= $over_poor2) {
                      $fpm3 = '#FFF';
                      $wpm3 = $merah;
                    } elseif ($row['oversb'] > $over_sati1 and $row['oversb'] <= $over_sati2) {
                      $fpm3 = '#000';
                      $wpm3 = $lime;
                    } elseif ($row['oversb'] > $over_fair1 and $row['oversb'] <= $over_fair2) {
                      $fpm3 = '#000';
                      $wpm3 = $kuning;
                    } elseif ($row['oversb'] > $over_good1 and $row['oversb'] <= $over_good2) {
                      $fpm3 = '#000';
                      $wpm3 = $hijau;
                    } else {
                      $fpm3 = '#FFF';
                      $wpm3 = '';
                    }
                  ?>
                    <tr class="<?= $tebal ?>" style="border: 1px solid black">
                      <td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?= $bb ?>">
                        <span ondblclick="window.location='tbl_mb_ripeness?pu=<?= $region ?>&pi=<?= $pi ?>&pl=<?= $pl ?>'" style="color:blue;cursor:pointer" title="Double Click"><?= uk($row['nama_region']); ?></span>
                      </td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>;background:<?= $wph1 ?>;color:<?= $fph1 ?>">
                        <?php if ($row['rpnshi'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['rpnshi'], 2);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>; background:<?php echo $wph2 ?>;color:<?php echo $fph2 ?>">
                        <?php if ($row['rpnssd'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['rpnssd'], 2);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wph3 ?>;color:<?php echo $fph3 ?>">
                        <?php if ($row['rpnssb'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['rpnssb'], 2);
                        } ?></td>

                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpk1 ?>;color:<?php echo $fpk1 ?>">
                        <?php if ($row['unrphi'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['unrphi'], 2);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpk2 ?>;color:<?php echo $fpk2 ?>">
                        <?php if ($row['unrpsd']  == 0) {
                          echo '';
                        } else {
                          echo number_format($row['unrpsd'], 2);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpk3 ?>;color:<?php echo $fpk3 ?>">
                        <?php if ($row['unrpsb'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['unrpsb'], 2);
                        } ?></td>

                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpl1 ?>;color:<?php echo $fpl1 ?>">
                        <?php if ($row['undrhi'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['undrhi'], 2);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpl2 ?>;color:<?php echo $fpl2 ?>">
                        <?php if ($row['undrsd'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['undrsd'], 2);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpl3 ?>;color:<?php echo $fpl3 ?>">
                        <?php if ($row['undrsb'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['undrsb'], 2);
                        } ?></td>

                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpm1 ?>;color:<?php echo $fpm1 ?>">
                        <?php if ($row['overhi'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['overhi'], 2);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpm2 ?>;color:<?php echo $fpm2 ?>">
                        <?php if ($row['oversd'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['oversd'], 2);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpm3 ?>;color:<?php echo $fpm3 ?>">
                        <?php if ($row['oversb'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['oversb'], 2);
                        } ?></td>

                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpj1 ?>;color:<?php echo $fpj1 ?>">
                        <?php if ($row['losehi'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['losehi'], 2);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpj2 ?>;color:<?php echo $fpj2 ?>">
                        <?php if ($row['losesd'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['losesd'], 2);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpj3 ?>;color:<?php echo $fpj3 ?>">
                        <?php if ($row['losesb'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['losesb'], 2);
                        } ?></td>

                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpi1 ?>;color:<?php echo $fpi1 ?>">
                        <?php if ($row['konthi'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['konthi'], 2);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpi2 ?>;color:<?php echo $fpi2 ?>">
                        <?php if ($row['kontsd'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['kontsd'], 2);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;background:<?php echo $wpi3 ?>;color:<?php echo $fpi3 ?>">
                        <?php if ($row['kontsb'] == 0) {
                          echo '';
                        } else {
                          echo number_format($row['kontsb'], 2);
                        } ?></td>

                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script type="text/javascript">
    //---------------------------------------------------
    $(document).ready(function() {
      $('#download').click(function() {
        f = document.getElementById('export').value;
        if (f == '') {
          document.getElementById('export').focus();
        } else {
          var url = "../Excel/excel_tbl_mb_resume?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>&ep=" + f;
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
        fixedColumns: true,
        fixedColumns: {
          left: 1
        },
        fixedHeader: {
          header: true,
          footer: true
        }
      });
      //=================================================	
      var table = $('.content-table').DataTable({
        scrollY: '70vh',
        scrollCollapse: true,
        scrollX: true,
        bSort: false,
        //  autoWidth: false,

        columnDefs: [{
          targets: [0, 1],
          width: '100px'
        }, ],
        initComplete: function() {
          this.api().columns().every(function() {
            var that = this;
            $('input', this.footer()).on('keyup change clear', function() {
              if (that.search() !== this.value) {
                that
                  .search(this.value)
                  .draw();
              }
            });
          });
        }
      });

      $('a.toggle-vis').on('click', function(e) {
        e.preventDefault();
        var column = table.column($(this).attr('data-column'));
        column.visible(!column.visible());
      });
      //--------------------------------------------------------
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
    $("#pu").select2();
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
          $("#pl").datepicker("setDate", date2);
        }
      });
      $("#pl").datepicker({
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
    });
  </script>