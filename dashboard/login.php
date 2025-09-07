<?php
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/core/config.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/core/fun.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/head.php";

 if(isset($_SESSION['agent'])){
  direct('dashboard');
 }

 $error="";

 if(isset($_POST['login'])){
  $email=$_POST['email'];
  $password=$_POST['password'];
  $query="SELECT * FROM `agents` WHERE email = '$email' ";
  $select=mysqli_query($con , $query);

  if(mysqli_num_rows($select)== 1){
    $row=mysqli_fetch_assoc($select);
    if(password_verify($password , $row['password'])){
       $_SESSION['agent'] = [
      'id' => $row['id'],
      'name' => $row['name'],
      'email' => $row['email'],
      'address' => $row['address'],
      'title' => $row['title'],
      'image' => $row['image'],
      'fb' => $row['Facebook URL'],
      'tw' => $row['Twitter URL'],
      'li' => $row['LinkedIn URL'],
       ];
       direct('dashboard');


    }else{
      $error="email or password is incorrect";
      
    }
   

  }else{
      $error="email or password is incorrect";
      
    }
 } 

 ?>
<main>
  <div class="container">

    <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

            <div class="d-flex justify-content-center py-4">
              <a href="index.html" class="logo d-flex align-items-center w-auto">
                <img src="<?= url("dashboard/assets/img/logo.png") ?>" alt="">
                <span class="d-none d-lg-block">NiceAdmin</span>
              </a>
            </div><!-- End Logo -->

            <div class="card mb-3">
              
              <div class="card-body">
                <?php if(!empty($error)) :?>
              <div class="alert alert-danger mt-2">
                <?= $error?>
              </div>
              <?php endif;?>


                <div class="pt-4 pb-2">
                  <h5 class="card-title text-center pb-0 fs-4">Login to Your Account</h5>
                  <p class="text-center small">Enter your email & password to login</p>
                </div>

                <form class="row g-3 needs-validation" method="post" novalidate >

                  <div class="col-12">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-group has-validation">
                      <span class="input-group-text" id="inputGroupPrepend">@</span>
                      <input type="email" name="email" class="form-control" id="email" required>
                      <div class="invalid-feedback">Please enter your email.</div>
                    </div>
                  </div>

                  <div class="col-12">
                    <label for="yourPassword" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="yourPassword" required>
                    <div class="invalid-feedback">Please enter your password!</div>
                  </div>

                  <!-- <div class="col-12">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="remember" value="true" id="rememberMe">
                      <label class="form-check-label" for="rememberMe">Remember me</label>
                    </div> -->
                  </div>
                  <div class="col-12 p-3">
                    <button class="btn btn-primary w-100" name="login" type="submit">Login</button>
                  </div>
                  <!-- <div class="col-12">
                    <p class="small mb-0">Don't have account? <a href="pages-register.html">Create an account</a></p>
                  </div> -->
                </form>

              </div>
            </div>

            <div class="credits">
              <!-- All the links in the footer should remain intact. -->
              <!-- You can delete the links only if you purchased the pro version. -->
              <!-- Licensing information: https://bootstrapmade.com/license/ -->
              <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
              Designed by <a href="https://bootstrapmade.com/">Abdallah Ahmed</a>
            </div>

          </div>
        </div>
      </div>

    </section>

  </div>
</main><!-- End #main -->
 <?php 

 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/scripts.php";


?>