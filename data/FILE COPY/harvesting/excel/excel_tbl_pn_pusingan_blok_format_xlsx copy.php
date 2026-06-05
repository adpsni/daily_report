<?php
include '../../conn.php';
include '../../fungsi.php';
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);
//date_default_timezone_set('Europe/London');
define('EOL', (PHP_SAPI == 'cli') ? PHP_EOL : '<br />');
// require_once dirname(__FILE__) . '../PHPExcel/Classes/PHPExcel.php';
require_once dirname(__FILE__) . '/../../../PHPExcel/Classes/PHPExcel.php';
//================================================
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

//================================================
echo date('H:i:s'), " Create new PHPExcel object", EOL;
$objPHPExcel = new PHPExcel();
$sharedStyle1 = new PHPExcel_Style();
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
$objPHPExcel->getActiveSheet()->setTitle('Pus_Blok');
//================================================== Border & Fill
$sharedStyle1->applyFromArray(
	array(
		'fill' 	=> array(
			'type'		=> PHPExcel_Style_Fill::FILL_SOLID,
			'color'		=> array('argb' => 'FFFFFF00')
		) //,
		//'borders' => array(
		//	'bottom'	=> array('style' => PHPExcel_Style_Border::BORDER_THIN),
		//	'right'		=> array('style' => PHPExcel_Style_Border::BORDER_MEDIUM)
		//)
	)
);

$objPHPExcel->getActiveSheet()->setSharedStyle($sharedStyle1, "B6:AN7");
//================================================== Add conditional formatting
//$objConditional1 = new PHPExcel_Style_Conditional();
//$objConditional1->setConditionType(PHPExcel_Style_Conditional::CONDITION_CELLIS)
//    ->setOperatorType(PHPExcel_Style_Conditional::OPERATOR_LESSTHAN)
//    ->addCondition('0');
//$objConditional1->getStyle()->getFont()->getColor()->setARGB(PHPExcel_Style_Color::COLOR_RED);

//$objConditional3 = new PHPExcel_Style_Conditional();
//$objConditional3->setConditionType(PHPExcel_Style_Conditional::CONDITION_CELLIS)
//    ->setOperatorType(PHPExcel_Style_Conditional::OPERATOR_GREATERTHANOREQUAL)
//    ->addCondition('1');
//$objConditional3->getStyle()->getFont()->getColor()->setARGB(PHPExcel_Style_Color::COLOR_GREEN);

//$conditionalStyles = $objPHPExcel->getActiveSheet()->getStyle('A1')->getConditionalStyles();
//array_push($conditionalStyles, $objConditional1);
//array_push($conditionalStyles, $objConditional3);
//$objPHPExcel->getActiveSheet()->getStyle('A1')->setConditionalStyles($conditionalStyles);


//	duplicate the conditional styles across a range of cells
//echo date('H:i:s') , " Duplicate the conditional formatting across a range of cells" , EOL;
//$objPHPExcel->getActiveSheet()->duplicateConditionalStyle(
//				$objPHPExcel->getActiveSheet()->getStyle('A1')->getConditionalStyles(),
//				'A2:A8'
//			  );
//================================================== Data
$cl = array('G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', 'AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AH', 'AI', 'AJ', 'AK');
$objPHPExcel->setActiveSheetIndex(0);
$objPHPExcel->getActiveSheet()->freezePane('G8');
$objPHPExcel->getActiveSheet()->mergeCells('B6:G6');
$objPHPExcel->getActiveSheet()->setCellValue('B6', 'Uraian') //B6:G6
	->setCellValue('G6', 'Tanggal') //G6:AK6
	->setCellValue('AL6', 'BI') //AL6:AN6
	->setCellValue('B7', 'Kadvel')
	->setCellValue('C7', 'Blok')
	->setCellValue('D7', 'TT')
	->setCellValue('E7', 'Luas')
	->setCellValue('F7', 'Ket');
for ($i = 0; $i <= 30; $i++) {
	$clm = $cl[$i];
	$n = $i + 1;
	$objPHPExcel->getActiveSheet()->setCellValue($clm . '7', $n);
}
$objPHPExcel->getActiveSheet()->setCellValue('AL7', 'Rot')
	->setCellValue('AM7', 'Max hari Panen')
	->setCellValue('AN7', '%Harv Coverage');

