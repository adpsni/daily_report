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

<link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css"/>
<script type="text/javascript" src="DataTables/datatables.min.js"></script>  
<style>
.table-responsive>.fixed-column {
    position: absolute;
    display: inline-block;
    width: auto;
    border-right: 1px solid #ddd;
    background:#FFF;}
@media(min-width:768px) {
    .table-responsive>.fixed-column {
        display: none; } }
</style>

<main id="main" class="main">
<div class="pagetitle">
<h1>A5. Harvesting Management (Pusingan Panen per Blok) Echo</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
<form class="row g-2" name="form_upload" id="form_upload" action="<?php echo $_SERVER['REQUEST_URI'] ?>" onSubmit="return validateForm()" method="post" enctype="multipart/form-data" data-toggle="validator">              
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
	$data_error = array();

echo '
<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<div class="table-responsive">        
<table id="example2" class="table-hover table-bordered" width="100%">
<thead>   
<tr class="text-white bg-primary" style="border: 1px solid black">                            
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center">No</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Tahun</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Bulan</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Unit</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Kadvel</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Blok</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">TT</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">TM</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Panen</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Ket</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Stt</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">1</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">2</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">3</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">4</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">5</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">6</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">7</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">8</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">9</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">10</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">11</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">12</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">13</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">14</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">15</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">16</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">17</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">18</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">19</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">20</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">21</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">22</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">23</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">24</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">25</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">26</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">27</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">28</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">29</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">30</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">31</th>
		</tr>';
			
   for ($i=3; $i<=$baris; $i++){

$tahun 	 = $data->val($i,'A');
$periode = $data->val($i,'B');
$estate  = $data->val($i,'C');
$kadvel	 = $data->val($i,'D');
$blok	 = $data->val($i,'E');
$tt	 	 = $data->val($i,'F');
$luastm  = $data->val($i,'G');
$luaspn	 = $data->val($i,'H');


$tgl1 = koma_titik($data->val($i,'I')); $pus1 = koma_titik($data->val($i,'AP'));
$tgl2 = koma_titik($data->val($i,'J')); $pus2 = koma_titik($data->val($i,'AQ'));
$tgl3 = koma_titik($data->val($i,'K')); $pus3 = koma_titik($data->val($i,'AR'));
$tgl4 = koma_titik($data->val($i,'L')); $pus4 = koma_titik($data->val($i,'AS'));
$tgl5 = koma_titik($data->val($i,'M')); $pus5 = koma_titik($data->val($i,'AT'));
$tgl6 = koma_titik($data->val($i,'N')); $pus6 = koma_titik($data->val($i,'AU'));
$tgl7 = koma_titik($data->val($i,'O')); $pus7 = koma_titik($data->val($i,'AV'));
$tgl8 = koma_titik($data->val($i,'P')); $pus8 = koma_titik($data->val($i,'AW'));
$tgl9 = koma_titik($data->val($i,'Q')); $pus9 = koma_titik($data->val($i,'AX'));
$tgl10 = koma_titik($data->val($i,'R')); $pus10 = koma_titik($data->val($i,'AY'));
$tgl11 = koma_titik($data->val($i,'S')); $pus11 = koma_titik($data->val($i,'AZ'));
$tgl12 = koma_titik($data->val($i,'T')); $pus12 = koma_titik($data->val($i,'BA'));
$tgl13 = koma_titik($data->val($i,'U')); $pus13 = koma_titik($data->val($i,'BB'));
$tgl14 = koma_titik($data->val($i,'V')); $pus14 = koma_titik($data->val($i,'BC'));
$tgl15 = koma_titik($data->val($i,'W')); $pus15 = koma_titik($data->val($i,'BD'));
$tgl16 = koma_titik($data->val($i,'X')); $pus16 = koma_titik($data->val($i,'BE'));
$tgl17 = koma_titik($data->val($i,'Y')); $pus17 = koma_titik($data->val($i,'BF'));
$tgl18 = koma_titik($data->val($i,'Z')); $pus18 = koma_titik($data->val($i,'BG'));
$tgl19 = koma_titik($data->val($i,'AA')); $pus19 = koma_titik($data->val($i,'BH'));
$tgl20 = koma_titik($data->val($i,'AB')); $pus20 = koma_titik($data->val($i,'BI'));
$tgl21 = koma_titik($data->val($i,'AC')); $pus21 = koma_titik($data->val($i,'BJ'));
$tgl22 = koma_titik($data->val($i,'AD')); $pus22 = koma_titik($data->val($i,'BK'));
$tgl23 = koma_titik($data->val($i,'AE')); $pus23 = koma_titik($data->val($i,'BL'));
$tgl24 = koma_titik($data->val($i,'AF')); $pus24 = koma_titik($data->val($i,'BM'));
$tgl25 = koma_titik($data->val($i,'AG')); $pus25 = koma_titik($data->val($i,'BN'));
$tgl26 = koma_titik($data->val($i,'AH')); $pus26 = koma_titik($data->val($i,'BO'));
$tgl27 = koma_titik($data->val($i,'AI')); $pus27 = koma_titik($data->val($i,'BP'));
$tgl28 = koma_titik($data->val($i,'AJ')); $pus28 = koma_titik($data->val($i,'BQ'));
$tgl29 = koma_titik($data->val($i,'AK')); $pus29 = koma_titik($data->val($i,'BR'));
$tgl30 = koma_titik($data->val($i,'AL')); $pus30 = koma_titik($data->val($i,'BS'));
$tgl31 = koma_titik($data->val($i,'AM')); $pus31 = koma_titik($data->val($i,'BT'));
$total = koma_titik($data->val($i,'AN')); 

//function Search($value, $array){return (array_search($value, $array, true)); }
//    $array = array(45, 5, 1, 22, 22, 10, 10);
//    $value = "10";
//    print_r(Search($value, $array));

if(substr($estate,0,4)=='AREA'){
$result=mysqli_query($conn, "select * from db_monitoring_upload where tahun='$tahun' and periode='$periode' and estate='$estate' and id_menu='4' and ket='HARIAN' and user='$fullname' ");
if(mysqli_num_rows($result) > 0){
	mysqli_query($conn,"update db_monitoring_upload set ".$ptg1."='$last_upload' where tahun='$tahun' and periode='$periode' and estate='$estate' and id_menu='4' and ket='HARIAN' and user='$fullname' ");
}else{
	mysqli_query($conn,"INSERT INTO db_monitoring_upload (tahun, periode, estate,user, id_menu, detail_menu, ket, $ptg1) VALUES 
		('$tahun', '$periode', '$estate','$fullname','4','HARVESTING', 'HARIAN', '$last_upload' );");	
	} }
		
//$a=array($pus1,$pus2,$pus3,$pus4,$pus5,$pus6,$pus7,$pus8,$pus9,$pus10,$pus11,$pus12,$pus13,$pus14,$pus15,$pus16,$pus17,$pus18,$pus19,$pus20,$pus21,$pus22,$pus23,$pus24,$pus25,$pus26,$pus27,$pus28,$pus29,$pus30,$pus31);
//$b=array($tgl1,$tgl2,$tgl3,$tgl4,$tgl5,$tgl6,$tgl7,$tgl8,$tgl9,$tgl10,$tgl11,$tgl12,$tgl13,$tgl14,$tgl15,$tgl16,$tgl17,$tgl18,$tgl19,$tgl20,$tgl21,$tgl22,$tgl23,$tgl24,$tgl25,$tgl26,$tgl27,$tgl28,$tgl29,$tgl30,$tgl31);
//$ada_dua = array_search("-",$b,true);
//echo $ada_satu.':'.$ada_dua.'<br>';
//echo $i.'='.$tgl1.' | '.$pus1.'<br>';

	if(strlen($blok)==4){	
		$k = $i-1;
        $percent = 1+intval($k/$baris * 100)."%";
        echo '<script language="javascript">
        document.getElementById("progress").innerHTML="<div style=\"width: '.$percent.'; height:25px; background-color:#006;\">'.$percent.'</div>";
		document.getElementById("isian").innerHTML="Row : '.number_format($k,0,",",".").' ('.$udt.' dari '.$baris.')";
		document.getElementById("data2").innerHTML="File : '.basename($_FILES['ambil']['name']).'";
        </script>';
		
$idunit=mysqli_query($conn, "select * from db_region where nama_region='$estate' ");
	while($row2 = mysqli_fetch_array($idunit)) { $id_ar = $row2['ar']; $id_rg = $row2['rg']; $id_lk = $row2['lokasi']; $status = $row2['reg']; }	
		
$result=mysqli_query($conn, "select * from db_pusingan_blok where tahun='$tahun' and periode='$periode' and estate='$estate' and blok='$blok' and id_detail='LUAS' ");
if(mysqli_num_rows($result) > 0){ $stt = 'Update';}else{$stt='Insert';}
				
//	mysqli_query($conn,"update db_pusingan_blok set status='$status',kadvel='$kadvel',tt='$tt',luastm='$luastm',luaspn='$luaspn',  
//	tgl1='$tgl1', tgl2='$tgl2', tgl3='$tgl3', tgl4='$tgl4', tgl5='$tgl5', tgl6='$tgl6',tgl7='$tgl7', tgl8='$tgl8', tgl9='$tgl9', tgl10='$tgl10', 
//	tgl11='$tgl11', tgl12='$tgl12', tgl13='$tgl13', tgl14='$tgl14', tgl15='$tgl15', tgl16='$tgl16', tgl17='$tgl17', tgl18='$tgl18', tgl19='$tgl19', tgl20='$tgl20',
//	tgl21='$tgl21', tgl22='$tgl22', tgl23='$tgl23', tgl24='$tgl24',tgl25='$tgl25', tgl26='$tgl26', tgl27='$tgl27', tgl28='$tgl28', tgl29='$tgl29', tgl30='$tgl30', 
//	tgl31='$tgl31', total='$total', id_area='$id_ar', id_region='$id_rg', id_lokasi='$id_lk' 
//	where tahun='$tahun' and periode='$periode' and estate='$estate' and blok='$blok' and id_detail='LUAS' ");

//	mysqli_query($conn,"update db_pusingan_blok set status='$status',kadvel='$kadvel',tt='$tt',luastm='$luastm',luaspn='$luaspn',  
//	tgl1='$pus1', tgl2='$pus2', tgl3='$pus3', tgl4='$pus4', tgl5='$pus5', tgl6='$pus6', tgl7='$pus7', tgl8='$pus8', tgl9='$pus9', tgl10='$pus10', 
//	tgl11='$pus11', tgl12='$pus12', tgl13='$pus13', tgl14='$pus14', tgl15='$pus15', tgl16='$pus16', tgl17='$pus17', tgl18='$pus18', tgl19='$pus19', tgl20='$pus20',
//	tgl21='$pus21', tgl22='$pus22', tgl23='$pus23', tgl24='$pus24',tgl25='$pus25', tgl26='$pus26', tgl27='$pus27', tgl28='$pus28', tgl29='$pus29', tgl30='$pus30', 
//	tgl31='$pus31', id_area='$id_ar', id_region='$id_rg', id_lokasi='$id_lk' 
//	where tahun='$tahun' and periode='$periode' and estate='$estate' and blok='$blok' and id_detail='PUSP' ");


//}else{	
	//mysqli_query($conn,"INSERT INTO db_pusingan_blok (tahun,periode,estate,status,id_area,id_region,id_lokasi,kadvel,blok,tt,luastm,luaspn,id_detail,detail,
	//tgl1,tgl2,tgl3,tgl4,tgl5,tgl6,tgl7,tgl8,tgl9,tgl10,tgl11,tgl12,tgl13,tgl14,tgl15,tgl16,tgl17,tgl18,tgl19,tgl20,tgl21,tgl22,tgl23,tgl24,tgl25,tgl26,tgl27,tgl28,tgl29,tgl30,tgl31,total)     VALUES ('$tahun','$periode','$estate','$status','$id_ar','$id_rg','$id_lk','$kadvel','$blok','$tt','$luastm','$luaspn','LUAS','Pusingan (Luas)',
	//'$tgl1', '$tgl2', '$tgl3', '$tgl4', '$tgl5', '$tgl6', '$tgl7', '$tgl8','$tgl9', '$tgl10', '$tgl11', '$tgl12', '$tgl13', '$tgl14', '$tgl15', 
	//'$tgl16', '$tgl17', '$tgl18','$tgl19', '$tgl20', '$tgl21', '$tgl22', '$tgl23', '$tgl24', '$tgl25', '$tgl26', '$tgl27', '$tgl28','$tgl29', '$tgl30','$tgl31','$total' );");


	//mysqli_query($conn,"INSERT INTO db_pusingan_blok (tahun,periode,estate,status,id_area,id_region,id_lokasi,kadvel,blok,tt,luastm,luaspn,id_detail,detail,
	//tgl1,tgl2,tgl3,tgl4,tgl5,tgl6,tgl7,tgl8,tgl9,tgl10,tgl11,tgl12,tgl13,tgl14,tgl15,tgl16,tgl17,tgl18,tgl19,tgl20,tgl21,tgl22,tgl23,tgl24,tgl25,tgl26,tgl27,tgl28,tgl29,tgl30,tgl31)     VALUES ('$tahun','$periode','$estate','$status','$id_ar','$id_rg','$id_lk','$kadvel','$blok','$tt','$luastm','$luaspn','PUSP','Pusingan (Hari)',
	//'$pus1', '$pus2', '$pus3', '$pus4', '$pus5', '$pus6', '$pus7', '$pus8','$pus9', '$pus10', '$pus11', '$pus12', '$pus13', '$pus14', '$pus15', 
	//'$pus16', '$pus17', '$pus18','$pus19', '$pus20', '$pus21', '$pus22', '$pus23', '$pus24', '$pus25', '$pus26', '$pus27', '$pus28','$pus29', '$pus30','$pus31' );");	


//flush();
//sleep(1);
//}

			echo '<tr>
			<td style="vertical-align:middle;text-align:center;">'.($i-2).'</td>
			<td style="vertical-align:middle;text-align:center;">'.$tahun.'</td>
			<td style="vertical-align:middle;text-align:center;">'.$periode.'</td>
			<td style="vertical-align:middle;text-align:center;">'.$estate.'</td>
			<td style="vertical-align:middle;text-align:center;">'.$kadvel.'</td>
			<td style="vertical-align:middle;text-align:center;">'.$blok.'</td>
			<td style="vertical-align:middle;text-align:center;">'.$tt.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$luastm.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$luaspn.'</td>
			<td style="vertical-align:middle;text-align:right;">LUAS</td>
			<td style="vertical-align:middle;text-align:right;">'.$stt.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl1.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl2.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl3.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl4.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl5.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl6.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl7.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl8.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl9.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl10.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl11.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl12.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl13.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl14.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl15.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl16.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl17.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl18.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl19.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl20.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl21.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl22.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl23.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl24.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl25.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl26.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl27.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl28.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl29.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl30.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$tgl31.'</td>						
			</tr>';

			echo '<tr>
			<td style="vertical-align:middle;text-align:center;"></td>
			<td style="vertical-align:middle;text-align:center;">'.$tahun.'</td>
			<td style="vertical-align:middle;text-align:center;">'.$periode.'</td>
			<td style="vertical-align:middle;text-align:center;">'.$estate.'</td>
			<td style="vertical-align:middle;text-align:center;">'.$kadvel.'</td>
			<td style="vertical-align:middle;text-align:center;">'.$blok.'</td>
			<td style="vertical-align:middle;text-align:center;">'.$tt.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$luastm.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$luaspn.'</td>
			<td style="vertical-align:middle;text-align:right;">HARI</td>
			<td style="vertical-align:middle;text-align:right;">'.$stt.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus1.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus2.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus3.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus4.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus5.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus6.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus7.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus8.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus9.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus10.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus11.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus12.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus13.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus14.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus15.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus16.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus17.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus18.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus19.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus20.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus21.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus22.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus23.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus24.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus25.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus26.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus27.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus28.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus29.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus30.'</td>
			<td style="vertical-align:middle;text-align:right;">'.$pus31.'</td>					
			</tr>';			

		
  } //$Up_Zero
	} // for
    
		echo '</table>
		</div>
		</div></div></div></div></section>';
	unlink($target);
echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:100%; height:25px; background-color:#006;\">100%</div>";</script>';	
echo '<script language="javascript">alert("Proses upload Data [Pusingan Panen] selesai...");</script>';	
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

<script>
$(document).ready(function () {
    var table = $('#example2').DataTable( {
        "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 50,
		//responsive: true,
		//paging: false,	   		
		bSort: false,
		fixedColumns: true,
		fixedColumns: {left: 2 },		
        fixedHeader: {
            header: true,
            footer: true
        }
    } );
			
    });
</script>