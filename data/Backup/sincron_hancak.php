<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
$time_sekarang = time();	     
$skr = date("Y-m-d",strtotime("-0 days",$time_sekarang));
$sekarang = substr($skr,8,2);

$tgl = $_GET['tgl'];
if(isset($_GET['bln'])){$bln = $_GET['bln'];}else{$bln='';}
if(isset($_GET['thn'])){$thn1 = $_GET['thn'];}else{$thn1 =  substr($skr,0,4);}
if(substr(substr($skr,5,2),0,1)==0){$bulan = substr(substr($skr,5,2),1);}else{$bulan = substr($skr,5,2);}
if(isset($_GET['bln'])){$bln1 = $bln;}else{$bln1 = $bulan;}
if($bln1==10){$periode ='OKTOBER';}elseif($bln1==11){$periode ='NOVEMBER';}elseif($bln1==12){$periode ='DESEMBER';}
else{$periode = bulan_angka($bln1);}
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>Kalkulasi Hancak Tidak Tuntas</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
<form class="row g-2" >              
<div class="col-md-1"><div class="input-group">
<span class="input-group-text" id="inputGroupPrepend2">Tgl</span>
<select id="tgl" name="tgl" aria-describedby="inputGroupPrepend2" class="form-control" required >
<option value="<?php if($tgl==''){echo '';}else{echo $tgl;} ?>" selected><?php if($tgl==''){echo '-Pilih-';}else{echo $tgl;} ?></option>
<?php 
$smu2 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' ");	
	while ($smu = mysqli_fetch_array($smu2)){
	if($smu['tgl']==$tgl){$f = 'disabled';}else{$f='';}
echo '<option value="'.$smu['tgl'].'" '.$f.'>'.$smu['tgl'].'</option>
	  '; }  ?>
</select>
</div></div>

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
<div id="progress" class="progress-bar" role="progressbar" style="width:590px;border:1px solid #ccc;"></div>
<div id="isian"></div>                 
                        </div></div>                        

<?php
if(isset($_GET['tgl'])){

$nama_region = array();
if(substr($user_name,0,5)=='Admin'){
$unhtks=mysqli_query($conn, "select * from db_region where em='DIVISI' and kkr='AKTIF' ");
}elseif(substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
$unhtks=mysqli_query($conn, "select * from db_region where lokasi='$user_name' and em='DIVISI' and kkr='AKTIF' ");	
}elseif(substr($user_name,0,3)=='REG'){
$unhtks=mysqli_query($conn, "select * from db_region where rg='$user_name' and em='DIVISI' and kkr='AKTIF' ");
}elseif(substr($user_name,0,3)=='Are'){
$unhtks=mysqli_query($conn, "select * from db_region where ar='$user_name' and em='DIVISI' and kkr='AKTIF' ");	}

while($row2 = mysqli_fetch_array($unhtks)) { $dvs = $row2['nama_region'];  $id_lokasi = $row2['lokasi']; $id_region = $row2['rg']; $id_area = $row2['ar'];
array_push($nama_region, array('dvs' => $dvs, 'id_lokasi' => $id_lokasi, 'id_region' => $id_region, 'id_area' => $id_area)); }


while($row3 = mysqli_fetch_array($unhtks)) { $divisi = $row3['nama_region'];  $id_lokasi = $row3['lokasi']; $id_region = $row3['rg']; $id_area = $row3['ar'];
$ada=mysqli_query($conn, "select * from db_panen where tahun='$thn1' and periode='$bln1' and estate='$divisi' and ket='Aktual' and id_detail='HTKS' ");
if(mysqli_num_rows($ada) == 0){ 
	mysqli_query($conn,"INSERT INTO db_panen (tahun,periode,estate,id_area,id_region,id_lokasi,ket,id_detail,detail) VALUES ('$thn1','$bln1','$divisi','$id_area','$id_region','$id_lokasi','Aktual','HTKS','Hancak Tidak Tuntas' );");
} }

$udt=0;
foreach($nama_region as $key => $val){ $divisi = $val['dvs']; $lokasi = $val['id_lokasi']; $region = $val['id_region']; $area = $val['id_area'];
$udt++;
if($tgl=='Semua'){	
for($t=1;$t<31;$t++){$tgl2 = 'tgl'.$t;
	$dtpn=mysqli_query($conn, "select sum($tgl2) as dtpn from db_panen where estate='$divisi' and tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='LSPN' ");
	while($row3 = mysqli_fetch_array($dtpn)) { $hpn = $row3['dtpn']; }
	$dtrc=mysqli_query($conn, "select sum($tgl2) as dtrc from db_panen where estate='$divisi' and tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='RNPN' ");
	while($row4 = mysqli_fetch_array($dtrc)) { $hrc = $row4['dtrc']; }
	if($hpn>$hrc){$htt = 0;}else{$htt=$hrc-$hpn;}
	$percent = intval($udt/mysqli_num_rows($unhtks) * 100)."%";
	if($htt >0){
		mysqli_query($conn,"update db_panen set ".$tgl2."='$htt' where tahun='$thn1' and periode='$bln1' and estate='$divisi' and ket='Aktual' and id_detail='HTKS' ");
		echo '<script language="javascript">
		document.getElementById("progress").innerHTML="<div style=\"width: '.$percent.'; height:25px; background-color:#006;\">'.$percent.'</div>";
		document.getElementById("isian").innerHTML="Divisi : '.$divisi.' | Tgl : '.$t.' = '.$htt.' Ha | ('.$udt.' dari '.mysqli_num_rows($unhtks).')";
		</script>';		
	}
} //end tgl
}else{  $tgl2='tgl'.$tgl;
	$dtpn=mysqli_query($conn, "select sum($tgl2) as dtpn from db_panen where estate='$divisi' and tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='LSPN' ");
	while($row3 = mysqli_fetch_array($dtpn)) { $hpn = $row3['dtpn']; }
	$dtrc=mysqli_query($conn, "select sum($tgl2) as dtrc from db_panen where estate='$divisi' and tahun='$thn1' and periode='$bln1' and ket='Aktual' and id_detail='RNPN' ");
	while($row4 = mysqli_fetch_array($dtrc)) { $hrc = $row4['dtrc']; }
	if($hpn>$hrc){$htt = 0;}else{$htt=$hrc-$hpn;}
	$percent = intval($udt/mysqli_num_rows($unhtks) * 100)."%";
	if($htt >0){
		mysqli_query($conn,"update db_panen set ".$tgl2."='$htt' where tahun='$thn1' and periode='$bln1' and estate='$divisi' and ket='Aktual' and id_detail='HTKS' ");
		echo '<script language="javascript">
		document.getElementById("progress").innerHTML="<div style=\"width: '.$percent.'; height:25px; background-color:#006;\">'.$percent.'</div>";
		document.getElementById("isian").innerHTML="Divisi : '.$divisi.' | Tgl : '.$tgl.' = '.$htt.' Ha | ('.$udt.' dari '.mysqli_num_rows($unhtks).')";
		</script>';			
	} 
} // END PILIHAN TGL
} //end divisi
echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:100%; height:25px; background-color:#006;\">100%</div>";</script>';
echo '<script language="javascript">alert("Proses sincron Data [Hancak Tidak Tuntas] selesai...");</script>';
} //$_GET['tgl'] ?>


	
<script type="text/javascript">	
$(document).ready(function(){
//	$("#aksi").change(function(){
//		var tgl = $("#tgl").val();
//		if(tgl<sekarang){
//			window.location = '?tgl=' + tg + '&bln=' + bl + '&thn=' + th
//		}
//	});

//$("#tgl").change(function(){
//	var tgl = $("#tgl").val();
//	var sekarang = $("#sekarang").val();
//	if(tgl>sekarang){
//		alert('Tanggal input tidak lebih dari tanggal sekarang...!');
//		$("#tgl").val('');
//		document.getElementById('tgl').focus();
//	}	
//});		
//---------------------------------------------------
//	$("#bln").change(function(){
//		var tg = $("#tgl").val();
//		var bl = $("#bln").val();
//		var th = $("#thn").val();
//				window.location = '?tgl=' + tg + '&bln=' + bl + '&thn=' + th
//	});		
//---------------------------------------------------			
});
</script>