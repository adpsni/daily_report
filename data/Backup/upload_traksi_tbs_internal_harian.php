<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php'; 
$time_sekarang = time();	
if(isset($_POST['tgl'])==''){$pi = '';}else{$pi = $_POST['tgl'];}
$w0 = substr($pi,8,2);
$xb0 = substr($pi,5,2);
$thn1 = substr($pi,0,4);
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>A9. Traksi Komposisi TBS Internal</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
<form class="row g-2" name="form_upload" id="form_upload" action="<?php echo $_SERVER['REQUEST_URI'] ?>" onSubmit="return validateForm()" method="post" enctype="multipart/form-data" data-toggle="validator">              
<div class="col-md-5"><div class="input-group">
<input type="file" id="ambil" name="ambil" class="form-control" aria-describedby="inputGroupPrepend2" >                 
</div></div> 
<div class="col-md-3"><div class="input-group">
<span class="input-group-text" id="inputGroupPrepend2">Tanggal Transaksi Laporan</span>
<input type="date" name="tgl" id="tgl" value="<?php echo $pi ?>" class="form-control" aria-describedby="inputGroupPrepend2" required >             
</div></div>  
<div class="col-2">
<input name="upload" type="submit" value="Upload" class="btn btn-primary">
</div>              
</form>
</div></div>  
<br>
 <!-- ============================================================== -->      
<div id="progress" class="progress-bar" role="progressbar" style="width:590px;border:1px solid #ccc;"></div>
<div id="isian"></div> 
<div id="data2"></div>                 
                        </div></div>                        
<script type="text/javascript">

    function validateForm(){
       function hasExtension(inputID, exts) {
           var fileName = document.getElementById(inputID).value;
          return (new RegExp('(' + exts.join('|').replace(/\./g, '\\.') + ')$')).test(fileName);
      }
 
       if(!hasExtension('ambil', ['.xls'])){
           alert("Hanya file XLS (Excel 2003) yang diijinkan.");
           return false;
       }
    }
</script>  

