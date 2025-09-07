<?php
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/core/config.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/head.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/navbar.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/sidebar.php";
 auth();
 $errors=[];
 $succes="";

 if(isset($_POST['submit'])){
  $created_by=$_SESSION['agent']['id'];
  $title=filter($_POST['title']);
  $des=filter($_POST['description']);
  $address=filter($_POST['address']);
  $type=$_POST['type'];
  $status=$_POST['status'];
  $price=$_POST['price'];
  $area=filter($_POST['area']);
  $rooms=$_POST['rooms'];
  $baths=$_POST['baths'];
  
  
  if(validate($title ,4,100)){
    $errors[]="enter a valid title must between 4 and 100 charcter";
  }
  if(validate($des ,4,255)){
    $errors[]="enter a valid description title must between 4 and 255 charcter";
  }
  if(validate($address ,4,100)){
    $errors[]="enter a valid address title must between 4 and 100 charcter";
  }
  if(!in_array($type ,['House', 'Apartment'])){
    $errors[]="enter avalid type propertie";
  }
  if(!in_array($status ,['Sale', 'Rent'])){
    $errors[]="enter avalid status propertie";
  }
  if(!number($price)){
    $errors[]="enter wrong price must to be number";
  }
  if(!number($area)){
    $errors[]="enter wrong area must to be number";
  }
  if(!number($baths)){
    $errors[]="enter wrong beths must to be number";
  }
  if(!number($rooms)){
    $errors[]="enter wrong rooms must to be number";
  }


  //=====================================IMAGE UPLOAD============================

   $img=$_FILES['image'];
   $orgmame=$img['name'];
   $size=$img['size'];
   $tmp_name=$img['tmp_name'];
   $allow=['jpg' , 'jpeg' , 'svg' , 'png'];
   $ext=strtolower(pathinfo($orgmame , PATHINFO_EXTENSION));
   $newname="abdo" . '_' .time(). '_' .rand(1,500000). '.' . $ext;
   $path= "./pro_uploads/". $newname;

   if(!in_array($ext , $allow)){
    $errors[]="Enter a valid type image must to be [jpg , jpeg , svg , png] you enter ($ext)";

   }
   if(imgsize($size , 2)){
    $errors[]="Image size must be less than 3MB";

   }

   if(empty($errors)){
    
    $query="INSERT INTO `properties` VALUES (null , '$newname' ,'$title' ,'$des' ,'$address' ,'$type' , '$status' , $price ,$area ,$rooms ,$baths, $created_by)";
    $insert=mysqli_query($con , $query);
    if($insert){
      move_uploaded_file ($tmp_name , $path);
      $succes="PROPERTIE HAS BEEN ADDED SUCCESSFULY.";
    }
  }









 }

 ?>
<main id="main" class="main">
  <div class="pagetitle">
    <h1>Add Property</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item"><a href="#">Properties</a></li>
        <li class="breadcrumb-item active">Add Property</li>
      </ol>
    </nav>
  </div>
  <!-- End Page Title -->
  <section class="section">
    <div class="row justify-content-center">
      <div class="col-12">
        <div class="card">
           <?php if(!empty($succes)) :?>
            <div class="card-header">
              <div class="alert alert-success">
                <?= $succes?>
              </div>
            </div>

            <?php endif;?>

          <?php if(!empty($errors)) :?>
            <div class="card-header">
             
                <div class="alert alert-danger">
              <ul class="mb-0">
              <?php foreach($errors as $error):?>
                <li><?= $error ?></li>
              <?php endforeach;?>
              </ul>
            </div>
              
            </div>
            <?php endif;?>
          

         
          <div class="card-body">
              <h5 class="card-title">Add New Property</h5>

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
                  name="title" />
              </div>
              <div class="col-md-6">
                <label for="description" class="form-label">Description</label>
                <textarea
                  type="text"
                  class="form-control"
                  id="description"
                  name="description"></textarea>
              </div>
              <div class="col-md-6">
                <label for="address" class="form-label">Address</label>
                <textarea
                  type="text"
                  class="form-control"
                  id="address"
                  name="address"></textarea>
              </div>
              <div class="col-md-6">
                <label for="property_type" class="form-label">Type</label>
                <select
                  class="form-select"
                  id="type"
                  name="type">
                  <option value="House">House</option>
                  <option value="Apartment">Apartment</option>
                </select>
              </div>
              <div class="col-md-6">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                  <option value="Sale">Sale</option>
                  <option value="Rent">Rent</option>
                </select>
              </div>
              <div class="col-md-3">
                <label for="price" class="form-label">Price</label>
                <input
                  type="Number"
                  class="form-control"
                  id="price"
                  name="price" />
              </div>
              <div class="col-md-3">
                <label for="area" class="form-label">Area</label>
                <input
                  type="text"
                  class="form-control"
                  id="area"
                  name="area" />
              </div>
              <div class="col-md-3">
                <label for="rooms" class="form-label">Rooms</label>
                <input
                  type="number"
                  class="form-control"
                  id="rooms"
                  name="rooms" />
              </div>
              <div class="col-md-3">
                <label for="baths" class="form-label">Baths</label>
                <input
                  type="number"
                  class="form-control"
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
                  id="image" 
                  name="image"
                  />
              </div>
              <!-- <div class="col-md-6">
                <label for="floor_plan" class="form-label">Floor plan image</label>
                <input type="file" class="form-control" id="floor_plan" />
              </div> -->
              <div class="text-center">
                <button name="submit" type="submit" class="btn btn-primary">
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