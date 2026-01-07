<!DOCTYPE html>
<?php 
require_once "db/conexao.php";
$ENV = parse_ini_file('.env', true);
session_start();

if(isset($_SESSION['cod_id'])){
// DADOS GERAIS DO CLIENTE INDIVIDUAL
$queryu = "SELECT * FROM usuarios WHERE id = '".$_SESSION['cod_id']."'";
$queryu = mysqli_query($mysqli, $queryu);
//$count_user = mysqli_num_rows($queryu);
$usuario = mysqli_fetch_array($queryu);

// DADOS DA CATEGORIA DO USUARIO
$queryca = mysqli_query($mysqli, "SELECT * FROM categoria WHERE id = '".$usuario['idc']."'");
$categoria = mysqli_fetch_array($queryca);
}
?>
<html lang="pt-br" class="light-style layout-navbar-fixed layout-wide " dir="ltr" data-theme="theme-default" data-assets-path="assets/" data-template="front-pages">

  
<!-- Mirrored from demos.themeselection.com/sneat-bootstrap-html-admin-template/html/front-pages/ by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 09 Jan 2024 02:34:15 GMT -->
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title><?php echo $ENV['WEBSITE_NAME']; ?></title>
    
    <meta name="description" content="<?php echo $ENV['DESCRIPTION']; ?>" />
    <meta name="keywords" content="<?php echo $ENV['KEYWORDS']; ?>">
    <!-- Canonical SEO -->
    <link rel="canonical" href="<?php echo $ENV['WEBSITE']; ?>">
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/img/favicon/favicon.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&amp;display=swap" rel="stylesheet">

    
    <link rel="stylesheet" href="assets/vendor/fonts/boxicons.css" />
    

    <!-- Core CSS -->
    <link rel="stylesheet" href="assets/vendor/css/rtl/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="assets/vendor/css/rtl/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="assets/css/demo.css" />
    <link rel="stylesheet" href="assets/vendor/css/pages/front-page.css" />
    <!-- Vendors CSS -->
    
    <link rel="stylesheet" href="assets/vendor/libs/nouislider/nouislider.css" />
<link rel="stylesheet" href="assets/vendor/libs/swiper/swiper.css" />

    <!-- Page CSS -->
    
<link rel="stylesheet" href="assets/vendor/css/pages/front-page-landing.css" />

    <!-- Helpers -->
    <script src="assets/vendor/js/helpers.js"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
    <script src="assets/vendor/js/template-customizer.js"></script>
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="assets/js/front-config.js"></script>
    
</head>

<body>

<script src="assets/vendor/js/dropdown-hover.js"></script>
<script src="assets/vendor/js/mega-dropdown.js"></script>

<!-- Navbar: Start -->
<nav class="layout-navbar shadow-none py-0">
  <div class="container">
    <div class="navbar navbar-expand-lg landing-navbar px-3 px-md-4 ">
      <!-- Menu logo wrapper: Start -->
      <div class="navbar-brand app-brand demo d-flex py-0 me-4">
        <!-- Mobile menu toggle: Start-->
        <button class="navbar-toggler border-0 px-0 me-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <i class="tf-icons bx bx-menu bx-sm align-middle"></i>
        </button>
        <!-- Mobile menu toggle: End-->
        <a href="/" class="app-brand-link">
          <span class="app-brand-logo demo">
        <img src="assets/img/logo.png" width="150">
       </span>
        </a>
      </div>
      <!-- Menu logo wrapper: End -->
      <!-- Menu wrapper: Start -->
      <div class="collapse navbar-collapse landing-nav-menu" id="navbarSupportedContent">
        <button class="navbar-toggler border-0 text-heading position-absolute end-0 top-0 scaleX-n1-rtl" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <i class="tf-icons bx bx-x bx-sm"></i>
        </button>
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link fw-medium" aria-current="page" href="./#landingHero">Início</a>
          </li>
          <li class="nav-item">
            <a class="nav-link fw-medium" href="./#landingFeatures">Informações</a>
          </li>
          <li class="nav-item">
            <a class="nav-link fw-medium" href="#">Planos</a>
          </li>
          <li class="nav-item">
            <a class="nav-link fw-medium" href="./#landingFAQ">FAQ</a>
          </li>
          <li class="nav-item">
            <a class="nav-link fw-medium" href="./#landingContact">Contato</a>
          </li>
          <li class="nav-item mega-dropdown
