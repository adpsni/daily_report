<?php

function group($pu)
{
  if ($pu == 'BGA') {
    $group = 'BGA';
    $lokasi = $pu;
  } elseif (in_array($pu, ['KALTENG', 'KALBAR', 'RIAU'])) {
    $group = 'Provinsi';
    $lokasi = $pu;
  } elseif (substr($pu, 0, 3) == 'MDO') {
    $group = 'MDO';
    $lokasi = str_replace('MDO', 'MDO ', $pu);
  } elseif (substr($pu, 0, 3) == 'REG') {
    $group = 'Region';
    $lokasi = str_replace('REG', 'Region ', $pu);
  } else {
    // default: estate
    $group = 'Estate';
    if (strlen($pu) > 4) {
      $lokasi = substr($pu, 0, 4); // ambil 4 huruf pertama
    } else {
      $lokasi = $pu;
    }
  }

  return ['group' => $group, 'lokasi' => $lokasi];
}
function renameKeys($data)
{
  foreach ($data as $key => $value) {
    if (is_array($value)) {
      $data[$key] = renameKeys($value);
    }
  }

  if (isset($data['daily'])) {
    $newDaily = [];
    foreach ($data['daily'] as $k => $v) {
      $num = intval($k);
      $newDaily["tgl{$num}"] = $v;
    }
    $data['daily'] = $newDaily;
  }

  if (isset($data['monthly'])) {
    $newMonthly = [];
    foreach ($data['monthly'] as $k => $v) {
      $num = intval($k);
      $newMonthly["b{$num}"] = $v;
    }
    $data['monthly'] = $newMonthly;
  }

  return $data;
}

function sph_rut_oss($tahun, $type)
{
  $conn = mysqli_connect("192.168.7.175", "dna", "Bumitama2025", "master_data", "3306");

  if ($type == 'SPH') {
    $sql = "SELECT 
      b.tahun_master_blok,
      a.nama_provinsi as id_lokasi,
      a.cluster_region,
      a.class,
      a.nama_region as id_region,
      a.kelompok,
      a.status as status_region,
      CONCAT(b.estate, b.divisi) AS estate,
      SUM(b.luas) AS luas,
      SUM(b.pkk_produktif) AS jumlah_pkk
    FROM master_data.master_unit_usaha a
    INNER JOIN oss.db_blok b 
      ON CONCAT(b.estate, b.divisi) = a.nama_unit
    WHERE 
      a.kelompok='Divisi'
      AND a.status='Y'
      AND a.tahun = $tahun
      AND b.tahun_master_blok=$tahun
    GROUP BY 
      b.tahun_master_blok,
      a.nama_provinsi,
      a.cluster_region,
      a.class,
      a.nama_region,
      a.kelompok,
      a.status,
     a.nama_unit
  ";

    $data_array = mysqli_query($conn, $sql);
  } else {
    $sql = "SELECT 
      a.nama_provinsi as id_lokasi,
      a.class,
      a.nama_region as id_region,
       a.nama_unit ,
      b.estate,
      b.divisi,
      b.status, 
      b.tt,
      SUM(b.luas) AS luas
    FROM master_data.master_unit_usaha a
    INNER JOIN oss.db_blok b 
      ON CONCAT(b.estate, b.divisi) = a.nama_unit
    WHERE 
      a.kelompok='Divisi'
      AND a.status='Y'
      AND a.tahun = $tahun
      AND b.tahun_master_blok = $tahun
    GROUP BY 
      a.nama_provinsi,
      a.class,
      a.nama_region,
      b.estate,
      b.divisi,
      b.status,
      b.tt
  ";

    $result = mysqli_query($conn, $sql);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
      $data[] = $row;
    }

    $groups = [];
    foreach ($data as $row) {
      // Unique key per divisi
      $key = $row['id_lokasi'] . '|' . $row['class'] . '|' . $row['id_region'] . '|' . $row['estate'] . '|' . $row['divisi'];

      if (!isset($groups[$key])) {
        $groups[$key] = [
          'id_lokasi' => $row['id_lokasi'],
          'class'     => $row['class'],
          'id_region' => $row['id_region'],
          'divisi'    => $row['nama_unit'],
          'dummy_tsm' => 0,
          'luas_tsm'  => 0
        ];
      }

      if ($row['status'] == 'TSM') {
        $umur = $tahun - $row['tt'];
        $groups[$key]['dummy_tsm'] += $row['luas'] * $umur;
        $groups[$key]['luas_tsm'] += $row['luas'];
      }
    }

    $data_array = [];
    foreach ($groups as $g) {
      $data_array[] = [
        'id_lokasi' => $g['id_lokasi'],
        'class'     => $g['class'],
        'id_region' => $g['id_region'],
        'estate'    => $g['divisi'], // Sesuai permintaan: 'estate' => $value['divisi']
        'rut_tsm'   => $g['luas_tsm'] == 0 ? 0 : $g['dummy_tsm'] / $g['luas_tsm']
      ];
    }

    return $data_array;
  }

  return $data_array;
}
// LUAS DAN PUSINGAN PANEN


