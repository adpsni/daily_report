<?php include 'index.php';
include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
   </script>  ';
$time_sekarang = time();
$tahun_sekarang = date("Y");
if (isset($_POST['tgl']) == '') {
    $pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
    $pi = $_POST['tgl'];
}
$w0 = substr($pi, 0, 2);
$xb0 = substr($pi, 3, 2);
$thn1 = substr($pi, 6, 4);
$thn2 = $thn1 - 1;
if (substr($w0, 0, 1) == 0) {
    $ptg1 = 'tgl' . substr($w0, 1);
} else {
    $ptg1 = 'tgl' . $w0;
}
if (substr($xb0, 0, 1) == 0) {
    $bln1 = substr($xb0, 1);
} else {
    $bln1 = $xb0;
}

$tgl_upload = date("Y-m-d H:i:s");


?>
<script type="text/javascript" src="../Excel/excel-reader-html/xlsx.full.min.js"></script>
<link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../JQuery/jquery-1.9.1.js"></script>
<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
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

    input[type="checkbox"] {
        transform: scale(1.5);
        /* ubah 1.5 menjadi ukuran yang diinginkan */
    }
</style>
<main id="main" class="main">
    <div id="zoom_content">
        <div class="pagetitle">
            <h1 class="mb-2">A5. Harvesting Management</h1>
            <span>
                Save As file Upload sebelumnya dengan extensi xls menjadi xlsx
            </span>
        </div><!-- End Page Title  accept=".xlsx, .xls, .csv" -->

        <div class="row">
            <div class="col-lg-12">
                <form class="row g-2" name="form_upload" id="form_upload" action="<?php echo $_SERVER['REQUEST_URI'] ?>" onSubmit="return validateForm()" method="post" enctype="multipart/form-data">
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="file" id="ambil" name="ambil" class="form-control" aria-describedby="inputGroupPrepend2" accept=".xlsx">
                            <input type="hidden" id="tahun" name="tahun" value="">
                            <input type="hidden" id="periode" name="periode" value="">
                            <input type="hidden" id="ket" name="ket" value="">
                            <input type="hidden" id="row" name="row" value="">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="input-group">
                            <span class="input-group-text" id="inputGroupPrepend2">Tanggal Transaksi Laporan</span>
                            <input type="text" name="tgl" id="tgl" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Unit Kerja</span>
                            <select name="pu" id="pu" class="form-control select2bs4" style="width:100%">
                                <option value="">--Pilih--</option>
                                <?php
                                $tahun_sekarang = date('Y');
                                echo '<optgroup label="REGION" >';
                                $q2 = mysqli_query($conn_master, "SELECT nama_region FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate' AND status = 'Y' GROUP BY nama_region ORDER BY id_region");
                                while ($r = mysqli_fetch_array($q2)) {

                                    echo '<option value=' . $r['nama_region'] . ' data-subtext=' . $r['nama_region'] . ">" . uk($r['nama_region']) . '</option>';
                                }

                                ?>
                            </select>
                        </div>
                        <small id="pu-error" class="text-danger d-none">Unit Kerja tidak boleh kosong</small>
                    </div>
                    <div class="col-2" style="display:none">
                        <input name="upload" type="submit" value="Upload" id="upload" class="btn btn-primary">
                    </div>
                </form>
            </div>
        </div>
        <br>
        <!-- ============================================================== -->
        <div id="progress" class="progress-bar" role="progressbar"></div>
        <div id="isian"></div>
        <div id="data2"></div>
        <section>
            <div class="row d-none" id='card'>
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <div id="excel_data" class="mt-5"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript">
        function validateForm() {
            function hasExtension(inputID, exts) {
                var fileName = document.getElementById(inputID).value;
                return (new RegExp('(' + exts.join('|').replace(/\./g, '\\.') + ')$')).test(fileName);
            }

            if (!hasExtension('ambil', ['.xlsx'])) {
                alert("Hanya file xlsx (Excel Workbooks) yang diijinkan.");
                return false;
            }
        }
    </script>

    <?php
    if (isset($_POST['upload'])) {
        // require('../Excel/spreadsheet-reader-master/php-excel-reader/excel_reader2.php');
        require('../Excel/spreadsheet-reader-master/SpreadsheetReader.php');

        $target_dir = "../temp/" . basename($_FILES['ambil']['name']);
        move_uploaded_file($_FILES['ambil']['tmp_name'], $target_dir);
        $Reader = new SpreadsheetReader($target_dir);
        $tgl_transaksi = $_POST['tgl'];
        $periode_transaksi = (int)substr($tgl_transaksi, 3, 2); // 9
        $tahun_transaksi = substr($tgl_transaksi, 6, 4);

        // $tahun = $_POST['tahun'];
        // $periode = $_POST['periode'];
        $ket = $_POST['ket'];
        $region = $_POST['pu'];
        $total_rows = $_POST['row'];


        $db_panen = mysqli_query($conn, "SELECT * from db_panen where tahun='$tahun_transaksi' and periode='$periode_transaksi' and ket='$ket'");
        $db_monitoring_upload = mysqli_query($conn, "SELECT * from db_monitoring_upload where tahun='$tahun_transaksi' and periode='$periode_transaksi' and id_menu='2A-C' and ket='HARIAN'");
        $master_unit = mysqli_query($conn_master, "SELECT * from master_unit_usaha where tahun='$tahun_sekarang' and kelompok='Estate' and status='Y'");
        $data_region = [];
        while ($row = mysqli_fetch_assoc($master_unit)) {
            $data_region[] = $row;
        }
        //$iddetail = mysqli_query($conn, "select * from db_menu_detail where id='4' ");
        $f = 0;
        $insert_update = 0;
        $error = [];
        $processed_regs = []; // array untuk menyimpan reg yang sudah diproses
        $current_percent = 0;
        foreach ($Reader as $Key => $r) {
            $f++;
            if (($Key == 0 && $r[0] == 'tahun') && ($Key == 0 && $r[1] == 'periode') && ($Key == 0 && $r[2] == 'estate') && ($Key == 0 && $r[3] == 'ket') && ($Key == 0 && $r[4] == 'detail') && ($Key == 0 && $r[5] == 'status')) {
                continue;
            } elseif ($Key == 0 && $r[0] != 'tahun') {
                $error = ['tahun' => $r[0]];
                break;
            } elseif ($Key == 0 && $r[1] != 'periode') {
                $error = ['periode' => $r[1]];
                break;
            } elseif ($Key == 0 && $r[2] != 'estate') {
                $error = ['estate' => $r[2]];
                break;
            } elseif ($Key == 0 && $r[3] != 'ket') {
                $error = ['ket' => $r[3]];
                break;
            } elseif ($Key == 0 && $r[4] != 'detail') {
                $error = ['detail' => $r[4]];
                break;
            } elseif ($Key == 0 && $r[5] != 'status') {
                $error = ['status' => $r[5]];
                break;
            } elseif (strlen($r[2]) != 5) {
                $error[] = ['row' => $Key + 1, 'est' => $r[2]];
            } elseif ($r[3] != 'Aktual') {
                $error[] = ['row' => $Key + 1, 'keterangan' => $r[3]];
            } elseif ($r[39] == 1) {
                $tahun      = $r[0];
                $periode = $r[1];
                $estate  = $r[2];
                $ket     = $r[3];
                $detail     = $r[4];
                $status     = $r[5];

                $tgl1 = $r[6];
                $tgl2 = $r[7];
                $tgl3 = $r[8];
                $tgl4 = $r[9];
                $tgl5 = $r[10];
                $tgl6 = $r[11];
                $tgl7 = $r[12];
                $tgl8 = $r[13];
                $tgl9 = $r[14];
                $tgl10 = $r[15];
                $tgl11 = $r[16];
                $tgl12 = $r[17];
                $tgl13 = $r[18];
                $tgl14 = $r[19];
                $tgl15 = $r[20];
                $tgl16 = $r[21];
                $tgl17 = $r[22];
                $tgl18 = $r[23];
                $tgl19 = $r[24];
                $tgl20 = $r[25];
                $tgl21 = $r[26];
                $tgl22 = $r[27];
                $tgl23 = $r[28];
                $tgl24 = $r[29];
                $tgl25 = $r[30];
                $tgl26 = $r[31];
                $tgl27 = $r[32];
                $tgl28 = $r[33];
                $tgl29 = $r[34];
                $tgl30 = $r[35];
                $tgl31 = $r[36];
                $total = $r[37];


                // $iddetail = mysqli_query($conn, "select * from db_menu_detail where sub_menu='$detail' and id='4' ");
                // foreach ($iddetail as $row) {
                //     if ($row['sub_menu'] == $detail) {
                //         $id_detail = $row['id_detail'];
                //     }
                // }
                $percent = 1 + intval(($Key + 1) / $total_rows * 100) . "%";
                echo '<script language="javascript">
            document.getElementById("isian").innerHTML="Upload : ' . $r[2] . ' | ' . $r[4] . '";
            document.getElementById("data2").innerHTML="File : ' . basename($_FILES['ambil']['name']) . '";
        </script>';
                $kodeid = mysqli_query($conn, "select * from db_menu_detail where sub_menu='$detail' ");
                if (mysqli_num_rows($kodeid) == 0) {
                    $id_detail = '';
                } else {
                    while ($row2 = mysqli_fetch_array($kodeid)) {
                        $id_detail = $row2['id_detail'];
                    }
                }
                $idunit = mysqli_query($conn, "select * from db_region where nama_region='$estate' ");
                if (substr($estate, 0, 3) == 'BGA' or substr($estate, 0, 3) == 'KAL' or substr($estate, 0, 3) == 'RIA' or substr($estate, 0, 3) == 'REG' or substr($estate, 0, 3) == 'ARE') {
                    $id_area = '';
                    $id_region = '';
                    $id_lokasi = '';
                } else {
                    while ($row2 = mysqli_fetch_array($idunit)) {
                        $id_area = $row2['ar'];
                        $id_region = $row2['rg'];
                        $id_lokasi = $row2['lokasi'];
                        $kupld = $row2['rank'];
                        $status = $row2['reg'];
                    }
                }

                // foreach ($data_region as $row) {
                //     if ($row['nama_unit'] == substr($estate, 0, 4)) {
                //         $reg = $row['nama_region'];

                //         if (in_array($reg, $processed_regs)) {
                //             continue; // jika sudah ada di array, skip
                //         }
                //         $processed_regs[] = $reg;
                //         $i = 0;
                //         $j = 0;
                //         $k = $db_monitoring_upload->num_rows - 1;
                //         foreach ($db_monitoring_upload as $kunc => $row2) {
                //             if ($row2['estate'] == $reg) {
                //                 $j = $i + 1;
                //             }
                //             if ($kunc == $k) {
                //                 $up = $j;
                //             }
                //         }
                //         // Pastikan tersimpan
                //         if ($up > 0) {
                //             mysqli_query($conn, "UPDATE db_monitoring_upload SET $ptg1='$tgl_upload', user='$fullname' where tahun='$tahun' and periode='$periode' and estate='$reg' and id_menu='2A-C' and ket='HARIAN'");
                //         } else {
                //             mysqli_query($conn, "INSERT INTO db_monitoring_upload (tahun, periode, estate, user, id_menu, detail_menu, ket, $ptg1) VALUES ('$tahun', '$periode', '$reg', '$fullname', '2A-C', 'HARVESTING MANAGEMENT', 'HARIAN', '$tgl_upload');");
                //         }
                //     }
                // }

                //---------------------------------------------- 

                $count = 0;
                $data = 0;
                $length = $db_panen->num_rows - 1;
                foreach ($db_panen as $k => $row) {
                    if ($row['estate'] == $estate && $row['detail'] == $detail) {
                        $data = $count + 1;
                    }
                    if ($k == $length) {
                        $jum = $data;
                    }
                }
                if (strlen($estate) == 5) {
                    $insert_update++;
                    mysqli_query($conn, "INSERT INTO db_panen set tahun='$tahun_transaksi',periode='$periode_transaksi',estate='$estate',ket='$ket',id_detail='$id_detail',
                    id_area='$id_area', id_region='$id_region', id_lokasi='$id_lokasi', status='$status', detail='$detail',
                    tgl1='$tgl1', tgl2='$tgl2',tgl3='$tgl3', tgl4='$tgl4',tgl5='$tgl5', 
                    tgl6='$tgl6',tgl7='$tgl7', tgl8='$tgl8',tgl9='$tgl9', tgl10='$tgl10', tgl11='$tgl11', tgl12='$tgl12', tgl13='$tgl13', tgl14='$tgl14', 
                    tgl15='$tgl15', tgl16='$tgl16', tgl17='$tgl17', tgl18='$tgl18', tgl19='$tgl19',tgl20='$tgl20',tgl21='$tgl21',tgl22='$tgl22',
                    tgl23='$tgl23',tgl24='$tgl24',tgl25='$tgl25',tgl26='$tgl26',tgl27='$tgl27',tgl28='$tgl28',tgl29='$tgl29',tgl30='$tgl30',tgl31='$tgl31',total='$total'
                    ON DUPLICATE KEY UPDATE 
                    -- tahun='$tahun',periode='$periode',estate='$estate',ket='$ket',id_detail='$id_detail' 
                    id_area='$id_area', id_region='$id_region', id_lokasi='$id_lokasi', status='$status', detail='$detail',
                    tgl1='$tgl1', tgl2='$tgl2',tgl3='$tgl3', tgl4='$tgl4',tgl5='$tgl5', 
                    tgl6='$tgl6',tgl7='$tgl7', tgl8='$tgl8',tgl9='$tgl9', tgl10='$tgl10', tgl11='$tgl11', tgl12='$tgl12', tgl13='$tgl13', tgl14='$tgl14', 
                    tgl15='$tgl15', tgl16='$tgl16', tgl17='$tgl17', tgl18='$tgl18', tgl19='$tgl19',tgl20='$tgl20',tgl21='$tgl21',tgl22='$tgl22',
                    tgl23='$tgl23',tgl24='$tgl24',tgl25='$tgl25',tgl26='$tgl26',tgl27='$tgl27',tgl28='$tgl28',tgl29='$tgl29',tgl30='$tgl30',tgl31='$tgl31',total='$total'
                    ");
                }
            }
            $current_percent = round(($Key + 1) / $total_rows * 100);
            echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:' . $current_percent . '%;; height:25px; background-color:#006;\">' . $current_percent . '%</div>";</script>';
            if ($Key + 1 == $total_rows) {
                echo '<script language="javascript">
                Swal.fire("Proses upload Data [Management Panen][' . number_format(($Key + 1), 0, ",", ".") . ' row] selesai...", "", "success");
               </script>';
            }
        }
        if ($insert_update > 0) {
            $i = 0;
            $j = 0;
            $k = $db_monitoring_upload->num_rows - 1;
            foreach ($db_monitoring_upload as $kunc => $row2) {
                if ($row2['estate'] == $region) {
                    $j = $i + 1;
                }
                if ($kunc == $k) {
                    $up = $j;
                }
            }
            // Pastikan tersimpan
            if ($up > 0) {
                mysqli_query($conn, "UPDATE db_monitoring_upload SET $ptg1='$tgl_upload', user='$fullname' where tahun='$tahun_transaksi' and periode='$periode_transaksi' and estate='$region' and id_menu='2A-C' and ket='HARIAN'");
            } else {
                mysqli_query($conn, "INSERT INTO db_monitoring_upload (tahun, periode, estate, user, id_menu, detail_menu, ket, $ptg1) VALUES ('$tahun_transaksi', '$periode_transaksi', '$region', '$fullname', '2A-C', 'HARVESTING MANAGEMENT', 'HARIAN', '$tgl_upload');");
            }
        }
    } ?>



    <style type="text/css">
        div.ui-datepicker {
            font-size: 16px;
            text-align: center;
        }
    </style>
    <script type="text/javascript">
        $(document).ready(function() {
            $("#tgl").datepicker({
                buttonImageOnly: true,
                changeMonth: true,
                changeYear: true,
                dateFormat: "dd-mm-yy"
            });
            $("#tgl").datepicker({
                onClose: function() {
                    var date2 = $('#tgl').datepicker('getDate');
                    date2.setDate(date2.getDate() - 1)
                }
            });
        });
    </script>

    <?php
    function alert($msg)
    {
        echo "<script type='text/javascript'>alert('$msg');</script>";
    }
    if ($error['tahun']) {
        alert("Upload gagal, Urutan Nama Column Harus (tahun, periode, estate, ket, detail, status");
    } elseif ($error['periode']) {
        alert("Upload gagal, Urutan Nama Column Harus (tahun, periode, estate, ket, detail, status");
    } elseif ($error['estate']) {
        alert("Upload gagal, Urutan Nama Column Harus (tahun, periode, estate, ket, detail, status");
    } elseif ($error['ket']) {
        alert("Upload gagal, Urutan Nama Column Harus (tahun, periode, estate, ket, detail, status");
    } elseif ($error['detail']) {
        alert("Upload gagal, Urutan Nama Column Harus (tahun, periode, estate, ket, detail, status");
    } elseif ($error['status']) {
        alert("Upload gagal, Urutan Nama Column Harus (tahun, periode, estate, ket, detail, status");
    } elseif ($error) { ?>
        <div id="error">
            <h4 class="text-center mt-5 mb-5">DATA GAGAL UPLOAD</h4>
            <table class="table-hover table-bordered" style="width:100%">
                <tr class="text-center">
                    <th>ROW</th>
                    <th>COLUMN ESTATE <mb>
                            <p style="color:red; margin-bottom:0; margin-top:5px">tidak boleh lebih dari 5 karakter </p>
                    </th>
                    <th>COLUMN KET <mb>
                            <p style="color:red; margin-bottom:0; margin-top:5px">harus Aktual </p>
                    </th>

                </tr>
                <tbody>

                    <?php foreach ($error as $e) {
                    ?>
                        <tr class="text-center">
                            <td><?= $e['row'] ?></td>
                            <td><?= $e['est'] ? $e['est'] : '-';  ?></td>
                            <td><?= $e['keterangan'] ? $e['keterangan'] : '-'; ?></td>
                        </tr>
                    <?php }
                    ?>

                </tbody>
            </table>
        </div>
    <?php }
    ?>
    </div>
</main>
<script>
    function number_format(number, decimals, dec_point, thousands_sep) {
        number = (number + '').replace(/[^0-9+\-Ee.]/g, '');
        var n = !isFinite(+number) ? 0 : +number,
            prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
            sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
            dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
            s = '',
            toFixedFix = function(n, prec) {
                var k = Math.pow(10, prec);
                return '' + (Math.round(n * k) / k).toFixed(prec);
            };

        s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
        var re = /(-?\d+)(\d{3})/;
        while (re.test(s[0])) {
            s[0] = s[0].replace(re, '$1' + sep + '$2');
        }

        if ((s[1] || '').length < prec) {
            s[1] = s[1] || '';
            s[1] += new Array(prec - s[1].length + 1).join('0');
        }

        return s.join(dec);
    }
</script>
<script type="text/javascript">
    const excel_file = document.getElementById('ambil');
    //var hasil = document.getElementById('example2');

    excel_file.addEventListener('change', (event) => {
        $('#card').removeClass('d-none');
        if (!['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel'].includes(event.target.files[0].type)) {
            document.getElementById('excel_data').innerHTML = '<div class="alert alert-danger">Only .xlsx or .xls file format are allowed</div>';
            excel_file.value = '';
            return false;
        }

        var reader = new FileReader();
        reader.readAsArrayBuffer(event.target.files[0]);
        reader.onload = function(event) {
            var data = new Uint8Array(reader.result);
            var work_book = XLSX.read(data, {
                type: 'array'
            });
            var sheet_name = work_book.SheetNames;

            var sheet_data = XLSX.utils.sheet_to_json(work_book.Sheets[sheet_name[0]], {
                header: 1
            });
            var data_area = []
            var set_area = new Set();
            if (sheet_data.length > 0) {
                document.getElementById('row').value = sheet_data.length;
                var region = [];
                var regionSet = new Set();
                for (var row = 0; row < sheet_data.length; row++) {
                    if (row !== 0) {
                        regionSet.add(sheet_data[row][2].substr(0, 4));
                        if (sheet_data[row][38] !== undefined) {
                            set_area.add(sheet_data[row][38]);
                        }
                    }
                    for (var cell = 0; cell < 1; cell++) {
                        document.getElementById('tahun').value = sheet_data[row][0];
                        document.getElementById('periode').value = sheet_data[row][1];
                        document.getElementById('ket').value = sheet_data[row][3];
                    }
                }
                var area = Array.from(set_area);
                var region = Array.from(regionSet);
                var currentDate = new Date();
                var options = {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'numeric',
                    day: 'numeric'
                };
                currentDate.setDate(currentDate.getDate() - 1);
                var formattedDate = currentDate.toLocaleDateString('id-ID', options);
                let table_output = `
                    <div class="mb-3">
                        <h4 class="fw-bold">CEK UPLOAD HARVESTING MANAGEMENT</h4>
                        <div><span>Tanggal Upload : ${formattedDate}</span></div>
                        <div><span>Area <span style="margin-left:80px;">:</span> ${area.map(a => a.replace('_', ' ')).join(', ')}</span></div>
                    </div>
                    <table id="example" class="table-hover table-bordered mt-3" width="100%">
                        <thead>
                            <tr class="text-center bg-primary text-white">
                                <th class="text-center bg-primary text-white p-3" rowspan="2">No</th>
                                <th class="text-center bg-primary text-white p-3" rowspan="2">Uraian</th>
                                <th class="text-center bg-primary text-white p-3" rowspan="2">Sat</th>
                                <th class="text-center bg-primary text-white p-3" colspan="${region.length}">HASIL DATA YANG AKAN DI UPLOAD</th>
                                <th class="text-center bg-primary text-white p-3" rowspan="2" nowrap>Cek List</th>
                            </tr>
                            <tr class="text-center bg-primary text-white">
                                ${region.map(r => `<th>${r.startsWith('AR') ? r.replace(/AR(\d)([A-Z])/, 'AREA $1$2') : r}</th>`).join('')}
                            </tr>
                        </thead>
                        <tbody>
                `;
                const data = [];
                sheet_name.forEach((val, key) => {
                    if (key !== 0) {
                        let subject = val,
                            sat = '';
                        if (val == 'Luas Panen') {
                            subject = 'Luas Dipanen';
                            sat = 'HA';
                        } else if (val == 'Rencana Panen') {
                            subject = 'Rencana Dipanen';
                            sat = 'HA';
                        } else if (val == 'Janjang Panen') {
                            subject = val;
                            sat = 'Jjg';
                        } else if (val == 'Janjang Kirim') {
                            subject = val;
                            sat = 'Jjg';
                        } else if (val == 'Restan Ton') {
                            subject = val;
                            sat = 'Ton';
                        } else if (val == 'TK Panen' || val == 'TK Panen Tersedia') {
                            subject = val;
                            sat = 'Org';
                        } else if (val == 'Pus > 9 hari') {
                            subject = 'Pusingan > 9 hari';
                            sat = 'HA';
                        }

                        const data_estate = [];
                        region.forEach(regionVal => {
                            let total = 0;
                            for (let row = 1; row < sheet_data.length; row++) {
                                if (sheet_data[row][2]?.substr(0, 4) == regionVal && sheet_data[row][4] == subject) {
                                    total += sheet_data[row][37] || 0;
                                }
                            }
                            const formatted = subject == 'Restan Ton' ?
                                number_format(total, 2, ',', '.') :
                                number_format(total, 0, ',', '.');
                            data_estate.push({
                                name: regionVal,
                                total: formatted
                            });
                        });

                        data.push({
                            subject,
                            satuan: sat,
                            data_estate
                        });
                    }
                });

                data.forEach((row, index) => {
                    table_output += `
                        <tr>
                            <td class="text-center">${index + 1}</td>
                            <td class="fw-bold">${row.subject}</td>
                            <td class="text-center fw-bold">${row.satuan}</td>
                            ${row.data_estate.map(r => `<td class="text-right">${r.total}</td>`).join('')}
                            <td class="text-center">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="input_data" name="input_data">
                                </div>
                            </td>
                        </tr>
                    `;
                });

                table_output += `
                        </tbody>
                    </table>
                    <div class="mt-4">
                        <h5 class="text-danger fw-bold">Keterangan : Data akan di konsumsi oleh Management, Harap pastikan data yang akan diupload sama dengan data manual anda.</h5>
                    </div>
                    <div class="text-center">
                        <button type="button" id="cancel" class="btn btn-warning">Batal</button>
                        <button type="button" id="submit" class="btn btn-success">Submit</button>
                    </div>
                `;

                document.getElementById('excel_data').innerHTML = table_output;
                $('#example').DataTable({
                    aLengthMenu: [
                        [10, 25, 50, 100, -1],
                        [10, 25, 50, 100, "All"]
                    ],
                    iDisplayLength: 50,
                    bSort: false,
                    fixedColumns: {
                        left: 2
                    }
                });
                document.getElementById('error').style.display = 'none';
            }
            //excel_file.value = '';
        }
    });
</script>

<script>
    $(document).ready(function() {

        // BUTTON SUBMIT
        $('body').on('click', '#submit', function(event) {
            var total_input = $('input[id="input_data"]').length;
            var total_checked = $('input[id="input_data"]:checked').length;
            if (total_checked == total_input) {
                Swal.fire({
                    title: "Anda yakin data sudah ok ?",
                    text: "jika iya, silahkan click tombol upload",
                    showCancelButton: true,
                    confirmButtonText: "Upload",
                }).then((result) => {
                    if (result.isConfirmed) {
                        $("#upload").click();
                    }
                });
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Data harus di ceklis semua",
                });
            }
        });

        // BUTTON BATAL
        $('body').on('click', '#cancel', function(event) {
            $('#excel_data').html('');
            $('#card').addClass('d-none');
            $('#ambil').val('');
            // $('#upload').prop('disabled', true);
            // $('#upload').removeClass('btn-primary');
            // $('#upload').addClass('btn-secondary');
        });

        $("form").on("submit", function(e) {
            let pu = $("#pu").val();
            if (pu === "") {
                e.preventDefault(); // hentikan submit
                Swal.fire({
                    icon: "error",
                    text: "Unit kerja tidak boleh kosong",
                });
                $("#pu-error").removeClass("d-none"); // tampilkan pesan error
                $("#pu").focus(); // arahkan fokus ke field pu
            } else {
                $("#pu-error").addClass("d-none"); // sembunyikan kalau sudah terisi
            }
        });

    });
</script>