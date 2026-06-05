<?php include "home.php"; include 'include.php';

if(isset($_GET['code_region'])){
  $query = mysqli_query($conn_carlog,"SELECT * FROM db_unit where CODE_UNIT='".$_GET['code_region']."' ");
  while ($r = mysqli_fetch_array($query)){$region_user = ucfirst($r['DESCRIPTION']);}
  $region_name = $region;
  }else{ 
      if($regionku==''){
        $region_user = '-Pilih-';
        $region_name = '';
      }else{
        $region_user = $regionku;
        $region_name = $region;
      }     
  } 
if(isset($_GET['mulai'])==''){$mulai= date('d-m-Y', time());}else{$mulai=$_GET['mulai'];}
if(isset($_GET['sampai'])==''){$sampai=date('d-m-Y', time());}else{$sampai=$_GET['sampai'];} 
?>         

<main id="main" class="main">
<div class="pagetitle">
<h1>LAPORAN PERMINTAAN BBM HP</h1></div>

<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" > 
              <div class="col-md-3">
                <div class="input-group-prepend">
                    <span class="input-group-text">Region : </span>
                    <select name="code_region" id="code_region" class="form-control select2bs4" style="width: 100%;" required>
                    <option value="<?php echo $region_name ?>"  selected><?php echo $region_user ?></option>                    
                        <?php if($role2=='Super'){
                        $query = mysqli_query($conn_carlog,"SELECT * FROM db_unit where CODE_GROUP='REGION' ");//CODE_UNIT
                        while ($r = mysqli_fetch_array($query)){echo "<option value=".$r['CODE_UNIT']." >".ucfirst($r['DESCRIPTION'])."</option>"; } 
                        }
                        ?> 
                    </select>
                </div>
                </div>
                <div class="col-md-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text">IO : </span>
                      <select  id='noio' name='noio' class="form-control select2bs4" style="width: 100%;">
                        <option value=""  selected>-Pilih-</option>
                        <?php $query = mysqli_query($conn,"SELECT * FROM db_input_kalibrasi group by no_io order by gkp,kode,no_io ");
                        while ($r = mysqli_fetch_array($query)){
                        echo '<option value="'.$r['no_io'].'">'.$r['no_io'].'</option>'; } ?> 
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
                <div class="col-md-1">
                  <!-- <button type="button" id="kalkulasi" class="btn btn-primary">Tampilkan</button> -->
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
        <tr class="text-white bg-success" style="border: 1px solid black">
        <th class="text-white bg-success" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">No</th>
        <th class="text-white bg-success" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Tanggal</th>
        <th class="text-white bg-success" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Traksi</th>
        <th style="vertical-align:middle;text-align:center" rowspan="2">Nomor SPB</th>
        <th style="vertical-align:middle;text-align:center" rowspan="2">Alokasi<br>Unit</th>
        <th style="vertical-align:middle;text-align:center" rowspan="2">SPBU</th>
        <th style="vertical-align:middle;text-align:center" rowspan="2">Isi<br>Ke</th>
        <th style="vertical-align:middle;text-align:center" colspan="2">Driver</th>
        <th style="vertical-align:middle;text-align:center" colspan="3">HM/KM</th>
        <th style="vertical-align:middle;text-align:center" colspan="2">Kalibrasi</th>
        <th style="vertical-align:middle;text-align:center" colspan="2">Bon/SPBU<br>Liter</th>
        <th style="vertical-align:middle;text-align:center" rowspan="2">Rasio<br>Aktual</th>
        <tr class="text-white bg-success">
        <th style="vertical-align:middle;text-align:center">NIK</th>
        <th style="vertical-align:middle;text-align:center">Nama</th>
        <th style="vertical-align:middle;text-align:center">Awal</th>
        <th style="vertical-align:middle;text-align:center">Akhir</th>
        <th style="vertical-align:middle;text-align:center">Total</th>
        <th style="vertical-align:middle;text-align:center">Rasio</th>
        <th style="vertical-align:middle;text-align:center">Liter</th>
        <th style="vertical-align:middle;text-align:center">Manual</th>
        <th style="vertical-align:middle;text-align:center">SPBU</th>
    </thead>
        <tbody>
        </tbody>
</table>
</div>
</div></div></div></div></section>


<link rel="stylesheet" type="text/css" href="../style/crop/zoom.css">
<script src="../style/crop/zoom.js"></script>

<script>
$(document).ready(function(){     

    var table_list = $('#table_list').DataTable({
        'aLengthMenu': [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
        'iDisplayLength': 10,
        "orderable": false,
        "info": false,
        //"sort": false,
        "lengthChange": false,
        "searching": true,
		//page: false, 
		fixedColumns: true, fixedColumns: {left: 3 },	
        processing: true,			
        'serverSide': true,
		'serverMethod': 'post',
        'ajax': {
            'url':'table/table-k-list_hp.php',
            'data': function(data){
                data.region = $('#code_region').val();
                data.noio = $('#noio').val();
                data.mulai = $('#mulai').val();
                data.sampai = $('#sampai').val();
            }
        },			
        'columns': [
            { data: 'no', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'tgl_input', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'traksi', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'no_bon', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'estate', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'spbu', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'pengisian_ke', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'nik', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'driver', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'hm_awal', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'hm_ahir', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'total_hm', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'rasio_kalibrasi', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'fuel_kalibrasi', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'fuel_manual', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'fuel_aktual', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'rasio_aktual', "className": 'text-center', "orderable": false, "visible": true }
		],
    });  
  	
    
	$("#code_region").change(function(){
        $.ajax({
			type : 'get',
			url : 'proses/cari-noio.php',
			data : 'id_region=' + $("#code_region").val() ,
			success : function(data){ $('#noio').html(data); } 
		}); 
	}); 
    $("#noio").change(function(){
        table_list.ajax.reload();
	}); 
	// $("#kalkulasi").click(function(){
    //     table_list.ajax.reload();
	// });        
});    
</script>  
