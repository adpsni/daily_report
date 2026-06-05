<?php
include 'home.php';
include 'include.php';

$time_sekarang = time();
$today = date('d-m-Y');
$tgl = date('d-m-Y', strtotime($today));

?> 
<main id="main" class="main">
<div class="pagetitle">
<h1>Laporan Carlog Harian
<!-- <span style="margin-left:20px;height:25px;width:25px;cursor:pointer" id="excel-table" onclick="tableToExcel('contents-table')" ><img src="../style/img/excel-icon.png"/></span>	 -->
</h1>
</div>
<div class="row">
	<div class="col-lg-12">
		<form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">
			<div class="col-md-3">
				<div class="input-group-prepend">
					<span class="input-group-text">Carlog</span>
					<select id='kelompok_unit' name='kelompok_unit' class="form-control select2bs4" required>
						<option value="" selected>-Pilih-</option>	
						<option value="1">Kendaraan Angkut</option>
                        <option value="2">Supervisi/Lainnya</option>
						<option value="3">Alat Berat</option>
						<option value="4">Mesin</option>
					</select>
				</div>
			</div>
			<div class="col-md-2">
				<div class="input-group-prepend">
					<span class="input-group-text">Unit</span>
					<select id='traksi' name='traksi' class="form-control select2bs4" required>
						<option value="" selected>-Pilih-</option>
						<?php
                            $query = mysqli_query($conn, 'SELECT * FROM db_traksi group by traksi ');
                            while ($r = mysqli_fetch_array($query)) {
                                echo '<option value="' . $r['traksi'] . '">' . $r['traksi'] . '</option>';
                            }
						?>
					</select>
				</div>
			</div>

			<div class="col-md-2">
				<div class="input-group">
					<span class="input-group-text">Tanggal</span>
					<input type="text" name="mulai" id="mulai" class="form-select" style="text-align:center" value="<?php echo $mulai ?>" maxlength="10" style="font-size:14px" readonly />
                    <input type="hidden" name="no_io" id="no_io" class="form-control">
                </div>
			</div>

			<div class="col-2">
				<button type="button" id="kalkulasi" class="btn btn-success">Kalkulasi</button>
                <button type="button" id="kembali" class="btn btn-danger" style="display:none">Back</button>
				<button class="btn btn-warning" type="button" id="imgku" style="display:none" disabled>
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
    <div class="table-responsive"> 
        <table id="table_data" class="table-hover table-bordered" width="100%">                                                               
        <thead class="bg-info">
        <tr class="text-white bg-info">
        <th class="text-white bg-info" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">No</th>
        <th class="text-white bg-info" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Unit (IO)</th>
        <th class="text-white bg-info" style="vertical-align:middle;text-align:center" rowspan="2">Driver/Operator</th>
        <th class="text-white bg-info" style="vertical-align:middle;text-align:center" colspan="3">HM/KM</th>
        <th class="text-white bg-info" style="vertical-align:middle;text-align:center" rowspan="2">Detail</th>
        </tr>
        <tr class="text-white bg-info">
        <th class="text-white bg-info" style="vertical-align:middle;text-align:center">Awal</th>
        <th class="text-white bg-info" style="vertical-align:middle;text-align:center">Akhir</th>
        <th class="text-white bg-info" style="vertical-align:middle;text-align:center">Total</th>
        </thead>
        <tbody>
        </tbody>
        </table> 
    </div>
    <div class="table-responsive"> 
        <table id="table_detail" class="table-hover table-bordered" width="100%" style="display:none">                                                               
        <thead class="bg-primary">
        <tr class="text-white bg-primary" style="border: 1px solid black">
        <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">No</th>
        <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Tanggal</th>
        <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Nomor IO</th>
        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Driver</th>
        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="3">Jam</th>
        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="3">KM/HM</th>
        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Kegiatan</th>
        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Sat</th>
        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Hasil</th>
        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Lokasi<br>Kerja</th>
        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Foto</th>
        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">ID</th>
        </tr>
        <tr class="text-white bg-primary">
        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Awal</th>
        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Akhir</th>
        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Total</th>
        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Awal</th>
        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Akhir</th>
        <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Total</th>
        </thead>
        <tbody>
        </tbody>
        </table> 
    </div>
    </div></div></div>
</div></section>

<div class="modal fade" id="lihat_foto" tabindex="-1">
<div class="modal-dialog modal-xl">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title" id="Hdr">Evidence</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<div class="form-group">
<ul class="nav nav-tabs" id="myTab" role="tablist">
    <li class="nav-item" role="presentation">
    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true">HM/KM Akhir</button>
    </li>
    <li class="nav-item" role="presentation">
    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">Output</button>
    </li>
