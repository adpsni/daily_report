<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php'; 
$time_sekarang = time();	
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>Upload Data Target Panen</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
<form class="row g-2" name="form_upload" id="form_upload" action="<?php echo $_SERVER['REQUEST_URI'] ?>" onSubmit="return validateForm()" method="post" enctype="multipart/form-data" data-toggle="validator">              
<div class="col-md-5"><div class="input-group">
<input type="file" id="ambil" name="ambil" class="form-control" aria-describedby="inputGroupPrepend2" >                 
</div></div>  
<div class="col-2">
<input name="upload" type="submit" value="Upload" class="btn btn-primary">
</div>              
</form>
</div></div>  
<br>
 <!-- ============================================================== -->         
<div id="progress" class="progress-bar" role="progressbar" style="width:590px;border:1px solid #ccc;"></div>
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
		//$data = new SpreadsheetReader($target); 
    $baris = $data->rowcount($sheet_index=0);
   for ($i=2; $i<=$baris; $i++){
	$upl  = $data->val($i,'S');//24
	if($upl==1){	
        //$barisreal = $baris-1;
        $k = $i-1;
        $percent = intval($k/$baris * 100)."%";
        echo '<script language="javascript">
        document.getElementById("progress").innerHTML="<div style=\"width: '.$percent.'; height:20px; background-color:#006\">'.number_format($k,0,",",".").' / '.$percent.'</div>";
		document.getElementById("data2").innerHTML="File : '.basename($_FILES['ambil']['name']).'";
        </script>';


$periode = $data->val($i,'A');
$estate  = $data->val($i,'B');
$ket	 = $data->val($i,'C');
$detail	 = $data->val($i,'D');
$status	 = $data->val($i,'E');
$luas = koma_titik($data->val($i,'F'));
//$tgl2 = koma_titik($data->val($i,'G'));
//$tgl3 = koma_titik($data->val($i,'H'));
//$tgl4 = koma_titik($data->val($i,'I'));
//$tgl5 = koma_titik($data->val($i,'J'));
//$tgl6 = koma_titik($data->val($i,'K'));
//$tgl7 = koma_titik($data->val($i,'L'));
//$tgl8 = koma_titik($data->val($i,'M'));
//$tgl9 = koma_titik($data->val($i,'N'));
//$tgl10 = koma_titik($data->val($i,'O'));
//$tgl11 = koma_titik($data->val($i,'P'));
//$tgl12 = koma_titik($data->val($i,'Q'));
       

$result2=mysqli_query($conn, "select * from db_panen_bln where estate='$estate' and ket='$ket' and detail='$detail' ");
if(mysqli_num_rows($result2) > 0){
	if($detail=='Luas Target Panen'){
		mysqli_query($conn,"update db_panen_bln set target_panen='$luas' where estate='$estate' and ket='$ket' and detail='$detail' ");
	}elseif($detail=='Luas Tanaman'){
		mysqli_query($conn,"update db_panen_bln set b1='$luas' where estate='$estate' and ket='$ket' and detail='$detail' ");
	}
	
 }else{	
 	if($detail=='Luas Target Panen'){
 	mysqli_query($conn,"INSERT INTO db_panen_bln (estate,ket,detail,target_panen)
					    VALUES ('$estate','$ket','$detail', '$luas' );");
	}elseif($detail=='Luas Tanaman'){
 	mysqli_query($conn,"INSERT INTO db_panen_bln (estate,ket,detail,b1)
					    VALUES ('$estate','$ket','$detail', '$luas' );");		
	}
	
 }


flush();
sleep(1);


  } //$Up_Zero
	} // for
    unlink($target);

 //mysqli_query($conn,"delete from db_lain2 where id='' ");
 //mysqli_query($conn,"delete from db_lain2 where id=0 ");
} //$_POST['upload'] ?>


	
    <script type="text/javascript">		
$(function () { $("#lookup0").dataTable(); });
</script>