<?php
$cur_menu = isset($menu_name) ? $menu_name : '';


function is_menu($txt_menu, $cur_menu)
{
	if ($txt_menu == $cur_menu) {
		echo 'active';
	}
	// else {
	// 	echo "tidak sama";
	// }
}

$uname 	= $sess_userdata_pakopintar['display_name'];
$role 	= $sess_userdata_pakopintar['roles_name'];

?>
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
            "families": ["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands",
                "simple-line-icons"
            ],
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
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/bootstrap/bootstrap-select.min.css"
        type="text/css">
    <!-- <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/pakopintar.css" type="text/css">  -->
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css"
        media="screen">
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
    <div class="wrapper">
        <div class="main-header">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="blue">

                <a href="<?= base_url() ?>" class="logo">
                    <span style="color: #fff;font-weight: bolder;">PAKO PINTAR</span>
                    <!-- <img src="<?= base_url(); ?>assets/img/logo.svg" alt="navbar brand" class="navbar-brand"> -->
                </a>
                <button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse"
                    data-target="collapse" aria-expanded="false" aria-label="Toggle navigation">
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

                        <li class="nav-item dropdown " style="display: block;">
                            <a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-bell"></i>

                                <!-- <span class="notification">4</span> -->
                            </a>
                            <ul class="dropdown-menu notif-box animated fadeIn" aria-labelledby="notifDropdown">
                                <li>
                                    <!-- <div class="dropdown-title">You have 4 new notification</div> -->
                                </li>
                                <!-- <li>
									<div class="notif-center">
										<a href="#">
											<div class="notif-icon notif-primary"> <i class="fa fa-user-plus"></i> </div>
											<div class="notif-content">
												<span class="block">
													New user registered
												</span>
												<span class="time">5 minutes ago</span> 
											</div>
										</a>
										<a href="#">
											<div class="notif-icon notif-success"> <i class="fa fa-comment"></i> </div>
											<div class="notif-content">
												<span class="block">
													Rahmad commented on Admin
												</span>
												<span class="time">12 minutes ago</span> 
											</div>
										</a>
										<a href="#">
											<div class="notif-img"> 
												<img src="<?= base_url(); ?>assets/img/profile2.jpg" alt="Img Profile">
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
										</a>
									</div>
								</li> -->
                                <li>
                                    <a class="see-all" href="javascript:void(0);">See all notifications<i
                                            class="fa fa-angle-right"></i> </a>
                                </li>
                            </ul>
                        </li>


                        <li class="nav-item dropdown hidden-caret">
                            <a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#"
                                aria-expanded="false">
                                <div class="avatar-sm">
                                    <img src="<?= base_url('uploads/') . $sess_userdata_pakopintar['avatar']; ?>"
                                        alt="..." class="avatar-img rounded-circle">
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-user animated fadeIn">
                                <div class="dropdown-user-scroll scrollbar-outer">
                                    <li>
                                        <div class="user-box">
                                            <div class="avatar-lg"><img
                                                    src="<?= base_url('uploads/') . $sess_userdata_pakopintar['avatar']; ?>"
                                                    alt="image profile" class="avatar-img rounded"></div>
                                            <div class="u-text">
                                                <h4><?= $uname ?></h4>
                                                <p class="text-muted">hello@pakoakuina.com</p><a href="#"
                                                    class="btn btn-xs btn-secondary btn-sm">View Profile</a>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="#">My Profile</a>
                                        <a class="dropdown-item" href="">Account Setting</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="<?= base_url(); ?>auth/logout">Logout</a>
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
                            <img src="<?= base_url('uploads/') . $sess_userdata_pakopintar['avatar']; ?>" alt="..."
                                class="avatar-img rounded-circle">
                        </div>
                        <div class="info">
                            <a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
                                <span>
                                    <?= $uname ?>
                                    <span class="user-level"><?= $role ?></span>

                                </span>
                            </a>
                            <div class="clearfix"></div>


                        </div>
                    </div>



                    <?php // if ($role == 'HRD') { 
					?>

                    <ul class="nav nav-primary">

                        <li class="nav-section">
                            <span class="sidebar-mini-icon">
                                <i class="fa fa-ellipsis-h"></i>
                            </span>
                            <h4 class="text-section">MENU</h4>
                        </li>

                        <li class="nav-item <?php if ($menu_name == "dashboard") {
											echo "active";
										} ?>">
                            <a href="<?= base_url(); ?>admin/dashboard_2" class="collapsed " aria-expanded="false">
                                <i class="fas fa-chart-area"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-item <?php is_menu('leaderboard', $cur_menu); ?>">
                            <a href="<?= base_url(); ?>admin/leaderboard" class="collapsed " aria-expanded="false">
                                <i class="fas fa-trophy"></i>
                                <p>Leaderboard</p>
                            </a>
                        </li>


                        <li class="nav-item  <?php is_menu('learning_class', $cur_menu); ?>">
                            <a href="<?= base_url(); ?>admin/learning_class">
                                <i class="fas fa-door-open"></i>
                                <p>Learning Class jhgfds</p>
                            </a>
                        </li>
                        <!-- Administrasi Training -->
                        <!-- <li class="nav-item <?php ?>">
							<a data-toggle="collapse" href="#menu_administrasi" class="collapsed" aria-expanded="false">
								<i class="fas fa-clipboard"></i>
								<p>Administrasi Training</p>
								<span class="caret"></span>
							</a> -->
                        <!-- <div class="collapse <?php echo "show"; ?>" id="menu_administrasi">
								<ul class="nav nav-collapse">
									<li>
										<a data-toggle="collapse" href="#approval" class="collapsed" aria-expanded="false">
											<i class="fas fa-clipboard"></i>
											<p>Permintaan Training</p>
											<span class="caret"></span>
										</a>
										<div class="collapse <?php echo "show"; ?>" id="approval">
											<ul class="nav nav-collapse">
												<li>
													<a href=" ">
														<span class="sub-item">Approval Training</span>
													</a>
												</li>
											</ul>
											<ul class="nav nav-collapse">
												<li>
													<a href=" ">
														<span class="sub-item">Progress Permintaan</span>
													</a>
												</li>
											</ul>
											<ul class="nav nav-collapse">
												<li>
													<a href=" ">
														<span class="sub-item">Permintaan Selesai</span>
													</a>
												</li>
											</ul>
										</div>
									</li>
								</ul>
							</div> -->
                        <!-- TNA -->
                        <!-- <div class="collapse <?php echo "show"; ?>" id="menu_administrasi">
								<ul class="nav nav-collapse">
									<li>
										<a data-toggle="collapse" href="#Calender" class="collapsed" aria-expanded="false">
											<i class="fas fa-clipboard"></i>
											<p>TNA</p>
											<span class="caret"></span>
										</a>
										<div class="collapse <?php echo "show"; ?>" id="Calender">
											<ul class="nav nav-collapse">
												<li>
													<a href=" ">
														<span class="sub-item">Kalender Training</span>
													</a>
												</li>
											</ul>
											<ul class="nav nav-collapse">
												<li>
													<a href=" ">
														<span class="sub-item">Monitoring Kalender</span>
													</a>
												</li>
											</ul>
										</div>
									</li>
								</ul>
							</div> -->
                        <!-- Laporan Training -->
                        <!-- <div class="collapse <?php echo "show"; ?>" id="menu_administrasi">
								<ul class="nav nav-collapse">
									<li>
										<a data-toggle="collapse" href="#Laporan" class="collapsed" aria-expanded="false">
											<i class="fas fa-clipboard"></i>
											<p>Laporan Training</p>
											<span class="caret"></span>
										</a>
										<div class="collapse <?php echo "show"; ?>" id="Laporan">
											<ul class="nav nav-collapse">
												<li>
													<a href=" ">
														<span class="sub-item">Buat Laporan</span>
													</a>
												</li>
											</ul>
											<ul class="nav nav-collapse">
												<li>
													<a href=" ">
														<span class="sub-item">Laporan Selesai</span>
													</a>
												</li>
											</ul>
										</div>
									</li>
								</ul>
							</div> -->
                        <!-- </li> -->

                        <li class="nav-item <?php if ($menu_name == 'report') {
											echo "active";
										}  ?>">
                            <a data-toggle="collapse" href="#menu_report" class="collapsed" aria-expanded="false">
                                <i class="fas fa-clipboard"></i>
                                <p>Report</p>
                                <span class="caret"></span>
                            </a>
                            <div class="collapse <?php if ($menu_name == 'report') {
													echo "show";
												}  ?>" id="menu_report">
                                <ul class="nav nav-collapse">
                                    <li>
                                        <a href="<?= base_url(); ?>admin/report">
                                            <span class="sub-item">Report Score Training</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?= base_url(); ?>admin/report_class_external">
                                            <span class="sub-item">Report Score External</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?= base_url(); ?>admin/monitoring_kelas">
                                            <span class="sub-item">Monitoring Kelas</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?= base_url(); ?>admin/report_feedback">
                                            <span class="sub-item">Report Feedback</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="nav-item <?php if ($menu_name == 'development program') {
											echo "active";
										}  ?>">
                            <a data-toggle="collapse" href="#dev_plant" class="collapsed" aria-expanded="false">
                                <i class="fas fa-paperclip"></i>
                                <p>Development Training</p>
                                <span class="caret"></span>
                            </a>
                            <div class="collapse <?php if ($menu_name == 'development program') {
													echo "show";
												}  ?>" id="dev_plant">
                                <ul class="nav nav-collapse">
                                    <li>
                                        <a href="<?= base_url('admin/setting'); ?>">
                                            <i class="fa fa-cogs"></i>
                                            <p> Setting </p>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?= base_url(); ?>admin/monitoring">
                                            <i class="fa fa-podcast"></i>
                                            <p> Mapping Training </p>
                                        </a>
                                    </li>
                                    <!-- <li>
										<a href="<?= base_url(); ?>admin/tna_report">
											<i class="fa fa-podcast"></i>
											<p> Mapping Training </p>
											<span class="sub-item">Laporan Permintaan Training</span>
										</a>
									</li> -->
                                    <li>
                                        <a href="<?= base_url('admin/tna_calender"'); ?>">
                                            <i class="fa fa-calendar"></i>
                                            <p>Monitoring</p>
                                        </a>
                                    </li>
                                    <li>
                                        <!-- <a href="<?= base_url('admin/calender0f_tna'); ?><?= base_url('admin/tna_act_report') ?>"> -->
                                        <a href="<?= base_url(); ?>admin/resume_laporan">
                                            <i class="fa fa-clipboard"></i>
                                            <span class="sub">Report</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?= base_url(); ?>admin/setting_request_time">
                                            <span class="sub-item">Setting</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?= base_url('admin/kebutuhan_training'); ?>">
                                            <span class="sub-item">Kebutuhan Training</span>
                                        </a>
                                    </li>
                                    <!-- <li>
										<a href="<?= base_url(); ?>admin/tna_request">
											<i class="fa fa-puzzle-piece"></i>
											<p> MAPPING CLASS </p>
											<span class="sub-item">Form Permintaan Training</span>
										</a>
									</li> -->
                                    <li>
                                        <a href="<?= base_url('admin/tna_act_report') ?>">
                                            <span class="sub-item">Laporan Aktivitas Training</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <!-- <li class="nav-item">
								<a data-toggle="collapse" href="#menu_report2" class="collapsed" aria-expanded="false">
									<i class="fas fa-clipboard"></i>
									<p>Assesment</p>
									<span class="caret"></span>
								</a>
								<div class="collapse" id="menu_report2">
									<ul class="nav nav-collapse">
										<li>
											<a href="<?php //echo base_url(); 
													?>admin/idp_request">
												<span class="sub-item">Assessment Request</span>
											</a>
										</li>
										<li>
											<a href="<?php //echo base_url(); 
													?>admin/idp_report">
												<span class="sub-item">Assessment Report</span>
											</a>
										</li>
									</ul>
								</div>
							</li> -->


                        <!-- <li class="nav-section">
								<span class="sidebar-mini-icon">
									<i class="fa fa-ellipsis-h"></i>
								</span>
								<h4 class="text-section">REPORT</h4>
							</li>
							
							<li class="nav-item  <?php // is_menu('report', $cur_menu); 
												?>">
								<a href="<?php //echo base_url(); 
										?>admin/report">
									<i class="fas fa-door-open"></i>
									<p>Report</p>
								</a>
							</li> -->

                        <li class="nav-section">
                            <span class="sidebar-mini-icon">
                                <i class="fa fa-ellipsis-h"></i>
                            </span>
                            <h4 class="text-section">SETTING</h4>
                        </li>
                        <li class="nav-item <?php if ($menu_name == 'man_power') {
											echo "active";
										} ?>">
                            <a data-toggle="collapse" href="#dashboard" class="collapsed" aria-expanded="false">
                                <i class="fas fa-users"></i>
                                <p>Man Power</p>
                                <span class="caret"></span>
                            </a>
                            <div class="collapse <?php if ($menu_name == 'man_power') {
													echo "show";
												} ?>" id="dashboard">
                                <ul class="nav nav-collapse">
                                    <li>
                                        <a href="<?= base_url(); ?>admin/trainee">
                                            <span class="sub-item">Trainee</span>
                                        </a>
                                    </li>
                                    <!-- <li>
											<a href="<?= base_url('admin/user_trainer') ?>">
												<span class="sub-item">Trainer</span>
											</a>
										</li> -->
                                    <li>
                                        <a href="<?= base_url(); ?>admin/users_login">
                                            <span class="sub-item">Users Login</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?= base_url(); ?>admin/sertifikat">
                                            <span class="sub-item">Dokumen Training</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?= base_url(); ?>admin/list_dept">
                                            <span class="sub-item">List Dept</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a data-toggle="collapse" href="#setup_homepage" class="collapsed" aria-expanded="false">
                                <i class="fas fa-paint-roller"></i>
                                <p>Home Page</p>
                                <span class="caret"></span>
                            </a>
                            <div class="collapse" id="setup_homepage">
                                <ul class="nav nav-collapse">
                                    <li>
                                        <a href="<?= base_url(); ?>admin/setup_home_kategori_kelas">
                                            <span class="sub-item">Kategori Kelas</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?= base_url(); ?>admin/upload_header">
                                            <span class="sub-item">Upload Header</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?= base_url(); ?>admin/setup_home_pako_news">
                                            <span class="sub-item">Pako News</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?= base_url(); ?>admin/setup_home_ngode">
                                            <span class="sub-item">Ngode</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?= base_url(); ?>admin/setup_home_guest_star">
                                            <span class="sub-item">Pako Guest Star</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item <?php if ($menu_name == 'pako_library') {
											echo "active";
										} ?>">
                            <a href="<?= base_url('admin/pako_library'); ?>">
                                <i class="fas fa-bookmark"></i>
                                <p>Pako Library</p>
                            </a>
                        </li>

                        <li class="nav-section">
                            <span class="sidebar-mini-icon">
                                <i class="fa fa-ellipsis-h"></i>
                            </span>
                            <h4 class="text-section">DEV</h4>
                        </li>

                        <li class="nav-item  ">
                            <a href="<?= base_url('admin/'); ?>wa">
                                <i class="fab fa-whatsapp"></i>
                                <p>WA Notification</p>
                            </a>
                        </li>
                        <li class="nav-item  ">
                            <a href="<?= base_url('admin/'); ?>wa_blast">
                                <i class="fab fa-whatsapp"></i>
                                <p>Blasting Notification</p>
                            </a>
                        </li>
                        <li class="nav-item  ">
                            <a href="<?= base_url('admin/'); ?>email_notification">
                                <i class="fas fa-envelope"></i>
                                <p>Email Notification</p>
                            </a>
                        </li>
                    </ul>


                    <?php if ($role == 'Trainer') { ?>
                    <ul class="nav nav-primary">
                        <li class="nav-item <?php is_menu('dashboard_1', $cur_menu); ?>">
                            <a href="<?= base_url(); ?>admin/submited_assignment" class="collapsed "
                                aria-expanded="false">
                                <i class="fas fa-home"></i>
                                <p>Submited Assignment</p>
                            </a>
                        </li>
                    </ul>
                    <?php } ?>
                </div>
            </div>
        </div>