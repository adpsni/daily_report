<?php include 'home.php'; include 'include.php';
function NewGuid() {
    $s = strtoupper(md5(uniqid(rand(),true)));
    $guidText = substr($s,0,10);
    return $guidText;
}
$Guid = strtolower(NewGuid());
//=================
$bln = date("m");
$thn = date("Y");
$tr = mysqli_query($conn_carlog, "select * From db_traksi where traksi='$traksi' ");
while ($r = mysqli_fetch_array($tr)){$pt = $r['pt'];}

$nb = mysqli_query($conn, "select * From db_input_fuel where traksi='$traksi' and year(tgl_input)='$thn' ");
$nomor = sprintf("%06d",mysqli_num_rows($nb)+1);
$rmw = array('I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII');
$brm = $rmw[$bln-1];
?>  
<main id="main" class="main">
<div class="pagetitle">
<h1>PERMINTAAN BBM DRIVER

<button type="button" id="ambil" onClick="segarkan()" class="btn btn-primary">Refresh</button>
<button class="btn btn-danger" type="button" id="imgku2" style="display:none" disabled>
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                Loading...
                                </button>

</h1></div>
<section class="section">
<div class="row">
    <div class="col-lg-3">
    <div class="card">
    <div class="card-body">
    <h4>Data Kendaraan</h4>
    <hr>
                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">ID Transaksi</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <input type="text" name="id" id="id" class="form-control" style="text-align:left" readonly/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>
                </div>	

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">No SPB</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <input type="text" name="no_bon" id="no_bon" value="<?php echo $nomor.'/DBPB/'.$pt.'/'.$traksi.'/'.$brm.'/'.$thn; ?>" class="form-control" disabled/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>
                </div>	
                
                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Traksi</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <select id='traksi' name='traksi' class='form-control select2bs4' style="text-align:left;font-size:14px" required>
                <?php if($traksi=='-Pilih-'){ ?>
                <option value="" selected>-Pilih-</option>
                <?php 
                if($estate_user=='BGA'){$wh = " id_region>'' "; $grp = 'traksi';}
                elseif(substr($estate_user,0,3)=='KAL' or substr($estate_user,0,3)=='RIA'){$wh = " id_lokasi='$estate_user' "; $grp = 'id_lokasi, traksi';}
                elseif(substr($estate_user,0,3)=='REG'){$wh = " id_region='$estate_user' "; $grp = 'id_region, traksi';}
                elseif(substr($estate_user,0,3)=='Are'){$wh = " id_area='$estate_user' "; $grp = 'id_area, traksi';}
                else{$wh =" $role='$estate_user' "; $grp = 'estate, traksi';}
                $data = mysqli_query($conn, "SELECT * FROM db_user_fuel where $wh group by $grp "); 
                while ($r = mysqli_fetch_array($data)) {
                echo '<option value="'.$r['traksi'].'">'.$r['traksi'].'</option>'; }
                }else{ ?>
                <option value="<?php echo $traksi ?>" selected><?php echo $traksi ?></option>
                <?php } ?>
                </select>
                <input type="hidden" name="traksi2" id="traksi2" class="form-control" value="<?php echo $traksi ?>" readonly/>
                <input type="hidden" name="region_traksi" id="region_traksi" class="form-control" value="" readonly/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>
                </div>	

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Region</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <input type="text" name="region" id="region" class="form-control" value="" style="text-align:left;font-size:14px" readonly/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>
                </div>	

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Estate</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <select id='estate' name='estate' class='form-control select2bs4' style="text-align:left;font-size:14px" required>
                </select>
                <input type="hidden" name="estate_user" id="estate_user" class="form-control" value="<?php echo $estate_user ?>" readonly/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>
                </div>	
                
                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">No Kendaraan/IO</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <select id='no_io' name='no_io' class='form-control select2bs4' style="text-align:left;font-size:14px" required>
                </select>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>
                </div>

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Kalibrasi</label>
                <div class="col-md-8 col-sm-8 col-xs-8">            
                <button type="button" id="kkl" class="btn btn-info rounded" data-bs-toggle="modal" data-bs-target="#kalibrasi" style="text-align:center;font-size:14px" >Kalibrasi</button>
                <button class="btn btn-warning" type="button" id="imgku" style="display:none" disabled>
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                Proses...
                </button>	
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>
                </div>

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">NIK</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <input type="text" id='nik' name='nik' class='form-control' style="text-align:left;font-size:14px" readonly>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>
                </div>	

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Driver</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <input type="text" id='driver' name='driver' class='form-control' style="text-align:left;font-size:14px" readonly>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>
                </div>	

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Thn Peroleh</label>
                <div class="col-md-4 col-sm-4 col-xs-4">
                <input type="text" name="thn_peroleh" id="thn_peroleh" class="form-control" style="text-align:left;font-size:14px" disabled/>
                </div> 
                </div>	

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Kelompok</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <input type="text" name="detail_kelompok" id="detail_kelompok" class="form-control" style="text-align:left;font-size:14px" disabled/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>          
                </div>                

                    
    </div>
    </div></div>

    <div class="col-lg-3">
    <div class="card">
    <div class="card-body">
    <h4>Data Permintaan Sebelumnya</h4>
    <hr>

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Lokasi SPBU</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <input type="text" name="spbu_lalu" id="spbu_lalu" class="form-control" style="text-align:left;font-size:14px" disabled/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>               
                </div>	

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Pengisian Ke</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <input type="text" name="isi_bbm_ke_lalu" id="isi_bbm_ke_lalu" class="form-control" style="text-align:right;font-size:14px" disabled/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>               
                </div>	
                
                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Tanggal</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <input type="text" name="tgl_lalu" id="tgl_lalu" class="form-control" style="text-align:left;font-size:14px" disabled/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>              
                </div>	

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4" id="clalu1">HM/KM Awal</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <input type="text" name="hm_awal" id="hm_awal" class="form-control currency" onkeyup="hitung_hm(this.value)" style="text-align:right;font-size:14px;border-color:gold"/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>              
                </div>	                

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">BBM Dikeluarkan</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <input type="text" name="bbm_ltr_lalu" id="bbm_ltr_lalu" class="form-control" style="text-align:right;font-size:14px;border-color:aqua" disabled/>                
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>              
                </div>	
    </div>
    </div></div>

    <div class="col-lg-3">
    <div class="card">
    <div class="card-body">
    <h4>Data Permintaan Sekarang</h4>
    <hr>

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Lokasi SPBU</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <select id='spbu_ini' name='spbu_ini' class='form-control select2bs4' style="text-align:left;font-size:12px" reqiured>
                <option value="<?php if($spbu_user=='-Pilih-'){ echo '';}else{echo $spbu_user;} ?>" selected><?php if($spbu_user=='-Pilih-'){ echo '';}else{echo $spbu_user;} ?></option>
                <?php 
                if($estate_user=='BGA'){$wh = " id_region>'' ";}
                elseif(substr($estate_user,0,3)=='KAL' or substr($estate_user,0,3)=='RIA'){$wh = " id_lokasi='$estate_user' ";}
                elseif(substr($estate_user,0,3)=='REG'){$wh = " id_region='$estate_user' ";}
                elseif(substr($estate_user,0,3)=='Are'){$wh = " id_area='$estate_user' ";}
                else{$wh =" $role='$estate_user' ";}
                $data = mysqli_query($conn, "SELECT * FROM db_user_fuel where $wh and left(spbu,4)='SPBU' group by spbu "); 
                while ($r = mysqli_fetch_array($data)) {
                echo '<option value="'.$r['spbu'].'">'.$r['spbu'].'</option>'; }
                ?>
                </select>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>                
                </div>	

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Pengisian Ke</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <input type="text" name="isi_bbm_ke_ini" id="isi_bbm_ke_ini" class="form-control" style="text-align:right;font-size:14px" disabled/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>                
                </div>	
                
                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Tanggal</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <input type="text" name="tgl_input" id="tgl_input" class="form-control" style="text-align:left;font-size:14px" 
                value="<?php echo date("d-m-Y") ?>" maxlength="10" disabled/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>                
                </div>	

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4" id="cini1">HM/KM Akhir</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <input type="text" name="hm_ahir" id="hm_ahir" class="form-control currency" onkeyup="hitung_hm(this.value)" style="text-align:right;font-size:14px;border-color:gold" required/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>                
                </div>	                

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4"  id="crkm1">Total HM/KM</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <input type="text" name="total_hm" id="total_hm" class="form-control" style="text-align:right;font-size:14px" disabled/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>               
                </div>	

                <div class="form-group row">
                <label class="control-label col-md-5 col-sm-5 col-xs-5">Req. Driver</label>
                <div class="col-md-7 col-sm-7 col-xs-7">
                <input type="text" name="fuel_driver" id="fuel_driver" class="form-control currency" style="text-align:right;font-size:14px;border-color:aqua" readonly/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>                
                </div>	

                <div class="form-group row">
                <label class="control-label col-md-5 col-sm-5 col-xs-5">Verifikasi</label>
                <div class="col-md-7 col-sm-7 col-xs-7">
                <input type="text" name="fuel_manual" id="fuel_manual" class="form-control currency" onkeyup="hitung_hm(this.value)" style="text-align:right;font-size:14px;border-color:aqua" required/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>                
                </div>	

                <div class="form-group row">
                <label class="control-label col-md-5 col-sm-5 col-xs-5">Kalibrasi</label>
                <div class="col-md-7 col-sm-7 col-xs-7">
                <input type="text" name="fuel_kalibrasi2" id="fuel_kalibrasi2" class="form-control currency" style="text-align:right;font-size:14px;border-color:aqua" readonly/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>                
                </div>	                
                <hr>
                <div class="form-group row">
                <label class="control-label col-md-5 col-sm-5 col-xs-5">Fuel BON</label>
                <div class="col-md-7 col-sm-7 col-xs-7">
                <input type="text" name="fuel_verifikasi" id="fuel_verifikasi" class="form-control currency" style="text-align:right" disabled/>       
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>            
                </div>     

                <div class="form-group row">
                <label class="control-label col-md-5 col-sm-5 col-xs-5">No. Reservasi</label>
                <div class="col-md-7 col-sm-7 col-xs-7">
                <input type="text" name="reservasi" id="reservasi" class="form-control" onkeyup="hitung_hm(this.value)" style="text-align:left;font-size:14px" required/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>                
                </div>	 

                <div class="form-group row">
                <label class="control-label col-md-5 col-sm-5 col-xs-5">Keperluan</label>
                <div class="col-md-7 col-sm-7 col-xs-7">    
                <input type="text" name="keperluan" id="keperluan" class="form-control" style="text-align:left" readonly/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>            
                </div>  

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Keterangan</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <input type="text" class="form-control" id="keterangan" name="keterangan" required/>     
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>            
                </div>	

                <br>
                        <div class="form-group" align="right">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                                <button type="button" name="Tombol" id="Tombol" value="Tambah" onClick="simpan()" class="btn crud-submit btn-success">Simpan dan Print</button>
                                <button class="btn btn-primary" type="button" id="imgku" style="display:none" disabled>
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                Loading...
                                </button>
                                <input type="hidden" name="n" id="n" class="form-control" style="text-align:left" readonly/>
                            </div>
                        </div>
    </div>
    </div></div>    

    <div class="col-lg-3">
    <div class="card">
    <div class="card-body">
        <h4>Rekomendasi BBM</h4>
        <hr>
                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Selisih Hari</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <input type="text" name="hari_rkm" id="hari_rkm" class="form-control" style="text-align:right;font-size:14px" disabled/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>              
                </div>	
                
                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4" id="crkm3"></label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <input type="text" name="rasio_kalibrasi" id="rasio_kalibrasi" class="form-control" style="text-align:right;font-size:14px" disabled/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>              
                </div>	

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Tgl Terakhir Kalibrasi</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <input type="text" name="tgl_rkm" id="tgl_rkm" class="form-control" style="text-align:left;font-size:14px" disabled/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>             
                </div>	                

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">BBM Rekomendasi</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <input type="text" name="fuel_kalibrasi" id="fuel_kalibrasi" class="form-control currency" style="text-align:right;font-size:14px" disabled/>  
                <input type="hidden" name="selisih" id="selisih" class="form-control currency" style="text-align:right;font-size:14px" disabled/>
                <input type="hidden" name="rasio_aktual" id="rasio_aktual" class="form-control" style="text-align:right" disabled/>              
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>            
                </div>	
                
                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Note Kalibrasi</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <input type="hidden" name="ket_sat" id="ket_sat" class="form-control" style="text-align:right" disabled/>
				<input type="text" name="ket_sat_tampil" id="ket_sat_tampil" class="form-control" style="text-align:left" disabled/>        
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>            
                </div>           
                               
    </div>
    </div></div>

