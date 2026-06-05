<?php include 'home.php'; include 'include.php';
function NewGuid() {
    $s = strtoupper(md5(uniqid(rand(),true)));
    $guidText = substr($s,0,10);
    return $guidText;
}
$Guid = 'M'.strtolower(NewGuid());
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
<h1>PERMINTAAN BBM MANUAL</h1></div>
<section class="section">
<div class="row">
    <div class="col-lg-4">
    <div class="card">
    <div class="card-body">
    <h4>Data Kendaraan</h4>
    <hr>
                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">ID Transaksi</label>
                <div class="col-md-4 col-sm-4 col-xs-4">
                <input type="text" name="id" id="id" value="<?php echo $Guid  ?>" class="form-control" style="text-align:left" readonly/>
                </div>
                </div>	

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">No SPB</label>
                <div class="col-md-8 col-sm-8 col-xs-8">
                <input type="text" name="no_bon" id="no_bon" value="<?php echo $nomor.'/DBPB/'.$pt.'/'.$traksi.'/'.$brm.'/'.$thn; ?>" class="form-control" disabled/>
                </div>
                </div>	
                
                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Traksi</label>
                <div class="col-md-4 col-sm-4 col-xs-4">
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
                </div>
                <div class="col-md-4 col-sm-4 col-xs-4">
                    <input type="text" name="region" id="region" class="form-control" value="" style="text-align:left;font-size:14px" readonly/>
                </div>
                
                </div>	

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Estate</label>
                <div class="col-md-5 col-sm-5 col-xs-5">
                    <select id='estate' name='estate' class='form-control select2bs4' style="text-align:left;font-size:14px" required>
                    <option value="" selected>-Pilih-</option>
                    <option value="Metro/Region">Metro/Region</option>
                    </select>
                </div>
                <div class="col-md-3 col-sm-3 col-xs-3">  
                    <button class="btn btn-warning" type="button" id="imgku" style="display:none" disabled>
                    Proses...
                    </button>	
                </div>	
                </div>	
                
                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">No Kendaraan/IO</label>
                <div class="col-md-5 col-sm-5 col-xs-5">
                <select id='no_io' name='no_io' class='form-control select2bs4' style="text-align:left;font-size:14px" required>
                </select>
                </div>
                <div class="col-md-3 col-sm-3 col-xs-3">            
                <button type="button" id="kkl" class="btn btn-info rounded" data-bs-toggle="modal" data-bs-target="#kalibrasi" style="text-align:center;font-size:14px" >Kalibrasi</button>
                </div>
                </div>

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Driver</label>
                <div class="col-md-8 col-sm-8 col-xs-8">                
                <select id='driver' name='driver' class='form-control select2bs4' style="text-align:left;font-size:14px" required>
                </select>
                <input type="hidden" id='nik' name='nik' class='form-control' style="text-align:left;font-size:14px" readonly>
                <input type="hidden" id='driver2' name='driver2' class='form-control' style="text-align:left;font-size:14px" readonly>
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
                <input type="hidden" name="kelompok" id="kelompok" class="form-control" style="text-align:left;font-size:14px" disabled/>
                </div>          
                </div>             
    </div>
    </div></div>

    <div class="col-lg-5">
    <div class="card">
    <div class="card-body">
    <h4>Data Permintaan</h4>
    <hr>
                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4"></label>
                <div class="col-md-4 col-sm-4 col-xs-4" style="text-align:center;">
                <span>Pengisian BBM Sebelumnya</span>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-4" style="text-align:center;">
                <span>Pengisian BBM Sekarang</span>
                </div>                
                </div>	

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Lokasi SPBU</label>
                <div class="col-md-4 col-sm-4 col-xs-4">
                <input type="text" name="spbu_lalu" id="spbu_lalu" class="form-control" style="text-align:center;font-size:14px" disabled/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-4">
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
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Pengisian BBM Ke</label>
                <div class="col-md-4 col-sm-4 col-xs-4">
                <input type="text" name="isi_bbm_ke_lalu" id="isi_bbm_ke_lalu" class="form-control" style="text-align:right;font-size:14px" disabled/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-4">
                <input type="text" name="isi_bbm_ke_ini" id="isi_bbm_ke_ini" class="form-control" style="text-align:right;font-size:14px" disabled/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>                
                </div>	
                
                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">Tanggal isi BBM</label>
                <div class="col-md-4 col-sm-4 col-xs-4">
                <input type="text" name="tgl_lalu" id="tgl_lalu" class="form-control" style="text-align:center;font-size:14px" disabled/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-4">
                <input type="text" name="tgl_input" id="tgl_input" class="form-control" style="text-align:center;font-size:14px" 
                value="<?php echo date("d-m-Y") ?>" maxlength="10" disabled/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>                
                </div>	

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4" id="clalu1"></label>
                <div class="col-md-4 col-sm-4 col-xs-4">
                <input type="text" name="hm_awal" id="hm_awal" class="form-control currency" onkeyup="hitung_hm(this.value)" style="text-align:right;font-size:14px;border-color:gold"/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-4">
                <input type="text" name="hm_ahir" id="hm_ahir" class="form-control currency" onkeyup="hitung_hm(this.value)" style="text-align:right;font-size:14px;border-color:gold" required/>
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>                
                </div>	                

                <div class="form-group row">
                <label class="control-label col-md-4 col-sm-4 col-xs-4">BBM Dikeluarkan/Diminta</label>
                <div class="col-md-4 col-sm-4 col-xs-4">
                <input type="text" name="bbm_ltr_lalu" id="bbm_ltr_lalu" class="form-control" style="text-align:right;font-size:14px;border-color:aqua" disabled/>                
                <span class="fa fa-user form-control-feedback right" aria-hidden="true"></span>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-4">
                <input type="text" name="fuel_aktual" id="fuel_aktual" class="form-control currency" onkeyup="hitung_hm(this.value)" style="text-align:right;font-size:14px;border-color:aqua" required/>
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
                                <button type="button" name="Tombol" id="Tombol" value="Tambah" onClick="simpan()" class="btn crud-submit btn-success">Request</button>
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
        <div id="view"></div>
        <hr>
                <div class="form-group row">
                <label class="control-label col-md-6 col-sm-6 col-xs-6">Selisih Hari</label>
                <div class="col-md-6 col-sm-6 col-xs-6">
                <input type="text" name="hari_rkm" id="hari_rkm" class="form-control" style="text-align:right;font-size:14px" disabled/>
                </div>              
                </div>	

                <div class="form-group row">
                <label class="control-label col-md-6 col-sm-6 col-xs-6"  id="crkm1"></label>
                <div class="col-md-6 col-sm-6 col-xs-6">
                <input type="text" name="total_hm" id="total_hm" class="form-control" style="text-align:right;font-size:14px" disabled/>
                </div>               
                </div>	
                
                <div class="form-group row">
                <label class="control-label col-md-6 col-sm-6 col-xs-6" id="crkm3"></label>
                <div class="col-md-6 col-sm-6 col-xs-6">
                <input type="text" name="rasio_kalibrasi" id="rasio_kalibrasi" class="form-control" style="text-align:right;font-size:14px" disabled/>
                </div>              
                </div>	

                <div class="form-group row">
                <label class="control-label col-md-6 col-sm-6 col-xs-6">Tgl Kalibrasi</label>
                <div class="col-md-6 col-sm-6 col-xs-6">
                <input type="text" name="tgl_rkm" id="tgl_rkm" class="form-control" style="text-align:center;font-size:14px" disabled/>
                </div>             
                </div>	                

                <div class="form-group row">
                <label class="control-label col-md-6 col-sm-6 col-xs-6">BBM Seharusnya</label>
                <div class="col-md-6 col-sm-6 col-xs-6">
                <input type="text" name="fuel_kalibrasi" id="fuel_kalibrasi" class="form-control currency" style="text-align:right;font-size:14px" disabled/>             
                </div>            
                </div>	

                <div class="form-group row">
                <label class="control-label col-md-6 col-sm-6 col-xs-6">Selisih BBM</label>
                <div class="col-md-6 col-sm-6 col-xs-6">
                <input type="text" name="selisih" id="selisih" class="form-control currency" onkeyup="hitung_hm(this.value)" style="text-align:right;font-size:14px" disabled/>
                <input type="hidden" name="rasio_aktual" id="rasio_aktual" class="form-control" style="text-align:right" disabled/>         
                </div>            
                </div>	     
                <br><br><br><br><br>           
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
    //$(function () {
    //    $("#tgl_input").datepicker({ changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy" });		
    //    $("#tgl_input").on('keydown', function (e) {
    //        IsNumeric(this, e.keyCode);
    //    });
    //    var isShift = false;
    //    var seperator = "-";
    //    function IsNumeric(input, keyCode) {
    //        if (keyCode == 16) { isShift = true; }
    //        //Allow only Numeric Keys.
    //        if (((keyCode >= 48 && keyCode <= 57) || keyCode == 8 || keyCode <= 37 || keyCode <= 39 || (keyCode >= 96 && keyCode <= 105)) && isShift == false) {
    //            if ((input.value.length == 2 || input.value.length == 5) && keyCode != 8) {
    //                input.value += seperator;
    //            }
    //            return true;
    //        }else{
    //            return false;
    //        }
    //    };
    //});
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
			data : 'region=' + $('#region_traksi').val() ,
			success : function(data){
				$('#estate').html(data);		 
			} 
		});	
	}	
