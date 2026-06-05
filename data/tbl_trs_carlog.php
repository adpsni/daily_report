<?php if(isset($_GET['c'])==1){include 'conn.php'; }else{include 'index.php';}  include 'fungsi.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    	</script>  ';
$time_sekarang = time();	     
if($user_name=='Administrator' or $user_name=='Admin'){$balik = 'BGA';}
elseif(substr($user_name,0,3)=='REG' or substr($user_name,0,3)=='Are' or substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
$balik = $user_name;}else{$balik = '';}
if(isset($_GET['pu'])==''){$pu = $balik;}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='TRAKSI')  ");	
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;} 
if(isset($_GET['lap'])==''){$lap = 1; $lap2='PER TANGGAL';}else{
$lap = $_GET['lap'];
if($lap==1){$lap2='PER TANGGAL'; }
elseif($lap==2){$lap2='PER KENDARAAN';}
elseif($lap==3){$lap2='PER DRIVER/OPERATOR';}
elseif($lap==4){$lap2='PER ACTIVITY';}
} 
	
if(isset($_GET['pi'])==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = date("d-m-Y",strtotime($_GET['pi']));}
if(isset($_GET['pkj'])==''){$pkj = '';}else{$pkj = $_GET['pkj'];}

$w0 = substr($pi,0,2);
$w1 = substr($pl,0,2);
$xb0 = substr($pi,3,2); $xb1 = substr($pl,3,2);
$thn1 = substr($pi,6,4); $thkt = substr($pl,6,4); 
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($w1,0,1)==0){$ptg2 = 'tgl'.substr($w1,1);}else{$ptg2 = 'tgl'.$w1;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
if(substr($xb1,0,1)==0){$blkt = substr($xb1,1);}else{$blkt = $xb1;}
$bln = date('m', strtotime('-0 month', strtotime( $pi )));
if(substr($bln,0,1)==0){$bln2 = substr($bln,1);}else{$bln2 = $bln;}

//$tsdhi = sdhi($w0);
//$sbl = sdbl($bln1);

 ?>
<script src="../select2/jquery.min.js"></script>
<link rel="stylesheet" href="../select2/select2.min.css">
<script src="../select2/select2.min.js"></script>  
<main id="main" class="main">
<div class="pagetitle">
<?php 
$nf = str_replace("/daily_report/data/","",$_SERVER['PHP_SELF']);
$nf2 = str_replace(".php","",$nf);
$sld = mysqli_query($conn, "SELECT * FROM db_menu where file_link='$nf2' ");
while ($sl = mysqli_fetch_array($sld)){ $hrdku = $sl['head']; }
if(isset($_GET['c'])==1){ 
include 'slide_war_room.php'; 
echo ' 
<h1 style="font-family:Bernard MT Condensed; text-align:center">
<button class="btn btn-info" onclick="plus()"><i class="bi bi-zoom-in"></i> +</button>
 '.$hrdku.'
<button class="btn btn-info" onclick="minus()"><i class="bi bi-zoom-out"></i> --</button> </h1>';
}else{
echo '<h1>'.$hrdku.'</h1>'; } ?>
</div>

<?php if(isset($_GET['c'])==1){ }else{?>
<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputpu">Unit</span>
                    <select name="pu" id="pu" class="form-select" style="width:75%">
                    <option value="<?php echo $pu ?>"  selected><?php echo uk($pu) ?></option>
                    <?php if($user_name=='Administrator' or $user_name=='Admin'){
                    $q2 = mysqli_query($conn,"select * from db_region where em='BGA' or em='REGION' or em='TRAKSI' ");
                    }elseif(substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
                    $q2 = mysqli_query($conn,"select * from db_region where (lokasi='$user_name' and (rank='LOK' or rank='REG' or rank='AREA' or rank='TRAKSI' )) ");
                    }elseif(substr($user_name,0,3)=='REG'){
                    $q2 = mysqli_query($conn,"select * from db_region where (rg='$user_name' and (rank='REG' or rank='AREA' or rank='TRAKSI' )) ");
                    }elseif(substr($user_name,0,3)=='Are'){
                    $q2 = mysqli_query($conn,"select * from db_region where (ar='$user_name' and (rank='AREA' or rank='TRAKSI' )) ");}
                    while ($data = mysqli_fetch_array($q2)) {
                    if($pu == $data['nama_region']){ $f = 'disabled';}else{$f = '';}
                    echo "<option value=".$data['nama_region']." $f>".uk($data['nama_region'])."</option>"; } ?>
                    </select>                    
                  </div>
                </div>  
                                

                <div class="col-md-3">
                  <div class="input-group">
                    <span class="input-group-text" id="inputlap">Laporan</span>
                    <select name="lap" id="lap" class="form-select" aria-describedby="inputGroupPrepend2">
                    <option value="<?php echo $lap ?>"  selected><?php echo $lap2 ?></option>
                    <option value="1" <?php if($lap == 1){ echo 'disabled';}else{echo '';} ?>>PER TANGGAL</option>
                    <option value="2" <?php if($lap == 2){ echo 'disabled';}else{echo '';} ?>>PER KENDARAAN</option>
                    <option value="3" <?php if($lap == 3){ echo 'disabled';}else{echo '';} ?>>PER DRIVER/OPERATOR</option>
                    <option value="4" <?php if($lap == 4){ echo 'disabled';}else{echo '';} ?>>PER ACTIVITY</option>
                    </select>                    
                   </div>
                </div> 
				

                <div class="col-md-2" id="satu">
                  <div class="input-group">
                    <span class="input-group-text" id="satu">Tanggal</span>
                    <input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
                  </div>
                </div>

                
              
                <div class="col-md-3" id="dua">
                  <div class="input-group">
                    <span class="input-group-text" id="dua">Pilih</span>
                    
                    <select name="io" id="io" class="form-select" aria-describedby="inputGroupPrepend2">
                    <option value="<?php echo $no_io ?>"  selected><?php echo $no_io ?></option>
                    <?php 
                    $q2 = mysqli_query($conn_carlog,"select * from db_carlog where month(tgl)='$bln' and year(tgl)='$thn1' group by no_io ");
                    while ($data = mysqli_fetch_array($q2)) {	
                    if($no_io == $data['no_io']){ $f = 'disabled';}else{$f = '';}
                    echo "<option value=".$data['no_io']." $f>".$data['no_io']."</option>";  } ?>
                    </select>             
                 
                    <select name="driver" id="driver" class="form-select" aria-describedby="inputGroupPrepend2">
                    <option value="<?php echo $driver ?>"  selected><?php echo $driver ?></option>
                    <?php 
                    $q2 = mysqli_query($conn_carlog,"select * from db_carlog where month(tgl)='$bln' and year(tgl)='$thn1' group by driver ");
                    while ($data = mysqli_fetch_array($q2)) {	
                    if($driver == $data['driver']){ $f = 'disabled';}else{$f = '';}
                    echo "<option value=".$data['driver']." $f>".$data['driver']."</option>";  } ?>
                    </select>   

                    <select name="pkj" id="pkj" class="form-select" aria-describedby="inputGroupPrepend2">
                    <option value="<?php echo str_replace(" ","_",$pkj) ?>"  selected><?php echo $pkj ?></option>
                    <?php 
                    $q2 = mysqli_query($conn_carlog,"select * from db_carlog where month(tgl)='$bln' and year(tgl)='$thn1' group by keperluan,sat order by keperluan,sat ");
                    while ($data = mysqli_fetch_array($q2)) {	
                    if($driver == $data['keperluan']){ $f = 'disabled';}else{$f = '';}
                    echo "<option value=".str_replace(" ","_",$data['keperluan'])."^".$data['sat']." $f>".$data['keperluan']." (".$data['sat'].")</option>";  } ?>
                    </select>   
                                          
                  </div>
                </div>
                                      
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Export</span>
                    <select id="export" class="form-select" aria-describedby="inputGroupPrepend2" >
                    <option value="" selected>--</option>
                    <option value="1">Indonesia</option>
                    <option value="2">English</option>
                    </select>   
                    <span class="input-group-text" id="inputGroupPrepend2">
                    <a id="download" name="download"><img src="../img/excel-icon.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>               
                  </div>
                </div>                
                
              </form>
</div></div>   
<?php } ?>

<link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css"/>
<script type="text/javascript" src="DataTables/datatables.min.js"></script>  
                                             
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
                                       
<section class="section">
<div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-body">

<div class="table-responsive"> 
<div id="contents-table"></div>      
</div>
</div></div></div>
</div></section>

<script type="text/javascript">
window.onload = function(){
		var kel = $('#lap').val();
		$('#pi').show(); $('#dua').hide(); //$('#io').hide(); $('#driver').hide();
		//if(kel == 1){
		//	$('#pi').show(); $('#pkj').hide(); $('#io').hide(); $('#driver').hide(); $('#satu').hide(); 
		//}else if(kel == 2){	   
		//	$('#io').show(); $('#pkj').hide(); $('#pi').hide(); $('#driver').hide(); $('#satu').hide();
		//}else if(kel == 3){	   
		//	$('#driver').show(); $('#pkj').hide(); $('#pi').hide(); $('#io').hide(); $('#satu').hide();
		//}else if(kel == 4){	   
		//	$('#pkj').show(); $('#driver').hide(); $('#io').hide(); $('#pi').show(); $('#satu').hide();
		//}else if(kel == 5){	   
		//	$('#pkj').hide(); $('#driver').hide(); $('#io').hide(); $('#pi').hide(); $('#satu').hide();
		//}				

		if( $('#pi').val() ==! ''){
			pilih = $('#pi').val();
		}else if( $('#io').val() ==! ''){
			pilih = $('#io').val();
		}else if( $('#driver').val() ==! ''){
			pilih = $('#driver').val();
		}else if( $('#pkj').val() ==! ''){
			pilih = $('#pkj').val();			
		}
		
		  $.ajax({
            url : 'link/table-carlog.php',
            type: "get",
			//cache: false,
            data : 'kode=tgl&pu=' + $('#pu').val() + '&pilih=' + pilih ,
            success: function(data){
               //reload_table();//$('#contents').html(data);
			   //alert( $('#pu').val() + pilih );
            } });
					
}
$(document).ready(function(){
	$("#lap").change(function(){
		var kel = $('#lap').val();

		if(kel == 1){
			$('#io').val(''); $('#driver').val(''); $('#pkj').val('');
			$('#pi').show(); $('#pkj').hide(); $('#io').hide(); $('#driver').hide();  $('#satu').show(); $('#dua').hide();
		}else if(kel == 2){	   
			$('#pi').val(''); $('#pkj').val(''); $('#driver').val('');
			$('#io').show(); $('#pkj').hide(); $('#pi').hide(); $('#driver').hide(); $('#satu').hide(); $('#dua').show();
		}else if(kel == 3){	 
			$('#pi').val(''); $('#io').val(''); $('#pkj').val(''); 
			$('#driver').show(); $('#pkj').hide(); $('#pi').hide(); $('#io').hide(); $('#satu').hide(); $('#dua').show();
		}else if(kel == 4){	 
			$('#driver').val(''); $('#io').val(''); //$('#pi').val(''); 
			$('#pkj').show(); $('#pi').show(); $('#driver').hide(); $('#io').hide(); $('#satu').show(); $('#dua').show();			
		}
		if( $('#pi').val() ==! ''){
			pilih = $('#pi').val();
		}else if( $('#io').val() ==! ''){
			pilih = $('#io').val();
		}else if( $('#driver').val() ==! ''){
			pilih = $('#driver').val();
		}else if( $('#pkj').val() ==! ''){
			pilih = $('#pkj').val();			
		}

		  $.ajax({
            url : 'link/table-carlog.php',
            type: "get",
			//cache: false,
            data : 'kode=tgl&pu=' + $('#pu').val() + '&pilih=' + pilih ,
            success: function(data){
				$('#contents-table').html(data);
            } });
});
	$("#io").change(function(){
		$('#pi').val('');
		$('#pkj').val('');
		$('#driver').val('');	
		  $.ajax({
            url : 'link/table-carlog.php',
            type: "get",
			//cache: false,
            data : 'kode=noi&pu=' + $('#pu').val() + '&pilih=' + $('#io').val() ,
            success: function(data){
				$('#contents-table').html(data);
            } });			
	});	
	$("#pi").change(function(){
		$('#io').val('');
		//$('#pkj').val('');
		$('#driver').val('');
		  $.ajax({
            url : 'link/table-carlog.php',
            type: "get",
			//cache: false,
            data : 'kode=tgl&pu=' + $('#pu').val() + '&pilih=' + $('#pi').val() ,
            success: function(data){
				$('#contents-table').html(data);
				//table.ajax.reload(null,false);
            } });			
	});	
	$("#driver").change(function(){
		$('#io').val('');
		$('#pi').val('');	
		$('#pkj').val('');
		  $.ajax({
            url : 'link/table-carlog.php',
            type: "get",
			//cache: false,
            data : 'kode=drv&pu=' + $('#pu').val() + '&pilih=' + $('#driver').val() ,
            success: function(data){
               $('#contents-table').html(data);
            } });			
	});	
	$("#pkj").change(function(){
		$('#io').val('');
		//$('#pi').val('');
		$('#driver').val('');
		if( $('#pi').val()==''){
		$('#pi').focus();
		}else{
		  $.ajax({
            url : 'link/table-carlog-activity.php',
            type: "get",
			//cache: false,
            data : 'pu=' + $('#pu').val() + '&pkj=' + $('#pkj').val() + '&tgl=' + $('#pi').val() ,
            success: function(data){
               $('#contents-table').html(data);
            } });	
		}
	});				 	
});	
</script>
<script type="text/javascript">
$(document).ready(function(){
	$('#download').click(function () {
	f = document.getElementById('export').value;
	n = document.getElementById('lap').value;
	
	var kel = $('#lap').val();
	if(kel == 1){
		pilih = $('#pi').val(); kode = 'tgl';
	}else if(kel == 2){	   
		pilih = $('#io').val(); kode = 'noi';
	}else if(kel == 3){	 
		pilih = $('#driver').val(); kode = 'drv';
	}else if(kel == 4){	 
		pilih = $('#pkj').val();		
	}
				
		if(f==''){
		alert('Pilih versi Download');
		}else{
			if(n == 4){  
				var url = "../Excel/excel_tbl_carlog_activity?pu=" + $('#pu').val() + "&pkj=" + $('#pkj').val() + "&tgl=" + $('#pi').val() + "&ep=" + f;	
			}else{ 
				var url = "../Excel/excel_tbl_carlog?kode=" + kode + "&pu=" + $('#pu').val() + "&pilih=" + pilih + "&ep=" + f;
			}	
		window.location.href = url;
		}	
	}); 

				    var table = $('#example').DataTable( {
						"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
						"iDisplayLength": 50,
						//responsive: true,
						//paging: false,	   		
						bSort: false,fixedColumns: true,
						fixedColumns: {left: 1 },		
						fixedHeader: {header: true, footer: true}
					});	
});
</script>

    
<style>
.parent{cursor:pointer}
</style>
<script>
$(document).ready(function(){	
      $('table.table').each(function() {
        var $table = $(this);
        $table.find('.parent').click(function() {
            $(this).nextUntil('.parent').toggle(); // must use jQuery 1.4 for nextUntil() method
            
    });
         
        var $childRows = $table.find('tbody tr').not('.parent').hide();
        $table.find('button.hide').click(function() {
            $childRows.hide();
        });
        $table.find('button.show').click(function() {
            $childRows.show();
        });
          
    });
});
</script>
<link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
<style type="text/css">div.ui-datepicker{font-size:12px; text-align:center; }</style> 
<script type="text/javascript">
	$(document).ready(function(){		
	$("#pi, #pa").datepicker({
	  buttonImageOnly: true, changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy"});
	})
</script>
    