<div class="col-lg-12">
<div class="card">
<div class="card-body">
<br>
<h5>Historis</h5>
<hr>
<div class="table-responsive">  
<div id="table_list"></div> 
</div>
</div></div></div>
</div></section>

</div></div></section>



<div class="modal fade" id="kalibrasi" tabindex="-1" role="dialog">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">KALIBRASI</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<div id="table-respon"></div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
</div>
</div>
</div>
</div>

<script type="text/javascript">
function modal_kalibrasi(str) {
    if (str=="") {
        document.getElementById("table-respon").innerHTML="";
        return;
    }
    var xmlhttp=new XMLHttpRequest();
    xmlhttp.onreadystatechange=function() {
        if (this.readyState==4 && this.status==200) {
        document.getElementById("table-respon").innerHTML=this.responseText;
        }
    }
    xmlhttp.open("GET","proses/table-modal-out?io=" + $('#no_io').val(),true);
    xmlhttp.send();
}
function showTable(str) {	
	$("#imgku").fadeIn();
	$("#kkl").fadeOut();		
if (str=="") {
    document.getElementById("table_list").innerHTML="";
    return;
}
var xmlhttp=new XMLHttpRequest();
xmlhttp.onreadystatechange=function() {
    if (this.readyState==4 && this.status==200) {
    document.getElementById("table_list").innerHTML=this.responseText;
        $("#imgku").fadeOut();
		$("#kkl").fadeIn();
    }
}
xmlhttp.open("GET","proses/table-bbm-desktop?io=" + $('#no_io').val() + '&traksi=' + $('#traksi').val(),true);
xmlhttp.send();
}
//===========================================
function segarkan(){ 
    //window.location = 'ambil_request_fuel.php?code_region=<?php //echo $region_name ?>';	
    $("#imgku2").fadeIn();
	$("#ambil").fadeOut();    
    $.ajax({
		type : 'get',
		url : 'ambil_request_fuel.php',
		data : 'code_region=<?php echo $region_name ?>' ,
		success : function(data){
			window.location.reload();		 
		} 
	});	    
}
window.onload = function(){
    if( $("#traksi2").val() == '-Pilih-'){
        awal_mulai();  
        cari_list_estate();
        cari_list_io();	 
        $("#traksi, #estate").attr("required", "true");
        $('#traksi, #estate').removeAttr("disabled");
                
    }else{
        awal_mulai();  
        cari_list_estate(); 
        $("#traksi, #estate").attr('disabled', 'disabled');
        $("#traksi, #estate").attr("required", "false");
		$.ajax({
			type : 'get',
			url : 'proses/cari-list-io-request.php',
			data : 'region=<?php echo $regionku ?>&traksi=<?php echo $traksi ?>&estate=<?php echo $estate_user ?>' ,
			success : function(data){
				$('#no_io').html(data);		 
			} 
		});	
    }				
}
//===========================================
    $(function () {
        $("#tgl_input").datepicker({ changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy" });		
        $("#tgl_input").on('keydown', function (e) {
            IsNumeric(this, e.keyCode);
        });
        var isShift = false;
        var seperator = "-";
        function IsNumeric(input, keyCode) {
            if (keyCode == 16) { isShift = true; }
            //Allow only Numeric Keys.
            if (((keyCode >= 48 && keyCode <= 57) || keyCode == 8 || keyCode <= 37 || keyCode <= 39 || (keyCode >= 96 && keyCode <= 105)) && isShift == false) {
                if ((input.value.length == 2 || input.value.length == 5) && keyCode != 8) {
                    input.value += seperator;
                }
                return true;
            }else{
                return false;
            }
        };
    });
	function cari_lagi_region(data){
		var region_traksi = $('#region_traksi').val();
		var estate = $('#estate').val();
		if(estate=='Metro/Region' && region_traksi != ''){
			reg = region_traksi;
		}else{
			reg = data;
		}
		if(reg=='REG1'){
			region = "Mentaya";
		}else if(reg=='REG2'){
			region = "Pundu";
		}else if(reg=='REG3'){
			region = "Kotawaringin";		
		}else if(reg=='REG4A'){
			region = "Kendawangan";
		}else if(reg=='REG4B'){
			region = "Sei Rasau";
		}else if(reg=='REG5'){
			region = "Nanga Tayap";
		}else if(reg=='REG6'){
			region = "Rokan Hulu";
		}else if(reg=='REG7'){		
			region = "Sei Melayu";	
		}else{
			region = '';
		}								
		
		$('#region').val(region);
	}
	function cari_list_estate(){
		$.ajax({
			type : 'get',
			url : 'proses/cari-list-by-traksi.php',
			data : 'region=' + $('#region_traksi').val() + '&traksi2=' + $("#traksi2").val() + '&estate_user=' + $("#estate_user").val() ,
			success : function(data){
				$('#estate').html(data);		 
			} 
		});	
	}	
	function cari_list_io(){
		$.ajax({
			type : 'get',
			url : 'proses/cari-list-io-request.php',
			data : 'region=' + $('#region').val() + '&traksi=' + $('#traksi').val() + '&estate=' + $('#estate').val() ,
			success : function(data){
				$('#no_io').html(data);		 
			} 
		});	
	}
	function awal_mulai(){
		$.ajax({
			type : 'get',
			url : 'proses/option-no-bon.php',
			data : 'traksi=' + $('#traksi').val() ,
			success : function(data){ $('#no_bon').val(data); } 
		});	
		$.ajax({
			type : 'get',
			url : 'proses/cari-region-traksi.php',
			data : 'traksi=' + $('#traksi').val() ,
			success : function(data){
				$('#region_traksi').val(data);
				$('#region').val('');	
				cari_lagi_region(data);		 
			} 
		});	
	}    	        
</script>

<script type="text/javascript">
$(document).ready(function(){	 				
    $('#kalibrasi').on('show.bs.modal',function(e){ 
        $('.modal-backdrop').remove();
        modal_kalibrasi(); 
    }); 
	
    $('#fuel_manual, #hm_awal, #hm_ahir, #no_reservasi').on("keyup",function(){
		if($('#fuel_manual').val() > 0 ){
			$('#fuel_verifikasi').val( $('#fuel_manual').val() ); 
		}else{
			$('#fuel_verifikasi').val( $('#fuel_kalibrasi').val() );	
		}
		hitung_hm();
	});

	$("#traksi").change(function(){		
		$.ajax({
			type : 'get',
			url : 'proses/option-no-bon.php',
			data : 'traksi=' + $(this).val() ,
			success : function(data){ $('#no_bon').val(data); } 
		});	
		$.ajax({
			type : 'get',
			url : 'proses/cari-region-traksi.php',
			data : 'traksi=' + $(this).val() ,
			success : function(data){
				$('#region_traksi').val(data);
				$('#region').val('');	
				cari_lagi_region(data);
				cari_list_estate(data);
                cari_list_io();			 
			} 
		});										
	});	
	
	$("#estate").change(function(){
		$.ajax({
			type : 'get',
			url : 'proses/cari-region.php',
			data : 'estate=' + $(this).val() ,
			success : function(data){
				$('#region').val('');	
				cari_lagi_region(data);
                cari_list_io();			 
			} 
		}); 
	});

	$("#no_io").change(function(){
		$.ajax({
			type : 'get',
			url : 'proses/cari-data-request.php',
			data : 'no_io=' + $(this).val() + '&region=' + $('#region').val() + '&traksi=' + $('#traksi').val() + '&estate=' + $('#estate').val() ,
			success : function(data){
				obj = JSON.parse(data);
				$.each(obj, function(index, item) {
					$('#id').val(item.id);
                    $('#nik').val(item.nik);
					$('#driver').val(item.driver);
                    $('#fuel_driver').val(item.jumlah_fuel);
                    $('#keperluan').val(item.keperluan);
				});  				 
			} 
		}); 

		$.ajax({
			type : 'get',
			url : 'proses/option-data-gkp.php',
			data : 'io=' + $(this).val() ,
			success : function(data){ 
                $('#ket_sat').val(data);
				if(data=='LTR/HM'){
					$("#clalu1").html('HM Awal');
                    $("#cini1").html('HM Akhir');
					$("#crkm1").html('Selisih HM');
					$("#crkm3").html('Rasio Kalibrasi LTR/HM');
				}else{
					$("#clalu1").html('KM Awal');
                    $("#cini1").html('KM Akhir');
					$("#crkm1").html('Selisih KM');
					$("#crkm3").html('Rasio Kalibrasi KM/LTR');						
				}
            } 
		});

		$.ajax({
			type : 'get',
			url : 'proses/option-kelompok.php',
			data : 'io=' + $(this).val() ,
			success : function(data){ $('#detail_kelompok').val(data); } 
		}); 				 
		$.ajax({
			type : 'get',
			url : 'proses/option-thn.php',
			data : 'io=' + $(this).val() ,
			success : function(data){ $('#thn_peroleh').val(data); } 
		});
        //=========================================
		$.ajax({
			type : 'get',
			url : 'proses/option-lalu.php',
			data : 'io=' + $(this).val() + '&traksi=' + $("#traksi").val() ,
			success : function(data){
				obj = JSON.parse(data);
				$.each(obj, function(index, item){
					$('#isi_bbm_ke_lalu').val(item.isi_bbm_ke_lalu);
                    $('#isi_bbm_ke_ini').val( Number(item.isi_bbm_ke_lalu)+1 );
					$('#bbm_ltr_lalu').val(item.bbm_ltr_lalu);
                    $('#spbu_lalu').val(item.spbu_lalu);
                    $('#tgl_lalu').val(item.tgl_lalu);
                    $('#hm_awal').val(Rp(item.hm_ahir_lalu));                  
				});  				 
			} 
		}); 
		$.ajax({
			type : 'get',
			url : 'proses/option-lalu-kalibrasi.php',
			data : 'io=' + $(this).val() + '&traksi=' + $("#traksi").val() ,
			success : function(data){
				obj = JSON.parse(data);
				$.each(obj, function(index, item){
                    $('#tgl_rkm').val(item.tgl_kalibrasi_terakhir);
                    $('#rasio_kalibrasi').val(item.rasio_kalibrasi);
				});                 
            } 
		});	
        //hitung_hm();
	showTable();									
	});	
	//=================================	
});
</script>
<script type="text/javascript">
function Rp(angka){
    var rupiah = '';    
    var angkarev = angka.toString().split('').reverse().join('');
    for(var i = 0; i < angkarev.length; i++) 
    if(i%3 == 0) rupiah += angkarev.substr(i,3)+'.'; 
    return rupiah.split('',rupiah.length-1).reverse().join('');
}

    function hitung_hm(){		
		var hm_awal = $('#hm_awal').val().replace(".", "").replace(".", "");
		var hm_ahir = $('#hm_ahir').val().replace(".", "").replace(".", "");
		var fuel_kalibrasi = $('#fuel_kalibrasi').val().replace(".", "").replace(".", "");
		var fuel_manual = $('#fuel_manual').val().replace(".", "").replace(".", "");
		var fuel_verifikasi = $('#fuel_verifikasi').val().replace(".", "").replace(".", "");
		var rasio_kalibrasi = $('#rasio_kalibrasi').val();
		var total_hm = Number(hm_ahir)-Number(hm_awal);
		var selisih = fuel_manual-fuel_kalibrasi;
				$('#total_hm').val(Rp(total_hm));
		if($('#ket_sat').val()=='LTR/HM'){
			hasil = total_hm*rasio_kalibrasi;
			$('#ket_sat_tampil').val( 'KM x Rasio [' + total_hm + 'x' + rasio_kalibrasi + '=' + hasil.toFixed(0) + ' Liter]');				
		}else if($('#ket_sat').val()=='KM/LTR'){
			hasil = total_hm/rasio_kalibrasi;
			$('#ket_sat_tampil').val( 'KM / Rasio [' + total_hm + '/' + rasio_kalibrasi + '=' + hasil.toFixed(0) + ' Liter]');		
		}
			$('#selisih').val( Rp((fuel_verifikasi-(hasil).toFixed(0)).toFixed(0)) );
			$('#rasio_manual').val( (hasil).toFixed(2) );
			$('#fuel_kalibrasi, #fuel_kalibrasi2').val( Rp((hasil).toFixed(0)) );
				
	}


    function simpan(){
if(	$('#rasio_kalibrasi').val()=='' || $('#rasio_kalibrasi').val()==0 ){
	alert('Tidak ada kalibrasi pada unit : ' + $('#no_io').val() );
}else if( $('#no_io').val()==''){
	$('#no_io').focus();
}else if( $('#traksi').val()==''){ 	
	$('#traksi').focus();
}else if( $('#driver').val()==''){ 	
	$('#driver').focus();
}else if( $('#spbu_ini').val()==''){ 	
	$('#spbu_ini').focus();	
}else if( $('#hm_awal').val()==''){ 	
	$('#hm_awal').focus();
}else if( $('#hm_ahir').val()==''){ 	
	$('#hm_ahir').focus();
}else if( $('#total_hm').val()<0){ 	
	alert('Total HM lebih kecil dari nol...');
	$('#hm_ahir').focus();		
}else if( $('#reservasi').val()==''){ 	
	$('#reservasi').focus();
}else{
	var checkstr =  confirm('Simpan No IO : ' + $('#no_io').val() + '?');
    if(checkstr == true){	
		var d = new Date(); 
		$('#id, #no_io, #nik, #driver, #hm_awal, #total_hm, #fuel_kalibrasi, #rasio_kalibrasi, #fuel_manual, #fuel_driver, #rasio_manual, #isi_bbm_ke_ini, #traksi, #tgl_rkm, #region2, #estate, #keperluan').removeAttr("disabled");
		var tgl_create = d.getFullYear() + "/" + d.getMonth()  + "/" + d.getDate() + " "  + d.getHours() + ":"  + d.getMinutes() + ":" + d.getSeconds();				
			$.ajax({
				type : 'get',
				url : 'proses/simpan-out.php',
				data : "id=" + $('#id').val() + "&no_bon=" + $('#no_bon').val() + "&tgl_create=" + tgl_create + "&tgl_input=" + 
                        $('#tgl_input').val() + "&kelompok=" + $('#kelompok').val() + 
						"&no_io=" + $('#no_io').val() + "&nik=" + $('#nik').val() + "&driver=" + $('#driver').val() + 
                        "&hm_awal=" + $('#hm_awal').val() + "&hm_ahir=" + $('#hm_ahir').val() +  
						"&total_hm=" + $('#total_hm').val() + "&region=" + $('#region').val() + "&id_region=" + $('#region_traksi').val() + 
                        "&traksi=" + $('#traksi').val() + "&keterangan=" + $('#keterangan').val() + 
                        "&reservasi=" + $('#reservasi').val() + "&fuel_kalibrasi=" + $('#fuel_kalibrasi').val() +  
                        "&rasio_kalibrasi=" + $('#rasio_kalibrasi').val() + "&fuel_manual=" + $('#fuel_manual').val() + 
						"&fuel_driver=" + $('#fuel_driver').val() + "&pengisian_ke=" + $('#isi_bbm_ke_ini').val() + 
                        "&spbu=" + $('#spbu_ini').val() + "&estate=" + $('#estate').val() + 
						"&terakhir_kalibrasi=" + $('#tgl_rkm').val() + "&keperluan=" + $('#keperluan').val(), 
				success : function(data){ location.reload(true); } 
			}); 

			$.ajax({
				type : 'get',
				url : 'buat_barcode.php',
				data : 'id=' + $('#id').val() ,
				success : function(data){ 
				} 
			}); 
    }else{
		return false;
    }	
}
}
</script>