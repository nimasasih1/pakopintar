<?php $this->load->view('admin/base/header');  ?>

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
						<a href="#">Setup</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="#">List User</a>
					</li>
				</ul>
			</div>

			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">
							<div class="row">
								<div class="col-12 text-right">
									<button data-toggle="modal" data-target="#upload_excel" class="btn btn-sm btn-outline-success"><i class="fa fa-file-excel"></i> Import Excel</button>
									<button data-toggle="modal" data-target="#addUsers" class=" btn btn-primary btn-icon-only btn-sm" id="add"><i class="fa fa-plus"></i></button>
								</div>
							</div>
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table id="basic-datatables" class="display table table-striped">
									<thead>
										<tr class="text-center bg-primary text-white">
											<!-- <th width="8%">Photo</th> -->
											<th>NPK</th>
											<th>NAMA</th>
											<th>DEPT</th>
											<th>ROLE</th>
											<th>LAST LOGIN</th>
											<th>DOC</th>
											<th>#</th>
										</tr>
									</thead>
									<tbody>
										<?php $n = 1;
										foreach ($users_list as $list) : ?>
											<tr class="<? //= $list['stats_employee'] 
														?>" id="<?= $list['idusers']; ?>">
												<!-- <td class="text-center">
													<div class="avatar-sm float-left mr-2">
														<img class="avatar-img rounded-circle fancybox" src="https://<?= $_SERVER['HTTP_HOST'] ?>/foto_karyawana/<?= $list['npk'] ?>.png" onerror="this.onerror=null;this.src='<?= base_url('assets/img/account.png') ?>'">
													</div>
												</td> -->
												<td class="text-center"><a onClick="alert(<?= $list['idusers'] ?>)"><?= $list['npk']; ?></a></td>
												<td><?= $list['display_name']; ?></td>
												<td><?= $list['nama_dept']; ?></td>
												<td class="text-center"><?= $list['desc_role']; ?></td>
												<td class="text-center"><?= $list['last_login']; ?></td>
												<td>
													<a href="<?= base_url('admin/add_doc/' . $list['npk'] . '') ?>">
														<button class="btn btn-icon btn-sm btn-round btn-success"><i class="fa fa-file"></i></button>
													</a>
												</td>
												<td class="text-center">
													<!-- <a onClick="alertDelete(<?= $list['idusers'] ?>)" href="<?= base_url('admin/delete_users/' . $list['idusers']) ?>">
														<button class="btn btn-icon btn-sm btn-round btn-danger"><i class="fa fa-trash"></i></button>
													</a><br> -->
													<a href="<?= base_url('admin/change_user/' . $list['idusers']) ?>"><button class="btn btn-icon btn-sm btn-round btn-warning"><i class="fa fa-edit"></i></button></a>
												</td>
											</tr>
										<?php endforeach; ?>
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

<!-- modal section -->

<div class="modal fade" id="addUsers" tabindex="-1" role="dialog" aria-labelledby="addUsers" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">ADD USERS</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<form method="POST" action="<?= base_url('admin/add_users') ?>">
				<div class="modal-body">
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label>NPK</label>
								<input name="txt_npk" type="text" class="form-control" autocomplete="off" placeholder="Input NPK ... " required>
							</div>
						</div>
						<div class="col-sm-12">
							<div class="form-group">
								<label>Nama Karyawan</label>
								<input name="txt_name" type="text" class="form-control" autocomplete="off" placeholder="Input Nama Karyawan ... " required>
							</div>
						</div>
						<div class="col-sm-12">
							<div class="form-group">
								<label>Departement</label>
								<div class="input-group">
									<select class="form-control selectpicker" name="txt_dept" required data-live-search="true">
										<option selected disabled value="">-</option>
										<?php foreach ($list_dept as $key => $value) { ?>
											<option value="<?= $value['id'] ?>"><?= $value['id'] . ' / ' . $value['nama_dept'] ?></option>
										<?php } ?>
									</select>
								</div>
							</div>
						</div>
						<div class="col-sm-12">
							<div class="form-group">
								<label>Divisi</label>
								<div class="input-group">
									<select class="form-control selectpicker" name="txt_div" required data-live-search="true">
										<option selected disabled value="">-</option>
										<?php foreach ($list_div as $key => $value) { ?>
											<option value="<?= $value['id'] ?>"><?= $value['nama_div'] ?></option>
										<?php } ?>
									</select>
								</div>
							</div>
						</div>
						<!-- <div class="row"> -->
						<div class="col-md-12">
							<div class="form-group">
								<label>Role</label>
								<div class="input-group">
									<select class="form-control selectpicker" required name="txt_role">
										<option selected disabled>-</option>
										<?php foreach ($user_roles as $key => $value) { ?>
											<option value="<?= $value['id'] ?>"><?= $value['roles'] ?></option>
										<?php } ?>
									</select>
								</div>
							</div>
						</div>
						<!-- <div class="col-md-6">
								<div class="form-group">
									<label>Sub Gol</label>
									<div class="input-group">
										<input name="txt_subgol" type="text" class="form-control" autocomplete="off" placeholder="Input SubGol Karyawan ... " required>
									</div>
								</div>
							</div> -->
						<!-- </div> -->
						<div class="col-sm-12">
							<div class="form-group">
								<label>Email</label>
								<input name="txt_mail" type="email" autocomplete="off" class="form-control" placeholder="Input Email Karyawan ... " required>
							</div>
						</div>
						<div class="col-sm-12">
							<div class="form-group">
								<label>Apakah Kayawan Terdaftar di Euclid?</label><br>
								<div class="row ml-2">
									<div class="col-3">
										<div class="form-check">
											<input class="form-check-input" id="flexRadioDefault1" type="radio" value="Ya" required name="confirm_emp">
											<label class="form-check-label" for="flexRadioDefault1">Ya</label>
										</div>
									</div>
									<div class="col-4">
										<div class="form-check">
											<input class="form-check-input" id="flexRadioDefault2" type="radio" value="Tidak" required name="confirm_emp">
											<label class="form-check-label" for="flexRadioDefault2">Tidak</label>
										</div>
									</div>
								</div>
							</div>
						</div>

					</div>

				</div>
				<div class="modal-footer border-0">
					<button type="submit" id="addRowButton" class="btn btn-primary">Buat</button>
					<button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
				</div>
			</form>
		</div>
	</div>
