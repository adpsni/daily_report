<?php if(isset($_GET['c'])==1){include 'conn.php'; }else{include 'index.php';}  include 'fungsi.php'; //include 'footer.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
	     
if($user_name=='Administrator' or $user_name=='Admin'){$balik = 'BGA';}
elseif(substr($user_name,0,3)=='REG' or substr($user_name,0,3)=='Are' or substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
$balik = $user_name;}else{$balik = '';}
if(isset($_GET['pu'])==''){$pu = $balik;}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");	
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;} 
if(isset($_GET['pi'])==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if(isset($_GET['pl'])==''){$pl = date("d-m-Y",strtotime("-2 days",$time_sekarang));}else{$pl = $_GET['pl'];}
if($pi==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = date("d-m-Y",strtotime($pi));}
if($pl==''){$pl = date("d-m-Y",strtotime("-2 days",$time_sekarang));}else{$pl = date("d-m-Y",strtotime($pl));}

$w0 = substr($pi,0,2);
$w1 = substr($pl,0,2);
$xb0 = substr($pi,3,2); $xb1 = substr($pl,3,2);
$thn1 = substr($pi,6,4); $thkt = substr($pl,6,4); 
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($w1,0,1)==0){$ptg2 = 'tgl'.substr($w1,1);}else{$ptg2 = 'tgl'.$w1;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
if(substr($xb1,0,1)==0){$blkt = substr($xb1,1);}else{$blkt = $xb1;}
$bln = date('m', strtotime('-1 month', strtotime( $pi )));
if(substr($bln,0,1)==0){$bln2 = substr($bln,1);}else{$bln2 = $bln;}
$thn2 = date('Y', strtotime('-1 year', strtotime( $pi )));

$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);

//if($bln1=='1' or $bln1=='2' or $bln1=='3' or $bln1=='4' or $bln1=='5' or $bln1=='6'){
//$bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5'; 
//}elseif($bln1=='7' or $bln1=='8' or $bln1=='9' or $bln1=='10' or $bln1=='11' or $bln1=='12'){  
//$bg1='b'.$bln1-1 ;$bg2='b'.$bln1-2; $bg3='b'.$bln1-3; $bg4='b'.$bln1-4; $bg5='b'.$bln1-5; }

if($bln1=='1'){  $bg1='h1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='2'){ $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='3'){  $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='4'){  $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='5'){  $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='6'){  $bg1='b1';$bg2='b2';$bg3='b3';$bg4='b4';$bg5='b5';
}elseif($bln1=='7'){  $bg1='b2';$bg2='b3';$bg3='b4';$bg4='b5';$bg5='b6';
}elseif($bln1=='8'){  $bg1='b3';$bg2='b4';$bg3='b5';$bg4='b6';$bg5='b7';
}elseif($bln1=='9'){  $bg1='b4';$bg2='b5';$bg3='b6';$bg4='b7';$bg5='b8';
}elseif($bln1=='10'){ $bg1='b5';$bg2='b6';$bg3='b7';$bg4='b8';$bg5='b9';
}elseif($bln1=='11'){ $bg1='b6';$bg2='b7';$bg3='b8';$bg4='b9';$bg5='b10';
}elseif($bln1=='12'){ $bg1='b7';$bg2='b8';$bg3='b9';$bg4='b10';$bg5='b11';}
 
