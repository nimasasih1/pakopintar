<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Tivo is a HTML landing page template built with Bootstrap to help you crate engaging presentations for SaaS apps and convert visitors into users.">
    <meta name="author" content="Inovatik">

    <!-- OG Meta Tags to improve the way the post looks when you share the page on LinkedIn, Facebook, Google+ -->
	<meta property="og:site_name" content="" /> <!-- website name -->
	<meta property="og:site" content="" /> <!-- website link -->
	<meta property="og:title" content=""/> <!-- title shown in the actual shared post -->
	<meta property="og:description" content="" /> <!-- description shown in the actual shared post -->
	<meta property="og:image" content="" /> <!-- image link, make sure it's jpg -->
	<meta property="og:url" content="" /> <!-- where do you want your post to link to -->
	<meta property="og:type" content="article" />

    <!-- Website Title -->
    <title>PAKO PINTAR</title>
    
    <!-- Styles -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,400i,700&display=swap&subset=latin-ext" rel="stylesheet">
    <link href="<?= base_url() ?>assets/css/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/@fortawesome/fontawesome-free/css/all.min.css" type="text/css">
    <link href="<?= base_url() ?>assets/css/swiper.css" rel="stylesheet">
	<link href="<?= base_url() ?>assets/css/magnific-popup.css" rel="stylesheet">
	<link href="<?= base_url() ?>assets/css/landing_page.css" rel="stylesheet">
	
	<!-- Favicon  -->
     <link rel="icon" href="<?php echo base_url(); ?>assets/img/brand/logo.png" type="image/png">
     <style type="text/css">
         #btn-login {
            padding: 1.3rem 2rem 1.3rem 2rem;
         }
         @media (min-width: 992px) {
            .navbar-custom {
                padding: 0.5rem 1.5rem 0.5rem 2rem;
            }
        }
     </style>
</head>
<body data-spy="scroll" data-target=".fixed-top">
    
    <!-- Preloader -->
