<?php
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "master_data";
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name2 = "doc_carlog";
$conn_master = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
$conn_carlog = mysqli_connect($db_host, $db_user, $db_pass, $db_name2);
// Membuat API Bearer
$login_url = 'http://btec.bumitama.com:5005/api/token';
$data = [
  'username' => 'kanban',
  'password' => '12345'
];
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $login_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
  'Content-Type: application/json',
]);
$response = curl_exec($ch);
curl_close($ch);
$response_data = json_decode($response, true);
if (isset($response_data['token'])) {
  $token = $response_data['token'];
} else {
  $token = 'invalid Token';
}
//================================================
$api_bearer    = $token;
$mh_btec = curl_multi_init();
$headers = array('Authorization: Bearer ' . $GLOBALS['api_bearer']);
// $tgl = date('Y-m-d', strtotime($_GET['tgl']));
$tgl = '2026-07-03';
$tahun = 2026;
$mill = 'LMDM';
if ($mill == 'ALL') {
  $mill = " MID(nama_unit,4,1)='M' ";
} else {
  $mill = " nama_unit='$mill' ";
}

$master_blok = mysqli_query($conn_carlog, "SELECT estate, divisi, SUBSTR(blok, 1, 3) AS blok 
from db_blok GROUP BY estate, divisi, SUBSTR(blok, 1, 3)
ORDER BY estate, divisi, SUBSTR(blok, 1, 3) ");

// OPTIMASI: Gunakan Hash Map (Associative Array) agar pencarian O(1) alias kilat!
$master_blok_arr = array();
while ($row = mysqli_fetch_array($master_blok)) {
  $key = $row['estate'] . '_' . $row['blok'];
  $master_blok_arr[$key] = $row['divisi'];
}

$lokasi = mysqli_query($conn_carlog, "SELECT * FROM db_unit WHERE CODE_GROUP='ESTATE'  ");

$list_nopol = mysqli_query($conn_carlog, "SELECT * FROM db_nama_kendaraan WHERE no_polisi<>''  ");
$all_mill = array();
$ml = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE kelompok='MILL' and " . $mill . " and tahun='$tahun' order by nama_region  ");
while ($m = mysqli_fetch_array($ml)) {
  array_push($all_mill, $m['nama_unit']);
}

//===========================================
// Membangun URL OData
$combine_detail = [];
$tgl_odata = '20260521'; // Format khusus untuk API OData
// $tgl_odata = date('Ymd', strtotime($_GET['tgl'])); // Format khusus untuk API OData

// OPTIMASI: Jalankan OData secara PARALEL untuk semua PKS!
$mh_odata = curl_multi_init();
$odata_handles = array();
$arr_row = [0, 100, 200, 300, 400, 500];
$top = 100;

foreach ($all_mill as $mill_list) {
  foreach ($arr_row as $skip) {
    $base_url = "https://sparta-prd.azurewebsites.net/odata/WeightBridges?";
    $select = "\$select=DocumentDate,DeliveryDocumentDate,DocumentNumber,WeightNetto";
    $filter = "\$filter=IDocumentDate eq $tgl_odata and IsActive eq true and WBPlant/Code eq '$mill_list' and TBSType eq 'TBSInternal' and PlantAffiliateId ne null";
    $expand = "\$expand=Plant(\$select=Code,Name),PlantAffiliate(\$select=Code,Name),Division(\$select=Code,Name),WeightBridgeDetails(\$select=QtyFruitBunch,QtyBjr;\$Expand=Block(\$Select=Code;\$Expand=BlockAffiliate(\$Select=Code;\$Expand=Division(\$Select=Code))))";
    $paging = "&\$skip={$skip}&\$top={$top}";

    // Combine URL and encode spaces properly
    $url = $base_url . $select . "&" . $filter . "&" . $expand . $paging;
    $url = str_replace(' ', '%20', $url);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_USERPWD, "bumitama:P@ssw0rd123");
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
      'Content-Type: application/json',
      'Accept: application/json'
    ]);

    curl_multi_add_handle($mh_odata, $ch);
    $odata_handles[$mill_list . '_' . $skip] = $ch;
  }
}

// // Eksekusi semua request OData secara BERSAMAAN (Paralel)
$running = null;
do {
    $status = curl_multi_exec($mh_odata, $running);
    if ($running) {
        curl_multi_select($mh_odata); // Mencegah 100% CPU Usage (CPU Leak)
    }
} while ($running && $status == CURLM_OK);

