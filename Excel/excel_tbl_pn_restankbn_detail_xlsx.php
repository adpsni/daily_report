<?php
error_reporting(E_ALL);
ini_set('display_errors', TRUE); 
ini_set('display_startup_errors', TRUE); 
define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');
require_once dirname(__FILE__) . '/../PHPExcel/Classes/PHPExcel.php';
//================================================
include '../data/fungsi.php';
$db_host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "doc_dashboard";
$serv = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
$time_sekarang = time();

//if(isset($_GET['pu']) or isset($_GET['pi']) ){	
if(isset($_GET['pu'])==''){$pu = 'BGA';}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($serv, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");	
if(mysqli_num_rows($pu0)==0){if($user_name=='Administrator' or $user_name=='Admin'){$pu = 'BGA';}else{$pu=$user_name;} }else{$pu = $pu;}
if(isset($_GET['pi'])==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if(isset($_GET['pl'])==''){$pl = date("d-m-Y",strtotime("-2 days",$time_sekarang));}else{$pl = $_GET['pl'];}
if($pi==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = date("d-m-Y",strtotime($pi));}
if($pl==''){$pl = date("d-m-Y",strtotime("-2 days",$time_sekarang));}else{$pl = date("d-m-Y",strtotime($pl));}

$w0 = substr($pi,0,2);
$w1 = substr($pl,0,2);
$xb0 = substr($pi,3,2); $xb1 = substr($pl,3,2);
$thn1 = substr($pi,6,4); $thn2 = $thn1-1;
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($w1,0,1)==0){$ptg2 = 'tgl'.substr($w1,1);}else{$ptg2 = 'tgl'.$w1;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
$bln2=$bln1-1;
$tsdhi = sdhi($w0);
$bl = 'b'.$bln2;
$sbl = sdbl($bln1);
if($bln1==10){$bln_text = 'OKTOBER';}elseif($bln1==11){$bln_text = 'NOVEMBER';}elseif($bln1==12){$bln_text = 'DESEMBER';}else{$bln_text = bulan_angka($bln1);}	
$bb = array('JAN','FEB','MAR','APR','MEI','JUN','JUL','AGT','SEP','OKT','NOV','DES');

if($bln1=='1'){  $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='2'){ $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='3'){  $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='4'){  $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='5'){  $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='6'){  $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='7'){  $bg1='b2';$bg2='b3';$bg3='b4';$bg4='b5';$bg5='b6';
}elseif($bln1=='8'){  $bg1='b3';$bg2='b4';$bg3='b5';$bg4='b6';$bg5='b7';
}elseif($bln1=='9'){  $bg1='b4';$bg2='b5';$bg3='b6';$bg4='b7';$bg5='b8';
}elseif($bln1=='10'){ $bg1='b5';$bg2='b6';$bg3='b7';$bg4='b8';$bg5='b9';
}elseif($bln1=='11'){ $bg1='b6';$bg2='b7';$bg3='b8';$bg4='b9';$bg5='b10';
}elseif($bln1=='12'){ $bg1='b7';$bg2='b8';$bg3='b9';$bg4='b10';$bg5='b11';} 

$data=array(); $no=0;
$rg = mysqli_query($serv, "SELECT * FROM db_region where rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE' or rank='DIVISI'  ");	
while ($tp = mysqli_fetch_array($rg)){  $region = $tp['nama_region']; $status = $tp['reg']; $no++; 
		if(substr($region,3,1)=='E' and substr($region,4,1)>0){$status=$status;}else{$status='';}
			$esum = esum($region);
			$Fatil = mysqli_query($serv, "SELECT 
									SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='RSTN' THEN $bg1 ELSE 0 END) AS pbg1,
									SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='RSTN' THEN $bg2 ELSE 0 END) AS pbg2,
									SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='RSTN' THEN $bg3 ELSE 0 END) AS pbg3,
									SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='RSTN' THEN $bg4 ELSE 0 END) AS pbg4,
									SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='RSTN' THEN $bg5 ELSE 0 END) AS pbg5,
									SUM(CASE WHEN tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='RSTN' THEN $sbl ELSE 0 END) AS psbl							
												 FROM db_panen_bln  ");									 
			while ($pt0 = mysqli_fetch_array($Fatil)){
			if($pt0['pbg1']==0){$hbg1=0;}else{$hbg1=$pt0['pbg1']; }
			if($pt0['pbg2']==0){$hbg2=0;}else{$hbg2=$pt0['pbg2']; }
			if($pt0['pbg3']==0){$hbg3=0;}else{$hbg3=$pt0['pbg3']; }
			if($pt0['pbg4']==0){$hbg4=0;}else{$hbg4=$pt0['pbg4']; }
			if($pt0['pbg5']==0){$hbg5=0;}else{$hbg5=$pt0['pbg5']; } 
			if($pt0['psbl']==0){$psbl=0;}else{$psbl=$pt0['psbl']; } }
		
		$t1 = mysqli_query($serv, "SELECT sum($ptg1) as Pptg1, sum($ptg2) as Pptg2, sum($tsdhi) as Ptshi FROM 
		db_panen where tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='RSTN' ");
		while ($pt1 = mysqli_fetch_array($t1)){$hi = $pt1['Pptg1']; $hl = $pt1['Pptg2']; $nshi = $pt1['Ptshi']; }
		$jshi = 0;
		for($ns = 1; $ns<=$w0;$ns++){
		$tgl = 'tgl'.$ns;
		$bfr0 = mysqli_query($serv, "SELECT sum($tgl) as tgl FROM db_panen WHERE tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='RSTN' ");	
		while ($bfr = mysqli_fetch_array($bfr0)){
		$n0 = $bfr['tgl']; if($n0==0){$jshi=$jshi;}else{$jshi++; } }  }
		if($nshi==0 or $jshi==0){$shi=0;}else{$shi = $nshi/$jshi;}
		
		$bfr1 = mysqli_query($serv, "SELECT sum($sbl) as sbl  FROM db_panen_bln WHERE tahun='$thn1' and ".$esum." and ket='Aktual' and id_detail='RSTN' ");	
		while ($bfr2 = mysqli_fetch_array($bfr1)){ if($bfr2['sbl']==0){$sbld=0;}else{$sbld = $bfr2['sbl']; } }
		if($sbld==0 or $shi==0){$sbi=0;}else{$sbi = ($sbld+$shi)/$bln1;}
		
		if($hi==0 or $hl==0){$kurang=''; }else{ $kurang = round(($hi-$hl),2); }
	
	array_push($data, array('region'=>$region, 'status'=>$status, 'hbg1'=>$hbg1, 'hbg2'=>$hbg2, 'hbg3'=>$hbg3, 'hbg4'=>$hbg4, 'hbg5'=>$hbg5, 'kurang'=>$kurang, 'shi'=>$shi, 'sbi'=>$sbi ));
}

