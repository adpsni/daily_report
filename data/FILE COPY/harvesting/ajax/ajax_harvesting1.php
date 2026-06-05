<?php
include '../../conn.php';
include '../../fungsi_new.php';
$time_sekarang = time();
if ($user_name == 'Administrator' or $user_name == 'Admin') {
    $balik = 'BGA';
} elseif (substr($user_name, 0, 3) == 'REG' or substr($user_name, 0, 3) == 'Are' or substr($user_name, 0, 3) == 'KAL' or substr($user_name, 0, 3) == 'RIA') {
    $balik = $user_name;
} else {
    $balik = '';
}
if (!isset($_GET['pu']) || $_GET['pu'] == '') {
    $pu = $balik;
} else {
    $pu = $_GET['pu'];
}
if (isset($_GET['ket']) == '') {
    $ket = ['produksi', 'tbl_pn_luaspanen', 'tbl_pn_hancak', 'tbl_pn_pus', 'tbl_pn_restankbn', 'tbl_pn_tkpanen', 'tbl_pn_putpanen', 'tbl_pn_hkepanen'];
} else {
    $ket = $_GET['ket'];
}

$pu0 = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE (nama_provinsi='$pu' or class='$pu' or nama_region='$pu' or nama_unit='$pu') AND kelompok='Estate'");
if (mysqli_num_rows($pu0) == 0) {
    $pu = 'BGA';
} else {
    $pu = $pu;
}

if (!isset($_GET['pi']) || $_GET['pi'] == '') {
    $pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
    $pi = $_GET['pi'];
}
if (!isset($_GET['pl']) || $_GET['pl'] == '') {
    $pl = date("d-m-Y", strtotime("-2 days", $time_sekarang));
} else {
    $pl = $_GET['pl'];
}

$w0 = substr($pi, 0, 2);
$w1 = substr($pl, 0, 2);
$xb0 = substr($pi, 3, 2);
$xb1 = substr($pl, 3, 2);
$thn1 = substr($pi, 6, 4);
$thkt = substr($pl, 6, 4);
if (substr($w0, 0, 1) == 0) {
    $ptg1 = 'tgl' . substr($w0, 1);
} else {
    $ptg1 = 'tgl' . $w0;
}
if (substr($w1, 0, 1) == 0) {
    $ptg2 = 'tgl' . substr($w1, 1);
} else {
    $ptg2 = 'tgl' . $w1;
}
if (substr($xb0, 0, 1) == 0) {
    $bln1 = substr($xb0, 1);
} else {
    $bln1 = $xb0;
}
if (substr($xb1, 0, 1) == 0) {
    $blkt = substr($xb1, 1);
} else {
    $blkt = $xb1;
}
$bln = date('m', strtotime('-1 month', strtotime($pi)));
if (substr($bln, 0, 1) == 0) {
    $bln2 = substr($bln, 1);
} else {
    $bln2 = $bln;
}
$thn2 = date('Y', strtotime('-1 year', strtotime($pi)));

$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);
$bi0 = 'b' . $bln1;
if ($bln1 == '1') {
    $bg1 = 'b1';
    $bg2 = 'b2';
    $bg3 = 'b3';
    $bg4 = 'b4';
    $bg5 = 'b5';
} elseif ($bln1 == '2') {
    $bg1 = 'b1';
    $bg2 = 'b2';
    $bg3 = 'b3';
    $bg4 = 'b4';
    $bg5 = 'b5';
} elseif ($bln1 == '3') {
    $bg1 = 'b1';
    $bg2 = 'b2';
    $bg3 = 'b3';
    $bg4 = 'b4';
    $bg5 = 'b5';
} elseif ($bln1 == '4') {
    $bg1 = 'b1';
    $bg2 = 'b2';
    $bg3 = 'b3';
    $bg4 = 'b4';
    $bg5 = 'b5';
} elseif ($bln1 == '5') {
    $bg1 = 'b1';
    $bg2 = 'b2';
    $bg3 = 'b3';
    $bg4 = 'b4';
    $bg5 = 'b5';
} elseif ($bln1 == '6') {
    $bg1 = 'b1';
    $bg2 = 'b2';
    $bg3 = 'b3';
    $bg4 = 'b4';
    $bg5 = 'b5';
} elseif ($bln1 == '7') {
    $bg1 = 'b2';
    $bg2 = 'b3';
    $bg3 = 'b4';
    $bg4 = 'b5';
    $bg5 = 'b6';
} elseif ($bln1 == '8') {
    $bg1 = 'b3';
    $bg2 = 'b4';
    $bg3 = 'b5';
    $bg4 = 'b6';
    $bg5 = 'b7';
} elseif ($bln1 == '9') {
    $bg1 = 'b4';
    $bg2 = 'b5';
    $bg3 = 'b6';
    $bg4 = 'b7';
    $bg5 = 'b8';
} elseif ($bln1 == '10') {
    $bg1 = 'b5';
    $bg2 = 'b6';
    $bg3 = 'b7';
    $bg4 = 'b8';
    $bg5 = 'b9';
} elseif ($bln1 == '11') {
    $bg1 = 'b6';
    $bg2 = 'b7';
    $bg3 = 'b8';
    $bg4 = 'b9';
    $bg5 = 'b10';
} elseif ($bln1 == '12') {
    $bg1 = 'b7';
    $bg2 = 'b8';
    $bg3 = 'b9';
    $bg4 = 'b10';
    $bg5 = 'b11';
}
$bb = array('JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGT', 'SEP', 'OKT', 'NOV', 'DES');
$htmlContent = '';
$htmlContent = '<div class="table-responsive content-table">
    <table id="example" class="table-hover table-bordered" width="100%">
        <thead class="bg-primary">
            <tr class="text-white" style="border: 1px solid black">
                <th class="unit text-white bg-primary" style="vertical-align: middle; text-align: center" rowspan="2">UNIT</th>
                <th class="ket text-white bg-primary" style="vertical-align: middle; text-align: center" rowspan="2">KETERANGAN</th>
                <th class="sat text-white bg-primary" style="vertical-align: middle; text-align: center" rowspan="2">Satuan</th>
                <th class="text-white bg-primary" style="vertical-align: middle; text-align: center" rowspan="2">Target<br>Harian</th>
                <th style="vertical-align: middle; text-align: center" colspan="5">HISTORIS BULANAN</th>
                <th style="vertical-align: middle; text-align: center" colspan="12">Historis Per Tanggal Bulan ini</th>
                <th style="vertical-align: middle; text-align: center" colspan="2">REKAP</th>
            </tr>
            <tr class="text-white" style="border: 1px solid black">
                <th class="text-white bg-primary" style="vertical-align: middle; text-align: center">' . $bb[str_replace('b', '', $bg1) - 1] . '</th>
                <th class="text-white bg-primary" style="vertical-align: middle; text-align: center">' . $bb[str_replace('b', '', $bg2) - 1] . '</th>
                <th style="vertical-align: middle; text-align: center">' . $bb[str_replace('b', '', $bg3) - 1] . '</th>
                <th style="vertical-align: middle; text-align: center">' . $bb[str_replace('b', '', $bg4) - 1] . '</th>
                <th style="vertical-align: middle; text-align: center">' . $bb[str_replace('b', '', $bg5) - 1] . '</th>';

// Loop to generate dynamic date headers
if ($w0 <= 10) {
    $wa = 1;
    $wb = 10;
} else {
    $wa = $w0 - 9;
    $wb = $w0;
}
for ($ms = $wa; $ms <= $wb; $ms++) {
    $hari = $thn1 . '-' . $bln1 . '-' . $ms;
    $fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");
    while ($fr = mysqli_fetch_array($fr0)) {
        $ml = $fr['ket'];
    }
    if ($ml == 'M' || $ml == 'L') {
        $tm = '#F00';
        $tm2 = '#FFF';
    } else {
        $tm = '#FFF';
        $tm2 = '#FFF';
    }
    $htmlContent .= '<th class="bg-primary" style="vertical-align: middle; color: ' . $tm . '; background: ' . $tm2 . '; text-align: center">' . hari($hari) . '<br><strong>' . $ms . '</strong></th>';
}

$htmlContent .= '<th style="vertical-align: middle; text-align: center">Var</th>
                <th style="vertical-align: middle; text-align: center">Hi-HL</th>
                <th style="vertical-align: middle; text-align: center">sdHi</th>
                <th style="vertical-align: middle; text-align: center">sdBi</th>
            </tr>
        </thead>
        <tbody id="table-body">';

$tahun_sekarang = date('Y');
$data_reg = get_estate($pu);
$rg = $data_reg['data_region'];
$where = $data_reg['where'];
$field = field('Estate');
$field_harian = $field['hari'];
$field_bulanan = $field['bulan'];

$fr2 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1'");
$hm = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1'");
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and ket = ''");

$Fatil = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail IN ('LSPN','HTKS','PUS9','RSTN','TKPN','HKPN') AND $where");

$Fatil2 = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket in ('Aktual','Target') and b.id_detail in ('LTGP','MHCK','TOUP') AND $where");

$t1 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail in ('LSPN','HTKS','PUS9','RSTN','TKPN','HKPN') AND $where");

$t2 = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail in ('LSPN','HTKS','PUS9','RSTN','TKPN','HKPN') AND $where");

$Fatilput = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail in ('AKBK','ABDB','ABTD') AND $where");

$tput = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail in ('TKPN','TKPS') AND $where");


$Fatila = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

$Fatilb = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen_bln b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Aktual' and b.id_detail='HKPN' AND $where");

$ta = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_aktual_harian b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' and b.ket='Aktual' and b.id_detail='PRDT' AND $where");

$tb = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_panen b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.periode='$bln1' and b.ket='Aktual' and b.id_detail='TKPN' AND $where");

$prod = mysqli_query($conn, "SELECT $field_bulanan FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_budget_bulanan b ON b.estate = a.nama_unit WHERE a.kelompok='Divisi' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' and b.ket='Budget' and b.id_detail='PRDT' AND $where");


