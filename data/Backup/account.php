<?php include 'conn.php';  include 'comp_ip.php'; 
$time_sekarang = time();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Daily Report Management</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

<?php include 'cssjs.php'; ?>
</head>

<body>

  <main>
    <div class="container">

      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="d-flex justify-content-center py-4">
                <a href="#" class="logo d-flex align-items-center w-auto">
                  <span class="d-none d-lg-block">Daily Report Dashboard</span>
                </a>
              </div><!-- End Logo -->

              <div class="card mb-3">

                <div class="card-body">

                  <div class="pt-4 pb-2">
                    <h5 class="card-title text-center pb-0 fs-4">Change Account</h5>
                    <p class="text-center small">Enter your personal details to change account</p>
                  </div>

                  <form class="row g-3 needs-validation" novalidate method="post" action="update_account.php">
                    <div class="col-12">
                      <label for="yourName" class="form-label">User ID</label>
                      <input type="text" name="idname" class="form-control" id="idmane" value="<?php echo $fullname ?>" readonly>
                      <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12">
                      <label for="yourName" class="form-label">Full Name</label>
                      <input type="text" name="fullname" class="form-control" id="fullname" value="<?php echo $pengguna ?>" >
                      <div class="invalid-feedback"></div>
                    </div>

                    <div class="col-12">
                      <label for="yourEmail" class="form-label">Email</label>
                  <div class="input-group">
                    <span class="input-group-text" id="inputGroupPrepend2">@</span>
                      <input type="email" name="email" class="form-control" id="email" value="<?php echo $email ?>" required>
                   </div>   
                      <div class="invalid-feedback">Email is empty</div>
                    </div>

                    <div class="col-12">
                      <label for="password" class="form-label">New Password</label>
                      <input type="password" name="password" class="form-control" id="password" required>
                      <div class="invalid-feedback">Password is empty</div>
                    </div>

                    
                    <div class="col-9">
                      <button class="btn btn-primary w-100" type="submit">Change</button>
                    </div>
                    <div class="col-3">
                      <a onclick="window.history.go(-1); return false;" style="cursor:pointer;height:35px" class="btn btn-danger" >Cancel</a>
                    </div>                    
                  </form>

                </div>
              </div>

              

            </div>
          </div>
        </div>

      </section>

    </div>
  </main><!-- End #main -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

</body>

</html>