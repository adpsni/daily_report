<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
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
if(isset($_GET['pi'])==''){$pi = date("d-m-Y",strtotime("-0 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if(isset($_GET['pl'])==''){$pl = date("d-m-Y",strtotime("-2 days",$time_sekarang));}else{$pl = $_GET['pl'];}
if($pi==''){$pi = date("d-m-Y",strtotime("-0 days",$time_sekarang));}else{$pi = date("d-m-Y",strtotime($pi));}
if($pl==''){$pl = date("d-m-Y",strtotime("-2 days",$time_sekarang));}else{$pl = date("d-m-Y",strtotime($pl));}

$w0 = substr($pi,0,2);
$w1 = substr($pl,0,2);
$xb0 = substr($pi,3,2); $xb1 = substr($pl,3,2);
$thn1 = substr($pi,6,4); $thn2 = $thn1-1;//$thn2 = substr($pl,0,4);
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($w1,0,1)==0){$ptg2 = 'tgl'.substr($w1,1);}else{$ptg2 = 'tgl'.$w1;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
$bln2=$bln1-1;
$tsdhi = sdhi($w0);
if($w0<=10){$wa=1; $wb=10;}else{$wa=1; $wb=$w0;}
// date("Y-m-d h:i:s");

$ril = $thn1.'-'.$xb0.'-'.$w0;
$jam_detail = array();
for($ms=1; $ms<=12;$ms++){ 
$ja = ($ms*2)-2;

	if($ms==1){$btw = $ril.' 00:00:00' ; $btx = $ril.' 02:00:00' ; $r2=2;}
elseif($ms==2){$btw = $ril.' 02:00:00' ; $btx = $ril.' 04:00:00' ; $r2=4;}
elseif($ms==3){$btw = $ril.' 04:00:00' ; $btx = $ril.' 06:00:00' ; $r2=6;}
elseif($ms==4){$btw = $ril.' 06:00:00' ; $btx = $ril.' 08:00:00' ; $r2=8;}
elseif($ms==5){$btw = $ril.' 08:00:00' ; $btx = $ril.' 10:00:00' ; $r2=10;}
elseif($ms==6){$btw = $ril.' 10:00:00' ; $btx = $ril.' 12:00:00' ; $r2=12;}
elseif($ms==7){$btw = $ril.' 12:00:00' ; $btx = $ril.' 14:00:00' ; $r2=14;}
elseif($ms==8){$btw = $ril.' 14:00:00' ; $btx = $ril.' 16:00:00' ; $r2=16;}
elseif($ms==9){$btw = $ril.' 16:00:00' ; $btx = $ril.' 18:00:00' ; $r2=18;}
elseif($ms==10){$btw = $ril.' 18:00:00' ; $btx = $ril.' 20:00:00' ; $r2=20;}
elseif($ms==11){$btw = $ril.' 20:00:00' ; $btx = $ril.' 22:00:00' ; $r2=22;}
elseif($ms==12){$btw = $ril.' 22:00:00' ; $btx = $ril.' 00:00:00' ; $r2=24;}
if($ms==12){$jb='00';}else{$jb = $ms*2;}
$tgl2 = $ptg1.$r2;
array_push($jam_detail, array("tgl" => $ja.'.00<br>'.$jb.'.00', "tgl2"=>$tgl2, "wrn" => "#FFF", "bgn" => "" ));	}

$tgl_detail = array();
for($ms = $wa; $ms<=$wb;$ms++){ //if($ms<=9){$ms1='0'.$ms;}else{$ms1=$ms;} $ltgl = $thn1.'-'.$xb0.'-'.$ms1;
$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$ms' ");	
while ($fr = mysqli_fetch_array($fr0)){$tgl = $fr['ket']; 
if($tgl=='M' or $tgl=='L'){$wrn = '#F00'; $bgn='';}else{$wrn='#FFF'; $bgn='';}	
	array_push($tgl_detail, array("tgl" => $ms, 
	"tgl2"=>$ptg1.'_2+'.$ptg1.'_4+'.$ptg1.'_6+'.$ptg1.'_10+'.$ptg1.'_12+'.$ptg1.'_14+'.$ptg1.'_16+'.$ptg1.'_18+'.$ptg1.'_20+'.$ptg1.'_22+'.$ptg1.'_24', "wrn" => $wrn, "bgn" => $bgn ));
} }

if($shw=='Tanggal'){
	$data_show = $tgl_detail;
	$ket = 'Tanggal';
	$r = 2;
	}else{ 
	$data_show = $jam_detail;
	$ket = 'Jam';
	$r = 2;
	}
 ?>
<script src="../select2/jquery.min.js"></script>
<link rel="stylesheet" href="../select2/select2.min.css">
<script src="../select2/select2.min.js"></script>  
<main id="main" class="main">
<div class="pagetitle">
<h1>Laporan Penerimaan TBS Harian per <?php echo $ket ?></h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Unit  </span>
            <select name="pu" id="pu" class="form-control" style="width:75%">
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
                    <span class="input-group-text" id="inputGroupPrepend2">Show</span>
            <select name="shw" id="shw" class="form-control" aria-describedby="inputGroupPrepend2">
            <option value="<?php echo $shw ?>"  selected><?php echo $shw ?></option>
            <option value="Tanggal" <?php if($shw == 'Tanggal'){ echo 'disabled';}else{echo'';} ?> >Tanggal</option>
            <option value="Jam" <?php if($shw == 'Jam'){ echo 'disabled';}else{echo'';} ?> >Jam</option>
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
<!--<table id="example" class="table table-hover table-bordered" width="100%"> -->
<table id="example" class="table-hover table-bordered" width="100%">                                                               
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="position: sticky;left: 0; z-index: 3;text-align:center;vertical-align:middle">Unit</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Uraian</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Ket</th>
<?php
foreach($data_show as $key=>$val){
echo '<th class="text-white bg-primary" style="vertical-align:middle;color:'.$val['wrn'].';background:'.$val['bgn'].';text-align:center;background-color:#00F;">'.$val['tgl'].'</th>'; } ?>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">sdHi</th>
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

echo '<tr style="border: 1px solid black">';

echo '
<td class="td" style="position:sticky; left: 0; z-index: 2;vertical-align:middle;text-align:center;background-color:'.$bb.'" >'.uk($region).'</td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:'.$bb.'">Internal</td>';
//INTERNAL TON
echo '
<td class="td" style="vertical-align:middle;text-align:center;background-color:'.$bb.'">Ton</td>';
$sd = 0;
foreach($data_show as $key=>$v){ 
$sql = mysqli_query($conn, "SELECT sum(".$v['tgl2'].") as kg FROM db_produksi_perjam where tahun='$thn1' and periode='$bln1' and ket='TON' and int_ext='I' and ".$esum."  " ); 
while ($row = mysqli_fetch_array($sql)){ $kg = $row['kg'];} $sd += $kg; 
	if($kg==0){$kg='';}else{$kg= number_format($kg,$r);}
	  echo '<td class="td" style="vertical-align:middle;text-align:right;background-color:'.$bb.'">'.$kg.'</td>'; }
	  echo '<td class="td" style="vertical-align:middle;text-align:right;background-color:'.$bb.'">'.number_format($sd,$r).'</td> 
 	  </tr>';

//INTERNAL RIT
echo '
<td class="td"></td><td class="td"></td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:'.$bb.'">Rit</td>';
$sd = 0;
foreach($data_show as $key=>$v){
$sql = mysqli_query($conn, "SELECT sum(".$v['tgl2'].") as kg FROM db_produksi_perjam where tahun='$thn1' and periode='$bln1' and ket='RIT' and int_ext='I' and ".$esum."  " ); 
$rit = 0;
while ($row = mysqli_fetch_array($sql)){ $g = $row['rit']; if($g>0){$rit=$rit+1;}else{$rit=$rit;} } $sd +=$rit; 
	if($rit==0){$rit='';}else{$rit= number_format($rit,0);}
	  echo '<td class="td" style="vertical-align:middle;text-align:right;background-color:'.$bb.'">'.$rit.'</td>'; }
	  echo '<td class="td" style="vertical-align:middle;text-align:right;background-color:'.$bb.'">'.$sd.'</td> 
 	  </tr>';
	  
//EKSTERNAL 
 echo '<tr>	
<td class="td"></td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:'.$bb.'">Eksternal</td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:'.$bb.'">Ton</td>';
$sd = 0;
foreach($data_show as $key=>$v){
$sql = mysqli_query($conn, "SELECT sum(".$v['tgl2'].") as kg FROM db_produksi_perjam where tahun='$thn1' and periode='$bln1' and ket='TON' and int_ext='E' and ".$esum."  " ); 
while ($row = mysqli_fetch_array($sql)){ $kg = $row['kg'];} $sd +=$kg;
	if($kg==0){$kg='';}else{$kg= number_format($kg,$r);}
	  echo '<td class="td" style="vertical-align:middle;text-align:right;background-color:'.$bb.'">'.$kg.'</td>'; }
	  echo '<td class="td" style="vertical-align:middle;text-align:right;background-color:'.$bb.'">'.number_format($sd,$r).'</td> 
 	  </tr>'; 
//EKSTERNAL RIT
echo '
<td class="td"></td><td class="td"></td>
<td class="td" style="vertical-align:middle;text-align:center;background-color:'.$bb.'">Rit</td>';
$sd = 0;
foreach($data_show as $key=>$v){
$sql = mysqli_query($conn, "SELECT sum(".$v['tgl2'].") as kg FROM db_produksi_perjam where tahun='$thn1' and periode='$bln1' and ket='RIT' and int_ext='E' and ".$esum."  " ); 
$rit = 0;
while ($row = mysqli_fetch_array($sql)){ $g = $row['rit']; if($g>0){$rit=$rit+1;}else{$rit=$rit;} } $sd +=$rit; 
	if($rit==0){$rit='';}else{$rit= number_format($rit,0);}
	  echo '<td class="td" style="vertical-align:middle;text-align:right;background-color:'.$bb.'">'.$rit.'</td>'; }
	  echo '<td class="td" style="vertical-align:middle;text-align:right;background-color:'.$bb.'">'.$sd.'</td> 
 	  </tr>';
//TOTAL ANGKUT TBS TON
 echo '<tr>	
<td class="td"></td>
<td class="td" style="vertical-align:middle;text-align:center;font-weight:bold;text-align:center;background-color:#fceef0">Total</td>
<td class="td" style="vertical-align:middle;text-align:center;font-weight:bold;text-align:center;background-color:#fceef0">Ton</td>';
$sd = 0;
foreach($data_show as $key=>$v){
$sql = mysqli_query($conn, "SELECT sum(".$v['tgl2'].") as kg FROM db_produksi_perjam where tahun='$thn1' and periode='$bln1' and ket='TON' and ".$esum."  " ); 
while ($row = mysqli_fetch_array($sql)){ $kg = $row['kg']; } $sd += $kg;
	if($kg==0){$kg='';}else{$kg= number_format($kg,$r);}
	  echo '<td class="td" style="vertical-align:middle;text-align:right;font-weight:bold;text-align:right;background-color:#fceef0">'.$kg.'</td>'; }
	  if($sd==0){$sd='';}else{$sd= number_format($sd,$r);}
	  echo '<td class="td" style="vertical-align:middle;text-align:right;font-weight:bold;text-align:right;background-color:#fceef0">'.$sd.'</td> 
 	  </tr>'; 	  
//TOTAL ANGKUT TBS RIT
echo '
<td class="td"></td><td class="td"></td>
<td class="td" style="vertical-align:middle;text-align:center;font-weight:bold;text-align:center;background-color:#fceef0">Rit</td>';
$sd = 0;
foreach($data_show as $key=>$val){
$sql = mysqli_query($conn, "SELECT sum(".$v['tgl2'].") as kg FROM db_produksi_perjam where tahun='$thn1' and periode='$bln1' and ket='RIT' and ".$esum."  " ); 
$rit = 0;
while ($row = mysqli_fetch_array($sql)){ $g = $row['rit']; if($g>0){$rit=$rit+1;}else{$rit=$rit;} } $sd +=$rit; 
	if($rit==0){$rit='';}else{$rit= number_format($rit,0);}
	  echo '<td class="td" style="vertical-align:middle;text-align:right;font-weight:bold;text-align:right;background-color:#fceef0">'.$rit.'</td>'; }
	  echo '<td class="td" style="vertical-align:middle;text-align:right;font-weight:bold;text-align:right;background-color:#fceef0">'.$sd.'</td> 
 	  </tr>';	
}
 ?>
 </tr>
 </tbody>
</table>
</div></div></div>

</div></div></div></div></section>

    <link rel="stylesheet" href="../media/popup_bar/demos.css" type="text/css" media="screen" />

    <script src="../media/popup_bar/libraries/RGraph.common.core.js" ></script>
    <script src="../media/popup_bar/libraries/RGraph.common.dynamic.js" ></script>
    <script src="../media/popup_bar/libraries/RGraph.common.tooltips.js" ></script>
    <script src="../media/popup_bar/libraries/RGraph.modaldialog.js" ></script>
	<script src="../media/popup_bar/libraries/RGraph.drawing.yaxis.js"></script>
	<script src="../media/popup_bar/libraries/RGraph.gauge.js"></script>    
    <script src="../media/popup_bar/libraries/RGraph.bar.js" ></script>
    <script src="../media/popup_bar/libraries/RGraph.line.js" ></script>
    <script src="../media/popup_bar/demos.js" ></script>
    

<?php
$esum = esum($pu);
$kg = array();
$rit = array();
foreach($data_show as $key=>$val){
$sql_kg = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN ".$esum." and left(kendaraan,2)='DT' and ".$val['whr']." THEN netto ELSE 0 END) AS kgint,
						SUM(CASE WHEN ".$esum." and left(kendaraan,2)<>'DT' and ".$val['whr']." THEN netto ELSE 0 END) AS kgext
						FROM db_produksi_btec  " ); 
while ($row = mysqli_fetch_array($sql_kg)){ $kgint = $row['kgint']; $kgext = $row['kgext']; }
	array_push($kg, array("internal" => $kgint, "eksternal" => round($kgext,0), "tgl" => $val['tgl'] )); 
	//array_push($rit, array("x" => $ms, "y" => round($act,0) )); 
}
//echo json_encode($kg);
//--------------------------------------------------------------------     
 ?>
 
    <script>
       // window.onload = function ()
       // {
       //     ModalDialog.Show('string:<div style="text-align: center; padding: 15px"><canvas id="cvs" width="750" height="350" style="border: 1px solid #ddd; box-shadow: 1px 1px 2px #ccc">[No canvas support]</canvas><br /><a href="javascript:ModalDialog.close()">[Close dialog]</a></div>');
    
           		
	//linewidth = 5;

    //new RGraph.Line({
    //    id: 'cvs',		
    //    data: [[<?php //foreach($kg as $key=>$val){ echo $val['internal'].','; } ?>], 
	//		   [<?php //foreach($kg as $key=>$val){ echo $val['eksternal'].','; } ?>]],
    //    options: {
			//showInLegend: true, XX
	//		spline: true,
	//		tooltips: '%{property:xaxisLabels[%{dataset}]}',
	//		xaxisLabels: [<?php //foreach($kg as $key=>$val){ echo $val['tgl'].','; } ?>],
    //        marginLeft: 55,
    //        marginRight: 35,
    //        marginBottom: 35,
    //        marginTop: 35,
    //        yaxisScaleZerostart: true,
    //        xaxisLabelsOffsety: 5,
    //        tickmarksStyle: null,
    //        backgroundGridDashed: true,
    //        shadow: null,
    //        highlightStyle: 'halo',

    //        trendline: true,
    //        trendlineMargin: 15,
            //trendlineColors: ['red','pink'], XX
            //trendlineLinewidth: 1, XX
            //trendlineDotted: true, XX
    //        trendlineDashed: true,
            //trendlineDashArray: [5,10], XX
						
     //       colors: ['#0091FE','#90AA00'],
	//		backgroundColor: 'Gradient(#aaf:white)',
            //backgroundColor: '#eee', XX
     //       backgroundGridColor: 'white',
     //       backgroundGridVlines: false,
     //       xaxis: false,
     //       yaxis: false,
            //yaxisScaleMax: 180, XX
     //       yaxiScaleDecimals: 2,
     //       textSize: 8,
     //       textColor: '#0091FE',
     //       marginLeft: 40,
            //marginRight:300, XX
     //       yaxisLabelsCount: 6,
     //       tickmarksStyle: 'dot',
     //       tickmarksSize: 5,
     //       tickmarksStyleDotLinewidth: 1,
						
      //      tooltips: function ()
      //      {
      //          return '\0';
      //      }
      //  }
    //}).draw();
    
    
//-----------------------------------------------------------------------------------------------
			//new RGraph.Line({
            //    id: 'cvs',
            //    data: [12,18,10,9,6,20,18],
            //    options: {
            //        tooltips: '%{property:xaxisLabels[%{dataset}]}',
            //        xaxisLabels: ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'],
            //        yaxisScaleUnitsPost: 'k',
            //        shadow: false,
            //        colors: ['red'],
            //        colorsStroke: 'rgba(0,0,0,0)',
            //        textSize: 14,
            //        title: 'A Bar chart inside a ModalDialog',
            //        yaxisTickmarksCount: 5,
            //        xaxis: false
            //    }
            //}).draw();
            
            //RGraph.tooltips.style.zIndex = 99999;
			
//-----------------------------------------------------------------------------------------------	
//line = new RGraph.Line({
//        id: 'cvs',
//        data: [
//            [ <?php //foreach($kg as $key=>$val){ echo $val['internal'].','; } ?> ],
//            [ <?php //foreach($kg as $key=>$val){ echo $val['eksternal'].','; } ?> ]
//        ],
//        options: {
//            colors: ['#90AA00', '#0091FE'],
//            //backgroundColor: '#eee',
//            backgroundGridColor: 'white',
//            backgroundGridVlines: false,
//            xaxis: false,
//            yaxis: false,
//            //yaxisScaleMax: 180,
//            yaxiScaleDecimals: 2,
//            textSize: 8,
//            textColor: '#0091FE',
//            marginLeft: 40,
//            //marginRight:300,
//            yaxisLabelsCount: 6,
//            tickmarksStyle: 'dot',
//            tickmarksSize: 5,
//            tickmarksStyleDotLinewidth: 1,
//            shadow: false
//        }
//    }).trace({frames: 60});
    
//    grad = line.context.createLinearGradient(825 - 65,0,825 + 65,0);
//    grad.addColorStop(0, 'green');
//    grad.addColorStop(0.4, 'yellow');
//    grad.addColorStop(0.6, 'yellow');
//    grad.addColorStop(1, 'red');



    //gauge = new RGraph.Gauge({
    //    id: 'cvs',
    //    value: 57,
    //    min: 0,
    //    max: 100,
    //    options: {
    //        centerx: 825,
    //        centery: 63,
    //        radius: 75,
    //        anglesStart: 3.14 - 0.785,
    //        anglesEnd: 6.28 + 0.785,
    //        colorsGreenEnd: 100,
    //        colorsRedStart: 100,
    //        colorsYellowColor: 'transparent',
    //        colorsRedColor: 'transparent',
    //        colorsGreenColor: grad,
    //        textColor: 'gray',
    //        labelsCount: 0,
    //        labelsValue: true,
    //        labelsValueBounding: false,
    //        labelsValueColor: '#aaa',
    //        labelsValueUnitsPost: '%',
    //        tickmarksLargeColor: 'transparent',
    //        tickmarksSmallColor: 'transparent',
    //        shadow: false,
    //        needleColors: ['blue'],
    //        backgroundColor: 'rgba(0,0,0,0)',
    //        borderOuter: 'rgba(0,0,0,0)',
    //        borderInner: 'rgba(0,0,0,0)',
    //        borderOutline: 'rgba(0,0,0,0)'
    //  }
    //}).on('beforedraw', function (obj)
    //{
        // On the first frame obj.centerx is not defined, but
        // it is on subsequent frames
    //    obj.path(
    //        'b a % % 60 0 6.28 false f rgba(232,232,232,.5)',
    //        obj.centerx, obj.centery
    //    );
    //}).draw();

    //gauge = new RGraph.Gauge({
    //    id: 'cvs',
     //   value: 34,
    //    min: 0,
    //    max: 100,
    //    options: {
    //        centerx: 825,
    //        centery: 187,
    //        radius: 75,
    //        anglesStart: 3.14 - 0.785,
    //        anglesEnd: 6.28 + 0.785,
    //        colorsGreenEnd: 100,
    //        colorsRedStart: 100,
    //        colorsYellowColor: 'transparent',
    //        colorsRedColor: 'transparent',
    //        colorsGreenColor: grad,
    //        textColor: 'transparent',
    //        tickmarksLargeColor: 'transparent',
    //        tickmarksSmallColor: 'transparent',
    //        shadow: false,
    //        needleColors: ['blue'],
    //        backgroundColor: 'rgba(0,0,0,0)',
    //        borderOuter: 'rgba(0,0,0,0)',
    //        borderInner: 'rgba(0,0,0,0)',
     //       borderOutline: 'rgba(0,0,0,0)',
    //        labelsValue: true,
    //        labelsValueColor: '#aaa',
    //        labelsValueBounding: false,
    //        labelsValueUnitsPost: 'km/h'
    //    }
    //}).on('beforedraw', function (obj)
    //{
        // On the first frame obj.centerx is not defined, but
        // it is on subsequent frames
    //    obj.path(
    //        'b a % % 60,0,6.28, false f rgba(232,232,232,.5)',
    //        obj.centerx, obj.centery
    //    );
    //}).draw();



    // Draw the right hand Y-axis using the drawing API
    //yaxis = new RGraph.Drawing.YAxis({
    //    id: 'cvs',
    //    x: line.canvas.width - line.marginRight,
    //    options: {
    //        yaxis: false,
    //        yaxisPosition: 'right',
    //        yaxisScaleMax: 8,
    //        yaxiScaleDecimals: 1,
    //        textSize: 8,
    //        textColor: '#90AA00',
    //        colors: ['transparent']
    //    }
    //}).draw();
//-----------------------------------------------------------------------------------------------	
   //     }
    </script>
<link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
<style type="text/css">div.ui-datepicker{font-size:16px; text-align:center; }</style> 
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
            $( "#pl" ).datepicker("setDate", date2);
        } });
    $( "#pl" ).datepicker({ dateFormat: "dd-mm-yy",changeMonth: true, changeYear: true,
	beforeShowDay: function(date) {
					if (date.getFullYear() <= 2023) { return [true, '']; } 
					else { return [false, '', 'Unavailable']; }
				}, 
	}); });	
</script>


