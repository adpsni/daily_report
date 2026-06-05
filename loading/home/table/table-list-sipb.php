<?php
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && ($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest')) {
  require_once "../conn.php";
  $Komoditas = $_POST['Komoditas'];
  $Buyer = $_POST['Buyer'];
  $Plant = $_POST['Plant'];
  $No_Kontrak = $_POST['No_Kontrak'];

  $searchQuery = " ";
if($Plant != ''){
	$searchQuery .= " and (Plant like '%$Plant%') ";
}
if($Komoditas != ''){
	$searchQuery .= " and (Komoditas like '%$Komoditas%') ";
}
if($Buyer != ''){
	$searchQuery .= " and (Buyer like '%$Buyer%'  ) ";
}
if($No_Kontrak != ''){
	$searchQuery .= " and (No_Kontrak like '%$No_Kontrak%'  ) ";
}
  $query1 = mysqli_query($conn, " SELECT 
  ID_Transaksi, Tgl_Transaksi, Plant, Komoditas, Buyer, Qty_Kontrak, Harga_Exld, No_Kontrak, No_SIPB, Qty_SIPB,Qty_Sisa_Kontrak
  FROM tbl_sipb
  WHERE 1 $searchQuery
  ORDER BY Plant, No_Kontrak, No_SIPB ");

  $rows = mysqli_num_rows($query1);
  if ($rows <> 0) {
    $response         = array();
    $response["data"] = array();
    $no = 0;
    while ($row = mysqli_fetch_assoc($query1)) { $no++;
    $data['ID_Transaksi']         = $row["ID_Transaksi"];
    $data['Tgl_Transaksi']         = date('d-m-Y', strtotime($row["Tgl_Transaksi"]));
    $data['Komoditas']         = $row["Komoditas"];
    $data['Plant']            = $row["Plant"];
    $data['Buyer']              = $row["Buyer"];
    $data['Qty_Kontrak']             = number_format($row["Qty_Kontrak"],0,',','.');
    $data['Harga_Exld']            = number_format($row["Harga_Exld"],0,',','.');
    $data['No_Kontrak']      = $row["No_Kontrak"];
    $data['No_SIPB']             = $row["No_SIPB"];
    $data['Qty_SIPB'] = number_format($row["Qty_SIPB"],0,',','.');
    $data['Qty_Sisa_Kontrak'] = number_format($row["Qty_Sisa_Kontrak"],0,',','.');

    array_push($response["data"], $data);
    }

    echo json_encode($response);
  } else {
    $response         = array();
    $response["data"] = array();

    $data['ID_Transaksi']   = "-";
    $data['Tgl_Transaksi']  = "-";
    $data['Komoditas']      = "-";
    $data['Plant']          = "-";
    $data['Buyer']          = "-";
    $data['Qty_Kontrak']    = "-";
    $data['Harga_Exld']     = "-";
    $data['No_Kontrak']     = "-";
    $data['No_SIPB']        = "-";
    $data['Qty_SIPB']       = "-";
    $data['Qty_Sisa_Kontrak']       = "-";

    array_push($response["data"], $data);
    echo json_encode($response);
  }
}
