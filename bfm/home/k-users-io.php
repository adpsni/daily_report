<?php  include 'home.php';
require_once 'delete-row-google-sheet/vendor/autoload.php';
$client = new Google\Client();
        $client->setApplicationName ('Google Sheets API PHP Quickstart');
        $client->setScopes(Google_Service_Sheets::SPREADSHEETS);
        $client->setAuthConfig('delete-row-google-sheet/credentials.json');
        $client->setAccessType('offline');
        $client->setPrompt('select_account consent');
        $service = new Google_Service_Sheets($client);
        $spreadsheetId ='1GQRkGViA8n2AEcEiPH4Qcbhr9UqtcCfG-KvyrVxcIPQ';

$range = 'Users!A2:J';
$response = $service->spreadsheets_values->get($spreadsheetId, $range);
$data_users = $response->getValues();
$akhir = count($data_users)+1;

$list_range_Code_IO = 'Code_IO!A2:D';
$response2 = $service->spreadsheets_values->get($spreadsheetId, $list_range_Code_IO);
$list_Code_IO = $response2->getValues();
$akhir_populasi = count($list_Code_IO)+1;
//=====================================================================
if(substr($role,3,1)=='T'){$region=$regionku;}else{
if(isset($_GET['region'])==''){$region = '';}else{$region = $_GET['region'];} }
if($region=='REG1'){$region='Mentaya';}
elseif($region=='REG2'){$region='Pundu';}
elseif($region=='REG3'){$region='Kotawaringin';}
elseif($region=='REG4A'){$region='Kendawangan';}
elseif($region=='REG4B'){$region='Sei Rasau';}
elseif($region=='REG5'){$region='Nanga Tayap';}
elseif($region=='REG6'){$region='Rokan Hulu';}
elseif($region=='REG7'){$region='Sei Melayu';}
		?>
<link rel="stylesheet" href="../style/include/select2/css/select2.min.css">
<link rel="stylesheet" href="../style/include/select2-bootstrap4-theme/select2-bootstrap4.min.css"> 
<script src="../style/include/select2/js/select2.full.min.js"></script>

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

<main id="main" class="main">
<div class="pagetitle">
<h1>Master User & IO App Sheet <?php echo $traksiku ?></h1></div>

<div class="row"><div class="col-lg-12">
<!-- Browser Default Validation -->
            <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >     
                <div class="col-md-2">
                <div class="input-group">
                    <span class="input-group-text">Region</span>
                    <select name="region" id="region" class="form-select" >
                    <option value="<?php echo ucfirst($region); ?>"  selected><?php echo ucfirst($region); ?></option>
                    <?php 
					if(substr($role,3,1)<>'T'){
					$query = mysqli_query($conn_carlog,"SELECT * FROM db_traksi group by region "); 
                    while ($r = mysqli_fetch_array($query)){ 
                    echo '<option value="'.ucfirst($r['region']).'" >'.ucfirst($r['region']).'</option>'; } } ?>
                    </select>   
                </div>
                </div>

                <div class="col-md-2">
					<button type="submit" class="btn btn-primary">Kalkulasi</button>
                </div>   
				<?php if($region>''){ ?>
                <div class="col-md-2">
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#MyInsert" data-rgn2="<?php echo $region ?>">USER DRIVER/OPERATOR</button>
                </div>  
                <div class="col-md-2">
                <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#MyPopulasi" data-rgn2="<?php echo $region ?>">POPULASI UNIT</button>
                </div>                   
                <?php } ?>
                                
            </form>
