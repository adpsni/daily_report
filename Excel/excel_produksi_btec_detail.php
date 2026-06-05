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
$pu = $_GET['pu'];
$real_date = date("Y-m-d", strtotime($_GET['pi']));// $thn1.'-'.$xb0.'-'.$w0;
if(substr($pu,0,3)=='BGA'){ $pabrik=" lokasi>'' ";}
elseif(substr($pu,0,3)=='REG'){ $pabrik=" rg='$pu' ";} 
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){ $pabrik=" lokasi='$pu' ";}
elseif(substr($pu,0,3)=='Are'){ $pabrik=" ar='$pu' ";}
else{ $pabrik=" nama_region='$pu' ";}

//GET BTEC	 ========================================================	
if(isset($_GET['pu']) or isset($_GET['pi']) ){	
$mill = array();
$per_mill = array();
$gm = mysqli_query($serv, "SELECT * FROM db_region WHERE rank='MILL' and ".$pabrik." order by nama_region  ");	
while ($m = mysqli_fetch_array($gm)) { array_push($mill, array("mill" => $m['nama_region'] ));  }

$api_bearer		= "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MzcyNzY1NjIsImlzcyI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSIsImF1ZCI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSJ9.oPGZ5GIaWbS4UY01lA5lcbkSS2ZDPyma91U6SXQbfvA";
$mh_btec = curl_multi_init();
$headers = array('Authorization: Bearer '.$GLOBALS['api_bearer']);	
//$real_date
foreach($mill as $key=>$val){
$btec = curl_init();	
curl_setopt($btec, CURLOPT_URL			, 'http://btec.bumitama.com:5005/api/getdailyreport/internal/'.$real_date."/".$val['mill']);
curl_setopt($btec, CURLOPT_RETURNTRANSFER	, 1);
curl_setopt($btec, CURLOPT_HTTPHEADER		, $headers);
curl_multi_add_handle($mh_btec,$btec);	
//}
		
$running=null;
do { curl_multi_exec($mh_btec,$running); } while ($running > 0);
$result_btec =  json_decode(curl_multi_getcontent($btec),true);
//print_r($result_btec).'<br>';
$no=0;
foreach($result_btec as $key=>$val){ if(substr($val['vehnocode'],0,2)=='DT' or substr($val['vehnocode'],0,2)=='LT'){$int_ext_st='INTERNAL';}else{$int_ext_st='EKSTERNAL';}
$divisi = substr($val['unitcode'].$val['divcode'],0,4).substr($val['unitcode'].$val['divcode'],5,1); 
$do = date("H", strtotime($val['dateout']));
	if($do>=0 and $do<2){$jam=2;}
elseif($do>=2 and $do<4){$jam=4;}
elseif($do>=4 and $do<6){$jam=6;}
elseif($do>=6 and $do<8){$jam=8;}
elseif($do>=8 and $do<10){$jam=10;}
elseif($do>=10 and $do<12){$jam=12;}
elseif($do>=12 and $do<14){$jam=14;}
elseif($do>=14 and $do<16){$jam=16;}
elseif($do>=16 and $do<18){$jam=18;}
elseif($do>=18 and $do<20){$jam=20;}
elseif($do>=20 and $do<22){$jam=22;}
elseif($do>=22 and $do<24){$jam=24;}

		$ck = mysqli_query($serv,"SELECT * FROM db_region where nama_region='$divisi' ");
		while($r = mysqli_fetch_array($ck)) { $traksi = $r['traksi']; $status = $r['reg']; $idarea = $r['ar']; $idregion = $r['rg']; $idlokasi = $r['lokasi']; }	
	if( strlen($val['unitcode'])==4 and substr($val['dateout'],0,10)==$real_date ){ $no=$no+1;
			array_push($per_mill, array(
						"trpname" => $val['trpname'],
						"productcode" => $val['productcode'],
						"idwb" => $val['idwb'],			
						"millcode" => $val['millcode'],
						"ticketnO2" => $val['ticketnO2'],
						"spbno" => $val['spbno'],
						"unigp" => $val['unigp'],
						"unirg" => $val['unirg'],
						"uniar" => $val['uniar'],
						"unitcode" => $val['unitcode'],
						"divcode" => $val['divcode'],
						"vehnocode" => $val['vehnocode'],
						"driver" => $val['driver'],
						"datein" => $val['datein'],
						"dateout" => $val['dateout'],
						"jjg" => $val['jmlhjjg'],
						"tt" => $val['tahuntanam'],
						"weI1ST" => $val['weI1ST'],
						"weI2ND" => $val['weI2ND'],
						"netto" => $val['netto'],
						"divisi" => $divisi,
						"status" => $status,
						"traksi" => $traksi,
						"area" => $idarea,
						"region" => $idregion,
						"lokasi" => $idlokasi,
						"int_ext" => $int_ext_st,
						"jam" => $jam
						));	
	}	
}
}
curl_multi_close($mh_btec);
}

//================================================
echo date('H:i:s') , " Create new PHPExcel object" , EOL;
$objPHPExcel = new PHPExcel();
$sharedStyle1 = new PHPExcel_Style();
//$worksheet = $objPHPExcel->getActiveSheet();

$objPHPExcel->getProperties()->setCreator("Fahrul Fauzi")
							 ->setLastModifiedBy("Fahrul Fauzi")
							 ->setTitle("Office 2007 XLSX Test Document")
							 ->setSubject("Office 2007 XLSX Test Document")
							 ->setDescription("Test document for Office 2007 XLSX, generated using PHP classes.")
							 ->setKeywords("office 2007 openxml php")
							 ->setCategory("Test result file");

$objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')
                                          ->setSize(10);
