<?php include 'index.php';  include 'fungsi.php';
$time_sekarang = time();	     
$skr = date("d-m-Y");
$tanggal = array();
if(isset($_GET['tgl_mulai'])){$tgl_mulai = $_GET['tgl_mulai'];}else{$tgl_mulai=date("d-m-Y",strtotime($skr));}
if(isset($_GET['tgl_sampai'])){$tgl_sampai = $_GET['tgl_sampai'];}else{$tgl_sampai=date("d-m-Y",strtotime($skr));}
//if(isset($_GET['thn'])){$thn1 = $_GET['thn'];}else{$thn1 =  substr($skr,0,4);}
//if(substr(substr($skr,5,2),0,1)==0){$bulan = substr(substr($skr,5,2),1);}else{$bulan = substr($skr,5,2);}
//if(substr(substr($skr,8,2),0,1)==0){$tgl = substr(substr($skr,8,2),1);}else{$tgl = substr($skr,8,2);}
//if(isset($_GET['bln'])){$bln1 = $bln;}else{$bln1 = $bulan;}
//if($bln1==10){$periode ='OKTOBER';}elseif($bln1==11){$periode ='NOVEMBER';}elseif($bln1==12){$periode ='DESEMBER';}
//else{$periode = bulan_angka($bln1);}
//$tg = mysqli_query($conn, "SELECT MIN(strtotime) as min, MAX(strtotime) as max FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' ");	
//while ($m = mysqli_fetch_array($tg)) { $tahir = $m['max']; $tawal = $m['min'];  }
//if($bln1==$bulan){$tahir = date("Y-m-d");}else{$tahir=$tahir;}
//$tahir2 = date("Y-m-d",strtotime("+".$n." days",$tawal));

$lst = mysqli_query($conn, "SELECT * FROM db_tgl where  strtotime>='$tgl_mulai' AND strtotime<='$tgl_sampai' ");
while ($m = mysqli_fetch_array($lst)) { array_push($tanggal, array("tgl" => $m['strtotime'] ));  }
//GET BTEC	 ========================================================	
if(isset($_GET['ambil'])){	
$contoh = array();
$mill = array();
$per_mill = array();
$gm = mysqli_query($conn, "SELECT * FROM db_region WHERE rank='MILL' order by nama_region  ");	
while ($m = mysqli_fetch_array($gm)) { array_push($mill, array("mill" => $m['nama_region'] ));  }

$api_bearer		= "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MzcyNzY1NjIsImlzcyI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSIsImF1ZCI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSJ9.oPGZ5GIaWbS4UY01lA5lcbkSS2ZDPyma91U6SXQbfvA";
$mh_btec = curl_multi_init();
$headers = array('Authorization: Bearer '.$GLOBALS['api_bearer']);	
//$real_date
foreach($tanggal as $key=>$v){
foreach($mill as $key=>$val){
$btec = curl_init();	
curl_setopt($btec, CURLOPT_URL				, 'http://btec.bumitama.com:5005/api/getdailyreport/internal/'.$v['tgl']."/".$val['mill']);
curl_setopt($btec, CURLOPT_RETURNTRANSFER	, 1);
curl_setopt($btec, CURLOPT_HTTPHEADER		, $headers);
curl_multi_add_handle($mh_btec,$btec);	
//}
		
$running=null;
do { curl_multi_exec($mh_btec,$running); } while ($running > 0);
$result_btec =  json_decode(curl_multi_getcontent($btec),true);
//print_r($result_btec).'<br>';
$no=0;
foreach($result_btec as $key=>$val){
	if( strlen($val['unitcode'])==4 and substr($val['dateout'],0,10)==$v['tgl'] ){ $no=$no+1;
		array_push($contoh, array("contoh" => 
		$no.'|'.$val['ticketnO2'].'|'.$val['datein'].'|'.$val['dateout'].'|'.$val['millcode'].'|'.
		$val['unigp'].'|'.$val['unirg'].'|'.$val['uniar'].'|'.$val['unitcode'].
		$val['divcode'].'|'.$val['netto'].'|'.$val['vehnocode'].'<br>' )); 
		
			array_push($per_mill, array(
				"transaksi" => $v['tgl'],
				"millcode" => $val['millcode'],
				"ticketnO2" => $val['ticketnO2'],
				"spbno" => $val['spbno'],
				"unigp" => $val['unigp'],
				"unirg" => $val['unirg'],
				"uniar" => $val['uniar'],
				"unitcode" => $val['unitcode'],
				"divcode" => $val['divcode'],
				"vehnocode" => $val['vehnocode'],
				"driver" => $val['driver'],
				"datein" => $val['datein'],
				"dateout" => $val['dateout'],
				"weI1ST" => $val['weI1ST'],
				"weI2ND" => $val['weI2ND'],
				"netto" => $val['netto']
			));	
	}	
}
}
}
curl_multi_close($mh_btec);
}
?>

<main id="main" class="main">
<div class="pagetitle">
<h1>Data TBS DT Internal dan Eksternal</h1>
<nav><ol class="breadcrumb">
</ol></nav></div><!-- End Page Title -->


<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >  

                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inhi">Mulai</span>
					<input type="text" name="tgl_mulai" id="tgl_mulai" class="form-select" value="<?php echo $tgl_mulai ?>" maxlength="10" readonly />
                  </div>
                </div>
                
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inhl">Sampai</span>
					<input type="text" name="tgl_sampai" id="tgl_sampai" class="form-select" value="<?php echo $tgl_sampai ?>" maxlength="10" readonly />
                  </div>
                </div>
                
                <div class="col-1">
                  <button type="submit" name="ambil" id="ambil" class="btn btn-success">Get [btec]</button>
                </div>                
                                                
              </form>
