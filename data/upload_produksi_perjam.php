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
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;} 
$tg = (str_replace('tgl','',$ptg1)*12)-3;

function toAlpha($number, $alphabet){
        $count = count($alphabet);
        if ($number <= $count) {
            return $alphabet[$number - 1]; }
        $alpha = '';
        while ($number > 0) {
            $modulo = ($number - 1) % $count;
            $alpha  = $alphabet[$modulo] . $alpha;
            $number = floor((($number - $modulo) / $count));
        }
        return $alpha;
    }
 //echo  toAlpha2(30,range('A','Z'));

?>

<main id="main" class="main">
<div class="pagetitle">
<h1>Upload Produksi Per Jam</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title  accept=".xlsx, .xls, .csv" -->

<div class="row"><div class="col-lg-12">
<form class="row g-2" name="form_upload" id="form_upload" action="<?php echo $_SERVER['REQUEST_URI'] ?>" onSubmit="return validateForm()" method="post" enctype="multipart/form-data">              
<div class="col-md-5"><div class="input-group">
<input type="file" id="ambil" name="ambil" class="form-control" aria-describedby="inputGroupPrepend2" accept=".xls" >             
</div></div>  
<div class="col-md-3"><div class="input-group">
<span class="input-group-text" id="inputGroupPrepend2">Tanggal Upload</span>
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
	$tes=array();
    $target = "../temp/".basename($_FILES['ambil']['name']) ;
    move_uploaded_file($_FILES['ambil']['tmp_name'], $target);
        $data = new Spreadsheet_Excel_Reader($target,false);
		//$data = new SpreadsheetReader($target); 
    $baris = $data->rowcount($sheet_index=0);
   for ($i=2; $i<=$baris; $i++){
	//$upl  = $data->val($i,'NQ');//24
	//if($upl>0){	
		$k = $i-1;
        $percent = 1+intval($k/$baris * 100)."%";


$tahun 	 = $data->val($i,'A');
$periode = $data->val($i,'B');
$estate  = $data->val($i,'C');
$ket 	 = $data->val($i,'G');
$int_ext = $data->val($i,'H');

$jam02 = koma_titik($data->val($i, toAlpha($tg,range('A','Z')) ));
$jam04 = koma_titik($data->val($i, toAlpha($tg+1,range('A','Z')) ));
$jam06 = koma_titik($data->val($i, toAlpha($tg+2,range('A','Z')) ));
$jam08 = koma_titik($data->val($i, toAlpha($tg+3,range('A','Z')) ));
$jam10 = koma_titik($data->val($i, toAlpha($tg+4,range('A','Z')) ));
$jam12 = koma_titik($data->val($i, toAlpha($tg+5,range('A','Z')) ));
$jam14 = koma_titik($data->val($i, toAlpha($tg+6,range('A','Z')) ));
$jam16 = koma_titik($data->val($i, toAlpha($tg+7,range('A','Z')) ));
$jam18 = koma_titik($data->val($i, toAlpha($tg+8,range('A','Z')) ));
$jam20 = koma_titik($data->val($i, toAlpha($tg+9,range('A','Z')) ));
$jam22 = koma_titik($data->val($i, toAlpha($tg+10,range('A','Z')) ));
$jam24 = koma_titik($data->val($i, toAlpha($tg+11,range('A','Z')) ));



//$result=mysqli_query($conn, "select * from db_produksi_perjam where tahun='$tahun' and periode='$periode' and estate='$estate' and ket='TON' and int_ext='I' ");
//if(mysqli_num_rows($result) > 0){
$sum = ($jam02+$jam04+$jam06+$jam08+$jam10+$jam12+$jam14+$jam16+$jam18+$jam20+$jam22+$jam24);	
if($sum>0){	

        echo '<script language="javascript">
        document.getElementById("progress").innerHTML="<div style=\"width: '.$percent.'; height:25px; background-color:#006;\">'.$percent.'</div>";
		document.getElementById("isian").innerHTML="Upload : '.$i.' dari '.$baris.'=>'.$data->val($i,'C').' | '.$data->val($i,'G').$data->val($i,'H').' : '.$sum.'";
		document.getElementById("data2").innerHTML="File : '.basename($_FILES['ambil']['name']).'";
        </script>';
		
	mysqli_query($conn,"update db_produksi_perjam set 
	".$ptg1.'_2'."='$jam02', 
	".$ptg1.'_4'."='$jam04',
	".$ptg1.'_6'."='$jam06',
	".$ptg1.'_8'."='$jam08',
	".$ptg1.'_10'."='$jam10',
	".$ptg1.'_12'."='$jam12',
	".$ptg1.'_14'."='$jam14',
	".$ptg1.'_16'."='$jam16',
	".$ptg1.'_18'."='$jam18',
	".$ptg1.'_20'."='$jam20',
	".$ptg1.'_22'."='$jam22',
	".$ptg1.'_24'."='$jam24'
 where tahun='$tahun' and periode='$periode' and estate='$estate' and ket='$ket' and int_ext='$int_ext' ");	
}
 //echo $tahun.'|'.$periode.'|'.$estate.'|'.$ket.'|'.$int_ext.'|'.$jam02+$jam04+$jam06+$jam08+$jam10+$jam12+$jam14+$jam16+$jam18+$jam20+$jam22+$jam24.'<br>';
flush();
sleep(1);
//}

 // } //$Up_Zero
	} // for
    
	unlink($target);
//========================= 	
	
	


	
//echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:100%; height:25px; background-color:#006;\">100%</div>";</script';	
echo '<script language="javascript">alert("Proses upload Data selesai...");</script>';	
} ?>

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