<?php include 'header.php'; ?>
<link rel="stylesheet" href="scan/css/font-awesome.css">
<link rel="stylesheet" href="scan/css/bootstrap.min.css">
<script src="scan/js/jquery.min.js"></script>
<script src="scan/js/bootstrap.min.js"></script>

<main id="main" class="main">
<div class="pagetitle"></div>

<section class="section">
<div class="row">
<div class="col-lg-3">
<div class="card">
<div class="card-body">
<h5 class="card-title" style="text-align:center">Scan Dokumen</h5>

        <div class="panel panel-danger">
          <div class="panel-heading">
            <h3 class="panel-title">Arahkan Kode QR Ke Kamera!</h3>
          </div>
          <div class="panel-body text-center" >
            <canvas id="video"></canvas>
            <hr>
            <select style="height:35px"></select>
          </div>
           <div class="panel-footer">
              <!--  <center><a class="btn btn-danger" href="../">Kembali</a></center> -->
          </div>
        </div>
        
</div></div></div>
</div></section> 
<!-- Js Lib -->
<script type="text/javascript" src="scan/js/jquery.js"></script>
<script type="text/javascript" src="scan/js/qrcodelib.js"></script>
<script type="text/javascript" src="scan/js/webcodecamjquery.js"></script>
<script type="text/javascript">
    var arg = {
        resultFunction: function(result) {
            //$('.hasilscan').append($('<input name="noijazah" value=' + result.code + ' readonly><input type="submit" value="Cek"/>'));
           // $.post("../cek.php", { noijazah: result.code} );
            var redirect = 'scan-hasil.php';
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
