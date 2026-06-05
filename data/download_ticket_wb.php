<?php
    include 'index.php';
    include 'conn.php';
    include 'fungsi_new.php';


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
$pu0 = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE (nama_provinsi='$pu' or class='$pu' or nama_region='$pu' or nama_unit='$pu') AND kelompok='Estate'");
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

// $tab_id = $_GET['tab_id'];
$directoryURI = $_SERVER['REQUEST_URI'];
$queryString = parse_url($directoryURI, PHP_URL_QUERY);
parse_str($queryString, $queryParams);
$tab_id = isset($queryParams['tab_id']) ? $queryParams['tab_id'] : null;
?>
<style>
    .gradient {

        background: rgb(255, 255, 255);
        background: linear-gradient(90deg, rgba(255, 255, 255, 1) 45%, rgba(227, 241, 157, 1) 81%);
        font-weight: bold;
        color: #007bff;
    }
</style>
<link rel="stylesheet" href="../include/select2/css/select2.min.css">
<link rel="stylesheet" href="../include/select2-bootstrap4-theme/select2-bootstrap4.min.css">
<script src="../include/select2/js/select2.full.min.js"></script>

<link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>

<link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css" />
<script type="text/javascript" src="DataTables/datatables.min.js"></script>

<style type="text/css">
    div.ui-datepicker {
        font-size: 16px;
        text-align: center;
    }

    :root {
        --col1-width: 0;
        --col2-width: 0;
        --col3-width: 0;
    }

    .td1 {
        position: sticky;
        left: 0;
        z-index: 0;
        vertical-align: middle;
        text-align: center;
        background-color: #f4f4f4;
        width: var(--col1-width);
    }

    .td2 {
        position: sticky;
        left: var(--col1-width);
        z-index: 0;
        vertical-align: middle;
        text-align: left;
        background-color: #f4f4f4;
        width: var(--col2-width);
    }

    .td3 {
        position: sticky;
        left: calc(var(--col1-width) + var(--col2-width));
        z-index: 0;
        vertical-align: middle;
        text-align: center;
        background-color: #f4f4f4;
        width: var(--col3-width);
    }

    .unit {
        position: sticky;
        left: 0;
        z-index: 0;
        vertical-align: middle;
        text-align: center;
        background-color: #f4f4f4;
        width: var(--col1-width);
    }

    .angkut {
        position: sticky;
        left: var(--col1-width);
        z-index: 0;
        vertical-align: middle;
        text-align: left;
        background-color: #f4f4f4;
        width: var(--col2-width);
    }

    .ket {
        position: sticky;
        left: calc(var(--col1-width) + var(--col2-width));
        z-index: 0;
        vertical-align: middle;
        text-align: center;
        background-color: #f4f4f4;
        width: var(--col3-width);
    }
    /* .table-responsive>.fixed-column {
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
    } */
</style>

<input type="hidden" id="region" value="<?= $pu ?>">
<input type="hidden" id="tgl_hi" value="<?= $pi ?>">
<input type="hidden" id="tgl_hl" value="<?= $pl ?>">
<main id="main" class="main">
    <div id="zoom_content">

        <div class="pagetitle mt-5 text-center mb-5">
            <h1>Download Ticket WB</h1>
        </div><!-- End Page Title -->

        <div class="row justify-content-center mb-4">
            <div class="col-md-3 mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text">Unit Kerja</span>
                    <select name="pu" id="pu" class="form-control select2bs4">
                        <option value="<?php echo $pu ?>"><?php echo uk($pu) ?></option>
                        <option value="BGA">BGA</option>
                        <?php
                        $tahun_sekarang = date('Y');
                        echo '<optgroup label="LOKASI" >';
                        $q2 = mysqli_query($conn_master, "SELECT nama_provinsi as nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' GROUP BY nama_provinsi ORDER BY id_provinsi");
                        while ($r = mysqli_fetch_array($q2)) {
                            if ($pu == $r['nama_region']) {
                                $f = 'disabled';
                            } else {
                                $f = '';
                            }
                            echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
                        }
                        echo '</optgroup>';
                        echo '<optgroup label="MDO" >';
                        $q2 = mysqli_query($conn_master, "SELECT class as nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' GROUP BY class");
                        while ($r = mysqli_fetch_array($q2)) {
                            if ($pu == $r['nama_region']) {
                                $f = 'disabled';
                            } else {
                                $f = '';
                            }
                            echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
                        }
                        echo '</optgroup>';
                        echo '<optgroup label="REGION" >';
                        $q2 = mysqli_query($conn_master, "SELECT nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' GROUP BY nama_region ORDER BY id_region");
                        while ($r = mysqli_fetch_array($q2)) {
                            if ($pu == $r['nama_region']) {
                                $f = 'disabled';
                            } else {
                                $f = '';
                            }
                            echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
                        }
                        echo '</optgroup>';
                        echo '<optgroup label="AREA" >';
                        $q2 = mysqli_query($conn, "select nama_region from db_region where rank='AREA' ");
                        while ($r = mysqli_fetch_array($q2)) {
                            if ($pu == $r['nama_region']) {
                                $f = 'disabled';
                            } else {
                                $f = '';
                            }
                            echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
                        }
                        echo '</optgroup>';
                        // echo '<optgroup label="ESTATE" >';
                        // $q2 = mysqli_query($conn, "select nama_region from db_region where rank='ESTATE' ");
                        // while ($r = mysqli_fetch_array($q2)) {
                        //   if ($pu == $r['nama_region']) {
                        //     $f = 'disabled';
                        //   } else {
                        //     $f = '';
                        //   }
                        //   echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . " $f>" . uk($r['nama_region']) . '</option>';
                        // }
                        // echo '</optgroup>';
                        ?>
                    </select>
                </div>
            </div>

            <div class="col-md-3">
                <div class="input-group">
                    <span class="input-group-text">Tanggal Laporan</span>
                    <input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
                </div>
            </div>

        </div>

        <div class="row d-flex ">
            <div class="input-group mb-3 justify-content-center">
                <span class="input-group-text">Download Tiket WB TBS Internal</span>
                <span class="input-group-text">
                    <a id="download" name="download"><img src="../img/excel-icon.jpeg" class="fa-align-center" style="cursor:pointer; width:17px; height:17px"></a>
                </span>
            </div>

            <div class="input-group mb-3 justify-content-center">
                <span class="input-group-text">Download Tiket WB TBS Eksternal</span>
                <span class="input-group-text">
                    <a id="download2" name="download2"><img src="../img/excel-icon.jpeg" class="fa-align-center" style="cursor:pointer; width:17px; height:17px"></a>
                </span>
            </div>





        </div>

    </div>
