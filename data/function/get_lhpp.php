<?php

function get_lhpp_actual_cpo($id_detail, $thn, $bi, $tgl)
{
  if ($id_detail == 'MKSK') {
    $detail = [
      'KRM_CPO' => [
        ['MKSK', 'PENGIRIMAN CPO', 'Aktual', 'Ton']
      ],
    ];
  }

  $tgl_hi = $thn . '-' . $bi . '-' . $tgl;
  $tgl_awal_tahun = date('Y-01-01', strtotime($tgl_hi));
  $tgl_start = date('Y-m-01', strtotime($tgl_hi));
  $tgl_end = date('Y-m-t', strtotime($tgl_hi)); // t = last day of month
  $tahun = date('Y', strtotime($tgl_hi));
  $bulan = (int)$bi;
  $tahun_sekarang = date('Y');

  $conn_lhpp = mysqli_connect('192.168.7.177', 'timoria', 'Bumitama2023', 'lhpp', '3306');
  $conn_master = mysqli_connect('localhost', 'root', '', 'master_data');

  // Ambil daftar mill yang aktif
  $arr_mill = array();
  $attr_unit = mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE tahun = '$tahun_sekarang' AND kelompok = 'Mill' AND status = 'Y'");
  foreach ($attr_unit as $m) {
    $arr_mill[] = $m['nama_unit'];
  }
  $string_mill = "'" . implode("','", $arr_mill) . "'";

  // Ambil atribut mill
  $attr_mill = array();
  $query_mill = mysqli_query($conn_master, "SELECT 
    nama_unit AS MILL, 
    nama_region AS REGION,
    class AS CLASS,
    nama_provinsi AS LOKASI 
    FROM master_unit_usaha 
    WHERE kelompok='MILL' AND tahun = '$tahun_sekarang' AND status = 'Y' ");

  while ($r = mysqli_fetch_array($query_mill)) {
    $attr_mill[] = [
      'MILL' => $r['MILL'],
      'CLASS' => $r['CLASS'],
      'REGION' => $r['REGION'],
      'LOKASI' => $r['LOKASI'],
    ];
  }

  // Ambil data pengiriman CPO
  $sum_data2 = [];
  $query_sum = mysqli_query($conn_lhpp, "SELECT 
    a.TANGGAL AS TGL,
    MONTH(a.TANGGAL) AS BLN,
    a.MILLCODE as MILL,
    a.PENGIRIMAN as KRM_CPO
    FROM t_stock_cpo_storage a
    WHERE a.TANGGAL BETWEEN '$tgl_start' AND '$tgl_end'
    AND a.MILLCODE IN ($string_mill)");

  while ($row = mysqli_fetch_assoc($query_sum)) {
    $sum_data2[] = $row;
  }

  $data = [];

  foreach ($attr_mill as $row) {
    for ($i = 1; $i <= $tgl; $i++) {
      $t = 'tgl' . $i;
      $tgl_hi = $thn . '-' . $bi . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);

      foreach ($detail as $kolom => $v) {
        foreach ($v as $d) {
          $hasil = 0;

          foreach ($sum_data2 as $r) {
            if ($r['TGL'] == $tgl_hi && $r['MILL'] == $row['MILL']) {
              $hasil += $r[$kolom] / 1000; // Konversi ke ton
            }
          }

          // Buat key unik berdasarkan kombinasi mill + id_detail
          $key = implode('|', [
            $row['MILL'],
            $row['CLASS'],
            $row['REGION'],
            $row['LOKASI'],
            $d[0]
          ]);

          if (!isset($data[$key])) {
            $data[$key] = [
              'tahun' => $tahun,
              'periode' => $bulan,
              'mill' => $row['MILL'],
              'class' => $row['CLASS'],
              'id_region' => $row['REGION'],
              'id_lokasi' => $row['LOKASI'],
              'id_detail' => $d[0],
              'detail' => $d[1],
              'ket' => $d[2]
            ];
          }

          $data[$key][$t] = $hasil;
        }
      }
    }
  }

  return array_values($data); // Reset index numerik
}

function get_lhpp_actual_kernel($id_detail, $thn, $bi, $tgl)
{
  if ($id_detail == 'IKSK') {
    $detail = [
      'KRM_KER'       => ['d' => ['IKSK', 'PENGIRIMAN PK', 'Aktual', 'Ton']],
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

  $sum_data3 = mysqli_query($conn_lhpp, "SELECT a.TANGGAL AS TGL, MONTH(a.TANGGAL) AS BULAN, a.MILLCODE as MILL, a.PENGIRIMAN as KRM_KER FROM t_stock_pk_silo_mstr a WHERE a.TANGGAL between '$tgl_awal_tahun' AND '$tgl_end' AND a.MILLCODE IN ($string_mill)");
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
          foreach ($sum_data3 as $key3 => $r) {
            if ($r['TGL'] == $tgl_hi && $r['MILL'] == $row['MILL']) {
              $hasil = $r[$key1] / 1000;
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

function get_lhpp_storage($id_detail, $thn, $bi, $tgl)
{

  if ($id_detail == 'CPT1') {
    $detail = [
      'CPO_PERSTORAGE'       => [['CPT1', 'CPO TON ST01', 'Aktual', 'Ton']],
    ];
  } elseif ($id_detail == 'CPF1') {
    $detail = [
      'CPO_PERSTORAGE'       => [['CPF1', 'CPO FFA ST01', 'Aktual', '%']],
    ];
  } elseif ($id_detail == 'CPT2') {
    $detail = [
      'CPO_PERSTORAGE'       => [['CPT2', 'CPO TON ST02', 'Aktual', 'Ton']],
    ];
  } elseif ($id_detail == 'CPF2') {
    $detail = [
      'CPO_PERSTORAGE'       => [['CPF2', 'CPO FFA ST02', 'Aktual', '%']],
    ];
  } elseif ($id_detail == 'CPT3') {
    $detail = [
      'CPO_PERSTORAGE'       => [['CPT3', 'CPO TON ST03', 'Aktual', 'Ton']],
    ];
  } elseif ($id_detail == 'CPF3') {
    $detail = [
      'CPO_PERSTORAGE'       => [['CPF3', 'CPO FFA ST03', 'Aktual', '%']],
    ];
  } elseif ($id_detail == 'CPT4') {
    $detail = [
      'CPO_PERSTORAGE'       => [['CPT4', 'CPO TON ST04', 'Aktual', 'Ton']],
    ];
  } elseif ($id_detail == 'CPF4') {
    $detail = [
      'CPO_PERSTORAGE'       => [['CPF4', 'CPO FFA ST04', 'Aktual', '%']],
    ];
  } elseif ($id_detail == 'CPT5') {
    $detail = [
      'CPO_PERSTORAGE'       => [['CPT5', 'CPO TON ST05', 'Aktual', 'Ton']],
    ];
  } elseif ($id_detail == 'CPF5') {
    $detail = [
      'CPO_PERSTORAGE'       => [['CPF5', 'CPO FFA ST05', 'Aktual', '%']],
    ];
  } elseif ($id_detail == 'KSTT') {
    $detail = [
      'KERNEL_PERSTORAGE'       => [['KSTT', 'KER STOCK TON', 'Aktual', 'Ton']],
    ];
  } elseif ($id_detail == 'KSTF') {
    $detail = [
      'KERNEL_PERSTORAGE'       => [['KSTF', 'KER STOCK FFA', 'Aktual', '%']],
    ];
  } elseif ($id_detail == 'KSTM') {
    $detail = [
      'KERNEL_PERSTORAGE'       => [['KSTM', 'KER STOCK MOIST', 'Aktual', 'Ton']],
    ];
  } elseif ($id_detail == 'KSTD') {
    $detail = [
      'KERNEL_PERSTORAGE'       => [['KSTD', 'KER STOCK DIRT', 'Aktual', '%']],
    ];
  }

  $detail_key = [];
  foreach ($detail as $key1 => $v) {
    $detail_key = ['key' => $v[0], 'detail' => $key1];
  }
  $tgl_hi = $thn . '-' . $bi . '-' . $tgl;
  $tgl_awal_tahun = date('Y-01-01', strtotime($tgl_hi));
  $tgl_start = date('Y-m-01', strtotime($tgl_hi));
  $tgl_end = date('Y-m-d', strtotime($tgl_hi));
  $tahun = date('Y', strtotime($tgl_hi));
  $today = (int)date('d', strtotime($tgl_hi));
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
  if ($detail_key['detail'] == 'CPO_PERSTORAGE') {
    $stock_cpo = mysqli_query($conn_lhpp, "SELECT a.MILLCODE as MILL,a.TANGGAL as TGL,a.STORAGE_NO,a.PENGIRIMAN,a.STCK_HI,a.FFA,a.MOIST,a.DIRT,a.DOBI,a.BETA_CRTN FROM t_stock_cpo_storage a WHERE a.TANGGAL BETWEEN '$tgl_start' AND '$tgl_end' order by a.TANGGAL ASC ");
  } else {
    $stock_ker = mysqli_query($conn_lhpp, "SELECT a.MILLCODE as MILL, a.TANGGAL as TGL, a.STCK_HI, a.FFA, a.MOIST, a.DIRT FROM t_stock_pk_silo a WHERE a.TANGGAL BETWEEN '$tgl_start' AND '$tgl_end' and a.FFA>'0'");
  }

  $data = [];

  foreach ($attr_mill as $row) {
    if ($detail_key['detail'] == 'CPO_PERSTORAGE') {
      for ($i = 1; $i <= $tgl; $i++) {
        $t = 'tgl' . $i;
        $tgl_hi = $thn . '-' . str_pad($bi, 2, '0', STR_PAD_LEFT) . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);

        // Reset variabel stok dan lainnya
        $krm_st1 = $krm_st2 = $krm_st3 = $krm_st4 = $krm_st5 = 0;
        $st1_stk = $st2_stk = $st3_stk = $st4_stk = $st5_stk = 0;
        $st1_ffa = $st2_ffa = $st3_ffa = $st4_ffa = $st5_ffa = 0;
        $st1_mst = $st2_mst = $st3_mst = $st4_mst = $st5_mst = 0;
        $st1_dir = $st2_dir = $st3_dir = $st4_dir = $st5_dir = 0;
        $st1_dbi = $st2_dbi = $st3_dbi = $st4_dbi = $st5_dbi = 0;
        $st1_btc = $st2_btc = $st3_btc = $st4_btc = $st5_btc = 0;
        $bk1_stk = $bk1_ffa = $bk1_mst = $bk1_dir = $bk1_dbi = $bk1_btc = 0;

        foreach ($stock_cpo as $m1) {
          if ($m1['TGL'] == $tgl_hi && $m1['MILL'] == $row['MILL']) {
            switch ($m1['STORAGE_NO']) {
              case 'ST01':
                $krm_st1 = $m1['PENGIRIMAN'];
                $st1_stk += $m1['STCK_HI'];
                $st1_ffa = $m1['FFA'];
                $st1_mst = $m1['MOIST'];
                $st1_dir = $m1['DIRT'];
                $st1_dbi = $m1['DOBI'];
                $st1_btc = $m1['BETA_CRTN'];
                break;
              case 'ST02':
                $krm_st2 = $m1['PENGIRIMAN'];
                $st2_stk = $m1['STCK_HI'];
                $st2_ffa = $m1['FFA'];
                $st2_mst = $m1['MOIST'];
                $st2_dir = $m1['DIRT'];
                $st2_dbi = $m1['DOBI'];
                $st2_btc = $m1['BETA_CRTN'];
                break;
              case 'ST03':
                $krm_st3 = $m1['PENGIRIMAN'];
                $st3_stk = $m1['STCK_HI'];
                $st3_ffa = $m1['FFA'];
                $st3_mst = $m1['MOIST'];
                $st3_dir = $m1['DIRT'];
                $st3_dbi = $m1['DOBI'];
                $st3_btc = $m1['BETA_CRTN'];
                break;
              case 'ST04':
                $krm_st4 = $m1['PENGIRIMAN'];
                $st4_stk = $m1['STCK_HI'];
                $st4_ffa = $m1['FFA'];
                $st4_mst = $m1['MOIST'];
                $st4_dir = $m1['DIRT'];
                $st4_dbi = $m1['DOBI'];
                $st4_btc = $m1['BETA_CRTN'];
                break;
              case 'ST05':
                $krm_st5 = $m1['PENGIRIMAN'];
                $st5_stk = $m1['STCK_HI'];
                $st5_ffa = $m1['FFA'];
                $st5_mst = $m1['MOIST'];
                $st5_dir = $m1['DIRT'];
                $st5_dbi = $m1['DOBI'];
                $st5_btc = $m1['BETA_CRTN'];
                break;
              case 'BLK1':
                $bk1_stk = $m1['STCK_HI'];
                $bk1_ffa = $m1['FFA'];
                $bk1_mst = $m1['MOIST'];
                $bk1_dir = $m1['DIRT'];
                $bk1_dbi = $m1['DOBI'];
                $bk1_btc = $m1['BETA_CRTN'];
                break;
            }
          }
        }

        // Loop detail (misal hanya 1 detail)
        foreach ($detail as $key1 => $v) {
          foreach ($v as $key2) {
            $id_detail = $key2[0];

            // Tentukan nilai hasil sesuai id_detail
            switch ($id_detail) {
              case 'CPT1':
                $hasil = $st1_stk / 1000;
                break;
              case 'CPF1':
                $hasil = $st1_ffa;
                break;
              case 'CPT2':
                $hasil = $st2_stk / 1000;
                break;
              case 'CPF2':
                $hasil = $st2_ffa;
                break;
              case 'CPT3':
                $hasil = $st3_stk / 1000;
                break;
              case 'CPF3':
                $hasil = $st3_ffa;
                break;
              case 'CPT4':
                $hasil = $st4_stk / 1000;
                break;
              case 'CPF4':
                $hasil = $st4_ffa;
                break;
              case 'CPT5':
                $hasil = $st5_stk / 1000;
                break;
              case 'CPF5':
                $hasil = $st5_ffa;
                break;
              default:
                $hasil = 0;
                break;
            }

            // Buat key unik agar data per kombinasi tersimpan terpisah
            $key_data = implode('|', [
              $row['MILL'],
              $row['CLASS'],
              $row['REGION'],
              $row['LOKASI'],
              $id_detail
            ]);

            // Cek jika belum ada data untuk key ini, inisialisasi
            if (!isset($data[$key_data])) {
              $data[$key_data] = [
                'tahun' => $tahun,
                'periode' => $bulan,
                'mill' => $row['MILL'],
                'class' => $row['CLASS'],
                'id_region' => $row['REGION'],
                'id_lokasi' => $row['LOKASI'],
                'id_detail' => $id_detail,
                'detail' => $key2[1],
                'ket' => $key2[2],
              ];
            }

            // Update data tanggal
            $data[$key_data][$t] = $hasil;
          }
        }
      }
    } else {
      // Logika serupa untuk non CPO_PERSTORAGE (misal kernel)
      for ($i = 1; $i <= $tgl; $i++) {
        $t = 'tgl' . $i;
        $tgl_hi = $thn . '-' . str_pad($bi, 2, '0', STR_PAD_LEFT) . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);

        $stk_stk = $stk_ffa = $stk_mst = $stk_dir = 0;

        foreach ($stock_ker as $m1) {
          if ($m1['TGL'] == $tgl_hi && $m1['MILL'] == $row['MILL']) {
            $stk_stk += $m1['STCK_HI'];
            $stk_ffa = $m1['FFA'];
            $stk_mst = $m1['MOIST'];
            $stk_dir = $m1['DIRT'];
            // break;
          }
        }

        foreach ($detail as $key1 => $v) {
          foreach ($v as $key2) {
            $id_detail = $key2[0];

            switch ($id_detail) {
              case 'KSTT':
                $hasil = $stk_stk / 1000;
                break;
              case 'KSTF':
                $hasil = $stk_ffa;
                break;
              case 'KSTM':
                $hasil = $stk_mst;
                break;
              case 'KSTD':
                $hasil = $stk_dir;
                break;
              default:
                $hasil = 0;
                break;
            }

            $key_data = implode('|', [
              $row['MILL'],
              $row['CLASS'],
              $row['REGION'],
              $row['LOKASI'],
              $id_detail
            ]);

            if (!isset($data[$key_data])) {
              $data[$key_data] = [
                'tahun' => $tahun,
                'periode' => $bulan,
                'mill' => $row['MILL'],
                'class' => $row['CLASS'],
                'id_region' => $row['REGION'],
                'id_lokasi' => $row['LOKASI'],
                'id_detail' => $id_detail,
                'detail' => $key2[1],
                'ket' => $key2[2],
              ];
            }
            $data[$key_data][$t] = $hasil;
          }
        }
      }
    }
  }
  // Karena data menggunakan key gabungan, kita kembalikan array numerik:
  return array_values($data);
}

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

function get_lhpp_actual2($id_detail, $thn, $bi, $tgl)
{
  if ($id_detail == 'TPHI') {
    $detail = [
      'TPH_ACT'       => ['d' =>  ['TPHI', 'TPH HI', 'Aktual', '%']],
    ];
  } elseif ($id_detail == 'TPHD') {
    $detail = [
      'TPH_ACT'       => ['d' =>  ['TPHD', 'TPH SDHI', 'Aktual', '%']],
    ];
  } elseif ($id_detail == 'TPHB') {
    $detail = [
      'TPH_ACT'      => ['d' =>  ['TPHB', 'TPH SDBI', 'Aktual', '%']],
    ];
  } elseif ($id_detail == 'KILF') {
    $detail = [
      'Kernel_losses'       => ['d' =>   ['KILF', 'KER OIL HI Fruit Losess', 'Aktual', '%']],
    ];
  } elseif ($id_detail == 'KDLF') {
    $detail = [
      'Kernel_losses'       => ['d' => ['KDLF', 'KER OIL SDHI Fruit Losess', 'Aktual', '%']],
    ];
  } elseif ($id_detail == 'KBLF') {
    $detail = [
      'Kernel_losses'      => ['d' => ['KBLF', 'KER OIL SDBI Fruit Losess', 'Aktual', '%']],
    ];
  }
  $tgl_hi = $thn . '-' . $bi . '-' . $tgl;
  $tgl_awal_tahun = date('Y-01-01', strtotime($tgl_hi));
  $tgl_start = date('Y-m-01', strtotime($tgl_hi));
  $tgl_end = date('Y-m-d', strtotime($tgl_hi));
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
      $olah_hi = $olah_sd = $olah_sb = 0;
      $jam_hi = $jam_sd = $jam_sb = 0;
      foreach ($sum_data1 as $key3 => $r) {
        if ($r['TGL'] == $tgl_hi && $r['MILL'] == $row['MILL']) {
          $olah_hi = $r['TBS_OLAH'];
          $jam_hi = $r['JAM_OLAH'];
        }
        if ($r['TGL'] >= $tgl_start && $r['TGL'] <= $tgl_end && $r['MILL'] == $row['MILL']) {
          $olah_sd += $r['TBS_OLAH'];
          $jam_sd += $r['JAM_OLAH'];
        }
        if ($r['TGL'] <= $tgl_end && $r['MILL'] == $row['MILL']) {
          $olah_sb += $r['TBS_OLAH'];
          $jam_sb += $r['JAM_OLAH'];
        }
      }
      $tph_hi = ($olah_hi == 0 || $jam_hi == 0) ? 0 : ($olah_hi / 1000) / $jam_hi;
      $tph_sd = ($olah_sd == 0 || $jam_sd == 0) ? 0 : ($olah_sd / 1000) / $jam_sd;
      $tph_sb = ($olah_sb == 0 || $jam_sb == 0) ? 0 : ($olah_sb / 1000) / $jam_sb;
      foreach ($detail as $key1 => $v) {
        $x = 0;
        foreach ($v as $key2) {
          $x++;
          if ($key1 == 'TPH_ACT') {
            if ($id_detail === 'TPHI') {
              $hasil = $tph_hi;
            } elseif ($id_detail === 'TPHD') {
              $hasil = $tph_sd;
            } elseif ($id_detail === 'TPHB') {
              $hasil = $tph_sb;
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
  }
  return $data;
}

function stock_cpo($id_detail, $thn, $bi, $tgl)
{
  $tgl_hi = $thn . '-' . $bi . '-' . $tgl;
  $tgl_hi = date('Y-m-d', strtotime($tgl_hi));
  $tgl_start = date('Y-m-01', strtotime($tgl_hi));
  $tgl_end = date('Y-m-d', strtotime($tgl_hi));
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
  // Ambil semua data stock dari DB dan kelompokkan berdasarkan tanggal
  $stock_st_raw = mysqli_query($conn_lhpp, "SELECT a.TANGGAL, a.MILLCODE as MILL, a.STORAGE_NO, a.STCK_HI, a.FFA 
  FROM t_stock_cpo_storage a
  WHERE a.TANGGAL BETWEEN '$tgl_start' AND '$tgl_end'
    AND a.STORAGE_NO IN ('ST01', 'ST02', 'ST03', 'ST04', 'ST05')");

  // Kelompokkan berdasarkan tanggal
  $grouped_stock = [];
  while ($row_st = mysqli_fetch_assoc($stock_st_raw)) {
    $grouped_stock[$row_st['TANGGAL']][] = $row_st;
  }

  $data = [];
  foreach ($attr_mill as $key => $row) {
    for ($i = 1; $i <= $tgl; $i++) {
      $tgl_hi = $thn . '-' . $bi . '-' . str_pad($i, 2, '0', STR_PAD_LEFT); // format YYYY-MM-DD
      $t = 'tgl' . $i;

      $stok_min = $stok_pls = 0;

      if (isset($grouped_stock[$tgl_hi])) {
        foreach ($grouped_stock[$tgl_hi] as $d1) {
          if ($d1['MILL'] == $row['MILL']) {
            if ($d1['FFA'] <= 4.7) {
              $stok_min += $d1['STCK_HI'];
            } else {
              $stok_pls += $d1['STCK_HI'];
            }
          }
        }
      }

      // Nilai untuk masing-masing tipe detail
      $SINT = 0;
      $SOTT = 0;
      foreach ($id_detail as $ndex1 => $id) {
        if ($id == 'SINT') {
          $SINT = $stok_min / 1000;
        } elseif ($id == 'SOTT') {
          $SOTT = $stok_pls / 1000;
        }
      }

      // Simpan ke struktur data akhir
      foreach ($id_detail as $kode) {
        $entry = [
          'tahun' => $tahun,
          'periode' => $bulan,
          'mill' => $row['MILL'],
          'class' => $row['CLASS'],
          'id_region' => $row['REGION'],
          'id_lokasi' => $row['LOKASI'],
          'id_detail' => $kode,
          'ket' => 'Aktual',
          $t => $$kode // gunakan nilai dari variabel variabel ($SINT atau $SOTT)
        ];

        if (!isset($data[0])) {
          $data[0] = [
            'tahun' => $tahun,
            'periode' => $bulan,
            'mill' => $row['MILL'],
            'class' => $row['CLASS'],
            'id_region' => $row['REGION'],
            'id_lokasi' => $row['LOKASI'],
          ];
        }

        if (!isset($data[0][$kode])) {
          $data[0][$kode] = [];
        }

        $found = false;
        foreach ($data[0][$kode] as &$existing) {
          if (
            $existing['mill'] === $row['MILL'] &&
            $existing['class'] === $row['CLASS'] &&
            $existing['id_region'] === $row['REGION'] &&
            $existing['id_lokasi'] === $row['LOKASI'] &&
            $existing['id_detail'] === $kode
          ) {
            $existing[$t] = $$kode;
            $found = true;
            break;
          }
        }
        unset($existing);

        if (!$found) {
          $data[0][$kode][] = $entry;
        }
      }
    }
  }

  return $data;
}

function get_lhpp_utilitas($id_detail, $thn, $bi, $tgl)
{
  if ($id_detail == 'UTLI') {
    $detail = [
      'Utilitas' => [['UTLI', 'UTILITAS HI', 'Aktual', '%']],
    ];
  } elseif ($id_detail == 'UTLD') {
    $detail = [
      'Utilitas' => [['UTLD', 'UTILITAS SDHI', 'Aktual', '%']],
    ];
  } elseif ($id_detail == 'UTLB') {
    $detail = [
      'Utilitas' => [['UTLB', 'UTILITAS SDBI', 'Aktual', '%']],
    ];
  }

  $tgl_hi = date('Y-m-d', strtotime("$thn-$bi-$tgl"));
  $tgl_awal_tahun = date('Y-01-01', strtotime($tgl_hi));
  $tgl_start = date('Y-m-01', strtotime($tgl_hi));
  $tgl_end = $tgl_hi;
  $tahun = date('Y', strtotime($tgl_hi));
  $bulan = (int)$bi;
  $today = (int)date('d', strtotime($tgl_hi));
  $tahun_sekarang = date('Y');

  $conn_lhpp = mysqli_connect('192.168.7.177', 'timoria', 'Bumitama2023', 'lhpp', '3306');
  $conn_master = mysqli_connect('localhost', 'root', '', 'master_data');

  // Master mill
  $attr_mill = [];
  $query_mill = mysqli_query($conn_master, "SELECT 
    nama_unit AS MILL, 
    nama_region AS REGION,
    class AS CLASS,
    nama_provinsi AS LOKASI 
    FROM master_unit_usaha 
    WHERE kelompok='MILL' AND tahun = '$tahun_sekarang' AND status = 'Y' ");
  while ($r = mysqli_fetch_assoc($query_mill)) {
    $attr_mill[] = $r;
  }

  // Daftar mill
  $mill_names = array_column($attr_mill, 'MILL');
  $string_mill = "'" . implode("','", $mill_names) . "'";

  // Kapasitas
  $kapasitas_map = [];
  $kapasitas = mysqli_query($conn_lhpp, "SELECT MILLCODE AS MILL, KAPASITAS_TERPASANG FROM t_mill_profile 
    WHERE FYEAR='$tahun' AND FMONTH='$bulan'");
  foreach ($kapasitas as $row) {
    $kapasitas_map[$row['MILL']] = $row['KAPASITAS_TERPASANG'] / 1000;
  }

  // Data olahan
  $sum_data = [];
  $sum_data1 = mysqli_query($conn_lhpp, "SELECT 
    a.TANGGAL AS TGL,
    a.MILLCODE as MILL,
    a.TBS_OLAH
    FROM t_buah_msk_diolah a
    WHERE a.TANGGAL BETWEEN '$tgl_start' AND '$tgl_end'
    AND a.MILLCODE IN ($string_mill)");
  foreach ($sum_data1 as $r) {
    $sum_data[] = $r;
  }

  // HKE
  $day_hi = $day_sd = $day_sb = 0;
  $query_hke = mysqli_query($conn_lhpp, "SELECT * FROM t_hke_daily 
    WHERE lyear='$tahun' AND fmonth='$bulan' AND fdate='$today'");
  foreach ($query_hke as $m2) {
    $day_hi = $m2['hi'];
    $day_sd = $m2['sdhi'];
    $day_sb = $m2['sdbi'];
  }

  $data = [];

  foreach ($attr_mill as $row) {
    $mill = $row['MILL'];
    $tph = isset($kapasitas_map[$mill]) ? $kapasitas_map[$mill] : 0;

    // Filter data mill
    $olah_hi = 0;
    $olah_sd = 0;
    $olah_sb = 0;

    foreach ($sum_data as $r) {
      if ($r['MILL'] == $mill) {
        if ($r['TGL'] == $tgl_hi) $olah_hi = $r['TBS_OLAH'];
        if ($r['TGL'] >= $tgl_start && $r['TGL'] <= $tgl_end) $olah_sd += $r['TBS_OLAH'];
        if ($r['TGL'] <= $tgl_end) $olah_sb += $r['TBS_OLAH'];
      }
    }

    // Hitung utilitas
    for ($i = 1; $i <= $tgl; $i++) {
      $t = 'tgl' . $i;
      $tgl_now = "$thn-$bi-" . str_pad($i, 2, '0', STR_PAD_LEFT);

      $olah_hi = 0;
      $olah_sd = 0;
      $olah_sb = 0;

      foreach ($sum_data as $r) {
        if ($r['MILL'] == $mill) {
          if ($r['TGL'] == $tgl_now) $olah_hi = $r['TBS_OLAH'];
          if ($r['TGL'] >= "$thn-$bi-01" && $r['TGL'] <= $tgl_now) $olah_sd += $r['TBS_OLAH'];
          if ($r['TGL'] <= $tgl_now) $olah_sb += $r['TBS_OLAH'];
        }
      }

      $utilitas_hi = ($tph && $day_hi) ? (($olah_hi / ($tph * 20 * $day_hi)) / 1000) * 100 : 0;
      $utilitas_sd = ($tph && $day_sd) ? (($olah_sd / ($tph * 20 * $day_sd)) / 1000) * 100 : 0;
      $utilitas_sb = ($tph && $day_sb) ? (($olah_sb / ($tph * 20 * $day_sb)) / 1000) * 100 : 0;

      foreach ($detail as $kolom => $v) {
        foreach ($v as $d) {
          if ($id_detail == 'UTLI') {
            $hasil = $utilitas_hi;
          } elseif ($id_detail == 'UTLD') {
            $hasil = $utilitas_sd;
          } elseif ($id_detail == 'UTLB') {
            $hasil = $utilitas_sb;
          } else {
            $hasil = 0;
          }

          $key = implode('|', [$mill, $d[0]]);
          if (!isset($data[$key])) {
            $data[$key] = [
              'tahun' => $tahun,
              'periode' => $bulan,
              'mill' => $mill,
              'class' => $row['CLASS'],
              'id_region' => $row['REGION'],
              'id_lokasi' => $row['LOKASI'],
              'id_detail' => $d[0],
              'detail' => $d[1],
              'ket' => $d[2],
            ];
          }

          $data[$key][$t] = $hasil;
        }
      }
    }
  }

  return array_values($data); // Reset index
}

function get_lhpp_losses($id_detail, $thn, $bi, $tgl)
{

  $tgl_hi = $thn . '-' . $bi . '-' . $tgl;
  $tgl_hi = date('Y-m-d', strtotime($tgl_hi));
  $tgl_awal_tahun = date('Y-01-01', strtotime($tgl_hi));
  $tgl_start = date('Y-m-01', strtotime($tgl_hi));
  $tgl_end = date('Y-m-d', strtotime($tgl_hi));
  $tahun = date('Y', strtotime($tgl_hi));
  $today = (int)date('d', strtotime($tgl_hi));
  $bulan = (int)$bi;
  $tahun_sekarang = date('Y');
  $conn_lhpp = mysqli_connect('192.168.7.177', 'timoria', 'Bumitama2023', 'lhpp', '3306');
  $conn_master = mysqli_connect('localhost', 'root', '', 'master_data');

  $period = new DatePeriod(new DateTime($tgl_start), new DateInterval('P1D'), new DateTime($tgl_hi . '+1 day'));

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

  $query_los = mysqli_query($conn_lhpp, "SELECT 
						    b.MILLCODE AS MILL,
						    b.TANGGAL AS TGL,
						    a.TBS_OLAH,
						    b.OIL_EMPTY_BUNCH as oil_emt,
						    b.OIL_PRESS_CAKE as oil_pcf,
						    b.OIL_NUT_EX_PRESS as oil_nut,
						    b.OIL_EFFLUENT as oil_eff,
						    b.OIL_FRUIT_LOSS as oil_fru,
						    b.TOT_OIL_LOSS as oil_ttl,

						    b.KER_FBR_CYC as ker_cyc,
						    b.KER_LTDS as ker_ltd,
						    b.KER_CLAYBATH as ker_cla,
						    b.KER_FRUIT_LOSS as ker_fru,
						    b.TOT_KER_LOSS as ker_ttl

						    FROM t_losses_olah b
						    LEFT JOIN t_buah_msk_diolah a ON a.MILLCODE=b.MILLCODE and a.TANGGAL=b.TANGGAL
						    where b.TANGGAL between '$tgl_start' and '$tgl_end' order by b.TANGGAL ASC ");






  $data = [];
  $arr_per_mill = array();
  foreach ($attr_mill as $key => $row) {


    $olh_olh1 = $olh_olh2 = 0;
    $olh_olhs1 = $olh_olhs2 = 0;
    $oil_emt1 = $oil_pcf1 = $oil_nut1 = $oil_eff1 = $oil_fru1 = $oil_ttl1 =
      $ker_cyc1 = $ker_ltd1 = $ker_cla1 = $ker_fru1 = $ker_ttl1 = 0;
    $oil_emt2 = $oil_pcf2 = $oil_nut2 = $oil_eff2 = $oil_fru2 = $oil_ttl2 =
      $ker_cyc2 = $ker_ltd2 = $ker_cla2 = $ker_fru2 = $ker_ttl2 = 0;

    $oil_emt_sd_hl = $oil_emt_sb_hl = 0;
    $oil_pcf_sd_hl = $oil_pcf_sb_hl = 0;
    $oil_nut_sd_hl = $oil_nut_sb_hl = 0;
    $oil_eff_sd_hl = $oil_eff_sb_hl = 0;
    $oil_fru_sd_hl = $oil_fru_sb_hl = 0;
    $oil_ttl_sd_hl = $oil_ttl_sb_hl = 0;

    $ker_cyc_sd_hl = $ker_cyc_sb_hl = 0;
    $ker_ltd_sd_hl = $ker_ltd_sb_hl = 0;
    $ker_cla_sd_hl = $ker_cla_sb_hl = 0;
    $ker_fru_sd_hl = $ker_fru_sb_hl = 0;
    $ker_ttl_sd_hl = $ker_ttl_sb_hl = 0;


    $olh_olhsd = $olh_olhsb = 0;
    foreach ($period as $date) {
      $tgl0 = $date->format("Y-m-d H:i:s");
      $tgl1 = $date->format("Y-m-d");
      $tgl2 = date('Y-m-d', strtotime('-1 day', strtotime($tgl0)));
      $tgl_loop = $date->format('Y-m-d');
      $t = 'tgl' . ltrim($date->format("d"), '0');

      foreach ($query_los as $key2 => $m2) {
        if ($m2['MILL'] == $row['MILL'] && $m2['TGL'] >= $tgl_start && $m2['TGL'] <= $tgl1) {
          $olh_olh1 = $m2['TBS_OLAH'];
          $oil_emt1 = $m2['oil_emt'];
          $oil_pcf1 = $m2['oil_pcf'];
          $oil_nut1 = $m2['oil_nut'];
          $oil_eff1 = $m2['oil_eff'];
          $oil_fru1 = $m2['oil_fru'];
          $oil_ttl1 = $m2['oil_ttl'];
          $ker_cyc1 = $m2['ker_cyc'];
          $ker_ltd1 = $m2['ker_ltd'];
          $ker_cla1 = $m2['ker_cla'];
          $ker_fru1 = $m2['ker_fru'];
          $ker_ttl1 = $m2['ker_ttl'];
        }
        if ($m2['MILL'] == $row['MILL'] && $m2['TGL'] == $tgl1) {
          $olh_olh2 = $m2['TBS_OLAH'];
          $oil_emt2 = $m2['oil_emt'];
          $oil_pcf2 = $m2['oil_pcf'];
          $oil_nut2 = $m2['oil_nut'];
          $oil_eff2 = $m2['oil_eff'];
          $oil_fru2 = $m2['oil_fru'];
          $oil_ttl2 = $m2['oil_ttl'];
          $ker_cyc2 = $m2['ker_cyc'];
          $ker_ltd2 = $m2['ker_ltd'];
          $ker_cla2 = $m2['ker_cla'];
          $ker_fru2 = $m2['ker_fru'];
          $ker_ttl2 = $m2['ker_ttl'];

          $olh_olh2 = $m2['TBS_OLAH'];
          $olh_olhsb += $m2['TBS_OLAH'];
          $olh_olhs2 = $olh_olhsb - $m2['TBS_OLAH'];
        }
      }

      $oil_emtl1 = $oil_emtl2 = 0;
      $oil_pcfl1 = $oil_pcfl2 = 0;
      $oil_nutl1 = $oil_nutl2 = 0;
      $oil_effl1 = $oil_effl2 = 0;
      $oil_frul1 = $oil_frul2 = 0;
      $oil_ttll1 = $oil_ttll2 = 0;

      $ker_cycl1 = $ker_cycl2 = 0;
      $ker_ltdl1 = $ker_ltdl2 = 0;
      $ker_clal1 = $ker_clal2 = 0;
      $ker_frul1 = $ker_frul2 = 0;
      $ker_ttll1 = $ker_ttll2 = 0;

      foreach ($arr_per_mill as $key3 => $x) {
        if ($x['MILL'] == $row['MILL'] && date('Y-m-d', strtotime($tgl2)) == $x['TGL']) {
          $oil_emtl1 = $x['oil_emt_sdl'];
          $oil_emtl2 = $x['oil_emt_sbl'];
          $oil_pcfl1 = $x['oil_pcf_sdl'];
          $oil_pcfl2 = $x['oil_pcf_sbl'];
          $oil_nutl1 = $x['oil_nut_sdl'];
          $oil_nutl2 = $x['oil_nut_sbl'];
          $oil_effl1 = $x['oil_eff_sdl'];
          $oil_effl2 = $x['oil_eff_sbl'];
          $oil_frul1 = $x['oil_fru_sdl'];
          $oil_frul2 = $x['oil_fru_sbl'];
          $oil_ttll1 = $x['oil_ttl_sdl'];
          $oil_ttll2 = $x['oil_ttl_sbl'];

          $ker_cycl1 = $x['ker_cyc_sdl'];
          $ker_cycl2 = $x['ker_cyc_sbl'];
          $ker_ltdl1 = $x['ker_ltd_sdl'];
          $ker_ltdl2 = $x['ker_ltd_sbl'];
          $ker_clal1 = $x['ker_cla_sdl'];
          $ker_clal2 = $x['ker_cla_sbl'];
          $ker_frul1 = $x['ker_fru_sdl'];
          $ker_frul2 = $x['ker_fru_sbl'];
          $ker_ttll1 = $x['ker_ttl_sdl'];
          $ker_ttll2 = $x['ker_ttl_sbl'];
        }
      }

      if (date('d', strtotime($tgl1)) == 1) {
        $olh_olhsd = $olh_olh1;
        $olh_olhs1 = $olh_olh1;
        $oil_emt_sd_hl = $oil_emt1;
        $oil_pcf_sd_hl = $oil_pcf1;
        $oil_nut_sd_hl = $oil_nut1;
        $oil_eff_sd_hl = $oil_eff1;
        $oil_fru_sd_hl = $oil_fru1;
        $oil_ttl_sd_hl = $oil_ttl1;

        $ker_cyc_sd_hl = $ker_cyc1;
        $ker_ltd_sd_hl = $ker_ltd1;
        $ker_cla_sd_hl = $ker_cla1;
        $ker_fru_sd_hl = $ker_fru1;
        $ker_ttl_sd_hl = $ker_ttl1;
      } else {
        $olh_olhsd += $olh_olh1;
        $olh_olhs1 = $olh_olhsd - $olh_olh1;
        $oil_emt_sd_hl = $oil_emtl1;
        $oil_pcf_sd_hl = $oil_pcfl1;
        $oil_nut_sd_hl = $oil_nutl1;
        $oil_eff_sd_hl = $oil_effl1;
        $oil_fru_sd_hl = $oil_frul1;
        $oil_ttl_sd_hl = $oil_ttll1;

        $ker_cyc_sd_hl = $ker_cycl1;
        $ker_ltd_sd_hl = $ker_ltdl1;
        $ker_cla_sd_hl = $ker_clal1;
        $ker_fru_sd_hl = $ker_frul1;
        $ker_ttl_sd_hl = $ker_ttll1;
      }
      if (date('d', strtotime($tgl1)) == 1) { // SDHI
        $oil_emt_sdi = $oil_emt_sd_hl;
        $oil_pcf_sdi = $oil_pcf_sd_hl;
        $oil_nut_sdi = $oil_nut_sd_hl;
        $oil_eff_sdi = $oil_eff_sd_hl;
        $oil_fru_sdi = $oil_fru_sd_hl;
        $oil_ttl_sdi = $oil_ttl_sd_hl;

        $ker_cyc_sdi = $ker_cyc_sd_hl;
        $ker_ltd_sdi = $ker_ltd_sd_hl;
        $ker_cla_sdi = $ker_cla_sd_hl;
        $ker_fru_sdi = $ker_fru_sd_hl;
        $ker_ttl_sdi = $ker_ttl_sd_hl;
      } else {
        $oil_emt_sdi = (($olh_olh1 * $oil_emt1) + ($olh_olhs1 * $oil_emt_sd_hl) == 0 || $olh_olhsd == 0) ? 0 : (($olh_olh1 * $oil_emt1) + ($olh_olhs1 * $oil_emt_sd_hl)) / $olh_olhsd;
        $oil_pcf_sdi = (($olh_olh1 * $oil_pcf1) + ($olh_olhs1 * $oil_pcf_sd_hl) == 0 || $olh_olhsd == 0) ? 0 : (($olh_olh1 * $oil_pcf1) + ($olh_olhs1 * $oil_pcf_sd_hl)) / $olh_olhsd;
        $oil_nut_sdi = (($olh_olh1 * $oil_nut1) + ($olh_olhs1 * $oil_nut_sd_hl) == 0 || $olh_olhsd == 0) ? 0 : (($olh_olh1 * $oil_nut1) + ($olh_olhs1 * $oil_nut_sd_hl)) / $olh_olhsd;
        $oil_eff_sdi = (($olh_olh1 * $oil_eff1) + ($olh_olhs1 * $oil_eff_sd_hl) == 0 || $olh_olhsd == 0) ? 0 : (($olh_olh1 * $oil_eff1) + ($olh_olhs1 * $oil_eff_sd_hl)) / $olh_olhsd;
        $oil_fru_sdi = (($olh_olh1 * $oil_fru1) + ($olh_olhs1 * $oil_fru_sd_hl) == 0 || $olh_olhsd == 0) ? 0 : (($olh_olh1 * $oil_fru1) + ($olh_olhs1 * $oil_fru_sd_hl)) / $olh_olhsd;
        $oil_ttl_sdi = (($olh_olh1 * $oil_ttl1) + ($olh_olhs1 * $oil_ttl_sd_hl) == 0 || $olh_olhsd == 0) ? 0 : (($olh_olh1 * $oil_ttl1) + ($olh_olhs1 * $oil_ttl_sd_hl)) / $olh_olhsd;

        $ker_cyc_sdi = (($olh_olh1 * $ker_cyc1) + ($olh_olhs1 * $ker_cyc_sd_hl) == 0 || $olh_olhsd == 0) ? 0 : (($olh_olh1 * $ker_cyc1) + ($olh_olhs1 * $ker_cyc_sd_hl)) / $olh_olhsd;
        $ker_ltd_sdi = (($olh_olh1 * $ker_ltd1) + ($olh_olhs1 * $ker_ltd_sd_hl) == 0 || $olh_olhsd == 0) ? 0 : (($olh_olh1 * $ker_ltd1) + ($olh_olhs1 * $ker_ltd_sd_hl)) / $olh_olhsd;
        $ker_cla_sdi = (($olh_olh1 * $ker_cla1) + ($olh_olhs1 * $ker_cla_sd_hl) == 0 || $olh_olhsd == 0) ? 0 : (($olh_olh1 * $ker_cla1) + ($olh_olhs1 * $ker_cla_sd_hl)) / $olh_olhsd;
        $ker_fru_sdi = (($olh_olh1 * $ker_fru1) + ($olh_olhs1 * $ker_fru_sd_hl) == 0 || $olh_olhsd == 0) ? 0 : (($olh_olh1 * $ker_fru1) + ($olh_olhs1 * $ker_fru_sd_hl)) / $olh_olhsd;
        $ker_ttl_sdi = (($olh_olh1 * $ker_ttl1) + ($olh_olhs1 * $ker_ttl_sd_hl) == 0 || $olh_olhsd == 0) ? 0 : (($olh_olh1 * $ker_ttl1) + ($olh_olhs1 * $ker_ttl_sd_hl)) / $olh_olhsd;
      }

      if ($olh_olh2 == 0 || $olh_olhsb == 0) { // SDBI
        $oil_emt_sbi = 0;
        $oil_pcf_sbi = 0;
        $oil_nut_sbi = 0;
        $oil_eff_sbi = 0;
        $oil_fru_sbi = 0;
        $oil_ttl_sbi = 0;
        $ker_cyc_sbi = 0;
        $ker_ltd_sbi = 0;
        $ker_cla_sbi = 0;
        $ker_fru_sbi = 0;
        $ker_ttl_sbi = 0;
      } else {
        $oil_emt_sbi = (($olh_olh2 * $oil_emt2) + ($olh_olhs2 * $oil_emtl2) == 0 || $olh_olhsb == 0) ? 0 : (($olh_olh2 * $oil_emt2) + ($olh_olhs2 * $oil_emtl2)) / $olh_olhsb;
        $oil_pcf_sbi = (($olh_olh2 * $oil_pcf2) + ($olh_olhs2 * $oil_pcfl2) == 0 || $olh_olhsb == 0) ? 0 : (($olh_olh2 * $oil_pcf2) + ($olh_olhs2 * $oil_pcfl2)) / $olh_olhsb;
        $oil_nut_sbi = (($olh_olh2 * $oil_nut2) + ($olh_olhs2 * $oil_nutl2) == 0 || $olh_olhsb == 0) ? 0 : (($olh_olh2 * $oil_nut2) + ($olh_olhs2 * $oil_nutl2)) / $olh_olhsb;
        $oil_eff_sbi = (($olh_olh2 * $oil_eff2) + ($olh_olhs2 * $oil_effl2) == 0 || $olh_olhsb == 0) ? 0 : (($olh_olh2 * $oil_eff2) + ($olh_olhs2 * $oil_effl2)) / $olh_olhsb;
        $oil_fru_sbi = (($olh_olh2 * $oil_fru2) + ($olh_olhs2 * $oil_frul2) == 0 || $olh_olhsb == 0) ? 0 : (($olh_olh2 * $oil_fru2) + ($olh_olhs2 * $oil_frul2)) / $olh_olhsb;
        $oil_ttl_sbi = (($olh_olh2 * $oil_ttl2) + ($olh_olhs2 * $oil_ttll2) == 0 || $olh_olhsb == 0) ? 0 : (($olh_olh2 * $oil_ttl2) + ($olh_olhs2 * $oil_ttll2)) / $olh_olhsb;

        $ker_cyc_sbi = (($olh_olh2 * $ker_cyc2) + ($olh_olhs2 * $ker_cycl2) == 0 || $olh_olhsb == 0) ? 0 : (($olh_olh2 * $ker_cyc2) + ($olh_olhs2 * $ker_cycl2)) / $olh_olhsb;
        $ker_ltd_sbi = (($olh_olh2 * $ker_ltd2) + ($olh_olhs2 * $ker_ltdl2) == 0 || $olh_olhsb == 0) ? 0 : (($olh_olh2 * $ker_ltd2) + ($olh_olhs2 * $ker_ltdl2)) / $olh_olhsb;
        $ker_cla_sbi = (($olh_olh2 * $ker_cla2) + ($olh_olhs2 * $ker_clal2) == 0 || $olh_olhsb == 0) ? 0 : (($olh_olh2 * $ker_cla2) + ($olh_olhs2 * $ker_clal2)) / $olh_olhsb;
        $ker_fru_sbi = (($olh_olh2 * $ker_fru2) + ($olh_olhs2 * $ker_frul2) == 0 || $olh_olhsb == 0) ? 0 : (($olh_olh2 * $ker_fru2) + ($olh_olhs2 * $ker_frul2)) / $olh_olhsb;
        $ker_ttl_sbi = (($olh_olh2 * $ker_ttl2) + ($olh_olhs2 * $ker_ttll2) == 0 || $olh_olhsb == 0) ? 0 : (($olh_olh2 * $ker_ttl2) + ($olh_olhs2 * $ker_ttll2)) / $olh_olhsb;
      }
      if ($oil_emt_sbi == 0) {
        $oil_emt_sbi = $oil_emtl2;
      } else {
        $oil_emt_sbi = $oil_emt_sbi;
      }
      if ($oil_pcf_sbi == 0) {
        $oil_pcf_sbi = $oil_pcfl2;
      } else {
        $oil_pcf_sbi = $oil_pcf_sbi;
      }
      if ($oil_nut_sbi == 0) {
        $oil_nut_sbi = $oil_nutl2;
      } else {
        $oil_nut_sbi = $oil_nut_sbi;
      }
      if ($oil_eff_sbi == 0) {
        $oil_eff_sbi = $oil_effl2;
      } else {
        $oil_eff_sbi = $oil_eff_sbi;
      }
      if ($oil_fru_sbi == 0) {
        $oil_fru_sbi = $oil_frul2;
      } else {
        $oil_fru_sbi = $oil_fru_sbi;
      }
      if ($oil_ttl_sbi == 0) {
        $oil_ttl_sbi = $oil_ttll2;
      } else {
        $oil_ttl_sbi = $oil_ttl_sbi;
      }

      if ($ker_cyc_sbi == 0) {
        $ker_cyc_sbi = $ker_cycl2;
      } else {
        $ker_cyc_sbi = $ker_cyc_sbi;
      }
      if ($ker_ltd_sbi == 0) {
        $ker_ltd_sbi = $ker_ltdl2;
      } else {
        $ker_ltd_sbi = $ker_ltd_sbi;
      }
      if ($ker_cla_sbi == 0) {
        $ker_cla_sbi = $ker_clal2;
      } else {
        $ker_cla_sbi = $ker_cla_sbi;
      }
      if ($ker_fru_sbi == 0) {
        $ker_fru_sbi = $ker_frul2;
      } else {
        $ker_fru_sbi = $ker_fru_sbi;
      }
      if ($ker_ttl_sbi == 0) {
        $ker_ttl_sbi = $ker_ttll2;
      } else {
        $ker_ttl_sbi = $ker_ttl_sbi;
      }

      array_push($arr_per_mill, array(
        'MILL' => $row['MILL'],
        'TGL' => date('Y-m-d', strtotime($tgl1)),
        'olh_olh_thi' => $olh_olh2,
        'oil_emt_thi' => $oil_emt2,
        'oil_pcf_thi' => $oil_pcf2,
        'oil_nut_thi' => $oil_nut2,
        'oil_eff_thi' => $oil_eff2,
        'oil_fru_thi' => $oil_fru2,
        'oil_ttl_thi' => $oil_ttl2,
        'ker_cyc_thi' => $ker_cyc2,
        'ker_ltd_thi' => $ker_ltd2,
        'ker_cla_thi' => $ker_cla2,
        'ker_fru_thi' => $ker_fru2,
        'ker_ttl_thi' => $ker_ttl2,

        'olh_olh_sdi' => $olh_olhsd,
        'olh_olh_sdl' => $olh_olhs1,
        'oil_emt_sdl' => $oil_emt_sdi,
        'oil_pcf_sdl' => $oil_pcf_sdi,
        'oil_nut_sdl' => $oil_nut_sdi,
        'oil_eff_sdl' => $oil_eff_sdi,
        'oil_fru_sdl' => $oil_fru_sdi,
        'oil_ttl_sdl' => $oil_ttl_sdi,
        'ker_cyc_sdl' => $ker_cyc_sdi,
        'ker_ltd_sdl' => $ker_ltd_sdi,
        'ker_cla_sdl' => $ker_cla_sdi,
        'ker_fru_sdl' => $ker_fru_sdi,
        'ker_ttl_sdl' => $ker_ttl_sdi,

        'olh_olh_sbi' => $olh_olhsb,
        'olh_olh_sbl' => $olh_olhs2,
        'oil_emt_sbl' => $oil_emt_sbi,
        'oil_pcf_sbl' => $oil_pcf_sbi,
        'oil_nut_sbl' => $oil_nut_sbi,
        'oil_eff_sbl' => $oil_eff_sbi,
        'oil_fru_sbl' => $oil_fru_sbi,
        'oil_ttl_sbl' => $oil_ttl_sbi,
        'ker_cyc_sbl' => $ker_cyc_sbi,
        'ker_ltd_sbl' => $ker_ltd_sbi,
        'ker_cla_sbl' => $ker_cla_sbi,
        'ker_fru_sbl' => $ker_fru_sbi,
        'ker_ttl_sbl' => $ker_ttl_sbi,
      ));

      foreach ($arr_per_mill as $kunc => $m) {
        if ($m['MILL'] == $row['MILL'] && $m['TGL'] == $tgl_loop) {

          foreach ($id_detail as $ndex1 => $id) {
            $x = 0;
            // OIL LOSES
            if ($id == 'CITT') {
              $CITT = $m['oil_ttl_thi'];
            } elseif ($id == 'CDTT') {
              $oil_ttl_sdi = (($m['olh_olh_thi'] * $m['oil_ttl_thi']) + ($m['olh_olh_sdl'] * $m['oil_ttl_sdl']) == 0 || $m['olh_olh_sdi'] == 0) ? 0 : (($m['olh_olh_thi'] * $m['oil_ttl_thi']) + ($m['olh_olh_sdl'] * $m['oil_ttl_sdl'])) / $m['olh_olh_sdi'];
              $CDTT = $oil_ttl_sdi;
            } elseif ($id == 'CBTT') {
              $oil_ttl_sbi = (($m['olh_olh_thi'] * $m['oil_ttl_thi']) + ($m['olh_olh_sbl'] * $m['oil_ttl_sbl']) == 0 || $m['olh_olh_sbi'] == 0) ? 0 : (($m['olh_olh_thi'] * $m['oil_ttl_thi']) + ($m['olh_olh_sbl'] * $m['oil_ttl_sbl'])) / $m['olh_olh_sbi'];
              $CBTT = $oil_ttl_sbi;
            } elseif ($id == 'CILF') {
              $CILF = $m['oil_fru_thi'];
            } elseif ($id == 'CDLF') {
              $oil_fru_sdi = (($m['olh_olh_thi'] * $m['oil_fru_thi']) + ($m['olh_olh_sdl'] * $m['oil_fru_sdl']) == 0 || $m['olh_olh_sdi'] == 0) ? 0 : (($m['olh_olh_thi'] * $m['oil_fru_thi']) + ($m['olh_olh_sdl'] * $m['oil_fru_sdl'])) / $m['olh_olh_sdi'];
              $CDLF = $oil_fru_sdi;
            } elseif ($id == 'CBLF') {
              $oil_fru_sbi = (($m['olh_olh_thi'] * $m['oil_fru_thi']) + ($m['olh_olh_sbl'] * $m['oil_fru_sbl']) == 0 || $m['olh_olh_sbi'] == 0) ? 0 : (($m['olh_olh_thi'] * $m['oil_fru_thi']) + ($m['olh_olh_sbl'] * $m['oil_fru_sbl'])) / $m['olh_olh_sbi'];
              $CBLF = $oil_fru_sbi;
            } elseif ($id == 'CIEB') {
              $CIEB = $m['oil_emt_thi'];
            } elseif ($id == 'CDEB') {
              $oil_emt_sdi = (($m['olh_olh_thi'] * $m['oil_emt_thi']) + ($m['olh_olh_sdl'] * $m['oil_emt_sdl']) == 0 || $m['olh_olh_sdi'] == 0) ? 0 : (($m['olh_olh_thi'] * $m['oil_emt_thi']) + ($m['olh_olh_sdl'] * $m['oil_emt_sdl'])) / $m['olh_olh_sdi'];
              $CDEB = $oil_emt_sdi;
            } elseif ($id == 'CBEB') {
              $oil_emt_sbi = (($m['olh_olh_thi'] * $m['oil_emt_thi']) + ($m['olh_olh_sbl'] * $m['oil_emt_sbl']) == 0 || $m['olh_olh_sbi'] == 0) ? 0 : (($m['olh_olh_thi'] * $m['oil_emt_thi']) + ($m['olh_olh_sbl'] * $m['oil_emt_sbl'])) / $m['olh_olh_sbi'];
              $CBEB = $oil_emt_sbi;
            } elseif ($id == 'CIPC') {
              $CIPC = $m['oil_pcf_thi'];
            } elseif ($id == 'CDPC') {
              $oil_pcf_sdi = (($m['olh_olh_thi'] * $m['oil_pcf_thi']) + ($m['olh_olh_sdl'] * $m['oil_pcf_sdl']) == 0 || $m['olh_olh_sdi'] == 0) ? 0 : (($m['olh_olh_thi'] * $m['oil_pcf_thi']) + ($m['olh_olh_sdl'] * $m['oil_pcf_sdl'])) / $m['olh_olh_sdi'];
              $CDPC = $oil_pcf_sdi;
            } elseif ($id == 'CBPC') {
              $oil_pcf_sbi = (($m['olh_olh_thi'] * $m['oil_pcf_thi']) + ($m['olh_olh_sbl'] * $m['oil_pcf_sbl']) == 0 || $m['olh_olh_sbi'] == 0) ? 0 : (($m['olh_olh_thi'] * $m['oil_pcf_thi']) + ($m['olh_olh_sbl'] * $m['oil_pcf_sbl'])) / $m['olh_olh_sbi'];
              $CBPC = $oil_pcf_sbi;
            } elseif ($id == 'CINT') {
              $CINT = $m['oil_nut_thi'];
            } elseif ($id == 'CDNT') {
              $oil_nut_sdi = (($m['olh_olh_thi'] * $m['oil_nut_thi']) + ($m['olh_olh_sdl'] * $m['oil_nut_sdl']) == 0 || $m['olh_olh_sdi'] == 0) ? 0 : (($m['olh_olh_thi'] * $m['oil_nut_thi']) + ($m['olh_olh_sdl'] * $m['oil_nut_sdl'])) / $m['olh_olh_sdi'];
              $CDNT = $oil_nut_sdi;
            } elseif ($id == 'CBNT') {
              $oil_nut_sbi = (($m['olh_olh_thi'] * $m['oil_nut_thi']) + ($m['olh_olh_sbl'] * $m['oil_nut_sbl']) == 0 || $m['olh_olh_sbi'] == 0) ? 0 : (($m['olh_olh_thi'] * $m['oil_nut_thi']) + ($m['olh_olh_sbl'] * $m['oil_nut_sbl'])) / $m['olh_olh_sbi'];
              $CBNT = $oil_nut_sbi;
            } elseif ($id == 'CIFE') {
              $CIFE = $m['oil_eff_thi'];
            } elseif ($id == 'CDFE') {
              $oil_eff_sdi = (($m['olh_olh_thi'] * $m['oil_eff_thi']) + ($m['olh_olh_sdl'] * $m['oil_eff_sdl']) == 0 || $m['olh_olh_sdi'] == 0) ? 0 : (($m['olh_olh_thi'] * $m['oil_eff_thi']) + ($m['olh_olh_sdl'] * $m['oil_eff_sdl'])) / $m['olh_olh_sdi'];
              $CDFE = $oil_eff_sdi;
            } elseif ($id == 'CBFE') {
              $oil_eff_sbi = (($m['olh_olh_thi'] * $m['oil_eff_thi']) + ($m['olh_olh_sbl'] * $m['oil_eff_sbl']) == 0 || $m['olh_olh_sbi'] == 0) ? 0 : (($m['olh_olh_thi'] * $m['oil_eff_thi']) + ($m['olh_olh_sbl'] * $m['oil_eff_sbl'])) / $m['olh_olh_sbi'];
              $CBFE = $oil_eff_sbi;
            }

            // KER LOSES
            if ($id == 'KILF') {
              $KILF = $m['ker_fru_thi'];
            } elseif ($id == 'KDLF') {
              $KDLF = $ker_fru_sdi;
            } elseif ($id == 'KBLF') {
              $KBLF = $ker_fru_sbi;
            } elseif ($id == 'KICF') {
              $KICF = $m['ker_cyc_thi'];
            } elseif ($id == 'KDCF') {
              $KDCF = $ker_cyc_sdi;
            } elseif ($id == 'KBCF') {
              $KBCF = $ker_cyc_sbi;
            } elseif ($id == 'KILT') {
              $KILT = $m['ker_ltd_thi'];
            } elseif ($id == 'KDLT') {
              $KDLT = $ker_ltd_sdi;
            } elseif ($id == 'KBLT') {
              $KBLT = $ker_ltd_sbi;
            } elseif ($id == 'KICB') {
              $KICB = $m['ker_cla_thi'];
            } elseif ($id == 'KDCB') {
              $KDCB = $ker_cla_sdi;
            } elseif ($id == 'KBCB') {
              $KBCB = $ker_cla_sbi;
            } elseif ($id == 'KITT') {
              $KITT = $m['ker_ttl_thi'];
            } elseif ($id == 'KDTT') {
              $KDTT = $ker_ttl_sdi;
            } elseif ($id == 'KBTT') {
              $KBTT = $ker_ttl_sbi;
            }

            $tgl_loop = $date->format('Y-m-d');
            $tgl_hari_ini = date('d', strtotime($tgl_loop));
            $t = 'tgl' . ltrim($tgl_hari_ini, '0');

            foreach ($id_detail as $kode) {
              // Siapkan data dasar
              $entry = [
                'tahun' => $tahun,
                'periode' => $bulan,
                'mill' => $row['MILL'],
                'class' => $row['CLASS'],
                'id_region' => $row['REGION'],
                'id_lokasi' => $row['LOKASI'],
                'id_detail' => $kode,
                'ket' => 'Aktual',
                $t => $$kode // Nilai dinamis berdasarkan kode, misalnya $CITT, $EFF, dll.
              ];

              // Pastikan struktur utama ada
              if (!isset($data[0])) {
                $data[0] = [
                  'tahun' => $tahun,
                  'periode' => $bulan,
                  'mill' => $row['MILL'], // Optional, bisa dari data pertama
                  'class' => $row['CLASS'],
                  'id_region' => $row['REGION'],
                  'id_lokasi' => $row['LOKASI'],
                ];
              }

              // Pastikan array untuk kode ini sudah ada
              if (!isset($data[0][$kode])) {
                $data[0][$kode] = [];
              }

              // Cek apakah kombinasi MILL, REGION, dll. sudah ada
              $found = false;
              foreach ($data[0][$kode] as &$existing) {
                if (
                  $existing['mill'] === $row['MILL'] &&
                  $existing['class'] === $row['CLASS'] &&
                  $existing['id_region'] === $row['REGION'] &&
                  $existing['id_lokasi'] === $row['LOKASI'] &&
                  $existing['id_detail'] === $kode
                ) {
                  $existing[$t] = $$kode;
                  $found = true;
                  break;
                }
              }
              unset($existing); // Hindari referensi ke variabel terakhir

              // Jika belum ditemukan, tambahkan sebagai entri baru
              if (!$found) {
                $data[0][$kode][] = $entry;
              }
            }
          }
        }
      }
    }
  }
  return $data;
}
function get_lhpp_ffa_moist_dirt($id_detail, $thn, $bi, $tgl)
{

  $tgl_hi = $thn . '-' . $bi . '-' . $tgl;
  $tgl_hi = date('Y-m-d', strtotime($tgl_hi));
  $tgl_awal_tahun = date('Y-01-01', strtotime($tgl_hi));
  $tgl_start = date('Y-m-01', strtotime($tgl_hi));
  $tgl_end = date('Y-m-d', strtotime($tgl_hi));
  $tahun = date('Y', strtotime($tgl_hi));
  $today = (int)date('d', strtotime($tgl_hi));
  $bulan = (int)$bi;
  $tahun_sekarang = date('Y');
  $conn_lhpp = mysqli_connect('192.168.7.177', 'timoria', 'Bumitama2023', 'lhpp', '3306');
  $conn_master = mysqli_connect('localhost', 'root', '', 'master_data');

  $period = new DatePeriod(new DateTime($tgl_start), new DateInterval('P1D'), new DateTime($tgl_hi . '+1 day'));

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
  $query_ffa = mysqli_query($conn_lhpp, "SELECT 
						    a.MILLCODE as MILL,
						    a.TANGGAL as TGL,
						    a.HSL_CPO,
						    a.FFA as FFC,
						    a.MOIST_HI  as MSC,
						    a.DIRT_HI AS DRC,
						    b.HSL_KER,
						    b.FFA as FFK,
						    b.MOIST_KMRN as MSK,
						    b.DIRT_KMRN as DRK
						    FROM t_hasilmutu_cpo a
						    LEFT JOIN t_hasilmutu_kernel b ON a.TANGGAL=b.TANGGAL and a.MILLCODE=b.MILLCODE
						    where a.TANGGAL between '$tgl_start' and '$tgl_end' order by a.TANGGAL ASC 
						");




  $data = [];
  $arr_per_mill = array();
  foreach ($attr_mill as $key => $row) {

    $cpo1 = $cpo2 = 0;
    $cpos1 = $cpos2 = 0;
    $ker1 = $ker2 = 0;
    $kers1 = $kers2 = 0;

    $ffc_cpo1 = $ffc_cpo2 = 0;
    $msc_cpo1 = $msc_cpo2 = 0;
    $drc_cpo1 = $drc_cpo2 = 0;
    $ffk_ker1 = $ffk_ker2 = 0;
    $msk_ker1 = $msk_ker2 = 0;
    $drk_ker1 = $drk_ker2 = 0;

    $ffc_cpo_sd_hl = $ffc_cpo_sb_hl = 0;
    $msc_cpo_sd_hl = $msc_cpo_sb_hl = 0;
    $drc_cpo_sd_hl = $drc_cpo_sb_hl = 0;
    $ffk_ker_sd_hl = $ffk_ker_sb_hl = 0;
    $msk_ker_sd_hl = $msk_ker_sb_hl = 0;
    $drk_ker_sd_hl = $drk_ker_sb_hl = 0;

    $cposd = $cposb = 0;
    $kersd = $kersb = 0;
    foreach ($period as $date) {
      $tgl0 = $date->format("Y-m-d H:i:s");
      $tgl1 = $date->format("Y-m-d");
      $tgl2 = date('Y-m-d', strtotime('-1 day', strtotime($tgl0)));
      $tgl_loop = $date->format('Y-m-d');
      $t = 'tgl' . ltrim($date->format("d"), '0');

      foreach ($query_ffa as $key2 => $m2) {
        if ($m2['MILL'] == $row['MILL'] && $m2['TGL'] >= $tgl_start && $m2['TGL'] <= $tgl1) {
          $cpo1 = $m2['HSL_CPO'];
          $ker1 = $m2['HSL_KER'];
          $ffc_cpo1 = $m2['FFC'];
          $msc_cpo1 = $m2['MSC'];
          $drc_cpo1 = $m2['DRC'];
          $ffk_ker1 = $m2['FFK'];
          $msk_ker1 = $m2['MSK'];
          $drk_ker1 = $m2['DRK'];
        }
        if ($m2['MILL'] == $row['MILL'] && $m2['TGL'] == $tgl1) {
          $cpo2 = $m2['HSL_CPO'];
          $ker2 = $m2['HSL_KER'];
          $ffc_cpo2 = $m2['FFC'];
          $msc_cpo2 = $m2['MSC'];
          $drc_cpo2 = $m2['DRC'];
          $ffk_ker2 = $m2['FFK'];
          $msk_ker2 = $m2['MSK'];
          $drk_ker2 = $m2['DRK'];
          $cposb += $m2['HSL_CPO'];
          $cpos2 = $cposb - $m2['HSL_CPO'];
          $kersb += $m2['HSL_KER'];
          $kers2 = $kersb - $m2['HSL_KER'];
        }
      }

      $ffc_cpol1 = $ffc_cpol2 = 0;
      $msc_cpol1 = $msc_cpol2 = 0;
      $drc_cpol1 = $drc_cpol2 = 0;
      $ffk_kerl1 = $ffk_kerl2 = 0;
      $msk_kerl1 = $msk_kerl2 = 0;
      $drk_kerl1 = $drk_kerl2 = 0;

      foreach ($arr_per_mill as $key3 => $x) {
        if ($x['MILL'] == $row['MILL'] && date('Y-m-d', strtotime($tgl2)) == $x['TGL']) {
          $ffc_cpol1 = $x['ffc_cpo_sdl'];
          $ffc_cpol2 = $x['ffc_cpo_sbl'];
          $msc_cpol1 = $x['msc_cpo_sdl'];
          $msc_cpol2 = $x['msc_cpo_sbl'];
          $drc_cpol1 = $x['drc_cpo_sdl'];
          $drc_cpol2 = $x['drc_cpo_sbl'];

          $ffk_kerl1 = $x['ffk_ker_sdl'];
          $ffk_kerl2 = $x['ffk_ker_sbl'];
          $msk_kerl1 = $x['msk_ker_sdl'];
          $msk_kerl2 = $x['msk_ker_sbl'];
          $drk_kerl1 = $x['drk_ker_sdl'];
          $drk_kerl2 = $x['drk_ker_sbl'];
        }
      }

      if (date('d', strtotime($tgl1)) == 1) {
        $cposd = $cpo1;
        $cpos1 = $cpo1;
        $ffc_cpo_sd_hl = $ffc_cpo1;
        $msc_cpo_sd_hl = $msc_cpo1;
        $drc_cpo_sd_hl = $drc_cpo1;

        $kersd = $ker1;
        $kers1 = $ker1;
        $ffk_ker_sd_hl = $ffk_ker1;
        $msk_ker_sd_hl = $msk_ker1;
        $drk_ker_sd_hl = $drk_ker1;
      } else {
        $cposd += $cpo1;
        $cpos1 = $cposd - $cpo1;
        $ffc_cpo_sd_hl = $ffc_cpol1;
        $msc_cpo_sd_hl = $msc_cpol1;
        $drc_cpo_sd_hl = $drc_cpol1;

        $kersd += $ker1;
        $kers1 = $kersd - $ker1;
        $ffk_ker_sd_hl = $ffk_kerl1;
        $msk_ker_sd_hl = $msk_kerl1;
        $drk_ker_sd_hl = $drk_kerl1;
      }
      if (date('d', strtotime($tgl1)) == 1) { // SDHI
        $ffc_cpo_sdi = $ffc_cpo_sd_hl;
        $msc_cpo_sdi = $msc_cpo_sd_hl;
        $drc_cpo_sdi = $drc_cpo_sd_hl;
        $ffk_ker_sdi = $ffk_ker_sd_hl;
        $msk_ker_sdi = $msk_ker_sd_hl;
        $drk_ker_sdi = $drk_ker_sd_hl;
      } else {
        $ffc_cpo_sdi = (($cpo1 * $ffc_cpo1) + ($cpos1 * $ffc_cpo_sd_hl) == 0 || $cposd == 0) ? 0 : (($cpo1 * $ffc_cpo1) + ($cpos1 * $ffc_cpo_sd_hl)) / $cposd;
        $msc_cpo_sdi = (($cpo1 * $msc_cpo1) + ($cpos1 * $msc_cpo_sd_hl) == 0 || $cposd == 0) ? 0 : (($cpo1 * $msc_cpo1) + ($cpos1 * $msc_cpo_sd_hl)) / $cposd;
        $drc_cpo_sdi = (($cpo1 * $drc_cpo1) + ($cpos1 * $drc_cpo_sd_hl) == 0 || $cposd == 0) ? 0 : (($cpo1 * $drc_cpo1) + ($cpos1 * $drc_cpo_sd_hl)) / $cposd;
        $ffk_ker_sdi = (($ker1 * $ffk_ker1) + ($kers1 * $ffk_ker_sd_hl) == 0 || $kersd == 0) ? 0 : (($ker1 * $ffk_ker1) + ($kers1 * $ffk_ker_sd_hl)) / $kersd;
        $msk_ker_sdi = (($ker1 * $msk_ker1) + ($kers1 * $msk_ker_sd_hl) == 0 || $kersd == 0) ? 0 : (($ker1 * $msk_ker1) + ($kers1 * $msk_ker_sd_hl)) / $kersd;
        $drk_ker_sdi = (($ker1 * $drk_ker1) + ($kers1 * $drk_ker_sd_hl) == 0 || $kersd == 0) ? 0 : (($ker1 * $drk_ker1) + ($kers1 * $drk_ker_sd_hl)) / $kersd;
      }

      if ($cpo2 == 0 || $cposb == 0) {
        $ffc_cpo_sdb = 0;
        $msc_cpo_sdb = 0;
        $drc_cpo_sdb = 0;
        $ffk_ker_sdb = 0;
        $msk_ker_sdb = 0;
        $drk_ker_sdb = 0;
      } else {
        $ffc_cpo_sdb = (($cpo2 * $ffc_cpo2) + ($cpos2 * $ffc_cpol2) == 0 || $cposb == 0) ? 0 : (($cpo2 * $ffc_cpo2) + ($cpos2 * $ffc_cpol2)) / $cposb;
        $msc_cpo_sdb = (($cpo2 * $msc_cpo2) + ($cpos2 * $msc_cpol2) == 0 || $cposb == 0) ? 0 : (($cpo2 * $msc_cpo2) + ($cpos2 * $msc_cpol2)) / $cposb;
        $drc_cpo_sdb = (($cpo2 * $drc_cpo2) + ($cpos2 * $drc_cpol2) == 0 || $cposb == 0) ? 0 : (($cpo2 * $drc_cpo2) + ($cpos2 * $drc_cpol2)) / $cposb;
        $ffk_ker_sdb = (($ker2 * $ffk_ker2) + ($kers2 * $ffk_kerl2) == 0 || $kersb == 0) ? 0 : (($ker2 * $ffk_ker2) + ($kers2 * $ffk_kerl2)) / $kersb;
        $msk_ker_sdb = (($ker2 * $msk_ker2) + ($kers2 * $msk_kerl2) == 0 || $kersb == 0) ? 0 : (($ker2 * $msk_ker2) + ($kers2 * $msk_kerl2)) / $kersb;
        $drk_ker_sdb = (($ker2 * $drk_ker2) + ($kers2 * $drk_kerl2) == 0 || $kersb == 0) ? 0 : (($ker2 * $drk_ker2) + ($kers2 * $drk_kerl2)) / $kersb;
      }
      if ($ffc_cpo_sdb == 0) {
        $ffc_cpo_sdb = $ffc_cpol2;
      } else {
        $ffc_cpo_sdb = $ffc_cpo_sdb;
      }
      if ($msc_cpo_sdb == 0) {
        $msc_cpo_sdb = $msc_cpol2;
      } else {
        $msc_cpo_sdb = $msc_cpo_sdb;
      }
      if ($drc_cpo_sdb == 0) {
        $drc_cpo_sdb = $drc_cpol2;
      } else {
        $drc_cpo_sdb = $drc_cpo_sdb;
      }
      if ($ffk_ker_sdb == 0) {
        $ffk_ker_sdb = $ffk_kerl2;
      } else {
        $ffk_ker_sdb = $ffk_ker_sdb;
      }
      if ($msk_ker_sdb == 0) {
        $msk_ker_sdb = $msk_kerl2;
      } else {
        $msk_ker_sdb = $msk_ker_sdb;
      }
      if ($drk_ker_sdb == 0) {
        $drk_ker_sdb = $drk_kerl2;
      } else {
        $drk_ker_sdb = $drk_ker_sdb;
      }


      array_push($arr_per_mill, array(
        'MILL' => $row['MILL'],
        'TGL' => date('Y-m-d', strtotime($tgl1)),
        'cpo_cpo_thi' => $cpo2,
        'ffc_cpo_thi' => $ffc_cpo2,
        'msc_cpo_thi' => $msc_cpo2,
        'drc_cpo_thi' => $drc_cpo2,

        'ker_ker_thi' => $ker2,
        'ffk_ker_thi' => $ffk_ker2,
        'msk_ker_thi' => $msk_ker2,
        'drk_ker_thi' => $drk_ker2,

        'cpo_cpo_sdl' => $cpos1,
        'ffc_cpo_sdl' => $ffc_cpo_sdi,
        'msc_cpo_sdl' => $msc_cpo_sdi,
        'drc_cpo_sdl' => $drc_cpo_sdi,
        'cpo_cpo_sdi' => $cposd,

        'ker_ker_sdl' => $kers1,
        'ffk_ker_sdl' => $ffk_ker_sdi,
        'msk_ker_sdl' => $msk_ker_sdi,
        'drk_ker_sdl' => $drk_ker_sdi,
        'ker_ker_sdi' => $kersd,

        'cpo_cpo_sbl' => $cpos2,
        'ffc_cpo_sbl' => $ffc_cpo_sdb,
        'msc_cpo_sbl' => $msc_cpo_sdb,
        'drc_cpo_sbl' => $drc_cpo_sdb,
        'cpo_cpo_sbi' => $cposb,

        'ker_ker_sbl' => $kers2,
        'ffk_ker_sbl' => $ffk_ker_sdb,
        'msk_ker_sbl' => $msk_ker_sdb,
        'drk_ker_sbl' => $drk_ker_sdb,
        'ker_ker_sbi' => $kersb,
      ));


      foreach ($arr_per_mill as $kunc => $m) {

        if ($m['MILL'] == $row['MILL'] && $m['TGL'] == $tgl_loop) {
          foreach ($id_detail as $ndex1 => $id) {
            $ffc_cpo_sdi = (($m['cpo_cpo_thi'] * $m['ffc_cpo_thi']) + ($m['cpo_cpo_sdl'] * $m['ffc_cpo_sdl']) == 0 || $m['cpo_cpo_sdi'] == 0) ? 0 : (($m['cpo_cpo_thi'] * $m['ffc_cpo_thi']) + ($m['cpo_cpo_sdl'] * $m['ffc_cpo_sdl'])) / $m['cpo_cpo_sdi'];
            $ffc_cpo_sbi = (($m['cpo_cpo_thi'] * $m['ffc_cpo_thi']) + ($m['cpo_cpo_sbl'] * $m['ffc_cpo_sbl']) == 0 || $m['cpo_cpo_sbi'] == 0) ? 0 : (($m['cpo_cpo_thi'] * $m['ffc_cpo_thi']) + ($m['cpo_cpo_sbl'] * $m['ffc_cpo_sbl'])) / $m['cpo_cpo_sbi'];

            $msc_cpo_sdi = (($m['cpo_cpo_thi'] * $m['msc_cpo_thi']) + ($m['cpo_cpo_sdl'] * $m['msc_cpo_sdl']) == 0 || $m['cpo_cpo_sdi'] == 0) ? 0 : (($m['cpo_cpo_thi'] * $m['msc_cpo_thi']) + ($m['cpo_cpo_sdl'] * $m['msc_cpo_sdl'])) / $m['cpo_cpo_sdi'];
            $msc_cpo_sbi = (($m['cpo_cpo_thi'] * $m['msc_cpo_thi']) + ($m['cpo_cpo_sbl'] * $m['msc_cpo_sbl']) == 0 || $m['cpo_cpo_sbi'] == 0) ? 0 : (($m['cpo_cpo_thi'] * $m['msc_cpo_thi']) + ($m['cpo_cpo_sbl'] * $m['msc_cpo_sbl'])) / $m['cpo_cpo_sbi'];

            $drc_cpo_sdi = (($m['cpo_cpo_thi'] * $m['drc_cpo_thi']) + ($m['cpo_cpo_sdl'] * $m['drc_cpo_sdl']) == 0 || $m['cpo_cpo_sdi'] == 0) ? 0 : (($m['cpo_cpo_thi'] * $m['drc_cpo_thi']) + ($m['cpo_cpo_sdl'] * $m['drc_cpo_sdl'])) / $m['cpo_cpo_sdi'];
            $drc_cpo_sbi = (($m['cpo_cpo_thi'] * $m['drc_cpo_thi']) + ($m['cpo_cpo_sbl'] * $m['drc_cpo_sbl']) == 0 || $m['cpo_cpo_sbi'] == 0) ? 0 : (($m['cpo_cpo_thi'] * $m['drc_cpo_thi']) + ($m['cpo_cpo_sbl'] * $m['drc_cpo_sbl'])) / $m['cpo_cpo_sbi'];

            $ffk_ker_sdi = (($m['ker_ker_thi'] * $m['ffk_ker_thi']) + ($m['ker_ker_sdl'] * $m['ffk_ker_sdl']) == 0 || $m['ker_ker_sdi'] == 0) ? 0 : (($m['ker_ker_thi'] * $m['ffk_ker_thi']) + ($m['ker_ker_sdl'] * $m['ffk_ker_sdl'])) / $m['ker_ker_sdi'];
            $ffk_ker_sbi = (($m['ker_ker_thi'] * $m['ffk_ker_thi']) + ($m['ker_ker_sbl'] * $m['ffk_ker_sbl']) == 0 || $m['ker_ker_sbi'] == 0) ? 0 : (($m['ker_ker_thi'] * $m['ffk_ker_thi']) + ($m['ker_ker_sbl'] * $m['ffk_ker_sbl'])) / $m['ker_ker_sbi'];

            $msk_ker_sdi = (($m['ker_ker_thi'] * $m['msk_ker_thi']) + ($m['ker_ker_sdl'] * $m['msk_ker_sdl']) == 0 || $m['ker_ker_sdi'] == 0) ? 0 : (($m['ker_ker_thi'] * $m['msk_ker_thi']) + ($m['ker_ker_sdl'] * $m['msk_ker_sdl'])) / $m['ker_ker_sdi'];
            $msk_ker_sbi = (($m['ker_ker_thi'] * $m['msk_ker_thi']) + ($m['ker_ker_sbl'] * $m['msk_ker_sbl']) == 0 || $m['ker_ker_sbi'] == 0) ? 0 : (($m['ker_ker_thi'] * $m['msk_ker_thi']) + ($m['ker_ker_sbl'] * $m['msk_ker_sbl'])) / $m['ker_ker_sbi'];

            $drk_ker_sdi = (($m['ker_ker_thi'] * $m['drk_ker_thi']) + ($m['ker_ker_sdl'] * $m['drk_ker_sdl']) == 0 || $m['ker_ker_sdi'] == 0) ? 0 : (($m['ker_ker_thi'] * $m['drk_ker_thi']) + ($m['ker_ker_sdl'] * $m['drk_ker_sdl'])) / $m['ker_ker_sdi'];
            $drk_ker_sbi = (($m['ker_ker_thi'] * $m['drk_ker_thi']) + ($m['ker_ker_sbl'] * $m['drk_ker_sbl']) == 0 || $m['ker_ker_sbi'] == 0) ? 0 : (($m['ker_ker_thi'] * $m['drk_ker_thi']) + ($m['ker_ker_sbl'] * $m['drk_ker_sbl'])) / $m['ker_ker_sbi'];


            foreach ($id_detail as $ndex1 => $id) {
              // CPO FFA
              if ($id == 'CPIF') {
                $CPIF = $m['ffc_cpo_thi'];
              } elseif ($id == 'CPDF') {
                $CPDF = $ffc_cpo_sdi;
              } elseif ($id == 'CPSF') {
                $CPSF = $ffc_cpo_sbi;
              }
              // CPO MOIST
              if ($id == 'CPIM') {
                $CPIM = $m['msc_cpo_thi'];
              } elseif ($id == 'CPDM') {
                $CPDM = $msc_cpo_sdi;
              } elseif ($id == 'CPSM') {
                $CPSM = $msc_cpo_sbi;
              }
              //  CPO DIRT
              if ($id == 'CPID') {
                $CPID = $m['drc_cpo_thi'];
              } elseif ($id == 'CPDD') {
                $CPDD = $drc_cpo_sdi;
              } elseif ($id == 'CPSD') {
                $CPSD =  $drc_cpo_sbi;
              }

              //  KER FFA
              if ($id == 'KRIF') {
                $KRIF =  $m['ffk_ker_thi'];
              } elseif ($id == 'KRDF') {
                $KRDF = $ffk_ker_sdi;
              } elseif ($id == 'KRBF') {
                $KRBF = $ffk_ker_sbi;
              }

              // KER MOIST
              if ($id == 'KRIM') {
                $KRIM = $m['msk_ker_thi'];
              } elseif ($id == 'KRDM') {
                $KRDM = $msk_ker_sdi;
              } elseif ($id == 'KRBM') {
                $KRBM = $msk_ker_sbi;
              }

              // KER DIRT
              if ($id == 'KRID') {
                $KRID = $m['drk_ker_thi'];
              } elseif ($id == 'KRDD') {
                $KRDD = $drk_ker_sdi;
              } elseif ($id == 'KRBD') {
                $KRBD =  $drk_ker_sbi;
              }
            }
            $tgl_loop = $date->format('Y-m-d');
            $tgl_hari_ini = date('d', strtotime($tgl_loop));
            $t = 'tgl' . ltrim($tgl_hari_ini, '0');

            foreach ($id_detail as $kode) {
              $entry = [
                'tahun' => $tahun,
                'periode' => $bulan,
                'mill' => $row['MILL'],
                'class' => $row['CLASS'],
                'id_region' => $row['REGION'],
                'id_lokasi' => $row['LOKASI'],
                'id_detail' => $kode,
                'ket' => 'Aktual',
                $t => $$kode
              ];

              // Pastikan struktur utama ada
              if (!isset($data[0])) {
                $data[0] = [
                  'tahun' => $tahun,
                  'periode' => $bulan,
                  'mill' => $row['MILL'],
                  'class' => $row['CLASS'],
                  'id_region' => $row['REGION'],
                  'id_lokasi' => $row['LOKASI'],
                ];
              }

              // Pastikan array untuk kode ini sudah ada
              if (!isset($data[0][$kode])) {
                $data[0][$kode] = [];
              }

              // Cek apakah kombinasi MILL, REGION, dll. sudah ada
              $found = false;
              foreach ($data[0][$kode] as &$existing) {
                if (
                  $existing['mill'] === $row['MILL'] &&
                  $existing['class'] === $row['CLASS'] &&
                  $existing['id_region'] === $row['REGION'] &&
                  $existing['id_lokasi'] === $row['LOKASI'] &&
                  $existing['id_detail'] === $kode
                ) {
                  $existing[$t] = $$kode;
                  $found = true;
                  break;
                }
              }
              unset($existing); // Hindari referensi ke variabel terakhir

              // Jika belum ditemukan, tambahkan sebagai entri baru
              if (!$found) {
                $data[0][$kode][] = $entry;
              }
            }
          }
        }
      }
    }
  }
  return $data;
}
function get_lhpp_budget($id_detail, $thn, $bi, $tgl)
{

  if ($id_detail == 'TOLH') {
    $detail = [
      'TBS_OLAH'      => ['d' =>  ['TOLH', 'TBS OLAH', 'Budget', 'Ton']],
    ];
  } elseif ($id_detail == 'TBSM') {
    $detail = [
      'TBS_TERIMA'    => ['d' =>  ['TBSM', 'TERIMA TBS', 'Budget', 'Ton']],
    ];
  }
  $tgl_hi = $thn . '-' . $bi . '-' . $tgl;
  $tgl_awal_tahun = date('Y-01-01', strtotime($tgl_hi));
  $tahun = date('Y', strtotime($tgl_hi));
  $bulan = (int)$bi;
  $tahun_sekarang = date('Y');
  $conn_lhpp = mysqli_connect('192.168.7.177', 'timoria', 'Bumitama2023', 'lhpp', '3306');
  $conn_master = mysqli_connect('localhost', 'root', '', 'master_data');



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

  $query_bgt = mysqli_query($conn_lhpp, "SELECT 
    a.MILLCODE as MILL,
    a.FMONTH as BLN,
    a.TBSINT_HI,
    a.TBSEKS_HI,
    a.CPO_HI,
    a.PK_HI,
    a.JAM_HI 
    FROM t_budget a where a.FYEAR='$tahun' and a.FMONTH='$bulan' ");
  $sebaran_harian = mysqli_query($conn_lhpp, "SELECT * FROM t_hke_daily where lyear='$tahun' and fmonth='$bulan' ");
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

    foreach ($detail as $key1 => $v) {
      foreach ($v as $key2) {
        $hasil = 0;
        foreach ($query_bgt as $key3 => $r) {
          if ($r['MILL'] == $row['MILL']) {
            $hasil = ($r['TBSINT_HI'] + $r['TBSEKS_HI']);
          }
        }
        foreach ($sebaran_harian as $nn => $x2) {
          $t = 'tgl' . $x2['fdate'];
          if ($x2['hi'] == 1 && $x2['fdate'] <= $tgl) {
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
  }
  return $data;
}
function get_lhpp_budget2($id_detail, $thn, $bi, $tgl)
{
  if ($id_detail == 'TBSI') {
    $detail = [
      'TBSINT_HI'      => ['d' =>  ['TBSI', 'TBS INTERNAL', 'Budget', 'Ton']],
    ];
  } elseif ($id_detail == 'TBSE') {
    $detail = [
      'TBSEKS_HI'    => ['d' =>  ['TBSE', 'TERIMA EKSTERNAL', 'Budget', 'Ton']],
    ];
  } elseif ($id_detail == 'CPOK') {
    $detail = [
      'CPO_HI'    => ['d' =>  ['CPOK', 'CPO', 'Budget', 'Ton']],
    ];
  } elseif ($id_detail == 'KRNL') {
    $detail = [
      'PK_HI'    => ['d' =>  ['KRNL', 'KERNEL', 'Budget', 'Ton']],
    ];
  } elseif ($id_detail == 'RSOL') {
    $detail = [
      'RSTN'    => ['d' =>  ['RSOL', 'RESTAN OLAH', 'Budget', 'Ton']],
    ];
  }
  $tgl_hi = $thn . '-' . $bi . '-' . $tgl;
  $tgl_awal_tahun = date('Y-01-01', strtotime($tgl_hi));
  $tahun = date('Y', strtotime($tgl_hi));
  $bulan = (int)$bi;
  $tahun_sekarang = date('Y');
  $conn_lhpp = mysqli_connect('192.168.7.177', 'timoria', 'Bumitama2023', 'lhpp', '3306');
  $conn_master = mysqli_connect('localhost', 'root', '', 'master_data');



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

  $query_bgt = mysqli_query($conn_lhpp, "SELECT 
    a.MILLCODE as MILL,
    a.FMONTH as BLN,
    a.TBSINT_HI,
    a.TBSEKS_HI,
    a.CPO_HI,
    a.PK_HI,
    a.JAM_HI 
    FROM t_budget a where a.FYEAR='$tahun' and a.FMONTH='$bulan' ");
  $sebaran_harian = mysqli_query($conn_lhpp, "SELECT * FROM t_hke_daily where lyear='$tahun' and fmonth='$bulan' ");
  $kapasitas = mysqli_query($conn_lhpp, "SELECT MILLCODE AS MILL, KAPASITAS_TERPASANG FROM t_mill_profile a where a.FYEAR='$tahun' and a.FMONTH='$bulan' ");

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

    foreach ($detail as $key1 => $v) {
      foreach ($v as $key2) {
        $hasil = $hasil2 = 0;
        foreach ($query_bgt as $key3 => $r) {
          if ($r['MILL'] == $row['MILL'] && $key1 != 'RSTN') {
            $hasil = $r[$key1];
          }
        }
        $tph = 0;
        foreach ($kapasitas as $key3 => $n) {
          if ($n['MILL'] == $row['MILL']) {
            $tph = $n['KAPASITAS_TERPASANG'] / 1000;
          }
        }
        foreach ($sebaran_harian as $nn => $x2) {
          $t = 'tgl' . $x2['fdate'];
          $rsol = ($x2['hi'] == 0) ? 0 : 5 * $tph;
          $hasil2 = ($x2['hi'] == 0) ? 0 : $hasil;
          if ($x2['hi'] == 1 && $x2['fdate'] <= $tgl) {
            if ($key1 == 'RSTN') {
              $data[$key] += [
                'ket' => $key2[2],
                'id_detail' => $key2[0],
                'detail' => $key2[1],
                $t => $rsol
              ];
            } else {
              $data[$key] += [
                'ket' => $key2[2],
                'id_detail' => $key2[0],
                'detail' => $key2[1],
                $t => $hasil2
              ];
            }
          }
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
