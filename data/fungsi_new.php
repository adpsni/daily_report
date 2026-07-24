<?php

error_reporting(0);
$time_sekarang = time();

function run_query($conn, $sql)
{
    $start = microtime(true);
    $result = mysqli_query($conn, $sql);
    $end = microtime(true);
    $time = $end - $start;

    file_put_contents('query_log.txt', date('Y-m-d H:i:s') . " | " . round($time, 4) . "s | " . $sql . "\n", FILE_APPEND);

    return $result;
}
function timeTrack($label, $start)
{
    $elapsed = microtime(true) - $start;
    echo date('Y-m-d H:i:s') . " | $label - " . round($elapsed, 4) . "s<br>";
    return $elapsed;
}


function get_bg_bln($bln1, $jumlah)
{
    $base_bg = ['b1', 'b2', 'b3', 'b4', 'b5', 'b6', 'b7', 'b8', 'b9', 'b10', 'b11', 'b12'];

    $bg1 = $bg2 = $bg3 = $bg4 = $bg5 = null;

    $index = $bln1 - 1;

    if ($index >= 0 && $index < 12) {
        // Atur background sesuai bulan
        for ($i = 0; $i < $jumlah; $i++) {
            if (isset($base_bg[$i])) {
                ${'bg' . ($i + 1)} = $base_bg[$i];
            }
        }
    }
    $hasil = [
        'bg1' => $bg1,
        'bg2' => $bg2,
        'bg3' => $bg3,
        'bg4' => $bg4,
        'bg5' => $bg5
    ];
    return $hasil;
}


function notif_dashboard_management_panen($data_region, $tbl, $tgl, $pu)
{
    $data = [];
    while ($a = mysqli_fetch_array($data_region)) {
        $length = $tbl->num_rows - 1;
        $lnk = 0;
        $found = false;

        foreach ($tbl as $k => $p) {
            if ($p['id_region'] == $a['nama_region']) {
                $lnk += (float)$p[$tgl];
                $found = true; // Tandai bahwa $p['id_area'] ditemukan
            }
            if ($k == $length) {
                $prd = $lnk;
                if ($prd > 0) {
                    $prd2 = 'ok';
                } else {
                    $prd2 = 'no';
                }
                if ($a['nama_region'] != 'REG9') {
                    array_push($data, ['nama_region' => $a['nama_region'], 'prd' => $prd2]);
                }
            }
        }

        if (!$found) {
            if ($a['nama_region'] != 'REG9') {
                array_push($data, ['nama_region' => $a['nama_region'], 'prd' => 'no']);
            }
        }
    }

    $x = [];
    foreach ($data as $k => $a) {
        $found = false;
        $prhi = 0;
        $long = $tbl->num_rows - 1;
        foreach ($tbl as $kk => $l) {
            if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
                if ($l['id_region'] == $a['nama_region'] && $a['prd'] == 'no') {
                    $status = $a['prd'];
                    $found = true;
                    array_push($x, $a['nama_region']);
                }
            } elseif ($l['id_lokasi'] == $pu) {
                if ($l['id_region'] == $a['nama_region'] && $a['prd'] == 'no') {
                    $status = $a['prd'];
                    $found = true;
                    array_push($x, $a['nama_region']);
                }
            } elseif ($l['class'] == $pu) {
                if ($l['id_region'] == $a['nama_region'] && $a['prd'] == 'no') {
                    $status = $a['prd'];
                    $found = true;
                    array_push($x, $a['nama_region']);
                }
            } elseif ($l['id_region'] == $pu) {
                if ($l['id_region'] == $a['nama_region'] && $a['prd'] == 'no') {
                    $status = $a['prd'];
                    $found = true;
                    array_push($x, $a['nama_region']);
                }
            } elseif ($l['id_area'] == $pu) {
                if ($l['id_area'] == $a['nama_region'] && $a['prd'] == 'no') {
                    $status = $a['prd'];
                    $found = true;
                    array_push($x, $a['nama_region']);
                }
            } elseif (substr($l['estate'], 0, 4) == $pu) {
                $prhi += (float)$l[$tgl];
                $found = true;
                if ($prhi == 0) {
                    array_push($x, $l['estate']);
                }
            } elseif ($l['estate'] == $pu) {
                $prhi += (float)$l[$tgl];
                $found = true;
                if ($prhi == 0) {
                    array_push($x, $l['estate']);
                }
            }
        }
        if (!$found && $a['prd'] == 'no') {
            array_push($x, $a['nama_region']);
        }
    }
    $hasil = count($x);
    return $hasil;
}
function field($unit)
{
    $field = '';
    if ($unit == 'Estate') {
        $field_monthly_target = "b.tahun, a.nama_provinsi as id_lokasi,a.cluster_region, a.class, a.nama_region as id_region,a.kelompok,a.status as status_region, b.unit, b.keterangan, b.id_detail, b.detail, b.areal, b.sat, b.b1,b.b2,b.b3,b.b4,b.b5,b.b6,b.b7,b.b8,b.b9,b.b10,b.b11,b.b12,b.total";

        $field_btech = "a.nama_provinsi as id_lokasi,a.cluster_region, a.class, a.nama_region as id_region, a.kelompok, a.status as status_region, b.ticket, b.nospb, b.transaksi, b.datein, b.dateout, b.mill, b.traksi, b.estate, b.status, b.kendaraan, b.driver, b.jjg, b.wei1st,b.wei2nd,b.netto,b.int_ext,b.jam,b.status_wb";

        $field_harian = "b.tahun, b.periode, a.nama_provinsi as id_lokasi,a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.ket, b.id_detail, b.detail, b.status,b.tgl1,b.tgl2,b.tgl3,b.tgl4,b.tgl5,b.tgl6,b.tgl7,b.tgl8,b.tgl9,b.tgl10,b.tgl11,b.tgl12,b.tgl13,b.tgl14,b.tgl15,b.tgl16,b.tgl17,b.tgl18,b.tgl19,b.tgl20,b.tgl21,b.tgl22,b.tgl23,b.tgl24,b.tgl25,b.tgl26,b.tgl27,b.tgl28,b.tgl29,b.tgl30,b.tgl31,b.total";

        $field_bulanan = "b.tahun, a.nama_provinsi as id_lokasi,a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.estate, b.ket, b.id_detail, b.detail, b.status,b.b1,b.b2,b.b3,b.b4,b.b5,b.b6,b.b7,b.b8,b.b9,b.b10,b.b11,b.b12";

        $field_kom_kanban = 'b.tahun, b.periode, a.nama_provinsi as id_lokasi, a.cluster_region, a.class, a.nama_region as id_region, a.kelompok, a.status as status_region, b.pks as mill,b.estate, b.divisi, b.jarak_pks, b.rut, b.luas_tsm, b.target_harian,b.jamke_1,b.jamke_2,b.jamke_3,b.jamke_4,b.jamke_5,b.jamke_6,b.jamke_7,b.jamke_8,b.jamke_9,b.jamke_10,b.jamke_11,b.jamke_12,b.jamke_13,b.jamke_14';

        $field = ['hari' => $field_harian, 'bulan' => $field_bulanan, 'field_btech' => $field_btech, 'field_monthly_target' => $field_monthly_target, 'kom_kanban' => $field_kom_kanban];
    } elseif ($unit == 'Mill') {
        $field_btech = "a.nama_provinsi as id_lokasi,a.cluster_region, a.class, a.nama_region as id_region, a.kelompok, a.status as status_region, b.ticket, b.nospb, b.transaksi, b.datein, b.dateout, b.mill, b.traksi, b.estate, b.status, b.kendaraan, b.driver, b.jjg, b.wei1st,b.wei2nd,b.netto,b.int_ext,b.jam,b.status_wb";

        $field_mill_bgt = 'b.tahun, a.nama_provinsi as id_lokasi, a.cluster_region, a.class, a.nama_region as id_region,a.kelompok,a.status as status_region, b.mill,b.ket, b.id_detail, b.detail,b.budget';

        $field_hari_tbl_external = 'b.tahun, b.periode, a.nama_provinsi as id_lokasi,a.cluster_region, a.class, a.nama_region as id_region,a.kelompok,a.status as status_region, b.mill, b.detail,b.tgl1,b.tgl2,b.tgl3,b.tgl4,b.tgl5,b.tgl6,b.tgl7,b.tgl8,b.tgl9,b.tgl10,b.tgl11,b.tgl12,b.tgl13,b.tgl14,b.tgl15,b.tgl16,b.tgl17,b.tgl18,b.tgl19,b.tgl20,b.tgl21,b.tgl22,b.tgl23,b.tgl24,b.tgl25,b.tgl26,b.tgl27,b.tgl28,b.tgl29,b.tgl30,b.tgl31,b.total';

        $field_harian = 'b.tahun, b.periode, a.nama_provinsi as id_lokasi, a.cluster_region, a.class, a.nama_region as id_region, a.kelompok, a.status as status_region, b.mill,b.ket, b.id_detail, b.detail,b.tgl1,b.tgl2,b.tgl3,b.tgl4,b.tgl5,b.tgl6,b.tgl7,b.tgl8,b.tgl9,b.tgl10,b.tgl11,b.tgl12,b.tgl13,b.tgl14,b.tgl15,b.tgl16,b.tgl17,b.tgl18,b.tgl19,b.tgl20,b.tgl21,b.tgl22,b.tgl23,b.tgl24,b.tgl25,b.tgl26,b.tgl27,b.tgl28,b.tgl29,b.tgl30,b.tgl31,b.total';

        $field_kom_kanban = 'b.tahun, b.periode, a.nama_provinsi as id_lokasi, a.cluster_region, a.class, a.nama_region as id_region, a.kelompok, a.status as status_region, b.pks as mill,b.estate, b.divisi, b.jarak_pks, b.rut, b.luas_tsm, b.target_harian,b.jamke_1,b.jamke_2,b.jamke_3,b.jamke_4,b.jamke_5,b.jamke_6,b.jamke_7,b.jamke_8,b.jamke_9,b.jamke_10,b.jamke_11,b.jamke_12,b.jamke_13,b.jamke_14';

        $field_bulanan = "b.tahun, a.nama_provinsi as id_lokasi, a.cluster_region,a.class,a.nama_region as id_region,a.kelompok,a.status as status_region, b.mill, b.ket, b.id_detail, b.detail, b.b1,b.b2,b.b3,b.b4,b.b5,b.b6,b.b7,b.b8,b.b9,b.b10,b.b11,b.b12";

        $field = ['hari' => $field_harian, 'hari_tbl_external' => $field_hari_tbl_external, 'field_btech' => $field_btech, 'field_mill_bgt' => $field_mill_bgt, 'bulan' => $field_bulanan, 'kom_kanban' => $field_kom_kanban];
    } elseif ($unit == 'Traksi') {
        $master_kendaraan  = "a.nama_provinsi as id_lokasi,a.cluster_region, a.class, a.nama_region as id_region,a.kelompok,a.status as status_region, b.id, b.tgl_transaksi, b.status, b.user, b.traksi, b.kode_io, b.unit_pemilik, b.pt_pemilik, b.tahun_perolehan, b.asset, b.no_equipment, b.tagging_kode, b.kepemilikan, b.operator, b.nik, b.tmk, b.jabatan, b.no_sim, b.masa_berlaku, b.system_id, b.kategori, b.jenis_unit, b.merk, b.kapasitas, b.model_unit, b.type_engine, b.status_unit, b.no_mesin, b.no_rangka, b.no_serial, b.deskripsi, b.no_polisi, b.no_bpkb, b.jt_pajak, b.jt_stnk, b.jt_kir, b.unit_alokasi, b.pt_alokasi, b.area_alokasi, b.region_alokasi, b.divisi_alokasi, b.pic_alokasi, b.kondisi, b.foto_depan, b.foto_samping, b.versi_apk, b.update_date, b.gps, b.keterangan, b.status_mandatory, b.status_all, b.posting";

        $carlog_validasi  = "a.nama_provinsi as id_lokasi,a.cluster_region, a.class, a.nama_region as id_region,a.kelompok,a.status as status_region, b.id, b.tgl_transaksi, b.tgl, b.traksi, b.gkp, b.kode, b.no_io, b.nik, b.driver, b.jam_awal, b.jam_ahir, b.total_jam, b.dari, b.tujuan, b.hm_awal, b.hm_ahir, b.total_hm, b.kelompok_angkut, b.activity_sparta, b.activity, b.keperluan, b.output, b.sat, b.konversi, b.blok, b.estate, b.divisi, b.status, b.nama_simpan, b.tgl_simpan, b.comp_simpan, b.ip_simpan, b.nama_edit, b.tgl_edit, b.comp_edit, b.ip_edit, b.nama_reject, b.tgl_reject, b.comp_reject, b.ip_reject, b.reject, b.ket_reject, b.user_delete, b.tgl_delete, b.ip_delete, b.comp_delete, b.nama_posting, b.tgl_posting, b.comp_posting, b.ip_posting, b.barcode, b.closing";

        $alat_berat  = "a.nama_provinsi as id_lokasi,a.cluster_region, a.class, a.nama_region as id_region,a.kelompok,a.status as status_region, b.id, b.no_referensi, b.tgl, b.traksi, b.no_io, b.nik, b.driver, b.nik_helper, b.nama_helper, b.jam_awal, b.jam_ahir, b.total_jam, b.hm_awal, b.hm_ahir, b.total_hm, b.activity_sparta, b.activity, b.detail_activity, b.keperluan, b.detail_keperluan, b.output, b.sat, b.estate, b.divisi, b.blok, b.status, b.nama_simpan, b.tgl_simpan, b.comp_simpan, b.ip_simpan, b.nama_edit, b.tgl_edit, b.comp_edit, b.ip_edit, b.nama_posting, b.tgl_posting, b.comp_posting, b.ip_posting, b.nama_reject, b.tgl_reject, b.comp_reject, b.ip_reject, b.reject, b.ket_reject, b.user_delete, b.tgl_delete, b.ip_delete, b.comp_delete, b.nama_validasi, b.tgl_validasi, b.comp_validasi, b.ip_validasi, b.foto_km, b.foto_output, b.keterangan, b.gps, b.status_bps, b.action_bps";

        $traksi_harian = "b.tahun, b.periode, a.nama_provinsi as id_lokasi,a.cluster_region, a.class, a.nama_region as id_region,a.kelompok,a.status as status_region, b.traksi, b.status, b.jenis_aktivitas, b.jenis_kendaraan, b.ket, b.satuan, b.tgl1, b.tgl2, b.tgl3, b.tgl4, b.tgl5, b.tgl6, b.tgl7, b.tgl8, b.tgl9, b.tgl10, b.tgl11, b.tgl12, b.tgl13, b.tgl14, b.tgl15, b.tgl16, b.tgl17, b.tgl18, b.tgl19, b.tgl20, b.tgl21, b.tgl22, b.tgl23, b.tgl24, b.tgl25, b.tgl26, b.tgl27, b.tgl28, b.tgl29, b.tgl30, b.tgl31 ";

        $field = ['master_kendaraan' => $master_kendaraan, 'carlog_validasi' => $carlog_validasi, 'alat_berat' => $alat_berat, 'traksi_harian' => $traksi_harian];
    }

    return $field;
}
function get_mill($pu)
{
    include 'conn.php';
    $tahun_sekarang = date('Y');
    $where = '';
    if ($pu == 'BGA') {
        $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun='$tahun_sekarang' AND kelompok='MILL' AND status = 'Y'");
        $where = "a.nama_provinsi>''";
    } elseif ($pu == 'KALTENG' or $pu == 'KALBAR'  or $pu == 'RIAU') {
        $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun='$tahun_sekarang' AND nama_provinsi='$pu' AND kelompok='MILL' AND status = 'Y'");
        $where = "a.nama_provinsi='$pu'";
    } elseif (substr($pu, 0, 3) == 'MDO') {
        $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun='$tahun_sekarang' AND class='$pu' AND kelompok='MILL' AND status = 'Y'");
        $where = "a.class='$pu'";
    } elseif (substr($pu, 0, 3) == 'REG') {
        $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun='$tahun_sekarang' AND nama_region='$pu' AND kelompok='MILL' AND status = 'Y'");
        $where = "a.nama_region='$pu'";
    } elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
        $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun='$tahun_sekarang' AND LEFT(nama_unit, 4) = '$pu' AND kelompok='MILL' AND status = 'Y'");
        $where = "LEFT(nama_unit,4)='$pu'";
    }

    if ($db_unit->num_rows > 0) {
        $rg = order_unit_mill($pu, $db_unit);
    }
    return ['data_region' => $rg, 'where' => $where];
}
function get_estate($pu)
{
    include 'conn.php';
    $tahun_sekarang = date('Y');
    $where = '';
    if ($pu == 'BGA') {
        $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate'  AND status = 'Y' ORDER BY id_region");
        $where = "a.nama_provinsi>''";
    } elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
        $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND nama_provinsi='$pu' AND kelompok='Estate' AND status = 'Y'");
        $where = "a.nama_provinsi='$pu'";
    } elseif (substr($pu, 0, 3) == 'MDO') {
        $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND class='$pu' AND kelompok='Estate' AND status = 'Y' ");
        $where = "a.class='$pu'";
    } elseif (substr($pu, 0, 3) == 'REG') {
        $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND nama_region='$pu' AND (kelompok='Estate' or kelompok='Divisi') AND status = 'Y'");
        $where = "a.nama_region='$pu'";
    } elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
        $db_unit = mysqli_query($conn_master, "SELECT* FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND LEFT(nama_unit, 4) = '$pu' AND (kelompok='Estate' or kelompok='Divisi') AND status = 'Y'");
        $where = "LEFT(nama_unit,4)='$pu'";
    }
    if ($db_unit->num_rows > 0) {
        $rg = order_unit($pu, $db_unit);
    }
    return ['data_region' => $rg, 'where' => $where];
}
function all_estate($pu)
{
    include 'conn.php';
    $tahun_sekarang = date('Y');
    $where = '';
    $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate'  AND status = 'Y' ORDER BY id_region");
    $where = "a.nama_provinsi>''";

    if ($db_unit->num_rows > 0) {
        $rg = order_unit('All', $db_unit);
    }
    return ['data_region' => $rg, 'where' => $where];
}

function get_estate2($pu)
{
    include 'conn.php';
    $tahun_sekarang = date('Y');
    $where = '';
    if ($pu == 'BGA') {
        $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate'  AND status = 'Y' ORDER BY id_region");
        $db_unit2 = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate'  AND status = 'Y' ORDER BY id_region");
        $where = "a.nama_provinsi>''";
    } elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
        $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND nama_provinsi='$pu' AND kelompok='Estate'  AND status = 'Y'");
        $db_unit2 = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND nama_provinsi='$pu' AND kelompok='Estate'  AND status = 'Y'");
        $where = "a.nama_provinsi='$pu'";
    } elseif (substr($pu, 0, 3) == 'MDO') {
        $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '2025' AND class='$pu' AND kelompok='Estate' AND status = 'Y' ");
        $db_unit2 = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '2025' AND class='$pu' AND kelompok='Estate' AND status = 'Y' ");
        $where = "a.class='$pu'";
    } elseif (substr($pu, 0, 3) == 'REG') {
        $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND nama_region='$pu' AND (kelompok='Estate' or kelompok='Divisi') AND status = 'Y'");
        $db_unit2 = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND nama_region='$pu' AND (kelompok='Estate' or kelompok='Divisi') AND status = 'Y'");
        $where = "a.nama_region='$pu'";
    } elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
        $db_unit = mysqli_query($conn_master, "SELECT* FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND LEFT(nama_unit, 4) = '$pu' AND (kelompok='Estate' or kelompok='Divisi') AND status = 'Y'");
        $db_unit2 = mysqli_query($conn_master, "SELECT* FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND LEFT(nama_unit, 4) = '$pu' AND (kelompok='Estate' or kelompok='Divisi') AND status = 'Y'");
        $where = "LEFT(nama_unit,4)='$pu'";
    }
    if ($db_unit->num_rows > 0) {
        $rg = order_unit2($pu, $db_unit);
    }
    if ($db_unit2->num_rows > 0) {
        $kelompok_unit = kelompok_unit($pu, $db_unit2);
    }
    return ['data_region' => $rg, 'kelompok_unit' => $kelompok_unit, 'where' => $where];
}

function get_estate3($pu)
{
    include 'conn.php';
    $tahun_sekarang = date('Y');
    $where = '';
    if ($pu == 'BGA') {
        $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate'  AND status = 'Y' ORDER BY id_region");
        $where = "a.nama_provinsi>''";
    } elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
        $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND nama_provinsi='$pu' AND kelompok='Estate'  AND status = 'Y'");
        $where = "a.nama_provinsi='$pu'";
    } elseif (substr($pu, 0, 3) == 'MDO') {
        $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND class='$pu' AND kelompok='Estate' AND status = 'Y'");
        $where = "a.class='$pu'";
    } elseif (substr($pu, 0, 3) == 'REG') {
        $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND nama_region='$pu' AND (kelompok='Estate' or kelompok='Divisi') AND status = 'Y'");
        $where = "a.nama_region='$pu'";
    } elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
        $db_unit = mysqli_query($conn_master, "SELECT* FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND LEFT(nama_unit, 4) = '$pu' AND (kelompok='Estate' or kelompok='Divisi') AND status = 'Y'");
        $where = "LEFT(nama_unit,4)='$pu'";
    }
    if ($db_unit->num_rows > 0) {
        $rg = order_unit3($pu, $db_unit);
    }
    return ['data_region' => $rg, 'where' => $where];
}

function get_traksi($pu, $var)
{
    include 'conn.php';
    $tahun_sekarang = date('Y');
    $where = '';
    if ($pu == 'BGA') {
        $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun='$tahun_sekarang' AND kelompok='Traksi' AND status = 'Y'");
        $where = "a.nama_provinsi>''";
    } elseif (substr($pu, 0, 3) == 'RAY') {
        $prov = str_replace('_', ' ', $pu);
        $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun='$tahun_sekarang' AND nama_provinsi='$prov' AND kelompok='Traksi' AND status = 'Y'");
        $where = "a.nama_provinsi='$prov'";
    } elseif (substr($pu, 0, 3) == 'MDO') {
        $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun='$tahun_sekarang' AND class='$pu' AND kelompok='Traksi' AND status = 'Y'");
        $where = "a.class='$pu'";
    } elseif (substr($pu, 0, 3) == 'REG') {
        $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun='$tahun_sekarang' AND nama_region='$pu' AND kelompok='Traksi' AND status = 'Y'");
        $where = "a.nama_region='$pu'";
    } elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
        $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun='$tahun_sekarang' AND LEFT(nama_unit, 4) = '$pu' AND kelompok='Traksi' AND status = 'Y'");
        $where = "LEFT(nama_unit,4)='$pu'";
    }
    if ($var == 'All_TRAKSI') {
        if ($db_unit->num_rows > 0) {
            $rg = getAll_traksi($pu, $db_unit);
        }
    } else {
        if ($db_unit->num_rows > 0) {
            $rg = order_unit_traksi($pu, $db_unit);
        }
    }

    return ['data_region' => $rg, 'where' => $where];
}
function get_where($pu)
{
    $where = '';
    if ($pu == 'BGA') {
        $where = "a.nama_provinsi>''";
    } elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
        $where = "a.nama_provinsi='$pu'";
    } elseif (substr($pu, 0, 3) == 'MDO') {
        $where = "a.class='$pu'";
    } elseif (substr($pu, 0, 3) == 'REG') {
        $where = "a.nama_region='$pu'";
    } elseif ((substr($pu, 0, 3) != 'BGA' || substr($pu, 0, 3) != 'REG' || substr($pu, 0, 3) != 'MDO' || substr($pu, 0, 3) != 'KAL' || substr($pu, 0, 3) != 'RIA') && strlen($pu) === 4) {
        $where = "LEFT(a.nama_unit,4)='$pu'";
    } else {
        $where = "a.nama_unit='$pu'";
    }
    return $where;
}


function order_unit($pu, $result)
{
    $data =  [];
    // BGA
    if ($pu == 'BGA') {
        $data[] =  ['nama_region' => 'BGA'];
        $existingProvinsi = [];
        $classUnitData = [];
        $lastClass = null;

        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $class = $row['class'];
            $region = $row['nama_region'];
            if (!in_array($provinsi, $existingProvinsi)) {
                $data[] = ['nama_region' => $provinsi];
                $existingProvinsi[] = $provinsi;
            }
            if ($class !== $lastClass) {
                $classUnitData[] = [
                    'nama_region' => $class,
                    'regions' => [$region],
                ];
                $lastClass = $class;
            } else {
                $classUnitData[count($classUnitData) - 1]['regions'][] = $region;
            }
        }
        $group = [];
        foreach ($classUnitData as $item) {
            $namaRegion = $item['nama_region'];
            if (!isset($group[$namaRegion])) {
                $group[$namaRegion] = [
                    'nama_region' => $namaRegion,
                    'regions' => []
                ];
            }
            $group[$namaRegion]['regions'] = array_merge($group[$namaRegion]['regions'], $item['regions']);
        }
        foreach ($group as $item) {
            $lastRegion = null;
            foreach ($item['regions'] as $region) {
                if ($region !== $lastRegion) {
                    $data[] = ['nama_region' => $region];
                    $lastRegion = $region;
                }
            }
            $data[] = ['nama_region' => $item['nama_region']];
        }
    } elseif (substr($pu, 0, 3) == 'KAL' || substr($pu, 0, 3) == 'RIA') {
        $existingProvinsi = [];
        $existingClass = [];
        $regionUnitData = [];
        $lastRegion = null;

        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $class = $row['class'];
            $region = $row['nama_region'];
            $estate = $row['nama_unit'];
            if (!in_array($provinsi, $existingProvinsi)) {
                $data[] = ['nama_region' => $provinsi];
                $existingProvinsi[] = $provinsi;
            }
            if (!in_array($class, $existingClass)) {
                $data[] = ['nama_region' => $class];
                $existingClass[] = $class;
            }
            if ($region !== $lastRegion) {
                $regionUnitData[] = [
                    'nama_region' => $region,
                    'estates' => [$estate],
                ];
                $lastRegion = $region;
            } else {
                $regionUnitData[count($regionUnitData) - 1]['estates'][] = $estate;
            }
        }
        foreach ($regionUnitData as $item) {
            $data[] = ['nama_region' => $item['nama_region']];
            foreach ($item['estates'] as $estate) {
                $data[] = ['nama_region' => $estate];
            }
        }
    } elseif (substr($pu, 0, 3) == 'MDO') {
        $existingClass = [];
        $regionUnitData = [];
        $lastRegion = null;

        while ($row = $result->fetch_assoc()) {
            $class = $row['class'];
            $region = $row['nama_region'];
            $estate = $row['nama_unit'];
            if (!in_array($class, $existingClass)) {
                $data[] = ['nama_region' => $class];
                $existingClass[] = $class;
            }
            if ($region !== $lastRegion) {
                $regionUnitData[] = [
                    'nama_region' => $region,
                    'estates' => [$estate],
                ];
                $lastRegion = $region;
            } else {
                $regionUnitData[count($regionUnitData) - 1]['estates'][] = $estate;
            }
        }
        foreach ($regionUnitData as $item) {
            $data[] = ['nama_region' => $item['nama_region']];
            foreach ($item['estates'] as $estate) {
                $data[] = ['nama_region' => $estate];
            }
        }
    } elseif (substr($pu, 0, 3) == 'REG') {
        $existingRegion = [];
        $groupedUnits = [];

        while ($row = $result->fetch_assoc()) {
            $region = $row['nama_region'];
            $estate = $row['nama_unit'];
            if (!in_array($region, $existingRegion)) {
                $data[] = ['nama_region' => $region];
                $existingRegion[] = $region;
            }

            $prefix = substr($estate, 0, 4);
            $groupedUnits[$prefix][] = $estate;
        }

        foreach ($groupedUnits as $prefix => $units) {
            sort($units);
            $groupedUnits[$prefix] = $units;
        }
        $existingUnits = [];
        foreach ($groupedUnits as $units) {
            foreach ($units as $unit) {
                if (!in_array($unit, $existingUnits)) {
                    $data[] = ['nama_region' => $unit];
                    $existingUnits[] = $unit;
                }
            }
        }
    } elseif (substr($pu, 3, 1) == 'E') {
        $groupedUnits = [];

        while ($row = $result->fetch_assoc()) {

            $estate = $row['nama_unit'];
            $prefix = substr($estate, 0, 4);
            $groupedUnits[$prefix][] = $estate;
        }
        foreach ($groupedUnits as &$units) {
            sort($units);
        }
        foreach ($groupedUnits as $units) {
            foreach ($units as $unit) {
                $data[] = ['nama_region' => $unit];
            }
        }
    } elseif ($pu == 'All') {
        $existingProvinsi = [];
        $existingClass = [];
        $existingRegion = [];
        $existingEstate = [];
        $provinsiData[] =  ['nama_region' => 'BGA'];
        $regionData = [];
        $estateData4 = [];
        $estateDataOther = [];
        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $class = $row['class'];
            $region = $row['nama_region'];
            $estate = $row['nama_unit'];

            if (!in_array($provinsi, $existingProvinsi)) {
                $provinsiData[] = ['nama_region' => $provinsi];
                $existingProvinsi[] = $provinsi;
            }

            if (!in_array($class, $existingClass)) {
                $classData[] = ['nama_region' => $class];
                $existingClass[] = $class;
            }
            if (!in_array($region, $existingRegion)) {
                $regionData[] = ['nama_region' => $region];
                $existingRegion[] = $region;
            }

            if (!in_array($estate, $existingEstate)) {
                if (strlen($estate) == 4) {
                    $estateData4[] = ['nama_region' => $estate];
                } else {
                    $estateDataOther[] = ['nama_region' => $estate];
                }
                $existingEstate[] = $estate;
            }
            $data = array_merge($provinsiData, $classData, $regionData, $estateData4, $estateDataOther);
        }
    } else {
        // MILL
        while ($row = $result->fetch_assoc()) {
            $estate = $row['nama_unit'];
            $data[] = ['nama_region' => $estate];
        }
    }

    return $data;
}

function order_unit2($pu, $result)
{
    $data =  [];
    // BGA
    if ($pu == 'BGA') {
        $data[] =  ['nama_region' => 'BGA'];
        $existingProvinsi = [];
        $classUnitData = [];
        $lastClass = null;

        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $class = $row['class'];
            $region = $row['nama_region'];
            if (!in_array($provinsi, $existingProvinsi)) {
                $data[] = ['nama_region' => $provinsi];
                $existingProvinsi[] = $provinsi;
            }
            if ($class !== $lastClass) {
                $classUnitData[] = [
                    'nama_region' => $class,
                    'regions' => [$region],
                ];
                $lastClass = $class;
            } else {
                $classUnitData[count($classUnitData) - 1]['regions'][] = $region;
            }
        }
        $group = [];
        foreach ($classUnitData as $item) {
            $namaRegion = $item['nama_region'];
            if (!isset($group[$namaRegion])) {
                $group[$namaRegion] = [
                    'nama_region' => $namaRegion,
                    'regions' => []
                ];
            }
            $group[$namaRegion]['regions'] = array_merge($group[$namaRegion]['regions'], $item['regions']);
        }
        foreach ($group as $item) {
            $lastRegion = null;
            $data[] = ['nama_region' => $item['nama_region']];
            foreach ($item['regions'] as $region) {
                if ($region !== $lastRegion) {
                    $data[] = ['nama_region' => $region];
                    $lastRegion = $region;
                }
            }
        }
    } elseif (substr($pu, 0, 3) == 'KAL' || substr($pu, 0, 3) == 'RIA') {
        $existingProvinsi = [];
        $existingClass = [];
        $regionUnitData = [];
        $lastRegion = null;

        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $class = $row['class'];
            $region = $row['nama_region'];
            $estate = $row['nama_unit'];
            if (!in_array($provinsi, $existingProvinsi)) {
                $data[] = ['nama_region' => $provinsi];
                $existingProvinsi[] = $provinsi;
            }
            if (!in_array($class, $existingClass)) {
                $data[] = ['nama_region' => $class];
                $existingClass[] = $class;
            }
            if ($region !== $lastRegion) {
                $regionUnitData[] = [
                    'nama_region' => $region,
                    'estates' => [$estate],
                ];
                $lastRegion = $region;
            } else {
                $regionUnitData[count($regionUnitData) - 1]['estates'][] = $estate;
            }
        }
        foreach ($regionUnitData as $item) {
            $data[] = ['nama_region' => $item['nama_region']];
            foreach ($item['estates'] as $estate) {
                $data[] = ['nama_region' => $estate];
            }
        }
    } elseif (substr($pu, 0, 3) == 'MDO') {
        $existingClass = [];
        $regionUnitData = [];
        $lastRegion = null;

        while ($row = $result->fetch_assoc()) {
            $class = $row['class'];
            $region = $row['nama_region'];
            $estate = $row['nama_unit'];
            if (!in_array($class, $existingClass)) {
                $data[] = ['nama_region' => $class];
                $existingClass[] = $class;
            }
            if ($region !== $lastRegion) {
                $regionUnitData[] = [
                    'nama_region' => $region,
                    'estates' => [$estate],
                ];
                $lastRegion = $region;
            } else {
                $regionUnitData[count($regionUnitData) - 1]['estates'][] = $estate;
            }
        }
        foreach ($regionUnitData as $item) {
            $data[] = ['nama_region' => $item['nama_region']];
            foreach ($item['estates'] as $estate) {
                $data[] = ['nama_region' => $estate];
            }
        }
    } elseif (substr($pu, 0, 3) == 'REG') {
        $existingRegion = [];
        $groupedUnits = [];

        while ($row = $result->fetch_assoc()) {
            $region = $row['nama_region'];
            $estate = $row['nama_unit'];
            if (!in_array($region, $existingRegion)) {
                $data[] = ['nama_region' => $region];
                $existingRegion[] = $region;
            }

            $prefix = substr($estate, 0, 4);
            $groupedUnits[$prefix][] = $estate;
        }

        foreach ($groupedUnits as $prefix => $units) {
            sort($units);
            $groupedUnits[$prefix] = $units;
        }
        $existingUnits = [];
        foreach ($groupedUnits as $units) {
            foreach ($units as $unit) {
                if (!in_array($unit, $existingUnits)) {
                    $data[] = ['nama_region' => $unit];
                    $existingUnits[] = $unit;
                }
            }
        }
    }

    if (substr($pu, 3, 1) == 'E') {
        $groupedUnits = [];

        while ($row = $result->fetch_assoc()) {

            $estate = $row['nama_unit'];
            $prefix = substr($estate, 0, 4);
            $groupedUnits[$prefix][] = $estate;
        }
        foreach ($groupedUnits as &$units) {
            sort($units);
        }
        foreach ($groupedUnits as $units) {
            foreach ($units as $unit) {
                $data[] = ['nama_region' => $unit];
            }
        }
    } elseif ($pu == 'All') {
        $existingProvinsi = [];
        $existingClass = [];
        $existingRegion = [];
        $existingEstate = [];
        $provinsiData[] =  ['nama_region' => 'BGA'];
        $regionData = [];
        $estateData4 = [];
        $estateDataOther = [];
        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $class = $row['class'];
            $region = $row['nama_region'];
            $estate = $row['nama_unit'];

            if (!in_array($provinsi, $existingProvinsi)) {
                $provinsiData[] = ['nama_region' => $provinsi];
                $existingProvinsi[] = $provinsi;
            }

            if (!in_array($class, $existingClass)) {
                $classData[] = ['nama_region' => $class];
                $existingClass[] = $class;
            }
            if (!in_array($region, $existingRegion)) {
                $regionData[] = ['nama_region' => $region];
                $existingRegion[] = $region;
            }

            if (!in_array($estate, $existingEstate)) {
                if (strlen($estate) == 4) {
                    $estateData4[] = ['nama_region' => $estate];
                } else {
                    $estateDataOther[] = ['nama_region' => $estate];
                }
                $existingEstate[] = $estate;
            }
            $data = array_merge($provinsiData, $classData, $regionData, $estateData4, $estateDataOther);
        }
    } else {
        // MILL
        while ($row = $result->fetch_assoc()) {
            $estate = $row['nama_unit'];
            $data[] = ['nama_region' => $estate];
        }
    }

    return $data;
}

