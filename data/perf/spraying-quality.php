<?php
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
   </script>  ';
function font_perf($p){
if($p>0 and $p<=50 ){$wf = '#000';}//Poor
elseif($p>50 and $p<=70 ){$wf = '#FFF';}//Fair
elseif($p>70 and $p<=80 ){$wf = '#FFF';}//Satisfactory
elseif($p>80 and $p<=90 ){$wf = '#FFF';}//Good
elseif($p>90 and $p<=1000 ){$wf = '#000';}//Excellent
else{ $wf = '#000';}
return $wf;}

include '../conn.php'; include '../fungsi.php';
$time_sekarang = time();
if($user_name=='Administrator' or $user_name=='Admin'){$balik = 'BGA';}
elseif(substr($user_name,0,3)=='REG' or substr($user_name,0,3)=='Are' or substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
$balik = $user_name;}else{$balik = '';}
if(isset($_GET['pu'])==''){$pu = $balik;}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");	
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;}   
       
if(isset($_GET['bln'])==''){$bln1 = substr(date("Y-m-d",strtotime("-0 days",$time_sekarang)),5,2);}else{$bln1 = $_GET['bln'];}
if(isset($_GET['thn'])==''){$thn1 = substr(date("Y-m-d",strtotime("-0 days",$time_sekarang)),0,4);}else{$thn1 = $_GET['thn'];}
//if(isset($_GET['pi'])==''){$pi = date("Y-m-d",strtotime("-0 days",$time_sekarang));}else{$pi = $_GET['pi'];}
//if($pi==''){$pi = date("Y-m-d",strtotime("-0 days",$time_sekarang));}else{$pi = $pi;}
//$w0 = substr($pi,8,2);
//$xb0 = substr($pi,5,2);
$bln1 = str_replace('b','',$bln1); 
//$thn1 = substr($pi,0,4); $thn2 = $thn1-1;
if(substr($bln1,0,1)==0){$bln1 = substr($bln1,1);}else{$bln1 = $bln1;}

