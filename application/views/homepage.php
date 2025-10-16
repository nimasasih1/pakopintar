<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="Start your development with a Dashboard for Bootstrap 4.">
  <meta name="author" content="Creative Tim">
  <title>PAKO PINTAR</title>
  <link rel="icon" href="<?php echo base_url();?>assets/img/brand/logo.png" type="image/png">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700">
  <link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/nucleo/css/nucleo.css" type="text/css">
  <link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/@fortawesome/fontawesome-free/css/all.min.css" type="text/css">
  <link rel="stylesheet" href="<?php echo base_url();?>assets/css/argon.min.css?v=1.2.0" type="text/css">
  <style type="text/css">
  .top-right {
    position: absolute;
    top: 16px;
    right: 16px;
  }    
  </style>
</head>

<body class="bg-default">
  <nav id="navbar-main" class="navbar navbar-horizontal bg-gradient-info navbar-main navbar-expand-lg navbar-dark fixed-top text-sm shadow-lg p-3 mb-5 ">
    <div class="container">
      <a class="navbar-brand" href="../../pages/dashboards/dashboard.html">
      </a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-collapse" aria-controls="navbar-collapse" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="navbar-collapse navbar-custom-collapse collapse" id="navbar-collapse">
        <div class="navbar-collapse-header">
          <div class="row">
            <div class="col-6 collapse-brand">
              <a href="../../pages/dashboards/dashboard.html">
              </a>
            </div>
            <div class="col-6 collapse-close">
              <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbar-collapse" aria-controls="navbar-collapse" aria-expanded="false" aria-label="Toggle navigation">
                <span></span>
                <span></span>
              </button>
            </div>
          </div>
        </div>
        <ul class="navbar-nav mr-auto">
          <li class="nav-item">
            <a href="#" class="nav-link">
              <span class="nav-link-inner--text">Beranda</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <span class="nav-link-inner--text">Kategori</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <span class="nav-link-inner--text">Kelas Saya</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <span class="nav-link-inner--text">Tentang Pako Pintar</span>
            </a>
          </li> 
          <li class="nav-item">
            <a href="#" class="nav-link">
              <span class="nav-link-inner--text">FAQ</span>
            </a>
          </li>                    
        </ul>
        <hr class="d-lg-none" />
        <ul class="navbar-nav align-items-lg-center ml-lg-auto">
          <li class="nav-item d-none d-lg-block ml-lg-4">
            <a href="<?php echo base_url('auth');?>" class="btn btn-neutral btn-icon">
              <span class="nav-link-inner--text">Masuk</span>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <!-- Main content -->
  <div class="main-content">
    <!-- Header -->
    <div class="header bg-gradient-info py-7 py-lg-8 pt-lg-9">
      <div class="container">
        <div class="header-body text-center mb-0">
          <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-8 px-5">
              <h1 class="text-white">Choose the best training for your skills</h1>
            </div>
          </div>
        </div>
      </div>
      <div class="separator separator-bottom separator-skew zindex-100">
        <svg x="0" y="0" viewBox="0 0 2560 100" preserveAspectRatio="none" version="1.1" xmlns="http://www.w3.org/2000/svg">
          <polygon class="fill-default" points="2560 0 2560 100 0 100"></polygon>
        </svg>
      </div>
    </div>
    <!-- Page content -->
    <div class="container mt-5 pb-5">       
      <div class="row">
        <div class="col-md-3">
          <div class="card">
            <img class="card-img-top" src="<?php echo base_url('assets/img/theme/img-1-1000x600.jpg');?>" alt="Image placeholder">
              <div class="top-right text-white"><button class="btn btn-sm btn-secondary">Technology</button></div>
            <div class="card-body">
              <h5 class="h2 card-title mb-0">Name Classes</h5>
              <small class="text-muted">by Ali Al Mansyur</small>
              <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
              <button class="btn btn-block btn-sm btn-info">Daftar kelas</button>
            </div>
          </div>         
        </div>
        <div class="col-md-3">
          <div class="card">
            <img class="card-img-top" src="<?php echo base_url('assets/img/theme/img-1-1000x600.jpg');?>" alt="Image placeholder">
              <div class="top-right text-white"><button class="btn btn-sm btn-secondary">IOT</button></div>
            <div class="card-body">
              <h5 class="h2 card-title mb-0">Name Classes</h5>
              <small class="text-muted">by Ali Al Mansyur</small>
              <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
              <button class="btn btn-block btn-sm btn-info">Daftar kelas</button>
            </div>
          </div>         
        </div>
        <div class="col-md-3">
          <div class="card">
            <img class="card-img-top" src="<?php echo base_url('assets/img/theme/img-1-1000x600.jpg');?>" alt="Image placeholder">
              <div class="top-right text-white"><button class="btn btn-sm btn-secondary">Production</button></div>
            <div class="card-body">
              <h5 class="h2 card-title mb-0">Name Classes</h5>
              <small class="text-muted">by Ali Al Mansyur</small>
              <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
              <button class="btn btn-block btn-sm btn-info">Daftar kelas</button>
            </div>
          </div>         
        </div>
        <div class="col-md-3">
          <div class="card">
            <img class="card-img-top" src="<?php echo base_url('assets/img/theme/img-1-1000x600.jpg');?>" alt="Image placeholder">
              <div class="top-right text-white"><button class="btn btn-sm btn-secondary">Safety</button></div>
            <div class="card-body">
              <h5 class="h2 card-title mb-0">Name Classes</h5>
              <small class="text-muted">by Ali Al Mansyur</small>
              <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
              <button class="btn btn-block btn-sm btn-info">Daftar kelas</button>
            </div>
          </div>         
        </div>                                                                                         
      </div>          
