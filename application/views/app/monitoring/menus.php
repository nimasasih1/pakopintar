<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
	.table tr td {
		font-size: 12px;
		height: 30px;
	}

	table.dataTable thead .sorting,
	table.dataTable thead .sorting_asc,
	table.dataTable thead .sorting_desc {
		background: none;
	}

	.href-menu,
	.href-menu:hover {
		text-decoration: none !important;
	}
</style>

<div class="main-panel">
	<div style="height:8%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container text-white py-4">

		</div>
	</div>

	<div class="container mt--5">
		<div class="page-inner mt--4">
			<h1 class="text-white font-weight-bold">MENU MONITORING</h1>

			<div class="row mt-4 pt-4">
				<div class="col-md-12">
					<div class="card" style="border-radius:15px !important;">
						<div class="card-body">
							<div class="row">

								<!-- <div class="col-md-4">
									<a class="href-menu" href="<?= base_url('app/monitoring/kelas') ?>">
										<div class="card card-stats card-round">
											<div class="card-body ">
												<div class="row align-items-center">
													<div class="col-icon">
														<div class="icon-big text-center icon-primary bubble-shadow-small">
															<i class="far fa-object-group"></i>
														</div>
													</div>
													<div class="col col-stats ml-3 ml-sm-0">
														<div class="numbers">
															<h4 class="card-stitle">Monitoring Kelas</h4>
														</div>
													</div>
												</div>
											</div>
										</div>
									</a>
								</div> -->

								<div class="col-md-4">
									<a class="href-menu" href="<?= base_url('app/monitoring/enroll_mp_by_plant') ?>">
										<div class="card card-stats card-round" style="border-radius:10px !important; border:1px solid #ced4da">
											<div class="card-body ">
												<div class="row align-items-center">
													<div class="col-icon">
														<div class="icon-big text-center icon-primary bubble-shadow-small">
															<i class="far fa-user"></i>
														</div>
													</div>
													<div class="col col-stats ml-3 ml-sm-0">
														<div class="numbers">
															<h4 class="card-stitle">Monitoring Enroll MP</h4>
														</div>
													</div>
												</div>
											</div>
										</div>
									</a>
								</div>

								<?php if ($sess_userdata_pakopintar['KJ'] == 'KJ5' || $sess_userdata_pakopintar['KJ'] == 'KJ6' || $sess_userdata_pakopintar['KJ'] == 'KJ7' || $sess_userdata_pakopintar['POSITION_NAME'] == 'DEPUTY DEPARTMENT HEAD') { ?>

									<div class="col-md-4">
										<a class="href-menu" href="<?= base_url('app/approval_kelas') ?>">
											<div class="card card-stats card-round" style="border-radius:10px !important; border:1px solid #ced4da">
												<div class="card-body ">
													<div class="row align-items-center">
														<div class="col-icon">
															<div class="icon-big text-center icon-primary bubble-shadow-small">
																<i class="far fa-check-circle"></i>
															</div>
														</div>
														<div class="col col-stats ml-3 ml-sm-0">
															<div class="numbers">
																<h4 class="card-stitle">Approval Kelas</h4>
															</div>
														</div>
													</div>
												</div>
											</div>
										</a>
									</div>

									<div class="col-md-4">
										<a class="href-menu" href="<?= base_url('app/monitoring_all_kelas') ?>">
											<div class="card card-stats card-round" style="border-radius:10px !important; border:1px solid #ced4da">
												<div class="card-body ">
													<div class="row align-items-center">
														<div class="col-icon">
															<div class="icon-big text-center icon-primary bubble-shadow-small">
																<i class="far fa-chart-bar"></i>
															</div>
														</div>
														<div class="col col-stats ml-3 ml-sm-0">
															<div class="numbers">
																<h4 class="card-stitle">Monitoring Kelas</h4>
															</div>
														</div>
													</div>
												</div>
											</div>
										</a>
									</div>

								<?php } ?>


								<?php if (($role == 3 && $role_type == 'HRD') || ($role == 6 && $role_type == 'HRD') || ($role == 3) || ($role == 4) || ($role == 6)) {  ?>
									<div class="col-md-4">
										<a class="href-menu" href="<?= base_url('app/tna_request') ?>">
											<div class="card card-stats card-round" style="border-radius:10px !important; border:1px solid #ced4da">
												<div class="card-body ">
													<div class="row align-items-center">
														<div class="col-icon">
															<div class="icon-big text-center icon-primary bubble-shadow-small">
																<i class="far fa-check-circle"></i>
															</div>
														</div>
														<div class="col col-stats ml-3 ml-sm-0">
															<div class="numbers">
																<h4 class="card-stitle">Approval Permintaan Training</h4>
															</div>
														</div>
													</div>
												</div>
											</div>
										</a>
									</div>

									<!-- <div class="col-md-4">
										<a class="href-menu" href="<?= base_url('app/approval_form') ?>">
											<div class="card card-stats card-round" style="border-radius:10px !important; border:1px solid #ced4da">
												<div class="card-body ">
													<div class="row align-items-center">
														<div class="col-icon">
															<div class="icon-big text-center icon-primary bubble-shadow-small">
																<i class="far fa-check-circle"></i>
															</div>
														</div>
														<div class="col col-stats ml-3 ml-sm-0">
															<div class="numbers">
																<h4 class="card-stitle">Approval Kebutuhan Training (New)</h4>
															</div>
														</div>
													</div>
												</div>
											</div>
										</a>
									</div> -->

									<?php if (($role == 6 && $role_type == 'HRD')) { ?>
										<div class="col-md-4">
											<!-- <a class="href-menu" href="<?= base_url('app/idp_request') ?>"> -->
											<a class="href-menu" href="<?= base_url('app/assessment_apv') ?>">
												<div class="card card-stats card-round" style="border-radius:10px !important; border:1px solid #ced4da">
													<div class="card-body ">
														<div class="row align-items-center">
															<div class="col-icon">
																<div class="icon-big text-center icon-primary bubble-shadow-small">
																	<i class="far fa-check-circle"></i>
																</div>
															</div>
															<div class="col col-stats ml-3 ml-sm-0">
																<div class="numbers">
																	<h4 class="card-stitle">Approval Assessment</h4>
																	<?php if (count($count) > 0) { ?>
																		<i class="badge badge-danger"><?= count($count) ?></i>
																	<?php } ?>
																</div>
															</div>
														</div>
													</div>
												</div>
											</a>
										</div>
										<div class="col-md-4">
											<a class="href-menu" href="<?= base_url('app/progress_idp1_app1') ?>">
												<div class="card card-stats card-round" style="border-radius:10px !important; border:1px solid #ced4da">
													<div class="card-body ">
														<div class="row align-items-center">
															<div class="col-icon">
																<div class="icon-big text-center icon-primary bubble-shadow-small">
																	<i class="far fa-check-circle"></i>
																</div>
															</div>
															<div class="col col-stats ml-3 ml-sm-0">
																<div class="numbers">
																	<h4 class="card-stitle">Approval IDP</h4>
																</div>
															</div>
														</div>
													</div>
												</div>
											</a>
										</div>
									<?php } ?>

									<?php if ($sess_userdata_pakopintar['UNIT'] == "VHRO") { ?>
										<div class="col-md-4">
											<a class="href-menu" href="<?= base_url('app/tna_act_report_app') ?>">
												<div class="card card-stats card-round" style="border-radius:10px !important; border:1px solid #ced4da">
													<div class="card-body ">
														<div class="row align-items-center">
															<div class="col-icon">
																<div class="icon-big text-center icon-primary bubble-shadow-small">
																	<i class="far fa-check-circle"></i>
																</div>
															</div>
															<div class="col col-stats ml-3 ml-sm-0">
																<div class="numbers">
																	<h4 class="card-stitle">Approval Laporan Aktivitas Training</h4>
																</div>
															</div>
														</div>
													</div>
												</div>
											</a>
										</div>
								<?php }
								} ?>

							</div>

						</div>
					</div>
				</div>

			</div>
		</div>
	</div>
</div>


<?php $this->load->view('app/base/base_js');  ?>

<script type="text/javascript">
	$('.table').DataTable({
		"bPaginate": false,
		"bInfo": false,
		"bSortable": false,
		"searching": false,
		"bSorting": false,
		"ordering": false,
		dom: 'Bfrtip',
		buttons: [
			'copy', 'csv', 'excel', 'print'
		]
	});

	$("#main-cb").click(function() {
		$('#tb_approve tbody input[type="checkbox"]').prop('checked', this.checked);
	});

	$('.table tbody').on('change', '.child-cb', function(e) {
		var n_child_cb = $('.child-cb').length;
		var n_checked = $('.child-cb:checked').length;

		if (n_child_cb == n_checked) {
			$("#main-cb").prop('checked', true);
		} else {
			$("#main-cb").prop('checked', false);
		}
	});
</script>

</body>

</html>