</div></div>   
<br>
<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<div class="table-responsive">        
<table id="example" class="table-hover table-bordered" width="100%">                                                                
<thead class="bg-success">
<tr class="text-white bg-success" style="border: 1px solid black">
<th class="text-white bg-success" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" >No</th>
<th style="vertical-align:middle;text-align:center" >USER</th>
<th style="vertical-align:middle;text-align:center" >PASS</th>
<th style="vertical-align:middle;text-align:center" >NAMA</th>
<th style="vertical-align:middle;text-align:center" >NIK</th>
<th style="vertical-align:middle;text-align:center" >ROLE</th>
<th style="vertical-align:middle;text-align:center" >REGION</th>
<th style="vertical-align:middle;text-align:center" >NO IO</th>
<th style="vertical-align:middle;text-align:center" >NO HP</th>
<th style="vertical-align:middle;text-align:center" >ESTATE</th>
<th style="vertical-align:middle;text-align:center" >TRAKSI</th>
<th style="vertical-align:middle;text-align:center" >EDIT</th>
<th style="vertical-align:middle;text-align:center" >DELETE</th>
</tr>
</thead>
<?php

if(isset($_GET['region'])){
$i=$g=0;	//$ff=array();
foreach ($data_users as $row){ $g++;//foreach ($newArray as $value){ 
if($row[5]==$region and $row[4]=='Driver'){
//$ff = array_push($ff,array($row[0]));	
$i++;		
?>
<tr style="border: 1px solid black">
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center"><?php echo $i?></td>
<td class="td" style="vertical-align:middle;text-align:left"><?php echo $row[0] ?></td>
<td class="td" style="vertical-align:middle;text-align:center"><?php echo $row[1] ?></td>
<td class="td" style="vertical-align:middle;text-align:left"><?php echo $row[2] ?></td>
<td class="td" style="vertical-align:middle;text-align:center"><?php echo $row[3] ?></td>
<td class="td" style="vertical-align:middle;text-align:left"><?php echo $row[4] ?></td>
<td class="td" style="vertical-align:middle;text-align:left"><?php echo $row[5] ?></td>
<td class="td" style="vertical-align:middle;text-align:center"><?php echo $row[6] ?></td>
<td class="td" style="vertical-align:middle;text-align:center"><?php echo $row[7] ?></td>
<td class="td" style="vertical-align:middle;text-align:center"><?php echo $row[8] ?></td>
<td class="td" style="vertical-align:middle;text-align:center"><?php echo $row[9] ?></td>
<td class="td" style="vertical-align:middle;text-align:center;cursor:pointer;background:#ECFFD9" 
data-rws="<?php echo $g+1 ?>"
data-uid="<?php echo $row[0]//USER ?>"
data-pas="<?php echo $row[1]//PASS ?>" 
data-dis="<?php echo $row[2]//DRIVER ?>" 
data-nik="<?php echo $row[3]//NIK ?>"
data-rol="<?php echo $row[4]//ROLE ?>"
data-rgn="<?php echo $row[5]//REGION ?>"
data-noi="<?php echo $row[6]//NOIO ?>"
data-nhp="<?php echo $row[7]//NOHP ?>"
data-est="<?php echo $row[8]//ESTATE ?>"
data-trs="<?php echo $row[9]//TRAKSI ?>" 
data-bs-toggle="modal" href="#MyUpdate" >Edit</td>
<td class="td" style="vertical-align:middle;text-align:center">
<a href="javascript:void()" class="btn btn-danger" onclick="hapus('<?php echo $row[0] ?>','<?php echo $akhir ?>')" >Delete</a></td>
</tr>
<?php } 
} } ?>
</table>
</div>
</div></div></div></div></section>


<div class="modal fade" id="MyUpdate" tabindex="-1" role="dialog">
<div class="modal-dialog modal-lg">
<div class="modal-content">
    <div class="modal-header">
    <h4 class="modal-title" >EDIT PENANGGUNGJAWAB UNIT</h4>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">x</span></button>
    </div>
<div class="modal-body">
<form class="form-horizontal az-form" id="submit_form" action="delete-row-google-sheet/update_app_users.php" data-toggle="validator" method="GET">
<section class="section">
<div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-body">

<div class="form-group">
<div class="row form-group">
<div class="col col-md-3">
<div class="form-floating">
<input type="text" name="PASS" id="PASS" class="form-control angka" readonly/>
<label for="floating">PASS</label>
</div></div>
<div class="col col-md-4">
<div class="form-floating">
<input type="text" name="USERID" id="USERID" class="form-control" readonly/>
<label for="floating">USER NAME</label>
</div></div>
<div class="col col-md-3">
<div class="form-floating">
<input type="text" class="form-control" name="ROLE" id="ROLE" readonly>
<label for="floating">ROLE</label>
</div></div>
<div class="col col-md-2">
<div class="form-floating">
<input type="text" class="form-control" name="RW" id="RW" readonly>
<label for="floating">ROW ID</label>
</div></div></div></div>