</script>

<script type="text/javascript">
$(document).ready(function(){	 				
$('#kalibrasi').on('show.bs.modal',function(e){ modal_kalibrasi(); }); 
	$("#traksi").change(function(){		
		$.ajax({
			type : 'get',
			url : 'proses/option-io.php',
			data : 'traksi=' + $(this).val() ,
			success : function(data){ $('#no_io').html(data); } 
		}); 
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
			} 
		});			
		//showTable();								
	});	
	
	$("#estate").change(function(){
		$.ajax({
			type : 'get',
			url : 'proses/cari-region.php',
			data : 'estate=' + $(this).val() ,
			success : function(data){
				$('#region').val('');	
				cari_lagi_region(data);			 
			} 
		}); 
        $.ajax({
			type : 'get',
			url : 'proses/option-karyawan.php',
			// data : 'nik=' + $("#nik").val() + '&traksi=' + $("#traksi").val() + '&estate=' + $("#estate").val() ,
            data : 'nik=' + $("#nik").val() + '&region=' + $("#region_traksi").val() ,
			success : function(data){
                $('#nik, #driver2').val('');
                $('#driver').html(data);
            } 
		});
	});

	$("#driver").change(function(){
        all = $("#driver").val().split(' - ');
        $('#nik').val(all[0]);
		$('#driver2').val(all[1]);
	});
	$("#no_io").change(function(){
        $.ajax({
			type : 'get',
			url : 'proses/option-karyawan.php',
			// data : 'nik=' + $("#nik").val() + '&traksi=' + $("#traksi").val() + '&estate=' + $("#estate").val() ,
            data : 'nik=' + $("#nik").val() + '&region=' + $("#region_traksi").val() ,
			success : function(data){
                $('#nik, #driver2').val('');
                $('#driver').html(data);
            } 
		});


		$.ajax({
			type : 'get',
			url : 'proses/option-gkp.php',
			data : 'io=' + $(this).val() ,
			success : function(data){ 
				$('#kelompok').val(data);
				if($('#kelompok').val()=='ABR' || $('#kelompok').val()=='LYN'){
					$("#clalu1, #cini1").html('HM'); //HM saat isi BBM
					$("#clalu2, #cini2, #crkm2").html('HM');
					$("#crkm1").html('Selisih HM');
					$("#crkm3").html('Rasio Kalibrasi LTR/HM');
				}else{
					$("#clalu1, #cini1").html('KM'); //KM saat isi BBM
					$("#clalu2, #cini2, #crkm2").html('KM');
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
		$.ajax({
			type : 'get',
			url : 'proses/option-lalu-bbm-ke.php',
			data : 'io=' + $(this).val() + '&traksi=' + $("#traksi").val() ,
			success : function(data){ 
				$('#isi_bbm_ke_lalu').val(data);
				$('#isi_bbm_ke_ini').val( Number(data)+1 );
			} 
		});
		$.ajax({
			type : 'get',
			url : 'proses/option-lalu-liter.php',
			data : 'io=' + $(this).val() + '&traksi=' + $("#traksi").val() ,
			success : function(data){ $('#bbm_ltr_lalu').val(data); } 
		});
		$.ajax({
			type : 'get',
			url : 'proses/option-lalu-spbu.php',
			data : 'io=' + $(this).val() + '&traksi=' + $("#traksi").val() ,
			success : function(data){ $('#spbu_lalu').val(data); } 
		});
		$.ajax({
			type : 'get',
			url : 'proses/option-lalu-tgl.php',
			data : 'io=' + $(this).val() + '&traksi=' + $("#traksi").val() ,
			success : function(data){ $('#tgl_lalu').val(data); } 
		});			
		$.ajax({
			type : 'get',
			url : 'proses/option-rasio.php',
			data : 'io=' + $(this).val() + '&traksi=' + $("#traksi").val() ,
			success : function(data){$('#rasio_kalibrasi').val(data); } 
		}); 
		$.ajax({
			type : 'get',
			url : 'proses/option-tgl.php',
			data : 'io=' + $(this).val() + '&traksi=' + $("#traksi").val() ,
			success : function(data){$('#tgl_rkm').val(data); } 
		});													
		$.ajax({
			type : 'get',
			url : 'proses/option-hm-akhir.php',
			data : 'io=' + $(this).val() + '&traksi=' + $("#traksi").val() ,
				success : function(data){
					if(data==''){
						//$('#hm_awal').removeAttr("disabled");
						$('#hm_awal').val(data);
					}else{
						//$('#hm_awal').attr("disabled","disabled");
						$('#hm_awal').val(data);
					}
				} 
		}); 					
        $.ajax({
            type : 'get',
            url : 'proses/cari-selisih-hari.php',
            data : 'tgl_lalu=' + $('#tgl_lalu').val() + '&tgl_input=' + $('#tgl_ini').val() ,
            success : function(data){ $('#hari_rkm').val(data); } 
        });
	showTable();									
	});	
	//=================================	
});
</script>
<script type="text/javascript">
window.onload = function(){
    if( $("#traksi2").val() == '-Pilih-'){
        $("#traksi").attr("required", "true");
        $('#traksi').removeAttr("disabled");  
    }else{
        $("#traksi").attr('disabled', 'disabled');
        $("#traksi").attr("required", "false");
    }				
}


	function hitung_hm(){		
		var hm_awal = $('#hm_awal').val().replace(".", "").replace(".", "");
		var hm_ahir = $('#hm_ahir').val().replace(".", "").replace(".", "");
		var fuel_kalibrasi = $('#fuel_kalibrasi').val().replace(".", "").replace(".", "");
		var fuel_aktual = $('#fuel_aktual').val().replace(".", "").replace(".", "");
		var rasio_kalibrasi = $('#rasio_kalibrasi').val();
		var total_hm = Number(hm_ahir)-Number(hm_awal);
		var selisih = fuel_aktual-fuel_kalibrasi;
				$('#total_hm').val(total_hm);
				
				$('#selisih').val( (fuel_aktual-(total_hm/rasio_kalibrasi)) );	
				if($('#kelompok').val()=='ABR' || $('#kelompok').val()=='LYN'){
					$('#rasio_aktual').val( (fuel_aktual/total_hm) );
				}else{
					$('#rasio_aktual').val( (total_hm/fuel_aktual) );
				}
					$('#fuel_kalibrasi').val( (total_hm/rasio_kalibrasi) );
	}

	function Rp(angka){
        var rupiah = '';    
        var angkarev = angka.toString().split('').reverse().join('');
        for(var i = 0; i < angkarev.length; i++) 
        if(i%3 == 0) rupiah += angkarev.substr(i,3)+'.'; 
        return rupiah.split('',rupiah.length-1).reverse().join('');
	}


function simpan(){
	var total_hm = $('#total_hm').val().replace(".", "").replace(".", "");	
if(	$('#rasio_kalibrasi').val()=='' || $('#rasio_kalibrasi').val()==0 ){
	alert('Tidak ada kalibrasi pada unit : ' + $('#no_io').val() );
}else if( $('#estate').val()==''){
	$('#estate').focus();
}else if( $('#no_io').val()==''){
	$('#no_io').focus();
}else if( $('#traksi').val()==''){ 	
	$('#traksi').focus();
}else if( $('#driver').val()==''){ 	
	$('#driver').focus();
}else if( $('#spbu_ini').val()==''){ 	
	$('#spbu_ini').focus();	
}else if( $('#keperluan').val()==''){ 	
	$('#keperluan').focus();		
}else if( $('#hm_awal').val()==''){ 	
	$('#hm_awal').focus();
}else if( $('#hm_ahir').val()==''){ 	
	$('#hm_ahir').focus();
}else if( total_hm < 0){ 	
	alert('KM Akhir Lebih Kecil dari KM Awal...');
	$('#hm_ahir').focus();	
}else if( $('#fuel_aktual').val()==''){ 	
	$('#fuel_aktual').focus();	
}else{
	var checkstr =  confirm('Simpan No IO : ' + $('#no_io').val() + '?');
    if(checkstr == true){	
		var d = new Date(); 
		$('#id').removeAttr("disabled");
		$('#no_io').removeAttr("disabled");
		$('#hm_awal').removeAttr("disabled");
		$('#total_hm').removeAttr("disabled");
		$('#fuel_kalibrasi').removeAttr("disabled");
		$('#rasio_kalibrasi').removeAttr("disabled");
		$('#fuel_aktual').removeAttr("disabled");
		$('#rasio_aktual').removeAttr("disabled");
		$('#traksi').removeAttr("disabled");
		$('#tgl_rkm').removeAttr("disabled");	
        var tgl_create = d.getFullYear() + "/" + d.getMonth()  + "/" + d.getDate() + " "  + d.getHours() + ":"  + d.getMinutes() + ":" + d.getSeconds();				
			$.ajax({
				type : 'get',
				url : 'proses/simpan-out.php',
				data : 	"id=" + $('#id').val() + 
						"&no_io=" + $('#no_io').val() + 				
						"&no_bon=" + $('#no_bon').val() + 
						"&tgl_create=" + $('#tgl_input').val() + 
						"&tgl_input=" + $('#tgl_input').val() + 
						"&kelompok=" + $('#kelompok').val() +
						"&nik=" + $('#nik').val() + 
						"&driver=" + $('#driver2').val() + 
                        "&hm_awal=" + $('#hm_awal').val() + 
                        "&hm_ahir=" + $('#hm_ahir').val() +  
                        "&total_hm=" + $('#total_hm').val() + 
                        "&traksi=" + $('#traksi').val() + 					   	 
                        "&fuel_kalibrasi=" + $('#fuel_kalibrasi').val() + 
                        "&fuel_manual=" + $('#fuel_aktual').val() +
                        "&fuel_driver=" + 
                        "&rasio_kalibrasi=" + $('#rasio_kalibrasi').val() +
                        "&pengisian_ke=" + $('#pengisian_ke').val() + 
                        "&region=" +
                        "&traksi=" +
                        "&estate=" + 
                        "&keterangan=" + $('#keterangan').val() +					   	 
                        "&spbu=" + $('#spbu_ini').val() + 
                        "&reservasi=" +
                        "&terakhir_kalibrasi=" + $('#tgl_rkm').val() +
						"&foto_km=" +
						"&keperluan=" + $('#keperluan').val(), 
				success : function(data){ location.reload(true); } 
			}); 
    }else{
        return false;
    }	
    }
}
</script>