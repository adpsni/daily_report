<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
$time_sekarang = time();	     

if(isset($_GET['pi'])==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if($pi==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $pi;}
$w0 = substr($pi,8,2);
$xb0 = substr($pi,5,2);
$thn1 = substr($pi,0,4);
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>A5. Harvesting Management Administrator</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
<form class="row g-2" name="form_upload" id="form_upload" action="<?php echo $_SERVER['REQUEST_URI'] ?>" onSubmit="return validateForm()" method="post" enctype="multipart/form-data" data-toggle="validator">              
<div class="col-md-5"><div class="input-group">
<input type="file" id="ambil" name="ambil" class="form-control" aria-describedby="inputGroupPrepend2" >                 
</div></div> 
<div class="col-md-2"><div class="input-group">
<span class="input-group-text" id="inputGroupPrepend2">Tgl</span>
<select id="tgl" name="tgl" aria-describedby="inputGroupPrepend2" class="form-control" required >
<option value="" selected>-Pilih-</option>
<?php 
$smu2 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' ");	
	while ($smu = mysqli_fetch_array($smu2)){
	if($smu['id_detail1']==$ptg1){$f = 'disabled';}else{$f='';}
echo '<option value="'.$smu['tgl'].'" '.$f.'>'.$smu['tgl'].'</option>
	  '; }  ?>
</select>               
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
 $tgl = $_POST['tgl'];
    $target = "../temp/".basename($_FILES['ambil']['name']) ;
    move_uploaded_file($_FILES['ambil']['tmp_name'], $target);
        $data = new Spreadsheet_Excel_Reader($target,false);
		//$data = new SpreadsheetReader($target); 
    $baris = $data->rowcount($sheet_index=0);
   for ($i=2; $i<=$baris; $i++){
	$upl  = $data->val($i,'AN');//24
	if($upl==1){	
		$k = $i-1;
        $percent = 1+intval($k/$baris * 100)."%";
        echo '<script language="javascript">
        document.getElementById("progress").innerHTML="<div style=\"width: '.$percent.'; height:25px; background-color:#006;\">'.$percent.'</div>";
		document.getElementById("isian").innerHTML="Row : '.number_format($k,0,",",".").'";
		document.getElementById("data2").innerHTML="File : '.basename($_FILES['ambil']['name']).'";
        </script>';


$tahun   = $data->val($i,'A');
$periode = $data->val($i,'B');
$estate  = $data->val($i,'C');
$ket	 = $data->val($i,'D');
$detail	 = $data->val($i,'E');
$status	 = $data->val($i,'F');

if($tgl==1){
$da = str_replace("1","G",$tgl); 
}elseif($tgl==2){	
$da = str_replace("2","H",$tgl); 
}elseif($tgl==3){	
$da = str_replace("3","I",$tgl); 
}elseif($tgl==4){	
$da = str_replace("4","J",$tgl); 
}elseif($tgl==5){	
$da = str_replace("5","K",$tgl);
}elseif($tgl==6){ 	
$da = str_replace("6","L",$tgl); 
}elseif($tgl==7){	
$da = str_replace("7","M",$tgl); 	
}elseif($tgl==8){
$da = str_replace("8","N",$tgl);
}elseif($tgl==9){ 	
$da = str_replace("9","O",$tgl); 
}elseif($tgl==10){	
$da = str_replace("10","P",$tgl); 
}elseif($tgl==11){	
$da = str_replace("11","Q",$tgl);
}elseif($tgl==12){	 	
$da = str_replace("12","R",$tgl);
}elseif($tgl==13){	
$da = str_replace("13","S",$tgl); 	
}elseif($tgl==14){	
$da = str_replace("14","T",$tgl); 
}elseif($tgl==15){		
$da = str_replace("15","U",$tgl); 
}elseif($tgl==16){		
$da = str_replace("16","V",$tgl);
}elseif($tgl==17){	 	
$da = str_replace("17","W",$tgl); 
}elseif($tgl==18){		
$da = str_replace("18","X",$tgl); 
}elseif($tgl==19){		
$da = str_replace("19","Y",$tgl); 
}elseif($tgl==20){		
$da = str_replace("20","Z",$tgl); 	
}elseif($tgl==21){
$da = str_replace("21","AA",$tgl); 	
}elseif($tgl==22){
$da = str_replace("22","AB",$tgl); 	
}elseif($tgl==23){
$da = str_replace("23","AC",$tgl); 
}elseif($tgl==24){	
$da = str_replace("24","AD",$tgl); 
}elseif($tgl==25){
$da = str_replace("25","AE",$tgl); 	
}elseif($tgl==26){
$da = str_replace("26","AF",$tgl); 	
}elseif($tgl==27){
$da = str_replace("27","AG",$tgl); 
}elseif($tgl==28){	
$da = str_replace("28","AH",$tgl); 
}elseif($tgl==29){	
$da = str_replace("29","AI",$tgl); 	
}elseif($tgl==30){
$da = str_replace("30","AJ",$tgl); 	
}elseif($tgl==31){
$da = str_replace("31","AK",$tgl); 	
 }

$data_tgl = koma_titik($data->val($i, $da ));
$total = koma_titik($data->val($i,'AL'));
$tgl_update = 'tgl'.$tgl;

$result=mysqli_query($conn, "select * from db_panen where tahun='$tahun' and periode='$periode' and estate='$estate' and ket='$ket' and detail='$detail' ");

if(mysqli_num_rows($result) > 0){
	if($data_tgl>0){
		echo $tgl_update.' '.$data_tgl.'<br>';
	mysqli_query($conn,"update db_panen set ".$tgl_update."='$data_tgl', total='$total'
 	where tahun='$tahun' and periode='$periode' and estate='$estate' and ket='$ket' and detail='$detail' ");
	}
 


flush();
sleep(1);
} //end result

  } //end Up_Zero
	} // end for
    unlink($target);

} //$_POST['upload'] ?>


	
    <script type="text/javascript">		
$(function () { $("#lookup0").dataTable(); });
</script>