<div class="form-group">
<div class="row form-group">
<div class="col col-md-3">
<div class="form-floating">
<input type="text" class="form-control angka" id="NIK" name="NIK" maxlength="9" readonly/>
<label for="floating">NIK</label>
</div></div>
<div class="col col-md-9">
<div class="form-floating">
<input type="text" name="DISPLAYNAME" id="DISPLAYNAME" class="form-control" required/>
<label for="floating">DISPLAYNAME</label>
</div></div></div></div>

<div class="form-group">
<div class="row form-group">
<div class="col col-md-3">
<div class="form-floating">
<select class="form-select" name="REGION" id="REGION" required>
<?php $query = mysqli_query($conn_carlog,"SELECT * FROM db_traksi group by region "); 
while ($r = mysqli_fetch_array($query)){ 
echo '<option value="'.$r['region'].'" >'.$r['region'].'</option>'; } ?>
</select>
<label for="floating">REGION</label>
</div></div>
<div class="col-md-4">
    <div class="input-group-prepend">
    <span class="input-group-text">TRAKSI</span>
<select class="form-control select2bs4" name="TRAKSI" id="TRAKSI" style="width:300px" required>
</select>
</div></div>
<div class="col-md-4">
    <div class="input-group-prepend">
    <span class="input-group-text">ESTATE</span>
<select class="form-control select2bs4" name="ESTATE" id="ESTATE" style="width:300px" required>
</select>
</div></div></div></div>

<div class="form-group">
<div class="row form-group">
<div class="col-md-4">
    <div class="input-group-prepend">
    <span class="input-group-text">IO</span>
<select class="form-control select2bs4" name="KODE_IO" id="KODE_IO" style="width:400px" >
</select>
</div></div> 
<div class="col col-md-3">
<div class="form-floating">
<input type='text' class="form-control angka" id="KAPASITAS" name="KAPASITAS" required/>
<label for="floating">Kap. Angkut (Kg)</label>
</div></div>
<div class="col col-md-4">
<div class="form-floating">
<input type='text' class="form-control angka" id="NO_HP" name="NO_HP" maxlength="13" required/>
<label for="floating">NO HP [+62]</label>
</div></div></div></div>

<div class="modal-footer">
</div>

<div class="form-group" align="right">
<div class="col-sm-12">
<button type="submit" name="update" id="update" class="btn crud-submit btn-success">EDIT DATA</button>
</div></div>

</div></div></div></div></section>
</form>

</div>
</div></div></div>



<div class="modal fade" id="MyInsert" tabindex="-1" role="dialog">
<div class="modal-dialog modal-lg">
<div class="modal-content">
    <div class="modal-header">
    <h4 class="modal-title" >TAMBAH PENANGGUNGJAWAB UNIT</h4>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">x</span></button>
    </div>
<div class="modal-body">
<form class="form-horizontal az-form" id="submit_form" action="delete-row-google-sheet/insert_app_users.php" data-toggle="validator" method="GET">
<section class="section">
<div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-body">

<div class="form-group">
<div class="row form-group">
<div class="col col-md-3">
<div class="form-floating">
<input type="text" class="form-control angka" name="PASS2" id="PASS2" readonly/>
<label for="floating">PASS</label>
</div></div>
<div class="col col-md-4">
<div class="form-floating">
<input type="text" class="form-control"  name="USERID2" id="USERID2"required/>
<label for="floating">USER NAME</label>
</div></div>
<div class="col col-md-3">
<div class="form-floating">
<select class="form-select" name="ROLE2" id="ROLE2" required/>
<option value="Driver" selected>Driver</option>
<option value="Verifikator" disabled>Verifikator</option>
<option value="Admin" disabled>Admin</option>
</select>
<label for="floating">ROLE</label>
</div></div>
<div class="col col-md-2">
<div class="form-floating">
<input type="text" class="form-control"  name="RW2" id="RW2" value="<?php echo $akhir+1 ?>" readonly/>
<label for="floating">ROWID</label>
</div></div></div></div>

