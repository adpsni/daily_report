<?php include "home.php"; include 'include.php';
function NewGuid() {
    $s = strtoupper(md5(uniqid(rand(),true)));
    $guidText = substr($s,0,10);
    return $guidText;
}
$Guid = strtolower(NewGuid());

$data_post = json_decode($_POST['data_post'], true);
foreach ($data_post as $r) {
	$reg = $r['reg'];
	$code_region = $r['code_region'];
  $mulai = $r['mulai'];
  $sampai = $r['sampai'];
}

$reg = ($reg=='') ? $region : $reg;
$code_region = ($code_region=='') ? $regionku : str_replace('_',' ',$code_region);
$mulai = ($mulai=='') ? date('d-m-Y', strtotime($waktu)) : $mulai;
$sampai = ($sampai=='') ? date('d-m-Y', strtotime($waktu)) : $sampai; 

?>         

<main id="main" class="main">
<div class="pagetitle">
<h1>LAPORAN PENGELUARAN BBM</h1></div>

<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" > 
              <div class="col-md-3">
                <div class="input-group-prepend">
                    <span class="input-group-text">Region : </span>
                    <input type="text" name="reg" id="reg" class="form-control" value="<?php echo $reg ?>" style="width:80px" readonly required />
                    <select name="code_region" id="code_region" class="form-control select2bs4" style="width: 100%;">
                        <option value="<?php echo $code_region ?>"  selected><?php echo $code_region ?></option>                    
                        <?php if($role2=='Super'){
                        $query = mysqli_query($conn_carlog,"SELECT * FROM db_unit where CODE_GROUP='REGION' ");
                        while ($r = mysqli_fetch_array($query)){echo "<option value=".str_replace(' ','_',$r['DESCRIPTION'])." >".ucfirst($r['DESCRIPTION'])."</option>"; } 
                        }
                        ?> 
                    </select>
                </div>
                </div>  
                <div class="col-md-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text"></span>
                    <input type="text" name="mulai" id="mulai" class="form-select" value="<?php echo $mulai ?>" maxlength="10" style="font-size:14px" readonly />
                    <span class="input-group-text">s/d</span>
                    <input type="text" name="sampai" id="sampai" class="form-select" value="<?php echo $sampai ?>" maxlength="10" style="font-size:14px" readonly />                   
                  </div>                  
                </div>
                <div class="col-md-1">
                  <button type="button" id="kalkulasi" class="btn btn-primary">Tampilkan</button>
                  <button class="btn btn-warning" type="button" id="imgku" style="display:none" disabled>
                  <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                  Proses
                  </button>
              </div>                  
                <div class="col-md-3">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Kalibrasi : </span>
                      <select  id='noio' name='noio' class="form-control select2bs4" style="width: 100%;">
                        <option value=""  selected>-Pilih-</option>
                        <?php $query = mysqli_query($conn,"SELECT * FROM db_input_kalibrasi group by no_io order by gkp,kode,no_io ");
                        while ($r = mysqli_fetch_array($query)){
                        echo '<option value="'.$r['no_io'].'">'.$r['no_io'].'</option>'; } ?> 
                    </select>  
                  </div>
                </div> 
                <div class="col-md-2">
                  <div class="input-group-prepend">   
                    <span class="input-group-text" id="inputGroupPrepend2">
                    <a id="download" name="download"><img src="../style/img/excel-icon.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>               
                  </div>
                </div>                                               
              </form>
