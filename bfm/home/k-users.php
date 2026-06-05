<?php  
include 'home.php'; include 'include.php';
$conn_master = mysqli_connect('localhost', 'root', '', 'master_data');
if (mysqli_connect_errno()) {
    echo 'Gagal melakukan koneksi ke Database : ' . mysqli_connect_error();
}
$last_id = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM db_user_fuel "))+1;

$query_unit = mysqli_query($conn_master,"SELECT nama_unit FROM master_unit_usaha where kelompok in ('TRAKSI', 'ESTATE', 'MILL', 'METRO') ");
$query_spbu = mysqli_query($conn_master,"SELECT nama_unit FROM master_unit_usaha where kelompok in ('TRAKSI', 'ESTATE', 'MILL', 'METRO') ");
$query_traksi = mysqli_query($conn_master,"SELECT nama_unit FROM master_unit_usaha where kelompok in ('TRAKSI') ");
$result = mysqli_query($conn,"SELECT * FROM db_user_fuel order by id_region,id_area,traksi,estate ASC ");
?>

<main id="main" class="main">
<div class="pagetitle">
<h1>Master User
<?php echo $region.'|'.$regionku ?>
<button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#tambah_user" data-last_id="<?php echo $last_id ?>">Tambah</button>
    <!-- <span style=" margin-left:10px"></span><a class="btn btn-info" data-bs-toggle="modal" href="#tambah_user" >Tambah</a> -->
</h1>
</div>

<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<div class="table-responsive">        
<table id="example" class="table-hover table-bordered" width="100%">                                                                
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center"">No</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">User ID</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Password</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">User Name</th>
<th style="vertical-align:middle;text-align:center">Lokasi</th>
<th style="vertical-align:middle;text-align:center">Region</th>
<th style="vertical-align:middle;text-align:center">Area</th>
<th style="vertical-align:middle;text-align:center">Estate</th>
<th style="vertical-align:middle;text-align:center">Traksi</th>
<th style="vertical-align:middle;text-align:center">SPBU</th>
<th style="vertical-align:middle;text-align:center">Status</th>
<th style="vertical-align:middle;text-align:center">Aksi</th>
</tr>
</thead>
<?php
$i=1;
while($row = mysqli_fetch_array($result)) { 
            $f_id = $row["id"];
            $f_user = $row["username"];
			$f_nama= $row["nama"];
			$f_pass = $row["password"];
			$f_lokasi = $row["id_lokasi"];
			$f_region = $row["id_region"];
			$f_area = $row["id_area"];
			$f_traksi = $row["traksi"];
			$f_estate = $row["estate"];			
			$f_spbu = $row["spbu"];
            $f_status = $row["status"];		
?>
<tr style="border: 1px solid black">
<td class="td" style="position:sticky; left: 0; z-index: 2;vertical-align:middle;text-align:center"><?php echo $i ?></td>
<td class="td" style="vertical-align:middle;text-align:left"><?php echo $f_user ?></td>
<td class="td" style="vertical-align:middle;text-align:left"><?php echo $f_pass ?></td>
<td class="td" style="vertical-align:middle;text-align:left"><?php echo $f_nama ?></td>
<td class="td" style="vertical-align:middle;text-align:left"><?php echo $f_lokasi ?></td>
<td class="td" style="vertical-align:middle;text-align:left"><?php echo $f_region ?></td>
<td class="td" style="vertical-align:middle;text-align:left"><?php echo $f_area ?></td>
<td class="td" style="vertical-align:middle;text-align:center"><?php echo $f_estate ?></td>
<td class="td" style="vertical-align:middle;text-align:center"><?php echo $f_traksi ?></td>
<td class="td" style="vertical-align:middle;text-align:left"><?php echo $f_spbu ?></td>
<td class="td" style="vertical-align:middle;text-align:center"><?php echo $f_status ?></td>
<td class="td" style="vertical-align:middle;text-align:center;cursor:pointer;background:#ECFFD9" 
data-id="<?php echo $f_id ?>"
data-userid="<?php echo $f_user ?>"
data-password="<?php echo $f_pass ?>"
data-username="<?php echo $f_nama ?>" 
data-lokasi="<?php echo $f_lokasi ?>" 
data-region="<?php echo $f_region ?>"
data-area="<?php echo $f_area ?>"
data-estate="<?php echo $f_estate ?>"
data-traksi="<?php echo $f_traksi ?>"
data-spbu="<?php echo $f_spbu ?>"
data-status="<?php echo $f_status ?>"
data-bs-toggle="modal" href="#edit_user" >Edit</td>
</tr>
<?php
$i++;
}
?>
</table>
</div>
</div></div></div></div></section>

