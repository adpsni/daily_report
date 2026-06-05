<?php include 'index.php';  include 'fungsi.php';  
if(isset($_GET['pi'])==''){$pi = date("d-m-Y",strtotime("-1 days",time()));}else{$pi = $_GET['pi'];}
?>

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
<main id="main" class="main">
<div class="pagetitle">
<h1>Productivitas DT</h1>
</div><!-- End Page Title -->


<div class="row"><div class="col-lg-12">
<!-- Browser Default Validation -->
<form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >

                <!-- <div class="col-md-2">
                <div class="input-group">
                <span class="input-group-text" id="inputGroupPrepend2">Unit</span>
                    <select name="pu" class="maxwidth form-select" id="pu">
                    <option value="<?php //echo $pu ?>" ><?php //echo uk($pu) ?></option>
					<?php //$q2 = mysqli_query($conn,"select * from db_region where em='BGA' or em='REGION' or em='ESTATE' ");
                    //while ($data = mysqli_fetch_array($q2)) {
                    //if($pu == $data['nama_region']){ $f = 'disabled';}else{$f = '';}
                    //echo "<option value=".$data['nama_region']." $f>".uk($data['nama_region'])."</option>"; } ?>
                    </select>                                       
                </div>
                </div>   -->
                            
                <div class="col-md-2">
                <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Tgl Hi</span>
                    <input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />              
                </div>
                </div>

                <div class="col-1">
                <button type="submit" name="ambil" id="ambil" class="btn btn-success">Kalkulasi</button>
                </div>                
                                                                
            </form>
</div></div>  
<br> 
<div id="progress" class="progress-bar" role="progressbar" style="width:590px;border:1px solid #ccc;"></div>
<div id="isian"></div> 
<?php  
if(isset($_GET['ambil'])){
    //$time_sekarang = $_GET['pi'];
    $skr = date("Y-m-d",strtotime($_GET['pi']));
    if(substr(substr($skr,5,2),0,1)==0){$bln = substr(substr($skr,5,2),1);}else{$bln = substr($skr,5,2);}
    $thn = substr($skr,0,4);

    //$y1 = date("Y-m-d",strtotime("-1 days",$skr));
    //$y2 = date("Y-m-d",strtotime("-0 days",$skr));
    $dtgl = array($skr); ?>                                                      
    <?php
    foreach($dtgl as $key=>$y){
        if(substr(substr($y,8,2),0,1)==0){$tgl2 = 'tgl'.substr(substr($y,8,2),1);}else{$tgl2 = 'tgl'.substr($y,8,2);}
        if(substr(substr($y,5,2),0,1)==0){$bln1 = substr(substr($y,5,2),1);}else{$bln1 = substr($y,5,2);}
        $thn1 = substr($y,0,4);	
            $udt = 0;
            $result = mysqli_query($conn,"SELECT * FROM db_produksi_btec where left(dateout,10)='$y' group by traksi,estate,int_ext order by estate,int_ext ");
            while($row = mysqli_fetch_array($result)) { $udt++;
                $percent = intval($udt/mysqli_num_rows($result) * 100)."%";	
                echo '<script language="javascript">
                document.getElementById("progress").innerHTML="<div style=\"width: '.$percent.'; height:25px; background-color:#006;\">'.$percent.'</div>";
                document.getElementById("isian").innerHTML="Update : '.date("d-m-Y",strtotime($y)).' => '.$traksi.'|'.$estate.'|'.$stt.'";</script>';

                $traksi = $row["traksi"]; $estate = $row["estate"]; $stt = $row["int_ext"];
                $akt_ton = 'ATB'.$stt;
                $akt_rit = 'RTB'.$stt;
                $btec = mysqli_query($conn, "SELECT 
                SUM(CASE WHEN left(dateout,10)='$y' and traksi='$traksi' and estate='$estate' and int_ext='$stt' THEN netto ELSE 0 END) AS ton, 
                SUM(CASE WHEN left(dateout,10)='$y' and traksi='$traksi' and estate='$estate' and int_ext='$stt' THEN 1 ELSE 0 END) AS rit FROM db_produksi_btec ");
                while($r = mysqli_fetch_array($btec)) { $ton = $r['ton']; $rit = $r['rit']; }
                $whr = " tahun='$thn1' and periode='$bln1' and traksi='$traksi' and estate='$estate' ";
                $result_ton=mysqli_query($conn, "select * from db_trs_tbsint_harian where $whr and id_detail='$akt_ton' ");
                $result_rit=mysqli_query($conn, "select * from db_trs_tbsint_harian where $whr and id_detail='$akt_rit' ");
                    if(mysqli_num_rows($result_ton) > 0){
                        mysqli_query($conn,"update db_trs_tbsint_harian set ".$tgl2."='$ton' where $whr and id_detail='$akt_ton' ");
                    }
                    if(mysqli_num_rows($result_rit) > 0){
                        mysqli_query($conn,"update db_trs_tbsint_harian set ".$tgl2."='$rit' where $whr and id_detail='$akt_rit' ");
                    }	
                        
            }
    }
}
?>
<link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../XJQuery/jquery-1.9.1.js"></script>
<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
<style type="text/css">
div.ui-datepicker{font-size:16px; text-align:center; }
.maxwidth {
  max-width:150px;
}

.maxwidth > option {
  max-width:150px;
  background: #000;
  color: #fff;
}

.maxwidth > option:hover {
  background:red;
}
</style> 
<script type="text/javascript">
	$(document).ready(function(){		
	$("#pi, #pl").datepicker({buttonImageOnly: true, changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy"});
	})
	
</script>
<script>
$(document).ready(function () {
    var table = $('#example2').DataTable( {
        "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 50,
		//responsive: true,
		//paging: false,	   		
		bSort: false,
		fixedColumns: true,
		fixedColumns: {left: 2 },		
        fixedHeader: {
            header: true,
            footer: true
        }
    } );

    var table = $('#example').DataTable( {
        "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 50,
		//responsive: true,
		//paging: false,	   		
		bSort: false,
		fixedColumns: true,
		fixedColumns: {left: 2 },		
        fixedHeader: {
            header: true,
            footer: true
        }
    } );

//$('#example tr').eq(i).children().eq(4).html(); 
			
    });
</script>