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

$uname 		= $_SESSION['sess_userdata_pakopintar']['display_name'];
$role 		= $_SESSION['sess_userdata_pakopintar']['roles_name'];
$roles_id 	= $_SESSION['sess_userdata_pakopintar']['roles_id'];
$roles_type	= $_SESSION['sess_userdata_pakopintar']['roles_type'];
$roles_name	= $_SESSION['sess_userdata_pakopintar']['roles_name'];
$is_trainer	= $sess_userdata_pakopintar['is_trainer'];
$npk = $_SESSION['sess_userdata_pakopintar']['npk'];
$KJ = $_SESSION['sess_userdata_pakopintar']['KJ'];
$UNIT = $_SESSION['sess_userdata_pakopintar']['UNIT'];
$POSITION_NAME = $_SESSION['sess_userdata_pakopintar']['POSITION_NAME'];
$grade_access = $_SESSION['sess_userdata_pakopintar']['access'];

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
	</style>
</head>

<body>
	<div class="wrapper">
		<div class="main-header ">
			<!-- Logo Header -->
			<div class="logo-header" data-background-color="blue">

				<a href="<?= base_url('app/index'); ?>" class="logo">
					<span style="color: #fff;font-weight: bolder;">PAKO PINTAR</span>
					<img src="<?= base_url(); ?>assets/img/logo.svg" alt="navbar brand" class="navbar-brand">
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
														<span class="time"><?= $value['creation_date'] ?></span>
													</div>
												</a>
											<?php } ?>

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
						<?php } ?>

						<li class="nav-item <?php if ($page_view == 'tna_form') {
											echo "active";
										}  ?>">
							<a data-toggle="collapse" href="#menu_tna" class="collapsed" aria-expanded="false">
								<i class="fas fa-layer-group"></i>
								<p>Development Program</p>
								<span class="caret"></span>
							</a>
							<div class="collapse <?php if ($page_view == 'tna_form') {
													echo "show";
												}  ?>" id="menu_tna">
								<ul class="nav nav-collapse">

									<li class="nav-item">
										<a href="<?= base_url(); ?>app/dev_plan">
											<i class="fas fa-clipboard"></i>
											<p> Development Plan </p>
										</a>
									</li>
									<li class="nav-item">
										<a href="<?= base_url(); ?>app/tna_calender">
											<i class="fas fa-calendar"></i>
											<p> Monitioring Kalender </p>
										</a>
									</li>
									<li class="nav-item">
										<a href="<?= base_url(); ?>app/resume_laporan_user">
											<i class="fas fa-book"></i>
											<p> Raport </p>
										</a>
									</li>

									<?php if ($is_trainer == 'Y' || $role == 'Trainer') { ?>
										<li class="nav-item <?php if ($page_view == "menu_trainer") {
															echo "active";
														} ?>">
											<a href="<?= base_url(); ?>trainer">
												<i class="fas fa-user"></i>
												<p>Instruktur</p>
											</a>
										</li>
									<?php } ?>
								</ul>
							</div>
						</li>

						<?php if ($is_trainer == 'Y' || $role == 'Trainer') { ?>
							<li class="nav-item <?php if ($page_view == "menu_trainer") {
												echo "active";
											} ?>">
								<a href="<?= base_url(); ?>trainer">
									<i class="fas fa-star"></i>
									<p>Menu Trainer</p>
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

							<li class="nav-item <?php if ($page_view == 'pako_library') {
												echo "active";
											}  ?>">
								<a data-toggle="collapse" href="#menu_library" class="collapsed" aria-expanded="false">
									<i class="fas fa-book-open"></i>
									<p>Pako Library</p>
									<span class="caret"></span>
								</a>
								<div class="collapse <?php if ($page_view == 'pako_library') {
														echo "show";
													}  ?>" id="menu_library">
									<ul class="nav nav-collapse">
										<li>
											<a href="<?= base_url(); ?>app/pako_library">
												<span class="sub-item">General Technical</span>
											</a>
										</li>
										<li>
											<a href="<?= base_url(); ?>app/pako_libraryst">
												<span class="sub-item">Spesific Technical</span>
											</a>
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