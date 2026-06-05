<?php
$db_host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "doc_dashboard";
$serv = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

$pu = 'BGA';//$_GET['pu'];
$real_date = '2023-01-09';//$_GET['pi'];// $thn1.'-'.$xb0.'-'.$w0;
if(substr($pu,0,3)=='BGA'){ $pabrik=" lokasi>'' ";}
elseif(substr($pu,0,3)=='REG'){ $pabrik=" rg='$pu' ";} 
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){ $pabrik=" lokasi='$pu' ";}
elseif(substr($pu,0,3)=='Are'){ $pabrik=" ar='$pu' ";}
else{ $pabrik=" nama_region='$pu' ";}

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
            echo json_encode($result_btec);
            $no=0;
            /*foreach($result_btec as $key=>$val){ 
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
            } */	
        }

    curl_multi_close($mh_btec);