<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
   </script>  ';
$time_sekarang = time();	
$last_upload = date("Y-m-d H:i:s", time());

if(isset($_POST['tgl'])==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = $_POST['tgl'];}
$w0 = substr($pi,0,2);
$xb0 = substr($pi,3,2);
$thn1 = substr($pi,6,4); $thn2 = $thn1-1;
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;} ?>

<main id="main" class="main">
<div class="pagetitle">
<h1>B7. Rainfall Detail [Unit]</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
<form class="row g-2" name="form_upload" id="form_upload" action="<?php echo $_SERVER['REQUEST_URI'] ?>" onSubmit="return validateForm()" method="post" enctype="multipart/form-data">              
<div class="col-md-5"><div class="input-group">
<input type="file" id="ambil" name="ambil" class="form-control" aria-describedby="inputGroupPrepend2" >                 
</div></div> 
<div class="col-md-3"><div class="input-group">
<span class="input-group-text" id="inputGroupPrepend2">Tanggal Transaksi Laporan</span>
<input type="text" name="tgl" id="tgl" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />             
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
	$upl  = $data->val($i,'AQ');//24
$tahun = $data->val($i,'A');
$periode = $data->val($i,'B');
$estate  = $data->val($i,'F');
$id_area  = $data->val($i,'E');
$id_region  = $data->val($i,'D');
$id_lokasi  = $data->val($i,'C');
$ket	 = $data->val($i,'G');
$ket2	 = $data->val($i,'H');
$detail	 = $data->val($i,'I');

