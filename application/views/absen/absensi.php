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

     <div class="container">
          <div class="page-inner" style="margin-top: 90px;">

               <div class="card col-md-8 mx-auto">
                    <div class="card-body">

                         <div class="row mt-4">
                              <div class="col-md-6 mx-auto text-center">
                                   <h1 class="mt-0"><b>ABSENSI TRAINING CLASS</b></h1>
                                   <!-- <h5 class="mt-0"><b>PAKO GROUP</b></h5> -->
                              </div>
                         </div>

                         <hr width="50%">


                         <form id="absenform" method="POST" action="<?= base_url('absensi/submit_absensi'); ?>" enctype="multipart/form-data">
                              <!-- <input type="hidden" name="id_trx_class" id="edit-id_trx_class"> -->
                              <div class="form-row">
                                   <div class="form-group col-md-6">
                                        <label for="NPK">NPK</label>
                                        <input type="text" class="form-control" id="npk" name="npk">
                                   </div>
                                   <div class="form-group col-md-6">
                                        <label for="username">Nama</label>
                                        <input type="text" class="form-control" id="username" name="username" readonly>
                                   </div>
                              </div>
                              <div class="form-row">
                                   <div class="form-group col-md-4">
                                        <label for="jenis_training">Jenis Training</label>
                                        <select class="form-control" id="jenis_training" name="jenis_training">
                                             <option value="-" selected>-</option>
                                             <option value="INTERNAL">INTERNAL</option>
                                             <option value="EKSTERNAL">EKSTERNAL</option>
                                        </select>
                                   </div>
                                   <div class="form-group col-md-8">
                                        <label for="nama_training">Nama Training</label>
                                        <select class="form-control " id="nama_training" name="nama_training">
                                             <option value="-" selected>-</option>
                                             <option value="Training 1">Training 1</option>
                                             <option value="Training 2">Training 2</option>
                                             <option value="Training 3">Training 3</option>
                                        </select>
                                   </div>
                              </div>
                              <div class="form-row">
                                   <div class="form-group col-md-4">
                                        <label for="confirm">Kehadiran</label>
                                        <select class="form-control" id="confirm" name="confirm">
                                             <option value="-" selected> - </option>
                                             <option value="Y">HADIR</option>
                                             <option value="N">TIDAK HADIR</option>
                                        </select>
                                   </div>
                                   <div class="form-group col-md-8">
                                        <label for="photo">Upload Foto Dokumentasi</label>
                                        <input type="file" class="form-control" id="photo" name="photo" onchange="showCommentButton()">
                                   </div>
                              </div>
                              <div class="form-group" id="showCommentButton" style="display: none;">
                                   <button type="button" class="btn btn-info" onclick="showCommentInput()">Add Feedback</button>
                              </div>
                              <div class="form-group" id="commentInput" style="display: none;">
                                   <!-- <form method="POST"> -->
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
                                                  <label>1. Tingkat Kemudahan dalam penggunaan media Training (LMS)</label>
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
                                                  <label>2. Tingkat Keefektifan media (LMS) untuk menyampaikan materi</label>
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
                                                  <label>3. Tingkat Kesesuaian media yang digunakan</label>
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
                                                  <label>4. Berikan masukan untuk Media Pembelajaran</label>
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
                                                  <label>1. Penguasaan trainer terhadap materi yang disampaikan</label>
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
                                                  <label>2. Cara trainer menyampaikan materi</label>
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
                                                  <label>3. Cara trainer dalam pengelolaan kelas</label>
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
                                                  <label>4. Berikan masukan untuk trainer</label>
                                                  <textarea class="form-control" rows="4" name="fb_trainer_suggestion_1" required></textarea>
                                             </div>


                                        </div>

                                   </div>



                                   <div class="card">
                                        <div class="card-header">
                                             Feed Back Untuk Materi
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
                                                  <label>1. Materi yang disampaikan dirasa cukup memenuhi kebutuhan anda di lapangan</label>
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
                                                  <label>2. Kesesuaian materi terhadap tujuan training</label>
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
                                                  <label>3. Kesesuaian durasi dalam penyampaian materi training</label>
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
                                                  <label>4. Pemahaman anda terkait dengan materi yang disampaikan</label>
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
                                                  <label>5. Bahasan materi yang paling disukai</label>
                                                  <textarea class="form-control" rows="4" name="fb_trainer_suggestion_1" required></textarea>
                                             </div>
                                             <div class="form-group">
                                                  <label>6. Berikan Masukan untuk materi training</label>
                                                  <textarea class="form-control" rows="4" name="fb_trainer_suggestion_2" required></textarea>
                                             </div>
                                        </div>
                                   </div>


                                   <div class="card">
                                        <div class="card-header">
                                             Feed Back Untuk Fasilitas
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
                                                  <label>1. Peralatan visual (proyektor, video, dsb) sebagai pendukung in class training</label>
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
                                                  <label>2. Peralatan audio berkerja dengan baik</label>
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
                                                  <label>3. Konsumsi yang disajikan memuaskan</label>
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
                                                  <label>4. Suhu ruangan tepat untuk belajar</label>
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
                                                  <label>5. Kursi dan meja nyaman untuk belajar</label>
                                                  <div class="form-check">
                                                       <label class="form-radio-label">
                                                            <input class="form-radio-input" type="radio" name="fb_trainer_5" value="1" required>
                                                            <span class="form-radio-sign">1</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fb_trainer_5" value="2" required>
                                                            <span class="form-radio-sign">2</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fb_trainer_5" value="3" required>
                                                            <span class="form-radio-sign">3</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fb_trainer_5" value="4" required>
                                                            <span class="form-radio-sign">4</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fb_trainer_5" value="5" required>
                                                            <span class="form-radio-sign">5</span>
                                                       </label>
                                                  </div>
                                             </div>


                                             <div class="form-group">
                                                  <label>6. Berikan Masukan untuk fasilitas penunjang</label>
                                                  <textarea class="form-control" rows="4" name="fb_trainer_suggestion_1" required></textarea>
                                             </div>
                                        </div>
                                   </div>


                                   <div class="card">
                                        <div class="card-header">
                                             Feed Back Management Program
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
                                                  <label>1. Penyelenggara bersikap ramah terhadap peserta</label>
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
                                                  <label>2. Penyelenggara membantu saya dalam mengatasi kendala selama pembelajaran</label>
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
                                                  <label>3. Penyelenggara mampu menjembatani pembelajaran dari sesi ke sesi</label>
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
                                                  <label>4. Berikan Masukan untuk penyelenggara</label>
                                                  <textarea class="form-control" rows="4" name="fb_media_suggestion_1" required></textarea>
                                             </div>

                                        </div>
                                        <!-- <div class="card-footer">
                                                  <center><input class="btn btn-primary" type="submit" name="Submit" value="Submit Feedback"></center>
                                             </div> -->
                                   </div>
                                   <!-- </form> -->
                              </div>
                              <p id="feedbackMessage" style="color: red; display: none;">**Feedback can only be provided on the last day of training.</p>
                              <!-- Hidden input to store the last day of training -->
                              <input type="hidden" id="lastTrainingDay" value="">
                              <input type="hidden" id="id_training" name="id_training" value="">

                              <div class="modal-footer">
                                   <center><button type="submit" class="btn btn-primary" id="saveChangesButton">Konfirmasi Kehadiran</button></center>
                              </div>
                         </form>
                    </div>
               </div>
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

