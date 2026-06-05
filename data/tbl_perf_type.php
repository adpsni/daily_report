<?php if (isset($_GET['c']) == 1) {
    include 'conn.php';
} else {
    include 'index.php';
}
include 'fungsi.php';
include 'include.php'; //include 'footer.php';
// echo '	<script type="text/javascript">
// 		var currURL = window.location.href;
// 		var url = (currURL.split(window.location.host)[1]).split("?")[0];
// 		window.history.pushState({}, document.title, url);
//     </script>  ';
$time_sekarang = date("Y-m-d", strtotime("-1 days", time()));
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

if (isset($_GET['ket']) == '') {
    $ket = 'QLHV';
} else {
    $ket = $_GET['ket'];
}
if (isset($_GET['tipe']) == '') {
    $tipe = $pu;
} else {
    $tipe = $_GET['tipe'];
}
if (isset($_GET['bln']) == '') {
    $bln1 = date('m', strtotime('-1 month', strtotime($time_sekarang)));
} else {
    $bln1 = $_GET['bln'];
}
if (isset($_GET['thn']) == '') {
    $thn1 = date('Y', strtotime('-0 year', strtotime($time_sekarang)));
} else {
    $thn1 = $_GET['thn'];
}
$thn2 = $thn1 - 1;
$bln1 = str_replace('b', '', $bln1);
if (substr($bln1, 0, 1) == 0) {
    $bln1 = substr($bln1, 1);
} else {
    $bln1 = $bln1;
}

if ($bln1 == 10) {
    $periode = 'OKTOBER';
} elseif ($bln1 == 11) {
    $periode = 'NOVEMBER';
} elseif ($bln1 == 12) {
    $periode = 'DESEMBER';
} else {
    $periode = bulan_angka($bln1);
}

$bi = 'b' . $bln1;
$sbi = sdbi($bln1);
?>

