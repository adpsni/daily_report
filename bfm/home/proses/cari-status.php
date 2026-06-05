<?php include '../conn.php';
echo '<option value="'.$_GET['hasil'].'" selected>'.$_GET['hasil'].'</option>';
echo '<option value="AKTIF">AKTIF</option>';
echo '<option value="NON_AKTIF">NON AKTIF</option>';
?>