<?php
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/core/config.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/head.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/navbar.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/sidebar.php";
 auth();
 if(isset($_GET['delete'])){
  $id=$_GET['delete'];
  $query="DELETE FROM `services` WHERE id = $id";
  $delete=mysqli_query($con , $query);
  if($delete){
    direct('dashboard/services/list.php');
  }

 }

 $query="SELECT * FROM `services`";
 $select=mysqli_query($con ,$query);
 ?>
<main id="main" class="main">
  <div class="pagetitle">
    
       <h1>List Services</h1>
    
   
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item">Services</li>
      </ol>
    </nav>
  </div>
  <!-- End Page Title -->

  <section class="section">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title">All Services
              <a class="btn btn-primary float-end" href="<?=url("dashboard/services/add.php") ?>">Add Service</a>


            </h5>

            </div>
          <div class="card-body">
            

            <!-- Table with stripped rows -->
            <table class="table datatable">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Icon</th>
                  <th>Title</th>
                  <th>description</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if(mysqli_fetch_assoc($select) > 0) :?>
                <tr>
                  
                  <?php foreach ($select as $key => $value) : ?>
                  <td><?= $key +1 ?></td>
                  <td><?= $value['icon'] ?></td>
                  <td><?= $value['title'] ?></td>
                  <td><?= $value['description'] ?></td>
                  
                  <td>
                    <a href="<?= url('dashboard/services/edit.php?edit='.$value['id'] ) ?>" class="btn btn-warning">Edit</a>
                    <a href="?delete=<?= $value['id'] ?>" class="btn btn-danger">Delete</a>
                  </td>
                </tr>
                <?php endforeach; ?>
                <?php else :?>
                  <tr >
                    <td colspan="12" class="text-center">NO RESULTS FOUND</td>
                  </tr>
              </tbody>
              <?php endif; ?>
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