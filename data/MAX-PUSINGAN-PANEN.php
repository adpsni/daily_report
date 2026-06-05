
<?php
$db_host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "doc_dashboard";
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

function esum($region){
if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($region,0,3)=='BGA'){ $esum = "id_area>'' "; }
elseif(substr($region,0,3)=='KAL' or substr($region,0,3)=='RIA'){ $esum = "id_lokasi='".$region."'"; }
elseif(substr($region,0,3)=='REG'){ $esum = "id_region='".$region."'"; }
elseif(substr($region,0,3)=='Are'){ $esum = "id_area='".$region."'"; }
else{ $esum = $est."='".$region."'"; }
return $esum; }

$xsum = esum('TRYE');
$result_luas=array(); $result_hari=array();
$rg = mysqli_query($conn, "SELECT * FROM db_pusingan_blok where tahun='2022' and periode='8' and ".$xsum." group by tahun,periode,estate,kadvel,blok,id_detail ");	
while ($f = mysqli_fetch_array($rg)){ 
if($f['id_detail']=='LUAS'){
array_push($result_luas, array('estate'=>$f['estate'], 'kadvel'=>$f['kadvel'], 'blok'=>$f['blok'], 'tt'=>$f['tt'], 'luaspanen'=>$f['luaspn'],
'luas1'=>$f['tgl1'], 'luas2'=>$f['tgl2'], 'luas3'=>$f['tgl3'], 'luas4'=>$f['tgl4'], 'luas5'=>$f['tgl5'], 'luas6'=>$f['tgl6'], 'luas7'=>$f['tgl7'], 'luas8'=>$f['tgl8'],
'luas9'=>$f['tgl9'], 'luas10'=>$f['tgl10'], 'luas11'=>$f['tgl11'], 'luas12'=>$f['tgl12'], 'luas13'=>$f['tgl13'], 'luas14'=>$f['tgl14'], 'luas15'=>$f['tgl15'], 'luas16'=>$f['tgl16'], 
'luas17'=>$f['tgl17'], 'luas18'=>$f['tgl18'], 'luas19'=>$f['tgl19'], 'luas20'=>$f['tgl20'], 'luas21'=>$f['tgl21'], 'luas22'=>$f['tgl22'], 'luas23'=>$f['tgl23'], 'luas24'=>$f['tgl24'], 'luas25'=>$f['tgl25'], 'luas26'=>$f['tgl26'], 'luas27'=>$f['tgl27'], 'luas28'=>$f['tgl28'], 'luas29'=>$f['tgl29'], 'luas30'=>$f['tgl30'], 'luas31'=>$f['tgl31'],
'sum'=>$f['tgl1']+$f['tgl2']+$f['tgl3']+$f['tgl4']+$f['tgl5']+$f['tgl6']+$f['tgl7']+$f['tgl8']+$f['tgl9']+$f['tgl10']+$f['tgl11']+$f['tgl12']+$f['tgl13']+$f['tgl14']+$f['tgl15']+$f['tgl16']+$f['tgl17']+$f['tgl18']+$f['tgl19']+$f['tgl20']+$f['tgl21']+$f['tgl22']+$f['tgl23']+$f['tgl24']+$f['tgl25']+$f['tgl26']+$f['tgl27']+$f['tgl28']+$f['tgl29']+$f['tgl30']+$f['tgl31'] )); }
if($f['id_detail']=='PUSP'){
array_push($result_hari, array('estate'=>$f['estate'], 'kadvel'=>$f['kadvel'], 'blok'=>$f['blok'], 'tt'=>$f['tt'], 'luaspanen'=>$f['luaspn'],
'hari1'=>$f['tgl1'], 'hari2'=>$f['tgl2'], 'hari3'=>$f['tgl3'], 'hari4'=>$f['tgl4'], 'hari5'=>$f['tgl5'], 'hari6'=>$f['tgl6'], 'hari7'=>$f['tgl7'], 'hari8'=>$f['tgl8'], 'hari9'=>$f['tgl9'],
'hari10'=>$f['tgl10'], 'hari11'=>$f['tgl11'], 'hari12'=>$f['tgl12'], 'hari13'=>$f['tgl13'], 'hari14'=>$f['tgl14'], 'hari15'=>$f['tgl15'], 'hari16'=>$f['tgl16'], 'hari17'=>$f['tgl17'], 
'hari18'=>$f['tgl18'], 'hari19'=>$f['tgl19'], 'hari20'=>$f['tgl20'], 'hari21'=>$f['tgl21'], 'hari22'=>$f['tgl22'], 'hari23'=>$f['tgl23'], 'hari24'=>$f['tgl24'], 'hari25'=>$f['tgl25'],
'hari26'=>$f['tgl26'], 'hari27'=>$f['tgl27'], 'hari28'=>$f['tgl28'], 'hari29'=>$f['tgl29'], 'hari30'=>$f['tgl30'], 'hari31'=>$f['tgl31'],
'max'=> max($f['tgl1'],$f['tgl2'],$f['tgl3'],$f['tgl4'],$f['tgl5'],$f['tgl6'],$f['tgl7'],$f['tgl8'],$f['tgl9'],$f['tgl10'],$f['tgl11'],$f['tgl12'],$f['tgl13'],$f['tgl14'],$f['tgl15'],$f['tgl16'],$f['tgl17'],$f['tgl18'],$f['tgl19'],$f['tgl20'],$f['tgl21'],$f['tgl22'],$f['tgl23'],$f['tgl24'],$f['tgl25'],$f['tgl26'],$f['tgl27'],$f['tgl28'],$f['tgl29'],$f['tgl30'],$f['tgl31']) )); }
 }

