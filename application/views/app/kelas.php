<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
	tr.locked {
		opacity: .5;
		cursor: not-allowed;
		-webkit-user-select: none;
		-moz-user-select: none;
		-ms-user-select: none;
		user-select: none;
	}

	tr.locked a {
		pointer-events: none;
	}

	.accordion .card>.card-header>.span-mode {
		margin-left: auto;
		margin-right: 10px;
	}

	.tb-accor-materi tr td:nth-child(2) {
		text-align: center;
	}

	.tb-accor-materi {
		margin-bottom: 0px;
	}

	.sub-header {
		-webkit-box-shadow: 2px 6px 15px 0px rgb(69 65 78 / 10%);
		-moz-box-shadow: 2px 6px 15px 0px rgba(69, 65, 78, 0.1);
		box-shadow: 2px 6px 15px 0px rgb(69 65 78 / 10%);
		border: 0px;
	}

	/* styles.css */
	.modal {
		display: none;
		position: fixed;
		z-index: 1;
		left: 0;
		top: 0;
		width: 100%;
		height: 100%;
		overflow: auto;
		background-color: rgb(0, 0, 0);
		background-color: rgba(0, 0, 0, 0.4);
	}

	.modal-content {
		background-color: #fefefe;
		margin: 15% auto;
		padding: 20px;
		border: 1px solid #888;
		width: 80%;
	}

	.close {
		color: #aaa;
		float: right;
		font-size: 28px;
		font-weight: bold;
	}

	.close:hover,
	.close:focus {
		color: black;
		text-decoration: none;
		cursor: pointer;
	}
</style>