</div></div>   
<br>
<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<div class="table-responsive">  
<table id="example-lap" class="table-hover table-bordered" width="100%">                                                                
<thead class="bg-info">
<tr class="text-white bg-info" style="border: 1px solid black">
<th class="text-white bg-info" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">No</th>
<th class="text-white bg-info" style="vertical-align:middle;text-align:center" rowspan="2">Tanggal</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Traksi</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Nomor</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Alokasi<br>Unit</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">SPBU</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Isi<br>Ke</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Driver</th>
<th style="vertical-align:middle;text-align:center" colspan="3">HM/KM</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Kalibrasi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Bon/SPBU<br>Liter</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Rasio<br>Aktual</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Keterangan</th>
<tr class="text-white bg-info">
<!-- <th class="text-white bg-info" style="vertical-align:middle;text-align:center">Transaksi</th> -->
<th class="text-white bg-info" style="vertical-align:middle;text-align:center">SPB</th>
<th style="vertical-align:middle;text-align:center">Reservasi</th>
<th style="vertical-align:middle;text-align:center">IO</th>
<th style="vertical-align:middle;text-align:center">NIK</th>
<th style="vertical-align:middle;text-align:center">Nama</th>
<th style="vertical-align:middle;text-align:center">Awal</th>
<th style="vertical-align:middle;text-align:center">Akhir</th>
<th style="vertical-align:middle;text-align:center">Total</th>
<th style="vertical-align:middle;text-align:center">Rasio</th>
<th style="vertical-align:middle;text-align:center">Liter</th>
<th style="vertical-align:middle;text-align:center">Manual</th>
<th style="vertical-align:middle;text-align:center">SPBU</th>
</thead>
<tbody>
        <?php
            $no = 1;
            $tm = date('Y-m-d', strtotime($mulai));
            $ta = date('Y-m-d', strtotime($sampai));
            $query = "SELECT * FROM db_input_fuel where id_region='$reg' and tgl_input BETWEEN '$tm' and '$ta' ";
            $arsip1 = $conn->prepare($query);
            $arsip1->execute();
            $res1 = $arsip1->get_result();
            while ($row = $res1->fetch_assoc()) {
            
            $stt = mysqli_query($conn, "select * from db_kelompok_kendaraan where kode='".$row['kode']."' ");
            while ($y2 = mysqli_fetch_array($stt)) {$ket_sat = $y2['ket'];}
            
            if($row['total_hm']==0 || $row['fuel_aktual']==0){
              $rasio_aktual = '';
            }else{
              if ($ket_sat == 'LTR/HM') {
                $rasio_aktual = $row['fuel_aktual'] / $row['total_hm'];
              } else {
                $rasio_aktual = $row['total_hm'] / $row['fuel_aktual'];
              }              
            }

        if ( ($row['estate'] == $estate_user or $role<>'ESTATE') ) { 
        ?>
            <tr>
                <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center"><?php echo $no++; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center;white-space:nowrap"><?php echo date("d-m-Y", strtotime($row['tgl_input'])); ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $row['traksi']; ?></td>
                <!-- <td class="td" style="vertical-align:middle;text-align:center"><?php //echo $row['id']; ?></td> -->
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $row['no_bon']; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $row['no_reservasi']; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center;white-space:nowrap"><?php echo $row['no_io']; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $row['estate']; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center;white-space:nowrap"><?php echo $row['spbu']; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $row['pengisian_ke']; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $row['nik']; ?></td>
                <td class="td" style="vertical-align:middle;text-align:left;white-space:nowrap"><?php echo $row['driver']; ?></td>
                <td class="td" style="vertical-align:middle;text-align:right"><?php if($row['hm_awal']==0){echo '';}else{echo number_format($row['hm_awal'],0,',','.');} ?></td>
                <td class="td" style="vertical-align:middle;text-align:right"><?php if($row['hm_ahir']==0){echo '';}else{echo number_format($row['hm_ahir'],0,',','.');} ?></td>
                <td class="td" style="vertical-align:middle;text-align:right"><?php echo $row['total_hm']; ?></td>
                <td class="td" style="vertical-align:middle;text-align:right;color:blue;"><?php echo $row['rasio_kalibrasi']; ?></td>
                <td class="td" style="vertical-align:middle;text-align:right"><?php echo $row['fuel_kalibrasi']; ?></td>
                <td class="td" style="vertical-align:middle;text-align:right"><?php echo $row['fuel_manual']; ?></td>
                <td class="td" style="vertical-align:middle;text-align:right"><?php echo $row['fuel_aktual']; ?></td>
                <td class="td" style="vertical-align:middle;text-align:right;color:blue;"><?php echo round($rasio_aktual,2); ?></td>
                <td class="td" style="vertical-align:middle;text-align:left;white-space:nowrap"><?php echo $row['ket_dikeluarkan']; ?></td>               
            </tr>
        <?php } } ?>
        </tbody>
    </table>
<?php //mysqli_close($conn); ?>
</div>
</div></div></div></div></section>



<div class="modal fade" id="modal_kalibrasi2" tabindex="-1" role="dialog">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title">KALIBRASI</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<div id="table-respon"></div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
</div>
</div>
</div>
</div>


<link rel="stylesheet" type="text/css" href="../style/crop/zoom.css">
<script src="../style/crop/zoom.js"></script>
<script type="text/javascript">
function modal_kalibrasi2(str) {
  if (str=="") {
    document.getElementById("table-respon").innerHTML="";
    return;
  }
  var xmlhttp=new XMLHttpRequest();
  xmlhttp.onreadystatechange=function() {
    if (this.readyState==4 && this.status==200) {
      document.getElementById("table-respon").innerHTML=this.responseText;
    }
  }
  xmlhttp.open("GET","proses/table-modal-kalibrasi?io=" + $('#noio').val(),true);
  xmlhttp.send();
}
</script>  

<script type="text/javascript">
$(document).ready(function(){	
  $("#code_region").change(function(){
    $.ajax({
        type : 'get',
        url : 'proses/cari-region2.php',
        data : 'reg=' + $(this).val(),
        success : function(data){                
            $('#reg').val(data);
        } 
    });
	});
  $('#kalkulasi').click(function() {
        var topost=[];
			topost.push({                              
				"reg" : $('#reg').val(),            
				"code_region" : $('#code_region').val(),
        "mulai" : $('#mulai').val(),
        "sampai" : $('#sampai').val(),
			});

		var form = document.createElement("form");
			form.method = "POST";
			form.action = "k-list";
			var input = document.createElement("input");
			input.type = "hidden";
			input.name = "data_post";
			input.value = JSON.stringify(topost);
			form.appendChild(input);
			document.body.appendChild(form);
			form.submit();
  });
  $('#noio').change(function(){ $('#modal_kalibrasi2').modal('show'); });
  $('#modal_kalibrasi2').on('show.bs.modal',function(e){ modal_kalibrasi2(); }); 

    $('#download').click(function () {
			var url = "excel/excel-k-list.php?code_region=" + $('#reg').val() + "&mulai=" + $('#mulai').val() + "&sampai=" + $('#sampai').val();
			window.location.href = url;
    }); 
});
</script>