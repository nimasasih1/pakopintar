<?php
$cur_menu = isset($menu_name) ? $menu_name : '';

function is_menu($txt_menu, $cur_menu)
{

	if ($txt_menu == $cur_menu) {
		echo 'active';
	} else {
		echo "tidak sama";
	}
}
$username = $_SESSION['sess_userdata_pakopintar']['username'];
$uname 		= $_SESSION['sess_userdata_pakopintar']['display_name'];
$role 		= $_SESSION['sess_userdata_pakopintar']['roles_name'];
$roles_id 	= $_SESSION['sess_userdata_pakopintar']['roles_id'];
$roles_type	= $_SESSION['sess_userdata_pakopintar']['roles_type'];
// $roles_name	= $_SESSION['sess_userdata_pakopintar']['roles_name'];
$is_trainer	= $sess_userdata_pakopintar['is_trainer'];
$npk = $_SESSION['sess_userdata_pakopintar']['npk'];
$KJ = $_SESSION['sess_userdata_pakopintar']['KJ'];
$UNIT = $_SESSION['sess_userdata_pakopintar']['UNIT'];
$POSITION_NAME = $_SESSION['sess_userdata_pakopintar']['POSITION_NAME'];
// $grade_access = $_SESSION['sess_userdata_pakopintar']['access'];