<!--       <div class="row row-grid justify-content-center">
        <div class="col-lg-12">
          <div class="table-responsive">
            <table class="table table-dark mt-5">
              <thead>
                <tr>
                  <th class="px-0 bg-transparent" scope="col">
                    <span class="text-light font-weight-700">Features</span>
                  </th>
                  <th class="text-center bg-transparent" scope="col">Bravo Pack</th>
                  <th class="text-center bg-transparent" scope="col">Alpha Pack</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="px-0">IMAP/POP Support</td>
                  <td class="text-center"><i class="fas fa-check text-success"></i>
                  </td>
                  <td class="text-center"><i class="fas fa-check text-success"></i>
                  </td>
                </tr>
                <tr>
                  <td class="px-0">Email Forwarding</td>
                  <td class="text-center"><i class="fas fa-check text-success"></i>
                  </td>
                  <td class="text-center"><i class="fas fa-check text-success"></i>
                  </td>
                </tr>
                <tr>
                  <td class="px-0">Active Sync</td>
                  <td class="text-center"><i class="fas fa-check text-success"></i>
                  </td>
                  <td class="text-center"><i class="fas fa-check text-success"></i>
                  </td>
                </tr>
                <tr>
                  <td class="px-0">Multiple domain hosting</td>
                  <td class="text-center"><i class="fas fa-check text-success"></i>
                  </td>
                  <td class="text-center">
                    <span class="text-sm text-light">Limited to 1 domain only</span>
                  </td>
                </tr>
                <tr>
                  <td class="px-0">Additional storage upgrade</td>
                  <td class="text-center"><i class="fas fa-check text-success"></i>
                  </td>
                  <td class="text-center"><i class="fas fa-check text-success"></i>
                  </td>
                </tr>
                <tr>
                  <td class="px-0">30MB Attachment Limit</td>
                  <td class="text-center"><i class="fas fa-check text-success"></i>
                  </td>
                  <td class="text-center">-</td>
                </tr>
                <tr>
                  <td class="px-0">Password protected / Expiry links</td>
                  <td class="text-center"><i class="fas fa-check text-success"></i>
                  </td>
                  <td class="text-center">-</td>
                </tr>
                <tr>
                  <td class="px-0">Unlimited Custom Apps</td>
                  <td class="text-center"><i class="fas fa-check text-success"></i>
                  </td>
                  <td class="text-center">-</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div> -->
    </div>
  </div>
  <!-- Footer -->
  <footer class="py-5" id="footer-main">
    <div class="container">
      <div class="row align-items-center justify-content-xl-between">
        <div class="col-xl-6">
          <div class="copyright text-center text-xl-left text-muted">
            &copy; 2020 <a href="www.pakoakuina.com" class="text-white text-sm" target="_blank">| IT Pakogroup</a>
          </div>
        </div>
        <div class="col-xl-6">
          <ul class="nav nav-footer justify-content-center justify-content-xl-end">
            <li class="nav-item">
              <a href="#" class="nav-link" target="_blank">Visit US</a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link" target="_blank">About</a>
            </li>
            <li class="nav-item">
              <a href="#" class="nav-link" target="_blank">FAQ</a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </footer>
  <!-- Core -->
  <script src="<?php echo base_url();?>assets/vendor/jquery/dist/jquery.min.js"></script>
  <script src="<?php echo base_url();?>assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo base_url();?>assets/vendor/js-cookie/js.cookie.js"></script>
  <script src="<?php echo base_url();?>assets/vendor/jquery.scrollbar/jquery.scrollbar.min.js"></script>
  <script src="<?php echo base_url();?>assets/vendor/jquery-scroll-lock/dist/jquery-scrollLock.min.js"></script>
  <!-- Optional JS -->
  <script src="<?php echo base_url();?>assets/vendor/chart.js/dist/Chart.min.js"></script>
  <script src="<?php echo base_url();?>assets/vendor/chart.js/dist/Chart.extension.js"></script>
  <!-- Argon JS -->
  <script src="<?php echo base_url();?>assets/js/argon.min.js?v=1.2.0"></script>
</body>

</html>