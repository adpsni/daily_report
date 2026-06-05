<?php include 'index.php';
include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
//echo '	<script type="text/javascript">
//		var currURL = window.location.href;
//		var url = (currURL.split(window.location.host)[1]).split("?")[0];
//		window.history.pushState({}, document.title, url);
//   </script  ';

$conn_carlog = mysqli_connect('localhost', 'root', '', 'doc_carlog');
$time_sekarang = time();
$now = date("d-m-Y", strtotime("-1 days", $time_sekarang));
$tahun_sekarang = date("Y");
$tgl_upload = date("Y-m-d H:i:s", strtotime("-1 days", $time_sekarang));
$w0 = substr($now, 0, 2);
$xb0 = substr($now, 3, 2);
$thn1 = substr($now, 6, 4);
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


?>
<script type="text/javascript" src="../Excel/excel-reader-html/xlsx.full.min.js"></script>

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
<main id="main" class="main">
    <div class="pagetitle">
        <h1 class="mb-2">Upload Lap. Harian Traksi</h1>
        <span>
            Save As file Upload sebelumnya dengan extensi xls menjadi xlsx
        </span>
    </div><!-- End Page Title -->

    <div class="row">
        <div class="col-lg-12">
            <form class="row g-2" name="form_upload" id="form_upload" action="<?php echo $_SERVER['REQUEST_URI'] ?>" onSubmit="return validateForm()" method="post" enctype="multipart/form-data">
                <div class="col-md-5">
                    <div class="input-group">
                        <input type="file" id="ambil" name="ambil" class="form-control" aria-describedby="inputGroupPrepend2" accept=".xlsx">
                        <input type="hidden" id="row" name="row" value="">
                        <input type="hidden" id="tahun" name="tahun" value="">
                        <input type="hidden" id="periode" name="periode" value="">
                        <input type="hidden" id="ket" name="ket" value="">
                    </div>
                </div>
                <!-- <div class="col-md-3">
                    <div class="input-group">
                        <span class="input-group-text" id="inputGroupPrepend2">Tanggal Transaksi Laporan</span>
                        <input type="text" name="tgl" id="tgl" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
                    </div>
                </div> -->
                <div class="col-2">
                    <input name="upload" type="submit" value="Upload" class="btn btn-primary">
                </div>
            </form>
        </div>
    </div>
    <br>
    <!-- ============================================================== -->
    <div id="progress" class="progress-bar" role="progressbar" style="width:590px;border:1px solid #ccc;"></div>
    <div id="isian"></div>
    <div id="isian2"></div>
    <div id="data2"></div>
    <div id="excel_data" class="mt-5"></div>
    </div>
    </div>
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
        $tahun = $_POST['tahun'];
        $periode = $_POST['periode'];
        $ket = $_POST['ket'];
        $total_rows = $_POST['row'];

        $db_monitoring_upload = mysqli_query($conn, "SELECT * from db_monitoring_upload where tahun='$tahun' and periode='$periode' and id_menu='2A-I' and ket='HARIAN' and user='$fullname' ");
        $master_unit = mysqli_query($conn_master, "SELECT * from master_unit_usaha where tahun='$tahun_sekarang' and kelompok='Traksi' and status='Y'");

        $data_region = [];
        while ($row = mysqli_fetch_assoc($master_unit)) {
            $data_region[] = $row;
        }

        $f = 0;
        $error = [];
        $processed_regs = [];
        $current_percent = 0;
        foreach ($Reader as $Key => $r) {
            if ($Key == 0) {
                continue;
            } elseif ($r[39] == 1) {
                $f++;
                $tahun          = $r[0];
                $periode        = $r[1];
                $traksi         = $r[2];
                $status         = $r[3];
                $detail         = $r[4];
                $ket            = $r[6];
                $satuan            = $r[7];
                $target_harian  = '';

                $tgl1 = $r[8];
                $tgl2 = $r[9];
                $tgl3 = $r[10];
                $tgl4 = $r[11];
                $tgl5 = $r[12];
                $tgl6 = $r[13];
                $tgl7 = $r[14];
                $tgl8 = $r[15];
                $tgl9 = $r[16];
                $tgl10 = $r[17];
                $tgl11 = $r[18];
                $tgl12 = $r[19];
                $tgl13 = $r[20];
                $tgl14 = $r[21];
                $tgl15 = $r[22];
                $tgl16 = $r[23];
                $tgl17 = $r[24];
                $tgl18 = $r[25];
                $tgl19 = $r[26];
                $tgl20 = $r[27];
                $tgl21 = $r[28];
                $tgl22 = $r[29];
                $tgl23 = $r[30];
                $tgl24 = $r[31];
                $tgl25 = $r[32];
                $tgl26 = $r[33];
                $tgl27 = $r[34];
                $tgl28 = $r[35];
                $tgl29 = $r[36];
                $tgl30 = $r[37];
                $tgl31 = $r[38];

                $kelompok_kendaraan = mysqli_query($conn_carlog, "select * from db_kelompok_kendaraan where kode='$ket' ");
                if (mysqli_num_rows($kelompok_kendaraan) == 0) {
                    $cluster = '';
                    $group_kode = '';
                } else {
                    foreach ($kelompok_kendaraan as $val) {
                        $cluster = $val['cluster'];
                        $group_kode = $val['gkp'];
                    }
                }
                $kodeid = mysqli_query($conn, "select * from db_menu_detail where sub_menu='$detail' ");
                if (mysqli_num_rows($kodeid) == 0) {
                    $id_detail = '';
                } else {
                    while ($row2 = mysqli_fetch_array($kodeid)) {
                        $id_detail = $row2['id_detail'];
                    }
                }

                $idunit = mysqli_query($conn, "select * from db_region where nama_region='$traksi' ");
                if (substr($traksi, 0, 3) == 'BGA' or substr($traksi, 0, 3) == 'KAL' or substr($traksi, 0, 3) == 'RIA' or substr($traksi, 0, 3) == 'REG' or substr($traksi, 0, 3) == 'ARE') {
                    $id_area = '';
                    $id_region = '';
                    $id_lokasi = '';
                } else {
                    while ($row2 = mysqli_fetch_array($idunit)) {
                        $id_area = $row2['ar'];
                        $id_region = $row2['rg'];
                        $id_lokasi = $row2['lokasi'];
                    }
                }


                foreach ($data_region as $row) {
                    if ($row['nama_unit'] == $traksi) {
                        $reg = $row['nama_region'];

                        if (in_array($reg, $processed_regs)) {
                            continue; // jika sudah ada di array, skip
                        }
                        $processed_regs[] = $reg;
                        $i = 0;
                        $j = 0;
                        $k = $db_monitoring_upload->num_rows - 1;
                        foreach ($db_monitoring_upload as $kunc => $row2) {
                            if ($row2['estate'] == $reg) {
                                $j = $i + 1;
                            }
                            if ($kunc == $k) {
                                $up = $j;
                            }
                        }

                        // Pastikan tersimpan
                        if ($up > 0) {
                            mysqli_query($conn, "update db_monitoring_upload set " . $ptg1 . "='$tgl_upload' where tahun='$tahun' and periode='$periode' and estate='$reg' and id_menu='2A-I' and ket='HARIAN' and user='$fullname'");
                        } else {
                            mysqli_query($conn, "INSERT INTO db_monitoring_upload (tahun, periode, estate, user, id_menu, detail_menu, ket, $ptg1) VALUES ('$tahun', '$periode', '$reg', '$fullname', '2A-I', 'LAPORAN HARIAN TRAKSI', 'HARIAN', '$tgl_upload');");
                        }
                    }
                }
                //---------------------------------------------- 
                if ($detail <> 'ANGKUT TBS INTERNAL' or $detail <> 'ANGKUT TBS EKSTERNAL') {
                    mysqli_query($conn, "INSERT INTO db_trs_harian set 
                    tahun='$tahun', periode='$periode', traksi='$traksi', id_area='$id_area',id_region='$id_region',id_lokasi='$id_lokasi',status='$status', ket='$ket', cluster='$cluster', id_detail='$id_detail', group_kode='$group_kode', detail='$detail', target_harian='$target_harian', 
                    satuan='$satuan',tgl1='$tgl1', tgl2='$tgl2',tgl3='$tgl3', tgl4='$tgl4',tgl5='$tgl5', tgl6='$tgl6',tgl7='$tgl7', tgl8='$tgl8',tgl9='$tgl9', tgl10='$tgl10', 
                    tgl11='$tgl11', tgl12='$tgl12', tgl13='$tgl13', tgl14='$tgl14', tgl15='$tgl15', tgl16='$tgl16', tgl17='$tgl17', tgl18='$tgl18', 
                    tgl19='$tgl19',tgl20='$tgl20',tgl21='$tgl21',tgl22='$tgl22', tgl23='$tgl23',tgl24='$tgl24',tgl25='$tgl25',tgl26='$tgl26',tgl27='$tgl27',
                    tgl28='$tgl28',tgl29='$tgl29',tgl30='$tgl30',tgl31='$tgl31'
                    ON DUPLICATE KEY UPDATE 
                  id_area='$id_area',id_region='$id_region',id_lokasi='$id_lokasi',cluster='$cluster', target_harian='$target_harian', satuan='$satuan', tgl1='$tgl1', tgl2='$tgl2',tgl3='$tgl3', tgl4='$tgl4',tgl5='$tgl5', tgl6='$tgl6',tgl7='$tgl7', tgl8='$tgl8',tgl9='$tgl9', tgl10='$tgl10', 
                    tgl11='$tgl11', tgl12='$tgl12', tgl13='$tgl13', tgl14='$tgl14', tgl15='$tgl15', tgl16='$tgl16', tgl17='$tgl17', tgl18='$tgl18', tgl19='$tgl19',tgl20='$tgl20',tgl21='$tgl21',tgl22='$tgl22', tgl23='$tgl23',tgl24='$tgl24',tgl25='$tgl25',tgl26='$tgl26',tgl27='$tgl27',
                    tgl28='$tgl28',tgl29='$tgl29',tgl30='$tgl30',tgl31='$tgl31'
                    
                    ");
                }
                $rows = $total_rows - 1;
                echo '<script language="javascript">
                document.getElementById("isian").innerHTML="Db : db_trs_harian  => ' . $traksi . ' | Insert : ' . $ket . '";
                document.getElementById("isian2").innerHTML="Total Insert data => ' . $rows . ' rows";
                document.getElementById("data2").innerHTML="Nama file : ' . basename($_FILES['ambil']['name']) . '";
                </script>';
                $current_percent = round(($Key + 1) / $total_rows * 100);
                echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:' . $current_percent . '%;; height:25px; background-color:#006;\">' . $current_percent . '%</div>";</script>';
                if ($Key + 1 == $total_rows) {
                    echo '<script language="javascript">alert("Proses upload Data [Lap. Harian Traksi][' . number_format(($Key + 1), 0, ",", ".") . ' row] selesai...");</script>';
                }
            }
        }
    } ?>

    <link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
    <script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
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

    <script type="text/javascript">
        const excel_file = document.getElementById('ambil');
        //var hasil = document.getElementById('example2');

        excel_file.addEventListener('change', (event) => {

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
                if (sheet_data.length > 0) {
                    document.getElementById('row').value = sheet_data.length;
                    var table_output = '<table class="table-hover table-bordered" width="100%">';
                    for (var row = 0; row < sheet_data.length; row++) {
                        table_output += '<tr >';
                        for (var cell = 0; cell < 6; cell++) {
                            document.getElementById('tahun').value = sheet_data[row][0];
                            document.getElementById('periode').value = sheet_data[row][1];
                            document.getElementById('ket').value = sheet_data[row][3];
                            if (row == 0) {
                                table_output += '<th>' + sheet_data[row][cell] + '</th>';
                            } else {
                                table_output += '<td>' + sheet_data[row][cell] + '</td>';
                            }
                        }
                        table_output += '</tr>';
                    }

                    table_output += '</table>';
                    document.getElementById('excel_data').innerHTML = table_output;
                    document.getElementById('error').style.display = 'none';
                }
                //excel_file.value = '';
            }
        });
    </script>