<?php
require('../Excel/spreadsheet-reader-master/php-excel-reader/excel_reader2.php');
require('../Excel/spreadsheet-reader-master/SpreadsheetReader.php');
if(isset($_POST['upload'])){
 
    $target = "../temp/".basename($_FILES['ambil']['name']) ;
    move_uploaded_file($_FILES['ambil']['tmp_name'], $target);
        $data = new Spreadsheet_Excel_Reader($target,false);
    $baris = $data->rowcount($sheet_index=0);
   for ($i=2; $i<=$baris; $i++){
	$upl  = $data->val($i,'B');
	if($upl>0){	
		$k = $i-1;
        $percent = intval($i/$baris * 100)."%";
        echo '<script language="javascript">
        document.getElementById("progress").innerHTML="<div style=\"width: '.$percent.'; height:25px; background-color:#006;\">'.$percent.'</div>";
		document.getElementById("isian").innerHTML="Row : '.number_format($k,0,",",".").'";
		document.getElementById("data2").innerHTML="File : '.basename($_FILES['ambil']['name']).'";
        </script>';


$tahun = $data->val($i,'A');
$periode = $data->val($i,'B');
$traksi  = $data->val($i,'C');
$estate	 = $data->val($i,'D');
$ket	 = $data->val($i,'F');
$detail	 = $data->val($i,'E');

$tgl1 = koma_titik($data->val($i,'G'));
$tgl2 = koma_titik($data->val($i,'H'));
$tgl3 = koma_titik($data->val($i,'I'));
$tgl4 = koma_titik($data->val($i,'J'));
$tgl5 = koma_titik($data->val($i,'K'));
$tgl6 = koma_titik($data->val($i,'L'));
$tgl7 = koma_titik($data->val($i,'M'));
$tgl8 = koma_titik($data->val($i,'N'));
$tgl9 = koma_titik($data->val($i,'O'));
$tgl10 = koma_titik($data->val($i,'P'));
$tgl11 = koma_titik($data->val($i,'Q'));
$tgl12 = koma_titik($data->val($i,'R'));
$tgl13 = koma_titik($data->val($i,'S'));
$tgl14 = koma_titik($data->val($i,'T'));
$tgl15 = koma_titik($data->val($i,'U'));
$tgl16 = koma_titik($data->val($i,'V'));
$tgl17 = koma_titik($data->val($i,'W'));
$tgl18 = koma_titik($data->val($i,'X'));
$tgl19 = koma_titik($data->val($i,'Y'));
$tgl20 = koma_titik($data->val($i,'Z'));
$tgl21 = koma_titik($data->val($i,'AA'));
$tgl22 = koma_titik($data->val($i,'AB'));
$tgl23 = koma_titik($data->val($i,'AC'));
$tgl24 = koma_titik($data->val($i,'AD'));
$tgl25 = koma_titik($data->val($i,'AE'));
$tgl26 = koma_titik($data->val($i,'AF'));
$tgl27 = koma_titik($data->val($i,'AG'));
$tgl28 = koma_titik($data->val($i,'AH'));
$tgl29 = koma_titik($data->val($i,'AI'));
$tgl30 = koma_titik($data->val($i,'AJ'));
$tgl31 = koma_titik($data->val($i,'AK'));

$result=mysqli_query($conn, "select * from db_trs_tbsint_harian where tahun='$tahun' and periode='$periode' and traksi='$traksi' and estate='$estate' and ket='$ket' and detail='$detail' ");
if(mysqli_num_rows($result) > 0){
	mysqli_query($conn,"update db_trs_tbsint_harian set tgl1='$tgl1', tgl2='$tgl2',tgl3='$tgl3', tgl4='$tgl4',tgl5='$tgl5', 
	tgl6='$tgl6',tgl7='$tgl7', tgl8='$tgl8',tgl9='$tgl9', tgl10='$tgl10', tgl11='$tgl11', tgl12='$tgl12', tgl13='$tgl13', tgl14='$tgl14', 
	tgl15='$tgl15', tgl16='$tgl16', tgl17='$tgl17', tgl18='$tgl18', tgl19='$tgl19',tgl20='$tgl20',tgl21='$tgl21',tgl22='$tgl22',
	tgl23='$tgl23',tgl24='$tgl24',tgl25='$tgl25',tgl26='$tgl26',tgl27='$tgl27',tgl28='$tgl28',tgl29='$tgl29',tgl30='$tgl30',tgl31='$tgl31'
 where tahun='$tahun' and periode='$periode' and traksi='$traksi' and estate='$estate' and ket='$ket' and detail='$detail' ");
}else{	
	mysqli_query($conn,"INSERT INTO db_trs_tbsint_harian (tahun,periode,traksi,estate,ket,detail,tgl1,tgl2,tgl3,tgl4,tgl5,tgl6,tgl7,tgl8,tgl9,tgl10,
						tgl11,tgl12,tgl13,tgl14,tgl15,tgl16,tgl17,tgl18,tgl19,tgl20,tgl21,tgl22,tgl23,tgl24,tgl25, 
						tgl26,tgl27,tgl28,tgl29,tgl30,tgl31) VALUES ('$tahun', '$periode', '$traksi', '$estate', '$ket', '$detail',
						'$tgl1', '$tgl2', '$tgl3', '$tgl4', '$tgl5', '$tgl6', '$tgl7', '$tgl8','$tgl9', '$tgl10',
						'$tgl11', '$tgl12', '$tgl13', '$tgl14', '$tgl15', '$tgl16', '$tgl17', '$tgl18','$tgl19', '$tgl20',
						'$tgl21', '$tgl22', '$tgl23', '$tgl24', '$tgl25', '$tgl26', '$tgl27', '$tgl28','$tgl29', '$tgl30', '$tgl31' );");

flush();
sleep(1);
}

  } //$Up_Zero
	} // for
    unlink($target);
echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:100%; height:25px; background-color:#006;\">100%</div>";</script>';	
echo '<script language="javascript">alert("Proses upload Data [Traksi TBS Internal] selesai...");</script>';	
 //mysqli_query($conn,"delete from db_lain2 where id='' ");
 //mysqli_query($conn,"delete from db_lain2 where id=0 ");
} //$_POST['upload'] ?>


	
    <script type="text/javascript">		
$(function () { $("#lookup0").dataTable(); });
</script>