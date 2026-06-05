<?php
include "home.php";
//include "buat_barcode.php";
include 'include.php';
date_default_timezone_set('Asia/Jakarta');
function NewGuid() {
	$sid = strtoupper(md5(uniqid(rand(),true)));
	$guidText = substr($sid,0,9);
	return $guidText; 
}
	$Guid = 'B'.strtoupper(NewGuid());
	$tanggal = gmdate("Y-m-d", time() + 60 * 60 * 7);

	function hari_ini(){
		$hari = date ("D");
		switch($hari){
			case 'Sun': $hari_ini = "Minggu"; break;
			case 'Mon': $hari_ini = "Senin"; break;
			case 'Tue': $hari_ini = "Selasa"; break;
			case 'Wed': $hari_ini = "Rabu"; break;
			case 'Thu': $hari_ini = "Kamis"; break;
			case 'Fri': $hari_ini = "Jumat"; break;
			case 'Sat': $hari_ini = "Sabtu"; break;
			default: $hari_ini = "Tidak di ketahui"; break;
		}
		return $hari_ini;
	}

?>         
	
<main id="main" class="main">
<div class="pagetitle">
<h1>TRANSAKSI PENJUALAN</h1></div>

<section class="section">
	<div class="row">
		<div class="col-lg-5">
			<div class="card">
				<div class="card-body">
                    <div class="form-group row">
						<label class="control-label col-md-4 col-sm-4 col-xs-4">Id Transaksi</label>
						<div class="col-md-8 col-sm-8 col-xs-8">
							<input type="text" name="ID_Transaksi" id="ID_Transaksi" value="<?php //echo $Guid ?>" class="form-control" style="text-align:left" readonly/>
						</div>
					</div>                    
                    <div class="form-group row">
						<label class="control-label col-md-4 col-sm-4 col-xs-4">Tgl Transaksi</label>
						<div class="col-md-4 col-sm-4 col-xs-4">
							<input type="text" name="Tgl_Transaksi" id="Tgl_Transaksi" class="form-select" style="text-align:center" 
							value="<?php echo date('d-m-Y', time()) ?>" maxlength="10" required/>
							<span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
						</div>
						<div class="col-md-4 col-sm-4 col-xs-4">
							<input type="hidden" name="Hari1" id="Hari1" class="form-control" style="text-align:center" 
							value="" readonly/>
							<span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
						</div>
					</div>	

					<div class="form-group row">
						<label class="control-label col-md-4 col-sm-4 col-xs-4">Komoditas</label>
						<div class="col-md-4 col-sm-4 col-xs-4">
                            <select class="form-control select2bs4" name="Komoditas" id="Komoditas" style="width:100%" required>
							<?php
							$q3 = mysqli_query($conn, "SELECT * from mst_product ");
							while ($r = mysqli_fetch_assoc($q3)) { 
							echo '<option value="'.$r['product'].'" >'.$r['product'].'</option>';
							} ?>
							</select>
						</div>                      
					</div>	

					<div class="form-group row">
						<label class="control-label col-md-4 col-sm-4 col-xs-4">Plant</label>
						<div class="col-md-4 col-sm-4 col-xs-4">
                            <select class="form-control select2bs4" name="Plant" id="Plant" style="width:100%" required>
							</select>
						</div>                        
					</div>	

					<div class="form-group row">
						<label class="control-label col-md-4 col-sm-4 col-xs-4">Buyer</label>
						<div class="col-md-4 col-sm-4 col-xs-4">
                            <select class="form-control select2bs4" name="Buyer" id="Buyer" style="width:100%" required>
							</select>
							<input type="hidden" name="No_Kontrak" id="No_Kontrak" class="form-control" style="text-align:center" readonly/>
						</div>                        
					</div>	

												
					<div class="form-group row">
						<label class="control-label col-md-4 col-sm-4 col-xs-4">Nomor SIPB</label>
						<div class="col-md-8 col-sm-8 col-xs-8">					
                        	<select class="form-control select2bs4" name="No_SIPB" id="No_SIPB" style="width:100%" required>
							</select>
						</div>
					</div>						

					<div class="form-group row">
						<label class="control-label col-md-4 col-sm-4 col-xs-4">Qty SIPB</label>
						<div class="col-md-4 col-sm-4 col-xs-4">
                        	<input type="text" name="Qty_SIPB" id="Qty_SIPB" class="form-control" style="text-align:right" readonly/>
                        	<input type="hidden" name="ID_SIPB" id="ID_SIPB" class="form-control" style="text-align:center" readonly/>
						</div> 												                       
					</div>
					<div class="form-group row">
						<label class="control-label col-md-4 col-sm-4 col-xs-4">Qty Aktual</label>
						<div class="col-md-4 col-sm-4 col-xs-4">					
                        	<input type="text" name="Qty_Aktual" id="Qty_Aktual" class="form-control currency" style="text-align:right" required/>
						</div>
					</div>	
					<div class="form-group row">
						<label class="control-label col-md-4 col-sm-4 col-xs-4">Sisa SIPB</label>
						<div class="col-md-4 col-sm-4 col-xs-4">
                        	<input type="text" name="Qty_Sisa_SIPB" id="Qty_Sisa_SIPB" class="form-control" style="text-align:right" readonly/>
							<input type="hidden" name="Qty_Sisa_SIPB_Asli" id="Qty_Sisa_SIPB_Asli" class="form-control" style="text-align:right" readonly/>
						</div>                        
					</div>
					<hr>	
					<div class="form-group" align="right">
						<div class="col-md-12 col-sm-12 col-xs-12">
							<button type="button" id="Simpan" class="btn crud-submit btn-success">Simpan</button>							
						</div>
					</div>																			
				</div>		

			</div>
		</div>

		<div class="col-lg-7">
			<div class="card">
				<div class="card-body">															
					<div class="table-responsive">			
                    <table id="table_list" class="table-hover table-bordered" width="100%" style="font-size:12px">
                        <thead class="text-uppercase bg-primary">
                            <tr class="text-white">
                            	<th class="text-uppercase bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">ID</th>	
								<th class="text-uppercase bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Tgl Transaksi</th>    
								<th style="vertical-align:middle;text-align:center" rowspan="2">Komoditas</th>
                                <th style="vertical-align:middle;text-align:center" rowspan="2">Plant</th>
                                <th style="vertical-align:middle;text-align:center" rowspan="2">Buyer</th>
								<th style="vertical-align:middle;text-align:center" colspan="3">Kontrak</th>
								<th style="vertical-align:middle;text-align:center" colspan="3">SIPB</th>
								<tr class="text-white">
								<th style="vertical-align:middle;text-align:center">Nomor</th>
                                <th style="vertical-align:middle;text-align:center">Harga</th>
								<th style="vertical-align:middle;text-align:center">Qy</th>
                                
                                <th style="vertical-align:middle;text-align:center">Nomor</th>
                                <th style="vertical-align:middle;text-align:center">Qty</th>
								<th style="vertical-align:middle;text-align:center">Aktual</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
					</div>						
					<br>
				</div>
			</div>
		</div>
	</div>