$tahun_sekarang = date('Y');
$xsum = esum_SQL($view);
$result = array();
$field_harian = "b.tahun, b.periode, a.nama_provinsi as id_lokasi,a.cluster_region,a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.status, b.kadvel, b.tt, b.blok,  b.luastm, b.luaspn,b.id_detail, b.detail,b.tgl1,b.tgl2,b.tgl3,b.tgl4,b.tgl5,b.tgl6,b.tgl7,b.tgl8,b.tgl9,b.tgl10,b.tgl11,b.tgl12,b.tgl13,b.tgl14,b.tgl15,b.tgl16,b.tgl17,b.tgl18,b.tgl19,b.tgl20,b.tgl21,b.tgl22,b.tgl23,b.tgl24,b.tgl25,b.tgl26,b.tgl27,b.tgl28,b.tgl29,b.tgl30,b.tgl31,b.total";

$rg = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_pusingan_blok b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' group by tahun,periode,estate,kadvel,blok,id_detail ");

$rg2 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_pusingan_blok b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and id_detail='LUAS'");

$rg3 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_pusingan_blok b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and id_detail='PUSP'");

while ($f = mysqli_fetch_array($rg)) {
	array_push($result, array(
		'blok' => $f['blok'],
		'kadvel' => $f['kadvel'],
		'tt' => $f['tt'],
		'luaspanen' => $f['luaspn'],
		'id_detail' => $f['id_detail'],
		'tgl1' => $f['tgl1'],
		'tgl2' => $f['tgl2'],
		'tgl3' => $f['tgl3'],
		'tgl4' => $f['tgl4'],
		'tgl5' => $f['tgl5'],
		'tgl6' => $f['tgl6'],
		'tgl7' => $f['tgl7'],
		'tgl8' => $f['tgl8'],
		'tgl9' => $f['tgl9'],
		'tgl10' => $f['tgl10'],
		'tgl11' => $f['tgl11'],
		'tgl12' => $f['tgl12'],
		'tgl13' => $f['tgl13'],
		'tgl14' => $f['tgl14'],
		'tgl15' => $f['tgl15'],
		'tgl16' => $f['tgl16'],
		'tgl17' => $f['tgl17'],
		'tgl18' => $f['tgl18'],
		'tgl19' => $f['tgl19'],
		'tgl20' => $f['tgl20'],
		'tgl21' => $f['tgl21'],
		'tgl22' => $f['tgl22'],
		'tgl23' => $f['tgl23'],
		'tgl24' => $f['tgl24'],
		'tgl25' => $f['tgl25'],
		'tgl26' => $f['tgl26'],
		'tgl27' => $f['tgl27'],
		'tgl28' => $f['tgl28'],
		'tgl29' => $f['tgl29'],
		'tgl30' => $f['tgl30'],
		'tgl31' => $f['tgl31']
	));
}