function order_unit3($pu, $result)
{
    $data =  [];
    // BGA
    if ($pu == 'BGA') {
        $data[] =  ['nama_region' => 'BGA'];
        $existingProvinsi = [];
        $classUnitData = [];
        $lastClass = null;

        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $class = $row['class'];
            $region = $row['nama_region'];
            if (!in_array($provinsi, $existingProvinsi)) {
                $data[] = ['nama_region' => $provinsi];
                $existingProvinsi[] = $provinsi;
            }
            if ($class !== $lastClass) {
                $classUnitData[] = [
                    'nama_region' => $class,
                    'regions' => [$region],
                ];
                $lastClass = $class;
            } else {
                $classUnitData[count($classUnitData) - 1]['regions'][] = $region;
            }
        }
        $group = [];
        foreach ($classUnitData as $item) {
            $namaRegion = $item['nama_region'];
            if (!isset($group[$namaRegion])) {
                $group[$namaRegion] = [
                    'nama_region' => $namaRegion,
                    'regions' => []
                ];
            }
            $group[$namaRegion]['regions'] = array_merge($group[$namaRegion]['regions'], $item['regions']);
        }
        foreach ($group as $item) {
            $lastRegion = null;
            // foreach ($item['regions'] as $region) {
            //     if ($region !== $lastRegion) {
            //         $data[] = ['nama_region' => $region];
            //         $lastRegion = $region;
            //     }
            // }
            $data[] = ['nama_region' => $item['nama_region']];
        }
    } elseif (substr($pu, 0, 3) == 'KAL' || substr($pu, 0, 3) == 'RIA') {
        $existingProvinsi = [];
        $classUnitData = [];
        $lastClass = null;

        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $class = $row['class'];
            $region = $row['nama_region'];
            // $estate = $row['nama_unit'];
            if (!in_array($provinsi, $existingProvinsi)) {
                $data[] = ['nama_region' => $provinsi];
                $existingProvinsi[] = $provinsi;
            }

            if ($class !== $lastClass) {
                $classUnitData[] = [
                    'nama_region' => $class,
                    'regions' => [$region],
                ];
                $lastClass = $class;
            } else {
                $classUnitData[count($classUnitData) - 1]['regions'][] = $region;
            }
        }
        $group = [];
        foreach ($classUnitData as $item) {
            $namaRegion = $item['nama_region'];
            if (!isset($group[$namaRegion])) {
                $group[$namaRegion] = [
                    'nama_region' => $namaRegion,
                    'regions' => []
                ];
            }
            $group[$namaRegion]['regions'] = array_merge($group[$namaRegion]['regions'], $item['regions']);
        }
        foreach ($group as $item) {
            $data[] = ['nama_region' => $item['nama_region']];
            $lastRegion = null;
            foreach ($item['regions'] as $region) {
                if ($region !== $lastRegion) {
                    $data[] = ['nama_region' => $region];
                    $lastRegion = $region;
                }
            }
        }
    } elseif (substr($pu, 0, 3) == 'MDO') {
        $existingClass = [];
        $regionUnitData = [];
        $lastRegion = null;

        while ($row = $result->fetch_assoc()) {
            $class = $row['class'];
            $region = $row['nama_region'];
            // $estate = $row['nama_unit'];
            if (!in_array($class, $existingClass)) {
                $data[] = ['nama_region' => $class];
                $existingClass[] = $class;
            }
            if ($region !== $lastRegion) {
                $regionUnitData[] = [
                    'nama_region' => $region,
                    // 'estates' => [$estate],
                ];
                $lastRegion = $region;
                // } else {
                //     $regionUnitData[count($regionUnitData) - 1]['estates'][] = $estate;
            }
        }
        foreach ($regionUnitData as $item) {
            $data[] = ['nama_region' => $item['nama_region']];
            // foreach ($item['estates'] as $estate) {
            //     $data[] = ['nama_region' => $estate];
            // }
        }
    } elseif (substr($pu, 0, 3) == 'REG') {
        $existingRegion = [];
        $groupedUnits = [];

        while ($row = $result->fetch_assoc()) {
            $region = $row['nama_region'];
            $estate = $row['nama_unit'];
            if (!in_array($region, $existingRegion)) {
                $data[] = ['nama_region' => $region];
                $existingRegion[] = $region;
            }

            $prefix = substr($estate, 0, 4);
            $groupedUnits[$prefix][] = $prefix;
        }

        foreach ($groupedUnits as $prefix => $units) {
            sort($units);
            $groupedUnits[$prefix] = $units;
        }
        $existingUnits = [];
        foreach ($groupedUnits as $units) {
            foreach ($units as $unit) {
                if (!in_array($unit, $existingUnits)) {
                    $data[] = ['nama_region' => $unit];
                    $existingUnits[] = $unit;
                }
            }
        }
    } elseif (substr($pu, 3, 1) == 'E') {
        $groupedUnits = [];

        while ($row = $result->fetch_assoc()) {

            $estate = $row['nama_unit'];
            $prefix = substr($estate, 0, 4);
            $groupedUnits[$prefix][] = $estate;
        }
        foreach ($groupedUnits as &$units) {
            sort($units);
        }
        foreach ($groupedUnits as $units) {
            foreach ($units as $unit) {
                $data[] = ['nama_region' => $unit];
            }
        }
    } elseif ($pu == 'All') {
        $existingProvinsi = [];
        $existingClass = [];
        $existingRegion = [];
        $existingEstate = [];
        $provinsiData[] =  ['nama_region' => 'BGA'];
        $regionData = [];
        $estateData4 = [];
        $estateDataOther = [];
        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $class = $row['class'];
            $region = $row['nama_region'];
            $estate = $row['nama_unit'];

            if (!in_array($provinsi, $existingProvinsi)) {
                $provinsiData[] = ['nama_region' => $provinsi];
                $existingProvinsi[] = $provinsi;
            }

            if (!in_array($class, $existingClass)) {
                $classData[] = ['nama_region' => $class];
                $existingClass[] = $class;
            }
            if (!in_array($region, $existingRegion)) {
                $regionData[] = ['nama_region' => $region];
                $existingRegion[] = $region;
            }

            if (!in_array($estate, $existingEstate)) {
                if (strlen($estate) == 4) {
                    $estateData4[] = ['nama_region' => $estate];
                } else {
                    $estateDataOther[] = ['nama_region' => $estate];
                }
                $existingEstate[] = $estate;
            }
            $data = array_merge($provinsiData, $classData, $regionData, $estateData4, $estateDataOther);
        }
    } else {
        // MILL
        while ($row = $result->fetch_assoc()) {
            $estate = $row['nama_unit'];
            $data[] = ['nama_region' => $estate];
        }
    }

    return $data;
}

function order_unit_traksi($pu, $result)
{
    $data =  [];
    if ($pu == 'BGA') {
        $data[] =  ['nama_region' => 'BGA'];
        $provinsiUnitData = [];
        $lastProvinsi = null;

        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $traksi = $row['nama_unit'];

            if ($provinsi !== $lastProvinsi) {
                $provinsiUnitData[] = [
                    'nama_region' => $provinsi,
                    'traksis' => [$traksi],
                ];
                $lastProvinsi = $provinsi;
            } else {
                $provinsiUnitData[count($provinsiUnitData) - 1]['traksis'][] = $traksi;
            }
        }
        $group = [];
        foreach ($provinsiUnitData as $item) {
            $namaProvinsi = $item['nama_region'];
            if (!isset($group[$namaProvinsi])) {
                $group[$namaProvinsi] = [
                    'nama_region' => $namaProvinsi,
                    'traksis' => []
                ];
            }
            $group[$namaProvinsi]['traksis'] = array_merge($group[$namaProvinsi]['traksis'], $item['traksis']);
        }
        foreach ($group as $item) {
            $lastTraksi = null;
            foreach ($item['traksis'] as $traksi) {
                if ($traksi !== $lastTraksi) {
                    $data[] = ['nama_region' => $traksi];
                    $lastTraksi = $traksi;
                }
            }
            $data[] = ['nama_region' => $item['nama_region']];
        }
    } elseif (substr($pu, 0, 3) == 'RAY') {
        $provinsiUnitData = [];
        $lastProvinsi = null;

        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $traksi = $row['nama_unit'];

            if ($provinsi !== $lastProvinsi) {
                $provinsiUnitData[] = [
                    'nama_region' => $provinsi,
                    'traksis' => [$traksi],
                ];
                $lastProvinsi = $provinsi;
            } else {
                $provinsiUnitData[count($provinsiUnitData) - 1]['traksis'][] = $traksi;
            }
        }
        $group = [];
        foreach ($provinsiUnitData as $item) {
            $namaProvinsi = $item['nama_region'];
            if (!isset($group[$namaProvinsi])) {
                $group[$namaProvinsi] = [
                    'nama_region' => $namaProvinsi,
                    'traksis' => []
                ];
            }
            $group[$namaProvinsi]['traksis'] = array_merge($group[$namaProvinsi]['traksis'], $item['traksis']);
        }
        foreach ($group as $item) {
            $lastTraksi = null;
            foreach ($item['traksis'] as $traksi) {
                if ($traksi !== $lastTraksi) {
                    $data[] = ['nama_region' => $traksi];
                    $lastTraksi = $traksi;
                }
            }
            $data[] = ['nama_region' => $item['nama_region']];
        }
    } elseif (substr($pu, 3, 1) == 'T') {
        $groupedUnits = [];

        while ($row = $result->fetch_assoc()) {

            $estate = $row['nama_unit'];
            $prefix = substr($estate, 0, 4);
            $groupedUnits[$prefix][] = $estate;
        }
        foreach ($groupedUnits as &$units) {
            sort($units);
        }
        foreach ($groupedUnits as $units) {
            foreach ($units as $unit) {
                $data[] = ['nama_region' => $unit];
            }
        }
    }
    return $data;
}
function order_unit_traksi_mdo($pu, $result)
{
    $data =  [];
    if ($pu == 'BGA') {
        $data[] =  ['nama_region' => 'BGA'];
        $classData = [];
        $lastClass = null;

        while ($row = $result->fetch_assoc()) {
            $class = $row['class'];
            $traksi = $row['nama_unit'];

            if ($class !== $lastClass) {
                $classData[] = [
                    'nama_region' => $class,
                    'traksis' => [$traksi],
                ];
                $lastClass = $class;
            } else {
                $classData[count($classData) - 1]['traksis'][] = $traksi;
            }
        }
        $group = [];
        foreach ($classData as $item) {
            $namaClass = $item['nama_region'];
            if (!isset($group[$namaClass])) {
                $data[] = ['nama_region' => $item['nama_region']];
                $group[$namaClass] = [
                    'nama_region' => $namaClass,
                    'traksis' => []
                ];
            }

            $group[$namaClass]['traksis'] = array_merge($group[$namaClass]['traksis'], $item['traksis']);
        }
        foreach ($group as $item) {

            $lastTraksi = null;
            foreach ($item['traksis'] as $traksi) {
                if ($traksi !== $lastTraksi) {
                    $data[] = ['nama_region' => $traksi];
                    $lastTraksi = $traksi;
                }
            }
        }
    }
    return $data;
}
function getAll_traksi($pu, $result)
{
    $data =  [];
    if ($pu == 'BGA') {
        $provinsiUnitData = [];
        $lastProvinsi = null;

        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $traksi = $row['nama_unit'];

            if ($provinsi !== $lastProvinsi) {
                $provinsiUnitData[] = [
                    'nama_region' => $provinsi,
                    'traksis' => [$traksi],
                ];
                $lastProvinsi = $provinsi;
            } else {
                $provinsiUnitData[count($provinsiUnitData) - 1]['traksis'][] = $traksi;
            }
        }
        $group = [];
        foreach ($provinsiUnitData as $item) {
            $namaProvinsi = $item['nama_region'];
            if (!isset($group[$namaProvinsi])) {
                $group[$namaProvinsi] = [
                    'nama_region' => $namaProvinsi,
                    'traksis' => []
                ];
            }
            $group[$namaProvinsi]['traksis'] = array_merge($group[$namaProvinsi]['traksis'], $item['traksis']);
        }
        foreach ($group as $item) {
            $lastTraksi = null;
            foreach ($item['traksis'] as $traksi) {
                if ($traksi !== $lastTraksi) {
                    $data[] = ['nama_region' => $traksi];
                    $lastTraksi = $traksi;
                }
            }
            // $data[] = ['nama_region' => $item['nama_region']];
        }
    } elseif (substr($pu, 0, 3) == 'RAY') {
        $provinsiUnitData = [];
        $lastProvinsi = null;

        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $traksi = $row['nama_unit'];

            if ($provinsi !== $lastProvinsi) {
                $provinsiUnitData[] = [
                    'nama_region' => $provinsi,
                    'traksis' => [$traksi],
                ];
                $lastProvinsi = $provinsi;
            } else {
                $provinsiUnitData[count($provinsiUnitData) - 1]['traksis'][] = $traksi;
            }
        }
        $group = [];
        foreach ($provinsiUnitData as $item) {
            $namaProvinsi = $item['nama_region'];
            if (!isset($group[$namaProvinsi])) {
                $group[$namaProvinsi] = [
                    'nama_region' => $namaProvinsi,
                    'traksis' => []
                ];
            }
            $group[$namaProvinsi]['traksis'] = array_merge($group[$namaProvinsi]['traksis'], $item['traksis']);
        }
        foreach ($group as $item) {
            $lastTraksi = null;
            foreach ($item['traksis'] as $traksi) {
                if ($traksi !== $lastTraksi) {
                    $data[] = ['nama_region' => $traksi];
                    $lastTraksi = $traksi;
                }
            }
            // $data[] = ['nama_region' => $item['nama_region']];
        }
    } elseif (substr($pu, 3, 1) == 'T') {
        $groupedUnits = [];

        while ($row = $result->fetch_assoc()) {

            $estate = $row['nama_unit'];
            $prefix = substr($estate, 0, 4);
            $groupedUnits[$prefix][] = $estate;
        }
        foreach ($groupedUnits as &$units) {
            sort($units);
        }
        foreach ($groupedUnits as $units) {
            foreach ($units as $unit) {
                $data[] = ['nama_region' => $unit];
            }
        }
    }
    return $data;
}

function kelompok_unit($pu, $result)
{
    $data_unit =  [];
    // BGA
    if ($pu == 'BGA') {
        $existingProvinsi = [];
        $classUnitData = [];
        $lastClass = null;

        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $class = $row['class'];
            $region = $row['nama_region'];
            if (!in_array($provinsi, $existingProvinsi)) {
                $data_unit[] = ['kelompok' => 'BGA', 'nama_region' => $provinsi];
                $existingProvinsi[] = $provinsi;
            }
            if ($class !== $lastClass) {
                $classUnitData[] = [
                    'nama_region' => $class,
                    'regions' => [$region],
                ];
                $lastClass = $class;
            } else {
                $classUnitData[count($classUnitData) - 1]['regions'][] = $region;
            }
        }
        $group = [];
        foreach ($classUnitData as $item) {
            $namaRegion = $item['nama_region'];
            if (!isset($group[$namaRegion])) {
                $group[$namaRegion] = [
                    'nama_region' => $namaRegion,
                    'regions' => []
                ];
            }
            $group[$namaRegion]['regions'] = array_merge($group[$namaRegion]['regions'], $item['regions']);
        }
        foreach ($group as $item) {
            $lastRegion = null;
            foreach ($item['regions'] as $region) {
                if ($region !== $lastRegion) {
                    $data_unit[] = ['kelompok' => $item['nama_region'], 'nama_region' => $region];
                    $lastRegion = $region;
                }
            }
        }
    } elseif (substr($pu, 0, 3) == 'KAL' || substr($pu, 0, 3) == 'RIA') {
        $existingProvinsi = [];
        $existingClass = [];
        $regionUnitData = [];
        $lastRegion = null;

        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $class = $row['class'];
            $region = $row['nama_region'];
            $estate = $row['nama_unit'];

            if (!in_array($class, $existingClass)) {
                $data_unit[] = ['kelompok' => $row['nama_provinsi'], 'nama_region' => $class];
                $existingClass[] = $class;
            }
            if ($region !== $lastRegion) {
                $regionUnitData[] = [
                    'nama_region' => $region,
                    'estates' => [$estate],
                ];
                $lastRegion = $region;
            } else {
                $regionUnitData[count($regionUnitData) - 1]['estates'][] = $estate;
            }
        }
        foreach ($regionUnitData as $item) {
            foreach ($item['estates'] as $estate) {
                $data_unit[] = ['kelompok' => $item['nama_region'], 'nama_region' => $estate];
            }
        }
    } elseif (substr($pu, 0, 3) == 'MDO') {
        $regionUnitData = [];
        $lastRegion = null;

        while ($row = $result->fetch_assoc()) {
            $class = $row['class'];
            $region = $row['nama_region'];
            $estate = $row['nama_unit'];
            if ($region !== $lastRegion) {
                $regionUnitData[] = [
                    'nama_region' => $region,
                    'estates' => [$estate],
                ];
                $lastRegion = $region;
            } else {
                $regionUnitData[count($regionUnitData) - 1]['estates'][] = $estate;
            }
        }
        foreach ($regionUnitData as $item) {
            foreach ($item['estates'] as $estate) {
                $data_unit[] = ['kelompok' => $item['nama_region'], 'nama_region' => $estate];
            }
        }
    } elseif (substr($pu, 0, 3) == 'REG') {
        $groupedUnits = [];

        while ($row = $result->fetch_assoc()) {
            $region = $row['nama_region'];
            $estate = $row['nama_unit'];

            $prefix = substr($estate, 0, 4);
            $groupedUnits[$prefix][] = $estate;
        }
        foreach ($groupedUnits as $units) {
            foreach ($groupedUnits as $kelompok => $units) {
                sort($units);
                foreach ($units as $unit) {
                    if ($kelompok !== $unit) {
                        $data_unit[] = ['kelompok' => $kelompok, 'nama_region' => $unit];
                    }
                }
            }
        }
    } elseif (substr($pu, 3, 1) == 'E') {
        $groupedUnits = [];

        while ($row = $result->fetch_assoc()) {

            $estate = $row['nama_unit'];
            $prefix = substr($estate, 0, 4);
            $groupedUnits[$prefix][] = $estate;
        }
        foreach ($groupedUnits as $units) {
            foreach ($groupedUnits as $kelompok => $units) {
                sort($units);
                foreach ($units as $unit) {
                    if ($kelompok !== $unit) {
                        $data_unit[] = ['kelompok' => $kelompok, 'nama_region' => $unit];
                    }
                }
            }
        }
    }
    return $data_unit;
}
function order_unit_mill($pu, $result)
{
    $data =  [];
    if ($pu == 'BGA') {
        $data[] =  ['nama_region' => 'BGA'];
        $existingProvinsi = [];
        $estateUnitData = [];

        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $estate = $row['nama_unit'];
            if (!in_array($provinsi, $existingProvinsi)) {
                $data[] = ['nama_region' => $provinsi];
                $existingProvinsi[] = $provinsi;
            }

            $estateUnitData[] = [
                'nama_region' => $estate,
            ];
        }

        foreach ($estateUnitData as $item) {
            $data[] = ['nama_region' => $item['nama_region']];
        }
        // $regions = array_column($data, 'nama_region');
        // $key = array_search('KALBAR', $regions);
        // // if ($key !== false) {
        // //     array_splice($data, $key + 1, 0, [['nama_region' => 'RIAU']]);
        // // }
    } elseif (substr($pu, 0, 3) == 'KAL' || substr($pu, 0, 3) == 'RIA') {
        $data = [];
        $existingProvinsi = [];
        $estateUnitData = [];

        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $estate = $row['nama_unit'];
            if (!in_array($provinsi, $existingProvinsi)) {
                $data[] = ['nama_region' => $provinsi];
                $existingProvinsi[] = $provinsi;
            }

            $estateUnitData[] = [
                'nama_region' => $estate,
            ];
        }

        foreach ($estateUnitData as $item) {
            $data[] = ['nama_region' => $item['nama_region']];
        }
    } elseif (substr($pu, 0, 3) == 'MDO') {
        $data = [];
        $existingClass = [];
        $estateUnitData = [];

        while ($row = $result->fetch_assoc()) {
            $class = $row['class'];
            $estate = $row['nama_unit'];
            if (!in_array($class, $existingClass)) {
                $data[] = ['nama_region' => $class];
                $existingClass[] = $class;
            }

            $estateUnitData[] = [
                'nama_region' => $estate,
            ];
        }

        foreach ($estateUnitData as $item) {
            $data[] = ['nama_region' => $item['nama_region']];
        }
    } elseif (substr($pu, 0, 3) == 'REG') {
        $data = [];
        $existingRegion = [];
        $estateUnitData = [];

        while ($row = $result->fetch_assoc()) {
            $region = $row['nama_region'];
            $estate = $row['nama_unit'];
            if (!in_array($region, $existingRegion)) {
                $data[] = ['nama_region' => $region];
                $existingRegion[] = $region;
            }

            $estateUnitData[] = [
                'nama_region' => $estate,
            ];
        }

        foreach ($estateUnitData as $item) {
            $data[] = ['nama_region' => $item['nama_region']];
        }
    } elseif (substr($pu, 3, 1) == 'M') {
        $groupedUnits = [];

        while ($row = $result->fetch_assoc()) {

            $estate = $row['nama_unit'];
            $prefix = substr($estate, 0, 4);
            $groupedUnits[$prefix][] = $estate;
        }
        foreach ($groupedUnits as &$units) {
            sort($units);
        }
        foreach ($groupedUnits as $units) {
            foreach ($units as $unit) {
                $data[] = ['nama_region' => $unit];
            }
        }
    }

    return $data;
}

function strukturColor($key, $region, $pu, $text)
{
    $color = '';
    if ($key == 0) {
        $bb = '#7acfcf';
        $tebal = $text;
    } elseif ($pu == 'BGA' and ($region == 'KALTENG' or $region == 'KALBAR' or $region == 'RIAU')) {
        $bb = '#CFF';
        $tebal = $text;
    } elseif (substr($region, 0, 3) == 'MDO' and substr($pu, 0, 3) == 'BGA') {
        $bb = '#FFC';
        $tebal = $text;
    } elseif (substr($region, 0, 3) == 'MDO' and (substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA')) {
        $bb = '#CFF';
        $tebal = $text;
    } elseif (substr($region, 0, 3) == 'REG' and (substr($pu, 0, 3) == 'KAL' or substr($pu, 0, 3) == 'RIA')) {
        $bb = '#FFC';
        $tebal = $text;
    } elseif (substr($region, 0, 3) == 'REG' and (substr($pu, 0, 3) == 'MDO')) {
        $bb = '#FFC';
        $tebal = $text;
    } elseif (strlen($region) == 4 and substr($pu, 0, 3) == 'REG') {
        $bb = '#FFC';
        $tebal = $text;
    } elseif (strlen($region) == 4 and strlen($pu) == 4 and substr($pu, 0, 3) !== 'MDO') {
        $bb = '#FFC';
        $tebal = $text;
    } else {
        $bb = '#FFF';
        $tebal = 'normal';
    }
    $color = ['bb' => $bb, 'tebal' =>  $tebal];
    return $color;
}
function strukturColorTraksi($key, $region)
{
    $color = '';
    if ($key == 0) {
        $bg = '#99fff5';
        $bold = 'bold';
    } elseif (substr($region, 0, 3) == 'RAY') {
        $bg = '#99ffa8';
        $bold = 'bold';
    } elseif (substr($region, 0, 3) == 'MDO') {
        $bg = '#FFC';
        $bold = 'bold';
    } else {
        $bg = '';
        $bold = '';
    }
    $color = ['bg' => $bg, 'bold' =>  $bold];
    return $color;
}

function stot($tbl, $pu)
{
    $stot = array();
    if ($pu == 'BGA') {
        foreach ($tbl as $row) {
            $stot[] = ['nama_region' => $row['nama_region']];
        }
    } elseif ($pu == 'KALTENG' || $pu == 'KALBAR' || $pu == 'RIAU') {
        foreach ($tbl as $row) {
            if ($row['lokasi'] == $pu) {
                $stot[] = ['nama_region' => $row['nama_region']];
            }
        }
    } elseif (substr($pu, 0, 3) == 'REG') {
        foreach ($tbl as $row) {
            if ($row['rg'] == $pu) {
                $stot[] = ['nama_region' => $row['nama_region']];
            }
        }
    } elseif (substr($pu, 0, 3) == 'Are') {
        foreach ($tbl as $row) {
            if ($row['ar'] == $pu) {
                $stot[] = ['nama_region' => $row['nama_region']];
            }
        }
    } elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
        foreach ($tbl as $row) {
            if ($row['nama_region'] == $pu) {
                $stot[] = ['nama_region' => $row['nama_region']];
            }
        }
    }
    return $stot;
}
function stot2($tbl, $pu)
{
    $stot = array();
    if ($pu == 'BGA') {
        foreach ($tbl as $row) {
            $stot[] = ['nama_region' => $row['nama_unit']];
        }
    } elseif ($pu == 'KALTENG' || $pu == 'KALBAR' || $pu == 'RIAU') {
        foreach ($tbl as $row) {
            if ($row['nama_provinsi'] == $pu) {
                $stot[] = ['nama_region' => $row['nama_unit']];
            }
        }
    } elseif (substr($pu, 0, 3) == 'MDO') {
        foreach ($tbl as $row) {
            if ($row['class'] == $pu) {
                $stot[] = ['nama_region' => $row['nama_unit']];
            }
        }
    } elseif (substr($pu, 0, 3) == 'REG') {
        foreach ($tbl as $row) {
            if ($row['nama_region'] == $pu) {
                $stot[] = ['nama_region' => $row['nama_unit']];
            }
        }
        // } elseif (substr($pu, 0, 3) == 'Are') {
        //     foreach ($tbl as $row) {
        //         if ($row['nama_area'] == $pu) {
        //             $stot[] = ['nama_region' => $row['nama_unit']];
        //         }
        //     }
    } elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
        foreach ($tbl as $row) {
            if ($row['nama_unit'] == $pu) {
                $stot[] = ['nama_region' => $row['nama_unit']];
            }
        }
    }
    return $stot;
}
function bbc($bln1, $tbl, $pu)
{
    $snsbbc = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $v3 => $bc) {
        if ($bln1 == 1 or $bln1 == 2 or $bln1 == 3 or $bln1 == 4) {
            $tbbc = (float)$bc['b1'] + (float)$bc['b2'] + (float)$bc['b3'] + (float)$bc['b4'];
        } elseif ($bln1 == 5 or $bln1 == 6 or $bln1 == 7 or $bln1 == 8) {
            $tbbc = (float)$bc['b5'] + (float)$bc['b6'] + (float)$bc['b7'] + (float)$bc['b8'];
        } elseif ($bln1 == 9 or $bln1 == 10 or $bln1 == 11 or $bln1 == 12) {
            $tbbc = (float)$bc['b9'] + (float)$bc['b10'] + (float)$bc['b11'] + (float)$bc['b12'];
        }

        if ($pu == 'BGA' && ($bc['id_lokasi'] == 'KALTENG' || $bc['id_lokasi'] == 'KALBAR' || $bc['id_lokasi'] == 'RIAU')) {
            $snsbbc += $tbbc;
        } elseif ($bc['id_lokasi'] == $pu) {
            $snsbbc += $tbbc;
        } elseif ($bc['class'] == $pu) {
            $snsbbc += $tbbc;
        } elseif ($bc['id_region'] == $pu) {
            $snsbbc += $tbbc;
            // } elseif ($bc['id_area'] == $pu) {
            //     $snsbbc += $tbbc;
        } elseif (substr($bc['estate'], 0, 4) == $pu) {
            $snsbbc += $tbbc;
        } elseif ($bc['estate'] == $pu) {
            $snsbbc += $tbbc;
        }
        if ($v3 === $long) {
            $hasil = $snsbbc;
        }
    }
    return $hasil;
}

