<?php
$tgl = $_POST['tgl'];
$mill = $_POST['mill'];
$barcode = $_POST['barcode'];

$api_bearer		= "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MzcyNzY1NjIsImlzcyI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSIsImF1ZCI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSJ9.oPGZ5GIaWbS4UY01lA5lcbkSS2ZDPyma91U6SXQbfvA";
$headers = array('Authorization: Bearer '.$GLOBALS['api_bearer']);
$cu = curl_init();
    curl_setopt($cu, CURLOPT_URL			, 'http://btec.bumitama.com:5005/api/getdailyreport/internal/'.$tgl."/".$mill);
    curl_setopt($cu, CURLOPT_RETURNTRANSFER	, 1);
    curl_setopt($cu, CURLOPT_HTTPHEADER		, $headers);
$result = curl_exec($cu);
$hasil = json_decode($result);

$response['data'] = array();

	foreach ($hasil as $v) { 
		$nospb = $v->spbno;
		if($nospb == $barcode){
			$data['barcode'] = $v->spbno;
			$data['ticket'] = $v->ticketnO2;
			$data['netto'] = $v->netto;
			array_push($response['data'], $data);
		}
		 
	}

    echo json_encode($response);