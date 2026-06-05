<?php
include '../../conn.php';
include '../../fungsi_new.php';
$pu = $_GET["pu"];
$pi = $_GET["pi"];
$pl = date("d-m-Y", strtotime('-1 day', strtotime($pi)));
$pst_prd = $_GET["prd_link"];


$w0 = substr($pi, 0, 2);
$w1 = substr($pl, 0, 2);
$xb0 = substr($pi, 3, 2);
$xb1 = substr($pl, 3, 2);
$thn1 = substr($pi, 6, 4);
$thkt = substr($pl, 6, 4);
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
if (substr($xb1, 0, 1) == 0) {
	$blkt = substr($xb1, 1);
} else {
	$blkt = $xb1;
}

$bln = date('m', strtotime('-1 month', strtotime($pi)));
if (substr($bln, 0, 1) == 0) {
	$bln2 = substr($bln, 1);
} else {
	$bln2 = $bln;
}
$thn2 = date('Y', strtotime('-1 year', strtotime($pi)));

$tsdhi = sdhi($w0);
$bl = 'b' . $bln2;
$bi = 'b' . $bln1;
$sbl = sdbl($bln1);
$sebulan = sbln($bln1);
$eshow = esum($pu);
$mshow = msum($pu);

// BUDGET AKTUAL
$tahun_sekarang = date('Y');
if ($pu == 'BGA') {
	$where = "a.nama_provinsi>''";
} elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
	$where = "a.nama_provinsi='$pu'";
} elseif (substr($pu, 0, 3) == 'MDO') {
	$where = "a.class='$pu'";
} elseif (substr($pu, 0, 3) == 'REG') {
	$where = "a.nama_region='$pu'";
} elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
	$where = "LEFT(nama_unit,4)='$pu'";
}

$field = field('Mill');
$field_harian = $field['hari'];
$field_tbl_external = $field['hari_tbl_external'];

$tbl_aktual = mysqli_query($conn, "SELECT $field_tbl_external FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_produksi_btec_eksternal_harian b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND $where");

$tbl_budget = mysqli_query($conn, "SELECT $field_harian FROM master_data.master_unit_usaha a INNER JOIN doc_dashboard.db_mill_sistem b ON b.mill = a.nama_unit WHERE a.kelompok='Mill' AND a.status='Y' AND a.tahun = '$tahun_sekarang' AND b.tahun='$thn1' AND b.periode='$bln1' AND b.ket='Budget' AND b.id_detail='TBSE' AND $where");

$budget = get_sum_hi($ptg1, $tbl_budget, $pu);
$aktual_hi = get_sum_hi($ptg1, $tbl_aktual, $pu);
$aktual_hl = get_sum_hl($ptg2, $tbl_aktual, $pu);

if ($aktual_hi == 0 or $budget == 0) {
	$persentase = 0;
} else {
	$persentase = ($aktual_hi / $budget) * 100;
}
$total = $aktual_hi - $aktual_hl;

