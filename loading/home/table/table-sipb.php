<?php include '../conn.php';
$draw = $_POST['draw'];
$row = $_POST['start'];
$rowperpage = $_POST['length']; // Rows display per page
$columnIndex = $_POST['order'][0]['column']; // Column index
$columnName = $_POST['columns'][$columnIndex]['data']; // Column name
$columnSortOrder = $_POST['order'][0]['dir']; // asc or desc
$searchValue = $_POST['search']['value']; // Search value

//$Plant = $_POST['Plant'];

$searchQuery = " ";
// if($Plant != ''){
// 	$searchQuery .= " and (Plant like '%$Plant%'  ) ";
// }
if($searchValue != ''){
	$searchQuery .= " and (Buyer like '%$searchValue%' or 
							Plant like '%$searchValue%' or 
							No_Kontrak like '%$searchValue%' or
                            No_SIPB like '%$searchValue%' ) ";
}

$sel = mysqli_query($conn,"SELECT count(*) as allcount from tbl_sipb ");
$records = mysqli_fetch_assoc($sel);
$totalRecords = $records['allcount'];

$sel = mysqli_query($conn,"SELECT count(*) as allcount from tbl_sipb WHERE 1 $searchQuery ");
$records = mysqli_fetch_assoc($sel);
$totalRecordwithFilter = $records['allcount'];

$empRecords = mysqli_query($conn,"SELECT * from tbl_sipb WHERE 1 $searchQuery ORDER BY Komoditas,Plant,No_Kontrak,No_SIPB ");
$data = array();
$no=0;
while ($r = mysqli_fetch_assoc($empRecords)) { $no++;
    $data[] = array(
            
    		"no"			=> $no,	
            "Tgl_Transaksi" => date('d-m-Y', strtotime($r['Tgl_Transaksi'])),
			"Tgl_Share"		=> date('d-m-Y', strtotime($r['Tgl_Share'])),
			"Tgl_Start"		=> date('d-m-Y', strtotime($r['Tgl_Start'])),
			"Tgl_Finish"	=> date('d-m-Y', strtotime($r['Tgl_Finish'])),		
			"Plant"			=> $r['Plant'],
			"Komoditas" 	=> $r['Komoditas'],
			"Buyer"			=> $r['Buyer'],
			"Qty_Kontrak"	=> number_format($r['Qty_Kontrak'],0,',','.'),
			"Harga_Exld"	=> number_format($r['Harga_Exld'],0,',','.'),
			"No_Kontrak"	=> $r['No_Kontrak'],
            "No_SIPB"		=> $r['No_SIPB'],
            "Qty_SIPB"		=> number_format($r['Qty_SIPB'],0,',','.')
    	);
} 
$response = array(
    "draw" => intval($draw),
    "iTotalRecords" => $totalRecords,
    "iTotalDisplayRecords" => $totalRecordwithFilter,
    "aaData" => $data
);

echo json_encode($response);