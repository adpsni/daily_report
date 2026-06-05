<?php include 'home.php'; include 'include.php';
$time_sekarang = time();
$bln = date('m', strtotime($time_sekarang));	
if(isset($_GET['periode'])==''){$periode=$bln;}else{$periode=$_GET['periode'];}
if(isset($_GET['no_io'])==''){$no_io='';}else{$no_io=$_GET['no_io'];}
$prd = array('JANUARI','FEBRUARI','MARET','APRIL','MEI','JUNI','JULI','AGUSTUS','SEPTEMBER','OKTOBER','NOVEMBER','DESEMBER');     
?> 
<main id="main" class="main">
<div class="pagetitle">
<h1>Ambil HM/KM dari Carlog Web</h1>
</div>
<div class="row">
	<div class="col-lg-12">
		<!-- Browser Default Validation -->
		<form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">

			<div class="col-md-2">
				<div class="input-group-prepend">
					<span class="input-group-text">Traksi</span>
					<select id='traksi' name='traksi' class="form-control select2bs4" style="width: 100%;" required>
						<option value="<?php echo $traksi ?>" selected><?php echo $traksi ?></option>
						<?php 
						$q2 = mysqli_query($conn_carlog,"select * from db_unit where CODE_GROUP='TRAKSI' ");
						while ($r = mysqli_fetch_array($q2)) {
						echo "<option value=".$r['CODE_UNIT'].">".$r['CODE_UNIT']."</option>"; }
						?>
					</select>
				</div>
			</div>
			<div class="col-md-2">
            <div class="input-group-prepend">
					<span class="input-group-text">Unit</span>
					<select id='unit' name='unit' class="form-control select2bs4" style="width: 100%;" required>
					</select>
				</div>
			</div>
			<div class="col-md-2">
            <div class="input-group-prepend">
					<span class="input-group-text">IO</span>
					<select id='no_io' name='no_io' class="form-control select2bs4" style="width: 100%;" required>
					</select>
				</div>
			</div>            
			<div class="col-md-3">
				<div class="input-group-prepend">
					<span class="input-group-text">Periode</span>
					<select id='periode' name='periode' class="form-control select2bs4" style="width: 100%;" required>
                    <option value="<?php echo $periode ?>"  selected><?php echo $prd[$periode-1] ?></option>
					<?php for($n=0;$n<=11;$n++){
					echo '<option value="'.($n+1).'" >'.$prd[$n].'</option>';
					} ?>
					</select>
					<select id='tahun' name='tahun' class="form-control select2bs4" style="width: 40%;" required>
                    <option value="2023"  selected>2023</option>
					</select>                    
				</div>
			</div>
			<div class="col-md-2">
            <button type="button" id="kalkulasi" class="btn btn-primary">Proses</button>
				<button class="btn btn-primary" type="button" id="imgku" style="display:none" disabled>
					<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
					Loading...
				</button>
			</div>

		</form>
	</div>
</div>
<br>


<section class="section">
<div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-body">
<?php
// if(isset($_GET['traksi'])){
// $traksi = $_GET['traksi'];
// $periode = $_GET['mulai'];
// $tahun = $_GET['sampai'];
// $no_io = $_GET['no_io'];
// $unit = $_GET['unit'];

//$dayList = array('Sun' => 'Mgu', 'Mon' => 'Sen', 'Tue' => 'Sel', 'Wed' => 'Rab', 'Thu' => 'Kam', 'Fri' => 'Jum', 'Sat' => 'Sab');
//$period = new DatePeriod(new DateTime($mulai), new DateInterval('P1D'), new DateTime($sampai.'+1 day'));
//$jlh = 1;
//foreach ($period as $date) { $thr = $jlh++; }
?>    
<div class="table-responsive"> 
</div>
</div></div></div>
</div></section>  