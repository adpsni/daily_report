<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
$time_sekarang = time();
$per = date("Y-m-d",strtotime("-0 days",$time_sekarang));	
if($user_name=='Administrator' or $user_name=='Admin'){$balik = 'BGA';}
elseif(substr($user_name,0,3)=='REG' or substr($user_name,0,3)=='Are' or substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
$balik = $user_name;}else{$balik = '';}
if(isset($_GET['pu'])=='' or isset($_POST['pu'])==''){$pu = $balik;}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");	
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;}   

if(isset($_GET['nama_file'])==''){$id_file = ''; $nama_file = '-PILIH-';}else{
	$id_file = $_GET['nama_file'];
            $idf = mysqli_query($conn,"select * from db_menu_detail where id_detail='$id_file' ");
            while ($idf2 = mysqli_fetch_array($idf)) { $nama_file = $idf2['sub_menu'];}	}
			   
if(isset($_GET['tahun'])==''){$thn1 = substr($per,0,4);}else{$thn1 = $_GET['tahun'];}
if(isset($_GET['bulan'])==''){$bln1 = substr(substr($per,5,2),1);}else{$bln1 = $_GET['bulan'];}
if(isset($_GET['pilih'])==''){$pilih = '-PILIH-';}else{$pilih = $_GET['pilih'];}
if($bln1==10){$nama_bulan ='OKTOBER';}elseif($bln1==11){$nama_bulan ='NOVEMBER';}elseif($bln1==12){$nama_bulan ='DESEMBER';}
else{$nama_bulan = bulan_angka($bln1);}

?>

<main id="main" class="main">
<div class="pagetitle">
<h1>DOWNLOAD FFB PRODUCTION</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Unit</span>
            <select name="pu" id="pu" class="form-control" aria-describedby="inputGroupPrepend2">
            <option value="<?php echo $pu ?>"  selected><?php echo uk($pu) ?></option>
<?php if($user_name=='Administrator' or $user_name=='Admin'){
$q2 = mysqli_query($conn,"select * from db_region where em='BGA' or em='REGION' or em='ESTATE' ");
}elseif(substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
$q2 = mysqli_query($conn,"select * from db_region where (lokasi='$user_name' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE' )) ");
}elseif(substr($user_name,0,3)=='REG'){
$q2 = mysqli_query($conn,"select * from db_region where (rg='$user_name' and (rank='REG' or rank='AREA' or rank='ESTATE' )) ");
}elseif(substr($user_name,0,3)=='Are'){
$q2 = mysqli_query($conn,"select * from db_region where (ar='$user_name' and (rank='AREA' or rank='ESTATE' )) ");}
while ($data = mysqli_fetch_array($q2)) {
if($pu == $data['nama_region']){ $f = 'disabled';}else{$f = '';}
echo "<option value=".$data['nama_region']." $f>".uk($data['nama_region'])."</option>"; } ?>

            </select>                    
                  </div>
                </div>  

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Item</span>
            <select name="nama_file" id="nama_file" class="form-control" aria-describedby="inputGroupPrepend2" required>
            <option value="<?php echo $id_file ?>"  selected><?php echo strtoupper($nama_file) ?></option>
            <?php 
            $q2 = mysqli_query($conn,"select * from db_menu_detail where id_group='FFB PRODUCTION' ");
            while ($data = mysqli_fetch_array($q2)) {	
            if($id_file <> $data['id_detail']){ //$f = 'disabled';}else{$f = '';}
            echo "<option value=".$data['id_detail']." $f>".strtoupper($data['sub_menu'])."</option>";  } } ?>            
            </select>                    
                  </div>
                </div>
                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Report</span>
            <select name="pilih" id="pilih" class="form-control" aria-describedby="inputGroupPrepend2" required>
            <option value="<?php echo $pilih ?>"  selected><?php echo $pilih ?></option>
            <?php if($pilih=='BULANAN'){ echo '<option value="HARIAN">HARIAN</option>';}
			  elseif($pilih=='HARIAN'){ echo '<option value="BULANAN">BULANAN</option>';}
			  else{ echo '<option value="HARIAN">HARIAN</option><option value="BULANAN">BULANAN</option>';} ?>
            </select>                    
                  </div>
                </div> 
                                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Bulan</span>
            <select name="bulan" id="bulan" class="form-control" aria-describedby="inputGroupPrepend2">
            <option value="<?php echo $bln1 ?>"  selected><?php echo $nama_bulan ?></option>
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
                  </div>
                </div> 

                <div class="col-md-2">
                  <div class="input-group">
                  <span class="input-group-text" id="inputGroupPrepend2">Tahun</span>
            <select name="tahun" id="tahun" class="form-control" aria-describedby="inputGroupPrepend2" style="text-align:center" required>
            <option value="<?php echo $thn1 ?>"  selected><?php echo $thn1 ?></option>
            <?php 
            $q2 = mysqli_query($conn,"select * from db_tgl group by tahun ");
            while ($data = mysqli_fetch_array($q2)) {	
            if($thn1 <> $data['tahun']){ //$f = 'disabled';}else{$f = '';}
            echo "<option value=".$data['tahun']." $f>".$data['tahun']."</option>";  } } ?>
            </select>                    
                  </div>
                </div>  
                
                                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Export</span>
                    <select id="export" name="export" class="form-control" aria-describedby="inputGroupPrepend2" required>
                    <option value="" selected>--</option>
                    <option value="1">Excel Indonesia</option>
                    <option value="2">Excel English</option>
                    </select>                
                    <span class="input-group-text" id="inputGroupPrepend2">
                    <a id="download" name="download"><img src="../img/download.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a>
                    </span>               
                  </div>                  
                </div>
              
              </form>
</div></div>  
<br>                
                                   
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.js"></script>

<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<h5 class="card-title"></h5>
<p>
Mungkin proses download membutuh waktu agak lama..
Harap untuk menunggu
</p>       
</div></div></div></div></section>

<script type="text/javascript">
//---------------------------------------------------
$(document).ready(function(){
	$("#bulan").change(function(){
	var nama_file = $("#nama_file").val();
	var pilih = $("#pilih").val();
	var bulan = $("#bulan").val();
				window.location = 'download_ffb_production?nama_file=' + nama_file + '&pilih=' + pilih + '&bulan=' + bulan;
				
	});	
});
</script>
             
<script>
$(document).ready(function(){ 
$('#download').click(function () {	
pu = document.getElementById('pu').value;
bulan = document.getElementById('bulan').value;
tahun = document.getElementById('tahun').value;
pilih = document.getElementById('pilih').value;
eks = document.getElementById('export').value;
nama_file = document.getElementById('nama_file').value;	
if(pilih==''){	
document.getElementById('pilih').focus();
}else if(eks==''){	
document.getElementById('export').focus();	
}else{
var url = "../Excel/excel_ffb_production?pu=" + pu + "&bulan=" + bulan + "&tahun=" + tahun + "&pilih=" + pilih + "&nama_file=" + nama_file + "&export=" + eks;	
window.location.href = url; 
}
}); });
</script> 