function bbc2($bln, $tbl, $region)
{
    $bbc = 0;
    $m = $tbl->num_rows - 1;
    foreach ($tbl as $n => $y) {
        if ($bln == '1') {
            $sbl = '';
        } elseif ($bln == '2') {
            $sbl = (float) $y['b1'];
        } elseif ($bln == '3') {
            $sbl = (float) $y['b1'] + (float) $y['b2'];
        } elseif ($bln == '4') {
            $sbl = (float) $y['b1'] + (float) $y['b2'] + (float) $y['b3'];
        } elseif ($bln == '5') {
            $sbl = '';
        } elseif ($bln == '6') {
            $sbl = (float) $y['b5'];
        } elseif ($bln == '7') {
            $sbl = (float) $y['b5'] + (float) $y['b6'];
        } elseif ($bln == '8') {
            $sbl = (float) $y['b5'] + (float) $y['b6'] + (float) $y['b7'];
        } elseif ($bln == '9') {
            $sbl = '';
        } elseif ($bln == '10') {
            $sbl = (float) $y['b9'];
        } elseif ($bln == '11') {
            $sbl = (float) $y['b9'] + (float) $y['b10'];
        } elseif ($bln == '12') {
            $sbl = (float) $y['b9'] + (float) $y['b10'] + (float) $y['b11'];
        }
        if ($region == 'BGA' && ($y['id_lokasi'] == 'KALTENG' || $y['id_lokasi'] == 'KALBAR' || $y['id_lokasi'] == 'RIAU')) {
            $bbc += $sbl;
        } elseif ($y['id_lokasi'] == $region) {
            $bbc += $sbl;
        } elseif ($y['class'] == $region) {
            $bbc += $sbl;
        } elseif ($y['id_region'] == $region) {
            $bbc += $sbl;
            // } elseif ($y['id_area'] == $region) {
            //     $bbc += $sbl;
        } elseif (substr($y['estate'], 0, 4) == $region) {
            $bbc += $sbl;
        } elseif ($y['estate'] == $region) {
            $bbc += $sbl;
        }
        if ($n == $m) {
            $hasil = $bbc;
        }
    }
    return $hasil;
}
function sensus($w0, $bln, $var, $tbl, $region)
{
    $acw1 = 0;
    $aa = $tbl->num_rows - 1;
    foreach ($tbl as $a => $bi) {
        if ($var < $bln) {
            $bcw  = 'b' . $var;
            $bcw1 = (float)$bi[$bcw];
        } else {
            if ($w0 == '01') {
                $bcw1 = (float)$bi['tgl1'];
            } elseif ($w0 == '02') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'];
            } elseif ($w0 == '03') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'];
            } elseif ($w0 == '04') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'];
            } elseif ($w0 == '05') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'];
            } elseif ($w0 == '06') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'];
            } elseif ($w0 == '07') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'];
            } elseif ($w0 == '08') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'];
            } elseif ($w0 == '09') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'];
            } elseif ($w0 == '10') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'] + (float)$bi['tgl10'];
            } elseif ($w0 == '11') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'] + (float)$bi['tgl10'] + (float)$bi['tgl11'];
            } elseif ($w0 == '12') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'] + (float)$bi['tgl10'] + (float)$bi['tgl11'] + (float)$bi['tgl12'];
            } elseif ($w0 == '13') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'] + (float)$bi['tgl10'] + (float)$bi['tgl11'] + (float)$bi['tgl12'] + (float)$bi['tgl13'];
            } elseif ($w0 == '14') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'] + (float)$bi['tgl10'] + (float)$bi['tgl11'] + (float)$bi['tgl12'] + (float)$bi['tgl13'] + (float)$bi['tgl14'];
            } elseif ($w0 == '15') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'] + (float)$bi['tgl10'] + (float)$bi['tgl11'] + (float)$bi['tgl12'] + (float)$bi['tgl13'] + (float)$bi['tgl14'] + (float)$bi['tgl15'];
            } elseif ($w0 == '16') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'] + (float)$bi['tgl10'] + (float)$bi['tgl11'] + (float)$bi['tgl12'] + (float)$bi['tgl13'] + (float)$bi['tgl14'] + (float)$bi['tgl15'] + (float)$bi['tgl16'];
            } elseif ($w0 == '17') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'] + (float)$bi['tgl10'] + (float)$bi['tgl11'] + (float)$bi['tgl12'] + (float)$bi['tgl13'] + (float)$bi['tgl14'] + (float)$bi['tgl15'] + (float)$bi['tgl16'] + (float)$bi['tgl17'];
            } elseif ($w0 == '18') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'] + (float)$bi['tgl10'] + (float)$bi['tgl11'] + (float)$bi['tgl12'] + (float)$bi['tgl13'] + (float)$bi['tgl14'] + (float)$bi['tgl15'] + (float)$bi['tgl16'] + (float)$bi['tgl17'] + (float)$bi['tgl18'];
            } elseif ($w0 == '19') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'] + (float)$bi['tgl10'] + (float)$bi['tgl11'] + (float)$bi['tgl12'] + (float)$bi['tgl13'] + (float)$bi['tgl14'] + (float)$bi['tgl15'] + (float)$bi['tgl16'] + (float)$bi['tgl17'] + (float)$bi['tgl18'] + (float)$bi['tgl19'];
            } elseif ($w0 == '20') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'] + (float)$bi['tgl10'] + (float)$bi['tgl11'] + (float)$bi['tgl12'] + (float)$bi['tgl13'] + (float)$bi['tgl14'] + (float)$bi['tgl15'] + (float)$bi['tgl16'] + (float)$bi['tgl17'] + (float)$bi['tgl18'] + (float)$bi['tgl19'] + (float)$bi['tgl20'];
            } elseif ($w0 == '21') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'] + (float)$bi['tgl10'] + (float)$bi['tgl11'] + (float)$bi['tgl12'] + (float)$bi['tgl13'] + (float)$bi['tgl14'] + (float)$bi['tgl15'] + (float)$bi['tgl16'] + (float)$bi['tgl17'] + (float)$bi['tgl18'] + (float)$bi['tgl19'] + (float)$bi['tgl20'] + (float)$bi['tgl21'];
            } elseif ($w0 == '22') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'] + (float)$bi['tgl10'] + (float)$bi['tgl11'] + (float)$bi['tgl12'] + (float)$bi['tgl13'] + (float)$bi['tgl14'] + (float)$bi['tgl15'] + (float)$bi['tgl16'] + (float)$bi['tgl17'] + (float)$bi['tgl18'] + (float)$bi['tgl19'] + (float)$bi['tgl20'] + (float)$bi['tgl21'] + (float)$bi['tgl22'];
            } elseif ($w0 == '23') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'] + (float)$bi['tgl10'] + (float)$bi['tgl11'] + (float)$bi['tgl12'] + (float)$bi['tgl13'] + (float)$bi['tgl14'] + (float)$bi['tgl15'] + (float)$bi['tgl16'] + (float)$bi['tgl17'] + (float)$bi['tgl18'] + (float)$bi['tgl19'] + (float)$bi['tgl20'] + (float)$bi['tgl21'] + (float)$bi['tgl22'] + (float)$bi['tgl23'];
            } elseif ($w0 == '24') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'] + (float)$bi['tgl10'] + (float)$bi['tgl11'] + (float)$bi['tgl12'] + (float)$bi['tgl13'] + (float)$bi['tgl14'] + (float)$bi['tgl15'] + (float)$bi['tgl16'] + (float)$bi['tgl17'] + (float)$bi['tgl18'] + (float)$bi['tgl19'] + (float)$bi['tgl20'] + (float)$bi['tgl21'] + (float)$bi['tgl22'] + (float)$bi['tgl23'] + (float)$bi['tgl24'];
            } elseif ($w0 == '25') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'] + (float)$bi['tgl10'] + (float)$bi['tgl11'] + (float)$bi['tgl12'] + (float)$bi['tgl13'] + (float)$bi['tgl14'] + (float)$bi['tgl15'] + (float)$bi['tgl16'] + (float)$bi['tgl17'] + (float)$bi['tgl18'] + (float)$bi['tgl19'] + (float)$bi['tgl20'] + (float)$bi['tgl21'] + (float)$bi['tgl22'] + (float)$bi['tgl23'] + (float)$bi['tgl24'] + (float)$bi['tgl25'];
            } elseif ($w0 == '26') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'] + (float)$bi['tgl10'] + (float)$bi['tgl11'] + (float)$bi['tgl12'] + (float)$bi['tgl13'] + (float)$bi['tgl14'] + (float)$bi['tgl15'] + (float)$bi['tgl16'] + (float)$bi['tgl17'] + (float)$bi['tgl18'] + (float)$bi['tgl19'] + (float)$bi['tgl20'] + (float)$bi['tgl21'] + (float)$bi['tgl22'] + (float)$bi['tgl23'] + (float)$bi['tgl24'] + (float)$bi['tgl25'] + (float)$bi['tgl26'];
            } elseif ($w0 == '27') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'] + (float)$bi['tgl10'] + (float)$bi['tgl11'] + (float)$bi['tgl12'] + (float)$bi['tgl13'] + (float)$bi['tgl14'] + (float)$bi['tgl15'] + (float)$bi['tgl16'] + (float)$bi['tgl17'] + (float)$bi['tgl18'] + (float)$bi['tgl19'] + (float)$bi['tgl20'] + (float)$bi['tgl21'] + (float)$bi['tgl22'] + (float)$bi['tgl23'] + (float)$bi['tgl24'] + (float)$bi['tgl25'] + (float)$bi['tgl26'] + (float)$bi['tgl27'];
            } elseif ($w0 == '28') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'] + (float)$bi['tgl10'] + (float)$bi['tgl11'] + (float)$bi['tgl12'] + (float)$bi['tgl13'] + (float)$bi['tgl14'] + (float)$bi['tgl15'] + (float)$bi['tgl16'] + (float)$bi['tgl17'] + (float)$bi['tgl18'] + (float)$bi['tgl19'] + (float)$bi['tgl20'] + (float)$bi['tgl21'] + (float)$bi['tgl22'] + (float)$bi['tgl23'] + (float)$bi['tgl24'] + (float)$bi['tgl25'] + (float)$bi['tgl26'] + (float)$bi['tgl27'] + (float)$bi['tgl28'];
            } elseif ($w0 == '29') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'] + (float)$bi['tgl10'] + (float)$bi['tgl11'] + (float)$bi['tgl12'] + (float)$bi['tgl13'] + (float)$bi['tgl14'] + (float)$bi['tgl15'] + (float)$bi['tgl16'] + (float)$bi['tgl17'] + (float)$bi['tgl18'] + (float)$bi['tgl19'] + (float)$bi['tgl20'] + (float)$bi['tgl21'] + (float)$bi['tgl22'] + (float)$bi['tgl23'] + (float)$bi['tgl24'] + (float)$bi['tgl25'] + (float)$bi['tgl26'] + (float)$bi['tgl27'] + (float)$bi['tgl28'] + (float)$bi['tgl29'];
            } elseif ($w0 == '30') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'] + (float)$bi['tgl10'] + (float)$bi['tgl11'] + (float)$bi['tgl12'] + (float)$bi['tgl13'] + (float)$bi['tgl14'] + (float)$bi['tgl15'] + (float)$bi['tgl16'] + (float)$bi['tgl17'] + (float)$bi['tgl18'] + (float)$bi['tgl19'] + (float)$bi['tgl20'] + (float)$bi['tgl21'] + (float)$bi['tgl22'] + (float)$bi['tgl23'] + (float)$bi['tgl24'] + (float)$bi['tgl25'] + (float)$bi['tgl26'] + (float)$bi['tgl27'] + (float)$bi['tgl28'] + (float)$bi['tgl29'] + (float)$bi['tgl30'];
            } elseif ($w0 == '31') {
                $bcw1 = (float)$bi['tgl1'] + (float)$bi['tgl2'] + (float)$bi['tgl3'] + (float)$bi['tgl4'] + (float)$bi['tgl5'] + (float)$bi['tgl6'] + (float)$bi['tgl7'] + (float)$bi['tgl8'] + (float)$bi['tgl9'] + (float)$bi['tgl10'] + (float)$bi['tgl11'] + (float)$bi['tgl12'] + (float)$bi['tgl13'] + (float)$bi['tgl14'] + (float)$bi['tgl15'] + (float)$bi['tgl16'] + (float)$bi['tgl17'] + (float)$bi['tgl18'] + (float)$bi['tgl19'] + (float)$bi['tgl20'] + (float)$bi['tgl21'] + (float)$bi['tgl22'] + (float)$bi['tgl23'] + (float)$bi['tgl24'] + (float)$bi['tgl25'] + (float)$bi['tgl26'] + (float)$bi['tgl27'] + (float)$bi['tgl28'] + (float)$bi['tgl29'] + (float)$bi['tgl30'] + (float)$bi['tgl31'];
            }
        }


        if ($region == 'BGA' && $bi['estate'] > '') {
            $acw1 += $bcw1;
        } elseif ($bi['id_lokasi'] == $region) {
            $acw1 += $bcw1;
        } elseif ($bi['class'] == $region) {
            $acw1 += $bcw1;
        } elseif ($bi['id_region'] == $region) {
            $acw1 += $bcw1;
            // } elseif ($bi['id_area'] == $region) {
            //     $acw1 += $bcw1;
        } elseif (substr($bi['estate'], 0, 4) == $region) {
            $acw1 += $bcw1;
        } elseif ($bi['estate'] == $region) {
            $acw1 += $bcw1;
        }

        if ($a == $aa) {
            if ($var <= $bln) {
                $asd1 = $acw1;
            } else {
                $asd1 = 0;
            }
        }
    }
    return $asd1;
}
function replace($val)
{
    if (substr($val, 0, 1) == '-') {
        $hasil = '(' . str_replace('-', '', $val) . ')';
    } else {
        $hasil = $val;
    }
    return $hasil;
}

function date_str($date)
{
    $exp = explode('-', $date);
    if (count($exp) == 3) {
        $date = $exp[2] . '/' . $exp[1] . '/' . $exp[0];
    }
    return $date;
}
function dmy($date)
{
    $exp = explode('-', $date);
    if (count($exp) == 3) {
        $date = $exp[2] . '-' . $exp[1] . '-' . $exp[0];
    }
    return $date;
}

$merah = '#F00';
$kuning = '#FF0';
$lime = '#FC0';
$hijau = '#0F0';
$biru = '#00F';
$putih = '#FFF';
$hitam = '#000';

function fn_font_slr($penc)
{
    if ($penc > 0 and $penc < 3.5) {
        $wfn = '#FFF';
    } elseif ($penc >= 3.5 and $penc <= 4) {
        $wfn = '#000';
    } elseif ($penc > 4) {
        $wfn = '#FFF';
    } else {
        $wfn = '#FFF';
    }
    return $wfn;
}
function bg_grwn_slr($penc)
{
    if ($penc > 0 and $penc < 3.5) {
        $wbg = '#F00';
    } elseif ($penc >= 3.5 and $penc <= 4) {
        $wbg = '#0F0';
    } elseif ($penc > 4) {
        $wbg = '#F00';
    } else {
        $wbg = '';
    }
    return $wbg;
}

function fn_font($penc)
{
    if ($penc > 0 and $penc <= 89) {
        $wfn = '#FFF';
    } elseif ($penc > 89 and $penc <= 99) {
        $wfn = '#000';
    } elseif ($penc > 99) {
        $wfn = '#000';
    } else {
        $wfn = '#FFF';
    }
    return $wfn;
}

function string_tgl_indo($tanggal)
{
    $bulan = array(
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    );

    $tanggal_parts = explode('-', $tanggal);
    $hari = $tanggal_parts[0];
    $bulan_index = (int)$tanggal_parts[1];
    $tahun = (int)$tanggal_parts[2];
    $nama_bulan = $bulan[$bulan_index];

    $tanggal_format = $hari . ' ' . $nama_bulan . ' ' . $tahun;

    return $tanggal_format;
}

function bg_grwn($penc)
{
    if ($penc > 0 and $penc <= 89) {
        $wbg = '#F00';
    } elseif ($penc > 89 and $penc <= 99) {
        $wbg = '#FF0';
    } elseif ($penc > 99) {
        $wbg = '#0F0';
    } else {
        $wbg = '';
    }
    return $wbg;
}

function fn_font_min($penc)
{
    if ($penc > 0 and $penc <= 89) {
        $wfn = '#000';
    } elseif ($penc > 89 and $penc <= 99) {
        $wfn = '#000';
    } elseif ($penc > 99) {
        $wfn = '#FFF';
    } else {
        $wfn = '#FFF';
    }
    return $wfn;
}
function bg_grwn_min($penc)
{
    if ($penc > 0 and $penc <= 89) {
        $wbg = '#0F0';
    } elseif ($penc > 89 and $penc <= 99) {
        $wbg = '#FF0';
    } elseif ($penc > 99) {
        $wbg = '#F00';
    } else {
        $wbg = '';
    }
    return $wbg;
}

function fn_font_trs($penc)
{
    if ($penc > 0 and $penc <= 3) {
        $wfn = '#000';
    } elseif ($penc > 3 and $penc <= 5) {
        $wfn = '#000';
    } elseif ($penc > 5) {
        $wfn = '#FFF';
    } else {
        $wfn = '#FFF';
    }
    return $wfn;
}
function bg_grwn_trs($penc)
{
    if ($penc > 0 and $penc <= 3) {
        $wbg = '#0F0';
    } elseif ($penc > 3 and $penc <= 5) {
        $wbg = '#FF0';
    } elseif ($penc > 5) {
        $wbg = '#F00';
    } else {
        $wbg = '';
    }
    return $wbg;
}

function rasio($bbm)
{
    if ($bbm > 0 and $bbm <= 3.5) {
        $wbm = '#F00';
    }
    return $wbm;
}

function ribu($nilai)
{
    return number_format($nilai, 0, ',', '.');
}
function ribu_koma($nilai)
{
    return number_format($nilai, 2, ',', '.');
}
function ke_petik($fl)
{
    $fl = str_replace("!", "'", $fl);
    return $fl;
}
function seru($fl)
{
    $fl = str_replace("'", "!", $fl);
    return $fl;
}
function koma_titik($fl)
{
    $fl = str_replace(",", ".", $fl);
    return $fl;
}
function uk($fl)
{
    $fl = str_replace("_", " ", $fl);
    return $fl;
}
function ur($fl)
{
    $fl = str_replace("REG", "Region ", $fl);
    return $fl;
}

function perf_count($region)
{
    if (substr($region, 0, 3) == 'REG') {
        $b = "lokasi='" . $region . "' and rank='AREA' ";
    } elseif (substr($region, 0, 4) == 'AREA') {
        $b = "ar='" . $region . "' and rank='ESTATE' ";
    } elseif (substr($region, 3, 1) == 'E') {
        $b = "kelompok='" . $region . "' and rank='DIVISI' and kkr='AKTIF' ";
    }
    return $b;
}

function perf_sum($region)
{
    if (substr($region, 0, 3) == 'BGA' or substr($region, 0, 3) == 'KAL' or substr($region, 0, 3) == 'RIA') {
        $esum = "id_lokasi=''";
    } elseif (substr($region, 0, 3) == 'REG') {
        $esum = "id_region='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'Are') {
        $esum = "id_area='" . $region . "'";
    } else {
        $esum = "estate='" . $region . "'";
    }
    return $esum;
}

function esum($region)
{
    if (substr($region, 0, 3) <> 'BGA' or substr($region, 0, 3) <> 'REG' or substr($region, 0, 3) <> 'ARE' or substr($region, 0, 3) <> 'KAL' or substr($region, 0, 3) <> 'RIA') {
        if (strlen($region) == 4) {
            $est = 'LEFT(estate,4)';
        } else {
            $est = 'estate';
        }
    } else {
        $est = 'estate';
    }
    if (substr($region, 0, 3) == 'BGA') {
        $esum = "id_lokasi in('KALTENG','KALBAR','RIAU') ";
    } elseif (substr($region, 0, 3) == 'KAL' or substr($region, 0, 3) == 'RIA') {
        $esum = "id_lokasi='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'REG') {
        $esum = "id_region='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'Are') {
        $esum = "id_area='" . $region . "'";
    } else {
        $esum = $est . "='" . $region . "'";
    }
    return $esum;
}

function msum_SQL($region)
{
    if (substr($region, 0, 3) == 'BGA') {
        $msum = "a.nama_provinsi >''";
    } elseif (substr($region, 0, 3) == 'KAL' or substr($region, 0, 3) == 'RIA') {
        $msum = "a.nama_provinsi='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'MDO') {
        $esum = "a.class='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'REG') {
        $msum = "a.nama_region='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'Are') {
        $msum = "id_area='" . $region . "'";
    } else {
        $msum = "b.mill='" . $region . "'";
    }
    return $msum;
}

function esum_SQL($region)
{
    if (substr($region, 0, 3) <> 'BGA' or substr($region, 0, 3) <> 'REG' or substr($region, 0, 3) <> 'ARE' or substr($region, 0, 3) <> 'KAL' or substr($region, 0, 3) <> 'RIA') {
        if (strlen($region) == 4) {
            $est = 'LEFT(b.estate,4)';
        } else {
            $est = 'b.estate';
        }
    } else {
        $est = 'b.estate';
    }
    if (substr($region, 0, 3) == 'BGA') {
        $esum = "a.nama_provinsi >''";
    } elseif (substr($region, 0, 3) == 'KAL' or substr($region, 0, 3) == 'RIA') {
        $esum = "a.nama_provinsi='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'MDO') {
        $esum = "a.class='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'REG') {
        $esum = "a.nama_region='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'Are') {
        $esum = "id_area='" . $region . "'";
    } else {
        $esum = $est . "='" . $region . "'";
    }
    return $esum;
}

function msum($region)
{
    if (substr($region, 0, 3) == 'BGA') {
        $msum = "id_area>'' ";
    } elseif (substr($region, 0, 3) == 'KAL' or substr($region, 0, 3) == 'RIA') {
        $msum = "id_lokasi='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'REG') {
        $msum = "id_region='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'Are') {
        $msum = "id_area='" . $region . "'";
    } else {
        $msum = "mill='" . $region . "'";
    }
    return $msum;
}

function tsum($region)
{
    if (substr($region, 0, 3) == 'BGA') {
        $tsum = "id_area>'' ";
    } elseif (substr($region, 0, 3) == 'KAL' or substr($region, 0, 3) == 'RIA') {
        $tsum = "id_lokasi='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'REG') {
        $tsum = "id_region='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'Are') {
        $tsum = "id_area='" . $region . "'";
    } else {
        $tsum = "traksi='" . $region . "'";
    }
    return $tsum;
}

function mbsum($region)
{
    $esum = "estate='" . $region . "'";
    return $esum;
}


function hol_mill($ml)
{
    if (substr($ml, 0, 3) == 'BGA' || substr($ml, 0, 3) == 'REG' || substr($ml, 0, 3) == 'MDO' || substr($ml, 0, 3) == 'Are' || substr($ml, 0, 3) == 'KAL' || substr($ml, 0, 3) == 'RIA') {
        $ml = str_replace('BGA', 17, $ml);
        $ml = str_replace('KALTENG', 9, $ml);
        $ml = str_replace('KALBAR', 7, $ml);
        $ml = str_replace('RIAU', 1, $ml);
        $ml = str_replace('MDO1', 3, $ml);
        $ml = str_replace('MDO2', 4, $ml);
        $ml = str_replace('MDO3', 4, $ml);
        $ml = str_replace('MDO4', 6, $ml);
        $ml = str_replace('REG1', 2, $ml);
        $ml = str_replace('REG2', 4, $ml);
        $ml = str_replace('REG3', 3, $ml);
        $ml = str_replace('REG4A', 1, $ml);
        $ml = str_replace('REG4B', 2, $ml);
        $ml = str_replace('REG5', 1, $ml);
        $ml = str_replace('REG6', 1, $ml);
        $ml = str_replace('REG7', 1, $ml);
        $ml = str_replace('Area_1', 1, $ml);
        $ml = str_replace('Area_2A', 1, $ml);
        $ml = str_replace('Area_2B', 0, $ml);
        $ml = str_replace('Area_3A', 1, $ml);
        $ml = str_replace('Area_3B', 1, $ml);
        $ml = str_replace('Area_4A', 1, $ml);
        $ml = str_replace('Area_4B', 1, $ml);
        $ml = str_replace('Area_5A', 1, $ml);
        $ml = str_replace('Area_5B', 1, $ml);
        $ml = str_replace('Area_5C', 1, $ml);
        $ml = str_replace('Area_6A', 1, $ml);
        $ml = str_replace('Area_6B', 0, $ml);
        $ml = str_replace('Area_7A', 1, $ml);
        $ml = str_replace('Area_7B', 1, $ml);
        $ml = str_replace('Area_8A', 1, $ml);
        $ml = str_replace('Area_8B', 0, $ml);
        $ml = str_replace('Area_9', 1, $ml);
        $ml = str_replace('Area_10', 1, $ml);
    } else {
        $ml = 1;
    }

    return $ml;
}
function hol_mill2($ml)
{ //untuk pembagi hari olah 
    $ml = str_replace('BGA', 17, $ml);
    $ml = str_replace('KALTENG', 9, $ml);
    $ml = str_replace('KALBAR', 7, $ml);
    $ml = str_replace('RIAU', 1, $ml);
    $ml = str_replace('REG1', 1, $ml);
    $ml = str_replace('REG2', 1, $ml);
    $ml = str_replace('REG3', 2, $ml);
    $ml = str_replace('REG4', 2, $ml);
    $ml = str_replace('REG5A', 2, $ml);
    $ml = str_replace('REG5B', 1, $ml);
    $ml = str_replace('REG6', 2, $ml);
    $ml = str_replace('REG7A', 1, $ml);
    $ml = str_replace('REG7B', 1, $ml);
    $ml = str_replace('REG8A', 1, $ml);
    $ml = str_replace('REG8B', 1, $ml);
    $ml = str_replace('REG9', 1, $ml);
    $ml = str_replace('REG10', 1, $ml);

    return $ml;
}

function hol_traksi($ml)
{ //jumlah Traksi yang ada di area/region/lokasi
    $ml = str_replace('BGA', 12, $ml);
    $ml = str_replace('KALTENG', 5, $ml);
    $ml = str_replace('KALBAR', 6, $ml);
    $ml = str_replace('RIAU', 1, $ml);
    $ml = str_replace('REG1', 2, $ml);
    $ml = str_replace('REG2', 2, $ml);
    $ml = str_replace('REG3', 1, $ml);
    $ml = str_replace('REG4A', 1, $ml);
    $ml = str_replace('REG4B', 2, $ml);
    $ml = str_replace('REG5', 2, $ml);
    $ml = str_replace('REG6', 1, $ml);
    $ml = str_replace('REG7', 1, $ml);
    $ml = str_replace('Area_1', 1, $ml);
    $ml = str_replace('Area_2A', 1, $ml);
    $ml = str_replace('Area_2B', 0, $ml);
    $ml = str_replace('Area_3A', 1, $ml);
    $ml = str_replace('Area_3B', 0, $ml);
    $ml = str_replace('Area_4A', 1, $ml);
    $ml = str_replace('Area_4B', 0, $ml);
    $ml = str_replace('Area_5A', 1, $ml);
    $ml = str_replace('Area_5B', 0, $ml);
    $ml = str_replace('Area_5C', 0, $ml);
    $ml = str_replace('Area_6A', 1, $ml);
    $ml = str_replace('Area_6B', 0, $ml);
    $ml = str_replace('Area_7A', 1, $ml);
    $ml = str_replace('Area_7B', 1, $ml);
    $ml = str_replace('Area_8A', 1, $ml);
    $ml = str_replace('Area_8B', 1, $ml);
    $ml = str_replace('Area_9', 1, $ml);
    $ml = str_replace('Area_10', 1, $ml);
    return $ml;
}

function hh_ch($hh)
{ //untuk pembagi Curah Hujan
    $hh = str_replace('BGA', 13, $hh);
    $hh = str_replace('KALTENG', 6, $hh);
    $hh = str_replace('KALBAR', 6, $hh);
    $hh = str_replace('RIAU', 1, $hh);
    $hh = str_replace('REG1', 2, $hh);
    $hh = str_replace('REG2', 2, $hh);
    $hh = str_replace('REG3', 2, $hh);
    $hh = str_replace('REG4A', 1, $hh);
    $hh = str_replace('REG4B', 2, $hh);
    $hh = str_replace('REG5', 2, $hh);
    $hh = str_replace('REG6', 1, $hh);
    $hh = str_replace('REG7', 1, $hh);
    return $hh;
}

function bulan_nama($bln)
{
    $bln = str_replace("JANUARI", "1", $bln);
    $bln = str_replace("FEBRUARI", "2", $bln);
    $bln = str_replace("MARET", "3", $bln);
    $bln = str_replace("APRIL", "4", $bln);
    $bln = str_replace("MEI", "5", $bln);
    $bln = str_replace("JUNI", "6", $bln);
    $bln = str_replace("JULI", "7", $bln);
    $bln = str_replace("AGUSTUS", "8", $bln);
    $bln = str_replace("SEPTEMBER", "9", $bln);
    $bln = str_replace("OKTOBER", "10", $bln);
    $bln = str_replace("NOVEMBER", "11", $bln);
    $bln = str_replace("DESEMBER", "12", $bln);
    return $bln;
}
function bulan_angka($bln)
{
    $bln = str_replace("1", "JANUARI", $bln);
    $bln = str_replace("2", "FEBRUARI", $bln);
    $bln = str_replace("3", "MARET", $bln);
    $bln = str_replace("4", "APRIL", $bln);
    $bln = str_replace("5", "MEI", $bln);
    $bln = str_replace("6", "JUNI", $bln);
    $bln = str_replace("7", "JULI", $bln);
    $bln = str_replace("8", "AGUSTUS", $bln);
    $bln = str_replace("9", "SEPTEMBER", $bln);
    $bln = str_replace("10", "OKTOBER", $bln);
    $bln = str_replace("11", "NOVEMBER", $bln);
    $bln = str_replace("12", "DESEMBER", $bln);
    return $bln;
}
function ba($flx)
{
    $flx = str_replace(1, "JAN", $flx);
    $flx = str_replace(2, "FEB", $flx);
    $flx = str_replace(3, "MAR", $flx);
    $flx = str_replace(4, "APR", $flx);
    $flx = str_replace(5, "MEI", $flx);
    $flx = str_replace(6, "JUN", $flx);
    $flx = str_replace(7, "JUL", $flx);
    $flx = str_replace(8, "AGT", $flx);
    $flx = str_replace(9, "SEP", $flx);
    $flx = str_replace(10, "OKT", $flx);
    $flx = str_replace(11, "NOV", $flx);
    $flx = str_replace(12, "DES", $flx);
    return $flx;
}
function tbln($fl)
{
    $fl = str_replace("b1", "JAN", $fl);
    $fl = str_replace("b2", "FEB", $fl);
    $fl = str_replace("b3", "MAR", $fl);
    $fl = str_replace("b4", "APR", $fl);
    $fl = str_replace("b5", "MEI", $fl);
    $fl = str_replace("b6", "JUN", $fl);
    $fl = str_replace("b7", "JUL", $fl);
    $fl = str_replace("b8", "AGT", $fl);
    $fl = str_replace("b9", "SEP", $fl);
    $fl = str_replace("b10", "OKT", $fl);
    $fl = str_replace("b11", "NOV", $fl);
    $fl = str_replace("b12", "DES", $fl);
    return $fl;
}

function hh_ch2($hh)
{ //untuk pembagi Curah Hujan
    $hh = str_replace('BGA', 13, $hh);
    $hh = str_replace('KALTENG', 6, $hh);
    $hh = str_replace('KALBAR', 6, $hh);
    $hh = str_replace('RIAU', 1, $hh);
    $hh = str_replace('REG1', 2, $hh);
    $hh = str_replace('REG2', 2, $hh);
    $hh = str_replace('REG3', 2, $hh);
    $hh = str_replace('REG4A', 1, $hh);
    $hh = str_replace('REG4B', 2, $hh);
    $hh = str_replace('REG5', 2, $hh);
    $hh = str_replace('REG6', 1, $hh);
    $hh = str_replace('REG7', 1, $hh);
    $hh = str_replace("1", 1, $hh);
    $hh = str_replace("2", 1, $hh);
    $hh = str_replace("3AB", 1, $hh);
    $hh = str_replace("4AB", 1, $hh);
    $hh = str_replace("5AB", 1, $hh);
    $hh = str_replace("5C", 1, $hh);
    $hh = str_replace("6AB", 1, $hh);
    $hh = str_replace("7A", 1, $hh);
    $hh = str_replace("7B", 1, $hh);
    $hh = str_replace("8A", 1, $hh);
    $hh = str_replace("8B", 1, $hh);
    $hh = str_replace("9", 1, $hh);
    $hh = str_replace("10", 1, $hh);
    return $hh;
}

function ch($ch)
{
    $ch = str_replace("1", "1", $ch);
    $ch = str_replace("2", "2", $ch);
    $ch = str_replace("3AB", "3AB", $ch);
    $ch = str_replace("4AB", "4AB", $ch);
    $ch = str_replace("5AB", "5AB", $ch);
    $ch = str_replace("5C", "5C", $ch);
    $ch = str_replace("6AB", "6AB", $ch);
    $ch = str_replace("7A", "7A", $ch);
    $ch = str_replace("7B", "7B", $ch);
    $ch = str_replace("8A", "8A", $ch);
    $ch = str_replace("8B", "8B", $ch);
    $ch = str_replace("9", "9", $ch);
    $ch = str_replace("10", "10", $ch);
    return $ch;
}

function mb($mb)
{
    $mb = str_replace(0, "-Pilih-", $mb);
    $mb = str_replace(1, "Ripeness", $mb);
    $mb = str_replace(2, "Kontaminasi", $mb);
    $mb = str_replace(3, "Losess", $mb);
    $mb = str_replace(4, "Unripe", $mb);
    $mb = str_replace(5, "V-cut", $mb);
    $mb = str_replace(6, "Underripe", $mb);
    $mb = str_replace(7, "Overripe", $mb);

    return $mb;
}
function trs($trs)
{
    $trs = str_replace('PR', "PRODUKSI TBS INTERNAL", $trs);
    $trs = str_replace('HM', "HM ALAT BERAT", $trs);
    return $trs;
}

function mn($trs)
{
    $trs = str_replace(1, "FFB PRODUCTION", $trs);
    $trs = str_replace(2, "MILL PROCESS", $trs);
    $trs = str_replace(3, "MILL EXTRACTION", $trs);
    $trs = str_replace(4, "HARVESTING", $trs);
    $trs = str_replace(5, "FFB QUALITY", $trs);
    $trs = str_replace(6, "RAINFALL", $trs);
    $trs = str_replace(7, "TRACTION", $trs);
    return $trs;
}

function grouping_traksi($tbl)
{
    $orderedKeys = ['BGA', 'CMNT', 'CKMT', 'CPNT', 'CCMT', 'RAYON 1', 'CMGT', 'CKNT', 'CBNT', 'CKBT', 'RAYON 2', 'CHJT', 'CNJT', 'CBJT', 'PNDT', 'RAYON 3'];

    $data = array_map(function ($key) use ($tbl) {
        foreach ($tbl as $item) {
            if ($item['nama_region'] === $key) {
                return $item;
            }
        }
    }, $orderedKeys);

    return $orderedKeys;
}

function tgl_indo($date)
{
    $date = date('Y-m-d', strtotime($date));
    if ($date == '0000-00-00')
        return 'Tanggal Kosong';
    $tgl = substr($date, 8, 2);
    $bln = substr($date, 5, 2);
    $thn = substr($date, 0, 4);
    switch ($bln) {
        case 1: {
                $bln = 'Januari';
            }
            break;
        case 2: {
                $bln = 'Februari';
            }
            break;
        case 3: {
                $bln = 'Maret';
            }
            break;
        case 4: {
                $bln = 'April';
            }
            break;
        case 5: {
                $bln = 'Mei';
            }
            break;
        case 6: {
                $bln = "Juni";
            }
            break;
        case 7: {
                $bln = 'Juli';
            }
            break;
        case 8: {
                $bln = 'Agustus';
            }
            break;
        case 9: {
                $bln = 'September';
            }
            break;
        case 10: {
                $bln = 'Oktober';
            }
            break;
        case 11: {
                $bln = 'November';
            }
            break;
        case 12: {
                $bln = 'Desember';
            }
            break;
        default: {
                $bln = 'UnKnown';
            }
            break;
    }
    $hari = date('N', strtotime($date));
    switch ($hari) {
        case 0: {
                $hari = 'Minggu';
            }
            break;
        case 1: {
                $hari = 'Senin';
            }
            break;
        case 2: {
                $hari = 'Selasa';
            }
            break;
        case 3: {
                $hari = 'Rabu';
            }
            break;
        case 4: {
                $hari = 'Kamis';
            }
            break;
        case 5: {
                $hari = "Jum'at";
            }
            break;
        case 6: {
                $hari = 'Sabtu';
            }
            break;
        default: {
                $hari = 'Minggu';
            }
            break; //UnKnown
    }
    $tanggalIndonesia = $hari . ", " . $tgl . " " . $bln . " " . $thn;
    return $tanggalIndonesia;
}

function hari($date)
{
    $date = date('Y-m-d', strtotime($date));
    if ($date == '0000-00-00')
        return 'xx';
    $hari = date('N', strtotime($date));
    switch ($hari) {
        case 0: {
                $hari = 'Mgu';
            }
            break;
        case 1: {
                $hari = 'Sen';
            }
            break;
        case 2: {
                $hari = 'Sel';
            }
            break;
        case 3: {
                $hari = 'Rab';
            }
            break;
        case 4: {
                $hari = 'Kam';
            }
            break;
        case 5: {
                $hari = "Jum";
            }
            break;
        case 6: {
                $hari = 'Sab';
            }
            break;
        default: {
                $hari = 'Mgu';
            }
            break;
    }
    return $hari;
}

function bagi_kali_2v_100($a, $b)
{

    if ($a == 0 || $b == 0) {
        $hasil = 0;
    } else {
        $hasil = ($a / $b) * 100;
    }
    return $hasil;
}
function bagi_kali_3v_100($a, $b, $c)
{

    if ($a == 0 || $b == 0 || $c == 0) {
        $hasil = 0;
    } else {
        $hasil = ($a / ($b * $c)) * 100;
    }
    return $hasil;
}

function bagi_kali_2v_1000($a, $b)
{

    if ($a == 0 || $b == 0) {
        $hasil = 0;
    } else {
        $hasil = ($a / $b) * 1000;
    }
    return $hasil;
}

