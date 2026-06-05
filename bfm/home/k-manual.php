<?php 
include "conn.php";
include 'home.php';
if(isset($_GET['traksi'])){$traksi2=$_GET['traksi'];}else{$traksi2=$traksi;}
?>
<main id="main" class="main">
<div class="pagetitle"></div>               
<div class="row"><div class="col-lg-12">
	<form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >
                <div class="col-md-3">
                <div class="input-group">
                <span class="input-group-text">Traksi</span>
                    <select name="traksi" id="traksi" class="form-select" aria-describedby="inputGroupPrepend2" >
                    <option value="<?php echo $traksi2 ?>"  selected><?php echo $traksi2 ?></option>
                    <?php 
							$q2 = mysqli_query($conn_carlog,"select * from db_unit where CODE_GROUP='TRAKSI' ");
							while ($r = mysqli_fetch_array($q2)) {
							echo "<option value=".$r['CODE_UNIT'].">".$r['CODE_UNIT']."</option>"; }
                    ?>                
                    </select> 
                    <span class="input-group-text"><i class="bi bi-search"></i></span>   
                    <a class="btn btn-info" data-bs-toggle="modal" href="#cari_bfm">Cari Data</a>
                </div>
                </div>  
	</form>
</div></div> 
<br>
<section class="section">
<div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-body">
<?php if(isset($_GET['noid'])){ 
$sql=mysqli_query($conn, "SELECT * FROM db_input_fuel WHERE id='$_GET[noid]' ");
$d=mysqli_fetch_array($sql);

?>	
<h5 class="card-title" style="text-align:center">Pengeluaran Manual</h5>	
<hr>
    <div class="row mb-3">
    <label for="id" class="col-sm-2 col-form-label">ID</label>
    <div class="col-sm-9">
    <input type="text" name="id" id="id" value="<?php echo $d['id']; ?>" style="font-size:16px" class="form-control" readonly>
    </div></div>
    
    <div class="row mb-3">
    <label for="traksi" class="col-sm-2 col-form-label">Traksi</label>
    <div class="col-sm-9">
    <input type="text" name="no_bon" id="no_bon" value="<?php echo $d['no_bon']; ?>" class="form-control" style="font-size:16px" readonly> 
    </div></div>
    
    <div class="row mb-3">
    <label for="traksi" class="col-sm-2 col-form-label">Traksi</label>
    <div class="col-sm-9">
    <input type="text" name="traksi" id="traksi" value="<?php echo $d['traksi']; ?>" class="form-control" style="font-size:16px" readonly> 
    </div></div>
                    
    <div class="row mb-3">
    <label for="spbu" class="col-sm-2 col-form-label">SPBU</label>
    <div class="col-sm-9">
    <select id='spbu' name='spbu' class='form-select' style="text-align:left;font-size:16px" reqiured>
    <?php if($spbu_user=='-Pilih-'){ ?>
    <option value="" selected>-Pilih-</option>
    <?php 
    if($estate_user=='BGA'){$wh = " id_region>'' ";}
    elseif(substr($estate_user,0,3)=='KAL' or substr($estate_user,0,3)=='RIA'){$wh = " id_lokasi='$estate_user' ";}
    elseif(substr($estate_user,0,3)=='REG'){$wh = " id_region='$estate_user' ";}
    elseif(substr($estate_user,0,3)=='Are'){$wh = " id_area='$estate_user' ";}
    else{$wh =" $role='$estate_user' ";}
    $data = mysqli_query($conn, "SELECT * FROM db_user_fuel where $wh and left(spbu,4)='SPBU' group by spbu "); 
    while ($r = mysqli_fetch_array($data)) {
    echo '<option value="'.$r['spbu'].'">'.$r['spbu'].'</option>'; }
     }else{ ?>
    <option value="<?php echo $spbu_user ?>" selected><?php echo $spbu_user ?></option>
    <?php } ?>
    </select>
    </div></div>
    
    <div class="row mb-3">
    <label for="no_io" class="col-sm-2 col-form-label">Nomor IO</label>
    <div class="col-sm-9">
    <input type="text" name="no_io" id="no_io" value="<?php echo $d['no_io']; ?>" class="form-control" style="font-size:16px" readonly> 
    </div></div>
    
    <div class="row mb-3">
    <label for="bbm_bon" class="col-sm-2 col-form-label">Permintaan BBM (Bon)</label>
    <div class="col-sm-9">
    <input type="text" name="bbm_bon" id="bbm_bon" value="<?php if($d['fuel_manual']>0){echo $d['fuel_manual'];}else{echo $d['fuel_kalibrasi'];} ?>" class="form-control currency" style="font-size:16px" readonly> 
    </div></div>
    
    <div class="row mb-3">
    <label for="bbm_aktual" class="col-sm-2 col-form-label">BBM Dikeluarkan Petugas SPBU</label>
    <div class="col-sm-9">
    <input type="text" name="bbm_aktual" id="bbm_aktual" value="<?php echo $d['fuel_aktual']; ?>" class="form-control currency" style="font-size:16px" required> 
    </div></div>      
    <div class="row mb-3">
    <label for="keterangan" class="col-sm-2 col-form-label">Keterangan</label>
    <div class="col-sm-9">
    <textarea class="form-control" id="keterangan" name="keterangan" style="height:60px;font-size:16px" required/></textarea>
    </div></div>         
    <hr>

    <div class="form-group" align="left">
    <div class="col-sm-12">
	<button type="button" name="Tombol" id="Tombol" value="Tambah" onClick="simpan()" class="btn crud-submit btn-success">Simpan</button>
	</div></div>
<?php } ?>
  
