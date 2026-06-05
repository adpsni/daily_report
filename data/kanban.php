<?php  include 'index.php';  include 'fungsi.php'; 
$time_sekarang = time();	     
if($user_name=='Administrator' or $user_name=='Admin'){$balik = 'BGA';}
elseif(substr($user_name,0,3)=='REG' or substr($user_name,0,3)=='Are' or substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
$balik = $user_name;}else{$balik = '';}
if(isset($_GET['pu'])==''){$pu = $balik;}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (rank='BGA' or rank='MILL' or rank='ESTATE' )  ");	
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;} 
if(isset($_GET['pi'])==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if($pi==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $pi;}

$w0=substr($pi,8,2); 
$xb0 = substr($pi,5,2); 
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
$thn1 = substr($pi,0,4); $thn2 = $thn1-1;

?>
<main id="main" class="main">
<div class="pagetitle">
<h1>Data Kanban</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<style type="text/css" title="currentStyle">
			@import "../media/media_datatable/css/demo_page.css";
			@import "../media/media_datatable/css/demo_table.css";
			@import "../media/media_datatable/examples_support/syntax/css/shCore.css";
		</style>                                      
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.js"></script>
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf-8" src="../media/media_datatable/media_FixedColumns/js/FixedColumns.js"></script>  
<script type="text/javascript" language="javascript" src="../media/media_datatable/examples_support/syntax/js/shCore.js"></script>  
<style type="text/css">
.table { font-family: arial, sans-serif;
 /* border-collapse: collapse; */
}
.th {
/*  width: 126px; */
  height: 20px; padding: 0px 16px; text-align: left; background-color: #fafafa; }
.td { height: 20px; max-height: 56px; overflow: hidden; border-bottom: 2px solid #dddddd; border-left: 2px solid #dddddd; font-size:12px}
.pink_color {background-color: pink;}
.table_wrapper { position: relative;}
.table_scroll {  height: 73vh; overflow: auto;}
.table_wrapper table { width: 100%;}
.table_wrapper table thead th .text { position: absolute; z-index: 2;}
.tableFixHead{  overflow: auto; height: 70vh; }
.tableFixHead thead th { position: sticky; top: 0; z-index: 1; }
@media only screen and (min-width: 1440px) {
  .table_scroll { height: 77vh; overflow: auto; } }
  
.table-responsive>.fixed-column {
    position: absolute;
    display: inline-block;
    width: auto;
    border-right: 2px solid #ddd;
	border-bottom: 2px solid #dddddd; border-left: 2px solid #dddddd;
    background:#FFF;}
@media(min-width:768px) {
    .table-responsive>.fixed-column {
        display: none; } }  
</style>

<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Unit  </span>
            <select name="pu" id="pu" class="form-control" aria-describedby="inputGroupPrepend2">
			<option value="<?php echo $pu ?>"  selected><?php echo uk($pu) ?></option>
			<?php $q2 = mysqli_query($conn,"select * from db_region where nama_region='BGA' or rank='MILL' or rank='ESTATE' ");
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
                  </div>
                </div>
                
                <div class="col-2">
                  <button type="submit" name="btec" id="btec" class="btn btn-primary">Kalkulasi</button>
                </div>
                
                  <div class="col-md-3">
                  <div class="input-group">
                    <span class="input-group-text" id="inputdown">Export</span>
                    <select id="export" class="form-control" aria-describedby="inputdown" >
                    <option value="" selected>--</option>
                    <option value="1">Excel Indonesia</option>
                    <option value="2">Excel English</option>
                    </select>   
                    <span class="input-group-text" >
                    <a id="download" name="download"><img src="../img/download.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>               
                  </div>
                </div>
                
              </form>
</div></div>  
<br> 
<?php include 'conn.php';
if(isset($_GET['btec'])){
$tabel = $db['dbname'].".wbdata";
$data = array();
if($pu=='BGA'){$get_sort = "millcode>''"; $order_data='order by millcode, datein';}
elseif(substr($pu,3,1)=='M'){$get_sort = "millcode='".$pu."'"; $order_data='order by datein';}
elseif(substr($pu,3,1)=='E'){$get_sort = "unitcode='".$pu."'"; $order_data='order by datein';}
$sql = mysqli_query($GLOBALS['kanban'], "SELECT * FROM ".$db['dbname'].".wbdata where ".$get_sort." and left(dateout,10)='$pi' ".$order_data." " ); //group by millcode
while ($row = mysqli_fetch_array($sql)){
	array_push($data, array("MILLCODE" => $row['MILLCODE'], "IDWB" => $row['IDWB'],
							"TICKETNO2" => $row['TICKETNO2'], "TRPNAME" => $row['TRPNAME'],
							"PRODUCTCODE" => $row['PRODUCTCODE'], "SPBNO" => $row['SPBNO'],
							"UNITCODE" => $row['UNITCODE'], "DIVCODE" => $row['DIVCODE'],
							"VEHNOCODE" => $row['VEHNOCODE'], "DRIVER" => $row['DRIVER'],
							"DATEIN" => $row['DATEIN'], "DATEOUT" => $row['DATEOUT'],
							"TAHUNTANAM" => $row['TAHUNTANAM'], "JMLHJJG" => $row['JMLHJJG'],
							"BRONDOLAN" => $row['BRONDOLAN'], "WEI1ST" => $row['WEI1ST'],
							"WEI2ND" => $row['WEI2ND'], "NETTO" => $row['NETTO'],
							"updateby" => $row['updateby'], "Revised" => $row['Revised'] ));  };
							
//GET BTEC	 ========================================================		
$mill = array();
$per_mill = array();
$gm = mysqli_query($conn, "SELECT * FROM db_region WHERE rank='MILL' order by nama_region  ");	
while ($m = mysqli_fetch_array($gm)) { array_push($mill, array("mill" => $m['nama_region'] ));  }

$api_bearer		= "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MzcyNzY1NjIsImlzcyI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSIsImF1ZCI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSJ9.oPGZ5GIaWbS4UY01lA5lcbkSS2ZDPyma91U6SXQbfvA";
$mh_btec = curl_multi_init();
$headers = array('Authorization: Bearer '.$GLOBALS['api_bearer']);	

foreach($mill as $key=>$val){
$btec = curl_init();	
curl_setopt($btec, CURLOPT_URL			, 'http://btec.bumitama.com:5005/api/getkanban/'.$real_date.'/'.$val['mill']);
curl_setopt($btec, CURLOPT_RETURNTRANSFER	, 1);
curl_setopt($btec, CURLOPT_HTTPHEADER		, $headers);
curl_multi_add_handle($mh_btec,$btec);	
//}
		
$running=null;
do { curl_multi_exec($mh_btec,$running); } while ($running > 0);
$result_btec =  json_decode(curl_multi_getcontent($btec),true);
//print_r($result_btec).'<br>';
foreach($result_btec as $key=>$val){
array_push($per_mill, array("MILLCODE" => $val['millcode'],
						"TICKETNO2" => $val['ticketnO2'],
						"SPBNO" => $val['spbno'],
						"unigp" => $val['unigp'],
						"unirg" => $val['unirg'],
						"uniar" => $val['uniar'],
						"UNITCODE" => $val['unitcode'],
						"DIVCODE" => $val['divcode'],
						"VEHNOCODE" => $val['vehnocode'],
						"DRIVER" => $val['driver'],
						"DATEIN" => $val['datein'],
						"DATEOUT" => $val['dateout'],
						"WEI1ST" => $val['weI1ST'],
						"WEI2ND" => $val['weI2ND'],
						"NETTO" => $val['netto']
						));	}	}
curl_multi_close($mh_btec);
}
//	 ========================================================								
		echo '                                       
<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<br>
<div style="padding-top: 3px;">
    <div class="table_wrapper">
        <div class="tableFixHead">
            <table class="table">
<thead>
		<th class="text th" style="position: sticky;left: 0; z-index: 3;text-align:center; background-color:#00F;vertical-align:middle;color:#FFF">MILLCODE</th>
		<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">TICKETNO2</th>
		<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">SPBNO</th>
		<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">UNIT</th>
		<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">DIV</th>		
		<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">DRIVER</th>
		<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">VEHNOCODE</th>
		<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">DATEIN</th>
		<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">DATEOUT</th>
		<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">WEI1ST</th>
		<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">WEI2ND</th>
		<th class="text th" style="vertical-align:middle;text-align:center; background-color:#00F;color:#FFF">NETTO</th></tr>';
		$total = 0;
		foreach($data as $key=>$val){
			$total += $val['NETTO'];
			echo '<tr><td style="position:sticky; left: 0; z-index: 2;text-align:center">'.$val['MILLCODE'].'</td>
			<td class="td" style="text-align:center">'.$val['TICKETNO2'].'</td>
			<td class="td" style="text-align:center">'.$val['SPBNO'].'</td>
			<td class="td" style="text-align:center">'.$val['UNITCODE'].'</td>
			<td class="td" style="text-align:center">'.$val['DIVCODE'].'</td>
			<td class="td style="text-align:left"">'.$val['DRIVER'].'</td>
			<td class="td" style="text-align:center">'.$val['VEHNOCODE'].'</td>
			<td class="td" style="text-align:center">'.$val['DATEIN'].'</td>
			<td class="td" style="text-align:center">'.$val['DATEOUT'].'</td>
			<td class="td" style="text-align:right">'.number_format($val['WEI1ST'],0).'</td>
			<td class="td" style="text-align:right">'.number_format($val['WEI2ND'],0).'</td>
			<td class="td" style="text-align:right">'.number_format($val['NETTO'],0).'</td>
			</tr>';
		}
		echo '</table>';
		
		echo '</div></div></div>';
		echo '<br><strong>Total : '.number_format($total,0).' Kg</strong>';
		echo '</div></div></div></div></section>';					

		
?>
		

        
<script type="text/javascript">
$(document).ready(function(){
$('#download').click(function () {
f = document.getElementById('export').value;	
if(f==''){
document.getElementById('export').focus();
}else{
if(f==3){
var url = "../pdf/createpdf?pu=<?php echo $pu?>&pi=<?php echo $pi?>&file=" + f;	
window.location.href = url; 
}else{
var url = "../Excel/excel_kanban?pu=<?php echo $pu?>&pi=<?php echo $pi?>&ep=" + f;	
window.location.href = url; } }	
}); });
</script>          