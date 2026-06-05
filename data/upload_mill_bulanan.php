<?php include 'index.php';
include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
echo '  <script type="text/javascript">
        var currURL = window.location.href;
        var url = (currURL.split(window.location.host)[1]).split("?")[0];
        window.history.pushState({}, document.title, url);
   </script>  ';
$time_sekarang = time();
$now = date("d-m-Y", strtotime("-1 days", $time_sekarang));
$tahun_sekarang = date("Y");
$tgl_upload = date("Y-m-d H:i:s", strtotime("-1 days", $time_sekarang));

$thn1 = substr($now, 6, 4);
$thn2 = $thn1 - 1;
$bln1 = max(1, date('n') - 1);


$bi = 'b' . $bln1;
?>
<script type="text/javascript" src="../Excel/excel-reader-html/xlsx.full.min.js"></script>
<main id="main" class="main">
    <div id="zoom_content">
        <div class="pagetitle">
            <h1>B3. Mill Process</h1>
            <span>
                Save As file Upload sebelumnya dengan extensi xls menjadi xlsx
            </span>

        </div><!-- End Page Title -->

        <div class="row">
            <div class="col-lg-12">
                <form class="row g-2" name="form_upload" id="form_upload" action="<?php echo $_SERVER['REQUEST_URI'] ?>" onSubmit="return validateForm()" method="post" enctype="multipart/form-data" data-toggle="validator">
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="file" id="ambil" name="ambil" class="form-control" aria-describedby="inputGroupPrepend2">
                            <input type="hidden" id="row" name="row" value="">
                            <input type="hidden" id="tahun" name="tahun">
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
        <div id="data2"></div>
        <div id="excel_data" class="mt-5"></div>
    </div>
