<?php include '../../conn.php';
include '../../fungsi.php';
if (isset($_GET['plm_link'])) {
    $pu = $_GET["pu"];
    $pi = $_GET["pi"];
    $pl = date("d-m-Y", strtotime('-1 day', strtotime($pi)));
    $pst_plm = $_GET["plm_link"];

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
    $bl = 'b' . $bln2;
    $bi = 'b' . $bln1;
    $sbl = sdbl($bln1);
    $sebulan = sbln($bln1);
    $eshow = esum($pu);
    $mshow = msum($pu);

    function pst_plm($cnf3)
    {
        $cnf3 = str_replace("CPOK", "CPO", $cnf3);
        $cnf3 = str_replace("KRNL", "KERNEL", $cnf3);
        return $cnf3;
    }
    function plm_link($cnf3)
    {
        $cnf3 = str_replace("CPOK", "tbl_mill_palmproduct", $cnf3);
        $cnf3 = str_replace("KRNL", "tbl_mill_palmproduct", $cnf3);
        return $cnf3;
    }

    $hk = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ket='' THEN 1 ELSE 0 END) AS hke FROM db_tgl ");
    while ($d = mysqli_fetch_array($hk)) {
        $hke = $d['hke'];
    }

    $pbgt1 = mysqli_query($conn, "SELECT sum($sebulan) as bgt1 FROM db_mill_sistem where tahun='$thn1' and periode='$bln1' and " . $mshow . " and ket='Budget' and id_detail='$pst_plm' ");
    $pact2 = mysqli_query($conn, "SELECT sum($ptg1) as act2 FROM db_mill_sistem where tahun='$thn1' and periode='$bln1' and " . $mshow . " and ket='Aktual' and id_detail='$pst_plm' ");
    while ($nb1 = mysqli_fetch_array($pbgt1)) {
        $bgthic = $nb1['bgt1'];
    }
    while ($nb2 = mysqli_fetch_array($pact2)) {
        $acthic = $nb2['act2'];
    }
    if ($bgthic == 0 or $hke == 0) {
        $bgthic = 0;
    } else {
        $bgthic = $bgthic / $hke;
    }
    if ($bgthic == 0 or $acthic == 0) {
        $psnhic = 0;
    } else {
        $psnhic = ($acthic / $bgthic) * 100;
    }
    $pbgt3 = mysqli_query($conn, "SELECT sum($tsdhi) as bgt3 FROM db_mill_sistem where tahun='$thn1' and periode='$bln1' and " . $mshow . " and ket='Budget' and id_detail='$pst_plm' ");
    $pact4 = mysqli_query($conn, "SELECT sum($tsdhi) as act4 FROM db_mill_sistem where tahun='$thn1' and periode='$bln1' and " . $mshow . " and ket='Aktual' and id_detail='$pst_plm' ");
    $pact5 = mysqli_query($conn, "SELECT sum($tsdhi) as act5 FROM db_mill_sistem where tahun='$thn2' and periode='$bln1' and " . $mshow . " and ket='Aktual' and id_detail='$pst_plm' ");
    while ($n = mysqli_fetch_array($pbgt3)) {
        $bgtsdhic = $n['bgt3'];
    }
    while ($n = mysqli_fetch_array($pact4)) {
        $actsdhic = $n['act4'];
    }
    while ($n = mysqli_fetch_array($pact5)) {
        $actbitlc = $n['act5'];
    }
    if ($bgtsdhic == 0 or $actsdhic == 0) {
        $psnsdhic = 0;
    } else {
        $psnsdhic = ($actsdhic / $bgtsdhic) * 100;
    }
    $pbgt5 = mysqli_query($conn, "SELECT sum($sbl) as bgt5 from db_mill_bln where tahun='$thn1' and " . $mshow . " and ket='Budget' and id_detail='$pst_plm' ");
    $pact6 = mysqli_query($conn, "SELECT sum($sbl) as act6 from db_mill_bln where tahun='$thn1' and " . $mshow . " and ket='Aktual' and id_detail='$pst_plm' ");
    $pact7 = mysqli_query($conn, "SELECT sum($bl)  as act7 from db_mill_bln where tahun='$thn1' and " . $mshow . " and ket='Aktual' and id_detail='$pst_plm' ");
    $pact8 = mysqli_query($conn, "SELECT sum($sbl) as act8 from db_mill_bln where tahun='$thn2' and " . $mshow . " and ket='Aktual' and id_detail='$pst_plm' ");
    if (mysqli_num_rows($pbgt5) == 0) {
        $bgtsdblc = 0;
    } else {
        while ($n = mysqli_fetch_array($pbgt5)) {
            $bgtsdblc = $n['bgt5'];
        }
    }
    if (mysqli_num_rows($pact6) == 0) {
        $actsdblc = 0;
    } else {
        while ($n = mysqli_fetch_array($pact6)) {
            $actsdblc = $n['act6'];
        }
    }
    if (mysqli_num_rows($pact7) == 0) {
        $actbltic = 0;
    } else {
        while ($n = mysqli_fetch_array($pact7)) {
            $actbltic = $n['act7'];
        }
    }
    if (mysqli_num_rows($pact8) == 0) {
        $actsbtic = 0;
    } else {
        while ($n = mysqli_fetch_array($pact8)) {
            $actsbtic = $n['act8'];
        }
    }
    $bgtsdbic = $bgtsdblc + $bgtsdhic;
    $actsdbic = $actsdblc + $actsdhic;
    if ($bgtsdbic == 0 or $actsdbic == 0) {
        $psnsdbic = 0;
    } else {
        $psnsdbic = ($actsdbic / $bgtsdbic) * 100;
    }
    $actsdtic = $actsbtic + $actbitlc;

    if ($actsdhic == 0 or $actbitlc == 0) {
        $grwsdhic = '';
    } else {
        $grwsdhic = ($actsdhic / $actbitlc) * 100;
    }
    if ($grwsdhic > 100 and $grwsdhic == !'') {
        $ggrwsdhic = ($grwsdhic - 100) . '%';
        $bg_ggrwsdhic = '#0F0';
        $fn_ggrwsdhic = '#000';
    } elseif ($grwsdhic < 100 and $grwsdhic == !'') {
        $ggrwsdhic = '-' . (100 - $grwsdhic);
        $bg_ggrwsdhic = '#F00';
        $fn_ggrwsdhic = '#FFF';
    } else {
        $ggrwsdhic = '';
        $bg_ggrwsdhic = '';
        $fn_ggrwsdhic = '';
    }

    if ($actsdhic == 0 or $actbltic == 0) {
        $biblc = '';
    } else {
        $biblc = ($actsdhic / $actbltic) * 100;
    }
    if ($biblc > 100 and $biblc == !'') {
        $gbiblc = ($biblc - 100) . '%';
        $bg_gbiblc = '#0F0';
        $fn_gbiblc = '#000';
    } elseif ($biblc < 100 and $biblc == !'') {
        $gbiblc = '-' . (100 - $biblc);
        $bg_gbiblc = '#F00';
        $fn_gbiblc = '#FFF';
    } else {
        $gbiblc = '';
        $bg_gbiblc = '';
        $fn_gbiblc = '';
    }

    if ($actsdbic == 0 or $actsdtic == 0) {
        $grwsdbic = '';
    } else {
        $grwsdbic = ($actsdbic / $actsdtic) * 100;
    }
    if ($grwsdbic > 100 and $grwsdbic == !'') {
        $ggrwsdbic = ($grwsdbic - 100) . '%';
        $bg_ggrwsdbic = '#0F0';
        $fn_ggrwsdbic = '#000';
    } elseif ($grwsdbic < 100 and $grwsdbic == !'') {
        $ggrwsdbic = '-' . (100 - $grwsdbic);
        $bg_ggrwsdbic = '#F00';
        $fn_ggrwsdbic = '#FFF';
    } else {
        $ggrwsdbic = '';
        $bg_ggrwsdbic = '';
        $fn_ggrwsdbic = '';
    }
    $url_pengolahan = 'pengolahan_pks_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=';
