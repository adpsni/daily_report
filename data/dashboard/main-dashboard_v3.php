<?php
include '../conn.php';
include '../fungsi.php'; //include 'footer.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
   		</script>  ';
$time_sekarang = time();
if ($user_name == 'Administrator' or $user_name == 'Admin') {
	$balik = 'BGA';
} elseif (substr($user_name, 0, 3) == 'REG' or substr($user_name, 0, 3) == 'Are' or substr($user_name, 0, 3) == 'KAL' or substr($user_name, 0, 3) == 'RIA') {
	$balik = $user_name;
} else {
	$balik = '';
}
if (!isset($_GET['pu']) || $_GET['pu'] == '') {
	$pu = $balik;
} else {
	$pu = $_GET['pu'];
}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' ");  // and (em='BGA' or em='REGION' or em='ESTATE')  ");
if (mysqli_num_rows($pu0) == 0) {
	$pu = 'BGA';
} else {
	$pu = $pu;
}

if (!isset($_GET['pi']) || $_GET['pi'] == '') {
	$pi = date('d-m-Y', strtotime('-1 days', $time_sekarang));
} else {
	$pi = $_GET['pi'];
}
if (!isset($_GET['pl']) || $_GET['pl'] == '') {
	$pl = date('d-m-Y', strtotime('-2 days', $time_sekarang));
} else {
	$pl = $_GET['pl'];
}
if ($pi == '') {
	$pi = date('d-m-Y', strtotime('-1 days', $time_sekarang));
} else {
	$pi = date('d-m-Y', strtotime($pi));
}
if ($pl == '') {
	$pl = date('d-m-Y', strtotime('-2 days', $time_sekarang));
} else {
	$pl = date('d-m-Y', strtotime($pl));
}

$w0 = substr($pi, 0, 2);
$w1 = substr($pl, 0, 2);
$xb0 = substr($pi, 3, 2);
$thn1 = substr($pi, 6, 4);
$thn2 = $thn1 - 1;
if (substr($w0, 0, 1) == 0) {
	$ptg1 = 'tgl' . substr($w0, 1);
} else {
	$ptg1 = 'tgl' . $w0;
}
if (substr($w1, 0, 1) == 0) {
	$ptg2 = 'tgl' . substr($w1, 1);
} else {
	$ptg2 = 'tgl' . $w1;
}
if (substr($xb0, 0, 1) == 0) {
	$bln1 = substr($xb0, 1);
} else {
	$bln1 = $xb0;
}

if ($bln1 == 1) {
	$bln2 = 12;
} else {
	$bln2 = $bln1 - 1;
}
$tsdhi = sdhi($w0);
$bl = 'b' . $bln2;
$bi = 'b' . $bln1;
$sbl = sdbl($bln1);
$sebulan = sbln($bln1);
$eshow = esum($pu);
$mshow = msum($pu);

$hk = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and ket='' THEN 1 ELSE 0 END) AS hke FROM db_tgl ");
while ($d = mysqli_fetch_array($hk)) {
	$hke = $d['hke'];
}

if (isset($_GET['prd_link']) == '') {
	$pst_prd = 'PRDT';
} else {
	$pst_prd = $_GET['prd_link'];
}
if (isset($_GET['ext_link']) == '') {
	$pst_ext = 'CPOK';
} else {
	$pst_ext = $_GET['ext_link'];
}
if ($pst_ext == 'CPOK') {
	$pst_ext2 = 'OER1';
} else {
	$pst_ext2 = 'KER1';
}
if (isset($_GET['plm_link']) == '') {
	$pst_plm = 'CPOK';
} else {
	$pst_plm = $_GET['plm_link'];
}
if (isset($_GET['mgn_link']) == '') {
	$pst_mgn = 'LSPN';
} else {
	$pst_mgn = $_GET['mgn_link'];
}
if (isset($_GET['mbh_link']) == '') {
	$pst_mbh = 'RPNS';
} else {
	$pst_mbh = $_GET['mbh_link'];
}
if (isset($_GET['mqt_link']) == '') {
	$pst_mqt = 'CPIF';
} else {
	$pst_mqt = $_GET['mqt_link'];
}

