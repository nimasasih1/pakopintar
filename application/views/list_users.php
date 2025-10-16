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

<div class="main-panel" style="background-color: #f9fbfd;">
	<div class="container">
		<div class="page-inner">

			<div class="row">

				<div class="col-md-12">
					<div class="card">
						<div class="card-header">
							<div class="row">
								<div class="col">
									<h3 class="ml-3 mt-3 font-weight-bold">LIST USERS</h3>
								</div>
								<div class="col text-right">
									<button class=" mr-3 mt-2 btn btn-primary btn-icon-only btn-sm" id="add"><i class="fa fa-plus"></i></button>
								</div>
							</div>
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table id="basic-datatables" class="display table table-striped table-hover">
									<thead>
										<tr class="text-center">
											<th width="8%">Photo</th>
											<th>NPK</th>
											<th>Nama</th>
											<th>Dept</th>
											<th>Role</th>
											<th>#</th>
										</tr>
									</thead>
									<tbody>
										<?php $n = 1;
										foreach ($users_list as $list) : ?>
											<tr id="<?= $list['idusers']; ?>">
												<td class="text-center">
													<div class="avatar-sm float-left mr-2">
														<a href="<?= base_url('uploads/' . $list['avatar'] . ''); ?>" class="fancybox" rel="ligthbox">
															<img class="avatar-img rounded-circle" src="<?= base_url('uploads/' . $list['avatar'] . ''); ?>">
														</a>
													</div>
												</td>
												<td class="text-center"><?= $list['npk']; ?></td>
												<td><?= $list['display_name']; ?></td>
												<td><?= $list['nama_dept']; ?></td>
												<td class="text-center"><?= $list['role']; ?></td>
												<td class="text-center">
													<a href="<?= base_url('admin/delete_users?id=' . $list['idusers'] . '') ?>">
														<button class="btn btn-icon btn-round btn-danger remove"><i class="fa fa-trash"></i></button>
													</a>
													<a href="<?= base_url('admin/add_doc?npk=' . $list['npk'] . '') ?>">
														<button class="btn btn-icon btn-round btn-warning edit"><i class="fa fa-edit"></i></button>
													</a>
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
								<input name="txt_npk" type="text" class="form-control" placeholder="Input NPK ... " required>
							</div>
						</div>
						<div class="col-sm-12">
							<div class="form-group">
								<label>Nama Karyawan</label>
								<input name="txt_name" type="text" class="form-control" placeholder="Input Nama Karyawan ... " required>
							</div>
						</div>
						<div class="col-sm-12">
							<div class="form-group">
								<label>Departement</label>
								<div class="input-group">
									<select class="form-control selectpicker" name="txt_dept" data-live-search="true">
										<option selected disabled>-</option>
										<?php foreach ($list_dept as $key => $value) { ?>
											<option value="<?= $value['id_dept'] ?>"><?= $value['desc_dept'] ?></option>
										<?php } ?>
									</select>
								</div>
							</div>
						</div>
						<div class="col-sm-12">
							<div class="form-group">
								<label>Divisi</label>
								<div class="input-group">
									<select class="form-control selectpicker" name="txt_div" data-live-search="true">
										<option selected disabled>-</option>
										<?php foreach ($list_div as $key => $value) { ?>
											<option value="<?= $value['id'] ?>"><?= $value['nama_div'] ?></option>
										<?php } ?>
									</select>
								</div>
							</div>
						</div>
						<div class="col-sm-12">
							<div class="form-group">
								<label>Role</label>
								<div class="input-group">
									<select class="form-control selectpicker" name="txt_role">
										<option selected disabled>-</option>
										<?php foreach ($user_roles as $key => $value) { ?>
											<option value="<?= $value['id'] ?>"><?= $value['roles'] ?></option>
										<?php } ?>
									</select>
								</div>
							</div>
						</div>
						<div class="col-sm-12">
							<div class="form-group">
								<label>Email</label>
								<input name="txt_mail" type="email" class="form-control" placeholder="Input Email Karyawan ... " required>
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

<!--   Core JS Files   -->
<?php $this->load->view('admin/base/base_js');  ?>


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
		$('#basic-datatables').DataTable({});

		$('#multi-filter-select').DataTable({
			"pageLength": 5,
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

		<?php if ($this->session->flashdata('success') != null) { ?>
			swal("Success", "<?php echo $this->session->flashdata('success') ?>", "success");
		<?php } else if ($this->session->flashdata('error') != null) { ?>
			swal("Eror", "<?php echo $this->session->flashdata('error') ?>", "warning");
		<?php } ?>

	});
</script>

</body>

</html>