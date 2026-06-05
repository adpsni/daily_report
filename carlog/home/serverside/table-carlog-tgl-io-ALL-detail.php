<?php include '../conn.php';
$traksi2 = $_POST['traksi'];
$no_io = $_POST['no_io'];
$tgl = date('Y-m-d', strtotime($_POST['mulai']));
$kelompok_unit = $_POST['kelompok_unit'];
if($kelompok_unit == 1){
    $dBase = 'db_carlog_driver';
    $in_array = "id, tgl, no_io, driver, keperluan, sat, estate, divisi, blok, output, konversi, jam_awal, jam_ahir, total_jam, hm_awal, hm_ahir, total_hm";
}else if($kelompok_unit == 2){
    $dBase = 'db_carlog_driver';
    $in_array = "id, tgl, no_io, driver, keperluan, sat, estate, divisi, blok, output, konversi, jam_awal, jam_ahir, total_jam, hm_awal, hm_ahir, total_hm";
}else if($kelompok_unit == 3){
    $dBase = 'db_carlog_alat_berat';
    $in_array = "id, tgl, no_io, driver, detail_keperluan as keperluan, sat, estate, divisi, blok, output, jam_awal, jam_ahir, total_jam, hm_awal, hm_ahir, total_hm";
}else if($kelompok_unit == 4){
    $dBase = 'db_carlog_mesin';
    $in_array = "id, tgl, no_io, driver, keperluan, sat, estate, divisi, blok, total_hm as output, jam_awal, jam_ahir, total_jam, hm_awal, hm_ahir, total_hm";
}

$query = mysqli_query($conn, "SELECT $in_array
    from $dBase where traksi='$_POST[traksi]' and no_io
    ='$no_io' and tgl='$tgl'
    order by hm_awal DESC
");

$arr_list_unit = array();
foreach($query as $key => $r){
    array_push($arr_list_unit, array(
        'id'        => $r['id'],
        'tgl'       => $r['tgl'],
        'no_io'     => $r['no_io'],
        'driver'    => $r['driver'],
        'keperluan' => $r['keperluan'],
        'sat'       => $r['sat'],
        'estate'    => $r['estate'],
        'divisi'    => $r['divisi'],
        'blok'      => $r['blok'],
        'output'    => $r['output'],
        'jam_awal'  => $r['jam_awal'],
        'jam_ahir'  => $r['jam_ahir'],
        'total_jam' => $r['total_jam'],
        'hm_awal'   => $r['hm_awal'],
        'hm_ahir'   => $r['hm_ahir'],
        'total_hm'  => $r['total_hm'],

    ));
}



if(mysqli_num_rows($query) <> 0){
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
        $jam_awal = ($r['jam_awal'] == 0) ? '': date('H:i', strtotime($r['jam_awal']));
        $jam_ahir = ($r['jam_ahir'] == 0) ? '': date('H:i', strtotime($r['jam_ahir']));
        $total_jam = ($r['total_jam'] == 0) ? '': date('H:i', strtotime($r['total_jam']));
        $hm_awal = ($r['hm_awal'] == 0) ? '': number_format($r['hm_awal'],0,',','.');
        $hm_ahir = ($r['hm_ahir'] == 0) ? '': number_format($r['hm_ahir'],0,',','.');
        $total_hm = ($r['total_hm'] == 0) ? '': number_format($r['total_hm'],0,',','.');
        $output = ($r['output'] == 0) ? '': number_format($r['output'],0,',','.');
        $divisi = ($r['divisi'] == '') ? $r['estate'] : $r['estate'].'/'.$r['divisi'];
        $blok = ($r['blok'] == '') ? $r['estate'].'/'.$r['divisi'] : $r['estate'].'/'.$r['divisi'].'/'.$r['blok'];

        $data['no']             = $no;
        $data['id_transaksi']   = $r['id'];
        $data['tgl']            = date('d-m-Y', strtotime($r['tgl']));
        $data['no_io']          = $r['no_io'];
        $data['driver']         = strtoupper($r['driver']);
        $data['keperluan']      = $r['keperluan'];
        $data['jam_awal']       = $jam_awal;
        $data['jam_ahir']       = $jam_ahir;
        $data['total_jam']      = $total_jam;
        $data['hm_awal']        = $hm_awal;
        $data['hm_ahir']        = $hm_ahir;
        $data['total_hm']       = $total_hm;
        $data['sat']            = $r['sat'];
        $data['output']         = $output;
        $data['lokasi']         = $blok;
        $data['border_top']     = $border_top;

        array_push($response["data"], $data);
    }
    echo json_encode($response);
}else{
    $response         = array();
    $response["data"] = array();
    $data['no']             = '-';
    $data['id_transaksi']   = '-';
    $data['tgl']            = '-';
    $data['no_io']          = '-';
    $data['driver']         = '-';
    $data['keperluan']      = '-';
    $data['jam_awal']       = '-';
    $data['jam_ahir']       = '-';
    $data['total_jam']      = '-';
    $data['hm_awal']        = '-';
    $data['hm_ahir']        = '-';
    $data['total_hm']       = '-';
    $data['sat']            = '-';
    $data['output']         = '-';
    $data['lokasi']         = '-';
    $data['border_top']     = '-';
    array_push($response["data"], $data);
    echo json_encode($response);
}
