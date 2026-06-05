<?php include 'index.php';
include 'fungsi.php';
$time_sekarang = time();
if (isset($_POST['pi']) == '') {
  $pi = '';
} else {
  $pi = $_POST['pi'];
}
if (isset($_POST['pl']) == '') {
  $pl = '';
} else {
  $pl = $_POST['pl'];
}
?>
<link rel="stylesheet" href="../include/select2/css/select2.min.css">
<link rel="stylesheet" href="../include/select2-bootstrap4-theme/select2-bootstrap4.min.css">
<script src="../include/select2/js/select2.full.min.js"></script>

<link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
<style type="text/css">
  div.ui-datepicker {
    font-size: 16px;
    text-align: center;
  }
</style>
<main id="main" class="main">
  <div id="zoom_content">
    <div class="pagetitle">
      <h1>Kalkulasi Data WB</h1>
    </div>

    <div class="row">
      <div class="col-lg-12">
        <form class="row g-2" method="POST">
          <div class="col-md-6">
            <div class="input-group">
              <span class="input-group-text" id="inputGroupPrepend2">Start date</span>
              <input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
              <span class="input-group-text" id="inputGroupPrepend2">End date</span>
              <input type="text" name="pl" id="pl" class="form-select" value="<?php echo $pl ?>" maxlength="10" readonly />
            </div>
          </div>


          <div class="col-2">
            <button id="aksi" class="btn btn-primary">Kalkulasi</button>
          </div>
          <div class="col-md-1">
            <button class="btn btn-warning" type="button" id="load" style="display:none" disabled>
              <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
              Proses...
            </button>
          </div>
        </form>
      </div>
    </div>
    <br>
    <!-- ============================================================== -->
    <div id="get" class="progress-bar" role="progressbar" style="width:800px;height:30px;
        border-radius: 2em; 
        border: 1px solid #089975; 
        box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); 
        padding: 1px; 
        color: white; 
        font-size: 20px; 
        background-color:#ffffff;
        vertical-align: middle"></div>
    <div id="get_isi" class="mb-5"></div>

    <div id="progress" class="progress-bar" role="progressbar" style="width:800px;height:30px;
        border-radius: 2em; 
        border: 1px solid #089975; 
        box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); 
        padding: 1px; 
        color: white; 
        font-size: 20px; 
        vertical-align: middle"></div>
    <div id="isian"></div>

  </div>
</main>
<?php

// Endpoint login API
$login_url = 'http://btec.bumitama.com:5005/api/token';
$data = [
  'username' => 'kanban',
  'password' => '12345'
];
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $login_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
  'Content-Type: application/json',
]);
$response = curl_exec($ch);
if (curl_errno($ch)) {
  echo 'cURL Error: ' . curl_error($ch);
  curl_close($ch);
  exit;
}
curl_close($ch);
$response_data = json_decode($response, true);
if (isset($response_data['token'])) {
  $token = $response_data['token'];
} else {
  echo "Login gagal. Respons: $response\n";
}


