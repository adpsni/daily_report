<link rel="stylesheet" type="text/css" href="../style/css/datatables.min.css"/>
<script type="text/javascript" src="../style/js/datatables.min.js"></script>  

<link rel="stylesheet" href="../style/include/select2/css/select2.min.css">
<link rel="stylesheet" href="../style/include/select2-bootstrap4-theme/select2-bootstrap4.min.css"> 
<script src="../style/include/select2/js/select2.full.min.js"></script>

<link href="../style/include/JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../style/include/JQuery/jquery-ui-1.10.3.custom.js"></script>
<style type="text/css">
div.ui-datepicker{font-size:14px; text-align:center; background: aquamarine; }
div.ui-datepicker {z-index: 999}
</style> 

<script type="text/javascript">
// $(document).ready(function(){		
//     var table = $('#example-lap').DataTable( {
// 						"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
// 						"iDisplayLength": 50,
// 						//responsive: true,
// 						paging: false,	   		
// 						bSort: false,
//                         fixedColumns: true,
// 						fixedColumns: {left: 3 },		
// 						fixedHeader: {header: true, footer: true}
// 	});	
//     var example-lap1 = $('#example-lap1').DataTable( {
// 						"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
// 						"iDisplayLength": 50,
// 						//responsive: true,
// 						paging: false,	   		
// 						bSort: false,
//                         fixedColumns: true,
// 						fixedColumns: {left: 1 },		
// 						fixedHeader: {header: true, footer: true}
// 	});	
// });
	
</script>

<script>   
// $(function () {
//     $("#example").DataTable({
//         "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
// 		"iDisplayLength": 100,        
//     "responsive": true, 
//     "lengthChange": true, 
//     "ordering": false,
//     "autoWidth": false,
//     /* "buttons": ["copy", "csv", "excel", "pdf", "print"] */
//     }).buttons().container().appendTo('#example_wrapper .col-md-6:eq(0)'); 

//     $("#example1").DataTable({
//         "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
// 		"iDisplayLength": 100,        
//     "responsive": true, 
//     "lengthChange": true, 
//     "ordering": false,
//     "autoWidth": false,
//     /* "buttons": ["copy", "csv", "excel", "pdf", "print"] */
//     }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)'); 
    
//     $('#example2').DataTable({
//     "paging": true,
//     "lengthChange": false,
//     "searching": false,
//     "ordering": true,
//     "info": true,
//     "autoWidth": false,
//     "responsive": true,
//     });
// });
    
$(function () {
    //Initialize Select2 Elements
    $('.select2').select2()
    //Initialize Select2 Elements
    $('.select2bs4').select2({ theme: 'bootstrap4'})

/*     $('#reservationtime').daterangepicker({
        timePicker: true,
        timePickerIncrement: 30,
        locale: {format: 'MM/DD/YYYY hh:mm A'}
    }) */
});    

$(function () {
    //$('#jam_awal, #jam_ahir').datetimeEntry({ format: 'dd-mm-yy hh:mm' });
    $(".datetime-mulai").datepicker({changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy",
        /* beforeShowDay: function(date) {
			if (date.getMonth() == bln) { return [true, '']; } 
			else { return [false, '', 'Unavailable']; }
		} */
    }); 
    $("input.datetime-mulai").on("keyup change", function(){
        var a = prompt("Isi Jam dan Menit [hh:mm]", "hh:mm");
        var date = $(this).val();
            if (a.length == 2){ a.val(a.val() + ":"); }
            $("#jam_awal").val(date + " " + a);
    });
    
    $(".datetime-sampai").datepicker({changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy"});
    $("input.datetime-sampai").on("keyup change", function(){
        var a = prompt("Isi Jam dan Menit [hh:mm]", "hh:mm");
        var date = $(this).val();
            if (a.length == 2){ a.val(a.val() + ":"); }	
            $("#jam_ahir").val(date + " " + a);
    }); 

    $( "#mulai" ).datepicker({ changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy",
        onClose: function() {
            var date2 = $('#mulai').datepicker('getDate');
            var date3 = $('#mulai').datepicker('getDate');
            date2.setDate(date2.getDate())	
            date3.setDate(date3.getDate()-1)
            //$( "#sampai" ).datepicker("setDate", date3);

            var month = ["JANUARI","FEBRUARI","MARET","APRIL","MEI","JUNI","JULI","AGUSTUS","SEPTEMBER","OKTOBER","NOVEMBER","DESEMBER"];
            $( "#prd" ).val( month[date2.getMonth()] + ' ' + date2.getFullYear()  );	
            $( "#bulan" ).val( date2.getMonth() );
            $( "#tahun" ).val( date2.getFullYear() );			
        } 
    });
    $( "#sampai" ).datepicker({ buttonImageOnly: true, changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy" }); 
    $( "#tgl_input" ).datepicker({ buttonImageOnly: true, changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy" }); 
		
        $("#mulai, #sampai, #tgl_input").on('keydown', function (e) {
            IsNumeric(this, e.keyCode);
        });
        var isShift = false;
        var seperator = "-";
        function IsNumeric(input, keyCode) {
            if (keyCode == 16) { isShift = true; }
            if (((keyCode >= 48 && keyCode <= 57) || keyCode == 8 || keyCode <= 37 || keyCode <= 39 || (keyCode >= 96 && keyCode <= 105)) && isShift == false) {
                if ((input.value.length == 2 || input.value.length == 5) && keyCode != 8) {
                    input.value += seperator;
                }
                return true;
            }else{
                return false;
            }
        };
});

function Rp(angka){
    var rupiah = '';    
    var angkarev = angka.toString().split('').reverse().join('');
        for(var i = 0; i < angkarev.length; i++) 
            if(i%3 == 0) rupiah += angkarev.substr(i,3)+'.'; 
        return rupiah.split('',rupiah.length-1).reverse().join('');
}

function isNumberKey(evt){
var charCode = (evt.which) ? evt.which : event.keyCode
if (charCode > 31 && (charCode < 48 || charCode > 57))
return false; return true; }
</script>