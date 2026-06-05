<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE); 
ini_set('display_startup_errors', TRUE); 
//date_default_timezone_set('Europe/London');
define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');
require_once dirname(__FILE__) . '/../PHPExcel/Classes/PHPExcel.php';
//================================================

$db_host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "doc_dashboard";
$serv = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
$time_sekarang = time();
if(isset($_GET['view'])==''){$view = '';}else{$view = $_GET['view'];}    
if(isset($_GET['pi'])==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if($pi==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = date("d-m-Y",strtotime($pi));}

$w0 = substr($pi,0,2);
$xb0 = substr($pi,3,2); 
$thn1 = substr($pi,6,4); $thn2 = $thn1-1;
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}

if(substr($view,0,3)<>'BGA' or substr($view,0,3)<>'REG' or substr($view,0,3)<>'ARE' or substr($view,0,3)<>'KAL' or substr($view,0,3)<>'RIA'){
if(strlen($view)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($view,0,3)=='BGA'){ $esum = "id_area>'' "; }
elseif(substr($view,0,3)=='KAL' or substr($view,0,3)=='RIA'){ $esum = "id_lokasi='".$view."'"; }
elseif(substr($view,0,3)=='REG'){ $esum = "id_region='".$view."'"; }
elseif(substr($view,0,3)=='Are'){ $esum = "id_area='".$view."'"; }
else{ $esum = $est."='".$view."'"; }
//================================================
echo date('H:i:s') , " Create new PHPExcel object" , EOL;
$objPHPExcel = new PHPExcel();
//$worksheet = $objPHPExcel->getActiveSheet();

//echo date('H:i:s') , " Set document properties" , EOL;
$objPHPExcel->getProperties()->setCreator("Maarten Balliauw")
							 ->setLastModifiedBy("Maarten Balliauw")
							 ->setTitle("Office 2007 XLSX Test Document")
							 ->setSubject("Office 2007 XLSX Test Document")
							 ->setDescription("Test document for Office 2007 XLSX, generated using PHP classes.")
							 ->setKeywords("office 2007 openxml php")
							 ->setCategory("Test result file");

//echo date('H:i:s') , " Set default font" , EOL;
$objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')
                                          ->setSize(10);
$objPHPExcel->getActiveSheet()->freezePane('A2');
$objPHPExcel->getActiveSheet()->setTitle('Simple');
//================================================== sheet2
$objPHPExcel->setActiveSheetIndex(0);
$objPHPExcel->getActiveSheet()->setCellValue('A1', 'Tahun')
                              ->setCellValue('B1', 'Bln')
                              ->setCellValue('C1', 'Unit')
                              ->setCellValue('D1', 'Status')
							  ->setCellValue('E1', 'Area')
							  ->setCellValue('F1', 'Region')
							  ->setCellValue('G1', 'Lokasi')
							  ->setCellValue('H1', 'Kadvel')
							  ->setCellValue('I1', 'Blok')
							  ->setCellValue('J1', 'TT')
							  ->setCellValue('K1', 'Luas TM')
							  ->setCellValue('L1', 'Luas Tanam')
							  ->setCellValue('M1', 'Ket')
							  ->setCellValue('N1', 'Detail');

$objPHPExcel->getActiveSheet()->setCellValue('O1', 1);
$objPHPExcel->getActiveSheet()->setCellValue('P1', 2);
$objPHPExcel->getActiveSheet()->setCellValue('Q1', 3);
$objPHPExcel->getActiveSheet()->setCellValue('R1', 4);
$objPHPExcel->getActiveSheet()->setCellValue('S1', 5);
$objPHPExcel->getActiveSheet()->setCellValue('T1', 6);
$objPHPExcel->getActiveSheet()->setCellValue('U1', 7);
$objPHPExcel->getActiveSheet()->setCellValue('V1', 8);
$objPHPExcel->getActiveSheet()->setCellValue('W1', 9);
$objPHPExcel->getActiveSheet()->setCellValue('X1', 10);	
$objPHPExcel->getActiveSheet()->setCellValue('Y1', 11);
$objPHPExcel->getActiveSheet()->setCellValue('Z1', 12);
$objPHPExcel->getActiveSheet()->setCellValue('AA1', 13);
$objPHPExcel->getActiveSheet()->setCellValue('AB1', 14);
$objPHPExcel->getActiveSheet()->setCellValue('AC1', 15);
$objPHPExcel->getActiveSheet()->setCellValue('AD1', 16);
$objPHPExcel->getActiveSheet()->setCellValue('AE1', 17);
$objPHPExcel->getActiveSheet()->setCellValue('AF1', 18);
$objPHPExcel->getActiveSheet()->setCellValue('AG1', 19);
$objPHPExcel->getActiveSheet()->setCellValue('AH1', 20);	
$objPHPExcel->getActiveSheet()->setCellValue('AI1', 21);
$objPHPExcel->getActiveSheet()->setCellValue('AJ1', 22);
$objPHPExcel->getActiveSheet()->setCellValue('AK1', 23);
$objPHPExcel->getActiveSheet()->setCellValue('AL1', 24);
$objPHPExcel->getActiveSheet()->setCellValue('AM1', 25);
$objPHPExcel->getActiveSheet()->setCellValue('AN1', 26);
$objPHPExcel->getActiveSheet()->setCellValue('AO1', 27);
$objPHPExcel->getActiveSheet()->setCellValue('AP1', 28);
$objPHPExcel->getActiveSheet()->setCellValue('AQ1', 29);
$objPHPExcel->getActiveSheet()->setCellValue('AR1', 30);
$objPHPExcel->getActiveSheet()->setCellValue('AS1', 31);							  
//$dataArray = array(array('O','P','Q','R','S','T','U','V','W','X','Y','Z','AA','AB','AC','AD','AE','AF','AG','AH','AI','AJ','AK','AL','AM','AN','AO','AP','AQ','AR') );

$rg = mysqli_query($serv, "SELECT * FROM db_pusingan_blok where tahun='$thn1' and periode='$bln1' and ".$esum." group by tahun,periode,estate,kadvel,blok,id_detail ");	
$i=1;
while ($f = mysqli_fetch_array($rg)){ $i++;
$objPHPExcel->getActiveSheet()->setCellValue('A' . $i, $f['tahun']);
$objPHPExcel->getActiveSheet()->setCellValue('B' . $i, $f['periode']);
$objPHPExcel->getActiveSheet()->setCellValue('C' . $i, $f['estate']);
$objPHPExcel->getActiveSheet()->setCellValue('D' . $i, $f['status']);
$objPHPExcel->getActiveSheet()->setCellValue('E' . $i, $f['id_area']);
$objPHPExcel->getActiveSheet()->setCellValue('F' . $i, $f['id_region']);
$objPHPExcel->getActiveSheet()->setCellValue('G' . $i, $f['id_lokasi']);
$objPHPExcel->getActiveSheet()->setCellValue('H' . $i, $f['kadvel']);
$objPHPExcel->getActiveSheet()->setCellValue('I' . $i, $f['blok']);
$objPHPExcel->getActiveSheet()->setCellValue('J' . $i, $f['tt']);
$objPHPExcel->getActiveSheet()->setCellValue('K' . $i, $f['luastm']);
$objPHPExcel->getActiveSheet()->setCellValue('L' . $i, $f['luaspn']);
$objPHPExcel->getActiveSheet()->setCellValue('M' . $i, $f['id_detail']);
$objPHPExcel->getActiveSheet()->setCellValue('N' . $i, $f['detail']);

$objPHPExcel->getActiveSheet()->setCellValue('O' . $i, $f['tgl1']);
$objPHPExcel->getActiveSheet()->setCellValue('P' . $i, $f['tgl2']);
$objPHPExcel->getActiveSheet()->setCellValue('Q' . $i, $f['tgl3']);
$objPHPExcel->getActiveSheet()->setCellValue('R' . $i, $f['tgl4']);
$objPHPExcel->getActiveSheet()->setCellValue('S' . $i, $f['tgl5']);
$objPHPExcel->getActiveSheet()->setCellValue('T' . $i, $f['tgl6']);
$objPHPExcel->getActiveSheet()->setCellValue('U' . $i, $f['tgl7']);
$objPHPExcel->getActiveSheet()->setCellValue('V' . $i, $f['tgl8']);
$objPHPExcel->getActiveSheet()->setCellValue('W' . $i, $f['tgl9']);
$objPHPExcel->getActiveSheet()->setCellValue('X' . $i, $f['tgl10']);

$objPHPExcel->getActiveSheet()->setCellValue('Y' . $i, $f['tgl11']);
$objPHPExcel->getActiveSheet()->setCellValue('Z' . $i, $f['tgl12']);
$objPHPExcel->getActiveSheet()->setCellValue('AA' . $i, $f['tgl13']);
$objPHPExcel->getActiveSheet()->setCellValue('AB' . $i, $f['tgl14']);
$objPHPExcel->getActiveSheet()->setCellValue('AC' . $i, $f['tgl15']);
$objPHPExcel->getActiveSheet()->setCellValue('AD' . $i, $f['tgl16']);
$objPHPExcel->getActiveSheet()->setCellValue('AE' . $i, $f['tgl17']);
$objPHPExcel->getActiveSheet()->setCellValue('AF' . $i, $f['tgl18']);
$objPHPExcel->getActiveSheet()->setCellValue('AG' . $i, $f['tgl19']);
$objPHPExcel->getActiveSheet()->setCellValue('AH' . $i, $f['tgl20']);

$objPHPExcel->getActiveSheet()->setCellValue('AI' . $i, $f['tgl21']);
$objPHPExcel->getActiveSheet()->setCellValue('AJ' . $i, $f['tgl22']);
$objPHPExcel->getActiveSheet()->setCellValue('AK' . $i, $f['tgl23']);
$objPHPExcel->getActiveSheet()->setCellValue('AL' . $i, $f['tgl24']);
$objPHPExcel->getActiveSheet()->setCellValue('AM' . $i, $f['tgl25']);
$objPHPExcel->getActiveSheet()->setCellValue('AN' . $i, $f['tgl26']);
$objPHPExcel->getActiveSheet()->setCellValue('AO' . $i, $f['tgl27']);
$objPHPExcel->getActiveSheet()->setCellValue('AP' . $i, $f['tgl28']);
$objPHPExcel->getActiveSheet()->setCellValue('AQ' . $i, $f['tgl29']);
$objPHPExcel->getActiveSheet()->setCellValue('AR' . $i, $f['tgl30']);
$objPHPExcel->getActiveSheet()->setCellValue('AS' . $i, $f['tgl31']);
}

//================================================== sheet2

// Redirect output to a client’s web browser (Excel2007)
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Pusingan Per Blok '.$view.'.xlsx"');
header('Cache-Control: max-age=0');
header('Cache-Control: max-age=1');
header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT');
header ('Cache-Control: cache, must-revalidate');
header ('Pragma: public');

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;


//header('Content-Type: application/pdf');
//header('Content-Disposition: attachment;filename="01simple.pdf"');
//header('Cache-Control: max-age=0');
//$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'PDF');
//$objWriter->save('php://output');
//exit;