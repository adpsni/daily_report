<?php include '../conn.php';
$dokumen_have = $_POST['dh'];

if($pengguna==$dokumen_have){
echo '<option value="REGION">REGION</option>';
}elseif($pengguna=='REGION'){
echo '<option value="x" selected>-PILIH-</option>';
echo '<option value="FINANCIAL">FINANCIAL</option>';
echo '<option value='.$dokumen_have.'>'.$dokumen_have.'</option>';
}elseif($pengguna=='FINANCIAL'){
echo '<option value="x" selected>-PILIH-</option>';	
echo '<option value="ACCOUNTING">ACCOUNTING</option>';
echo '<option value="REGION">REGION</option>';
}elseif($pengguna=='ACCOUNTING'){
echo '<option value="x" selected>-PILIH-</option>';	
echo '<option value="TREASURY">TREASURY</option>';
echo '<option value="FINANCIAL">FINANCIAL</option>';
}elseif($pengguna=='TREASURY'){
echo '<option value="x" selected>-PILIH-</option>';	
echo '<option value="TREASURY">TREASURY</option>';
echo '<option value="ACCOUNTING">ACCOUNTING</option>';
}//------------------------------- ?>