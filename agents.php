<?php
   require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/core/config.php";
   require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/core/fun.php";
   require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/shared/head.php";
   require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/shared/navbar.php";

    $query="SELECT * FROM `agents`";
   $select= mysqli_query($con ,$query);

?>
<main class="main">
  <!-- Page Title -->
  <div class="page-title" data-aos="fade">
    <div class="heading">
      <div class="container">
        <div class="row d-flex justify-content-center text-center">
          <div class="col-lg-8">
            <h1>Agents</h1>
            <p class="mb-0">
              Odio et unde deleniti. Deserunt numquam exercitationem. Officiis
              quo odio sint voluptas consequatur ut a odio voluptatem. Sit
              dolorum debitis veritatis natus dolores. Quasi ratione sint. Sit
              quaerat ipsum dolorem.
            </p>
          </div>
        </div>
      </div>
    </div>
    <nav class="breadcrumbs">
      <div class="container">
        <ol>
          <li><a href="index.html">Home</a></li>
          <li class="current">Agents</li>
        </ol>
      </div>
    </nav>
  </div>
  <!-- End Page Title -->

  <!-- Agents Section -->



  <section id="agents" class="agents section">
    <div class="container">
      <div class="row gy-5">
         <?php foreach ($select as $key => $agent) :?>
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?=($key+1)*100 ?>">
          <div class="member">
            <div class="pic">
              <img src="<?= url("dashboard/agents/uploads/" . $agent['image']) ?>" class="img-fluid" alt="" />
            </div>
            <div class="member-info">
              <h4><?=$agent['name'] ?></h4>
              <span><?=$agent['title'] ?></span>
              <div class="social">
                <?php if($agent['Twitter URL']) :?>
                  <a href="<?=$agent['Twitter URL'] ?>"><i class="bi bi-twitter-x"></i></a>

                  <?php endif;?>
                <?php if($agent['Facebook URL']) :?>
                  <a href="<?=$agent['Facebook URL'] ?>"><i class="bi bi-facebook"></i></a>

                  <?php endif;?>
                <?php if($agent['LinkedIn URL']) :?>
                  <a href="<?=$agent['LinkedIn URL'] ?>"><i class="bi bi-linkedin"></i></a>

                  <?php endif;?>
                <!-- <a href=""><i class="bi bi-instagram"></i></a> -->
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
       
        <!-- End Team Member -->
<!-- 
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
          <div class="member">
            <div class="pic">
              <img src="assets/img/team/team-2.jpg" class="img-fluid" alt="" />
            </div>
            <div class="member-info">
              <h4>Sarah Jhonson</h4>
              <span>Rent Manager</span>
              <div class="social">
                <a href=""><i class="bi bi-twitter-x"></i></a>
                <a href=""><i class="bi bi-facebook"></i></a>
                <a href=""><i class="bi bi-instagram"></i></a>
                <a href=""><i class="bi bi-linkedin"></i></a>
              </div>
            </div>
          </div>
        </div>
         End Team Member -->

        <!-- <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
          <div class="member">
            <div class="pic">
              <img src="assets/img/team/team-3.jpg" class="img-fluid" alt="" />
            </div>
            <div class="member-info">
              <h4>William Anderson</h4>
              <span>Sale manager<br /></span>
              <div class="social">
                <a href=""><i class="bi bi-twitter-x"></i></a>
                <a href=""><i class="bi bi-facebook"></i></a>
                <a href=""><i class="bi bi-instagram"></i></a>
                <a href=""><i class="bi bi-linkedin"></i></a>
              </div>
            </div>
          </div>
        </div>  -->
        <!-- End Team Member -->
      </div>
    </div>
  </section>
 
  <!-- /Agents Section -->

</main>

<?php 
    require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/shared/footer.php";
    require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/shared/scripts.php";


?>
