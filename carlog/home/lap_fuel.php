<?php 
include 'home.php'; 
include 'include.php';
date_default_timezone_set('Asia/Jakarta');
error_reporting(E_ALL ^ E_NOTICE);
ini_set('display_errors','Off');
$conn = mysqli_connect("localhost", "root", "", "doc_carlog");
$conn_dashboard = mysqli_connect("localhost", "root", "", "doc_dashboard");
$conn_kalibrasi = mysqli_connect("localhost", "root", "", "kalibrasi_unit");
	
if(mysqli_connect_errno()){echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();} 

if(isset($_GET['mulai'])==''){$mulai= date('d-m-Y', time());}else{$mulai=$_GET['mulai'];}
if(isset($_GET['sampai'])==''){$sampai=date('d-m-Y', time());}else{$sampai=$_GET['sampai'];} 
?>         
  
<main id="main" class="main">
<div class="pagetitle">
<h1>LAPORAN PERMINTAAN BBM</h1></div>

<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" > 
              <div class="col-md-3">
                <div class="input-group-prepend">
                    <span class="input-group-text">Region : </span>
                    <select name="code_region" id="code_region" class="form-control select2bs4" style="width: 100%;" required>
                    <option value=""  selected>-Pilih-</option>                    
                        <?php
                        $query = mysqli_query($conn,"SELECT * FROM db_unit where CODE_GROUP='REGION' ");
                        while ($r = mysqli_fetch_array($query)){echo "<option value=".$r['CODE_UNIT']." >".ucfirst($r['DESCRIPTION'])."</option>"; } 
                        ?> 
                    </select>
                </div>
                </div>
                <div class="col-md-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text">IO : </span>
                      <select  id='no_io' name='no_io' class="form-control select2bs4" style="width: 100%;">
                    </select>  
                  </div>
                </div>                   
                <div class="col-md-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text"></span>
                    <input type="text" name="mulai" id="mulai" class="form-select" value="<?php echo $mulai ?>" maxlength="10" style="font-size:14px" readonly />
                    <span class="input-group-text">s/d</span>
                    <input type="text" name="sampai" id="sampai" class="form-select" value="<?php echo $sampai ?>" maxlength="10" style="font-size:14px" readonly />                   
                  </div>                  
                </div>
                <div class="col-md-2">
                  <button class="btn btn-warning" type="button" id="imgku" style="display:none" disabled>
                  <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                  Proses
                  </button>
              </div>                                                               
              </form>
</div></div>   
<br>
<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<div class="table-responsive">  
<table id="table_list" class="table-hover table-bordered" width="100%">                                                                
    <thead class="bg-success">
        <tr class="text-white bg-success" style="border: 1px solid black;font-size:10px">
        <th class="text-white bg-success" style="vertical-align:middle;text-align:center" rowspan="2">No</th>
        <th class="text-white bg-success" style="vertical-align:middle;text-align:center" rowspan="2">Tanggal</th>        
        <th class="text-white bg-success" style="vertical-align:middle;text-align:center" rowspan="2">Kode IO</th>
        <th style="vertical-align:middle;text-align:center" rowspan="2">Traksi</th>
        <!-- <th style="vertical-align:middle;text-align:center" rowspan="2">Nomor SPB</th> -->
        <th style="vertical-align:middle;text-align:center" rowspan="2">Alokasi<br>Unit</th>
        <th style="vertical-align:middle;text-align:center" rowspan="2">SPBU</th>
        <th style="vertical-align:middle;text-align:center" rowspan="2">Isi<br>Ke</th>
        <th style="vertical-align:middle;text-align:center" colspan="2">Driver</th>
        <th style="vertical-align:middle;text-align:center" colspan="3">HM/KM</th>
        <th style="vertical-align:middle;text-align:center" colspan="2">Bon/SPBU (Liter)</th>
        <th style="vertical-align:middle;text-align:center" colspan="2">Rasio</th>
        <th style="vertical-align:middle;text-align:center" rowspan="2">Tgl Terakhir<br>Kalibrasi</th>
        <tr class="text-white bg-success" style="border: 1px solid black;font-size:10px">
        <th style="vertical-align:middle;text-align:center">NIK</th>
        <th style="vertical-align:middle;text-align:center">Nama</th>
        <th style="vertical-align:middle;text-align:center">Awal</th>
        <th style="vertical-align:middle;text-align:center">Akhir</th>
        <th style="vertical-align:middle;text-align:center">Total</th>
        <th style="vertical-align:middle;text-align:center">Diminta</th>
        <th style="vertical-align:middle;text-align:center">Dikeluarkan</th>
        <th style="vertical-align:middle;text-align:center">Aktual</th>
        <th style="vertical-align:middle;text-align:center">Kalibrasi</th>
    </thead>
        <tbody>
        </tbody>