</div>
<!-- end modal section -->

<!-- UPLOAD EXCEL -->
<div class="modal fade" id="upload_excel" tabindex="-1" role="dialog" aria-labelledby="addUsers" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-body">
				<form method="POST" action="<?= base_url('admin/import_user_magang') ?>" enctype="multipart/form-data">
					<!-- <div> -->
					<ul>
						<li class="text-danger">Upload hanya untuk pendaftaran user <b>MAGANG</b></li>
						<li class="text-danger">Pastikan penulisan <b>CATEGORY</b> sudah sesuai template yang tertera.</li>
					</ul>
					<!-- </div> -->
					<div class="form-group">
						<label for="upload">Upload Excel</label>
						<input type="file" accept=".xls/.xlsx" required name="fileExcel" class="form-control">
					</div>
					<a href="<?= base_url('admin/down_template') ?>">Download Template</a>
					<div class="text-right mt-2">
						<button type="submit" class="btn btn-md btn-primary">Upload</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
<!-- =============================================================== -->

<!-- Core JS Files -->
<?php $this->load->view('admin/base/base_js');  ?>

<script>
	<?php if ($this->session->flashdata('success') != null) { ?>
		Swal.fire('success', '<?= $this->session->flashdata('success') ?>', 'success');
	<?php } elseif ($this->session->flashdata('error') != null) { ?>
		swal('error', '<?= $this->session->flashdata('error') ?>', 'error');
	<?php } ?>
</script>

<script>
	$(document).ready(function() {
		$(".fancybox").fancybox({
			openEffect: "none",
			closeEffect: "none"
		});

		$(".zoom").hover(function() {

			$(this).addClass('transition');
		}, function() {

			$(this).removeClass('transition');
		});
	});

	function addUsers() {
		$('#addUsers').modal();
	}
</script>

<script>
	function alertDelete(id) {
		Swal.fire({
			title: 'Please wait!',
			text: "Deleting data ...",
			type: 'info',
			allowOutsideClick: false,
			allowEscapeClick: false,
			showConfirmButton: false,
		});
	}
</script>

<script>
	$(document).ready(function() {
		$("#add").click(function() {
			$("#addUsers").modal();

			$('.select-modal').select2({
				theme: "bootstrap",
			});
		});
	});
</script>

<script type="text/javascript">
	$(document).ready(function() {
		// Inisialisasi DataTables hanya untuk tabel list_dept
		$('#basic-datatables').DataTable({
			"pageLength": 10,
		});

		// Jika ada fitur filter lainnya, tetap jalan
		$('#multi-filter-select').DataTable({
			"pageLength": 5,
			initComplete: function() {
				this.api().columns().every(function() {
					var column = this;
					var select = $('<select class="form-control"><option value=""></option></select>')
						.appendTo($(column.footer()).empty())
						.on('change', function() {
							var val = $.fn.dataTable.util.escapeRegex($(this).val());
							column.search(val ? '^' + val + '$' : '', true, false).draw();
						});
					column.data().unique().sort().each(function(d, j) {
						select.append('<option value="' + d + '">' + d + '</option>')
					});
				});
			}
		});

		$('#add-row').DataTable({
			"pageLength": 5,
		});

		$('#addRowModal').on('shown.bs.modal', function(e) {
			$('#addName').val('');
			$('#addName').focus();
		});

		$('.datepicker').datetimepicker({
			format: 'YYYY-MM-DD',
		});

		$('.select').select2({
			theme: "bootstrap",
		});

		$('.selectpicker').selectpicker();
	});
</script>

</body>

</html>