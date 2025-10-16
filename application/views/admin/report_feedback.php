<?php $this->load->view('admin/base/header');  
	$opt_kelas 		= !empty($_GET['opt_kelas']) ? $_GET['opt_kelas'] : '';
	$opt_category 	= !empty($_GET['opt_category']) ? $_GET['opt_category'] : '';
?>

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
				<h4 class="page-title">Report Feedback </h4>
			</div>
			<div class="row">

				<div class="col-md-12">
					<div class="card">
						<form method="GET">
							<div class="card-header">
								<div class="row">
									
									<div class="col-md-3">
										<div class="form-group">
											<label>Kelas</label>
											<div class="input-group">
												<select class="form-control select" name="opt_kelas" required="">
													<?php foreach ($list_class as $key => $value) { ?>
														<option value="<?= $value['id'] ?>"  <?= $opt_kelas == $value['id'] ? 'selected' : '' ?>><?= $value['class_name'] ?></option>
													<?php } ?>													
												</select>
											</div>
										</div>
									</div>

									<div class="col-md-3">
										<div class="form-group">
											<label>Category</label>
											<div class="input-group">
												<select class="form-control select" name="opt_category">
													<option value="ALL"	<?= $opt_category == 'ALL' ? 'selected' : '' ?>>ALL</option>
													<option value="TRAINER"	<?= $opt_category == 'TRAINER' ? 'selected' : '' ?>>TRAINER</option>
													<option value="MEDIA"	<?= $opt_category == 'MEDIA' ? 'selected' : '' ?>>MEDIA</option>
													<option value="MATERI"	<?= $opt_category == 'MATERI' ? 'selected' : '' ?>>MATERI</option>								
												</select>
											</div>
										</div>
									</div>



									<div class="col-md-2">
										<div class="form-group">
											<!-- <label>Departemen</label> -->
											<div class="input-group mt-4">
												<input type="submit" name="btn_submit" class="btn btn-primary">
											</div>
										</div>
									</div>


								</div>
							</div>
						</form>
						<div class="card-body">
							<!-- Modal -->
							<div class="modal fade" id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
								<div class="modal-dialog" role="document">
									<div class="modal-content">
										<div class="modal-header border-0">
											<h5 class="modal-title">
												BUAT KELAS BARU
											</h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">&times;</span>
											</button>
										</div>
										<form method="POST" action="<?= base_url('admin/f_learning_class_buat_kelas') ?>">
											<div class="modal-body">
												
													<div class="row">
														<div class="col-sm-12">
															<div class="form-group form-group-default">
																<label>Nama Kelas</label>
																<input id="addName" name="nama_kelas" type="text" class="form-control" placeholder="Tuliskan nama kelas" required>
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

							<div class="table-responsive">
								<table id="basic-datatablesa" class="table table-striped" >
									<thead class="thead-light">
										<tr>
											<th>#</th>
											<th>KELAS</th>
											<th>KATEGORI</th>
											<th>NPK</th>
											<th>NAMA</th>
											<th>NILAI</th>
											<th>FEEDBACK</th>
										</tr>
									</thead>
									<tbody>
										<?php if (!empty($list_feedback)) { ?>

											<?php $no=1; foreach ($list_feedback as $key => $value) { ?>
												<tr>
													<td><?= $no++ ?></td>													
													<td><?= $value['class_name'] ?></td>
													<td><?= $value['feedback_category'] ?></td>
													<td><?= $value['npk'] ?></td>
													<td><?= $value['nama'] ?></td>
													<td class="text-center">
														<div class="row">
															<?= $value['count_score']?> <i class="fas fa-star" style="color:yellow;"></i>
														</div>
													</td>
													<td><?= $value['suggestion_1'] ?></td>
												</tr>
											<?php } ?>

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

	<script>
		$(document).ready(function() {
			// $('#basic-datatables').DataTable({
			// 	lengthChange: false,
        	// 	buttons: [ 'copy', 'excel', 'pdf', 'colvis' ]
			// });

			$('#basic-datatablesa').DataTable( {
				dom: 'Bfrtip',
				buttons: {
					buttons: [
						{ extend: 'copy', className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn' },
						{ extend: 'excel', className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn' },
						{ extend: 'pdf', className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn' },
						{ extend: 'print', className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn' },
						{ extend: 'csv', className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn' }
					]
				}
			} );

			// var table = $('#basic-datatablesa').DataTable( {
			// 	lengthChange: true,
			// 	buttons: [ 'copy', 'excel', 'pdf', 'colvis' ]
			// } );
			// table.buttons().container().appendTo( '#basic-datatablesa .col-md-6:eq(0)' );

			// $('#multi-filter-select').DataTable( {
			// 	"pageLength": 5,
			// 	initComplete: function () {
			// 		this.api().columns().every( function () {
			// 			var column = this;
			// 			var select = $('<select class="form-control"><option value=""></option></select>')
			// 			.appendTo( $(column.footer()).empty() )
			// 			.on( 'change', function () {
			// 				var val = $.fn.dataTable.util.escapeRegex(
			// 					$(this).val()
			// 					);

			// 				column
			// 				.search( val ? '^'+val+'$' : '', true, false )
			// 				.draw();
			// 			} );

			// 			column.data().unique().sort().each( function ( d, j ) {
			// 				select.append( '<option value="'+d+'">'+d+'</option>' )
			// 			} );
			// 		} );
			// 	}
			// });

			// $('#add-row').DataTable({
			// 	"pageLength": 5,
			// });	

			// $('#addRowModal').on('shown.bs.modal', function (e) {
			//   	$('#addName').val('');
			//   	$('#addName').focus();
			  	
			// });

			// $('.datepicker').datetimepicker({
			// 	format: 'YYYY-MM-DD',
			// });

			// $('.select').select2({theme:'bootstrap'});

		});
	</script>

</body>
</html>