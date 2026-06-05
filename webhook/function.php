<?php
function tgl_indo($date)
{
  date_default_timezone_set('Asia/Jakarta');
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
    case 7: {
        $hari = 'Minggu';
      }
      break;
    default: {
        $hari = 'UnKnown';
      }
      break;
  }
  $tanggalIndonesia = $hari . " | " . $tgl . " " . $bln . " " . $thn;
  return $tanggalIndonesia;
}

function get_estate($pu)
{
  include 'db.php';
  $tahun_sekarang = date('Y');
  $where = '';
  if ($pu == 'BGA') {
    $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate'  AND status = 'Y' ORDER BY id_region");
    $where = "a.nama_provinsi>''";
  } elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
    $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND nama_provinsi='$pu' AND kelompok='Estate'  AND status = 'Y'");
    $where = "a.nama_provinsi='$pu'";
  } elseif (substr($pu, 0, 3) == 'MDO') {
    $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND class='$pu' AND kelompok='Estate' ");
    $where = "a.class='$pu'";
  } elseif (substr($pu, 0, 3) == 'REG') {
    $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND nama_region='$pu' AND (kelompok='Estate' or kelompok='Divisi') AND status = 'Y'");
    $where = "a.nama_region='$pu'";
  } elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
    $db_unit = mysqli_query($conn_master, "SELECT* FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND LEFT(nama_unit, 4) = '$pu' AND (kelompok='Estate' or kelompok='Divisi') AND status = 'Y'");
    $where = "LEFT(nama_unit,4)='$pu'";
  }
  if ($db_unit->num_rows > 0) {
    $data_unit = order_unit($pu, $db_unit);
  }
  return ['data_region' => $data_unit, 'where' => $where];
}

function get_estate_produksi($pu)
{
  include 'db.php';
  $tahun_sekarang = date('Y');
  $where = '';
  if ($pu == 'BGA') {
    $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok='Estate'  AND status = 'Y' ORDER BY id_region");
    $where = "a.nama_provinsi>''";
  } elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
    $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND nama_provinsi='$pu' AND kelompok='Estate'  AND status = 'Y'");
    $where = "a.nama_provinsi='$pu'";
  } elseif (substr($pu, 0, 3) == 'MDO') {
    $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND class='$pu' AND kelompok='Estate' ");
    $where = "a.class='$pu'";
  } elseif (substr($pu, 0, 3) == 'REG') {
    $db_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND nama_region='$pu' AND (kelompok='Estate' or kelompok='Estate') AND status = 'Y'");
    $where = "a.nama_region='$pu'";
  } elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
    $db_unit = mysqli_query($conn_master, "SELECT* FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND LEFT(nama_unit, 4) = '$pu' AND (kelompok='Estate' or kelompok='Divisi') AND status = 'Y'");
    $where = "LEFT(nama_unit,4)='$pu'";
  }
  if ($db_unit->num_rows > 0) {
    $data_unit = order_unit_produksi($pu, $db_unit);
  }
  return ['data_region' => $data_unit, 'where' => $where];
}

function get_mill($pu)
{
  include 'db.php';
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


function bagi_kali_2v_100($a, $b)
{

  if ($a == 0 || $b == 0) {
    $hasil = 0;
  } else {
    $hasil = ($a / $b) * 100;
  }
  return $hasil;
}

function growth_lap_wa($a, $b)
{
  if ($a == 0 || $b == 0) {
    $growth =  0;
  } else {
    $growth = (($a - $b) / $b) * 100;
  }
  return $growth;
}

function hi($tgl, $tbl, $region)
{
  $prhi = 0;
  $a = $tbl->num_rows - 1;
  foreach ($tbl as $b => $l) {
    if ($region == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
      $prhi += (float)$l[$tgl];
    } elseif ($l['id_lokasi'] == $region) {
      $prhi += (float)$l[$tgl];
    } elseif ($l['class'] == $region) {
      $prhi += (float)$l[$tgl];
    } elseif ($l['id_region'] == $region) {
      $prhi += (float)$l[$tgl];
    } elseif (substr($l['estate'], 0, 4) == $region) {
      $prhi += (float)$l[$tgl];
    } elseif ($l['estate'] == $region) {
      $prhi += (float)$l[$tgl];
    }
    if ($a === $b) {
      $hasil = $prhi;
    }
  }
  return $hasil;
}

function sdhi($w0, $tbl, $region)
{
  $hasil_shi = 0;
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
    if ($region == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
      $hasil_shi += $tg;
    } elseif ($pt1['id_lokasi'] == $region) {
      $hasil_shi += $tg;
    } elseif ($pt1['class'] == $region) {
      $hasil_shi += $tg;
    } elseif ($pt1['id_region'] == $region) {
      $hasil_shi += $tg;
    } elseif (substr($pt1['estate'], 0, 4) == $region) {
      $hasil_shi += $tg;
    } elseif ($pt1['estate'] == $region) {
      $hasil_shi += $tg;
    }
    if ($b == $a) {
      $shi = $hasil_shi;
    }
  }
  return $shi;
}

