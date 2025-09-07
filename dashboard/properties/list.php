<?php
  require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/core/config.php";
  require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/head.php";
  require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/navbar.php";
  require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/sidebar.php";
  auth();
  if(isset($_GET['delete'])){
    $id=$_GET['delete'];
    $query="SELECT `image` FROM `properties` WHERE id =$id";
    $result=mysqli_query($con , $query);
    if(mysqli_num_rows($result)==1){
      $row=mysqli_fetch_assoc($result);
      $imgpath="./pro_uploads/" . $row['image'];
      $query="DELETE FROM `properties` WHERE id = $id";
      $delete=mysqli_query($con , $query);
     if($delete){
        if(file_exists($imgpath)){
          unlink($imgpath);
         }
         direct("dashboard/properties/list.php");
      }
      
    }
   


 }
  $query="SELECT properties.image, properties.title, properties.description, properties.address, properties.type, properties.status, properties.price, properties.area, properties.rooms, properties.baths, properties.created_by, properties.id, agents.name FROM properties JOIN agents ON properties.created_by = agents.id; ";
  $select=mysqli_query($con , $query);
 
 ?> 
<main id="main" class="main">
  <div class="pagetitle">
    <h1>List Properties</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item">Properties</li>
        <li class="breadcrumb-item active">List Properties</li>
      </ol>
    </nav>
  </div>
  <!-- End Page Title -->

  <section class="section">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title">All Available Properties
              <a class="btn btn-primary float-end" href="<?= url("dashboard/properties/add.php")?>">Add Property</a>
            </h5>

          </div>

          <div class="card-body">

            <!-- Table with stripped rows -->
            <table class="table datatable ">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Image</th>
                  <th>Title</th>
                  <th>description</th>
                  <th>address</th>
                  <th>property type</th>
                  <th>status</th>
                  <th>Price</th>
                  <th>Area</th>
                  <th>Rooms</th>
                  <th>Baths</th>
                  <th>created_by</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if(mysqli_fetch_assoc($select) > 0):?>
                <?php foreach ($select as $index=> $value) :?>
                <tr>
                  <td><?= $index+ 1 ?></td>
                  <td>
                    <img
                      width="50"
                      src="<?=url("/dashboard/properties/pro_uploads/" . $value['image']) ?>"
                      alt="placeholder" />
                  </td>
                  <td><?=$value['title'] ?></td>
                  <td><?=$value['description'] ?></td>
                  <td><?=$value['address'] ?></td>
                  <td><?=$value['type'] ?></td>
                  <td><?=$value['status'] ?></td>
                  <td><?=$value['price'] ?></td>
                  <td><?=$value['area'] ?></td>
                  <td><?=$value['rooms'] ?></td>
                  <td><?=$value['baths'] ?></td>
                  
                  <td><?=$value['name'] ?> </td>
                  
                  <td>
                    <a href="edit.php?edit=<?= $value['id'] ?>"class="btn btn-warning">Edit</a>
                    <a href="?delete=<?=$value['id'] ?>" class="btn btn-danger">Delete</a>
                  </td>
                </tr>
                <?php endforeach;?>
                <?php else:?>
                  <tr class="text-center">
                    <td colspan="12">NO RECORDS FOUND</td>
                  </tr>
                  <?php endif; ?>
              </tbody>
            </table>
            <!-- End Table with stripped rows -->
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