$dataket = [];
foreach ($ket as $kunci => $rn) {
    // var_dump($rn);

    if ($rn == 'produksi') {
        array_push($dataket, ['ket' => 'Produksi', 'satuan' => 'Ton']);
    } elseif ($rn == 'tbl_pn_luaspanen') {
        array_push($dataket, ['ket' => 'Luas dipanen', 'id' => 'LSPN', 'satuan' => 'Ha']);
    } elseif ($rn == 'tbl_pn_hancak') {
        array_push($dataket, ['ket' => 'Hancak tdk Tuntas', 'id' => 'HTKS', 'satuan' => 'Ha']);
    } elseif ($rn == 'tbl_pn_pus') {
        array_push($dataket, ['ket' => 'Pus. Panen > 9 Hari', 'id' => 'PUS9', 'satuan' => 'Ha']);
    } elseif ($rn == 'tbl_pn_restankbn') {
        array_push($dataket, ['ket' => 'Restan Kebun', 'id' => 'RSTN', 'satuan' => 'Ton']);
    } elseif ($rn == 'tbl_pn_tkpanen') {
        array_push($dataket, ['ket' => 'TK Panen Inti', 'id' => 'TKPN', 'satuan' => 'TK']);
    } elseif ($rn == 'tbl_pn_putpanen') {
        array_push($dataket, ['ket' => 'Output Panen', 'id' => 'HKPN', 'satuan' => 'Ton/TK']);
    } elseif ($rn == 'tbl_pn_hkepanen') {
        array_push($dataket, ['ket' => '% HKE Pemanen', 'id' => 'AKBK', 'ABDB', 'ABTD', 'TKPN', 'TKPS', 'satuan' => '%']);
    }
}
$data = [];
// NAMA REGION
foreach ($rg as $key => $tp) {
    $data[$key] = ['nama_region' => $tp['nama_region']];
    $region = $tp['nama_region'];
    $no++;
    foreach ($dataket as $k => $fn2) {
        $data[$key]['data_ket'][$k] = ['ket' => $fn2['ket'], 'satuan' => $fn2['satuan']];
        if ($fn2['ket'] != 'Output Panen' && $fn2['ket'] != '% HKE Pemanen' && $fn2['ket'] != 'Produksi') {
            $lsp = 0;
            $tkp = 0;
            $op = 0;
            $hke = 93;
            $leng = $Fatil2->num_rows - 1;
            foreach ($Fatil2 as $L => $val) {
                // 'LTGP','MHCK'
                if ($region == 'BGA' && $val['id_detail'] == 'LTGP' && $val['ket'] == 'Aktual' && $val['id_lokasi'] != '') {
                    $lsp += (float)$val[$bi0];
                } elseif ($val['id_lokasi'] == $region && $val['id_detail'] == 'LTGP' && $val['ket'] == 'Aktual') {
                    $lsp += (float)$val[$bi0];
                } elseif ($val['class'] == $region && $val['id_detail'] == 'LTGP' && $val['ket'] == 'Aktual') {
                    $lsp += (float)$val[$bi0];
                } elseif ($val['id_region'] == $region && $val['id_detail'] == 'LTGP' && $val['ket'] == 'Aktual') {
                    $lsp += (float)$val[$bi0];
                } elseif ($val['id_area'] == $region && $val['id_detail'] == 'LTGP' && $val['ket'] == 'Aktual') {
                    $lsp += (float)$val[$bi0];
                } elseif (substr($val['estate'], 0, 4) == $region && $val['id_detail'] == 'LTGP' && $val['ket'] == 'Aktual') {
                    $lsp += (float)$val[$bi0];
                } elseif ($val['estate'] == $region && $val['id_detail'] == 'LTGP' && $val['ket'] == 'Aktual') {
                    $lsp += (float)$val[$bi0];
                }

                if ($region == 'BGA' && $val['id_detail'] == 'MHCK' && $val['ket'] == 'Aktual' && $val['id_lokasi'] != '') {
                    $tkp += (float)$val[$bi0];
                } elseif ($val['id_lokasi'] == $region && $val['id_detail'] == 'MHCK' && $val['ket'] == 'Aktual') {
                    $tkp += (float)$val[$bi0];
                } elseif ($val['class'] == $region && $val['id_detail'] == 'MHCK' && $val['ket'] == 'Aktual') {
                    $tkp += (float)$val[$bi0];
                } elseif ($val['id_region'] == $region && $val['id_detail'] == 'MHCK' && $val['ket'] == 'Aktual') {
                    $tkp += (float)$val[$bi0];
                } elseif ($val['id_area'] == $region && $val['id_detail'] == 'MHCK' && $val['ket'] == 'Aktual') {
                    $tkp += (float)$val[$bi0];
                } elseif (substr($val['estate'], 0, 4) == $region && $val['id_detail'] == 'MHCK' && $val['ket'] == 'Aktual') {
                    $tkp += (float)$val[$bi0];
                } elseif ($val['estate'] == $region && $val['id_detail'] == 'MHCK' && $val['ket'] == 'Aktual') {
                    $tkp += (float)$val[$bi0];
                }
                if ($L === $leng) {

                    if ($fn2['ket'] == 'Luas dipanen') {
                        $data[$key]['data_ket'][$k] += ['tgpn' => $lsp];
                    } elseif ($fn2['ket'] == 'Tenaga Kerja Panen') {
                        $data[$key]['data_ket'][$k] += ['tgpn' => $tkp];
                    } else {
                        $data[$key]['data_ket'][$k] += ['tgpn' => ''];
                    }
                }
            }

            // $j = $Fatil->num_rows - 1;
            // $avn1 = 0;
            // $avn2 = 0;
            // $avn3 = 0;
            // $avn4 = 0;
            // $avn5 = 0;
            // $dataBulan = [];
            // foreach ($Fatil as $kk => $v) {
            //     if ($region == 'BGA' && $v['id_detail'] == $fn2['id'] && ($v['id_lokasi'] == 'KALTENG' || $v['id_lokasi'] == 'KALBAR' || $v['id_lokasi'] == 'RIAU')) {
            //         $dataBulan = [
            //             'avn1' => $avn1 += (float)$v[$bg1],
            //             'avn2' => $avn2 += (float)$v[$bg2],
            //             'avn3' => $avn3 += (float)$v[$bg3],
            //             'avn4' => $avn4 += (float)$v[$bg4],
            //             'avn5' => $avn5 += (float)$v[$bg5]
            //         ];
            //     } elseif ($v['id_lokasi'] == $region && $v['id_detail'] == $fn2['id']) {
            //         $dataBulan = [
            //             'avn1' => $avn1 += (float)$v[$bg1],
            //             'avn2' => $avn2 += (float)$v[$bg2],
            //             'avn3' => $avn3 += (float)$v[$bg3],
            //             'avn4' => $avn4 += (float)$v[$bg4],
            //             'avn5' => $avn5 += (float)$v[$bg5]
            //         ];
            //     } elseif ($v['class'] == $region && $v['id_detail'] == $fn2['id']) {
            //         $dataBulan = [
            //             'avn1' => $avn1 += (float)$v[$bg1],
            //             'avn2' => $avn2 += (float)$v[$bg2],
            //             'avn3' => $avn3 += (float)$v[$bg3],
            //             'avn4' => $avn4 += (float)$v[$bg4],
            //             'avn5' => $avn5 += (float)$v[$bg5]
            //         ];
            //     } elseif ($v['id_region'] == $region && $v['id_detail'] == $fn2['id']) {
            //         $dataBulan = [
            //             'avn1' => $avn1 += (float)$v[$bg1],
            //             'avn2' => $avn2 += (float)$v[$bg2],
            //             'avn3' => $avn3 += (float)$v[$bg3],
            //             'avn4' => $avn4 += (float)$v[$bg4],
            //             'avn5' => $avn5 += (float)$v[$bg5]
            //         ];
            //     } elseif ($v['id_area'] == $region && $v['id_detail'] == $fn2['id']) {
            //         $dataBulan = [
            //             'avn1' => $avn1 += (float)$v[$bg1],
            //             'avn2' => $avn2 += (float)$v[$bg2],
            //             'avn3' => $avn3 += (float)$v[$bg3],
            //             'avn4' => $avn4 += (float)$v[$bg4],
            //             'avn5' => $avn5 += (float)$v[$bg5]
            //         ];
            //     } elseif (substr($v['estate'], 0, 4) == $region && $v['id_detail'] == $fn2['id']) {
            //         $dataBulan = [
            //             'avn1' => $avn1 += (float)$v[$bg1],
            //             'avn2' => $avn2 += (float)$v[$bg2],
            //             'avn3' => $avn3 += (float)$v[$bg3],
            //             'avn4' => $avn4 += (float)$v[$bg4],
            //             'avn5' => $avn5 += (float)$v[$bg5]
            //         ];
            //     } elseif ($v['estate'] == $region && $v['id_detail'] == $fn2['id']) {
            //         $dataBulan = [
            //             'avn1' => $avn1 += (float)$v[$bg1],
            //             'avn2' => $avn2 += (float)$v[$bg2],
            //             'avn3' => $avn3 += (float)$v[$bg3],
            //             'avn4' => $avn4 += (float)$v[$bg4],
            //             'avn5' => $avn5 += (float)$v[$bg5]
            //         ];
            //     }
            //     if ($kk === $j) {
            //         $data[$key]['data_ket'][$k] += $dataBulan;
            //     }
            // }

            // HISTORI PERTANGGAL
            if ($w0 <= 10) {
                $wa = 1;
                $wb = 10;
            } else {
                $wa = $w0 - 9;
                $wb = $w0;
            }
            for ($ms = $wa; $ms <= $wb; $ms++) {
                $ripe = 'tgl' . $ms;
                if ($ms == 1) {
                    $m = 1;
                } else {
                    $m = $ms - 1;
                }
                $ripem = 'tgl' . $m;

                $pjg = $t1->num_rows - 1;
                $lp = 0;
                $lpm = 0;
                foreach ($t1 as $kc => $cr) {
                    if ($region == 'BGA' && $cr['id_detail'] == $fn2['id'] && ($cr['id_lokasi'] == 'KALTENG' || $cr['id_lokasi'] == 'KALBAR' || $cr['id_lokasi'] == 'RIAU')) {
                        if ($ms > $w0) {
                            $lp = '';
                            $lpm = '';
                        } else {
                            $lp += (float)$cr[$ripe];
                            $lpm += (float)$cr[$ripem];
                        }
                    } elseif ($cr['id_lokasi'] == $region && $cr['id_detail'] == $fn2['id']) {
                        if ($ms > $w0) {
                            $lp = '';
                            $lpm = '';
                        } else {
                            $lp += (float)$cr[$ripe];
                            $lpm += (float)$cr[$ripem];
                        }
                    } elseif ($cr['class'] == $region && $cr['id_detail'] == $fn2['id']) {
                        if ($ms > $w0) {
                            $lp = '';
                            $lpm = '';
                        } else {
                            $lp += (float)$cr[$ripe];
                            $lpm += (float)$cr[$ripem];
                        }
                    } elseif ($cr['id_region'] == $region && $cr['id_detail'] == $fn2['id']) {
                        if ($ms > $w0) {
                            $lp = '';
                            $lpm = '';
                        } else {
                            $lp += (float)$cr[$ripe];
                            $lpm += (float)$cr[$ripem];
                        }
                    } elseif ($cr['id_area'] == $region && $cr['id_detail'] == $fn2['id']) {
                        if ($ms > $w0) {
                            $lp = '';
                            $lpm = '';
                        } else {
                            $lp += (float)$cr[$ripe];
                            $lpm += (float)$cr[$ripem];
                        }
                    } elseif (substr($cr['estate'], 0, 4) == $region && $cr['id_detail'] == $fn2['id']) {
                        if ($ms > $w0) {
                            $lp = '';
                            $lpm = '';
                        } else {
                            $lp += (float)$cr[$ripe];
                            $lpm += (float)$cr[$ripem];
                        }
                    } elseif ($cr['estate'] == $region && $cr['id_detail'] == $fn2['id']) {
                        if ($ms > $w0) {
                            $lp = '';
                            $lpm = '';
                        } else {
                            $lp += (float)$cr[$ripe];
                            $lpm += (float)$cr[$ripem];
                        }
                    }

                    if ($kc === $pjg) {
                        $data[$key]['data_ket'][$k]['data_tgl'][] = ['lp' => $lp, 'lpm' => $lpm];
                    }
                }
            }

            $data_hi_hl = get_sum_hi_hl_id($ptg1, $ptg2, $t1, $fn2['id'], $region);
            $hi = $data_hi_hl['hi'];
            $hl = $data_hi_hl['hl'];
            $nshi = get_sum_tsdhi_estate_id($w0, $t1, $fn2['id'], $region);
            $jshi = 0;
            for ($ns = 1; $ns <= $w0; $ns++) {
                $tgl = 'tgl' . $ns;
                $n0 = get_sum_hi_id($tgl, $t1, $fn2['id'], $region);
                if ($n0 == 0) {
                    $jshi = $jshi;
                } else {
                    $jshi++;
                }
            }
           
            if ($nshi == 0 or $jshi == 0) {
                $shi = 0;
                $data[$key]['data_ket'][$k] += ['shi' => $shi];
            } else {
                $shi = $nshi / $jshi;
                $data[$key]['data_ket'][$k] += ['shi' => $shi];
            }


            $x = 31;
            $b1 = preg_replace('/\D/', '', $bg1);
            $b2 = preg_replace('/\D/', '', $bg2);
            $b3 = preg_replace('/\D/', '', $bg3);
            $b4 = preg_replace('/\D/', '', $bg4);
            $b5 = preg_replace('/\D/', '', $bg5);

            if (isset($bln1) && $bln1 == $b1) {
                $val1 = $shi;
            } else {
                $val1 = get_sum_tsdhi_bulan_id($x, $b1, $t2, $fn2['id'], $region);
                $sum_tgl1 = sum_tgl($b1, $fr2);
                $val1 = $val1 / $sum_tgl1;
            }
            if (isset($bln1) && $bln1 == $b2) {
                $val2 = $shi;
            } else {
                $val2 = get_sum_tsdhi_bulan_id($x, $b2, $t2, $fn2['id'], $region);
                $sum_tgl2 = sum_tgl($b2, $fr2);
                $val2 = $val2 / $sum_tgl2;
            }
            if (isset($bln1) && $bln1 == $b3) {
                $val3 = $shi;
            } else {
                $val3 = get_sum_tsdhi_bulan_id($x, $b3, $t2, $fn2['id'], $region);
                $sum_tgl3 = sum_tgl($b3, $fr2);
                $val3 = $val3 / $sum_tgl3;
            }
            if (isset($bln1) && $bln1 == $b4) {
                $val4 = $shi;
            } else {
                $val4 = get_sum_tsdhi_bulan_id($x, $b4, $t2, $fn2['id'], $region);
                $sum_tgl4 = sum_tgl($b4, $fr2);
                $val4 = $val4 / $sum_tgl4;
            }
            if (isset($bln1) && $bln1 == $b5) {
                $val5 = $shi;
            } else {
                $val5 = get_sum_tsdhi_bulan_id($x, $b5, $t2, $fn2['id'], $region);
                $sum_tgl5 = sum_tgl($b5, $fr2);
                $val5 = $val5 / $sum_tgl5;
            }

            $dataBulan = [
                'avn1' => $avn1 = $val1,
                'avn2' => $avn2 = $val2,
                'avn3' => $avn3 =  $val3,
                'avn4' => $avn4 = $val4,
                'avn5' => $avn5 =  $val5
            ];
            $data[$key]['data_ket'][$k] += $dataBulan;


            $length = $Fatil->num_rows - 1;
            $sbln = 0;
            foreach ($Fatil as $keys => $bfr2) {
                if ($bln1 == '1') {
                    $bl = '';
                } elseif ($bln1 == '2') {
                    $bl = (float)$bfr2['b1'];
                } elseif ($bln1 == '3') {
                    $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'];
                } elseif ($bln1 == '4') {
                    $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'];
                } elseif ($bln1 == '5') {
                    $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'];
                } elseif ($bln1 == '6') {
                    $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'];
                } elseif ($bln1 == '7') {
                    $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'];
                } elseif ($bln1 == '8') {
                    $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'];
                } elseif ($bln1 == '9') {
                    $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'];
                } elseif ($bln1 == '10') {
                    $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'];
                } elseif ($bln1 == '11') {
                    $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'];
                } elseif ($bln1 == '12') {
                    $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'] + (float)$bfr2['b11'];
                }

                if ($region == 'BGA' && $bfr2['id_detail'] == $fn2['id'] && ($bfr2['id_lokasi'] == 'KALTENG' || $bfr2['id_lokasi'] == 'KALBAR' || $bfr2['id_lokasi'] == 'RIAU')) {

                    $sbln += $bl;
                } elseif ($bfr2['id_lokasi'] == $region && $bfr2['id_detail'] == $fn2['id']) {
                    $sbln += $bl;
                } elseif ($bfr2['class'] == $region && $bfr2['id_detail'] == $fn2['id']) {
                    $sbln += $bl;
                } elseif ($bfr2['id_region'] == $region && $bfr2['id_detail'] == $fn2['id']) {
                    $sbln += $bl;
                } elseif ($bfr2['id_area'] == $region && $bfr2['id_detail'] == $fn2['id']) {
                    $sbln += $bl;
                } elseif (substr($bfr2['estate'], 0, 4) == $region && $bfr2['id_detail'] == $fn2['id']) {
                    $sbln += $bl;
                } elseif ($bfr2['estate'] == $region && $bfr2['id_detail'] == $fn2['id']) {
                    $sbln += $bl;
                }

                if ($keys == $length) {
                    $sbld = $sbln;
                    if ($sbld == 0) {
                        $sbi = 0;
                        $data[$key]['data_ket'][$k] += ['sbi' => $sbi];
                    } else {
                        $sbi = ($sbld + $shi) / $bln1;
                        $data[$key]['data_ket'][$k] += ['sbi' => $sbi];
                    }
                    if ($bln1 == 1) {
                        $sbi = $shi;
                        $data[$key]['data_ket'][$k] += ['sbi' => $sbi];
                    } else {
                        $sbi = $sbi;
                        $data[$key]['data_ket'][$k] += ['sbi' => $sbi];
                    }

                    if ($hi == 0 or $hl == 0) {
                        $kurang = 0;
                        $data[$key]['data_ket'][$k] += ['kurang' => $kurang];
                    } else {
                        $kurang = ($hi - $hl);
                        $data[$key]['data_ket'][$k] += ['kurang' => $kurang];
                    }
                }
            }
        } elseif ($fn2['ket'] == '% HKE Pemanen') {
            $data[$key]['data_ket'][$k] += ['tgpn' => 93];
            $akb1 = 0;
            $akb2 = 0;
            $akb3 = 0;
            $akb4 = 0;
            $akb5 = 0;
            $akbl = 0;
            $adb1 = 0;
            $adb2 = 0;
            $adb3 = 0;
            $adb4 = 0;
            $adb5 = 0;
            $adbl = 0;
            $atb1 = 0;
            $atb2 = 0;
            $atb3 = 0;
            $atb4 = 0;
            $atb5 = 0;
            $atbl = 0;
            $jj = $Fatilput->num_rows - 1;
            foreach ($Fatilput as $kk => $v) {

                if ($bln1 == '1') {
                    $bl = '';
                } elseif ($bln1 == '2') {
                    $bl = (float)$v['b1'];
                } elseif ($bln1 == '3') {
                    $bl = (float)$v['b1'] + (float)$v['b2'];
                } elseif ($bln1 == '4') {
                    $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'];
                } elseif ($bln1 == '5') {
                    $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'];
                } elseif ($bln1 == '6') {
                    $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'] + (float)$v['b5'];
                } elseif ($bln1 == '7') {
                    $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'] + (float)$v['b5'] + (float)$v['b6'];
                } elseif ($bln1 == '8') {
                    $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'] + (float)$v['b5'] + (float)$v['b6'] + (float)$v['b7'];
                } elseif ($bln1 == '9') {
                    $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'] + (float)$v['b5'] + (float)$v['b6'] + (float)$v['b7'] + (float)$v['b8'];
                } elseif ($bln1 == '10') {
                    $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'] + (float)$v['b5'] + (float)$v['b6'] + (float)$v['b7'] + (float)$v['b8'] + (float)$v['b9'];
                } elseif ($bln1 == '11') {
                    $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'] + (float)$v['b5'] + (float)$v['b6'] + (float)$v['b7'] + (float)$v['b8'] + (float)$v['b9'] + (float)$v['b10'];
                } elseif ($bln1 == '12') {
                    $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'] + (float)$v['b5'] + (float)$v['b6'] + (float)$v['b7'] + (float)$v['b8'] + (float)$v['b9'] + (float)$v['b10'] + (float)$v['b11'];
                }

                if ($v['id_detail'] == 'AKBK' && $region == 'BGA' && ($v['id_lokasi'] == 'KALTENG' || $v['id_lokasi'] == 'KALBAR' || $v['id_lokasi'] == 'RIAU')) {
                    $akb1 += (float)$v[$bg1];
                    $akb2 += (float)$v[$bg2];
                    $akb3 += (float)$v[$bg3];
                    $akb4 += (float)$v[$bg4];
                    $akb5 += (float)$v[$bg5];
                    $akbl += $bl;
                } elseif ($v['id_detail'] == 'AKBK' && $v['id_lokasi'] == $region) {
                    $akb1 += (float)$v[$bg1];
                    $akb2 += (float)$v[$bg2];
                    $akb3 += (float)$v[$bg3];
                    $akb4 += (float)$v[$bg4];
                    $akb5 += (float)$v[$bg5];
                    $akbl += $bl;
                } elseif ($v['id_detail'] == 'AKBK' && $v['class'] == $region) {
                    $akb1 += (float)$v[$bg1];
                    $akb2 += (float)$v[$bg2];
                    $akb3 += (float)$v[$bg3];
                    $akb4 += (float)$v[$bg4];
                    $akb5 += (float)$v[$bg5];
                    $akbl += $bl;
                } elseif ($v['id_detail'] == 'AKBK' && $v['id_region'] == $region) {
                    $akb1 += (float)$v[$bg1];
                    $akb2 += (float)$v[$bg2];
                    $akb3 += (float)$v[$bg3];
                    $akb4 += (float)$v[$bg4];
                    $akb5 += (float)$v[$bg5];
                    $akbl += $bl;
                } elseif ($v['id_detail'] == 'AKBK' && $v['id_area'] == $region) {
                    $akb1 += (float)$v[$bg1];
                    $akb2 += (float)$v[$bg2];
                    $akb3 += (float)$v[$bg3];
                    $akb4 += (float)$v[$bg4];
                    $akb5 += (float)$v[$bg5];
                    $akbl += $bl;
                } elseif ($v['id_detail'] == 'AKBK' && substr($v['estate'], 0, 4) == $region) {
                    $akb1 += (float)$v[$bg1];
                    $akb2 += (float)$v[$bg2];
                    $akb3 += (float)$v[$bg3];
                    $akb4 += (float)$v[$bg4];
                    $akb5 += (float)$v[$bg5];
                    $akbl += $bl;
                } elseif ($v['id_detail'] == 'ABDB' && $region == 'BGA' && ($v['id_lokasi'] == 'KALTENG' || $v['id_lokasi'] == 'KALBAR' || $v['id_lokasi'] == 'RIAU')) {
                    $adb1 += (float)$v[$bg1];
                    $adb2 += (float)$v[$bg2];
                    $adb3 += (float)$v[$bg3];
                    $adb4 += (float)$v[$bg4];
                    $adb5 += (float)$v[$bg5];
                    $adbl += $bl;
                } elseif ($v['id_detail'] == 'ABDB' && $v['id_lokasi'] == $region) {
                    $adb1 += (float)$v[$bg1];
                    $adb2 += (float)$v[$bg2];
                    $adb3 += (float)$v[$bg3];
                    $adb4 += (float)$v[$bg4];
                    $adb5 += (float)$v[$bg5];
                    $adbl += $bl;
                } elseif ($v['id_detail'] == 'ABDB' && $v['class'] == $region) {
                    $adb1 += (float)$v[$bg1];
                    $adb2 += (float)$v[$bg2];
                    $adb3 += (float)$v[$bg3];
                    $adb4 += (float)$v[$bg4];
                    $adb5 += (float)$v[$bg5];
                    $adbl += $bl;
                } elseif ($v['id_detail'] == 'ABDB' && $v['id_region'] == $region) {
                    $adb1 += (float)$v[$bg1];
                    $adb2 += (float)$v[$bg2];
                    $adb3 += (float)$v[$bg3];
                    $adb4 += (float)$v[$bg4];
                    $adb5 += (float)$v[$bg5];
                    $adbl += $bl;
                } elseif ($v['id_detail'] == 'ABDB' && $v['id_area'] == $region) {
                    $adb1 += (float)$v[$bg1];
                    $adb2 += (float)$v[$bg2];
                    $adb3 += (float)$v[$bg3];
                    $adb4 += (float)$v[$bg4];
                    $adb5 += (float)$v[$bg5];
                    $adbl += $bl;
                } elseif ($v['id_detail'] == 'ABDB' && substr($v['estate'], 0, 4) == $region) {
                    $adb1 += (float)$v[$bg1];
                    $adb2 += (float)$v[$bg2];
                    $adb3 += (float)$v[$bg3];
                    $adb4 += (float)$v[$bg4];
                    $adb5 += (float)$v[$bg5];
                    $adbl += $bl;
                } elseif ($v['id_detail'] == 'ABTD' &&  $region == 'BGA' && ($v['id_lokasi'] == 'KALTENG' || $v['id_lokasi'] == 'KALBAR' || $v['id_lokasi'] == 'RIAU')) {
                    $atb1 += (float)$v[$bg1];
                    $atb2 += (float)$v[$bg2];
                    $atb3 += (float)$v[$bg3];
                    $atb4 += (float)$v[$bg4];
                    $atb5 += (float)$v[$bg5];
                    $atbl += $bl;
                } elseif ($v['id_detail'] == 'ABTD' &&  $v['id_lokasi'] == $region) {
                    $atb1 += (float)$v[$bg1];
                    $atb2 += (float)$v[$bg2];
                    $atb3 += (float)$v[$bg3];
                    $atb4 += (float)$v[$bg4];
                    $atb5 += (float)$v[$bg5];
                    $atbl += $bl;
                } elseif ($v['id_detail'] == 'ABTD' &&  $v['class'] == $region) {
                    $atb1 += (float)$v[$bg1];
                    $atb2 += (float)$v[$bg2];
                    $atb3 += (float)$v[$bg3];
                    $atb4 += (float)$v[$bg4];
                    $atb5 += (float)$v[$bg5];
                    $atbl += $bl;
                } elseif ($v['id_detail'] == 'ABTD' &&  $v['id_region'] == $region) {
                    $atb1 += (float)$v[$bg1];
                    $atb2 += (float)$v[$bg2];
                    $atb3 += (float)$v[$bg3];
                    $atb4 += (float)$v[$bg4];
                    $atb5 += (float)$v[$bg5];
                    $atbl += $bl;
                } elseif ($v['id_detail'] == 'ABTD' && $v['id_area'] == $region) {
                    $atb1 += (float)$v[$bg1];
                    $atb2 += (float)$v[$bg2];
                    $atb3 += (float)$v[$bg3];
                    $atb4 += (float)$v[$bg4];
                    $atb5 += (float)$v[$bg5];
                    $atbl += $bl;
                } elseif ($v['id_detail'] == 'ABTD' && substr($v['estate'], 0, 4) == $region) {
                    $atb1 += (float)$v[$bg1];
                    $atb2 += (float)$v[$bg2];
                    $atb3 += (float)$v[$bg3];
                    $atb4 += (float)$v[$bg4];
                    $atb5 += (float)$v[$bg5];
                    $atbl += $bl;
                }
                if ($kk == $jj) {
                    if ($akb1 == 0 or $adb1 == 0 or $atb1 == 0) {
                        $data[$key]['data_ket'][$k] += ['avn1' => 0];
                    } else {
                        $data[$key]['data_ket'][$k] += ['avn1' => (($akb1 / ($akb1 + $adb1 + $atb1)) * 100),];
                    }
                    if ($akb2 == 0 or $adb2 == 0 or $atb2 == 0) {
                        $data[$key]['data_ket'][$k] += ['avn2' => 0];
                    } else {
                        $data[$key]['data_ket'][$k] += ['avn2' => (($akb2 / ($akb2 + $adb2 + $atb2)) * 100),];
                    }
                    if ($akb3 == 0 or $adb3 == 0 or $atb3 == 0) {
                        $data[$key]['data_ket'][$k] += ['avn3' => 0];
                    } else {
                        $data[$key]['data_ket'][$k] += ['avn3' => (($akb3 / ($akb3 + $adb3 + $atb3)) * 100),];
                    }
                    if ($akb4 == 0 or $adb4 == 0 or $atb4 == 0) {
                        $data[$key]['data_ket'][$k] += ['avn4' => 0];
                    } else {
                        $data[$key]['data_ket'][$k] += ['avn4' => (($akb4 / ($akb4 + $adb4 + $atb4)) * 100),];
                    }
                    if ($akb5 == 0 or $adb5 == 0 or $atb5 == 0) {
                        $data[$key]['data_ket'][$k] += ['avn5' => 0];
                    } else {
                        $data[$key]['data_ket'][$k] += ['avn5' => (($akb5 / ($akb5 + $adb5 + $atb5)) * 100),];
                    }
                    // $data[$key] += [
                    //   'akbl' => $akbl,
                    //   'adbl' => $adbl,
                    //   'atbl' => $atbl,
                    // ];
                }
            }

            $ahi = 0;
            $ahl = 0;
            $ashi = 0;
            $thi = 0;
            $thl = 0;
            $tshi = 0;
            $m = $tput->num_rows - 1;
            foreach ($tput as $n => $pt1) {
                if ($w0 == '01') {
                    $tg = (float)$pt1['tgl1'];
                } elseif ($w0 == '02') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'];
                } elseif ($w0 == '03') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'];
                } elseif ($w0 == '04') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'];
                } elseif ($w0 == '05') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'];
                } elseif ($w0 == '06') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'];
                } elseif ($w0 == '07') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'];
                } elseif ($w0 == '08') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'];
                } elseif ($w0 == '09') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'];
                } elseif ($w0 == '10') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'];
                } elseif ($w0 == '11') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'];
                } elseif ($w0 == '12') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'];
                } elseif ($w0 == '13') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'];
                } elseif ($w0 == '14') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'];
                } elseif ($w0 == '15') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'];
                } elseif ($w0 == '16') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'];
                } elseif ($w0 == '17') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'];
                } elseif ($w0 == '18') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'];
                } elseif ($w0 == '19') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'];
                } elseif ($w0 == '20') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'];
                } elseif ($w0 == '21') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'];
                } elseif ($w0 == '22') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'];
                } elseif ($w0 == '23') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'];
                } elseif ($w0 == '24') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'];
                } elseif ($w0 == '25') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'];
                } elseif ($w0 == '26') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'];
                } elseif ($w0 == '27') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'];
                } elseif ($w0 == '28') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'];
                } elseif ($w0 == '29') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'];
                } elseif ($w0 == '30') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'];
                } elseif ($w0 == '31') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'] + (float)$pt1['tgl31'];
                }
                if ($pt1['id_detail'] == 'TKPN' && $region == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
                    $ahi += (float)$pt1[$ptg1];
                    $ahl += (float)$pt1[$ptg2];
                    $ashi += $tg;
                } elseif ($pt1['id_detail'] == 'TKPN' && $pt1['id_lokasi'] == $region) {
                    $ahi += (float)$pt1[$ptg1];
                    $ahl += (float)$pt1[$ptg2];
                    $ashi += $tg;
                } elseif ($pt1['id_detail'] == 'TKPN' && $pt1['class'] == $region) {
                    $ahi += (float)$pt1[$ptg1];
                    $ahl += (float)$pt1[$ptg2];
                    $ashi += $tg;
                } elseif ($pt1['id_detail'] == 'TKPN' && $pt1['id_region'] == $region) {
                    $ahi += (float)$pt1[$ptg1];
                    $ahl += (float)$pt1[$ptg2];
                    $ashi += $tg;
                } elseif ($pt1['id_detail'] == 'TKPN' && $pt1['id_area'] == $region) {
                    $ahi += (float)$pt1[$ptg1];
                    $ahl += (float)$pt1[$ptg2];
                    $ashi += $tg;
                } elseif ($pt1['id_detail'] == 'TKPN' && substr($pt1['estate'], 0, 4) == $region) {
                    $ahi += (float)$pt1[$ptg1];
                    $ahl += (float)$pt1[$ptg2];
                    $ashi += $tg;
                } elseif ($pt1['id_detail'] == 'TKPS' && $region == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
                    $thi += (float)$pt1[$ptg1];
                    $thl += (float)$pt1[$ptg2];
                    $tshi += $tg;
                } elseif ($pt1['id_detail'] == 'TKPS' && $pt1['id_lokasi'] == $region) {
                    $thi += (float)$pt1[$ptg1];
                    $thl += (float)$pt1[$ptg2];
                    $tshi += $tg;
                } elseif ($pt1['id_detail'] == 'TKPS' && $pt1['class'] == $region) {
                    $thi += (float)$pt1[$ptg1];
                    $thl += (float)$pt1[$ptg2];
                    $tshi += $tg;
                } elseif ($pt1['id_detail'] == 'TKPS' && $pt1['id_lokasi'] == $region) {
                    $thi += (float)$pt1[$ptg1];
                    $thl += (float)$pt1[$ptg2];
                    $tshi += $tg;
                } elseif ($pt1['id_detail'] == 'TKPS' && $pt1['id_region'] == $region) {
                    $thi += (float)$pt1[$ptg1];
                    $thl += (float)$pt1[$ptg2];
                    $tshi += $tg;
                } elseif ($pt1['id_detail'] == 'TKPS' && $pt1['id_area'] == $region) {
                    $thi += (float)$pt1[$ptg1];
                    $thl += (float)$pt1[$ptg2];
                    $tshi += $tg;
                } elseif ($pt1['id_detail'] == 'TKPS' && substr($pt1['estate'], 0, 4) == $region) {
                    $thi += (float)$pt1[$ptg1];
                    $thl += (float)$pt1[$ptg2];
                    $tshi += $tg;
                }
                if ($n === $m) {
                    $ahi = $ahi;
                    $ahl = $ahl;
                    $ashi = $ashi;
                    $thi = $thi;
                    $thl = $thl;
                    $tshi = $tshi;
                }
            }

            if ($ahi == 0 or $thi == 0) {
                $hi = 0;
            } else {
                $hi = ($ahi / $thi) * 100;
            }
            if ($ahl == 0 or $thl == 0) {
                $hl = 0;
            } else {
                $hl = ($ahl / $thl) * 100;
            }
            if ($ashi == 0 or $tshi == 0) {
                $shi = 0;
                $data[$key]['data_ket'][$k] += ['shi' => $shi];
            } else {
                $shi = ($ashi / $tshi) * 100;
                $data[$key]['data_ket'][$k] += ['shi' => $shi];
            }
            if (($akbl + $ashi) == 0 or ($adbl + $atbl + $tshi) == 0) {
                $sbi = 0;
                $data[$key]['data_ket'][$k] += ['sbi' => $sbi];
            } else {
                $sbi = (($akbl + $ashi) / ($akbl + $adbl + $atbl + $tshi)) * 100;
                $data[$key]['data_ket'][$k] += ['sbi' => $sbi];
            }
            if ($bln1 == 1) {
                $sbi = ($ashi / $tshi) * 100;
                $data[$key]['data_ket'][$k] += ['sbi' => $sbi];
            } else {
                $sbi = $sbi;
                $data[$key]['data_ket'][$k] += ['sbi' => $sbi];
            }
            if ($hi == 0 or $hl == 0) {
                $kurang = 0;
                $data[$key]['data_ket'][$k] += ['kurang' => $kurang];
            } else {
                $kurang = (($ahi / $thi) * 100) - (($ahl / $thl) * 100);
                $data[$key]['data_ket'][$k] += ['kurang' => $kurang];
            }

            if ($w0 <= 10) {
                $wa = 1;
                $wb = 10;
            } else {
                $wa = $w0 - 9;
                $wb = $w0;
            }
            for ($ms = $wa; $ms <= $wb; $ms++) {
                $hka = 'tgl' . $ms;
                while ($m = mysqli_fetch_array($hm)) {
                    if ($m['tgl'] == $ms) {
                        $ml = $m['ket'];
                    }
                }
                $mm = $tput->num_rows - 1;
                $hka2 = 0;
                $hkt2 = 0;
                foreach ($tput as $nn => $cr) {
                    if ($cr['id_detail'] == 'TKPN' && $region == 'BGA' && ($cr['id_lokasi'] == 'KALTENG' || $cr['id_lokasi'] == 'KALBAR' || $cr['id_lokasi'] == 'RIAU')) {
                        $hka2 += (float)$cr[$hka];
                    } elseif ($cr['id_detail'] == 'TKPN' && $cr['id_lokasi'] == $region) {
                        $hka2 += (float)$cr[$hka];
                    } elseif ($cr['id_detail'] == 'TKPN' && $cr['class'] == $region) {
                        $hka2 += (float)$cr[$hka];
                    } elseif ($cr['id_detail'] == 'TKPN' && $cr['id_region'] == $region) {
                        $hka2 += (float)$cr[$hka];
                    } elseif ($cr['id_detail'] == 'TKPN' && $cr['id_area'] == $region) {
                        $hka2 += (float)$cr[$hka];
                    } elseif ($cr['id_detail'] == 'TKPN' && substr($cr['estate'], 0, 4) == $region) {
                        $hka2 += (float)$cr[$hka];
                    } elseif ($cr['id_detail'] == 'TKPS' && $region == 'BGA' && ($cr['id_lokasi'] == 'KALTENG' || $cr['id_lokasi'] == 'KALBAR' || $cr['id_lokasi'] == 'RIAU')) {
                        $hkt2 += (float)$cr[$hka];
                    } elseif ($cr['id_detail'] == 'TKPS' && $cr['id_lokasi'] == $region) {
                        $hkt2 += (float)$cr[$hka];
                    } elseif ($cr['id_detail'] == 'TKPS' && $cr['class'] == $region) {
                        $hkt2 += (float)$cr[$hka];
                    } elseif ($cr['id_detail'] == 'TKPS' && $cr['id_region'] == $region) {
                        $hkt2 += (float)$cr[$hka];
                    } elseif ($cr['id_detail'] == 'TKPS' && $cr['id_area'] == $region) {
                        $hkt2 += (float)$cr[$hka];
                    } elseif ($cr['id_detail'] == 'TKPS' && substr($cr['estate'], 0, 4) == $region) {
                        $hkt2 += (float)$cr[$hka];
                    }
                    if ($nn === $mm) {
                        $hka2 = $hka2;
                        $hkt2 = $hkt2;
                    }
                }
                if ($ml == 0) {
                    if ($hka2 == 0 or $hkt2 == 0) {
                        $hke = 0;
                    } else {
                        $hke = ($hka2 / $hkt2) * 100;
                    }
                } else {
                    $hke = 0;
                }
                if ($hke > 100) {
                    $hke = 100;
                    if ($ms > $w0) {
                        $hke = '';
                    } else {
                        $hke = $hke;
                    }
                    $data[$key]['data_ket'][$k]['data_tgl'][] = ['lp' => $hke];
                } else {
                    if ($ms > $w0) {
                        $hke = '';
                    } else {
                        $hke = $hke;
                    }
                    $data[$key]['data_ket'][$k]['data_tgl'][] = ['lp' => $hke];
                }
            }
        } elseif ($fn2['ket'] == 'Output Panen') {
            $xx = $Fatil2->num_rows - 1;
            $putpan = 0;
            foreach ($Fatil2 as $yy => $valput) {
                if ($valput['estate'] == $region && $valput['ket'] == 'Target' && $valput['id_detail'] == 'TOUP') {
                    $putpan = (float)$valput['b1'];
                    $data[$key]['data_ket'][$k] += ['tgpn' => $putpan];
                }
            }

            $pbg1 = 0;
            $pbg2 = 0;
            $pbg3 = 0;
            $pbg4 = 0;
            $pbg5 = 0;
            $psbl = 0;
            $jr = $Fatila->num_rows - 1;
            foreach ($Fatila as $kr => $v) {
                if ($bln1 == '1') {
                    $bl = '';
                } elseif ($bln1 == '2') {
                    $bl = (float)$v['b1'];
                } elseif ($bln1 == '3') {
                    $bl = (float)$v['b1'] + (float)$v['b2'];
                } elseif ($bln1 == '4') {
                    $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'];
                } elseif ($bln1 == '5') {
                    $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'];
                } elseif ($bln1 == '6') {
                    $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'] + (float)$v['b5'];
                } elseif ($bln1 == '7') {
                    $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'] + (float)$v['b5'] + (float)$v['b6'];
                } elseif ($bln1 == '8') {
                    $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'] + (float)$v['b5'] + (float)$v['b6'] + (float)$v['b7'];
                } elseif ($bln1 == '9') {
                    $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'] + (float)$v['b5'] + (float)$v['b6'] + (float)$v['b7'] + (float)$v['b8'];
                } elseif ($bln1 == '10') {
                    $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'] + (float)$v['b5'] + (float)$v['b6'] + (float)$v['b7'] + (float)$v['b8'] + (float)$v['b9'];
                } elseif ($bln1 == '11') {
                    $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'] + (float)$v['b5'] + (float)$v['b6'] + (float)$v['b7'] + (float)$v['b8'] + (float)$v['b9'] + (float)$v['b10'];
                } elseif ($bln1 == '12') {
                    $bl = (float)$v['b1'] + (float)$v['b2'] + (float)$v['b3'] + (float)$v['b4'] + (float)$v['b5'] + (float)$v['b6'] + (float)$v['b7'] + (float)$v['b8'] + (float)$v['b9'] + (float)$v['b10'] + (float)$v['b11'];
                }
                if ($region == 'BGA' && ($v['id_lokasi'] == 'KALTENG' || $v['id_lokasi'] == 'KALBAR' || $v['id_lokasi'] == 'RIAU')) {
                    $pbg1 += (float)$v[$bg1];
                    $pbg2 += (float)$v[$bg2];
                    $pbg3 += (float)$v[$bg3];
                    $pbg4 += (float)$v[$bg4];
                    $pbg5 += (float)$v[$bg5];
                    $psbl += $bl;
                } elseif ($v['id_lokasi'] == $region) {
                    $pbg1 += (float)$v[$bg1];
                    $pbg2 += (float)$v[$bg2];
                    $pbg3 += (float)$v[$bg3];
                    $pbg4 += (float)$v[$bg4];
                    $pbg5 += (float)$v[$bg5];
                    $psbl += $bl;
                } elseif ($v['class'] == $region) {
                    $pbg1 += (float)$v[$bg1];
                    $pbg2 += (float)$v[$bg2];
                    $pbg3 += (float)$v[$bg3];
                    $pbg4 += (float)$v[$bg4];
                    $pbg5 += (float)$v[$bg5];
                    $psbl += $bl;
                } elseif ($v['id_region'] == $region) {
                    $pbg1 += (float)$v[$bg1];
                    $pbg2 += (float)$v[$bg2];
                    $pbg3 += (float)$v[$bg3];
                    $pbg4 += (float)$v[$bg4];
                    $pbg5 += (float)$v[$bg5];
                    $psbl += $bl;
                } elseif ($v['id_area'] == $region) {
                    $pbg1 += (float)$v[$bg1];
                    $pbg2 += (float)$v[$bg2];
                    $pbg3 += (float)$v[$bg3];
                    $pbg4 += (float)$v[$bg4];
                    $pbg5 += (float)$v[$bg5];
                    $psbl += $bl;
                } elseif (substr($v['estate'], 0, 4) == $region) {
                    $pbg1 += (float)$v[$bg1];
                    $pbg2 += (float)$v[$bg2];
                    $pbg3 += (float)$v[$bg3];
                    $pbg4 += (float)$v[$bg4];
                    $pbg5 += (float)$v[$bg5];
                    $psbl += $bl;
                }
                if ($kr === $jr) {
                    $pbg1 = $pbg1 * 1000;
                    $pbg2 =  $pbg2 * 1000;
                    $pbg3 =  $pbg3 * 1000;
                    $pbg4 = $pbg4 * 1000;
                    $pbg5 = $pbg5 * 1000;
                    $psbl = $psbl * 1000;
                }
            }

            $tbg1 = 0;
            $tbg2 = 0;
            $tbg3 = 0;
            $tbg4 = 0;
            $tbg5 = 0;
            $tsbl = 0;
            $jj = $Fatilb->num_rows - 1;
            foreach ($Fatilb as $kk => $vv) {
                if ($bln1 == '1') {
                    $bl = '';
                } elseif ($bln1 == '2') {
                    $bl = (float)$vv['b1'];
                } elseif ($bln1 == '3') {
                    $bl = (float)$vv['b1'] + (float)$vv['b2'];
                } elseif ($bln1 == '4') {
                    $bl = (float)$vv['b1'] + (float)$vv['b2'] + (float)$vv['b3'];
                } elseif ($bln1 == '5') {
                    $bl = (float)$vv['b1'] + (float)$vv['b2'] + (float)$vv['b3'] + (float)$vv['b4'];
                } elseif ($bln1 == '6') {
                    $bl = (float)$vv['b1'] + (float)$vv['b2'] + (float)$vv['b3'] + (float)$vv['b4'] + (float)$vv['b5'];
                } elseif ($bln1 == '7') {
                    $bl = (float)$vv['b1'] + (float)$vv['b2'] + (float)$vv['b3'] + (float)$vv['b4'] + (float)$vv['b5'] + (float)$vv['b6'];
                } elseif ($bln1 == '8') {
                    $bl = (float)$vv['b1'] + (float)$vv['b2'] + (float)$vv['b3'] + (float)$vv['b4'] + (float)$vv['b5'] + (float)$vv['b6'] + (float)$vv['b7'];
                } elseif ($bln1 == '9') {
                    $bl = (float)$vv['b1'] + (float)$vv['b2'] + (float)$vv['b3'] + (float)$vv['b4'] + (float)$vv['b5'] + (float)$vv['b6'] + (float)$vv['b7'] + (float)$vv['b8'];
                } elseif ($bln1 == '10') {
                    $bl = (float)$vv['b1'] + (float)$vv['b2'] + (float)$vv['b3'] + (float)$vv['b4'] + (float)$vv['b5'] + (float)$vv['b6'] + (float)$vv['b7'] + (float)$vv['b8'] + (float)$vv['b9'];
                } elseif ($bln1 == '11') {
                    $bl = (float)$vv['b1'] + (float)$vv['b2'] + (float)$vv['b3'] + (float)$vv['b4'] + (float)$vv['b5'] + (float)$vv['b6'] + (float)$vv['b7'] + (float)$vv['b8'] + (float)$vv['b9'] + (float)$vv['b10'];
                } elseif ($bln1 == '12') {
                    $bl = (float)$vv['b1'] + (float)$vv['b2'] + (float)$vv['b3'] + (float)$vv['b4'] + (float)$vv['b5'] + (float)$vv['b6'] + (float)$vv['b7'] + (float)$vv['b8'] + (float)$vv['b9'] + (float)$vv['b10'] + (float)$vv['b11'];
                }
                if ($region == 'BGA' && ($vv['id_lokasi'] == 'KALTENG' || $vv['id_lokasi'] == 'KALBAR' || $vv['id_lokasi'] == 'RIAU')) {
                    $tbg1 += (float)$vv[$bg1];
                    $tbg2 += (float)$vv[$bg2];
                    $tbg3 += (float)$vv[$bg3];
                    $tbg4 += (float)$vv[$bg4];
                    $tbg5 += (float)$vv[$bg5];
                    $tsbl += $bl;
                } elseif ($vv['id_lokasi'] == $region) {
                    $tbg1 += (float)$vv[$bg1];
                    $tbg2 += (float)$vv[$bg2];
                    $tbg3 += (float)$vv[$bg3];
                    $tbg4 += (float)$vv[$bg4];
                    $tbg5 += (float)$vv[$bg5];
                    $tsbl += $bl;
                } elseif ($vv['class'] == $region) {
                    $tbg1 += (float)$vv[$bg1];
                    $tbg2 += (float)$vv[$bg2];
                    $tbg3 += (float)$vv[$bg3];
                    $tbg4 += (float)$vv[$bg4];
                    $tbg5 += (float)$vv[$bg5];
                    $tsbl += $bl;
                } elseif ($vv['id_region'] == $region) {
                    $tbg1 += (float)$vv[$bg1];
                    $tbg2 += (float)$vv[$bg2];
                    $tbg3 += (float)$vv[$bg3];
                    $tbg4 += (float)$vv[$bg4];
                    $tbg5 += (float)$vv[$bg5];
                    $tsbl += $bl;
                } elseif ($vv['id_area'] == $region) {
                    $tbg1 += (float)$vv[$bg1];
                    $tbg2 += (float)$vv[$bg2];
                    $tbg3 += (float)$vv[$bg3];
                    $tbg4 += (float)$vv[$bg4];
                    $tbg5 += (float)$vv[$bg5];
                    $tsbl += $bl;
                } elseif (substr($vv['estate'], 0, 4) == $region) {
                    $tbg1 += (float)$vv[$bg1];
                    $tbg2 += (float)$vv[$bg2];
                    $tbg3 += (float)$vv[$bg3];
                    $tbg4 += (float)$vv[$bg4];
                    $tbg5 += (float)$vv[$bg5];
                    $tsbl += $bl;
                }
                if ($kk === $jj) {
                    $tbg1 = $tbg1;
                    $tbg2 =  $tbg2;
                    $tbg3 =  $tbg3;
                    $tbg4 = $tbg4;
                    $tbg5 = $tbg5;
                    $tsbl = $tsbl;
                }
            }

            if ($pbg1 == 0 or $tbg1 == 0) {
                $data[$key]['data_ket'][$k] += ['avn1' => 0];
            } else {
                $hbg1 = $pbg1 / $tbg1;
                $data[$key]['data_ket'][$k] += ['avn1' => $hbg1];
            }
            if ($pbg2 == 0 or $tbg2 == 0) {
                $data[$key]['data_ket'][$k] += ['avn2' => 0];
            } else {
                $hbg2 = $pbg2 / $tbg2;
                $data[$key]['data_ket'][$k] += ['avn2' => $hbg2];
            }
            if ($pbg3 == 0 or $tbg3 == 0) {
                $data[$key]['data_ket'][$k] += ['avn3' => 0];
            } else {
                $hbg3 = $pbg3 / $tbg3;
                $data[$key]['data_ket'][$k] += ['avn3' => $hbg3];
            }
            if ($pbg4 == 0 or $tbg4 == 0) {
                $data[$key]['data_ket'][$k] += ['avn4' => 0];
            } else {
                $hbg4 = $pbg4 / $tbg4;
                $data[$key]['data_ket'][$k] += ['avn4' => $hbg4];
            }
            if ($pbg5 == 0 or $tbg5 == 0) {
                $data[$key]['data_ket'][$k] += ['avn5' => 0];
            } else {
                $hbg5 = $pbg5 / $tbg5;
                $data[$key]['data_ket'][$k] += ['avn5' => $hbg5];
            }

            $phi = 0;
            $phl = 0;
            $ptshi = 0;
            $m = $ta->num_rows - 1;
            foreach ($ta as $n => $pt1) {
                if ($w0 == '01') {
                    $tg = (float)$pt1['tgl1'];
                } elseif ($w0 == '02') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'];
                } elseif ($w0 == '03') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'];
                } elseif ($w0 == '04') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'];
                } elseif ($w0 == '05') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'];
                } elseif ($w0 == '06') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'];
                } elseif ($w0 == '07') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'];
                } elseif ($w0 == '08') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'];
                } elseif ($w0 == '09') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'];
                } elseif ($w0 == '10') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'];
                } elseif ($w0 == '11') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'];
                } elseif ($w0 == '12') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'];
                } elseif ($w0 == '13') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'];
                } elseif ($w0 == '14') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'];
                } elseif ($w0 == '15') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'];
                } elseif ($w0 == '16') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'];
                } elseif ($w0 == '17') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'];
                } elseif ($w0 == '18') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'];
                } elseif ($w0 == '19') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'];
                } elseif ($w0 == '20') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'];
                } elseif ($w0 == '21') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'];
                } elseif ($w0 == '22') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'];
                } elseif ($w0 == '23') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'];
                } elseif ($w0 == '24') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'];
                } elseif ($w0 == '25') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'];
                } elseif ($w0 == '26') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'];
                } elseif ($w0 == '27') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'];
                } elseif ($w0 == '28') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'];
                } elseif ($w0 == '29') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'];
                } elseif ($w0 == '30') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'];
                } elseif ($w0 == '31') {
                    $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'] + (float)$pt1['tgl31'];
                }
                if ($region == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
                    $phi += (float)$pt1[$ptg1];
                    $phl += (float)$pt1[$ptg2];
                    $ptshi += $tg;
                } elseif ($pt1['id_lokasi'] == $region) {
                    $phi += (float)$pt1[$ptg1];
                    $phl += (float)$pt1[$ptg2];
                    $ptshi += $tg;
                } elseif ($pt1['class'] == $region) {
                    $phi += (float)$pt1[$ptg1];
                    $phl += (float)$pt1[$ptg2];
                    $ptshi += $tg;
                } elseif ($pt1['id_region'] == $region) {
                    $phi += (float)$pt1[$ptg1];
                    $phl += (float)$pt1[$ptg2];
                    $ptshi += $tg;
                } elseif ($pt1['id_area'] == $region) {
                    $phi += (float)$pt1[$ptg1];
                    $phl += (float)$pt1[$ptg2];
                    $ptshi += $tg;
                } elseif (substr($pt1['estate'], 0, 4) == $region) {
                    $phi += (float)$pt1[$ptg1];
                    $phl += (float)$pt1[$ptg2];
                    $ptshi += $tg;
                }
                if ($n === $m) {
                    $phi = $phi * 1000;
                    $phl = $phl * 1000;
                    $ptshi = $ptshi * 1000;
                }
            }

            $thi = 0;
            $thl = 0;
            $tshi = 0;
            $mm = $tb->num_rows - 1;
            foreach ($tb as $nn => $pt2) {
                if ($w0 == '01') {
                    $tg = (float)$pt2['tgl1'];
                } elseif ($w0 == '02') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'];
                } elseif ($w0 == '03') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'];
                } elseif ($w0 == '04') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'];
                } elseif ($w0 == '05') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'];
                } elseif ($w0 == '06') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'];
                } elseif ($w0 == '07') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'];
                } elseif ($w0 == '08') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'];
                } elseif ($w0 == '09') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'];
                } elseif ($w0 == '10') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'];
                } elseif ($w0 == '11') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'];
                } elseif ($w0 == '12') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'];
                } elseif ($w0 == '13') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'];
                } elseif ($w0 == '14') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'];
                } elseif ($w0 == '15') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'];
                } elseif ($w0 == '16') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'];
                } elseif ($w0 == '17') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'];
                } elseif ($w0 == '18') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'];
                } elseif ($w0 == '19') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'];
                } elseif ($w0 == '20') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'];
                } elseif ($w0 == '21') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'];
                } elseif ($w0 == '22') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'];
                } elseif ($w0 == '23') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'];
                } elseif ($w0 == '24') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'];
                } elseif ($w0 == '25') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'] + (float)$pt2['tgl25'];
                } elseif ($w0 == '26') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'] + (float)$pt2['tgl25'] + (float)$pt2['tgl26'];
                } elseif ($w0 == '27') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'] + (float)$pt2['tgl25'] + (float)$pt2['tgl26'] + (float)$pt2['tgl27'];
                } elseif ($w0 == '28') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'] + (float)$pt2['tgl25'] + (float)$pt2['tgl26'] + (float)$pt2['tgl27'] + (float)$pt2['tgl28'];
                } elseif ($w0 == '29') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'] + (float)$pt2['tgl25'] + (float)$pt2['tgl26'] + (float)$pt2['tgl27'] + (float)$pt2['tgl28'] + (float)$pt2['tgl29'];
                } elseif ($w0 == '30') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'] + (float)$pt2['tgl25'] + (float)$pt2['tgl26'] + (float)$pt2['tgl27'] + (float)$pt2['tgl28'] + (float)$pt2['tgl29'] + (float)$pt2['tgl30'];
                } elseif ($w0 == '31') {
                    $tg = (float)$pt2['tgl1'] + (float)$pt2['tgl2'] + (float)$pt2['tgl3'] + (float)$pt2['tgl4'] + (float)$pt2['tgl5'] + (float)$pt2['tgl6'] + (float)$pt2['tgl7'] + (float)$pt2['tgl8'] + (float)$pt2['tgl9'] + (float)$pt2['tgl10'] + (float)$pt2['tgl11'] + (float)$pt2['tgl12'] + (float)$pt2['tgl13'] + (float)$pt2['tgl14'] + (float)$pt2['tgl15'] + (float)$pt2['tgl16'] + (float)$pt2['tgl17'] + (float)$pt2['tgl18'] + (float)$pt2['tgl19'] + (float)$pt2['tgl20'] + (float)$pt2['tgl21'] + (float)$pt2['tgl22'] + (float)$pt2['tgl23'] + (float)$pt2['tgl24'] + (float)$pt2['tgl25'] + (float)$pt2['tgl26'] + (float)$pt2['tgl27'] + (float)$pt2['tgl28'] + (float)$pt2['tgl29'] + (float)$pt2['tgl30'] + (float)$pt2['tgl31'];
                }
                if ($region == 'BGA' && ($pt2['id_lokasi'] == 'KALTENG' || $pt2['id_lokasi'] == 'KALBAR' || $pt2['id_lokasi'] == 'RIAU')) {
                    $thi += (float)$pt2[$ptg1];
                    $thl += (float)$pt2[$ptg2];
                    $tshi += $tg;
                } elseif ($pt2['id_lokasi'] == $region) {
                    $thi += (float)$pt2[$ptg1];
                    $thl += (float)$pt2[$ptg2];
                    $tshi += $tg;
                } elseif ($pt2['class'] == $region) {
                    $thi += (float)$pt2[$ptg1];
                    $thl += (float)$pt2[$ptg2];
                    $tshi += $tg;
                } elseif ($pt2['id_region'] == $region) {
                    $thi += (float)$pt2[$ptg1];
                    $thl += (float)$pt2[$ptg2];
                    $tshi += $tg;
                } elseif ($pt2['id_area'] == $region) {
                    $thi += (float)$pt2[$ptg1];
                    $thl += (float)$pt2[$ptg2];
                    $tshi += $tg;
                } elseif (substr($pt2['estate'], 0, 4) == $region) {
                    $thi += (float)$pt2[$ptg1];
                    $thl += (float)$pt2[$ptg2];
                    $tshi += $tg;
                }
                if ($nn === $mm) {
                    $thi = $thi;
                    $thl = $thl;
                    $tshi = $tshi;
                }
            }
            if ($phi == 0 or $thi == 0) {
                $hi = 0;
            } else {
                $hi = ($phi / $thi);
            }
            if ($phl == 0 or $thl == 0) {
                $hl = 0;
            } else {
                $hl = ($phl / $thl);
            }
            if ($ptshi == 0 or $tshi == 0) {
                $shi = 0;
                $data[$key]['data_ket'][$k] += ['shi' => $shi];
            } else {
                $shi = ($ptshi / $tshi);
                $data[$key]['data_ket'][$k] += ['shi' => $shi];
            }
            if (($psbl + $ptshi) == 0 or ($tsbl + $tshi) == 0) {
                $sbi = 0;
                //  $data[$key]['data_ket'][$k] += ['sbi' => $sbi];
            } else {
                $sbi = (($psbl + $ptshi) / ($tsbl + $tshi));
                //  $data[$key]['data_ket'][$k] += ['sbi' => $sbi];
            }
            if ($bln1 == 1) {
                $sbi = $ptshi / $tshi;
                $data[$key]['data_ket'][$k] += ['sbi' => $sbi];
            } else {
                $sbi = $sbi;
                $data[$key]['data_ket'][$k] += ['sbi' => $sbi];
            }

            if ($hi == 0 or $hl == 0) {
                $kurang = 0;
                $data[$key]['data_ket'][$k] += ['kurang' => $kurang];
            } else {
                $kurang = (($phi / $thi) - ($phl / $thl));
                $data[$key]['data_ket'][$k] += ['kurang' => $kurang];
            }

            if ($w0 <= 10) {
                $wa = 1;
                $wb = 10;
            } else {
                $wa = $w0 - 9;
                $wb = $w0;
            }
            for ($ms = $wa; $ms <= $wb; $ms++) {
                $pus = 'tgl' . $ms;

                $pjg = $tb->num_rows - 1;
                $tkp = 0;
                foreach ($tb as $kc => $cr) {
                    if ($region == 'BGA' && ($cr['id_lokasi'] == 'KALTENG' || $cr['id_lokasi'] == 'KALBAR' || $cr['id_lokasi'] == 'RIAU')) {
                        $tkp += (float)$cr[$pus];
                    } elseif ($cr['id_lokasi'] == $region) {
                        $tkp += (float)$cr[$pus];
                    } elseif ($cr['class'] == $region) {
                        $tkp += (float)$cr[$pus];
                    } elseif ($cr['id_region'] == $region) {
                        $tkp += (float)$cr[$pus];
                    } elseif ($cr['id_area'] == $region) {
                        $tkp += (float)$cr[$pus];
                    } elseif (substr($cr['estate'], 0, 4) == $region) {
                        $tkp += (float)$cr[$pus];
                    }

                    if ($kc === $pjg) {
                        $tkp = $tkp;
                    }
                }
                $pjng = $ta->num_rows - 1;
                $prd = 0;
                foreach ($ta as $kcc => $cr2) {
                    if ($region == 'BGA' && ($cr2['id_lokasi'] == 'KALTENG' || $cr2['id_lokasi'] == 'KALBAR' || $cr2['id_lokasi'] == 'RIAU')) {
                        $prd += (float) $cr2[$pus];
                    } elseif ($cr2['id_lokasi'] == $region) {
                        $prd += (float) $cr2[$pus];
                    } elseif ($cr2['class'] == $region) {
                        $prd += (float) $cr2[$pus];
                    } elseif ($cr2['id_region'] == $region) {
                        $prd += (float) $cr2[$pus];
                    } elseif ($cr2['id_area'] == $region) {
                        $prd += (float) $cr2[$pus];
                    } elseif (substr($cr2['estate'], 0, 4) == $region) {
                        $prd += (float) $cr2[$pus];
                    }

                    if ($kcc === $pjng) {
                        $prd = $prd;
                    }
                }
                // print_r([$prd]);
                if ($prd == 0 or $tkp == 0) {
                    $opt = 0;
                    $data[$key]['data_ket'][$k]['data_tgl'][] = ['lp' => $opt];
                } else {
                    $opt = round(($prd * 1000) / $tkp, 0);
                    if ($ms > $w0) {
                        $opt = '';
                    } else {
                        $opt = $opt;
                    }

                    $data[$key]['data_ket'][$k]['data_tgl'][] = ['lp' => $opt];
                }
            }
        } elseif ($fn2['ket'] == 'Produksi') {
            $jml = mysqli_num_rows($fr0);

            $y = $prod->num_rows - 1;
            $blprod = 0;
            foreach ($prod as $z => $val) {
                // 'LTGP','MHCK'
                if ($region == 'BGA' && ($val['id_lokasi'] == 'KALTENG' || $val['id_lokasi'] == 'KALBAR' || $val['id_lokasi'] == 'RIAU')) {
                    $blprod += (float)$val[$bi0];
                } elseif ($val['id_lokasi'] == $region) {
                    $blprod += (float)$val[$bi0];
                } elseif ($val['class'] == $region) {
                    $blprod += (float)$val[$bi0];
                } elseif ($val['id_region'] == $region) {
                    $blprod += (float)$val[$bi0];
                } elseif ($val['id_area'] == $region) {
                    $blprod += (float)$val[$bi0];
                } elseif (substr($val['estate'], 0, 4) == $region) {
                    $blprod += (float)$val[$bi0];
                } elseif ($val['estate'] == $region) {
                    $blprod += (float)$val[$bi0];
                }

                if ($z === $y) {
                    $prod_bln = $blprod;
                }
            }

            if ($prod_bln == 0 || $jml == 0) {
                $data[$key]['data_ket'][$k] += ['tgpn' => ''];
            } else {
                $prodtg = $prod_bln / $jml;
                $data[$key]['data_ket'][$k] += ['tgpn' => $prodtg];
            }
            $tg1 = 0;
            $tg2 = 0;
            $c = $ta->num_rows - 1;
            foreach ($ta as $d => $pt1) {
                if ($region == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
                    $tg1 += (float) $pt1[$ptg1];
                    $tg2 += (float) $pt1[$ptg2];
                } elseif ($pt1['id_lokasi'] == $region) {
                    $tg1 += (float) $pt1[$ptg1];
                    $tg2 += (float) $pt1[$ptg2];
                } elseif ($pt1['class'] == $region) {
                    $tg1 += (float) $pt1[$ptg1];
                    $tg2 += (float) $pt1[$ptg2];
                } elseif ($pt1['id_region'] == $region) {
                    $tg1 += (float) $pt1[$ptg1];
                    $tg2 += (float) $pt1[$ptg2];
                } elseif ($pt1['id_area'] == $region) {
                    $tg1 += (float) $pt1[$ptg1];
                    $tg2 += (float) $pt1[$ptg2];
                } elseif (substr($pt1['estate'], 0, 4) == $region) {
                    $tg1 += (float) $pt1[$ptg1];
                    $tg2 += (float) $pt1[$ptg2];
                } elseif ($pt1['estate'] == $region) {
                    $tg1 += (float) $pt1[$ptg1];
                    $tg2 += (float) $pt1[$ptg2];
                }
                if ($d == $c) {
                    $hi = $tg1;
                    $hl = $tg2;
                    // $data[$key] += ['hi' => $hi, 'hl' => $hl];
                }
            }

            if ($w0 <= 10) {
                $wa = 1;
                $wb = 10;
            } else {
                $wa = $w0 - 9;
                $wb = $w0;
            }


            for ($ms = $wa; $ms <= $wb; $ms++) {
                $prd = 'tgl' . $ms;
                if ($ms == 1) {
                    $m = 1;
                } else {
                    $m = $ms - 1;
                }
                $prds = 'tgl' . $m;

                $prd0 = 0;
                $prd1 = 0;
                $r = $ta->num_rows - 1;
                foreach ($ta as $s => $cr1) {
                    if ($region == 'BGA' && ($cr1['id_lokasi'] == 'KALTENG' || $cr1['id_lokasi'] == 'KALBAR' || $cr1['id_lokasi'] == 'RIAU')) {
                        if ($ms > $w0) {
                            $prd0 = '';
                            $prd1 = '';
                        } else {
                            $prd0 += (float) $cr1[$prd];
                            $prd1 += (float) $cr1[$prds];
                        }
                    } elseif ($cr1['id_lokasi'] == $region) {
                        if ($ms > $w0) {
                            $prd0 = '';
                            $prd1 = '';
                        } else {
                            $prd0 += (float) $cr1[$prd];
                            $prd1 += (float) $cr1[$prds];
                        }
                    } elseif ($cr1['class'] == $region) {
                        if ($ms > $w0) {
                            $prd0 = '';
                            $prd1 = '';
                        } else {
                            $prd0 += (float) $cr1[$prd];
                            $prd1 += (float) $cr1[$prds];
                        }
                    } elseif ($cr1['id_region'] == $region) {
                        if ($ms > $w0) {
                            $prd0 = '';
                            $prd1 = '';
                        } else {
                            $prd0 += (float) $cr1[$prd];
                            $prd1 += (float) $cr1[$prds];
                        }
                    } elseif ($cr1['id_area'] == $region) {
                        if ($ms > $w0) {
                            $prd0 = '';
                            $prd1 = '';
                        } else {
                            $prd0 += (float) $cr1[$prd];
                            $prd1 += (float) $cr1[$prds];
                        }
                    } elseif (substr($cr1['estate'], 0, 4) == $region) {
                        if ($ms > $w0) {
                            $prd0 = '';
                            $prd1 = '';
                        } else {
                            $prd0 += (float) $cr1[$prd];
                            $prd1 += (float) $cr1[$prds];
                        }
                    } elseif ($cr1['estate'] == $region) {
                        if ($ms > $w0) {
                            $prd0 = '';
                            $prd1 = '';
                        } else {
                            $prd0 += (float) $cr1[$prd];
                            $prd1 += (float) $cr1[$prds];
                        }
                    }

                    if ($s == $r) {
                        $prd2 = $prd0;
                        $prd3 = $prd1;
                        $data[$key]['data_ket'][$k]['data_tgl'][] = ['lp' => $prd2, 'lpm' => $prd3];
                    }
                }
            }
            $atisdh = 0;
            $ii = $ta->num_rows - 1;

            foreach ($ta as $jj => $pt23) {
                if ($w0 == '01') {
                    $tsdhi = (float) $pt23['tgl1'];
                } elseif ($w0 == '02') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'];
                } elseif ($w0 == '03') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'];
                } elseif ($w0 == '04') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'];
                } elseif ($w0 == '05') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'];
                } elseif ($w0 == '06') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'];
                } elseif ($w0 == '07') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'];
                } elseif ($w0 == '08') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'];
                } elseif ($w0 == '09') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'];
                } elseif ($w0 == '10') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'];
                } elseif ($w0 == '11') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'];
                } elseif ($w0 == '12') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'];
                } elseif ($w0 == '13') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'];
                } elseif ($w0 == '14') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'];
                } elseif ($w0 == '15') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'];
                } elseif ($w0 == '16') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'];
                } elseif ($w0 == '17') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'];
                } elseif ($w0 == '18') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'];
                } elseif ($w0 == '19') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'];
                } elseif ($w0 == '20') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'];
                } elseif ($w0 == '21') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'] + (float) $pt23['tgl21'];
                } elseif ($w0 == '22') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'] + (float) $pt23['tgl21'] + (float) $pt23['tgl22'];
                } elseif ($w0 == '23') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'] + (float) $pt23['tgl21'] + (float) $pt23['tgl22'] + (float) $pt23['tgl23'];
                } elseif ($w0 == '24') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'] + (float) $pt23['tgl21'] + (float) $pt23['tgl22'] + (float) $pt23['tgl23'] + (float) $pt23['tgl24'];
                } elseif ($w0 == '25') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'] + (float) $pt23['tgl21'] + (float) $pt23['tgl22'] + (float) $pt23['tgl23'] + (float) $pt23['tgl24'] + (float) $pt23['tgl25'];
                } elseif ($w0 == '26') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'] + (float) $pt23['tgl21'] + (float) $pt23['tgl22'] + (float) $pt23['tgl23'] + (float) $pt23['tgl24'] + (float) $pt23['tgl25'] + (float) $pt23['tgl26'];
                } elseif ($w0 == '27') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'] + (float) $pt23['tgl21'] + (float) $pt23['tgl22'] + (float) $pt23['tgl23'] + (float) $pt23['tgl24'] + (float) $pt23['tgl25'] + (float) $pt23['tgl26'] + (float) $pt23['tgl27'];
                } elseif ($w0 == '28') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'] + (float) $pt23['tgl21'] + (float) $pt23['tgl22'] + (float) $pt23['tgl23'] + (float) $pt23['tgl24'] + (float) $pt23['tgl25'] + (float) $pt23['tgl26'] + (float) $pt23['tgl27'] + (float) $pt23['tgl28'];
                } elseif ($w0 == '29') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'] + (float) $pt23['tgl21'] + (float) $pt23['tgl22'] + (float) $pt23['tgl23'] + (float) $pt23['tgl24'] + (float) $pt23['tgl25'] + (float) $pt23['tgl26'] + (float) $pt23['tgl27'] + (float) $pt23['tgl28'] + (float) $pt23['tgl29'];
                } elseif ($w0 == '30') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'] + (float) $pt23['tgl21'] + (float) $pt23['tgl22'] + (float) $pt23['tgl23'] + (float) $pt23['tgl24'] + (float) $pt23['tgl25'] + (float) $pt23['tgl26'] + (float) $pt23['tgl27'] + (float) $pt23['tgl28'] + (float) $pt23['tgl29'] + (float) $pt23['tgl30'];
                } elseif ($w0 == '31') {
                    $tsdhi = (float) $pt23['tgl1'] + (float) $pt23['tgl2'] + (float) $pt23['tgl3'] + (float) $pt23['tgl4'] + (float) $pt23['tgl5'] + (float) $pt23['tgl6'] + (float) $pt23['tgl7'] + (float) $pt23['tgl8'] + (float) $pt23['tgl9'] + (float) $pt23['tgl10'] + (float) $pt23['tgl11'] + (float) $pt23['tgl12'] + (float) $pt23['tgl13'] + (float) $pt23['tgl14'] + (float) $pt23['tgl15'] + (float) $pt23['tgl16'] + (float) $pt23['tgl17'] + (float) $pt23['tgl18'] + (float) $pt23['tgl19'] + (float) $pt23['tgl20'] + (float) $pt23['tgl21'] + (float) $pt23['tgl22'] + (float) $pt23['tgl23'] + (float) $pt23['tgl24'] + (float) $pt23['tgl25'] + (float) $pt23['tgl26'] + (float) $pt23['tgl27'] + (float) $pt23['tgl28'] + (float) $pt23['tgl29'] + (float) $pt23['tgl30'] + (float) $pt23['tgl31'];
                }

                if ($region == 'BGA' && ($pt23['id_lokasi'] == 'KALTENG' || $pt23['id_lokasi'] == 'KALBAR' || $pt23['id_lokasi'] == 'RIAU')) {
                    $atisdh += $tsdhi;
                } elseif ($pt23['id_lokasi'] == $region) {
                    $atisdh += $tsdhi;
                } elseif ($pt23['class'] == $region) {
                    $atisdh += $tsdhi;
                } elseif ($pt23['id_region'] == $region) {
                    $atisdh += $tsdhi;
                } elseif ($pt23['id_area'] == $region) {
                    $atisdh += $tsdhi;
                } elseif (substr($pt23['estate'], 0, 4) == $region) {
                    $atisdh += $tsdhi;
                } elseif ($pt23['estate'] == $region) {
                    $atisdh += $tsdhi;
                }

                if ($jj == $ii) {
                    $atisdhi = $atisdh;
                    $data[$key]['data_ket'][$k] += ['shi' => $atisdhi];
                }
            }

            $pb1 = 0;
            $pb2 = 0;
            $pb3 = 0;
            $pb4 = 0;
            $pb5 = 0;
            $atisdb = 0;
            $mm = $Fatila->num_rows - 1;
            foreach ($Fatila as $nn => $pt56) {
                if ($bln1 == '1') {
                    $sbl = '';
                } elseif ($bln1 == '2') {
                    $sbl = (float) $pt56['b1'];
                } elseif ($bln1 == '3') {
                    $sbl = (float) $pt56['b1'] + (float) $pt56['b2'];
                } elseif ($bln1 == '4') {
                    $sbl = (float) $pt56['b1'] + (float) $pt56['b2'] + (float) $pt56['b3'];
                } elseif ($bln1 == '5') {
                    $sbl = (float) $pt56['b1'] + (float) $pt56['b2'] + (float) $pt56['b3'] + (float) $pt56['b4'];
                } elseif ($bln1 == '6') {
                    $sbl = (float) $pt56['b1'] + (float) $pt56['b2'] + (float) $pt56['b3'] + (float) $pt56['b4'] + (float) $pt56['b5'];
                } elseif ($bln1 == '7') {
                    $sbl = (float) $pt56['b1'] + (float) $pt56['b2'] + (float) $pt56['b3'] + (float) $pt56['b4'] + (float) $pt56['b5'] + (float) $pt56['b6'];
                } elseif ($bln1 == '8') {
                    $sbl = (float) $pt56['b1'] + (float) $pt56['b2'] + (float) $pt56['b3'] + (float) $pt56['b4'] + (float) $pt56['b5'] + (float) $pt56['b6'] + (float) $pt56['b7'];
                } elseif ($bln1 == '9') {
                    $sbl = (float) $pt56['b1'] + (float) $pt56['b2'] + (float) $pt56['b3'] + (float) $pt56['b4'] + (float) $pt56['b5'] + (float) $pt56['b6'] + (float) $pt56['b7'] + (float) $pt56['b8'];
                } elseif ($bln1 == '10') {
                    $sbl = (float) $pt56['b1'] + (float) $pt56['b2'] + (float) $pt56['b3'] + (float) $pt56['b4'] + (float) $pt56['b5'] + (float) $pt56['b6'] + (float) $pt56['b7'] + (float) $pt56['b8'] + (float) $pt56['b9'];
                } elseif ($bln1 == '11') {
                    $sbl = (float) $pt56['b1'] + (float) $pt56['b2'] + (float) $pt56['b3'] + (float) $pt56['b4'] + (float) $pt56['b5'] + (float) $pt56['b6'] + (float) $pt56['b7'] + (float) $pt56['b8'] + (float) $pt56['b9'] + (float) $pt56['b10'];
                } elseif ($bln1 == '12') {
                    $sbl = (float) $pt56['b1'] + (float) $pt56['b2'] + (float) $pt56['b3'] + (float) $pt56['b4'] + (float) $pt56['b5'] + (float) $pt56['b6'] + (float) $pt56['b7'] + (float) $pt56['b8'] + (float) $pt56['b9'] + (float) $pt56['b10'] + (float) $pt56['b11'];
                }

                if ($region == 'BGA' && ($pt56['id_lokasi'] == 'KALTENG' || $pt56['id_lokasi'] == 'KALBAR' || $pt56['id_lokasi'] == 'RIAU')) {
                    $pb1 += (float)$pt56[$bg1];
                    $pb2 += (float)$pt56[$bg2];
                    $pb3 += (float)$pt56[$bg3];
                    $pb4 += (float)$pt56[$bg4];
                    $pb5 += (float)$pt56[$bg5];
                    $atisdb += $sbl;
                } elseif ($pt56['id_lokasi'] == $region) {
                    $pb1 += (float)$pt56[$bg1];
                    $pb2 += (float)$pt56[$bg2];
                    $pb3 += (float)$pt56[$bg3];
                    $pb4 += (float)$pt56[$bg4];
                    $pb5 += (float)$pt56[$bg5];
                    $atisdb += $sbl;
                } elseif ($pt56['class'] == $region) {
                    $pb1 += (float)$pt56[$bg1];
                    $pb2 += (float)$pt56[$bg2];
                    $pb3 += (float)$pt56[$bg3];
                    $pb4 += (float)$pt56[$bg4];
                    $pb5 += (float)$pt56[$bg5];
                    $atisdb += $sbl;
                } elseif ($pt56['id_region'] == $region) {
                    $pb1 += (float)$pt56[$bg1];
                    $pb2 += (float)$pt56[$bg2];
                    $pb3 += (float)$pt56[$bg3];
                    $pb4 += (float)$pt56[$bg4];
                    $pb5 += (float)$pt56[$bg5];
                    $atisdb += $sbl;
                } elseif ($pt56['id_area'] == $region) {
                    $pb1 += (float)$pt56[$bg1];
                    $pb2 += (float)$pt56[$bg2];
                    $pb3 += (float)$pt56[$bg3];
                    $pb4 += (float)$pt56[$bg4];
                    $pb5 += (float)$pt56[$bg5];
                    $atisdb += $sbl;
                } elseif (substr($pt56['estate'], 0, 4) == $region) {
                    $pb1 += (float)$pt56[$bg1];
                    $pb2 += (float)$pt56[$bg2];
                    $pb3 += (float)$pt56[$bg3];
                    $pb4 += (float)$pt56[$bg4];
                    $pb5 += (float)$pt56[$bg5];
                    $atisdb += $sbl;
                } elseif ($pt56['estate'] == $region) {
                    $pb1 += (float)$pt56[$bg1];
                    $pb2 += (float)$pt56[$bg2];
                    $pb3 += (float)$pt56[$bg3];
                    $pb4 += (float)$pt56[$bg4];
                    $pb5 += (float)$pt56[$bg5];
                    $atisdb += $sbl;
                }
                if ($nn == $mm) {
                    $atisdbl = $atisdb;
                    $data[$key]['data_ket'][$k] += ['avn1' => $pb1, 'avn2' => $pb2, 'avn3' => $pb3, 'avn4' => $pb4, 'avn5' => $pb5];
                }
            }
            if ($hi == 0 or $hl == 0) {
                $kurang = 0;
            } else {
                $kurang = ($hi - $hl);
            }
            $atisdbi = $atisdbl + $atisdhi;
            $data[$key]['data_ket'][$k] += ['kurang' => $kurang, 'sbi' => $atisdbi];
        }
    }
}


