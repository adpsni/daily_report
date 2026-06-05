<?php include '../data/conn.php'; include '../data/fungsi.php';
$time_sekarang = time();
if(isset($_GET['ep'])==''){$ep = '';}else{$ep = $_GET['ep'];}
if($ep == 1){$tt = '.'; $km = ','; }elseif($ep == 2){ $tt = '.'; $km = '.'; }

if($user_name=='Administrator' or $user_name=='Admin'){$balik = 'BGA';}
elseif(substr($user_name,0,3)=='REG' or substr($user_name,0,3)=='Are' or substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
$balik = $user_name;}else{$balik = '';}
if(isset($_GET['pu'])==''){$pu = $balik;}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");	
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;} 

if(isset($_GET['pi'])==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if(isset($_GET['pl'])==''){$pl = date("d-m-Y",strtotime("-2 days",$time_sekarang));}else{$pl = $_GET['pl'];}
if($pi==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = date("d-m-Y",strtotime($pi));}
if($pl==''){$pl = date("d-m-Y",strtotime("-2 days",$time_sekarang));}else{$pl = date("d-m-Y",strtotime($pl));}

$w0 = substr($pi,0,2);
$w1 = substr($pl,0,2);
$xb0 = substr($pi,3,2); $xb1 = substr($pl,3,2);
$thn1 = substr($pi,6,4); $thn2 = $thn1-1;//$thn2 = substr($pl,0,4);
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($w1,0,1)==0){$ptg2 = 'tgl'.substr($w1,1);}else{$ptg2 = 'tgl'.$w1;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
$pta = str_replace("tgl","",$ptg1);
$bln2=$bln1-1;
$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);
if($bln1==10){$per = 'OKTOBER';}elseif($bln1==11){$per = 'NOVEMBER';}elseif($bln1==12){$per = 'DESEMBER';}else{$per = bulan_angka($ms);}	
$col1 = array('C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z','AA','AB','AC','AD','AE','AF','AG' );
$per1 = array('JAN','FEB','MAR','ARP','MEI','JUN','JUL','AGT','SEP','OKT','NOV','DEC');	 
//================================================
error_reporting(0);
error_reporting(E_ALL);
ini_set('display_errors', TRUE); 
ini_set('display_startup_errors', TRUE); 
//date_default_timezone_set('Europe/London');
define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');
require_once dirname(__FILE__) . '/../PHPExcel/Classes/PHPExcel.php';
//================================================
$objPHPExcel = new PHPExcel();
	