">
            
          </li>
        </ul>
      </div>
      <div class="landing-menu-overlay d-lg-none"></div>
      <!-- Menu wrapper: End -->
      <!-- Toolbar: Start -->
      <ul class="navbar-nav flex-row align-items-center ms-auto">
       
        

        <!-- navbar button: Start -->
        <?php if(isset($_SESSION['cod_id'])){?>
        <li>
          <a href="admin/" class="btn btn-primary"><span class="tf-icons bx bx-user me-md-1"></span><span class="d-none d-md-block">Admin</span></a>
        </li>
        <?php }else{ ?>
        <a href="index" class="btn btn-primary"><span class="tf-icons bx bx-user me-md-1"></span><span class="d-none d-md-block">Login/Register</span></a>
        <?php } ?>
        <!-- navbar button: End -->
      </ul>
      <!-- Toolbar: End -->
    </div>
  </div>
</nav>
<!-- Navbar: End -->


<!-- Sections:Start -->


<div data-bs-spy="scroll" class="scrollspy-example">
  
  <!-- Real customers reviews: Start -->
  <section style="display:none" id="landingReviews" class="section-py bg-body landing-reviews pb-0">
    <div class="container">
      <div class="row align-items-center gx-0 gy-4 g-lg-5">
        <div class="col-md-6 col-lg-5 col-xl-3">
          <div class="mb-3 pb-1">
            <span class="badge bg-label-primary">Real Customers Reviews</span>
          </div>
          <h3 class="mb-1"><span class="section-title">What people say</span></h3>
          <p class="mb-3 mb-md-5">
            See what our customers have to<br class="d-none d-xl-block" />
            say about their experience.
          </p>
          <div class="landing-reviews-btns d-flex align-items-center gap-3">
            <button id="reviews-previous-btn" class="btn btn-label-primary reviews-btn" type="button">
              <i class="bx bx-chevron-left bx-sm"></i>
            </button>
            <button id="reviews-next-btn" class="btn btn-label-primary reviews-btn" type="button">
              <i class="bx bx-chevron-right bx-sm"></i>
            </button>
          </div>
        </div>
        <div class="col-md-6 col-lg-7 col-xl-9">
          <div class="swiper-reviews-carousel overflow-hidden mb-5 pb-md-2 pb-md-3">
            <div class="swiper" id="swiper-reviews">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <div class="card h-100">
                    <div class="card-body text-body d-flex flex-column justify-content-between h-100">
                      <div class="mb-3">
                        <img src="assets/img/front-pages/branding/logo-1.png" alt="client logo" class="client-logo img-fluid" />
                      </div>
                      <p>
                        “Vuexy is hands down the most useful front end Bootstrap theme I've ever used. I can't wait
                        to use it again for my next project.”
                      </p>
                      <div class="text-warning mb-3">
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bxs-star bx-sm"></i>
                      </div>
                      <div class="d-flex align-items-center">
                        <div class="avatar me-2 avatar-sm">
                          <img src="assets/img/avatars/1.png" alt="Avatar" class="rounded-circle" />
                        </div>
                        <div>
                          <h6 class="mb-0">Cecilia Payne</h6>
                          <p class="small text-muted mb-0">CEO of Airbnb</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="swiper-slide">
                  <div class="card h-100">
                    <div class="card-body text-body d-flex flex-column justify-content-between h-100">
                      <div class="mb-3">
                        <img src="assets/img/front-pages/branding/logo-2.png" alt="client logo" class="client-logo img-fluid" />
                      </div>
                      <p>
                        “I've never used a theme as versatile and flexible as Vuexy. It's my go to for building
                        dashboard sites on almost any project.”
                      </p>
                      <div class="text-warning mb-3">
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bxs-star bx-sm"></i>
                      </div>
                      <div class="d-flex align-items-center">
                        <div class="avatar me-2 avatar-sm">
                          <img src="assets/img/avatars/2.png" alt="Avatar" class="rounded-circle" />
                        </div>
                        <div>
                          <h6 class="mb-0">Eugenia Moore</h6>
                          <p class="small text-muted mb-0">Founder of Hubspot</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="swiper-slide">
                  <div class="card h-100">
                    <div class="card-body text-body d-flex flex-column justify-content-between h-100">
                      <div class="mb-3">
                        <img src="assets/img/front-pages/branding/logo-3.png" alt="client logo" class="client-logo img-fluid" />
                      </div>
                      <p>
                        This template is really clean & well documented. The docs are really easy to understand and
                        it's always easy to find a screenshot from their website.
                      </p>
                      <div class="text-warning mb-3">
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bxs-star bx-sm"></i>
                      </div>
                      <div class="d-flex align-items-center">
                        <div class="avatar me-2 avatar-sm">
                          <img src="assets/img/avatars/3.png" alt="Avatar" class="rounded-circle" />
                        </div>
                        <div>
                          <h6 class="mb-0">Curtis Fletcher</h6>
                          <p class="small text-muted mb-0">Design Lead at Dribbble</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="swiper-slide">
                  <div class="card h-100">
                    <div class="card-body text-body d-flex flex-column justify-content-between h-100">
                      <div class="mb-3">
                        <img src="assets/img/front-pages/branding/logo-4.png" alt="client logo" class="client-logo img-fluid" />
                      </div>
                      <p>
                        All the requirements for developers have been taken into consideration, so I’m able to build
                        any interface I want.
                      </p>
                      <div class="text-warning mb-3">
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bx-star bx-sm"></i>
                      </div>
                      <div class="d-flex align-items-center">
                        <div class="avatar me-2 avatar-sm">
                          <img src="assets/img/avatars/4.png" alt="Avatar" class="rounded-circle" />
                        </div>
                        <div>
                          <h6 class="mb-0">Sara Smith</h6>
                          <p class="small text-muted mb-0">Founder of Continental</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="swiper-slide">
                  <div class="card h-100">
                    <div class="card-body text-body d-flex flex-column justify-content-between h-100">
                      <div class="mb-3">
                        <img src="assets/img/front-pages/branding/logo-5.png" alt="client logo" class="client-logo img-fluid" />
                      </div>
                      <p>
                        “I've never used a theme as versatile and flexible as Vuexy. It's my go to for building
                        dashboard sites on almost any project.”
                      </p>
                      <div class="text-warning mb-3">
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bxs-star bx-sm"></i>
                      </div>
                      <div class="d-flex align-items-center">
                        <div class="avatar me-2 avatar-sm">
                          <img src="assets/img/avatars/5.png" alt="Avatar" class="rounded-circle" />
                        </div>
                        <div>
                          <h6 class="mb-0">Eugenia Moore</h6>
                          <p class="small text-muted mb-0">Founder of Hubspot</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="swiper-slide">
                  <div class="card h-100">
                    <div class="card-body text-body d-flex flex-column justify-content-between h-100">
                      <div class="mb-3">
                        <img src="assets/img/front-pages/branding/logo-6.png" alt="client logo" class="client-logo img-fluid" />
                      </div>
                      <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Veniam nemo mollitia, ad eum
                        officia numquam nostrum repellendus consequuntur!
                      </p>
                      <div class="text-warning mb-3">
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bxs-star bx-sm"></i>
                        <i class="bx bx-star bx-sm"></i>
                      </div>
                      <div class="d-flex align-items-center">
                        <div class="avatar me-2 avatar-sm">
                          <img src="assets/img/avatars/1.png" alt="Avatar" class="rounded-circle" />
                        </div>
                        <div>
                          <h6 class="mb-0">Sara Smith</h6>
                          <p class="small text-muted mb-0">Founder of Continental</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-button-next"></div>
              <div class="swiper-button-prev"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- What people say slider: End -->
    <hr class="m-0" />
    <!-- Logo slider: Start -->
    <div class="container">
      <div class="swiper-logo-carousel py-4 my-lg-2">
        <div class="swiper" id="swiper-clients-logos">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <img src="assets/img/front-pages/branding/logo_1-light.png" alt="client logo" class="client-logo" data-app-light-img="front-pages/branding/logo_1-light.png" data-app-dark-img="front-pages/branding/logo_1-dark.html" />
            </div>
            <div class="swiper-slide">
              <img src="assets/img/front-pages/branding/logo_2-light.png" alt="client logo" class="client-logo" data-app-light-img="front-pages/branding/logo_2-light.png" data-app-dark-img="front-pages/branding/logo_2-dark.html" />
            </div>
            <div class="swiper-slide">
              <img src="assets/img/front-pages/branding/logo_3-light.png" alt="client logo" class="client-logo" data-app-light-img="front-pages/branding/logo_3-light.png" data-app-dark-img="front-pages/branding/logo_3-dark.html" />
            </div>
            <div class="swiper-slide">
              <img src="assets/img/front-pages/branding/logo_4-light.png" alt="client logo" class="client-logo" data-app-light-img="front-pages/branding/logo_4-light.png" data-app-dark-img="front-pages/branding/logo_4-dark.html" />
            </div>
            <div class="swiper-slide">
              <img src="assets/img/front-pages/branding/logo_5-light.png" alt="client logo" class="client-logo" data-app-light-img="front-pages/branding/logo_5-light.png" data-app-dark-img="front-pages/branding/logo_5-dark.html" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  
  <!-- Pricing plans: Start -->
  <section id="landingPricing" class="section-py bg-body landing-pricing">
    <div class="container">
      <div class="text-center mb-3 pb-1">
        <span class="badge bg-label-primary">Nossos Planos</span>
      </div>
      <h3 class="text-center mb-1"><span class="section-title">Planos de preços personalizados projetados para você</span></h3>
      <p class="text-center mb-4 pb-3">
      Todos os planos incluem ferramentas e recursos avançados para cobrar seus clientes ou impulsionar seu produto.<br>
      Escolha o melhor plano para atender às suas necessidades.
      </p>
      <div class="text-center mb-5">
        <div class="position-relative d-inline-block pt-3 pt-md-0">
          <label class="switch switch-primary me-0">
            <span class="switch-label">Por Mês</span>
            <input type="checkbox" onclick="switchAnual()" id="switch" class="switch-input price-duration-toggler" />
            <span class="switch-toggle-slider">
              <span class="switch-on"></span>
              <span class="switch-off"></span>
            </span>
            <span class="switch-label">Por Ano</span>
          </label>
          <div class="pricing-plans-item position-absolute d-flex">
            <img src="assets/img/front-pages/icons/pricing-plans-arrow.png" alt="pricing plans arrow" class="scaleX-n1-rtl" />
            <span class="fw-semibold mt-2 ms-1"> 20% OFF</span>
          </div>
        </div>
      </div>
      <div class="row gy-4 pt-lg-3">

        <?php
          $i = 0;
          $clientes	= mysqli_query($mysqli, "SELECT * FROM categoria WHERE idu = '1' AND clientes > '100' ORDER BY valor ASC LIMIT 3");
          while ($dadosclientes = mysqli_fetch_array($clientes)) {
          $i++;
        ?>
        <!-- Basic Plan: Start -->
        <div class="col-xl-4 col-lg-6">
        <?php 
          if($dadosclientes['nome'] == 'Enterprise'){
            echo '<div class="card border border-primary shadow-lg">';
          }else{
            echo '<div class="card">';
          }
        ?>
            <div class="card-header">
              <div class="text-center">
                <?php 
                if($dadosclientes['nome'] == 'Pro'){
                  echo '<img src="assets/img/front-pages/icons/paper-airplane.png" alt="paper airplane icon" class="mb-4 pb-2 scaleX-n1-rtl" />';
                }elseif($dadosclientes['nome'] == 'Enterprise'){
                  echo '<img src="assets/img/front-pages/icons/plane.png" alt="paper airplane icon" class="mb-4 pb-2 scaleX-n1-rtl" />';
                }elseif($dadosclientes['nome'] == 'Extreme'){
                  echo '<img src="assets/img/front-pages/icons/shuttle-rocket.png" alt="paper airplane icon" class="mb-4 pb-2 scaleX-n1-rtl" />';
                }
                ?>
                <h4 class="mb-1"><?php echo $dadosclientes['nome']; ?></h4>
                <div class="d-flex align-items-center justify-content-center">
                  <span class="price-monthly h1 text-primary fw-bold mb-0">R$<?php echo number_format($dadosclientes['valor'], 2,",",".");?></span>
                  <span class="price-yearly h1 text-primary fw-bold mb-0 d-none">R$<?php echo number_format($dadosclientes['valor'] * 10 / 12, 2,",",".");?></span>
                  <sub class="h6 text-muted mb-0 ms-1">/mês</sub>
                </div>
                <div class="position-relative pt-2">
                  <div style="display:block" class="price-yearly text-muted price-yearly-toggle d-none">R$<?php echo number_format($dadosclientes['valor'] * 10, 2,",",".");?> / ano</div>
                </div>
              </div>
            </div>
            <div class="card-body">
              <ul class="list-unstyled">
              <?php 
                
                  echo '<li>
                  <h5>
                    <span class="badge badge-center rounded-pill bg-label-primary p-0 me-2"><i class="bx bx-check bx-xs"></i></span>
                    Notificações ilimitadas
                  </h5>
                </li>
                <li>
                  <h5>
                    <span class="badge badge-center rounded-pill bg-label-primary p-0 me-2"><i class="bx bx-check bx-xs"></i></span>
                    '.$dadosclientes['clientes'].' Clientes
                  </h5>
                </li>';
                  if($dadosclientes['conexoes'] > 0){
                    echo '<li>
                  <h5>
                    <span class="badge badge-center rounded-pill bg-label-primary p-0 me-2"><i class="bx bx-check bx-xs"></i></span>
                    Whatsapp Próprio
                  </h5>
                </li>
                <li>';
                  }else{
                echo '<li>
                  <h5>
                    <span class="badge badge-center rounded-pill bg-label-danger p-0 me-2"><i class="bx bx-x bx-xs"></i></span>
                    Whatsapp Próprio
                  </h5>
                </li>
                <li>';
                }
                if($dadosclientes['campanhas'] > 0){
                 echo '<h5>
                    <span class="badge badge-center rounded-pill bg-label-primary p-0 me-2"><i class="bx bx-check bx-xs"></i></span>
                    Whatsapp Marketing
                  </h5>
                </li>';
                }else{
                  echo '<h5>
                    <span class="badge badge-center rounded-pill bg-label-danger p-0 me-2"><i class="bx bx-x bx-xs"></i></span>
                    Whatsapp Marketing
                  </h5>
                </li>';
                }
                if($dadosclientes['chatbot'] > 0){
                echo '<li>
                  <h5>
                    <span class="badge badge-center rounded-pill bg-label-primary p-0 me-2"><i class="bx bx-check bx-xs"></i></span>
                    Autoresponder
                  </h5>
                </li>';
                }else{
                  echo '<li>
                  <h5>
                    <span class="badge badge-center rounded-pill bg-label-danger p-0 me-2"><i class="bx bx-x bx-xs"></i></span>
                    Autoresponder
                  </h5>
                </li>';
                }
                if($dadosclientes['nome'] == 'Pro'){
                echo '<li>
                  <h5>
                    <span class="badge badge-center rounded-pill bg-label-primary p-0 me-2"><i class="bx bx-check bx-xs"></i></span>
                    Suporte Básico
                  </h5>
                </li>';
                }else{
                  
                echo '<li>
                  <h5>
                    <span class="badge badge-center rounded-pill bg-label-primary p-0 me-2"><i class="bx bx-check bx-xs"></i></span>
                    Suporte Premium
                  </h5>
                </li>';
                }
                ?>
                
              </ul>
              <div class="d-grid mt-4 pt-3">
                <?php 
                if($dadosclientes['id'] != $categoria['id']){
                    /*if($dadosclientes['nome'] == 'Pro'){
                  echo '<button type="button" disabled class="btn btn-label-primary">Assinar</button>';
                }else{*/
                ?>
                <form method="post" action="admin/fatura">
                <input type="hidden" name="plano" value="<?php echo $dadosclientes['id']; ?>">
                <input type="hidden" name="nome" value="<?php echo $dadosclientes['nome']; ?>">
                <input type="hidden" name="valor" value="<?php echo $dadosclientes['valor']; ?>">
                <input type="hidden" name="clientes" value="<?php echo $dadosclientes['clientes']; ?>">
                <input type="hidden" name="conexao" value="SIM">
                <div id="anual<?php echo $i; ?>"></div>
                <button type="submit" href="index" class="btn btn-label-primary w-100">Upgrade</button>
                </form>
                <?php 
                //}
                }elseif($dadosclientes['id'] == $categoria['id']){
                    
                ?>
                <button type="button" disabled class="btn btn-label-primary">Plano atual</button>
                <?php 
                }
            
                ?>
              </div>
            </div>
          </div>
        </div>
        <!-- Basic Plan: End -->
        <?php
          }
        ?>
        

      </div>
    </div>
  </section>
  
  <!-- Contact Us: End -->
