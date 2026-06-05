<?php include 'index.php';
include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
   </script>  ';

$time_sekarang = time();
if (isset($_GET['tahun']) == '') {
	$thn1 = substr(date("Y-m-d", strtotime("-0 days", $time_sekarang)), 0, 4);
} else {
	$thn1 = $_GET['tahun'];
}

?>
<main id="main" class="main">
	<div id="zoom_content">
		<div class="pagetitle">
			<h1>SINCRON ID UNIT / MILL / TRAKSI</h1>
		</div><!-- End Page Title -->

		<!-- <script src="../checked/jquery.min.js"></script> -->
		<link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css" />
		<script type="text/javascript" src="DataTables/datatables.min.js"></script>

		<style>
			.table-responsive>.fixed-column {
				position: absolute;
				display: inline-block;
				width: auto;
				border-right: 1px solid #ddd;
				background: #FFF;
			}

			@media(min-width:768px) {
				.table-responsive>.fixed-column {
					display: none;
				}
			}
		</style>


		<div class="row">
			<div class="col-lg-6">
				<!-- Browser Default Validation -->
				<form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">
					<div class="col-md-3">
						<div class="input-group">
							<span class="input-group-text" id="inputGroupPrepend2">Tahun</span>
							<select name="tahun" id="tahun" class="form-control" aria-describedby="inputGroupPrepend2">
								<option value="<?php echo $thn1 ?>" selected><?php echo $thn1 ?></option>
								<option value="<?php echo $thn1 - 1 ?>"><?php echo $thn1 - 1 ?></option>
								<option value="<?php echo $thn1 + 1 ?>"><?php echo $thn1 + 1 ?></option>
								<option value="<?php echo $thn1 + 2 ?>"><?php echo $thn1 + 2 ?></option>
							</select>
						</div>
					</div>


					<div class="col-md-3">
						<input name="proses" type="submit" value="Proses Sincron" class="btn btn-primary">
					</div>

					<div id="progress" class="progress-bar" role="progressbar" style="width:590px;border:1px solid #ccc;"></div>
					<div id="isian"></div>
					<br>

					<div class="table-responsive" style="width:100%">
						<table id="example2" class="table table-hover table-bordered" width="100%">
							<thead class="bg-primary">
								<tr class="text-white bg-primary" style="border: 1px solid black">
									<th class="text-white bg-primary" style="text-align:center;">No</th>
									<th class="text-white bg-primary" style="text-align:center;">Database</th>
									<th class="text-white bg-primary" style="text-align:center;">Field</th>
							</thead>
							</thead>
							<tbody>
								<?php
								$i = 0;
								$rsdb = mysqli_query($conn, "SELECT * FROM db_menu_database group by db ");
								while ($rdb = mysqli_fetch_array($rsdb)) {
									$sdb = $rdb['db'];
									$i++;
								?>
									<tr>
										<td class="td" style="font-size:16px; text-align:center"><?php echo $i; ?></td>
										<td class="td" style="font-size:16px; text-align:left">
											<div class="form-check form-switch" style="margin-left:50px">
												<input class="form-check-input" type="checkbox" id="checkItem<?php echo $i ?>" name="check[]" value="<?php echo $sdb; ?>" onclick="myFunction<?php echo $i ?>()">
												<label class="form-check-label" for="checkItem<?php echo $i ?>"><?php echo $sdb; ?></label>
											</div>
											<input type="hidden" id="lnk<?php echo $i ?>" name="lnk<?php echo $i ?>" value="">
											<input type="hidden" id="emt<?php echo $i ?>" name="emt<?php echo $i ?>" value="">
											<script>
												function myFunction<?php echo $i ?>() {
													var checkBox = document.getElementById("checkItem<?php echo $i ?>");
													if (checkBox.checked == true) {
														document.getElementById("lnk<?php echo $i ?>").value = "<?php echo $sdb ?>";
														document.getElementById("emt<?php echo $i ?>").value = "<?php echo $rdb['emt'] ?>";
													} else {
														document.getElementById("lnk<?php echo $i ?>").value = "";
														document.getElementById("emt<?php echo $i ?>").value = "";
													}
												}
											</script>
										</td>
										<td class="td" style="font-size:16px; text-align:center"><?php echo strtoupper($rdb['emt']) ?></td>
									</tr>
								<?php } ?>
							</tbody>
						</table>
						<input type="text" id="no" name="no" class="form-control" style="width:60px" value="<?php echo $i ?>" readonly>
						<br>
				</form>

				<?php
				if (isset($_GET['proses'])) {
					$thn1 = $_GET['tahun'];
					$no2 = $_GET['no'];
					$rsdb = mysqli_query($conn, "SELECT * FROM db_menu_database group by db ");
					while ($rdb = mysqli_fetch_array($rsdb)) {
						$sdb2 = $rdb['db'];
						$emt2 = $rdb['emt'];
						if ($emt2 == 'estate') {
							$filter = "rank='ESTATE' or rank='DIVISI'";
						} elseif ($emt2 == 'traksi') {
							$filter = "rank='TRAKSI'";
						} elseif ($emt2 == 'mill') {
							$filter = "rank='MILL'";
						}
						$result = mysqli_query($conn, "SELECT * FROM db_region where " . $filter . " ");
						$udt = 0;
						while ($row = mysqli_fetch_array($result)) {
							$est = $row["nama_region"];
							$id_area = $row["ar"];
							$id_region = $row["rg"];
							$id_lokasi = $row["lokasi"];
							$id_inplas = $row["reg"];
							$trs = mysqli_query($conn, "SELECT * FROM db_region where ar='$id_area' and rank='TRAKSI' ");
							while ($rt = mysqli_fetch_array($trs)) {
								$traksi_est = $rt['nama_region'];
							}

							$udt++;
							for ($n = 1; $n <= $no2; $n++) {
								$nama_db = $_GET['lnk' . $n];
								if ($nama_db == $sdb2) {
									if ($sdb2 == 'db_produksi_btec') {
										$upd_id = "traksi='$traksi_est', id_area='$id_area', id_region='$id_region', id_lokasi='$id_lokasi', int_ext='$int_ext' ";
										$whr = "year(dateout)='$thn1' and " . $emt2 . "='$est'";
										$whr2 = "year(dateout)='$thn1' and " . $emt2 . "='$est' and left(kendaraan,2)='DT' ";
										if (mysqli_num_rows(mysqli_query($conn, "SELECT * FROM " . $sdb2 . " where " . $whr2 . " ")) > 0) {
											$int_ext = 'I';
										} else {
											$int_ext = 'E';
										}
									} else {
										$upd_id = "id_area='$id_area', id_region='$id_region', id_lokasi='$id_lokasi'";
										$whr = "tahun='$thn1' and " . $emt2 . "='$est'";
									}

									mysqli_query($conn, "update " . $sdb2 . " set " . $upd_id . " where " . $whr . " ");
									//echo "update ".$sdb2.' set '.$upd_id.' where '.$whr.'<br>';
									if (
										$sdb2 == 'db_produksi_aktual_harian'
										or $sdb2 == 'db_produksi_budget_harian'
										or $sdb2 == 'db_produksi_budget_bulanan'
										or $sdb2 == 'db_panen'
										or $sdb2 == 'db_panen_bln'
										or $sdb2 == 'db_work_quality_bln'
									) {
										mysqli_query($conn, "update " . $sdb2 . " set status='$id_inplas' where tahun='$thn1' and estate='$est' ");
									} //end if($sdb

									if ($sdb2 == 'db_produksi_btec') {
										mysqli_query($conn, "update " . $sdb2 . " set int_ext='$int_ext' where " . $whr2 . " ");
									} //end if($sdb

									$percent = intval($udt / mysqli_num_rows($result) * 100) . "%";
									echo '<script language="javascript">
document.getElementById("progress").innerHTML="<div style=\"width: ' . $percent . '; height:25px; background-color:#006;\">' . $percent . '</div>";
document.getElementById("isian").innerHTML="Kalkulasi : ' . $nama_db . ' | ' . $sdb2 . ' | ' . $est . ' [' . $traksi_est . ']' . ' | ' . $id_area . ' | ' . $id_region . ' | ' . $id_lokasi . ' | ' . $int_ext . ' (' . $udt . ' dari ' . mysqli_num_rows($result) . ') ";
</script>';
								} // end if($nama_db
							} //end for($n
						} // end while($row	
					} //end while($rdb
					echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:100%; height:25px; background-color:#006;\">100%</div>";</script>';
					echo '<script language="javascript">alert("Proses [Sincron Unit] selesai...");</script>';
				} //end POST
				?>
			</div>
		</div>

		</section>
	</div>

</main>
<script>
	$(document).ready(function() {
		var table = $('#example2').DataTable({
			"aLengthMenu": [
				[10, 25, 50, 100, -1],
				[10, 25, 50, 100, "All"]
			],
			"iDisplayLength": 50,
			paging: false,
			bSort: false,
			fixedColumns: {
				left: 2
			} //,		
			//fixedHeader: {
			//     header: true,
			//     footer: true
			// }
		});
	});
</script>

<script type="text/javascript">
	$("#checkAl").click(function() {
		$('input:checkbox').not(this).prop('checked', this.checked);
	});
	//---------------------------------------------------
	$(document).ready(function() {
		$("#menu").change(function() {
			var b = $("#tahun").val();
			var t = $("#menu").val();
			window.location = '?menu=' + t + '&tahun=' + b + '&db=';
		});
	});
	//---------------------------------------------------
	$(document).ready(function() {
		$("#db").change(function() {
			var d = $("#db").val();
			var b = $("#tahun").val();
			var t = $("#menu").val();
			window.location = '?menu=' + t + '&tahun=' + b + '&db=' + d;
		});
	});
</script>