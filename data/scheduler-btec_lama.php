<?php
error_reporting(E_ALL ^ E_NOTICE);
ini_set('display_errors', 'Off');
date_default_timezone_set('Asia/Jakarta');

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'doc_dashboard';
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (mysqli_connect_errno()) {
    echo 'Gagal melakukan koneksi ke Database : ' . mysqli_connect_error();
}

$time_sekarang = date('Y-m-d');
$y1 = date('Y-m-d', strtotime($time_sekarang));
$y2 = date('Y-m-d', strtotime($time_sekarang . ' - 1 days'));
$y3 = date('Y-m-d', strtotime($time_sekarang . ' - 2 days'));
$dtgl = array($y1, $y2, $y3);
$db_hasil = mysqli_query($conn, 'select * from db_region');
//$cari = mysqli_query($conn, 'SELECT * FROM db_produksi_btec');
$per_mill = array();
$mill_load = mysqli_query($conn, "SELECT nama_region FROM db_region WHERE rank='MILL' order by nama_region  ");

$start = microtime(true);
foreach ($dtgl as $key => $date_loop) {
    //==================================================================
    $data_btec = [];
    foreach ($mill_load as $key => $val) {
        $print_mill = $val['nama_region'];

        $api_bearer = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MzcyNzY1NjIsImlzcyI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSIsImF1ZCI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSJ9.oPGZ5GIaWbS4UY01lA5lcbkSS2ZDPyma91U6SXQbfvA';
        $mh_btec = curl_multi_init();
        $headers = array('Authorization: Bearer ' . $GLOBALS['api_bearer']);
        $btec = curl_init();
        curl_setopt($btec, CURLOPT_URL, 'http://btec.bumitama.com:5005/api/getdailyreport/internal/' . $date_loop . '/' . $print_mill);
        curl_setopt($btec, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($btec, CURLOPT_HTTPHEADER, $headers);
        curl_multi_add_handle($mh_btec, $btec);
        //}

        $running = null;
        do {
            curl_multi_exec($mh_btec, $running);
        } while ($running > 0);
        $result_btec = json_decode(curl_multi_getcontent($btec), true);

        $udt = 0;
        foreach ($result_btec as $key => $v0) {
            $ticketnO2 = $v0['ticketnO2'];
            $udt++;
            if (strlen($v0['unitcode']) == 4 and substr($v0['dateout'], 0, 10) == $date_loop) {
                $tgl_btec = substr($v0['dateout'], 0, 10);
                $div_btec = $v0['unitcode'] . $v0['divcode'];
                $div_data = substr($div_btec, 0, 4) . substr($div_btec, 5, 1);
                $do = date('H', strtotime($v0['dateout']));
                if ($do >= 0 and $do < 2) {
                    $jam = 2;
                } elseif ($do >= 2 and $do < 4) {
                    $jam = 4;
                } elseif ($do >= 4 and $do < 6) {
                    $jam = 6;
                } elseif ($do >= 6 and $do < 8) {
                    $jam = 8;
                } elseif ($do >= 8 and $do < 10) {
                    $jam = 10;
                } elseif ($do >= 10 and $do < 12) {
                    $jam = 12;
                } elseif ($do >= 12 and $do < 14) {
                    $jam = 14;
                } elseif ($do >= 14 and $do < 16) {
                    $jam = 16;
                } elseif ($do >= 16 and $do < 18) {
                    $jam = 18;
                } elseif ($do >= 18 and $do < 20) {
                    $jam = 20;
                } elseif ($do >= 20 and $do < 22) {
                    $jam = 22;
                } elseif ($do >= 22 and $do < 24) {
                    $jam = 24;
                }

                foreach ($db_hasil as $row_hsl) {
                    if ($row_hsl['nama_region'] == $div_data) {
                        $id_area = $row_hsl['ar'];
                        $id_region = $row_hsl['rg'];
                        $id_lokasi = $row_hsl['lokasi'];
                        $status = $row_hsl['reg'];
                        $traksi_est = $row_hsl['traksi'];
                    }
                }

                if (substr($v0['vehnocode'], 0, 2) == 'DT') {
                    $int_ext = 'I';
                } else {
                    $int_ext = 'E';
                }

                var_dump('Get : ' . $udt . ' to ' . count($result_btec) . ' => ' . $date_loop . ' | ' . $v0['millcode'] . ' => ' . $v0['ticketnO2'] . ' => ' . $v0['dateout']);
                $weI1ST = ($v0['weI1ST'] / 1000);
                $weI2ND = ($v0['weI2ND'] / 1000);
                $netto = ($v0['netto'] / 1000);
                $last_update = date('Y-m-d H:i:s');
                mysqli_query($conn, "INSERT INTO db_produksi_btec set
                        ticket='$v0[ticketnO2]',
                        nospb='$v0[spbno]',
                        transaksi='$date_loop',
                        datein='$v0[datein]',
                        dateout='$v0[dateout]',
                        mill='$v0[millcode]',
                        traksi='$traksi_est',
                        estate='$div_data',
                        status='$status',
                        id_area='$id_area',
                        id_region='$id_region',
                        id_lokasi='$id_lokasi',
                        kendaraan='$v0[vehnocode]',
                        driver='$v0[driver]',
                        jjg='$v0[jmlhjjg]',
                        wei1st='$weI1ST',
                        wei2nd='$weI2ND',
                        netto='$netto',
                        int_ext='$int_ext',
                        jam='$jam',
                        status_wb='$v0[status]',
                        last_update='$last_update'
                        ON DUPLICATE KEY UPDATE
                            transaksi='$date_loop',
                            datein='$v0[datein]',
                            dateout='$v0[dateout]',
                            traksi='$traksi_est',
                            estate='$div_data',
                            status='$status',
                            id_area='$id_area',
                            id_region='$id_region',
                            id_lokasi='$id_lokasi',
                            kendaraan='$v0[vehnocode]',
                            driver='$v0[driver]',
                            jjg='$v0[jmlhjjg]',
                            wei1st='$weI1ST',
                            wei2nd='$weI2ND',
                            netto='$netto',
                            int_ext='$int_ext',
                            jam='$jam',
                            status_wb='$v0[status]',
                            last_update='$last_update'

                        ");
            }
        }
        curl_multi_close($mh_btec);
    }
}

//PROSES KE DATABASE PRODUSKI HARIAN
foreach ($dtgl as $key => $y) {
    $loop = (int)date('d', strtotime($y));
    $bln1 = (int)date('m', strtotime($y));
    $thn1 = (int)date('Y', strtotime($y));
    // if (substr(substr($y, 8, 2), 0, 1) == 0) {
    //     $loop = substr(substr($y, 8, 2), 1);
    // } else {
    //     $loop = substr($y, 8, 2);
    // }
    // if (substr(substr($y, 5, 2), 0, 1) == 0) {
    //     $bln1 = substr(substr($y, 5, 2), 1);
    // } else {
    //     $bln1 = substr($y, 5, 2);
    // }
    //$thn1 = substr($y, 0, 4);
    $tgl_update = 'tgl' . $loop;

    $est_prd = array();
    $total_tonase = 0;
    $db_produksi = mysqli_query($conn, "select estate,sum(netto) as netto, sum(jjg) as janjang from db_produksi_btec where
                                year(dateout)='$thn1' and month(dateout)='$bln1' and day(dateout)='$loop' group by estate ");
    while ($row_prd = mysqli_fetch_array($db_produksi)) {
        array_push($est_prd, array('v' => $row_prd['estate'], 'n' => $row_prd['netto'], 'j' => $row_prd['janjang']));
    }
    foreach ($est_prd as $key => $v2) {
        $bt_estate = $v2['v'];
        $bt_netto = $v2['n'];
        $bt_jjg = $v2['j'];

        foreach ($db_hasil as $row_hsl) {
            if ($row_hsl['nama_region'] == $bt_estate) {
                $id_area = $row_hsl['ar'];
                $id_region = $row_hsl['rg'];
                $id_lokasi = $row_hsl['lokasi'];
                $status = $row_hsl['reg'];
            }
        }

        $cek = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where
        tahun='$thn1' and periode='$bln1' and estate='$bt_estate' and ket='Aktual' and id_detail='PRDT' ");
        $total_tonase += $bt_netto;
        $print_total = number_format($total_tonase, 0);

            mysqli_query($conn, "INSERT INTO db_produksi_aktual_harian set
                tahun='$thn1',
                periode='$bln1',
                estate='$bt_estate',
                id_area='$id_area',
                id_region='$id_region',
                id_lokasi='$id_lokasi',
                ket='Aktual',
                id_detail='PRDT',
                detail='Produksi (Ton)',
                status='$status',
                " . $tgl_update . "='$bt_netto'
                ON DUPLICATE KEY UPDATE
                id_area='$id_area',
                id_region='$id_region',
                id_lokasi='$id_lokasi',
                detail='Produksi (Ton)',
                status='$status',
                " . $tgl_update . "='$bt_netto'
            ");

            mysqli_query($conn, "INSERT INTO db_produksi_aktual_harian set
                tahun='$thn1',
                periode='$bln1',
                estate='$bt_estate',
                id_area='$id_area',
                id_region='$id_region',
                id_lokasi='$id_lokasi',
                ket='Aktual',
                id_detail='PRDJ',
                detail='Produksi (Janjang)',
                status='$status',
                " . $tgl_update . "='$bt_jjg'
                ON DUPLICATE KEY UPDATE
                id_area='$id_area',
                id_region='$id_region',
                id_lokasi='$id_lokasi',
                detail='Produksi (Janjang)',
                status='$status',
                " . $tgl_update . "='$bt_jjg'
            ");

    }
    var_dump('To Database : ' . $tgl_update);
}

var_dump('Selesai...');