</div>

<!-- / Sections:End -->



<!-- Footer: Start -->
<footer class="landing-footer bg-body footer-text">
  <div class="footer-top">
    <div class="container">
      <div class="row gx-0 gy-4 g-md-5">
        <div class="col-lg-5">
            <span class="app-brand-logo demo">
            <img src="assets/img/logo.png" width="150">
            </span>
          <p class="footer-text footer-logo-description mb-4">
          Soluções Integradas para Cobrança Recorrente e Gestão Financeira
          </p>
          <!--form class="footer-form">
            <label for="footer-email" class="small">Subscribe to newsletter</label>
            <div class="d-flex mt-1">
              <input type="email" class="form-control rounded-0 rounded-start-bottom rounded-start-top" id="footer-email" placeholder="Your email" />
              <button type="submit" class="btn btn-primary shadow-none rounded-0 rounded-end-bottom rounded-end-top">
                Subscribe
              </button>
            </div>
          </form-->
        </div>
        <!--div class="col-lg-2 col-md-4 col-sm-6">
          <h6 class="footer-title mb-4">Demos</h6>
          <ul class="list-unstyled">
            <li class="mb-3">
              <a href="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/html/vertical-menu-template/" target="_blank" class="footer-link">Vertical Layout</a>
            </li>
            <li class="mb-3">
              <a href="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/html/horizontal-menu-template/" target="_blank" class="footer-link">Horizontal Layout</a>
            </li>
            <li class="mb-3">
              <a href="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/html/vertical-menu-template-bordered/" target="_blank" class="footer-link">Bordered Layout</a>
            </li>
            <li class="mb-3">
              <a href="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/html/vertical-menu-template-semi-dark/" target="_blank" class="footer-link">Semi Dark Layout</a>
            </li>
            <li class="mb-3">
              <a href="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/html/vertical-menu-template-dark/" target="_blank" class="footer-link">Dark Layout</a>
            </li>
          </ul>
        </div>
        <div class="col-lg-2 col-md-4 col-sm-6">
          <h6 class="footer-title mb-4">Pages</h6>
          <ul class="list-unstyled">
            <li class="mb-3">
              <a href="pricing-page.html" class="footer-link">Pricing</a>
            </li>
            <li class="mb-3">
              <a href="payment-page.html" class="footer-link">Payment<span class="badge rounded bg-primary ms-2 px-2">New</span></a>
            </li>
            <li class="mb-3">
              <a href="checkout-page.html" class="footer-link">Checkout</a>
            </li>
            <li class="mb-3">
              <a href="help-center-landing.html" class="footer-link">Help Center</a>
            </li>
            <li class="mb-3">
              <a href="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/html/vertical-menu-template/auth-login-cover.html" target="_blank" class="footer-link">Login/Register</a>
            </li>
          </ul>
        </div>
        <div class="col-lg-3 col-md-4">
          <h6 class="footer-title mb-4">Download our app</h6>
          <a href="javascript:void(0);" class="d-block footer-link mb-3 pb-2"><img src="assets/img/front-pages/landing-page/apple-icon.png" alt="apple icon" /></a>
          <a href="javascript:void(0);" class="d-block footer-link"><img src="assets/img/front-pages/landing-page/google-play-icon.png" alt="google play icon" /></a>
        </div-->
      </div>
    </div>
  </div>
  <div class="footer-bottom py-3">
    <div class="container d-flex flex-wrap justify-content-between flex-md-row flex-column text-center text-md-start">
      <div class="mb-2 mb-md-0">
        <span class="footer-text">©
          <script>
          document.write(new Date().getFullYear());
          </script>
        </span>
        <a href="#" class="fw-medium text-white footer-link">HostShopBR,</a>
        <span class="footer-text"> Todos os direiros reservador - Gestor Financeiro.</span>
      </div>
      <!--div>
        <a href="https://github.com/themeselection" class="footer-link me-3" target="_blank">
          <img src="assets/img/front-pages/icons/github-light.png" alt="github icon" data-app-light-img="front-pages/icons/github-light.png" data-app-dark-img="front-pages/icons/github-dark.png" />
        </a>
        <a href="https://www.facebook.com/ThemeSelections/" class="footer-link me-3" target="_blank">
          <img src="assets/img/front-pages/icons/facebook-light.png" alt="facebook icon" data-app-light-img="front-pages/icons/facebook-light.png" data-app-dark-img="front-pages/icons/facebook-dark.png" />
        </a>
        <a href="https://twitter.com/Theme_Selection" class="footer-link me-3" target="_blank">
          <img src="assets/img/front-pages/icons/twitter-light.png" alt="twitter icon" data-app-light-img="front-pages/icons/twitter-light.png" data-app-dark-img="front-pages/icons/twitter-dark.png" />
        </a>
        <a href="https://www.instagram.com/themeselection/" class="footer-link" target="_blank">
          <img src="assets/img/front-pages/icons/instagram-light.png" alt="google icon" data-app-light-img="front-pages/icons/instagram-light.png" data-app-dark-img="front-pages/icons/instagram-dark.png" />
        </a>
      </div-->
    </div>
  </div>
