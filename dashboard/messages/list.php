<?php
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/core/config.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/head.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/navbar.php";
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/dashboard/shared/sidebar.php";
 auth();
 if(isset($_GET['delete'])){
  $id=$_GET['delete'];
  $query_d="DELETE FROM `message` WHERE id=$id";
  $delete=mysqli_query($con , $query_d);
  if($delete){
    direct('dashboard/messages/list.php');
  }
  
  
 }
 $query="SELECT * FROM `message`";
 $select=mysqli_query($con , $query);
 ?>
<main id="main" class="main">
  <div class="pagetitle">
    <h1>Messages</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
        <li class="breadcrumb-item">Messages</li>
      </ol>
    </nav>
  </div>
  <!-- End Page Title -->

  <section class="section">
    <div class="row">
      <div class="col-lg-12">
        <div class="card"> 
          <div class="card-body">
             <div class="car-header">
            <h5 class="card-title">All Messages
              <a class="float-end btn btn-primary" href="<?= url('contact.php') ?>">Add Message</a>
            </h5>
             </div>

            <!-- Table with stripped rows -->
            <table class="table datatable">
              <thead>
                <tr>
                  <th>#</th>
                  <th>name</th>
                  <th>email</th>
                  <th>phone</th>
                  <th>Message</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if(mysqli_fetch_assoc($select)) :?>
                  <?php foreach ($select as $key => $value) :?>
                <tr>
                  <td><?= $key +1 ?></td>
                  <td><?= $value['name'] ?></td>
                  <td><?= $value['email'] ?></td>
                  <td><?= $value['phone'] ?></td>
                  <td><?= $value['message'] ?></td>
                  <td>
                    <a href="?delete=<?= $value['id'] ?>" class="btn btn-danger">Delete</a>
                  </td>
                </tr>
                   <?php endforeach;?>
                   <?php else: ?>
                    <tr>
                      <td class="text-center" colspan="12">NO RESULTS FOUND</td>
                    </tr>

              </tbody>
              <?php endif;?>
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