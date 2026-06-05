<?php
include 'index.php';
include 'fungsi.php';
include 'include.php';
echo "<script type='text/javascript'>
var currURL = window.location.href;
var url = (currURL.split(window.location.host)[1]).split('?')[0];
window.history.pushState({}, document.title, url);
</script>  ";

if (isset($_GET['user']) == '') {
	$user_otoritas = '';
	$dis = 'disabled';
} else {
	$user_otoritas = $_GET['user'];
	$dis = '';
}
?>

<main id="main" class="main">
	<div id="zoom_content">
		<div class="pagetitle">
			<h1>OTORITAS USER [<?php echo strtoupper($user_otoritas) ?>]</h1>
		</div><!-- End Page Title -->

		<section class="section">
			<div class="row">
				<div class="col-lg-12">
					<div class="card">
						<div class="card-body">

							<form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" action="proses/proses_simpan_otoritas.php">

								<div class="col-md-3">
									<div class="input-group">
										<span class="input-group-text" id="userx">User</span>
										<select name="user" id="user" class="form-control select2bs4" style="width:75%">
											<option value="<?php echo $user_otoritas ?>"><?php echo $user_otoritas ?></option>
											<?php $q2 = mysqli_query($conn, 'select * from db_user ');
											while ($data = mysqli_fetch_array($q2)) {
												echo '<option value=' . $data['fullname'] . " $f>" . $data['fullname'] . '</option>';
											} ?>
										</select>
									</div>
								</div>
								<div class="col-md-2">
									<button class="btn btn-success" type="submit" name="save" value="true">Update Otoritas</button>
								</div>
								<br>

								<div class="table-responsive">
									<table id="example" class="table-hover table-bordered" width="100%">
										<thead class="text-white bg-primary">
											<tr class="text-white bg-primary" style="border: 1px solid black">
												<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center"">Group</th>