// Proses hasil respon OData
foreach ($odata_handles as $handle_key => $ch) {
    $parts = explode('_', $handle_key);
    $current_mill = $parts[0];
    
    $response = curl_multi_getcontent($ch);
    $data_json = json_decode($response, true);
    curl_multi_remove_handle($mh_odata, $ch);
    curl_close($ch);
    
    if(isset($data_json['value']) && is_array($data_json['value'])) {
        foreach($data_json['value'] as $val) {
            $afiliasi = isset($val['PlantAffiliate']['Code']) ? $val['PlantAffiliate']['Code'] : '';
            if($afiliasi == '') {
                continue;
            }
            if(isset($val['WeightBridgeDetails']) && is_array($val['WeightBridgeDetails']) && count($val['WeightBridgeDetails']) > 0) {
                foreach($val['WeightBridgeDetails'] as $det) {
                    $plant      = isset($val['Plant']['Code']) ? $val['Plant']['Code'] : '';
                    $blok       = isset($det['Block']['Code']) ? $det['Block']['Code'] : '';
                    $blok_afiliasi = isset($det['Block']['BlockAffiliate']['Code']) ? $det['Block']['BlockAffiliate']['Code'] : '';
                    $blok_to_use = ($afiliasi != '' && $blok_afiliasi != '') ? $blok_afiliasi : $blok;

                    $divisi = '';
                    $search_estate = ($afiliasi != '') ? $afiliasi : $plant;
                    $key_blok = $search_estate . '_' . substr($blok_to_use, 0, 3);
                    
                    // Pencarian Hash Map O(1) (Tanpa perlu looping ribuan kali)
                    if (isset($master_blok_arr[$key_blok])) {
                        $divisi = $master_blok_arr[$key_blok];
                    }

                    $data = array();
                    $data['millcode']       = $current_mill;
                    $data['ticketnO2']      = isset($val['DocumentNumber']) ? trim($val['DocumentNumber']) : '';
                    $data['unitSPB']        = $plant;
                    $data['unitcode']       = ($afiliasi != '') ? $afiliasi : $plant;
                    $data['unit_afiliasi']  = $afiliasi;
                    $data['divcode']        = isset($val['Division']['Code']) ? $val['Division']['Code'] : '';
                    $data['div_afiliasi']   = $divisi;
                    
                    $data['blok']           = $blok_to_use;
                    $data['tgl_masuk']      = isset($val['DocumentDate']) ? date('d-m-Y', strtotime($val['DocumentDate'])) : '';
                    $data['jam_masuk']      = isset($val['DocumentDate']) ? date('H:i:s', strtotime($val['DocumentDate'])) : '';
                    $data['tgl_keluar']     = isset($val['DeliveryDocumentDate']) ? date('d-m-Y', strtotime($val['DeliveryDocumentDate'])) : '';
                    $data['jam_keluar']     = isset($val['DeliveryDocumentDate']) ? date('H:i:s', strtotime($val['DeliveryDocumentDate'])) : '';
                    
                    $data['jmlhjjg']        = isset($det['QtyFruitBunch']) ? $det['QtyFruitBunch'] : 0;
                    $data['bjr']            = isset($det['QtyBjr']) ? number_format((float)$det['QtyBjr'], 2) : '0.00';
                    $data['netto']          = isset($val['WeightNetto']) ? $val['WeightNetto'] : 0;
                    
                    array_push($combine_detail, $data);
                }
            }
        }
    }
}
curl_multi_close($mh_odata);

// // OPTIMASI: Kelompokkan $combine_detail berdasarkan No. Tiket agar pencarian BTEC sangat cepat!
$combine_detail_map = array();
foreach ($combine_detail as $row) {
    $tiket = trim($row['ticketnO2']);
    if (!isset($combine_detail_map[$tiket])) {
        $combine_detail_map[$tiket] = array(
            'div_afiliasi' => $row['div_afiliasi'],
            'list_blok' => array()
        );
    }
    if (trim($row['blok']) != '') {
        $combine_detail_map[$tiket]['list_blok'][] = trim($row['blok']);
    }
}
// echo json_encode($combine_detail_map, JSON_PRETTY_PRINT);
// ================================================================================================== stop
// //===========================================
// // OPTIMASI: Jalankan BTEC secara PARALEL untuk semua PKS!
$combine = [];
$btec_handles = array();
foreach ($all_mill as $mill_list) { 
    $btec = curl_init();	
    curl_setopt($btec, CURLOPT_URL			, 'http://btec.bumitama.com:5005/api/getdailyreport/internal/'.$tgl."/".$mill_list);
    curl_setopt($btec, CURLOPT_RETURNTRANSFER	, 1);
    curl_setopt($btec, CURLOPT_HTTPHEADER		, $headers);
    curl_multi_add_handle($mh_btec, $btec);	
    $btec_handles[] = $btec;
}

// // Eksekusi semua request BTEC secara BERSAMAAN (Paralel)
$running = null;
do { 
    $status = curl_multi_exec($mh_btec, $running); 
    if ($running) {
        curl_multi_select($mh_btec); // Mencegah 100% CPU Usage (CPU Leak)
    }
} while ($running && $status == CURLM_OK);