<div class="modal fade" id="tambah_user" role="dialog">
<div class="modal-dialog modal-lg">
<div class="modal-content">
    <div class="modal-header">
    <h4 class="modal-title" >TAMBAH USER</h4>
    <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">x</span></button> -->
    </div>
<div class="modal-body">
<form class="form-horizontal az-form" id="submit_form_tambah" data-toggle="validator" method="GET">
    <section class="section">
    <div class="row">
    <div class="col-lg-12">
    <div class="card">
    <div class="card-body">

        <div class="form-group">
        <div class="row form-group">
        <div class="col col-md-4">
        <div class="form-floating">
        <input type="text" name="LOKASI2" id="LOKASI2" class="form-control" readonly/>
        <label for="floating">LOKASI</label>
        </div></div>
        <div class="col col-md-4">
        <div class="form-floating">
        <input type="text" name="REGION2" id="REGION2" class="form-control" readonly/>                 
        <label for="floating">REGION</label>
        </div></div>
        <div class="col col-md-4">
        <div class="form-floating">
        <input type="text" name="AREA2" id="AREA2" class="form-control" readonly/>                 
        <label for="floating">AREA</label>
        </div></div></div></div>
            
        <div class="form-group">
        <div class="row form-group">
            <div class="col-md-4">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Estate</span>
                    <select name="ESTATE2" id="ESTATE2" class="form-control select2bs5" style="width:200px" required>
                    <option value="" selected>-PILIH-</option> 
                    <?php 
                    while ($r = mysqli_fetch_array($query_unit)){
                        echo "<option value=".$r['nama_unit']." >".$r['nama_unit']."</option>"; 
                    }
                    ?>                       
                    </select>
                </div>
                </div>

                <div class="col-md-4">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Traksi</span>
                    <select name="TRAKSI2" id="TRAKSI2" class="form-control select2bs5" style="width:200px">
                    <option value="" selected>-PILIH-</option>    
                    <?php                 
                    while ($r = mysqli_fetch_array($query_traksi)){
                        echo "<option value=".$r['nama_unit']." >".$r['nama_unit']."</option>"; 
                    }
                    ?>                             
                    </select>
                </div>
                </div>

                <div class="col-md-4">
                    <div class="input-group-prepend">
                    <span class="input-group-text">SPBU</span>
                    <select name="SPBU2" id="SPBU2" class="form-control select2bs5" style="width:200px"> 
                    <option value="" selected>-PILIH-</option> 
                    <?php 
                    while ($r = mysqli_fetch_array($query_spbu)){
                        echo "<option value=SPBU-".$r['nama_unit']." >SPBU-".$r['nama_unit']."</option>"; 
                    }
                    ?>                                
                    </select>
                </div>
                </div>
        </div></div>        
        
        <div class="form-group">
        <div class="row form-group">
        <div class="col col-md-9">
        <div class="form-floating">
        <input type="text" name="USERID2" id="USERID2" class="form-control" required/>
        <label for="floating">USER ID</label>
        </div></div>
        <div class="col col-md-3">
        <div class="form-floating">
        <input type="text" name="PASSWORD2" id="PASSWORD2" class="form-control angka" maxlength="9" required/>
        <label for="floating">PASSWORD</label>
        </div></div></div></div>

        <div class="form-group">
        <div class="row form-group">    
        <div class="col col-md-9">
        <div class="form-floating">
        <input type="text" class="form-control" name="USERNAME2" id="USERNAME2" required>
        <label for="floating">USER NAME</label>
        </div></div>
        <div class="col col-md-3">
        <div class="form-floating">
        <input type="text" class="form-control" name="ID2" id="ID2" readonly>
        <label for="floating">ID ROW</label>    
        </div></div></div></div>

        <div class="form-group">
        <div class="row form-group">    
            <div class="col-md-4">
            <div class="input-group-prepend">
                <span class="input-group-text">Status</span>
                <input type="text" class="form-control" name="STATUS2" id="STATUS2" value="AKTIF" readonly>
            </div>
            </div>
        </div>
        </div>

    <div class="modal-footer">
    </div>

    <div class="form-group" align="right">
    <div class="col-sm-12">
    <button type="button" name="tambah" id="tambah" class="btn crud-submit btn-success">TAMBAH USER</button>
    </div></div>

    </div></div></div></div></section>
</form>

</div>
</div></div></div>



<div class="modal fade" id="edit_user" role="dialog">
<div class="modal-dialog modal-lg">
<div class="modal-content">
    <div class="modal-header">
    <h4 class="modal-title" >EDIT USER</h4>
    <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">x</span></button> -->
    </div>
