<?php include 'home.php'; include 'include.php';
$time_sekarang = time();	 

$data_post = json_decode($_POST['data_post'], true);
foreach ($data_post as $r) {
	$traksi = $r['traksi'];
	$gkp = $r['gkp'];
	$kode1 = $r['kode1'];
	$mulai = $r['mulai'];
	$sampai = $r['sampai'];
}

$traksi = ($traksi=='') ? $traksiku : $traksi;
$mulai = ($mulai=='') ? date('d-m-Y', strtotime($waktu)) : $mulai;
$sampai = ($sampai=='') ? date('d-m-Y', strtotime($waktu)) : $sampai; 
$gkp = ($gkp=='') ? '' : $gkp;
$kode1 = ($kode1=='') ? '' : $kode1;
?> 
<main id="main" class="main">
<div class="pagetitle">
<h1>Laporan Pengeluaran BBM per kelompok Kendaraan</h1>
</div>
<div class="row">
	<div class="col-lg-12">
		<form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">

			<div class="col-md-2">
				<div class="input-group-prepend">
					<span class="input-group-text">Traksi</span>
					<select id='traksi' name='traksi' class="form-control select2bs4" required>
						<option value="<?php echo $traksi ?>" selected><?php echo $traksi ?></option>
						<?php 
						$q2 = mysqli_query($conn_carlog,"select * from db_unit where CODE_GROUP='TRAKSI' ");
						while ($r = mysqli_fetch_array($q2)) {
						echo "<option value=".$r['CODE_UNIT'].">".$r['CODE_UNIT']."</option>"; }
						?>
					</select>
				</div>
			</div>
			<div class="col-md-3">
				<div class="input-group-prepend">
					<span class="input-group-text">Kelompok</span>
					<input type="text" name="gkp" id="gkp" class="form-control" style="text-align:center;width:80px" value="<?php echo $gkp ?>" readonly />
                    <input type="text" name="kode1" id="kode1" class="form-control" style="text-align:left" value="<?php echo $kode1 ?>" readonly />
                    <a class="btn btn-info" data-bs-toggle="modal" href="#modal_kelompok"><i class="bi bi-search"></i></a>
				</div>
			</div>
			<div class="col-md-3">
				<div class="input-group-prepend">
					<span class="input-group-text"></span>
					<input type="text" name="mulai" id="mulai" class="form-select" value="<?php echo $mulai ?>" maxlength="10" style="font-size:14px" readonly />
					<span class="input-group-text" id="satu">s/d</span>
					<input type="text" name="sampai" id="sampai" class="form-select" value="<?php echo $sampai ?>" maxlength="10" style="font-size:14px" readonly />
					<input type="hidden" name="prd" id="prd" class="form-control" style="text-align:center" readonly />
					<input type="hidden" name="thn" id="thn" class="form-control" style="text-align:center" readonly />
				</div>
			</div>
			<div class="col-md-2">
            <button type="button" id="kalkulasi" class="btn btn-primary">Tampilkan</button>
				<button class="btn btn-primary" type="button" id="imgku" style="display:none" disabled>
					<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
					Loading...
				</button>
			</div>
			<div class="col-md-2">
				<div class="input-group-prepend">
					<span class="input-group-text" id="inputGroupPrepend2">
						<a id="download" name="download" style="cursor:pointer"><i
								class="bx bxs-file-pdf toggle-sidebar-btn"></i> Download Excel</a></span>
				</div>
			</div>
		</form>
	</div>
</div>
<br>

<div class="modal fade" id="modal_kelompok" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
            <h4 class="modal-title" id="hdr">Kelompok Kendaraan</h4>		
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <table id="examplex" class="table-hover table-bordered" width="100%">
                <thead class="text-uppercase bg-primary">
                <tr class="text-white">
                <th style="vertical-align:middle;text-align:center">No</th>
                <th style="vertical-align:middle;text-align:center">Kode</th>
                <th style="vertical-align:middle;text-align:center">Keterangan</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $no = 0;
                $cp = mysqli_query($conn, "SELECT * FROM db_kelompok_kendaraan group by gkp,group_detail  ");
                while ($data = mysqli_fetch_array($cp)) {	
                $no++;
                ?>
                <tr class="data-activity" 
                gkp="<?php echo $data['gkp']; ?>"
                group_detail="<?php echo $data['group_detail']; ?>" style="cursor:pointer" >
                <td style="text-align:center"><?php echo $no; ?></td>
                <td style="text-align:center"><?php echo $data['gkp']; ?></td>
				<td style="text-align:left"><?php echo $data['group_detail']; ?></td>
                </tr>
                <?php } ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>