$i = 7;
$luas_kadvel = 0;
foreach ($result as $key => $v) {
	$i++;
	$luas_kadvel += (float)$v['luaspanen'];
	if ($v['id_detail'] == 'LUAS') {
		$ket = 'Ha';
		$kadvel = $v['kadvel'];
		$luaspanen = $v['luaspanen'];
		$blok = $v['blok'];
		$tt = $v['tt'];
	} else {
		$ket = 'Hari';
		$luaspanen = '';
		$blok = '';
		$tt = '';
		$kadvel = $v['kadvel'];
	}
	$objPHPExcel->getActiveSheet()->setCellValue('B' . $i, $kadvel)
		->setCellValue('C' . $i, $blok)
		->setCellValue('D' . $i, $tt)
		->setCellValue('E' . $i, $luaspanen)
		->setCellValue('F' . $i, $ket);
	$luas_aktual = 0;
	$max_pus = array();
	for ($x = 0; $x <= 30; $x++) {
		$clm = $cl[$x];
		$n = $x + 1;
		if ($v['id_detail'] == 'LUAS') {
			$luas_aktual += (float)$v['tgl' . $n];
		} else {
			$luas_aktual = $luas_aktual;
		}
		if ($v['id_detail'] == 'PUSP') {
			array_push($max_pus, array('mxt' => $v['tgl' . $n]));
		}
		$objPHPExcel->getActiveSheet()->setCellValue($clm . $i, $v['tgl' . $n]);
	}
	$objPHPExcel->getActiveSheet()->setCellValue('AL' . $i, $luas_aktual)
		->setCellValue('AM' . $i, max_Array($max_pus, 'mxt'))
		->setCellValue('AN' . $i, '');

	//================================================== SUB TOTAL
	if (@$result[$key + 1]['kadvel'] != $v['kadvel']) {
		//LUAS
		$i = $i + 1;
		$objPHPExcel->getActiveSheet()->setCellValue('B' . $i, 'TOTAL KADVEL HA: ' . $v['kadvel'])
			->setCellValue('F' . $i, 'Ha');
		$luas_aktual2 = 0;
		$luaspanen = 0;
		for ($x2 = 0; $x2 <= 30; $x2++) {
			$clm2 = $cl[$x2];
			$n2 = $x2 + 1;
			$tgl2 = 'tgl' . $n2;
			$jumlah = 0;
			$luas = 0;
			$long = $rg2->num_rows - 1;
			foreach ($rg2 as $kk => $l) {
				if ($view == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU') && $l['kadvel'] == $v['kadvel']) {
					$jumlah += (float)$l[$tgl2];
					$luas += (float)$l['luaspn'];
				} elseif ($l['id_lokasi'] == $view && $l['kadvel'] == $v['kadvel']) {
					$jumlah += (float)$l[$tgl2];
					$luas += (float)$l['luaspn'];
				} elseif ($l['id_region'] == $view && $l['kadvel'] == $v['kadvel']) {
					$jumlah += (float)$l[$tgl2];
					$luas += (float)$l['luaspn'];
				} elseif (substr($l['estate'], 0, 4) == $view && $l['kadvel'] == $v['kadvel']) {
					$jumlah += (float)$l[$tgl2];
					$luas += (float)$l['luaspn'];
				} elseif ($l['estate'] == $view && $l['kadvel'] == $v['kadvel']) {
					$jumlah += (float)$l[$tgl2];
					$luas += (float)$l['luaspn'];
				}
				if ($kk === $long) {
					$luas_aktual2 = $jumlah;
					$luaspanen = $luas;
					$objPHPExcel->getActiveSheet()->setCellValue($clm2 . $i, $luas);
				}
			}
		}
		$objPHPExcel->getActiveSheet()->setCellValue('E' . $i, $luaspanen)
			->setCellValue('AL' . $i, $luas_aktual2)
			->setCellValue('AM' . $i, '')
			->setCellValue('AN' . $i, '');
		//HARI
		$i = $i + 1;
		$objPHPExcel->getActiveSheet()->setCellValue('B' . $i, '')
			->setCellValue('E' . $i, '')
			->setCellValue('F' . $i, 'Hari');
		$max_pus3 = array();
		for ($x3 = 0; $x3 <= 30; $x3++) {
			$clm3 = $cl[$x3];
			$n3 = $x3 + 1;
			$tgl3 = 'tgl' . $n3;

			$jumlah = 0;
			$long = $rg3->num_rows - 1;
			foreach ($rg3 as $kk => $l) {
				if ($view == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU') && $l['kadvel'] == $v['kadvel']) {
					$jumlah += (float)$l[$tgl3];
				} elseif ($l['id_lokasi'] == $view && $l['kadvel'] == $v['kadvel']) {
					$jumlah += (float)$l[$tgl3];
				} elseif ($l['id_region'] == $view && $l['kadvel'] == $v['kadvel']) {
					$jumlah += (float)$l[$tgl3];
				} elseif (substr($l['estate'], 0, 4) == $view && $l['kadvel'] == $v['kadvel']) {
					$jumlah += (float)$l[$tgl3];
				} elseif ($l['estate'] == $view && $l['kadvel'] == $v['kadvel']) {
					$jumlah += (float)$l[$tgl3];
				}
				if ($kk === $long) {
					array_push($max_pus3, array('mxt' => $jumlah));
					$objPHPExcel->getActiveSheet()->setCellValue($clm3 . $i, $jumlah);
				}
			}
		}
		$objPHPExcel->getActiveSheet()->setCellValue('AL' . $i, max_Array($max_pus3, 'mxt'))
			->setCellValue('AM' . $i, '')
			->setCellValue('AN' . $i, '');
	}
	//================================================== END SUB TOTAL
}

//================================================== sheet2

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


function max_Array($array, $keyToSearch)
{
	$currentMax = NULL;
	foreach ($array as $arr) {
		foreach ($arr as $key => $value) {
			if ($key == $keyToSearch && ($value >= $currentMax)) {
				$currentMax = $value;
			}
		}
	}
	return $currentMax;
}