$item = 'RPNS'; //Ripeness
$std = mysqli_query($conn, "SELECT 
	sum(CASE WHEN id='$item' and detail='Excellent' THEN sub1 ELSE 0 END) AS exce1,
	sum(CASE WHEN id='$item' and detail='Excellent' THEN sub2 ELSE 0 END) AS exce2,
	sum(CASE WHEN id='$item' and detail='Good' THEN sub1 ELSE 0 END) AS good1,
	sum(CASE WHEN id='$item' and detail='Good' THEN sub2 ELSE 0 END) AS good2,
	sum(CASE WHEN id='$item' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS sati1,
	sum(CASE WHEN id='$item' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS sati2,
	sum(CASE WHEN id='$item' and detail='Fair' THEN sub1 ELSE 0 END) AS fair1,
	sum(CASE WHEN id='$item' and detail='Fair' THEN sub2 ELSE 0 END) AS fair2,
	sum(CASE WHEN id='$item' and detail='Poor' THEN sub1 ELSE 0 END) AS poor1,
	sum(CASE WHEN id='$item' and detail='Poor' THEN sub2 ELSE 0 END) AS poor2				
                                     FROM db_mutubuah_std  ");	
while ($std2 = mysqli_fetch_array($std)) { 
//$exce1 = $std2['exce1'];$exce2 = $std2['exce2'];
$good1 = $std2['good1'];$good2 = $std2['good2'];
$sati1 = $std2['sati1'];$sati2 = $std2['sati2'];
$fair1 = $std2['fair1'];$fair2 = $std2['fair2'];
$poor1 = $std2['poor1'];$poor2 = $std2['poor2']; } ?>

<?php include 'slide_war_room.php'; 
$nf = str_replace("/daily_report/data/","",$_SERVER['PHP_SELF']);
$nf2 = str_replace(".php","",$nf);
$sld = mysqli_query($conn, "SELECT head FROM db_menu where file_link='$nf2' ");
while ($sl = mysqli_fetch_array($sld)){ $header = $sl['head']; }
?>    
<main id="main" class="main">
<div class="pagetitle">
<?php if(isset($_GET['c'])==1){ 
echo ' <h1 style="font-family:Bernard MT Condensed; text-align:center">
<button class="btn btn-info" onclick="plus()"><i class="bi bi-zoom-in"></i> +</button>
 '.$header.'
<button class="btn btn-info" onclick="minus()"><i class="bi bi-zoom-out"></i> --</button> </h1>';
}else{
echo '<h1>'.$header.'</h1>'; } ?>
</div>

<?php if(isset($_GET['c'])==1){ }else{?>
<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >
                <?php if(isset($_GET['mn'])){?>
				<div class="col-2">
                <a onclick="window.history.go(-1);" class="btn btn-danger">Back Dashboard</a>
                </div>
               <?php }else{ ?> 
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Unit  </span>
            <select name="pu" id="pu" class="form-select" aria-describedby="inputGroupPrepend2">
            <option value="<?php echo $pu ?>"  selected><?php echo uk($pu) ?></option>
			<?php $q2 = mysqli_query($conn,"select * from db_region where em='BGA' or em='REGION' or em='ESTATE' ");
            while ($data = mysqli_fetch_array($q2)) {
            if($pu == $data['nama_region']){ $f = 'disabled';}else{$f = '';}
            echo "<option value=".$data['nama_region']." $f>".uk($data['nama_region'])."</option>"; } ?>
            </select>                    
                  </div>
                </div>  
                                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Tgl Hi</span>
                    <input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
                  </div>
                </div>
                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Tgl HL</span>
                    <input type="text" name="pl" id="pl" class="form-select" value="<?php echo $pl ?>" maxlength="10" readonly />
                  </div>
                </div>

                <div class="col-2">
                  <button type="submit" class="btn btn-primary">Kalkulasi</button>
                </div>
                <div class="col-2">
              <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#standar">Legenda</button>
                </div>
                                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Export</span>
                    <select id="export" class="form-select" aria-describedby="inputGroupPrepend2" >
                    <option value="" selected>--</option>
                    <option value="1">Excel Indonesia</option>
                    <option value="2">Excel English</option>
                    </select>   
                    <span class="input-group-text" id="inputGroupPrepend2">
                    <a id="download" name="download"><img src="../img/download.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>               
                  </div>
                </div>
                <?php } ?>
              </form>
</div></div>   
<?php }?>

<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<?php
            $query    =mysqli_query($conn, "SELECT * FROM db_mutubuah WHERE tahun='2022' and periode='9' and estate='BGA' and id_detail='RPNS' ");
            $data    =mysqli_fetch_array($query);
            $n_mapel    =array($tsdhi);  
            $jml_mapel    =count($n_mapel);  
            $sum_mapel    =array_sum($n_mapel);
            $rata_rata    =$sum_mapel / $jml_mapel;
            
            echo "Jumlah Mapel= ";echo $jml_mapel;
            echo "<br />Tota Nilai= ";echo $sum_mapel;
            echo "<br />Nilai Rata-rata= ";echo $rata_rata;
?>

</div></div></div></div></section>