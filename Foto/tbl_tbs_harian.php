<?php  include 'index.php';  include 'fungsi.php'; 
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
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");	
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;} 
if(isset($_GET['pi'])==''){$pi = date("Y-m-d",strtotime("-0 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if($pi==''){$pi = date("Y-m-d",strtotime("-0 days",$time_sekarang));}else{$pi = $pi;}
if(isset($_GET['shw'])==''){$shw = 'Jam';}else{$shw = $_GET['shw'];}

$w0 = substr($pi,8,2);
$xb0 = substr($pi,5,2);
$thn1 = substr($pi,0,4);
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
$bln2=$bln1-1;
$tsdhi = sdhi($w0);
if($w0<=10){$wa=1; $wb=10;}else{$wa=1; $wb=$w0;}
// date("Y-m-d h:i:s");

$ril = $thn1.'-'.$xb0.'-'.$w0;
$jam_detail = array();
for($ms=1; $ms<=12;$ms++){ 
$ja = ($ms*2)-2;

	if($ms==1){$btw = $ril.' 00:00:00' ; $btx = $ril.' 02:00:00' ; $jama = 0;$jamb=2;}
elseif($ms==2){$btw = $ril.' 02:00:00' ; $btx = $ril.' 04:00:00' ; $jama = 2;$jamb=4;}
elseif($ms==3){$btw = $ril.' 04:00:00' ; $btx = $ril.' 06:00:00' ; $jama = 4;$jamb=6;}
elseif($ms==4){$btw = $ril.' 06:00:00' ; $btx = $ril.' 08:00:00' ; $jama = 6;$jamb=8;}
elseif($ms==5){$btw = $ril.' 08:00:00' ; $btx = $ril.' 10:00:00' ; $jama = 8;$jamb=10;}
elseif($ms==6){$btw = $ril.' 10:00:00' ; $btx = $ril.' 12:00:00' ; $jama = 10;$jamb=12;}
elseif($ms==7){$btw = $ril.' 12:00:00' ; $btx = $ril.' 14:00:00' ; $jama = 12;$jamb=14;}
elseif($ms==8){$btw = $ril.' 14:00:00' ; $btx = $ril.' 16:00:00' ; $jama = 14;$jamb=16;}
elseif($ms==9){$btw = $ril.' 16:00:00' ; $btx = $ril.' 18:00:00' ; $jama = 16;$jamb=18;}
elseif($ms==10){$btw = $ril.' 18:00:00' ; $btx = $ril.' 20:00:00' ; $jama = 18;$jamb=20;}
elseif($ms==11){$btw = $ril.' 20:00:00' ; $btx = $ril.' 22:00:00' ; $jama = 20;$jamb=22;}
elseif($ms==12){$btw = $ril.' 22:00:00' ; $btx = $ril.' 00:00:00' ; $jama = 22;$jamb=24;}
if($ms==12){$jb='00';}else{$jb = $ms*2;}
//"dateout>='$btw' AND dateout<'$btx'"
array_push($jam_detail, array("whr" => "hour(dateout)>='$jama' AND hour(dateout)<'$jamb' and left(dateout,10)='$ril'", "tgl" => $ja.'.01<br>'.$jb.'.00', "wrn" => "#FFF", "bgn" => "" ));	}

$tgl_detail = array();
for($ms = $wa; $ms<=$wb;$ms++){ if($ms<=9){$ms1='0'.$ms;}else{$ms1=$ms;} $ltgl = $thn1.'-'.$xb0.'-'.$ms1;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$tgl = $fr['ket']; 
if($tgl=='M' or $tgl=='L'){$wrn = '#F00'; $bgn='';}else{$wrn='#FFF'; $bgn='';}	
	array_push($tgl_detail, array("whr" => "left(dateout,10)='$ltgl'", "tgl" => $ms, "wrn" => $wrn, "bgn" => $bgn ));
} }

if($shw=='Tanggal'){
	$data_show = $tgl_detail;
	$ket = 'Tanggal';
	$r = 0;
	}else{ 
	$data_show = $jam_detail;
	$ket = 'Jam';
	$r = 0;
	}
 ?>
  
<main id="main" class="main">
<div class="pagetitle">
<h1>Laporan Penerimaan TBS Harian per <?php echo $ket ?></h1>
</div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Unit</span>
            <select name="pu" id="pu" class="form-control" aria-describedby="inputGroupPrepend2">
            <option value="<?php echo $pu ?>"  selected><?php echo uk($pu) ?></option>
            <?php 
            $q2 =  mysqli_query($conn,"select * from db_region where em='BGA' or em='REGION' or em='ESTATE' ");
            while ($data = mysqli_fetch_array($q2)) {
            if($pu == $data['nama_region']){ $f = 'disabled';}else{$f = '';}
            echo "<option value=".$data['nama_region']." $f>".uk($data['nama_region'])."</option>"; } ?>
            </select>                    
                  </div>
                </div>  
                                                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Tgl Hi  </span>
                    <input type="date" name="pi" id="pi" value="<?php echo $pi ?>" class="form-control" aria-describedby="inputGroupPrepend2" >
					<input type="hidden" name="pl" id="pl" value="<?php echo $pl ?>" />                    
                  </div>
                </div>

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Show</span>
            <select name="shw" id="shw" class="form-control" aria-describedby="inputGroupPrepend2">
            <option value="<?php echo $shw ?>"  selected><?php echo $shw ?></option>
            <option value="Tanggal" <?php if($shw == 'Tanggal'){ echo 'disabled';}else{echo'';} ?> >Tanggal</option>
            <option value="Jam" <?php if($shw == 'Jam'){ echo 'disabled';}else{echo'';} ?> >Jam</option>
            </select>                    
                  </div>
                </div>  
                
                <div class="col-2">
                  <button type="submit" class="btn btn-primary">Kalkulasi</button>
                </div>
                
              </form>
</div></div>   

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
                                       
<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<div class="table-responsive">        
<table id="example" class=" compact table-bordered" width="100%">                                                                
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center">Unit</th>
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center;">Uraian</th>
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center;">Ket</th>
<?php
foreach($data_show as $key=>$val){
echo '<th class="text-white bg-primary" style="vertical-align:middle;color:'.$val['wrn'].';background:'.$val['bgn'].';text-align:center;">'.$val['tgl'].'</th>'; } ?>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;"><?php if($shw=='Jam'){echo 'Total';}else{echo 'sdHi';} ?></th>
</thead>
<tbody>							
<?php $no = 0;
if($pu=='BGA'){	
$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='REGION' order by bg ");	
}elseif($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' ){
$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok "); 
}elseif(substr($pu,0,3)=='REG'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
}elseif(substr($pu,0,4)=='Area'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (ar='$pu' and em='ESTATE') or (ar='$pu' and em='DIVISI' and kkr='AKTIF') order by ar ");
}elseif(substr($pu,0,3)<>'BGA' or substr($pu,0,3)<>'REG' or substr($pu,0,3)<>'Are' or substr($pu,0,3)<>'KAL' or substr($pu,0,3)<>'RIA'){
$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");	}
while ($tp = mysqli_fetch_array($rg)){ $region = $tp['nama_region']; $no++;
$esum = esum($region);
if($no==1){$bb = '#96CBCB'; $tebal = 'strong';}
elseif($pu=='BGA' and ($region=='KALTENG' or $region=='KALBAR' or $region=='RIAU') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,4)=='Area' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and ($pu=='KALTENG' or $pu=='KALBAR' or $pu=='RIAU' or substr($pu,0,3)=='REG') ){$bb = '#CFF'; $tebal = 'strong';}
elseif(substr($region,0,3)=='REG' and substr($pu,0,3)=='BGA' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(substr($region,0,2)=='Ar' and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}
elseif(strlen($region)==4 and substr($pu,0,4)=='Area' ){$bb = '#FFC'; $tebal = 'strong';}else{$bb = '#FFF'; $tebal = '';}
?>
<tr style="border: 1px solid black">
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"><?php echo uk($region) ?></td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Internal</td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Ton</td>
<?php
$sd = 0;
foreach($data_show as $key=>$val){
$sql = mysqli_query($conn, "SELECT sum(netto) as kg FROM db_produksi_btec where ".$esum." and left(kendaraan,2)='DT' and ".$val['whr']."  " ); 
while ($row = mysqli_fetch_array($sql)){ $kg = $row['kg'];} $sd += $kg; 
	if($kg==0){$kg='';}else{$kg= number_format($kg,$r);}
?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo $kg ?></td> 
<?php } ?>
<td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($sd==0){echo '';}else{echo number_format($sd,$r);} ?></td> 
 	  </tr>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"></td> 
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"></td>      
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Rit</td>
<?php
$sd = 0;
foreach($data_show as $key=>$val){
$sql = mysqli_query($conn, "SELECT netto as rit FROM db_produksi_btec where ".$esum." and left(kendaraan,2)='DT' and ".$val['whr']." " ); 
$rit = 0;
while ($row = mysqli_fetch_array($sql)){ $g = $row['rit']; if($g>0){$rit=$rit+1;}else{$rit=$rit;} } $sd +=$rit; 
	if($rit==0){$rit='';}else{$rit= number_format($rit,0);} ?>
	  <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo $rit ?></td>
      <?php } ?>
	  <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($sd==0){echo '';}else{echo $sd;} ?></td> 
 	  </tr>
	   
<tr>	
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"></td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Eksternal</td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Ton</td>
<?php
$sd = 0;
foreach($data_show as $key=>$val){
$sql = mysqli_query($conn, "SELECT sum(netto) as kg FROM db_produksi_btec where ".$esum." and left(kendaraan,2)<>'DT' and ".$val['whr']." " ); 
while ($row = mysqli_fetch_array($sql)){ $kg = $row['kg'];} $sd +=$kg;
	if($kg==0){$kg='';}else{$kg= number_format($kg,$r);} ?>
	  <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo $kg ?></td>
      <?php } ?>
	  <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($sd==0){echo '';}else{echo number_format($sd,$r);} ?></td> 
 	  </tr> 

<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"></td> 
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>"></td> 
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:<?php echo $bb ?>">Rit</td>
<?php
$sd = 0;
foreach($data_show as $key=>$val){
$sql = mysqli_query($conn, "SELECT netto as rit FROM db_produksi_btec where ".$esum." and left(kendaraan,2)<>'DT' and ".$val['whr']." " ); 
$rit = 0;
while ($row = mysqli_fetch_array($sql)){ $g = $row['rit']; if($g>0){$rit=$rit+1;}else{$rit=$rit;} } $sd +=$rit; 
	if($rit==0){$rit='';}else{$rit= number_format($rit,0);} ?>
	  <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php echo $rit ?></td> 
	  <?php } ?>
	  <td class="td" style="vertical-align:middle;text-align:right;background-color:<?php echo $bb ?>"><?php if($sd==0){echo '';}else{echo $sd;} ?></td> 
 	  </tr>

<tr>	
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;font-weight:bold;text-align:center;background-color:#fceef0"></td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;font-weight:bold;text-align:center;background-color:#fceef0">Total</td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;font-weight:bold;text-align:center;background-color:#fceef0">Ton</td>
<?php
$sd = 0;
foreach($data_show as $key=>$val){
$sql = mysqli_query($conn, "SELECT sum(netto) as kg FROM db_produksi_btec where ".$esum." and ".$val['whr']." " ); 
while ($row = mysqli_fetch_array($sql)){ $kg = $row['kg']; } $sd += $kg;
	if($kg==0){$kg='';}else{$kg= number_format($kg,$r);} ?>
	  <td class="td" style="vertical-align:middle;text-align:right;font-weight:bold;text-align:right;background-color:#fceef0"><?php echo $kg ?></td>
      <?php }
	  if($sd==0){$sd='';}else{$sd= number_format($sd,$r);} ?>
	  <td class="td" style="vertical-align:middle;text-align:right;font-weight:bold;text-align:right;background-color:#fceef0"><?php echo $sd ?></td> 
 	  </tr> 

<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;font-weight:bold;text-align:center;background-color:#fceef0"></td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;font-weight:bold;text-align:center;background-color:#fceef0"></td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;font-weight:bold;text-align:center;background-color:#fceef0">Rit</td>
<?php
$sd = 0;
foreach($data_show as $key=>$val){
$sql = mysqli_query($conn, "SELECT netto as rit FROM db_produksi_btec where ".$esum." and ".$val['whr']." " ); 
$rit = 0;
while ($row = mysqli_fetch_array($sql)){ $g = $row['rit']; if($g>0){$rit=$rit+1;}else{$rit=$rit;} } $sd +=$rit; 
	if($rit==0){$rit='';}else{$rit= number_format($rit,0);} ?>
	  <td class="td" style="vertical-align:middle;text-align:right;font-weight:bold;text-align:right;background-color:#fceef0"><?php echo $rit ?></td> 
      <?php } ?>
	  <td class="td" style="vertical-align:middle;text-align:right;font-weight:bold;text-align:right;background-color:#fceef0"><?php if($sd==0){echo '';}else{echo $sd;} ?></td> 
 	  </tr>	
<?php }
 ?>
 </tr>
 </tbody>
</table>
</div>

</div></div></div></div></section>



<script>
$(document).ready(function () {
    var table = $('#example').DataTable( {
         "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 50,
		//responsive: true,
		//paging: false,	   		
		bSort: false,
		fixedColumns: true,
		fixedColumns: {left: 3 },		
        fixedHeader: {
            header: true,
            footer: true
        }
    } );	
//=================================================	
        var table = $('.content-table').DataTable({
            scrollY: '70vh',
            scrollCollapse: true,
            scrollX: true,
			bSort: false,
           //  autoWidth: false,

            columnDefs: [ { targets: [0,1], width: '100px' }, ],
            initComplete: function () {
                this.api().columns().every(function () {
                    var that = this;
                    $('input', this.footer()).on('keyup change clear', function () {
                        if (that.search() !== this.value) {
                            that
                                .search(this.value)
                                .draw();
                        }  });   });   }   });

        $('a.toggle-vis').on('click', function (e) {
            e.preventDefault();
            var column = table.column($(this).attr('data-column'));
            column.visible(!column.visible());
			        });	
//--------------------------------------------------------
window.onload = function(){document.getElementById('pl2').disabled=true}
	$("#pi").change(function(){
		document.getElementById('pl2').disabled=false;
	var t = $(this).val();
	thn = t.substr(0,4); bln = t.substr(5,2); tgl = t.substr(8,2)-1;
	if(tgl==0){tgl='01';}else{ if(tgl<=9){tgl='0'+tgl;}else{tgl=tgl;} }
	
		$("#pl2").val(thn+'-'+bln+'-'+tgl);
		$("#pl").val(thn+'-'+bln+'-'+tgl);
		$("#pu").val(document.getElementById('pu').val())
	}); 
//--------------------------------------------------------
	$("#pl2").change(function(){
		var t = $(this).val();
		$("#pl").val(t);
	});	
//--------------------------------------------------------
    });
</script>

