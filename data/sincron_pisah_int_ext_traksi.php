<?php  include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
$time_sekarang = time();	     
if(isset($_GET['tgl'])==''){$tgl = date("d-m-Y",strtotime("-0 days",$time_sekarang));}else{$tgl = date("d-m-Y",strtotime($_GET['tgl']));}
//if($tgl==''){$tgl = date("d-m-Y",strtotime($time_sekarang));}else{$tgl = date("d-m-Y",strtotime($tgl));}
$tanggal = date("Y-m-d",strtotime($tgl));
$tmin = date('01-m-Y', strtotime($tgl));
$tmax = date('t-m-Y', strtotime($tgl));
?>
<main id="main" class="main">
<div class="pagetitle">
<h1>Pisah Angkutan Internal & Eksternal</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->

<div class="row"><div class="col-lg-12">
<form class="row g-2" >              

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Tgl : </span>
                    <input type="text" name="tgl" id="tgl" class="form-select" value="<?php echo $tgl ?>" maxlength="10" readonly />
                  </div>
                </div>
                
<div class="col-2">
<button id="aksi" class="btn btn-primary">Kalkulasi</button>
</div>              
</form>
</div></div>  
 <!-- ============================================================== -->  
<div id="progress" class="progress-bar" role="progressbar" style="width:590px;border:1px solid #ccc;"></div>
<div id="isian"></div>                 
                                        

<?php if(isset($_GET['tgl'])){
//================================ 
$d = 0;
$data1=mysqli_query($conn, "select * from db_produksi_btec where left(dateout,10)='$tanggal' ");
while($r = mysqli_fetch_array($data1)) { $kendaraan = $r['kendaraan']; if(substr($r['int_ext'],0,2)=='DT'){$int_ext='I';}else{$int_ext='E';} $d++;
mysqli_query($conn,"update db_produksi_btec set int_ext='$int_ext' where left(dateout,10)='$tanggal' and kendaraan='$kendaraan'  ");
//echo 'Cek : '.$d.' | '.$r['traksi'].' | '.$r['estate'].' | '.$r['kendaraan'].' | '.$int_ext;
$pt = intval($d/mysqli_num_rows($data1) * 100)."%";
echo '<script language="javascript">
document.getElementById("progress").innerHTML="<div style=\"width: '.$pt.'; height:25px; background-color:#006;\">'.$pt.'</div>";
document.getElementById("isian").innerHTML=" Update : '.ribu($d).'/'.ribu(mysqli_num_rows($data1)).' | '.$r['traksi'].' | '.$r['estate'].' | '.$r['kendaraan'].' | '.$int_ext.' ";</script>';	
}

//================================
echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:100%; height:25px; background-color:#006;\">100%</div>";</script>';
echo '<script language="javascript">alert("Proses sincron Data [Management Panen Bulanan] selesai...");</script>';
} //$_GET['tgl'] ?>
</script> 
<link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../XJQuery/jquery-1.9.1.js"></script>
<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
<style type="text/css">div.ui-datepicker{font-size:16px; text-align:center; }</style> 
<script type="text/javascript">
//$(document).ready(function(){ $("#pi, #pl").datepicker({buttonImageOnly: true, changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy"});	})
$(document).ready(function(){
    $( "#tgl" ).datepicker({ dateFormat: "dd-mm-yy", changeMonth: true, changeYear: true,
        onClose: function() {
            var date2 = $('#tgl').datepicker('getDate');
            date2.setDate(date2.getDate()-1)
            $( "#pl" ).datepicker("setDate", date2);
        } });
    $( "#pl" ).datepicker({ dateFormat: "dd-mm-yy" }); });	
</script>