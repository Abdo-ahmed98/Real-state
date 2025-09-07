<?php
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/core/config.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/core/fun.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/head.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/navbar.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/sidebar.php";
$errors=[];
 if(isset($_POST['password'])){
  $id=$_SESSION['agent']['id'];
  $query="SELECT `password` FROM `agents` WHERE id= $id";
  $select=mysqli_query($con , $query);
  if(mysqli_num_rows($select) == 1){
    $row=mysqli_fetch_assoc($select);
    $old_pass=$row['password'];

    $current_pass=$_POST['password'];
    $new_pass=$_POST['newpassword'];
    $renew_pass=$_POST['renewpassword'];
    $hash_pass=password_hash($new_pass , PASSWORD_BCRYPT);
    if(empty($new_pass) && strlen($new_pass) < 8 ){
    $errors[]="Must enter password  at least 8 charcter";
  }
    if(password_verify($current_pass , $old_pass)){
      if($new_pass == $renew_pass){
        $query="UPDATE `agents` SET `password` = '$hash_pass' WHERE id =$id";
        $update=mysqli_query($con , $query);
      }else{
        $errors[]="password not mattch ";
      }

    }else{
      $errors[]="incorrect current password";
    }
  }
 }

 ?>
<main id="main" class="main">
  <div class="pagetitle">
    <h1>Profile</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item">Agent</li>
        <li class="breadcrumb-item active">Profile</li>
      </ol>
    </nav>
  </div>
  <!-- End Page Title -->

  <section class="section profile">
    <div class="row">
      <div class="col-xl-4">
        <div class="card">
          <div
            class="card-body profile-card pt-4 d-flex flex-column align-items-center">
            <img
              src="<?=url('dashboard/agents/uploads/' . $_SESSION['agent']['image'])  ?>"
              alt="Profile"
              class="rounded-circle" />
            <h2><?=  $_SESSION['agent']['name'] ?></h2>
            <h3><?=  $_SESSION['agent']['title'] ?></h3>
            <div class="social-links mt-2">

              
               
                    <?php if(!empty($_SESSION['agent']['fb'])):?>
                    <a href="<?=$_SESSION['agent']['fb']?>"><i class="bi bi-facebook"></i></a>
                    
                    <?php endif;?>
                    <?php if(!empty($_SESSION['agent']['li'])):?>
                    <a href="<?=$_SESSION['agent']['li']?>"><i class="bi bi-linkedin"></i></a>
                    <?php endif;?> 
                    <?php if(!empty($_SESSION['agent']['tw'])):?>
                    <a href="<?=$_SESSION['agent']['tw']?>"><i class="bi bi-twitter-x"></i></a>
                    <?php endif;?>
                    
                    
              
             

              
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-8">
        <div class="card">
          <div class="card-body pt-3">
            <!-- Bordered Tabs -->
            <ul class="nav nav-tabs nav-tabs-bordered">
              <li class="nav-item">
                <button
                  class="nav-link active"
                  data-bs-toggle="tab"
                  data-bs-target="#profile-overview">
                  Overview
                </button>
              </li>

              <li class="nav-item">
                <button
                  class="nav-link"
                  data-bs-toggle="tab"
                  data-bs-target="#profile-edit">
                  Edit Profile
                </button>
              </li>

              <li class="nav-item">
                <button
                  class="nav-link"
                  data-bs-toggle="tab"
                  data-bs-target="#profile-change-password">
                  Change Password
                </button>
              </li>
            </ul>
            <div class="tab-content pt-2">
              <div
                class="tab-pane fade show active profile-overview"
                id="profile-overview">
                <h5 class="card-title">Profile Details</h5>

                <div class="row">
                  <div class="col-lg-3 col-md-4 label">Full Name</div>
                  <div class="col-lg-9 col-md-8"><?= $_SESSION['agent']['name'] ?></div>
                </div>

                <div class="row">
                  <div class="col-lg-3 col-md-4 label">Email</div>
                  <div class="col-lg-9 col-md-8">
                    <?= $_SESSION['agent']['email'] ?>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-3 col-md-4 label">Title</div>
                  <div class="col-lg-9 col-md-8"><?= $_SESSION['agent']['title'] ?></div>
                </div>

                <div class="row">
                  <div class="col-lg-3 col-md-4 label">Address</div>
                  <div class="col-lg-9 col-md-8">
                    <?= $_SESSION['agent']['address'] ?>
                  </div>
                </div>
              </div>

              <div
                class="tab-pane fade profile-edit pt-3"
                id="profile-edit">
                <!-- Profile Edit Form -->
                <form method="post" enctype="multipart/form-data">
                  <div class="row mb-3">
                    <label
                      for="profileImage"
                      class="col-md-4 col-lg-3 col-form-label">Profile Image</label>
                    <div class="col-md-8 col-lg-9">
                      <img src="<?=url('dashboard/agents/uploads/' . $_SESSION['agent']['image'])  ?>" alt="Profile" />
                      <div class="pt-2">
                        <a
                          href="#"
                          class="btn btn-primary btn-sm"
                          title="Upload new profile image"><i class="bi bi-upload"></i></a>
                        <a
                          href="#"
                          class="btn btn-danger btn-sm"
                          title="Remove my profile image"><i class="bi bi-trash"></i></a>
                      </div>
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label
                      for="name"
                      class="col-md-4 col-lg-3 col-form-label">name</label>
                    <div class="col-md-8 col-lg-9">
                      <input
                        type="text"
                        class="form-control"
                        id="name"
                        name="name"
                        value="<?= $_SESSION['agent']['name']?>" />
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label
                      for="email"
                      class="col-md-4 col-lg-3 col-form-label">email</label>
                    <div class="col-md-8 col-lg-9">
                      <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        value="<?= $_SESSION['agent']['email']?>" />
 
                        
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label
                      for="company"
                      class="col-md-4 col-lg-3 col-form-label">Address</label>
                    <div class="col-md-8 col-lg-9">
                      <textarea
                        type="text"
                        class="form-control"
                        id="address"
                        name="address"><?= $_SESSION['agent']['address']?></textarea>
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label
                      for="Title"
                      class="col-md-4 col-lg-3 col-form-label">Title</label>
                    <div class="col-md-8 col-lg-9">
                      <input
                        type="text"
                        class="form-control"
                        id="title"
                        name="title"
                        value="<?= $_SESSION['agent']['title']?>" />
                    </div>
                  </div>
                  <div class="row mb-3">
                    <label
                      for="Twitter"
                      class="col-md-4 col-lg-3 col-form-label">Twitter Profile</label>
                    <div class="col-md-8 col-lg-9">
                      <input
                        name="twitter"
                        type="text"
                        class="form-control"
                        id="Twitter"
                        <?php if(!empty($_SESSION['agent']['tw'])):?>
                        value="<?= $_SESSION['agent']['tw']?>" 
                        <?php endif;?>
                         />
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label
                      for="Facebook"
                      class="col-md-4 col-lg-3 col-form-label">Facebook Profile</label>
                    <div class="col-md-8 col-lg-9">
                      <input
                        name="facebook"
                        type="text"
                        class="form-control"
                        id="Facebook"
                         <?php if(!empty($_SESSION['agent']['fb'])):?>
                        value="<?= $_SESSION['agent']['fb']?>" 
                        <?php endif;?>
                       
                        />

                        
                    
                    </div>
                  </div>
                  <div class="row mb-3">
                    <label
                      for="Linkedin"
                      class="col-md-4 col-lg-3 col-form-label">Linkedin Profile</label>
                    <div class="col-md-8 col-lg-9">
                      <input
                        name="linkedin"
                        type="text"
                        class="form-control"
                        id="Linkedin"
                        <?php if(!empty($_SESSION['agent']['li'])):?>
                        value="<?= $_SESSION['agent']['li']?>" 
                        <?php endif;?>
                        />
                    </div>
                  </div>

                  <div class="text-center">
                    <button type="submit" class="btn btn-primary">
                      Save Changes
                    </button>
                  </div>
                </form>
                <!-- End Profile Edit Form -->
              </div>

              <div class="tab-pane fade pt-3" id="profile-change-password">
                <!-- Change Password Form -->
                <form method="post">
                  <?php if(!empty($errors)) : ?>
                    <div class="alert alert-danger">
                      <?php foreach($errors as $error):?>
                        <p><?= $error ?></p>
                        <?php endforeach;?>

                    </div>
                    <?php endif;?>
                  <div class="row mb-3">
                    <label
                      for="currentPassword"
                      class="col-md-4 col-lg-3 col-form-label">Current Password</label>
                    <div class="col-md-8 col-lg-9">
                      <input
                        name="password"
                        type="password"
                        class="form-control"
                        id="currentPassword" />
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label
                      for="newPassword"
                      class="col-md-4 col-lg-3 col-form-label">New Password</label>
                    <div class="col-md-8 col-lg-9">
                      <input
                        name="newpassword"
                        type="password"
                        class="form-control"
                        id="newPassword" />
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label
                      for="renewPassword"
                      class="col-md-4 col-lg-3 col-form-label">Re-enter New Password</label>
                    <div class="col-md-8 col-lg-9">
                      <input
                        name="renewpassword"
                        type="password"
                        class="form-control"
                        id="renewPassword" />
                    </div>
                  </div>

                  <div class="text-center">
                    <button type="submit" class="btn btn-primary">
                      Change Password
                    </button>
                  </div>
                </form>
                <!-- End Change Password Form -->
              </div>
            </div>
            <!-- End Bordered Tabs -->
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<!-- End #main -->
  <?php 

require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/footer.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/scripts.php";


?>