function pst_prd($cnf1)
{
	$cnf1 = str_replace('PRDT', 'FFB INTERNAL', $cnf1);
	$cnf1 = str_replace('TBSE', 'FFB EKSTERNAL', $cnf1);
	return $cnf1;
}

function pst_ext($cnf2)
{
	$cnf2 = str_replace('CPOK', 'OER', $cnf2);
	$cnf2 = str_replace('KRNL', 'KER', $cnf2);
	return $cnf2;
}

function pst_plm($cnf3)
{
	$cnf3 = str_replace('CPOK', 'CPO', $cnf3);
	$cnf3 = str_replace('KRNL', 'KERNEL', $cnf3);
	return $cnf3;
}

function plm_link($cnf3)
{
	$cnf3 = str_replace('CPOK', 'tbl_mill_palmproduct', $cnf3);
	$cnf3 = str_replace('KRNL', 'tbl_mill_palmproduct', $cnf3);
	return $cnf3;
}

function pst_mgn($cnf4)
{
	$cnf4 = str_replace('RSTN', 'RESTAN', $cnf4);
	$cnf4 = str_replace('LSPN', 'LUAS DIPANEN', $cnf4);
	$cnf4 = str_replace('HTKS', 'HANCAK TIDAK TUNTAS', $cnf4);
	$cnf4 = str_replace('PUS9', 'PUS. PANEN >9 HARI', $cnf4);
	$cnf4 = str_replace('TKPN', 'TK PANEN', $cnf4);
	$cnf4 = str_replace('OUTP', 'OUTPUT', $cnf4);  //BLANKK
	$cnf4 = str_replace('HKEP', 'HKE', $cnf4);  //BLANK
	return $cnf4;
}

function pst_mbh($cnf5)
{
	$cnf5 = str_replace('RPNS', 'RIPENESS', $cnf5);
	$cnf5 = str_replace('UNRP', 'UNRIPE', $cnf5);
	$cnf5 = str_replace('UNDR', 'UNDERRIPE', $cnf5);
	$cnf5 = str_replace('OVER', 'OVERRIPE', $cnf5);
	$cnf5 = str_replace('VCUT', 'V-CUT', $cnf5);  //BLANK
	$cnf5 = str_replace('LOSE', '% BRONDOL', $cnf5);
	$cnf5 = str_replace('KONT', 'KONTAMINASI', $cnf5);
	return $cnf5;
}

function pst_mqt($cnf6)
{
	$cnf6 = str_replace('CPIF', 'FFA', $cnf6);
	$cnf6 = str_replace('UTLI', 'UTILITAS', $cnf6);
	$cnf6 = str_replace('TPHI', 'THROUGHPUT', $cnf6);
	$cnf6 = str_replace('CITT', 'OIL LOSSES', $cnf6);
	$cnf6 = str_replace('KITT', 'KERNEL LOSSES', $cnf6);
	$cnf6 = str_replace('RSOL', 'RESTAN OLAH', $cnf6);
	return $cnf6;
}

?>

<style type="text/css">
	body {
		font-family: sans-serif;
	}

	.lingkaran1 {
		width: 100px;
		height: 80px;
		background: #dac52c;
		border-radius: 10%;
	}
