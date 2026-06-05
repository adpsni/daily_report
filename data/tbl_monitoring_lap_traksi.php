<?php  include 'index.php';  include 'fungsi.php'; include 'style-table-respon.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
$time_sekarang = time();  
$skr = date("d-m-Y",strtotime("-1 days",$time_sekarang))   ;

$w0 = substr($skr,0,2);
$xb0 = substr($skr,3,2);
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
$thn1 = substr($skr,6,4); $thn2 = $thn1-1;
$bln2=$bln1-1;
$tsdhi = sdhi($w0);
$bl = 'b'.$bln2;
$sbl = sdbl($bln1);


$ulg = array();
for($ms=1; $ms<=$w0; $ms++){
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$mc='#CFF';}else{$mc='';}
array_push($ulg, array("lnk" => 'tgl'.$ms, "tgl" => $ms, "ml" => $ml, "mc" => $mc  )); 
 } ?>

?>

<main id="main" class="main">
<div class="pagetitle">
<h1>MONITORING STATUS DATA TRAKSI</h1></div><!-- End Page Title -->  

<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >
                
                <div class="col-2">
                  <button id="ganti" class="btn btn-primary">Refresh</button>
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
<table id="example" class="table-hover table-bordered" width="100%">                                                                
<thead class="bg-primary">
<tr class="text-white" style="border: 1px solid black">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="3">MENU LAPORAN</th>
<?php
foreach($ulg as $key=>$val){
if($val['ml']=='M' or $val['ml']=='L'){$tm = '#F00'; $tm2='';}else{$tm=''; $tm2='';}	
echo '<th style="vertical-align:middle;color:'.$tm.';background:'.$tm2.';text-align:center">Tgl<br><strong>'.$val['tgl'].'</strong></th>'; } ?>
</tr>
</thead>
<tbody>
<tr style="border: 1px solid black">
<?php $no=0;
$trs = mysqli_query($conn, "SELECT * FROM db_region where rank='TRAKSI' ");
while ($b = mysqli_fetch_array($trs)){ $traksi = $b['nama_region']; $no++; ?>
<td  style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:left;background:#FFC"><span style="margin-left:10px"><?php echo $no.'. '.$traksi ?></span></td>
<?php 	
	foreach($ulg as $key=>$val){
	$jm = mysqli_query($conn, "SELECT * FROM db_monitoring_upload WHERE tahun='$thn1' and periode='$bln1' and estate='$traksi' ");	
	while ($j = mysqli_fetch_array($jm)){$jam = substr($j[$val['lnk']],11,5); }
	if(mysqli_num_rows($jm)==0){$jam='';}else{if(substr($jam,3,2)=='00'){$jam='';}else{$jam=$jam;} }
	echo '<td class="td" style="vertical-align:middle;text-align:center;background:#FFC">'.$jam.'</td>';}
	
$ar = mysqli_query($conn, "SELECT * FROM db_trs_harian group by detail ");
while ($a = mysqli_fetch_array($ar)){	
if($a['id_detail']=='ATBI' or $a['id_detail']=='TADT'){$bgd='#E1FFFF';}else{$bgd='#FFF';}
echo '
<tr style="border: 1px solid black">
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:left;background:'.$bgd.'"><span style="margin-left:30px">'.$a['detail'].'</span></td>
';	 
foreach($ulg as $key=>$val){	
$pr = mysqli_query($conn, "SELECT 
	SUM(CASE WHEN tahun='$thn1' and periode='$bln1' and traksi='$traksi' and detail='".$a['detail']."' and status='AKTUAL' THEN ".$val['lnk']." ELSE 0 END) AS prd FROM db_trs_harian ");	
while ($p = mysqli_fetch_array($pr)){ $prd=$p['prd'];  }	
if($prd>0){$prd2='√'; $bg='';}else{$prd2=''; $bg = '#F00';}
if($a['id_detail']=='ATBI' or $a['id_detail']=='TADT'){ $bg='#E1FFFF'; $clr='';}else{$bg=$bg; $clr=$val['mc'];}
echo '<td class="td" style="vertical-align:middle;text-align:center;background-color:'.$clr.';background:'.$bg.'">'.$prd2.'</td>'; } //$prd2 
echo '</tr>';
} }  ?>
 </tr>
 </tbody>
</table>  
</div>
</div></div></div></div></section>


<script>
$(document).ready(function () { //position:"fixed",top:0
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
    });
</script>
          
<script type="text/javascript">
$(document).ready(function(){
$('#downloadX').click(function () {
f = document.getElementById('export').value;	
if(f==''){
document.getElementById('export').focus();
}else{
if(f==3){
var url = "../pdf/createpdf?pu=<?php echo $pu?>&pi=<?php echo $pi?>&pl=<?php echo $pl?>&file=" + f;	
window.location.href = url; 
}else{
var url = "../Excel/excel_tbl_prod_int?pu=<?php echo $pu?>&pi=<?php echo $pi?>&pl=<?php echo $pl?>&ep=" + f;	
window.location.href = url; } }	
}); });
</script>  
