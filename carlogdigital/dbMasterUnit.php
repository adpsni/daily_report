<?php
require_once('koneksi.php');

    $viewSQL =  "SELECT * FROM db_unit";
    $rs_view = mysqli_query($koneksi, $viewSQL) or die(mysqli_error($koneksi));
    $row_rs_view = mysqli_fetch_assoc($rs_view);
    $total_rs_view = mysqli_num_rows($rs_view);

    if ($total_rs_view) {
        $response['kode'] = 1;
        
        $response['data'] = array();
        foreach ($rs_view as $row_rs_view) {
            $data['CODE_UNIT'] = $row_rs_view['CODE_UNIT'];
            $data['DESCRIPTION'] = $row_rs_view['DESCRIPTION']; //substr($row_rs_view['DESCRIPTION'],0,4);
			$data['CODE_GROUP'] = $row_rs_view['CODE_GROUP'];
            $data['DESCRIPTION_REGION'] = $row_rs_view['DESCRIPTION_REGION'];
			$data['CODE_AREA'] = str_replace('AR', 'Area ', $row_rs_view['CODE_AREA']);

            array_push($response['data'], $data);
      
        }

    } else {
        $response['kode'] = 0;
    }

    echo json_encode($response);
    mysqli_close($koneksi);