<!-- 	<div class="spinner-wrapper">
        <div class="spinner">
            <div class="bounce1"></div>
            <div class="bounce2"></div>
            <div class="bounce3"></div>
        </div>
    </div> -->
    <!-- end of preloader -->
    

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top" style="background-color: #1269db;">
        <div class="container">

            <!-- Text Logo - Use this if you don't have a graphic logo -->
            <!-- <a class="navbar-brand logo-text page-scroll" href="index.html">Tivo</a> -->

            <!-- Image Logo -->
            <a href="http://192.168.10.49/pakopintar2/" class="logo d-flex align-items-center">
                <img src="http://192.168.10.49/pakopintar2/assets/img/logo_only2.png" alt="navbar brand" class="navbar-brand" style="height: 35px;margin-right: 5px;">
                <span style="color: #fff;font-weight: bolder">PAKO PINTAR</span>
            </a>
            
            <!-- Mobile Menu Toggle Button -->
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExampleDefault" aria-controls="navbarsExampleDefault" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-awesome fas fa-bars"></span>
                <span class="navbar-toggler-awesome fas fa-times"></span>
            </button>
            <!-- end of mobile menu toggle button -->

            <div class="collapse navbar-collapse" id="navbarsExampleDefault">
                <ul class="navbar-nav ml-auto">
                   
                    <!-- end of dropdown menu -->

                   
                </ul>
                <span class="nav-item">
                    <a class="btn-outline-sm" id="btn-login" href="<?= base_url() ?>auth">LOG IN</a>
                </span>
            </div>
        </div> <!-- end of container -->
    </nav> <!-- end of navbar -->
    <!-- end of navigation -->





   
    <style>
        .img-box {
            height: 300px;
            background-color: #000;
            background-size: cover;
            background-repeat: no-repeat;
            border-radius: 5px;
        }

        .cnt-box-desc {
            height: 200px;
            /*background: #0ac;*/
            overflow: hidden;
        }
    </style>
    
    <div class="basic-1" style="background: rgb(243,247,253);background: linear-gradient(180deg, rgba(243,247,253,1) 0%, rgba(255,255,255,1) 85%, rgba(255,255,255,1) 100%)">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center mb-3">
                        <h2 class="h2-heading">PAKO NEWS</h2>
                        <p class="p-heading">Hallo Pako Citizen!
                            Yuk kita lihat info terupdate yang ada di Pako Group. Kita juga bisa belajar apa saja yang ada di After Market lho. Selain itu kita bisa belajar mengenai product yang diproduksi oleh Pako Group.</p>
                    </div> <!-- end of col -->
                </div>
               <div class="row">
                    <div class="col-lg-12">

                        

                        <!-- Tabs Content -->
                        <div class="tab-content" id="argoTabsContent">

                            <!-- Tab -->
                            <div class="tab-pane fade show active" id="tab-1" role="tabpanel" aria-labelledby="tab-1">
                                <div class="row">
                                    <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                                      <ol class="carousel-indicators">
                                        <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                                        <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                                        <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                                      </ol>
                                      <div class="carousel-inner">
                                        <div class="carousel-item active">
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <div class="image-container">
                                                    <img class="" src="<?= base_url();?>/assets/pakonews/1.jpg" alt="First slide" width="100%">
                                                    </div> <!-- end of image-container -->
                                                </div> <!-- end of col -->
                                                <div class="col-lg-4">
                                                    <div class="image-container">
                                                    <img class="" src="<?= base_url();?>/assets/pakonews/2.jpg" alt="First slide" width="100%">
                                                    </div> <!-- end of image-container -->
                                                </div> <!-- end of col --> 
                                                <div class="col-lg-4">
                                                    <div class="image-container">
                                                        <img class="" src="<?= base_url();?>/assets/pakonews/3.jpg" alt="First slide" width="100%">
                                                    </div> <!-- end of image-container -->
                                                </div> <!-- end of col -->
                                            </div>                          
                                        </div>
                                        <div class="carousel-item">
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <div class="image-container">
                                                    <img class="" src="<?= base_url();?>/assets/pakonews/4.jpg" alt="First slide" width="100%">
                                                    </div> <!-- end of image-container -->
                                                </div> <!-- end of col -->
                                                <div class="col-lg-4">
                                                    <div class="image-container">
                                                    <img class="" src="<?= base_url();?>/assets/pakonews/5.jpg" alt="First slide" width="100%">
                                                    </div> <!-- end of image-container -->
                                                </div> <!-- end of col --> 
                                                <div class="col-lg-4">
                                                    <div class="image-container">
                                                    <img class="" src="<?= base_url();?>/assets/pakonews/6.jpg" alt="First slide" width="100%">
                                                    </div> <!-- end of image-container -->
                                                </div> <!-- end of col -->
                                            </div>     
                                        </div>
                                        <div class="carousel-item">
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <div class="image-container">
                                                    <img class="" src="<?= base_url();?>/assets/pakonews/8.jpg" alt="First slide" width="100%">
                                                    </div> <!-- end of image-container -->
                                                </div> <!-- end of col -->
                                                <div class="col-lg-4">
                                                    <div class="image-container">
                                                    <img class="" src="<?= base_url();?>/assets/pakonews/9.jpg" alt="First slide" width="100%">
                                                    </div> <!-- end of image-container -->
                                                </div> <!-- end of col --> 
                                                <div class="col-lg-4">
                                                    <div class="image-container">
                                                    <img class="" src="<?= base_url();?>/assets/pakonews/10.jpg" alt="First slide" width="100%">
                                                    </div> <!-- end of image-container -->
                                                </div> <!-- end of col -->
                                            </div>     
                                        </div>
                                      </div>
                                      <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="sr-only">Previous</span>
                                      </a>
                                      <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="sr-only">Next</span>
                                      </a>
                                    </div>                                 
                                </div> <!-- end of row -->
                            </div> <!-- end of tab-pane -->
                            <!-- end of tab -->

                            <!-- Tab -->
                            
                            
                        </div> <!-- end of tab content -->
                        <!-- end of tabs content -->

                    </div> <!-- end of col -->
                </div> <!-- end of row -->
            </div> <!-- end of container -->
        </div> 

  



    <!-- Footer -->
    <svg class="footer-frame" data-name="Layer 2" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" viewBox="0 0 1920 79"><defs><style>.cls-2{fill:#1269DB;}</style></defs><title>footer-frame</title><path class="cls-2" d="M0,72.427C143,12.138,255.5,4.577,328.644,7.943c147.721,6.8,183.881,60.242,320.83,53.737,143-6.793,167.826-68.128,293-60.9,109.095,6.3,115.68,54.364,225.251,57.319,113.58,3.064,138.8-47.711,251.189-41.8,104.012,5.474,109.713,50.4,197.369,46.572,89.549-3.91,124.375-52.563,227.622-50.155A338.646,338.646,0,0,1,1920,23.467V79.75H0V72.427Z" transform="translate(0 -0.188)"/></svg>
    <div class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6 offset-md-3">
                    <div class="footer-col first text-center">
                        <h4>Tentang PAKO Pintar</h4>
                        <p class="p-small">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                        tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam</p>
                    </div>
                </div> <!-- end of col -->
                
            </div> <!-- end of row -->
        </div> <!-- end of container -->
    </div> <!-- end of footer -->  
    <!-- end of footer -->


    <!-- Copyright -->
    <div class="copyright">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <p class="p-small">Crafted with <i class="fas fa-heart" style="color: red"></i> by <a href="#"><b>IT</b> & <b>HR</b> Team</a></p>
                </div> <!-- end of col -->
            </div> <!-- enf of row -->
        </div> <!-- end of container -->
    </div> <!-- end of copyright --> 
    <!-- end of copyright -->
    
    	
    <!-- Scripts -->
    <script src="<?php echo base_url();?>assets/vendor/jquery/dist/jquery.min.js"></script> <!-- jQuery for Bootstrap's JavaScript plugins -->
    <script src="<?php echo base_url();?>assets/js/popper.min.js"></script> <!-- Popper tooltip library for Bootstrap -->
    <script src="<?php echo base_url();?>assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script> <!-- Bootstrap framework -->
    <script src="<?php echo base_url();?>assets/js/jquery.easing.min.js"></script> <!-- jQuery Easing for smooth scrolling between anchors -->
    <script src="<?php echo base_url();?>assets/js/swiper.min.js"></script> <!-- Swiper for image and text sliders -->
    <script src="<?php echo base_url();?>assets/js/jquery.magnific-popup.js"></script> <!-- Magnific Popup for lightboxes -->
    <script src="<?php echo base_url();?>assets/js/scripts_landing_page.js"></script> <!-- Custom scripts -->
    <script type="text/javascript">
        $('.carousel').carousel({
          interval: 10000
        })        
    </script>
</body>
</html>