<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
$time_sekarang = time();	
if(isset($_GET['pu'])==''){$pu = 'BGA';}else{$pu = $_GET['pu'];}
if(isset($_GET['pi'])==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if(isset($_GET['pl'])==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $_GET['pl'];}
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>Upload Harvesting</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
<form class="row g-2" name="form_upload" id="form_upload" action="upload_panen_harian" onSubmit="return validateForm()" method="post" enctype="multipart/form-data" data-toggle="validator">              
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
<div id="progress" style="width:600px;border:1px solid #ccc;"></div>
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
	$upl  = $data->val($i,'AM');//24
	if($upl==1){	
        //$barisreal = $baris-1;
        $k = $i-1;
        $percent = intval($i/$baris * 100)."%";
        echo '<script language="javascript">
        document.getElementById("progress").innerHTML="<div style=\"width:'.$percent.'; height:20px; background-color:#0F0\">'.number_format($i,0,",",".").' / '.$percent.'</div>";
		document.getElementById("data2").innerHTML="File : '.basename($_FILES['ambil']['name']).'";
        </script>';


$periode = $data->val($i,'A');
$estate  = $data->val($i,'B');
$ket	 = $data->val($i,'C');
$detail	 = $data->val($i,'D');
$status	 = $data->val($i,'E');

$tgl1 = koma_titik($data->val($i,'F'));
$tgl2 = koma_titik($data->val($i,'G'));
$tgl3 = koma_titik($data->val($i,'H'));
$tgl4 = koma_titik($data->val($i,'I'));
$tgl5 = koma_titik($data->val($i,'J'));
$tgl6 = koma_titik($data->val($i,'K'));
$tgl7 = koma_titik($data->val($i,'L'));
$tgl8 = koma_titik($data->val($i,'M'));
$tgl9 = koma_titik($data->val($i,'N'));
$tgl10 = koma_titik($data->val($i,'O'));
$tgl11 = koma_titik($data->val($i,'P'));
$tgl12 = koma_titik($data->val($i,'Q'));
$tgl13 = koma_titik($data->val($i,'R'));
$tgl14 = koma_titik($data->val($i,'S'));
$tgl15 = koma_titik($data->val($i,'T'));
$tgl16 = koma_titik($data->val($i,'U'));
$tgl17 = koma_titik($data->val($i,'V'));
$tgl18 = koma_titik($data->val($i,'W'));
$tgl19 = koma_titik($data->val($i,'X'));
$tgl20 = koma_titik($data->val($i,'Y'));
$tgl21 = koma_titik($data->val($i,'Z'));
$tgl22 = koma_titik($data->val($i,'AA'));
$tgl23 = koma_titik($data->val($i,'AB'));
$tgl24 = koma_titik($data->val($i,'AC'));
$tgl25 = koma_titik($data->val($i,'AD'));
$tgl26 = koma_titik($data->val($i,'AE'));
$tgl27 = koma_titik($data->val($i,'AF'));
$tgl28 = koma_titik($data->val($i,'AG'));
$tgl29 = koma_titik($data->val($i,'AH'));
$tgl30 = koma_titik($data->val($i,'AI'));
$tgl31 = koma_titik($data->val($i,'AJ'));
$total = koma_titik($data->val($i,'AK'));

//$jan = koma_titik($data->val($i,'AO'));
//$feb = koma_titik($data->val($i,'AP'));
//$mar = koma_titik($data->val($i,'AQ'));
//$apr = koma_titik($data->val($i,'AR'));
//$mei = koma_titik($data->val($i,'AS'));
//$jun = koma_titik($data->val($i,'AT'));
//$jul = koma_titik($data->val($i,'AU'));
//$agt = koma_titik($data->val($i,'AV'));
//$sep = koma_titik($data->val($i,'AW'));
//$okt = koma_titik($data->val($i,'AX'));
//$nov = koma_titik($data->val($i,'AY'));
//$des = koma_titik($data->val($i,'AZ'));          

//$h1 = koma_titik($data->val($i,'BB'));
//$h2 = koma_titik($data->val($i,'BC'));
//$h3 = koma_titik($data->val($i,'BD'));
//$h4 = koma_titik($data->val($i,'BE'));
//$h5 = koma_titik($data->val($i,'BF'));
//$h6 = koma_titik($data->val($i,'BG'));
//$h7 = koma_titik($data->val($i,'BH'));
//$h8 = koma_titik($data->val($i,'BI'));
//$h9 = koma_titik($data->val($i,'BJ'));
//$h10 = koma_titik($data->val($i,'BK'));
//$h11 = koma_titik($data->val($i,'BL'));
//$h12 = koma_titik($data->val($i,'BM'));

$result=mysqli_query($conn, "select * from db_panen where periode='$periode' and estate='$estate' and ket='$ket' and detail='$detail' ");
//$result2=mysqli_query($conn, "select * from db_panen_bln where estate='$estate' and ket='$ket' and detail='$detail' ");
//if(mysqli_num_rows($result2) > 0){
//	mysqli_query($conn,"update db_panen_bln set b1='$jan', b2='$feb', b3='$mar', b4='$apr', b5='$mei', 
//	b6='$jun', b7='$jul', b8='$agt', b9='$sep', b10='$okt', b11='$nov', b12='$des', h1='$h1', h2='$h2', h3='$h3', h4='$h4', h5='$h5', 
//	h6='$h6', h7='$h7', h8='$h8', h9='$h9', h10='$h10', h11='$h11', h12='$h12' where estate='$estate' and ket='$ket' and detail='$detail' ");
// }else{	
// 	mysqli_query($conn,"INSERT INTO db_panen_bln (estate,ket,detail,status,b1,b2,b3,b4,b5,b6,b7,b8,b9,b10,b11,b12, h1,h2,h3,h4,h5,h6,h7,h8,h9,h10,h11,h12)
//					    VALUES ('$estate','$ket','$detail', '$status', '$jan', '$feb', '$mar', '$apr', '$mei', '$jun', '$jul', '$agt','$sep', '$okt',
//						'$nov', '$des', '$h1', '$h2', '$h3', '$h4', '$h5', '$h6', '$h7', '$h8','$h9', '$h10', '$h11', '$h12' );");
// }
if(mysqli_num_rows($result) > 0){
	mysqli_query($conn,"update db_panen set status='$status',tgl1='$tgl1', tgl2='$tgl2',tgl3='$tgl3', tgl4='$tgl4',tgl5='$tgl5', 
	tgl6='$tgl6',tgl7='$tgl7', tgl8='$tgl8',tgl9='$tgl9', tgl10='$tgl10', tgl11='$tgl11', tgl12='$tgl12', tgl13='$tgl13', tgl14='$tgl14', 
	tgl15='$tgl15', tgl16='$tgl16', tgl17='$tgl17', tgl18='$tgl18', tgl19='$tgl19',tgl20='$tgl20',tgl21='$tgl21',tgl22='$tgl22',
	tgl23='$tgl23',tgl24='$tgl24',tgl25='$tgl25',tgl26='$tgl26',tgl27='$tgl27',tgl28='$tgl28',tgl29='$tgl29',tgl30='$tgl30',tgl31='$tgl31',total='$total'
 where periode='$periode' and estate='$estate' and ket='$ket' and detail='$detail' ");
}else{	
	mysqli_query($conn,"INSERT INTO db_panen (periode,estate,ket,detail,status,tgl1,tgl2,tgl3,tgl4,tgl5,tgl6,tgl7,tgl8,tgl9,tgl10,
						tgl11,tgl12,tgl13,tgl14,tgl15,tgl16,tgl17,tgl18,tgl19,tgl20,tgl21,tgl22,tgl23,tgl24,tgl25, 
						tgl26,tgl27,tgl28,tgl29,tgl30,tgl31,total) VALUES ('$periode', '$estate','$ket','$detail','$status', 
						'$tgl1', '$tgl2', '$tgl3', '$tgl4', '$tgl5', '$tgl6', '$tgl7', '$tgl8','$tgl9', '$tgl10',
						'$tgl11', '$tgl12', '$tgl13', '$tgl14', '$tgl15', '$tgl16', '$tgl17', '$tgl18','$tgl19', '$tgl20',
						'$tgl21', '$tgl22', '$tgl23', '$tgl24', '$tgl25', '$tgl26', '$tgl27', '$tgl28','$tgl29', '$tgl30','$tgl31','$total' );");

flush();
sleep(1);
}

  } //$Up_Zero
	} // for
    unlink($target);

 //mysqli_query($conn,"delete from db_lain2 where id='' ");
 //mysqli_query($conn,"delete from db_lain2 where id=0 ");
} //$_POST['upload'] ?>


	
    <script type="text/javascript">		
$(function () { $("#lookup0").dataTable(); });
</script>