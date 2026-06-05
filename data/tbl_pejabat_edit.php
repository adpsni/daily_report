<?php  include 'index.php';  include 'fungsi.php'; include 'include.php';

echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
   </script>  ';	
$time_sekarang = time();	     

if($_GET['usr']=='edit'){
$prd = $_GET['bln'];	
$thn = $_GET['thn'];
$pu = $_GET['pu'];	
if($prd==1){$periode ='JANUARI';}elseif($prd==2){$periode ='FEBRUARI';}
elseif($prd==3){$periode ='MARET';}elseif($prd==4){$periode ='APRIL';}
elseif($prd==5){$periode ='MEI';}elseif($prd==6){$periode ='JUNI';}
elseif($prd==7){$periode ='JULI';}elseif($prd==8){$periode ='AGUSTUS';}
elseif($prd==9){$periode ='SEPTEMBER';}elseif($prd==10){$periode ='OKTOBER';}
elseif($prd==11){$periode ='NOVEMBER';}elseif($prd==12){$periode ='DESEMBER';}
$unit = $_GET['unit'];	
$gu = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$unit' ");
while ($row = mysqli_fetch_array($gu)) {
$lokasi = $row['lokasi'];
$region = $row['rg'];
$area = $row['ar'];
}
$nik = $_GET['nik'];
$gu = mysqli_query($conn, "SELECT * FROM db_pejabat WHERE nik='$nik' ");
while ($row = mysqli_fetch_array($gu)) {$nama = $row['nama']; }

if($region=='KALTENG' or $unit=='KALBAR' or $unit=='RIAU' ){$jabatan = 'Head Of Production Operation';}
elseif(substr($unit,0,3)=='REG'){$jabatan = 'Regional Head';}
elseif(substr($unit,0,4)=='Area'){$jabatan = 'Area Controller';}
elseif(substr($unit,3,1)=='E' and substr($unit,4,1)==''){$jabatan = 'Estate Manager';}
elseif(substr($unit,3,1)=='E' and substr($unit,4,1)>0){$jabatan = 'Asisten Divisi';}
	
}else{
$periode='';
$thn='';
$pu='';	
$unit='';
$lokasi = '';
$region = '';
$area = '';
$nik='';
$nama='';
$jabatan = '';
}
?>
<!-- <script src="../select2/jquery.min.js"></script>
<link rel="stylesheet" href="../select2/select2.min.css">
<script src="../select2/select2.min.js"></script> -->
<main id="main" class="main">
<div class="pagetitle">
<h1>Edit Pejabat Periode : <?php echo $periode.' '.$thn; ?></h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->
 

                                    
<section class="section">
      <div class="row">
        <div class="col-lg-8">

          <div class="card">
            <div class="card-body">
			<br><br>

              <!-- General Form Elements -->
              <form class="row g-3" method="post" enctype="multipart/form-data" action="proses/proses_edit_pejabat.php">

                <div class="col-md-3">
                  <div class="form-floating">
                    <input type="text" name="lokasi" id="lokasi" value="<?php echo $lokasi ?>"  class="form-control" id="floatingFirstName" placeholder="Provinsi" readonly>
                    <label for="floatingFirstName">Lokasi</label>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-floating">
                    <input type="text" name="region" id="region" value="<?php echo $region ?>"  class="form-control" id="floatingLastName" placeholder="Region" readonly>
                    <label for="floatingLastName">Region</label>
                  </div>
                </div>
                
                 <br>                                  
                <div class="col-md-3">
                  <div class="form-floating">
                    <input type="text" name="area" id="area" value="<?php echo uk($area) ?>"  class="form-control" id="floatingPengguna" placeholder="Area" readonly>
                    <label for="floatingPengguna">Area</label>
                  </div>
                </div>
                 <br>                 
                 <div class="col-md-3">
                  <div class="form-floating">
                    <input type="text" name="unit" id="unit" value="<?php echo uk($unit) ?>"  class="form-control" id="floatingJabatan" placeholder="Unit" readonly>
                    <label for="floatingJabatan">Unit</label>
                  </div>
                </div>
                 <br> 
                <div class="col-md-2">
                  <div class="form-floating">
                    <input type="text" name="nik" id="nik" value="<?php echo $nik ?>"  class="form-control" id="floatingFullname" placeholder="Nik" readonly>
                    <input type="hidden" name="bln" id="bln" value="<?php echo 'b'.$prd ?>" >
                    <input type="hidden" name="thn" id="thn" value="<?php echo $thn ?>" >
                    <input type="hidden" name="pu" id="pu" value="<?php echo $pu ?>" >
                    <label for="floatingFullname">Nik</label>
                  </div>
                </div>
                 <br>                  
                <div class="col-md-10">
                  <!-- <div class="form-floating"> -->

<?php       
$q2 = mysqli_query($conn,"select * from db_pejabat ");   
$Nb1 = "var ch = new Array();\n";    
echo '<select name="nama" id="nama" class="form-control select2bs4" id="floatingEmail" placeholder="Nama Pejabat" onchange="cn(this.value)" required>'; 
echo '<option value="'.str_replace("'","!",$nama).'" selected>'.str_replace("!","'",$nama).'</option>';  
while ($data = mysqli_fetch_array($q2)) {	  
    echo '<option value="' . str_replace("'","!",$data['nama']) . '">' . str_replace("!","'",$data['nama']) . '</option>';    
    $Nb1 .= "ch['" . $data['nama'] . "'] = {nm1:'" . addslashes($data['nik']) . "',nm2:'" . addslashes($data['nama']) . "'};\n";}   
echo '</select>';  
// echo '<label for="floatingEmail">Nama</label>';
?>
<script type="text/javascript">     
<?php echo $Nb1; ?> 
function cn(id){  
var fd = ch[id].nm2;
if( $('nama').val()==''){
	document.getElementById('nik').value = '';
}else{
	document.getElementById('nik').value = ch[id].nm1;
}
//var blf = '../img/Blank_foto.png';
var ada = '../Foto/' + fd + '.jpeg';
//if( fd==1){foto_pejabat = ada; }else{ foto_pejabat = blf;}
document.getElementById("preview").src = ada;
}; 
</script>
                  
                    
                  <!-- </div> -->
                </div>
                 <br>                                                             
                <div class="col-md-12">
                  <div class="form-floating">
                    <input type="text" name="jabatan" id="jabatan" value="<?php echo $jabatan ?>" class="form-control" id="floatingPassword" placeholder="Jabatan" readonly>
                    <label for="floatingPassword">Jabatan</label>
                  </div>
                </div>
				 <br>
                 <br>
                 <hr>


                <div class="text-left">
                  <button type="submit" name="edit" id="edit" value="<?php echo 'edit' ?>" class="btn btn-primary">Edit</button>
                  <button type="button" onclick="kembali()" class="btn btn-secondary">Cancel</button>
                </div>                
 
			
              </form><!-- End General Form Elements -->

            </div>
          </div>

        </div>






<div class="col-lg-4">

          <div class="card">
            <div class="card-body">
			<br><br>

<div class="form-group">
<div class="col-sm-12">
<center>
<img id='preview' width='250' height='310' style="border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 4px;">
</center>
</div>
</div>

            </div>
          </div>

        </div>
        
        
      </div>
    </section>		


<script type="text/javascript">  
// $("#nama").select2();   
window.onload = function(){  
document.getElementById("preview").src = '../Foto/<?php echo $nama ?>.jpeg';
}; 
function kembali(){
window.location = "tbl_pejabat?pu=<?php echo $pu ?>&bln=<?php echo $prd ?>";
}
</script>