function luas_and_puspanen_oss($pu, $hi, $hl)
{
  $unit = group($pu);

  $url = 'https://dashboard.bumitama.co.id/oss/dashboard/proses/report_lhk?action=pusingan-panen'
    . '&lokasi=' . urlencode($unit['lokasi'])
    . '&group=' . urlencode($unit['group'])
    . '&curr_date=' . $hi
    . '&prev_date=' . $hl;

  // Ambil data dari API
  $response = @file_get_contents($url);
  if ($response === false) {
    die("❌ Gagal ambil data dari API\n");
  }

  $data = json_decode($response, true);
  if (!isset($data['data'])) {
    die("❌ Data tidak valid dari API\n");
  }

  $records = $data['data'];

  // ubah key daily/monthly jadi tgl/b
  foreach ($records as $i => $rec) {
    $records[$i] = renameKeys($rec);
  }

  // hasil akhir

  // type =luas_panen_aktual,pus_6,pus_7,pus_8_9,pus_9,pus_10,pus_10_up,pus_12,pus_tertinggi_ha,pus_tertinggi_hari,
  $luas_panen_aktual = [];
  $pus_9 = [];

  foreach ($records as $rec) {

    $base = [
      'id_lokasi' => $rec['provinsi'] ?? '',
      'class'      => str_replace(' ', '', $rec['mdo']) ?? '',
      'id_region'   => str_replace('Region ', 'REG', $rec['region']) ?? '',
      // 'estate'   => $rec['estate'] ?? '',
      'estate'   => $rec['divisi'] ?? '',
    ];

    // === LUAS PANEN AKTUAL ===
    if (isset($rec['luas_panen_aktual'])) {
      $row = $base;
      $target = $rec['luas_panen_aktual'];

      if (isset($target['daily'])) {
        foreach ($target['daily'] as $k => $v) {
          $row[$k] = $v;
        }
      }

      if (isset($target['monthly'])) {
        foreach ($target['monthly'] as $k => $v) {
          $row[$k] = $v;
        }
      }

      $luas_panen_aktual[] = $row;
    }

    // === PUSINGAN 9 ===
    if (isset($rec['pus_9'])) {
      $row = $base;
      $target = $rec['pus_9'];

      if (isset($target['daily'])) {
        foreach ($target['daily'] as $k => $v) {
          $row[$k] = $v;
        }
      }

      if (isset($target['monthly'])) {
        foreach ($target['monthly'] as $k => $v) {
          $row[$k] = $v;
        }
      }

      $pus_9[] = $row;
    }
  }

  return [
    'luas_panen_aktual' => $luas_panen_aktual,
    'pus_9' => $pus_9
  ];
}




