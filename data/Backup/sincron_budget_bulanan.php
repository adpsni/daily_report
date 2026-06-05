<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
$time_sekarang = time();	     
if(isset($_GET['pu'])==''){$pu = 'BGA';}else{$pu = $_GET['pu'];}
if(isset($_GET['pi'])==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if(isset($_GET['pl'])==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $_GET['pl'];}
if($pi==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $pi;}
if($pl==''){$pl = date("Y-m-d",strtotime("-2 days",$time_sekarang));}else{$pl = $pl;}
$w0 = substr($pi,8,2);
$w1 = substr($pl,8,2);
$xb0 = substr($pi,5,2); $xb1 = substr($pl,5,2);
$thn1 = substr($pi,0,4); $thn2 = $thn1-1;//$thn2 = substr($pl,0,4);
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>Sinkron Budget Bulanan</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
<form class="row g-2" name="sinc" id="sinc" action="sincron_budget_bulanan" method="post" enctype="multipart/form-data" data-toggle="validator">              
<div class="col-md-2"><div class="input-group">
<span class="input-group-text" id="inputGroupPrepend2">Tahun</span>
            <select name="tahun" id="tahun" class="form-control" aria-describedby="inputGroupPrepend2">
            <option value="<?php echo $thn1 ?>"  selected><?php echo $thn1 ?></option>
            <option value="<?php echo $thn1+1 ?>" ><?php echo $thn1+1 ?></option>
            <option value="<?php echo $thn1+2 ?>" ><?php echo $thn1+2 ?></option>
            </select>
</div> </div>
<div class="col-md-3">
<input name="proses" type="submit" value="Proses Sincron" class="btn btn-primary">
</div>               
</form>
</div></div>  
<br>
<div id="inset"></div>
<div id="hasil"></div> 
<?php
$hsl = 0;
if(isset($_POST['proses'])){
$tahun = $_POST['tahun'];
$harian = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian WHERE tahun='$tahun' and ket='Budget' and detail='Produksi (Ton)' group by estate ");	
while ($dbl = mysqli_fetch_array($harian)){ $estate = $dbl['estate'];	

$bulanan = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan WHERE tahun='$tahun' and ket='Budget' and detail='Produksi (Ton)' and estate='$estate' ");	
if(mysqli_num_rows($bulanan)==0){ 
mysqli_query($conn,"INSERT INTO db_produksi_budget_bulanan (tahun,estate,ket,detail) VALUES ('$tahun', '$estate','Budget','Produksi (Ton)' );"); 
echo '<script language="javascript">document.getElementById("inset").innerHTML="Record : '.$estate.'";</script>';
}
} // end Bulanan
	
//Copy Data
$bulanan2 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_bulanan WHERE tahun='$tahun' and ket='Budget' and detail='Produksi (Ton)' ");	
while ($dbl2 = mysqli_fetch_array($bulanan2)){ $estate2 = $dbl2['estate'];	

for($bln = 1; $bln<=12; $bln++){ $ubl = "b".$bln;
$harian2 = mysqli_query($conn, "SELECT * FROM db_produksi_budget_harian WHERE tahun='$tahun' and periode='$bln' and ket='Budget' and detail='Produksi (Ton)' and estate='$estate2' ");	
while ($dbh2 = mysqli_fetch_array($harian2)){ $sum2 = $dbh2['total']; }		

if(mysqli_num_rows($harian2)>0){ 					  	
mysqli_query($conn,"update db_produksi_budget_bulanan set ".$ubl."='$sum2' where tahun='$tahun' and ket='Budget' and detail='Produksi (Ton)' and estate='$estate2' "); $hsl++; }	
} // end for	
} //end $bulanan2

echo '<script language="javascript">document.getElementById("hasil").innerHTML="Record : '.$hsl.' row";</script>';
echo '<script language="javascript">alert("Proses Sincron data Budget selesai...");</script>';		
} //end POST
?>