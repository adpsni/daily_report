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
$real_date = $_GET['pi'];// $thn1.'-'.$xb0.'-'.$w0;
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
            curl_setopt($btec, CURLOPT_URL			, 'http://btec.bumitama.com:5005/api/getdailyreport/eksternal/'.$real_date."/".$val['mill']);
            curl_setopt($btec, CURLOPT_RETURNTRANSFER	, 1);
            curl_setopt($btec, CURLOPT_HTTPHEADER		, $headers);
            curl_multi_add_handle($mh_btec,$btec);	
            //}
                    
            $running=null;
            do { curl_multi_exec($mh_btec,$running); } while ($running > 0);
            $result_btec =  json_decode(curl_multi_getcontent($btec),true);

            $no=0;
            foreach($result_btec as $key=>$val){ 
                        array_push($per_mill, array(
                                    "millcode" => $val['millcode'],
                                    "idwb" => $val['idwb'],
                                    "trpname" => $val['trpname'],
                                    "productcode" => $val['productcode'],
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
                                    "updateby" => $val['updateby'],
                                    "revised" => $val['revised']
                                    ));	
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
$objPHPExcel->getActiveSheet()->freezePane('C4');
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

$objPHPExcel->getActiveSheet()->setSharedStyle($sharedStyle1, "B3:N3");
$objPHPExcel->getActiveSheet()->setCellValue('B2', 'TBS EKSTERNAL');
$objPHPExcel->getActiveSheet()->setCellValue('B3', 'Mill')
                              ->setCellValue('C3', 'Trip Name')
							  ->setCellValue('D3', 'No Ticket')
							  ->setCellValue('E3', 'No SPB')
                              ->setCellValue('F3', 'No Polisi')
							  ->setCellValue('G3', 'Driver')
                              ->setCellValue('H3', 'Date In')
                              ->setCellValue('I3', 'Date Out')
							  ->setCellValue('J3', 'Janjang')
							  ->setCellValue('K3', 'TT')
							  ->setCellValue('L3', 'Timbang 1# (Kg)')
							  ->setCellValue('M3', 'Timbang 2# (Kg)')                              
							  ->setCellValue('N3', 'Netto (Kg)');

//$objPHPExcel->getActiveSheet()
//    ->getStyle('A1:A3')
//    ->getFont()->setBold(true);
$i=3;
foreach ($per_mill as $key=>$f){ $i++;
$objPHPExcel->getActiveSheet()->setCellValue('B' . $i, $f['millcode'])
							  ->setCellValue('C' . $i, $f['trpname'])
							  ->setCellValue('D' . $i, $f['ticketnO2'])
							  ->setCellValue('E' . $i, $f['spbno'])
                              ->setCellValue('F' . $i, $f['vehnocode'])
                              ->setCellValue('G' . $i, $f['driver'])
							  ->setCellValue('H' . $i, date("H:i:s", strtotime($f['datein'])) )
							  ->setCellValue('I' . $i, date("H:i:s", strtotime($f['dateout'])) )
							  ->setCellValue('J' . $i, $f['jjg'] )
							  ->setCellValue('K' . $i, $f['tt'])
							  ->setCellValue('L' . $i, $f['weI1ST'])
							  ->setCellValue('M' . $i, $f['weI2ND'])
							  ->setCellValue('N' . $i, $f['netto']);


}

//================================================== sheet2

// Redirect output to a client’s web browser (Excel2007)
header('Content-type: application/vnd.ms-excel');
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Produksi TBS Eksternal '.$real_date.'.xlsx"');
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