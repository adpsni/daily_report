<?php  include 'index.php';  include 'fungsi.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
$time_sekarang = time();	     
$skr = date("Y-m-d",strtotime("-0 days",$time_sekarang));
$sekarang = substr($skr,8,2); 

if(substr($_GET['pu'],3,1)==!'T' and substr($_GET['pu'],4,1)==!''){$pu='';}elseif(isset($_GET['bln'])){$pu = $_GET['pu'];}else{$pu='-Pilih-';}
if(isset($_GET['bln'])){$bln = $_GET['bln'];}else{$bln='';}
if(isset($_GET['thn'])){$thn1 = $_GET['thn'];}else{$thn1 =  substr($skr,0,4);}
if(substr(substr($skr,5,2),0,1)==0){$bulan = substr(substr($skr,5,2),1);}else{$bulan = substr($skr,5,2);}
if(isset($_GET['bln'])){$bln1 = $bln;}else{$bln1 = $bulan;}
if($bln1==10){$periode ='OKTOBER';}elseif($bln1==11){$periode ='NOVEMBER';}elseif($bln1==12){$periode ='DESEMBER';}
else{$periode = bulan_angka($bln1);}     
$b_sourch = 'b'.$bln1;


if(isset($_GET['save'])){
$km = $_GET['km'];
$ton = $_GET['ton'];
$int = $_GET['int'];
$ext = $_GET['ext'];
$rasio = $_GET['rasio'];
$jam = $_GET['jam'];
$tbs = $_GET['tbs'];

if($km=='' or $ton=='' or $int=='' or $rasio=='' or $jam=='' or $tbs=='' ){
	echo "<script>alert('Data belum lengkap ....'); window.history.go(-1);</script>";
	die(); }
		
	for($i=1;$i<=7;$i++){
		if($i==1){
		$id_detail = 'RTKM';
		$detail = 'RATA-RATA KM';
		$data = $km;
		}elseif($i==2){
		$id_detail = 'KPUN';
		$detail = 'KAPASITAS PER UNIT (TON)';
		$data = $ton;
		}elseif($i==3){
		$id_detail = 'PEIN';
		$detail = 'PERSENTASE INTERNAL';
		$data = $int;
		}elseif($i==4){
		$id_detail = 'PEEX';
		$detail = 'PERSENTASE EKSTERNAL';
		$data = $ext;
		}elseif($i==5){
		$id_detail = 'RBBM';
		$detail = 'RASIO BBM';
		$data = $rasio;
		}elseif($i==6){
		$id_detail = 'JAAB';
		$detail = 'JAM ALAT BERAT';
		$data = $jam;
		}elseif($i==7){
		$id_detail = 'TTBS';
		$detail = 'TARGET TBS VS LAIN2';
		$data = $tbs;
		}
				
			$ada = mysqli_query($conn,"select * from db_traksi_target_bln where tahun='$thn1' and traksi='$pu' and id_detail='$id_detail' ");
            if(mysqli_num_rows($ada)==0){
				mysqli_query($conn, "INSERT INTO db_traksi_target_bln (tahun, traksi, detail, id_detail) VALUES ('$thn1', '$pu', '$detail', '$id_detail' );");
			}else{
			mysqli_query($conn,"update db_traksi_target_bln set ".$b_sourch."='$data' where tahun='$thn1' and traksi='$pu' and id_detail='$id_detail' ");
			}
	}
	
echo '<script language="javascript">alert("Data Target sudah di proses...");</script>';
 }
?>

<main id="main" class="main">
<div class="pagetitle">

</div><!-- End Page Title -->

<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">

<div class="row">
<div class="col-md-4">
<form class="row g-2" >   

<h6>TARGET BULANAN TRAKSI <?php echo $thn1 ?><span id="hdr" style="margin-left:10px; color:#00F; font-size:20px"></span></h6>
<table width="100%">
<thead>
<th style="text-align:center;background-color:#FF8080;">No</th>
<th style="text-align:center;background-color:#FF8080;">Uraian</th>
<th style="text-align:center;background-color:#FF8080;">Jan</th>