<div class="form-group">
<div class="row form-group">
<div class="col col-md-3">
<div class="form-floating">
<input type="text" class="form-control angka" id="NIK2" name="NIK2" maxlength="9" onFocus="startCalc();" onBlur="stopCalc();" onchange="stopCalc();" required/>
<label for="floating">NIK</label>
</div></div>
<div class="col col-md-9">
<div class="form-floating">
<input type="text" class="form-control" name="DISPLAYNAME2" id="DISPLAYNAME2" required/>
<label for="floating">DISPLAYNAME</label>
</div></div></div></div>

<div class="form-group">
<div class="row form-group">
<div class="col col-md-3">
<div class="form-floating">
<input type="text" class="form-control" name="REGION2" id="REGION2" readonly/>
<label for="floating">REGION</label>
</div></div>

<div class="col-md-4">
    <div class="input-group-prepend">
    <span class="input-group-text">TRAKSI</span>
    <select class="form-control select2bs2" name="TRAKSI2" id="TRAKSI2" style="width:300px" required>
    <?php $query = mysqli_query($conn_carlog,"SELECT * FROM db_traksi where region='$region' group by traksi "); 
    while ($r = mysqli_fetch_array($query)){ 
    echo '<option value="'.$r['traksi'].'" >'.$r['traksi'].'</option>'; } ?>                             
    </select>
    </div>
</div>

<div class="col-md-4">
    <div class="input-group-prepend">
    <span class="input-group-text">ESTATE</span>
    <select class="form-control select2bs2" name="ESTATE2" id="ESTATE2" style="width:300px" required>                            
    </select>
    </div>
</div>

</div></div>

<div class="form-group">
<div class="row form-group">

<div class="col-md-4">
<div class="input-group-prepend">
    <span class="input-group-text">IO</span>
    <select class="form-control select2bs2" name="KODE_IO2" id="KODE_IO2" style="width:400px" required>
    <?php 
    //foreach($list_Code_IO as $row){ if($row[3]==$traksi){  
    //echo '<option value="'.$row[0].'" >'.$row[0].'</option>'; } } ?>
    </select>
</div></div>    
<div class="col col-md-3">
<div class="form-floating">
<input type='text' class="form-control angka" id="KAPASITAS2" name="KAPASITAS2" required/>
<label for="floating">Kap. Angkut (Kg)</label>
</div></div>

<div class="col col-md-4">
<div class="form-floating">
<input type='text' class="form-control angka" id="NO_HP2" name="NO_HP2" maxlength="13" required/>
<label for="floating">NO HP [+62]</label>
</div></div></div></div>

<div class="modal-footer">
</div>

<div class="form-group" align="right">
<div class="col-sm-12">
<button type="submit" name="insert" id="insert" class="btn crud-submit btn-success">TAMBAH DATA</button>
</div></div>

</div></div></div></div></section>
</form>

</div>
</div></div></div>



<div class="modal fade" id="MyPopulasi" tabindex="-1" role="dialog">
<div class="modal-dialog modal-lg">
<div class="modal-content">
    <div class="modal-header">
    <h4 class="modal-title" >TAMBAH POPULASI UNIT</h4>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">x</span></button>
    </div>
<div class="modal-body">
<form class="form-horizontal az-form" id="submit_form" action="delete-row-google-sheet/insert_app_users_populasi.php" data-toggle="validator" method="GET">
<section class="section">
<div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-body">