function kali_bagi_1000($a, $b)
{

    if ($a == 0 || $b == 0) {
        $hasil = 0;
    } else {
        $hasil = ($a * $b) / 1000;
    }
    return $hasil;
}

function pembagian($a, $b)
{

    if ($a == 0 || $b == 0) {
        $hasil = 0;
    } else {
        $hasil = $a / $b;
    }
    return $hasil;
}
function bagi_1000($a)
{

    if ($a == 0) {
        $hasil = 0;
    } else {
        $hasil = $a / 1000;
    }
    return $hasil;
}


function ach($a, $b)
{

    if ($a == 0 || $b == 0) {
        $ach = 0;
    } else {
        $ach = ($a / $b) * 100;
    }
    return $ach;
}

function growth($a, $b)
{

    if ($a == 0 || $b == 0) {
        $growth =  0;
    } else {
        $growth = (($a - $b) / $b) * 100;
    }
    return $growth;
}


// FUNGSI SQL
function sdhi($mb)
{
    if ($mb == '01') {
        $mb = 'tgl1';
    } elseif ($mb == '02') {
        $mb = 'tgl1+tgl2';
    } elseif ($mb == '03') {
        $mb = 'tgl1+tgl2+tgl3';
    } elseif ($mb == '04') {
        $mb = 'tgl1+tgl2+tgl3+tgl4';
    } elseif ($mb == '05') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5';
    } elseif ($mb == '06') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6';
    } elseif ($mb == '07') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7';
    } elseif ($mb == '08') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8';
    } elseif ($mb == '09') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9';
    } elseif ($mb == '10') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10';
    } elseif ($mb == '11') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11';
    } elseif ($mb == '12') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12';
    } elseif ($mb == '13') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13';
    } elseif ($mb == '14') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14';
    } elseif ($mb == '15') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15';
    } elseif ($mb == '16') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16';
    } elseif ($mb == '17') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17';
    } elseif ($mb == '18') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18';
    } elseif ($mb == '19') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19';
    } elseif ($mb == '20') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20';
    } elseif ($mb == '21') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21';
    } elseif ($mb == '22') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22';
    } elseif ($mb == '23') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23';
    } elseif ($mb == '24') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24';
    } elseif ($mb == '25') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25';
    } elseif ($mb == '26') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26';
    } elseif ($mb == '27') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26+tgl27';
    } elseif ($mb == '28') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26+tgl27+tgl28';
    } elseif ($mb == '29') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26+tgl27+tgl28+tgl29';
    } elseif ($mb == '30') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26+tgl27+tgl28+tgl29+tgl30';
    } elseif ($mb == '31') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26+tgl27+tgl28+tgl29+tgl30+tgl31';
    }
    return $mb;
}
function sbln($mb)
{
    $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26+tgl27+tgl28+tgl29+tgl30+tgl31';
    return $mb;
}

function sthn($mb)
{
    $mb = 'b1+b2+b3+b4+b5+b6+b7+b8+b9+b10+b11+b12';
    return $mb;
}

function sdbi($mb)
{
    if ($mb == '1') {
        $mb = 'b1';
    } elseif ($mb == '2') {
        $mb = 'b1+b2';
    } elseif ($mb == '3') {
        $mb = 'b1+b2+b3';
    } elseif ($mb == '4') {
        $mb = 'b1+b2+b3+b4';
    } elseif ($mb == '5') {
        $mb = 'b1+b2+b3+b4+b5';
    } elseif ($mb == '6') {
        $mb = 'b1+b2+b3+b4+b5+b6';
    } elseif ($mb == '7') {
        $mb = 'b1+b2+b3+b4+b5+b6+b7';
    } elseif ($mb == '8') {
        $mb = 'b1+b2+b3+b4+b5+b6+b7+b8';
    } elseif ($mb == '9') {
        $mb = 'b1+b2+b3+b4+b5+b6+b7+b8+b9';
    } elseif ($mb == '10') {
        $mb = 'b1+b2+b3+b4+b5+b6+b7+b8+b9+b10';
    } elseif ($mb == '11') {
        $mb = 'b1+b2+b3+b4+b5+b6+b7+b8+b9+b10+b11';
    } elseif ($mb == '12') {
        $mb = 'b1+b2+b3+b4+b5+b6+b7+b8+b9+b10+b11+b12';
    }
    return $mb;
}

function sdbl($mb)
{
    if ($mb == '1') {
        $mb = '';
    } elseif ($mb == '2') {
        $mb = 'b1';
    } elseif ($mb == '3') {
        $mb = 'b1+b2';
    } elseif ($mb == '4') {
        $mb = 'b1+b2+b3';
    } elseif ($mb == '5') {
        $mb = 'b1+b2+b3+b4';
    } elseif ($mb == '6') {
        $mb = 'b1+b2+b3+b4+b5';
    } elseif ($mb == '7') {
        $mb = 'b1+b2+b3+b4+b5+b6';
    } elseif ($mb == '8') {
        $mb = 'b1+b2+b3+b4+b5+b6+b7';
    } elseif ($mb == '9') {
        $mb = 'b1+b2+b3+b4+b5+b6+b7+b8';
    } elseif ($mb == '10') {
        $mb = 'b1+b2+b3+b4+b5+b6+b7+b8+b9';
    } elseif ($mb == '11') {
        $mb = 'b1+b2+b3+b4+b5+b6+b7+b8+b9+b10';
    } elseif ($mb == '12') {
        $mb = 'b1+b2+b3+b4+b5+b6+b7+b8+b9+b10+b11';
    }
    return $mb;
}

// FUNGSI PHP
function sum_tgl($b1, $tbl)
{
    $x = 0;
    foreach ($tbl as $kk => $row) {
        if ($row['periode'] == $b1 && $row['ket'] == '') {
            $x += 1;
        }
    }
    return $x;
}
// ESTATE
function get_bi4_est_avg($b1, $b2, $b3, $b4, $tbl, $pu)
{
    $bg1 = $bg2 = $bg3 = $bg4 = 0;
    $n1 = $n2 = $n3 = $n4 = 0;

    foreach ($tbl as $l) {
        // Pastikan data numerik dan bersihkan dari karakter aneh
        $value_b1 = (float) preg_replace('/[^0-9.\-]/', '', (string)$l[$b1]);
        $value_b2 = (float) preg_replace('/[^0-9.\-]/', '', (string)$l[$b2]);
        $value_b3 = (float) preg_replace('/[^0-9.\-]/', '', (string)$l[$b3]);
        $value_b4 = (float) preg_replace('/[^0-9.\-]/', '', (string)$l[$b4]);

        // Satu kali pengecekan kondisi lokasi/estate
        $match = (
            ($pu == 'BGA' && $l['estate'] != '') ||
            ($l['id_lokasi'] == $pu) ||
            ($l['class'] == $pu) ||
            ($l['id_region'] == $pu) ||
            (substr($l['estate'], 0, 4) == $pu) ||
            ($l['estate'] == $pu)
        );

        if ($value_b1 > 0 && $match) {
            $bg1 += $value_b1;
            $n1++;
        }
        if ($value_b2 > 0 && $match) {
            $bg2 += $value_b2;
            $n2++;
        }
        if ($value_b3 > 0 && $match) {
            $bg3 += $value_b3;
            $n3++;
        }
        if ($value_b4 > 0 && $match) {
            $bg4 += $value_b4;
            $n4++;
        }
    }

    // Hitung rata-rata tiap kolom (gunakan fungsi pembagian)
    $x1 = pembagian($bg1, $n1);
    $x2 = pembagian($bg2, $n2);
    $x3 = pembagian($bg3, $n3);
    $x4 = pembagian($bg4, $n4);

    return [$x1, $x2, $x3, $x4];
}



function get_sdbi_est($b1, $b2, $b3, $b4, $tbl, $pu)
{
    $bg1 = 0;
    $bg2 = 0;
    $bg3 = 0;
    $bg4 = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if (strtoupper($l['estate']) == strtoupper($pu)) {
            $bg1 = (float)$l[$b1];
            $bg2 = (float)$l[$b2];
            $bg3 = (float)$l[$b3];
            $bg4 = (float)$l[$b4];
        }
        if ($kk === $long) {
            $data = [$bg1, $bg2, $bg3, $bg4];
        }
    }

    return $data;
}
function get_sum_sdbi_est($b1, $b2, $b3, $b4, $tbl, $pu)
{
    $bg1 = 0;
    $bg2 = 0;
    $bg3 = 0;
    $bg4 = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if (strtoupper($l['estate']) == strtoupper($pu)) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        }
        if ($kk === $long) {
            $data = [$bg1, $bg2, $bg3, $bg4];
        }
    }

    return $data;
}
function get_sum_sdbi_total($b1, $tbl, $pu)
{
    $total = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && $l['periode'] == $b1 && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $total += (float)$l['total'];
        } elseif ($l['id_lokasi'] == $pu && $l['periode'] == $b1) {
            $total += (float)$l['total'];
        } elseif ($l['class'] == $pu && $l['periode'] == $b1) {
            $total += (float)$l['total'];
        } elseif ($l['id_region'] == $pu && $l['periode'] == $b1) {
            $total += (float)$l['total'];
            // } elseif ($l['id_area'] == $pu && $l['periode'] == $b1) {
            //     $total += (float)$l['total'];
        } elseif (substr($l['estate'], 0, 4) == $pu && $l['periode'] == $b1) {
            $total += (float)$l['total'];
        } elseif ($l['estate'] == $pu && $l['periode'] == $b1) {
            $total += (float)$l['total'];
        }
        if ($kk === $long) {
            $total = $total;
        }
    }

    return $total;
}
function get_sum_bi_estate_b5_id($b1, $b2, $b3, $b4, $b5, $tbl, $pu, $id)
{
    $bg1 = 0;
    $bg2 = 0;
    $bg3 = 0;
    $bg4 = 0;
    $bg5 = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && $l['estate'] > '' && $l['id_detail'] == $id) {
            $bg1 = (float)$l[$b1];
            $bg2 = (float)$l[$b2];
            $bg3 = (float)$l[$b3];
            $bg4 = (float)$l[$b4];
            $bg5 = (float)$l[$b5];
        } elseif ($l['id_lokasi'] == $pu && $l['id_detail'] == $id) {
            $bg1 = (float)$l[$b1];
            $bg2 = (float)$l[$b2];
            $bg3 = (float)$l[$b3];
            $bg4 = (float)$l[$b4];
            $bg5 = (float)$l[$b5];
        } elseif ($l['id_region'] == $pu && $l['id_detail'] == $id) {
            $bg1 = (float)$l[$b1];
            $bg2 = (float)$l[$b2];
            $bg3 = (float)$l[$b3];
            $bg4 = (float)$l[$b4];
            $bg5 = (float)$l[$b5];
            // } elseif ($l['id_area'] == $pu && $l['id_detail'] == $id) {
            //     $bg1 = (float)$l[$b1];
            //     $bg2 = (float)$l[$b2];
            //     $bg3 = (float)$l[$b3];
            //     $bg4 = (float)$l[$b4];
            //     $bg5 = (float)$l[$b5];
        } elseif (substr($l['estate'], 0, 4) == $pu && $l['id_detail'] == $id) {
            $bg1 = (float)$l[$b1];
            $bg2 = (float)$l[$b2];
            $bg3 = (float)$l[$b3];
            $bg4 = (float)$l[$b4];
            $bg5 = (float)$l[$b5];
        } elseif ($l['estate'] == $pu && $l['id_detail'] == $id) {
            $bg1 = (float)$l[$b1];
            $bg2 = (float)$l[$b2];
            $bg3 = (float)$l[$b3];
            $bg4 = (float)$l[$b4];
            $bg5 = (float)$l[$b5];
        }

        if ($kk === $long) {
            $data = [$bg1, $bg2, $bg3,  $bg4, $bg5];
        }
    }

    return $data;
}
function get_sum_sdbi_estate($b1, $b2, $b3, $b4, $tbl, $pu)
{
    $bg1 = 0;
    $bg2 = 0;
    $bg3 = 0;
    $bg4 = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        } elseif ($l['id_lokasi'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        } elseif ($l['class'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        } elseif ($l['id_region'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
            // } elseif ($l['id_area'] == $pu) {
            //     $bg1 += (float)$l[$b1];
            //     $bg2 += (float)$l[$b2];
            //     $bg3 += (float)$l[$b3];
            //     $bg4 += (float)$l[$b4];
        } elseif (substr($l['estate'], 0, 4) == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        } elseif ($l['estate'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        }
        if ($kk === $long) {
            $data = [$bg1, $bg2, $bg3,  $bg4,];
        }
    }

    return $data;
}


function get_sum_bi_estate_b5_avg($b1, $b2, $b3, $b4, $b5, $tbl, $pu)
{
    $bg1 = $bg2 = $bg3 = $bg4 = $bg5 = 0;
    $n1 = $n2 = $n3 = $n4 = $n5 = 0; // n terpisah untuk tiap bulan

    foreach ($tbl as $l) {
        // Ambil dan pastikan nilainya numerik
        $value_b1 = (float) preg_replace('/[^0-9.\-]/', '', (string)$l[$b1]);
        $value_b2 = (float) preg_replace('/[^0-9.\-]/', '', (string)$l[$b2]);
        $value_b3 = (float) preg_replace('/[^0-9.\-]/', '', (string)$l[$b3]);
        $value_b4 = (float) preg_replace('/[^0-9.\-]/', '', (string)$l[$b4]);
        $value_b5 = (float) preg_replace('/[^0-9.\-]/', '', (string)$l[$b5]);

        // fungsi bantu untuk cek kondisi estate
        $match = (
            ($pu == 'BGA' && $l['estate'] != '') ||
            ($l['id_lokasi'] == $pu) ||
            ($l['class'] == $pu) ||
            ($l['id_region'] == $pu) ||
            (substr($l['estate'], 0, 4) == $pu) ||
            ($l['estate'] == $pu)
        );

        if ($value_b1 > 0 && $match) {
            $bg1 += $value_b1;
            $n1++;
        }
        if ($value_b2 > 0 && $match) {
            $bg2 += $value_b2;
            $n2++;
        }
        if ($value_b3 > 0 && $match) {
            $bg3 += $value_b3;
            $n3++;
        }
        if ($value_b4 > 0 && $match) {
            $bg4 += $value_b4;
            $n4++;
        }
        if ($value_b5 > 0 && $match) {
            $bg5 += $value_b5;
            $n5++;
        }
    }

    // hitung rata-rata masing-masing bulan
    $x1 = pembagian($bg1, $n1);
    $x2 = pembagian($bg2, $n2);
    $x3 = pembagian($bg3, $n3);
    $x4 = pembagian($bg4, $n4);
    $x5 = pembagian($bg5, $n5);

    return [$x1, $x2, $x3, $x4, $x5];
}


function get_sum_bi_estate_b5($b1, $b2, $b3, $b4, $b5, $tbl, $pu)
{
    $bg1 = 0;
    $bg2 = 0;
    $bg3 = 0;
    $bg4 = 0;
    $bg5 = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($l['estate'] == strtoupper($pu)) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
            $bg5 += (float)$l[$b5];
        }
        if ($kk === $long) {
            $data = [$bg1, $bg2, $bg3,  $bg4, $bg5];
        }
    }

    return $data;
}

function get_sum_sdbi_estate_b5($b1, $b2, $b3, $b4, $b5, $tbl, $pu)
{
    $bg1 = 0;
    $bg2 = 0;
    $bg3 = 0;
    $bg4 = 0;
    $bg5 = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
            $bg5 += (float)$l[$b5];
        } elseif ($l['id_lokasi'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
            $bg5 += (float)$l[$b5];
        } elseif ($l['class'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
            $bg5 += (float)$l[$b5];
        } elseif ($l['id_region'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
            $bg5 += (float)$l[$b5];
            // } elseif ($l['id_area'] == $pu) {
            //     $bg1 += (float)$l[$b1];
            //     $bg2 += (float)$l[$b2];
            //     $bg3 += (float)$l[$b3];
            //     $bg4 += (float)$l[$b4];
            //     $bg5 += (float)$l[$b5];
        } elseif (substr($l['estate'], 0, 4) == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
            $bg5 += (float)$l[$b5];
        } elseif ($l['estate'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
            $bg5 += (float)$l[$b5];
        }
        if ($kk === $long) {
            $data = [$bg1, $bg2, $bg3,  $bg4, $bg5];
        }
    }

    return $data;
}

function get_bi($bln, $tbl, $pu)
{
    $bl = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
        if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
            $bl = (float)$pt1[$bln];
        } elseif ($pt1['id_lokasi'] == $pu) {
            $bl = (float)$pt1[$bln];
        } elseif ($pt1['class'] == $pu) {
            $bl = (float)$pt1[$bln];
        } elseif ($pt1['id_region'] == $pu) {
            $bl = (float)$pt1[$bln];
            // } elseif ($pt1['id_area'] == $pu) {
            //     $bl = (float)$pt1[$bln];
        } elseif (substr($pt1['estate'], 0, 4) == $pu) {
            $bl = (float)$pt1[$bln];
        } elseif ($pt1['estate'] == $pu) {
            $bl = (float)$pt1[$bln];
        }
        if ($b === $a) {
            $hasil_bl = $bl;
        }
    }

    return $hasil_bl;
}
function get_sum_bi_est_tid($tbl, $pu, $thn, $bi, $id_detail)
{
    $b = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $k => $pt2) {
        if ($pu == 'BGA' && $pt2['tahun'] == $thn && $pt2['id_detail'] == $id_detail && ($pt2['id_lokasi'] == 'KALTENG' || $pt2['id_lokasi'] == 'KALBAR' || $pt2['id_lokasi'] == 'RIAU')) {
            $b += (float)$pt2[$bi];
        } elseif ($pt2['id_lokasi'] == $pu && $pt2['tahun'] == $thn && $pt2['id_detail'] == $id_detail) {
            $b += (float)$pt2[$bi];
        } elseif ($pt2['class'] == $pu && $pt2['tahun'] == $thn && $pt2['id_detail'] == $id_detail) {
            $b += (float)$pt2[$bi];
        } elseif ($pt2['id_region'] == $pu && $pt2['tahun'] == $thn && $pt2['id_detail'] == $id_detail) {
            $b += (float)$pt2[$bi];
            // } elseif ($pt2['id_area'] == $pu && $pt2['tahun'] == $thn && $pt2['id_detail'] == $id_detail) {
            //     $b += (float)$pt2[$bi];
        } elseif (substr($pt2['estate'], 0, 4) == $pu && $pt2['tahun'] == $thn && $pt2['id_detail'] == $id_detail) {
            $b += (float)$pt2[$bi];
        } elseif ($pt2['estate'] ==  $pu && $pt2['tahun'] == $thn && $pt2['id_detail'] == $id_detail) {
            $b += (float)$pt2[$bi];
        }
        if ($k === $long) {
            $hasil = $b;
        }
    }
    return $hasil;
}
function get_sum_bi_ancak($bln, $tbl, $pu)
{
    $lght = $tbl->num_rows - 1;
    $hck = 0;
    foreach ($tbl as $kk => $bh) {
        if ($pu == 'BGA' && ($bh['id_lokasi'] == 'KALTENG' || $bh['id_lokasi'] == 'KALBAR' || $bh['id_lokasi'] == 'RIAU')) {
            $hck += (float)$bh[$bln];
        } elseif ($bh['id_lokasi'] == $pu) {
            $hck += (float)$bh[$bln];
        } elseif ($bh['class'] == $pu) {
            $hck += (float)$bh[$bln];
        } elseif ($bh['id_region'] == $pu) {
            $hck += (float)$bh[$bln];
            // } elseif ($bh['id_area'] == $pu) {
            //     $hck += (float)$bh[$bln];
        } elseif (substr($bh['estate'], 0, 4) == $pu) {
            $hck += (float)$bh[$bln];
        } elseif ($bh['estate'] == $pu) {
            $hck += (float)$bh[$bln];
        }
        if ($kk === $lght) {
            $ancak = $hck;
        }
    }
    return $ancak;
}

function get_sum_bi_avarage($bln, $tbl, $pu)
{
    if (is_array($tbl)) {
        $a = count($tbl) - 1;
    } elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
        $a = $tbl->num_rows - 1;
    } else {
        $a = 0;
    }
    $bl = 0;
    $n = 0;
    foreach ($tbl as $b => $pt1) {
        $value = (float)$pt1[$bln];
        if ($value > 0) {
            if ($pu == 'BGA' && $pt1['estate'] != '') {
                $bl += $value;
                $n++;
            } elseif ($pt1['id_lokasi'] == $pu) {
                $bl += $value;
                $n++;
            } elseif ($pt1['class'] == $pu) {
                $bl += $value;
                $n++;
            } elseif ($pt1['id_region'] == $pu) {
                $bl += $value;
                $n++;
            } elseif (substr($pt1['estate'], 0, 4) == $pu) {
                $bl += $value;
                $n++;
            } elseif ($pt1['estate'] == $pu) {
                $bl += $value;
                $n++;
            }
        }
        if ($b == $a) {
            $hasil_bl = pembagian($bl, $n);
        }
    }

    return $hasil_bl;
}


function get_sum_bl($bln, $tbl, $pu)
{
    $bl = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
        if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
            $bl += (float)$pt1[$bln];
        } elseif ($pt1['id_lokasi'] == $pu) {
            $bl += (float)$pt1[$bln];
        } elseif ($pt1['class'] == $pu) {
            $bl += (float)$pt1[$bln];
        } elseif ($pt1['id_region'] == $pu) {
            $bl += (float)$pt1[$bln];
            // } elseif ($pt1['id_area'] == $pu) {
            //     $bl += (float)$pt1[$bln];
        } elseif (substr($pt1['estate'], 0, 4) == $pu) {
            $bl += (float)$pt1[$bln];
        } elseif ($pt1['estate'] == $pu) {
            $bl += (float)$pt1[$bln];
        }
        if ($b == $a) {
            $hasil_bl = $bl;
        }
    }

    return $hasil_bl;
}
function get_sum_sdhi_bi($ptg1, $bln, $tbl, $pu)
{
    // caching kondisi PU
    $isBGA = ($pu === 'BGA');
    $validLokasi = ['KALTENG', 'KALBAR', 'RIAU'];

    $total = 0;
    foreach ($tbl as $row) {
        // skip jika bulan tidak cocok
        if ($row['periode'] != $bln) continue;

        // cek kecocokan unit sekali saja
        $match =
            ($isBGA && in_array($row['id_lokasi'], $validLokasi)) ||
            $row['id_lokasi'] == $pu ||
            $row['id_region'] == $pu ||
            $row['id_area'] == $pu ||
            substr($row['estate'], 0, 4) == $pu ||
            $row['estate'] == $pu;

        if ($match) {
            $total += (float)$row[$ptg1];
        }
    }

    return $total;
}

function get_sum_tsdhi_estate($w0, $bln, $tbl, $pu)
{
    $lp = 0;
    $max = (int)$w0; // konversi ke integer, misal '08' jadi 8

    foreach ($tbl as $pt1) {
        // --- Hitung total tgl1 s.d. tglN (lebih cepat) ---
        $tg = 0;
        for ($i = 1; $i <= $max; $i++) {
            $key = 'tgl' . $i;
            $tg += (float)($pt1[$key] ?? 0);
        }

        // --- Cek kondisi lokasi ---
        $match = false;
        if (
            $pu == 'BGA' && $pt1['periode'] == $bln &&
            in_array($pt1['id_lokasi'], ['KALTENG', 'KALBAR', 'RIAU'])
        ) {
            $match = true;
        } elseif ($pt1['periode'] == $bln && (
            $pt1['id_lokasi'] == $pu ||
            $pt1['class'] == $pu ||
            $pt1['id_region'] == $pu ||
            substr($pt1['estate'], 0, 4) == $pu ||
            $pt1['estate'] == $pu
        )) {
            $match = true;
        }

        if ($match) {
            $lp += $tg;
        }
    }

    return $lp;
}


function get_mbsum_sbi_id($bln1, $tbl, $id, $pu)
{

    $lp = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $bfr2) {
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
        if ($pu == 'BGA' && ($bfr2['estate'] > '') && $bfr2['id_detail'] == $id) {
            $lp += $bl;
        } elseif ($bfr2['id_lokasi'] == $pu && $bfr2['id_detail'] == $id) {
            $lp += $bl;
        } elseif ($bfr2['class'] == $pu && $bfr2['id_detail'] == $id) {
            $lp += $bl;
        } elseif ($bfr2['id_region'] == $pu && $bfr2['id_detail'] == $id) {
            $lp += $bl;
            // } elseif ($bfr2['id_area'] == $pu && $bfr2['id_detail'] == $id) {
            //     $lp += $bl;
        } elseif (substr($bfr2['estate'], 0, 4) == $pu && $bfr2['id_detail'] == $id) {
            $lp += $bl;
        } elseif ($bfr2['estate'] ==  $pu && $bfr2['id_detail'] == $id) {
            $lp += $bl;
        }


        if ($b == $a) {
            $hasil = $lp;
        }
    }
    return $hasil;
}
function get_sum_tsdhi_estate_id($w0, $tbl, $id, $pu)
{

    $sdhi = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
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

        if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU') && $pt1['id_detail'] == $id) {
            $sdhi += $tg;
        } elseif ($pt1['id_lokasi'] == $pu && $pt1['id_detail'] == $id) {
            $sdhi += $tg;
        } elseif ($pt1['class'] == $pu && $pt1['id_detail'] == $id) {
            $sdhi += $tg;
        } elseif ($pt1['id_region'] == $pu && $pt1['id_detail'] == $id) {
            $sdhi += $tg;
            // } elseif ($pt1['id_area'] == $pu && $pt1['id_detail'] == $id) {
            //     $sdhi += $tg;
        } elseif (substr($pt1['estate'], 0, 4) == $pu && $pt1['id_detail'] == $id) {
            $sdhi += $tg;
        } elseif ($pt1['estate'] == $pu && $pt1['id_detail'] == $id) {
            $sdhi += $tg;
        }


        if ($b == $a) {
            $hasil = $sdhi;
        }
    }
    return $hasil;
}
function get_sum_tsdhi_bulan_id($w0, $bln, $tbl, $id, $pu)
{

    $sdhi = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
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

        if ($pu == 'BGA' && $pt1['periode'] == $bln &&  ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU') && $pt1['id_detail'] == $id) {
            $sdhi += $tg;
        } elseif ($pt1['id_lokasi'] == $pu && $pt1['id_detail'] == $id && $pt1['periode'] == $bln) {
            $sdhi += $tg;
        } elseif ($pt1['class'] == $pu && $pt1['id_detail'] == $id && $pt1['periode'] == $bln) {
            $sdhi += $tg;
        } elseif ($pt1['id_region'] == $pu && $pt1['id_detail'] == $id && $pt1['periode'] == $bln) {
            $sdhi += $tg;
            // } elseif ($pt1['id_area'] == $pu && $pt1['id_detail'] == $id) {
            //     $sdhi += $tg;
        } elseif (substr($pt1['estate'], 0, 4) == $pu && $pt1['id_detail'] == $id && $pt1['periode'] == $bln) {
            $sdhi += $tg;
        } elseif ($pt1['estate'] == $pu && $pt1['id_detail'] == $id && $pt1['periode'] == $bln) {
            $sdhi += $tg;
        }


        if ($b == $a) {
            $hasil = $sdhi;
        }
    }
    return $hasil;
}
function get_sum_tsdhi_avg($w0, $tbl, $pu)
{
    if (!is_array($tbl)) {
        return 0;
    }

    $total = 0; // total nilai (shi)
    $hari_aktif = 0; // jumlah hari aktif (jshi)

    // Loop setiap tanggal
    for ($i = 1; $i <= (int)$w0; $i++) {
        $key = 'tgl' . $i;
        $sum_tgl = 0;

        // Loop semua record
        foreach ($tbl as $row) {
            $isMatch = (
                ($pu == 'BGA' && in_array($row['id_lokasi'], ['KALTENG', 'KALBAR', 'RIAU'])) ||
                $row['id_lokasi'] == $pu ||
                $row['class'] == $pu ||
                $row['id_region'] == $pu ||
                substr($row['estate'], 0, 4) == $pu ||
                $row['estate'] == $pu
            );

            if (!$isMatch) continue;

            $val = isset($row[$key]) ? (float)$row[$key] : 0;
            $sum_tgl += $val;
        }

        // total keseluruhan
        $total += $sum_tgl;

        // jika ada nilai di tanggal itu, tambahkan hari aktif
        if ($sum_tgl > 0) {
            $hari_aktif++;
        }
    }

    // gunakan fungsi pembagian aman (hindari nol)
    $avg = pembagian($total, $hari_aktif);

    return $avg;
}
function get_sum_tsdhi_hke($tbl_hke, $tbl, $pu)
{
    // Hitung total data
    if (is_array($tbl)) {
        $a = count($tbl) - 1;
    } elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
        $a = $tbl->num_rows - 1;
    } else {
        $a = 0;
    }

    $lp = 0;
    $hasil = 0;
    foreach ($tbl as $b => $pt1) {
        // Jumlahkan tgl1 sampai tglN sesuai $w0
        $tg = 0;
        foreach ($tbl_hke as $data) {
            $key = 'tgl' . $data['tgl'];
            $tg += isset($pt1[$key]) ? (float)$pt1[$key] : 0;
        }

        // Cek lokasi sesuai kondisi
        if ($pu == 'BGA' && in_array($pt1['id_lokasi'], ['KALTENG', 'KALBAR', 'RIAU'])) {
            $lp += $tg;
        } elseif (
            $pt1['id_lokasi'] == $pu ||
            $pt1['class'] == $pu ||
            $pt1['id_region'] == $pu ||
            substr($pt1['estate'], 0, 4) == $pu ||
            $pt1['estate'] == $pu
        ) {
            $lp += $tg;
        }

        if ($b == $a) {
            $hasil = $lp;
        }
    }

    return $hasil;
}

function get_sum_tsdhi($w0, $tbl, $pu)
{
    // Hitung total data
    if (is_array($tbl)) {
        $a = count($tbl) - 1;
    } elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
        $a = $tbl->num_rows - 1;
    } else {
        $a = 0;
    }

    $lp = 0;
    $hasil = 0;
    foreach ($tbl as $b => $pt1) {
        // Jumlahkan tgl1 sampai tglN sesuai $w0
        $tg = 0;
        for ($i = 1; $i <= $w0; $i++) {
            $key = 'tgl' . $i;
            $tg += isset($pt1[$key]) ? (float)$pt1[$key] : 0;
        }

        // Cek lokasi sesuai kondisi
        if ($pu == 'BGA' && in_array($pt1['id_lokasi'], ['KALTENG', 'KALBAR', 'RIAU'])) {
            $lp += $tg;
        } elseif (
            $pt1['id_lokasi'] == $pu ||
            $pt1['class'] == $pu ||
            $pt1['id_region'] == $pu ||
            substr($pt1['estate'], 0, 4) == $pu ||
            $pt1['estate'] == $pu
        ) {
            $lp += $tg;
        }

        if ($b == $a) {
            $hasil = $lp;
        }
    }

    return $hasil;
}

function get_sum_tsdhi_2($w0, $bln, $tbl, $pu)
{

    $lp = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
        $tg = 0;
        for ($i = 1; $i <= $w0; $i++) {
            $key = 'tgl' . $i;
            $tg += isset($pt1[$key]) ? (float)$pt1[$key] : 0;
        }
        if ($pu == 'BGA' && $pt1['periode'] == $bln && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
            $lp += $tg;
        } elseif ($pt1['id_lokasi'] == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
        } elseif ($pt1['id_region'] == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
        } elseif ($pt1['class'] == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
        } elseif (substr($pt1['estate'], 0, 4) == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
        } elseif ($pt1['estate'] == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
        }
        if ($b == $a) {
            $hasil = $lp;
        }
    }
    return $hasil;
}

function get_sum_setahun($tbl, $pu)
{
    $lp = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $bfr2) {
        $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'] + (float)$bfr2['b11'] + (float)$bfr2['b12'];

        if ($pu == 'BGA' && ($bfr2['id_lokasi'] == 'KALTENG' || $bfr2['id_lokasi'] == 'KALBAR' || $bfr2['id_lokasi'] == 'RIAU')) {
            $lp += $bl;
        } elseif ($bfr2['id_lokasi'] == $pu) {
            $lp += $bl;
        } elseif ($bfr2['class'] == $pu) {
            $lp += $bl;
        } elseif ($bfr2['id_region'] == $pu) {
            $lp += $bl;
            // } elseif ($bfr2['id_area'] == $pu) {
            //     $lp += $bl;
        } elseif (substr($bfr2['estate'], 0, 4) == $pu) {
            $lp += $bl;
        } elseif ($bfr2['estate'] == $pu) {
            $lp += $bl;
        }
        if ($b == $a) {
            $hasil = $lp;
        }
    }
    return $hasil;
}
function get_sum_tsdhi3($w0, $tbl, $tbl2, $pu)
{
    if (!is_array($tbl) || !is_array($tbl2)) {
        return 0;
    }

    // === Buat mapping estate => total tgl1..tgl$w0 dari tabel kedua ===
    $mapTbl2 = [];
    foreach ($tbl2 as $pt2) {
        $sum = 0;
        for ($i = 1; $i <= (int)$w0; $i++) {
            $key = 'tgl' . $i;
            $sum += isset($pt2[$key]) ? (float)$pt2[$key] : 0;
        }
        $mapTbl2[$pt2['estate']] = $sum;
    }

    $hasil = 0;
    $groupSet = []; // untuk menghitung jumlah unik sesuai level PU

    // === Loop tabel pertama ===
    foreach ($tbl as $pt1) {
        // Hitung total tgl1..tgl$w0 untuk estate ini
        $tg1 = 0;
        for ($i = 1; $i <= (int)$w0; $i++) {
            $key = 'tgl' . $i;
            $tg1 += isset($pt1[$key]) ? (float)$pt1[$key] : 0;
        }

        // Ambil nilai dari tabel kedua
        $tg2 = $mapTbl2[$pt1['estate']] ?? 0;

        // Cek apakah termasuk dalam unit PU
        $isMatch = (
            ($pu == 'BGA' && !empty($pt1['estate'])) ||
            $pt1['id_lokasi'] == $pu ||
            $pt1['class'] == $pu ||
            $pt1['id_region'] == $pu ||
            substr($pt1['estate'], 0, 4) == $pu ||
            $pt1['estate'] == $pu
        );

        if ($isMatch) {
            $diff = $tg1 - $tg2;
            if ($diff > 0) {
                $hasil += $diff;
            }

            // === Tentukan grouping level untuk $n ===
            if ($pu == 'BGA' && !empty($pt1['id_lokasi'])) {
                $groupSet[$pt1['id_lokasi']] = true;
            } elseif ($pt1['id_lokasi'] == $pu && !empty($pt1['class'])) {
                $groupSet[$pt1['class']] = true;
            } elseif ($pt1['class'] == $pu && !empty($pt1['id_region'])) {
                $groupSet[$pt1['id_region']] = true;
            } elseif ($pt1['id_region'] == $pu && !empty(substr($pt1['estate'], 0, 4))) {
                $groupSet[substr($pt1['estate'], 0, 4)] = true;
            } elseif (substr($pt1['estate'], 0, 4) == $pu && !empty($pt1['estate'])) {
                $groupSet[$pt1['estate']] = true;
            }
        }
    }

    // Hitung jumlah unik sesuai level
    $n = count($groupSet);

    // Hitung rata-rata
    $avg = $n > 0 ? $hasil / $n : 0;

    // Kembalikan hasil dan jumlah pembagi
    return $avg;
}


