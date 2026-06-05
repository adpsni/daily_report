<?php
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && ($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest')) {
  require_once "../conn.php";
  $Komoditas = $_POST['Komoditas'];
  $Buyer = $_POST['Buyer'];
  $Plant = $_POST['Plant'];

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

  $query1 = mysqli_query($conn, " SELECT 
  ID_Transaksi, Tgl_Transaksi, Plant, Komoditas, Buyer, Qty_Kontrak, Harga_Exld, No_Kontrak
  FROM tbl_kontrak
  WHERE 1 $searchQuery
  ORDER BY Plant, Komoditas, No_Kontrak ");

  $rows = mysqli_num_rows($query1);
  if ($rows <> 0) {
    $response         = array();
    $response["data"] = array();
    $no = 0;
    while ($row = mysqli_fetch_assoc($query1)) { $no++;
    $data['ID_Transaksi']   = $row["ID_Transaksi"];
    $data['Tgl_Transaksi']  = date('d-m-Y', strtotime($row["Tgl_Transaksi"]));
    $data['Komoditas']      = $row["Komoditas"];
    $data['Plant']          = $row["Plant"];
    $data['Buyer']          = $row["Buyer"];
    $data['No_Kontrak']     = $row["No_Kontrak"];
    $data['Harga_Exld']     = number_format($row["Harga_Exld"],0,',','.');
    $data['Qty_Kontrak']    = number_format($row["Qty_Kontrak"],0,',','.');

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
    $data['No_Kontrak']     = "-";
    $data['Harga_Exld']     = "-";    
    $data['Qty_Kontrak']    = "-";

    array_push($response["data"], $data);
    echo json_encode($response);
  }
}
