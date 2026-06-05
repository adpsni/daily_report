<?php include '../conn.php';
$traksi2 = $_POST['traksi'];
$tgl = date('Y-m-d', strtotime($_POST['mulai']));
$kelompok_unit = $_POST['kelompok_unit'];
if($kelompok_unit == 1){
    $dBase = 'db_carlog_driver';
    $in_array = ['DT', 'LT'];
}else if($kelompok_unit == 2){
    $dBase = 'db_carlog_driver';
    $in_array = ['PU', 'JP', 'SV', 'PL', 'AM', 'BS', 'MB', 'SB', 'TR', 'TT', 'BX'];
}else if($kelompok_unit == 3){
    $dBase = 'db_carlog_alat_berat';
    $in_array = ['BD', 'BL', 'CM', 'EX', 'FL', 'FT', 'GD', 'KM', 'WA', 'WN'];
}else if($kelompok_unit == 4){
    $dBase = 'db_carlog_mesin';
    $in_array = ['GS', 'PP'];
}

$arr_unit = "'" . implode("','", $in_array) . "'";
$mulai = date('Y-m-d', strtotime($_POST['mulai']));
$list_unit = mysqli_query($conn, "SELECT 
    a.no_io,
    a.alokasi,
    a.no_polisi,
    a.kode,
    b.kelompok
    from db_nama_kendaraan a
    left join db_kelompok_kendaraan b on a.kode=b.kode
    where a.traksi='$_POST[traksi]' and a.status_no_io='1' and a.kode in ($arr_unit) 
    order by b.ord2, a.no_io
");

$arr_list_unit = array();
foreach($list_unit as $key => $r){
    array_push($arr_list_unit, array(
        'no_io'     => $r['no_io'],
        'alokasi'   => $r['alokasi'],
        'no_polisi' => $r['no_polisi'],
        'kode'      => $r['kode'],
        'kelompok'  => $r['kelompok'],
    ));
}
$io_driver = mysqli_query($conn, "SELECT no_io, driver
    from $dBase where traksi='$_POST[traksi]' and tgl='$tgl'
    group by no_io, driver order by no_io
");
$io_hm_awal = mysqli_query($conn, "SELECT no_io, hm_awal
    from $dBase where traksi='$_POST[traksi]' and tgl='$tgl'
    group by no_io order by no_io
");
$io_hm_ahir = mysqli_query($conn, "SELECT no_io, hm_ahir
    from $dBase where traksi='$_POST[traksi]' and tgl='$tgl'
    group by no_io order by no_io
");


if(mysqli_num_rows($list_unit) <> 0){
    $response         = array();
    $response["data"] = array();
    $no = 0;
    foreach($arr_list_unit as $key => $r){
        $no++;
        if (@$arr_list_unit[$key-1]['kode'] != $r['kode']) {
            $border_top = '1px solid  #111';
        }else{
            $border_top = '';
        }
        $driver = array() ;
        $hm_awal = $hm_ahir = $total_hm = 0;
        foreach($io_hm_awal as $key1 => $r1){
            if($r1['no_io'] == $r['no_io']){
                $hm_awal += $r1['hm_awal'];
            }
        }
        foreach($io_hm_ahir as $key1 => $r1){
            if($r1['no_io'] == $r['no_io']){
                $hm_ahir += $r1['hm_ahir'];
            }
        }
        $total_hm = $hm_ahir-$hm_awal;
        foreach($io_driver as $key1 => $r1){
            if($r1['no_io'] == $r['no_io']){
                $driver[] = $r1['driver'];
            }
        }
        $driver_hasil = json_encode($driver);
        $driver_show = str_replace('[', '', str_replace(']', '', str_replace('"', '', str_replace(',', ', ', $driver_hasil))));
        $hm_awal = ($hm_awal == 0) ? '': number_format($hm_awal,0,',','.');
        $hm_ahir = ($hm_ahir == 0) ? '': number_format($hm_ahir,0,',','.');
        $total_hm = ($total_hm == 0) ? '': number_format($total_hm,0,',','.');

        $data['no']             = $no;
        $data['no_io']          = $r['no_io'];
        $data['driver']         = strtoupper($driver_show);
        $data['hm_awal']        = $hm_awal;
        $data['hm_ahir']        = $hm_ahir;
        $data['total_hm']       = $total_hm;
        $data['border_top']     = $border_top;

        array_push($response["data"], $data);
    }
    echo json_encode($response);
}else{
    $response         = array();
    $response["data"] = array();
    $data['no']             = '-';
    $data['no_io']          = '-';
    $data['driver']         = '-';
    $data['hm_awal']        = '-';
    $data['hm_ahir']        = '-';
    $data['total_hm']       = '-';
    $data['border_top']     = '-';
    array_push($response["data"], $data);
    echo json_encode($response);
}