</thead>
<tr>
<td class="td" style="text-align:center">-</td>
<td class="td">Traksi</td>
<td class="td">
<input type="text" id="pu" name="pu" class="form-control" value = "<?php echo uk($pu) ?>" readonly>
</td>
<tr>
<td class="td" style="text-align:center">-</td>
<td class="td">Periode / Bulan</td>
<td class="td">
<select id="bln" name="bln" aria-describedby="inputGroupPrepend2" class="form-control" required >
            <option value="<?php echo $bln1 ?>"  selected><?php echo $periode ?></option>
            <option value="1" <?php if($bln1 == 1){ echo 'disabled';}else{echo'';} ?> >JANUARI</option>
            <option value="2" <?php if($bln1 == 2){ echo 'disabled';}else{echo'';} ?> >FEBRUARI</option>
            <option value="3" <?php if($bln1 == 3){ echo 'disabled';}else{echo'';} ?> >MARET</option>
            <option value="4" <?php if($bln1 == 4){ echo 'disabled';}else{echo'';} ?> >APRIL</option>
            <option value="5" <?php if($bln1 == 5){ echo 'disabled';}else{echo'';} ?> >MEI</option>
            <option value="6" <?php if($bln1 == 6){ echo 'disabled';}else{echo'';} ?> >JUNI</option>
            <option value="7" <?php if($bln1 == 7){ echo 'disabled';}else{echo'';} ?> >JULI</option>
            <option value="8" <?php if($bln1 == 8){ echo 'disabled';}else{echo'';} ?> >AGUSTUS</option>
            <option value="9" <?php if($bln1 == 9){ echo 'disabled';}else{echo'';} ?> >SEPTEMBER</option>
            <option value="10" <?php if($bln1 == 10){ echo 'disabled';}else{echo'';} ?> >OKTOBER</option>
            <option value="11" <?php if($bln1 == 11){ echo 'disabled';}else{echo'';} ?> >NOVEMBER</option>
            <option value="12" <?php if($bln1 == 12){ echo 'disabled';}else{echo'';} ?> >DESEMBER</option> 
</select> 
<input type="hidden" id="thn" name="thn" class="form-control" value = "2023" style="text-align:right">
</td>
<tr>
<td class="td" style="text-align:center">1</td>
<td class="td">Rata2 Km</td>
<td class="td">
<input type="text" id="km" name="km" class="form-control" style="text-align:right"></td>
<tr>
<td class="td" style="text-align:center">2</td>
<td class="td">Tonase</td>
<td class="td"><input type="text" id="ton" name="ton" class="form-control" style="text-align:right"></td>
<tr>
<td class="td" style="text-align:center">3</td>
<td class="td">Persentase Internal</td>
<td class="td"><input type="text" id="int" name="int" class="form-control" style="text-align:right"></td>
<tr>
<td class="td" style="text-align:center">4</td>
<td class="td">Persentase Eksternal</td>
<td class="td"><input type="text" id="ext" name="ext" class="form-control" style="text-align:right"></td>
<tr>
<td class="td" style="text-align:center">5</td>
<td class="td">Rasio BBM</td>
<td class="td"><input type="text" id="rasio" name="rasio" class="form-control" style="text-align:right"></td>
<tr>
<td class="td" style="text-align:center">6</td>
<td class="td">Jam Alat Berat</td>
<td class="td"><input type="text" id="jam" name="jam" class="form-control" style="text-align:right"></td>
<tr>
<td class="td" style="text-align:center">7</td>
<td class="td">Target TBS (%)</td>
<td class="td"><input type="text" id="tbs" name="tbs" class="form-control" style="text-align:right"></td>
</tr>
</table>
</div>

<div class="col-md-8">
<br>
<br>
<br>
<button type="submit" name="save" class="btn btn-primary" style="height:50px">Proses</button>
</div>
              
</form>

</div>

<br>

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

