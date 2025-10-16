<!DOCTYPE html>
<html lang="en">

<head>
     <meta http-equiv="X-UA-Compatible" content="IE=edge" />
     <title><?= $page_title ?></title>
     <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
     <link rel="icon" href="<?php echo base_url(); ?>assets/img/brand/logo.png" type="image/png">
     <link href="<?= base_url('assets/') ?>vendor/video-js/video-js.min.css" rel="stylesheet" />
     <link href="<?= base_url('assets/') ?>vendor/video-js/theme/fantasy/index.css" rel="stylesheet" />
     <title>PAKO PINTAR</title>
     <link rel="stylesheet" href="<?= base_url(); ?>assets/datatables/datatables.min.css">
     <!-- Fonts and icons -->
     <script src="<?= base_url(); ?>assets/js/plugin/webfont/webfont.min.js"></script>

     <script>
          WebFont.load({
               google: {
                    "families": ["Lato:300,400,700,900"]
               },
               custom: {
                    "families": ["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                    urls: ['<?= base_url(); ?>assets/css/fonts.min.css']
               },
               active: function() {
                    sessionStorage.fonts = true;
               }
          });
     </script>

     <!-- CSS Files -->
     <link rel="stylesheet" href="<?= base_url(); ?>assets/css/bootstrap.min.css">
     <link rel="stylesheet" href="<?= base_url(); ?>assets/css/atlantis.css">
     <!-- CSS Just for demo purpose, don't include it in your project -->
     <link rel="stylesheet" href="<?= base_url(); ?>assets/css/d_admin.css">
     <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/nucleo/css/nucleo.css" type="text/css">
     <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/bootstrap/bootstrap-select.min.css" type="text/css">
     <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
     <!-- <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/pakopintar.css" type="text/css">  -->
     <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css" media="screen">
     <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/fullcalendar/dist/fullcalendar.min.css">

     <link rel="stylesheet" href="<?php echo base_url(); ?>assets/sweetalert2/dist/sweetalert2.min.css">

     <style>
          .filter-option-inner-inner {
               color: #000;
               font-weight: bold;
          }

          .btn.dropdown-toggle.btn-light {
               background-color: #fff;
          }

          body {
               background-image: url('<?= base_url('assets/img/bg.png') ?>');
               background-repeat: np-repeat;
               background-size: 30% auto;
               background-attachment: fixed;
          }
     </style>
</head>

<body>
     <div class="container mt--5">
          <div class="page-inner mt--3">

               <h1 class="text-white">FEED BACK</h1>

               <!-- <?php if ($is_feedback == 'Y') { ?> -->

               <div class="row">
                    <div class="col-md-8 offset-md-2 mt-3">
                         <div class="card">
                              <div class="card-body">
                                   <div class="row">
                                        <div class="col-md-6 offset-md-3">
                                             <img src="<?= base_url('assets/img/test_success.png') ?>" style="width: 100%;">
                                        </div>
                                   </div>
                                   <center>

                                        <h1 style="font-weight: bold;font-size: 70px;">Thank you</h1>
                                        <h4 class="text-muted" style="margin-left: 10%;margin-right: 10%;"><b>Terima kasih sudah memberikan feed back pada kelas ini. Feed back dari kamu akan sangat membantu kami untuk menjadi lebih baik <i class="fas fa-heart text-danger"></i> </b></h4>

                                   </center>
                              </div>
                         </div>
                    </div>
               </div>

               <!-- <?php } else { ?> -->
               <form method="POST">
                    <div class="card">
                         <div class="card-header">
                              Feed Back Media
                         </div>
                         <div class="card-body">
                              <div class="alert alert-warning" role="alert">
                                   <p><b>Petunjuk Pengisian Feedback</b><br>Berikan nilai pada masing-masing pernyataan berikut :</p>
                                   1 = Buruk Sekali <br>
                                   2 = Buruk<br>
                                   3 = Baik<br>
                                   4 = Baik Sekali<br>
                                   5 = Istimewa
                              </div>

                              <div class="form-group">
                                   <label>1. Apakah materi yang disampaikan dirasa cukup memenuhi kebutuhan anda di lapangan?</label>
                                   <div class="form-check">
                                        <label class="form-radio-label">
                                             <input class="form-radio-input" type="radio" name="fb_materi_1" value="1" required>
                                             <span class="form-radio-sign">1</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_1" value="2" required>
                                             <span class="form-radio-sign">2</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_1" value="3" required>
                                             <span class="form-radio-sign">3</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_1" value="4" required>
                                             <span class="form-radio-sign">4</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_1" value="5" required>
                                             <span class="form-radio-sign">5</span>
                                        </label>
                                   </div>
                              </div>

                              <div class="form-group">
                                   <label>2. Menurut anda apakah materi yang disampaikan sudah sesuai dengan tujuan training?</label>
                                   <div class="form-check">
                                        <label class="form-radio-label">
                                             <input class="form-radio-input" type="radio" name="fb_materi_2" value="1" required>
                                             <span class="form-radio-sign">1</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_2" value="2" required>
                                             <span class="form-radio-sign">2</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_2" value="3" required>
                                             <span class="form-radio-sign">3</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_2" value="4" required>
                                             <span class="form-radio-sign">4</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_2" value="5" required>
                                             <span class="form-radio-sign">5</span>
                                        </label>
                                   </div>
                              </div>

                              <div class="form-group">
                                   <label>3. Bagaimana pemahaman anda terhadap materi yang di sampaikan?</label>
                                   <div class="form-check">
                                        <label class="form-radio-label">
                                             <input class="form-radio-input" type="radio" name="fb_materi_3" value="1" required>
                                             <span class="form-radio-sign">1</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_3" value="2" required>
                                             <span class="form-radio-sign">2</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_3" value="3" required>
                                             <span class="form-radio-sign">3</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_3" value="4" required>
                                             <span class="form-radio-sign">4</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_3" value="5" required>
                                             <span class="form-radio-sign">5</span>
                                        </label>
                                   </div>
                              </div>

                              <div class="form-group">
                                   <label>4. Apakah durasi waktu training sudah sesuai ?</label>
                                   <div class="form-check">
                                        <label class="form-radio-label">
                                             <input class="form-radio-input" type="radio" name="fb_materi_4" value="1" required>
                                             <span class="form-radio-sign">1</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_4" value="2" required>
                                             <span class="form-radio-sign">2</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_4" value="3" required>
                                             <span class="form-radio-sign">3</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_4" value="4" required>
                                             <span class="form-radio-sign">4</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_4" value="5" required>
                                             <span class="form-radio-sign">5</span>
                                        </label>
                                   </div>
                              </div>

                              <div class="form-group">
                                   <label>5. Bagaimana pemahaman anda dengan materi secara keseluruhan?</label>
                                   <div class="form-check">
                                        <label class="form-radio-label">
                                             <input class="form-radio-input" type="radio" name="fb_materi_5" value="1" required>
                                             <span class="form-radio-sign">1</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_5" value="2" required>
                                             <span class="form-radio-sign">2</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_5" value="3" required>
                                             <span class="form-radio-sign">3</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_5" value="4" required>
                                             <span class="form-radio-sign">4</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_5" value="5" required>
                                             <span class="form-radio-sign">5</span>
                                        </label>
                                   </div>
                              </div>

                              <div class="form-group">
                                   <label>6. Apakah anda menyukai materi training?</label>
                                   <div class="form-check">
                                        <label class="form-radio-label">
                                             <input class="form-radio-input" type="radio" name="fb_materi_6" value="1" required>
                                             <span class="form-radio-sign">1</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_6" value="2" required>
                                             <span class="form-radio-sign">2</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_6" value="3" required>
                                             <span class="form-radio-sign">3</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_6" value="4" required>
                                             <span class="form-radio-sign">4</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_materi_6" value="5" required>
                                             <span class="form-radio-sign">5</span>
                                        </label>
                                   </div>
                              </div>

                              <div class="form-group">
                                   <label>7. Berikan masukan untuk materi training</label>
                                   <textarea class="form-control" rows="4" name="fb_materi_suggestion_1" required></textarea>
                              </div>

                         </div>
                    </div>

                    <div class="card">
                         <div class="card-header">
                              Feed Back Untuk Trainer
                         </div>
                         <div class="card-body">
                              <div class="alert alert-warning" role="alert">
                                   <p><b>Petunjuk Pengisian Feedback</b><br>Berikan nilai pada masing-masing pernyataan berikut :</p>
                                   1 = Buruk Sekali <br>
                                   2 = Buruk<br>
                                   3 = Baik<br>
                                   4 = Baik Sekali<br>
                                   5 = Istimewa
                              </div>

                              <div class="form-group">
                                   <label>1. Bagaimana instruktur saat menyampaikan materi dan dalam memberikan tanggapan?</label>
                                   <div class="form-check">
                                        <label class="form-radio-label">
                                             <input class="form-radio-input" type="radio" name="fb_trainer_1" value="1" required>
                                             <span class="form-radio-sign">1</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_trainer_1" value="2" required>
                                             <span class="form-radio-sign">2</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_trainer_1" value="3" required>
                                             <span class="form-radio-sign">3</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_trainer_1" value="4" required>
                                             <span class="form-radio-sign">4</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_trainer_1" value="5" required>
                                             <span class="form-radio-sign">5</span>
                                        </label>
                                   </div>
                              </div>

                              <div class="form-group">
                                   <label>2. Pengelolaan kelas</label>
                                   <div class="form-check">
                                        <label class="form-radio-label">
                                             <input class="form-radio-input" type="radio" name="fb_trainer_2" value="1" required>
                                             <span class="form-radio-sign">1</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_trainer_2" value="2" required>
                                             <span class="form-radio-sign">2</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_trainer_2" value="3" required>
                                             <span class="form-radio-sign">3</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_trainer_2" value="4" required>
                                             <span class="form-radio-sign">4</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_trainer_2" value="5" required>
                                             <span class="form-radio-sign">5</span>
                                        </label>
                                   </div>
                              </div>

                              <div class="form-group">
                                   <label>3. Apakah trainer menguasai materi?</label>
                                   <div class="form-check">
                                        <label class="form-radio-label">
                                             <input class="form-radio-input" type="radio" name="fb_trainer_3" value="1" required>
                                             <span class="form-radio-sign">1</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_trainer_3" value="2" required>
                                             <span class="form-radio-sign">2</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_trainer_3" value="3" required>
                                             <span class="form-radio-sign">3</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_trainer_3" value="4" required>
                                             <span class="form-radio-sign">4</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_trainer_3" value="5" required>
                                             <span class="form-radio-sign">5</span>
                                        </label>
                                   </div>
                              </div>

                              <div class="form-group">
                                   <label>4. Apakah anda menyukai cara penyampaian trainer?</label>
                                   <div class="form-check">
                                        <label class="form-radio-label">
                                             <input class="form-radio-input" type="radio" name="fb_trainer_4" value="1" required>
                                             <span class="form-radio-sign">1</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_trainer_4" value="2" required>
                                             <span class="form-radio-sign">2</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_trainer_4" value="3" required>
                                             <span class="form-radio-sign">3</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_trainer_4" value="4" required>
                                             <span class="form-radio-sign">4</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_trainer_4" value="5" required>
                                             <span class="form-radio-sign">5</span>
                                        </label>
                                   </div>
                              </div>

                              <div class="form-group">
                                   <label>5. Berikan masukan untuk materi trainer</label>
                                   <textarea class="form-control" rows="4" name="fb_trainer_suggestion_1" required></textarea>
                              </div>


                         </div>

                    </div>

                    <div class="card">
                         <div class="card-header">
                              Feed Back Untuk Media Training
                         </div>
                         <div class="card-body">
                              <div class="alert alert-warning" role="alert">
                                   <p><b>Petunjuk Pengisian Feedback</b><br>Berikan nilai pada masing-masing pernyataan berikut :</p>
                                   1 = Buruk Sekali <br>
                                   2 = Buruk<br>
                                   3 = Baik<br>
                                   4 = Baik Sekali<br>
                                   5 = Istimewa
                              </div>

                              <div class="form-group">
                                   <label>1. Apakah anda mengalami kesulitan dalam mencoba media training?</label>
                                   <div class="form-check">
                                        <label class="form-radio-label">
                                             <input class="form-radio-input" type="radio" name="fb_media_1" value="1" required>
                                             <span class="form-radio-sign">1</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_media_1" value="2" required>
                                             <span class="form-radio-sign">2</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_media_1" value="3" required>
                                             <span class="form-radio-sign">3</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_media_1" value="4" required>
                                             <span class="form-radio-sign">4</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_media_1" value="5" required>
                                             <span class="form-radio-sign">5</span>
                                        </label>
                                   </div>
                              </div>

                              <div class="form-group">
                                   <label>2. Apakah media yang digunakan efektif untuk menyampaikan materi?</label>
                                   <div class="form-check">
                                        <label class="form-radio-label">
                                             <input class="form-radio-input" type="radio" name="fb_media_2" value="1" required>
                                             <span class="form-radio-sign">1</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_media_2" value="2" required>
                                             <span class="form-radio-sign">2</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_media_2" value="3" required>
                                             <span class="form-radio-sign">3</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_media_2" value="4" required>
                                             <span class="form-radio-sign">4</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_media_2" value="5" required>
                                             <span class="form-radio-sign">5</span>
                                        </label>
                                   </div>
                              </div>

                              <div class="form-group">
                                   <label>3. Apakah media yang digunakan sudah sesuai?</label>
                                   <div class="form-check">
                                        <label class="form-radio-label">
                                             <input class="form-radio-input" type="radio" name="fb_media_3" value="1" required>
                                             <span class="form-radio-sign">1</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_media_3" value="2" required>
                                             <span class="form-radio-sign">2</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_media_3" value="3" required>
                                             <span class="form-radio-sign">3</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_media_3" value="4" required>
                                             <span class="form-radio-sign">4</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_media_3" value="5" required>
                                             <span class="form-radio-sign">5</span>
                                        </label>
                                   </div>
                              </div>

                              <div class="form-group">
                                   <label>4. Apakah anda menyukai media pako pintar dan video training ini?</label>
                                   <div class="form-check">
                                        <label class="form-radio-label">
                                             <input class="form-radio-input" type="radio" name="fb_media_4" value="1" required>
                                             <span class="form-radio-sign">1</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_media_4" value="2" required>
                                             <span class="form-radio-sign">2</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_media_4" value="3" required>
                                             <span class="form-radio-sign">3</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_media_4" value="4" required>
                                             <span class="form-radio-sign">4</span>
                                        </label>
                                        <label class="form-radio-label ml-3">
                                             <input class="form-radio-input" type="radio" name="fb_media_4" value="5" required>
                                             <span class="form-radio-sign">5</span>
                                        </label>
                                   </div>
                              </div>

                              <div class="form-group">
                                   <label>5. Berikan masukan untuk media training ini</label>
                                   <textarea class="form-control" rows="4" name="fb_media_suggestion_1" required></textarea>
                              </div>


                         </div>
                         <div class="card-footer">
                              <center><input class="btn btn-primary" type="submit" name="Submit" value="Submit Feedback"></center>
                         </div>
                    </div>
               </form>
               <!-- <?php } ?> -->

          </div>
     </div>

</body>
<?php $this->load->view('admin/base/base_js');  ?>
<!-- <script src="<?= base_url('assets/'); ?>vendor/jquery/jquery-3.4.1.min.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/datatables/js/jquery.dataTables.min.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/datatables/dataTables.buttons.min.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/datatables/jszip.min.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/datatables/pdfmake.min.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/datatables/jszip.min.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/datatables/buttons.html5.min.js"></script>
<script src="<?= base_url('assets/'); ?>vendor/datatables/buttons.print.min.js"></script>	 -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

</html>