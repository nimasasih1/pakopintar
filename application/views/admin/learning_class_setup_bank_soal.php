<?php $this->load->view('admin/base/header');  ?>


<div class="main-panel">
	<div class="container">
		<div class="panel-header bg-primary-gradient">
			<div class="page-inner py-5">
				<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
					<div>
						<h2 class="text-white pb-2 fw-bold"><?= $detail_kelas['class_name'] ?></h2>
						<h5 class="text-white op-7 mb-2">Created by <?= $detail_kelas['create_by_name'] ?></h5>
					</div>
					<div class="ml-md-auto py-2 py-md-0">
						<!-- <a href="#" class="btn btn-white btn-border btn-round mr-2">Manage</a> -->
						<a href="#" class="btn btn-success btn-round">Kelas Aktif</a>
					</div>
				</div>
			</div>
		</div>
		<div class="page-inner mt--5">
			
				<div class="row mt-2">
					<div class="col-md-9">
						<div class="card full-height">
							<div class="card-body">

								<?php $this->load->view('admin/base/learning_class_setup_menu_nav');  ?>

								

								<?php $n = 1; foreach ($list_soal as $key => $value) {  ?>
								<b>Nomor <?= $n ?></b>
								<br>
								<p><?= $value['soal'] ?></p>
								<p>A. <?= $value['A'] ?></p>
								<p>B. <?= $value['B'] ?></p>
								<p>C. <?= $value['C'] ?></p>
								<p>D. <?= $value['D'] ?></p> 
								<hr>
								<?php $n++; } ?>



								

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
			$('.collapse').collapse();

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

		});
	</script>

</body>
</html>