<?php $this->load->view('app/base/header');  ?>

<style>
	.td-link {
		font-weight: bold;
		color: #0b0b0b;
	}

	.td-link:hover {
		color: #000;
	}
</style>

<div class="main-panel">
	<div class="container">
		<div class="page-inner">

			<div class="row row-card-no-pd">
				<div class="col-sm-4 col-md-4">
					<div class="card card-stats card-round">
						<div class="card-body ">
							<div class="row">
								<div class="col-5">
									<div class="icon-big text-center">
										<i class="flaticon-store text-warning"></i>
									</div>
								</div>
								<div class="col-7 col-stats">
									<div class="numbers">
										<p class="card-category">Jumlah Kelas</p>
										<h4 class="card-title"><?= $data_stats_nav['qty_kelas'] ?></h4>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-sm-4 col-md-4">
					<div class="card card-stats card-round">
						<div class="card-body ">
							<div class="row">
								<div class="col-5">
									<div class="icon-big text-center">
										<i class="flaticon-users text-success"></i>
									</div>
								</div>
								<div class="col-7 col-stats">
									<div class="numbers">
										<p class="card-category">Jumlah Enroll</p>
										<h4 class="card-title"><?= $data_stats_nav['qty_enroll'] ?></h4>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-sm-4 col-md-4">
					<div class="card card-stats card-round">
						<div class="card-body">
							<div class="row">
								<div class="col-5">
									<div class="icon-big text-center">
										<i class="flaticon-file-1 text-danger"></i>
									</div>
								</div>
								<div class="col-7 col-stats">
									<div class="numbers">
										<p class="card-category">Assignment Yang Perlu Dinilai</p>
										<h4 class="card-title"><?= $data_stats_nav['need_to_check'] ?></h4>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="row row-card-no-pd">
				<div class="col-12">
					<div class="card">
						<div class="card-header">
							<h2>Assignment Yang Belum Dinilai</h2>
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table class="table table-head-bg-primary ">
									<thead>
										<tr>
											<th scope="col">#</th>
											<!-- <th scope="col">Kurikulum</th>
											<th scope="col">Jenis training</th>
											<th scope="col">Sub Training</th> -->
											<th scope="col">Nama Training</th>
											<th scope="col">Menunggu Penilaian</th>
											<th scope="col">Keterangan</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($trainer_class as $key => $value) {
											$uri = 'assignments';
											if($value['is_package'] == 'Y'){
												$uri = 'assignments_package';
											}

											// echo "<hr><br><pre>";
											// print_r($value);
											// echo "</pre><br><hr>"; 
										?>
											<tr>
												<td><?= $key + 1 ?></td>
												<!-- <td><? //= $value[''] 
														?></td>
												<td><? //= $value[''] 
													?></td>
												<td><? //= $value[''] 
													?></td> -->
												<td><?= $value['class_name']
													?></td>
												<td><span class="badge badge-primary"><?= $value['qty'] ?></span></td>
												<td>
													<a href="<?= base_url('trainer/'.$uri.'/') . $value['id'] ?>" class="btn btn-primary btn-sm">Lihat Detail</a>
												</td>
											</tr>
										<?php } ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>

			</div>

			<div class="row row-card-no-pd">
				<div class="col-12">
					<div class="card">
						<div class="card-header">
							<h2>History Assignment Yang Sudah Dinilai</h2>
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table class="table table-head-bg-primary ">
									<thead>
										<tr>
											<th scope="col">#</th>
											<!-- <th scope="col">Kurikulum</th>
											<th scope="col">Jenis training</th>
											<th scope="col">Sub Training</th> -->
											<th scope="col">Nama Training</th>
											<th scope="col">Sudah Dinilai</th>
											<th scope="col"></th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($all_class_assignment as $key => $value) { 
											$flg = '';
											if ($value['is_package'] == 'Y') {
												$flg = 'Y';
											}
											?>
											<tr>
												<td><?= $key + 1 ?></td>
												<!-- <td><? //= $value[''] 
														?></td>
												<td><? //= $value[''] 
													?></td>
												<td><? //= $value[''] 
													?></td> -->
												<td><?= $value['class_name'] ?></td>
												<td><span class="badge badge-primary"><?= $value['qty_ass'] ?></span></td>
												<td><a href="<?= base_url('trainer/assignments_done/') . $value['id'].'/'.$flg ?>" class="btn btn-primary btn-sm">Lihat Detail</a></td>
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








</div>

<!--   Core JS Files   -->
<?php $this->load->view('admin/base/base_js');  ?>

</body>

</html>