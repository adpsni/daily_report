<?php
include 'index.php';
include 'fungsi.php';
include 'include.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';

$rt = mysqli_query($conn, "SELECT * FROM db_user ");
$noid = mysqli_num_rows($rt) + 1;	?>

<main id="main" class="main">
	<div id="zoom_content">
		<div class="pagetitle">
			<h1>Master User
				<?php //if($username == 'fahrul.fauzi' or $username == 'muhammad.nursani' or $username == 'sutarno' ){
				echo '<span style="margin-left:80">
<a style="cursor:pointer; appearance:icon; width:180" class="btn btn-success" href="username_add">Tambah User</a>   
</span><br>';
				//} 
				?>
			</h1>
		</div><!-- End Page Title -->

		<section class="section">
			<div class="row">
				<div class="col-lg-12">
					<div class="card">
						<div class="card-body">
							<div id="trial"></div>
							<div class="table-responsive">
								<table id="table_user" class="table-hover table-bordered" width="100%">
									<thead class="bg-info">
										<tr class="text-white bg-info" style="border: 1px solid black">
											<th style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center"">No</th>
        <th style=" position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center"">ID</th>
											<th style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center"">Fullname</th>
        <th style=" vertical-align:middle;text-align:center">Lokasi</th>
											<th style="vertical-align:middle;text-align:center">User ID</th>
											<th style="vertical-align:middle;text-align:center">Jabatan</th>
											<th style="vertical-align:middle;text-align:center">Role</th>
											<th style="vertical-align:middle;text-align:center">Level<br>Akses</th>
											<th style="vertical-align:middle;text-align:center">Last<br>Login</th>
											<th style="vertical-align:middle;text-align:center">View By</th>
											<th style="vertical-align:middle;text-align:center">Resolusi</th>
										</tr>
									</thead>
									<tbody style="cursor:pointer">
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
	</div>
</main>
<script src="modal/sweetalert2.toast.js"></script>
<script src="modal/sweetalert2.all.min.js"></script>
<link rel='stylesheet' href='modal/sweetalert2.min.css'>
<script type="text/javascript">
	function pesan_update_row(tipe, pesan) {
		var id = document.getElementById('trial');
		const Toast = Swal.mixin({
			toast: true,
			position: 'top-start',
			showConfirmButton: false,
			target: id,
			timer: 2000,
			timerProgressBar: true,
			didOpen: (toast) => {
				toast.addEventListener('mouseenter', Swal.stopTimer)
				toast.addEventListener('mouseleave', Swal.resumeTimer)
			}
		})

		Toast.fire({
			icon: tipe,
			title: tipe,
			text: pesan
		})
	}
</script>

<script>
	$(document).ready(function() {
		var prt = ["-Pilih-", "Administrator", "Khusus", "General", "Admin_Upload"];
		$.fn.DataTable.ext.errMode = 'none';
		var table_user = $('#table_user').DataTable({
			paging: false,
			bSort: false,
			info: false,
			searching: true,
			'autoWidth': false,
			procesing: true,
			'serverMethod': 'post',
			'ajax': {
				'url': 'tbl-user-table.php',
				'data': function(data) {}
			},
			'columns': [{
					data: 'no'
				},
				{
					data: 'id',
					'className': 'dt-nowrap',
					"visible": false
				},
				{
					data: 'pengguna',
					'className': 'dt-nowrap',
					"visible": true
				},
				{
					data: 'user',
					'className': 'dt-nowrap'
				},
				{
					data: 'fullname',
					'className': 'dt-nowrap link_user'
				},
				{
					data: 'jabatan',
					'className': 'dt-nowrap'
				},
				{
					data: 'role',
					'className': 'dt-nowrap'
				},
				{
					data: 'level_akses',
					"render": function(data, type, row, meta) {
						var $select = $("<select class='form-control select_absen select2bs4' id='level_akses" + (meta.row + 1) + "' style='width:200px;border:0'></select>", {});
						$.each(prt, function(k, v) {
							var $option = $("<option></option>", {
								"text": v,
								"value": v
							});
							if (v === data) {
								$option.attr("selected", "selected")
							}
							$select.append($option);
						});
						return $select.prop("outerHTML");
						return meta;
					}
				},

				{
					data: 'last_login',
					'className': 'dt-nowrap',
					"width": '70px'
				},
				{
					data: 'view_by',
					'className': 'dt-nowrap',
					"width": '70px'
				},
				{
					data: 'resolusi',
					'className': 'dt-nowrap',
					"width": '70px'
				}

			],
			columnDefs: [{
				className: "dt-center",
				targets: [0, 7, 8, 9]
			}],
			rowCallback: function(row, data) {
				$('td:eq(3)', row).css('color', 'blue');
				$('td:eq(3)', row).css('font-size', 'bold');
			},
		});
		$('#table_user').on('change', 'select', function() {
			var row = $(this).parents('tr')[0];
			var fullname = table_user.row(row).data().fullname;
			$.ajax({
				url: 'proses/update-level-akses.php',
				type: "post",
				data: 'fullname=' + fullname + '&level_akses=' + $(this).val(),
				success: function(data) {
					obj = JSON.parse(data);
					$.each(obj, function(index, item) {
						pesan_update_row(item.tipe, item.pesan);
					});
					// table_data.ajax.reload();
				}
			});
		});
		$('#table_user').on('click', '.link_user', function() {
			var row = $(this).parents('tr')[0];
			var id = table_user.row(row).data().id;
			window.location = 'username_add.php?usr=' + id;
		});
	});
</script>