$objPHPExcel->getActiveSheet()->freezePane('F4');
$objPHPExcel->getActiveSheet()->setTitle($real_date);
//================================================== sheet2 rgb(210,255,255)
$objPHPExcel->setActiveSheetIndex(0);
$objPHPExcel->getActiveSheet() ->getColumnDimension('B')->setAutoSize(true);
$objPHPExcel->getActiveSheet() ->getColumnDimension('C')->setAutoSize(true);
$objPHPExcel->getActiveSheet() ->getColumnDimension('D')->setAutoSize(true);
$objPHPExcel->getActiveSheet() ->getColumnDimension('E')->setAutoSize(true);
$objPHPExcel->getActiveSheet() ->getColumnDimension('F')->setAutoSize(true);
$objPHPExcel->getActiveSheet() ->getColumnDimension('G')->setAutoSize(true);
$objPHPExcel->getActiveSheet() ->getColumnDimension('H')->setAutoSize(true);
$objPHPExcel->getActiveSheet() ->getColumnDimension('I')->setAutoSize(true);
$objPHPExcel->getActiveSheet() ->getColumnDimension('J')->setAutoSize(true);
$objPHPExcel->getActiveSheet() ->getColumnDimension('K')->setAutoSize(true);
$objPHPExcel->getActiveSheet() ->getColumnDimension('L')->setAutoSize(true);
$objPHPExcel->getActiveSheet() ->getColumnDimension('M')->setAutoSize(true);
$objPHPExcel->getActiveSheet() ->getColumnDimension('N')->setAutoSize(true);
$objPHPExcel->getActiveSheet() ->getColumnDimension('O')->setAutoSize(true);
$objPHPExcel->getActiveSheet() ->getColumnDimension('P')->setAutoSize(true);
$objPHPExcel->getActiveSheet() ->getColumnDimension('Q')->setAutoSize(true);

$objPHPExcel->getActiveSheet() ->getColumnDimension('U')->setAutoSize(true);
$objPHPExcel->getActiveSheet() ->getColumnDimension('V')->setAutoSize(true);
$objPHPExcel->getActiveSheet() ->getColumnDimension('W')->setAutoSize(true);

//$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(27);
$sharedStyle1->applyFromArray(
	array('fill' 	=> array(
								'type'		=> PHPExcel_Style_Fill::FILL_SOLID,
								'color'		=> array('argb' => 'FFFFFF00')
							)//,
		  					//'borders' => array(
							//	'bottom'	=> array('style' => PHPExcel_Style_Border::BORDER_THIN),
							//	'right'		=> array('style' => PHPExcel_Style_Border::BORDER_MEDIUM)
							//)
		 ));

$objPHPExcel->getActiveSheet()->setSharedStyle($sharedStyle1, "B3:S3");
		
$objPHPExcel->getActiveSheet()->setCellValue('B3', 'No. Tiket')
                              ->setCellValue('C3', 'Transaksi')
							  ->setCellValue('D3', 'Datein')
							  ->setCellValue('E3', 'Dateout')
							  ->setCellValue('F3', 'Mill')
                              ->setCellValue('G3', 'Traksi')
                              ->setCellValue('H3', 'Divisi')
							  ->setCellValue('I3', 'Status')
							  ->setCellValue('J3', 'Area')
							  ->setCellValue('K3', 'Region')
							  ->setCellValue('L3', 'Lokasi')
							  ->setCellValue('M3', 'Kendaraan')
							  ->setCellValue('N3', 'Timbang 1')
							  ->setCellValue('O3', 'Timbang 2')
							  ->setCellValue('P3', 'Netto (Kg)')
							  ->setCellValue('Q3', 'Unit Angkut')
							  ->setCellValue('T3', 'Jam')
							  ->setCellValue('U3', 'Trip Name')
							  ->setCellValue('V3', 'Product Code')
							  ->setCellValue('W3', 'Id WB');
//$objPHPExcel->getActiveSheet()
//    ->getStyle('A1:A3')
//    ->getFont()->setBold(true);
$i=3;
foreach ($per_mill as $key=>$f){ $i++;
$objPHPExcel->getActiveSheet()->setCellValue('B' . $i, $f['ticketnO2'])
							  ->setCellValue('C' . $i, substr($f['dateout'],0,10))
							  ->setCellValue('D' . $i, $f['datein'])
							  ->setCellValue('E' . $i, $f['dateout'])
							  ->setCellValue('F' . $i, $f['millcode'])
							  ->setCellValue('G' . $i, $f['traksi'])
							  ->setCellValue('H' . $i, $f['divisi'])
							  ->setCellValue('I' . $i, $f['status'])
							  ->setCellValue('J' . $i, $f['area'] )
							  ->setCellValue('K' . $i, $f['region'])
							  ->setCellValue('L' . $i, $f['lokasi'])
							  ->setCellValue('M' . $i, $f['vehnocode'])
							  ->setCellValue('N' . $i, $f['weI1ST'])
							  ->setCellValue('O' . $i, $f['weI2ND'] )
							  ->setCellValue('P' . $i, $f['netto'])
							  ->setCellValue('Q' . $i, $f['int_ext'])
							  ->setCellValue('T' . $i, $f['jam'])
							  ->setCellValue('T' . $i, $f['trpname'])
							  ->setCellValue('T' . $i, $f['productcode'])
							  ->setCellValue('T' . $i, $f['idwb']);


}

//================================================== sheet2

// Redirect output to a client’s web browser (Excel2007)
header('Content-type: application/vnd.ms-excel');
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Produksi btec '.$real_date.'.xlsx"');
header('Cache-Control: max-age=0');
header('Cache-Control: max-age=1');
header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT');
header ('Cache-Control: cache, must-revalidate');
header ('Pragma: public');

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
ob_end_clean();
$objWriter->save('php://output');
exit;
