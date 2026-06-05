<?php
require_once ('conn.php');
$result = mysqli_query($conn,"SELECT * FROM db_user order by last_login DESC");

if(mysqli_num_rows($result) <> 0){
    $response         = array();
    $response["data"] = array();
    $no = 0;
    foreach($result as $key1 => $row){   
        $no++;        
        $data['no']             = $no;
        $data['id']             = $row['ID'];
        $data['user']           = $row['user'];
        $data['pass']           = $row['pass'];
        $data['fullname']       = $row['fullname'];
        $data['pengguna']       = $row['pengguna'];
        $data['jabatan']        = $row['jabatan'];
        $data['email']          = $row['email'];
        $data['level_akses']    = $row['level_akses'];
        $data['role']           = $row['role'];
        $data['last_login']     = date('d-m-Y',strtotime($row['last_login'])).' | '.substr($row['last_login'],11,8);
        $data['view_by']        = $row['view_by'];
        $data['view_ip']        = $row['view_ip'];
        $data['resolusi']       = $row['resolusi'];
        array_push($response["data"], $data);
    }
    echo json_encode($response);
}else{
    $response         = array();
    $response["data"] = array();
    $data['no']             = "-";
    $data['id']             = "-";
    $data['user']           = "-";
    $data['pass']           = "-";
    $data['fullname']       = "-";
    $data['pengguna']       = "-";
    $data['jabatan']        = "-";
    $data['email']          = "-";
    $data['level_akses']    = "-";
    $data['role']           = "-";
    $data['last_login']     = "-";
    $data['view_by']        = "-";
    $data['view_ip']        = "-";
    $data['resolusi']       = "-";
    array_push($response["data"], $data);
    echo json_encode($response); 
}

?>