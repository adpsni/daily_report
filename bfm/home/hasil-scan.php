<?php 
include "conn.php";

$sql=mysqli_query($conn, "SELECT * FROM db_input_fuel WHERE id='$_POST[noid]' ");
$d=mysqli_fetch_array($sql);
if($d['keperluan']=='' || $d['keperluan']=='NULL'){
    $sql2=mysqli_query($conn, "SELECT * FROM db_request_fuel WHERE ID='$_POST[noid]' ");
    $d2=mysqli_fetch_array($sql2);
    $keperluan = $d2['REMARKS'];
}else{
    $keperluan = $d['keperluan'];
}
//if(mysqli_num_rows($sql) > 0){ 
if($d['id']==''){
		echo "<script>alert('Barcode yang di Scan tidak dikenal....');window.history.go(-1);</script>";
		die();	
}elseif($d['fuel_aktual']>0){
		echo "<script>alert('Bon No : ".$d['no_bon']." sudah pernah dikeluarkan....');window.history.go(-1);</script>";
		die();	
}else{
include 'home.php';
?>

                    
<br><br><br>

<section class="section">
<div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-body">
<h5 class="card-title" style="text-align:center">Hasil Scan BFM</h5>	
<hr>				
    <div class="row mb-3">
    <label for="id" class="col-sm-2 col-form-label">ID</label>
    <div class="col-sm-9">
    <input type="text" name="id" id="id" value="<?php echo $d['id']; ?>" style="font-size:16px" class="form-control" readonly>
    </div></div>
    
    <div class="row mb-3">
    <label for="traksi" class="col-sm-2 col-form-label">No Bon</label>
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
    
    <!-- <div class="row mb-3">
    <label for="nik" class="col-sm-2 col-form-label">NIK</label>
    <div class="col-sm-9">
    <input type="text" name="nik" id="nik"  class="form-control" style="font-size:16px" readonly> 
    </div></div>
    
    <div class="row mb-3">
    <label for="driver" class="col-sm-2 col-form-label">Driver/Operator</label>
    <div class="col-sm-9">
    <input type="text" name="driver" id="driver" class="form-control" style="font-size:16px" readonly> 
    </div></div> -->
    
    <div class="row mb-3">
    <label for="bbm_bon" class="col-sm-2 col-form-label">Permintaan BBM (Bon)</label>
    <div class="col-sm-9">
    <input type="text" name="bbm_bon" id="bbm_bon" value="<?php if($d['fuel_manual']>0){echo $d['fuel_manual'];}else{echo $d['fuel_kalibrasi'];} ?>" class="form-control currency" style="font-size:16px" readonly> 
    </div></div>

    <div class="row mb-3">
    <label for="bbm_bon" class="col-sm-2 col-form-label">Keperluan</label>
    <div class="col-sm-9">
    <input type="text" name="keperluan" id="keperluan" value="<?php echo $keperluan; ?>" class="form-control" style="font-size:16px" readonly> 
    </div></div>

    <div class="row mb-3">
    <label for="bbm_aktual" class="col-sm-2 col-form-label">BBM Dikeluarkan Petugas SPBU</label>
    <div class="col-sm-9">
    <input type="text" name="bbm_aktual" id="bbm_aktual" value="<?php echo $d['fuel_aktual']; ?>" class="form-control currency" style="font-size:16px" required> 
    </div></div>   
 <?php } ?>     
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



  
</div></div></div>
</div></section>     


<script type="text/javascript">
function simpan(){
    if(	$('#id').val()=='' ){
        alert('Tidak ada data yang mau disimpan...');
    }else if( $('#spbu').val()==''){ 	
        alert('Pilih lokasi SPBU...');
        $('#spbu').focus();
    }else if( $('#bbm_aktual').val()==''){ 	
        $('#bbm_aktual').focus();
    }else if( Number($('#bbm_aktual').val()) > Number($('#bbm_bon').val()) && ($('#keperluan').val()=='PENGISIAN BBM' || $('#keperluan').val()=='PERMINTAAN BBM') ){ 	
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