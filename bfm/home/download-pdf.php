<?php
include "conn.php";
include "phpqrcode/qrlib.php";
define('_MPDF_PATH','mpdf/');
include(_MPDF_PATH . "mpdf.php");

//setting dan nama file pdf
$nama_dokumen='Barcode-pdf';
$mpdf=new mPDF('utf-8', 'A4', 11, 'Georgia');
ob_start();
?>
<html>
<head>
</head>
<body>
  <?php $no = 1;
        $query = "SELECT * FROM db_input_fuel ";
        $arsip1 = $conn->prepare($query);
        $arsip1->execute();
        $res1 = $arsip1->get_result();
        while ($row = $res1->fetch_assoc()) {
            $teks = $row['id'];
            $namafile = $teks.".png"; ?>
        <img src="temp/<?php echo $namafile; ?>" width="100px">
        <p><?php echo $teks; ?></p>
    <?php } ?>
</body>
</html>
<?php
mysqli_close($conn);
$html = ob_get_contents();
ob_end_clean();

$mpdf->WriteHTML(utf8_encode($html));
$mpdf->Output("".$nama_dokumen.".pdf" ,'D');
?>