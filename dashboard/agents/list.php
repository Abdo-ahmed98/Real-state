<?php
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/core/config.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/core/fun.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/head.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/navbar.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/sidebar.php";
 auth();
 if(isset($_GET['delete'])){
  $id=$_GET['delete'];
  $select="SELECT `image` FROM `agents` WHERE id =$id";
  $result=mysqli_query($con ,$select);
 
  if(mysqli_num_rows($result)==1){
    $row=mysqli_fetch_assoc($result);
    $imgpath="./uploads/" .$row['image'];
    $query="DELETE FROM `agents` WHERE id =$id";
    $delete=mysqli_query($con , $query);
    if($delete){
      if(file_exists($imgpath)){
        unlink($imgpath);
      }
      direct("dashboard/agents/list.php");
    
  }
    
  }
  
  
 }

 $query="SELECT * FROM `agents`";
 $agents=mysqli_query($con , $query);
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
            <a href="<?= url('dashboard/agents/add.php')?>" class="btn btn-primary float-end">Add Agent</a>

            </h5>
           </div>
          <div class="card-body">
           

            <!-- Table with stripped rows -->
            <table class="table datatable">
              <thead>
                <tr>
                  <th>#</th>
                  <th>name</th>
                  <th>email</th>
                  <th>title</th>
                  <th>address</th>
                  <th>Social-links</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if(mysqli_num_rows($agents) > 0 ): ?>
                  <?php foreach ($agents as $index => $value) :?>
                <tr>
                  <td><?= $index +1 ?></td>
                  <td><?= $value['name']?></td>
                  <td><?= $value['email']?></td>
                  <td><?= $value['title']?></td>
                  <td><?= $value['address']?></td>
                  <td>
                    <?php if($value['Facebook URL']):?>
                    <a href="<?=$value['Facebook URL']?>"><i class="bi bi-facebook"></i></a>
                    <?php endif;?>
                    <?php if($value['Twitter URL']):?>
                      <a href="<?=$value['Twitter URL']?>"><i class="bi bi-twitter-x"></i></a>
                    <?php endif;?>
                    <?php if($value['LinkedIn URL']):?>
                    <a href="<?=$value['LinkedIn URL']?>"><i class="bi bi-linkedin"></i></a>
                    <?php endif;?>

                    
                  </td>
                  <td>
                    <a href="edit.php?edit=<?=$value['id']?>" class="btn btn-warning">Edit</a>
                    <a href="?delete=<?=$value['id']?>" class="btn btn-danger">Delete</a>
                  </td>
                </tr>
                <?php endforeach;?>
                <?php else :?>
                  <tr>
                    <td colspan="7">
                      <div class="alert alert-info text-center"> No Result Found</div>
                    </td>
                  </tr>
                <?php endif;?>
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