<div class="main-panel">
	<div style="height:8% !important;"></div>
	<div class="bg-primary2 pt-4 pb-3">
		<div class="container-fluid ml-lg-4 text-white py-2">
			<div class="d-flexs align-items-centers">

				<div class="row">
					<div class=" col-lg-4">
						<div class="card">
							<div class="card-body p-3 text-center" style="padding: 0px !important;">
								<div style="display: block;width: 100%;height: 200px;overflow: hidden; border-radius: 6px;background-image: url('<?= base_url('uploads/class_cover/') . $detail_kelas['img']; ?>');background-size: cover;background-position: center;"></div>
							</div>
						</div>
					</div>
					<div class="col-lg-7">
						<h1><?= $detail_kelas['class_name'] ?> </h1>
						<h5><?= $detail_kelas['description'] ?></h5>
						<p>
							<?php foreach ($tag_aspek as $key => $value) {
								if ($value['id'] == 1) {
									echo "<span class='badge badge-warning mr-2'>" . $value['nama_aspek'] . "</span>";
								} else if ($value['id'] == 2) {
									echo "<span class='badge badge-success mr-2'>" . $value['nama_aspek'] . "</span>";
								} else if ($value['id'] == 3) {
									echo "<span class='badge badge-light mr-2'>" . $value['nama_aspek'] . "</span>";
								}
							}
							?>
						</p>
						<h5 class="mt-3 "><i class="fas fa-users"></i> <?= $qty_enroll_class ?> Orang mengambil kelas ini</h5>
						<h2 style="color: #fff200;">
							<i class="fas fa-star"></i>
							<!-- <i class="fas fa-star"></i>
							<i class="fas fa-star"></i>
							<i class="fas fa-star"></i>
							<i class="fas fa-star"></i> -->
							<span style="color: #fff; font-size: 15px;"><?= $rating_class->score; ?></span>
						</h2>

					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="card">
		<div class="page-navs sub-header py-3">
			<div class="container-fluid">
				<div class="row">
					<div class="col-lg-12">
						<div class="d-flex align-items-center">
							<div class="avatar-lg mr-3">
								<img src="http://<?= $_SERVER['HTTP_HOST'] ?>/foto_karyawan/<?= $detail_kelas['trainer'] ?>.png" onerror="this.onerror=null;this.src='<?= base_url() ?>/uploads/avatar/account.png';" alt="..." class="avatar-img rounded-circle">
							</div>
							<div>
								<h5 style="margin-bottom: 0px;"><b><a href="#"><?= $detail_kelas['nama_trainer'] ?></a></b></h5>
								<small class="text-muted">Trainer</small>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="container-fluid">
		<div class="page-inner mt-3">
			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">Syllabus</div>
						<div class="card-body">
							<?= nl2br(htmlspecialchars($detail_kelas['description2'])) ?>
						</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">Syarat Kelulusan</div>
						<div class="card-body">
							<div class="row">
								<div class="col-sm-6 col-lg-6">
									<div class="card p-3">
										<div class="d-flex align-items-center">
											<?php if ($progress_materi['is_complete']) { ?>
												<span class="stamp stamp-md bg-success mr-3">
													<i class="fa fa-check"></i>
												</span>
											<?php } else { ?>
												<span class="stamp stamp-md bg-danger mr-3">
													<i class="fa fa-times"></i>
												</span>
											<?php } ?>
											<div>
												<h5 class="mb-1"><b>Selesaikan Seluruh Materi</b></h5>
												<small class="text-muted"><?= $progress_materi['total_materi'] ?> Video materi</small>
											</div>
										</div>
									</div>
								</div>

								<div class="col-sm-6 col-lg-6">
									<div class="card p-3">
										<div class="d-flex align-items-center">
											<?php if ($progress_posttest['is_complete']) { ?>
												<span class="stamp stamp-md bg-success mr-3">
													<i class="fa fa-check"></i>
												</span>
											<?php } else { ?>
												<span class="stamp stamp-md bg-danger mr-3">
													<i class="fa fa-times"></i>
												</span>
											<?php } ?>
											<div>
												<h5 class="mb-1"><b>Selesaikan Post Test</b></h5>
												<?php if ($progress_posttest['is_complete']) { ?>
													<small class="text-muted">Nilai kamu <b><?= $progress_posttest['test_score'] ?></b></small>
												<?php } else { ?>
													<small class="text-muted">Nilai minimum <b><?= $detail_kelas['quiz_minimum_score'] ?></b></small>
												<?php } ?>

											</div>
										</div>
									</div>
								</div>
							</div>

							<div class="row">

								<div class="col-sm-6 col-lg-6">
									<div class="card p-3">
										<div class="d-flex align-items-center">
											<?php if ($progress_assignment['is_complete']) { ?>
												<span class="stamp stamp-md bg-success mr-3">
													<i class="fa fa-check"></i>
												</span>
											<?php } else if ($progress_assignment['assignment_submited'] == 'Y') { ?>
												<span class="stamp stamp-md bg-primary mr-3">
													<i class="fa fa-sync fa-spin"></i>
												</span>
											<?php } else { ?>
												<span class="stamp stamp-md bg-danger mr-3">
													<i class="fa fa-times"></i>
												</span>
											<?php } ?>
											<div>
												<h5 class="mb-1"><b>Selesaikan Assignment</b></h5>
												<small class="text-muted"><?= $progress_assignment['progress_msg'] ?></small>
											</div>
										</div>
									</div>
								</div>


								<div class="col-sm-6 col-lg-6">
									<div class="card p-3">
										<div class="d-flex align-items-center">
											<?php if ($progress_feedback['is_complete']) { ?>
												<span class="stamp stamp-md bg-success mr-3">
													<i class="fa fa-check"></i>
												</span>
											<?php } else { ?>
												<span class="stamp stamp-md bg-danger mr-3">
													<i class="fa fa-times"></i>
												</span>
											<?php } ?>
											<div>
												<h5 class="mb-1"><b>Berikan Feed Back</b></h5>
												<small class="text-muted">Tuliskan review rating kelas ini</small>
											</div>
										</div>
									</div>
								</div>
							</div>

						</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">Konten Kelas</div>
						<div class="card-body">
							<div class="row">
								<div class="col-md-12">
									<table class="table">

										<!-- PRETEST -->
										<?php foreach ($progress_kelas as $key => $value) {
											if ($value['progress_name'] == 'PRETEST') { ?>
												<tr>
													<td style="width: 5%;"><i class="fas fa-pencil-alt"></i></td>
													<td style="width: 65%;"><a href="<?= base_url('app/pretest/' . $value['enroll_id']) ?>">Pretest</a></td>
													<td style="width: 15%;">-</td>
													<td style="width: 5%;">
														<?php if ($value['is_taken'] == 'Y') { ?>
															<i class="fas fa-check-circle text-success"></i>
														<?php } else if ($value['CUR_PROGRESS'] == 'Y') { ?>
														<?php } else { ?>

														<?php } ?>
													</td>

												</tr>
										<?php }
										} ?>

										<!-- MATERI -->
										<tr>
											<td style="vertical-align: top !important;"><i class="fas fa-list-alt mt-4"></i></td>
											<td colspan="3" style="padding: 0px !important;">
												<div class="tab-content" id="v-pills-tabContent">
													<div class="tab-pane active show" id="v-pills-home-icons" role="tabpanel" aria-labelledby="v-pills-home-tab-icons">
														<div class="accordion accordion-secondary">
															<div class="card" style="margin-bottom: 0px;">
																<div class="card-header collapsed" id="headingOne" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne" role="button" style="background-color: #fff;">
																	<div class="span-title ml-2">
																		Materi
																	</div>
																	<div class="span-mode"></div>
																</div>
																<div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion" style="background-color: #fff">
																	<table class="table tb-accor-materi">

																		<?php foreach ($progress_kelas as $key => $value) {
																			if ($value['progress_name'] == 'MATERI') {

																				$class_name_uri = preg_replace("/[^A-Za-z0-9 ]/", '', $value['class_materi_name']);
																				$class_name_uri = str_replace(' ', '-', $class_name_uri);
																				$class_name_uri = strtolower($class_name_uri);
																		?>
																				<tr class="<?= ($value['IS_LOCKED'] == 'N') ? '' : 'locked' ?>">
																					<td style="width: 92%"><a href="<?= ($value['IS_LOCKED'] == 'N') ? base_url('app/class_materi/') . $value['enroll_id'] . '/' . $value['class_id'] . '/' . $value['class_materi_id'] .  '/' . 0 : '#' ?>"><i class="fas fa-play-circle mr-2"></i> <?= $value['class_materi_name'] ?></a></td>
																					<td style="width: 7.5%">
																						<?php if ($value['is_taken'] == 'Y') { ?>
																							<i class="fas fa-check-circle text-success"></i>
																						<?php } else if ($value['CUR_PROGRESS'] == 'Y') { ?>
																						<?php } else { ?>
																							<i class="fas fa-lock text-danger"></i>
																						<?php } ?>
																					</td>
																				</tr>

																		<?php }
																		} ?>
																	</table>
																</div>

															</div>
														</div>

													</div>
												</div>
											</td>
										</tr>

										<!-- PENGAYAAM -->
										<?php foreach ($progress_kelas as $key => $value) {
											if ($value['progress_name'] == 'PENGAYAAN') { ?>
												<tr class="<?= ($value['IS_LOCKED'] == 'N') ? '' : 'locked' ?>">
													<td><i class="fas fa-paperclip"></i></td>
													<td style="width: 65%;"><a href="<?= base_url('app/pengayaan/' . $value['enroll_id']) ?>">Pengayaan</a></td>
													<td style="width: 15%;"></td>
													<td style="width: 5%;">
														<?php if ($value['is_taken'] == 'Y') { ?>
															<i class="fas fa-check-circle text-success"></i>
														<?php } else if ($value['CUR_PROGRESS'] == 'Y') { ?>
														<?php } else { ?>
															<i class="fas fa-lock text-danger"></i>
														<?php } ?>
													</td>
												</tr>
										<?php }
										} ?>

										<!-- POSTTEST -->
										<?php foreach ($progress_kelas as $key => $value) {
											if ($value['progress_name'] == 'POSTTEST') { ?>

												<tr class="<?= ($value['IS_LOCKED'] == 'N') ? '' : 'locked' ?>">
													<td><i class="fas fa-pen-square"></i></td>
													<td><a href="<?= ($value['IS_LOCKED'] == 'N') ? base_url('app/posttest/' . $value['enroll_id']) : '#' ?>">Post Test</a></td>
													<td style="width: 15%;"></td>
													<td style="width: 5%;">
														<?php if ($value['is_taken'] == 'Y') { ?>
															<i class="fas fa-check-circle text-success"></i>
														<?php } else if ($value['CUR_PROGRESS'] == 'Y') { ?>
														<?php } else { ?>
															<i class="fas fa-lock text-danger"></i>
														<?php } ?>
													</td>
												</tr>
										<?php }
										} ?>

										<!-- ASSIGNMENT -->
										<?php foreach ($progress_kelas as $key => $value) {
											if ($value['progress_name'] == 'ASSIGNMENT') { ?>

												<tr class="<?= ($value['IS_LOCKED'] == 'N') ? '' : 'locked' ?>">
													<td><i class="fas fa-file-alt"></i></td>
													<td><a href="<?= ($value['IS_LOCKED'] == 'N') ? base_url('app/assignment/' . $value['enroll_id'] . '/' . $value['class_materi_name'])  : '#' ?>">Assignment</a></td>
													<td style="width: 15%;"></td>
													<td style="width: 5%;">
														<?php if ($value['is_taken'] == 'Y') { ?>
															<i class="fas fa-check-circle text-success"></i>
														<?php } else if ($value['CUR_PROGRESS'] == 'Y') { ?>
														<?php } else { ?>
															<i class="fas fa-lock text-danger"></i>
														<?php } ?>
													</td>
												</tr>
										<?php }
										} ?>

										<!-- FEEDBACK -->
										<?php foreach ($progress_kelas as $key => $value) {
											if ($value['progress_name'] == 'FEED_BACK') { ?>

												<tr class="<?= ($value['IS_LOCKED'] == 'N') ? '' : 'locked' ?>">
													<td><i class="fas fa-comment-dots"></i></td>
													<td><a href="<?= ($value['IS_LOCKED'] == 'N') ? base_url('app/feed_back/') . $value['enroll_id'] . '/' . $value['class_id'] : '#' ?>">Feed Back</a></td>
													<td style="width: 15%;"></td>
													<td style="width: 5%;">
														<?php if ($value['is_taken'] == 'Y') { ?>
															<i class="fas fa-check-circle text-success"></i>
														<?php } else if ($value['CUR_PROGRESS'] == 'Y') { ?>
														<?php } else { ?>
															<i class="fas fa-lock text-danger"></i>
														<?php } ?>
													</td>
												</tr>
										<?php }
										} ?>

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


<?php $this->load->view('app/base/base_js');  ?>
<script>
	$(document).ready(function() {

		$('#pengayaanModal').on('show.bs.modal', function(event) {
			var modal = $(this);

			// Reset nilai input tanggal dan jam saat modal dibuka
			modal.find('#tanggalPengayaan').val('');
			modal.find('#jamPengayaan').val('');
		});

		<?php if ($this->session->flashdata('success') != null) { ?>
			swal('<?= $this->session->flashdata('success') ?>', '', 'success');
		<?php } elseif ($this->session->flashdata('error')) { ?>
			swal('<?= $this->session->flashdata('error') ?>', '', 'error');
		<?php } ?>
	});
</script>

</body>

</html>