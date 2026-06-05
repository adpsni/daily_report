<?php include '../conn.php';
$Buyer = $_GET['Buyer'];
$Plant = $_GET['Plant'];
$Komoditas = $_GET['Komoditas'];
echo "<option value='' selected>-Pilih-</option>";
if($_GET['Buyer']=='ALL'){$whr = "Buyer>'' ";}else{$whr=" Buyer='".$_GET['Buyer']."' ";}
$q2 = mysqli_query($conn, "SELECT * from tbl_sipb where Buyer='$Buyer' and Komoditas='$Komoditas' and Plant='$Plant' group by No_SIPB order by Plant,No_SIPB ");
while ($r = mysqli_fetch_array($q2)) {
    echo "<option value=" . $r['No_SIPB'] . ">" . $r['No_SIPB'] . "</option>";
}
?>