<?php include '../conn.php';
$Buyer = $_GET['Buyer'];
$Plant = $_GET['Plant'];
$Komoditas = $_GET['Komoditas'];
echo "<option value='' selected>-Pilih-</option>";
if($_GET['Buyer']=='ALL'){$whr = "Buyer>'' ";}else{$whr=" Buyer='".$_GET['Buyer']."' ";}
$q2 = mysqli_query($conn, "SELECT * from tbl_kontrak where Buyer='$Buyer' and Komoditas='$Komoditas' and Plant='$Plant' order by Plant,No_Kontrak ");
while ($r = mysqli_fetch_array($q2)) {
    echo "<option value=" . $r['No_Kontrak'] . ">" . $r['No_Kontrak'] . "</option>";
}
?>