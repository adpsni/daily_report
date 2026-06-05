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
                    $rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='REGION' order by bg ");
                  } elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
                    $rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok ");
                  } elseif (substr($pu, 0, 3) == 'REG') {
                    $rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
                  } elseif (substr($pu, 0, 4) == 'Area') {
                    $rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (ar='$pu' and em='ESTATE') or (ar='$pu' and em='DIVISI' and kkr='AKTIF') order by ar ");
                  } elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
                    $rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");
                  }

                  while ($tp = mysqli_fetch_array($rg)) {
                    $region = $tp['nama_region'];
                    $no++;

                    $dhi = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='RPNS' THEN $ptg1 ELSE 0 END) AS rpnshi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='KONT' THEN $ptg1 ELSE 0 END) AS konthi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='LOSE' THEN $ptg1 ELSE 0 END) AS losehi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='UNRP' THEN $ptg1 ELSE 0 END) AS unrphi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='UNDR' THEN $ptg1 ELSE 0 END) AS undrhi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='OVER' THEN $ptg1 ELSE 0 END) AS overhi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='RPNS' THEN $tsdhi ELSE 0 END) AS rpnsshi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='KONT' THEN $tsdhi ELSE 0 END) AS kontshi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='LOSE' THEN $tsdhi ELSE 0 END) AS loseshi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='UNRP' THEN $tsdhi ELSE 0 END) AS unrpshi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='UNDR' THEN $tsdhi ELSE 0 END) AS undrshi,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='OVER' THEN $tsdhi ELSE 0 END) AS overshi					
                                     FROM db_mutubuah  ");

                    while ($y = mysqli_fetch_array($dhi)) {
                      $rpnshi = $y['rpnshi'];
                      $unrphi = $y['unrphi'];
                      $undrhi = $y['undrhi'];
                      $overhi = $y['overhi'];
                      $konthi = $y['konthi'];
                      $losehi = $y['losehi'];
                      $rpnsshi = $y['rpnsshi'];
                      $unrpshi = $y['unrpshi'];
                      $undrshi = $y['undrshi'];
                      $overshi = $y['overshi'];
                      $kontshi = $y['kontshi'];
                      $loseshi = $y['loseshi'];
                    }

                    $mbl = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='RPNS' THEN $sbl ELSE 0 END) AS rpnsb,
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='UNRP' THEN $sbl ELSE 0 END) AS unrpb,
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='UNDR' THEN $sbl ELSE 0 END) AS undrb,
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='OVER' THEN $sbl ELSE 0 END) AS overb,
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='KONT' THEN $sbl ELSE 0 END) AS kontb,
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='LOSE' THEN $sbl ELSE 0 END) AS loseb					
                                     FROM db_mutubuah_bln  ");
                    while ($y2 = mysqli_fetch_array($mbl)) {
                      $rpnssbl = $y2['rpnsb'];
                      $unrpsbl = $y2['unrpb'];
                      $undrsbl = $y2['undrb'];
                      $oversbl = $y2['overb'];
                      $kontsbl = $y2['kontb'];
                      $losesbl = $y2['loseb'];
                    }

                    $j1 = $j2 = $j3 = $j4 = $j5 = $j6 = 0;
                    for ($ns = 1; $ns <= $w0; $ns++) {
                      $tgl = 'tgl' . $ns;
                      $bfr0 = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='RPNS' THEN $tgl ELSE 0 END) AS rpnstg,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='UNRP' THEN $tgl ELSE 0 END) AS unrptg,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='UNDR' THEN $tgl ELSE 0 END) AS undrtg,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='OVER' THEN $tgl ELSE 0 END) AS overtg,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='KONT' THEN $tgl ELSE 0 END) AS konttg,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and estate='$region' and ket='Aktual' and id_detail='LOSE' THEN $tgl ELSE 0 END) AS losetg					
                                     FROM db_mutubuah  ");
                      while ($r = mysqli_fetch_array($bfr0)) {
                        if ($r['rpnstg'] == 0) {
                          $j1 = $j1;
                        } else {
                          $j1++;
                        }
                        if ($r['unrptg'] == 0) {
                          $j2 = $j2;
                        } else {
                          $j2++;
                        }
                        if ($r['undrtg'] == 0) {
                          $j3 = $j3;
                        } else {
                          $j3++;
                        }
                        if ($r['overtg'] == 0) {
                          $j4 = $j4;
                        } else {
                          $j4++;
                        }
                        if ($r['konttg'] == 0) {
                          $j5 = $j5;
                        } else {
                          $j5++;
                        }
                        if ($r['losetg'] == 0) {
                          $j6 = $j6;
                        } else {
                          $j6++;
                        }
                      }
                    }
                    if ($rpnsshi == 0) {
                      $rpnssd = 0;
                    } else {
                      $rpnssd = $rpnsshi / $j1;
                    }
                    if ($unrpshi == 0) {
                      $unrpsd = 0;
                    } else {
                      $unrpsd = $unrpshi / $j2;
                    }
                    if ($undrshi == 0) {
                      $undrsd = 0;
                    } else {
                      $undrsd = $undrshi / $j3;
                    }
                    if ($overshi == 0) {
                      $oversd = 0;
                    } else {
                      $oversd = $overshi / $j4;
                    }
                    if ($kontshi == 0) {
                      $kontsd = 0;
                    } else {
                      $kontsd = $kontshi / $j5;
                    }
                    if ($loseshi == 0) {
                      $losesd = 0;
                    } else {
                      $losesd = $loseshi / $j6;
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
                      $rf = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='RPNS' THEN $blnsbl ELSE 0 END) AS rpnsbb,
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='UNRP' THEN $blnsbl ELSE 0 END) AS unrpbb,
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='UNDR' THEN $blnsbl ELSE 0 END) AS undrbb,
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='OVER' THEN $blnsbl ELSE 0 END) AS overbb,
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='KONT' THEN $blnsbl ELSE 0 END) AS kontbb,
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='LOSE' THEN $blnsbl ELSE 0 END) AS losebb					
                                     FROM db_mutubuah_bln  ");
                      while ($r1 = mysqli_fetch_array($rf)) {
                        if ($r1['rpnsbb'] == 0) {
                          $k1 = $k1;
                        } else {
                          $k1++;
                        }
                        if ($r1['unrpbb'] == 0) {
                          $k2 = $k2;
                        } else {
                          $k2++;
                        }
                        if ($r1['undrbb'] == 0) {
                          $k3 = $k3;
                        } else {
                          $k3++;
                        }
                        if ($r1['overbb'] == 0) {
                          $k4 = $k4;
                        } else {
                          $k4++;
                        }
                        if ($r1['kontbb'] == 0) {
                          $k5 = $k5;
                        } else {
                          $k5++;
                        }
                        if ($r1['losebb'] == 0) {
                          $k6 = $k6;
                        } else {
                          $k6++;
                        }
                      }
                    }

                    if (($rpnssbl + $rpnssd) == 0) {
                      $rpnssb = 0;
                    } else {
                      $rpnssb = ($rpnssbl + $rpnssd) / ($m1 + $k1);
                    }
                    if (($unrpsbl + $unrpsd) == 0) {
                      $unrpsb = 0;
                    } else {
                      $unrpsb = ($unrpsbl + $unrpsd) / ($m2 + $k2);
                    }
                    if (($undrsbl + $undrsd) == 0) {
                      $undrsb = 0;
                    } else {
                      $undrsb = ($undrsbl + $undrsd) / ($m3 + $k3);
                    }
                    if (($oversbl + $oversd) == 0) {
                      $oversb = 0;
                    } else {
                      $oversb = ($oversbl + $oversd) / ($m4 + $k4);
                    }
                    if (($kontsbl + $kontsd) == 0) {
                      $kontsb = 0;
                    } else {
                      $kontsb = ($kontsbl + $kontsd) / ($m5 + $k5);
                    }
                    if (($losesbl + $losesd) == 0) {
                      $losesb = 0;
                    } else {
                      $losesb = ($losesbl + $losesd) / ($m6 + $k6);
                    }
                    //-----------------------------------------------------------------								 
                    //ripeness
                    if ($rpnshi > $rpns_poor1 and $rpnshi <= $rpns_poor2) {
                      $fph1 = '#FFF';
                      $wph1 = $merah;
                    } elseif ($rpnshi > $rpns_sati1 and $rpnshi <= $rpns_sati2) {
                      $fph1 = '#000';
                      $wph1 = $lime;
                    } elseif ($rpnshi > $rpns_fair1 and $rpnshi <= $rpns_fair2) {
                      $fph1 = '#000';
                      $wph1 = $kuning;
                    } elseif ($rpnshi > $rpns_good1 and $rpnshi <= $rpns_good2) {
                      $fph1 = '#000';
                      $wph1 = $hijau;
                    } else {
                      $fph1 = '#FFF';
                      $wph1 = '';
                    }
                    if ($rpnssd > $rpns_poor1 and $rpnssd <= $rpns_poor2) {
                      $fph2 = '#FFF';
                      $wph2 = $merah;
                    } elseif ($rpnssd > $rpns_sati1 and $rpnssd <= $rpns_sati2) {
                      $fph2 = '#000';
                      $wph2 = $lime;
                    } elseif ($rpnssd > $rpns_fair1 and $rpnssd <= $rpns_fair2) {
                      $fph2 = '#000';
                      $wph2 = $kuning;
                    } elseif ($rpnssd > $rpns_good1 and $rpnssd <= $rpns_good2) {
                      $fph2 = '#000';
                      $wph2 = $hijau;
                    } else {
                      $fph2 = '#FFF';
                      $wph2 = '';
                    }
                    if ($rpnssb > $rpns_poor1 and $rpnssb <= $rpns_poor2) {
                      $fph3 = '#FFF';
                      $wph3 = $merah;
                    } elseif ($rpnssb > $rpns_sati1 and $rpnssb <= $rpns_sati2) {
                      $fph3 = '#000';
                      $wph3 = $lime;
                    } elseif ($rpnssb > $rpns_fair1 and $rpnssb <= $rpns_fair2) {
                      $fph3 = '#000';
                      $wph3 = $kuning;
                    } elseif ($rpnssb > $rpns_good1 and $rpnssb <= $rpns_good2) {
                      $fph3 = '#000';
                      $wph3 = $hijau;
                    } else {
                      $fph3 = '#FFF';
                      $wph3 = '';
                    }
                    //kontaminasi
                    if ($konthi > $kont_poor1 and $konthi <= $kont_poor2) {
                      $fpi1 = '#FFF';
                      $wpi1 = $merah;
                    } elseif ($konthi > $kont_sati1 and $konthi <= $kont_sati2) {
                      $fpi1 = '#000';
                      $wpi1 = $lime;
                    } elseif ($konthi > $kont_fair1 and $konthi <= $kont_fair2) {
                      $fpi1 = '#000';
                      $wpi1 = $kuning;
                    } elseif ($konthi > $kont_good1 and $konthi <= $kont_good2) {
                      $fpi1 = '#000';
                      $wpi1 = $hijau;
                    } else {
                      $fpi1 = '#FFF';
                      $wpi1 = '';
                    }
                    if ($kontsd > $kont_poor1 and $kontsd <= $kont_poor2) {
                      $fpi2 = '#FFF';
                      $wpi2 = $merah;
                    } elseif ($kontsd > $kont_sati1 and $kontsd <= $kont_sati2) {
                      $fpi2 = '#000';
                      $wpi2 = $lime;
                    } elseif ($kontsd > $kont_fair1 and $kontsd <= $kont_fair2) {
                      $fpi2 = '#000';
                      $wpi2 = $kuning;
                    } elseif ($kontsd > $kont_good1 and $kontsd <= $kont_good2) {
                      $fpi2 = '#000';
                      $wpi2 = $hijau;
                    } else {
                      $fpi2 = '#FFF';
                      $wpi2 = '';
                    }
                    if ($kontsb > $kont_poor1 and $kontsb <= $kont_poor2) {
                      $fpi3 = '#FFF';
                      $wpi3 = $merah;
                    } elseif ($kontsb > $kont_sati1 and $kontsb <= $kont_sati2) {
                      $fpi3 = '#000';
                      $wpi3 = $lime;
                    } elseif ($kontsb > $kont_fair1 and $kontsb <= $kont_fair2) {
                      $fpi3 = '#000';
                      $wpi3 = $kuning;
                    } elseif ($kontsb > $kont_good1 and $kontsb <= $kont_good2) {
                      $fpi3 = '#000';
                      $wpi3 = $hijau;
                    } else {
                      $fpi3 = '#FFF';
                      $wpi3 = '';
                    }
                    //Berondolan
                    if ($losehi > $lose_poor1 and $losehi <= $lose_poor2) {
                      $fpj1 = '#FFF';
                      $wpj1 = $merah;
                    } elseif ($losehi > $lose_sati1 and $losehi <= $lose_sati2) {
                      $fpj1 = '#000';
                      $wpj1 = $lime;
                    } elseif ($losehi > $lose_fair1 and $losehi <= $lose_fair2) {
                      $fpj1 = '#000';
                      $wpj1 = $kuning;
                    } elseif ($losehi > $lose_good1 and $losehi <= $lose_good2) {
                      $fpj1 = '#000';
                      $wpj1 = $hijau;
                    } else {
                      $fpj1 = '#FFF';
                      $wpj1 = '';
                    }
                    if ($losesd > $lose_poor1 and $losesd <= $lose_poor2) {
                      $fpj2 = '#FFF';
                      $wpj2 = $merah;
                    } elseif ($losesd > $lose_sati1 and $losesd <= $lose_sati2) {
                      $fpj2 = '#000';
                      $wpj2 = $lime;
                    } elseif ($losesd > $lose_fair1 and $losesd <= $lose_fair2) {
                      $fpj2 = '#000';
                      $wpj2 = $kuning;
                    } elseif ($losesd > $lose_good1 and $losesd <= $lose_good2) {
                      $fpj2 = '#000';
                      $wpj2 = $hijau;
                    } else {
                      $fpj2 = '#FFF';
                      $wpj2 = '';
                    }
                    if ($losesb > $lose_poor1 and $losesb <= $lose_poor2) {
                      $fpj3 = '#FFF';
                      $wpj3 = $merah;
                    } elseif ($losesb > $lose_sati1 and $losesb <= $lose_sati2) {
                      $fpj3 = '#000';
                      $wpj3 = $lime;
                    } elseif ($losesb > $lose_fair1 and $losesb <= $lose_fair2) {
                      $fpj3 = '#000';
                      $wpj3 = $kuning;
                    } elseif ($losesb > $lose_good1 and $losesb <= $lose_good2) {
                      $fpj3 = '#000';
                      $wpj3 = $hijau;
                    } else {
                      $fpj3 = '#FFF';
                      $wpj3 = '';
                    }
                    //Unripe
                    if ($unrphi > $unrp_poor1 and $unrphi <= $unrp_poor2) {
                      $fpk1 = '#FFF';
                      $wpk1 = $merah;
                    } elseif ($unrphi > $unrp_sati1 and $unrphi <= $unrp_sati2) {
                      $fpk1 = '#000';
                      $wpk1 = $lime;
                    } elseif ($unrphi > $unrp_fair1 and $unrphi <= $unrp_fair2) {
                      $fpk1 = '#000';
                      $wpk1 = $kuning;
                    } elseif ($unrphi > $unrp_good1 and $unrphi <= $unrp_good2) {
                      $fpk1 = '#000';
                      $wpk1 = $hijau;
                    } else {
                      $fpk1 = '#FFF';
                      $wpk1 = '';
                    }
                    if ($unrpsd > $unrp_poor1 and $unrpsd <= $unrp_poor2) {
                      $fpk2 = '#FFF';
                      $wpk2 = $merah;
                    } elseif ($unrpsd > $unrp_sati1 and $unrpsd <= $unrp_sati2) {
                      $fpk2 = '#000';
                      $wpk2 = $lime;
                    } elseif ($unrpsd > $unrp_fair1 and $unrpsd <= $unrp_fair2) {
                      $fpk2 = '#000';
                      $wpk2 = $kuning;
                    } elseif ($unrpsd > $unrp_good1 and $unrpsd <= $unrp_good2) {
                      $fpk2 = '#000';
                      $wpk2 = $hijau;
                    } else {
                      $fpk2 = '#FFF';
                      $wpk2 = '';
                    }
                    if ($unrpsb > $unrp_poor1 and $unrpsb <= $unrp_poor2) {
                      $fpk3 = '#FFF';
                      $wpk3 = $merah;
                    } elseif ($unrpsb > $unrp_sati1 and $unrpsb <= $unrp_sati2) {
                      $fpk3 = '#000';
                      $wpk3 = $lime;
                    } elseif ($unrpsb > $unrp_fair1 and $unrpsb <= $unrp_fair2) {
                      $fpk3 = '#000';
                      $wpk3 = $kuning;
                    } elseif ($unrpsb > $unrp_good1 and $unrpsb <= $unrp_good2) {
                      $fpk3 = '#000';
                      $wpk3 = $hijau;
                    } else {
                      $fpk3 = '#FFF';
                      $wpk3 = '';
                    }
                    //Underipe
                    if ($undrhi > $undr_poor1 and $undrhi <= $undr_poor2) {
                      $fpl1 = '#FFF';
                      $wpl1 = $merah;
                    } elseif ($undrhi > $undr_sati1 and $undrhi <= $undr_sati2) {
                      $fpl1 = '#000';
                      $wpl1 = $lime;
                    } elseif ($undrhi > $undr_fair1 and $undrhi <= $undr_fair2) {
                      $fpl1 = '#000';
                      $wpl1 = $kuning;
                    } elseif ($undrhi > $undr_good1 and $undrhi <= $undr_good2) {
                      $fpl1 = '#000';
                      $wpl1 = $hijau;
                    } else {
                      $fpl1 = '#FFF';
                      $wpl1 = '';
                    }
                    if ($undrsd > $undr_poor1 and $undrsd <= $undr_poor2) {
                      $fpl2 = '#FFF';
                      $wpl2 = $merah;
                    } elseif ($undrsd > $undr_sati1 and $undrsd <= $undr_sati2) {
                      $fpl2 = '#000';
                      $wpl2 = $lime;
                    } elseif ($undrsd > $undr_fair1 and $undrsd <= $undr_fair2) {
                      $fpl2 = '#000';
                      $wpl2 = $kuning;
                    } elseif ($undrsd > $undr_good1 and $undrsd <= $undr_good2) {
                      $fpl2 = '#000';
                      $wpl2 = $hijau;
                    } else {
                      $fpl2 = '#FFF';
                      $wpl2 = '';
                    }
                    if ($undrsb > $undr_poor1 and $undrsb <= $undr_poor2) {
                      $fpl3 = '#FFF';
                      $wpl3 = $merah;
                    } elseif ($undrsb > $undr_sati1 and $undrsb <= $undr_sati2) {
                      $fpl3 = '#000';
                      $wpl3 = $lime;
                    } elseif ($undrsb > $undr_fair1 and $undrsb <= $undr_fair2) {
                      $fpl3 = '#000';
                      $wpl3 = $kuning;
                    } elseif ($undrsb > $undr_good1 and $undrsb <= $undr_good2) {
                      $fpl3 = '#000';
                      $wpl3 = $hijau;
                    } else {
                      $fpl3 = '#FFF';
                      $wpl3 = '';
                    }
                    //Overipe
                    if ($overhi > $over_poor1 and $overhi <= $over_poor2) {
                      $fpm1 = '#FFF';
                      $wpm1 = $merah;
                    } elseif ($overhi > $over_sati1 and $overhi <= $over_sati2) {
                      $fpm1 = '#000';
                      $wpm1 = $lime;
                    } elseif ($overhi > $over_fair1 and $overhi <= $over_fair2) {
                      $fpm1 = '#000';
                      $wpm1 = $kuning;
                    } elseif ($overhi > $over_good1 and $overhi <= $over_good2) {
                      $fpm1 = '#000';
                      $wpm1 = $hijau;
                    } else {
                      $fpm1 = '#FFF';
                      $wpm1 = '';
                    }
                    if ($oversd > $over_poor1 and $oversd <= $over_poor2) {
                      $fpm2 = '#FFF';
                      $wpm2 = $merah;
                    } elseif ($oversd > $over_sati1 and $oversd <= $over_sati2) {
                      $fpm2 = '#000';
                      $wpm2 = $lime;
                    } elseif ($oversd > $over_fair1 and $oversd <= $over_fair2) {
                      $fpm2 = '#000';
                      $wpm2 = $kuning;
                    } elseif ($oversd > $over_good1 and $oversd <= $over_good2) {
                      $fpm2 = '#000';
                      $wpm2 = $hijau;
                    } else {
                      $fpm2 = '#FFF';
                      $wpm2 = '';
                    }
                    if ($oversb > $over_poor1 and $oversb <= $over_poor2) {
                      $fpm3 = '#FFF';
                      $wpm3 = $merah;
                    } elseif ($oversb > $over_sati1 and $oversb <= $over_sati2) {
                      $fpm3 = '#000';
                      $wpm3 = $lime;
                    } elseif ($oversb > $over_fair1 and $oversb <= $over_fair2) {
                      $fpm3 = '#000';
                      $wpm3 = $kuning;
                    } elseif ($oversb > $over_good1 and $oversb <= $over_good2) {
                      $fpm3 = '#000';
                      $wpm3 = $hijau;
                    } else {
                      $fpm3 = '#FFF';
                      $wpm3 = '';
                    }

                    if ($no == 1) {
                      $bb = '#96CBCB';
                      $tebal = 'strong';
                    } elseif ($pu == 'BGA' and ($region == 'KALTENG' or $region == 'KALBAR' or $region == 'RIAU')) {
                      $bb = '#CFF';
                      $tebal = 'strong';
                    } elseif (substr($region, 0, 4) == 'Area' and ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU' or substr($pu, 0, 3) == 'REG')) {
                      $bb = '#FFC';
                      $tebal = 'strong';
                    } elseif (substr($region, 0, 3) == 'REG' and ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU' or substr($pu, 0, 3) == 'REG')) {
                      $bb = '#CFF';
                      $tebal = 'strong';
                    } elseif (substr($region, 0, 3) == 'REG' and substr($pu, 0, 3) == 'BGA') {
                      $bb = '#FFC';
                      $tebal = 'strong';
                    } elseif (substr($region, 0, 2) == 'Ar' and substr($pu, 0, 4) == 'Area') {
                      $bb = '#FFC';
                      $tebal = 'strong';
                    } elseif (strlen($region) == 4 and substr($pu, 0, 4) == 'Area') {
                      $bb = '#FFC';
                      $tebal = 'strong';
                    } else {
                      $bb = '#FFF';
                      $tebal = '';
                    }
                  ?>
                    <tr class="<?php echo $tebal ?>" style="border: 1px solid black">
                      <td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">
                        <span ondblclick="window.location='tbl_mb_ripeness?pu=<?php echo $region ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>'" style="color:blue;cursor:pointer" title="Double Click"><?php echo uk($region); ?></span>
                      </td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wph1 ?>;color:<?php echo $fph1 ?>"><?php if ($rpnshi == 0) {
                                                            echo '';
                                                          } else {
                                                            echo number_format($rpnshi, 2);
                                                          } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wph2 ?>;color:<?php echo $fph2 ?>"><?php if ($rpnssd == 0) {
                                                            echo '';
                                                          } else {
                                                            echo number_format($rpnssd, 2);
                                                          } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wph3 ?>;color:<?php echo $fph3 ?>"><?php if ($rpnssb == 0) {
                                                            echo '';
                                                          } else {
                                                            echo number_format($rpnssb, 2);
                                                          } ?></td>

                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpk1 ?>;color:<?php echo $fpk1 ?>"><?php if ($unrphi == 0) {
                                                            echo '';
                                                          } else {
                                                            echo number_format($unrphi, 2);
                                                          } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpk2 ?>;color:<?php echo $fpk2 ?>"><?php if ($unrpsd == 0) {
                                                            echo '';
                                                          } else {
                                                            echo number_format($unrpsd, 2);
                                                          } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpk3 ?>;color:<?php echo $fpk3 ?>"><?php if ($unrpsb == 0) {
                                                            echo '';
                                                          } else {
                                                            echo number_format($unrpsb, 2);
                                                          } ?></td>

                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpl1 ?>;color:<?php echo $fpl1 ?>"><?php if ($undrhi == 0) {
                                                            echo '';
                                                          } else {
                                                            echo number_format($undrhi, 2);
                                                          } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpl2 ?>;color:<?php echo $fpl2 ?>"><?php if ($undrsd == 0) {
                                                            echo '';
                                                          } else {
                                                            echo number_format($undrsd, 2);
                                                          } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpl3 ?>;color:<?php echo $fpl3 ?>"><?php if ($undrsb == 0) {
                                                            echo '';
                                                          } else {
                                                            echo number_format($undrsb, 2);
                                                          } ?></td>

                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpm1 ?>;color:<?php echo $fpm1 ?>"><?php if ($overhi == 0) {
                                                            echo '';
                                                          } else {
                                                            echo number_format($overhi, 2);
                                                          } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpm2 ?>;color:<?php echo $fpm2 ?>"><?php if ($oversd == 0) {
                                                            echo '';
                                                          } else {
                                                            echo number_format($oversd, 2);
                                                          } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpm3 ?>;color:<?php echo $fpm3 ?>"><?php if ($oversb == 0) {
                                                            echo '';
                                                          } else {
                                                            echo number_format($oversb, 2);
                                                          } ?></td>

                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpj1 ?>;color:<?php echo $fpj1 ?>"><?php if ($losehi == 0) {
                                                            echo '';
                                                          } else {
                                                            echo number_format($losehi, 2);
                                                          } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpj2 ?>;color:<?php echo $fpj2 ?>"><?php if ($losesd == 0) {
                                                            echo '';
                                                          } else {
                                                            echo number_format($losesd, 2);
                                                          } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpj3 ?>;color:<?php echo $fpj3 ?>"><?php if ($losesb == 0) {
                                                            echo '';
                                                          } else {
                                                            echo number_format($losesb, 2);
                                                          } ?></td>

                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpi1 ?>;color:<?php echo $fpi1 ?>"><?php if ($konthi == 0) {
                                                            echo '';
                                                          } else {
                                                            echo number_format($konthi, 2);
                                                          } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpi2 ?>;color:<?php echo $fpi2 ?>"><?php if ($kontsd == 0) {
                                                            echo '';
                                                          } else {
                                                            echo number_format($kontsd, 2);
                                                          } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>;
background:<?php echo $wpi3 ?>;color:<?php echo $fpi3 ?>"><?php if ($kontsb == 0) {
                                                            echo '';
                                                          } else {
                                                            echo number_format($kontsb, 2);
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