<?php include '../conn.php';
$conn_dashboard = mysqli_connect("localhost", "root", "", "doc_dashboard");
if(mysqli_connect_errno()){echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();} 

// if($_GET['traksi2']=='-Pilih-'){
    echo '
    <option value="" selected>-Pilih-</option>
    <option value="Metro/Region">Metro/Region</option>';

    $query2 = mysqli_query($conn_dashboard, "SELECT * FROM db_region where rg='".$_GET['region']."' and (rank='MILL' or rank='TRAKSI' or rank='ESTATE') ");
    while ($r = mysqli_fetch_array($query2)){ 
        echo '<option value="'.$r['nama_region'].'">'.$r['nama_region'].'</option>';
    }
// }else{
//     echo '<option value="'.$_GET['estate_user'].'" selected>'.$_GET['estate_user'].'</option>';        
// }
?>