function get_sum_tsdhi_est($w0, $tbl, $pu)
{
    // Hitung total data
    if (is_array($tbl)) {
        $a = count($tbl) - 1;
    } elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
        $a = $tbl->num_rows - 1;
    } else {
        $a = 0;
    }

    $lp = 0;
    $hasil = 0;
    foreach ($tbl as $b => $pt1) {
        // Jumlahkan tgl1 sampai tglN sesuai $w0
        $tg = 0;
        for ($i = 1; $i <= $w0; $i++) {
            $key = 'tgl' . $i;
            $tg += isset($pt1[$key]) ? (float)$pt1[$key] : 0;
        }

        // Cek lokasi sesuai kondisi
        if ($pu == $pt1['estate']) {
            $lp += $tg;
        }

        if ($b == $a) {
            $hasil = $lp;
        }
    }

    return $hasil;
}

function get_sum_sbi($bln1, $tbl, $pu)
{
    $lp = 0;
    $a = $tbl->num_rows - 1;

    // pastikan $bln1 angka
    $max = (int)$bln1;

    foreach ($tbl as $b => $bfr2) {
        // --- jumlahkan b1 sampai b(N) secara dinamis ---
        $bl = 0;
        for ($i = 1; $i < $max; $i++) {
            $key = 'b' . $i;
            $bl += (float)($bfr2[$key] ?? 0);
        }

        // --- cek kondisi lokasi/pu ---
        $match = false;
        if ($pu == 'BGA' && in_array($bfr2['id_lokasi'], ['KALTENG', 'KALBAR', 'RIAU'])) {
            $match = true;
        } elseif (
            $bfr2['id_lokasi'] == $pu ||
            $bfr2['class'] == $pu ||
            $bfr2['id_region'] == $pu ||
            substr($bfr2['estate'], 0, 4) == $pu ||
            $bfr2['estate'] == $pu
        ) {
            $match = true;
        }

        if ($match) {
            $lp += $bl;
        }

        if ($b == $a) {
            $hasil = $lp;
        }
    }

    return $hasil ?? 0;
}

function get_sum_hi($ptg1, $tbl, $pu)
{
    if (is_array($tbl)) {
        $long = count($tbl) - 1;
    } elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
        $long = $tbl->num_rows - 1;
    } else {
        $long = 0;
    }
    $prhi = 0;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['id_lokasi'] == $pu) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['class'] == $pu) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['id_region'] == $pu) {
            $prhi += (float)$l[$ptg1];
            // } elseif ($l['id_area'] == $pu) {
            //     $prhi += (float)$l[$ptg1];
        } elseif (substr($l['estate'], 0, 4) == $pu) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['estate'] == $pu) {
            $prhi += (float)$l[$ptg1];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }

    return $hi;
}

function get_sum_hi_2($ptg1, $bln, $tbl, $pu)
{
    $prhi = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && $l['periode'] == $bln && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['id_lokasi'] == $pu && $l['periode'] == $bln) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['class'] == $pu && $l['periode'] == $bln) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['id_region'] == $pu && $l['periode'] == $bln) {
            $prhi += (float)$l[$ptg1];
            // } elseif ($l['id_area'] == $pu) {
            //     $prhi += (float)$l[$ptg1];
        } elseif (substr($l['estate'], 0, 4) == $pu && $l['periode'] == $bln) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['estate'] == $pu && $l['periode'] == $bln) {
            $prhi += (float)$l[$ptg1];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }

    return $hi;
}
function get_sum_hi_3($ptg1, $tbl, $tbl2, $pu)
{
    if (!is_array($tbl) || !is_array($tbl2)) {
        return 0;
    }

    // Buat mapping estate => nilai dari tabel kedua (biar tidak looping dua kali)
    $mapTbl2 = [];
    foreach ($tbl2 as $l2) {
        $mapTbl2[$l2['estate']] = (float)$l2[$ptg1];
    }

    $hasil = 0;

    foreach ($tbl as $l) {
        // Cek apakah baris ini termasuk dalam unit PU
        $isMatch = (
            ($pu == 'BGA' && !empty($l['estate'])) ||
            $l['id_lokasi'] == $pu ||
            $l['class'] == $pu ||
            $l['id_region'] == $pu ||
            substr($l['estate'], 0, 4) == $pu ||
            $l['estate'] == $pu
        );

        if ($isMatch) {
            $prhi1 = (float)$l[$ptg1];
            $prhi2 = $mapTbl2[$l['estate']] ?? 0;
            $hasil += max(0, $prhi1 - $prhi2);
        }
    }

    return $hasil;
}


function get_sum_hi_estate($ptg1, $tbl, $pu)
{
    if (is_array($tbl)) {
        $long = count($tbl) - 1;
    } elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
        $long = $tbl->num_rows - 1;
    } else {
        $long = 0;
    }
    $prhi = 0;
    foreach ($tbl as $kk => $l) {
        if ($pu == $l['estate']) {
            $prhi += (float)$l[$ptg1];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }

    return $hi;
}


function get_sum_hi_hl($ptg1, $ptg2, $tbl, $region)
{
    $prhi = 0;
    $prhl = 0;
    if (is_array($tbl)) {
        $long = count($tbl) - 1;
    } elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
        $long = $tbl->num_rows - 1;
    } else {
        $long = 0;
    }
    foreach ($tbl as $kk => $l) {
        if ($region == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $prhi += (float)$l[$ptg1];
            $prhl += (float)$l[$ptg2];
        } elseif ($l['id_lokasi'] == $region) {
            $prhi += (float)$l[$ptg1];
            $prhl += (float)$l[$ptg2];
        } elseif ($l['class'] == $region) {
            $prhi += (float)$l[$ptg1];
            $prhl += (float)$l[$ptg2];
        } elseif ($l['id_region'] == $region) {
            $prhi += (float)$l[$ptg1];
            $prhl += (float)$l[$ptg2];
            // } elseif ($l['id_area'] == $region) {
            //     $prhi += (float)$l[$ptg1];
            //     $prhl += (float)$l[$ptg2];
        } elseif (substr($l['estate'], 0, 4) == $region) {
            $prhi += (float)$l[$ptg1];
            $prhl += (float)$l[$ptg2];
        } elseif ($l['estate'] == $region) {
            $prhi += (float)$l[$ptg1];
            $prhl += (float)$l[$ptg2];
        }
        if ($kk === $long) {
            $hi_hl = ['hi' => $prhi, 'hl' => $prhl];
        }
    }

    return $hi_hl;
}

function get_sum_hi_blok_est($ptg1, $tbl, $region, $var)
{

    $prhi = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        $value = (float)$l[$ptg1];
        if ($var == '7') {
            $kondisi = $value <= 7;
        } elseif ($var == '8-9') {
            $kondisi = $value >= 8 && $value <= 9;
        } else {
            $kondisi = $value > 9;
        }
        if ($kondisi) {
            if ($region == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
                $prhi += (float)$l[$ptg1];
            } elseif ($l['id_lokasi'] == $region) {
                $prhi += (float)$l[$ptg1];
            } elseif ($l['class'] == $region) {
                $prhi += (float)$l[$ptg1];
            } elseif ($l['id_region'] == $region) {
                $prhi += (float)$l[$ptg1];
                // } elseif ($l['id_area'] == $region) {
                //     $prhi += (float)$l[$ptg1];
                //     $prhl += (float)$l[$ptg2];
            } elseif (substr($l['estate'], 0, 4) == $region) {
                $prhi += (float)$l[$ptg1];
            } elseif ($l['estate'] == $region) {
                $prhi += (float)$l[$ptg1];
            }
        }

        if ($kk === $long) {
            $hasil = $prhi;
        }
    }

    return $hasil;
}

function get_sum_hi_id($ptg1, $tbl, $id_detail, $region)
{
    $prhi = 0;
    $hi = '';
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($region == 'BGA' && $l['id_detail'] == $id_detail && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['id_lokasi'] == $region && $l['id_detail'] == $id_detail) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['class'] == $region && $l['id_detail'] == $id_detail) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['id_region'] == $region && $l['id_detail'] == $id_detail) {
            $prhi += (float)$l[$ptg1];
        } elseif (substr($l['estate'], 0, 4) == $region && $l['id_detail'] == $id_detail) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['estate'] == $region && $l['id_detail'] == $id_detail) {
            $prhi += (float)$l[$ptg1];
        }
        if ($kk === $long) {
            $hi =  $prhi;
        }
    }

    return $hi;
}

function get_sum_hi_hl_id($ptg1, $ptg2, $tbl, $id_detail, $region)
{
    $prhi = 0;
    $prhl = 0;
    $hi_hl = '';
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($region == 'BGA' && $l['id_detail'] == $id_detail && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $prhi += (float)$l[$ptg1];
            $prhl += (float)$l[$ptg2];
        } elseif ($l['id_lokasi'] == $region && $l['id_detail'] == $id_detail) {
            $prhi += (float)$l[$ptg1];
            $prhl += (float)$l[$ptg2];
        } elseif ($l['class'] == $region && $l['id_detail'] == $id_detail) {
            $prhi += (float)$l[$ptg1];
            $prhl += (float)$l[$ptg2];
        } elseif ($l['id_region'] == $region && $l['id_detail'] == $id_detail) {
            $prhi += (float)$l[$ptg1];
            $prhl += (float)$l[$ptg2];
            // } elseif ($l['id_area'] == $region && $l['id_detail'] == $id_detail) {
            //     $prhi += (float)$l[$ptg1];
            //     $prhl += (float)$l[$ptg2];
        } elseif (substr($l['estate'], 0, 4) == $region && $l['id_detail'] == $id_detail) {
            $prhi += (float)$l[$ptg1];
            $prhl += (float)$l[$ptg2];
        } elseif ($l['estate'] == $region && $l['id_detail'] == $id_detail) {
            $prhi += (float)$l[$ptg1];
            $prhl += (float)$l[$ptg2];
        }
        if ($kk === $long) {
            $hi_hl = ['hi' => $prhi, 'hl' => $prhl];
        }
    }

    return $hi_hl;
}
function get_sum_hi_hl_thn_bln($thn, $bln, $ptg1, $ptg2, $tbl, $region)
{
    $prhi = 0;
    $prhl = 0;
    $hi_hl = '';
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($l['tahun'] == $thn && $l['periode'] == $bln) {
            if ($region == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
                $prhi += (float)$l[$ptg1];
                $prhl += (float)$l[$ptg2];
            } elseif ($l['id_lokasi'] == $region) {
                $prhi += (float)$l[$ptg1];
                $prhl += (float)$l[$ptg2];
            } elseif ($l['class'] == $region) {
                $prhi += (float)$l[$ptg1];
                $prhl += (float)$l[$ptg2];
            } elseif ($l['id_region'] == $region) {
                $prhi += (float)$l[$ptg1];
                $prhl += (float)$l[$ptg2];
                // } elseif ($l['id_area'] == $region) {
                //     $prhi += (float)$l[$ptg1];
                //     $prhl += (float)$l[$ptg2];
            } elseif (substr($l['estate'], 0, 4) == $region) {
                $prhi += (float)$l[$ptg1];
                $prhl += (float)$l[$ptg2];
            } elseif ($l['estate'] == $region) {
                $prhi += (float)$l[$ptg1];
                $prhl += (float)$l[$ptg2];
            }
        }
        if ($kk === $long) {
            $hi_hl = ['hi' => $prhi, 'hl' => $prhl];
        }
    }

    return $hi_hl;
}
function get_bi_work_quality($bln, $tbl, $pu)
{
    $bi_bl = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if (strtoupper($l['estate']) == strtoupper($pu)) {
            $bi_bl += (float)$l[$bln];
        }
        if ($kk === $long) {
            $bi = $bi_bl;
        }
    }

    return $bi;
}
function get_sum_hl($ptg2, $tbl, $pu)
{
    $prhl = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $prhl += (float)$l[$ptg2];
        } elseif ($l['id_lokasi'] == $pu) {
            $prhl += (float)$l[$ptg2];
        } elseif ($l['class'] == $pu) {
            $prhl += (float)$l[$ptg2];
        } elseif ($l['id_region'] == $pu) {
            $prhl += (float)$l[$ptg2];
            // } elseif ($l['id_area'] == $pu) {
            //     $prhl += (float)$l[$ptg2];
        } elseif (substr($l['estate'], 0, 4) == $pu) {
            $prhl += (float)$l[$ptg2];
        } elseif ($l['estate'] == $pu) {
            $prhl += (float)$l[$ptg2];
        }
        if ($kk === $long) {
            $hl = $prhl;
        }
    }

    return $hl;
}


function get_sdhi($w0, $tbl, $pu)
{
    $jshi = 0;
    for ($ns = 1; $ns <= $w0; $ns++) {
        $tgl = 'tgl' . $ns;
        $n0 = 0;
        if (is_array($tbl)) {
            $mm = count($tbl) - 1;
        } elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
            $mm = $tbl->num_rows - 1;
        } else {
            $mm = 0;
        }

        foreach ($tbl as $ky => $bfr) {

            if ($pu == 'BGA' && ($bfr['id_lokasi'] == 'KALTENG' || $bfr['id_lokasi'] == 'KALBAR' || $bfr['id_lokasi'] == 'RIAU')) {
                $n0 += (float)$bfr[$tgl];
            } elseif ($bfr['id_lokasi'] == $pu) {
                $n0 += (float)$bfr[$tgl];
            } elseif ($bfr['class'] == $pu) {
                $n0 += (float)$bfr[$tgl];
            } elseif ($bfr['id_region'] == $pu) {
                $n0 += (float)$bfr[$tgl];
                // } elseif ($bfr['id_area'] == $pu) {
                //     $n0 += (float)$bfr[$tgl];
            } elseif (substr($bfr['estate'], 0, 4) == $pu) {
                $n0 += (float)$bfr[$tgl];
            } elseif ($bfr['estate'] ==  $pu) {
                $n0 += (float)$bfr[$tgl];
            }
            if ($ky === $mm) {
                if ($n0 == 0) {
                    $jshi = $jshi;
                } else {
                    $jshi++;
                }
            }
        }
    }
    return $jshi;
}

function get_mbsum_sbi($bln1, $tbl, $pu)
{

    $lp = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $bfr2) {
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
        if (strtoupper($bfr2['estate']) == strtoupper($pu)) {
            $lp += $bl;
        }

        if ($b == $a) {
            $hasil = $lp;
        }
    }
    return $hasil;
}

function get_mbsum_sbi_avg($bln1, $tbl, $pu)
{

    $lp = 0;
    $n = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $bfr2) {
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

        if ($bl > 0) {
            if ($pu == 'BGA' && ($bfr2['estate'] > '')) {
                $lp += $bl;
                $n++;
            } elseif ($bfr2['id_lokasi'] == $pu) {
                $lp += $bl;
                $n++;
            } elseif ($bfr2['class'] == $pu) {
                $lp += $bl;
                $n++;
            } elseif ($bfr2['id_region'] == $pu) {
                $lp += $bl;
                $n++;
                // } elseif ($bfr2['id_area'] == $pu) {
                //     $lp += $bl;
                //     $n++;
            } elseif (substr($bfr2['estate'], 0, 4) == $pu) {
                $lp += $bl;
                $n++;
            } elseif ($bfr2['estate'] ==  $pu) {
                $lp += $bl;
                $n++;
            }
        }

        if ($b == $a) {
            $hasil = pembagian($lp, $n);
        }
    }
    return $hasil;
}

function get_mbsum_tsdhi($w0, $tbl, $pu)
{
    $prhi = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $pt1) {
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
        if (strtoupper($pt1['estate']) == strtoupper($pu)) {
            $prhi += $tg;
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}

function get_mbsum_tsdhi_avg($w0, $tbl, $pu)
{
    $prhi = 0;
    $n = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $pt1) {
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

        if ($tg > 0) {
            if ($pu == 'BGA' && ($pt1['estate'] > '')) {
                $prhi += $tg;
                $n++;
            } elseif ($pt1['id_lokasi'] == $pu) {
                $prhi += $tg;
                $n++;
            } elseif ($pt1['class'] == $pu) {
                $prhi += $tg;
                $n++;
            } elseif ($pt1['id_region'] == $pu) {
                $prhi += $tg;
                $n++;
                // } elseif ($pt1['id_area'] == $pu) {
                //     $prhi += $tg;
                //     $n++;
            } elseif (substr($pt1['estate'], 0, 4) == $pu) {
                $prhi += $tg;
                $n++;
            } elseif ($pt1['estate'] ==  $pu) {
                $prhi += $tg;
                $n++;
            }
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}
function get_hi_est_id($tbl, $pu, $thn, $bln, $id_detail, $tgl)
{
    $prhi = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $pt1) {
        if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU') && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            $prhi = (float)$pt1[$tgl];
        } elseif ($pt1['id_lokasi'] == $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            $prhi = (float)$pt1[$tgl];
        } elseif ($pt1['class'] == $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            $prhi = (float)$pt1[$tgl];
        } elseif ($pt1['id_region'] == $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            $prhi = (float)$pt1[$tgl];
            // } elseif ($pt1['id_area'] == $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            //     $prhi = (float)$pt1[$tgl];
        } elseif ($pt1['estate'] ==  $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            $prhi = (float)$pt1[$tgl];
        }

        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}
function get_sum_hi_est_id($tbl, $pu, $thn, $bln, $id_detail, $tgl)
{
    $prhi = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $pt1) {
        if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU') && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            $prhi += (float)$pt1[$tgl];
        } elseif ($pt1['id_lokasi'] == $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            $prhi += (float)$pt1[$tgl];
        } elseif ($pt1['class'] == $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            $prhi += (float)$pt1[$tgl];
        } elseif ($pt1['id_region'] == $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            $prhi += (float)$pt1[$tgl];
            // } elseif ($pt1['id_area'] == $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            //     $prhi += (float)$pt1[$tgl];
        } elseif ($pt1['estate'] ==  $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            $prhi += (float)$pt1[$tgl];
        }

        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}
function get_esum_hi_avg($ptg1, $tbl, $pu)
{
    $prhi = 0;
    $n = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $pt1) {
        $value = (float)$pt1[$ptg1];
        if ($value > 0) {
            if ($pu == 'BGA' && ($pt1['estate'] > '')) {
                $prhi += (float)$pt1[$ptg1];
                $n++;
            } elseif ($pt1['id_lokasi'] == $pu) {
                $prhi += (float)$pt1[$ptg1];
                $n++;
            } elseif ($pt1['class'] == $pu) {
                $prhi += (float)$pt1[$ptg1];
                $n++;
            } elseif ($pt1['id_region'] == $pu) {
                $prhi += (float)$pt1[$ptg1];
                $n++;
                // } elseif ($pt1['id_area'] == $pu) {
                //     $prhi += (float)$pt1[$ptg1];
                //     $n++;
            } elseif (substr($pt1['estate'], 0, 4) == $pu) {
                $prhi += (float)$pt1[$ptg1];
                $n++;
            } elseif ($pt1['estate'] ==  $pu) {
                $prhi += (float)$pt1[$ptg1];
                $n++;
            }
        }
        if ($kk === $long) {
            $hi =  pembagian($prhi, $n);
        }
    }
    return $hi;
}

function get_esum_hi_avg_id($ptg1, $tbl, $id, $pu)
{
    $prhi = 0;
    $n = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $pt1) {
        $value = (float)$pt1[$ptg1];
        if ($value > 0) {
            if ($pu == 'BGA' && $pt1['estate'] > '' && $pt1['id_detail'] == $id) {
                $prhi += (float)$pt1[$ptg1];
                $n++;
            } elseif ($pt1['id_lokasi'] == $pu && $pt1['id_detail'] == $id) {
                $prhi += (float)$pt1[$ptg1];
                $n++;
            } elseif ($pt1['class'] == $pu && $pt1['id_detail'] == $id) {
                $prhi += (float)$pt1[$ptg1];
                $n++;
            } elseif ($pt1['id_region'] == $pu && $pt1['id_detail'] == $id) {
                $prhi += (float)$pt1[$ptg1];
                $n++;
                // } elseif ($pt1['id_area'] == $pu && $pt1['id_detail'] == $id) {
                //     $prhi += (float)$pt1[$ptg1];
                //     $n++;
            } elseif (substr($pt1['estate'], 0, 4) == $pu && $pt1['id_detail'] == $id) {
                $prhi += (float)$pt1[$ptg1];
                $n++;
            } elseif ($pt1['estate'] ==  $pu && $pt1['id_detail'] == $id) {
                $prhi += (float)$pt1[$ptg1];
                $n++;
            }
        }
        if ($kk === $long) {
            $hi =  pembagian($prhi, $n);
        }
    }
    return $hi;
}

function get_esum_hi($ptg1, $tbl, $pu)
{
    $prhi = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $pt1) {
        if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
            $prhi += (float)$pt1[$ptg1];
        } elseif ($pt1['id_lokasi'] == $pu) {
            $prhi += (float)$pt1[$ptg1];
        } elseif ($pt1['class'] == $pu) {
            $prhi += (float)$pt1[$ptg1];
        } elseif ($pt1['id_region'] == $pu) {
            $prhi += (float)$pt1[$ptg1];
            // } elseif ($pt1['id_area'] == $pu) {
            //     $prhi += (float)$pt1[$ptg1];
        } elseif (substr($pt1['estate'], 0, 4) == $pu) {
            $prhi += (float)$pt1[$ptg1];
        } elseif ($pt1['estate'] ==  $pu) {
            $prhi += (float)$pt1[$ptg1];
        }

        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}

function get_sum_bi($bi, $tbl, $pu)
{
    $prhi = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $pt1) {
        if (strtoupper($pt1['estate']) == strtoupper($pu)) {
            $prhi += (float)$pt1[$bi];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }

    return $hi;
}

function get_sum_bi2($bi, $tbl, $region)
{
    if (is_array($tbl)) {
        $long = count($tbl) - 1;
    } elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
        $long = $tbl->num_rows - 1;
    } else {
        $long = 0;
    }
    $prhi = 0;

    foreach ($tbl as $kk => $pt1) {
        if ($region == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
            $prhi += (float)$pt1[$bi];
        } elseif ($pt1['id_lokasi'] == $region) {
            $prhi += (float)$pt1[$bi];
        } elseif ($pt1['class'] == $region) {
            $prhi += (float)$pt1[$bi];
        } elseif ($pt1['id_region'] == $region) {
            $prhi += (float)$pt1[$bi];
            // } elseif ($pt1['id_area'] == $region) {
            //     $prhi += (float)$pt1[$bi];
        } elseif (substr($pt1['estate'], 0, 4) == $region) {
            $prhi += (float)$pt1[$bi];
        } elseif ($pt1['estate'] == $region) {
            $prhi += (float)$pt1[$bi];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }

    return $hi;
}

function get_sum_bi_est_avg($bi, $tbl, $pu)
{
    $prhi = 0;
    $n = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $pt1) {
        $value = (float)$pt1[$bi];
        if ($value > 0) {
            if ($pu == 'BGA' && ($pt1['estate'] > '')) {
                $prhi += $value;
                $n++;
            } elseif ($pt1['id_lokasi'] == $pu) {
                $prhi += $value;
                $n++;
            } elseif ($pt1['class'] == $pu) {
                $prhi += $value;
                $n++;
            } elseif ($pt1['id_region'] == $pu) {
                $prhi += $value;
                $n++;
                // } elseif ($pt1['id_area'] == $pu) {
                //     $prhi += $value;
                //     $n++;
            } elseif (substr($pt1['estate'], 0, 4) == $pu) {
                $prhi += $value;
                $n++;
            } elseif ($pt1['estate'] ==  $pu) {
                $prhi += $value;
                $n++;
            }
        }

        if ($kk === $long) {
            $hi = pembagian($prhi, $n);
        }
    }
    return $hi;
}

function get_bi_estate_id($tbl, $region, $id_detail, $bi)
{

    $hasil = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $pt1) {
        if ($id_detail == 'SPHT') {
            if ($pt1['id_detail'] == $id_detail && $region == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
                $hasil = (float)$pt1[$bi];
            } elseif ($pt1['id_detail'] == $id_detail && $pt1['id_lokasi'] == $region) {
                $hasil = (float)$pt1[$bi];
            } elseif ($pt1['id_detail'] == $id_detail && $pt1['class'] == $region) {
                $hasil = (float)$pt1[$bi];
            } elseif ($pt1['id_detail'] == $id_detail && $pt1['id_region'] == $region) {
                $hasil = (float)$pt1[$bi];
                // } elseif ($pt1['id_detail'] == $id_detail && $pt1['id_area'] == $region) {
                //     $hasil = (float)$pt1[$bi];
            } elseif ($pt1['id_detail'] == $id_detail && substr($pt1['estate'], 0, 4) == $region) {
                $hasil = (float)$pt1[$bi];
            } elseif ($pt1['id_detail'] == $id_detail && $pt1['estate'] == $region) {
                $hasil = (float)$pt1[$bi];
            }
        } else {
            if ($pt1['id_detail'] == $id_detail && $region == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
                $hasil += (float)$pt1[$bi];
            } elseif ($pt1['id_detail'] == $id_detail && $pt1['id_lokasi'] == $region) {
                $hasil += (float)$pt1[$bi];
            } elseif ($pt1['id_detail'] == $id_detail && $pt1['class'] == $region) {
                $hasil += (float)$pt1[$bi];
            } elseif ($pt1['id_detail'] == $id_detail && $pt1['id_region'] == $region) {
                $hasil += (float)$pt1[$bi];
                // } elseif ($pt1['id_detail'] == $id_detail && $pt1['id_area'] == $region) {
                //     $hasil += (float)$pt1[$bi];
            } elseif ($pt1['id_detail'] == $id_detail && substr($pt1['estate'], 0, 4) == $region) {
                $hasil += (float)$pt1[$bi];
            } elseif ($pt1['id_detail'] == $id_detail && $pt1['estate'] == $region) {
                $hasil += (float)$pt1[$bi];
            }
        }


        if ($kk === $long) {
            $bi = $hasil;
        }
    }

    return $bi;
}

function get_esum_tsdhi_sbi_avg($pu, $w0, $tbl1, $bln1, $tbl2)
{
    $rata1 = array();
    foreach ($tbl1 as $nn => $dr) {
        if ($pu == 'BGA' && ($dr['id_lokasi'] == 'KALTENG' || $dr['id_lokasi'] == 'KALBAR' || $dr['id_lokasi'] == 'RIAU')) {
            for ($ns = 1; $ns <= $w0; $ns++) {
                $tgl = 'tgl' . $ns;
                $dr1 = $dr[$tgl];
                if ($dr1 > 0) {
                    $rata1[] = ['rpns' => $dr1];
                }
            }
        } elseif ($dr['id_lokasi'] == $pu) {
            for ($ns = 1; $ns <= $w0; $ns++) {
                $tgl = 'tgl' . $ns;
                $dr1 = $dr[$tgl];
                if ($dr1 > 0) {
                    $rata1[] = ['rpns' => $dr1];
                }
            }
        } elseif ($dr['class'] == $pu) {
            for ($ns = 1; $ns <= $w0; $ns++) {
                $tgl = 'tgl' . $ns;
                $dr1 = $dr[$tgl];
                if ($dr1 > 0) {
                    $rata1[] = ['rpns' => $dr1];
                }
            }
        } elseif ($dr['id_region'] == $pu) {
            for ($ns = 1; $ns <= $w0; $ns++) {
                $tgl = 'tgl' . $ns;
                $dr1 = $dr[$tgl];
                if ($dr1 > 0) {
                    $rata1[] = ['rpns' => $dr1];
                }
            }
        } elseif (substr($dr['estate'], 0, 4) == $pu) {
            for ($ns = 1; $ns <= $w0; $ns++) {
                $tgl = 'tgl' . $ns;
                $dr1 = $dr[$tgl];
                if ($dr1 > 0) {
                    $rata1[] = ['rpns' => $dr1];
                }
            }
        } elseif ($dr['estate'] == $pu) {
            for ($ns = 1; $ns <= $w0; $ns++) {
                $tgl = 'tgl' . $ns;
                $dr1 = $dr[$tgl];
                if ($dr1 > 0) {
                    $rata1[] = ['rpns' => $dr1];
                }
            }
        }
    }

    $jml_rpns = count($rata1);
    $sum_rpns = array_sum(array_column($rata1, 'rpns'));
    $rata_hi = $sum_rpns / $jml_rpns;
    $shi = ($jml_rpns > 0) ? ($sum_rpns / $jml_rpns) : 0;
    // $shi = $x / $jumlah_reg;
    $sb1 = array();
    if ($bln1 == 1) {
        $bln3 = 1;
    } else {
        $bln3 = $bln1 - 1;
    }
    for ($ns = 1; $ns <= $bln3; $ns++) {
        $bsbl = 'b' . $ns;

        $ds1 = 0;
        $ii = $tbl2->num_rows - 1;
        $n = 0;

        foreach ($tbl2 as $jj => $ds) {
            $value = (float)$ds[$bsbl];
            if ($value > 0) {
                if ($pu == 'BGA' && $ds['estate'] > '') {
                    $ds1 += $value;
                    $n++;
                } elseif ($ds['id_lokasi'] == $pu) {
                    $ds1 += $value;
                    $n++;
                } elseif ($ds['class'] == $pu) {
                    $ds1 += $value;
                    $n++;
                } elseif ($ds['id_region'] == $pu) {
                    $ds1 += $value;
                    $n++;
                } elseif (substr($ds['estate'], 0, 4) == $pu) {
                    $ds1 += $value;
                    $n++;
                } elseif ($ds['estate'] == $pu) {
                    $ds1 += $value;
                    $n++;
                }
                if ($jj == $ii) {
                    $hasil = pembagian($ds1, $n);
                    $sb1[] = ['rpns' => $hasil];
                }
            }
        }
    }
    $jml_sb1 = count($sb1);
    $sum_sb1 = array_sum(array_column($sb1, 'rpns'));

    $jml_rata1 = count($rata1);
    $sum_rata1 = array_sum(array_column($rata1, 'rpns'));


    $sbi = ($jml_sb1 + $jml_rata1) > 0 ? ($sum_sb1 + $sum_rata1) / ($jml_sb1 + $jml_rata1) : 0;
    $data = ['rata2' => $rata_hi, 'shi' => $shi, 'sbi' => $sbi];

    return $data;
}

function get_esum_tsdhi_sbi($pu, $w0, $tbl1, $bln1, $tbl2)
{
    $rata1 = array();
    foreach ($tbl1 as $nn => $dr) {
        if ($dr['estate'] == strtoupper($pu)) {
            for ($ns = 1; $ns <= $w0; $ns++) {
                $tgl = 'tgl' . $ns;
                $dr1 = $dr[$tgl];
                if ($dr1 > 0) {
                    $rata1[] = ['rpns' => $dr1];
                }
            }
        }
    }

    $jml_rpns = count($rata1);
    $sum_rpns = array_sum(array_column($rata1, 'rpns'));
    $rata_hi = $sum_rpns / $jml_rpns;
    $shi = ($jml_rpns > 0) ? $sum_rpns / $jml_rpns : 0;

    $sb1 = array();
    if ($bln1 == 1) {
        $bln3 = 1;
    } else {
        $bln3 = $bln1 - 1;
    }
    for ($ns = 1; $ns <= $bln3; $ns++) {
        $bsbl = 'b' . $ns;

        $ds1 = 0;
        $ii = $tbl2->num_rows - 1;
        foreach ($tbl2 as $jj => $ds) {
            if ($ds['estate'] == strtoupper($pu)) {
                $ds1 = $ds[$bsbl];
            }
        }
        if ($jj == $ii) {
            if ($ds1 > 0) {
                $sb1[] = ['rpns' => $ds1];
            }
        }
    }

    $jml_sb1 = count($sb1);
    $sum_sb1 = array_sum(array_column($sb1, 'rpns'));

    $jml_rata1 = count($rata1);
    $sum_rata1 = array_sum(array_column($rata1, 'rpns'));


    $sbi = ($jml_sb1 + $jml_rata1) > 0 ? ($sum_sb1 + $sum_rata1) / ($jml_sb1 + $jml_rata1) : 0;
    $data = ['rata2' => $rata_hi, 'shi' => $shi, 'sbi' => $sbi];

    return $data;
}
function get_sum_bi_id_est($bln, $tbl, $id, $pu)
{
    $n = 0;
    $bi_bl = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        $value = (float)$l[$bln];
        if ($value > 0) {
            if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU') && $l['id_detail'] == $id) {
                $bi_bl += $value;
                $n++;
            } elseif ($l['id_lokasi'] == $pu && $l['id_detail'] == $id) {
                $bi_bl += $value;
                $n++;
            } elseif ($l['class'] == $pu && $l['id_detail'] == $id) {
                $bi_bl += $value;
                $n++;
            } elseif ($l['id_region'] == $pu && $l['id_detail'] == $id) {
                $bi_bl += $value;
                $n++;
                // } elseif ($l['id_area'] == $pu && $l['id_detail'] == $id) {
                //     $bi_bl += $value;
                //     $n++;
            } elseif (substr($l['estate'], 0, 4) == $pu) {
                $bi_bl += $value;
                $n++;
            } elseif ($l['estate'] ==  $pu) {
                $bi_bl += $value;
                $n++;
            }
        }

        if ($kk === $long) {
            $bi = pembagian($bi_bl, $n);
        }
    }

    return $bi;
}

