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
            <h1>Upload Data Target Panen</h1>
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
        <div id="progress" class="progress-bar" role="progressbar" style="width:590px;border:1px solid #ccc;"></div>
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
            //$barisreal = $baris-1;
            $k = $i - 1;
            $percent = intval($k / $baris * 100) . "%";
            echo '<script language="javascript">
                    document.getElementById("progress").innerHTML="<div style=\"width: ' . $percent . '; height:20px; background-color:#006\">' . number_format($k, 0, ",", ".") . ' / ' . $percent . '</div>";
                    document.getElementById("data2").innerHTML="File : ' . basename($_FILES['ambil']['name']) . '";
                    </script>';


            $periode = $data->val($i, 'A');
            $estate  = $data->val($i, 'B');
            $ket     = $data->val($i, 'C');
            $detail     = $data->val($i, 'D');
            //$status	 = $data->val($i,'E');
            $bln01 = koma_titik($data->val($i, 'F'));
            $bln02 = koma_titik($data->val($i, 'G'));
            $bln03 = koma_titik($data->val($i, 'H'));
            $bln04 = koma_titik($data->val($i, 'I'));
            $bln05 = koma_titik($data->val($i, 'J'));
            $bln06 = koma_titik($data->val($i, 'K'));
            $bln07 = koma_titik($data->val($i, 'L'));
            $bln08 = koma_titik($data->val($i, 'M'));
            $bln09 = koma_titik($data->val($i, 'N'));
            $bln10 = koma_titik($data->val($i, 'O'));
            $bln11 = koma_titik($data->val($i, 'P'));
            $bln12 = koma_titik($data->val($i, 'Q'));
            $luas  = koma_titik($data->val($i, 'R'));

            $kodeid = mysqli_query($conn, "select * from db_menu_detail where sub_menu='$detail' ");
            if (mysqli_num_rows($kodeid) == 0) {
                $id_detail = '';
            } else {
                while ($row2 = mysqli_fetch_array($kodeid)) {
                    $id_detail = $row2['id_detail'];
                }
            }

            $idunit = mysqli_query($conn, "select * from db_region where nama_region='$estate' ");
            if (mysqli_num_rows($idunit) == 0) {
                $id_area = '';
                $id_region = '';
                $id_lokasi = '';
                $status = '';
            } else {
                while ($row2 = mysqli_fetch_array($idunit)) {
                    $id_area = $row2['ar'];
                    $id_region = $row2['rg'];
                    $id_lokasi = $row2['lokasi'];
                    $status = $row2['reg'];
                }
            }


            if ($detail == 'Luas Target Panen') {
                mysqli_query($conn, "INSERT INTO db_panen_bln set tahun='$periode', estate='$estate', ket='$ket', id_detail='$id_detail',
                                id_area='$id_area', id_region='$id_region', id_lokasi='$id_lokasi', detail='$detail', status='$status',
                                b1='$bln01', b2='$bln02', b3='$bln03', b4='$bln04', b5='$bln05', b6='$bln06', b7='$bln07', b8='$bln08',
                                b9='$bln09', b10='$bln10', b11='$bln11', b12='$bln12', target_panen='$luas'
                                ON DUPLICATE KEY UPDATE
                                id_area='$id_area', id_region='$id_region', id_lokasi='$id_lokasi', detail='$detail', status='$status',
                                b1='$bln01', b2='$bln02', b3='$bln03', b4='$bln04', b5='$bln05', b6='$bln06', b7='$bln07', b8='$bln08',
                                b9='$bln09', b10='$bln10', b11='$bln11', b12='$bln12', target_panen='$luas' ");
            } else {
                mysqli_query($conn, "INSERT INTO db_panen_bln set tahun='$periode', estate='$estate', ket='$ket', id_detail='$id_detail',
                                id_area='$id_area', id_region='$id_region', id_lokasi='$id_lokasi', detail='$detail', status='$status',
                                b1='$bln01', b2='$bln02', b3='$bln03', b4='$bln04', b5='$bln05', b6='$bln06', b7='$bln07', b8='$bln08',
                                b9='$bln09', b10='$bln10', b11='$bln11', b12='$bln12'
                                ON DUPLICATE KEY UPDATE
                                id_area='$id_area', id_region='$id_region', id_lokasi='$id_lokasi', detail='$detail', status='$status',
                                b1='$bln01', b2='$bln02', b3='$bln03', b4='$bln04', b5='$bln05', b6='$bln06', b7='$bln07', b8='$bln08',
                                b9='$bln09', b10='$bln10', b11='$bln11', b12='$bln12' ");
            }
        }
    }


    echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:100%; height:25px; background-color:#006;\">100%</div>";</script>';
    echo '<script language="javascript">alert("Proses upload Data [Target Panen] selesai...");</script>';
}
?>



<script type="text/javascript">
    $(function() {
        $("#lookup0").dataTable();
    });
</script>