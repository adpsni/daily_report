<?php
$conn = mysqli_connect('localhost', 'root', '', 'kalibrasi_unit');
// header('Content-Type: application/xml');
// $data = json_decode(file_get_contents("php://input"), true);
if(!isset($_POST['tgl_awal']) || !isset($_POST['tgl_akhir']) || !isset($_POST['plant'])){
    echo "<error>Parameter tidak lengkap</error>";  
    exit;
}

$tgl_awal   = date('Y-m-d', strtotime($_POST['tgl_awal']));
$tgl_akhir  = date('Y-m-d', strtotime($_POST['tgl_akhir']));
$material   = isset($_POST['material']) ? htmlspecialchars($_POST['material'], ENT_QUOTES, 'UTF-8') : '';
$plan       = isset($_POST['plant']) ? htmlspecialchars($_POST['plant'], ENT_QUOTES, 'UTF-8') : '';
$no_io      = isset($_POST['no_io']) ? htmlspecialchars($_POST['no_io'], ENT_QUOTES, 'UTF-8') : '';

$dayList = array('Sun' => 'Minggu', 'Mon' => 'Senin', 'Tue' => 'Selasa', 'Wed' => 'Rabu', 'Thu' => 'Kamis', 'Fri' => "Jum'at", 'Sat' => 'Sabtu');
$period = new DatePeriod(new DateTime($tgl_awal), new DateInterval('P1D'), new DateTime($tgl_akhir.'+1 day'));

$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_PORT => "8000",
    CURLOPT_URL => "http://192.168.1.11:8000/sap/bc/srt/rfc/sap/ZWS_GET_MATDOC/100/ZWS_GET_MATDOC/ZWS_GET_MATDOC",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => "POST",
    CURLOPT_POSTFIELDS => "<soapenv:Envelope xmlns:soapenv=\"http://schemas.xmlsoap.org/soap/envelope/\" xmlns:urn=\"urn:sap-com:document:sap:rfc:functions\">
    <soapenv:Header/>
    <soapenv:Body>
    <urn:ZFM_GET_MATDOC>
    <IT_DATA>
    <item>
    <MBLNR></MBLNR>
    <MJAHR></MJAHR>
    <BUKRS></BUKRS>
    <WERKS></WERKS>
    <MATNR></MATNR>
    <MAKTX></MAKTX>
    <LGORT></LGORT>
    <BLDAT></BLDAT>
    <BUDAT></BUDAT>
    <BWART></BWART>
    <XBLNR></XBLNR>
    <BKTXT></BKTXT>
    <MENGE></MENGE>
    <MEINS></MEINS>
    <CPUDT></CPUDT>
    <CPUTM></CPUTM>
    <USNAM></USNAM>
    <RSNUM></RSNUM>
    <RSPOS></RSPOS>
    <WAERS></WAERS>
    <AUFNR></AUFNR>
    <KOSTL></KOSTL>
    <PS_PSP_PNR></PS_PSP_PNR>
    <POSID></POSID>
    </item>
    </IT_DATA>
    <R_COST>
    <item>
    <KOSTL_FR></KOSTL_FR>
    <KOSTL_TO></KOSTL_TO>
    </item>
    </R_COST>
    <R_MATERIAL>
    <item>
    <MATNR_FR>".$material."</MATNR_FR>
    <MATNR_TO></MATNR_TO>
    </item>
    </R_MATERIAL>
    <R_ORDER>
    <item>
    <AUFNR_FR>".$no_io."</AUFNR_FR>
    <AUFNR_TO></AUFNR_TO>
    </item>
    </R_ORDER>
    <R_ORDUNIT>
    <item>
    <ORDUNIT_FR></ORDUNIT_FR>
    <ORDUNIT_TO></ORDUNIT_TO>
    </item>
    </R_ORDUNIT>
    <R_PLANT>
    <item>
    <PLANT_FR>".$plan."</PLANT_FR>
    <PLANT_TO></PLANT_TO>
    </item>
    </R_PLANT>
    <R_POSTDATE>
    <item>
    <BUDAT_FR>".$tgl_awal."</BUDAT_FR>
    <BUDAT_TO>".$tgl_akhir."</BUDAT_TO>
    </item>
    </R_POSTDATE></urn:ZFM_GET_MATDOC>
    </soapenv:Body>
    </soapenv:Envelope>",
    CURLOPT_HTTPHEADER => [
        "Accept: */*",
        "Authorization: Basic SVRTQVA6YnVtaXRhbWE=",
        "Content-Type: text/xml; charset=utf-8",
        "SOAPAction: urn:sap-com:document:sap:rfc:functions"
    ],
]);

$response = curl_exec($curl);
$err = curl_error($curl);
$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
curl_close($curl);

$arr_data = array();
if ($err) {
    echo "<error>cURL Error #: " . $err . "</error>";
} elseif ($httpCode != 200) {
    echo "<error>HTTP Error Code: " . $httpCode . "</error>";
} else {
    $response = preg_replace('/\w+:/', '', $response);    
    $xml = simplexml_load_string($response);
    $jsonData = json_encode($xml);
    $arrayData = json_decode($jsonData, true); 
    foreach ($arrayData['soap-Body']['ZFM_GET_MATDOCResponse']['IT_DATA']['item'] as $item) {
        array_push($arr_data, array(
            "BUDAT"         =>  $item['BUDAT'],
            "MENGE"         =>  $item['MENGE'],
        ));
    }
    // echo json_encode($arr_data, JSON_PRETTY_PRINT);
}

$arr2 = mysqli_query($conn, "SELECT * FROM db_input_fuel where tgl_input BETWEEN '$tgl_awal' and '$tgl_akhir' and no_io='$no_io' order by tgl_input "); 
$response         = array();
$response["data"] = array();
$no = 0;
$sum_bon = $sum_scan = $sum_gi_sap = 0;
foreach($period as $date){
    $no++;
    $tgl = $date->format("Y-m-d");
    $bon = $scan = $gi_sap = 0;
    foreach($arr2 as $m => $row){
        if($row['tgl_input'] == $tgl){
            $bon = ($row['fuel_manual'] == '') ? 0 : $row['fuel_manual'];           
            $scan = ($row['fuel_aktual'] == '') ? 0 : $row['fuel_aktual'];            			
        }
    }    	
    foreach ($arr_data as $item) {
        if($item['BUDAT'] == $tgl){
            $gi_sap = explode('.',$item['MENGE'])[0];            
        }
    }
    $sum_scan += $scan;
    $sum_bon += $bon;
    $sum_gi_sap += $gi_sap;

    $data['no']     = $no;
    $data['tgl']    = date('d-m-Y', strtotime($tgl));
    $data['hari']   = $dayList[date('D', strtotime($tgl))];
    $data['no_io']  = $no_io;
    $data['bon']    = $bon;
    $data['scan']   = $scan;
    $data['gi_sap'] = $gi_sap;
    array_push($response["data"], $data);
}
    $data['no']     = 'Total';
    $data['tgl']    = '';
    $data['hari']   = '';
    $data['no_io']  = '';
    $data['bon']    = number_format($sum_bon, 0, ',', '.');
    $data['scan']   = number_format($sum_scan, 0, ',', '.');
    $data['gi_sap'] = number_format($sum_gi_sap, 0, ',', '.');
    array_push($response["data"], $data);

    //array_push($response["data"], $data);

echo json_encode($response);
?>