<section class="section">
<div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-body">
<?php
if($traksi){
	// $traksi = $_GET['traksi'];
	// $gkp = $_GET['gkp'];
	// $mulai = $_GET['mulai'];
	// $sampai = $_GET['sampai'];
	$ta = date("Y-m-d", strtotime($mulai));
	$tb = date("Y-m-d", strtotime($sampai));

	$dayList = array('Sun' => 'Mgu', 'Mon' => 'Sen', 'Tue' => 'Sel', 'Wed' => 'Rab', 'Thu' => 'Kam', 'Fri' => 'Jum', 'Sat' => 'Sab');
	$period = new DatePeriod(new DateTime($mulai), new DateInterval('P1D'), new DateTime($sampai.'+1 day'));
	$jlh = 1; 
	foreach ($period as $date) { $thr = $jlh++; }
	$data1 = mysqli_query($conn, "SELECT * FROM db_input_fuel where traksi='$traksi' ");
	?>    
	<div class="table-responsive"> 
	<table id="example-lap" class="table-hover table-bordered" width="100%">                                                               
	<thead class="bg-primary">
	<tr class="text-white bg-primary" style="border: 1px solid black">
	<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">No</th>
	<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">No IO</th>
	<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Alokasi</th>
	<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Uraian</th>
	<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Ket</th>
	<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="<?php echo $thr ?>">Tanggal</th>
	<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Total</th>
	<tr>
	<?php 
	foreach ($period as $date) { 
		$tgl=$date->format("Y-m-d"); $day = $dayList[date('D', strtotime($tgl))]; ?>
		<th style="vertical-align:middle;text-align:center;background:<?php if($day=='Mgu'){echo 'beige';}else{echo '';} ?>;color:<?php if($day=='Mgu'){echo 'red';}else{echo 'white';} ?>" >
		<?php echo $date->format("d").'<br>'.$day; ?></th>
		<?php 
	} ?>
	</thead>
	<tbody>
	<?php
	$no = 0;
	$data = mysqli_query($conn, "SELECT * FROM db_input_fuel where traksi='$traksi' and gkp='$gkp' and tgl_input BETWEEN '$ta' and '$tb' group by no_io order by no_io "); 
	while ($r = mysqli_fetch_array($data)) { 
		$no++; 
		$total_mnl = $total_brc = $total_thm = 0;
		$arr_manl = array();
		$arr_brcd = array();
		$arr_hmkm = array();
		$arr_spbu = array();
		foreach ($period as $date) { 
			$tgl = $date->format("Y-m-d");
			$mnl=$brc=$thm=0;
			foreach($data1 as $row){
				if($row['no_io'] == $r['no_io'] && $row['tgl_input'] == $tgl){
					$mnl += $row['fuel_manual'];
					$brc += $row['fuel_aktual'];
					$thm += $row['total_hm'];
					$spbu = substr($row['spbu'],5,4);
				}
			}
				if($gkp=='AKT' || $gkp=='LYN'){
					if($thm!=0 && $mnl != 0){$rso_mnl = round($thm/$mnl,2);}else{$rso_mnl = '';}
					if($thm!=0 && $brc != 0){$rso_brc = round($thm/$brc,2);}else{$rso_brc = '';}
				}else if($gkp=='ABR' || $gkp=='PNJ'){
					if($thm!=0 && $mnl != 0){$rso_mnl = round($mnl/$thm,2);}else{$rso_mnl = '';}	
					if($thm!=0 && $brc != 0){$rso_brc = round($brc/$thm,2);}else{$rso_brc = '';}	
				}
				if($dayList[date('D', strtotime($tgl))]=='Mgu' && $mnl > 0 && $brc > 0){					
					$wrn_mnl = 'beige';
					$wrn_brc = 'beige';
					$wrn_thm = 'beige';
					$wrn_sbu = 'beige';
				}elseif($mnl > 0 && $brc == 0){
					$wrn_brc = 'red';
				}else{					
					$wrn_mnl = 'honeydew';
					$wrn_brc = 'honeydew';
					$wrn_thm = '';
					$wrn_sbu = '';
				}					
				array_push($arr_manl, array('tgl'=>$tgl, 'bbm'=>$mnl, 'rso'=>$rso_mnl, 'wrn'=>$wrn_mnl));
				array_push($arr_brcd, array('tgl'=>$tgl, 'bbm'=>$brc, 'rso'=>$rso_brc, 'wrn'=>$wrn_brc, 'wso'=>$wrn_thm));
				array_push($arr_hmkm, array('tgl'=>$tgl, 'thm'=>$thm, 'wrn'=>$wrn_thm));
				array_push($arr_spbu, array('tgl'=>$tgl, 'spbu'=>$spbu, 'wrn'=>$wrn_sbu));
			$total_mnl += $mnl;
			$total_brc += $brc;
			$total_thm += $thm;
		}
	
		if($gkp=='AKT' || $gkp=='LYN'){
			if($total_thm!=0 && $total_mnl != 0){$rasio_mnl = round($total_thm/$total_mnl,2);}else{$rasio_mnl = '';}
			if($total_thm!=0 && $total_brc != 0){$rasio_brc = round($total_thm/$total_brc,2);}else{$rasio_brc = '';}
		}else if($gkp=='ABR' || $gkp=='PNJ'){
			if($total_thm!=0 && $total_mnl != 0){$rasio_mnl = round($total_mnl/$total_thm,2);}else{$rasio_mnl = '';}	
			if($total_thm!=0 && $total_brc != 0){$rasio_brc = round($total_brc/$total_thm,2);}else{$rasio_brc = '';}	
		}
		?>
		<tr style="border: 1px solid black; font-size:14px">
		<td class="td" style="vertical-align:middle;text-align:center;background:honeydew"><?php echo $no ?></td>
		<td class="td" style="vertical-align:middle;text-align:center;white-space:nowrap;background:honeydew"><?php echo $r['no_io'] ?></td>
		<td class="td" style="vertical-align:middle;text-align:center;background:honeydew"><?php echo $r['estate'] ?></td>
		<td class="td" style="vertical-align:middle;text-align:center;background:honeydew">BBM Diminta</td>
		<td class="td" style="vertical-align:middle;text-align:center;background:honeydew">Liter</td>
		<?php			
		foreach($arr_manl as $k =>$v){ ?>
			<td class="td" style="vertical-align:middle;text-align:center;background:<?php echo $v['wrn']; ?>"><?php if($v['bbm']==0){echo '';}else{echo $v['bbm'];} ?></td> 
			<?php
		} ?>
		<td class="td" style="vertical-align:middle;text-align:center;background:honeydew"><?php echo number_format($total_mnl); ?></td>
		</tr>
		<tr style="border: 1px solid black; font-size:14px">
		<td class="td" style="vertical-align:middle;text-align:center"></td>
		<td class="td" style="vertical-align:middle;text-align:center;white-space:nowrap"></td>
		<td class="td" style="vertical-align:middle;text-align:center"></td>
		<td class="td" style="vertical-align:middle;text-align:center"></td>
		<td class="td" style="vertical-align:middle;text-align:center">Rasio</td> 
		<?php			
		foreach($arr_manl as $k =>$v){ ?>
			<td class="td" style="vertical-align:middle;text-align:center;background:<?php echo $v['wso']; ?>"><?php if($v['rso']==0){echo '';}else{echo $v['rso'];} ?></td> 
			<?php
		} ?>
		<td class="td" style="vertical-align:middle;text-align:center"><?php echo round($rasio_mnl,2); ?></td>
		</tr>

		<tr style="border: 1px solid black; font-size:14px">
		<td class="td" style="vertical-align:middle;text-align:center"></td>
		<td class="td" style="vertical-align:middle;text-align:center;white-space:nowrap"></td>
		<td class="td" style="vertical-align:middle;text-align:center"></td>
		<td class="td" style="vertical-align:middle;text-align:center">BBM Dikeluarkan (Scan)</td>
		<td class="td" style="vertical-align:middle;text-align:center;background:honeydew">Liter</td>
		<?php			
		foreach($arr_brcd as $k =>$v){ ?>
			<td class="td" style="vertical-align:middle;text-align:center;background:<?php echo $v['wrn']; ?>"><?php if($v['bbm']==0){echo '';}else{echo $v['bbm'];} ?></td> 
			<?php
		} ?>
		<td class="td" style="vertical-align:middle;text-align:center;background:honeydew"><?php echo number_format($total_brc); ?></td>
		</tr>
		<tr style="border: 1px solid black; font-size:14px">
		<td class="td" style="vertical-align:middle;text-align:center"></td>
		<td class="td" style="vertical-align:middle;text-align:center;white-space:nowrap"></td>
		<td class="td" style="vertical-align:middle;text-align:center"></td>
		<td class="td" style="vertical-align:middle;text-align:center"></td>
		<td class="td" style="vertical-align:middle;text-align:center">Rasio</td> 
		<?php			
		foreach($arr_brcd as $k =>$v){ ?>
			<td class="td" style="vertical-align:middle;text-align:center;background:<?php echo $v['wso']; ?>"><?php if($v['rso']==0){echo '';}else{echo $v['rso'];} ?></td> 
			<?php
		} ?>
		<td class="td" style="vertical-align:middle;text-align:center"><?php echo round($rasio_brc,2); ?></td>
		</tr>


		<tr style="border: 1px solid black; font-size:14px">
		<td class="td" style="vertical-align:middle;text-align:center"></td>
		<td class="td" style="vertical-align:middle;text-align:center"></td>
		<td class="td" style="vertical-align:middle;text-align:center"></td>
		<td class="td" style="vertical-align:middle;text-align:center"></td>
		<td class="td" style="vertical-align:middle;text-align:center">HM/KM</td> 
		<?php			
		foreach($arr_hmkm as $k =>$v){ ?>
			<td class="td" style="vertical-align:middle;text-align:center;background:<?php echo $v['wrn']; ?>"><?php if($v['thm']==0){echo '';}else{echo $v['thm'];} ?></td> 
			<?php
		} ?> 
		<td class="td" style="vertical-align:middle;text-align:center"><?php echo number_format($total_thm); ?></td>
		</tr>

		<tr style="border: 1px solid black; font-size:14px">
		<td class="td" style="vertical-align:middle;text-align:center"></td>
		<td class="td" style="vertical-align:middle;text-align:center"></td>
		<td class="td" style="vertical-align:middle;text-align:center"></td>
		<td class="td" style="vertical-align:middle;text-align:center"></td>
		<td class="td" style="vertical-align:middle;text-align:center">SPBU</td> 
		<?php			
		foreach($arr_spbu as $k =>$v){ ?>
			<td class="td" style="vertical-align:middle;text-align:center;background:<?php echo $v['wrn']; ?>"><?php if($v['spbu']==0){echo '';}else{echo $v['spbu'];} ?></td> 
			<?php
		} ?>
		<td class="td" style="vertical-align:middle;text-align:center"></td>  
		</tr>				
		<?php 
	} ?>	
	</tbody>
	</table> 
	<?php 
} ?>
	</div>