if($bln1==10){$periode ='OKTOBER';}elseif($bln1==11){$periode ='NOVEMBER';}elseif($bln1==12){$periode ='DESEMBER';}
else{$periode = bulan_angka($bln1);}
?>
<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
	<?php if($mode=='Dekstop'){
    echo "<meta http-equiv='refresh' content='30;URL=manuring-quality.php?pu=".$pu."&bln=".$bln1."&thn=".$thn1."' />";	
	echo '<link rel="shortcut icon" type="image/x-icon" href="../../img/bga2.png">';
	echo '    <a class="left carousel-control" href="harvesting-quality.php?pu='.$pu.'&bln='.$bln1.'&thn='.$thn1.'" role="button" data-slide="prev">
      <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
      <span class="back">Back</span>
    </a>
    <a class="right carousel-control" href="manuring-quality.php?pu='.$pu.'&bln='.$bln1.'&thn='.$thn1.'" role="button" data-slide="next">
      <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
      <span class="next">Next</span>
    </a>';
	$uk_fon = 50;
    }else{
	$uk_fon = 40;	
	echo '<link rel="shortcut icon" type="image/x-icon" href="../../img/bga2.png">';
	echo '    <a class="left carousel-control" href="harvesting-quality.php?pu='.$pu.'&bln='.$bln1.'&thn='.$thn1.'" role="button" data-slide="prev">
      <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
      <span class="back">Back</span>
    </a>
    <a class="right carousel-control" href="manuring-quality.php?pu='.$pu.'&bln='.$bln1.'&thn='.$thn1.'" role="button" data-slide="next">
      <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
      <span class="next">Next</span>
    </a>';	  } ?>     
    <title>Spraying Quality</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- favicon
		============================================ -->
    <link rel="shortcut icon" type="image/x-icon" href="../../img/bga2.png">
    <!-- Google Fonts
		============================================ -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,700,900" rel="stylesheet">
    <!-- Bootstrap CSS
		============================================ -->
    <link rel="stylesheet" href="../../style_perf/css/bootstrap.min.css">
    <!-- Bootstrap CSS
		============================================ -->
    <link rel="stylesheet" href="../../style_perf/css/font-awesome.min.css">
    <!-- owl.carousel CSS
		============================================ -->
    <link rel="stylesheet" href="../../style_perf/css/owl.carousel.css">
    <link rel="stylesheet" href="../../style_perf/css/owl.theme.css">
    <link rel="stylesheet" href="../../style_perf/css/owl.transitions.css">
    <!-- animate CSS
		============================================ -->
    <link rel="stylesheet" href="../../style_perf/css/animate.css">
    <!-- normalize CSS
		============================================ -->
    <link rel="stylesheet" href="../../style_perf/css/normalize.css">
    <!-- meanmenu icon CSS
		============================================ -->
    <link rel="stylesheet" href="../../style_perf/css/meanmenu.min.css">
    <!-- main CSS
		============================================ -->
    <link rel="stylesheet" href="../../style_perf/css/main.css">
    <!-- educate icon CSS
		============================================ -->
    <link rel="stylesheet" href="../../style_perf/css/educate-custon-icon.css">
    <!-- morrisjs CSS
		============================================ -->
    <link rel="stylesheet" href="../../style_perf/css/morrisjs/morris.css">
    <!-- mCustomScrollbar CSS
		============================================ -->
    <link rel="stylesheet" href="../../style_perf/css/scrollbar/jquery.mCustomScrollbar.min.css">
    <!-- metisMenu CSS
		============================================ -->
    <link rel="stylesheet" href="../../style_perf/css/metisMenu/metisMenu.min.css">
    <link rel="stylesheet" href="../../style_perf/css/metisMenu/metisMenu-vertical.css">
    <!-- calendar CSS
		============================================ -->
    <link rel="stylesheet" href="../../style_perf/css/calendar/fullcalendar.min.css">
    <link rel="stylesheet" href="../../style_perf/css/calendar/fullcalendar.print.min.css">
    <!-- style CSS
		============================================ -->
    <link rel="stylesheet" href="../../style_perf/style.css">
    <!-- responsive CSS
		============================================ -->
    <link rel="stylesheet" href="../../style_perf/css/responsive.css">
    <!-- modernizr JS
		============================================ -->
    <script src="../../style_perf/js/vendor/modernizr-2.8.3.min.js"></script>
</head>

<body style="zoom: <?php echo $zoom ?>">
    <!--[if lt IE 8]>
		<p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
	<![endif]-->
    <!-- Start Left menu area -->
<?php
$bulan = 'b'.$bln1;
$esum = perf_sum($pu);

$list_max=array(); $list_min=array();
$ls = mysqli_query($conn, "SELECT * FROM db_work_quality_bln WHERE tahun='$thn1' and id_detail='PSPT' and ".$esum." ");
while ($v = mysqli_fetch_array($ls)){ 
$pj = mysqli_query($conn, "SELECT * FROM db_pejabat_unit where estate='".$v['estate']."'  ");
while ($f = mysqli_fetch_array($pj)){ $nik = $f[$bulan];}
$nm = mysqli_query($conn, "SELECT * FROM db_pejabat where nik='$nik'  ");
while ($f = mysqli_fetch_array($nm)){ $nama = $f['nama']; $nama_tampil = $f['nama_tampil'];}
$ck = mysqli_query($conn, "SELECT * FROM db_region where nama_region='".$v['estate']."'  ");
while ($f = mysqli_fetch_array($ck)){ $lokasi = $f['lokasi']; $region =  $f['rg']; $area =  $f['ar'];}
//======================================================================== BGA
if($pu=='BGA'){
	if(substr($v['estate'],0,3)=='ARE' and $v[$bulan]>0){
		if($v[$bulan]>0 and $v[$bulan]<=50 ){$wpb = 'analytics-edu5';}//Poor
		elseif($v[$bulan]>50 and $v[$bulan]<=70 ){$wpb = 'analytics-edu4';}//Fair
		elseif($v[$bulan]>70 and $v[$bulan]<=80 ){$wpb = 'analytics-edu3';}//Satisfactory
		elseif($v[$bulan]>80 and $v[$bulan]<=90 ){$wpb = 'analytics-edu2';}//Good
		elseif($v[$bulan]>90 and $v[$bulan]<=1000 ){$wpb = 'analytics-edu1';}//Excellent
		
		array_push($list_max, array('data' => $v[$bulan], 'estate' =>  $v['estate'],'nama' => $nama, 'nama_tampil' => $nama_tampil, 'pb' => $wpb )); 
		array_push($list_min, array('data' => $v[$bulan], 'estate' =>  $v['estate'],'nama' => $nama, 'nama_tampil' => $nama_tampil, 'pb' => $wpb )); 
	}
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU'){
//======================================================================== PROVINSI	
	if(substr($v['estate'],0,3)=='ARE' and $lokasi==$pu and $v[$bulan]>0){
		if($v[$bulan]>0 and $v[$bulan]<=50 ){$wpb = 'analytics-edu5';}//Poor
		elseif($v[$bulan]>50 and $v[$bulan]<=70 ){$wpb = 'analytics-edu4';}//Fair
		elseif($v[$bulan]>70 and $v[$bulan]<=80 ){$wpb = 'analytics-edu3';}//Satisfactory
		elseif($v[$bulan]>80 and $v[$bulan]<=90 ){$wpb = 'analytics-edu2';}//Good
		elseif($v[$bulan]>90 and $v[$bulan]<=1000 ){$wpb = 'analytics-edu1';}//Excellent
		
		array_push($list_max, array('data' => $v[$bulan], 'estate' =>  $v['estate'],'nama' => $nama, 'nama_tampil' => $nama_tampil, 'pb' => $wpb )); 
		array_push($list_min, array('data' => $v[$bulan], 'estate' =>  $v['estate'],'nama' => $nama, 'nama_tampil' => $nama_tampil, 'pb' => $wpb )); 
	}
}elseif(substr($pu,0,3)=='REG'){
//======================================================================== REGION	
	if(substr($v['estate'],3,1)=='E' and substr($v['estate'],4,1)=='' and $v['id_region']==$region and $v[$bulan]>0){
		if($v[$bulan]>0 and $v[$bulan]<=50 ){$wpb = 'analytics-edu5';}//Poor
		elseif($v[$bulan]>50 and $v[$bulan]<=70 ){$wpb = 'analytics-edu4';}//Fair
		elseif($v[$bulan]>70 and $v[$bulan]<=80 ){$wpb = 'analytics-edu3';}//Satisfactory
		elseif($v[$bulan]>80 and $v[$bulan]<=90 ){$wpb = 'analytics-edu2';}//Good
		elseif($v[$bulan]>90 and $v[$bulan]<=1000 ){$wpb = 'analytics-edu1';}//Excellent
		
		array_push($list_max, array('data' => $v[$bulan], 'estate' =>  $v['estate'],'nama' => $nama, 'nama_tampil' => $nama_tampil, 'pb' => $wpb )); 
		array_push($list_min, array('data' => $v[$bulan], 'estate' =>  $v['estate'],'nama' => $nama, 'nama_tampil' => $nama_tampil, 'pb' => $wpb )); 
	}
}elseif(substr($pu,0,4)=='Area'){
//======================================================================== AREA	
	if(substr($v['estate'],3,1)=='E' and substr($v['estate'],4,1)=='' and $v['id_area']==$area and $v[$bulan]>0){
		if($v[$bulan]>0 and $v[$bulan]<=50 ){$wpb = 'analytics-edu5';}//Poor
		elseif($v[$bulan]>50 and $v[$bulan]<=70 ){$wpb = 'analytics-edu4';}//Fair
		elseif($v[$bulan]>70 and $v[$bulan]<=80 ){$wpb = 'analytics-edu3';}//Satisfactory
		elseif($v[$bulan]>80 and $v[$bulan]<=90 ){$wpb = 'analytics-edu2';}//Good
		elseif($v[$bulan]>90 and $v[$bulan]<=1000 ){$wpb = 'analytics-edu1';}//Excellent
		
		array_push($list_max, array('data' => $v[$bulan], 'estate' =>  $v['estate'],'nama' => $nama, 'nama_tampil' => $nama_tampil, 'pb' => $wpb )); 
		array_push($list_min, array('data' => $v[$bulan], 'estate' =>  $v['estate'],'nama' => $nama, 'nama_tampil' => $nama_tampil, 'pb' => $wpb )); 
	}		
}elseif(substr($pu,3,1)=='E'){
//======================================================================== ESTATE	
	if(substr($v['estate'],3,1)=='E' and substr($v['estate'],4,1)>'' and substr($v['estate'],0,4)==$pu and $v[$bulan]>0){
		if($v[$bulan]>0 and $v[$bulan]<=50 ){$wpb = 'analytics-edu5';}//Poor
		elseif($v[$bulan]>50 and $v[$bulan]<=70 ){$wpb = 'analytics-edu4';}//Fair
		elseif($v[$bulan]>70 and $v[$bulan]<=80 ){$wpb = 'analytics-edu3';}//Satisfactory
		elseif($v[$bulan]>80 and $v[$bulan]<=90 ){$wpb = 'analytics-edu2';}//Good
		elseif($v[$bulan]>90 and $v[$bulan]<=1000 ){$wpb = 'analytics-edu1';}//Excellent
		
		array_push($list_max, array('data' => $v[$bulan], 'estate' =>  $v['estate'],'nama' => $nama, 'nama_tampil' => $nama_tampil, 'pb' => $wpb )); 
		array_push($list_min, array('data' => $v[$bulan], 'estate' =>  $v['estate'],'nama' => $nama, 'nama_tampil' => $nama_tampil, 'pb' => $wpb )); 
	}
	
}//END IF
} // END WHILE


arsort($list_max);
$mx = 0;
foreach ($list_max as $key => $val) { $mx++;
	if($mx==1){$max_unit1 = $val['estate']; $max_data1 = $val['data']; $max_nama1 = $val['nama']; $max_nama_tampil1 = $val['nama_tampil']; $max_pb1 = $val['pb']; }
elseif($mx==2){$max_unit2 = $val['estate']; $max_data2 = $val['data']; $max_nama2 = $val['nama']; $max_nama_tampil2 = $val['nama_tampil']; $max_pb2 = $val['pb']; }
elseif($mx==3){$max_unit3 = $val['estate']; $max_data3 = $val['data']; $max_nama3 = $val['nama']; $max_nama_tampil3 = $val['nama_tampil']; $max_pb3 = $val['pb']; }
}

sort($list_min);
$mn = 0;
foreach ($list_min as $key => $val) { $mn++;
	if($mn==1){$min_unit1 = $val['estate']; $min_data1 = $val['data']; $min_nama1 = $val['nama']; $min_nama_tampil1 = $val['nama_tampil']; $min_pb1 = $val['pb']; }
elseif($mn==2){$min_unit2 = $val['estate']; $min_data2 = $val['data']; $min_nama2 = $val['nama']; $min_nama_tampil2 = $val['nama_tampil']; $min_pb2 = $val['pb']; }
elseif($mn==3){$min_unit3 = $val['estate']; $min_data3 = $val['data']; $min_nama3 = $val['nama']; $min_nama_tampil3 = $val['nama_tampil']; $min_pb3 = $val['pb']; }
}

$whrmx1 = perf_count($max_unit1);
$whrmx2 = perf_count($max_unit2);
$whrmx3 = perf_count($max_unit3);		
$cmx1 = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM db_region where ".$whrmx1."  "));
$cmx2 = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM db_region where ".$whrmx2."  "));
$cmx3 = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM db_region where ".$whrmx3."  "));
$whrmn1 = perf_count($min_unit1);
$whrmn2 = perf_count($min_unit2);
$whrmn3 = perf_count($min_unit3);		
$cmn1 = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM db_region where ".$whrmn1."  "));
$cmn2 = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM db_region where ".$whrmn2."  "));
$cmn3 = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM db_region where ".$whrmn3."  "));
$max_data = max($cmx1,$cmx2,$cmx3,$cmn1,$cmn2,$cmn3);
?>
<style> a {    text-decoration: none;    display: inline-block;    padding: 20px;    font-size: 35px;    width: 40px;    text-align: center; } .back:hover {    background-color: #ddd;    color: black; } .next:hover {    background-color: rgb(121, 37, 133);    color: white; } .back {    border-radius: 50%;    background-color: #acacac;    color: black; } .next {    border-radius: 50%;    background-color: rgb(68, 30, 112);    color: white; } </style>
<br>
<main id="main" class="main">
<div class="pagetitle" align="center">
<h1 style="font-size:<?php echo $uk_fon ?>px;font-family:Bernard MT Condensed">
<button class="btn btn-success" onclick="plus()">+</button>
 SPRAYING QUALITY <?php echo uk($pu) ?> – <?php echo $periode.' '.$thn1 ?> 
<button class="btn btn-success" onclick="minus()">-</button>
</h1>
</div><!-- End Page Title -->

<?php if($mode=='Dekstop'){ ?> 
<section class="section">
        <div class="code-editor-area mg-b-15">
            <div class="container-fluid">
                <div class="row" align="center">
                    <div class="col-lg-6">
                        <div class="student-inner-std res-mg-b-30" style="background:#00F;color:#FFF">
                            <div class="student-dtl">
                                <h3>TIGA PERINGKAT TERATAS</h3>
                            </div>
                        </div>
                    </div>                                          
                    <div class="col-lg-6">
                        <div class="student-inner-std res-mg-b-30" style="background:#F00;color:#FFF">
                            <div class="student-dtl">
                                <h3>TIGA PERINGKAT TERBAWAH</h3>             
                            </div>
                        </div>
                    </div>
</div></div></div>
</section>
<?php } ?>

<section class="section">
        <div class="code-editor-area mg-b-15">
            <div class="container-fluid">
                <div class="row" align="center">

                    <div class="col-lg-2">
                        <div class="student-inner-std res-mg-b-30">
                        <br>
                            <div class="blog-image">
                               <img src="../../foto/<?php echo $max_nama1 ?>.jpeg" alt="" 
                               style="width:200px; height:250px;border-radius:2em;border:1px solid #089975;box-shadow: 1px 1px 1px 4px rgb(255, 255, 255);padding:4px"/>
                                <div class="blog-date" style=" margin-left:40px;height:80px;width:80px">
                                <p><span class="blog-day" style="font-size:20px"><?php if($max_data1==0){echo '';}else{echo '1';} ?></span>
                                <br><span class="blog-day" style="font-size:20px"><?php echo str_replace('AREA_','AR',$max_unit1) ?></span></p>
                                </div>                                  
                            </div>
                            
                            <div class="student-dtl">
                                <h3><?php if($max_nama_tampil1==''){echo '-';}else{echo $max_nama_tampil1;} ?></h3>
                                <div class="skill-content-3 analytics-edu <?php echo $max_pb1 ?>">
                                <div class="skill">
                                    <div class="progress" style="height:25px">
                                        <div class="lead-content">
                                            <h3><span class="counter"><?php echo round($max_data1,2) ?></span> Point</h3>
                                        </div>
                                        <div class="progress-bar wow fadeInLeft" data-progress="<?php echo round($max_data1,2) ?>%" style="width: <?php echo round($max_data1,2) ?>%; height:25px" data-wow-duration="1.5s" data-wow-delay="1.2s"> 
                                        <span><?php echo round($max_data1,2) ?> Point</span>
                                        </div>
                                    </div>
                                </div>
                                </div>                                
<br>
<div style="padding-top: 3px;">
    <div class="table_wrapper2">
        <div class="tableFixHead2">
            <table class="table datatable">
                <thead>
<th scope="col" class="text-white bg-primary" style="position: sticky;text-align:center;">No</th>
<th scope="col" class="text-white bg-primary" style="text-align:center;">Unit</th>
<th scope="col" class="text-white bg-primary" style="text-align:center;">Skor</th>
</thead>

<?php 
$point_max1 = array();
if(substr($max_unit1,0,3)=='REG'){
$Where = "lokasi='".$max_unit1."' and rank='AREA' ";}
elseif(substr($max_unit1,0,4)=='AREA'){
$Where = "ar='".$max_unit1."' and rank='ESTATE' ";}
elseif(substr($max_unit1,3,1)=='E'){
$Where = "kelompok='".$max_unit1."' and rank='DIVISI' and kkr='AKTIF' ";}		
$ck = mysqli_query($conn, "SELECT * FROM db_region where ".$Where."  ");
while ($f = mysqli_fetch_array($ck)){ $unit = $f['nama_region']; $area = $f['ar'];
$ls = mysqli_query($conn, "SELECT * FROM db_work_quality_bln WHERE tahun='$thn1' and id_detail='PSPT' and estate='$unit' ");
while ($v = mysqli_fetch_array($ls)){$poin = $v[$bulan]; }
		if($poin>0 and $poin<=50 ){$wb1 = $merah; $wf1 = $putih;}//Poor // Merah
		elseif($poin>50 and $poin<=70 ){$wb1 = $kuning; $wf1 = $hitam;}//Fair // Kuning
		elseif($poin>70 and $poin<=80 ){$wb1 = $lime; $wf1 = $hitam;}//Satisfactory // Kuning Tua
		elseif($poin>80 and $poin<=90 ){$wb1 = $hijau; $wf1 = $hitam;}//Good // Biru
		elseif($poin>90 and $poin<=1000 ){$wb1 = $biru; $wf1 = $putih;}//Excellent // Hijau	
		else{$wb1 = ''; $wf1 = $hitam;}	
array_push($point_max1, array('dmax1' => $poin, 'emax1' =>  $unit , 'wb' => $wb1, 'wf' => $wf1)); }
arsort($point_max1);
$n=1;
foreach ($point_max1 as $key => $val) {
?>	
<tr>
<td scope="row" style="vertical-align:middle" align="center"><?php echo $n++; ?></td>
<td scope="row" style="vertical-align:middle" align="center"><?php echo $val['emax1']; ?></td>
<td scope="row" style="vertical-align:middle;background:<?php echo $val['wb'] ?>;color:<?php echo $val['wf'] ?>" align="right"><?php echo number_format($val['dmax1'],2); ?></td>
</tr>
<?php } 
if(($max_data-$cmx1)>0){$tbh = ($max_data-$cmx1); }else{$tbh=0;}
for($x=1;$x<=$tbh;$x++){$no2 = $cmx1+$x;
echo '<tr>
<td scope="row" style="vertical-align:middle" align="center">'.$no2.'</td>
<td scope="row" style="vertical-align:middle" align="center"></td>
<td scope="row" style="vertical-align:middle" align="right"></td>			
</tr>';
 }    ?>
</table>
</div></div></div>                     
                            </div>
                        </div>
                    </div>
                    
                                                                    
                    <div class="col-lg-2">
                        <div class="student-inner-std res-mg-b-30">
                        <br>
                            <div class="blog-image">
                                <img src="../../foto/<?php echo $max_nama2 ?>.jpeg" alt="" 
                                style="width:200px; height:250px;border-radius:2em;border:1px solid #089975;box-shadow: 1px 1px 1px 4px rgb(255, 255, 255);padding:4px"/>
                                <div class="blog-date" style=" margin-left:40px;height:80px;width:80px">
                                <p><span class="blog-day" style="font-size:20px"><?php if($max_data2==0){echo '';}else{echo '2';} ?></span>
                                <br><span class="blog-day" style="font-size:20px"><?php echo str_replace('AREA_','AR',$max_unit2) ?></span></p>
                                </div>                                
                            </div>

                            <div class="student-dtl">
                                <h3><?php if($max_nama_tampil2==''){echo '-';}else{echo $max_nama_tampil2;} ?></h3>
                                <div class="skill-content-3 analytics-edu <?php echo $max_pb2 ?>">
                                <div class="skill">
                                    <div class="progress" style="height:25px">
                                        <div class="lead-content">
                                            <h3><span class="counter"><?php echo round($max_data2,2) ?></span> Point</h3>
                                        </div>
                                        <div class="progress-bar wow fadeInLeft" data-progress="<?php echo round($max_data2,2) ?>%" style="width: <?php echo round($max_data2,2) ?>%; height:25px" data-wow-duration="1.5s" data-wow-delay="1.2s"> 
                                        <span><?php echo round($max_data2,2) ?> Point</span>
                                        </div>
                                    </div>
                                </div>
                                </div>                                
<br>
<div style="padding-top: 3px;">
    <div class="table_wrapper2">
        <div class="tableFixHead2">
            <table class="table datatable">
                <thead>
<th scope="col" class="text-white bg-primary" style="position: sticky;text-align:center;">No</th>
<th scope="col" class="text-white bg-primary" style="text-align:center;">Unit</th>
<th scope="col" class="text-white bg-primary" style="text-align:center;">Skor</th>
</thead>

<?php
$point_max2 = array();
if(substr($max_unit2,0,3)=='REG'){
$Where = "lokasi='".$max_unit2."' and rank='AREA' ";}
elseif(substr($max_unit2,0,4)=='AREA'){
$Where = "ar='".$max_unit2."' and rank='ESTATE' ";}
elseif(substr($max_unit2,3,1)=='E'){
$Where = "kelompok='".$max_unit2."' and rank='DIVISI' and kkr='AKTIF' ";}		
$ck = mysqli_query($conn, "SELECT * FROM db_region where ".$Where."  ");
while ($f = mysqli_fetch_array($ck)){ $unit = $f['nama_region']; $area = $f['ar'];
$ls = mysqli_query($conn, "SELECT * FROM db_work_quality_bln WHERE tahun='$thn1' and id_detail='PSPT' and estate='$unit' ");
while ($v = mysqli_fetch_array($ls)){$poin = $v[$bulan]; }
		if($poin>0 and $poin<=50 ){$wb1 = $merah; $wf1 = $putih;}//Poor // Merah
		elseif($poin>50 and $poin<=70 ){$wb1 = $kuning; $wf1 = $hitam;}//Fair // Kuning
		elseif($poin>70 and $poin<=80 ){$wb1 = $lime; $wf1 = $hitam;}//Satisfactory // Kuning Tua
		elseif($poin>80 and $poin<=90 ){$wb1 = $hijau; $wf1 = $hitam;}//Good // Biru
		elseif($poin>90 and $poin<=1000 ){$wb1 = $biru; $wf1 = $putih;}//Excellent // Hijau	
		else{$wb1 = ''; $wf1 = $hitam;}	
array_push($point_max2, array('dmax2' => $poin, 'emax2' =>  $unit , 'wb' => $wb1, 'wf' => $wf1)); }
arsort($point_max2);
$n=1;
foreach ($point_max2 as $key => $val) {
?>	
<tr>
<td scope="row" style="vertical-align:middle" align="center"><?php echo $n++; ?></td>
<td scope="row" style="vertical-align:middle" align="center"><?php echo $val['emax2']; ?></td>
<td scope="row" style="vertical-align:middle;background:<?php echo $val['wb'] ?>;color:<?php echo $val['wf'] ?>" align="right"><?php echo number_format($val['dmax2'],2); ?></td>
</tr>
<?php } 
if(($max_data-$cmx2)>0){$tbh = ($max_data-$cmx2); }else{$tbh=0;}
for($x=1;$x<=$tbh;$x++){$no2 = $cmx2+$x;
echo '<tr>
<td scope="row" style="vertical-align:middle" align="center">'.$no2.'</td>
<td scope="row" style="vertical-align:middle" align="center"></td>
<td scope="row" style="vertical-align:middle" align="right"></td>			
</tr>';
 }    ?>
</table>
</div></div></div>                            
                            </div>
                        </div>
                    </div>
                    

                    
                    <div class="col-lg-2">
                        <div class="student-inner-std res-mg-b-30">
                        <br>
                            <div class="blog-image">
                                <img src="../../foto/<?php echo $max_nama3 ?>.jpeg" alt="" 
                                style="width:200px; height:250px;border-radius:2em;border:1px solid #089975;box-shadow: 1px 1px 1px 4px rgb(255, 255, 255);padding:4px"/>
                                <div class="blog-date" style=" margin-left:40px;height:80px;width:80px">
                                <p><span class="blog-day" style="font-size:20px"><?php if($max_data3==0){echo '';}else{echo '3';} ?></span>
                                <br><span class="blog-day" style="font-size:20px"><?php echo str_replace('AREA_','AR',$max_unit3) ?></span></p>
                                </div>                                  
                            </div>
                            
                            <div class="student-dtl">
                                <h3><?php if($max_nama_tampil3==''){echo '-';}else{echo $max_nama_tampil3;} ?></h3>
                                <div class="skill-content-3 analytics-edu <?php echo $max_pb3 ?>">
                                <div class="skill">
                                    <div class="progress" style="height:25px">
                                        <div class="lead-content">
                                            <h3><span class="counter"><?php echo round($max_data3,2) ?></span> Point</h3>
                                        </div>
                                        <div class="progress-bar wow fadeInLeft" data-progress="<?php echo round($max_data3,2) ?>%" style="width: <?php echo round($max_data3,2) ?>%; height:25px" data-wow-duration="1.5s" data-wow-delay="1.2s"> 
                                        <span><?php echo round($max_data3,2) ?> Point</span>
                                        </div>
                                    </div>
                                </div>
                                </div>                              
<br>
<div style="padding-top: 3px;">
    <div class="table_wrapper2">
        <div class="tableFixHead2">
            <table class="table datatable">
                <thead>
<th scope="col" class="text-white bg-primary" style="position: sticky;text-align:center;">No</th>
<th scope="col" class="text-white bg-primary" style="text-align:center;">Unit</th>
<th scope="col" class="text-white bg-primary" style="text-align:center;">Skor</th>
</thead>
<?php
$point_max3 = array();
if(substr($max_unit3,0,3)=='REG'){
$Where = "lokasi='".$max_unit3."' and rank='AREA' ";}
elseif(substr($max_unit3,0,4)=='AREA'){
$Where = "ar='".$max_unit3."' and rank='ESTATE' ";}
elseif(substr($max_unit3,3,1)=='E'){
$Where = "kelompok='".$max_unit3."' and rank='DIVISI' and kkr='AKTIF' ";}		
$ck = mysqli_query($conn, "SELECT * FROM db_region where ".$Where."  ");
while ($f = mysqli_fetch_array($ck)){ $unit = $f['nama_region']; $area = $f['ar'];
$ls = mysqli_query($conn, "SELECT * FROM db_work_quality_bln WHERE tahun='$thn1' and id_detail='PSPT' and estate='$unit' ");
while ($v = mysqli_fetch_array($ls)){$poin = $v[$bulan]; }
		if($poin>0 and $poin<=50 ){$wb1 = $merah; $wf1 = $putih;}//Poor // Merah
		elseif($poin>50 and $poin<=70 ){$wb1 = $kuning; $wf1 = $hitam;}//Fair // Kuning
		elseif($poin>70 and $poin<=80 ){$wb1 = $lime; $wf1 = $hitam;}//Satisfactory // Kuning Tua
		elseif($poin>80 and $poin<=90 ){$wb1 = $hijau; $wf1 = $hitam;}//Good // Biru
		elseif($poin>90 and $poin<=1000 ){$wb1 = $biru; $wf1 = $putih;}//Excellent // Hijau	
		else{$wb1 = ''; $wf1 = $hitam;}	
array_push($point_max3, array('dmax3' => $poin, 'emax3' =>  $unit , 'wb' => $wb1, 'wf' => $wf1)); }
arsort($point_max3);
$n=1;
foreach ($point_max3 as $key => $val) {
?>	
<tr>
<td scope="row" style="vertical-align:middle" align="center"><?php echo $n++; ?></td>
<td scope="row" style="vertical-align:middle" align="center"><?php echo $val['emax3']; ?></td>
<td scope="row" style="vertical-align:middle;background:<?php echo $val['wb'] ?>;color:<?php echo $val['wf'] ?>" align="right"><?php echo number_format($val['dmax3'],2); ?></td>
</tr>
<?php } 
if(($max_data-$cmx3)>0){$tbh = ($max_data-$cmx3); }else{$tbh=0;}
for($x=1;$x<=$tbh;$x++){$no2 = $cmx3+$x;
echo '<tr>
<td scope="row" style="vertical-align:middle" align="center">'.$no2.'</td>
<td scope="row" style="vertical-align:middle" align="center"></td>
<td scope="row" style="vertical-align:middle" align="right"></td>			
</tr>';
 }    ?>
</table>
</div></div></div>                          
                            </div>
                        </div>
                    </div>
                    


                    <div class="col-lg-2">
                        <div class="student-inner-std res-mg-b-30">
                        <br>
                            <div class="blog-image">
                               <img src="../../foto/<?php echo $min_nama1 ?>.jpeg" alt="" 
                               style="width:200px; height:250px;border-radius:2em;border:1px solid #089975;box-shadow: 1px 1px 1px 4px rgb(255, 255, 255);padding:4px"/>
                                <div class="blog-date" style=" margin-left:40px;height:80px;width:80px;background:#F00">
                                <p><span class="blog-day" style="font-size:20px"><?php if($min_data1==0){echo '';}else{echo '1';} ?></span>
                                <br><span class="blog-day" style="font-size:20px"><?php echo str_replace('AREA_','AR',$min_unit1) ?></span></p>
                                </div>                                  
                            </div>
                            
                            <div class="student-dtl">
                                <h3><?php if($min_nama_tampil1==''){echo '-';}else{echo $min_nama_tampil1;} ?></h3>
                                <div class="skill-content-3 analytics-edu <?php echo $min_pb1 ?>">
                                <div class="skill">
                                    <div class="progress" style="height:25px">
                                        <div class="lead-content">
                                            <h3><span class="counter"><?php echo round($min_data1,2) ?></span> Point</h3>
                                        </div>
                                        <div class="progress-bar wow fadeInLeft" data-progress="<?php echo round($min_data1,2) ?>%" style="width:<?php echo round($min_data1,2) ?>%;height:25px;background:#F00" data-wow-duration="1.5s" data-wow-delay="1.2s"> 
                                        <span><?php echo round($min_data1,2) ?> Point</span>
                                        </div>
                                    </div>
                                </div>
                                </div>                                
<br>
<div style="padding-top: 3px;">
    <div class="table_wrapper2">
        <div class="tableFixHead2">
            <table class="table datatable">
                <thead>
<th scope="col" class="text-white bg-primary" style="position: sticky;text-align:center;">No</th>
<th scope="col" class="text-white bg-primary" style="text-align:center;">Unit</th>
<th scope="col" class="text-white bg-primary" style="text-align:center;">Skor</th>
</thead>
<?php
$point_min1 = array();
if(substr($min_unit1,0,3)=='REG'){
$Where = "lokasi='".$min_unit1."' and rank='AREA' ";}
elseif(substr($min_unit1,0,4)=='AREA'){
$Where = "ar='".$min_unit1."' and rank='ESTATE' ";}
elseif(substr($min_unit1,3,1)=='E'){
$Where = "kelompok='".$min_unit1."' and rank='DIVISI' and kkr='AKTIF' ";}		
$ck = mysqli_query($conn, "SELECT * FROM db_region where ".$Where."  ");
while ($f = mysqli_fetch_array($ck)){ $unit = $f['nama_region']; $area = $f['ar'];
$ls = mysqli_query($conn, "SELECT * FROM db_work_quality_bln WHERE tahun='$thn1' and id_detail='PSPT' and estate='$unit' ");
while ($v = mysqli_fetch_array($ls)){$poin = $v[$bulan]; }
		if($poin>0 and $poin<=50 ){$wb1 = $merah; $wf1 = $putih;}//Poor // Merah
		elseif($poin>50 and $poin<=70 ){$wb1 = $kuning; $wf1 = $hitam;}//Fair // Kuning
		elseif($poin>70 and $poin<=80 ){$wb1 = $lime; $wf1 = $hitam;}//Satisfactory // Kuning Tua
		elseif($poin>80 and $poin<=90 ){$wb1 = $hijau; $wf1 = $hitam;}//Good // Biru
		elseif($poin>90 and $poin<=1000 ){$wb1 = $biru; $wf1 = $putih;}//Excellent // Hijau	
		else{$wb1 = ''; $wf1 = $hitam;}	
array_push($point_min1, array('dmin1' => $poin, 'emin1' =>  $unit , 'wb' => $wb1, 'wf' => $wf1)); }
sort($point_min1);
$n=1;
foreach ($point_min1 as $key => $val) {
?>	
<tr>
<td scope="row" style="vertical-align:middle" align="center"><?php echo $n++; ?></td>
<td scope="row" style="vertical-align:middle" align="center"><?php echo $val['emin1']; ?></td>
<td scope="row" style="vertical-align:middle;background:<?php echo $val['wb'] ?>;color:<?php echo $val['wf'] ?>" align="right"><?php echo number_format($val['dmin1'],2); ?></td>
</tr>
<?php } 
if(($max_data-$cmn1)>0){$tbh = ($max_data-$cmn1); }else{$tbh=0;}
for($x=1;$x<=$tbh;$x++){$no2 = $cmn1+$x;
echo '<tr>
<td scope="row" style="vertical-align:middle" align="center">'.$no2.'</td>
<td scope="row" style="vertical-align:middle" align="center"></td>
<td scope="row" style="vertical-align:middle" align="right"></td>			
</tr>';
 }    ?>
</table>
</div></div></div>                            
                            </div>
                        </div>
                    </div>
                    
                                                                    
                    <div class="col-lg-2">
                        <div class="student-inner-std res-mg-b-30">
                        <br>
                            <div class="blog-image">
                                <img src="../../foto/<?php echo $min_nama2 ?>.jpeg" alt="" 
                                style="width:200px; height:250px;border-radius:2em;border:1px solid #089975;box-shadow: 1px 1px 1px 4px rgb(255, 255, 255);padding:4px"/>
                                <div class="blog-date" style=" margin-left:40px;height:80px;width:80px;background:#F00">
                                <p><span class="blog-day" style="font-size:20px"><?php if($min_data2==0){echo '';}else{echo '2';} ?></span>
                                <br><span class="blog-day" style="font-size:20px"><?php echo str_replace('AREA_','AR',$min_unit2) ?></span></p>
                                </div>                                
                            </div>

                            <div class="student-dtl">
                                <h3><?php if($min_nama_tampil2==''){echo '-';}else{echo $min_nama_tampil2;} ?></h3>
                                <div class="skill-content-3 analytics-edu <?php echo $min_pb2 ?>">
                                <div class="skill">
                                    <div class="progress" style="height:25px">
                                        <div class="lead-content">
                                            <h3><span class="counter"><?php echo round($min_data2,2) ?></span> Point</h3>
                                        </div>
                                        <div class="progress-bar wow fadeInLeft" data-progress="<?php echo round($min_data2,2) ?>%" style="width: <?php echo round($min_data2,2) ?>%; height:25px" data-wow-duration="1.5s" data-wow-delay="1.2s"> 
                                        <span><?php echo round($min_data2,2) ?> Point</span>
                                        </div>
                                    </div>
                                </div>
                                </div>                                
<br>
<div style="padding-top: 3px;">
    <div class="table_wrapper2">
        <div class="tableFixHead2">
            <table class="table datatable">
                <thead>
<th scope="col" class="text-white bg-primary" style="position: sticky;text-align:center;">No</th>
<th scope="col" class="text-white bg-primary" style="text-align:center;">Unit</th>
<th scope="col" class="text-white bg-primary" style="text-align:center;">Skor</th>
</thead>
<?php
$point_min2 = array();
if(substr($min_unit2,0,3)=='REG'){
$Where = "lokasi='".$min_unit2."' and rank='AREA' ";}
elseif(substr($min_unit2,0,4)=='AREA'){
$Where = "ar='".$min_unit2."' and rank='ESTATE' ";}
elseif(substr($min_unit2,3,1)=='E'){
$Where = "kelompok='".$min_unit2."' and rank='DIVISI' and kkr='AKTIF' ";}		
$ck = mysqli_query($conn, "SELECT * FROM db_region where ".$Where."  ");
while ($f = mysqli_fetch_array($ck)){ $unit = $f['nama_region']; $area = $f['ar'];
$ls = mysqli_query($conn, "SELECT * FROM db_work_quality_bln WHERE tahun='$thn1' and id_detail='PSPT' and estate='$unit' ");
while ($v = mysqli_fetch_array($ls)){$poin = $v[$bulan]; }
		if($poin>0 and $poin<=50 ){$wb1 = $merah; $wf1 = $putih;}//Poor // Merah
		elseif($poin>50 and $poin<=70 ){$wb1 = $kuning; $wf1 = $hitam;}//Fair // Kuning
		elseif($poin>70 and $poin<=80 ){$wb1 = $lime; $wf1 = $hitam;}//Satisfactory // Kuning Tua
		elseif($poin>80 and $poin<=90 ){$wb1 = $hijau; $wf1 = $hitam;}//Good // Biru
		elseif($poin>90 and $poin<=1000 ){$wb1 = $biru; $wf1 = $putih;}//Excellent // Hijau	
		else{$wb1 = ''; $wf1 = $hitam;}	
array_push($point_min2, array('dmin2' => $poin, 'emin2' =>  $unit , 'wb' => $wb1, 'wf' => $wf1)); }
sort($point_min2);
$n=1;
foreach ($point_min2 as $key => $val) {
?>	
<tr>
<td scope="row" style="vertical-align:middle" align="center"><?php echo $n++; ?></td>
<td scope="row" style="vertical-align:middle" align="center"><?php echo $val['emin2']; ?></td>
<td scope="row" style="vertical-align:middle;background:<?php echo $val['wb'] ?>;color:<?php echo $val['wf'] ?>" align="right"><?php echo number_format($val['dmin2'],2); ?></td>
</tr>
<?php } 
if(($max_data-$cmn2)>0){$tbh = ($max_data-$cmn2); }else{$tbh=0;}
for($x=1;$x<=$tbh;$x++){$no2 = $cmn2+$x;
echo '<tr>
<td scope="row" style="vertical-align:middle" align="center">'.$no2.'</td>
<td scope="row" style="vertical-align:middle" align="center"></td>
<td scope="row" style="vertical-align:middle" align="right"></td>			
</tr>';
 }    ?>
</table>
</div></div></div>                           
                            </div>
                        </div>
                    </div>
                    

                    
                    <div class="col-lg-2">
                        <div class="student-inner-std res-mg-b-30">
                        <br>
                            <div class="blog-image">
                                <img src="../../foto/<?php echo $min_nama3 ?>.jpeg" alt="" 
                                style="width:200px; height:250px;border-radius:2em;border:1px solid #089975;box-shadow: 1px 1px 1px 4px rgb(255, 255, 255);padding:4px"/>
                                <div class="blog-date" style=" margin-left:40px;height:80px;width:80px;background:#F00">
                                <p><span class="blog-day" style="font-size:20px"><?php if($min_data3==0){echo '';}else{echo '3';} ?></span>
                                <br><span class="blog-day" style="font-size:20px"><?php echo str_replace('AREA_','AR',$min_unit3) ?></span></p>
                                </div>                                  
                            </div>
                            
                            <div class="student-dtl">
                                <h3><?php if($min_nama_tampil3==''){echo '-';}else{echo $min_nama_tampil3;} ?></h3>
                                <div class="skill-content-3 analytics-edu <?php echo $min_pb3 ?>">
                                <div class="skill">
                                    <div class="progress" style="height:25px">
                                        <div class="lead-content">
                                            <h3><span class="counter"><?php echo round($min_data3,2) ?></span> Point</h3>
                                        </div>
                                        <div class="progress-bar wow fadeInLeft" data-progress="<?php echo round($min_data3,2) ?>%" style="width: <?php echo round($min_data3,2) ?>%; height:25px" data-wow-duration="1.5s" data-wow-delay="1.2s"> 
                                        <span><?php echo round($min_data3,2) ?> Point</span>
                                        </div>
                                    </div>
                                </div>
                                </div>                              
<br>
<div style="padding-top: 3px;">
    <div class="table_wrapper2">
        <div class="tableFixHead2">
            <table class="table datatable">
                <thead>
<th scope="col" class="text-white bg-primary" style="position: sticky;text-align:center;">No</th>
<th scope="col" class="text-white bg-primary" style="text-align:center;">Unit</th>
<th scope="col" class="text-white bg-primary" style="text-align:center;">Skor</th>
</thead>
<?php
$point_min3 = array();
if(substr($min_unit3,0,3)=='REG'){
$Where = "lokasi='".$min_unit3."' and rank='AREA' ";}
elseif(substr($min_unit3,0,4)=='AREA'){
$Where = "ar='".$min_unit3."' and rank='ESTATE' ";}
elseif(substr($min_unit3,3,1)=='E'){
$Where = "kelompok='".$min_unit3."' and rank='DIVISI' and kkr='AKTIF' ";}		
$ck = mysqli_query($conn, "SELECT * FROM db_region where ".$Where."  ");
while ($f = mysqli_fetch_array($ck)){ $unit = $f['nama_region']; $area = $f['ar'];
$ls = mysqli_query($conn, "SELECT * FROM db_work_quality_bln WHERE tahun='$thn1' and id_detail='PSPT' and estate='$unit' ");
while ($v = mysqli_fetch_array($ls)){$poin = $v[$bulan]; }
		if($poin>0 and $poin<=50 ){$wb1 = $merah; $wf1 = $putih;}//Poor // Merah
		elseif($poin>50 and $poin<=70 ){$wb1 = $kuning; $wf1 = $hitam;}//Fair // Kuning
		elseif($poin>70 and $poin<=80 ){$wb1 = $lime; $wf1 = $hitam;}//Satisfactory // Kuning Tua
		elseif($poin>80 and $poin<=90 ){$wb1 = $hijau; $wf1 = $hitam;}//Good // Biru
		elseif($poin>90 and $poin<=1000 ){$wb1 = $biru; $wf1 = $putih;}//Excellent // Hijau	
		else{$wb1 = ''; $wf1 = $hitam;}	
array_push($point_min3, array('dmin3' => $poin, 'emin3' =>  $unit , 'wb' => $wb1, 'wf' => $wf1)); }
sort($point_min3);
$n=1;
foreach ($point_min3 as $key => $val) {
?>	
<tr>
<td scope="row" style="vertical-align:middle" align="center"><?php echo $n++; ?></td>
<td scope="row" style="vertical-align:middle" align="center"><?php echo $val['emin3']; ?></td>
<td scope="row" style="vertical-align:middle;background:<?php echo $val['wb'] ?>;color:<?php echo $val['wf'] ?>" align="right"><?php echo number_format($val['dmin3'],2); ?></td>
</tr>
<?php } 
if(($max_data-$cmn3)>0){$tbh = ($max_data-$cmn3); }else{$tbh=0;}
for($x=1;$x<=$tbh;$x++){$no2 = $cmn3+$x;
echo '<tr>
<td scope="row" style="vertical-align:middle" align="center">'.$no2.'</td>
<td scope="row" style="vertical-align:middle" align="center"></td>
<td scope="row" style="vertical-align:middle" align="right"></td>			
</tr>';
 }    ?>
</table>
</div></div></div>                              
                            </div>
                        </div>
                    </div>
                    
</div></div></div>
</section>

    <!-- jquery
		============================================ -->
    <script src="../../style_perf/js/vendor/jquery-1.12.4.min.js"></script>
    <!-- bootstrap JS
		============================================ -->
    <script src="../../style_perf/js/bootstrap.min.js"></script>
    <!-- wow JS
		============================================ -->
    <script src="../../style_perf/js/wow.min.js"></script>
    <!-- price-slider JS
		============================================ -->
    <script src="../../style_perf/js/jquery-price-slider.js"></script>
    <!-- meanmenu JS
		============================================ -->
    <script src="../../style_perf/js/jquery.meanmenu.js"></script>
    <!-- owl.carousel JS
		============================================ -->
    <script src="../../style_perf/js/owl.carousel.min.js"></script>
    <!-- sticky JS
		============================================ -->
    <script src="../../style_perf/js/jquery.sticky.js"></script>
    <!-- scrollUp JS
		============================================ -->
    <script src="../../style_perf/js/jquery.scrollUp.min.js"></script>
    <!-- mCustomScrollbar JS
		============================================ -->
    <script src="../../style_perf/js/scrollbar/jquery.mCustomScrollbar.concat.min.js"></script>
    <script src="../../style_perf/js/scrollbar/mCustomScrollbar-active.js"></script>
    <!-- metisMenu JS
		============================================ -->
    <script src="../../style_perf/js/metisMenu/metisMenu.min.js"></script>
    <script src="../../style_perf/js/metisMenu/metisMenu-active.js"></script>
    <!-- morrisjs JS
		============================================ -->
    <script src="../../style_perf/js/sparkline/jquery.sparkline.min.js"></script>
    <script src="../../style_perf/js/sparkline/jquery.charts-sparkline.js"></script>
    <script src="../../style_perf/js/sparkline/sparkline-active.js"></script>
    <!-- calendar JS
		============================================ -->
    <script src="../../style_perf/js/calendar/moment.min.js"></script>
    <script src="../../style_perf/js/calendar/fullcalendar.min.js"></script>
    <script src="../../style_perf/js/calendar/fullcalendar-active.js"></script>
    <!-- plugins JS
		============================================ -->
    <script src="../../style_perf/js/plugins.js"></script>
    <!-- main JS
		============================================ -->
    <script src="../../style_perf/js/main.js"></script>
    <!-- tawk chat JS
		============================================ -->
    <script src="../../style_perf/js/tawk-chat.js"></script>
</body>

</html>

<script src="../../media/js/jquery-zoom.js"></script>
        <script>
        var currFFZoom = 1;
        var currIEZoom = <?php echo str_replace("%","",$zoom) ?>;

        function plus(){
            //alert('sad');
                var step = 0.01;
                currFFZoom += step;
                $('body').css('MozTransform','scale(' + currFFZoom + ')');
				//document.window.style.zoom = currIEZoom + '%';
                var stepie = 5;
                currIEZoom += stepie;
                $('body').css('zoom', ' ' + currIEZoom + '%');
				//document.window.style.zoom = currIEZoom + '%';
           
				$.ajax({ method: 'POST', url: '../zoom',
				data: {u : currIEZoom + '%'}, success: function(data){ 
				//alert(currIEZoom); 
				} });
				
		       //var url = "zoom?u=" + currIEZoom + '%';
               //window.location.href = url;				
          
        };

        function minus(){
            //alert('sad');
                var step = 0.01;
                currFFZoom -= step;
                $('body').css('MozTransform','scale(' + currFFZoom + ')');
				//document.window.style.zoom = currFFZoom + '%';
                var stepie = 5;
                currIEZoom -= stepie;
                $('body').css('zoom', ' ' + currIEZoom + '%');
				//document.window.style.zoom = currIEZoom + '%';

				$.ajax({ method: 'POST', url: '../zoom',
				data: {u : currIEZoom + '%'}, success: function(data){ 
				//alert(currIEZoom);
				} });
				
		       //var url = "zoom?u=" + currIEZoom + '%';
               //window.location.href = url;			
        };	
    </script>