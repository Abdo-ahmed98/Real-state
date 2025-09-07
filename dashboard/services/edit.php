<?php
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/core/config.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/head.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/navbar.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/sidebar.php";
 auth();
 $errors=[];
 $success="";
 if(isset($_GET['edit'])){
  $id=$_GET['edit'];
  $query="SELECT * FROM `services` WHERE id= $id";
  $select=mysqli_query($con , $query);
  if(mysqli_num_rows($select)== 1){
    $row=mysqli_fetch_assoc($select);
  }else{
    direct('dashboard/services/list.php');
  }
  
 }
 if(isset($_POST['update'])){
  $title=filter($_POST['title']);
  $icon=filter($_POST['icon']);
  $des=filter($_POST['description']);

 if(validate($title , 4 , 100)){
  $errors[]="enter a valid title must between 4 and 100 charcter"; 
  } 
 if(validate($icon , 4 , 50)){
  $errors[]="enter a valid icon must between 4 and 50 charcter"; 
  } 
 if(validate($des , 6)){
  $errors[]="enter a description at least 6 charcters"; 
  } 
  if(empty($errors)){
    $query="UPDATE `services` SET `title`='$title',`icon`='$icon',`description`='$des' WHERE id =$id";
    $update=mysqli_query($con , $query);
    if($update){
      direct('dashboard/services/list.php');
    }
  }
 }
 ?>
<main id="main" class="main">
  <div class="pagetitle">
    <h1>Edit Service</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item"><a href="#">Services</a></li>
        <li class="breadcrumb-item active">Edit Service</li>
      </ol>
    </nav>
  </div>
  <!-- End Page Title -->
  <section class="section">
    <div class="row justify-content-center">
      <div class="col-12">
        <div class="card">
          <?php if(!empty($errors)) :?>
            <div class="alert alert-danger">
            <ul>
            <?php foreach($errors as $error) :?>
              <li><?= $error ?></li>

              <?php endforeach; ?>
              </ul>
              </div>
            <?php endif; ?>
          <?php if(!empty($success)) :?>
            <div class="alert alert-success">
             <?= $success ?>
             </div>
            <?php endif; ?>
          <div class="card-body">
            <h5 class="card-title">Edit Service</h5>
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
                  value="<?= $row['title'] ?>"
                  name="title" />
              </div>
              <div class="col-md-6">
                <label for="icon" class="form-label">Icon</label>
                <input
                  type="text"
                  class="form-control"
                  id="icon"
                  value="<?= $row['icon'] ?>"
                  name="icon" />
              </div>
              <div class="col-md-12">
                <label for="description" class="form-label">Description</label>
                <textarea
                  type="text"
                  class="form-control"
                  id="description"
                 
                  name="description"><?= $row['description'] ?></textarea>
              </div>
              <div class="text-center">
                <button name="update" type="submit" class="btn btn-warning">
                  update
                </button>
                <a href="<?= url('dashboard/services/list.php') ?>" class="btn btn-secondary">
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