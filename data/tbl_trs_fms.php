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
if($lap==1){$lap2='PER TANGGAL'; }elseif($lap==2){$lap2='PER KENDARAAN';}
} 
	
if(isset($_GET['pi'])==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = date("d-m-Y",strtotime($_GET['pi']));}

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
                    <span class="input-group-text" id="inputGroupPrepend2">Unit</span>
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
                    <span class="input-group-text" id="inputGroupPrepend2">Laporan</span>
                    <select name="lap" id="lap" class="form-select" aria-describedby="inputGroupPrepend2">
                    <option value="<?php echo $lap ?>"  selected><?php echo $lap2 ?></option>
                    <option value="1" <?php if($lap == 1){ echo 'disabled';}else{echo '';} ?>>PER TANGGAL</option>
                    <option value="2" <?php if($lap == 2){ echo 'disabled';}else{echo '';} ?>>PER KENDARAAN</option>
                    </select>                    
                   </div>
                </div> 
                                    
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Pilih</span>
                    <input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
                    
                    <select name="io" id="io" class="form-select" aria-describedby="inputGroupPrepend2">
                    <option value="<?php echo $no_io ?>"  selected><?php echo $no_io ?></option>
                    <?php 
                    $q2 = mysqli_query($conn,"select * from db_fms where month(tgl)='$bln' and year(tgl)='$thn1' group by no_io ");
                    while ($data = mysqli_fetch_array($q2)) {	
                    if($no_io == $data['no_io']){ $f = 'disabled';}else{$f = '';}
                    echo "<option value=".$data['no_io']." $f>".$data['no_io']."</option>";  } ?>
                    </select>             
                                          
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
<div id="list_laporan"></div>
</div>
</div></div></div>
</div></section>

<script type="text/javascript">
window.onload = function(){
		var kel = $('#lap').val();
		if(kel == 1){
			$('#pi').show(); $('#io').hide(); //$('#dtl').classList.add("col-md-2"); 
		}else if(kel == 2){	   
			$('#io').show(); $('#pi').hide(); //$('#dtl').classList.add("col-md-2");
		}		

		if( $('#pi').val() ==! ''){
			pilih = $('#pi').val();
		}else if( $('#io').val() ==! ''){
			pilih = $('#io').val();		
		}
		
		  $.ajax({
            url : 'link/table-fms.php',
            type: "get",
            data : 'kode=tgl&pu=' + $('#pu').val() + '&pilih=' + pilih ,
            success: function(data){
               $('#list_laporan').html(data);
            } });
					
}
$(document).ready(function(){
	$("#lap").change(function(){
		var kel = $('#lap').val();
		
		if(kel == 1){
			$('#io').val('');
			$('#pi').show(); $('#io').hide();
		}else if(kel == 2){	   
			$('#pi').val('');
			$('#io').show(); $('#pi').hide();		
		}
		if( $('#pi').val() ==! ''){
			pilih = $('#pi').val();
		}else if( $('#io').val() ==! ''){
			pilih = $('#io').val();			
		}
          //window.location = "tbl_trs_carlog.php?pu=" + pu + "&kel=" + kel + "&pilih=" + pilih;	
		  $.ajax({
            url : 'link/table-fms.php',
            type: "get",
            data : 'kode=tgl&pu=' + $('#pu').val() + '&pilih=' + pilih ,
            success: function(data){
               $('#list_laporan').html(data);
            } });
});
	$("#io").change(function(){
		$('#pi').val('');
		  $.ajax({
            url : 'link/table-fms.php',
            type: "get",
            data : 'kode=noi&pu=' + $('#pu').val() + '&pilih=' + $('#io').val() ,
            success: function(data){
               $('#list_laporan').html(data);
            } });			
	});	
	$("#pi").change(function(){
		$('#io').val('');
		  $.ajax({
            url : 'link/table-fms.php',
            type: "get",
            data : 'kode=tgl&pu=' + $('#pu').val() + '&pilih=' + $('#pi').val() ,
            success: function(data){
               $('#list_laporan').html(data);
            } });			
	});			 	
});	
</script>
<script type="text/javascript">
$(document).ready(function(){
$('#download').click(function () {
f = document.getElementById('export').value;	
if(f==''){
alert('Pilih versi Download');
}else{
var url = "../Excel/excel_tbl_pm_penc?pu=<?php echo $pu?>&pi=<?php echo $pi?>&pl=<?php echo $pl?>";	
window.location.href = url; }	
}); });
</script>


    
<script>
$(document).ready(function () {
    var table = $('#example2').DataTable( {
         "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 50,		
		paging: false,	   		
		bSort: false,
		fixedColumns: {left: 2 }//,		
        //fixedHeader: {
       //     header: true,
       //     footer: true
       // }
    } );	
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
    