<?php //include 'slide_war_room.php'; 
$nf = str_replace("/daily_report/data/", "", $_SERVER['PHP_SELF']);
$nf2 = str_replace(".php", "", $nf);
$sld = mysqli_query($conn, "SELECT head FROM db_menu where file_link='$nf2' ");
while ($sl = mysqli_fetch_array($sld)) {
    $header = $sl['head'];
}
?>
<main id="main" class="main">
    <div id="zoom_content">

        <div class="pagetitle">
            <?php
            // if(isset($_GET['c'])==1){ 
            // echo ' <h1 style="font-family:Bernard MT Condensed; text-align:center">
            // <button class="btn btn-info" onclick="plus()"><i class="bi bi-zoom-in"></i> +</button>
            // '.$header.'
            // <button class="btn btn-info" onclick="minus()"><i class="bi bi-zoom-out"></i> --</button> </h1>';
            // }else{
            echo '<h1>' . $header . '</h1>';
            //} 
            ?>
        </div>

        <?php //if(isset($_GET['c'])==1){ }else{
        ?>
        <div class="row">
            <div class="col-lg-12">
                <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">

                    <div class="col-md-3">
                        <div class="input-group">
                            <span class="input-group-text" id="inputGroupPrepend2">Performance</span>
                            <select id="ket" name="ket" aria-describedby="inputGroupPrepend2" class="form-select" required>
                                <?php if ($ket == 'QLHV') {
                                    $ket2 = 'Harvesting';
                                } elseif ($ket == 'PSPT') {
                                    $ket2 = 'Spraying';
                                } elseif ($ket == 'PMMN') {
                                    $ket2 = 'Manuring';
                                } ?>
                                <option value="<?php echo $ket ?>" selected><?php echo $ket2 ?></option>
                                <option value="QLHV" <?php if ($ket == 'QLHV') {
                                                            echo 'disabled';
                                                        } else {
                                                            echo '';
                                                        } ?>>Harvesting</option>
                                <option value="PSPT" <?php if ($ket == 'PSPT') {
                                                            echo 'disabled';
                                                        } else {
                                                            echo '';
                                                        } ?>>Spraying</option>
                                <option value="PMMN" <?php if ($ket == 'PMMN') {
                                                            echo 'disabled';
                                                        } else {
                                                            echo '';
                                                        } ?>>Manuring</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="input-group">
                            <span class="input-group-text" id="inunit">Bulan</span>
                            <select id="bln" name="bln" aria-describedby="inputGroupPrepend2" class="form-select" required>
                                <option value="<?php echo $bln1 ?>" selected><?php echo $periode ?></option>
                                <option value="1" <?php if ($bln1 == 1) {
                                                        echo 'disabled';
                                                    } else {
                                                        echo '';
                                                    } ?>>JANUARI</option>
                                <option value="2" <?php if ($bln1 == 2) {
                                                        echo 'disabled';
                                                    } else {
                                                        echo '';
                                                    } ?>>FEBRUARI</option>
                                <option value="3" <?php if ($bln1 == 3) {
                                                        echo 'disabled';
                                                    } else {
                                                        echo '';
                                                    } ?>>MARET</option>
                                <option value="4" <?php if ($bln1 == 4) {
                                                        echo 'disabled';
                                                    } else {
                                                        echo '';
                                                    } ?>>APRIL</option>
                                <option value="5" <?php if ($bln1 == 5) {
                                                        echo 'disabled';
                                                    } else {
                                                        echo '';
                                                    } ?>>MEI</option>
                                <option value="6" <?php if ($bln1 == 6) {
                                                        echo 'disabled';
                                                    } else {
                                                        echo '';
                                                    } ?>>JUNI</option>
                                <option value="7" <?php if ($bln1 == 7) {
                                                        echo 'disabled';
                                                    } else {
                                                        echo '';
                                                    } ?>>JULI</option>
                                <option value="8" <?php if ($bln1 == 8) {
                                                        echo 'disabled';
                                                    } else {
                                                        echo '';
                                                    } ?>>AGUSTUS</option>
                                <option value="9" <?php if ($bln1 == 9) {
                                                        echo 'disabled';
                                                    } else {
                                                        echo '';
                                                    } ?>>SEPTEMBER</option>
                                <option value="10" <?php if ($bln1 == 10) {
                                                        echo 'disabled';
                                                    } else {
                                                        echo '';
                                                    } ?>>OKTOBER</option>
                                <option value="11" <?php if ($bln1 == 11) {
                                                        echo 'disabled';
                                                    } else {
                                                        echo '';
                                                    } ?>>NOVEMBER</option>
                                <option value="12" <?php if ($bln1 == 12) {
                                                        echo 'disabled';
                                                    } else {
                                                        echo '';
                                                    } ?>>DESEMBER</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="input-group">
                            <span class="input-group-text" id="inputGroupPrepend2">Tahun</span>
                            <select id="thn" name="thn" aria-describedby="inputGroupPrepend2" class="form-select" required>
                                <option value="<?php echo $thn1 ?>" selected><?php echo $thn1 ?></option>
                                <?php $q2 = mysqli_query($conn, "select * from db_work_quality_bln group by tahun order by tahun ");
                                while ($r = mysqli_fetch_array($q2)) {
                                    echo '<option value="' . $r['tahun'] . '" >' . $r['tahun'] . '</option>';
                                } ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="input-group">
                            <span class="input-group-text" id="inputGroupPrepend2">Unit Kerja</span>
                            <select name="pu" id="pu" class="form-select" aria-describedby="inputGroupPrepend2" required>
                                <option value="<?php echo $pu ?>" selected><?php echo uk($pu) ?></option>
                                <?php $q2 = mysqli_query($conn, "select * from db_region where em='BGA' or em='REGION' or em='ESTATE' ");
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

                    <div class="col-1">
                        <button id="ganti" class="btn btn-primary">Kalkulasi</button>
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
                                <a id="download" name="download"><img src="../img/download.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>
                        </div>
                    </div>

                </form>
            </div>
        </div>
        <?php //} 
        ?>


        <?php //if(isset($_GET['c'])==''){ 
        ?>


        <link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css" />
        <script type="text/javascript" src="DataTables/datatables.min.js"></script>
        <script type="text/javascript" src="DataTables/jquery.dataTables.js"></script>
        <?php //} 
        ?>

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
        $tp = array();
        if (substr($pu, 0, 3) == 'BGA') {
            $fln = 1;
        } elseif (substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
            $fln = 2;
        } elseif (substr($pu, 0, 3) == 'REG') {
            $fln = 3;
        } elseif (substr($pu, 0, 3) == 'Are') {
            $fln = 4;
        } elseif (substr($pu, 3, 1) == 'E') {
            $fln = 5;
        }

        //$tp = array('PROVINSI', 'REGION', 'AREA', 'ESTATE','DIVISI');
        $tp = array('REGION', 'AREA', 'ESTATE', 'DIVISI');
        $data = array();
        foreach ($tp as $item) {
            //if($pu=='BGA' and $item=='PROVINSI'){$whr = "a.lokasi<>'' and a.rank='LOK' ";}
            if ($pu == 'BGA' and $item == 'REGION') {
                $whr = "a.lokasi<>'' and a.rank='REG' ";
            } elseif ($pu == 'BGA' and $item == 'AREA') {
                $whr = "a.lokasi<>'' and a.rank='AREA' ";
            } elseif ($pu == 'BGA' and $item == 'ESTATE') {
                $whr = "a.lokasi<>'' and a.rank='ESTATE' ";
            } elseif ($pu == 'BGA' and $item == 'DIVISI') {
                $whr = "a.lokasi<>'' and a.rank='DIVISI' and a.kkr='AKTIF' ";
            } elseif ((substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') and $item == 'REGION') {
                $whr = "a.lokasi='$pu' and a.rank='REG' ";
            } elseif ((substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') and $item == 'AREA') {
                $whr = "a.lokasi='$pu' and a.rank='AREA' ";
            } elseif ((substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') and $item == 'ESTATE') {
                $whr = "a.lokasi='$pu' and a.rank='ESTATE' ";
            } elseif ((substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') and $item == 'DIVISI') {
                $whr = "a.lokasi='$pu' and a.rank='DIVISI' and a.kkr='AKTIF' ";
            } elseif (substr($pu, 0, 3) == 'REG' and $item == 'AREA') {
                $whr = "a.rg='$pu' and a.rank='AREA' ";
            } elseif (substr($pu, 0, 3) == 'REG' and $item == 'ESTATE') {
                $whr = "a.rg='$pu' and a.rank='ESTATE' ";
            } elseif (substr($pu, 0, 3) == 'REG' and $item == 'DIVISI') {
                $whr = "a.rg='$pu' and a.rank='DIVISI' and a.kkr='AKTIF' ";
            } elseif (substr($pu, 0, 3) == 'Are' and $item == 'ESTATE') {
                $whr = "a.ar='$pu' and a.rank='ESTATE' ";
            } elseif (substr($pu, 0, 3) == 'Are' and $item == 'DIVISI') {
                $whr = "a.ar='$pu' and a.rank='DIVISI' and a.kkr='AKTIF' ";
            } elseif (substr($pu, 3, 1) == 'E' and $item == 'DIVISI') {
                $whr = "left(a.nama_region,4)='$pu' and a.rank='DIVISI' and a.kkr='AKTIF' ";
            }

            $dbl = mysqli_query($conn, "SELECT * FROM db_work_quality_bln WHERE tahun='$thn1' and id_detail='$ket' ");
            $ck = mysqli_query($conn, "SELECT 
    a.lokasi, 
    a.rg, 
    a.ar, 
    a.nama_region,
    b.$bi as nik, 
    c.nama_tampil, 
    c.foto 
    FROM db_region a 
    left join db_pejabat_unit b on b.tahun=$thn1 and b.estate=a.nama_region
    left join db_pejabat c      on b.$bi=c.nik 
    where $whr  ");
            foreach ($ck as $list) {
                $sbi = 0;
                $jl = 0;
                for ($i = 1; $i <= $bln1; $i++) {
                    $bj = 'b' . $i;
                    foreach ($dbl as $k => $v) {
                        if ($v['estate'] == strtoupper($list['nama_region'])) {
                            if ($v[$bj] > 0) {
                                $sbi += $v[$bj];
                                $jl++;
                            }
                        }
                    }
                }
                if ($sbi == 0 && $jl == 0) {
                    $ttl = 0;
                } else {
                    $ttl = $sbi / $jl;
                }
                $ls = mysqli_query($conn, "SELECT 
        b1,b2,b3,b4,b5,b6,b7,b8,b9,b10,b11,b12, $bi as b13
        FROM db_work_quality_bln WHERE tahun='$thn1' and id_detail='$ket' and estate='$list[nama_region]' ");
                $f = mysqli_fetch_array($ls);
                $data[$list['nama_region']] = [
                    $f['b1'],
                    $f['b2'],
                    $f['b3'],
                    $f['b4'],
                    $f['b5'],
                    $f['b6'],
                    $f['b7'],
                    $f['b8'],
                    $f['b9'],
                    $f['b10'],
                    $f['b11'],
                    $f['b12'],
                    $f['b13'],
                    $ttl,
                    $item,
                    $list['ar'],
                    $list['rg'],
                    $list['nik'],
                    $list['nama_tampil'],
                    $jl,
                    $list['foto']
                ];
            }
        }
        arsort($data);
        ?>

        <!-- <table>
<tr>
    <th>Data</th>
    <th>Value</th>
</tr> -->

        <?php
        // foreach ($data as $key => $values) {
        //     echo "<tr>";
        //     echo "<td>$key</td>";
        //     foreach ($values as $value) {
        //         echo "<td>$value</td>";
        //     }
        // echo "</tr>";
        // }
        ?>

        </table>


        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">

                            <ul class="nav nav-tabs nav-pills mb-3" id="pills-tab" role="tablist">
                                <?php
                                $n = 0;
                                foreach ($tp as $item) {
                                    $n++;
                                    if ($n == 1) {
                                        $ac = 'active';
                                    } else {
                                        $ac = '';
                                    } ?>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link <?php echo $ac ?>" id="pills-<?php echo $n ?>-tab" data-bs-toggle="pill" data-bs-target="#fill-<?php echo $n ?>" type="button" role="tab" aria-controls="pills-<?php echo $n ?>" aria-selected="true"><?php echo $item; ?></button>
                                    </li>
                                <?php
                                } ?>
                            </ul>

                            <div class="tab-content pt-<?php echo $n ?>" id="myTabContent">
                                <?php
                                $nt = 0;
                                foreach ($tp as $item) {
                                    $nt++;
                                    if ($nt == 1) {
                                        $ac = 'active';
                                    } else {
                                        $ac = '';
                                    } ?>
                                    <div class="tab-pane fade show <?php echo $ac ?>" id="fill-<?php echo $nt ?>" role="tabpanel" aria-labelledby="<?php echo $nt ?>-tab">
                                        <div class="table-responsive">
                                            <table id="example<?php echo $nt ?>" class="table-hover table-bordered" width="100%">
                                                <thead class="bg-primary">
                                                    <tr class="text-white" style="border: 1px solid black">
                                                        <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center">No</th>
                                                        <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center; width:100px">Unit</th>
                                                        <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center">Nama<br>Pejabat</th>
                                                        <?php for ($i = 1; $i <= 12; $i++) {
                                                            if ($i == 10) {
                                                                $i2 = 'OKT';
                                                            } elseif ($i == 11) {
                                                                $i2 = 'NOV';
                                                            } elseif ($i == 12) {
                                                                $i2 = 'DES';
                                                            } else {
                                                                $i2 = ba($i);
                                                            } ?>
                                                            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $i2 ?></th>
                                                        <?php } ?>
                                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Bi</th>
                                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">sdBi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $no = 0;
                                                    foreach ($data as $key => $values) {
                                                        if ($values[14] == $item) {
                                                            $no++; ?>
                                                            <tr>
                                                                <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background:#FFF;white-space: nowrap"><?php echo $no; ?></td>
                                                                <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background:#FFF;white-space: nowrap"><?php echo uk($key); ?></td>
                                                                <td class="td" style="position:sticky;left:0;z-index:2;width:300px;vertical-align:middle;text-align:left;background:#FFF;cursor:pointer;white-space: nowrap; 
                color:<?php if ($values[20] == 1) {
                                                                echo '#00F';
                                                            } else {
                                                                echo '';
                                                            } ?>" data-bs-toggle="modal" href="#lihat_foto" data-nik="<?php echo $values[17] ?>" data-nama="<?php echo $values[18] ?>" data-region="<?php echo $values[16] ?>" data-area="<?php echo uk($values[15]) ?>" data-unit="<?php echo $key ?>" data-cda="<?php echo $values[20] ?>">
                                                                    <?php echo $values[18] ?></td>
                                                                <?php
                                                                $v = 0;
                                                                foreach ($values as $value) {
                                                                    $v++;
                                                                    if ($v <= 14) {
                                                                        if ($v > $bln1 && $v < 13) {
                                                                            $wb0 = '';
                                                                            $wf0 = $hitam;
                                                                        } else {
                                                                            if ($value > 0 && $value <= 50) {
                                                                                $wb0 = $merah;
                                                                                $wf0 = $putih;
                                                                            } //Poor // Merah
                                                                            elseif ($value > 50 && $value <= 70) {
                                                                                $wb0 = $kuning;
                                                                                $wf0 = $hitam;
                                                                            } //Fair // Kuning
                                                                            elseif ($value > 70 && $value <= 80) {
                                                                                $wb0 = $lime;
                                                                                $wf0 = $hitam;
                                                                            } //Satisfactory // Kuning Tua
                                                                            elseif ($value > 80 && $value <= 90) {
                                                                                $wb0 = $hijau;
                                                                                $wf0 = $hitam;
                                                                            } //Good // Biru
                                                                            elseif ($value > 90 && $value <= 1000) {
                                                                                $wb0 = $biru;
                                                                                $wf0 = $putih;
                                                                            } //Excellent // Hijau	
                                                                            else {
                                                                                $wb0 = '';
                                                                                $wf0 = $hitam;
                                                                            }
                                                                        }    ?>
                                                                        <td class="td" style="vertical-align:middle;text-align:right;background:<?php echo $wb0 ?>;color:<?php echo $wf0 ?>">
                                                                        <?php
                                                                        if ($v > $bln1 && $v < 13) {
                                                                            echo '';
                                                                        } else {
                                                                            if ($value > 0) {
                                                                                echo number_format($value, 2, ',', ',');
                                                                            } else {
                                                                                echo '';
                                                                            }
                                                                        }
                                                                    } ?></td>
                                                                    <?php
                                                                }

                                                                    ?>
                                                            </tr>
                                                    <?php
                                                        }
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                <?php
                                } ?>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- smallModal = modal-sm | large = modal-lg | Ekstra = modal-xl | Fullscreen = modal-fullscreen | modal-dialog-scrollable -->
        <div class="modal fade" id="lihat_foto" tabindex="-1">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="Hdr"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <form name="formupload" enctype="multipart/form-data">

                            <div class="form-group">
                                <div class="row form-group">
                                    <div class="col col-md-4">
                                        <input type="text" name="kode_region" id="kode_region" class="form-control" style="text-align:center" readonly />
                                    </div>
                                    <div class="col col-md-4">
                                        <input type="text" name="kode_area" id="kode_area" class="form-control" style="text-align:center" readonly />
                                    </div>
                                    <div class="col col-md-4">
                                        <input type="text" name="kode_unit" id="kode_unit" class="form-control" style="text-align:center" readonly />
                                    </div>
                                </div>
                            </div>
                            <!-- Preview-->
                            <div class="form-group">
                                <div>
                                    <img id='preview' width='465' height='460' style="border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 4px;">
                                </div>
                            </div>
                            <div class="data-historis"></div>
                        </form>

                    </div>
                    <div class="modal-footer">
                        <input type="text" name="tutup" value="Close" class="btn btn-danger" data-bs-dismiss="modal" readonly>
                    </div>
                </div>
            </div>
        </div><!-- End Disabled Backdrop Modal-->
    </div>
</main>

<script type="text/javascript">
    $(document).ready(function() {

        $('#download').click(function() {
            f = document.getElementById('export').value;
            if (f == '') {
                document.getElementById('export').focus();
            } else {
                var url = "../Excel/excel_tbl_perf_type?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>&ep=" + f;
                window.location.href = url;
            }
        });
        //============================	
        $('#lihat_foto').on('show.bs.modal', function(e) {
            blf = '../img/Blank_foto.png';
            ada = '../Foto/' + $(e.relatedTarget).data('nama') + '.jpeg';
            if ($(e.relatedTarget).data('cda') == 1) {
                foto_pejabat = ada;
            } else {
                foto_pejabat = blf;
            }
            document.getElementById("kode_region").value = $(e.relatedTarget).data('region');
            document.getElementById("kode_area").value = $(e.relatedTarget).data('area');
            document.getElementById("kode_unit").value = $(e.relatedTarget).data('unit');
            document.getElementById("preview").src = foto_pejabat;
            $("#Hdr").children().remove().end().append('<h5>Pejabat [' + $(e.relatedTarget).data('unit') + ']</h5>');
            //===================================================
            $.ajax({
                type: 'post',
                url: 'proses/posisi_jabatan_detail.php',
                data: 'thn=<?php echo $thn1 ?>&unit=' + $(e.relatedTarget).data('unit') + '&ket=<?php echo $ket ?>&sts=perf',
                success: function(data) {
                    $('.data-historis').html(data);
                }
            });
            //===================================================	
        });
    });
</script>

<script>
    $(document).ready(function() { //position:"fixed",top:0
        var t1 = $('#example1').DataTable({
            "aLengthMenu": [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],
            "iDisplayLength": 50,
            //'columnDefs': [ { 'targets': [2,3], 'orderable': false, }],
            columnDefs: [{
                searchable: false,
                orderable: false,
                targets: [0, 1, 2],
            }, ],
            order: [
                [16, 'DESC']
            ],
        });
        t1.on('order.dt search.dt', function() {
            let i = 1;
            t1.cells(null, 0, {
                search: 'applied',
                order: 'applied'
            }).every(function(cell) {
                this.data(i++);
            });
        }).draw();
        //=================================================	
        var t2 = $('#example2').DataTable({
            "aLengthMenu": [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],
            "iDisplayLength": 50,
            columnDefs: [{
                searchable: false,
                orderable: false,
                targets: [0, 1, 2],
            }, ],
            order: [
                [16, 'DESC']
            ],
        });
        t2.on('order.dt search.dt', function() {
            let i = 1;
            t2.cells(null, 0, {
                search: 'applied',
                order: 'applied'
            }).every(function(cell) {
                this.data(i++);
            });
        }).draw();
        //=================================================	
        var t3 = $('#example3').DataTable({
            "aLengthMenu": [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],
            "iDisplayLength": 50,
            columnDefs: [{
                searchable: false,
                orderable: false,
                targets: [0, 1, 2],
            }, ],
            order: [
                [16, 'DESC']
            ],
        });
        t3.on('order.dt search.dt', function() {
            let i = 1;
            t3.cells(null, 0, {
                search: 'applied',
                order: 'applied'
            }).every(function(cell) {
                this.data(i++);
            });
        }).draw();
        //=================================================	
        var t4 = $('#example4').DataTable({
            "aLengthMenu": [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],
            "iDisplayLength": 50,
            columnDefs: [{
                searchable: false,
                orderable: false,
                targets: [0, 1, 2],
            }, ],
            order: [
                [16, 'DESC']
            ],
        });
        t4.on('order.dt search.dt', function() {
            let i = 1;
            t4.cells(null, 0, {
                search: 'applied',
                order: 'applied'
            }).every(function(cell) {
                this.data(i++);
            });
        }).draw();
        //=================================================	
        var t5 = $('#example5').DataTable({
            "aLengthMenu": [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],
            "iDisplayLength": 50,
            columnDefs: [{
                searchable: false,
                orderable: false,
                targets: [0, 1, 2],
            }, ],
            order: [
                [16, 'DESC']
            ],
        });
        t5.on('order.dt search.dt', function() {
            let i = 1;
            t5.cells(null, 0, {
                search: 'applied',
                order: 'applied'
            }).every(function(cell) {
                this.data(i++);
            });
        }).draw();
        //=================================================	



        //    var table = $('#example1').DataTable( {
        //        "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        //        "iDisplayLength": 50,  		
        //		bSort: true,fixedColumns: true,fixedColumns: {left: 3 },		
        //        fixedHeader: {header: true,footer: true} } );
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
        //var $table = $('.table');
        //var $fixedColumn = $table.clone().insertBefore($table).addClass('fixed-column');

        //$fixedColumn.find('th:not(:first-child),td:not(:first-child)').remove();

        //$fixedColumn.find('tr').each(function (i, elem) {
        //    $(this).height($table.find('tr:eq(' + i + ')').height());
        //});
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