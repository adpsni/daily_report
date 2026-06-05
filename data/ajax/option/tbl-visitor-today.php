<?php include '../../conn.php';
$startdate = date('Y-m-d', strtotime($_POST['startdate']));
$enddate = date('Y-m-d', strtotime($_POST['enddate']));

$query = mysqli_query($conn, "SELECT a.fullname, a.date_login, a.view_by, b.jabatan, b.level_user, b.pengguna  
FROM db_user_login_monitoring a
JOIN (
    SELECT * FROM db_user 
    GROUP BY fullname
) b ON a.fullname = b.fullname
WHERE LEFT(a.date_login,10) BETWEEN '$startdate' AND '$enddate'
ORDER BY a.date_login desc"); //and left(a.fullname,5)<>'Admin'

$rows = mysqli_num_rows($query);
if ($rows <> 0) {
	$response         = array();
	$response["data"] = array();
	$no = 0;
	while ($row = mysqli_fetch_assoc($query)) {
		$no++;
		$data['no']		    = $no;
		$data['fullname']		= $row['fullname'];
		$data['pengguna']		= $row['pengguna'];
		$data['jabatan']		= $row['jabatan'];
		$data['level']			= str_replace('_', ' ', $row['level_user']);
		$data['date_login']		= date("d-m-Y H:i:s", strtotime($row['date_login']));
		$data['view_by']		= $row['view_by'];
		array_push($response["data"], $data);
	}

	echo json_encode($response);
} else {
	$response         = array();
	$response["data"] = array();
	$data['no']		    	= "-";
	$data['fullname']		= "-";
	$data['pengguna']		= "-";
	$data['jabatan']		= "-";
	$data['level']			= "-";
	$data['date_login']		= "-";
	$data['view_by']		= "-";

	array_push($response["data"], $data);
	echo json_encode($response);
}
//========================================================================================