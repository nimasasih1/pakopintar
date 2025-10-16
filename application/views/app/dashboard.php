
<?php $this->load->view('app/base/header');  ?>

<div class="main-panel">
<div style="height:10%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container text-white py-2">
			<div class="d-flex align-items-center">
				<div class="mr-3">
					<h1 class="mb-3"><b>DASHBOARD</b></h1>
					<!-- <h5 class="op-7 mb-3">Lorem ipsum dolor sit amet, consectetur adipiscing elit, </h5> -->
				</div>
				<!-- <div class="ml-auto">
					<a href="#" class="btn btn-info btn-round">Manage</a>
				</div> -->
			</div>
		</div>
	</div>

	<div class="container mt--5">
		<div class="page-inner mt--3">
			<div class="row">
				
				
			</div>
			
			<div class="row">
				<div class="col-md-12">
					<?php foreach ($list_my_class as $key => $value) { ?>
						<div class="card">
							<div class="card-body">
								<div class="row">
									<div class="col-md-3">
										<div style="display: block;width: 250px;height: 150px;overflow: hidden; border-radius: 6px;background-image: url('<?= base_url('uploads/class_cover/') . $value['img'] ; ?>');background-size: cover;background-position: center;">
											
										</div>
									</div>
									<div class="col-md-6">
										<h2><?= $value['class_name'] ?></h2>
										<span class="mr-3">By <b>HRD</b></span>
										<span class="mr-3"><i class="fas fa-clock"></i> Durasi : <b><?= $value['limit_waktu'] ?> hari</b></span>
										<span class="text-muted" style="font-size: 12px;display: block;">
											<?= $value['description'] ?>
										</span>
									</div>
									<div class="col-md-3">
										<?php if($value['status'] == 2) { ?>
											<a class="btn btn-secondary btn-block mb-5 mt-3" href="<?= base_url('app/class_d/') . $value['id'] ?>">
												<span class="btn-label">
													<i class="fa fa-play"></i>
												</span>
												Lanjutkan
											</a>

											<div class="progress progress-sm">
												<div class="progress-bar bg-success w-25" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
											</div>
											<div class="d-flex justify-content-between mt-2">
												<p class="text-muted mb-0">Progress</p>
												<p class="text-muted mb-0">25%</p>
											</div>
										<?php }else if ($value['status'] == 1) { ?>
											<a class="btn btn-black btn-block mb-5 mt-3" href="#" >
												
												Menunggu Approval
											</a>
										<?php } ?>
									</div>
								</div>
							</div>
						</div>
					<?php } ?>
				</div>

				<div class="col-md-12">
					<div class="table-responsive">
						<table id="basic-datatables" class="display table table-striped table-hover" >
							<thead>
								<tr>
									<th>Kategori</th>
									<th>Training</th>
									<th>Nilai Post Test</th>
									<th>Nilai Assignment</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td>Basic Mentality</td>
									<td>Budaya Perusahaan</td>
									<td>80</td>
									<td>100</td>
								</tr>
								<tr>
									<td>Leadership</td>
									<td>DISC</td>
									<td>75</td>
									<td>95</td>
								</tr>
								<?php if($_SESSION['sess_userdata_pakopintar']['npk'] == '180009') { ?>
									<tr>
										<td>Technical Skill</td>
										<td>Pemrograman Android</td>
										<td>100</td>
										<td>100</td>
									</tr>
								<?php }else if ($_SESSION['sess_userdata_pakopintar']['npk'] == '210003') { ?>
									<tr>
										<td>Technical Skill</td>
										<td>HCODP</td>
										<td>100</td>
										<td>100</td>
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




<?php $this->load->view('app/base/base_js');  ?>

</body>

</html>