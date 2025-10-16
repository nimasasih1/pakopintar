<?php  
	$cur_menu = isset($menu_name) ? $menu_name : '';	

	function is_menu($txt_menu,$cur_menu)
	{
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
	$is_trainer	= $_SESSION['sess_userdata_pakopintar']['is_trainer'];
	$npk 		= $_SESSION['sess_userdata_pakopintar']['npk'];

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
                        <!-- <small>This information will let us know more about you.</small> -->
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-lg-5 mx-auto text-center">
                            <img src="<?= base_url() ?>assets/img/test_success.png" class="img-fluid">
                            <p>
                                Terimakasih sudah mengisi survey.<br>
                                Pendapatmu sangat berarti bagi kami.
                            </p>
                        </div>
                        <div class="col-12 text-center">
                            <button class="btn btn-md btn-rouneded btn-primary" onclick="location.href='<?= base_url() ?>'">Kembali</button>
                        </div>
                    </div>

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
	});

    $('.selectgroup-input').change(function(){
        if ($(this).is(':checked')) {
            $(this).closest('.btn_next_soal').hide();
            if ($(this).closest('.btn_next_soal').hasClass('disabled')) {
                $(this).closest('.btn_next_soal').removeClass('disabled');
            }
        }
    });
</script>

<script>
    // $(document).ready(function(){
    //     $(window).bind("beforeunload",function(event) {
    //         return "You have some unsaved changes";
    //     });
    // });
</script>
</body>

</html>