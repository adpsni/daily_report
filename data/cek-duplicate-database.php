<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
//echo '	<script type="text/javascript">
//		var currURL = window.location.href;
//		var url = (currURL.split(window.location.host)[1]).split("?")[0];
//		window.history.pushState({}, document.title, url);
 //   </script  ';
$time_sekarang = time();	     
$skr = date("Y-m-d",strtotime("-0 days",$time_sekarang));
$sekarang = substr($skr,8,2);

if(isset($_GET['db'])){$db = $_GET['db'];}else{$db='';}
if(isset($_GET['bln'])){$bln = $_GET['bln'];}else{$bln='';}
if(isset($_GET['thn'])){$thn1 = $_GET['thn'];}else{$thn1 =  substr($skr,0,4);}
if(substr(substr($skr,5,2),0,1)==0){$bulan = substr(substr($skr,5,2),1);}else{$bulan = substr($skr,5,2);}
if(isset($_GET['bln'])){$bln1 = $bln;}else{$bln1 = $bulan;}
if($bln1==10){$periode ='OKTOBER';}elseif($bln1==11){$periode ='NOVEMBER';}elseif($bln1==12){$periode ='DESEMBER';}
else{$periode = bulan_angka($bln1);}
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>Cek Duplicate Data in Database</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
<form class="row g-2" >              

<div class="col-md-2"><div class="input-group">
<span class="input-group-text" id="inputGroupPrepend2">Bulan</span> 
<select id="bln" name="bln" aria-describedby="inputGroupPrepend2" class="form-control" required >
            <option value="<?php echo $bln1 ?>"  selected><?php echo $periode ?></option>
            <option value="1" <?php if($bln1 == 1){ echo 'disabled';}else{echo'';} ?> >JANUARI</option>
            <option value="2" <?php if($bln1 == 2){ echo 'disabled';}else{echo'';} ?> >FEBRUARI</option>
            <option value="3" <?php if($bln1 == 3){ echo 'disabled';}else{echo'';} ?> >MARET</option>
            <option value="4" <?php if($bln1 == 4){ echo 'disabled';}else{echo'';} ?> >APRIL</option>
            <option value="5" <?php if($bln1 == 5){ echo 'disabled';}else{echo'';} ?> >MEI</option>
            <option value="6" <?php if($bln1 == 6){ echo 'disabled';}else{echo'';} ?> >JUNI</option>
            <option value="7" <?php if($bln1 == 7){ echo 'disabled';}else{echo'';} ?> >JULI</option>
            <option value="8" <?php if($bln1 == 8){ echo 'disabled';}else{echo'';} ?> >AGUSTUS</option>
            <option value="9" <?php if($bln1 == 9){ echo 'disabled';}else{echo'';} ?> >SEPTEMBER</option>
            <option value="10" <?php if($bln1 == 10){ echo 'disabled';}else{echo'';} ?> >OKTOBER</option>
            <option value="11" <?php if($bln1 == 11){ echo 'disabled';}else{echo'';} ?> >NOVEMBER</option>
            <option value="12" <?php if($bln1 == 12){ echo 'disabled';}else{echo'';} ?> >DESEMBER</option> 
</select>              
</div></div>

<div class="col-md-1"><div class="input-group">
<span class="input-group-text" id="inputGroupPrepend2">Thn</span> 
<select id="thn" name="thn" aria-describedby="inputGroupPrepend2" class="form-control" required >
<option value="2022" selected >2022</option>
<option value="2021" >2021</option>
</select>              
</div></div> 

<div class="col-md-2"><div class="input-group">
<span class="input-group-text" id="inputGroupPrepend2">Db</span> 
<select id="db" name="db" aria-describedby="inputGroupPrepend2" class="form-control" required >
            <option value="<?php echo $db; ?>" selected><?php echo $db; ?></option>
            <?php 
			$result = mysqli_query($conn,"SELECT * FROM db_menu_database group by db ");
			while($row = mysqli_fetch_array($result)) {	
			if($row['db']==$db){ $dis='disabled';}else{$dis='';}
			?>	            
            <option value="<?php echo $row['db'] ?>" <?php echo $dis ?> ><?php echo $row['db'] ?></option>
			<?php }   ?>
</select>              
</div></div>

<div class="col-2">
<button id="aksi" class="btn btn-primary">Cek Database</button>
</div>              
</form>
</div></div>  
<br>
 <!-- ============================================================== -->  
<div id="progress" class="progress-bar" role="progressbar" style="width:590px;border:1px solid #ccc;"></div>
<div id="isian"></div>                 
                                        

<?php
if(isset($_GET['db'])){


//$unhtks=mysqli_query($conn, "select tahun,periode,mill,ket,id_detail, count(*) as duplikat from db_mill group by tahun HAVING COUNT(duplikat)>1 ");
$unhtks=mysqli_query($conn, "select tahun, COUNT(tahun),
							 periode, COUNT(periode),
							 estate, COUNT(estate),
							 blok, COUNT(blok),
							 id_detail, COUNT(id_detail) 
							 from db_pusingan_blok GROUP BY tahun,periode,estate,blok,id_detail 
							 HAVING 
							 COUNT(tahun) > 1
							 COUNT(periode) > 1
							 COUNT(estate) > 1
							 COUNT(blok) > 1
							 COUNT(id_detail) > 1 ");
while($row = mysqli_fetch_array($unhtks)) {
	echo $row['tahun'].' | '.$row['periode'].' | '.$row['estate'].' | '.$row['blok'].' | '.$row['id_detail'].'<br>';
	//$vData=mysqli_query($conn, "select * from db_pusingan_blok where tahun='$thn1' and periode='$bln' and id_detail='$row[id_detail]' ");
//while($vDat = mysqli_fetch_array($vData)) {
//	echo $vDat['tahun'].' | '.$vDat['periode'].' | '.$vDat['mill'].' | '.$vDat['ket'].' | '.$vDat['id_detail'].'<br>';
//}
 }
 
} //$_GET['tgl'] ?>


	
