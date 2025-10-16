<?php
$cur_menu = isset($menu_name) ? $menu_name : '';

function is_menu($txt_menu, $cur_menu)
{
	// global $cur_menu ;


	// echo $cur_menu;

	// return false;

	// return false;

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

					<ul class="navbar-nav topbar-nav ml-md-auto align-items-center">

						<li class="nav-item dropdown hidden-caret" style="display: block;">
							<a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								<i class="fa fa-bell"></i>

								<!-- <?php if ($unread_notifications > 0) { ?>
									<span class="notification bg-danger"><?= $unread_notifications ?></span>
								<?php } ?> -->
							</a>
							<ul class="dropdown-menu notif-box animated fadeIn" aria-labelledby="notifDropdown">
								<!-- <?php if ($unread_notifications > 0) { ?>
									<li>
										<div class="dropdown-title">You have <?= $unread_notifications ?> new notification</div>
									</li>
								<?php } ?> -->
								<li>
									<div class="notif-scroll scrollbar-outer" style="overflow-y: scroll;min-height: 300px;">
										<div class="notif-center">

											<!-- <?php foreach ($list_notifications as $key => $value) { ?>
												<a href="<?= $value['target_link'] ?>" class="<?= $value['is_seen'] == 'N' ? 'notif-new' : '' ?>">
													<div class="notif-icon notif-primary" style="width: 40px !important;"> <i class="<?= $value['notif_icon'] ?>"></i> </div>
													<div class="notif-content">
														<span class="block" style="min-width: 30px !important;max-width: 200px !important"><?= $value['message'] ?></span>
														<span class="time"><?= $value['creation_date'] ?></span>
													</div>
												</a>
											<?php } ?> -->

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
									<img onerror="this.onerror=null;this.src='<?= base_url() ?>/uploads/avatar/account.png';" src="http://<?= $_SERVER['HTTP_HOST'] . "/foto_karyawan/" . $sess_userdata_pakopintar['npk']; ?>.png" alt="..." class="avatar-img rounded-circle">
								</div>
							</a>
							<ul class="dropdown-menu dropdown-user animated fadeIn">
								<div class="dropdown-user-scroll scrollbar-outer">
									<li>
										<div class="user-box">
											<div class="avatar-lg"><img src="<?= base_url('uploads/') . $_SESSION['sess_userdata_pakopintar']['avatar']; ?>" alt="image profile" class="avatar-img rounded"></div>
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

		<!-- <ul class="background"><li></li></ul> -->
		<!-- <div class="main-panel"> -->
		<div style="height:20%;"></div>
		<div class="container">
			<div class="page-inner " style="padding-top: 0px;">
				<div class="row">
					<div class="col-12">
						<div class="card">
							<div class="card-header text-center">
								<span class="badge badge-primary">PAKO PINTAR</span>
								<hr width="50%">
								<h4 class="card-title">HAI <b><?= $sess_userdata_pakopintar['display_name'] ?></b>!</h4>
								<h4 class="card-title">Yuk lengkapi data diri dulu.</h4>
							</div>
							<div class="card-body">
								<form method="POST">
									<div class="row">
										<div class="col-lg-6">
											<div class="form-group">
												<label class="form-control-label">ASAL SEKOLAH</label>
												<!-- <input type="text" class="form-control" required autocomplete="off" name="study"> -->
												<select name="study" id="study" class="form-control selectpicker" required>
													<option value="" selected disabled>Pilih salah satu</option>
													<option value="SMK GANESHA TAMA BOYOLALI">SMK GANESHA TAMA BOYOLALI</option>
													<option value="SMK PANCASILA 1 WONOGIRI">SMK PANCASILA 1 WONOGIRI</option>
													<option value="SMK N 2 WONOGIRI">SMK N 2 WONOGIRI</option>
													<option value="SMK SURYA CIPTA KARAWANG">SMK SURYA CIPTA KARAWANG</option>
												</select>
											</div>
										</div>
										<div class="col-lg-6">
											<div class="form-group">
												<label class="form-control-label">JURUSAN</label>
												<input type="text" class="form-control" required autocomplete="off" name="jurusan">
											</div>
										</div>
										<div class="col-lg-6">
											<div class="form-group">
												<label class="form-control-label">TAHUN LULUS</label>
												<!-- <input type="text" class="form-control" required autocomplete="off" name="angkatan"> -->
												<select class="form-control selectpicker" name="angkatan" id="angkatan" required>
													<option value="" disabled selected>-Pilih Tahun lulus-</option>
													<?php for ($i = 2010; $i <= 2030; $i++) { ?>
														<option value="<?php echo $i ?>"><?php echo $i ?></option>
													<?php } ?>
												</select>
											</div>
										</div>
										<div class="col-lg-6">
											<div class="form-group">
												<label class="form-control-label">BATCH</label>
												<!-- <input type="number" class="form-control" required autocomplete="off" name="batch"> -->
												<select class="form-control selectpicker" name="batch" id="batch" required>
													<option value="" disabled selected>-Pilih Batch-</option>
													<?php for ($i = 1; $i <= 10; $i++) { ?>
														<option value="<?php echo $i ?>"><?php echo $i ?></option>
													<?php } ?>
												</select>
											</div>
										</div>
										<div class="col-lg-12 text-right">
											<div class="form-group">
												<button class="btn btn-md btn-primary" type="submit">Submit</button>
											</div>
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<?php $this->load->view('app/base/base_js');  ?>

</body>

</html>