<th class=" text-white bg-primary" style="text-align:center;font-size:16px">No</th>
												<th class="text-white bg-primary" style="text-align:center;font-size:16px">Akses</th>
												<th class="text-white bg-primary" style="text-align:center;font-size:16px">Tabel Link</th>
										</thead>
										<?php
										$nn = 1;
										$result = mysqli_query($conn, 'SELECT * FROM db_menu order by sub1,order1');
										while ($row = mysqli_fetch_array($result)) {
											$abl = mysqli_query($conn, "select * from db_otoritas where file_link='" . $row['file_link'] . "' and sub1='" . $row['sub1'] . "' and fullname='$user_otoritas' ");
											if (isset($_GET['user']) == '') {
												$slc = '';
												$group4 = '';
												$sb1 = '';
												$ida = '';
												$idb = '';
												$lnk = '';
											} else {
												if (mysqli_num_rows($abl) > 0) {
													$slc = 'checked';
												} else {
													$slc = '';
												}
												$group4 = $row['group4'];
												$sb1 = $row['sub1'];
												$ida = $row['order1'];
												$idb = $row['order2'];
												$lnk = $row['file_link'];
											}
											if ($row['order1'] <= 100) {
												$id1 = '00' . $row['order1'];
											} else {
												$id1 = $row['order1'];
											}
											if ($row['order2'] <= 9) {
												$id2 = '0' . $row['order2'];
											} else {
												$id2 = $row['order2'];
											}
										?>
											<tr>
												<td class="td" style="position:sticky;left:0;z-index:2;text-align:left"><?php echo $row['group1']; ?></td>
												<td class="td" style="text-align:center"><?php echo $id1 . '.' . $id2; ?></td>
												<td>
													<div class="form-check form-switch" style="margin-left:60px;height:30px;vertical-align:middle">
														<input class="form-check-input" style="width:80px; height:23px;vertical-align:middle;cursor:pointer" type="checkbox" id="checkItem<?php echo $nn ?>" name="check[]" value="<?php echo $group4; ?>" <?php echo $slc ?> onclick="Pilih<?php echo $nn ?>()">
														<label class="form-check-label" for="checkItem<?php echo $nn ?>" style="vertical-align:middle;margin-left:50px;height:23px;cursor:pointer"> <?php echo $row['group3']; ?></label>
													</div>
													<input type="hidden" id="sb1<?php echo $nn ?>" name="sb1<?php echo $nn ?>" value="<?php if ($slc == '') {
																																																							echo '';
																																																						} else {
																																																							echo $sb1;
																																																						} ?>">
													<input type="hidden" id="id1<?php echo $nn ?>" name="id1<?php echo $nn ?>" value="<?php if ($slc == '') {
																																																							echo '';
																																																						} else {
																																																							echo $ida;
																																																						} ?>">
													<input type="hidden" id="id2<?php echo $nn ?>" name="id2<?php echo $nn ?>" value="<?php if ($slc == '') {
																																																							echo '';
																																																						} else {
																																																							echo $idb;
																																																						} ?>">
													<input type="hidden" id="lnk<?php echo $nn ?>" name="lnk<?php echo $nn ?>" value="<?php if ($slc == '') {
																																																							echo '';
																																																						} else {
																																																							echo $lnk;
																																																						} ?>">
													<input type="hidden" id="dlt<?php echo $nn ?>" name="dlt<?php echo $nn ?>" value="<?php if ($slc == '') {
																																																							echo '';
																																																						} else {
																																																							echo $lnk;
																																																						} ?>">
													<input type="hidden" id="pa<?php echo $nn ?>" name="pa<?php echo $nn ?>" value="<?php if ($slc == '') {
																																																						echo '';
																																																					} else {
																																																						echo 0;
																																																					} ?>">

													<script>
														function Pilih<?php echo $nn ?>() {
															var checkBox = document.getElementById("checkItem<?php echo $nn ?>");
															if (checkBox.checked == true) {
																document.getElementById("sb1<?php echo $nn ?>").value = "<?php echo $row['sub1'] ?>";
																document.getElementById("id1<?php echo $nn ?>").value = "<?php echo $row['order1'] ?>";
																document.getElementById("id2<?php echo $nn ?>").value = "<?php echo $row['order2'] ?>";
																document.getElementById("lnk<?php echo $nn ?>").value = "<?php echo $row['file_link'] ?>";
																var y1 = document.getElementById("lnk<?php echo $nn ?>").value;
																var y2 = document.getElementById("dlt<?php echo $nn ?>").value;
																if (y1 > '' && y2 > '') {
																	y = 0
																} else if (y1 > '' && y2 == '') {
																	y = 1
																} else {
																	y = 2
																}
																document.getElementById("pa<?php echo $nn ?>").value = y; //2 = delete
															}
															if (checkBox.checked == false) {
																document.getElementById("lnk<?php echo $nn ?>").value = "";
																document.getElementById("pa<?php echo $nn ?>").value = "2";
															}
														}
													</script>
												</td>
												<td class="td" style="text-align:left"><?php echo $row['file_link']; ?></td>
											</tr>
										<?php $nn++;
										} ?>

									</table>
								</div>
								<input type="hidden" id="nomor" name="nomor" value="<?php echo $nn - 1; ?>">
							</form>
						</div>
					</div>
				</div>
			</div>
		</section>

	</div>
</main>
<script>
	$(document).ready(function() {
		// var table = $('#example').DataTable( {
		//     "aLengthMenu": [[10, 25, 50], [10, 25, 50]],
		//     "iDisplayLength": 50,   		
		// 	bSort: false,
		// 	fixedColumns: true,
		// 	fixedColumns: {left: 1 },		
		//     fixedHeader: {
		//         header: true,
		//         footer: true
		//     }
		// } );	
		//=================================================	
		$("#user").change(function() {
			var t = $("#user").val();
			window.location = '?user=' + t
		});
		//=================================================	
		$("#checkAl").click(function() {
			$('input:checkbox').not(this).prop('checked', this.checked);
		});
		//=================================================		
		//--------------------------------------------------------
	});
</script>