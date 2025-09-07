<?php
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/core/config.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/core/fun.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/head.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/navbar.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/sidebar.php";
 auth();

 $success="";
 $errors=[];

 if(isset($_POST['submit'])){
  $name=filter($_POST['name']);
  $email=$_POST['email'];
  $password=$_POST['password'];
  $password_con=$_POST['password_confirmation'];
  $hash_pass= password_hash($_POST['password'] , PASSWORD_BCRYPT);
  $address=filter($_POST['address']);
  $title=filter($_POST['title']);
  $fc=$_POST['facebook'];
  $li=$_POST['linkedIn'];
  $tw=$_POST['twitter'];
 

  if(validate($name ,4 ,50)){
    $errors[]="Enter a valid name , it must be between 4 and 50 characters";
  }
  if(validate($address , 10)){
    $errors[]="Enter a valid address , it must be 10 characters";
  }
  if(validate($title , 4 ,200)){
    $errors[]="Enter a valid title , it must be 4 and 200 characters ";
  }
  if(!isemail($email)){
    $errors[]="Enter a valid email .";
  }
  if($password !=  $password_con){
    $errors[]="Password confiimation dosen't match . ";
  }
  if(empty($password) && strlen($password) < 8 ){
    $errors[]="Must enter password  at least 8 charcter";
  }


  
  // ++++++++++++++++++++ IMAGE UPLOAD ++++++++++++++====
  $img=$_FILES['image'];
  $orgname=$img['name'];
  $size=$img['size'];
  $tmp_name=$img['tmp_name'];
  $allow=['jpg' , 'jpeg' , 'svg' , 'png'];
  $ext=strtolower(pathinfo($orgname , PATHINFO_EXTENSION));
  $newname= "abdo" . '_' . time() . '_' . rand(1 , 50000) . '.' . $ext;
  $path='./uploads/' . $newname;

  
 
  if(!in_array($ext ,$allow)){
    $errors[]="Enter a valid type image must to be [jpg , jpeg , svg , png] you enter ($ext)";
  }
  if(imgsize($size , 3)){
    $errors[]="Image size must be less than 3MB";
  }


  if(empty($errors)){
    move_uploaded_file ($tmp_name , $path);
    $insert_q="INSERT INTO `agents` VALUES (null , '$name','$email' , '$hash_pass' ,'$address' ,'$newname', '$title' , '$fc','$li','$tw') ";
    $insert=mysqli_query($con , $insert_q);
    if($insert){
      $success="AGENT HAS BEEN ADDED SUCCESSFULY.";
    }
  }
  }
  
  

 
 ?>
<main id="main" class="main">
  <div class="pagetitle">
    <h1>Add Agent</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item"><a href="#">Agents</a></li>
        <li class="breadcrumb-item active">Add Agent</li>
      </ol>
    </nav>
  </div>
  <!-- End Page Title -->
  <section class="section">
    <div class="row justify-content-center">
      <div class="col-12">
        <div class="card">
          <?php if(!empty($errors)) : ?>
            
            <div class="card-header">
              <div class="alert alert-danger">
                <ul class="mb-0">
                  <?php foreach ($errors as  $error): ?>
                    <li><?= $error?></li>
                     <?php endforeach;?>
                    </ul>
                  </div>
                </div>
            <?php endif;?>
             <?php if(!empty($success)) : ?>
              <div class="card-header">
                <div class="alert alert-success">
                  <?= $success ?>
                </div>
              </div>
               <?php endif;?>

          <div class="card-body">
            <h5 class="card-title">Add New Agent</h5>
            <form
              class="row g-3"
              method="post"
              enctype="multipart/form-data">
              <div class="col-md-6">
                <label for="name" class="form-label">name</label>
                <input
                  type="text"
                  class="form-control"
                  id="name"
                  name="name" />
              </div>
              <div class="col-md-6">
                <label for="email" class="form-label">email</label>
                <input
                  type="email"
                  class="form-control"
                  id="email"
                  name="email" />
              </div>
              <div class="col-md-6">
                <label for="password" class="form-label">Password</label>
                <input
                  type="password"
                  class="form-control"
                  id="password"
                  name="password" />
              </div>
              <div class="col-md-6">
                <label for="password_confirmation" class="form-label">Password Confirmation</label>
                <input
                  type="password"
                  class="form-control"
                  id="password_confirmation"
                  name="password_confirmation" />
              </div>
              <div class="col-md-6">
                <label for="address" class="form-label">Address</label>
                <textarea
                  type="text"
                  class="form-control"
                  id="address"
                  name="address"
                  rows="1"></textarea>
              </div>
              <div class="col-md-6">
                <label for="title" class="form-label">Title</label>
                <input
                  type="text"
                  class="form-control"
                  id="title"
                  name="title" />
              </div>
              <div class="col-md-6">
                <label for="image" class="form-label">Image</label>
                <input
                  type="file"
                  class="form-control"
                  id="image"
                  name="image" />
              </div>
              <div class="col-md-6">
                <label for="facebook" class="form-label">Facebook URL</label>
                <input
                  type="text"
                  class="form-control"
                  id="facebook"
                  name="facebook" />
              </div>
              <div class="col-md-6">
                <label for="twitter" class="form-label">Twitter URL</label>
                <input
                  type="text"
                  class="form-control"
                  id="twitter"
                  name="twitter" />
              </div>
              <div class="col-md-6">
                <label for="linkedIn" class="form-label">LinkedIn URL</label>
                <input
                  type="text"
                  class="form-control"
                  id="linkedIn"
                  name="linkedIn" />
              </div>
              <div class="text-center">
                <button type="submit" name="submit" class="btn btn-primary">
                  Submit
                </button>
                <button type="reset" class="btn btn-secondary">
                  Reset
                </button>
              </div>
            </form>
            <!-- End Multi Columns Form -->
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
