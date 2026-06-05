<?php include 'home.php'; include 'include.php'; ?>    
<main id="main" class="main">
<div class="pagetitle">
<h1 style="color:blue">Master SIPB
    <!-- <button type="button" id="Tambah" class="btn btn-primary">Tambah SIPB</button>-->
    <button type="button" id="button-excel" class="btn btn-info">Excel</button> 
    <button class="btn btn-warning" type="button" id="loading_show" style="display:none" disabled>
    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
    Loading...</button>    
</h1></div>
         
<section class="section">
<div class="row">
<div class="col-lg-12">
<form class="form-horizontal" enctype="multipart/form-data">
    <div class="table-responsive">
    <table id="table_list" class="table-hover table-bordered" width="100%" style="font-size:12px">
        <thead class="text-uppercase bg-primary">
            <tr class="text-white">
                <th class="text-uppercase bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">No</th>                
                <th class="text-uppercase bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Plant</th>
                <th class="text-uppercase bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Komoditas</th>
                <th style="vertical-align:middle;text-align:center" rowspan="2">Buyer</th>
                <th style="vertical-align:middle;text-align:center" colspan="4">Tgl</th>
                <th style="vertical-align:middle;text-align:center" colspan="3">Kontrak</th>
                <th style="vertical-align:middle;text-align:center" colspan="2">SIPB</th>
                <tr class="text-white">
                <th style="vertical-align:middle;text-align:center">Transaksi</th>
                <th style="vertical-align:middle;text-align:center">Share</th>
                <th style="vertical-align:middle;text-align:center">Start</th>
                <th style="vertical-align:middle;text-align:center">Finish</th>
                <th style="vertical-align:middle;text-align:center">Nomor</th>
                <th style="vertical-align:middle;text-align:center">Harga Exld</th>
                <th style="vertical-align:middle;text-align:center">Qty</th>
                <th style="vertical-align:middle;text-align:center">Nomor</th>
                <th style="vertical-align:middle;text-align:center">Qty</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
    </div> 
</form>
</div></div></div></section>

<style>
.parent{cursor:pointer}
</style>
<script src="../style/html.to.excel.js"></script>
<script type="text/javascript"> 
//================
let button = document.querySelector("#button-excel");
button.addEventListener("click", (e) => {
	let table = document.querySelector("#table_list");
	TableToExcel.convert(table);
});
window.onload = function(){
	plant();
    table_list.ajax.reload();
}
function plant(){
	$.ajax({
		url : 'get/option-plant.php',
		type: "get",
		data : 'plant=' + $('#plant').val(),
		success: function(data){
			$('#plant').html(data);
		}          
	});    
}
$(document).ready(function(){   
    //$.noConflict();
    var table_list = $('#table_list').DataTable({
		"orderable": false,
		"sort": false,
    	"lengthChange": true,
    	"searching": true, 	
        fixedColumns: true, fixedColumns: {left: 2 },		
        //'serverSide': true,
		'serverMethod': 'post',
        'ajax': {
            'url':'table/table-sipb.php',
            'data': function(data){
                //data.plant = $('#plant').val();
                //alert(data.plant);
            }
        },			
        'columns': [
            { data: 'no', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'Plant', "className": 'text-center', "orderable": false, "visible": true },
			{ data: 'Komoditas', "className": 'text-center', "orderable": false, "visible": true },
			{ data: 'Buyer', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'Tgl_Transaksi', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'Tgl_Share', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'Tgl_Start', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'Tgl_Finish', "className": 'text-center', "orderable": false, "visible": true }, 
            { data: 'No_Kontrak', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'Harga_Exld', "className": 'text-center', "orderable": false, "visible": true },           
            { data: 'Qty_Kontrak', "className": 'text-center', "orderable": false, "visible": true },			
            { data: 'No_SIPB', "className": 'text-center', "orderable": false, "visible": true },
            { data: 'Qty_SIPB', "className": 'text-center', "orderable": false, "visible": true }
		],
    });

    $("#kalkulasi").click(function(){
        table_list.ajax.reload();
    });   				
	$("#plant").change(function(){
        plant();
        table_list.ajax.reload();
	});	      

});
</script>