function taksasi_oss($pu, $hi, $hl)
{
  // Ambil lokasi dan grup berdasarkan unit
  $unit = group($pu);

  $url = 'https://dashboard.bumitama.co.id/oss/dashboard/proses/report_lhk?action=data-taksasi'
    . '&lokasi=' . urlencode($unit['lokasi'])
    . '&group=' . urlencode($unit['group'])
    . '&curr_date=' . $hi
    . '&prev_date=' . $hl;

  // === Ambil data dari API ===
  $response = @file_get_contents($url);
  if ($response === false) {
    die("❌ Gagal ambil data dari API\n");
  }

  $data = json_decode($response, true);
  if (!isset($data['data'])) {
    die("❌ Data tidak valid dari API\n");
  }

  $records = $data['data'];

  // === Ubah key daily/monthly jadi tgl/b ===
  foreach ($records as $i => $rec) {
    $records[$i] = renameKeys($rec);
  }

  // === Inisialisasi hasil ===
  $luas_panen_normal = [];
  $luas_panen_taksasi = [];
  $jumlah_ancak = [];

  // === Proses setiap record ===
  foreach ($records as $rec) {
    $base = [
      'id_lokasi' => $rec['provinsi'] ?? '',
      'class'      => str_replace(' ', '', $rec['mdo']) ?? '',
      'id_region'   => str_replace('Region ', 'REG', $rec['region']) ?? '',
      // 'estate'   => $rec['estate'] ?? '',
      'estate'   => $rec['divisi'] ?? '',
    ];

    // fungsi bantu untuk gabungkan daily + monthly
    $mergeData = function ($base, $target) {
      $row = $base;
      if (isset($target['daily'])) {
        foreach ($target['daily'] as $k => $v) {
          $row[$k] = $v;
        }
      }
      if (isset($target['monthly'])) {
        foreach ($target['monthly'] as $k => $v) {
          $row[$k] = $v;
        }
      }
      return $row;
    };

    if (isset($rec['luas_panen_normal'])) $luas_panen_normal[] = $mergeData($base, $rec['luas_panen_normal']);
    if (isset($rec['luas_panen_taksasi'])) $luas_panen_taksasi[] = $mergeData($base, $rec['luas_panen_taksasi']);
    if (isset($rec['jumlah_ancak'])) $jumlah_ancak[] = $mergeData($base, $rec['jumlah_ancak']);
  }

  // === Return hasil ===
  return [
    'luas_panen_normal'  => $luas_panen_normal,
    'luas_panen_taksasi' => $luas_panen_taksasi,
    'jumlah_ancak'       => $jumlah_ancak,
  ];
}



