<?php include '../conn.php'; include '../fungsi.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
   </script>  ';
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
<html>
<?php if($mode=='Dekstop'){
echo "<meta http-equiv='refresh' content='5;URL=harvesting-quality.php?pu=".$pu."&bln=".$bln1."&thn=".$thn1."' />";	
$uk_fon = 82;
}else{
$uk_fon = 40;	
 echo '<a href="../tbl_prod_int.php" class="back"></a>
 	   <a href="harvesting-quality.php?pu='.$pu.'&bln='.$bln1.'&thn='.$thn1.'" class="next"></a>';  }	 ?>
<link rel="shortcut icon" type="image/x-icon" href="../../img/bga2.png">
  <head>
     <title>Performance</title>
  </head>
  
<body background="../../img/Background-perf.jpg">
<link rel="stylesheet" href="../../style_perf/style.css">
<script src="../../style_perf/js/vendor/modernizr-2.8.3.min.js"></script>
<br>
<style> a {    text-decoration: none;    display: inline-block;    padding: 20px;    font-size: 35px;    width: 40px;    text-align: center; } .back:hover {    background-color: #ddd;    color: black; } .next:hover {    background-color: rgb(121, 37, 133);    color: white; } .back {    border-radius: 50%;    background-color: #acacac;    color: black; } .next {    border-radius: 50%;    background-color: rgb(68, 30, 112);    color: white; } </style>
<main id="main" class="main">
<div class="pagetitle" align="center">
<br><br><br>
<h1 style="font-size:<?php echo $uk_fon ?>px">PERFORMANCE QUALITY [<?php echo uk($pu) ?>]</h1>
<h3 style="font-size:<?php echo $uk_fon ?>px"><?php echo $periode." ".$thn1 ?></h3>
<h1 style="font-size:<?php echo $uk_fon ?>px;color:#00F;font-family:'Bernard MT Condensed'">- HARVESTING -</h1>
<h1 style="font-size:<?php echo $uk_fon ?>px;color:#00F;font-family:'Bernard MT Condensed'">- SPRAYING -</h1>
<h1 style="font-size:<?php echo $uk_fon ?>px;color:#00F;font-family:'Bernard MT Condensed'">- MANURING -</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->


</body>
<script src="../../style_perf/js/main.js"></script>
</html>

<script>
//jQuery(window).load(function() {
//  jQuery('.loading-example-container').fadeOut(1500);
//  jQuery('.loading-example-content').delay(1500).fadeIn(1500);
//});
</script>