</style>
<div id="content">
	<div class="pagetitle">
		<h1></h1>
	</div><!-- End Page Title -->
	<section class="mt-5">
		<div class="row">
			<div class="col-lg-12">
				<!-- Browser Default Validation -->
				<form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" action="javascript:void(0)">
					<div class="col-md-2">
						<div class="input-group-prepend">
							<span class="input-group-text">Unit Kerja </span>
							<select name="pu" id="pu" class="form-control select2bs4">
								<option value="<?php echo $pu ?>"><?php echo uk($pu) ?></option>
								<?php
								$q2 = mysqli_query($conn, "select * from db_region where em='BGA' or em='REGION' or em='ESTATE' ");
								while ($data = mysqli_fetch_array($q2)) {
									if ($pu == $data['nama_region']) {
										$f = 'disabled';
									} else {
										$f = '';
									}
									echo '<option value=' . $data['nama_region'] . " $f>" . uk($data['nama_region']) . '</option>';
								}
								?>
							</select>
						</div>
					</div>

					<div class="col-md-3">
						<div class="input-group-prepend">
							<span class="input-group-text">Tanggal Laporan</span>
							<input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
						 <span class="input-group-text d-none">Tgl HL</span>
              <input type="text" name="pl" id="pl" class="form-select d-none" value="<?php echo $pl ?>" maxlength="10" readonly />
						</div>
					</div>

					<div class="col-2">
						<button id="submit" type="submit" class="btn btn-primary">Kalkulasi</button>
					</div>

				</form>
			</div>
		</div>
	</section>
	<?php  // Layout 4 = tiga layar | 6 = dua layar
	?>

	<section>
		<div class="row">
			<div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
				<div class="card bg-light d-flex flex-fill">
					<div class="card-header text-muted border-bottom-0" style="background:#FFF"> <!-- #7030A0 -->
						<div class="input-group">
							<span class="input-group-text" id="inputGroupPrepend2" style="background:#EBEBEB">FFB PRODUCTION</span>
							<select id="prd_link" name="prd_link" aria-describedby="inputGroupPrepend2" class="form-select">
								<option value="<?php echo $pst_prd ?>" selected><?php echo pst_prd($pst_prd) ?></option>
								<?php
								$smu2 = mysqli_query($conn, "SELECT * FROM db_menu_utama WHERE id='1' ");
								while ($smu = mysqli_fetch_array($smu2)) {
									//if($smu['id_detail1']==$pst_prd){$f = 'disabled';}else{$f='';}	
									if ($smu['id_detail1'] <> $pst_prd) {
										echo '<option value="' . $smu['id_detail1'] . '" ' . $f . '>' . $smu['detail_menu'] . '</option>
	  ';
									}
								}  ?>
							</select>
						</div>
					</div>
					<div class="data-prd"></div>
				</div>
			</div>

			<div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
				<div class="card bg-light d-flex flex-fill">
					<div class="card-header text-muted border-bottom-0" style="background:#FFF"> <!-- #7030A0 -->
						<div class="input-group">
							<span class="input-group-text" id="inputGroupPrepend2" style="background:#EBEBEB">MILL EXTRACTION</span>
							<select id="ext_link" name="ext_link" aria-describedby="inputGroupPrepend2" class="form-select">
								<option value="<?php echo $pst_ext ?>" selected><?php echo pst_ext($pst_ext) ?></option>
								<?php
								$smu2 = mysqli_query($conn, "SELECT * FROM db_menu_utama WHERE id='2' ");
								while ($smu = mysqli_fetch_array($smu2)) {
									if ($smu['id_detail1'] <> $pst_ext) {
										echo '<option value="' . $smu['id_detail1'] . '" ' . $f . '>' . $smu['detail_menu'] . '</option>
	  ';
									}
								} ?>
							</select>
						</div>
					</div>
					<div class="data-ext"></div>
				</div>
			</div>

			<div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
				<div class="card bg-light d-flex flex-fill">
					<div class="card-header text-muted border-bottom-0" style="background:#FFF"> <!-- #1C41B6 -->
						<div class="input-group">
							<span class="input-group-text" id="inputGroupPrepend2" style="background:#EBEBEB">PALM PRODUCT</span>
							<select id="plm_link" name="plm_link" aria-describedby="inputGroupPrepend2" class="form-select">
								<option value="<?php echo $pst_plm ?>" selected><?php echo pst_plm($pst_plm) ?></option>
								<?php
								$smu2 = mysqli_query($conn, "SELECT * FROM db_menu_utama WHERE id='3' ");
								while ($smu = mysqli_fetch_array($smu2)) {
									//if($smu['id_detail1']==$pst_plm){$f = 'disabled';}else{$f='';}	
									if ($smu['id_detail1'] <> $pst_plm) {
										echo '<option value="' . $smu['id_detail1'] . '" ' . $f . '>' . $smu['detail_menu'] . '</option>
	  ';
									}
								}  ?>
							</select>
						</div>
					</div>
					<div class="data-plm"></div>
				</div>
			</div>
			<!-- End row -->
		</div>
	</section>

	<section>
		<div class="row">
			<div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
				<div class="card bg-light d-flex flex-fill">
					<div class="card-header text-muted border-bottom-0" style="background:#FFF"> <!-- #606 -->
						<div class="input-group">
							<span class="input-group-text" id="inputGroupPrepend2" style="background:#EBEBEB">HARVESTING</span>
							<select id="mgn_link" name="mgn_link" aria-describedby="inputGroupPrepend2" class="form-select">
								<option value="<?php echo $pst_mgn ?>" selected><?php echo pst_mgn($pst_mgn) ?></option>
								<?php
								$smu2 = mysqli_query($conn, "SELECT * FROM db_menu_utama WHERE id='4' ");
								while ($smu = mysqli_fetch_array($smu2)) {
									//if($smu['id_detail1']==$pst_mgn){$f = 'disabled';}else{$f='';}
									if ($smu['id_detail1'] <> $pst_mgn) {
										echo '<option value="' . $smu['id_detail1'] . '" ' . $f . '>' . $smu['detail_menu'] . '</option>
	  ';
									}
								} ?>
							</select>
						</div>
					</div>
					<div class="data-mgn"></div>
				</div>
			</div>

			<div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
				<div class="card bg-light d-flex flex-fill">
					<div class="card-header text-muted border-bottom-0" style="background:#FFF"> <!-- #375623 -->
						<div class="input-group">
							<span class="input-group-text" id="inputGroupPrepend2" style="background:#EBEBEB">MUTU BUAH</span>
							<select id="mbh_link" name="mbh_link" aria-describedby="inputGroupPrepend2" class="form-select">
								<option value="<?php echo $pst_mbh ?>" selected><?php echo pst_mbh($pst_mbh) ?></option>
								<?php
								$smu2 = mysqli_query($conn, "SELECT * FROM db_menu_utama WHERE id='5' ");
								while ($smu = mysqli_fetch_array($smu2)) {
									//if($smu['id_detail1']==$pst_mbh){$f = 'disabled';}else{$f='';}	
									if ($smu['id_detail1'] <> $pst_mbh) {
										echo '<option value="' . $smu['id_detail1'] . '" ' . $f . '>' . $smu['detail_menu'] . '</option>
	  ';
									}
								}  ?>
							</select>
						</div>
					</div>
					<div class="data-mbh"></div>
				</div>
			</div>

			<div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
				<div class="card bg-light d-flex flex-fill">
					<div class="card-header text-muted border-bottom-0" style="background:#FFF"> <!-- #203764 -->
						<div class="input-group">
							<span class="input-group-text" id="inputGroupPrepend2" style="background:#EBEBEB">MILL QUALITY</span>
							<select id="mqt_link" name="mqt_link" aria-describedby="inputGroupPrepend2" class="form-select">
								<option value="<?php echo $pst_mqt ?>" selected><?php echo pst_mqt($pst_mqt) ?></option>
								<?php
								$smu2 = mysqli_query($conn, "SELECT * FROM db_menu_utama WHERE id='6' ");
								while ($smu = mysqli_fetch_array($smu2)) {
									//if($smu['id_detail1']==$pst_mqt){$f = 'disabled';}else{$f='';}
									if ($smu['id_detail1'] <> $pst_mqt) {
										echo '<option value="' . $smu['id_detail1'] . '" ' . $f . '>' . $smu['detail_menu'] . '</option>
	  ';
									}
								} ?>
							</select>
						</div>
					</div>
					<div class="data-mqt"></div>
				</div>
			</div>
			<!-- End row -->
		</div>
	</section>