function lhk_oss($pu, $hi, $hl)
{
  // Ambil lokasi dan grup berdasarkan unit
  $unit = group($pu);

  $url = 'https://dashboard.bumitama.co.id/oss/dashboard/proses/report_lhk?action=data-lhk'
    . '&lokasi=' . urlencode($unit['lokasi'])
    . '&group=' . urlencode($unit['group'])
    . '&curr_date=' . $hi
    . '&prev_date=' . $hl;

  // === Ambil data dari API ===
  $response = @file_get_contents($url);
  if ($response === false) {
    die("❌ Gagal ambil data dari API\n");
  }

  $data = json_decode($response, true);
  if (!isset($data['data'])) {
    die("❌ Data tidak valid dari API\n");
  }

  $records = $data['data'];

  // === Ubah key daily/monthly jadi tgl/b ===
  foreach ($records as $i => $rec) {
    $records[$i] = renameKeys($rec);
  }

  // === Inisialisasi hasil ===
  $janjang_panen = [];
  $restan_janjang = [];
  $restan_kg = [];
  $tk_tersedia = [];
  $tk_hadir = [];
  $tk_izin = [];
  $tk_cuti = [];
  $tk_sakit = [];
  $tk_mangkir = [];
  $tk_panen_alk = [];
  $tk_perawatan_alk = [];
  $tk_brondol = [];
  $tk_bm_tersedia = [];
  $tk_bm = [];
  $tk_basis = [];
  $dt_int_akt = [];
  $dt_eks_akt = [];

  // === Proses setiap record ===
  foreach ($records as $rec) {
    $base = [
      'id_lokasi' => $rec['provinsi'] ?? '',
      'class'      => str_replace(' ', '', $rec['mdo']) ?? '',
      'id_region'   => str_replace('Region ', 'REG', $rec['region']) ?? '',
      // 'estate'   => $rec['estate'] ?? '',
      'estate'   => $rec['divisi'] ?? '',
    ];

    // fungsi bantu untuk gabungkan daily + monthly
    $mergeData = function ($base, $target) {
      $row = $base;
      if (isset($target['daily'])) {
        foreach ($target['daily'] as $k => $v) {
          $row[$k] = $v;
        }
      }
      if (isset($target['monthly'])) {
        foreach ($target['monthly'] as $k => $v) {
          $row[$k] = $v;
        }
      }
      return $row;
    };

    if (isset($rec['janjang_panen'])) $janjang_panen[] = $mergeData($base, $rec['janjang_panen']);
    if (isset($rec['restan_janjang'])) $restan_janjang[] = $mergeData($base, $rec['restan_janjang']);
    if (isset($rec['restan_kg'])) $restan_kg[] = $mergeData($base, $rec['restan_kg']);
    if (isset($rec['tk_tersedia'])) $tk_tersedia[] = $mergeData($base, $rec['tk_tersedia']);
    if (isset($rec['tk_hadir'])) $tk_hadir[] = $mergeData($base, $rec['tk_hadir']);
    if (isset($rec['tk_izin'])) $tk_izin[] = $mergeData($base, $rec['tk_izin']);
    if (isset($rec['tk_cuti'])) $tk_cuti[] = $mergeData($base, $rec['tk_cuti']);
    if (isset($rec['tk_sakit'])) $tk_sakit[] = $mergeData($base, $rec['tk_sakit']);
    if (isset($rec['tk_mangkir'])) $tk_mangkir[] = $mergeData($base, $rec['tk_mangkir']);
    if (isset($rec['tk_panen_alk'])) $tk_panen_alk[] = $mergeData($base, $rec['tk_panen_alk']);
    if (isset($rec['tk_perawatan_alk'])) $tk_perawatan_alk[] = $mergeData($base, $rec['tk_perawatan_alk']);
    if (isset($rec['tk_brondol'])) $tk_brondol[] = $mergeData($base, $rec['tk_brondol']);
    if (isset($rec['tk_bm_tersedia'])) $tk_bm_tersedia[] = $mergeData($base, $rec['tk_bm_tersedia']);
    if (isset($rec['tk_bm'])) $tk_bm[] = $mergeData($base, $rec['tk_bm']);
    if (isset($rec['tk_basis'])) $tk_basis[] = $mergeData($base, $rec['tk_basis']);
    if (isset($rec['dt_int_akt'])) $dt_int_akt[] = $mergeData($base, $rec['dt_int_akt']);
    if (isset($rec['dt_eks_akt'])) $dt_eks_akt[] = $mergeData($base, $rec['dt_eks_akt']);
  }

  // === Return hasil ===
  return [
    'janjang_panen'    => $janjang_panen,
    'restan_janjang'   => $restan_janjang,
    'restan_kg'        => $restan_kg,
    'tk_tersedia'      => $tk_tersedia,
    'tk_hadir'         => $tk_hadir,
    'tk_izin'          => $tk_izin,
    'tk_cuti'          => $tk_cuti,
    'tk_sakit'         => $tk_sakit,
    'tk_mangkir'       => $tk_mangkir,
    'tk_panen_alk'     => $tk_panen_alk,
    'tk_perawatan_alk' => $tk_perawatan_alk,
    'tk_brondol'       => $tk_brondol,
    'tk_bm_tersedia'   => $tk_bm_tersedia,
    'tk_bm'            => $tk_bm,
    'tk_basis'         => $tk_basis,
    'dt_int_akt'       => $dt_int_akt,
    'dt_eks_akt'       => $dt_eks_akt,
  ];
}

