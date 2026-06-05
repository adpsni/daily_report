<?php  include 'index.php'; include 'include.php';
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
<h1>Sinkron Budget dan Sensus Bulanan</h1>
</div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
<form class="row g-2" name="sinc" id="sinc" action="<?php echo $_SERVER['REQUEST_URI'] ?>" method="post" enctype="multipart/form-data" data-toggle="validator">              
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

<section class="section">
<div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-body">
<?php
$kode = array('PRDT', 'PRDJ', 'PRST', 'PRSJ');
if(isset($_POST['proses'])){
    $tahun = $_POST['tahun'];
    for($bln = 1; $bln<=12; $bln++){ 
      foreach($kode as $sns){   
        if($sns=='PRDT' || $sns=='PRDJ'){$ket='Budget';}else{$ket='Sensus';}    
        $harian = mysqli_query($conn, "SELECT tahun, estate, id_area, id_region, id_lokasi, ket, id_detail, detail, status,
        sum(total) as total FROM db_produksi_budget_harian WHERE tahun='$tahun' and periode='$bln' and ket='$ket' and id_detail='$sns' group by estate ");	
        $hsl = 0;
        $ubl = "b".$bln;
        foreach($harian as $val){ 
          $hsl++;         
          mysqli_query($conn, "INSERT INTO db_produksi_budget_bulanan set 
          tahun='$val[tahun]', estate='$val[estate]', ket='$val[ket]', id_detail='$val[id_detail]',
          detail='$val[detail]', id_area='$val[id_area]',id_region='$val[id_region]', id_lokasi='$val[id_lokasi]', status='$val[status]', $ubl='$val[total]'
          ON DUPLICATE KEY UPDATE detail='$val[detail]', id_area='$val[id_area]', id_region='$val[id_region]', id_lokasi='$val[id_lokasi]',
          status='$val[status]', $ubl='$val[total]' ");
        }
        //echo '<script language="javascript">document.getElementById("inset").innerHTML="Kalkulasi : '.$sns.' Bln '.$bln.'Estate : '.$val['estate'].' | '.$hsl.' dari '.mysqli_num_rows($harian).'";</script>';
      }
    }
    echo '<script language="javascript">alert("Proses Sincron Budget Bulanan selesai...");</script>';
}
?>
</div></div></div></div>
</section>
