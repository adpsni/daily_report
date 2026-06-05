<?php include 'index.php';
include 'fungsi.php';
include 'include.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
   </script>  ';
$time_sekarang = time();
$skr = date("Y-m-d", strtotime("-0 days", $time_sekarang));
$sekarang = substr($skr, 8, 2);

if (isset($_GET['bln'])) {
    $bln = $_GET['bln'];
} else {
    $bln = '';
}
if (isset($_GET['thn'])) {
    $thn1 = $_GET['thn'];
} else {
    $thn1 =  substr($skr, 0, 4);
}
if (substr(substr($skr, 5, 2), 0, 1) == 0) {
    $bulan = substr(substr($skr, 5, 2), 1);
} else {
    $bulan = substr($skr, 5, 2);
}
if (isset($_GET['bln'])) {
    $bln1 = $bln;
} else {
    $bln1 = $bulan;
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

$b1 = 'b' . $bln1;
if ($bln1 == 1) {
    $bln2 = '12';
    $thn2 = $thn1 - 1;
    $b2 = 'b' . $bln2;
} else {
    $bln2 = $bln1;
    $thn2 = $thn1;
    $b2 = 'b' . $bln2;
}
?>
<!-- <script src="../select2/jquery.min.js"></script>
<link rel="stylesheet" href="../select2/select2.min.css">
<script src="../select2/select2.min.js"></script> -->
<main id="main" class="main">
    <div id="zoom_content">
    <div class="pagetitle">
        <h1>NAMA PEJABAT</h1>
    </div><!-- End Page Title -->

    <div class="row">
        <div class="col-lg-12">
            <!-- Browser Default Validation -->
            <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">

                <div class="col-md-2">
                    <div class="input-group">
                        <span class="input-group-text" id="inunit">Unit</span>
                        <select name="pu" id="pu" class="form-control select2bs4">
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
                        <span class="input-group-text" id="inputGroupPrepend2">Bulan</span>
                        <select id="bln" name="bln" class="form-control select2bs4" required>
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
                        <select id="thn" name="thn" class="form-control select2bs4" required>
                            <option value="<?php echo $thn1 ?>" selected><?php echo $thn1 ?></option>
                            <option value="2022">2022</option>
                            <option value="2023">2023</option>
                            <option value="2024">2024</option>
                        </select>
                    </div>
                </div>

                <div class="col-2">
                    <button id="ganti" class="btn btn-primary">Kalkulasi</button>
                </div>

                <div class="col-md-3">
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


    <!-- <link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css"/>
<script type="text/javascript" src="DataTables/datatables.min.js"></script>  
                                           
<style>
.table-responsive>.fixed-column {
    position: absolute;
    display: inline-block;
    width: auto;
    border-right: 1px solid #ddd;
    background:#FFF;}
@media(min-width:768px) {
    .table-responsive>.fixed-column {
        display: none; } }
</style> -->


    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example" class="table table-hover table-bordered" width="100%">
                                <thead class="bg-primary">
                                    <tr class="text-white" style="border: 1px solid black">
                                        <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">UNIT</th>
                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="5">URAIAN</th>
                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2">PEJABAT</th>
                                        <?php //if($fullname=='fahrul.fauzi' or $fullname=='muhammad.nursani' or $fullname=='sutarno'){ 
                                        echo '<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="2">EDIT</th>';
                                        //} 
                                        ?>
                                    <tr class="text-white bg-primary" style="border: 1px solid black">
                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">LUAS<br>TOTAL</th>
                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">LUAS<br>TSM</th>
                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">JUMLAH<br>POKOK</th>
                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">SPH</th>
                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">RUT</th>
                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">NAMA</th>
                                        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">JABATAN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 0;
                                    if ($pu == 'BGA') {
                                        $rg = mysqli_query($conn, "SELECT * FROM db_region where rank='REG' or rank='AREA' order by bg ");
                                    } elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
                                        $rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok ");
                                    } elseif (substr($pu, 0, 3) == 'REG') {
                                        $rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or 
(rank='ESTATE' and reg='$pu') or (rank='DIVISI' and kkr='AKTIF' and rg='$pu') order by garis,wag ");
                                    } elseif (substr($pu, 0, 4) == 'Area') {
                                        $rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (ar='$pu' and em='ESTATE') or (ar='$pu' and em='DIVISI' and kkr='AKTIF') order by ar ");
                                    } elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
                                        $rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");
                                    }
                                    while ($tp = mysqli_fetch_array($rg)) {
                                        $region = $tp['nama_region'];
                                        $no++;


                                        $pj1 = mysqli_query($conn, "SELECT * FROM db_pejabat_unit where estate='$region' and tahun='$thn1' ");
                                        $pj2 = mysqli_query($conn, "SELECT * FROM db_pejabat_unit where estate='$region' and tahun='$thn2' ");

                                        // $cek_nilai = 0;
                                        // while ($f = mysqli_fetch_array($pj1)){ 
                                        //     if(strlen($f[$b1]) != 0){
                                        //         $cek_nilai++;
                                        //     }
                                        // }

                                        if (mysqli_num_rows($pj1) == 0) {
                                            $pj3 = $pj2;
                                        } else {
                                            $pj3 = $pj1;
                                        }
                                        while ($f = mysqli_fetch_array($pj3)) {
                                            if (strlen($f[$b1]) == 0) {
                                                $nik = $f[$b2];
                                            } else {
                                                $nik = $f[$b1];
                                            }
                                        }

                                        if ($nik == '') {
                                            $pejabat = '';
                                            $cek = '';
                                            $lihat = '';
                                            $pointer = '';
                                        } else {
                                            $nm = mysqli_query($conn, "SELECT * FROM db_pejabat where nik='$nik'  ");
                                            if (mysqli_num_rows($nm) == 0) {
                                                $pejabat = '';
                                                $cek = '';
                                            } else {
                                                while ($f = mysqli_fetch_array($nm)) {
                                                    $pejabat = $f['nama'];
                                                    $cek = $f['foto'];
                                                }
                                            }
                                            $lihat = '#lihat_foto';
                                            $pointer = 'pointer';
                                        }

                                        if ($region == 'KALTENG' or $region == 'KALBAR' or $region == 'RIAU') {
                                            $jabatan = 'Head Of Production Operation';
                                        } elseif (substr($region, 0, 3) == 'REG') {
                                            $jabatan = 'Regional Head';
                                        } elseif (substr($region, 0, 4) == 'Area') {
                                            $jabatan = 'Area Controller';
                                        } elseif (substr($region, 3, 1) == 'E' and substr($region, 4, 1) == '') {
                                            $jabatan = 'Estate Manager';
                                        } elseif (substr($region, 3, 1) == 'E' and substr($region, 4, 1) > 0) {
                                            $jabatan = 'Asisten Divisi';
                                        }

                                        $esum = esum($region);

                                        $tg = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and " . $esum . " and ket='Aktual' and id_detail='LTNM' THEN b1 ELSE 0 END) AS luas,
						SUM(CASE WHEN tahun='$thn1' and estate='$region' and ket='Aktual' and id_detail='RUTT' THEN b1 ELSE 0 END) AS rut,
						SUM(CASE WHEN tahun='$thn1' and " . $esum . " and ket='Aktual' and id_detail='LSTM' THEN b1 ELSE 0 END) AS lstm,
						SUM(CASE WHEN tahun='$thn1' and " . $esum . " and ket='Aktual' and id_detail='PKKT' THEN b1 ELSE 0 END) AS jpkk						
                                     FROM db_panen_bln  ");
                                        while ($l = mysqli_fetch_array($tg)) {
                                            $rut = $l['rut'];
                                            $luas = $l['luas'];
                                            $lstm = $l['lstm'];
                                            $jpkk = $l['jpkk'];
                                        }
                                        if ($lstm == 0 or $jpkk == 0) {
                                            $sph = 0;
                                        } else {
                                            $sph = $jpkk / $lstm;
                                        }

                                        if ($cek == 1) {
                                            $ada = '√';
                                            $warna_ada = '#00F';
                                        } elseif ($pejabat == 'Vacant') {
                                            $ada = '';
                                            $warna_ada = '#F00';
                                        } else {
                                            $ada = '';
                                            $warna_ada = '';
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
                                        } elseif (strlen($region) == 4 and  substr($pu, 0, 3) == 'REG') {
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
                                            <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($region); ?></td>
                                            <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                                                <?php if ($luas == 0) {
                                                    echo '';
                                                } else {
                                                    echo number_format($luas, 2);
                                                } ?></td>
                                            <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                                                <?php if ($lstm == 0) {
                                                    echo '';
                                                } else {
                                                    echo number_format($lstm, 2);
                                                } ?></td>
                                            <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                                                <?php if ($jpkk == 0) {
                                                    echo '';
                                                } else {
                                                    echo number_format($jpkk, 0);
                                                } ?></td>
                                            <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                                                <?php if ($sph == 0) {
                                                    echo '';
                                                } else {
                                                    echo number_format($sph, 0);
                                                } ?></td>
                                            <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>">
                                                <?php if ($rut == 0) {
                                                    echo '';
                                                } else {
                                                    echo number_format($rut, 2);
                                                } ?></td>
                                            <td class="td" data-bs-toggle="modal" href="<?php echo $lihat ?>" data-nik="<?php echo $nik ?>" data-nama="<?php echo $pejabat ?>" data-kode="<?php echo $region ?>" data-cda="<?php echo $cek ?>" style="vertical-align:middle;text-align:left;cursor:<?php echo $pointer ?>;background-color:<?php echo $bb ?>;color:<?php echo $warna_ada ?>"><?php echo $pejabat; ?></td>
                                            <td class="td" style="vertical-align:middle;text-align:left;background-color:<?php echo $bb ?>"><?php echo $jabatan . ' ' . $ada; ?></td>
                                            <?php //if($fullname=='fahrul.fauzi' or $fullname=='muhammad.nursani' or $fullname=='sutarno'){ 
                                            echo '<td class="td" style="vertical-align:middle;text-align:center;background-color:' . $bb . ';cursor:pointer" >
<input type="hidden" name="idnik' . $no . '" id="idnik' . $no . '" value="' . $nik . '"/>
<input type="hidden" name="idunt' . $no . '" id="idunt' . $no . '" value="' . $region . '"/>
<a data-id="row-' . $no . '" data-nik="' . $nik . '" href="javascript:editRow(' . $no . ');" title="Edit">Edit</a></td>';
                                            // } 
                                            ?>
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



    <!-- smallModal = modal-sm | large = modal-lg | Ekstra = modal-xl | Fullscreen = modal-fullscreen -->
    <div class="modal fade" id="lihat_foto" tabindex="-1">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Foto Pejabat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <form name="formupload" method="post" enctype="multipart/form-data" action="proses/proses_simpan_foto.php">

                        <div class="form-group">
                            <div class="row form-group">
                                <div class="col col-md-3">
                                    <label for="" class="col-sm-3 control-label">Unit</label>
                                    <input type="text" name="kode_unit" id="kode_unit" class="form-control" style="text-align:center" readonly />
                                    <input type="hidden" name="pu" id="pu" value="<?php echo $pu ?>" class="form-control" style="text-align:center" />
                                    <input type="hidden" name="bln1" id="bln1" value="<?php echo $bln1 ?>" class="form-control" style="text-align:center" />
                                </div>
                                <div class="col col-md-9">
                                    <label for="" class="col-sm-9 control-label">Nama</label>
                                    <input type="text" name="nama_pejabat" id="nama_pejabat" class="form-control" readonly />
                                </div>
                            </div>
                        </div>
                        <input name="file" type="file" accept="image/jpeg" class="form-control">
                        <p>Format foto [.jpeg]</p>

                        <input type="submit" name="upload" value="Upload" class="btn btn-primary">

                        <br><br>
                        <!-- Preview-->
                        <div class="form-group">
                            <div>
                                <img id='preview' width='465' height='460' style="border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 4px;">
                            </div>
                        </div>
                        <br>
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
      
        //onclick="startUpload();"
        function startUpload() {
            var
                kode =
                document.getElementById("kode_unit").value;
            var
                nama =
                document.getElementById("nama_pejabat").value;
            var
                foto =
                document.getElementById('foto').value;
            $.ajax({
                    type: 'post',
                    url: 'proses/proses_simpan_foto.php',
                    data: 'kode=' +
                        kode +
                        '&nama=' +
                        nama +
                        '&foto=' +
                        foto,
                    success: function(data) {
                        alert(kode +'-' + nama +' |data berhasil disimpan..');
                        }
                    });
            }
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('#lihat_foto').on('show.bs.modal', function(e) {
                blf = '../img/Blank_foto.png';
                ada = '../Foto/' + $(e.relatedTarget).data('nama') + '.jpeg';
                if ($(e.relatedTarget).data('cda') == 1) {
                    foto_pejabat = ada;
                } else {
                    foto_pejabat = blf;
                }
                document.getElementById("kode_unit").value = $(e.relatedTarget).data('kode');
                document.getElementById("nama_pejabat").value = $(e.relatedTarget).data('nama');
                document.getElementById("preview").src = foto_pejabat;
                //===================================================
                $.ajax({
                    type: 'post',
                    url: 'proses/posisi_jabatan.php',
                    data: 'thn=<?php echo $thn1 ?>&nik=' + $(e.relatedTarget).data('nik') + '&unit=' + $(e.relatedTarget).data('kode') + '&bln1=<?php echo $bln1 ?>',
                    success: function(data) {
                        $('.data-historis').html(data);
                    }
                });
                //===================================================	
            });
            //=========================================================== 	

            //=========================================================== 	
            $('#downloadX').click(function() {
                f = document.getElementById('export').value;
                if (f == '') {
                    document.getElementById('export').focus();
                } else {
                    if (f == 3) {
                        var url = "../pdf/createpdf?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>&file=" + f;
                        window.location.href = url;
                    } else {
                        var url = "../Excel/excel_tbl_prod_int?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>&ep=" + f;
                        window.location.href = url;
                    }
                }
            });
        });
    </script>

    <script>
        // $("#pu").select2();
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
                    left: 2
                },
                fixedHeader: {
                    header: true,
                    footer: true
                }
            });

            //var oTable = $('#example').dataTable();
            //new FixedHeader( oTable, { "bottom": true } );

            //var oTable2 = $('#example2').dataTable();
            //new FixedHeader( oTable2, { "bottom": true } );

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
            window.onload = function() {
                document.getElementById('pl2').disabled = true
            }
            $("#pi").change(function() {
                document.getElementById('pl2').disabled = false;
                var t = $(this).val();
                thn = t.substr(0, 4);
                bln = t.substr(5, 2);
                tgl = t.substr(8, 2) - 1;
                if (tgl == 0) {
                    tgl = '01';
                } else {
                    if (tgl <= 9) {
                        tgl = '0' + tgl;
                    } else {
                        tgl = tgl;
                    }
                }

                $("#pl2").val(thn + '-' + bln + '-' + tgl);
                $("#pl").val(thn + '-' + bln + '-' + tgl);
                $("#pu").val(document.getElementById('pu').val())
            });
            //--------------------------------------------------------
            $("#pl2").change(function() {
                var t = $(this).val();
                $("#pl").val(t);
            });
            //--------------------------------------------------------
        });
    </script>
    <script>
        function editRow(id) {
            if ('undefined' != typeof id) {
                var nik = document.getElementById("idnik" + id).value;
                var unt = document.getElementById("idunt" + id).value;
                var url = "tbl_pejabat_edit?usr=edit&nik=" + nik + "&unit=" + unt + "&bln=<?php echo $bln1 ?>&thn=<?php echo $thn1 ?>&pu=<?php echo $pu ?>";
                window.location.href = url;
            }
        }
    </script>