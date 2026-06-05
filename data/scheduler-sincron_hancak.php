<?php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'doc_dashboard';
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (mysqli_connect_errno()) {
	echo 'Gagal melakukan koneksi ke Database : ' . mysqli_connect_error();
}
date_default_timezone_set('Asia/Jakarta');
$today = date('Y-m-d');
$tmax = date('Y-m-d', strtotime($today));
// $tmin = date('Y-m-d', strtotime($today . ' - 1 days'));
$tmin = date('Y-m-d',strtotime ( '-1 day' , strtotime ( $today ) ));
$period = array($tmin, $tmax);

$arr_bln = array();
$arr_thn = array();
foreach ($period as $date) {
	$arr_bln[] = (int)date('m', strtotime($date));
	$arr_thn[] = (int)date('Y', strtotime($date));
}
$str_bln = "'" . implode("','", $arr_bln) . "'";
$str_thn = "'" . implode("','", $arr_thn) . "'";

$unhtks = mysqli_query($conn, "SELECT * from db_region where em='DIVISI' and kkr='AKTIF' ");
$ls = mysqli_query($conn, "SELECT * FROM db_panen where 
tahun in ($str_thn) and 
periode in ($str_bln) and 
MID(estate, 4, 1)='E' and 
ket='Aktual' and 
id_detail in ('LSPN', 'RNPN') ");

foreach ($period as $date) {
	$t2 = (int)date('d', strtotime($date));//(float) substr($date, 8, 2);
	$b2 = (int)date('m', strtotime($date));//(float) substr($date, 5, 2);
	$thn1 = (int)date('Y', strtotime($date));//(float) substr($date, 0, 4);
	//=========================================
	foreach ($unhtks as $i) {
		
		$tgl2 = 'tgl' . $t2;
		$estate = $i['nama_region'];
		$id_area = $i['ar'];
		$id_region = $i['rg'];
		$id_lokasi = $i['lokasi'];
		$status = $i['reg'];

		$LSPN = $RNPN = 0;
		foreach($ls as $key1 => $r){
			if($r['tahun'] == $thn1 && $r['periode'] == $b2 && $r['estate'] == $estate && $r['id_detail'] == 'RNPN'){ $RNPN = $r['tgl'.$t2];}
			if($r['tahun'] == $thn1 && $r['periode'] == $b2 && $r['estate'] == $estate && $r['id_detail'] == 'LSPN'){ $LSPN = $r['tgl'.$t2];}
		}
		$HTKS = (($RNPN == 0 || $LSPN == 0) || ($LSPN > $RNPN) ) ? 0 : $RNPN - $LSPN;

			$proses = mysqli_query($conn, "INSERT INTO db_panen set 
				tahun='$thn1', 
				periode='$b2', 
				estate='$estate', 
				id_area='$id_area', 
				id_region='$id_region',
				id_lokasi='$id_lokasi', 
				ket='Aktual', 
				id_detail='HTKS', 
				detail='Hancak Tidak Tuntas', 
				status='$status', 
				$tgl2='$HTKS'
				ON DUPLICATE KEY UPDATE
				$tgl2='$HTKS'
				 ");
			if($proses){
				var_dump( date('d-m-Y', strtotime($date)).' => '.$estate.' => '.$HTKS );
			}else{
				var_dump( 'Error' . date('d-m-Y', strtotime($date)).' => '.$estate );
			}
	}
}
?>