function sdbi($bln1, $tbl, $region)
{
  $hasil_sbi = 0;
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
    if ($region == 'BGA' && ($bfr2['id_lokasi'] == 'KALTENG' || $bfr2['id_lokasi'] == 'KALBAR' || $bfr2['id_lokasi'] == 'RIAU')) {
      $hasil_sbi += $bl;
    } elseif ($bfr2['id_lokasi'] == $region) {
      $hasil_sbi += $bl;
    } elseif ($bfr2['class'] == $region) {
      $hasil_sbi += $bl;
    } elseif ($bfr2['id_region'] == $region) {
      $hasil_sbi += $bl;
    } elseif (substr($bfr2['estate'], 0, 4) == $region) {
      $hasil_sbi += $bl;
    } elseif ($bfr2['estate'] == $region) {
      $hasil_sbi += $bl;
    }
    if ($b == $a) {
      $sbi = $hasil_sbi;
    }
  }
  return $sbi;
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

function order_unit_produksi($pu, $result)
{
  $data =  [];
  // BGA
  if ($pu == 'BGA') {
    $data_reg = [];
    $data_class = [];
    $data_prov = [];
    $lastClass = [];
    $lastRegion = null;
    $lastProvinsi = [];
    while ($row = $result->fetch_assoc()) {
      $provinsi = $row['nama_provinsi'];
      $class = $row['class'];
      $region = $row['nama_region'];

      if ($region !== $lastRegion) {
        $data_reg[] = ['nama_region' => $region];
        $lastRegion = $region;
      }
      if (!in_array($class, $lastClass)) {
        $data_class[] = ['nama_region' => $class];
        $lastClass[] = $class;
      }
      if (!in_array($provinsi, $lastProvinsi)) {
        $data_prov[] = ['nama_region' => $provinsi];
        $lastProvinsi[] = $provinsi;
      }
    }
    $data = array_merge($data_reg, $data_class, $data_prov);
    array_push($data, ['nama_region' => 'BGA']);
  } elseif (substr($pu, 0, 3) == 'KAL' || substr($pu, 0, 3) == 'RIA') {
    $data_reg = [];
    $data_class = [];
    $data_prov = [];
    $lastClass = [];
    $lastRegion = null;
    $lastProvinsi = [];
    while ($row = $result->fetch_assoc()) {
      $provinsi = $row['nama_provinsi'];
      $class = $row['class'];
      $region = $row['nama_region'];

      if ($region !== $lastRegion) {
        $data_reg[] = ['nama_region' => $region];
        $lastRegion = $region;
      }
      if (!in_array($class, $lastClass)) {
        $data_class[] = ['nama_region' => $class];
        $lastClass[] = $class;
      }
      if (!in_array($provinsi, $lastProvinsi)) {
        $data_prov[] = ['nama_region' => $provinsi];
        $lastProvinsi[] = $provinsi;
      }
    }
    $data = array_merge($data_reg, $data_class, $data_prov);
  } elseif (substr($pu, 0, 3) == 'MDO') {
    $data_reg = [];
    $data_class = [];
    $lastClass = [];
    $lastRegion = null;
    while ($row = $result->fetch_assoc()) {
      $class = $row['class'];
      $region = $row['nama_region'];

      if ($region !== $lastRegion) {
        $data_reg[] = ['nama_region' => $region];
        $lastRegion = $region;
      }
      if (!in_array($class, $lastClass)) {
        $data_class[] = ['nama_region' => $class];
        $lastClass[] = $class;
      }
    }
    $data = array_merge($data_reg, $data_class);
  } elseif (substr($pu, 0, 3) == 'REG') {
    $data_reg = [];
    $data_estate = [];
    $lastRegion = null;
    $lastestate = [];
    while ($row = $result->fetch_assoc()) {
      $region = $row['nama_region'];
      $estate = $row['nama_unit'];

      if (!in_array($estate, $lastestate)) {
        $data_estate[] = ['nama_region' => $estate];
        $lastestate[] = $estate;
      }

      if ($region !== $lastRegion) {
        $data_reg[] = ['nama_region' => $region];
        $lastRegion = $region;
      }
    }
    $data = array_merge($data_estate, $data_reg);
  } elseif (substr($pu, 3, 1) == 'E') {
    $data_div = [];
    $data_estate = [];
    $lastdivisi = null;
    $lastestate = [];
    while ($row = $result->fetch_assoc()) {
      $divisi = $row['nama_unit'];
      $estate = substr($row['nama_unit'], 0, 4);
      if ($divisi !== $lastdivisi && strlen($row['nama_unit']) == 5) {
        $data_div[] = ['nama_region' => $divisi];
        $lastdivisi = $divisi;
      }
      if (!in_array($estate, $lastestate)) {
        $data_estate[] = ['nama_region' => $estate];
        $lastestate[] = $estate;
      }
    }
    $data = array_merge($data_div, $data_estate);
  }

  return $data;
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
// GET BTEC
function get_btec_estate($tgl, $jamA, $jamB, $tbl,  $region)
{

  $ton_intn = 0;
  $ton_extn = 0;
  $rit_intn = 0;
  $rit_extn = 0;
  $long = $tbl->num_rows - 1;
  foreach ($tbl as $k => $row) {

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
        if (substr($row['dateout'], 11, 2) < 19) {
          $p1 += (float) $row['netto'];
          $y1 += 1;
        } else {
          $p2 += (float) $row['netto'];
          $y2 += 1;
        }
      } elseif ($row['id_lokasi'] == $region) {
        $ton_intn += (float) $row['netto'];
        $rit_intn += 1;
        if (substr($row['dateout'], 11, 2) < 19) {
          $p1 += (float) $row['netto'];
          $y1 += 1;
        } else {
          $p2 += (float) $row['netto'];
          $y2 += 1;
        }
      } elseif ($row['class'] == $region) {
        $ton_intn += (float) $row['netto'];
        $rit_intn += 1;
        if (substr($row['dateout'], 11, 2) < 19) {
          $p1 += (float) $row['netto'];
          $y1 += 1;
        } else {
          $p2 += (float) $row['netto'];
          $y2 += 1;
        }
      } elseif ($row['id_region'] == $region) {
        $ton_intn += (float) $row['netto'];
        $rit_intn += 1;
        if (substr($row['dateout'], 11, 2) < 19) {
          $p1 += (float) $row['netto'];
          $y1 += 1;
        } else {
          $p2 += (float) $row['netto'];
          $y2 += 1;
        }
      } elseif (substr($row['estate'], 0, 4) === $region) {
        $ton_intn += (float) $row['netto'];
        $rit_intn += 1;
        if (substr($row['dateout'], 11, 2) < 19) {
          $p1 += (float) $row['netto'];
          $y1 += 1;
        } else {
          $p2 += (float) $row['netto'];
          $y2 += 1;
        }
      } elseif ($row['estate'] === $region) {
        $ton_intn += (float) $row['netto'];
        $rit_intn += 1;
        if (substr($row['dateout'], 11, 2) < 19) {
          $p1 += (float) $row['netto'];
          $y1 += 1;
        } else {
          $p2 += (float) $row['netto'];
          $y2 += 1;
        }
      } elseif ($row['mill'] === $region) {
        $ton_intn += (float) $row['netto'];
        $rit_intn += 1;
        if (substr($row['dateout'], 11, 2) < 19) {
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
function pembagian($a, $b)
{

  if ($a == 0 || $b == 0) {
    $hasil = 0;
  } else {
    $hasil = $a / $b;
  }
  return $hasil;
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
    // } elseif ($jamB == 21) {
    //   $kondisi = 'jamke_' . 0;
    // } elseif ($jamB == 22) {
    //   $kondisi = 'jamke_' . 0;
  }
  if ($jamB > 20) {
    $data = ['ton_intn' => 0, 'p1' => 0, 'p2' => 0, 'p3' => 0, 'p4' => 0];
  } else {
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
  }
  return $data;
}
