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
                              </div>
                         </div>

                         <hr width="50%">
                         <form enctype="multipart/form-data" id="absenform" method="POST" action="<?= base_url('absensi/submit_absensi2'); ?>">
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
                                        <select class="form-control" id="nama_training" name="nama_training">
                                             <option value="-" selected>-</option>
                                        </select>
                                   </div>
                              </div>

                              <hr id="internal">
                              <label for="list_peserta">List Peserta</label>
                              <div class="form-row" id="list_peserta">
                                   <div class="form-group col-md-12">
                                        <table class="table table-bordered table-hover">
                                             <thead>
                                                  <tr>
                                                       <th>NPK</th>
                                                       <th>Nama</th>
                                                       <th>Kehadiran</th>
                                                  </tr>
                                             </thead>
                                             <tbody>
                                                  <!-- Dynamic content will be loaded here -->
                                             </tbody>
                                        </table>
                                   </div>
                              </div>

                              <div class="form-row" id="list_peserta1">
                                   <div class="form-group col-md-12">
                                        <table class="table table-bordered table-hover">
                                             <thead>
                                                  <tr>
                                                       <th>NPK</th>
                                                       <th>Nama</th>
                                                       <th>Kehadiran</th>
                                                  </tr>
                                             </thead>
                                             <tbody>
                                                  <!-- Dynamic content will be loaded here -->
                                             </tbody>
                                        </table>
                                   </div>
                              </div>

                              <div class="form-row">
                                   <div class="form-group col-md-12">
                                        <label for="photo">Upload Foto Dokumentasi</label>
                                        <input type="file" class="form-control" id="photo" name="dokumentasi" onchange="showCommentButton()">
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
                                                            <input class="form-radio-input" type="radio" name="media1" value="1">
                                                            <span class="form-radio-sign">1</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="media1" value="2">
                                                            <span class="form-radio-sign">2</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="media1" value="3">
                                                            <span class="form-radio-sign">3</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="media1" value="4">
                                                            <span class="form-radio-sign">4</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="media1" value="5">
                                                            <span class="form-radio-sign">5</span>
                                                       </label>
                                                  </div>
                                             </div>

                                             <div class="form-group">
                                                  <label>2. Tingkat Keefektifan media (LMS) untuk menyampaikan materi</label>
                                                  <div class="form-check">
                                                       <label class="form-radio-label">
                                                            <input class="form-radio-input" type="radio" name="media2" value="1">
                                                            <span class="form-radio-sign">1</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="media2" value="2">
                                                            <span class="form-radio-sign">2</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="media2" value="3">
                                                            <span class="form-radio-sign">3</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="media2" value="4">
                                                            <span class="form-radio-sign">4</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="media2" value="5">
                                                            <span class="form-radio-sign">5</span>
                                                       </label>
                                                  </div>
                                             </div>

                                             <div class="form-group">
                                                  <label>3. Tingkat Kesesuaian media yang digunakan</label>
                                                  <div class="form-check">
                                                       <label class="form-radio-label">
                                                            <input class="form-radio-input" type="radio" name="media3" value="1">
                                                            <span class="form-radio-sign">1</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="media3" value="2">
                                                            <span class="form-radio-sign">2</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="media3" value="3">
                                                            <span class="form-radio-sign">3</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="media3" value="4">
                                                            <span class="form-radio-sign">4</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="media3" value="5">
                                                            <span class="form-radio-sign">5</span>
                                                       </label>
                                                  </div>
                                             </div>

                                             <div class="form-group">
                                                  <label>4. Berikan masukan untuk Media Pembelajaran</label>
                                                  <textarea class="form-control" rows="4" name="suggestion1"></textarea>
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
                                                            <input class="form-radio-input" type="radio" name="trainer1" value="1">
                                                            <span class="form-radio-sign">1</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="trainer1" value="2">
                                                            <span class="form-radio-sign">2</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="trainer1" value="3">
                                                            <span class="form-radio-sign">3</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="trainer1" value="4">
                                                            <span class="form-radio-sign">4</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="trainer1" value="5">
                                                            <span class="form-radio-sign">5</span>
                                                       </label>
                                                  </div>
                                             </div>

                                             <div class="form-group">
                                                  <label>2. Cara trainer menyampaikan materi</label>
                                                  <div class="form-check">
                                                       <label class="form-radio-label">
                                                            <input class="form-radio-input" type="radio" name="trainer2" value="1">
                                                            <span class="form-radio-sign">1</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="trainer2" value="2">
                                                            <span class="form-radio-sign">2</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="trainer2" value="3">
                                                            <span class="form-radio-sign">3</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="trainer2" value="4">
                                                            <span class="form-radio-sign">4</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="trainer2" value="5">
                                                            <span class="form-radio-sign">5</span>
                                                       </label>
                                                  </div>
                                             </div>

                                             <div class="form-group">
                                                  <label>3. Cara trainer dalam pengelolaan kelas</label>
                                                  <div class="form-check">
                                                       <label class="form-radio-label">
                                                            <input class="form-radio-input" type="radio" name="trainer3" value="1">
                                                            <span class="form-radio-sign">1</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="trainer3" value="2">
                                                            <span class="form-radio-sign">2</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="trainer3" value="3">
                                                            <span class="form-radio-sign">3</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="trainer3" value="4">
                                                            <span class="form-radio-sign">4</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="trainer3" value="5">
                                                            <span class="form-radio-sign">5</span>
                                                       </label>
                                                  </div>
                                             </div>

                                             <div class="form-group">
                                                  <label>4. Berikan masukan untuk trainer</label>
                                                  <textarea class="form-control" rows="4" name="suggestion2"></textarea>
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
                                                            <input class="form-radio-input" type="radio" name="materi1" value="1">
                                                            <span class="form-radio-sign">1</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="materi1" value="2">
                                                            <span class="form-radio-sign">2</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="materi1" value="3">
                                                            <span class="form-radio-sign">3</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="materi1" value="4">
                                                            <span class="form-radio-sign">4</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="materi1" value="5">
                                                            <span class="form-radio-sign">5</span>
                                                       </label>
                                                  </div>
                                             </div>

                                             <div class="form-group">
                                                  <label>2. Kesesuaian materi terhadap tujuan training</label>
                                                  <div class="form-check">
                                                       <label class="form-radio-label">
                                                            <input class="form-radio-input" type="radio" name="materi2" value="1">
                                                            <span class="form-radio-sign">1</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="materi2" value="2">
                                                            <span class="form-radio-sign">2</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="materi2" value="3">
                                                            <span class="form-radio-sign">3</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="materi2" value="4">
                                                            <span class="form-radio-sign">4</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="materi2" value="5">
                                                            <span class="form-radio-sign">5</span>
                                                       </label>
                                                  </div>
                                             </div>

                                             <div class="form-group">
                                                  <label>3. Kesesuaian durasi dalam penyampaian materi training</label>
                                                  <div class="form-check">
                                                       <label class="form-radio-label">
                                                            <input class="form-radio-input" type="radio" name="materi3" value="1">
                                                            <span class="form-radio-sign">1</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="materi3" value="2">
                                                            <span class="form-radio-sign">2</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="materi3" value="3">
                                                            <span class="form-radio-sign">3</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="materi3" value="4">
                                                            <span class="form-radio-sign">4</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="materi3" value="5">
                                                            <span class="form-radio-sign">5</span>
                                                       </label>
                                                  </div>
                                             </div>

                                             <div class="form-group">
                                                  <label>4. Pemahaman anda terkait dengan materi yang disampaikan</label>
                                                  <div class="form-check">
                                                       <label class="form-radio-label">
                                                            <input class="form-radio-input" type="radio" name="materi4" value="1">
                                                            <span class="form-radio-sign">1</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="materi4" value="2">
                                                            <span class="form-radio-sign">2</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="materi4" value="3">
                                                            <span class="form-radio-sign">3</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="materi4" value="4">
                                                            <span class="form-radio-sign">4</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="materi4" value="5">
                                                            <span class="form-radio-sign">5</span>
                                                       </label>
                                                  </div>
                                             </div>

                                             <div class="form-group">
                                                  <label>5. Bahasan materi yang paling disukai</label>
                                                  <textarea class="form-control" rows="4" name="suggestion3"></textarea>
                                             </div>
                                             <div class="form-group">
                                                  <label>6. Berikan Masukan untuk materi training</label>
                                                  <textarea class="form-control" rows="4" name="suggestion4"></textarea>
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
                                                            <input class="form-radio-input" type="radio" name="fasilitas1" value="1">
                                                            <span class="form-radio-sign">1</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fasilitas1" value="2">
                                                            <span class="form-radio-sign">2</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fasilitas1" value="3">
                                                            <span class="form-radio-sign">3</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fasilitas1" value="4">
                                                            <span class="form-radio-sign">4</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fasilitas1" value="5">
                                                            <span class="form-radio-sign">5</span>
                                                       </label>
                                                  </div>
                                             </div>

                                             <div class="form-group">
                                                  <label>2. Peralatan audio berkerja dengan baik</label>
                                                  <div class="form-check">
                                                       <label class="form-radio-label">
                                                            <input class="form-radio-input" type="radio" name="fasilitas2" value="1">
                                                            <span class="form-radio-sign">1</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fasilitas2" value="2">
                                                            <span class="form-radio-sign">2</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fasilitas2" value="3">
                                                            <span class="form-radio-sign">3</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fasilitas2" value="4">
                                                            <span class="form-radio-sign">4</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fasilitas2" value="5">
                                                            <span class="form-radio-sign">5</span>
                                                       </label>
                                                  </div>
                                             </div>

                                             <div class="form-group">
                                                  <label>3. Konsumsi yang disajikan memuaskan</label>
                                                  <div class="form-check">
                                                       <label class="form-radio-label">
                                                            <input class="form-radio-input" type="radio" name="fasilitas3" value="1">
                                                            <span class="form-radio-sign">1</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fasilitas3" value="2">
                                                            <span class="form-radio-sign">2</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fasilitas3" value="3">
                                                            <span class="form-radio-sign">3</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fasilitas3" value="4">
                                                            <span class="form-radio-sign">4</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fasilitas3" value="5">
                                                            <span class="form-radio-sign">5</span>
                                                       </label>
                                                  </div>
                                             </div>

                                             <div class="form-group">
                                                  <label>4. Suhu ruangan tepat untuk belajar</label>
                                                  <div class="form-check">
                                                       <label class="form-radio-label">
                                                            <input class="form-radio-input" type="radio" name="fasilitas4" value="1">
                                                            <span class="form-radio-sign">1</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fasilitas4" value="2">
                                                            <span class="form-radio-sign">2</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fasilitas4" value="3">
                                                            <span class="form-radio-sign">3</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fasilitas4" value="4">
                                                            <span class="form-radio-sign">4</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fasilitas4" value="5">
                                                            <span class="form-radio-sign">5</span>
                                                       </label>
                                                  </div>
                                             </div>

                                             <div class="form-group">
                                                  <label>5. Kursi dan meja nyaman untuk belajar</label>
                                                  <div class="form-check">
                                                       <label class="form-radio-label">
                                                            <input class="form-radio-input" type="radio" name="fasilitas5" value="1">
                                                            <span class="form-radio-sign">1</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fasilitas5" value="2">
                                                            <span class="form-radio-sign">2</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fasilitas5" value="3">
                                                            <span class="form-radio-sign">3</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fasilitas5" value="4">
                                                            <span class="form-radio-sign">4</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="fasilitas5" value="5">
                                                            <span class="form-radio-sign">5</span>
                                                       </label>
                                                  </div>
                                             </div>


                                             <div class="form-group">
                                                  <label>6. Berikan Masukan untuk fasilitas penunjang</label>
                                                  <textarea class="form-control" rows="4" name="suggestion5"></textarea>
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
                                                            <input class="form-radio-input" type="radio" name="mp1" value="1">
                                                            <span class="form-radio-sign">1</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="mp1" value="2">
                                                            <span class="form-radio-sign">2</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="mp1" value="3">
                                                            <span class="form-radio-sign">3</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="mp1" value="4">
                                                            <span class="form-radio-sign">4</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="mp1" value="5">
                                                            <span class="form-radio-sign">5</span>
                                                       </label>
                                                  </div>
                                             </div>

                                             <div class="form-group">
                                                  <label>2. Penyelenggara membantu saya dalam mengatasi kendala selama pembelajaran</label>
                                                  <div class="form-check">
                                                       <label class="form-radio-label">
                                                            <input class="form-radio-input" type="radio" name="mp2" value="1">
                                                            <span class="form-radio-sign">1</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="mp2" value="2">
                                                            <span class="form-radio-sign">2</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="mp2" value="3">
                                                            <span class="form-radio-sign">3</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="mp2" value="4">
                                                            <span class="form-radio-sign">4</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="mp2" value="5">
                                                            <span class="form-radio-sign">5</span>
                                                       </label>
                                                  </div>
                                             </div>

                                             <div class="form-group">
                                                  <label>3. Penyelenggara mampu menjembatani pembelajaran dari sesi ke sesi</label>
                                                  <div class="form-check">
                                                       <label class="form-radio-label">
                                                            <input class="form-radio-input" type="radio" name="mp3" value="1">
                                                            <span class="form-radio-sign">1</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="mp3" value="2">
                                                            <span class="form-radio-sign">2</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="mp3" value="3">
                                                            <span class="form-radio-sign">3</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="mp3" value="4">
                                                            <span class="form-radio-sign">4</span>
                                                       </label>
                                                       <label class="form-radio-label ml-3">
                                                            <input class="form-radio-input" type="radio" name="mp3" value="5">
                                                            <span class="form-radio-sign">5</span>
                                                       </label>
                                                  </div>
                                             </div>

                                             <div class="form-group">
                                                  <label>4. Berikan Masukan untuk penyelenggara</label>
                                                  <textarea class="form-control" rows="4" name="suggestion6"></textarea>
                                             </div>

                                        </div>
                                   </div>
                                   <!-- </form> -->
                              </div>
                              <p id="feedbackMessage" style="color: red; display: none;">**Feedback can only be provided on the last day of training.</p>
                              <input type="hidden" id="lastTrainingDay" name="lastTrainingDay" value="">
                              <input type="hidden" id="id_training" name="id_training" value="">
                              <div class="modal-footer">
                                   <center>
                                        <button type="submit" class="btn btn-primary" id="saveChangesButton">Konfirmasi Kehadiran</button>
                                   </center>
                              </div>
                         </form>
                    </div>
               </div>
          </div>
     </div>

