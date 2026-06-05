<?php
// error_reporting(E_ALL ^ E_NOTICE);
// ini_set('display_errors', 'Off');
date_default_timezone_set('Asia/Jakarta');

$conn = mysqli_connect('localhost', 'root', '', 'doc_dashboard');
if (mysqli_connect_errno()) {
    echo 'Gagal melakukan koneksi ke Database : ' . mysqli_connect_error();
}

$db_hasil = mysqli_query($conn, 'SELECT * from db_region');
$mulai = date('Y-m-d', strtotime($_GET['mulai']));
$sampai = date('Y-m-d', strtotime($_GET['sampai']));
$period = new DatePeriod(new DateTime($mulai), new DateInterval('P1D'), new DateTime($sampai.'+1 day'));
$mill_load = mysqli_query($conn, "SELECT nama_region FROM db_region WHERE rank='MILL' order by nama_region  ");
foreach ($period as $date) {            
    $tanggal = $date->format("Y-m-d");
    foreach ($mill_load as $key => $vm) {
        $per_mill = $vm['nama_region'];
        $api_bearer = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MzcyNzY1NjIsImlzcyI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSIsImF1ZCI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSJ9.oPGZ5GIaWbS4UY01lA5lcbkSS2ZDPyma91U6SXQbfvA';
        $mh_btec = curl_multi_init();
        $headers = array('Authorization: Bearer ' . $GLOBALS['api_bearer']);
        $btec = curl_init();
        curl_setopt($btec, CURLOPT_URL, 'http://btec.bumitama.com:5005/api/getdailyreport/internal/' . $tanggal . '/' . $per_mill);
        curl_setopt($btec, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($btec, CURLOPT_HTTPHEADER, $headers);
        curl_multi_add_handle($mh_btec, $btec);
        $running = null;
        do {
            curl_multi_exec($mh_btec, $running);
        } while ($running > 0);
        $result_btec = json_decode(curl_multi_getcontent($btec), true);
        mysqli_query($conn, "DELETE FROM db_produksi_btec where mill='$per_mill' and left(dateout,10)='$tanggal' ");
        $udt = 0;
        foreach ($result_btec as $key => $v0) {
            $udt++;
            $percent = intval($udt / count($result_btec) * 100);

            $ticketnO2 = $v0['ticketnO2'];
            if (strlen($v0['unitcode']) == 4 and substr($v0['dateout'], 0, 10) == $tanggal) {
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
                 // MISBAH UPDATE
                if (substr($v0['vehnocode'], 0, 2) == 'DT' || substr($v0['vehnocode'], 4, 2) == 'DT' || substr($v0['vehnocode'], 0, 2) == 'LT') {
                    $int_ext = 'I';
                } else {
                    $int_ext = 'E';
                }
                $weI1ST = ($v0['weI1ST'] / 1000);
                $weI2ND = ($v0['weI2ND'] / 1000);
                $netto = ($v0['netto'] / 1000);
                $last_update = date('Y-m-d H:i:s');
                mysqli_query($conn, "INSERT INTO db_produksi_btec set
                        ticket='$v0[ticketnO2]',
                        nospb='$v0[spbno]',
                        transaksi='$tanggal',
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
                        last_update='$last_update'
                        ");
            }
        }
        curl_multi_close($mh_btec);
    }
}
//=======================================================    
foreach ($period as $date) {
    //$tanggal = $date->format("Y-m-d");
    $loop = (int)$date->format("d");
    $bln1 = (int)$date->format("m");
    $thn1 = (int)$date->format("Y");
    $tgl_update = 'tgl' . $loop;
    $est_prd = array();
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
}