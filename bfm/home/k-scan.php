<?php include 'home.php'; ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="author" content="ZXing for JS">

<link rel="stylesheet" rel="preload" as="style" onload="this.rel='stylesheet';this.onload=null" href="https://fonts.googleapis.com/css?family=Roboto:300,300italic,700,700italic">
<link rel="stylesheet" rel="preload" as="style" onload="this.rel='stylesheet';this.onload=null" href="https://unpkg.com/normalize.css@8.0.0/normalize.css">
<link rel="stylesheet" rel="preload" as="style" onload="this.rel='stylesheet';this.onload=null" href="https://unpkg.com/milligram@1.3.0/dist/milligram.min.css">

<main id="main" class="main">
<div class="pagetitle"></div>

<section class="section">
<div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-body">
<h5 class="card-title" style="text-align:center">BFS [BGA FUEL SISTEM] Mobile</h5>
<!-- -->


<!-- -->

<center>
    <div>
        <button id="startButton">Scan</button>
		<button id="resetButton">Reset</button>
    </div>

    <div id="kamera">
        <video id="video" width="150" height="200" style="border: 1px solid gray"></video>
    </div>
</center>


    <div id="sourceSelectPanel">
		<div class="row mb-3">
        <label for="sourceSelect">Change video source:</label>
        <div class="col-sm-9">
			<select id="sourceSelect" style="max-width:400px" style="font-size:16px" class="form-control">
			</select>
        </div></div>
    </div>

<div class="row mb-3">
<label for="id" class="col-sm-2 col-form-label">ID</label>
<div class="col-sm-9">
<input type="text" name="id" id="id" style="font-size:16px" class="form-control" readonly>
</div></div>

<div class="row mb-3">
<label for="traksi" class="col-sm-2 col-form-label">Traksi</label>
<div class="col-sm-9">
<input type="text" name="traksi" id="traksi" class="form-control" style="font-size:16px" readonly> 
</div></div>
                
<div class="row mb-3">
<label for="spbu" class="col-sm-2 col-form-label">SPBU</label>
<div class="col-sm-9">
<select id='spbu' name='spbu' class='form-select' style="text-align:left;font-size:16px" reqiured>
<?php if($spbu=='-Pilih-'){ ?>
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
<option value="<?php echo $spbu ?>" selected><?php echo $spbu ?></option>
<?php } ?>
</select>
</div></div>

<div class="row mb-3">
<label for="no_io" class="col-sm-2 col-form-label">Nomor IO</label>
<div class="col-sm-9">
<input type="text" name="no_io" id="no_io" class="form-control" style="font-size:16px" readonly> 
</div></div>

<div class="row mb-3">
<label for="nik" class="col-sm-2 col-form-label">NIK</label>
<div class="col-sm-9">
<input type="text" name="nik" id="nik" class="form-control" style="font-size:16px" readonly> 
</div></div>

<div class="row mb-3">
<label for="driver" class="col-sm-2 col-form-label">Driver/Operator</label>
<div class="col-sm-9">
<input type="text" name="driver" id="driver" class="form-control" style="font-size:16px" readonly> 
</div></div>

<div class="row mb-3">
<label for="bbm_bon" class="col-sm-2 col-form-label">Permintaan BBM (Bon)</label>
<div class="col-sm-9">
<input type="text" name="bbm_bon" id="bbm_bon" class="form-control currency" style="font-size:16px" readonly> 
</div></div>

<div class="row mb-3">
<label for="bbm_aktual" class="col-sm-2 col-form-label">BBM Dikeluarkan Petugas SPBU</label>
<div class="col-sm-9">
<input type="text" name="bbm_aktual" id="bbm_aktual" class="form-control currency" style="font-size:16px" required> 
</div></div>   

<div class="row mb-3">
<label for="keterangan" class="col-sm-2 col-form-label">Keterangan</label>
<div class="col-sm-9">
<textarea class="form-control" id="keterangan" name="keterangan" style="height:60px;font-size:16px" required/></textarea>
</div></div>         
<hr>

    <div class="form-group" align="right">
    <div class="col-sm-12">
	<button type="button" name="Tombol" id="Tombol" value="Tambah" onClick="simpan()" class="btn crud-submit btn-success">Simpan</button>
	</div></div>

    </section>

    <footer class="footer">
    <section class="container">
		
    </section>
    </footer>