<div class="form-group">
<div class="row form-group">
<div class="col col-md-3">
<div class="form-floating">
<input type="text" class="form-control" name="REGION3" id="REGION3" readonly/>
<label for="floating">REGION</label>
</div></div>
<div class="col col-md-3">
<div class="form-floating">
<select class="form-select" name="TRAKSI3" id="TRAKSI3" required>
<?php $query = mysqli_query($conn_carlog,"SELECT * FROM db_traksi where region='$region' group by traksi "); 
while ($r = mysqli_fetch_array($query)){ 
echo '<option value="'.$r['traksi'].'" >'.$r['traksi'].'</option>'; } ?>
</select>
<label for="floating">TRAKSI</label>
</div></div>
<div class="col col-md-3">
<div class="form-floating">
<input type="text" class="form-control" name="KODE_IO3" id="KODE_IO3" maxlength="10" required/>
<label for="floating">KODE IO</label>
</div></div>
<div class="col col-md-3">
<div class="form-floating">
<input type="text" class="form-control"  name="RW3" id="RW3" value="<?php echo $akhir_populasi+1 ?>" readonly/>
<label for="floating">ROWID</label>
</div></div></div></div>

<div class="form-group">
<div class="row form-group">
<div class="col col-md-3">
<div class="form-floating">
<input type="text" class="form-control angka" id="NIK3" name="NIK3" maxlength="9" required/>
<label for="floating">NIK</label>
</div></div>
<div class="col col-md-9">
<div class="form-floating">
<input type="text" class="form-control" name="DISPLAYNAME3" id="DISPLAYNAME3" required/>
<label for="floating">DISPLAYNAME</label>
</div></div></div></div>

<div class="modal-footer">
</div>

<div class="form-group" align="right">
<div class="col-sm-12">
<button type="submit" name="populasi" id="populasi" class="btn crud-submit btn-success">TAMBAH POPULASI</button>
</div></div>

</div></div></div></div></section>
</form>

</div>
</div></div></div>


<script type="text/javascript">	
$(function () {
    $('.select2bs4').select2({ theme: 'bootstrap4', dropdownParent: $('#MyUpdate') })
    $('.select2bs2').select2({ theme: 'bootstrap4', dropdownParent: $('#MyInsert') })
}); 

function startCalc(){interval=setInterval("calc()",1)};
	function calc(){	
		document.getElementById('PASS2').value = document.getElementById('NIK2').value;			
	};
function stopCalc(){clearInterval(interval)};	
</script>
<script type="text/javascript">	
window.onload = function(){									
};


function hapus(id,rw){  
		var checkstr =  confirm('Hapus : ' + id + ' | Row : ' + rw );
		if(checkstr == true){	
		//window.location = 'delete-row-google-sheet/delete_app_users_non_aktif.php?userid=' + id;
			$.ajax({
				type : 'get',
				url : 'delete-row-google-sheet/delete_app_users_non_aktif.php',
				data : 'userid=' + id + 'userrow=' + rw ,
				success : function(data){ 
				alert('User ID : ' + id + ' berhasil dihapus...');
				location.reload(); 
				}
			});
		}else{ return false; }
};

