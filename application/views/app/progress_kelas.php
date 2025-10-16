<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
	.img-stat {

		height: 70px;
	}

	.child-class {
		display: block;
		width: 100%;
		height: 180px;
		overflow: hidden;
		border-radius: 4px 4px 0px 0px;
		background-size: cover;
		background-position: center;
	}

	.child-class-title {
		padding: 10px;
		height: 35px;
		font-size: 15px;
		font-weight: bold;
		overflow: hidden;
		text-overflow: ellipsis;
		padding-bottom: 0px !important;
	}

	.child-class-mini-desc {
		padding: 10px;
		height: 40px;
		font-size: 11px;
		overflow: hidden;
		text-overflow: ellipsis;
		padding-bottom: 0px !important;
	}

	.card-child-class {
		padding: 0px !important;
	}

	.text-progress p {
		font-size: 10px;
	}

	.progress {
		/*margin-top: 5px;*/
	}

	.class-link,
	.class-link:hover {
		text-decoration: none !important;
		color: initial;
	}
</style>

<div class="main-panel">
	<div style="height:6%;"></div>
	<div class="bg-primary2 mt-lg-3 pb-5">
		<div class="container text-white py-2">
			<div class="d-flex align-items-center">
				<div class="mr-3">
					<h1 class="mb-3"><b>Progress Kelas</b></h1>
				</div>
			</div>
		</div>
	</div>


	<?php // if(4>2) { 
	?>
	<div class="container mt--5">
		<div class="page-inner mt--3">

			<?php if ($banner_url != null) { ?>
				<div class="row py-3 card-round">
					<div class="col-sm-12 col-md-12">
						<img style="width: 100%;height: 100%;" src="<?= base_url() ?>/uploads/banner/<?= $banner_url ?>">
					</div>
				</div>
			<?php } ?>

			<div class="row row-card-no-pd">
				<div class="col-sm-6 col-md-4">
					<div class="card card-stats card-round">
						<div class="card-body ">
							<div class="row">
								<div class="col-5 text-center">
									<img class="img-stat" src="<?= base_url() ?>/assets/img/ilustration/undraw_studying_s3l7.png">
								</div>
								<div class="col-7 col-stats">
									<div class="numbers">
										<p class="card-category">Kelas Aktif</p>
										<h4 class="card-title"><?= $count_progress['on_going_class'] ?></h4>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-sm-6 col-md-4">
					<div class="card card-stats card-round">
						<div class="card-body ">
							<div class="row">
								<div class="col-5 text-center">
									<img class="img-stat" src="<?= base_url() ?>/assets/img/ilustration/undraw_check_boxes_m3d0.png">
								</div>
								<div class="col-7 col-stats">
									<div class="numbers">
										<p class="card-category">Kelas Selesai</p>
										<h4 class="card-title"><?= $count_progress['finished_class'] ?></h4>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-sm-6 col-md-4">
					<div class="card card-stats card-round">
						<div class="card-body">
							<div class="row">
								<div class="col-5">
									<div class="col-5 text-center">
										<img class="img-stat" src="<?= base_url() ?>/assets/img/ilustration/undraw_certificate_343v.png">
									</div>
								</div>
								<div class="col-7 col-stats">
									<div class="numbers">
										<p class="card-category">Total Kelas</p>
										<h4 class="card-title"><?= $count_progress['total_class1'] ?></h4>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>


			<div class="row mb-3 align-items-center">
				<!-- Pencarian -->
				<div class="col-lg-3">
					<div class="form-groups">
						<div class="input-icon">
							<input id="searchInput" type="text" class="form-control" placeholder="Cari Kelas">
							<span class="input-icon-addon">
								<i class="fa fa-search"></i>
							</span>
						</div>
					</div>
				</div>

				<!-- Filter Dropdown -->
				<div class="col-lg-3">
					<div class="btn-group dropdown">
						<button class="btn btn-warning dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
							<i class="fas fa-filter "></i> Urutkan
						</button>
						<ul class="dropdown-menu" role="menu">
							<li>
								<a class="dropdown-item filter-option" href="#" data-order="nama">Nama</a>
								<a class="dropdown-item filter-option" href="#" data-order="tanggal">Tanggal</a>
								<a class="dropdown-item filter-option" href="#" data-order="progress">Progress</a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item filter-option" href="#" data-order="selesai">
									<i class="fas fa-check-square mr-2 text-primary"></i> Kelas Selesai
								</a>
							</li>
						</ul>
					</div>
				</div>

				<!-- Nav Pills -->
				<div class="col-lg-6 text-right">
					<ul class="nav nav-pills nav-primary" style="background-color: #fff; padding: 0px; margin: 0px; justify-content: flex-end;">
						<li class="nav-item">
							<a class="nav-link active" href="#"><i class="fas fa-chalkboard-teacher mr-2"></i>Kelas Saat Ini</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="<?= base_url() ?>app/progress_kelas_list"><i class="fas fa-chart-bar mr-2"></i>Progress</a>
						</li>
						<li class="nav-item submenu">
							<a class="nav-link" href="<?= base_url() ?>app/suggestion"><i class="fas fa-star mr-2"></i>Rekomendasi <span class="badge badge-primary badge-pill">1</span></a>
						</li>
					</ul>
				</div>
			</div>

			<div class="row">
				<div class="col-lg-2 mb-3">
					<!-- <h3 class="text-muted">Kelas Terbaru</h3> -->
					<span class="badge badge-info text-dark ml-auto">
						<h3>Kelas Terbaru</h3>
					</span>
				</div>
			</div>

			<div class="row">
				<?php foreach ($list_my_class as $key => $value) {

					$p_url_class_name = preg_replace("/[^A-Za-z0-9 ]/", '', $value['class_name']);
					$p_url_class_name = str_replace(' ', '-', $p_url_class_name);
					$p_url_class_name = strtolower($p_url_class_name);

				?>
					<?php if ($value['status'] == 2 && $value['tahun'] == date('Y')) { ?>
						<div class="col-md-3">
							<a class="class-link" href="<?= base_url('app/kelas/') . $value['enroll_id'] ?>">
								<div class="card" <?php if ($value['start_date'] != null) {
														echo "style='border: solid 1px " . $value['open_class'] . "'";
													} ?>>
									<div class="card-body card-child-class">
										<div class="child-class" style="background-image: url('<?= base_url('uploads/class_cover/') . $value['img']; ?>');"></div>
										<div class="child-class-title"><?= $value['class_name'] ?></div>
										<div class="child-class-mini-desc"><?= $value['description'] ?></div>
										<div class="row mb-3" style="padding: 10px; padding-bottom: 0px;">

											<?php if ($value['status'] == 2) { ?>
												<div class="col-md-8" style="padding-top: 7px;">
													<div class="progress progress-sm">
														<div class="progress-bar bg-info" style="width: <?= $value['percentage'] ?>%" role="progressbar" aria-valuenow="<?= $value['percentage'] ?>" aria-valuemin="0" aria-valuemax="100"></div>
													</div>
												</div>
												<div class="col-md-4">
													<h5 class="text-info fw-bold"><?= $value['percentage'] ?>%</h5>
												</div>
											<?php } else if ($value['status'] == 1) { ?>
												<div class="col-md-12 text-center">
													<a class="btn btn-black btn-sm btn-block btn-border" href="#">Menunggu Approval</a>
												</div>
											<?php } ?>

										</div>
									</div>
									<div class="card-footer text-dark">
										<span class="text-muted font-weight-bold">Periode : <?php echo $value['start_date'] . ' - ' . $value['end_date'] ?></span>
										<i class="<?= $value['class_icon'] ?>"></i>
									</div>

									<? //php if ($value['start_date'] != null) { 
									?>
									<!-- <div class="card-footer text-white" style='background: <?= $value['open_class'] ?>; padding: 2px !important;'>
											<span class="tex-muted font-weight-bold">Period : <?= $value['start_date'] . ' - ' . $value['end_date'] ?></span>
											<i class="<?= $value['class_icon'] ?>"></i>
										</div> -->
									<? //php } 
									?>

								</div>
							</a>
						</div>
					<?php } ?>
				<?php } ?>
			</div>

			<div class="row">
				<div class="col-lg-12 mb-3">
					<span class="badge badge-info text-dark ml-auto">
						<h3>Kelas Terdahulu</h3>
					</span>
				</div>
			</div>
			<div class="row">
				<?php foreach ($list_my_class as $key => $value) {

					$p_url_class_name = preg_replace("/[^A-Za-z0-9 ]/", '', $value['class_name']);
					$p_url_class_name = str_replace(' ', '-', $p_url_class_name);
					$p_url_class_name = strtolower($p_url_class_name);
					$current_year = date('Y');

				?>
					<?php //$value['tahun'] == date('N', strtotime('-1 year')) 
					?>
					<?php // if ($value['status'] == 2) { 
					?>
					<?php if ($value['status'] == 2 && $value['tahun'] < $current_year) { ?>
						<div class="col-md-3">
							<a class="class-link" href="<?= base_url('app/kelas/') . $p_url_class_name . '/' . $value['enroll_id'] ?>">
								<a class="class-link" href="<?= base_url('app/kelas/') . $value['enroll_id'] ?>">
									<div class="card">
										<div class="card-body card-child-class">
											<div class="child-class" style="background-image: url('<?= base_url('uploads/class_cover/') . $value['img']; ?>');"></div>
											<div class="child-class-title"><?= $value['class_name'] ?></div>
											<div class="child-class-mini-desc"><?= $value['description'] ?></div>
											<div class="row mb-3" style="padding: 10px; padding-bottom: 0px;">


												<?php if ($value['status'] == 2) { ?>
													<div class="col-md-8" style="padding-top: 7px;">
														<div class="progress progress-sm">
															<div class="progress-bar bg-info" style="width: <?= $value['percentage'] ?>%" role="progressbar" aria-valuenow="<?= $value['percentage'] ?>" aria-valuemin="0" aria-valuemax="100"></div>
														</div>
													</div>
													<div class="col-md-4">
														<h5 class="text-info fw-bold"><?= $value['percentage'] ?>%</h5>
													</div>
												<?php } else if ($value['status'] == 1) { ?>
													<div class="col-md-12 text-center">
														<a class="btn btn-black btn-sm btn-block btn-border" href="#">Menunggu Approval</a>
													</div>
												<?php } ?>

											</div>
										</div>
									</div>
								</a>
							</a>
						</div>
					<?php } ?>
				<?php } ?>
			</div>


			<div class="row">
				<div class="col-lg-12 mb-3">
					<h3 class="text-muted">Kelas Selesai</h3>
				</div>
			</div>

			<div class="row">
				<?php foreach ($list_my_class as $key => $value) {
					$p_url_class_name = strtolower(str_replace(' ', '-', $value['class_name']));

				?>

					<?php if ($value['status'] == 4) { ?>
						<div class="col-md-3">
							<!-- <a class="class-link" href="<?= base_url('app/kelas/') . $p_url_class_name . '/' . $value['enroll_id'] ?>"> -->
							<a class="class-link" href="<?= base_url('app/kelas/') . $value['enroll_id'] ?>">
								<div class="card">
									<div class="card-body card-child-class">
										<div class="child-class" style="background-image: url('<?= base_url('uploads/class_cover/') . $value['img']; ?>');"></div>
										<div class="child-class-title"><?= $value['class_name'] ?></div>
										<div class="child-class-mini-desc"><?= $value['description'] ?></div>
										<div class="row mb-3" style="padding: 10px; padding-bottom: 0px;">


											<?php if ($value['status'] == 2) { ?>
												<div class="col-md-8" style="padding-top: 7px;">
													<div class="progress progress-sm">
														<div class="progress-bar bg-info" style="width: <?= $value['percentage'] ?>%" role="progressbar" aria-valuenow="<?= $value['percentage'] ?>" aria-valuemin="0" aria-valuemax="100"></div>
													</div>
												</div>
												<div class="col-md-4">
													<h5 class="text-info fw-bold"><?= $value['percentage'] ?>%</h5>
												</div>
											<?php } else if ($value['status'] == 1) { ?>
												<div class="col-md-12 text-center">
													<a class="btn btn-black btn-sm btn-block btn-border" href="#">Menunggu Approval</a>
												</div>
											<?php } ?>

										</div>
									</div>
								</div>
							</a>
						</div>
					<?php } ?>
				<?php } ?>
			</div>

			<div class="row">
				<div class="col-lg-12 mb-3">
					<h3 class="text-muted">Menunggu Approval</h3>
				</div>
			</div>

			<div class="row">
				<?php foreach ($list_my_class as $key => $value) { ?>

					<?php if ($value['status'] == 1) { ?>
						<div class="col-md-3">
							<a class="class-link" href="#">
								<div class="card">
									<div class="card-body card-child-class">
										<div class="child-class" style="background-image: url('<?= base_url('uploads/class_cover/') . $value['img']; ?>');"></div>
										<div class="child-class-title"><?= $value['class_name'] ?></div>
										<div class="child-class-mini-desc"><?= $value['description'] ?></div>
										<div class="row mb-3" style="padding: 10px; padding-bottom: 0px;">


											<?php if ($value['status'] == 2) { ?>
												<div class="col-md-8" style="padding-top: 7px;">
													<div class="progress progress-sm">
														<div class="progress-bar bg-info w-75" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
													</div>
												</div>
												<div class="col-md-4">
													<h5 class="text-info fw-bold">75%</h5>
												</div>
											<?php } else if ($value['status'] == 1) { ?>
												<div class="col-md-12 text-center">
													<a class="btn btn-black btn-sm btn-block btn-border" href="#">Menunggu Approval</a>
												</div>
											<?php } ?>

										</div>
									</div>
								</div>
							</a>
						</div>
					<?php } ?>
				<?php } ?>
			</div>

		</div>
	</div>
	<?php // } 
	?>
</div>


<?php $this->load->view('app/base/base_js');  ?>

<script>
	<?php if ($this->session->flashdata('success') != null) { ?>
		swal('Success', '<?= $this->session->flashdata('success') ?>', 'success');
	<?php } elseif ($this->session->flashdata('error') != null) { ?>
		swal('Ups..', '<?= $this->session->flashdata('error') ?>', 'error');
	<?php } ?>
</script>

<script>
	// Tangani pencarian saat tekan Enter
	document.getElementById('searchInput').addEventListener('keypress', function(e) {
		if (e.key === 'Enter') {
			e.preventDefault();
			const search = this.value.trim();
			const url = new URL(window.location.href);
			url.searchParams.set('search', search);
			window.location.href = url.toString();
		}
	});

	// Tangani klik filter dropdown
	document.querySelectorAll('.filter-option').forEach(function(el) {
		el.addEventListener('click', function(e) {
			e.preventDefault();
			const order = this.getAttribute('data-order');
			const url = new URL(window.location.href);
			url.searchParams.set('order', order);
			window.location.href = url.toString();
		});
	});
</script>
</body>

</html>