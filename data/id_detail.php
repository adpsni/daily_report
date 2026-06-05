<?php include 'index.php';
include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
$time_sekarang = time();
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
if (isset($_GET['tahun']) == '') {
	$thn1 = substr(date("Y-m-d", strtotime("-0 days", $time_sekarang)), 0, 4);
} else {
	$thn1 = $_GET['tahun'];
}

if (isset($_GET['menu'])) {
	$id_menu =  $_GET['menu'];
	$result = mysqli_query($conn, "SELECT * FROM db_menu_detail where id='$id_menu' group by id_group ");
	while ($row = mysqli_fetch_array($result)) {
		$nama_menu = $row['id_group'];
	}
} else {
	$id_menu = '';
	$nama_menu = '';
}
if (isset($_GET['db'])) {
	$dbase =  $_GET['db'];
} else {
	$dbase = 'all';
}
?>
<main id="main" class="main">
	<div id="zoom_content">
		<div class="pagetitle">
			<h1>SINCRON ID KETERANGAN
		</div><!-- End Page Title -->

		<div class="row">
			<div class="col-lg-12">
				<!-- Browser Default Validation -->
				<form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">
					<div class="col-md-2">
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
						<div class="input-group">
							<span class="input-group-text" id="inputmenu">Sub</span>
							<select name="menu" id="menu" class="form-control" aria-describedby="inputmenu" disabled>
								<option value="<?php echo $id_menu ?>" selected><?php echo $nama_menu ?></option>
								<?php
								$result = mysqli_query($conn, "SELECT * FROM db_menu_detail group by id_group ");
								while ($row = mysqli_fetch_array($result)) {
									if ($row['id'] <> $id_menu) {	?>
										<option value="<?php echo $row['id'] ?>"><?php echo $row['id_group'] ?></option>
								<?php }
								}  ?>
							</select>
						</div>
					</div>

					<div class="col-md-3">
						<div class="input-group">
							<span class="input-group-text" id="inputdb">Database</span>
							<select name="db" id="db" class="form-control" aria-describedby="inputdb" required>
								<option value="full" selected>full</option>
								<option value="<?php echo $dbase; ?>" disabled><?php if ($dbase == '') {
																																	echo 'All Database';
																																} else {
																																	echo $dbase;
																																} ?></option>
								<?php if (isset($_GET['menu'])) {
									$result = mysqli_query($conn, "SELECT * FROM db_menu_database where id='$id_menu' group by db ");
									while ($row = mysqli_fetch_array($result)) {
										if ($row['db'] <> $dbase) {
								?>

											<option value="<?php echo $row['db'] ?>" <?php //if($row['db']==$dbase){echo 'disabled';}else{echo '';} 
																																?> disabled><?php echo $row['db'] ?></option>
								<?php }
									}
								} ?>

							</select>
						</div>
					</div>

					<div class="col-md-3">
						<input name="proses" type="submit" value="Proses Sincron" class="btn btn-primary">
					</div>
				</form>
			</div>
		</div>

		<br>
	</div>
	<link rel="stylesheet" href="../xchecked/bootstrap.min.css">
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

	<?php
	if (isset($_GET['proses'])) {
		$thn1 = $_GET['tahun'];
		$id_menu2 =  $_GET['menu'];
		$db =  $_GET['db'];
		if ($db == 'full') {
			$rsdb = mysqli_query($conn, "SELECT * FROM db_menu_database group by db ");
			$hasil = array();
			while ($rdb = mysqli_fetch_array($rsdb)) {
				$sdb = $rdb['db'];
				$id_menu2 = $rdb['id']; //echo $sdb.'<br>';
				$result = mysqli_query($conn, "SELECT * FROM db_menu_detail where id='$id_menu2' ");
				$jl = 0;
				while ($row = mysqli_fetch_array($result)) {
					$id_detail = $row['id_detail'];
					$sub_menu = $row['sub_menu'];
					$jl++;
					mysqli_query($conn, "update " . $sdb . " set id_detail='$id_detail' where tahun='$thn1' and detail='$sub_menu' ");
				}
				array_push($hasil, array('dbase' => $sdb, 'dmenu' => $id_menu2, 'jumlah' => $jl));
			}
		} elseif ($db == 'all') {
			$rsdb = mysqli_query($conn, "SELECT * FROM db_menu_database where id='$id_menu2' group by db ");
			while ($rdb = mysqli_fetch_array($rsdb)) {
				$sdb = $rdb['db'];
				$result = mysqli_query($conn, "SELECT * FROM db_menu_detail where id='$id_menu2' ");
				while ($row = mysqli_fetch_array($result)) {
					$id_detail = $row['id_detail'];
					$sub_menu = $row['sub_menu'];
					mysqli_query($conn, "update " . $sdb . " set id_detail='$id_detail' where tahun='$thn1' and detail='$sub_menu' ");
				}
			}
		} else {
			$result = mysqli_query($conn, "SELECT * FROM db_menu_detail where id='$id_menu2' ");
			while ($row = mysqli_fetch_array($result)) {
				$id_detail = $row['id_detail'];
				$sub_menu = $row['sub_menu'];
				mysqli_query($conn, "update " . $db . " set id_detail='$id_detail' where tahun='$thn1' and detail='$sub_menu' ");
			}
		}


		echo '                                       
<section class="section">
<div class="row">
<div class="col-lg-6">
<div class="card">
<div class="card-body">

<div class="table-responsive">        
<table id="example" class="table-hover table-bordered" width="100%" style="font-size:14px">                                                                 
<thead class="bg-primary">
<tr class="text-white"  style="border: 1px solid black">
		<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center">No</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Database</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Menu</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Row</th>
		</tr></thead><tbody>';
		$no = 1;
		foreach ($hasil as $key => $v) {
			echo '<tr>
			<td class="td" style="position:sticky; left: 0; z-index: 2;text-align:center">' . $no++ . '</td>
			<td class="td" style="text-align:left">' . $v['dbase'] . '</td>
			<td class="td" style="text-align:left">' . $v['dmenu'] . '</td>
			<td class="td" style="text-align:right">' . number_format($v['jumlah'], 0) . '</td>
			</tr>';
		}
		echo '</tbody></table>
		</div>
		</div></div></div></div></section>';
	} //end POST
	?>

	<script>
		$(document).ready(function() {
			var table = $('#example').DataTable({
				"aLengthMenu": [
					[10, 25, 50, 100, -1],
					[10, 25, 50, 100, "All"]
				],
				"iDisplayLength": 50,
				//responsive: true,
				//paging: false,	   		
				bSort: false,
				fixedColumns: true,
				fixedColumns: {
					left: 1
				},
				fixedHeader: {
					header: true,
					footer: true
				}
			});
		});
	</script>
	<script type="text/javascript">
		$(document).ready(function() {
			$("#tahun, #menu, #db").change(function() {
				var d = $("#db").val();
				var b = $("#tahun").val();
				var t = $("#menu").val();
				window.location = '?menu=' + t + '&tahun=' + b + '&db=' + d;
			});
		});
	</script>


	<script>
		var $table = $('.table');
		var $fixedColumn = $table.clone().insertBefore($table).addClass('fixed-column');

		$fixedColumn.find('th:not(:first-child),td:not(:first-child)').remove();

		$fixedColumn.find('tr').each(function(i, elem) {
			$(this).height($table.find('tr:eq(' + i + ')').height());
		});
	</script>