</body>
<?php $this->load->view('admin/base/base_js');  ?>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>
     $(document).ready(function() {
          $('#list_peserta').hide();
          $('#list_peserta1').hide();

          $('#jenis_training').on('change', function() {
               var jenis = $(this).val();
               $('#list_peserta').hide();
               $('#list_peserta1').hide();
               if (jenis != '-') {
                    $.ajax({
                         url: '<?= base_url('absensi/get_training_by_jenis'); ?>',
                         method: 'POST',
                         data: {
                              jenis_training: jenis
                         },
                         dataType: 'json',
                         success: function(data) {
                              console.log(data);
                              $('#nama_training').empty();
                              $('#nama_training').append('<option value="-">-</option>');
                              $.each(data, function(index, value) {
                                   var selectedOption = $(this).find('option:selected');
                                   $('#nama_training').append('<option value="' + value.nama_training + '">' + value.nama_training + '</option>')
                              });
                         }
                    });
               } else {
                    $('#nama_training').empty();
                    $('#nama_training').append('<option value="-">-</option>');
               }
          });

          $('#nama_training').on('change', function() {
               var namaTraining = $(this).val();
               var jenisTraining = $('#jenis_training').val();

               if (namaTraining != '-') {
                    $.ajax({
                         url: '<?= base_url('absensi/get_training_by_jenis_and_nama'); ?>',
                         method: 'POST',
                         data: {
                              nama_training: namaTraining,
                              jenis_training: jenisTraining
                         },
                         dataType: 'json',
                         success: function(data) {
                              console.log(data);
                              console.log('ini data last :', data[0].end_date);
                              console.log(data[0].setup_id);
                              if (jenisTraining === 'INTERNAL') {
                                   $('#list_peserta').show();
                                   var listPeserta = $('#list_peserta tbody');
                                   listPeserta.empty();
                                   data.forEach(function(peserta) {
                                        var row = '<tr>' +
                                             '<td><input type="text" class="form-control mt-3 mb-3" value="' + peserta.npk + '" name="npk[]" readonly></td>' +
                                             '<td><input type="text" class="form-control username-input" value="' + peserta.nama_user + '" name="username[]" readonly></td>' +
                                             '<td>' +
                                             '<select class="form-control mt-3 mb-3" id="confirm" name="confirm[]">' +
                                             '<option value="-" selected> - </option>' +
                                             '<option value="Y">HADIR</option>' +
                                             '<option value="N">TIDAK HADIR</option>' +
                                             '</select>' +
                                             '</td>' +
                                             '</tr>';
                                        listPeserta.append(row);
                                   });
                              } else if (jenisTraining === 'EKSTERNAL') {
                                   $('#list_peserta1').show();
                                   console.log(data);
                                   var listPeserta1 = $('#list_peserta1 tbody');
                                   listPeserta1.empty();
                                   var row = '<tr>' +
                                        '<td><input type="number" class="form-control mt-3 mb-3 npk-input" name="npk[]" id="npk" maxlength="6"></td>' +
                                        '<td><input type="text" class="form-control username-input" name="username[]" id="username" readonly></td>' +
                                        '<td>' +
                                        '<select class="form-control" name="confirm[]">' +
                                        '<option value="-" selected> - </option>' +
                                        '<option value="Y">HADIR</option>' +
                                        '<option value="N">TIDAK HADIR</option>' +
                                        '</select>' +
                                        '</td>' +
                                        '</tr>';

                                   listPeserta1.append(row);
                                   $('.npk-input').on('input', function() {
                                        var npk = $(this).val();

                                        // Limit input to 6 digits
                                        if (npk.length > 6) {
                                             npk = npk.substring(0, 6);
                                             $(this).val(npk);
                                        }

                                        var usernameInput = $(this).closest('tr').find('.username-input');
                                        if (npk.length === 6) { // Only make the AJAX request if input is exactly 6 digits
                                             $.ajax({
                                                  type: "POST",
                                                  url: "<?= base_url('absensi/get_user_by_npk'); ?>",
                                                  dataType: "JSON",
                                                  data: {
                                                       npk: npk
                                                  },
                                                  success: function(response) {
                                                       console.log(response);
                                                       console.log(response.NAME);
                                                       usernameInput.val(response.NAME); // Adjust based on the JSON response
                                                  }
                                             });
                                        } else {
                                             usernameInput.val('');
                                        }
                                   });
                              }
                              $('#lastTrainingDay').val(data[0].end_date);
                              $('#id_training').val(data[0].setup_id);
                         }
                    });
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