<div class="table-responsive">        
<table id="example" class="table-hover table-bordered" width="100%">                                                                
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center">No</th>
<th class="text th" style="vertical-align:;background-color:#FF8080;text-align:center;">Traksi</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Uraian</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Jan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Feb</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Mar</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Apr</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Mei</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Jun</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Jul</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Agt</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Sep</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Okt</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Nov</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Dec</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Edit</th>
</thead>
<?php
$i=1;
$result = mysqli_query($conn,"SELECT * FROM db_traksi_target_bln where tahun='$thn1' ");
while($row = mysqli_fetch_array($result)) {  
$traksi = $row['traksi']; $detail = $row['detail']; $id=$row['id_detail'];
if($id=='PEIN' or $id=='PEEX' or $id=='RBBM' or $id=='TTBS'){$k=2;}else{$k=0;}
$b1 = number_format($row["b1"],$k);
$b2 = number_format($row["b2"],$k);
$b3 = number_format($row["b3"],$k);
$b4 = number_format($row["b4"],$k);
$b5 = number_format($row["b5"],$k);
$b6 = number_format($row["b6"],$k);
$b7 = number_format($row["b7"],$k);
$b8 = number_format($row["b8"],$k);
$b9 = number_format($row["b9"],$k);
$b10 = number_format($row["b10"],$k);
$b11 = number_format($row["b11"],$k);
$b12 = number_format($row["b12"],$k);


$r1 = mysqli_query($conn,"SELECT * FROM db_traksi_target_bln where tahun='$thn1' and traksi='$traksi' and id_detail='RTKM' ");
while($row = mysqli_fetch_array($r1)) { $idkm = $row[$b_sourch];}
$r2 = mysqli_query($conn,"SELECT * FROM db_traksi_target_bln where tahun='$thn1' and traksi='$traksi' and id_detail='KPUN' ");
while($row = mysqli_fetch_array($r2)) { $idton = $row[$b_sourch];}
$r3 = mysqli_query($conn,"SELECT * FROM db_traksi_target_bln where tahun='$thn1' and traksi='$traksi' and id_detail='PEIN' ");
while($row = mysqli_fetch_array($r3)) { $idint = $row[$b_sourch];}
$r4 = mysqli_query($conn,"SELECT * FROM db_traksi_target_bln where tahun='$thn1' and traksi='$traksi' and id_detail='PEEX' ");
while($row = mysqli_fetch_array($r4)) { $idext = $row[$b_sourch];}
$r5 = mysqli_query($conn,"SELECT * FROM db_traksi_target_bln where tahun='$thn1' and traksi='$traksi' and id_detail='RBBM' ");
while($row = mysqli_fetch_array($r5)) { $idrasio = $row[$b_sourch];}
$r6 = mysqli_query($conn,"SELECT * FROM db_traksi_target_bln where tahun='$thn1' and traksi='$traksi' and id_detail='JAAB' ");
while($row = mysqli_fetch_array($r6)) { $idjam = $row[$b_sourch];}
$r7 = mysqli_query($conn,"SELECT * FROM db_traksi_target_bln where tahun='$thn1' and traksi='$traksi' and id_detail='TTBS' ");
while($row = mysqli_fetch_array($r7)) { $idtbs = $row[$b_sourch];}

?>
<tr>
<td class="td" style="text-align:center;">
<?php echo $i ?>
<input type="hidden" id="idkode<?php echo $i ?>" value="<?php echo $traksi; ?>"/>
<input type="hidden" id="idkm<?php echo $i ?>" value="<?php echo $idkm; ?>"/>
<input type="hidden" id="idton<?php echo $i ?>" value="<?php echo $idton; ?>"/>
<input type="hidden" id="idint<?php echo $i ?>" value="<?php echo $idint; ?>"/>
<input type="hidden" id="idext<?php echo $i ?>" value="<?php echo $idext; ?>"/>
<input type="hidden" id="idrasio<?php echo $i ?>" value="<?php echo $idrasio; ?>"/>
<input type="hidden" id="idjam<?php echo $i ?>" value="<?php echo $idjam; ?>"/>
<input type="hidden" id="idtbs<?php echo $i ?>" value="<?php echo $idtbs; ?>"/>
</td>
<td class="td" style="text-align:center;"><?php echo $traksi ?></td>
<td class="td" style="text-align:left;"><?php echo $detail ?></td>
<td class="td" style="text-align:right;"><?php echo $b1 ?></td>
<td class="td" style="text-align:right;"><?php echo $b2 ?></td>
<td class="td" style="text-align:right;"><?php echo $b3 ?></td>
<td class="td" style="text-align:right;"><?php echo $b4 ?></td>
<td class="td" style="text-align:right;"><?php echo $b5 ?></td>
<td class="td" style="text-align:right;"><?php echo $b6 ?></td>
<td class="td" style="text-align:right;"><?php echo $b7 ?></td>
<td class="td" style="text-align:right;"><?php echo $b8 ?></td>
<td class="td" style="text-align:right;"><?php echo $b9 ?></td>
<td class="td" style="text-align:right;"><?php echo $b10 ?></td>
<td class="td" style="text-align:right;"><?php echo $b11 ?></td>
<td class="td" style="text-align:right;"><?php echo $b12 ?></td>

<td class="td" align="center" >
<?php
if($i==1 or $i==8 or $i==15 or $i==22 or $i==29 or $i==36 or $i==43 or $i==50 or $i==57 or $i==64 or $i==71 or $i==78 or $i==85 or $i==92){
echo '<div style="height:auto;text-align:center">
<a data-id="row-trs" href="javascript:editRow('.$i.');" class="bi bi-pencil-square" title="Edit Target"></a>
</div>';
} ?>
</td>
</tr>
<?php $i++;
} ?>
</tr>
</table>
</div></div></div>
</div></div></div></div></section>