<script>
     $(document).ready(function() {
          $('#nama_training').select2();
          $('#jenis_training').on('change', function() {
               var jenis = $(this).val();
               var npk = $('#npk').val(); // Ambil nilai NPK juga

               if (jenis && jenis !== '-') {
                    $.ajax({
                         type: "POST",
                         url: "<?php echo base_url('absensi/get_training_by_jenis'); ?>",
                         dataType: "JSON",
                         data: {
                              jenis: jenis,
                              npk: npk
                         },
                         success: function(response) {
                              console.log(response);
                              var $el = $("#nama_training");
                              $el.empty(); // remove old options
                              $el.append($("<option></option>").attr("value", "-").text("-"));
                              $.each(response, function(index, training) {
                                   $el.append($("<option></option>")
                                        .attr("value", training.nama_training)
                                        .attr("data-endate", training.end)
                                        .attr("data-id_training", training.id_trx_class)
                                        .text(training.nama_training));
                              });
                         }
                    });
               } else {
                    $('#nama_training').empty().append($("<option></option>").attr("value", "-").text("-"));
               }
          });

          $('#nama_training').on('change', function() {
               var selectedOption = $(this).find('option:selected');
               var endDate = selectedOption.data('endate');
               var id_training = selectedOption.data('id_training');
               console.log('Selected End Date:', endDate);
               console.log('id_training:', id_training);
               $('#lastTrainingDay').val(endDate);
               $('#id_training').val(id_training);
          });

          $('#npk').on('input', function() {
               var npk = $(this).val();
               if (npk) {
                    $.ajax({
                         type: "POST",
                         url: "<?php echo base_url('absensi/get_user_by_npk'); ?>",
                         dataType: "JSON",
                         data: {
                              npk: npk
                         },
                         success: function(response) {
                              console.log(response);
                              console.log(response.NAME);
                              $('#username').val(response.NAME); // Adjust based on the JSON response
                         }
                    });
               } else {
                    $('#username').val('');
               }
          });

          $('#photo').change(function() {
               showCommentButton();
          });
     });

     function showCommentButton() {
          const photoInput = document.getElementById('photo');
          const commentButton = document.getElementById('showCommentButton');
          if (photoInput.files.length > 0) {
               commentButton.style.display = 'block';
          } else {
               commentButton.style.display = 'none';
          }
     }

     function showCommentInput() {
          const lastTrainingDay = new Date(document.getElementById('lastTrainingDay').value);
          const today = new Date();
          const commentInput = document.getElementById('commentInput');
          // window.location.href = "<?= base_url('absensi/view'); ?>";
          const feedbackMessage = document.getElementById('feedbackMessage');

          if (today.toDateString() === lastTrainingDay.toDateString()) {
               commentInput.style.display = 'block';
               feedbackMessage.style.display = 'none';
          } else {
               feedbackMessage.style.display = 'block';
               feedbackMessage.innerHTML = '**Feedback can only be provided on the last day of training.';
          }
     }
</script>

</html>