</div></div>  
<br> 
<div id="progress" class="progress-bar" role="progressbar" style="width:590px;border:1px solid #ccc;"></div>
<div id="isian"></div> 
<?php
// MENGAMBIL DATA DARI btec.bumitama.com =============================================>
if(isset($_GET['ambil'])){
//INSERT DAN UPDATE KE TABLE db_produksi_aktual_harian		
$udt = $total_tonase = 0;
foreach ($per_mill as $key=>$val){ $udt++;
$percent = intval($udt/count($per_mill) * 100)."%";	
$transaksi = $val['transaksi'];
$mill = $val['millcode'];
$ticketnO2 = $val['ticketnO2'];
$datein = $val['datein'];
$dateout = $val['dateout'];
$tgl_btec = substr($val['dateout'],0,10);
$div_btec = $val['unitcode'].$val['divcode'];
$kendaraan = $val['vehnocode'];
$wei1st = $val['weI1ST']/1000;
$wei2nd = $val['weI2ND']/1000;
$netto_data = $val['netto']/1000;
$div_data = substr($div_btec,0,4).substr($div_btec,5,1); 
$db_hasil=mysqli_query($conn, "select * from db_region where nama_region='$div_data' ");
while($row_hsl = mysqli_fetch_array($db_hasil)) {	$id_area = $row_hsl['ar']; $id_region = $row_hsl['rg']; $id_lokasi = $row_hsl['lokasi']; $status = $row_hsl['reg']; }

		$trs = mysqli_query($conn,"SELECT * FROM db_region where ar='$id_area' and rank='TRAKSI' ");
		while($rt = mysqli_fetch_array($trs)) { $traksi_est = $rt['nama_region']; }		
$cari = mysqli_query($conn, "SELECT * FROM db_produksi_btec where ticket='$ticketnO2' ");
if((mysqli_num_rows($cari)>0  or mysqli_num_rows($cari)==0) and strlen($div_btec)>0 and $tgl_btec == $real_date){$total_tonase += $netto_data;}
$print_total = number_format($total_tonase,0);
if(mysqli_num_rows($cari)>0 and strlen($val['unitcode'])==4 ){ //and $tgl_btec == $real_date
		echo '<script language="javascript">
		document.getElementById("progress").innerHTML="<div style=\"width: '.$percent.'; height:25px; background-color:#006;\">'.$percent.'</div>";
		document.getElementById("isian").innerHTML="Update : '.date_str($transaksi).' => '.date_str($tgl_btec).' | '.$div_data.' | '.round($netto_data,2).' ton => ('.$udt.' dari '.count($per_mill).')";</script>';	
		mysqli_query($conn,"update db_produksi_btec_spam set transaksi='$transaksi',
		mill='$mill',
		estate='$div_data',
		status='$status',
		id_area='$id_area',
		id_region='$id_region',
		id_lokasi='$id_lokasi',
		kendaraan='$kendaraan',
		wei1st='$wei1st',
		wei2nd='$wei2nd',
		netto='$netto_data' where ticket='$ticketnO2' ");		
}elseif(mysqli_num_rows($cari)==0 and strlen($val['unitcode'])==4 ){ //and $tgl_btec == $real_date
		echo '<script language="javascript">
		document.getElementById("progress").innerHTML="<div style=\"width: '.$percent.'; height:25px; background-color:#006;\">'.$percent.'</div>";
		document.getElementById("isian").innerHTML="Insert : '.date_str($transaksi).' => '.date_str($tgl_btec).' | '.$div_data.' | '.round($netto_data,2).' ton => ('.$udt.' dari '.count($per_mill).')";</script>';		
		mysqli_query($conn,"INSERT INTO db_produksi_btec_spam (ticket,transaksi,datein,dateout,mill,traksi,estate,status,id_area,id_region,id_lokasi,kendaraan,wei1st,wei2nd,netto ) 
VALUES ('$ticketnO2','$transaksi','$datein','$dateout','$mill','$traksi_est','$div_data','$status','$id_area','$id_region','$id_lokasi','$kendaraan','$wei1st','$wei2nd','$netto_data' );");
  } 
}
//=======================================	
echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:100%; height:25px; background-color:#006;\">100%</div>";</script>';	
echo '<script language="javascript">alert("Proses ambil data dari [btec.bumitama.com] selesai...");</script>';
} 
?>


<link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../XJQuery/jquery-1.9.1.js"></script>
<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
<style type="text/css">div.ui-datepicker{font-size:16px; text-align:center; }</style> 
<script type="text/javascript">
//$(document).ready(function(){ $("#pi, #pl").datepicker({buttonImageOnly: true, changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy"});	})
$(document).ready(function(){
    $( "#tgl_mulai" ).datepicker({ dateFormat: "dd-mm-yy", changeMonth: true, changeYear: true,
        onClose: function() {
            var date2 = $('#tgl_mulai').datepicker('getDate');
            date2.setDate(date2.getDate()+0)
            $( "#tgl_sampai" ).datepicker("setDate", date2);
        } });
    $( "#tgl_sampai" ).datepicker({ dateFormat: "dd-mm-yy", changeMonth: true, changeYear: true }); });	
</script>