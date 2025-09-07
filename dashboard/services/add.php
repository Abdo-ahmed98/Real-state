<?php
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/core/config.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/head.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/navbar.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/sidebar.php";
 auth();
 $errors=[];
 $succes="";

 if(isset($_POST['submit'])){
   $title=filter($_POST['title']);
   $icon=$_POST['icon'];
   $des=filter($_POST['description']);

   if(validate($title ,4,100 )){
    $errors[]="enter a valid title must between 4 and 100 charcters";
   }
   if(validate($icon , 4 ,50 )){
    $errors[]="enter a valid icon must between 4 and 50 charcters";
   }
   if(validate($des , 4  )){
    $errors[]="enter a valid sescription must be at less than 4 charcters";

   }
  if(empty($errors)){
   $query="INSERT INTO `services`(`title`, `icon`, `description`) VALUES ('$title','$icon','$des')";
   $insert=mysqli_query($con ,$query);
   if($insert){
    $succes="services adedd succsefuly";

    // direct('dashboard/services/add.php');
   }
  }
 }

 ?>
<main id="main" class="main">
  <div class="pagetitle">
   
      <h1>Add Service</h1>
     

 
    
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item"><a href="#">Services</a></li>
        <li class="breadcrumb-item active">Add Service</li>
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
                <ul class="mb-0">
                  <?php foreach($errors as $error): ?>
                  <li><?= $error?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            </div>
            <?php endif; ?>
          <?php if(!empty($succes)) :?>
            <div class="card-header">
              <div class="alert alert-success">
                <?= $succes ?>
              </div>
            </div>
            <?php endif; ?>

            
          <div class="card-body">
            <h5 class="card-title">Add New Service</h5>
            <form
              class="row g-3"
              method="post"
              enctype="multipart/form-data">
              <div class="col-md-6">
                <label for="title" class="form-label">title</label>
                <input
                  type="text"
                  class="form-control"
                  id="title"
                  name="title" />
              </div>
              <div class="col-md-6">
                <label for="icon" class="form-label">Icon</label>
                <input
                  type="text"
                  class="form-control"
                  id="icon"
                  name="icon" />
              </div>
              <div class="col-md-12">
                <label for="description" class="form-label">Description</label>
                <textarea
                  type="text"
                  class="form-control"
                  id="description"
                  name="description"></textarea>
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
