<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Login</title>
  <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
  <link rel="icon" href="<?php echo base_url(); ?>assets/img/brand/logo.png" type="image/png">
  <style type="text/css">
    .img-auth {
      background-image: url("<?= base_url(); ?>assets/img/svg/png-auth.png");
      pointer-events: none;
      width: 80%;
      height: 600px;
      /*background-color: #000;*/
      background-size: 100%;
      background-position: center;
      background-repeat: no-repeat;
    }
  </style>

  <!-- Fonts and icons -->
  <script src="<?= base_url(); ?>assets/js/plugin/webfont/webfont.min.js"></script>
  <script>
    WebFont.load({
      google: {
        "families": ["Lato:300,400,700,900"]
      },
      custom: {
        "families": ["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
        urls: ['../assets/css/fonts.min.css']
      },
      active: function() {
        sessionStorage.fonts = true;
      }
    });
  </script>

  <!-- CSS Files -->
  <link rel="stylesheet" href="<?= base_url(); ?>assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= base_url(); ?>assets/css/atlantis.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/sweetalert.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/@fortawesome/fontawesome-free/css/all.min.css" type="text/css">
  <script src="https://www.google.com/recaptcha/api.js?hl=in"></script>
</head>

<body class="login">
  <div class="wrapper wrapper-login wrapper-login-full p-0">
    <div class="login-aside w-50 d-flex flex-column align-items-center justify-content-center text-center bg-primary-gradient">
      <div class="img-auth"></div>
    </div>
    <div class="login-aside w-50 d-flex align-items-center justify-content-center bg-white">
      <div class="container container-login container-transparent animated fadeIn">

        <!-- <div class="alert alert-danger" role="alert">
        <b>INFORMASI !</b> Mulai 26 September 2022, akses login (username & password) pako pintar disamakan dengan pakoku. Selain itu anda juga dapat login menggunakan pakoku 
      </div> -->

        <h3 class="text-center text-primary">PAKO PINTAR</h3>
        <hr width="50%">
        <form role="form" id="formLogin" action="<?php echo base_url(); ?>auth/login" method="post">
          <div class="login-form">
            <div class="form-group">
              <label for="username" class="placeholder"><b>Username</b></label>
              <input id="username" name="username" type="text" class="form-control" required>
            </div>
            <div class="form-group">
              <label for="password" class="placeholder"><b>Password</b></label>
              <!-- <a href="#" class="link float-right">Forget Password ?</a> -->
              <div class="position-relative">
                <input id="password" name="password" type="password" class="form-control" required>
                <div class="show-password">
                  <i class="icon-eye"></i>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label> Centang kotak di bawah ini untuk validasi keamanan</label>
              <!-- Masukkan di dalam form login kamu -->
              <div class="g-recaptcha" data-sitekey="6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI"></div>
            </div>

            <div class="form-group form-action-d-flex mb-3">
              <div class="custom-control custom-checkbox">
                <input type="checkbox" class="custom-control-input" id="rememberme">
                <label class="custom-control-label m-0" for="rememberme">Remember Me</label>
              </div>
              <button type="submit" class="btn btn-primary col-md-5 float-right mt-3 mt-sm-0 fw-bold">Sign In</button>

            </div>
            <!-- <div class="login-account">
              <span class="msg">Don't have an account yet ?</span>
              <a href="#" id="show-signup" class="link">Sign Up</a>
            </div> -->
          </div>
        </form>
      </div>


    </div>
  </div>
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  <script src="<?= base_url(); ?>assets/js/core/jquery.3.2.1.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/core/popper.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/core/bootstrap.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/atlantis.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/js/sweetalert.min.js"></script>
  <script type="text/javascript">
    function submitForm() {
      $('#formLogin').submit();
    }
    $(document).ready(function() {
      $('#formLogin').submit(function(e) {
        e.preventDefault()

        var un = $('#username').val();
        var pw = $('#password').val();

        if (un == "" || pw == "") {
          swal("Warning", "Username / password tidak boleh kosong.", "warning");
        } else {
          swal({
            showConfirmButton: false,
            text: 'Login in...'
          });
          $('#formLogin')[0].submit();
        }
      });
    })

    <?php if ($message_display != '') { ?>
      swal("Failed", "<?php echo $message_display ?>", "error");
    <?php } ?>

    <?php if ($message_logout != '') { ?>
      swal("Logout", "<?php echo $message_logout ?>");
    <?php } ?>
  </script>
</body>

</html>




<?php
return false;
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="Start your development with a Dashboard for Bootstrap 4.">
  <meta name="author" content="Creative Tim">
  <title>PAKO PINTAR</title>
  <!-- Favicon -->
  <link rel="icon" href="<?php echo base_url(); ?>assets/img/brand/logo.png" type="image/png">
  <!-- Fonts -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700">
  <!-- Icons -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/nucleo/css/nucleo.css" type="text/css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/@fortawesome/fontawesome-free/css/all.min.css" type="text/css">
  <!-- Argon CSS -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/argon.css?v=1.2.1" type="text/css">
  <!-- SweetAlert CSS -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/sweetalert.css">
  <!-- Bootstrap CSS -->
</head>

<body class="bg-default">
  <!-- Main content -->
  <div class="main-content">
    <!-- Header -->
    <div class="header bg-default py-5">
      <div class="container">
        <div class="header-body text-center mb-7">
          <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-8">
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
    <div class="container mt--8 pb-5">
      <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
          <div class="card bg-primary border-0 mb-0">
            <div class="card-header bg-gradient-info py-5 text-center">
              <small class="text-center text-white">Welcome to</small>
              <a href="<?php echo base_url() ?>started">
                <h1 class="text-center text-white"><b>PAKO PINTAR</b></h1>
              </a>
            </div>
            <!--  -->
            <div class="card-body px-lg-5 py-lg-5">
              <form role="form" id="formLogin" action="<?php echo base_url(); ?>auth/login" method="post">
                <div class="form-group mb-3">
                  <div class="input-group input-group-merge input-group-alternative">
                    <div class="input-group-prepend">
                      <span class="input-group-text"><i class="ni ni-email-83"></i></span>
                    </div>
                    <input type="text" class="form-control" name="username" id="username" placeholder="Username" autofocus>
                  </div>
                </div>
                <div class="form-group">
                  <div class="input-group input-group-merge input-group-alternative">
                    <div class="input-group-prepend">
                      <span class="input-group-text"><i class="ni ni-lock-circle-open"></i></span>
                    </div>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Password">
                  </div>
                </div>
                <div class="text-center">
                  <button type="submit" class="btn btn-block btn-primary" style="background-color: #03A9F4 !important; border-color: #03A9F4 !important;">Masuk</button>
                </div>
              </form>
            </div>
          </div>
          <div class="row mt-3">
            <div class="col-6">
              <a href="#" class="text-white"><small>Forgot password?</small></a>
            </div>
            <div class="col-6 text-right">
              <a href="#" class="text-white"><small>Create new account</small></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Argon Scripts -->
  <!-- Core -->
  <script src="<?php echo base_url(); ?>assets/vendor/jquery/dist/jquery.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/vendor/js-cookie/js.cookie.js"></script>
  <script src="<?php echo base_url(); ?>assets/vendor/jquery.scrollbar/jquery.scrollbar.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/vendor/jquery-scroll-lock/dist/jquery-scrollLock.min.js"></script>
  <!-- Argon JS -->
  <script src="<?php echo base_url(); ?>assets/js/argon.js?v=1.2.0"></script>
  <!-- <script src="<?php echo base_url(); ?>assets/bs3/js/bootstrap.min.js"></script> -->
  <!-- SweetAlert JS -->
  <script src="<?php echo base_url(); ?>assets/js/sweetalert.min.js"></script>

  <script src="https://cdn.onesignal.com/sdks/OneSignalSDK.js" defer></script>
  <script>
    window.OneSignal = window.OneSignal || [];
    OneSignal.push(function() {
      OneSignal.init({
        appId: "e43cb483-485b-4f50-b929-753e843273ad",
      });
    });
  </script>


  <script type="text/javascript">
    function submitForm() {
      $('#formLogin').submit();
    }
    $(document).ready(function() {
      $('#formLogin').submit(function(e) {
        e.preventDefault()

        var un = $('#username').val();
        var pw = $('#password').val();

        if (un == "" || pw == "") {
          swal("Warning", "Username / password tidak boleh kosong.", "warning");
        } else {
          swal({
            showConfirmButton: false,
            text: 'Login in...'
          });
          $('#formLogin')[0].submit();
        }
      });
    })

    <?php if ($message_display != '') { ?>
      swal("Failed", "<?php echo $message_display ?>", "error");
    <?php } ?>

    <?php if ($message_logout != '') { ?>
      swal("Logout", "<?php echo $message_logout ?>");
    <?php } ?>
  </script>
</body>

</html>