</table>
</div>
</div></div></div></div></section>
  
<script>
$(document).ready(function(){     

    var table_list = $('#table_list').DataTable({
        'aLengthMenu': [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
        'iDisplayLength': -1,
        "orderable": false,
        //"info": false,
        //"sort": false,
        "lengthChange": true,
        "searching": true,
		//page: false, 
		fixedColumns: true, fixedColumns: {left: 3 },	
        //processing: true,			
        //'serverSide': true,
		'serverMethod': 'post',
        'ajax': {
            'url':'table/table-k-list-hp.php',
            'data': function(data){
                data.region = $('#code_region').val();
                data.no_io = $('#no_io').val();
                data.mulai = $('#mulai').val();
                data.sampai = $('#sampai').val();
            }
        },			
        'columns': [
            { data: 'no', "orderable": false, "visible": true },
            { data: 'tgl_input', "className": 'text-nowrap', "orderable": false, "visible": true },
            { data: 'no_io', "className": 'text-nowrap', "orderable": false, "visible": true },
            { data: 'traksi', "orderable": false, "visible": true },
            // { data: 'no_bon', "orderable": false, "visible": true },
            { data: 'estate', "orderable": false, "visible": true },
            { data: 'spbu', "className": 'text-nowrap', "orderable": false, "visible": true },
            { data: 'pengisian_ke', "orderable": false, "visible": true },
            { data: 'nik', "orderable": false, "visible": true },
            { data: 'driver', "className": 'text-nowrap', "orderable": false, "visible": true },
            { data: 'hm_awal', "orderable": false, "visible": true },
            { data: 'hm_ahir', "orderable": false, "visible": true },
            { data: 'total_hm', "orderable": false, "visible": true },            
            { data: 'fuel_manual', "orderable": false, "visible": true },
            { data: 'fuel_aktual', "orderable": false, "visible": true },
            { data: 'rasio_aktual', "orderable": false, "visible": true },
            { data: 'rasio_kalibrasi', "orderable": false, "visible": true },
            { data: 'terakhir_kalibrasi', "className": 'text-nowrap', "orderable": false, "visible": true }
		],
		columnDefs: [   { className: "dt-right", targets: [ 9, 10, 11, 12, 13, 14, 15 ] },
                        { className: "dt-center", targets: [ 0, 1, 2, 3, 4, 5, 6, 7, 16 ] }
                    ],
		rowCallback: function ( row, data ) {
			for(i = 0; i <= 16; i++){
					$('td:eq('+i+')', row).css('font-size','10px');
			}
        },
    });  
    
	$("#code_region").change(function(){
        $.ajax({
			type : 'get',
			url : 'proses/cari-noio-nopass.php',
			data : 'id_region=' + $("#code_region").val() ,
			success : function(data){ 
        $('#no_io').html(data); 
        table_list.ajax.reload();
      } 
		}); 
	}); 
    $("#no_io, #mulai, #sampai").change(function(){
        table_list.ajax.reload();
	}); 
	// $("#kalkulasi").click(function(){
    //     table_list.ajax.reload();
	// });        
});    
</script>  
