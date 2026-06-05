<?php  include 'index.php';  include 'fungsi.php'; include 'include.php'; //include 'footer.php'; include 'conn.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
$time_sekarang = time();	     
$skr = date("Y-m-d",strtotime("-0 days",$time_sekarang));
$skr1 = date("Y-m-d",strtotime("-1 days",$time_sekarang));
$sekarang = substr($skr,8,2);

$to = substr($skr1,8,2);
if(substr($to,0,1)==0){$tg1 = substr($to,1);}else{$tg1 = $to;}
if(isset($_GET['tgl'])){$tgl = $_GET['tgl'];}else{$tgl = $tg1;}

if(isset($_GET['bln'])){$bln = $_GET['bln'];}else{$bln='';}
if(isset($_GET['thn'])){$thn1 = $_GET['thn'];}else{$thn1 =  substr($skr,0,4);}
if(substr(substr($skr,5,2),0,1)==0){$bulan = substr(substr($skr,5,2),1);}else{$bulan = substr($skr,5,2);}
if(isset($_GET['bln'])){$bln1 = $bln;}else{$bln1 = $bulan;}
if($bln1==10){$periode ='OKTOBER';}elseif($bln1==11){$periode ='NOVEMBER';}elseif($bln1==12){$periode ='DESEMBER';}
else{$periode = bulan_angka($bln1);}
$total = sbln($bln1);
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>Kalkulasi Productivity DT</h1></div>

<div class="row"><div class="col-lg-12">
<form class="row g-2" >              
<div class="col-md-3"><div class="input-group-prepend">
<span class="input-group-text">Tgl</span>
	<select id="tgl" name="tgl" class="form-control select2bs4" style="width:40%">
	<option value="<?php if($tgl==''){echo '';}else{echo $tgl;} ?>" selected><?php if($tgl==''){echo '-';}else{echo $tgl;} ?></option>
	<option value="All" >All</option>
	<?php 
	$smu2 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' ");	
		while ($smu = mysqli_fetch_array($smu2)){
		if($smu['tgl']==$tgl){$f = 'disabled';}else{$f='';}
	echo '<option value="'.$smu['tgl'].'" '.$f.'>'.$smu['tgl'].'</option>
		'; }  ?>
	</select>

	<select id="bln" name="bln" class="form-control select2bs4" style="width:100%" required>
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

	<select id="thn" name="thn" class="form-control select2bs4" style="width:40%" required>
	<option value="2022" >2022</option>
	<option value="2023" selected >2023</option>
	<option value="2024" >2024</option>
	<option value="2025" >2025</option>
	</select>              
</div></div> 


<div class="col-2">
<input type="hidden" id="sekarang" name="sekarang" value="<?php echo $sekarang ?>" class="form-control" />
<button id="aksi" class="btn btn-primary">Kalkulasi</button>
</div>              
</form>
</div></div>  
<br>
 <!-- ============================================================== -->  
 <div id="progress" class="progress-bar" role="progressbar" 
        style="width:800px;height:30px;border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px; color: white; font-size: 20px; vertical-align: middle;display:none"></div>
		<div id="isian" style="display:none; font-size:16px; font-weight:bold"></div>       
<?php
if(isset($_GET['tgl'])){
    if(substr($user_name,0,5)=='Admin'){
    $unhtks=mysqli_query($conn, "SELECT * from db_region where em='DIVISI' and kkr='AKTIF' ");
    }elseif(substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
    $unhtks=mysqli_query($conn, "SELECT * from db_region where lokasi='$user_name' and em='DIVISI' and kkr='AKTIF' ");	
    }elseif(substr($user_name,0,3)=='REG'){
    $unhtks=mysqli_query($conn, "SELECT * from db_region where rg='$user_name' and em='DIVISI' and kkr='AKTIF' ");
    }elseif(substr($user_name,0,3)=='Are'){
    $unhtks=mysqli_query($conn, "SELECT * from db_region where ar='$user_name' and em='DIVISI' and kkr='AKTIF' ");	}
//=========================================
	$udt = 0;
	foreach ($unhtks as $i) { $udt++;
		$percent = intval($udt/mysqli_num_rows($unhtks) * 100)."%";
		if($tgl<=9){$t = '0'.$tgl;}else{$t = $tgl;}
		if($bln1<=9){$b = '0'.$bln1;}else{$b = $bln1;}
		$tgl2 = 'tgl'.$tgl;
		$tanggal = $thn1.'-'.$b.'-'.$t;
		
			$btec = mysqli_query($conn, "SELECT 
				SUM(CASE WHEN left(dateout,10)='$tanggal' and estate='".$i['nama_region']."' and int_ext='I' THEN netto ELSE 0 END) AS ton_ATBI,
				SUM(CASE WHEN left(dateout,10)='$tanggal' and estate='".$i['nama_region']."' and int_ext='E' THEN netto ELSE 0 END) AS ton_ATBE, 
				SUM(CASE WHEN left(dateout,10)='$tanggal' and estate='".$i['nama_region']."' and int_ext='I' THEN 1 ELSE 0 END) AS rit_ATBI,
				SUM(CASE WHEN left(dateout,10)='$tanggal' and estate='".$i['nama_region']."' and int_ext='E' THEN 1 ELSE 0 END) AS rit_ATBE
				FROM db_produksi_btec ");
			while ($r = mysqli_fetch_array($btec)) {
				$ATBI = $r['ton_ATBI'];
				$RTBI = $r['rit_ATBI'];
				$ATBE = $r['ton_ATBE'];
				$RTBE = $r['rit_ATBE'];
			}
			//echo $tanggal.' => '.$i['lokasi'].' => '.$i['rg'].' => '.$i['ar'].' => '.$i['nama_region'].' => '.$rit_ATBI.' => '.$ton_ATBI.' => '.$rit_ATBE.' => '.$ton_ATBE.'<br>';
			mysqli_query($conn, "UPDATE db_trs_tbsint_harian set " . $tgl2 . "='$ATBI' WHERE 
			tahun='$thn1' and periode='$bln1' and estate='".$i['nama_region']."' and id_detail='ATBI' ");
			mysqli_query($conn, "UPDATE db_trs_tbsint_harian set " . $tgl2 . "='$RTBI' WHERE 
			tahun='$thn1' and periode='$bln1' and estate='".$i['nama_region']."' and id_detail='RTBI' ");

			mysqli_query($conn, "UPDATE db_trs_tbsint_harian set " . $tgl2 . "='$ATBE' WHERE 
			tahun='$thn1' and periode='$bln1' and estate='".$i['nama_region']."' and id_detail='ATBE' ");
			mysqli_query($conn, "UPDATE db_trs_tbsint_harian set " . $tgl2 . "='$RTBE' WHERE 
			tahun='$thn1' and periode='$bln1' and estate='".$i['nama_region']."' and id_detail='RTBE' ");

			echo '<script language="javascript">
			$("#progress, #isian").show();
			document.getElementById("progress").innerHTML="<div style=\"width: ' . $percent . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px; color: white; font-size: 15px; vertical-align: middle;height:25px; background-color:#006;\">' . $percent . '</div>";   
			document.getElementById("isian").innerHTML="Proses Sincron Data .....";
			</script>';
	}
}




?>
