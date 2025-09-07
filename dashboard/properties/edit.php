<?php
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/core/config.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/head.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/navbar.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/sidebar.php";
 auth();
 $errors=[];
 if(isset($_GET['edit'])){
  $id=$_GET['edit'];
  $query="SELECT * FROM `properties` WHERE id =$id";
  $select=mysqli_query($con ,$query);
  if(mysqli_num_rows($select)==1){
    $row=mysqli_fetch_assoc($select);
  }
 }
 if(isset($_POST['update'])){
  $title=filter($_POST['title']);
  $des=filter($_POST['description']);
  $address=filter($_POST['address']);
  $type=$_POST['type'];
  $status=$_POST['status'];
  $price=$_POST['price'];
  $area=$_POST['area'];
  $rooms=$_POST['rooms'];
  $baths=$_POST['baths'];

  if(validate($title , 4 , 100)){
    $errors[]="enter a valid title must between 4 and 100 charcters";
  }
  if(validate($des , 4 , 100)){
    $errors[]="enter a valid description must between 4 and 100 charcters";
  }
  if(validate($address , 4 , 100)){
    $errors[]="enter a valid address must between 4 and 100 charcters";
  }
  if(!number($price)){
    $errors[]="enter a valid price must enter has number";

  }
  if(!number($area)){
    $errors[]="enter a valid area must enter has number";

  }
  if(!number($rooms)){
    $errors[]="enter a valid room must enter has number";

  }
 if(!in_array($type ,['House', 'Apartment'])){
    $errors[]="enter avalid type propertie";
  }
  if(!in_array($status ,['Sale', 'Rent'])){
    $errors[]="enter avalid status propertie";
  }
  //================== IMAGE UPLOAD ===============//
  $img= $_FILES['image'];
  $old_nameimg=$row['image'];
  if($img['name'] != null){
    $img_name=$img['name'];
    $img_size=$img['size'];
    $tmp=$img['tmp_name'];
    $allow=['jpg' , 'jpeg' , 'svg' , 'png'];
    $ext=strtolower(pathinfo($img_name , PATHINFO_EXTENSION));
    $new_nameimg='abo'. '_' . time() .'_' .rand(1,20000). '.' .$ext;
    $path="./pro_uploads/" . $new_nameimg ;

    if(!in_array($ext , $allow)){
      $errors[]="Enter a valid type image must to be [jpg , jpeg , svg , png] you enter ($ext)";
    }
    if(imgsize($img_size , 3)){
      $errors[]="Image size must be less than 3MB";
    }



  }else{
    $new_nameimg =$old_nameimg;
    
  }
  if(empty($errors)){
    $query_u="UPDATE `properties` SET `image`='$new_nameimg',`title`='$title',`description`='$des',`address`='$address',`type`='$type',`status`='$status',`price`=$price,`area`=$area,`rooms`=$rooms,`baths`=$baths  WHERE id =$id";
    $update=mysqli_query($con , $query_u);
    if($img['name'] != null){
      move_uploaded_file($tmp , $path);
      unlink('./pro_uploads/' . $old_nameimg);
    }
    if($update){
      direct('dashboard/properties/list.php');
    }
  }





 }





 ?>






<main id="main" class="main">
  <div class="pagetitle">
    <h1>Edit Property</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item"><a href="#">Properties</a></li>
        <li class="breadcrumb-item active">Edit Property</li>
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
                  <?php foreach($errors as $error) :?>
                    <li> <?= $error ?></li>
                    <?php endforeach;?>
                </ul>
              </div>
            </div>
            <?php endif;?>
          <div class="card-body">
            <h5 class="card-title">Edit Property</h5>
            <form
              class="row g-3"
              method="post"
              enctype="multipart/form-data">
              <div class="col-md-12">
                <label for="title" class="form-label">Title</label>
                <input
                  type="text"
                  class="form-control"
                  id="title"
                  value="<?= $row['title'] ?>"
                  name="title" />
              </div>
              <div class="col-md-6">
                <label for="description" class="form-label">Description</label>
                <textarea
                  type="text"
                  class="form-control"
                  id="description"
                 
                  name="description"><?= $row['description'] ?></textarea>
              </div>
              <div class="col-md-6">
                <label for="address" class="form-label">Address</label>
                <textarea
                  type="text"
                  class="form-control"

                  id="address"
                  name="address"><?= $row['address'] ?></textarea>
              </div>
              <div class="col-md-6">
                <label for="property_type" class="form-label">Type</label>
                <select
                  class="form-select"
                  id="property_type"
                  name="type">
                  <option <?= $row['type']== 'House'?'selected':''  ?> value="House">House</option>
                  <option <?= $row['type']== 'Apartment'?'selected':''  ?> value="Apartment">Apartment</option>
                </select>
              </div>
              <div class="col-md-6">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" >
                  <option <?= $row['status']== 'Sale' ? 'selected':'' ?> value="Sale">Sale</option>
                  <option <?= $row['status']== 'Rent' ? 'selected':'' ?> value="Rent">Rent</option>
                </select>
              </div>
              <div class="col-md-3">
                <label for="price" class="form-label">Price</label>
                <input
                  type="Number"
                  class="form-control"
                  value="<?= $row['price'] ?>"
                  id="price"
                  name="price" />
              </div>
              <div class="col-md-3">
                <label for="area" class="form-label">Area</label>
                <input
                  type="text"
                  class="form-control"
                  id="area"
                  value="<?= $row['area'] ?>"
                  name="area" />
              </div>
              <div class="col-md-3">
                <label for="rooms" class="form-label">Rooms</label>
                <input
                  type="text"
                  class="form-control"
                  value="<?= $row['rooms'] ?>"
                  id="rooms"
                  name="rooms" />
              </div>
              <div class="col-md-3">
                <label for="baths" class="form-label">Baths</label>
                <input
                  type="text"
                  class="form-control"
                  value="<?= $row['baths'] ?>"
                  id="baths"
                  name="baths" />
              </div>
              <!-- <div class="col-12">
                <label for="location" class="form-label">Location</label>
                <textarea
                  class="form-control"
                  id="location"
                  name="location"></textarea>
              </div> -->
              <div class="col-md-12">
                <label for="property_image" class="form-label">Property Image</label>
                <input
                  type="file"
                  class="form-control"
                  name="image"
                  id="property_image" />
                  <img width="100" src="<?=url("dashboard/properties/pro_uploads/" . $row['image']) ?>" alt="">
              </div>
              <!-- <div class="col-md-6">
                <label for="floor_plan" class="form-label">Floor plan image</label>
                <input type="file" class="form-control" id="floor_plan" />
              </div> -->
              <div class="text-center">
                <button name="update"  type="submit" class="btn btn-warning">
                  Update
                </button>
                <a href="<?= url('dashboard/properties/list.php') ?>" class="btn btn-secondary">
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