<script type="text/javascript">
window.onload = function(){
	document.getElementById('pu').readonly=true; 
	document.getElementById('km').readonly=true;
	document.getElementById('ton').readonly=true;
	document.getElementById('int').readonly=true;
	document.getElementById('ext').readonly=true;
	document.getElementById('rasio').readonly=true;
	document.getElementById('jam').readonly=true;
	document.getElementById('tbs').readonly=true;	
	}
function editRow(id) {
if ( 'undefined' != typeof id ) {
var trs = document.getElementById('idkode' + id).value;
document.getElementById("hdr").innerHTML = trs;
document.getElementById("pu").value = trs;
document.getElementById("km").value = document.getElementById('idkm' + id).value;
document.getElementById("ton").value = document.getElementById('idton' + id).value;
document.getElementById("int").value = document.getElementById('idint' + id).value;
document.getElementById("ext").value = document.getElementById('idext' + id).value;
document.getElementById("rasio").value = document.getElementById('idrasio' + id).value;
document.getElementById("jam").value = document.getElementById('idjam' + id).value;
document.getElementById("tbs").value = document.getElementById('idtbs' + id).value;
document.getElementById("km").focus();

	document.getElementById('pu').readonly=false; 
	document.getElementById('km').readonly=false;
	document.getElementById('ton').readonly=false;
	document.getElementById('int').readonly=false;
	document.getElementById('ext').readonly=false;
	document.getElementById('rasio').readonly=false;
	document.getElementById('jam').readonly=false;
	document.getElementById('tbs').readonly=false;

}}
</script>
<script type="text/javascript">
$(document).ready(function(){
	$("#bln").change(function(){
	var p = $("#pu").val();
	var b = $("#bln").val();
	var t = $("#thn").val();
				window.location = '?pu=' + p + '&bln=' + b + '&thn=' + t
	});
	//---------------------------------------	
});
</script>
<script>
$(document).ready(function () {
    var table = $('#example').DataTable( {
         "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 50,		
		paging: false,	   		
		bSort: false,
		fixedColumns: {left: 3 }//,		
        //fixedHeader: {
       //     header: true,
       //     footer: true
       // }
    } );	
//=================================================	
        var table = $('.content-table').DataTable({
            //scrollY: '70vh',
            //scrollCollapse: true,
            //scrollX: true,
			//bSort: false,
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
    });
</script>