//================================================
//echo date('H:i:s') , " Create new PHPExcel object" , EOL;
$objPHPExcel = new PHPExcel();
$phpStyle 	 = new PHPExcel_Style();
//$phpFont = new PHPExcel_Style_Font();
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
$objPHPExcel->getActiveSheet()->freezePane('H7');
$objPHPExcel->getActiveSheet()->setTitle('Restan');
//================================================== sheet2 rgb(210,255,255)
$objPHPExcel->setActiveSheetIndex(0);
//$objPHPExcel->getActiveSheet() ->getColumnDimension('B')->setAutoSize(true);
//$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(27);
$phpStyle->applyFromArray(
	array('fill' 	=> array( 'type'	=> PHPExcel_Style_Fill::FILL_SOLID,
							  'color'	=> array('argb' => '0070C0') ),
							  'font'    => array(//'bold'  => true,'name'  => 'Verdana','size'  => 15,
												'color' => array('rgb' => 'FFFFFF'), ),					
		  					  'borders' => array(
							  'bottom'	=> array('style' => PHPExcel_Style_Border::BORDER_THIN),
							  'right'	=> array('style' => PHPExcel_Style_Border::BORDER_THIN)//BORDER_MEDIUM
							) ));
$cl0 = array('H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z','AA','AB','AC','AD','AE','AF','AG','AH','AI','AJ','AK','AL' );
$cl1 = array('H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z','AA','AB','AC','AD','AE','AF','AG','AH','AI','AJ','AK','AL','AM','AN','AO','AP' );	

$objPHPExcel->getActiveSheet()->setCellValue('B1', 'DETAIL RESTAN KEBUN')
							  ->setCellValue('B3', 'Periode : '.$bln_text.' '.$thn1 );
