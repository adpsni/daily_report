<?php
function get_lhpp_actual($id_detail, $thn, $bi, $tgl)
{

  if ($id_detail == 'TBSI') {
    $detail = [
      'TBS_INT'       => ['d' => ['TBSI', 'TBS INTERNAL', 'Aktual', 'Ton']],
    ];
  } elseif ($id_detail == 'TBSE') {
    $detail = [
      'TBS_EKS'       => ['d' => ['TBSE', 'TBS EKSTERNAL', 'Aktual', 'Ton']],
    ];
  } elseif ($id_detail == 'TOLH') {
    $detail = [
      'TBS_OLAH'      => ['d' => ['TOLH', 'TBS OLAH', 'Aktual', 'Ton']],
    ];
  } elseif ($id_detail == 'CPOK') {
    $detail = [
      'HSL_CPO'       => ['d' => ['CPOK', 'CPO', 'Aktual', 'Ton']],
    ];
  } elseif ($id_detail == 'KRNL') {
    $detail = [
      'HSL_KER'       => ['d' => ['KRNL', 'KERNEL', 'Aktual', 'Ton']],
    ];
  } elseif ($id_detail == 'JAMO') {
    $detail = [
      'JAM_OLAH'      => ['d' => ['JAMO', 'JAM OLAH', 'Aktual', 'Jam']],
    ];
  } elseif ($id_detail == 'HROL') {
    $detail = [
      'HARI_OLAH'     => ['d' => ['HROL', 'HARI OLAH', 'Aktual', 'Hari']],
    ];
  } elseif ($id_detail == 'RSOL') {
    $detail = [
      'RESTAN_OLAH'   => ['d' => ['RSOL', 'RESTAN', 'Aktual', 'Ton']],
    ];
  } elseif ($id_detail == 'TBSM') {
    $detail = [
      'TBS_MSK'       => ['d' => ['TBSM', 'TERIMA TBS', 'Aktual', 'Ton']],
    ];
  }
  $tgl_hi = $thn . '-' . $bi . '-' . $tgl;
  $tgl_awal_tahun = date('Y-01-01', strtotime($tgl_hi));
  $tgl_akhir = $thn . '-' . $bi . '-' . '31';
  $tgl_start = $thn . '-' . $bi . '-01';
  $tgl_end = date('Y-m-d', strtotime($tgl_akhir));
  $tahun = date('Y', strtotime($tgl_hi));
  $bulan = (int)$bi;
  $tahun_sekarang = date('Y');
  $conn_lhpp = mysqli_connect('192.168.7.177', 'timoria', 'Bumitama2023', 'lhpp', '3306');
  $conn_master = mysqli_connect('localhost', 'root', '', 'master_data');

  $arr_mill = array();
  $attr_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok = 'Mill' AND status = 'Y'");
  foreach ($attr_unit as $key => $m) {
    $arr_mill[] = $m['nama_unit'];
  }
  $string_mill = "'" . implode("','", $arr_mill) . "'";

  $attr_mill = array();
  $query_mill = mysqli_query($conn_master, "SELECT 
      nama_unit AS MILL, 
      nama_region AS REGION,
      class AS CLASS,
      nama_provinsi AS LOKASI 
      FROM master_unit_usaha where kelompok='MILL' AND tahun = '$tahun_sekarang' AND status = 'Y' ");
  while ($r = mysqli_fetch_array($query_mill)) {
    array_push($attr_mill, array(
      'MILL' => $r['MILL'],
      'CLASS' => $r['CLASS'],
      'REGION' => $r['REGION'],
      'LOKASI' => $r['LOKASI'],
    ));
  }

  $sum_data1 = mysqli_query($conn_lhpp, "SELECT 
  a.TANGGAL AS TGL,
  MONTH(a.TANGGAL) AS BLN,
  a.MILLCODE as MILL,
  a.TBS_INT as TBS_INT,
  a.TBS_EKS as TBS_EKS,
  a.TBS_MSK as TBS_MSK,
  a.TOT_TBS as TOT_TBS,
  a.TBS_OLAH as TBS_OLAH,
  a.REST_HI as RESTAN_OLAH,
  a.JLH_JAM_OLAH as JAM_OLAH,
  a.HR_OLAH as HARI_OLAH,
  b.HSL_CPO as HSL_CPO,
  c.HSL_KER as HSL_KER,
  if(a.TBS_OLAH = 0 or a.JLH_JAM_OLAH = 0, 0, a.TBS_OLAH/a.JLH_JAM_OLAH/1000) as TPH_ACT
  FROM t_buah_msk_diolah          a
  LEFT JOIN t_hasilmutu_cpo       b ON a.TANGGAL=b.TANGGAL AND a.MILLCODE=b.MILLCODE
  LEFT JOIN t_hasilmutu_kernel    c ON a.TANGGAL=c.TANGGAL AND a.MILLCODE=c.MILLCODE
  WHERE a.TANGGAL between '$tgl_awal_tahun' AND '$tgl_end'
  AND a.MILLCODE IN ($string_mill)
  ");

  $data = [];
  foreach ($attr_mill as $key => $row) {
    $data[$key] = [
      'tahun' => $tahun,
      'periode' => $bulan,
      'mill' => $row['MILL'],
      'class' => $row['CLASS'],
      'id_region' => $row['REGION'],
      'id_lokasi' => $row['LOKASI'],
    ];
    for ($i = 1; $i <= $tgl; $i++) {
      $t = 'tgl' . $i;
      $tgl_hi = $thn . '-' . $bi . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);
      foreach ($detail as $key1 => $v) {
        foreach ($v as $key2) {
          $hasil = 0;
          foreach ($sum_data1 as $key3 => $r) {
            if ($r['TGL'] == $tgl_hi && $r['MILL'] == $row['MILL']) {
              if ($key1 == 'JAM_OLAH' || $key1 == 'HARI_OLAH') {
                $hasil = $r[$key1];
              } else {
                $hasil = $r[$key1] / 1000;
              }
            }
          }

          $data[$key] += [
            'ket' => $key2[2],
            'id_detail' => $key2[0],
            'detail' => $key2[1],
            $t => $hasil
          ];
        }
      }
    }
  }
  return $data;
}
function get_lhpp_budget_produksi($thn, $bi, $tgl)
{
  $conn_lhpp = mysqli_connect('192.168.7.177', 'timoria', 'Bumitama2023', 'lhpp', '3306');
  $conn_carlog = mysqli_connect("localhost", "root", "", "doc_carlog", "3306");
  // Tentukan detail berdasarkan id_detail
 

  // --- Inisialisasi tanggal ---
  $tgl_hi = $thn . '-' . $bi . '-' . $tgl;
  $tahun_sekarang = date('Y');
  $tmax = date('Y-m-d', strtotime($tgl_hi));
  $tmin = date('Y-m-01', strtotime($tgl_hi));
  $thn = date('Y', strtotime($tgl_hi));
  $bln = date('m', strtotime($tgl_hi));
  $tgl_ahir = date('Y-m-t', strtotime($thn . '-' . $bln . '-01'));
  if ($bln == 1) {
    $bln1 = 0;
    $bln2 = 0;
  } else {
    $bln1 = 1;
    $bln2 = $bln - 1;
  }

  if ($bln == 1) {
    $bln3 = $bln;
  } else {
    $bln3 = $bln - 1;
  }
  $sbl_awal = date('Y-01-01', strtotime($tgl_hi));
  $sbl_ahir = date('Y-m-t', strtotime($thn . '-' . $bln3 . '-01'));

  $arr_mill = array();
  $query_mill = mysqli_query($conn_carlog, "SELECT CODE_UNIT AS MILLCODE, CODE_LOCATION AS LOKASI FROM db_unit where CODE_GROUP='MILL' ORDER BY ORD_LOKASI ASC ");
  while ($r = mysqli_fetch_array($query_mill)) {
    array_push($arr_mill, array(
      'MILLCODE' => $r['MILLCODE'],
      'LOKASI' => $r['LOKASI'],
    ));
  }

  $query_bgt = mysqli_query($conn_lhpp, "SELECT * FROM t_budget where FYEAR='$thn' ");
  $query_bgt_oer_ker = mysqli_query($conn_lhpp, "SELECT 
MILLCODE, SUM(TBSINT_SDBI+TBSEKS_SDBI) AS TBS_OLAH,
SUM(CPO_SDBI) AS CPO,
SUM(PK_SDBI) AS KER
FROM t_budget where FYEAR='$thn' AND FMONTH='12' GROUP BY MILLCODE ");

  $query_hk = mysqli_query($conn_lhpp, "SELECT * FROM t_hke_daily where lyear='$thn' and fmonth='$bln' and fdate='" . date('d', strtotime($tgl_hi)) . "' ");
  while ($r = mysqli_fetch_array($query_hk)) {
    $hk_sd = $r['sdhi'];
  }


  $data = [];
if (mysqli_num_rows($query_mill) <> 0) {
  $response         = array();
  $response["data"] = array();



  $bgt_cpo_klt = $bgt_ker_klt = $bgt_olh_klt = 0;
  $bgt_cpo_klb = $bgt_ker_klb = $bgt_olh_klb = 0;
  $bgt_cpo_ria = $bgt_ker_ria = $bgt_olh_ria = 0;
  $bgt_oer_bga = $bgt_ker_bga = $bgt_oer_lokasi = $bgt_ker_lokasi = 0;
  $oer_hlu_bga = $pkr_hlu_bga = $oer_hlu_lks = $pkr_hlu_lks = 0;
  foreach ($arr_mill as $key1 => $c1) {
    foreach ($query_bgt_oer_ker as $key2 => $c2) {
      if ($c2['MILLCODE'] == $c1['MILLCODE'] && $c1['LOKASI'] == 'KALTENG') {
        $bgt_cpo_klt += $c2['CPO'];
        $bgt_ker_klt += $c2['KER'];
        $bgt_olh_klt += $c2['TBS_OLAH'];
      } else if ($c2['MILLCODE'] == $c1['MILLCODE'] && $c1['LOKASI'] == 'KALBAR') {
        $bgt_cpo_klb += $c2['CPO'];
        $bgt_ker_klb += $c2['KER'];
        $bgt_olh_klb += $c2['TBS_OLAH'];
      } else if ($c2['MILLCODE'] == $c1['MILLCODE'] && $c1['LOKASI'] == 'RIAU') {
        $bgt_cpo_ria += $c2['CPO'];
        $bgt_ker_ria += $c2['KER'];
        $bgt_olh_ria += $c2['TBS_OLAH'];
      }
    }
  }
  $bgt_oer_bga = (($bgt_cpo_klt + $bgt_cpo_klb + $bgt_cpo_ria) / ($bgt_olh_klt + $bgt_olh_klb + $bgt_olh_ria)) * 100;
  $bgt_ker_bga = (($bgt_ker_klt + $bgt_ker_klb + $bgt_ker_ria) / ($bgt_olh_klt + $bgt_olh_klb + $bgt_olh_ria)) * 100;

  $bgt_cpo_hi_bga = $bgt_kernel_hi_bga = $bgt_cpo_sdhi_bga = $bgt_kernel_sdhi_bga = $bgt_cpo_sl_bga = $bgt_pkr_sl_bga = 0;
  $olh_sbl_bga = $olh_tdy_bga = $olh_mtd_bga = $olh_ytd_bga = 0;
  $cpo_sbl_bga = $cpo_tdy_bga = $cpo_mtd_bga = $cpo_ytd_bga = 0;
  $ker_sbl_bga = $ker_tdy_bga = $ker_mtd_bga = $ker_ytd_bga = 0;

  $bgt_cpo_hi_lokasi = $bgt_kernel_hi_lokasi = $bgt_cpo_sdhi_lokasi = $bgt_kernel_sdhi_lokasi = $bgt_cpo_sl_lks = $bgt_pkr_sl_lks = 0;

  foreach ($arr_mill as $key => $row) {

    $bgt_oer = $bgt_ker = 0;
    $bgt_cpo_hi = $bgt_pkr_hi = 0;
    $bgt_cpo_sd = $bgt_pkr_sd = 0;
    $bgt_cpo_sl = $bgt_pkr_sl = 0;
    $bgt_cpo_sb = $bgt_pkr_sb = 0;
    foreach ($query_bgt as $key1 => $m) {
      if ($row['MILLCODE'] == $m['MILLCODE'] && $m['FMONTH'] == $bln) {
        $bgt_cpo_hi = $m['CPO_HI'];
        $bgt_pkr_hi = $m['PK_HI'];
        $bgt_oer = $m['OER'];
        $bgt_ker = $m['KER'];
      }
      if ($row['MILLCODE'] == $m['MILLCODE'] && $m['FMONTH'] < $bln) {
        $bgt_cpo_sl += $m['CPO_SDBI'];
        $bgt_pkr_sl += $m['PK_SDBI'];
      }
    }
    $bgt_cpo_sd = $bgt_cpo_hi * $hk_sd;
    $bgt_pkr_sd = $bgt_pkr_hi * $hk_sd;
    $bgt_cpo_sb = $bgt_cpo_sd + $bgt_cpo_sl;
    $bgt_pkr_sb = $bgt_pkr_sd + $bgt_pkr_sl;

    $bgt_cpo_sl_bga += $bgt_cpo_sl;
    $bgt_cpo_hi_bga += $bgt_cpo_hi;
    $bgt_cpo_sdhi_bga = $bgt_cpo_hi_bga * $hk_sd;
    $bgt_cpo_sdbi_bga = $bgt_cpo_sdhi_bga + $bgt_cpo_sl_bga;
    $bgt_pkr_sl_bga += $bgt_pkr_sl;
    $bgt_kernel_hi_bga += $bgt_pkr_hi;
    $bgt_kernel_sdhi_bga = $bgt_kernel_hi_bga * $hk_sd;
    $bgt_kernel_sdbi_bga = $bgt_kernel_sdhi_bga + $bgt_pkr_sl_bga;

    if ($row['LOKASI'] == 'KALTENG') {
      $bgt_oer_lokasi = ($bgt_cpo_klt / $bgt_olh_klt) * 100;
      $bgt_ker_lokasi = ($bgt_ker_klt / $bgt_olh_klt) * 100;
      $bgt_cpo_sl_lks += $bgt_cpo_sl;
      $bgt_cpo_hi_lokasi += $bgt_cpo_hi;
      $bgt_cpo_sdhi_lokasi = $bgt_cpo_hi_lokasi * $hk_sd;
      $bgt_cpo_sdbi_lokasi = $bgt_cpo_sdhi_lokasi + $bgt_cpo_sl_lks;
      $bgt_pkr_sl_lks += $bgt_pkr_sl;
      $bgt_kernel_hi_lokasi += $bgt_pkr_hi;
      $bgt_kernel_sdhi_lokasi = $bgt_kernel_hi_lokasi * $hk_sd;
      $bgt_kernel_sdbi_lokasi = $bgt_kernel_sdhi_lokasi + $bgt_pkr_sl_lks;
    } else if ($row['LOKASI'] == 'KALBAR') {
      $bgt_oer_lokasi = ($bgt_cpo_klb / $bgt_olh_klb) * 100;
      $bgt_ker_lokasi = ($bgt_ker_klb / $bgt_olh_klb) * 100;
      $bgt_cpo_sl_lks += $bgt_cpo_sl;
      $bgt_cpo_hi_lokasi += $bgt_cpo_hi;
      $bgt_cpo_sdhi_lokasi = $bgt_cpo_hi_lokasi * $hk_sd;
      $bgt_cpo_sdbi_lokasi = $bgt_cpo_sdhi_lokasi + $bgt_cpo_sl_lks;
      $bgt_pkr_sl_lks += $bgt_pkr_sl;
      $bgt_kernel_hi_lokasi += $bgt_pkr_hi;
      $bgt_kernel_sdhi_lokasi = $bgt_kernel_hi_lokasi * $hk_sd;
      $bgt_kernel_sdbi_lokasi = $bgt_kernel_sdhi_lokasi + $bgt_pkr_sl_lks;
    } else if ($row['LOKASI'] == 'RIAU') {
      $bgt_oer_lokasi = ($bgt_cpo_ria / $bgt_olh_ria) * 100;
      $bgt_ker_lokasi = ($bgt_ker_ria / $bgt_olh_ria) * 100;
      $bgt_cpo_sl_lks += $bgt_cpo_sl;
      $bgt_cpo_hi_lokasi += $bgt_cpo_hi;
      $bgt_cpo_sdhi_lokasi = $bgt_cpo_hi_lokasi * $hk_sd;
      $bgt_cpo_sdbi_lokasi = $bgt_cpo_sdhi_lokasi + $bgt_cpo_sl_lks;
      $bgt_pkr_sl_lks += $bgt_pkr_sl;
      $bgt_kernel_hi_lokasi += $bgt_pkr_hi;
      $bgt_kernel_sdhi_lokasi = $bgt_kernel_hi_lokasi * $hk_sd;
      $bgt_kernel_sdbi_lokasi = $bgt_kernel_sdhi_lokasi + $bgt_pkr_sl_lks;
    }
     $data_mill = [
        'mill'           =>$row['MILLCODE'],
        'bgt_cpo_hi'     => $bgt_cpo_hi,
        'bgt_cpo_sdhi'     => $bgt_cpo_sd,
        'bgt_cpo_sdbi'     => $bgt_cpo_sb,
        'bgt_pkr_hi'     => $bgt_pkr_hi,
        'bgt_pkr_sdhi'     => $bgt_pkr_sd,
        'bgt_pkr_sdbi'     => $bgt_pkr_sb,
        'bgt_oer_setahun'     => $bgt_oer,
        'bgt_ker_setahun'     => $bgt_ker,
        'bgt_palm_produk'     => ($bgt_oer + $bgt_ker),
      ];
   
    array_push($data, $data_mill);




    if (@$arr_mill[$key]['LOKASI'] != @$arr_mill[$key + 1]['LOKASI']) {
      $data_lokasi = [
        'mill'           => $row['LOKASI'],
        'bgt_cpo_hi'     => $bgt_cpo_hi_lokasi,
        'bgt_cpo_sdhi'     => $bgt_cpo_sdhi_lokasi,
        'bgt_cpo_sdbi'     => $bgt_cpo_sdbi_lokasi,
        'bgt_pkr_hi'     => $bgt_kernel_hi_lokasi,
        'bgt_pkr_sdhi'     => $bgt_kernel_sdhi_lokasi,
        'bgt_pkr_sdbi'     => $bgt_kernel_sdbi_lokasi,
        'bgt_oer_setahun'     => $bgt_oer_lokasi,
        'bgt_ker_setahun'     => $bgt_ker_lokasi,
        'bgt_palm_produk'     => ($bgt_oer_lokasi + $bgt_ker_lokasi),
      ];
      array_push($data, $data_lokasi);
    }
  }
  $data_bga = [
    'mill'           => 'BGA',
    'bgt_cpo_hi'     => $bgt_cpo_hi_bga,
    'bgt_cpo_sdhi'     => $bgt_cpo_sdhi_bga,
    'bgt_cpo_sdbi'     => $bgt_cpo_sdbi_bga,
    'bgt_pkr_hi'     => $bgt_kernel_hi_bga,
    'bgt_pkr_sdhi'     => $bgt_kernel_sdhi_bga,
    'bgt_pkr_sdbi'     => $bgt_kernel_sdbi_bga,
    'bgt_oer_setahun'     => $bgt_oer_bga,
    'bgt_ker_setahun'     => $bgt_ker_bga,
    'bgt_palm_produk'     => ($bgt_oer_bga + $bgt_ker_bga),
  ];

  array_push($data, $data_bga);
}

  return $data;
}
