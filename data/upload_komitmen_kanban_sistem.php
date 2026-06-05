<?php include 'index.php';
include 'fungsi.php';
$time_sekarang = time();
$last_upload = date("Y-m-d H:i:s", time());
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
    <div id="zoom_content">
        <div class="pagetitle">
            <h1 class="mb-2">Upload Komitment Kanban Sistem</h1>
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
                            <input type="hidden" id="tahun" name="tahun" value="">
                            <input type="hidden" id="periode" name="periode" value="">
                            <input type="hidden" id="estate" name="estate" value="">
                            <input type="hidden" id="row" name="row" value="">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="input-group">
                            <span class="input-group-text" id="inputGroupPrepend2">Tanggal Transaksi Laporan</span>
                            <input type="text" name="tgl" id="tgl" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
                        </div>
                    </div>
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
        require('../Excel/spreadsheet-reader-master/php-excel-reader/excel_reader2.php');
        require('../Excel/spreadsheet-reader-master/SpreadsheetReader.php');

        $target_dir = "../temp/" . basename($_FILES['ambil']['name']);
        move_uploaded_file($_FILES['ambil']['tmp_name'], $target_dir);
        $Reader = new SpreadsheetReader($target_dir);
        $tahun = $_POST['tahun'];
        $periode = $_POST['periode'];
        $estate = $_POST['estate'];
        $total_rows = $_POST['row'];

        $estateArray = explode(', ', $estate);

        $conn_kanban = mysqli_connect('localhost', 'root', '', 'kanban');
        foreach ($estateArray as $estate) {
            $db_kanban = mysqli_query($conn_kanban, "DELETE FROM komitmen_kanban_sistem where tahun='$tahun' and periode='$periode' AND estate='$estate'");
        }


        $f = 0;
        $error = [];
        $current_percent = 0;
        foreach ($Reader as $Key => $r) {
            $f++;
            if ($Key != 0) {
                $tahun              = $r[0];
                $periode            = $r[1];
                $pks                = $r[2];
                $estate             = $r[3];
                $divisi             = $r[4];
                $jarak_pks          = $r[5];
                $rut                = $r[6];
                $luas_tsm           = $r[7];
                $target_harian      = $r[8];

                $jamke_1 = $r[9];
                $jamke_2 = $r[10];
                $jamke_3 = $r[11];
                $jamke_4 = $r[12];
                $jamke_5 = $r[13];
                $jamke_6 = $r[14];
                $jamke_7 = $r[15];
                $jamke_8 = $r[16];
                $jamke_9 = $r[17];
                $jamke_10 = $r[18];
                $jamke_11 = $r[19];
                $jamke_12 = $r[20];
                $jamke_13 = $r[21];
                $jamke_14 = $r[22];

                mysqli_query($conn_kanban, "INSERT INTO komitmen_kanban_sistem set tahun='$tahun', periode='$periode', pks='$pks', estate='$estate', divisi='$divisi', jarak_pks='$jarak_pks', rut='$rut',luas_tsm='$luas_tsm', target_harian='$target_harian', jamke_1='$jamke_1',jamke_2='$jamke_2', jamke_3='$jamke_3',jamke_4='$jamke_4', jamke_5='$jamke_5',jamke_6='$jamke_6', jamke_7='$jamke_7', jamke_8='$jamke_8', jamke_9='$jamke_9', jamke_10='$jamke_10', jamke_11='$jamke_11', jamke_12='$jamke_12', jamke_13='$jamke_13', jamke_14='$jamke_14'
                ");

                $rows = $total_rows - 1;
                echo '<script language="javascript">
                document.getElementById("isian").innerHTML="Tabel : komitmen_kanban_sistem  => ' . $estate . '";
                document.getElementById("isian2").innerHTML="Total Insert data => ' . $rows . ' rows";
                document.getElementById("data2").innerHTML="Nama file : ' . basename($_FILES['ambil']['name']) . '";
                </script>';

                $current_percent = round(($Key + 1) / $total_rows * 100);
                echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:' . $current_percent . '%;; height:25px; background-color:#006;\">' . $current_percent . '%</div>";</script>';
                if ($Key + 1 == $total_rows) {
                    echo '<script language="javascript">alert("Proses upload Data [Kanban sistem][' . number_format(($Key + 1), 0, ",", ".") . ' row] selesai...");</script>';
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


    </div>
</main>

<script type="text/javascript">
    const excel_file = document.getElementById('ambil');
    var estateArray = []; // Array untuk menampung nilai traksi yang unik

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
                    table_output += '<tr>';
                    for (var cell = 0; cell < 9; cell++) {
                        if (row == 0) {
                            table_output += '<th>' + sheet_data[row][cell] + '</th>';
                        } else {
                            // Mengecek apakah data traksi sudah ada dalam array
                            var estateValue = sheet_data[row][3];
                            if (!estateArray.includes(estateValue)) {
                                estateArray.push(estateValue); // Menambahkan nilai traksi ke dalam array jika belum ada
                            }
                            document.getElementById('tahun').value = sheet_data[row][0];
                            document.getElementById('periode').value = sheet_data[row][1];
                            document.getElementById('estate').value = estateArray.join(', '); // Menampilkan array traksi sebagai string
                            table_output += '<td>' + sheet_data[row][cell] + '</td>';
                        }
                    }
                    table_output += '</tr>';
                }

                table_output += '</table>';
                document.getElementById('excel_data').innerHTML = table_output;
                document.getElementById('error').style.display = 'none';
            }
        }
    });
</script>