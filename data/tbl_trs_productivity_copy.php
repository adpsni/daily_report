<?php if (isset($_GET['c']) == 1) {
  include 'conn.php';
} else {
  include 'index.php';
}
include 'fungsi.php';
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
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='TRAKSI')  ");
if (mysqli_num_rows($pu0) == 0) {
  $pu = 'BGA';
} else {
  $pu = $pu;
}
if (!isset($_GET['pi']) || $_GET['pi'] == '') {
  $pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
  $pi = date("d-m-Y", strtotime($_GET['pi']));
}
if (!isset($_GET['pl']) || $_GET['pl'] == '') {
  $pl = date("d-m-Y", strtotime("-2 days", $time_sekarang));
} else {
  $pl = date("d-m-Y", strtotime($_GET['pl']));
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
//$sebulan = sbln($w0);
$sebulan = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26+tgl27+tgl28+tgl29+tgl30+tgl31';
if ($w0 <= 5) {
  $wa = 1;
  $wb = 5;
} else {
  $wa = $w0 - 4;
  $wb = $w0;
}

if ($bln1 == '1') {
  $bg1 = 'b1';
  $bt1 = 1;
  $bg2 = 'b2';
  $bt2 = 2;
  $bg3 = 'b3';
  $bt3 = 3;
} elseif ($bln1 == '2') {
  $bg1 = 'b1';
  $bt1 = 1;
  $bg2 = 'b2';
  $bt2 = 2;
  $bg3 = 'b3';
  $bt3 = 3;
} elseif ($bln1 == '3') {
  $bg1 = 'b1';
  $bt1 = 1;
  $bg2 = 'b2';
  $bt2 = 2;
  $bg3 = 'b3';
  $bt3 = 3;
} elseif ($bln1 == '4') {
  $bg1 = 'b1';
  $bt1 = 1;
  $bg2 = 'b2';
  $bt2 = 2;
  $bg3 = 'b3';
  $bt3 = 3;
} elseif ($bln1 == '5') {
  $bg1 = 'b2';
  $bt1 = 2;
  $bg2 = 'b3';
  $bt2 = 3;
  $bg3 = 'b4';
  $bt3 = 4;
} elseif ($bln1 == '6') {
  $bg1 = 'b3';
  $bt1 = 3;
  $bg2 = 'b4';
  $bt2 = 4;
  $bg3 = 'b5';
  $bt3 = 5;
} elseif ($bln1 == '7') {
  $bg1 = 'b4';
  $bt1 = 4;
  $bg2 = 'b5';
  $bt2 = 5;
  $bg3 = 'b6';
  $bt3 = 6;
} elseif ($bln1 == '8') {
  $bg1 = 'b5';
  $bt1 = 5;
  $bg2 = 'b6';
  $bt2 = 6;
  $bg3 = 'b7';
  $bt3 = 7;
} elseif ($bln1 == '9') {
  $bg1 = 'b6';
  $bt1 = 6;
  $bg2 = 'b7';
  $bt2 = 7;
  $bg3 = 'b8';
  $bt3 = 8;
} elseif ($bln1 == '10') {
  $bg1 = 'b7';
  $bt1 = 7;
  $bg2 = 'b8';
  $bt2 = 8;
  $bg3 = 'b9';
  $bt3 = 9;
} elseif ($bln1 == '11') {
  $bg1 = 'b8';
  $bt1 = 8;
  $bg2 = 'b9';
  $bt2 = 9;
  $bg3 = 'b10';
  $bt3 = 10;
} elseif ($bln1 == '12') {
  $bg1 = 'b9';
  $bt1 = 9;
  $bg2 = 'b10';
  $bt2 = 10;
  $bg3 = 'b11';
  $bt3 = 11;
}

//========================================FORMULASI DATA
$data1 = array();
$no = 0;
if ($pu == 'BGA') {
  $rg = mysqli_query($conn, "SELECT * FROM db_region where rank='LOK' or rank='REG' or rank='TRAKSI' order by reg,data_order ");
} elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
  $rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or rank='REG' or rank='TRAKSI' order by reg,nama_region ");
} elseif (substr($pu, 0, 3) == 'REG') {
  $rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or  kelompok='$pu' and rank='TRAKSI' ");
} elseif (substr($pu, 0, 4) == 'Area') {
  $rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or ar='$pu' and rank='TRAKSI' ");
} elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
  $rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu'  ");
}
while ($tp = mysqli_fetch_array($rg)) {
  $region = $tp['nama_region'];
  $no++;
  $tsum = tsum($region);

  $ly = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and " . $tsum . " and id_detail='ATBI' THEN $bg1 ELSE 0 END) AS pbg1,
						SUM(CASE WHEN tahun='$thn1' and " . $tsum . " and id_detail='ATBI' THEN $bg2 ELSE 0 END) AS pbg2,
						SUM(CASE WHEN tahun='$thn1' and " . $tsum . " and id_detail='ATBI' THEN $bg3 ELSE 0 END) AS pbg3,
						SUM(CASE WHEN tahun='$thn1' and " . $tsum . " and id_detail='RTBI' THEN $bg1 ELSE 0 END) AS rit1,
						SUM(CASE WHEN tahun='$thn1' and " . $tsum . " and id_detail='RTBI' THEN $bg2 ELSE 0 END) AS rit2,
						SUM(CASE WHEN tahun='$thn1' and " . $tsum . " and id_detail='RTBI' THEN $bg3 ELSE 0 END) AS rit3,
						SUM(CASE WHEN tahun='$thn1' and " . $tsum . " and id_detail='ATBI' THEN $sbl ELSE 0 END) AS tonsl,	
						SUM(CASE WHEN tahun='$thn1' and " . $tsum . " and id_detail='RTBI' THEN $sbl ELSE 0 END) AS ritsl,	
						SUM(CASE WHEN tahun='$thn1' and " . $tsum . " and status='Aktual' and id_detail='AJJK' THEN $bg1 ELSE 0 END) AS ly11,
						SUM(CASE WHEN tahun='$thn1' and " . $tsum . " and status='Aktual' and id_detail='AJJK' THEN $bg2 ELSE 0 END) AS ly12,
						SUM(CASE WHEN tahun='$thn1' and " . $tsum . " and status='Aktual' and id_detail='AJJK' THEN $bg3 ELSE 0 END) AS ly13,
						SUM(CASE WHEN tahun='$thn1' and " . $tsum . " and status='Aktual' and id_detail='AKLN' THEN $bg1 ELSE 0 END) AS ly21,
						SUM(CASE WHEN tahun='$thn1' and " . $tsum . " and status='Aktual' and id_detail='AKLN' THEN $bg2 ELSE 0 END) AS ly22,
						SUM(CASE WHEN tahun='$thn1' and " . $tsum . " and status='Aktual' and id_detail='AKLN' THEN $bg3 ELSE 0 END) AS ly23,
						SUM(CASE WHEN tahun='$thn1' and " . $tsum . " and status='Aktual' and id_detail='AJJK' THEN $sbl ELSE 0 END) AS slb1,
						SUM(CASE WHEN tahun='$thn1' and " . $tsum . " and status='Aktual' and id_detail='AKLN' THEN $sbl ELSE 0 END) AS slb2		
                                     FROM db_trs_bln ");
  while ($x2 = mysqli_fetch_array($ly)) {
    $avn1 = $x2['pbg1'];
    $avn2 = $x2['pbg2'];
    $avn3 = $x2['pbg3'];
    $tonsl = $x2['tonsl'];
    $rit1 = $x2['rit1'];
    $rit2 = $x2['rit2'];
    $rit3 = $x2['rit3'];
    $ritsl = $x2['ritsl'];
    $ly11 = $x2['ly11'];
    $ly12 = $x2['ly12'];
    $ly13 = $x2['ly13'];
    $ly21 = $x2['ly21'];
    $ly22 = $x2['ly22'];
    $ly23 = $x2['ly23'];
    $lynsbl = $x2['slb1'] + $x2['slb2'];
  }

  $ar2 = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and " . $tsum . " and status='Aktual' and id_detail='AJJK' THEN $tsdhi ELSE 0 END) AS sly1,
SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and " . $tsum . " and status='Aktual' and id_detail='AKLN' THEN $tsdhi ELSE 0 END) AS sly2 FROM db_trs_harian ");
  while ($y1 = mysqli_fetch_array($ar2)) {
    $lynshi = $y1['sly1'] + $y1['sly2'];
  }

  $hb2 = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and " . $tsum . " and id_detail='ATBI' THEN $tsdhi ELSE 0 END) AS tonsd,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and " . $tsum . " and id_detail='RTBI' THEN $tsdhi ELSE 0 END) AS ritsd										
                                     FROM db_trs_tbsint_harian ");
  while ($x1 = mysqli_fetch_array($hb2)) {
    $tbsshi = $x1['tonsd'];
    $ritshi = $x1['ritsd'];
  }
  $ritsbi = $ritsl + $ritshi;
  $tbssbi = $tonsl + $tbsshi;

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
  if ($avn1 == 0 or $rit1 == 0) {
    $ton_un1 = 0;
  } else {
    $ton_un1 = $avn1 / $rit1;
  }
  if ($avn2 == 0 or $rit2 == 0) {
    $ton_un2 = 0;
  } else {
    $ton_un2 = $avn2 / $rit2;
  }
  if ($avn3 == 0 or $rit3 == 0) {
    $ton_un3 = 0;
  } else {
    $ton_un3 = $avn3 / $rit3;
  }
  if ($tbsshi == 0 or $ritshi == 0) {
    $ton_unsd = 0;
  } else {
    $ton_unsd = $tbsshi / $ritshi;
  }
  if ($tbssbi == 0 or $ritsbi == 0) {
    $ton_unsb = 0;
  } else {
    $ton_unsb = $tbssbi / $ritsbi;
  }

  if ($ton_un1 > 0 and $ton_un1 < 6.5) {
    $bgr1 = $merah;
    $fnr1 = $putih;
  } elseif ($ton_un1 >= 6.5) {
    $bgr1 = $hijau;
    $fnr1 = $hitam;
  } else {
    $bgr1 = '';
    $fnr1 = '';
  }
  if ($ton_un2 > 0 and $ton_un2 < 6.5) {
    $bgr2 = $merah;
    $fnr2 = $putih;
  } elseif ($ton_un2 >= 6.5) {
    $bgr2 = $hijau;
    $fnr2 = $hitam;
  } else {
    $bgr2 = '';
    $fnr2 = '';
  }
  if ($ton_un3 > 0 and $ton_un3 < 6.5) {
    $bgr3 = $merah;
    $fnr3 = $putih;
  } elseif ($ton_un3 >= 6.5) {
    $bgr3 = $hijau;
    $fnr3 = $hitam;
  } else {
    $bgr3 = '';
    $fnr3 = '';
  }
  if ($ton_unsd > 0 and $ton_unsd < 6.5) {
    $bgsd = $merah;
    $fnsd = $putih;
  } elseif ($ton_unsd >= 6.5) {
    $bgsd = $hijau;
    $fnsd = $hitam;
  } else {
    $bgsd = '';
    $fnsd = '';
  }
  if ($ton_unsb > 0 and $ton_unsb < 6.5) {
    $bgsb = $merah;
    $fnsb = $putih;
  } elseif ($ton_unsb >= 6.5) {
    $bgsb = $hijau;
    $fnsb = $hitam;
  } else {
    $bgsb = '';
    $fnsb = '';
  }

  array_push($data1, array(
    "un" => $region,
    "bb" => $bb,
    "tebal" => $tebal,
    "ton_tbs1" => $avn1,
    "ton_tbs2" => $avn2,
    "ton_tbs3" => $avn3,
    "ton_lyn1" => $ly11 + $ly21,
    "ton_lyn2" => $ly12 + $ly22,
    "ton_lyn3" => $ly13 + $ly23,
    "ton_ttl1" => $avn1 + $ly11 + $ly21,
    "ton_ttl2" => $avn2 + $ly12 + $ly22,
    "ton_ttl3" => $avn3 + $ly13 + $ly23,
    "tbs_rit1" => $rit1,
    "tbs_rit2" => $rit2,
    "tbs_rit3" => $rit3,
    'fn1' => $fnr1,
    'bg1' => $bgr1,
    'fn2' => $fnr2,
    'bg2' => $bgr2,
    'fn3' => $fnr3,
    'bg3' => $bgr3,
    "ton_un1" => $ton_un1,
    "ton_un2" => $ton_un2,
    "ton_un3" => $ton_un3,
    "ton_unsd" => $ton_unsd,
    "ton_unsb" => $ton_unsb,
    "tbssd" => $tbsshi,
    "tbssb" => $tbssbi,
    "ritsd" => $ritshi,
    "ritsb" => $ritsbi,
    'fnsd' => $fnsd,
    'bgsd' => $bgsd,
    'fnsb' => $fnsb,
    'bgsb' => $bgsb,
    "lynsd" => $lynshi,
    "lynsb" => $lynsbl + $lynshi,
    "tonsd" => $tbsshi + $lynshi,
    "tonsb" => $tbssbi + $lynsbl + $lynshi
  ));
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

          <div class="col-md-2">
            <div class="input-group">
              <span class="input-group-text" id="inputGroupPrepend2">Unit</span>
              <select name="pu" id="pu" class="form-select" style="width:75%">
                <option value="<?php echo $pu ?>" selected><?php echo uk($pu) ?></option>
                <?php if ($user_name == 'Administrator' or $user_name == 'Admin') {
                  $q2 = mysqli_query($conn, "select * from db_region where rank='LOK' or rank='REG' or rank='TRAKSI' ");
                } elseif (substr($user_name, 0, 3) == 'KAL' or substr($user_name, 0, 3) == 'RIA') {
                  $q2 = mysqli_query($conn, "select * from db_region where (lokasi='$user_name' and (rank='LOK' or rank='REG' or rank='TRAKSI' )) ");
                } elseif (substr($user_name, 0, 3) == 'REG') {
                  $q2 = mysqli_query($conn, "select * from db_region where (rg='$user_name' and (rank='REG' or rank='TRAKSI' )) ");
                }
                while ($data = mysqli_fetch_array($q2)) {
                  if ($pu == $data['nama_region']) {
                    $f = 'disabled';
                  } else {
                    $f = '';
                  }
                  echo "<option value=" . $data['nama_region'] . " $f>" . uk($data['nama_region']) . "</option>";
                } ?>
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

          <div class="col-md-2">
            <div class="input-group">
              <span class="input-group-text" id="inputdown">Export</span>
              <select id="export" class="form-select" aria-describedby="inputdown">
                <option value="" selected>--</option>
                <option value="1">Indonesia</option>
                <option value="2">English</option>
              </select>
              <span class="input-group-text">
                <a id="download" name="download"><img src="../img/excel-icon.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>
            </div>
          </div>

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

      <div class="col-lg-6">
        <div class="card">
          <div class="card-body">
            <h5><u>Monitoring Harian Angkutan DT Internal (Ton)</u> </h5>
            <div id="Grafik-Productivity" style="max-width: 920px; margin: 0px auto;"></div>
            <br>
            <div class="table-responsive">
              <!--<table id="example2" class=" compact table-bordered" width="100%"> -->
              <?php $bb = array('JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGT', 'SEP', 'OKT', 'NOV', 'DES'); ?>
              <table id="<?php if (isset($_GET['c']) == 1) {
                            echo 'no';
                          } else {
                            echo 'example2';
                          } ?>" class="table-hover table-bordered" width="100%">
                <thead class="bg-primary">
                  <tr class="text-white bg-primary" style="border: 1px solid black">
                    <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Unit</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="2">Uraian</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="2">Target</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="3">Historis Bulanan</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="5">Historis Pertanggal Bulan Ini</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2">Rekap</th>
                  </tr>
                  <tr class="text-white bg-primary" style="border: 1px solid black">
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg1) - 1] ?></th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg2) - 1] ?></th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg3) - 1] ?></th>
                    <?php
                    for ($ms = $wa; $ms <= $wb; $ms++) {
                      $hari = $thn1 . '-' . $bln1 . '-' . $ms;
                      $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");
                      while ($fr = mysqli_fetch_array($fr0)) {
                        $ml = $fr['ket'];
                      }
                      if ($ml == 'M' or $ml == 'L') {
                        $tm = '#F00';
                        $tm2 = '';
                      } else {
                        $tm = '';
                        $tm2 = '';
                      }
                      echo '<th class="bg-primary" style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center">' . hari($hari) . '<br><strong>' . $ms . '</strong></th>';
                    } ?>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">sdHi</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">sdBi</th>
                </thead>
                <tbody>

                  <?php foreach ($data1 as $key => $d) { ?>
                    <tr class="<?php echo $d['tebal'] ?>" style="border: 1px solid black">
                      <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($d['un']) ?></td>
                      <td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>">Total</td>
                      <td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>"></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['ton_ttl1'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['ton_ttl1']);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['ton_ttl2'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['ton_ttl2']);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['ton_ttl3'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['ton_ttl3']);
                        } ?></td>
                      <?php $lsum = tsum($d['un']);
                      for ($ms = $wa; $ms <= $wb; $ms++) {
                        $tgl = 'tgl' . $ms;
                        $prd = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and " . $lsum . " and id_detail='ATBI' THEN $tgl ELSE 0 END) AS netto,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and " . $lsum . " and id_detail='RTBI' THEN $tgl ELSE 0 END) AS rit 
						FROM db_trs_tbsint_harian ");
                        while ($y2 = mysqli_fetch_array($prd)) {
                          $prds = $y2['netto'];
                          $rit = $y2['rit'];
                        }
                        if ($prds == 0 or $rit == 0) {
                          $ton_un = 0;
                        } else {
                          $ton_un = $prds / $rit;
                        }
                        $lyn = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and " . $lsum . " and status='Aktual' and id_detail='AJJK' THEN $tgl ELSE 0 END) AS ajjk,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and " . $lsum . " and status='Aktual' and id_detail='AKLN' THEN $tgl ELSE 0 END) AS akln						
                        FROM db_trs_harian ");
                        while ($y3 = mysqli_fetch_array($lyn)) {
                          $ajjk = $y3['ajjk'];
                          $akln = $y3['akln'];
                        } ?>
                        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                          <?php if ($prds + $ajjk + $akln == 0) {
                            echo '';
                          } else {
                            echo ribu($prds + $ajjk + $akln);
                          } ?></td>
                      <?php } ?>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['tonsd'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['tonsd']);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['tonsb'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['tonsb']);
                        } ?></td>

                    <tr class="<?php echo $d['tebal'] ?>" style="border: 1px solid black">
                      <td class="td" style="text-align:center;color:#FFF"><?php echo uk($d['un']) ?></td>
                      <td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>">TBS</td>
                      <td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>"></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['ton_tbs1'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['ton_tbs1']);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['ton_tbs2'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['ton_tbs2']);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['ton_tbs3'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['ton_tbs3']);
                        } ?></td>
                      <?php $lsum = tsum($d['un']);
                      for ($ms = $wa; $ms <= $wb; $ms++) {
                        $tgl = 'tgl' . $ms;
                        $prd = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and " . $lsum . " and id_detail='ATBI' THEN $tgl ELSE 0 END) AS netto FROM db_trs_tbsint_harian ");
                        while ($y2 = mysqli_fetch_array($prd)) {
                          $prds = $y2['netto'];
                        }  ?>
                        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                          <?php if ($prds == 0) {
                            echo '';
                          } else {
                            echo ribu($prds);
                          } ?></td>
                      <?php } ?>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['tbssd'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['tbssd']);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['tbssb'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['tbssb']);
                        } ?></td>

                    <tr class="<?php echo $d['tebal'] ?>" style="border: 1px solid black">
                      <td class="td" style="text-align:center;color:#FFF"><?php echo uk($d['un']) ?></td>
                      <td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>">Lain2</td>
                      <td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>"></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['ton_lyn1'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['ton_lyn1']);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['ton_lyn2'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['ton_lyn2']);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['ton_lyn3'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['ton_lyn3']);
                        } ?></td>
                      <?php $lsum = tsum($d['un']);
                      for ($ms = $wa; $ms <= $wb; $ms++) {
                        $tgl = 'tgl' . $ms;
                        $lyn = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and " . $lsum . " and status='Aktual' and id_detail='AJJK' THEN $tgl ELSE 0 END) AS ajjk,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and " . $lsum . " and status='Aktual' and id_detail='AKLN' THEN $tgl ELSE 0 END) AS akln						
                                     FROM db_trs_harian ");
                        while ($y3 = mysqli_fetch_array($lyn)) {
                          $ajjk = $y3['ajjk'];
                          $akln = $y3['akln'];
                        } ?>
                        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                          <?php if ($ajjk + $akln == 0) {
                            echo '';
                          } else {
                            echo ribu($ajjk + $akln);
                          } ?></td>
                      <?php } ?>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['lynsd'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['lynsd']);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['lynsb'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['lynsb']);
                        } ?></td>
                    </tr>
                  <?php }   ?>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card">
          <div class="card-body">
            <h5><u>Monitoring Tonase/Unit (DT)</u> </h5>
            <div id="Grafik-ton_per_unit" style="max-width: 920px; margin: 0px auto;"></div>
            <br>
            <div class="table-responsive">
              <!--<table id="example4" class=" compact table-bordered" width="100%"> -->
              <table id="<?php if (isset($_GET['c']) == 1) {
                            echo 'no';
                          } else {
                            echo 'example4';
                          } ?>" class="table-hover table-bordered" width="100%">
                <thead class="bg-primary">
                  <tr class="text-white bg-primary" style="border: 1px solid black">
                    <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Unit</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="2">Uraian</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="2">Target</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="3">Historis Bulanan</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="5">Historis Pertanggal Bulan Ini</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2">Rekap</th>
                  </tr>
                  <tr class="text-white bg-primary" style="border: 1px solid black">
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg1) - 1] ?></th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg2) - 1] ?></th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg3) - 1] ?></th>
                    <?php
                    for ($ms = $wa; $ms <= $wb; $ms++) {
                      $hari = $thn1 . '-' . $bln1 . '-' . $ms;
                      $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");
                      while ($fr = mysqli_fetch_array($fr0)) {
                        $ml = $fr['ket'];
                      }
                      if ($ml == 'M' or $ml == 'L') {
                        $tm = '#F00';
                        $tm2 = '';
                      } else {
                        $tm = '';
                        $tm2 = '';
                      }
                      echo '<th class="bg-primary" style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center">' . hari($hari) . '<br><strong>' . $ms . '</strong></th>';
                    } ?>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">sdHi</th>
                    <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">sdBi</th>
                </thead>
                <tbody>
                  <?php foreach ($data1 as $key => $d) { ?>
                    <tr class="<?php echo $d['tebal'] ?>" style="border: 1px solid black">
                      <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>"><?php echo uk($d['un']); ?></td>
                      <td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>">TBS</td>
                      <td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>"></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['ton_tbs1'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['ton_tbs1']);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['ton_tbs2'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['ton_tbs2']);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['ton_tbs3'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['ton_tbs3']);
                        } ?></td>
                      <?php $lsum = tsum($d['un']);
                      for ($ms = $wa; $ms <= $wb; $ms++) {
                        $tgl = 'tgl' . $ms;
                        $prd = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and " . $lsum . " and id_detail='ATBI' THEN $tgl ELSE 0 END) AS netto FROM db_trs_tbsint_harian ");
                        while ($y2 = mysqli_fetch_array($prd)) {
                          $prds = $y2['netto'];
                        }  ?>
                        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                          <?php if ($prds == 0) {
                            echo '';
                          } else {
                            echo ribu($prds);
                          } ?></td>
                      <?php } ?>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['tbssd'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['tbssd']);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['tbssb'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['tbssb']);
                        } ?></td>

                    <tr class="<?php echo $d['tebal'] ?>" style="border: 1px solid black">
                      <td class="td" style="text-align:center;color:#FFF"><?php echo uk($d['un']) ?></td>
                      <td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>">Rit</td>
                      <td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>"></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['tbs_rit1'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['tbs_rit1']);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['tbs_rit2'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['tbs_rit2']);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['tbs_rit3'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['tbs_rit3']);
                        } ?></td>
                      <?php $lsum = tsum($d['un']);
                      for ($ms = $wa; $ms <= $wb; $ms++) {
                        $tgl = 'tgl' . $ms;
                        $prd = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and " . $lsum . " and id_detail='RTBI' THEN $tgl ELSE 0 END) AS rit FROM db_trs_tbsint_harian ");
                        while ($y2 = mysqli_fetch_array($prd)) {
                          $rit = $y2['rit'];
                        } ?>
                        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                          <?php if ($rit == 0) {
                            echo '';
                          } else {
                            echo ribu($rit, 0);
                          } ?></td>
                      <?php } ?>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['ritsd'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['ritsd']);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>">
                        <?php if ($d['ritsb'] == 0) {
                          echo '';
                        } else {
                          echo ribu($d['ritsb']);
                        } ?></td>

                    <tr class="<?php echo $d['tebal'] ?>" style="border: 1px solid black">
                      <td class="td" style="text-align:center;color:#FFF"><?php echo uk($d['un']) ?></td>
                      <td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>">Ton/Rit</td>
                      <td class="td" style="vertical-align:middle;text-align:center;background-color:<?php echo $d['bb'] ?>">6.5</td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;background:<?php echo $d['bg1'] ?>;color:<?php echo $d['fn1'] ?>">
                        <?php if ($d['ton_un1'] == 0) {
                          echo '';
                        } else {
                          echo round($d['ton_un1'], 2);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;background:<?php echo $d['bg2'] ?>;color:<?php echo $d['fn2'] ?>">
                        <?php if ($d['ton_un2'] == 0) {
                          echo '';
                        } else {
                          echo round($d['ton_un2'], 2);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;background:<?php echo $d['bg3'] ?>;color:<?php echo $d['fn3'] ?>">
                        <?php if ($d['ton_un3'] == 0) {
                          echo '';
                        } else {
                          echo round($d['ton_un3'], 2);
                        } ?></td>
                      <?php $lsum = tsum($d['un']);
                      for ($ms = $wa; $ms <= $wb; $ms++) {
                        $tgl = 'tgl' . $ms;
                        $prd = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and " . $lsum . " and id_detail='ATBI' THEN $tgl ELSE 0 END) AS netto,
						SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and " . $lsum . " and id_detail='RTBI' THEN $tgl ELSE 0 END) AS rit 
						FROM db_trs_tbsint_harian ");
                        while ($y2 = mysqli_fetch_array($prd)) {
                          $prds = $y2['netto'];
                          $rit = $y2['rit'];
                        }
                        if ($prds == 0 or $rit == 0) {
                          $ton_un = 0;
                        } else {
                          $ton_un = $prds / $rit;
                        } ?>
                        <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;
background:<?php if ($ton_un > 0 and $ton_un < 6.5) {
                          echo $merah;
                        } elseif ($ton_un >= 6.5) {
                          echo $hijau;
                        } else {
                          echo '';
                        } ?>;
color:<?php if ($ton_un > 0 and $ton_un < 6.5) {
                          echo $putih;
                        } elseif ($ton_un >= 6.5) {
                          echo $hitam;
                        } else {
                          echo '';
                        } ?>">
                          <?php if ($ton_un == 0) {
                            echo '';
                          } else {
                            echo round($ton_un, 2);
                          } ?></td>
                      <?php } ?>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;background:<?php echo $d['bgsd'] ?>;color:<?php echo $d['fnsd'] ?>">
                        <?php if ($d['ton_unsd'] == 0) {
                          echo '';
                        } else {
                          echo round($d['ton_unsd'], 2);
                        } ?></td>
                      <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $d['bb'] ?>;background:<?php echo $d['bgsb'] ?>;color:<?php echo $d['fnsb'] ?>">
                        <?php if ($d['ton_unsb'] == 0) {
                          echo '';
                        } else {
                          echo round($d['ton_unsb'], 2);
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


  <?php $tsum = tsum($pu);
  $tgt_ton_angkut = 6.5;

  $data2 = array();
  $mg = date('Y-m-d', strtotime('-1 month', strtotime($pi)));
  $tgl_awal = date('Y-m-d', strtotime($mg));
  $tgl_ahir = date('Y-m-d', strtotime($pi));
  $period = new DatePeriod(new DateTime($tgl_awal), new DateInterval('P1D'), new DateTime($tgl_ahir . '+1 day'));
  foreach ($period as $date) {
    $tgl = $date->format("d");
    $bln = $date->format("m");
    $th1 = $date->format("Y");
    if (substr($tgl, 0, 1) == 0) {
      $tg1 = 'tgl' . substr($tgl, 1);
      $tg2 = substr($tgl, 1);
    } else {
      $tg1 = 'tgl' . $tgl;
      $tg2 = $tgl;
    }
    if (substr($bln, 0, 1) == 0) {
      $bl1 = substr($bln, 1);
    } else {
      $bl1 = $bln;
    }
    $dbi = 'b' . $bl1;
    $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$th1' and periode='$bl1' and tgl='$tg2' ");
    while ($r = mysqli_fetch_array($fr0)) {
      $ml = $r['ket'];
    }

    $f = mysqli_query($conn, "SELECT sum($dbi) as tgt FROM db_traksi_target_bln where tahun='$th1' and " . $tsum . " and id_detail='TTBS' ");
    while ($x = mysqli_fetch_array($f)) {
      $tgttbs = $x['tgt'];
    }
    $Crh = mysqli_query($conn, "SELECT 
SUM(CASE WHEN tahun='$th1' and periode='$bl1' and " . $tsum . " and status='Aktual' and id_detail='AJJK' THEN $tg1 ELSE 0 END) AS aly1,
SUM(CASE WHEN tahun='$th1' and periode='$bl1' and " . $tsum . " and status='Aktual' and id_detail='AKLN' THEN $tg1 ELSE 0 END) AS aly2
						FROM db_trs_harian ");
    while ($cr = mysqli_fetch_array($Crh)) {
      $lynn = $cr['aly1'] + $cr['aly2'];
    }

    $fr3 = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$th1' and periode='$bl1' and " . $tsum . " and id_detail='ATBI' THEN $tg1 ELSE 0 END) AS netto,
						SUM(CASE WHEN tahun='$th1' and periode='$bl1' and " . $tsum . " and id_detail='RTBI' THEN $tg1 ELSE 0 END) AS rit 
						FROM db_trs_tbsint_harian ");
    while ($y2 = mysqli_fetch_array($fr3)) {
      $tbsn = $y2['netto'];
      $rit = $y2['rit'];
    }
    if ($tbsn == 0) {
      $rit == 0;
    } else {
      $ton_per_unit = $tbsn / $rit;
    }
    if ($tbsn + $lynn == 0) {
      $per_prod = 0;
    } else {
      $per_prod = ($tbsn / ($tbsn + $lynn)) * 100;
    }

    if ($ml == '') {
      array_push($data2, array("tgl" => $tg2, "tgtprod" => round($tgttbs, 2), "actprod" => round($per_prod, 2), "tgt" => $tgt_ton_angkut, "act" => round($ton_per_unit, 2)));
    }
  }
  ?>
  <script>
    var options = {
      series: [{
        name: 'Target',
        type: 'line',
        data: [<?php foreach ($data2 as $key => $v) {
                  echo $v['tgtprod'] . ",";
                } ?>]
      }, {
        name: '% TBS',
        type: 'column', //column
        data: [<?php foreach ($data2 as $key => $v) {
                  echo $v['actprod'] . ",";
                } ?>]
      }],
      chart: {
        height: 300,
        type: 'line',
        stacked: false,
      },
      toolbar: {
        show: false
      },
      stroke: {
        width: [4, 2],
        curve: 'smooth'
      },
      //colors: ['#4154f1', '#775DD0'],
      grid: {
        yaxis: {
          lines: {
            show: false,
          }
        },
        xaxis: {
          lines: {
            show: false,
          }
        }
      },
      legend: {
        position: 'top',
        horizontalAlign: 'left'
      },
      plotOptions: {
        bar: {
          dataLabels: {
            orientation: 'vertical',
            position: 'top'
          }
        }
      },
      dataLabels: {
        position: 'top',
        enabled: true,
        enabledOnSeries: [1],
        background: {
          enabled: false
        },
        style: {
          fontSize: '10pt',
          colors: ['#000']
        }, //, colors: ['#000']
        horizontal: true,
        dropShadow: {
          enabled: false
        }
      },
      //dataLabels: { enabled: true, enabledOnSeries: [1] },

      //fill: {
      //  opacity: [0.85, 0.25, 1],
      //  gradient: { inverseColors: false, shade: 'light', type: "vertical",
      //    opacityFrom: 0.65, opacityTo: 0.55, stops: [0, 89, 100] } },
      fill: {
        opacity: 1
      },
      labels: [<?php foreach ($data2 as $key => $v) {
                  echo $v['tgl'] . ",";
                } ?>],
      markers: {
        fillColors: ['#00E396', '#775DD0']
      },
      markers: {
        size: 0
      },
      xaxis: {
        type: 'date'
      },
      yaxis: {
        title: {
          text: 'Persen (%)',
        },
        min: 30,
        max: 100
      },
      tooltip: {
        shared: true,
        intersect: false,
        y: {
          formatter: function(y) {
            if (typeof y !== "undefined") {
              return y + " %";
            } //y.toFixed(0)
            return y;
          }
        }
      }
    };

    var chart = new ApexCharts(document.querySelector("#Grafik-Productivity"), options);
    chart.render();
    //===============================		
    var options = {
      series: [{
        name: 'Target',
        type: 'line',
        data: [<?php foreach ($data2 as $key => $v) {
                  echo $v['tgt'] . ",";
                } ?>]
      }, {
        name: 'Ton/Unit',
        type: 'column',
        data: [<?php foreach ($data2 as $key => $v) {
                  echo $v['act'] . ",";
                } ?>]
      }],
      chart: {
        height: 300,
        type: 'line',
        stacked: false,
      },
      toolbar: {
        show: false
      },
      //colors: ['#775DD0', '#00E396'],
      grid: {
        yaxis: {
          lines: {
            show: false,
          }
        },
        xaxis: {
          lines: {
            show: false,
          }
        }
      },
      stroke: {
        width: [4, 2],
        curve: 'smooth'
      },
      legend: {
        position: 'top',
        horizontalAlign: 'left'
      },
      plotOptions: {
        bar: {
          dataLabels: {
            orientation: 'vertical',
            position: 'top'
          }
        }
      },
      dataLabels: {
        position: 'top',
        enabled: true,
        enabledOnSeries: [1],
        background: {
          enabled: false
        },
        style: {
          fontSize: '10pt',
          colors: ['#000']
        }, //
        horizontal: true,
        dropShadow: {
          enabled: false
        }
      },
      //dataLabels: { enabled: true, enabledOnSeries: [1] },			


      //fill: {
      //  opacity: [0.85, 0.25, 1],
      //  gradient: { inverseColors: false, shade: 'light', type: "vertical",
      //    opacityFrom: 0.65, opacityTo: 0.55, stops: [0, 89, 100] } },
      fill: {
        opacity: 1
      },
      labels: [<?php foreach ($data2 as $key => $v) {
                  echo $v['tgl'] . ",";
                } ?>],
      markers: {
        fillColors: ['#00E396', '#775DD0']
      },
      markers: {
        size: 0
      },
      xaxis: {
        type: 'date'
      },
      yaxis: {
        title: {
          text: ' Ton/Rit',
        },
        min: 4
      }, // , max: 10
      tooltip: {
        shared: true,
        intersect: false,
        y: {
          formatter: function(y) {
            if (typeof y !== "undefined") {
              return y + " Ton/Rit";
            }
            return y;
          }
        }
      }
    };

    var chart = new ApexCharts(document.querySelector("#Grafik-ton_per_unit"), options);
    chart.render();
    //==================
  </script>
  <script type="text/javascript" src="canvasjs.min.js"></script>

  <script type="text/javascript">
    $(document).ready(function() {
      $('#download').click(function() {
        f = document.getElementById('export').value;
        if (f == '') {
          document.getElementById('export').focus();
        } else {
          var url = "../Excel/excel_tbl_trs_productivity?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&ep=" + f;
          window.location.href = url;
        }
      });
    });
  </script>

  <script>
    $(document).ready(function() {
      var table = $('#example2').DataTable({
        "aLengthMenu": [
          [10, 25, 50, 100, -1],
          [10, 25, 50, 100, "All"]
        ],
        "iDisplayLength": 50,
        paging: false,
        bSort: false,
        fixedColumns: {
          left: 3
        } //,		
        //fixedHeader: {
        //     header: true,
        //     footer: true
        // }
      });


      var table = $('#example4').DataTable({
        "aLengthMenu": [
          [10, 25, 50, 100, -1],
          [10, 25, 50, 100, "All"]
        ],
        "iDisplayLength": 50,
        paging: false,
        bSort: false,
        fixedColumns: {
          left: 3
        } //,		
        //fixedHeader: {
        //    header: true,
        //    footer: true
        //}
      });
      //=================================================	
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
          //$( "#pl" ).datepicker("setDate", date2);
        }
      });
    });
  </script>