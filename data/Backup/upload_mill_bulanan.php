<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
$time_sekarang = time();	
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>B3. Mill Process</h1>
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
		//$data = new SpreadsheetReader($target); 
    $baris = $data->rowcount($sheet_index=0);
   for ($i=2; $i<=$baris; $i++){
	$upl  = $data->val($i,'S');//24
	if($upl==1){	
		$k = $i-1;
        $percent = 1+intval($k/$baris * 100)."%";
        echo '<script language="javascript">
        document.getElementById("progress").innerHTML="<div style=\"width: '.$percent.'; height:25px; background-color:#006;\">'.$percent.'</div>";
		document.getElementById("isian").innerHTML="Row : '.number_format($k,0,",",".").'";
		document.getElementById("data2").innerHTML="File : '.basename($_FILES['ambil']['name']).'";
        </script>';


$tahun = $data->val($i,'A');
$mill  = $data->val($i,'B');
$ket	 = $data->val($i,'C');
$detail	 = $data->val($i,'D');

$jan = koma_titik($data->val($i,'E'));
$feb = koma_titik($data->val($i,'F'));
$mar = koma_titik($data->val($i,'G'));
$apr = koma_titik($data->val($i,'H'));
$mei = koma_titik($data->val($i,'I'));
$jun = koma_titik($data->val($i,'J'));
$jul = koma_titik($data->val($i,'K'));
$agt = koma_titik($data->val($i,'L'));
$sep = koma_titik($data->val($i,'M'));
$okt = koma_titik($data->val($i,'M'));
$nov = koma_titik($data->val($i,'O'));
$des = koma_titik($data->val($i,'P'));
$total = koma_titik($data->val($i,'Q'));
        

$result2=mysqli_query($conn, "select * from db_mill_bln where tahun='$tahun' and mill='$mill' and ket='$ket' and detail='$detail' ");
if(mysqli_num_rows($result2) > 0){
	mysqli_query($conn,"update db_mill_bln set b1='$jan', b2='$feb', b3='$mar', b4='$apr', b5='$mei', 
	b6='$jun', b7='$jul', b8='$agt', b9='$sep', b10='$okt', b11='$nov', b12='$des'
 	where tahun='$tahun' and mill='$mill' and ket='$ket' and detail='$detail' ");
 }else{	
 	mysqli_query($conn,"INSERT INTO db_mill_bln (tahun, mill,ket,detail,b1,b2,b3,b4,b5,b6,b7,b8,b9,b10,b11,b12)
					    VALUES ('$tahun', '$mill','$ket','$detail', '$jan', '$feb', '$mar', '$apr', '$mei', '$jun', '$jul', '$agt','$sep', '$okt',
						'$nov', '$des' );");
 }

flush();
sleep(1);

  } //$Up_Zero
	} // for
    unlink($target);
} //$_POST['upload'] 
?>


	
    <script type="text/javascript">		
$(function () { $("#lookup0").dataTable(); });
</script>