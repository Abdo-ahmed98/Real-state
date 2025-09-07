<?php
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/core/config.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/core/fun.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/head.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/navbar.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/sidebar.php";
 auth();
 $errors=[];
 if(isset($_GET['edit'])){
  $id=$_GET['edit'];
  $query="SELECT * FROM `agents` WHERE id= $id";
  $select=mysqli_query($con ,$query);
  if(mysqli_num_rows($select)==1){
    $row =mysqli_fetch_assoc($select);
  }else{
    direct('dashboard/agents/list.php');
  }
  

 }
 if(isset($_POST['update'])){
  $name=filter($_POST['name']);
  $email=$_POST['email'];
  // $password=$_POST['password'];
  $address=filter($_POST['address']);
  $title=$_POST['title'];
  $fc=$_POST['Facebook_URL'];
  $li=$_POST['LinkedIn_URL'];
  $tw=$_POST['Twitter_URL'];
 

  if(validate($name , 4 ,100)){
    $errors[]="enter a valid name must beetween 4 and 100 charchters";
  }
  if(validate($address , 4 ,100)){
    $errors[]="enter a valid address must beetween 4 and 100 charchters";
  }
  if(!isemail($email)){
    $errors[]="enter a valid email";
  }
  //====================== IMAGE UPLOAD ========================//
  $img=$_FILES['image'];
  $oldimg=$row['image'];
  if($img['name'] != null){
    $imgname=$img['name'];
    $imgsize=$img['size'];
    $tmpname=$img['tmp_name'];
    $allow=['jpg' , 'jpeg' , 'svg' , 'png'];
    $ext = strtolower(pathinfo($imgname , PATHINFO_EXTENSION));
    $newname='abdo'."_". time() . "_" . rand(1,500000). '.' . $ext;
    $path= "./uploads/" . $newname;

    if(imgsize($imgsize , 1)){
      $errors[]="Image size must be less than 3MB";
    }
    if(!in_array($ext , $allow)){
      $errors[]="Enter a valid type image must to be [jpg , jpeg , svg , png] you enter ($ext)";
    }
  }else{
    $newname = $oldimg;

  }
  if(empty($errors)){
    $query_u="UPDATE `agents` SET `name`='$name',`email`='$email',`address`='$address',`image`='$newname',`title`='$title', `Facebook URL`= '$fc' ,`LinkedIn URL`='$li', `Twitter URL`= '$tw' WHERE id=$id";
    $update=mysqli_query($con , $query_u);
    if($img['name'] != null){
      move_uploaded_file($tmpname , $path);
      unlink("./uploads/" . $oldimg );

    }
    if($update){
      $_SESSION['agent']['name']=$name;
      $_SESSION['agent']['image']=$newname;
      $_SESSION['agent']['email']=$email;
      $_SESSION['agent']['address']=$address;
      $_SESSION['agent']['title']=$title;
      $_SESSION['agent']['Facebook URL']=$fc;
      $_SESSION['agent']['LinkedIn URL']=$li;
      $_SESSION['agent']['Twitter URL']=$tw;
      direct('dashboard/agents/list.php');
    }
    
  }
}
  
    
    
  
  
  
  



 
 
 ?>
<main id="main" class="main">
  <div class="pagetitle">
    <h1>Edit Agent</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item"><a href="#">Agents</a></li>
        <li class="breadcrumb-item active">Edit Agent</li>
      </ol>
    </nav>
  </div>
  <!-- End Page Title -->
  <section class="section">
    <div class="row justify-content-center">
      <div class="col-12">
        <div class="card">
          <?php if(!empty($errors)) :?>
            <div class="card-header">
              <div class="alert alert-danger">
                <ul>
                  <?php foreach($errors as $error):?>
                    <li><?= $error?></li>
                    <?php endforeach; ?>
                </ul>
              </div>
            </div>
            <?php endif;?>
          <div class="card-body">
            <h5 class="card-title">Edit Agent</h5>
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
                  value="<?= $row['name'] ?>"
                  name="name" />
              </div>
              <div class="col-md-6">
                <label for="email" class="form-label">email</label>
                <input
                  type="email"
                  class="form-control"
                  value="<?= $row['email'] ?>"
                  id="email"
                  name="email" />
              </div>
              
              
              <div class="col-md-6">
                <label for="address" class="form-label">Address</label>
                <textarea
                  type="text"
                  class="form-control"
                  id="address"
                  name="address"
                  rows="1"><?= $row['address'] ?></textarea>
              </div>
              <div class="col-md-6">
                <label for="image" class="form-label">Image</label>
                <input
                  type="file"
                  class="form-control"
                  value="<?= $row['image'] ?>"
                  id="image"
                  name="image" />
                  <img width="100" src="<?= url('dashboard/agents/uploads/' . $row['image']) ?>" titlt="image for <?= $row['name']?>" alt="image for <?= $row['name']?>">

              </div>
              <div class="col-md-6">
                <label for="title" class="form-label">Title</label>
                <input
                  type="text"
                  value="<?= $row['title'] ?>"
                  class="form-control"
                  id="title"
                  name="title" />
              </div>
              <div class="col-md-6">
                <label for="facebook" class="form-label">Facebook URL</label>
                <input
                  type="text"
                  value="<?= $row['Facebook URL'] ?>"
                  class="form-control"
                  id="facebook"
                  name="Facebook_URL" />
              </div>
              <div class="col-md-6">
                <label for="twitter" class="form-label">Twitter URL</label>
                <input
                  type="text"
                  class="form-control"
                  value="<?= $row['Twitter URL'] ?>"
                  id="twitter"
                  name="Twitter_URL" />
              </div>
              <div class="col-md-6">
                <label for="linkedIn" class="form-label">LinkedIn URL</label>
                <input
                  type="text"
                  class="form-control"
                  value="<?= $row['LinkedIn URL'] ?>"
                  id="linkedIn"
                  name="LinkedIn_URL" />
              </div>
              <div class="text-center">
                <button name="update" type="update" class="btn btn-warning">
                  Update
                </button>
                <a href="<?= url('dashboard/agents/list.php')?>" class="btn btn-secondary">
                  Cancel
                </a>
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
