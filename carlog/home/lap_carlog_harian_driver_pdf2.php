<?php include 'home.php';
date_default_timezone_set('Asia/Jakarta');
error_reporting(E_ALL ^ E_NOTICE);
ini_set('display_errors','Off');
$db_host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "doc_carlog";
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
	$db_host2 = "localhost"; $db_user2 = "root"; $db_pass2 = ""; $db_name2 = "doc_dashboard";
	$conn_dashboard = mysqli_connect($db_host2, $db_user2, $db_pass2, $db_name2);
		$db_host3 = "localhost"; $db_user3 = "root"; $db_pass3 = ""; $db_name3 = "kalibrasi_unit";
		$conn_kalibrasi = mysqli_connect($db_host3, $db_user3, $db_pass3, $db_name3);
	
if(mysqli_connect_errno()){echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();} 
?> 
<script src="../style/select2/jquery.min.js"></script>
<link rel="stylesheet" href="../style/select2/select2.min.css">
<script src="../style/select2/select2.min.js"></script>
<main id="main" class="main">
<div class="pagetitle">
<h1>Laporan Carlog Driver</h1>
</div>
<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" > 
                                
                <div class="col-md-2">
                  <div class="input-group">
                  	<span class="input-group-text">Traksi</span>
                  		<select  id='traksi' name='traksi' class="form-select" required>
                        <option value=""  selected>-Pilih-</option>
                    <?php 
							echo '<optgroup label="TRAKSI" >';
							$q2 = mysqli_query($conn,"select * from db_unit where CODE_GROUP='TRAKSI' ");
							while ($r = mysqli_fetch_array($q2)) {
							echo "<option value=".$r['CODE_UNIT'].">".$r['CODE_UNIT']."</option>"; }
							echo '</optgroup>';
                     ?>   
                        </select>
                  </div>
                </div>  
                                        
                <div class="col-md-3">
                  <div class="input-group">                        
                  		<span class="input-group-text">Nama</span>
                  		<select id='searchBynm' name='searchBynm' class="form-select" style="width:80%" required>
                        </select>
                  </div>
                </div> 
				
                <div class="col-md-3">
                  <div class="input-group">
                    <span class="input-group-text"></span>
					<input type="text" name="searchByta" id="searchByta" class="form-select" maxlength="10" style="font-size:14px" readonly />
                    <input id='searchByta2' hidden><input id="bulan" hidden />
                    <span class="input-group-text" id="satu">s/d</span>
                    <input type="text" name="searchByth" id="searchByth" class="form-select" maxlength="10" style="font-size:14px" readonly />
                    <input id='searchByth2' hidden>                   
                  </div>                  
                </div>          
                                
              </form>
</div></div>   
<br>

<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-body">
<div id="tbl" class="table-responsive">   
<table id='empTable' class='table-hover table-bordered' width="100%" style="font-size:9px">                                                           
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Tanggal</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">No IO</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Kegiatan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">HM/KM</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Unit</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Blok</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Output</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Konversi</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Sat</th>
</tr>
</thead>
<tbody>
</tbody>
</table>
</div>
</div></div></div></div></section>


<link rel="stylesheet" type="text/css" href="../style/css/datatables.min.css"/>
<script type="text/javascript" src="../style/js/datatables.min.js"></script> 

<style>
.table-responsive>.fixed-column {
    position: absolute;
    display: inline-block;
    width: auto;
    border-right: 1px solid #ddd;
    background:#FFF;}
@media(min-width:768px) {
    .table-responsive>.fixed-column {
        display: none; } }	
</style>
                
<link href="../style/JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../style/JQuery/jquery-ui-1.10.3.custom.js"></script>
<style type="text/css">div.ui-datepicker{font-size:12px; text-align:center; }</style> 
<script type="text/javascript">
$("#searchBynm").select2();
$(document).ready(function(){	
	$("#traksi").change(function(){
		$.ajax({
			type : 'get',
			url : 'proses/nama-pdf.php',
			data : 'traksi=' + $("#traksi").val() ,
			success : function(data){$('#searchBynm').html(data);} 
		}); 
	});		 	
		
	$("#kalkulasi").on('click', function () {
			$("#kalkulasi").hide();
			$("#imgku").fadeIn();
				dataTable.draw();
			$("#imgku").fadeOut();
			$("#kalkulasi").show();
	
	});
		
    $( "#searchByta" ).datepicker({ buttonImageOnly: true, changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy",
        onClose: function() {
            var dateta = $('#searchByta').datepicker('getDate');	
			var blnta = dateta.getMonth()+1;
			if(dateta.getDate()<10){tglta='0'+dateta.getDate()}else{tglta=dateta.getDate()}		
			$('#searchByta2').val( dateta.getFullYear() + '-' + blnta + '-' + tglta );
			$('#bulan').val( blnta );
			dataTable.draw();		
        }
	});

    $( "#searchByth" ).datepicker({ buttonImageOnly: true, changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy",
				beforeShowDay: function(date) {
					var blnth = $( "#bulan" ).val()-1;
					if (date.getMonth() == blnth) { return [true, '']; } 
					else { return [false, '', 'Unavailable']; }
				},
        onClose: function() {
            var dateth = $('#searchByth').datepicker('getDate');	
			var blnth = dateth.getMonth()+1;			
			if(dateth.getDate()<10){tglth='0'+dateth.getDate()}else{tglth=dateth.getDate()}		
			$('#searchByth2').val( dateth.getFullYear() + '-' + blnth + '-' + tglth ); 
			dataTable.draw();		
        }
	});							
            var dataTable = $('#empTable').DataTable({
         		'aLengthMenu': [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        		'iDisplayLength': 100,				
                'processing': true,
                'serverSide': true,
				//"responsive": true,
				bSort: false,fixedColumns: true,
				fixedColumns: {left: 3 },		
				fixedHeader: {header: true, footer: true},

                    //"pagingType":"full_numbers",
					//"bFilter": true,
                    //"filter": true,
                    //"searching": true,
					//searchable: true,
                    //"pageLength": 25,
								
									               
				'serverMethod': 'post',
                'ajax': {
                    'url':'proses/table-carlog-driver-pdf2.php',
                    'data': function(data){
                        data.searchBynm = $('#searchBynm').val();
						data.searchByta = $('#searchByta2').val();
						data.searchByth = $('#searchByth2').val();
                    }
                },			
                'columns': [
                    { data: 'tgl' },
                    { data: 'no_io' },
                    { data: 'keperluan' },
                    { data: 'total_hm' },
					{ data: 'estate' },
                    { data: 'blok' },
					{ data: 'output' },
					{ data: 'konversi' },
					{ data: 'sat' },
                ]
            });
		 			
            $('#searchBynm').change(function(){
                dataTable.draw();
            });
});

</script>