$tgl1 = koma_titik($data->val($i,'J'));
$tgl2 = koma_titik($data->val($i,'K'));
$tgl3 = koma_titik($data->val($i,'L'));
$tgl4 = koma_titik($data->val($i,'M'));
$tgl5 = koma_titik($data->val($i,'N'));
$tgl6 = koma_titik($data->val($i,'O'));
$tgl7 = koma_titik($data->val($i,'P'));
$tgl8 = koma_titik($data->val($i,'Q'));
$tgl9 = koma_titik($data->val($i,'R'));
$tgl10 = koma_titik($data->val($i,'S'));
$tgl11 = koma_titik($data->val($i,'T'));
$tgl12 = koma_titik($data->val($i,'U'));
$tgl13 = koma_titik($data->val($i,'V'));
$tgl14 = koma_titik($data->val($i,'W'));
$tgl15 = koma_titik($data->val($i,'X'));
$tgl16 = koma_titik($data->val($i,'Y'));
$tgl17 = koma_titik($data->val($i,'Z'));
$tgl18 = koma_titik($data->val($i,'AA'));
$tgl19 = koma_titik($data->val($i,'AB'));
$tgl20 = koma_titik($data->val($i,'AC'));
$tgl21 = koma_titik($data->val($i,'AD'));
$tgl22 = koma_titik($data->val($i,'AE'));
$tgl23 = koma_titik($data->val($i,'AF'));
$tgl24 = koma_titik($data->val($i,'AG'));
$tgl25 = koma_titik($data->val($i,'AH'));
$tgl26 = koma_titik($data->val($i,'AI'));
$tgl27 = koma_titik($data->val($i,'AJ'));
$tgl28 = koma_titik($data->val($i,'AK'));
$tgl29 = koma_titik($data->val($i,'AL'));
$tgl30 = koma_titik($data->val($i,'AM'));
$tgl31 = koma_titik($data->val($i,'AN'));
$total = koma_titik($data->val($i,'AO'));
if($detail=='Curah Hujan Estate'){$id_detail='CHDT';}else{$id_detail='HHDT';}
//---------------------------------------------- 	
	if($upl==1 and ($detail=='Curah Hujan Estate' or $detail=='Hari Hujan Estate')){	
		$k = $i-1;
        $percent = 1+intval($k/$baris * 100)."%";
        echo '<script language="javascript">
        document.getElementById("progress").innerHTML="<div style=\"width: '.$percent.'; height:25px; background-color:#006;\">'.$percent.'</div>";
		document.getElementById("isian").innerHTML="Proses : '.$estate.' | '.$ket.'";
		document.getElementById("data2").innerHTML="File : '.basename($_FILES['ambil']['name']).'";
        </script>';
 
$result=mysqli_query($conn, "select * from db_curah_hujan_detail where tahun='$tahun' and periode='$periode' and estate='$estate' and ket2='$ket2' and detail='$detail' ");
if(mysqli_num_rows($result) > 0){
	mysqli_query($conn,"update db_curah_hujan_detail set tgl1='$tgl1', tgl2='$tgl2',tgl3='$tgl3', tgl4='$tgl4',tgl5='$tgl5', tgl6='$tgl6',tgl7='$tgl7', tgl8='$tgl8',
	tgl9='$tgl9', tgl10='$tgl10', tgl11='$tgl11', tgl12='$tgl12', tgl13='$tgl13', tgl14='$tgl14', tgl15='$tgl15', tgl16='$tgl16', tgl17='$tgl17', tgl18='$tgl18', tgl19='$tgl19',
	tgl20='$tgl20',tgl21='$tgl21',tgl22='$tgl22',tgl23='$tgl23',tgl24='$tgl24',tgl25='$tgl25',tgl26='$tgl26',tgl27='$tgl27',tgl28='$tgl28',tgl29='$tgl29',tgl30='$tgl30',
	tgl31='$tgl31',total='$total' where tahun='$tahun' and periode='$periode' and estate='$estate' and ket2='$ket2' and detail='$detail' ");
}else{	
	mysqli_query($conn,"INSERT INTO db_curah_hujan_detail (tahun,periode,estate,id_area,id_region,id_lokasi,ket,ket2,id_detail,detail,tgl1,tgl2,tgl3,tgl4,tgl5,tgl6,tgl7,
						tgl8,tgl9,tgl10,tgl11,tgl12,tgl13,tgl14,tgl15,tgl16,tgl17,tgl18,tgl19,tgl20,tgl21,tgl22,tgl23,tgl24,tgl25, 
						tgl26,tgl27,tgl28,tgl29,tgl30,tgl31, total) VALUES ('$tahun', '$periode', '$estate','$id_area','$id_region','$id_lokasi','$ket','$ket2','$id_detail', '$detail', 
						'$tgl1', '$tgl2', '$tgl3', '$tgl4', '$tgl5', '$tgl6', '$tgl7', '$tgl8','$tgl9', '$tgl10',
						'$tgl11', '$tgl12', '$tgl13', '$tgl14', '$tgl15', '$tgl16', '$tgl17', '$tgl18','$tgl19', '$tgl20',
						'$tgl21', '$tgl22', '$tgl23', '$tgl24', '$tgl25', '$tgl26', '$tgl27', '$tgl28','$tgl29', '$tgl30','$tgl31','$total' );");

flush();
sleep(1);
}
  } //$Up_Zero
	} // for
    unlink($target);
 
 
echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:100%; height:25px; background-color:#006;\">100%</div>";</script>';	
echo '<script language="javascript">document.getElementById("isian").innerHTML="Clear....";</script>';
echo '<script language="javascript">alert("Proses upload Data [Curah Hujan Detail Unit] selesai...");</script>';
} //$_POST['upload'] ?>

<link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../XJQuery/jquery-1.9.1.js"></script>
<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
<style type="text/css">div.ui-datepicker{font-size:16px; text-align:center; }</style> 
<script type="text/javascript">
$(document).ready(function(){
	$("#tgl").datepicker({buttonImageOnly: true, changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy"});
    $( "#tgl" ).datepicker({ 
        onClose: function() {
            var date2 = $('#tgl').datepicker('getDate');
            date2.setDate(date2.getDate()-1)
        } }); });		
</script>