</section>

<script type="text/javascript">
//========================	
window.onload = function(){
	plant(); 
    buyer();
	no_sipb();
    get_id_transaksi();
    table_list.ajax.reload();
}
function plant(){
	$.ajax({
		url : 'get/option-plant.php',
		type: "get",
		data : 'Plant=' + $('#Plant').val(),
		success: function(data){
			$('#Plant').html(data);
			table_list.ajax.reload();
		}          
	});    
}
function buyer(){
	$.ajax({
		url : 'get/option-buyer.php',
		type: "get",
		data : 'Buyer=' + $('#Buyer').val(),
		success: function(data){
			$('#Buyer').html(data);
			table_list.ajax.reload();
		}          
	});    
}
function no_sipb(){
	$.ajax({
        url : 'get/option-no-sipb.php',
        type: "get",
        data : 'Buyer=' + $('#Buyer').val() + '&Plant=' + $('#Plant').val() + '&Komoditas=' + $('#Komoditas').val(),
        success: function(data){
            $('#No_SIPB').html(data); 
			table_list.ajax.reload();               
        }          
    });	
}
function get_id_transaksi(){
		event.preventDefault();
	    var chars = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXTZabcdefghiklmnopqrstuvwxyz";
	    var string_length = 9;
	    var randomstring = '';

	    for (var x=0;x<string_length;x++) {
	        var letterOrNumber = Math.floor(Math.random() * 2);
	        if (letterOrNumber == 0) {
	            var newNum = Math.floor(Math.random() * 9);
	            randomstring += newNum;
	        } else {
	            var rnum = Math.floor(Math.random() * chars.length);
	            randomstring += chars.substring(rnum,rnum+1);
	        }
	    }
		var noid = 'C' + randomstring;//.toUpperCase();
		$('#ID_Transaksi').val(noid);
}
$(document).ready(function(){
    $("#Simpan").click(function(){
		var Qty_Sisa_SIPB = $('#Qty_Sisa_SIPB').val().replace(".", "").replace(".", "");
		if($('#Komoditas').val()==''){
			$('#Komoditas').focus();
		}else if($('#Plant').val()==''){
			$('#Plant').focus();
		}else if($('#Buyer').val()==''){
			$('#Buyer').focus();			
		}else if($('#No_SIPB').val()==''){
			$('#No_SIPB').focus();
		}else if($('#Qty_Aktual').val()==''){
			$('#Qty_Aktual').focus();
		}else if(Qty_Sisa_SIPB < 0){
			$('#Qty_Sisa_Kontrak').focus();
		}else{		
			$.ajax({
				url : 'post/simpan-transaksi.php',
				type: "get",
				data : 	'ID_Transaksi=' + $('#ID_Transaksi').val() +
						'&Tgl_Transaksi=' + $('#Tgl_Transaksi').val() +
						'&No_Kontrak=' + $('#No_Kontrak').val() +
						'&No_SIPB=' + $('#No_SIPB').val() +
						'&ID_SIPB=' + $('#ID_SIPB').val() +
						'&Qty_SIPB=' + $('#Qty_SIPB').val() +
						'&Qty_Aktual=' + $('#Qty_Aktual').val() +
						'&Qty_Sisa_Kontrak=' + $('#Qty_Sisa_Kontrak').val(),
				success: function(data){
					$('#Qty_Sisa_SIPB_Asli').val($('#Qty_Sisa_SIPB').val());
					$('#Qty_Aktual').val('');
					if(Qty_Sisa_SIPB == 0 || Qty_Sisa_SIPB == ''){	
						$('#Qty_Aktual').attr('readonly', true);
					}else{
						$('#Qty_Aktual').attr('readonly', false);
					}								
					table_list.ajax.reload();
					get_id_transaksi();          
				}          
			});	
		}			
    });
	$("#Buyer, #Plant, #Komoditas").change(function(){
		no_sipb();
		table_list.ajax.reload();
    });
    $("#No_SIPB").change(function(){
		$.ajax({
			url : 'get/option-qty-sipb.php',
			type: "get",
			data : 'No_SIPB=' + $(this).val(),
			success: function(data){
				obj = JSON.parse(data);
				$.each(obj, function(index, item) {
					$('#No_Kontrak').val(item.No_Kontrak);
					$('#ID_SIPB').val(item.ID_SIPB);
					$('#Qty_SIPB').val(Rp(item.Qty_SIPB));
					$('#Qty_Sisa_SIPB').val(Rp(item.Qty_Sisa_SIPB));
					$('#Qty_Sisa_SIPB_Asli').val(Rp(item.Qty_Sisa_SIPB));
					if(item.Qty_Sisa_SIPB == 0 ||  item.Qty_Sisa_SIPB == ''){
						$('#Qty_Aktual').attr('readonly', true);
					}else{
						$('#Qty_Aktual').attr('readonly', false);
					}					
				});          
			}          
		});	
			table_list.ajax.reload();
    });	
    //=======================================
	//$.noConflict();
    var table_list = $('#table_list').DataTable({
		"orderable": false,
		"sort": false,
    	"lengthChange": false,
    	"searching": true, 	
		fixedColumns: true, fixedColumns: {left: 2 },		
        //'serverSide': true,
		'serverMethod': 'post',
        'ajax': {
            'url':'table/table-list-transaksi.php',
            'data': function(data){
                data.Plant = $('#Plant').val();
                data.Komoditas = $('#Komoditas').val();
                data.Buyer = $('#Buyer').val();
                data.No_SIPB = $('#No_SIPB').val();
            }
        },			
        'columns': [
            { data: 'ID_Transaksi', "className": 'text-center', "orderable": false, "visible": true },
			{ data: 'Tgl_Transaksi', "className": 'text-center', "orderable": false, "visible": true },
			{ data: 'Komoditas', "className": 'text-center', "orderable": false, "visible": true },
			{ data: 'Plant', "className": 'text-center', "orderable": false, "visible": true },
			{ data: 'Buyer', "className": 'text-center', "orderable": false, "visible": true },
			{ data: 'No_Kontrak', "className": 'text-center', "orderable": false, "visible": true },
			{ data: 'Harga_Exld', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'Qty_Kontrak', "className": 'text-center', "orderable": false, "visible": true },					
			{ data: 'No_SIPB', "className": 'text-center', "orderable": false, "visible": true },
			{ data: 'Qty_SIPB', "className": 'text-center', "orderable": false, "visible": true },
			{ data: 'Qty_Aktual', "className": 'text-center', "orderable": false, "visible": true }
		],
    });
    //=======================================  
	$('#Qty_Aktual').on('keyup', function(){
		var Qty_SIPB = $('#Qty_SIPB').val().replace(".", "").replace(".", "");
		var Qty_Sisa_SIPB = $('#Qty_Sisa_SIPB_Asli').val().replace(".", "").replace(".", "");
    	var input = $(this).val().replace(".", "").replace(".", "");
		if(input == '' || input == '0'){
			$('#Qty_Sisa_SIPB').val(Rp(Number(Qty_SIPB)-Number(Qty_Sisa_SIPB)));
		}else{
			$('#Qty_Sisa_SIPB').val(Rp(Number(Qty_Sisa_SIPB)-Number(input)));
		}
   	}); 
});	
</script>
