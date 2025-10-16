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
			<div class="page-header">
				<h4 class="page-title"><?= $detail_kelas['class_name']. " - ".$gol_text ?></h4>
			</div>	
			<div class="row">
				

				

				<div class="col-md-12">
					<div class="card">
						
						
						<div class="card-body">
							<div class="nav-scroller mb-3">
								<div class="nav nav-tabs nav-line nav-color-secondary d-flex align-items-center justify-contents-center w-100">
									<a class="nav-link mr-5 active"  href="#">Enrolled User</a>
									
									

									<!-- <a class="nav-link mr-5 "  href="http://192.168.10.49/pakopintar2/admin/learning_class_setup/7/trainer">Trainer</a> -->
									
								</div>
							</div>	

							<div class="table-responsive">
								<table id="basic-datatables" class="display table table-striped table-hover" >
									<thead>
										<tr>
											<th>No</th>
											<th>NPK</th>
											<th>Nama</th>
											<th>Dept</th>
											<th>Status Enroll</th>
										</tr>
									</thead>
									<tbody>
										<?php $n=1; foreach ($enrolled_user as $key => $value) { 
											// if($value['qtygol']==1)
											{
										?>
											<tr>
												<td><?= $n++ ?></td>
												<td><?= $value['npk'] ?></td>
												<td><?= $value['nama'] ?></td>
												<td><?= $value['dept'] ?? $value['dept_old'] ?></td>
												<td><?= $value['enroll_time'] ?></td>
											</tr>
										<?php }} ?>
										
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