$(document).ready(function () {
/*   $("#KODE_IO2").select2({
    dropdownParent: $("#KODE_IO2").parent()
  }); */

$("#KODE_IO3, #DISPLAYNAME2").on({
keydown: function(e) { if (e.which === 39) return false; }, //code di excel spasi (32)
  keyup: function(){ this.value = this.value.toUpperCase(); } //huruf besar
});
$("#USERID2").on({
keydown: function(e) { if (e.which === 39) return false; }, //code di excel spasi (32)
  keyup: function(){ this.value = this.value.toLowerCase(); } //huruf besar
});

	$('#MyUpdate').on('show.bs.modal',function(e){
		$("#RW").val( $(e.relatedTarget).data('rws') );
		$("#USERID").val( $(e.relatedTarget).data('uid') );
		$("#PASS").val( $(e.relatedTarget).data('pas') );
		$("#ROLE").val( $(e.relatedTarget).data('rol') );
		$("#NIK").val( $(e.relatedTarget).data('nik') );
		$("#DISPLAYNAME").val( $(e.relatedTarget).data('dis') );
		$("#REGION").val( $(e.relatedTarget).data('rgn') );
		$("#NO_HP").val( $(e.relatedTarget).data('nhp') );

		$.ajax({
				type : 'get',
				url : 'proses/region-traksi.php',
				data : 'region=' + $('#REGION').val() + '&traksi=' + $(e.relatedTarget).data('trs'),
				success : function(data){ $('#TRAKSI').html(data); }
			});				

			$.ajax({
				type : 'get',
				url : 'proses/traksi-estate.php',
				data : 'traksi=' + $(e.relatedTarget).data('trs') + '&estate=' + $(e.relatedTarget).data('est'),
				success : function(data){ $('#ESTATE').html(data); }
			});	

			$.ajax({
				type : 'get',
				url : 'proses/estate-noio.php',
				data : 'traksi=' + $(e.relatedTarget).data('trs') + '&estate=' + $(e.relatedTarget).data('est') + '&noio=' + $(e.relatedTarget).data('noi'),
				success : function(data){ $('#KODE_IO').html(data); }
			});	

			/* $.ajax({
				type : 'get',
				url : 'proses/region-traksi.php',
				data : 'region=' + $(e.relatedTarget).data('rgn') + '&traksi=' + $(e.relatedTarget).data('trs') ,
				success : function(data){ $('#TRAKSI').html(data); }
			});	 */							
	}); 

	$('#MyInsert').on('show.bs.modal',function(e){
		$("#REGION2").val( $(e.relatedTarget).data('rgn2') );

        $.ajax({
				type : 'get',
				url : 'proses/region-traksi.php',
				data : 'region=' + $('#REGION2').val() ,
				success : function(data){ $('#TRAKSI2').html(data); }
			});				

			$.ajax({
				type : 'get',
				url : 'proses/traksi-estate.php',
				data : 'traksi=' + $('#TRAKSI2').val() ,
				success : function(data){ $('#ESTATE2').html(data); }
			});	
	}); 
	$('#MyPopulasi').on('show.bs.modal',function(e){
		$("#REGION3").val( $(e.relatedTarget).data('rgn2') );
	}); 

	$("#REGION").change(function(){
			$.ajax({
				type : 'get',
				url : 'proses/region-traksi.php',
				data : 'region=' + $('#REGION').val() ,
				success : function(data){ $('#TRAKSI').html(data); }
			});				
	});

	$("#TRAKSI").change(function(){
			$.ajax({
				type : 'get',
				url : 'proses/traksi-estate.php',
				data : 'traksi=' + $('#TRAKSI').val() ,
				success : function(data){ $('#ESTATE').html(data); }
			});					
	});

	$("#ESTATE").change(function(){
			$.ajax({
				type : 'get',
				url : 'proses/estate-noio.php',
				data : 'estate=' + $('#ESTATE').val() + '&traksi=' + $('#TRAKSI').val() ,
				success : function(data){ $('#KODE_IO').html(data); }
			});						
	});

	$("#REGION2").change(function(){
			$.ajax({
				type : 'get',
				url : 'proses/region-traksi.php',
				data : 'region=' + $('#REGION2').val() ,
				success : function(data){ $('#TRAKSI2').html(data); }
			});				
	});

	$("#TRAKSI2").change(function(){
			$.ajax({
				type : 'get',
				url : 'proses/traksi-estate.php',
				data : 'traksi=' + $('#TRAKSI2').val() ,
				success : function(data){ $('#ESTATE2').html(data); }
			});					
	});

	$("#ESTATE2").change(function(){
			$.ajax({
				type : 'get',
				url : 'proses/estate-noio.php',
				data : 'estate=' + $('#ESTATE2').val() + '&traksi=' + $('#TRAKSI2').val() ,
				success : function(data){ $('#KODE_IO2').html(data); }
			});						
	});			

    var t5 = $('#example').DataTable({ "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]], "iDisplayLength": 50, 
    columnDefs: [ { searchable: false, orderable: false, targets: [0], }, ] }); 
    t5.on('order.dt search.dt', function () { let i = 1;
    t5.cells(null, 0, { search: 'applied', order: 'applied' }).every(function (cell) { this.data(i++); });
    }).draw();	
	
});
</script>  