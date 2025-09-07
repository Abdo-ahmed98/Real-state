<?php
 require_once $_SERVER['DOCUMENT_ROOT']."/REAL_STATE/agents/EstateAgency/core/fun.php";
 
?>
<header id="header" class="header d-flex align-items-center fixed-top">
  <div
    class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">
    <a href="<?= url()?>" class="logo d-flex align-items-center">
      <h1 class="sitename">Saada <span> State</span></h1>
    </a>

    <nav id="navmenu" class="navmenu">
      <ul>
        <li><a href="<?= url('index.php')?>" class="active">Home</a></li>
        <li><a href="<?=url('about.php') ?>">About</a></li>
        <li><a href="<?= url('services.php')?>">Services</a></li>
        <li><a href="<?= url('properties.php')?>">Properties</a></li>
        <li><a href="<?= url('agents.php')?>">Agents</a></li>
        <li><a href="<?= url('contact.php')?>">Contact</a></li>
      </ul>
      <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>
  </div>
</header>