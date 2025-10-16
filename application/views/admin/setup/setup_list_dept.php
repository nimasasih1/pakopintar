<?php $this->load->view('admin/base/header');  ?>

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
						<a href="#">Dept</a>
					</li>
				</ul>
			</div>
			<div class="row">
				<div class="col-12">
					<div class="card">
						<div class="card-body">
							<div class="text-right">
								<button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modal-add">+ Dept</button>
							</div>
							<div class="table-responsive mt-3">
								<table class="table datatable table-striped">
									<thead class="thead-light">
										<tr>
											<th>ID</th>
											<th>NAMA DEPT</th>
											<th>CATEGORY</th>
											<th class="text-center">#</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach($list_dept as $data){ ?>
											<tr>
												<td class="text-center"><?= $data['id'] ?></td>
												<td><?= $data['nama_dept'] ?></td>
												<td><?= $data['category'] ?></td>
												<td class="text-center">
													<button class="btn btn-sm btn-icon btn-warning btn-edit" data-id="<?= $data['id'] ?>"><i class="fas fa-pen"></i></button>
													<button class="btn btn-sm btn-icon btn-danger btn-delete" data-id="<?= $data['id'] ?>"><i class="fas fa-trash-alt"></i></button>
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
        </div>
    </div>
</div>

<div class="modal fade" id="modal-edit">
	<div class="modal-dialog modal-md modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-header">Edit</h4>
			</div>
			<div class="modal-body">
				<form method="POST">
					<div class="form-group">
						<label class="form-control-label">Nama Dept</label>
						<input type="text" class="form-control" required name="name_dept" id="name_dept">
						<input type="hidden" readonly name="id" id="id" class="form-control">
						<input type="hidden" value="edit" name="type" id="type" class="form-control">
					</div>
					<div class="form-group text-right">
						<button class="btn btn-sm btn-primary" type="submit">Submit</button>
						<button class="btn btn-sm btn-link" data-dismiss="modal" type="button">Batal</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="modal-add">
	<div class="modal-dialog modal-md modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-header">Add</h4>
			</div>
			<div class="modal-body">
				<form method="POST">
					<div class="form-group">
						<label class="form-control-label">Nama Dept</label>
						<input type="text" class="form-control" required name="name_dept" id="name_dept">
						<input type="hidden" value="add" name="type" id="type" class="form-control">
					</div>
					<div class="form-group text-right">
						<button class="btn btn-sm btn-primary" type="submit">Submit</button>
						<button class="btn btn-sm btn-link" data-dismiss="modal" type="button">Batal</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="modal-delete">
	<div class="modal-dialog modal-md modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-header">Add</h4>
			</div>
			<div class="modal-body">
				<form method="POST" id="formDelete">
					<div class="form-group">
						<label class="form-control-label">Nama Dept</label>
						<input type="text" class="form-control" required name="id" id="id-delete">
						<input type="hidden" value="delete" name="type" id="type" class="form-control">
					</div>
					<div class="form-group text-right">
						<button class="btn btn-sm btn-primary" type="submit">Submit</button>
						<button class="btn btn-sm btn-link" data-dismiss="modal" type="button">Batal</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view('admin/base/base_js');  ?>

<script type="text/javascript">
	$('.datatable').dataTable();

	// $('.select').select2({
	// 	theme: "bootstrap",
	// });

	<?php if($this->session->flashdata('success') != null){  ?>
	swal('<?= $this->session->flashdata('success') ?>','','success');
	<?php }elseif($this->session->flashdata('error') != null){ ?>
	swal('<?= $this->session->flashdata('error') ?>','','error');
	<?php } ?>
</script>

<script>
	$(document).on('click', '.btn-delete', function(){
		var id = $(this).data('id');
		$('#id-delete').val(id);
		swal({
			title: "Apa anda yakin?",
			text: "Data yang telah dihapus tidak bisa dikembalikan.",
			type: "warning",
			showCancelButton: true,
			confirmButtonColor: "#DD6B55",
			confirmButtonText: "Hapus",
			cancelButtonText: "Cancel",
			// closeOnConfirm: false,
			// closeOnCancel: false
			}).then((result) => {
				if(result.value){
					$('form#formDelete').submit();
				}
			}
		);
	});

	$(document).on('click', '.btn-edit', function(){
		var id = $(this).data('id');
		$('#id').val(id);
		$('#modal-edit').modal('show');
	});
</script>

</body>
</html>