$conn_carlog = mysqli_connect('localhost', 'root', '', 'doc_carlog');
$conn_master = mysqli_connect('localhost', 'root', '', 'master_data');
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  date_default_timezone_set('Asia/Jakarta');
  if (isset($_POST['pi'])) {
    $pi = $_POST['pi'];
  }
  if (isset($_POST['pl'])) {
    $pl = $_POST['pl'];
  }

  $day1 = substr($pi, 0, 2);
  $day2 = substr($pl, 0, 2);
  $bi = substr($pi, 3, 2);
  $thn = substr($pi, 6, 4);
  if (substr($day1, 0, 1) == 0) {
    $hi = substr($day1, 1);
  } else {
    $hi = $day1;
  }
  if (substr($day2, 0, 1) == 0) {
    $hl = substr($day2, 1);
  } else {
    $hl = $day2;
  }
  $tahun = (int)date('Y', strtotime($pi));

  $master_blok = mysqli_query($conn_carlog, "SELECT estate, divisi, SUBSTR(blok, 1, 3) AS blok 
    from db_blok GROUP BY estate, divisi, SUBSTR(blok, 1, 3)
    ORDER BY estate, divisi, SUBSTR(blok, 1, 3) ");
  $master_blok_arr = array();
  while ($row = mysqli_fetch_array($master_blok)) {
    $key = $row['estate'] . '_' . $row['blok'];
    $master_blok_arr[$key] = $row['divisi'];
  }

  $db_unit = mysqli_query($conn_carlog, "SELECT * from db_unit WHERE (CODE_GROUP='DIVISI' or CODE_GROUP='ESTATE')");
  $db_unit2 = mysqli_query($conn_carlog, "SELECT * from db_unit WHERE CODE_GROUP='ESTATE'");
  $db_hasil = mysqli_query($conn_master, "SELECT * from master_unit_usaha where kelompok='ESTATE' AND tahun='$tahun' ");
  // $db_hasil = mysqli_query($conn, 'select * from db_region');
  $per_mill = array();
  $mill_load = mysqli_query($conn_master, "SELECT 
    nama_unit, 
    nama_area_lama as area, 
    nama_region_lama as region, 
    nama_provinsi as lokasi 
    FROM master_unit_usaha 
    WHERE kelompok='MILL' and tahun='$tahun' order by id_region  ");
  // $mill_load = mysqli_query($conn, "SELECT nama_region, ar, rg, lokasi FROM db_region WHERE rank='MILL' order by nama_region  ");

  $code_unit = [];
  $code_wb = [];
  foreach ($db_unit as $k => $row) {
    if ($row['CODE_GROUP'] == 'DIVISI') {
      $code_unit[$k] = $row['CODE_UNIT'];
    } elseif ($row['CODE_GROUP'] == 'ESTATE') {
      $code_wb[$k] = $row['CODE_WB'];
    }
  }
  $start = microtime(true);
  $start_get = microtime(true);
  // TBS INTERNAL
  $data = [];
  $key = 0;
  for ($i = $hi; $i <= $hl; $i++) {
    $insertTanggal = $i . '/' . $bi . '/' . $thn;
    $tgl_post = $thn . '-' . $bi . '-' . $i;
    $date_loop = date('Y-m-d', strtotime($tgl_post));
    $tgl = 'tgl' . (int)date('d', strtotime($date_loop));
    $tahun = (int)date('Y', strtotime($date_loop));
    $periode = (int)date('m', strtotime($date_loop));
    $day = (int)date('d', strtotime($date_loop));
    //==================================================================
    $tgl_odata = date('Ymd', strtotime($date_loop));
    $arr_row = [0, 100, 200, 300, 400, 500];
    $top = 100;

    $data[$key] = ['tanggal' => $date_loop];
    $count_mill = mysqli_num_rows($mill_load);
    $long = 0;

    foreach ($mill_load as $key1 => $val) {
      $long++;
      $print_mill = $val['nama_unit'];
      $id_area = $val['area'];
      $id_region = $val['region'];
      $id_lokasi = $val['lokasi'];

      // AFFILIATE
      $combine_detail = [];
      $mh_odata = curl_multi_init();
      $odata_handles = [];

      foreach ($arr_row as $skip) {
        $base_url = "https://sparta-prd.azurewebsites.net/odata/WeightBridges?";
        $select = "\$select=DocumentDate,DeliveryDocumentDate,DocumentNumber,WeightNetto";
        $filter = "\$filter=IDocumentDate eq $tgl_odata and IsActive eq true and WBPlant/Code eq '$print_mill' and TBSType eq 'TBSInternal' and PlantAffiliateId ne null";
        $expand = "\$expand=Plant(\$select=Code,Name),PlantAffiliate(\$select=Code,Name),Division(\$select=Code,Name),WeightBridgeDetails(\$select=QtyFruitBunch,QtyBjr;\$Expand=Block(\$Select=Code;\$Expand=BlockAffiliate(\$Select=Code;\$Expand=Division(\$Select=Code))))";
        $paging = "&\$skip={$skip}&\$top={$top}";

        // Combine URL and encode spaces properly
        $url = $base_url . $select . "&" . $filter . "&" . $expand . $paging;
        $url = str_replace(' ', '%20', $url);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_USERPWD, "bumitama:P@ssw0rd123");
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
          'Content-Type: application/json',
          'Accept: application/json'
        ]);

        curl_multi_add_handle($mh_odata, $ch);
        $odata_handles[$print_mill . '_' . $skip] = $ch;
      }
      $running = null;
      do {
        $status = curl_multi_exec($mh_odata, $running);
        if ($running) {
          curl_multi_select($mh_odata); // Mencegah 100% CPU Usage (CPU Leak)
        }
      } while ($running && $status == CURLM_OK);

      // Proses hasil respon OData
      foreach ($odata_handles as $handle_key => $ch) {
        $parts = explode('_', $handle_key);
        $current_mill = $parts[0];

        $response = curl_multi_getcontent($ch);
        $data_json = json_decode($response, true);
        curl_multi_remove_handle($mh_odata, $ch);
        curl_close($ch);

        if (isset($data_json['value']) && is_array($data_json['value'])) {
          foreach ($data_json['value'] as $val) {
            $afiliasi = isset($val['PlantAffiliate']['Code']) ? $val['PlantAffiliate']['Code'] : '';
            if ($afiliasi == '') {
              continue;
            }
            if (isset($val['WeightBridgeDetails']) && is_array($val['WeightBridgeDetails']) && count($val['WeightBridgeDetails']) > 0) {
              foreach ($val['WeightBridgeDetails'] as $det) {
                $plant      = isset($val['Plant']['Code']) ? $val['Plant']['Code'] : '';
                $blok       = isset($det['Block']['Code']) ? $det['Block']['Code'] : '';
                $blok_afiliasi = isset($det['Block']['BlockAffiliate']['Code']) ? $det['Block']['BlockAffiliate']['Code'] : '';
                $blok_to_use = ($afiliasi != '' && $blok_afiliasi != '') ? $blok_afiliasi : $blok;

                $divisi = '';
                $search_estate = ($afiliasi != '') ? $afiliasi : $plant;
                $key_blok = $search_estate . '_' . substr($blok_to_use, 0, 3);

                // Pencarian Hash Map O(1) (Tanpa perlu looping ribuan kali)
                if (isset($master_blok_arr[$key_blok])) {
                  $divisi = $master_blok_arr[$key_blok];
                }

                $data_affiliate = array();
                $data_affiliate['millcode']       = $current_mill;
                $data_affiliate['ticketnO2']      = isset($val['DocumentNumber']) ? trim($val['DocumentNumber']) : '';
                $data_affiliate['unitSPB']        = $plant;
                $data_affiliate['unitcode']       = ($afiliasi != '') ? $afiliasi : $plant;
                $data_affiliate['unit_afiliasi']  = $afiliasi;
                $data_affiliate['divcode']        = isset($val['Division']['Code']) ? $val['Division']['Code'] : '';
                $data_affiliate['div_afiliasi']   = $divisi;

                $data_affiliate['blok']           = $blok_to_use;
                $data_affiliate['tgl_masuk']      = isset($val['DocumentDate']) ? date('d-m-Y', strtotime($val['DocumentDate'])) : '';
                $data_affiliate['jam_masuk']      = isset($val['DocumentDate']) ? date('H:i:s', strtotime($val['DocumentDate'])) : '';
                $data_affiliate['tgl_keluar']     = isset($val['DeliveryDocumentDate']) ? date('d-m-Y', strtotime($val['DeliveryDocumentDate'])) : '';
                $data_affiliate['jam_keluar']     = isset($val['DeliveryDocumentDate']) ? date('H:i:s', strtotime($val['DeliveryDocumentDate'])) : '';

                $data_affiliate['jmlhjjg']        = isset($det['QtyFruitBunch']) ? $det['QtyFruitBunch'] : 0;
                $data_affiliate['bjr']            = isset($det['QtyBjr']) ? number_format((float)$det['QtyBjr'], 2) : '0.00';
                $data_affiliate['netto']          = isset($val['WeightNetto']) ? $val['WeightNetto'] : 0;

                array_push($combine_detail, $data_affiliate);
              }
            }
          }
        }
      }
      curl_multi_close($mh_odata);

      // // OPTIMASI: Kelompokkan $combine_detail berdasarkan No. Tiket agar pencarian BTEC sangat cepat!
      $combine_detail_map = array();
      foreach ($combine_detail as $row) {
        $tiket = trim($row['ticketnO2']);
        if (!isset($combine_detail_map[$tiket])) {
          $combine_detail_map[$tiket] = array(
            'unit_afiliasi' => $row['unit_afiliasi'],
            'div_afiliasi' => $row['div_afiliasi'],
            'list_blok' => array()
          );
        }
        if (trim($row['blok']) != '') {
          $combine_detail_map[$tiket]['list_blok'][] = trim($row['blok']);
        }
      }
      // END AFFILIATE


      $data[$key]['internal'][$key1] = ['insertTanggal' => $insertTanggal, 'tahun' => $tahun, 'periode' => $periode, 'day' => $day, 'tgl_string' => $tgl, 'transaksi' => $date_loop, 'print_mill' => $print_mill];
      // INTERNAL
      // === CURL MULTI untuk INTERNAL & EKSTERNAL ===
      $mh_btec = curl_multi_init();
      $headers = ['Authorization: Bearer ' . $token];

      $btechInt = curl_init();
      curl_setopt($btechInt, CURLOPT_URL, 'http://btec.bumitama.com:5005/api/getdailyreport/internal/' . $date_loop . '/' . $print_mill);
      curl_setopt($btechInt, CURLOPT_RETURNTRANSFER, 1);
      curl_setopt($btechInt, CURLOPT_HTTPHEADER, $headers);
      curl_multi_add_handle($mh_btec, $btechInt);

      $btechExt = curl_init();
      curl_setopt($btechExt, CURLOPT_URL, 'http://btec.bumitama.com:5005/api/getdailyreport/eksternal/' . $date_loop . '/' . $print_mill);
      curl_setopt($btechExt, CURLOPT_RETURNTRANSFER, 1);
      curl_setopt($btechExt, CURLOPT_HTTPHEADER, $headers);
      curl_multi_add_handle($mh_btec, $btechExt);

      // Execute both in parallel
      $running = null;
      do {
        curl_multi_exec($mh_btec, $running);
        curl_multi_select($mh_btec);
      } while ($running > 0);

      // Get content
      $response1 = curl_multi_getcontent($btechInt);
      $response2 = curl_multi_getcontent($btechExt);

      // Close handles
      curl_multi_remove_handle($mh_btec, $btechInt);
      curl_multi_remove_handle($mh_btec, $btechExt);
      curl_multi_close($mh_btec);
      curl_close($btechInt);
      curl_close($btechExt);

      // Decode
      $result_btec_internal = json_decode($response1, true);
      $result_btec_eksternal = json_decode($response2, true);


      $count = count($result_btec_internal);
      if ($count > 0) {
        $udt = 0;
        foreach ($result_btec_internal as $key2 => $v0) {
          $ticketnO2 = $v0['ticketnO2'];
          $udt++;
          $unit_code = substr($v0['unitcode'], 0, 4);
          if (strlen($unit_code) == 4 and substr($v0['dateout'], 0, 10) == $date_loop) {
            $tgl_btec = substr($v0['dateout'], 0, 10);
            $div_btec = $unit_code . $v0['divcode'];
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



            // if (strlen($v0['spbno']) > 15) {
            //   $parts = explode('/', $v0['spbno']);
            //   if (count($parts) >= 3) {
            //     $hasil = $parts[1] . substr($parts[2], 1, 2);
            //     if (in_array($hasil, $code_unit)) {
            //       $estate = $hasil;
            //     } else {
            //       $estate = $div_data;
            //     }
            //   }
            // } elseif (strlen($v0['spbno']) == 15) {
            //   $start = strcspn($v0['spbno'], 'ABCDEFGHIJKLMNOPQRSTUVWXYZ');
            //   if ($start !== strlen($v0['spbno'])) {
            //     $letters = substr($v0['spbno'], $start, strspn(substr($v0['spbno'], $start), 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'));
            //     $remaining = substr($v0['spbno'], $start + strlen($letters));
            //     if (preg_match('/[1-9]/', $remaining, $digitMatch)) {
            //       $hasil = $letters . $digitMatch[0];
            //       if (in_array($hasil, $code_unit)) {
            //         $estate = $hasil;
            //       } else {
            //         $estate = $div_data;
            //       }
            //     }
            //   }
            // } else {
            //   $estate = $div_data;
            // }
            $estate = $div_data;

            foreach ($db_hasil as $row_hsl) {
              if ($row_hsl['nama_unit'] == substr($div_data, 0, 4)) {
                $id_area = $row_hsl['nama_area_lama'];
                $id_region = $row_hsl['nama_region_lama'];
                $id_lokasi = $row_hsl['nama_provinsi'];
                $status = ''; //$row_hsl['reg']; // INTI/PLASMA
                $traksi_est = ''; //$row_hsl['traksi'];
              }
            }

            if (substr($v0['vehnocode'], 0, 2) == 'DT' || substr($v0['vehnocode'], 4, 2) == 'LT' || substr($v0['vehnocode'], 4, 2) == 'DT' || substr($v0['vehnocode'], 0, 2) == 'LT' || substr($v0['vehnocode'], 0, 2) == 'PM' || substr($v0['vehnocode'], 4, 2) == 'PM') {
              $int_ext = 'I';
            } else {
              $int_ext = 'E';
            }
            // var_dump('Get : ' . $udt . ' to ' . $count . ' => ' . $date_loop . ' | ' . $v0['millcode'] . ' => ' . substr($v0['ticketnO2'], 0, 11) . ' => ' . $v0['dateout']);
            //A1424127995
            $weI1ST = ($v0['weI1ST'] / 1000);
            $weI2ND = ($v0['weI2ND'] / 1000);
            $netto = ($v0['netto'] / 1000);
            $last_update = date('Y-m-d H:i:s');

            // ADD AFFILIATE
            $tiket_key = trim($v0['ticketnO2']);
            $affiliate = $v0['unitcodE_AFFILIATE'];
            $div_afiliasi = '';

            if (isset($combine_detail_map[$tiket_key])) {
              if (empty($affiliate)) {
                $affiliate = $combine_detail_map[$tiket_key]['unit_afiliasi'];
              }
              $div_afiliasi = $combine_detail_map[$tiket_key]['div_afiliasi'];
            }

            if (strlen($affiliate) > 0) {
              if ($div_afiliasi !== '') {
                $estate_spb = $affiliate . intval($div_afiliasi);
              } else {
                $estate_spb = $affiliate . intval($v0['divcode']);
              }
            } else {
              $estate_spb = $estate;
            }

            $data[$key]['internal'][$key1]['data'][$key2] = [
              'ticket' => $v0['ticketnO2'],
              'nospb' => $v0['spbno'],
              'transaksi' => $date_loop,
              'datein' => $v0['datein'],
              'dateout' => $v0['dateout'],
              'mill' => $v0['millcode'],
              'traksi' => $traksi_est,
              'estate' => $estate_spb,
              'estate_spb' => $estate,
              'affiliasi' => (strlen($affiliate) > 0) ? $affiliate . intval($div_afiliasi) : '',
              'status' => $status,
              'id_area' => $id_area,
              'id_region' => $id_region,
              'id_lokasi' => $id_lokasi,
              'kendaraan' => $v0['vehnocode'],
              'driver' => $v0['driver'],
              'jjg' => $v0['jmlhjjg'],
              'brondolan' => $v0['brondolan'],
              'wei1st' => $weI1ST,
              'wei2nd' => $weI2ND,
              'netto' => $netto,
              'pt' => $v0['trpname'],
              'int_ext' => $int_ext,
              'jam' => $jam,
              'status_wb' => $v0['status'],
              'last_update' => $last_update
            ];

            $pt = intval($long / $count_mill * 100) . '%';
            echo '<script language="javascript">
      document.getElementById("get").innerHTML="<div style=\"width: ' . $pt . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px; color: white; font-size: 15px; vertical-align: middle;height:25px; background-color:#027022;\">' . $pt . '</div>";   
      document.getElementById("get_isi").innerHTML="GET BTEC INTERNAL ' .  $date_loop . ' : ' . $v0['millcode'] . ' => ' . $udt . ' dari ' . $count . ' ";
      </script>';
          } else {
            // var_dump(strlen($v0['unitcode']) . '== 4 and' . substr($v0['dateout'], 0, 10) . ' == ' . $date_loop);
          }
        }
      }

      $tonase = 0;
      foreach ($result_btec_eksternal as $key2 => $v0) {
        if (substr($v0['dateout'], 0, 10) == $date_loop && $v0['unirc'] != 'REG04') {
          $tonase += $v0['netto'] / 1000;
        }
      }
      // var_dump('Get : ' . $print_mill . ' Tgl ' . $date_loop . ' Tonase ' . $tonase);
      $data[$key]['eksternal'][$key1] = [
        'insertTanggal' => $insertTanggal,
        'tgl_string' => $tgl,
        'tahun' => $tahun,
        'periode' => $periode,
        'mill' => $print_mill,
        'id_area' => $id_area,
        'id_region' => $id_region,
        'id_lokasi' => $id_lokasi,
        'detail' => 'TBS Eksternal',
        $tgl => $tonase

      ];
      $pt = intval($long / $count_mill * 100) . '%';
      echo '<script language="javascript">
document.getElementById("get").innerHTML="<div style=\"width: ' . $pt . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px; color: white; font-size: 15px; vertical-align: middle;height:25px; background-color:#027022;\">' . $pt . '</div>";   
document.getElementById("get_isi").innerHTML="GET BTEC EKSTERNAL ' .  $date_loop . ' : ' . $print_mill . ' => '  . $long . ' dari ' . $count_mill . ' ";
</script>';
    }
    $key++;
  }

  $end_time = microtime(true);
  $execution_time = $end_time - $start_get;
  $minutes = floor($execution_time / 60);
  $seconds = $execution_time % 60;
  $time_message = "Proses GET DATA selesai dalam $minutes:" . sprintf('%02d', round($seconds)) . " detik.";
  echo "<script>document.getElementById('get_isi').innerHTML=('$time_message');</script>";

  //================================================================== PROSES INSERT
  $start_exec = microtime(true);

  // INSERT db_produksi_btec
  foreach ($data as $value) {
    foreach ($value['internal'] as $val) {

      $delete = mysqli_query($conn, "DELETE FROM db_produksi_btec where transaksi='$val[transaksi]' and mill='$val[print_mill]' ");

      if (isset($val['data'])) {
        $length = 0;
        $count_btec_internal = count($val['data']);
        foreach ($val['data'] as $row) {
          $length++;
          $nama_supir = str_replace("'", "!", $row['driver']);
          $send = mysqli_query($conn, "INSERT INTO db_produksi_btec SET
      ticket='$row[ticket]',
      nospb='$row[nospb]',
      transaksi='$row[transaksi]',
      datein='$row[datein]',
      dateout='$row[dateout]',
      mill='$row[mill]',
      traksi='$row[traksi]',
      estate='$row[estate]',
    estate_spb = '$row[estate_spb]',
    affiliasi = '$row[affiliasi]',
      status='$row[status]',
      id_area='$row[id_area]',
      id_region='$row[id_region]',
      id_lokasi='$row[id_lokasi]',
      kendaraan='$row[kendaraan]',
      driver='$nama_supir',
      jjg='$row[jjg]',
      brondolan='$row[brondolan]',
      wei1st='$row[wei1st]',
      wei2nd='$row[wei2nd]',
      netto='$row[netto]',
      pt='$row[pt]',
      int_ext='$row[int_ext]',
      jam='$row[jam]',
      status_wb='$row[status_wb]',
      last_update='$row[last_update]'
      ON DUPLICATE KEY UPDATE
         transaksi='$row[transaksi]',
      datein='$row[datein]',
      dateout='$row[dateout]',
      mill='$row[mill]',
      traksi='$row[traksi]',
      estate='$row[estate]',
    estate_spb = '$row[estate_spb]',
    affiliasi = '$row[affiliasi]',
      status='$row[status]',
      id_area='$row[id_area]',
      id_region='$row[id_region]',
      id_lokasi='$row[id_lokasi]',
      kendaraan='$row[kendaraan]',
      driver='$nama_supir',
      jjg='$row[jjg]',
      brondolan='$row[brondolan]',
      wei1st='$row[wei1st]',
      wei2nd='$row[wei2nd]',
      netto='$row[netto]',
      pt='$row[pt]',
      int_ext='$row[int_ext]',
      jam='$row[jam]',
      status_wb='$row[status_wb]',
      last_update='$row[last_update]'
  ");

          if ($send) {
            $pt = intval($length / $count_btec_internal * 100) . '%';
            echo '<script language="javascript">
      document.getElementById("progress").innerHTML="<div style=\"width: ' . $pt . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px; color: white; font-size: 15px; vertical-align: middle;height:25px; background-color:#006;\">' . $pt . '</div>";   
      document.getElementById("isian").innerHTML="INSERT db_produksi_btec ' . $row['transaksi'] . ' : ' . $length . ' dari ' . $count_btec_internal . ' ";
      </script>';
          }
        }
      }
    }
  }

  // INSERT db_produksi_btec_eksternal_harian

  foreach ($data as $value) {
    $length = 0;
    $count_btec_eksternal = count($value['eksternal']);
    foreach ($value['eksternal'] as $row) {
      $tgl = $row['tgl_string'];
      $insertTanggal = $row['insertTanggal'];
      $length++;
      $send = mysqli_query($conn, "INSERT INTO db_produksi_btec_eksternal_harian SET
            tahun = '" . $row['tahun'] . "', 
            periode = '" . $row['periode'] . "', 
            mill = '" . $row['mill'] . "', 
            id_area = '" . $row['id_area'] . "', 
            id_region = '" . $row['id_region'] . "', 
            id_lokasi = '" . $row['id_lokasi'] . "', 
            detail = 'TBS Eksternal', 
            `$tgl` = '" . $row[$tgl] . "'
             ON DUPLICATE KEY UPDATE
            id_area = '" . $row['id_area'] . "', 
            id_region = '" . $row['id_region'] . "', 
            id_lokasi = '" . $row['id_lokasi'] . "', 
            detail = 'TBS Eksternal', 
            `$tgl` = '" . $row[$tgl] . "'
    ");
      if ($send) {
        $pt = intval($length / $count_btec_eksternal * 100) . '%';
        echo '<script language="javascript">
  document.getElementById("progress").innerHTML="<div style=\"width: ' . $pt . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px; color: white; font-size: 15px; vertical-align: middle;height:25px; background-color:#006;\">' . $pt . '</div>";   
  document.getElementById("isian").innerHTML="INSERT db_produksi_btec_eksternal_harian ' . $insertTanggal . ' : ' . $length . ' dari ' . $count_btec_eksternal . ' ";
  </script>';
      }
    }
  }

  // INSERT db_produksi_aktual_harian
  foreach ($data as $key => $value) {
    foreach ($value['internal'] as $key => $val) {
      $insertTanggal =  $val['insertTanggal'];
      $tgl_update =  $val['tgl_string'];

      if ($key == 0) {
        $delete_prdj = mysqli_query($conn, "UPDATE db_produksi_aktual_harian set  $tgl_update = ''  where
      tahun='$val[tahun]' and periode='$val[periode]' and ket='Aktual' and id_detail='PRDJ' ");
        $delete_prdt = mysqli_query($conn, "UPDATE db_produksi_aktual_harian set  $tgl_update = ''  where
      tahun='$val[tahun]' and periode='$val[periode]' and ket='Aktual' and id_detail='PRDT' ");
      }
      if (isset($val['data'])) {
        $total_tonase = 0;
        $est_prd = array();
        $db_produksi = mysqli_query($conn, "select estate,sum(netto) as netto, sum(jjg) as janjang from db_produksi_btec where
                               transaksi='$val[transaksi]' group by estate ");
        while ($row_prd = mysqli_fetch_array($db_produksi)) {
          array_push($est_prd, array('estate' => $row_prd['estate'], 'netto' => $row_prd['netto'], 'janjang' => $row_prd['janjang']));
        }
        $length = 0;
        $count = count($est_prd);
        foreach ($est_prd as $key1 => $v2) {
          $length++;
          $bt_estate = $v2['estate'];
          $bt_netto = $v2['netto'];
          $bt_jjg = $v2['janjang'];

          foreach ($db_hasil as $row_hsl) {
            if ($row_hsl['nama_unit'] == $bt_estate) {
              $id_area = $row_hsl['nama_area_lama'];
              $id_region = $row_hsl['nama_region_lama'];
              $id_lokasi = $row_hsl['nama_provinsi'];
              $status = ''; //$row_hsl['reg']; INTI/PLASMA
            }
          }

          $total_tonase += $bt_netto;
          $print_total = number_format($total_tonase, 0);
          if ($bt_netto) {
            $send = mysqli_query($conn, "INSERT INTO db_produksi_aktual_harian set
                            tahun='$val[tahun]',
                            periode='$val[periode]',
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
          }
          if ($bt_jjg) {
            $send = mysqli_query($conn, "INSERT INTO db_produksi_aktual_harian set
                  tahun='$val[tahun]',
                  periode='$val[periode]',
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

          if ($send) {
            $pt = intval($length / $count * 100) . '%';
            echo '<script language="javascript">
              document.getElementById("progress").innerHTML="<div style=\"width: ' . $pt . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px; color: white; font-size: 15px; vertical-align: middle;height:25px; background-color:#006;\">' . $pt . '</div>";   
              document.getElementById("isian").innerHTML="INSERT db_produksi_aktual_harian ' . $insertTanggal . ' : ' . $length . ' dari ' . $count . ' ";
              </script>';
          }
        }
      }
    }
  }
  $end_time = microtime(true);
  $execution_time = $end_time - $start_exec;
  $minutes = floor($execution_time / 60);
  $seconds = $execution_time % 60;
  $time_message = "Proses INSERT selesai dalam $minutes:" . sprintf('%02d', round($seconds)) . " detik.";
  echo "<script>document.getElementById('isian').innerHTML=('$time_message');</script>";
}

?>

<script type="text/javascript">
  $(document).ready(function() {
    var tanggalSekarang = new Date();
    var tahunSekarang = tanggalSekarang.getFullYear();
    var tanggalAwal = null; // Variable untuk menyimpan tanggal di `pi`

    // Inisialisasi datepicker untuk #pi
    $("#pi").datepicker({
      dateFormat: "dd-mm-yy",
      changeMonth: true,
      changeYear: true,
      beforeShowDay: function(date) {
        if (date.getFullYear() <= tahunSekarang) {
          return [true, ''];
        } else {
          return [false, '', 'Unavailable'];
        }
      },
      // Event ketika tanggal dipilih pada #pi
      onSelect: function(selectedDate) {
        var date2 = $('#pi').datepicker('getDate');
        tanggalAwal = new Date(date2); // Menyimpan tanggal awal
        date2.setDate(date2.getDate()); // Tetapkan tanggal yang sama di #pl
        $("#pl").datepicker("setDate", date2);
        $("#pl").datepicker("option", "beforeShowDay", function(date) {
          if (date < tanggalAwal) {
            return [false, '', 'Unavailable']; // Menonaktifkan tanggal sebelum tanggal awal
          }
          return [true, ''];
        });
      }
    });

    // Inisialisasi datepicker untuk #pl
    $("#pl").datepicker({
      dateFormat: "dd-mm-yy",
      changeMonth: true,
      changeYear: true,
      beforeShowDay: function(date) {
        if (date.getFullYear() <= tahunSekarang) {
          return [true, ''];
        } else {
          return [false, '', 'Unavailable'];
        }
      },
    });
  });
</script>