// GET BTEC
function get_btec_estate($tgl, $jamA, $jamB, $tbl,  $region, $type)
{

    $ton_intn = 0;
    $ton_extn = 0;
    $rit_intn = 0;
    $rit_extn = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $k => $row) {
        if ($type == 'date') {
            if ((substr($row['kendaraan'], 0, 2) == 'DT' || substr($row['kendaraan'], 4, 2) == 'DT' || substr($row['kendaraan'], 0, 2) == 'LT') && substr($row['dateout'], 0, 10) == $tgl) {
                if ($region == 'BGA' && ($row['id_lokasi'] == 'KALTENG' || $row['id_lokasi'] == 'KALBAR' || $row['id_lokasi'] == 'RIAU')) {
                    $ton_extn += 0;
                    $ton_intn += (float) $row['netto'];
                    $rit_intn += 1;
                    $rit_extn += 0;
                } elseif ($row['id_lokasi'] == $region) {
                    $ton_extn += 0;
                    $ton_intn += (float) $row['netto'];
                    $rit_intn += 1;
                    $rit_extn += 0;
                } elseif ($row['class'] == $region) {
                    $ton_extn += 0;
                    $ton_intn += (float) $row['netto'];
                    $rit_intn += 1;
                    $rit_extn += 0;
                } elseif ($row['id_region'] == $region) {
                    $ton_extn += 0;
                    $ton_intn += (float) $row['netto'];
                    $rit_intn += 1;
                    $rit_extn += 0;
                    // } elseif ($row['id_area'] == $region) {
                    //     $ton_extn += 0;
                    //     $ton_intn += (float) $row['netto'];
                    //     $rit_intn += 1;
                    //     $rit_extn += 0;
                } elseif (substr($row['estate'], 0, 4) == $region) {
                    $ton_extn += 0;
                    $ton_intn += (float) $row['netto'];
                    $rit_intn += 1;
                    $rit_extn += 0;
                } elseif ($row['estate'] == $region) {
                    $ton_extn += 0;
                    $ton_intn += (float) $row['netto'];
                    $rit_intn += 1;
                    $rit_extn += 0;
                }
            } elseif ((substr($row['kendaraan'], 0, 2) != 'DT' || substr($row['kendaraan'], 4, 2) != 'DT' || substr($row['kendaraan'], 0, 2) != 'LT') && substr($row['dateout'], 0, 10) == $tgl) {
                if ($region == 'BGA' && ($row['id_lokasi'] == 'KALTENG' || $row['id_lokasi'] == 'KALBAR' || $row['id_lokasi'] == 'RIAU')) {
                    $ton_intn += 0;
                    $ton_extn += (float) $row['netto'];
                    $rit_extn += 1;
                    $rit_intn += 0;
                } elseif ($row['id_lokasi'] == $region) {
                    $ton_intn += 0;
                    $ton_extn += (float) $row['netto'];
                    $rit_extn += 1;
                    $rit_intn += 0;
                } elseif ($row['class'] == $region) {
                    $ton_intn += 0;
                    $ton_extn += (float) $row['netto'];
                    $rit_extn += 1;
                    $rit_intn += 0;
                } elseif ($row['id_region'] == $region) {
                    $ton_intn += 0;
                    $ton_extn += (float) $row['netto'];
                    $rit_extn += 1;
                    $rit_intn += 0;
                    // } elseif ($row['id_area'] == $region) {
                    //     $ton_intn += 0;
                    //     $ton_extn += (float) $row['netto'];
                    //     $rit_extn += 1;
                    //     $rit_intn += 0;
                } elseif (substr($row['estate'], 0, 4) === $region) {
                    $ton_intn += 0;
                    $ton_extn += (float) $row['netto'];
                    $rit_extn += 1;
                    $rit_intn += 0;
                } elseif ($row['estate'] === $region) {
                    $ton_intn += 0;
                    $ton_extn += (float) $row['netto'];
                    $rit_extn += 1;
                    $rit_intn += 0;
                }
            }
        } else {
            if ((substr($row['kendaraan'], 0, 2) === 'DT' || substr($row['kendaraan'], 4, 2) === 'DT' || substr($row['kendaraan'], 0, 2) === 'LT') && (date('G', strtotime($row['dateout'])) >= $jamA && date('G', strtotime($row['dateout'])) < $jamB) && substr($row['dateout'], 0, 10) == $tgl) {
                if ($region == 'BGA' && ($row['id_lokasi'] == 'KALTENG' || $row['id_lokasi'] == 'KALBAR' || $row['id_lokasi'] == 'RIAU')) {
                    $ton_extn += 0;
                    $ton_intn += (float) $row['netto'];
                    $rit_intn += 1;
                    $rit_extn += 0;
                } elseif ($row['id_lokasi'] == $region) {
                    $ton_extn += 0;
                    $ton_intn += (float) $row['netto'];
                    $rit_intn += 1;
                    $rit_extn += 0;
                } elseif ($row['class'] == $region) {
                    $ton_extn += 0;
                    $ton_intn += (float) $row['netto'];
                    $rit_intn += 1;
                    $rit_extn += 0;
                } elseif ($row['id_region'] == $region) {
                    $ton_extn += 0;
                    $ton_intn += (float) $row['netto'];
                    $rit_intn += 1;
                    $rit_extn += 0;
                    // } elseif ($row['id_area'] == $region) {
                    //     $ton_extn += 0;
                    //     $ton_intn += (float) $row['netto'];
                    //     $rit_intn += 1;
                    //     $rit_extn += 0;
                } elseif (substr($row['estate'], 0, 4) === $region) {
                    $ton_extn += 0;
                    $ton_intn += (float) $row['netto'];
                    $rit_intn += 1;
                    $rit_extn += 0;
                } elseif ($row['estate'] === $region) {
                    $ton_extn += 0;
                    $ton_intn += (float) $row['netto'];
                    $rit_intn += 1;
                    $rit_extn += 0;
                }
            } elseif ((substr($row['kendaraan'], 0, 2) !== 'DT' || substr($row['kendaraan'], 0, 2) === 'LT') && (date('G', strtotime($row['dateout'])) >= $jamA && date('G', strtotime($row['dateout'])) < $jamB) && substr($row['dateout'], 0, 10) == $tgl) {
                if ($region == 'BGA' && ($row['id_lokasi'] == 'KALTENG' || $row['id_lokasi'] == 'KALBAR' || $row['id_lokasi'] == 'RIAU')) {
                    $ton_intn += 0;
                    $ton_extn += (float) $row['netto'];
                    $rit_extn += 1;
                    $rit_intn += 0;
                } elseif ($row['id_lokasi'] == $region) {
                    $ton_intn += 0;
                    $ton_extn += (float) $row['netto'];
                    $rit_extn += 1;
                    $rit_intn += 0;
                } elseif ($row['class'] == $region) {
                    $ton_intn += 0;
                    $ton_extn += (float) $row['netto'];
                    $rit_extn += 1;
                    $rit_intn += 0;
                } elseif ($row['id_region'] == $region) {
                    $ton_intn += 0;
                    $ton_extn += (float) $row['netto'];
                    $rit_extn += 1;
                    $rit_intn += 0;
                    // } elseif ($row['id_area'] == $region) {
                    //     $ton_intn += 0;
                    //     $ton_extn += (float) $row['netto'];
                    //     $rit_extn += 1;
                    //     $rit_intn += 0;
                } elseif (substr($row['estate'], 0, 4) === $region) {
                    $ton_intn += 0;
                    $ton_extn += (float) $row['netto'];
                    $rit_extn += 1;
                    $rit_intn += 0;
                } elseif ($row['estate'] === $region) {
                    $ton_intn += 0;
                    $ton_extn += (float) $row['netto'];
                    $rit_extn += 1;
                    $rit_intn += 0;
                }
            }
        }
        if ($k === $long) {
            $data = ['ton_intn' => $ton_intn, 'ton_extn' => $ton_extn, 'rit_intn' => $rit_intn, 'rit_extn' => $rit_extn];
        }
    }

    return $data;
}

function get_btec_estate_mill_v2($tgl, $jamA, $jamB, $tbl,  $region)
{

    $ton_intn = 0;
    $rit_intn = 0;
    $p1 = 0;
    $p2 = 0;
    $y1 = 0;
    $y2 = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $k => $row) {
        if ((date('G', strtotime($row['dateout'])) >= $jamA && date('G', strtotime($row['dateout'])) < $jamB) && substr($row['dateout'], 0, 10) == $tgl) {
            if ($region == 'BGA' && ($row['id_lokasi'] == 'KALTENG' || $row['id_lokasi'] == 'KALBAR' || $row['id_lokasi'] == 'RIAU')) {
                $ton_intn += (float) $row['netto'];
                $rit_intn += 1;
                if (substr($row['dateout'], 11, 2) < 18) {
                    $p1 += (float) $row['netto'];
                    $y1 += 1;
                } else {
                    $p2 += (float) $row['netto'];
                    $y2 += 1;
                }
            } elseif ($row['id_lokasi'] == $region) {
                $ton_intn += (float) $row['netto'];
                $rit_intn += 1;
                if (substr($row['dateout'], 11, 2) < 18) {
                    $p1 += (float) $row['netto'];
                    $y1 += 1;
                } else {
                    $p2 += (float) $row['netto'];
                    $y2 += 1;
                }
            } elseif ($row['class'] == $region) {
                $ton_intn += (float) $row['netto'];
                $rit_intn += 1;
                if (substr($row['dateout'], 11, 2) < 18) {
                    $p1 += (float) $row['netto'];
                    $y1 += 1;
                } else {
                    $p2 += (float) $row['netto'];
                    $y2 += 1;
                }
            } elseif ($row['id_region'] == $region) {
                $ton_intn += (float) $row['netto'];
                $rit_intn += 1;
                if (substr($row['dateout'], 11, 2) < 18) {
                    $p1 += (float) $row['netto'];
                    $y1 += 1;
                } else {
                    $p2 += (float) $row['netto'];
                    $y2 += 1;
                }
                // } elseif ($row['id_area'] == $region) {
                //     $ton_intn += (float) $row['netto'];
                //     $rit_intn += 1;
                //     if (substr($row['dateout'], 11, 2) < 19) {
                //         $p1 += (float) $row['netto'];
                //         $y1 += 1;
                //     } else {
                //         $p2 += (float) $row['netto'];
                //         $y2 += 1;
                //     }
            } elseif (substr($row['estate'], 0, 4) === $region) {
                $ton_intn += (float) $row['netto'];
                $rit_intn += 1;
                if (substr($row['dateout'], 11, 2) < 18) {
                    $p1 += (float) $row['netto'];
                    $y1 += 1;
                } else {
                    $p2 += (float) $row['netto'];
                    $y2 += 1;
                }
            } elseif ($row['estate'] === $region) {
                $ton_intn += (float) $row['netto'];
                $rit_intn += 1;
                if (substr($row['dateout'], 11, 2) < 18) {
                    $p1 += (float) $row['netto'];
                    $y1 += 1;
                } else {
                    $p2 += (float) $row['netto'];
                    $y2 += 1;
                }
            } elseif ($row['mill'] === $region) {
                $ton_intn += (float) $row['netto'];
                $rit_intn += 1;
                if (substr($row['dateout'], 11, 2) < 18) {
                    $p1 += (float) $row['netto'];
                    $y1 += 1;
                } else {
                    $p2 += (float) $row['netto'];
                    $y2 += 1;
                }
            }
        }

        if ($k === $long) {
            $data = ['ton_intn' => $ton_intn, 'rit_intn' => $rit_intn, 'p1' => $p1, 'p2' => $p2];
        }
    }

    return $data;
}
function get_btec_estate_mill_v2_fast($rows, $tgl, $jamA, $jamB, $region)
{
    $ton_intn = $rit_intn = $p1 = $p2 = $y1 = $y2 = 0;
    $region4 = substr($region, 0, 4); // misal "BAGE" dari "BAGE1"

    foreach ($rows as $row) {
        $hour = (int) date('G', strtotime($row['dateout']));
        if ($hour < $jamA || $hour >= $jamB) continue;

        $match = false;

        // 🔹 Logika yang lebih fleksibel
        if ($region == 'BGA' && in_array($row['id_lokasi'], ['KALTENG', 'KALBAR', 'RIAU'])) {
            $match = true;
        } elseif (
            $row['id_lokasi'] == $region ||
            $row['class'] == $region ||
            $row['id_region'] == $region ||
            stripos($row['estate'], $region4) !== false || // cocok sebagian
            stripos($row['mill'], $region4) !== false
        ) {
            $match = true;
        }

        if ($match) {
            $netto = (float) $row['netto'];
            $ton_intn += $netto;
            $rit_intn++;

            $jamKeluar = (int) substr($row['dateout'], 11, 2);
            if ($jamKeluar < 18) {
                $p1 += $netto;
                $y1++;
            } else {
                $p2 += $netto;
                $y2++;
            }
        }
    }

    return ['ton_intn' => $ton_intn, 'rit_intn' => $rit_intn, 'p1' => $p1, 'p2' => $p2];
}


// MILL
function get_btec_estate_mill_v3($tgl, $jamA, $jamB, $tbl,  $region)
{

    $ton_intn = 0;
    $rit_intn = 0;
    $p1 = 0;
    $p2 = 0;
    $p3 = 0;
    $p4 = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $k => $row) {
        if ((date('G', strtotime($row['dateout'])) >= $jamA && date('G', strtotime($row['dateout'])) < $jamB) && substr($row['dateout'], 0, 10) == $tgl) {
            if ($region == 'BGA' && ($row['id_lokasi'] == 'KALTENG' || $row['id_lokasi'] == 'KALBAR' || $row['id_lokasi'] == 'RIAU')) {
                $ton_intn += (float) $row['netto'];
                $rit_intn += 1;
                $hour = (int) substr($row['dateout'], 11, 2);
                if ($hour < 10) {
                    $p1 += (float) $row['netto'];
                } elseif ($hour >= 10 && $hour < 17) {
                    $p2 += (float) $row['netto'];
                } elseif ($hour >= 17 && $hour < 19) {
                    $p3 += (float) $row['netto'];
                } else {
                    $p4 += (float) $row['netto'];
                }
            } elseif ($row['id_lokasi'] == $region) {
                $ton_intn += (float) $row['netto'];
                $rit_intn += 1;
                $hour = (int) substr($row['dateout'], 11, 2);
                if ($hour < 10) {
                    $p1 += (float) $row['netto'];
                } elseif ($hour >= 10 && $hour < 17) {
                    $p2 += (float) $row['netto'];
                } elseif ($hour >= 17 && $hour < 19) {
                    $p3 += (float) $row['netto'];
                } else {
                    $p4 += (float) $row['netto'];
                }
            } elseif ($row['class'] == $region) {
                $ton_intn += (float) $row['netto'];
                $rit_intn += 1;
                $hour = (int) substr($row['dateout'], 11, 2);
                if ($hour < 10) {
                    $p1 += (float) $row['netto'];
                } elseif ($hour >= 10 && $hour < 17) {
                    $p2 += (float) $row['netto'];
                } elseif ($hour >= 17 && $hour < 19) {
                    $p3 += (float) $row['netto'];
                } else {
                    $p4 += (float) $row['netto'];
                }
            } elseif ($row['id_region'] == $region) {
                $ton_intn += (float) $row['netto'];
                $rit_intn += 1;
                $hour = (int) substr($row['dateout'], 11, 2);
                if ($hour < 10) {
                    $p1 += (float) $row['netto'];
                } elseif ($hour >= 10 && $hour < 17) {
                    $p2 += (float) $row['netto'];
                } elseif ($hour >= 17 && $hour < 19) {
                    $p3 += (float) $row['netto'];
                } else {
                    $p4 += (float) $row['netto'];
                }
                // } elseif ($row['id_area'] == $region) {
                //     $ton_intn += (float) $row['netto'];
                //     $rit_intn += 1;
                //     if (substr($row['dateout'], 11, 2) < 19) {
                //         $p1 += (float) $row['netto'];
                //         $y1 += 1;
                //     } else {
                //         $p2 += (float) $row['netto'];
                //         $y2 += 1;
                //     }
            } elseif (substr($row['estate'], 0, 4) === $region) {
                $ton_intn += (float) $row['netto'];
                $rit_intn += 1;
                $hour = (int) substr($row['dateout'], 11, 2);
                if ($hour < 10) {
                    $p1 += (float) $row['netto'];
                } elseif ($hour >= 10 && $hour < 17) {
                    $p2 += (float) $row['netto'];
                } elseif ($hour >= 17 && $hour < 19) {
                    $p3 += (float) $row['netto'];
                } else {
                    $p4 += (float) $row['netto'];
                }
            } elseif ($row['estate'] === $region) {
                $ton_intn += (float) $row['netto'];
                $rit_intn += 1;
                $hour = (int) substr($row['dateout'], 11, 2);
                if ($hour < 10) {
                    $p1 += (float) $row['netto'];
                } elseif ($hour >= 10 && $hour < 17) {
                    $p2 += (float) $row['netto'];
                } elseif ($hour >= 17 && $hour < 19) {
                    $p3 += (float) $row['netto'];
                } else {
                    $p4 += (float) $row['netto'];
                }
            } elseif ($row['mill'] === $region) {
                $ton_intn += (float) $row['netto'];
                $rit_intn += 1;
                $hour = (int) substr($row['dateout'], 11, 2);
                if ($hour < 10) {
                    $p1 += (float) $row['netto'];
                } elseif ($hour >= 10 && $hour < 17) {
                    $p2 += (float) $row['netto'];
                } elseif ($hour >= 17 && $hour < 19) {
                    $p3 += (float) $row['netto'];
                } else {
                    $p4 += (float) $row['netto'];
                }
            }
        }

        if ($k === $long) {
            $data = ['ton_intn' => $ton_intn, 'rit_intn' => $rit_intn, 'p1' => $p1, 'p2' => $p2, 'p3' => $p3, 'p4' => $p4];
        }
    }

    return $data;
}

function get_komit_kanban($jamB, $tbl, $region)
{
    if ($jamB == 7) {
        $kondisi = 'jamke_' . 1;
    } elseif ($jamB == 8) {
        $kondisi = 'jamke_' . 2;
    } elseif ($jamB == 9) {
        $kondisi = 'jamke_' . 3;
    } elseif ($jamB == 10) {
        $kondisi = 'jamke_' . 4;
    } elseif ($jamB == 11) {
        $kondisi = 'jamke_' . 5;
    } elseif ($jamB == 12) {
        $kondisi = 'jamke_' . 6;
    } elseif ($jamB == 13) {
        $kondisi = 'jamke_' . 7;
    } elseif ($jamB == 14) {
        $kondisi = 'jamke_' . 8;
    } elseif ($jamB == 15) {
        $kondisi = 'jamke_' . 9;
    } elseif ($jamB == 16) {
        $kondisi = 'jamke_' . 10;
    } elseif ($jamB == 17) {
        $kondisi = 'jamke_' . 11;
    } elseif ($jamB == 18) {
        $kondisi = 'jamke_' . 12;
    } elseif ($jamB == 19) {
        $kondisi = 'jamke_' . 13;
    } elseif ($jamB == 20) {
        $kondisi = 'jamke_' . 14;
    } elseif ($jamB == 21) {
        $kondisi = 'jamke_' . 0;
    } elseif ($jamB == 22) {
        $kondisi = 'jamke_' . 0;
    }

    $ton_intn = 0;
    $p1 = 0;
    $p2 = 0;
    $p3 = 0;
    $p4 = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $k => $row) {
        if ($region == 'BGA' && ($row['id_lokasi'] == 'KALTENG' || $row['id_lokasi'] == 'KALBAR' || $row['id_lokasi'] == 'RIAU')) {
            $ton_intn += (float) $row[$kondisi];
            $p1 += (float) $row['jamke_1'] + (float) $row['jamke_2'] + (float) $row['jamke_3'] + (float) $row['jamke_4'];
            $p2 += (float) $row['jamke_5'] + (float) $row['jamke_6'] + (float) $row['jamke_7'] + (float) $row['jamke_8'] + (float) $row['jamke_9'] + (float) $row['jamke_10'] + (float) $row['jamke_11'];
            $p3 += (float) $row['jamke_12'] + (float) $row['jamke_13'];
            $p4 += (float) $row['jamke_14'];
        } elseif ($row['id_lokasi'] == $region) {
            $ton_intn += (float) $row[$kondisi];
            $p1 += (float) $row['jamke_1'] + (float) $row['jamke_2'] + (float) $row['jamke_3'] + (float) $row['jamke_4'];
            $p2 += (float) $row['jamke_5'] + (float) $row['jamke_6'] + (float) $row['jamke_7'] + (float) $row['jamke_8'] + (float) $row['jamke_9'] + (float) $row['jamke_10'] + (float) $row['jamke_11'];
            $p3 += (float) $row['jamke_12'] + (float) $row['jamke_13'];
            $p4 += (float) $row['jamke_14'];
        } elseif ($row['class'] == $region) {
            $ton_intn += (float) $row[$kondisi];
            $p1 += (float) $row['jamke_1'] + (float) $row['jamke_2'] + (float) $row['jamke_3'] + (float) $row['jamke_4'];
            $p2 += (float) $row['jamke_5'] + (float) $row['jamke_6'] + (float) $row['jamke_7'] + (float) $row['jamke_8'] + (float) $row['jamke_9'] + (float) $row['jamke_10'] + (float) $row['jamke_11'];
            $p3 += (float) $row['jamke_12'] + (float) $row['jamke_13'];
            $p4 += (float) $row['jamke_14'];
        } elseif ($row['id_region'] == $region) {
            $ton_intn += (float) $row[$kondisi];
            $p1 += (float) $row['jamke_1'] + (float) $row['jamke_2'] + (float) $row['jamke_3'] + (float) $row['jamke_4'];
            $p2 += (float) $row['jamke_5'] + (float) $row['jamke_6'] + (float) $row['jamke_7'] + (float) $row['jamke_8'] + (float) $row['jamke_9'] + (float) $row['jamke_10'] + (float) $row['jamke_11'];
            $p3 += (float) $row['jamke_12'] + (float) $row['jamke_13'];
            $p4 += (float) $row['jamke_14'];
        } elseif (substr($row['estate'], 0, 4) === $region) {
            $ton_intn += (float) $row[$kondisi];
            $p1 += (float) $row['jamke_1'] + (float) $row['jamke_2'] + (float) $row['jamke_3'] + (float) $row['jamke_4'];
            $p2 += (float) $row['jamke_5'] + (float) $row['jamke_6'] + (float) $row['jamke_7'] + (float) $row['jamke_8'] + (float) $row['jamke_9'] + (float) $row['jamke_10'] + (float) $row['jamke_11'];
            $p3 += (float) $row['jamke_12'] + (float) $row['jamke_13'];
            $p4 += (float) $row['jamke_14'];
        } elseif ($row['estate'] === $region) {
            $ton_intn += (float) $row[$kondisi];
            $p1 += (float) $row['jamke_1'] + (float) $row['jamke_2'] + (float) $row['jamke_3'] + (float) $row['jamke_4'];
            $p2 += (float) $row['jamke_5'] + (float) $row['jamke_6'] + (float) $row['jamke_7'] + (float) $row['jamke_8'] + (float) $row['jamke_9'] + (float) $row['jamke_10'] + (float) $row['jamke_11'];
            $p3 += (float) $row['jamke_12'] + (float) $row['jamke_13'];
            $p4 += (float) $row['jamke_14'];
        } elseif ($row['mill'] === $region) {
            $ton_intn += (float) $row[$kondisi];
            $p1 += (float) $row['jamke_1'] + (float) $row['jamke_2'] + (float) $row['jamke_3'] + (float) $row['jamke_4'];
            $p2 += (float) $row['jamke_5'] + (float) $row['jamke_6'] + (float) $row['jamke_7'] + (float) $row['jamke_8'] + (float) $row['jamke_9'] + (float) $row['jamke_10'] + (float) $row['jamke_11'];
            $p3 += (float) $row['jamke_12'] + (float) $row['jamke_13'];
            $p4 += (float) $row['jamke_14'];
        } elseif (substr($region, 0, 4) === $row['estate'] && substr($region, 4, 1) == $row['divisi']) {
            $ton_intn += (float) $row[$kondisi];
            $p1 += (float) $row['jamke_1'] + (float) $row['jamke_2'] + (float) $row['jamke_3'] + (float) $row['jamke_4'];
            $p2 += (float) $row['jamke_5'] + (float) $row['jamke_6'] + (float) $row['jamke_7'] + (float) $row['jamke_8'] + (float) $row['jamke_9'] + (float) $row['jamke_10'] + (float) $row['jamke_11'];
            $p3 += (float) $row['jamke_12'] + (float) $row['jamke_13'];
            $p4 += (float) $row['jamke_14'];
        }


        if ($k === $long) {
            $data = ['ton_intn' => $ton_intn, 'p1' => $p1, 'p2' => $p2, 'p3' => $p3, 'p4' => $p4];
        }
    }

    return $data;
}



function get_sum_mill_total($b1, $tbl, $pu)
{
    $total = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($l['mill'] == $pu && $l['periode'] == $b1) {
            $total = (float)$l['total'];
        }
        if ($kk === $long) {
            $total = $total;
        }
    }

    return $total;
}


function get_sum_sdbi_mill($b1, $b2, $b3, $b4, $tbl, $pu)
{
    $bg1 = 0;
    $bg2 = 0;
    $bg3 = 0;
    $bg4 = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        } elseif ($l['id_lokasi'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        } elseif ($l['class'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        } elseif ($l['id_lokasi'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        } elseif ($l['id_region'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
            // } elseif ($l['id_area'] == $pu) {
            //     $bg1 += (float)$l[$b1];
            //     $bg2 += (float)$l[$b2];
            //     $bg3 += (float)$l[$b3];
            //     $bg4 += (float)$l[$b4];
        } elseif ($l['mill'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        }
        if ($kk === $long) {
            $data = [$bg1, $bg2, $bg3,  $bg4,];
        }
    }


    return $data;
}
function get_sum_b4_mill($b1, $b2, $b3, $b4, $tbl, $pu)
{
    $bg1 = 0;
    $bg2 = 0;
    $bg3 = 0;
    $bg4 = 0;
    $n = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        $value_b1 = (float)$l[$b1];
        $value_b2 = (float)$l[$b2];
        $value_b3 = (float)$l[$b3];
        $value_b4 = (float)$l[$b4];
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $bg1 += $value_b1;
            $bg2 += $value_b2;
            $bg3 += $value_b3;
            $bg4 += $value_b4;
        } elseif ($l['id_lokasi'] == $pu) {
            $bg1 += $value_b1;
            $bg2 += $value_b2;
            $bg3 += $value_b3;
            $bg4 += $value_b4;
        } elseif ($l['class'] == $pu) {
            $bg1 += $value_b1;
            $bg2 += $value_b2;
            $bg3 += $value_b3;
            $bg4 += $value_b4;
        } elseif ($l['id_lokasi'] == $pu) {
            $bg1 += $value_b1;
            $bg2 += $value_b2;
            $bg3 += $value_b3;
            $bg4 += $value_b4;
        } elseif ($l['id_region'] == $pu) {
            $bg1 += $value_b1;
            $bg2 += $value_b2;
            $bg3 += $value_b3;
            $bg4 += $value_b4;
            // } elseif ($l['id_area'] == $pu) {
            //     $bg1 += $value_b1;
            //     $bg2 += $value_b2;
            //     $bg3 += $value_b3;
            //     $bg4 += $value_b4;
        } elseif ($l['mill'] == $pu) {
            $bg1 += $value_b1;
            $bg2 += $value_b2;
            $bg3 += $value_b3;
            $bg4 += $value_b4;
        }


        if ($kk === $long) {
            $data = [$bg1, $bg2, $bg3,  $bg4];
        }
    }

    return $data;
}
function get_sum_b4_mill_avg($b1, $b2, $b3, $b4, $tbl, $pu)
{
    $bg1 = 0;
    $bg2 = 0;
    $bg3 = 0;
    $bg4 = 0;
    $n = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        $value_b1 = (float)$l[$b1];
        $value_b2 = (float)$l[$b2];
        $value_b3 = (float)$l[$b3];
        $value_b4 = (float)$l[$b4];
        if ($value_b1 > 0 || $value_b2 > 0 || $value_b3 > 0 || $value_b4 > 0) {
            if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
                $bg1 += $value_b1;
                $bg2 += $value_b2;
                $bg3 += $value_b3;
                $bg4 += $value_b4;
                $n++;
            } elseif ($l['id_lokasi'] == $pu) {
                $bg1 += $value_b1;
                $bg2 += $value_b2;
                $bg3 += $value_b3;
                $bg4 += $value_b4;
                $n++;
            } elseif ($l['class'] == $pu) {
                $bg1 += $value_b1;
                $bg2 += $value_b2;
                $bg3 += $value_b3;
                $bg4 += $value_b4;
                $n++;
            } elseif ($l['id_lokasi'] == $pu) {
                $bg1 += $value_b1;
                $bg2 += $value_b2;
                $bg3 += $value_b3;
                $bg4 += $value_b4;
                $n++;
            } elseif ($l['id_region'] == $pu) {
                $bg1 += $value_b1;
                $bg2 += $value_b2;
                $bg3 += $value_b3;
                $bg4 += $value_b4;
                $n++;
                // } elseif ($l['id_area'] == $pu) {
                //     $bg1 += $value_b1;
                //     $bg2 += $value_b2;
                //     $bg3 += $value_b3;
                //     $bg4 += $value_b4;
                //     $n++;
            } elseif ($l['mill'] == $pu) {
                $bg1 += $value_b1;
                $bg2 += $value_b2;
                $bg3 += $value_b3;
                $bg4 += $value_b4;
                $n++;
            }
        }

        if ($kk === $long) {
            $x1 = pembagian($bg1, $n);
            $x2 = pembagian($bg2, $n);
            $x3 = pembagian($bg3, $n);
            $x4 = pembagian($bg4, $n);
            $data = [$x1, $x2, $x3,  $x4];
        }
    }

    return $data;
}


function get_sum_sbi_mill_avg($bln1, $tbl, $pu)
{

    $lp = 0;
    $n = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $bfr2) {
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
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'];
        } elseif ($bln1 == '11') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'];
        } elseif ($bln1 == '12') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'] + (float)$bfr2['b11'];
        }
        if ($bl > 0) {
            if ($pu == 'BGA' && ($bfr2['id_lokasi'] == 'KALTENG' || $bfr2['id_lokasi'] == 'KALBAR' || $bfr2['id_lokasi'] == 'RIAU')) {
                $lp += $bl;
                $n++;
            } elseif ($bfr2['id_lokasi'] == $pu) {
                $lp += $bl;
                $n++;
            } elseif ($bfr2['class'] == $pu) {
                $lp += $bl;
                $n++;
            } elseif ($bfr2['id_region'] == $pu) {
                $lp += $bl;
                $n++;
                // } elseif ($bfr2['id_area'] == $pu) {
                //     $lp += $bl;
                //     $n++;
            } elseif ($bfr2['mill'] == $pu) {
                $lp += $bl;
                $n++;
            }
        }

        if ($b == $a) {
            $hasil = pembagian($lp, $n);
        }
    }
    return $hasil;
}

function get_sum_sbi_mill($bln1, $tbl, $pu)
{

    $lp = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $bfr2) {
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
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'];
        } elseif ($bln1 == '11') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'];
        } elseif ($bln1 == '12') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'] + (float)$bfr2['b11'];
        }
        if ($pu == 'BGA' && ($bfr2['id_lokasi'] == 'KALTENG' || $bfr2['id_lokasi'] == 'KALBAR' || $bfr2['id_lokasi'] == 'RIAU')) {
            $lp += $bl;
        } elseif ($bfr2['id_lokasi'] == $pu) {
            $lp += $bl;
        } elseif ($bfr2['class'] == $pu) {
            $lp += $bl;
        } elseif ($bfr2['id_region'] == $pu) {
            $lp += $bl;
            // } elseif ($bfr2['id_area'] == $pu) {
            //     $lp += $bl;
        } elseif ($bfr2['mill'] == $pu) {
            $lp += $bl;
        }
        if ($b == $a) {
            $hasil = $lp;
        }
    }
    return $hasil;
}
function get_sum_sbi_id($bln1, $tbl, $id, $pu)
{

    $sdbi = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
        if ($bln1 == '1') {
            $bl = '';
        } elseif ($bln1 == '2') {
            $bl = (float)$pt1['b1'];
        } elseif ($bln1 == '3') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'];
        } elseif ($bln1 == '4') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'];
        } elseif ($bln1 == '5') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'];
        } elseif ($bln1 == '6') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'] + (float)$pt1['b5'];
        } elseif ($bln1 == '7') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'] + (float)$pt1['b5'] + (float)$pt1['b6'];
        } elseif ($bln1 == '8') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'] + (float)$pt1['b5'] + (float)$pt1['b6'] + (float)$pt1['b7'];
        } elseif ($bln1 == '9') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'] + (float)$pt1['b5'] + (float)$pt1['b6'] + (float)$pt1['b7'] + (float)$pt1['b8'];
        } elseif ($bln1 == '10') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'] + (float)$pt1['b5'] + (float)$pt1['b6'] + (float)$pt1['b7'] + (float)$pt1['b8'] + (float)$pt1['b9'];
        } elseif ($bln1 == '11') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'] + (float)$pt1['b5'] + (float)$pt1['b6'] + (float)$pt1['b7'] + (float)$pt1['b8'] + (float)$pt1['b9'] + (float)$pt1['b10'];
        } elseif ($bln1 == '12') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'] + (float)$pt1['b5'] + (float)$pt1['b6'] + (float)$pt1['b7'] + (float)$pt1['b8'] + (float)$pt1['b9'] + (float)$pt1['b10'] + (float)$pt1['b11'];
        }

        if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU') && $pt1['id_detail'] == $id) {
            $sdbi += $bl;
        } elseif ($pt1['id_lokasi'] == $pu && $pt1['id_detail'] == $id) {
            $sdbi += $bl;
        } elseif ($pt1['class'] == $pu && $pt1['id_detail'] == $id) {
            $sdbi += $bl;
        } elseif ($pt1['id_region'] == $pu && $pt1['id_detail'] == $id) {
            $sdbi += $bl;
            // } elseif ($pt1['id_area'] == $pu && $pt1['id_detail'] == $id) {
            //     $sdbi += $bl;
        } elseif ($pt1['mill'] == $pu && $pt1['id_detail'] == $id) {
            $sdbi += $bl;
        }

        if ($b == $a) {
            $hasil = $sdbi;
        }
    }
    return $hasil;
}

