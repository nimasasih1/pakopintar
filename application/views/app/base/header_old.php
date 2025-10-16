<?php  

	// var_dump($_SESSION['sess_userdata_pakopintar']);
	
	// var_dump($list_notifications);

	$roles_id = $_SESSION['sess_userdata_pakopintar']['roles_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title></title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<link rel="icon" href="<?php echo base_url();?>assets/img/brand/logo.png" type="image/png">

	<!-- Fonts and icons -->
	<script src="<?= base_url() ?>assets/js/plugin/webfont/webfont.min.js"></script>
	<script>
		WebFont.load({
			google: {"families":["Lato:300,400,700,900"]},
			custom: {"families":["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"], urls: ['<?= base_url() ?>assets/css/fonts.min.css']},
			active: function() {
				sessionStorage.fonts = true;
			}
		});
	</script>



	<!-- CSS Files -->
	<link rel="stylesheet" href="<?= base_url() ?>assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?= base_url() ?>assets/css/atlantis2.css">

	<!-- CSS Just for demo purpose, don't include it in your project -->
	<link rel="stylesheet" href="<?= base_url() ?>assets/css/demo.css">

	<style type="text/css">
		.nav-link.btn.btn-outline-primary {
			border-color: #fff;
		}

		.notif-icon {
			width: 40px !important;
		}

		.notif-new {
			background-color: #fff7de;
		}
	</style>
</head>
<body>
	<div class="wrapper">
		
		<div class="main-header no-box-shadow" data-background-color="blue2">
			<div class="nav-top">
				<div class="container d-flex flex-row">
					<button class="navbar-toggler sidenav-toggler2 ml-auto" type="button" data-toggle="collapse" data-target="collapse" aria-expanded="false" aria-label="Toggle navigation">
						<span class="navbar-toggler-icon">
							<i class="icon-menu"></i>
						</span>
					</button>
					
					<!-- <button class="topbar-toggler more"><i class="icon-options-vertical"></i></button> -->
					<!-- Logo Header -->
					<a href="<?= base_url('') ?>" class="logo d-flex align-items-center">
						<img src="<?= base_url() ?>assets/img/logo_only2.png" alt="navbar brand" class="navbar-brand" style="height: 35px;margin-right: 5px;">
						<span style="color: #fff;font-weight: bolder">PAKO PINTAR</span>
					</a>
					<!-- End Logo Header -->

					<!-- Navbar Header -->
					<nav class="navbar navbar-header-left navbar-expand-lg p-0">
						<ul class="navbar-nav page-navigation pl-md-3">
							<h3 class="title-menu d-flex d-lg-none"> 
								Menu 
								<div class="close-menu"> <i class="flaticon-cross"></i></div>
							</h3>
							
							<?php if ($roles_id == '3') { ?>
							<li class="nav-item">
								<a class="nav-link btn btn-outline-primary" href="<?= base_url();?>app/monitoring" >
									<b>Menu Admin</b>
								</a>
							</li>		
							<?php } ?>		

							<?php if ($roles_id == '6') { ?>
							<li class="nav-item">
								<a class="nav-link btn btn-outline-primary" href="<?= base_url();?>app/monitoring" >
									<b>Menu Admin</b>
								</a>
							</li>		
							<?php } ?>	
							
							<li class="nav-item">
								<a class="nav-link" href="<?= base_url('app/cari_kelas') ?>" >
									<b>Cari Kelas</b>
								</a>
							</li>

							<!-- <li class="nav-item">
								<a class="nav-link" href="<?= base_url();?>app/dashboard" >
									<b>Dashboard</b>
								</a>
							</li>	 -->
										
							<!-- <li class="nav-item">
								<a class="nav-link" href="<?= base_url('app/suggestion') ?>" >
									<b>Kelas Rekomendasi</b>
								</a>
							</li> -->
							<li class="nav-item ">
								<a class="nav-link" href="<?= base_url('app/progress_kelas') ?>" >
									<b>Progress Kelas</b>
								</a>
							</li>
							
							<li class="nav-item">
								<a class="nav-link" href="#" >
									<b>FAQ</b>
								</a>
							</li>														
						</ul>
					</nav>
					<nav class="navbar navbar-header navbar-expand-lg p-0">
						<div class="container-fluid p-0">
							<ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
								
								<li class="nav-item dropdown hidden-caret">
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
													
													<?php foreach ($list_notifications as $key => $value) { ?>
														<a href="<?= $value['target_link'] ?>" class="<?= $value['is_seen'] == 'N' ? 'notif-new' : '' ?>">
															<div class="notif-icon notif-primary" style="width: 40px !important;"> <i class="<?= $value['notif_icon'] ?>"></i> </div>
															<div class="notif-content">
																<span class="block" style="min-width: 30px !important;max-width: 200px !important"><?= $value['message'] ?></span>
																<span class="time">5 minutes ago</span> 
															</div>
														</a>
													<?php } ?>
													
													
													<!-- <a href="#">
														<div class="notif-img"> 
															<img src="<?= base_url() ?>assets/img/profile2.jpg" alt="Img Profile">
														</div>
														<div class="notif-content">
															<span class="block">
																Reza send messages to you
															</span>
															<span class="time">12 minutes ago</span> 
														</div>
													</a>
													<a href="#">
														<div class="notif-icon notif-danger"> <i class="fa fa-heart"></i> </div>
														<div class="notif-content">
															<span class="block">
																Farrah liked Admin
															</span>
															<span class="time">17 minutes ago</span> 
														</div>
													</a> -->
												</div>
											</div>
										</li>
										<li>
											<a class="see-all" href="javascript:void(0);">Lihat semua notifikasi<i class="fa fa-angle-right"></i> </a>
										</li>
									</ul>
								</li>
								
								
								
								<li class="nav-item dropdown hidden-caret">
									<a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="<?= base_url('app/user_profile') ?>" aria-expanded="false">
										<div class="avatar-sm">
											<img src="<?= base_url('uploads/') . $_SESSION['sess_userdata_pakopintar']['avatar'] ; ?>" alt="..." class="avatar-img rounded-circle">
										</div>
									</a>
									<ul class="dropdown-menu dropdown-user animated fadeIn">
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
									</ul>
								</li>
							</ul>
						</div>
					</nav>
					<!-- End Navbar -->
				</div>
				
			</div>
		</div>
