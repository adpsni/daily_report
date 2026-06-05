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
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (rank='LOK' or rank='REG' or rank='TRAKSI')  ");	
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;} 

if(isset($_GET['kd'])==''){$kend = 'ALL'; $kend2='ALL UNIT';}else{
	$kend = $_GET['kd'];
	$fd = mysqli_query($conn,"select * from db_trs_kel_unit where id='$kend' ");
	if(mysqli_num_rows($fd)==0){$kend2='ALL UNIT';}else{
  while ($r = mysqli_fetch_array($fd)){ $kend2 = $r['kelompok'];} } }
	if($kend=='ALL'){$sket = " ket>'' ";}else{$sket=" ket='$kend' ";} 
	
if(isset($_GET['pi'])==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = date("d-m-Y",strtotime($_GET['pi']));}
if(isset($_GET['pl'])==''){$pl = date("d-m-Y",strtotime("-2 days",$time_sekarang));}else{$pl = date("d-m-Y",strtotime($_GET['pl']));}

$w0 = substr($pi,0,2);
$w1 = substr($pl,0,2);
$xb0 = substr($pi,3,2); $xb1 = substr($pl,3,2);
$thn1 = substr($pi,6,4); $thkt = substr($pl,6,4); 
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($w1,0,1)==0){$ptg2 = 'tgl'.substr($w1,1);}else{$ptg2 = 'tgl'.$w1;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
if(substr($xb1,0,1)==0){$blkt = substr($xb1,1);}else{$blkt = $xb1;}
$bln = date('m', strtotime('-1 month', strtotime( $pi )));
if(substr($bln,0,1)==0){$bln2 = substr($bln,1);}else{$bln2 = $bln;}
$thn2 = date('Y', strtotime('-1 year', strtotime( $pi )));

$tsdhi = sdhi($w0);
$sbl = sdbl($bln1);
$tsum = tsum($pu);

if(substr($pu,0,3)=='BGA' or substr($pu,0,3)=='REG' or substr($pu,0,3)=='Are' or substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){
	$kode=1; $list=" no_io>'' and ".$sket." order by traksi,no_io ";}else{ $kode=2; $list=" traksi='$pu' and ".$sket." order by traksi,no_io ";}	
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
            <select name="pu" id="pu" class="form-control" style="width:75%">
            <option value="<?php echo $pu ?>"  selected><?php echo uk($pu) ?></option>
			<?php if($user_name=='Administrator' or $user_name=='Admin'){
            $q2 = mysqli_query($conn,"select * from db_region where rank='LOK' or rank='REG' or rank='TRAKSI' ");
            }elseif(substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
            $q2 = mysqli_query($conn,"select * from db_region where (lokasi='$user_name' and (rank='LOK' or rank='REG' or rank='TRAKSI' )) ");
            }elseif(substr($user_name,0,3)=='REG'){
            $q2 = mysqli_query($conn,"select * from db_region where (rg='$user_name' and (rank='REG' or rank='TRAKSI' )) ");
            }elseif(substr($user_name,0,3)=='Are'){
            $q2 = mysqli_query($conn,"select * from db_region where (ar='$user_name' and (rank='TRAKSI' )) ");}
            while ($data = mysqli_fetch_array($q2)) {
            if($pu == $data['nama_region']){ $f = 'disabled';}else{$f = '';}
            echo "<option value=".$data['nama_region']." $f>".uk($data['nama_region'])."</option>"; } ?>
            </select>                    
                  </div>
                </div>  

                <div class="col-md-3">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Unit</span>
                    <select name="kd" id="kd" class="form-select" aria-describedby="inputGroupPrepend2">
                    <option value="<?php echo $kend ?>"  selected><?php echo uk($kend2) ?></option>
                    <option value="ALL">ALL UNIT</option>
                    <?php 
                    $q2 = mysqli_query($conn,"select * from db_trs_kel_unit ");
                    while ($data = mysqli_fetch_array($q2)) {	
                    if($kend == $data['id']){ $f = 'disabled';}else{$f = '';}
                    echo "<option value=".$data['id']." $f>".$data['kelompok']."</option>";  } ?>
                    </select>                    
                  </div>
                </div> 
                
                <div class="col-2">
                  <button type="submit" class="btn btn-primary">Kalkulasi</button>
                </div>

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputdown">Export</span>
                    <select id="export" class="form-select" aria-describedby="inputdown" >
                    <option value="" selected>--</option>
                    <option value="1">Indonesia</option>
                    <option value="2">English</option>
                    </select>   
                    <span class="input-group-text" >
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
<table id="example2" class="table-hover table-bordered" width="100%">
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">No</th>
<?php if($kode==1){ ?>
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">Traksi</th>
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">Kelompok<br>Unit</th>
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">Unit</th>
<?php }else{ ?>
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">Kelompok</th>
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">IO</th>
<?php } ?>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="3">Tahun<br>Perolehan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="3">Komponen</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="4">Breakdown</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="4">Langkah Perbaikan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="3">Lokasi</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="3">RP/PO/SPK</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="3">Keterangan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="3">Status</th>
</tr>
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Start</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="3">Durasi</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Status</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Target RFU</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Tanggal<br>Selesai</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Progress</th>
</tr>
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Tahun</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Bulan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Hari</th>
</thead>
<tbody>							
<?php $no = 0;
//if($pu=='BGA'){	
//$rg = mysqli_query($conn, "SELECT * FROM db_region where rank='TRAKSI' order by reg,data_order ");	}
//elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU'){
//$rg = mysqli_query($conn, "SELECT * FROM db_region where lokasi='$pu' and rank='TRAKSI' order by reg,nama_region "); }
//elseif(substr($pu,0,3)=='REG'){
//$rg = mysqli_query($conn, "SELECT * FROM db_region where kelompok='$pu' and rank='TRAKSI' ");}
//elseif(substr($pu,0,4)=='Area'){
//$rg = mysqli_query($conn, "SELECT * FROM db_region where ar='$pu' and rank='TRAKSI' ");	
//}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
//$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu'  ");	}
//while ($tp = mysqli_fetch_array($rg)){  $region = $tp['nama_region']; $no++; }
//$tsum = tsum($region); 

$data = mysqli_query($conn, "SELECT * FROM monitoring_breakdown where ".$tsum." and ".$list." "); //".$tsum." and
$no2=0;
while ($r = mysqli_fetch_array($data)){ $no2++;
$kl = substr($r['no_io'],4,2); 
$kp = mysqli_query($conn, "SELECT * FROM db_trs_kel_unit where id='$kl' ");
while ($r2 = mysqli_fetch_array($kp)){$kelompok_unit = $r2['kelompok']; }

//if($no2<=9){$no2='0'.$no2;}else{$no2=$no2;}
if(substr($r['tgl_selesai'],0,4)=='0000'){
$sekarang = date("Y-m-d",strtotime("-0 days",$time_sekarang));
}else{ $sekarang=$r['tgl_selesai'];}
$bd = $r['tgl_bd'];

$diff = abs(strtotime($sekarang) - strtotime($bd));
$years = floor($diff / (365*60*60*24));
$months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
$days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
if(substr($r['tgl_selesai'],0,4)=='0000'){
  if($months>=2){$fnb=$merah; $clr=$putih;}elseif( ($months>0 and $months<2) or $days>=14){$fnb=$kuning; $clr=$hitam;}else{$fnb=$putih; $clr=$hitam;}	
  $rfu = 'Breakdown';
}else{
  $fnb=$putih; $clr=$hitam;
  $rfu = 'Ready for Use';
}
$durasi = dateDiff($bd,$sekarang);
?>
<tr style="border: 1px solid black">
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $no2; ?></td>
<?php if($kode==1){ ?>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $r['traksi'] ?></td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:left;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $kelompok_unit; ?></td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $r['no_io']; ?></td>
<?php }else{ ?>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:left;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $kelompok_unit; ?></td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $r['no_io']; ?></td>
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $r['tahun_peroleh']; ?></td>
<td class="td" style="vertical-align:middle;text-align:left;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $r['komponen']; ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo date("d-m-Y", strtotime($r['tgl_bd'])); ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php if($years==0){echo '';}else{echo $years;} ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php if($months==0){echo '';}else{echo $months;} ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php if($days==0){echo '';}else{echo $days;} ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $r['status_bd']; ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>">
<?php if($r['target_rfu']=='0000-00-00'){echo '';}else{echo date("d-m-Y", strtotime($r['target_rfu']));} ?></td>
<td class="td" style="vertical-align:middle;text-align:center;background:<?php echo $fnb ?>;color:<?php echo $clr ?>">
<?php if($r['tgl_selesai']=='0000-00-00'){echo '';}else{echo date("d-m-Y", strtotime($r['tgl_selesai']));} ?></td>
<td class="td" style="vertical-align:middle;text-align:left;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $r['progres']; ?></td>
<td class="td" style="vertical-align:middle;text-align:left;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $r['lokasi_perbaikan']; ?></td>
<td class="td" style="vertical-align:middle;text-align:left;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $r['pr_po_spk']; ?></td>
<td class="td" style="vertical-align:middle;text-align:left;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $r['keterangan']; ?></td>
<td class="td" style="vertical-align:middle;text-align:left;background:<?php echo $fnb ?>;color:<?php echo $clr ?>"><?php echo $rfu; ?></td>
</tr>      
<?php } //} ?>
</tbody>
</table>
</div></div></div>
</div></div></div></div></section>

<?php
function dateDiff ($d1, $d2) { 
    return round(abs(strtotime($d1) - strtotime($d2))/86400);
} // end function dateDiff
?>

<script type="text/javascript">
$(document).ready(function(){
$('#download').click(function () {
f = document.getElementById('export').value;	
if(f==''){
document.getElementById('export').focus();
}else{
var url = "../Excel/excel_tbl_trs_mon_bd?pu=<?php echo $pu?>&ep=" + f;	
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
		fixedColumns: {left: 3 }
    } );	
//=================================================	
    });
</script>
<link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
<style type="text/css">div.ui-datepicker{font-size:12px; text-align:center; }</style> 
<script type="text/javascript">
$("#pu").select2();
$(document).ready(function(){
    $( "#pi" ).datepicker({ dateFormat: "dd-mm-yy",changeMonth: true, changeYear: true,
	beforeShowDay: function(date) {
					if (date.getFullYear() <= 2023) { return [true, '']; } 
					else { return [false, '', 'Unavailable']; }
				},
        onClose: function() {
            var date2 = $('#pi').datepicker('getDate');
            date2.setDate(date2.getDate()-1)
            //$( "#pl" ).datepicker("setDate", date2);
        } });
});	
</script>