$sharedStyle1 = new PHPExcel_Style();
$sharedStyle2 = new PHPExcel_Style();
$sharedStyle1->applyFromArray(array('fill' => array('type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => array('argb' => 'CCFF99') ) ));
$sharedStyle2->applyFromArray(array( 'borders' => array('outline' => array( 'style' => PHPExcel_Style_Border::BORDER_THIN, 'color' => array('argb' => 'FFFF0000') ) )));


$objPHPExcel->getProperties()->setCreator("Fahrul Fauzi")
							->setLastModifiedBy("Fahrul Fauzi")
							->setTitle("Office 2007 XLSX Test Document")
							->setSubject("Office 2007 XLSX Test Document")
							->setDescription("Test document for Office 2007 XLSX, generated using PHP classes.")
							->setKeywords("office 2007 openxml php")
							->setCategory("Test result file");

$objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')
										->setSize(10);

//================================================================= SHEET 1
$sheet1 = $objPHPExcel->setActiveSheetIndex(0);
$sheet1->freezePane('C5');
$sheet1->setTitle('Bulanan');
$sheet1->setSharedStyle($sharedStyle1, 'B3:AB4'); 
$sheet1->getStyle('B3:AB4')->getAlignment()
	->setWrapText(true)
	->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
	->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
$sheet1
	->mergeCells('B3:B4')
	->mergeCells('C3:O3')
	->mergeCells('P3:AB3');

	$sheet1
		->setCellValue('B2', 'Histroris Curah Hujan Tahun '.$thn1)
		->setCellValue('B3', 'UNIT')
		->setCellValue('C3', 'Rainfall (mm)')                             
		->setCellValue('P3', 'Rainday');

	for ($i=0; $i<=11; $i++){
	$sheet1->setCellValue($col1[$i].'4', $per1[$i]);  }
	$sheet1->setCellValue('O4', 'sd BI');

	for ($i=13; $i<=24; $i++){
	$sheet1->setCellValue($col1[$i].'4', $per1[$i-13]);  }
	$sheet1->setCellValue('AB4', 'sd BI');
			
	$row1 = 4;
	if($pu=='BGA'){
		$rg = mysqli_query($conn, "SELECT * from db_region where (rank='AREA' and left(ar_ch,4)='Area') or rank='LOK' ");
	}elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){
		$rg = mysqli_query($conn, "SELECT * from db_region where (rank='AREA' and left(ar_ch,4)='Area' and lokasi='$pu') or nama_region='$pu' ");	
	}else{
		$rg = mysqli_query($conn, "SELECT * from db_region where ar_ch='$pu2' and (rank='AREA' and left(ar_ch,4)='Area') ");}
	while ($tp = mysqli_fetch_array($rg)){ $region = str_replace('Area_','',$tp['ar_ch']); $row1++;
	if($region=='BGA' or $region=='KALTENG' or $region=='KALBAR' or $region=='RIAU' or substr($region,0,3)=='REG'){$list=$region; $sket='Region';}else{$list='Area '.$region; $sket='Area';}
	if($region=='BGA'){$esum=" id_lokasi>'' ";}
	elseif($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU'){$esum=" id_lokasi='$region' ";}
	elseif(substr($region,0,3)=='REG'){$esum=" id_region='$region' ";}
	elseif(substr($region,0,3)=='Are'){$esum=" id_area='$region' ";}
	else{ $esum = " estate='$region' "; }
	
	$sheet1->setCellValue('B' . $row1, $list );
	
	$thjn = 0;
	for($msb=1;$msb<=$bln1;$msb++){ $clm = $col1[$msb-1];
		$btg='b'.$msb; if($msb==$bln1){$tgl=$w0; $sd = sdhi($tgl);}else{$tgl=31; $sd = sbln($tgl);}
		$chj2 = mysqli_query($conn, "SELECT sum($sd) as tgl2 FROM db_curah_hujan where tahun='$thn1' and periode='$msb' and $esum and id_detail='CHJN' ");
		while ($tp2 = mysqli_fetch_array($chj2)){ $chsd = $tp2['tgl2'];  }
		$thjn += $chsd;
		if($chsd>0 and $chsd<=100 ){$fn='#000000'; $fl='#FFFF00';
		}elseif($chsd>100 and $chsd<=300 ){$fn='#000000'; $fl='#00FF00';
		}elseif($chsd>300 and $chsd<=500 ){$fn='#FFFFFF'; $fl='#FF6347';			
		}elseif($chsd>500 ){$fn = '#FFFFFF'; $fl = '#FF0000';
		}else{$fn = '#000000'; $fl = '#FFFFFF';}
		
		//$fl->applyFromArray(array('fill' => array('type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => array('argb' => $fl1) ) ));
		//$sheet1->setSharedStyle($fl, $clm . $row1); 
		$sheet1->getStyle($clm . $row1)->getFont()->getColor()->setRGB($fn); //->setBold(false)
		$sheet1->getStyle($clm . $row1)->getFill()->getStartColor()->setRGB($fl);	//->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
		$sheet1->setCellValue($clm . $row1, $chsd/hh_ch2($region) );
	} 
		$sheet1->setCellValue('O' . $row1, $thjn/hh_ch2($region) );
//==========================================================================================
	$thjn = 0;
	for($msb=1;$msb<=$bln1;$msb++){ $clm = $col1[$msb+12];
			$btg='b'.$msb; if($msb==$bln1){$tgl=$w0; $sd = sdhi($tgl);}else{$tgl=31; $sd = sbln($tgl);}
				$chj2 = mysqli_query($conn, "SELECT sum($sd) as tgl2 FROM db_curah_hujan where tahun='$thn1' and periode='$msb' and $esum and id_detail='HHJN' ");
				while ($tp2 = mysqli_fetch_array($chj2)){ $chsd = $tp2['tgl2'];  }
				$thjn += $chsd;
				$sheet1->setCellValue($clm . $row1, $chsd/hh_ch2($region) );
	} 
				$sheet1->setCellValue('AB' . $row1, $thjn/hh_ch2($region) );
}
	$sheet1->getStyle('C5:' . $sheet1->getHighestColumn() . $sheet1->getHighestRow())->getNumberFormat()->setFormatCode('#,##0;-#,##0;""');
	$sheet1->getStyle('B3:' . $sheet1->getHighestColumn() . $sheet1->getHighestRow() )
	->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

//================================================================= SHEET 2
$objPHPExcel->createSheet();
$sheet2 = $objPHPExcel->setActiveSheetIndex(1);
$sheet2->freezePane('C5');
$sheet2->setTitle('Harian');
$sheet2->setSharedStyle($sharedStyle1, 'B3:AJ4');
$sheet2->getStyle('B3:AJ4')->getAlignment()
	->setWrapText(true)
	->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
	->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
$sheet2
	->setCellValue('B2', 'Histroris Curah Hujan '.$per.' '.$thn1)
	->mergeCells('B3:B4')
	->mergeCells('C3:AG3')
	->mergeCells('AH3:AJ3');	

	$sheet2
		->setCellValue('B3', 'UNIT')
		->setCellValue('C3', 'Curah Hujan Harian (mm)')  
		->setCellValue('AH3', 'Rekapitulasi')                             
		->setCellValue('AH4', 'Total sdHi (mm)')
		->setCellValue('AI4', 'Hari Hujan (day)')
		->setCellValue('AJ4', 'Dry Spell Day(s)');
	$f = 1;
	for ($i=0; $i<=30; $i++){
	$sheet2->setCellValue($col1[$i].'4', 'Tgl '.$f++ );  }
			

$sd = str_replace("tgl","",$ptg1);
if($pu=='BGA'){
	$rg = mysqli_query($conn, "SELECT * from db_region where (rank='AREA' and left(ar_ch,4)='Area') or rank='LOK' ");
}elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){
	$rg = mysqli_query($conn, "SELECT * from db_region where (rank='AREA' and left(ar_ch,4)='Area' and lokasi='$pu') or nama_region='$pu' ");	
}else{
	$rg = mysqli_query($conn, "SELECT * from db_region where ar_ch='$pu2' and (rank='AREA' and left(ar_ch,4)='Area') ");
}

$row1 = 4;
while ($tp = mysqli_fetch_array($rg)){ $region = str_replace('Area_','',$tp['ar_ch']); $row1++;
	if($region=='BGA' or $region=='KALTENG' or $region=='KALBAR' or $region=='RIAU' or substr($region,0,3)=='REG'){$list=$region;}else{$list='Area '.$region;}
	if($region=='BGA'){$esum=" id_lokasi>'' ";}
	elseif($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU'){$esum=" id_lokasi='$region' ";}
	elseif(substr($region,0,3)=='REG'){$esum=" id_region='$region' ";}
	elseif(substr($region,0,3)=='Are'){$esum=" id_area='$region' ";}
	else{ $esum = " estate='$region' "; }
	
	$hr = 0; $dry=0; $dry2=array();
	for ($d = 1; $d<=$w0; $d++){$jhr = 'tgl'.$d; 
			$jh = mysqli_query($conn, "SELECT $jhr as jhr FROM db_curah_hujan where tahun='$thn1' and periode='$bln1' and $esum and id_detail='CHJN' ");
				while ($tjh = mysqli_fetch_array($jh)){ 
					if($tjh['jhr']==0){$hr=$hr; $dry=$dry+1;}else{$hr++; $dry=0;} $dry2[] = array('dta' => $dry); }
				}
		sort($dry2);
		foreach($dry2 as $key=>$val){$data = $val['dta'];}
		
		$sheet2->setCellValue('B' . $row1, $list );
		$sdhi = $sdad = 0;
		for($ms = 1; $ms<=$w0;$ms++){$tgl = 'tgl'.$ms;
		$fr0 = mysqli_query($conn, "SELECT 
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and $esum and id_detail='CHJN' THEN $tgl ELSE 0 END) AS hhi,
		SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and $esum and ".$tgl.">'0' and id_detail='CHJN' THEN 1 ELSE 0 END) AS ad1 FROM db_curah_hujan ");	
		while ($fr = mysqli_fetch_array($fr0)){$hi = $fr['hhi']; $ad = $fr['ad1']; if($hi==0){$wi = '#FFF';}else{$wi='';} 
		if($hi==0){$hi = 0;}else{$hi = $hi/$ad;}
		$sdhi += $hi;
		$sdad += $ad;
		//color = $wi
		$sheet2->setCellValue($col1[$ms-1] . $row1, $hi );
		} 
	}
	
			if($region=='BGA' or $region=='KALTENG' or $region=='KALBAR' or $region=='RIAU' or substr($region,0,3)=='REG' or substr($region,0,3)=='Are'){
			$sdad = $sdad/hh_ch2($region);}else{$sdad = $sdad;}
			
			$sheet2->setCellValue('AH' . $row1, $sdhi );
			$sheet2->setCellValue('AI' . $row1, $sdad );
			//$sheet2->setCellValue('AI' . $row1, '=COUNTIF(C'.$row1.':AG'.$row1.',">0")' );
			$sheet2->setCellValue('AJ' . $row1, $w0-$sdad );

}
	$sheet2->getStyle('C5:' . $sheet2->getHighestColumn() . $sheet2->getHighestRow())->getNumberFormat()->setFormatCode('#,##0;-#,##0;""');
	$sheet2->getStyle('B3:' . $sheet2->getHighestColumn() . $sheet2->getHighestRow() )
	->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
//================================================================= SHEET 3
$rg = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and periode='1' and (estate='BGA' OR ket='Area') and id_detail='CHJN' "); 
$rw = mysqli_num_rows($rg);
$objPHPExcel->createSheet();
$sheet3 = $objPHPExcel->setActiveSheetIndex(2);
$sheet3->freezePane('D4');
$sheet3->setTitle('Setahun');
$sheet3->setSharedStyle($sharedStyle1, 'B3:'.$col1[$rw].'3');
$sheet3->getStyle('B3:'.$col1[$rw].'3')->getAlignment()
	->setWrapText(true)
	->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
	->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);	

	$sheet3
		->setCellValue('B2', 'Histroris Curah Hujan per Tanggal ')
		->setCellValue('B3', 'No')
		->setCellValue('C3', 'Tanggal');
$i=0;

while ($tp = mysqli_fetch_array($rg)){ $i++; $region = $tp['estate'];
if($region=='BGA' || $region=='KALTENG' || $region=='KALBAR' || $region=='RIAU' || substr($region,0,3)=='REG'){$list=$region;}else{$list='Area '.$region;}
	$sheet3->setCellValue($col1[$i].'3', $list );
}

			
$row1=3; $no=0;
$tg = mysqli_query($conn, "SELECT * FROM db_tgl where tahun='$thn1' "); 
while ($y = mysqli_fetch_array($tg)){ 
	$tgl = $y['tgl']; 
	$periode = $y['strtotime']; 
	$bln = $y['periode']; 
	$tsum = 'tgl'.$tgl; 
	$row1++; 
	$no++;
	
	$sheet3->setCellValue('B' . $row1, $no );
	$sheet3->setCellValue('C' . $row1, date('d-m-Y', strtotime($periode)) );
	
	$rg = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and periode='1' and (estate='BGA' OR ket='Area') and id_detail='CHJN' "); 
	$i=0;
	while ($tp = mysqli_fetch_array($rg)){ $estate = $tp['estate']; $i++;
		$rg2 = mysqli_query($conn, "SELECT * FROM db_curah_hujan where tahun='$thn1' and periode='$bln' and estate='$estate' and id_detail='CHJN' "); 
		while ($tp2 = mysqli_fetch_array($rg2)){ $data = $tp2[$tsum];}
		$sheet3->setCellValue($col1[$i] . $row1, $data );
	}
} 

	$sheet3->getStyle('D4:' . $sheet3->getHighestColumn() . $sheet3->getHighestRow())->getNumberFormat()->setFormatCode('#,##0;-#,##0;""');
	$sheet3->getStyle('B3:' . $sheet3->getHighestColumn() . $sheet3->getHighestRow())
	->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
//=================================================================
header('Content-type: application/vnd.ms-excel');
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Curah Hujan.xlsx"');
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
?>