function get_sum_sbi_id_ket_2($bln1, $bi, $thn1, $thn2, $tbl, $id, $ket, $pu)
{

    $sdbi = 0;
    $sdbl = 0;
    $bln = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
        if ($bln1 == '1') {
            $bl = '';
        } elseif ($bln1 == '2') {
            $bl = (float)$pt1['b1'];
        } elseif ($bln1 == '3') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'];
        } elseif ($bln1 == '4') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'];
        } elseif ($bln1 == '5') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'];
        } elseif ($bln1 == '6') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'] + (float)$pt1['b5'];
        } elseif ($bln1 == '7') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'] + (float)$pt1['b5'] + (float)$pt1['b6'];
        } elseif ($bln1 == '8') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'] + (float)$pt1['b5'] + (float)$pt1['b6'] + (float)$pt1['b7'];
        } elseif ($bln1 == '9') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'] + (float)$pt1['b5'] + (float)$pt1['b6'] + (float)$pt1['b7'] + (float)$pt1['b8'];
        } elseif ($bln1 == '10') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'] + (float)$pt1['b5'] + (float)$pt1['b6'] + (float)$pt1['b7'] + (float)$pt1['b8'] + (float)$pt1['b9'];
        } elseif ($bln1 == '11') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'] + (float)$pt1['b5'] + (float)$pt1['b6'] + (float)$pt1['b7'] + (float)$pt1['b8'] + (float)$pt1['b9'] + (float)$pt1['b10'];
        } elseif ($bln1 == '12') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'] + (float)$pt1['b5'] + (float)$pt1['b6'] + (float)$pt1['b7'] + (float)$pt1['b8'] + (float)$pt1['b9'] + (float)$pt1['b10'] + (float)$pt1['b11'];
        }
        if ($pt1['tahun'] == $thn1 && $pt1['id_detail'] == $id && $pt1['ket'] == $ket) {
            if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
                $bln += (float)$pt1[$bi];
                $sdbi += $bl;
            } elseif ($pt1['id_lokasi'] == $pu) {
                $bln += (float)$pt1[$bi];
                $sdbi += $bl;
            } elseif ($pt1['class'] == $pu) {
                $bln += (float)$pt1[$bi];
                $sdbi += $bl;
            } elseif ($pt1['id_region'] == $pu) {
                $bln += (float)$pt1[$bi];
                $sdbi += $bl;
                // } elseif ($pt1['id_area'] == $pu) {
                //     $bln += (float)$pt1[$bi];
                //     $sdbi += $bl;
            } elseif ($pt1['mill'] == $pu) {
                $bln += (float)$pt1[$bi];
                $sdbi += $bl;
            }
        } elseif ($pt1['tahun'] == $thn2  && $pt1['id_detail'] == $id && $pt1['ket'] == $ket) {
            if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
                $sdbl += $bl;
            } elseif ($pt1['id_lokasi'] == $pu) {
                $sdbl += $bl;
            } elseif ($pt1['class'] == $pu) {
                $sdbl += $bl;
            } elseif ($pt1['id_region'] == $pu) {
                $sdbl += $bl;
                // } elseif ($pt1['id_area'] == $pu) {
                //     $sdbl += $bl;
            } elseif ($pt1['mill'] == $pu) {
                $sdbl += $bl;
            }
        }

        if ($b == $a) {
            $hasil = ['bl' => $bln, 'sdbi' => $sdbi, 'sdbl' => $sdbl];
        }
    }
    return $hasil;
}
function get_sum_sbi_id_ket($bln1, $thn1, $thn2, $tbl, $id, $ket, $pu)
{

    $sdbi = 0;
    $sdbl = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
        if ($bln1 == '1') {
            $bl = '';
        } elseif ($bln1 == '2') {
            $bl = (float)$pt1['b1'];
        } elseif ($bln1 == '3') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'];
        } elseif ($bln1 == '4') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'];
        } elseif ($bln1 == '5') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'];
        } elseif ($bln1 == '6') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'] + (float)$pt1['b5'];
        } elseif ($bln1 == '7') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'] + (float)$pt1['b5'] + (float)$pt1['b6'];
        } elseif ($bln1 == '8') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'] + (float)$pt1['b5'] + (float)$pt1['b6'] + (float)$pt1['b7'];
        } elseif ($bln1 == '9') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'] + (float)$pt1['b5'] + (float)$pt1['b6'] + (float)$pt1['b7'] + (float)$pt1['b8'];
        } elseif ($bln1 == '10') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'] + (float)$pt1['b5'] + (float)$pt1['b6'] + (float)$pt1['b7'] + (float)$pt1['b8'] + (float)$pt1['b9'];
        } elseif ($bln1 == '11') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'] + (float)$pt1['b5'] + (float)$pt1['b6'] + (float)$pt1['b7'] + (float)$pt1['b8'] + (float)$pt1['b9'] + (float)$pt1['b10'];
        } elseif ($bln1 == '12') {
            $bl = (float)$pt1['b1'] + (float)$pt1['b2'] + (float)$pt1['b3'] + (float)$pt1['b4'] + (float)$pt1['b5'] + (float)$pt1['b6'] + (float)$pt1['b7'] + (float)$pt1['b8'] + (float)$pt1['b9'] + (float)$pt1['b10'] + (float)$pt1['b11'];
        }
        if ($thn1 == $pt1['tahun']  && $pt1['id_detail'] == $id && $pt1['ket'] == $ket) {
            if ($pt1['mill'] == $pu) {
                $sdbi += $bl;
            }
        } elseif ($thn2 == $pt1['tahun']  && $pt1['id_detail'] == $id && $pt1['ket'] == $ket) {
            if ($pt1['mill'] == $pu) {
                $sdbl += $bl;
            }
        }

        if ($b == $a) {
            $hasil = ['sdbi' => $sdbi, 'sdbl' => $sdbl];
        }
    }
    return $hasil;
}

function sum_sbi_mill($bln1, $tbl, $pu)
{

    $lp = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $bfr2) {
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
        if ($bfr2['mill'] == $pu) {
            $lp += $bl;
        }
        if ($b == $a) {
            $hasil = $lp;
        }
    }
    return $hasil;
}

function sum_sbi_mill_avg($bln1, $tbl, $pu)
{

    $lp = 0;
    $n = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $bfr2) {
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
        if ($bl > 0) {
            if ($bfr2['mill'] == $pu) {
                $lp += $bl;
                $n++;
            }
        }

        if ($b == $a) {
            $hasil = pembagian($lp, $n);
        }
    }
    return $hasil;
}

function sum_tsdhi_mill($w0, $tbl, $pu)
{

    $lp = 0;
    if (is_array($tbl)) {
        $a = count($tbl) - 1;
    } elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
        $a = $tbl->num_rows - 1;
    } else {
        $a = 0;
    }
    foreach ($tbl as $b => $pt1) {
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
        if ($pt1['mill'] == $pu) {
            $lp += $tg;
        }
        if ($b == $a) {
            $hasil = $lp;
        }
    }
    return $hasil;
}
function get_sum_tsdhi_hi($w0, $ptg1, $tbl, $pu)
{

    $sdhi = 0;
    $tg1 = 0;
    if (is_array($tbl)) {
        $a = count($tbl) - 1;
    } elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
        $a = $tbl->num_rows - 1;
    } else {
        $a = 0;
    }

    foreach ($tbl as $b => $pt1) {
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

        if ($pt1['mill'] == $pu) {
            $sdhi += $tg;
            $tg1 += (float)$pt1[$ptg1];
        }


        if ($b == $a) {
            $hasil = ['sdhi' => $sdhi, 'hi' => $tg1];
        }
    }
    return $hasil;
}
function get_sum_tsdhi_hi_2($w0, $ptg1, $tbl, $pu)
{

    $sdhi = 0;
    $tg1 = 0;
    if (is_array($tbl)) {
        $a = count($tbl) - 1;
    } elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
        $a = $tbl->num_rows - 1;
    } else {
        $a = 0;
    }
    foreach ($tbl as $b => $pt1) {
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

        if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
            $sdhi += $tg;
            $tg1 += (float)$pt1[$ptg1];
        } elseif ($pt1['id_lokasi'] == $pu) {
            $sdhi += $tg;
            $tg1 += (float)$pt1[$ptg1];
        } elseif ($pt1['class'] == $pu) {
            $sdhi += $tg;
            $tg1 += (float)$pt1[$ptg1];
        } elseif ($pt1['id_region'] == $pu) {
            $sdhi += $tg;
            $tg1 += (float)$pt1[$ptg1];
            // } elseif ($pt1['id_area'] == $pu) {
            //     $sdhi += $tg;
            //     $tg1 += (float)$pt1[$ptg1];
        } elseif ($pt1['mill'] == $pu) {
            $sdhi += $tg;
            $tg1 += (float)$pt1[$ptg1];
        }


        if ($b == $a) {
            $hasil = ['sdhi' => $sdhi, 'hi' => $tg1];
        }
    }
    return $hasil;
}
function get_sum_tsdhi_id_2($w0, $tbl, $thn, $periode, $id, $pu)
{

    $sdhi = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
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
        if ($pt1['tahun'] == $thn && $pt1['periode'] == $periode && $pt1['id_detail'] == $id) {
            if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
                $sdhi += $tg;
            } elseif ($pt1['id_lokasi'] == $pu) {
                $sdhi += $tg;
            } elseif ($pt1['class'] == $pu) {
                $sdhi += $tg;
            } elseif ($pt1['id_region'] == $pu) {
                $sdhi += $tg;
                // } elseif ($pt1['id_area'] == $pu) {
                //     $sdhi += $tg;
            } elseif ($pt1['mill'] == $pu) {
                $sdhi += $tg;
            }
        }

        if ($b == $a) {
            $hasil = $sdhi;
        }
    }
    return $hasil;
}
function get_sum_tsdhi_id($w0, $tbl, $id, $pu)
{

    $sdhi = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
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

        if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU') && $pt1['id_detail'] == $id) {
            $sdhi += $tg;
        } elseif ($pt1['id_lokasi'] == $pu && $pt1['id_detail'] == $id) {
            $sdhi += $tg;
        } elseif ($pt1['class'] == $pu && $pt1['id_detail'] == $id) {
            $sdhi += $tg;
        } elseif ($pt1['id_region'] == $pu && $pt1['id_detail'] == $id) {
            $sdhi += $tg;
            // } elseif ($pt1['id_area'] == $pu && $pt1['id_detail'] == $id) {
            //     $sdhi += $tg;
        } elseif ($pt1['mill'] == $pu && $pt1['id_detail'] == $id) {
            $sdhi += $tg;
        }


        if ($b == $a) {
            $hasil = $sdhi;
        }
    }
    return $hasil;
}

function get_sum_tsdhi_hihl_id($w0, $ptg1, $ptg2, $thn1, $thn2, $tbl, $id, $ket, $pu)
{

    $sdhi = 0;
    $sdhl = 0;
    $tg1 = 0;
    $tg2 = 0;
    $tg1_thl = 0;
    $tg2_thl = 0;
    if (is_array($tbl)) {
        $a = count($tbl) - 1;
    } elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
        $a = $tbl->num_rows - 1;
    } else {
        $a = 0;
    }
    foreach ($tbl as $b => $pt1) {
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
        if ($thn1 == $pt1['tahun']  && $pt1['id_detail'] == $id && $pt1['ket'] == $ket) {
            if ($pt1['mill'] == $pu) {
                $sdhi += $tg;
                $tg1 += (float)$pt1[$ptg1];
                $tg2 += (float)$pt1[$ptg2];
            }
        } elseif ($thn2 == $pt1['tahun']  && $pt1['id_detail'] == $id && $pt1['ket'] == $ket) {
            if ($pt1['mill'] == $pu) {
                $sdhl += $tg;
                $tg1_thl += (float)$pt1[$ptg1];
                $tg2_thl += (float)$pt1[$ptg2];
            }
        }

        if ($b == $a) {
            $hasil = ['sdhi' => $sdhi, 'sdhl' => $sdhl, 'hi' => $tg1, 'hl' => $tg2, 'hi_thl' => $tg1_thl, 'hl_thl' => $tg2_thl];
        }
    }
    return $hasil;
}
function get_sum_tsdhi_hihl_id_2($w0, $ptg1, $ptg2, $thn1, $thn2, $tbl, $id, $ket, $pu)
{

    $sdhi = 0;
    $sdhl = 0;
    $tg1 = 0;
    $tg2 = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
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
        if ($thn1 == $pt1['tahun']  && $pt1['id_detail'] == $id && $pt1['ket'] == $ket) {
            if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
                $sdhi += $tg;
                $tg1 += (float)$pt1[$ptg1];
                $tg2 += (float)$pt1[$ptg2];
            } elseif ($pt1['id_lokasi'] == $pu) {
                $sdhi += $tg;
                $tg1 += (float)$pt1[$ptg1];
                $tg2 += (float)$pt1[$ptg2];
            } elseif ($pt1['class'] == $pu) {
                $sdhi += $tg;
                $tg1 += (float)$pt1[$ptg1];
                $tg2 += (float)$pt1[$ptg2];
            } elseif ($pt1['id_region'] == $pu) {
                $sdhi += $tg;
                $tg1 += (float)$pt1[$ptg1];
                $tg2 += (float)$pt1[$ptg2];
                // } elseif ($pt1['id_area'] == $pu) {
                //     $sdhi += $tg;
                //     $tg1 += (float)$pt1[$ptg1];
                //     $tg2 += (float)$pt1[$ptg2];
            } elseif ($pt1['mill'] == $pu) {
                $sdhi += $tg;
                $tg1 += (float)$pt1[$ptg1];
                $tg2 += (float)$pt1[$ptg2];
            }
        } elseif ($thn2 == $pt1['tahun']  && $pt1['id_detail'] == $id && $pt1['ket'] == $ket) {
            if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
                $sdhl += $tg;
            } elseif ($pt1['id_lokasi'] == $pu) {
                $sdhl += $tg;
            } elseif ($pt1['class'] == $pu) {
                $sdhl += $tg;
            } elseif ($pt1['id_region'] == $pu) {
                $sdhl += $tg;
                // } elseif ($pt1['id_area'] == $pu) {
                //     $sdhl += $tg;
            } elseif ($pt1['mill'] == $pu) {
                $sdhl += $tg;
            }
        }

        if ($b == $a) {
            $hasil = ['sdhi' => $sdhi, 'sdhl' => $sdhl, 'hi' => $tg1, 'hl' => $tg2,];
        }
    }
    return $hasil;
}

function get_sum_hi_hl_thn_bln_mill($thn, $bln, $ptg1, $ptg2, $tbl, $region)
{
    $prhi = 0;
    $prhl = 0;
    $hi_hl = '';
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($l['tahun'] == $thn && $l['periode'] == $bln) {
            if ($region == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
                $prhi += (float)$l[$ptg1];
                $prhl += (float)$l[$ptg2];
            } elseif ($l['id_lokasi'] == $region) {
                $prhi += (float)$l[$ptg1];
                $prhl += (float)$l[$ptg2];
            } elseif ($l['class'] == $region) {
                $prhi += (float)$l[$ptg1];
                $prhl += (float)$l[$ptg2];
            } elseif ($l['id_region'] == $region) {
                $prhi += (float)$l[$ptg1];
                $prhl += (float)$l[$ptg2];
                // } elseif ($l['id_area'] == $region) {
                //     $prhi += (float)$l[$ptg1];
                //     $prhl += (float)$l[$ptg2];
            } elseif ($l['mill'] == $region) {
                $prhi += (float)$l[$ptg1];
                $prhl += (float)$l[$ptg2];
            }
        }
        if ($kk === $long) {
            $hi_hl = ['hi' => $prhi, 'hl' => $prhl];
        }
    }
    return $hi_hl;
}
function get_sum_tsdhi_mill($w0, $tbl, $pu)
{

    $lp = 0;
    if (is_array($tbl)) {
        $a = count($tbl) - 1;
    } elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
        $a = $tbl->num_rows - 1;
    } else {
        $a = 0;
    }
    foreach ($tbl as $b => $pt1) {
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
        if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
            $lp += $tg;
        } elseif ($pt1['id_lokasi'] == $pu) {
            $lp += $tg;
        } elseif ($pt1['class'] == $pu) {
            $lp += $tg;
        } elseif ($pt1['id_region'] == $pu) {
            $lp += $tg;
            // } elseif ($pt1['id_area'] == $pu) {
            //     $lp += $tg;
        } elseif ($pt1['mill'] == $pu) {
            $lp += $tg;
        }
        if ($b == $a) {
            $hasil = $lp;
        }
    }
    return $hasil;
}

function get_sum_tsdhi_mill_avg($w0, $tbl, $pu)
{

    $lp = 0;
    $n = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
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

        if ($tg > 0) {
            if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
                $lp += $tg;
                $n++;
            } elseif ($pt1['id_lokasi'] == $pu) {
                $lp += $tg;
                $n++;
            } elseif ($pt1['class'] == $pu) {
                $lp += $tg;
                $n++;
            } elseif ($pt1['id_region'] == $pu) {
                $lp += $tg;
                $n++;
                // } elseif ($pt1['id_area'] == $pu) {
                //     $lp += $tg;
                //     $n++;
            } elseif ($pt1['mill'] == $pu) {
                $lp += $tg;
                $n++;
            }
        }

        if ($b == $a) {
            $hasil = pembagian($lp, $n);
        }
    }
    return $hasil;
}

function get_sum_hi_mill_2($ptg1, $ptg2, $tbl, $pu)
{
    $prhi = 0;
    $prhl = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $prhi += (float)$l[$ptg1];
            $prhl += (float)$l[$ptg2];
        } elseif ($l['id_lokasi'] == $pu) {
            $prhi += (float)$l[$ptg1];
            $prhl += (float)$l[$ptg2];
        } elseif ($l['class'] == $pu) {
            $prhi += (float)$l[$ptg1];
            $prhl += (float)$l[$ptg2];
        } elseif ($l['id_region'] == $pu) {
            $prhi += (float)$l[$ptg1];
            $prhl += (float)$l[$ptg2];
            // } elseif ($l['id_area'] == $pu) {
            //     $prhi += (float)$l[$ptg1];
            //     $prhl += (float)$l[$ptg2];
        } elseif ($l['mill'] == $pu) {
            $prhi += (float)$l[$ptg1];
            $prhl += (float)$l[$ptg2];
        }
        if ($kk === $long) {
            $hi = ['hi' => $prhi, 'hl' => $prhl];
        }
    }
    return $hi;
}
function get_sum_hi_mill_var_avg($var, $tbl, $pu)
{
    $prhi = 0;
    $n = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        $value = (float)$l[$var];
        if ($value > 0) {


            if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
                $prhi +=  $value;
                $n++;
            } elseif ($l['id_lokasi'] == $pu) {
                $prhi +=  $value;
                $n++;
            } elseif ($l['class'] == $pu) {
                $prhi +=  $value;
                $n++;
            } elseif ($l['id_region'] == $pu) {
                $prhi +=  $value;
                $n++;
                // } elseif ($l['id_area'] == $pu) {
                //     $prhi +=  $value ;
            } elseif ($l['mill'] == $pu) {
                $prhi +=  $value;
                $n++;
            } elseif ($l['estate'] == $pu) {
                $prhi +=  $value;
                $n++;
            } elseif (substr($pu, 0, 4) === $l['estate'] && substr($pu, 4, 1) == $l['divisi']) {
                $prhi +=  $value;
                $n++;
            }
        }
        if ($kk === $long) {
            $hi = pembagian($prhi, $n);
        }
    }
    return $hi;
}
function get_sum_hi_mill_var($var, $tbl, $pu)
{
    $prhi = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $prhi += (float)$l[$var];
        } elseif ($l['id_lokasi'] == $pu) {
            $prhi += (float)$l[$var];
        } elseif ($l['class'] == $pu) {
            $prhi += (float)$l[$var];
        } elseif ($l['id_region'] == $pu) {
            $prhi += (float)$l[$var];
            // } elseif ($l['id_area'] == $pu) {
            //     $prhi += (float)$l[$var];
        } elseif ($l['mill'] == $pu) {
            $prhi += (float)$l[$var];
        } elseif ($l['estate'] == $pu) {
            $prhi += (float)$l[$var];
        } elseif (substr($pu, 0, 4) === $l['estate'] && substr($pu, 4, 1) == $l['divisi']) {
            $prhi += (float)$l[$var];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}

function get_sum_hi_mill($ptg1, $tbl, $pu)
{
    $prhi = 0;
    if (is_array($tbl)) {
        $long = count($tbl) - 1;
    } elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
        $long = $tbl->num_rows - 1;
    } else {
        $long = 0;
    }
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['id_lokasi'] == $pu) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['class'] == $pu) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['id_region'] == $pu) {
            $prhi += (float)$l[$ptg1];
            // } elseif ($l['id_area'] == $pu) {
            //     $prhi += (float)$l[$ptg1];
        } elseif ($l['mill'] == $pu) {
            $prhi += (float)$l[$ptg1];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}
function get_sum_hi_mill_akhir($ptg1, $bln, $tbl, $pu)
{
    $prhi = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && $l['periode'] == $bln && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['id_lokasi'] == $pu && $l['periode'] == $bln) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['class'] == $pu && $l['periode'] == $bln) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['id_region'] == $pu && $l['periode'] == $bln) {
            $prhi += (float)$l[$ptg1];
            // } elseif ($l['id_area'] == $pu && $l['periode'] == $bln) {
            //     $prhi += (float)$l[$ptg1];
        } elseif ($l['mill'] == $pu && $l['periode'] == $bln) {
            $prhi += (float)$l[$ptg1];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}

function get_sum_tsdhi_mill_akhir($w0, $bln, $tbl, $pu)
{

    $lp = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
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
        if ($pu == 'BGA' && $pt1['periode'] == $bln && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
            $lp += $tg;
        } elseif ($pt1['id_lokasi'] == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
        } elseif ($pt1['class'] == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
        } elseif ($pt1['id_region'] == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
            // } elseif ($pt1['id_area'] == $pu && $pt1['periode'] == $bln) {
            //     $lp += $tg;
        } elseif ($pt1['mill'] == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
        }
        if ($b == $a) {
            $hasil = $lp;
        }
    }
    return $hasil;
}

function getMill_sum_bi_id($bln, $tbl, $id, $pu)
{
    $bi_bl = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU') && $l['id_detail'] == $id) {
            $bi_bl += (float)$l[$bln];
        } elseif ($l['id_lokasi'] == $pu && $l['id_detail'] == $id) {
            $bi_bl += (float)$l[$bln];
        } elseif ($l['class'] == $pu && $l['id_detail'] == $id) {
            $bi_bl += (float)$l[$bln];
        } elseif ($l['id_region'] == $pu && $l['id_detail'] == $id) {
            $bi_bl += (float)$l[$bln];
            // } elseif ($l['id_area'] == $pu && $l['id_detail'] == $id) {
            //     $bi_bl += (float)$l[$bln];
        } elseif ($l['mill'] == $pu && $l['id_detail'] == $id) {
            $bi_bl += (float)$l[$bln];
        }
        if ($kk === $long) {
            $bi = $bi_bl;
        }
    }
    return $bi;
}
function get_sum_bi_mill($bln, $tbl, $pu)
{
    $bi_bl = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $bi_bl += (float)$l[$bln];
        } elseif ($l['id_lokasi'] == $pu) {
            $bi_bl += (float)$l[$bln];
        } elseif ($l['class'] == $pu) {
            $bi_bl += (float)$l[$bln];
        } elseif ($l['id_region'] == $pu) {
            $bi_bl += (float)$l[$bln];
            // } elseif ($l['id_area'] == $pu) {
            //     $bi_bl += (float)$l[$bln];
        } elseif ($l['mill'] == $pu) {
            $bi_bl += (float)$l[$bln];
        }
        if ($kk === $long) {
            $bi = $bi_bl;
        }
    }
    return $bi;
}

function get_bi_bl($bln, $tbl, $pu)
{
    $bi_bl = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $bi_bl += (float)$l[$bln];
        } elseif ($l['id_lokasi'] == $pu) {
            $bi_bl += (float)$l[$bln];
        } elseif ($l['class'] == $pu) {
            $bi_bl += (float)$l[$bln];
        } elseif ($l['id_region'] == $pu) {
            $bi_bl += (float)$l[$bln];
            // } elseif ($l['id_area'] == $pu) {
            //     $bi_bl += (float)$l[$bln];
        } elseif ($l['mill'] == $pu) {
            $bi_bl += (float)$l[$bln];
        }
        if ($kk === $long) {
            $bi = $bi_bl;
        }
    }
    return $bi;
}

function get_esum_hi_mill($ptg1, $tbl, $pu)
{
    $prhi = 0;
    if (is_array($tbl)) {
        $long = count($tbl) - 1;
    } elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
        $long = $tbl->num_rows - 1;
    } else {
        $long = 0;
    }

    foreach ($tbl as $kk => $pt1) {
        if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
            $prhi += (float)$pt1[$ptg1];
        } elseif ($pt1['id_lokasi'] == $pu) {
            $prhi += (float)$pt1[$ptg1];
        } elseif ($pt1['class'] == $pu) {
            $prhi += (float)$pt1[$ptg1];
        } elseif ($pt1['id_region'] == $pu) {
            $prhi += (float)$pt1[$ptg1];
            // } elseif ($pt1['id_area'] == $pu) {
            //     $prhi += (float)$pt1[$ptg1];
        } elseif ($pt1['mill'] == $pu) {
            $prhi += (float)$pt1[$ptg1];
        }

        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}

function get_sum_hi_mill_thn_periode($tbl, $pu, $thn, $bln, $tgl)
{
    $prhi = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $pt1) {
        if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU') && $pt1['tahun'] == $thn && $pt1['periode'] == $bln) {
            $prhi += (float)$pt1[$tgl];
        } elseif ($pt1['id_lokasi'] == $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln) {
            $prhi += (float)$pt1[$tgl];
        } elseif ($pt1['class'] == $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln) {
            $prhi += (float)$pt1[$tgl];
        } elseif ($pt1['id_region'] == $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln) {
            $prhi += (float)$pt1[$tgl];
            // } elseif ($pt1['id_area'] == $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln) {
            //     $prhi += (float)$pt1[$tgl];
        } elseif ($pt1['mill'] ==  $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln) {
            $prhi += (float)$pt1[$tgl];
        }

        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}

function get_esum_hi_mill_avg($ptg1, $tbl, $pu)
{
    $prhi = 0;
    $n = 0;
    if (is_array($tbl)) {
        $long = count($tbl) - 1;
    } elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
        $long = $tbl->num_rows - 1;
    } else {
        $long = 0;
    }
    foreach ($tbl as $kk => $pt1) {
        $value = (float)$pt1[$ptg1];
        if ($value > 0) {
            if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
                $prhi += $value;
                $n++;
            } elseif ($pt1['id_lokasi'] == $pu) {
                $prhi += $value;
                $n++;
            } elseif ($pt1['class'] == $pu) {
                $prhi += $value;
                $n++;
            } elseif ($pt1['id_region'] == $pu) {
                $prhi += $value;
                $n++;
                // } elseif ($pt1['id_area'] == $pu) {
                //     $prhi += $value;
                //     $n++;
            } elseif ($pt1['mill'] == $pu) {
                $prhi += $value;
                $n++;
            }
        }
        if ($kk === $long) {
            $hi = pembagian($prhi, $n);
        }
    }
    return $hi;
}

function get_sum_value_mill_var($var, $tbl, $pu)
{
    if (is_array($tbl)) {
        $long = count($tbl) - 1;
    } elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
        $long = $tbl->num_rows - 1;
    } else {
        $long = 0;
    }
    $prhi = 0;

    foreach ($tbl as $kk => $pt1) {
        if ($pt1['mill'] == strtoupper($pu)) {
            $prhi += (float)$pt1[$var];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}


function get_esum_bgt_mill($tbl, $pu)
{
    $prhi = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $pt1) {
        if ($pt1['mill'] == strtoupper($pu)) {
            $prhi += (float)$pt1['budget'];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}
function get_sum_bgt_mill_avarage($tbl, $pu)
{
    $prhi = 0;
    $x = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $pt1) {
        $budget = (float)$pt1['budget'];
        if ($budget > 0) {
            if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
                $prhi += $budget;
                $x++;
            } elseif ($pt1['id_lokasi'] == $pu) {
                $prhi += $budget;
                $x++;
            } elseif ($pt1['class'] == $pu) {
                $prhi += $budget;
                $x++;
            } elseif ($pt1['id_region'] == $pu) {
                $prhi += $budget;
                $x++;
            } elseif ($pt1['mill'] ==  $pu) {
                $prhi += $budget;
                $x++;
            }
        }

        if ($kk === $long) {
            $hi = pembagian($prhi, $x);
        }
    }
    return $hi;
}

function get_sum_bgt_mill($tbl, $pu)
{
    if (is_array($tbl)) {
        $long = count($tbl) - 1;
    } elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
        $long = $tbl->num_rows - 1;
    } else {
        $long = 0;
    }
    $prhi = 0;
    foreach ($tbl as $kk => $pt1) {
        if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
            $prhi += (float)$pt1['budget'];
        } elseif ($pt1['id_lokasi'] == $pu) {
            $prhi += (float)$pt1['budget'];
        } elseif ($pt1['class'] == $pu) {
            $prhi += (float)$pt1['budget'];
        } elseif ($pt1['id_region'] == $pu) {
            $prhi += (float)$pt1['budget'];
            // } elseif ($pt1['id_area'] == $pu) {
            //     $prhi += (float)$pt1['budget'];
        } elseif (substr($pt1['estate'], 0, 4) == $pu) {
            $prhi += (float)$pt1['budget'];
        } elseif ($pt1['mill'] ==  $pu) {
            $prhi += (float)$pt1['budget'];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}


function get_hi_mill($ptg1, $tbl, $mill)
{
    $prhi = 0;
    if (is_array($tbl)) {
        $long = count($tbl) - 1;
    } elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
        $long = $tbl->num_rows - 1;
    } else {
        $long = 0;
    }
    foreach ($tbl as $kk => $pt1) {
        if (strtoupper($pt1['mill']) == strtoupper($mill)) {
            $prhi += (float)$pt1[$ptg1];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}

function get_hi_mill_id($tbl, $pu, $thn, $bln, $id_detail, $tgl)
{
    $prhi = 0;
    if (is_array($tbl)) {
        $long = count($tbl) - 1;
    } elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
        $long = $tbl->num_rows - 1;
    } else {
        $long = 0;
    }
    foreach ($tbl as $kk => $pt1) {
        if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU') && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            $prhi += (float)$pt1[$tgl];
        } elseif ($pt1['id_lokasi'] == $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            $prhi += (float)$pt1[$tgl];
        } elseif ($pt1['class'] == $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            $prhi += (float)$pt1[$tgl];
        } elseif ($pt1['id_region'] == $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            $prhi += (float)$pt1[$tgl];
            // } elseif ($pt1['id_area'] == $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            //     $prhi += (float)$pt1[$tgl];
        } elseif ($pt1['mill'] ==  $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            $prhi += (float)$pt1[$tgl];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}
function get_hi_mill_id_2($tbl, $id_detail, $mill, $tgl)
{
    $prhi = 0;
    if (is_array($tbl)) {
        $long = count($tbl) - 1;
    } elseif (is_object($tbl) && property_exists($tbl, 'num_rows')) {
        $long = $tbl->num_rows - 1;
    } else {
        $long = 0;
    }
    foreach ($tbl as $kk => $pt1) {
        if ($pt1['mill'] ==  $mill && $pt1['id_detail'] == $id_detail) {
            $prhi += (float)$pt1[$tgl];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}
// TRAKSI

function get_hi_traksi($var, $tbl, $region)
{
    $hasil = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($region == 'BGA' && substr($l['id_lokasi'], 0, 3) === 'RAY') {
            $hasil += (float)$l[$var];
        } elseif ($l['id_lokasi'] == $region) {
            $hasil += (float)$l[$var];
        } elseif ($l['class'] == $region) {
            $hasil += (float)$l[$var];
        } elseif ($l['traksi'] == $region) {
            $hasil += (float)$l[$var];
        }
        if ($kk === $long) {
            $hi = $hasil;
        }
    }
    return $hi;
}

function get_sdhi_traksi($w0, $tbl, $region)
{
    $hasil = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($w0 == '01') {
            $tg = (float)$l['tgl1'];
        } elseif ($w0 == '02') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'];
        } elseif ($w0 == '03') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'];
        } elseif ($w0 == '04') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'];
        } elseif ($w0 == '05') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'];
        } elseif ($w0 == '06') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'];
        } elseif ($w0 == '07') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'];
        } elseif ($w0 == '08') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'];
        } elseif ($w0 == '09') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'];
        } elseif ($w0 == '10') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'];
        } elseif ($w0 == '11') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'];
        } elseif ($w0 == '12') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'];
        } elseif ($w0 == '13') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'];
        } elseif ($w0 == '14') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'];
        } elseif ($w0 == '15') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'];
        } elseif ($w0 == '16') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'];
        } elseif ($w0 == '17') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'];
        } elseif ($w0 == '18') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'];
        } elseif ($w0 == '19') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'];
        } elseif ($w0 == '20') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'];
        } elseif ($w0 == '21') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'];
        } elseif ($w0 == '22') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'];
        } elseif ($w0 == '23') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'];
        } elseif ($w0 == '24') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'];
        } elseif ($w0 == '25') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'];
        } elseif ($w0 == '26') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'];
        } elseif ($w0 == '27') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'] + (float)$l['tgl27'];
        } elseif ($w0 == '28') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'] + (float)$l['tgl27'] + (float)$l['tgl28'];
        } elseif ($w0 == '29') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'] + (float)$l['tgl27'] + (float)$l['tgl28'] + (float)$l['tgl29'];
        } elseif ($w0 == '30') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'] + (float)$l['tgl27'] + (float)$l['tgl28'] + (float)$l['tgl29'] + (float)$l['tgl30'];
        } elseif ($w0 == '31') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'] + (float)$l['tgl27'] + (float)$l['tgl28'] + (float)$l['tgl29'] + (float)$l['tgl30'] + (float)$l['tgl31'];
        }
        if ($region == 'BGA' && substr($l['id_lokasi'], 0, 3) === 'RAY') {
            $hasil += $tg;
        } elseif ($l['id_lokasi'] == $region) {
            $hasil += $tg;
        } elseif ($l['class'] == $region) {
            $hasil += $tg;
        } elseif ($l['traksi'] == $region) {
            $hasil += $tg;
        }

        if ($kk === $long) {
            $sdhi = $hasil;
        }
    }
    return $sdhi;
}