</div></div></div>
</div></section>     

<!-- PENCARIAN DATA -->
<div class="modal fade" id="cari_bfm" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
            <h4 class="modal-title" id="hdr">List Permintaan BBM</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table id="example4" class="table-hover table-bordered" width="100%" style="font-size:12px">
                    <thead class="text-uppercase bg-primary">
                    <tr class="text-uppercase bg-primary text-white">
                    <th class="text-uppercase bg-primary text-white" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Tanggal</th>
                    <th class="text-uppercase bg-primary text-white" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Unit<br>Kerja</th>
                    <th style="vertical-align:middle;text-align:center" colspan="3">Nomor</th>
                    <tr class="text-uppercase bg-primary text-white">
                    <th class="text-uppercase bg-primary text-white" style="vertical-align:middle;text-align:center">SPB</th>
                    <th style="vertical-align:middle;text-align:center">Kendaraan</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 0;
                    $sql=mysqli_query($conn, "SELECT * FROM db_input_fuel WHERE traksi='$traksi2' and fuel_aktual='' ");
                    while ($r = mysqli_fetch_array($sql)) { ?>
                    <tr class="data-bfm" noid="<?php echo $r['id'] ?>" style="cursor:pointer" >
                    <td style="position:sticky;left:0;z-index:2;text-align:center"><?php echo date('d-m-Y', strtotime($r['tgl_input'])); ?></td>
                    <td style="position:sticky;left:0;z-index:2;text-align:center"><?php echo $r['estate']; ?></td>
                    <td style="text-align:center"><?php echo $r['no_bon']; ?></td>
                    <td style="text-align:center"><?php echo $r['no_io']; ?></td>
                    </tr>
                    <?php } ?>
                    </tbody>
                    </table>                  
                </div>
            </div>
        </div>
    </div>
</div>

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
<script>	
$(document).ready(function(){	
		var table2 = $('#example2').DataTable({
        "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
		"bProcessing": false,
        "iDisplayLength": 50, bSort: false,	fixedColumns: true, fixedColumns: {left: 2 } });		

		var table4 = $('#example4').DataTable({
        "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
		"bProcessing": false,
        "iDisplayLength": 50, bSort: false,	fixedColumns: true, fixedColumns: {left: 2 } });	

	$('#cari_bfm').on('show.bs.modal',function(e){ 
		//$("#noid").val( $(e.relatedTarget).data('noid') );
	}); 
	
	$(document).on('click', '.data-bfm', function (e){
		$("#pu").val($(this).attr('noid'));
		$("#no_io").val('');
		$('#cari_bfm').modal('hide'); 
			  window.location = 'k-manual.php?noid=' + $(this).attr('noid');
	});

	$('#traksi').change(function(){ 
		window.location = 'k-manual.php?traksi=' + $('#traksi').val();
	});
				
});
</script>

<script type="text/javascript">
function simpan(){
    if(	$('#id').val()=='' ){
        alert('Tidak ada data yang mau disimpan...');
    }else if( $('#spbu').val()==''){ 	
        alert('Pilih lokasi SPBU...');
        $('#spbu').focus();
    }else if( $('#bbm_aktual').val()==''){ 	
        $('#bbm_aktual').focus();
    }else if( $('#bbm_aktual').val() > $('#bbm_bon').val() ){ 	
        alert('BBM yang dikeluarkan lebih besar dari BON Permintaan...');
        $('#bbm_aktual').focus();	
    }else{
        var checkstr =  confirm('Simpan No IO : ' + $('#no_io').val() + '?');
        if(checkstr == true){				
                $.ajax({
                    type : 'get',
                    url : 'proses/simpan-scan.php',
                    data : "id=" + $('#id').val() + "&spbu=" + $('#spbu').val() + "&bbm=" + $('#bbm_aktual').val() + "&ket=" + $('#keterangan').val() , 
                    success : function(data){ 
                    alert('data berhasil disimpan..');
                    window.location.href = 'k-list';
                    
                    } 
                }); 
        }else{
            return false;
        }	
    }
}
</script>                          