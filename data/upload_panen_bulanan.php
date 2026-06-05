<?php include 'index.php';
include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
   </script>  ';
$time_sekarang = time();
?>
<main id="main" class="main">
    <div id="zoom_content">
        <div class="pagetitle">
            <h1>B5. Harvesting Management</h1>
            <nav>
                <ol class="breadcrumb">
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <div class="row">
            <div class="col-lg-12">
                <form class="row g-2" name="form_upload" id="form_upload" action="<?php echo $_SERVER['REQUEST_URI'] ?>" onSubmit="return validateForm()" method="post" enctype="multipart/form-data" data-toggle="validator">
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="file" id="ambil" name="ambil" class="form-control" aria-describedby="inputGroupPrepend2">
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
    </div>
</main>
<script type="text/javascript">
    function validateForm() {
        function hasExtension(inputID, exts) {
            var fileName = document.getElementById(inputID).value;
            return (new RegExp('(' + exts.join('|').replace(/\./g, '\\.') + ')$')).test(fileName);
        }

        if (!hasExtension('ambil', ['.xls'])) {
            alert("Hanya file XLS (Excel 2003) yang diijinkan.");
            return false;
        }
    }
</script>

<?php
require('../Excel/spreadsheet-reader-master/php-excel-reader/excel_reader2.php');
require('../Excel/spreadsheet-reader-master/SpreadsheetReader.php');
if (isset($_POST['upload'])) {

    $target = "../temp/" . basename($_FILES['ambil']['name']);
    move_uploaded_file($_FILES['ambil']['tmp_name'], $target);
    $data = new Spreadsheet_Excel_Reader($target, false);
    //$data = new SpreadsheetReader($target); 
    $baris = $data->rowcount($sheet_index = 0);
    for ($i = 2; $i <= $baris; $i++) {
        $upl  = $data->val($i, 'T'); //24
        if ($upl == 1) {
            $k = $i - 1;
            $percent = 1 + intval($k / $baris * 100) . "%";
            echo '<script language="javascript">
        document.getElementById("progress").innerHTML="<div style=\"width: ' . $percent . '; height:25px; background-color:#006;\">' . $percent . '</div>";
		document.getElementById("isian").innerHTML="Row : ' . number_format($k, 0, ",", ".") . '";
		document.getElementById("data2").innerHTML="File : ' . basename($_FILES['ambil']['name']) . '";
        </script>';

            //Upload Aktual dan Target
            $tahun = $data->val($i, 'A');
            $estate  = $data->val($i, 'B');
            $ket     = $data->val($i, 'C');
            $detail     = $data->val($i, 'D');
            $status     = $data->val($i, 'E');

            $b1 = koma_titik($data->val($i, 'F'));
            $b2 = koma_titik($data->val($i, 'G'));
            $b3 = koma_titik($data->val($i, 'H'));
            $b4 = koma_titik($data->val($i, 'I'));
            $b5 = koma_titik($data->val($i, 'J'));
            $b6 = koma_titik($data->val($i, 'K'));
            $b7 = koma_titik($data->val($i, 'L'));
            $b8 = koma_titik($data->val($i, 'M'));
            $b9 = koma_titik($data->val($i, 'N'));
            $b10 = koma_titik($data->val($i, 'O'));
            $b11 = koma_titik($data->val($i, 'P'));
            $b12 = koma_titik($data->val($i, 'Q'));
            $total = koma_titik($data->val($i, 'R'));

            $result = mysqli_query($conn, "select * from db_panen_bln where tahun='$tahun' and estate='$estate' and ket='$ket' and detail='$detail' ");

            if (mysqli_num_rows($result) > 0) {
                mysqli_query($conn, "update db_panen_bln set  b1='$b1', b2='$b2', b3='$b3', b4='$b4', b5='$b5', 
	b6='$b6', b7='$b7', b8='$b8', b9='$b9', b10='$b10', b11='$b11', b12='$b12', total='$total'
 	where tahun='$tahun' and estate='$estate' and ket='$ket' and detail='$detail' ");
            } else {
                mysqli_query($conn, "INSERT INTO db_panen_bln (tahun,estate,ket,detail,status,b1,b2,b3,b4,b5,b6,b7,b8,b9,b10,
						b11,b12,total) VALUES ('$tahun','$estate','$ket','$detail','$status', 
						'$b1', '$b2', '$b3', '$b4', '$b5', '$b6', '$b7', '$b8','$b9', '$b10','$b11', '$b12','$total' );");

                flush();
                sleep(1);
            }
        } //$Up_Zero
    } // for
    unlink($target);
    echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:100%; height:25px; background-color:#006;\">100%</div>";</script>';
    echo '<script language="javascript">alert("Proses upload Data [Management Panen Bulanan] selesai...");</script>';
} //$_POST['upload'] 
?>