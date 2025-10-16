<?php $this->load->view('app/base/header');
?>
<style>
	.td-link {
		font-weight: bold;
		color: #0b0b0b;
	}

	.td-link:hover {
		color: #000;
	}

	.flex-container {
		display: flex;
		flex-direction: column;
		/* Mengatur tata letak vertikal */
	}

	.bold {
		font-weight: bold;
		/* Memberikan teks bold */
		margin-bottom: 5px;
		/* Menambahkan margin bawah */
	}
</style>

<div class="main-panel">
	<div class="container">
		<div class="page-inner">
			<div class="page-header">
				<h4 class="page-title text-primary">PAKO PINTAR</h4>
				<ul class="breadcrumbs">
					<li class="nav-home">
						<a href="<?= base_url() ?>">
							<i class="flaticon-home"></i>
						</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="#">Report</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="#">Resume Laporan</a>
					</li>
				</ul>
			</div>
			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<form method="GET">
							<div class="card-header">
								<div class="row">
									<div class="col-lg-2">
										<div class="form-group">
											<label>Tahun</label>
											<div class="input-group">
												<select class="form-control select" name="opt_tahun">
													<option selected disabled value="">-</option>
													<?php $year = date('Y');
													for ($i = 2020; $i <= $year; $i++) : ?>
														<option value="<?= $i; ?>" <?php if ($tahun == $i) {
																						echo 'selected';
																					} ?>><?= $i; ?></option>
													<?php endfor ?>
												</select>
											</div>
										</div>
									</div>

									<div class="col-lg-2">
										<div class="form-group">

											<label>Semester</label>
											<div class="input-group">
												<select class="form-control select" name="opt_semester">
													<option selected disabled value="">-</option>
													<option value="1"> semester 1</option>
													<option value="2"> semester 2</option>
												</select>
											</div>
										</div>
									</div>
									<div class="col-md-2">
										<div class="form-group">
											<div class="input-group mt-4">
												<button type="submit" class="btn btn-rounded btn-primary">Show</button>
											</div>
										</div>
									</div>

								</div>
							</div>
							<?php echo form_close(); ?>
						</form>
						<div class="card-body">
							<div class="d-flex justify-content-end mb-3 mt-2">
								<a href="<?= base_url('app/workPassport') ?>" class="btn btn-success"><i class="fa fa-download"> WorkPassport</i></a>
							</div>
							<div class="table-responsive">
								<table class="table table-striped">
									<thead class="thead-light">
										<tr>
											<th class="font-weight-bold">Kurikulum</th>
											<th class="font-weight-bold">Jenis Training</th>
											<th class="font-weight-bold">Sub Training</th>
											<th class="font-weight-bold">Nama Training</th>
											<th class="font-weight-bold">Available (Waktu)</th>
											<th class="font-weight-bold">Penyelesiain</th>
											<th class="font-weight-bold">Nilai Knowlage</th>
											<th class="font-weight-bold">Nilai Skill(Project)</th>
											<th class="font-weight-bold">Nilai Attitude</th>
											<th class="font-weight-bold">Keterangan</th>
										</tr>
									</thead>
									<tbody>
										<?php if (is_array($list_peserta)): ?>
											<?php $no = 1; foreach ($list_peserta as $val) : ?>
												<tr>
													<td><?= htmlspecialchars($val['kurikulum'], ENT_QUOTES, 'UTF-8') ?></td>
													<td><?= htmlspecialchars($val['jenis_training'], ENT_QUOTES, 'UTF-8') ?></td>
													<td><?= htmlspecialchars($val['sub_training'], ENT_QUOTES, 'UTF-8') ?></td>
													<td><?= $val['class_name'] ?></td>
													<td><?php echo '<span class="badge badge-pill badge-primary">' . date("j F Y", strtotime($val['start_date'])) . 's/d' . date("j F Y", strtotime($val['end_date'])) . '</span>'; ?></td>
													<td><?php if (empty($val['finish_date'])) {
															echo '<span class="badge badge-pill badge-warning"> On Progress </span>';
														} else {
															echo '<span class="badge badge-pill badge-success"> Selesai </span>';
														} ?>
													</td>
													<td><input type="text" name="pengetahuan" class="form-control mt-3 mb-3" value="<?php echo $val['knowledge'] ?>" readonly></td>
													<td><input type="text" name="skill" class="form-control mt-3 mb-3" value="<?php echo $val['skill'] ?>" readonly></td>
													<td><input type="text" name="attitude" class="form-control mt-3 mb-3" value="#" readonly></td>
													<td><?php if (empty($val['finish_date'])) {
															echo '<span class="badge badge-pill badge-warning"> On Progress </span>';
														} else {
															echo '<span class="badge badge-pill badge-success"> Selesai </span>';
														} ?>
													</td>
												</tr>
											<?php endforeach ?>
										<?php else:?>
												<tr>
													<td colspan="10" class="text-center">
														<div class="alert alert-info mt-3 mb-3">
															<i class="fas fa-info-circle mr-2"></i>
															<b><?= htmlspecialchars($list_peserta, ENT_QUOTES, 'UTF-8') ?></b>
														</div>
													</td>
												</tr>
										<?php endif; ?>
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


</div>

<!--   Core JS Files   -->
<?php $this->load->view('admin/base/base_js');  ?>
<script type="text/javascript">
	$(document).ready(function() {
		$('#basic-datatables').DataTable({
			dom: 'Bfrtip',
			buttons: {
				buttons: [{
						extend: 'copy',
						className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
					},
					{
						extend: 'excel',
						className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
					},
					{
						extend: 'pdf',
						className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
					},
					{
						extend: 'print',
						className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
					},
					{
						extend: 'csv',
						className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
					}
				]
			}
		});

		$('#add-row').DataTable({
			"pageLength": 5,
		});

		$('.datepicker').datetimepicker({
			format: 'YYYY-MM-DD',
		});

		$('.select').select2({
			theme: 'bootstrap'
		});

	});
</script>

</body>

</html>