</ul>
    <div class="tab-content pt-2" id="myTabContent">
        <input type="hidden" name="id_transaksi" id="id_transaksi" class="form-control">
        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">  
			<img id='preview1' class="img" width='1100' height='650' >
		</div>
        <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
            <img id='preview2' class="img" width='1100' height='650' >
        </div>
    </div>
</div>

</div>
<div class="modal-footer">
<input type="text" name="tutup" value="Close" class="btn btn-danger" data-bs-dismiss="modal" readonly>
</div>
</div>
</div>
</div>

<style>
.rotated {
	transform: rotate(90deg);
	-ms-transform: rotate(90deg);
	-moz-transform: rotate(90deg);
	-webkit-transform: rotate(90deg);
	-o-transform: rotate(90deg);
}
.img{transition: all 0.5s ease;}    
</style> 

<script type="text/javascript">
    var degrees = 0;
    $('.img').click(function rotateMe(e) {
        degrees += 90;
        $('.img').css({
        'transform': 'rotate(' + degrees + 'deg)',
        '-ms-transform': 'rotate(' + degrees + 'deg)',
        '-moz-transform': 'rotate(' + degrees + 'deg)',
        '-webkit-transform': 'rotate(' + degrees + 'deg)',
        '-o-transform': 'rotate(' + degrees + 'deg)'
        });
    })	

