<?php  
	$cur_menu = isset($menu_name) ? $menu_name : '';	

	function is_menu($txt_menu,$cur_menu) {
		// global $cur_menu ;


		// echo $cur_menu;

		// return false;
		
		// return false;

		if ($txt_menu == $cur_menu) {
			echo 'active';
		}else{
			echo "tidak sama";
		}
	}

	$uname 		= $_SESSION['sess_userdata_pakopintar']['display_name'];
	$role 		= $_SESSION['sess_userdata_pakopintar']['roles_name'];
	$roles_id 	= $_SESSION['sess_userdata_pakopintar']['roles_id'];
	$roles_type	= $_SESSION['sess_userdata_pakopintar']['roles_type'];
	$roles_name	= $_SESSION['sess_userdata_pakopintar']['roles_name'];
	$is_trainer	= $sess_userdata_pakopintar['is_trainer'];
	$npk = $_SESSION['sess_userdata_pakopintar']['npk'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title>PAKO PINTAR</title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<link rel="icon" href="<?php echo base_url();?>assets/img/brand/logo.png" type="image/png">
	<link href="<?= base_url('assets/') ?>vendor/video-js/video-js.min.css" rel="stylesheet" />
	<link href="<?= base_url('assets/') ?>vendor/video-js/theme/fantasy/index.css" rel="stylesheet" />
	<link href="<?= base_url(); ?>assets/vendor/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css" rel="stylesheet" > 

	<!-- Fonts and icons -->
	<script src="<?= base_url(); ?>assets/js/plugin/webfont/webfont.min.js"></script>
	
	<script>
		WebFont.load({
			google: {"families":["Lato:300,400,700,900"]},
			custom: {"families":["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"], urls: ['<?= base_url(); ?>assets/css/fonts.min.css']},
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
	<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/nucleo/css/nucleo.css" type="text/css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/bootstrap/bootstrap-select.min.css" type="text/css"> 
	<!-- <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/pakopintar.css" type="text/css">  -->

	<style>
		table {
			white-space: nowrap !important;
		}

        body{
            background-image: url('<?= base_url('assets/img/bg.png') ?>');
            background-repeat:np-repeat;
			background-size: 30% auto; 
			background-attachment: fixed;
        }
        
        input {
            border-radius: 20px !important;
        }

        .card {
            /* box-shadow: rgba(0, 0, 0, 0.2) 0px 18px 50px -10px; */
        }

        .nav-pills.nav-primary .nav-link.active{
            background-color: #0098ff !important;
        }
	</style>
</head>
<body>
	<div class="wrapper">
		<div class="main-header ">
			<div class="logo-header" data-background-color="blue">
				
				<a href="<?=base_url('app/index');?>" class="logo">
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
					
					<ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
					
					<li class="nav-item dropdown hidden-caret" style="display: block;">
						<a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
							<i class="fa fa-bell"></i>
							 
							<?php if ($unread_notifications > 0) { ?>
								<span class="notification bg-danger"><?= $unread_notifications ?></span>
							<?php } ?>
						</a>
						<ul class="dropdown-menu notif-box animated fadeIn" aria-labelledby="notifDropdown">
							<?php if ($unread_notifications > 0) { ?>
							<li>
								<div class="dropdown-title">You have <?= $unread_notifications ?> new notification</div>
							</li>
							<?php } ?>
							<li>
								<div class="notif-scroll scrollbar-outer" style="overflow-y: scroll;min-height: 300px;">
									<div class="notif-center">
										
										<?php foreach ($list_notifications as $value) { ?>
											<a href="<?= $value['target_link'] ?>" class="<?= $value['is_seen'] == 'N' ? 'notif-new' : '' ?>">
												<div class="notif-icon notif-primary" style="width: 40px !important;"> <i class="<?= $value['notif_icon'] ?>"></i> </div>
												<div class="notif-content">
													<span class="block" style="min-width: 30px !important;max-width: 200px !important"><?= $value['message'] ?></span>
													<span class="time"><?= $value['creation_date']?></span> 
												</div>
											</a>
										<?php } ?>

									</div>
								</div>
							</li>
							<li>
								<!-- <a class="see-all" href="javascript:void(0);">Lihat semua notifikasi<i class="fa fa-angle-right"></i> </a> -->
							</li>
						</ul>
					</li>
						
						<li class="nav-item dropdown hidden-caret">
							<a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="<?= base_url('app/user_profile') ?>" aria-expanded="false">
								<div class="avatar-sm">
									<img onerror="this.onerror=null;this.src='<?= base_url() ?>/uploads/avatar/account.png';" src="https://<?= $_SERVER['HTTP_HOST']."/foto_karyawan/".$sess_userdata_pakopintar['npk'] ; ?>.png" alt="..." class="avatar-img rounded-circle">
								</div>
							</a>
							<!-- <ul class="dropdown-menu dropdown-user animated fadeIn">
								<div class="dropdown-user-scroll scrollbar-outer">
									<li>
										<div class="user-box">
											<div class="avatar-lg"><img src="<?= base_url('uploads/') . $_SESSION['sess_userdata_pakopintar']['avatar'] ; ?>" alt="image profile" class="avatar-img rounded"></div>
											<div class="u-text">
												<h4><?= $_SESSION['sess_userdata_pakopintar']['display_name'] ?></h4>
												<p class="text-muted"><?= $_SESSION['sess_userdata_pakopintar']['email'] ?></p><a href="<?= base_url('app/user_profile') ?>" class="btn btn-xs btn-secondary btn-sm">View Profile</a>
											</div>
										</div>
									</li>
									<li>
										<div class="dropdown-divider"></div>
										<a class="dropdown-item" href="<?= base_url('app/user_profile') ?>">My Profile</a>
										<div class="dropdown-divider"></div>
										<a class="dropdown-item" href="<?= base_url('app/account_setting') ?>">Account Setting</a>
										<div class="dropdown-divider"></div>
										<a class="dropdown-item" href="<?= base_url('auth/logout') ?>">Logout</a>
									</li>
								</div>
							</ul> -->
						</li>
					</ul>
				</div>
			</nav>
			<!-- End Navbar -->
		</div>
        
	<!-- <ul class="background"><li></li></ul> -->
	<!-- <div class="main-panel"> -->
		<div style="height:10%;"></div>
        <div class="container">
            <div class="row">
                <div class="wizard-container wizard-round col-lg-12">
                    <div class="wizard-header text-center">
                        <h3 class="wizard-title"><b>Survey</b> Pako Group</h3>
                        <small>This information will let us know more about you.</small>
                    </div>
                    

                    <div class="row">
                        <ul class="wizard-menu nav nav-pills nav-primary">
                            <li class="step" style="width: 33.3333% !important;">
                                <a class="nav-link <?= $bag == 1 ? 'active' : null ?>" href="#about" data-toggle="tab" aria-expanded="true"><i class="fa fa-file mr-2"></i> Budaya Perusahaan</a>
                            </li>
                            <li class="step" style="width: 33.3333% !important;">
                                <a class="nav-link <?= $bag == 2 ? 'active' : null ?>" href="#account" data-toggle="tab"><i class="fa fa-file mr-2"></i> Penerapan Budaya Perusahaan</a>
                            </li>
                            <li class="step" style="width: 33.3333% !important;">
                                <a class="nav-link <?= $bag == 3 ? 'active' : null ?>" href="#address" data-toggle="tab"><i class="fa fa-file mr-2"></i> Persepsi Lingkungan</a>
                            </li>
                        </ul>
                    </div>

                    <hr>
                    <?php if($bag == 1){ ?>
                        <div class="alert alert-warning mt-3">
                            <h5><b>Petunjuk Pengisian</b></h5>
                            <ul>
                                <li>
                                    Bagian pertama terdiri dari 39 pernyataan yang berkaitan dengan Visi, Misi, dan Budaya PAKO Group
                                </li>
                                <li>
                                    Setiap pernyataan wajib dijawab/diisi sesuai dengan pemahaman Bapak/Ibu
                                </li>
                                <li>
                                    <b>Pilihlah salah satu jawaban</b> dari kedua pilihan (YA / TIDAK) pada setiap pernyataan.
                                </li>
                                <li>
                                    Jika ingin mengganti jawaban, Bapak/Ibu langsung dapat memilih pilihan jawaban yang lain pada pernyataan terkait.
                                </li>
                            </ul>
                            <h5><b>Pedoman pilihan jawaban:</b></h5>
                            <ul>
                                <li>
                                    YA, jika Bapak/Ibu setuju (sepakat) dengan pernyataan yang tersedia
                                </li>
                                <li>
                                    TIDAK, jika Bapak/Ibu tidak setuju dengan pernyataan yang tersedia
                                </li>
                            </ul>
                        </div>
                    <?php }elseif($bag == 2){ ?>
                        <div class="alert alert-warning mt-3">
                            <h5><b>Petunjuk Pengisian</b></h5>
                            <ul>
                                <li>
                                    Bagian pertama terdiri dari 41 pernyataan yang berkaitan dengan Visi, Misi, dan Budaya PAKO Group
                                </li>
                                <li>
                                    Setiap pernyataan wajib dijawab/diisi sesuai dengan pemahaman/penerapan Bapak/Ibu
                                </li>
                                <li>
                                    <b>Pilihlah salah satu jawaban</b> dari 6 skala pada setiap pertanyaan
                                </li>
                                <li>
                                    Jika ingin mengganti jawaban, Bapak/Ibu langsung dapat memilih pilihan jawaban yang lain pada pernyataan terkait.
                                </li>
                            </ul>
                            <h5><b>Pedoman pilihan jawaban:</b></h5>
                            <ul>
                                <li>
                                    Skala 1 : TIDAK PERNAH
                                </li>
                                <li>
                                    Skala 2 : JARANG
                                </li>
                                <li>
                                    Skala 3 : KADANG KADANG
                                </li>
                                <li>
                                    Skala 4 : CUKUP SERING
                                </li>
                                <li>
                                    Skala 5 : SERING
                                </li>
                                <li>
                                    Skala 6 : SELALU
                                </li>
                            </ul>
                        </div>
                    <?php }elseif($bag == 3){ ?>
                        <div class="alert alert-warning mt-3">
                            <h5><b>Petunjuk Pengisian</b></h5>
                            <ul>
                                <li>
                                    Bagian pertama terdiri dari 41 pernyataan yang berkaitan dengan Visi, Misi, dan Budaya PAKO Group
                                </li>
                                <li>
                                    Setiap pernyataan wajib dijawab/diisi sesuai dengan pemahaman/penerapan Bapak/Ibu
                                </li>
                                <li>
                                    <b>Pilihlah salah satu jawaban</b> dari 4 skala pada setiap pernyataan.
                                </li>
                                <li>
                                    Jika ingin mengganti jawaban, Bapak/Ibu langsung dapat memilih pilihan jawaban yang lain pada pernyataan terkait.
                                </li>
                            </ul>
                            <h5><b>Pedoman pilihan jawaban:</b></h5>
                            <ul>
                                <li>
                                    Skala 1 : SANGAT TIDAK SETUJU (STS)
                                </li>
                                <li>
                                    Skala 2 : TIDAK SETUJU (TS)
                                </li>
                                <li>
                                    Skala 3 : CUKUP TIDAK SETUJU (CTS)
                                </li>
                                <li>
                                    Skala 4 : CUKUP SETUJU (CS)
                                </li>
                                <li>
                                    Skala 5 : SETUJU (S)
                                </li>
                                <li>
                                    Skala 6 : SANGAT SETUJU (SS)
                                </li>
                            </ul>
                        </div>
                    <?php }?>


                    <div class="nav fade">
                        <?php $total_soal = count($list_survey); foreach ($list_survey as $key => $value) {  ?>
                            <a class="nav-link" hidden data-toggle="tab" href="#nav_<?= ($key+1) ?>" id="a_nav_<?= ($key+1) ?>"></a>
                        <?php } ?>
                    </div>
                    
                    <div class="progress">
                        <div class="progress-bar progress-bar-striped bg-primary" id="bar-progress" role="progressbar" style="width: <?= ROUND($total_entry/$total_soal_all*100) ?>%" aria-valuenow="<?= ROUND($total_entry/$total_soal_all*100) ?>" aria-valuemin="0" aria-valuemax="100" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?= ROUND($total_entry/$total_soal_all*100) ?>%"><?= ROUND($total_entry/$total_soal_all*100) ?>%</div>
                    </div>
                    <input type="hidden" value="<?= $total_entry ?>" readonly class="form-control" id="total_entry">

                    <form method="POST" action="<?= base_url('app/submit_survey/'.$bag) ?>">
                        <div class="tab-content" id="myTabContent">
                            <?php $nn=1; foreach ($list_survey as $key => $value) {  ?>
                                <input type="hidden" value="<?= $value['id'] ?>" name="id_soal[]">
                                <input type="hidden" value="<?=$value['soal']?>" name="soal<?= $value['id'] ?>">
                                <input type="hidden" value="<?= $value['key'] ?>" name="key<?= $value['id'] ?>">
                                <!-- <input type="hidden" value="<?= $value['bag'] ?>" name="bag<?= $value['id'] ?>"> -->
                                <input type="hidden" id="current_answer<?= $value['id'] ?>" class="form-control" readonly>

                                <div class="tab-pane <?= $nn == 1 ? ' active' : '' ?>" id="nav_<?= $key+1 ?>" >
                                    <div class="row wrapper-soal mt-5" >
                                        <div class="col-md-12">
                                            <div class="card">
                                                <!-- <div class="card-header">Soal <b><?= $nn ?></b> dari <?= $total_soal ?></div> -->
                                                <div class="card-body">
                                                    <div class="row">
                                                        <?php if($value['id'] == 279){ ?>
                                                        <div class="col-lg-2 text-center mx-auto">
                                                            <img src="<?= base_url() ?>assets/img/img-survey.png" class="img-fluid">
                                                        </div>
                                                        <?php } ?>
                                                        <div class="col-md-10 mb-4">
                                                            <h3>
                                                                <?= $value['soal'] ?>
                                                            </h3>
                                                        </div>
                                                    </div>

                                                    <div class="row mb-3">
                                                        <div class="col-6 <?= $bag != 1 ? 'col-lg-4' : null ?>">
                                                            <div class="selectgroup w-100">
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="rad_<?= $value['id'] ?>" id-soal="<?= $value['id'] ?>" id-key="<?= $key ?>" value="<?= $value['opsi_1'] ?>" class="selectgroup-input opt_jawaban" required  >
                                                                    <span class="selectgroup-button">
                                                                        <div class="card p-3 pilihan" kode_jawaban="B" no_soal="0"  >
                                                                            <div class="d-flex align-items-center">
                                                                                <span class="stamp stamp-md bg-primary mr-3">
                                                                                    1
                                                                                </span>
                                                                                <div>
                                                                                    <h5 class="mb-1"><?= $value['opsi_1'] ?></h5>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <div class="col-6 <?= $bag != 1 ? 'col-lg-4' : null ?>">
                                                            <div class="selectgroup w-100">
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="rad_<?= $value['id'] ?>" id-soal="<?= $value['id'] ?>" id-key="<?= $key ?>" value="<?= $value['opsi_2'] ?>" class="selectgroup-input opt_jawaban" required >
                                                                    <span class="selectgroup-button">
                                                                        <div class="card p-3 pilihan" kode_jawaban="B" no_soal="0"  >
                                                                            <div class="d-flex align-items-center">
                                                                                <span class="stamp stamp-md bg-primary mr-3">
                                                                                    2
                                                                                </span>
                                                                                <div>
                                                                                    <h5 class="mb-1"><?= $value['opsi_2'] ?></h5>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <?php if($bag != 1){ ?>
                                                        <div class="col-lg-4 col-6">
                                                            <div class="selectgroup w-100">
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="rad_<?= $value['id'] ?>" id-soal="<?= $value['id'] ?>" id-key="<?= $key ?>" value="<?= $value['opsi_3'] ?>" class="selectgroup-input opt_jawaban" required >
                                                                    
                                                                    <span class="selectgroup-button">
                                                                        <div class="card p-3 pilihan" kode_jawaban="B" no_soal="0"  >
                                                                            <div class="d-flex align-items-center">
                                                                                <span class="stamp stamp-md bg-primary mr-3">
                                                                                    3
                                                                                </span>
                                                                                <div>
                                                                                    <h5 class="mb-1"><?= $value['opsi_3'] ?></h5>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-4 col-6">
                                                            <div class="selectgroup w-100">
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="rad_<?= $value['id'] ?>" id-soal="<?= $value['id'] ?>" id-key="<?= $key ?>" value="<?= $value['opsi_4'] ?>" class="selectgroup-input opt_jawaban" required >
                                                                    <span class="selectgroup-button">
                                                                        <div class="card p-3 pilihan" kode_jawaban="B" no_soal="0"  >
                                                                            <div class="d-flex align-items-center">
                                                                                <span class="stamp stamp-md bg-primary mr-3">
                                                                                    4
                                                                                </span>
                                                                                <div>
                                                                                    <h5 class="mb-1"><?= $value['opsi_4'] ?></h5>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-4 col-6">
                                                            <div class="selectgroup w-100">
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="rad_<?= $value['id'] ?>" id-soal="<?= $value['id'] ?>" id-key="<?= $key ?>" value="<?= $value['opsi_5'] ?>" class="selectgroup-input opt_jawaban" required >
                                                                    <span class="selectgroup-button">
                                                                        <div class="card p-3 pilihan" kode_jawaban="B" no_soal="0"  >
                                                                            <div class="d-flex align-items-center">
                                                                                <span class="stamp stamp-md bg-primary mr-3">
                                                                                    5
                                                                                </span>
                                                                                <div>
                                                                                    <h5 class="mb-1"><?= $value['opsi_5'] ?></h5>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-4 col-6">
                                                            <div class="selectgroup w-100">
                                                                <label class="selectgroup-item">
                                                                    <input type="radio" name="rad_<?= $value['id'] ?>" id-soal="<?= $value['id'] ?>" id-key="<?= $key ?>" value="<?= $value['opsi_6'] ?>" class="selectgroup-input opt_jawaban" required >
                                                                    <span class="selectgroup-button">
                                                                        <div class="card p-3 pilihan" kode_jawaban="B" no_soal="0"  >
                                                                            <div class="d-flex align-items-center">
                                                                                <span class="stamp stamp-md bg-primary mr-3">
                                                                                    6
                                                                                </span>
                                                                                <div>
                                                                                    <h5 class="mb-1"><?= $value['opsi_6'] ?></h5>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <?php } ?>

                                                    </div>

                                                </div>
                                                <div class="card-footer text-center ">
                                                    <div class="align-items-center">
                                                    <?php if ($nn > 1 ) {  ?>
                                                        <a class="btn btn-primary btn-border key-btn-soal<?= $value['id'] ?>" type-btn="prev" curr_id_soal="<?= $value['id'] ?>" hidden page-target="a_nav_<?= ($key) ?>"><i class="fas fa-arrow-left mr-2"></i> Sebelumnya</a>
                                                    <?php } ?>

                                                    <?php if ($nn < $total_soal) {  ?>
                                                        <a class="btn btn-primary btn-border ml-2 key-btn-soal<?= $value['id'] ?>" type-btn="next" curr_id_soal="<?= $value['id'] ?>" hidden page-target="a_nav_<?= ($key+2) ?>" > Selanjutnya<i class="fas fa-arrow-right ml-2"></i> </a>
                                                    <?php } ?>

                                                    <?php if ($nn == $total_soal) {  ?>
                                                        <button class="btn btn-primary ml-2" type="submit">Submit Jawaban</button>
                                                    <?php  } ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            
                            <?php $nn++; } ?>
                        
                        </div>
                    </form>

                </div>
            </div>
        </div>
        

<?php $this->load->view('app/base/base_js');  ?>

<script>
    // Code for the Validator
    // var $validator = $('.wizard-container form').validate({
    //     validClass : "success",
    //     highlight: function(element) {
            // $(element).closest('.form-group').removeClass('has-success').addClass('has-error');
        //     swal('Pastikan semua sudah di isi.','','error');
        //     location.reload();
        // },
        // success: function(element) {
            // alert();
            // $(element).closest('.form-group').removeClass('has-error').addClass('has-success');
    //     }
    // });

    $("a[page-target]").click(function(e){
		$('#' + $(this).attr('page-target')).trigger("click");

        var current_id_soal = parseInt($(this).attr('curr_id_soal'))+1; // Check soal setelahnya jika belum diisi
        if($('#current_answer'+current_id_soal).val() == '' && $(this).attr('type-btn') == 'next'){
            var total_entry = parseInt($('#total_entry').val());
            $('#total_entry').val(total_entry+1);
            
            var percent_progress = Math.round((total_entry+1)/<?= $total_soal_all ?>*100);
            $('#bar-progress').css('width',percent_progress+'%');
            $('#bar-progress').html(percent_progress+'%');
        }
	});

    $('.selectgroup-input').change(function(){
        var id_soal = $(this).attr('id-soal');
        if ($(this).is(':checked')) {
            $('.key-btn-soal'+id_soal).removeAttr('hidden');
            $('#current_answer'+id_soal).val($(this).val());

            // $(this).closest('.btn_next_soal').hide();
            // if ($(this).closest('.btn_next_soal').hasClass('disabled')) {
            //     $(this).closest('.btn_next_soal').removeClass('disabled');
            // }
        }
        // else{
        //     $('#id-key'+key).Attr('hidden',true);
        // }
    });
</script>

<script>
    $(document).ready(function(){
        $(window).bind("beforeunload",function(event) {
            // return "You have some unsaved changes";
            // return swal('','','error');
        });
    });
</script>
</body>

</html>