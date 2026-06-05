<?php
if (isset($_GET['c']) == 1) {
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
if (isset($_GET['pi']) == '') {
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

                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text" id="inputGroupPrepend2">Tgl Hi</span>
                                <input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" />
                                <span class="input-group-text" id="inputGroupPrepend2">Tgl HL</span>
                                <input type="text" name="pl" id="pl" class="form-select" value="<?php echo $pl ?>" maxlength="10" />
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
                display: keyne;
            }
        }
    </style>

    <?php $bb = array('JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGT', 'SEP', 'OKT', 'NOV', 'DES'); ?>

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
                                        <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="5">HISTORIS BULANAN</th>
                                        <th style="vertical-align:middle;text-align:center" colspan="12">Historis Per Tanggal Bulan ini</th>
                                        <th style="vertical-align:middle;text-align:center" colspan="2">REKAP</th>
                                    <tr class="text-white" style="border: 1px solid black">
                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg1) - 1] ?></th>
                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg2) - 1] ?></th>
                                        <th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg3) - 1] ?></th>
                                        <th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg4) - 1] ?></th>
                                        <th style="vertical-align:middle;text-align:center"><?php echo $bb[str_replace('b', '', $bg5) - 1] ?></th>
                                        <?php
                                        if ($w0 <= 10) {
                                            $wa = 1;
                                            $wb = 10;
                                        } else {
                                            $wa = $w0 - 9;
                                            $wb = $w0;
                                        }
                                        for ($ms = $wa; $ms <= $wb; $ms++) {
                                            $hari = $thn1 . '-' . $bln1 . '-' . $ms;
                                            $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");
                                            while ($fr = mysqli_fetch_array($fr0)) {
                                                $ml = $fr['ket'];
                                            }
                                            if ($ml == 'M' or $ml == 'L') {
                                                $tm = '#F00';
                                                $tm2 = '#FFF';
                                            } else {
                                                $tm = '#FFF';
                                                $tm2 = '#FFF';
                                            }
                                            echo '<th class="bg-primary" style="vertical-align:middle;color:' . $tm . ';background:' . $tm2 . ';text-align:center">' . hari($hari) . '<br><strong>' . $ms . '</strong></th>';
                                        } ?>
                                        <th style="vertical-align:middle;text-align:center">Var</th>
                                        <th style="vertical-align:middle;text-align:center">Hi-HL</th>
                                        <th style="vertical-align:middle;text-align:center">sdHi</th>
                                        <th style="vertical-align:middle;text-align:center">sdBi</th>
                                    </tr>
                                </thead>
                                <tbody>


                                    <?php
                                    $no = 0;
                                    // filter
                                    //  nama region dari tabel region
                                    if ($pu == 'BGA') {
                                        $rg = mysqli_query($conn, "SELECT nama_region FROM db_region where em='BGA' or em='REGION' order by bg ");
                                        $Fatil = mysqli_query($conn, "SELECT * FROM db_panen_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='PUS9'");
                                        $t1 = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PUS9' ");
                                    } elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
                                        $rg = mysqli_query($conn, "SELECT nama_region FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok ");
                                        $Fatil = mysqli_query($conn, "SELECT * FROM db_panen_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='PUS9'");
                                        $t1 = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PUS9' ");
                                    } elseif (substr($pu, 0, 3) == 'REG') {
                                        $rg = mysqli_query($conn, "SELECT nama_region FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
                                        $Fatil = mysqli_query($conn, "SELECT * FROM db_panen_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='PUS9'");
                                        $t1 = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PUS9' ");
                                    } elseif (substr($pu, 0, 4) == 'Area') {
                                        $rg = mysqli_query($conn, "SELECT nama_region FROM db_region where nama_region='$pu' or (ar='$pu' and em='ESTATE') or (ar='$pu' and em='DIVISI' and kkr='AKTIF') order by ar ");
                                        $Fatil = mysqli_query($conn, "SELECT * FROM db_panen_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='PUS9'");
                                        $t1 = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PUS9' ");
                                    } elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
                                        $rg = mysqli_query($conn, "SELECT nama_region FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");
                                        $Fatil = mysqli_query($conn, "SELECT * FROM db_panen_bln WHERE tahun='$thn1' and ket='Aktual' and id_detail='PUS9'");
                                        $t1 = mysqli_query($conn, "SELECT * FROM db_panen where tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='PUS9' ");
                                    }
                                    $data = [];
                                    // NAMA REGION
                                    foreach ($rg as $key => $val) {
                                        $data[$key] = $val;
                                        $region = $val['nama_region'];

                                        // HISTORI BULANAN
                                        $j = $Fatil->num_rows - 1;
                                        $hbg1 = 0;
                                        $hbg2 = 0;
                                        $hbg3 = 0;
                                        $hbg4 = 0;
                                        $hbg5 = 0;
                                        $psbl = 0;
                                        $dataBulan = [];
                                        foreach ($Fatil as $k => $v) {
                                            if ($region == 'BGA' && ($v['id_lokasi'] == 'KALTENG' || $v['id_lokasi'] == 'KALBAR' || $v['id_lokasi'] == 'RIAU')) {
                                                $dataBulan = [
                                                    'hbg1' => $hbg1 += (float)$v[$bg1],
                                                    'hbg2' => $hbg2 += (float)$v[$bg2],
                                                    'hbg3' => $hbg3 += (float)$v[$bg3],
                                                    'hbg4' => $hbg4 += (float)$v[$bg4],
                                                    'hbg5' => $hbg5 += (float)$v[$bg5],
                                                    'psbl' => $psbl += (float)$v[$sbl]
                                                ];
                                            } elseif ($v['id_lokasi'] == $region) {
                                                $dataBulan = [
                                                    'hbg1' => $hbg1 += (float)$v[$bg1],
                                                    'hbg2' => $hbg2 += (float)$v[$bg2],
                                                    'hbg3' => $hbg3 += (float)$v[$bg3],
                                                    'hbg4' => $hbg4 += (float)$v[$bg4],
                                                    'hbg5' => $hbg5 += (float)$v[$bg5],
                                                    'psbl' => $psbl += (float)$v[$sbl]
                                                ];
                                            } elseif ($v['id_region'] == $region) {
                                                $dataBulan = [
                                                    'hbg1' => $hbg1 += (float)$v[$bg1],
                                                    'hbg2' => $hbg2 += (float)$v[$bg2],
                                                    'hbg3' => $hbg3 += (float)$v[$bg3],
                                                    'hbg4' => $hbg4 += (float)$v[$bg4],
                                                    'hbg5' => $hbg5 += (float)$v[$bg5],
                                                    'psbl' => $psbl += (float)$v[$sbl]
                                                ];
                                            } elseif ($v['id_area'] == $region) {
                                                $dataBulan = [
                                                    'hbg1' => $hbg1 += (float)$v[$bg1],
                                                    'hbg2' => $hbg2 += (float)$v[$bg2],
                                                    'hbg3' => $hbg3 += (float)$v[$bg3],
                                                    'hbg4' => $hbg4 += (float)$v[$bg4],
                                                    'hbg5' => $hbg5 += (float)$v[$bg5],
                                                    'psbl' => $psbl += (float)$v[$sbl]
                                                ];
                                            } elseif (substr($v['estate'], 0, 4) == $region) {
                                                $dataBulan = [
                                                    'hbg1' => $hbg1 += (float)$v[$bg1],
                                                    'hbg2' => $hbg2 += (float)$v[$bg2],
                                                    'hbg3' => $hbg3 += (float)$v[$bg3],
                                                    'hbg4' => $hbg4 += (float)$v[$bg4],
                                                    'hbg5' => $hbg5 += (float)$v[$bg5],
                                                    'psbl' => $psbl += (float)$v[$sbl]
                                                ];
                                            }
                                            if ($k === $j) {
                                                $data[$key] += $dataBulan;
                                            }
                                        }

                                        // HISTORI PERTANGGAL
                                        if ($w0 <= 10) {
                                            $wa = 1;
                                            $wb = 10;
                                        } else {
                                            $wa = $w0 - 9;
                                            $wb = $w0;
                                        }
                                        for ($ms = $wa; $ms <= $wb; $ms++) {
                                            $ripe = 'tgl' . $ms;
                                            if ($ms == 1) {
                                                $m = 1;
                                            } else {
                                                $m = $ms - 1;
                                            }
                                            $ripem = 'tgl' . $m;

                                            $pjg = $t1->num_rows - 1;
                                            $lp = 0;
                                            $lpm = 0;
                                            foreach ($t1 as $kc => $cr) {
                                                if ($region == 'BGA' && ($cr['id_lokasi'] == 'KALTENG' || $cr['id_lokasi'] == 'KALBAR' || $cr['id_lokasi'] == 'RIAU')) {
                                                    $lp += (float)$cr[$ripe];
                                                    $lpm += (float)$cr[$ripem];
                                                } elseif ($cr['id_lokasi'] == $region) {
                                                    $lp += (float)$cr[$ripe];
                                                    $lpm += (float)$cr[$ripem];
                                                } elseif ($cr['id_region'] == $region) {
                                                    $lp += (float)$cr[$ripe];
                                                    $lpm += (float)$cr[$ripem];
                                                } elseif ($cr['id_area'] == $region) {
                                                    $lp += (float)$cr[$ripe];
                                                    $lpm += (float)$cr[$ripem];
                                                } elseif (substr($cr['estate'], 0, 4) == $region) {
                                                    $lp += (float)$cr[$ripe];
                                                    $lpm += (float)$cr[$ripem];
                                                }

                                                if ($kc === $pjg) {
                                                    array_push($data[$key], ['lp' => $lp, 'lpm' => $lpm]);
                                                }
                                            }
                                        }

                                        // $test = tgl(01);
                                        $hi = 0;
                                        $hl = 0;
                                        $nshi = 0;
                                        $m = $t1->num_rows - 1;
                                        $tg = $pt1['tgl1'] + $pt1['tgl2'] + $pt1['tgl3'] + $pt1['tgl4'] + $pt1['tgl5'] + $pt1['tgl6'] + $pt1['tgl7'] + $pt1['tgl8'] + $pt1['tgl9'] + $pt1['tgl10'] + $pt1['tgl11'] + $pt1['tgl12'];
                                        foreach ($t1 as $n => $pt1) {

                                            if ($region == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
                                                $hi += (float)$pt1[$ptg1];
                                                $hl += (float)$pt1[$ptg2];
                                                $nshi += (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'];
                                            } elseif ($pt1['id_lokasi'] == $region) {
                                                $hi += (float)$pt1[$ptg1];
                                                $hl += (float)$pt1[$ptg2];
                                                $nshi += (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'];
                                            } elseif ($pt1['id_region'] == $region) {
                                                $hi += (float)$pt1[$ptg1];
                                                $hl += (float)$pt1[$ptg2];
                                                $nshi += (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'];
                                            } elseif ($pt1['id_area'] == $region) {
                                                $hi += (float)$pt1[$ptg1];
                                                $hl += (float)$pt1[$ptg2];
                                                $nshi += (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'];
                                            } elseif (substr($pt1['estate'], 0, 4) == $region) {
                                                $hi += (float)$pt1[$ptg1];
                                                $hl += (float)$pt1[$ptg2];
                                                $nshi += (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'];
                                            }
                                            if ($n === $m) {
                                                $hi = $hi;
                                                $hl = $hl;
                                                $nshi = $nshi;
                                            }
                                        }

                                        $jshi = 0;
                                        for ($ns = 1; $ns <= $w0; $ns++) {
                                            $tgl = 'tgl' . $ns;
                                            $n0 = 0;
                                            $mm = $t1->num_rows - 1;
                                            foreach ($t1 as $ky => $bfr) {

                                                if ($region == 'BGA' && ($bfr['id_lokasi'] == 'KALTENG' || $bfr['id_lokasi'] == 'KALBAR' || $bfr['id_lokasi'] == 'RIAU')) {
                                                    $n0 += (float)$bfr[$tgl];
                                                } elseif ($bfr['id_lokasi'] == $region) {
                                                    $n0 += (float)$bfr[$tgl];
                                                } elseif ($bfr['id_region'] == $region) {
                                                    $n0 += (float)$bfr[$tgl];
                                                } elseif ($bfr['id_area'] == $region) {
                                                    $n0 += (float)$bfr[$tgl];
                                                } elseif (substr($bfr['estate'], 0, 4) == $region) {
                                                    $n0 += (float)$bfr[$tgl];
                                                }
                                                if ($ky === $mm) {
                                                    if ($n0 == 0) {
                                                        $jshi = $jshi;
                                                    } else {
                                                        $jshi++;
                                                    }
                                                }
                                            }
                                        }
                                        if ($nshi == 0 or $jshi == 0) {
                                            $shi = 0;
                                            $data[$key] += ['shi' => $shi];
                                        } else {
                                            $shi = $nshi / $jshi;
                                            $data[$key] += ['shi' => $shi];
                                        }

                                        $length = $Fatil->num_rows - 1;
                                        $sbln = 0;
                                        foreach ($Fatil as $keys => $bfr2) {

                                            if ($region == 'BGA' && ($bfr2['id_lokasi'] == 'KALTENG' || $bfr2['id_lokasi'] == 'KALBAR' || $bfr2['id_lokasi'] == 'RIAU')) {
                                                $sbln += (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'];
                                            } elseif ($bfr2['id_lokasi'] == $region) {
                                                $sbln += (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'];
                                            } elseif ($bfr2['id_region'] == $region) {
                                                $sbln += (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'];
                                                // $sbln += (float)$bfr2[$sbl];
                                            } elseif ($bfr2['id_area'] == $region) {
                                                $sbln += (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'];
                                            } elseif (substr($bfr2['estate'], 0, 4) == $region) {
                                                $sbln += (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'];
                                            }

                                            if ($keys == $length) {
                                                $sbld = $sbln;
                                                if ($sbld == 0) {
                                                    $sbi = 0;
                                                    $data[$key] += ['sbi' => $sbi];
                                                } else {
                                                    $sbi = ($sbld + $shi) / $bln1;
                                                    $data[$key] += ['sbi' => $sbi];
                                                }
                                                if ($bln1 == 1) {
                                                    $sbi = $shi;
                                                    $data[$key] += ['sbi' => $sbi];
                                                } else {
                                                    $sbi = $sbi;
                                                    $data[$key] += ['sbi' => $sbi];
                                                }

                                                if ($hi == 0 or $hl == 0) {
                                                    $kurang = 0;
                                                    $data[$key] += ['kurang' => $kurang];
                                                } else {
                                                    $kurang = ($hi - $hl);
                                                    $data[$key] += ['kurang' => $kurang];
                                                }
                                                if ($kurang > 0) {
                                                    $fp0 = '#FFF';
                                                    $wp0 = '#F00';
                                                } //merah
                                                elseif ($kurang < 0) {
                                                    $fp0 = '#000';
                                                    $wp0 = '#0F0';
                                                } //biru
                                                else {
                                                    $fp0 = '#FFF';
                                                    $wp0 = '';
                                                }
                                            }
                                        }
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
                                    ?>

                                        <tr class="<?php echo $tebal ?>" style="border: 1px solid red">
                                            <td class="td" style="position:sticky; left: 0; z-index: 2; vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?= uk($row['nama_region']) ?></td>

                                            <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['hbg1'] == 0 ? '' : number_format($row['hbg1'], 0); ?></td>
                                            <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['hbg2'] == 0 ? '' : number_format($row['hbg2'], 0); ?></td>
                                            <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['hbg3'] == 0 ? '' : number_format($row['hbg3'], 0); ?></td>
                                            <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['hbg4'] == 0 ? '' : number_format($row['hbg4'], 0); ?></td>
                                            <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>"><?= $row['hbg4'] == 0 ? '' : number_format($row['hbg5'], 0); ?></td>


                                            <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[0]['lp'] > $row[0]['lpm'] ? '#F00' : '' ?>;background-color:<?= $bb ?>">
                                                <?= $row[0]['lp'] == 0 ? '' : number_format($row[0]['lp'], 0); ?>
                                            </td>

                                            <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[1]['lp'] > $row[1]['lpm'] ? '#F00' : '' ?>;background-color:<?= $bb ?>">
                                                <?= $row[1]['lp'] == 0 ? '' : number_format($row[1]['lp'], 0); ?>
                                            </td>
                                            <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[2]['lp'] > $row[2]['lpm'] ? '#F00' : '' ?>;background-color:<?= $bb ?>">
                                                <?= $row[2]['lp'] == 0 ? '' : number_format($row[2]['lp'], 0); ?>
                                            </td>
                                            <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[3]['lp'] > $row[3]['lpm'] ? '#F00' : '' ?>;background-color:<?= $bb ?>">
                                                <?= $row[3]['lp'] == 0 ? '' : number_format($row[3]['lp'], 0); ?>
                                            </td>
                                            <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[4]['lp'] > $row[4]['lpm'] ? '#F00' : '' ?>;background-color:<?= $bb ?>">
                                                <?= $row[4]['lp'] == 0 ? '' : number_format($row[4]['lp'], 0); ?>
                                            </td>
                                            <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[5]['lp'] > $row[5]['lpm'] ? '#F00' : '' ?>;background-color:<?= $bb ?>">
                                                <?= $row[5]['lp'] == 0 ? '' : number_format($row[5]['lp'], 0); ?>
                                            </td>
                                            <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[6]['lp'] > $row[6]['lpm'] ? '#F00' : '' ?>;background-color:<?= $bb ?>">
                                                <?= $row[6]['lp'] == 0 ? '' : number_format($row[6]['lp'], 0); ?>
                                            </td>
                                            <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[7]['lp'] > $row[7]['lpm'] ? '#F00' : '' ?>;background-color:<?= $bb ?>">
                                                <?= $row[7]['lp'] == 0 ? '' : number_format($row[7]['lp'], 0); ?>
                                            </td>
                                            <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[8]['lp'] > $row[8]['lpm'] ? '#F00' : '' ?>;background-color:<?= $bb ?>">
                                                <?= $row[8]['lp'] == 0 ? '' : number_format($row[8]['lp'], 0); ?>
                                            </td>
                                            <td class="td" style="vertical-align:middle;text-align:right;color:<?= $row[9]['lp'] > $row[9]['lpm'] ? '#F00' : '' ?>;background-color:<?= $bb ?>">
                                                <?= $row[9]['lp'] == 0 ? '' : number_format($row[9]['lp'], 0); ?>
                                            </td>


                                            <td class="td" style="font-size:20px;vertical-align:middle;text-align:center;background-color:<?= $bb ?>;color:
                                            <?php if ($row['kurang'] < 0) {
                                                echo '#0F0';
                                            } else {
                                                echo '#F00';
                                            } ?>">
                                                <?php
                                                if ($row['kurang'] > 0) {
                                                    echo '▲';
                                                } elseif ($row['kurang'] < 0) {
                                                    echo '▼';
                                                } else {
                                                    echo '';
                                                }
                                                ?>
                                            </td>
                                            <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>;background:<?= $wp0 ?>;color:<?= $fp0 ?>">
                                                <?php
                                                if ($row['kurang']  == 0) {
                                                    echo '';
                                                } else {
                                                    echo number_format($row['kurang'], 0);
                                                }
                                                ?>
                                            </td>

                                            <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                                                <?php
                                                if ($row['shi'] == 0) {
                                                    echo '';
                                                } else {
                                                    echo number_format($row['shi'], 0);
                                                }
                                                ?>
                                            </td>
                                            <td class="td" style="vertical-align:middle;text-align:right;background-color:<?= $bb ?>">
                                                <?php
                                                if ($row['sbi'] == 0) {
                                                    echo '';
                                                } else {
                                                    echo number_format($row['sbi'], 0);
                                                }
                                                ?>
                                            </td>
                                        </tr>
                                    <?php
                                    } ?>
                                    <?php

                                    ?>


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
                    var url = "../Excel/excel_tbl_pn_pus?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>&ep=" + f;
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