?>
    <div class="card-body pt-0" style="background:#FFF"> <!-- #4141E1 -->
        <div class="row">
            <div class="col-3">
                <h3 class="card-title" align="right" style="color:#000">
                    <span align="right" style="font-size:14px">Aktual Hi</span><br>
                    <span align="right" style="font-size:20px;color:#000">
                        <strong><?php echo ribu($acthic) ?></strong></span><br>
                    <span align="right" style="font-size:20px;background:<?php echo bg_grwn($psnhic) ?>;color:<?php echo fn_font($psnhic) ?>">
                        <strong><?php echo ribu($psnhic) ?> %<span style="background:<?php echo bg_grwn($psnhic) ?>;color:<?php echo fn_font($psnhic) ?>"> Bgt</span></strong></span>
                </h3>
                <h3 class="card-title" align="right" style="color:#000">
                    <span align="right" style="font-size:14px">Aktual sdHi</span><br>
                    <span align="right" style="font-size:20px;color:#000">
                        <strong><?php echo ribu($actsdhic) ?></strong></span><br>
                    <span align="right" style="font-size:20px;background:<?php echo bg_grwn($psnsdhic) ?>;color:<?php echo fn_font($psnsdhic) ?>">
                        <strong><?php echo ribu($psnsdhic) ?> %<span style="background:<?php echo bg_grwn($psnsdhic) ?>;color:<?php echo fn_font($psnsdhic) ?>"> Bgt</span></strong></span>
                </h3>
                <h3 class="card-title" align="right" style="color:#000">
                    <span align="right" style="font-size:14px">Aktual sdBi</span><br>
                    <span align="right" style="font-size:20px;color:#000">
                        <strong><?php echo ribu($actsdbic) ?></strong></span><br>
                    <span align="right" style="font-size:20px;background:<?php echo bg_grwn($psnsdbic) ?>;color:<?php echo fn_font($psnsdbic) ?>">
                        <strong><?php echo ribu($psnsdbic) ?> %<span style="background:<?php echo bg_grwn($psnsdbic) ?>;color:<?php echo fn_font($psnsdbic) ?>"> Bgt</span></strong></span>
                </h3>
            </div>

            <div class="col-9 text-center">
                <h6 class="card-title" style="color:#000">
                    <?php echo pst_plm($pst_plm) ?> Bi (Ton)
                </h6>
                <div id="grafik-palm-product"></div>
            </div>
        </div>
    </div>


    <div class="card-body pt-0" style="background:#FFF"> <!-- #4141E1 -->
        <div class="row">
            <h6 class="card-title text-left" style="color:#000">
                <span style="margin-left:15px"></span>
                <table style='border-collapse: collapse;' border='0' width="100%">
                    <td width="30px"></td>
                    <td>
                        <span style="margin-left:2px"></span>
                        <u>GROWTH <?php echo pst_plm($pst_plm) ?></u>
                    </td>
                    <td style="width:150px;">
                        <a target="_blank" href="<?= $url_pengolahan . plm_link($pst_plm) ?>" class="btn btn-danger">Link Detail</a>
                    </td>
                </table>
            </h6>
            <div class="col-3">
                <h3 class="card-title" align="right" style="color:#000">
                    <center>
                        <span style="font-size:15px;border:#000;color:#000"><?php echo $thn2 ?> vs <?php echo $thn1 ?></span>
                        <div class="lingkaran1 text-center" style="background:<?php echo bg_grwn($grwsdhic) ?>;color:<?php echo fn_font($grwsdhic) ?>">
                            <br><span style="font-size:30px"><?php echo round($ggrwsdhic, 1) ?>%</span><br>
                        </div>
                    </center>
                    <br><br><br>
                    <center>
                        <span style="font-size:15px;border:#000;color:#000"><?php echo $thn2 ?> vs <?php echo $thn1 ?></span>
                        <div class="lingkaran1 text-center" style="background:<?php echo bg_grwn($grwsdbic) ?>;color:<?php echo fn_font($grwsdbic) ?>">
                            <br><span style="font-size:30px"><?php echo round($ggrwsdbic, 1) ?>%</span><br>
                        </div>
                    </center>
            </div>

            <div class="col-9 text-center">
                <div id="grafik-palm-product-bar-bi"></div>
                <div id="grafik-palm-product-bar-sd"></div>
            </div>
        </div>
    </div>

    <?php
    $tgl_mulai2 = date("d-m-Y", strtotime('-31 day', strtotime($pi)));
    $tgl_akhir2 = date('t-m-Y', strtotime($tgl_mulai2));
    $tgl_mulai1 = date('01-m-Y', strtotime($pi));
    $tgl_akhir1 = date("d-m-Y", strtotime($pi));
    if (substr(substr($tgl_mulai1, 3, 2), 0, 1) == 0) {
        $xbln1 = substr(substr($tgl_mulai1, 3, 2), 1);
    } else {
        $xbln1 = substr($tgl_mulai1, 3, 2);
    }
    if (substr(substr($tgl_mulai2, 3, 2), 0, 1) == 0) {
        $xbln2 = substr(substr($tgl_mulai2, 3, 2), 1);
    } else {
        $xbln2 = substr($tgl_mulai2, 3, 2);
    }
    $xthn1 = substr($tgl_mulai1, 6, 4);
    $xthn2 = substr($tgl_mulai2, 6, 4);
    for ($ms2 = substr($tgl_mulai2, 0, 2); $ms2 <= substr($tgl_akhir2, 0, 2); $ms2++) {
        $fr2 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$xthn2' and periode='$xbln2' and tgl='$ms2' and ket<>'M' and ket<>'L' ");
        while ($f2 = mysqli_fetch_array($fr2)) {
            $result2[] = $f2;
        }
    }
    for ($ms1 = substr($tgl_mulai1, 0, 2); $ms1 <= substr($tgl_akhir1, 0, 2); $ms1++) {
        $fr1 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$xthn1' and periode='$xbln1' and tgl='$ms1' and ket<>'M' and ket<>'L' ");
        while ($f1 = mysqli_fetch_array($fr1)) {
            $result1[] = $f1;
        }
    }

    $data1 = array();
    $data2 = array();
    $hkea = mysqli_query($conn, "SELECT sum(CASE WHEN tahun='$thn1' and periode='$bln1' and ket='' THEN 1 ELSE 0 END) AS hke1 FROM db_tgl ");
    while ($r = mysqli_fetch_array($hkea)) {
        $hke1 = $r['hke1'];
    }
    $hkeb = mysqli_query($conn, "SELECT sum(CASE WHEN tahun='$thn2' and periode='$bln2' and ket='' THEN 1 ELSE 0 END) AS hke2 FROM db_tgl ");
    while ($r = mysqli_fetch_array($hkeb)) {
        $hke2 = $r['hke2'];
    }

    $bgt1 = mysqli_query($conn, "SELECT sum(total) as act0 FROM db_mill_sistem WHERE tahun='$xthn1' and periode='$xbln1' and " . $mshow . " and ket='Budget' and id_detail='$pst_plm' ");
    while ($nb0 = mysqli_fetch_array($bgt1)) {
        $budget1 = $nb0['act0'];
    }
    $bgt2 = mysqli_query($conn, "SELECT sum(total) as act0 FROM db_mill_sistem WHERE tahun='$xthn2' and periode='$xbln2' and " . $mshow . " and ket='Budget' and id_detail='$pst_plm' ");
    while ($nb0 = mysqli_fetch_array($bgt2)) {
        $budget2 = $nb0['act0'];
    }

    $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$xthn2' and periode='$xbln2'");
    $bgt = mysqli_query($conn, "SELECT * FROM db_mill_sistem WHERE tahun='$xthn2' and periode='$xbln2' and " . $mshow . " and ket='Budget' and id_detail='$pst_plm' ");
    $act = mysqli_query($conn, "SELECT * FROM db_mill_sistem WHERE tahun='$xthn2' and periode='$xbln2' and " . $mshow . " and ket='Aktual' and id_detail='$pst_plm' ");
    foreach ($result2 as $x2) {
        $tgl = 'tgl' . $x2['tgl'];
        while ($fr = mysqli_fetch_array($fr0)) {
            if ($fr['tgl'] == $x2['tgl']) {
                $ml = $fr['ket'];
            }
        }

        $a = $bgt->num_rows - 1;
        $hslbgt = 0;
        foreach ($bgt as $b => $r1) {
            $hslbgt += (float)$r1[$tgl];
            if ($b == $a) {
                $rbgt = $hslbgt;
            }
        }
        $c = $act->num_rows - 1;
        $hslact = 0;
        foreach ($act as $d => $r2) {
            $hslact += (float)$r2[$tgl];
            if ($d == $c) {
                $ract = $hslact;
            }
        }

        if ($ml == '') {
            array_push($data2, array('dtgl' => $x2['tgl'], 'dbgt' => round($budget2 / $hke2, 0), 'dact' => round($ract, 0)));
        }
    }

    $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$xthn1' and periode='$xbln1'");
    $bgt = mysqli_query($conn, "SELECT * FROM db_mill_sistem WHERE tahun='$xthn1' and periode='$xbln1' and " . $mshow . " and ket='Budget' and id_detail='$pst_plm' ");
    $act = mysqli_query($conn, "SELECT * FROM db_mill_sistem WHERE tahun='$xthn1' and periode='$xbln1' and " . $mshow . " and ket='Aktual' and id_detail='$pst_plm' ");
    foreach ($result1 as $x1) {
        $tgl = 'tgl' . $x1['tgl'];
        while ($fr = mysqli_fetch_array($fr0)) {
            if ($fr['tgl'] == $x1['tgl']) {
                $ml = $fr['ket'];
            }
        }

        $a = $bgt->num_rows - 1;
        $hslbgt = 0;
        foreach ($bgt as $b => $r1) {
            $hslbgt += (float)$r1[$tgl];
            if ($b == $a) {
                $rbgt = $hslbgt;
            }
        }
        $c = $act->num_rows - 1;
        $hslact = 0;
        foreach ($act as $d => $r2) {
            $hslact += (float)$r2[$tgl];
            if ($d == $c) {
                $ract = $hslact;
            }
        }

        if ($ml == '') {
            array_push($data1, array('dtgl' => $x1['tgl'], 'dbgt' => round($budget1 / $hke1, 0), 'dact' => round($ract, 0)));
        }
    }
    ?>
    <script>
        var options = {
            series: [{
                name: ' Budget',
                data: [<?php foreach ($data2 as $key => $v2) {
                            echo $v2['dbgt'] . ",";
                        }
                        foreach ($data1 as $key => $v1) {
                            echo $v1['dbgt'] . ",";
                        } ?>],
            }, {
                name: ' Aktual',
                data: [<?php foreach ($data2 as $key => $v2) {
                            echo $v2['dact'] . ",";
                        }
                        foreach ($data1 as $key => $v1) {
                            echo $v1['dact'] . ",";
                        } ?>]
            }],
            chart: {
                height: 250,
                type: 'area',
                toolbar: {
                    show: false
                },
            },
            display: false,
            markers: {
                size: 0
            },
            colors: ['#000', '#F00'],
            grid: {
                show: false
            },
            legend: {
                show: true
            },
            yaxis: {
                show: true
            },
            fill: {
                type: "gradient",
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.3,
                    opacityTo: 0.4,
                    stops: [0, 90, 100]
                }
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                curve: 'smooth',
                width: 2
            },
            legend: {
                position: 'bottom',
                horizontalAlign: 'right',
                offsetX: 0
            },
            xaxis: {
                type: 'date',
                lines: {
                    show: false
                },
                labels: {
                    show: true
                },
                categories: [<?php foreach ($data2 as $key => $v2) {
                                    echo $v2['dtgl'] . ",";
                                }
                                foreach ($data1 as $key => $v1) {
                                    echo $v1['dtgl'] . ",";
                                } ?>]
            },
            tooltip: {
                x: {
                    format: 'dd'
                },
            },
        };
        var chart = new ApexCharts(document.querySelector("#grafik-palm-product"), options);
        chart.render();
        //===================================================
        var options = {
            series: [{
                data: [<?php echo round($actsdhic) . ',' . round($actbitlc) ?>]
            }],
            chart: {
                type: 'bar',
                height: 150,
                toolbar: {
                    show: false
                },
            },
            colors: ['#33b2df', '#d4526e', '#f48024'],
            plotOptions: {
                bar: {
                    borderRadius: 4,
                    horizontal: true,
                    dataLabels: {
                        position: 'top',
                    },
                }
            },
            dataLabels: {
                enabled: true,
                offsetX: -6,
                style: {
                    fontSize: '12px',
                    colors: ['#fff']
                }
            },
            stroke: {
                show: true,
                width: 1,
                colors: ['#fff']
            },
            title: {
                text: 'AKTUAL sd HARI INI'
            },
            tooltip: {
                shared: true,
                intersect: false
            },
            xaxis: {
                categories: ['Bi <?php echo $thn1 ?>', 'Bi <?php echo $thn2 ?>'],
                labels: {
                    show: true
                }
            }
        };
        var chart = new ApexCharts(document.querySelector("#grafik-palm-product-bar-bi"), options);
        chart.render();
        //===================================================
        var options = {
            series: [{
                data: [<?php echo round($actsdbic) . ',' . round($actsdtic) //ribu($actsdbic).','.ribu($actsdtic) 
                        ?>]
            }],
            chart: {
                type: 'bar',
                height: 150,
                toolbar: {
                    show: false
                },
            },
            toolbar: {
                show: false
            },
            colors: ['#33b2df', '#f48024'],
            plotOptions: {
                bar: {
                    borderRadius: 4,
                    horizontal: true,
                    dataLabels: {
                        position: 'top',
                    },
                }
            },
            dataLabels: {
                enabled: true,
                offsetX: -6,
                style: {
                    fontSize: '12px',
                    colors: ['#fff']
                }
            },
            stroke: {
                show: true,
                width: 1,
                colors: ['#fff']
            },
            title: {
                text: 'AKTUAL sd BULAN INI'
            },
            tooltip: {
                shared: true,
                intersect: false
            },
            xaxis: {
                categories: ['Act <?php echo $thn1 ?>', 'Act <?php echo $thn2 ?>'],
                labels: {
                    show: true
                }
            }
        };
        var chart = new ApexCharts(document.querySelector("#grafik-palm-product-bar-sd"), options);
        chart.render();
        //===================================================
    </script>
<?php } ?>