?>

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
			background-repeat: np-repeat;
			background-size: 30% auto;
			background-attachment: fixed;
		}

		.card {
			/* box-shadow: rgb(38, 57, 77) 0px 20px 30px -10px !important; */
			box-shadow: 0px 4px 8px -2px rgba(9, 30, 66, 0.25), 0px 0px 0px 1px rgba(9, 30, 66, 0.08);
			border-radius: 1.25em !important;
		}

		/* body.modal-open .page-inner{
			-webkit-filter: blur(1px);
			-moz-filter: blur(1px);
			-o-filter: blur(1px);
			-ms-filter: blur(1px);
			filter: blur(1px);
		} */
		.nav-collapse .subnav {
			padding-left: 20px;
		}

		.nav-collapse .subnav .sub-item {
			font-size: 0.95em;
			color: #888;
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
					<!-- <img src="<?= base_url(); ?>assets/img/logo.svg" alt="navbar brand" class="navbar-brand"> -->
				</a>
				<button class="navbar-toggler sidenav-toggler ml-auto" id="btn_toggle" type="button" data-toggle="collapse" data-target="collapse" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon">
						<i class="icon-menu"></i>
					</span>
				</button>
				<button class="topbar-toggler more"><i class="icon-options-vertical"></i></button>
				<div class="nav-toggle">
					<button class="btn btn-toggle toggle-sidebar">
						<i class="icon-menu"></i>
					</button>
				</div>
			</div>
			<!-- End Logo Header -->

			<!-- Navbar Header -->
			<nav class="navbar navbar-header navbar-expand-lg" data-background-color="blue2">

				<div class="container-fluid">

					<ul class="navbar-nav topbar-nav ml-md-auto align-items-center">

						<li class="nav-item dropdown hidden-caret" style="display: block;">
							<a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								<i class="fa fa-bell"></i>

							</a>
							<ul class="dropdown-menu notif-box animated fadeIn" aria-labelledby="notifDropdown">

								<li>
									<!-- <div class="dropdown-title">You have new notification</div> -->
								</li>
								<li>
									<div class="notif-scroll scrollbar-outer" style="overflow-y: scroll;min-height: 300px;">
										<div class="notif-center">

											<?php foreach ($list_notifications as $key => $value) { ?>
												<a href="<?= $value['target_link'] ?>" class="<?= $value['is_seen'] == 'N' ? 'notif-new' : '' ?>">
													<div class="notif-icon notif-primary" style="width: 40px !important;"> <i class="<?= $value['notif_icon'] ?>"></i> </div>
													<div class="notif-content">
														<span class="block" style="min-width: 30px !important;max-width: 200px !important"><?= $value['message'] ?></span>
														<span class="time"><?= $value['creation_date'] ?></span>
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
									<img style="object-fit: cover !important; object-position: 0% 0%;" onerror="this.onerror=null;this.src='<?= base_url() ?>/uploads/avatar/account.png';" src="https://<?= $_SERVER['HTTP_HOST'] . "/foto_karyawan/" . str_replace(' ', '', $sess_userdata_pakopintar['npk']); ?>.png" class="avatar-img rounded-circle">
								</div>
							</a>
							<ul class="dropdown-menu dropdown-user animated fadeIn">
								<div class="dropdown-user-scroll scrollbar-outer">
									<li>
										<div class="user-box">
											<div class="avatar-lg">
												<img style="object-fit: cover !important; object-position: 0% 0%;" onerror="this.onerror=null;this.src='<?= base_url() ?>/uploads/avatar/account.png';" src="https://<?= $_SERVER['HTTP_HOST'] . "/foto_karyawan/" . str_replace(' ', '', $sess_userdata_pakopintar['npk']); ?>.png" class="avatar-img">
											</div>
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

		<!-- Sidebar -->
		<div class="sidebar sidebar-style-2">

			<div class="sidebar-wrapper scrollbar scrollbar-inner">
				<div class="sidebar-content">
					<div class="user">
						<div class="avatar-sm float-left mr-2">
							<img style="width: 40px; height: 40px; object-fit: cover !important; object-position: 0% 0%;" src="https://<?= $_SERVER['HTTP_HOST'] . "/foto_karyawan/" . str_replace(' ', '', $sess_userdata_pakopintar['npk']); ?>.png" onerror="this.onerror=null;this.src='<?= base_url() ?>/uploads/avatar/account.png';" alt="..." class="rounded-circle">
						</div>
						<div class="info">
							<a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
								<span>
									<?= $uname ?>
									<span class="user-level"><?= $POSITION_NAME ?></span>

								</span>
							</a>
							<div class="clearfix"></div>
						</div>
					</div>

					<ul class="nav nav-primary">

						<?php if ($this->session->userdata('access_data') == 'pakoku') : ?>
							<li class="nav-item">
								<a class="nav-link text-default font-weight-bold" href="https://<?php echo $_SERVER['HTTP_HOST'] ?>/pakoku">
									<i class="fa fa-arrow-left text-default"></i>
									<span class="nav-link-text">Kembali ke pakoku</span>
								</a>
							</li>
							<hr class="my-3">
						<?php endif; ?>

						<li class="nav-item <?php if ($page_view == "dashboard") {
												echo "active";
											} ?>">
							<a href="<?= base_url('app') ?>">
								<i class="fas fa-award"></i>
								<p>Leaderboard</p>
							</a>
						</li>

						<?php if ($KJ == 'KJ4' | $KJ == 'KJ5' || $KJ == 'KJ6' || $KJ == 'KJ7' || $POSITION_NAME == 'DEPUTY DEPARTMENT HEAD') { ?>
							<li class="nav-item <?php if ($page_view == "monitoring") {
													echo "active";
												} ?>">
								<a href="<?= base_url(); ?>app/monitoring">
									<i class="fas fa-desktop"></i>
									<p>Menu Admin</p>
								</a>
							</li>
							<!-- <li class="nav-item <?php if ($page_view == "kebutuhan_training") {
															echo "active";
														} ?>">
								<a href="<?= base_url(); ?>app/kebutuhan_training" > 
								<i class="fas fa-layer-group"></i>
									<p>Kebutuhan Training (Dev)</p>
								</a>
							</li> -->
						<?php } ?>

						<?php
						//  if ($POSITION_NAME == 'DEPUTY DEPARTMENT HEAD' || substr($KJ, -1) >= 5 || $npk == '130546') { 
						?>
						<?php
						// if ($grade_access == 'Y') { 
						?>

						<? //php if ($role != 'Trainee') { 
						?>
						<?php
						$allowed_positions = ['KJ4', 'KJ5', 'KJ6', 'KJ7'];
						$is_deputy = ($POSITION_NAME === 'DEPUTY DEPARTMENT HEAD');
						$is_allowed = in_array($KJ, $allowed_positions) || $is_deputy;

						if ($is_allowed): ?>
						    <li class="nav-item <?= ($page_view == 'dev_plan') ? 'active' : '' ?>">
						        <a data-toggle="collapse" 
						           href="#dev_plant" 
						           class="collapsed" 
						           aria-expanded="false">
						            <i class="fas fa-paperclip"></i>
						            <p>Development Training</p>
						            <span class="caret"></span>
						        </a>
						
						        <div class="collapse <?= ($page_view == 'dev_plan') ? 'show' : '' ?>" 
						             id="dev_plant">
						            <ul class="nav nav-collapse">
						                <li>
						                    <a href="<?= base_url('app/dev_plan') ?>">
						                        <i class="fas fa-clipboard"></i>
						                        <p>Development Plan</p>
						                    </a>
						                </li>
						
						                <li>
						                    <a href="<?= base_url('app/tna_calender') ?>">
						                        <i class="fas fa-calendar"></i>
						                        <p>Monitoring Kalender</p>
						                    </a>
						                </li>
						
						                <li>
						                    <a href="<?= base_url('app/resume_laporan_user') ?>">
						                        <i class="fas fa-book"></i>
						                        <p>Raport</p>
						                    </a>
						                </li>
						            </ul>
						        </div>
						    </li>
						<?php endif; ?>


						<!-- <li class="nav-item <?php if ($page_view == "tna_form") {
														echo "active";
													} ?>">
								<a href="<?= base_url(); ?>app/tna_form" > 
								<i class="fas fa-layer-group"></i>
									<p>Administrasi Training</p>
								</a>
							</li> -->

						<!-- <li class="nav-item <?php if ($page_view == "kebutuhan_training") {
														echo "active";
													} ?>">
								<a href="<?= base_url(); ?>app/kebutuhan_training" > 
								<i class="fas fa-layer-group"></i>
									<p>Kebutuhan Training (New)</p>
								</a>
							</li> -->
						<!-- <li class="nav-item <?php if ($page_view == "idp_form") {
														echo "active";
													} ?>">
								<a href="<?= base_url(); ?>app/idp_form" > 
								<i class="fas fa-layer-group"></i>
									<p>Assessment Request</p>
								</a>
							</li> -->

						<!-- <li class="nav-item <?php if ($page_view == "progress_idp") {
														echo "active";
													} ?>" >
								<a href="<?= base_url(); ?>app/progress_idp1" > 
									<i class="fas fa-layer-group"></i>
									<p>IDP Request</p>
								</a>
							</li> -->
						<?php
						// } 
						?>

						<!-- <?php if (($roles_id == '3' && $roles_type == 'HRD') || $roles_id = '6') { ?>
							<li class="nav-item">
								<a href="<?= base_url(); ?>app/tna_request" >
								<i class="fas fa-layer-group"></i>
									<p>TNA Request</p>
								</a>
							</li>		
						<?php } ?> -->

						<?php if ($is_trainer == 'Y' || $role == 'Trainer') { ?>
							<li class="nav-item <?php if ($page_view == "menu_trainer") {
													echo "active";
												} ?>">
								<a href="<?= base_url(); ?>trainer">
									<i class="fas fa-star" style="color: orange;"></i>
									<p>Menu Trainer</p>
								</a>
							</li>
						<?php } ?>

						<?php if (stripos($username, 'GURU') !== false) { ?>
							<li class="nav-item <?php if ($page_view == "report_class_guru") {
													echo "active";
												} ?>">
								<a href="<?= base_url('app/report_class_guru'); ?>">
									<i class="fa fa-book" style="color: blue;"></i>
									<p>Report Class</p>
								</a>
							</li>
						<?php } ?>

						<?php if ($role != 'Trainer') { ?>
							<li class="nav-item <?php if ($page_view == "cari_kelas") {
													echo "active";
												} ?>">
								<a href="<?= base_url('app/cari_kelas') ?>">
									<i class="fas fa-search"></i>
									<p>Cari Kelas</p>
								</a>
							</li>
							<li class="nav-item <?php if ($page_view == "progress_kelas") {
													echo "active";
												} ?>">
								<a href="<?= base_url('app/progress_kelas') ?>">
									<i class="fas fa-chart-line"></i>
									<p>Progress Kelas</p>
								</a>
							</li>
							<li class="nav-item <?php if ($page_view == "progress_package") {
													echo "active";
												} ?>">
								<a href="<?= base_url('app/progress_package') ?>">
									<i class="fas fa-chalkboard-teacher"></i>
									<p>Progress Package</p>
								</a>
							</li>
						<?php } ?>

						<!-- <?php if (substr($KJ, -1) >= 4 || substr($UNIT, 0, 1) == 'T' || substr($UNIT, 0, 1) == 'S' || $UNIT == 'UTMO') { ?>
								<li class="nav-item <?php if ($page_view == "assessment_req") {
														echo "active";
													} ?>">
									<a href="<?= base_url('app/assessment_req') ?>">
										<i class="fas fa-file"></i>
										<p>Assessment Request</p>
									</a>
								</li>
							<?php } ?> -->

						<!-- <li class="nav-item <?php if ($page_view == "progress_assesment") {
														echo "active";
													} ?>">
								<a href="<?= base_url('app/progress_idp') ?>">
									<i class="fas fa-copy"></i>
									<p>Progress Assessment</p>
								</a>
							</li> -->
						<!-- <li class="nav-item <?php if ($page_view == "approval_idp") {
														echo "active";
													} ?>">
							<a href="<?= base_url('app/progress_idp1_app') ?>" >
							<i class="fas fa-bookmark"></i>
								<p>Approval IDP</p>
							</a>
						</li> -->


						<!-- <li class="nav-item <?php if ($page_view == "pako_library") {
														echo "active";
													} ?>">
							<a href="<?= base_url('app/pako_library') ?>" >
								<i class="fas fa-book-open"></i>
								<p>Pako Library</p>
							</a>
						</li> -->
						<?php if ($role != 'Trainee') { ?>
							<li class="nav-item <?= ($page_view == 'pako_library') ? 'active' : '' ?>">
								<!-- Main Menu -->
								<a data-toggle="collapse" href="#menu_library" class="collapsed" aria-expanded="false">
									<i class="fas fa-book-open"></i>
									<p>Pako Library</p>
									<span class="caret"></span>
								</a>

								<!-- First Level Submenu -->
								<div class="collapse <?= ($page_view == 'pako_library') ? 'show' : '' ?>" id="menu_library">
									<ul class="nav nav-collapse">
										<!-- General Technical with Submenu -->
										<li>
											<a data-toggle="collapse" href="#submenu_general">
												<span class="sub-item">Pakopedia</span>
												<span class="caret"></span>
											</a>
											<div class="collapse" id="submenu_general">
												<ul class="nav nav-collapse subnav">
													<li>
														<a href="<?= base_url(); ?>app/pdf_new">
															<span class="sub-item">Infografis</span>
														</a>
													</li>
													<li>
														<a href="<?= base_url(); ?>app/pako_library/infografis">
															<span class="sub-item">Glosarium</span>
														</a>
													</li>
												</ul>
											</div>
										</li>

										<!-- Specific Technical with Submenu -->
										<li>
											<a data-toggle="collapse" href="#submenu_specific">
												<span class="sub-item">Specific Technical</span>
												<span class="caret"></span>
											</a>
											<div class="collapse" id="submenu_specific">
												<ul class="nav nav-collapse subnav">
													<li>
														<a href="<?= base_url(); ?>app/pako_libraryst/product_a">
															<span class="sub-item">Product A</span>
														</a>
													</li>
													<li>
														<a href="<?= base_url(); ?>app/pako_libraryst/product_b">
															<span class="sub-item">Product B</span>
														</a>
													</li>
												</ul>
											</div>
										</li>
									</ul>
								</div>
							</li>
						<?php } ?>


						<li class="nav-item">
							<a href="#">
								<i class="fas fa-question-circle"></i>
								<p><b>FAQ</b></p>
							</a>
						</li>

					</ul>
				</div>
			</div>
		</div>