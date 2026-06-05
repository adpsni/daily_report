<link rel="stylesheet" type="text/css" href="../style/css/datatables.min.css"/>
<script type="text/javascript" src="../style/js/datatables.min.js"></script>  

<!-- Select2 -->
<link rel="stylesheet" href="../style/include/select2/css/select2.min.css">
<link rel="stylesheet" href="../style/include/select2-bootstrap4-theme/select2-bootstrap4.min.css"> 
<script src="../style/include/select2/js/select2.full.min.js"></script>

<link href="../style/include/JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../style/include/JQuery/jquery-ui-1.10.3.custom.js"></script>
<style type="text/css">
div.ui-datepicker{font-size:14px; text-align:center; background: aquamarine; }
div.ui-datepicker {
z-index: 999
}</style> 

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
    
//     $('#example1').DataTable({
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
    $('.select2').select2()
    $('.select2bs4').select2({ theme: 'bootstrap4'})
});    

var days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
$(function () {
    $( "#Tgl_Transaksi" ).datepicker({ changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy",
        onClose: function() {
            var date2 = $('#Tgl_Transaksi').datepicker('getDate');
			$('#Hari1').val(days[date2.getDay()]);
        } 
    });
    $( "#Tgl_Start" ).datepicker({ changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy",
        onClose: function() {
            var date2 = $('#Tgl_Start').datepicker('getDate');            
			$('#Hari2').val(days[date2.getDay()]);
        } 
    });
    $( "#Tgl_Finish" ).datepicker({ changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy",
        onClose: function() {
            var date2 = $('#Tgl_Finish').datepicker('getDate');
			$('#Hari3').val(days[date2.getDay()]);
        } 
    });      
    $( "#Tgl_Share" ).datepicker({ changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy",
        onClose: function() {
            var date2 = $('#Tgl_Share').datepicker('getDate');
			$('#Hari4').val(days[date2.getDay()]);
        } 
    });          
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