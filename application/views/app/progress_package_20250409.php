<?php $this->load->view('app/base/header'); ?>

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
	<div class="container-fluid">
		<div class="page-inner mt-3">
			<?php foreach ($list_package as $key => $lp) { ?>
				<div class="row">
					<div class="col-md-12">
						<div class="card">
							<div class="card-header"> <?= $lp['package_name'] ?> - <?= $lp['id'] ?></div>
							<div class="card-body">
								<div class="row">
									<div class="col-md-12">
										<table class="table">
											<!-- MATERI -->
											<?php foreach ($package_class_list as $key => $cl) {
												if ($cl['package_id'] == $lp['id']) { ?>
													<tr>
														<td style="vertical-align: top !important;"><i
																class="fas fa-list-alt mt-4"></i></td>
														<td colspan="3" style="padding: 0px !important;">
															<div class="tab-content" id="v-pills-tabContent">
																<div class="tab-pane active show" id="v-pills-home-icons"
																	role="tabpanel" aria-labelledby="v-pills-home-tab-icons">
																	<div class="accordion accordion-secondary">
																		<div class="card" style="margin-bottom: 0px;">
																			<div class="card-header collapsed" id="headingOne"
																				data-toggle="collapse" data-target="#collapseOne"
																				aria-expanded="true" aria-controls="collapseOne"
																				role="button" style="background-color: #fff;">
																				<div class="span-title ml-2">
																					<?= $cl['class_name'] ?>
																				</div>
																				<div class="span-mode"></div>
																			</div>
																			<div id="collapseOne" class="collapse show"
																				aria-labelledby="headingOne"
																				data-parent="#accordion"
																				style="background-color: #fff">
																				<table class="table tb-accor-materi">

																					<?php foreach ($package_class_detail as $key => $pcd) {
																						if ($pcd['package_id'] == $lp['id'] && $pcd['class_id'] == $cl['class_id']) {
																							if($pcd['progress_name']=='MATERI'){
																								$fl = 'fas fa-play-circle mr-2' ;
																								$dsp_vl = $pcd['class_materi_name'];
																							}else{
																								$fl = '' ;
																								$dsp_vl = $pcd['progress_name'];
																							}

																							// $class_name_uri = preg_replace("/[^A-Za-z0-9 ]/", '', $value['class_materi_name']);
																							// $class_name_uri = str_replace(' ', '-', $class_name_uri);
																							// $class_name_uri = strtolower($class_name_uri);
																							?>
																							<!-- <tr
																								class="<?= ($pcd['is_taken'] == 'N') ? '' : 'locked' ?>"> -->
																							<tr>
																								<td style="width: 92%"><a
																										href="<?= ($pcd['is_taken'] == 'N') ? base_url('app/class_materi/') . $pcd['package_id'] . '/' . $pcd['class_id'] . '/' . $pcd['class_materi_id'] . '/' . 0 : '#' ?>"><i
																											class="<?= $fl ?>"></i>
																										<?= $dsp_vl ?></a>
																								</td>
																								<td style="width: 7.5%">
																									<?php if ($pcd['is_taken'] == 'Y') { ?>
																										<i
																											class="fas fa-check-circle text-success"></i>
																									<?php } else if ($pcd['is_taken'] == 'Y') { ?>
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
												<?php }
											} ?>

											<!-- ASSIGNMENT
											<?php foreach ($progress_kelas as $key => $value) {
												if ($value['progress_name'] == 'ASSIGNMENT') { ?>

													<tr class="<?= ($value['IS_LOCKED'] == 'N') ? '' : 'locked' ?>">
														<td><i class="fas fa-file-alt"></i></td>
														<td><a href="<?= ($value['IS_LOCKED'] == 'N') ? base_url('app/assignment/' . $value['enroll_id'] . '/' . $value['class_materi_name']) : '#' ?>">Assignment</a></td>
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
											} ?> -->


											<tr>
												<td><i class="fas fa-file-alt"></i></td>
												<td>tes</td>
												<td style="width: 15%;"></td>
												<td style="width: 5%;">
													tes
												</td>
											</tr>

										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			<?php } ?>



		</div>
	</div>
</div>


<?php $this->load->view('app/base/base_js'); ?>
<script>
	$(document).ready(function () {

		$('#pengayaanModal').on('show.bs.modal', function (event) {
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