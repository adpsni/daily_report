<?php include 'home.php'; ?>
<link rel="stylesheet" href="validasi-bon/css/font-awesome.css">
<link rel="stylesheet" href="Xvalidasi-bon/css/bootstrap.min.css">
<script src="validasi-bon/js/jquery.min.js"></script>
<script src="validasi-bon/js/bootstrap.min.js"></script>
<link rel="icon"  href="../style/img/icon.jpg">

<main id="main" class="main">
<div class="pagetitle"></div>

<section class="section">
<div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-body">
<h5 class="card-title" style="text-align:center">BGA Fuel Monitoring</h5>

    <div class="container">
    <div class="row">
    <div class="col-md-4 col-md-offset-4">
        <div class="panel panel-danger">
        <div class="panel-heading">
            <h3 class="panel-title">Arahkan Kode QR Ke Kamera!</h3>
        </div>
        <div class="panel-body text-center" >
            <canvas id="video"></canvas>
            <select style="height:35px"></select>
        </div>
        <hr>
        <div class="panel-footer ">
        <div class="panel-body text-center" >
            <!--  <center><a class="btn btn-danger" href="../">Kembali</a></center> -->
            <a class="btn btn-info" href="k-manual">Cari Data Manual</a>
        </div>
        </div>
        </div>
    </div>
    </div>
    </div> 

</div></div></div>
</div></section> 

<!-- PENCARIAN DATA -->
<div class="modal fade" id="cari_bfm" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
            <h4 class="modal-title" id="hdr">List Permintaan BBM</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
            </div>
            <div class="modal-body">
                <table id="example2" class="table-hover table-bordered" width="100%" style="font-size:12px">
                <thead class="text-uppercase bg-primary">
                <tr class="text-uppercase bg-primary text-white">
                <th class="text-uppercase bg-primary text-white" style="vertical-align:middle;text-align:center" rowspan="2">Tanggal</th>
                <th style="vertical-align:middle;text-align:center" colspan="3">Nomor</th>
                <tr class="text-uppercase bg-primary text-white">
                <th class="text-uppercase bg-primary text-white" style="vertical-align:middle;text-align:center">SPB</th>
                <th style="vertical-align:middle;text-align:center">Kendaraan</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $no = 0;
				$sql=mysqli_query($conn, "SELECT * FROM db_input_fuel WHERE traksi='$traksi_user' and fuel_aktual='' ");
				while ($r = mysqli_fetch_array($sql)) { ?>
                <tr class="data-bfm" noid="<?php echo $r['id'] ?>" style="cursor:pointer" >
                <td align="center"><?php echo date('d-m-Y', strtotime($r['tgl_input'])); ?></td>
                <td align="center"><?php echo $r['no_bon']; ?></td>
                <td align="center"><?php echo $r['no_io']; ?></td>
                </tr>
                <?php } ?>
                </tbody>
                </table>                  
            </div>
        </div>
    </div>
</div>

<!-- Js Lib -->
<script type="text/javascript" src="validasi-bon/js/jquery.js"></script>
<script type="text/javascript" src="validasi-bon/js/qrcodelib.js"></script>
<script type="text/javascript" src="validasi-bon/js/webcodecamjquery.js"></script>
<script type="text/javascript">
    var arg = {
        resultFunction: function(result) {
            //$('.hasilscan').append($('<input name="noijazah" value=' + result.code + ' readonly><input type="submit" value="Cek"/>'));
           // $.post("../cek.php", { noijazah: result.code} );
            var redirect = 'hasil-scan.php';
            $.redirectPost(redirect, {noid: result.code});
        }
    };
    
    var decoder = $("canvas").WebCodeCamJQuery(arg).data().plugin_WebCodeCamJQuery;
    decoder.buildSelectMenu("select");
    decoder.play();
      //Without visible select menu
        //decoder.buildSelectMenu(document.createElement('select'), 'environment|back').init(arg).play();
    
    $('select').on('change', function(){
        decoder.stop().play();
    });

    // jquery extend function
    $.extend(
    {
        redirectPost: function(location, args)
        {
            var form = '';
            $.each( args, function( key, value ) {
                form += '<input type="hidden" name="'+key+'" value="'+value+'">';
            });
            $('<form action="'+location+'" method="POST">'+form+'</form>').appendTo('body').submit();
        }
    });

</script>
