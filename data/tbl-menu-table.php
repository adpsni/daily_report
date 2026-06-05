<?php
require_once ('conn.php');
$result = mysqli_query($conn,"SELECT * FROM db_menu order by sub1, order1 ");

if(mysqli_num_rows($result) <> 0){
    $response         = array();
    $response["data"] = array();
    $no = 0;
    foreach($result as $key1 => $row){   
        $no++;        
        $data['no']             = $no;
        $data['sub1']           = $row['sub1'];
        $data['order1']         = $row['order1'];
        $data['group1']         = $row['group1'];
        $data['order2']         = $row['order2'];
        $data['group2']         = $row['group2'];
        $data['group3']         = $row['group3'];
        $data['file_link']      = $row['file_link'];
        $data['head']           = $row['head'];
        $data['status']         = $row['status'];
        $data['status_module']  = $row['status_module'];
        $data['Administrator']  = $row['Administrator'];
        $data['Khusus']         = $row['Khusus'];
        $data['General']        = $row['General'];
        $data['Admin_Upload']   = $row['Admin_Upload'];
        array_push($response["data"], $data);
    }
    echo json_encode($response);
}else{
    $response         = array();
    $response["data"] = array();
    $data['no']             = "-";
    $data['sub1']           = "-";
    $data['order1']         = "-";
    $data['group1']         = "-";
    $data['order2']         = "-";
    $data['group2']         = "-";
    $data['group3']         = "-";
    $data['file_link']      = "-";
    $data['head']           = "-";
    $data['status']         = "-";
    $data['status_module']  = "-";
    $data['Administrator']  = "-";
    $data['Khusus']         = "-";
    $data['General']        = "-";
    $data['Admin_Upload']   = "-";
    array_push($response["data"], $data);
    echo json_encode($response); 
}

?>