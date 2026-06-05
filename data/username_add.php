<?php  include 'index.php';  include 'fungsi.php'; include 'style-table-respon-50.php'; include 'include.php'; 

// echo '	<script type="text/javascript">
// 		var currURL = window.location.href;
// 		var url = (currURL.split(window.location.host)[1]).split("?")[0];
// 		window.history.pushState({}, document.title, url);
//    		</script>  ';

$rt = mysqli_query($conn, "SELECT * FROM db_user ");
$noid = mysqli_num_rows($rt)+1;

$time_sekarang = time();	     
// $rt = mysqli_query($conn, "SELECT max(ID) as ID FROM db_user ");
// while ($rw = mysqli_fetch_array($rt)) { $noid = $rw['ID']+1; }
// $noid = mysqli_num_rows($rt)+1;

if(isset($_GET['usr'])){
  $gu = mysqli_query($conn, "SELECT * FROM db_user WHERE ID='".$_GET['usr']."' ");
  while ($row = mysqli_fetch_array($gu)) {
    $id = $row['ID'];
    $user = $row['user'];
    $pengguna = $row['pengguna'];
    $fullname = $row['fullname'];
    $password = $row['pass'];
    $first_name = $row['first_name'];
    $last_name = $row['last_name'];
    $jabatan = $row['jabatan'];
    $email = $row['email'];	
    $kode = 'Edit';	
    $edit = 'readonly';
  }
}else{
  $id = $noid;
  $user = '';
  $pengguna = '';
  $fullname = '';
  $password = '';
  $first_name = '';
  $last_name = '';
  $jabatan = '';
  $email = '';	
  $kode = 'Tambah';
  $edit='';
}
?>
<main id="main" class="main">
<!-- <div class="pagetitle"> -->
<!-- <h1>Tambah User</h1> -->
<!-- <nav><ol class="breadcrumb">
</ol></nav> -->
<!-- </div> -->

                                    
<section class="section">
      <div class="row">
        <div class="col-lg-6">

          <div class="card">
            <div class="card-body">
              <h4><strong>Tambah User</strong></h4>
			<br>
      <div id="trial"></div>
      <div id="view"></div>
              <form class="row g-2" name="data-tambah-form" id="data-tambah-form" enctype="multipart/form-data">
                <div class="row mb-3">
                  <label for="inputNumber" class="col-sm-2 col-form-label">Nomor. ID</label>
                  <div class="col-sm-2">
                    <input type="text" name="id" id="id" value="<?php echo $id ?>" style="text-align:center" readonly class="form-control">
                  </div>
                </div>
                              
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Otoritas User</label>
                  <div class="col-sm-4">
                    <select name="user" id="user" class="form-control select2bs4" aria-describedby="inputGroupPrepend2" required <?php echo $edit ?> >
                    <option value="<?php echo $user ?>"  selected><?php echo uk($user) ?></option>
                    <?php $q2 = mysqli_query($conn,"select * from sub_user  ");
                    while ($data = mysqli_fetch_array($q2)) {
                    if($user == $data['user']){ $f = 'disabled';}else{$f = '';}
                    echo "<option value=".$data['user']." $f>".uk($data['user'])."</option>"; } ?>
                    </select>  
                  </div>
                </div>
                

                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" name="first_name" id="first_name" value="<?php echo $first_name ?>"  class="form-control" id="floatingFirstName" placeholder="First Name" required>
                    <label for="floatingFirstName">First Name</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" name="last_name" id="last_name" value="<?php echo $last_name ?>"  class="form-control" id="floatingLastName" placeholder="Last Name" required>
                    <label for="floatingLastName">Last Name</label>
                  </div>
                </div>
                
                 <br>                                  
                <div class="col-md-12">
                  <div class="form-floating">
                    <input type="text" name="pengguna" id="pengguna" value="<?php echo $pengguna ?>"  class="form-control" id="floatingPengguna" placeholder="Full Name" required>
                    <label for="floatingPengguna">Full Name</label>
                  </div>
                </div>
                 <br>                 
                 <div class="col-md-12">
                  <div class="form-floating">
                    <input type="text" name="jabatan" id="jabatan" value="<?php echo $jabatan ?>"  class="form-control" id="floatingJabatan" placeholder="Jabatan" required>
                    <label for="floatingJabatan">Jabatan</label>
                  </div>
                </div>
                 <br> 
                 <?php 
                if(isset($_GET['usr'])){?>
                  <div class="col-md-12">
                  <div class="form-floating">
                    <input type="text" name="fullname_lama" id="fullname_lama" value="<?php echo $fullname ?>"  class="form-control" id="floatingFullname" placeholder="User Id" required <?php echo $edit ?> >
                    <label for="floatingFullname">User Id Lama</label>
                  </div>
                </div>
                 <br>  
                 <div class="col-md-12">
                  <div class="form-floating">
                    <input type="text" name="fullname_baru" id="fullname_baru" value="<?php echo $fullname ?>"  class="form-control" id="floatingFullname" placeholder="User Id" required >
                    <label for="floatingFullname">User Id Baru</label>
                  </div>
                </div>
                 <br>       
                 <?php }else{ ?>
                 
                 <div class="col-md-12">
                  <div class="form-floating">
                    <input type="text" name="fullname_baru" id="fullname_baru" value=""  class="form-control" id="floatingFullname" placeholder="User Id" required >
                    <label for="floatingFullname">Username</label>
                  </div>
                </div>
                 <br>       
                 <?php } ?>
                                          
                <div class="col-md-12">
                  <div class="form-floating">
                    <input type="email" name="email" id="email" value="<?php echo $email ?>" class="form-control" id="floatingEmail" placeholder="Your Email" required>
                    <label for="floatingEmail">Email</label>
                  </div>
                </div>
                 <br>                                                             
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="password" name="password" id="password" value="<?php echo $password ?>" class="form-control" id="floatingPassword" placeholder="Your Password" required>
                    <label for="floatingPassword">Password</label>
                  </div>
                </div>
                <br>
                <br>
                <hr>


                <div class="text-left">
                  <button type="button" name="simpan" id="simpan" value="<?php echo $kode ?>" class="btn btn-primary"><?php echo $kode.' User' ?></button>
                  <button type="button" name="batal" id="batal" class="btn btn-secondary">Cancel</button>
                </div>                
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>		

<script src="modal/sweetalert2.toast.js"></script>
<script src="modal/sweetalert2.all.min.js"></script>
<link rel='stylesheet' href='modal/sweetalert2.min.css'>
<script type="text/javascript">  
function pesan_update_row(tipe, pesan){
	var id = document.getElementById('trial');	
	const Toast = Swal.mixin({
		toast: true,
		position: 'top-start',
		showConfirmButton: false,
		target: id,
		timer: 2000,
		timerProgressBar: true,
		didOpen: (toast) => {
			toast.addEventListener('mouseenter', Swal.stopTimer)
			toast.addEventListener('mouseleave', Swal.resumeTimer)
		}
	})

	Toast.fire({
		icon: tipe,
		title: tipe,
		text: pesan
	})	
}
$(document).ready(function () {
  $('#simpan').click(function(){
  console.log('test');
  
    $.ajax( {
      url : 'proses/proses_simpan_user.php',
      type: "post",
      data: $('#data-tambah-form').serialize(),
      success: function(data) {
          console.log('data', data);
        obj = JSON.parse(data);
        $.each(obj, function(index, item) {	
          pesan_update_row(item.tipe, item.pesan);
        });
        window.location = 'tbl_user';
      }
    });
  });
  $( '#batal' ).click(function(){
    window.location = 'tbl_user';
  });
});
</script> 		
