<?php include '../conn.php';
// echo '<option value="'.$_GET['hasil'].'" selected>'.$_GET['hasil'].'</option>';
// $data = mysqli_query($conn, "SELECT * FROM db_user_fuel group by spbu "); 
// while ($r = mysqli_fetch_array($data)) {
// echo '<option value="'.$r['spbu'].'">'.$r['spbu'].'</option>'; }


$conn_master = mysqli_connect('localhost', 'root', '', 'master_data');
if (mysqli_connect_errno()) {
    echo 'Gagal melakukan koneksi ke Database : ' . mysqli_connect_error();
}
echo '<option value="'.$_GET['hasil'].'" selected>'.$_GET['hasil'].'</option>';
$query = mysqli_query($conn_master,"SELECT nama_unit FROM master_unit_usaha where kelompok in ('TRAKSI', 'ESTATE', 'MILL', 'METRO') ");
while ($r = mysqli_fetch_array($query)){echo "<option value=SPBU-".$r['nama_unit']." >SPBU-".$r['nama_unit']."</option>"; }
?>