</div></div></div>
</div></section>  

<script type="text/javascript">
$(document).ready(function(){	
	$(document).on('click', '.data-activity', function (e){	
		$("#gkp").val($(this).attr('gkp'));
		$("#kode1").val($(this).attr('group_detail'));
		$('#modal_kelompok').modal('hide'); 
	});	
    $('#modal_kelompok').on('show.bs.modal',function(e){ 
	}); 
	$('#download').click(function () {
		if( $( "#traksi" ).val()==''){
			$( "#traksi" ).focus();
		}else if( $( "#mulai" ).val()==''){
			$( "#mulai" ).focus();
		}else if( $( "#sampai" ).val()==''){
			$( "#sampai" ).focus();
		}else{
			var url = 'excel/excel-lap-kelompok?traksi=' + $('#traksi').val() + '&mulai=' + $('#mulai').val() + '&sampai=' + $('#sampai').val() + '&gkp=' + $('#gkp').val();
			window.location.href = url;
		}
	});	  
	$('#kalkulasi').click(function() {
        var topost=[];
			topost.push({                              
				"traksi" : $('#traksi').val(), 
				"gkp" : $('#gkp').val(),            
				"kode1" : $('#kode1').val(),
				"mulai" : $('#mulai').val(),
				"sampai" : $('#sampai').val(),
			});

		var form = document.createElement("form");
			form.method = "POST";
			form.action = "lap-kelompok";
			var input = document.createElement("input");
			input.type = "hidden";
			input.name = "data_post";
			input.value = JSON.stringify(topost);
			form.appendChild(input);
			document.body.appendChild(form);
			form.submit();
	});
});
</script>