$objPHPExcel->getActiveSheet()->mergeCells('B4:B6')
							  ->mergeCells('C4:G4')
							  ->mergeCells('C5:C6')
							  ->mergeCells('D5:D6')
							  ->mergeCells('E5:E6')
							  ->mergeCells('F5:F6')
							  ->mergeCells('G5:G6');

$objPHPExcel->getActiveSheet()->getStyle('B4:'.$cl0[$w0+5].'6')
  		    ->getAlignment()  ->setWrapText(true); 
$objPHPExcel->getActiveSheet()->getStyle('B4:'.$cl0[$w0+5].'6')->getAlignment()->setHorizontal('center');
$objPHPExcel->getActiveSheet()->getStyle('B4:'.$cl0[$w0+5].'6')->getAlignment()->setVertical('center');
$objPHPExcel->getActiveSheet()->setSharedStyle($phpStyle, 'B4:'.$cl0[$w0+5].'6');
//$objPHPExcel->getActiveSheet()->getStyle('B4:AQ6')->getFont()->setColor('FF0000');
							  							  
$objPHPExcel->getActiveSheet()->setCellValue('B4', 'UNIT')
                              ->setCellValue('C4', 'HISTORIS BULANAN')
                              ->setCellValue('C5', $bb[str_replace('b','',$bg1)-1] )
							  ->setCellValue('D5', $bb[str_replace('b','',$bg2)-1] )
							  ->setCellValue('E5', $bb[str_replace('b','',$bg3)-1] )
							  ->setCellValue('F5', $bb[str_replace('b','',$bg4)-1] )
							  ->setCellValue('G5', $bb[str_replace('b','',$bg5)-1] );
	
for ($i2=0; $i2<=$w0; $i2++){ $d=$i2+1; 
$objPHPExcel->getActiveSheet()->setCellValue($cl0[$i2].'5', 'Tgl')
							  ->setCellValue($cl0[$i2].'6', $d); }
							  
//for ($i2=$w0+1; $i2<=$w0+5; $i2++){ $d=$i2+1; 							  
$objPHPExcel->getActiveSheet()->setCellValue($cl1[$w0+1].'5', 'Var')
							  ->setCellValue($cl1[$w0+2].'5', 'Hi-HL')
							  ->setCellValue($cl1[$w0+3].'5', 'sdHi')
							  ->setCellValue($cl1[$w0+4].'5', 'sdBi'); //}
							  
$i=7;
foreach ($data as $key=>$f){ $i++;
$objPHPExcel->getActiveSheet()->setCellValue('B'.$i, $f['region'])
							  ->setCellValue('C'.$i, $f['hbg1'])
							  ->setCellValue('D'.$i, $f['hbg2'])
							  ->setCellValue('E'.$i, $f['hbg3'])
							  ->setCellValue('F'.$i, $f['hbg4'])
							  ->setCellValue('G'.$i, $f['hbg5']);

	for ($i2=0; $i2<=$w0; $i2++){ 
		$d=$i2+1; $rst1='tgl'.$d; 
		if($d==1){$d1=1;}else{$d1=$d-1;} 
		$rst2='tgl'.$d1;
		$Rst = mysqli_query($serv, "SELECT sum($rst1) as rst1, sum($rst2) as rst2  FROM db_panen where 
								   tahun='$thn1' and periode='$bln1' and ".$esum." and ket='Aktual' and id_detail='RSTN' ");	
		while ($c = mysqli_fetch_array($Rst)){$lp1 = $c['rst1']; $lp2 = $c['rst2']; }
		if($lp1>$lp2 and $lp1<>0){$merah = '#F00';}elseif($lp1==0){$merah='#FFF';}else{$merah='';}
		$objPHPExcel->getActiveSheet()->setCellValue($cl0[$i2].$i, $lp1);
	}
	
	//for ($i2=$w0+1; $i2<=$w0+5; $i2++){ $d=$i2+1; 							  
	$objPHPExcel->getActiveSheet()->setCellValue($cl1[$w0+1].$i, '▲')
								  ->setCellValue($cl1[$w0+2].$i, $f['kurang'])
								  ->setCellValue($cl1[$w0+3].$i, $f['shi'])
								  ->setCellValue($cl1[$w0+4].$i, $f['sbi']); //}							  	
}
//================================================== sheet2

// Redirect output to a client’s web browser (Excel2007)
header('Content-type: application/vnd.ms-excel');
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Restan Kebun sd '.$pi.'.xlsx"');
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