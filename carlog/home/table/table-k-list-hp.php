<?php
error_reporting(E_ALL ^ E_NOTICE);
ini_set('display_errors','Off');
//if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && ($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest')) {
  $conn_kalibrasi = mysqli_connect("localhost", "root", "", "kalibrasi_unit");
  $region = $_POST['region'];
  $io = $_POST['no_io'];
  if($io=='ALL'){
    $no_io = " a.no_io>'' ";
  }else{
    $no_io = " a.no_io='$io' ";
  }
  
  $mulai = date('Y-m-d', strtotime($_POST['mulai']));
  $sampai = date('Y-m-d', strtotime($_POST['sampai']));  

  $query1 = mysqli_query($conn_kalibrasi, " SELECT 
  a.kode, a.tgl_input, a.traksi, a.no_bon, a.no_io, a.estate, a.spbu, a.pengisian_ke, a.nik, a.driver, 
  a.hm_awal, a.hm_ahir, a.total_hm, a.rasio_kalibrasi, a.fuel_kalibrasi, a.fuel_manual, a.fuel_aktual, 
  a.terakhir_kalibrasi, a.ket_dikeluarkan ,b.ket
  FROM db_input_fuel a
  left join db_kelompok_kendaraan b on b.kode = a.kode
  WHERE a.id_region='$region'  and $no_io and a.tgl_input BETWEEN '$mulai' and '$sampai'
  ORDER BY a.pengisian_ke, a.tgl_input DESC
  ");
  //
  $rows = mysqli_num_rows($query1);

  if ($rows <> 0) {
    $response         = array();
    $response["data"] = array();
    $no = 0;
    while ($row = mysqli_fetch_array($query1)) { 
        $no++;
        if($row['total_hm']==0 or $row['fuel_aktual']==0){
            $rasio_aktual = 0;
        }else{
            if ($row['ket'] == 'LTR/HM') {
              $rasio_aktual = $row['fuel_aktual'] / $row['total_hm'];
            } else {
              $rasio_aktual = $row['total_hm'] / $row['fuel_aktual'];
            }              
        }        
    $data['no']                 = $no;
    $data['tgl_input']          = date('d-m-Y', strtotime($row["tgl_input"]));    
    $data['no_io']              = substr($row["no_io"],4,6);
    $data['traksi']             = $row["traksi"];
    // $data['no_bon']             = $row["no_bon"];
    $data['estate']             = $row["estate"];
    $data['spbu']               = $row["spbu"];
    $data['pengisian_ke']       = $row["pengisian_ke"];
    $data['nik']                = $row["nik"];
    $data['driver']             = $row["driver"];
    $data['hm_awal']            = number_format($row["hm_awal"],0,',','.');
    $data['hm_ahir']            = number_format($row["hm_ahir"],0,',','.');
    $data['total_hm']           = number_format($row["total_hm"],0,',','.');
    $data['fuel_manual']        = number_format($row["fuel_manual"],0,',','.');
    $data['fuel_aktual']        = number_format($row["fuel_aktual"],0,',','.');
    $data['rasio_aktual']       = number_format($rasio_aktual,2,',','.');
    $data['rasio_kalibrasi']    = number_format($row["rasio_kalibrasi"],2,',','.');
    $data['terakhir_kalibrasi']             = $row["terakhir_kalibrasi"];

    array_push($response["data"], $data);
    }

    echo json_encode($response);
  } else {
    $response         = array();
    $response["data"] = array();

    $data['no']                 = "-";
    $data['tgl_input']          = "-";    
    $data['no_io']              = "-";
    $data['traksi']             = "-";
    // $data['no_bon']             = "-";
    $data['estate']             = "-";
    $data['spbu']               = "-";
    $data['pengisian_ke']       = "-";
    $data['nik']                = "-";
    $data['driver']             = "-";
    $data['hm_awal']            = "-";
    $data['hm_ahir']            = "-";
    $data['total_hm']           = "-";
    $data['fuel_manual']        = "-";
    $data['fuel_aktual']        = "-";
    $data['rasio_aktual']       = "-";
    $data['rasio_kalibrasi']    = "-";
    $data['terakhir_kalibrasi']       = "-";

    array_push($response["data"], $data);
    echo json_encode($response);
  }
//}