</div>
<script type="text/javascript">
	$(document).ready(function() {
		//---------------------------------------------------
		// $(window).bind("load", function() {
		ol_prd();
		ol_ext();
		ol_plm();
		ol_mgn();
		ol_mbh();
		ol_mqt();
		// });
		//---------------------------------------------------		

		$('#submit').click(function() {
			let pu = $("#pu").val();
			let pi = $("#pi").val();
			let pl = $("#pl").val();
			$('#region').val(pu)
			$('#tgl_hi').val(pi)
			$('#tgl_hl').val(pl)

			ol_prd();
			ol_ext();
			ol_plm();
			ol_mgn();
			ol_mbh();
			ol_mqt();
			$('a.navUrl').each(function() {
				var href = $(this).attr('href');
				var newHref = href.replace(/pu=[^&]*/, 'pu=' + pu)
					.replace(/pi=[^&]*/, 'pi=' + pi)
					.replace(/pl=[^&]*/, 'pl=' + pl);
				$(this).attr('href', newHref); // Atur href yang baru
			});
		});


		// ============================================
		function ol_prd() {
			$('.data-prd').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();
			var prd_link = $("#prd_link").val();
			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v3/prd_link.php',
				data: 'pu=' + pu + '&pi=' + pi + '&prd_link=' + prd_link,
				success: function(data) {
					$('.data-prd').html(data);
				}
			});
			currentChartRequests.push(request);
		};
		//---------------------------------------------------	
		function ol_ext() {
			$('.data-ext').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();
			var ext_link = $("#ext_link").val();
			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v3/ext_link.php',
				data: 'pu=' + pu + '&pi=' + pi + '&ext_link=' + ext_link,
				success: function(data) {
					$('.data-ext').html(data);
				}
			});
			currentChartRequests.push(request);
		};
		//---------------------------------------------------	
		function ol_plm() {
			$('.data-plm').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();
			var plm_link = $("#plm_link").val();
			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v3/plm_link.php',
				data: 'pu=' + pu + '&pi=' + pi + '&plm_link=' + plm_link,
				success: function(data) {
					$('.data-plm').html(data);
				}
			});
			currentChartRequests.push(request);
		};
		//---------------------------------------------------		
		function ol_mgn() {
			$('.data-mgn').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();
			var mgn_link = $("#mgn_link").val();
			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v3/mgn_link.php',
				data: 'pu=' + pu + '&pi=' + pi + '&mgn_link=' + mgn_link,
				success: function(data) {
					$('.data-mgn').html(data);
				}
			});
			currentChartRequests.push(request);
		};
		//---------------------------------------------------		
		function ol_mbh() {
			$('.data-mbh').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();
			var mbh_link = $("#mbh_link").val();
			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v3/mbh_link.php',
				data: 'pu=' + pu + '&pi=' + pi + '&mbh_link=' + mbh_link,
				success: function(data) {
					$('.data-mbh').html(data);
				}
			});
			currentChartRequests.push(request);
		};
		//---------------------------------------------------		
		function ol_mqt() {
			$('.data-mqt').html('');
			var pu = $("#pu").val();
			var pi = $("#pi").val();
			var mqt_link = $("#mqt_link").val();
			var request = $.ajax({
				type: 'get',
				url: 'dashboard/ajax_main_dashboard_v3/mqt_link.php',
				data: 'pu=' + pu + '&pi=' + pi + '&mqt_link=' + mqt_link,
				success: function(data) {
					$('.data-mqt').html(data);
				}
			});
			currentChartRequests.push(request);
		};
		//---------------------------------------------------	
		$("#prd_link").change(function() {
			ol_prd();
		});
		$("#ext_link").change(function() {
			ol_ext();
		});
		$("#plm_link").change(function() {
			ol_plm();
		});
		$("#mgn_link").change(function() {
			ol_mgn();
		});
		$("#mbh_link").change(function() {
			ol_mbh();
		});
		$("#mqt_link").change(function() {
			ol_mqt();
		});
		//--------------------------------------------------------	
	});
	//---------------------------------------------------
</script>

<script type="text/javascript">
	$(document).ready(function() {
		var tanggalSekarang = new Date();
		var tahunSekarang = tanggalSekarang.getFullYear();
		$("#pi").datepicker({
			dateFormat: "dd-mm-yy",
			changeMonth: true,
			changeYear: true,
			beforeShowDay: function(date) {
				if (date.getFullYear() <= tahunSekarang) {
					return [true, ''];
				} else {
					return [false, '', 'Unavailable'];
				}
			},
			onClose: function() {
				var date2 = $('#pi').datepicker('getDate');
				date2.setDate(date2.getDate() - 1)
				$("#pl").datepicker("setDate", date2);
			}
		});
		$("#pl").datepicker({
			dateFormat: "dd-mm-yy",
			changeMonth: true,
			changeYear: true,
			beforeShowDay: function(date) {
				if (date.getFullYear() <= tahunSekarang) {
					return [true, ''];
				} else {
					return [false, '', 'Unavailable'];
				}
			},
		});
	});
</script>
<script>
	$(function() {
		$('.select2').select2()
		$('.select2bs4').select2({
			theme: 'bootstrap4'
		})
	});
</script>