function pus_blok_oss($pu, $hi, $hl)
{
  $unit = group($pu);
  $url = 'https://dashboard.bumitama.co.id/oss/dashboard/proses/report_lhk?action=export-pusingan'
    . '&lokasi=' . urlencode($unit['lokasi'])
    . '&group=' . urlencode($unit['group'])
    . '&curr_date=' . $hi
    . '&prev_date=' . $hl;

  // ambil data dari API
  $response = @file_get_contents($url);
  if ($response === false) {
    die("❌ Gagal ambil data dari API\n");
  }

  $data = json_decode($response, true);
  if (!isset($data['data'])) {
    die("❌ Data tidak valid dari API\n");
  }

  $records = $data['data'];

  // ubah semua key daily/monthly ke tgl/b
  foreach ($records as $i => $rec) {
    $records[$i] = renameKeys($rec);
  }


  $aktual = [];
  $umur = [];

  foreach ($records as $rec) {
    $base = [
      'provinsi' => $rec['provinsi'] ?? '',
      'mdo' => $rec['mdo'] ?? '',
      'region' => $rec['region'] ?? '',
      'estate' => $rec['estate'] ?? '',
      'divisi' => $rec['divisi'] ?? '',
      'blok' => $rec['blok'] ?? '',
      'kadvel' => $rec['kadvel'] ?? '',
      'luas_tanam' => $rec['luas_tanam'] ?? '',
      'luas_panen' => $rec['luas_panen'] ?? '',
      'tahun_tanam' => $rec['tahun_tanam'] ?? '',
      'month' => $rec['month'] ?? '',
      'year' => $rec['year'] ?? '',
    ];

    // gabungkan aktual_luas_panen
    if (isset($rec['aktual_luas_panen'])) {
      $aktual[] = array_merge($base, $rec['aktual_luas_panen']);
    }

    // gabungkan umur_pusingan
    if (isset($rec['umur_pusingan'])) {
      $umur[] = array_merge($base, $rec['umur_pusingan']);
    }
  }

  return [
    'aktual_luas_panen' => $aktual,
    'umur_pusingan' => $umur
  ];
}

function produksi_tbs_oss($pu, $hi, $hl)
{
  // Ambil lokasi dan grup berdasarkan unit
  $unit = group($pu);

  $url = 'https://dashboard.bumitama.co.id/oss/dashboard/proses/report_lhk?action=produksi-tbs'
    . '&lokasi=' . urlencode($unit['lokasi'])
    . '&group=' . urlencode($unit['group'])
    . '&curr_date=' . $hi
    . '&prev_date=' . $hl;

  // === Ambil data dari API ===
  $response = @file_get_contents($url);
  if ($response === false) {
    die("❌ Gagal ambil data dari API\n");
  }

  $data = json_decode($response, true);
  if (!isset($data['data'])) {
    die("❌ Data tidak valid dari API\n");
  }

  $records = $data['data'];

  // === Ubah key daily/monthly jadi tgl/b ===
  foreach ($records as $i => $rec) {
    $records[$i] = renameKeys($rec);
  }

  // === Inisialisasi hasil ===
  $janjang_kirim = [];
  $aktual_produksi = [];
  $aktual_produksi_tl = [];
  $budget_produksi = [];

  // === Proses setiap record ===
  foreach ($records as $rec) {
    $base = [
      'id_lokasi' => $rec['provinsi'] ?? '',
      'class'      => str_replace(' ', '', $rec['mdo']) ?? '',
      'id_region'   => str_replace('Region ', 'REG', $rec['region']) ?? '',
      // 'estate'   => $rec['estate'] ?? '',
      'estate'   => $rec['divisi'] ?? '',
    ];

    // fungsi bantu untuk gabungkan daily + monthly
    $mergeData = function ($base, $target) {
      $row = $base;
      if (isset($target['daily'])) {
        foreach ($target['daily'] as $k => $v) {
          $row[$k] = $v;
        }
      }
      if (isset($target['monthly'])) {
        foreach ($target['monthly'] as $k => $v) {
          $row[$k] = $v;
        }
      }
      return $row;
    };

    if (isset($rec['janjang_kirim'])) $janjang_kirim[] = $mergeData($base, $rec['janjang_kirim']);
    if (isset($rec['aktual_produksi'])) $aktual_produksi[] = $mergeData($base, $rec['aktual_produksi']);
    if (isset($rec['aktual_produksi_tl'])) $aktual_produksi_tl[] = $mergeData($base, $rec['aktual_produksi_tl']);
    if (isset($rec['budget_produksi'])) $budget_produksi[] = $mergeData($base, $rec['budget_produksi']);
  }

  // === Return hasil ===
  return [
    'janjang_kirim'  => $janjang_kirim,
    'aktual_produksi' => $aktual_produksi,
    'aktual_produksi_tl'       => $aktual_produksi_tl,
    'budget_produksi'       => $budget_produksi,
  ];
}
// $data = taksasi_oss('BAGE1', '2025-10-06', '2025-10-05', 'luas_panen_taksasi');
// print_r($data['luas_panen_taksasi']);