$(document).ready(function(){	

    var table_data = $('#table_data').DataTable({
        paging: false,	   		
		bSort: false,
		info:false,
		searching:true,
        processing: true,
        fixedColumns: true,
		fixedColumns: {left: 2 },
		'autoWidth': false,			
        'serverMethod': 'post',
        'ajax': {
            'url':'serverside/table-carlog-tgl-io-ALL',
            'data': function(data){
                data.traksi = $('#traksi').val();
                data.mulai = $('#mulai').val();
                data.kelompok_unit = $('#kelompok_unit').val();
            }
        },			
        'columns': [
            { data: 'no' },
            { data: 'no_io', 'className': 'dt-nowrap' },
            { data: 'driver', 'className': 'dt-nowrap' },
            { data: 'hm_awal' },
            { data: 'hm_ahir' },
            { data: 'total_hm' },
            { "data": null, "orderable": false, "searchable": false, "width": '30px', "visible": true, "className": 'text-center', "render": 
                function(data, type, full, meta) {    
                    if(data['no'] == '-'){
                        var btn1 = "";
                    }else{
                        if(data['total_hm'] == ''){
                            dis = 'disabled';
                            wrn = 'light';
                        }else{
                            dis = '';
                            wrn = 'warning';
                        }
                        var btn1 = "<button class='btn btn-" + wrn + " save' id='view-btn' " + dis + ">View</button>";
                    }                                            					
                    return btn1;
                    return meta;           
                }                 
            }, 
        ],
        columnDefs: [
            {className: "dt-center", targets: [ 0, 1 ]},
            {className: "dt-right", targets: [ 3, 4, 5 ]},
        ],
		rowCallback: function ( row, data ) {
            y = data['border_top'];
            $('td:eq(0)', row).css('border-top', y);
            $('td:eq(1)', row).css('border-top', y);
            $('td:eq(2)', row).css('border-top', y);
            $('td:eq(3)', row).css('border-top', y);
            $('td:eq(4)', row).css('border-top', y);
            $('td:eq(5)', row).css('border-top', y);
            $('td:eq(6)', row).css('border-top', y);
        },
    });

    $('#table_data tbody').on('click', "#view-btn", function() {
        var row = $(this).parents('tr')[0];
        $('#no_io').val( table_data.row(row).data().no_io );
        $("#kalkulasi").hide();
        $("#kembali").show();
        $("#table_data").fadeOut();
        $("#table_detail").fadeIn();
        $('#kelompok_unit, #traksi, #mulai, #kalkulasi').attr("disabled", true);
        table_detail.ajax.reload();
	});

    var table_detail = $('#table_detail').DataTable({
        paging: false,	   		
		bSort: false,
		info:false,
		searching:false,
        processing: true,
        fixedColumns: true,
		fixedColumns: {left: 3 },
		'autoWidth': false,			
        'serverMethod': 'post',
        'ajax': {
            'url':'serverside/table-carlog-tgl-io-ALL-detail',
            'data': function(data){
                data.traksi = $('#traksi').val();
                data.mulai = $('#mulai').val();
                data.no_io = $('#no_io').val();
                data.kelompok_unit = $('#kelompok_unit').val();
            }
        },			
        'columns': [
            { data: 'no' },
            { data: 'tgl', 'className': 'dt-nowrap', "visible": false },
            { data: 'no_io', 'className': 'dt-nowrap' },
            { data: 'driver', 'className': 'dt-nowrap' },            
            { data: 'jam_awal' },
            { data: 'jam_ahir' },
            { data: 'total_jam' },
            { data: 'hm_awal' },
            { data: 'hm_ahir' },
            { data: 'total_hm' },
            { data: 'keperluan', 'className': 'dt-nowrap' },
            { data: 'sat' },
            { data: 'output' },
            { data: 'lokasi', 'className': 'dt-nowrap' },
            { "data": null, "orderable": false, "searchable": false, "width": '30px', "visible": true, "className": 'text-center', "render": 
                function(data, type, full, meta) {    
                    if(data['no'] == '-'){
                        var btn1 = "";
                    }else{
                        var btn1 = "<button class='btn btn-warning' save' id='view-btn'>Foto</button>";
                    }                                            					
                    return btn1;
                    return meta;           
                }                 
            }, 
            { data: 'id_transaksi', "visible": false },
        ],
        columnDefs: [
            {className: "dt-center", targets: [ 0, 1, 2, 4, 5, 6, 11, 14 ]},
            {className: "dt-right", targets: [ 7, 8, 9, 12 ]},
        ],
    });
    $('#table_detail tbody').on('click', "#view-btn", function() {
        var row = $(this).parents('tr')[0];
        $('#id_transaksi').val( table_detail.row(row).data().id_transaksi );
        $('#lihat_foto').modal('show');
	});

	$('#lihat_foto').on('show.bs.modal',function(e){
		// if($('#kelompok_unit').val()==1 || $('#kelompok_unit').val()==2){ 
		// 	file_data = 'api/photo-kendaraan.php';
		// }else if($('#kelompok_unit').val()==3){ 
		// 	file_data = 'api/photo-alat-berat.php';
		// }else if($('#kelompok_unit').val()==4){ 
		// 	file_data = 'api/photo-mesin.php'; 
		// }

		document.getElementById("preview1").src = '';				
		document.getElementById("preview2").src = '';
		id_transaksi = $('#id_transaksi').val();
		foto1 = $(e.relatedTarget).data('foto1');
		foto2 = $(e.relatedTarget).data('foto2');
		link1 = 'https://www.appsheet.com/Template/gettablefileurl?appName=Carlog-4893701&tableName=database&fileName=';
		//$.ajax({
		//	type : 'post',
		//	url : file_data,
		//	data : 'id=' + id_transaksi,
		//	success : function(data){ 
		//		obj = JSON.parse(data);
		//		$.each(obj , function(index, item) {
		//			if(item.id_foto_output != ''){
		//				document.getElementById("preview1").src = item.id_foto_km;					
		//				document.getElementById("preview2").src = item.id_foto_output;		
		//			}else{
		//				document.getElementById("preview1").src = link1 + foto1;				
		//				document.getElementById("preview2").src = link1 + foto2;
		//			}				
		//		});
		//	} 
		//}); 
        link_azure = 'https://automationappsstorage.blob.core.windows.net/adp-file-services/carlog-mobile/';
        document.getElementById("preview1").src = link_azure + foto1;               
        document.getElementById("preview2").src = link_azure + foto2;
	}); 
    $("#kalkulasi").on('click', function () {
        if( $( "#traksi" ).val()==''){
            $( "#traksi" ).focus();
        }else if( $( "#mulai" ).val()==''){
            $( "#mulai" ).focus();
        }else{		
            $("#kalkulasi").hide();
            $("#imgku").fadeIn();
            $("#table_data").fadeIn();
            $("#table_detail").fadeOut();
            $('#kelompok_unit, #traksi, #mulai, #kalkulasi').attr("disabled", true);
            table_data.ajax.reload();
            $("#imgku").fadeOut();
            $("#kalkulasi").show();
            $('#kelompok_unit, #traksi, #mulai, #kalkulasi').removeAttr("disabled");
        }		
    });	
    $("#kembali").on('click', function () {
        $("#kembali").hide();
        $("#kalkulasi").show();
        $("#table_detail").fadeOut();
        $("#table_data").fadeIn();
        $('#kelompok_unit, #traksi, #mulai, #kalkulasi').attr("disabled", false);
        table_detail.clear().draw();        
    });
});	
</script>
<script type="text/javascript">
// var tableToExcel = (function () {
//     var style = "<style>.green { background-color: green; }</style>";
//     var uri = 'data:application/vnd.ms-excel;base64,'
//         , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]-->' + style + '</head><body><table>{table}</table></body></html>'
//         , base64 = function (s) {
//             return window.btoa(unescape(encodeURIComponent(s)))
//         }
//         , format = function (s, c) {
//             return s.replace(/{(\w+)}/g, function (m, p) { return c[p]; })
//         }        
//     return function (table, name) {
//         if (!table.nodeType) table = document.getElementById(table)
//         var ctx = { worksheet: name || 'Worksheet', table: table.innerHTML }
//         window.location.href = uri + base64(format(template, ctx))                
//     }
// })()
</script>
    