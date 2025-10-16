<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>PAKO PINTAR</title>
    <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
    <link rel="icon" href="<?php echo base_url(); ?>assets/img/brand/logo.png" type="image/png">
    <link href="<?= base_url('assets/') ?>vendor/video-js/video-js.min.css" rel="stylesheet" />
    <link href="<?= base_url('assets/') ?>vendor/video-js/theme/fantasy/index.css" rel="stylesheet" />
    <link href="<?= base_url(); ?>assets/vendor/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css" rel="stylesheet">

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
    <!-- <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/pakopintar.css" type="text/css">  -->

    <style>
        table {
            white-space: nowrap !important;
        }

        body {
            background-image: url('<?= base_url('assets/img/bg.png') ?>');
            background-size: 30% auto;
            background-attachment: fixed;
        }

        input {
            border-radius: 20px !important;
        }

        .card {
            box-shadow: rgba(0, 0, 0, 0.2) 0px 18px 50px -10px;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="main-header ">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="blue">

                <a href="<?= base_url('app/index'); ?>" class="logo">
                    <span style="color: #fff;font-weight: bolder;">PAKO PINTAR</span>
                </a>
                <!-- <button class="navbar-toggler sidenav-toggler ml-auto" id="btn_toggle" type="button" data-toggle="collapse" data-target="collapse" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon">
						<i class="icon-menu"></i>
					</span>
				</button> -->
                <button class="topbar-toggler more"><i class="icon-options-vertical"></i></button>
                <!-- <div class="nav-toggle">
					<button class="btn btn-toggle toggle-sidebar">
						<i class="icon-menu"></i>
					</button>
				</div> -->
            </div>
            <!-- End Logo Header -->

            <!-- Navbar Header -->
            <nav class="navbar navbar-header navbar-expand-lg" data-background-color="blue2">

                <div class="container-fluid">
                </div>
            </nav>
            <!-- End Navbar -->
        </div>

        <div style="height:12%;"></div>
        <div class="container-fluid">
            <div class="page-inner" style="padding-top: 0px;">
                <div class="row">
                    <div class="col-lg-11 ml-auto mr-auto">
                        <div class="card" style="border-radius:15px !important;">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12 text-center">
                                        <h1>PAKO GROUP</h1>
                                    </div>
                                    <div class="col-12 text-center">
                                        <span class="badge badge-primary">APPROVAL</span>
                                    </div>
                                    <hr width="70%">
                                    <div class="col-12">
                                        <div class="row">
                                            <div class="col-1">
                                                <img src="<?= base_url('assets/img/logo-form.png') ?>" class="img-fluid" alt="logo">
                                            </div>
                                            <div class="col">
                                                <tr>
                                                    <td>PT.INKOASKU - PT.PAKOAKUINA</td><br>
                                                    <td>Jl. Gaya Motor Raya - Sunter II; Jakarta-Indonesia. Telp. 651-1228 Fax. 6507502</td><br>
                                                    <td>Jl. Surya Madya III, Kav I-35, Kawasan Industri Suryacipta, Karawang Timur. Jawa Barat Telp : (0267) 440710 Fax : (0267) 440665</td>
                                                </tr>
                                            </div>
                                        </div>
                                    </div>
                                    <hr width="90%">
                                    <div class="col-12 text-center mt-2">
                                        <h3><i><b>Form Permintaan Training</b> <u><?= $data['type_process'] ?></u></i></h3>
                                    </div>
                                    <hr width="90%">
                                    <div class="col-12">
                                        <table>
                                            <tr>
                                                <td>Pemohon</td>
                                                <td>:</td>
                                                <td><?= $data['NAME'] ?></td>
                                            </tr>
                                            <tr>
                                                <td>Departement</td>
                                                <td>:</td>
                                                <td><?= $data['dept'] ?></td>
                                            </tr>
                                            <tr>
                                                <td>Periode (Tahun)</td>
                                                <td>:</td>
                                                <td><?= $data['period'] ?></td>
                                            </tr>
                                        </table>
                                        <div class="font-weight-bold mt-3">
                                            <td><u>PT PAKOAKUINA 2W/PT PAKOAKUINA 4W/INKOASKU</u>
                                        </div>
                                    </div>
                                    <div class="col-12 mt-3">
                                        <div class="table-responsive">
                                            <table class="table text-center">
                                                <thead class="thead-light text-white">
                                                    <tr>
                                                        <th>NAMA PESERTA</th>
                                                        <th>JUDUL TRAINING</th>
                                                        <th>KATEGORI TRAINING</th>
                                                        <th>KURIKULIM TRAINING</th>
                                                        <th>AGENDA</th>
                                                        <th>#</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td><?= $data['list_employee'] ?></td>
                                                        <td><?= $data['class_name'] ?></td>
                                                        <td><?= $data['class_tipe'] ?></td>
                                                        <td><?= $data['class_category'] ?></td>
                                                        <td><?= date('M Y', strtotime($data['start_date'])) ?></td>
                                                        <td><button class="btn btn-sm btn-rounded btn-outline-info" onclick="showdetail(<?= $data['id'] ?>);"><i class="fas fa-eye"></i></button></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <?php if ($data['type_process'] == 'EKSTERNAL') { ?>
                                        <div class="col-lg-6"></div>
                                    <?php } else { ?>
                                        <div class="col-lg-9"></div>
                                    <?php } ?>
                                    <div class="text-right <?= ($data['type_process'] == 'EKSTERNAL') ? "col-lg-6" : "col-lg-3" ?>">
                                        <div class="table-responsive">
                                            <table class="table table-bordered text-center">
                                                <tr>
                                                    <?php if ($data['type_process'] == 'EKSTERNAL') { ?>
                                                        <td>Diketahui</td>
                                                    <?php } ?>
                                                    <td>Disetujui</td>
                                                </tr>
                                                <tr>
                                                    <?php if ($data['type_process'] == 'EKSTERNAL') { ?>
                                                        <td style="padding:10px !important;">
                                                            <?php if ($data['sts_form'] >= 2) {
                                                                if ($data['status'] == 2) { ?>
                                                                    <a class="btn btn-sm btn-success" title="approve" href="<?= base_url('page/approve_/' . $data['next_apv'] . '/' . $id_notif) ?>"><i class="fas fa-check"></i></a>
                                                                    <a class="btn btn-sm btn-danger" title="reject" href="<?= base_url('page/approve_/' . ($data['status'] + 1) . '/' . $id_notif) ?>"><i class="fas fa-times"></i></a>
                                                                    <?php } else {
                                                                    if ($data['status'] == 3) { ?>
                                                                        <button class="btn btn-sm btn-danger" disabled><i class="fas fa-times"></i></button>
                                                                    <?php } else { ?>
                                                                        <button class="btn btn-sm btn-success" disabled><i class="fas fa-check"></i></button>
                                                            <?php }
                                                                }
                                                            } ?>
                                                        </td>
                                                    <?php } ?>
                                                    <td>
                                                        <?php if ($data['status'] == 0) { ?>
                                                            <a class="btn btn-sm btn-success" title="approve" href="<?= base_url('page/approve_/' . $data['next_apv'] . '/' . $id_notif) ?>"><i class="fas fa-check"></i></a>
                                                            <a class="btn btn-sm btn-danger" title="reject" href="<?= base_url('page/approve_/' . ($data['status'] + 1) . '/' . $id_notif) ?>"><i class="fas fa-times"></i></a>
                                                            <?php } else {
                                                            if ($data['status'] == 1) { ?>
                                                                <button class="btn btn-sm btn-danger" disabled><i class="fas fa-times"></i></button>
                                                            <?php } else { ?>
                                                                <button class="btn btn-sm btn-success" disabled><i class="fas fa-check"></i></button>
                                                        <?php }
                                                        } ?>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <?php if ($data['type_process'] == 'EKSTERNAL') { ?>
                                                        <td>Atasan 2</td>
                                                    <?php } ?>
                                                    <td>Atasan 1</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal_na" tabindex="-1" role="dialog" aria-labelledby="addUsers" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <!-- <h5 class="modal-title" id="exampleModalLabel">TNA Request</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button> -->
                    </div>
                    <div class="modal-body">

                        <div class="row mt-4">
                            <div class="col-md-8 mx-auto text-center">
                                <span class="badge badge-primary badge-pill">Pengajuan</span>
                                <!-- <h1 class="mt-0"><b>TRAINING NEED ANALYZES</b></h1> -->
                                <h3><i><b>Form Permintaan Training</b> <u><?= $data['type_process'] ?></u></i></h3>
                                <h5 class="mt-0"><b>PAKO GROUP</b></h5>
                            </div>
                        </div>

                        <hr style="width:30%">

                        <div class="row justify-content-center m-0">
                            <div class="col-md-10">
                                <form method="POST">
                                    <h6 class="heading-small text-muted"><b>Rencana Manpower</b></h6>
                                    <hr class="mt-2 mb-2">

                                    <div class="pl-5">
                                        <!-- <form method="GET"> -->
                                        <div class="form-group form-show-validation row ">
                                            <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">LIST EMPLOYEE</label>
                                            <input type="hidden" name="txt_npk1" id="txt_npk1">
                                            <div class="col-lg-9 col-md-9 col-sm-8">
                                                <textarea class="form-control" id="nama" name="nama" rows="5" style="height: 100%;" disabled=""></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group form-show-validation row ">
                                            <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">KATEGORI TRAINING</label>
                                            <div class="col-lg-9 col-md-9 col-sm-8">
                                                <input type="text" name="jenis_pengembangan" id="jenis_pengembangan" class="form-control" disabled="">
                                            </div>
                                        </div>
                                        <!-- </form> -->
                                    </div>

                                    <h6 class="heading-small text-muted"><b>Informasi Training</b></h6>
                                    <hr class="mt-2 mb-2">

                                    <div class="pl-5">
                                        <!-- <form method="GET"> -->
                                        <div class="form-group form-show-validation row ">
                                            <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Kurikulum Training</label>
                                            <div class="col-lg-9 col-md-9 col-sm-8">
                                                <input type="text" name="kategori" id="kategori" class="form-control" disabled="">
                                            </div>
                                        </div>
                                        <div class="form-group form-show-validation row ">
                                            <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Jenis Training</label>
                                            <div class="col-lg-9 col-md-9 col-sm-8">
                                                <input type="text" name="proses_pengembangan" id="proses_pengembangan" class="form-control" disabled="">
                                            </div>
                                        </div>
                                        <div class="form-group form-show-validation row ">
                                            <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Judul Training</label>
                                            <div class="col-lg-9 col-md-9 col-sm-8">
                                                <input type="text" name="judulpengembangan" id="judulpengembangan" class="form-control" disabled="">
                                            </div>
                                        </div>
                                        <div class="form-group form-show-validation row ">
                                            <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tanggal Mulai</label>
                                            <div class="col-lg-3 col-md-3 col-sm-3">
                                                <input type="text" name="tglmulai" id="tglmulai" class="form-control" disabled="">
                                            </div>
                                            <!-- <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tanggal Selesai</label>
                                            <div class="col-lg-3 col-md-3 col-sm-3">
                                                <input type="text" name="tglselesai" id="tglselesai" class="form-control" disabled="">
                                            </div> -->
                                        </div>
                                        <!-- <div class="form-group form-show-validation row ">
                                            <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Lokasi</label>
                                            <div class="col-lg-9 col-md-9 col-sm-8">
                                                <input type="text" name="lokasi" id="lokasi" class="form-control" disabled="">
                                            </div>
                                        </div> -->
                                        <!-- <div class="form-group form-show-validation row ">
                                            <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Latar Belakang<br> Training </label>
                                            <div class="col-lg-9 col-md-9 col-sm-8">
                                                <textarea class="form-control" id="latbel" name="latbel" rows="5" style="height: 100%;" disabled=""></textarea>
                                            </div>
                                        </div> -->
                                        <div class="form-group form-show-validation row ">
                                            <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tujuan Pelatihan</label>
                                            <div class="col-lg-9 col-md-9 col-sm-8">
                                                <textarea class="form-control" id="tujpel" name="tujpel" rows="5" style="height: 100%;" disabled=""></textarea>
                                            </div>
                                        </div>
                                        <!-- <div class="form-group form-show-validation row ">
                                            <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Materi Pelatihan</label>
                                            <div class="col-lg-9 col-md-9 col-sm-8">
                                                <textarea class="form-control" id="matpel" name="matpel" rows="5" style="height: 100%;" disabled=""></textarea>
                                            </div>
                                        </div> -->
                                        <!-- </form> -->
                                    </div>
                                    <h6 class="heading-small text-muted"><b>Data Trainer</b></h6>
                                    <hr class="mt-2 mb-2">

                                    <div class="pl-5">
                                        <!-- <form method="GET"> -->
                                        <div class="form-group form-show-validation row ">
                                            <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Penyelenggara</label>
                                            <div class="col-lg-9 col-md-9 col-sm-8">
                                                <input type="text" name="penyelenggara" id="penyelenggara" class="form-control" disabled="">
                                            </div>
                                        </div>
                                        <div class="form-group form-show-validation row ">
                                            <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Instruktur</label>
                                            <div class="col-lg-9 col-md-9 col-sm-8">
                                                <input type="text" name="instruktur" id="instruktur" class="form-control" disabled="">
                                            </div>
                                        </div>
                                        <!-- <div class="form-group form-show-validation row ">
                                            <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Biaya Training</label>
                                            <div class="col-lg-9 col-md-9 col-sm-8">
                                                <input type="text" name="biaya" id="biaya" class="form-control" disabled="">
                                            </div>
                                        </div> -->
                                        <!-- </form> -->
                                    </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-sm btn-rounded btn-outline-danger" data-dismiss="modal">Tutup</button>
                    </div>

                </div>
            </div>
        </div>

        <?php $this->load->view('app/base/base_js');  ?>

        <script type="text/javascript">
            function showdetail(id) {
                $('#nama').text('');
                $('#jenis_pengembangan').val('');
                $('#kategori').val('');
                $('#proses_pengembangan').val('');
                $('#judulpengembangan').val('');
                $('#tglmulai').val('');
                // $('#tglselesai').val('');
                // $('#lokasi').val('');
                $('#latbel').text('');
                $('#tujpel').text('');
                $('#matpel').text('');
                $('#penyelenggara').val('');
                $('#instruktur').val('');
                $('#biaya').val(0);

                $.ajax({
                    type: "POST",
                    url: "<?= base_url('page/tna_form_detail'); ?>",
                    dataType: "JSON",
                    data: {
                        id: id
                    },
                    success: function(result) {
                        // console.log(result);
                        // return false;
                        var text_nama = '';
                        var text_nama_temp = result.nama_karyawan.split(",");
                        if (text_nama_temp.length > 1) {
                            for (i = 0; i < text_nama_temp.length; i++) {
                                text_nama += (i + 1) + '. ' + text_nama_temp[i] + '\n';
                                // alert(text_nama_temp[i]);
                                // return false;
                            }
                        } else {
                            text_nama = '1. ' + result.nama_karyawan;
                        }
                        $('#nama').text(text_nama);
                        $('#jenis_pengembangan').val(result.class_tipe);
                        $('#kategori').val(result.class_category);
                        $('#proses_pengembangan').val(result.type_process);
                        $('#judulpengembangan').val(result.class_name);
                        if (result.class_name == 'lainnya') {
                            $('#judulpengembangan').val(result.other_class);
                        }
                        $('#tglmulai').val(result.tglmulai);
                        // $('#tglselesai').val(result.tglselesai);
                        // $('#lokasi').val(result.lokasi);
                        $('#latbel').text(result.latar_belakang);
                        $('#tujpel').text(result.tujuan);
                        $('#matpel').text(result.materi);
                        $('#penyelenggara').val(result.penyelenggara);
                        $('#instruktur').val(result.trainer);
                        $('#biaya').val(result.biaya);

                        $('#modal_na').modal('toggle');
                        $('#modal_na').modal('show');
                    }
                });
            }
        </script>

</body>

</html>