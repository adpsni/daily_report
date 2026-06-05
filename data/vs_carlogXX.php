<?php include 'index.php';  include 'fungsi.php'; //include 'footer.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
$time_sekarang = time(); ?>
 
<main id="main" class="main">
<div class="pagetitle">
<h1>Data Carlog Harian</h1>
</div>

<div class="row"><div class="col-lg-12">
              <!-- Browser Default Validation -->
              <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" >

                <div class="col-2">
                  <button type="button" onclick="simpan_carlog()" class="btn btn-primary">Simpan ke Database</button>
                </div>
                <?php if(isset($_GET['dwl'])){ ?>
                <div class="col-md-2">
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">Export</span>
                    <select id="export" class="form-select" aria-describedby="inputGroupPrepend2" >
                    <option value="" selected>--</option>
                    <option value="1">Indonesia</option>
                    <option value="2">English</option>
                    </select>   
                    <span class="input-group-text" id="inputGroupPrepend2">
                    <a id="download" name="download"><img src="../img/excel-icon.png" class="fa-align-center" style="cursor:pointer; width:20px; height:20px"></a></span>               
                  </div>
                </div>
				<?php } ?>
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
<table id="example" class="table-hover table-bordered" width="100%">
<thead class="bg-primary">
<tr class="text-white"  style="border: 1px solid black">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center">No</th>
<th style="vertical-align:middle;text-align:center">ID</th>
<th style="vertical-align:middle;text-align:center">Tgl</th>
<th style="vertical-align:middle;text-align:center">Code IO</th>
<th style="vertical-align:middle;text-align:center">Driver</th>
<th style="vertical-align:middle;text-align:center">Start Hour</th>
<th style="vertical-align:middle;text-align:center">End Hour</th>
<th style="vertical-align:middle;text-align:center">Total Hour</th>
<th style="vertical-align:middle;text-align:center">Start From</th>
<th style="vertical-align:middle;text-align:center">Start KM/HM</th>
<th style="vertical-align:middle;text-align:center">End To</th>
<th style="vertical-align:middle;text-align:center">End KM/HM</th>
<th style="vertical-align:middle;text-align:center">Total KM/HM</th>
<th style="vertical-align:middle;text-align:center">Purpose</th>
<th style="vertical-align:middle;text-align:center">Output</th>
<th style="vertical-align:middle;text-align:center">UOM</th>
<th style="vertical-align:middle;text-align:center">Region</th>
<th style="vertical-align:middle;text-align:center">Area</th>
<th style="vertical-align:middle;text-align:center">Estate</th>
<th style="vertical-align:middle;text-align:center">Div</th>
<th style="vertical-align:middle;text-align:center">Blok</th>
<th style="vertical-align:middle;text-align:center">Photo of End KM/HM</th>
<th style="vertical-align:middle;text-align:center">Photo of Output</th>
</tr>
</thead>
<tbody>                      
<?php include('ambil-carlog/data.php');  $no = 1; ?>
                      <!-- $newArray adalah variabel yang didapatkan dari data.php  -->
                      <?php foreach ($newArray as $value) {  ?>
                          <tr>
                              <td><?php echo $no++; ?></td>
                              <td><?php echo $value["ID"]; ?></td>
                              <td><?php echo $value["Date"] ; ?></td>
                              <td><?php echo $value["Code IO"]; ?></td>
                              <td><?php echo $value["Driver"]; ?></td>
                              <td><?php echo $value["Start Hour"]; ?></td>
                              <td><?php echo $value["End Hour"]; ?></td>
                              <td><?php echo $value["Total Hour"]; ?></td>
                              <td><?php echo $value["Start From"]; ?></td>
                              <td><?php echo $value["Start KM/HM"]; ?></td>
                              <td><?php echo $value["End To"]; ?></td>
                              <td><?php echo $value["End KM/HM"]; ?></td>
                              <td><?php echo $value["Total KM/HM"]; ?></td>
                              <td><?php echo $value["Purpose"]; ?></td>
                              <td><?php echo $value["Output"]; ?></td>
                              <td><?php echo $value["UOM"]; ?></td>
                              <td><?php echo $value["Region"]; ?></td>
                              <td><?php echo $value["Area"]; ?></td>
                              <td><?php echo $value["Estate"]; ?></td>
                              <td><?php echo $value["Div"]; ?></td>
                              <td><?php echo $value["Blok"]; ?></td>
                              <td><?php echo $value["Photo of End KM/HM"]; ?></td>
                              <td><?php echo $value["Photo of Output"]; ?></td>
 </tr>
 <?php } ?>
 </tbody>
</table>
</table>
</div>
</div>
<script>
$(document).ready(function () {	
    var table = $('#example').DataTable( {
         "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 50,
		//responsive: true,
		//paging: false,	   		
		bSort: false,
		fixedColumns: true,
		fixedColumns: {left: 1 },		
        fixedHeader: {
            header: true,
            footer: true
        }
    } );	
//=================================================	
        var table = $('.content-table').DataTable({
            scrollY: '70vh',
            scrollCollapse: true,
            scrollX: true,
			bSort: false,
           //  autoWidth: false,

            columnDefs: [ { targets: [0,1], width: '100px' }, ],
            initComplete: function () {
                this.api().columns().every(function () {
                    var that = this;
                    $('input', this.footer()).on('keyup change clear', function () {
                        if (that.search() !== this.value) {
                            that
                                .search(this.value)
                                .draw();
                        }  });   });   }   });

        $('a.toggle-vis').on('click', function (e) {
            e.preventDefault();
            var column = table.column($(this).attr('data-column'));
            column.visible(!column.visible());
			        });	
//--------------------------------------------------------
    });
	

    function simpan_carlog(){	
	var checkstr =  confirm('Simpan Data Carlog ?');
    if(checkstr == true){
			//alert('belum diaktifkan..!');
			window.location = "ambil-carlog/simpan.php";	
    }else{
    return false;
    }					
    }	
</script> 