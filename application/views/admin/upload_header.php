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
				<h4 class="page-title">Upload Header</h4>
			</div>
			<div class="row">
				

				

				<div class="col-md-12">
					<div class="card">
						<div class="card-header">
							<div class="d-flex align-items-center">
								<h4 class="card-title">Header Aktif</h4>
								<a href="<?=base_url()?>admin/upload_header_new" class="btn btn-primary btn-round ml-auto btn-sm"><i class="fa fa-plus"></i> Upload Header Baru</a>
								<!-- <button class="btn btn-primary btn-round ml-auto btn-sm">
								</button> -->
							</div>
						</div>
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
										<form method="POST" action="<?= base_url('admin/upload_header_new1') ?>">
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
								<table id="add-row" class="display table table-striped table-hover" >
									<thead>
										<tr>
											<th>Menu</th>
											<th>Preview</th>
											<th>Grade</th>
											<th style="width: 20%;"></th>
										</tr>
									</thead>
									
									<tbody>
										<?php  
											foreach ($datanya as $key => $value) {
										?>
										<tr>
											<td><?=$value['menu']?></td>
											<td><img src="<?=base_url()?>uploads/banner/<?=$value['file']?>" style="max-width: 100px;"></td>
											<td><?=$value['gol']?></td>
											<td style="text-align: center;">
												<!-- <button class="btn btn-primary btn-sm" title="Edit" onclick="edt(<?=$value['id']?>)">Edit</button> -->
												<button class="btn btn-danger btn-sm" title="Delete" onclick="del('<?=$value['no_trx']?>')">Delete</button>
											</td>
										</tr>
										<?php
											}
										?>
										<!-- <?php foreach ($list_kelas as $key => $value) { ?>
											<tr>
												<td><a href="<?= base_url('admin/learning_class_setup/') . $value['id'] ?>" class="td-link"><?= $value['class_name'] ?></a></td>
												<td><?= $value['category_name'] ?></td>
												<td><?= $value['nama_trainer'] ?></td>
												<td><?= $value['creation_date'] ?></td>
												<td>
													<?php if($value['is_publish'] == 'Y') {
														echo "<span class='badge badge-primary'>Dipublish</span>";
													}else{
														echo "<span class='badge badge-danger'>Tidak</span>";
													} ?>
												</td>
											</tr>
										<?php } ?> -->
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

		function del(id){
			let text = "Delete Data?";
			if (confirm(text) == true) {
				window.location.href = "<?=base_url()?>admin/upload_header_del/"+id;
			}
		}
		
		$(document).ready(function() {
			$('#basic-datatables').DataTable({
				"pageLength": 10
			});

			$('#multi-filter-select').DataTable( {
				"pageLength": 10,
				initComplete: function () {
					this.api().columns().every( function () {
						var column = this;
						var select = $('<select class="form-control"><option value=""></option></select>')
						.appendTo( $(column.footer()).empty() )
						.on( 'change', function () {
							var val = $.fn.dataTable.util.escapeRegex(
								$(this).val()
								);

							column
							.search( val ? '^'+val+'$' : '', true, false )
							.draw();
						} );

						column.data().unique().sort().each( function ( d, j ) {
							select.append( '<option value="'+d+'">'+d+'</option>' )
						} );
					} );
				}
			});

			$('#add-row').DataTable({
				"pageLength": 8,
			});	

			$('#addRowModal').on('shown.bs.modal', function (e) {
			  	$('#addName').val('');
			  	$('#addName').focus();
			  	
			});

		});
	</script>

</body>
</html>