</main>


</div></div></div>
</div></section> 
<script type="text/javascript" src="https://unpkg.com/@zxing/library@latest/umd/index.min.js"></script> 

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
				location.reload(true); 
				
				} 
			}); 
    }else{
		return false;
    }	
}
}
</script>  
<script>
    window.addEventListener('load', function () {
    let selectedDeviceId;
    const codeReader = new ZXing.BrowserMultiFormatReader()
    console.log('ZXing code reader initialized')
    codeReader.listVideoInputDevices()
        .then((videoInputDevices) => {
        const sourceSelect = document.getElementById('sourceSelect')
        selectedDeviceId = videoInputDevices[2].deviceId
		//=========================================
			if (videoInputDevices.length >= 1) {
				videoInputDevices.forEach((element) => {
				const sourceOption = document.createElement('option')
				sourceOption.text = element.label
				sourceOption.value = element.deviceId
				sourceSelect.appendChild(sourceOption)
				})
	
				sourceSelect.onchange = () => {
				selectedDeviceId = sourceSelect.value;
				};
	
				const sourceSelectPanel = document.getElementById('sourceSelectPanel')
				sourceSelectPanel.style.display = 'block'
			}
		//=========================================
        document.getElementById('startButton').addEventListener('click', () => {
            codeReader.decodeFromVideoDevice(selectedDeviceId, 'video', (result, err) => {
            if (result) {
                console.log(result)
				document.getElementById('id').value = result.text;
					$.ajax({
						type : 'GET', url : 'proses/scan-io.php', data : 'id=' + document.getElementById('id').value,
						success : function(data){ document.getElementById('no_io').value = data; } 
					}); 
					$.ajax({
						type : 'GET', url : 'proses/scan-traksi.php', data : 'id=' + document.getElementById('id').value,
						success : function(data){ document.getElementById('traksi').value = data; } 
					}); 
					$.ajax({
						type : 'GET', url : 'proses/scan-nik.php', data : 'id=' + document.getElementById('id').value,
						success : function(data){ document.getElementById('nik').value = data; } 
					}); 
					$.ajax({
						type : 'GET', url : 'proses/scan-driver.php', data : 'id=' + document.getElementById('id').value,
						success : function(data){ document.getElementById('driver').value = data; } 
					}); 									
					$.ajax({
						type : 'GET', url : 'proses/scan-bbm-bon.php', data : 'id=' + document.getElementById('id').value,
						success : function(data){ document.getElementById('bbm_bon').value = data; } 
					});	
					$.ajax({
						type : 'GET', url : 'proses/scan-bbm-out.php', data : 'id=' + document.getElementById('id').value,
						success : function(data){ 
						document.getElementById('bbm_aktual').value = data; 				
						//========================================
						if( data > '' ){
							alert('BBM Sudah Pernah Dikeluarkan.....');
							document.getElementById('id').value = '';
							document.getElementById('no_io').value = '';
							document.getElementById('nik').value = '';
							document.getElementById('driver').value = '';
							document.getElementById('bbm_bon').value = '';
							document.getElementById('bbm_aktual').value = '';
							document.getElementById('keterangan').value = '';
							document.getElementById('traksi').value = '';
						}else{
							codeReader.reset()	
						}
						//========================================	
						} 
					});	
					codeReader.reset()
				//========================================							
            }
            if (err && !(err instanceof ZXing.NotFoundException)) {
                console.error(err)
                document.getElementById('id').textContent = err
            }
            })
            console.log(`Started continous decode from camera with id ${selectedDeviceId}`)
        })
		//=====================================
        document.getElementById('resetButton').addEventListener('click', () => {
            codeReader.reset()
            document.getElementById('id').value = '';
			//document.getElementById('no_io').value = '';
			//document.getElementById('nik').value = '';
			//document.getElementById('driver').value = '';
			//document.getElementById('bbm_bon').value = '';
			//document.getElementById('bbm_aktual').value = '';
			//document.getElementById('keterangan').value = '';
			//document.getElementById('traksi').value = '';			
            console.log('Reset.')
        })
		//=====================================
        })
        .catch((err) => {
			console.error(err)
        })
    })
</script>

</body>

</html>