<?php
//if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && ($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest')) {
    require_once "../conn.php";

    $query1 = mysqli_query($conn, " SELECT * FROM db_user_fuel
    WHERE spbu<>'-Pilih-' GROUP BY id_region, id_area, spbu ORDER BY id_region, id_area, spbu ");

    $rows = mysqli_num_rows($query1);
    if ($rows <> 0) {
        $response         = array();
        $response["data"] = array();
        $no = 0;
        while ($row = mysqli_fetch_assoc($query1)) { 
            $no++;       
        $data['no']     = $no;
        $data['region'] = $row["id_region2"];
        $data['area']   = $row["id_area"];
        $data['spbu']   = $row["spbu"];

        array_push($response["data"], $data);
        }

        echo json_encode($response);
    } else {
        $response         = array();
        $response["data"] = array();

        $data['no']     = "-";
        $data['region'] = "-";
        $data['area']   = "-";
        $data['spbu']   = "-";

        array_push($response["data"], $data);
        echo json_encode($response);
    }
//}
