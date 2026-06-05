<?php 
if(isset($_GET['estate'])==''){$estate = '';}else{$estate = $_GET['estate'];}
if(isset($_GET['nik'])==''){$nik = 'XX';}else{$nik = $_GET['nik'];}
//BLRE
$api_bearer		= "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MzcyNzY1NjIsImlzcyI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSIsImF1ZCI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSJ9.oPGZ5GIaWbS4UY01lA5lcbkSS2ZDPyma91U6SXQbfvA";
//IP QA : 192.168.170.136:5005/api/GetKaryawan/BAGE/active
//IP PRD : 192.168.7.107:5005/api/GetKaryawan/BAGE/active
$api_bearer		= "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MzcyNzY1NjIsImlzcyI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSIsImF1ZCI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSJ9.oPGZ5GIaWbS4UY01lA5lcbkSS2ZDPyma91U6SXQbfvA";
$headers = array('Authorization: Bearer '.$GLOBALS['api_bearer']);
$cu = curl_init();
    curl_setopt($cu, CURLOPT_URL			, '192.168.7.107:5005/api/GetKaryawan/'.$estate.'/active');
    curl_setopt($cu, CURLOPT_RETURNTRANSFER	, 1);
    curl_setopt($cu, CURLOPT_HTTPHEADER		, $headers);
$result = curl_exec($cu);
$hasil = json_decode($result);

$list = array();
foreach ($hasil->reslt as $v) { $list[] = $v->nik_new; }
$cek_DBK = in_array($nik, $list);

if ($cek_DBK == true){
$response['kode'] = 1;

}else{
$response['kode'] = 0;

}

    echo json_encode($response);

?>