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
				<?php  
					$text = "";
					if($gol==1){
						$text = "Golongan 1 - 3";
					}else if($gol==4){
						$text = "Golongan 4";
					}else if($gol==5){
						$text = "Golongan 5 Up";
					}
				?>
				<h4 class="page-title">Monitoring Kelas <?=$text?></h4>
			</div>
			<div class="row">
				

				

				<div class="col-md-12">
					<div class="card">
						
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
								<table id="basic-datatables" class="display table table-striped table-hover" >
									<thead>
										<tr>
											<th>Kelas</th>
											<th>Kategori</th>
											<th>Jumlah Enroll</th>
											<th>Percentage</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($mon_kelas as $key => $value) { ?>
											<tr>
												<?php  
													if($gol==null){
												?>
												<td><a target="_blank" href="<?= base_url('admin/monitoring_kelas_enrolled_user/') . $value['id']?>"><?= $value['class_name'] ?></a></td>
												<td><?= $value['category_name'] ?></td>
												<?php
														echo "<td>".$value['pick_qty']."</td>";
													}else if($gol==1){
												?>
												<td><a target="_blank" href="<?= base_url('admin/monitoring_kelas_enrolled_user/') . $value['id'].'/'.$gol.'/'.$year ?>"><?= $value['class_name'] ?></a></td>
												<td><?= $value['category_name'] ?></td>
												<?php
														echo "<td>".$value['pick_qty1']."</td>";
													}else if($gol==4){
												?>
												<td><a target="_blank" href="<?= base_url('admin/monitoring_kelas_enrolled_user/') . $value['id'].'/'.$gol.'/'.$year ?>"><?= $value['class_name'] ?></a></td>
												<td><?= $value['category_name'] ?></td>
												<?php
														echo "<td>".$value['pick_qty4']."</td>";
													}else if($gol==5){
												?>
												<td><a target="_blank" href="<?= base_url('admin/monitoring_kelas_enrolled_user/') . $value['id'] .'/'.$gol.'/'.$year?>"><?= $value['class_name'] ?></a></td>
												<td><?= $value['category_name'] ?></td>
												<?php
														echo "<td>".$value['pick_qty5']."</td>";
													}
												?>
												<td><?php echo isset($row['percentage']) ? $row['percentage'] . '%' : '0%'; ?></td>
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
			});

			$('#multi-filter-select').DataTable( {
				"pageLength": 5,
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
				"pageLength": 5,
			});	

			$('#addRowModal').on('shown.bs.modal', function (e) {
			  	$('#addName').val('');
			  	$('#addName').focus();
			  	
			});

			$('.datepicker').datetimepicker({
				format: 'YYYY-MM-DD',
			});

			$('.select').select2({theme:'bootstrap'});

		});
	</script>

</body>
</html>