foreach ($data as $key => $row) {
    $style = strukturColor($key, $row['nama_region'], $pu, 'strong');
    $bb = $style['bb'];
    $tebal = $style['tebal'];

    $count = count($row['data_ket']) + 1;
    $htmlContent .= ' </tbody>';

    $htmlContent .= '<tr class="' . $tebal . '" style="border: 1px solid black">';
    $htmlContent .= '<td style="position: sticky; left: 0; z-index: 0; vertical-align: middle; text-align: center; background-color: ' . $bb . ';" class="td1 ' . ($count > 3 ? 'text1' : '') . ' text-center" rowspan="' . $count . '">' . uk($row['nama_region']) . '</td>';


    foreach ($row['data_ket'] as $r) {
        if ($r['kurang'] < 0) {
            $fp0 = '#FFF';
            $wp0 = '#F00';
        } elseif ($r['kurang'] > 0) {
            $fp0 = '#000';
            $wp0 = '#0F0';
        } //biru
        else {
            $fp0 = '#FFF';
            $wp0 = '';
        }

        $htmlContent .= '<tr>';
        $htmlContent .= '<td class="td2 ' . ($r['ket'] == 'Produksi' ? 'fw-bold' : '') . '" style="z-index: 0;vertical-align: middle; text-align: left; background-color: ' . $bb . ';">' . $r['ket'] . '</td>';
        $htmlContent .= '<td class="td3 ' . $tebal . '" style="z-index: 0;vertical-align: middle; text-align: center; background-color: ' . $bb . ';">' . $r['satuan'] . '</td>';


        $htmlContent .= '<td class="' . $tebal . '" style="z-index:0;vertical-align:middle;text-align:right;color:#03F;background-color:' . $bb . '">';
        if ($r['ket'] === '% HKE Pemanen') {
            $htmlContent .= $r['tgpn'] == 0 ? '' : number_format($r['tgpn'], 2, ',', '.');
        } else {
            $htmlContent .= $r['tgpn'] == 0 ? '' : number_format($r['tgpn'], 0, ',', '.');
        }
        $htmlContent .= '</td>';

        $htmlContent .= '<td class="' . $tebal . '" style="vertical-align:middle;text-align:right;background-color:' . $bb . '">';
        if ($r['ket'] === '% HKE Pemanen') {
            $htmlContent .= $r['avn1'] == 0 ? '' : number_format($r['avn1'], 2, ',', '.');
        } else {
            $htmlContent .= $r['avn1'] == 0 ? '' : number_format($r['avn1'], 0, ',', '.');
        }
        $htmlContent .= '</td>';

        $htmlContent .= '<td class="' . $tebal . '" style="vertical-align:middle;text-align:right;background-color:' . $bb . '">';
        if ($r['ket'] === '% HKE Pemanen') {
            $htmlContent .= $r['avn2'] == 0 ? '' : number_format($r['avn2'], 2, ',', '.');
        } else {
            $htmlContent .= $r['avn2'] == 0 ? '' : number_format($r['avn2'], 0, ',', '.');
        }
        $htmlContent .= '</td>';

        $htmlContent .= '<td class="' . $tebal . '" style="vertical-align:middle;text-align:right;background-color:' . $bb . '">';
        if ($r['ket'] === '% HKE Pemanen') {
            $htmlContent .= $r['avn3'] == 0 ? '' : number_format($r['avn3'], 2, ',', '.');
        } else {
            $htmlContent .= $r['avn3'] == 0 ? '' : number_format($r['avn3'], 0, ',', '.');
        }
        $htmlContent .= '</td>';

        $htmlContent .= '<td class="' . $tebal . '" style="vertical-align:middle;text-align:right;background-color:' . $bb . '">';
        if ($r['ket'] === '% HKE Pemanen') {
            $htmlContent .= $r['avn4'] == 0 ? '' : number_format($r['avn4'], 2, ',', '.');
        } else {
            $htmlContent .= $r['avn4'] == 0 ? '' : number_format($r['avn4'], 0, ',', '.');
        }
        $htmlContent .= '</td>';

        $htmlContent .= '<td class="' . $tebal . '" style="vertical-align:middle;text-align:right;background-color:' . $bb . '">';
        if ($r['ket'] === '% HKE Pemanen') {
            $htmlContent .= $r['avn5'] == 0 ? '' : number_format($r['avn5'], 2, ',', '.');
        } else {
            $htmlContent .= $r['avn5'] == 0 ? '' : number_format($r['avn5'], 0, ',', '.');
        }
        $htmlContent .= '</td>';

        foreach ($r['data_tgl'] as $r2) {
            if ($r2['lp'] < $r2['lpm'] and $r2['lp'] <> 0) {
                $merah = '#F00';
            } elseif ($r2['lp'] == 0) {
                $merah = '#FFF';
            } else {
                $merah = '';
            }
            $htmlContent .= '<td class="' . $tebal . '" style="vertical-align:middle;text-align:right;color:' . ($r2['lp'] < $r2['lpm'] ? '#F00' : '') . ';background-color:' . $bb . '">';
            if ($r['ket'] === '% HKE Pemanen') {
                $htmlContent .= $r2['lp'] == 0 ? '' : number_format($r2['lp'], 2, ',', '.');
            } else {
                $htmlContent .= $r2['lp'] == 0 ? '' : number_format($r2['lp'], 0, ',', '.');
            }
            $htmlContent .= '</td>';
        }

        $htmlContent .= '<td class="' . $tebal . '" style="font-size:20px;vertical-align:middle;text-align:center;background-color:' . $bb . ';color:' . ($r['kurang'] > 0 ? '#0F0' : '#F00') . '">';
        if ($r['kurang'] > 0) {
            $htmlContent .= '▲';
        } elseif ($r['kurang'] < 0) {
            $htmlContent .= '▼';
        }
        $htmlContent .= '</td>';

        $htmlContent .= '<td class="' . $tebal . '" style="vertical-align:middle;text-align:right;background-color:' . $bb . ';background-color:' . $wp0 . ';color:' . $fp0 . '">';
        if ($r['ket'] === '% HKE Pemanen') {
            $htmlContent .= $r['kurang'] == 0 ? '' : number_format($r['kurang'], 2, ',', '.');
        } else {
            $htmlContent .= $r['kurang'] == 0 ? '' : number_format($r['kurang'], 0, ',', '.');
        }
        $htmlContent .= '</td>';

        $htmlContent .= '<td class="' . $tebal . '" style="vertical-align:middle;text-align:right;background-color:' . $bb . '">';
        if ($r['ket'] === '% HKE Pemanen') {
            $htmlContent .= $r['shi'] == 0 ? '' : number_format($r['shi'], 2, ',', '.');
        } else {
            $htmlContent .= $r['shi'] == 0 ? '' : number_format($r['shi'], 0, ',', '.');
        }
        $htmlContent .= '</td>';

        $htmlContent .= '<td class="' . $tebal . '" style="vertical-align:middle;text-align:right;background-color:' . $bb . '">';
        if ($r['ket'] === '% HKE Pemanen') {
            $htmlContent .= $r['sbi'] == 0 ? '' : number_format($r['sbi'], 2, ',', '.');
        } else {
            $htmlContent .= $r['sbi'] == 0 ? '' : number_format($r['sbi'], 0, ',', '.');
        }
        $htmlContent .= '</td>';

        $htmlContent .= '</tr>';
    }

    $htmlContent .= '</tr>';
    // End of the loop for each row
}
$htmlContent .= '</table>
</div>';
function sendDataChunk($data)
{
    echo $data;
    ob_flush();
    flush();
}
header("Content-Length: " . strlen($htmlContent));
ob_flush();
flush();
$totalSize = strlen($htmlContent);
$initialChunkSize = 10000;

$dynamicChunkSize = max(1000, min($initialChunkSize, round($totalSize / 10)));
header("Content-Length: " . $totalSize);

// Send the response in chunks
for ($i = 0; $i < $totalSize; $i += $dynamicChunkSize) {
    $chunk = substr($htmlContent, $i, $dynamicChunkSize);
    echo $chunk;
    ob_flush();
    flush();
    // Sleep to simulate processing time for each chunk
    usleep(100000); // Adjust this value as needed
}

if (function_exists('fastcgi_finish_request')) {
    fastcgi_finish_request();
}
