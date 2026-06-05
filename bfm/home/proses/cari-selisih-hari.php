<?php include '../conn.php';
if($_GET['tgl_lalu'] != '' || $_GET['tgl_input'] != ''){
    $date1  =   date('Y-m-d', strtotime($_GET['tgl_lalu']));
    $date2  =   date('Y-m-d', strtotime($_GET['tgl_input']));
    $datetime1 = new DateTime($date1);
    $datetime2 = new DateTime($date2);
    $difference = $datetime1->diff($datetime2);
    if($date1 > $date2){
        $min = '-';
    }else{
        $min ='';
    }
    echo $min.$difference->d;
}else{
    echo '';
}
?>