<div class="modal-body">
<form class="form-horizontal az-form" id="submit_form_edit" data-toggle="validator" method="GET">
    <section class="section">
    <div class="row">
    <div class="col-lg-12">
    <div class="card">
    <div class="card-body">

        <div class="form-group">
        <div class="row form-group">
        <div class="col col-md-4">
        <div class="form-floating">
        <input type="text" name="LOKASI" id="LOKASI" class="form-control" readonly/>
        <label for="floating">LOKASI</label>
        </div></div>
        <div class="col col-md-4">
        <div class="form-floating">
        <input type="text" name="REGION" id="REGION" class="form-control" readonly/>                 
        <label for="floating">REGION</label>
        </div></div>
        <div class="col col-md-4">
        <div class="form-floating">
        <input type="text" name="AREA" id="AREA" class="form-control" readonly/>                 
        <label for="floating">AREA</label>
        </div></div></div></div>
            
        <div class="form-group">
        <div class="row form-group">
            <div class="col-md-4">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Estate</span>
                    <select name="ESTATE" id="ESTATE" class="form-control select2bs5" style="width:200px" required>       
                    </select>
                </div>
                </div>

                <div class="col-md-4">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Traksi</span>
                    <select name="TRAKSI" id="TRAKSI" class="form-control select2bs5" style="width:200px">             
                    </select>
                </div>
                </div>

                <div class="col-md-4">
                    <div class="input-group-prepend">
                    <span class="input-group-text">SPBU</span>
                    <select name="SPBU" id="SPBU" class="form-control select2bs5" style="width:200px">              
                    </select>
                </div>
                </div>
        </div></div>        
        
        <div class="form-group">
        <div class="row form-group">
        <div class="col col-md-9">
        <div class="form-floating">
        <input type="text" name="USERID" id="USERID" class="form-control" required/>
        <label for="floating">USER ID</label>
        </div></div>
        <div class="col col-md-3">
        <div class="form-floating">
        <input type="text" name="PASSWORD" id="PASSWORD" class="form-control angka" maxlength="9" required/>
        <label for="floating">PASSWORD</label>
        </div></div></div></div>

        <div class="form-group">
        <div class="row form-group">    
        <div class="col col-md-9">
        <div class="form-floating">
        <input type="text" class="form-control" name="USERNAME" id="USERNAME" required>
        <label for="floating">USER NAME</label>
        </div></div>
        <div class="col col-md-3">
        <div class="form-floating">
        <input type="text" class="form-control" name="ID" id="ID" readonly>
        <label for="floating">ID ROW</label>    
        </div></div></div></div>

        <div class="form-group">
        <div class="row form-group">    
            <div class="col-md-4">
            <div class="input-group-prepend">
                <span class="input-group-text">Status</span>
                <select name="STATUS" id="STATUS" class="form-control select2bs5" style="width:200px" required>           
                </select>
            </div>
            </div>
        </div>
        </div>

    <div class="modal-footer">
    </div>

    <div class="form-group" align="right">
    <div class="col-sm-12">
    <button type="button" name="edit" id="edit" class="btn crud-submit btn-success">EDIT USER</button>
    </div></div>

    </div></div></div></div></section>
</form>

</div>
</div></div></div>

<link rel="stylesheet" type="text/css" href="../style/crop/zoom.css">
<script src="../style/crop/zoom.js"></script>
<script>

$(function () {
    $('#ESTATE, #TRAKSI, #SPBU, #STATUS').select2({ theme: 'bootstrap4', dropdownParent: $('#submit_form_edit') });
    $('#ESTATE2, #TRAKSI2, #SPBU2').select2({ theme: 'bootstrap4', dropdownParent: $('#submit_form_tambah') });
}); 