// // Proses hasil respon BTEC
foreach ($btec_handles as $btec) {
    $result_btec = json_decode(curl_multi_getcontent($btec), true);
    $combine[] = $result_btec;
    curl_multi_remove_handle($mh_btec, $btec);
    curl_close($btec);
}
curl_multi_close($mh_btec);

// Tampilkan data btec_handles ($combine)
echo json_encode($combine, JSON_PRETTY_PRINT);
exit;

$response = array();
$response["rows"] = array();
$no = 0;
if (count($combine) > 0) {
    foreach($combine as $key => $hasil){
        if (is_array($hasil)) {
            foreach($hasil as $key1 => $val){
                if (@$result_btec[$key1+1]['spbno'] != $val['spbno']) {
                    if($val['unitcode'] == 'TRNE'){
                        $binno = str_replace(' ','',substr($val['vehnocode'],0,3).sprintf("%03d",substr($val['vehnocode'],2,4))); 
                    }else{ $binno = '';}
                    
                    $traksi = '';
                    $nopol = '';
                    foreach($list_nopol as $c => $m){
                        if(str_replace(' ', '', $m['no_polisi']) == str_replace(' ', '', $val['vehnocode'])){
                            $traksi = $m['traksi'];
                            $nopol = $m['no_polisi'];
                            break;
                        }
                    }
                    
                    $kendaraan = 'EKSTERNAL';
                    if(in_array(substr($val['vehnocode'], 4, 2), ['DT', 'LT']) || in_array(substr($val['vehnocode'], 0, 2), ['DT', 'LT']) ){
                        $kendaraan = 'INTERNAL';
                    }
                    
                    $area = ''; $region = ''; $prov = '';
                    foreach($lokasi as $key2 => $n){
                        if($n['CODE_UNIT'] == $val['unitcode']){
                            $area = $n['CODE_AREA'];
                            $region = $n['CODE_REGION'];
                            $prov = $n['CODE_LOCATION'];
                            break;
                        }
                    }
                    
                    if($val['unirc'] != 'REG04'){
                        $search = isset($_GET['search']) ? $_GET['search'] : '';

                        if ($search != '') {
                            if (
                                stripos($val['ticketnO2'], $search) === false &&
                                stripos($val['unitcode'], $search) === false &&
                                stripos($val['unitcodE_AFFILIATE'], $search) === false &&
                                stripos($val['spbno'], $search) === false &&
                                stripos($val['vehnocode'], $search) === false &&
                                stripos($val['driver'], $search) === false
                            ) continue;
                        }
                        
                        $ticket     = isset($val['ticketnO2']) ? trim($val['ticketnO2']) : '';                        
                        $divisi = '';
                        $list_blok_str = '';
                        
                        // Gunakan Hash Map O(1) untuk mengambil divisi dan blok
                        if (isset($combine_detail_map[$ticket])) {
                            $divisi = $combine_detail_map[$ticket]['div_afiliasi'];
                            $list_blok_str = implode(', ', array_unique($combine_detail_map[$ticket]['list_blok']));
                        }
                        $divisi = ($divisi == 0) ? '' : (int)$divisi;
                        $no++;
                        $data = array();
                        $data['nm']		        = $no;
                        $data['millcode']       = $val['millcode'];
                        $data['ticketnO2']      = $val['ticketnO2'];
                        $data['unitcode']       = $val['unitcode'];
                        $data['divcode']        = (int)$val['divcode'];
                        $data['unit_afiliasi']  = $val['unitcodE_AFFILIATE'].$divisi;
                        $data['list_blok']      = $list_blok_str;
                        $data['spbno']          = $val['spbno'];
                        $data['binno']          = $binno;
                        $data['vehnocode']      = $val['vehnocode'];
                        $data['driver']         = $val['driver'];
                        $data['tgl_masuk']      = date('d-m-Y', strtotime($val['datein']));
                        $data['jam_masuk']      = date('H:i:s', strtotime($val['datein']));
                        $data['tgl_keluar']     = date('d-m-Y', strtotime($val['dateout']));
                        $data['jam_keluar']     = date('H:i:s', strtotime($val['dateout']));
                        $data['jmlhjjg']        = $val['jmlhjjg'];
                        $data['brondolan']      = $val['brondolan'];
                        $data['weI1ST']         = $val['weI1ST'];
                        $data['weI2ND']         = $val['weI2ND'];
                        $data['netto']          = $val['netto'];
                        $data['trpname']        = $val['trpname'];
                        $data['tglspb']         = date('d-m-Y', strtotime($val['tglspb']));
                        $data['uniar']          = $area;
                        $data['unirg']          = $region;
                        $data['unigp']          = $prov;
                        $data['traksi']         = $traksi;
                        $data['nopol']          = $nopol;
                        $data['kendaraan']      = $kendaraan;
                        array_push($response["rows"], $data);
                    }
                }
            }
        }
    }
}
$response["total"] = $no;
$response["combine_detail"] = $combine_detail;
echo json_encode($response);