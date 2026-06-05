<?php
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && ($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest')) {
  require_once "../conn.php";
  $region = $_POST['region'];
  $noio = $_POST['noio'];
  $mulai = date('Y-m-d', strtotime($_POST['mulai']));
  $sampai = date('Y-m-d', strtotime($_POST['sampai']));  

  $searchQuery = " ";
// if($region != ''){
// 	$searchQuery .= " and (a.region='$region') ";
// }
// if($noio != ''){
// 	$searchQuery .= " and (a.no_io like '%$noio%') ";
// }

// if($mulai != '' and $sampai != ''){
// 	$searchQuery .= " and (a.tgl_input BETWEEN '$mulai' and '$sampai' ) ";
// }

  $query1 = mysqli_query($conn_kalibrasi, " SELECT 
  a.kode, a.tgl_input, a.traksi, a.no_bon, a.no_io, a.estate, a.spbu, a.pengisian_ke, a.nik, a.driver, 
  a.hm_awal, a.hm_ahir, a.total_hm, a.rasio_kalibrasi, a.fuel_kalibrasi, a.fuel_manual, a.fuel_aktual, 
  a.ket_dikeluarkan
  , b.ket
  FROM db_input_fuel a
  left join db_kelompok_kendaraan b on b.kode = a.kode
  WHERE a.id_region='$region' and a.tgl_input BETWEEN '$mulai' and '$sampai' and a.no_io='$noio'
  ORDER BY a.pengisian_ke, a.tgl_input DESC ");

  $rows = mysqli_num_rows($query1);
  if ($rows <> 0) {
    $response         = array();
    $response["data"] = array();
    $no = 0;
    while ($row = mysqli_fetch_assoc($query1)) { 
        $no++;
        if($row['total_hm']==0 or $row['fuel_aktual']==0){
            $rasio_aktual = '';
        }else{
            if ($row['ket'] == 'LTR/HM') {
              $rasio_aktual = $row['fuel_aktual'] / $row['total_hm'];
            } else {
              $rasio_aktual = $row['total_hm'] / $row['fuel_aktual'];
            }              
        }        
    $data['no']                 = $no;
    $data['tgl_input']          = date('d-m-Y', strtotime($row["tgl_input"]));
    $data['traksi']             = $row["traksi"];
    $data['no_bon']             = $row["no_bon"];
    $data['estate']             = $row["estate"];
    $data['spbu']               = $row["spbu"];
    $data['pengisian_ke']       = $row["pengisian_ke"];
    $data['nik']                = $row["nik"];
    $data['driver']             = $row["driver"];
    $data['hm_awal']            = number_format($row["hm_awal"],0,',','.');
    $data['hm_ahir']            = number_format($row["hm_ahir"],0,',','.');
    $data['total_hm']           = number_format($row["total_hm"],0,',','.');
    $data['rasio_kalibrasi']    = number_format($row["rasio_kalibrasi"],2,',','.');
    $data['fuel_kalibrasi']     = number_format($row["fuel_kalibrasi"],0,',','.');
    $data['fuel_manual']        = number_format($row["fuel_manual"],0,',','.');
    $data['fuel_aktual']        = number_format($row["fuel_aktual"],0,',','.');
    $data['rasio_aktual']       = number_format($rasio_aktual,2,',','.');

    array_push($response["data"], $data);
    }

    echo json_encode($response);
  } else {
    $response         = array();
    $response["data"] = array();

    $data['no']                 = "-";
    $data['tgl_input']          = "-";
    $data['traksi']             = "-";
    $data['no_bon']             = "-";
    $data['estate']             = "-";
    $data['spbu']               = "-";
    $data['pengisian_ke']       = "-";
    $data['nik']                = "-";
    $data['driver']             = "-";
    $data['hm_awal']            = "-";
    $data['hm_ahir']            = "-";
    $data['total_hm']           = "-";
    $data['rasio_kalibrasi']    = "-";
    $data['fuel_kalibrasi']     = "-";
    $data['fuel_manual']        = "-";
    $data['fuel_aktual']        = "-";
    $data['rasio_aktual']       = "-";

    array_push($response["data"], $data);
    echo json_encode($response);
  }
}