$tanggal = date('Y-m-d', strtotime($pi));
$tbl_comments = mysqli_query($conn, "SELECT * FROM db_comments where tanggal='$tanggal' and unit='$pu' and kategori='ext'");
?>
<div class="card-body pt-0 bg-white"> <!-- #008B8B -->
	<div class="row mt-2">
		<div class="col-md-6 d-flex align-items-center justify-content-center mb-5">
			<div id="ext" class="circular-progress condensed">
				<span id="ext-value" class="progress-value">0%</span>
				<div class="ach-budget">Ach Budget</div>
			</div>
		</div>
		<div class="col-md-6">
			<span class="condensed" style="text-align:left;;margin-bottom: 0;">satuan : (Ton)</span>
			<div class="chart-item condensed fw-bold">
				<div style="flex:1;text-align:left;">Budget</div><span><span class="dot">: <?= str_replace(',', '.', number_format($budget, 0)); ?></span></span>
			</div>
			<div class="chart-item condensed fw-bold">
				<a target="_blank" href="<?= 'produksi_tbs_main?pu=' . $pu . '&pi=' . $pi . '&pl=' . $pl . '&tab_id=tbl_prod_ext' ?>" style="flex:1;text-align:left;">Aktual Hi</a><span class="fw-bold"><span class="dot">: <?= str_replace(',', '.', number_format($aktual_hi, 0)); ?></span></span>
			</div>

			<div class="chart-item condensed fw-bold">
				<div style="flex:1;text-align:left;">Aktual HL</div><span><span class="dot">: <?= str_replace(',', '.', number_format($aktual_hl, 0)); ?></span></span>
			</div>
			<?php
			if ($total > 0) {
				$bgTotal = 'lime';
				$icon = '▲';
				$teks = 'Naik ' . str_replace(',', '.', number_format($total, 0)) . ' Ton dari Hari Lalu';
			} elseif ($total < 0) {
				$bgTotal = 'red';
				$icon = '▼';
				$teks = 'Turun ' . str_replace(',', '.', number_format($total, 0)) . ' Ton dari Hari Lalu';
			} else {
				$bgTotal = 'yellow';
				$icon = '';
				$teks = '';
			}
			?>
			<div class="mt-3 condensed" style="color:<?= $bgTotal ?>">
				<h3 class="fw-bold p-1 condensed"> <?= $teks ?> </h3>
			</div>

		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<li class="nav-item d-none d-inline-block mb-2">
				<div class="dropdown">
					<button type="button" class="btn btn-info dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
						show comments
						<span class="btn-status btn-sm-status btn-status-danger position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= mysqli_num_rows($tbl_comments) ?></span>
					</button>
					<div class="dropdown-menu dropdown-menu-end dropdown-card navbar-dropdown-menu navbar-dropdown-menu-borderless" aria-labelledby="navbarNotificationsDropdown" style="width: 25rem;">
						<div class="card">
							<div class="card-header card-header-content-between">
								<h4 class="card-title mb-0">Comments</h4>
							</div>
							<?php if (mysqli_num_rows($tbl_comments) == 0) { ?>
								<p class="text-center text-secondary mt-2">No data ..</p>
							<?php } else { ?>
								<div class="card-body-height">
									<div class="tab-content" id="notificationTabContent">
										<div class="tab-pane fade show active" id="notificationNavOne" role="tabpanel" aria-labelledby="notificationNavOne-tab">
											<ul class="list-group list-group-flush navbar-card-list-group">
												<?php
												foreach ($tbl_comments as $row) {
												?>
													<li class="list-group-item form-check-select">
														<div class="row">
															<div class="col ms-n2">
																<h5 class="mb-1"><?= $row['username'] ?></h5>
																<p class="text-body fs-5"><?= substr($row['comment'], 0, 40); ?> ... <span class="badge bg-success">show</span></p>
															</div>

														</div>
														<a href="javascript:void(0)" data-id="<?= $row['id'] ?>" data-bs-toggle="modal" data-bs-target="#ext_modal" class="stretched-link show_comment_ext"></a>
														<!-- <a class="stretched-link" target="_blank" href="#"></a> -->
													</li>
												<?php } ?>
											</ul>
										</div>
									</div>
								</div>
								<!-- <a class="card-footer text-center" target="_blank" href="#">
									View all comments <i class="bi-chevron-right"></i>
								</a> -->
							<?php } ?>
						</div>
					</div>
				</div>
			</li>

			<form action="javascript:void(0);" id="form-comments" method="post">
				<div class="form-floating mb-2">
					<textarea class="form-control" placeholder="Leave a comment here" id="comment2" name="comment2" style="height: 100px"></textarea>
					<label for="floatingTextarea2">Comments</label>
					<span class="text-danger">
						<p id="comment_ext-error"></p>
					</span>
				</div>
				<div class="d-flex justify-content-end">
					<button type="button" id="add_ext" class="btn btn-primary">add comments</button>
				</div>
			</form>
		</div>
	</div>
</div>

<div class="modal fade" id="ext_modal" tabindex="-1" aria-labelledby="internalModalLabel" aria-hidden="true" data-bs-backdrop="static">
	<div class="modal-dialog modal-dialog-centered modal-xl">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="internalModalLabel">Detail Comments</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<!-- Body -->
			<div id="body_ext"></div>
		</div>
	</div>
</div>

<script>
	let circularProgress = document.querySelector("#ext"),
		progressValue = document.querySelector("#ext-value");
	let progressStartValue = 0,
		progressEndValue = <?php echo ($persentase == 0) ? 0 : number_format($persentase, 0); ?>;
	speed = 10;
	if (progressEndValue === 0) {
		progressValue.innerHTML = "0%";
	} else {
		let progress = setInterval(() => {
			progressStartValue++;
			progressValue.textContent = `${progressStartValue}%`
			circularProgress.style.background = `conic-gradient(#7d2ae8 ${progressStartValue * 3.6}deg, #ededed 0deg)`
			if (progressStartValue == progressEndValue) {
				clearInterval(progress);
			}
		}, speed);
	}
</script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script type="text/javascript">
	$(document).ready(function() {

		$('body').on('click', '#add_ext', function(event) {
			event.preventDefault();
			const comment = $('#comment2').val();
			const pu = <?php echo json_encode($pu); ?>;
			const pi = <?php echo json_encode($pi); ?>;
			const kategori = 'ext';
			const formData = {
				'comment': comment,
				'pu': pu,
				'pi': pi,
				'kategori': kategori
			};

			// console.log(pi);

			$.ajax({
				type: 'POST',
				url: 'dashboard/ajax_main_dashboard_v1/ajax.php',
				data: formData,
				dataType: 'json',
				success: function(data) {
					// console.log('data', data);
					$('#comment2').val('');
					if (data.type == 'success') {
						Toastify({
							text: data.pesan,
							position: "center",
							duration: 3000

						}).showToast();
					}


					if (data.comment) {
						$('#comment_ext-error').html(data.comment);
					} else {
						$('#comment_ext-error').html('');
					}
				},

			});
		});

		$('body').on('click', '.show_comment_ext', function() {
			event.preventDefault();
			var id = $(this).data('id');
			$.ajax({
				type: 'GET',
				url: 'dashboard/ajax_main_dashboard_v1/show_comment.php',
				data: 'id=' + id,
				success: function(data) {
					// console.log(data);
					$('#body_ext').html(data);
				},
			});
		});
	});
</script>