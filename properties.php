<?php
   require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/core/config.php";
   require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/core/fun.php";
   require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/shared/head.php";
   require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/shared/navbar.php";
   $query="SELECT * FROM `properties` ORDER BY id DESC";
   $select=mysqli_query($con ,$query);


?>
<main class="main">
  <!-- Page Title -->
  <div class="page-title" data-aos="fade">
    <div class="heading">
      <div class="container">
        <div class="row d-flex justify-content-center text-center">
          <div class="col-lg-8">
            <h1>Properties</h1>
            <p class="mb-0">
              Odio et unde deleniti. Deserunt numquam exercitationem.
              Officiis quo odio sint voluptas consequatur ut a odio
              voluptatem. Sit dolorum debitis veritatis natus dolores. Quasi
              ratione sint. Sit quaerat ipsum dolorem.
            </p>
          </div>
        </div>
      </div>
    </div>
    <nav class="breadcrumbs">
      <div class="container">
        <ol>
          <li><a href="index.html">Home</a></li>
          <li class="current">Properties</li>
        </ol>
      </div>
    </nav>
  </div>
  <!-- End Page Title -->

  <!-- Real Estate Section -->
  <section id="real-estate" class="real-estate section">
    <div class="container">
      <div class="row gy-4">
        <?php foreach ($select as $key => $value) :?>
        <div
          class="col-xl-4 col-md-6"
          data-aos="fade-up"
          data-aos-delay="100">
          <div class="card">
            <img
              src="<?=url("dashboard/properties/pro_uploads/" . $value['image']) ?>"
              alt=""
              class="img-fluid" />
            <div class="card-body">
              <span class="sale-rent"><?=$value['status'] ?> | $ <?=$value['price'] ?></span>
              <h3>
                <a href="property-single.php" class="stretched-link"><?=$value['title'] ?></a>
              </h3>
              <div
                class="card-content d-flex flex-column justify-content-center text-center">
                <div class="row propery-info">
                  <div class="col">Area</div>
                  <div class="col">Beds</div>
                  <div class="col">Baths</div>
                  <!-- <div class="col">Garages</div> -->
                </div>
                <div class="row">
                  <div class="col"><?=$value['area'] ?></div>
                  <div class="col"><?=$value['rooms'] ?></div>
                  <div class="col"><?=$value['baths'] ?></div>
                  <!-- <div class="col">1</div> -->
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
       
      </div>
    </div>
  </section>
  <!-- /Real Estate Section -->
</main>
<?php 
    require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/shared/footer.php";
    require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/shared/scripts.php";


?>
