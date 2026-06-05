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
            <h1>B8. Lap Bulanan Traksi</h1>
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
        $upl  = $data->val($i, 'D');
        if (strlen($upl) > 0) {
            $k = $i - 1;
            $percent = 1 + intval($k / $baris * 100) . "%";
            echo '<script language="javascript">
        document.getElementById("progress").innerHTML="<div style=\"width: ' . $percent . '; height:25px; background-color:#006;\">' . $percent . '</div>";
		document.getElementById("isian").innerHTML="Row : ' . number_format($k, 0, ",", ".") . '";
		document.getElementById("data2").innerHTML="File : ' . basename($_FILES['ambil']['name']) . '";
        </script>';


            $tahun   = $data->val($i, 'A');
            $traksi  = $data->val($i, 'B');
            $status     = $data->val($i, 'C');
            $ket     = $data->val($i, 'E');
            $detail     = $data->val($i, 'D');


            $jan = koma_titik($data->val($i, 'F'));
            $feb = koma_titik($data->val($i, 'G'));
            $mar = koma_titik($data->val($i, 'H'));
            $apr = koma_titik($data->val($i, 'I'));
            $mei = koma_titik($data->val($i, 'J'));
            $jun = koma_titik($data->val($i, 'K'));
            $jul = koma_titik($data->val($i, 'L'));
            $agt = koma_titik($data->val($i, 'M'));
            $sep = koma_titik($data->val($i, 'N'));
            $okt = koma_titik($data->val($i, 'O'));
            $nov = koma_titik($data->val($i, 'P'));
            $des = koma_titik($data->val($i, 'Q'));


            $result2 = mysqli_query($conn, "select * from db_trs_bln where tahun='$tahun' and traksi='$traksi' and status='$status' and ket='$ket' and detail='$detail' ");
            if (mysqli_num_rows($result2) > 0) {
                mysqli_query($conn, "update db_trs_bln set b1='$jan', b2='$feb', b3='$mar', b4='$apr', b5='$mei', 
	b6='$jun', b7='$jul', b8='$agt', b9='$sep', b10='$okt', b11='$nov', b12='$des'
 	where tahun='$tahun' and traksi='$traksi' and status='$status' and ket='$ket' and detail='$detail' ");
            } else {
                mysqli_query($conn, "INSERT INTO db_trs_bln (tahun,traksi,status,ket,detail,b1,b2,b3,b4,b5,b6,b7,b8,b9,b10,b11,b12)
					    VALUES ('$tahun','$traksi','$status','$ket','$detail','$jan','$feb','$mar','$apr','$mei','$jun', 
						'$jul','$agt','$sep','$okt','$nov','$des' );");


                flush();
                sleep(1);
            }
        } //$Up_Zero
    } // for
    unlink($target);
    echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:100%; height:25px; background-color:#006;\">100%</div>";</script>';
    echo '<script language="javascript">alert("Proses upload Data [Traksi Bulanan] selesai...");</script>';
} //$_POST['upload'] 
?>