//$rg2 = mysqli_query($conn, "SELECT * FROM db_pusingan_blok where tahun='2022' and periode='8' and ".$xsum." group by tahun,periode,estate,kadvel,id_detail ");	
//while ($f = mysqli_fetch_array($rg2)){ 
 
echo json_encode($result_luas).'<br>';
echo json_encode($result_hari).'<br>';


$uniques = array_unique($result_luas, 'kadvel');
echo json_encode($uniques);
//$positive = array_filter($numbers, function($number) {
//    return $number > 0;
//});



//$records = array(
//    array(
//        'id' => 2135,
//        'first_name' => 'John',
//        'last_name' => 'Doe',
//    ),
//    array(
//        'id' => 3245,
//        'first_name' => 'Sally',
//        'last_name' => 'Smith',
//    ),
//    array(
//        'id' => 5342,
//        'first_name' => 'Jane',
//        'last_name' => 'Jones',
//    ),
//    array(
//        'id' => 5623,
//        'first_name' => 'Peter',
//        'last_name' => 'Doe',
//    )
//);
 
//$first_names = array_column($records, 'first_name');
//print_r($first_names);

//$last_names = array_column($records, 'last_name', 'id');
//print_r($last_names);

//    $dataPoints = array(
//     array('x' => 2343, 'y' => 4322),
//      array('x' => 103, 'y' => 303 ),
//      array('x' => 2345,'y' => 2321 ),
//      array('x' => 310, 'y' => 2044 ),
//      array('x' => 173, 'y' => 793 ),
//      array('x' => 456, 'y' => 2675),
//      array('x' => 24, 'y' => 819 ));

//    $max_x = max_with_key($dataPoints, 'x');  //2343
//    $max_y = max_with_key($dataPoints, 'y');  //4322
//============================================================================================
//$merge =  array_merge ($result_luas, $result_hari);
//$sum_luas=0; foreach($result_luas as $key=>$sum) { $sum_luas += $sum['luas1']; }  

//$max_tgl = array(); 
//foreach ($result_hari as $key=>$max) {
//$nilMax = 0;
//for($n=1;$n<=31;$n++){ 	
//if($max['hari'.$n] > $nilMax) { $nilMax=$max['hari'.$n]; 
//array_push($max_tgl, array('kadvel'=>$max['kadvel'], array('tgl'=>$n, 'max_tgl'=>$nilMax) )); }
//}
//}

//echo json_encode($merge);
//foreach($max_tgl as $key=>$v){
//	echo $v['tgl'].' == '.$v['estate'].' == '.$v['kadvel'].' == '.$v['blok'].' == '.$v['tt'].' == '.$v['max_tgl'].'<br>';
//}


// echo 'nilai terbesar adalah '.$nilMax.'<br>';
//echo json_encode($result);

//$year = array (
//    "Television" => "3",
//        "phone"     => "4",
//            "personal computer"=> "5",
//                "printer"     => "5",
//                    "Television" => "13",
//                        "phone"     => "7",
//                            "personal computer"=> "4",
//                                "printer"     => "1"
//                                );
//$result2 = []; 
//foreach($year as $val)
//{
//    foreach($year as $k => $v) 
//    {   
//        $result2[$k][] = $v; 
//    }   
//}
//array_walk($result2, function(&$v){ $v = ['min' => min($v), 'max' => max($v) ]; });
//var_dump($result2);