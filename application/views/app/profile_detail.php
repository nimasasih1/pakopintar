<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
	.table tr td {
		font-size: 12px;
		height: 30px;
	}
</style>

<div class="main-panel">
	<div style="height:5%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container-fluid ml-4 text-white py-2">
			<div class="d-flex align-items-center">
				<div class="mr-3">
					<h1 class="mb-3">User Profile</h1>
				</div>
			</div>
		</div>
	</div>

	<div class="container mt--5">
		<div class="page-inner mt--3">

			<div class="row">
				<div class="col-md-3">
					<div class="card card-profile">
						<div class="card-header" style="background-image: url('../assets/img/blogpost.jpg')">
							<div class="profile-picture">
								<div class="avatar avatar-xl">
									<img onerror="this.onerror=null;this.src='<?= base_url() ?>/uploads/avatar/account.png';" src="http://<?= $_SERVER['HTTP_HOST'] ?>/foto_karyawan/<?= $sess_userdata_pakopintar['npk'] ?>.png" class="avatar-img rounded-circle">
								</div>
							</div>
						</div>


						<div class="card-body">
							<div class="user-profile text-center">
								<div class="name"><?= $detail_user['NAME'] . ' ' . $detail_user['EDUCATION'] ?></div>
								<div class="job"><?= $detail_user['UNIT_NAME'] ?></div>
								<div class="desc"><?= $detail_user['SUBAREA_NAME'] ?></div>
								<div class="desc"><?= $detail_user['BIRTH_PLACE'] . ' ' . date('d-m-Y', strtotime($detail_user['BIRTH_DATE'])) ?></div>
								<div class="desc"><?= $detail_user['EMP_GROUP'] ?></div>
								<div class="social-media">
									<!-- <a class="btn btn-info btn-twitter btn-sm btn-link" href="#">
										<span class="btn-label just-icon"><i class="flaticon-twitter"></i> </span>
									</a>
									<a class="btn btn-danger btn-sm btn-link" rel="publisher" href="#">
										<span class="btn-label just-icon"><i class="flaticon-google-plus"></i> </span>
									</a>
									<a class="btn btn-primary btn-sm btn-link" rel="publisher" href="#">
										<span class="btn-label just-icon"><i class="flaticon-facebook"></i> </span>
									</a>
									<a class="btn btn-danger btn-sm btn-link" rel="publisher" href="#">
										<span class="btn-label just-icon"><i class="flaticon-dribbble"></i> </span>
									</a> -->
								</div>
								<div class="view-profile">
									<!-- <a href="#" class="btn btn-secondary btn-block">View Full Profile</a> -->
								</div>
							</div>
						</div>

						<div class="card-footer">
							<div class="row user-stats text-center">
								<div class="col-4">
									<div class="number">1</div>
									<div class="title">Basic Mentality</div>
								</div>
								<div class="col-4">
									<div class="number">1</div>
									<div class="title">Training Leadership</div>
								</div>
								<div class="col-4">
									<div class="number">0</div>
									<div class="title">Technical Skill</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-md-9">
					<div class="card card-with-nav">
						<div class="card-header">
							<div class="row row-nav-line">
								<ul class="nav nav-tabs nav-line nav-color-secondary w-100 pl-3" role="tablist">
									<li class="nav-item"> <a class="nav-link active show" data-toggle="tab" href="#nav-profile" role="tab" aria-selected="true">Profile</a> </li>
									<li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#nav-history" role="tab" aria-selected="false">History Kelas</a> </li>
									<li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#nav-training" role="tab" aria-selected="false">History Training</a> </li>
									<li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#nav-upcoming" role="tab" aria-selected="false">Upcoming Development</a> </li>
									<!-- <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#nav-sertifikat" role="tab" aria-selected="false">Sertifikat</a> </li> -->
								</ul>
							</div>
						</div>
						<div class="card-body">
							<?php echo form_open_multipart('app/update_user') ?>
							<div class="tab-content" id="nav-tabContent">
								<div class="tab-pane fade show active" id="nav-profile" role="tabpanel" aria-labelledby="nav-home-tab">
									<div class="card-body">
										<h4>IDENTITAS KARYAWAN</h4>
										<hr>
										<div class="row mt-3">
											<div class="col-md-6">
												<div class="form-group form-group-default">
													<label>Start Date Work</label>
													<input type="" class="form-control" name="name" placeholder="" value="<?= date('Y-m-d', strtotime($detail_user['ENTERPRISE_BEGIN'])) ?>" readonly>
												</div>
											</div>
											<!-- <div class="col-md-6">
												<div class="form-group form-group-default">
													<label>Start Promotion</label>
													<input type="" class="form-control" name="email" placeholder="" value="<?= $detail_user[''] ?>" readonly>
												</div>
											</div> -->
										</div>
										<div class="row mt-6">
											<div class="col-md-6">
												<div class="form-group form-group-default">
													<label>Sub Gol/KJ</label>
													<input type="" class="form-control" id="datepicker" name="" value="<?= $detail_user['KJ'] ?>" placeholder="" readonly>
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group form-group-default">
													<label>Position</label>
													<input type="" class="form-control" value="<?= $detail_user['POSITION_NAME'] ?>" name="golongan" placeholder="" readonly>
												</div>
											</div>
											<!-- <div class="col-md-6">
												<div class="form-group form-group-default">
													<label>HAV</label>
													<input type="" class="form-control" value="<?= $detail_user[''] ?>" name="HAV" placeholder="" readonly>
												</div>
											</div> -->
											<!-- <div class="col-md-6">
												<div class="form-group form-group-default">
													<label>Departemen</label>
													<input type="text" class="form-control" value="<?= $detail_user['dept'] ?>" name="address" placeholder="Address">
												</div>
											</div> -->
										</div>
										<!-- <div class="card-footer text-center">
											<input type="submit" class="btn btn-primary">
										</div> -->
										<?php echo form_close() ?>
									</div>
								</div>

								<div class="tab-pane fade" id="nav-history" role="tabpanel" aria-labelledby="nav-home-tab">
									<div class="table-responsive">
										<table class="display table table-striped table-hover">
											<thead class="thead-light">
												<tr>
													<th style="width: 15%;">CATEGORY</th>
													<th style="width: 55%;">TRAINING</th>
													<th style="width: 10%;">POSTTEST</th>
													<th style="width: 10%;">ASSIGNMENT</th>
													<th style="width: 20%;">CERTIFICATE</th>
												</tr>
											</thead>
											<tbody>
												<?php foreach ($history_class as $key => $value) { ?>
													<tr>
														<td><?= $value['category_name'] ?></td>
														<td><?= $value['class_name'] ?></td>
														<td><?= $value['posttest_score'] ?></td>
														<td><?= $value['assignment_score'] ?></td>
														<td><a href="<?= base_url('app/sertif') . "/" . $value['id'] ?>" class="btn btn-sm btn-secondary btn-primary-outline" target="_blank">Download</a></td>
													</tr>
												<?php } ?>
											</tbody>
										</table>
									</div>
								</div>

								<div class="tab-pane fade" id="nav-training" role="tabpanel" aria-labelledby="nav-home-tab">
									<div class="table-responsive">
										<table class="table table-bordered table-striped">
											<thead class="thead-light">
												<tr>
													<th>TRAINING</th>
													<th class="text-center">LOCATION</th>
													<th class="text-center">DATE</th>
													<th class="text-center">CERTIFICATE</th>
												</tr>
											</thead>
											<tbody>
												<?php foreach ($his_training as $key => $value1) { ?>
													<tr>
														<td><?= $value1['TITLE'] ?></td>
														<td class="text-center"><?= $value1['PLACE'] ?></td>
														<td class="text-center"><?= $value1['END_DATE'] ?></td>
														<td class="text-center">
															<?php foreach ($sertif as $key => $value) { ?>
																<?php if ($value['title'] == $value1['TITLE'] && $value['place'] == $value1['PLACE'] && $value['end_date'] == $value1['END_DATE']) { ?>
																	<a href="<?php echo base_url('uploads/sertifikat/' . $value['file_name']) ?>" class="btn btn-sm btn-secondary btn-primary-outline" target="_blank">Download</a>
																<?php } ?>
															<?php } ?>
														</td>
													</tr>
												<?php } ?>
											</tbody>
										</table>
									</div>
								</div>

								<div class="tab-pane fade" id="nav-upcoming" role="tabpanel" aria-labelledby="nav-home-tab">
									<div class="table-responsive">
										<table class="table table-bordered table-striped">
											<thead class="thead-light">
												<tr>
													<th>Nama program</th>
													<th class="text-center">Kategori Program</th>
													<th class="text-center">Jenis Program</th>
													<th class="text-center">Waktu Pelaksanaan</th>
													<th class="text-center">Tempat Pelaksanaan</th>
												</tr>
											</thead>
											<tbody>
												<?php foreach ($his_training as $key => $value1) { ?>
													<tr>
														<td><?= $value1['TITLE'] ?></td>
														<td class="text-center"><?= $value1['PLACE'] ?></td>
														<td class="text-center"><?= $value1['END_DATE'] ?></td>
														<td class="text-center">
															<?php foreach ($sertif as $key => $value) { ?>
																<?php if ($value['title'] == $value1['TITLE'] && $value['place'] == $value1['PLACE'] && $value['end_date'] == $value1['END_DATE']) { ?>
																	<a href="<?php echo base_url('uploads/sertifikat/' . $value['file_name']) ?>" class="btn btn-sm btn-secondary btn-primary-outline" target="_blank">Download</a>
																<?php } ?>
															<?php } ?>
														</td>
														<td></td>
													</tr>
												<?php } ?>
											</tbody>
										</table>
									</div>
								</div>

								<!-- <div class="tab-pane fade" id="nav-sertifikat" role="tabpanel" aria-labelledby="nav-home-tab">
									<table class="display table table-striped table-hover">
										<thead>
											<tr>
												<th>Sertifikat</th>
												<th></th>
											</tr>
										</thead>
										<tbody>
											<?php // foreach ($sertifikat as $key => $value) { 
											?>
											<tr>
												<td style="width: 77%;"><?php // echo $value['class_name'] 
																	?></td>
												<th><a href="<?= base_url('app/sertif') . "/" . $value['id'] ?>" class="btn btn-sm btn-secondary btn-primary-outline" target="_blank">Download</a></th>
											</tr>
											<?php // } 
											?>
										</tbody>
									</table>
								</div> -->

							</div>
						</div>
					</div>
				</div>

				<div class="col-md-12">
					<div class="card card-with-nav">
						<div class="card-body">
							<div class="table-responsive">
								<h4>HISTORI DEVELOPMENT PROGRAM</h4>
								<hr>
								<table class="table table-bordered table-striped">
									<thead class="thead-light">
										<tr>
											<th>No</th>
											<th class="text-center">Nama Program</th>
											<th class="text-center">Kategori Program</th>
											<th class="text-center">Jenis Program</th>
											<th class="text-center">Tanggal Pelaksanaan</th>
											<th class="text-center">Materi</th>
											<th class="text-center">Nilai</th>
											<th class="text-center">Keterangan</th>
											<th class="text-center">Sertifikat</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($his_training as $key => $value1) { ?>
											<tr>
												<td><?= $value1['TITLE'] ?></td>
												<td class="text-center"><?= $value1['PLACE'] ?></td>
												<td class="text-center"><?= $value1['END_DATE'] ?></td>
												<td class="text-center">
													<?php foreach ($sertif as $key => $value) { ?>
														<?php if ($value['title'] == $value1['TITLE'] && $value['place'] == $value1['PLACE'] && $value['end_date'] == $value1['END_DATE']) { ?>
															<a href="<?php echo base_url('uploads/sertifikat/' . $value['file_name']) ?>" class="btn btn-sm btn-secondary btn-primary-outline" target="_blank">Download</a>
														<?php } ?>
													<?php } ?>
												</td>
												<td></td>
												<td></td>
												<td></td>
												<td></td>
												<td></td>
											</tr>
										<?php } ?>
									</tbody>
								</table>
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
	$('.table').DataTable();
</script>

</body>

</html>