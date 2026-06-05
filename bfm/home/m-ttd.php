<?php  include 'home.php'; include 'include.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
    ?>

<main id="main" class="main">
<div class="pagetitle">
<h1>Master Tanda Tangan Pejabat</h1>
</div>

<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<div class="table-responsive">        
<table id="example" class="table-hover table-bordered" width="100%">                                                                
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">No</th>
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Estate</th>
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">SPBU</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="3">Nama Pejabat</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Edit</th>
<tr  class="text-white bg-primary">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Diperiksa<br>Kasie</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Disetujui<br>Manager/Askep</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Dicatat<br>Admin Gudang</th>
</tr>
</thead>
<?php
$i=1;
$result = mysqli_query($conn,"SELECT * FROM db_master_pejabat order by spbu,estate ASC ");
while($row = mysqli_fetch_array($result)) { ?>
<tr style="border: 1px solid black">
<td class="td" style="position:sticky; left: 0; z-index: 2;vertical-align:middle;text-align:center"><?php echo $i ?></td>
<td class="td" style="position:sticky; left: 0; z-index: 2;vertical-align:middle;text-align:center"><?php echo $row["estate"] ?></td>
<td class="td" style="position:sticky; left: 0; z-index: 2;vertical-align:middle;text-align:center"><?php echo $row["spbu"] ?></td>
<td class="td" style="vertical-align:middle;text-align:left"><?php echo $row["diperiksa"] ?></td>
<td class="td" style="vertical-align:middle;text-align:left"><?php echo $row["disetujui"] ?></td>
<td class="td" style="vertical-align:middle;text-align:left"><?php echo $row["admin"] ?></td>
<td class="td" style="vertical-align:middle;text-align:center;cursor:pointer;background:#ECFFD9"
data-estate="<?php echo $row["estate"] ?>"
data-spbu="<?php echo $row["spbu"] ?>"
data-diperiksa="<?php echo $row["diperiksa"] ?>"
data-disetujui="<?php echo $row["disetujui"] ?>"
data-admin="<?php echo $row["admin"] ?>"
data-bs-toggle="modal" href="#edit_ttd" >Edit</td>
</tr>
<?php
$i++;
}
?>
</table>
</div>
</div></div></div></div></section>


<div class="modal fade" id="edit_ttd" role="dialog">
<div class="modal-dialog modal-lg">
<div class="modal-content">
    <div class="modal-header">
    <h4 class="modal-title" >EDIT TANDA TANGAN</h4>
    <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">x</span></button> -->
    </div>
<div class="modal-body">
<form class="form-horizontal az-form" id="submit_form_edit" data-toggle="validator" method="GET">
    <section class="section">
    <div class="row">
    <div class="col-lg-12">
    <div class="card">
    <div class="card-body">

        <div class="form-group">
        <div class="row form-group">
        <div class="col col-md-4">
        <div class="form-floating">
        <input type="text" name="ESTATE" id="ESTATE" class="form-control" readonly/>                 
        <label for="floating">ESTATE</label>
        </div></div>
        <div class="col col-md-4">
        <div class="form-floating">
        <input type="text" name="SPBU" id="SPBU" class="form-control" readonly/>                 
        <label for="floating">SPBU</label>        
        </div></div></div></div>
            
        <div class="form-group">
        <div class="row form-group">

            <div class="col-md-4">
            <div class="form-floating">
                <input type="text" name="DIPERIKSA" id="DIPERIKSA" class="form-control" maxlength="23" required/>
                <label for="floating">DIPERIKSA</label>
            </div>
            </div>

            <div class="col-md-4">
            <div class="form-floating">
                <input type="text" name="DISETUJUI" id="DISETUJUI" class="form-control" maxlength="23" required/>
                <label for="floating">DISETUJUI</label>   
            </div>
            </div>

            <div class="col-md-4">
            <div class="form-floating">
                <input type="text" name="ADMIN" id="ADMIN" class="form-control" maxlength="23" required/>  
                <label for="floating">DICATAT/PETUGAS</label>          
            </div>
            </div>
        </div></div> 

    <div class="modal-footer">
    </div>

    <div class="form-group" align="right">
    <div class="col-sm-12">
    <button type="button" name="edit" id="edit" class="btn crud-submit btn-success">EDIT TTD</button>
    </div></div>

    </div></div></div></div></section>
</form>

</div>
</div></div></div>

<link rel="stylesheet" type="text/css" href="../style/crop/zoom.css">
<script src="../style/crop/zoom.js"></script>
<script>


$(document).ready(function () {	
    //==========================================
    $("#edit").click(function () {
        if( $('#ESTATE').val()==''){ 	
            $('#ESTATE').focus();   
        }else if( $('#SPBU').val()==''){ 	
            $('#SPBU').focus();                    
        }else{        
            var checkstr =  confirm('Lanjutkan proses perubahan tanda tangan pejabat ?');
            if(checkstr == true){	     
                $.ajax({  
                    url:"Proses/edit-ttd.php",  
                    method:"GET",  
                    data:$('#submit_form_edit').serialize(),  
                    success:function(data){  
                        $('#edit_user').modal('hide'); 
                        location.reload(true); 
                    }  
                }); 
            }else{
                return false;
            }   
        }    
    });
    //==========================================	               
    $('#edit_ttd').on('show.bs.modal',function(e){ 
		$("#ESTATE").val( $(e.relatedTarget).data('estate') );
        $("#SPBU").val( $(e.relatedTarget).data('spbu') );
		$("#DIPERIKSA").val( $(e.relatedTarget).data('diperiksa') );
		$("#DISETUJUI").val( $(e.relatedTarget).data('disetujui') );
		$("#ADMIN").val( $(e.relatedTarget).data('admin') );  
    }); 
//==========================================	

    $("#X").on({
        keydown: function(e) {
        if (e.which === 32)
            return false;
        },
        keyup: function(){
            this.value = this.value.toLowerCase();
        },
        change: function() {
            this.value = this.value.replace(/\s/g, "");
            
        }
    });

});
</script>  