$(document).ready(function () {	
//==========================================
    $("#tambah").click(function () {
        if( $('#ESTATE2').val()==''){ 	
            $('#ESTATE2').focus();
        }else if( $('#TRAKSI2').val()==''){ 	
            $('#TRAKSI2').focus();  
        }else if( $('#SPBU2').val()==''){ 	
            $('#SPBU2').focus();              
        }else if( $('#USERID2').val()==''){ 	
            $('#USERID2').focus();  
        }else if( $('#PASSWORD2').val()==''){ 	
            $('#PASSWORD2').focus();   
        }else if( $('#USERNAME2').val()==''){ 	
            $('#USERNAME2').focus();                     
        }else{        
            var checkstr =  confirm('Lanjutkan proses Tambah data User ?');
            if(checkstr == true){	     
                $.ajax({  
                    url:"Proses/tambah-user.php",  
                    method:"GET",  
                    data:$('#submit_form_tambah').serialize(),  
                    success:function(data){  
                        $('#tambah_user').modal('hide'); 
                        location.reload(true); 
                    }  
                }); 
            }else{
                return false;
            }   
        }    
    });
    //==========================================
    $("#edit").click(function () {
        if( $('#ESTATE').val()==''){ 	
            $('#ESTATE').focus();
        }else if( $('#USERID').val()==''){ 	
            $('#USERID').focus();  
        }else if( $('#PASSWORD').val()==''){ 	
            $('#PASSWORD').focus();   
        }else if( $('#USERNAME').val()==''){ 	
            $('#USERNAME').focus();   
        }else if( $('#STATUS').val()==''){ 	
            $('#STATUS').focus();                        
        }else{        
            var checkstr =  confirm('Lanjutkan proses perubahan data User ?');
            if(checkstr == true){	     
                $.ajax({  
                    url:"Proses/edit-user.php",  
                    method:"GET",  
                    data:$('#submit_form_edit').serialize(),  
                    success:function(data){  
                        $('#edit_user').modal('hide'); 
                        location.reload(true); 
                    }  
                }); 
            }else{
                return false;
            }   
        }    
    });
//==========================================	               
    $('#tambah_user').on('show.bs.modal',function(e){ 
        $("#ID2").val( $(e.relatedTarget).data('last_id') );
        //$("#USERID2").val( '' );
		//$("#PASSWORD2").val( '' );
		//$("#USERNAME2").val( '' );
		//$("#LOKASI2").val( '' );
		//$("#REGION2").val( '' );
		//$("#AREA2").val( '' );
    }); 
    //==========================================	               
    $('#edit_user').on('show.bs.modal',function(e){ 
        $("#ID").val( $(e.relatedTarget).data('id') );
        $("#USERID").val( $(e.relatedTarget).data('userid') );
		$("#PASSWORD").val( $(e.relatedTarget).data('password') );
		$("#USERNAME").val( $(e.relatedTarget).data('username') );
		$("#LOKASI").val( $(e.relatedTarget).data('lokasi') );
		$("#REGION").val( $(e.relatedTarget).data('region') );
		$("#AREA").val( $(e.relatedTarget).data('area') );
        $.ajax({
            type : 'get',
            url : 'proses/cari-estate.php',
            data : "hasil=" + $(e.relatedTarget).data('estate'), 
            success : function(data){ $('#ESTATE').html(data); } 
        }); 
        $.ajax({
            type : 'get',
            url : 'proses/cari-traksi.php',
            data : "hasil=" + $(e.relatedTarget).data('traksi'), 
            success : function(data){ $('#TRAKSI').html(data); } 
        });         
        $.ajax({
            type : 'get',
            url : 'proses/cari-spbu.php',
            data : "hasil=" + $(e.relatedTarget).data('spbu'), 
            success : function(data){ $('#SPBU').html(data); } 
        });   
        $.ajax({
            type : 'get',
            url : 'proses/cari-status.php',
            data : "hasil=" + $(e.relatedTarget).data('status'), 
            success : function(data){ $('#STATUS').html(data); } 
        });   
    }); 
//==========================================	
    $('#ESTATE2').change(function(){ 
        var est = $('#ESTATE2').val();
        $.ajax({
            type : 'get',
            url : 'proses/cari-lokasi.php',
            data : "estate=" + est, 
            success : function(data){ $('#LOKASI2').val(data); } 
        }); 
        $.ajax({
            type : 'get',
            url : 'proses/cari-region.php',
            data : "estate=" + est, 
            success : function(data){ $('#REGION2').val(data); } 
        }); 
        $.ajax({
            type : 'get',
            url : 'proses/cari-area.php',
            data : "estate=" + est, 
            success : function(data){ $('#AREA2').val(data); } 
        });                 
    });
    $('#ESTATE').change(function(){ 
        var est = $('#ESTATE').val();
        $.ajax({
            type : 'get',
            url : 'proses/cari-lokasi.php',
            data : "estate=" + est, 
            success : function(data){ $('#LOKASI').val(data); } 
        }); 
        $.ajax({
            type : 'get',
            url : 'proses/cari-region.php',
            data : "estate=" + est, 
            success : function(data){ $('#REGION').val(data); } 
        }); 
        $.ajax({
            type : 'get',
            url : 'proses/cari-area.php',
            data : "estate=" + est, 
            success : function(data){ $('#AREA').val(data); } 
        });                 
    });

    //$("#nama_costumer_Baru").on({
    //keydown: function(e) { if (e.which === 39) return false; }, //code di excel spasi (32)
    //keyup: function(){ this.value = this.value.toUpperCase(); } //huruf besar
    //change: function() { this.value = this.value.replace(/\s/g, ""); }
    //});

    $("#USERID").on({
        keydown: function(e) {
        if (e.which === 32)
            return false;
        },
        keyup: function(){
            this.value = this.value.toLowerCase();
        },
        change: function() {
            this.value = this.value.replace(/\s/g, "");
            
        }
    });

});
</script>  

