<?php include 'home.php'; include 'include.php';

if(isset($_POST['data_post'])){
	$data_post = json_decode($_POST['data_post'], true);
	foreach ($data_post as $r) {
		$traksi = $r['traksi'];
		$mulai = $r['mulai'];
		$sampai = $r['sampai'];
		$kelompok = $r['kelompok'];
	}
}else{
	$traksi 	= '';
	$mulai 		= '';
	$sampai 	= '';
	$kelompok 	= '';
}

$traksi = ($traksi=='') ? $traksiku : $traksi;
$mulai = ($mulai=='') ? date('d-m-Y', strtotime($waktu)) : $mulai;
$sampai = ($sampai=='') ? date('d-m-Y', strtotime($waktu)) : $sampai; 

$awal = date("Y-m-d", strtotime($mulai));
$ahir = date("Y-m-d", strtotime($sampai));

$dayList = array('Sun' => 'Mgu', 'Mon' => 'Sen', 'Tue' => 'Sel', 'Wed' => 'Rab', 'Thu' => 'Kam', 'Fri' => 'Jum', 'Sat' => 'Sab');
$period = new DatePeriod(new DateTime($mulai), new DateInterval('P1D'), new DateTime($sampai.'+1 day'));
$jlh = 1; 
foreach ($period as $date) { $thr = $jlh++; }
$klp = ['KENDARAAN', 'ALAT BERAT', 'MESIN'];
$arr_klp = array();
$qry_klp = mysqli_query($conn_carlog, "SELECT * FROM db_kelompok_kendaraan where group2='$kelompok' ");
foreach ($qry_klp as $key => $r) { 
	$arr_klp[] = $r['kode']; 
}
$arr_kode = "'" . implode("','", $arr_klp) . "'";
$arr2 = mysqli_query($conn, "SELECT * FROM db_input_fuel where traksi='$traksi' and tgl_input BETWEEN '$awal' and '$ahir' and SUBSTR(no_io, 5, 2) in ($arr_kode) 
order by tgl_input "); 
$data = mysqli_query($conn, "SELECT * FROM db_input_fuel
where traksi='$traksi' and tgl_input BETWEEN '$awal' and '$ahir' and SUBSTR(no_io, 5, 2) in ($arr_kode)
GROUP BY kode, no_io
ORDER BY kode, substring(no_io,5,2) "); 
$tes = "SELECT * FROM db_input_fuel
where traksi='$traksi' and tgl_input BETWEEN '$awal' and '$ahir' and SUBSTR(no_io, 5, 2) in ($arr_kode)
GROUP BY kode, no_io
ORDER BY kode, substring(no_io,5,2) ";
//========================================================================


?> 
<main id="main" class="main">
<div class="pagetitle">
<h1>Laporan Pengeluaran Fueal & GI</h1>
</div>
<div class="row">
	<div class="col-lg-12">
		<form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">

			<div class="col-md-2">
				<div class="input-group-prepend">
					<span class="input-group-text">Traksi</span>
					<select id='traksi' name='traksi' class="form-control select2bs4" required>
						<option value="<?php echo $traksi ?>" selected><?php echo $traksi ?></option>
						<?php 
						$q2 = mysqli_query($conn_carlog,"SELECT * from db_unit where CODE_GROUP='TRAKSI' ");
						while ($r = mysqli_fetch_array($q2)) {
						echo "<option value=".$r['CODE_UNIT'].">".$r['CODE_UNIT']."</option>"; }
						?>
					</select>
				</div>
			</div>

			<div class="col-md-2">
				<div class="input-group-prepend">
					<span class="input-group-text">Group</span>
					<select id='kelompok' name='kelompok' class="form-control select2bs4" required>
                        <?php 
                        echo '<option value="" selected>-Pilih-</option>';
						foreach ($klp as $item) {
							$slc = ($item == $kelompok) ? 'selected' : '';
							echo '<option value="'.$item.'" '.$slc.'>'.$item.'</option>';
						}
						?>
					</select>
				</div>
			</div>

			<div class="col-md-3">
				<div class="input-group-prepend">
					<span class="input-group-text"></span>
					<input type="text" name="mulai" id="mulai" class="form-select" value="<?php echo $mulai ?>"
						maxlength="10" style="font-size:14px" readonly />
					<span class="input-group-text" id="satu">s/d</span>
					<input type="text" name="sampai" id="sampai" class="form-select" value="<?php echo $sampai ?>"
						maxlength="10" style="font-size:14px" readonly />
				</div>
			</div>
			
			<!-- <div class="col-md-2">
				
			</div> -->

			<div class="col-md-2">	
			<input type="hidden" name="no_io" id="no_io" class="form-control">			
                <button type="button" id="kalkulasi" class="btn btn-info">Tampilkan</button>
                <button type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split float-lg-end"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-reference="parent">
                    <span>Export</span>
                </button>
                <div class="dropdown-menu">
					<a class="dropdown-item" onclick="exportExcel('Indonesia')">
						<i class="bi bi-file-earmark-spreadsheet-fill me-50"></i> 
						Excel (Indonesia)
					</a>
					<a class="dropdown-item" onclick="exportExcel('English')">
						<i class="bi bi-file-earmark-spreadsheet-fill me-50"></i>
						Excel (English)
					</a>
				</div>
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
if($traksi){
	?>    
	<div class="table-responsive"> 
	<table id="table-laporan" class="table-hover table-bordered" width="100%">                                                               
	<thead class="bg-info">
	<tr class="text-white bg-info">
	<th class="text-white bg-info" style="vertical-align:middle;text-align:center" rowspan="2">No</th>
	<th class="text-white bg-info" style="vertical-align:middle;text-align:center" rowspan="2">No IO</th>
	<th class="text-white bg-info" style="vertical-align:middle;text-align:center" rowspan="2">Alokasi</th>
	<th class="text-white bg-info" style="vertical-align:middle;text-align:center" rowspan="2">Ket</th>
	<th class="text-white bg-info" style="vertical-align:middle;text-align:center" colspan="<?php echo $thr ?>">Tanggal</th>
	<tr>
	<?php 
	foreach ($period as $date) { 
		$tgl=$date->format("Y-m-d"); $day = $dayList[date('D', strtotime($tgl))]; ?>
		<th class="text-white bg-info" style="vertical-align:middle;text-align:center;background:<?php if($day=='Mgu'){echo 'beige';}else{echo '';} ?>;color:<?php if($day=='Mgu'){echo 'red';}else{echo '';} ?>" >
		<?php echo $date->format("d").'<br>'.$day; ?></th>
		<?php 
	} ?>
	</thead>
	<tbody>
	<?php
	$no = 0;  
	foreach($data as $key => $r) { 
		$no++;
		?>
		<tr>
		<td style="vertical-align:middle;text-align:center;background:honeydew"><?php echo $no ?></td>
		<td class="parent" style="vertical-align:middle;text-align:center;white-space:nowrap;color:blue; font-weight:bold; background:honeydew;white-space:nowrap"><?php echo $r['no_io'] ?></td>
		<td style="vertical-align:middle;text-align:center;background:honeydew"><?php echo $r['estate'] ?></td>
		<td style="vertical-align:middle;text-align:left;background:honeydew;white-space:nowrap">BON (Ltr)</td> 
			<?php 
			foreach ($period as $date) { 
				$tgl = $date->format("Y-m-d");
                $data_bon = '';
				foreach($arr2 as $m => $row){
					if($row['tgl_input'] == $tgl && $row['no_io'] == $r['no_io']){
						$data_bon = $row['fuel_manual'];				
					}
				}
				?>
				<td style="vertical-align:middle;text-align:center;background:honeydew;white-space:nowrap"><?php echo $data_bon ?></td> 
				<?php 
            } ?>   
		</tr>
		<tr>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:left;white-space:nowrap">Scan BON(Ltr)</td> 
        <?php 
			foreach ($period as $date) { 
				$tgl = $date->format("Y-m-d");
                $data_scan = '';
				foreach($arr2 as $m => $row){
					if($row['tgl_input'] == $tgl && $row['no_io'] == $r['no_io']){
						$data_scan = $row['fuel_aktual'];				
					}
				}
				?>
				<td style="vertical-align:middle;text-align:center;white-space:nowrap"><?php echo $data_scan ?></td> 
				<?php 
            } ?>       
		</tr>       
		<?php 
	} ?>
	</tbody>
	</table> 
	</div>
	<?php 
} ?> 
</div></div></div>
</div></section>  

<div class="modal fade" id="modal_view" tabindex="0" aria-hidden="false">
    <div class="modal-dialog modal-xl">
	<div class="modal-content">
            <div class="modal-header" style="background-color:aliceblue">
            <h4 class="modal-title">Monitoring GI SAP
				<span style="margin-left:30px"></span>
				<button type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split float-lg-end"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-reference="parent">
                    <span>Export</span>
                </button>
                <div class="dropdown-menu">
					<a class="dropdown-item" onclick="exportExcel2('Indonesia')">
						<i class="bi bi-file-earmark-spreadsheet-fill me-50"></i> 
						Excel (Indonesia)
					</a>
					<a class="dropdown-item" onclick="exportExcel2('English')">
						<i class="bi bi-file-earmark-spreadsheet-fill me-50"></i>
						Excel (English)
					</a>
				</div>
			</h4>
            <span type="button" data-bs-dismiss="modal" style='color:red;font-size:25px; cursor:pointer'><i class='bi bi-x-circle-fill' disabled></i></span>
            </div>
            <div class="modal-body">
                <table id="table_sap" class="table-hover table-bordered" width="100%">
                <thead class="bg-info">
                <tr class="text-white">
                <th style="vertical-align:middle;text-align:center">No</th>
                <th style="vertical-align:middle;text-align:center">Tanggal</th>
				<th style="vertical-align:middle;text-align:center">Hari</th>
                <th style="vertical-align:middle;text-align:center">No IO</th>
                <th style="vertical-align:middle;text-align:center">Bon</th>
                <th style="vertical-align:middle;text-align:center">Scan</th>
				<th style="vertical-align:middle;text-align:center">GI</th>
                </tr>
                </thead>
                <tbody style="cursor:pointer">
                </tbody>
                </table> 
            </div>
        </div>
    </div>
</div>

<script src="../style/tableExport/tableExport.min.js"></script>
<script src="../style/tableExport/libs/js-xlsx/xlsx.core.min.js"></script>
<script src="../style/tableExport/libs/FileSaver/FileSaver.min.js"></script>
<script src="../style/tableExport/libs/jsPDF/jspdf.umd.min.js"></script>
<script src="../style/tableExport/libs/jsPDF/polyfills.umd.min.js"></script>
<script type="text/javascript">
function exportExcel(excelType) {
    const numberOptions = excelType === 'Indonesia' ? {
        html: { decimalMark: ',', thousandsSeparator: '.' },
        output: { decimalMark: ',', thousandsSeparator: '.'}
    } : {
        html: { decimalMark: ',', thousandsSeparator: '.'},
        output: { decimalMark: '.', thousandsSeparator: ','}
    };

    $('#table-laporan').tableExport({
        type: 'excel',
        fileName: `Laporan Fuel Harian_${new Date().toLocaleDateString().replace(/\//g, '_')}`,
        mso: {
            fileFormat: 'xlshtml',
            styles: ['border', 'style', 'color', 'font-size', 'font-weight', 'text-align', 'background-color']
        },
        numbers: numberOptions
    });
}
function exportExcel2(excelType) {
    const numberOptions = excelType === 'Indonesia' ? {
        html: { decimalMark: ',', thousandsSeparator: '.' },
        output: { decimalMark: ',', thousandsSeparator: '.'}
    } : {
        html: { decimalMark: ',', thousandsSeparator: '.'},
        output: { decimalMark: '.', thousandsSeparator: ','}
    };

    $('#table_sap').tableExport({
        type: 'excel',
        fileName: `Laporan Fuel per Nomor IO_${new Date().toLocaleDateString().replace(/\//g, '_')}`,
        mso: {
            fileFormat: 'xlshtml',
            styles: ['border', 'style', 'color', 'font-size', 'font-weight', 'text-align', 'background-color']
        },
        numbers: numberOptions
    });
}
$(document).ready(function(){
	var rowIndex, colIndex;
    $('#table-laporan').each(function() {
        $("#table-laporan").delegate("tbody td.parent", "click", function() {
            $('#no_io').val( $(this).closest('tr').find('td').eq(1).text() );
            $('#modal_view').modal('show');
			
        });
    });
    $('#modal_view').on('show.bs.modal',function(e){
		table_sap.ajax.reload();
	});	
	var table_sap = $('#table_sap').DataTable({
        'aLengthMenu': [[10, 20, 50, -1], [10, 20, 50, "All"]],
        'iDisplayLength': 20,		
		paging: true,	   		
		bSort: false,
		info:false,
		searching:true,	
		'processing': true,	
		'serverMethod': 'post',
		'ajax': {
            'url':'get/get-sap.php',
            'data': function(data){
                data.tgl_awal = $('#mulai').val();
				data.tgl_akhir = $('#sampai').val();
				data.material = '';
				data.plant = '';
				data.no_io = $('#no_io').val();
            }
        },		
        'columns': [
            { data: 'no' },
			{ data: 'tgl', 'className': 'dt-nowrap' },
			{ data: 'hari', 'className': 'dt-nowrap' },
			{ data: 'no_io', 'className': 'dt-nowrap' },
            { data: 'bon', 'className': 'dt-nowrap' },            
			{ data: 'scan', 'className': 'dt-nowrap' },
            { data: 'gi_sap', 'className': 'dt-nowrap' },
		],
		columnDefs: [
                        { className: "dt-center", targets: [0, 1, 2, 3] },
						{ className: "dt-right", targets: [4, 5, 6] }
                    ],
		rowCallback: function ( row, data ) {
            for(i = 4; i <= 6; i++){
				if($('td:eq('+i+')', row).text() == '0'){
					$('td:eq('+i+')', row).text('');
				}
            }
            if (data['no'] == 'Total') {
                $('td:eq(0)', row).css('background', 'beige'); 
                $('td:eq(1)', row).css('background', 'beige'); 
                $('td:eq(2)', row).css('background', 'beige'); 
                $('td:eq(3)', row).css('background', 'beige'); 
                $('td:eq(4)', row).css('background', 'beige'); 
                $('td:eq(5)', row).css('background', 'beige'); 
                $('td:eq(6)', row).css('background', 'beige'); 

                $('td:eq(0)', row).css('font-weight', 'bold');
                $('td:eq(4)', row).css('font-weight', 'bold');
                $('td:eq(5)', row).css('font-weight', 'bold');
                $('td:eq(6)', row).css('font-weight', 'bold');
            }
        },
    });

    var table_laporan = $('#table-laporan').DataTable( {
		'aLengthMenu': [[10, 20, 50, 100, -1], [10, 20, 50, 100, "All"]],
        'iDisplayLength': 100,
		paging: true,	   		
		bSort: false,
		info:false,
		searching:true,
        fixedColumns: true,
		fixedColumns: {left: 4 }
	}); 
	$('#kalkulasi').click(function() {
        var topost=[];
			topost.push({                              
				"traksi" : $('#traksi').val(), 
				"mulai" : $('#mulai').val(),
				"sampai" : $('#sampai').val(),
				"kelompok" : $('#kelompok').val(),
			});

		var form = document.createElement("form");
			form.method = "POST";
			form.action = "lap-tgl-gi";
			var input = document.createElement("input");
			input.type = "hidden";
			input.name = "data_post";
			input.value = JSON.stringify(topost);
			form.appendChild(input);
			document.body.appendChild(form);
			form.submit();
	});	    
});
</script>