function get_count_traksi($tbl, $region)
{
    $hasil = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $key => $l) {
        if ($region == 'BGA' && substr($l['id_lokasi'], 0, 3) == 'RAY') {
            $hasil++;
        } elseif ($l['id_lokasi'] == $region) {
            $hasil++;
        } elseif ($l['class'] == $region) {
            $hasil++;
        } elseif ($l['traksi'] == $region) {
            $hasil++;
        }
        if ($key === $long) {
            $hi = $hasil;
        }
    }
    return $hi;
}

function get_count_traksi_sdhi($tbl, $region)
{
    $hasil = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $key => $l) {
        if ($region == 'BGA' && substr($l['id_lokasi'], 0, 3) == 'RAY') {
            $hasil += $l['jumlah'];
        } elseif ($l['id_lokasi'] == $region) {
            $hasil += $l['jumlah'];
        } elseif ($l['class'] == $region) {
            $hasil += $l['jumlah'];
        } elseif ($l['traksi'] == $region) {
            $hasil += $l['jumlah'];
        }
        if ($key === $long) {
            $sdhi = $hasil;
        }
    }
    return $sdhi;
}

function get_produksi_traksi($ptg1, $tbl, $unit)
{

    $hasil = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $key => $l) {
        if ($unit == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $hasil += (float)$l[$ptg1];
        } elseif ($l['id_lokasi'] == $unit) {
            $hasil += (float)$l[$ptg1];
        } elseif ($l['id_area'] == $unit) {
            $hasil += (float)$l[$ptg1];
        }
        if ($key === $long) {
            $hi = $hasil;
        }

        if ($key === $long) {
            $x = $hasil;
        }
    }
    return $hi;
}

function get_produksi_traksi_sdhi($w0, $tbl, $unit)
{
    $hasil = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($w0 == '01') {
            $tg = (float)$l['tgl1'];
        } elseif ($w0 == '02') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'];
        } elseif ($w0 == '03') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'];
        } elseif ($w0 == '04') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'];
        } elseif ($w0 == '05') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'];
        } elseif ($w0 == '06') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'];
        } elseif ($w0 == '07') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'];
        } elseif ($w0 == '08') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'];
        } elseif ($w0 == '09') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'];
        } elseif ($w0 == '10') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'];
        } elseif ($w0 == '11') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'];
        } elseif ($w0 == '12') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'];
        } elseif ($w0 == '13') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'];
        } elseif ($w0 == '14') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'];
        } elseif ($w0 == '15') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'];
        } elseif ($w0 == '16') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'];
        } elseif ($w0 == '17') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'];
        } elseif ($w0 == '18') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'];
        } elseif ($w0 == '19') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'];
        } elseif ($w0 == '20') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'];
        } elseif ($w0 == '21') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'];
        } elseif ($w0 == '22') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'];
        } elseif ($w0 == '23') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'];
        } elseif ($w0 == '24') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'];
        } elseif ($w0 == '25') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'];
        } elseif ($w0 == '26') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'];
        } elseif ($w0 == '27') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'] + (float)$l['tgl27'];
        } elseif ($w0 == '28') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'] + (float)$l['tgl27'] + (float)$l['tgl28'];
        } elseif ($w0 == '29') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'] + (float)$l['tgl27'] + (float)$l['tgl28'] + (float)$l['tgl29'];
        } elseif ($w0 == '30') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'] + (float)$l['tgl27'] + (float)$l['tgl28'] + (float)$l['tgl29'] + (float)$l['tgl30'];
        } elseif ($w0 == '31') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'] + (float)$l['tgl27'] + (float)$l['tgl28'] + (float)$l['tgl29'] + (float)$l['tgl30'] + (float)$l['tgl31'];
        }
        if ($unit == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $hasil += $tg;
        } elseif ($l['id_lokasi'] == $unit) {
            $hasil += $tg;
        } elseif ($l['id_area'] == $unit) {
            $hasil += $tg;
        }
        if ($kk === $long) {
            $sdhi = $hasil;
        }
    }
    return $sdhi;
}

function get_standar_traksi($tbl, $region)
{
    $ton_unit = 0;
    $ton_rit = 0;
    $km_rit = 0;
    $length = 0;
    $previousTraksi = [];
    $long = $tbl->num_rows - 1;

    foreach ($tbl as $key => $l) {
        if ($region == 'BGA' && substr($l['id_lokasi'], 0, 3) == 'RAY') {
            if ($l['ket'] == 'ton/unit/hari') {
                $ton_unit += $l['nilai'];
            } elseif ($l['ket'] == 'ton/rit') {
                $ton_rit += $l['nilai'];
            } elseif ($l['ket'] == 'km/rit') {
                $km_rit += $l['nilai'];
            }
            if (!in_array($l['traksi'], $previousTraksi)) {
                $length++;
                $previousTraksi[] = $l['traksi'];
            }
        } elseif ($l['id_lokasi'] == $region) {
            if ($l['ket'] == 'ton/unit/hari') {
                $ton_unit += $l['nilai'];
            } elseif ($l['ket'] == 'ton/rit') {
                $ton_rit += $l['nilai'];
            } elseif ($l['ket'] == 'km/rit') {
                $km_rit += $l['nilai'];
            }
            if (!in_array($l['traksi'], $previousTraksi)) {
                $length++;
                $previousTraksi[] = $l['traksi'];
            }
        } elseif ($l['class'] == $region) {
            if ($l['ket'] == 'ton/unit/hari') {
                $ton_unit += $l['nilai'];
            } elseif ($l['ket'] == 'ton/rit') {
                $ton_rit += $l['nilai'];
            } elseif ($l['ket'] == 'km/rit') {
                $km_rit += $l['nilai'];
            }
            if (!in_array($l['traksi'], $previousTraksi)) {
                $length++;
                $previousTraksi[] = $l['traksi'];
            }
        } elseif ($l['traksi'] == $region) {
            if ($l['ket'] == 'ton/unit/hari') {
                $ton_unit += $l['nilai'];
            } elseif ($l['ket'] == 'ton/rit') {
                $ton_rit += $l['nilai'];
            } elseif ($l['ket'] == 'km/rit') {
                $km_rit += $l['nilai'];
            }
            if (!in_array($l['traksi'], $previousTraksi)) {
                $length++;
                $previousTraksi[] = $l['traksi'];
            }
        }

        if ($key === $long) {
            if ($region == 'BGA' || $region == 'RAYON 1' || $region == 'RAYON 2' || $region == 'RAYON 3') {
                $tonUnit = pembagian($ton_unit, $length);
                $tonRit = pembagian($ton_rit, $length);
                $kmRit = pembagian($km_rit, $length);
            } else {
                $tonUnit = $ton_unit;
                $tonRit = $ton_rit;
                $kmRit = $km_rit;
            }
            $hasil = ['ton_unit' => $tonUnit, 'ton_rit' => $tonRit, 'km_rit' => $kmRit];
        }
    }

    return $hasil;
}

function get_rit_traksi($tbl, $region)
{
    $rit = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($region == 'BGA' && substr($l['id_lokasi'], 0, 3) == 'RAY') {
            $rit++;
        } elseif ($l['id_lokasi'] == $region) {
            $rit++;
        } elseif ($l['class'] == $region) {
            $rit++;
        } elseif ($l['traksi'] == $region) {
            $rit++;
        }
        if ($kk === $long) {
            $hasil = $rit;
        }
    }
    return $hasil;
}

function get_count_alat_berat($tbl, $kode, $unit)
{
    $hasil = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $key => $l) {
        if ($unit == 'ALL UNIT') {
            $hasil++;
        } elseif ($unit != 'ALL UNIT' && $kode == substr($l['no_io'], 4, 2)) {
            $hasil++;
        }
        if ($key === $long) {
            $hi = $hasil;
        }
    }
    return $hi;
}

function get_hi_alat_berat($var, $tbl, $kode, $unit)
{
    $hasil = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($unit == 'ALL UNIT') {
            $hasil += (float)$l[$var];
        } elseif ($unit != 'ALL UNIT' && $kode == substr($l['no_io'], 4, 2)) {
            $hasil += (float)$l[$var];
        }
        if ($kk === $long) {
            $hi = $hasil;
        }
    }
    return $hi;
}

function get_count_alat_berat_sdhi($tbl, $kode, $unit)
{
    $hasil = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $key => $l) {
        if ($unit == 'ALL UNIT') {
            $hasil += $l['jumlah'];
        } elseif ($unit != 'ALL UNIT' && $kode == substr($l['no_io'], 4, 2)) {
            $hasil += $l['jumlah'];
        }
        if ($key === $long) {
            $sdhi = $hasil;
        }
    }
    return $sdhi;
}
function get_populasi_alat_berat($tbl, $unit)
{
    $hasil = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $key => $l) {
        if ($unit == 'ALL UNIT') {
            $hasil++;
        } elseif ($unit == strtoupper($l['jenis_unit'])) {
            $hasil++;
        } elseif ($unit == 'BACKHOE LOADER' && strtoupper($l['jenis_unit']) == 'BAKCHOE LOADER') {
            $hasil++;
        } elseif (substr($unit, 0, 3) == strtoupper($l['jenis_unit'])) {
            $hasil++;
        }
        if ($key === $long) {
            $hi = $hasil;
        }
    }
    return $hi;
}


// UNIT

function get_bi_unit4($bln, $tbl, $pu)
{
    $bi_bl = 0;
    $j = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            if ($l[$bln] > 0) {
                $bi_bl += (float)$l[$bln];
                $j++;
            }
        } elseif ($l['id_lokasi'] == $pu) {
            if ($l[$bln] > 0) {
                $bi_bl += (float)$l[$bln];
                $j++;
            }
        } elseif ($l['class'] == $pu) {
            if ($l[$bln] > 0) {
                $bi_bl += (float)$l[$bln];
                $j++;
            }
        } elseif ($l['id_region'] == $pu) {
            if ($l[$bln] > 0) {
                $bi_bl += (float)$l[$bln];
                $j++;
            }
        } elseif ($l['id_area'] == $pu) {
            if ($l[$bln] > 0) {
                $bi_bl += (float)$l[$bln];
                $j++;
            }
        } elseif (substr($l['unit'], 0, 4) == $pu) {
            if ($l[$bln] > 0) {
                $bi_bl += (float)$l[$bln];
                $j++;
            }
        } elseif ($l['unit'] == $pu) {
            if ($l[$bln] > 0) {
                $bi_bl += (float)$l[$bln];
                $j++;
            }
        }
        if ($kk === $long) {
            if ($bi_bl != 0 || $j != 0) {
                $bi = $bi_bl / $j;
            }
        }
    }
    return $bi;
}

function get_tgpn_oss($tbl, $pu, $var)
{
    $bl = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
        if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
            $bl += (float)$pt1[$var];
        } elseif ($pt1['id_lokasi'] == $pu) {
            $bl += (float)$pt1[$var];
        } elseif ($pt1['class'] == $pu) {
            $bl += (float)$pt1[$var];
        } elseif ($pt1['id_region'] == $pu) {
            $bl += (float)$pt1[$var];
            // } elseif ($pt1['id_area'] == $pu) {
            //     $bl += (float)$pt1[$var];
        } elseif (substr($pt1['divisi'], 0, 4) == $pu) {
            $bl += (float)$pt1[$var];
        } elseif ($pt1['divisi'] == $pu) {
            $bl += (float)$pt1[$var];
        }
        if ($b == $a) {
            $hasil_bl = $bl;
        }
    }

    return $hasil_bl;
}
function get_tgpn_oss2($tbl, $tgl, $pu, $var)
{
    $bl = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
        if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU') && $pt1['tanggal_transaksi'] == $tgl) {
            $bl += (float)$pt1[$var];
        } elseif ($pt1['id_lokasi'] == $pu && $pt1['tanggal_transaksi'] == $tgl) {
            $bl += (float)$pt1[$var];
        } elseif ($pt1['class'] == $pu && $pt1['tanggal_transaksi'] == $tgl) {
            $bl += (float)$pt1[$var];
        } elseif ($pt1['id_region'] == $pu && $pt1['tanggal_transaksi'] == $tgl) {
            $bl += (float)$pt1[$var];
            // } elseif ($pt1['id_area'] == $pu) {
            //     $bl += (float)$pt1[$var];
        } elseif (substr($pt1['divisi'], 0, 4) == $pu && $pt1['tanggal_transaksi'] == $tgl) {
            $bl += (float)$pt1[$var];
        } elseif ($pt1['divisi'] == $pu && $pt1['tanggal_transaksi'] == $tgl) {
            $bl += (float)$pt1[$var];
        }
        if ($b == $a) {
            $hasil_bl = $bl;
        }
    }

    return $hasil_bl;
}

function get_tgpn_oss_avg($tbl, $tgl, $pu, $var)
{
    $hi = 0;
    $a = $tbl->num_rows - 1;
    $n = 0;
    foreach ($tbl as $b => $pt1) {
        $value = (float)$pt1[$var];
        if ($value > 0) {
            if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU') && $pt1['tanggal_transaksi'] == $tgl) {
                $hi += $value;
                $n++;
            } elseif ($pt1['id_lokasi'] == $pu && $pt1['tanggal_transaksi'] == $tgl) {
                $hi += $value;
                $n++;
            } elseif ($pt1['class'] == $pu && $pt1['tanggal_transaksi'] == $tgl) {
                $hi += $value;
                $n++;
            } elseif ($pt1['id_region'] == $pu && $pt1['tanggal_transaksi'] == $tgl) {
                $hi += $value;
                $n++;
                // } elseif ($pt1['id_area'] == $pu) {
                //    $hi += $value;
                $n++;
            } elseif (substr($pt1['divisi'], 0, 4) == $pu && $pt1['tanggal_transaksi'] == $tgl) {
                $hi += $value;
                $n++;
            } elseif ($pt1['divisi'] == $pu && $pt1['tanggal_transaksi'] == $tgl) {
                $hi += $value;
                $n++;
            }
        }

        if ($b == $a) {
            $hasil_bl = pembagian($hi, $n);
        }
    }

    return $hasil_bl;
}

// function get_tgpn_bln_oss($thn, $bln, $tgl, $tbl, $pu)
// {
//     $n = 0;
//     $hasil_bl = 0;
//     $n = 0;  // Track how many days have hasil_bl > 0

//     for ($ns = 1; $ns <= $tgl; $ns++) {
//         $x = $ns < 10 ? '0' . $ns : $ns;
//         $y = $bln < 10 ? '0' . $bln : $bln;
//         $tgl_hi = $thn . '-' . $y . '-' . $x;
//         $bl = 0;
//         $a = $tbl->num_rows - 1;

//         foreach ($tbl as $b => $pt1) {
//             if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU') && $pt1['tanggal_transaksi'] == $tgl_hi) {
//                 $bl += (float)$pt1['luas_panen_normal'];
//             } elseif ($pt1['id_lokasi'] == $pu && $pt1['tanggal_transaksi'] == $tgl_hi) {
//                 $bl += (float)$pt1['luas_panen_normal'];
//             } elseif ($pt1['class'] == $pu) {
//                 $bl += (float)$pt1['luas_panen_normal'];
//             } elseif ($pt1['id_region'] == $pu && $pt1['tanggal_transaksi'] == $tgl_hi) {
//                 $bl += (float)$pt1['luas_panen_normal'];
//             } elseif (substr($pt1['divisi'], 0, 4) == $pu && $pt1['tanggal_transaksi'] == $tgl_hi) {
//                 $bl += (float)$pt1['luas_panen_normal'];
//             } elseif ($pt1['divisi'] == $pu && $pt1['tanggal_transaksi'] == $tgl_hi) {
//                 $bl += (float)$pt1['luas_panen_normal'];
//             }

//             if ($b == $a) {
//                 $hasil_bl += $bl;
//                 if ($bl > 0) {
//                     $n++;
//                 }
//             }
//         }
//         $hasil = pembagian($hasil_bl, $n);
//     }
//     return $hasil;
// }
function get_tgpn_bln_oss($thn, $bln, $tgl, $tbl, $pu)
{
    if (!is_iterable($tbl)) return 0;

    $hasil_total = 0;
    $hari_aktif = 0;

    // Format bulan target (contoh: '2025-07')
    $bulan_target = sprintf('%04d-%02d', $thn, $bln);

    // Loop sekali saja untuk semua data
    $per_tanggal = []; // kumpulkan per tanggal

    foreach ($tbl as $row) {
        // Pastikan tanggal valid dan sesuai bulan
        $tgl_row = $row['tanggal_transaksi'] ?? '';
        if (strpos($tgl_row, $bulan_target) !== 0) continue;

        // Filter sesuai unit PU
        $isMatch = (
            ($pu == 'BGA' && in_array($row['id_lokasi'], ['KALTENG', 'KALBAR', 'RIAU'])) ||
            $row['id_lokasi'] == $pu ||
            $row['class'] == $pu ||
            $row['id_region'] == $pu ||
            substr($row['divisi'], 0, 4) == $pu ||
            $row['divisi'] == $pu
        );

        if (!$isMatch) continue;

        // Tambahkan ke tanggal terkait
        $val = (float)($row['luas_panen_normal'] ?? 0);
        if (!isset($per_tanggal[$tgl_row])) {
            $per_tanggal[$tgl_row] = 0;
        }
        $per_tanggal[$tgl_row] += $val;
    }

    // Hitung total dan jumlah hari aktif
    foreach ($per_tanggal as $total_per_hari) {
        $hasil_total += $total_per_hari;
        if ($total_per_hari > 0) {
            $hari_aktif++;
        }
    }

    // Rata-rata luas panen harian (hindari pembagian 0)
    $hasil = pembagian($hasil_total, $hari_aktif);
    return $hasil;
}

function get_esum_hi_avg_mutubuah($ptg1, $tbl_mtb, $tbl_produksi, $pu)
{
    $hasil = 0;
    $hasil_kali = 0;
    $total_mtb_kg = 0;
    $long = $tbl_produksi->num_rows - 1;

    // 🔹 Buat peta estate → nilai (biar gak looping 2x)
    $map_mtb = [];
    foreach ($tbl_mtb as $m) {
        $map_mtb[$m['estate']] = (float)$m[$ptg1];
    }

    foreach ($tbl_produksi as $kk => $l) {
        $estate = $l['estate'];
        $hi_mtb = isset($map_mtb[$estate]) ? (float)$map_mtb[$estate] : 0;
        $mtb_kg = (float)$l[$ptg1];
        $include = false;

        // 🔹 Cek kondisi sesuai PU (dipadatkan jadi 1 blok)
        if ($pu == 'BGA' && in_array($l['id_lokasi'], ['KALTENG', 'KALBAR', 'RIAU'])) {
            $include = true;
        } elseif ($l['id_lokasi'] == $pu) {
            $include = true;
        } elseif ($l['class'] == $pu) {
            $include = true;
        } elseif ($l['id_region'] == $pu) {
            $include = true;
        } elseif (substr($estate, 0, 4) == $pu) {
            $include = true;
        } elseif ($estate == $pu) {
            // estate level, langsung ambil total hi
            $hasil = $hi_mtb;
            continue;
        }

        // 🔹 Jika masuk kondisi dan ada data valid, hitung hasil kali & rata-rata
        if ($include && $hi_mtb > 0) {
            $total_mtb_kg += $mtb_kg;
            $hasil_kali += $mtb_kg * $hi_mtb;
            if ($total_mtb_kg > 0) {
                $hasil = pembagian($hasil_kali, $total_mtb_kg);
            }
        }

        // 🔹 Simpan hasil terakhir di iterasi terakhir
        if ($kk === $long) {
            $hasil = isset($hasil) ? $hasil : 0;
        }
    }

    return $hasil;
}


function get_esum_sdhi_avg_mutubuah($w0, $tbl_mtb, $tbl_produksi, $pu)
{
    // AKUMULATOR (sama seperti asli)
    $data = array();           // dipertahankan selama seluruh loop (sesuai asli)
    $rata1 = array();          // untuk cabang estate == $pu (juga akumulatif seperti asli)
    $mtb_kg = 0;
    $total_mtb_kg = 0;
    $hasil_kali = 0;
    $hasil = 0;

    // Ambil key terakhir dari $tbl_mtb agar kita bisa meniru data[$k] saat k===leng
    $tbl_mtb_keys = array_keys($tbl_mtb);
    $last_mtb_key = count($tbl_mtb_keys) ? $tbl_mtb_keys[count($tbl_mtb_keys) - 1] : null;

    // 1) Precompute: sum per estate untuk setiap tgl1..tgl$w0
    $map_hi_sum_by_estate = []; // map[estate]['tgl1'] = sum
    foreach ($tbl_mtb as $m) {
        $estate = $m['estate'];
        if (!isset($map_hi_sum_by_estate[$estate])) $map_hi_sum_by_estate[$estate] = [];
        for ($ns = 1; $ns <= $w0; $ns++) {
            $tgl = 'tgl' . $ns;
            $val = isset($m[$tgl]) ? (float)$m[$tgl] : 0.0;
            if (!isset($map_hi_sum_by_estate[$estate][$tgl])) $map_hi_sum_by_estate[$estate][$tgl] = 0.0;
            $map_hi_sum_by_estate[$estate][$tgl] += $val;
        }
    }

    // helper untuk mengambil hi_mtb (sum precomputed)
    $get_hi_sum = function ($estate, $tgl) use ($map_hi_sum_by_estate) {
        return isset($map_hi_sum_by_estate[$estate][$tgl]) ? (float)$map_hi_sum_by_estate[$estate][$tgl] : 0.0;
    };

    $long = $tbl_produksi->num_rows - 1;
    foreach ($tbl_produksi as $kk => $l) {
        $estate_l = $l['estate'];

        // cek kondisi include sesuai logika asli
        $include = false;
        if ($pu == 'BGA' && in_array($l['id_lokasi'], ['KALTENG', 'KALBAR', 'RIAU'])) {
            $include = true;
        } elseif ($l['id_lokasi'] == $pu) {
            $include = true;
        } elseif ($l['class'] == $pu) {
            $include = true;
        } elseif ($l['id_region'] == $pu) {
            $include = true;
        } elseif (substr($estate_l, 0, 4) == $pu) {
            $include = true;
        }

        // CABANG khusus: jika estate baris produksi sama dengan $pu
        if ($estate_l == $pu) {
            // sesuai asli: untuk setiap m yang estate==l['estate'], loop ns dan push ke rata1 (tidak di-reset)
            foreach ($tbl_mtb as $m) {
                if ($m['estate'] == $estate_l) {
                    for ($ns = 1; $ns <= $w0; $ns++) {
                        $tgl = 'tgl' . $ns;
                        $hi = isset($m[$tgl]) ? (float)$m[$tgl] : 0.0;
                        if ($hi > 0) {
                            $rata1[] = ['rpns' => $hi];
                        }
                    }
                }
            }

            $jml_rpns = count($rata1);
            $sum_rpns = $jml_rpns ? array_sum(array_column($rata1, 'rpns')) : 0;
            $shi = ($jml_rpns > 0) ? ($sum_rpns / $jml_rpns) : 0;
            $hasil_akhir = $shi;
        }
        // CABANG lain: include true (BGA lokasi, id_lokasi==pu, class==pu, id_region==pu, substr estate)
        elseif ($include) {
            // Per tanggal ns 1..w0: ambil hi_mtb dari precomputed, jika >0 lakukan akumulasi
            for ($ns = 1; $ns <= $w0; $ns++) {
                $tgl = 'tgl' . $ns;
                $hi_mtb = $get_hi_sum($estate_l, $tgl);
                if ($hi_mtb > 0) {
                    $mtb_kg = isset($l[$tgl]) ? (float)$l[$tgl] : 0.0;
                    $total_mtb_kg += $mtb_kg;
                    $hasil_kali += $mtb_kg * $hi_mtb;
                    // panggil pembagian persis seperti asli
                    $jlmh = pembagian($hasil_kali, $total_mtb_kg);
                    // meniru penulisan ke $data[$k] saat k===leng pada kode asli:
                    // original hanya menulis pada kondisi k===leng (index terakhir), jadi kita pakai last_mtb_key
                    if ($last_mtb_key !== null) {
                        $data[$last_mtb_key] = ['rpns' => $jlmh];
                    } else {
                        // fallback: push ke data jika tidak ada key
                        $data[] = ['rpns' => $jlmh];
                    }
                }
            }

            $jml_rpns = count($data);
            $sum_rpns = $jml_rpns ? array_sum(array_column($data, 'rpns')) : 0;
            $shi = ($jml_rpns > 0) ? ($sum_rpns / $jml_rpns) : 0;
            $hasil_akhir = $shi;
        } else {
            // tidak memenuhi kondisi manapun -> sesuai asli hasil_akhir default 0
            $hasil_akhir = 0;
        }

        // simpan hasil akhir pada iterasi terakhir (sama seperti kode asli)
        if ($kk === $long) {
            $hasil = $hasil_akhir;
        }
    }

    return $hasil;
}


function get_esum_sdhi_sdbi_avg_mutubuah($w0, $tbl_mtb, $tbl_produksi, $pu, $bln1, $tbl_bln)
{
    // PRODUKSI
    $data = array();
    $mtb_kg = 0;
    $total_mtb_kg = 0;
    $hasil_kali = 0;

    $long = $tbl_produksi->num_rows - 1;
    foreach ($tbl_produksi as $kk => $l) {
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $shi = 0;
            for ($ns = 1; $ns <= $w0; $ns++) {
                $tgl = 'tgl' . $ns;
                $hi = 0;
                $leng = $tbl_mtb->num_rows - 1;
                foreach ($tbl_mtb as $k => $m) {
                    if ($l['estate'] == $m['estate']) {
                        $hi += (float)$m[$tgl];
                    }
                    if ($k === $leng) {
                        $hi_mtb = $hi;
                        if ($hi_mtb > 0) {
                            $mtb_kg = (float)$l[$tgl];
                            $total_mtb_kg += $mtb_kg;
                            $hasil_kali += $mtb_kg * $hi_mtb;
                            $jlmh = pembagian($hasil_kali, $total_mtb_kg);
                            $data[$k] = ['rpns' => $jlmh];
                        }
                    }
                }
            }
            $jml_rpns = count($data);
            $sum_rpns = array_sum(array_column($data, 'rpns'));
            $shi = ($jml_rpns > 0) ? ($sum_rpns / $jml_rpns) : 0;
            $hasil_akhir =  $shi;
        } elseif ($l['id_lokasi'] == $pu) {
            $shi = 0;
            for ($ns = 1; $ns <= $w0; $ns++) {
                $tgl = 'tgl' . $ns;
                $hi = 0;
                $leng = $tbl_mtb->num_rows - 1;
                foreach ($tbl_mtb as $k => $m) {
                    if ($l['estate'] == $m['estate']) {
                        $hi += (float)$m[$tgl];
                    }
                    if ($k === $leng) {
                        $hi_mtb = $hi;
                        if ($hi_mtb > 0) {
                            $mtb_kg = (float)$l[$tgl];
                            $total_mtb_kg += $mtb_kg;
                            $hasil_kali += $mtb_kg * $hi_mtb;
                            $jlmh = pembagian($hasil_kali, $total_mtb_kg);
                            $data[$k] = ['rpns' => $jlmh];
                        }
                    }
                }
            }
            $jml_rpns = count($data);
            $sum_rpns = array_sum(array_column($data, 'rpns'));
            $shi = ($jml_rpns > 0) ? ($sum_rpns / $jml_rpns) : 0;
            $hasil_akhir =  $shi;
        } elseif ($l['class'] == $pu) {
            $shi = 0;
            for ($ns = 1; $ns <= $w0; $ns++) {
                $tgl = 'tgl' . $ns;
                $hi = 0;
                $leng = $tbl_mtb->num_rows - 1;
                foreach ($tbl_mtb as $k => $m) {
                    if ($l['estate'] == $m['estate']) {
                        $hi += (float)$m[$tgl];
                    }
                    if ($k === $leng) {
                        $hi_mtb = $hi;
                        if ($hi_mtb > 0) {
                            $mtb_kg = (float)$l[$tgl];
                            $total_mtb_kg += $mtb_kg;
                            $hasil_kali += $mtb_kg * $hi_mtb;
                            $jlmh = pembagian($hasil_kali, $total_mtb_kg);
                            $data[$k] = ['rpns' => $jlmh];
                        }
                    }
                }
            }
            $jml_rpns = count($data);
            $sum_rpns = array_sum(array_column($data, 'rpns'));
            $shi = ($jml_rpns > 0) ? ($sum_rpns / $jml_rpns) : 0;
            $hasil_akhir =  $shi;
        } elseif ($l['id_region'] == $pu) {
            $shi = 0;
            for ($ns = 1; $ns <= $w0; $ns++) {
                $tgl = 'tgl' . $ns;
                $hi = 0;
                $leng = $tbl_mtb->num_rows - 1;
                foreach ($tbl_mtb as $k => $m) {
                    if ($l['estate'] == $m['estate']) {
                        $hi += (float)$m[$tgl];
                    }
                    if ($k === $leng) {
                        $hi_mtb = $hi;
                        if ($hi_mtb > 0) {
                            $mtb_kg = (float)$l[$tgl];
                            $total_mtb_kg += $mtb_kg;
                            $hasil_kali += $mtb_kg * $hi_mtb;
                            $jlmh = pembagian($hasil_kali, $total_mtb_kg);
                            $data[$k] = ['rpns' => $jlmh];
                        }
                    }
                }
            }
            $jml_rpns = count($data);
            $sum_rpns = array_sum(array_column($data, 'rpns'));
            $shi = ($jml_rpns > 0) ? ($sum_rpns / $jml_rpns) : 0;
            $hasil_akhir =  $shi;
        } elseif (substr($l['estate'], 0, 4) == $pu) {
            $shi = 0;
            for ($ns = 1; $ns <= $w0; $ns++) {
                $tgl = 'tgl' . $ns;
                $hi = 0;
                $leng = $tbl_mtb->num_rows - 1;
                foreach ($tbl_mtb as $k => $m) {
                    if ($l['estate'] == $m['estate']) {
                        $hi += (float)$m[$tgl];
                    }
                    if ($k === $leng) {
                        $hi_mtb = $hi;
                        if ($hi_mtb > 0) {
                            $mtb_kg = (float)$l[$tgl];
                            $total_mtb_kg += $mtb_kg;
                            $hasil_kali += $mtb_kg * $hi_mtb;
                            $jlmh = pembagian($hasil_kali, $total_mtb_kg);
                            $data[$k] = ['rpns' => $jlmh];
                        }
                    }
                }
            }
            $jml_rpns = count($data);
            $sum_rpns = array_sum(array_column($data, 'rpns'));
            $shi = ($jml_rpns > 0) ? ($sum_rpns / $jml_rpns) : 0;
            $hasil_akhir =  $shi;
        } elseif ($l['estate'] == $pu) {
            $leng = $tbl_mtb->num_rows - 1;
            foreach ($tbl_mtb as $k => $m) {
                if ($l['estate'] == $m['estate']) {
                    for ($ns = 1; $ns <= $w0; $ns++) {
                        $tgl = 'tgl' . $ns;
                        $hi = $m[$tgl];
                        if ($hi > 0) {
                            $rata1[] = ['rpns' => $hi];
                        }
                    }
                }
            }


            $jml_rpns = count($rata1);
            $sum_rpns = array_sum(array_column($rata1, 'rpns'));
            $shi = ($jml_rpns > 0) ? ($sum_rpns / $jml_rpns) : 0;
            $hasil_akhir =  $shi;
        }

        if ($kk === $long) {
            $hasil = $hasil_akhir;
        }
    }


    $sb1 = array();
    if ($bln1 == 1) {
        $bln3 = 1;
    } else {
        $bln3 = $bln1 - 1;
    }
    for ($ns = 1; $ns <= $bln3; $ns++) {
        $bsbl = 'b' . $ns;

        $ds1 = 0;
        $ii = $tbl_bln->num_rows - 1;
        $n = 0;

        foreach ($tbl_bln as $jj => $ds) {
            $value = (float)$ds[$bsbl];
            if ($value > 0) {
                if ($pu == 'BGA' && $ds['estate'] > '') {
                    $ds1 += $value;
                    $n++;
                } elseif ($ds['id_lokasi'] == $pu) {
                    $ds1 += $value;
                    $n++;
                } elseif ($ds['class'] == $pu) {
                    $ds1 += $value;
                    $n++;
                } elseif ($ds['id_region'] == $pu) {
                    $ds1 += $value;
                    $n++;
                } elseif (substr($ds['estate'], 0, 4) == $pu) {
                    $ds1 += $value;
                    $n++;
                } elseif ($ds['estate'] == $pu) {
                    $ds1 += $value;
                    $n++;
                }
                if ($jj == $ii) {
                    $hasil = pembagian($ds1, $n);
                    $sb1[] = ['rpns' => $hasil];
                }
            }
        }
    }


    $jml_sb1 = count($sb1);
    $sum_sb1 = array_sum(array_column($sb1, 'rpns'));

    $jml_rata1 = count($rata1);
    $sum_rata1 = array_sum(array_column($rata1, 'rpns'));


    $sbi = ($jml_sb1 + $jml_rata1) > 0 ? ($sum_sb1 + $sum_rata1) / ($jml_sb1 + $jml_rata1) : 0;
    $data = ['shi' => $shi, 'sbi' => $sbi];


    return $data;
}