</main>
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
// require('../Excel/spreadsheet-reader-master/php-excel-reader/excel_reader2.php');
require('../Excel/spreadsheet-reader-master/SpreadsheetReader.php');
if (isset($_POST['upload'])) {
    date_default_timezone_set('Asia/Jakarta');
    $thi = $_POST['tahun'];
    $total_rows = $_POST['row'];
    $db_monitoring_upload = mysqli_query($conn, "SELECT * from db_monitoring_upload_bln where tahun='$thi' and id_menu='2B-C' and ket='BULANAN' and user='$fullname' ");
    $master_unit = mysqli_query($conn_master, "SELECT * from master_unit_usaha where tahun='$tahun_sekarang' and kelompok='Mill' and status='Y'");
    $data_region = [];
    while ($row = mysqli_fetch_assoc($master_unit)) {
        $data_region[] = $row;
    }

    $target_dir = "../temp/" . basename($_FILES['ambil']['name']);
    move_uploaded_file($_FILES['ambil']['tmp_name'], $target_dir);
    $Reader = new SpreadsheetReader($target_dir);

    $current_percent = 0;
    $f = 0;
    $processed_regs = [];
    foreach ($Reader as $Key => $r) {
        $upl  = $r[18]; //24
        if ($upl == 1) {
            $f++;
            $tahun      = $r[0];
            $mill  = $r[1];
            $ket     = $r[2];
            $detail     = $r[3];

            $jan = $r[4];
            $feb = $r[5];
            $mar = $r[6];
            $apr = $r[7];
            $mei = $r[8];
            $jun = $r[9];
            $jul = $r[10];
            $agt = $r[11];
            $sep = $r[12];
            $okt = $r[13];
            $nov = $r[14];
            $des = $r[15];
            $total = $r[16];

            foreach ($data_region as $row) {
                if ($row['nama_unit'] == $mill) {
                    $reg = $row['nama_region'];
                    if (in_array($reg, $processed_regs)) {
                        continue;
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
                    if ($up > 0) {
                        mysqli_query($conn, "update db_monitoring_upload_bln set " . $bi . "='$tgl_upload' where tahun='$tahun' and estate='$reg' and id_menu='2B-C' and ket='BULANAN' and user='$fullname'");
                    } else {
                        mysqli_query($conn, "INSERT INTO db_monitoring_upload_bln (tahun, estate, user, id_menu, detail_menu, ket, $bi) VALUES ('$tahun', '$reg', '$fullname', '2B-C', 'MILL PROCESS', 'BULANAN', '$tgl_upload');");
                    }
                }
            }

            $result2 = mysqli_query($conn, "SELECT * from db_mill_bln where tahun='$tahun' and mill='$mill' and ket='$ket' and detail='$detail' ");
            $cek = mysqli_num_rows($result2);
            if ($cek > 0) {
                $update = mysqli_query($conn, "UPDATE db_mill_bln set total='$total', b1='$jan', b2='$feb', b3='$mar', b4='$apr', b5='$mei', b6='$jun', b7='$jul', b8='$agt', b9='$sep', b10='$okt', b11='$nov', b12='$des' where tahun='$tahun' and mill='$mill' and ket='$ket' and detail='$detail' ");
            } else {
                $insert = mysqli_query($conn, "INSERT INTO db_mill_bln (tahun, mill, ket, detail, b1, b2, b3, b4, b5, b6, b7, b8, b9, b10, b11, b12, total) VALUES ('$tahun', '$mill', '$ket', '$detail', '$jan','$feb','$mar','$apr','$mei','$jun','$jul', '$agt','$sep', '$okt', '$nov', '$des', '$total')");
            }
            $percent = round(($f) / $total_rows * 100) . "%";
            echo '<script language="javascript">
            document.getElementById("progress").innerHTML="<div style=\"width: ' . $percent . '; height:25px; background-color:#006;\">' . $percent . '</div>";
            document.getElementById("isian").innerHTML="Total Rows : ' . number_format($f, 0, ",", ".") . '";
            document.getElementById("data2").innerHTML="File : ' . basename($_FILES['ambil']['name']) . '";
            </script>';
        }
    }
    unlink($target);

    echo '<script language="javascript">alert("Proses upload Data [B3. Mill Bulanan] selesai...");</script>';
} //$_POST['upload'] 
?>

<script type="text/javascript">
    const excel_file = document.getElementById('ambil');

    excel_file.addEventListener('change', (event) => {

        if (!['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel'].includes(event.target.files[0].type)) {
            document.getElementById('excel_data').innerHTML = '<div class="alert alert-danger">Only .xlsx or .xls file format are allowed</div>';
            excel_file.value = '';
            return false;
        }

        //$('#hasil2').hide();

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
                var table_output = '<table class="table-hover table-bordered" width="100%">';
                var count = 0; // Counter untuk jumlah baris yang cell[18] == 1

                for (var row = 0; row < sheet_data.length; row++) {

                    if (row == 0) {
                        // Header
                        table_output += '<tr>';
                        for (var cell = 0; cell < 16; cell++) {
                            table_output += '<th>' + sheet_data[row][cell] + '</th>';
                        }
                        table_output += '</tr>';
                    } else {
                        // Cek jika cell 18 bernilai 1
                        if (sheet_data[row][18] == 1) {
                            count++; // Tambahkan counter

                            table_output += '<tr>';
                            for (var cell = 0; cell < 16; cell++) {
                                table_output += '<td>' + sheet_data[row][cell] + '</td>';
                            }
                            table_output += '</tr>';

                            // Jika ingin ambil tahun pada baris ini
                            if (sheet_data[row][0]) {
                                document.getElementById('tahun').value = sheet_data[row][0];
                            }
                        }
                    }

                }

                // Set hasil counter ke input
                document.getElementById('row').value = count;

                table_output += '</table>';
                document.getElementById('excel_data').innerHTML = table_output;
                document.getElementById('error').style.display = 'none';
            }


            //excel_file.value = '';
        }
    });
</script>