<?php
//error_reporting(E_ALL);
//ini_set('display_errors', TRUE); 
//ini_set('display_startup_errors', TRUE); 
//date_default_timezone_set('Europe/London');
define('EOL', (PHP_SAPI == 'cli') ? PHP_EOL : '<br />');
require_once dirname(__FILE__) . '/../PHPExcel/Classes/PHPExcel.php';
//================================================

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "doc_dashboard";
$serv = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
$time_sekarang = time();
if (isset($_GET['view']) == '') {
	$view = '';
} else {
	$view = $_GET['view'];
}
if (!isset($_GET['pi']) || $_GET['pi'] == '') {
	$pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
	$pi = $_GET['pi'];
}
if ($pi == '') {
	$pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
	$pi = date("d-m-Y", strtotime($pi));
}

$w0 = substr($pi, 0, 2);
$xb0 = substr($pi, 3, 2);
$thn1 = substr($pi, 6, 4);
$thn2 = $thn1 - 1;
if (substr($w0, 0, 1) == 0) {
	$ptg1 = 'tgl' . substr($w0, 1);
} else {
	$ptg1 = 'tgl' . $w0;
}
if (substr($xb0, 0, 1) == 0) {
	$bln1 = substr($xb0, 1);
} else {
	$bln1 = $xb0;
}

if (substr($view, 0, 3) <> 'BGA' or substr($view, 0, 3) <> 'REG' or substr($view, 0, 3) <> 'ARE' or substr($view, 0, 3) <> 'KAL' or substr($view, 0, 3) <> 'RIA') {
	if (strlen($view) == 4) {
		$est = 'LEFT(estate,4)';
	} else {
		$est = 'estate';
	}
} else {
	$est = 'estate';
}
if (substr($view, 0, 3) == 'BGA') {
	$esum = "id_area>'' ";
} elseif (substr($view, 0, 3) == 'KAL' or substr($view, 0, 3) == 'RIA') {
	$esum = "id_lokasi='" . $view . "'";
} elseif (substr($view, 0, 3) == 'REG') {
	$esum = "id_region='" . $view . "'";
} elseif (substr($view, 0, 3) == 'Are') {
	$esum = "id_area='" . $view . "'";
} else {
	$esum = $est . "='" . $view . "'";
}
//================================================
$objPHPExcel = new PHPExcel();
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
$objPHPExcel->getActiveSheet()->setTitle('Pusingan per Blok');
//================================================== sheet2
$objPHPExcel->setActiveSheetIndex(0);
$objPHPExcel->getActiveSheet()
	->setCellValue('A1', 'Tahun')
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

$objPHPExcel->getActiveSheet()
	->setCellValue('O1', 1)
	->setCellValue('P1', 2)
	->setCellValue('Q1', 3)
	->setCellValue('R1', 4)
	->setCellValue('S1', 5)
	->setCellValue('T1', 6)
	->setCellValue('U1', 7)
	->setCellValue('V1', 8)
	->setCellValue('W1', 9)
	->setCellValue('X1', 10)
	->setCellValue('Y1', 11)
	->setCellValue('Z1', 12)
	->setCellValue('AA1', 13)
	->setCellValue('AB1', 14)
	->setCellValue('AC1', 15)
	->setCellValue('AD1', 16)
	->setCellValue('AE1', 17)
	->setCellValue('AF1', 18)
	->setCellValue('AG1', 19)
	->setCellValue('AH1', 20)
	->setCellValue('AI1', 21)
	->setCellValue('AJ1', 22)
	->setCellValue('AK1', 23)
	->setCellValue('AL1', 24)
	->setCellValue('AM1', 25)
	->setCellValue('AN1', 26)
	->setCellValue('AO1', 27)
	->setCellValue('AP1', 28)
	->setCellValue('AQ1', 29)
	->setCellValue('AR1', 30)
	->setCellValue('AS1', 31);

$rg = mysqli_query($serv, "SELECT * FROM db_pusingan_blok where tahun='$thn1' and periode='$bln1' and " . $esum . " group by tahun,periode,estate,kadvel,blok,id_detail ");
$i = 1;
while ($f = mysqli_fetch_array($rg)) {
	$i++;
	$objPHPExcel->getActiveSheet()
		->setCellValue('A' . $i, $f['tahun'])
		->setCellValue('B' . $i, $f['periode'])
		->setCellValue('C' . $i, $f['estate'])
		->setCellValue('D' . $i, $f['status'])
		->setCellValue('E' . $i, $f['id_area'])
		->setCellValue('F' . $i, $f['id_region'])
		->setCellValue('G' . $i, $f['id_lokasi'])
		->setCellValue('H' . $i, $f['kadvel'])
		->setCellValue('I' . $i, $f['blok'])
		->setCellValue('J' . $i, $f['tt'])
		->setCellValue('K' . $i, $f['luastm'])
		->setCellValue('L' . $i, $f['luaspn'])
		->setCellValue('M' . $i, $f['id_detail'])
		->setCellValue('N' . $i, $f['detail'])

		->setCellValue('O' . $i, $f['tgl1'])
		->setCellValue('P' . $i, $f['tgl2'])
		->setCellValue('Q' . $i, $f['tgl3'])
		->setCellValue('R' . $i, $f['tgl4'])
		->setCellValue('S' . $i, $f['tgl5'])
		->setCellValue('T' . $i, $f['tgl6'])
		->setCellValue('U' . $i, $f['tgl7'])
		->setCellValue('V' . $i, $f['tgl8'])
		->setCellValue('W' . $i, $f['tgl9'])
		->setCellValue('X' . $i, $f['tgl10'])

		->setCellValue('Y' . $i, $f['tgl11'])
		->setCellValue('Z' . $i, $f['tgl12'])
		->setCellValue('AA' . $i, $f['tgl13'])
		->setCellValue('AB' . $i, $f['tgl14'])
		->setCellValue('AC' . $i, $f['tgl15'])
		->setCellValue('AD' . $i, $f['tgl16'])
		->setCellValue('AE' . $i, $f['tgl17'])
		->setCellValue('AF' . $i, $f['tgl18'])
		->setCellValue('AG' . $i, $f['tgl19'])
		->setCellValue('AH' . $i, $f['tgl20'])

		->setCellValue('AI' . $i, $f['tgl21'])
		->setCellValue('AJ' . $i, $f['tgl22'])
		->setCellValue('AK' . $i, $f['tgl23'])
		->setCellValue('AL' . $i, $f['tgl24'])
		->setCellValue('AM' . $i, $f['tgl25'])
		->setCellValue('AN' . $i, $f['tgl26'])
		->setCellValue('AO' . $i, $f['tgl27'])
		->setCellValue('AP' . $i, $f['tgl28'])
		->setCellValue('AQ' . $i, $f['tgl29'])
		->setCellValue('AR' . $i, $f['tgl30'])
		->setCellValue('AS' . $i, $f['tgl31']);
}

// Redirect output to a client’s web browser (Excel2007)
header('Content-type: application/vnd.ms-excel');
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Pusingan Per Blok.xlsx"');
header('Cache-Control: max-age=0');
header('Cache-Control: max-age=1');
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
header('Cache-Control: cache, must-revalidate');
header('Pragma: public');

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
ob_end_clean();
$objWriter->save('php://output');
exit;
