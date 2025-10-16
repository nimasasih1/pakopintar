
<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
	tr.locked {
		opacity: .5;
		cursor: not-allowed;
	}
	tr.locked a {
		pointer-events: none;
	}

	.accordion .card > .card-header > .span-mode {
	    margin-left: auto;
	    margin-right: 10px;
	}

	.tb-accor-materi tr td:nth-child(2) {
		text-align: center;
	}

	.tb-accor-materi {
		margin-bottom: 0px;
	}
</style>

<div class="main-panel">
<div style="height:10%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container text-white py-2">
			<div class="d-flex align-items-center">
				
				<!-- <div class="ml-auto">
					<a href="#" class="btn btn-info btn-round">Manage</a>
				</div> -->
			</div>
		</div>
	</div>

	<div class="container mt--5">
		<div class="page-inner mt--3">
			<div class="row">
				
				
				<div class="col-6 col-sm-4 col-lg-4">
					<div class="card">
						<div class="card-body p-3 text-center" style="padding: 0px !important;">
							<div style="display: block;width: 100%;height: 200px;overflow: hidden; border-radius: 6px;background-image: url('<?= base_url('uploads/class_cover/') . $detail_kelas['img'] ; ?>');background-size: cover;background-position: center;">
										
									</div>
						</div>
					</div>
				</div>

				
				<div class="col-6 col-sm-4 col-lg-8" style="padding-top: 60px;">
					<h1><?= $detail_kelas['class_name'] ?>	</h1>
					<h5><?= $detail_kelas['description'] ?></h5>
				</div>
				
			</div>
			
			<div class="row">
				<div class="col-md-8 mb-3">
					<h2>Konten Kelas</h2>
					<ul>
						<?= str_replace('
', '<br />', $detail_kelas['description2']) ?>
					</ul>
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
										
										<tr>
										
											<td style="width: 5%;"><i class="fas fa-pencil-alt"></i></td>
											<td style="width: 65%;"><a href="<?= base_url('app/quiz/' . $enroll_id ) ?>?test=pretest">Pretest</a></td>
											<td style="width: 15%;"><?php echo $is_pretest ? 'Nilai : ' . $pretest['nilai'] : '' ?></td>
											<td style="width: 5%;">
												<i class="fas fa-check-circle text-success"></i>
												<?php if (count($pretest) > 0) { ?>
													<i class="fas fa-check-circle text-success"></i>
												<?php } ?>
											</td>
											
										</tr>

										<tr>
											<td style="vertical-align: top !important;"><i class="fas fa-list-alt mt-4" ></i></td>
											<td colspan="3" style="padding: 0px !important;">
												<div class="tab-content" id="v-pills-tabContent">
													<div class="tab-pane active show" id="v-pills-home-icons" role="tabpanel" aria-labelledby="v-pills-home-tab-icons">
														<div class="accordion accordion-secondary">
															<div class="card" style="margin-bottom: 0px;" >
																<div class="card-header collapsed" id="headingOne" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne" role="button" style="background-color: #fff;">
																	
																	<div class="span-title ml-2">
																		Materi
																	</div>
																	<div class="span-mode"></div>
																</div>
																<div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion" style="background-color: #fff" >
																	<table class="table tb-accor-materi">
																		
																		<?php foreach ($materi as $key => $value) { ?>
											
																			
																		<tr>
																			<td style="width: 92%"><a href="<?= base_url();?>app/materi1?idmateri=<?= $value['id'];?>"><i class="fas fa-play-circle mr-2"></i> <?= $value['nama_materi'] ?></a></td>
																			<td style="width: 7.5%"><i class="fas fa-check-circle text-success"></i></td>
																		</tr>

																		<?php } ?>
																	</table>
																</div>
																
															</div>
														</div>
														
													</div>
												</div>
											</td>
										</tr>
										

										

									

									

										<tr class="<?php echo $is_materi ? '' : 'locked' ?>">
										
											<td style="width: 5%;"><i class="fas fa-pen-square"></i></td>
											<td style="width: 65%;"><a href="<?= base_url('app/quiz/' . $enroll_id ) ?>?test=posttest">Post Test</a></td>
											<td style="width: 15%;"><?php echo $is_posttest ? 'Nilai : ' . $posttest['nilai'] : '' ?></td>
											<td style="width: 5%;"
>												<i class="fas fa-check-circle text-success"></i>
												<?php if (count($posttest) > 0) { ?>
													<i class="fas fa-check-circle text-success"></i>
												<?php } ?>
											</td>
											
										</tr>

										<tr class="<?php echo $is_posttest ? '' : 'lockedx' ?>">
											<td ><i class="fas fa-file-alt"></i></td>
											<td ><a href="<?= base_url('app/assignment?id='. $enroll_id ) ?>">Assignment</a></td>
											<td style="width: 15%;"></td>
											<td style="width: 5%;">
												<i class="fas fa-check-circle text-success"></i>
											</td>
										</tr>

										<tr class="<?php echo $is_posttest ? '' : 'lockedx' ?>">
											<td ><i class="fas fa-comment-dots"></i></td>
											<td ><a href="<?= base_url('app/feed_back') ?>">Feed Back</a></td>
											<td style="width: 15%;"></td>
											<td style="width: 5%;">
												
											</td>
										</tr>

										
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

</body>
</html>