</main>

<script type="text/javascript">
    $(document).ready(function() {
        changeURL("download_tiket_wb");
        $('#download').click(function() {
            var pi = $('#pi').val();
            var pu = $('#pu').val();
            console.log('PU', pu, pi);

            var url = "admin/excel/excel-wb-mill-internal?pu=" + pu + "&pi=" + pi
            window.location.href = url;
        });
        $('#download2').click(function() {
            var pi = $('#pi').val();
            var pu = $('#pu').val();
            var url = "admin/excel/excel-wb-mill-eksternal?pu=" + pu + "&pi=" + pi
            window.location.href = url;
        });
    });

    function getParameterValue(parameterName) {
        var url = window.location.href;
        var index = url.indexOf("?");
        var paramString = index !== -1 ? url.substring(index + 1) : '';
        var params = paramString.split("&");
        for (var i = 0; i < params.length; i++) {
            var pair = params[i].split("=");
            if (pair[0] === parameterName) {
                return pair[1];
            }
        }
        return null;
    }

    function changeURL(id) {
        var pu_val = getParameterValue("pu");
        var pi_val = getParameterValue("pi");
        var pl_val = getParameterValue("pl");
        var tabIdValue = getParameterValue("tab_id");
        var pu = $("#pu").val();
        var pi = $("#pi").val();
        var dateComponents = pi.split("-");
        var day = parseInt(dateComponents[0], 10);
        var month = parseInt(dateComponents[1], 10) - 1;
        var year = parseInt(dateComponents[2], 10);
        var parsedDate = new Date(year, month, day);
        parsedDate.setDate(parsedDate.getDate() - 1);
        var pl = ("0" + parsedDate.getDate()).slice(-2) + "-" + ("0" + (parsedDate.getMonth() + 1)).slice(-2) + "-" + parsedDate.getFullYear();

        $('#region').val(pu)
        $('#tgl_hi').val(pi)
        $('#tgl_hl').val(pl)
        var currentURL = window.location.href;
        var newURL = currentURL
            .replace(new RegExp(pu_val, 'g'), pu)
            .replace(new RegExp(pi_val, 'g'), pi)
            .replace(new RegExp(pl_val, 'g'), pl)
            .replace(new RegExp(tabIdValue, 'g'), id);
        // window.location.href = newURL;
        history.pushState(null, null, newURL);
        $('a.navUrl').each(function() {
            var href = $(this).attr('href');
            var newHref = href.replace(/pu=[^&]*/, 'pu=' + pu)
                .replace(/pi=[^&]*/, 'pi=' + pi)
                .replace(/pl=[^&]*/, 'pl=' + pl);
            $(this).attr('href', newHref); // Atur href yang baru
        });
    }
</script>


<script type="text/javascript">
    $(document).ready(function() {
        var tanggalSekarang = new Date();
        var tahunSekarang = tanggalSekarang.getFullYear();
        $("#pi").datepicker({
            dateFormat: "dd-mm-yy",
            changeMonth: true,
            changeYear: true,
            beforeShowDay: function(date) {
                if (date.getFullYear() <= tahunSekarang) {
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
                if (date.getFullYear() <= tahunSekarang) {
                    return [true, ''];
                } else {
                    return [false, '', 'Unavailable'];
                }
            },
        });
    });

    $(function() {
        $('.select2').select2()
        $('.select2bs4').select2({
            theme: 'bootstrap4'
        })
    });
</script>