</footer>
<!-- Footer: End -->


  
  <div class="buy-now">
    <a href="admin/" class="btn btn-danger btn-buy-now">Assine Agora</a>
  </div>
  

  

  <!-- Core JS -->
  <!-- build:js assets/vendor/js/core.js -->
  <script src="assets/vendor/libs/popper/popper.js"></script>
  <script src="assets/vendor/js/bootstrap.js"></script>
  
  <!-- endbuild -->

  <!-- Vendors JS -->
  <script src="assets/vendor/libs/nouislider/nouislider.js"></script>
<script src="assets/vendor/libs/swiper/swiper.js"></script>

  <!-- Main JS -->
  <script src="assets/js/front-main.js"></script>
  

  <!-- Page JS -->
  <script src="assets/js/front-page-landing.js"></script>
  <script>
    function contatoSent(){
    // Obter os valores dos campos do formulário
    var whatsapp = $("#whatsapp").val();
    var nome = $("#nome").val();
    var msg = $("#msg").val();
    
    var params = { whatsapp: whatsapp, nome: nome, msg: msg };

    if(whatsapp == ''){
      document.getElementById("campo").innerHTML = '<span class="text-danger">Campo whatsapp obrigatório</span>';
      var element = document.getElementById("whatsapp");
      element.classList.add("is-invalid");
      return document.getElementById("whatsapp").focus(); // default:
    }
    if(nome == ''){
      document.getElementById("campo").innerHTML = '<span class="text-danger">Campo nome obrigatório</span>';
      var element = document.getElementById("nome");
      element.classList.add("is-invalid");
      return document.getElementById("nome").focus(); // default:
    }
    if(msg == ''){
      document.getElementById("campo").innerHTML = '<span class="text-danger">Campo mensagem obrigatório</span>';
      var element = document.getElementById("msg");
      element.classList.add("is-invalid");
      return document.getElementById("msg").focus(); // default:
    }
    }
  </script>
  <script>
      var tipo = localStorage.getItem('tipo');
      //localStorage.removeItem(tipo)
      console.log(tipo)
      function switchAnual(){
      var tipo = localStorage.getItem('tipo');
      //localStorage.removeItem(tipo)
      //alert(tipo)
      console.log(tipo)
      if(tipo == 'mensal'){
      localStorage.clear()
      localStorage.setItem("tipo", "anual");
      //alert("anual")
      document.getElementById("anual1").innerHTML = '<input type="hidden" value="mensal" name="mensal">';
      document.getElementById("anual2").innerHTML = '<input type="hidden" value="mensal" name="mensal">';
      document.getElementById("anual3").innerHTML = '<input type="hidden" value="mensal" name="mensal">';
      }else{
      //alert("mensal")
      localStorage.clear()
      localStorage.setItem("tipo", "mensal");
      document.getElementById("anual1").innerHTML = '<input type="hidden" value="anual" name="anual">';
      document.getElementById("anual2").innerHTML = '<input type="hidden" value="anual" name="anual">';
      document.getElementById("anual3").innerHTML = '<input type="hidden" value="anual" name="anual">';
      }
    }
      </script>
      
</body>


<!-- Mirrored from demos.themeselection.com/sneat-bootstrap-html-admin-template/html/front-pages/ by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 09 Jan 2024 02:37:39 GMT -->
</html>

<!-- beautify ignore:end -->

