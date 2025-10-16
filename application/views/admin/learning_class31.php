<?php $this->load->view('admin/base/header');  ?>

<style>
	.td-link {
		font-weight: bold;
		color: #0b0b0b;
	}

	.td-link:hover {
		color: #000;
	}

	.card-title {
		font-weight: bold;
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
						<a href="#">List Class</a>
				</ul>
			</div>

			<?php if ($this->session->flashdata('success')) : ?>
				<div class="example-alert">
					<div class="alert alert-fill alert-success alert-dismissible alert-icon">
						<em class="icon ni ni-check-circle">Data Berhasil Masuk</em>
						<?= $this->session->flashdata('error'); ?>
						<button class="close" data-dismiss="alert"> Data Gagal Cuy</button>
					</div>
				</div>
				<br>
			<?php endif; ?>

			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">
							<div class="d-flex align-items-center">
								<h4 class="card-title">LIST CLASS</h4>
								<div class="d-flex ml-auto">
									<button class="btn btn-outline-primary btn-round btn-sm" data-toggle="modal" data-target="#modalImport" data-toggle2="tooltip" data-placement="top" title="Tooltip on top"><i class="fas fa-upload"></i> Upload Kelas</button>
									<a href="" class="btn btn-outline-success btn-round btn-sm ml-2" name="">Setup Class</a>
								</div>
							</div>
						</div>
						<div class="card-body">
							<!-- Modal -->
							<div class="modal fade" id="modalImport" tabindex="-1" role="dialog" aria-hidden="true">
								<div class="modal-dialog" role="document">
									<div class="modal-content">
										<div class="modal-header border-0">
											<h5 class="modal-title">
												Upload Kelas
											</h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">&times;</span>
											</button>
										</div>
										<form method="POST" enctype="multipart/form-data">
											<div class="modal-body">

												<div class="row">
													<div class="col-sm-12">

														<div class="alert alert-warning" role="alert">
															<b>Note :</b><br>
															Upload akan mereplace semua soal yang sudah ada dengan soal baru .
														</div>

														<div class="form-group form-group-default">
															<label>File xls</label>
															<input id="csv_file" name="csv_file" type="file" class="form-control" accept="application/vnd.ms-excel/" required>
														</div>
														<a href="<?= base_url('assets/files/tamplate_upload.xlsx') ?>" download><i class="fas fa-file-excel"></i> Download Template</a>
													</div>

												</div>

											</div>
											<div class="modal-footer border-0">
												<input type="submit" class="btn btn-primary" value="Upload Kelas" name="btn_add_materi">
												<button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
											</div>
										</form>
									</div>
								</div>
							</div>

							<div class="table-responsive">
								<table id="add-row" class="table table-striped">
									<thead class="thead-light">
										<tr>
											<th>ID CLASS</th>
											<th>KURIKULUM</th>
											<th>JENIS TRAINING</th>
											<th>SUB TRAINING</th>
											<th>TARGET</th>
											<!-- <th>VALID USERS</th> -->
											<!-- <th>AKSI</th> -->
											<!-- <th>PUBLISH</th> -->
										</tr>
									</thead>

									<tbody>
										<?php foreach ($list_kelas as $key => $value) { ?>
											<tr>
												<td class="text-center"><span class="badge btn-outline-primary"><?= $value['id_trainings'] ?></span></td>
												<td><a href="<?= base_url('admin/learning_class_setup/') . $value['id'] ?>" class="td-link"><?= $value['kurikulum'] ?></a></td>
												<td><?= $value['jenis_training'] ?></td>
												<td><?= $value['sub_training'] ?></td>
												<td><?= $value['sub_gol'] ?></td>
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

<script type="text/javascript">
	$(document).ready(function() {
		$('#basic-datatables').DataTable({
			"pageLength": 10
		});

		$('#multi-filter-select').DataTable({
			"pageLength": 10,
			initComplete: function() {
				this.api().columns().every(function() {
					var column = this;
					var select = $('<select class="form-control"><option value=""></option></select>')
						.appendTo($(column.footer()).empty())
						.on('change', function() {
							var val = $.fn.dataTable.util.escapeRegex(
								$(this).val()
							);

							column
								.search(val ? '^' + val + '$' : '', true, false)
								.draw();
						});

					column.data().unique().sort().each(function(d, j) {
						select.append('<option value="' + d + '">' + d + '</option>')
					});
				});
			}
		});
		$('#add-row').DataTable({
			// "pageLength": 8,
		});

		$('#addRowModal').on('shown.bs.modal', function(e) {
			$('#addName').val('');
			$('#addName').focus();
		});
	});
</script>

</body>

</html>