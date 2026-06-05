<?php
// error_reporting(E_ALL);
// ini_set('display_errors', TRUE);
// ini_set('display_startup_errors', TRUE);
// define('EOL', (PHP_SAPI == 'cli') ? PHP_EOL : '<br />');
require_once dirname(__FILE__) . '/../PHPExcel/Classes/PHPExcel.php';
//================================================
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'doc_dashboard';
$serv = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
$pu = $_GET['pu'];
$real_date = date('Y-m-d', strtotime($_GET['pi']));
$ce = mysqli_query($serv, "select * from db_region where nama_region='$pu' ");
while ($e = mysqli_fetch_array($ce)) {
	$Area = $e['ar'];
}

if (substr($pu, 0, 3) == 'BGA') {
	$pabrik = " lokasi>'' ";
} elseif (substr($pu, 0, 3) == 'REG') {
	$pabrik = " rg='$pu' ";
} elseif (substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA') {
	$pabrik = " lokasi='$pu' ";
} elseif (substr($pu, 0, 3) == 'Are') {
	$pabrik = " ar='$pu' ";
} elseif (substr($pu, 3, 1) == 'E') {
	$pabrik = " ar='$Area' ";
}
$mill = array();
$per_mill = array();
$db_hasil = mysqli_query($serv, 'select * from db_region');
$gm = mysqli_query($serv, "SELECT * FROM db_region WHERE rank='MILL' and $pabrik order by nama_region  ");
while ($ml = mysqli_fetch_array($gm)) {
	array_push($mill, array('mill' => $ml['nama_region']));
}

// echo $pu . ' = ' . $real_date . '<br>';
// echo json_encode($mill);

echo date('H:i:s'), ' Create new PHPExcel object', EOL;
$objPHPExcel = new PHPExcel();
$sharedStyle1 = new PHPExcel_Style();

$objPHPExcel->getProperties()
	->setCreator('Fahrul Fauzi')
	->setLastModifiedBy('Fahrul Fauzi')
	->setTitle('Office 2007 XLSX Test Document')
	->setSubject('Office 2007 XLSX Test Document')
	->setDescription('Test document for Office 2007 XLSX, generated using PHP classes.')
	->setKeywords('office 2007 openxml php')
	->setCategory('Test result file');

$objPHPExcel->getDefaultStyle()
	->getFont()
	->setName('Arial')
	->setSize(10);
$objPHPExcel->getActiveSheet()->freezePane('C4');
$objPHPExcel->getActiveSheet()->setTitle($real_date);
//================================================== sheet2 rgb(210,255,255)
$objPHPExcel->setActiveSheetIndex(0);
$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('O')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('P')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('R')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('S')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('T')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('U')->setAutoSize(true);

$sharedStyle1->applyFromArray(
	array(
		'fill' => array(
			'type' => PHPExcel_Style_Fill::FILL_SOLID,
			'color' => array('argb' => 'FFFFFF00')
		)
	)
);

$objPHPExcel->getActiveSheet()->setSharedStyle($sharedStyle1, 'B3:U3');

$objPHPExcel->getActiveSheet()
	->setCellValue('B3', 'No. Tiket')
	->setCellValue('C3', 'Estate / Vendor')
	->setCellValue('D3', 'Divisi')
	->setCellValue('E3', 'No. SPB')
	->setCellValue('F3', 'No Kendaraan')
	->setCellValue('G3', 'Nama Supir')
	->setCellValue('H3', 'Jam Masuk')
	->setCellValue('I3', 'Jam Keluar')
	->setCellValue('J3', 'TT')
	->setCellValue('K3', 'Jml. JJG')
	->setCellValue('L3', 'Timbang 1# (Kg)')
	->setCellValue('M3', 'Timbang 2# (Kg)')
	->setCellValue('N3', 'Netto (Kg)')
	->setCellValue('O3', 'Potongan')
	->setCellValue('P3', 'Netto Awal (Kg)')
	->setCellValue('Q3', 'Region')
	->setCellValue('R3', 'Area')
	->setCellValue('S3', 'Mill')
	->setCellValue('T3', 'Traksi')
	->setCellValue('U3', 'Unit Angkut');
//====================================================================
if (isset($_GET['pu']) or isset($_GET['pi'])) {
	$api_bearer = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MzcyNzY1NjIsImlzcyI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSIsImF1ZCI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSJ9.oPGZ5GIaWbS4UY01lA5lcbkSS2ZDPyma91U6SXQbfvA';
	$mh_btec = curl_multi_init();
	$headers = array('Authorization: Bearer ' . $GLOBALS['api_bearer']);
	$i = 3;
	foreach ($mill as $key => $m) {
		$btec = curl_init();
		curl_setopt($btec, CURLOPT_URL, 'http://btec.bumitama.com:5005/api/getdailyreport/internal/' . $real_date . '/' . $m['mill']);
		curl_setopt($btec, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($btec, CURLOPT_HTTPHEADER, $headers);
		curl_multi_add_handle($mh_btec, $btec);

		$running = null;
		do {
			curl_multi_exec($mh_btec, $running);
		} while ($running > 0);
		$result_btec = json_decode(curl_multi_getcontent($btec), true);

		foreach ($result_btec as $key => $val) {
			if (substr($val['vehnocode'], 0, 2) == 'DT' or substr($val['vehnocode'], 0, 2) == 'LT') {
				$int_ext_st = 'INTERNAL';
			} else {
				$int_ext_st = 'EKSTERNAL';
			}
			$divisi = substr($val['unitcode'] . $val['divcode'], 0, 4) . substr($val['unitcode'] . $val['divcode'], 5, 1);

			foreach ($db_hasil as $row_hsl) {
				if ($row_hsl['nama_region'] == $divisi) {
					$idarea = $row_hsl['ar'];
					$idregion = $row_hsl['rg'];
					$idlokasi = $row_hsl['lokasi'];
					$status = $row_hsl['reg'];
					$traksi = $row_hsl['traksi'];
				}
			}

			if (strlen($val['unitcode']) == 4 && substr($val['dateout'], 0, 10) == $real_date) {
				$i++;
				$objPHPExcel->getActiveSheet()
					->setCellValue('B' . $i, $val['ticketnO2'])
					->setCellValue('C' . $i, $val['unitcode'])
					->setCellValue('D' . $i, $val['divcode'])
					->setCellValue('E' . $i, $val['spbno'])
					->setCellValue('F' . $i, $val['vehnocode'])
					->setCellValue('G' . $i, $val['driver'])
					->setCellValue('H' . $i, date('H:i:s', strtotime($val['datein'])))
					->setCellValue('I' . $i, date('H:i:s', strtotime($val['dateout'])))
					->setCellValue('J' . $i, $val['tahuntanam'])  //$val['tt']
					->setCellValue('K' . $i, $val['jmlhjjg'])  //$val['jjg']
					->setCellValue('L' . $i, $val['weI1ST'])
					->setCellValue('M' . $i, $val['weI2ND'])
					->setCellValue('N' . $i, $val['netto'])
					->setCellValue('O' . $i, '-')
					->setCellValue('P' . $i, $val['netto'])
					->setCellValue('Q' . $i, $idregion)
					->setCellValue('R' . $i, $idarea)
					->setCellValue('S' . $i, $m['mill'])
					->setCellValue('T' . $i, $traksi)
					->setCellValue('U' . $i, $int_ext_st);
			}
		}
	}
	curl_multi_close($mh_btec);
}

//==================================================
header('Content-type: application/vnd.ms-excel');
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Produksi TBS Internal ' . $real_date . '.xlsx"');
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
